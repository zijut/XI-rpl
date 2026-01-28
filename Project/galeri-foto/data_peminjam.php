<?php 
    include'../config/koneksi.php';

    $sql = "SELECT * FROM barang";
    $sql1 = "SELECT * FROM peminjam";
    $query = mysqli_query($conn, $sql);
    $query1 = mysqli_query($conn, $sql1);
    

?>
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Peminjaman Alat</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
                    <div class="form-group">
                        <label for="inputNamaAlat">Nama Alat</label>
                        <input type="text" class="form-control" id="inputNamaAlat">
                        
                    </div>
                    <div class="form-group">
                        <label for="inputJumlahBarang">Jumlah Barang</label>
                        <input type="number" class="form-control" id="inputJumlahBarang">
                    </div>
                    <div class="form-group">
                        <label for="inputDurasiPeminjaman">Durasi Peminjaman</label>
                        <input type="number" class="form-control" id="inputDurasiPeminjaman">
                    </div>
                    <div class="form-group">
                        <label for="inputTanggalPeminjaman">Tanggal Peminjaman</label>
                        <input type="date" class="form-control" id="inputTanggalPeminjaman">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>



<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Data Peminjaman Alat</h1>












<!-- DataTables Example -->
<div class="card shadow mb-4">
    
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">List Buku </h6>
    </div>

    

        
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered display nowrap" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat</th>
                        <th>Jumlah Barang</th>
                        <th>Durasi Peminjaman</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                

                <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_array($query)):
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_barang']; ?></td>
                        <td><?php echo $data['jumlah_barang']; ?></td>
                        <td>3 Jam</td>
                        <td>21 Januari 2025</td>
                        <td>
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editmodal">
                             Ubah
                            </button>
                        </td>

                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            
        </div>
    </div>
          <div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
                    <div class="form-group">
                        <label for="inputNamaAlat">Nama Alat</label>
                        <input type="text" class="form-control" id="inputNamaAlat">
                        
                    </div>
                    <div class="form-group">
                        <label for="inputJumlahBarang">Jumlah Barang</label>
                        <input type="number" class="form-control" id="inputJumlahBarang">
                    </div>
                    <div class="form-group">
                        <label for="inputDurasiPeminjaman">Durasi Peminjaman</label>
                        <input type="number" class="form-control" id="inputDurasiPeminjaman">
                    </div>
                    <div class="form-group">
                        <label for="inputTanggalPeminjaman">Tanggal Peminjaman</label>
                        <input type="date" class="form-control" id="inputTanggalPeminjaman">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>          
    
</div>
<div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered display nowrap" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama peminjam</th>
                        <th>nis</th>
                        <th>no telepom</th>
                        <th>email peminjam</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                

                <tbody>
                <?php
                $no = 1;
                while ($data = mysqli_fetch_array($query1)):
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama_peminjam']; ?></td>
                        <td><?php echo $data['nis']; ?></td>
                        <td><?php echo $data['no_telp']; ?></td>
                        <td><?php echo $data['email_peminjam']; ?></td>
                        <td>
                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editmodal">
                             Ubah
                            </button>
                        </td>

                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            
        </div>
    </div>
        

