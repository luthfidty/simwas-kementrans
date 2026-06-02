<table class="table table-sm table-bordered fs14" align="center" style="width: 80%;">
  <tr style="background: beige;">
    <td align="center" class="fw800" colspan="4"><i class="fa fa-file-pdf-o mr-2"></i>Berkas Atas Pengajuan KGB <?=$detail->nomor?></td>
  </tr>
  <tr>
    <td align="center" class="fw800">No</td>
    <td align="center" class="fw800">Berkas</td>
    <td align="center" class="fw800">Status</td>
    <td align="center" class="fw800">Aksi</td>
  </tr>
  <tr>
    <td align="center">1.</td>
    <td align="center"><?php if ($sk_cpns) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$sk_cpns->file_pendukung.'" target="_blank">*SK CPNS</a>'; } else echo '*SK CPNS'; ?></td>
    <td align="center"><?php if($sk_cpns) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$sk_cpns)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SK CPNS" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
  <tr>
    <td align="center">2.</td>
    <td align="center"><?php if ($sk_pns) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$sk_pns->file_pendukung.'" target="_blank">*SK PNS</a>'; } else echo '*SK PNS'; ?></td>
    <td align="center"><?php if($sk_pns) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$sk_pns)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SK PNS" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
  <tr>
    <td align="center">3.</td>
    <td align="center"><?php if ($sk_pangkat_terakhir) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$sk_pangkat_terakhir->file_pendukung.'" target="_blank">*SK Pangkat Terakhir</a>'; } else echo '*SK Pangkat Terakhir'; ?></td>
    <td align="center"><?php if($sk_pangkat_terakhir) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$sk_pangkat_terakhir)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SK PANGKAT TERAKHIR" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
  <tr>
    <td align="center">4.</td>
    <td align="center"><?php if ($surat_kgb_terakhir) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$surat_kgb_terakhir->file_pendukung.'" target="_blank">*Surat KGB Terakhir</a>'; } else echo '*Surat KGB Terakhir'; ?></td>
    <td align="center"><?php if($surat_kgb_terakhir) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$surat_kgb_terakhir)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SURAT KGB TERAKHIR" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
  <tr>
    <td align="center">5.</td>
    <td align="center"><?php if ($skp_terakhir) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$skp_terakhir->file_pendukung.'" target="_blank">*SKP Terakhir</a>'; } else echo '*SKP Terakhir'; ?></td>
    <td align="center"><?php if($skp_terakhir) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$skp_terakhir)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SKP TERAKHIR" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
  <tr>
    <td align="center">6.</td>
    <td align="center"><?php if ($sk_humdis) { echo '<a href="'.base_url().'uploads/lampiran/ewai/kgb/'.$sk_humdis->file_pendukung.'" target="_blank">SK Hukuman Disiplin (jika ada)</a>'; } else echo 'SK Hukuman Disiplin (jika ada)'; ?></td>
    <td align="center"><?php if($sk_humdis) { echo '<i class="fa fa-check fcgreen fs22"></i>'; } else { echo '<i class="fa fa-times fcred fs22"></i>'; } ?></td>
    <td align="center">
      <?php
      if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
      {
        echo "-";
      }
      else
      {
        if (!$sk_humdis)
        {
          ?>
          <button type="button" id="<?=$kgb_id?>:<?=$pegawai_id?>:SK HUKUMAN DISIPLIN" class="btn btn-xs btn-primary upload-lampiran">Upload</button>
          <?php
        }
        else
        {
          echo "-";
        }
      }
      ?>
    </td>
  </tr>
</table>
