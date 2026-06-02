<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_board" '); ?>
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-md">
			<div class="modal-content ffRoboto fs14">
				<div class="modal-header">
					<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body">
                    <div class="form-group row">
                        <div class="col-sm-4">Pelaksana Tugas</div>
                        <div class="col-sm-8">
                            <?= form_dropdown('sk_master_detail_id', $list_pelaksana, set_value('sk_master_detail_id', isset($default['sk_master_detail_id']) ? $default['sk_master_detail_id'] : $sk_master_detail_id), '', "id='sk_master_detail_id' class='form-control form-control-sm select2' style='width: 100%;margin-top: -5px;' required") ?>
                        </div>
                    </div>
					<div class="form-group row">
						<label class="col-sm-4">Periode Pembayaran</label>
						<div class="col-sm-3">
							<?= form_dropdown('periode_awal', $list_bulan, set_value('periode_awal', isset($default['periode_awal']) ? $default['periode_awal'] : $periode_awal), '', "id='periode_awal' class='form-control form-control-sm' style='width: 100%;' required") ?>
						</div>
						<div class="col-sm-2 text-center pt-1">
							s.d.
						</div>
						<div class="col-sm-3">
							<?= form_dropdown('periode_akhir', $list_bulan, set_value('periode_akhir', isset($default['periode_akhir']) ? $default['periode_akhir'] : $periode_akhir), '', "id='periode_akhir' class='form-control form-control-sm' style='width: 100%;' required") ?>
						</div>
					</div>
					<div class="form-group row">
                        <div class="col-sm-4">Jumlah Bulan</div>
                        <div class="col-sm-2">
							<input type="text" class="form-control form-control-sm" name="jangka_waktu" id="jangka_waktu" value="<?php if ($detail) { echo $detail->jangka_waktu; } else { echo 1; } ?>" placeholder="Jangka Waktu" readonly/>
                        </div>
                        <div class="col-sm-3 align-self-center">
							Bulan
                        </div>
                    </div>
					<div class="form-group row mb-0">
                        <div class="col-sm-4">Tarif PPH PS 21</div>
                        <div class="col-sm-2">
							<input type="number" class="form-control form-control-sm" name="tarif_pph21" id="tarif_pph21" value="<?php if ($detail) { echo $detail->tarif_pph21 * 1; } else { echo $master_detail->tarif_pph21 * 1; } ?>" placeholder="Tarif PPH PS 21" required/>
                        </div>
						<div class="col-sm-3 align-self-center">
							%
                        </div>
                    </div>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-6 pl-1">
								<button type="button" class="btn btn-sm btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-lg-6 pr-2">
								<input type="hidden" class="form-control" id="tahun_anggaran" name="tahun_anggaran" value="<?=$header->tahun_anggaran?>">
								<input type="hidden" class="form-control" id="sk_master_id" name="sk_master_id" value="<?=$sk_master_id?>">
								<input type="hidden" class="form-control" id="sk_master_detail_id" name="sk_master_detail_id" value="<?=$sk_master_detail_id?>">
								<input type="hidden" class="form-control" id="spj_sk_id" name="spj_sk_id" value="<?=$spj_sk_id?>">
								<input type="hidden" class="form-control" id="spj_sk_detail_id" name="spj_sk_detail_id" value="<?=$spj_sk_detail_id?>">
								<button onclick="return confirm('Apakah anda yakin data sudah benar?');" type="submit" id="simpan" class="btn btn-sm btn-block btn-success" name="simpan" value="simpan"><i class="fa fa-check"></i> Simpan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php echo form_close(); ?>
<script type="text/javascript">
	function hitungBulan(params) {
        var bulanAwal  = $('#periode_awal').val();
        var bulanAkhir = $('#periode_akhir').val();

        var jumlahBulan;
        if (bulanAwal == '' || bulanAkhir == '') {
            jumlahBulan = 1;
        } else {
            if (bulanAwal <= bulanAkhir) {
                jumlahBulan = bulanAkhir - bulanAwal + 1;
            } else {
                jumlahBulan = (12 - bulanAwal + 1) + bulanAkhir;
            }
        }
        $('#jangka_waktu').val(jumlahBulan);
    }
	
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#periode_awal').bind('change', function() {
			hitungBulan();
		});

		$('#periode_akhir').bind('change', function() {
			hitungBulan();
		});
	});
</script>