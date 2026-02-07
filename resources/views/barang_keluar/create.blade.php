<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengeluaran Barang - Warehouse Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f5f5;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            padding: 20px 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 10px 20px;
            display: block;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            padding-left: 30px;
        }
        .sidebar .brand {
            text-align: center;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .navbar-top {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px 10px 0 0;
            font-weight: bold;
        }
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-stok {
            background-color: #e7f3ff;
            border: 1px solid #bdd7ee;
            border-radius: 5px;
            padding: 10px 15px;
            margin-bottom: 15px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="brand">
                    <i class="bi bi-box-seam"></i> WAREHOUSE
                </div>
                <nav class="nav flex-column">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="bi bi-house"></i> Dashboard
                    </a>
                    <a href="{{ route('produk.index') }}" class="nav-link">
                        <i class="bi bi-boxes"></i> Master Produk
                    </a>
                    <a href="{{ route('barang-masuk.index') }}" class="nav-link">
                        <i class="bi bi-arrow-down"></i> Penerimaan Barang
                    </a>
                    <a href="{{ route('barang-keluar.index') }}" class="nav-link active">
                        <i class="bi bi-arrow-up"></i> Pengeluaran Barang
                    </a>
                    <hr style="background: rgba(255,255,255,0.2);">
                    <a href="{{ route('laporan.stok') }}" class="nav-link">
                        <i class="bi bi-file-earmark"></i> Laporan Stok
                    </a>
                    <a href="{{ route('laporan.transaksi') }}" class="nav-link">
                        <i class="bi bi-file-earmark-text"></i> Laporan Transaksi
                    </a>
                    <hr style="background: rgba(255,255,255,0.2);">
                    <form action="{{ route('logout') }}" method="POST" style="padding: 10px 20px;">
                        @csrf
                        <button type="submit" class="nav-link" style="background: none; border: none; text-align: left; width: 100%; padding: 0; color: rgba(255,255,255,0.8);">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <!-- Navbar Top -->
                <div class="navbar-top p-3 mb-4 d-flex justify-content-between align-items-center">
                    <h4 style="margin: 0;">Tambah Pengeluaran Barang</h4>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form Card -->
                <div class="card" style="max-width: 600px;">
                    <div class="card-header">
                        Form Pengeluaran Barang
                    </div>
                    <div class="card-body">
                        <form action="{{ route('barang-keluar.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="produk_id" class="form-label">Produk *</label>
                                <select class="form-select @error('produk_id') is-invalid @enderror" id="produk_id" name="produk_id" required onchange="updateStok()">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach ($produks as $produk)
                                        <option value="{{ $produk->id }}" data-stok="{{ $produk->stok }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                            {{ $produk->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('produk_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="info-stok" id="infoStok">
                                <strong>Stok Tersedia:</strong> <span id="stokTersedia">0</span> unit
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah Barang Keluar *</label>
                                <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required>
                                <small class="text-muted">Stok tidak boleh kurang dari 0</small>
                                @error('jumlah')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('barang-keluar.index') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Pengeluaran</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStok() {
            const select = document.getElementById('produk_id');
            const infoStok = document.getElementById('infoStok');
            const stokTersedia = document.getElementById('stokTersedia');
            
            if (select.value) {
                const selectedOption = select.options[select.selectedIndex];
                const stok = selectedOption.getAttribute('data-stok');
                stokTersedia.textContent = stok;
                infoStok.style.display = 'block';
            } else {
                infoStok.style.display = 'none';
            }
        }
        
        // Panggil saat halaman dimuat jika ada nilai default
        document.addEventListener('DOMContentLoaded', updateStok);
    </script>
</body>
</html>
