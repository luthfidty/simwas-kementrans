<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row mb-0">
					<div class="col-sm-12">
						<div class="card direct-chat direct-chat-primary">
							<div class="card-header">
								<h3 class="card-title"><i class="ion-ios-chatboxes-outline mr-1"></i> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="direct-chat-messages" style="height: auto;">
									<?php
									if ($komentar_result) 
									{
										foreach ($komentar_result as $row) 
										{
											if ($row->created_by == $this->auth->user_id()) 
											{
												$position  = 'right';
												$position2 = 'right';
												$position3 = 'left';
											}
											else
											{
												$position  = '';
												$position2 = 'left';
												$position3 = 'right';
											}

											$exOn  = explode(" ", $row->created_on);
											$exJam = explode(":", $exOn[1]);

											if ($exJam[0] <= 12) 
											{
												$time_format = 'AM';
											}
											else
											{
												$time_format = 'PM';
											}

											if ($row->foto != '') 
											{
												$foto = $row->foto;
											}
											else
											{
												$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
											}

											if ($row->nama != '') 
											{
												$sender_name = $row->nama;
											}
											else
											{
												$sender_name = $row->display_name;
											}
											?>
											<div class="direct-chat-msg <?=$position?>">
												<div class="direct-chat-infos clearfix">
													<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
													<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
												</div>
												<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
												<div class="direct-chat-text">
													<?=$row->message?>
												</div>
											</div>
											<?php
										}
									}
									else
									{
										?>
										<center>
											<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
										</center>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
	});
</script>