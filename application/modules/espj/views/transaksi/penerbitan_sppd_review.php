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

  .fcdarkblue {
    color: darkblue;
  }

  #map {
    width: 100%;
    height: 230px;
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
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
          </div>
        </div>
      </div>
      <div class="col-sm-7">
        <div class="card">
          <div class="card-body p-3">
            <div class="row">
              <div class="col-sm-12">
                <table class="table table-bordered table-sm fs14 mb-0">
                  <tr>
                    <td width="22%"><b>Tahun</b></td>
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
                  <?php
                  if ($detail->rincian_output != '')
                  {
                    ?>
                    <tr>
                      <td><b>Rincian Output</b></td>
                      <td align="center" width="1%">:</td>
                      <td><?=$detail->rincian_output?></td>
                    </tr>
                    <?php
                  }
                  else
                  {
                    ?>
                    <tr>
                      <td><b>Rincian Output</b></td>
                      <td align="center" width="1%">:</td>
                      <td><b class="fcred">NON-PKPT/PKPP</b></td>
                    </tr>
                    <?php
                  }
                  ?>
                  <?php
                  if ($detail->sub_detail_ro != '')
                  {
                    ?>
                    <tr>
                      <td><b>Sub Detail RO</b></td>
                      <td align="center" width="1%">:</td>
                      <td><?=$detail->sub_detail_ro?></td>
                    </tr>
                    <?php
                  }
                  ?>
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
                      <td><b>Lokasi Kegiatan</b></td>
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
              <!-- <div class="col-sm-6 mt-3">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step1_add/'.base64_encode($internal_id).'/?session=SPD'?>" class="btn btn-sm btn-default" style="width: 100%;" target="_blank"><i class="fa fa-tasks"></i> Ubah Kegiatan</a>
              </div>
              <div class="col-sm-6 mt-3">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step2_add/'.base64_encode($internal_id).'/?session=SPD'?>" class="btn btn-sm btn-default" style="width: 100%;" target="_blank"><i class="ion-ios-people"></i> Ubah Pelaksana</a>
              </div> -->
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-2">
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
                <div class="col-sm-12">
                  <span class="fs12"><?=$row_lokasi->lokasi_detail?></span>
                </div>
                <div class="col-sm-12" style="align-self: center;">
                  <a href="https://www.google.com/maps/dir/?api=1&origin=-6.1750485,106.8223313&destination=<?=$row_lokasi->latitude?>,<?=$row_lokasi->longitude?>" class="btn btn-sm btn-default fs12 float-right" target="_blank">Get Directions</a>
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
      <div class="col-sm-3 fs14">
        <div class="card">
          <div class="card-body px-2 py-1">
            <div class="row mt-1 mb-1">
              <div class="col-sm-12">
                <div class="form-group row mb-2">
                  <label class="col-sm-12">Nomor SPD</label>
                  <div class="col-sm-12">
                    <input type="text" name="nomor_spd" value="<?=$nomor_spd?>" class="form-control form-control-sm" placeholder="Nomor SPD" readonly>
                    <input type="hidden" name="nomor_spd_old" value="<?=$detail->nomor_spd?>" class="form-control form-control-sm" placeholder="Nomor SPD" readonly>
                  </div>
                </div>
                <div class="form-group row mb-2">
                  <label class="col-sm-12">Kode SPD</label>
                  <div class="col-sm-12">
                    <input type="text" name="kode_spd" value="<?=$kode_spd?>" class="form-control form-control-sm" placeholder="Kode SPD" readonly>
                  </div>
                </div>
                <div class="form-group row mb-2">
                  <label class="col-sm-12">Usulan MAK</label>
                  <div class="col-sm-12">
                    <input type="text" name="usulan_mak" value="<?=$detail->usulan_mak?>" class="form-control form-control-sm" placeholder="Usulan MAK" <?php if ($detail_sppd_pending) {} else { echo 'readonly'; } ?>>
                  </div>
                </div>
                <div class="form-group row mb-2">
                  <label class="col-sm-12">Tanggal Pengeluaran</label>
                  <div class="col-sm-12">
                    <div class="input-group date" id="tanggal_pengeluaran_spd" data-target-input="nearest">
                      <input type="text" value="<?= $tanggal_pengeluaran_spd ?>" name="tanggal_pengeluaran_spd" class="form-control form-control-sm datetimepicker-input tanggal_pengeluaran_spd" data-target="#tanggal_pengeluaran_spd" <?php if ($detail_sppd_pending) {} else { echo 'readonly'; } ?>/>
                      <div class="input-group-append" data-target="#tanggal_pengeluaran_spd" data-toggle="datetimepicker">
                        <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body px-2 py-1">
            <div class="row mt-1 mb-1">
              <?php
              if ($detail_sppd_pending)
              {
                ?>
                <div class="col-sm-6">
                  <a href="<?=site_url().'espj/transaksi/penerbitan_sppd'?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Kembali</a>
                </div>
                <div class="col-sm-6">
                  <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
                  <button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success" onclick="return confirm('Apakah anda yakin data sudah benar?');" style="width: 100%;">Terbitkan <i class="fa fa-check-circle"></i></button>
                </div>
                <?php
              }
              else
              {
                ?>
                <div class="col-sm-12">
                  <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
                  <a href="<?=site_url().'espj/transaksi/penerbitan_sppd'?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Kembali</a>
                </div>
                <?php
              }
              ?>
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
                <h6 class="header-bluesky"><b class="fcorange"><i class="fa fa-info-circle ml-2 mr-1"></i> SPD Pelaksana Tugas Pending</b></h6>
              </div>
              <div class="col-sm-12 pd0">
                <div class="table-responsive" id="form-peserta">
                  <table class="table table-sm table-bordered table-striped fs14" width="100%" id="datatable1">
                    <thead>
                      <tr class="fw800" style="color: #3c8dbc;">
                        <td align="center" class="tvalign" colspan="2" width="1%">NO</td>
                        <td align="center" class="tvalign" width="15%">NAMA</td>
                        <td align="center" class="tvalign" width="10%">NIP</td>
                        <td align="center" class="tvalign" width="15%">JABATAN</td>
                        <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                        <td align="center" class="tvalign" width="10%">
                          TEMPAT BERANGKAT
                        </td>
                        <td align="center" class="tvalign" width="10%">
                          TEMPAT TUJUAN
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_jenis_lokasi', $list_lokasi, '', '', "class='form-control form-control-sm all-jenis-lokasi' style='width:100%;'")) ?>
                        </td>
                        <td align="center" class="tvalign" width="10%">
                          ANGKUTAN
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_jenis_angkutan', $list_angkutan, '', '', "class='form-control form-control-sm all-jenis-angkutan' style='width:100%;'")) ?>
                        </td>
                        <td align="center" class="tvalign" width="10%">
                          ANGGARAN
                          <?= str_replace(array("\r", "\n"), '', form_dropdown('opt_sppd_anggaran', $list_sppd_anggaran, '', '', "class='form-control form-control-sm all-jenis-anggaran' style='width:100%;'")) ?>
                        </td>
                        <td align="center" class="tvalign" width="5%">J. HARI</td>
                        <td align="center" class="tvalign" width="5%">TERBIT SPD <input type="checkbox" name="sesuai_all" value="1" class="form-control cb-sesuai-all" style="width: 17px;height: 17px;cursor: pointer;" <?php if (!$cek_user_verifikasi) { echo "checked"; } ?>></td>
                        <!-- <td align="center" class="tvalign" width="1%">AKSI</td> -->
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      if ($detail_sppd_pending)
                      {
                        foreach ($detail_sppd_pending as $row)
                        {
                          $this->db->select("COUNT(distinct tanggal) as jumlah_hari", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $tanggal_pelaksana = $this->db->get()->row();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $this->db->order_by("tanggal", "ASC");
                          $tanggal_result = $this->db->get()->result();
                          if ($tanggal_result)
                          {
                            $pelaksana_date = array();
                            foreach($tanggal_result as $row_tanggal)
                            {
                              $pelaksana_date[] = $row_tanggal->tanggal;
                            }
                            $pelaksana_list_tanggal = implode("','",$pelaksana_date);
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
                            <td class="tvalign" align="center" width="1%"><?=$no++?></td>
                            <td class="tvalign" align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                            <td class="tvalign"><?=$row->eksternal_nama?> <?php if ($show_double == true) { echo '<i class="show-double far fa-eye" title="Lihat Kegiatan Lain" id="'.$row->auditor_id.'"></i>'; } ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_jabatan) != '') { echo $row->eksternal_jabatan; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_instansi) != '') { echo $row->eksternal_instansi; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('asal_kabkota_id[]', $list_berangkat, $row->asal_kabkota_id, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_lokasi_id[]', $list_lokasi, $row->internal_lokasi_id, '', "class='form-control form-control-sm lokasi-list' style='width:100%;'")) ?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_angkutan[]', $list_angkutan, $row->jenis_angkutan, '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td>
                            <td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('sppd_anggaran[]', $list_sppd_anggaran, $row->sppd_anggaran, '', "class='form-control form-control-sm anggaran-list' style='width:100%;'")) ?></td>
                            <td class="tvalign" align="center"><?=rupiah($tanggal_pelaksana->jumlah_hari)?> Hari</td>
                            <td class="tvalign" align="center"><input type="checkbox" name="sesuai[]" value="1" class="form-control cb-sesuai" id="cb-sesuai-<?=$row->id?>" style="width: 16px;height: 16px;cursor: pointer;" <?php if ($row->sppd_verifikasi == 1) { echo"checked"; } ?>><input type="hidden" name="sppd_verifikasi[]" value="<?=$row->sppd_verifikasi?>" class="cb-sesuai-value" id="cb-verifikasi-<?=$row->id?>"><input type="hidden" name="internal_auditor_id[]" value="<?=$row->id?>"></td>
                            <!-- <td align="center"><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-trash"></i></a></td> -->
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
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="form-group row mb-0">
              <div class="col-sm-12 pd0">
                <h6 class="header-bluesky"><b class="fcgreen"><i class="fa fa-check-circle ml-2 mr-1"></i> SPD Pelaksana Tugas Terbit</b></h6>
              </div>
              <div class="col-sm-12 pd0">
                <div class="table-responsive" id="form-peserta">
                  <table class="table table-sm table-bordered table-striped fs14" width="100%" id="datatable2">
                    <thead>
                      <tr class="fw800" style="color: #3c8dbc;">
                        <td align="center" class="tvalign" colspan="2" width="1%">NO</td>
                        <td align="center" class="tvalign" width="15%">NAMA</td>
                        <td align="center" class="tvalign" width="10%">NIP</td>
                        <td align="center" class="tvalign" width="15%">JABATAN</td>
                        <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                        <td align="center" class="tvalign" width="10%">TEMPAT BERANGKAT</td>
                        <td align="center" class="tvalign" width="10%">TEMPAT TUJUAN</td>
                        <td align="center" class="tvalign" width="10%">ANGKUTAN</td>
                        <td align="center" class="tvalign" width="10%">ANGGARAN</td>
                        <td align="center" class="tvalign" width="10%">TANGGAL PENGELUARAN</td>
                        <td align="center" class="tvalign" width="5%">J. HARI</td>
                        <td align="center" class="tvalign" width="1%">AKSI</td>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      if ($detail_sppd_terbit)
                      {
                        foreach ($detail_sppd_terbit as $row)
                        {
                          $this->db->select("COUNT(distinct tanggal) as jumlah_hari", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $tanggal_pelaksana = $this->db->get()->row();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $this->db->order_by("tanggal", "ASC");
                          $tanggal_result = $this->db->get()->result();
                          if ($tanggal_result)
                          {
                            $pelaksana_date = array();
                            foreach($tanggal_result as $row_tanggal)
                            {
                              $pelaksana_date[] = $row_tanggal->tanggal;
                            }
                            $pelaksana_list_tanggal = implode("','",$pelaksana_date);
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

                          if ($row->sppd_anggaran == 1)
                          {
                            $sppd_anggaran = 'ANGGARAN ITJEN - PERJADIN';
                          }
                          else if ($row->sppd_anggaran == 2)
                          {
                            $sppd_anggaran = 'ANGGARAN ITJEN - NON PERJADIN';
                          }
                          else if ($row->sppd_anggaran == 3)
                          {
                            $sppd_anggaran = 'ANGGARAN NON ITJEN';
                          }
                          else if ($row->sppd_anggaran == 4)
                          {
                            $sppd_anggaran = 'TANPA ANGGARAN';
                          }
                          else
                          {
                            $sppd_anggaran = '-';
                          }
                          ?>
                          <tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
                            <td class="tvalign" align="center" width="1%"><?=$no++?></td>
                            <td class="tvalign" align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                            <td class="tvalign"><?=$row->eksternal_nama?> <?php if ($show_double == true) { echo '<i class="show-double far fa-eye" title="Lihat Kegiatan Lain" id="'.$row->auditor_id.'"></i>'; } ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_jabatan) != '') { echo $row->eksternal_jabatan; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_instansi) != '') { echo $row->eksternal_instansi; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?=$row->kabkota_berangkat?></td>
                            <td class="tvalign"><?=$row->kabkota_nama?></td>
                            <td class="tvalign"><?=$row->sppd_jenis_angkutan?></td>
                            <td class="tvalign"><?=$sppd_anggaran?></td>
                            <td class="tvalign"><?=tanggal($row->sppd_pengeluaran)?></td>
                            <td class="tvalign" align="center"><?=rupiah($tanggal_pelaksana->jumlah_hari)?> Hari</td>
                            <td class="tvalign" align="center"><a class="btn btn-sm btn-danger action-batal-terbit" id="<?=$row->id?>" title="Batal Terbit SPD" style="color: white;"><i class="fa fa-times"></i></a></td>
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
      <div class="col-sm-12">
        <div class="card">
          <div class="card-body">
            <div class="form-group row mb-0">
              <div class="col-sm-12 pd0">
                <h6 class="header-bluesky"><b class="fcdarkblue"><i class="fa fa-warning ml-2 mr-1"></i> SPD Pelaksana Tugas Anggaran ITJEN - Non Perjadin / Non Anggaran ITJEN / Tanpa Anggaran</b></h6>
              </div>
              <div class="col-sm-12 pd0">
                <div class="table-responsive" id="form-peserta">
                  <table class="table table-sm table-bordered table-striped fs14" width="100%" id="datatable3">
                    <thead>
                      <tr class="fw800" style="color: #3c8dbc;">
                        <td align="center" class="tvalign" colspan="2" width="1%">NO</td>
                        <td align="center" class="tvalign" width="15%">NAMA</td>
                        <td align="center" class="tvalign" width="10%">NIP</td>
                        <td align="center" class="tvalign" width="15%">JABATAN</td>
                        <td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
                        <td align="center" class="tvalign" width="10%">TEMPAT BERANGKAT</td>
                        <td align="center" class="tvalign" width="10%">TEMPAT TUJUAN</td>
                        <td align="center" class="tvalign" width="10%">ANGKUTAN</td>
                        <td align="center" class="tvalign" width="10%">ANGGARAN</td>
                        <td align="center" class="tvalign" width="5%">J. HARI</td>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 1;
                      if ($detail_sppd_non)
                      {
                        foreach ($detail_sppd_non as $row)
                        {
                          $this->db->select("COUNT(distinct tanggal) as jumlah_hari", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $tanggal_pelaksana = $this->db->get()->row();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_auditor_detail");
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("internal_auditor_id", $row->id);
                          $this->db->where("deleted", 0);
                          $this->db->order_by("tanggal", "ASC");
                          $tanggal_result = $this->db->get()->result();
                          if ($tanggal_result)
                          {
                            $pelaksana_date = array();
                            foreach($tanggal_result as $row_tanggal)
                            {
                              $pelaksana_date[] = $row_tanggal->tanggal;
                            }
                            $pelaksana_list_tanggal = implode("','",$pelaksana_date);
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

                          if ($row->sppd_anggaran == 1)
                          {
                            $sppd_anggaran = 'ANGGARAN ITJEN - PERJADIN';
                          }
                          else if ($row->sppd_anggaran == 2)
                          {
                            $sppd_anggaran = 'ANGGARAN ITJEN - NON PERJADIN';
                          }
                          else if ($row->sppd_anggaran == 3)
                          {
                            $sppd_anggaran = 'ANGGARAN NON ITJEN';
                          }
                          else if ($row->sppd_anggaran == 4)
                          {
                            $sppd_anggaran = 'TANPA ANGGARAN';
                          }
                          else
                          {
                            $sppd_anggaran = '-';
                          }
                          ?>
                          <tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
                            <td class="tvalign" align="center" width="1%"><?=$no++?></td>
                            <td class="tvalign" align="center" width="1%"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
                            <td class="tvalign"><?=$row->eksternal_nama?> <?php if ($show_double == true) { echo '<i class="show-double far fa-eye" title="Lihat Kegiatan Lain" id="'.$row->auditor_id.'"></i>'; } ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_nip) != '') { echo $row->eksternal_nip; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_jabatan) != '') { echo $row->eksternal_jabatan; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?php if (trim($row->eksternal_instansi) != '') { echo $row->eksternal_instansi; } else { echo '-'; }  ?></td>
                            <td class="tvalign"><?=$row->kabkota_berangkat?></td>
                            <td class="tvalign"><?=$row->kabkota_nama?></td>
                            <td class="tvalign"><?=$row->sppd_jenis_angkutan?></td>
                            <td class="tvalign"><?=$sppd_anggaran?></td>
                            <td class="tvalign" align="center"><?=rupiah($tanggal_pelaksana->jumlah_hari)?> Hari</td>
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
    <?php
    if ($detail_lokasi)
    {
      ?>
      GMPStart();
      <?php
    }
    ?>

    $('#tanggal_pengeluaran_spd').datetimepicker({
      format: 'Y-MM-DD'
    });

    $('.select2').select2();

    $("#datatable1").dataTable({
      "responsive": false,
      "paging":   false,
      "autoWidth": false,
      "info":     false,
      "searching": false,
      "ordering": false,
      "fixedHeader": true
    });

    $("#datatable2").dataTable({
      "responsive": false,
      "paging":   false,
      "autoWidth": false,
      "info":     false,
      "searching": false,
      "ordering": false,
      "fixedHeader": true
    });

    $("#datatable3").dataTable({
      "responsive": false,
      "paging":   false,
      "autoWidth": false,
      "info":     false,
      "searching": false,
      "ordering": false,
      "fixedHeader": true
    });

    $('body').on('change', '.cb-sesuai-all', function() {
      if (this.checked) {
        $(".cb-sesuai").attr('checked', true);
        $(".cb-sesuai-value").val(1);
      } else {
        $(".cb-sesuai").attr('checked', false);
        $(".cb-sesuai-value").val(0);
      }
    });

    $('body').on('change', '.cb-sesuai', function() {
      var pelaksana_id = $(this).attr("id").split("-")[2];
      if (this.checked) {
        $("#cb-sesuai-"+pelaksana_id).attr('checked', true);
        $("#cb-verifikasi-"+pelaksana_id).val(1);
      } else {
        $("#cb-sesuai-"+pelaksana_id).attr('checked', false);
        $("#cb-verifikasi-"+pelaksana_id).val(0);
      }
    });

    $('body').on('change', '.all-jenis-angkutan', function() {
      var jenis_angkutan = $(this).val();
      $(".angkutan-list").val(jenis_angkutan);
    });

    $('body').on('change', '.all-jenis-anggaran', function() {
      var jenis_anggaran = $(this).val();
      $(".anggaran-list").val(jenis_anggaran);
    });

    $('body').on('change', '.all-jenis-lokasi', function() {
      var jenis_lokasi = $(this).val();
      $(".lokasi-list").val(jenis_lokasi);
    });

    $('body').on('click', '.action-batal-terbit', function() {
      var isExecuted = confirm("Apakah anda yakin akan membatalkan penerbitan SPD ini?");
      if (isExecuted)
      {
        var internal_id         = '<?=$internal_id?>';
        var internal_auditor_id = $(this).attr("id");
        $.ajax({
          url: '<?php echo site_url(); ?>espj/transaksi/penerbitan_sppd_batal/'+btoa(internal_auditor_id),
          dataType: 'json',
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
            window.location.reload();
          }
        });
      }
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
</script>
