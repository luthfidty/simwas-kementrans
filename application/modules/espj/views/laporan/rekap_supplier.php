
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Kategori</label>
									<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Supplier</label>
									<?=form_dropdown('supplier_id',$list_supplier,set_value('supplier_id',isset($default['supplier_id']) ? $default['supplier_id'] : $supplier_id),'', "id='supplier_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-1">
								<label>&nbsp;</label>
								<button type="button" class="btn btn-default btn-sm btn-block cari" name="cari" value="cari">Cari</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card">
                    <div class="card-header p-0">
						<ul class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
							<li class="nav-item fs14">
								<a class="nav-link active" id="summary-tab" data-toggle="pill" href="#summary" role="tab" aria-controls="summary" aria-selected="true">Summary</a>
							</li>
							<li class="nav-item fs14">
								<a class="nav-link" id="detail-tab" data-toggle="pill" href="#detail" role="tab" aria-controls="rincian" aria-selected="false">Rincian</a>
							</li>
						</ul>
					</div>
					<div class="card-body content-list py-0 px-2" style="min-height: 480px;">
						<div class="tab-content" id="custom-tabs-four-tabContent">
							<div class="tab-pane fade show active" id="summary" role="tabpanel" aria-labelledby="summary-tab">
								<div id="content-list-summary" class="mt-2"></div>
							</div>
							<div class="tab-pane fade" id="detail" role="tabpanel" aria-labelledby="detail-tab">
								<div id="content-list-detail" class="mt-2"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
    function loadListSummary(tanggal_awal, tanggal_akhir, kategori, supplier_id) {
        $.ajax({
            type: 'post',
			url: '<?php echo site_url(); ?>espj/laporan/rekap_supplier_summary',
            data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				kategori: kategori, 
				supplier_id: supplier_id, 
			},
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-summary");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-summary').html(data);
				}, 200);
			},
		});
    }

    function loadListDetail(tanggal_awal, tanggal_akhir, kategori, supplier_id) {
        $.ajax({
            type: 'post',
			url: '<?php echo site_url(); ?>espj/laporan/rekap_supplier_detail',
            data: {
				tanggal_awal: tanggal_awal, 
				tanggal_akhir: tanggal_akhir, 
				kategori: kategori, 
				supplier_id: supplier_id, 
			},
			dataType: 'html',
			beforeSend: function() {
				placeholderList("content-list-detail");
			},
			success: function(data) {
				setTimeout(function() {
					$('#content-list-detail').html(data);
				}, 500);
			},
		});
    }

    function placeholderList(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("#"+id_content+"").html(loading);
	}

	$(document).ready(function () {
		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

        var tanggal_awal  = $('.tanggal_awal').val();
        var tanggal_akhir = $('.tanggal_akhir').val();
        var kategori      = $('#kategori').val();
        var supplier_id   = $('#supplier_id').val();

        loadListSummary(tanggal_awal, tanggal_akhir, kategori, supplier_id);
        loadListDetail(tanggal_awal, tanggal_akhir, kategori, supplier_id);

        $('.cari').on('click', function() {
            var tanggal_awal  = $('.tanggal_awal').val();
            var tanggal_akhir = $('.tanggal_akhir').val();
            var kategori      = $('#kategori').val();
            var supplier_id   = $('#supplier_id').val();

            loadListSummary(tanggal_awal, tanggal_akhir, kategori, supplier_id);
            loadListDetail(tanggal_awal, tanggal_akhir, kategori, supplier_id);
	    });

		$('body').on('click', '.open-transaksi', function() {
            var spj_non_id  = $(this).attr('id');
            var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/'+btoa(spj_non_id);
			window.open(url, '_blank').focus();
	    });

        $('body').on('click', '.open-detail', function() {
            var tanggal_awal  = $(this).attr('id').split(':')[0];
            var tanggal_akhir = $(this).attr('id').split(':')[1];
            var kategori      = $(this).attr('id').split(':')[2];
            var supplier_id   = $(this).attr('id').split(':')[3];
            loadListDetail(tanggal_awal, tanggal_akhir, kategori, supplier_id);
            $('#detail-tab').click();
	    });
	});
</script>
