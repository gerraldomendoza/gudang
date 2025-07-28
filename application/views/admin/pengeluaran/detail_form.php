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
                                        <h5 class="mb-0">Detail Pengeluaran</h5>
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
                                                <label class="col-sm-2 col-form-label" for="id_pengeluaran">ID Pengeluaran</label>
                                                <div class="col-sm-10">                                                    
                                                <input type="text" class="form-control" id="id_pengeluaran" name="id_pengeluaran" readonly value="<?php echo $pengeluaran['id_pengeluaran'];?>"/>
                                                </div>
                                            </div>
                                            <div class="row mb-3">                                                                                    
                                                <label class="col-sm-2 col-form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                                <div class="col-sm-10">                                                    
                                                    <input disabled type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" value="<?php echo $pengeluaran['tgl_pengeluaran'];?>"/>
                                                </div>
                                            </div>                                                                                    
                                            <!-- Keranjang Permintaan -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Keranjang Pengeluaran</label>
                                                <div class="col-sm-10">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>                                            <th>Tanggal Masuk</th>                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah</th>                                                                
                                                                <th>Harga Satuan</th>                                                                
                                                                <th>Subtotal Harga</th>                                                                
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                        <?php 
                                                            $no = 1;
                                                            foreach ($detail_pengeluaran as $item) {?>
                                                                <tr>
                                                                    <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
                                                                    <td for="smallInput" class="form-label"><?php echo $item->tgl_pengadaan; ?></td>
                                                                    <td for="smallInput" class="form-label"><strong><?php echo $item->kode_barang; ?></strong></td>
                                                                    <td for="smallInput" class="form-label"><?php echo $item->nama_barang; ?></td>
                                                                    <td for="smallInput" class="form-label"><?php echo $item->jumlah_pengeluaran; ?></td>    
                                                                    <td for="smallInput" class="form-label"><?php echo number_format($item->harga,  2, ',', '.'); ?></td>    
                                                                    <td for="smallInput" class="form-label"><?php echo number_format($item->jumlah_pengeluaran * $item->harga, 2, ',', '.'); ?></td>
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
<script>
</script>
</body>              
<?php $this->load->view("template/footer.php") ?>
