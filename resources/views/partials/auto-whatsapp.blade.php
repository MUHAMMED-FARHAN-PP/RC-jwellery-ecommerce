@if(session('auto_admin_whatsapp_url'))
    @php
        $autoWaUrl = session('auto_admin_whatsapp_url');
        $parsedQuery = parse_url($autoWaUrl, PHP_URL_QUERY);
        parse_str((string) $parsedQuery, $waParams);
        $decodedWaText = $waParams['text'] ?? '';
    @endphp
    <div id="auto-whatsapp-banner" x-data="{ copied: false }" class="mb-6 p-5 rounded-3xl bg-gradient-to-r from-[#003a2b] via-[#004734] to-[#00291e] border border-[#25D366]/60 text-white text-xs shadow-xl print:hidden">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <span class="w-11 h-11 rounded-2xl bg-[#25D366] text-white flex items-center justify-center text-xl flex-shrink-0 shadow-md">
                    <i class="fa-brands fa-whatsapp"></i>
                </span>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-sm text-white">Order Details Shared to Admin WhatsApp</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-400/30 text-[10px] font-semibold">Auto-Ready</span>
                    </div>
                    <p class="text-emerald-100/90 mt-1 leading-relaxed">
                        All order details and item images are formatted for Admin WhatsApp so Admin can immediately send your <strong class="text-gold-300">Payment Scanner (QR Code)</strong>.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0">
                <button type="button" @click="navigator.clipboard.writeText(@js($decodedWaText)); copied = true; setTimeout(() => copied = false, 2000)" class="px-3.5 py-2.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold rounded-xl text-xs inline-flex items-center gap-1.5 transition">
                    <i class="fa-regular" :class="copied ? 'fa-circle-check text-emerald-300' : 'fa-copy'"></i>
                    <span x-text="copied ? 'Copied!' : 'Copy Details'"></span>
                </button>
                <a id="auto-whatsapp-link" href="{{ $autoWaUrl }}" target="_blank" rel="noopener" class="px-4 py-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-xl text-xs shadow-md inline-flex items-center justify-center gap-2 whitespace-nowrap transition">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Open Admin WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var waUrl = @json($autoWaUrl);
            if (waUrl) {
                window.open(waUrl, '_blank', 'noopener');
            }
        });
    </script>
@endif
