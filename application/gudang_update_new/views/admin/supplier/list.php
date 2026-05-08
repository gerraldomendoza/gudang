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
                            <h5 class="card-header">Panel Supplier</h5>
                            <div class="card-body">
                                <?php if ($this->session->flashdata('success')) : ?>
                                    <div class="alert alert-success" role="alert"><?= $this->session->flashdata('success'); ?></div>
                                <?php endif; ?>
                                <?php if ($this->session->userdata('id_akses') != 9) : ?>
                                    <div class="demo-inline-spacing">
                                        <a href="<?php echo base_url('supplier/create') ?>" class="btn btn-primary">Tambah
                                            Supplier</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Data Supplier</h5>
                            <div class="card-body">
                                <form id="searchForm" class="form-inline">
                                    <div class="row mb-3">
                                        <div class="col-sm-8">
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                                                <input type="text" id="search" name="search" class="form-control" placeholder="Search" value="">
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            </form>
                            <div class="table-responsive text-nowrap" id="supplierTable">
                            </div>
                        </div>
                    </div>

                </div>

                <script>
                    $(document).ready(function() {
                        function loadTable(pageUrl = null) {
                            var search = $('#search').val();
                            var url = pageUrl ? pageUrl : '<?php echo base_url('supplier/index'); ?>';
                            $.ajax({
                                url: url,
                                data: {
                                    search: search
                                },
                                success: function(response) {
                                    $('#supplierTable').html(response);
                                },
                                error: function(xhr, status, error) {
                                    console.error(xhr.responseText);
                                }
                            });
                        }

                        $(document).on('click', '.pagination a.page-link', function(e) {
                            e.preventDefault();
                            var pageUrl = $(this).attr('href');
                            loadTable(pageUrl);
                        });

                        $('#search').on('input', function() {
                            loadTable();
                        });

                        $('#search').keypress(function(event) {
                            if (event.which == 13) {
                                loadTable();
                            }
                        });

                        loadTable();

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