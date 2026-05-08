                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Permintaan</th>
                                <th>Tanggal Permintaan </th>
                                <th>Jumlah Permintaan</th>
                                <th>Cetak</th>
                                <th>Status||Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1 + $page;
                            foreach ($detail_permintaan as $dp) {
                            ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <?php if (!empty($dp['tgl_permintaan']) && (int)date('j', strtotime($dp['tgl_permintaan'])) >= 21) { ?>
                                        <?php if ($dp['stat_permintaan'] == '1') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } elseif ($dp['stat_permintaan'] == '2') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } elseif ($dp['stat_permintaan'] == '3') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="editPermintaanSukuCadang('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } else { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } ?>

                                    <?php } else { ?>
                                        <?php if ($dp['stat_permintaan'] == '1') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } elseif ($dp['stat_permintaan'] == '2') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } elseif ($dp['stat_permintaan'] == '3') { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="editPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                        <?php } else { ?>
                                            <td>
                                                <a href="javascript:void(0)" onclick="viewPermintaan('<?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?>')">
                                                    <strong><?= htmlspecialchars($dp['id_permintaan'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                                </a>
                                            </td>
                                    <?php }
                                    } ?>
                                    <td><?php echo $dp['tgl_permintaan']; ?></td>
                                    <td><?php echo $dp['jumlah_permintaan']; ?></td>
                                    <td><?php if ($dp['status'] == 'sudah') { ?>
                                            <a target="blank" href="<?php echo base_url('unit/cetak/cetak_bukti_KonfirmasiPenerimaan/' . $dp['id_unit'] . '/' . $dp['id_permintaan'] . '/' . $dp['tgl_permintaan']); ?>">
                                                <i class='bx bxs-printer bx-flashing-hover'></i></a>
                                        <?php } else {
                                        ?><a target="blank" href="<?php echo base_url('unit/cetak/cetak_amprah_permintaan/' . $dp['id_permintaan'] . '/' . $dp['id_unit']); ?>">
                                                <i class='bx bxs-printer bx-flashing-hover'></i></a>
                                        <?php } ?>
                                    </td>
                                    <td><?php if ($dp['stat_permintaan'] == '1') { ?>
                                            <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast('Permintaan anda sudah diproses!!');"><i class='bx bxs-check-shield bx-flashing-hover'></i>
                                    </td>
                                <?php }
                                        if ($dp['stat_permintaan'] == '2') { ?>
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover " onclick="showWarningToast('Permintaan anda tidak disetujui oleh gudang rumah tangga!!');"><i class='bx bxs-shield-x bx-flashing-hover'></i></span></td>
                                <?php }
                                        if ($dp['stat_permintaan'] == '0') { ?>
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast('Mohon Tunggu! &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Permintaan anda sedang diproses oleh gudang rumah tangga!!');"><i class='bx bxs-up-arrow-circle bx-fade-up'></i></span> ||
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><a class="btn" onclick="return confirm('Are you sure you want to delete this item?');" href="<?php echo base_url('permintaan/delete/' . $dp['id_permintaan']); ?>"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class='bx bxs-trash'></i></span></a></span>
                                    </button>
                                <?php } ?>
                                <?php if ($dp['stat_permintaan'] == 3) { ?>
                                    <span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast('Menunggu verifikasi pimpinan unit!');"><i class="fa-solid fa-hourglass-start"></i></span> ||
                                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><a class="btn" onclick="return confirm('Are you sure you want to delete this item?');" href="<?php echo base_url('permintaan/delete/' . $dp['id_permintaan']); ?>"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class='bx bxs-trash'></i></span></a></span>
                                    </button>
                                <?php } ?>
                                <?php if ($dp['stat_permintaan'] == 4) { ?>
                                    <span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast('Permintaan disetujui, mohon konfirmasi penerimaan barang');"><i class="fa-solid fa-hourglass-start"></i></span>
                                    </button>
                                <?php } ?>
                                </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <div id="pagination-links">
                        <?php echo $links; ?>
                    </div>