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
                                                <label class="col-sm-2 col-form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                                                <div class="col-sm-10">                                                    
                                                    <input disabled type="date" class="form-control" id="tgl_permintaan" name="tgl_permintaan" value="<?php echo $permintaan['tgl_permintaan'];?>"/>
                                                </div>
                                            </div>                                                                                    
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_permintaan">Keranjang Pengadaan</label>
                                                <div class="col-sm-10">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>                                                                
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jumlah</th>  
                                                                <th>Aksi</th>                                                                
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
                                                                    <td>
                                                                        <input type="number" class="form-control jumlah-permintaan" 
                                                                            name="detail_permintaan[<?php echo $item->kode_barang; ?>][jumlah_permintaan]" 
                                                                            value="<?php echo $item->jumlah_permintaan; ?>" 
                                                                            data-original-value="<?php echo $item->jumlah_permintaan; ?>" />
                                                                        <input type="hidden" class="form-control stok-global" name="detail_permintaan[<?php echo $item->kode_barang; ?>][stok_global]" value="<?php echo $item->stok_global; ?>" />
                                                                    </td>
                                                                    <td>
                                                                        <button type="button" class="btn btn-danger" onclick="hapusBarang('<?php echo $item->kode_barang; ?>')">Hapus</button>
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
                                                    <button type="submit" class="btn rounded-pill btn-primary">Update</button>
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
function hapusBarang(kodeBarang) {
    const row = document.querySelector(`tr[data-kode-barang="${kodeBarang}"]`);
    if (row) {
        
        let hiddenInput = document.getElementById(`hapus_${kodeBarang}`);
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'barang_dihapus[' + kodeBarang + ']';
            hiddenInput.id = `hapus_${kodeBarang}`;
            row.appendChild(hiddenInput);
        }
        hiddenInput.value = "1";  
        row.style.display = "none"; 
        updateTableNumbering();
    }
}

function updateTableNumbering() {
    const rows = document.querySelectorAll('#keranjang_pengadaan tr');
    let nomor = 1;
    rows.forEach(function (row) {
        if (row.style.display !== "none") {
            row.querySelector('td:first-child').textContent = nomor++;
        }
    });
}
function kirimFormulir() {
    const inputs = document.querySelectorAll('.jumlah-permintaan');
    let valid = true;

    inputs.forEach(function (input) {
        const stok = parseInt(input.closest('tr').querySelector('.stok-global').value);
        const jumlah = parseInt(input.value);
        const kode = input.closest('tr').getAttribute('data-kode-barang');

        if (jumlah > stok) {
            document.querySelector('#errorToast .toast-body').textContent = "Jumlah permintaan melebihi stok global untuk barang dengan kode" + kode;
            var toast = new bootstrap.Toast(document.getElementById('errorToast'));
            toast.show();
            valid = false;
            return;
        }
    });

    return valid;
}


    const deletedItems = document.querySelectorAll('input[name^="barang_dihapus"]');
    deletedItems.forEach(function (input) {
        console.log(`Input hidden untuk barang dihapus: ${input.name} dengan nilai ${input.value}`);
    });
</script>
</body>              
<?php $this->load->view("unit/template/footer.php") ?>
