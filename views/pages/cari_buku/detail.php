<div class="row">
  <div class="col-lg-4">
    <div class="card card-dash bg-white shadow-sm p-4 text-center">
      <div class="book-img-container mb-3">
        <img src="img/1A.jpg" class="img img-fluid rounded shadow" style="max-height: 300px; width: auto;"> 
      </div>
      <h4 class="text-dark font-weight-bold">Animal farm</h4>
      <p class="text-muted small">ISBN:</p>
      
      <button class="btn btn-primary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePinjam" aria-expanded="false" aria-controls="collapsePinjam">
  <i class="mdi mdi-bookmark"></i> Pinjam Buku
</button>

<a class="btn btn-outline-secondary btn-sm rounded-pill"    href="?page=cari_buku">
  <i class="mdi mdi-arrow-left"></i> Kembali
</a>

<div class="collapse mt-3" id="collapsePinjam">
  <div class="card card-body border-primary shadow-sm" style="background-color: #f8f9fa;">
    <h6 class="font-weight-bold text-primary"><i class="mdi mdi-information-outline"></i> Konfirmasi Peminjaman</h6>
    <p class="small text-muted">Silakan isi estimasi tanggal pengembalian di bawah ini:</p>
    
    <form action="proses_pinjam.php" method="POST">
      <input type="hidden" name="id_buku" value="<?php echo $buku['id']; ?>">
      
      <div class="mb-3">
        <label class="small font-weight-bold">Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" class="form-control form-control-sm" required>
      </div>
      
      <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="collapse" data-bs-target="#collapsePinjam">Batal</button>
        <button type="submit" class="btn btn-success btn-sm">Konfirmasi Pinjam</button>
      </div>
    </form>
  </div>
</div>
       
    </div> 
  </div>

  <div class="col-lg-8">
    <div class="card card-dash bg-white shadow-sm p-4">
      <h5 class="mb-4 border-bottom pb-2">Detail Informasi Buku</h5>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="text-muted d-block small">Penulis / Pengarang</label>
          <span class="font-weight-bold">George orwell</span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="text-muted d-block small">Genre</label>
          <span class="font-weight-bold text-primary">politik satire</span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="text-muted d-block small">Tahun Terbit</label>
          <span class="font-weight-bold">1923</span>
        </div>
        <div class="col-md-6 mb-3">
          <label class="text-muted d-block small">Stok Tersedia</label>
          <span class="font-weight-bold"> unlimitid stok</span>
        </div>
        <div class="col-12 mb-3">
          <label class="text-muted d-block small">Sinopsis / Deskripsi</label>
          <p class="text-dark mt-1" style="text-align: justify;">
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
          </p>
        </div>
      </div>  
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>