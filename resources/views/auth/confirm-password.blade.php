<x-guest-layout>
    <h2 class="text-xl font-semibold">Confirmar senha</h2>
    <p class="mt-1 text-sm text-slate-500">Por segurança, confirme sua senha antes de continuar.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="password" class="text-sm font-medium text-slate-700">Senha</label>
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex justify-end">
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Confirmar</button>
        </div>
    </form>
</x-guest-layout>

