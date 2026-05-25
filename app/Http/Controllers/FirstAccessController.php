<?php

namespace App\Http\Controllers;

use App\Models\Traveler;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class FirstAccessController extends Controller
{
    public function create(): View
    {
        return view('auth.first-access');
    }

    public function checkDocument(Request $request): JsonResponse
    {
        $request->validate([
            'document' => ['required', 'string', 'max:30'],
        ]);

        $document = $this->onlyDigits($request->string('document'));

        if (strlen($document) !== 11) {
            return response()->json([
                'found' => false,
                'message' => 'Informe um CPF válido com 11 dígitos.',
            ], 422);
        }

        $registration = $this->findRegistrationByDocument($document);

        if (! $registration) {
            return response()->json([
                'found' => false,
                'message' => 'CPF não encontrado. Complete seu cadastro.',
            ]);
        }

        return response()->json([
            'found' => true,
            'message' => $this->registrationMessage($registration),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'document' => ['required', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'pix_key' => ['required', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_agency' => ['nullable', 'string', 'max:50'],
            'bank_account' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $document = $this->onlyDigits($data['document']);

        if (strlen($document) !== 11) {
            return back()
                ->withErrors(['document' => 'Informe um CPF válido com 11 dígitos.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        if ($registration = $this->findRegistrationByDocument($document)) {
            return back()
                ->withErrors(['document' => $this->registrationMessage($registration)])
                ->withInput($request->only('document'));
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'colaborador',
            'access_status' => 'pendente',
            'position' => $data['position'] ?? null,
            'phone' => $data['phone'] ?? null,
            'document' => $document,
            'department' => $data['department'] ?? null,
            'pix_key' => $data['pix_key'],
            'bank_name' => $data['bank_name'] ?? null,
            'bank_agency' => $data['bank_agency'] ?? null,
            'bank_account' => $data['bank_account'] ?? null,
        ]);

        Traveler::create([
            'created_by' => $user->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'document' => $document,
            'phone' => $data['phone'] ?? null,
            'position' => $data['position'] ?? null,
            'department' => $data['department'] ?? null,
            'pix_key' => $data['pix_key'],
            'status' => 'pendente',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()
            ->route('first-access.create')
            ->with('first_access_success', 'Cadastro recebido com sucesso, aguarde o financeiro aprovar seu cadastro.');
    }

    private function findRegistrationByDocument(string $document): User|Traveler|null
    {
        $user = User::query()
            ->whereRaw("REPLACE(REPLACE(REPLACE(document, '.', ''), '-', ''), ' ', '') = ?", [$document])
            ->first();

        if ($user) {
            return $user;
        }

        return Traveler::query()
            ->whereRaw("REPLACE(REPLACE(REPLACE(document, '.', ''), '-', ''), ' ', '') = ?", [$document])
            ->first();
    }

    private function registrationMessage(User|Traveler $registration): string
    {
        if ($registration instanceof User) {
            return match ($registration->access_status) {
                'aprovado' => 'CPF já cadastrado e aprovado. Acesse pelo login ou use a recuperação de senha.',
                'reprovado' => 'CPF já cadastrado, mas o acesso foi reprovado. Entre em contato com o financeiro.',
                default => 'CPF já cadastrado e aguardando aprovação do financeiro.',
            };
        }

        return match ($registration->status) {
            'aprovado' => 'CPF já consta como viajante aprovado. Entre em contato com o financeiro para liberar o acesso.',
            'reprovado' => 'CPF já consta como viajante reprovado. Entre em contato com o financeiro.',
            default => 'CPF já consta como viajante e está aguardando aprovação do financeiro.',
        };
    }

    private function onlyDigits(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }
}
