<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-semibold">Ler QR Code</h1>
            <p class="mt-1 text-sm text-slate-500">Leia o QR Code da NF ou do Cupom fiscal e siga para o lançamento.</p>
        </div>
    </x-slot>

    <section class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h2 class="text-base font-semibold">Leitura por imagem</h2>
                <p class="mt-2 text-sm text-slate-600">Selecione uma foto do QR Code. Quando o navegador suportar leitura nativa, o conteúdo será identificado automaticamente.</p>

                <label class="mt-5 block">
                    <span class="text-sm font-medium text-slate-700">Imagem do QR Code</span>
                    <input id="qr-file" type="file" accept="image/*" class="mt-1 w-full rounded-lg border border-slate-300 bg-white p-2 text-sm shadow-sm focus:border-red-800 focus:ring-red-800">
                </label>

                <canvas id="qr-canvas" class="mt-4 hidden max-h-64 w-full rounded-lg border border-slate-200 object-contain"></canvas>
            </div>

            <div>
                <h2 class="text-base font-semibold">Resultado</h2>
                <textarea id="qr-result" rows="7" class="mt-3 w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-red-800 focus:ring-red-800" placeholder="O conteúdo lido aparecerá aqui."></textarea>
                <p id="qr-message" class="mt-2 text-sm text-slate-500">Se o navegador não conseguir ler automaticamente, você pode colar aqui a chave ou URL do QR Code.</p>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a id="continue-link" href="{{ route('expenses.quick-create') }}" class="rounded-lg bg-red-900 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800">Cadastrar NF/Cupom</a>
                    <a href="{{ route('profile.edit') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Voltar ao perfil</a>
                </div>
            </div>
        </div>
    </section>

    <script>
        const fileInput = document.getElementById('qr-file');
        const canvas = document.getElementById('qr-canvas');
        const result = document.getElementById('qr-result');
        const message = document.getElementById('qr-message');
        const continueLink = document.getElementById('continue-link');

        function updateLink() {
            const qr = result.value.trim();
            continueLink.href = qr ? `{{ route('expenses.quick-create') }}?qr=${encodeURIComponent(qr)}` : `{{ route('expenses.quick-create') }}`;
        }

        result.addEventListener('input', updateLink);

        fileInput.addEventListener('change', async (event) => {
            const file = event.target.files[0];
            if (!file) return;

            const image = new Image();
            image.onload = async () => {
                const context = canvas.getContext('2d');
                canvas.width = image.width;
                canvas.height = image.height;
                context.drawImage(image, 0, 0);
                canvas.classList.remove('hidden');

                if (!('BarcodeDetector' in window)) {
                    message.textContent = 'Seu navegador não oferece leitura automática. Cole o conteúdo do QR Code no campo de resultado.';
                    return;
                }

                try {
                    const detector = new BarcodeDetector({ formats: ['qr_code'] });
                    const codes = await detector.detect(canvas);
                    if (codes.length) {
                        result.value = codes[0].rawValue;
                        message.textContent = 'QR Code lido com sucesso. Confira o conteúdo antes de continuar.';
                        updateLink();
                    } else {
                        message.textContent = 'Não foi possível identificar um QR Code nessa imagem.';
                    }
                } catch (error) {
                    message.textContent = 'Não foi possível ler o QR Code automaticamente neste navegador.';
                }
            };
            image.src = URL.createObjectURL(file);
        });
    </script>
</x-app-layout>
