<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TarunaMart - Daftar Barang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 p-8 text-slate-800 font-sans antialiased">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Manajemen Data Barang</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola data inventaris TarunaMart dengan mudah.</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl shadow-sm shadow-indigo-600/20 hover:bg-indigo-700 transition-all duration-200 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Barang
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
                            <th class="px-6 py-4 font-semibold">Kode</th>
                            <th class="px-6 py-4 font-semibold text-center w-24">Foto</th>
                            <th class="px-6 py-4 font-semibold">Nama Barang</th>
                            <th class="px-6 py-4 font-semibold">Kategori</th>
                            <th class="px-6 py-4 font-semibold">Harga</th>
                            <th class="px-6 py-4 font-semibold">Stok</th>
                            <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700 text-sm divide-y divide-slate-100">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/80 transition duration-150 ease-in-out group">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $product->kode_barang }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($product->photos->isNotEmpty())
                                        <img src="{{ asset('storage/' . $product->photos->first()->foto_path) }}" alt="{{ $product->nama_barang }}" class="w-12 h-12 object-cover rounded-xl mx-auto shadow-sm ring-1 ring-slate-900/5 cursor-zoom-in group-hover:scale-105 transition-transform duration-300" onclick="openModal('{{ asset('storage/' . $product->photos->first()->foto_path) }}', '{{ $product->nama_barang }}')">
                                    @else
                                        <div class="w-12 h-12 bg-slate-50 rounded-xl border border-dashed border-slate-300 flex items-center justify-center mx-auto">
                                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-medium">{{ $product->nama_barang }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/10">{{ $product->kategori }}</span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-emerald-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium {{ $product->stok > 10 ? 'bg-slate-100 text-slate-700' : ($product->stok > 0 ? 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-700/10' : 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-700/10') }}">
                                        {{ $product->stok }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg transition-colors shadow-sm" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 p-2 rounded-lg transition-colors shadow-sm" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <span class="text-base font-medium">Belum ada data barang</span>
                                        <p class="text-sm mt-1">Silakan tambah barang baru untuk mulai mengelola.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Lightbox untuk memperbesar foto -->
    <div id="image-modal" class="fixed inset-0 bg-black/85 backdrop-blur-sm z-50 hidden flex flex-col items-center justify-center opacity-0 transition-opacity duration-300">
        <!-- Close Button -->
        <button onclick="closeModal()" class="absolute top-4 right-4 text-white hover:text-red-400 focus:outline-none bg-white/10 hover:bg-white/20 p-2.5 rounded-full transition duration-200 cursor-pointer z-50">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="w-[95vw] max-h-[95vh] p-4 flex flex-col items-center relative select-none">
            <!-- Image Container -->
            <div id="modal-img-container" class="overflow-hidden rounded-xl min-w-[60vw] min-h-[60vh] max-w-full max-h-[85vh] flex items-center justify-center bg-black/30 border border-white/10 shadow-2xl relative">
                <img id="modal-img" src="" alt="Preview" class="max-w-full max-h-[85vh] min-w-[40vw] min-h-[40vh] object-contain transition-transform duration-150 origin-center select-none" draggable="false">
            </div>
            
            <!-- Floating Zoom Controls -->
            <div class="flex items-center gap-4 mt-4 bg-white/10 backdrop-blur-md px-5 py-2.5 rounded-full border border-white/20 shadow-lg">
                <button onclick="zoomOut()" class="text-white hover:text-blue-400 p-1 transition duration-200 cursor-pointer" title="Perkecil (Zoom Out)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </button>
                <span id="zoom-indicator" class="text-white text-xs font-semibold select-none w-12 text-center tracking-wider">100%</span>
                <button onclick="zoomIn()" class="text-white hover:text-blue-400 p-1 transition duration-200 cursor-pointer" title="Perbesar (Zoom In)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
                <div class="w-px h-4 bg-white/20"></div>
                <button onclick="resetZoom()" class="text-white hover:text-blue-400 p-1 transition duration-200 cursor-pointer" title="Reset Zoom">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17"></path>
                    </svg>
                </button>
            </div>
            
            <p id="modal-caption" class="text-white text-xs mt-3 bg-black/40 px-4 py-1.5 rounded-full select-none tracking-wide"></p>
        </div>
    </div>

    <script>
        let currentScale = 1;
        let isDragging = false;
        let startX = 0, startY = 0;
        let translateX = 0, translateY = 0;

        function openModal(src, alt) {
            const modal = document.getElementById('image-modal');
            const modalImg = document.getElementById('modal-img');
            const caption = document.getElementById('modal-caption');
            
            currentScale = 1;
            translateX = 0;
            translateY = 0;
            updateZoom();
            
            modalImg.src = src;
            caption.textContent = alt || 'Preview Foto';
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
            }, 10);
        }

        function updateZoom() {
            const modalImg = document.getElementById('modal-img');
            modalImg.style.transform = `translate(${translateX}px, ${translateY}px) scale(${currentScale})`;
            document.getElementById('zoom-indicator').textContent = `${Math.round(currentScale * 100)}%`;
            
            if (currentScale > 1) {
                modalImg.style.cursor = isDragging ? 'grabbing' : 'grab';
            } else {
                modalImg.style.cursor = 'default';
            }
        }

        function zoomIn() {
            if (currentScale < 4) {
                currentScale += 0.25;
                updateZoom();
            }
        }

        function zoomOut() {
            if (currentScale > 0.5) {
                currentScale -= 0.25;
                updateZoom();
            }
        }

        function resetZoom() {
            currentScale = 1;
            translateX = 0;
            translateY = 0;
            updateZoom();
        }

        function closeModal() {
            const modal = document.getElementById('image-modal');
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                resetZoom();
            }, 300);
        }

        const modalImg = document.getElementById('modal-img');

        modalImg.addEventListener('mousedown', function(e) {
            if (currentScale > 1) {
                isDragging = true;
                startX = e.clientX - translateX;
                startY = e.clientY - translateY;
                updateZoom();
                e.preventDefault();
            }
        });

        document.addEventListener('mousemove', function(e) {
            if (isDragging) {
                translateX = e.clientX - startX;
                translateY = e.clientY - startY;
                updateZoom();
            }
        });

        document.addEventListener('mouseup', function() {
            if (isDragging) {
                isDragging = false;
                updateZoom();
            }
        });

        document.getElementById('modal-img-container').addEventListener('wheel', function(e) {
            e.preventDefault();
            if (e.deltaY < 0) {
                zoomIn();
            } else {
                zoomOut();
            }
        }, { passive: false });

        document.getElementById('image-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>