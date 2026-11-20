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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('pengeluaran') ?>">Pengeluaran Barang</a> ></span> Proses Permintaan Unit</h4>

                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Proses Pengeluaran Barang</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Formulir input pengeluaran -->
                                        <form id="form_proses_pengeluaran" action="<?php echo base_url('pengeluaran/proses_pengeluaran'); ?>" method="post" onsubmit="return kirimFormulir();">
                                            <div class="row mb-3">
                                                <input type="text" class="form-control" id="id_pengeluaran" name="id_pengeluaran" hidden readonly value="<?php echo $id_pengeluaran; ?>" />
                                                <input type="text" class="form-control" id="id_pn_unit" name="id_pn_unit" hidden readonly value="<?php echo $id_pn_unit; ?>" />
                                                <label class="col-sm-2 col-form-label" for="id_permintaan">ID Permintaan</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="id_permintaan" name="id_permintaan" readonly value="<?php echo $permintaan[0]['id_permintaan']; ?>" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">

                                                <label class="col-sm-2 col-form-label" for="tgl_pengeluaran">Tanggal Pengeluaran</label>
                                                <div class="col-sm-10">
                                                    <?php
                                                    $role_spi = $this->session->userdata('id_akses');
                                                    if ($role_spi == 9) { ?>
                                                        <input type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" readonly value="<?php echo date('Y-m-d'); ?>" />
                                                    <?php } else { ?>
                                                        <input type="date" class="form-control" id="tgl_pengeluaran" name="tgl_pengeluaran" />
                                                    <?php } ?>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="unit">Unit</label>
                                                <div class="col-sm-10">
                                                    <input type="text" class="form-control" id="unit_asal" name="unit_asal" readonly value="<?php echo $permintaan[0]['nama_unit']; ?>" />
                                                    <input type="text" class="form-control" id="id_unit" name="id_unit" hidden readonly value="<?php echo $permintaan[0]['id_unit']; ?>" />
                                                    <input type="text" class="form-control" id="id_user" name="id_user" hidden readonly value="<?php echo $permintaan[0]['id_user']; ?>" />
                                                </div>
                                            </div>
                                            <!-- Keranjang Pengeluaran -->
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_pengeluaran">Barang yang di Keluarkan</label>
                                                <div class="col-sm-100">
                                                    <!-- Tabel Keranjang -->
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Jml Diminta</th>
                                                                <th>Stok Gudang</th>
                                                                <th>Stok Unit</th>
                                                                <?php if ($role_spi != 9) { ?>
                                                                    <th>Jml Disetujui</th>
                                                                <?php } else { ?>
                                                                <?php } ?>
                                                                <th>Harga</th>
                                                                <th>Total Harga</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_pengeluaran">
                                                            <?php
                                                            $no = 1;
                                                            foreach ($grouped_tabel as $item) { ?>

                                                                <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td>
                                                                        <input type="hidden" id="id_user_<?php echo $item['kode_barang']; ?>" name="id_user_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['id_user']; ?>" />
                                                                        <input type="hidden" id="id_unit_<?php echo $item['kode_barang']; ?>" name="id_unit_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['id_unit']; ?>" />
                                                                        <input type="hidden" id="no_batch<?php echo $item['kode_barang']; ?>" name="no_batch<?php echo $item['kode_barang']; ?>" value="<?php echo $item['no_batch']; ?>" />
                                                                        <strong><?php echo $item['kode_barang']; ?></strong>
                                                                    </td>
                                                                    <td><?php echo $item['nama_barang']; ?></td>
                                                                    <td><?php echo $item['jumlah_permintaan']; ?></td>
                                                                    <?php
                                                                    $stok  = (int) ($item['stok_gudang'] ?? 0);
                                                                    if ($stok === 0) {
                                                                        $kelas = 'bg-danger text-white';      // merah
                                                                    } elseif ($stok > 10) {
                                                                        $kelas = 'bg-success text-white';     // hijau
                                                                    } else { // 1–10
                                                                        $kelas = 'bg-warning text-white';                // kuning
                                                                    } ?>
                                                                    <td class="<?= $kelas; ?> fw-semibold">
                                                                        <?= number_format($stok, 0, ',', '.'); ?>
                                                                        <input type="hidden" id="stok_gudang_<?php echo $item['kode_barang']; ?>" value="<?php echo (int)($item['stok_gudang'] ?? 0); ?>">
                                                                    </td>
                                                                    <?php if ($item['stok_unit'] == null) { ?>
                                                                        <td>0</td><?php } else { ?>
                                                                        <td><?php echo $item['stok_unit'];
                                                                                } ?></td>
                                                                        <?php if ($role_spi != 9) { ?>
                                                                            <td>
                                                                                <input type="text" class="form-control" id="jumlah_pengeluaran_<?php echo $item['kode_barang']; ?>" name="jumlah_pengeluaran_<?php echo $item['kode_barang']; ?>" value="<?php echo $item['jumlah_permintaan']; ?>" placeholder="Jumlah Pengeluaran" oninput="updateKeranjang('<?php echo $item['kode_barang']; ?>')" />
                                                                            </td>
                                                                        <?php } ?>
                                                                        <td>
                                                                            <?php echo $item['harga']; ?><input type="text" hidden class="form-control" id="harga_<?php echo $item['kode_barang']; ?>" name="harga" value="<?php echo $item['harga']; ?>" />
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $item['harga'] * $item['jumlah_permintaan']; ?>
                                                                        </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>


                                                    </table>
                                                    <!-- Button untuk menambahkan barang ke keranjang -->
                                                </div>
                                            </div>

                                            <div class="row justify-content-end">
                                                <div class="col-sm-100">
                                                    <?php if ($role_spi != 9) { ?>
                                                        <button type="submit" id="btn_proses_pengeluaran" class="btn btn-success" value="Submit">
                                                            <span id="spinner_proses_pengeluaran" class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                                                            <span id="text_proses_pengeluaran">Proses Permintaan</span>
                                                        </button>
                                                    <?php } ?>
                                                    <a href="<?php echo base_url('pengeluaran'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
                                                </div>
                                                <div class="col-sm-90">
                                                    <?php if ($role_spi != 9) { ?>
                                                        <button type="button" class="btn rounded-pill btn-danger" data-bs-toggle="modal" data-bs-target="#modalTolak">Tolak</button>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal Tolak -->
                        <div class="modal fade" id="modalTolak" tabindex="-1" aria-labelledby="modalTolakLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form id="form_alasan_penolakan" action="<?php echo base_url('pengeluaran/tolakPermintaan'); ?>" method="post">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalTolakLabel">Alasan Penolakan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" id="id_permintaan_tolak" name="id_permintaan" value="<?php echo $id_permintaan; ?>">
                                            <input type="hidden" id="id_unit_tolak" name="id_unit" value="<?php echo $id_unit; ?>">
                                            <div class="mb-3">
                                                <label for="alsn_tolak" class="form-label">Masukkan Alasan Penolakan</label>
                                                <textarea class="form-control" id="alsn_tolak" name="alsn_tolak" rows="3" required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Tolak Permintaan</button>
                                        </div>
                                    </form>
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
                        <script>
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

                            $(document).ready(function() {
                                $('[id^="jumlah_pengeluaran_"]').on('input', function() {
                                    this.value = this.value
                                        .replace(',', '.')
                                        .replace(/[^0-9.]/g, '');
                                });
                            });

                            // var keranjangPengeluaran = [];

                            // var inputElements = document.querySelectorAll('[id^="jumlah_pengeluaran_"]');
                            // inputElements.forEach(function(input) {
                            //     var kodeBarang = input.id.replace('jumlah_pengeluaran_', '');
                            //     updateKeranjang(kodeBarang);
                            // });

                            // function updateKeranjang(kodeBarang) {
                            //     var id_pengeluaran = document.getElementById('id_pengeluaran').value;
                            //     var id_permintaan = document.getElementById('id_permintaan').value;
                            //     var jumlahPengeluaran = document.getElementById('jumlah_pengeluaran_' + kodeBarang).value;
                            //     var harga = document.getElementById('harga_' + kodeBarang).value;
                            //     var no_batch = document.getElementById('no_batch' + kodeBarang).value;
                            //     var id_user = document.getElementById('id_user_' + kodeBarang).value;
                            //     jumlahPengeluaran = jumlahPengeluaran.replace(',', '.');

                            //     if (jumlahPengeluaran === "") {
                            //         document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengeluaran terlebih dahulu!, jika tidak ada, isi dengan 0";
                            //         var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            //         toast.show();
                            //         return;
                            //     }

                            //     var itemIndex = keranjangPengeluaran.findIndex(item => item.kode_barang === kodeBarang);
                            //     if (itemIndex === -1) {
                            //         keranjangPengeluaran.push({
                            //             id_pengeluaran: id_pengeluaran,
                            //             id_permintaan: id_permintaan,
                            //             kode_barang: kodeBarang,
                            //             jumlah_pengeluaran: jumlahPengeluaran,
                            //             harga: harga,
                            //             no_batch: no_batch,
                            //             id_user: id_user,
                            //             id_unit: id_unit
                            //         });
                            //     } else {
                            //         keranjangPengeluaran[itemIndex].jumlah_pengeluaran = jumlahPengeluaran;
                            //         keranjangPengeluaran[itemIndex].harga = harga;
                            //         keranjangPengeluaran[itemIndex].no_batch = no_batch;
                            //         keranjangPengeluaran[itemIndex].id_user = id_user;
                            //         keranjangPengeluaran[itemIndex].id_unit = id_unit;
                            //     }

                            //     console.log(keranjangPengeluaran);
                            // }

                            // function kirimFormulir() {
                            //     var inputKeranjang = document.createElement('input');

                            //     inputKeranjang.setAttribute('type', 'hidden');
                            //     inputKeranjang.setAttribute('name', 'keranjang_pengeluaran');
                            //     inputKeranjang.setAttribute('value', JSON.stringify(keranjangPengeluaran));
                            //     document.getElementById('form_proses_pengeluaran').appendChild(inputKeranjang);

                            //     document.getElementById('form_proses_pengeluaran').submit();

                            // }

                            // Keranjang awal
                            var keranjangPengeluaran = [];

                            // Ambil id_unit dari hidden input form
                            var id_unit = (document.getElementById('id_unit')?.value) || '';

                            // Helper: normalisasi angka ("1.000,5" -> 1000.5)
                            function parseQty(v) {
                                if (v == null) return 0;
                                v = String(v).trim();
                                if (v === '') return 0;
                                v = v.replace(/\./g, '').replace(',', '.');
                                var n = parseFloat(v);
                                return isNaN(n) ? 0 : Math.max(0, n);
                            }

                            // Inisialisasi keranjang dari semua input jumlah_pengeluaran_*
                            document.querySelectorAll('[id^="jumlah_pengeluaran_"]').forEach(function(input) {
                                var kodeBarang = input.id.replace('jumlah_pengeluaran_', '');
                                updateKeranjang(kodeBarang);
                            });

                            // Dipanggil oninput di setiap baris
                            function updateKeranjang(kodeBarang) {
                                var id_pengeluaran = document.getElementById('id_pengeluaran').value || '';
                                var id_permintaan = document.getElementById('id_permintaan').value || '';
                                var jumlahField = document.getElementById('jumlah_pengeluaran_' + kodeBarang);
                                var hargaField = document.getElementById('harga_' + kodeBarang);

                                // Jika kosong, treat as 0
                                if (!jumlahField.value.trim()) jumlahField.value = '0';

                                var jumlahPengeluaran = parseQty(jumlahField.value);
                                var harga = parseQty(hargaField ? hargaField.value : 0);
                                var no_batch = (document.getElementById('no_batch' + kodeBarang)?.value) || '';
                                var id_user = (document.getElementById('id_user_' + kodeBarang)?.value) || '';

                                var itemIndex = keranjangPengeluaran.findIndex(function(item) {
                                    return item.kode_barang === kodeBarang;
                                });
                                var payload = {
                                    id_pengeluaran: id_pengeluaran,
                                    id_permintaan: id_permintaan,
                                    kode_barang: kodeBarang,
                                    jumlah_pengeluaran: jumlahPengeluaran, // 0 diperbolehkan
                                    harga: harga,
                                    no_batch: no_batch,
                                    id_user: id_user,
                                    id_unit: id_unit
                                };
                                if (itemIndex === -1) keranjangPengeluaran.push(payload);
                                else keranjangPengeluaran[itemIndex] = payload;

                                // console.log(keranjangPengeluaran);
                            }

                            var pengeluaranSedangDikirim = false;

                            // Dipanggil di onsubmit="return kirimFormulir();"
                            function kirimFormulir() {
                                if (pengeluaranSedangDikirim) return false;

                                // Validasi: untuk tiap kode, cek jumlah_pengeluaran <= stok_gudang
                                var errors = [];
                                keranjangPengeluaran.forEach(function(item) {
                                    var kode = item.kode_barang;
                                    var stokEl = document.getElementById('stok_gudang_' + kode);
                                    var stokGudang = parseQty(stokEl ? stokEl.value : 0);
                                    if (item.jumlah_pengeluaran > stokGudang) {
                                        errors.push('Kode ' + kode + ': disetujui ' + item.jumlah_pengeluaran + ' > stok ' + stokGudang);
                                    }
                                });

                                if (errors.length) {
                                    document.querySelector('#validasi .toast-body').textContent = "Gagal: jumlah disetujui melebihi stok gudang.\n\n" + errors.join('\n');
                                    var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                    toast.show();
                                    // alert('Gagal: jumlah disetujui melebihi stok gudang.\n\n' + errors.join('\n'));
                                    return false; // batal submit, tetap di halaman
                                }

                                // Sisipkan payload keranjang ke form dan submit normal
                                var form = document.getElementById('form_proses_pengeluaran');
                                var inputKeranjang = document.createElement('input');
                                inputKeranjang.type = 'hidden';
                                inputKeranjang.name = 'keranjang_pengeluaran';
                                inputKeranjang.value = JSON.stringify(keranjangPengeluaran);
                                form.appendChild(inputKeranjang);

                                pengeluaranSedangDikirim = true;
                                var tombolProses = document.getElementById('btn_proses_pengeluaran');
                                var spinnerProses = document.getElementById('spinner_proses_pengeluaran');
                                var teksProses = document.getElementById('text_proses_pengeluaran');
                                if (tombolProses) tombolProses.disabled = true;
                                if (spinnerProses) spinnerProses.classList.remove('d-none');
                                if (teksProses) teksProses.textContent = 'Memproses...';

                                return true; // lanjut submit
                            }

                            window.addEventListener('pageshow', function() {
                                pengeluaranSedangDikirim = false;
                                var tombolProses = document.getElementById('btn_proses_pengeluaran');
                                var spinnerProses = document.getElementById('spinner_proses_pengeluaran');
                                var teksProses = document.getElementById('text_proses_pengeluaran');
                                if (tombolProses) tombolProses.disabled = false;
                                if (spinnerProses) spinnerProses.classList.add('d-none');
                                if (teksProses) teksProses.textContent = 'Proses Permintaan';
                            });

                            function hapusBarang(button) {
                                var index = button.dataset.index;

                                keranjang.splice(index, 1);

                                var row = button.parentNode.parentNode;
                                row.parentNode.removeChild(row);
                            }

                            var today = new Date();

                            var date = today.getFullYear() + '-' + (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString().padStart(2, '0');

                            document.getElementById("tgl_pengeluaran").value = date;
                        </script>
</body>
<?php $this->load->view("template/footer.php") ?>
