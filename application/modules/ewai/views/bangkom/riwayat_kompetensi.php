<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.orgchart.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.mockjax.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jspdf.umd.min.js"></script>
<style type="text/css">
	.dnone {
		display: none;
	}
	.bg-aliceblue {
		background: aliceblue;
	}
	dl, ol, ul {
		margin-top: 0;
		margin-bottom: 0;
		padding-left: 15px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	.cpointer {
		cursor: pointer;
	}
    .tvalign {
		vertical-align: middle !important;
    }
    .img-circle-sm {
		width: 35px;height: 35px;border-radius: 10px;
	}
    .card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
        padding-left: .3rem;
    }
    .card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
        padding-right: .3rem;
    }
    .flatpickr-wrapper {
        width: 100% !important;
    }
</style>
<div class="mb-2">
	<button id="btn-export-pdf-riwayat" class="btn btn-sm btn-primary">Download PDF</button>
</div>
<div class="row mb-3">
    <div class="col-md-12">
        <div id="space-list-content"></div>
    </div>
    <div class="col-md-12">
        <div id="space-detail-content"></div>
    </div>
</div>
<div id="activator"></div>
<script type="text/javascript">
    var tanggal_awal  = document.querySelector("#tanggal_awal");
	var tanggal_akhir = document.querySelector("#tanggal_akhir");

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

    function loadDataCascading() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/bangkom/riwayat_kompetensi_cascading',
			data: {
                nip: '<?=$users->nip?>',
            },
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-content');
			},
			success: function (data) {
				setTimeout(function(){
					$('#space-list-content').html(data);
				}, 500);
			}
        });
    }

    function loadDataDiklat(nip, kompetensi_id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/bangkom/riwayat_kompetensi_detail',
            data: {
                nip: nip,
                kompetensi_id: kompetensi_id,
            },
            dataType: 'html',
            beforeSend: function() {
                loadTablePlaceholder('space-detail-content');
            },
            success: function (data) {
                setTimeout(function(){
                    $('#space-detail-content').html(data);
                    window.scrollTo(0, document.body.scrollHeight);
                }, 500);
            }
        });
    }

    $(document).ready(function () {
        loadDataCascading();

		$('.select2').select2();

        $('body').on('click', '.open-detail', function() {
            var nip           = $(this).attr('id').split(':')[0];
            var kompetensi_id = $(this).attr('id').split(':')[1];

            loadDataDiklat(nip, kompetensi_id);
        });

		$('body').on('click', '#btn-export-pdf-riwayat', function() {
			var $detail = $('#space-detail-content');
			var $list = $('#space-list-content');
			
			// Check if there's content
			var detailExists = $detail.html() && $detail.html().trim() !== '';
			var listExists = $list.html() && $list.html().trim() !== '';
			
			if (!detailExists && !listExists) {
				alert('Konten belum tersedia untuk di-download.');
				return;
			}
			
			try {
				var content = '';
				
				if (listExists) {
					content += '<div style="page-break-after: always; margin-bottom: 20px;">' + $list.html() + '</div>';
				}
				
				if (detailExists) {
					content += '<div>' + $detail.html() + '</div>';
				}
				
				var w = window.open('', '_blank');
				
				var styles = '';
				document.querySelectorAll('link[rel="stylesheet"]').forEach(function(link){
					if (link.href) styles += '<link rel="stylesheet" href="' + link.href + '">';
				});
				document.querySelectorAll('style').forEach(function(style){
					styles += '<style>' + style.innerHTML + '</style>';
				});
				
				styles += '<style>';
				styles += '@page { size: A4 landscape; margin: 10mm; }';
				styles += '@media print { .no-print, .btn { display: none !important; } body { -webkit-print-color-adjust: exact; margin: 0; padding: 10px; } }';
				styles += 'body { font-family: system-ui; padding: 10px; }';
				styles += 'table { width: 100%; border-collapse: collapse; }';
				styles += 'table td, table th { border: 1px solid #999; padding: 8px; }';
				styles += 'img { max-width: 100%; height: auto; }';
				styles += '</style>';
				
				w.document.write('<html><head><meta charset="UTF-8"><title>Riwayat Kompetensi</title>' + styles + '</head><body>');
				w.document.write(content);
				w.document.write('</body></html>');
				w.document.close();
				w.focus();
				
				setTimeout(function() {
					try { w.print(); } catch (e) { console.error(e); alert('Gagal memulai print: ' + e.message); }
				}, 900);
				
			} catch (e) {
				console.error(e);
				alert('Error: ' + e.message);
			}
		});
    });
</script>