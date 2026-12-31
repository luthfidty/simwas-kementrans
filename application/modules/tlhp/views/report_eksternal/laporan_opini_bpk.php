<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/series-label.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>
<?php
if ($this->auth->role_id() == 1) 
{
	?>
	<div id="floatmenu" class="label label-inverse">  
		<button type="button" class="btn btn-block bg-gradient-navy tambah-opini" title="Manage Opini BPK"><i class="fa fa-plus"></i></button>
	</div>
	<?php
}
?>
<!-- <section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card ffRoboto">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_unit_kerja,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Menurut</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>LHP (<b class="fcred">Exclude</b>)</label>
									<?= form_dropdown('eksternal_id[]', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body" style="overflow:auto;">
						<center>
							<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;"><?=$toolbar_title?></h5>
						</center>
						<div id="chart-opini-bpk"></div>
						<table class="table table-bordered table-sm fs14 ffRoboto" id="datatable">
							<tr>
								<td>Tahun</td>
								<?php
								foreach ($result as $row) {
									?>
									<td align="center"><b><?=$row->tahun?></b></td>
									<?php
								}
								?>
							</tr>
							                                                        <tr>
                                                                <td>Opini</td>
                                                                <?php
                                                                foreach ($result as $row) {
                                                                        ?>
                                                                        <td align="center" <?= ($this->auth->role_id() == 1) ? 'class="ubah-opini" id="' . $row->id . '" style="cursor:pointer;" title="Klik untuk Ubah"' : '' ?>><b class="fcgreen"><?=$row->opini?></b></td>
                                                                        <?php
                                                                }
                                                                ?>
                                                        </tr>
                                                        <?php if ($this->auth->role_id() == 1) { ?>
                                                        <tr>
                                                                <td>Aksi</td>
                                                                <?php
                                                                foreach ($result as $row) {
                                                                        ?>
                                                                        <td align="center" style="white-space: nowrap;">
                                                                                <button type="button" class="btn bg-gradient-warning btn-xs ubah-opini" id="<?=$row->id?>" title="Ubah Opini BPK"><i class="fa fa-edit"></i> Ubah</button>
                                                                                <button type="button" class="btn bg-gradient-danger btn-xs hapus-opini" id="<?=$row->id?>" title="Hapus Opini BPK"><i class="fa fa-times"></i> Hapus</button>
                                                                        </td>
                                                                        <?php
                                                                }
                                                                ?>
                                                        </tr>
                                                        <?php } ?>

							<!-- <?php
							$no = 1;
							foreach ($result as $row) {
								?>
								<tr>
									<td align="center"><?=$no++?></td>
									<td><?=$row->tahun?></td>
									<td><?=$row->opini?></td>
									<td><?=$row->keterangan?></td>
									<td>
										<button type="button" class="btn btn-warning btn-sm ubah-opini" id="<?=$row->id?>" title="Manage Opini BPK"><i class="fa fa-pencil"></i></button>
										<button type="button" class="btn btn-danger btn-sm hapus-opini" id="<?=$row->id?>" title="Hapus Opini BPK"><i class="fa fa-times"></i></button>
									</td>
								</tr>
								<?php
							}
						?> -->
					</table>
					<br>
					<table class="fs14 ffRoboto">
						<tr>
							<td>Opini BPK</td>
						</tr>
						<tr>
							<td>WTP : Wajar Tanpa Pengecualian</td>
						</tr>
						<tr>
							<td>WDP : Wajar Dengan Pengecualian</td>
						</tr>
						<tr>
							<td>TMP : Tidak Memberikan Pendapat</td>
						</tr>
						<tr>
							<td>TW : Tidak Wajar</td>
						</tr>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		// $("#datatable").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"buttons": [
		// 		'colvis',
		// 		'copyHtml5',
		// 		'csvHtml5',
		// 		'excelHtml5',
		// 		'print'
		// 		],
		// });

		$('body').on('click', '.tambah-opini', function () {
			$.ajax({
				url: '<?php echo site_url();?>tlhp/report_eksternal/laporan_opini_bpk_manage',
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

		$('body').on('click', '.ubah-opini', function () {
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>tlhp/report_eksternal/laporan_opini_bpk_manage/'+btoa(id),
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

		$('body').on('click', '.hapus-opini', function () {
			var id = $(this).attr('id');
			var setuju = confirm('Apakah anda yakin akan menghapus opini ini?');
			if (setuju == true) {
				window.location.replace("<?php echo site_url(); ?>tlhp/report_eksternal/laporan_opini_bpk_delete/"+btoa(id));
			}
		});
		
		Highcharts.chart('chart-opini-bpk', {
			title: {
				text: '',
				align: 'left'
			},

			credits: {
				enabled: false
			},

			yAxis: {
				title: {
					text: 'Opini BPK'
				}
			},

			xAxis: {
				categories: [
					<?php
					foreach ($result as $row) {
						?>
						'<?=$row->tahun?>',
						<?php
					}
					?>
					],
				accessibility: {
					rangeDescription: 'Range: 2010 to 2020'
				}
			},

			legend: {
				layout: 'vertical',
				align: 'right',
				verticalAlign: 'middle'
			},

			series: [{
				name: 'Opini BPK',
				type: 'spline',
				data: [
					<?php
					foreach ($result as $row) {
						if ($row->opini == 'WTP') {
							$value = 4;
						} else if ($row->opini == 'WDP') {
							$value = 3;
						} else if ($row->opini == 'TMP') {
							$value = 2;
						} else {
							$value = 1;
						}
						?>
						<?=$value?>,
						<?php
					}
					?>
					]
			}, {
				name: 'Opini BPK',
				type: 'column',
				data: [
					<?php
					foreach ($result as $row) {
						if ($row->opini == 'WTP') {
							$value = 4;
						} else if ($row->opini == 'WDP') {
							$value = 3;
						} else if ($row->opini == 'TMP') {
							$value = 2;
						} else {
							$value = 1;
						}
						?>
						<?=$value?>,
						<?php
					}
					?>
					]
			}],

			responsive: {
				rules: [{
					condition: {
						maxWidth: 500
					},
					chartOptions: {
						legend: {
							layout: 'horizontal',
							align: 'center',
							verticalAlign: 'bottom'
						}
					}
				}]
			}

		});
	});
</script>