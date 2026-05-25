<section>
    <header>
        <h2 class="text-lg font-medium text-slate-900">Alterar senha</h2>
        <p class="mt-1 text-sm text-slate-600">Use uma senha segura para proteger seus lançamentos e dados financeiros.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="text-sm font-medium text-slate-700">Senha atual <x-ui.field-help text="Informe sua senha atual para confirmar a alteração." /></label>
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="text-sm font-medium text-slate-700">Nova senha <x-ui.field-help text="A nova senha deve atender à regra de segurança do sistema." /></label>
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="text-sm font-medium text-slate-700">Confirmar nova senha <x-ui.field-help text="Repita a nova senha." /></label>
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar senha</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-slate-600">Senha atualizada.</p>
            @endif
        </div>
    </form>
</section>

