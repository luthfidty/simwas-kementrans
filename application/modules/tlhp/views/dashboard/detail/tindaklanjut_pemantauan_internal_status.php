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
</style>
<?php
function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-lg-12 col-sm-12" style="overflow: auto;">
						<?php
						if ($tindaklanjut)
						{
							?>
							<table class="table table-bordered table-sm" id="datatable-pemantauan" style="font-size: 14px;">
								<thead>
									<tr>
										<th>No</th>
										<th>LHP</th>
										<th>Satuan Kerja</th>
										<th>Temuan & Rekomendasi</th>
										<th>Tanggal TL</th>
										<th>Deskripsi TL</th>
										<th>Nilai TL</th>
										<th>Status TL</th>
										<th>Status Rekomendasi</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_tindaklanjut = 1;
									$t_nilai_rekomendasi = 0;
									$t_nilai_tl = 0;
									foreach ($tindaklanjut as $row_tindaklanjut)
									{
                    if ($row_tindaklanjut->status == 0) {
            					$status_tl = 'Draft';
            					$status_tl_color = 'secondary';
            				} else if ($row_tindaklanjut->status == 1) {
            					$status_tl = 'Diajukan Ke APIP';
            					$status_tl_color = 'warning';
            				} else if ($row_tindaklanjut->status == 2) {
            					$status_tl = 'Verifikasi Oleh APIP';
            					$status_tl_color = 'success';
            				} else if ($row_tindaklanjut->status == 3) {
            					$status_tl = 'Dikembalikan Oleh APIP';
            					$status_tl_color = 'danger';
            				} else if ($row_tindaklanjut->status == 4) {
            					$status_tl = 'Telah Ditetapkan Status TL';
            					$status_tl_color = 'success';
            				} else if ($row_tindaklanjut->status == 5) {
            					$status_tl = 'Proses Pengajuan Selesai';
            					$status_tl_color = 'success';
            				} else {
            					$status_tl = 'Draft';
            					$status_tl_color = 'secondary';
            				}

										if($row_tindaklanjut->status_rekomendasi == 1){
	                    $status = "Sesuai";
	                    $background = "#28a745";
	                  }else if($row_tindaklanjut->status_rekomendasi == 2){
	                    $status = "Belum Sesuai";
	                    $background = "#dc3545";
	                  }else if($row_tindaklanjut->status_rekomendasi == 3){
	                    $status = "Belum Ditindaklanjuti";
	                    $background = "#808080";
	                  }else if($row_tindaklanjut->status_rekomendasi == 4){
	                    $status = "Tidak Dapat Ditindaklanjuti";
	                    $background = "#17a2b8";
	                  }else{
	                    $status = "Belum Ditindaklanjuti";
	                    $background = "#808080";
	                  }

										$t_nilai_tl += $row_tindaklanjut->nilai * 1;
										$t_nilai_rekomendasi += $row_tindaklanjut->rekomendasi_nilai * 1;
										?>
										<tr>
											<td width="1%" align="center"><?=$no_tindaklanjut++?>.</td>
											<td>
                        <?=$row_tindaklanjut->tahun_audit?>
                        <br>
                        <b class="fcgreen"><?=$row_tindaklanjut->lhp_nomor?></b>
                        <br>
                        <?=$row_tindaklanjut->lhp_judul?>
                      </td>
                      <td>
  											<b><?=$row_tindaklanjut->eselon_nama?></b>
  											<br>
  											<br>
  											<?=$row_tindaklanjut->satker_nama?>
  										</td>
											<td>
                        <b>Judul Temuan :</b>
                        <br>
                        <?=strip_tags($row_tindaklanjut->judul_temuan)?>
                        <br>
                        <br>
                        <b>Uraian Rekomendasi :</b>
                        <br>
                        <?=strip_tags($row_tindaklanjut->rekomendasi_deskripsi)?>
                      </td>
											<td><?=tanggal($row_tindaklanjut->tanggal)?></td>
											<td title="<?=strip_tags($row_tindaklanjut->deskripsi)?>"><?=strip_tags($row_tindaklanjut->deskripsi)?></td>
											<td align="right"><b style="color: green;"><?=$row_tindaklanjut->currency?></b> <?=rupiah($row_tindaklanjut->nilai)?></td>
											<td align="center">
												<span class="badge badge-<?=$status_tl_color?>"><?=$status_tl?></span>
											</td>
											<td align="center" class="fcwhite fw800" style="background: <?=$background?>;">
	                      <?=$status?>
	                    </td>
											<td align="center"><a href="<?=site_url()?>tlhp/internal/lhp_detail/<?=base64_encode($row_tindaklanjut->internal_tlhp_id)?>/<?=base64_encode($row_tindaklanjut->internal_tlhp_rekomendasi_id)?>" class="btn bg-gradient-warning btn-xs" title="Rincian Data" target="_blank">Detail <i class="fa fa-arrow-right"></i></a></td>
										</tr>
										<?php
									}
									?>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="5" align="center">Total</td>
										<td>&nbsp;</td>
										<td align="right"><?=rupiah($t_nilai_tl)?></td>
										<td colspan="3">&nbsp;</td>
									</tr>
								</tfoot>
							</table>
							<?php
						}
						else
						{
							?>
							<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<p style="margin: 0;"><i class="icon fas fa-info"></i> Data tidak tersedia</p>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

		oTable = $("#datatable-pemantauan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"pageLength" : 100,
			"buttons": [
			'colvis',
			],
		});
	});
</script>
