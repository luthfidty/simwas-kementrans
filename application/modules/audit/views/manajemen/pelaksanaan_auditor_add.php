<style type="text/css">
	.ui-datepicker-calendar thead th {
		padding: 0.25rem 0;
		text-align: center;
		font-size: 0.75rem;
		font-weight: 400;
		color: #78909C;
	}
	.ui-state-disabled {
		color: #546e7a;
	}
	.ui-datepicker-calendar tbody td {
		width: 2.5rem;
		line-height: 2rem;
		text-align: center;
		padding: 0;
	}
	.ui-datepicker-calendar tbody td a {
		display: block;
		border-radius: 0.25rem;
		line-height: 2rem;
		transition: 0.3s all;
		color: #ffc107;
		font-weight: 700;
		font-size: 0.875rem;
		text-decoration: none;
	}
	.ui-datepicker-calendar tbody td a:hover {	
		background-color: #E0F2F1;
	}
	.ui-datepicker-calendar tbody td a.ui-state-active {
		background-color: #009688;
		color: white;
	}
	.ui-datepicker-header a.ui-corner-all {
		cursor: pointer;
		position: absolute;
		top: 0;
		width: 2rem;
		height: 2rem;
		margin: 0.5rem;
		border-radius: 0.25rem;
		transition: 0.3s all;
	}
	.ui-datepicker-header a.ui-corner-all:hover {
		background-color: #ECEFF1;
	}
	.ui-datepicker-header a.ui-datepicker-prev {	
		left: 0;	
		background: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==");
		background-repeat: no-repeat;
		background-size: 0.5rem;
		background-position: 50%;
		transform: rotate(180deg);
	}
	.ui-datepicker-header a.ui-datepicker-next {
		right: 0;
		background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==');
		background-repeat: no-repeat;
		background-size: 10px;
		background-position: 50%;
	}
	.ui-datepicker-header a>span {
		display: none;
	}
	.ui-datepicker-title {
		text-align: center;
		line-height: 2rem;
		margin-bottom: 0.25rem;
		font-size: 0.875rem;
		font-weight: 500;
		padding-bottom: 0.25rem;
	}
	.ui-datepicker-week-col {
		color: #78909C;
		font-weight: 400;
		font-size: 0.75rem;
	}
	.ui-datepicker select.ui-datepicker-month, .ui-datepicker select.ui-datepicker-year {
		width: 39%;
	}
	#ui-datepicker-div {
		display: none;
		background-color: #fff;
		border: 1px solid #ccc;
		box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.1);
		margin-top: 0.25rem;
		border-radius: 0.5rem;
		padding: 0.5rem;
	}
</style>
<?php 
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

$list_golongan_biaya = array(
	'' => 'Pilih Satu',
	'A' => 'A',
	'B' => 'B',
	'C' => 'C',
	'D' => 'D',
	'E' => 'E',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Anggota</label>
							<div class="col-sm-4">
								<input type="hidden" name="auditor_id" value="<?=$detail_auditor->auditor_id?>" id="auditor_id">
								<?php
								if ($detail_auditor->kategori == 'EKSTERNAL') 
								{
									?>
									<input type="text" value="<?=$detail_auditor->eksternal_nama?>" name="eksternal_nama" class="form-control" readonly/>
									<?php
								}
								else
								{
									?>
									<?=form_dropdown('auditor_name',$list_auditor,set_value('auditor_name',isset($default['auditor_name']) ? $default['auditor_name'] : $detail_auditor->auditor_id),'', "id='auditor_name' class='form-control select2' style='width: 100%;' required disabled")?>
									<?php
								}
								?>
							</div>
							<?php
							if ($type == 'insert') 
							{
								?>
								<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Golongan : <span id="gol"></span></label>
								<?php
							}
							else
							{
								if ($detail_auditor->kategori == 'EKSTERNAL') 
								{
									?>
									<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Golongan :  </label>
									<div class="col-sm-2">
										<?=form_dropdown('gol',$list_golongan_biaya,set_value('gol',isset($default['gol']) ? $default['gol'] : $detail_auditor->golongan),'', "id='gol' class='form-control select2' style='width: 100%;' required")?>
									</div> 
									<?php
								}
								else
								{
									?>
									<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Golongan : <span id="gol"><?=$detail_auditor->golongan?></span></label>
									<?php
								}
							}
							?>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Posisi</label>
							<div class="col-sm-4">
								<input type="hidden" name="posisi_id" value="<?=$detail_auditor->posisi_id?>" id="posisi_id">
								<?=form_dropdown('posisi_name',$list_posisi,set_value('posisi_name',isset($default['posisi_name']) ? $default['posisi_name'] : $detail_auditor->posisi_id),'', "id='posisi_name' class='form-control select2' style='width: 100%;' required disabled")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Tanggal</label>
							<div class="col-sm-3">
								<div class="input-group date" data-target-input="nearest">
									<input type="text" value="<?=$start_date?>" id="tanggal_awal" name="start_date" class="form-control" readonly/>
									<div class="input-group-append">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-3">
								<div class="input-group date" data-target-input="nearest">
									<input type="text" value="<?=$end_date?>" id="tanggal_akhir" name="end_date" class="form-control" readonly/>
									<div class="input-group-append">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-12">
								<label>Rincian Biya</label>
								<table class="table table-bordered table-striped">
									<thead>
										<tr class="tb-header-bg">
											<th width="10%">SBM</th>
											<th width="30%">Nama SBM</th>
											<th width="10%">Jumlah Hari</th>
											<th width="20%">Nilai Rupiah</th>
											<th width="20%">Total</th>
										</tr>
									</thead>
									<tbody id="table_sbu">
										<?php
										foreach ($detail_biaya as $row) 
										{
											?>
											<tr class="row_item">
												<td>
													<input type="hidden" class="idsbu" value="<?=$row->kode_sbu?>" data-value="idsbu" name="idsbu[]"/>
													<span data-content="idsbu"><?=$row->kode_sbu?></span>
												</td>
												<td>
													<span data-content="namasbu"><?=$row->nama_sbu?></span>
												</td>
												<td class="text-right">
													<input type="text" alt="integer" class="form-control text-right jml_hari" value="<?=$row->jumlah_hari * 1?>" data-value="jml_hari" name="jml_hari[]"/>
												</td>
												<td class="text-right">
													<input type="text" alt="integer" class="form-control text-right nilai" value="<?=$row->nominal * 1?>" data-value="nilai" name="nilai[]" readonly/>
												</td>
												<td class="text-right">
													<input class="form-control text-right total_biaya" type="text" alt="integer" value="<?=$row->total * 1?>" data-value="total_biaya" name="total_biaya[]" readonly />
												</td>
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<?php
							if ($type == 'detail') 
							{
								?>
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-6">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<?php
							}
							?>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?=$detail_auditor->id?>">
								<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" name="tujuan_id" id="tujuan_id" value="<?=$header->tujuan_id?>">
								<?php
								if ($type == 'edit') 
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Simpan</button>
									<?php
								}
								else if ($type == 'detail') 
								{
									?>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function () {

		<?php
		if ($detail_biaya) 
		{
			?>

			$('input[type="text"]').setMask();

			$("#table_sbu").on('keyup', '.jml_hari', function(e){
				$row_item = $(e.currentTarget).closest(".row_item");
				value = $row_item.find('.jml_hari').val().replace(/\./g, "") * 1*$row_item.find('.nilai').val().replace(/\./g, "") * 1;
				$row_item.find('input.total_biaya').val(toRp(value));
			});
			<?php
		}
		else
		{
			?>
			getSbu();
			<?php
		}
		?>
		
		$('.select2').select2();	

		$("#tanggal_awal").datepicker({
			dateFormat: 'yy-mm-dd',
			nextText: "",
			prevText: "",
			changeYear: true,
			changeMonth: true,
			minDate: new Date('<?=$start_date?>'),
			maxDate: new Date('<?=$end_date?>'),
			onSelect: function(dateText) {
				getSbu();
			}
		});

		$("#tanggal_akhir").datepicker({
			dateFormat: 'yy-mm-dd',
			nextText: "",
			prevText: "",
			changeYear: true,
			changeMonth: true,
			minDate: new Date('<?=$start_date?>'),
			maxDate: new Date('<?=$end_date?>'),
			onSelect: function(dateText) {
				getSbu();
			}
		});  

		$('.textarea').summernote();

		$("#auditor_id").on('change', function(){
			$("#table_sbu").empty();
			var auditor_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/getgol_auditor')?>",
				dataType: "json",
				data: {auditor_id: auditor_id},
				success: function(data) {
					$("#gol").text(data);
					getSbu();
				}
			});
		});

		$("#gol").on('change', function(){
			$("#table_sbu").empty();
			getSbu();
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor/<?=base64_encode($internal_id)?>");
		});	
	});

	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	function getSbu(){
		var idtujuan     = $("#tujuan_id").val();
		<?php
		if ($detail_auditor->kategori == 'EKSTERNAL') 
		{
			?>
			var golongan     = $("#gol").val();
			<?php
		}
		else
		{
			?>
			var golongan     = $("#gol").text();
			<?php
		}
		?>
		var start_date   = $("#tanggal_awal").val();
		var end_date     = $("#tanggal_akhir").val();
		var default_hari = 0;
		$.ajax({
			url : "<?php echo site_url('/audit/manajemen/getsbu_rinci')?>",
			type: 'POST',
			dataType: 'json',
			data: {idtujuan: idtujuan, golongan:golongan, start_date:start_date, end_date:end_date},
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
			success: function(data) {	
				$.unblockUI();
				$("#table_sbu").empty();
				$.each(data.sbu_rinci, function(i, item) {
					if(item.status==1) 
					{
						default_hari = item.awal_akhir;
					}
					else if(item.status==2) 
					{
						default_hari = item.awal_akhir-1;
					}
					else if(item.status==3) 
					{
						default_hari = 1;
					}
					else 
					{
						default_hari = 0;
					}

					$("#table_sbu").loadTemplate("#table_sbu_tmpl", 
					{
						idsbu : item.sbu,
						namasbu : item.sbu_nama,
						jml_hari : default_hari,
						nilai : item.amount,
						total_biaya : default_hari*item.amount
					},
					{
						prepend: true
					});
				});

				$("#table_sbu").on('keyup', '.jml_hari', function(e){
					$row_item = $(e.currentTarget).closest(".row_item");
					value = $row_item.find('.jml_hari').val().replace(/\./g, "") * 1*$row_item.find('.nilai').val().replace(/\./g, "") * 1;
					$row_item.find('input.total_biaya').val(toRp(value));
				});

				$('input[type="text"]').setMask();
			}
		});
	}
</script>

<script type="text/html" id="table_sbu_tmpl">
	<tr class="row_item">
		<td>
			<input type="hidden" class="idsbu" data-value="idsbu" name="idsbu[]"/>
			<span data-content="idsbu"></span>
		</td>
		<td>
			<span data-content="namasbu"></span>
		</td>
		<td class="text-right">
			<input type="text" alt="integer" class="form-control text-right jml_hari" data-value="jml_hari" name="jml_hari[]"/>
		</td>
		<td class="text-right">
			<input type="text" alt="integer" class="form-control text-right nilai" data-value="nilai" name="nilai[]" readonly/>
		</td>
		<td class="text-right">
			<input class="form-control text-right total_biaya" type="text" alt="integer" data-value="total_biaya" name="total_biaya[]" readonly />
		</td>
	</tr>
</script>