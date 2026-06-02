<div class="row">
  <div class="col-sm-12">
    <table class="table table-bordered table-sm mb-0">
      <tr>
        <td width="40%"><b>Nomor LHP</b></td>
        <td width="1%">:</td>
        <td><?=$header->nomor?></td>
      </tr>
      <tr>
        <td><b>Judul LHP</b></td>
        <td>:</td>
        <td><?php if ($header->judul != '') { echo $header->judul; } else { echo "-"; }?></td>
      </tr>
      <tr>
        <td><b>Tanggal LHP</b></td>
        <td>:</td>
        <td><?php if ($header->tanggal_lhp != '') { echo tanggal($header->tanggal_lhp); } else { echo "-"; }?></td>
      </tr>
      <tr>
        <td><b>Tanggal LHP Satker</b></td>
        <td>:</td>
        <td><?php if ($header->tanggal_lhp_satker != '') { echo tanggal($header->tanggal_lhp_satker); } else { echo "-"; }?></td>
      </tr>
      <?php
      if (trim($header->nomor_st) != '')
      {
        ?>
        <tr>
          <td><b>Nomor Surat Tugas</b></td>
          <td>:</td>
          <td>
            <?php
            if ($header->internal_id != 0)
            {
              if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
              {
                ?>
                <?=$header->nomor_st?>
                <?php
              }
              else
              {
                ?>
                <a class="open-st fw800 fs14 cpointer" id="<?=$header->internal_id?>" style="color:green;"><?=$header->nomor_st?></a>
                <?php
              }
            }
            else
            {
              ?>
              <?=$header->nomor_st?>
              <?php
            }
            ?>
          </td>
        </tr>
        <?php
      }
      ?>
      <?php
      if ($header->internal_id != 0 && trim($header->judul_penugasan) != '')
      {
        ?>
        <tr>
          <td><b>Judul Penugasan</b></td>
          <td>:</td>
          <td><?=$header->judul_penugasan?></td>
        </tr>
        <?php
      }
      ?>
      <tr>
        <td><b>Jenis Penugasan</b></td>
        <td>:</td>
        <td><?php if ($header->tipe_penugasan != '') { echo $header->tipe_penugasan; } else { echo "-"; }?></td>
      </tr>
      <tr>
        <td><b>Sub Jenis Penugasan</b></td>
        <td>:</td>
        <td><?php if ($header->sub_tipe_penugasan != '') { echo $header->sub_tipe_penugasan; } else { echo "-"; }?></td>
      </tr>
      <tr>
        <td><b>Tahun Anggaran</b></td>
        <td>:</td>
        <td><?php if ($header->tahun_anggaran_awal != $header->tahun_anggaran_akhir) { echo $header->tahun_anggaran_awal.' s.d. '.$header->tahun_anggaran_akhir; } else { echo $header->tahun_anggaran_awal; }?></td>
      </tr>
      <tr>
        <td><b>Waktu Audit</b></td>
        <td>:</td>
        <td><?=$header->tahun_audit?> - <?php if ($header->tanggal_mulai != '') { echo tanggal($header->tanggal_mulai).' s.d. '.tanggal($header->tanggal_selesai); } else { echo "-"; }?></td>
      </tr>
    </table>
  </div>
</div>
