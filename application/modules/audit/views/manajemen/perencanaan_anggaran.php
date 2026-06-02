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

  .board-tile {
    background-color: #97a0af;
    background-size: cover;
    background-position: 50%;
    color: #fff;
    line-height: 20px;
    padding: 8px;
    position: relative;
    text-decoration: none;
  }

  .board-tile, .board-tile-fade {
    box-shadow: 3px 3px 8px rgb(9 30 66 / 25%) !important;
    border-radius: 10px;
    display: block;
  }

  .board-tile.mod {
    background-color: rgba(9,30,66,.04);
    box-shadow: none;
    border: none;
    color: #172b4d;
    display: table-cell;
    min-height: 80px;
    font-weight: 400;
    text-align: center;
    vertical-align: middle;
    width: inherit;
    cursor: pointer;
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
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step2_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-angle-double-left"></i> Sebelumnya</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step3_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-warning" style="width: 100%;"><i class="fa fa-angle-double-right"></i> Lewati Langkah Ini</a>
              </div>
              <div class="col-sm-12 col-md-4 col-lg-4">
                <a href="<?=site_url().'audit/manajemen/pelaksanaan_step3_add/'.base64_encode($internal_id)?>" class="btn btn-sm btn-success" style="width: 100%;"><i class="fa fa-check-circle"></i> Simpan & Lanjutkan</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-12">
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
                </table>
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
                    <h6 class="header-bluesky fs14">Pilih Lokasi Tujuan</h6>
                  </div>
                  <div class="col-sm-12 mt-2" style="overflow:auto;">
                    <div class="row">
                      <?php
                      if ($detail_lokasi) 
                      {
                        foreach ($detail_lokasi as $row_lokasi) 
                        {
                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_plan_anggaran");
                          $this->db->where("deleted", 0);
                          $this->db->where("sbm_kategori_id", 1);
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("provinsi_id", $row_lokasi->provinsi_id);
                          $this->db->order_by("jenis_transportasi");
                          $daftar_transportasi = $this->db->get()->result();

                          $this->db->select("a.*, b.nama as spj_kategori_nama", false);
                          $this->db->from("z_audit_internal_plan_anggaran a");
                          $this->db->join("z_parameter_spj_kategori b","a.spj_kategori_id = b.id AND b.deleted = 0","LEFT");
                          $this->db->where("a.deleted", 0);
                          $this->db->where("a.sbm_kategori_id", 2);
                          $this->db->where("a.internal_id", $internal_id);
                          $this->db->where("a.provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_harian = $this->db->get()->result();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_plan_anggaran");
                          $this->db->where("deleted", 0);
                          $this->db->where("sbm_kategori_id", 8);
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_pmeeting = $this->db->get()->result();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_plan_anggaran");
                          $this->db->where("deleted", 0);
                          $this->db->where("sbm_kategori_id", 3);
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_penginapan = $this->db->get()->result();

                          $this->db->select("*", false);
                          $this->db->from("z_audit_internal_plan_anggaran");
                          $this->db->where("deleted", 0);
                          $this->db->where("sbm_kategori_id", 4);
                          $this->db->where("internal_id", $internal_id);
                          $this->db->where("provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_representasi = $this->db->get()->result();

                          $this->db->select("a.*, b.nama as narsum_kategori", false);
                          $this->db->from("z_audit_internal_plan_anggaran a");
                          $this->db->join("z_parameter_sbm_honorarium_narasumber b","a.sbm_honorarium_narasumber_id = b.id AND b.deleted = 0","LEFT");
                          $this->db->where("a.deleted", 0);
                          $this->db->where("a.sbm_kategori_id", 6);
                          $this->db->where("a.internal_id", $internal_id);
                          $this->db->where("a.provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_narsum = $this->db->get()->result();

                          $this->db->select("a.*, b.nama as biaya_lain_nama", false);
                          $this->db->from("z_audit_internal_plan_anggaran a");
                          $this->db->join("z_parameter_sbm_lain b","a.sbm_lain_id = b.id AND b.deleted = 0","LEFT");
                          $this->db->where("a.deleted", 0);
                          $this->db->where("a.sbm_kategori_id", 7);
                          $this->db->where("a.internal_id", $internal_id);
                          $this->db->where("a.provinsi_id", $row_lokasi->provinsi_id);
                          $daftar_lain = $this->db->get()->result();
                          ?>
                          <div class="col-lg-9">
                            <div class="row">
                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">A. BIAYA TRANSPORTASI</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Jenis Transportasi</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Hari</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_transportasi) 
                                    {
                                      $no_transportasi = 1;
                                      $subtotal_transportasi = 0;
                                      foreach ($daftar_transportasi as $row_transportasi) 
                                      {
                                        if ($row_transportasi->jenis_transportasi == 1) {
                                          $jenis_transportasi = 'JABODETABEK';
                                        } else if ($row_transportasi->jenis_transportasi == 2) {
                                          $jenis_transportasi = 'PESAWAT';
                                        } else if ($row_transportasi->jenis_transportasi == 3) {
                                          $jenis_transportasi = 'TAXI';
                                        } else {
                                          $jenis_transportasi = 'SEWA';
                                        }

                                        $subtotal_transportasi += $row_transportasi->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_transportasi++?>.</td>
                                          <td><?=$jenis_transportasi?></td>
                                          <td align="center"><?=rupiah2($row_transportasi->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_transportasi->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_transportasi->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_transportasi->total)?></td>
                                          <td><?=$row_transportasi->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_transportasi)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">B. UANG HARIAN</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Kategori</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Hari</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_harian) 
                                    {
                                      $no_harian = 1;
                                      $subtotal_harian = 0;
                                      foreach ($daftar_harian as $row_harian) 
                                      {
                                        $subtotal_harian += $row_harian->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_harian++?>.</td>
                                          <td><?=$row_harian->spj_kategori_nama?></td>
                                          <td align="center"><?=rupiah2($row_harian->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_harian->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_harian->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_harian->total)?></td>
                                          <td><?=$row_harian->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_harian)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">C. BIAYA PAKET MEETING</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Kategori</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Hari</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_pmeeting) 
                                    {
                                      $no_pmeeting = 1;
                                      $subtotal_pmeeting = 0;
                                      foreach ($daftar_pmeeting as $row_pmeeting) 
                                      {
                                        if ($row_pmeeting->jenis_pmeeting == 1) {
                                          $jenis_pmeeting = 'HALFDAY';
                                        } else if ($row_pmeeting->jenis_pmeeting == 2) {
                                          $jenis_pmeeting = 'FULLDAY';
                                        } else {
                                          $jenis_pmeeting = 'FULLBOARD';
                                        }

                                        $subtotal_pmeeting += $row_pmeeting->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_pmeeting++?>.</td>
                                          <td><?=$jenis_pmeeting?></td>
                                          <td align="center"><?=rupiah2($row_pmeeting->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_pmeeting->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_pmeeting->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_pmeeting->total)?></td>
                                          <td><?=$row_pmeeting->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_pmeeting)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">D. BIAYA PENGINAPAN</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Rincian</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Malam</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_penginapan) 
                                    {
                                      $no_penginapan = 1;
                                      $subtotal_penginapan = 0;
                                      foreach ($daftar_penginapan as $row_penginapan) 
                                      {
                                        $subtotal_penginapan += $row_penginapan->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_penginapan++?>.</td>
                                          <td><?=$row_penginapan->rincian?></td>
                                          <td align="center"><?=rupiah2($row_penginapan->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_penginapan->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_penginapan->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_penginapan->total)?></td>
                                          <td><?=$row_penginapan->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_penginapan)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">E. UANG REPRESENTASI</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Rincian</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Hari</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_representasi) 
                                    {
                                      $no_representasi = 1;
                                      $subtotal_representasi = 0;
                                      foreach ($daftar_representasi as $row_representasi) 
                                      {
                                        $subtotal_representasi += $row_representasi->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_representasi++?>.</td>
                                          <td><?=$row_representasi->rincian?></td>
                                          <td align="center"><?=rupiah2($row_representasi->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_representasi->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_representasi->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_representasi->total)?></td>
                                          <td><?=$row_representasi->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_representasi)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">F. BIAYA NARASUMBER</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-3 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Kategori</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Jam</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_narsum) 
                                    {
                                      $no_narsum = 1;
                                      $subtotal_narsum = 0;
                                      foreach ($daftar_narsum as $row_narsum) 
                                      {
                                        $subtotal_narsum += $row_narsum->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_narsum++?>.</td>
                                          <td><?=$row_narsum->narsum_kategori?></td>
                                          <td align="center"><?=rupiah2($row_narsum->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_narsum->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_narsum->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_narsum->total)?></td>
                                          <td><?=$row_narsum->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_narsum)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                              <div class="col-sm-12">
                                <h6 class="header-bluesky fs14">G. BIAYA LAIN LAIN</h6>
                              </div>
                              <div class="col-sm-12 mt-2" style="overflow:auto;">
                                <div id="form-transportasi" class="table-responsive">
                                  <table class="table table-sm table-bordered m-0 mb-0 fs14" width="100%">
                                    <tr>
                                      <td align="center" width="1%">No</td>
                                      <td align="center" width="20%">Jenis Biaya</td>
                                      <td align="center" width="5%">Pax</td>
                                      <td align="center" width="5%">Paket</td>
                                      <td align="center" width="10%">Biaya</td>
                                      <td align="center" width="10%">Jumlah</td>
                                      <td align="center" width="10%">Keterangan</td>
                                    </tr>
                                    <?php
                                    if ($daftar_lain) 
                                    {
                                      $no_lain = 1;
                                      $subtotal_lain = 0;
                                      foreach ($daftar_lain as $row_lain) 
                                      {
                                        $subtotal_lain += $row_lain->total;
                                        ?>
                                        <tr>
                                          <td align="center" width="1%"><?=$no_lain++?>.</td>
                                          <td><?=$row_lain->biaya_lain_nama?></td>
                                          <td align="center"><?=rupiah2($row_lain->jumlah_pax)?></td>
                                          <td align="center"><?=rupiah2($row_lain->jumlah_pengkali)?></td>
                                          <td align="right"><?=rupiah2($row_lain->nominal)?></td>
                                          <td align="right"><?=rupiah2($row_lain->total)?></td>
                                          <td><?=$row_lain->keterangan?></td>
                                        </tr>
                                        <?php
                                      }
                                      ?>
                                      <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td align="right"><?=rupiah2($subtotal_lain)?></td>
                                        <td>&nbsp;</td>
                                      </tr>
                                      <?php
                                    }
                                    else
                                    {
                                      ?>
                                      <tr>
                                        <td colspan="7" align="center" class="tvalign">No data available in table</td>
                                      </tr>
                                      <?php
                                    }
                                    ?>
                                  </table>
                                </div>
                              </div>

                            </div>
                          </div>

                          <div class="col-lg-3">
                            <div class="card border-top">
                              <div class="d-flex justify-content-between p-2 bg-gray rounded-top">
                                <span class="ml-2 align-self-center">
                                  <?php
                                  if ($row_lokasi->lokasi_detail != '') {
                                    $lokasi_detail = ' ('.$row_lokasi->lokasi_detail.')';
                                  }
                                  ?>
                                  Provinsi <?=$row_lokasi->provinsi_nama?>
                                </span>
                                <button type="button" class="btn btn-sm btn-default action-detail" id="<?=$row_lokasi->id?>">Kelola Biaya <i class="fa fa-edit"></i></button>
                              </div>
                              <?php
                              if ($row_lokasi->latitude == 0 || $row_lokasi->latitude == null) {
                                  // code...
                              } else {
                                ?>
                                <div id="map-<?=$row_lokasi->id?>" style="height: 300px;"></div>
                                <?php
                              }
                              ?>
                            </div>

                            <div class="col-sm-12 mt-2 px-0">
                              <h6 class="header-bluesky fs14">TOTAL RENCANA BIAYA</h6>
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
                                <span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right" id="text-total"><?=rupiah2($subtotal_transportasi + $subtotal_harian + $subtotal_pmeeting + $subtotal_penginapan + $subtotal_representasi + $subtotal_narsum + $subtotal_lain)?></b></span>
                              </div>
                            </div>
                          </div>
                          <?php
                        }
                      } else {
                        ?>
                        <div class="col-lg-12">
                          <div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;">
                            <span class="fw800" style="color: orange;font-family: 'Source Sans Pro';text-align: -webkit-center;font-size: 20px;"><i class="far fa-map"></i> Belum Ada Pemilihan Lokasi</span>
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

  function GMPStart(latitude, longitude, location_name, idDiv){
    infoWindow = new google.maps.InfoWindow;
    mapOptions = {
      mapTypeId: google.maps.MapTypeId.ROADMAP,
    } 
    map = new google.maps.Map(document.getElementById('map-'+idDiv), mapOptions);      
    bounds = new google.maps.LatLngBounds();

    addMarker(latitude, longitude, location_name);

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

      zoomChangeBoundsListener = google.maps.event.addListenerOnce(map, 'bounds_changed', function(event) {
        if (this.getZoom()){
          this.setZoom(16);
        }
      });
      setTimeout(function(){google.maps.event.removeListener(zoomChangeBoundsListener)}, 2000);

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
    if ($detail_lokasi) {
      foreach ($detail_lokasi as $row_lokasi) {
        ?>
        GMPStart('<?=$row_lokasi->latitude?>', '<?=$row_lokasi->longitude?>', '<?=$row_lokasi->lokasi_detail?>', '<?=$row_lokasi->id?>');
        <?php
      }
    }
    ?>

    $('body').on('click', '.action-detail', function() {
      var lokasi_id = $(this).attr('id');
      window.location.href = "<?=site_url()?>audit/manajemen/perencanaan_anggaran_manage/<?=base64_encode($internal_id)?>/"+btoa(lokasi_id);
    });
  });
</script>