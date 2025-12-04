@extends('admin.layout')

@section('title', 'Edit Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Menu: {{ $menu->name }}</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Menu -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $menu->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="4" required>{{ old('description', $menu->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Harga -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" 
                                       value="{{ old('price', $menu->price) }}" step="1000" min="0" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Diskon -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="discount" class="form-label">Diskon (%) <span class="text-muted">(Opsional)</span></label>
                                <input type="number" name="discount" id="discount" class="form-control @error('discount') is-invalid @enderror" 
                                       value="{{ old('discount', $menu->discount ?? 0) }}" step="1" min="0" max="100">
                                @error('discount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Info Harga Akhir -->
                    @php
                        $currentDiscount = old('discount', $menu->discount ?? 0);
                        $currentPrice = old('price', $menu->price);
                        $finalPrice = $currentPrice - ($currentPrice * ($currentDiscount / 100));
                    @endphp
                    <div class="alert alert-info" id="priceInfo">
                        <strong>Harga Akhir:</strong> Rp <span id="finalPrice">{{ number_format($finalPrice, 0, ',', '.') }}</span>
                    </div>

                    <!-- Upload Gambar -->
                    <div class="mb-3">
                        <label for="image_path" class="form-label">Gambar Menu <span class="text-muted">(Opsional - biarkan kosong jika tidak ingin diubah)</span></label>
                        <div class="input-group">
                            <input type="file" name="image_path" id="image_path" class="form-control @error('image_path') is-invalid @enderror" 
                                   accept="image/*">
                            <label class="input-group-text" for="image_path">Upload</label>
                        </div>
                        <small class="text-muted d-block mt-2">
                            Format: JPG, PNG, GIF | Ukuran maksimal: 2MB
                        </small>
                        @error('image_path')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gambar Saat Ini -->
                    @if($menu->image_path)
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>
                            <div style="max-width: 200px;">
                                <img src="{{ asset('storage/' . $menu->image_path) }}" alt="{{ $menu->name }}" 
                                     style="max-width: 100%; border-radius: 8px;">
                            </div>
                        </div>
                    @endif

                    <!-- Preview Gambar Baru -->
                    <div id="imagePreview" class="mb-3" style="display: none;">
                        <label class="form-label">Preview Gambar Baru</label>
                        <div style="max-width: 200px;">
                            <img id="previewImg" src="" alt="Preview" style="max-width: 100%; border-radius: 8px;">
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Perbarui Menu
                        </button>
                        <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Update final price ketika harga atau diskon berubah
    function updateFinalPrice() {
        const price = parseFloat(document.getElementById('price').value) || 0;
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        const finalPrice = price - (price * (discount / 100));
        document.getElementById('finalPrice').textContent = new Intl.NumberFormat('id-ID').format(Math.round(finalPrice));
    }

    document.getElementById('price').addEventListener('change', updateFinalPrice);
    document.getElementById('discount').addEventListener('change', updateFinalPrice);

    // Preview gambar sebelum upload
    document.getElementById('image_path').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImg').src = event.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
