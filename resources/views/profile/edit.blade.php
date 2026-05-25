<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Meu perfil</h1>
            <p class="mt-1 text-sm text-slate-500">Dados pessoais, Pix e segurança da conta.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (auth()->user()->isCollaborator())
            <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-lg font-medium text-slate-900">Comprovantes</h2>
                        <p class="mt-1 text-sm text-slate-600">Lance uma Nota Fiscal ou Cupom fiscal em uma viagem cadastrada pelo administrador.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('expenses.quick-create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Cadastrar NF/Cupom</a>
                        <a href="{{ route('expenses.qr-code') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Ler QR Code</a>
                        <a href="{{ route('travelers.create') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cadastrar viajante</a>
                    </div>
                </div>
            </section>
        @endif

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>

