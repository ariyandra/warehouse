<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Warehouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f5f5f5; }
        .hero { padding: 60px 0; text-align: center; }
        .card { border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero py-5 text-center" style="background: linear-gradient(90deg,#667eea 0%,#764ba2 100%); color:white; border-radius:12px; margin-top:20px; padding:40px;">
            <h1 class="display-5 fw-bold">Warehouse Management</h1>
            <p class="lead">Kelola stok dan transaksi barang dengan mudah dan cepat.</p>
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Register</a>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-box-seam fs-1 text-primary me-3"></i>
                        <div>
                            <h6 class="mb-1">Total Produk</h6>
                            <h3 class="mb-0">{{ $totalProduk ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-stack fs-1 text-success me-3"></i>
                        <div>
                            <h6 class="mb-1">Total Stok</h6>
                            <h3 class="mb-0">{{ $totalStok ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-speedometer2 fs-1 text-warning me-3"></i>
                        <div>
                            <h6 class="mb-1">Aksi Cepat</h6>
                            <p class="mb-0">Login untuk menambah produk, menerima dan mengeluarkan barang.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <h5 class="card-title">Fitur Utama</h5>
                    <ul>
                        <li>Manajemen produk dan stok</li>
                        <li>Penerimaan & pengeluaran barang</li>
                        <li>Laporan stok dan transaksi</li>
                        <li>Role sederhana dan akses kontrol</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
