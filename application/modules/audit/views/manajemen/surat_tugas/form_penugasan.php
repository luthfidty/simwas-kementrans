<?php echo form_open($this->uri->uri_string(), 'id="form-penugasan"'); ?>
<div class="row">
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-12">
							<h6 class="fw800 pb-2">
								<span><i class="fa fa-angle-double-right"></i> Formulir Surat Tugas</span>
							</h6>
						</div>
						<div class="col-sm-4 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group row">
												<label class="col-sm-12">Tahun</label>
												<div class="col-sm-12">
													<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Satuan Kerja</label>
												<div class="col-sm-12">
													<?= form_dropdown('pelaksana_id', $list_unit_kerja, set_value('pelaksana_id', isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $detail->pelaksana_id), '', "id='pelaksana_id_form' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Koordinator Pelaksana</label>
												<div class="col-sm-12">
													<?=form_dropdown('pelaksana_bidang_id',$list_unit_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $detail->pelaksana_bidang_id),'', "id='pelaksana_bidang_id_form' class='form-control form-control-sm select2' style='width: 100%;' required")?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Jenis Penugasan</label>
												<div class="col-sm-12">
													<?= form_dropdown('tipe_id', $list_tipe, set_value('tipe_id', isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id), '', "id='tipe_id_form' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Sub Jenis Penugasan</label>
												<div class="col-sm-12">
													<?= form_dropdown('sub_tipe_id', $list_sub_tipe, set_value('sub_tipe_id', isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $detail->sub_tipe_id), '', "id='sub_tipe_id_form' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
												<div class="col-sm-1" style="align-self: center;">
													<img id="sub_tipe_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Program Prioritas</label>
												<div class="col-sm-12">
													<?= form_dropdown('program_prioritas', $list_program_prioritas, set_value('program_prioritas', isset($default['program_prioritas']) ? $default['program_prioritas'] : $detail->program_prioritas), '', "id='program_prioritas' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Survey Pengawasan</label>
												<div class="col-sm-12">
													<?= form_dropdown('survey', $list_survey, set_value('survey', isset($default['survey']) ? $default['survey'] : $detail->survey), '', "id='survey' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12">Dokumen Pengawasan</label>
												<div class="col-sm-12">
													<?= form_dropdown('pengawasan', $list_pengawasan, set_value('pengawasan', isset($default['pengawasan']) ? $default['pengawasan'] : $detail->pengawasan), '', "id='pengawasan' class='form-control form-control-sm select2' style='width: 100%;'") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12">Periode Yang Diaudit</label>
												<div class="col-sm-12">
													<input type="text" class="form-control form-control-sm" name="periode" id="periode" value="<?= $detail->periode ?>" placeholder="Periode Yang Diaudit">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12">Judul Kegiatan</label>
												<div class="col-sm-12">
													<textarea class="form-control form-control-sm" name="judul" placeholder="Judul Kegiatan" rows="5" required><?= $detail->judul ?></textarea>
												</div>
											</div>
											<!-- <div class="form-group row">
												<label class="col-sm-12"><b style="color: red;">*</b> Jenis Kegiatan</label>
												<div class="col-sm-12">
													<div class="btn-group" data-toggle="buttons">
														<label class="btn btn-default mb-0 fs14 active">
															<input type="radio" name="jenis_kegiatan" class="change-pd2" value="0" style="vertical-align: middle;" <?php if ($detail->jenis_kegiatan == 0) { echo 'checked'; } ?>> Non Operasional
														</label>
														<label class="btn btn-default mb-0 fs14">
															<input type="radio" name="jenis_kegiatan" class="change-pd2" value="1" style="vertical-align: middle;" <?php if ($detail->jenis_kegiatan == 1) { echo 'checked'; } ?>> Operasional
														</label>
													</div>
												</div>
											</div> -->
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Waktu Penugasan</label>
												<div class="col-sm-5 mb-3">
													<div class="input-group date" id="start_date" data-target-input="nearest">
														<input type="text" value="<?= $start_date ?>" name="start_date" class="form-control form-control-sm datetimepicker-input start_date" data-target="#start_date" />
														<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
														</div>
													</div>
												</div>
												<div class="col-sm-2 mb-3" style="align-self: center;">
													<center>
														<span>s/d</span>
													</center>
												</div>
												<div class="col-sm-5 mb-3">
													<div class="input-group date" id="end_date" data-target-input="nearest">
														<input type="text" value="<?= $end_date ?>" name="end_date" class="form-control form-control-sm datetimepicker-input end_date" data-target="#end_date" />
														<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
														</div>
													</div>
												</div>
												<div class="col-sm-5">
													<div class="input-group date" id="start_time" data-target-input="nearest">
														<input type="text" name="start_time" class="form-control form-control-sm datetimepicker-input" value="<?php if ($detail->start_time != '') { echo date('H:i', strtotime($detail->start_time)); } else { echo date('H:i', strtotime('09:00:00')); } ?>" data-target="#start_time"/>
														<div class="input-group-append" data-target="#start_time" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="far fa-clock"></i></div>
														</div>
													</div>
												</div>
												<div class="col-sm-2" style="align-self: center;">
													<center>
														<span>s/d</span>
													</center>
												</div>
												<div class="col-sm-5">
													<div class="input-group date" id="end_time" data-target-input="nearest">
														<input type="text" name="end_time" class="form-control form-control-sm datetimepicker-input" value="<?php if ($detail->end_time != '') { echo date('H:i', strtotime($detail->end_time)); } else { echo date('H:i'); } ?>" data-target="#end_time"/>
														<div class="input-group-append" data-target="#end_time" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="far fa-clock"></i></div>
														</div>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12"><b class="fcred">*</b> Anggaran Ditanggung</label>
												<div class="col-sm-12">
													<?php
													$list_jenis_anggaran = array(
														'' => 'Pilih Jenis Anggaran',
														'1' => 'Anggaran Inspektorat Jenderal',
														'2' => 'Anggaran Non Inspektorat Jenderal',
														'3' => 'Tanpa Anggaran',
													);
													?>
													<?= form_dropdown('jenis_anggaran', $list_jenis_anggaran, set_value('jenis_anggaran', isset($default['jenis_anggaran']) ? $default['jenis_anggaran'] : $detail->jenis_anggaran), '', "id='jenis_anggaran' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12">Anggaran</label>
												<div class="col-sm-12">
													<textarea type="text" class="form-control form-control-sm" name="biaya" placeholder="Biaya Penugasan" rows="4"><?php if ($detail) {
														echo $detail->biaya;
													} else { ?>Biaya dibebankan kepada Anggaran DIPA Inspektorat Jenderal Kementerian Transmigrasi TA <?= date('Y') ?> <?php } ?></textarea>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-12">Usulan MAK</label>
												<div class="col-sm-12">
													<input type="text" class="form-control form-control-sm" name="usulan_mak" id="usulan_mak" value="<?=$usulan_mak?>" placeholder="Usulan MAK">
												</div>
											</div>
											<!-- <div class="form-group row">
												<label class="col-sm-12">PKPT / PKPP</label>
												<div class="col-sm-12">
													<select class="select2" name="internal_plan_id" id="internal_plan_id" style="width: 100%" required>
														<?php $group = "";
														$first = true;
														echo "<option value=''>Pilih PKPT / PKPP</option>";
														foreach ($query_perencanaan as $row) {
															if ($internal_plan_id == $row->id) {
																$selected_plan = 'selected';
															} else {
																$selected_plan = '';
															}
															if ($group != $row->bidang) {
																$group = $row->bidang;
																if (!$first) {
																	echo "</optgroup>";
																}
																echo "<optgroup label='" . $row->bidang . "'>";
															}
															echo "<option value='" . $row->id . "' ".$selected_plan.">" . $row->indikator_pk.' - '.$row->rincian_tahapan.' - '.rupiah($row->anggaran_nominal) . "</option>";
															$first = false;
														}
														echo "</optgroup>";
														?>
													</select>
												</div>
											</div> -->
										</div>
									</div>
								</div>
							</div>

							<div id="space-pk"></div>
						</div>

						<div class="col-sm-8 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<input type="hidden" value="true" name="json" class="form-control form-control-sm"/>
										<input type="hidden" name="internal_plan_id" id="internal_plan_id" value="<?=$internal_plan_id?>">
										<input type="hidden" name="kode_kegiatan" id="kode_kegiatan" value="<?=$kode_kegiatan?>">
										<input type="hidden" name="kode_kro" id="kode_kro" value="<?=$kode_kro?>">
										<input type="hidden" name="kode_ro" id="kode_ro" value="<?=$kode_ro?>">
										<input type="hidden" name="kode_komponen" id="kode_komponen" value="<?=$kode_komponen?>">
										<input type="hidden" name="kode_subkomponen" id="kode_subkomponen" value="<?=$kode_subkomponen?>">
										<input type="hidden" value="<?= $detail->start_date ?>" name="start_date_sebelum" class="form-control form-control-sm"/>
										<input type="hidden" value="<?= $detail->end_date ?>" name="end_date_sebelum" class="form-control form-control-sm"/>
										<input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
										<div class="col-sm-6">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-6">
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-penugasan-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-penugasan-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
							<div class="card shadow-none border">
								<div class="card-body">
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group row">
												<label class="col-sm-12"><b style="color: red;">*</b> Tujuan / Lokasi</label>
												<div class="col-sm-12">
													<div class="btn-group" data-toggle="buttons">
														<label class="btn btn-default fs14 active">
															<input type="radio" name="jenis_perjadin" class="change-pd" value="0" style="vertical-align: middle;" <?php if ($detail->jenis_perjadin == 0) { echo 'checked'; } ?>> Dalam Negeri
														</label>
														<label class="btn btn-default fs14">
															<input type="radio" name="jenis_perjadin" class="change-pd" value="1" style="vertical-align: middle;" <?php if ($detail->jenis_perjadin == 1) { echo 'checked'; } ?>> Luar Negeri
														</label>
													</div>
												</div>
												<div class="col-sm-12" id="space-luar-negeri" style="display:<?php if ($detail->jenis_perjadin == 0) { echo 'none'; } ?>">
													<div class="table-responsive" id="form-lokasi-ln">
														<table class="table table-sm table-bordered mb-0" width="100%">
															<tr>
																<td align="center" width="1%">No</td>
																<td align="center" width="20%">Negara</td>
																<td align="center" width="50%">Lokasi Detail</td>
																<td width="1%"><a class="btn btn-sm btn-success btn-sm action-add-lokasi-ln" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no = 1;
															foreach ($detail_lokasi_ln as $row)
															{
																?>
																<tr>
																	<td class="countrow-lokasi-ln" align="center"><?=$no++?></td>
																	<td><input type="hidden" name="lokasi_id[]" value="<?=$row->id?>"/><input type="hidden" name="tujuan_provinsi_id[]" value="<?=$row->provinsi_id?>"/><input type="hidden" name="tujuan_kabkota_id[]" value="<?=$row->kabkota_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_negara_id[]', $list_auditee_negara, $row->negara_id, '', " class='form-control form-control-sm provinsi select2' style='width:100%;' required")) ?></td>
																	<td><input name="lokasi_detail[]" id="lokasi-detail-ln-<?=$row->id?>" class="form-control form-control-sm binput1" type="text" value="<?=$row->lokasi_detail?>" placeholder="Masukan lokasi / alamat detail"/><input type="hidden" name="latlng[]" value="<?=$row->latlng?>" id="latlng-<?=$row->id?>"/><input type="hidden" name="latitude[]" value="<?=$row->latitude?>" id="latitude-<?=$row->id?>"/><input type="hidden" name="longitude[]" value="<?=$row->longitude?>" id="longitude-<?=$row->id?>"/><input type="hidden" name="alamat[]" value="<?=$row->alamat?>" id="alamat-<?=$row->id?>"/><input type="hidden" name="negara[]" value="<?=$row->negara?>" id="negara-<?=$row->id?>"/><input type="hidden" name="provinsi[]" value="<?=$row->provinsi?>" id="provinsi-<?=$row->id?>"/><input type="hidden" name="kabkota[]" value="<?=$row->kabkota?>" id="kabkota-<?=$row->id?>"/><input type="hidden" name="kecamatan[]" value="<?=$row->kecamatan?>" id="kecamatan-<?=$row->id?>"/><input type="hidden" name="kelurahan[]" value="<?=$row->kelurahan?>" id="kelurahan-<?=$row->id?>"/><input type="hidden" name="kode_pos[]" value="<?=$row->kode_pos?>" id="kode_pos-<?=$row->id?>"/></td>
																	<td><a class="btn btn-sm btn-danger action-delete-lokasi-ln" href="#"><i class="fa fa-trash"></i></a></td>
																</tr>
																<script type="text/javascript">
																	$(document).ready(function() {
																		// var optionsMaps = {
																		// 	fields: ["formatted_address", "geometry", "name"],
																		// 	strictBounds: false,
																		// 	types: [],
																		// };

																		// var lokasiMaps       = document.getElementById('lokasi-detail-ln-<?=$row->id?>');
																		// var autocompleteText = new google.maps.places.Autocomplete(lokasiMaps, optionsMaps);

																		// google.maps.event.addListener(autocompleteText, 'place_changed', function () {
																		// 	var place     = autocompleteText.getPlace();
																		// 	setAddress(place, '<?=$row->id?>');
																		// });
																	});
																</script>
																<?php
															}
															?>
														</table>
													</div>
												</div>
												<div class="col-sm-12" id="space-dalam-negeri" style="display:<?php if ($detail->jenis_perjadin == 1) { echo 'none'; } ?>">
													<div class="table-responsive" id="form-lokasi">
														<table class="table table-sm table-bordered mb-0" width="100%">
															<tr>
																<td align="center" width="4%">No</td>
																<td align="center" width="20%">Provinsi</td>
																<td align="center" width="20%">Kabupaten / Kota</td>
																<td align="center" width="50%">Lokasi Detail</td>
																<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-lokasi" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no = 1;
															foreach ($detail_lokasi as $row)
															{
																$list_kabkota[''] = 'Pilih Kabupaten / Kota';
																$query_kabkota = $this->db->query("SELECT * FROM z_parameter_satker_kabkota WHERE deleted = 0 AND provinsi_id = '$row->provinsi_id'")->result();
																foreach ($query_kabkota as $row_kabkota) { $list_kabkota[$row_kabkota->id] = $row_kabkota->nama; }

																?>
																<tr>
																	<td class="countrow-lokasi" align="center"><?=$no++?></td>
																	<td><input type="hidden" name="lokasi_id[]" value="<?=$row->id?>"/><input type="hidden" name="tujuan_negara_id[]" value="<?=$row->negara_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_provinsi_id[]', $list_auditee_provinsi, $row->provinsi_id, '', "id='$row->id' class='form-control form-control-sm provinsi select2' style='width:100%;' required")) ?></td>
																	<td><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_kabkota_id[]', $list_kabkota, $row->kabkota_id, '', "id='tujuan-$row->id' class='form-control form-control-sm select2' style='width:100%;' required")) ?></td>
																	<td><input name="lokasi_detail[]" id="lokasi-detail-<?=$row->id?>" class="form-control form-control-sm binput1" type="text" value="<?=$row->lokasi_detail?>" placeholder="Masukan lokasi / alamat detail"/><input type="hidden" name="latlng[]" value="<?=$row->latlng?>" id="latlng-<?=$row->id?>"/><input type="hidden" name="latitude[]" value="<?=$row->latitude?>" id="latitude-<?=$row->id?>"/><input type="hidden" name="longitude[]" value="<?=$row->longitude?>" id="longitude-<?=$row->id?>"/><input type="hidden" name="alamat[]" value="<?=$row->alamat?>" id="alamat-<?=$row->id?>"/><input type="hidden" name="negara[]" value="<?=$row->negara?>" id="negara-<?=$row->id?>"/><input type="hidden" name="provinsi[]" value="<?=$row->provinsi?>" id="provinsi-<?=$row->id?>"/><input type="hidden" name="kabkota[]" value="<?=$row->kabkota?>" id="kabkota-<?=$row->id?>"/><input type="hidden" name="kecamatan[]" value="<?=$row->kecamatan?>" id="kecamatan-<?=$row->id?>"/><input type="hidden" name="kelurahan[]" value="<?=$row->kelurahan?>" id="kelurahan-<?=$row->id?>"/><input type="hidden" name="kode_pos[]" value="<?=$row->kode_pos?>" id="kode_pos-<?=$row->id?>"/></td>
																	<td><a class="btn btn-sm btn-danger action-delete-lokasi" href="#"><i class="fa fa-trash"></i></a></td>
																</tr>
																<script type="text/javascript">
																	$(document).ready(function() {
																		// var optionsMaps = {
																		// 	fields: ["formatted_address", "geometry", "name"],
																		// 	strictBounds: false,
																		// 	types: [],
																		// };

																		// var lokasiMaps       = document.getElementById('lokasi-detail-<?=$row->id?>');
																		// var autocompleteText = new google.maps.places.Autocomplete(lokasiMaps, optionsMaps);

																		// google.maps.event.addListener(autocompleteText, 'place_changed', function () {
																		// 	var place     = autocompleteText.getPlace();
																		// 	setAddress(place, '<?=$row->id?>');
																		// });
																	});
																</script>
																<?php
															}
															?>
														</table>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-sm-12">
													<label>Menimbang</label>
													<textarea type="text" class="form-control form-control-sm textarea" name="menimbang" placeholder="Menimbang"><?php if ($detail) {
														echo $detail->menimbang;
													} else { 
														?>
														<ol style="list-style-type: lower-alpha;">
															<li>bahwa...</li>
															<li>bahwa...</li>
														</ol>
														<?php
													} 
													?></textarea>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-sm-12">
													<label>Dasar Penugasan</label>
													<textarea type="text" class="form-control form-control-sm textarea" name="dasar" placeholder="Dasar Penugasan">
														<?php
														if ($detail) {
															echo $detail->dasar;
														}
														?>
													</textarea>
												</div>
											</div>
											<div class="form-group row">
												<div class="col-sm-12">
													<label>Tugas/Untuk</label>
													<textarea type="text" class="form-control form-control-sm textarea" name="tugas" placeholder="Tugas Pelaksanaan Penugasan"><?php if ($detail) {
														echo $detail->tugas;
													} ?></textarea>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</table>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	function setAddress(place, id) {
		var address   = place.formatted_address;
		var latitude  = place.geometry.location.lat();
		var longitude = place.geometry.location.lng();
		var latlng    = new google.maps.LatLng(latitude, longitude);
		var geocoder  = geocoder = new google.maps.Geocoder();
		geocoder.geocode({ 'latLng': latlng }, function (results, status) {
			if (status == google.maps.GeocoderStatus.OK) {
				if (results[0]) {
					var alamat    = results[0].formatted_address;
					var kode_pos  = results[0].address_components[results[0].address_components.length - 1].long_name;
					var negara    = results[0].address_components[results[0].address_components.length - 2].long_name;
					var provinsi  = results[0].address_components[results[0].address_components.length - 3].long_name;
					var kabkota   = results[0].address_components[results[0].address_components.length - 4].long_name;
					var kecamatan = results[0].address_components[results[0].address_components.length - 5].long_name;
					var kelurahan = results[0].address_components[results[0].address_components.length - 6].long_name;

					$("#latlng-"+id).val(latlng);
					$("#latitude-"+id).val(latitude);
					$("#longitude-"+id).val(longitude);
					$("#alamat-"+id).val(alamat);
					$("#negara-"+id).val(negara);
					$("#provinsi-"+id).val(provinsi);
					$("#kabkota-"+id).val(kabkota);
					$("#kecamatan-"+id).val(kecamatan);
					$("#kelurahan-"+id).val(kelurahan);
					$("#kode_pos-"+id).val(kode_pos);
				}
			}
		});
	}

	function nomorCounter_lokasi() {
		$('#form-lokasi table tr td.countrow-lokasi').each(function(index) {
			var rowIndex = $(this).parent().index('#form-lokasi table tr');
			$(this).html(rowIndex);
		});
	}

	function nomorCounter_lokasi_ln() {
		$('#form-lokasi-ln table tr td.countrow-lokasi-ln').each(function(index) {
			var rowIndex = $(this).parent().index('#form-lokasi-ln table tr');
			$(this).html(rowIndex);
		});
	}

	function loadPerencanaan(internal_plan_id)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/perencanaan_info/'+btoa(internal_plan_id),
			dataType: 'html',
			success: function(data) {
				$('#space-pk').html(data);
			},
		});
	}

	function getPerencanaan(internal_plan_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/perencanaan_mak/'+btoa(internal_plan_id),
			dataType: 'json',
			success: function(json) {
				$('#usulan_mak').val(json.mak);
				$('#kode_kegiatan').val(json.result['kode_kegiatan']);
				$('#kode_kro').val(json.result['kode_output']);
				$('#kode_ro').val(json.result['kode_rincian_output']);
				$('#kode_komponen').val(json.result['kode_detail_ro']);
				$('#kode_subkomponen').val(json.result['kode_sub_detail_ro']);
			},
		});
	}

	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	$(document).ready(function() {
		$("#binput1").select2();
		$("#binput2").select2();
		$('.select2').select2();
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#start_time').datetimepicker({
			format: 'HH:mm'
		});
		$('#end_time').datetimepicker({
			format: 'HH:mm'
		});
		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-penugasan").on("submit", function(e) {
			var form     = $('#form-penugasan')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_pelaksanaan_step1';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-penugasan-loading').show(); 
					$('.form-penugasan-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							loadDetailPenugasan(data.internal_id)
							$('.form-penugasan-loading').hide(); 
							$('.form-penugasan-save').prop('disabled', false);;
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-penugasan-loading').hide(); 
							$('.form-penugasan-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		// $('#tahun').on('change', function() {
		// 	var tahun        = $(this).val();
		// 	var pelaksana_id = $('#pelaksana_id_form').val();
		// 	var html = '<option value="">Pilih PKPT / PKPP</option>';
		// 	var group = '';
		// 	var first = true;
		// 	$.ajax({
		// 		type: "POST",
		// 		url: "<?php echo site_url('/audit/manajemen/get_list_perencanaan') ?>",
		// 		dataType: "json",
		// 		data: {
		// 			tahun: tahun,
		// 			pelaksana_id: pelaksana_id
		// 		},
		// 		success: function(json) {
		// 			$.each(json, function(i, value) {
		// 				if (group != value.bidang) {
		// 					group = value.bidang;
		// 					if (first == false) {
		// 						html += '</optgroup>';
		// 					}
		// 					html += '<optgroup label="'+value.bidang+'"">';
		// 				}
		// 				html += '<option value="' + value.id + '">'+value.indikator_pk+' - '+value.rincian_tahapan+' - '+toRp(value.anggaran_nominal)+'</option>';
		// 				first = false;
		// 			});
		// 			html += '</optgroup>';
		// 			$("#internal_plan_id").html(html);
		// 		},
		// 	});
		// });
		
		$('#pelaksana_id_form').on('change', function() {
			var tahun        = $('#tahun').val();
			var pelaksana_id = $(this).val();
			var html = '<option value="">Pilih Koordinator Pelaksana</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_pelaksana_bidang')?>",
				dataType: "json",
				data: {pelaksana_id: pelaksana_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#pelaksana_bidang_id_form').html(html);
				},
			});

			// <?php
			// if ($internal_plan_id == '' || $internal_plan_id == '0' || $internal_plan_id == 'null') {
			// 	?>
			// 	var html2 = '<option value="">Pilih PKPT / PKPP</option>';
			// 	var group = '';
			// 	var first = true;
			// 	$.ajax({
			// 		type: "POST",
			// 		url: "<?php echo site_url('/audit/manajemen/get_list_perencanaan') ?>",
			// 		dataType: "json",
			// 		data: {
			// 			tahun: tahun,
			// 			pelaksana_id: pelaksana_id
			// 		},
			// 		success: function(json) {
			// 			$.each(json, function(i, value) {
			// 				if (group != value.bidang) {
			// 					group = value.bidang;
			// 					if (first == false) {
			// 						html2 += '</optgroup>';
			// 					}
			// 					html2 += '<optgroup label="'+value.bidang+'"">';
			// 				}
			// 				html2 += '<option value="' + value.id + '">'+value.indikator_pk+' - '+value.rincian_tahapan+' - '+toRp(value.anggaran_nominal)+'</option>';
			// 				first = false;
			// 			});
			// 			html2 += '</optgroup>';
			// 			$("#internal_plan_id").html(html2);
			// 		},
			// 	});
			// 	<?php
			// }
			// ?>
			
		});

		$('input[name=jenis_perjadin]').change(function(){
			var value = $('input[name=jenis_perjadin]:checked').val();
			if (value == 1)
			{
				$('#space-dalam-negeri').hide();
				$('#space-luar-negeri').show();
			}
			else
			{
				$('#space-luar-negeri').hide();
				$('#space-dalam-negeri').show();
			}
		});

		$('#tipe_id_form').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="0">Pilih Sub Jenis Penugasan</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_sub_tipe') ?>",
				dataType: "json",
				data: {
					tipe_id: tipe_id
				},
				beforeSend: function() {
					$("#sub_tipe_id_loading").show();
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$('#sub_tipe_id_form').html(html);
				},
				complete: function() {
					$("#sub_tipe_id_loading").hide();
				}
			});
		});

		$('#sub_tipe_id_form').on('change', function() {
			var tipe_id     = $('#tipe_id_form').val();
			var sub_tipe_id = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_mapping_survey') ?>",
				dataType: "json",
				data: {
					tipe_id: tipe_id,
					sub_tipe_id: sub_tipe_id
				},
				success: function(dt) {
					$('#survey').val(dt.survey).change();
				},
			});
		});

		$('.action-add-lokasi').bind('click', function(e) {
			e.preventDefault();
			var bcount_lokasi = Math.floor(Math.random() * 500) + 1;
			$('#form-lokasi table').append("<tr><td class='countrow-lokasi' align='center'>#</td><td><input type='hidden' name='lokasi_id[]' value=''/><input type='hidden' name='tujuan_negara_id[]' value='62'/><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_provinsi_id[]', $list_auditee_provinsi, '', '', "class='form-control form-control-sm binput-provinsi' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_kabkota_id[]', $list_auditee_kabkota, '', '', "class='form-control form-control-sm binput-tujuan' style='width:100%;' required")) ?></td><td><input name='lokasi_detail[]' id='lokasi-detail-"+bcount_lokasi+"' class='form-control form-control-sm binput1' type='text' value='' placeholder='Masukan lokasi / alamat detail'/><input type='hidden' name='latlng[]' id='latlng-"+bcount_lokasi+"'/><input type='hidden' name='latitude[]' id='latitude-"+bcount_lokasi+"'/><input type='hidden' name='longitude[]' id='longitude-"+bcount_lokasi+"'/><input type='hidden' name='alamat[]' id='alamat-"+bcount_lokasi+"'/><input type='hidden' name='negara[]' id='negara-"+bcount_lokasi+"'/><input type='hidden' name='provinsi[]' id='provinsi-"+bcount_lokasi+"'/><input type='hidden' name='kabkota[]' id='kabkota-"+bcount_lokasi+"'/><input type='hidden' name='kecamatan[]' id='kecamatan-"+bcount_lokasi+"'/><input type='hidden' name='kelurahan[]' id='kelurahan-"+bcount_lokasi+"'/><input type='hidden' name='kode_pos[]' id='kode_pos-"+bcount_lokasi+"'/></td><td><a class='btn btn-sm btn-danger action-delete-lokasi' href='#'><i class='fa fa-trash'></i></a></td></tr>");
			$('#form-lokasi table tr:last').find('.binput-provinsi').attr('id', 'binput-provinsi-' + bcount_lokasi);
			$('#form-lokasi table tr:last').find('.binput-tujuan').attr('id', 'binput-tujuan-' + bcount_lokasi);
			$("#binput-provinsi-" + bcount_lokasi).select2();
			$("#binput-tujuan-" + bcount_lokasi).select2();
			nomorCounter_lokasi();

			$('#binput-provinsi-'+bcount_lokasi).on('change', function() {
				var tujuan_provinsi_id = $(this).val();
				var html = '<option value="0">Pilih Kabupaten / Kota</option>';
				$.ajax({
					type: "POST",
					url: "<?php echo site_url('/audit/manajemen/get_kabkota') ?>",
					dataType: "json",
					data: {
						tujuan_provinsi_id: tujuan_provinsi_id
					},
					success: function(json) {
						$.each(json, function(i, value) {
							html += '<option value="' + value.id + '">' + value.nama + '</option>';
						});
						$("#binput-tujuan-" + bcount_lokasi).html(html);
					},
				});
			});

			// var options = {
			// 	fields: ["formatted_address", "geometry", "name"],
			// 	strictBounds: false,
			// 	types: [],
			// };

			// var lokasi       = document.getElementById('lokasi-detail-'+bcount_lokasi);
			// var autocomplete = new google.maps.places.Autocomplete(lokasi, options);

			// google.maps.event.addListener(autocomplete, 'place_changed', function () {
			// 	var place     = autocomplete.getPlace();
			// 	setAddress(place, bcount_lokasi);
			// });

			nomorCounter_lokasi();
		});

		$('.action-add-lokasi-ln').bind('click', function(e) {
			e.preventDefault();
			var bcount_lokasi = Math.floor(Math.random() * 500) + 1;
			$('#form-lokasi-ln table').append("<tr><td class='countrow-lokasi-ln' align='center'>#</td><td><input type='hidden' name='lokasi_id[]' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_negara_id[]', $list_auditee_negara, '', '', "class='form-control form-control-sm binput-negara' style='width:100%;' required")) ?></td><td><input name='lokasi_detail[]' id='lokasi-detail-"+bcount_lokasi+"' class='form-control form-control-sm binput1' type='text' value='' placeholder='Masukan lokasi / alamat detail'/><input type='hidden' name='tujuan_provinsi_id[]' value='0'/><input type='hidden' name='tujuan_kabkota_id[]' value='0'/><input type='hidden' name='latlng[]' id='latlng-"+bcount_lokasi+"'/><input type='hidden' name='latitude[]' id='latitude-"+bcount_lokasi+"'/><input type='hidden' name='longitude[]' id='longitude-"+bcount_lokasi+"'/><input type='hidden' name='alamat[]' id='alamat-"+bcount_lokasi+"'/><input type='hidden' name='negara[]' id='negara-"+bcount_lokasi+"'/><input type='hidden' name='provinsi[]' id='provinsi-"+bcount_lokasi+"'/><input type='hidden' name='kabkota[]' id='kabkota-"+bcount_lokasi+"'/><input type='hidden' name='kecamatan[]' id='kecamatan-"+bcount_lokasi+"'/><input type='hidden' name='kelurahan[]' id='kelurahan-"+bcount_lokasi+"'/><input type='hidden' name='kode_pos[]' id='kode_pos-"+bcount_lokasi+"'/></td><td><a class='btn btn-sm btn-danger action-delete-lokasi-ln' href='#'><i class='fa fa-trash'></i></a></td></tr>");
			$('#form-lokasi-ln table tr:last').find('.binput-negara').attr('id', 'binput-negara-' + bcount_lokasi);
			$("#binput-negara-" + bcount_lokasi).select2();
			nomorCounter_lokasi_ln();

			// var options = {
			// 	fields: ["formatted_address", "geometry", "name"],
			// 	strictBounds: false,
			// 	types: [],
			// };

			// var lokasi       = document.getElementById('lokasi-detail-'+bcount_lokasi);
			// var autocomplete = new google.maps.places.Autocomplete(lokasi, options);

			// google.maps.event.addListener(autocomplete, 'place_changed', function () {
			// 	var place     = autocomplete.getPlace();
			// 	setAddress(place, bcount_lokasi);
			// });

			nomorCounter_lokasi_ln();
		});

		$("#form-lokasi").delegate("a.action-delete-lokasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-lokasi table tr').length > 1) {
				if (trdel.find('.binput-negara').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter_lokasi();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter_lokasi();
				}
			}
		});

		$("#form-lokasi-ln").delegate("a.action-delete-lokasi-ln", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-lokasi-ln table tr').length > 1) {
				if (trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter_lokasi_ln();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter_lokasi_ln();
				}
			}
		});

		$('.provinsi').on('change', function() {
			var tujuan_provinsi_id = $(this).val();
			var id = $(this).attr('id');
			var html = '<option value="0">Pilih Kabupaten / Kota</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_kabkota') ?>",
				dataType: "json",
				data: {
					tujuan_provinsi_id: tujuan_provinsi_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#tujuan-" + id).html(html);
				},
			});
		});

		<?php
		if ($internal_plan_id == '' || $internal_plan_id == '0') {
			
		} else {
			?>
			loadPerencanaan('<?=$internal_plan_id?>');
			<?php
		}
		?>

		// $("#internal_plan_id").on('change', function() {
		// 	var internal_plan_id = $(this).val();
		// 	if (internal_plan_id == 0)
		// 	{
		// 		$('#space-pk').html('');
		// 		$('#usulan_mak').val('');
		// 		$('#kode_kegiatan').val('');
		// 		$('#kode_kro').val('');
		// 		$('#kode_ro').val('');
		// 		$('#kode_komponen').val('');
		// 		$('#kode_subkomponen').val('');
		// 	}
		// 	else
		// 	{
		// 		loadPerencanaan(internal_plan_id);
		// 		getPerencanaan(internal_plan_id);
		// 	}
		// });
	});
</script>