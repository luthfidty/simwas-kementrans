<?php 
$list_tahun_modal = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="myForm" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12" style="overflow: auto;">
						<table class="table table-striped table-sm" id="datatable_realisasi" style="font-size: 14px;">
							<thead>
								<tr class="tb-header-bg">
									<th>#</th>
									<th>No</th>
									<th>Tahun</th>
									<th>Periode</th>
									<th>Unit Kerja</th>
									<th>Bidang</th>
									<th>Indikator PK</th>
									<th>Risiko Kejadian</th>
									<th>Rincian Output</th>
									<th>Sub Detail RO</th>
									<th>Rincian Tahapan</th>
									<th>Anggaran</th>
									<th>Surat Tugas</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_anggaran = 0;
								foreach ($result as $row) 
								{
									$t_anggaran += $row->anggaran_nominal * 1;
									$this->db->select("a.*, b.nomor as nomot_st");
									$this->db->from("z_audit_internal a");
									$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
									$this->db->where("a.kode",$row->kode);
									$this->db->where("a.deleted",0);
									$surat_tugas = $this->db->get()->result();
									?>
									<tr>
										<td width="1%" align="center"><input type="radio" class="radio" name="kode" value="<?=$row->id?>"></td>
										<td width="1%" align="center"><?=$no++?>.</td>
										<td><?=$row->tahun?></td>
										<td><?=tanggal($row->start_date)?> s.d. <?=tanggal($row->end_date)?></td>
										<td><?=$row->unit_kerja?></td>
										<td><?=$row->unit_bidang?></td>
										<td><?=$row->indikator_pk?></td>
										<td><?=$row->risiko_kejadian?></td>
										<td><?=$row->rincian_output?></td>
										<td><?=$row->sub_detail_ro?></td>
										<td><?=$row->rincian_tahapan?></td>
										<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
										<td>
											<?php
											if ($surat_tugas) 
											{
												foreach ($surat_tugas as $row_st) 
												{
													$link = site_url().'audit/manajemen/pelaksanaan_surat_tugas/'.base64_encode($row_st->id);
													echo "<a href='".$link."' target='_blank' style='color:green;font-weight:800;'>".$row_st->nomot_st."</a><br>";
												}
											}
											else
											{
												?>
												<span class="badge badge-warning">Belum Ada</span>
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
								<tr class="tb-header-bg">
									<td colspan="11" align="center">Total Rencana Anggaran</td>
									<td align="right"><?=rupiah($t_anggaran)?></td>
									<td>&nbsp;</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" name="internal_plan_id" id="internal_plan_id" value="" required="">
							<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>

						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('#myForm input').on('change', function() {
			var internal_plan_id = $('input[name=kode]:checked', '#myForm').val();
			if (internal_plan_id != '') 
			{
				$("#internal_plan_id").val(internal_plan_id);
			}
			else
			{
				$("#internal_plan_id").val('');
			}
		});

		oTable = $("#datatable_realisasi").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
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