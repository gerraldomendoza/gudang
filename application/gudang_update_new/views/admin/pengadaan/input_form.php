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
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_pengadaan" action="<?php echo base_url('pengadaan/store'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <div class="row mb-3">                                        
                                            <input type="text" class="form-control" id="id_pengadaan" name="id_pengadaan" hidden readonly value="<?php echo $id_pengadaan ?>"/>
                                                <label class="col-sm-2 col-form-label" for="tgl_pengadaan">Tanggal Pengadaan</label>
                                                <div class="col-sm-10">                                                    
                                                    <input type="date" class="form-control" id="tgl_pengadaan" name="tgl_pengadaan" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_batch">No Kontrak</label>
                                                <div class="col-sm-10">      
                                                    <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_batch">No Batch</label>
                                                <div class="col-sm-10">
                                                    <?php $no_batch = substr(time(), 0, 13) . mt_rand(100, 999);?>
                                                    <input readonly type="text" class="form-control" id="no_batch" name="no_batch" value= "<?php echo $no_batch; ?>"placeholder="No Batch" />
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
                                                <div class="col-sm-7">
                                                    <select class="form-select js-example-responsive" id="kode_barang" name="kode_barang">
                                                        <option value="" selected>Pilih Barang</option>
                                                            <?php foreach ($barang_saja as $b): ?>
                                                                <option value="<?php echo $b['kode_barang']; ?>"><?php echo $b['nama_barang']; ?></option>
                                                            <?php endforeach; ?>
                                                    </select>                                                    
                                                </div>
                                                <div class="col-sm-3">
                                                <button type="button" class="btn btn-success" onclick="tambahBarang()">Tambah Barang</button>
                                                </div>                                                
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="jml_pengadaan">Jumlah Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="jml_pengadaan" name="jml_pengadaan" placeholder="Jumlah Barang" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="harga">Harga Satuan</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="harga" name="harga" placeholder="Harga Satuan" />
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
                                                                <th for="smallInput" class="form-label">No</th>
                                                                <th for="smallInput" class="form-label">Kode Barang</th>
                                                                <th for="smallInput" class="form-label">Nama Barang</th>
                                                                <th for="smallInput" class="form-label">Jumlah Pengadaan</th>
                                                                <th for="smallInput" class="form-label">Harga Satuan</th>
                                                                <th for="smallInput" class="form-label">Subtotal</th>
                                                                <th for="smallInput" class="form-label">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                            <!-- Isi Keranjang Pengadaan akan ditambahkan melalui JavaScript -->
                                                        </tbody>
                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->
                                                    
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Simpan Pengadaan</button>
                                                    <a href="<?php echo base_url('pengadaan'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                            <div class="progress mt-3" id="progressBarContainer" style="display: none;">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" id="progressBar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<?php if ($this->session->flashdata('error')) : ?>
<div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class="bx bxs-error-alt"> </i>
        <div class="me-auto fw-semibold"> Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('success')) : ?>
<div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class="bx bxs-check-square"></i>        
        <div class="me-auto fw-semibold">Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
</div>
<?php endif; ?>  
                <div id="validasi" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                        <div class="toast-header">
                            <i class="bx bxs-error-alt"></i>
                            <div class="me-auto fw-semibold">Alert</div>
                            <small></small>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body">
                            
                        </div>
                </div>
<script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>

<script>
    $(document).ready(function() {
        $('.js-example-responsive').select2({
            focusOnOpen: true
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        var errorToast = document.getElementById('errorToast');
        var successToast = document.getElementById('successToast');
        if (errorToast) {
            var toast = new bootstrap.Toast(errorToast);
            toast.show();
        }
        if (successToast) {
            var toast = new bootstrap.Toast(successToast);
            toast.show();
        }
    });

var nomor = 1; 
var keranjang = []; 

function tambahBarang() {
    var kode_barang = document.getElementById("kode_barang").value;
    var tgl_pengadaan = document.getElementById("tgl_pengadaan").value;
    var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
    var no_batch = document.getElementById("no_batch").value;
    var jml_pengadaan = document.getElementById("jml_pengadaan").value;
    var harga = parseFloat(document.getElementById("harga").value.replace(',', '.'));
    
    if (kode_barang === "") {
        document.querySelector('#validasi .toast-body').textContent = "Mohon pilih barang terlebih dahulu!";
        var toast = new bootstrap.Toast(document.getElementById('validasi'));
        toast.show();
        return;
    }
    if (jml_pengadaan === "") {
        document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengadaan terlebih dahulu!";
        var toast = new bootstrap.Toast(document.getElementById('validasi'));
        toast.show();
        return;
    }
    if (harga === "" || isNaN(harga)) {
        document.querySelector('#validasi .toast-body').textContent = "Mohon isi harga barang terlebih dahulu!";
        var toast = new bootstrap.Toast(document.getElementById('validasi'));
        toast.show();
        return;
    }

    var subtotal = jml_pengadaan * harga; 
    var barang = {
        kode_barang: kode_barang,
        tgl_pengadaan: tgl_pengadaan,
        nama_barang: nama_barang,
        no_batch: no_batch,
        jml_pengadaan: jml_pengadaan,
        harga: harga,
        subtotal: subtotal
    };

    keranjang.push(barang); 

    var formattedHarga = harga.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
    var totalHarga = harga * jml_pengadaan;
    var formattedTotalHarga = totalHarga.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });

    var newRow = "<tr>" +
        '<td for="smallInput" class="form-label">' + nomor + '</td>' +
        '<td for="smallInput" class="form-label">' + kode_barang + '</td>' +
        '<td for="smallInput" class="form-label">' + nama_barang + '</td>' +
        '<td for="smallInput" class="form-label">' + jml_pengadaan + '</td>' +
        '<td for="smallInput" class="form-label">' + formattedHarga + '</td>' +
        '<td for="smallInput" class="form-label">' + formattedTotalHarga + '</td>' +
        "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)' data-index='" + (keranjang.length - 1) + "'>Hapus</button></td>" +
        "</tr>";
        
    document.getElementById("keranjang_pengadaan").innerHTML += newRow;

    document.getElementById("kode_barang").selectedIndex = 0;
    document.getElementById("jml_pengadaan").value = '';
    document.getElementById("harga").value = '';

    document.getElementById("kode_barang").focus();

    nomor++;
}

function hapusBarang(button) {
    var index = button.dataset.index;

    keranjang.splice(index, 1);

    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
}

function kirimFormulir() {
        if (keranjang.length === 0) {
            console.log("Keranjang kosong. Menampilkan pesan kesalahan.");
            var toast = new bootstrap.Toast(document.getElementById('errorToast'));
            toast.show();
            return false;
        }

        var progressBar = document.createElement("div");
        progressBar.className = "progress";
        var progress = document.createElement("div");
        progress.className = "progress-bar progress-bar-striped progress-bar-animated bg-success";
        progress.role = "progressbar";
        progress.style.width = "0%";
        progress.ariaValueNow = "0";
        progress.ariaValueMin = "0";
        progress.ariaValueMax = "100";
        progressBar.appendChild(progress);
        document.getElementById("form_pengadaan").appendChild(progressBar);

        var progressValue = 0;
        var interval = setInterval(function() {
            if (progressValue >= 100) {
                clearInterval(interval);
            } else {
                progressValue += 10;
                progress.style.width = progressValue + "%";
                progress.ariaValueNow = progressValue;
            }
        }, 100);

        for (var i = 0; i < keranjang.length; i++) {
            var barang = keranjang[i];
            var inputKodeBarang = document.createElement("input");
            inputKodeBarang.type = "hidden";
            inputKodeBarang.name = "detail_pengadaan[" + i + "][kode_barang]";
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
        }

        setTimeout(function() {
            document.getElementById("form_pengadaan").submit();
        }, 1000);

        return false;
    }



var today = new Date();

var date = today.getFullYear()+'-'+(today.getMonth()+1).toString().padStart(2, '0')+'-'+today.getDate().toString().padStart(2, '0');

document.getElementById("tgl_pengadaan").value = date;

</script>
</body>              
                <?php $this->load->view("template/footer.php") ?>
