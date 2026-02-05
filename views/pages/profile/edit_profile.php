<div class="row">
    <div class="col-lg-4">
        <div class="card card-dash bg-white shadow-sm p-4 text-center">
            <div class="profile-img-container mb-3">
                <img src="img/putdang_terbaik.jpg" class="img img-fluid rounded-circle" style="height: 100px; width: 100px;"> 
            </div>
            <h4 class="text-dark font-weight-bold">putri_padang</h4>
            <p class="text-muted small">Sedang mengubah profil...</p>
            <div class="mb-3">
                <label for="foto" class="form-label small">Pilih Foto Baru</label>
                <input class="form-control form-control-sm" type="file" id="foto">
            </div>
        </div> 
    </div>
    <div class="col-lg-8">
        <div class="card card-dash bg-white shadow-sm p-4">
            <h5 class="mb-4 border-bottom pb-2">IDENTITAS</h5>
            
            <form action="proses_edit.php" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted d-block small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="putri_padang">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted d-block small">Email</label>
                        <input type="email" name="email" class="form-control" value="putri_padang@smk.sch.id">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted d-block small">NIP / ID Anggota</label>
                        <input type="text" class="form-control bg-light" value="12845782 9948927 6 372" readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted d-block small">Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ganti">
                    </div>
                </div>  

                <div class="mt-4 border-top pt-3 d-flex justify-content-end gap-2">
                    <a href="?page=profile" class="btn btn-light btn-sm rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4">
                        <i class="mdi mdi-content-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>