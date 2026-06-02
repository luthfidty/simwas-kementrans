<style type="text/css">
	.close-item {
		width: 18px;
		height: 18px;
		cursor: pointer;
		margin-top: 4px;
	}
</style>
<div class="card-header" style="padding: 10px 20px 10px 10px;color: #001f3f;">
	<h3 class="card-title fw200"><?=$toolbar_title?></h3>
	<div class="card-tools">
		<span class="close_sidebar" title="Close" style="cursor: pointer;">&#x2715;</span>
	</div>
</div>
<div class="card-body" style="padding: 0px 7px;">
	<div class="row">
		<?php
		if ($result) 
		{
			?>
			<div class="col-sm-12 mb-5">
				<table id="dt-aduan" class="table table-bordered table-sm fs14 ffRoboto">
					<thead>
						<tr style="background: aliceblue;">
							<td class="td-valign fw800" width="1%">No</td>
							<td class="td-valign fw800">Satker</td>
							<td class="td-valign fw800">Waktu Penerimaan</td>
							<td class="td-valign fw800">Materi</td>
							<td class="td-valign fw800">Penyebab Aduan</td>
							<td class="td-valign fw800">Jenis Aduan</td>
							<td class="td-valign fw800">Kategori Aduan</td>
							<td class="td-valign fw800">Posisi / Status Aduan</td>
							<td class="td-valign fw800">Hasil Penanganan</td>
							<td class="td-valign fw800">Tanggapan Pengadu</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($result as $row) 
						{
							if ($row->status_aduan == 1) 
							{
								$status_aduan = 'Dalam Proses';
								$background_aduan  = '#fd7e14';
								$color_aduan  = 'white';
							}
							else if ($row->status_aduan == 2) 
							{
								$status_aduan = 'Selesai';
								$background_aduan  = '#28a745';
								$color_aduan  = 'white';
							}
							else
							{
								$status_aduan = 'Belum Ditindaklanjuti';
								$background_aduan  = '#808080';
								$color_aduan  = 'white';
							}
							?>
							<tr valign="middle">
								<td class="td-valign" align="center" width="1%"><?=$no++?></td>
								<td class="td-valign"><?=$row->satker?></td>
								<td class="td-valign"><?=tanggal($row->tanggal_aduan)?></td>
								<td class="td-valign"><?=$row->materi_aduan?></td>
								<td class="td-valign"><?=$row->penyebab_aduan?></td>
								<td class="td-valign"><?=$row->jenis_aduan?></td>
								<td class="td-valign"><?=$row->kategori_aduan?></td>
								<td class="td-valign" align="center" style="background: <?=$background_aduan?>;color: <?=$color_aduan?>;"><b><?=$status_aduan?></b></td>
								<td class="td-valign"><?=$row->hasil_penanganan?></td>
								<td class="td-valign"><?=$row->tanggapan_pengadu?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-sm-12">
				<h6 class="ffRoboto fs14" style="margin: 5px;">No data items available</h6>
			</div>
			<?php
		}
		?>
	</div>
</div>
<script type="text/javascript">

	document.onkeydown = function(evt) {
		evt = evt || window.event;
		if (evt.keyCode == 27) {
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		}
	};
	
	$(document).ready(function(){
		$('.close_sidebar').bind('click', function(e) {
			e.preventDefault();
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		});

		$("#dt-aduan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering":   false,
			"info": false,
			"scrollY": 450,
			"scrollX": true,
			"buttons": [
			'colvis',
			],
		});
	});
</script>