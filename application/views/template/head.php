<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?php echo base_url('/assets/') ?>"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Gudang Rumah Tangga - RSUP Dr M Djamil</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('/assets/img/icons/unicons/box.svg') ?>" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/fonts/boxicons.css') ?>" />
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/fontawesome/css/all.min.css') ?>" />

<!-- Core CSS -->
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/css/core.css') ?>" class="template-customizer-core-css" />
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/css/theme-default.css') ?>" class="template-customizer-theme-css" />
<link rel="stylesheet" href="<?php echo base_url('/assets/css/demo.css') ?>" />

<!-- Vendors CSS -->
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/libs/apex-charts/apex-charts.css') ?>" />

<!-- Select2 CSS Lokal -->
<link href="<?php echo base_url('assets/css/select2.min.css'); ?>" rel="stylesheet">

<!-- Helper -->
<script src="<?php echo base_url('/assets/vendor/js/helpers.js') ?>"></script>

<!-- jQuery -->
<script src="<?php echo base_url('/assets/vendor/libs/jquery/jquery-3.6.0.min.js') ?>"></script>

<!-- DataTables + Bootstrap 5 -->

<link  href="<?php echo base_url('/assets/vendor/css/dataTables.bootstrap5.min.css') ?>" rel="stylesheet">
<script src="<?php echo base_url('/assets/vendor/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/dataTables.bootstrap5.min.js') ?>"></script>

<!-- Responsive (opsional) -->
<link  href="<?php echo base_url('/assets/vendor/css/responsive.bootstrap5.min.css') ?>" rel="stylesheet">
<script src="<?php echo base_url('/assets/vendor/js/dataTables.responsive.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/responsive.bootstrap5.min.js') ?>"></script>

<!-- Buttons + deps (WAJIB untuk export) -->
<link  href="<?php echo base_url('/assets/vendor/css/buttons.bootstrap5.min.css') ?>" rel="stylesheet">
<script src="<?php echo base_url('/assets/vendor/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/buttons.bootstrap5.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/jszip/jszip.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/buttons.html5.min.js') ?>"></script>
<!-- PDF (opsional) -->
<script src="<?php echo base_url('/assets/vendor/libs/pdfmake/pdfmake.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/pdfmake/vfs_fonts.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/loading-helper.js') ?>"></script>

<!-- FixedColumns (opsional; kalau dipakai WAJIB aktifkan scrollX di init) -->
<link  href="<?php echo base_url('/assets/vendor/css/fixedColumns.bootstrap5.min.css') ?>" rel="stylesheet">
<script src="<?php echo base_url('/assets/vendor/js/dataTables.fixedColumns.min.js') ?>"></script>

<!-- Template Config -->
<script src="<?php echo base_url('/assets/js/config.js') ?>"></script>

    
    <style>
        .select2-results__option--highlighted {
          background-color: #007bff; /* Warna biru, sesuaikan dengan warna biru yang Anda inginkan */
          color: #fff;
        }
        .select2-results__option {
          border-radius: 5px; /* Atur nilai border-radius sesuai preferensi Anda */
        }
        .select2-container--default .select2-selection--single {
          border-radius: 6px !important; /* Sesuaikan nilai border-radius sesuai keinginan */
        }
        .select2-container--default .select2-selection--single {
          height: 40px; /* Sesuaikan dengan tinggi yang Anda inginkan */
          line-height: 40px; /* Sesuaikan dengan tinggi yang Anda inginkan */
        }
        .select2-container--default .select2-selection--single {
          font-size: 16px; /* Ubah ukuran font sesuai keinginan Anda */                    
        }
        /* Custom CSS untuk mengatur warna font pada dropdown Select2 */
        .select2-container--default .select2-results__option {
            color: #7d8c9c; /* Ganti dengan warna font yang diinginkan */
        }
        /* Custom CSS untuk mengatur warna teks saat opsi dipilih pada dropdown Select2 */
        .select2-container--default .select2-results__option--highlighted {
            color: white; /* Warna teks putih saat dipilih */
        }
        /* Custom CSS untuk mengatur warna font pada kotak input Select2 */
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #697a8d; /* Ganti dengan warna font yang diinginkan */
        }
        .select2-container--default .select2-selection--single {
            text-align: left; /* Alignment teks kiri */
            display: flex; /* Menggunakan flexbox untuk mengatur posisi */
            align-items: center; /* Mengatur teks agar berada di tengah secara vertikal */
        }
        .select2-container--default .select2-selection--single {
            border-color: #d9dee3; /* Ganti dengan warna border yang diinginkan */
        }

        #appSpinner {
          z-index: 2000;                /* > modal (1050) supaya selalu di atas */
          background: rgba(0,0,0,.35);
          backdrop-filter: blur(2px);
        }

        /* Element-level overlay untuk block per-card/per-section */
        .spinner-overlay {
          position: absolute;
          inset: 0;
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          gap: .5rem;
          z-index: 10;
          border-radius: inherit;        /* mengikuti rounded card Sneat */
          background: rgba(0,0,0,.04);
          backdrop-filter: blur(1px);
        }

        /* Sedikit tweak warna untuk dark mode Sneat */
        [data-bs-theme="dark"] .spinner-overlay {
          background: rgba(255,255,255,.05);
        }

        /* Pastikan container yang diblock bisa di-overlay */
        .spinner-blockable,
        .card.spinner-blockable {
          position: relative;            /* penting untuk absolute overlay */
        }
    </style>
  </head>