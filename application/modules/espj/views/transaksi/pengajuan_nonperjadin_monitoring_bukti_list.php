<div class="col-sm-12">
  <?php
  if ($detail)
  {
    ?>
    <table class="table table-sm table-bordered mb-0 fs14" style="border: 1px solid #ccc;">
      <tr style="background: #131d6a;" class="fw400 text-white ffSystemUi">
        <td align="center" colspan="5"><b>DAFTAR RINCIAN BUKTI FISIK</b></td>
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
              <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_non_id?>:ALL" title="Sudah Diterima"></i>
              <?php
            } else {
              ?>
              <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_non_id?>:ALL" title="Belum Diterima"></i>
              <?php
            }
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti" id="<?=$spj_non_id?>:ALL" title="Belum Diterima"></i>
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
              <i class="fa fa-check-square fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_non_id?>:ALL:0" title="Sudah Diterima"></i>
              <?php
            } else {
              ?>
              <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_non_id?>:ALL:1" title="Belum Diterima"></i>
              <?php
            }
          } else {
            ?>
            <i class="fa fa-square-o fw800 fcwhite fs22 cpointer terima-bukti-pic" id="<?=$spj_non_id?>:ALL:1" title="Belum Diterima"></i>
            <?php
          }
          ?>
        </td>
      </tr>
      <?php
      $no = 1;
      foreach ($detail as $row)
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
              ?>
              <span class="fw800"><?=$row->file_pendukung?></span>
            </a>
          </td>
          <td width="10%" class="tvalign bg-greenlight" align="center">
            <?php
            if ($row->penerima_by == 0)
            {
              echo '<i class="fa fa-square-o fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_non_id.':'.$row->id.'" title="Belum Diterima"></i>';
            }
            else
            {
              echo '<i class="fa fa-check-square fw800 fcgreen fs22 cpointer terima-bukti" id="'.$spj_non_id.':'.$row->id.'" title="Sudah Diterima"></i>';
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
              echo '<i class="fa fa-square-o fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_non_id.':'.$row->id.':1" title="Belum Diterima"></i>';
            }
            else
            {
              echo '<i class="fa fa-check-square fw800 fcred fs22 cpointer terima-bukti-pic" id="'.$spj_non_id.':'.$row->id.':0" title="Sudah Diterima"></i>';
            }
            ?>
          </td>
        </tr>
        <?php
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
if ($detail)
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
