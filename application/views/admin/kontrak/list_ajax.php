<table class="table table-hover">
  <thead>
    <tr>
      <th for="smallInput" class="form-label">No</th>
      <th for="smallInput" class="form-label">No Kontrak</th>
      <th for="smallInput" class="form-label">No Faktur</th>
      <th for="smallInput" class="form-label">Masa Kontrak</th>
      <th for="smallInput" class="form-label">Brg Dikontrak</th>
      <th for="smallInput" class="form-label">Brg Diterima</th>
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
    ?>
      <tr>
        <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
        <td for="smallInput" class="form-label"><a class="bx-flashing-hover" href="<?php echo base_url('kontrak/view/' . $dk['no_faktur']); ?>"><strong><?php echo $dk['no_kontrak']; ?></strong></a></td>
        <td for="smallInput" class="form-label"><?php echo $dk['no_faktur']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['tgl_kontrak_awal']; ?> s/d <?php echo $dk['tgl_kontrak_akhir']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['total_jml_brg_kontrak']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['total_jml_brg_terima']; ?></td>
        <td for="smallInput" class="form-label"><?php echo $dk['tgl_faktur']; ?></td>
        <?php
        if ($st_kontrak == 0) { ?>
          <td><span class="btn rounded-pill btn-icon btn-success " onclick="showWarningToast('Kontrak sudah selesai !!.');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Kontrak sudah selesai !!');" title="Kontrak sudah selesai!!">
                <i class='bx bxs-check-circle bx-tada-hover'></i>
              </a>
            </span>
          </td>
        <?php } ?>
        <?php if ($st_kontrak == 1) { ?>
          <td><span class="btn rounded-pill btn-icon btn-primary " onclick="showWarningToast('Belum Input Termin');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Belum Input Termin');" title="Belum Input Termin">
                <i class='bx bx-time bx-tada-hover'></i>
              </a>
            </span>
          </td>
          <td for="smallInput" class="form-label">
            <div class="btn-group" role="group" aria-label="Third group" bis_skin_checked="1">
              <button type="button" title="Tambah Termin" class="btn btn-icon btn-primary btn-outline-primary" onclick="addTermin('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                <i class='bx bx-plus-medical'></i>
              </button>
            </div>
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
            <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
              <button type="button" title="Kirim ke TPHP" class="btn btn-icon btn-success btn-outline-success" onclick="sendToTPHP('<?php echo $dk['no_faktur']; ?>', '<?php echo $dk['no_kontrak']; ?>', '<?php echo $dk['id']; ?>')">
                <i class="fa-solid fa-paper-plane"></i>
              </button>
              <button type="button" title="Edit Termin" class="btn btn-icon btn-primary btn-outline-primary" onclick="editTermin('<?php echo $dk['id_termin']; ?>')">
                <i class="fa-solid fa-pen-to-square"></i>
              </button>
            </div>
          </td>
        <?php } ?>
        <?php if ($st_kontrak == 8) { ?>
          <td><span class="btn rounded-pill btn-icon btn-primary " onclick="showWarningToast('Menunggu barang masuk di TPHP!!');">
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
                        <td class="harga">${value.harga}</td>
                      </tr>
                    `;
          $('#tblBarangKontrak tbody').append(row);
        });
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
</script>