  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="row">
  <div class="col-lg-4"> 
    <div class="card shadow-sm p-4 border-0">
      <form>
        <div class="mb-3">
          <label for="searchAnggota" class="form-label fw-bold">Nama Anggota</label>
          <div class="input-group">
            <input type="text" class="form-control" id="searchAnggota" placeholder="Masukkan nama atau ID...">
             <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="setModalContent('anggota')">
             <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="mb-3">
          <label for="searchBuku" class="form-label fw-bold">Nama Buku</label>
          <div class="input-group">
            <input type="text" class="form-control" id="searchBuku" placeholder="Judul buku atau ISBN...">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="setModalContent('buku')">
             <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="text-muted d-block small fw-bold">TANGGAL PINJAM</label>
            <input type="date" name="tanggal" class="form-control" value="2026-02-02">
          </div>

          <div class="col-md-6 mb-3">
            <label class="text-muted d-block small fw-bold">DURASI (HARI)</label>
            <input type="number" name="durasi" class="form-control" placeholder="0">
          </div>
        </div>
        
        <hr>
        <button type="submit" class="btn btn-success w-100">Simpan Pinjaman</button>
      </form>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="text-primary me-2 bi bi-table"></i>Data Peminjaman Aktif
            </h5>
            <div class="badge bg-primary-subtle text-primary px-3 rounded-pill">Total: 2 Transaksi</div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr class="text-muted small uppercase">
                            <th class="ps-4 py-3" style="width: 30%;">Status & Peminjam</th>
                            <th class="ps-4 py-3" style="width: 30%;">Informasi Buku</th>
                            <th class="ps-4 py-3" style="width: 25%;">Waktu Pinjam</th>
                            <th class="ps-4 py-3" style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark mb-0">Rendi Pangalila</div>
                                <div class="text-muted small">ID Anggota: AGT-202401</div>
                                <span class="badge bg-success-subtle text-success mt-2 border border-success-subtle fw-medium" style="font-size: 0.7rem;">
                                    <i class="bi bi-dot"></i> DIPINJAM
                                </span>
                            </td>
                            <td class="ps-4">
                                <div class="fw-bold text-dark mb-0">Psikologi Uang</div>
                                <div class="text-muted small italic">Morgan Housel</div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="small d-flex align-items-center"><i class="bi bi-calendar-check me-2 text-muted"></i> 29 Jan 2026</span>
                                    <span class="small d-flex align-items-center text-danger fw-bold"><i class="bi bi-calendar-x me-2"></i> 05 Feb 2026</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm border rounded bg-white">
                                    <button class="btn btn-link btn-sm text-success p-2"><i class="bi bi-check2-circle fs-5"></i></button>
                                    <button class="btn btn-link btn-sm text-primary p-2 border-start"><i class="bi bi-pencil-square fs-5"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
  </div>
</div>

<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h1 class="modal-title fs-5 fw-bold" id="staticBackdropLabel">Pilih Data</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0" id="modalBodyContent">
                </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function setModalContent(type) {
    const title = document.getElementById('staticBackdropLabel');
    const content = document.getElementById('modalBodyContent');
    
    if (type === 'anggota') {
        title.innerHTML = '<i class="bi bi-people me-2"></i>Daftar Anggota';
        content.innerHTML = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">ID</th><th>Nama Anggota</th><th class="text-end pe-4">Aksi</th></tr>
                </thead>
                <tbody>
                    <tr><td class="ps-4">AGT-001</td><td>Rendi Pangalila</td><td class="text-end pe-4"><button class="btn btn-sm btn-primary" onclick="selectValue('searchAnggota', 'Rendi Pangalila')">Pilih</button></td></tr>
                    <tr><td class="ps-4">AGT-002</td><td>Siska Kohl</td><td class="text-end pe-4"><button class="btn btn-sm btn-primary" onclick="selectValue('searchAnggota', 'Siska Kohl')">Pilih</button></td></tr>
                </tbody>
            </table>`;
    } else {
        title.innerHTML = '<i class="bi bi-book me-2"></i>Katalog Buku';
        content.innerHTML = `
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th class="ps-4">ISBN</th><th>Judul Buku</th><th class="text-end pe-4">Aksi</th></tr>
                </thead>
                <tbody>
                    <tr><td class="ps-4">978-01</td><td>Psikologi Uang</td><td class="text-end pe-4"><button class="btn btn-sm btn-success" onclick="selectValue('searchBuku', 'Psikologi Uang')">Pilih</button></td></tr>
                    <tr><td class="ps-4">978-02</td><td>Atomic Habits</td><td class="text-end pe-4"><button class="btn btn-sm btn-success" onclick="selectValue('searchBuku', 'Atomic Habits')">Pilih</button></td></tr>
                </tbody>
            </table>`;
    }
}

function selectValue(targetId, value) {
    document.getElementById(targetId).value = value;
    const modalElement = document.getElementById('staticBackdrop');
    const modal = bootstrap.Modal.getInstance(modalElement);
    modal.hide();
}
</script>

</body>
</html>