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
                    <h5 class="mb-0">Cetak Laporan Barang</h5>
                  </div>
                  <div class="card-body">
                    <form id="form_laporan" action="<?php echo base_url('report/cetak_laporan'); ?>" method="post">
                      <div class="row mb-3">
                        <!-- <div class="row mb-3 align-items-center">
                          <label class="col-sm-2 col-form-label">Periode Laporan</label>
                          <div class="col-sm-10">
                            <div class="btn-group me-2 mb-2" role="group">
                              <button type="button" class="btn btn-outline-primary periode" data-type="triwulan" data-value="1">TW I</button>
                              <button type="button" class="btn btn-outline-primary periode" data-type="triwulan" data-value="2">TW II</button>
                              <button type="button" class="btn btn-outline-primary periode" data-type="triwulan" data-value="3">TW III</button>
                              <button type="button" class="btn btn-outline-primary periode" data-type="triwulan" data-value="4">TW IV</button>
                            </div>

                            <div class="btn-group mb-2" role="group">
                              <button type="button" class="btn btn-outline-success periode" data-type="semester" data-value="1">Semester I</button>
                              <button type="button" class="btn btn-outline-success periode" data-type="semester" data-value="2">Semester II</button>
                            </div>
                          </div>
                        </div> -->

                      </div>
                      <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Tanggal Laporan</label>

                        <div class="col-sm-3">
                          <input type="date" class="form-control" id="tgl_awal" name="tgl_awal">
                        </div>

                        <div class="col-sm-3">
                          <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir">
                        </div>

                        <div class="col-sm-2">
                          <select class="form-select" id="tahun" name="tahun">
                            <?php
                            $tahun_sekarang = date('Y');
                            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 5; $t--) {
                              echo '<option value="' . $t . '" ' . ($t == $tahun_sekarang ? 'selected' : '') . '>' . $t . '</option>';
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="row mb-3 align-items-center">
                        <label class="col-sm-2 col-form-label">Kategori</label>

                        <div class="col-sm-4">
                          <select class="form-select" id="kat_barang" name="kat_barang">
                            <option value="">Pilih Kategori Barang</option>
                            <option value="Persediaan">Persediaan</option>
                            <option value="Inventaris">Inventaris</option>
                          </select>
                        </div>

                        <div class="col-sm-6">
                          <select class="form-select w-100" id="jenis_barang" name="jenis_barang">
                            <option value="">Pilih Jenis Barang</option>
                          </select>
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
          $(function() {
            const $el = $('#jenis_barang');

            if (!$el.data('select2')) {
              $el.select2({
                width: '100%',
                placeholder: 'Pilih Jenis Barang',
                minimumInputLength: 0,
                ajax: {
                  url: '<?= base_url("report/getJenisBarang"); ?>',
                  dataType: 'json',
                  delay: 250,
                  data: params => ({
                    q: params.term || ''
                  }),
                  processResults: data => ({
                    results: data.results
                  }),
                  cache: true
                }
              });
            }

            const $form = $('#form_laporan');
            const $btn = $form.find('button[type="submit"]');

            $form.on('submit', function(e) {
              e.preventDefault();

              if (!$('#tgl_awal').val() || !$('#tgl_akhir').val() || !$('#kat_barang').val()) {
                alert('Tanggal atau kategori barang harus di isi.');
                return;
              }

              const fd = new FormData(this);
              const originalBtn = $btn.html();
              $btn.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sedang Memproses...'
              );

              fetch($form.attr('action'), {
                  method: 'POST',
                  body: fd,
                  headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                  }
                })
                .then(async (resp) => {
                  const ct = (resp.headers.get('Content-Type') || '').toLowerCase();

                  if (!resp.ok) {
                    const text = await resp.text();
                    throw new Error(text || 'Gagal mengunduh file.');
                  }

                  if (ct.includes('application/json')) {
                    const json = await resp.json();
                    if (json.status === false) throw new Error(json.message || 'Gagal membuat laporan.');
                    return;
                  }

                  const blob = await resp.blob();

                  let filename = 'laporan.xlsx';
                  const cd = resp.headers.get('Content-Disposition');
                  if (cd && cd.toLowerCase().includes('filename')) {
                    const m = cd.match(/filename\*=UTF-8''([^;]+)|filename="?([^"]+)"?/i);
                    if (m) filename = decodeURIComponent(m[1] || m[2]);
                  }

                  const url = URL.createObjectURL(blob);
                  const a = document.createElement('a');
                  a.href = url;
                  a.download = filename;
                  document.body.appendChild(a);
                  a.click();
                  a.remove();
                  URL.revokeObjectURL(url);
                })
                .catch((err) => {
                  alert(err.message || 'Terjadi kesalahan.');
                })
                .finally(() => {
                  $btn.prop('disabled', false).html(originalBtn);
                });
            });
          });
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