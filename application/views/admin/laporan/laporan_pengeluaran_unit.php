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
            <!-- Basic Layout & Basic with Icons -->
            <div class="row">
              <!-- Basic Layout -->
              <div class="col-xxl">
                <div class="card mb-4">

                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Cetak Laporan Pengeluaran Unit</h5>
                  </div>

                  <div class="card-body">

                    <form id="form_laporan" action="<?php echo base_url('report/cetak_laporan'); ?>" method="post">

                      <!-- UNIT -->
                      <div class="row mb-3 align-items-center">

                        <label class="col-sm-2 col-form-label">
                          Unit
                        </label>

                        <div class="col-sm-6">
                          <select class="form-select" id="id_unit" name="id_unit" required>
                            <option value="">Pilih Unit</option>
                          </select>
                        </div>

                      </div>


                      <!-- TANGGAL -->
                      <div class="row mb-3 align-items-center">

                        <label class="col-sm-2 col-form-label">
                          Tanggal Laporan
                        </label>

                        <div class="col-sm-3">
                          <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" required>
                        </div>

                        <div class="col-sm-1 text-center">
                          s/d
                        </div>

                        <div class="col-sm-3">
                          <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" required>
                        </div>

                      </div>


                      <!-- KATEGORI
                      <div class="row mb-3 align-items-center">

                        <label class="col-sm-2 col-form-label">
                          Kategori
                        </label>

                        <div class="col-sm-4">

                          <select class="form-select" id="kat_barang" name="kat_barang">

                            <option value="">
                              Semua Kategori
                            </option>

                            <option value="Persediaan">
                              Persediaan
                            </option>

                            <option value="Inventaris">
                              Inventaris
                            </option>

                          </select>

                        </div>

                      </div>


                      JENIS BARANG
                      <div class="row mb-3 align-items-center">

                        <label class="col-sm-2 col-form-label">
                          Jenis Barang
                        </label>

                        <div class="col-sm-6">

                          <select class="form-select w-100" id="jenis_barang" name="jenis_barang">

                            <option value="">
                              Semua Jenis Barang
                            </option>

                          </select>

                        </div>

                      </div> -->


                      <!-- BUTTON -->
                      <div class="row justify-content-end">

                        <div class="col-sm-10">

                          <button type="button" class="btn btn-primary" id="btn_tampilkan">
                            <i class="bx bx-search"></i>
                            Tampilkan Laporan
                          </button>

                        </div>

                      </div>

                    </form>
                    <hr>

                    <div class="table-responsive">
                      <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-success" id="btn_export_excel" disabled>
                          <i class="bx bx-file"></i>
                          Export Excel
                        </button>
                      </div>
                      <table class="table table-bordered table-hover" id="table_laporan_pengeluaran">
                        <thead>
                          <tr>
                            <th width="60">No</th>
                            <th width="150">Kode Barang</th>
                            <th>Nama Barang</th>
                            <th width="150">Harga Barang</th>
                            <th width="150">Total Pengeluaran</th>
                          </tr>
                        </thead>

                        <tbody>
                        </tbody>

                        <tfoot>
                          <tr>
                            <th colspan="4" class="text-end">
                              TOTAL
                            </th>
                            <th id="grand_total">
                              0
                            </th>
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
        <?php if ($this->session->flashdata('error')) : ?>
          <div id="errorToast1" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
            <div class="toast-header">
              <i class='bx bxs-error-alt'> </i>
              <div class="me-auto fw-semibold"> Alert</div>
              <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
          </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')) : ?>
          <div id="successToast2" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
            <div class="toast-header">
              <i class="bx bx-bell me-2"></i>
              <div class="me-auto fw-semibold">Alert</div>
              <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
          </div>
        <?php endif; ?>

        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class="bx bx-bell me-2"></i>
            <div class="me-auto fw-semibold">Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
        </div>

        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class='bx bxs-error-alt'> </i>
            <div class="me-auto fw-semibold"> Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
        </div>
        <script>
          $(document).ready(function() {

            loadUnit();

            $('#btn_tampilkan').on('click', function() {
              loadLaporanPengeluaran();

            });

            $('#btn_export_excel').on('click', function() {

              if (tableLaporanPengeluaran === null) {
                showErrorToast('Tidak ada data untuk diexport');
                return;
              }

              tableLaporanPengeluaran
                .button('.buttons-excel')
                .trigger();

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
            var successToast = $('#successToast');
            successToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(successToast[0]);
            toast.show();
          }

          function showErrorToast(message) {
            if (!message) return;
            var errorToast = $('#errorToast');
            errorToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(errorToast[0]);
            toast.show();
          }

          let removedDetailIds = [];
          let removedDetailKodes = [];

          function toastOK(t) {
            if (typeof showSuccessToast === 'function') showSuccessToast(t);
          }

          function toastWarn(t) {
            if (typeof showWarningToast === 'function') showWarningToast(t);
          }

          function toastErr(t) {
            if (typeof showErrorToast === 'function') showErrorToast(t);
          }

          function loadUnit() {

            $.ajax({
              url: '<?= base_url("report/getUnit") ?>',
              type: 'GET',
              dataType: 'JSON',

              beforeSend: function() {
                $('#id_unit').prop('disabled', true);

                $('#id_unit').html(
                  '<option value="">Memuat unit...</option>'
                );
              },

              success: function(response) {

                if (!response.status) {
                  showErrorToast('Gagal mengambil data unit');
                  return;
                }

                let html = '<option value="">Pilih Unit</option>';

                $.each(response.data, function(index, item) {

                  html += `
                    <option value="${item.id}">
                        ${item.nama_unit}
                    </option>
                `;

                });

                $('#id_unit')
                  .html(html)
                  .prop('disabled', false);
              },

              error: function(xhr) {

                console.log(xhr.responseText);

                $('#id_unit')
                  .html('<option value="">Gagal memuat unit</option>')
                  .prop('disabled', false);

                showErrorToast('Gagal mengambil data unit');
              }
            });

          }

          function formatNumber(number) {
            return new Intl.NumberFormat('id-ID').format(number);
          }

          function loadLaporanPengeluaran() {

            let id_unit = $('#id_unit').val();
            let tgl_awal = $('#tgl_awal').val();
            let tgl_akhir = $('#tgl_akhir').val();

            if (id_unit === '') {
              showErrorToast('Unit harus dipilih');
              return;
            }

            if (tgl_awal === '') {
              showErrorToast('Tanggal awal harus diisi');
              return;
            }

            if (tgl_akhir === '') {
              showErrorToast('Tanggal akhir harus diisi');
              return;
            }

            if (tgl_awal > tgl_akhir) {
              showErrorToast('Tanggal awal tidak boleh lebih besar dari tanggal akhir');
              return;
            }

            $.ajax({

              url: '<?= base_url("report/getLaporanPengeluaran") ?>',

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
                  .html(
                    '<span class="spinner-border spinner-border-sm"></span> Memuat...'
                  );

                $('#table_laporan_pengeluaran tbody').html(`
                    <tr>
                        <td colspan="5" class="text-center">
                            Memuat data...
                        </td>
                    </tr>
                `);

                $('#grand_total').text('0');
              },

              success: function(response) {

                if (!response.status) {

                  showErrorToast(response.message);

                  $('#table_laporan_pengeluaran tbody').html(`
                    <tr>
                        <td colspan="4" class="text-center">
                            Tidak ada data
                        </td>
                    </tr>
                `);

                  return;
                }

                renderLaporanPengeluaran(response.data);

              },

              error: function(xhr) {

                console.log(xhr.responseText);

                showErrorToast('Gagal mengambil data laporan');

                $('#table_laporan_pengeluaran tbody').html(`
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada data
                        </td>
                    </tr>
                `);

              },

              complete: function() {

                $('#btn_tampilkan')
                  .prop('disabled', false)
                  .html(
                    '<i class="bx bx-search"></i> Tampilkan Laporan'
                  );

              }

            });
          }

          let tableLaporanPengeluaran = null;

          function renderLaporanPengeluaran(data) {

            if (tableLaporanPengeluaran !== null) {
              tableLaporanPengeluaran.destroy();
              tableLaporanPengeluaran = null;
            }

            let html = '';
            let grandTotal = 0;

            if (data.length === 0) {

              html = `
                  <tr>
                      <td colspan="5" class="text-center">
                          Tidak ada data pengeluaran
                      </td>
                  </tr>
              `;

              $('#grand_total').text('0');

              $('#table_laporan_pengeluaran tbody').html(html);

              $('#btn_export_excel').prop('disabled', true);

              return;
            }

            $.each(data, function(index, item) {

              let jumlah = parseInt(item.total_pengeluaran) || 0;
              let harga = parseFloat(item.harga) || 0;

              grandTotal += jumlah;

              html += `
                      <tr>

                          <td class="text-center">
                              ${index + 1}
                          </td>

                          <td>
                              ${item.kode_barang}
                          </td>

                          <td>
                              ${item.nama_barang}
                          </td>

                          <td class="text-end" data-value-harga="${harga}">
                              ${harga}
                          </td>

                          <td class="text-end" data-value="${jumlah}">
                              ${formatNumber(jumlah)}
                          </td>

                      </tr>
                  `;

            });

            $('#table_laporan_pengeluaran tbody').html(html);

            $('#grand_total').text(formatNumber(grandTotal));

            let namaUnit = $('#id_unit option:selected')
              .text()
              .trim();

            let tglAwal = $('#tgl_awal').val();
            let tglAkhir = $('#tgl_akhir').val();

            let namaFile =
              'Laporan_Pengeluaran_' +
              namaUnit.replace(/\s+/g, '_') +
              '_' +
              tglAwal +
              '_sd_' +
              tglAkhir;

            tableLaporanPengeluaran = $('#table_laporan_pengeluaran').DataTable({

              paging: false,
              searching: false,
              info: false,
              ordering: true,

              dom: 'rt',

              buttons: [{
                extend: 'excelHtml5',

                title: 'Laporan Pengeluaran Unit ' + namaUnit,

                filename: namaFile,

                exportOptions: {
                  columns: [0, 1, 2, 3, 4]
                },
                customizeData: function(data) {

                  $.each(data.body, function(index, row) {

                    let jumlah = $('#table_laporan_pengeluaran tbody tr')
                      .eq(index)
                      .find('td')
                      .eq(4)
                      .attr('data-value');

                    row[4] = parseInt(jumlah) || 0;

                  });

                }
              }]

            });

            $('#btn_export_excel').prop('disabled', false);
          }
        </script>

        <script>
          $(function() {

            function pad(n) {
              return n < 10 ? '0' + n : n;
            }

            function setTanggal(startMonth, endMonth) {
              const year = $('#tahun').val();

              const tglAwal = `${year}-${pad(startMonth)}-01`;
              const lastDay = new Date(year, endMonth, 0).getDate();
              const tglAkhir = `${year}-${pad(endMonth)}-${lastDay}`;

              $('#tgl_awal').val(tglAwal);
              $('#tgl_akhir').val(tglAkhir);
            }

            $('.periode').on('click', function() {
              const type = $(this).data('type');
              const value = parseInt($(this).data('value'));

              $('.periode').removeClass('active');
              $(this).addClass('active');

              if (type === 'triwulan') {
                if (value === 1) setTanggal(1, 3);
                if (value === 2) setTanggal(4, 6);
                if (value === 3) setTanggal(7, 9);
                if (value === 4) setTanggal(10, 12);
              }

              if (type === 'semester') {
                if (value === 1) setTanggal(1, 6);
                if (value === 2) setTanggal(7, 12);
              }
            });

            $('#tahun').on('change', function() {
              const active = $('.periode.active');
              if (active.length) active.trigger('click');
            });

          });
        </script>

</body>
<?php $this->load->view("template/footer.php") ?>