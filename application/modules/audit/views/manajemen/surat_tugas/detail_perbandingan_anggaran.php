<table class="table table-sm fs14 ffRoboto">
	<thead class="bg-aliceblue fw800">
		<tr>
			<td align="center" width="30%" colspan="2">Komponen</td>
			<td align="center" width="25%">Perencanaan</td>
			<td align="center" width="25%">Realisasi</td>
			<td align="center" width="25%">Selisih</td>
			<td align="center" width="1%">%</td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>Perjadin Pegawai</td>
			<td align="center" width="1%">:</td>
			<td align="right"><?=rupiah2($rencana_perjadin)?></td>
			<td align="right"><b class="open-realisasi fcgreen" id="<?=$internal_id?>:rekap_perjadin_pegawai_detail_all"><?=rupiah2($realisasi_perjadin)?></b></td>
			<td align="right"><?=rupiah2($realisasi_perjadin - $rencana_perjadin)?></td>
			<td align="center"><?=round($persen_perjadin, 2)?>%</td>
		</tr>
		<tr>
			<td>Paket Meeting</td>
			<td align="center" width="1%">:</td>
			<td align="right"><?=rupiah2($rencana_paketmeeting)?></td>
			<td align="right"><b class="open-realisasi fcgreen" id="<?=$internal_id?>:rekap_paket_meeting_detail"><?=rupiah2($realisasi_paketmeeting)?></b></td>
			<td align="right"><?=rupiah2($realisasi_paketmeeting - $rencana_paketmeeting)?></td>
			<td align="center"><?=round($persen_paketmeeting, 2)?>%</td>
		</tr>
		<tr>
			<td>Non Perjadin</td>
			<td align="center" width="1%">:</td>
			<td align="right"><?=rupiah2($rencana_nonperjadin)?></td>
			<td align="right"><b class="open-realisasi fcgreen" id="<?=$internal_id?>:rekap_nonperjadin_detail"><?=rupiah2($realisasi_nonperjadin)?></b></td>
			<td align="right"><?=rupiah2($realisasi_nonperjadin - $rencana_nonperjadin)?></td>
			<td align="center"><?=round($persen_nonperjadin, 2)?>%</td>
		</tr>
		<tr>
			<td>Narasumber</td>
			<td align="center" width="1%">:</td>
			<td align="right"><?=rupiah2($rencana_narasumber)?></td>
			<td align="right"><b class="open-realisasi fcgreen" id="<?=$internal_id?>:rekap_honorarium_narsum_detail"><?=rupiah2($realisasi_narasumber)?></b></td>
			<td align="right"><?=rupiah2($realisasi_narasumber - $rencana_narasumber)?></td>
			<td align="center"><?=round($persen_narasumber, 2)?>%</td>
		</tr>
	</tbody>
	<tfoot class="bg-aliceblue fw800">
		<tr>
			<td align="center">Total</td>
			<td align="center" width="1%">:</td>
			<td align="right"><?=rupiah2($rencana_total)?></td>
			<td align="right"><?=rupiah2($realisasi_total)?></td>
			<td align="right"><?=rupiah2($realisasi_total - $rencana_total)?></td>
			<td align="center"><?=round($persen_total, 2)?>%</td>
		</tr>
	</tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$('.open-realisasi').on('click', function() {
			var internal_id = $(this).attr('id').split(':')[0];
			var func 		= $(this).attr('id').split(':')[1];
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/'+func+'/'+btoa(internal_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});
	});
</script>
