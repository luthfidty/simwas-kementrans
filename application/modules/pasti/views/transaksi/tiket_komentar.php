<?php
if ($result) {
    foreach ($result as $row) {
        if ($row->pegawai_id == $pegawai->id) {
            $position  = 'right';
            $position2 = 'right';
            $position3 = 'left';
        } else {
            $position  = '';
            $position2 = 'left';
            $position3 = 'right';
        }

        $lampiran = $this->pasti_tiket_lampiran_model->get_list($tiket_id, $row->id, 'LAMPIRAN KOMENTAR');
        if ($row->foto_pegawai != '') {
            $foto = $row->foto_pegawai;
        } else {
            $foto = base_url() . '/assets/simwas-assets/dist/img/user2-160x160.jpg';
        }
    ?>
    <div class="direct-chat-msg <?= $position ?>">
        <div class="direct-chat-infos clearfix">
            <span class="direct-chat-name float-<?= $position2 ?>"><?=$row->nama_pegawai?></span>
            <span class="direct-chat-timestamp float-<?= $position3 ?>"></span>
        </div>
        <img class="direct-chat-img" src="<?= $foto ?>" alt="message user image">
        <div class="direct-chat-text">
            <?= $row->pesan ?>
            <?php
            if ($lampiran) {
                foreach ($lampiran as $row_lampiran) {
                    ?>
                    <a class="d-block" href="<?=base_url()?>uploads/lampiran/pasti/<?=$row_lampiran->file_pendukung?>" target="_blank"><span class="badge badge-default border bg-white fs12 mt-1"><i class="fa fa-file-alt"></i> <?=$row_lampiran->file_pendukung?></span></a>
                    <?php
                }
            }
            ?>
            <span class="fs12 text-gray"><?=date('H:i A', strtotime($row->created_on))?></span>
        </div>
    </div>
    <?php
  }
} else {
  ?>
    <h6 class="fw800 fcwhite bg-light rounded fs14 p-2 mb-0 text-center"><i class="fa fa-info-circle"></i> Komentar belum tersedia</h6>
  <?php
}
?>
