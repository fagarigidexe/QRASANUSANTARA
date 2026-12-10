@extends('layouts.app')

@section('title', 'Edit Menu - E-Waroeng Admin')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
        <style>
            .form-container {
                max-width: 600px;
                margin: 30px auto;
                padding: 20px;
            }

            .form-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
                padding: 30px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-group label {
                display: block;
                font-weight: 600;
                margin-bottom: 8px;
                color: #333;
                font-size: 14px;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                width: 100%;
                padding: 10px 12px;
                border: 1px solid #ddd;
                border-radius: 6px;
                font-size: 14px;
                font-family: inherit;
                box-sizing: border-box;
            }

            .form-group input:focus,
            .form-group textarea:focus,
            .form-group select:focus {
                outline: none;
                border-color: #12B710;
                box-shadow: 0 0 0 3px rgba(18, 183, 16, 0.1);
            }

            .form-group textarea {
                min-height: 100px;
                resize: vertical;
            }

            .checkbox-group {
                display: flex;
                gap: 20px;
                margin-top: 10px;
            }

            .checkbox-item {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .checkbox-item input[type="checkbox"] {
                width: 18px;
                height: 18px;
                cursor: pointer;
            }

            .checkbox-item label {
                margin: 0;
                cursor: pointer;
                font-weight: 500;
            }

            .image-preview {
                margin-top: 10px;
                padding: 15px;
                background: #f5f5f5;
                border-radius: 6px;
                text-align: center;
            }

            .image-preview img {
                max-width: 100%;
                max-height: 300px;
                border-radius: 6px;
            }

            .form-actions {
                display: flex;
                gap: 10px;
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #e0e0e0;
            }

            .btn {
                padding: 10px 20px;
                border: none;
                border-radius: 6px;
                font-weight: 600;
                cursor: pointer;
                font-size: 14px;
                flex: 1;
            }

            .btn-submit {
                background: #12B710;
                color: white;
            }

            .btn-submit:hover {
                background: #0d8a08;
            }

            .btn-cancel {
                background: #e0e0e0;
                color: #333;
                text-decoration: none;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .btn-cancel:hover {
                background: #ccc;
            }

            .error-message {
                color: #f44336;
                font-size: 12px;
                margin-top: 5px;
            }

            .alert-error {
                background: #ffcdd2;
                color: #c62828;
                padding: 15px;
                border-radius: 6px;
                margin-bottom: 20px;
                border: 1px solid #ef5350;
            }

            .current-image {
                font-size: 12px;
                color: #999;
                margin-top: 5px;
            }
        </style>
    @endpush

    <div class="dashboard-page">
        <div class="dashboard-header">
            <h1>✏️ Edit Menu: {{ $menu->name }}</h1>
        </div>

        <div class="form-container">
            @if ($errors->any())
                <div class="alert-error">
                    <strong>Terjadi Kesalahan:</strong>
                    <ul style="margin: 10px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Nama Makanan -->
                    <div class="form-group">
                        <label for="name">Nama Makanan *</label>
                        <input type="text" id="name" name="name" placeholder="Contoh: Indomie Kuah"
                            value="{{ old('name', $menu->name) }}" required>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="form-group">
                        <label for="price">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" placeholder="15000" step="100"
                            value="{{ old('price', $menu->price) }}" required>
                        @error('price')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label for="category">Kategori *</label>
                        <select id="category" name="category" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="makanan" {{ old('category', $menu->category) === 'makanan' ? 'selected' : '' }}>
                                Makanan
                            </option>
                            <option value="minuman" {{ old('category', $menu->category) === 'minuman' ? 'selected' : '' }}>
                                Minuman
                            </option>
                            <option value="dessert" {{ old('category', $menu->category) === 'dessert' ? 'selected' : '' }}>
                                Dessert
                            </option>
                        </select>
                        @error('category')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" placeholder="Contoh: Indomie dengan kuah gurih dan lezat">{{ old('description', $menu->description) }}</textarea>
                        @error('description')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Foto Makanan -->
                    <div class="form-group">
                        <label for="image">Foto Makanan</label>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                        <small style="color: #999;">Format: JPG, PNG, GIF. Max: 2MB (Kosongkan jika tidak ingin
                            mengubah)</small>
                        <div class="current-image">
                            📷 Foto saat ini:
                        </div>
                        <div class="image-preview">
                            <img id="currentImg" src="{{ $menu->image_url }}" alt="{{ $menu->name }}">
                        </div>
                        <div class="image-preview" id="imagePreview" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                        </div>
                        @error('image')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Checkboxes -->
                    <div class="form-group">
                        <label>Pengaturan</label>
                        <div class="checkbox-group">
                            <div class="checkbox-item">
                                <input type="checkbox" id="is_active" name="is_active" value="1"
                                    {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                                <label for="is_active">Aktif</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="is_featured" name="is_featured" value="1"
                                    {{ old('is_featured', $menu->is_featured) ? 'checked' : '' }}>
                                <label for="is_featured">Featured (Top Picks)</label>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-submit">✓ Simpan Perubahan</button>
                        <a href="{{ route('admin.menu.index') }}" class="btn btn-cancel">← Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            const currentImg = document.getElementById('currentImg');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                    currentImg.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
