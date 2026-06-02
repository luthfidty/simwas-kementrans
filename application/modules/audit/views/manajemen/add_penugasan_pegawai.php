<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-3" style="overflow: auto;">
				<div class="row">
					<div class="col-lg-12">
						<h4 class="fs14 fw800 text-center border p-2" style="background: aliceblue;">FILTER TIM KERJA</h4>
					</div>
					<div class="col-lg-12 p-2 border pt-4 mb-3">
						<div class="row">
							<?php
							foreach ($bidang as $row_bidang) {
								?>
								<div class="col-sm-3 col-md-3 col-lg-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
											<input type="checkbox" name="tim_kerja[]" class="tim-kerja" id="<?=$row_bidang->nama?>" value="<?=$row_bidang->nama?>">
											<label class="ellipsis" for="<?=$row_bidang->nama?>" title="<?=$row_bidang->nama?>">
												<?=$row_bidang->nama?>
											</label>
										</div>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<div class="col-lg-12">
						<table class="table table-sm table-bordered table-hover fs14" id="datatable-pegawai" width="100%">
							<thead>
								<tr>
									<td align="center">No.</td>
									<td align="center">Nama</td>
									<td align="center">Satuan Kerja</td>
									<td align="center">Tim Kerja</td>
									<td align="center">Jabatan</td>
									<td align="center">Add</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_pelaksana  = 1;
								$tim_kerja     = '';
								if ($result) 
								{
									foreach ($result as $row) 
									{
										if ($row->internal_auditor_id != '') {
											$checked = 'checked';
										} else {
											$checked = '';
										}

										if ($tim_kerja != $row->tim_kerja) {
											?>
											<tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
												<td align="center" colspan="6" class="fw800" style="background: aliceblue;"><?=strtoupper(strtolower($row->tim_kerja))?></i></td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
											</tr>
											<?php
										}
										?>
										<tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
											<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
											<td><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row->nama?></td>
											<td><?=$row->satuan_kerja?></td>
											<td><?=$row->tim_kerja?></td>
											<td><?=$row->jabatan?></td>
											<td align="center" class="tvalign" width="5%">
												<div class="icheck-primary d-inline">
													<input type="checkbox" name="cbAdd[]" id="<?=$row->id?>" value="1" class="form-control cb-add" style="width: 16px;height: 16px;cursor: pointer;" <?=$checked?>>
													<label class="ellipsis" for="<?=$row->id?>">
														&nbsp;
													</label>
												</div>
											</td>
										</tr>
										<?php
										$tim_kerja = $row->tim_kerja;
									}
								}
								else
								{
									?>
									<tr>
										<td align="center" colspan="6"><i class="fcgrey">Pegawai tidak tersedia</i></td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			// backdrop:'static'
		});

		$("#datatable-pegawai").dataTable({
			"responsive": false,
			"paging":   false,
			"autoWidth": false,
			"info":     false,
			"searching": true,
			"ordering": false,
			"fixedHeader": false
		});
	});
</script>
<script type="text/javascript">
	var $filterCheckboxes = $('.tim-kerja');
	var filterFunc = function () {
		var selectedFilters = {};

		$filterCheckboxes.filter(":checked").each(function () {
			if (!selectedFilters.hasOwnProperty(this.name)) {
				selectedFilters[this.name] = [];
			}

			selectedFilters[this.name].push(this.value);
		});

		var $filteredResults = $('.pegawai-search');

		$.each(selectedFilters, function (name, filterValues) {
			$filteredResults = $filteredResults.filter(function () {
				var matched = false,
				currentFilterValues = $(this).data("category").split(";");

				$.each(currentFilterValues, function (_, currentFilterValue) {
					if ($.inArray(currentFilterValue, filterValues) != -1) {
						matched = true;
						return false;
					}
				});

				return matched;
			});
		});

		$('.pegawai-search').hide().filter($filteredResults).show();
	};

	$filterCheckboxes.on("change", filterFunc);
</script>