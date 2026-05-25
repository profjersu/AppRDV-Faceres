<x-guest-layout>
    <h2 class="text-xl font-semibold">Recuperar senha</h2>
    <p class="mt-1 text-sm text-slate-500">Informe seu e-mail para receber o link de redefinição.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="Use o e-mail cadastrado no sistema." /></label>
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="flex justify-end">
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Enviar link</button>
        </div>
    </form>
</x-guest-layout>

