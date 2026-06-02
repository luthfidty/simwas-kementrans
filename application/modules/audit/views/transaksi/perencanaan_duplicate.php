<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
</style>
<?php
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-forward"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Tahun</label>
									<div class="col-sm-9">
										<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : ''),'', "id='tahun' class='form-control select2' style='width: 100%;' required")?>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Duplikasi Semua</label>
									<div class="col-sm-9">
										<?php
										$list_pengajuan = array(
											'' => 'Tidak', 
											'ALL' => 'Ya', 
										);
										?>
										<?=form_dropdown('pengajuan[]',$list_pengajuan,set_value('pengajuan',isset($default['pengajuan']) ? $default['pengajuan'] : ''),'', "id='pengajuan' class='form-control' style='width: 100%;'")?>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="form-group row">
									<div class="col-lg-12">
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h5><i class="icon fas fa-info"></i> Alert!</h5>
											Silahkan pilih daftar usulan dibawah ini yang akan di duplikasi
										</div>
									</div>
									<div class="col-lg-12">
										<table class="table table-striped table-sm" id="datatable3" style="font-size: 14px;">
											<thead>
												<tr class="tb-header-bg">
													<th>No</th>
													<th>Kategori</th>
													<th>Bidang</th>
													<th>Indikator PK</th>
													<th>Risiko Kejadian</th>
													<th>Rincian Output</th>
													<th>Sub Detail RO</th>
													<th>Rincian Tahapan</th>
													<th>Tujuan</th>
													<th>Anggaran</th>
													<th>Duplikasi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$t_anggaran = 0;
												foreach ($result as $row) 
												{
													$t_anggaran += $row->anggaran_nominal * 1;
													?>
													<tr>
														<td width="1%" align="center">
															<?=$no++?>
															<input type="hidden" name="internal_id[]" value="<?=$row->id?>">
														</td>
														<td><?=$row->kategori?></td>
														<td><?=$row->bidang?></td>
														<td><?=$row->indikator_pk?></td>
														<td><?=$row->risiko_kejadian?></td>
														<td><?=$row->risiko_kejadian?></td>
														<td><?=$row->rincian_output?></td>
														<td><?=$row->sub_detail_ro?></td>
														<td><?=$row->tujuan?></td>
														<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
														<td align="center" width="15%">
															<?php
															$list_status = array(
																'0' => 'Tidak', 
																'1' => 'Ya', 
															);
															?>
															<?=form_dropdown('status[]',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control status' style='width: 100%;'")?>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="9" align="center">Total Rencana Anggaran</td>
													<td align="right"><?=rupiah($t_anggaran)?></td>
													<td>&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-6">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
									<div class="col-sm-6">
										<input type="hidden" name="kategori" value="<?=$label?>">
										<input type="hidden" name="unit_id" value="<?=$unit_id?>">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;" <?php if (!$result) { echo "disabled"; } ?>><i class="fa fa-check"></i> Duplikasi</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
		$('#pengajuan').on('change', function() {
			var value = $(this).val();
			if (value == 'ALL') 
			{
				$('.status').val(1);
			}
			else
			{
				$('.status').val(0);
			}
		});
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
			// 'pdfHtml5',
				'print'
				],
		});
	});
</script>