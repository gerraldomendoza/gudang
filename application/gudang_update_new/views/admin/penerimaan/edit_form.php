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
                                    href="<?php echo base_url('kontrak')?>">List Kontrak</a> ></span> Input Kontrak</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Tambah Kontrak</h5>                                        
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_kontrak" action="<?php echo base_url('kontrak/update'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <div class="row mb-3">                                        
                                            <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="<?php echo $kontrak['no_faktur'];?>"/>

                                                <label class="col-sm-2 col-form-label" for="tgl_kontrak_awal">Tanggal Awal Kontrak</label>
                                                <div class="col-sm-10">       
                                                    <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" value="<?php echo $kontrak['tgl_kontrak_awal'];?>"/>
                                                </div>
                                                <label class="col-sm-2 col-form-label" for="tgl_kontrak_akhir">Tanggal Akhir Kontrak</label>
                                                <div class="col-sm-10">       
                                                    <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" value="<?php echo $kontrak['tgl_kontrak_akhir'];?>"/>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_kontrak">No Kontrak/Kode Anggaran</label>
                                                <div class="col-sm-5">      
                                                    <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" value="<?php echo $kontrak['no_kontrak'];?>"/>
                                                </div>
                                                <div class="col-sm-5">      
                                                    <input type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Kode Anggaran" value="<?php echo $kontrak['kode_anggaran'];?>"/>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label" for="tgl_faktur">Tanggal Faktur</label>
                                                    <div class="col-sm-10">       
                                                        <input type="date" class="form-control" id="tgl_faktur" name="tgl_faktur" value="<?php echo $kontrak['tgl_faktur'];?>"/>
                                                    </div>                                                   
                                            </div>                                       
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="id_supplier">Supplier</label>
                                                <div class="col-sm-10">
                                                    <select class="form-select" id="id_supplier" name="id_supplier" required>
                                                    <?php foreach ($suppliers as $supplier): ?>
                                                        <option value="<?php echo $supplier['id_supplier']; ?>"<?php echo ($supplier['id_supplier'] == $kontrak['id_supplier']) ? 'selected' : ''; ?>><?php echo $supplier['nama_supplier']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label" for="tgl_terima">Tanggal Barang Diterima</label>
                                                    <div class="col-sm-10">       
                                                        <input type="date" class="form-control" id="tgl_terima" name="tgl_terima"/>
                                                    </div>                                                   
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-1 col-form-label" for="keranjang_kontrak">Detail Barang</label>
                                                <div class="col-sm-10">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th for="smallInput" class="form-label">No</th>
                                                                <th for="smallInput" class="form-label">Kode Barang</th>
                                                                <th for="smallInput" class="form-label">Nama Barang</th>
                                                                <th for="smallInput" class="form-label">Jumlah/Sisa Barang Dikontrak</th>
                                                                <th for="smallInput" class="form-label">Jumlah Barang Diterima</th>
                                                                <th for="smallInput" class="form-label">Harga Satuan</th>
                                                                <th for="smallInput" class="form-label">Subtotal</th>
                                                                <th for="smallInput" class="form-label">Jumlah Barang Diterima</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_kontrak">
                                                        <?php 
                                                            $no = 1;
                                                            foreach ($detail_kontrak as $item) {?>
                                                            <tr>
                                                                    <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
                                                                    <td for="smallInput" class="form-label"><input hidden type="text" class="form-control" id="no_faktur_<?php echo $item['kode_barang']; ?>" name="no_faktur_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['kode_barang']; ?>"/><strong><?php echo $item['kode_barang']; ?></strong></td>
                                                                    <td for="smallInput" class="form-label"><?php echo $item['nama_barang']; ?></td>
                                                                    <?php 
                                                                            $jml_brg_terima = $item['jml_brg_terima'];
                                                                            if ($jml_brg_terima > 0) {
                                                                                $jml_brg_terima = $item['jml_brg_terima'];
                                                                                $jml_brg_kontrak = $item['jml_brg_kontrak'];
                                                                                $brg_terima = $jml_brg_kontrak - $jml_brg_terima;?>
                                                                                <td for="smallInput" class="form-label"><?php echo $brg_terima; ?></td>
                                                                    <?php } else {?>
                                                                                <td for="smallInput" class="form-label"><?php echo $item['total_brg_kontrak']; ?></td>
                                                                    <?php } ?>
                                                                    <td for="smallInput" class="form-label"><?php echo $item['jml_brg_terima']; ?></td>
                                                                    <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>"/></td>
                                                                    <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>"/></td>
                                                                    <td for="smallInput" class="form-label"><input type="number" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" placeholder="Jumlah Barang diterima" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')"/> </td>
                                                                    </tr>
                                                            <?php } ?>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Simpan Kontrak</button>
                                                    <a href="<?php echo base_url('kontrak'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                            </div>
                                            <div class="progress mt-3" id="progressBarContainer" style="display: none;">
                                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;" id="progressBar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </form>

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
<script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>

<script>
    $(document).ready(function() {
        $('.js-example-responsive').select2({
            focusOnOpen: true
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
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

    var dataKontrakDiterima = [];
    var inputElements = document.querySelectorAll('[id^="jml_brg_terima_"]');
    inputElements.forEach(function(input) {
        var kodeBarang = input.id.replace('jml_brg_terima_', '');
        updateKeranjang(kodeBarang);
    });

    function updateKeranjang(kodeBarang) {
        var no_faktur = document.getElementById('no_faktur').value;
        var tgl_terima = document.getElementById('tgl_terima').value;
        var jml_brg_terima = document.getElementById('jml_brg_terima_' + kodeBarang).value;

        if (jml_brg_terima === "") {
            document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengeluaran terlebih dahulu!, jika tidak ada, isi dengan 0";
            var toast = new bootstrap.Toast(document.getElementById('validasi'));
            toast.show();
            return;
        }

        var itemIndex = dataKontrakDiterima.findIndex(item => item.kode_barang === kodeBarang);
        if (itemIndex === -1) {
            dataKontrakDiterima.push({ 
                no_faktur: no_faktur,       
                tgl_terima: tgl_terima,
                kode_barang: kodeBarang,
                jml_brg_terima: jml_brg_terima
            });
        } else {
            dataKontrakDiterima[itemIndex].no_faktur = no_faktur;
            dataKontrakDiterima[itemIndex].jml_brg_terima = jml_brg_terima;
            dataKontrakDiterima[itemIndex].tgl_terima = tgl_terima;
        }

        console.log(dataKontrakDiterima);
    }

function kirimFormulir() {
    var inputKeranjang = document.createElement('input');
    inputKeranjang.setAttribute('type', 'hidden');
    inputKeranjang.setAttribute('name', 'dataKontrakDiterima');
    inputKeranjang.setAttribute('value', JSON.stringify(dataKontrakDiterima));
    document.getElementById('form_kontrak').appendChild(inputKeranjang);

    document.getElementById('form_kontrak').submit();
}
</script>
</body>              
                <?php $this->load->view("template/footer.php") ?>
