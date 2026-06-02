<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-2">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body">
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Tahun</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-primary btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
					</div>
				</div>
			</div>
			<div class="col-sm-10">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<?php
							if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) {
								?>
								<button type="button" class="btn btn-success btn-sm action-manage" title="Tambah SK"><i class="fa fa-plus"></i> Tambah SK Baru</button>
								<?php
							}
							?>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Tanggal SK</th>
									<th>Nomor SK</th>
									<th>Uraian SK</th>
									<th width="5%">Jumlah Pegawai</th>
									<th width="10%">Periode SK</th>
									<th>Total Kotor</th>
									<th>Total PPh 21</th>
									<th>Total Bersih</th>
									<th>Status</th>
									<th width="1%">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) 
								{
		                            $pelaksana     = $this->spj_sk_master_model->get_pelaksana_list($row->id);
		                            $sumary_kotor  = $this->spj_sk_master_model->get_summary($row->id, 'total_kotor');
		                            $sumary_pph21  = $this->spj_sk_master_model->get_summary($row->id, 'total_pph21');
		                            $sumary_bersih = $this->spj_sk_master_model->get_summary($row->id, 'total_bersih');
									?>
									<tr>
                                        <td align="center"><?=$no++?></td>
                                        <td><?=tanggal2($row->tanggal)?></td>
                                        <td><?=$row->nomor?></td>
                                        <td><?=$row->uraian?></td>
                                        <td align="center"><?=COUNT($pelaksana)?></td>
                                        <td><?=date('M', strtotime($row->periode_awal))?> s.d. <?=date('M', strtotime($row->periode_akhir))?> <?=$row->periode_tahun?></td>
                                        <td align="right"><?=rupiah2($sumary_kotor->total)?></td>
                                        <td align="right"><?=rupiah2($sumary_pph21->total)?></td>
                                        <td align="right"><?=rupiah2($sumary_bersih->total)?></td>
                                        <td></td>
                                        <td align="center">
                                            <a href="<?=site_url()?>espj/admin/master_sk_detail/<?=base64_encode($row->id)?>" target="_blank" class="btn btn-xs btn-default" title="Ubah SK"><i class="fa fa-search"></i></a>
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

		$('.select2').select2();

        $('.action-manage').bind('click', function(e) {
			e.preventDefault();
            window.location.href = "<?php echo site_url();?>espj/admin/master_sk_add";
		});
	});
</script>