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
                                    href="<?php echo base_url('pengeluaran')?>">Data Pengeluaran</a> ></span> Detail Pengeluaran</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Detail Penolakan Permintaan</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_pengadaan" action="<?php echo base_url('pengadaan/store'); ?>" method="post" onsubmit="kirimFormulir()">
                                        <div class="row mb-3">                                                                                    
                                                <label class="col-sm-2 col-form-label" for="id_permintaan">ID Permintaan</label>
                                                <div class="col-sm-10">                                                    
                                                <input type="text" class="form-control" id="id_permintaan" name="id_permintaan" readonly value="<?php echo $permintaan['id_permintaan'];?>"/>
                                                </div>
                                            </div>
                                            <div class="row mb-3">                                                                                    
                                                <label class="col-sm-2 col-form-label" for="tgl_pengeluaran">Tanggal Permintaan</label>
                                                <div class="col-sm-10">                                                    
                                                    <input disabled type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" value="<?php echo $permintaan['tgl_permintaan'];?>"/>
                                                </div>
                                            </div>
                                            <?php if ($permintaan['alsn_tolak']) : ?>
                                            <div class="row mb-3">                                                                                    
                                                <label class="col-sm-2 col-form-label" for="alsn_tolak">Alasan Penolakan</label>
                                                <div class="col-sm-10">                                                    
                                                    <textarea disabled class="form-control" id="alsn_tolak" name="alsn_tolak"><?php echo $permintaan['alsn_tolak'];?></textarea>
                                                </div>
                                            </div>
                                            <?php endif;?>                                                                                
                                            <!-- Keranjang Permintaan -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Keranjang Permintaan</label>
                                                <div class="col-sm-10">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>                                                                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah</th>                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                        <?php 
                                                            $no = 1;
                                                            foreach ($detail_permintaan as $item) {?>
                                                                <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><strong><?php echo $item['kode_barang']; ?></strong></td>
                                                                    <td><?php echo $item['nama_barang']; ?></td>
                                                                    <td><?php echo $item['jumlah_permintaan']; ?></td>                                                                                                                                                                                                                              
                                                                </tr>
                                                            <?php } ?>                                                        
                                                        </tbody>
                                                    </table>                                                                                                        
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                <a href="<?php echo base_url('pengeluaran'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
</body>              
<?php $this->load->view("template/footer.php") ?>
