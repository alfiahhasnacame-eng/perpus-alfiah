<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Perpustakaan - Full Alert Mode</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background-color: #f4f7fa; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table img { width: 45px; height: 60px; object-fit: cover; border-radius: 5px; }
        .progress { height: 8px; border-radius: 10px; margin-bottom: 5px; }
        .btn-action { margin-right: 5px; }
        .badge-info { background-color: #17a2b8; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body p-5">
                <h4 class="card-title fw-bold text-primary">Katalog Buku Perpustakaan</h4>
                <p class="card-description text-muted">Cari dan temukan buku berdasarkan kategori atau judul.</p>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Masukkan judul buku atau nama penulis..." aria-label="Cari buku">
                            <button class="btn btn-primary" type="button">
                                <i class="mdi mdi-magnify"></i> Cari
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th> Gambar </th>
                                <th> Judul Buku </th>
                                <th> Lokasi Rak </th>
                                <th> Penulis </th>
                                <th> Stok </th>
                                <th class="text-center"> Aksi </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-1">
                                    <img src="https://via.placeholder.com/45x60?text=A" alt="cover" />
                                </td>
                                <td class="fw-bold"> Animal Farm </td>
                                <td><span class="badge-info">Rak A-12</span></td>
                                <td> Alfiah Hasna </td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 80%;"></div>
                                    </div>
                                    <small class="text-muted">Tersedia: 8 eks</small>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-outline-secondary btn-sm btn-action"><i class="mdi mdi-pencil"></i></button>
                                    <button class="btn btn-outline-primary btn-sm btn-action"><i class="mdi mdi-eye"></i></button>
                                    <button onclick="hapusBuku('Animal Farm')" class="btn btn-outline-danger btn-sm">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </td>
                            </tr>

                            <tr>
                                <td class="py-1">
                                    <img src="https://via.placeholder.com/45x60?text=B" alt="cover" />
                                </td>
                                <td class="fw-bold"> Broken Strings </td>
                                <td><span class="badge-info">Rak B-05</span></td>
                                <td> Aurelie Moremans </td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 10%;"></div>
                                    </div>
                                    <small class="text-muted">Tersedia: 1 eks</small>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-outline-secondary btn-sm btn-action"><i class="mdi mdi-pencil"></i></button>
                                    <button class="btn btn-outline-primary btn-sm btn-action"><i class="mdi mdi-eye"></i></button>
                                    <button onclick="hapusBuku('Broken Strings')" class="btn btn-outline-danger btn-sm">
                                        <i class="mdi mdi-trash-can-outline"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hapusBuku(judul) {
    // Tahap 1: Munculkan Konfirmasi (Switch Alert)
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: "Apakah Anda yakin ingin menghapus buku '" + judul + "'?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        
        // Tahap 2: Logika Percabangan (Switch Logic)
        if (result.isConfirmed) {
            // Jika Klik Ya -> Tampilkan Notifikasi Sukses
            Swal.fire({
                title: 'Terhapus!',
                text: 'Buku ' + judul + ' telah dihapus dari sistem.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });

            // Catatan: Di sini biasanya kamu menambahkan kode AJAX 
            // untuk menghapus data dari database secara real-time.
            
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Jika Klik Batal -> Tampilkan Notifikasi Pembatalan
            Swal.fire({
                title: 'Dibatalkan',
                text: 'Aksi penghapusan buku dibatalkan.',
                icon: 'error',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.bundle.min.js"></script>
</body>
</html>