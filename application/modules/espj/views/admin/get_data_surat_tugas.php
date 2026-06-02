<div class="form-group mb-3 p-2" style="background: #e2e2e2;text-align: center;">
  <h4 class="fs14 fw800 mb-0">Informasi Surat Tugas</h4>
</div>
<div class="row">
  <div class="col-sm-12">
    <?php
    if ($result)
    {
      ?>
      <div class="card width-available box-border">
        <div class="card-header pd0">
          <div class="row m-0">
            <div class="col-sm-12">
              <button class="btn btn-link collapsed width-available pd0 fs14" id="<?=$result->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$result->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$result->id?>" style="text-align: left;">
                <span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$result->pelaksana?></span>
                <span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$result->tipe_pengawasan?></span>
                <span class="ribbon-third"><?=$result->nomor_st?></span>
                <span class="ribbon-right"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></span>
                <div class="row mt-2" style="display: block;">
                  <div class="col-sm-12">
                    <span class="fcgrey fw400"><?php if ($result->judul != '') { echo $result->judul; } else { echo $result->tugas; }?></span>
                  </div>
                </div>
              </button>
              <br>
              <br>
              <div class="row">
                <div class="col-sm-12 fs12">
                  <div class="ribbon-bottom">
                    <span>
                      <i class="ion-android-pin fcred"></i>
                      <?php
                      if ($lokasi)
                      {
                        foreach ($lokasi as $row_lokasi)
                        {
                          ?>
                          <b class="fcdarkblue"><?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
                          <?php
                        }
                      }
                      else
                      {
                        ?>
                        <b class="fcdarkblue"><?=$result->provinsi.', '.$result->lokasi?></b>
                        <?php
                      }
                      ?>
                    </span>
                    <span class="ml-1 mr-1"> | </span>
                    <span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$result->sub_tipe_pengawasan?></b></span>
                    <span class="ml-1 mr-1"> | </span>
                    <span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php
    }
    else
    {
      ?>
      <h5 class="fcwhite fs14 fw800 p-2 mb-3" style="background:#dc3545;text-align: center;"><i class="fa fa-ban fcwhite"></i> Referensi kegiatan tidak ditemukan</h5>
      <?php
    }
    ?>
    <input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>"/>
  </div>
</div>
