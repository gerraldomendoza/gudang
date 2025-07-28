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
                                        <form id="form_kontrak" action="<?php echo base_url('kontrak/store'); ?>" method="post" onsubmit="kirimFormulir()">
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
                                                    <input type="text" class="form-control" id="harga" name="harga" placeholder="Harga Satuan Sesuai Kontrak" />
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
                                                                <th for="smallInput" class="form-label">Harga Satuan</th>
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


                    function kirimFormulir() {
                        if (keranjang.length === 0) {
                            console.log("Keranjang kosong. Menampilkan pesan kesalahan.");
                            var toast = new bootstrap.Toast(document.getElementById('errorToast'));
                            toast.show();
                            return false;
                        }

                        var progressBar = document.createElement("div");
                        progressBar.className = "progress";
                        var progress = document.createElement("div");
                        progress.className = "progress-bar progress-bar-striped progress-bar-animated bg-success";
                        progress.role = "progressbar";
                        progress.style.width = "0%";
                        progress.ariaValueNow = "0";
                        progress.ariaValueMin = "0";
                        progress.ariaValueMax = "100";
                        progressBar.appendChild(progress);
                        document.getElementById("form_kontrak").appendChild(progressBar);

                        var progressValue = 0;
                        var interval = setInterval(function() {
                            if (progressValue >= 100) {
                                clearInterval(interval);
                            } else {
                                progressValue += 10;
                                progress.style.width = progressValue + "%";
                                progress.ariaValueNow = progressValue;
                            }
                        }, 100);

                        for (var i = 0; i < keranjang.length; i++) {
                            var barang = keranjang[i];
                            var inputKodeBarang = document.createElement("input");
                            inputKodeBarang.type = "hidden";
                            inputKodeBarang.name = "detail_kontrak[" + i + "][kode_barang]";
                            inputKodeBarang.value = barang.kode_barang;
                            document.getElementById("form_kontrak").appendChild(inputKodeBarang);

                            var inputNamaBarang = document.createElement("input");
                            inputNamaBarang.type = "hidden";
                            inputNamaBarang.name = "detail_kontrak[" + i + "][nama_barang]";
                            inputNamaBarang.value = barang.nama_barang;
                            document.getElementById("form_kontrak").appendChild(inputNamaBarang);

                            var inputJmlBrgKontrak = document.createElement("input");
                            inputJmlBrgKontrak.type = "hidden";
                            inputJmlBrgKontrak.name = "detail_kontrak[" + i + "][jml_brg_kontrak]";
                            inputJmlBrgKontrak.value = barang.jml_brg_kontrak;
                            document.getElementById("form_kontrak").appendChild(inputJmlBrgKontrak);

                            var inputHarga = document.createElement("input");
                            inputHarga.type = "hidden";
                            inputHarga.name = "detail_kontrak[" + i + "][harga]";
                            inputHarga.value = barang.harga;
                            document.getElementById("form_kontrak").appendChild(inputHarga);

                            var inputNoFaktur = document.createElement("input");
                            inputNoFaktur.type = "hidden";
                            inputNoFaktur.name = "detail_kontrak[" + i + "][no_faktur]";
                            inputNoFaktur.value = barang.no_faktur;
                            document.getElementById("form_kontrak").appendChild(inputNoFaktur);
                        }

                        setTimeout(function() {
                            document.getElementById("form_kontrak").submit();
                        }, 1000);

                        return false;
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
                </script>
</body>
<?php $this->load->view("template/footer.php") ?>