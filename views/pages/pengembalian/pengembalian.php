<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengembalian Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .bg-primary-subtle { background-color: #e7f1ff; }
        .bg-success-subtle { background-color: #e6f9ed; }
        .bg-danger-subtle { background-color: #fee2e2; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="fw-bold mb-0">Transaksi Pengembalian</h4>
                        <p class="text-muted small mb-0">Kelola buku yang dikembalikan dan hitung denda anggota.</p>
                    </div>
                    <div class="input-group w-25">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="filterInput" class="form-control border-start-0 ps-0" placeholder="Cari nama/buku..." onkeyup="filterTable()">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="text-danger me-2 bi bi-arrow-counterclockwise"></i>Menunggu Pengembalian
                    </h5>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle" id="returnTable">
                            <thead class="table-light">
                                <tr class="text-muted small text-uppercase">
                                    <th class="ps-4 py-3">Peminjam</th>
                                    <th class="py-3">Informasi Buku</th>
                                    <th class="py-3">Tgl Pinjam</th>
                                    <th class="py-3">Deadline</th>
                                    <th class="py-3 text-danger">Potensi Denda</th>
                                    <th class="pe-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="returnList">
                                <tr data-id="1">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark mb-0">Rendi Pangalila</div>
                                        <div class="text-muted small">ID: AGT-202401</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-0">Psikologi Uang</div>
                                        <div class="text-muted small">Morgan Housel</div>
                                    </td>
                                    <td><span class="small">20 Jan 2026</span></td>
                                    <td><span class="small deadline-date">2026-01-27</span></td>
                                    <td><span class="badge bg-danger-subtle text-danger denda-label">Rp 0</span></td>
                                    <td class="text-center pe-4">
                                        <button class="btn btn-success btn-sm px-3 rounded-pill" onclick="prosesKembali(1)">
                                            <i class="bi bi-check2-all me-1"></i> Proses Kembali
                                        </button>
                                    </td>
                                </tr>
                                <tr data-id="2">
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark mb-0">Siska Kohl</div>
                                        <div class="text-muted small">ID: AGT-202402</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark mb-0">Atomic Habits</div>
                                        <div class="text-muted small">James Clear</div>
                                    </td>
                                    <td><span class="small">30 Jan 2026</span></td>
                                    <td><span class="small deadline-date">2026-02-06</span></td>
                                    <td><span class="badge bg-success-subtle text-success denda-label">Rp 0</span></td>
                                    <td class="text-center pe-4">
                                        <button class="btn btn-success btn-sm px-3 rounded-pill" onclick="prosesKembali(2)">
                                            <i class="bi bi-check2-all me-1"></i> Proses Kembali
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
</div>

<div class="modal fade" id="modalSelesai" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h3 class="fw-bold">Buku Dikembalikan!</h3>
                <p class="text-muted">Data peminjaman telah diarsipkan dan stok buku telah diperbarui.</p>
                <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const dendaPerHari = 2000;

    // Fungsi Hitung Denda Saat Halaman Dimuat
    function updateDenda() {
        const rows = document.querySelectorAll('#returnList tr');
        const hariIni = new Date();
        hariIni.setHours(0,0,0,0);

        rows.forEach(row => {
            const deadlineStr = row.querySelector('.deadline-date').innerText;
            const deadline = new Date(deadlineStr);
            const dendaLabel = row.querySelector('.denda-label');
            
            if (hariIni > deadline) {
                const selisihWaktu = hariIni.getTime() - deadline.getTime();
                const selisihHari = Math.ceil(selisihWaktu / (1000 * 3600 * 24));
                const totalDenda = selisihHari * dendaPerHari;
                
                dendaLabel.innerText = "Rp " + totalDenda.toLocaleString('id-ID');
                dendaLabel.classList.replace('bg-success-subtle', 'bg-danger-subtle');
                dendaLabel.classList.replace('text-success', 'text-danger');
            } else {
                dendaLabel.innerText = "Tepat Waktu";
            }
        });
    }

    // Fungsi Filter/Search
    function filterTable() {
        const input = document.getElementById("filterInput").value.toUpperCase();
        const rows = document.getElementById("returnList").getElementsByTagName("tr");

        for (let i = 0; i < rows.length; i++) {
            const textContent = rows[i].textContent || rows[i].innerText;
            rows[i].style.display = textContent.toUpperCase().indexOf(input) > -1 ? "" : "none";
        }
    }

    // Fungsi Proses Tombol Kembali
    function prosesKembali(id) {
        if (confirm("Konfirmasi pengembalian buku ini?")) {
            const row = document.querySelector(`tr[data-id="${id}"]`);
            row.style.transition = "0.5s";
            row.style.opacity = "0";
            row.style.transform = "translateX(20px)";
            
            setTimeout(() => {
                row.remove();
                const modal = new bootstrap.Modal(document.getElementById('modalSelesai'));
                modal.show();
            }, 500);
        }
    }

    // Jalankan kalkulasi denda otomatis
    window.onload = updateDenda;
</script>

</body>
</html>