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
                                    href="<?php echo base_url('pengeluaran')?>">List Pengeluaran</a> ></span> Input Pengeluaran</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Proses Pengeluaran Barang</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <form action="<?php echo base_url('pengeluaran/store'); ?>" method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                                <div class="col-sm-10">
                                                    <input type="date" class="form-control" id="tgl_pengeluaran"
                                                        name="tgl_pengeluaran" value="" required />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Pilih Permintaan</label>
                                                <div class="col-sm-10">
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPermintaan">Pilih Permintaan</button>
                                                </div>
                                            </div>                                             
                                            <!-- Keranjang Pengeluaran -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_pengeluaran">Keranjang Pengeluaran</label>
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
                                                        <tbody id="keranjang_pengeluaran">
                                                            <!-- Isi Keranjang Pengadaan akan ditambahkan melalui JavaScript -->
                                                        </tbody>
                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->
                                                    <button type="button" class="btn btn-success" onclick="tambahBarang()">Tambah Barang</button>
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Proses Pengeluaran</button>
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


<script>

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

function tambahKeKeranjang() {
    var checkboxes = document.getElementsByName("selected_barang[]");
    var keranjang = document.getElementById("keranjang_pengadaan");
    
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            var kode_barang = checkboxes[i].value;
            var nama_barang = checkboxes[i].parentNode.nextElementSibling.textContent;
            var stok_global = checkboxes[i].parentNode.nextElementSibling.nextElementSibling.textContent;
            var harga = checkboxes[i].parentNode.nextElementSibling.nextElementSibling.nextElementSibling.textContent;
            
            var formattedHarga = harga.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });
            var totalHarga = harga * stok_global;
            var formattedTotalHarga = totalHarga.toLocaleString('id-ID', { style: 'currency', currency: 'IDR' });

            var newRow = "<tr>" +
                "<td>" + kode_barang + "</td>" +
                "<td>" + nama_barang + "</td>" +
                "<td>" + stok_global.toLocaleString('id-ID') + "</td>" + 
                "<td>" + formattedHarga + "</td>" +
                "<td>" + formattedTotalHarga + "</td>" +
                "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)'>Hapus</button></td>" +
                "</tr>";
            
            keranjang.innerHTML += newRow;
        }
    }
}

// Mendapatkan tanggal saat ini
var today = new Date();

// Mendapatkan tanggal dalam format YYYY-MM-DD
var date = today.getFullYear()+'-'+(today.getMonth()+1).toString().padStart(2, '0')+'-'+today.getDate().toString().padStart(2, '0');

// Menetapkan nilai tanggal ke elemen input
document.getElementById("tgl_pengeluaran").value = date;
</script>

</body>
<?php $this->load->view("template/footer.php") ?> 
