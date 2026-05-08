<table class="table table-hover">
  <thead>
    <tr>
      <th for="smallInput" class="form-label">No</th>
      <th for="smallInput" class="form-label">No Kontrak</th>
      <th for="smallInput" class="form-label">No Faktur</th>
      <th for="smallInput" class="form-label">Masa Kontrak</th>
      <th for="smallInput" class="form-label">Jumlah Termin</th>
      <th for="smallInput" class="form-label">Created at</th>
      <th for="smallInput" class="form-label">Status</th>
      <th for="smallInput" class="form-label">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1 + $page;
    foreach ($kontrak as $dk) {
      $st_kontrak = $dk['st_kontrak'];
      $is_adendum = $dk['is_adendum'];
    ?>
      <tr>
        <td for="smallInput" class="form-label"><?php echo $no++; ?></td>

        <?php if ($st_kontrak == 1) { ?>
          <td for="smallInput" class="form-label"><a onclick="viewKontrak('<?php echo $dk['id']; ?>')" class="bx-flashing-hover" href="javascript:void(0)"><strong><?php echo $dk['no_kontrak']; ?></strong></a></td>
        <?php } else { ?>
          <td for="smallInput" class="form-label"><a onclick="viewKontrak('<?php echo $dk['id']; ?>')" class="bx-flashing-hover" href="javascript:void(0)"><strong><?php echo $dk['no_kontrak']; ?></strong></a></td>
        <?php } ?>
        <td for="smallInput" class="form-label"><?php echo $dk['no_faktur']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['tgl_kontrak_awal']; ?> s/d <?php echo $dk['tgl_kontrak_akhir']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['jml_termin']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['tgl_faktur']; ?></td>
        <?php
        if ($st_kontrak == 0) { ?>
          <td><span class="btn rounded-pill btn-icon btn-success " onclick="showWarningToast('Kontrak sudah selesai !!.');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Kontrak sudah selesai !!');" title="Kontrak sudah selesai!!">
                <i class='bx bxs-check-circle bx-tada-hover'></i>
              </a>
            </span>
          </td>
          <td></td>
        <?php } ?>
        <?php if ($st_kontrak == 1) { ?>
          <td><span class="btn rounded-pill btn-icon btn-primary " onclick="showWarningToast('Belum Input Termin');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Belum Input Termin');" title="Belum Input Termin">
                <i class="fa-solid fa-clock-rotate-left"></i>
              </a>
            </span>
          </td>
          <td for="smallInput" class="form-label">
            <?php if ($this->session->userdata('id_akses') != '9') : ?>
              <div class="btn-group" role="group" aria-label="Third group" bis_skin_checked="1">
                <button type="button" title="Tambah Termin" class="btn btn-icon btn-success " onclick="addTermin('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                  <i class='bx bx-plus-medical'></i>
                </button>
                <button type="button" title="Edit Kontrak" class="btn btn-icon btn-primary " onclick="editKontrak('<?php echo $dk['id']; ?>', '1')">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <button type="button" title="Hapus Kontrak" class="btn btn-icon btn-danger" onclick="hapusKontrak('<?= htmlspecialchars($dk['id'], ENT_QUOTES, 'UTF-8'); ?>',
                '<?= htmlspecialchars($dk['no_kontrak'], ENT_QUOTES, 'UTF-8'); ?>', this)">
                  <i class="fa-solid fa-trash"></i>
                </button>
                <!-- <?php if ($is_adendum == 'yes') { ?>
                <button type="button" title="Edit Adendum Kontrak" class="btn btn-icon btn-warning " onclick="editKontrak('<?php echo $dk['id']; ?>', '2')">
                  <i class="fa-solid fa-pencil"></i>
                </button>
              <?php } else { ?>
                <button type="button" title="Edit Kontrak" class="btn btn-icon btn-primary " onclick="editKontrak('<?php echo $dk['id']; ?>', '1')">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
              <?php } ?>

              <?php if ($is_adendum == 'yes') { ?>
                <button type="button" title="Riwayat Adendum" class="btn btn-icon btn-secondary " onclick="riwayatAdendum('<?php echo $dk['id']; ?>')">
                  <i class="fa-solid fa-list-ul"></i>
                </button>
              <?php } ?> -->
              </div>
            <?php endif; ?>
          </td>
        <?php } ?>
        <?php if ($st_kontrak == 7) { ?>
          <td><span class="btn rounded-pill btn-icon btn-warning " onclick="showWarningToast('Belum kirim ke TPHP');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Belum kirim ke TPHP');" title="Belum kirim ke TPHP">
                <i class="fa-solid fa-hourglass-half"></i>
              </a>
            </span>
          </td>
          <td for="smallInput" class="form-label">
            <?php if ($this->session->userdata('id_akses') != '9') : ?>
              <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
                <button type="button" title="Kirim ke TPHP" class="btn btn-icon btn-success " onclick="sendToTPHP('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                  <i class="fa-solid fa-paper-plane"></i>
                </button>
                <button type="button" title="Edit Termin" class="btn btn-icon btn-primary " onclick="editTermin('<?php echo $dk['id_termin']; ?>')">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <!-- <?php if ($is_adendum == 'yes') { ?>
                <button type="button" title="Adendum Kontrak" class="btn btn-icon btn-warning " onclick="addAdendum('<?php echo $dk['id']; ?>')">
                  <i class="fa-solid fa-right-left"></i>
                </button>
                <button type="button" title="Riwayat Adendum" class="btn btn-icon btn-secondary " onclick="riwayatAdendum('<?php echo $dk['id']; ?>')">
                  <i class="fa-solid fa-list-ul"></i>
                </button>
              <?php } ?> -->
              </div>
            <?php endif; ?>
          </td>
        <?php } ?>
        <?php if ($st_kontrak == 8) { ?>
          <td><span class="btn rounded-pill btn-icon btn-secondary " onclick="showWarningToast('Menunggu barang masuk di TPHP!!');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Menunggu barang masuk di TPHP!!');" title="Menunggu barang masuk di TPHP!!">
                <i class='bx bx-time bx-tada-hover'></i>
              </a>
            </span>
          </td>
          <td for="smallInput" class="form-label">
            <!-- <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
              <button type="button" title="Kirim ke TPHP" class="btn btn-icon btn-success btn-outline-success" onclick="sendToTPHP('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                <i class='bx bxs-send'></i>
              </button>
              <button type="button" title="Edit Termin" class="btn btn-icon btn-primary btn-outline-primary" onclick="editTermin('<?php echo $dk['id_termin']; ?>')">
                <i class='bx bxs-edit-alt'></i>
              </button>
            </div> -->
          </td>
        <?php } ?>
        <?php if ($st_kontrak == 9) { ?>
          <td><span class="btn rounded-pill btn-icon btn-success " onclick="showSuccessToast('Penerimaan Barang Kontrak Sudah Selesai');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showSuccessToast('Penerimaan Barang Kontrak Sudah Selesai');" title="Penerimaan Barang Kontrak Sudah Selesai">
                <i class="fa-regular fa-circle-check"></i>
              </a>
            </span>
          </td>
          <td for="smallInput" class="form-label">
            <!-- <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
              <button type="button" title="Kirim ke TPHP" class="btn btn-icon btn-success btn-outline-success" onclick="sendToTPHP('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                <i class='bx bxs-send'></i>
              </button>
              <button type="button" title="Edit Termin" class="btn btn-icon btn-primary btn-outline-primary" onclick="editTermin('<?php echo $dk['id_termin']; ?>')">
                <i class='bx bxs-edit-alt'></i>
              </button>
            </div> -->
          </td>
        <?php } ?>
      </tr>
    <?php } ?>
  </tbody>
</table>

<div class="pagination-links">
  <?php echo $links; ?>
</div>
<script>
  function addTermin(no_faktur, no_kontrak, id) {
    $.ajax({
      url: '<?= base_url("kontrak/get_detail_kontrak_termin") ?>',
      type: 'POST',
      data: {
        no_faktur: no_faktur,
        no_kontrak: no_kontrak,
        id: id
      },
      dataType: 'json',
      success: function(response) {
        $('#modalAddTermin').modal('show');
        $('#formAddTermin')[0].reset();

        $('#no_kontrak').val(response.no_kontrak);
        $('#no_faktur').val(response.no_faktur);
        $('#id_kontrak').val(response.id_kontrak);
        $('#tblBarangKontrak tbody').empty();

        $.each(response.detail, function(index, value) {
          var row = `
                      <tr>
                        <td class="kode_barang">${value.kode_barang}</td>
                        <td class="jml_kontrak">${value.jml_brg_kontrak}</td>
                        <td class="harga" data-harga="${value.harga}">
                          ${value.harga}
                        </td>
                      </tr>
                    `;
          $('#tblBarangKontrak tbody').append(row);
        });
      }
    });
  }

  // function editKontrak(no_faktur, no_kontrak, id) {
  //   $.ajax({
  //     url: '<?= base_url("kontrak/editKontrak") ?>',
  //     type: 'POST',
  //     data: {
  //       no_faktur: no_faktur,
  //       no_kontrak: no_kontrak,
  //       id: id
  //     },
  //     dataType: 'json',
  //     success: function(response) {
  //       $('#modalEditKontrak').modal('show');
  //       $('#formEditKontrak')[0].reset();

  //       $('#no_kontrak').val(response.no_kontrak);
  //       $('#no_faktur').val(response.no_faktur);
  //       $('#id_kontrak').val(response.id_kontrak);
  //       $('#tblBarangKontrak tbody').empty();

  //       $.each(response.detail, function(index, value) {
  //         var row = `
  //                     <tr>
  //                       <td class="kode_barang">${value.kode_barang}</td>
  //                       <td class="jml_kontrak">${value.jml_brg_kontrak}</td>
  //                       <td class="harga">${value.harga}</td>
  //                     </tr>
  //                   `;
  //         $('#tblBarangKontrak tbody').append(row);
  //       });
  //     }
  //   });
  // }

  function hapusKontrak(id, no_kontrak, el) {

    if (!confirm(`Yakin hapus kontrak ${no_kontrak}?`)) return;

    $.ajax({
      url: '<?= base_url("kontrak/hapus_kontrak") ?>',
      type: 'POST',
      dataType: 'json',
      data: {
        id: id,
        no_kontrak: no_kontrak
      },
      success: function(res) {

        if (res.status) {

          showSuccessToast("Kontrak berhasil dihapus");

          // hapus row tabel
          $(el).closest('tr').remove();

        } else {

          showErrorToast(res.message);

        }

      },
      error: function() {

        showErrorToast("Terjadi kesalahan server");

      }
    });

  }


  function editTermin(id_termin) {
    $.ajax({
      url: '<?= base_url("kontrak/get_detail_kontrak_termin_edit") ?>',
      type: 'GET',
      data: {
        id_termin: id_termin,
      },
      dataType: 'json',
      success: function(response) {
        $('#modalEditTermin').modal('show');
        $('#formEditTermin')[0].reset();
        $('#no_kontrakEdit').val(response.no_kontrak);
        $('#no_fakturEdit').val(response.no_faktur);
        $('#jml_terminEdit').val(response.jml_termin);
        $('#id_kontrakEdit').val(response.id_kontrak);
        $('#keteranganEdit').val(response.keterangan);
        $('#id_terminEdit').val(response.id_termin);
      }
    });
  }

  function sendToTPHP(no_faktur, no_kontrak, id) {
    $.ajax({
      url: '<?= base_url("kontrak/get_detail_kontrak_termin") ?>',
      type: 'POST',
      data: {
        no_faktur: no_faktur,
        no_kontrak: no_kontrak,
        id: id
      },
      dataType: 'json',
      success: function(response) {
        $('#modalKonfirmKirim').modal('show');

        $('#formKonfirmKirim')[0].reset();

        $('#no_kontrak_kirim').val(response.no_kontrak);
        $('#no_faktur_kirim').val(response.no_faktur);
        $('#id_kontrak_kirim').val(response.id_kontrak);
        $('#no_kontrak_span').text(response.no_kontrak);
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