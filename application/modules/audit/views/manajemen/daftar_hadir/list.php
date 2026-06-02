<div class="row">
	<div class="col-sm-12">
		<?php
		if ($result) {
			echo '<table class="table table-list table-hover mb-0 mt-2 list-content-st">';
			foreach ($result as $row) {
                if ($row->kategori_kegiatan == '1') {
                    $kategori = 'Kegiatan Offline';
                } else if ($row->kategori_kegiatan == '2') {
                    $kategori = 'Kegiatan Online';
                } else {
                    $kategori = 'Kegiatan Hybrid (Online dan Offline)';
                }

                $surat_tugas       = $this->audit_internal_surat_tugas_model->get_surat_tugas_header($row->internal_id);
                $lampiran_vb       = $this->daftar_hadir_lampiran_model->get_list($row->id, 'VIRTUAL BACKGROUND');
                $lampiran_materi   = $this->daftar_hadir_lampiran_model->get_list($row->id, 'MATERI');
				?>
				<tr class="cpointer box-border-st open-tab-st header-st-<?=$row->id?>" id="<?=$row->id?>">
					<td width="15%"><div class="fw800"><?php if ($row->tim_kerja == '') { echo $row->satuan_kerja; } else { echo $row->tim_kerja; }?></div></td>
					<td>
						<span class="badge badge-default mr-2 my-1">
							<i class="ion-android-pin"></i> <?=$row->provinsi?><?php if ($row->kabkota != '') { echo ", ".$row->kabkota; } ?>
						</span>
						<span class="badge badge-default mr-2 my-1"><?=$kategori?></span>
						<?php
						$jenis_kegiatan = '';
						if (isset($row->kategori) && $row->kategori !== '') {
							if ($row->kategori == '1') {
								$jenis_kegiatan = 'Penugasan';
							} else if ($row->kategori == '2') {
								$jenis_kegiatan = 'Pengawasan';
							} else if ($row->kategori == '3') {
								$jenis_kegiatan = 'Lembur';
							} else if ($row->kategori == '4') {
								$jenis_kegiatan = 'RDK';
							}
						}
						if ($jenis_kegiatan != '') {
							echo '<span class="badge badge-default mr-2 my-1">'.$jenis_kegiatan.'</span>';
						}
						?>
						<?php if ($row->tanda_terima == '1') { echo "<span class='badge badge-default mr-2 my-1'>Seminar Kit</span>"; } ?>
						<?php if ($row->judul != '') { echo "<span class='fw400'>".$row->judul."</span>"; } else { if (trim($row->tugas) != '') { echo "<span class='fw400'>".$row->tugas."</span>"; } else { echo "Judul belum diisi"; } } ?>
                        <br>
                        <?php if (trim($surat_tugas->st_nomor) != '') { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".$surat_tugas->st_nomor."</span>"; } ?>
                        <?php if (trim($row->link_zoom) != '') { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> Link Zoom Tersedia</span>"; } ?>
						<?php if ($lampiran_vb) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($lampiran_vb)." Virtual Background</span>"; } ?>
						<?php if ($lampiran_materi) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($lampiran_materi)." Materi</span>"; } ?>
					</td>
					<td width="10%" align="right"><b><?=tanggal6($row->tanggal_awal, $row->tanggal_akhir)?></b></td>
					<td align="center" width="15%">
						<button type="button" class="btn btn-sm btn-success ffRoboto fs12 open-detail-daftar-hadir" id="<?=$row->id?>" title="Kelola Daftar Hadir">Kelola Daftar Hadir</button>
					</td>
				</tr>
				<?php
			}
			echo '</table>';
		} else {
			?>
			<div class="text-center">
				<br>
				<br>
				<br>
				<br>
				<img src="<?php echo base_url(); ?>not-found.png" style="width: 45%;">
			</div>
			<?php
		}
		?>
	</div>
</div>
<script type="text/javascript">
	var $rows = $('.list-content-st tr');
	$('.search-data').keyup(function() {
		var val = '^(?=.*\\b' + $.trim($(this).val()).split(/\s+/).join('\\b)(?=.*\\b') + ').*$',
		reg = RegExp(val, 'i'),
		text;

		$rows.show().filter(function() {
			text = $(this).text().replace(/\s+/g, ' ');
			return !reg.test(text);
		}).hide();
	});
</script>