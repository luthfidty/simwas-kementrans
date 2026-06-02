<div class="col-sm-12">
<?php
if ($detail_pelaksana)
{
  ?>
  <table class="table table-sm table-bordered mb-0 fs14" style="border: 1px solid #ccc;">
    <tr style="background: #131d6a;" class="fw400 text-white ffSystemUi">
      <td align="center" colspan="6"><b>DAFTAR RINCIAN BUKTI FISIK</b></td>
    </tr>
    <tr style="background: #131d6a;" class="fw400 text-white ffSystemUi">
      <td class="tvalign" align="center" colspan="2"><b>RINCIAN DOKUMEN</b></td>
      <td class="tvalign" align="center">
        <b>CHECKLIST KEUANGAN</b>
        <br>
        <?php
        if ($cek_bukti_done > 0) {
          if ($cek_bukti_done == $cek_bukti_all) {
            ?>
            <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:ALL:ALL" title="Sudah Diterima"></i>
            <?php
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:ALL:ALL" title="Belum Diterima"></i>
            <?php
          }
        } else {
          ?>
          <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:ALL:ALL" title="Belum Diterima"></i>
          <?php
        }
        ?>
      </td>
      <td class="tvalign" align="center" width="30%"><b>PENERIMA</b></td>
      <td class="tvalign" align="center">
        <b>CHECKLIST PIC BUKTI</b>
        <br>
        <?php
        if ($cek_bukti_pic_done > 0) {
          if ($cek_bukti_pic_done == $cek_bukti_pic_all) {
            ?>
            <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:ALL:ALL:0" title="Sudah Diterima"></i>
            <?php
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:ALL:ALL:1" title="Belum Diterima"></i>
            <?php
          }
        } else {
          ?>
          <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:ALL:ALL:1" title="Belum Diterima"></i>
          <?php
        }
        ?>
      </td>
      <td class="tvalign" align="center"><b>CETAK</b></td>
    </tr>
    <?php
    $no_pelaksana = 1;
    $bukti_success = 0;
    $bukti_danger  = 0;
    foreach ($detail_pelaksana as $row_pelaksana)
    {
      $no = a;
      $daftar_visum        = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 'VISUM', $indikator_bukti);
      $daftar_transportasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 1, $indikator_bukti);
      $daftar_harian       = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 2, $indikator_bukti);
      $daftar_penginapan   = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 3, $indikator_bukti);
      $daftar_representasi = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 4, $indikator_bukti);
      $daftar_uangmuka     = $this->spj_model->get_bukti_fisik($spj_id, $row_pelaksana->id, 5, $indikator_bukti);

      $daftar_bukti_done   = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $row_pelaksana->id, 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $row_pelaksana->id, 'DONE'));
      $daftar_bukti_all    = COUNT($this->spj_model->cek_bukti_fisik($spj_id, $row_pelaksana->id, 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj_id, $row_pelaksana->id, 'ALL'));

      $daftar_bukti_pic_done = COUNT($this->spj_model->cek_bukti_pic_fisik($spj_id, $row_pelaksana->id, 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_pic_fisik_visum($spj_id, $row_pelaksana->id, 'DONE'));
      $daftar_bukti_pic_all  = COUNT($this->spj_model->cek_bukti_pic_fisik($spj_id, $row_pelaksana->id, 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_pic_fisik_visum($spj_id, $row_pelaksana->id, 'ALL'));

      if ($daftar_bukti_done > 0)
      {
        if ($daftar_bukti_done == $daftar_bukti_all)
        {
          $status_penyerahan = '<span class="alert-success circle-indicator ml-2"></span>';
        }
        else
        {
          $status_penyerahan = '<span class="alert-yellow circle-indicator ml-2"></span>';
        }
      }
      else
      {
        $status_penyerahan = '<span class="alert-danger circle-indicator ml-2"></span>';
      }
      ?>
      <tr class="fw600" style="background: #3f51b5;color: white;">
        <td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
        <td data-toggle="collapse" data-target="#tr-<?=$row_pelaksana->id?>" aria-expanded="false" aria-controls="tr-<?=$row_pelaksana->id?>" class="accordion-toggle">
          <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row_pelaksana->nama?> <?=$status_penyerahan?>
        </td>
        <td class="tvalign" align="center">
          <?php
          if ($daftar_bukti_done > 0) {
            if ($daftar_bukti_done == $daftar_bukti_all) {
              ?>
              <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL" title="Sudah Diterima"></i>
              <?php
            } else {
              ?>
              <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL" title="Belum Diterima"></i>
              <?php
            }
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL" title="Belum Diterima"></i>
            <?php
          }
          ?>
        </td>
        <td></td>
        <td class="tvalign" align="center">
        <?php
          if ($daftar_bukti_pic_done > 0) {
            if ($daftar_bukti_pic_done == $daftar_bukti_pic_all) {
              ?>
              <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL:0" title="Sudah Diterima"></i>
              <?php
            } else {
              ?>
              <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL:1" title="Belum Diterima"></i>
              <?php
            }
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_id?>:<?=$row_pelaksana->id?>:ALL:1" title="Belum Diterima"></i>
            <?php
          }
          ?>
        </td>
        <td align="center">
          <a class="btn btn-sm btn-default" href="<?php echo site_url();?>espj/transaksi/pengajuan_monitoring_bukti_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode($spj_id)?>/<?=base64_encode($row_pelaksana->id)?>/<?=base64_encode($indikator_bukti)?>" target="_blank" title="Cetak Monitoring Bukti Fisik"><i class="fas fa-print"></i></a>
        </td>
      </tr>
      <!-- VISUM -->
      <?php
      if ($daftar_visum)
      {
        ?>
        <tr class="fw600">
          <td colspan="2">VISUM</td>
          <td class="bg-greenlight"></td>
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
              <td></td>
              <td width="10%" class="bg-pink tvalign" align="center"></td>
              <td></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
          <td></td>
          <td width="10%" class="bg-pink tvalign" align="center"></td>
          <td></td>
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
              <td></td>
              <td width="10%" class="bg-pink tvalign" align="center"></td>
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
                echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.'" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td align="center" class="tvalign">
              <?php
              if ($row->penerima_by == 0)
              {
                echo '.....';
              }
              else
              {
                echo '<b class="fw800">'.$row->penerima_nama.'</b> - '.tanggal($row->penerima_on).' : '.date("H:i A", strtotime($row->penerima_on));
              }
              ?>
            </td>
            <td width="10%" class="bg-pink tvalign" align="center">
              <?php
              if ($row->penerima_pic_by == 0)
              {
                echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':1" title="Belum Diterima"></i>';
              }
              else
              {
                echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_id.':'.$row_pelaksana->id.':'.$row->id.':0" title="Sudah Diterima"></i>';
              }
              ?>
            </td>
            <td></td>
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
else
{
  ?>
  <button type="button" class="btn btn-block btn-warning alert-yellow">
		<br>
		<i class="fas fa-warning" style="font-size: 32pt;"></i>
		<br>
		<br>
		<p class="fw800">Bukti fisik / hardcopy tidak tersedia pada pelaksana tersebut.</p>
    <br>
	</button>
  <?php
}
?>
</div>
<?php
if ($detail_pelaksana)
{
  ?>
  <div class="col-sm-8">
    &nbsp;
  </div>
  <div class="col-sm-3">
    <div class="mt-4 text-center fw800">
      <span>PIC Bukti Fisik</span>
    </div>
    <div class="mb-1 mt-1" style="border:1px dashed #ccc;border-radius:5px;min-height:85px;display: grid;">
      <?php
      if ($header->pic_bukti_id != 0)
      {
        if ($header->pic_bukti_ttd == 0)
        {
          if ($ttd_pic_bukti == true)
          {
            if ($this->auth->user_id() == $header->pic_bukti_id || $this->auth->user_id() == 582)
            {
              ?>
              <button type="button" class="btn btn-success btn-sm alert-success signature-pic" id="<?=$header->pic_bukti_id?>" style="width: 100%;height: 100%;"><i class="fas fa-signature fs16"></i> TANDA TANGAN DISINI</button>
              <?php
            }
            else
            {
              echo '<h3 class="fw200 text-center mt-4" style="color: #ccc;"><i>MARK PIC</i></h3>';
            }
          }
          else
          {
            echo '<h3 class="fw200 text-center mt-4" style="color: #ccc;"><i>MARK PIC</i></h3>';
          }
        }
        else
        {
          ?>
          <img src="<?=$header->ttd_img?>" style="width: 70%;justify-self: center;">
          <span style="border-top: 1px solid #ccc;text-align: -webkit-center;"><?php if ($header->ttd_by_name != '') { echo "<i class='fs12'>signature by ".$header->ttd_by_name." - ".$header->pic_bukti_ttd_on."</i>"; } else { echo "<i class='fs12'>signature by System - ".$header->pic_bukti_ttd_on."</i>"; } ?></span>
          <?php
        }
      }
      else
      {
        echo '<h3 class="fw200 text-center mt-4" style="color: #ccc;"><i>MARK PIC</i></h3>';
      }
      ?>
    </div>
    <div class="mb-3 text-center fw800">
      <?php
			if ($this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 28)
			{
				?>
        <?= form_dropdown('pic_bukti_id', $list_pic, set_value('pic_bukti_id', isset($default['pic_bukti_id']) ? $default['pic_bukti_id'] : $header->pic_bukti_id), '', "id='pic_bukti_id' class='ubah-pic form-control form-control-sm select2' required") ?>
        <?php
      }
      else
      {
        ?>
        <span><?=$header->ttd_by_name?></span>
        <?php
      }
      ?>
    </div>
  </div>
  <div class="col-sm-1">
    &nbsp;
  </div>
  <?php
}
?>
<script type="text/javascript">
	$(document).ready(function(){
    $(".select2").select2();
  });
</script>
