<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="detail_proses">
	<div class="modal-dialog modal-xl" style="width:fit-content;">
		<div class="modal-content">
			<div class="modal-body ffRoboto fs14 fcgrey">
				<div class="row m-0">
					<div class="col-lg-12 m-0 p-0">
						<div class="card mb-0" style="overflow:auto;">
							<div class="card-body px-2 pb-0 pt-2">
								<div class="row">
									<div class="col-sm-12 mb-0">
										<table class="table table-sm m-0">
											<tr class="fw800">
												<td class="tvalign tborder">Peminjam</td>
												<td class="tvalign tborder">NIP Peminjam</td>
												<td class="tvalign tborder">Jabatan Peminjam</td>
												<td class="tvalign tborder" align="center">Metode</td>
												<td class="tvalign tborder" align="center">Jumlah Unit</td>
											</tr>
											<tr>
												<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$result[0]->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$result[0]->pegawai_nama?></b></td>
												<td class="tvalign"><?=$result[0]->pegawai_nip?></td>
												<td class="tvalign"><?=$result[0]->pegawai_jabatan?></td>
												<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
												<td class="tvalign" align="center"><?=COUNT($result)?> Unit</td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="7" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign"><?php if ($result[0]->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
												<th class="tvalign">Tanggal Peminjaman</th>
												<th class="tvalign">Tanggal Pengembalian</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												?>
												<tr>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="5%" class="tvalign" align="center"><?php if ($row->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_peminjaman)?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengembalian)?></td>
												</tr>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-7">
												<div class="my-2 ml-0 p-2 border">
                                                    <div class="form-group row">
                                                        <div class="col-sm-12">
                                                            <label>Foto Terakhir : </label>
                                                        </div>
                                                        <div class="col-sm-12">
                                                            <div class="file-loading">
                                                                <input name="files[]" data-show-upload="false" class="file" type="file" accept="image/png, image/gif, image/jpeg, image/jpg" multiple data-min-file-count="0" data-theme="fas" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
											</div>
											<div class="col-sm-5">
												<div class="my-2 ml-0 p-2 border">
													<label>Tanggal Pengembalian : </label>
                                                    <div class="input-group date" id="tanggal_pengembalian" data-target-input="nearest">
                                                        <input type="text" value="<?=date('Y-m-d')?>" name="tanggal_pengembalian" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_pengembalian" required/>
                                                        <div class="input-group-append" data-target="#tanggal_pengembalian" data-toggle="datetimepicker">
                                                            <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                                                        </div>
                                                    </div>
													<label class="mt-2">Catatan Kondisi : </label>
													<?=form_dropdown('kondisi',$list_kondisi,set_value('kondisi',isset($default['kondisi']) ? $default['kondisi'] : ''),'', "id='kondisi' class='form-control form-control-sm select2' style='width: 100%;' required")?>
													<textarea name="kondisi_keterangan" class="form-control form-control-sm mt-2" placeholder="Isi catatan kondisi fisik"></textarea>
												</div>
											</div>
											<div class="col-sm-12">
                                                <input type="hidden" name="peminjaman_id" value="<?=$result[0]->id?>" />
												<button onclick="return confirm('Apakah anda yakin data sudah benar-benar sesuai?');" class="btn btn-secondary btn-sm float-right mb-2 fw800" type="submit" value="submit" name="submit" style="border-color: #f96d01;background: #f96d01;color: white;width: 20%;">Submit</button>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$('#detail_proses').modal('show');	

        $('#tanggal_pengembalian').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>