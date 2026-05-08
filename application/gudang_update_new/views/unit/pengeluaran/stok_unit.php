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
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="content-wrapper">
                        <div class="card mb-4">
                            <h5 class="card-header">Stok Barang Unit <strong><mark><?php echo $this->session->userdata('unit_asal'); ?></mark></strong></h5>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover" id="tabelStokUnit">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Stok Unit</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal fade" id="confirmNonAktif" tabindex="-1" aria-labelledby="confirmNonAktifLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <form id="formDelJenis" enctype="multipart/form-data" method="post">
                                <div class="modal-header ">
                                    <h4 class="modal-title" id="confirmNonAktifLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="id_barang" name="id_barang">
                                    <h5>Apakah anda yakin ingin <span style="color:red"> menghapus </span> Kode Barang: <span id="kode_barang_del"> </span> Nama Barang: <strong><span style="color:red" id="nama_barang_del"></span></strong> ini?.
                                        </br>
                                    </h5>
                                </div>
                                <div class="modal-footer ">
                                    <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Tidak</button>
                                    <button type="submit" class="btn btn-danger " id="btnConfirmHapus">Ya</button>
                                </div>
                            </form>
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
                    $(document).ready(function() {
                        let t = $('#tabelStokUnit').DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: {
                                url: '<?= base_url("unit/barang/getStokUnit") ?>',
                                type: 'POST'
                            },
                            columns: [{
                                    data: null,
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'kode_barang'
                                },
                                {
                                    data: 'nama_barang'
                                },
                                {
                                    data: 'stok_unit'
                                },
                                {
                                    data: 'del',
                                    orderable: false,
                                    searchable: false
                                }
                            ],
                            createdRow: function(row, data, dataIndex) {
                                let pageInfo = t.page.info();
                                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
                            }
                        });
                        window.showWarningToast = function(msg) {
                            if (!msg) return;
                            const el = $('#warningToast');
                            el.find('.toast-body').text(msg);
                            new bootstrap.Toast(el[0]).show();
                        };
                        window.showSuccessToast = function(msg) {
                            if (!msg) return;
                            const el = $('#successAlertToast');
                            el.find('.toast-body').text(msg);
                            new bootstrap.Toast(el[0]).show();
                        };
                        window.showErrorToast = function(msgs) {
                            if (!msgs) return;
                            const el = $('#errorAlertToast');
                            const html = Array.isArray(msgs) ? msgs.join('<br>') : msgs;
                            el.find('.toast-body').html(html);
                            new bootstrap.Toast(el[0]).show();
                        };

                        $('#formDelJenis').on('submit', function(e) {
                            e.preventDefault();

                            $.ajax({
                                url: '<?= base_url("unit/barang/delBarangUnit") ?>',
                                type: 'POST',
                                data: $(this).serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#confirmNonAktif').modal('hide');
                                        $('#formDelJenis')[0].reset();
                                        showSuccessToast('Data berhasil dihapus!');
                                        $('#tabelStokUnit').DataTable().ajax.reload(null, false);
                                    } else {
                                        showErrorToast('Gagal menghapus barang: ' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat memproses data.');
                                }
                            });
                        });
                    });

                    function delBarangUnit(id) {
                        $.ajax({
                            url: '<?= base_url("unit/barang/viewBarangUnit") ?>',
                            type: 'POST',
                            data: {
                                id: id
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#formDelJenis')[0].reset();
                                $('#confirmNonAktif').modal('show');
                                $('#kode_barang_del').text(response.dataBarangUnit.kode_barang);
                                $('#nama_barang_del').text(response.dataBarangUnit.nama_barang);
                                $('#id_barang').val(response.dataBarangUnit.id);
                            }
                        });
                    }
                </script>

                <?php $this->load->view("template/footer.php") ?>