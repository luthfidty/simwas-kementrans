<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2" style="max-height: 500px;overflow: auto;">
				<div class="col-lg-12">
					<table class="table table-sm table-bordered table-hover" id="datatable" width="100%">
						<thead>
							<tr style="background: aliceblue;">
								<td align="center">No.</td>
								<td align="center">Nama</td>
								<td align="center">Hapus <input type="checkbox" name="hapus_all" value="1" class="form-control cb-hapus-all" style="width: 17px;height: 17px;cursor: pointer;" checked></td>
							</tr>
						</thead>
						<tbody>
							<?php
							$no_pelaksana  = 1;
							if ($data['detail_pelaksana']) 
							{
								foreach ($data['detail_pelaksana'] as $row) 
								{
									?>
									<tr>
										<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
										<td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row->nama?></td>
										<td align="center" class="tvalign"><input type="checkbox" name="cbhapus[]" id="cb-hapus-<?=$row->id?>" value="1" class="form-control cb-hapus" style="width: 16px;height: 16px;cursor: pointer;" checked><input type="hidden" name="hapus[]" class="ip-hapus" id="ip-hapus-<?=$row->id?>" value="1"><input type="hidden" name="spj_panjer_pelaksana_id[]" value="<?=$row->id?>"></td>
									</tr>
									<?php
								}
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<div class="row">
						<div class="col-lg-6 pl-1">
							<button type="button" class="btn btn-sm btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
						</div>
						<div class="col-lg-6 pr-2">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" class="form-control" id="spj_panjer_id" name="spj_panjer_id" value="<?=$spj_panjer_id?>">
							<button onclick="return confirm('Apakah anda yakin akan menghapus semua pengajuan SPJ ini?');" type="submit" id="submit" class="btn btn-sm btn-success" name="submit" value="submit" style="width: 100%;"><i class="fas fa-trash-alt"></i> Hapus</button>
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
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>