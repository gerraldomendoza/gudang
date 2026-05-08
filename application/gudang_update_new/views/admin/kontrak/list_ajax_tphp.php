<table class="table table-hover">
  <thead>
    <tr>
      <th for="smallInput" class="form-label">No</th>
      <th for="smallInput" class="form-label">No Kontrak</th>
      <th for="smallInput" class="form-label">Masa Kontrak</th>
      <th for="smallInput" class="form-label">Jml Termin</th>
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
        <?php if ($st_kontrak == 8) { ?>
          <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
          <td for="smallInput" class="form-label">
            <a class="bx-flashing-hover" onclick="prosesBarangMasuk('<?php echo $dk['no_faktur']; ?>')" href="#">
              <strong><?php echo $dk['no_kontrak']; ?></strong>
            </a>
          </td>
          <td for="smallInput" class="form-label"><?php echo $dk['tgl_kontrak_awal']; ?> s/d <?php echo $dk['tgl_kontrak_akhir']; ?></td>
          <td for="smallInput" class="form-label"><?php echo $dk['jml_termin']; ?></td>
          <td for="smallInput" class="form-label"><?php echo $dk['total_jml_brg_kontrak']; ?></td>
          <td for="smallInput" class="form-label"><?php echo $dk['total_jml_brg_terima']; ?></td>
          <td for="smallInput" class="form-label"><?php echo $dk['tgl_faktur']; ?></td>
          <td>
            <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast('Menunggu barang diterima !!');">
              <a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Menunggu barang diterima !!');" title="Menunggu barang diterima!!">
                <i class='bx bx-time bx-tada-hover'></i>
              </a>
            </span>
          </td>
      </tr>
  <?php }
      } ?>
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
      }
    });
  }

  function prosesBarangMasuk(no_faktur) {
    $.ajax({
      url: '<?= base_url("kontrak/viewProsesBarang") ?>',
      type: 'POST',
      data: {
        no_faktur: no_faktur
      },
      dataType: 'json',
      success: function(response) {
        $('#formProsesBarang')[0].reset();
        $('#modalProsesBarang').modal('show');
        var currentDate = new Date().toISOString().split('T')[0];
        $('#no_fakturProses').val(response.kontrak.no_faktur);
        $('#no_kontrakProses').val(response.kontrak.no_kontrak);
        $('#id_kontrakProses').val(response.kontrak.id);
        $('#tgl_kontrak_awalProses').val(response.kontrak.tgl_kontrak_awal);
        $('#tgl_kontrak_akhirProses').val(response.kontrak.tgl_kontrak_akhir);
        $('#kode_anggaranProses').val(response.kontrak.kode_anggaran);
        $('#nama_supplierProses').val(response.dataSupplier.nama_supplier);
        $('#jml_terminProses').val(response.kontrak.jml_termin);
        $('#id_terminProses').val(response.kontrak.id_termin);
        $('#tgl_barang_terimaProses').val(currentDate);

        tableDetailBarang.clear().draw();

        $.each(response.data_termin, function(index, item) {
          let kodeBarang = item.kode_barang ? item.kode_barang.trim() : '';
          let action = `
                        <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
                        <input type="number" class="form-control" name="jml_terima[]" placeholder="Jumlah barang diterima">
                        <input type="hidden" name="harga_satuan[]" value="${item.harga}">
                      `;
          var harga = item.harga;
          var subtotal = item.jml_brg_kontrak * harga;

          let sisa = parseInt(item.jml_brg_kontrak) - parseInt(item.jml_terima ?? 0);
          var formattedSubtotal = subtotal ?
            subtotal.toLocaleString('id-ID', {
              style: 'currency',
              currency: 'IDR'
            }) :
            '-';

          var formattedHarga = harga ?
            harga.toLocaleString('id-ID', {
              style: 'currency',
              currency: 'IDR'
            }) :
            '-';

          tableDetailBarang.row.add([
            index + 1,
            `<strong>${kodeBarang}</strong>`,
            item.nama_barang,
            item.jml_brg_kontrak,
            item.jml_terima ?? 0,
            sisa ?? 0,
            formattedHarga,
            formattedSubtotal,
            action
          ]);
        });

        tableDetailBarang.draw();
      }
    });
  }
</script>