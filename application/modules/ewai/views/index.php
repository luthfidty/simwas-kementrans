<style type="text/css">
  .dnone {
    display: none;
  }
  .bg-aliceblue {
    background: aliceblue;
  }
</style>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/series-label.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body p-2">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group mb-0">
                  <label>Status Pegawai</label>
                  <?= form_dropdown('status_pegawai', $list_status_pegawai, set_value('status_pegawai', isset($default['status_pegawai']) ? $default['status_pegawai'] : $status_pegawai), '', "id='status_pegawai' class='form-control form-control-sm select2' style='width: 100%;'") ?>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-0">
                  <label>Tahun</label>
                  <?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'") ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="col-sm-9">
        &nbsp;
      </div> -->
      <div class="col-sm-3">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-diklat_kategori" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai Diklat Per Kategori</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-diklat_kategori"></div>
          </div>
        </div>
      </div>
      <div class="col-sm-3">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-diklat_satker" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai Diklat Per Satuan Kerja</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-diklat_satker"></div>
          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-diklat_tahun" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai Diklat Per Tahun</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-diklat_tahun"></div>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-pendidikan" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan tingkat pendidikan</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-pendidikan"></div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-kelamin" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan jenis kelamin</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-kelamin"></div>
          </div>
        </div>
      </div>
      <div class="col-sm-8">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-jabatan" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan Jabatan</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-jabatan"></div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-golongan" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan golongan</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-golongan"></div>
          </div>
        </div>
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-kelas_jabatan" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan Kelas Jabatan</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-kelas_jabatan"></div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header p-2">
            <h3 class="card-title fs14"><img id="loading-jurusan" class="dnone" src="<?php echo base_url(); ?>loading.gif">  <b>Komposisi pegawai berdasarkan Jurusan</b></h3>
          </div>
          <div class="card-body" style="min-height: 300px;">
            <div id="content-jurusan"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div id="activator"></div>
<script type="text/javascript">
  function loadPlaceholder(id_content)
  {
    var loading = '';
    loading += '<div class="col-sm-12 p-0">';
    loading += '<div class="ph-item border-none m-0 p-0" style="padding: 10px">';
    loading += '<div class="ph-col-12 p-0">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-4 p-0">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2 p-0">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-6 p-0">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-4 pl-0 mb-0">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-2 px-0 mb-0">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-6 pr-0 mb-0">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '</div>';
    $("#"+id_content+"").html(loading);
  }

  $(document).ready(function () {
    $('.select2').select2();

    loadDashboard('diklat_kategori');
    loadDashboard('diklat_satker');
    loadDashboard('diklat_tahun');
    loadDashboard('pendidikan');
    loadDashboard('jabatan');
    loadDashboard('golongan');
    loadDashboard('kelamin');
    loadDashboard('kelas_jabatan');
    loadDashboard('jurusan');

    $("#status_pegawai").on("change", function (e) {
      e.preventDefault();
      loadDashboard('diklat_kategori');
      loadDashboard('diklat_satker');
      loadDashboard('diklat_tahun');
      loadDashboard('pendidikan');
      loadDashboard('jabatan');
      loadDashboard('golongan');
      loadDashboard('kelamin');
      loadDashboard('kelas_jabatan');
      loadDashboard('jurusan');
    });

    $("#tahun").on("change", function (e) {
      e.preventDefault();
      loadDashboard('diklat_kategori');
      loadDashboard('diklat_satker');
      loadDashboard('diklat_tahun');
    });
  });

  function loadDashboard(id_content) {
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });

    var status_pegawai = $('#status_pegawai').val();
    var tahun = $('#tahun').val();
    var url = '<?=site_url()?>ewai/ewai/'+id_content;

    $.ajax({
      type: "POST",
      dataType: 'html',
      url: url,
      data: {
        status_pegawai: status_pegawai,
        tahun: tahun,
      },
      beforeSend: function() {
        $("#loading-"+id_content).show();
        loadPlaceholder('content-'+id_content);
      },
      success: function (html) {
        setTimeout(function() {
          $("#loading-"+id_content).hide();
          $("#content-"+id_content).html(html);
        }, 500);
      },
      error: function() {
        $("#loading-"+id_content).hide();
        Toast.fire({
          icon: 'error',
          title: 'Terjadi kesalahan, silahkan coba kembali'
        });
      },
    });
  }
</script>