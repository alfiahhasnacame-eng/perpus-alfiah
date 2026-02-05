<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --admin-color: #6366f1; }
        .card { border-radius: 15px; border: none; }
        .badge-admin { background-color: #e0e7ff; color: #4338ca; }
        .badge-staff { background-color: #f0fdf4; color: #166534; }
        .avatar-petugas {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #6366f1, #a855f7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold"><i class="bi bi-shield-lock-fill text-indigo me-2" style="color: var(--admin-color);"></i>Data Petugas</h3>
            <p class="text-muted small">Kelola hak akses dan informasi akun pengelola perpustakaan.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-dark px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPetugas">
                <i class="bi bi-plus-lg me-2"></i>Tambah Petugas
            </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-muted small">
                            <th class="ps-4 py-3">Petugas</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">Role / Level</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-petugas me-3">AD</div>
                                    <div>
                                        <div class="fw-bold">Administrator Utama</div>
                                        <div class="text-muted small">admin@per