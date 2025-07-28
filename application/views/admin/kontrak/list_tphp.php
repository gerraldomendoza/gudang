<?php $this->load->view("template/head.php") ?>
<style>
  .custom-bordered tbody tr {
    border-bottom: 1px solid #dee2e6;
  }
</style>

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
              <h5 class="card-header">Panel Kontrak</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">

                  <?php if ($this->session->userdata('level') == 'PPK' || $this->session->userdata('level') == 'Super Admin') : ?>
                    <a href="<?php echo base_url('kontrak/create') ?>" class="btn btn-success">Tambah Kontrak</a>
                  <?php endif; ?>
                  <!-- <a href="<?php echo base_url('kontrak/listRetur') ?>" class="btn btn-warning">Lihat Retur</a> -->
                  <?php if ($this->session->userdata('level') == 'TPHP' || $this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'PPK') : ?>
                    <a href="<?php echo base_url('kontrak/tableKontrakMasuk') ?>" class="btn btn-secondary">Lihat Faktur Barang Masuk</a>
                  <?php endif; ?>

                </div>
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('laporan/penerimaan') ?>" class="btn btn-primary">Cetak Laporan Penerimaan</a>
                </div>
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('laporan/penerimaanPertanggal') ?>" class="btn btn-primary">Cetak Laporan Penerimaan per Tanggal</a>
                </div>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Data Kontrak</h5>
              <div class="card-body">
                <div class="table-responsive text" id="kontrakTableTphp">
                  <table id="tblKontrakTermin" class="table table-hover custom-bordered">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>No Kontrak</th>
                        <th>Tgl Kontrak</th>
                        <th>Supplier</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                  <!-- <div class="pagination-links">
                  <?php echo $links; ?>
                </div> -->
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id="modalProsesBarang" tabindex="-1" aria-labelledby="modalProsesBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formProsesBarang" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalProsesBarangLabel">Proses Barang Masuk<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakProses" name="no_kontrak" readonly>
                      <input type="text" class="form-control" id="no_fakturProses" name="no_faktur" hidden>
                      <input type="text" class="form-control" id="id_kontrakProses" name="id_kontrak" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranProses" name="kode_anggaranProses" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak">Tanggal Awal Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_awalProses" name="tgl_kontrak_awalProses" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak"> Tanggal Akhir Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_akhirProses" name="tgl_kontrak_akhirProses" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="text" class="form-control" id="jml_terminProses" name="jml_terminProses" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="termin_ke">Termin Ke</label>
                      <input type="text" class="form-control" id="termin_ke" name="termin_ke" readonly>
                      <input type="text" class="form-control" id="id_termin" name="id_termin" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="nama_supplier">Supplier</label>
                      <input type="text" class="form-control" id="nama_supplierProses" name="nama_supplierProses" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_barang_terima"> Tanggal Barang Terima</label>
                      <input type="date" class="form-control" id="tgl_barang_terimaProses" name="tgl_barang_terimaProses" readonly>
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarang" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Jumlah Barang Dikontrak</th>
                              <th>Jumlah Sudah Diterima</th>
                              <th>Sisa</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
                              <th>Jumlah Barang Masuk</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnBarangMasuk">Simpan</button>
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
            let t = $('#tblKontrakTermin').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("kontrak/getDataKontrakTermin") ?>',
                type: 'POST'
              },
              columns: [{
                  data: null,
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'no_kontrak'
                },
                {
                  data: 'tgl_kontrak_awal'
                },
                {
                  data: 'nama_supplier'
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

            $('#kode_barang').on('click', function() {
              $(this).select2('open');
            });

            // $('#btnBarangMasuk').off('click').on('click', function(e) {
            //   e.preventDefault();

            //   let jumlahMasuk = [];
            //   let kodeBarang = [];
            //   let harga = [];

            //   $('input[name="jumlah_masuk[]"]').each(function() {
            //     jumlahMasuk.push($(this).val());
            //   });

            //   $('input[name="kode_barang[]"]').each(function() {
            //     kodeBarang.push($(this).val());
            //   });

            //   $('input[name="harga[]"]').each(function() {
            //     harga.push($(this).val());
            //   });

            //   let id_kontrak = $('#id_kontrakProses').val();
            //   let termin_ke = $('#termin_ke').val();
            //   let no_faktur = $('#no_fakturProses').val();
            //   let id_termin = $('#id_termin').val();
            //   let tgl_terima = $('#tgl_barang_terimaProses').val();

            //   $.ajax({
            //     url: '<?= base_url("kontrak/simpanBarangMasukTermin") ?>',
            //     type: 'POST',
            //     dataType: 'json',
            //     data: {
            //       id_kontrak: id_kontrak,
            //       termin_ke: termin_ke,
            //       id_termin: id_termin,
            //       no_faktur: no_faktur,
            //       tgl_terima: tgl_terima,
            //       jumlah_masuk: jumlahMasuk,
            //       kode_barang: kodeBarang,
            //       harga: harga
            //     },
            //     success: function(response) {
            //       if (response.status === true) {
            //         showSuccessToast('Data barang berhasil disimpan!');
            //         $('#modalProsesBarang').modal('hide');
            //         $('#formProsesBarang')[0].reset();
            //         $('#tableDetailBarang tbody').empty();
            //         $('#tblKontrakTermin').DataTable().ajax.reload();
            //       } else {
            //         showErrorToast(response.message || 'Gagal menyimpan barang!');
            //       }
            //     },
            //     error: function(xhr, status, error) {
            //       showErrorToast('Terjadi kesalahan saat menyimpan!');
            //     }
            //   });
            // });

            $('#btnBarangMasuk').off('click').on('click', function(e) {
              e.preventDefault();

              let jumlahMasuk = [];
              let kodeBarang = [];
              let harga = [];
              let jmlBrgKontrak = [];
              let pesanErrors = [];

              $('#tableDetailBarang tbody tr').each(function(index) {
                const inputJumlah = $(this).find('input[name="jumlah_masuk[]"]');
                const inputKode = $(this).find('input[name="kode_barang[]"]');
                const inputHarga = $(this).find('input[name="harga[]"]');
                const maxTermin = $(this).find('input[name="max_termin[]"]').val();
                const terminKe = $(this).find('input[name="termin_ke[]"]').val();
                const jumlahBarangDikontrak = $(this).find('input[name="jumlah_brg_kontrak[]"]').val();

                const jumlahStr = inputJumlah.val();
                const jumlah = parseInt(jumlahStr);
                const max = parseInt(inputJumlah.attr('max')) || 0;
                const kode = inputKode.val();
                const maxTerminValue = parseInt(maxTermin) || 0;
                const terminKeValue = parseInt(terminKe) || 0;

                if (jumlahStr === '' || isNaN(jumlah)) {
                  pesanErrors.push(`Jumlah barang untuk ${kode} tidak boleh kosong.`);
                } else {
                  if (terminKeValue === maxTerminValue) {
                    if (jumlah < max) {
                      pesanErrors.push(`Ini adalah termin akhir, Jumlah barang untuk ${kode} tidak boleh kurang dari sisa barang (${max}).`);
                    }
                  }

                  if (jumlah < 0) {
                    pesanErrors.push(`Jumlah barang untuk ${kode} tidak boleh negatif.`);
                  }

                  if (jumlah > max) {
                    pesanErrors.push(`Jumlah barang untuk ${kode} melebihi jumlah dikontrak (${max}).`);
                  }


                }
                jmlBrgKontrak.push(jumlahBarangDikontrak);
                jumlahMasuk.push(jumlah);
                kodeBarang.push(kode);
                harga.push(inputHarga.val());
              });

              if (pesanErrors.length > 0) {
                const pesanGabungan = pesanErrors.join('</br>'); // pisahkan dengan baris baru
                showErrorToast(pesanGabungan);
                return;
              }


              let id_kontrak = $('#id_kontrakProses').val();
              let termin_ke = $('#termin_ke').val();
              let no_faktur = $('#no_fakturProses').val();
              let id_termin = $('#id_termin').val();
              let tgl_terima = $('#tgl_barang_terimaProses').val();

              $.ajax({
                url: '<?= base_url("kontrak/simpanBarangMasukTermin") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id_kontrak: id_kontrak,
                  termin_ke: termin_ke,
                  id_termin: id_termin,
                  no_faktur: no_faktur,
                  tgl_terima: tgl_terima,
                  jml_brg_kontrak: jmlBrgKontrak,
                  jumlah_masuk: jumlahMasuk,
                  kode_barang: kodeBarang,
                  harga: harga
                },
                success: function(response) {
                  if (response.status === true) {
                    showSuccessToast('Data barang berhasil disimpan!');
                    $('#modalProsesBarang').modal('hide');
                    $('#formProsesBarang')[0].reset();
                    $('#tableDetailBarang tbody').empty();
                    $('#tblKontrakTermin').DataTable().ajax.reload();
                  } else {
                    showErrorToast(response.message || 'Gagal menyimpan barang!');
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan saat menyimpan!');
                }
              });
            });


          });
          let daftarBarangMasuk = [];

          function prosesBarangMasuk(id) {
            daftarBarangMasuk = [];

            $('#tableDetailBarang tbody').empty();
            $.ajax({
              url: '<?= base_url("kontrak/viewProsesBarang") ?>',
              type: 'POST',
              data: {
                id: id
              },
              dataType: 'json',
              success: function(response) {
                $('#formProsesBarang')[0].reset();
                $('#modalProsesBarang').modal('show');
                var currentDate = new Date().toISOString().split('T')[0];
                $('#tgl_barang_terimaProses').val(currentDate);
                $('#no_fakturProses').val(response.kontrak.no_faktur);
                $('#no_kontrakProses').val(response.kontrak.no_kontrak);
                $('#id_kontrakProses').val(response.kontrak.id_kontrak);
                $('#tgl_kontrak_awalProses').val(response.kontrak.tgl_kontrak_awal);
                $('#tgl_kontrak_akhirProses').val(response.kontrak.tgl_kontrak_akhir);
                $('#kode_anggaranProses').val(response.kontrak.kode_anggaran);

                $('#jml_terminProses').val(response.termin[0].jml_termin);
                $('#termin_ke').val(response.termin_ke.termin_ke);
                $('#id_termin').val(response.termin_ke.id_termin);

                $('#nama_supplierProses').val(response.dataSupplier.nama_supplier);

                $('#tableDetailBarang tbody').empty();

                $.each(response.barang, function(index, item) {
                  var subtotal = parseFloat(item.jml_brg_kontrak) * parseFloat(item.harga);
                  var maxTermin = parseInt(response.maxTermin.termin_ke) || 0;
                  var maxInput = 0;
                  var textInput = 0;

                  if (item.termin_ke == maxTermin) {
                    textInput = item.sisa;
                  }

                  if (item.sisa > 0) {
                    maxInput = item.sisa;
                  } else {
                    maxInput = item.jml_brg_kontrak;
                  }

                  var row = `
                              <tr>
                                <td>${index + 1}</td>
                                <td>${item.kode_barang}</td>
                                <td>${item.nama_barang}</td>
                                <td>${item.jml_brg_kontrak}</td>
                                <td>${item.jml_terima ?? 0}</td>
                                <td>${item.sisa ?? 0}</td>
                                <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td>
                                <td>${subtotal.toLocaleString('id-ID')}</td>
                                <td>
                                  <input type="hidden" name="jumlah_brg_kontrak[]" value="${item.jml_brg_kontrak}">
                                  <input type="number" name="jumlah_masuk[]" class="form-control jumlah_masuk" min="0" max="${maxInput }" value="${textInput}">
                                  <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
                                  <input type="hidden" name="termin_ke[]" value="${item.termin_ke}">
                                  <input type="hidden" name="max_termin[]" value="${maxTermin}">
                                  <input type="hidden" name="harga[]" value="${item.harga}">
                                </td>
                              </tr>
                            `;

                  $('#tableDetailBarang tbody').append(row);
                });
              }
            });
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