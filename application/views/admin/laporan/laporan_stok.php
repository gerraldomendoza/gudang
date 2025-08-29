<?php $this->load->view("template/head.php") ?>
<style>
    #modalStokOpname .modal-dialog {
        max-width: 100%;
        margin: 0;
    }

    #modalStokOpname .modal-content {
        height: 115vh;
    }

    /* Bungkus DataTables agar tidak overflow */
    #tabelStokUnit_wrapper {
        overflow-x: auto;
    }

    #tabelStokUnit {
        width: 100% !important;
        table-layout: fixed;
    }

    #tabelStokUnit {
        width: 100% !important;
        table-layout: auto;
    }

    #tabelStokUnit thead th {
        white-space: normal;
        text-align: center;
        vertical-align: middle;
        padding: 6px 8px;
    }
</style>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php $this->load->view("template/sidebar.php") ?>
            <div class="layout-page">
                <?php $this->load->view("template/navbar.php") ?>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Laporan Stok</h5>
                                        <small class="text-muted float-end">
                                            <div class="col-sm-10 offset-sm-2 text-danger" id="error_message"></div>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <button id="btnLihatData" class="btn btn-success">Lihat Data</button>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="tabelStokUnit" class="table table-bordered">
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

                    <?php if ($this->session->flashdata('error')) : ?>
                        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" data-delay="2000">
                            <div class="toast-header">
                                <i class="bx bxs-error-alt"></i>
                                <div class="me-auto fw-semibold"> Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('success')) : ?>
                        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" data-delay="2000">
                            <div class="toast-header">
                                <i class="bx bxs-check-square"></i>
                                <div class="me-auto fw-semibold">Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                        </div>
                    <?php endif; ?>

                    <div id="loadingSpinner" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255,255,255,0.7); text-align: center; padding-top: 20%;">
                        <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p id="spinnerText" class="mt-3">Mohon Tunggu...</p>
                    </div>

                    <script>
                        let tableLoaded = false;

                        $('#btnLihatData').on('click', function() {
                            $('#loadingSpinner').show();

                            if (!tableLoaded) {
                                const dt = $('#tabelStokUnit').DataTable({
                                    paging: true,
                                    pageLength: 25,
                                    responsive: true,
                                    lengthMenu: [10, 25, 50, 100],
                                    dom: 'Blfrtip', // ⬅️ aktifkan Buttons
                                    buttons: [{
                                        extend: 'excelHtml5',
                                        text: '<i class="fa-solid fa-file-excel"></i> Excel',
                                        title: 'Laporan Stok per Unit',
                                        filename: 'Laporan_Stok_Unit_' + new Date().toISOString().slice(0, 10).replace(/-/g, ''),
                                        exportOptions: {
                                            columns: function(idx, data, node) {
                                                const $node = $(node);
                                                return !$node.hasClass('no-export') && !$node.hasClass('dtr-control');
                                            },
                                            modifier: {
                                                page: 'all',
                                                search: 'applied',
                                                order: 'applied'
                                            }
                                        }
                                    }],
                                    ajax: {
                                        url: '<?= base_url('laporan/getDataStokUnit') ?>',
                                        type: 'POST',
                                        dataSrc: 'data',
                                        complete: function() {
                                            $('#loadingSpinner').hide();
                                        }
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
                                                data: '<?= str_replace([" ", "/", "-", ".", ",", "\n", "\r"], "_", strtoupper(trim($unit['nama_unit']))) ?>'
                                            },
                                        <?php endforeach; ?> {
                                            data: 'TOTAL_RUMAH_SAKIT'
                                        }
                                    ],
                                    columnDefs: [{
                                            targets: 0,
                                            width: '12%'
                                        },
                                        {
                                            targets: 1,
                                            width: '25%'
                                        },
                                        {
                                            targets: 2,
                                            width: '5%'
                                        },
                                        <?php $i = 3;
                                        foreach ($unit_names as $unit) {
                                            echo "{ targets: {$i}, width: '6%' },\n";
                                            $i++;
                                        } ?> {
                                            targets: <?= $i ?>,
                                            width: '10%'
                                        }

                                        // contoh kalau punya kolom aksi yang tidak ingin diekspor:
                                        // { targets: [X], className: 'no-export' },
                                    ]
                                });

                                tableLoaded = true;
                            } else {
                                $('#tabelStokUnit').DataTable().ajax.reload(null, false);
                                $('#loadingSpinner').hide();
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</body>
<?php $this->load->view("unit/template/footer.php") ?>