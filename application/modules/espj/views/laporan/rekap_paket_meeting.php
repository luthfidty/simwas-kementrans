<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
	.products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}
	.products-list .product-img {
		float: left;
	}
	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}
	.products-list .product-info {
		margin-left: 130px;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 15px;
		font-family: sans-serif;
	}
	.bg-empty {
		background: #ffdce9;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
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
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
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
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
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
								<div class="form-group">
									<label>Supplier</label>
									<?=form_dropdown('supplier_id',$list_supplier,set_value('supplier_id',isset($default['supplier_id']) ? $default['supplier_id'] : $supplier_id),'', "id='supplier_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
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
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?> <?php if ($result) { ?> <button type="button" id="export-excel" class="btn btn-xs btn-default float-right"><i class="fa fa-file-excel-o"></i> Export Excel</button> <?php } ?></h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
								<tr>
									<td align="center" class="tvalign" width="1%">No</td>
									<td align="center" class="tvalign">Nama Kegiatan</td>
									<td align="center" class="tvalign">Unit Organisasi</td>
									<td align="center" class="tvalign">Tanggal Mulai Kegiatan</td>
									<td align="center" class="tvalign">Tanggal Selesai Kegiatan</td>
									<td align="center" class="tvalign">Jumlah Peserta</td>
									<td align="center" class="tvalign">Jumlah Menginap</td>
									<td align="center" class="tvalign">Nilai Tagihan/Realisasi</td>
									<td align="center" class="tvalign">Nama Penginapan</td>
									<td align="center" class="tvalign">Alamat</td>
									<td align="center" class="tvalign">Nama PPK</td>
									<td align="center" class="tvalign">Bukti Dukung</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$tnilai = 0;
								foreach ($result as $row)
								{
									$jumlah_tagihan   = $this->spj_model->get_penugasan_paket_meeting_nilai($row->spj_non_id);
									$jumlah_fullboard = $this->spj_model->get_penugasan_paket_meeting_fullboard($row->spj_non_id);
									$bukti_dukung     = $this->spj_model->get_penugasan_nonperjadin_lampiran($row->spj_non_id, 'BUKTI NON SPJ');
									$tnilai += $jumlah_tagihan->nilai;
									?>
									<tr>
										<td align="center" width="1%"><?=$no++?>.</td>
										<td><?=$row->judul?></td>
										<td><?=$row->pelaksana?></td>
										<td><?=tanggal($row->start_date)?></td>
										<td><?=tanggal($row->end_date)?></td>
										<td align="center"><?=rupiah2($row->jumlah_peserta)?></td>
										<td align="center"><?=rupiah2($jumlah_fullboard->jumlah)?></td>
										<td align="right"><span class="fw800 fcgreen open-detail" id="<?=$row->spj_non_id?>:2"><?=rupiah2($jumlah_tagihan->nilai)?></span></td>
										<td><?=$row->nama_alias?></td>
										<td><?=$row->alamat?></td>
										<td><?=$row->nama_ppk?></td>
										<td align="center">
											<?php
											if ($bukti_dukung) {
												?>
												<center><i class="fa fa-check-circle text-success open-lampiran" id="<?=$row->spj_non_id?>:BUKTI NON SPJ" style="font-size: 26px;"></i></center>
												<?php
											} else {
												?>
												<center><i class="fa fa-times-circle text-danger" style="font-size: 26px;"></i></center>
												<?php
											}
											?>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="fw800" style="background: aliceblue;">
									<td colspan="7" align="center">Total</td>
									<td align="right"><?=rupiah2($tnilai)?></td>
									<td colspan="4">&nbsp;</td>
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
			"paging": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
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

		$('#export-excel').on('click', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana_id  = $("#pelaksana_id").val();
			var tipe_id       = $("#tipe_id").val();
			var sub_tipe_id   = $("#sub_tipe_id").val();
			var supplier_id   = $("#supplier_id").val();
			window.open("<?php echo site_url();?>espj/laporan/rekap_paket_meeting_excel/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(tipe_id)+"/"+btoa(sub_tipe_id)+"/"+btoa(supplier_id), "_blank");
		});

		$('.open-detail').on('click', function() {
			var spj_non_id = $(this).attr('id').split(':')[0];
			var kategori   = $(this).attr('id').split(':')[1];
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/rekap_nonperjadin_detail2/'+btoa(spj_non_id)+'/'+btoa(kategori),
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

		$('.open-lampiran').on('click', function() {
			var spj_non_id = $(this).attr('id').split(':')[0];
			var kategori   = $(this).attr('id').split(':')[1];
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/rekap_nonperjadin_lampiran/'+btoa(spj_non_id)+'/'+btoa(kategori),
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
