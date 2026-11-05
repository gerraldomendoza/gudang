<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="<?php echo base_url('home') ?>" class="app-brand-link">
      <img src="<?php echo base_url('/assets/img/gambar/logo-djamil-baru.png') ?>" style="width: 200px; height: auto;" />
      <span class="app-brand-logo demo">
      </span>
      </span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item active">
      <a href="<?php echo base_url('home') ?>" class="menu-link bx-fade-right-hover">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Data Master</span></li>
    <?php
    $id_akses = $this->session->userdata('id_akses');
    $level = $this->session->userdata('level');
    if ($level == 'Super Admin' || $id_akses == '1') : ?>
      <li class="menu-item">
        <a href="<?php echo base_url('user') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-user"></i>
          <div data-i18n="Basic">User</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('unitmaster/instalasi') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons fa-solid fa-hospital"></i>
          <div data-i18n="Basic">Instalasi</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('unitmaster/unit') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons fa-solid fa-building-un"></i>
          <div data-i18n="Basic">Unit</div>
        </a>
      </li>
    <?php endif; ?>
    <?php


    if (
      (!empty($id_akses) && in_array($id_akses, ['1', '4', '5', '2', '9']))
      ||
      (empty($id_akses) && in_array($level, ['Super Admin', 'TPHP', 'PPK', 'Admin', 'Admin Gudang', 'SPI']))
    ) :
    ?>
      <li class="menu-item">
        <a href="<?php echo base_url('barang') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-box"></i>
          <div data-i18n="Basic">Barang</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('barang/index_jenis_barang') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons fa-solid fa-list"></i>
          <div data-i18n="Basic">Jenis Barang</div>
        </a>
      </li>
      <!-- <li class="menu-item">
        <a href="<?php echo base_url('satuan') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon fa-solid fa-ruler-combined"></i>
          <div data-i18n="Basic"> Satuan</div>
        </a>
      </li> -->
    <?php endif; ?>
    <?php
    if (
      (!empty($id_akses) && in_array($id_akses, ['1', '5', '9']))
      ||
      (empty($id_akses) && in_array($level, ['Super Admin', 'PPK', 'SPI']))
    ) :
    ?>
      <li class="menu-item">
        <a href="<?php echo base_url('supplier') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bxs-store-alt"></i>
          <div data-i18n="Basic">Supplier</div>
        </a>
      </li>
    <?php endif; ?>
    <li class="menu-header small text-uppercase"><span class="menu-header-text">Transaksi</span></li>
    <?php
    if (
      (!empty($id_akses) && in_array($id_akses, ['1', '5', '9']))
      ||
      (empty($id_akses) && in_array($level, ['Super Admin', 'PPK', 'SPI']))
    ) :
      // if ($this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'PPK') : 
    ?>
      <li class="menu-item">
        <a href="<?php echo base_url('kontrak') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons fas fa-folder-plus"></i>
          <div data-i18n="Basic">Pengadaan Barang PPK</div>
        </a>
      </li>
    <?php endif; ?>
    <?php if ($level == 'TPHP' || $id_akses == '4' || $id_akses == '9') : ?>
      <li class="menu-item">
        <a href="<?php echo base_url('kontrak/index_tphp') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bxs-truck"></i>
          <div data-i18n="Basic">Pengadaan Barang TPHP</div>
        </a>
      </li>
    <?php endif; ?>
    <?php if ($level == 'Admin' || $level == 'Admin Gudang' || $level == 'Super Admin' || in_array($id_akses, ['1', '2'])) : ?>
      <li class="menu-item">
        <a href="<?php echo base_url('penerimaan/index_penerimaan') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-archive-in"></i>
          <div data-i18n="Basic">Penerimaan Barang Gudang</div>
          <span id="badge-count" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>
      <!-- <li class="menu-item">
              <a href="<?php echo base_url('pengadaan') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-archive-in"></i>
                <div data-i18n="Basic">Pengadaan Barang</div>
              </a>
            </li> -->
      <li class="menu-item">
        <a href="<?php echo base_url('pengeluaran') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bxs-archive-out"></i>
          <div data-i18n="Basic">Pengeluaran Barang</div>
          <span id="badge-count_pengeluaran" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('retur') ?>" class="menu-link">
          <i class="menu-icon tf-icons fa-solid fa-arrow-rotate-left"></i>
          <div data-i18n="Basic">Pengembalian/Retur Barang</div>
          <span id="retur_count" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>
      <!-- Layouts -->
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Laporan dan Opname</span></li>
      <li class="menu-item">
        <a href="<?php echo base_url('opname') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-collection"></i>
          <div data-i18n="Basic">Opname Barang</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('laporan/laporan_stok') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-collection"></i>
          <div data-i18n="Basic">Laporan Stok</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle bx-flashing-hover">
          <i class="menu-icon tf-icons bx bx-bar-chart-square"></i>
          <div data-i18n="Layouts">Cetak Laporan dan Opname</div>
        </a>

        <ul class="menu-sub">
          <li class="menu-item">
            <a href="<?php echo base_url('opname/opname_turt') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Opname TU/RT</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_bulanan') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Cetak Laporan</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_pengeluaran_gudang') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Laporan Pengeluaran Gudang</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_pengeluaran_unit') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Laporan Pengeluaran Unit</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('opname/index_cetakOpname') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without navbar">Cetak Laporan Opname</div>
            </a>
          </li>
          <!-- <li class="menu-item">
                  <a href="#" class="menu-link">
                    <div data-i18n="Container">Laporan Barang Unit</div>
                  </a>
                </li> -->
        </ul>
      </li>
    <?php endif; ?>

    <?php if ($level == 'SPI' || $id_akses == '9') : ?>
      <li class="menu-item">
        <a href="<?php echo base_url('penerimaan/index_penerimaan') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-archive-in"></i>
          <div data-i18n="Basic">Penerimaan Barang Gudang</div>
          <span id="badge-count" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>

      <!-- <li class="menu-item">
              <a href="<?php echo base_url('pengadaan') ?>" class="menu-link">
                <i class="menu-icon tf-icons bx bx-archive-in"></i>
                <div data-i18n="Basic">Pengadaan Barang</div>
              </a>
            </li> -->
      <li class="menu-item">
        <a href="<?php echo base_url('pengeluaran') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bxs-archive-out"></i>
          <div data-i18n="Basic">Pengeluaran Barang</div>
          <span id="badge-count_pengeluaran" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('retur') ?>" class="menu-link">
          <i class="menu-icon tf-icons fa-solid fa-arrow-rotate-left"></i>
          <div data-i18n="Basic">Pengembalian/Retur Barang</div>
          <span id="retur_count" class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger">0</span>
        </a>
      </li>
      <!-- Layouts -->
      <li class="menu-header small text-uppercase"><span class="menu-header-text">Laporan dan Opname</span></li>
      <li class="menu-item">
        <a href="<?php echo base_url('opname') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons bx bx-collection"></i>
          <div data-i18n="Basic">Opname Gudang</div>
        </a>
      </li>
      <li class="menu-item">
        <a href="<?php echo base_url('laporan/laporan_stok') ?>" class="menu-link bx-fade-right-hover">
          <i class="menu-icon tf-icons fa-regular fa-file-lines"></i>
          <div data-i18n="Basic"> Laporan Stok</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle bx-flashing-hover">
          <i class="menu-icon tf-icons bx bx-bar-chart-square"></i>
          <div data-i18n="Layouts">Cetak Laporan dan Opname</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_bulanan') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Cetak Laporan</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_pengeluaran_gudang') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without menu">Laporan Pengeluaran Gudang</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('opname/index_cetakOpname') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Without navbar">Cetak Laporan Opname</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="<?php echo base_url('laporan/laporan_harga_barang_unit') ?>" class="menu-link bx-fade-right-hover">
              <div data-i18n="Basic">Laporan Harga Barang Per Unit</div>
            </a>
          </li>
          <!-- <li class="menu-item">
                  <a href="#" class="menu-link">
                    <div data-i18n="Container">Laporan Barang Unit</div>
                  </a>
                </li> -->
        </ul>
      </li>
    <?php endif; ?>


    <!-- <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Pages</span>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div data-i18n="Account Settings">User</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="#" class="menu-link">
                    <div data-i18n="Account">List User</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-account-settings-notifications.html" class="menu-link">
                    <div data-i18n="Notifications">Notifications</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-account-settings-connections.html" class="menu-link">
                    <div data-i18n="Connections">Connections</div>
                  </a>
                </li>
              </ul>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt"></i>
                <div data-i18n="Authentications">Authentications</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="auth-login-basic.html" class="menu-link" target="_blank">
                    <div data-i18n="Basic">Login</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="auth-register-basic.html" class="menu-link" target="_blank">
                    <div data-i18n="Basic">Register</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="auth-forgot-password-basic.html" class="menu-link" target="_blank">
                    <div data-i18n="Basic">Forgot Password</div>
                  </a>
                </li>
              </ul>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div data-i18n="Misc">Misc</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="pages-misc-error.html" class="menu-link">
                    <div data-i18n="Error">Error</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-misc-under-maintenance.html" class="menu-link">
                    <div data-i18n="Under Maintenance">Under Maintenance</div>
                  </a>
                </li>
              </ul>
            </li> -->
    <!-- Components -->

    <!-- Cards -->
    <!-- <li class="menu-item">
              <a href="" class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Basic">User</div>
              </a>
            </li> -->
    <!-- User interface -->
    <!-- <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-box"></i>
                <div data-i18n="User interface">User interface</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="ui-accordion.html" class="menu-link">
                    <div data-i18n="Accordion">Accordion</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-alerts.html" class="menu-link">
                    <div data-i18n="Alerts">Alerts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-badges.html" class="menu-link">
                    <div data-i18n="Badges">Badges</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div data-i18n="Pagination &amp; Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div data-i18n="Tabs &amp; Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div data-i18n="Tooltips & Popovers">Tooltips &amp; popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div data-i18n="Typography">Typography</div>
                  </a>
                </li>
              </ul>
            </li> -->

    <!-- Extended components -->
    <!-- <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-copy"></i>
                <div data-i18n="Extended UI">Extended UI</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="extended-ui-perfect-scrollbar.html" class="menu-link">
                    <div data-i18n="Perfect Scrollbar">Perfect scrollbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="extended-ui-text-divider.html" class="menu-link">
                    <div data-i18n="Text Divider">Text Divider</div>
                  </a>
                </li>
              </ul>
            </li>

            <li class="menu-item">
              <a href="icons-boxicons.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-crown"></i>
                <div data-i18n="Boxicons">Boxicons</div>
              </a>
            </li> -->

    <!-- Forms & Tables -->
    <!-- <li class="menu-header small text-uppercase"><span class="menu-header-text">Forms &amp; Tables</span></li> -->
    <!-- Forms -->
    <!-- <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Form Elements">Form Elements</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="forms-basic-inputs.html" class="menu-link">
                    <div data-i18n="Basic Inputs">Basic Inputs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="forms-input-groups.html" class="menu-link">
                    <div data-i18n="Input groups">Input groups</div>
                  </a>
                </li>
              </ul>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div data-i18n="Form Layouts">Form Layouts</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="form-layouts-vertical.html" class="menu-link">
                    <div data-i18n="Vertical Form">Vertical Form</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="form-layouts-horizontal.html" class="menu-link">
                    <div data-i18n="Horizontal Form">Horizontal Form</div>
                  </a>
                </li>
              </ul>
            </li> -->
    <!-- Tables -->
    <!-- <li class="menu-item">
              <a href="tables-basic.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-table"></i>
                <div data-i18n="Tables">Tables</div>
              </a>
            </li> -->
    <!-- Misc -->
    <!-- <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>
            <li class="menu-item">
              <a
                href="https://github.com/themeselection/sneat-html-admin-template-free/issues"
                target="_blank"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-support"></i>
                <div data-i18n="Support">Support</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/documentation/"
                target="_blank"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div data-i18n="Documentation">Documentation</div>
              </a>
            </li>
          </ul> -->
</aside>