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
                                                <a class="bx-flashing-hover">
                                                    Belum Proses
                                                </a>
                                                <span id="badgeBelumProses" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger"><?php echo count($permintaan_unit_belum); ?></span>
                                            </button>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                                                <a class="bx-flashing-hover">
                                                    Sudah Proses
                                                </a>
                                            </button>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-tolak" aria-controls="navs-pills-top-tolak" aria-selected="false">
                                                <a class="bx-flashing-hover">
                                                    Tolak
                                                </a>
                                            </button>
                                            </a>
                                        </li>
                                    </ul>


                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan</th>
                                                            <th>Unit Asal</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Pengeluaran</th>
                                                            <th>Tanggal Pengeluaran</th>
                                                            <th>Unit Tujuan</th>
                                                            <th>Bukti Pengeluaran</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="navs-pills-top-tolak" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan</th>
                                                            <th>Unit Asal</th>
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

                <script>
                    $(document).ready(function() {
                        function initializeDataTable(tableElement) {
                            if (!$.fn.DataTable.isDataTable(tableElement)) {
                                $(tableElement).DataTable({
                                    "paging": true,
                                    "lengthChange": false,
                                    "searching": true,
                                    "ordering": true,
                                    "info": true,
                                    "autoWidth": false,
                                    "pageLength": 50
                                });
                            }
                        }

                        function loadData(tabId) {
                            $.ajax({
                                url: "<?php echo base_url('pengeluaran/load_data'); ?>",
                                type: 'POST',
                                data: {
                                    tab_id: tabId
                                },
                                dataType: 'json',
                                success: function(response) {
                                    var tableBody = $(tabId).find('tbody');
                                    var tableElement = $(tabId).find('table');
                                    tableBody.empty();
                                    if (response.data.length > 0) {
                                        $.each(response.data, function(index, item) {
                                            var row = '<tr>' +
                                                '<td>' + (index + 1) + '</td>';
                                            if (tabId === '#navs-pills-top-home') {
                                                row += '<td><a class="bx-flashing-hover" href="<?php echo base_url('pengeluaran/proses/'); ?>' + item.id_permintaan + '/' + item.id_unit + '"><strong>' + item.id_permintaan + '</strong></a></td>';
                                                row += '<td>' + item.tgl_permintaan + '</td>';
                                            } else if (tabId === '#navs-pills-top-tolak') {
                                                row += '<td><a class="bx-flashing-hover" href="<?php echo base_url('pengeluaran/detail_tolak/'); ?>' + item.id_permintaan + '"><strong>' + item.id_permintaan + '</strong></a></td>';
                                                row += '<td>' + item.tgl_permintaan + '</td>';
                                            } else if (tabId === '#navs-pills-top-profile') {
                                                row += '<td><a class="bx-flashing-hover" href="<?php echo base_url('pengeluaran/detail/'); ?>' + item.id_pengeluaran + '"><strong>' + item.id_pengeluaran + '</strong></a></td>';
                                                row += '<td>' + item.tgl_pengeluaran + '</td>';
                                            }
                                            row += '<td>' + item.unit_asal + '</td>';
                                            if (tabId === '#navs-pills-top-home') {
                                                row += '<td>' +
                                                    '<a class="bx-flashing-hover" href="<?php echo base_url('pengeluaran/proses/'); ?>' + item.id_permintaan + '/' + item.id_unit + '">' +
                                                    '<span class="badge bg-primary">Proses</span>' +
                                                    '</a>' +
                                                    '</td>';
                                            } else if (tabId === '#navs-pills-top-profile') {
                                                row += '<td><a class="bx-flashing-hover" target="_blank" href="<?php echo base_url('cetak_admin/cetak_bukti_pengeluaran_admin/'); ?>' + item.id_unit + '/' + item.id_pengeluaran + '/' + item.tgl_pengeluaran + '"><i class="bx bxs-printer"></i></a></td>';
                                            }
                                            row += '</tr>';
                                            tableBody.append(row);
                                        });

                                        initializeDataTable(tableElement);
                                    } else {
                                        tableBody.append('<tr><td colspan="5" class="text-center">Tidak ada data yang tersedia</td></tr>');
                                        if ($.fn.DataTable.isDataTable(tableElement)) {
                                            $(tableElement).DataTable().clear().destroy();
                                        }
                                    }

                                    if ($.fn.DataTable.isDataTable(tableElement)) {
                                        $(tableElement).DataTable().draw();
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('AJAX Error:', status, error);
                                }
                            });
                        }


                        $('.nav-link').on('shown.bs.tab', function(event) {
                            var target = $(event.target).attr("data-bs-target");
                            loadData(target);
                            resetBadge(target);
                        });


                        function resetBadge(tabId) {
                            var badgeId;
                            if (tabId === '#navs-pills-top-home') {
                                badgeId = '#badgeBelumProses';
                            } else if (tabId === '#navs-pills-top-profile') {
                                badgeId = '#badgeSudahProses';
                            } else if (tabId === '#navs-pills-top-tolak') {
                                badgeId = '#badgeTolak';
                            }
                            if (badgeId) {
                                $(badgeId).text('0');
                            }
                        }

                        var activeTab = $('.nav-link.active').attr("data-bs-target");
                        loadData(activeTab);
                    });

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