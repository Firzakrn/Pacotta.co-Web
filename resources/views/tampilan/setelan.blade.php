<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setelan - Pacotta.Co</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Freehand&family=Inria+Serif:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .font-freehand { font-family: 'Freehand', cursive; }
        .font-inria { font-family: 'Inria Serif', serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-200 text-black font-inria max-w-md mx-auto shadow-2xl min-h-screen flex flex-col overflow-x-hidden">

    <div class="bg-white min-h-screen flex flex-col flex-1 relative overflow-x-hidden">
        
        <!-- ================= HEADER ================= -->
        <div class="bg-[#FFE6EA] pt-4 pb-2 text-black shrink-0 relative z-40">
            <x-header title="Setelan" />
        </div>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 bg-white pt-6 pb-12 flex flex-col gap-6 px-6">
            
            <section class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-[18px] text-black">Order Card</h2>
                    <button onclick="openOrderOverlay()" class="bg-[#FFE6EA] text-[#FA2D65] font-bold text-[12px] px-4 py-1.5 rounded-full border border-[#FA858C]/30 shadow-sm hover:bg-[#FA858C] hover:text-white transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus"></i> Tambah
                    </button>
                </div>

                <div id="empty-state" class="hidden text-center py-8 bg-gray-50 rounded-[15px] border border-dashed border-gray-300">
                    <p class="text-gray-400 text-[14px]">Belum ada order card terdaftar.</p>
                </div>

                <!-- Container Order Card -->
                <div id="order-cards-container" class="flex flex-col gap-4">
                    <div class="order-card bg-[#FFE6EA] p-4 flex gap-3 relative" data-id="1">
                        <div class="text-[#FA2D65] mt-0.5 text-[20px]">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-[#FA2D65] text-[15px] uppercase card-name">Firzakarin</h3>
                                <div class="flex items-center gap-2">
                                    <button onclick="editOrderCard(this)" class="bg-[#FFB5C2] text-[#FA2D65] px-4 py-1 rounded-full text-[13px] font-bold shadow-sm hover:bg-[#FA858C] hover:text-white transition">
                                        Edit
                                    </button>
                                    <button onclick="deleteOrderCard(this)" class="text-[#FA858C] hover:text-red-500 transition px-1">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-[#FA858C] text-[14px] mt-1 card-phone">0812-3456-7890</p>
                            <p class="text-[#FA858C] text-[14px] mt-1 leading-relaxed card-address">Jl. Melati Indah No. 25, Kel. Sukamaju, Kec. Sejahtera, Kota Surabaya, Jawa Timur 60231</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-4">
                <h2 class="font-bold text-[18px] mb-3 text-black">Keamanan Akun</h2>
                <div class="bg-[rgba(255,230,234,0.4)] p-5 rounded-[20px] border border-[#FFE6EA] shadow-sm flex flex-col gap-3">
                    <div>
                        <label class="text-[12px] font-bold text-[#FA858C] ml-1">Password Lama</label>
                        <input type="password" placeholder="••••••••" class="w-full mt-1 bg-white border border-pink-200 rounded-[12px] px-3.5 py-2 text-[13px] text-black outline-none focus:border-[#FA2D65] focus:ring-1 focus:ring-[#FA2D65] transition shadow-sm">
                    </div>
                    <div>
                        <label class="text-[12px] font-bold text-[#FA858C] ml-1">Password Baru</label>
                        <input type="password" placeholder="••••••••" class="w-full mt-1 bg-white border border-pink-200 rounded-[12px] px-3.5 py-2 text-[13px] text-black outline-none focus:border-[#FA2D65] focus:ring-1 focus:ring-[#FA2D65] transition shadow-sm">
                    </div>
                </div>
            </section>

            <hr class="border-[1.5px] border-[#FFE6EA] rounded-full my-2">

            <section class="flex flex-col gap-3">
                <button class="w-full bg-[#FA2D65] text-white font-inria font-bold text-[18px] rounded-full py-3.5 shadow-md transition hover:bg-[#e01b52] tracking-wide">
                    Simpan Konfigurasi
                </button>
                <button class="w-full bg-white text-red-500 border border-red-200 font-inria font-bold text-[16px] rounded-full py-3 shadow-sm transition hover:bg-red-50 tracking-wide mt-1">
                    Hapus Akun
                </button>
            </section>

        </main>

        <div class="shrink-0 w-full mt-auto">
            <x-footer />
        </div>

    </div>

    <!-- ================= OVERLAY FORM ORDER CARD ================= -->
    <div id="order-overlay" class="fixed inset-0 bg-black/50 z-[60] opacity-0 pointer-events-none transition-opacity duration-300" onclick="closeOrderOverlay()"></div>
    
    <div id="order-sheet" class="fixed bottom-0 left-1/2 transform -translate-x-1/2 translate-y-full w-full max-w-md bg-white z-[70] transition-transform duration-300 ease-in-out rounded-t-[25px] flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.2)]">
        
        <div class="w-full flex justify-center pt-3 pb-2" onclick="closeOrderOverlay()">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
        </div>

        <div class="px-6 py-4 flex flex-col gap-4">
            <h3 class="font-bold text-[20px] text-black border-b border-gray-100 pb-2" id="overlay-title">Tambah Order Card</h3>
            
            <input type="hidden" id="edit-card-id">

            <div>
                <label class="text-[12px] font-bold text-[#FA858C] ml-1">Nama / Title</label>
                <input type="text" id="input-name" placeholder="Contoh: Pacotta Cake Store" class="w-full mt-1 bg-gray-50 border border-pink-200 rounded-[12px] px-3.5 py-2.5 text-[14px] text-black outline-none focus:border-[#FA2D65] focus:ring-1 focus:ring-[#FA2D65] transition shadow-sm">
            </div>

            <div>
                <label class="text-[12px] font-bold text-[#FA858C] ml-1">No Telp</label>
                <input type="tel" id="input-phone" placeholder="Masukkan nomor telepon..." class="w-full mt-1 bg-gray-50 border border-pink-200 rounded-[12px] px-3.5 py-2.5 text-[14px] text-black outline-none focus:border-[#FA2D65] focus:ring-1 focus:ring-[#FA2D65] transition shadow-sm">
            </div>

            <div>
                <label class="text-[12px] font-bold text-[#FA858C] ml-1">Alamat Lengkap</label>
                <textarea id="input-address" rows="3" placeholder="Masukkan detail alamat..." class="w-full mt-1 bg-gray-50 border border-pink-200 rounded-[12px] px-3.5 py-2.5 text-[14px] text-black outline-none focus:border-[#FA2D65] focus:ring-1 focus:ring-[#FA2D65] transition shadow-sm resize-none"></textarea>
            </div>

            <button onclick="saveOrderCard()" class="w-full bg-[#FA2D65] text-white font-bold text-[16px] rounded-full py-3 mt-2 shadow-md hover:bg-[#e01b52] transition">
                Simpan Order Card
            </button>
        </div>
    </div>

    <!-- ================= JAVASCRIPT LOGIC ================= -->
    <script>
        let cardCounter = 1; 

        function checkEmptyState() {
            const container = document.getElementById('order-cards-container');
            const emptyState = document.getElementById('empty-state');
            const cards = container.querySelectorAll('.order-card');
            
            if (cards.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        function openOrderOverlay(isEdit = false, cardElement = null) {
            const overlay = document.getElementById('order-overlay');
            const sheet = document.getElementById('order-sheet');
            const title = document.getElementById('overlay-title');
            
            if (isEdit && cardElement) {
                title.textContent = "Edit Order Card";
                document.getElementById('edit-card-id').value = cardElement.getAttribute('data-id');
                document.getElementById('input-name').value = cardElement.querySelector('.card-name').textContent;
                document.getElementById('input-phone').value = cardElement.querySelector('.card-phone').textContent;
                document.getElementById('input-address').value = cardElement.querySelector('.card-address').textContent;
            } else {
                title.textContent = "Tambah Order Card";
                document.getElementById('edit-card-id').value = "";
                document.getElementById('input-name').value = "";
                document.getElementById('input-phone').value = "";
                document.getElementById('input-address').value = "";
            }

            overlay.classList.remove('opacity-0', 'pointer-events-none');
            overlay.classList.add('opacity-100', 'pointer-events-auto');
            sheet.classList.remove('translate-y-full');
            sheet.classList.add('translate-y-0');
            document.body.style.overflow = 'hidden';
        }

        function closeOrderOverlay() {
            const overlay = document.getElementById('order-overlay');
            const sheet = document.getElementById('order-sheet');
            
            overlay.classList.remove('opacity-100', 'pointer-events-auto');
            overlay.classList.add('opacity-0', 'pointer-events-none');
            sheet.classList.remove('translate-y-0');
            sheet.classList.add('translate-y-full');
            document.body.style.overflow = 'auto';
        }

        function saveOrderCard() {
            const idInput = document.getElementById('edit-card-id').value;
            const name = document.getElementById('input-name').value;
            const phone = document.getElementById('input-phone').value;
            const address = document.getElementById('input-address').value;

            if(!name || !phone || !address) {
                alert("Semua kolom harus diisi!");
                return;
            }

            const container = document.getElementById('order-cards-container');

            if (idInput) {
                const cardToEdit = container.querySelector(`.order-card[data-id="${idInput}"]`);
                if(cardToEdit) {
                    cardToEdit.querySelector('.card-name').textContent = name;
                    cardToEdit.querySelector('.card-phone').textContent = phone;
                    cardToEdit.querySelector('.card-address').textContent = address;
                }
            } else {
                cardCounter++;
                const newCardHtml = `
                    <div class="order-card bg-[#FFE6EA] p-4 flex gap-3 relative" data-id="${cardCounter}">
                        <div class="text-[#FA2D65] mt-0.5 text-[20px]">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-[#FA2D65] text-[15px] uppercase card-name">${name}</h3>
                                <div class="flex items-center gap-2">
                                    <button onclick="editOrderCard(this)" class="bg-[#FFB5C2] text-[#FA2D65] px-4 py-1 rounded-full text-[13px] font-bold shadow-sm hover:bg-[#FA858C] hover:text-white transition">
                                        Edit
                                    </button>
                                    <button onclick="deleteOrderCard(this)" class="text-[#FA858C] hover:text-red-500 transition px-1">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                            <p class="text-[#FA858C] text-[14px] mt-1 card-phone">${phone}</p>
                            <p class="text-[#FA858C] text-[14px] mt-1 leading-relaxed card-address">${address}</p>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', newCardHtml);
            }

            closeOrderOverlay();
            checkEmptyState(); 
        }

        function editOrderCard(btnElement) {
            const cardElement = btnElement.closest('.order-card');
            openOrderOverlay(true, cardElement);
        }

        function deleteOrderCard(btnElement) {
            btnElement.closest('.order-card').remove();
            checkEmptyState(); 
        }

        checkEmptyState();
    </script>
</body>
</html>