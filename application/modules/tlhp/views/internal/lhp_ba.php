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
<!-- <?php
if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah BA TL"><i class="fa fa-plus"></i></button>
	</div>
	<?php
}
?> -->
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card fs14 ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" value="<?=$tanggal_awal?>" name="tanggal_awal" class="form-control form-control-sm tanggal_awal datetimepicker-input" data-target="#tanggal_awal" />
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" value="<?=$tanggal_akhir?>" name="tanggal_akhir" class="form-control form-control-sm tanggal_akhir datetimepicker-input" data-target="#tanggal_akhir" />
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('internal_tlhp_id',$list_lhp,set_value('internal_tlhp_id',isset($default['internal_tlhp_id']) ? $default['internal_tlhp_id'] : $internal_tlhp_id),'', "id='internal_tlhp_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Berita Acara</label>
									<?=form_dropdown('status_ba',$list_status_ba,set_value('status_ba',isset($default['status_ba']) ? $default['status_ba'] : $status_ba),'', "id='status_ba' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card fs14 ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-list-alt"></i> <?=$toolbar_title?>
						<?php
						if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
						{
							?>
							<?php
							if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
							{
								?>
								<button type="button" class="btn btn-xs btn-primary action-upload" title="Upload Berita Acara"><i class="fas fa-upload"></i></button>
								<?php
							}
							?>
							<button type="button" class="btn btn-xs btn-primary action-tambah" title="Buat Berita Acara"><i class="fa fa-plus"></i></button>
							<?php
						}
						?>
					</h3>
				</div>
				<!-- /.card-header -->
				<div class="card-body" style="overflow: auto;">
					<table id="datatable" class="table table-bordered table-striped table-sm">
						<thead>
							<tr class="tb-header-bg">
								<td align="center" width="1%">No</td>
								<td>Kode BA</td>
								<td>Tanggal</td>
								<td>Satuan Kerja</td>
								<td>Jumlah TL</td>
								<td>Status</td>
								<td align="center">Aksi</td>
							</tr>
						</thead>
						<tbody>
							<?php
							$no = 1;
							foreach ($result as $row)
							{
								if ($row->status == 1)
								{
									$status = '<span class="badge badge-success">Final</span>';
								}
								else
								{
									$status = '<span class="badge badge-secondary">Draft</span>';
								}
								$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_ba_list($row->id, 'ALL', false);
								$jumlah_tl = COUNT($tindaklanjut);
								?>
								<tr>
									<td align="center"><?=$no++?>.</td>
									<td align="center"><?=$row->kode?></td>
									<td align="center"><?=tanggal($row->tanggal)?></td>
									<td>
										<?php
										if ($row->satker_nama != '')
										{
											echo $row->satker_nama;
										}
										else
										{
											echo "Terlampir";
										}
										?>
									</td>
									<td align="center"><?=rupiah($jumlah_tl)?></td>
									<td align="center"><?=$status?></td>
									<td align="center">
										<?php
										if ($this->session->userdata('role_id') != 35) {
											?>
											<?php
											if ($row->status == 0)
											{
												if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
												{
													?>
													<button type="button" class="btn btn-sm btn-default action-ubah" id="<?=$row->id?>" title="Ubah Berita Acara"><i class="fa fa-pencil"></i></button>
													<a onclick="return confirm('Anda yakin mau menghapus data Berita Acara?')" href="<?php echo site_url();?>tlhp/internal/lhp_ba_delete/<?=base64_encode($row->id)?>" class="btn btn-sm btn-default" title="Hapus Berita Acara"><i class="fa fa-trash"></i></a>
													<?php
												}
											}
											?>
											<?php
											if ($row->metode == 0)
											{
												?>
												<button type="button" class="btn btn-sm btn-default action-detail" id="<?=$row->id?>" title="Lihat Detail Rincian Berita Acara"><i class="fa fa-search"></i></button>
												<button type="button" class="btn btn-sm btn-default action-pdf" id="<?=$row->id?>" title="Cetak Berita Acara"><i class="fa fa-file-pdf-o"></i></button>
												<?php
											}
											else
											{
												if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
												{
													?>
													<button type="button" class="btn btn-sm btn-default action-upload-ubah" id="<?=$row->id?>" title="Ubah Berita Acara"><i class="fa fa-pencil"></i></button>
													<a onclick="return confirm('Anda yakin mau menghapus data Berita Acara?')" href="<?php echo site_url();?>tlhp/internal/lhp_ba_delete/<?=base64_encode($row->id)?>" class="btn btn-sm btn-default" title="Hapus Berita Acara"><i class="fa fa-trash"></i></a>
													<?php
												}
												if ($row->file_pendukung != '')
												{
													?>
													<a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row->file_pendukung?>" class="btn btn-sm btn-default" title="Cetak Berita Acara" target="_blank"><i class="fa fa-file-pdf-o"></i></button>
														<?php
													}
												}
												?>
												<?php
											} else { echo '-'; }
											?>
											
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
			// 'pdfHtml5',
				'print'
				],
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

		$('#eselon_id').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
			});
		});

		$('.action-upload').bind('click', function(e) {
			$.ajax({
				url: '<?php echo site_url();?>tlhp/internal/lhp_ba_upload',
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

		$('.action-upload-ubah').bind('click', function(e) {
			var id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url();?>tlhp/internal/lhp_ba_upload/'+btoa(id),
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/lhp_ba_add");
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr("id");
			window.location.href = "<?php echo site_url();?>tlhp/internal/lhp_ba_add/"+btoa(id);
		});

		$('.action-detail').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr("id");
			window.open("<?php echo site_url();?>api/tlhp/internal_lhp_ba_detail/"+btoa(id), "_blank");
		});

		$('.action-pdf').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr("id");
			window.open("<?php echo site_url();?>api/tlhp/internal_lhp_ba_pdf/"+btoa(id), "_blank");
		});
	});
</script>
