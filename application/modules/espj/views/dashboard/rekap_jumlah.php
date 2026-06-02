<div class="row">
  <div class="col-lg-6">
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="ALL:ALL" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Total Pengajuan SPJ"><b>Total Pengajuan SPJ</b></a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=$status_spj_all?></b></button>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PENDING:TTD" class="btn <?php if (COUNT($status_spj_ttd) > 0) { echo "alert-box btn-danger"; } else { echo "btn-default"; } ?> text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;<?php if (COUNT($status_spj_ttd) > 0) { echo "color: white;"; } ?>" title="Total Belum Tanda Tangan"><b>Total Belum Tanda Tangan</b></a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_ttd)?></b></button>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PENDING:0" class="btn <?php if (COUNT($status_belum_terbit) > 0) { echo "warning-box btn-warning"; } else { echo "btn-default"; } ?> text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Belum Terbit SPD">Belum Terbit SPD</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_belum_terbit)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PENDING:1" class="btn <?php if (COUNT($status_terbit) > 0) { echo "warning-box btn-warning"; } else { echo "btn-default"; } ?> text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Belum Dibuat SPJ">Belum Dibuat SPJ</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_terbit)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:0" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Belum Diajukan">Belum Diajukan</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_0)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:1" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Menunggu Persetujuan PPK">Menunggu Persetujuan PPK</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_1)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:4" class="btn <?php if (COUNT($status_spj_4) > 0) { echo "alert-box btn-danger"; } else { echo "btn-default"; } ?> text-overflow open-pengajuan-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;<?php if (COUNT($status_spj_4) > 0) { echo "color: white;"; } ?>" title="Dikembalikan PPK">Dikembalikan PPK</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_4)?></b></button>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:2" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Diterima PPK">Diterima PPK</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_2)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:3" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Menunggu Persetujuan Bendahara">Menunggu Persetujuan Bendahara</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_3)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:5" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Proses Pembayaran">Proses Pembayaran</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_5)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:6" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Telah Dibayar">Telah Dibayar</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_6)?></b></button>
    </div>
    <div class="btn-group mb-1" style="width: -webkit-fill-available;">
      <a id="PUBLISH:7" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Dikembalikan Bendahara">Dikembalikan Bendahara</a>
      <button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_spj_7)?></b></button>
    </div>
  </div>
</div>
