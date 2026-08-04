<!-- ================= OVERLAY BACKDROP ================= -->
<div id="tnc-overlay" class="fixed inset-0 bg-black/50 z-[60] opacity-0 pointer-events-none transition-opacity duration-300" onclick="closeTncOverlay()"></div>

<!-- ================= BOTTOM SHEET ================= -->
<div id="tnc-sheet" class="fixed bottom-0 left-1/2 transform -translate-x-1/2 translate-y-full w-full max-w-md bg-[#FFE6EA] z-[70] transition-transform duration-300 ease-in-out rounded-t-[25px] flex flex-col max-h-[85vh] shadow-[0_-10px_40px_rgba(0,0,0,0.2)]">
    
    <div class="w-full flex justify-center pt-3 pb-1" onclick="closeTncOverlay()">
        <div class="w-12 h-1.5 bg-white/70 rounded-full"></div>
    </div>

    <div class="flex justify-between items-center px-6 py-3 border-b border-[#FA858C]/20">
        <h3 class="font-freehand text-3xl text-black drop-shadow-sm" id="tnc-title">Terms & Conditions</h3>
        
        <div class="flex gap-4 items-center">
            <button onclick="toggleTncLanguage()" class="text-[#FA2D65] hover:scale-105 transition-transform flex items-center gap-1.5 bg-white px-3 py-1.5 rounded-full shadow-sm border border-[#FA858C]/20">
                <i class="fa-solid fa-language text-lg"></i>
                <span id="tnc-lang-indicator" class="text-sm font-bold font-inria">EN</span>
            </button>
            
            <button onclick="closeTncOverlay()" class="text-[#FA858C] hover:text-[#FA2D65] hover:scale-110 transition-transform">
                <i class="fa-solid fa-circle-xmark text-2xl drop-shadow-sm"></i>
            </button>
        </div>
    </div>

    <div class="p-6 overflow-y-auto hide-scrollbar font-inria text-black flex flex-col gap-3 mb-4">
        <ol class="list-decimal pl-5 space-y-3 font-semibold text-[15px]" id="tnc-list">
        </ol>
    </div>
</div>

<script>
    const tncData = {
        en: [
            "Payment maximal H-1 before delivery.",
            "Shipping only by self pickup or instant online delivery.",
            "Payment only BCA (Haniifah Nur) / QRIS Pacotta.co.",
            "For whole cake, please use car delivery to ensure the cake arrives safely.",
            "Pacotta.co is not responsible for any damage caused by delivery service."
        ],
        id: [
            "Pembayaran maksimal H-1 sebelum pengiriman.",
            "Pengiriman hanya melalui self pickup atau pengiriman online instan.",
            "Pembayaran hanya melalui BCA (Haniifah Nur) / QRIS Pacotta.co.",
            "Untuk pemesanan whole cake, mohon gunakan pengiriman mobil untuk memastikan kue tiba dengan aman.",
            "Pacotta.co tidak bertanggung jawab atas segala kerusakan yang disebabkan oleh jasa pengiriman."
        ]
    };

    let tncCurrentLang = 'en';

    // Fungsi untuk merender teks ke dalam HTML
    function renderTncContent() {
        const listContainer = document.getElementById('tnc-list');
        const title = document.getElementById('tnc-title');
        const indicator = document.getElementById('tnc-lang-indicator');

        listContainer.innerHTML = '';
        
        title.textContent = tncCurrentLang === 'en' ? 'Terms & Conditions' : 'Syarat & Ketentuan';
        indicator.textContent = tncCurrentLang === 'en' ? 'EN' : 'ID';

        tncData[tncCurrentLang].forEach(text => {
            const li = document.createElement('li');
            li.className = 'leading-relaxed pl-1 marker:text-[#FA858C] marker:font-bold';
            li.textContent = text;
            listContainer.appendChild(li);
        });
    }

    // Fungsi untuk mengganti bahasa
    function toggleTncLanguage() {
        tncCurrentLang = tncCurrentLang === 'en' ? 'id' : 'en';
        renderTncContent();
    }

    // Fungsi Buka Overlay
    function openTncOverlay() {
        const overlay = document.getElementById('tnc-overlay');
        const sheet = document.getElementById('tnc-sheet');
        
        renderTncContent();

        overlay.classList.remove('opacity-0', 'pointer-events-none');
        overlay.classList.add('opacity-100', 'pointer-events-auto');
        
        sheet.classList.remove('translate-y-full');
        sheet.classList.add('translate-y-0');
        
        document.body.style.overflow = 'hidden';
    }

    // Fungsi Tutup Overlay
    function closeTncOverlay() {
        const overlay = document.getElementById('tnc-overlay');
        const sheet = document.getElementById('tnc-sheet');
        
        overlay.classList.remove('opacity-100', 'pointer-events-auto');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        
        sheet.classList.remove('translate-y-0');
        sheet.classList.add('translate-y-full');
        
        document.body.style.overflow = 'auto';
    }
</script>