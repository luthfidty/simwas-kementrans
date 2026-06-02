<?php
if ($detail_pelaksana)
{
  ?>
  <table class="table table-sm table-bordered mb-0 fs14 ffRoboto" style="border: 1px solid #ccc;">
    <tr style="background: #dc3545;color: white;" class="fw600 alert-danger">
      <td align="center" colspan="3"><b><i class="fa fa-warning mr-1"></i> DAFTAR RINCIAN BUKTI FISIK YANG BELUM DISERAHKAN</b></td>
    </tr>
    <?php
    foreach ($detail_pelaksana as $row_pelaksana)
    {
      $no = a;
      $daftar_visum        = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 'VISUM', $indikator_bukti);
      $daftar_transportasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 1, $indikator_bukti);
      $daftar_harian       = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 2, $indikator_bukti);
      $daftar_penginapan   = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 3, $indikator_bukti);
      $daftar_representasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 4, $indikator_bukti);
      $daftar_uangmuka     = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 5, $indikator_bukti);
      ?>
      <tr style="background: #eaeaea;" class="fw600">
        <td class="tvalign" align="center" colspan="2"><b>RINCIAN DOKUMEN</b></td>
        <td class="tvalign" align="center"><b>CHECKLIST KEUANGAN</b></td>
      </tr>
      <!-- VISUM -->
      <?php
      if ($daftar_visum)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">VISUM</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_visum as $row)
        {
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">Bukti Visum : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
        }
      }
      ?>
      <!-- TRANSPORTASI -->
      <?php
      $id_transportasi = '';
      if ($daftar_transportasi)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">BIAYA TRANSPORTASI</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_transportasi as $row)
        {
          if ($id_transportasi != $row->kode)
          {
            ?>
            <tr>
              <td colspan="2"><?=$row->komponen_spj?></td>
              <td class="bg-greenlight"></td>
            </tr>
            <?php
          }
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan_komponen) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">Biaya Transport : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
          $id_transportasi = $row->kode;
        }
      }
      ?>
      <!-- UANG HARIAN -->
      <?php
      if ($daftar_harian)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">UANG HARIAN</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_harian as $row)
        {
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan_komponen) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">Uang Harian '.($row->jumlah_hari * 1).' Hari : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
        }
      }
      ?>
      <!-- PENGINAPAN -->
      <?php
      if ($daftar_penginapan)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">BIAYA PENGINAPAN</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_penginapan as $row)
        {
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan_komponen) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">Penginapan '.($row->jumlah_hari * 1).' Malam : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
        }
      }
      ?>
      <!-- REPRESENTASI -->
      <?php
      if ($daftar_representasi)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">UANG REPRESENTASI</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_representasi as $row)
        {
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan_komponen) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">Uang Representasi '.($row->jumlah_hari * 1).' Hari : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
        }
      }
      ?>
      <!-- UANG MUKA -->
      <?php
      $komponen_panjer = '';
      if ($daftar_uangmuka)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">UANG MUKA (PANJER)</td>
          <td class="bg-greenlight"></td>
        </tr>
        <?php
        foreach ($daftar_uangmuka as $row)
        {
          if ($komponen_panjer != $row->komponen_spj)
          {
            ?>
            <tr>
              <td colspan="2"><?=$row->komponen_spj?></td>
              <td class="bg-greenlight"></td>
            </tr>
            <?php
          }
          ?>
          <tr>
            <td align="center"><?=$no++?>.</td>
            <td>
              <a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank">
                <?php
                if (trim($row->keterangan_komponen) != '')
                {
                  echo '<span class="fcgrey">'.$row->keterangan_komponen.' : </span>';
                }
                else
                {
                  echo '<span class="fcgrey">'.$row->komponen_spj.' : </span>';
                }
                ?>
                <span class="fw800"><?=$row->file_pendukung?></span>
              </a>
            </td>
            <td width="10%" class="tvalign bg-greenlight" align="center">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '<span style="color:red;font-weight:800;">X</span>';
              }
              else
              {
                echo '<span style="color:green;font-weight:800;">OK</span>';
              }
              ?>
            </td>
          </tr>
          <?php
          $komponen_panjer = $row->komponen_spj;
        }
      }
    }
    ?>
  </table>
  <?php
}
?>
