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
                            <h5 class="card-header">List Data Retur</h5>
                            <div class="card-body">
                                <?php if ($this->session->userdata('level') == 'PPK' || $this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'TPHP') : ?>
                                    <div class="demo-inline-spacing">
                                        <a href="<?php echo base_url('kontrak/index') ?>" class="btn btn-success">Lihat Daftar Kontrak</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Data Retur</h5>
                            <div class="card-body">
                                <ul class="nav nav-pills mb-3" role="tablist">
                                    <li class="nav-item">
                                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-home" aria-controls="navs-pills-top-home" aria-selected="true">
                                            <a class="bx-flashing-hover">
                                                Aktif
                                            </a>
                                            <span id="badgeBelumProses" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger"></span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                                            <a class="bx-flashing-hover">
                                                Riwayat
                                            </a>
                                        </button>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                                        <div class="table-responsive text-warp">
                                            <table id="returBarangTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Retur ID</th>
                                                        <th>No Kontrak</th>
                                                        <th>Tgl Retur</th>
                                                        <th>Jumlah barang retur</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                                        <div class="table-responsive text-warp">
                                            <table id="returBarangTableRiwayat" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Retur ID</th>
                                                        <th>No Kontrak</th>
                                                        <th>Tgl Retur</th>
                                                        <th>Jumlah barang retur</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="modalReturKontrakEdit" tabindex="-1" aria-labelledby="modalReturKontrakLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <form id="form_edit_retur" enctype="multipart/form-data" method="post">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalReturKontrakLabel">Perbaikan Kontrak <td for="smallInput" class="form-label">
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="" />
                                                    <input type="text" class="form-control" id="retur_id" name="retur_id" hidden readonly value="" />
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="no_kontrak">Nomor Kontrak</label>
                                                        <div class="col-sm-3">
                                                            <input readonly type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" value="" />
                                                        </div>

                                                        <label class="col-sm-1 col-form-label" for="id_supplier">Supplier</label>
                                                        <div class="col-sm-5">
                                                            <input hidden readonly type="text" class="form-control" id="id_supplier" name="id_supplier" value="" />
                                                            <input readonly type="text" class="form-control" id="nama_supplier" name="nama_supplier" value="" />
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <label class="col-sm-2 col-form-label" for="tgl_retur">Tanggal Permintaan Retur</label>
                                                        <div class="col-sm-3">
                                                            <input readonly type="date" class="form-control" id="tgl_retur" name="tgl_retur" />
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="table-responsive text-warp">
                                                            <table class="table table-hover">
                                                                <thead>
                                                                    <tr>
                                                                        <th>No</th>
                                                                        <th>Kode Barang</th>
                                                                        <th>Nama Barang</th>
                                                                        <th>Jumlah Barang Dikontrak</th>
                                                                        <th>Jumlah Barang Sudah Masuk</th>
                                                                        <th>Jumlah Barang Retur</th>
                                                                        <th>Harga Satuan</th>
                                                                        <th>Subtotal</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="tabelPerbaikanRetur">
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-warning" id="btnProses">Proses</button>
                                                    </div>
                                            </form>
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
                                        <i class='bx bxs-check-square'></i>
                                        <div class="me-auto fw-semibold">Alert</div>
                                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                                </div>
                            <?php endif; ?>
                            <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-danger top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                                <div class="toast-header">
                                    <i class="bx bxs-warning"></i>
                                    <div class="me-auto fw-semibold">Status Kontrak</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body"></div>
                            </div>

                            <div id="successData" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                                <div class="toast-header">
                                    <i class='bx bxs-check-square'></i>
                                    <div class="me-auto fw-semibold">Alert</div>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                                </div>
                                <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                            </div>
                            <script>
                                (function($) {
                                    $(document).ready(function() {
                                        let table2Initialized = false;
                                        $('#returBarangTable').DataTable({
                                            processing: true,
                                            serverSide: true,
                                            searching: true,
                                            ajax: {
                                                url: 'getDatatableReturKontrak',
                                                type: 'POST'
                                            },
                                            columns: [{
                                                    data: 'no'
                                                },
                                                {
                                                    data: 'retur_id'
                                                },
                                                {
                                                    data: 'no_kontrak'
                                                },
                                                {
                                                    data: 'tgl_retur'
                                                },
                                                {
                                                    data: 'jml_retur'
                                                },
                                                {
                                                    data: 'button'
                                                }
                                            ]
                                        });

                                        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                                            const target = $(e.target).data('bs-target');

                                            if (target === '#navs-pills-top-profile' && !table2Initialized) {
                                                $('#returBarangTableRiwayat').DataTable({
                                                    processing: true,
                                                    serverSide: true,
                                                    searching: true,
                                                    ajax: {
                                                        url: 'getDatatableReturKontrakRiwayat',
                                                        type: 'POST'
                                                    },
                                                    columns: [{
                                                            data: 'no'
                                                        },
                                                        {
                                                            data: 'retur_id'
                                                        },
                                                        {
                                                            data: 'no_kontrak'
                                                        },
                                                        {
                                                            data: 'tgl_retur'
                                                        },
                                                        {
                                                            data: 'jml_retur'
                                                        }
                                                    ]
                                                });
                                                table2Initialized = true;
                                            }
                                        });
                                    });
                                })(jQuery);
                            </script>
                            <script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js') ?>"></script>
                            <script>
                                function viewKontrak(retur_id, jenis_retur, status) {
                                    var url = '<?php echo base_url('kontrak/viewKontrakRetur/'); ?>' + retur_id;
                                    $.ajax({
                                        url: url,
                                        type: 'GET',
                                        dataType: "JSON",
                                        success: function(data) {
                                            $('#retur_id').val(data[0].retur_id);
                                            $("#no_faktur").val(data[0].no_faktur);
                                            $("#no_kontrak").val(data[0].no_kontrak);
                                            $("#id_supplier").val(data[0].id_supplier);
                                            $("#nama_supplier").val(data[0].nama_supplier);
                                            $("#tgl_retur").val(data[0].tgl_retur);

                                            var tableBody = $('#tabelPerbaikanRetur');
                                            tableBody.empty();

                                            $.each(data, function(index, item) {
                                                var subtotal = item.jml_brg_kontrak * item.harga;
                                                var perbaikanKontrak = item.jml_brg_kontrak - item.jml_retur;
                                                var formattedSubtotal = subtotal ? subtotal.toLocaleString('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR'
                                                }) : '-';
                                                var formattedHarga = item.harga ? item.harga.toLocaleString('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR'
                                                }) : '-';

                                                var row = `<tr>
                        <td>${index + 1}</td>
                        <td>
                            <input type="hidden" name="kode_barang_retur[]" value="${item.kode_barang}">
                            <strong>${item.kode_barang}</strong>
                        </td>
                        <td>${item.nama_barang}</td>
                        <td>${item.jml_brg_kontrak}</td>
                        <td> 
                            <input type="hidden" name="jml_brg_terima[]" value="${item.jml_brg_terima}">
                            ${item.jml_brg_terima}
                        </td>
                        <td>${item.jml_retur}</td>
                        <td>${formattedHarga}</td>
                        <td>${formattedSubtotal}</td>
                    </tr>`;
                                                tableBody.append(row);
                                            });

                                            document.getElementById('btnProses').style.display = 'none';
                                            const modalElement = document.getElementById('modalReturKontrakEdit');
                                            const modal = new bootstrap.Modal(modalElement, {
                                                backdrop: 'static',
                                                keyboard: false
                                            });
                                            modal.show();
                                        },
                                        error: function(xhr) {},
                                        complete: function() {}
                                    });
                                }


                                function edit_retur_kontrak(retur_id, jenis_retur) {
                                    var url = '<?php echo base_url('kontrak/viewKontrakRetur/'); ?>' + retur_id;
                                    $.ajax({
                                        url: url,
                                        type: 'GET',
                                        dataType: "JSON",
                                        success: function(data) {
                                            $('#retur_id').val(data[0].retur_id);
                                            $("#no_faktur").val(data[0].no_faktur);
                                            $("#no_kontrak").val(data[0].no_kontrak);
                                            $("#id_supplier").val(data[0].id_supplier);
                                            $("#nama_supplier").val(data[0].nama_supplier);
                                            $("#tgl_retur").val(data[0].tgl_retur);

                                            var tableBody = $('#tabelPerbaikanRetur');
                                            tableBody.empty();

                                            $.each(data, function(index, item) {
                                                var subtotal = item.jml_brg_kontrak * item.harga;
                                                var perbaikanKontrak = item.jml_brg_kontrak - item.jml_retur;
                                                var formattedSubtotal = subtotal ? subtotal.toLocaleString('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR'
                                                }) : '-';
                                                var formattedHarga = item.harga ? item.harga.toLocaleString('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR'
                                                }) : '-';

                                                var row = `<tr>
                        <td>${index + 1}</td>
                        <td>
                            <input type="hidden" name="kode_barang_retur[]" value="${item.kode_barang}">
                            <strong>${item.kode_barang}</strong>
                        </td>
                        <td>${item.nama_barang}</td>
                        <td>${item.jml_brg_kontrak}</td>
                        <td> 
                            <input type="hidden" name="jml_brg_terima[]" value="${item.jml_brg_terima}">
                            ${item.jml_brg_terima}
                        </td>
                        <td>${item.jml_retur}</td>
                        <td>${formattedHarga}</td>
                        <td>${formattedSubtotal}</td>
                        <td>
                            <input type="number" class="form-control" id="perbaikan_${item.kode_barang}" name="perbaikan[]" placeholder="Perbaikan" min="0" value="${perbaikanKontrak}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                        </td>
                    </tr>`;
                                                tableBody.append(row);
                                            });

                                            const modalElement = document.getElementById('modalReturKontrakEdit');
                                            const modal = new bootstrap.Modal(modalElement, {
                                                backdrop: 'static',
                                                keyboard: false
                                            });
                                            modal.show();
                                        },
                                        error: function(xhr) {},
                                        complete: function() {}
                                    });
                                }

                                $('#form_edit_retur').on('submit', function(e) {
                                    e.preventDefault();

                                    let isValid = false;
                                    let hasInvalid = false;

                                    $('input[name="perbaikan[]"]').each(function() {
                                        let val = $(this).val().trim();

                                        if (val !== '') {
                                            let jumlah = parseInt(val);

                                            if (isNaN(jumlah) || jumlah < 0) {
                                                hasInvalid = true;
                                                return false;
                                            }

                                            if (jumlah > 0) {
                                                isValid = true;
                                            }
                                        }
                                    });

                                    if (hasInvalid) {
                                        document.querySelector('#warningToast .toast-body').textContent = "Nilai perbaikan harus berupa angka >= 0.";
                                        var toast = new bootstrap.Toast(document.getElementById('warningToast'));
                                        toast.show();
                                        return;
                                    }

                                    if (!isValid) {
                                        document.querySelector('#warningToast .toast-body').textContent = "Harap isi jumlah konfirmasi retur";
                                        var toast = new bootstrap.Toast(document.getElementById('warningToast'));
                                        toast.show();
                                        return;
                                    }

                                    var form = this;
                                    var formData = new FormData(form);

                                    $.ajax({
                                        type: "POST",
                                        url: "<?php echo base_url('kontrak/prosesPerbaikanRetur'); ?>",
                                        data: formData,
                                        contentType: false,
                                        processData: false,
                                        dataType: "json",
                                        success: function(response) {
                                            if (response.status == 'success') {
                                                $('#modalReturKontrakEdit').modal('hide');
                                                document.querySelector('#successData .toast-body').textContent = "Berhasil memproses barang retur.";
                                                var toast = new bootstrap.Toast(document.getElementById('successData'));
                                                toast.show();
                                                $('#returBarangTable').DataTable().ajax.reload();
                                            } else {
                                                document.querySelector('#warningToast .toast-body').textContent = "Gagal memproses barang retur.";
                                                var toast = new bootstrap.Toast(document.getElementById('warningToast'));
                                                toast.show();
                                            }
                                        },
                                        error: function(xhr) {
                                            document.querySelector('#warningToast .toast-body').textContent = "Terjadi kesalahan saat memproses permintaan.";
                                            var toast = new bootstrap.Toast(document.getElementById('warningToast'));
                                            toast.show();
                                        }
                                    });
                                });
                            </script>