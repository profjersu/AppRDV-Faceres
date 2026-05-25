<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Cadastrar NF/Cupom</h1>
            <p class="mt-1 text-sm text-slate-500">Selecione a viagem criada pelo administrador e lance o comprovante.</p>
        </div>
    </x-slot>

    @if ($travels->isEmpty())
        <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold">Nenhuma viagem disponível</h2>
            <p class="mt-2 text-sm text-slate-600">Você ainda não possui uma viagem aberta para lançar NF ou Cupom fiscal. Peça ao administrador para cadastrar a viagem e incluir você como envolvido.</p>
            <a href="{{ route('profile.edit') }}" class="mt-5 inline-flex rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Voltar ao perfil</a>
        </section>
    @else
        <form method="POST" action="{{ route('expenses.quick-store') }}" enctype="multipart/form-data" class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <label class="mb-5 block">
                <span class="text-sm font-medium text-slate-700">Viagem <x-ui.field-help text="Escolha a viagem já cadastrada pelo administrador." /></span>
                <select name="travel_request_id" class="mt-1 w-full rounded-lg border-slate-300 shadow-sm focus:border-red-800 focus:ring-red-800" required>
                    <option value="">Selecione uma viagem</option>
                    @foreach ($travels as $availableTravel)
                        <option value="{{ $availableTravel->id }}" @selected(old('travel_request_id') == $availableTravel->id)>
                            {{ $availableTravel->destination }} - {{ $availableTravel->company?->name }} - {{ $availableTravel->starts_at?->format('d/m/Y') }}
                        </option>
                    @endforeach
                </select>
            </label>

            @if ($qrContent)
                <div class="mb-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-slate-700">Conteúdo lido do QR Code</p>
                    <p class="mt-1 break-all text-sm text-slate-600">{{ $qrContent }}</p>
                </div>
            @endif

            @include('expenses._form')
        </form>
    @endif
</x-app-layout>
