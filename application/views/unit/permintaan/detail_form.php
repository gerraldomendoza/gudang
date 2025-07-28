<?php $this->load->view("unit/template/head.php") ?>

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
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a
                                    href="<?php echo base_url('pengadaan')?>">Data Permintaan</a> ></span> Data Permintaan Unit</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Detail Permintaan</h5>
                                        <small class="text-muted float-end">
                                            <?php if ($this->session->flashdata('error')) : ?>
                                                <div class="alert alert-danger"
                                                    role="alert"><?= $this->session->flashdata('error'); ?></div>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_pengadaan" action="<?php echo base_url('permintaan/update'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <input type="hidden" name="id_permintaan" value="<?php echo $permintaan['id_permintaan']; ?>"/>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl_permintaan">ID Permintaan</label>
                                                <div class="col-sm-4">                                                    
                                                    <input disabled type="text" class="form-control" id="id_permintaan" name="id_permintaan" value="<?php echo $permintaan['id_permintaan'];?>"/>
                                                </div>                                                
                                                <label class="col-sm-2 col-form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                                                <div class="col-sm-4">                                                    
                                                    <input disabled type="date" class="form-control" id="tgl_permintaan" name="tgl_permintaan" value="<?php echo $permintaan['tgl_permintaan'];?>"/>
                                                </div>

                                            </div>  
                                            <?php if ($permintaan['alsn_tolak']) : ?> 
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="alsn_tolak">Alasan Penolakan</label>
                                                <div class="col-sm-10">                                                    
                                                    <textarea disabled type="date" class="form-control" id="alsn_tolak" name="alsn_tolak" ><?php echo $permintaan['alsn_tolak'];?></textarea>
                                                </div>
                                            </div>     
                                            <?php endif; ?>                                                                              
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Keranjang Pengadaan</label>
                                                <div class="col-sm-10">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>                                                                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah Permintaan</th>  
                                                                <th>Jumlah Disetujui</th>  
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengadaan">
                                                            <?php 
                                                            $no = 1;
                                                            foreach ($detail_permintaan as $item) { ?>
                                                                <tr data-kode-barang="<?php echo $item->kode_barang; ?>">
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><strong><?php echo $item->kode_barang; ?></strong></td>
                                                                    <td><?php echo $item->nama_barang; ?></td>
                                                                    <td><?php echo $item->jumlah_permintaan; ?>
                                                                    <td><?php echo $item->jumlah_disetujui; ?>
                                                                        <!-- <input type="number" class="form-control jumlah-permintaan" 
                                                                            name="detail_permintaan[<?php echo $item->kode_barang; ?>][jumlah_permintaan]" 
                                                                            value="<?php echo $item->jumlah_permintaan; ?>" 
                                                                            data-original-value="<?php echo $item->jumlah_permintaan; ?>" /> -->
                                                                    </td>                                                                    
                                                                </tr>
                                                            <?php } ?>                                                        
                                                        </tbody>
                                                    </table>                                                                                                        
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <a href="<?php echo base_url('permintaan/index_unit'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>                                                    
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

function kirimFormulir() {
    const inputs = document.querySelectorAll('.jumlah-permintaan');
    inputs.forEach(function (input) {
        const originalValue = input.getAttribute('data-original-value');
        if (input.value == originalValue) {
            input.name = '';
        }
    });
}
</script>
</body>              
<?php $this->load->view("unit/template/footer.php") ?>
