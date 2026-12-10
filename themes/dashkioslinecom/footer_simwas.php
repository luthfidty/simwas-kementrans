  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="title-footer">
      <strong>Copyright &copy; <?=date('Y')?> <a href="#">SIMWAS</a>. Kementerian Transmigrasi</strong>
      All rights reserved.
      <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0
      </div>
    </div>
  </footer>

  <!-- Control Sidebar -->
  <!-- <aside class="control-sidebar control-sidebar-dark">
  </aside> -->
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<style type="text/css">
  .sidebar_task_menu {
    position: fixed;
    overflow: auto;
    top: 65px;
    right: -650px;
    z-index: 999;
    height: 100%;
    width: auto;
    max-width: 325px;
    width: 325px;
    text-align-last: left;
    transition: all 0.15s ease-out;
    background: white;
    color: #172b4d;
    padding: 0px;
    box-sizing: border-box;
    border-left: 1px solid #ccc;
  }
  .is-shift-sidebar-task-menu {
    right: 0;
  }
  .is-shift-content-task-menu {
    right: 325px;
  }

  .sidebar_notification {
    position: fixed;
    overflow: auto;
    top: 65px;
    right: -650px;
    z-index: 999;
    height: 100%;
    width: auto;
    max-width: 325px;
    text-align-last: left;
    transition: all 0.15s ease-out;
    background: white;
    color: #172b4d;
    padding: 0px;
    box-sizing: border-box;
    border-left: 1px solid #ccc;
  }
  .is-shift-sidebar-notification {
    right: 0;
  }
  .is-shift-content-notification {
    right: 325px;
  }

  .sidebar_tlhp {
    position: fixed;
    overflow: auto;
    top: 65px;
    right: -2280px;
    z-index: 999;
    height: 100%;
    width: 100%;
    max-width: fit-content;
    transition: all 0.15s ease-out;
    background: white;
    color: #172b4d;
    padding: 0px;
    box-sizing: border-box;
    border-left: 1px solid #ccc;
  }
  .is-shift-sidebar-tlhp {
    right: 0;
  }
  .is-shift-content-tlhp {
    right: 2280px;
  }

  .sidebar_penugasan {
    position: fixed;
    top: 65px;
    right: -9999px;
    z-index: 999;
    height: 100%;
    background: #00000094;
  }
  .is-shift-sidebar-penugasan {
    right: 0;
    width: 100%;
  }
  .is-shift-content-penugasan {
    right: 2280px;
  }
</style>
<div class="sidebar_task_menu"></div>
<div class="sidebar_notification"></div>
<div class="sidebar_tlhp"></div>
<div class="sidebar_penugasan"></div>
<div id="modal-video"></div>
<?php
$module_menu     = modules::run('navigation/menu_module');
$segment         = strtolower((string) $this->uri->segment(1));
$hide_home_roles = array(10, 11, 12, 31, 32, 33, 19, 20, 34);
$show_home       = !in_array((int) $this->session->userdata('role_id'), $hide_home_roles, true);
?>
<div class="bottom-menu">
    <nav class="bottom-nav">
        <?php if ($show_home): ?>
            <a href="<?= site_url('profil/dashboard') ?>" class="bottom-nav-item <?= ($segment == 'profil') ? 'active' : '' ?>" title="Home">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
        <?php endif; ?>

        <?php
        if (is_array($module_menu) && $this->auth->role_id() != 20) {
            foreach ($module_menu as $menu) {
                $mName = strtolower($menu->name);
                if (!in_array($mName, array('parameter', 'tlhp', 'audit', 'ewai'), true)) {
                    continue;
                }

                $active  = ($segment == $mName) ? 'active' : '';
                $caption = ($mName == 'tlhp') ? 'TLRHP' : $menu->caption;
        ?>
            <a href="<?= site_url($mName) ?>" class="bottom-nav-item <?= $active ?>" title="<?= htmlspecialchars($menu->caption) ?>">
                <i class="<?= strtolower($menu->icon) ?>"></i>
                <span><?= htmlspecialchars($caption) ?></span>
            </a>
        <?php
            }
        }
        ?>

        <a href="<?= site_url('moneva_sso') ?>" class="bottom-nav-item" title="Monitoring dan Evaluasi (MONEVA)">
            <i class="fa fa-bar-chart"></i>
            <span>MONEVA</span>
        </a>
    </nav>
</div>
<?php
?>
<script>
  $.widget.bridge('uibutton', $.ui.button)

  $('.open-task-sidebar').bind('click', function(e) {
    e.preventDefault();
    $.ajax({
      url: '<?php echo site_url(); ?>board/manajemen/get_task_item/',
      dataType: 'html',
      success: function(data) {
        $('.sidebar_task_menu').html(data);
        $(".sidebar_task_menu").toggleClass('is-shift-sidebar-task-menu');
      }
    });
  });


  $('.open-notification-sidebar').bind('click', function(e) {
    e.preventDefault();
    $.ajax({
      url: '<?php echo site_url(); ?>notification/notification/get_notification_sidebar/',
      dataType: 'html',
      success: function(data) {
        $('.sidebar_notification').html(data);
        $(".sidebar_notification").toggleClass('is-shift-sidebar-notification');
      }
    });
  });

  $('.espj-video-pengajuan').bind('click', function(e) {
    e.preventDefault();
    modal_video('video_pengajuan');
  });

  $('.espj-video-verifikasi').bind('click', function(e) {
    e.preventDefault();
    modal_video('video_verifikasi');
  });

  $('.espj-video-persetujuan').bind('click', function(e) {
    e.preventDefault();
    modal_video('video_persetujuan');
  });

  $('.espj-video-pembayaran').bind('click', function(e) {
    e.preventDefault();
    modal_video('video_pembayaran');
  });

  $('.espj-video-monitoring').bind('click', function(e) {
    e.preventDefault();
    modal_video('video_monitoring');
  });

  function modal_video(funct)
  {
    $.ajax({
      url: '<?php echo site_url();?>espj/espj/'+funct,
      dataType: 'html',
      beforeSend: function() {
        $.blockUI({ css: {
          border: 'none',
          backgroundColor: '#000',
          '-webkit-border-radius': '10px',
          '-moz-border-radius': '10px',
          opacity: .5,
          color: '#fff'
        } });
      },
      success: function (data) {
        setTimeout(function(){
          $.unblockUI();
          $('#modal-video').html(data);
        }, 500);
      }
    });
  }
</script>
<!-- Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<!-- Toastr -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/toastr/toastr.min.js"></script>
<!-- Select2 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/select2/js/select2.full.min.js"></script>
<!-- datepicker -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/moment/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- InputMask -->
<script src="<?php echo base_url(); ?>assets/js/hoe.js"></script>
<script src="<?php echo base_url(); ?>assets/js/meio.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.loadTemplate-1.4.1.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/dist/js/demo.js"></script>
<!-- DataTables -->
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<!-- <script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/jquery-ui/jquery-ui.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
<script src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.1.2/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.0.2/js/dataTables.fixedColumns.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>




</body>
</html>
