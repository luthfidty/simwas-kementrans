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

  .alert-warning {
    color: #1f2d3d !important;
    background: #ffe597 !important;
    border-color: #fff5d7;
  }

  [class*=icheck-]>input:first-child+input[type=hidden]+label::before, [class*=icheck-]>input:first-child+label::before {
    border: 1px solid #000000;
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
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step1_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Sebelumnya</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <button type="submit" name="reset_tanggal" value="reset_tanggal" class="btn btn-sm btn-primary" onclick="return confirm('Apakah anda yakin akan mereset tanggal pelaksana?');" style="width: 100%;background: #fd7e14;border-color: #fd7e14;">Reset Tanggal Pelaksana <i class="fa fa-refresh ml-1"></i></button>  
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <input type="hidden" name="start_date" value="<?=$detail->start_date?>">
                <input type="hidden" name="end_date" value="<?=$detail->end_date?>">
                <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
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
                <h6 class="header-bluesky"><b><i class="ion-ios-people ml-2 mr-1"></i> Pelaksana Tugas</b> 
                  <span class="header-bluesky-add action-add-eksternal"><b><i class="fa fa-plus"></i></b> Add Eksternal</span>
                  <!-- <span class="header-bluesky-add action-add mr-2"><b><i class="fa fa-plus"></i></b> Add Internal</span>  -->
                  <span data-toggle="modal" data-target="#pegawaiModal" class="header-bluesky-add mr-2"><b><i class="fa fa-plus"></i></b> Add Internal</span>
                </div>
                <div class="col-sm-12 pd0">
                  <div class="table-responsive" id="form-peserta">
                    <table class="table table-sm table-bordered" width="100%" id="datatable1">
                      <thead>
                        <tr class="fw800 fs14" style="color: #3c8dbc;">
                          <td align="center" class="tvalign">NO</td>
                          <td align="center" class="tvalign" width="15%">NAMA</td>
                          <td align="center" class="tvalign" width="15%">NIP</td>
                          <td align="center" class="tvalign" width="15%">JABATAN</td>
                          <td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
                          <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                          <td align="center" class="tvalign" width="10%">
                            POSISI
                            <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_posisi_id', $list_posisi, '', '', "class='form-control form-control-sm all-jenis-posisi' style='width:100%;'")) ?>
                          </td>
                          <td align="center" class="tvalign" width="10%">
                            ANGKUTAN
                            <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_jenis_angkutan', $list_angkutan, '', '', "class='form-control form-control-sm all-jenis-angkutan' style='width:100%;'")) ?>
                          </td>
                          <td align="center" class="tvalign" width="10%">
                            ANGGARAN
                            <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_sppd_anggaran', $list_sppd_anggaran, '', '', "class='form-control form-control-sm all-jenis-anggaran' style='width:100%;'")) ?>
                          </td>
                          <td align="center" class="tvalign" width="1%">AKSI</td>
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
                            if ($row->kategori == 'EKSTERNAL')
                            {
                              $class_tanggal = '';
                              $show_double = false;
                            }
                            else
                            {
                              $data  = $this->audit_internal_model->get_data_penugasan($start_date, $end_date, $internal_id, $row->auditor_id);
                              if ($data['data']) 
                              {
                                $class_tanggal = 'alert-danger';
                                $show_double = true;
                              } 
                              else 
                              {
                                if ($data['data2']) 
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
                            }

                            if ($row->kategori == 'EKSTERNAL')
                            {
                              ?>
                              <tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
                                <td class="countrow" align="center" width="5%"><?=$no++?></td>
                                <td><input name="id_auditor_eksternal[]" id="id_auditor_eksternal" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><input name="eksternal_nama[]" id="eksternal_nama" class="form-control form-control-sm binput3" placeholder="Nama" type="text" value="<?=$row->eksternal_nama?>" required/></td>
                                <td><input name="eksternal_nip[]" id="eksternal_nip" class="form-control form-control-sm" placeholder="NIP" type="number" value="<?=$row->eksternal_nip?>"/></td>
                                <td><input name="eksternal_jabatan[]" id="eksternal_jabatan" class="form-control form-control-sm" placeholder="Jabatan" type="text" value="<?=$row->eksternal_jabatan?>"/></td>
                                <td><input name="eksternal_panggol[]" id="eksternal_panggol" class="form-control form-control-sm" placeholder="Pangkat/Golongan" type="text" value="<?=$row->eksternal_panggol?>"/></td>
                                <td><input name="eksternal_instansi[]" id="eksternal_instansi" class="form-control form-control-sm" placeholder="Instansi" type="text" value="<?=$row->eksternal_instansi?>"/></td>
                                <td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td>
                                <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jenis_angkutan[]', $list_angkutan, $row->jenis_angkutan, '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td>
                                <td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_sppd_anggaran[]', $list_sppd_anggaran, $row->sppd_anggaran, '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td>
                                <td align="center"><a class="btn btn-sm btn-danger action-delete-eksternal" href="#"><i class="fa fa-trash"></i></a></td>
                              </tr>
                              <?php
                            }
                            else
                            {
                              ?>
                              <tr id="bg-pelaksana-<?=$row->id?>" class="<?=$class_tanggal?> space-pegawai-<?=$row->auditor_id?>" style="background:<?=$bg_tanggal?>;">
                                <td class="countrow" align="center" width="5%"><?=$no++?></td>
                                <td><input name="id_auditor_internal[]" id="id_auditor_internal" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, $row->auditor_id, '', "id='auditor-".$row->id."' class='form-control form-control-sm select2 binput1' style='width:100%;' required")) ?></td>
                                <td><span id="internal-nip-<?=$row->id?>"><?=$row->eksternal_nip?></span></td>
                                <td><input name="internal_jabatan[]" id="internal-jabatan-<?=$row->id?>" class="form-control form-control-sm" placeholder="Jabatan" type="text" value="<?=$row->eksternal_jabatan?>" required/></td>
                                <td><span id="internal-panggol-<?=$row->id?>"><?=$row->eksternal_panggol?></span></td>
                                <td><span id="internal-instansi-<?=$row->id?>"><?=$row->eksternal_instansi?></span></td>
                                <td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td>
                                <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, $row->jenis_angkutan, '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td>
                                <td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_sppd_anggaran[]', $list_sppd_anggaran, $row->sppd_anggaran, '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td>
                                <td width="1%" align="center"><a class="btn btn-sm btn-danger action-delete" id="delete-<?=$row->auditor_id?>" href="#"><i class="fa fa-trash"></i></a></td>
                              </tr>
                              <script type="text/javascript">
                                $(document).ready(function() {
                                  $("#auditor-<?=$row->id?>").change(function() {
                                    var auditor_id = $(this).val();
                                    get_data_pegawai(auditor_id, '<?=$row->id?>');
                                    get_data_pegawai_penugasan(auditor_id, '<?=$row->id?>');
                                  });
                                });
                              </script>
                              <?php
                            }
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
  <div class="modal fade" id="pegawaiModal" tabindex="-1" role="dialog" aria-labelledby="pegawaiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl ffRoboto">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> Daftar Pegawai</h5>
        </div>
        <div class="modal-body p-3" style="overflow: auto;">
          <div class="row">
            <div class="col-lg-12">
              <h4 class="fs14 fw800 text-center border p-2 text-white" style="background: #0766cc;">FILTER TIM KERJA</h4>
            </div>
            <div class="col-lg-12 p-2 pt-4 mb-2">
              <div class="row">
                <?php
                foreach ($bidang as $row_bidang) {
                  ?>
                  <div class="col-sm-3 col-md-3 col-lg-3">
                    <div class="form-group clearfix">
                      <div class="icheck-primary d-inline">
                        <input type="checkbox" name="tim_kerja[]" class="tim-kerja" id="<?=$row_bidang->nama?>" value="<?=$row_bidang->nama?>">
                        <label class="ellipsis" for="<?=$row_bidang->nama?>" title="<?=$row_bidang->nama?>">
                          <?=$row_bidang->nama?>
                        </label>
                      </div>
                    </div>
                  </div>
                  <?php
                }
                ?>
              </div>
            </div>
            <div class="col-lg-12">
              <table class="table table-sm table-bordered table-hover fs14" id="datatable-pegawai" width="100%">
                <thead class="text-white fw800" style="background: #0766cc;">
                  <tr>
                    <td align="center">NO</td>
                    <td align="center">NAMA</td>
                    <td align="center">SATUAN KERJA</td>
                    <td align="center">TIM KERJA</td>
                    <td align="center">JABATAN</td>
                    <td align="center">ADD <i class="fa fa-check-circle"></i></td>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no_pelaksana  = 1;
                  $tim_kerja     = '';
                  $class_tanggal = '';
                  if ($daftar_pegawai) 
                  {
                    foreach ($daftar_pegawai as $row) 
                    {
                      if ($row->internal_auditor_id != '') {
                        $checked = 'checked';
                      } else {
                        $checked = '';
                      }

                      $duplicate = $this->audit_internal_model->get_data_penugasan($start_date, $end_date, $internal_id, $row->id);
                      if ($duplicate['data']) 
                      {
                        $class_tanggal = 'alert-danger text-white';
                        $show_double = true;
                      } 
                      else 
                      {
                        if ($duplicate['data2']) 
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

                      if ($tim_kerja != $row->tim_kerja) {
                        ?>
                        <tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
                          <td align="center" colspan="6" class="fw800" style="background: aliceblue;"><?=strtoupper(strtolower($row->tim_kerja))?></i></td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                        </tr>
                        <?php
                      }
                      ?>
                      <tr class="pegawai-search <?=$class_tanggal?>" data-category="<?=$row->tim_kerja?>">
                        <td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
                        <td>
                          <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
                          <?=$row->nama?> <?php if ($show_double) { echo '<span class="open-penugasan accordion-toggle" id="duplicate-'.$row->id.'" data-toggle="collapse" data-target="#tr-duplicate-'.$row->id.'" aria-expanded="false" aria-controls="tr-duplicate-'.$row->id.'"><i class="fa fa-eye" title="Lihat Surat Tugas Lain"></i></span>'; } ?>
                        </td>
                        <td><?=$row->satuan_kerja?></td>
                        <td><?=$row->tim_kerja?></td>
                        <td><?=$row->jabatan?></td>
                        <td align="center" class="tvalign" width="5%">
                          <div class="icheck-primary d-inline">
                            <input type="checkbox" name="cbAdd[]" id="cb-<?=$row->id?>" value="1" class="form-control cb-add" style="width: 16px;height: 16px;cursor: pointer;" <?=$checked?>>
                            <label class="ellipsis" for="cb-<?=$row->id?>">
                              &nbsp;
                            </label>
                          </div>
                        </td>
                      </tr>
                      <?php
                      if ($show_double) {
                        ?>
                        <tr class="collapse" id="tr-duplicate-<?=$row->id?>" data-parent="#datatable-pegawai">
                          <td colspan="6" class="p-0">
                            <div id="space-st-<?=$row->id?>"></div>
                          </td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                          <td class="d-none">&nbsp;</td>
                        </tr>
                        <?php
                      }
                      ?>
                      <?php
                      $tim_kerja = $row->tim_kerja;
                    }
                  }
                  else
                  {
                    ?>
                    <tr>
                      <td align="center" colspan="6"><i class="fcgrey">Pegawai tidak tersedia</i></td>
                    </tr>
                    <?php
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
  <script type="text/javascript">
    $(document).ready(function(){
      $("#datatable-pegawai").dataTable({
        "responsive": false,
        "paging":   false,
        "autoWidth": false,
        "info":     false,
        "searching": true,
        "ordering": false,
        "fixedHeader": false
      });
    });
  </script>
  <script type="text/javascript">
    var $filterCheckboxes = $('.tim-kerja');
    var filterFunc = function () {
      var selectedFilters = {};

      $filterCheckboxes.filter(":checked").each(function () {
        if (!selectedFilters.hasOwnProperty(this.name)) {
          selectedFilters[this.name] = [];
        }

        selectedFilters[this.name].push(this.value);
      });

      var $filteredResults = $('.pegawai-search');

      $.each(selectedFilters, function (name, filterValues) {
        $filteredResults = $filteredResults.filter(function () {
          var matched = false,
          currentFilterValues = $(this).data("category").split(";");

          $.each(currentFilterValues, function (_, currentFilterValue) {
            if ($.inArray(currentFilterValue, filterValues) != -1) {
              matched = true;
              return false;
            }
          });

          return matched;
        });
      });

      $('.pegawai-search').hide().filter($filteredResults).show();
    };

    $filterCheckboxes.on("change", filterFunc);
  </script>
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

    function get_data_pegawai(auditor_id, id) 
    {
      $.ajax({
        type: "POST",
        url: "<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>",
        dataType: "json",
        data: {
          auditor_id: auditor_id,
        },
        success: function(data) {
          if (data.status == 'success') 
          {
            $("#internal-nip-"+id).html(data.result['nip']);
            $("#internal-jabatan-"+id).val(data.result['jabatan']);
            $("#internal-panggol-"+id).html(data.result['pangkat']+' - '+data.result['golongan']);
            $("#internal-instansi-"+id).html(data.result['satker']);
          }
        }
      });
    }

    function get_data_pegawai_penugasan(auditor_id, id) 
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
        // if (dt.status == 'success') 
        // {
        //   $('#tanggal_penugasan_internal_'+id).datepicker("destroy");
        //   $('#tanggal_penugasan_internal_'+id).datepicker({
        //     format: "yyyy-mm-dd",
        //     multidate: true,
        //     todayHighlight: true,
        //     startDate : start_date,
        //     endDate   : end_date,
        //     beforeShowDay: function(date){
        //       ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
        //       // ymd = date.getFullYear() + "-" + (date.getMonth() + 1) + "-" + date.getDate();
        //       if(disableDates.indexOf(ymd) != -1){
        //         return false;
        //       }
        //       else{
        //         return true;
        //       }
        //     }
        //   });
        //   $('#tanggal_penugasan_internal_'+id).datepicker("refresh");
        //   $('#tanggal_penugasan_internal_'+id).datepicker('setDates', enableDates);
        //   var tanggal_pelaksana = $('.tanggal_penugasan_internal_'+id).val();
        //   if (tanggal_pelaksana == null) 
        //   {
        //     $('#bg-pelaksana-'+id).remove();
        //   }
        //   else
        //   {
        //     $('#bg-pelaksana-'+id).addClass("alert-danger");
        //     document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
        //   }
        // }
        // else
        // {
        //   $('#tanggal_penugasan_internal_'+id).datepicker('setDates', enableDates);
        //   // $('#internal-block-'+id).val(0);
        // }
          if (disableDates != null) 
          {
            $('#bg-pelaksana-'+id).addClass("alert-danger");
            document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
          }
          else
          {
            if (dt.datadouble == true) 
            {
              $('#bg-pelaksana-'+id).addClass("alert-warning");
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
            }
            else
            {
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
            }
          }

          if (dt.showtugas == true) 
          {
            modalPenugasanDouble('<?=$internal_id?>', auditor_id);
          }
        }
      });
    }

    function get_data_pegawai_penugasan2(auditor_id, id) 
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
        // if (dt.status == 'success') 
        // {
        //   $('#tanggal_penugasan_internal_'+id).datepicker("destroy");
        //   $('#tanggal_penugasan_internal_'+id).datepicker({
        //     format: "yyyy-mm-dd",
        //     multidate: true,
        //     todayHighlight: true,
        //     startDate : start_date,
        //     endDate   : end_date,
        //     beforeShowDay: function(date){
        //       ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
        //       // ymd = date.getFullYear() + "-" + (date.getMonth() + 1) + "-" + date.getDate();
        //       if(disableDates.indexOf(ymd) != -1){
        //         return false;
        //       }
        //       else{
        //         return true;
        //       }
        //     }
        //   });
        //   $('#tanggal_penugasan_internal_'+id).datepicker("refresh");
        //   $('#tanggal_penugasan_internal_'+id).datepicker('setDates', enableDates);
        //   var tanggal_pelaksana = $('.tanggal_penugasan_internal_'+id).val();
        //   if (tanggal_pelaksana == null) 
        //   {
        //     $('#bg-pelaksana-'+id).remove();
        //   }
        //   else
        //   {
        //     $('#bg-pelaksana-'+id).addClass("alert-danger");
        //     document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
        //   }
        // }
        // else
        // {
        //   $('#tanggal_penugasan_internal_'+id).datepicker('setDates', enableDates);
        //   // $('#internal-block-'+id).val(0);
        // }
          if (disableDates != null) 
          {
            $('#bg-pelaksana-'+id).addClass("alert-danger");
            document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
          }
          else
          {
            if (dt.datadouble == true) 
            {
              $('#bg-pelaksana-'+id).addClass("alert-warning");
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
            }
            else
            {
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
              document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
            }
          }

        // if (dt.showtugas == true) 
        // {
        //   modalPenugasanDouble('<?=$internal_id?>', auditor_id);
        // }
        }
      });
    }

    function modalPenugasanDouble(internal_id, auditor_id) {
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
    }

  // function modalAddPegawai(internal_id) {
  //   $.ajax({
  //     url: '<?php echo site_url(); ?>audit/manajemen/add_penugasan_pegawai/'+btoa(internal_id),
  //     dataType: 'html',
  //     beforeSend: function() {
  //       $.blockUI({ css: { 
  //         border: 'none', 
  //         backgroundColor: '#000', 
  //         '-webkit-border-radius': '10px', 
  //         '-moz-border-radius': '10px', 
  //         opacity: .5, 
  //         color: '#fff'
  //       } }); 
  //     },
  //     success: function (data) {
  //       $.unblockUI();
  //       $('#activator').html(data);
  //     }
  //   });
  // }

    $(document).ready(function() {
    // var fixHelperModified = function(e, tr) {
    //   var $originals = tr.children();
    //   var $helper = tr.clone();
    //   $helper.children().each(function(index) {
    //     $(this).width($originals.eq(index).width())
    //   });
    //   return $helper;
    // },

    // updateIndex = function(e, ui) {
    //   $('td.countrow', ui.item.parent()).each(function (i) {
    //     $(this).html(i+1);
    //   });
    //   $('.sort_order', ui.item.parent()).each(function (i) {
    //     $(this).val(i + 1);
    //   });
    // };

    // $("#datatable1 tbody").sortable({
    //   helper: fixHelperModified,
    //   stop: updateIndex
    // }).disableSelection();

    // $("tbody").sortable({
    //   distance: 5,
    //   delay: 100,
    //   opacity: 0.6,
    //   cursor: 'move',
    //   update: function() {}
    // });

      <?php
      if ($detail_lokasi) 
      {
        ?>
        GMPStart();
        <?php
      }
      ?>

      $("#binput1").select2();
      $("#binput2").select2();
      $('.select2').select2();
      $('#start_date').datetimepicker({
        format: 'Y-MM-DD'
      });
      $('#end_date').datetimepicker({
        format: 'Y-MM-DD'
      });

      // $("#datatable1").dataTable({
      //   "responsive": false,
      //   "paging":   false,
      //   "autoWidth": false,
      //   "info":     false,
      //   "searching": false,
      //   "ordering": false,
      //   "fixedHeader": true
      // });

      $('body').on('change', '.all-jenis-anggaran', function() {
        var jenis_anggaran = $(this).val();
        $(".anggaran-list").val(jenis_anggaran);
      });

      $('body').on('change', '.all-jenis-posisi', function() {
        var jenis_posisi = $(this).val();
        $(".posisi-list").val(jenis_posisi);
      });

      $('body').on('change', '.all-jenis-angkutan', function() {
        var jenis_angkutan = $(this).val();
        $(".angkutan-list").val(jenis_angkutan);
      });

      $('body').on('click', '.open-penugasan', function() {
        var auditor_id  = $(this).attr('id').split("-")[1];
        var internal_id = '<?=$internal_id?>';
        var start_date  = '<?=$start_date?>';
        var end_date    = '<?=$end_date?>';
        $.ajax({
          url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_table/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
          dataType: 'html',
          success: function (data) {
            $('#space-st-'+auditor_id).html(data);
          }
        });
      });

    // $('body').on('click', '.action-add-internal', function() {
    //   modalAddPegawai('<?=$internal_id?>');
    // });

      $('body').on('click', '.cb-add', function() {
        var auditor_id = $(this).attr('id').split('-')[1];
        var isChecked = $(this).is(":checked");
        if (isChecked) {
          var bcount = Math.floor(Math.random() * 500) + 1;
          $('#form-peserta table').append("<tr id='bg-pelaksana-"+bcount+"' class='space-pegawai-"+auditor_id+"'><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_internal[]' id='id_auditor_internal' class='form-control form-control-sm' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td><span id='internal-nip-"+bcount+"'>NIP</span></td><td><input name='internal_jabatan[]' id='internal-jabatan-"+bcount+"' class='form-control form-control-sm' placeholder='Jabatan' type='text' value='' required/></td><td><span id='internal-panggol-"+bcount+"'>Pangkat/Golongan</span></td><td><span id='internal-instansi-"+bcount+"'>Satker/Instansi</span></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_sppd_anggaran[]', $list_sppd_anggaran, '', '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td><td width='1%' align='center'><a class='btn btn-sm btn-danger action-delete' id='delete-"+auditor_id+"' href='#'><i class='fa fa-trash'></i></a></td></tr>");
          $('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
          $("#binput1-" + bcount).select2();
          $("#binput1-" + bcount).val(auditor_id).change();
          get_data_pegawai(auditor_id, bcount);
          get_data_pegawai_penugasan2(auditor_id, bcount);
          nomorCounter();
        } else {
          $('.space-pegawai-'+auditor_id).remove();
          nomorCounter();
        }
      });

      $('.action-add').bind('click', function(e) {
        e.preventDefault();
        var bcount = Math.floor(Math.random() * 500) + 1;
        $('#form-peserta table').append("<tr id='bg-pelaksana-"+bcount+"'><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_internal[]' id='id_auditor_internal' class='form-control form-control-sm' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td><span id='internal-nip-"+bcount+"'>NIP</span></td><td><input name='internal_jabatan[]' id='internal-jabatan-"+bcount+"' class='form-control form-control-sm' placeholder='Jabatan' type='text' value='' required/></td><td><span id='internal-panggol-"+bcount+"'>Pangkat/Golongan</span></td><td><span id='internal-instansi-"+bcount+"'>Satker/Instansi</span></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_sppd_anggaran[]', $list_sppd_anggaran, '', '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td><td width='1%' align='center'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-trash'></i></a></td></tr>");
        $('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
        $("#binput1-" + bcount).select2();
        $("#binput1-" + bcount).change(function() {
          var auditor_id = $(this).val();
          get_data_pegawai(auditor_id, bcount);
          get_data_pegawai_penugasan(auditor_id, bcount);
        });
        nomorCounter();
      });

      $('.action-add-eksternal').bind('click', function(e) {
        e.preventDefault();
        var bcount_eksternal = Math.floor(Math.random() * 500) + 1;
        $('#form-peserta table').append("<tr><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_eksternal[]' id='id_auditor_eksternal' class='form-control form-control-sm' type='hidden' value=''/><input name='eksternal_nama[]' id='eksternal_nama' class='form-control form-control-sm binput3' placeholder='Nama' type='text' value='' required/><td><input name='eksternal_nip[]' id='eksternal_nip' class='form-control form-control-sm' placeholder='NIP' type='number' value=''/></td><td><input name='eksternal_jabatan[]' id='eksternal_jabatan' class='form-control form-control-sm' placeholder='Jabatan' type='text' value=''/></td><td><input name='eksternal_panggol[]' id='eksternal_panggol' class='form-control form-control-sm' placeholder='Pangkat/Golongan' type='text' value=''/></td><td><input name='eksternal_instansi[]' id='eksternal_instansi' class='form-control form-control-sm' placeholder='Instansi' type='text' value=''/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_sppd_anggaran[]', $list_sppd_anggaran, '', '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td><td align='center'><a class='btn btn-sm btn-danger action-delete-eksternal' href='#'><i class='fa fa-trash'></i></a></td></tr>");
        nomorCounter();
      });

      $("#form-peserta").delegate("a.action-delete", "click", function(e) {
        e.preventDefault();
        var trdel = $(this).closest("tr");
        var auditor_id = $(this).attr('id').split('-')[1];
        if ($('#form-peserta table tr').length > 1) {
          if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
            var setuju = confirm('Anda Yakin Menghapus Data?');
            if (setuju == true) {
              trdel.closest("tr").remove();
              $('#cb-'+auditor_id).prop('checked', false);
              nomorCounter();
            }
          } else {
            trdel.closest("tr").remove();
            $('#cb-'+auditor_id).prop('checked', false);
            nomorCounter();
          }
        }
      });

      $("#form-peserta").delegate("a.action-delete-eksternal", "click", function(e) {
        e.preventDefault();
        var trdel = $(this).closest("tr");
        if ($('#form-peserta table tr').length > 1) {
          if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
            var setuju = confirm('Anda Yakin Menghapus Data?');
            if (setuju == true) {
              trdel.closest("tr").remove();
              nomorCounter();
            }
          } else {
            trdel.closest("tr").remove();
            nomorCounter();
          }
        }
      });

      function nomorCounter() {
        $('#form-peserta table tr td.countrow').each(function(index) {
          var rowIndex = $(this).parent().index('#form-peserta table tr');
          <?php
          if (!$detail_auditor) 
          {
            ?>
            $(this).html(rowIndex + 1);
            <?php
          }
          else
          {
            ?>
            $(this).html(rowIndex);
            <?php
          }
          ?>
        });
      }

    // function nomorCounter() {
    //   $('#form-peserta table tr td.countrow input.sort_order').each(function(index) {
    //     var rowIndex = $(this).parent().index('#form-peserta table tr td.countrow');
    //     <?php
    //     if (!$detail_auditor) 
    //     {
    //       ?>
    //       $(this).html(rowIndex + 1);
    //       <?php
    //     }
    //     else
    //     {
    //       ?>
    //       $(this).html(rowIndex + 1);
    //       <?php
    //     }
    //     ?>
    //   });

    //   // $('#form-peserta table tr td input.sort_order').each(function(index) {
    //   //   var rowIndex = $(this).parent().index('#form-peserta table tr td');
    //   //   var order = rowIndex / 10;
    //   //   var values = order.toString().split(".");
    //   //   $(this).val(values[0]);
    //   // });
    // }

      nomorCounter();
    });
  </script>