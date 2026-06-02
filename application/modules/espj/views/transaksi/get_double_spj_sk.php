<style type="text/css">
	.badge-default {
		color: #3f51b5;
		background-color: #ffffff;
	}
</style>
<div class="modal fade ffRoboto" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2">
				<table class="table table-sm table-bordered fs14 mb-0" id="datatable" width="100%">
					<thead>
						<tr style="background: aliceblue;">
							<td align="center" class="tvalign">No.</td>
							<td align="center" class="tvalign">Nomor SK</td>
							<td align="center" class="tvalign">Periode Pembayaran</td>
							<td align="center" class="tvalign">Tarif PPh</td>
                            <td align="center" class="tvalign">Jabatan</td>
                            <td align="center" class="tvalign">Jumlah Bulan</td>
                            <td align="center" class="tvalign">Honor Perbulan</td>
                            <td align="center" class="tvalign">Jumlah Kotor</td>
                            <td align="center" class="tvalign">PPh21</td>
                            <td align="center" class="tvalign">Jumlah Bersih</td>
							<td align="center" class="tvalign">Status Pengajuan</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($result as $row) 
						{
							if ($row->status_spj == '1') 
							{
								$status_spj       = 'Menunggu Persetujuan PPK';
							}
							else if ($row->status_spj == '2') 
							{
								$status_spj       = 'Diterima PPK';
							}
							else if ($row->status_spj == '3') 
							{
								$status_spj       = 'Menunggu Persetujuan Bendahara';
							}
							else if ($row->status_spj == '4') 
							{
								$status_spj       = 'Dikembalikan PPK';
							}
							else if ($row->status_spj == '5') 
							{
								$status_spj       = 'Proses Pembayaran';
							}
							else if ($row->status_spj == '6') 
							{
								$status_spj       = 'Telah Dibayar';
							}
							else if ($row->status_spj == '7') 
							{
								$status_spj       = 'Dikembalikan Bendahara';
							}
							else 
							{
								$status_spj       = 'Belum Diajukan';
							}
							?>
							<tr>
								<td align="center" width="1%" class="tvalign"><?=$no++?></td>
								<td width="10%" class="tvalign"><a href="<?=site_url()?>espj/transaksi/pengajuan_sk_review/<?=base64_encode($row->spj_sk_id)?>" target="_blank" class="fw600 text-success" title="Buka SPJ"><?=$row->nomor_sk?></a> <?php if ($row->ttd == 1 && $row->ttd_img != '') { echo '<i class="fas fa-signature fw800 fs16 ml-1" title="Sudah Tanda Tangan" style="color: #ffc107;"></i>'; } ?></td>
								<td class="tvalign"><?=getRangeBulanTahun($row->periode_awal, $row->periode_akhir)?></td>
                                <td align="center" width="8%" class="tvalign"><?=$row->tarif_pph21 * 1?>%</td>
                                <td align="center" width="8%" class="tvalign"><?=$row->sk_jabatan_nama?></td>
                                <td align="center" width="8%" class="tvalign"><?=rupiah2($row->jangka_waktu)?></td>
                                <td align="right" width="8%" class="tvalign"><?=rupiah2($row->tarif_honor)?></td>
                                <td align="right" width="8%" class="tvalign"><?=rupiah2($row->total_kotor)?></td>
                                <td align="right" width="8%" class="tvalign"><?=rupiah2($row->total_pph21)?></td>
                                <td align="right" width="8%" class="tvalign"><?=rupiah2($row->total_bersih)?></td>
								<td align="center" class="tvalign"><?=$status_spj?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-12 pl-1">
							<button type="button" class="btn btn-sm btn-block btn-default" data-dismiss="modal">Tutup</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
		});
	});
</script>