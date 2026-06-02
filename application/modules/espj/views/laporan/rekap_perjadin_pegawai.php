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
							<div class="col-sm-3">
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
							<div class="col-sm-3">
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
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tim Kerja</label>
									<?=form_dropdown('pelaksana_bidang_id',$list_pelaksana_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tipe Penugasan</label>
									<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Sub Tipe Penugasan</label>
									<?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<?php
							if ($this->auth->role_id() == 20) 
							{
								echo '<input type="hidden" name="pegawai_id" value="'.$pegawai_id.'" />';
							}
							else
							{
								?>
								<div class="col-sm-3">
									<div class="form-group">
										<label>Pegawai</label>
										<?=form_dropdown('pegawai_id',$list_pegawai,set_value('pegawai_id',isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id),'', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<?php
							}
							?>
							<div class="col-sm-3">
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
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';">
								<?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?>
								<a target="_blank" href="<?=site_url()?>espj/laporan/rekap_perjadin_pegawai_excel/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($pelaksana_id)?>/<?=base64_encode($pelaksana_bidang_id)?>/<?=base64_encode($tipe_id)?>/<?=base64_encode($sub_tipe_id)?>/<?=base64_encode($pegawai_id)?>" class="float-right btn btn-xs btn-default">Export Excel <i class="ion-ios-printer-outline"></i></a>
							</h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm fs14">
							<thead class="fw800">
								<tr>
									<td class="tvalign" rowspan="2" align="center" widtd="1%">No</td>
									<td class="tvalign" rowspan="2" align="center">Tugas</td>
									<td class="tvalign" rowspan="2" align="center">Satuan Kerja / Tim Kerja</td>
									<td class="tvalign" rowspan="2" align="center">Waktu</td>
									<td class="tvalign" rowspan="2" align="center">Jumlah Peserta</td>
									<td class="tvalign" rowspan="2" align="center">Lokasi</td>
									<td class="tvalign" align="center" colspan="4">Komponen Biaya</td>
									<td class="tvalign" rowspan="2" align="center" width="7%">Total</td>
									<td class="tvalign" rowspan="2" align="center" width="1%">Aksi</td>
								</tr>
								<tr>
									<td class="tvalign" align="center" width="7%">Biaya Transportasi</td>
									<td class="tvalign" align="center" width="7%">Uang Harian</td>
									<td class="tvalign" align="center" width="7%">Biaya Penginapan</td>
									<td class="tvalign" align="center" width="7%">Uang Representasi</td>
									<!-- <td class="tvalign" align="center" width="7%">Uang Muka</td> -->
								</tr>
							</thead>
							<tbody>
								<?php
								$no            = 1;
								$ttransportasi = 0;
								$tuangharian   = 0;
								$tpenginapan   = 0;
								$trepresentasi = 0;
								$tuangmuka     = 0;
								$ttotal        = 0;
								foreach ($result as $row)
								{
									$biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '1');
									$uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '2');
									$biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '3');
									$uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '4');
									// $uang_muka          = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, $pegawai_id, '5');
									$lokasi    			    = $this->spj_model->get_lokasi($row->id);

									$biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

									if ($biaya_total > 0)
									{
										if ($row->status_spj == '0')
										{
											$status_spj    = '<span class="badge badge-secondary">Belum Diajukan</span>';
										}
										else if ($row->status_spj == '1')
										{
											$status_spj    = '<span class="badge badge-warning">Menunggu Persetujuan PPK</span>';
										}
										else if ($row->status_spj == '2')
										{
											$status_spj    = '<span class="badge badge-primary">Diterima PPK</span>';
										}
										else if ($row->status_spj == '3')
										{
											$status_spj    = '<span class="badge badge-warning">Menunggu Persetujuan Bendahara</span>';
										}
										else if ($row->status_spj == '4')
										{
											$status_spj    = '<span class="badge badge-danger">Dikembalikan PPK</span>';
										}
										else if ($row->status_spj == '5')
										{
											$status_spj    = '<span class="badge badge-warning">Proses Pembayaran</span>';
										}
										else if ($row->status_spj == '6')
										{
											$status_spj    = '<span class="badge badge-success">Telah Dibayar</span>';
										}
										else if ($row->status_spj == '7')
										{
											$status_spj    = '<span class="badge badge-danger">Dikembalikan Bendahara</span>';
										}

										$ttransportasi += $biaya_transportasi->jumlah;
										$tuangharian   += $uang_harian->jumlah;
										$tpenginapan   += $biaya_penginapan->jumlah;
										$trepresentasi += $uang_representasi->jumlah;
										$tuangmuka     += $uang_muka->jumlah;
										$ttotal        += $biaya_total;
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td title="<?=$row->judul?>">
												<a href="<?=site_url().'espj/transaksi/pengajuan_review/'.base64_encode($row->id).'/'.base64_encode($row->spj_id)?>" target="_blank"><b class="fcgreen"><?=$row->nomor_st?></b></a>
												<br>
												<?=max_character($row->judul, 120)?>
												<br><br>
												<?=$status_spj?>
											</td>
											<td><?=$row->pelaksana?><?php if ($row->pelaksana != $row->tim_kerja) { echo ' - '.$row->tim_kerja; } ?></td>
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
											<td align="center"><?=rupiah2($row->jumlah_peserta)?></td>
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
											<td class="fcgreen fw400" align="right"><?=rupiah($biaya_transportasi->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uang_harian->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($biaya_penginapan->jumlah)?></td>
											<td class="fcgreen fw400" align="right"><?=rupiah($uang_representasi->jumlah)?></td>
											<!-- <td class="fcred fw400" align="right"><?=rupiah($uang_muka->jumlah)?></td> -->
											<td class="fcgreen fw600 open-detail cpointer" title="Rincian Biaya Perjadin" id="<?=$row->id?>:<?=$row->spj_id?>" align="right"><?=rupiah($biaya_total)?></td>
											<td align="center">
												<a href="<?=site_url()?>espj/transaksi/download_lampiran_all_zip/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>" target="_blank" class="btn btn-sm btn-danger" title="Download Semua Lampiran"><i class="fa fa-download"></i></a>
											</td>
										</tr>
										<?php
									}
								}
								?>
							</tbody>
							<tfoot class="fw800" style="background:azure;">
								<tr>
									<td align="center" colspan="6">Grand Total</td>
									<td class="fcgreen fw600" align="right"><?=rupiah($ttransportasi)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($tuangharian)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($tpenginapan)?></td>
									<td class="fcgreen fw600" align="right"><?=rupiah($trepresentasi)?></td>
									<!-- <td class="fcred fw600" align="right"><?=rupiah($tuangmuka)?></td> -->
									<td class="fcgreen fw600" align="right"><?=rupiah($ttotal)?></td>
									<td>&nbsp;</td>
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
			"iDisplayLength": 50
		});

		<?php
		if ($this->auth->role_id() == 20) {
			?>
			$('#tanggal_awal').datetimepicker({
				format: 'Y-MM-DD',
				minDate : '2022-01-01',
				maxDate : '2022-12-31',
				useCurrent: false
			});

			$('#tanggal_akhir').datetimepicker({
				format: 'Y-MM-DD',
				minDate : '2022-01-01',
				maxDate : '2022-12-31',
				useCurrent: false
			});
			<?php
		} else {
			?>
			$('#tanggal_awal').datetimepicker({
				format: 'Y-MM-DD',
			});

			$('#tanggal_akhir').datetimepicker({
				format: 'Y-MM-DD',
			});
			<?php
		}
		?>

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
			var pegawai_id  = '<?=$pegawai_id?>';
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/rekap_perjadin_pegawai_detail/'+btoa(internal_id)+'/'+btoa(spj_id)+'/'+btoa(pegawai_id),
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
