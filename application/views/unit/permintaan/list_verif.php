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
                <h5 class="card-header"><strong>List Permintaan Barang Unit</strong></h5>
                <div class="card-body">
                  <form id="searchForm" class="form-inline">
                    <div class="row mb-3">

                    </div>
                  </form>
                  <div class="table-responsive text-nowrap">
                    <table class="table table-hover" id="permintaanVerifTable">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>ID Permintaan</th>
                          <th>Tanggal Permintaan </th>
                          <th>Jumlah Permintaan</th>
                          <th>Nama Unit</th>
                          <th>Cetak</th>
                          <th>Status||Action</th>
                        </tr>
                      </thead>
                      <tbody></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="modal fade" id="modalViewPermintaan" tabindex="-1" aria-labelledby="modalViewPermintaanLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <form id="formViewPermintaan" enctype="multipart/form-data" method="post">
                    <div class="modal-header">
                      <h5 class="modal-title" id="modalViewPermintaanLabel">Detail Permintaan<td for="smallInput" class="form-label">
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label" for="id_permintaan">ID Permintaan</label>
                          <input type="text" class="form-control" id="id_permintaanview" name="id_permintaan" readonly>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                          <input type="text" class="form-control" id="tgl_permintaanview" name="tgl_permintaan" readonly>
                        </div>
                      </div>

                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label" for="nama_unitView">Unit Asal</label>
                          <input type="text" class="form-control" id="nama_unitView" name="nama_unitView" readonly>
                        </div>
                      </div>
                      <div class="row mt-3" id="penolakan">
                        <div class="col-12">
                          <label class="form-label" for="tgl_permintaan">Alasan Penolakan</label>
                          <textarea type="text" class="form-control" id="alsn_tolak" name="alsn_tolak" readonly></textarea>
                        </div>
                      </div>
                      <!-- Tabel detail -->
                      <div class="row mt-3">
                        <div class="col-12">
                          <div class="table-responsive text-wrap">
                            <!-- perbaikan: text-wrap, bukan text-warp -->
                            <table id="tableDetailPermintaanview" class="table table-hover table-bordered align-middle">
                              <thead class="table-light">
                                <tr>
                                  <th style="width:60px">No</th>
                                  <th style="width:160px">Kode Barang</th>
                                  <th>Nama Barang</th>
                                  <th style="width:160px">Jumlah Permintaan</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <div class="modal fade" id="modalVerifPermintaan" tabindex="-1" aria-labelledby="modalVerifPermintaanLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <form id="formVerifPermintaan" enctype="multipart/form-data" method="post">
                    <div class="modal-header">
                      <h5 class="modal-title" id="modalVerifPermintaanLabel">Verifikasi Permintaan<td for="smallInput" class="form-label">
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
                                  <th>Aksi</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success" id="btnVerifBarang">Verifikasi Permintaan</button>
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
            let t = $('#permintaanVerifTable').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("permintaan/getDataPermintaanUnitVerif") ?>',
                type: 'POST'
              },
              columns: [{
                  data: null,
                  orderable: false,
                  searchable: false
                },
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
                  data: 'nama_unit'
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
              createdRow: function(row, data, dataIndex) {
                let pageInfo = t.page.info();
                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
              }
            });
          });
          document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const day = now.getDate();
            const btn = document.getElementById('tambah-permintaan1');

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

          function viewPermintaan(id_permintaan) {

            $('#tableDetailPermintaanview tbody').empty();
            $.ajax({
              url: '<?= base_url("permintaan/getEditPermintaan") ?>',
              type: 'POST',
              data: {
                id_permintaan: id_permintaan
              },
              dataType: 'json',
              success: function(response) {
                $('#modalViewPermintaan').modal('show');
                if (response.permintaan.stat_permintaan == 2) {
                  $('#penolakan').show();
                  $('#alsn_tolak').val(response.permintaan.alsn_tolak);
                } else {
                  $('#penolakan').hide();
                }
                $('#id_permintaanview').val(response.permintaan.id_permintaan);
                $('#tgl_permintaanview').val(response.permintaan.tgl_permintaan);
                $('#nama_unitView').val(response.permintaan.nama_unit);

                $('#tableDetailPermintaanview tbody').empty();

                $.each(response.detail_permintaan, function(index, item) {
                  var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>
                                  <strong>${item.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${item.id}">
                                </td>
                                <td>${item.nama_barang}</td>
                                <td>${item.jumlah_permintaan}</td>
                              </tr>
                            `;
                  $('#tableDetailPermintaanview tbody').append(row);
                });
              }
            });
          }

          function isLockedWIB() {
            const day = parseInt(
              new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit'
              })
              .format(new Date()),
              10
            );
            return day >= 21;
          }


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
                $('#nama_unitView').val(response.detail_permintaan.nama_unit);
                const terkunci = isLockedWIB();
                $('#btnVerifBarang').prop('disabled', terkunci);

                $('#infoLock').remove();
                if (terkunci) {
                  $('#modalVerifPermintaan .modal-body').prepend(
                    '<div id="infoLock" class="alert alert-warning mb-3">Maaf, verifikasi hanya bisa dilakukan sebelum tanggal 21 setiap bulannya.</div>'
                  );
                }

                $('#tableDetailPermintaan tbody').empty();

                $.each(response.barang_permintaan, function(index, item) {
                  var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>
                                  <strong>${item.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${item.id}">
                                </td>
                                <td>${item.nama_barang}</td>
                                <td>${item.stok_unit}</td>
                                <td>
                                  <input type="number" name="jumlah_permintaan[]" class="form-control jumlah_masuk" value="${item.jumlah_permintaan}">
                                  <input type="hidden" name="stok_global[]" value="${item.stok_global}">
                                </td>
                                <td>
                                  <div class="btn-group" role="group">
                                    <button type="button" title="Hapus" class="btn btn-icon btn-danger btn-outline-danger" onclick="hapusBarang(${item.id}, this)">
                                      <i class="fa-solid fa-trash"></i>
                                    </button>
                                  </div>
                                  <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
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

          // $('#btnVerifBarang').off('click').on('click', function(e) {
          //   e.preventDefault();

          //   let jumlahPermintaan = [];
          //   let kodeBarang = [];
          //   let id = [];

          //   $('#tableDetailPermintaan tbody tr').each(function(index) {
          //     const inputJumlah = $(this).find('input[name="jumlah_permintaan[]"]');
          //     const inputKode = $(this).find('input[name="kode_barang[]"]');
          //     const inputid = $(this).find('input[name="id_detail[]"]');

          //     id.push(inputid.val());
          //     jumlahPermintaan.push(inputJumlah.val());
          //     kodeBarang.push(inputKode.val());
          //   });

          //   let id_permintaan = $('#id_permintaan').val();

          //   $.ajax({
          //     url: '<?= base_url("permintaan/updateVerifPermintaan") ?>',
          //     type: 'POST',
          //     dataType: 'json',
          //     data: {
          //       id_permintaan: id_permintaan,
          //       jumlahPermintaan: jumlahPermintaan,
          //       kode_barang: kodeBarang,
          //       id: id,
          //       hapus: daftarHapus // kirim daftar hapus
          //     },
          //     success: function(response) {
          //       if (response.status === true) {
          //         showSuccessToast('Permintaan berhasil diverifikasi!');
          //         $('#modalVerifPermintaan').modal('hide');
          //         $('#formVerifPermintaan')[0].reset();
          //         $('#tableDetailPermintaan tbody').empty();
          //         $('#permintaanVerifTable').DataTable().ajax.reload();
          //       } else {
          //         showErrorToast(response.message || 'Gagal melakukan verifikasi!');
          //       }
          //     },
          //     error: function() {
          //       showErrorToast('Terjadi kesalahan saat verifikasi!');
          //     }
          //   });
          // });

          $('#btnVerifBarang').off('click').on('click', function(e) {
            e.preventDefault();

            if (isLockedWIB()) {
              showErrorToast('Maaf, verifikasi hanya bisa dilakukan sebelum tanggal 21 setiap bulannya.');
              return;
            }

            let jumlahPermintaan = [];
            let kodeBarang = [];
            let id = [];

            const reqByKode = {};
            const stokByKode = {};

            $('#tableDetailPermintaan tbody tr input[name="jumlah_permintaan[]"]').removeClass('is-invalid');

            $('#tableDetailPermintaan tbody tr').each(function() {
              const $row = $(this);
              const inputJumlah = $row.find('input[name="jumlah_permintaan[]"]');
              const inputKode = $row.find('input[name="kode_barang[]"]');
              const inputId = $row.find('input[name="id_detail[]"]');
              const inputStokG = $row.find('input[name="stok_global[]"]');

              const kode = (inputKode.val() || '').trim();
              const qty = parseInt(inputJumlah.val() || '0', 10);
              const stokG = parseInt((inputStokG.val() || '0'), 10);

              if (!kode) return;

              id.push(inputId.val());
              jumlahPermintaan.push(qty);
              kodeBarang.push(kode);

              if (!(kode in stokByKode)) stokByKode[kode] = isNaN(stokG) ? 0 : stokG;

              if (!(kode in reqByKode)) reqByKode[kode] = 0;
              reqByKode[kode] += (isNaN(qty) ? 0 : qty);
            });

            const over = [];
            Object.keys(reqByKode).forEach(k => {
              const req = reqByKode[k] || 0;
              const stok = stokByKode[k] || 0;
              if (req > stok) over.push({
                kode: k,
                req,
                stok
              });
            });

            if (over.length) {
              $('#tableDetailPermintaan tbody tr').each(function() {
                const $row = $(this);
                const kode = ($row.find('input[name="kode_barang[]"]').val() || '').trim();
                if (over.find(o => o.kode === kode)) {
                  $row.find('input[name="jumlah_permintaan[]"]').addClass('is-invalid');
                }
              });

              const pesan = over.map(o => `Kode Barang ${o.kode}`).join('<br>');
              showErrorToast('Jumlah permintaan melebihi stok gudang rumah tangga:<br>' + pesan);
              return;
            }

            let id_permintaan = $('#id_permintaan').val();

            $.ajax({
              url: '<?= base_url("permintaan/updateVerifPermintaan") ?>',
              type: 'POST',
              dataType: 'json',
              data: {
                id_permintaan: id_permintaan,
                jumlahPermintaan: jumlahPermintaan,
                kode_barang: kodeBarang,
                id: id,
                hapus: daftarHapus
              },
              success: function(response) {
                if (response.status === true) {
                  showSuccessToast('Permintaan berhasil diverifikasi!');
                  $('#modalVerifPermintaan').modal('hide');
                  $('#formVerifPermintaan')[0].reset();
                  $('#tableDetailPermintaan tbody').empty();
                  $('#permintaanVerifTable').DataTable().ajax.reload();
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