<link href="<?php echo base_url();?>assets/pm/jquery.ganttView.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/custom.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/nprogress/nprogress.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/pm/jquery-ui/jquery-ui.min.css" rel="stylesheet">
<script src="<?php echo base_url();?>assets/pm/nprogress/nprogress.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-ui/jquery-ui.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/jquery.slimscroll.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/waves.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/aneka.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-base64/jquery.base64.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/js/application.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery.ganttView.js"></script>   
<script src="<?php echo base_url();?>assets/pm/fastclick/lib/fastclick.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<script src="<?php echo base_url();?>assets/pm/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<style type="text/css">
	.flow-list {
		width: 375px;
		margin-right: 10px;
		height: 100%;
		float: left;
		border-radius: 3px;
		padding: 5px;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_st" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>SURAT TUGAS</strong>
											<br>
											<span><?=$surat_tugas->nomor?></span>
										</td>
									</tr>
									<?php
									if(trim($header->menimbang) != "")
									{
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
											<td valign="top" width="10%">Menimbang</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->menimbang?></td>
										</tr>
										<?php
									}
									?>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top" width="10%">Dasar</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->dasar?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
										<td valign="top">Untuk</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->tugas?></td>
									</tr>
								</table>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<div class="flow-view flow-content top_bottom_scrollbar">
									<div class="flow-lists" style="overflow: auto;width: 100%;">
										<ul class="task-list ui-sortable" style="list-style:none;padding-left:0px!important;">
											<li class="flow-list ui-sortable-handle" id="list_0" style="position: relative; opacity: 1; left: 0px; top: 0px;">
												<div class="tasklist well" id="tasklist_0" style="border-radius: 10px;">
													<div class="tasklist_detail_0" style="padding: 15px;">
														<div class="row">
															<div class="col-md-12">
																<h4 style="margin:0;text-align-last: center;"><i class="ion-ios-people-outline" style="color: green;"></i> 
																	<b>Daftar Peserta</b>
																</h4>
															</div> 
														</div>
													</div>
													<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;max-height:410px;" id="input-list-<?=$lists->id?>">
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
																	$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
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
																					<img src="<?=$foto?>" alt="Product Image" style="border-radius: 50%;width: 25px;height: 25px;margin-left: 5px;">
																				</div>
																				<div class="col-md-10" style="padding: 0px;align-self: center;">
																					<a class="product-title" style="font-family: font-family: 'Ionicons';">
																						<?=$auditor_name?>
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
																		<h4 style="margin:0;text-align-last: center;"><i class="ion-ios-people-outline" style="color: green;"></i> 
																			<b>Daftar Peserta <?=$lists->nama?></b>
																		</h4>
																		<center>
																			<p style="margin: 0px;"><?=$lists->pembahasan?></p>
																		</center>
																	</div> 
																</div>
															</div>
															<ul class="list-tasks drag_tasks column_sortable flow_task_scrollbar ui-sortable" style="list-style:none;max-height:410px;" id="input-list-<?=$lists->id?>">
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
																			$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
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
																							<img src="<?=$foto?>" alt="Product Image" style="border-radius: 50%;width: 25px;height: 25px;margin-left: 5px;">
																						</div>
																						<div class="col-md-10" style="padding: 0px;align-self: center;">
																							<a class="product-title" style="font-family: font-family: 'Ionicons';">
																								<?=$auditor_name?>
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
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-12">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_surat_tugas/<?=base64_encode($internal_id)?>");
		});	
	});
</script>
<script>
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
</script>