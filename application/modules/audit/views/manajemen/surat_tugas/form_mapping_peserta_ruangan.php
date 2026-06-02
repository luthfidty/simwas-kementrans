<link href="<?php echo base_url();?>assets/pm/jquery.ganttView.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/custom.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/nprogress/nprogress.css" rel="stylesheet">
<style type="text/css">
	.flow-list {
		width: 375px;
		margin-right: 10px;
		height: 100%;
		float: left;
		border-radius: 3px;
		padding: 5px;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'id="form-mapping-peserta-ruangan"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Mapping Ruangan Peserta</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-6 ffRoboto">
							<div class="alert alert-info alert-dismissible fs14">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<i class="icon fas fa-info"></i> Untuk mengurutkan pelaksana, silahkan drag baris tabel dibawah untuk menaikan atau menurunkan posisi sesuai urutan yang diinginkan.
							</div>
						</div>
						<div class="col-sm-6 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<input type="hidden" value="true" name="json" class="form-control form-control-sm"/>
										<input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
										<div class="col-sm-6">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-6">
											<button type="button" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-mapping-peserta-ruangan-save"><img class="dnone form-mapping-peserta-ruangan-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<div class="flow-view flow-content top_bottom_scrollbar">
								<div class="flow-lists" style="overflow: auto;width: 100%;">
									<ul class="task-list ui-sortable" style="list-style:none;padding-left:0px!important;">
										<li class="flow-list ui-sortable-handle" id="list_0" style="position: relative; opacity: 1; left: 0px; top: 0px;">
											<div class="tasklist well" id="tasklist_0" style="border-radius: 10px;">
												<div class="tasklist_detail_0" style="padding: 15px;">
													<div class="row">
														<div class="col-md-12">
															<h5 style="margin:0;text-align-last: center;"><i class="ion-ios-people-outline" style="color: green;"></i> <b>Daftar Peserta</b></h5>
														</div> 
													</div>
												</div>
												<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;max-height:600px;" id="input-list-<?=$lists->id?>">
													<?php
													$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, c.foto, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
													$this->db->from("z_audit_internal_auditor a");
													$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
													$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
													$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
													$this->db->where("a.internal_id", $internal_id);
													$this->db->where("a.internal_schedule_room_id",0);
													$this->db->where("a.deleted", 0);
													$this->db->order_by("a.sort_order","ASC");
													$this->db->order_by("a.id","ASC");
													$auditor_room = $this->db->get();
													if($auditor_room->num_rows() == 0)
													{
														?>
														<div class="empty_column focus_placeholder">Drag Here</div>
														<?php
													}
													else
													{
														foreach($auditor_room->result() as $row)
														{
															if ($row->foto != '') 
															{
																$foto = $row->foto;
															}
															else
															{
																$foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
															}

															if ($row->kategori == 'EKSTERNAL') 
															{
																$auditor_name = $row->eksternal_nama;
															}
															else
															{
																$auditor_name = $row->auditor_name;
															}
															?>
															<li class="flow_task atask" data-cshared="false" id="task_<?=$row->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;background: #f3f9ff;padding: 0px;">
																<div class="row flow-task-text">
																	<div class="col-md-12">
																		<div class="product-info row" style="padding-top: 5px;padding-bottom: 5px;margin-left: 10px;">
																			<div class="col-md-2" style="padding: 0px">
																				<img src="<?=$foto?>" class="img-circle-sm" alt="Product Image" style="border-radius: 50%;width: 40px;height: 40px;">
																			</div>
																			<div class="col-md-10 pl-0" style="padding: 0px;align-self: center;">
																				<a class="product-title" style="font-family: 'Ionicons';">
																					<b class="ffSystemUi"><?=$auditor_name?></b><?php if (trim($row->eksternal_panggol) != '') { echo '<br>'.$row->eksternal_panggol; } ?>
																				</a>
																			</div>
																		</div>
																	</div>
																</div>
															</li>
															<?php  
														}                                                                          
													}
													?>
												</ul>
											</div>
										</li>   
										<?php
										if ($ruangan_lists) 
										{
											foreach($ruangan_lists as $lists)
											{
												?>
												<li class="flow-list ui-sortable-handle" id="list_<?=$lists->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;">
													<div class="tasklist well" id="tasklist_<?=$lists->id?>" style="border-radius: 10px;">
														<div class="tasklist_detail_<?=$lists->id?>" style="padding: 15px;">
															<div class="row">
																<div class="col-md-12">
																	<h5 style="margin:0;text-align-last: center;"><i class="ion-ios-people-outline" style="color: green;"></i> <b>Daftar Peserta <?=$lists->nama?></b></h5>
																	<center>
																		<p style="margin: 0px;"><?=$lists->pembahasan?></p>
																	</center>
																</div> 
															</div>
														</div>
														<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;max-height:600px;" id="input-list-<?=$lists->id?>">
															<?php
															$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, c.foto, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
															$this->db->from("z_audit_internal_auditor a");
															$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
															$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
															$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
															$this->db->where("a.internal_id", $internal_id);
															$this->db->where("a.internal_schedule_room_id", $lists->id);
															$this->db->where("a.deleted", 0);
															$this->db->order_by("a.sort_order","ASC");
															$this->db->order_by("a.id","ASC");
															$auditor_room = $this->db->get();
															if($auditor_room->num_rows() == 0)
															{
																?>
																<div class="empty_column focus_placeholder">Drag Here</div>
																<?php
															}
															else
															{
																foreach($auditor_room->result() as $row)
																{
																	if ($row->foto != '') 
																	{
																		$foto = $row->foto;
																	}
																	else
																	{
																		$foto = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
																	}

																	if ($row->kategori == 'EKSTERNAL') 
																	{
																		$auditor_name = $row->eksternal_nama;
																	}
																	else
																	{
																		$auditor_name = $row->auditor_name;
																	}
																	?>
																	<li class="flow_task atask" data-cshared="false" id="task_<?=$row->id?>" style="position: relative; opacity: 1; left: 0px; top: 0px;background: #f3f9ff;padding: 0px;">
																		<div class="row flow-task-text">
																			<div class="col-md-12">
																				<div class="product-info row" style="padding-top: 5px;padding-bottom: 5px;margin-left: 10px;">
																					<div class="col-md-2" style="padding: 0px">
																						<img src="<?=$foto?>" class="img-circle-sm" alt="Product Image" style="border-radius: 50%;width: 40px;height: 40px;">
																					</div>
																					<div class="col-md-10 pl-0" style="padding: 0px;align-self: center;">
																						<a class="product-title" style="font-family: 'Ionicons';">
																							<b class="ffSystemUi"><?=$auditor_name?></b><?php if (trim($row->eksternal_panggol) != '') { echo '<br>'.$row->eksternal_panggol; } ?>
																						</a>
																					</div>
																				</div>
																			</div>
																		</div>
																	</li>
																	<?php  
																}                                                                          
															}
															?>
														</ul>
													</div>
												</li> 
												<?php
											}
										}
										?>                                                       
									</ul>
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
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.form-mapping-peserta-ruangan-save').bind('click', function(e) {
			e.preventDefault();
			$('.form-mapping-peserta-ruangan-loading').show(); 
			$('.form-mapping-peserta-ruangan-save').attr('disabled','disabled');
			
			Toast.fire({
				icon: 'success',
				title: 'Mapping Ruangan Berhasil Disimpan'
			});

			loadDetailPenugasan('<?=$internal_id?>')
		});

		$(".drag_tasks").sortable({opacity:0.8, cursor:"move", connectWith:".column_sortable", placeholder:"focus_placeholder", start:function(c, a) {
			item = a.item;
			list = a.item.parent();
			removed_from_id = list.attr("id");
			add = "remove";
		}, remove:function(c, a) {
			item = a.item;
			list = a.item.parent();
			add = "add";
		}, update:function(c, a) {
			var b = $(this).closest(".tasklist").attr("id").replace("tasklist_", "");
			$.post("<?php echo site_url();?>audit/manajemen/sort_peserta", {items:$(this).sortable("serialize"), room_id:b, add_or_remove:add});
			b = $(this).closest(".tasklist").attr("id").replace("tasklist_", "");
			0 === $("#input-list-" + b + " li").length ? $("#input-list-" + b + " .empty_column").length ? ($("#input-list-" + b + " .empty_column").html("Drag Here"), $("#input-list-" + b + " .empty_column").show()) : $("#input-list-" + b).append('<div class="empty_column focus_placeholder">Drag Here</div>') : ($("#input-list-" + b + " .empty_column").html(""), $("#input-list-" + b + " .empty_column").hide());
		}});
		$(".task-list").sortable({opacity:0.8, cursor:"move", activate:function(c, a) {
			a.item.addClass("focus_onmove");
		}, update:function(c, a) {
			$.post("<?php echo site_url();?>audit/manajemen/sort_pesertalist", {internal_id:<?=$internal_id?>, lists:$(this).sortable("serialize")});
		}, stop:function(c, a) {
			a.item.removeClass("focus_onmove");
		}});
	});
</script>