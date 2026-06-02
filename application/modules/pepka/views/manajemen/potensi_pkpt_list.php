<?php
if ($result) {
    foreach ($result as $row) {
        if ($row->risiko_level == '5') {
            $bg_risiko = '#7b1324';
            $text_risiko = '#ffffff';
        } else if ($row->risiko_level == '4') {
            $bg_risiko = '#ad2f3e';
            $text_risiko = '#ffffff';
        } else if ($row->risiko_level == '3') {
            $bg_risiko = '#ffff00';
            $text_risiko = '#000000';
        } else if ($row->risiko_level == '2') {
            $bg_risiko = '#66de96';
            $text_risiko = '#000000';
        } else if ($row->risiko_level == '1') {
            $bg_risiko = '#38804d';
            $text_risiko = '#ffffff';
        } else {
            $bg_risiko = '#eeeeee';
            $text_risiko = '#000000';
        }
        ?>
        <div class="card ffSystemUi bg-heavy fw600">
            <table class="table mb-0">
                <tr>
                    <td class="border-0 fs16 pb-0" width="20%" align="center">Indikator Kinerja</td>
                    <td class="border-0 fs16 pb-0" width="20%" align="center" style="background:<?=$bg_risiko?>;color:<?=$text_risiko?>;">Risiko</td>
                    <td class="border-0 fs16 pb-0" width="20%" align="center">Penyebab</td>
                    <td class="border-0 fs16 pb-0" width="20%" align="center">Rencana Penanganan</td>
                    <td class="border-0 fs16 pb-0" width="20%" align="center">Potensi PKPT</td>
                </tr>
                <tr>
                    <td class="border-0" align="center"><?=$row->indikator_kinerja?></td>
                    <td class="border-0" align="center" style="background:<?=$bg_risiko?>;color:<?=$text_risiko?>;"><?=$row->risiko_uraian?></td>
                    <td class="border-0" align="center"><?=$row->risiko_penyebab?></td>
                    <td class="border-0" align="center"><?=$row->rencana_penanganan?></td>
                    <td class="border-0" align="center"><?=$row->potensi_pkpt?></td>
                </tr>
            </table>
        </div>
        <?php
    }
} else {
	?>
    <div class="alert bg-light border alert-dismissible mb-0">
        <i class="icon fas fa-ban mr-1"></i> Risiko tidak tersedia.
    </div>
	<?php
}
?>

<script type="text/javascript">
	$(document).ready(function () {
		
	});
</script>