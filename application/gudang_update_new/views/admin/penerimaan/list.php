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
              <div class="card">
                <h5 class="card-header">Penerimaan Barang Gudang Rumah Tangga</h5>
                <div class="card-body">
                  <div class="demo-inline-spacing">
                    <a href="<?php echo base_url('pengadaan') ?>" class="btn btn-primary">History Penerimaan</a>
                    <a href="<?php echo base_url('penerimaan/kartu_stok') ?>" class="btn btn-primary">Kartu Stock</a>
                  </div>
                </div>
                <div class="card-body">
                  </form>
                  <div class="table-responsive text-nowrap">
                    <table class="table" id="kontrakTable">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Kode</th>
                          <th>No Kontrak</th>
                          <th>Tgl Masa Kontrak</th>
                          <th>Keterangan</th>
                          <th>Termin</th>
                          <th>Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalPenerimaanGudang" tabindex="-1" aria-labelledby="modalPenerimaanGudangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formPenerimaanGudang" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalPenerimaanGudangLabel">Proses Penerimaan Gudang<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" readonly>
                      <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden>
                      <input type="text" class="form-control" id="id_termin" name="id_termin" hidden>
                      <input type="text" class="form-control" id="id_pengadaan" name="id_pengadaan" hidden>
                      <input type="text" class="form-control" id="no_batch" name="no_batch" hidden>
                      <input type="text" class="form-control" id="termin_ke" name="termin_ke" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_barang_terima"> Tanggal Barang Terima</label>
                      <input type="date" class="form-control" id="tgl_barang_terima" name="tgl_barang_terima" readonly>
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarang" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Satuan</th>
                              <th>No Batch</th>
                              <th>Tgl Masuk</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
                              <th>Jumlah</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnBarangMasukGudang">Proses</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalReturToTphp" tabindex="-1" aria-labelledby="modalReturToTphpLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formReturToTphp" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalReturToTphpLabel">Retur Barang Ke TPHP<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrakRetur">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakRetur" name="no_kontrakRetur" readonly>
                      <input type="text" class="form-control" id="no_fakturRetur" name="no_fakturRetur" hidden>
                      <input type="text" class="form-control" id="id_terminRetur" name="id_terminRetur" hidden>
                      <input type="text" class="form-control" id="id_pengadaanRetur" name="id_pengadaanRetur" hidden>
                      <input type="text" class="form-control" id="no_batchRetur" name="no_batchRetur" hidden>
                      <input type="text" class="form-control" id="termin_keRetur" name="termin_keRetur" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_barang_retur"> Tanggal Barang Retur</label>
                      <input type="date" class="form-control" id="tgl_barang_retur" name="tgl_barang_retur">
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarangRetur" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Satuan</th>
                              <th>No Batch</th>
                              <th>Tgl Masuk</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
                              <th>Jumlah</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-warning" id="btnReturToTphp">Retur ke TPHP</button>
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
            let t = $('#kontrakTable').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("penerimaan/getDatatablePenerimaanGudang") ?>',
                type: 'POST'
              },
              columns: [{
                  data: null,
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'id_tbl_termin'
                },
                {
                  data: 'no_kontrak'
                },
                {
                  data: 'tgl_kontrak_range',
                  orderable: false
                },
                {
                  data: 'keterangan',
                  orderable: false
                },
                {
                  data: 'termin_ke'
                },
                {
                  data: 'aksi',
                  orderable: false,
                  searchable: false
                }
              ],
              createdRow: function(row, data, dataIndex) {
                let pageInfo = t.page.info();
                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
              }
            });

            $('#btnBarangMasukGudang').off('click').on('click', function(e) {
              e.preventDefault();

              let jumlahPengadaan = [];
              let kodeBarang = [];
              let harga = [];

              $('input[name="jml_pengadaan[]"]').each(function() {
                jumlahPengadaan.push($(this).val());
              });

              $('input[name="kode_barang[]"]').each(function() {
                kodeBarang.push($(this).val());
              });

              $('input[name="harga[]"]').each(function() {
                harga.push($(this).val());
              });

              let id_kontrak = $('#id_kontrak').val();
              let no_kontrak = $('#no_kontrak').val();
              let no_faktur = $('#no_faktur').val();
              let id_termin = $('#id_termin').val();
              let tgl_terima = $('#tgl_barang_terima').val();
              let no_batch = $('#no_batch').val();
              let id_pengadaan = $('#id_pengadaan').val();
              let termin_ke = $('#termin_ke').val();

              $.ajax({
                url: '<?= base_url("penerimaan/prosesPengadaan") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id_kontrak: id_kontrak,
                  no_kontrak: no_kontrak,
                  no_batch: no_batch,
                  id_termin: id_termin,
                  no_faktur: no_faktur,
                  tgl_terima: tgl_terima,
                  jml_pengadaan: jumlahPengadaan,
                  kode_barang: kodeBarang,
                  id_pengadaan: id_pengadaan,
                  termin_ke: termin_ke,
                  harga: harga
                },
                success: function(response) {
                  if (response.status === true) {
                    showSuccessToast('Data barang berhasil disimpan!');
                    $('#modalPenerimaanGudang').modal('hide');
                    $('#formPenerimaanGudang')[0].reset();
                    $('#tableDetailBarang tbody').empty();
                    $('#kontrakTable').DataTable().ajax.reload();
                  } else {
                    showErrorToast(response.message || 'Gagal menyimpan barang!');
                  }
                },
                error: function(xhr, status, error) {
                  showErrorToast('Terjadi kesalahan saat menyimpan!');
                }
              });
            });


            $('#btnReturToTphp').off('click').on('click', function(e) {
              e.preventDefault();

              let jumlahPengadaan = [];
              let kodeBarang = [];
              let harga = [];

              $('input[name="jml_pengadaan[]"]').each(function() {
                jumlahPengadaan.push($(this).val());
              });

              $('input[name="kode_barang[]"]').each(function() {
                kodeBarang.push($(this).val());
              });

              $('input[name="harga[]"]').each(function() {
                harga.push($(this).val());
              });

              let id_kontrak = $('#id_kontrakRetur').val();
              let no_kontrak = $('#no_kontrakRetur').val();
              let no_faktur = $('#no_fakturRetur').val();
              let id_termin = $('#id_terminRetur').val();
              let tgl_terima = $('#tgl_barang_Retur').val();
              let no_batch = $('#no_batchRetur').val();
              let id_pengadaan = $('#id_pengadaanRetur').val();
              let termin_ke = $('#termin_keRetur').val();

              $.ajax({
                url: '<?= base_url("penerimaan/prosesReturTPHP") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id_kontrak: id_kontrak,
                  no_kontrak: no_kontrak,
                  no_batch: no_batch,
                  id_termin: id_termin,
                  no_faktur: no_faktur,
                  tgl_terima: tgl_terima,
                  jml_pengadaan: jumlahPengadaan,
                  kode_barang: kodeBarang,
                  id_pengadaan: id_pengadaan,
                  termin_ke: termin_ke,
                  harga: harga
                },
                success: function(response) {
                  if (response.status === true) {
                    showSuccessToast('Data barang berhasil diretur!');
                    $('#modalReturToTphp').modal('hide');
                    $('#formReturToTphp')[0].reset();
                    $('#tableDetailBarangRetur tbody').empty();
                    $('#kontrakTable').DataTable().ajax.reload();
                  } else {
                    showErrorToast(response.message || 'Gagal menyimpan barang!');
                  }
                },
                error: function(xhr, status, error) {
                  showErrorToast('Terjadi kesalahan saat menyimpan!');
                }
              });
            });

          });

          let daftarBarangMasuk = [];

          // function prosesPenerimaanGudang(id, termin_ke) {
          //   daftarBarangMasuk = [];

          //   $('#tableDetailBarang tbody').empty();
          //   $.ajax({
          //     url: '<?= base_url("penerimaan/viewPenerimaanBarang") ?>',
          //     type: 'POST',
          //     data: {
          //       id: id,
          //       termin_ke: termin_ke
          //     },
          //     dataType: 'json',
          //     success: function(response) {
          //       $('#formPenerimaanGudang')[0].reset();
          //       $('#modalPenerimaanGudang').modal('show');
          //       var currentDate = new Date().toISOString().split('T')[0];
          //       $('#tgl_barang_terima').val(currentDate);
          //       $('#no_faktur').val(response.kontrak.no_faktur);
          //       $('#no_kontrak').val(response.kontrak.no_kontrak);
          //       $('#id_kontrakProses').val(response.kontrak.id_kontrak);
          //       $('#no_batch').val(response.no_batch);
          //       $('#id_pengadaan').val(response.id_pengadaan);
          //       $('#id_termin').val(response.kontrak.id_termin);
          //       $('#termin_ke').val(response.barang_penerimaan[0].termin_ke);

          //       $('#tableDetailBarang tbody').empty();

          //       $.each(response.barang_penerimaan, function(index, item) {
          //         if (parseFloat(item.jml_terima) <= 0 || isNaN(parseFloat(item.jml_terima))) {
          //           return;
          //         }
          //         var tgl_terima = item.tgl_terima.split('-').reverse().join('-');
          //         var subtotal = parseFloat(item.jml_terima) * parseFloat(item.harga);

          //         var row = `
          //                     <tr>
          //                       <td>${index + 1}</td>
          //                       <td>${item.kode_barang}<input type="hidden" name="kode_barang[]" value="${item.kode_barang}"></td>
          //                       <td>${item.nama_barang}</td>
          //                       <td>${item.satuan}</td>
          //                       <td>${response.no_batch}</td>
          //                       <td>${tgl_terima}</td>
          //                       <td>${parseFloat(item.harga).toLocaleString('id-ID')}<input type="hidden" name="harga[]" value="${item.harga}"></td>
          //                       <td>${subtotal.toLocaleString('id-ID')}</td>
          //                       <td>${item.jml_terima}<input type="hidden" name="jml_pengadaan[]" value="${item.jml_terima}"></td>
          //                     </tr>
          //                   `;

          //         $('#tableDetailBarang tbody').append(row);
          //       });
          //     }
          //   });
          // }

          function prosesPenerimaanGudang(btn, id, termin_ke) {
            Loading.btn(btn, true, {
              text: 'Memuat...',
              size: 'sm',
              keepWidth: true
            });
            const blkId = Loading.block('#cardPenerimaanGudang', {
              text: 'Mengambil data penerimaan...'
            });

            daftarBarangMasuk = [];
            $('#tableDetailBarang tbody').empty();

            $.ajax({
                url: '<?= base_url("penerimaan/viewPenerimaanBarang") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id: id,
                  termin_ke: termin_ke
                }
              })
              .done(function(response) {
                if (!response || !response.kontrak) {
                  showToast('Data tidak ditemukan.', 'danger');
                  return;
                }

                $('#formPenerimaanGudang')[0].reset();
                $('#modalPenerimaanGudang').modal('show');

                const currentDate = new Date().toISOString().split('T')[0];
                $('#tgl_barang_terima').val(currentDate);

                $('#no_faktur').val(response.kontrak.no_faktur || '');
                $('#no_kontrak').val(response.kontrak.no_kontrak || '');
                $('#id_kontrakProses').val(response.kontrak.id_kontrak || id);
                $('#no_batch').val(response.no_batch || '');
                $('#id_pengadaan').val(response.id_pengadaan || '');
                $('#id_termin').val(response.kontrak.id_termin || '');
                if (response.barang_penerimaan && response.barang_penerimaan.length) {
                  $('#termin_ke').val(response.barang_penerimaan[0].termin_ke || termin_ke);
                } else {
                  $('#termin_ke').val(termin_ke);
                }

                const nf = new Intl.NumberFormat('id-ID');
                $('#tableDetailBarang tbody').empty();

                if (!response.barang_penerimaan || !response.barang_penerimaan.length) {
                  $('#tableDetailBarang tbody').append(
                    '<tr><td colspan="9" class="text-center text-muted">Tidak ada data barang untuk termin ini.</td></tr>'
                  );
                  return;
                }

                $.each(response.barang_penerimaan, function(index, item) {
                  const jmlTerima = Number(item.jml_terima) || 0;
                  const harga = Number(item.harga) || 0;
                  if (jmlTerima <= 0) return;

                  const tglRaw = item.tgl_terima || currentDate;
                  const tglView = tglRaw.split('-').reverse().join('-');

                  const subtotal = jmlTerima * harga;

                  const row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>${item.kode_barang}<input type="hidden" name="kode_barang[]" value="${item.kode_barang}"></td>
                                <td>${item.nama_barang || ''}</td>
                                <td>${item.satuan || ''}</td>
                                <td>${response.no_batch || ''}</td>
                                <td>${tglView}</td>
                                <td>${nf.format(harga)}<input type="hidden" name="harga[]" value="${harga}"></td>
                                <td>${nf.format(subtotal)}</td>
                                <td>${nf.format(jmlTerima)}<input type="hidden" name="jml_pengadaan[]" value="${jmlTerima}"></td>
                              </tr>
                            `;
                  $('#tableDetailBarang tbody').append(row);
                });
              })
              .fail(function() {
                showToast('Gagal mengambil data dari server.', 'danger');
              })
              .always(function() {
                Loading.btn(btn, false);
                Loading.unblock('#cardPenerimaanGudang', blkId);
              });
          }


          function lihatPenerimaanGudang(btn, id, termin_ke) {
            Loading.btn(btn, true, {
              text: 'Memuat...',
              size: 'sm',
              keepWidth: true
            });
            const blkId = Loading.block('#cardPenerimaanGudang', {
              text: 'Mengambil data penerimaan...'
            });

            daftarBarangMasuk = [];
            $('#tableDetailBarang tbody').empty();

            $.ajax({
                url: '<?= base_url("penerimaan/viewPenerimaanBarang") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id: id,
                  termin_ke: termin_ke
                }
              })
              .done(function(response) {
                if (!response || !response.kontrak) {
                  showToast('Data tidak ditemukan.', 'danger');
                  return;
                }
                $('#btnBarangMasukGudang').hide();
                $('#btnBarangMasukGudang').prop('disabled', true);

                $('#formPenerimaanGudang')[0].reset();
                $('#modalPenerimaanGudang').modal('show');

                const currentDate = new Date().toISOString().split('T')[0];
                $('#tgl_barang_terima').val(currentDate);

                $('#no_faktur').val(response.kontrak.no_faktur || '');
                $('#no_kontrak').val(response.kontrak.no_kontrak || '');
                $('#id_kontrakProses').val(response.kontrak.id_kontrak || id);
                $('#no_batch').val(response.no_batch || '');
                $('#id_pengadaan').val(response.id_pengadaan || '');
                $('#id_termin').val(response.kontrak.id_termin || '');
                if (response.barang_penerimaan && response.barang_penerimaan.length) {
                  $('#termin_ke').val(response.barang_penerimaan[0].termin_ke || termin_ke);
                } else {
                  $('#termin_ke').val(termin_ke);
                }

                const nf = new Intl.NumberFormat('id-ID');
                $('#tableDetailBarang tbody').empty();

                if (!response.barang_penerimaan || !response.barang_penerimaan.length) {
                  $('#tableDetailBarang tbody').append(
                    '<tr><td colspan="9" class="text-center text-muted">Tidak ada data barang untuk termin ini.</td></tr>'
                  );
                  return;
                }

                $.each(response.barang_penerimaan, function(index, item) {
                  const jmlTerima = Number(item.jml_terima) || 0;
                  const harga = Number(item.harga) || 0;
                  if (jmlTerima <= 0) return;

                  const tglRaw = item.tgl_terima || currentDate;
                  const tglView = tglRaw.split('-').reverse().join('-');

                  const subtotal = jmlTerima * harga;

                  const row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>${item.kode_barang}<input type="hidden" name="kode_barang[]" value="${item.kode_barang}"></td>
                                <td>${item.nama_barang || ''}</td>
                                <td>${item.satuan || ''}</td>
                                <td>${response.no_batch || ''}</td>
                                <td>${tglView}</td>
                                <td>${nf.format(harga)}<input type="hidden" name="harga[]" value="${harga}"></td>
                                <td>${nf.format(subtotal)}</td>
                                <td>${nf.format(jmlTerima)}<input type="hidden" name="jml_pengadaan[]" value="${jmlTerima}"></td>
                              </tr>
                            `;
                  $('#tableDetailBarang tbody').append(row);
                });
              })
              .fail(function() {
                showToast('Gagal mengambil data dari server.', 'danger');
              })
              .always(function() {
                Loading.btn(btn, false);
                Loading.unblock('#cardPenerimaanGudang', blkId);
              });
          }


          function returToTphp(btn, id, termin_ke) {
            Loading.btn(btn, true, {
              text: 'Memuat...',
              size: 'sm',
              keepWidth: true
            });
            const blkId = Loading.block('#cardPenerimaanGudang', {
              text: 'Mengambil data penerimaan...'
            });

            daftarBarangMasuk = [];
            $('#tableDetailBarangRetur tbody').empty();

            $.ajax({
                url: '<?= base_url("penerimaan/viewPenerimaanBarang") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id: id,
                  termin_ke: termin_ke
                }
              })
              .done(function(response) {
                if (!response || !response.kontrak) {
                  showToast('Data tidak ditemukan.', 'danger');
                  return;
                }

                $('#formReturToTphp')[0].reset();
                $('#modalReturToTphp').modal('show');

                const currentDate = new Date().toISOString().split('T')[0];
                $('#tgl_barang_retur').val(currentDate);

                $('#no_fakturRetur').val(response.kontrak.no_faktur || '');
                $('#no_kontrakRetur').val(response.kontrak.no_kontrak || '');
                $('#id_kontrakProsesRetur').val(response.kontrak.id_kontrak || id);
                $('#no_batchRetur').val(response.no_batch || '');
                $('#id_pengadaanRetur').val(response.id_pengadaan || '');
                $('#id_terminRetur').val(response.kontrak.id_termin || '');
                if (response.barang_penerimaan && response.barang_penerimaan.length) {
                  $('#termin_keRetur').val(response.barang_penerimaan[0].termin_ke || termin_ke);
                } else {
                  $('#termin_keRetur').val(termin_ke);
                }

                const nf = new Intl.NumberFormat('id-ID');
                $('#tableDetailBarangRetur tbody').empty();

                if (!response.barang_penerimaan || !response.barang_penerimaan.length) {
                  $('#tableDetailBarangRetur tbody').append(
                    '<tr><td colspan="9" class="text-center text-muted">Tidak ada data barang untuk termin ini.</td></tr>'
                  );
                  return;
                }

                $.each(response.barang_penerimaan, function(index, item) {
                  const jmlTerima = Number(item.jml_terima) || 0;
                  const harga = Number(item.harga) || 0;
                  if (jmlTerima <= 0) return;

                  const tglRaw = item.tgl_terima || currentDate;
                  const tglView = tglRaw.split('-').reverse().join('-');

                  const subtotal = jmlTerima * harga;

                  const row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>${item.kode_barang}<input type="hidden" name="kode_barang[]" value="${item.kode_barang}"></td>
                                <td>${item.nama_barang || ''}</td>
                                <td>${item.satuan || ''}</td>
                                <td>${response.no_batch || ''}</td>
                                <td>${tglView}</td>
                                <td>${nf.format(harga)}<input type="hidden" name="harga[]" value="${harga}"></td>
                                <td>${nf.format(subtotal)}</td>
                                <td>${nf.format(jmlTerima)}<input type="hidden" name="jml_pengadaan[]" value="${jmlTerima}"></td>
                              </tr>
                            `;
                  $('#tableDetailBarangRetur tbody').append(row);
                });
              })
              .fail(function() {
                showToast('Gagal mengambil data dari server.', 'danger');
              })
              .always(function() {
                Loading.btn(btn, false);
                Loading.unblock('#cardPenerimaanGudang', blkId);
              });
          }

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
        </script>
        <?php $this->load->view("template/footer.php") ?>