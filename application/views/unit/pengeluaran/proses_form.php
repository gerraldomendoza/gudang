<?php $this->load->view("template/head.php") ?>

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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('unit/pengeluaran') ?>">List Stok Unit</a> ></span> Proses Pengeluaran Unit <?php echo $this->session->userdata('unit_asal'); ?></h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Form Pengeluaran Unit di <?php echo $this->session->userdata('unit_asal'); ?></h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input permintaan -->
                                        <form id="form_pengeluaran_unit" action="<?php echo base_url('unit/pengeluaran/proses_pengeluaran'); ?>" method="post" onsubmit="return kirimFormulir()">
                                            <div class="row mb-3">
                                                <?php $unique_id = 'IP' . substr(time(), 0, 13) . mt_rand(100, 999); ?>
                                                <input value="<?php echo $id_unit; ?>" hidden type=" number" class="form-control" id="id_unit" name="id_unit" placeholder="0" />
                                                <input type="text" class="form-control" id="id_pl_unit" name="id_pl_unit" hidden readonly value="<?php echo $unique_id ?>" />
                                                <label class="col-sm-2 col-form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                                <div class="col-sm-2">
                                                    <input type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Pilih Barang</label>
                                                <div class="col-sm-7">
                                                    <select class="form-select js-example-responsive" data-live-search="true" id="kode_barang" name="kode_barang">
                                                        <option value="">Pilih Barang</option>
                                                        <?php foreach ($stok_unit as $b) : ?>
                                                            <option value="<?php echo $b['kode_barang']; ?>"><?php echo $b['nama_barang']; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-sm-3">
                                                    <button type="button" class="btn btn-success" onclick="tambahBarang()">Tambah Barang</button>
                                                </div>

                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="stok_unit">Stok Unit</label>
                                                <div class="col-sm-10">
                                                    <input readonly type="number" class="form-control" id="stok_unit" name="stok_unit" placeholder="0" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="jml_pengeluaran">Jumlah Pengeluaran</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="jml_pengeluaran" name="jml_pengeluaran" placeholder="Jumlah Pengeluaran" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="ket">Keterangan</label>
                                                <div class="col-sm-10">
                                                    <textarea rows="2" class="form-control" id="ket" name="ket"></textarea>
                                                </div>
                                            </div>
                                            <!-- Keranjang Pengadaan -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_pengeluaran_unit">Pengeluaran Unit</label>
                                                <div class="col-sm-10">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah Pengeluaran</th>
                                                                <th>Ket</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengeluaran_unit">
                                                            <!-- Isi Keranjang Pengadaan akan ditambahkan melalui JavaScript -->
                                                        </tbody>
                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->

                                                </div>
                                            </div>

                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" id="btn_submit_form" class="btn btn-primary">
                                                        Proses Pengeluaran
                                                    </button>
                                                    <a href="<?php echo base_url('unit/pengeluaran'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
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
                            <i class='bx bxs-error-alt'> </i>
                            <div class="me-auto fw-semibold"> Alert</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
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
                <div id="successTambahBarang" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-check-square"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <small></small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                    </div>
                </div>

                <div id="successhapusbarang" class="bs-toast toast toast-placement-ex m-2 fade bg-warning top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-check-square"></i>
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
                    $(document).ready(function() {
                        $('#kode_barang').change(function() {
                            var kode_barang = $(this).val();
                            $.ajax({
                                url: '<?php echo site_url('unit/pengeluaran/ajax_get_stok'); ?>',
                                type: 'POST',
                                data: {
                                    kode_barang: kode_barang
                                },
                                dataType: 'json',
                                success: function(data) {
                                    var stok_unit = 0;
                                    if (data.length > 0) {
                                        stok_unit = data[0].stok_unit;
                                    }
                                    $('#stok_unit').val(stok_unit);
                                }
                            });
                        });
                    });

                    var nomor = 1;
                    var keranjang = [];

                    function tambahBarang() {
                        var kode_barang = document.getElementById("kode_barang").value;
                        var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
                        var jml_pengeluaran = document.getElementById("jml_pengeluaran").value;
                        var ket = document.getElementById("ket").value;
                        var tgl_pengeluaran = document.getElementById("tgl_pengeluaran").value;
                        var stok_unit = document.getElementById("stok_unit").value;

                        if (!kode_barang || kode_barang.trim() === '') {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon pilih barang terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            document.getElementById("kode_barang").focus();
                            return;
                        }

                        if (!jml_pengeluaran || jml_pengeluaran.trim() === '') {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengeluaran terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            document.getElementById("jml_pengeluaran").focus();
                            return;
                        }

                        var stok_unit = parseInt(document.getElementById("stok_unit").value);
                        if (stok_unit < parseInt(jml_pengeluaran)) {
                            document.querySelector('#validasi .toast-body').textContent = "Pengeluaran melebihi stok!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            document.getElementById("jml_pengeluaran").focus();
                            return;
                        }

                        var barang = {
                            tgl_pengeluaran: tgl_pengeluaran,
                            kode_barang: kode_barang,
                            nama_barang: nama_barang,
                            jml_pengeluaran: jml_pengeluaran,
                            stok_unit: stok_unit,
                            ket: ket
                        };

                        console.log(barang);
                        keranjang.push(barang);

                        var newRow = "<tr>" +
                            "<td>" + nomor + "</td>" +
                            "<td>" + kode_barang + "</td>" +
                            "<td>" + nama_barang + "</td>" +
                            "<td>" + jml_pengeluaran + "</td>" +
                            "<td>" + ket + "</td>" +
                            "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(this)' data-index='" + (keranjang.length - 1) + "'>Hapus</button></td>" +
                            "</tr>";

                        document.getElementById("keranjang_pengeluaran_unit").innerHTML += newRow;

                        var successToastMessage = nama_barang + " sebanyak " + jml_pengeluaran + " berhasil ditambahkan";
                        document.querySelector('#successTambahBarang .toast-body').textContent = successToastMessage;
                        var successToast = new bootstrap.Toast(document.getElementById('successTambahBarang'));
                        successToast.show();

                        document.getElementById("kode_barang").selectedIndex = 0;
                        document.getElementById("stok_unit").value = '';
                        document.getElementById("jml_pengeluaran").value = '';
                        document.getElementById("ket").value = '';

                        document.getElementById("kode_barang").focus();

                        nomor++;
                    }

                    function kirimFormulir() {
                        const btn = document.getElementById('btn_submit_form');

                        if (btn.disabled) {
                            return false;
                        }

                        if (keranjang.length === 0) {
                            console.log("Keranjang kosong. Menampilkan pesan kesalahan.");
                            var toast = new bootstrap.Toast(document.getElementById('errorToast'));
                            toast.show();
                            return false;
                        }

                        btn.disabled = true;
                        btn.innerHTML =
                            '<span class="spinner-border spinner-border-sm me-1"></span> Sedang diproses...';

                        for (var i = 0; i < keranjang.length; i++) {
                            var barang = keranjang[i];
                            var inputKodeBarang = document.createElement("input");
                            inputKodeBarang.type = "hidden";
                            inputKodeBarang.name = "detail_pengeluaran_unit_[" + i + "][kode_barang]";
                            inputKodeBarang.value = barang.kode_barang;
                            document.getElementById("form_pengeluaran_unit").appendChild(inputKodeBarang);

                            var inputTglPengeluaran = document.createElement("input");
                            inputTglPengeluaran.type = "hidden";
                            inputTglPengeluaran.name = "detail_pengeluaran_unit_[" + i + "][tgl_pengeluaran]";
                            inputTglPengeluaran.value = barang.tgl_pengeluaran;
                            document.getElementById("form_pengeluaran_unit").appendChild(inputTglPengeluaran);

                            var inputJmlPengeluaran = document.createElement("input");
                            inputJmlPengeluaran.type = "hidden";
                            inputJmlPengeluaran.name = "detail_pengeluaran_unit_[" + i + "][jml_pengeluaran]";
                            inputJmlPengeluaran.value = barang.jml_pengeluaran;
                            document.getElementById("form_pengeluaran_unit").appendChild(inputJmlPengeluaran);

                            var inputStokUnit = document.createElement("input");
                            inputStokUnit.type = "hidden";
                            inputStokUnit.name = "detail_pengeluaran_unit_[" + i + "][stok_unit]";
                            inputStokUnit.value = barang.stok_unit;
                            document.getElementById("form_pengeluaran_unit").appendChild(inputStokUnit);

                            var inputKeterangan = document.createElement("input");
                            inputKeterangan.type = "hidden";
                            inputKeterangan.name = "detail_pengeluaran_unit_[" + i + "][ket]";
                            inputKeterangan.value = barang.ket;
                            document.getElementById("form_pengeluaran_unit").appendChild(inputKeterangan);
                        }

                        document.getElementById("form_pengeluaran_unit").submit();
                        return false;
                    }

                    function hapusBarang(button) {
                        var index = button.dataset.index;

                        keranjang.splice(index, 1);

                        var row = button.parentNode.parentNode;
                        row.parentNode.removeChild(row);

                        var rows = document.querySelectorAll("#keranjang_pengeluaran_unit tbody tr");
                        rows.forEach(function(row, idx) {
                            row.querySelector("td:first-child").textContent = idx + 1;
                        });

                        var successToastMessage = "Berhasil menghapus barang!";
                        document.querySelector('#successhapusbarang .toast-body').textContent = successToastMessage;
                        var successToast = new bootstrap.Toast(document.getElementById('successhapusbarang'));
                        successToast.show();

                        nomor = rows.length + 1;
                    }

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
                        var today = new Date();
                        var date = today.getFullYear() + '-' + (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString().padStart(2, '0');
                        document.getElementById("tgl_pengeluaran").value = date;
                    });
                </script>
</body>
<?php $this->load->view("template/footer.php") ?>