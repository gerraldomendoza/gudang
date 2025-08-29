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
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('barang') ?>">List Barang</a> ></span> Input Data</h4>

            <!-- Basic Layout & Basic with Icons -->
            <div class="row">
              <!-- Basic Layout -->
              <div class="col-xxl">
                <div class="card mb-4">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Tambah Data Barang</h5>
                  </div>
                  <div class="card-body">
                    <form action="<?php echo base_url('barang/store'); ?>" method="post">
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kode_barang">Kode Barang</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Kode Barang" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama_barang">Nama Barang</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="satuan">Satuan</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Satuan" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="active">Barang Aktif ?</label>
                        <div class="col-sm-10">
                          <select class="form-control" id="active" name="active">
                            <option value="Y">Ya</option>
                            <option value="N">Tidak</option>
                          </select>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kategori_barang">Kategori Barang</label>
                        <div class="col-sm-10">
                          <select class="form-select js-example-responsive" id="kategori_barang" name="kategori_barang">
                            <option value="">Pilih Kategori Barang</option>
                            <option value="Persediaan">Persediaan</option>
                            <option value="Inventaris">Inventaris</option>
                          </select>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="jenis_barang">Jenis Barang</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="jenis_barang" name="jenis_barang">
                          </select>
                        </div>
                      </div>
                      <div class="row justify-content-end">
                        <div class="col-sm-10">
                          <button type="submit" class="btn rounded-pill btn-success" value="Submit">Simpan</button>
                          <a href="<?php echo base_url('barang'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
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
        <div id="successToast1" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class="bx bx-bell me-2"></i>
            <div class="me-auto fw-semibold">Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
        </div>
        <div id="errorToast1" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class='bx bxs-error-alt'> </i>
            <div class="me-auto fw-semibold"> Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
        </div>
        <script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>
        <script>
          $(function() {
            const $select = $('#jenis_barang');

            // Jika sebelumnya sudah di-init, hancurkan dulu biar bersih
            if ($select.data('select2')) {
              $select.select2('destroy');
            }

            $select.select2({
              placeholder: 'Pilih / ketik nama jenis',
              allowClear: true,
              width: '100%',
              tags: false, // penting: TIDAK boleh tambah baru
              minimumInputLength: 2,
              ajax: {
                url: '<?= base_url('barang/search_jenis'); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                  q: params.term
                }),
                processResults: data => ({
                  results: (data && data.results) ? data.results : []
                  // format: [{ id: 'JNS001', text: 'Alat Kesehatan' }, ...]
                }),
                cache: true
              },
              // fallback kalau backend kirim {id, nama_jenis} bukan {id, text}
              templateResult: d => d.text || d.nama_jenis || d.id,
              templateSelection: d => d.text || d.nama_jenis || d.id,
              escapeMarkup: m => m
            });

            // Fokus otomatis saat dropdown dibuka (opsional)
            $select.on('select2:open', () => {
              const el = document.querySelector('.select2-container--open .select2-search__field');
              if (el) el.focus();
            });

            // Pastikan tidak ada handler lama untuk tambah baru
            $select.off('select2:select');
          });


          // Tampilkan toast bawaan dari server (misal flashdata PHP)
          document.addEventListener("DOMContentLoaded", function() {
            const toastIds = ['errorToast', 'successToast'];
            toastIds.forEach(id => {
              const toastEl = document.getElementById(id);
              if (toastEl && toastEl.classList.contains('show')) {
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
              }
            });
          });
        </script>


        <?php $this->load->view("template/footer.php") ?>