<style type="text/css">
	.content-wrapper {
		background: #f8f8f8;
	}
	.card-shadow-none {
		box-shadow: none !important;
	}
	.card-shadow-none::-webkit-scrollbar {
		display: none;
	}
	.card-border-hover {
		cursor: pointer;
		color: grey;
	}
	.card-border-hover:hover {
		border: 1px solid #0194f3;
	}
	.tborder {
		border-top: none !important;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	.pic-1 {
		width: 80px;
		height: 60px;
		object-fit: cover;
	}
	.pic-2 {
		width: 50px;
		height: 30px;
		object-fit: cover;
	}
	.no_availaible {
		background: antiquewhite;
		text-align: center;
	}
	article.breadcrumbs {
		display: none;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcsecondary {
		color: #ff5e1f;
	}
	.bgsecondary {
		background: #ff5e1f;
	}
	.bgheader {
		background:#f7f9fa;
	}
	.card {
		box-shadow: 0 0 0px rgb(0 0 0 / 10%), 0 1px 5px rgb(0 0 0 / 20%);
	}
	.box-border {
		position: initial !important;
		border-bottom: 0px solid #cccccc;
		box-shadow: none;
		margin-bottom: 15px;
		border-radius: 0px !important;
	}
	.ellipsis {
		display: block !important;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
	}
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.datepicker-dropdown {
		margin-top: 58px;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body">
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Tanggal Awal</label>
							<div class="col-sm-12">
								<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
									<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
									<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Tanggal Akhir</label>
							<div class="col-sm-12">
								<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
									<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
									<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-primary btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
					</div>
				</div>
			</div>
			<div class="col-sm-9">
				<?php
				if ($result) 
				{
					foreach ($result as $row) 
					{
						if ($row->metode == 1) 
						{
							$metode = 'Rumah Tangga';
						}
						else
						{
							$metode = 'Mandiri';
						}

						if ($row->nomor_peminjaman == '') {
							$ref_peminjaman = '-';
						} else {
							$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$row->kode_pengajuan_peminjaman.'">'.$row->nomor_peminjaman.'</b>';
						}

						$status        = Modules::run('ebmn/ebmn/get_status_pemeliharaan', $row->pengajuan_status);
						$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
						$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);

						$this->db->select("*");
						$this->db->from("z_spj_non");
						$this->db->where("deleted", 0);
						$this->db->where("id", $row->ref_nonperjadin_id);
						$cek_spj = $this->db->get()->row();
						?>
						<div class="card card-border-hover fs14 mb-2" style="overflow:auto;">
							<div class="card-body p-2">
								<div class="row">
									<div class="col-sm-12 mb-0">
										<table class="table table-sm m-0">
											<tr class="fw800">
												<td class="tvalign tborder">Nama</td>
												<td class="tvalign tborder">NIP</td>
												<td class="tvalign tborder">Jabatan</td>
												<td class="tvalign tborder">Referensi Peminjaman</td>
												<td class="tvalign tborder" align="center">Metode Perbaikan</td>
											</tr>
											<tr>
												<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
												<td class="tvalign"><?=$row->pegawai_nip?></td>
												<td class="tvalign"><?=$row->pegawai_jabatan?></td>
												<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
												<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12 accordian-body" id="tr-<?=$row->id?>" data-parent="#verifikasi-content">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="10" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
											</tr>
											<tr>
												<th>Gambar</th>
												<th>Kode</th>
												<th>NUP</th>
												<th>Nama Unit</th>
												<th>Merek</th>
												<th>Tahun Perolehan</th>
												<th>Tanggal Pengajuan</th>
												<th>Tanggal Rencana Penyerahan</th>
												<th>Perkiraan Biaya</th>
												<th>Status</th>
											</tr>
											<tr>
												<td width="1%" class="tvalign open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
													<?php
													if ($aset_image) {
														?>
														<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
														<?php
													} else {
														?>
														<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
														<?php
													}
													?>
												</td>
												<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
												<td width="2%" class="tvalign"><?=$aset->nup?></td>
												<td width="20%" class="tvalign"><?=$aset->nama_barang?></td>
												<td width="25%" class="tvalign"><?=$aset->merk?></td>
												<td width="10%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
												<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengajuan)?></td>
												<td width="10%" class="tvalign" align="center"><?php if ($row->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($row->tanggal_penyerahan); } ?></td>
												<td width="10%" class="tvalign" align="center"><?php if ($row->perkiraan_biaya == '') { echo '-'; } else { echo $row->perkiraan_biaya; } ?></td>
												<td width="10%" class="tvalign" align="center"><?=$status?></td>
											</tr>
										</table>
										<div class="form-group row mb-0">
											<div class="col-sm-6">
												<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
													<label>Keterangan : </label>
													<?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?>
												</div>
											</div>
											<div class="col-sm-6">
												<?php
												if ($cek_spj) {
													?>
													<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($cek_spj->id)?>" class="btn btn-success btn-sm float-right my-2 fw800" id="<?=$row->kode_pengajuan?>" target="_blank">Lihat SPJ</a>
													<?php
												} else {
													?>
													<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin/?pemeliharaan_kode=<?=$row->kode_pengajuan?>" class="btn btn-secondary btn-sm float-right my-2 fw800" id="<?=$row->kode_pengajuan?>" style="border-color: #f96d01;background: #f96d01;color: white;" target="_blank">Ajukan SPJ</a>
													<?php
												}
												?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
				}
				else
				{
					?>
					<div class="card card-shadow-none mb-1">
						<div class="card-body p-0">
							<div class="row">
								<div class="col-sm-12">
									<h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Data pengajuan tidak tersedia</h5>
								</div>
							</div>
						</div>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$('body').on('click', '.detail-surat-peminjaman', function() {
			var kode_pengajuan = $(this).attr("id");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(kode_pengajuan)+'/'+btoa('ALL');
			window.open(url, '_blank');
		});

		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>