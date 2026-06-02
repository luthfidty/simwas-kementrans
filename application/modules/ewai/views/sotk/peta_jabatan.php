<style type="text/css">
	.orgchart { background: white; }

	#chart-container {
		position: relative;
		height: 550px;
		margin: 0.5rem;
		overflow: auto;
		text-align: center;
    }
	.orgchart .node .office {
	  font-size:14px;
    }
    .orgchart .node .title {
      height: unset;
      text-align: left;
      line-height: 40px;
      width: auto;
	  padding: 0 5px;
	  width:250px;
	  font-size:14px;
	  font-weight:800;
	  font-family: 'system-ui';
    }
    .orgchart .node .content {
      text-align: left;
      padding: 0 5px;
      width: auto;
	  font-size:14px;
    }
    .orgchart .node .content .symbol {
      color: #aaa;
      margin-right: 20px;
    }
    .oci-leader::before, .oci-leader::after {
      background-color: rgba(217, 83, 79, 0.8);
    }
    .orgchart .node .avatar {
      width: 40px;
      height: 40px;
      border-radius: 30px;
      float: left;
      margin: 5px;
	  object-fit: cover;
    }

	.tb-header-primary {
		background: #00bcd4;
	}
	.table-striped > tbody > tr:nth-of-type(odd) > * {
		--bs-table-bg-type: rgb(0 188 212 / 16%);
	}
</style>
<?php
if ($this->auth->role_id() == 7 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 1) {
    $akses = true;
} else {
    $akses = false;
}
?>
<div class="row">
	<div class="col-12">
		<div class="nav-align-top nav-tabs-shadow">
			<div class="d-flex justify-content-between">
				<ul class="nav nav-tabs" role="tablist">
					<li class="nav-item">
					<button
						type="button"
						class="nav-link active"
						role="tab"
						data-bs-toggle="tab"
						data-bs-target="#navs-peta-jabatan"
						aria-controls="navs-peta-jabatan"
						aria-selected="true">
						Data Peta Jabatan
					</button>
					</li>
					<?php
					if ($akses) {
						?>
						<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#navs-data-rekap"
							aria-controls="navs-data-rekap"
							aria-selected="false">
							Data Rekap
						</button>
						</li>
						<?php
					}
					?>
				</ul>

				<div class="mb-3">
					<div class="ms-2" style="margin-left:8px;">
						<div class="btn-group">
							<button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
								Download
							</button>
							<ul class="dropdown-menu dropdown-menu-end">
								<li><a class="dropdown-item" href="#" id="btn-export-pdf-peta-jabatan">Download PDF</a></li>
								<li><a class="dropdown-item" href="#" id="btn-export-xls-peta-jabatan">Download Excel</a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="row mb-3">
					<div class="col-sm-4 d-flex align-items-center">
						<?=form_dropdown('tahun_filter',$list_tahun,set_value('tahun_filter',isset($default['tahun_filter']) ? $default['tahun_filter'] : $tahun),'', "id='tahun_filter' class='form-control'")?>
					</div>
					<div class="col-sm-8">
						<?=form_dropdown('satker_filter',$list_pelaksana,set_value('satker_filter',isset($default['satker_filter']) ? $default['satker_filter'] : $pegawai->inspektorat_id ?? 1),'', "id='satker_filter' class='form-control'")?>
					</div>
				</div>
			</div>

			<div class="tab-content shadow-none border">
				<div class="tab-pane fade show active" id="navs-peta-jabatan" role="tabpanel">
					<div id="peta-jabatan-list"></div>
				</div>
				<div class="tab-pane fade" id="navs-data-rekap" role="tabpanel">
					<div class="table-responsive">
						<div id="space-rekap-pj"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<input type="hidden" id="filter-satker-id" value="<?=$pegawai->inspektorat_id ?? 1?>" />
<input type="hidden" id="filter-tahun" value="<?=date('Y')?>" />
<script type="text/javascript">
    function loadTablePlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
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
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}
    
    function loadDataJabatanRekap() {
        var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/sotk/peta_jabatan_rekap',
			data: {tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-rekap-pj');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-rekap-pj').html(data);
				}, 500);
			}
        });
    }

    function loadPetaJabatanList() {
		var tahun     = $('#filter-tahun').val();
        var satker_id = $('#filter-satker-id').val();
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/sotk/peta_jabatan_list',
			data: {satker_id: satker_id, tahun: tahun},
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('peta-jabatan-list');
			},
			success: function (data) {
				$('#peta-jabatan-list').html(data);
			}
        });
    }
    
    function loadFormJabatan(tahun, satker_id, id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/sotk/peta_jabatan_form',
			data: {
                tahun: tahun,
                satker_id: satker_id,
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadDeleteJabatan(id) {
        var setuju = confirm('Apakah anda yakin akan menghapus jabatan ini?');
        if (setuju == true) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>ewai/sotk/peta_jabatan_delete',
			    data: {id: id},
                dataType: 'json',
                success: function(dt) {
                    if (dt.status == 'success') {
						showToast(dt.msg, dt.status);
                        loadPetaJabatanList();
                    }
                }
            });
        }
    }

	$(document).ready(function () {
        loadPetaJabatanList();
        loadDataJabatanRekap();
        $("#datatable").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
            "pageLength": 25,
                "responsive": true,
                "autoWidth": false,
                "fixedHeader": true,
                "buttons": [
                'colvis',
                'copyHtml5',
                'csvHtml5',
                'excelHtml5',
                'print'
                ],
		});

        $('body').on('click', '.manage-pj', function() {
            var tahun     = $('#filter-tahun').val();
            var satker_id = $('#filter-satker-id').val();
            loadFormJabatan(tahun, satker_id, null);
        });

        $('body').on('click', '.edit-pj', function() {
            var id        = $(this).attr('id');
            var tahun     = $('#filter-tahun').val();
            var satker_id = $('#filter-satker-id').val();
            loadFormJabatan(tahun, satker_id, id);
        });

        $('body').on('click', '.delete-pj', function() {
            var id = $(this).attr('id');
            loadDeleteJabatan(id);
        });

		$('body').on('change', '#tahun_filter', function() {
            var tahun = $(this).val();
            $('#filter-tahun').val(tahun);
			loadPetaJabatanList();
        	loadDataJabatanRekap();
        });

        $('body').on('change', '#satker_filter', function() {
            var satker_id = $(this).val();
            $('#filter-satker-id').val(satker_id);
			loadPetaJabatanList();
        });

		$('body').on('click', '#btn-export-pdf-peta-jabatan', function(e) {
			e.preventDefault();
			var content = $('#peta-jabatan-list').html();
			if (!content || content.trim() == '') {
				alert('Konten peta jabatan belum tersedia. Silakan tunggu sampai data dimuat.');
				return;
			}
			var w = window.open('', '_blank');
			var styles = '';
			document.querySelectorAll('link[rel="stylesheet"]').forEach(function(link){
				if (link.href) styles += '<link rel="stylesheet" href="' + link.href + '">';
			});
			document.querySelectorAll('style').forEach(function(style){
				styles += '<style>' + style.innerHTML + '</style>';
			});
			styles += '<style>@page { size: A4 landscape; margin: 10mm; } ' +
						'@media print { .no-print, .btn { display: none !important; } body { -webkit-print-color-adjust: exact; } }' +
						'body{font-family:system-ui;padding:10px;} .orgchart{background:#fff;} img{max-width:100%;height:auto;}</style>';
			w.document.write('<html><head><title>Peta Jabatan</title>' + styles + '</head><body>' + content + '</body></html>');
			w.document.close();
			w.focus();
			setTimeout(function() {
				try { w.print(); } catch (e) { console.error(e); alert('Gagal memulai print: ' + e.message); }
			}, 900);
		});

		$('body').on('click', '#btn-export-xls-peta-jabatan', function(e) {
			e.preventDefault();
			var tahun = $('#filter-tahun').val() || (new Date()).getFullYear();
			var satker_id = $('#filter-satker-id').val();
			var satker_text = $('#satker_filter option:selected').text();
			var activeTab = $('.nav-tabs .nav-link.active').attr('data-bs-target');

			function exportFromHtmlContent(htmlContent, sheetName, satkerInfo) {
				var tmp = $('<div>').html(htmlContent);
				var tables = tmp.find('table');
				if (tables.length === 0) {
					alert('Tidak ada tabel yang dapat diexport.');
					return;
				}

				var excelTable = '<table>\n';
				var headerAdded = false;
				
				tables.each(function(i, t){
					var $t = $(t).clone();
					$t.find('button, a, input').remove();
					$t.find('.no-export').remove();
					
					if (!headerAdded) {
						var headers = [];
						$t.find('thead tr').each(function(){
							var cols = [];
							$(this).find('td, th').each(function(){
								var text = $.trim($(this).text());
								if (text && $.inArray(text, cols) === -1) cols.push(text);
							});
							if (cols.length > 0) {
								headers = headers.concat(cols);
							}
						});
						
						var uniqueHeaders = [];
						$.each(headers, function(i, v){
							if ($.inArray(v, uniqueHeaders) === -1) {
								uniqueHeaders.push(v);
							}
						});
						
						excelTable += '<tr>';
						$.each(uniqueHeaders, function(i, h){
							excelTable += '<td style="border: 1px solid #000; background-color: #00BCD4; color: #fff; font-weight: bold; padding: 8px; white-space: normal;"><strong>' + h + '</strong></td>';
						});
						excelTable += '</tr>\n';
						headerAdded = true;
					}
					
					$t.find('tbody tr').each(function(){
						excelTable += '<tr>';
						$(this).find('td').each(function(idx){
							var html = $(this).html();
							
							html = html.replace(/<br\s*\/?>/gi, '___BR___');
							
							var $temp = $('<div>' + html + '</div>');
							var text = $.trim($temp.text());
							
							// Hapus titik di akhir untuk kolom No (kolom pertama)
							if (idx === 0 && text.match(/^\d+\.$/)) {
								text = text.replace(/\.$/, '');
							}
							
							text = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
							
							text = text.replace(/___BR___/g, '<br/>');
							
							excelTable += '<td style="border: 1px solid #000; padding: 8px; mso-number-format: @; white-space: pre-wrap; word-wrap: break-word; vertical-align: top;">' + text + '</td>';
						});
						excelTable += '</tr>\n';
					});
				});
				
				excelTable += '</table>';

				var excelHtml = '<html xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">\n';
				excelHtml += '<head>\n';
				excelHtml += '<meta charset="UTF-8">\n';
				excelHtml += '<style>\n';
				excelHtml += 'table { border-collapse: collapse; width: 100%; }\n';
				excelHtml += 'td { border: 1px solid #000; padding: 8px; font-family: Arial; font-size: 11pt; white-space: pre-wrap; word-wrap: break-word; vertical-align: top; }\n';
				excelHtml += '.header-row { background-color: #00BCD4; color: #fff; font-weight: bold; }\n';
				excelHtml += '</style>\n';
				excelHtml += '</head>\n';
				excelHtml += '<body>\n';
				
				if (sheetName) {
					var headerText = sheetName;
					if (satkerInfo) {
						headerText += ' (' + satkerInfo + ')';
					}
					headerText += ' - Tahun ' + tahun;
					excelHtml += '<h3>' + headerText + '</h3>\n';
				}
				
				excelHtml += excelTable;
				excelHtml += '</body>\n';
				excelHtml += '</html>';

				var blob = new Blob([excelHtml], { type: 'application/vnd.ms-excel;charset=utf-8' });
				var filename = 'peta_jabatan_' + tahun + '.xls';
				var link = document.createElement('a');
				link.href = URL.createObjectURL(blob);
				link.download = filename;
				document.body.appendChild(link);
				link.click();
				setTimeout(function(){ URL.revokeObjectURL(link.href); document.body.removeChild(link); }, 1500);
			}

			if (activeTab === '#navs-peta-jabatan') {
				var detailTables = $('#peta-jabatan-list').find('table');
				if (detailTables.length) {
					exportFromHtmlContent($('#peta-jabatan-list').html(), 'Data Peta Jabatan', satker_text);
					return;
				}
				$.post('<?php echo site_url(); ?>ewai/sotk/peta_jabatan_list', { tahun: tahun, satker_id: satker_id }, function(data) {
					exportFromHtmlContent(data, 'Data Peta Jabatan', satker_text);
				}, 'html').fail(function() {
					alert('Gagal mengambil data untuk diexport.');
				});
			} else if (activeTab === '#navs-data-rekap') {
				var rekapTables = $('#space-rekap-pj').find('table');
				if (rekapTables.length) {
					exportFromHtmlContent($('#space-rekap-pj').html(), 'Data Rekap', null);
					return;
				}
				$.post('<?php echo site_url(); ?>ewai/sotk/peta_jabatan_rekap', { tahun: tahun }, function(data) {
					exportFromHtmlContent(data, 'Data Rekap', null);
				}, 'html').fail(function() {
					alert('Gagal mengambil data untuk diexport.');
				});
			} else {
				alert('Silakan pilih tab terlebih dahulu sebelum export.');
			}
		});
	});
</script>
