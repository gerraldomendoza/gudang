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
                        <div class="row">
                            <div class="card">
                                <h5 class="card-header"><strong>Riwayat Permohonan Retur Barang</strong></h5>
                                <div class="card-body">
                                    <form id="searchForm" class="form-inline">
                                    </form>
                                    <div class="table-responsive text-wrap">
                                        <table id="tableRiwayatRetur" class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>ID Retur</th>
                                                    <th>Tanggal Retur</th>
                                                    <th>Created By</th>
                                                    <th>Cetak</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalAddRetur" tabindex="-1" aria-labelledby="modalAddReturLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formAddRetur" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalAddReturLabel">Permohonan Retur Barang<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_permintaan">Tanggal Retur</label>
                                            <input type="text" class="form-control" id="tgl_retur" name="tgl_retur" value="<?php echo date('d-m-Y H:i:s') ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3 align-items-end mt-1">
                                        <div class="col-12 col-md-7">
                                            <label class="form-label" for="kode_barangAdd">Pilih Barang</label>
                                            <select class="form-select w-100" id="kode_barangAdd" name="kode_barangAdd" aria-describedby="kodeBarangSKHelp"></select>
                                            <input type="hidden" id="stok_unitAdd" name="stok_unitAdd">
                                            <input type="hidden" id="no_batchAdd" name="no_batchAdd">
                                        </div>

                                        <div class="col-6 col-md-3">
                                            <label class="form-label" for="jumlah_returAdd">Jumlah</label>
                                            <input type="number" class="form-control" id="jumlah_returAdd" name="jumlah_returAdd" placeholder="0" min="0" step="1" autocomplete="off">
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <div class="d-grid d-md-flex gap-2">
                                                <button type="button" class="btn btn-primary" id="btnTambahAdd" onclick="tambahBarangAdd()">Tambah</button>
                                                <button type="button" id="btnBatal" class="btn btn-secondary d-none" onclick="batalEditAdd()">Batal</button>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <table id="tableDetailReturAdd" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:160px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:160px">Jumlah Retur</th>
                                                            <th style="width:120px">Hapus</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success" id="btnAddRetur">Ajukan Retur</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalVerifikasiRetur" tabindex="-1" aria-labelledby="modalVerifikasiReturLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formVerifikasiRetur" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalVerifikasiReturLabel">Verifikasi Retur Barang<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="id_returV">ID Retur</label>
                                            <input type="text" class="form-control" id="id_returV" name="id_returV" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_returV">Tanggal Retur</label>
                                            <input type="text" class="form-control" id="tgl_returV" name="tgl_returV" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3 align-items-end mt-1">
                                        <div class="col-12 col-md-7">
                                            <input type="hidden" id="stok_unitV" name="stok_unitV">
                                            <input type="hidden" id="no_batchV" name="no_batchV">
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <table id="tableDetailReturV" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:160px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:160px">Jumlah Retur Saat Ini</th>
                                                            <th style="width:160px">Perubahan Jumlah Retur </th>
                                                            <th style="width:120px">Hapus</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success" id="btnVerifikasiRetur">Verifikasi Retur</button>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalViewRetur" tabindex="-1" aria-labelledby="modalViewReturLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formViewRetur" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalViewReturLabel">Detail Retur Barang<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="id_returView">ID Retur</label>
                                            <input type="text" class="form-control" id="id_returView" name="id_returView" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_returView">Tanggal Retur</label>
                                            <input type="text" class="form-control" id="tgl_returView" name="tgl_returView" readonly>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="status">Status</label>
                                            <input type="text" class="form-control" id="status" name="status" readonly>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <table id="tableDetailReturView" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:160px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:160px">Jumlah Retur</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="confirmDeteleRetur" tabindex="-1" aria-labelledby="confirmDeteleReturLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header ">
                                <h4 class="modal-title" id="confirmDeteleReturLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="retur_idDelete" name="retur_idDelete">
                                <h5>Apakah anda yakin ingin membatalkan retur dengan ID Retur: <strong><span id="retur_idDeleteText"></span></strong> ini?.
                                    </br>
                                </h5>
                            </div>
                            <div class="modal-footer ">
                                <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Tidak</button>
                                <button type="button" class="btn btn-danger " id="btnConfirmHapus">Ya</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-info top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-warning"></i>
                        <div class="me-auto fw-semibold">Alert</div>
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
                        const now = new Date();
                        const day = now.getDate();
                        const btn = document.getElementById('tambah-permintaan1');

                        if (btn) {
                            // Pastikan tidak navigate
                            btn.setAttribute('href', '#');
                            // Pastikan tidak ada onclick lama yang nembak toast
                            btn.removeAttribute('onclick');
                            // Pasang handler modal
                            btn.addEventListener('click', alertTambahPermintaanSukuCadang);
                        }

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
                    });
                    $(document).ready(function() {
                        let t = $('#tableRiwayatRetur').DataTable({
                            processing: true,
                            serverSide: true,
                            ajax: {
                                url: '<?= base_url("unit/retur/getDatatableReturUnit") ?>',
                                type: 'POST'
                            },
                            columns: [{
                                    data: null,
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'id_retur'
                                },
                                {
                                    data: 'tgl_retur'
                                },
                                {
                                    data: 'nama_pegawai'
                                },
                                {
                                    data: 'aksi',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'status_retur',
                                    orderable: false,
                                    searchable: false
                                }
                            ],
                            createdRow: function(row, data, dataIndex) {
                                let pageInfo = t.page.info();
                                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
                            }
                        });

                        $('#btnConfirmHapus').off('click').on('click', function() {

                            const retur_id = $('#retur_idDelete').val();
                            if (!retur_id) {
                                showErrorToast('retur_id tidak valid');
                                return;
                            }

                            const $btn = $(this);
                            $btn.prop('disabled', true).text('Memproses...');

                            $.ajax({
                                url: '<?= base_url("unit/retur/cancelRetur") ?>',
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    retur_id: retur_id
                                    // '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>' // jika CSRF aktif
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).text('Ya');
                                },
                                success: function(res) {
                                    if (res && res.status) {
                                        showSuccessToast(res.message || 'Retur berhasil dibatalkan');
                                        $('#confirmDeteleRetur').modal('hide');

                                        $('#tableRiwayatRetur').DataTable().ajax.reload(null, false);
                                    } else {
                                        showErrorToast(res.message || 'Gagal membatalkan retur');
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan pada server');
                                }
                            });
                        });
                    });

                    function viewRetur(retur_id) {
                        $.ajax({
                            url: '<?= base_url("unit/retur/viewReturBarang") ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                retur_id
                            },
                            success: function(res) {
                                if (!res || !res.retur) {
                                    showErrorToast(res?.message || 'Gagal mengambil data retur');
                                    return;
                                }
                                const r = res.retur;
                                $('#id_returView').val(r.retur_id);
                                $('#tgl_returView').val(r.tgl_retur);

                                if (r.status_retur == 2) {
                                    $('#status').val('Retur Sudah diproses gudang rumah tangga');
                                } else {
                                    $('#status').val('Menunggu proses gudang rumah tangga');
                                }

                                renderDetailRowsView(res.detailBarangRetur || []);
                                $('#modalViewRetur').modal('show');
                            },
                            error: function() {
                                showErrorToast('Terjadi kesalahan pada server');
                            }
                        });
                    }

                    function renderDetailRowsView(detail) {
                        const $tb = $('#tableDetailReturView tbody').empty();

                        detail.forEach((it, i) => {
                            const tr = `
                          <tr>
                            <td class="text-center">${i + 1}</td>
                            <td>
                              <strong>${it.kode_barang}</strong>
                            </td>
                            <td>${it.nama_barang ?? ''}</td>
                            <td class="text-end">${parseInt(it.jml_retur || 0, 10)}</td>

                          </tr>`;
                            $tb.append(tr);
                        });
                    }

                    let deletedDetailIdsV = [];

                    function openVerifikasiRetur(retur_id) {
                        $.ajax({
                            url: '<?= base_url("unit/retur/viewReturVerifikasi") ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                retur_id
                            },
                            success: function(res) {
                                if (!res || !res.status) {
                                    showErrorToast(res?.message || 'Gagal memuat retur');
                                    return;
                                }
                                $('#id_returV').val(res.retur.retur_id);
                                $('#tgl_returV').val(res.retur.tgl_retur);

                                renderDetailRowsVerif(res.detail_retur || []);
                                $('#modalVerifikasiRetur').modal('show');
                            },
                            error: function() {
                                showErrorToast('Terjadi kesalahan server');
                            }
                        });
                    }

                    function renderDetailRowsVerif(detail) {
                        deletedDetailIdsV = [];
                        const $tb = $('#tableDetailReturV tbody').empty();

                        detail.forEach((it, i) => {
                            const tr = `
                                        <tr data-kode="${it.kode_barang}" data-stok="${parseInt(it.stok_unit||0,10)}">
                                            <td class="text-center">${i + 1}</td>
                                            <td>
                                            <strong>${it.kode_barang}</strong>
                                            <input type="hidden" name="id_detail[]" value="${it.id}">
                                            <input type="hidden" name="kode_barang_old[]" value="${it.kode_barang}">
                                            <input type="hidden" name="old_no_batch[]" value="${it.no_batch ?? ''}">
                                            <input type="hidden" name="qty_old[]" value="${parseInt(it.jml_retur||0,10)}">
                                            </td>
                                            <td>${it.nama_barang ?? ''}</td>
                                            <td class="text-end">${parseInt(it.jml_retur || 0, 10)}</td>
                                            <td><input type="number" min="0" step="1" class="form-control" name="qty_new[]" value="${parseInt(it.jml_retur || 0, 10)}"></td>
                                            <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusRowExistingV(this, ${it.id})">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                            </td>
                                        </tr>
                                        `;
                            $tb.append(tr);
                        });

                        renumberRowsVerif();
                    }

                    function renumberRowsVerif() {
                        $('#tableDetailReturV tbody tr').each(function(i) {
                            $(this).find('td:first').text(i + 1);
                        });
                    }

                    function hapusRowExistingV(btn, id_detail) {
                        if (id_detail && !deletedDetailIdsV.includes(id_detail)) deletedDetailIdsV.push(id_detail);
                        $(btn).closest('tr').remove();
                        renumberRowsVerif();
                    }

                    // VALIDASI stok_unit agregat per kode
                    function validateStokUnitVerif() {
                        const reqByKode = {};
                        const stokByKode = {};
                        $('#tableDetailReturV tbody tr').each(function() {
                            const $tr = $(this);
                            const kode = ($tr.attr('data-kode') || '').trim();
                            const stok = parseInt($tr.attr('data-stok') || '0', 10);
                            const qNew = parseInt($tr.find('input[name="qty_new[]"]').val() || '0', 10);

                            if (!kode) return;
                            if (!reqByKode[kode]) reqByKode[kode] = 0;
                            reqByKode[kode] += (isNaN(qNew) ? 0 : qNew);

                            // stok per kode (sama untuk semua baris kode tsb; ambil yg terbesar)
                            stokByKode[kode] = Math.max(stokByKode[kode] || 0, stok);
                        });

                        const over = [];
                        Object.keys(reqByKode).forEach(k => {
                            const req = reqByKode[k] || 0;
                            const stok = stokByKode[k] || 0;
                            if (req > stok) over.push({
                                kode: k,
                                req,
                                stok
                            });
                        });

                        if (over.length) {
                            // Highlight input bermasalah
                            $('#tableDetailReturV tbody tr').each(function() {
                                const $tr = $(this);
                                const kode = ($tr.attr('data-kode') || '').trim();
                                if (over.find(o => o.kode === kode)) {
                                    $tr.find('input[name="qty_new[]"]').addClass('is-invalid');
                                } else {
                                    $tr.find('input[name="qty_new[]"]').removeClass('is-invalid');
                                }
                            });
                            const msg = over.map(o => `Kode ${o.kode}: retur ${o.req}, stok ${o.stok}`).join('<br>');
                            showErrorToast('Jumlah retur melebihi stok unit:<br>' + msg);
                            return false;
                        }

                        // bersihkan highlight
                        $('#tableDetailReturV tbody input[name="qty_new[]"]').removeClass('is-invalid');
                        return true;
                    }

                    // SUBMIT verifikasi
                    $('#formVerifikasiRetur').off('submit').on('submit', function(e) {
                        e.preventDefault();

                        // Cegah penambahan item (tidak ada "new_*" di form verifikasi)
                        if (!validateStokUnitVerif()) return;

                        const formData = $(this).serializeArray();
                        formData.push({
                            name: 'id_returV',
                            value: $('#id_returV').val()
                        });
                        formData.push({
                            name: 'tgl_returV',
                            value: $('#tgl_returV').val()
                        });
                        deletedDetailIdsV.forEach(id => formData.push({
                            name: 'deleted_ids[]',
                            value: id
                        }));

                        $('#btnVerifikasiRetur').prop('disabled', true).text('Memproses...');

                        $.ajax({
                            url: '<?= base_url("unit/retur/verifikasiRetur") ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: formData,
                            success: function(res) {
                                if (res && res.status) {
                                    showSuccessToast(res.message || 'Retur berhasil diverifikasi');
                                    $('#modalVerifikasiRetur').modal('hide');
                                    // reload tabel utama sesuai kebutuhanmu
                                    $('#tableRiwayatRetur').DataTable().ajax.reload(null, false);
                                } else {
                                    showErrorToast(res?.message || 'Verifikasi gagal');
                                }
                            },
                            error: function() {
                                showErrorToast('Terjadi kesalahan pada server');
                            },
                            complete: function() {
                                $('#btnVerifikasiRetur').prop('disabled', false).text('Verifikasi Retur');
                            }
                        });
                    });

                    function openConfirmCancel(retur_id) {
                        $('#retur_idDelete').val(retur_id);
                        $('#retur_idDeleteText').text(retur_id);
                        $('#confirmDeteleRetur').modal('show');
                    }

                    function showWarningToast(msg) {
                        if (window.toastr) toastr.warning(msg);
                        else alert(msg);
                    }

                    function showSuccessToast(msg) {
                        if (window.toastr) toastr.success(msg);
                        else alert(msg);
                    }

                    function toastWarn(msg) {
                        if (typeof showWarningToast === 'function') showWarningToast(msg);
                    }

                    function toastErr(msg) {
                        if (typeof showErrorToast === 'function') showErrorToast(msg);
                    }

                    function toastOK(msg) {
                        if (typeof showSuccessToast === 'function') showSuccessToast(msg);
                    }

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

                    function showErrorToast(messages) {
                        if (!messages || messages.length === 0) return;

                        var warningToast = $('#errorAlertToast');

                        var htmlMessage = Array.isArray(messages) ? messages.join('<br>') : messages;

                        warningToast.find('.toast-body').html(htmlMessage); // pakai .html agar <br> diproses
                        var toast = new bootstrap.Toast(warningToast[0]);
                        toast.show();
                    }
                </script>

                <?php $this->load->view("template/footer.php") ?>