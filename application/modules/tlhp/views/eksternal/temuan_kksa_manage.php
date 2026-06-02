<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group mb-0 row">
					<div class="col-sm-12">
						<h6 class="header-bluesky">Daftar <?=$kategori?> Temuan <span class="float-right action-add"><b><i class="fa fa-plus"></i></b> Add</span></h6>
					</div>
					<div class="col-sm-12 mt-2">
						<div id="form-kksa">
							<table class="table table-sm table-bordered m-0 fs14" width="100%">
								<tr>
									<td align="center" width="4%">No</td>
									<td align="center"><?=$kategori?></td>
									<td width="3%">Aksi</td>
								</tr>
								<?php
								$no = 1;
								foreach ($detail as $row) {
									?>
									<tr>
										<td align="center" width="4%" class="countrow"><?=$no++?></td>
										<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required><?=$row->deskripsi?></textarea></td>
										<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
									</tr>
									<?php
								}
								?>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="kategori" value="<?=$kategori?>">
				<input type="hidden" name="eksternal_id" value="<?=$eksternal_id?>">
				<input type="hidden" name="eksternal_temuan_id" value="<?=$eksternal_temuan_id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-sm btn-success" name="submit" value="submit">Simpan <i class="fa fa-check"></i></button>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 200,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-kksa table').append(
				'<tr>'+
				'<td align="center" width="4%" class="countrow">#</td>'+
				'<td><input type="hidden" name="id[]" value=""/><textarea name="deskripsi[]" class="form-control form-control-sm textarea" placeholder="Isian deskripsi..." required></textarea></td>'+
				'<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>'+
				'</tr>'+
				'');

			tinymce.init({
				selector: '.textarea',
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 200,
				toolbar_mode: 'sliding',
				setup: function (editor) {
					editor.on('change', function () {
						editor.save();
					});
				}
			});

			nomorCounter();
		});	

		$("#form-kksa").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kksa table tr').length>1){
				trdel.closest("tr").remove();
				nomorCounter();
			}
		});	

		function nomorCounter(){
			$('#form-kksa table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kksa table tr');
				$(this).html(rowIndex);
			});
		}
	});
</script>