<?php
if ($result) {
  foreach ($result as $row_komentar_detail) {
    if ($row_komentar_detail->created_by == $this->auth->user_id()) {
      $position  = 'right';
      $position2 = 'right';
      $position3 = 'left';
    } else {
      $position  = '';
      $position2 = 'left';
      $position3 = 'right';
    }

    $exOn  = explode(" ", $row_komentar_detail->created_on);
    $exJam = explode(":", $exOn[1]);

    if ($exJam[0] <= 12) {
      $time_format = 'AM';
    } else {
      $time_format = 'PM';
    }

    if ($row_komentar_detail->foto != '') {
      $foto = $row_komentar_detail->foto;
    } else {
      $foto = base_url() . '/assets/simwas-assets/dist/img/user2-160x160.jpg';
    }

    if ($row_komentar_detail->nama != '') {
      $sender_name = $row_komentar_detail->nama;
    } else {
      $sender_name = $row_komentar_detail->display_name;
    }
    ?>
    <div class="direct-chat-msg <?= $position ?>">
      <div class="direct-chat-infos clearfix">
        <span class="direct-chat-name float-<?= $position2 ?>"><?= $sender_name ?></span>
        <span class="direct-chat-timestamp float-<?= $position3 ?>"><?= tanggal($row_komentar_detail->created_on) ?> <?= $exJam[0] ?> : <?= $exJam[1] ?> <?= $time_format ?></span>
      </div>
      <img class="direct-chat-img" src="<?= $foto ?>" alt="message user image">
      <div class="direct-chat-text">
        <?= $row_komentar_detail->message ?>
      </div>
    </div>
    <?php
  }
} else {
  ?>
  <center>
    <h6 class="fw800 fcwhite fs14" style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia</h6>
  </center>
  <?php
}
?>
