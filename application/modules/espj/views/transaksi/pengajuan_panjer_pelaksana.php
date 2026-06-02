<div class="modal fade" id="form_modal_pelaksana">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> <b class="ffSystemUi text-orange"><?php if ($detail_pelaksana) { echo ' '.$detail_pelaksana->nama; } else { echo ' '.$st_pelaksana->eksternal_nama; } ?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<?php
				if (!$internal_auditor_id) {
					?>
					<div class="form-group row mb-3 mt-3">
						<label class="col-sm-2">Nama Pelaksana</label>
						<div class="col-sm-3">
							<?= form_dropdown('internal_auditor_id', $list_pelaksana, set_value('internal_auditor_id', isset($default['internal_auditor_id']) ? $default['internal_auditor_id'] : $internal_auditor_id), '', "id='internal_auditor_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
						</div>
					</div>
					<?php
				}
				?>
                <div class="form-group row mb-3 mt-3">
                    <label class="col-sm-2 col-form-label">Tanggal Pelaksanaan</label>
                    <div class="col-sm-5">
                        <div class="input-group date" id="tanggal_penugasan" data-target-input="nearest">
                            <input type="text" value="<?=$detail_pelaksana->date?>" name="tanggal_penugasan" class="form-control form-control-sm datepicker-input tanggal_penugasan" data-target="#tanggal_penugasan" placeholder="Tanggal Penugasan" required/>
                            <div class="input-group-append" data-target="#tanggal_penugasan" data-toggle="datepicker">
                                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <script type="text/javascript">
                    $(document).ready(function() {
                        <?php
                        if ($detail_pelaksana) {
                            ?>
                            var data = <?= json_encode(explode(',', $detail_pelaksana->date)); ?>;
                            <?php
                        } else {
                            ?>
                            var data = ['<?=$list_tanggal?>'];
                            <?php
                        }
                        ?>
                        var start_date = '<?=$detail->start_date?>';
                        var end_date   = '<?=$detail->end_date?>';
                        $('#tanggal_penugasan').datepicker({
                            format: "yyyy-mm-dd",
                            multidate: true,
                            todayHighlight: true,
                            startDate : start_date,
                            endDate   : end_date
                        }).on('changeDate', function(e) {
                            var jumlah_hari = e.dates.length;
                        });
                        $('#tanggal_penugasan').datepicker('setDates', data);
                    });
                </script>
                <div class="form-group row mb-3">
                    <label class="col-sm-2">Lokasi Tujuan</label>
                    <div class="col-sm-3">
                        <?= form_dropdown('internal_lokasi_id', $list_lokasi, set_value('internal_lokasi_id', isset($default['internal_lokasi_id']) ? $default['internal_lokasi_id'] : $internal_lokasi_id), '', "id='internal_lokasi_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <label class="col-sm-12">Rincian Biaya Sesuai SBM</label>
                    <div class="col-sm-12">
                        <h6 class="header-bluesky fs14">A. BIAYA TRANSPORTASI <span class="action-add-transportasi float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                    </div>
                    <div class="col-sm-12 mt-2" style="overflow:auto;">
                        <div id="form-transportasi">
                            <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                                <tr>
                                    <td align="center" width="1%">No</td>
                                    <td align="center" width="20%">Jenis Transportasi</td>
                                    <td align="center" width="5%">Pax</td>
                                    <td align="center" width="5%">Paket</td>
                                    <td align="center" width="15%">Biaya</td>
                                    <td align="center" width="15%">Jumlah</td>
                                    <td align="center" width="30%">Keterangan</td>
                                    <td width="1%">Aksi</td>
                                </tr>
                                <?php
                                $no = 1;
                                foreach ($result_transport as $row_transport) {
                                    $ttransport += $row_transport->total;
                                    ?>
			                        <tr>
                                        <td class="countrow-transportasi" align="center" width="1%"><?=$no++?>.</td>
                                        <td>
                                            <input type="hidden" value="<?=$row_transport->id?>" name="pelaksana_detail_id[]" />
                                            <?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_transport[]', $list_jenis_transport, $row_transport->jenis_transport, '', "class='form-control form-control-sm get-transportasi' id='metode-transportasi-$row_transport->id' style='width:100%;' required")) ?>
                                            <input name="sbm_kategori_id[]" type="hidden" value="<?=$row_transport->sbm_kategori_id?>"/>
                                            <input name="spj_kategori_id[]" type="hidden" value="<?=$row_transport->spj_kategori_id?>"/>
                                            <input name="jenis_biaya[]" type="hidden" value="<?=$row_transport->jenis_biaya?>"/>
                                            <input name="rincian[]" class="brincian" id="rincian-transportasi-<?=$row_transport->id?>" type="hidden" value="<?=$row_transport->rincian?>"/>
                                        </td>
                                        <td><input type="text" alt="integer" name="jumlah_pax[]" id="pax-transportasi-<?=$row_transport->id?>" value="<?=$row_transport->jumlah_pax * 1?>" class="form-control form-control-sm pax-transportasi" placeholder="Pax" required/></td>
                                        <td><input type="text" alt="integer" name="jumlah_hari[]" id="hari-transportasi-<?=$row_transport->id?>" value="<?=$row_transport->jumlah_hari * 1?>" class="form-control form-control-sm hari-transportasi" placeholder="Paket" required/></td>
                                        <td><input type="text" alt="integer" name="nominal[]" id="biaya-transportasi-<?=$row_transport->id?>" value="<?=rupiah2($row_transport->nominal)?>" class="form-control form-control-sm biaya-transportasi" placeholder="Biaya / Harga" required/></td>
                                        <td><input type="text" alt="integer" name="total[]" id="jumlah-transportasi-<?=$row_transport->id?>" value="<?=rupiah2($row_transport->total)?>" class="form-control form-control-sm jumlah-transportasi" placeholder="Jumlah" readonly required/></td>
                                        <td><?= str_replace(array("\r", "\n"), '', form_dropdown('keterangan[]', $list_keterangan, $row_transport->keterangan, '', "class='form-control form-control-sm' style='width:100%;' required")) ?></td>
                                        <td width="1%">
                                            <a class="btn btn-sm btn-danger action-delete-transportasi" href="#"><i class="fa fa-times"></i></a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td><input type="text" class="form-control form-control-sm total" id="total-transportasi" value="<?=$ttransport * 1?>" alt="integer" readonly></td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h6 class="header-bluesky fs14">B. UANG HARIAN <span class="action-add-harian float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                    </div>
                    <div class="col-sm-12 mt-2" style="overflow:auto;">
                        <div id="form-harian">
                            <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                                <tr>
                                    <td align="center" width="1%">No</td>
                                    <td align="center" width="20%">Kategori</td>
                                    <td align="center" width="5%">Pax</td>
                                    <td align="center" width="5%">Hari</td>
                                    <td align="center" width="15%">Biaya</td>
                                    <td align="center" width="15%">Jumlah</td>
                                    <td align="center" width="30%">Keterangan</td>
                                    <td width="1%">Aksi</td>
                                </tr>
                                <?php
                                $no = 1;
                                foreach ($result_uangharian as $row_uangharian) {
                                    $tuangharian += $row_uangharian->total;
                                    ?>
			                        <tr>
                                        <td class="countrow-harian" align="center" width="1%"><?=$no++?>.</td>
                                        <td>
                                            <input type="hidden" value="<?=$row_uangharian->id?>" name="pelaksana_detail_id[]" />
                                            <?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, $row_uangharian->spj_kategori_id, '', "class='form-control form-control-sm get-harian' id='metode-harian-$row_uangharian->id' style='width:100%;' required")) ?>
                                            <input name="sbm_kategori_id[]" type="hidden" value="<?=$row_uangharian->sbm_kategori_id?>"/>
                                            <input name="jenis_transport[]" type="hidden" value="<?=$row_uangharian->jenis_transport?>"/>
                                            <input name="jenis_biaya[]" type="hidden" value="<?=$row_uangharian->jenis_biaya?>"/>
                                            <input name="rincian[]" class="brincian" id="rincian-harian-<?=$row_uangharian->id?>" type="hidden" value="<?=$row_uangharian->rincian?>"/>
                                        </td>
                                        <td><input type="text" alt="integer" name="jumlah_pax[]" id="pax-harian-<?=$row_uangharian->id?>" value="<?=$row_uangharian->jumlah_pax * 1?>" class="form-control form-control-sm pax-harian" placeholder="Pax" required/></td>
                                        <td><input type="text" alt="integer" name="jumlah_hari[]" id="hari-harian-<?=$row_uangharian->id?>" value="<?=$row_uangharian->jumlah_hari * 1?>" class="form-control form-control-sm hari-harian" placeholder="Paket" required/></td>
                                        <td><input type="text" alt="integer" name="nominal[]" id="biaya-harian-<?=$row_uangharian->id?>" value="<?=rupiah2($row_uangharian->nominal)?>" class="form-control form-control-sm biaya-harian" placeholder="Biaya / Harga" required/></td>
                                        <td><input type="text" alt="integer" name="total[]" id="jumlah-harian-<?=$row_uangharian->id?>" value="<?=rupiah2($row_uangharian->total)?>" class="form-control form-control-sm jumlah-harian" placeholder="Jumlah" readonly required/></td>
                                        <td><input type="text" name="keterangan[]" id="keterangan-harian-<?=$row_uangharian->id?>" value="<?=$row_uangharian->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/></td>
                                        <td width="1%"><a class="btn btn-sm btn-danger action-delete-harian" href="#"><i class="fa fa-times"></i></a></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td><input type="text" class="form-control form-control-sm total" id="total-harian" value="<?=$tuangharian * 1?>" alt="integer" readonly></td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h6 class="header-bluesky fs14">C. PENGINAPAN <span class="action-add-penginapan float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                    </div>
                    <div class="col-sm-12 mt-2" style="overflow:auto;">
                        <div id="form-penginapan">
                            <table class="table table-sm table-bordered m-0 mb-3" width="100%">
                                <tr>
                                    <td align="center" width="1%">No</td>
                                    <td align="center" width="20%">Kategori</td>
                                    <td align="center" width="5%">Pax</td>
                                    <td align="center" width="5%">Malam</td>
                                    <td align="center" width="15%">Biaya</td>
                                    <td align="center" width="15%">Jumlah</td>
                                    <td align="center" width="30%">Keterangan</td>
                                    <td width="1%">Aksi</td>
                                </tr>
                                <?php
                                $no = 1;
                                foreach ($result_penginapan as $row_penginapan) {
                                    $tpenginapan += $row_penginapan->total;
                                    ?>
			                        <tr>
                                        <td class="countrow-penginapan" align="center" width="1%"><?=$no++?>.</td>
                                        <td>
                                            <input type="hidden" value="<?=$row_penginapan->id?>" name="pelaksana_detail_id[]" />
                                            <input name="rincian[]" class="form-control form-control-sm brincian" type="text" value="<?=$row_penginapan->rincian?>" readonly/>
                                            <input name="spj_kategori_id[]" type="hidden" value="<?=$row_penginapan->spj_kategori_id?>"/>
                                            <input name="sbm_kategori_id[]" type="hidden" value="<?=$row_penginapan->sbm_kategori_id?>"/>
                                            <input name="jenis_transport[]" type="hidden" value="<?=$row_penginapan->jenis_transport?>"/>
                                            <input name="jenis_biaya[]" type="hidden" value="<?=$row_penginapan->jenis_biaya?>"/>
                                        </td>
                                        <td><input type="text" alt="integer" name="jumlah_pax[]" id="pax-penginapan-<?=$row_penginapan->id?>" value="<?=$row_penginapan->jumlah_pax * 1?>" class="form-control form-control-sm pax-penginapan" placeholder="Pax" required/></td>
                                        <td><input type="text" alt="integer" name="jumlah_hari[]" id="hari-penginapan-<?=$row_penginapan->id?>" value="<?=$row_penginapan->jumlah_hari * 1?>" class="form-control form-control-sm hari-penginapan" placeholder="Paket" required/></td>
                                        <td><input type="text" alt="integer" name="nominal[]" id="biaya-penginapan-<?=$row_penginapan->id?>" value="<?=rupiah2($row_penginapan->nominal)?>" class="form-control form-control-sm biaya-penginapan" placeholder="Biaya / Harga" required/></td>
                                        <td><input type="text" alt="integer" name="total[]" id="jumlah-penginapan-<?=$row_penginapan->id?>" value="<?=rupiah2($row_penginapan->total)?>" class="form-control form-control-sm jumlah-penginapan" placeholder="Jumlah" readonly required/></td>
                                        <td><input type="text" name="keterangan[]" id="keterangan-penginapan-<?=$row_penginapan->id?>" value="<?=$row_penginapan->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/></td>
                                        <td width="1%"><a class="btn btn-sm btn-danger action-delete-penginapan" href="#"><i class="fa fa-times"></i></a></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td><input type="text" class="form-control form-control-sm total" id="total-penginapan" value="<?=$tpenginapan * 1?>" alt="integer" readonly></td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h6 class="header-bluesky fs14">D. BIAYA LAIN LAIN <span class="action-add-lain float-right mr-1" style="cursor: pointer;"><b><i class="fa fa-plus"></i></b></span></h6>
                    </div>
                    <div class="col-sm-12 mt-2" style="overflow:auto;">
                        <div id="form-lain">
                            <table class="table table-sm table-bordered m-0" width="100%">
                                <tr>
                                    <td align="center" width="1%">No</td>
                                    <td align="center" width="20%">Kategori</td>
                                    <td align="center" width="5%">Pax</td>
                                    <td align="center" width="5%">Paket</td>
                                    <td align="center" width="15%">Biaya</td>
                                    <td align="center" width="15%">Jumlah</td>
                                    <td align="center" width="30%">Keterangan</td>
                                    <td width="1%">Aksi</td>
                                </tr>
                                <?php
                                $no = 1;
                                foreach ($result_lain as $row_lain) {
                                    $tlain += $row_lain->total;
                                    ?>
			                        <tr>
                                        <td class="countrow-lain" align="center" width="1%"><?=$no++?>.</td>
                                        <td>
                                            <input type="hidden" value="<?=$row_lain->id?>" name="pelaksana_detail_id[]" />
                                            <?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_biaya[]', $list_jenis_biaya, $row_lain->jenis_biaya, '', "class='form-control form-control-sm get-lain' id='metode-lain-$row_lain->id' style='width:100%;' required")) ?>
                                            <input name="sbm_kategori_id[]" type="hidden" value="<?=$row_lain->sbm_kategori_id?>"/>
                                            <input name="spj_kategori_id[]" type="hidden" value="<?=$row_lain->spj_kategori_id?>"/>
                                            <input name="jenis_transport[]" type="hidden" value="<?=$row_lain->jenis_transport?>"/>
                                            <input name="rincian[]" class="brincian" id="rincian-lain-<?=$row_lain->id?>" type="hidden" value="<?=$row_lain->rincian?>"/>
                                        </td>
                                        <td><input type="text" alt="integer" name="jumlah_pax[]" id="pax-lain-<?=$row_lain->id?>" value="<?=$row_lain->jumlah_pax * 1?>" class="form-control form-control-sm pax-lain" placeholder="Pax" required/></td>
                                        <td><input type="text" alt="integer" name="jumlah_hari[]" id="hari-lain-<?=$row_lain->id?>" value="<?=$row_lain->jumlah_hari * 1?>" class="form-control form-control-sm hari-lain" placeholder="Paket" required/></td>
                                        <td><input type="text" alt="integer" name="nominal[]" id="biaya-lain-<?=$row_lain->id?>" value="<?=rupiah2($row_lain->nominal)?>" class="form-control form-control-sm biaya-lain" placeholder="Biaya / Harga" required/></td>
                                        <td><input type="text" alt="integer" name="total[]" id="jumlah-lain-<?=$row_lain->id?>" value="<?=rupiah2($row_lain->total)?>" class="form-control form-control-sm jumlah-lain" placeholder="Jumlah" readonly required/></td>
                                        <td><input type="text" name="keterangan[]" id="keterangan-lain-<?=$row_lain->id?>" value="<?=$row_lain->keterangan?>" class="form-control form-control-sm" placeholder="Keterangan"/></td>
                                        <td width="1%"><a class="btn btn-sm btn-danger action-delete-lain" href="#"><i class="fa fa-times"></i></a></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" align="center" class="tvalign">Total</td>
                                        <td><input type="text" class="form-control form-control-sm total" id="total-lain" value="<?=$tlain * 1?>" alt="integer" readonly></td>
                                        <td colspan="2">&nbsp;</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-8">
                        &nbsp;
                    </div>
                    <div class="col-sm-4">
                        <div class="card p-2 mt-3 mb-0" style="border: 1px dashed green;background: aliceblue;">
                            <span class="fcgreen fs20" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b id="grandtotal" class="float-right"><?=rupiah($ttransport + $tuangharian + $tpenginapan + $tlain)?></b></span>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$internal_id?>" name="internal_id"/>
				<?php
				if ($internal_auditor_id) {
					?>
                	<input type="hidden" value="<?=$internal_auditor_id?>" name="internal_auditor_id"/>
					<?php
				}
				?>
                <input type="hidden" value="<?=$spj_panjer_id?>" name="spj_panjer_id"/>
                <input type="hidden" value="<?=$spj_panjer_pelaksana_id?>" name="spj_panjer_pelaksana_id"/>
                <input type="hidden" value="<?=$header->status?>" name="status"/>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-sm btn-success btn-md btn-block fs16 fw800" name="submit" value="submit">Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>
<script type="text/javascript">
	// MAPPING UANG HARIAN
	function get_mapping_harian(kabkota_id, spj_kategori_id, idDiv) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/espj/admin/get_mapping_harian') ?>",
			dataType: "json",
			data: {
				kabkota_id: kabkota_id,
				spj_jenis_id: 'ALL',
				spj_kategori_id: spj_kategori_id,
				tahun: '<?=$detail->tahun?>'
			},
			success: function(dt) {
				console.log(kabkota_id, spj_kategori_id, dt);
				if (dt.status == 'success') {
					$("#biaya-harian-"+idDiv).val(toRp(dt.data['nominal'] * 1));
				} else {
					$("#biaya-harian-"+idDiv).val(0);
				}
				hitungHarian(idDiv);
			},
		});
	}

	function nomorCost(kategori) {
		$('#form-'+kategori+' table tr td.countrow-'+kategori).each(function(index) {
			var rowIndex = $(this).parent().index('#form-'+kategori+' table tr');
			$(this).html(rowIndex+'.');
		});
	}

	function deleteCost(kategori, trdel) {
		if ($('#form-'+kategori+' table tr').length > 1) {
			if (trdel.find('.brincian').val()) {
				var setuju = confirm('Anda Yakin Menghapus Data?');
				if (setuju == true) {
					trdel.closest("tr").remove();
					nomorCost(kategori);
					hitungTotalTransportasi();
					hitungTotalHarian();
					hitungTotalPenginapan();
					hitungTotalLain();
				}
			} else {
				trdel.closest("tr").remove();
				nomorCost(kategori);
				hitungTotalTransportasi();
				hitungTotalHarian();
				hitungTotalPenginapan();
				hitungTotalLain();
			}
		}
	}

	function toRp(angka) {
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

	// TRANSPORTASI
	function hitungTransportasi(id) {
		var pax_transportasi    = $("#pax-transportasi-"+id).val().replace(/\./g, "") * 1;
		var hari_transportasi   = $("#hari-transportasi-"+id).val().replace(/\./g, "") * 1;
		var biaya_transportasi  = $("#biaya-transportasi-"+id).val().replace(/\./g, "") * 1;
		var jumlah_transportasi = $("#jumlah-transportasi-"+id).val(toRp(pax_transportasi * (hari_transportasi * biaya_transportasi)));
		hitungTotalTransportasi();
	}

	function hitungTotalTransportasi() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-transportasi');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-transportasi').value=toRp(total);
		hitungTotalALL();
	}

	// UANG HARIAN
	function hitungHarian(id) {
		var pax_harian    = $("#pax-harian-"+id).val().replace(/\./g, "") * 1;
		var hari_harian   = $("#hari-harian-"+id).val().replace(/\./g, "") * 1;
		var biaya_harian  = $("#biaya-harian-"+id).val().replace(/\./g, "") * 1;
		var jumlah_harian = $("#jumlah-harian-"+id).val(toRp(pax_harian * (hari_harian * biaya_harian)));
		hitungTotalHarian();
	}

	function hitungTotalHarian() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-harian');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-harian').value=toRp(total);
		hitungTotalALL();
	}

	// PENGINAPAN
	function hitungPenginapan(id) {
		var pax_penginapan    = $("#pax-penginapan-"+id).val().replace(/\./g, "") * 1;
		var hari_penginapan   = $("#hari-penginapan-"+id).val().replace(/\./g, "") * 1;
		var biaya_penginapan  = $("#biaya-penginapan-"+id).val().replace(/\./g, "") * 1;
		var jumlah_penginapan = $("#jumlah-penginapan-"+id).val(toRp(pax_penginapan * (hari_penginapan * biaya_penginapan)));
		hitungTotalPenginapan();
	}

	function hitungTotalPenginapan() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-penginapan');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-penginapan').value=toRp(total);
		hitungTotalALL();
	}

	// BIAYA LAIN LAIN
	function hitungLain(id) {
		var pax_lain    = $("#pax-lain-"+id).val().replace(/\./g, "") * 1;
		var hari_lain   = $("#hari-lain-"+id).val().replace(/\./g, "") * 1;
		var biaya_lain  = $("#biaya-lain-"+id).val().replace(/\./g, "") * 1;
		var jumlah_lain = $("#jumlah-lain-"+id).val(toRp(pax_lain * (hari_lain * biaya_lain)));
		hitungTotalLain();
	}

	function hitungTotalLain() {
		var total = 0;
		var cusid_ele = document.getElementsByClassName('jumlah-lain');
		for (var i = 0; i < cusid_ele.length; ++i) {
			if (!isNaN(parseInt(cusid_ele[i].value.replace(/\./g, "") * 1)) )
				total += parseInt(cusid_ele[i].value.replace(/\./g, "") * 1);
		}
		document.getElementById('total-lain').value=toRp(total);
		hitungTotalALL();
	}

	// PERHITUNGAN KESELURUHAN PENGAJUAN
	function hitungTotalALL() {
		var grandtotal = 0;
		var totid_ele = document.getElementsByClassName('total');
		for (var i = 0; i < totid_ele.length; ++i) {
			if (!isNaN(parseInt(totid_ele[i].value.replace(/\./g, "") * 1)) )
				grandtotal += parseInt(totid_ele[i].value.replace(/\./g, "") * 1);
		}
		$("#grandtotal").html(toRp(grandtotal));
	}

	$(document).ready(function () {
        $("#form_modal_pelaksana").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal_pelaksana') 
		});

        $('.get-transportasi').on('change', function() {
            var id = $(this).attr('id').split('-')[2];
            var metode_transportasi = $("#metode-transportasi-"+id+" option:selected").text();
            $("#rincian-transportasi-"+id).val(metode_transportasi);
        });

        $('.get-harian').on('change', function() {
            var id = $(this).attr('id').split('-')[2];
            var metode_harian = $("#metode-harian-"+id+" option:selected").text();
            $("#rincian-harian-"+id).val(metode_harian);

            var spj_kategori_id = $(this).val();
            var kabkota_id      = $("#internal_lokasi_id").val();
            get_mapping_harian(kabkota_id, spj_kategori_id, id);
        });

        $('.get-lain').on('change', function() {
            var id = $(this).attr('id').split('-')[2];
            var metode_lain = $("#metode-lain-"+id+" option:selected").text();
            $("#rincian-lain-"+id).val(metode_lain);
        });

		$('input[type="text"]').setMask();

		// TRANSPORTASI
		$('.action-add-transportasi').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-transportasi table').append("<tr><td class='countrow-transportasi' align='center' width='1%'>#</td><td><input type='hidden' value='' name='pelaksana_detail_id[]' /><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_transport[]', $list_jenis_transport, '', '', "class='form-control form-control-sm metode-transportasi' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='1'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-transportasi-"+bcount+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-transportasi-"+bcount+"' value='1' class='form-control form-control-sm pax-transportasi' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-transportasi-"+bcount+"' value='1' class='form-control form-control-sm hari-transportasi' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-transportasi-"+bcount+"' value='' class='form-control form-control-sm biaya-transportasi' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-transportasi-"+bcount+"' value='' class='form-control form-control-sm jumlah-transportasi' placeholder='Jumlah' readonly required/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('keterangan[]', $list_keterangan, '', '', "class='form-control form-control-sm' style='width:100%;' required")) ?></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-transportasi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-transportasi table tbody tr:last').find('.metode-transportasi').attr('id', 'metode-transportasi-' + bcount);
			$('#metode-transportasi-'+bcount).on('change', function() {
				var metode_transportasi = $("#metode-transportasi-"+bcount+" option:selected").text();
				$("#rincian-transportasi-"+bcount).val(metode_transportasi);
			});
			$('input[type="text"]').setMask();
			nomorCost('transportasi');
		});

		$("#form-transportasi").delegate("a.action-delete-transportasi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('transportasi', trdel);
		});

		$('body').on('keyup', '.pax-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.hari-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		$('body').on('keyup', '.biaya-transportasi', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungTransportasi(id);
		});

		// UANG HARIAN
		$('.action-add-harian').bind('click', function(e) {
			e.preventDefault();
			var bcount2 = Math.floor(Math.random() * 500) + 1;
			$('#form-harian table').append("<tr><td class='countrow-harian' align='center' width='1%'>#</td><td><input type='hidden' value='' name='pelaksana_detail_id[]' /><?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id[]', $list_spj_kategori, '', '', "class='form-control form-control-sm metode-harian' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='2'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-harian-"+bcount2+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-harian-"+bcount2+"' value='1' class='form-control form-control-sm pax-harian' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-harian-"+bcount2+"' value='<?=$jumlah_hari?>' class='form-control form-control-sm hari-harian' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-harian-"+bcount2+"' value='' class='form-control form-control-sm biaya-harian' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-harian-"+bcount2+"' value='' class='form-control form-control-sm jumlah-harian' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-harian-"+bcount2+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-harian' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-harian table tbody tr:last').find('.metode-harian').attr('id', 'metode-harian-' + bcount2);
			$('#metode-harian-'+bcount2).on('change', function() {
				var metode_harian = $("#metode-harian-"+bcount2+" option:selected").text();
				$("#rincian-harian-"+bcount2).val(metode_harian);

				var spj_kategori_id = $(this).val();
				var kabkota_id      = $("#internal_lokasi_id").val();
				get_mapping_harian(kabkota_id, spj_kategori_id, bcount2);
			});
			$('input[type="text"]').setMask();
			nomorCost('harian');
		});

		$("#form-harian").delegate("a.action-delete-harian", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('harian', trdel);
		});

		$('body').on('keyup', '.pax-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.hari-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		$('body').on('keyup', '.biaya-harian', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungHarian(id);
		});

		// PENGINAPAN
		$('.action-add-penginapan').bind('click', function(e) {
			e.preventDefault();
			var bcount3 = Math.floor(Math.random() * 500) + 1;
			$('#form-penginapan table').append("<tr><td class='countrow-penginapan' align='center' width='1%'>#</td><td><input type='hidden' value='' name='pelaksana_detail_id[]' /><input name='rincian[]' class='form-control form-control-sm brincian' type='text' value='Biaya Penginapan' readonly/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='sbm_kategori_id[]' type='hidden' value='3'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='jenis_biaya[]' type='hidden' value='0'/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-penginapan-"+bcount3+"' value='1' class='form-control form-control-sm pax-penginapan' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-penginapan-"+bcount3+"' value='<?php if ($jumlah_hari > 1) { echo $jumlah_hari - 1; } else { echo '1'; } ?>' class='form-control form-control-sm hari-penginapan' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-penginapan-"+bcount3+"' value='' class='form-control form-control-sm biaya-penginapan' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-penginapan-"+bcount3+"' value='' class='form-control form-control-sm jumlah-penginapan' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-penginapan-"+bcount3+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-penginapan' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('input[type="text"]').setMask();
			nomorCost('penginapan');
		});

		$("#form-penginapan").delegate("a.action-delete-penginapan", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('penginapan', trdel);
		});

		$('body').on('keyup', '.pax-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		$('body').on('keyup', '.hari-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		$('body').on('keyup', '.biaya-penginapan', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungPenginapan(id);
		});

		// BIAYA LAIN LAIN
		$('.action-add-lain').bind('click', function(e) {
			e.preventDefault();
			var bcount4 = Math.floor(Math.random() * 500) + 1;
			$('#form-lain table').append("<tr><td class='countrow-lain' align='center' width='1%'>#</td><td><input type='hidden' value='' name='pelaksana_detail_id[]' /><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_biaya[]', $list_jenis_biaya, '', '', "class='form-control form-control-sm metode-lain' style='width:100%;' required")) ?><input name='sbm_kategori_id[]' type='hidden' value='7'/><input name='spj_kategori_id[]' type='hidden' value='0'/><input name='jenis_transport[]' type='hidden' value='0'/><input name='rincian[]' class='brincian' id='rincian-lain-"+bcount4+"' type='hidden' value=''/></td><td><input type='text' alt='integer' name='jumlah_pax[]' id='pax-lain-"+bcount4+"' value='1' class='form-control form-control-sm pax-lain' placeholder='Pax' required/></td><td><input type='text' alt='integer' name='jumlah_hari[]' id='hari-lain-"+bcount4+"' value='1' class='form-control form-control-sm hari-lain' placeholder='Paket' required/></td><td><input type='text' alt='integer' name='nominal[]' id='biaya-lain-"+bcount4+"' value='' class='form-control form-control-sm biaya-lain' placeholder='Biaya / Harga' required/></td><td><input type='text' alt='integer' name='total[]' id='jumlah-lain-"+bcount4+"' value='' class='form-control form-control-sm jumlah-lain' placeholder='Jumlah' readonly required/></td><td><input type='text' name='keterangan[]' id='keterangan-lain-"+bcount4+"' value='' class='form-control form-control-sm' placeholder='Keterangan'/></td><td width='1%'><a class='btn btn-sm btn-danger action-delete-lain' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-lain table tbody tr:last').find('.metode-lain').attr('id', 'metode-lain-' + bcount4);
			$('#metode-lain-'+bcount4).on('change', function() {
				var metode_lain = $("#metode-lain-"+bcount4+" option:selected").text();
				$("#rincian-lain-"+bcount4).val(metode_lain);
			});
			$('input[type="text"]').setMask();
			nomorCost('lain');
		});

		$("#form-lain").delegate("a.action-delete-lain", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			deleteCost('lain', trdel);
		});

		$('body').on('keyup', '.pax-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});

		$('body').on('keyup', '.hari-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});

		$('body').on('keyup', '.biaya-lain', function() {
			var id = $(this).attr('id').split("-")[2];
			hitungLain(id);
		});
	});
</script>