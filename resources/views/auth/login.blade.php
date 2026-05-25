<x-guest-layout>
    <h2 class="text-xl font-semibold">Entrar no sistema</h2>
    <p class="mt-1 text-sm text-slate-500">Use seu e-mail corporativo e senha cadastrada.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="text-sm font-medium text-slate-700">E-mail <x-ui.field-help text="Informe o e-mail usado no cadastro do sistema." /></label>
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-slate-700">Senha <x-ui.field-help text="Digite a senha da sua conta." /></label>
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-red-800 shadow-sm focus:ring-red-800" name="remember">
            <span class="ms-2 text-sm text-slate-600">Lembrar meu acesso</span>
        </label>

        <div class="flex items-center justify-between gap-4">
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-slate-600 underline hover:text-slate-900" href="{{ route('password.request') }}">Esqueci minha senha</a>
            @endif

            <button class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Entrar</button>
        </div>
    </form>

    <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
        <p class="font-semibold text-slate-900">Vai viajar pela primeira vez?</p>
        <p class="mt-1">Faça seu cadastro completo e aguarde a aprovação do financeiro.</p>
        <a href="{{ route('first-access.create') }}" class="mt-3 inline-flex rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Primeiro Acesso</a>
    </div>
</x-guest-layout>

