<x-guest-layout>
    @php
        $formEnabled = old('name') || old('email') || old('phone') || old('position') || old('pix_key');
    @endphp

    <h2 class="text-xl font-semibold">Primeiro acesso</h2>
    <p class="mt-1 text-sm text-slate-500">Informe primeiro seu CPF para verificar se já existe cadastro.</p>

    @if (session('first_access_success'))
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 px-4" role="dialog" aria-modal="true" aria-labelledby="first-access-success-title">
            <div class="w-full max-w-md rounded-lg bg-white p-6 text-center shadow-xl">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-900">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <h3 id="first-access-success-title" class="mt-4 text-lg font-semibold text-slate-900">Cadastro recebido</h3>
                <p class="mt-2 text-sm text-slate-600">{{ session('first_access_success') }}</p>
                <a href="{{ route('login') }}" class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-800 focus:ring-offset-2">
                    OK
                </a>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('first-access.store') }}" class="mt-6 space-y-4" data-first-access-form data-check-url="{{ route('first-access.check-document') }}">
        @csrf

        <div>
            <label for="document" class="text-sm font-medium text-slate-700">CPF <x-ui.field-help text="Digite seu CPF e clique em Buscar antes de preencher o cadastro." /></label>
            <div class="mt-1 flex flex-col gap-2 sm:flex-row">
                <x-text-input id="document" class="block w-full" name="document" :value="old('document')" inputmode="numeric" placeholder="000.000.000-00" required autofocus />
                <button type="button" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 disabled:cursor-not-allowed disabled:bg-slate-300" data-check-document>
                    Buscar
                </button>
            </div>
            <p class="mt-2 hidden rounded-lg border px-3 py-2 text-sm" data-document-feedback></p>
            <x-input-error :messages="$errors->get('document')" class="mt-2" />
        </div>

        <div class="space-y-4 rounded-lg border border-slate-200 bg-slate-50 p-4" data-registration-fields>
            <div>
                <label for="name" class="text-sm font-medium text-slate-700">Nome completo <x-ui.field-help text="Nome do viajante que será usado nas viagens." /></label>
                <x-text-input id="name" class="mt-1 block w-full" name="name" :value="old('name')" required data-first-access-field :disabled="! $formEnabled" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="Será usado para login após aprovação." /></label>
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required data-first-access-field :disabled="! $formEnabled" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="phone" class="text-sm font-medium text-slate-700">Telefone</label>
                    <x-text-input id="phone" class="mt-1 block w-full" name="phone" :value="old('phone')" data-first-access-field :disabled="! $formEnabled" />
                </div>
                <div>
                    <label for="position" class="text-sm font-medium text-slate-700">Cargo / Função <x-ui.field-help text="Informe seu cargo para o financeiro identificar sua função na viagem." /></label>
                    <x-text-input id="position" class="mt-1 block w-full" name="position" :value="old('position')" required data-first-access-field :disabled="! $formEnabled" />
                    <x-input-error :messages="$errors->get('position')" class="mt-2" />
                </div>
                <div class="sm:col-span-2">
                    <label for="department" class="text-sm font-medium text-slate-700">Departamento</label>
                    <x-text-input id="department" class="mt-1 block w-full" name="department" :value="old('department')" data-first-access-field :disabled="! $formEnabled" />
                </div>
            </div>

            <div>
                <label for="pix_key" class="text-sm font-medium text-slate-700">Chave Pix <x-ui.field-help text="Obrigatória para facilitar adiantamentos e reembolsos." /></label>
                <x-text-input id="pix_key" class="mt-1 block w-full" name="pix_key" :value="old('pix_key')" required data-first-access-field :disabled="! $formEnabled" />
                <x-input-error :messages="$errors->get('pix_key')" class="mt-2" />
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="bank_name" class="text-sm font-medium text-slate-700">Banco</label>
                    <x-text-input id="bank_name" class="mt-1 block w-full" name="bank_name" :value="old('bank_name')" data-first-access-field :disabled="! $formEnabled" />
                </div>
                <div>
                    <label for="bank_agency" class="text-sm font-medium text-slate-700">Agência</label>
                    <x-text-input id="bank_agency" class="mt-1 block w-full" name="bank_agency" :value="old('bank_agency')" data-first-access-field :disabled="! $formEnabled" />
                </div>
                <div>
                    <label for="bank_account" class="text-sm font-medium text-slate-700">Conta</label>
                    <x-text-input id="bank_account" class="mt-1 block w-full" name="bank_account" :value="old('bank_account')" data-first-access-field :disabled="! $formEnabled" />
                </div>
            </div>

            <div>
                <label for="notes" class="text-sm font-medium text-slate-700">Observações</label>
                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800 disabled:bg-slate-100 disabled:text-slate-500" data-first-access-field @disabled(! $formEnabled)>{{ old('notes') }}</textarea>
            </div>

            <div>
                <label for="password" class="text-sm font-medium text-slate-700">Senha</label>
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" data-first-access-field :disabled="! $formEnabled" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-medium text-slate-700">Confirmar senha</label>
                <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" data-first-access-field :disabled="! $formEnabled" />
            </div>
        </div>

        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 underline hover:text-slate-900">Voltar ao login</a>
            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800 disabled:cursor-not-allowed disabled:bg-slate-300" data-submit-registration @disabled(! $formEnabled)>
                Enviar cadastro
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('[data-first-access-form]');
            const documentInput = document.getElementById('document');
            const nameInput = document.getElementById('name');
            const checkButton = document.querySelector('[data-check-document]');
            const submitButton = document.querySelector('[data-submit-registration]');
            const feedback = document.querySelector('[data-document-feedback]');
            const fields = document.querySelectorAll('[data-first-access-field]');

            const setFeedback = (message, type = 'info') => {
                feedback.textContent = message;
                feedback.classList.remove('hidden', 'border-red-200', 'bg-red-50', 'text-red-800', 'border-green-200', 'bg-green-50', 'text-green-800', 'border-slate-200', 'bg-slate-50', 'text-slate-700');
                const classes = type === 'success'
                    ? ['border-green-200', 'bg-green-50', 'text-green-800']
                    : type === 'error'
                        ? ['border-red-200', 'bg-red-50', 'text-red-800']
                        : ['border-slate-200', 'bg-slate-50', 'text-slate-700'];
                feedback.classList.add(...classes);
            };

            const setFieldsEnabled = (enabled) => {
                fields.forEach((field) => {
                    field.disabled = ! enabled;
                });
                submitButton.disabled = ! enabled;
            };

            const clearFields = () => {
                fields.forEach((field) => {
                    field.value = '';
                });
            };

            checkButton.addEventListener('click', async () => {
                const documentValue = documentInput.value.trim();

                setFieldsEnabled(false);
                clearFields();

                if (! documentValue) {
                    setFeedback('Informe o CPF antes de buscar.', 'error');
                    documentInput.focus();
                    return;
                }

                checkButton.disabled = true;
                setFeedback('Buscando cadastro...', 'info');

                try {
                    const response = await fetch(`${form.dataset.checkUrl}?document=${encodeURIComponent(documentValue)}`, {
                        headers: {
                            'Accept': 'application/json',
                        },
                    });

                    const data = await response.json();

                    if (! response.ok) {
                        setFeedback(data.message || 'Não foi possível consultar este CPF.', 'error');
                        documentInput.focus();
                        return;
                    }

                    if (data.found) {
                        setFeedback(data.message, 'error');
                        documentInput.focus();
                        return;
                    }

                    setFeedback(data.message, 'success');
                    setFieldsEnabled(true);
                    nameInput.focus();
                } catch (error) {
                    setFeedback('Não foi possível consultar agora. Verifique sua conexão e tente novamente.', 'error');
                    documentInput.focus();
                } finally {
                    checkButton.disabled = false;
                }
            });
        });
    </script>
</x-guest-layout>
