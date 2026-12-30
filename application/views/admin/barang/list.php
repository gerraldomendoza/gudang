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

        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="content-wrapper">
            <div class="card mb-4">
              <h5 class="card-header">Panel Barang</h5>
              <div class="card-body">
                <?php if ($this->session->userdata('id_akses') != 9) : ?>
                  <div class="demo-inline-spacing">
                    <a href="<?php echo base_url('barang/create') ?>" class="btn btn-primary">Tambah Barang</a>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Data Barang</h5>
              <div class="card-body">
                <form id="searchForm" class="form-inline">
                  <div class="row mb-3">
                    <div class="col-sm-8">
                      <button type="button" id="btnExportBarang" class="btn btn-success" data-url="<?php echo base_url('barang/export_excel'); ?>"><i class="bx bx-file me-1"></i> Export Excel</button>
                    </div>
                    <div class="col-sm-4">
                      <div class="input-group input-group-merge">
                        <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Search" value="">
                      </div>
                    </div>
                  </div>
                </form>
                <div class="table-responsive text-nowrap" id="barangTable">
                </div>
              </div>
            </div>
            <!-- <div class="card">
              <h5 class="card-header">Data Barang</h5>
              <div class="card-body">
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover" id="barangMasterTable">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div> -->
          </div>
        </div>

        <div class="modal fade" id="modalTraceBarang" tabindex="-1" aria-labelledby="modalTraceBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="form_edit_retur" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalTraceBarangLabel">Detail Stok <td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row mb-3">
                    <div class="table-responsive text-warp">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>No Batch</th>
                            <th>Tanggal Masuk</th>
                            <th>No Kontrak</th>
                            <th>Harga Total</th>
                            <th>Stok</th>
                          </tr>
                        </thead>
                        <tbody id="tabelTraceBarang">
                          <!-- Data will be populated here via AJAX -->
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="modalEditBarang" tabindex="-1" aria-labelledby="modalEditBarangLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <form id="formEditBarang" enctype="multipart/form-data" method="post">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditBarangLabel">Update Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="kode_barang" class="form-label">Kode Barang Saat Ini</label>
                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Kode Barang" readonly />
                  </div>

                  <div class="col-md-6">
                    <label for="kode_barang_baru" class="form-label">Kode Barang Baru</label>
                    <input type="text" class="form-control" id="kode_barang_baru" name="kode_barang_baru" placeholder="Kode Barang Baru" />
                  </div>

                  <div class="col-md-6">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" />
                  </div>

                  <div class="col-md-6">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Satuan" />
                  </div>

                  <div class="col-md-6">
                    <label for="active" class="form-label">Active</label>
                    <select class="form-select" id="active" name="active">
                      <option value="Y">Ya</option>
                      <option value="N">No</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label for="kategori_barang" class="form-label">Kategori Barang</label>
                    <select class="form-select" id="kategori_barang" name="kategori_barang">
                      <option value="Persediaan">Persediaan</option>
                      <option value="Inventaris">Inventaris</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label for="jenis_barang" class="form-label">Jenis Barang</label>
                    <select class="form-select" id="jenis_barang" name="jenis_barang">
                    </select>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success" id="btnEditBarang">Simpan</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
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
            <i class='bx bxs-check-square'></i>
            <div class="me-auto fw-semibold">Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
        </div>
      <?php endif; ?>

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
          // $(document).ready(function() {
          //   const t = $('#barangMasterTable').DataTable({
          //     processing: true,
          //     serverSide: true,
          //     serverMethod: 'post',
          //     searching: true,
          //     responsive: false,
          //     fixedColumns: true, // kalau pakai, pastikan plugin FixedColumns & scrollX dimuat
          //     scrollX: true,
          //     dom: 'Blfrtip',

          //     ajax: {
          //       url: '<?= base_url("barang/getDatatableMasterBarang") ?>',
          //       type: 'POST',
          //       data: function(data) {
          //         // kalau punya filter, taruh di sini:
          //         // data.startDate = $('#startDate').val();
          //         // data.endDate   = $('#endDate').val();
          //         // data.kode_barang = $('#kode_barang').val();
          //       }
          //     },

          //     columns: [{
          //         data: null,
          //         orderable: false,
          //         searchable: false
          //       }, // No.
          //       {
          //         data: 'view'
          //       }, // link kode_barang
          //       {
          //         data: 'nama_barang'
          //       }, // nama barang
          //       {
          //         data: 'stok_badge'
          //       }, // stok (badge)
          //       {
          //         data: 'aksi',
          //         orderable: false,
          //         searchable: false
          //       } // aksi (hapus)
          //     ],

          //     createdRow: function(row, data, dataIndex) {
          //       const pageInfo = t.page.info();
          //       $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
          //     },

          //     buttons: [{
          //       extend: 'excelHtml5',
          //       text: '<i class="fa-solid fa-file-excel"></i> Excel',
          //       title: 'Master Barang',
          //       filename: 'Master_Barang_' + new Date().toISOString().slice(0, 10).replace(/-/g, ''),
          //       exportOptions: {
          //         columns: [0, 1, 2, 3], // No, Kode, Nama, Stok
          //         modifier: {
          //           search: 'applied',
          //           order: 'applied',
          //           page: 'all'
          //         },
          //         format: { // strip HTML <a>, <span> badge
          //           body: function(data, row, col) {
          //             const div = document.createElement('div');
          //             div.innerHTML = data;
          //             const text = (div.textContent || div.innerText || '').trim();
          //             return text;
          //           }
          //         }
          //       },
          //       action: function(e, dt, button, config) {
          //         const defaultExport = $.fn.dataTable.ext.buttons.excelHtml5.action;
          //         const ctx = dt.button(button),
          //           info = dt.page.info();
          //         const oldLen = dt.page.len(),
          //           oldStart = info.start;

          //         // 1) request semua baris
          //         dt.one('preXhr.DT', function(_e, _settings, data) {
          //           data.length = -1;
          //           data.start = 0;
          //           data.order = dt.order();
          //           data.search = dt.search();
          //         });

          //         // 2) setelah semua baris ter-load, langsung export
          //         dt.one('draw.DT', function() {
          //           defaultExport.call(ctx, e, dt, button, config);

          //           // 3) kembalikan pagination semula
          //           dt.one('preXhr.DT', function(_e2, _s, data2) {
          //             data2.length = oldLen;
          //             data2.start = oldStart;
          //           });
          //           dt.one('draw.DT', function() {
          //             if (oldLen > 0) dt.page(Math.floor(oldStart / oldLen)).draw(false);
          //           });
          //           dt.page.len(oldLen).draw(false);
          //         });

          //         dt.page.len(-1).draw(); // trigger load semua baris
          //       }
          //     }]
          //   });
          // });


          function loadTable(pageUrl = null) {
            var search = $('#search').val();
            var url = pageUrl ? pageUrl : '<?php echo base_url('barang/index'); ?>';
            $.ajax({
              url: url,
              data: {
                search: search
              },
              success: function(response) {
                $('#barangTable').html(response);
              },
              error: function(xhr, status, error) {
                console.error(xhr.responseText);
              }
            });
          }

          $(document).on('click', '.pagination a.page-link', function(e) {
            e.preventDefault();
            var pageUrl = $(this).attr('href');
            loadTable(pageUrl);
          });

          $('#search').on('input', function() {
            loadTable();
          });

          $('#search').keypress(function(event) {
            if (event.which == 13) {
              loadTable();
            }
          });

          loadTable();

          $('#btnExportBarang').on('click', async function() {
            const $btn = $(this);
            const originalBtn = $btn.html();
            $btn.prop('disabled', true).html(
              '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyiapkan Excel...'
            );

            try {
              const response = await fetch($btn.data('url'));
              const contentType = (response.headers.get('Content-Type') || '').toLowerCase();
              if (!response.ok || !contentType.includes('application/vnd.ms-excel')) {
                throw new Error('Gagal mengunduh Excel. Silakan coba lagi.');
              }

              const blob = await response.blob();
              const disposition = response.headers.get('Content-Disposition') || '';
              const filename = disposition.match(/filename="([^"]+)"/);
              const url = URL.createObjectURL(blob);
              const link = document.createElement('a');
              link.href = url;
              link.download = filename ? filename[1] : 'Master_Barang.xls';
              document.body.appendChild(link);
              link.click();
              link.remove();
              setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch (error) {
              showErrorToast(error.message);
            } finally {
              $btn.prop('disabled', false).html(originalBtn);
            }
          });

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

          $('#formEditBarang').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $form.find('[type="submit"]');
            const originalBtn = $btn.html();

            $.ajax({
              url: '<?= base_url("barang/updateBarangBaru") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              beforeSend: function() {
                $btn.prop('disabled', true).html(
                  '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Sedang Memproses...'
                );
              },
              success: function(response) {
                if (response.status === true) {
                  $('#modalEditBarang').modal('hide');
                  $form[0].reset();
                  loadTable();
                  showSuccessToast('Data berhasil diperbarui');
                } else {
                  showErrorToast('Gagal memperbarui: ' + response.message);
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan saat memproses data.');

              },
              complete: function() {
                $btn.prop('disabled', false).html(originalBtn);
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

          function showErrorToast(message) {
            if (!message) return;
            var warningToast = $('#errorAlertToast');
            warningToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(warningToast[0]);
            toast.show();
          }
        });
      </script>
      <script>
        function viewTraceBarang(kode_barang) {
          var url = '<?php echo base_url('barang/viewTraceBarang/'); ?>' + kode_barang;
          $.ajax({
            url: url,
            type: 'GET',
            dataType: "JSON",
            success: function(data) {

              var tableBody = $('#tabelTraceBarang');
              tableBody.empty();

              $.each(data, function(index, item) {
                var subtotal = item.stok_batch * item.harga;
                var formattedSubtotal = subtotal ? subtotal.toLocaleString('id-ID', {
                  style: 'currency',
                  currency: 'IDR'
                }) : '-';

                var row = `<tr>
                        <td>${index + 1}</td>
                        <td> 
                            <strong>${item.kode_barang}</strong>
                        </td>
                        <td>${item.nama_barang}</td>
                        <td>${item.no_batch}</td>
                        <td>                           
                            ${item.tgl_pengadaan}
                        </td>
                        <td>${item.no_kontrak}</td>
                        <td>${formattedSubtotal}</td>
                        <td>${item.stok_batch}</td>
                    </tr>`;
                tableBody.append(row);
              });

              const modalElement = document.getElementById('modalTraceBarang');
              const modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static',
                keyboard: false
              });
              modal.show();
            },
            error: function(xhr) {},
            complete: function() {}
          });
        }
        var role_spi = <?= (int) $this->session->userdata('id_akses') ?>;

        function viewBarang(id) {
          $.ajax({
            url: '<?= base_url("barang/viewBarang") ?>',
            type: 'POST',
            data: {
              id: id
            },
            dataType: 'json',
            success: function(response) {
              if (role_spi == 9) {
                $('#kode_barang').prop('readonly', true);
                $('#kode_barang_baru').prop('readonly', true);
                $('#nama_barang').prop('readonly', true);
                $('#satuan').prop('readonly', true);
                $('#active').prop('disabled', true);
                $('#kategori_barang').prop('disabled', true);
                $('#jenis_barang').prop('disabled', true);
                $('#btnEditBarang').hide();
                $('#btnEditBarang').prop('disabled', true);
              }
              $('#formEditBarang')[0].reset();
              $('#modalEditBarang').modal('show');

              $('#kode_barang').val(response.dataBarang.kode_barang);
              $('#kode_barang_baru').val(response.dataBarang.kode_barang);
              $('#nama_barang').val(response.dataBarang.nama_barang);
              $('#satuan').val(response.dataBarang.satuan);
              $('#active').val(response.dataBarang.active);
              $('#kategori_barang').val(response.dataBarang.kategori_barang);
              $('#btnEditBarang').hide();
              $('#btnEditBarang').prop('disabled', true);

              const idJenis = response.dataBarang.id_jenis;
              const labelJenis = response.dataBarang.nama_jenis;

              const $select = $('#jenis_barang');

              if ($select.data('select2')) {
                $select.off('select2:open');
                $select.select2('destroy');
              }
              $select.select2({
                placeholder: 'Pilih / ketik nama jenis',
                allowClear: true,
                width: '100%',
                tags: false,
                dropdownParent: $('#modalEditBarang'),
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
                  }),
                  cache: true
                },
                templateResult: d => d.text || d.nama_jenis || d.id,
                templateSelection: d => d.text || d.nama_jenis || d.id,
                escapeMarkup: m => m
              });

              if (idJenis) {
                if ($select.find('option[value="' + idJenis + '"]').length === 0) {
                  const opt = new Option(labelJenis || idJenis, idJenis, true, true);
                  $select.append(opt).trigger('change');
                } else {
                  $select.val(idJenis).trigger('change');
                }
              } else {
                $select.val(null).trigger('change');
              }

              $select.on('select2:open', () => {
                const el = document.querySelector('.select2-container--open .select2-search__field');
                if (el) el.focus();
              });
            },
            error: function() {
              showErrorToast('Terjadi kesalahan saat memuat data.');
            }
          });
        }
      </script>

      <?php $this->load->view("template/footer.php") ?>