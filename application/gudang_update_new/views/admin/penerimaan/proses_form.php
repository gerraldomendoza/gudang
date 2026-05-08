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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('kontrak') ?>">List Kontrak</a> ></span> Proses Penerimaan Barang</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Proses Penerimaan Barang</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_penerimaan" action="<?php echo base_url('penerimaan/prosesPengadaan'); ?>" method="post" onsubmit="kirimFormulir()">
                                            <div class="row mb-3">
                                                <input type="text" class="form-control" id="id_pengadaan" name="id_pengadaan" hidden readonly value="<?php echo $id_pengadaan ?>" />
                                                <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="<?php echo $kontrak['no_faktur']; ?>" />
                                                <input type="text" class="form-control" id="id_supplier" name="id_supplier" hidden readonly value="<?php echo $kontrak['id_supplier']; ?>" />
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label" for="no_kontrak">No Kontrak/Kode Anggaran</label>
                                                    <div class="col-sm-5">
                                                        <input readonly type="text" class="form-control" id="no_kontrak" name="no_kontrak" value="<?php echo $kontrak['no_kontrak']; ?>" placeholder="No Kontrak" />
                                                    </div>/
                                                    <div class="col-sm-3">
                                                        <input readonly type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Kode Anggaran" value="<?php echo $kontrak['kode_anggaran']; ?>" />
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label" for="no_batch">No Batch</label>
                                                    <div class="col-sm-5">
                                                        <input readonly type="text" class="form-control" id="no_batch" name="no_batch" value="<?php echo $no_batch; ?>" placeholder="No Batch" />
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <label class="col-sm-2 col-form-label" for="tgl_pengadaan">Tanggal Terima</label>
                                                    <div class="col-sm-5">
                                                        <input type="date" class="form-control" id="tgl_pengadaan" name="tgl_pengadaan" />
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="table-responsive text-warp">
                                                        <table class="table table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th for="smallInput" class="form-label">No</th>
                                                                    <th for="smallInput" class="form-label">Kode Barang</th>
                                                                    <th for="smallInput" class="form-label">Nama Barang</th>
                                                                    <th for="smallInput" class="form-label">Jumlah Barang</th>
                                                                    <th for="smallInput" class="form-label">Harga Satuan</th>
                                                                    <th for="smallInput" class="form-label">Subtotal</th>
                                                                    <th for="smallInput" class="form-label">Jumlah Barang diterima</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="keranjang_penerimaan">
                                                                <?php
                                                                $no = 1;
                                                                foreach ($group_data as $item) { ?>
                                                                    <tr>
                                                                        <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
                                                                        <td for="smallInput" class="form-label"><input hidden type="text" class="form-control" id="no_faktur_<?php echo $item['kode_barang']; ?>" name="no_faktur_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['kode_barang']; ?>" /><strong><?php echo $item['kode_barang']; ?></strong></td>
                                                                        <td for="smallInput" class="form-label"><input hidden type="text" class="form-control" id="kode_barang_<?php echo $item['kode_barang']; ?>" name="kode_barang_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['kode_barang']; ?>" /><?php echo $item['nama_barang']; ?></td>
                                                                        <td for="smallInput" class="form-label">
                                                                            <?php if ($item['jml_pengadaan'] > 0) {
                                                                                $sisa_brg = $item['jml_brg_terima'] - $item['jml_pengadaan'];
                                                                                $cekBarang = 'sisa'; ?>
                                                                                <input hidden type="text" class="form-control" id="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" name="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_brg_kontrak']; ?>" />
                                                                                <input hidden type="text" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_pengadaan']; ?>" />
                                                                                <?php echo $sisa_brg; ?>
                                                                        </td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><input type="number" disabled class="form-control" id="jml_pengadaan_<?php echo $item['kode_barang']; ?>" name="jml_pengadaan_<?php echo $item['kode_barang']; ?>" value="<?php echo $sisa_brg; ?>" placeholder="Jumlah Barang diterima" /> </td>
                                                                    <?php } elseif ($item['jml_pengadaan'] == 0) { ?>

                                                                        <input hidden type="text" class="form-control" id="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" name="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_brg_kontrak']; ?>" />
                                                                        <input hidden type="text" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_pengadaan']; ?>" />
                                                                        <?php echo $item['jml_brg_terima']; ?></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><input type="number" disabled class="form-control" id="jml_pengadaan_<?php echo $item['kode_barang']; ?>" name="jml_pengadaan_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_brg_terima']; ?>" placeholder="Jumlah Barang diterima" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')" /> </td>

                                                                    <?php    } else { ?>
                                                                        <input hidden type="text" class="form-control" id="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" name="jml_brg_kontrak_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_brg_kontrak']; ?>" />
                                                                        <input hidden type="text" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_pengadaan']; ?>" />
                                                                        <?php echo $item['jml_brg_terima']; ?></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><input type="number" disabled class="form-control" id="jml_pengadaan_<?php echo $item['kode_barang']; ?>" name="jml_pengadaan_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jml_brg_terima']; ?>" placeholder="Jumlah Barang diterima" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')" /> </td>
                                                                    <?php } ?>
                                                                    </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="row justify-content-end">
                                                    <div class="col-sm-4">
                                                        <button type="submit" class="btn btn-primary" value="Submit">Proses Penerimaan</button>
                                                        <a href="<?php echo base_url('penerimaan'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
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
                <div id="validasi1" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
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
                    var dataBarangDiterima = [];


                    var inputElements = document.querySelectorAll('[id^="jml_pengadaan_"]');
                    inputElements.forEach(function(input) {
                        var kodeBarang = input.id.replace('jml_pengadaan_', '');
                        updateKeranjang(kodeBarang);
                    });


                    function updateKeranjang(kodeBarang) {
                        var no_faktur = document.getElementById('no_faktur_' + kodeBarang)?.value;
                        var id_pengadaan = document.getElementById('id_pengadaan')?.value;
                        var no_kontrak = document.getElementById('no_kontrak')?.value;
                        var no_batch = document.getElementById('no_batch')?.value;
                        var jml_brg_kontrak = document.getElementById('jml_brg_kontrak_' + kodeBarang)?.value;
                        var jml_brg_terima = document.getElementById('jml_brg_terima_' + kodeBarang)?.value;
                        var harga = document.getElementById('harga_' + kodeBarang)?.value;
                        var jml_pengadaan = document.getElementById('jml_pengadaan_' + kodeBarang)?.value;

                        console.log('kodeBarang:', kodeBarang);
                        console.log('no_faktur:', no_faktur);
                        console.log('id_pengadaan:', id_pengadaan);
                        console.log('no_kontrak:', no_kontrak);
                        console.log('no_batch:', no_batch);
                        console.log('jml_brg_kontrak:', jml_brg_kontrak);
                        console.log('jml_brg_terima:', jml_brg_terima);
                        console.log('harga:', harga);
                        console.log('jml_pengadaan:', jml_pengadaan);

                        if (jml_pengadaan === "") {
                            document.querySelector('#validasi1 .toast-body').textContent = "Mohon isi jumlah pengadaan terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi1'));
                            toast.show();
                            return;
                        }

                        var itemIndex = dataBarangDiterima.findIndex(item => item.kode_barang === kodeBarang);
                        if (itemIndex === -1) {
                            dataBarangDiterima.push({
                                no_faktur: no_faktur,
                                id_pengadaan: id_pengadaan,
                                no_kontrak: no_kontrak,
                                no_batch: no_batch,
                                harga: harga,
                                kode_barang: kodeBarang,
                                jml_brg_kontrak: jml_brg_kontrak,
                                jml_brg_terima: jml_brg_terima,
                                jml_pengadaan: jml_pengadaan
                            });
                        } else {
                            dataBarangDiterima[itemIndex].no_faktur = no_faktur;
                            dataBarangDiterima[itemIndex].id_pengadaan = id_pengadaan;
                            dataBarangDiterima[itemIndex].no_kontrak = no_kontrak;
                            dataBarangDiterima[itemIndex].no_batch = no_batch;
                            dataBarangDiterima[itemIndex].harga = harga;
                            dataBarangDiterima[itemIndex].jml_pengadaan = jml_pengadaan;
                            dataBarangDiterima[itemIndex].jml_brg_kontrak = jml_brg_kontrak;
                            dataBarangDiterima[itemIndex].jml_brg_terima = jml_brg_terima;
                        }

                        console.log(dataBarangDiterima);
                    }

                    function kirimFormulir() {
                        var inputKeranjang = document.createElement('input');
                        inputKeranjang.setAttribute('type', 'hidden');
                        inputKeranjang.setAttribute('name', 'dataBarangDiterima');
                        inputKeranjang.setAttribute('value', JSON.stringify(dataBarangDiterima));
                        document.getElementById('form_penerimaan').appendChild(inputKeranjang);

                        document.getElementById('form_penerimaan').submit();
                    }
                </script>

</body>
<?php $this->load->view("template/footer.php") ?>