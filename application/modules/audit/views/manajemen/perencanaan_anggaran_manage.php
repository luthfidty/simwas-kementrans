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
                <a href="<?=site_url().'audit/manajemen/perencanaan_anggaran/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Kembali</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step3_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-warning" style="width: 100%;"><i class="fa fa-angle-double-right"></i> Lewati Langkah Ini</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
                <button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success" onclick="return confirm('Apakah anda yakin data sudah benar?');" style="width: 100%;">Simpan Rencana Biaya <i class="fa fa-check-circle"></i></button>  
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-9">
            <div class="card">
              <div class="card-body p-3">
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
                          echo '<li>'.$detail_lokasi->provinsi_nama.' - '.$detail_lokasi->kabkota_nama.' ('.$detail_lokasi->lokasi_detail.')</li>';
                          ?>
                        </ul>
                      </td>
                    </tr>
                    <?php
                  }
                  ?>
                  <input type="hidden" name="negara_id" value="<?=$detail_lokasi->negara_id?>" id="negara_id">
                  <input type="hidden" name="provinsi_id" value="<?=$detail_lokasi->provinsi_id?>" id="provinsi_id">
                  <input type="hidden" name="kabkota_id" value="<?=$detail_lokasi->kabkota_id?>" id="kabkota_id">
                </table>
              </div>
            </div>
          </div>
          <div class="col-sm-3">
            <div class="card p-0 mb-0">
              <div class="col-sm-12 mt-2">
                <span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
                <div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Biaya Transportasi</span> <span class="fcgreen fw600 fs14 float-right" id="text-transportasi"><?=rupiah2($subtotal_transportasi)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Uang Harian</span> <span class="fcgreen fw600 fs14 float-right" id="text-harian"><?=rupiah2($subtotal_harian)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Biaya Paket Meeting</span> <span class="fcgreen fw600 fs14 float-right" id="text-pmeeting"><?=rupiah2($subtotal_pmeeting)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Biaya Penginapan</span> <span class="fcgreen fw600 fs14 float-right" id="text-penginapan"><?=rupiah2($subtotal_penginapan)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Uang Representasi</span> <span class="fcgreen fw600 fs14 float-right" id="text-representasi"><?=rupiah2($subtotal_representasi)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Biaya Narasumber</span> <span class="fcgreen fw600 fs14 float-right" id="text-narsum"><?=rupiah2($subtotal_narsum)?></span>
                  </div>
                  <hr class="hr-dash my-1">
                  <div class="d-flex justify-content-between">
                    <span class="fs14 float-left">Biaya Lain Lain</span> <span class="fcgreen fw600 fs14 float-right" id="text-lain"><?=rupiah2($subtotal_lain)?></span>
                  </div>
                </div>
                <div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
                  <span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right" id="text-total"><?=rupiah2($ttransportasi + $tharian + $tpmeeting + $tpenginapan + $trepresentasi + $tnarasumber + $tlain)?></b></span>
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
                <div class="form-group row mb-1">
                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">A. BIAYA TRANSPORTASI <span class="action-add-transportasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-transportasi">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Jenis Transportasi</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Paket</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_transportasi = 0;
                        foreach ($daftar_transportasi as $row)
                        {
                          $subtotal_transportasi += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-transportasi" align="center" width="1%"><?=$no++?>.</td>
                            <td><?=str_replace(array("\r", "\n"), '', form_dropdown('jenis_transportasi[]', $list_transportasi, $row->jenis_transportasi, '', "id='jenis-transportasi-$row->id' class='form-control form-control-sm' style='width:100%;'")) ?></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-transportasi-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-transportasi" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-transportasi-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-transportasi" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-transportasi-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-transportasi" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-transportasi-<?=$row->id?>" value="<?=$row->total * 1?>" class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td>
                            <td><input type="text" name="keterangan[]" id="keterangan-transportasi-<?=$row->id?>" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="rincian[]" id="rincian-transportasi-<?=$row->id?>" value="<?=$row->rincian?>" class="brincian"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-transportasi" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <script type="text/javascript">
                            $('#jenis-transportasi-<?=$row->id?>').on('change', function() {
                              var provinsi_id        = $("#provinsi_id").val();
                              var kabkota_id         = $("#kabkota_id").val();
                              var jenis_transportasi = $(this).val();
                              get_mapping_transportasi(jenis_transportasi, provinsi_id, kabkota_id, '<?=$row->id?>');
                            });
                          </script>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-transportasi" value="<?=$subtotal_transportasi?>" alt="integer" readonly></td>
                            <td colspan="2">&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">B. UANG HARIAN <span class="action-add-harian float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-harian">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Kategori</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Hari</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_harian = 0;
                        foreach ($daftar_harian as $row)
                        {
                          $subtotal_harian += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-harian" align="center" width="1%"><?=$no++?>.</td>
                            <td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, $row->spj_kategori_id, '', "id='spj-kategori-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-harian-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-harian" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-harian-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-harian" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-harian-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-harian" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-harian-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-harian" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="rincian[]" value="<?=$row->rincian?>" class="brincian" placeholder="Rincian" readonly/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-harian" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <script type="text/javascript">
                            $('#spj-kategori-<?=$row->id?>').on('change', function() {
                              var provinsi_id     = $("#provinsi_id").val();
                              var kabkota_id      = $("#kabkota_id").val();
                              var spj_kategori_id = $(this).val();
                              get_mapping_harian(spj_kategori_id, provinsi_id, kabkota_id, '<?=$row->id?>');
                            });
                          </script>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$subtotal_harian?>" alt="integer" readonly></td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>

                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">C. BIAYA PAKET MEETING <span class="action-add-pmeeting float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-pmeeting">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Kategori</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Hari</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_pmeeting = 0;
                        foreach ($daftar_pmeeting as $row)
                        {
                          $subtotal_pmeeting += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-pmeeting" align="center" width="1%"><?=$no++?>.</td>
                            <td><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_paket_meeting[]', $list_paket_meeting, $row->jenis_paket_meeting, '', "id='jenis-pmeeting-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-pmeeting-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-pmeeting" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-pmeeting-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-pmeeting" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-pmeeting-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-pmeeting" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-pmeeting-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-pmeeting" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="rincian[]" value="<?=$row->rincian?>" class="brincian" readonly/><input name="spj_kategori_id[]" class="form-control" type="hidden" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-pmeeting" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <script type="text/javascript">
                            $('#jenis-pmeeting-<?=$row->id?>').on('change', function() {
                              var provinsi_id         = $("#provinsi_id").val();
                              var kabkota_id          = $("#kabkota_id").val();
                              var jenis_paket_meeting = $(this).val();
                              get_mapping_pmeeting(jenis_paket_meeting, provinsi_id, kabkota_id, '<?=$row->id?>');
                            });
                          </script>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-pmeeting" value="<?=$subtotal_pmeeting?>" alt="integer" readonly></td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>

                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">D. PENGINAPAN <span class="action-add-penginapan float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-penginapan">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Rincian</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Malam</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_penginapan = 0;
                        foreach ($daftar_penginapan as $row)
                        {
                          $subtotal_penginapan += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-penginapan" align="center" width="1%"><?=$no++?>.</td>
                            <td><input type="text" name="rincian[]" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" readonly required/></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-penginapan-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-penginapan" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-penginapan-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-penginapan" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-penginapan-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-penginapan" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-penginapan-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-penginapan" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-penginapan" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-penginapan" value="<?=$subtotal_penginapan?>" alt="integer" readonly></td>
                            <td colspan="3">&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">E. UANG REPRESENTASI <span class="action-add-representasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-representasi">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Rincian</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Hari</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_representasi = 0;
                        foreach ($daftar_representasi as $row)
                        {
                          $subtotal_representasi += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-representasi" align="center" width="1%"><?=$no++?>.</td>
                            <td><input type="text" name="rincian[]" value="<?=$row->rincian?>" class="form-control form-control-sm brincian" placeholder="Rincian" readonly required/></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-representasi-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-representasi" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-representasi-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-representasi" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-representasi-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-representasi" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-representasi-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-representasi" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="spj_kategori_id[]" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-representasi" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-representasi" value="<?=$subtotal_representasi?>" alt="integer" readonly></td>
                            <td colspan="2">&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">F. BIAYA NARASUMBER <span class="action-add-narsum float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-narsum">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Kategori</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Satuan Jam</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_narsum = 0;
                        foreach ($daftar_narsum as $row)
                        {
                          $subtotal_narsum += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-narsum" align="center" width="1%"><?=$no++?>.</td>
                            <td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_honorarium_narasumber_id[]', $list_sbm_honorarium_narasumber, $row->sbm_honorarium_narasumber_id, '', "id='sbm-honorarium-narasumber-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-narsum-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-narsum" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-narsum-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-narsum" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-narsum-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-narsum" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-narsum-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-narsum" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="rincian[]" value="<?=$row->rincian?>" class="brincian" readonly/><input name="spj_kategori_id[]" type="hidden" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_lain_id[]" value="<?=$row->sbm_lain_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-narsum" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <script type="text/javascript">
                            $('#sbm-honorarium-narasumber-<?=$row->id?>').on('change', function() {
                              var sbm_honorarium_narasumber_id = $(this).val();
                              get_mapping_narsum(sbm_honorarium_narasumber_id, '<?=$row->id?>');
                            });
                          </script>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-narsum" value="<?=$subtotal_narsum?>" alt="integer" readonly></td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h6 class="header-bluesky fs14">G. BIAYA LAIN LAIN <span class="action-add-lain float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div id="form-lain">
                      <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                        <tr>
                          <td align="center" width="1%">No</td>
                          <td align="center" width="15%">Jenis Biaya</td>
                          <td align="center" width="5%">Pax</td>
                          <td align="center" width="5%">Paket</td>
                          <td align="center" width="10%">Biaya</td>
                          <td align="center" width="10%">Jumlah</td>
                          <td align="center" width="20%">Keterangan</td>
                          <td width="1%">Aksi</td>
                        </tr>
                        <?php
                        $no = 1;
                        $subtotal_lain = 0;
                        foreach ($daftar_lain as $row)
                        {
                          $subtotal_lain += $row->total;
                          ?>
                          <tr>
                            <td class="countrow-lain" align="center" width="1%"><?=$no++?>.</td>
                            <td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_lain_id[]', $list_sbm_lain, $row->sbm_lain_id, '', "id='sbm-lain-$row->id' class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                            <td><input type="text" alt="integer" name="pax[]" id="pax-lain-<?=$row->id?>" value="<?=$row->jumlah_pax * 1?>" class="form-control form-control-sm pax-lain" placeholder="Pax" required/></td>
                            <td><input type="text" alt="integer" name="hari[]" id="hari-lain-<?=$row->id?>" value="<?=$row->jumlah_pengkali * 1?>" class="form-control form-control-sm hari-lain" placeholder="Hari" required/></td>
                            <td><input type="text" alt="integer" name="biaya[]" id="biaya-lain-<?=$row->id?>" value="<?=$row->nominal * 1?>" class="form-control form-control-sm biaya-lain" placeholder="Biaya / Harga" required/></td>
                            <td><input type="text" alt="integer" name="jumlah[]" id="jumlah-lain-<?=$row->id?>" value="<?=$row->total * 1?>" class="form-control form-control-sm jumlah-lain" placeholder="Jumlah" readonly required/></td>
                            <td><input type="text" name="keterangan[]" value="<?=$row->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="rincian[]" value="<?=$row->rincian?>" class="brincian" readonly/><input name="spj_kategori_id[]" type="hidden" value="<?=$row->spj_kategori_id?>"/><input name="sbm_kategori_id[]" type="hidden" value="<?=$row->sbm_kategori_id?>"/><input type="hidden" name="sbm_honorarium_narasumber_id[]" value="<?=$row->sbm_honorarium_narasumber_id?>"/><input type="hidden" name="jenis_transportasi[]" value="<?=$row->jenis_transportasi?>"/><input type="hidden" name="jenis_paket_meeting[]" value="<?=$row->jenis_paket_meeting?>"/></td>
                            <td width="1%"><a class="btn btn-sm btn-danger action-delete-lain" href="#"><i class="fa fa-times"></i></a></td>
                          </tr>
                          <script type="text/javascript">
                            $('#sbm-lain-<?=$row->id?>').on('change', function() {
                              var sbm_lain_id = $(this).val();
                              get_mapping_lain(sbm_lain_id, '<?=$row->id?>');
                            });
                          </script>
                          <?php
                        }
                        ?>
                        <tfoot>
                          <tr>
                            <td colspan="5" align="center" class="tvalign">Total</td>
                            <td><input type="text" class="form-control form-control-sm total" id="total-lain" value="<?=$subtotal_lain?>" alt="integer" readonly></td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                          </tr>
                        </tfoot>
                      </table>
                    </div>
                  </div>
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
  // MAPPING BIAYA TRANSPORTASI
  function get_mapping_transportasi(jenis, provinsi_id, kabkota_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_transportasi2') ?>",
      dataType: "json",
      data: {
        jenis: jenis,
        provinsi_id: provinsi_id,
        kabkota_id: kabkota_id,
			  tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-transportasi-"+idDiv).val(toRp(dt.data['nominal'] * 1));
          $("#rincian-transportasi-"+idDiv).val(dt.data['keterangan']);
          $("#keterangan-transportasi-"+idDiv).val('Sesuai SBM');
        }
        else
        {
          $("#biaya-transportasi-"+idDiv).val(0);
          $("#rincian-transportasi-"+idDiv).val('');
          $("#keterangan-transportasi-"+idDiv).val('');
        }
        hitungTransportasi(idDiv);
      },
    });
  }

  // MAPPING UANG HARIAN
  function get_mapping_harian(spj_kategori_id, provinsi_id, kabkota_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_harian2') ?>",
      dataType: "json",
      data: {
        spj_kategori_id: spj_kategori_id,
        provinsi_id: provinsi_id,
        kabkota_id: kabkota_id,
			  tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-harian-"+idDiv).val(toRp(dt.data['nominal'] * 1));
        }
        else
        {
          $("#biaya-harian-"+idDiv).val(0);
        }
        hitungHarian(idDiv);
      },
    });
  }

  // MAPPING PAKET MEETING
  function get_mapping_pmeeting(jenis_paket_meeting, provinsi_id, kabkota_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_pmeeting') ?>",
      dataType: "json",
      data: {
        jenis_paket_meeting: jenis_paket_meeting,
        provinsi_id: provinsi_id,
        kabkota_id: kabkota_id,
			  tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-pmeeting-"+idDiv).val(toRp(dt.data));
        }
        else
        {
          $("#biaya-pmeeting-"+idDiv).val(0);
        }
        hitungPmeeting(idDiv);
      },
    });
  }

  // MAPPING PENGINAPAN
  function get_mapping_penginapan(provinsi_id, kabkota_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_penginapan') ?>",
      dataType: "json",
      data: {
        provinsi_id: provinsi_id,
        kabkota_id: kabkota_id,
			  tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-penginapan-"+idDiv).val(toRp(dt.data));
        }
        else
        {
          $("#biaya-penginapan-"+idDiv).val(0);
        }
        hitungPenginapan(idDiv);
      },
    });
  }

  // MAPPING BIAYA NARSUM
  function get_mapping_narsum(sbm_honorarium_narasumber_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_narsum') ?>",
      dataType: "json",
      data: {
        sbm_honorarium_narasumber_id: sbm_honorarium_narasumber_id,
        tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-narsum-"+idDiv).val(toRp(dt.data['tarif'] * 1));
        }
        else
        {
          $("#biaya-narsum-"+idDiv).val(0);
        }
        hitungNarsum(idDiv);
      },
    });
  }

  // MAPPING BIAYA LAIN
  function get_mapping_lain(sbm_lain_id, idDiv)
  {
    $.ajax({
      type: "POST",
      url: "<?php echo site_url('/espj/admin/get_mapping_lain') ?>",
      dataType: "json",
      data: {
        sbm_lain_id: sbm_lain_id,
        tahun: '<?=$detail->tahun?>'
      },
      success: function(dt) {
        if (dt.status == 'success')
        {
          $("#biaya-lain-"+idDiv).val(toRp(dt.data['nominal'] * 1));
        }
        else
        {
          $("#biaya-lain-"+idDiv).val(0);
        }
        hitungLain(idDiv);
      },
    });
  }

  $(document).ready(function() {
    $(".select2").select2();
    $('input[type="text"]').setMask();
    hitungTotalTransportasi();
    hitungTotalHarian();
    hitungTotalPmeeting();
    hitungTotalPenginapan();
    hitungTotalRepresentasi();
    hitungTotalNarsum();
    hitungTotalLain();

    // TRANSPORTASI
    $('.action-add-transportasi').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-transportasi table').append("<tr><td class='countrow-transportasi' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_transportasi[]', $list_transportasi, '', '', "class='binput-jenis-transportasi form-control form-control-sm' style='width:100%;'")) ?></td><td><input type='text' alt='integer' name='pax[]' id='pax-transportasi-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-transportasi' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-transportasi-"+bcount+"' value='1' class='form-control form-control-sm hari-transportasi' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-transportasi-"+bcount+"' value='' class='form-control form-control-sm biaya-transportasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-transportasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-transportasi-"+bcount+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' type='hidden' value='1'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='rincian[]' id='rincian-transportasi-"+bcount+"' value='' class='brincian'/><input type='hidden' name='id[]' value=''/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-transportasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
      nomorCost('transportasi');
      $('input[type="text"]').setMask();
      $('#form-transportasi table tbody tr:last').find('.binput-jenis-transportasi').attr('id', 'jenis-transportasi-' + bcount);
      $('#jenis-transportasi-'+bcount).on('change', function() {
        var provinsi_id        = $("#provinsi_id").val();
        var kabkota_id         = $("#kabkota_id").val();
        var jenis_transportasi = $(this).val();

        get_mapping_transportasi(jenis_transportasi, provinsi_id, kabkota_id, bcount);
      });
    });
    $("#form-transportasi").delegate("a.action-delete-transportasi", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('transportasi', trdel);
    });

    // HARIAN
    $('.action-add-harian').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-harian table').append("<tr><td class='countrow-harian' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, '', '', "class='form-control form-control-sm binput-spj-kategori' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='pax[]' id='pax-harian-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-harian' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-harian-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-harian' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-harian-"+bcount+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-harian-"+bcount+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' type='hidden' value='2'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='rincian[]' value='Uang Harian' class='brincian' readonly/><input type='hidden' name='id[]' value=''/><input type='hidden' name='jenis_transportasi[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-harian' href='#'><i class='fa fa-times'></i></a></td></tr>");
      $('#form-harian table tbody tr:last').find('.binput-spj-kategori').attr('id', 'spj-kategori-' + bcount);
      $('input[type="text"]').setMask();
      $('#spj-kategori-'+bcount).on('change', function() {
        var provinsi_id     = $("#provinsi_id").val();
        var kabkota_id      = $("#kabkota_id").val();
        var spj_kategori_id = $(this).val();
        get_mapping_harian(spj_kategori_id, provinsi_id, kabkota_id, bcount);
      });
      nomorCost('harian');
    });
    $("#form-harian").delegate("a.action-delete-harian", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('harian', trdel);
    });

    // PAKET MEETING
    $('.action-add-pmeeting').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-pmeeting table').append("<tr><td class='countrow-pmeeting' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_paket_meeting[]', $list_paket_meeting, '', '', "class='form-control form-control-sm binput-jenis-pmeeting' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='pax[]' id='pax-pmeeting-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-pmeeting' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-pmeeting-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-pmeeting' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-pmeeting-"+bcount+"' value='' class='form-control form-control-sm biaya-pmeeting' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-pmeeting-"+bcount+"' value='' class='form-control form-control-sm jumlah-pmeeting' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' type='hidden' value='8'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='rincian[]' value='Biaya Paket Meeting' class='brincian' readonly/><input type='hidden' name='id[]' value=''/><input type='hidden' name='jenis_transportasi[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-pmeeting' href='#'><i class='fa fa-times'></i></a></td></tr>");
      $('#form-pmeeting table tbody tr:last').find('.binput-jenis-pmeeting').attr('id', 'jenis-pmeeting-' + bcount);
      $('input[type="text"]').setMask();
      $('#jenis-pmeeting-'+bcount).on('change', function() {
        var provinsi_id     = $("#provinsi_id").val();
        var kabkota_id      = $("#kabkota_id").val();
        var jenis_paket_meeting = $(this).val();
        get_mapping_pmeeting(jenis_paket_meeting, provinsi_id, kabkota_id, bcount);
      });
      nomorCost('pmeeting');
    });
    $("#form-pmeeting").delegate("a.action-delete-pmeeting", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('pmeeting', trdel);
    });

    // PENGINAPAN
    $('.action-add-penginapan').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-penginapan table').append("<tr><td class='countrow-penginapan' align='center' width='1%'>#</td><td><input type='text' name='rincian[]' value='Biaya Penginapan Provinsi <?=$detail_lokasi->provinsi_nama?>' class='form-control form-control-sm brincian' placeholder='Rincian' readonly required/></td><td><input type='text' alt='integer' name='pax[]' id='pax-penginapan-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-penginapan' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-penginapan-"+bcount+"' value='<?=$jumlah_hari - 1?>' class='form-control form-control-sm hari-penginapan' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-penginapan-"+bcount+"' value='' class='form-control form-control-sm biaya-penginapan' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-penginapan-"+bcount+"' value='' class='form-control form-control-sm jumlah-penginapan' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' type='hidden' value='3'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='id[]' value=''/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='jenis_transportasi[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-penginapan' href='#'><i class='fa fa-times'></i></a></td></tr>");
      var provinsi_id = $("#provinsi_id").val();
      var kabkota_id  = $("#kabkota_id").val();
      get_mapping_penginapan(provinsi_id, kabkota_id, bcount);
      nomorCost('penginapan');
      $('input[type="text"]').setMask();
    });
    $("#form-penginapan").delegate("a.action-delete-penginapan", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('penginapan', trdel);
    });

    // REPRESENTASI
    $('.action-add-representasi').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-representasi table').append("<tr><td class='countrow-representasi' align='center' width='1%'>#</td><td><input type='text' name='rincian[]' value='Uang Representasi' class='form-control form-control-sm brincian' placeholder='Rincian' readonly required/></td><td><input type='text' alt='integer' name='pax[]' id='pax-representasi-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-representasi' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-representasi-"+bcount+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-representasi' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-representasi-"+bcount+"' value='' class='form-control form-control-sm biaya-representasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-representasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-representasi' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='sbm_kategori_id[]' type='hidden' value='4'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='id[]' value=''/><input type='hidden' name='spj_kategori_id[]' value='0'/><input type='hidden' name='jenis_transportasi[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-representasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
      nomorCost('representasi');
      $('input[type="text"]').setMask();
    });
    $("#form-representasi").delegate("a.action-delete-representasi", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('representasi', trdel);
    });

    // NARSUM
    $('.action-add-narsum').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-narsum table').append("<tr><td class='countrow-narsum' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_honorarium_narasumber_id[]', $list_sbm_honorarium_narasumber, '', '', "class='form-control form-control-sm binput-sbm-honorarium-narasumber' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='pax[]' id='pax-narsum-"+bcount+"' value='<?=COUNT($detail_eksternal)?>' class='form-control form-control-sm pax-narsum' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-narsum-"+bcount+"' value='2' class='form-control form-control-sm hari-narsum' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-narsum-"+bcount+"' value='' class='form-control form-control-sm biaya-narsum' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-narsum-"+bcount+"' value='' class='form-control form-control-sm jumlah-narsum' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='sbm_kategori_id[]' type='hidden' value='6'/><input type='hidden' name='rincian[]' value='Biaya Narasumber' class='brincian' readonly/><input type='hidden' name='id[]' value=''/><input type='hidden' name='jenis_transportasi[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/><input name='sbm_lain_id[]' type='hidden' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-narsum' href='#'><i class='fa fa-times'></i></a></td></tr>");
      $('#form-narsum table tbody tr:last').find('.binput-sbm-honorarium-narasumber').attr('id', 'sbm-honorarium-narasumber-' + bcount);
      $('input[type="text"]').setMask();
      $('#sbm-honorarium-narasumber-'+bcount).on('change', function() {
        var sbm_honorarium_narasumber_id = $(this).val();
        get_mapping_narsum(sbm_honorarium_narasumber_id, bcount);
      });
      nomorCost('narsum');
    });
    $("#form-narsum").delegate("a.action-delete-narsum", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('narsum', trdel);
    });

    // LAIN
    $('.action-add-lain').bind('click', function(e) {
      e.preventDefault();
      var bcount = Math.floor(Math.random() * 500) + 1;
      $('#form-lain table').append("<tr><td class='countrow-lain' align='center' width='1%'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('sbm_lain_id[]', $list_sbm_lain, '', '', "class='form-control form-control-sm binput-sbm-lain' style='width:100%;' required")) ?></td><td><input type='text' alt='integer' name='pax[]' id='pax-lain-"+bcount+"' value='<?=COUNT($detail_auditor)?>' class='form-control form-control-sm pax-lain' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='hari[]' id='hari-lain-"+bcount+"' value='1' class='form-control form-control-sm hari-lain' placeholder='Hari' required/></td><td><input type='text' alt='integer' name='biaya[]' id='biaya-lain-"+bcount+"' value='' class='form-control form-control-sm biaya-lain' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='jumlah[]' id='jumlah-lain-"+bcount+"' value='' class='form-control form-control-sm jumlah-lain' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' value='' class='form-control form-control-sm' placeholder='Keterangan'/><input type='hidden' name='rincian[]' value='Biaya Lain Lain' class='brincian'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='sbm_kategori_id[]' type='hidden' value='7'/><input type='hidden' name='sbm_honorarium_narasumber_id[]' value='0'/><input type='hidden' name='id[]' value=''/><input type='hidden' name='jenis_transportasi[]' value='0'/><input type='hidden' name='jenis_paket_meeting[]' value='0'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-lain' href='#'><i class='fa fa-times'></i></a></td></tr>");
      $('#form-lain table tbody tr:last').find('.binput-sbm-lain').attr('id', 'sbm-lain-' + bcount);
      $('input[type="text"]').setMask();
      $('#sbm-lain-'+bcount).on('change', function() {
        var sbm_lain_id = $(this).val();
        get_mapping_lain(sbm_lain_id, bcount);
      });
      nomorCost('lain');
    });
    $("#form-lain").delegate("a.action-delete-lain", "click", function(e) {
      e.preventDefault();
      var trdel = $(this).closest("tr");
      deleteCost('lain', trdel);
    });

    // PERHITUNGAN COST TRANSPORTASI
    $('body').on('keyup', '.pax-transportasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungTransportasi(id);
    });

    $('body').on('keyup', '.hari-transportasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungTransportasi(id);
    });

    $('body').on('keyup', '.biaya-transportasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungTransportasi(id);
    });

    // PERHITUNGAN COST UANG HARIAN
    $('body').on('keyup', '.pax-harian', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungHarian(id);
    });

    $('body').on('keyup', '.hari-harian', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungHarian(id);
    });

    $('body').on('keyup', '.biaya-harian', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungHarian(id);
    });

    // PERHITUNGAN COST PAKET MEETING
    $('body').on('keyup', '.pax-pmeeting', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPmeeting(id);
    });

    $('body').on('keyup', '.hari-pmeeting', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPmeeting(id);
    });

    $('body').on('keyup', '.biaya-pmeeting', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPmeeting(id);
    });

    // PERHITUNGAN COST PENGINAPAN
    $('body').on('keyup', '.pax-penginapan', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPenginapan(id);
    });

    $('body').on('keyup', '.hari-penginapan', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPenginapan(id);
    });

    $('body').on('keyup', '.biaya-penginapan', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungPenginapan(id);
    });

    // PERHITUNGAN COST REPRESENTASI
    $('body').on('keyup', '.pax-representasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungRepresentasi(id);
    });

    $('body').on('keyup', '.hari-representasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungRepresentasi(id);
    });

    $('body').on('keyup', '.biaya-representasi', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungRepresentasi(id);
    });

    // PERHITUNGAN COST NARSUM
    $('body').on('keyup', '.pax-narsum', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungNarsum(id);
    });

    $('body').on('keyup', '.hari-narsum', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungNarsum(id);
    });

    $('body').on('keyup', '.biaya-narsum', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungNarsum(id);
    });

    // PERHITUNGAN COST LAIN
    $('body').on('keyup', '.pax-lain', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungLain(id);
    });

    $('body').on('keyup', '.hari-lain', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungLain(id);
    });

    $('body').on('keyup', '.biaya-lain', function() {
      var id = $(this).attr('id').split("-")[2];
      hitungLain(id);
    });

  });

// TRANSPORTASI
function hitungTransportasi(id) {
  var pax_transportasi    = $("#pax-transportasi-"+id).val().replace(/\./g, "") * 1;
  var hari_transportasi   = $("#hari-transportasi-"+id).val().replace(/\./g, "") * 1;
  var biaya_transportasi  = $("#biaya-transportasi-"+id).val().replace(/\./g, "") * 1;
  var jumlah_transportasi = $("#jumlah-transportasi-"+id).val(toRp(pax_transportasi * (hari_transportasi * biaya_transportasi)));
  hitungTotalTransportasi();
}

function hitungTotalTransportasi() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-transportasi');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-transportasi').value=toRp(total);
  $("#text-transportasi").html(toRp(total));
  hitungTotalALL();
}

//HARIAN
function hitungHarian(id) {
  var pax_harian    = $("#pax-harian-"+id).val().replace(/\./g, "") * 1;
  var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
  var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
  var jumlah_harian = $("#jumlah-harian-"+id).val(toRp(pax_harian * (hari_harian * biaya_harian)));
  hitungTotalHarian();
}

function hitungTotalHarian() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-harian');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-harian').value=toRp(total);
  $("#text-harian").html(toRp(total));
  hitungTotalALL();
}

//PAKET MEETING
function hitungPmeeting(id) {
  var pax_pmeeting    = $("#pax-pmeeting-"+id).val().replace(/\./g, "") * 1;
  var hari_pmeeting   = $("#hari-pmeeting-"+id).val().replace(/\./g, "") * 1;
  var biaya_pmeeting  = $("#biaya-pmeeting-"+id).val().replace(/\./g, "") * 1;
  var jumlah_pmeeting = $("#jumlah-pmeeting-"+id).val(toRp(pax_pmeeting * (hari_pmeeting * biaya_pmeeting)));
  hitungTotalPmeeting();
}

function hitungTotalPmeeting() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-pmeeting');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-pmeeting').value=toRp(total);
  $("#text-pmeeting").html(toRp(total));
  hitungTotalALL();
}

//PENGINAPAN
function hitungPenginapan(id) {
  var pax_penginapan    = $("#pax-penginapan-"+id).val().replace(/\./g, "") * 1;
  var hari_penginapan   = $("#hari-penginapan-"+id).val().replace(/\./g, "") * 1;
  var biaya_penginapan  = $("#biaya-penginapan-"+id).val().replace(/\./g, "") * 1;
  var jumlah_penginapan = $("#jumlah-penginapan-"+id).val(toRp(pax_penginapan * (hari_penginapan * biaya_penginapan)));
  hitungTotalPenginapan();
}

function hitungTotalPenginapan() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-penginapan');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-penginapan').value=toRp(total);
  $("#text-penginapan").html(toRp(total));
  hitungTotalALL();
}

//REPRESENTASI
function hitungRepresentasi(id) {
  var pax_representasi    = $("#pax-representasi-"+id).val().replace(/\./g, "") * 1;
  var hari_representasi   = $("#hari-representasi-"+id).val().replace(/\./g, "") * 1;
  var biaya_representasi  = $("#biaya-representasi-"+id).val().replace(/\./g, "") * 1;
  var jumlah_representasi = $("#jumlah-representasi-"+id).val(toRp(pax_representasi * (hari_representasi * biaya_representasi)));
  hitungTotalRepresentasi();
}

function hitungTotalRepresentasi() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-representasi');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-representasi').value=toRp(total);
  $("#text-representasi").html(toRp(total));
  hitungTotalALL();
}

//NARSUM
function hitungNarsum(id) {
  var pax_narsum    = $("#pax-narsum-"+id).val().replace(/\./g, "") * 1;
  var hari_narsum   = $("#hari-narsum-"+id).val().replace(/\./g, "") * 1;
  var biaya_narsum  = $("#biaya-narsum-"+id).val().replace(/\./g, "") * 1;
  var jumlah_narsum = $("#jumlah-narsum-"+id).val(toRp(pax_narsum * (hari_narsum * biaya_narsum)));
  hitungTotalNarsum();
}

function hitungTotalNarsum() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-narsum');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-narsum').value=toRp(total);
  $("#text-narsum").html(toRp(total));
  hitungTotalALL();
}

//LAIN
function hitungLain(id) {
  var pax_lain    = $("#pax-lain-"+id).val().replace(/\./g, "") * 1;
  var hari_lain   = $("#hari-lain-"+id).val().replace(/\./g, "") * 1;
  var biaya_lain  = $("#biaya-lain-"+id).val().replace(/\./g, "") * 1;
  var jumlah_lain = $("#jumlah-lain-"+id).val(toRp(pax_lain * (hari_lain * biaya_lain)));
  hitungTotalLain();
}

function hitungTotalLain() {
  var total = 0;
  var cusid_ele = document.getElementsByClassName('jumlah-lain');
  for (var i = 0; i < cusid_ele.length; ++i) {
    if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
      total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
  }
  document.getElementById('total-lain').value=toRp(total);
  $("#text-lain").html(toRp(total));
  hitungTotalALL();
}

  // PERHITUNGAN KESELURUHAN PENGAJUAN
function hitungTotalALL() {
  var grandtotal = 0;
  var totid_ele = document.getElementsByClassName('total');
  for (var i = 0; i < totid_ele.length; ++i) {
    if (!isNaN(parseInt(totid_ele[i].value.replace(/\./g, "") * 1)) )
      grandtotal += parseInt(totid_ele[i].value.replace(/\./g, "") * 1);
  }
  $("#text-total").html(toRp(grandtotal));
}

function deleteCost(kategori, trdel)
{
  if ($('#form-'+kategori+' table tr').length > 1) {
    if (trdel.find('.brincian').val()) {
      var setuju = confirm('Anda Yakin Menghapus Data?');
      if (setuju == true) {
        trdel.closest("tr").remove();
        nomorCost(kategori);
        hitungTotalTransportasi();
        hitungTotalHarian();
        hitungTotalPmeeting();
        hitungTotalPenginapan();
        hitungTotalRepresentasi();
        hitungTotalNarsum();
        hitungTotalLain();
      }
    } else {
      trdel.closest("tr").remove();
      nomorCost(kategori);
      hitungTotalTransportasi();
      hitungTotalHarian();
      hitungTotalPmeeting();
      hitungTotalPenginapan();
      hitungTotalRepresentasi();
      hitungTotalNarsum();
      hitungTotalLain();
    }
  }
}

function nomorCost(kategori)
{
  $('#form-'+kategori+' table tr td.countrow-'+kategori).each(function(index) {
    var rowIndex = $(this).parent().index('#form-'+kategori+' table tr');
    $(this).html(rowIndex+'.');
  });
}

function toRp(angka){
  var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
  var rev2    = '';
  for(var i = 0; i < rev.length; i++){
    rev2  += rev[i];
    if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
      rev2 += '.';
    }
  }
  return rev2.split('').reverse().join('');
}
</script>