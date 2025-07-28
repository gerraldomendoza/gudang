<?php $this->load->view("unit/template/head.php") ?>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php $this->load->view("unit/template/sidebar.php") ?>
            <!-- / Menu -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php $this->load->view("unit/template/navbar.php") ?>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a
                                    href="<?php echo base_url('laporan')?>">Laporan Barang Keluar Unit</a> ></span>Barang Keluar</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Cetak Laporan Barang Keluar</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">                                        
                                        <form id="form_laporan" action="<?php echo base_url('report/cetak_barang_keluar'); ?>" method="post" target="_blank">
                                            <div class="row mb-3">
                                            <?php $unique_id = 'ID' . substr(time(), 0, 13) . mt_rand(100, 999);?>                                            
                                                <label class="col-sm-2 col-form-label" for="tgl">Tanggal Pengeluaran</label>
                                                <div class="col-sm-3">                                                    
                                                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" />                                                
                                                </div>
                                                <div class="col-sm-3">                                                    
                                                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" />                                                
                                                </div>
                                            </div>                                                                                        
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">                                                    
                                                    <button type="submit" class="btn btn-primary" value="Submit">Cetak Laporan</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="content-wrapper">                    
            <div class="col-xxl">
              <div class="card mb-4">                                    
                <h5 class="card-header">List Barang Keluar</h5>
                <div class="card-body">
                  <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Tanggal Keluar</th>
                          <th>No Batch  </th>
                          <th>Kode Barang</th>
                          <th>Nama Barang</th>
                          <th>Jumlah Keluar</th>
                          <th>Harga Satuan</th>                          
                          <th>Total Harga</th>                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                          $no = 1;
                          foreach($pengeluaran_report as $dp) {
                        ?>
                        <tr>
                          <td><?php echo $no++; ?></td>
                          <td><strong><?php echo $dp->tanggal; ?></strong></a></td>
                          <td><?php echo $dp->no_batch; ?></td>
                          <td><?php echo $dp->kode_barang; ?></td>
                          <td><?php echo $dp->nama_barang;?></td>   
                          <td><?php echo $dp->jumlah_pengeluaran;?></td>                        
                          <td><?php echo $dp->harga;?></td>                        
                          <td><?php echo $dp->harga*$dp->jumlah_pengeluaran;?></td>                        
                        </tr>
                        <?php } ?>                      
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
            <!-- <div class="card">
                <h5 class="card-header">List Pengadaan Barang</h5>
                <div class="card-body">
                  <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode Barang</th>
                          <th>Nama Barang  </th>
                          <th>STN</th>
                          <th>Jumlah Barang</th>
                          <th>Harga Satuan</th>
                          <th>Total Harga</th>                          
                        </tr>                                                                        
                      </thead>


                        <tbody>
                        <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>Belum ada data..</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        </tr>                                           
                      </tbody>                   
                    </table>
                  </div>
                </div>
              </div>
                    </div>
                </div>
                <?php
$tgl_awal = isset($tgl_awal) ? $tgl_awal : null;
$tgl_akhir = isset($tgl_akhir) ? $tgl_akhir : null;
?>           
<?php if ($tgl_awal && $tgl_akhir) : ?>   
                <div class="card">
                <h5 class="card-header">List Pengadaan Barang</h5>
                <div class="card-body">
                  <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode Barang</th>
                          <th>Nama Barang  </th>
                          <th>STN</th>
                          <th>Jumlah Barang</th>
                          <th>Harga Satuan</th>
                          <th>Total Harga</th>                          
                        </tr>                                                                        
                      </thead>
                      <tbody>
                        <?php
                          $no = 1;
                          foreach($pengadaan as $dp) {
                        ?>
                        <tr>
                          <td><?php echo $no++; ?></td>
                          <td><strong><?php echo $dp['kode_barang']; ?></strong></td>
                          <td><strong><?php echo $dp['nama_barang']; ?></strong></td>
                          <td><strong><?php echo $dp['satuan']; ?></strong></td>
                          <td><?php echo $dp['stok_batch']; ?></td>
                          <td><?php echo $dp['harga']; ?></td>
                          <td><?php echo $dp['total_harga'];?></td>   
                        </tr>
                        <?php } ?>                      
                      </tbody>                      
                    </table>
                  </div>
                </div>
              </div>
                    </div>
                </div>    
<?php endif; ?>                         -->
<script>
   var nomor = 1; // Variable untuk nomor urut pada keranjang
var keranjang = []; // Array untuk menyimpan barang-barang dalam keranjang

function tambahBarang() {
    var kode_barang = document.getElementById("kode_barang").value;
    var tgl_pengadaan = document.getElementById("tgl_pengadaan").value;
    var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
    var no_batch = document.getElementById("no_batch").value;
    var stok_batch = document.getElementById("stok_batch").value;
    var harga = parseFloat(document.getElementById("harga").value.replace(',', '.')); // Mengganti koma dengan titik jika ada
    var subtotal = stok_batch * harga; // Menghitung subtotal

    // Menambahkan barang ke dalam keranjang
    var barang = {
        kode_barang: kode_barang,
        tgl_pengadaan: tgl_pengadaan,
        nama_barang: nama_barang,
        no_batch: no_batch,
        stok_batch: stok_batch,
        harga: harga,
        subtotal: subtotal
    };

    keranjang.push(barang); // Menambahkan barang ke dalam array keranjang

    // Membuat baris baru dalam tabel keranjang
    var newRow = "<tr>" +
        "<td>" + nomor + "</td>" +
        "<td>" + no_batch + "</td>" +
        "<td>" + kode_barang + "</td>" +
        "<td>" + nama_barang + "</td>" +
        "<td>" + stok_batch + "</td>" +
        "<td>" + harga + "</td>" +
        "<td>" + subtotal + "</td>" +
        "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)' data-index='" + (keranjang.length - 1) + "'>Hapus</button></td>" +
        "</tr>";

    // Menambahkan baris baru ke dalam tabel
    document.getElementById("keranjang_pengadaan").innerHTML += newRow;

    // Increment nomor untuk item berikutnya
    nomor++;
}

function hapusBarang(button) {
    // Mendapatkan indeks baris yang akan dihapus
    var index = button.dataset.index;

    // Hapus barang dari array keranjang
    keranjang.splice(index, 1);

    // Hapus baris tabel yang terkait dengan tombol hapus yang ditekan
    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
}



// Fungsi untuk mengirimkan data keranjang saat mengirimkan formulir
function kirimFormulir() {
    // Buat elemen input tersembunyi untuk setiap barang dalam keranjang
    for (var i = 0; i < keranjang.length; i++) {
        var barang = keranjang[i];
        var inputKodeBarang = document.createElement("input");
        inputKodeBarang.type = "hidden";
        inputKodeBarang.name = "detail_pengadaan[" + i + "][kode_barang]"; // Gunakan array untuk menangani beberapa barang
        inputKodeBarang.value = barang.kode_barang;
        document.getElementById("form_pengadaan").appendChild(inputKodeBarang);

        var inputNamaBarang = document.createElement("input");
        inputNamaBarang.type = "hidden";
        inputNamaBarang.name = "detail_pengadaan[" + i + "][nama_barang]";
        inputNamaBarang.value = barang.nama_barang;
        document.getElementById("form_pengadaan").appendChild(inputNamaBarang);

        var inputStokBatch = document.createElement("input");
        inputStokBatch.type = "hidden";
        inputStokBatch.name = "detail_pengadaan[" + i + "][stok_batch]";
        inputStokBatch.value = barang.stok_batch;
        document.getElementById("form_pengadaan").appendChild(inputStokBatch);

        var inputHarga = document.createElement("input");
        inputHarga.type = "hidden";
        inputHarga.name = "detail_pengadaan[" + i + "][harga]";
        inputHarga.value = barang.harga;
        document.getElementById("form_pengadaan").appendChild(inputHarga);

        var inputNoBatch = document.createElement("input");
        inputNoBatch.type = "hidden";
        inputNoBatch.name = "detail_pengadaan[" + i + "][no_batch]";
        inputNoBatch.value = barang.no_batch;
        document.getElementById("form_pengadaan").appendChild(inputNoBatch);

        var tglPengadaan = document.createElement("input");
        tglPengadaan.type = "hidden";
        tglPengadaan.name = "detail_pengadaan[" + i + "][tgl_pengadaan]";
        tglPengadaan.value = barang.tgl_pengadaan;
        document.getElementById("form_pengadaan").appendChild(tglPengadaan);

        // Lanjutkan untuk membuat elemen input tersembunyi untuk atribut lainnya dari barang
    }

    // Kirim formulir
    document.getElementById("form_pengadaan").submit();
}

// Mendapatkan tanggal saat ini
var today = new Date();

// Mendapatkan tanggal dalam format YYYY-MM-DD
var date = today.getFullYear()+'-'+(today.getMonth()+1).toString().padStart(2, '0')+'-'+today.getDate().toString().padStart(2, '0');

// Menetapkan nilai tanggal ke elemen input
document.getElementById("tgl_pengadaan").value = date;

</script>
  </body>              
                <?php $this->load->view("unit/template/footer.php") ?>
