<?php $this->load->view("template/head.php") ?>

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

                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="content-wrapper">
                        <div class="row">
                            <div class="col-xl">

                            </div>
                            <div class="card">
                                <h5 class="card-header"><strong>Konfirmasi Penerimaan Barang Unit <?php echo $this->session->userdata('unit_asal'); ?></strong></h5>
                                <div class="card-body">
                                    <ul class="nav nav-pills mb-3" role="tablist">
                                        <li class="nav-item">
                                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-home" aria-controls="navs-pills-top-home" aria-selected="true">
                                                <span>Belum Konfirmasi</span>
                                                </span>
                                            </button>
                                        </li>
                                        <li class="nav-item">
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                                                <span>Riwayat</span>
                                            </button>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                                            <div class="table-responsive text-nowrap">
                                                <table class="table table-hover" id="permintaanVerifTable">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan </th>
                                                            <th>Jumlah Permintaan</th>
                                                            <th>Cetak</th>
                                                            <th>Status||Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                                            <div class="table-responsive text">
                                                <table id="permintaanVerifTableRiwayat" class="table table-hover custom-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>ID Permintaan</th>
                                                            <th>Tanggal Permintaan </th>
                                                            <th>Jumlah Permintaan</th>
                                                            <th>Cetak</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="modalVerifPermintaan" tabindex="-1" aria-labelledby="modalVerifPermintaanLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <form id="formVerifPermintaan" enctype="multipart/form-data" method="post">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalVerifPermintaanLabel">Konfirmasi Penerimaan Barang<td for="smallInput" class="form-label">
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-2">
                                                <div class="col-md-6">
                                                    <label class="form-label" for="id_permintaan">ID Permintaan</label>
                                                    <input type="text" class="form-control" id="id_permintaan" name="id_permintaan" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                                                    <input type="text" class="form-control" id="tgl_permintaan" name="tgl_permintaan" readonly>
                                                    <input type="text" class="form-control" id="tgl_verifikasi" name="tgl_verifikasi" hidden value="<?php echo date('Y-m-d H:i:s'); ?>">
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="table-responsive text-warp">
                                                        <table id="tableDetailPermintaan" class="table table-hover table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Kode Barang</th>
                                                                    <th>Nama Barang</th>
                                                                    <th>Stok Unit</th>
                                                                    <th>Jumlah Permintaan</th>
                                                                    <th>Jumlah Disetujui</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success" id="btnKonfirmBarang">Konfirmasi Terima</button>
                                            <button type="submit" class="btn btn-warning" id="btnCancelBarang">Kembalikan Ke Gudang</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-warning top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-warning"></i>
                        <div class="me-auto fw-semibold"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"></div>
                </div>
                <div id="successAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-success top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-success"></i>
                        <div class="me-auto fw-semibold"><i class="fa-solid fa-thumbs-up"></i></div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"></div>
                </div>
                <div id="errorAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-danger top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                    <div class="toast-header">
                        <i class="bx bxs-danger"></i>
                        <div class="me-auto fw-semibold"><i class="fa-solid fa-circle-exclamation"></i></div>
                        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body"></div>
                </div>

                <script>
                    $(document).ready(function() {
                        const BASE = '<?= base_url(); ?>';

                        const CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?? "" ?>';
                        const CSRF_HASH = '<?= $this->security->get_csrf_hash() ?? "" ?>';
                        const useCSRF = CSRF_NAME !== "" && CSRF_HASH !== "";

                        const langID = {
                            sProcessing: "Memproses...",
                            sLengthMenu: "Tampilkan _MENU_ data",
                            sZeroRecords: "Tidak ada data",
                            sInfo: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                            sInfoEmpty: "Menampilkan 0–0 dari 0 data",
                            sInfoFiltered: "(disaring dari _MAX_ data)",
                            sSearch: "Cari:",
                            oPaginate: {
                                sFirst: "Pertama",
                                sPrevious: "Sebelum",
                                sNext: "Berikut",
                                sLast: "Terakhir"
                            }
                        };

                        const colNo = {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
                        };

                        const dtBelum = $('#permintaanVerifTable').DataTable({
                            processing: true,
                            serverSide: true,
                            deferRender: true,
                            responsive: true,
                            stateSave: true,
                            searchDelay: 400,
                            autoWidth: false,
                            pageLength: 25,
                            lengthMenu: [10, 25, 50, 100],
                            language: langID,
                            ajax: {
                                url: BASE + 'permintaan/getDataPermintaanUnitKonfirm',
                                type: 'POST',
                                data: function(d) {
                                    if (useCSRF) d[CSRF_NAME] = CSRF_HASH;
                                },
                                dataSrc: function(json) {
                                    if (json && typeof json.recordsFiltered !== 'undefined') {
                                        $('#badgeBelumProses').text(json.recordsFiltered);
                                    }
                                    return json.data || [];
                                },
                                error: function(xhr, status, err) {
                                    console.error('DT Belum Error:', status, err);
                                }
                            },
                            columns: [
                                colNo,
                                {
                                    data: 'view',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'tgl_permintaan'
                                },
                                {
                                    data: 'jumlah_permintaan'
                                },
                                {
                                    data: 'aksi',
                                    orderable: false,
                                    searchable: false
                                },
                                {
                                    data: 'status',
                                    orderable: false,
                                    searchable: false
                                }
                            ],
                            order: [
                                [2, 'desc']
                            ],
                            columnDefs: [{
                                targets: '_all',
                                defaultContent: '-'
                            }]
                        });

                        let dtRiwayat = null;

                        function initRiwayat() {
                            if (dtRiwayat) return;
                            dtRiwayat = $('#permintaanVerifTableRiwayat').DataTable({
                                processing: true,
                                serverSide: true,
                                deferRender: true,
                                responsive: true,
                                stateSave: true,
                                searchDelay: 400,
                                autoWidth: false,
                                pageLength: 25,
                                lengthMenu: [10, 25, 50, 100],
                                language: langID,
                                ajax: {
                                    url: BASE + 'permintaan/getDataPermintaanUnitKonfirmRiwayat',
                                    type: 'POST',
                                    data: function(d) {
                                        if (useCSRF) d[CSRF_NAME] = CSRF_HASH;
                                    },
                                    dataSrc: function(json) {
                                        if (json && typeof json.recordsFiltered !== 'undefined') {
                                            $('#badgeSudahProses').text(json.recordsFiltered);
                                        }
                                        return json.data || [];
                                    },
                                    error: function(xhr, status, err) {
                                        console.error('DT Riwayat Error:', status, err);
                                    }
                                },
                                columns: [
                                    colNo,
                                    {
                                        data: 'view',
                                        orderable: false,
                                        searchable: false
                                    },
                                    {
                                        data: 'tgl_permintaan'
                                    },
                                    {
                                        data: 'jumlah_permintaan'
                                    },
                                    {
                                        data: 'aksi',
                                        orderable: false,
                                        searchable: false
                                    },
                                    {
                                        data: 'status',
                                        orderable: false,
                                        searchable: false
                                    }
                                ],
                                order: [
                                    [2, 'desc']
                                ],
                                columnDefs: [{
                                    targets: '_all',
                                    defaultContent: '-'
                                }]
                            });
                        }

                        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                            const target = $(e.target).data('bsTarget');
                            if (target === '#navs-pills-top-profile') initRiwayat();
                            $.fn.dataTable.tables({
                                    visible: true,
                                    api: true
                                })
                                .columns.adjust().responsive.recalc();
                        });




                    });
                    document.addEventListener('DOMContentLoaded', function() {
                        var errorToast = document.getElementById('errorToast');
                        var successToast = document.getElementById('successToast');
                        var warningToast = document.getElementById('warningToast');
                        if (errorToast) {
                            var toast = new bootstrap.Toast(errorToast);
                            toast.show();
                        }
                        if (successToast) {
                            var toast = new bootstrap.Toast(successToast);
                            toast.show();
                        }
                        if (warningToast) {
                            var toast = new bootstrap.Toast(warningToast);
                        }
                    });
                    let daftarPermintaan = [];
                    let daftarHapus = [];

                    function viewPermintaanVerif(id_permintaan) {
                        daftarPermintaan = [];
                        daftarHapus = [];

                        $('#tableDetailPermintaan tbody').empty();
                        $.ajax({
                            url: '<?= base_url("permintaan/viewVerifPermintaan") ?>',
                            type: 'POST',
                            data: {
                                id_permintaan: id_permintaan
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#formVerifPermintaan')[0].reset();
                                $('#modalVerifPermintaan').modal('show');
                                var currentDate = new Date().toISOString().split('T')[0];
                                $('#id_permintaan').val(response.detail_permintaan.id_permintaan);
                                $('#tgl_permintaan').val(response.detail_permintaan.tgl_permintaan);

                                $('#tableDetailPermintaan tbody').empty();

                                $.each(response.barang_permintaan, function(index, item) {
                                    var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>
                                  <strong>${item.kode_barang}</strong>
                                  <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
                                  <input type="hidden" name="no_batch[]" class="form-control no_batch" value="${item.no_batch}">
                                </td>
                                <td>${item.nama_barang}</td>
                                <td>${item.stok_unit}</td>
                                <td>${item.jumlah_permintaan}
                                  <input type="hidden" name="jumlah_permintaan[]" class="form-control jumlah_permintaan" value="${item.jumlah_permintaan}">
                                </td>
                                <td>${item.jumlah_disetujui}
                                  <input type="hidden" name="jumlah_disetujui[]" class="form-control jumlah_disetujui" value="${item.jumlah_disetujui}">
                                </td>
                              </tr>
                            `;
                                    $('#tableDetailPermintaan tbody').append(row);
                                });
                            }
                        });
                    }

                    function hapusBarang(id, el) {
                        if (confirm("Yakin ingin menghapus barang ini dari daftar permintaan?")) {
                            daftarHapus.push(id);
                            $(el).closest('tr').remove();
                        }
                    }
                    let isSubmittingKonfirm = false;

                    function buildMessageHTML(res) {
                        let html = (res && res.message) ? String(res.message) : 'Terjadi kesalahan';
                        const alreadyHasList = /<li>/i.test(html);

                        if (Array.isArray(res?.items) && res.items.length && !alreadyHasList) {
                            // dedup by nama_barang + tgl_pengadaan
                            const seen = new Set();
                            const rows = [];
                            for (const x of res.items) {
                                const key = `${x.nama_barang}__${x.tgl_pengadaan || ''}`;
                                if (seen.has(key)) continue;
                                seen.add(key);
                                const tgl = x.tgl_pengadaan ? ` <small>(tgl_pengadaan: ${x.tgl_pengadaan})</small>` : '';
                                rows.push(`<li><strong>${x.nama_barang}</strong>${tgl} — Stok gudang tidak cukup, harap kembalikan ke gudang</li>`);
                            }
                            if (rows.length) {
                                html += `<ul class="mb-0 ps-3">${rows.join('')}</ul>`;
                            }
                        }
                        return html;
                    }


                    $('#btnKonfirmBarang').off('click').on('click', function(e) {
                        e.preventDefault();
                        if (isSubmittingKonfirm) return;
                        isSubmittingKonfirm = true;

                        const $btn = $(this);
                        const originalHtml = $btn.html();

                        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');
                        $('#formVerifPermintaan :input').prop('disabled', true);

                        const keranjang_pengeluaran = [];
                        $('#tableDetailPermintaan tbody tr').each(function() {
                            keranjang_pengeluaran.push({
                                kode_barang: $(this).find('input[name="kode_barang[]"]').val(),
                                jumlahPermintaan: $(this).find('input[name="jumlah_permintaan[]"]').val(),
                                jumlahDisetujui: $(this).find('input[name="jumlah_disetujui[]"]').val()
                            });
                        });

                        $.ajax({
                            url: '<?= base_url("pengeluaran/konfirmPermintaanUnit") ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                id_permintaan: $('#id_permintaan').val(),
                                tgl_konfirmasi: $('#tgl_verifikasi').val(),
                                keranjang_pengeluaran: JSON.stringify(keranjang_pengeluaran)
                            },
                            success: function(res) {
                                if (res.status === true) {
                                    showSuccessToast(res.message || 'Permintaan berhasil diverifikasi!');
                                    $('#modalVerifPermintaan').modal('hide');
                                    $('#formVerifPermintaan')[0].reset();
                                    $('#tableDetailPermintaan tbody').empty();
                                    $('#permintaanVerifTable').DataTable().ajax.reload(null, false);
                                } else {
                                    // status=false tapi HTTP 200 (jarang), tetap render sekali
                                    showErrorToast(buildMessageHTML(res));
                                }
                            },
                            error: function(xhr) {
                                let res;
                                try {
                                    res = JSON.parse(xhr.responseText);
                                } catch {
                                    res = {
                                        message: 'Terjadi kesalahan saat verifikasi!'
                                    };
                                }
                                showErrorToast(buildMessageHTML(res));
                            },
                            complete: function() {
                                isSubmittingKonfirm = false;
                                $btn.prop('disabled', false).html(originalHtml);
                                $('#formVerifPermintaan :input').prop('disabled', false);
                            }
                        });
                    });


                    $('#btnCancelBarang').off('click').on('click', function(e) {
                        e.preventDefault();

                        // let jumlahPermintaan = [];
                        // let kodeBarang = [];
                        // let jumlahDisetujui = [];
                        let keranjang_pengeluaran = [];

                        $('#tableDetailPermintaan tbody tr').each(function(index) {
                            const inputJumlah = $(this).find('input[name="jumlah_permintaan[]"]');
                            const inputDisetujui = $(this).find('input[name="jumlah_disetujui[]"]');
                            const inputKode = $(this).find('input[name="kode_barang[]"]');

                            // jumlahPermintaan.push(inputJumlah.val());
                            // jumlahDisetujui.push(inputDisetujui.val());
                            // kodeBarang.push(inputKode.val());

                            keranjang_pengeluaran.push({
                                kode_barang: inputKode.val(),
                                jumlahPermintaan: inputJumlah.val(),
                                jumlahDisetujui: inputDisetujui.val()
                            });
                        });

                        let id_permintaan = $('#id_permintaan').val();
                        let tgl_konfirmasi = $('#tgl_verifikasi').val();

                        $.ajax({
                            url: '<?= base_url("pengeluaran/updateCancelPermintaan") ?>',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                id_permintaan: id_permintaan,
                                tgl_konfirmasi: tgl_konfirmasi,
                                keranjang_pengeluaran: JSON.stringify(keranjang_pengeluaran)
                                // jumlahPermintaan: jumlahPermintaan,
                                // jumlahDisetujui: jumlahDisetujui,
                                // kode_barang: kodeBarang,
                            },
                            success: function(response) {
                                if (response.status === true) {
                                    showSuccessToast('Permintaan dikembalikan ke Gudang Rumah Tangga!');
                                    $('#modalVerifPermintaan').modal('hide');
                                    $('#formVerifPermintaan')[0].reset();
                                    $('#tableDetailPermintaan tbody').empty();
                                    dtBelum.ajax.reload(null, false);
                                } else {
                                    showErrorToast(response.message || 'Gagal melakukan verifikasi!');
                                }
                            },
                            error: function() {
                                showErrorToast('Terjadi kesalahan saat verifikasi!');
                            }
                        });
                    });




                    function showWarningToast(message) {
                        if (!message) return;
                        var warningToast = $('#warningToast');
                        warningToast.find('.toast-body').text(message);
                        var toast = new bootstrap.Toast(warningToast[0]);
                        toast.show();
                    }

                    function showSuccessToast(message) {
                        if (!message) return;
                        var warningToast = $('#successAlertToast');
                        warningToast.find('.toast-body').text(message);
                        var toast = new bootstrap.Toast(warningToast[0]);
                        toast.show();
                    }

                    function showErrorToast(messages) {
                        if (!messages || messages.length === 0) return;

                        var warningToast = $('#errorAlertToast');

                        var htmlMessage = Array.isArray(messages) ? messages.join('<br>') : messages;

                        warningToast.find('.toast-body').html(htmlMessage); // pakai .html agar <br> diproses
                        var toast = new bootstrap.Toast(warningToast[0]);
                        toast.show();
                    }
                </script>

                <?php $this->load->view("template/footer.php") ?>