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
                <h5 class="card-header">Panel Penerimaan Barang</h5>
                <div class="card-body">
                  <div class="demo-inline-spacing">
                    <a href="<?php echo base_url('penerimaan')?>" class="btn btn-primary">Penerimaan Barang</a>
                  </div>
                </div>
              </div>
          
              <div class="card">
                <h5 class="card-header">Data Pengadaan Barang</h5>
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
                  <div class="table-responsive text-nowrap" id="pengadaanTable">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>No Kontrak</th>
                          <th>No Faktur</th>
                          <th>Tanggal Pengadaan</th>
                          <th>Jumlah Barang</th>
                          <th>Total Barang</th>                          
                        </tr>
                      </thead>
                      <tbody>
                      </tbody>
                    </table>
                    <div class="pagination-links">
                      <?php echo $links; ?>
                  </div>                    
                  </div>
                </div>
              </div>
            </div>
<?php if ($this->session->flashdata('error')) : ?>
<div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class='bx bxs-error-alt' > </i>
        <div class="me-auto fw-semibold"> Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('success')) : ?>
<div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class='bx bxs-check-square' ></i>        
        <div class="me-auto fw-semibold">Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
</div>
<?php endif; ?>  

<script>
$(document).ready(function () {
    function loadTable(pageUrl = null) {
        var search = $('#search').val();
        var url = pageUrl ? pageUrl : '<?php echo base_url('pengadaan/index'); ?>';
        $.ajax({
            url: url,
            data: { search: search },
            success: function (response) {
                $('#pengadaanTable').html(response);
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    $(document).on('click', '.pagination a.page-link', function (e) {
        e.preventDefault();
        var pageUrl = $(this).attr('href');
        loadTable(pageUrl);
    });

    $('#search').on('input', function () {
        loadTable();
    });

    $('#search').keypress(function (event) {
        if (event.which == 13) { 
            loadTable();
        }
    });

    loadTable();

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
});
</script> 
    <?php $this->load->view("template/footer.php") ?> 
