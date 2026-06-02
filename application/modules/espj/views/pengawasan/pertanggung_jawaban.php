<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
	.cpointer {
		cursor: pointer;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';">
								<?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?>
								<!-- <a target="_blank" href="<?=site_url()?>espj/laporan/rekap_perjadin_pegawai_excel/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode('ALL')?>/<?=base64_encode('ALL')?>/<?=base64_encode('ALL')?>/<?=base64_encode('ALL')?>/<?=base64_encode('ALL')?>" class="float-right btn btn-xs btn-default">Export Excel <i class="ion-ios-printer-outline"></i></a> -->
							</h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm fs14">
							<thead class="fw800">
								<tr>
									<td class="tvalign" rowspan="2" align="center" widtd="1%">No</td>
									<td class="tvalign" rowspan="2" align="center">Nomor ST</td>
									<td class="tvalign" rowspan="2" align="center">Judul Penugasan</td>
									<td class="tvalign" rowspan="2" align="center" width="10%">Waktu Penugasan</td>
									<td class="tvalign" rowspan="2" align="center" width="5%">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no            = 1;
								$ttransportasi = 0;
								$tuangharian   = 0;
								$tpenginapan   = 0;
								$trepresentasi = 0;
								$tuangmuka     = 0;
								$ttotal        = 0;
								foreach ($result as $row)
								{
									$biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '1');
									$uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '2');
									$biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '3');
									$uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '4');
									// $uang_muka          = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($row->id, 'ALL', '5');
									$lokasi    			    = $this->spj_model->get_lokasi($row->id);

									$biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

									if ($biaya_total > 0)
									{
										$ttransportasi += $biaya_transportasi->jumlah;
										$tuangharian   += $uang_harian->jumlah;
										$tpenginapan   += $biaya_penginapan->jumlah;
										$trepresentasi += $uang_representasi->jumlah;
										$tuangmuka     += $uang_muka->jumlah;
										$ttotal        += $biaya_total;
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td><?=$row->nomor_st?></td>
											<td title="<?=$row->judul?>"><?=$row->judul?></td>
											<td>
                                                <?php
												if ($row->start_date == $row->end_date)
												{
													echo tanggal2($row->start_date);
												}
												else
												{
													echo tanggal2($row->start_date).' s.d '.tanggal2($row->end_date);
												}
												?>    
                                            </td>
											<td align="center">
                                                <a class="btn btn-sm btn-default" href="<?=site_url().'espj/transaksi/pengajuan_review/'.base64_encode($row->id).'/'.base64_encode($row->spj_id)?>" target="_blank" title="Lihat Rincian"><i class="fa fa-search"></i></a>
												<a href="<?=site_url()?>espj/transaksi/download_lampiran_all_zip/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>" target="_blank" class="btn btn-sm btn-danger" title="Download Semua Lampiran"><i class="fa fa-download"></i></a>
                                            </td>
										</tr>
										<?php
									}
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
			"buttons": [
				'colvis',
				'copyHtml5',
				],
			"iDisplayLength": 50
		});

		$('.open-detail').on('click', function() {
			var exId        = $(this).attr("id");
			var internal_id = exId.split(":")[0];
			var spj_id      = exId.split(":")[1];
			var pegawai_id  = '<?=$pegawai_id?>';
			$.ajax({
				url: '<?php echo site_url();?>espj/laporan/rekap_perjadin_pegawai_detail/'+btoa(internal_id)+'/'+btoa(spj_id)+'/'+btoa(pegawai_id),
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
