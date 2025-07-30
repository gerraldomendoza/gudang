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
                            <h5 class="card-header">Panel Pengeluaran Barang Unit</h5>
                            <div class="card-body">
                                <div class="demo-inline-spacing">
                                    <a id="tambah-permintaan" href="<?php echo base_url('unit/pengeluaran'); ?>" class="btn btn-primary">List Pengeluaran Barang</a>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Kartu Stock</h5>
                            <div class="card-body">
                                <form id="searchForm" class="form-inline">
                                    <div class="row mb-3">
                                        <div class="col-sm-3">
                                            <input type="date" id="startDate" class="form-control" placeholder="Dari Tanggal">
                                        </div>
                                        <div class="col-sm-3">
                                            <input type="date" id="endDate" class="form-control" placeholder="Sampai Tanggal">
                                        </div>
                                        <div class="col-sm-3">
                                            <select class="form-control select2" name="kode_barang" id="kode_barang">
                                                <option value="" selected>Pilih Barang</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <button type="button" id="btn_search" class="btn btn-primary">Cari</button>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover" style="width:100%" id="kontrakTable" name="kontrakTable">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Tanggal</th>
                                                <th>Stok Awal</th>
                                                <th>Masuk</th>
                                                <th>Keluar</th>
                                                <th>Stok Akhir</th>
                                                <th>Jenis Transaksi</th>
                                                <th>Keterangan</th>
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

                <script>
                    $(document).ready(function() {

                        $('#kode_barang').select2({
                            placeholder: 'Pilih Barang',
                            allowClear: true,
                            ajax: {
                                url: '<?= base_url("penerimaan/getBarangSelect2") ?>',
                                type: 'POST',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        search: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data
                                    };
                                },
                                cache: true
                            }
                        });

                        const table = $('#kontrakTable').DataTable({
                            'processing': true,
                            'serverSide': true,
                            'searching': true,
                            'responsive': true,
                            'fixedColumns': true,
                            'serverMethod': 'post',
                            'dom': 'Blfrtip',
                            'buttons': [{
                                    extend: 'excel',
                                    text: '<span class="fa fa-file-excel-o"></span>',
                                    exportOptions: {
                                        modifier: {
                                            search: 'applied',
                                            order: 'applied'
                                        }
                                    }
                                },
                                {
                                    extend: 'pdf',
                                    text: '<span class="fa fa-file-pdf-o"></span>',
                                    exportOptions: {
                                        modifier: {
                                            search: 'applied',
                                            order: 'applied'
                                        }
                                    }
                                }
                            ],
                            'ajax': {
                                'url': 'getDatatablePengeluaranUnit',
                                'type': 'POST',
                                'data': function(data) {
                                    data.startDate = $('#startDate').val();
                                    data.endDate = $('#endDate').val();
                                    data.kode_barang = $('#kode_barang').val();
                                }


                            },
                            'columns': [{
                                    data: 'nomor'
                                },
                                {
                                    data: 'kode_barang'
                                },
                                {
                                    data: 'nama_barang'
                                },
                                {
                                    data: 'tgl_trans'
                                },
                                {
                                    data: 'stok_awal'
                                },
                                {
                                    data: 'jml_masuk'
                                },
                                {
                                    data: 'jml_pengeluaran'
                                },
                                {
                                    data: 'sisa'
                                },
                                {
                                    data: 'jenis_transaksi'
                                },
                                {
                                    data: 'keterangan'
                                }
                            ],
                            'initComplete': function() {
                                table.clear().draw();
                            }
                        });

                        $('#btn_search').click(function() {
                            const startDate = $('#startDate').val();
                            const endDate = $('#endDate').val();

                            if (!startDate || !endDate) {
                                showToast("Silakan isi kedua tanggal terlebih dahulu.");
                                return;
                            }

                            const start = new Date(startDate);
                            const end = new Date(endDate);
                            const diffTime = Math.abs(end - start);
                            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                            if (diffDays > 7) {
                                showToast("Maksimal rentang pencarian adalah 7 hari.");
                                return;
                            }

                            table.ajax.reload();
                        });

                        function showToast(message) {
                            document.querySelector('#validasi .toast-body').textContent = message;
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                        }
                    });
                </script>
                <?php $this->load->view("template/footer.php") ?>