<x-guest-layout>
    <h2 class="text-xl font-semibold">Criar cadastro</h2>
    <p class="mt-1 text-sm text-slate-500">Preencha seus dados para facilitar a conferência do financeiro.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="text-sm font-medium text-slate-700">Nome completo <x-ui.field-help text="Nome que aparecerá nas viagens e prestações de contas." /></label>
            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="Será usado para acessar o sistema." /></label>
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="document" class="text-sm font-medium text-slate-700">CPF <x-ui.field-help text="Ajuda o financeiro a conferir comprovantes." /></label>
                <x-text-input id="document" class="mt-1 block w-full" name="document" :value="old('document')" />
            </div>
            <div>
                <label for="phone" class="text-sm font-medium text-slate-700">Telefone <x-ui.field-help text="Contato para dúvidas sobre despesas." /></label>
                <x-text-input id="phone" class="mt-1 block w-full" name="phone" :value="old('phone')" />
            </div>
            <div>
                <label for="position" class="text-sm font-medium text-slate-700">Cargo <x-ui.field-help text="Cargo do colaborador." /></label>
                <x-text-input id="position" class="mt-1 block w-full" name="position" :value="old('position')" />
            </div>
            <div>
                <label for="department" class="text-sm font-medium text-slate-700">Departamento <x-ui.field-help text="Área ou setor de atuação." /></label>
                <x-text-input id="department" class="mt-1 block w-full" name="department" :value="old('department')" />
            </div>
        </div>

        <div>
            <label for="pix_key" class="text-sm font-medium text-slate-700">Chave Pix <x-ui.field-help text="Chave usada pelo financeiro para reembolso, quando houver." /></label>
            <x-text-input id="pix_key" class="mt-1 block w-full" name="pix_key" :value="old('pix_key')" />
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-slate-700">Senha <x-ui.field-help text="Use uma senha segura." /></label>
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-medium text-slate-700">Confirmar senha <x-ui.field-help text="Repita a mesma senha informada acima." /></label>
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <a class="text-sm font-medium text-slate-600 underline hover:text-slate-900" href="{{ route('login') }}">Já tenho cadastro</a>
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Cadastrar</button>
        </div>
    </form>
</x-guest-layout>

