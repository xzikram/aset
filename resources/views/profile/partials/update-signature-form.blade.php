<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Digital Signature') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your digital signature for official document approvals.') }}
        </p>
    </header>

    <form id="signature-form" method="post" action="{{ route('profile.signature.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Current Signature -->
        @if ($user->signature_path)
            <div class="p-4 bg-gray-50 border border-gray-100 rounded-lg">
                <p class="text-xs font-medium text-gray-500 mb-2">Current Signature</p>
                <img src="{{ Storage::url($user->signature_path) }}" alt="Current Signature" class="h-20 object-contain">
            </div>
        @endif

        <!-- Signature Input Type -->
        <div x-data="{ 
            mode: 'upload',
            init() {
                this.$watch('mode', value => {
                    if (value === 'draw') {
                        // Wait for x-show transition
                        setTimeout(() => {
                            window.resizeSignatureCanvas();
                        }, 50);
                    }
                });
            }
        }" class="space-y-4">
            <div class="flex space-x-4 border-b border-gray-200">
                <button type="button" @click="mode = 'upload'"
                    :class="{ 'border-sky-500 text-sky-600': mode === 'upload', 'border-transparent text-gray-500 hover:text-gray-700': mode !== 'upload' }"
                    class="pb-2 text-sm font-medium border-b-2 transition-colors">
                    Upload Image
                </button>
                <button type="button" @click="mode = 'draw'"
                    :class="{ 'border-sky-500 text-sky-600': mode === 'draw', 'border-transparent text-gray-500 hover:text-gray-700': mode !== 'draw' }"
                    class="pb-2 text-sm font-medium border-b-2 transition-colors">
                    Draw Signature
                </button>
            </div>

            <!-- Upload Mode -->
            <div x-show="mode === 'upload'" class="space-y-2">
                <x-input-label for="signature_file" :value="__('Upload Signature File')" />
                <input id="signature_file" name="signature_file" type="file" accept="image/png, image/jpeg" class="block w-full text-sm text-slate-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-sky-50 file:text-sky-700
                    hover:file:bg-sky-100
                " />
                <p class="text-xs text-gray-500">PNG or JPG, transparent background recommended.</p>
                <x-input-error class="mt-2" :messages="$errors->get('signature_file')" />
            </div>

            <!-- Draw Mode -->
            <div x-show="mode === 'draw'" class="space-y-3" style="display: none;">
                <x-input-label for="signature_pad" :value="__('Draw on Pad')" />
                <div class="border border-gray-300 rounded-lg overflow-hidden bg-white touch-none">
                    <canvas id="signature-pad" class="w-full h-48 cursor-crosshair"></canvas>
                </div>
                <!-- Hidden input to store base64 -->
                <input type="hidden" name="signature_data" id="signature_data">
                <x-input-error class="mt-2" :messages="$errors->get('signature_data')" />

                <div class="flex justify-end space-x-2">
                    <button type="button" id="clear-signature"
                        class="px-3 py-1 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md">
                        Clear
                    </button>
                </div>
                <p class="text-xs text-gray-500">Sign within the box above.</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save Signature') }}</x-primary-button>

            @if (session('status') === 'signature-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium">{{ __('Signature Saved.') }}</p>
            @endif
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var canvas = document.getElementById('signature-pad');
            var signaturePad = new SignaturePad(canvas, {
                backgroundColor: 'rgb(255, 255, 255)'
            });

            // Resize canvas specifically for high DPI
            window.resizeSignatureCanvas = function() {
                // If canvas is hidden, offsetWidth will be 0. 
                // We check if it's visible or has dimensions before resizing.
                if (canvas.offsetWidth === 0) return;

                var ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);
                signaturePad.clear(); // clearing is necessary to reset context
            }

            // Initial resize (wrapped in timeout to ensure width is calculated)
            setTimeout(window.resizeSignatureCanvas, 100);
            window.addEventListener("resize", window.resizeSignatureCanvas);

            document.getElementById('clear-signature').addEventListener('click', function () {
                signaturePad.clear();
            });

            // On submit, get data if in draw mode
            document.getElementById('signature-form').addEventListener('submit', function (e) {
                // If draw mode is active and pad is not empty (and canvas is actually visible/used)
                // We can check if the hidden input for mode is 'draw' but here we trust the canvas state
                if (signaturePad.isEmpty() === false && canvas.offsetParent !== null) {
                    var data = signaturePad.toDataURL('image/png');
                    document.getElementById('signature_data').value = data;
                }
            });
        });
    </script>
</section>