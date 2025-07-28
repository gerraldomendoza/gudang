    <?php $this->load->view("template/head.php") ?>
    <style>
        #modalStokOpname .modal-dialog {
            max-width: 100%;
            margin: 0;
        }

        #modalStokOpname .modal-content {
            height: auto;
        }

        #tabelStokOpname_wrapper {
            overflow-x: auto;
        }

        #tabelStokOpname {
            white-space: nowrap;
            width: 100% !important;
        }
    </style>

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

                            <!-- Basic Layout & Basic with Icons -->
                            <div class="row">
                                <!-- Basic Layout -->
                                <div class="col-xxl">
                                    <div class="card mb-4">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">Proses Opname Barang</h5>
                                            <small class="text-muted float-end">
                                                <div class="col-sm-10 offset-sm-2 text-danger" id="error_message"></div>
                                            </small>
                                        </div>
                                        <div class="card-body">
                                            <div class="col-sm-100">
                                                <button class="btn btn-warning" onclick="aktifStokOpname()">
                                                    <i class='bx bx-cog'></i>Mulai Stock Opname
                                                </button>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-100">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Nama Pegawai</th>
                                                                    <th>Tgl Mulai Opname</th>
                                                                    <th>Tgl Selesai Opname</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="prosesOpname">
                                                                <tr>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalDetailSesiOpname" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Sesi Opname</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Satuan</th>
                                                <th>No Batch</th>
                                                <th>Stok Sistem</th>
                                                <th>Stok Fisik</th>
                                                <th>Selisih</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyDetailSesiOpname"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalStokOpname" tabindex="-1" aria-labelledby="modalStokOpnameLabel" aria-hidden="true">
                        <div class="modal-dialog modal-fullscreen">
                            <div class="modal-content">
                                <form id="form_edit_retur" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalStokOpnameLabel">Stok Opname Gudang <td for="smallInput" class="form-label">
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row mb-3">
                                            <div class="table text-nowarp">
                                                <table id="tabelStokOpname" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th>Satuan</th>
                                                            <th>Stok Sistem</th>
                                                            <th>Stok Fisik</th>
                                                            <th>Selisih</th>
                                                            <th>No Batch</th>
                                                            <th>Tgl Pengadaan</th>
                                                            <th>No Kontrak</th>
                                                            <th>Harga</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" onclick="selesaiOpname()" class="btn btn-warning" data-bs-dismiss="modal">Selesai Opname</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="loadSesiOpname();">Close</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalViewBarang" tabindex="-1" aria-labelledby="modalViewBarangLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <form id="form_opname_barang" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalViewBarangLabel">Detail Stok <td for="smallInput" class="form-label">
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                                <input type="text" class="form-control" id="kode_barang" name="kode_barang" readonly>
                                                <input type="text" class="form-control" id="id_ses_opname" name="id_ses_opname" hidden>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="satuan" class="form-label">Satuan</label>
                                                <input type="text" class="form-control" id="satuan" name="satuan" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_batch" class="form-label">No. Batch</label>
                                                <input type="text" class="form-control" id="no_batch" name="no_batch" readonly>
                                                <input type="text" hidden class="form-control" id="id_batch" name="id_batch" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="tgl_pengadaan" class="form-label">Tgl Pengadaan</label>
                                                <input type="text" class="form-control" id="tgl_pengadaan" name="tgl_pengadaan" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_kontrak" class="form-label">No. Kontrak</label>
                                                <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="harga" class="form-label">Harga</label>
                                                <input type="text" class="form-control" id="harga" name="harga" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_batch" class="form-label">Stok Sistem</label>
                                                <input type="text" class="form-control" id="stok_batch" name="stok_batch" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="selisih" class="form-label">Selisih</label>
                                                <input type="text" class="form-control" id="selisih" name="selisih" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_fisik" class="form-label">Stok Fisik</label>
                                                <input type="text" class="form-control" id="stok_fisik" name="stok_fisik">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success" data-bs-dismiss="modal">Simpan</button>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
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

                    <div id="validasiToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                        <div class="toast-header">
                            <i class="bx bxs-check-square"></i>
                            <div class="me-auto fw-semibold">Alert</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"></div>
                    </div>


                    <div id="loadingSpinner" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255,255,255,0.7); text-align: center; padding-top: 20%;">
                        <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p id="spinnerText" class="mt-3">Mohon Tunggu...</p>
                    </div>
                    <script>
                        // Deklarasi array global untuk menyimpan data opname sementara
                        // Ini akan menampung data setiap kali form opname barang disubmit
                        let tempOpnameData = [];

                        $(document).ready(function() {
                            loadSesiOpname(); // Memuat sesi opname saat halaman dimuat

                            // Inisialisasi DataTables untuk tabelStokOpname
                            // Pastikan ini diinisialisasi hanya sekali
                            if (!$.fn.DataTable.isDataTable('#tabelStokOpname')) {
                                $('#tabelStokOpname').DataTable({
                                    paging: true,
                                    responsive: true,
                                    autoWidth: false,
                                    pageLength: 10,
                                    lengthMenu: [10, 25, 50, 100],
                                    columns: [{
                                        title: "#"
                                    }, {
                                        title: "Kode Barang"
                                    }, {
                                        title: "Nama Barang"
                                    }, {
                                        title: "Satuan"
                                    }, {
                                        title: "Stok Sistem"
                                    }, {
                                        title: "Stok Fisik"
                                    }, {
                                        title: "Selisih"
                                    }, {
                                        title: "No. Batch"
                                    }, {
                                        title: "Tgl. Pengadaan"
                                    }, {
                                        title: "No. Kontrak"
                                    }, {
                                        title: "Harga"
                                    }, {
                                        title: "Aksi",
                                        orderable: false
                                    }]
                                    // Penting: Jangan ada AJAX source di inisialisasi ini
                                    // karena kita akan mengisi data secara manual dari tempOpnameData
                                });
                            }

                            // Event listener untuk memicu penyesuaian DataTables saat modalStokOpname ditampilkan
                            $('#modalStokOpname').on('shown.bs.modal', function() {
                                if ($.fn.DataTable.isDataTable('#tabelStokOpname')) {
                                    $('#tabelStokOpname').DataTable().columns.adjust().responsive.recalc();
                                }
                                // Panggil juga fungsi untuk menampilkan data sementara setiap kali modal ini dibuka
                                tampilkanDataSementaraKeTabel(tempOpnameData);
                            });

                            // Event listener untuk menghitung selisih saat stok_fisik diubah di modalViewBarang
                            $('#stok_fisik').on('input', function() {
                                let stokSistem = parseFloat($('#stok_batch').val()) || 0;
                                let stokFisik = parseFloat($(this).val()) || 0;
                                let selisih = stokFisik - stokSistem;
                                $('#selisih').val(selisih);
                            });

                            // --- MODIFIKASI UTAMA: Event handler untuk submit form_opname_barang ---
                            $('#form_opname_barang').on('submit', function(e) {
                                e.preventDefault(); // Mencegah submit form secara default

                                $('#spinnerText').text('Menambahkan/Memperbarui data ke daftar sementara...');
                                $('#loadingSpinner').show();

                                // Ambil data form dan konversi ke objek
                                var formDataArray = $(this).serializeArray();
                                let itemData = {};
                                formDataArray.forEach(function(item) {
                                    itemData[item.name] = item.value;
                                });

                                // Validasi sederhana: pastikan stok_fisik ada dan numerik
                                if (!itemData.stok_fisik || isNaN(parseFloat(itemData.stok_fisik))) {
                                    showToast('Stok Fisik harus diisi dengan angka!', 'danger');
                                    $('#loadingSpinner').hide();
                                    return;
                                }

                                // Hitung selisih di sisi klien
                                let stokSistem = parseFloat(itemData.stok_batch) || 0;
                                let stokFisik = parseFloat(itemData.stok_fisik) || 0;
                                itemData.selisih = stokFisik - stokSistem;

                                // Cek apakah item (berdasarkan kode_barang dan id_batch) sudah ada di tempOpnameData
                                const existingItemIndex = tempOpnameData.findIndex(item =>
                                    item.kode_barang === itemData.kode_barang && item.id_batch === itemData.id_batch
                                );

                                if (existingItemIndex !== -1) {
                                    // Jika item sudah ada, perbarui data yang ada di array sementara
                                    tempOpnameData[existingItemIndex] = itemData;
                                    showToast('Data opname di daftar sementara berhasil diperbarui!', 'success');
                                } else {
                                    // Jika item belum ada, tambahkan ke array sementara
                                    tempOpnameData.push(itemData);
                                    showToast('Data opname berhasil ditambahkan ke daftar sementara!', 'success');
                                }

                                console.log('Data sementara saat ini:', tempOpnameData);

                                // Tutup modal input barang
                                $('#modalViewBarang').modal('hide');
                                $('#loadingSpinner').hide();

                                // Opsional: Reset form setelah data ditambahkan/diperbarui
                                this.reset();
                            });
                        });

                        // --- FUNGSI EXISTING ANDA ---
                        function aktifStokOpname() {
                            $('#spinnerText').text('Memulai proses opname...');
                            $('#loadingSpinner').show();
                            $.ajax({
                                url: '<?php echo base_url('opname/insertSesiOpname'); ?>', // Endpoint untuk memulai/mendapatkan sesi opname
                                type: 'POST',
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === 'success' || response.status === 'exists') {
                                        showToast(response.message || 'Sesi opname aktif!', 'success');

                                        // Jika ada data barang yang terkait dengan sesi ini dari response
                                        // (misal, jika sesi sudah ada dan ada item yang sudah di-opname sebelumnya)
                                        // maka kita isi tempOpnameData dengan data tersebut.
                                        if (response.data_barang_opname && response.data_barang_opname.length > 0) {
                                            // Kosongkan dulu tempOpnameData jika ada data dari sesi sebelumnya
                                            tempOpnameData = [];
                                            // Isi tempOpnameData dengan data yang diterima dari server
                                            response.data_barang_opname.forEach(item => {
                                                // Pastikan properti seperti stok_fisik, selisih sudah ada di item
                                                // jika tidak, hitung ulang atau set default
                                                item.stok_fisik = parseFloat(item.stok_fisik) || parseFloat(item.stok_sistem) || 0; // Sesuaikan jika nama field berbeda
                                                item.selisih = parseFloat(item.selisih) || (item.stok_fisik - (parseFloat(item.stok_sistem) || 0));
                                                tempOpnameData.push(item);
                                            });
                                            console.log('tempOpnameData diisi dari data server awal:', tempOpnameData);
                                        } else {
                                            // Jika tidak ada data barang, kosongkan tempOpnameData
                                            tempOpnameData = [];
                                        }

                                        // Tampilkan modal stok opname dan isi tabelnya dengan data sementara
                                        $('#modalStokOpname').modal('show');
                                        tampilkanDataSementaraKeTabel(tempOpnameData);

                                    } else {
                                        showToast(response.message || 'Gagal mengaktifkan sesi opname!', 'danger');
                                    }
                                    $('#loadingSpinner').hide(); // Sembunyikan spinner setelah proses selesai
                                },
                                error: function(xhr, status, error) {
                                    showToast('Terjadi Kesalahan Server saat mengaktifkan sesi opname! ' + error, 'danger');
                                    $('#loadingSpinner').hide();
                                }
                            });
                        }

                        // Fungsi untuk memuat daftar sesi opname (di luar modal detail)
                        function loadSesiOpname() {
                            $.ajax({
                                url: "<?php echo base_url('opname/getSesiOpnameAjax'); ?>",
                                type: "GET",
                                dataType: "json",
                                success: function(response) {
                                    if (response.status) {
                                        let rows = '';
                                        response.data.forEach(function(item, index) {
                                            const tombol = (item.tgl_selesai && item.tgl_selesai !== "0000-00-00 00:00:00") ?
                                                `<button class="btn btn-info btn-sm" onclick="lihatDetailOpname(${item.id})"><i class='bx bx-spreadsheet'></i></button>
                                                <button class="btn btn-info btn-sm" onclick="printLapOpnameBySesi(${item.id})"><i class='bx bx-printer'></i></button>` :
                                                '';

                                            rows += `
                                                        <tr>
                                                            <td>${index + 1}</td>
                                                            <td>${item.nama_pegawai}</td>
                                                            <td>${item.tgl_aktif}</td>
                                                            <td>${item.tgl_selesai}</td>
                                                            <td>${tombol}</td>
                                                        </tr>
                                                    `;
                                        });
                                        $('#prosesOpname').html(rows); // Asumsi #prosesOpname adalah tbody untuk daftar sesi opname utama
                                    } else {
                                        $('#prosesOpname').html('<tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>');
                                    }
                                },
                                error: function() {
                                    $('#prosesOpname').html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data</td></tr>');
                                }
                            });
                        }

                        function printLapOpnameBySesi(idSesi) {
                            window.open('<?= base_url('opname/printLapOpnameBySesi/') ?>' + idSesi, '_blank');
                        }

                        // Implementasi showToast Anda
                        function showToast(message, type = 'success') {
                            const toastEl = document.getElementById('validasiToast'); // Pastikan ID ini ada di HTML Anda
                            const toastBody = toastEl.querySelector('.toast-body');

                            toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
                            toastEl.classList.add(`bg-${type}`);
                            toastBody.textContent = message;

                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }

                        // Fungsi untuk melihat detail sesi opname yang sudah selesai (dari database)
                        function lihatDetailOpname(id) {
                            const url = '<?php echo base_url('opname/getDetailSesiOpname/'); ?>' + id;

                            $.ajax({
                                url: url,
                                type: 'GET',
                                dataType: 'json',
                                success: function(response) {
                                    console.log(response);

                                    let data = response.data ? response.data : response;
                                    let html = '';
                                    let no = 1;

                                    $.each(data, function(index, item) {
                                        html += `
                                                    <tr>
                                                        <td>${no++}</td>
                                                        <td>${item.kode_barang ?? '-'}</td>
                                                        <td>${item.nama_barang ?? '-'}</td>
                                                        <td>${item.satuan ?? '-'}</td>
                                                        <td>${item.no_batch ?? '-'}</td>
                                                        <td>${item.stok_sistem ?? 0}</td>
                                                        <td>${item.stok_fisik ?? 0}</td>
                                                        <td>${item.selisih ?? 0}</td>
                                                    </tr>
                                                `;
                                    });

                                    $('#tbodyDetailSesiOpname').html(html); // Asumsi #tbodyDetailSesiOpname adalah tbody di modal detail

                                    if ($.fn.DataTable.isDataTable('#tabelDetailSesiOpname')) {
                                        $('#tabelDetailSesiOpname').DataTable().destroy();
                                    }
                                    $('#tabelDetailSesiOpname').DataTable(); // Inisialisasi ulang DataTables jika diperlukan

                                    const modal = new bootstrap.Modal(document.getElementById('modalDetailSesiOpname'));
                                    modal.show();
                                },
                                error: function() {
                                    showToast('Gagal mengambil detail opname!', 'danger');
                                }
                            });
                        }

                        // --- FUNGSI BARU UNTUK MENGELOLA DATA SEMENTARA DI TABEL ---

                        // Fungsi untuk menampilkan data dari tempOpnameData ke tabelStokOpname di modalStokOpname
                        function tampilkanDataSementaraKeTabel(data) {
                            let table = $('#tabelStokOpname').DataTable();
                            table.clear(); // Bersihkan DataTables yang ada

                            if (data.length === 0) {
                                // Jika tidak ada data sementara, tampilkan pesan
                                table.row.add([
                                    '<td colspan="12" class="text-center">Tidak ada data opname sementara.</td>', // Kolom dummy untuk colspan
                                    '', '', '', '', '', '', '', '', '', '', ''
                                ]).draw(false); // draw(false) agar tidak mengurutkan ulang atau memaginasi
                            } else {
                                data.forEach(function(item, index) {
                                    let kodeBarang = item.kode_barang ? item.kode_barang.trim() : '';
                                    let idBatch = item.id_batch ? item.id_batch.trim() : '';

                                    // Hanya tombol Edit, tanpa tombol Hapus
                                    let action = `<button type="button" title="Edit Data" class="btn btn-primary btn-sm" onclick="viewBarangOpname('${kodeBarang}','${idBatch}')"><i class='bx bx-edit'></i> Edit</button>`;

                                    // Tambahkan baris ke DataTables
                                    table.row.add([
                                        index + 1,
                                        `<strong>${item.kode_barang || ''}</strong><input type="hidden" name="id_ses_opname[]" value="${item.id_ses_opname || ''}">`,
                                        item.nama_barang || '',
                                        item.satuan || '',
                                        item.stok_batch || 0,
                                        item.stok_fisik || 0,
                                        item.selisih || 0,
                                        item.no_batch || '',
                                        item.tgl_pengadaan || '',
                                        item.no_kontrak || '',
                                        item.harga || 0,
                                        action
                                    ]);
                                });
                                table.draw(); // Gambar ulang tabel dengan data baru
                            }
                        }


                        // --- MODIFIKASI UTAMA: Fungsi selesaiOpname ---
                        function selesaiOpname() {
                            if (tempOpnameData.length === 0) {
                                showToast('Tidak ada data opname untuk diselesaikan!', 'info');
                                return;
                            }

                            $('#spinnerText').text('Menyelesaikan proses opname...');
                            $('#loadingSpinner').show();

                            // Kirim seluruh array data opname sementara ke server
                            $.ajax({
                                url: '<?php echo base_url('opname/selesaiOpname'); ?>',
                                type: 'POST',
                                data: {
                                    opnameItems: tempOpnameData
                                }, // Mengirim seluruh array
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === 'success') {
                                        showToast('Sesi opname berhasil diselesaikan!', 'success');
                                        // Kosongkan array sementara setelah berhasil disimpan
                                        tempOpnameData = [];
                                        // Kosongkan juga tampilan tabel sementara
                                        tampilkanDataSementaraKeTabel([]);
                                        // Tutup modal stok opname jika masih terbuka
                                        $('#modalStokOpname').modal('hide');
                                        loadSesiOpname(); // Refresh daftar sesi opname utama
                                    } else {
                                        showToast('Gagal menyelesaikan opname: ' + (response.message || 'Terjadi kesalahan.'), 'danger');
                                    }
                                    $('#loadingSpinner').hide();
                                },
                                error: function(xhr, status, error) {
                                    showToast('Terjadi kesalahan server saat menyelesaikan opname! ' + error, 'danger');
                                    $('#loadingSpinner').hide();
                                }
                            });
                        }


                        // --- FUNGSI viewBarangOpname yang Sudah Ada (Penyesuaian untuk data sementara) ---
                        function viewBarangOpname(kode_barang, id_batch) {
                            $('#spinnerText').text('Mengambil data barang...');
                            $('#loadingSpinner').show();
                            var url = '<?php echo base_url('opname/viewBarangOpname/'); ?>' + kode_barang + '/' + id_batch;

                            $.ajax({
                                url: url,
                                type: 'GET',
                                dataType: "JSON",
                                success: function(data) {
                                    const barang = data.data_barang;
                                    const sesi = data.data_opname.length > 0 ? data.data_opname[0] : {};

                                    $('#kode_barang').val(barang.kode_barang || '');
                                    $('#nama_barang').val(barang.nama_barang || '');
                                    $('#satuan').val(barang.satuan || '');
                                    $('#stok_batch').val(barang.stok_batch || 0); // Ini adalah Stok Sistem
                                    $('#no_batch').val(barang.no_batch || '');
                                    $('#id_batch').val(barang.id_batch || '');
                                    $('#tgl_pengadaan').val(barang.tgl_pengadaan || '');
                                    $('#no_kontrak').val(barang.no_kontrak || '');
                                    $('#harga').val(barang.harga || '');
                                    $('#id_ses_opname').val(sesi.id || ''); // ID Sesi Opname dari backend

                                    // --- Logika untuk mengisi Stok Fisik dan Selisih dari tempOpnameData ---
                                    const existingItemIndex = tempOpnameData.findIndex(item =>
                                        item.kode_barang === barang.kode_barang && item.id_batch === barang.id_batch
                                    );

                                    if (existingItemIndex !== -1) {
                                        // Jika item sudah ada di tempOpnameData, gunakan nilai stok_fisik dan selisih dari sana
                                        $('#stok_fisik').val(tempOpnameData[existingItemIndex].stok_fisik || 0);
                                        $('#selisih').val(tempOpnameData[existingItemIndex].selisih || 0);
                                    } else {
                                        // Jika item belum ada di tempOpnameData, isi stok_fisik dengan stok_batch sebagai default
                                        // dan selisih 0 (karena belum ada perubahan)
                                        $('#stok_fisik').val(barang.stok_batch || 0);
                                        $('#selisih').val(0);
                                    }
                                    // --- Akhir Logika Penyesuaian Stok Fisik ---

                                    $('#modalViewBarang').modal('show');
                                    $('#loadingSpinner').hide();
                                },
                                error: function(xhr) {
                                    showToast('Gagal mengambil data barang!', 'danger');
                                    $('#loadingSpinner').hide();
                                }
                            });
                        }
                    </script>

                    <?php $this->load->view("template/footer.php") ?>
    </body>