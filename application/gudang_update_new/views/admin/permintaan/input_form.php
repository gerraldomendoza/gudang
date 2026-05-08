<?php $this->load->view("template/head.php") ?>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php $this->load->view("template/sidebar.php") ?>
            <!-- / Menu -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php $this->load->view("template/navbar.php") ?>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a
                                    href="<?php echo base_url('pengadaan')?>">List Pengadaan</a> ></span> Input Pengadaan</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Tambah Pengadaan Barang</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <form action="<?php echo base_url('pengadaan/store'); ?>" method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl_pengadaan">Tanggal Pengadaan</label>
                                                <div class="col-sm-10">
                                                    <input type="date" class="form-control" id="tgl_pengadaan"
                                                        name="tgl_pengadaan" value="" required />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="id_supplier">Supplier</label>
                                                <div class="col-sm-10">
                                                    <select class="form-select" id="id_supplier" name="id_supplier" required>
                                                        <?php foreach ($suppliers as $supplier): ?>
                                                            <option value="<?php echo $supplier['id_supplier']; ?>"><?php echo $supplier['nama_supplier']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Pilih Barang</label>
                                                <div class="col-sm-10">
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBarang">Pilih Barang</button>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_batch">No Batch</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="no_batch" name="no_batch" placeholder="No Batch" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="stok_global">Jumlah</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="stok_global" name="stok_global" placeholder="Stok Global" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="harga">Harga</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Harga" />
                                                </div>
                                            </div>                                             
                                            <!-- Keranjang Pengadaan -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_pengadaan">Keranjang Pengadaan</label>
                                                <div class="col-sm-10">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>                                                                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah</th>
                                                                <th>Harga</th>
                                                                <th>Subtotal</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                            <!-- Isi Keranjang Pengadaan akan ditambahkan melalui JavaScript -->
                                                        </tbody>
                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->
                                                    <button type="button" class="btn btn-success" onclick="tambahBarang()">Tambah Barang</button>
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Simpan Pengadaan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>       
            </div>
        </div>
    </div>
    <!--MODAL BARANG-->
      <div class="modal fade" id="modalBarang" tabindex="-1" aria-labelledby="modalBarangLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="exampleModalLabel4">Modal title</h5>
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                              ></button>
                            </div>
                            <div class="modal-body">
                              <table class="table">
                                  <thead>
                                      <tr>
                                          <th>Pilih</th>                                                                                  
                                          <th>Kode Barang</th>
                                          <th>Nama Barang</th>                                          
                                          <th>Stok</th>
                                      </tr>
                                  </thead>
                                  <tbody>                                    
                                      <?php $no=1;
                                            foreach ($barang as $item): ?>
                                      <tr>
                                          <td><input type="checkbox" name="selected_barang[]" value="<?php echo $item['kode_barang']; ?>"></td>                                                                            
                                          <td><?php echo $item['nama_barang']; ?></td>
                                          <td><?php echo $item['stok_global']; ?></td>
                                          <td><?php echo $item['harga']; ?></td>
                                          
                                      </tr>
                                      <?php endforeach; ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="modal-footer">
                              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                              <button type="button" class="btn btn-primary" onclick="tambahKeKeranjang()">Tambah ke Keranjang</button>
                          </div>

                          </div>
                        </div>
                      </div>


<script>
function tambahKeKeranjang() {
    var checkboxes = document.getElementsByName("selected_barang[]");
    var keranjang = document.getElementById("keranjang_pengadaan");
    
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            var kode_barang = checkboxes[i].value;
            var nama_barang = checkboxes[i].parentNode.nextElementSibling.textContent;
            var stok_global = checkboxes[i].parentNode.nextElementSibling.nextElementSibling.textContent;
            var harga = checkboxes[i].parentNode.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            
            var newRow = "<tr>" +
                "<td>" + kode_barang + "</td>" +
                "<td>" + nama_barang + "</td>" +
                "<td>" + stok_global + "</td>" +
                "<td>" + harga + "</td>" +
                "<td>" + harga*stok_global + "</td>" +
                "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)'>Hapus</button></td>" +
                "</tr>";
            
            keranjang.innerHTML += newRow;
        }
    }
}
</script>

</body>
<?php $this->load->view("template/footer.php") ?> 
