<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php
$bulan_awal = isset($result->periode_awal) ? (int)date('m', strtotime($result->periode_awal)) : 1;
$bulan_akhir = isset($result->periode_akhir) ? (int)date('m', strtotime($result->periode_akhir)) : 1;
if ($bulan_awal == '' || $bulan_akhir == '') {
    $jangka_waktu = 1;
} else {
    if ($bulan_awal <= $bulan_akhir) {
        $jangka_waktu = $bulan_akhir - $bulan_awal + 1;
    } else {
        $jangka_waktu = (12 - $bulan_awal + 1) + $bulan_akhir;
    }
}
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2" style="max-height: 500px;overflow: auto;">
				<div class="col-sm-12">
					<div class="form-group row mb-2">
                        <label class="col-sm-12 col-form-label">Periode Pembayaran</label>
                        <div class="col-sm-4">
                            <?= form_dropdown('periode_awal', $list_bulan, set_value('periode_awal', isset($default['periode_awal']) ? $default['periode_awal'] : date('m', strtotime($result->periode_awal))), '', "id='periode_awal' class='form-control form-control-sm' style='width: 100%;' required") ?>
                        </div>
                        <div class="col-sm-1 text-center pt-1">
                            s.d.
                        </div>
                        <div class="col-sm-4">
                            <?= form_dropdown('periode_akhir', $list_bulan, set_value('periode_akhir', isset($default['periode_akhir']) ? $default['periode_akhir'] : date('m', strtotime($result->periode_akhir))), '', "id='periode_akhir' class='form-control form-control-sm' style='width: 100%;' required") ?>
                        </div>
                        <div class="col-sm-3 d-flex justify-content-end">
                            <input type="text" class="form-control form-control-sm w-50 mr-2" name="jangka_waktu" id="jangka_waktu" value="<?= $jangka_waktu ?>" placeholder="Jangka Waktu" readonly/><b class="mt-1">Bulan</b>
                        </div>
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
							<input type="hidden" class="form-control" id="spj_sk_id" name="spj_sk_id" value="<?=$spj_sk_id?>">
							<button onclick="return confirm('Apakah anda yakin akan mengubah periode pengajuan SPJ?');" type="submit" id="submit" class="btn btn-sm btn-success" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<?php echo form_close() ?>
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

        $('#periode_awal').bind('change', function() {
			hitungBulan();
		});

		$('#periode_akhir').bind('change', function() {
			hitungBulan();
		});
	});
</script>