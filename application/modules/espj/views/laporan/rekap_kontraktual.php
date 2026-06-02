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
                        <div class="card-tools">
							<a class="btn btn-sm btn-success" href="<?=site_url()?>espj/transaksi/pengajuan_kontraktual"><i class="fa fa-plus mr-1"></i> Formulir Kontraktual</a>
						</div>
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
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-1">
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
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?> <?php if ($result) { ?> 
								<!-- <button type="button" id="export-excel" class="btn btn-xs btn-default float-right"><i class="fa fa-file-excel-o"></i> Export Excel</button> <?php } ?> -->
							</h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
								<tr>
									<td align="center" class="tvalign" rowspan="2" width="1%">No</td>
									<td align="center" class="tvalign" rowspan="2">Jenis Belanja</td>
									<td align="center" class="tvalign" rowspan="2">Program (MAK)</td>
									<td align="center" class="tvalign" rowspan="2">Uraian Kontrak</td>
									<td align="center" class="tvalign" rowspan="2">Penyedia</td>
									<td align="center" class="tvalign" colspan="6">SPK</td>
									<td align="center" class="tvalign" colspan="2">BAST</td>
									<td align="center" class="tvalign" colspan="2">Pembayaran</td>
									<td align="center" class="tvalign" rowspan="2" width="1%">Aksi</td>
								</tr>
								<tr>
									<td align="center" class="tvalign">No Kontrak</td>
									<td align="center" class="tvalign">Tanggal Kontrak</td>
									<td align="center" class="tvalign">Nilai Kontrak</td>
									<td align="center" class="tvalign">Jangka Waktu</td>
									<td align="center" class="tvalign">Tanggal Mulai</td>
									<td align="center" class="tvalign">Tanggal Selesai</td>
									<td align="center" class="tvalign">No BAST</td>
									<td align="center" class="tvalign">Tanggal BAST</td>
                                    <td align="center" class="tvalign">Nilai</td>
									<td align="center" class="tvalign">Tanggal SPM</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                $no = 1;
                                foreach ($result as $row) {
		                            $bast = $this->spj_kontraktual_model->get_detail_kontraktual_spj($row->id, 'BAST/BAPP');
                                    $spm  = $this->spm_model->get_list('KONTRAKTUAL', $row->id);
                                    ?>
                                    <tr>
                                        <td align="center"><?=$no++?>.</td>
                                        <td><?=$row->jenis_belanja?></td>
                                        <td><?=$row->mak?></td>
                                        <td><?=$row->uraian_kontrak?></td>
                                        <td><?=$row->supplier_nama?></td>
                                        <td><?=$row->nomor_kontrak?></td>
                                        <td><?=tanggal2($row->tanggal_kontrak)?></td>
                                        <td align="right"><?=rupiah2($row->nilai_kontrak)?></td>
                                        <td><?=$row->jangka_waktu?> Hari</td>
                                        <td><?=tanggal2($row->tanggal_mulai_kontrak)?></td>
                                        <td><?=tanggal2($row->tanggal_selesai_kontrak)?></td>
                                        <td>
                                            <?php
                                            if ($bast) {
                                                foreach ($bast as $row_bast) {
                                                    echo $row_bast->nomor.'<br>';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($bast) {
                                                foreach ($bast as $row_bast) {
                                                    echo tanggal2($row_bast->tanggal).'<br>';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td align="right">
                                            <?php
                                            if ($spm) {
                                                foreach ($spm as $row_spm) {
                                                    echo rupiah2($row_spm->nominal).'<br>';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                        <?php
                                            if ($spm) {
                                                foreach ($spm as $row_spm) {
                                                    echo tanggal2($row_spm->tanggal).'<br>';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td align="center">
                                            <a target="_blank" class="btn btn-sm btn-default" href="<?=site_url()?>espj/transaksi/pengajuan_kontraktual_review/<?=base64_encode($row->id)?>" title="Rincian Kontraktual"><i class="fa fa-search"></i></a>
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

		$('#export-excel').on('click', function() {
			var tanggal_awal  = $(".tanggal_awal").val();
			var tanggal_akhir = $(".tanggal_akhir").val();
			var pelaksana_id  = $("#pelaksana_id").val();
			var supplier_id   = $("#supplier_id").val();
			window.open("<?php echo site_url();?>espj/laporan/rekap_nonperjadin_excel/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(supplier_id), "_blank");
		});
	});
</script>
