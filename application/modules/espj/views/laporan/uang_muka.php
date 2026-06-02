<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
</style>
<?php
function max_character($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_awal"/>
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
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Pelaksana</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
								<button type="submit" class="btn btn-default btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
							</div>
						</div>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm fs14">
							<thead class="fw800">
								<tr>
									<td class="tvalign" rowspan="2" align="center" widtd="1%">No</td>
									<td class="tvalign" rowspan="2" align="center">Tugas</td>
									<td class="tvalign" rowspan="2" align="center">Pelaksana</td>
									<td class="tvalign" rowspan="2" align="center">Waktu</td>
									<td class="tvalign" rowspan="2" align="center">Lokasi</td>
									<td class="tvalign" align="center" colspan="5">Jenis Uang Muka</td>
									<td class="tvalign" rowspan="2" align="center" width="7%">Total</td>
								</tr>
								<tr>
									<td class="tvalign" align="center" width="7%">Tunai</td>
									<td class="tvalign" align="center" width="7%">Tiket</td>
									<td class="tvalign" align="center" width="7%">Transport</td>
									<td class="tvalign" align="center" width="7%">Penginapan</td>
									<td class="tvalign" align="center" width="7%">Lainnya</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no          = 1;
								$ttunai      = 0;
								$ttiket      = 0;
								$ttransport  = 0;
								$tpenginapan = 0;
								$tlainnya    = 0;
								$ttotal      = 0;
								foreach ($result as $row)
								{
									$uangmuka_tunai      = $this->spj_model->get_penugasan_uangmuka_jenis($row->id, $row->spj_id, 'ALL', 'Uang Muka Tunai');
									$uangmuka_tiket      = $this->spj_model->get_penugasan_uangmuka_jenis($row->id, $row->spj_id, 'ALL', 'Uang Muka Tiket');
									$uangmuka_transport  = $this->spj_model->get_penugasan_uangmuka_jenis($row->id, $row->spj_id, 'ALL', 'Uang Muka Transport');
									$uangmuka_penginapan = $this->spj_model->get_penugasan_uangmuka_jenis($row->id, $row->spj_id, 'ALL', 'Uang Muka Penginapan');
									$uangmuka_lainnya    = $this->spj_model->get_penugasan_uangmuka_jenis($row->id, $row->spj_id, 'ALL', 'Uang Muka Lainnya');
									$lokasi    			 = $this->spj_model->get_lokasi($row->id);

									$uangmuka_total      = ($uangmuka_tunai->jumlah + $uangmuka_tiket->jumlah + $uangmuka_transport->jumlah + $uangmuka_penginapan->jumlah + $uangmuka_lainnya->jumlah) * 1;

									if ($uangmuka_total > 0)
									{
										$ttunai              += $uangmuka_tunai->jumlah;
										$ttiket              += $uangmuka_tiket->jumlah;
										$ttransport          += $uangmuka_transport->jumlah;
										$tpenginapan         += $uangmuka_penginapan->jumlah;
										$tlainnya            += $uangmuka_lainnya->jumlah;
										$ttotal              += $uangmuka_total;
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td title="<?=$row->judul?>">
												<a href="<?=site_url().'espj/transaksi/pengajuan_review/'.base64_encode($row->id).'/'.base64_encode($row->spj_id)?>" target="_blank"><b class="fcgreen"><?=$row->nomor_st?></b></a>
												<br>
												<?=max_character($row->judul, 120)?>
											</td>
											<td><?=$row->pelaksana?></td>
											<td>
												<?php
												if ($row->start_date == $row->end_date)
												{
													echo tanggal2($row->start_date);
												}
												else
												{
													echo tanggal2($row->start_date).' s.d '.tanggal2($row->end_date);
												}
												?>
											</td>
											<td>
												<?php
                        if ($lokasi)
                        {
                          foreach ($lokasi as $row_lokasi)
                          {
                            if ($row->jenis_perjadin == 1)
                            {
                              ?>
                              <i class="ion-android-pin fcorange"></i> <?=$row_lokasi->negara_nama?>
                              <br>
                              <?php
                            }
                            else
                            {
                              ?>
                              <i class="ion-android-pin fcorange"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
                              <br>
                              <?php
                            }
                          }
                        }
                        ?>
											</td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_tunai->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_tiket->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_transport->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_penginapan->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_lainnya->jumlah)?></td>
											<td class="fcgreen fw600 open-detail cpointer" title="Rincian Uang Muka" id="<?=$row->id?>:<?=$row->spj_id?>" align="right"><?=rupiah($uangmuka_total)?></td>
										</tr>
										<?php
									}
								}
								?>
							</tbody>
							<tfoot class="fw800" style="background:azure;">
								<tr>
									<td align="center" colspan="5">Grand Total</td>
									<td class="fcgreen fw600" align="right"><?=rupiah($ttunai)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($ttiket)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($ttransport)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($tpenginapan)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($tlainnya)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($ttotal)?></td>
								</tr>
							</tfoot>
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
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			],
			"iDisplayLength": -1
		});

		$(".datatable2").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"iDisplayLength": -1
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

		$('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
			});
		});

		$('.open-detail').on('click', function() {
			var exId        = $(this).attr("id");
			var internal_id = exId.split(":")[0];
			var spj_id      = exId.split(":")[1];
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/uang_muka_detail/'+btoa(internal_id)+'/'+btoa(spj_id),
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
