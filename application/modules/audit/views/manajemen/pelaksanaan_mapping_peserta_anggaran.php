<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=xxx&libraries=places"></script>
<style type="text/css">
  .header-bluesky {
    background: #eeeeee;
    padding: 8px !important;
    color: #0766cc !important;
    border-radius: 10px 10px 0px 0px;
    font-family: 'Roboto';
    font-weight: 800;
    margin: 0px;
    text-align: left !important;
  }

  .header-bluesky-add {
    float: right;
    font-size: 14px;
    padding: 4px 10px;
    color: white !important;
    background: #0766cc !important;
    border-radius: 10px;
    margin-top: -2px;
    cursor: pointer;
    font-weight: 800;
  }

  .img-circle-sm {
    width: 32px;height: 32px;border-radius: 10px;
  }

  .datepicker-dropdown {
    margin-top: 58px;
  }

  .input-group-text {
    border-top-left-radius: .25rem !important;
    border-bottom-left-radius: .25rem !important;
  }

  .alert-danger {
    color: white;
    -webkit-animation: danger 1000ms infinite;
    -moz-animation: danger 1000ms infinite;
    -o-animation: danger 1000ms infinite;
    animation: danger 1000ms infinite;
  }

  @-webkit-keyframes danger {
    0% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
    50% { background-color: #dc3545; -webkit-box-shadow: 0 0 20px #dc3545; }
    100% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
  }

  @-moz-keyframes danger {
    0% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
    50% { background-color: #dc3545; -moz-box-shadow: 0 0 20px #dc3545; }
    100% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
  }

  @-o-keyframes danger {
    0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
    50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
    100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
  }

  @keyframes danger {
    0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
    50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
    100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
  }

  .alert-warning {
    color: white;
    -webkit-animation: warning 1000ms infinite;
    -moz-animation: warning 1000ms infinite;
    -o-animation: warning 1000ms infinite;
    animation: warning 1000ms infinite;
  }

  @-webkit-keyframes warning {
    0% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
    50% { background-color: #f96d01; -webkit-box-shadow: 0 0 20px #f96d01; }
    100% { background-color: #f27c21; -webkit-box-shadow: 0 0 3px #f27c21; }
  }

  @-moz-keyframes warning {
    0% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
    50% { background-color: #f96d01; -moz-box-shadow: 0 0 20px #f96d01; }
    100% { background-color: #f27c21; -moz-box-shadow: 0 0 3px #f27c21; }
  }

  @-o-keyframes warning {
    0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
    50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
    100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
  }

  @keyframes warning {
    0% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
    50% { background-color: #f96d01; box-shadow: 0 0 20px #f96d01; }
    100% { background-color: #f27c21; box-shadow: 0 0 3px #f27c21; }
  }

  /*tr:hover {
    cursor: move;
  }*/

  .fcdarkblue {
    color: darkblue;
  }

  #map {
    width: 100%;
    height: 200px;
  }

  .gmnoprint {
    display: none;
  }

  .tvalign {
    vertical-align: middle !important;
  }

  .show-double {
    cursor: pointer;
    float: right;
  }
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<?php
function tanggal_indo($tanggal, $cetak_hari = false){
  $hari = array ( 1 =>    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu'
  );

  $bulan = array (1 =>   'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  );
  $split    = explode('-', $tanggal);
  $tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

  if ($cetak_hari) {
    $num = date('N', strtotime($tanggal));
    return $hari[$num] . ', ' . $tgl_indo;
  }
  return $tgl_indo;
}

if ($detail->start_date == $detail->end_date) 
{
  $tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);
}
else
{
  $tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true).' s.d '.tanggal_indo(date('Y-m-d', strtotime($detail->end_date)), true);
}
?>
<section class="content ffRoboto">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-9 col-md-12 col-lg-9">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
          </div>
        </div>
      </div>
      <div class="col-sm-3 col-md-12 col-lg-3">
        <div class="card">
          <div class="card-body px-2 py-1">
            <div class="row mt-1 mb-1">
              <div class="col-sm-12 col-md-12 col-lg-12">
                <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
                <button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success" onclick="return confirm('Apakah anda yakin data sudah benar?');" style="width: 100%;">Simpan <i class="fa fa-check-circle"></i></button>  
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-sm-9">
                <table class="table table-bordered table-sm fs14 mb-0">
                  <tr>
                    <td width="15%"><b>Tahun</b></td>
                    <td align="center" width="1%">:</td>
                    <td><?=$detail->tahun?></td>
                  </tr>
                  <tr>
                    <td><b>Satuan Kerja</b></td>
                    <td align="center" width="1%">:</td>
                    <td><?=$detail->pelaksana?></td>
                  </tr>
                  <tr>
                    <td><b>Jenis Penugasan</b></td>
                    <td align="center" width="1%">:</td>
                    <td><?=$detail->tipe_pengawasan?></td>
                  </tr>
                  <tr>
                    <td><b>Sub Jenis Penugasan</b></td>
                    <td align="center" width="1%">:</td>
                    <td><?=$detail->sub_tipe_pengawasan?></td>
                  </tr>
                  <?php
                  if ($detail->usulan_mak != '') 
                  {
                    ?>
                    <tr>
                      <td><b>Usulan MAK</b></td>
                      <td align="center" width="1%">:</td>
                      <td><?=$detail->usulan_mak?></td>
                    </tr>
                    <?php
                  }
                  ?>
                  <tr>
                    <td><b>Judul Kegiatan</b></td>
                    <td align="center" width="1%">:</td>
                    <td><?=$detail->judul?></td>
                  </tr>
                  <tr>
                    <td><b>Tanggal Pelaksanaan</b></td>
                    <td align="center" width="1%">:</td>
                    <td><button type="button" class="btn btn-sm btn-tool fcdarkblue mt-1 mb-1" style="background: #e8e8e8;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></button></td>
                  </tr>
                  <?php
                  if ($detail_lokasi) 
                  {
                    ?>
                    <tr>
                      <td><b>Lokasi Kegiaatan</b></td>
                      <td align="center" width="1%">:</td>
                      <td>
                        <ul class="pl-3 mb-0">
                          <?php
                          foreach ($detail_lokasi as $row_lokasi) 
                          {
                            echo '<li>'.$row_lokasi->provinsi_nama.' - '.$row_lokasi->kabkota_nama.' ('.$row_lokasi->lokasi_detail.')</li>';
                          }
                          ?>
                        </ul>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                </table>
              </div>
              <div class="col-sm-3">
                <?php
                if ($detail_lokasi) 
                {
                  ?>
                  <div class="card p-0 mt-1 mb-0">
                    <div id="map"></div>
                    <div class="row p-2">
                      <?php
                      $no_lokasi = 1;
                      foreach ($detail_lokasi as $row_lokasi) 
                      {
                        if ($no_lokasi != 1) 
                        {
                          ?>
                          <div class="col-sm-12">
                            <hr class="hr-dash mt-1 mb-1">
                          </div>
                          <?php
                        }
                        ?>
                        <div class="col-sm-8">
                          <span class="fs12"><?=$row_lokasi->lokasi_detail?></span>
                        </div>
                        <div class="col-sm-4" style="align-self: center;">
                          <a href="https://www.google.com/maps/dir/?api=1&origin=-6.1750485,106.8223313&destination=<?=$row_lokasi->latitude?>,<?=$row_lokasi->longitude?>" class="btn btn-sm btn-default" target="_blank">Get Directions</a>
                        </div>
                        <?php
                        $no_lokasi++;
                      }
                      ?>
                    </div>
                  </div>
                  <?php
                }
                ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="form-group row mb-0">
              <div class="col-sm-12 pd0">
                <h6 class="header-bluesky"><b><i class="ion-ios-people ml-2 mr-1"></i> Mapping Anggaran Pelaksana</b></h6>
              </div>
              <div class="col-sm-12 pd0">
                <div class="table-responsive" id="form-peserta">
                  <table class="table table-sm table-bordered" width="100%" id="datatable1">
                    <thead>
                      <tr class="fw800 fs14" style="color: #3c8dbc;">
                        <td align="center" class="tvalign" colspan="2">NO</td>
                        <td align="center" class="tvalign" width="15%">NAMA</td>
                        <td align="center" class="tvalign" width="15%">NIP</td>
                        <td align="center" class="tvalign" width="15%">JABATAN</td>
                        <td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
                        <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                        <td align="center" class="tvalign" width="15%">
                          ANGGARAN
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_sppd_anggaran', $list_sppd_anggaran, '', '', "class='form-control form-control-sm all-jenis-anggaran' style='width:100%;'")) ?>
                        </td>
                      </tr>
                    </thead>
                    <tbody class="fs14 fw200">
                      <?php
                      $no = 1;
                      if ($detail_auditor) 
                      {
                        foreach ($detail_auditor as $row) 
                        {
                          ?>
                          <tr class="<?=$class_tanggal?>">
                            <td class="countrow tvalign" align="center" width="1%"><?=$no++?></td>
                            <td align="center" width="1%" class="tvalign"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                            <td class="tvalign"><input name="id[]" id="id" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><?=$row->eksternal_nama?></td>
                            <td class="tvalign"><?php if ($row->eksternal_nip == '' || $row->eksternal_nip == '0') { echo '-'; } else { echo $row->eksternal_nip; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_jabatan == '') { echo '-'; } else { echo $row->eksternal_jabatan; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_panggol == '') { echo '-'; } else { echo $row->eksternal_panggol; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_instansi == '') { echo '-'; } else { echo $row->eksternal_instansi; }?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('sppd_anggaran[]', $list_sppd_anggaran, $row->sppd_anggaran, '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td>
                          </tr>
                          <?php
                        }
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> 
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
  let map;
  let infoWindow;
  let mapOptions;
  let bounds;

  function GMPStart(){
    infoWindow = new google.maps.InfoWindow;
    mapOptions = {
      mapTypeId: google.maps.MapTypeId.ROADMAP,
    } 
    map = new google.maps.Map(document.getElementById('map'), mapOptions);      
    bounds = new google.maps.LatLngBounds();
    <?php
    foreach ($detail_lokasi as $row_map) 
    {
      $nama = $row_map->lokasi_detail;
      $lat  = $row_map->latitude;
      $long = $row_map->longitude;
      if ($lat != '') 
      {
        ?>
        addMarker(<?=$lat?>, <?=$long?>, '<?=$nama?>');
        <?php
      }
    }
    ?>

    var location;
    var marker;

    function addMarker(lat, lng, info){
      location = new google.maps.LatLng(lat, lng);
      bounds.extend(location);
      marker = new google.maps.Marker({
        map: map,
        position: location
      });       
      map.fitBounds(bounds);

      <?php
      if (COUNT($detail_lokasi) == 1) 
      {
        ?>
        zoomChangeBoundsListener = google.maps.event.addListenerOnce(map, 'bounds_changed', function(event) {
          if (this.getZoom()){
            this.setZoom(16);
          }
        });
        setTimeout(function(){google.maps.event.removeListener(zoomChangeBoundsListener)}, 2000);
        <?php
      }
      ?>

      bindInfoWindow(marker, map, infoWindow, info);
    }

    function bindInfoWindow(marker, map, infoWindow, html){
      google.maps.event.addListener(marker, 'click', function() {
        infoWindow.setContent(html);
        infoWindow.open(map, marker);
      });
    }
  }

  $(document).ready(function() {
    $(".select2").select2();

    <?php
    if ($detail_lokasi) 
    {
      ?>
      GMPStart();
      <?php
    }
    ?>

    $('body').on('change', '.all-jenis-anggaran', function() {
      var jenis_anggaran = $(this).val();
      $(".anggaran-list").val(jenis_anggaran);
    });

    $("#datatable1").dataTable({
      "responsive": false,
      "paging":   false,
      "autoWidth": false,
      "info":     false,
      "searching": false,
      "ordering": false,
      "fixedHeader": true
    });
  });
</script>