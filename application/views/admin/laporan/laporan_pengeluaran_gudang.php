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
            <div class="row">
              <div class="col-xxl">
                <div class="card mb-4">

                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">
                      <i class="bx bxs-archive-out me-2 text-primary"></i>Laporan Pengeluaran Gudang Utama ke Unit
                    </h5>
                  </div>

                  <div class="card-body">
                    <form id="form_laporan" method="post">

                      <!-- TANGGAL LAPORAN (Format dd/mm/yyyy) -->
                      <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">
                          Tanggal Laporan <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-4">
                          <div class="input-group">
                            <input type="text" class="form-control date-input-dmy" id="tgl_awal" name="tgl_awal" value="<?= date('01/m/Y'); ?>" placeholder="dd/mm/yyyy" maxlength="10" autocomplete="off" required>
                            <span class="input-group-text cursor-pointer btn-picker" data-target="#tgl_awal_native" title="Pilih Tanggal">
                              <i class="bx bx-calendar"></i>
                            </span>
                            <input type="date" id="tgl_awal_native" style="position: absolute; width: 0; height: 0; opacity: 0; border: none; padding: 0; pointer-events: none;" value="<?= date('Y-m-01'); ?>" tabindex="-1">
                          </div>
                          <small class="text-muted">Format: dd/mm/yyyy</small>
                        </div>
                        <div class="col-sm-1 text-center fw-bold">s/d</div>
                        <div class="col-sm-4">
                          <div class="input-group">
                            <input type="text" class="form-control date-input-dmy" id="tgl_akhir" name="tgl_akhir" value="<?= date('d/m/Y'); ?>" placeholder="dd/mm/yyyy" maxlength="10" autocomplete="off" required>
                            <span class="input-group-text cursor-pointer btn-picker" data-target="#tgl_akhir_native" title="Pilih Tanggal">
                              <i class="bx bx-calendar"></i>
                            </span>
                            <input type="date" id="tgl_akhir_native" style="position: absolute; width: 0; height: 0; opacity: 0; border: none; padding: 0; pointer-events: none;" value="<?= date('Y-m-d'); ?>" tabindex="-1">
                          </div>
                          <small class="text-muted">Format: dd/mm/yyyy</small>
                        </div>
                      </div>

                      <!-- UNIT -->
                      <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Unit Tujuan</label>
                        <div class="col-sm-9">
                          <select class="form-select" id="id_unit" name="id_unit">
                            <option value="">Semua Unit</option>
                          </select>
                        </div>
                      </div>

                      <!-- ACTION BUTTONS -->
                      <div class="row mb-4">
                        <div class="col-sm-10 offset-sm-2 d-flex flex-wrap gap-2">
                          <button type="button" class="btn btn-primary" id="btn_tampilkan">
                            <i class="bx bx-search me-1"></i> Tampilkan Laporan
                          </button>
                          <button type="button" class="btn btn-outline-secondary" id="btn_cetak" disabled>
                            <i class="bx bx-printer me-1"></i> Cetak Laporan
                          </button>
                          <button type="button" class="btn btn-success" id="btn_export_excel" disabled>
                            <i class="bx bx-file me-1"></i> Export Excel
                          </button>
                        </div>
                      </div>

                    </form>

                    <hr class="my-4">

                    <!-- TABEL HASIL LAPORAN -->
                    <div class="table-responsive">
                      <table class="table table-bordered table-striped table-hover w-100" id="table_pengeluaran_gudang">
                        <thead class="table-light">
                          <tr>
                            <th width="40" class="text-center">No</th>
                            <th width="90" class="text-center">Tanggal</th>
                            <th>No. Pengeluaran</th>
                            <th>No. Permintaan</th>
                            <th>Unit Tujuan</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th width="100">No. Batch</th>
                            <th width="70" class="text-end">Qty Keluar</th>
                            <th width="110" class="text-end">Harga Satuan</th>
                            <th width="120" class="text-end">Total Nilai</th>
                          </tr>
                        </thead>

                        <tbody>
                          <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                              Silakan tentukan periode tanggal dan klik tombol <strong>Tampilkan Laporan</strong>.
                            </td>
                          </tr>
                        </tbody>

                        <tfoot class="table-light fw-bold">
                          <tr>
                            <th colspan="8" class="text-end">TOTAL KESELURUHAN</th>
                            <th class="text-end" id="grand_total_qty">0</th>
                            <th></th>
                            <th class="text-end" id="grand_total_nilai">Rp 0</th>
                          </tr>
                        </tfoot>
                      </table>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- TOAST ALERTS -->
        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
          <div class="toast-header">
            <i class="bx bx-check me-2"></i>
            <div class="me-auto fw-semibold">Sukses</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"></div>
        </div>

        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
          <div class="toast-header">
            <i class="bx bxs-error-alt me-2"></i>
            <div class="me-auto fw-semibold">Pemberitahuan</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"></div>
        </div>

        <script>
          let tablePengeluaran = null;
          let currentReportData = [];

          $(document).ready(function() {
            loadUnitList();

            // Buka calendar popup saat icon kalender diklik
            $('.btn-picker').on('click', function() {
              const targetId = $(this).data('target');
              const nativeInput = $(targetId)[0];
              if (nativeInput) {
                if (typeof nativeInput.showPicker === 'function') {
                  nativeInput.showPicker();
                } else {
                  nativeInput.focus();
                  nativeInput.click();
                }
              }
            });

            // Sinkronisasi saat tanggal dipilih dari kalender popup ke input text dd/mm/yyyy
            $('#tgl_awal_native, #tgl_akhir_native').on('change', function() {
              const val = $(this).val(); // format: yyyy-mm-dd
              if (val) {
                const p = val.split('-');
                if (p.length === 3) {
                  $(this).closest('.input-group').find('.date-input-dmy').val(`${p[2]}/${p[1]}/${p[0]}`);
                }
              }
            });

            // Format otomatis dd/mm/yyyy saat diketik manual
            $('.date-input-dmy').on('input', function() {
              let val = $(this).val().replace(/\D/g, '');
              if (val.length > 8) val = val.substring(0, 8);
              if (val.length >= 4) {
                val = val.substring(0, 2) + '/' + val.substring(2, 4) + '/' + val.substring(4);
              } else if (val.length >= 2) {
                val = val.substring(0, 2) + '/' + val.substring(2);
              }
              $(this).val(val);

              const p = val.split('/');
              if (p.length === 3 && p[2].length === 4) {
                const nativeEl = $(this).closest('.input-group').find('input[type="date"]')[0];
                if (nativeEl) {
                  nativeEl.value = `${p[2]}-${p[1].padStart(2, '0')}-${p[0].padStart(2, '0')}`;
                }
              }
            });

            $('#btn_tampilkan').on('click', function() {
              loadDataPengeluaran();
            });

            $('#btn_cetak').on('click', function() {
              cetakLaporan();
            });

            $('#btn_export_excel').on('click', function() {
              exportExcel();
            });
          });

          function toYmd(dateStr) {
            if (!dateStr) return '';
            const p = dateStr.trim().split('/');
            if (p.length === 3) {
              return `${p[2]}-${p[1].padStart(2, '0')}-${p[0].padStart(2, '0')}`;
            }
            return dateStr;
          }

          function showToast(type, message) {
            const toastEl = type === 'success' ? $('#successToast') : $('#errorToast');
            toastEl.find('.toast-body').text(message);
            const toast = new bootstrap.Toast(toastEl[0]);
            toast.show();
          }

          function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
              style: 'currency',
              currency: 'IDR',
              minimumFractionDigits: 0,
              maximumFractionDigits: 2
            }).format(number);
          }

          function formatNumber(number) {
            return new Intl.NumberFormat('id-ID').format(number);
          }

          function formatDate(dateString) {
            if (!dateString) return '-';
            const parts = dateString.split('-');
            if (parts.length === 3) {
              return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
            return dateString;
          }

          function loadUnitList() {
            $.ajax({
              url: '<?= base_url("report/getUnit") ?>',
              type: 'GET',
              dataType: 'JSON',
              beforeSend: function() {
                $('#id_unit').prop('disabled', true);
                $('#id_unit').html('<option value="">Memuat unit...</option>');
              },
              success: function(response) {
                let html = '<option value="">Semua Unit</option>';
                if (response && response.status && response.data) {
                  $.each(response.data, function(index, item) {
                    html += `<option value="${item.id}">${item.nama_unit}</option>`;
                  });
                }
                $('#id_unit').html(html).prop('disabled', false);
              },
              error: function() {
                // Fallback to laporan/getUnit
                $.ajax({
                  url: '<?= base_url("laporan/getUnit") ?>',
                  type: 'GET',
                  dataType: 'JSON',
                  success: function(res) {
                    let html = '<option value="">Semua Unit</option>';
                    if (res && res.results) {
                      $.each(res.results, function(index, item) {
                        html += `<option value="${item.id}">${item.text}</option>`;
                      });
                    }
                    $('#id_unit').html(html).prop('disabled', false);
                  },
                  error: function() {
                    $('#id_unit').html('<option value="">Semua Unit</option>').prop('disabled', false);
                  }
                });
              }
            });
          }

          function loadDataPengeluaran() {
            const id_unit  = $('#id_unit').val();
            const tgl_awal = toYmd($('#tgl_awal').val());
            const tgl_akhir = toYmd($('#tgl_akhir').val());

            if (!tgl_awal || !tgl_akhir) {
              showToast('error', 'Periode tanggal laporan harus diisi');
              return;
            }

            if (tgl_awal > tgl_akhir) {
              showToast('error', 'Tanggal awal tidak boleh lebih besar dari tanggal akhir');
              return;
            }

            $.ajax({
              url: '<?= base_url("laporan/getDataPengeluaranGudang") ?>',
              type: 'POST',
              dataType: 'JSON',
              data: {
                id_unit: id_unit,
                tgl_awal: tgl_awal,
                tgl_akhir: tgl_akhir
              },
              beforeSend: function() {
                $('#btn_tampilkan')
                  .prop('disabled', true)
                  .html('<span class="spinner-border spinner-border-sm me-1"></span> Memuat...');

                $('#btn_cetak').prop('disabled', true);
                $('#btn_export_excel').prop('disabled', true);

                if (tablePengeluaran !== null) {
                  tablePengeluaran.destroy();
                  tablePengeluaran = null;
                }

                $('#table_pengeluaran_gudang tbody').html(`
                  <tr>
                    <td colspan="11" class="text-center py-4">
                      <span class="spinner-border spinner-border-sm me-2"></span> Mengambil data pengeluaran...
                    </td>
                  </tr>
                `);

                $('#grand_total_qty').text('0');
                $('#grand_total_nilai').text('Rp 0');
              },
              success: function(response) {
                if (!response.status) {
                  showToast('error', response.message || 'Gagal memuat data');
                  renderTable([]);
                  return;
                }

                currentReportData = response.data || [];
                renderTable(currentReportData);
              },
              error: function(xhr) {
                console.error(xhr.responseText);
                showToast('error', 'Terjadi kesalahan saat memuat data');
                renderTable([]);
              },
              complete: function() {
                $('#btn_tampilkan')
                  .prop('disabled', false)
                  .html('<i class="bx bx-search me-1"></i> Tampilkan Laporan');
              }
            });
          }

          function renderTable(data) {
            if (tablePengeluaran !== null) {
              tablePengeluaran.destroy();
              tablePengeluaran = null;
            }

            let html = '';
            let grandTotalQty = 0;
            let grandTotalNilai = 0;

            if (!data || data.length === 0) {
              html = `
                <tr>
                  <td colspan="11" class="text-center text-muted py-4">
                    Tidak ada data pengeluaran pada periode atau unit yang dipilih.
                  </td>
                </tr>
              `;
              $('#table_pengeluaran_gudang tbody').html(html);
              $('#grand_total_qty').text('0');
              $('#grand_total_nilai').text('Rp 0');
              $('#btn_cetak').prop('disabled', true);
              $('#btn_export_excel').prop('disabled', true);
              return;
            }

            $.each(data, function(index, item) {
              const qty = parseInt(item.jumlah_pengeluaran) || 0;
              const harga = parseFloat(item.harga) || 0;
              const subtotal = parseFloat(item.subtotal) || (qty * harga);

              grandTotalQty += qty;
              grandTotalNilai += subtotal;

              html += `
                <tr>
                  <td class="text-center">${index + 1}</td>
                  <td class="text-center">${formatDate(item.tgl_pengeluaran)}</td>
                  <td>${item.id_pengeluaran || '-'}</td>
                  <td>${item.id_permintaan || '-'}</td>
                  <td><strong>${item.nama_unit || '-'}</strong></td>
                  <td><code>${item.kode_barang || '-'}</code></td>
                  <td>${item.nama_barang || '-'}</td>
                  <td>${item.no_batch || '-'}</td>
                  <td class="text-end fw-semibold">${formatNumber(qty)}</td>
                  <td class="text-end">${formatRupiah(harga)}</td>
                  <td class="text-end fw-bold">${formatRupiah(subtotal)}</td>
                </tr>
              `;
            });

            $('#table_pengeluaran_gudang tbody').html(html);
            $('#grand_total_qty').text(formatNumber(grandTotalQty));
            $('#grand_total_nilai').text(formatRupiah(grandTotalNilai));

            const namaUnit = $('#id_unit option:selected').text().trim();
            const tglAwalDmy  = $('#tgl_awal').val();
            const tglAkhirDmy = $('#tgl_akhir').val();
            const filename = `Laporan_Pengeluaran_Gudang_${namaUnit.replace(/[^A-Za-z0-9_\-]/g, '_')}_${toYmd(tglAwalDmy)}_sd_${toYmd(tglAkhirDmy)}`;

            tablePengeluaran = $('#table_pengeluaran_gudang').DataTable({
              paging: true,
              pageLength: 25,
              lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
              searching: true,
              ordering: true,
              responsive: true,
              dom: '<"d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"lf>rt<"d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2"ip>',
              buttons: [{
                extend: 'excelHtml5',
                title: `Laporan Pengeluaran Gudang Utama ke Unit (${namaUnit}) - Periode: ${tglAwalDmy} s/d ${tglAkhirDmy}`,
                filename: filename,
                footer: true,
                exportOptions: {
                  columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                }
              }]
            });

            $('#btn_cetak').prop('disabled', false);
            $('#btn_export_excel').prop('disabled', false);
          }

          function cetakLaporan() {
            const id_unit   = $('#id_unit').val();
            const tgl_awal  = toYmd($('#tgl_awal').val());
            const tgl_akhir = toYmd($('#tgl_akhir').val());

            if (!tgl_awal || !tgl_akhir) {
              showToast('error', 'Pilih tanggal terlebih dahulu');
              return;
            }

            const url = `<?= base_url('laporan/cetak_laporan_pengeluaran_gudang') ?>?id_unit=${encodeURIComponent(id_unit)}&tgl_awal=${encodeURIComponent(tgl_awal)}&tgl_akhir=${encodeURIComponent(tgl_akhir)}`;
            window.open(url, '_blank');
          }

          function exportExcel() {
            const id_unit   = $('#id_unit').val();
            const tgl_awal  = toYmd($('#tgl_awal').val());
            const tgl_akhir = toYmd($('#tgl_akhir').val());

            if (!tgl_awal || !tgl_akhir) {
              showToast('error', 'Pilih tanggal terlebih dahulu');
              return;
            }

            const url = `<?= base_url('laporan/export_excel_pengeluaran_gudang') ?>?id_unit=${encodeURIComponent(id_unit)}&tgl_awal=${encodeURIComponent(tgl_awal)}&tgl_akhir=${encodeURIComponent(tgl_akhir)}`;
            window.location.href = url;
          }
        </script>
</body>
<?php $this->load->view("template/footer.php") ?>
