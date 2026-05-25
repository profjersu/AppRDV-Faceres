<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Ajuda</h1>
            <p class="mt-1 text-sm text-slate-500">Orientações rápidas conforme seu perfil de acesso.</p>
        </div>
    </x-slot>

    <div class="grid gap-5 lg:grid-cols-2">
        @if ($role === 'administrador')
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold">Administrador</h2>
                <div class="mt-4 space-y-4 text-sm text-slate-700">
                    <p><strong>1. Cadastre a base:</strong> mantenha empresas, centros de custo e categorias de despesas atualizados.</p>
                    <p><strong>2. Crie a viagem:</strong> informe colaborador principal, destino, finalidade, datas e valor de adiantamento.</p>
                    <p><strong>3. Informe os envolvidos:</strong> use a seção de participantes para registrar nome, CPF, cargo e Pix de cada pessoa da viagem.</p>
                    <p><strong>4. Acompanhe status:</strong> envie, aprove, coloque em prestação de contas e finalize conforme o andamento.</p>
                </div>
            </section>
        @endif

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Colaborador</h2>
            <div class="mt-4 space-y-4 text-sm text-slate-700">
                <p><strong>1. Atualize seus dados:</strong> acesse Perfil e preencha CPF, telefone, cargo, departamento e chave Pix.</p>
                <p><strong>2. Lance despesas:</strong> na viagem, clique em Nova despesa e escolha Nota Fiscal, Cupom fiscal, recibo ou outro documento.</p>
                <p><strong>3. Anexe comprovantes:</strong> envie PDF ou imagem do documento fiscal sempre que houver.</p>
                <p><strong>4. Confira o saldo:</strong> o sistema calcula adiantamento, total gasto e quem deve restituir.</p>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-lg font-semibold">Dicas sobre os campos</h2>
            <p class="mt-3 text-sm text-slate-700">Passe o mouse ou toque no ícone <span class="inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-300 text-xs font-bold text-slate-500">?</span> ao lado de cada campo para ver uma explicação rápida.</p>
        </section>
    </div>
</x-app-layout>

