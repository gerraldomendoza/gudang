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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('permintaan_unit') ?>">List Permintaan</a> ></span> Input Permintaan</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Tambah Permintaan Barang</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input permintaan -->
                                        <form id="form_permintaan" action="<?php echo base_url('permintaan/store'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <div class="row mb-3">
                                                <!-- <input type="text" class="form-control" id="id_permintaan" name="id_permintaan" hidden readonly value="<?php echo $id_permintaan ?>" /> -->
                                                <input type="text" class="form-control" id="id_unit" name="id_unit" value="<?php echo $this->session->userdata('id_unit'); ?>" hidden />
                                                <label class="col-sm-2 col-form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                                                <div class="col-sm-10">
                                                    <input disabled type="date" class="form-control" id="tgl_permintaan" name="tgl_permintaan" min="<?php echo date('Y-m-d'); ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Pilih Barang</label>
                                                <div class="col-sm-7">
                                                    <select class="form-select" id="kode_barang" name="kode_barang"></select>
                                                </div>
                                                <div class="col-sm-3">
                                                    <button type="button" class="btn btn-primary" id="btnTambah" onclick="tambahBarang()">Tambah</button>
                                                    <button type="button" id="btnBatal" class="btn btn-secondary" style="display:none;" onclick="batalEdit()">Batal</button>
                                                </div>

                                            </div>
                                            <!-- <div class="row mb-3"> -->
                                            <!-- <label class="col-sm-2 col-form-label" for="stok_global">Stok</label>
                                                <div class="col-sm-10"> -->
                                            <input hidden type="text" class="form-control" id="stok_global" name="stok_global" placeholder="Stok Tersedia" />
                                            <!-- </div> -->
                                            <!-- </div> -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="jumlah_permintaan">Jumlah</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="jumlah_permintaan" name="jumlah_permintaan" placeholder="Jumlah Permintaan" />
                                                </div>
                                            </div>
                                            <!-- Keranjang Pengadaan -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Keranjang Permintaan</label>
                                                <div class="col-sm-10">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_permintaan">
                                                            <!-- Isi Keranjang Pengadaan akan ditambahkan melalui JavaScript -->
                                                        </tbody>
                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->

                                                </div>
                                            </div>

                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Ajukan Permintaan</button>
                                                    <a href="<?php echo base_url('permintaan/index_unit'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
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
                        // $('#kode_barang').change(function() {
                        //     var kode_barang = $(this).val();
                        //     console.log('Barang dipilih:', kode_barang);
                        //     $.ajax({
                        //         url: '<?php echo site_url('permintaan/cari_barang_permintaan'); ?>',
                        //         type: 'POST',
                        //         data: {
                        //             kode_barang: kode_barang
                        //         },
                        //         dataType: 'json',
                        //         success: function(data) {
                        //             var stok_global = 0;
                        //             if (data.length > 0) {
                        //                 stok_global = data[0].stok_global;
                        //             }
                        //             $('#stok_global').val(stok_global);
                        //         }
                        //     });
                        // });

                        $('#kode_barang').select2({
                            placeholder: 'Ketik nama atau kode barang',
                            ajax: {
                                url: '<?php echo base_url('permintaan/search_barang_permintaan'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.results
                                    };
                                },
                                cache: true
                            },
                            minimumInputLength: 2
                        });

                        $('#kode_barang').on('select2:select', function(e) {
                            var kode_barang = e.params.data.id;
                            console.log('Barang dipilih:', kode_barang);

                            $.ajax({
                                url: '<?php echo site_url('permintaan/cari_barang_permintaan'); ?>',
                                type: 'POST',
                                data: {
                                    kode_barang: kode_barang
                                },
                                dataType: 'json',
                                success: function(data) {
                                    var stok_global = 0;
                                    if (data.length > 0) {
                                        stok_global = data[0].stok_global;
                                    }
                                    $('#stok_global').val(stok_global);
                                }
                            });
                        });
                        $('#jumlah_permintaan').on('input', function() {
                            this.value = this.value
                                .replace(',', '.')
                                .replace(/[^0-9.]/g, '');
                        });
                    });


                    var nomor = 1;
                    var keranjang = [];
                    var editIndex = -1;

                    function tambahBarang() {
                        var kode_barang = document.getElementById("kode_barang").value;
                        var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
                        var jumlah_permintaan = document.getElementById("jumlah_permintaan").value;
                        var tgl_permintaan = document.getElementById("tgl_permintaan").value;
                        jumlah_permintaan = jumlah_permintaan.replace(',', '.');

                        if (!kode_barang || kode_barang.trim() === '') {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon pilih barang terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        if (!jumlah_permintaan || jumlah_permintaan.trim() === '') {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah permintaan terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        var stok_global = parseInt(document.getElementById("stok_global").value);
                        if (stok_global < parseInt(jumlah_permintaan)) {
                            document.querySelector('#validasi .toast-body').textContent = "Permintaan melebihi stok!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        if (editIndex >= 0) {

                            if (stok_global < parseInt(jumlah_permintaan)) {
                                document.querySelector('#validasi .toast-body').textContent = "Permintaan melebihi stok!";
                                var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                toast.show();
                                return;
                            }
                            keranjang[editIndex] = {
                                tgl_permintaan: tgl_permintaan,
                                kode_barang: kode_barang,
                                nama_barang: nama_barang,
                                jumlah_permintaan: jumlah_permintaan,
                            };

                            tampilkanKeranjang();

                            document.getElementById("jumlah_permintaan").value = '';
                            document.getElementById("btnTambah").textContent = "Tambah";
                            document.getElementById("btnTambah").classList.remove("btn-success");
                            document.getElementById("btnTambah").classList.add("btn-primary");
                            document.getElementById("btnBatal").style.display = "none";
                            editIndex = -1;

                            return;
                        }

                        var sudahAda = keranjang.some(function(item) {
                            return item.kode_barang === kode_barang;
                        });

                        if (sudahAda) {
                            document.querySelector('#validasi .toast-body').textContent = "Barang ini sudah tambahkan sebelumnya!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        var barang = {
                            tgl_permintaan: tgl_permintaan,
                            kode_barang: kode_barang,
                            nama_barang: nama_barang,
                            jumlah_permintaan: jumlah_permintaan,
                        };

                        keranjang.push(barang);
                        var newRow = "<tr>" +
                            "<td>" + nomor + "</td>" +
                            "<td>" + kode_barang + "</td>" +
                            "<td>" + nama_barang + "</td>" +
                            "<td>" + jumlah_permintaan + "</td>" +
                            "<td>" +
                            "<button type='button' class='btn btn-warning btn-sm me-1' onclick='editBarang(" + (keranjang.length - 1) + ")'>Edit</button>" +
                            "<button type='button' class='btn btn-danger btn-sm' onclick='hapusBarang(" + (keranjang.length - 1) + ")'>Hapus</button>" +
                            "</td>" +
                            "</tr>";

                        document.getElementById("keranjang_permintaan").innerHTML += newRow;

                        var successToastMessage = nama_barang + " sebanyak " + jumlah_permintaan + " berhasil ditambahkan";
                        document.querySelector('#successTambahBarang .toast-body').textContent = successToastMessage;
                        var successToast = new bootstrap.Toast(document.getElementById('successTambahBarang'));
                        successToast.show();

                        document.getElementById("jumlah_permintaan").value = '';

                        nomor++;
                    }

                    function editBarang(index) {
                        var item = keranjang[index];

                        document.getElementById("kode_barang").value = item.kode_barang;
                        document.getElementById("jumlah_permintaan").value = item.jumlah_permintaan;
                        document.getElementById("tgl_permintaan").value = item.tgl_permintaan;

                        editIndex = index;
                        document.getElementById("btnTambah").textContent = "Update";
                        document.getElementById("btnTambah").classList.remove("btn-primary");
                        document.getElementById("btnTambah").classList.add("btn-success");

                        document.getElementById("btnBatal").style.display = "inline-block";
                    }


                    function batalEdit() {
                        document.getElementById("kode_barang").value = '';
                        document.getElementById("jumlah_permintaan").value = '';
                        document.getElementById("tgl_permintaan").value = '';
                        document.getElementById("stok_global").value = '';

                        document.getElementById("btnTambah").textContent = "Tambah";
                        document.getElementById("btnTambah").classList.remove("btn-success");
                        document.getElementById("btnTambah").classList.add("btn-primary");

                        document.getElementById("btnBatal").style.display = "none";

                        editIndex = -1;
                    }


                    function kirimFormulir() {
                        for (var i = 0; i < keranjang.length; i++) {
                            var barang = keranjang[i];
                            var inputTanggalPermintaan = document.createElement("input");
                            inputTanggalPermintaan.type = "hidden";
                            inputTanggalPermintaan.name = "detail_permintaan[" + i + "][tgl_permintaan]";
                            inputTanggalPermintaan.value = barang.tgl_permintaan;
                            document.getElementById("form_permintaan").appendChild(inputTanggalPermintaan);

                            var inputKodeBarang = document.createElement("input");
                            inputKodeBarang.type = "hidden";
                            inputKodeBarang.name = "detail_permintaan[" + i + "][kode_barang]";
                            inputKodeBarang.value = barang.kode_barang;
                            document.getElementById("form_permintaan").appendChild(inputKodeBarang);

                            var inputJumlahPermintaan = document.createElement("input");
                            inputJumlahPermintaan.type = "hidden";
                            inputJumlahPermintaan.name = "detail_permintaan[" + i + "][jumlah_permintaan]";
                            inputJumlahPermintaan.value = barang.jumlah_permintaan;
                            document.getElementById("form_permintaan").appendChild(inputJumlahPermintaan);
                        }

                        document.getElementById("form_permintaan").submit();

                        keranjang = [];

                    }


                    function tampilkanKeranjang() {
                        var tbody = document.getElementById("keranjang_permintaan");
                        tbody.innerHTML = '';
                        nomor = 1;
                        keranjang.forEach(function(item, index) {
                            var row = "<tr>" +
                                "<td>" + nomor++ + "</td>" +
                                "<td>" + item.kode_barang + "</td>" +
                                "<td>" + item.nama_barang + "</td>" +
                                "<td>" + item.jumlah_permintaan + "</td>" +
                                "<td>" +
                                "<button type='button' class='btn btn-warning' onclick='editBarang(" + index + ")'>Edit</button> " +
                                "<button type='button' class='btn btn-danger' onclick='hapusBarang(" + index + ")'>Hapus</button>" +
                                "</td>" +
                                "</tr>";
                            tbody.innerHTML += row;
                        });
                    }

                    function hapusBarang(index) {
                        keranjang.splice(index, 1);
                        tampilkanKeranjang();
                        nomor = 1;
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
                        document.getElementById("tgl_permintaan").value = date;
                    });
                </script>
</body>
<?php $this->load->view("template/footer.php") ?>