<x-guest-layout>
    <h2 class="text-xl font-semibold">Verificação de e-mail</h2>
    <p class="mt-1 text-sm text-slate-500">Antes de continuar, confirme seu e-mail pelo link enviado para sua caixa de entrada.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-900">
            Um novo link de verificação foi enviado.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Reenviar e-mail</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm font-medium text-slate-600 underline hover:text-slate-900">Sair</button>
        </form>
    </div>
</x-guest-layout>

