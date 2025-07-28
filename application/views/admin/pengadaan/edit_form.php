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
                                    href="<?php echo base_url('pengadaan')?>">List Penerimaan</a> ></span> Detail Penerimaan</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Detail Penerimaan Barang</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_pengadaan" action="<?php echo base_url('pengadaan/store'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <div class="row mb-3">
                                            <?php $unique_id = 'ID' . substr(time(), 0, 13) . mt_rand(100, 999);?>
                                            <input type="text" class="form-control" id="id_pengadaan" name="id_pengadaan" hidden readonly value="<?php echo $unique_id ?>"/>    
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_kontrak">No Kontrak/No Faktur</label>
                                                <div class="col-sm-5">      
                                                    <input readonly type="text" class="form-control" id="no_kontrak" name="no_kontrak" value="<?php echo $detail_kontrak['no_kontrak'];?>" placeholder="No Kontrak" />
                                                </div>
                                                <div class="col-sm-5">      
                                                    <input readonly type="text" class="form-control" id="no_faktur" name="no_faktur" value="<?php echo $detail_kontrak['no_faktur'];?>" placeholder="No Faktur" />
                                                </div>
                                            </div>                                                                            
                                            <!-- Keranjang Pengadaan -->
                                            <div class="row mb-3">
                                                    <!-- Tabel Keranjang -->
                                                <div class="table-responsive text" >
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>                                                                
                                                                <th>Tanggal Pengadaan</th>                                                                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah Pengadaan</th>
                                                                <th>Harga Satuan</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                        <?php 
                                                            $no = 1;
                                                            foreach ($detail_pengadaan as $item) {?>
                                                                 <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><?php echo $item->tgl_pengadaan; ?></td>
                                                                    <td><?php echo $item->kode_barang; ?></td>
                                                                    <td><?php echo $item->nama_barang; ?></td>
                                                                    <td><?php echo $item->jml_pengadaan; ?></td>                                                                                                                                   
                                                                    <td><?php echo number_format($item->harga, 2, ',', '.'); ?></td>                                                                    
                                                                    <td><?php echo number_format($item->harga * $item->jml_pengadaan, 2, ',', '.'); ?></td>                                                                    
                                                                </tr>
                                                            <?php } ?>                                                        
                                                        </tbody>
                                                    </table>                                                                                                        
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-15">
                                                    <a href="<?php echo base_url('pengadaan'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<script>
   var nomor = 1; // Variable untuk nomor urut pada keranjang
var keranjang = []; // Array untuk menyimpan barang-barang dalam keranjang

function tambahBarang() {
    var kode_barang = document.getElementById("kode_barang").value;
    var tgl_pengadaan = document.getElementById("tgl_pengadaan").value;
    var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
    var no_batch = document.getElementById("no_batch").value;
    var jml_pengadaan = document.getElementById("jml_pengadaan").value;
    var harga = parseFloat(document.getElementById("harga").value.replace(',', '.')); // Mengganti koma dengan titik jika ada
    var subtotal = jml_pengadaan * harga; // Menghitung subtotal

    // Menambahkan barang ke dalam keranjang
    var barang = {
        kode_barang: kode_barang,
        tgl_pengadaan: tgl_pengadaan,
        nama_barang: nama_barang,
        no_batch: no_batch,
        jml_pengadaan: jml_pengadaan,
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
        "<td>" + jml_pengadaan + "</td>" +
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

        var inputJmlPengadaan = document.createElement("input");
        inputJmlPengadaan.type = "hidden";
        inputJmlPengadaan.name = "detail_pengadaan[" + i + "][jml_pengadaan]";
        inputJmlPengadaan.value = barang.jml_pengadaan;
        document.getElementById("form_pengadaan").appendChild(inputJmlPengadaan);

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

</script>
  </body>              
                <?php $this->load->view("template/footer.php") ?>
