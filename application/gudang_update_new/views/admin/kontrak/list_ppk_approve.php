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

                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="content-wrapper">
                        <div class="card mb-4">
                            <h5 class="card-header">Panel Kontrak</h5>
                            <div class="card-body">
                                <div class="demo-inline-spacing">

                                    <?php if ($this->session->userdata('level') == 'PPK' || $this->session->userdata('level') == 'Super Admin') : ?>
                                        <a href="<?php echo base_url('kontrak/create') ?>" class="btn btn-success">Tambah Kontrak</a>
                                    <?php endif; ?>
                                    <!-- <a href="<?php echo base_url('kontrak/listRetur') ?>" class="btn btn-warning">Lihat Retur</a> -->
                                    <?php if ($this->session->userdata('level') == 'TPHP' || $this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'PPK') : ?>
                                        <a href="<?php echo base_url('kontrak/tableKontrakMasuk') ?>" class="btn btn-secondary">Lihat Faktur Barang Masuk</a>
                                    <?php endif; ?>

                                </div>
                                <div class="demo-inline-spacing">
                                    <a href="<?php echo base_url('laporan/penerimaan') ?>" class="btn btn-primary">Cetak Laporan Penerimaan</a>
                                </div>
                                <div class="demo-inline-spacing">
                                    <a href="<?php echo base_url('laporan/penerimaanPertanggal') ?>" class="btn btn-primary">Cetak Laporan Penerimaan per Tanggal</a>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Data Kontrak</h5>
                            <div class="card-body">
                                <form id="searchForm" class="form-inline">
                                    <div class="row mb-3">
                                        <div class="col-sm-8">
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                                                <input type="text" id="search" name="search" class="form-control" placeholder="Search" value="">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            </form>
                            <div class="table-responsive text" id="kontrakTable">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Status</th>
                                            <th>No Kontrak</th>
                                            <th>No Faktur</th>
                                            <th>Tgl Faktur</th>
                                            <th>Masa Kontrak</th>
                                            <th>Brg Dikontrak</th>
                                            <th>Brg Diterima</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                                <div class="pagination-links">
                                    <?php echo $links; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="modalKonfirmPPK" tabindex="-1" aria-labelledby="modalKonfirmPPKLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formAddTermin" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalKonfirmPPKLabel">Tentukan Jumlah Termin<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-2">
                                        <div class="col-md-12">
                                            <label class="form-label" for="no_kontrak">No Kontrak</label>
                                            <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" readonly>
                                            <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden>
                                            <input type="text" class="form-control" id="id_kontrak" name="id_kontrak" hidden>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="jml_termin">Jumlah Termin</label>
                                            <input type="number" class="form-control" id="jml_termin" name="jml_termin">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="jml_termin">Keterangan</label>
                                            <textarea type="text" class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                                        </div>
                                        <table id="tblBarangKontrak" style="display: none;">
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Simpan</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>



                <div class="modal fade" id="modalEditTermin" tabindex="-1" aria-labelledby="modalEditTerminLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formEditTermin" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalEditTerminLabel">Perbaharui Jumlah Termin<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-2">
                                        <div class="col-md-12">
                                            <label class="form-label" for="no_kontrak">No Kontrak</label>
                                            <input type="text" class="form-control" id="no_kontrakEdit" name="no_kontrakEdit" readonly>
                                            <input type="text" class="form-control" id="no_fakturEdit" name="no_fakturEdit" hidden>
                                            <input type="text" class="form-control" id="id_kontrakEdit" name="id_kontrakEdit" hidden>
                                            <input type="text" class="form-control" id="id_terminEdit" name="id_terminEdit" hidden>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="jml_termin">Jumlah Termin</label>
                                            <input type="number" class="form-control" id="jml_terminEdit" name="jml_terminEdit">
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="jml_termin">Keterangan</label>
                                            <textarea type="text" class="form-control" id="keteranganEdit" name="keteranganEdit" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Update</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalKonfirmKirim" tabindex="-1" aria-labelledby="modalKonfirmKirimLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md">
                        <div class="modal-content">
                            <form id="formKonfirmKirim" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h3 class="modal-title" id="modalKonfirmKirimLabel"><i class="fa-solid fa-triangle-exclamation"></i> Perhatian!!
                                        <td for="smallInput" class="form-label">
                                    </h3>
                                </div>
                                <div class="modal-body">
                                    <h4><strong style="color: red;">Pastikan termin kontrak sudah sesuai.</strong></h4></br></br>
                                    <h5><strong>Apakah Anda ingin melanjutkan mengirim kontrak dengan nomor <strong style="color: red;"><span id="no_kontrak_span" nama="no_kontrak_span"> </span></strong> ke TPHP?</strong></h5>
                                    <input type="text" class="form-control" id="no_faktur_kirim" name="no_faktur_kirim" hidden>
                                    <input type="text" class="form-control" id="no_kontrak_kirim" name="no_kontrak_kirim" hidden>
                                    <input type="text" class="form-control" id="id_kontrak_kirim" name="id_kontrak_kirim" hidden>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success">Kirim</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                                </div>
                            </form>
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
                            <i class='bx bxs-check-square'></i>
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
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
                            new bootstrap.Tooltip(tooltipTriggerEl);
                        });
                    });
                    $(document).ready(function() {
                        function loadTable(pageUrl = null) {
                            var search = $('#search').val();
                            var url = pageUrl ? pageUrl : '<?php echo base_url('kontrak/index'); ?>';
                            $.ajax({
                                url: url,
                                data: {
                                    search: search
                                },
                                success: function(response) {
                                    $('#kontrakTable').html(response);
                                },
                                error: function(xhr, status, error) {
                                    console.error(xhr.responseText);
                                }
                            });
                        }

                        $(document).on('click', '.pagination a.page-link', function(e) {
                            e.preventDefault();
                            var pageUrl = $(this).attr('href');
                            loadTable(pageUrl);
                        });

                        $('#search').on('input', function() {
                            loadTable();
                        });

                        $('#search').keypress(function(event) {
                            if (event.which == 13) {
                                loadTable();
                            }
                        });

                        loadTable();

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

                        $('#formAddTermin').on('submit', function(e) {
                            e.preventDefault();
                            var data_barang = [];

                            $('#tblBarangKontrak tbody tr').each(function() {
                                var row = {
                                    kode_barang: $(this).find('.kode_barang').text(),
                                    nama_barang: $(this).find('.nama_barang').text(),
                                    jml_brg_kontrak: $(this).find('.jml_kontrak').text(),
                                    harga: $(this).find('.harga').text()
                                };
                                data_barang.push(row);
                            });
                            let formData = $(this).serializeArray();
                            formData.push({
                                name: 'data_barang',
                                value: JSON.stringify(data_barang)
                            });
                            $.ajax({
                                url: '<?= base_url("kontrak/simpan_termin") ?>',
                                type: 'POST',
                                data: formData,
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalAddTermin').modal('hide');
                                        loadTable();
                                        showSuccessToast('Data berhasil disimpan');
                                    } else {
                                        showErrorToast('Gagal menyimpan data' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat mengirim data.');
                                }
                            });
                        });

                        $('#formEditTermin').on('submit', function(e) {
                            e.preventDefault();

                            $.ajax({
                                url: '<?= base_url("kontrak/update_termin") ?>',
                                type: 'POST',
                                data: $(this).serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalEditTermin').modal('hide');
                                        loadTable();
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

                        $('#formKonfirmKirim').on('submit', function(e) {
                            e.preventDefault();

                            $.ajax({
                                url: '<?= base_url("kontrak/kirim_tphp") ?>',
                                type: 'POST',
                                data: $(this).serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalKonfirmKirim').modal('hide');
                                        loadTable();
                                        showSuccessToast('Kontrak berhasil dikirim ke TPHP');
                                    } else {
                                        showErrorToast('Gagal mengirim kontrak: ' + response.message);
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