<div class="row">
  <div class="col-sm-12">
    <div class="card card-primary card-outline card-outline-tabs mb-0">
      <div class="card-header p-0 border-bottom-0">
        <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="dasar-lhp-tab" data-toggle="pill" href="#dasar-lhp" role="tab" aria-controls="dasar-lhp" aria-selected="true">Dasar</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="tujuan-lhp-tab" data-toggle="pill" href="#tujuan-lhp" role="tab" aria-controls="tujuan-lhp" aria-selected="false">Tujuan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="lingkup-lhp-tab" data-toggle="pill" href="#lingkup-lhp" role="tab" aria-controls="lingkup-lhp" aria-selected="false">Ruang Lingkup</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="tim-pelaksana-tab" data-toggle="pill" href="#tim-pelaksana" role="tab" aria-controls="tim-pelaksana" aria-selected="false">Tim Pelaksana</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="bukti-serah-terima-tab" data-toggle="pill" href="#bukti-serah-terima" role="tab" aria-controls="bukti-serah-terima" aria-selected="false">Bukti Serah Terima</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="file-lhp-tab" data-toggle="pill" href="#file-lhp" role="tab" aria-controls="file-lhp" aria-selected="false">File LHP</a>
          </li>
        </ul>
      </div>
      <div class="card-body py-2" style="min-height: 300px;overflow: auto;">
        <div class="tab-content" id="custom-tabs-four-tabContent">
          <div class="tab-pane fade show active" id="dasar-lhp" role="tabpanel" aria-labelledby="dasar-lhp-tab">
            <?php if (trim($header->dasar_pemeriksaan) == '') echo "-"; else { echo $header->dasar_pemeriksaan; } ?>
          </div>
          <div class="tab-pane fade" id="tujuan-lhp" role="tabpanel" aria-labelledby="tujuan-lhp-tab">
            <?php if (trim($header->tujuan_pemeriksaan) == '') echo "-"; else { echo $header->tujuan_pemeriksaan; } ?>
          </div>
          <div class="tab-pane fade" id="lingkup-lhp" role="tabpanel" aria-labelledby="lingkup-lhp-tab">
            <?php if (trim($header->ruang_lingkup) == '') echo "-"; else { echo $header->ruang_lingkup; } ?>
            <?php
            if ($header->ruang_lingkup_tag != null)
            {
              echo "<br>";
              echo "<b>Tag :</b>";
              $tag = json_decode($header->ruang_lingkup_tag);
              foreach ($tag as $key => $value)
              {
                ?>
                <span class="badge badge-danger"># <?=$value?></span>
                <?php
              }
            }
            ?>
          </div>
          <div class="tab-pane fade" id="tim-pelaksana" role="tabpanel" aria-labelledby="tim-pelaksana-tab">
            <?php
            if ($lampiran_tim_pelaksana)
            {
              echo '<table class="table table-sm table-bordered mb-0">';
              foreach ($lampiran_tim_pelaksana as $row)
              {
                ?>
                <tr>
                  <td><i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row->file_pendukung?></a></td>
                </tr>
                <?php
              }
              echo '</table>';
            }
            else
            {
              echo '<i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span>';
            }
            ?>
          </div>
          <div class="tab-pane fade" id="bukti-serah-terima" role="tabpanel" aria-labelledby="bukti-serah-terima-tab">
            <?php
            if ($lampiran_serah_terima)
            {
              echo '<table class="table table-sm table-bordered mb-0">';
              foreach ($lampiran_serah_terima as $row)
              {
                ?>
                <tr>
                  <td><i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row->file_pendukung?></a></td>
                </tr>
                <?php
              }
              echo '</table>';
            }
            else
            {
              echo '<i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span>';
            }
            ?>
          </div>
          <div class="tab-pane fade" id="file-lhp" role="tabpanel" aria-labelledby="file-lhp-tab">
            <?php
            if ($lampiran_file_lhp)
            {
              echo '<table class="table table-sm table-bordered mb-0">';
              foreach ($lampiran_file_lhp as $row)
              {
                ?>
                <tr>
                  <td><i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row->file_pendukung?></a></td>
                </tr>
                <?php
              }
              echo '</table>';
            }
            else
            {
              echo '<i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
