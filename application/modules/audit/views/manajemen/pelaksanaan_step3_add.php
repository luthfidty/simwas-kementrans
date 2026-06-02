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

  tr:hover {
    cursor: move;
  }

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
                <?php
                if ($from == '') 
                {
                  ?>
                  <a href="<?=site_url().'audit/manajemen/perencanaan_anggaran/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Sebelumnya</a>
                  <?php
                }
                ?>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <button type="submit" name="reset_tanggal" value="reset_tanggal" class="btn btn-sm btn-primary" onclick="return confirm('Apakah anda yakin akan mereset tanggal pelaksana?');" style="width: 100%;background: #fd7e14;border-color: #fd7e14;">Reset Tanggal Pelaksana <i class="fa fa-refresh ml-1"></i></button>  
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <input type="hidden" name="start_date" value="<?=$detail->start_date?>">
                <input type="hidden" name="end_date" value="<?=$detail->end_date?>">
                <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
                <button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success" onclick="return confirm('Apakah anda yakin data sudah benar?');" style="width: 100%;">Simpan & Selesai <i class="fa fa-check-circle"></i></button>  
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
        <div class="card px-3 py-2">
          <div class="card-body p-0" style="overflow: auto;">
            <table class="mb-0 table-sm fs14" style="width:100%;">
              <tr>
                <td width="100px" align="right" style="font-weight: 800;">Keterangan :</td>
                <td width="80px" class="fcwhite fs12" style="background:#c82333;min-width: 120px;" align="center">BLOKIR PENUGASAN</td>
                <td width="80px" class="fcwhite fs12" style="background:#f96d01;min-width: 120px;" align="center">DOUBLE PENUGASAN</td>
                <td width="80px" class="fcblack fs12" style="background:#feffa9;min-width: 120px;" align="center">TANGGAL TIDAK SESUAI</td>
                <td width="150px" align="right" style="font-weight: 800;">Sub Jenis Penugasan Blokir :</td>
                <?php
                foreach ($ref_subtipe_blokir as $row_ref) 
                {
                  ?>
                  <td width="80px" class="fcblack fs14" style="min-width: 120px;border: 1px solid #ccc;" align="center"><?=$row_ref->nama?></td>
                  <?php
                }
                ?>
              </tr>
            </table> 
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="form-group row mb-0">
              <div class="col-sm-12 pd0">
                <div class="alert alert-info alert-dismissible fs14">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h5 class="fs16"><i class="icon fas fa-info"></i> Info!</h5>
                  <ol class="pl-3 mb-0">
                    <li>Silahkan mapping tanggal pelaksana sesuai dengan yang ditugaskan, dengan cara klik icon kalendar pada setiap baris pelaksana.</li>
                    <li>Untuk mereset semua tanggal pelaksana sesuai dengan tanggal penugasan awal, silahkan klik tombol "Reset Tanggal Pelaksana" diatas.</li>
                    <li>Untuk mengurutkan pelaksana, silahkan drag baris tabel dibawah untuk menaikan atau menurunkan posisi sesuai urutan yang diinginkan.</li>
                  </ol>
                </div>
              </div>
              <div class="col-sm-12 pd0">
                <h6 class="header-bluesky"><b><i class="ion-ios-people ml-2 mr-1"></i> Mapping Tanggal & Pengurutan Pelaksana</b></h6>
              </div>
              <div class="col-sm-12 pd0">
                <div class="table-responsive" id="form-peserta">
                  <table class="table table-sm table-bordered" width="100%" id="datatable1">
                    <thead>
                      <tr class="fw800 fs14" style="color: #3c8dbc;">
                        <td align="center" class="tvalign" colspan="2">NO</td>
                        <td align="center" class="tvalign" width="15%">NAMA</td>
                        <td align="center" class="tvalign" width="10%">NIP</td>
                        <td align="center" class="tvalign" width="10%">JABATAN</td>
                        <td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
                        <td align="center" class="tvalign" width="10%">SATKER/INSTANSI</td>
                        <td align="center" class="tvalign" width="10%">
                          LOKASI BERANGKAT
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_asal_kabkota_id', $list_berangkat, '', '', "class='form-control form-control-sm all-lokasi-berangkat' style='width:100%;'")) ?>
                        </td>
                        <td align="center" class="tvalign" width="10%">
                          LOKASI TUJUAN
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_tujuan_kabkota_id', $list_tujuan, '', '', "class='form-control form-control-sm all-lokasi-tujuan' style='width:100%;'")) ?>
                        </td>
                        <td align="center" class="tvalign" width="1%">TANGGAL PELAKSANA</td>
                      </tr>
                    </thead>
                    <tbody class="fs14 fw200">
                      <?php
                      $no = 1;
                      if ($detail_auditor) 
                      {
                        foreach ($detail_auditor as $row) 
                        {
                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $this->db->order_by("tanggal", "ASC");
                          $tanggal_pelaksana = $this->db->get()->result();
                          if ($tanggal_pelaksana) 
                          {
                            $pelaksana_date = array(); 
                            foreach($tanggal_pelaksana as $row_tanggal) 
                            { 
                              $pelaksana_date[] = $row_tanggal->tanggal; 
                            }
                            $pelaksana_list_tanggal = implode("','",$pelaksana_date);
                          }
                          else
                          {
                            $pelaksana_list_tanggal = '';
                          }

                          if ($list_tanggal != $pelaksana_list_tanggal) 
                          {
                            $bg_tanggal = '#feffa9';
                          }
                          else
                          {
                            $bg_tanggal = '';
                          }

                          // CHECK DOUBLE PENUGASAN
                          $data  = $this->spj_model->cek_double_penugasan1_block($start_date, $end_date, $internal_id, $row->auditor_id);
                          $data2 = $this->spj_model->cek_double_penugasan($start_date, $end_date, $internal_id, $row->auditor_id);
                          if ($data) 
                          {
                            $class_tanggal = 'alert-danger';
                            $show_double = true;
                          } 
                          else 
                          {
                            if ($data2) 
                            {
                              $class_tanggal = 'alert-warning';
                              $show_double = true;
                            }
                            else
                            {
                              $class_tanggal = '';
                              $show_double = false;
                            }
                          }
                          ?>
                          <tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
                            <td class="countrow tvalign" align="center" width="1%"><?=$no++?></td>
                            <td align="center" width="1%" class="tvalign"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                            <td class="tvalign"><input name="id[]" id="id" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><input name="sort_order[]" id="sort_order" class="form-control form-control-sm sort_order" type="hidden" value="<?=$row->sort_order?>"/><?=$row->eksternal_nama?> <?php if ($show_double == true) { echo '<i class="show-double far fa-eye" title="Lihat Kegiatan Lain" id="'.$row->auditor_id.'"></i>'; } ?></td>
                            <td class="tvalign"><?php if ($row->eksternal_nip == '' || $row->eksternal_nip == '0') { echo '-'; } else { echo $row->eksternal_nip; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_jabatan == '') { echo '-'; } else { echo $row->eksternal_jabatan; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_panggol == '') { echo '-'; } else { echo $row->eksternal_panggol; }?></td>
                            <td class="tvalign"><?php if ($row->eksternal_instansi == '') { echo '-'; } else { echo $row->eksternal_instansi; }?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('asal_kabkota_id[]', $list_berangkat, $row->asal_kabkota_id, '', "class='form-control form-control-sm lokasi-berangkat-list' style='width:100%;' required")) ?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_kabkota_id[]', $list_tujuan, $row->internal_lokasi_id, '', "class='form-control form-control-sm lokasi-tujuan-list' style='width:100%;'")) ?></td>
                            <td width="15%" class="tvalign">
                              <div class="input-group date" id="tanggal_penugasan_<?=$row->id?>" data-target-input="nearest">
                                <input type="text" value="<?=$list_tanggal?>" name="tanggal_penugasan[]" class="form-control form-control-sm datepicker-input tanggal_penugasan_<?=$row->id?>" data-target="#tanggal_penugasan_<?=$row->id?>" placeholder="Tanggal Penugasan" required/>
                                <div class="input-group-append" data-target="#tanggal_penugasan_<?=$row->id?>" data-toggle="datepicker">
                                  <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                                </div>
                              </div>
                            </td>
                          </tr>
                          <script type="text/javascript">
                            $(document).ready(function() {
                              var data = ['<?=$pelaksana_list_tanggal?>'];
                              var start_date = '<?=$start_date?>';
                              var end_date = '<?=$end_date?>';
                              $('#tanggal_penugasan_<?=$row->id?>').datepicker({
                                format: "yyyy-mm-dd",
                                multidate: true,
                                todayHighlight: true,
                                startDate : start_date,
                                endDate   : end_date
                              });
                              $('#tanggal_penugasan_<?=$row->id?>').datepicker('setDates', data);

                              <?php
                              if ($row->kategori == 'INTERNAL') 
                              {
                                ?>
                                get_data_pegawai_penugasan('<?=$row->auditor_id?>','<?=$row->id?>', data);
                                <?php
                              }
                              ?>
                            });
                          </script>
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

    var fixHelperModified = function(e, tr) {
      var $originals = tr.children();
      var $helper = tr.clone();
      $helper.children().each(function(index) {
        $(this).width($originals.eq(index).width())
      });
      return $helper;
    },

    updateIndex = function(e, ui) {
      $('td.countrow', ui.item.parent()).each(function (i) {
        $(this).html(i+1);
      });
      $('.sort_order', ui.item.parent()).each(function (i) {
        $(this).val(i + 1);
      });
    };

    $("#datatable1 tbody").sortable({
      helper: fixHelperModified,
      stop: updateIndex
    }).disableSelection();

    $("tbody").sortable({
      distance: 5,
      delay: 100,
      opacity: 0.6,
      cursor: 'move',
      update: function() {}
    });

    <?php
    if ($detail_lokasi) 
    {
      ?>
      GMPStart();
      <?php
    }
    ?>

    $("#datatable1").dataTable({
      "responsive": false,
      "paging":   false,
      "autoWidth": false,
      "info":     false,
      "searching": false,
      "ordering": false,
      "fixedHeader": true
    });

    $('body').on('change', '.all-lokasi-berangkat', function() {
      var jenis_lokasi = $(this).val();
      $(".lokasi-berangkat-list").val(jenis_lokasi);
    });

    $('body').on('change', '.all-lokasi-tujuan', function() {
      var jenis_lokasi = $(this).val();
      $(".lokasi-tujuan-list").val(jenis_lokasi);
    });

    $('body').on('click', '.show-double', function() {
      var internal_id = '<?=$internal_id?>';
      var auditor_id  = $(this).attr("id");
      var start_date  = '<?=$start_date?>';
      var end_date    = '<?=$end_date?>';
      $.ajax({
        url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_sidebar/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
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
          $.unblockUI();
          $('.sidebar_penugasan').html(data);
          $(".sidebar_penugasan").toggleClass('is-shift-sidebar-penugasan');
        }
      });
    });

  });

  function get_data_pegawai_penugasan(auditor_id, id, data) 
  {
    var start_date  = '<?=$start_date?>';
    var end_date    = '<?=$end_date?>';
    var internal_id = '<?=$internal_id?>';

    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/audit/manajemen/get_data_pegawai_penugasan') ?>",
      dataType: "json",
      data: {
        auditor_id: auditor_id,
        start_date: start_date,
        end_date: end_date,
        internal_id: internal_id
      },
      success: function(dt) {
        var disableDates = dt.dateblock;
        var enableDates  = dt.dateavailable;
        if (dt.status == 'success') 
        {
          $('#tanggal_penugasan_'+id).datepicker("destroy");
          $('#tanggal_penugasan_'+id).datepicker({
            format: "yyyy-mm-dd",
            multidate: true,
            todayHighlight: true,
            startDate : start_date,
            endDate   : end_date,
            beforeShowDay: function(date){
              ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
              if(disableDates.indexOf(ymd) != -1){
                return false;
              }
              else{
                return true;
              }
            }
          });
          $('#tanggal_penugasan_'+id).datepicker("refresh");
          $('#tanggal_penugasan_'+id).datepicker('setDates', enableDates);
        }
        else
        {
          $('#tanggal_penugasan_'+id).datepicker('setDates', data);
        }
      }
    });
  }
</script>