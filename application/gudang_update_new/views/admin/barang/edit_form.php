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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('supplier') ?>">List Supplier</a> ></span> Edit Data Supplier</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Edit Data Barang</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <form id="formEditBarang" enctype="multipart/form-data" method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Kode Barang Saat Ini</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Kode Barang" value="<?php echo $barang['kode_barang']; ?>" readonly />
                                                </div>
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Kode Barang Baru</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="kode_barang_baru" name="kode_barang_baru" placeholder="Kode Barang Baru" value="<?php echo $barang['kode_barang']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="nama_barang">Nama Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" value="<?php echo $barang['nama_barang']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="satuan">Satuan</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="satuan" placeholder="Satuan" name="satuan" value="<?php echo $barang['satuan']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="active">Active</label>
                                                <div class="col-sm-10">
                                                    <select class="form-select" id="active" name="active">
                                                        <option value="Y" <?php if ($barang['active'] == 'Y') echo 'selected'; ?>>Yes</option>
                                                        <option value="N" <?php if ($barang['active'] == 'N') echo 'selected'; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kategori_barang">Kategori Barang</label>
                                                <div class="col-sm-10">
                                                    <select class="form-control" id="kategori_barang" name="kategori_barang">
                                                        <option value="<?php echo $barang['kategori_barang']; ?>"><?php echo $barang['kategori_barang']; ?></option>
                                                        <option value="Persediaan">Persediaan</option>
                                                        <option value="Inventaris">Inventaris</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="jenis_barang">Jenis Barang</label>
                                                <div class="col-sm-10">
                                                    <select class="form-control" id="jenis_barang" name="jenis_barang">
                                                        <option value="<?php echo $barang['jenis_barang']; ?>"> <?php echo $barang['jenis_barang']; ?> </option>
                                                        <option value="Buku">Buku</option>
                                                        <option value="Amplop">Amplop</option>
                                                        <option value="Kartu">Kartu</option>
                                                        <option value="Peralatan Kantor">Peralatan Kantor</option>
                                                        <option value="Alat Rumah Tangga">Alat Rumah Tangga</option>
                                                        <option value="Bahan Cucian">Bahan Cucian</option>
                                                        <option value="Barang Inventaris Lokal">Barang Inventaris Lokal</option>
                                                        <option value="Cetakan MR">Cetakan MR</option>
                                                        <option value="Blanko RT Perlengkapan">Blanko RT Perlengkapan</option>
                                                        <option value="Alat Listrik">Alat Listrik</option>
                                                        <option value="Suku Cadang IPS Medik">Suku Cadang IPS Medik</option>
                                                        <option value="Barang Swakelola">Blanko RT Perlengkapan</option>
                                                        <option value="Alat Kendaraan">Alat Kendaraan</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn rounded-pill btn-primary" id="btnEditBarang" value="Submit">Update</button>
                                                    <a href="<?php echo base_url('barang'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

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

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                            new bootstrap.Tooltip(tooltipTriggerEl);
                        });
                    });

                    $(document).ready(function() {
                        var errorToast = document.getElementById('errorToast');
                        var successToast = document.getElementById('successToast');
                        var warningToast = document.getElementById('warningToast');
                        if (errorToast) {
                            var toast = new bootstrap.Toast(errorToast);
                            toast.show();
                        }
                        if (successToast) {
                            var toast = new bootstrap.Toast(successToast);
                            toast.show();
                        }
                        if (warningToast) {
                            var toast = new bootstrap.Toast(warningToast);
                        }

                        $('#formEditBarang').on('submit', function(e) {
                            e.preventDefault();

                            $.ajax({
                                url: '<?= base_url("barang/updateBarangBaru") ?>',
                                type: 'POST',
                                data: $(this).serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        showSuccessToast('Data berhasil diperbarui');
                                    } else {
                                        showErrorToast('Gagal memperbarui termin: ' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat memproses data.');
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
                </script>
                <?php $this->load->view("template/footer.php") ?>