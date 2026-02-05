<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .bg-indigo-subtle { background-color: #e0e7ff; color: #4338ca; }
        .table-hover tbody tr:hover { background-color: #f8fafc; transition: 0.2s; }
        .card { border-radius: 12px; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Transaksi</h3>
            <p class="text-muted">Arsip data peminjaman dan pengembalian buku yang telah selesai.</p>
        </div>
        <div class="col-md-6 text-md-end d-flex align-items-center justify-content-md-end gap-3">
            <div class="p-3 bg-white shadow-sm rounded-3 border-start border-4 border-success text-start">
                <small class="text-muted d-block">Buku Kembali</small>
                <span class="fw-bold fs-5">128</span>
            </div>
            <div class="p-3 bg-white shadow-sm rounded-3 border-start border-4 border-warning text-start">
                <small class="text-muted d-block">Total Denda</small>
                <span class="fw-bold fs-5 text-warning">Rp 450.000</span>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control bg-light border-0" id="historiSearch" placeholder="Cari nama atau judul..." onkeyup="searchHistori()">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select bg-light border-0" id="filterStatus" onchange="searchHistori()">
                        <option value="">Semua Status</option>
                        <option value="Tepat Waktu">Tepat Waktu</option>
                        <option value="Terlambat">Terlambat</option>
                    </select>
                </div>
                <div class="col-md-5 text-md-end">
                    <button class="btn btn-outline-secondary rounded-pill px-4" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Cetak Laporan
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableHistori">
                    <thead class