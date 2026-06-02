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
	.morecontent span {
	    display: none;
	}
	.morelink {
	    display: block;
	}
	.moretemuancontent span {
	    display: none;
	}
	.moretemuanlink {
	    display: block;
	}
	.morerekomendasicontent span {
	    display: none;
	}
	.morerekomendasilink {
	    display: block;
	}
	.dnone {
		display: none;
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
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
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
							<table class="table table-bordered table-sm fs14" id="datatable-pemantauan">
								<thead>
									<tr>
										<th>No</th>
										<th>Satuan Kerja</th>
										<th>LHP/Temuan/Rekomendasi</th>
										<th>Tindak Lanjut</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_tindaklanjut = 1;
									$t_nilai_rekomendasi = 0;
									$t_nilai_tl = 0;
									foreach ($tindaklanjut as $row_tindaklanjut)
									{
										$t_nilai_tl += $row_tindaklanjut->nilai * 1;
										$t_nilai_rekomendasi += $row_tindaklanjut->rekomendasi_nilai * 1;
										?>
										<tr>
											<td width="1%" align="center"><?=$no_tindaklanjut++?></td>
											<td><?=$row_tindaklanjut->eselon1_kode?> - <?=$row_tindaklanjut->obrik?></td>
											<td width="40%">
												<b class="fcgreen"><?=$row_tindaklanjut->lhp_judul?></b>
												<br>
												<br>
												Temuan : <?=strip_tags($row_tindaklanjut->temuan_deskripsi)?>
												<br>
												<br>
												<div class="morerekomendasi">
													Rekomendasi : <?=strip_tags($row_tindaklanjut->rekomendasi_deskripsi)?>
												</div>
												<br>
												Nilai Rekomendasi : <?=rupiah($row_tindaklanjut->rekomendasi_nilai)?>
											</td>
											<td width="40%" title="<?=strip_tags($row_tindaklanjut->deskripsi)?>">
												<?=tanggal($row_tindaklanjut->tanggal)?> - <span class="badge badge-<?=$row_tindaklanjut->class_label?>"><?=$row_tindaklanjut->status_label?></span>
												<br>
												<br>
												<?php
												if (trim($row_tindaklanjut->deskripsi) != '')
												{
													?>
													<div class="more">Uraian TL : <?=strip_tags($row_tindaklanjut->deskripsi)?></div>
													<br>
													<?php
												}
												else
												{
													?>
													<div class="more">Uraian Renaksi : <?=strip_tags($row_tindaklanjut->rencana_aksi)?></div>
													<br>
													<?php
												}
												?>
												Nilai Tindak Lanjut : <?=rupiah($row_tindaklanjut->nilai)?>
											</td>
										</tr>
										<tr>
											<td align="center" colspan="4">
												<a href="<?=site_url()?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row_tindaklanjut->rekomendasi_satker_id)?>/?tabs=<?=$row_tindaklanjut->id?>" class="btn btn-default btn-sm btn-block" title="Rincian Data" target="_blank">Detail <i class="fa fa-arrow-right"></i></a>
											</td>
											<td class="dnone"></td>
											<td class="dnone"></td>
											<td class="dnone"></td>
										</tr>
										<?php
									}
									?>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="2" align="center">Total</td>
										<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
										<td align="right"><?=rupiah($t_nilai_tl)?></td>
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
			"responsive": false,
			"autoWidth": false,
			"ordering": false,
			"fixedHeader": true,
			"pageLength" : 100,
			"info": false,
			"buttons": [
			// 'copyHtml5',
			'excelHtml5',
			'colvis',
			],
		});

		var showCharTemuan = 160;  // How many characters are shown by default
		var showCharTL 		 = 350;  // How many characters are shown by default
    var ellipsestext   = "";
    var moretext       = "Tampil Lebih Banyak";
    var lesstext       = "Tampil Lebih Sedikit";

    $('.more').each(function() {
        var content = $(this).html();
        if(content.length > showCharTL) {
            var c = content.substr(0, showCharTL);
            var h = content.substr(showCharTL, content.length - showCharTL);
            var html = c + '<span class="moreellipses">...' + ellipsestext+ '&nbsp;</span><span class="morecontent"><span class="isicontent">' + h + '</span><br><a href="" class="morelink">' + moretext + '</a></span>';
            $(this).html(html);
        }
    });

		$('.morerekomendasi').each(function() {
        var content = $(this).html();
        if(content.length > showCharTemuan) {
            var c = content.substr(0, showCharTemuan);
            var h = content.substr(showCharTemuan, content.length - showCharTemuan);
            var html = c + '<span class="morerekomendasiellipses">...' + ellipsestext+ '&nbsp;</span><span class="morerekomendasicontent"><span class="isicontentrekomendasi">' + h + '</span><br><a href="" class="morerekomendasilink">' + moretext + '</a></span>';
            $(this).html(html);
        }
    });

    $(".morelink").click(function(){
        if($(this).hasClass("less")) {
            $(this).removeClass("less");
            $(this).html(moretext);
        } else {
            $(this).addClass("less");
            $(this).html(lesstext);
        }
        $(this).parent().prev().toggle();
        $(this).parent().find('.isicontent').toggle();
        return false;
    });

		$(".morerekomendasilink").click(function(){
        if($(this).hasClass("less")) {
            $(this).removeClass("less");
            $(this).html(moretext);
        } else {
            $(this).addClass("less");
            $(this).html(lesstext);
        }
        $(this).parent().prev().toggle();
        $(this).parent().find('.isicontentrekomendasi').toggle();
        return false;
    });
	});
</script>
