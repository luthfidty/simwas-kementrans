<?php
function getStatus($status)
{
  if ($status == 1)
  {
    $data['status']     = 'Sesuai';
    $data['background'] = 'green';
    $data['color']      = 'white';
  }
  else if ($status == 2)
  {
    $data['status']     = 'Belum Sesuai';
    $data['background'] = 'orange';
    $data['color']      = 'black';
  }
  else if ($status == 3)
  {
    $data['status']     = 'Belum Di Tindakanjuti';
    $data['background'] = 'gray';
    $data['color']      = 'white';
  }
  else if ($status == 4)
  {
    $data['status']     = 'Tidak Dapat Di Tindaklanjuti';
    $data['background'] = 'red';
    $data['color']      = 'white';
  }
  else
  {
    $data['status']     = 'Belum Di Tindakanjuti';
    $data['background'] = 'gray';
    $data['color']      = 'white';
  }

  return $data;
}
?>
<div class="card">
  <div class="card-header py-2 pl-3 pr-4" style="background: #e7e7e7;">
    <h3 class="card-title fw800 fs14" style="display: contents;">
      <?php
      if ($akses_manage_tl == true)
      {
        ?>
        <button type="button" class="btn btn-xs btn-primary px-2 add-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>" title="Tambah Data Tindak Lanjut"><i class="fa fa-plus"></i></button>
        <?php
      }
      ?>
       Daftar Tindak Lanjut Hasil Pemeriksaan <img id="loading-tindaklanjut" class="dnone" src="<?php echo base_url(); ?>loading.gif"> <span class="float-right"></span>
     </h3>
    <div class="card-tools">
      <button type="button" class="btn btn-xs btn-primary fs14 fw800 mr-2 lhp-detail px-2" id="<?=$tindaklanjut->internal_tlhp_temuan_id?>" title="Kembali"><i class="fa fa-angle-left"></i></button><button type="button" class="btn btn-xs btn-primary fs14 fw800 list-rekomendasi"><i class="fas fa-list"></i> Daftar Rekomendasi</button><button type="button" class="btn btn-xs btn-primary fs14 fw800 ml-2 refresh-tindaklanjut px-2" id="<?=$internal_tlhp_rekomendasi_id?>" title="Muat Ulang Tindak Lanjut"><i class="fa fa-refresh"></i></button>
    </div>
  </div>
  <div class="card-body pb-0" style="overflow:auto;">
    <div class="row">
      <div class="col-sm-12">
        <table class="table table-bordered table-sm">
          <thead class="fcwhite" style="background: #00679e;">
            <tr class="fw800">
              <td align="center" class="tvalign" colspan="8"><?=$tindaklanjut->eselon_kode?> - <?=$tindaklanjut->satker_nama?></td>
            </tr>
            <tr class="fw800">
              <td align="center" class="tvalign" width="50%" colspan="4">Temuan Pemeriksaan</td>
              <td align="center" class="tvalign" width="50%" colspan="4">Rekomendasi</td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td width="40%" colspan="3">
                <?=$tindaklanjut->judul_temuan?>
              </td>
              <td width="10%" align="center" class="fcwhite fw800" style="background: <?=$background_temuan?>;">
                <?=$status_temuan?>
              </td>
              <td width="40%" colspan="3">
                <?=$tindaklanjut->rekomendasi_deskripsi?>
              </td>
              <td width="10%" align="center" class="fcwhite fw800" style="background: <?=$background_rekomendasi?>;">
                <?=$status_rekomendasi?>
              </td>
            </tr>
            <tr>
              <td width="15%">Nilai Temuan</td>
              <td width="1%">:</td>
              <td align="right" colspan="2">
                <b><?=rupiah($tindaklanjut->nilai_temuan)?></b>
              </td>
              <td width="15%">Nilai Rekomendasi</td>
              <td width="1%">:</td>
              <td align="right" colspan="2">
                <b><?=rupiah($tindaklanjut->nilai_rekomendasi)?></b>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="col-sm-6">
        <table align="center" class="table table-bordered table-sm fs14">
          <tr class="fw800" style="background: #dee2e6;">
            <td colspan="4" align="center">Saldo Tindak Lanjut</td>
          </tr>
          <tr class="fw800">
            <td colspan="4" align="center"><b class="fcred" style="font-size: xx-large;">Rp. <?=rupiah($tindaklanjut->nilai_rekomendasi - ($tindaklanjut->sesuai + $tindaklanjut->tidak_dapat_tl))?></b></td>
          </tr>
          <?php
          $total_nilai_tl = 0;
          $no_tl_summary = 1;
          foreach ($summary as $row_summary)
          {
            if ($row_summary->status == 5 || $row_summary->internal_tlhp_ba_status == 1)
            {
              $color_tl = 'green';
              $total_nilai_tl += $row_summary->sesuai + $row_summary->tidak_dapat_tl;
            }
            else
            {
              $color_tl = 'orange';
              $total_nilai_tl += 0;
            }
            ?>
            <tr>
              <td valign="top" width="1%" align="center"><?=$no_tl_summary++?>.</td>
              <td valign="top"><?=tanggal($row_summary->tanggal)?></td>
              <td valign="top" align="center" width="auto"><span class="badge" style="background: <?=getStatus($row_summary->status_tl)['background']?>;color: <?=getStatus($row_summary->status_tl)['color']?>;"><?=getStatus($row_summary->status_tl)['status']?></span></td>
              <td align="right" valign="top" class="fcgreen" style="font-style: italic;color:<?=$color_tl?>;">Rp. <?=rupiah($row_summary->sesuai + $row_summary->tidak_dapat_tl)?></td>
            </tr>
            <?php
          }
          ?>
          <tr class="fw800">
            <td valign="top" colspan="3" align="center">Total Nilai TL</td>
            <td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
          </tr>
        </table>
      </div>
      <div class="col-sm-6">
        <table align="center" class="table table-bordered table-sm fs14">
          <tr class="fw800" style="background: #dee2e6;">
            <td colspan="5" align="center">Penetapan Status Tindak Lanjut Saat Ini</td>
          </tr>
          <tr>
            <td>Penetapan Status</td>
            <td width="1%">:</td>
            <td><span class="badge" style="background: <?=getStatus($tindaklanjut->status)['background']?>;color: <?=getStatus($tindaklanjut->status)['color']?>;"><?=getStatus($tindaklanjut->status)['status']?></span></td>
          </tr>
          <tr>
            <td>Nilai Sesuai</td>
            <td width="1%">:</td>
            <td><?=rupiah($tindaklanjut->sesuai)?></td>
          </tr>
          <tr>
            <td>Nilai Belum Sesuai</td>
            <td width="1%">:</td>
            <td><?=rupiah($tindaklanjut->belum_sesuai)?></td>
          </tr>
          <tr>
            <td>Nilai Belum TL</td>
            <td width="1%">:</td>
            <td><?=rupiah($tindaklanjut->belum_tl)?></td>
          </tr>
          <tr>
            <td>Nilai Tidak Dapat TL</td>
            <td width="1%">:</td>
            <td><?=rupiah($tindaklanjut->tidak_dapat_tl)?></td>
          </tr>
        </table>
      </div>
    </div>
    <div class="row" id="space-tindaklanjut">
      <!-- Ajax Content Tindak Lanjut -->
    </div>
  </div>
</div>
