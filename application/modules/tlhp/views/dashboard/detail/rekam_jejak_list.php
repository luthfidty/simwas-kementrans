<table class="table table-sm table-bordered" id="dataTables">
	<thead style="background: #323d90;color: white;">
		<tr>
			<td align="center" class="tvalign" width="1%">No</td>
			<td align="center" class="tvalign" width="7%">Tahun Audit</td>
			<td align="center" class="tvalign" width="10%">Judul LHP</td>
			<td align="center" class="tvalign" width="20%">Judul Temuan</td>
			<td align="center" class="tvalign" width="20%">Uraian Rekomendasi</td>
			<td align="center" class="tvalign" width="5%">Status Rekomendasi</td>
			<td align="center" class="tvalign" width="5%">Kategori</td>
			<td align="center" class="tvalign" width="35%">Keterangan</td>
		</tr>
	</thead>
	<tbody>
		<?php
		$no = 1;
		$nama_terlibat = '';
		$nama_instansi = '';
		$lhp_tahun 	   = '';
		$lhp_judul 	   = '';
		for ($i=0; $i < COUNT($data); $i++) { 

			if ($data[$i]['instansi_penerbit'] == 'APIP') {
				if($data[$i]['rekomendasi_status'] == 1){
					$status = "Sesuai";
					$background = "#28a745";
				}else if($data[$i]['rekomendasi_status'] == 2){
					$status = "Belum Sesuai";
					$background = "#dc3545";
				}else if($data[$i]['rekomendasi_status'] == 3){
					$status = "Belum Ditindaklanjuti";
					$background = "#808080";
				}else if($data[$i]['rekomendasi_status'] == 4){
					$status = "Tidak Dapat Ditindak Lanjuti";
					$background = "#17a2b8";
				}else{
					$status = "Belum Ditindaklanjuti";
					$background = "#808080";
				}
			} else {
				if($data[$i]['rekomendasi_status'] == 1){
					$status = "On Progress";
					$background = "#efb300";
				}else if($data[$i]['rekomendasi_status'] == 2){
					$status = "Belum Sesuai";
					$background = "#dc3545";
				}else if($data[$i]['rekomendasi_status'] == 3){
					$status = "Tidak Dapat Ditindak Lanjuti";
					$background = "#17a2b8";
				}else if($data[$i]['rekomendasi_status'] == 4){
					$status = "Sudah Sesuai";
					$background = "#28a745";
				}else{
					$status = "Belum Ditindaklanjuti";
					$background = "#808080";
				}
			}

			if ($nama_terlibat != $data[$i]['nama']) {
				?>
				<tr style="background: #d8f1ff;">
					<td align="center"><?=$no++?>.</td>
					<td colspan="7" class="fw800">
						<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
						<?=$data[$i]['nama']?> 
						<?php if ($data[$i]['jabatan'] != '') { echo ' - '.$data[$i]['jabatan']; } ?>
						<?php 
						if ($data[$i]['kksa_tanggal_awal'] != '' && $data[$i]['kksa_tanggal_akhir'] != '') { 
							echo ' ('.tanggal2($data[$i]['kksa_tanggal_awal']).' s.d. '.tanggal2($data[$i]['kksa_tanggal_akhir']).')'; 
						} else if ($data[$i]['kksa_tanggal_awal'] != '' && $data[$i]['kksa_tanggal_akhir'] == '') {
							echo ' ('.tanggal2($data[$i]['kksa_tanggal_awal']).')'; 
						} else if ($data[$i]['kksa_tanggal_awal'] == '' && $data[$i]['kksa_tanggal_akhir'] != '') {
							echo ' ('.tanggal2($data[$i]['kksa_tanggal_akhir']).')'; 
						}
						?>
					</td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
				</tr>
				<?php
			}
			if ($nama_instansi != $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit']) {
				if ($data[$i]['instansi_penerbit'] == 'BPK') {
					$penerbit = $data[$i]['instansi_penerbit'].' - BADAN PEMERIKSA KEUANGAN';
				} else if ($data[$i]['instansi_penerbit'] == 'APIP') {
					$penerbit = $data[$i]['instansi_penerbit'].' - KEMENTERIAN KOMUNIKASI & INFORMATIKA';
				} else if ($data[$i]['instansi_penerbit'] == 'BPKP') {
					$penerbit = $data[$i]['instansi_penerbit'].' - BADAN PENGAWASAN KUANGAN & PEMBANGUNAN';
				} else if ($data[$i]['instansi_penerbit'] == 'KEMENKEU') {
					$penerbit = $data[$i]['instansi_penerbit'].' - KEMENTERIAN KEUANGAN';
				} else {
					$penerbit = ' - ';
				}
				?>
				<tr style="background: beige;">
					<td align="center" class="fw800" colspan="8">TEMUAN <?=$penerbit?></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
					<td class="d-none"></td>
				</tr>
				<?php
			}
			?>
			<tr class="open-detail" id="<?=$data[$i]['lhp_id']?>:<?=$data[$i]['rekomendasi_id']?>:<?=$data[$i]['instansi_penerbit']?>">
				<td align="center"></td>
				<td><?php if ($lhp_tahun != $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit'].'|'.$data[$i]['lhp_id'].'|'.$data[$i]['tahun_audit']) { echo $data[$i]['tahun_audit']; } ?></td>
				<td><?php if ($lhp_judul != $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit'].'|'.$data[$i]['lhp_id'].'|'.$data[$i]['lhp_judul'].'|'.$data[$i]['tahun_audit']) { echo $data[$i]['lhp_judul']; } ?></td>
				<td><?=$data[$i]['temuan_deskripsi']?></td>
				<td><?=$data[$i]['rekomendasi_deskripsi']?></td>
				<td align="center" class="fw800 text-white" style="background: <?=$background?>;">
					<?=$status?>
				</td>
				<td><?=$data[$i]['kksa_kategori']?></td>
				<td><?=$data[$i]['kksa_deskripsi']?></td>
			</tr>
			<?php
			$nama_terlibat = $data[$i]['nama'];
			$nama_instansi = $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit'];
			// $lhp_tahun 	   = $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit'].'|'.$data[$i]['lhp_id'].'|'.$data[$i]['tahun_audit'];
			// $lhp_judul 	   = $data[$i]['nama'].'|'.$data[$i]['instansi_penerbit'].'|'.$data[$i]['lhp_id'].'|'.$data[$i]['lhp_judul'].'|'.$data[$i]['tahun_audit'];
		}
		?>
	</tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTables").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": false,
			"info": false,
		});
	});

	$('.open-detail').dblclick(function(){
		var ex = $(this).attr('id').split(':');
		var instansi = ex[2];
		if (instansi == 'APIP') {
			window.open('<?=site_url()?>tlhp/internal/lhp_detail/'+btoa(ex[0])+'/'+btoa(ex[1]), '_blank');
		} else {
			window.open('<?=site_url()?>tlhp/eksternal/tindaklanjut/'+btoa(ex[1]), '_blank');
		}
	})
</script>