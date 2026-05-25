<section>
    <header>
        <h2 class="text-lg font-medium text-slate-900">Dados do usuário</h2>
        <p class="mt-1 text-sm text-slate-600">Mantenha seus dados atualizados para facilitar conferência, Pix e reembolsos.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nome completo <x-ui.field-help text="Nome usado nas viagens e prestações de contas." /></label>
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="E-mail usado para acessar o sistema." /></label>
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                <label for="document" class="text-sm font-medium text-slate-700">CPF <x-ui.field-help text="Usado pelo financeiro para conferência dos comprovantes." /></label>
                <x-text-input id="document" name="document" class="mt-1 block w-full" :value="old('document', $user->document)" />
            </div>

            <div>
                <label for="phone" class="text-sm font-medium text-slate-700">Telefone <x-ui.field-help text="Contato para dúvidas sobre a prestação de contas." /></label>
                <x-text-input id="phone" name="phone" class="mt-1 block w-full" :value="old('phone', $user->phone)" />
            </div>

            <div>
                <label for="position" class="text-sm font-medium text-slate-700">Cargo <x-ui.field-help text="Cargo atual do colaborador." /></label>
                <x-text-input id="position" name="position" class="mt-1 block w-full" :value="old('position', $user->position)" />
            </div>

            <div>
                <label for="department" class="text-sm font-medium text-slate-700">Departamento <x-ui.field-help text="Área responsável pela despesa." /></label>
                <x-text-input id="department" name="department" class="mt-1 block w-full" :value="old('department', $user->department)" />
            </div>

            <div class="sm:col-span-2">
                <label for="pix_key" class="text-sm font-medium text-slate-700">Chave Pix <x-ui.field-help text="Chave preferencial para restituição ao colaborador." /></label>
                <x-text-input id="pix_key" name="pix_key" class="mt-1 block w-full" :value="old('pix_key', $user->pix_key)" />
            </div>

            <div>
                <label for="bank_name" class="text-sm font-medium text-slate-700">Banco <x-ui.field-help text="Opcional, usado quando o financeiro precisar de dados bancários." /></label>
                <x-text-input id="bank_name" name="bank_name" class="mt-1 block w-full" :value="old('bank_name', $user->bank_name)" />
            </div>

            <div>
                <label for="bank_agency" class="text-sm font-medium text-slate-700">Agência <x-ui.field-help text="Agência bancária, se aplicável." /></label>
                <x-text-input id="bank_agency" name="bank_agency" class="mt-1 block w-full" :value="old('bank_agency', $user->bank_agency)" />
            </div>

            <div>
                <label for="bank_account" class="text-sm font-medium text-slate-700">Conta <x-ui.field-help text="Conta bancária, se aplicável." /></label>
                <x-text-input id="bank_account" name="bank_account" class="mt-1 block w-full" :value="old('bank_account', $user->bank_account)" />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div>
                <p class="text-sm text-slate-800">
                    Seu e-mail ainda não foi verificado.
                    <button form="send-verification" class="rounded-md text-sm text-slate-600 underline hover:text-slate-900">Reenviar verificação</button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 text-sm font-medium text-red-800">Um novo link de verificação foi enviado.</p>
                @endif
            </div>
        @endif

        <div class="flex items-center gap-4">
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Salvar dados</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-slate-600">Dados salvos.</p>
            @endif
        </div>
    </form>
</section>

