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
if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah LHP Internal"><i class="fa fa-plus"></i></button>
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
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun Audit</label>
									<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Program Prioritas</label>
									<?=form_dropdown('program_prioritas',$list_program_prioritas,set_value('program_prioritas',isset($default['program_prioritas']) ? $default['program_prioritas'] : $program_prioritas),'', "id='program_prioritas' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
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
				<style>@keyframes pulse{0%{opacity:.3}50%{opacity:1}100%{opacity:.3}}</style>
				<div class="card fs14 ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body" style="overflow: auto;">
						<table id="datatable" class="table table-bordered table-striped table-sm fs14 ffRoboto">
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
									$this->db->from("z_audit_internal_tlhp_temuan");
									$this->db->where("internal_tlhp_id", $row->id);
									$this->db->where("deleted", 0);
									$temuan = $this->db->get()->row();

									$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
									$this->db->join("z_audit_internal_tlhp_temuan b", "a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
									$this->db->join("z_audit_internal_tlhp c", "a.internal_tlhp_id = c.id AND c.deleted = 0");
									$this->db->join("z_audit_internal_tlhp_satker x", "c.id = x.internal_tlhp_id AND a.satker_id = x.satker_id AND x.deleted = 0");
									$this->db->where("a.internal_tlhp_id", $row->id);
									$this->db->where("a.deleted", 0);
									$rekomendasi = $this->db->get()->row();

									$this->db->select("*", false);
									$this->db->from("z_audit_internal_tlhp_lampiran");
									$this->db->where("deleted", 0);
									$this->db->where("kategori", "FILE LHP");
									$this->db->where("kode", $row->id);
									$lampiran_lhp = $this->db->get()->result();

									$jawaban60hari = $this->audit_internal_tlhp_model->get_jawaban_60_hari($row->id);

									$t_jumlah_temuan      += $temuan->jumlah_temuan;
									$t_nilai_temuan       += $temuan->nilai_temuan;
									$t_jumlah_rekomendasi += $rekomendasi->jumlah_rekomendasi;
									$t_nilai_rekomendasi  += $rekomendasi->nilai_rekomendasi;
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun_audit?></td>
										<td><?=$row->nomor?></td>
										<td width="50%">
											<?=$row->judul?>
											<?php if ($jawaban60hari && !empty($row->tanggal_expired)): ?>
												<div class="cd-wrap mt-1" data-expired="<?= date('c', strtotime($row->tanggal_expired)) ?>" style="display:inline-flex; align-items:center; gap:6px; background:#fff7ed; border:1px solid #fdba74; color:#9a3412; padding:4px 8px; border-radius:8px; font-weight:600;">
													<span class="dot" style="width:6px;height:6px;border-radius:50%;background:#f97316;display:inline-block;animation:pulse 1.2s infinite"></span>
													<span>Memenuhi jawaban 60 hari: <span class="cd-text">-</span></span>
												</div>
											<?php endif; ?>
										</td>
										<td align="center"><b><?=rupiah($temuan->jumlah_temuan)?></b></td>
										<td align="right"><?=rupiah($temuan->nilai_temuan)?></td>
										<td align="center"><b><?=rupiah($rekomendasi->jumlah_rekomendasi)?></b></td>
										<td align="right"><?=rupiah($rekomendasi->nilai_rekomendasi)?></td>
										<td width="25%">
											<?php
											if ($lampiran_lhp)
											{
												foreach ($lampiran_lhp as $row_lampiran)
												{
													?>
													<i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/internal/'.$row_lampiran->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row_lampiran->file_pendukung?></a>
													<br>
													<?php
												}
											}
											else
											{
												echo "<i class='fcgrey'>Belum ada lampiran LHP</i>";
											}
											?>
										</td>
										<td width="10%" align="center">
											<div class="btn-group mr-2">
												<?php
												if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
												{
													?>
													<button type="button" class="btn btn-default action-ubah-<?=$row->id?>" title="Ubah LHP Eksternal"><i class="fa fa-pencil"></i></button>
													<a onclick="return confirm('Anda yakin mau menghapus data LHP?')" href="<?php echo site_url();?>tlhp/internal/lhp_delete/<?=base64_encode($row->id)?>" class="btn btn-default" title="Hapus LHP Eksternal"><i class="fa fa-trash"></i></a>
													<?php
												}
												?>
												<button type="button" class="btn btn-default action-detail-<?=$row->id?>" title="Lihat Detail Rincian"><i class="fa fa-search"></i></button>
											</div>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.open("<?php echo site_url();?>tlhp/internal/lhp_add/<?=base64_encode($row->id)?>", "_self");
											});

											$('.action-detail-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.open("<?php echo site_url();?>tlhp/internal/lhp_detail/<?=base64_encode($row->id)?>", "_blank");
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
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   true,
			"pageLength": 50,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

		$('.select2').select2();

		$('#eselon_id').on('change', function() {
			var eselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/internal/get_satker')?>",
				dataType: "json",
				data: {eselon_id: eselon_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
			});
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>tlhp/internal/lhp_add", "_self");
		});
	});
	(function(){
		var nodes = document.querySelectorAll('.cd-wrap'); if(!nodes.length) return;
		function pad(n){ return (n<10?'0':'')+n; }
		function endOfDay(ts){ var d = new Date(ts); d.setHours(23,59,59,999); return d.getTime(); }
		function update(){
			var now = Date.now();
			nodes.forEach(function(el){
				var expAttr = el.getAttribute('data-expired');
				var baseTs = expAttr ? new Date(expAttr).getTime() : NaN;
				var target = isNaN(baseTs) ? NaN : endOfDay(baseTs);
				var txt = el.querySelector('.cd-text');
				if(!txt || isNaN(target)) return;
				var diff = Math.floor((target - now)/1000);
				if (diff <= 0){
					el.style.background = '#fee2e2';
					el.style.borderColor = '#fca5a5';
					el.style.color = '#991b1b';
					txt.textContent = 'Sudah melebihi 60 Hari';
				} else {
					var days = Math.floor(diff/86400);
					var hours = Math.floor((diff % 86400) / 3600);
					var minutes = Math.floor((diff % 3600) / 60);
					var seconds = diff % 60;
					var parts = [];
					if (days > 0) parts.push(days + ' hari');
					if (hours > 0 || days > 0) parts.push(pad(hours) + ' jam');
					if (minutes > 0 || hours > 0 || days > 0) parts.push(pad(minutes) + ' menit');
					parts.push(pad(seconds) + ' detik lagi');
					txt.textContent = parts.join(', ');
				}
			});
		}
		update();
		setInterval(update, 1000);
	})();
</script>
