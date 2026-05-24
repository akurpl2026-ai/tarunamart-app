<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TarunaMart - Edit Barang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Ubah Data Barang</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Barang</label>
                <input type="text" name="kode_barang" value="{{ old('kode_barang', $product->kode_barang) }}" class="w-full p-2 border rounded focus:outline-blue-500 @error('kode_barang') border-red-500 @enderror">
                @error('kode_barang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}" class="w-full p-2 border rounded focus:outline-blue-500 @error('nama_barang') border-red-500 @enderror">
                @error('nama_barang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                <select name="kategori" class="w-full p-2 border rounded focus:outline-blue-500">
                    <option value="Elektronik" {{ old('kategori', $product->kategori) == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Pakaian" {{ old('kategori', $product->kategori) == 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
                    <option value="Makanan" {{ old('kategori', $product->kategori) == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="ATK" {{ old('kategori', $product->kategori) == 'ATK' ? 'selected' : '' }}>ATK</option>
                </select>
            </div>

            <!-- Menampilkan Foto Saat Ini -->
            @if($product->photos->isNotEmpty())
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Foto Saat Ini (Centang untuk menghapus)</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($product->photos as $photo)
                            <div class="relative border rounded p-2 flex flex-col items-center bg-gray-50 shadow-sm">
                                <img src="{{ asset('storage/' . $photo->foto_path) }}" class="w-full h-24 object-cover rounded cursor-zoom-in hover:scale-105 transition-transform duration-200" onclick="openModal('{{ asset('storage/' . $photo->foto_path) }}', '{{ $product->nama_barang }}')">
                                <label class="mt-2 flex items-center gap-1.5 text-xs text-red-600 font-semibold cursor-pointer select-none">
                                    <input type="checkbox" name="hapus_fotos[]" value="{{ $photo->id }}" class="rounded text-red-600 focus:ring-red-500">
                                    Hapus Foto
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Input Upload Foto Baru -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tambah Foto Baru</label>
                <input type="file" name="fotos[]" multiple accept="image/*" class="w-full p-2 border rounded focus:outline-blue-500 @error('fotos') border-red-500 @enderror">
                <p class="text-xs text-gray-500 mt-1">Bisa memilih lebih dari satu foto baru (format: jpeg, png, jpg, maks 2MB per foto).</p>
                @error('fotos') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                @error('fotos.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" class="w-full p-2 border rounded focus:outline-blue-500 @error('harga') border-red-500 @enderror">
                    @error('harga') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" class="w-full p-2 border rounded focus:outline-blue-500 @error('stok') border-red-500 @enderror">
                    @error('stok') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">Perbarui</button>
            </div>
        </form>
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