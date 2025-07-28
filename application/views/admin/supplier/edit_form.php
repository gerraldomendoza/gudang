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
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a
                                    href="<?php echo base_url('supplier') ?>">List Supplier</a> ></span> Edit Data Supplier
                        </h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Edit Data Supplier</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                            <div class="alert alert-danger"
                                                role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <form
                                            action="<?php echo base_url('supplier/update/' . $supplier['id_supplier']); ?>"
                                            method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="id_supplier">ID Supplier</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="id_supplier"
                                                        name="id_supplier" placeholder="ID Supplier"
                                                        value="<?php echo $supplier['id_supplier']; ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="nama_supplier">Nama Supplier</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="nama_supplier"
                                                        name="nama_supplier" placeholder="Nama Supplier"
                                                        value="<?php echo $supplier['nama_supplier']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="alamat">Alamat</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="alamat" name="alamat"
                                                        placeholder="Alamat"
                                                        value="<?php echo $supplier['alamat']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="telp">Telepon</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="telp" name="telp"
                                                        placeholder="Telepon"
                                                        value="<?php echo $supplier['telp']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                <button type="submit" class="btn rounded-pill btn-primary" value="Submit">Update</button>
                                                    <a href="<?php echo base_url('supplier'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("template/footer.php") ?>
