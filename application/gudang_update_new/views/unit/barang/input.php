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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('unit/pengeluaran') ?>">List Barang</a> ></span> Input Data Barang Unit</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Tambah Data Barang Unit</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="formAddBarangUnit" enctype="multipart/form-data" method="post">
                                            <input type="text" class="form-control" id="id_unit" name="id_unit" value="<?php echo $this->session->userdata('id_unit'); ?>" hidden />
                                            <input type="text" class="form-control" id="id_user" name="id_user" value="<?php echo $this->session->userdata('id_user'); ?>" hidden />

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
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="stok_unit">Stok Saat ini</label>
                                                <div class="col-sm-10">
                                                    <input type="number" class="form-control" id="stok_unit" name="stok_unit" placeholder="Stok terkini" />
                                                    <small class="text-muted">Masukkan jumlah stok terkini yang tersedia di unit Anda.</small>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Barang yang dinput</label>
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
                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn rounded-pill btn-success" value="Submit">Simpan</button>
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
                <i class='bx bxs-error-alt'> </i>
                <div class="me-auto fw-semibold"> Alert</div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')) : ?>
        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
            <div class="toast-header">
                <i class="bx bx-bell me-2"></i>
                <div class="me-auto fw-semibold">Alert</div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
        </div>
    <?php endif; ?>
    <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-warning top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
            <i class="bx bxs-warning"></i>
            <div class="me-auto fw-semibold"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
    <div id="successAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-success top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
            <i class="bx bxs-success"></i>
            <div class="me-auto fw-semibold"><i class="fa-solid fa-thumbs-up"></i></div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
    <div id="errorAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-danger top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
            <i class="bx bxs-danger"></i>
            <div class="me-auto fw-semibold"><i class="fa-solid fa-circle-exclamation"></i></div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
    </div>
    <script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-responsive').select2({
                focusOnOpen: true
            });

            $('#kode_barang').select2({
                placeholder: 'Ketik nama atau kode barang',
                ajax: {
                    url: '<?php echo base_url('unit/barang/search_barang'); ?>',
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

            $('#kode_barang').on('select2:open', function() {
                setTimeout(function() {
                    document.querySelector('.select2-container--open .select2-search__field').focus();
                }, 0);
            });

            $('#kode_barang').on('click', function() {
                $(this).select2('open');
            });

            $('#formAddBarangUnit').on('submit', function(e) {
                e.preventDefault();

                var data_barang = keranjang.slice();

                let formData = $(this).serializeArray();
                formData.push({
                    name: 'data_barang',
                    value: JSON.stringify(data_barang)
                });

                $.ajax({
                    url: '<?= base_url("unit/barang/simpanBarangUnit") ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === true) {
                            resetAll();
                            showSuccessToast('Data berhasil disimpan');
                        } else {
                            showErrorToast('Gagal menyimpan data: ' + response.message);
                        }
                    },
                    error: function() {
                        showErrorToast('Terjadi kesalahan saat mengirim data.');
                    }
                });
            });
        });

        function showWarningToast(message) {
            if (!message) return;
            var warningToast = $('#warningToast');
            warningToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(warningToast[0]);
            toast.show();
        }

        function showSuccessToast(message) {
            if (!message) return;
            var warningToast = $('#successAlertToast');
            warningToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(warningToast[0]);
            toast.show();
        }

        function showErrorToast(message) {
            if (!message) return;
            var warningToast = $('#errorAlertToast');
            warningToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(warningToast[0]);
            toast.show();
        }

        var nomor = 1;
        var keranjang = [];
        var editIndex = -1;

        function tambahBarang() {
            var kode_barang = document.getElementById("kode_barang").value;
            var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
            var stok_unit = document.getElementById("stok_unit").value;

            if (!kode_barang || kode_barang.trim() === '') {
                // document.querySelector('#validasi .toast-body').textContent = "Mohon pilih barang terlebih dahulu!";
                // var toast = new bootstrap.Toast(document.getElementById('validasi'));
                // toast.show();
                showErrorToast('Mohon pilih barang terlebih dahulu!');
                return;
            }

            if (!stok_unit || stok_unit.trim() === '') {
                // document.querySelector('#validasi .toast-body').textContent = "Mohon isi stok terlebih dahulu!";
                // var toast = new bootstrap.Toast(document.getElementById('validasi'));
                // toast.show();
                showErrorToast('Mohon isi stok terlebih dahulu!');
                return;
            }

            if (editIndex >= 0) {

                keranjang[editIndex] = {
                    kode_barang: kode_barang,
                    nama_barang: nama_barang,
                    stok_unit: stok_unit
                };

                tampilkanKeranjang();

                document.getElementById("stok_unit").value = '';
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
                // document.querySelector('#validasi .toast-body').textContent = "Barang ini sudah tambahkan sebelumnya!";
                // var toast = new bootstrap.Toast(document.getElementById('validasi'));
                // toast.show();
                showErrorToast('Barang ini sudah tambahkan sebelumnya!');
                return;
            }

            var barang = {
                kode_barang: kode_barang,
                nama_barang: nama_barang,
                stok_unit: stok_unit,
            };

            keranjang.push(barang);
            var newRow = "<tr>" +
                "<td>" + nomor + "</td>" +
                "<td>" + kode_barang + "</td>" +
                "<td>" + nama_barang + "</td>" +
                "<td>" + stok_unit + "</td>" +
                "<td>" +
                "<button type='button' class='btn btn-warning btn-sm me-1' onclick='editBarang(" + (keranjang.length - 1) + ")'>Edit</button>" +
                "<button type='button' class='btn btn-danger btn-sm' onclick='hapusBarang(" + (keranjang.length - 1) + ")'>Hapus</button>" +
                "</td>" +
                "</tr>";

            document.getElementById("keranjang_permintaan").innerHTML += newRow;

            var successToastMessage = nama_barang + " sebanyak " + stok_unit + " berhasil ditambahkan";
            // document.querySelector('#successTambahBarang .toast-body').textContent = successToastMessage;
            // var successToast = new bootstrap.Toast(document.getElementById('successTambahBarang'));
            // successToast.show();
            showSuccessToast(successToastMessage);

            document.getElementById("stok_unit").value = '';
            $('#kode_barang').val(null).trigger('change');

            nomor++;
        }

        function editBarang(index) {
            var item = keranjang[index];

            document.getElementById("kode_barang").value = item.kode_barang;
            document.getElementById("stok_unit").value = item.stok_unit;

            editIndex = index;
            document.getElementById("btnTambah").textContent = "Update";
            document.getElementById("btnTambah").classList.remove("btn-primary");
            document.getElementById("btnTambah").classList.add("btn-success");

            document.getElementById("btnBatal").style.display = "inline-block";
        }


        function batalEdit() {
            document.getElementById("kode_barang").value = '';
            document.getElementById("stok_unit").value = '';

            document.getElementById("btnTambah").textContent = "Tambah";
            document.getElementById("btnTambah").classList.remove("btn-success");
            document.getElementById("btnTambah").classList.add("btn-primary");

            document.getElementById("btnBatal").style.display = "none";

            editIndex = -1;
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
                    "<td>" + item.stok_unit + "</td>" +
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

        function resetAll() {
            document.getElementById("formAddBarangUnit").reset();
            keranjang = [];
            nomor = 1;
            tampilkanKeranjang();
            document.getElementById("btnTambah").textContent = "Tambah";
            document.getElementById("btnTambah").classList.remove("btn-success");
            document.getElementById("btnTambah").classList.add("btn-primary");
            document.getElementById("btnBatal").style.display = "none";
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
        });
    </script>


    <?php $this->load->view("unit/template/footer.php") ?>