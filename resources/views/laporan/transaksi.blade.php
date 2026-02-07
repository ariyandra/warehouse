<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Warehouse Management System</title>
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
        .table {
            margin-bottom: 0;
        }
        .btn-action {
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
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
        .badge {
            padding: 5px 10px;
        }
        .table thead {
            background-color: #f8f9fa;
        }
        .table-hover tbody tr:hover {
            background-color: #f0f0f0;
        }
        .summary-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            text-align: center;
        }
        .summary-box h5 {
            color: #666;
            margin-bottom: 10px;
        }
        .summary-box h3 {
            color: #667eea;
            font-weight: bold;
        }
        .section-title {
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            padding: 10px;
            background: #f0f0f0;
            border-left: 4px solid #667eea;
        }
        /* Print styles: hide UI and show only printable area */
        @media print {
            body * { visibility: hidden; }
            .printable, .printable * { visibility: visible; }
            .printable { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
            .printable table { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar no-print">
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
                    <a href="{{ route('barang-keluar.index') }}" class="nav-link">
                        <i class="bi bi-arrow-up"></i> Pengeluaran Barang
                    </a>
                    <hr style="background: rgba(255,255,255,0.2);">
                    <a href="{{ route('laporan.stok') }}" class="nav-link">
                        <i class="bi bi-file-earmark"></i> Laporan Stok
                    </a>
                    <a href="{{ route('laporan.transaksi') }}" class="nav-link active">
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
                <div class="navbar-top p-3 mb-4 d-flex justify-content-between align-items-center no-print">
                    <h4 style="margin: 0;">Laporan Transaksi Barang Masuk & Keluar</h4>
                    <button onclick="window.print()" class="btn btn-primary btn-action no-print">
                        <i class="bi bi-printer"></i> Cetak
                    </button>
                </div>

                <div class="printable">

                <!-- Summary -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="summary-box">
                            <h5>Total Barang Masuk</h5>
                            <h3>{{ $barangMasuks->sum('jumlah') }}</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box">
                            <h5>Total Barang Keluar</h5>
                            <h3>{{ $barangKeluars->sum('jumlah') }}</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box">
                            <h5>Net Stok</h5>
                            <h3>{{ $barangMasuks->sum('jumlah') - $barangKeluars->sum('jumlah') }}</h3>
                        </div>
                    </div>
                </div>

                <!-- Barang Masuk -->
                <div class="section-title">
                    <i class="bi bi-arrow-down"></i> Laporan Barang Masuk (Penerimaan)
                </div>
                <div class="card mb-4">
                    <div class="card-body p-0">
                        @if ($barangMasuks->count() > 0)
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Produk</th>
                                        <th style="width: 12%">Jumlah</th>
                                        <th>Keterangan</th>
                                        <th style="width: 15%">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangMasuks as $masuk)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $masuk->produk->nama_produk ?? '-' }}</td>
                                            <td>
                                                <span class="badge bg-success">{{ $masuk->jumlah }} unit</span>
                                            </td>
                                            <td>{{ $masuk->keterangan ?? '-' }}</td>
                                            <td>{{ $masuk->created_at->format('d-m-Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                                        <td colspan="2">TOTAL</td>
                                        <td><span class="badge bg-success">{{ $barangMasuks->sum('jumlah') }} unit</span></td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <div class="p-4 text-center">
                                <p class="text-muted">Belum ada data penerimaan barang.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Barang Keluar -->
                <div class="section-title">
                    <i class="bi bi-arrow-up"></i> Laporan Barang Keluar (Pengeluaran)
                </div>
                <div class="card">
                    <div class="card-body p-0">
                        @if ($barangKeluars->count() > 0)
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Produk</th>
                                        <th style="width: 12%">Jumlah</th>
                                        <th>Keterangan</th>
                                        <th style="width: 15%">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangKeluars as $keluar)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $keluar->produk->nama_produk ?? '-' }}</td>
                                            <td>
                                                <span class="badge bg-danger">{{ $keluar->jumlah }} unit</span>
                                            </td>
                                            <td>{{ $keluar->keterangan ?? '-' }}</td>
                                            <td>{{ $keluar->created_at->format('d-m-Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                                        <td colspan="2">TOTAL</td>
                                        <td><span class="badge bg-danger">{{ $barangKeluars->sum('jumlah') }} unit</span></td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <div class="p-4 text-center">
                                <p class="text-muted">Belum ada data pengeluaran barang.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Catatan Laporan -->
                <div class="card mt-4">
                    <div class="card-body">
                        <p class="text-muted mb-0">
                            <strong>Catatan:</strong> Laporan ini menampilkan semua transaksi barang masuk dan keluar yang tercatat dalam sistem. Data diperbarui per {{ now()->format('d-m-Y H:i') }}.
                        </p>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
