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
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="mb-0">Data Unit</h5>
                                <a href="javascript:void(0)" class="btn btn-primary ms-2" onclick="addUnit()">
                                    <i class="fa fa-plus me-2"></i>Tambah Unit
                                </a>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover" id="unitTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Unit</th>
                                                <th>Nama Instalasi</th>
                                                <th>Aktif?/Non Aktif?</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modalAddUnit" tabindex="-1" aria-labelledby="modalAddUnitLabel" aria-hidden="true">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form id="formAddUnit" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalAddUnitLabel">Tambah Unit</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="nama_unitAdd" class="form-label">Nama Unit</label>
                                                <input type="text" class="form-control" id="nama_unitAdd" name="nama_unitAdd" placeholder="Nama Unit" />
                                            </div>

                                            <div class="col-md-12">
                                                <label for="instalasiAdd" class="form-label">Instalasi</label>
                                                <select class="form-select" id="instalasiAdd" name="instalasiAdd">
                                                </select>
                                            </div>

                                            <div class="col-md-12">
                                                <label for="is_activeAdd" class="form-label">Status Active?</label>
                                                <select class="form-select" id="is_activeAdd" name="is_activeAdd">
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success" id="btnSimpanUnit">Simpan</button>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="modalViewUnit" tabindex="-1" aria-labelledby="modalViewUnitLabel" aria-hidden="true">
                        <div class="modal-dialog modal-md">
                            <div class="modal-content">
                                <form id="formEditUnit" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalViewUnitLabel">Detail Unit</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <label for="nama_unitView" class="form-label">Nama Unit</label>
                                                <input type="hidden" id="id" name="id" />
                                                <input type="text" class="form-control" id="nama_unitView" name="nama_unitView" placeholder="Nama Unit" />
                                            </div>

                                            <div class="col-md-12">
                                                <label for="instalasiView" class="form-label">Instalasi</label>
                                                <select class="form-select" id="instalasiView" name="instalasiView">
                                                </select>
                                            </div>

                                            <div class="col-md-12">
                                                <label for="is_activeView" class="form-label">Status Active?</label>
                                                <select class="form-select" id="is_activeView" name="is_activeView">
                                                    <option value="yes">Ya</option>
                                                    <option value="no">Tidak</option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success" id="btnEditUnit">Perbaharui</button>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="confirmNonAktif" tabindex="-1" aria-labelledby="confirmNonAktifLabel" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-centered">
                            <div class="modal-content">
                                <form id="formDelUnit" enctype="multipart/form-data" method="post">
                                    <div class="modal-header ">
                                        <h4 class="modal-title" id="confirmNonAktifLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" id="idNon" name="idNon">
                                        <input type="hidden" id="num" name="num">
                                        <h5>Apakah anda yakin ingin<span id="unit_text"> </span><strong><span style="color:red" id="nama_unitDel"></span></strong> ini?.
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
                        $(document).ready(function() {
                            let t = $('#unitTable').DataTable({
                                processing: true,
                                serverSide: true,
                                ajax: {
                                    url: '<?= base_url("unitmaster/getDatatableUnit") ?>',
                                    type: 'POST'
                                },
                                columns: [{
                                        data: null,
                                        orderable: false,
                                        searchable: false
                                    },
                                    {
                                        data: 'view',
                                    },
                                    {
                                        data: 'nama_instalasi',
                                    },
                                    {
                                        data: 'status',
                                    }
                                ],
                                createdRow: function(row, data, dataIndex) {
                                    let pageInfo = t.page.info();
                                    $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
                                }
                            });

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

                            function toggleButtonLoading($btn, isLoading, loadingText = 'Memproses...') {
                                if (isLoading) {
                                    $btn.data('original-html', $btn.html());
                                    $btn.prop('disabled', true)
                                        .attr('aria-busy', 'true')
                                        .html(
                                            '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                                            loadingText
                                        );
                                } else {
                                    const original = $btn.data('original-html') || 'Ya';
                                    $btn.prop('disabled', false)
                                        .attr('aria-busy', 'false')
                                        .html(original);
                                }
                            }

                            $('#formAddUnit').on('submit', function(e) {
                                e.preventDefault();

                                const $form = $(this);
                                const $btn = $('#btnSimpanUnit');

                                if ($btn.prop('disabled')) return;

                                toggleButtonLoading($btn, true, 'Menyimpan...');

                                $.ajax({
                                        url: '<?= base_url("unitmaster/addUnit") ?>',
                                        type: 'POST',
                                        data: $form.serialize(),
                                        dataType: 'json'
                                    })
                                    .done(function(response) {
                                        if (response.status === true) {
                                            $('#modalAddUnit').modal('hide');
                                            $form[0].reset();
                                            showSuccessToast('Data berhasil disimpan');
                                            $('#unitTable').DataTable().ajax.reload(null, false);
                                        } else {
                                            showErrorToast('Gagal menyimpan data: ' + (response.message || ''));
                                        }
                                    })
                                    .fail(function() {
                                        showErrorToast('Terjadi kesalahan saat memproses data.');
                                    })
                                    .always(function() {
                                        toggleButtonLoading($btn, false);
                                    });
                            });

                            $('#formEditUnit').on('submit', function(e) {
                                e.preventDefault();

                                const $form = $(this);
                                const $btn = $('#btnEditUnit');

                                if ($btn.prop('disabled')) return;

                                toggleButtonLoading($btn, true, 'Memperbaharui...');

                                $.ajax({
                                        url: '<?= base_url("unitmaster/updateUnit") ?>',
                                        type: 'POST',
                                        data: $form.serialize(),
                                        dataType: 'json'
                                    })
                                    .done(function(response) {
                                        if (response.status === true) {
                                            $('#modalViewUnit').modal('hide');
                                            $form[0].reset();
                                            showSuccessToast('Data berhasil diperbarui');
                                            $('#unitTable').DataTable().ajax.reload(null, false);
                                        } else {
                                            showErrorToast('Gagal memperbarui data: ' + (response.message || ''));
                                        }
                                    })
                                    .fail(function() {
                                        showErrorToast('Terjadi kesalahan saat memproses data.');
                                    })
                                    .always(function() {
                                        toggleButtonLoading($btn, false);
                                    });
                            });

                            $('#formDelUnit').on('submit', function(e) {
                                e.preventDefault();

                                const $form = $(this);
                                const $btn = $('#btnConfirmHapus');

                                if ($btn.prop('disabled')) return;

                                toggleButtonLoading($btn, true, 'Menghapus...');

                                $.ajax({
                                        url: '<?= base_url("unitmaster/deleteUnit") ?>',
                                        type: 'POST',
                                        data: $form.serialize(),
                                        dataType: 'json'
                                    })
                                    .done(function(response) {
                                        if (response.status === true) {
                                            $('#confirmNonAktif').modal('hide');
                                            $form[0].reset();
                                            showSuccessToast('Data berhasil di non aktifkan!');
                                            $('#unitTable').DataTable().ajax.reload(null, false);
                                        } else {
                                            showErrorToast('Gagal menonaktifkan instalasi: ' + (response.message || ''));
                                        }
                                    })
                                    .fail(function() {
                                        showErrorToast('Terjadi kesalahan saat memproses data.');
                                    })
                                    .always(function() {
                                        toggleButtonLoading($btn, false);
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
                    <script>
                        function addUnit() {
                            $('#formAddUnit')[0].reset();
                            $('#modalAddUnit').modal('show');
                            $('#instalasiAdd').select2({
                                width: '100%',
                                dropdownParent: $('#modalAddUnit'),
                                placeholder: 'Ketik nama instalasi',
                                ajax: {
                                    url: '<?php echo base_url('unitmaster/search_instalasi'); ?>',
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
                            });
                        }

                        function delUnit(id, num) {
                            $.ajax({
                                url: '<?= base_url("unitmaster/viewUnit") ?>',
                                type: 'POST',
                                data: {
                                    id: id,
                                    num: num
                                },
                                dataType: 'json',
                                success: function(response) {
                                    $('#formDelUnit')[0].reset();
                                    $('#confirmNonAktif').modal('show');
                                    if (num == 1) {
                                        $('#unit_text').text(' mengaktifkan ');
                                    } else {
                                        $('#unit_text').text(' menonaktifkan ');
                                    }
                                    $('#num').val(num);
                                    $('#nama_unitDel').text(response.dataUnit.nama_unit);
                                    $('#idNon').val(response.dataUnit.id);
                                }
                            });
                        }

                        function viewUnit(id) {
                            $.ajax({
                                url: '<?= base_url("unitmaster/viewUnit") ?>',
                                type: 'POST',
                                data: {
                                    id: id
                                },
                                dataType: 'json',
                                success: function(response) {
                                    $('#formEditUnit')[0].reset();
                                    $('#modalViewUnit').modal('show');
                                    if (response.dataUnit.instalasi == 0) {
                                        $('#instalasiView').append(`<option value="" selected disabled>Pilih Instalasi</option>`);
                                    } else {
                                        $('#instalasiView').append(`<option value="${response.dataUnit.instalasi}" selected>${response.dataUnit.nama_instalasi}</option>`);
                                    }
                                    $('#id').val(response.dataUnit.id);
                                    $('#nama_unitView').val(response.dataUnit.nama_unit);
                                    $('#is_activeView').val(response.dataUnit.status);
                                    $('#instalasiView').select2({
                                        width: '100%',
                                        dropdownParent: $('#modalViewUnit'),
                                        placeholder: 'Ketik nama instalasi',
                                        ajax: {
                                            url: '<?php echo base_url('unitmaster/search_instalasi'); ?>',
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
                                    });
                                }
                            });
                        }
                    </script>

                    <?php $this->load->view("template/footer.php") ?>