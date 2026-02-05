<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Katalog Buku Perpustakaan</h4>
      <p class="card-description"> Cari dan temukan buku berdasarkan kategori atau judul.
      </p>
      
      <div class="form-group">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Masukkan judul buku atau nama penulis..." aria-label="Cari buku">
          <div class="input-group-append">
            <button class="btn btn-sm btn-primary" type="button">Cari</button>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th> Gambar </th>
              <th> Judul Buku </th>
              <th> Lokasi Rak </th>
              <th> Penulis </th>
              <th> Stok </th>
              <th> Aksi </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="py-1">
                <img src="img/1A.jpg" alt="cover" />
              </td>
              <td class="font-weight-bold"> Animal Farm </td>
              <td>
                <label class="badge badge-info">Rak A-12</label>
              </td>
              <td> Alfiah Hasna </td>
              <td>
                <div class="progress">
                  <div class="progress-bar bg-success" role="progressbar" style="width: 80%;" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">Tersedia: 8 eks</small>
              </td>
              <td>
               <a href="?page=cari_buku&file=detail" class='btn btn-outline-primary'>
                <i class='mdi mdi-eye'></i>
               </a>

               <a href="#" class='btn btn-outline-success'>
                <i class='mdi mdi-bookmark-plus'></i>
               </a>
              </td>
      
            </tr>

            <tr>
              <td class="py-1">
                <img src="img/2B.png" alt="cover" />
              </td>
              <td class="font-weight-bold"> Broken strings </td>
              <td>
                <label class="badge badge-info">Rak B-05</label>
              </td>
              <td> Aurelie moremans </td>
              <td>
                <div class="progress">
                  <div class="progress-bar bg-danger" role="progressbar" style="width: 10%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted">Tersedia: 1 eks</small>
              </td>
              <td>
                <a href="?page=cari_buku&file=detail" class='btn btn-outline-primary'>
                <i class='mdi mdi-eye'></i>
               </a>

               <a href="#" class='btn btn-outline-success'>
                <i class='mdi mdi-bookmark-plus'></i>
               </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
