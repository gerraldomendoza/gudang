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
                            <h5 class="card-header">Daftar Permintaan Unit</h5>
                            <div class="card-body">
                                <div class="nav-align-top mb-4">
                                    <ul class="nav nav-pills mb-3" role="tablist">
                                        <li class="nav-item">
                                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-home" aria-controls="navs-pills-top-home" aria-selected="true">
                                                <span class="bx-flashing-hover">Belum Proses</span>
                                                <span id="badgeBelumProses" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">
                                                    <?= count($permintaan_unit_belum); ?>
                                                </span>
                                            </button>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-waiting" aria-controls="navs-pills-top-waiting" aria-selected="false">
                                                <span class="bx-flashing-hover">Riwayat Permintaan</span>
                                            </button>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                                                <span class="bx-flashing-hover">Sudah Proses</span>
                                            </button>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-tolak" aria-controls="navs-pills-top-tolak" aria-selected="false">
                                                <span class="bx-flashing-hover">Tolak</span>
                                            </button>
                                        </li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table id="tblBelum" class="table table-hover" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan</th>
                                                            <th>Unit Asal</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="navs-pills-top-waiting" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table id="tblRiwayat" class="table table-hover" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan</th>
                                                            <th>Unit Tujuan</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table id="tblSudah" class="table table-hover" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Pengeluaran</th>
                                                            <th>Tanggal Pengeluaran</th>
                                                            <th>Unit Tujuan</th>
                                                            <th>Bukti Pengeluaran</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="navs-pills-top-tolak" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table id="tblTolak" class="table table-hover" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan</th>
                                                            <th>Unit Asal</th>
                                                        </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalViewPermintaan" tabindex="-1" aria-labelledby="modalViewPermintaanLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formViewPermintaan" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalViewPermintaanLabel">Detail Permintaan<td for="smallInput" class="form-label">
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="id_permintaan">ID Permintaan</label>
                                            <input type="text" class="form-control" id="id_permintaanview" name="id_permintaan" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                                            <input type="text" class="form-control" id="tgl_permintaanview" name="tgl_permintaan" readonly>
                                        </div>
                                    </div>
                                    <div class="row mt-3" id="status">
                                        <div class="col-6">
                                            <label class="form-label" for="tgl_permintaan">Status Permintaan</label>
                                            <textarea type="text" class="form-control" id="status_permintaan" name="status_permintaan" readonly></textarea>
                                        </div>
                                    </div>
                                    <div class="row mt-3" id="penolakan">
                                        <div class="col-12">
                                            <label class="form-label" for="tgl_permintaan">Alasan Penolakan</label>
                                            <textarea type="text" class="form-control" id="alsn_tolak" name="alsn_tolak" readonly></textarea>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <!-- perbaikan: text-wrap, bukan text-warp -->
                                                <table id="tableDetailPermintaanview" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:160px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:160px">Jumlah Permintaan</th>
                                                            <th style="width:160px">Jumlah Disetujui</th>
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

                <div class="modal fade" id="modalViewPengeluaran" tabindex="-1" aria-labelledby="modalViewPengeluaranLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formViewPengeluaran" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalViewPengeluaranLabel">Detail Pengeluaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="id_pengeluaran">ID Pengeluaran</label>
                                            <input type="text" class="form-control" id="id_pengeluaranview" name="id_pengeluaran" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                            <input type="text" class="form-control" id="tgl_pengeluaranview" name="tgl_pengeluaran" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="nama_unit">Unit Asal</label>
                                            <input type="text" class="form-control" id="nama_unitview" name="nama_unit" readonly>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <!-- perbaikan: text-wrap, bukan text-warp -->
                                                <table id="tableDetailPengeluaranview" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:160px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:160px">Jumlah Pengeluaran</th>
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
                <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exLargeModal"> Extra Large</button>
                        <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel4">Detail Pengeluaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                    <div class="row">
                                        <div class="col mb-3">
                                            <label for="id_pengeluaran" class="form-label">ID Pengeluaran</label>
                                            <input type="text" class="form-control" id="id_pengeluaran" name="id_pengeluaran" readonly value="<?php echo $pengeluaran['id_pengeluaran']; ?>"/>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col mb-0">
                                            <label for="tgl_pengeluaran" class="form-label">Tanggal Pengeluaran</label>
                                            <input disabled type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" value="<?php echo $pengeluaran['tgl_pengeluaran']; ?>"/>
                                        </div>
                                        <div class="col mb-0">
                                            <label for="dobExLarge" class="form-label">DOB</label>
                                            <input type="text" id="dobExLarge" class="form-control" placeholder="DD / MM / YY" />
                                        </div>
                                    </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary">Save changes</button>
                                    </div> -->
                <div id="refreshToast" class="bs-toast toast toast-placement-ex m-2 fade bg-primary top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
                    <div class="toast-header">
                        <i class="bx bx-bell me-2"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <small id="toastTime">11 mins ago</small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">Halaman diperbaharui</div>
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

                <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-info top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-warning"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"></div>
                </div>
                <script>
                    $role_spi = '<?= $this->session->userdata('id_akses'); ?>';

                    function showWarningToast(message) {
                        if (!message) return;
                        var warningToast = $('#warningToast');
                        warningToast.find('.toast-body').text(message);
                        var toast = new bootstrap.Toast(warningToast[0]);
                        toast.show();
                    }

                    function viewPermintaan(id_permintaan, status) {

                        $('#tableDetailPermintaanview tbody').empty();
                        $.ajax({
                            url: '<?= base_url("permintaan/getEditPermintaan") ?>',
                            type: 'POST',
                            data: {
                                id_permintaan: id_permintaan
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#modalViewPermintaan').modal('show');
                                if (response.permintaan.stat_permintaan == 2) {
                                    $('#penolakan').show();
                                    $('#alsn_tolak').val(response.permintaan.alsn_tolak);
                                } else {
                                    $('#penolakan').hide();
                                }

                                if (response.permintaan.stat_permintaan == 1) {
                                    $('#status_permintaan').val('Sudah diterima unit');
                                } else if (response.permintaan.stat_permintaan == 2) {
                                    $('#status_permintaan').val('Permintaan ditolak');
                                } else if (response.permintaan.stat_permintaan == 4) {
                                    $('#status_permintaan').val('Menunggu konfirmasi unit');
                                } else {
                                    $('#status_permintaan').val('Permintaan belum diproses');
                                }
                                $('#id_permintaanview').val(response.permintaan.id_permintaan);
                                $('#tgl_permintaanview').val(response.permintaan.tgl_permintaan);

                                $('#tableDetailPermintaanview tbody').empty();

                                $.each(response.detail_permintaan, function(index, item) {
                                    var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>
                                  <strong>${item.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${item.id}">
                                </td>
                                <td>${item.nama_barang}</td>
                                <td>${item.jumlah_permintaan}</td>
                                <td>${item.jumlah_disetujui}</td>
                              </tr>
                            `;
                                    $('#tableDetailPermintaanview tbody').append(row);
                                });
                            }
                        });
                    }

                    function viewPengeluaran(id_pengeluaran) {

                        $('#tableDetailPengeluaranview tbody').empty();
                        $.ajax({
                            url: '<?= base_url("pengeluaran/getEditPengeluaran") ?>',
                            type: 'POST',
                            data: {
                                id_pengeluaran: id_pengeluaran
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#modalViewPengeluaran').modal('show');

                                $('#id_pengeluaranview').val(response.pengeluaran.id_pengeluaran);
                                $('#tgl_pengeluaranview').val(response.pengeluaran.tgl_pengeluaran);
                                $('#nama_unitview').val(response.pengeluaran.nama_unit);


                                $('#tableDetailPengeluaranview tbody').empty();

                                $.each(response.detail_pengeluaran, function(index, item) {
                                    var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>
                                  <strong>${item.kode_barang}</strong>
                                </td>
                                <td>${item.nama_barang}</td>
                                <td>${item.jumlah_pengeluaran}</td>
                              </tr>
                            `;
                                    $('#tableDetailPengeluaranview tbody').append(row);
                                });
                            }
                        });
                    }
                    $(function() {
                        const BASE = '<?= base_url(); ?>';

                        const langID = {
                            sProcessing: "Memproses...",
                            sLengthMenu: "Tampilkan _MENU_ data",
                            sZeroRecords: "Tidak ada data",
                            sInfo: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                            sInfoEmpty: "Menampilkan 0–0 dari 0 data",
                            sInfoFiltered: "(disaring dari _MAX_ data)",
                            sSearch: "Cari:",
                            oPaginate: {
                                sFirst: "Pertama",
                                sPrevious: "Sebelum",
                                sNext: "Berikut",
                                sLast: "Terakhir"
                            }
                        };

                        function updateBadges(counts) {
                            if (!counts) return;
                            if (counts.belum != null) $('#badgeBelumProses').text(counts.belum);
                            if (counts.sudah != null) $('#badgeSudahProses').text(counts.sudah);
                            if (counts.tolak != null) $('#badgeTolak').text(counts.tolak);
                        }

                        function colIndex() {
                            return {
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function(data, type, row, meta) {
                                    return meta.row + meta.settings._iDisplayStart + 1;
                                }
                            };
                        }

                        function columnsFor(tabKey) {
                            let role_spi = '<?= $this->session->userdata('id_akses'); ?>';
                            if (tabKey === 'belum') {
                                return [
                                    colIndex(),
                                    {
                                        data: 'id_permintaan',
                                        render: (d, t, r) =>
                                            `<a class="bx-flashing-hover" href="${BASE}pengeluaran/proses/${r.id_permintaan}/${r.id_unit}"><strong>${d}</strong></a>`
                                    },
                                    {
                                        data: 'tgl_permintaan'
                                    },
                                    {
                                        data: 'unit_asal'
                                    },
                                    {
                                        data: null,
                                        orderable: false,
                                        searchable: false,
                                        render: (d, t, r) => `
                                        <a class="bx-flashing-hover" href="${BASE}pengeluaran/proses/${r.id_permintaan}/${r.id_unit}">
                                            ${
                                                role_spi == 9
                                                ? `<i class="fa fa-eye text-primary"></i>`
                                                : `<span class="badge bg-primary">Proses</span>`
                                            }
                                        </a>
                                    `
                                    }
                                ];
                            }
                            if (tabKey === 'riwayat') {
                                return [
                                    colIndex(),
                                    {
                                        data: 'id_permintaan',
                                        render: (d, t, r) =>
                                            `<a class="bx-flashing-hover"
                                                href="javascript:void(0)"
                                                onclick="viewPermintaan('${r.id_permintaan}', '${r.stat_permintaan}')">
                                                <strong>${d}</strong>
                                            </a>`
                                    },
                                    {
                                        data: 'tgl_permintaan'
                                    },
                                    {
                                        data: 'nama_unit'
                                    },
                                    {
                                        data: null,
                                        orderable: false,
                                        searchable: false,
                                        render: (d, t, r) => {
                                            const s = Number(r.stat_permintaan);
                                            if (s === 1) {
                                                return `<span class="btn rounded-pill btn-icon btn-success bx-flashing-hover"
                                                        onclick="showWarningToast('Sudah diproses')">
                                                            <i class="fa-solid fa-check"></i>
                                                        </span>`;
                                            } else if (s === 4) {
                                                return `<span class="btn rounded-pill btn-icon btn-warning bx-flashing-hover"
                                                        onclick="showWarningToast('Menunggu konfirmasi unit')">
                                                            <i class="fa-solid fa-hourglass-start"></i>
                                                        </span>`;
                                            } else if (s === 2) {
                                                return `<span class="btn rounded-pill btn-icon btn-danger"
                                                        onclick="showWarningToast('Permintaan ditolak')">
                                                            <i class="fa-regular fa-circle-xmark"></i>
                                                        </span>`;
                                            }
                                            return '';
                                        }
                                    }
                                ];
                            }
                            if (tabKey === 'sudah') {
                                return [
                                    colIndex(),
                                    {
                                        // data: 'id_pengeluaran',
                                        // render: (d, t, r) =>
                                        //     `<a class="bx-flashing-hover" href="${BASE}pengeluaran/detail/${r.id_pengeluaran}">
                                        //         <strong>${d}</strong>
                                        //     </a>`
                                        data: 'id_pengeluaran',
                                        render: (d, t, r) =>
                                            `<a class="bx-flashing-hover"
                                                href="javascript:void(0)"
                                                onclick="viewPengeluaran('${r.id_pengeluaran}')">
                                                <strong>${d}</strong>
                                            </a>`
                                    },
                                    {
                                        data: 'tgl_pengeluaran'
                                    },
                                    {
                                        data: 'nama_unit'
                                    },
                                    {
                                        data: null,
                                        orderable: false,
                                        searchable: false,
                                        render: (d, t, r) =>
                                            `<a class="bx-flashing-hover" target="_blank"
                                                href="${BASE}cetak_admin/cetak_bukti_pengeluaran_admin/${r.id_unit}/${r.id_pengeluaran}/${r.tgl_pengeluaran}">
                                                <i class="bx bxs-printer"></i>
                                             </a>`
                                    }
                                ];
                            }
                            return [
                                colIndex(),
                                {
                                    data: 'id_permintaan',
                                    render: (d, t, r) =>
                                        `<a class="bx-flashing-hover" href="${BASE}pengeluaran/detail_tolak/${r.id_permintaan}">
                                            <strong>${d}</strong>
                                        </a>`
                                },
                                {
                                    data: 'tgl_permintaan'
                                },
                                {
                                    data: 'unit_asal'
                                }
                            ];
                        }

                        function makeTable(selector, tabKey) {
                            return $(selector).DataTable({
                                processing: true,
                                serverSide: false,
                                deferRender: true,
                                responsive: true,
                                searchDelay: 400,
                                autoWidth: false,
                                pageLength: 25,
                                lengthChange: true,
                                lengthMenu: [10, 25, 50, 100],
                                language: langID,
                                ajax: {
                                    url: `${BASE}pengeluaran/load_data`,
                                    type: 'POST',
                                    data: function(d) {
                                        d.tab_id = tabKey;
                                    },
                                    dataSrc: function(json) {
                                        updateBadges(json.counts);
                                        return json.data || [];
                                    },
                                    error: function(xhr, status, err) {
                                        console.error('DT AJAX Error:', status, err);
                                    }
                                },
                                columns: columnsFor(tabKey),
                                // order: [
                                //     [, 'desc']
                                // ],

                                columnDefs: [{
                                    targets: '_all',
                                    defaultContent: '-'
                                }]
                            });
                        }

                        const tables = {
                            belum: null,
                            riwayat: null,
                            sudah: null,
                            tolak: null
                        };

                        function ensureInitByPane(paneId) {
                            const map = {
                                '#navs-pills-top-home': {
                                    key: 'belum',
                                    sel: '#tblBelum'
                                },
                                '#navs-pills-top-waiting': {
                                    key: 'riwayat',
                                    sel: '#tblRiwayat'
                                },
                                '#navs-pills-top-profile': {
                                    key: 'sudah',
                                    sel: '#tblSudah'
                                },
                                '#navs-pills-top-tolak': {
                                    key: 'tolak',
                                    sel: '#tblTolak'
                                }
                            };
                            const m = map[paneId];
                            if (!m) return;
                            if (!tables[m.key]) tables[m.key] = makeTable(m.sel, m.key);
                            else tables[m.key].ajax.reload(null, false);
                        }

                        ensureInitByPane('#navs-pills-top-home');

                        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                            const target = $(e.target).data('bsTarget');
                            ensureInitByPane(target);
                            $.fn.dataTable.tables({
                                    visible: true,
                                    api: true
                                })
                                .columns.adjust().responsive.recalc();
                        });

                        $(document).on('xhr.dt', function(e, settings, json, xhr) {
                            if (!json) console.warn('Gagal koneksi ke server', settings.sTableId);
                        });
                    });
                </script>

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
                </script>

                <?php $this->load->view("template/footer.php") ?>
</body>