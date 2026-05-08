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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('kontrak') ?>">List Kontrak</a> ></span> Proses TPHP</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Proses TPHP</h5>
                                        <div class="col-sm-8">
                                        </div>
                                        <div class="col-sm-1">
                                            <a target="blank" href="<?php echo base_url('cetak_admin/cetak_faktur_penerimaan/' . $kontrak['no_faktur']); ?>" class="btn btn-warning">Cetak Faktur</a>
                                        </div>
                                        <div class="col-sm-1">
                                            <?php if ($this->session->userdata('level') == 'TPHP') : ?>
                                                <a href="<?php echo base_url('kontrak/index_tphp'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                            <?php endif; ?>
                                            <?php if ($this->session->userdata('level') == 'PPK') : ?>
                                                <a href="<?php echo base_url('kontrak/index'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengadaan -->
                                        <form id="form_kontrak" action="<?php echo base_url('kontrak/proses'); ?>" method="post" onsubmit="kirimFormulir()">

                                            <div class="row mb-3">
                                                <input type="text" class="form-control" id="id_kontrak" name="id_kontrak" hidden readonly value="<?php echo $kontrak['id']; ?>" />
                                                <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="<?php echo $kontrak['no_faktur']; ?>" />

                                                <label class="col-sm-2 col-form-label" for="tgl_kontrak_awal">Tanggal Kontrak</label>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">
                                                        <input readonly type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" value="<?php echo $kontrak['tgl_kontrak_awal']; ?>" />
                                                    </div>
                                                    <div class="form-text">TANGGAL AWAL KONTRAK</div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">
                                                        <input readonly type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" value="<?php echo $kontrak['tgl_kontrak_akhir']; ?>" />
                                                    </div>
                                                    <div class="form-text">TANGGAL AKHIR KONTRAK</div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_kontrak">No Kontrak/Kode Anggaran</label>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">
                                                        <input readonly type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" value="<?php echo $kontrak['no_kontrak']; ?>" />
                                                    </div>
                                                    <div class="form-text">NOMOR KONTRAK</div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">
                                                        <input readonly type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Kode Anggaran" value="<?php echo $kontrak['kode_anggaran']; ?>" />
                                                    </div>
                                                    <div class="form-text">KODE ANGGARAN</div>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="id_supplier">Supplier</label>
                                                <div class="col-sm-10">
                                                    <select disabled class="form-select" id="id_supplier" name="id_supplier" required>
                                                        <?php foreach ($suppliers as $supplier) : ?>
                                                            <option value="<?php echo $supplier['id_supplier']; ?>" <?php echo ($supplier['id_supplier'] == $kontrak['id_supplier']) ? 'selected' : ''; ?>><?php echo $supplier['nama_supplier']; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl_terima">Tanggal Barang Diterima</label>
                                                <div class="col-sm-5">
                                                    <input type="date" class="form-control" id="tgl_terima" name="tgl_terima" />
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
                                                                <th for="smallInput" class="form-label">Jumlah Barang Dikontrak</th>
                                                                <th for="smallInput" class="form-label">Jumlah Barang Diterima</th>
                                                                <th for="smallInput" class="form-label">Sisa Barang</th>
                                                                <?php if ($status == '2') { ?>
                                                                    <th for="smallInput" class="form-label">Jumlah Retur Terkonfirmasi</th>
                                                                <?php } ?>
                                                                <th for="smallInput" class="form-label">Harga Satuan</th>
                                                                <th for="smallInput" class="form-label">Subtotal</th>
                                                                <th for="smallInput" class="form-label">Jumlah Barang Diterima</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_kontrak">
                                                            <?php
                                                            $no = 1;
                                                            foreach ($detail_kontrak as $item) { ?>
                                                                <tr>
                                                                    <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
                                                                    <td for="smallInput" class="form-label"><input hidden type="text" class="form-control" id="no_faktur_<?php echo $item['kode_barang']; ?>" name="no_faktur_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['kode_barang']; ?>" /><strong><?php echo $item['kode_barang']; ?></strong></td>
                                                                    <td for="smallInput" class="form-label"><?php echo $item['nama_barang']; ?></td>
                                                                    <?php
                                                                    $jml_brg_terima = $item['jml_brg_terima'];
                                                                    if ($jml_brg_terima > 0) {
                                                                        $jml_brg_terima = $item['jml_brg_terima'];
                                                                        $jml_brg_kontrak = $item['jml_brg_kontrak'];
                                                                        $brg_terima = $jml_brg_kontrak - $jml_brg_terima; ?>
                                                                        <td for="smallInput" class="form-label"><?php echo $item['jml_brg_kontrak']; ?><input type="number" hidden class="form-control" id="jml_brg_kontrak<?php echo $item['kode_barang']; ?>" name="jml_brg_kontrak" value="<?php echo $item['jml_brg_kontrak']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo $item['jml_brg_terima']; ?></td>
                                                                        <td for="smallInput" class="form-label"><?php echo $brg_terima; ?></td>
                                                                        <?php if ($status == '2') { ?>
                                                                            <td for="smallInput" class="form-label"><?php echo $item['jml_retur_perbaikan']; ?></td>
                                                                        <?php } ?>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>" /></td>

                                                                        <?php if ($jml_brg_kontrak != $jml_brg_terima) { ?>
                                                                            <td for="smallInput" class="form-label"><input type="number" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" value="<?php echo $brg_terima; ?>" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')" /> </td>
                                                                        <?php } else { ?>
                                                                            <td for="smallInput" class="form-label"><span class="badge bg-success">LENGKAP</span></td>
                                                                        <?php } ?>

                                                                    <?php } else { ?>
                                                                        <td for="smallInput" class="form-label"><?php echo $item['total_brg_kontrak']; ?><input type="number" hidden class="form-control" id="jml_brg_kontrak<?php echo $item['kode_barang']; ?>" name="jml_brg_kontrak" value="<?php echo $item['total_brg_kontrak']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label">0</td>
                                                                        <td for="smallInput" class="form-label"><?php echo $item['jml_brg_terima']; ?></td>
                                                                        <?php if ($status == '2') { ?>
                                                                            <td for="smallInput" class="form-label"><?php echo $item['jml_retur_perbaikan']; ?></td>
                                                                        <?php } ?>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label"><?php echo number_format($item['total_harga'], 2, ',', '.'); ?><input type="number" hidden class="form-control" id="total_harga<?php echo $item['kode_barang']; ?>" name="total_harga" value="<?php echo $item['total_harga']; ?>" /></td>
                                                                        <td for="smallInput" class="form-label">
                                                                            <input <?php if ($this->session->userdata('level') == 'PPK') : ?> disabled <?php endif; ?> type="number" class="form-control" id="jml_brg_terima_<?php echo $item['kode_barang']; ?>" name="jml_brg_terima_<?php echo $item['kode_barang']; ?>" placeholder="Jumlah barang diterima" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')" />
                                                                        </td>
                                                                    <?php } ?>

                                                                </tr>
                                                            <?php } ?>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <?php if ($this->session->userdata('level') == 'TPHP' || $this->session->userdata('level') == 'Super Admin') : ?>
                                                    <div class="col-sm-10">
                                                        <button type="submit" class="btn btn-primary" value="Submit">Simpan Faktur</button>
                                                        <!-- <button type="button" class="btn rounded-pill btn-warning" data-bs-toggle="modal" data-bs-target="#modalReturKontrak">Barang Retur?</button> -->
                                                    </div>
                                                <?php endif; ?>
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
                    <div class="modal fade" id="modalReturKontrak" tabindex="-1" aria-labelledby="modalReturKontrakLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <form id="form_retur" action="<?php echo base_url('kontrak/prosesRetur'); ?>" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalReturKontrakLabel">Proses Barang Retur</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="<?php echo $kontrak['no_faktur']; ?>" />
                                        <div class="row mb-3">
                                            <label class="col-sm-2 col-form-label" for="no_kontrak">Nomor Kontrak</label>
                                            <div class="col-sm-3">
                                                <input readonly type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" value="<?php echo $kontrak['no_kontrak']; ?>" />
                                            </div>

                                            <label class="col-sm-1 col-form-label" for="id_supplier">Supplier</label>
                                            <div class="col-sm-5">
                                                <select disabled class="form-select" id="id_supplier" name="id_supplier" required>
                                                    <?php foreach ($suppliers as $supplier) : ?>
                                                        <option value="<?php echo $supplier['id_supplier']; ?>" <?php echo ($supplier['id_supplier'] == $kontrak['id_supplier']) ? 'selected' : ''; ?>><?php echo $supplier['nama_supplier']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label class="col-sm-2 col-form-label" for="tgl_retur">Tanggal Retur</label>
                                            <div class="col-sm-3">
                                                <input type="date" class="form-control" id="tgl_retur" name="tgl_retur" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="table-responsive text-warp">
                                                <table class="table table-hover" name="tabel-retur" id="tabel-retur">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th>Jumlah Barang Dikontrak</th>
                                                            <th>Jumlah Barang Diterima</th>
                                                            <th>Sisa Barang</th>
                                                            <th>Harga Satuan</th>
                                                            <th>Subtotal</th>
                                                            <th>Jumlah Retur</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tabelRetur">
                                                        <?php
                                                        $no = 1;
                                                        foreach ($detail_kontrak as $item) {
                                                            $kode_barang = $item['kode_barang'];
                                                            $jml_brg_terima = $item['jml_brg_terima'];
                                                            $jml_brg_kontrak = $item['jml_brg_kontrak'];
                                                            $sisa_kontrak = $jml_brg_kontrak - $jml_brg_terima;
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $no++; ?></td>
                                                                <td>
                                                                    <input type="hidden" name="no_faktur_<?php echo $kode_barang; ?>" value="<?php echo $kode_barang; ?>">
                                                                    <strong><?php echo $kode_barang; ?></strong>
                                                                </td>
                                                                <td><?php echo $item['nama_barang']; ?></td>
                                                                <td><?php echo $item['jml_brg_kontrak']; ?></td>
                                                                <td><?php echo $jml_brg_terima; ?></td>
                                                                <td><?php echo ($jml_brg_terima > 0) ? $sisa_kontrak : $item['total_brg_kontrak']; ?></td>
                                                                <td>
                                                                    <?php echo number_format($item['harga'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="harga_<?php echo $kode_barang; ?>" value="<?php echo $item['harga']; ?>">
                                                                </td>
                                                                <td>
                                                                    <?php echo number_format($item['total_harga'], 2, ',', '.'); ?>
                                                                    <input type="hidden" name="total_harga_<?php echo $kode_barang; ?>" value="<?php echo $item['total_harga']; ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="number" class="form-control" id="jumlah_retur_<?php echo $kode_barang; ?>" name="jumlah_retur_<?php echo $kode_barang; ?>" placeholder="Jumlah retur" min="0" <?php if ($this->session->userdata('level') == 'PPK') echo 'disabled'; ?>>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning">Proses</button>
                                        </div>
                                </form>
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

                <div id="successToastRetur" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-check-square"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                </div>

                <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-info top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-warning"></i>
                        <div class="me-auto fw-semibold">Status Kontrak</div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"></div>
                </div>
                <script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>

                <script>
                    $(document).ready(function() {
                        $('.js-example-responsive').select2({
                            focusOnOpen: true
                        });

                        $('#form_retur').submit(function(event) {
                            event.preventDefault();

                            let dataBarang = [];
                            let valid = true;

                            let tglRetur = $('#tgl_retur').val();
                            if (tglRetur === '') {
                                document.querySelector('#validasi .toast-body').textContent = "Mohon isi tanggal barang retur!";
                                var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                toast.show();
                                valid = false;
                            }

                            $('#tabel-retur tbody tr').each(function() {
                                let kode = $(this).find('input[name^="no_faktur_"]').val();
                                let jumlah = $(this).find('input[name^="jumlah_retur_"]').val();

                                if (jumlah > 0) {
                                    dataBarang.push({
                                        kode_barang: kode,
                                        jumlah_retur: jumlah
                                    });
                                }
                            });

                            if (dataBarang.length === 0) {
                                document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah barang retur!";
                                var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                toast.show();
                                valid = false;
                            }

                            if (valid) {
                                $.ajax({
                                    url: '<?= base_url('kontrak/prosesRetur') ?>',
                                    type: 'POST',
                                    contentType: 'application/json',
                                    data: JSON.stringify({
                                        no_kontrak: $('#no_kontrak').val(),
                                        tgl_retur: $('#tgl_retur').val(),
                                        barang: dataBarang
                                    }),
                                    success: function(response) {
                                        document.querySelector('#successToastRetur .toast-body').textContent = "Berhasil simpan data retur!";
                                        var toast = new bootstrap.Toast(document.getElementById('successToastRetur'));
                                        toast.show();
                                        setTimeout(() => {
                                            window.location.href = '<?= base_url('kontrak/index') ?>';
                                        }, 1500);
                                    },
                                    error: function(xhr, status, error) {
                                        document.querySelector('#validasi .toast-body').textContent = "Terjadi kesalahan saat menyimpan data retur!";
                                        var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                        toast.show();
                                    }
                                });
                            }
                        });
                    });


                    var dataKontrakDiterima = [];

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

                    var inputElements = document.querySelectorAll('[id^="jml_brg_terima_"]');
                    inputElements.forEach(function(input) {
                        var kodeBarang = input.id.replace('jml_brg_terima_', '');
                        updateKeranjang(kodeBarang);
                    });

                    function updateKeranjang(kodeBarang) {
                        var id_kontrak = document.getElementById('id_kontrak').value;
                        var no_faktur = document.getElementById('no_faktur').value;
                        var tgl_terima = document.getElementById('tgl_terima').value;
                        var jml_brg_terima = document.getElementById('jml_brg_terima_' + kodeBarang).value;
                        var jml_brg_kontrak = document.getElementById('jml_brg_kontrak' + kodeBarang).value;


                        if (jml_brg_terima === "") {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengeluaran terlebih dahulu!, jika tidak ada, isi dengan 0";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        if (parseInt(jml_brg_terima) > parseInt(jml_brg_kontrak)) {
                            document.querySelector('#validasi .toast-body').textContent = "Jumlah barang diterima tidak boleh lebih dari jumlah barang dikontrak!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        if (parseInt(jml_brg_terima) < 0) {
                            document.querySelector('#validasi .toast-body').textContent = "Jumlah barang diterima tidak boleh minus!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        var itemIndex = dataKontrakDiterima.findIndex(item => item.kode_barang === kodeBarang);
                        if (itemIndex === -1) {
                            dataKontrakDiterima.push({
                                id_kontrak: id_kontrak,
                                no_faktur: no_faktur,
                                tgl_terima: tgl_terima,
                                kode_barang: kodeBarang,
                                jml_brg_terima: jml_brg_terima,
                                jml_brg_kontrak: jml_brg_kontrak
                            });
                        } else {
                            dataKontrakDiterima[itemIndex].no_faktur = no_faktur;
                            dataKontrakDiterima[itemIndex].jml_brg_terima = jml_brg_terima;
                            dataKontrakDiterima[itemIndex].tgl_terima = tgl_terima;
                        }

                        console.log(dataKontrakDiterima);
                    }

                    function toggleReturInput(kodeBarang) {
                        var checkbox = document.getElementById('retur_' + kodeBarang);
                        var inputJumlah = document.getElementById('jumlah_retur_' + kodeBarang);
                        if (checkbox.checked) {
                            inputJumlah.classList.remove('d-none');
                        } else {
                            inputJumlah.classList.add('d-none');
                            inputJumlah.value = '';
                        }
                    }

                    document.querySelector("form_kontrak").addEventListener("submit", function(e) {
                        var valid = true;
                        var pesan = "";

                        inputElements.forEach(function(input) {
                            var kode = input.id.replace('jml_brg_terima_', '');
                            var nilai = parseInt(input.value) || 0;

                            if (nilai < 0) {
                                valid = false;
                                pesan = "Jumlah barang tidak boleh minus untuk " + kode;
                            }

                        });

                        if (!valid) {
                            e.preventDefault();
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            document.querySelector("#validasi .toast-body").textContent = pesan;
                            toast.show();
                        }
                    });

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