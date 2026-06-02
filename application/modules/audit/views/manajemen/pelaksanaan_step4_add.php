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
<div id="floatmenu" class="label label-inverse">  
  <button type="button" class="btn btn-block bg-gradient-navy action-add-room" title="Tambah Ruangan & Pembahasan" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
</div>
<section class="content ffRoboto">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 col-md-12 col-lg-6">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-md-12 col-lg-6">
        <div class="card">
          <div class="card-body px-2 py-1">
            <div class="row mt-1 mb-1">
              <div class="col-sm-12 col-md-4 col-lg-4">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step3_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Sebelumnya</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step5_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;">Lewati Tahap Ini <i class="fa fa-angle-double-right"></i></a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <input type="hidden" class="form-control form-control-sm form-control form-control-sm-sm" name="internal_id" value="<?=$detail->id?>">
                <button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success" onclick="return confirm('Apakah anda yakin data sudah benar?');" style="width: 100%;">Simpan & Lanjutkan <i class="fa fa-check-circle"></i></button>  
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
          <div class="card-body ffRoboto fs14 p-3">
            <div class="row">
              <div class="col-lg-12 col-sm-12">
                <div id="form-room">
                  <?php
                  if ($room) 
                  {
                    foreach ($room as $row_room) 
                    {
                      ?>
                      <table class="table room table-sm" width="100%">
                        <tr>
                          <td class="p-0">
                            <div class="form-group row">
                              <div class="col-sm-11">
                                <h6 style="background: azure;padding: 10px;color: #323d90;font-weight: 800;border: 1px solid;"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
                              </div>
                              <div class="col-sm-1">
                                <a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Ruangan</label>
                              <div class="col-sm-10">
                                <input type="hidden" class="form-control form-control-sm" name="id_room[]" value="<?=$row_room->id?>">
                                <input type="hidden" class="form-control form-control-sm" name="room_id[]" value="<?=$row_room->id?>">
                                <input class="form-control form-control-sm" name="nama[]" value="<?=$row_room->nama?>" placeholder="Nama Ruangan">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-sm-2 col-form-label">Pembahasan</label>
                              <div class="col-sm-10">
                                <input class="form-control form-control-sm" name="pembahasan[]" value="<?=$row_room->pembahasan?>" placeholder="Pembahasan">
                              </div>
                            </div>
                            <hr class="mb-0" style="border-top: 1px dashed #c1c1c1">
                            <div class="form-group row">
                              <label class="col-sm-12 col-form-label">Susunan Acara</label>
                              <div class="col-sm-12">
                                <div id="form-schedule-<?=$row_room->id?>">
                                  <table class="table table-bordered" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Tanggal</td>
                                      <td align="center" width="20%">Waktu</td>
                                      <td align="center" width="20%">Acara</td>
                                      <td align="center" width="20%">Pembicara</td>
                                      <td align="center" width="20%">Keterangan</td>
                                      <td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-schedule-<?=$row_room->id?>" href="#"><i class="fa fa-plus"></i></a></td>
                                    </tr>
                                    <?php
                                    $no_schedule = 1;
                                    $this->db->select("*", false);
                                    $this->db->from("z_audit_internal_schedule_detail");
                                    $this->db->where("internal_id", $internal_id);
                                    $this->db->where("internal_schedule_room_id", $row_room->id);
                                    $this->db->where("deleted", 0);
                                    $this->db->order_by("tanggal");
                                    $this->db->order_by("waktu");
                                    $schedule = $this->db->get()->result();
                                    foreach ($schedule as $row_schedule) 
                                    {
                                      if ($row_schedule->tanggal == '') 
                                      {
                                        $tanggal = $detail->start_date;
                                      }
                                      else
                                      {
                                        $tanggal = $row_schedule->tanggal;
                                      }
                                      ?>
                                      <tr>
                                        <td align="center" width="1%"><?=$no_schedule++?></td>
                                        <td>
                                          <div class="input-group date" id="tanggal-<?=$row_schedule->id?>" data-target-input="nearest">
                                            <input type="text" name="tanggal[]" value="<?=$tanggal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal-<?=$row_schedule->id?>"/>
                                            <div class="input-group-append" data-target="#tanggal-<?=$row_schedule->id?>" data-toggle="datetimepicker">
                                              <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                            </div>
                                          </div>
                                        </td>
                                        <td><input type="text" value="<?=$row_schedule->waktu?>" name="waktu[]" placeholder='Waktu' class="form-control form-control-sm"></td>
                                        <td><input type="hidden" name="id_schedule[]" id="id_schedule" value="<?=$row_schedule->id?>"><input type="hidden" name="schedule_id[]" id="schedule_id" value="<?=$row_room->id?>"><textarea name="acara[]" id="acara" class="form-control form-control-sm " placeholder="Acara" type="text" required><?=$row_schedule->acara?></textarea></td>
                                        <td><input type="text" value="<?=$row_schedule->pembicara?>" name="pembicara[]" placeholder='Pembicara' class="form-control form-control-sm"></td>
                                        <td><textarea name="keterangan[]" id="keterangan" class="form-control form-control-sm " placeholder="Keterangan"><?=$row_schedule->keterangan?></textarea></td>
                                        <td><a class="btn btn-sm btn-danger action-delete-schedule-<?=$row_room->id?>" href="#"><i class="fa fa-times"></i></a></td>
                                      </tr>
                                      <script type="text/javascript">
                                        $(document).ready(function(){
                                          $('#tanggal-<?=$row_schedule->id?>').datetimepicker({
                                            format: 'Y-MM-DD'
                                          });
                                        });
                                      </script>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                      </table>
                      <script type="text/javascript">
                        $(document).ready(function(){
                          $('.action-add-schedule-<?=$row_room->id?>').bind('click', function(e) {
                            e.preventDefault();
                            var bcount_schedule = Math.floor(Math.random()*500)+1;
                            $('#form-schedule-<?=$row_room->id?> table').append("<tr><td class='countrow_schedule-<?=$row_room->id?>' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$detail->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='id_schedule[]' id='id_schedule' value=''><input type='hidden' name='schedule_id[]' id='schedule_id' value='<?=$row_room->id?>'><textarea name='acara[]' id='acara' class='form-control form-control-sm ' placeholder='Acara' required></textarea></td><td><input type='text' value='' name='pembicara[]' placeholder='Pembicara' class='form-control form-control-sm'></td><td><textarea name='keterangan[]' id='keterangan' class='form-control form-control-sm' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-<?=$row_room->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
                            $('#tanggal-'+bcount_schedule).datetimepicker({
                              format: 'Y-MM-DD'
                            });
                            nomorCounter_schedule();
                          }); 
                          $("#form-schedule-<?=$row_room->id?>").delegate("a.action-delete-schedule-<?=$row_room->id?>", "click", function(e) {
                            e.preventDefault();
                            var trdel = $(this).closest("tr");
                            if ($('#form-schedule-<?=$row_room->id?> table tr').length>1){
                              trdel.closest("tr").remove();
                              nomorCounter_schedule();
                            }
                          }); 
                          function nomorCounter_schedule(){
                            $('#form-schedule-<?=$row_room->id?> table tr td.countrow_schedule-<?=$row_room->id?>').each(function(index) {
                              var rowIndex = $(this).parent().index('#form-schedule-<?=$row_room->id?> table tr');
                              $(this).html(rowIndex);
                            });
                          }
                          nomorCounter_schedule();
                        }); 
                      </script>
                      <?php
                    }
                  }
                  else
                  {
                    ?>
                    <table class="table room table-sm" width="100%">
                      <tr>
                        <td class="p-0">
                          <div class="form-group row">
                            <div class="col-sm-11">
                              <h6 style="background: azure;padding: 10px;color: #323d90;font-weight: 800;border: 1px solid;"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
                            </div>
                            <div class="col-sm-1">
                              <a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Ruangan</label>
                            <div class="col-sm-10">
                              <input type="hidden" class="form-control form-control-sm" name="room_id[]" value="1">
                              <input class="form-control form-control-sm" name="nama[]" value="" placeholder="Nama Ruangan">
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Pembahasan</label>
                            <div class="col-sm-10">
                              <input class="form-control form-control-sm" name="pembahasan[]" value="" placeholder="Pembahasan">
                            </div>
                          </div>
                          <hr class="mb-0" style="border-top: 1px dashed #c1c1c1">
                          <div class="form-group row">
                            <label class="col-sm-12 col-form-label">Susunan Acara</label>
                            <div class="col-sm-12">
                              <div id="form-schedule">
                                <table class="table table-bordered" width="100%">
                                  <tr>
                                    <td align="center" width="1%">No</td>
                                    <td align="center" width="20%">Tanggal</td>
                                    <td align="center" width="20%">Waktu</td>
                                    <td align="center" width="20%">Acara</td>
                                    <td align="center" width="20%">Pembicara</td>
                                    <td align="center" width="20%">Keterangan</td>
                                    <td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-schedule" href="#"><i class="fa fa-plus"></i></a></td>
                                  </tr>
                                </table>
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    </table>
                    <?php
                  }
                  ?>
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
    <?php
    if ($detail_lokasi) 
    {
      ?>
      GMPStart();
      <?php
    }
    ?>

    $('.action-add-schedule').bind('click', function(e) {
      e.preventDefault();
      var bcount_schedule = Math.floor(Math.random()*500)+1;
      $('#form-schedule table').append("<tr><td class='countrow_schedule'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$detail->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='1'><textarea name='acara[]' id='acara' class='form-control form-control-sm ' placeholder='Acara' required></textarea></td><td><input type='text' value='' name='pembicara[]' placeholder='Pembicara' class='form-control form-control-sm'></td><td><textarea name='keterangan[]' id='keterangan' class='form-control form-control-sm ' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule' href='#'><i class='fa fa-times'></i></a></td></tr>");
      $('#tanggal-'+bcount_schedule).datetimepicker({
        format: 'Y-MM-DD'
      });
      nomorCounter_schedule();
    }); 
    $("#form-schedule").delegate("a.action-delete-schedule", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      if ($('#form-schedule table tr').length>1){
        trdel.closest("tr").remove();
        nomorCounter_schedule();
      }
    }); 
    function nomorCounter_schedule(){
      $('#form-schedule table tr td.countrow_schedule').each(function(index) {
        var rowIndex = $(this).parent().index('#form-schedule table tr');
        $(this).html(rowIndex);
      });
    }
    nomorCounter_schedule();

    $('.select2').select2();  
    $('.select3').select2();  
    $('.textarea').summernote();
    $('.action-add-room').bind('click', function(e) {
      e.preventDefault();
      var bcount_room = Math.floor(Math.random()*500)+1;
      $('#form-room').append("<table class='table room table-sm' width='100%'><tr><td style='padding:0;'><div class='form-group row'><div class='col-sm-11'><h6 style='background: azure;padding: 10px;color: #323d90;font-weight: 800;border: 1px solid;'><i class='ion-clipboard mr-1'></i> Nama Ruangan & Pembahasan</h6></div><div class='col-sm-1'><a class='btn btn-sm btn-danger action-delete-room' href='#' style='width:100%;padding:8px;'><i class='fa fa-times'></i> Hapus</a></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Ruangan</label><div class='col-sm-10'><input type='hidden' class='form-control form-control-sm' name='room_id[]' value='"+bcount_room+"'><input class='form-control form-control-sm' name='nama[]' value='' placeholder='Nama Ruangan'></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Pembahasan</label><div class='col-sm-10'><input class='form-control form-control-sm' name='pembahasan[]' value='' placeholder='Pembahasan'></div></div><hr class='mb-0' style='border-top: 1px dashed #c1c1c1'><div class='form-group row'><label class='col-sm-12 col-form-label'>Susunan Acara</label><div class='col-sm-12'><div id='form-schedule-"+bcount_room+"'><table class='table table-bordered' width='100%'><tr><td align='center' width='1%'>No</td><td align='center' width='20%'>Tanggal</td><td align='center' width='20%'>Waktu</td><td align='center' width='20%'>Acara</td><td align='center' width='20%'>Pembicara</td><td align='center' width='20%'>Keterangan</td><td width='3%'><a class='btn btn-sm btn-success btn-sm action-add-schedule-"+bcount_room+"' href='#'><i class='fa fa-plus'></i></a></td></tr></table>");

      $('.action-add-schedule-'+bcount_room).bind('click', function(e) {
        e.preventDefault();
        var bcount_schedule = Math.floor(Math.random()*500)+1;
        $('#form-schedule-'+bcount_room+' table').append("<tr><td class='countrow_schedule' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$detail->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='"+bcount_schedule+"'><textarea name='acara[]' id='acara' class='form-control form-control-sm ' placeholder='Acara' required></textarea></td><td><input type='text' value='' name='pembicara[]' placeholder='Pembicara' class='form-control form-control-sm'></td><td><textarea name='keterangan[]' id='keterangan' class='form-control form-control-sm' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-"+bcount_room+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
        $('#tanggal-'+bcount_schedule).datetimepicker({
          format: 'Y-MM-DD'
        });
        nomorCounter_schedule();
      }); 

      $("#form-schedule-"+bcount_room).delegate("a.action-delete-schedule-"+bcount_room, "click", function(e) {
        e.preventDefault();
        var trdel = $(this).closest("tr");
        if ($('#form-schedule-'+bcount_room+' table tr').length>1){
          trdel.closest("tr").remove();
          nomorCounter_schedule();
        }
      });

      function nomorCounter_schedule(){
        $('#form-schedule-'+bcount_room+' table tr td.countrow_schedule').each(function(index) {
          var rowIndex = $(this).parent().index('#form-schedule-'+bcount_room+' table tr');
          $(this).html(rowIndex);
        });
      }
      nomorCounter_schedule();
    }); 

$("#form-room").delegate("a.action-delete-room", "click", function(e) {
  e.preventDefault();
  var trdel = $(this).closest("tr");
  if ($('#form-room table').length>1){
    trdel.closest("table").remove();
  }
});
});
</script>