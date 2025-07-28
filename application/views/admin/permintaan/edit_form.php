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
                                    href="<?php echo base_url('supplier') ?>">List Supplier</a> ></span> Edit Data Supplier</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Edit Data Barang</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                            <div class="alert alert-danger"
                                                role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <form
                                            action="<?php echo base_url('barang/update/' . $barang['id']); ?>"
                                            method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="kode_barang">Kode Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="kode_barang"
                                                        name="kode_barang" placeholder="Kode Barang"
                                                        value="<?php echo $barang['kode_barang']; ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="nama_barang">Nama Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="nama_barang"
                                                        name="nama_barang" placeholder="Nama Barang"
                                                        value="<?php echo $barang['nama_barang']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="satuan">Satuan</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="satuan"
                                                        placeholder="Satuan" name="satuan"
                                                        value="<?php echo $barang['satuan']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="stok_global">Stok</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="stok_global"
                                                        placeholder="Stok" name="stok_global"
                                                        value="<?php echo $barang['stok_global']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="active">Active</label>
                                                <div class="col-sm-10">
                                                    <select class="form-select" id="active" name="active">
                                                        <option value="Y" <?php if ($barang['active'] == 'Y') echo 'selected'; ?>>Yes</option>
                                                        <option value="N" <?php if ($barang['active'] == 'N') echo 'selected'; ?>>No</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="jenis_barang">Jenis Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="jenis_barang"
                                                        placeholder="Jenis Barang" name="jenis_barang"
                                                        value="<?php echo $barang['jenis_barang']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label"
                                                    for="kategori_barang">Kategori Barang</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="kategori_barang"
                                                        placeholder="Kategori Barang" name="kategori_barang"
                                                        value="<?php echo $barang['kategori_barang']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary"
                                                        value="Submit">Save</button>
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
