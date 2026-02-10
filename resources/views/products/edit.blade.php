<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Barang - Warung Aerz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAFAFA !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header-nav {
            background-color: #0F52BA;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo {
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-menu a {
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .main-content {
            flex: 1;
            padding: 3rem 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.9;
        }

        .form-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 3rem;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #333333;
            margin-bottom: 0.5rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 0.75rem;
            border: 1px solid #D7D7D7;
            border-radius: 5px;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
            background-color: #FFFFFF;
            color: #000000;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0F52BA;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .helper-text {
            font-size: 0.75rem;
            color: #999999;
            margin-top: 0.25rem;
        }

        .unit-badge {
            display: inline-block;
            background-color: #E0F2FE;
            color: #0369A1;
            padding: 0.25rem 0.6rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .current-image {
            margin-top: 0.5rem;
        }

        .current-image img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #E0E0E0;
        }

        .current-image.banner-preview img {
            width: 300px;
            height: 100px;
        }

        .current-image p {
            font-size: 0.85rem;
            color: #666666;
            margin-top: 0.5rem;
        }

        .file-upload {
            border: 2px dashed #D7D7D7;
            border-radius: 5px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .file-upload:hover {
            border-color: #0F52BA;
        }

        .file-upload input[type="file"] {
            display: none;
        }

        .file-upload-text {
            color: #666666;
            font-size: 0.9rem;
        }

        .file-upload-text p {
            margin: 0.5rem 0;
            font-weight: 500;
        }

        .submit-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.75rem 3rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: opacity 0.3s;
            margin-top: 1rem;
        }

        .submit-button:hover {
            opacity: 0.9;
        }

        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 4rem;
        }

        .footer-section h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .footer-section p {
            font-size: 0.8rem;
            line-height: 1.4;
            opacity: 0.95;
        }

        @media (max-width: 768px) {
            .header-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-content {
                padding: 2rem 1rem;
            }

            .form-container {
                padding: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <header class="header-nav">
        <div class="logo">Warung Aerz</div>
        <nav>
            <ul class="nav-menu">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </a>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <a href="{{ route('products.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="form-container">
            <h2 class="form-section-title">Edit Barang</h2>

            @if ($errors->any())
                <div style="background-color: #F8D7DA; border: 1px solid #F5C6CB; color: #721C24; padding: 0.75rem; border-radius: 5px; margin-bottom: 1.5rem; font-size: 0.85rem;">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <!-- Nama Barang -->
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input 
                            type="text" 
                            name="name" 
                            placeholder="Nama barang" 
                            value="{{ old('name', $product->name) }}"
                            minlength="3"
                            maxlength="100"
                            required
                        >
                        <div class="helper-text">Minimal 3 karakter, maksimal 100 karakter</div>
                    </div>

                    <!-- Unit & Min Order (Row) -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Satuan *</label>
                            <select name="unit" id="unit" required>
                                <option value="">Pilih Satuan</option>
                                <option value="pcs" {{ old('unit', $product->unit ?? 'pcs') == 'pcs' ? 'selected' : '' }}>Pcs (Satuan)</option>
                                <option value="kg" {{ old('unit', $product->unit ?? '') == 'kg' ? 'selected' : '' }}>Kg (Kilogram)</option>
                                <option value="gram" {{ old('unit', $product->unit ?? '') == 'gram' ? 'selected' : '' }}>Gram</option>
                                <option value="liter" {{ old('unit', $product->unit ?? '') == 'liter' ? 'selected' : '' }}>Liter</option>
                                <option value="ml" {{ old('unit', $product->unit ?? '') == 'ml' ? 'selected' : '' }}>ML (Mililiter)</option>
                            </select>
                            <div class="helper-text">
                                <i class="fas fa-info-circle"></i> 
                                <span id="unit-help">Unit saat ini: <span class="unit-badge">{{ $product->unit_label ?? 'Pcs' }}</span></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Minimum Pembelian *</label>
                            <input 
                                type="number" 
                                name="min_order" 
                                id="min_order"
                                placeholder="Contoh: 0.5 atau 1" 
                                value="{{ old('min_order', $product->min_order ?? 1) }}"
                                step="0.01"
                                min="0.01"
                                required
                            >
                            <div class="helper-text">
                                <i class="fas fa-info-circle"></i> 
                                <span id="min-help">Minimal pembelian produk ini</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stok & Harga (Row) -->
                    <div class="form-row">
                        <div class="form-group">
                            <label>Stok *</label>
                            <input 
                                type="number" 
                                name="stock" 
                                id="stock"
                                placeholder="Stok" 
                                value="{{ old('stock', $product->stock) }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            <div class="helper-text">
                                <i class="fas fa-info-circle"></i> 
                                <span id="stock-help">Stok tersedia (bisa desimal untuk kg/liter)</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Harga *</label>
                            <input 
                                type="number" 
                                name="price" 
                                id="price"
                                placeholder="Harga" 
                                value="{{ old('price', $product->price) }}"
                                min="0"
                                step="0.01"
                                required
                            >
                            <div class="helper-text">
                                <i class="fas fa-info-circle"></i> 
                                <span id="price-help">Harga per {{ $product->unit_label ?? 'satuan' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label>Kategori *</label>
                        <select name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label>Deskripsi (Opsional)</label>
                        <textarea 
                            name="description" 
                            placeholder="Deskripsi produk"
                            maxlength="500"
                        >{{ old('description', $product->description) }}</textarea>
                        <div class="helper-text">Maksimal 500 karakter</div>
                    </div>

                    <!-- Tambahkan setelah section Deskripsi dan sebelum Gambar Produk di edit form -->

                    <!-- ===== DISCOUNT SECTION ===== -->
                    <div class="form-group">
                        <label style="font-size: 1rem; color: #FF6B35; font-weight: 600; margin-bottom: 1rem; display: block;">
                            <i class="fas fa-tag"></i> Pengaturan Diskon (Opsional)
                        </label>
                        
                        <!-- Discount Type -->
                        <div style="margin-bottom: 1rem;">
                            <label style="font-size: 0.9rem;">Tipe Diskon *</label>
                            <select name="discount_type" id="discount_type" required style="background-color: #F8F9FA;">
                                <option value="none" {{ old('discount_type', $product->discount_type ?? 'none') == 'none' ? 'selected' : '' }}>Tidak Ada Diskon</option>
                                <option value="percentage" {{ old('discount_type', $product->discount_type ?? '') == 'percentage' ? 'selected' : '' }}>Diskon Persentase (%)</option>
                                <option value="fixed" {{ old('discount_type', $product->discount_type ?? '') == 'fixed' ? 'selected' : '' }}>Diskon Nominal (Rp)</option>
                            </select>
                            
                            @if($product->hasDiscount())
                            <div style="margin-top: 0.5rem; padding: 0.5rem; background-color: #FFF5E6; border-left: 3px solid #FF6B35; border-radius: 4px;">
                                <small style="color: #FF6B35; font-weight: 600;">
                                    <i class="fas fa-tag"></i> Diskon Aktif Saat Ini: 
                                    @if($product->discount_type === 'percentage')
                                        {{ $product->discount_percentage }}% (Rp {{ number_format($product->discount_amount_rupiah, 0, ',', '.') }})
                                    @else
                                        Rp {{ number_format($product->discount_amount, 0, ',', '.') }}
                                    @endif
                                </small>
                            </div>
                            @endif
                        </div>

                        <!-- Percentage Discount -->
                        <div id="percentage_discount_field" style="display: none; margin-bottom: 1rem;">
                            <label style="font-size: 0.9rem;">Persentase Diskon (0-100%) *</label>
                            <input 
                                type="number" 
                                name="discount_percentage" 
                                id="discount_percentage"
                                placeholder="Contoh: 10" 
                                value="{{ old('discount_percentage', $product->discount_percentage ?? 0) }}"
                                min="0"
                                max="100"
                                step="0.01"
                                style="background-color: #FFF5E6; border-color: #FF6B35;"
                            >
                            <div class="helper-text" style="color: #FF6B35;">
                                <i class="fas fa-info-circle"></i> 
                                Contoh: 10 berarti diskon 10% dari harga asli
                            </div>
                            <div id="percentage_preview" style="margin-top: 0.5rem; padding: 0.75rem; background-color: #E6F7FF; border-left: 3px solid #1890FF; border-radius: 4px; display: none;">
                                <div style="font-size: 0.85rem; color: #0369A1; font-weight: 600;">Preview Diskon:</div>
                                <div style="font-size: 0.9rem; color: #000; margin-top: 0.25rem;">
                                    Harga Asli: Rp <span id="preview_original_price">0</span><br>
                                    Diskon: <span id="preview_percentage_value">0</span>% = Rp <span id="preview_percentage_amount">0</span><br>
                                    <strong style="color: #10B981;">Harga Setelah Diskon: Rp <span id="preview_percentage_final">0</span></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Fixed Discount -->
                        <div id="fixed_discount_field" style="display: none; margin-bottom: 1rem;">
                            <label style="font-size: 0.9rem;">Jumlah Diskon (Rupiah) *</label>
                            <input 
                                type="number" 
                                name="discount_amount" 
                                id="discount_amount"
                                placeholder="Contoh: 5000" 
                                value="{{ old('discount_amount', $product->discount_amount ?? 0) }}"
                                min="0"
                                step="100"
                                style="background-color: #FFF5E6; border-color: #FF6B35;"
                            >
                            <div class="helper-text" style="color: #FF6B35;">
                                <i class="fas fa-info-circle"></i> 
                                Contoh: 5000 berarti potongan langsung Rp 5.000
                            </div>
                            <div id="fixed_preview" style="margin-top: 0.5rem; padding: 0.75rem; background-color: #E6F7FF; border-left: 3px solid #1890FF; border-radius: 4px; display: none;">
                                <div style="font-size: 0.85rem; color: #0369A1; font-weight: 600;">Preview Diskon:</div>
                                <div style="font-size: 0.9rem; color: #000; margin-top: 0.25rem;">
                                    Harga Asli: Rp <span id="preview_fixed_original_price">0</span><br>
                                    Diskon: Rp <span id="preview_fixed_amount">0</span><br>
                                    <strong style="color: #10B981;">Harga Setelah Diskon: Rp <span id="preview_fixed_final">0</span></strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- JavaScript untuk handle discount (tambahkan di bagian script) -->
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const discountType = document.getElementById('discount_type');
                        const percentageField = document.getElementById('percentage_discount_field');
                        const fixedField = document.getElementById('fixed_discount_field');
                        const priceInput = document.getElementById('price');
                        const percentageInput = document.getElementById('discount_percentage');
                        const fixedInput = document.getElementById('discount_amount');
                        
                        // Toggle discount fields
                        function toggleDiscountFields() {
                            const type = discountType.value;
                            
                            percentageField.style.display = 'none';
                            fixedField.style.display = 'none';
                            
                            if (type === 'percentage') {
                                percentageField.style.display = 'block';
                                percentageInput.required = true;
                                fixedInput.required = false;
                            } else if (type === 'fixed') {
                                fixedField.style.display = 'block';
                                fixedInput.required = true;
                                percentageInput.required = false;
                            } else {
                                percentageInput.required = false;
                                fixedInput.required = false;
                            }
                            
                            updatePreview();
                        }
                        
                        // Update discount preview
                        function updatePreview() {
                            const price = parseFloat(priceInput.value) || 0;
                            const type = discountType.value;
                            
                            if (type === 'percentage') {
                                const percentage = parseFloat(percentageInput.value) || 0;
                                const discountAmount = (price * percentage) / 100;
                                const finalPrice = price - discountAmount;
                                
                                document.getElementById('preview_original_price').textContent = price.toLocaleString('id-ID');
                                document.getElementById('preview_percentage_value').textContent = percentage.toFixed(2);
                                document.getElementById('preview_percentage_amount').textContent = discountAmount.toLocaleString('id-ID');
                                document.getElementById('preview_percentage_final').textContent = finalPrice.toLocaleString('id-ID');
                                document.getElementById('percentage_preview').style.display = percentage > 0 && price > 0 ? 'block' : 'none';
                            } else if (type === 'fixed') {
                                const discount = parseFloat(fixedInput.value) || 0;
                                const finalPrice = Math.max(0, price - discount);
                                
                                document.getElementById('preview_fixed_original_price').textContent = price.toLocaleString('id-ID');
                                document.getElementById('preview_fixed_amount').textContent = discount.toLocaleString('id-ID');
                                document.getElementById('preview_fixed_final').textContent = finalPrice.toLocaleString('id-ID');
                                document.getElementById('fixed_preview').style.display = discount > 0 && price > 0 ? 'block' : 'none';
                            }
                        }
                        
                        // Event listeners
                        discountType.addEventListener('change', toggleDiscountFields);
                        priceInput.addEventListener('input', updatePreview);
                        percentageInput.addEventListener('input', updatePreview);
                        fixedInput.addEventListener('input', updatePreview);
                        
                        // Initialize
                        toggleDiscountFields();
                    });
                    </script>

                    <!-- Gambar Produk Saat Ini -->
                    @if($product->image)
                    <div class="form-group">
                        <label>Gambar Produk Saat Ini</label>
                        <div class="current-image">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            <p><i class="fas fa-info-circle"></i> Upload gambar baru untuk mengganti</p>
                        </div>
                    </div>
                    @endif

                    <!-- Upload Gambar Produk Baru -->
                    <div class="form-group">
                        <label>Upload Gambar Produk Baru (Opsional)</label>
                        <label class="file-upload" for="image">
                            <input type="file" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                            <div class="file-upload-text">
                                <i class="fas fa-image" style="font-size: 2rem; color: #0F52BA; margin-bottom: 0.5rem;"></i>
                                <p id="file-name">Pilih gambar produk untuk mengganti</p>
                            </div>
                        </label>
                        <div class="helper-text">Format: JPEG, JPG, PNG, GIF, WEBP | Maksimal 2MB</div>
                    </div>

                    <!-- Gambar Banner Saat Ini -->
                    @if($product->banner_image)
                    <div class="form-group">
                        <label>Gambar Banner Saat Ini</label>
                        <div class="current-image banner-preview">
                            <img src="{{ asset('storage/' . $product->banner_image) }}" alt="Banner {{ $product->name }}">
                            <p><i class="fas fa-info-circle"></i> Gambar ini digunakan untuk carousel di landing page</p>
                        </div>
                    </div>
                    @endif

                    <!-- Upload Gambar Banner Baru -->
                    <div class="form-group">
                        <label>Upload Gambar Banner Baru (Opsional)</label>
                        <label class="file-upload" for="banner_image" style="border-color: #FF6B35;">
                            <input type="file" id="banner_image" name="banner_image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                            <div class="file-upload-text">
                                <i class="fas fa-panorama" style="font-size: 2rem; color: #FF6B35; margin-bottom: 0.5rem;"></i>
                                <p id="banner-file-name">Pilih gambar banner untuk carousel</p>
                                <small style="color: #999; font-size: 0.8rem;">Ukuran ideal: 1200x400px • Maksimal 5MB</small>
                            </div>
                        </label>
                        <div class="helper-text">Format: JPEG, JPG, PNG, GIF, WEBP | Maksimal 5MB</div>
                    </div>
                </div>

                <button type="submit" class="submit-button">
                    <i class="fas fa-save"></i> Update Barang
                </button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong</p>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Alamat kami</h3>
                <p>Jl.Citarip barat Kec.Bojongkolor kaler</p>
            </div>
        </div>
    </footer>

    <script>
        // Product image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                document.getElementById('file-name').textContent = fileName;
            }
        });

        // Banner image preview
        document.getElementById('banner_image').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                document.getElementById('banner-file-name').textContent = fileName;
            }
        });

        // Unit change handler
        document.getElementById('unit').addEventListener('change', function(e) {
            const unit = e.target.value;
            const unitHelp = document.getElementById('unit-help');
            const minHelp = document.getElementById('min-help');
            const stockHelp = document.getElementById('stock-help');
            const priceHelp = document.getElementById('price-help');
            const stockInput = document.getElementById('stock');

            let unitLabel = 'Pcs';
            let minExample = '1';
            let stockExample = 'integer';

            switch(unit) {
                case 'kg':
                    unitLabel = 'Kg';
                    minExample = '0.5 atau 1';
                    stockExample = 'desimal (contoh: 10.5 kg)';
                    stockInput.step = '0.01';
                    break;
                case 'gram':
                    unitLabel = 'Gram';
                    minExample = '100 atau 250';
                    stockExample = 'integer atau desimal';
                    stockInput.step = '1';
                    break;
                case 'liter':
                    unitLabel = 'Liter';
                    minExample = '0.5 atau 1';
                    stockExample = 'desimal (contoh: 5.5 liter)';
                    stockInput.step = '0.01';
                    break;
                case 'ml':
                    unitLabel = 'ML';
                    minExample = '250 atau 500';
                    stockExample = 'integer atau desimal';
                    stockInput.step = '1';
                    break;
                default:
                    unitLabel = 'Pcs';
                    minExample = '1';
                    stockExample = 'integer (contoh: 100 pcs)';
                    stockInput.step = '1';
            }

            unitHelp.innerHTML = `Unit: <span class="unit-badge">${unitLabel}</span>`;
            minHelp.textContent = `Contoh: ${minExample} ${unitLabel.toLowerCase()}`;
            stockHelp.textContent = `Stok tersedia (${stockExample})`;
            priceHelp.textContent = `Harga per ${unitLabel.toLowerCase()}`;
        });

        // Success message
        @if(session('success'))
            Swal.fire({
                html: `
                    <div style="padding: 1rem 0;">
                        <h2 style="font-size: 1.25rem; font-weight: 600; color: #000000; margin-bottom: 1.5rem;">
                            Kamu berhasil mengupdate data
                        </h2>
                        <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
                            <div style="width: 80px; height: 80px; background-color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-check" style="font-size: 3rem; color: #FFFFFF;"></i>
                            </div>
                        </div>
                    </div>
                `,
                confirmButtonText: 'Lanjut',
                confirmButtonColor: '#0F52BA'
            });
        @endif
    </script>
</body>
</html>