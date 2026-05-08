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
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('kontrak') ?>">List Kontrak</a> ></span> Input Kontrak</h4>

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
                                        <form id="form_kontrak" action="<?php echo base_url('kontrak/store'); ?>" method="post" onsubmit="return kirimFormulir()">
                                            <div class="row mb-3">
                                                <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden readonly value="<?php echo $no_faktur ?>" />

                                                <label class="col-sm-2 col-form-label" for="tgl_kontrak_awal">Tanggal Kontrak</label>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">
                                                        <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" />
                                                    </div>
                                                    <div class="form-text">TANGGAL AWAL KONTRAK</div>
                                                </div>
                                                <div class="col-sm-5">
                                                    <div class="input-group input-group-merge">

                                                        <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" />
                                                    </div>
                                                    <div class="form-text">TANGGAL AKHIR KONTRAK</div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="no_kontrak">No Kontrak/Kode Anggaran</label>
                                                <div class="col-sm-5">
                                                    <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" placeholder="No Kontrak" />
                                                </div>
                                                <div class="col-sm-3">
                                                    <input type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Kode Anggaran" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="id_supplier">Supplier</label>
                                                <div class="col-sm-10">
                                                    <select class="form-select" id="id_supplier" name="id_supplier" required>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="kode_barang">Pilih Barang</label>
                                                <div class="col-sm-7">
                                                    <select class="form-select" id="kode_barang" name="kode_barang"></select>
                                                </div>
                                                <div class="col-sm-3">
                                                    <button type="button" class="btn btn-success" onclick="tambahBarang()">Tambah Barang</button>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="formatted_jml_brg_kontrak">Jumlah Barang</label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" id="formatted_jml_brg_kontrak" placeholder="Jumlah Barang Sesuai Kontrak" />
                                                    <input type="hidden" id="jml_brg_kontrak" name="jml_brg_kontrak" />
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="formatted_harga">Harga Satuan</label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" id="formatted_harga" placeholder="Harga Satuan Sesuai Kontrak" />
                                                    <input type="hidden" id="harga" name="harga" />

                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" id="is_ppn" name="is_ppn" value="yes">
                                                        <label class="form-check-label" for="is_ppn">
                                                            Harga belum termasuk PPN 11%
                                                        </label>
                                                    </div>
                                                    <div class="form-text">
                                                        Centang jika harga belum termasuk PPN.
                                                    </div>

                                                    <input type="hidden" name="is_ppn_hidden" value="no">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="keranjang_kontrak">Detail Barang</label>
                                                <div class="col-sm-10">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th for="smallInput" class="form-label">No</th>
                                                                <th for="smallInput" class="form-label">Kode Barang</th>
                                                                <th for="smallInput" class="form-label">Nama Barang</th>
                                                                <th for="smallInput" class="form-label">Jumlah Barang</th>
                                                                <th for="smallInput" class="form-label">Harga</th>
                                                                <th for="smallInput" class="form-label">PPN 11%</th>
                                                                <th for="smallInput" class="form-label">Harga + PPN</th>
                                                                <th for="smallInput" class="form-label">Subtotal</th>
                                                                <th for="smallInput" class="form-label">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="keranjang_kontrak">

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
                <div id="successTambahBarang" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-check-square"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <small></small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                    </div>
                </div>

                <div id="successhapusbarang" class="bs-toast toast toast-placement-ex m-2 fade bg-warning top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-check-square"></i>
                        <div class="me-auto fw-semibold">Alert</div>
                        <small></small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body">
                    </div>
                </div>
                <script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>

                <script>
                    let keranjang = [];
                    let noKontrakValid = false;

                    function formatNumber(value) {
                        return new Intl.NumberFormat('id-ID').format(value);
                    }

                    function handleInput(event, hiddenInputId) {

                        const value = event.target.value.replace(/\D/g, '');

                        if (value) {

                            const formattedValue = formatNumber(value);

                            event.target.value = formattedValue;

                            document.getElementById(hiddenInputId).value = value;

                        } else {

                            event.target.value = '';

                            document.getElementById(hiddenInputId).value = '';

                        }
                    }

                    $('#formatted_jml_brg_kontrak').on('input', function(e) {
                        handleInput(e, 'jml_brg_kontrak');
                    });

                    $('#formatted_harga').on('focus', function() {
                        $(this).select();
                    });

                    $('#formatted_harga').on('input', function(e) {

                        handleInput(e, 'harga');

                        let harga = $('#harga').val();

                        if (!harga) {
                            $('#ppn').val('');
                            return;
                        }

                        harga = parseFloat(harga);

                        let ppn = harga * 0.11;

                        $('#ppn').val(
                            ppn.toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            })
                        );

                    });

                    $('#harga').on('input', function() {

                        let harga = $(this).val().replace(/\./g, '');

                        if (!harga) {
                            $('#ppn').val('');
                            return;
                        }

                        harga = parseFloat(harga);

                        let ppn = harga * 0.11;

                        $('#ppn').val(
                            ppn.toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            })
                        );

                    });

                    $(document).ready(function() {

                        $('#kode_barang').select2({
                            placeholder: 'Ketik nama atau kode barang',
                            ajax: {
                                url: '<?php echo base_url('kontrak/search_barang'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.results
                                    };
                                },
                                cache: true
                            },
                            minimumInputLength: 2
                        });

                        $('#id_supplier').select2({
                            placeholder: 'Ketik nama supplier',
                            ajax: {
                                url: '<?php echo base_url('kontrak/search_supplier'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.results
                                    };
                                },
                                cache: true
                            },
                            minimumInputLength: 2
                        });

                    });

                    function showToast(id, pesan) {

                        document.querySelector('#' + id + ' .toast-body').textContent = pesan;

                        let toast = new bootstrap.Toast(document.getElementById(id));
                        toast.show();
                    }

                    $('#no_kontrak').on('blur', function() {

                        let no_kontrak = $(this).val();

                        if (no_kontrak === '') return;

                        $.ajax({
                            url: "<?php echo base_url('kontrak/cek_no_kontrak_ajax'); ?>",
                            type: "POST",
                            data: {
                                no_kontrak: no_kontrak
                            },
                            dataType: "json",
                            success: function(res) {

                                if (res.status === 'exist') {

                                    noKontrakValid = false;

                                    showToast('validasi', 'No kontrak sudah digunakan');

                                    $('#no_kontrak').addClass('is-invalid');

                                } else {

                                    noKontrakValid = true;

                                    $('#no_kontrak').removeClass('is-invalid').addClass('is-valid');

                                }

                            }
                        });

                    });

                    function tambahBarang() {

                        let kode_barang = $('#kode_barang').val();
                        let nama_barang = $('#kode_barang option:selected').text();
                        let jml = parseFloat($('#jml_brg_kontrak').val());
                        let harga_input = parseFloat($('#harga').val()); // harga dari user
                        let no_faktur = $('#no_faktur').val();

                        let is_ppn = $('#is_ppn').is(':checked'); // hanya untuk logika

                        if (!kode_barang) {
                            showToast('validasi', 'Pilih barang terlebih dahulu');
                            return;
                        }

                        if (!jml) {
                            showToast('validasi', 'Jumlah barang wajib diisi');
                            return;
                        }

                        if (!harga_input || isNaN(harga_input)) {
                            showToast('validasi', 'Harga tidak valid');
                            return;
                        }

                        if (keranjang.find(x => x.kode_barang === kode_barang)) {
                            showToast('validasi', 'Barang sudah ada di daftar');
                            return;
                        }

                        let tarif = 0.11;
                        let harga = 0; // harga final (disimpan ke DB)
                        let harga_dpp = 0; // harga sebelum PPN
                        let ppn = 0;

                        if (is_ppn) {
                            // user input = BELUM PPN
                            harga_dpp = harga_input;
                            ppn = harga_input * tarif;
                            harga = harga_input + ppn;
                        } else {
                            // user input = SUDAH PPN
                            harga = harga_input;
                            harga_dpp = harga_input / (1 + tarif);
                            ppn = harga - harga_dpp;
                        }

                        // pembulatan
                        harga = Math.round(harga);
                        harga_dpp = Math.round(harga_dpp);
                        ppn = Math.round(ppn);

                        let subtotal = jml * harga;

                        keranjang.push({
                            kode_barang,
                            nama_barang,
                            jml_brg_kontrak: jml,
                            harga: harga, // ✅ final
                            harga_dpp: harga_dpp, // ✅ sebelum PPN
                            ppn: ppn, // optional (buat tampilan)
                            subtotal,
                            no_faktur
                        });

                        renderKeranjang();
                        showToast('successTambahBarang', nama_barang + " berhasil ditambahkan");
                        resetInputBarang();
                    }

                    function resetInputBarang() {

                        $('#kode_barang').val(null).trigger('change');
                        $('#kode_barang').select2('open');

                        $('#jml_brg_kontrak').val('');
                        $('#formatted_jml_brg_kontrak').val('');
                        $('#harga').val('');
                        $('#formatted_harga').val('');
                        $('#ppn').val('');

                    }

                    function renderKeranjang() {

                        let tbody = $('#keranjang_kontrak');
                        tbody.empty();

                        keranjang.forEach((barang, index) => {

                            let harga_dpp = (barang.harga_dpp || 0).toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });

                            let ppn = (barang.ppn || 0).toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });

                            let harga = (barang.harga || 0).toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });

                            let subtotal = (barang.subtotal || 0).toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });

                            tbody.append(`
                                        <tr>
                                            <td>${index+1}</td>
                                            <td>${barang.kode_barang}</td>
                                            <td>${barang.nama_barang}</td>
                                            <td>${barang.jml_brg_kontrak}</td>
                                            <td>${harga_dpp}</td>
                                            <td>${ppn}</td>
                                            <td>${harga}</td>
                                            <td>${subtotal}</td>
                                            <td>
                                                <button class="btn btn-danger btn-sm" onclick="hapusBarang(${index})">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    `);

                        });

                    }

                    function hapusBarang(index) {

                        keranjang.splice(index, 1);

                        renderKeranjang();

                        showToast('successhapusbarang', 'Barang berhasil dihapus');

                    }

                    function kirimFormulir() {

                        if (!$('#tgl_kontrak_awal').val()) {
                            showToast('validasi', 'Tanggal awal kontrak wajib diisi');
                            return false;
                        }

                        if (!$('#tgl_kontrak_akhir').val()) {
                            showToast('validasi', 'Tanggal akhir kontrak wajib diisi');
                            return false;
                        }

                        if (!$('#no_kontrak').val()) {
                            showToast('validasi', 'No kontrak wajib diisi');
                            return false;
                        }

                        if (!noKontrakValid) {
                            showToast('validasi', 'No kontrak sudah digunakan');
                            return false;
                        }

                        if (!$('#kode_anggaran').val()) {
                            showToast('validasi', 'Kode anggaran wajib diisi');
                            return false;
                        }

                        if (!$('#id_supplier').val()) {
                            showToast('validasi', 'Supplier wajib dipilih');
                            return false;
                        }

                        if (keranjang.length === 0) {
                            showToast('validasi', 'Minimal harus ada 1 barang');
                            return false;
                        }

                        injectHiddenInput();

                        document.querySelector("button[type='submit']").disabled = true;

                        $('#form_kontrak')[0].submit();

                        return false;

                    }

                    function injectHiddenInput() {

                        $('#form_kontrak input[name^="detail_kontrak"]').remove();

                        keranjang.forEach((barang, i) => {

                            $('#form_kontrak').append(`
                                                    <input type="hidden" name="detail_kontrak[${i}][kode_barang]" value="${barang.kode_barang}">
                                                    <input type="hidden" name="detail_kontrak[${i}][jml_brg_kontrak]" value="${barang.jml_brg_kontrak}">
                                                    
                                                    <input type="hidden" name="detail_kontrak[${i}][harga]" value="${barang.harga}"> 
                                                    <input type="hidden" name="detail_kontrak[${i}][harga_dpp]" value="${barang.harga_dpp}">
                                                    <input type="hidden" name="detail_kontrak[${i}][ppn]" value="${barang.ppn}">

                                                    <input type="hidden" name="detail_kontrak[${i}][no_faktur]" value="${barang.no_faktur}">
                                                `);

                        });

                    }
                </script>
                <!-- <script>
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

                    var noKontrakValid = false;

                    $('#no_kontrak').on('blur', function() {

                        var no_kontrak = $(this).val();

                        if (no_kontrak === '') {
                            return;
                        }

                        $.ajax({
                            url: "<?php echo base_url('kontrak/cek_no_kontrak_ajax'); ?>",
                            type: "POST",
                            data: {
                                no_kontrak: no_kontrak
                            },
                            dataType: "json",
                            success: function(response) {

                                if (response.status === 'exist') {

                                    noKontrakValid = false;

                                    document.querySelector('#validasi .toast-body').textContent =
                                        "No Kontrak sudah ada, silakan gunakan nomor lain!";

                                    var toast = new bootstrap.Toast(document.getElementById('validasi'));
                                    toast.show();

                                    $('#no_kontrak').addClass('is-invalid');

                                } else {

                                    noKontrakValid = true;

                                    $('#no_kontrak').removeClass('is-invalid').addClass('is-valid');

                                }

                            }
                        });

                    });

                    $('#no_kontrak').on('keyup', function() {
                        noKontrakValid = false;
                    });
                    $(document).ready(function() {
                        $('.js-example-responsive').select2({
                            focusOnOpen: true
                        });

                        $('#kode_barang').select2({
                            placeholder: 'Ketik nama atau kode barang',
                            ajax: {
                                url: '<?php echo base_url('kontrak/search_barang'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.results
                                    };
                                },
                                cache: true
                            },
                            minimumInputLength: 2
                        });

                        $('#kode_barang').on('select2:open', function() {
                            setTimeout(function() {
                                document.querySelector('.select2-container--open .select2-search__field').focus();
                            }, 0);
                        });

                        $('#kode_barang').on('click', function() {
                            $(this).select2('open');
                        });

                        $('#id_supplier').select2({
                            placeholder: 'Ketik nama supplier',
                            ajax: {
                                url: '<?php echo base_url('kontrak/search_supplier'); ?>',
                                dataType: 'json',
                                delay: 250,
                                data: function(params) {
                                    return {
                                        q: params.term
                                    };
                                },
                                processResults: function(data) {
                                    return {
                                        results: data.results
                                    };
                                },
                                cache: true
                            },
                            minimumInputLength: 2
                        });
                    });

                    var nomor = 1;
                    var keranjang = [];

                    function tambahBarang() {
                        var kode_barang = document.getElementById("kode_barang").value;
                        var tgl_kontrak_awal = document.getElementById("tgl_kontrak_awal").value;
                        var tgl_kontrak_akhir = document.getElementById("tgl_kontrak_akhir").value;
                        var nama_barang = document.getElementById("kode_barang").options[document.getElementById("kode_barang").selectedIndex].text;
                        var no_faktur = document.getElementById("no_faktur").value;
                        var jml_brg_kontrak = document.getElementById("jml_brg_kontrak").value;
                        var harga = parseFloat(document.getElementById("harga").value.replace(',', '.'));

                        if (kode_barang === "") {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon pilih barang terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }
                        if (jml_brg_kontrak === "") {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon isi jumlah pengadaan terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }
                        if (harga === "" || isNaN(harga)) {
                            document.querySelector('#validasi .toast-body').textContent = "Mohon isi harga barang terlebih dahulu!";
                            var toast = new bootstrap.Toast(document.getElementById('validasi'));
                            toast.show();
                            return;
                        }

                        var subtotal = jml_brg_kontrak * harga;
                        var barang = {
                            kode_barang: kode_barang,
                            tgl_kontrak_awal: tgl_kontrak_awal,
                            tgl_kontrak_akhir: tgl_kontrak_akhir,
                            nama_barang: nama_barang,
                            no_faktur: no_faktur,
                            jml_brg_kontrak: jml_brg_kontrak,
                            harga: harga,
                            subtotal: subtotal
                        };

                        keranjang.push(barang);

                        renderTabelKeranjang();

                        var successToastMessage = nama_barang + " sebanyak " + jml_brg_kontrak + " berhasil ditambahkan";
                        document.querySelector('#successTambahBarang .toast-body').textContent = successToastMessage;
                        var successToast = new bootstrap.Toast(document.getElementById('successTambahBarang'));
                        successToast.show();

                        $('#kode_barang').val(null).trigger('change');
                        document.getElementById("jml_brg_kontrak").value = '';
                        document.getElementById("formatted_jml_brg_kontrak").value = '';
                        document.getElementById("harga").value = '';
                        document.getElementById("formatted_harga").value = '';
                        $('#kode_barang').select2('open');

                        nomor++;
                    }


                    function renderTabelKeranjang() {
                        var tbody = document.getElementById("keranjang_kontrak");
                        tbody.innerHTML = "";

                        keranjang.forEach(function(barang, index) {
                            var formattedHarga = barang.harga.toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });
                            var formattedTotalHarga = barang.subtotal.toLocaleString('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            });

                            var row = "<tr>" +
                                "<td class='form-label'>" + (index + 1) + "</td>" +
                                "<td class='form-label'>" + barang.kode_barang + "</td>" +
                                "<td class='form-label'>" + barang.nama_barang + "</td>" +
                                "<td class='form-label'>" + barang.jml_brg_kontrak + "</td>" +
                                "<td class='form-label'>" + formattedHarga + "</td>" +
                                "<td class='form-label'>" + formattedTotalHarga + "</td>" +
                                "<td><button type='button' class='btn btn-danger' onclick='hapusBarang(" + index + ")'>Hapus</button></td>" +
                                "</tr>";

                            tbody.innerHTML += row;
                        });
                    }

                    function hapusBarang(index) {
                        keranjang.splice(index, 1);
                        renderTabelKeranjang();

                        var successToastMessage = "Berhasil menghapus barang!";
                        document.querySelector('#successhapusbarang .toast-body').textContent = successToastMessage;
                        var successToast = new bootstrap.Toast(document.getElementById('successhapusbarang'));
                        successToast.show();
                    }


                    // function kirimFormulir() {

                    //     // validasi keranjang
                    //     if (keranjang.length === 0) {
                    //         var toast = new bootstrap.Toast(document.getElementById('errorToast'));
                    //         toast.show();
                    //         return false;
                    //     }

                    //     // validasi no kontrak
                    //     if (!noKontrakValid) {

                    //         document.querySelector('#validasi .toast-body').textContent =
                    //             "No Kontrak belum valid atau sudah digunakan!";

                    //         var toast = new bootstrap.Toast(document.getElementById('validasi'));
                    //         toast.show();

                    //         return false;
                    //     }
                    //     document.querySelector("button[type='submit']").disabled = true;

                    //     // progress bar
                    //     var progressBar = document.createElement("div");
                    //     progressBar.className = "progress";

                    //     var progress = document.createElement("div");
                    //     progress.className = "progress-bar progress-bar-striped progress-bar-animated bg-success";
                    //     progress.role = "progressbar";
                    //     progress.style.width = "0%";

                    //     progressBar.appendChild(progress);
                    //     document.getElementById("form_kontrak").appendChild(progressBar);


                    //     var progressValue = 0;
                    //     var interval = setInterval(function() {
                    //         if (progressValue >= 100) {
                    //             clearInterval(interval);
                    //         } else {
                    //             progressValue += 10;
                    //             progress.style.width = progressValue + "%";
                    //         }
                    //     }, 100);


                    //     // inject hidden input
                    //     for (var i = 0; i < keranjang.length; i++) {

                    //         var barang = keranjang[i];

                    //         var inputKodeBarang = document.createElement("input");
                    //         inputKodeBarang.type = "hidden";
                    //         inputKodeBarang.name = "detail_kontrak[" + i + "][kode_barang]";
                    //         inputKodeBarang.value = barang.kode_barang;
                    //         form_kontrak.appendChild(inputKodeBarang);

                    //         var inputNamaBarang = document.createElement("input");
                    //         inputNamaBarang.type = "hidden";
                    //         inputNamaBarang.name = "detail_kontrak[" + i + "][nama_barang]";
                    //         inputNamaBarang.value = barang.nama_barang;
                    //         form_kontrak.appendChild(inputNamaBarang);

                    //         var inputJmlBrgKontrak = document.createElement("input");
                    //         inputJmlBrgKontrak.type = "hidden";
                    //         inputJmlBrgKontrak.name = "detail_kontrak[" + i + "][jml_brg_kontrak]";
                    //         inputJmlBrgKontrak.value = barang.jml_brg_kontrak;
                    //         form_kontrak.appendChild(inputJmlBrgKontrak);

                    //         var inputHarga = document.createElement("input");
                    //         inputHarga.type = "hidden";
                    //         inputHarga.name = "detail_kontrak[" + i + "][harga]";
                    //         inputHarga.value = barang.harga;
                    //         form_kontrak.appendChild(inputHarga);

                    //         var inputNoFaktur = document.createElement("input");
                    //         inputNoFaktur.type = "hidden";
                    //         inputNoFaktur.name = "detail_kontrak[" + i + "][no_faktur]";
                    //         inputNoFaktur.value = barang.no_faktur;
                    //         form_kontrak.appendChild(inputNoFaktur);
                    //     }


                    //     setTimeout(function() {
                    //         document.getElementById("form_kontrak").submit();
                    //     }, 1000);

                    //     return false;
                    // }
                    function showToast(pesan) {

                        document.querySelector('#validasi .toast-body').textContent = pesan;

                        var toast = new bootstrap.Toast(document.getElementById('validasi'));
                        toast.show();
                    }

                    function kirimFormulir() {

                        var tgl_awal = $('#tgl_kontrak_awal').val();
                        var tgl_akhir = $('#tgl_kontrak_akhir').val();
                        var no_kontrak = $('#no_kontrak').val();
                        var kode_anggaran = $('#kode_anggaran').val();
                        var supplier = $('#id_supplier').val();

                        if (tgl_awal === '') {
                            showToast("Tanggal awal kontrak wajib diisi");
                            return false;
                        }

                        if (tgl_akhir === '') {
                            showToast("Tanggal akhir kontrak wajib diisi");
                            return false;
                        }

                        if (no_kontrak === '') {
                            showToast("No kontrak wajib diisi");
                            return false;
                        }

                        if (!noKontrakValid) {
                            showToast("No kontrak sudah digunakan");
                            return false;
                        }

                        if (kode_anggaran === '') {
                            showToast("Kode anggaran wajib diisi");
                            return false;
                        }

                        if (!supplier) {
                            showToast("Supplier wajib dipilih");
                            return false;
                        }

                        if (keranjang.length === 0) {
                            showToast("Minimal harus ada 1 barang");
                            return false;
                        }

                        lanjutSubmit();
                    }

                    function formatNumber(value) {
                        return new Intl.NumberFormat('id-ID').format(value);
                    }

                    function handleInput(event, hiddenInputId) {
                        const value = event.target.value.replace(/\D/g, '');
                        if (value) {
                            const formattedValue = formatNumber(value);
                            event.target.value = formattedValue;
                            document.getElementById(hiddenInputId).value = value;
                        } else {
                            event.target.value = '';
                            document.getElementById(hiddenInputId).value = '';
                        }
                    }

                    document.getElementById('formatted_jml_brg_kontrak').addEventListener('input', function(e) {
                        handleInput(e, 'jml_brg_kontrak');
                    });
                </script> -->
</body>
<?php $this->load->view("template/footer.php") ?>