<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-presensi"'); ?>
<div class="modal fade" id="form-presensi-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-2" style="max-height: 80vh; overflow-y: auto;">
				<div class="col-lg-12">
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Kehadiran Sebagai <b class="fcred">*</b></label>
                        <div class="col-sm-8 ffRoboto">
                            <?=form_dropdown('peran',$list_peran,set_value('peran',isset($default['peran']) ? $default['peran'] : $detail->peran),'', "id='peran_form' class='form-control form-control-sm' style='width: 100%;' required")?>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Nama <b class="fcred">*</b></label>
                        <div class="col-sm-8 ffRoboto">
                            <input type="text" name="nama" id="nama_form" class="form-control form-control-sm" value="<?=$detail->nama?>" placeholder="Masukan nama.." required>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Jabatan <b class="fcred">*</b></label>
                        <div class="col-sm-8 ffRoboto">
                            <input type="text" name="jabatan" id="jabatan_form" class="form-control form-control-sm" value="<?=$detail->jabatan?>" placeholder="Masukan jabatan.." required>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Satuan Kerja/Instansi/Umum <b class="fcred">*</b></label>
                        <div class="col-sm-8 ffRoboto">
                            <input type="text" name="organisasi" id="organisasi_form" class="form-control form-control-sm" value="<?=$detail->organisasi?>" placeholder="Masukan Satuan Kerja/Instansi/Umum.." required>
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Email <span class="text-gray fs14 fw200">(Optional)</span></label>
                        <div class="col-sm-8 ffRoboto">
                            <input type="email" name="email" id="email_form" class="form-control form-control-sm" value="<?=$detail->email?>" placeholder="Masukan email..">
                        </div>
                    </div>
                    <div class="form-group row mb-2">
                        <label class="col-sm-4">Nomor Telepon/HP <span class="text-gray fs14 fw200">(Optional)</span></label>
                        <div class="col-sm-8 ffRoboto">
                            <input type="number" name="no_telp" id="no_telp_form" class="form-control form-control-sm" value="<?=$detail->no_telp?>" placeholder="08123xxxxxx">
                        </div>
                    </div>
                    <hr class="hr-dash mb-0">
                    <h4 class="ffSystemUi fw800 mb-0 fs16 text-center py-2 bg-aliceblue">Rincian Data Presensi & Seminar Kit</h4>
                    <hr class="hr-dash mt-0 mb-2">
                    <table class="table table-sm table-bordered mb-0">
                        <thead>
                            <tr>
                                <td>Kategori</td>
                                <td>Checklist</td>
                                <td>Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($detail_list as $row) {
                                ?>
                                <tr>
                                    <td><?=$row->kategori?></td>
                                    <td width="25%"><i class="fa fa-check-circle text-success mr-2"></i><?php if ($row->kategori == 'SEMINAR KIT') { echo 'Done'; } else { echo tanggal2($row->tanggal); } ?></td>
                                    <td align="center" width="1%"><button type="button" class="btn btn-sm btn-danger delete-presensi-detail" id="<?=$row->id?>" title="Hapus Presensi"><i class="fa fa-trash"></i></button></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
				</div>
			</div>
			<div class="modal-footer p-2 ffRoboto justify-content-between">
				<div class="col-sm-12">
					<div class="row">
						<div class="col-sm-6 pl-1">
							<button type="button" class="btn btn-danger fs14" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-sm-6 pr-2">
                            <input type="hidden" name="daftar_hadir_id" value="<?=$daftar_hadir_id?>">
                            <input type="hidden" name="pegawai_nama" value="<?=$pegawai_nama?>">
                            <button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" name="submit" value="submit" class="btn btn-success fs14 btn-block form-presensi-save"><img class="dnone form-presensi-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
    $(document).ready(function(){
        $("#form-presensi-modal").modal({
			show:true
		});

        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-end',
            showConfirmButton: false,
            timer: 3000
        });
        
        $("#form-presensi").on("submit", function(e) {
			var form     = $('#form-presensi')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/presensi_update';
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
					$('.form-presensi-loading').show(); 
					$('.form-presensi-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form-presensi-modal').modal('hide');
					    loadPresensi('<?=$internal_id?>');
					} else {
						setTimeout(function(){ 
							$('.form-presensi-loading').hide(); 
							$('.form-presensi-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

        $('.delete-presensi-detail').on('click', function(e) {
			var id = $(this).attr('id');
			var setuju = confirm('Apakah anda yakin akan menghapus data ini?');
            if(setuju==true) {
                deletePresensiDetail(id);
            }
			e.preventDefault();
		});
	});
</script>
