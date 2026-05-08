    <?php $this->load->view("template/head.php") ?>
    <style>
        #modalStokOpname .modal-dialog {
            max-width: 100%;
            margin: 0;
        }

        #modalStokOpname .modal-content {
            height: 115vh;
        }

        #tabelStokOpname_wrapper {
            overflow-x: auto;
        }

        #tabelStokOpname {
            white-space: nowrap;
            /* <-- Tidak wrap */
            width: 100% !important;
        }

        #tabelStokUnit thead th {
            font-size: 11px;
            /* Ukuran kecil */
            line-height: 1.2;
            /* Jarak antar baris lebih rapat */
            word-wrap: break-word;
            /* Biarkan teks patah baris */
            white-space: normal;
            /* Penting: izinkan wrapping */
        }

        #tabelStokUnit {
            width: 100% !important;
        }
    </style>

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

                            <!-- Basic Layout & Basic with Icons -->
                            <div class="row">
                                <!-- Basic Layout -->
                                <div class="col-xxl">
                                    <div class="card mb-4">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">Laporan Stok</h5>
                                            <small class="text-muted float-end">
                                                <div class="col-sm-10 offset-sm-2 text-danger" id="error_message"></div>
                                            </small>
                                        </div>
                                        <div class="card-body">
                                            <div class="col-sm-100">
                                                <button id="btnLihatData" class="btn btn-success mb-3">Lihat Data</button>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-100">
                                                    <table id="tabelStokUnit" class="table table-bordered table-striped" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Satuan</th>
                                                                <?php foreach ($unit_names as $unit) : ?>
                                                                    <th><?= strtoupper($unit['nama_unit']) ?></th>
                                                                <?php endforeach; ?>
                                                                <th>Total Rumah Sakit</th>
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
                    <?php if ($this->session->flashdata('error')) : ?>
                        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                            <div class="toast-header">
                                <i class="bx bxs-error-alt"> </i>
                                <div class="me-auto fw-semibold"> Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>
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

                    <div id="validasiToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                        <div class="toast-header">
                            <i class="bx bxs-check-square"></i>
                            <div class="me-auto fw-semibold">Alert</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"></div>
                    </div>


                    <div id="loadingSpinner" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255,255,255,0.7); text-align: center; padding-top: 20%;">
                        <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p id="spinnerText" class="mt-3">Mohon Tunggu...</p>
                    </div>
                    <script>
                        let tableLoaded = false;

                        $('#btnLihatData').on('click', function() {
                            if (!tableLoaded) {
                                $('#tabelStokUnit').DataTable({
                                    paging: true,
                                    pageLength: 25,
                                    lengthMenu: [10, 25, 50, 100],
                                    ajax: {
                                        url: '<?= base_url('laporan/getDataStokUnit') ?>',
                                        dataSrc: 'data'
                                    },
                                    columns: [{
                                            data: 'kode_barang'
                                        },
                                        {
                                            data: 'nama_barang'
                                        },
                                        {
                                            data: 'satuan'
                                        },
                                        <?php foreach ($unit_names as $unit) : ?> {
                                                data: '<?= str_replace([" ", "/", "-", ".", ",", "\n", "\r"], "_", strtoupper(trim($unit['id']))) ?>'
                                            },
                                        <?php endforeach; ?> {
                                            data: 'TOTAL_RUMAH_SAKIT'
                                        }
                                    ]
                                });

                                tableLoaded = true;
                            } else {
                                $('#tabelStokUnit').DataTable().ajax.reload();
                            }
                        });
                    </script>
    </body>

    <?php $this->load->view("unit/template/footer.php") ?>