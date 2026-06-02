<table class="table mb-0" id="datatable">
    <?php
    foreach ($eselon as $row) {
        ?>
        <tr class="tr-hover cpointer">
            <td data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle tvalign open-detail" id="<?=$row->esselon_id?>:<?=$row->id?>"><h5 class="ffSystemUi fw200 mb-0"><?php if ($unit_risiko == 'satker') { echo $row->nama; } else { echo $row->kode.' - '.$row->mitra_kerja; } ?></h5></td>
        </tr>
        <tr>
            <td class="hiddenRow">
                <div class="accordian-body collapse px-3" id="tr-<?=$row->id?>" data-parent="#datatable">
                    <div id="list-content-<?=$row->id?>"></div>
                </div>
            </td>
            <td class="dnone"></td>
        </tr>
        <?php
    }
    ?>
</table>
<script type="text/javascript">
	function loadListPotensi(eselon_id, satker_id) {
        var unit_risiko = '<?=$unit_risiko?>';
        var tahun       = '<?=$tahun?>';
        var level       = '<?=$level?>';

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>pepka/manajemen/potensi_pkpt_list',
			dataType: 'html',
			data: {
				eselon_id: eselon_id, 
				satker_id: satker_id, 
				unit_risiko: unit_risiko, 
				tahun: tahun, 
				level: level, 
			},
			beforeSend: function() {
				placeholderList("list-content-"+satker_id);
			},
			success: function(dt) {
				$('#list-content-'+satker_id).html(dt);
			}
		});
	}

	$(document).ready(function () {
		$('.open-detail').bind('click', function(e) {
            var eselon_id = $(this).attr('id').split(':')[0];
            var satker_id = $(this).attr('id').split(':')[1];
		    loadListPotensi(eselon_id, satker_id);
			e.preventDefault();
		});
	});
</script>