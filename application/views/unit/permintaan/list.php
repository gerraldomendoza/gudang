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
        <?php
        $hari_ini = date('j');
        $bulan_ini = (int) date('n');
        $terkunci = $hari_ini > 20 && $bulan_ini !== 12;
        ?>

        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-xl">
                <div class="card mb-4">
                  <h5 class="card-header">Panel Permintaan Barang</h5>
                  <div class="card-body">
                    <!-- <div class="demo-inline-spacing">
                      <?php //if ($permintaan_belum_diproses > 0) { 
                      ?>
                        <a id="tambah-permintaan1" href="#" onclick="showWarningToast('Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!');" class="btn btn-secondary">Tambah Permintaan</a>
                      <?php // } else { 
                      ?>
                        <a id="tambah-permintaan" href="<?php echo base_url('permintaan/create'); ?>" class="btn btn-primary">Tambah Permintaan</a>
                      <?php //} 
                      ?>
                    </div> -->

                    <div class="demo-inline-spacing">
                      <?php if ($terkunci) { ?>
                        <a id="tambah-permintaan1" href="#" class="btn btn-secondary" onclick="alertTambahPermintaanSukuCadang()">Tambah Permintaan</a>
                      <?php } elseif ($permintaan_belum_diproses > 0) { ?>
                        <a id="tambah-permintaan2" href="#" onclick="showWarningToast('Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!');" class="btn btn-secondary">Tambah Permintaan</a>
                      <?php } else { ?>
                        <a id="tambah-permintaan" href="<?php echo base_url('permintaan/create'); ?>" class="btn btn-primary">Tambah Permintaan</a>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card">
                <h5 class="card-header"><strong>List Permintaan Barang</strong></h5>
                <div class="card-body">
                  <form id="searchForm" class="form-inline">
                    <div class="row mb-3">
                      <div class="col-sm-8">
                      </div>
                      <div class="col-sm-4">
                        <div class="input-group input-group-merge">
                          <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                          <input type="text" id="search" name="search" class="form-control" placeholder="Search" value="">
                        </div>
                      </div>
                    </div>
                </div>
                </form>
                <div class="table-responsive text-nowrap" id="permintaanTable">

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

          <div class="modal fade" id="modalInputPermintaanSukuCadang" tabindex="-1" aria-labelledby="modalInputPermintaanSukuCadangLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
              <div class="modal-content">
                <form id="formInputPermintaanSukuCadang" enctype="multipart/form-data" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title" id="modalInputPermintaanSukuCadangLabel">Tambah Permintaan Suku Cadang
                      <td for="smallInput" class="form-label">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label" for="unit">Unit</label>
                        <input type="text" class="form-control" id="unit" name="unit" value="<?php echo $this->session->userdata('unit_asal'); ?>" readonly>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label" for="tgl_permintaanSK">Tanggal Permintaan</label>
                        <input type="text" class="form-control" id="tgl_permintaanSK" name="tgl_permintaanSK" value="<?php echo date('d-m-Y') ?>" readonly>
                      </div>
                    </div>

                    <div class="row g-3 align-items-end mt-1">
                      <div class="col-12 col-md-7">
                        <label class="form-label" for="kode_barangSK">Pilih Barang</label>
                        <select class="form-select w-100" id="kode_barangSK" name="kode_barangSK" aria-describedby="kodeBarangSKHelp"></select>

                        <div id="kodeBarangSKHelp" class="form-text mb-0">
                          Barang yang muncul hanya jenis / kategori <em>Suku Cadang</em>.
                        </div>
                        <input type="hidden" id="stok_globalSK" name="stok_globalSK">
                      </div>

                      <div class="col-6 col-md-3">
                        <label class="form-label" for="jumlah_permintaanSK">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah_permintaanSK" name="jumlah_permintaanSK" placeholder="0" min="0" step="1" autocomplete="off">

                        <div class="form-text invisible mb-0">placeholder</div>
                      </div>

                      <div class="col-6 col-md-2">
                        <div class="d-grid d-md-flex gap-2">
                          <button type="button" class="btn btn-primary" id="btnTambahSK" onclick="tambahBarangSK()">Tambah</button>
                          <button type="button" id="btnBatal" class="btn btn-secondary d-none" onclick="batalEditSK()">Batal</button>
                        </div>

                        <div class="form-text invisible mb-0">placeholder</div>
                      </div>
                    </div>


                    <div class="row mt-3">
                      <div class="col-12">
                        <div class="table-responsive text-wrap">
                          <table id="tableDetailPermintaanSK" class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                              <tr>
                                <th style="width:60px">No</th>
                                <th style="width:160px">Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width:160px">Jumlah Permintaan</th>
                                <th style="width:120px">Aksi</th>
                              </tr>
                            </thead>
                            <tbody></tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="btnInputPermintaanSukuCadang">Ajukan Permintaan</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="modal fade" id="modalEditPermintaan" tabindex="-1" aria-labelledby="modalEditPermintaanLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
              <div class="modal-content">
                <form id="formEditPermintaan" enctype="multipart/form-data" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title" id="modalEditPermintaanLabel">Edit Permintaan<td for="smallInput" class="form-label">
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label" for="id_permintaan">ID Permintaan</label>
                        <input type="text" class="form-control" id="id_permintaan" name="id_permintaan" readonly>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label" for="tgl_permintaan">Tanggal Permintaan</label>
                        <input type="text" class="form-control" id="tgl_permintaan" name="tgl_permintaan" readonly>
                      </div>
                    </div>

                    <!-- Baris input barang -->
                    <div class="row g-3 align-items-end mt-1">
                      <div class="col-12 col-md-7">
                        <label class="form-label" for="kode_barang">Pilih Barang</label>
                        <select class="form-select w-100" id="kode_barang" name="kode_barang"></select>
                        <input type="hidden" id="stok_global" name="stok_global">
                      </div>
                      <div class="col-6 col-md-3">
                        <label class="form-label" for="jumlah_permintaan">Jumlah</label>
                        <input type="number" class="form-control" id="jumlah_permintaan" name="jumlah_permintaan" placeholder="0" min="0" step="1" autocomplete="off">
                      </div>
                      <div class="col-6 col-md-2">
                        <div class="d-grid d-md-flex gap-2">
                          <button type="button" class="btn btn-primary" id="btnTambah" onclick="tambahBarang()">Tambah</button>
                          <button type="button" id="btnBatal" class="btn btn-secondary d-none" onclick="batalEdit()">Batal</button>
                        </div>
                      </div>
                    </div>

                    <!-- Tabel detail -->
                    <div class="row mt-3">
                      <div class="col-12">
                        <div class="table-responsive text-wrap">
                          <!-- perbaikan: text-wrap, bukan text-warp -->
                          <table id="tableDetailPermintaan" class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                              <tr>
                                <th style="width:60px">No</th>
                                <th style="width:160px">Kode Barang</th>
                                <th>Nama Barang</th>
                                <th style="width:160px">Jumlah Permintaan Sebelumnya</th>
                                <th style="width:220px">Ubah Jumlah Permintaan</th>
                                <th style="width:120px">Aksi</th>
                              </tr>
                            </thead>
                            <tbody></tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="btnEditPermintaan">Perbaharui Permintaan</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header py-2">
                  <h6 class="modal-title" id="confirmDeleteLabel">Konfirmasi</h6>
                </div>
                <div class="modal-body">
                  Yakin ingin menghapus barang ini dari daftar permintaan?
                </div>
                <div class="modal-footer py-2">
                  <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                  <button type="button" class="btn btn-danger btn-sm" id="btnConfirmYes">Hapus</button>
                </div>
              </div>
            </div>
          </div>

          <div class="modal fade" id="confirmInputPermintaanSukuCadang" tabindex="-1" aria-labelledby="confirmInputPermintaanSukuCadangLabel" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header ">
                  <h4 class="modal-title" id="confirmInputPermintaanSukuCadangLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
                </div>
                <div class="modal-body">
                  <h5>Anda tidak dapat melakukan permintaan barang mulai tanggal 21 sampai akhir bulan. Kecuali barang dengan jenis/kategori <strong>Suku Cadang</strong>.
                    </br>
                    </br>
                    <strong style="color: red;">Silahkan klik lanjutkan untuk melakukan permintaan barang jenis/kategori Suku Cadang!</strong>
                  </h5>
                </div>
                <div class="modal-footer ">
                  <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Batal</button>
                  <button type="button" class="btn btn-primary " id="btnConfirmLanjutkan">Lanjutkan</button>
                </div>
              </div>
            </div>
          </div>

          <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-info top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
            <div class="toast-header">
              <i class="bx bxs-warning"></i>
              <div class="me-auto fw-semibold">Alert</div>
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
            document.addEventListener('DOMContentLoaded', function() {
              const now = new Date();
              const day = now.getDate();
              const btn = document.getElementById('tambah-permintaan1');

              if (btn) {
                // Pastikan tidak navigate
                btn.setAttribute('href', '#');
                // Pastikan tidak ada onclick lama yang nembak toast
                btn.removeAttribute('onclick');
                // Pasang handler modal
                btn.addEventListener('click', alertTambahPermintaanSukuCadang);
              }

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
            $(document).ready(function() {
              function loadTable(pageUrl = null) {
                var search = $('#search').val();
                var url = pageUrl ? pageUrl : '<?php echo base_url('permintaan/index_unit'); ?>';
                $.ajax({
                  url: url,
                  data: {
                    search: search
                  },
                  success: function(response) {
                    $('#permintaanTable').html(response);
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

              $('#formEditPermintaan').on('submit', function(e) {
                e.preventDefault();

                $('#hapusContainer').remove();
                const $hc = $('<div id="hapusContainer"></div>');
                daftarHapus.forEach(id => $hc.append(`<input type="hidden" name="hapus_detail[]" value="${id}">`));
                $(this).append($hc);

                $.ajax({
                  url: '<?= base_url("permintaan/simpanEditPermintaan") ?>',
                  type: 'POST',
                  data: $(this).serialize(), // membawa: id_permintaan, id_detail[], jumlah_permintaan[], hapus_detail[], new_kode_barang[], new_jumlah_permintaan[]
                  dataType: 'json',
                  success: function(resp) {
                    if (resp && resp.status) {
                      daftarHapus = []; // reset
                      if (typeof showSuccessToast === 'function') showSuccessToast('Perubahan berhasil disimpan!. Menunggu konfirmasi kepala unit!');
                      // refresh tabel dari server
                      if (resp.detail_permintaan) renderDetailRows(resp.detail_permintaan);

                      $('#modalEditPermintaan').modal('hide');
                      loadTable();
                    } else {
                      showErrorToast(resp && resp.message ? resp.message : 'Gagal menyimpan perubahan');
                    }
                  },
                  error: function() {
                    showErrorToast('Terjadi kesalahan koneksi');
                  }
                });
              });

              $('#formInputPermintaanSukuCadang').on('submit', function(e) {
                e.preventDefault();

                // Validasi minimal 1 baris
                if ($('#tableDetailPermintaanSK tbody tr').length === 0) {
                  return toastWarn('Tambahkan minimal satu barang.');
                }

                // (opsional) validasi qty <= stok per baris (jaga-jaga)
                let over = false;
                $('#tableDetailPermintaanSK tbody tr').each(function() {
                  const stok = parseInt($(this).data('stok') || '0', 10);
                  const qty = parseInt($(this).find('.input-qty').val() || '0', 10);
                  if (stok > 0 && qty > stok) {
                    over = true;
                    return false;
                  }
                });
                if (over) return toastWarn('Ada jumlah yang melebihi stok.');

                // Kirim ke server
                const $form = $(this);
                $.ajax({
                  url: '<?= base_url("permintaan/simpanPermintaanSukuCadang"); ?>',
                  type: 'POST',
                  data: $form.serialize(), // kirim unit, tgl_permintaanSK, kode_barang[], jumlah_permintaan[]
                  dataType: 'json',
                  success: function(resp) {
                    if (resp && resp.status) {
                      toastOK('Permintaan suku cadang diajukan.');
                      $('#modalInputPermintaanSukuCadang').modal('hide');
                      // (opsional) redirect / reload
                      location.reload();
                    } else {
                      toastErr(resp && resp.message ? resp.message : 'Gagal menyimpan permintaan.');
                    }
                  },
                  error: function() {
                    toastErr('Terjadi kesalahan koneksi.');
                  }
                });
              });

              // Enter pada jumlah → trigger tambah
              $('#jumlah_permintaanSK').on('keydown', function(e) {
                if (e.key === 'Enter') {
                  e.preventDefault();
                  $('#btnTambahSK').click();
                }
              });
            });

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

            function editPermintaan(id_permintaan) {
              daftarPermintaan = [];
              daftarHapus = [];

              $('#tableDetailPermintaan tbody').empty();
              $.ajax({
                url: '<?= base_url("permintaan/getEditPermintaan") ?>',
                type: 'POST',
                data: {
                  id_permintaan: id_permintaan
                },
                dataType: 'json',
                success: function(response) {
                  $('#formEditPermintaan')[0].reset();
                  $('#modalEditPermintaan').modal('show');
                  $('#id_permintaan').val(response.permintaan.id_permintaan);
                  $('#tgl_permintaan').val(response.permintaan.tgl_permintaan);
                  $('#kode_barang').val(null).trigger('change');

                  $('#kode_barang').select2({
                    width: '100%',
                    dropdownParent: $('#modalEditPermintaan'),
                    placeholder: 'Ketik nama atau kode barang',
                    ajax: {
                      url: '<?php echo base_url('permintaan/search_barang_permintaan'); ?>',
                      dataType: 'json',
                      delay: 250,
                      data: function(params) {
                        return {
                          q: params.term
                        };
                      },
                      processResults: function(data) {
                        return {
                          results: data.results
                        };
                      },
                      cache: true
                    },
                    minimumInputLength: 2
                  });

                  $('#kode_barang').on('select2:select', function(e) {
                    var kode_barang = e.params.data.id;
                    console.log('Barang dipilih:', kode_barang);

                    $.ajax({
                      url: '<?php echo site_url('permintaan/cari_barang_permintaan'); ?>',
                      type: 'POST',
                      data: {
                        kode_barang: kode_barang
                      },
                      dataType: 'json',
                      success: function(data) {
                        var stok_global = 0;
                        if (data.length > 0) {
                          stok_global = data[0].stok_global;
                        }
                        $('#stok_global').val(stok_global);
                      }
                    });
                  });

                  $('#tableDetailPermintaan tbody').empty();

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
                                <td>
                                  <input type="number" name="jumlah_permintaan[]" class="form-control jumlah_permintaan" value="${item.jumlah_permintaan}">
                                </td>
                                <td>
                                  <div class="btn-group" role="group">
                                    <button type="button" title="Hapus"
                                      class="btn btn-icon btn-danger btn-outline-danger"
                                      onclick="tandaiHapusBarang(${item.id}, this)">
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

            function editPermintaanSukuCadang(id_permintaan) {
              daftarPermintaan = [];
              daftarHapus = [];

              $('#tableDetailPermintaan tbody').empty();
              $.ajax({
                url: '<?= base_url("permintaan/getEditPermintaan") ?>',
                type: 'POST',
                data: {
                  id_permintaan: id_permintaan
                },
                dataType: 'json',
                success: function(response) {
                  $('#formEditPermintaan')[0].reset();
                  $('#modalEditPermintaan').modal('show');
                  $('#id_permintaan').val(response.permintaan.id_permintaan);
                  $('#tgl_permintaan').val(response.permintaan.tgl_permintaan);
                  $('#kode_barang').val(null).trigger('change');

                  $('#kode_barang').select2({
                    width: '100%',
                    dropdownParent: $('#modalEditPermintaan'),
                    placeholder: 'Ketik nama atau kode barang suku cadang',
                    ajax: {
                      url: '<?php echo base_url('permintaan/search_barang_permintaanSukuCadang'); ?>',
                      dataType: 'json',
                      delay: 250,
                      data: function(params) {
                        return {
                          q: params.term
                        };
                      },
                      processResults: function(data) {
                        return {
                          results: data.results
                        };
                      },
                      cache: true
                    },
                    minimumInputLength: 2
                  });

                  $('#kode_barang').on('select2:select', function(e) {
                    var kode_barang = e.params.data.id;

                    $.ajax({
                      url: '<?php echo site_url('permintaan/cari_barang_permintaan'); ?>',
                      type: 'POST',
                      data: {
                        kode_barang: kode_barang
                      },
                      dataType: 'json',
                      success: function(data) {
                        var stok_global = 0;
                        if (data.length > 0) {
                          stok_global = data[0].stok_global;
                        }
                        $('#stok_global').val(stok_global);
                      }
                    });
                  });

                  $('#tableDetailPermintaan tbody').empty();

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
                                <td>
                                  <input type="number" name="jumlah_permintaan[]" class="form-control jumlah_permintaan" value="${item.jumlah_permintaan}">
                                </td>
                                <td>
                                  <div class="btn-group" role="group">
                                    <button type="button" title="Hapus"
                                      class="btn btn-icon btn-danger btn-outline-danger"
                                      onclick="tandaiHapusBarang(${item.id}, this)">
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

            let daftarHapus = []; // id detail yang akan dihapus (staged)

            function renumberRows() {
              $('#tableDetailPermintaan tbody tr').each(function(i) {
                $(this).find('td:first').text(i + 1);
              });
            }

            // RENDER BODY TABEL dari array detail (untuk refresh setelah submit)
            function renderDetailRows(detail) {
              const tbody = $('#tableDetailPermintaan tbody');
              tbody.empty();

              if (!detail || !detail.length) {
                tbody.append('<tr><td colspan="6" class="text-center">Belum ada data</td></tr>');
                return;
              }

              $.each(detail, function(index, item) {
                const row = `
                            <tr>
                              <td>${index + 1}</td>
                              <td>
                                <strong>${item.kode_barang}</strong>
                                <input type="hidden" name="id_detail[]" value="${item.id}">
                              </td>
                              <td>${item.nama_barang}</td>
                              <td>${item.jumlah_permintaan}</td>
                              <td>
                                <input type="number" name="jumlah_permintaan[]" class="form-control jumlah_permintaan"
                                      value="${item.jumlah_permintaan}" min="0" step="1">
                              </td>
                              <td>
                                <div class="btn-group" role="group">
                                  <button type="button" title="Hapus"
                                          class="btn btn-icon btn-danger btn-outline-danger"
                                          onclick="tandaiHapusBarang(${item.id}, this)">
                                    <i class="fa-solid fa-trash"></i>
                                  </button>
                                </div>
                                <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
                              </td>
                            </tr>`;
                tbody.append(row);
              });
            }

            function bsConfirm(message = 'Yakin?') {
              return new Promise((resolve) => {
                const $m = $('#confirmDeleteModal');
                $m.find('.modal-body').text(message);

                $('#btnConfirmYes').off('click');

                let decided = false;
                $('#btnConfirmYes').one('click', function() {
                  decided = true;
                  $m.modal('hide');
                  resolve(true);
                });

                $m.one('hidden.bs.modal', function() {
                  if (!decided) resolve(false);
                });

                $m.modal('show');
              });
            }

            async function tandaiHapusBarang(id_detail, btn) {
              if ($(btn).data('busy')) return;
              const ok = await bsConfirm('Yakin ingin menghapus barang ini dari daftar permintaan?');
              if (!ok) return;

              $(btn).data('busy', true);

              if (daftarHapus.indexOf(id_detail) === -1) daftarHapus.push(id_detail);
              const $tr = $(btn).closest('tr');
              $tr.addClass('table-danger').fadeOut(120, function() {
                $(this).remove();
                renumberRows();
              });
              if (typeof showWarningToast === 'function') showWarningToast('Berhasil hapus barang!');
            }



            function findRowByKode(kode) {
              let found = null;
              $('#tableDetailPermintaan tbody tr').each(function() {
                const kdExisting = $(this).find('input[name="kode_barang[]"]').val();
                const kdNew = $(this).find('input[name="new_kode_barang[]"]').val();
                if (kdExisting === kode || kdNew === kode) {
                  found = $(this);
                  return false;
                }
              });
              return found;
            }

            function tambahBarang() {
              const kode = $('#kode_barang').val();
              const label = ($('#kode_barang').select2('data')[0] || {}).text || '';
              const qty = parseInt($('#jumlah_permintaan').val() || '0', 10);

              if (!kode) {
                showWarningToast('Pilih barang');
                return;
              }
              if (qty <= 0) {
                showWarningToast('Jumlah harus > 0');
                return;
              }

              const existingRow = findRowByKode(kode);
              if (existingRow) {
                const inputNew = existingRow.find('input[name="new_jumlah_permintaan[]"]');
                const inputOld = existingRow.find('input[name="jumlah_permintaan[]"]');
                if (inputNew.length) {
                  inputNew.val(qty).focus();
                } else if (inputOld.length) {
                  inputOld.val(qty).focus();
                }
                showWarningToast('Barang sudah ada, jumlah diperbarui di baris tersebut');
                return;
              }

              const tbody = $('#tableDetailPermintaan tbody');
              const currentLen = tbody.find('tr').length;
              const row = `
                          <tr class="row-baru">
                            <td>${currentLen + 1}</td>
                            <td>
                              <strong>${kode}</strong>
                              <input type="hidden" name="new_kode_barang[]" value="${kode}">
                            </td>
                            <td>${label}</td>
                            <td>0</td>
                            <td>
                              <input type="number" name="new_jumlah_permintaan[]" class="form-control"
                                    value="${qty}" min="0" step="1">
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                <button type="button" title="Batalkan"
                                        class="btn btn-icon btn-secondary btn-outline-secondary"
                                        onclick="batalkanBaru(this)">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                              </div>
                            </td>
                          </tr>`;
              tbody.append(row);
              if (typeof showSuccessToast === 'function') showSuccessToast('Barang ditambahkan ke draft');

              $('#kode_barang').val(null).trigger('change');
              $('#jumlah_permintaan').val('');
              $('#stok_global').val('');
            }

            function batalkanBaru(btn) {
              $(btn).closest('tr').fadeOut(120, function() {
                $(this).remove();
                renumberRows();
              });
            }

            function alertTambahPermintaanSukuCadang(e) {
              if (e) e.preventDefault();

              $('#confirmInputPermintaanSukuCadang').modal('show');

              $('#btnConfirmLanjutkan')
                .off('click.confirm-sc')
                .one('click.confirm-sc', function() {
                  $('#confirmInputPermintaanSukuCadang').modal('hide');
                  openModalInputSukuCadang();
                });
            }


            function openModalInputSukuCadang() {
              $('#formInputPermintaanSukuCadang')[0].reset();
              $('#id_permintaanSK').val('');
              $('#tgl_permintaanSK').val(new Date().toISOString().slice(0, 10));
              $('#tableDetailPermintaanSK tbody').empty();

              $('#kode_barangSK').select2({
                width: '100%',
                dropdownParent: $('#modalInputPermintaanSukuCadang'),
                placeholder: 'Ketik nama atau kode barang',
                ajax: {
                  url: '<?php echo base_url('permintaan/search_barang_permintaanSukuCadang'); ?>',
                  dataType: 'json',
                  delay: 250,
                  data: function(params) {
                    return {
                      q: params.term
                    };
                  },
                  processResults: function(data) {
                    return {
                      results: data.results
                    };
                  },
                  cache: true
                },
                minimumInputLength: 2
              });

              $('#kode_barangSK').on('select2:select', function(e) {
                var kode_barang = e.params.data.id;

                $.ajax({
                  url: '<?php echo site_url('permintaan/cari_barang_permintaan'); ?>',
                  type: 'POST',
                  data: {
                    kode_barang: kode_barang
                  },
                  dataType: 'json',
                  success: function(data) {
                    var stok_global = 0;
                    if (data.length > 0) {
                      stok_global = data[0].stok_global;
                    }
                    $('#stok_globalSK').val(stok_global);
                  }
                });
              });

              $('#modalInputPermintaanSukuCadang').modal('show');
            }

            function renumberRowsSK() {
              $('#tableDetailPermintaanSK tbody tr').each(function(i) {
                $(this).find('td:first').text(i + 1);
              });
            }

            function findRowSKByKode(kode) {
              let $found = null;
              $('#tableDetailPermintaanSK tbody tr').each(function() {
                const kd = $(this).data('kode');
                if (kd === kode) {
                  $found = $(this);
                  return false;
                }
              });
              return $found;
            }

            function toastWarn(msg) {
              if (typeof showWarningToast === 'function') showWarningToast(msg);
            }

            function toastErr(msg) {
              if (typeof showErrorToast === 'function') showErrorToast(msg);
            }

            function toastOK(msg) {
              if (typeof showSuccessToast === 'function') showSuccessToast(msg);
            }

            function tambahBarangSK() {
              const $sel = $('#kode_barangSK');
              const selected = $sel.select2('data')[0];
              const kode = selected ? selected.id : null;
              const label = selected ? selected.text : '';
              const qty = parseInt($('#jumlah_permintaanSK').val() || '0', 10);
              const stok = parseInt($('#stok_globalSK').val() || '0', 10);

              if (!kode) {
                return toastWarn('Pilih barang suku cadang dulu.');
              }
              if (!qty || qty <= 0) {
                return toastWarn('Jumlah harus lebih dari 0.');
              }
              if (stok > 0 && qty > stok) {
                return toastWarn('Jumlah melebihi stok tersedia.');
              }

              // Jika sudah ada baris dengan kode yang sama → update qty
              const $exist = findRowSKByKode(kode);
              if ($exist) {
                const $input = $exist.find('input[name="jumlah_permintaan[]"]');
                $input.val(qty).focus();
                toastWarn('Barang sudah ada di daftar, jumlah diperbarui.');
                return;
              }

              const $tbody = $('#tableDetailPermintaanSK tbody');
              const idx = $tbody.find('tr').length;

              const row = `
                            <tr data-kode="${kode}" data-stok="${stok}">
                              <td>${idx + 1}</td>
                              <td>
                                <strong>${kode}</strong>
                                <input type="hidden" name="kode_barang[]" value="${kode}">
                              </td>
                              <td>${label}</td>
                              <td>
                                <input type="number" class="form-control form-control-sm input-qty"
                                      name="jumlah_permintaan[]" value="${qty}" min="1" step="1">
                              </td>
                              <td>
                                <div class="btn-group" role="group">
                                  <button type="button" title="Hapus" class="btn btn-sm btn-outline-danger"
                                          onclick="hapusBarangSK(this)">
                                    <i class="fa-solid fa-trash"></i>
                                  </button>
                                </div>
                              </td>
                            </tr>`;
              $tbody.append(row);
              renumberRowsSK();

              // reset input pilih
              $sel.val(null).trigger('change');
              $('#jumlah_permintaanSK').val('');
              $('#stok_globalSK').val('');
              toastOK('Barang ditambahkan ke draft.');
            }

            function hapusBarangSK(btn) {
              const $tr = $(btn).closest('tr');
              $tr.fadeOut(120, function() {
                $(this).remove();
                renumberRowsSK();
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
