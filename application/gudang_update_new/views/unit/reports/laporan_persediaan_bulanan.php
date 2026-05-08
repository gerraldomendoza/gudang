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
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Cetak Laporan Persediaan Barang Unit</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="form_laporan" method="post">
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl">Tanggal</label>
                                                <div class="col-sm-3">
                                                    <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" />
                                                </div>
                                                <div class="col-sm-3">
                                                    <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" />
                                                </div>
                                            </div>
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">
                                                    <button type="submit" class="btn btn-primary" value="Submit">Cetak Laporan</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <?php if ($this->session->flashdata('error')) : ?>
                        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                            <div class="toast-header">
                                <i class='bx bxs-error-alt'> </i>
                                <div class="me-auto fw-semibold"> Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('success')) : ?>
                        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                            <div class="toast-header">
                                <i class="bx bx-bell me-2"></i>
                                <div class="me-auto fw-semibold">Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                        </div>
                    <?php endif; ?>
                    <script>
                        // helper format tanggal → "1 Agu 2025"
                        function fmtDateShort(iso) {
                            if (!iso) return '';
                            const d = new Date(iso);
                            return d.toLocaleDateString('id-ID', {
                                day: 'numeric',
                                month: 'short',
                                year: 'numeric'
                            });
                        }

                        // helper bulan → "Agustus 2025"
                        function monthName(iso) {
                            if (!iso) return '';
                            const d = new Date(iso);
                            return d.toLocaleDateString('id-ID', {
                                month: 'long',
                                year: 'numeric'
                            });
                        }

                        // helper angka ribuan
                        function nf(x) {
                            const n = Number(x || 0);
                            return new Intl.NumberFormat('id-ID').format(n);
                        }

                        // pastikan container ada
                        function ensureContainer() {
                            if (!document.getElementById('resultLaporan')) {
                                const wrap = document.createElement('div');
                                wrap.id = 'resultLaporan';
                                document.getElementById('form_laporan').insertAdjacentElement('afterend', wrap);
                            }
                        }

                        $(document).ready(function() {
                            ensureContainer();

                            let dtLaporan = null;

                            $('#form_laporan').on('submit', function(e) {
                                e.preventDefault();

                                const $form = $(this);
                                const $btn = $(e.originalEvent?.submitter || $form.find('button[type=submit]'));
                                const html0 = $btn.html();

                                const tgl_awal = $('#tgl_awal').val();
                                const tgl_akhir = $('#tgl_akhir').val();

                                if (!tgl_awal || !tgl_akhir) {
                                    window.showErrorToast ? showErrorToast('Tanggal awal & akhir wajib diisi') : alert('Tanggal wajib diisi');
                                    return;
                                }
                                if (tgl_awal > tgl_akhir) {
                                    window.showErrorToast ? showErrorToast('Tanggal awal tidak boleh melebihi tanggal akhir') : alert('Range tanggal salah');
                                    return;
                                }

                                // label kolom (pakai nama bulan kalau dalam 1 bulan, kalau beda bulan tampil "Periode")
                                const sameMonth = (new Date(tgl_awal).getMonth() === new Date(tgl_akhir).getMonth() &&
                                    new Date(tgl_awal).getFullYear() === new Date(tgl_akhir).getFullYear());
                                const labelPeriode = sameMonth ? monthName(tgl_awal) : (`${fmtDateShort(tgl_awal)} – ${fmtDateShort(tgl_akhir)}`);

                                // ambil payload dulu biar aman kalau nanti ada disable
                                const payload = $form.serialize();

                                // UI: disable tombol + hint spinner
                                $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Memproses...');
                                $form.find(':input:not(:hidden)').prop('disabled', true);

                                $.ajax({
                                        url: '<?= base_url("unit/laporan/laporan_persediaan") ?>', // endpoint controller (di bawah)
                                        type: 'POST',
                                        dataType: 'json',
                                        data: payload
                                    })
                                    .done(function(res) {
                                        if (!res || !Array.isArray(res.data)) {
                                            window.showErrorToast ? showErrorToast('Respons server tidak valid') : alert('Data tidak valid');
                                            return;
                                        }

                                        // build table HTML
                                        const tableId = 'tableLaporanPersediaan';
                                        const html = `
        <div class="card mt-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Laporan Persediaan (${labelPeriode})</h5>
            <div>
              <button id="btnPrintLap" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-print me-1"></i>Print</button>
            </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table id="${tableId}" class="table table-striped table-bordered w-100">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>STN</th>
                    <th>Barang Masuk ${sameMonth ? labelPeriode : ''}</th>
                    <th>Barang Keluar ${sameMonth ? labelPeriode : ''}</th>
                    <th>Sisa Akhir ${sameMonth ? labelPeriode : ''}</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>`;

                                        $('#resultLaporan').html(html);

                                        // isi tbody cepat tanpa DataTables dulu
                                        const rows = res.data.map((r, i) => `
        <tr>
          <td>${i+1}</td>
          <td>${r.nama_barang || '-'}</td>
          <td>${r.stn || ''}</td>
          <td class="text-end">${nf(r.barang_masuk)}</td>
          <td class="text-end">${nf(r.barang_keluar)}</td>
          <td class="text-end">${nf(r.sisa_akhir)}</td>
        </tr>
      `).join('');
                                        $(`#${tableId} tbody`).html(rows);

                                        // inisialisasi DataTables (jika tersedia)
                                        if ($.fn.DataTable) {
                                            if (dtLaporan) {
                                                dtLaporan.destroy();
                                            }
                                            let buttonsCfg = [];
                                            if ($.fn.dataTable.Buttons) {
                                                buttonsCfg = ['copy', 'excel', 'pdf', 'print'];
                                            }
                                            dtLaporan = $(`#${tableId}`).DataTable({
                                                paging: true,
                                                searching: true,
                                                ordering: true,
                                                responsive: true,
                                                dom: buttonsCfg.length ? 'Bfrtip' : 'frtip',
                                                buttons: buttonsCfg,
                                                columnDefs: [{
                                                        targets: [3, 4, 5],
                                                        className: 'text-end'
                                                    },
                                                    {
                                                        targets: 0,
                                                        width: 48
                                                    }
                                                ]
                                            });
                                        }

                                        // tombol print (print area card)
                                        $('#btnPrintLap').on('click', function() {
                                            const content = $('.card').first().prop('outerHTML');
                                            const w = window.open('', '_blank');
                                            w.document.write(`
          <html>
            <head>
              <title>Laporan Persediaan</title>
              <meta charset="utf-8">
              <style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #333; padding: 6px; }
                th { background: #eee; }
                .text-end { text-align: right; }
                h5 { margin: 0 0 10px 0; }
              </style>
            </head>
            <body>${content}</body>
          </html>`);
                                            w.document.close();
                                            w.focus();
                                            w.print();
                                            w.close();
                                        });

                                        window.showSuccessToast ? showSuccessToast('Laporan berhasil dibuat') : null;
                                    })
                                    .fail(function(xhr) {
                                        console.error('AJAX error:', xhr.status, xhr.statusText, xhr.responseText);
                                        window.showErrorToast ? showErrorToast('Gagal mengambil data (' + xhr.status + ')') : alert('Gagal mengambil data');
                                    })
                                    .always(function() {
                                        $btn.prop('disabled', false).html(html0);
                                        $form.find(':input').prop('disabled', false);
                                    });
                            });
                        });
                    </script>
</body>
<?php $this->load->view("template/footer.php") ?>