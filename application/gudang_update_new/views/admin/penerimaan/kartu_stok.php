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
                            <div class="card">
                                <h5 class="card-header">Kartu Stock</h5>
                                <div class="card-body">
                                    <div class="demo-inline-spacing">
                                        <a href="<?php echo base_url('penerimaan') ?>" class="btn btn-primary">Penerimaan Barang</a>
                                    </div>
                                </div>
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
                                                    <th>No Batch</th>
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

                        $(function() {
                            const table = $('#kontrakTable').DataTable({
                                processing: true,
                                serverSide: true,
                                searching: true,
                                responsive: false,
                                fixedColumns: true, // kalau benar-benar pakai FixedColumns, jangan lupa muat plugin-nya & aktifkan scrollX
                                serverMethod: 'post',
                                dom: 'Blfrtip',

                                ajax: {
                                    url: 'getDatatablePenerimaan',
                                    type: 'POST',
                                    data: function(data) {
                                        data.startDate = $('#startDate').val();
                                        data.endDate = $('#endDate').val();
                                        data.kode_barang = $('#kode_barang').val();
                                    }
                                },

                                columns: [{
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
                                        data: 'no_batch'
                                    },
                                    {
                                        data: 'keterangan'
                                    }
                                ],
                                buttons: [{
                                    extend: 'excelHtml5',
                                    text: '<i class="fa-solid fa-file-excel"></i> Excel',
                                    title: 'Penerimaan',
                                    filename: 'Kartu_Stok_' + new Date().toISOString().slice(0, 10).replace(/-/g, ''),
                                    exportOptions: {
                                        columns: ':visible',
                                        modifier: { // ⬅️ penting
                                            search: 'applied',
                                            order: 'applied',
                                            page: 'all' // ⬅️ jangan hanya page current
                                        }
                                    },
                                    action: function(e, dt, button, config) {
                                        const defaultExport = $.fn.dataTable.ext.buttons.excelHtml5.action;
                                        const btnCtx = dt.button(button);
                                        const info = dt.page.info();
                                        const oldLen = dt.page.len();
                                        const oldStart = info.start;

                                        // Sebelum request: minta SEMUA baris dari server
                                        dt.one('preXhr.DT', function(_e, settings, data) {
                                            data.length = -1; // ⬅️ ambil semua
                                            data.start = 0;
                                            // ikutkan filter aktif (opsional, biar konsisten)
                                            data.startDate = $('#startDate').val();
                                            data.endDate = $('#endDate').val();
                                            data.kode_barang = $('#kode_barang').val();
                                            data.order = dt.order();
                                            data.search = dt.search();
                                        });

                                        // Setelah tabel SELESAI di-draw dengan semua baris, baru export
                                        dt.one('draw.DT', function() {
                                            // export semua baris yg sudah ada di client
                                            defaultExport.call(btnCtx, e, dt, button, config);

                                            // restore pagination seperti semula
                                            dt.one('preXhr.DT', function(_e, s, data) {
                                                data.length = oldLen;
                                                data.start = oldStart;
                                            });

                                            // panggil draw utk kembali ke state awal
                                            dt.one('draw.DT', function() {
                                                if (oldLen > 0) dt.page(Math.floor(oldStart / oldLen)).draw(false);
                                            });
                                            dt.page.len(oldLen).draw(false);
                                        });

                                        // trigger load semua baris + set page length ke -1
                                        dt.page.len(-1).draw();
                                    }
                                }, ]
                            });

                            // trigger reload saat filter berubah
                            $('#startDate, #endDate, #kode_barang').on('change keyup', function() {
                                table.draw();
                            });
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

                            // pastikan urutan benar
                            if (end < start) {
                                showToast("Tanggal akhir tidak boleh lebih kecil dari tanggal awal.");
                                return;
                            }

                            // hitung selisih HARI secara inklusif (contoh 01–01 s/d 01–01 = 1 hari)
                            const msPerDay = 1000 * 60 * 60 * 24;
                            const diffDaysInclusive = Math.floor((end - start) / msPerDay) + 1;

                            // maksimal 31 hari (≈ 1 bulan)
                            if (diffDaysInclusive > 31) {
                                showToast("Maksimal rentang pencarian adalah 1 bulan (≤ 31 hari).");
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