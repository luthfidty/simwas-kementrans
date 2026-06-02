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
if ($this->session->userdata('role_id') == 1)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah LHP Eksternal" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
	</div>
	<?php
}
?>
<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>

<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon',$list_eselon,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $eselon),'', "id='eselon' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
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
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body" style="overflow: auto;">
						<table id="datatable" class="table table-bordered table-striped table-sm">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun</td>
									<td>No LHP</td>
									<td>Judul LHP</td>
									<td>Jumlah Temuan</td>
									<td>Nilai Temuan</td>
									<td>Jumlah Rekomendasi</td>
									<td>Nilai Rekomendasi</td>
									<td>Lampiran LHP</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_jumlah_temuan      = 0;
								$t_nilai_temuan       = 0;
								$t_jumlah_rekomendasi = 0;
								$t_nilai_rekomendasi  = 0;
								foreach ($result as $row)
								{
									$this->db->select("COUNT(distinct id) as jumlah_temuan, SUM(nilai) as nilai_temuan", false);
									$this->db->from("z_audit_eksternal_temuan");
									$this->db->where("eksternal_id", $row->id);
									$this->db->where("deleted", 0);
									$temuan = $this->db->get()->row();

									$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi a");
									$this->db->join("z_audit_eksternal x", "a.eksternal_id = x.id AND x.deleted = 0");
									$this->db->join("z_audit_eksternal_temuan y", "a.eksternal_temuan_id = y.id AND y.deleted = 0");
									$this->db->join("z_audit_eksternal_rekomendasi z", "a.rekomendasi_id = z.id AND z.deleted = 0");
									$this->db->where("a.eksternal_id", $row->id);
									$this->db->where("a.deleted", 0);
									$rekomendasi = $this->db->get()->row();

									$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
									$this->db->from("z_audit_eksternal_rekomendasi a");
									$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
									$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
									$this->db->where("a.deleted", 0);
									$this->db->where("b.id", $row->id);
									$rekomendasi_kementerian = $this->db->get()->row();

									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_lampiran");
									$this->db->where("deleted", 0);
									$this->db->where("kategori", "LHP");
									$this->db->where("kode", $row->id);
									$lampiran_lhp = $this->db->get()->result();

									$t_jumlah_temuan      += $temuan->jumlah_temuan;
									$t_nilai_temuan       += $temuan->nilai_temuan;
									$t_jumlah_rekomendasi += $rekomendasi_kementerian->jumlah_rekomendasi;
									$t_nilai_rekomendasi  += $rekomendasi->nilai_rekomendasi;
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun_audit?></td>
										<td><?=$row->nomor?></td>
										<td width="50%"><?=$row->judul?></td>
										<td align="center">
											<b><?=rupiah($temuan->jumlah_temuan)?></b>
										</td>
										<td align="right"><?=rupiah($temuan->nilai_temuan)?></td>
										<td align="center">
											<b><?=rupiah($rekomendasi_kementerian->jumlah_rekomendasi)?></b>
										</td>
										<td align="right"><?=rupiah($rekomendasi->nilai_rekomendasi)?></td>
										<td>
											<?php
											if ($lampiran_lhp) {
												echo '<ul class="mb-1 pl-3">';
												foreach ($lampiran_lhp as $row_lhp) {
													?>
													<li><a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lhp->file_pendukung?>" target="_blank"><?=$row_lhp->file_pendukung?></a></li>
													<?php
												}
												echo '<ul>';
											} else {
												echo "Belum ada lampiran LHP";
											}
											?>
										</td>
										<td width="20%" align="center">
											<div class="btn-group mr-2">
												<?php
												if ($this->session->userdata('role_id') == 1)
												{
													?>
													<button type="button" class="btn btn-sm btn-default action-profil-<?=$row->id?>" title="Profil LHP Eksternal"><i class="fa fa-tasks"></i></button>
													<button type="button" class="btn btn-sm btn-default action-ubah-<?=$row->id?>" title="Ubah LHP Eksternal"><i class="fa fa-pencil"></i></button>
													<a onclick="return confirm('Anda yakin mau menghapus data LHP?')" href="<?php echo site_url();?>tlhp/eksternal/lhp_delete/<?=$row->id?>" class="btn btn-sm btn-default" title="Hapus LHP Eksternal"><i class="fa fa-trash"></i></a>
													<?php
												}
												?>
												<button type="button" class="btn btn-sm btn-default action-detail-temuan-<?=$row->id?>" title="Lihat Detail Rincian"><i class="fa fa-search"></i></button>
											</div>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp_add/<?=base64_encode($row->id)?>");
											});

											$('.action-detail-temuan-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>tlhp/eksternal/temuan/<?=base64_encode($row->id)?>");
											});

											$('.action-profil-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												$.ajax({
													url: '<?php echo site_url();?>tlhp/eksternal/lhp_profil/<?=base64_encode($row->id)?>',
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
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="4" align="center">Total</td>
									<td align="center"><?=rupiah($t_jumlah_temuan)?></td>
									<td align="right"><?=rupiah($t_nilai_temuan)?></td>
									<td align="center"><?=rupiah($t_jumlah_rekomendasi)?></td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td colspan="2">&nbsp;</td>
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
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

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

		$('#eselon').on('change', function() {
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
					$('#satker').html(html);
				},
			});
		});
		var esselon_id = $('#eselon').val();
		if (esselon_id != '')
		{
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
					$('#satker').html(html);
				},
			});
		}
		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp_add");
		});
	});
</script>
