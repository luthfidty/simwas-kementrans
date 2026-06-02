<table class="table mb-0 fs14 ffRoboto">
	<tr>
		<td>
			<div class="row">
				<div class="col-sm-12">
					<div class="form-group row mb-0">
						<div class="col-sm-12 p-0">
							<ul class="nav nav-tabs fs14 ffRoboto" id="custom-content-below-tab" role="tablist">
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'SURAT PENUGASAN') { echo 'active'; } ?>" id="custom-content-below-st-tab" data-toggle="pill" href="#custom-content-below-st" role="tab" aria-controls="custom-content-below-st" aria-selected="<?php if($kategori == 'SURAT PENUGASAN') { echo 'true'; } else { echo 'false'; } ?>">Surat Tugas <?php if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0') { } else { echo '(1)'; } ?></a>
								</li>
								<?php
								if ($header->tipe_id == 1) {
									?>
									<li class="nav-item">
										<a class="px-2 py-1 nav-link <?php if($kategori == 'BUKTI SERAH TERIMA') { echo 'active'; } ?>" id="custom-content-below-serah-terima-tab" data-toggle="pill" href="#custom-content-below-serah-terima" role="tab" aria-controls="custom-content-below-serah-terima" aria-selected="<?php if($kategori == 'BUKTI SERAH TERIMA') { echo 'true'; } else { echo 'false'; } ?>">Bukti Serah Terima <?php if (COUNT($serah_terima) > 0) { echo '('.COUNT($serah_terima).')'; } ?></a>
									</li>
									<?php
								}
								?>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'LAPORAN PENUGASAN') { echo 'active'; } ?>" id="custom-content-below-laporan-tab" data-toggle="pill" href="#custom-content-below-laporan" role="tab" aria-controls="custom-content-below-laporan" aria-selected="<?php if($kategori == 'LAPORAN PENUGASAN') { echo 'true'; } else { echo 'false'; } ?>">Laporan Final <?php if (COUNT($lampiran) > 0) { echo '('.COUNT($lampiran).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'DRAFT LAPORAN PENUGASAN') { echo 'active'; } ?>" id="custom-content-below-draft-laporan-tab" data-toggle="pill" href="#custom-content-below-draft-laporan" role="tab" aria-controls="custom-content-below-draft-laporan" aria-selected="<?php if($kategori == 'DRAFT LAPORAN PENUGASAN') { echo 'true'; } else { echo 'false'; } ?>">Draft Laporan <?php if (COUNT($draft_lampiran) > 0) { echo '('.COUNT($draft_lampiran).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'NOTULA') { echo 'active'; } ?>" id="custom-content-below-notula-tab" data-toggle="pill" href="#custom-content-below-notula" role="tab" aria-controls="custom-content-below-notula" aria-selected="<?php if($kategori == 'NOTULA') { echo 'true'; } else { echo 'false'; } ?>">Notula <?php if (COUNT($file_notula) > 0) { echo '('.COUNT($file_notula).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'UNDANGAN') { echo 'active'; } ?>" id="custom-content-below-undangan-tab" data-toggle="pill" href="#custom-content-below-undangan" role="tab" aria-controls="custom-content-below-undangan" aria-selected="<?php if($kategori == 'UNDANGAN') { echo 'true'; } else { echo 'false'; } ?>">Undangan <?php if (COUNT($file_undangan) > 0) { echo '('.COUNT($file_undangan).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'BAHAN NARASUMBER') { echo 'active'; } ?>" id="custom-content-below-narsum-tab" data-toggle="pill" href="#custom-content-below-narsum" role="tab" aria-controls="custom-content-below-narsum" aria-selected="<?php if($kategori == 'BAHAN NARASUMBER') { echo 'true'; } else { echo 'false'; } ?>">Data Dukung Narsum <?php if (COUNT($file_narsum) > 0) { echo '('.COUNT($file_narsum).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'DAFTAR HADIR') { echo 'active'; } ?>" id="custom-content-below-daftarhadir-tab" data-toggle="pill" href="#custom-content-below-daftarhadir" role="tab" aria-controls="custom-content-below-daftarhadir" aria-selected="<?php if($kategori == 'DAFTAR HADIR') { echo 'true'; } else { echo 'false'; } ?>">Daftar Hadir <?php if (COUNT($file_daftarhadir) > 0) { echo '('.COUNT($file_daftarhadir).')'; } ?></a>
								</li>
								<li class="nav-item">
									<a class="px-2 py-1 nav-link <?php if($kategori == 'FILE PENDUKUNG PENUGASAN') { echo 'active'; } ?>" id="custom-content-below-pendukung-tab" data-toggle="pill" href="#custom-content-below-pendukung" role="tab" aria-controls="custom-content-below-pendukung" aria-selected="<?php if($kategori == 'FILE PENDUKUNG PENUGASAN') { echo 'true'; } else { echo 'false'; } ?>">Pendukung Lainnya <?php if (COUNT($file_pendukung) > 0) { echo '('.COUNT($file_pendukung).')'; } ?></a>
								</li>
							</ul>
							<div class="tab-content pt-2" id="custom-content-below-tabContent">
								<div class="tab-pane fade <?php if($kategori == 'SURAT PENUGASAN') { echo 'active show'; } ?>" id="custom-content-below-st" role="tabpanel" aria-labelledby="custom-content-below-st-tab">
									<?php
									if ($surat_tugas->file_pendukung == '' || $surat_tugas->file_pendukung == '0')
									{
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									else
									{
										?>
										<ul class="products-list mb-3 ul-attachment">
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$surat_tugas->file_pendukung?>" target="_blank" class="product-title"><?=$surat_tugas->file_pendukung?></a> <?php if (trim($surat_tugas->keterangan) != '') { echo '<span>('.$surat_tugas->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($surat_tugas->modified_on))?> at <?=date('H:i A', strtotime($surat_tugas->modified_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:SURAT PENUGASAN:<?=$surat_tugas->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
										</ul>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'LAPORAN PENUGASAN') { echo 'active show'; } ?>" id="custom-content-below-laporan" role="tabpanel" aria-labelledby="custom-content-below-laporan-tab">
									<?php
									if ($lampiran) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($lampiran as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:LAPORAN PENUGASAN:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<?php
								if ($header->tipe_id == 1) {
									?>
									<div class="tab-pane fade <?php if($kategori == 'BUKTI SERAH TERIMA') { echo 'active show'; } ?>" id="custom-content-below-serah-terima" role="tabpanel" aria-labelledby="custom-content-below-serah-terima-tab">
										<?php
										if ($serah_terima) {
											echo '<ul class="products-list mb-3 ul-attachment">';
											foreach ($serah_terima as $row) {
												?>
												<li class="item item-attachment">
													<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
													<div class="product-info item-attachment-info" id="product-info">
														<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
														<br>
														<span class="item-attachment-time">
															Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:BUKTI SERAH TERIMA:<?=$row->id?>"><u>Hapus</u></a>
														</span>
													</div>
												</li>
												<?php
											}
											echo '</ul>';
										} else {
											?>
											<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
											<?php
										}
										?>
									</div>
									<?php
								}
								?>
								<div class="tab-pane fade <?php if($kategori == 'DRAFT LAPORAN PENUGASAN') { echo 'active show'; } ?>" id="custom-content-below-draft-laporan" role="tabpanel" aria-labelledby="custom-content-below-draft-laporan-tab">
									<?php
									if ($draft_lampiran) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($draft_lampiran as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:DRAFT LAPORAN PENUGASAN:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'NOTULA') { echo 'active show'; } ?>" id="custom-content-below-notula" role="tabpanel" aria-labelledby="custom-content-below-notula-tab">
									<?php
									if ($file_notula) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($file_notula as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:NOTULA:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'UNDANGAN') { echo 'active show'; } ?>" id="custom-content-below-undangan" role="tabpanel" aria-labelledby="custom-content-below-undangan-tab">
									<?php
									if ($file_undangan) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($file_undangan as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:UNDANGAN:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'BAHAN NARASUMBER') { echo 'active show'; } ?>" id="custom-content-below-narsum" role="tabpanel" aria-labelledby="custom-content-below-narsum-tab">
									<?php
									if ($file_narsum) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($file_narsum as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:BAHAN NARASUMBER:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'DAFTAR HADIR') { echo 'active show'; } ?>" id="custom-content-below-daftarhadir" role="tabpanel" aria-labelledby="custom-content-below-daftarhadir-tab">
									<?php
									if ($file_daftarhadir) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($file_daftarhadir as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:DAFTAR HADIR:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
								<div class="tab-pane fade <?php if($kategori == 'FILE PENDUKUNG PENUGASAN') { echo 'active show'; } ?>" id="custom-content-below-pendukung" role="tabpanel" aria-labelledby="custom-content-below-pendukung-tab">
									<?php
									if ($file_pendukung) {
										echo '<ul class="products-list mb-3 ul-attachment">';
										foreach ($file_pendukung as $row) {
											?>
											<li class="item item-attachment">
												<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
												<div class="product-info item-attachment-info" id="product-info">
													<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
													<br>
													<span class="item-attachment-time">
														Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?> - <a class="delete-lampiran" id="<?=$internal_id?>:FILE PENDUKUNG PENUGASAN:<?=$row->id?>"><u>Hapus</u></a>
													</span>
												</div>
											</li>
											<?php
										}
										echo '</ul>';
									} else {
										?>
										<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</td>
	</tr>
</table>
