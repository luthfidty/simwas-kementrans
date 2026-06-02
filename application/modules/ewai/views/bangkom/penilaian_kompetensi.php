<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/highcharts-more.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
<script src="https://code.highcharts.com/themes/adaptive.js"></script>
<style type="text/css">
    .dnone {
		display: none;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
<div class="row mb-3">
    <div class="col-sm-3">
        <div class="form-group mb-0 row">
            <div class="col-sm-12">
                <?=form_dropdown('kelompok_id',$list_kelompok,set_value('kelompok_id',isset($default['kelompok_id']) ? $default['kelompok_id'] : $kelompok_id),'', "id='kelompok_id' class='form-control'")?>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group mb-0 row">
            <div class="col-sm-3">
                <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control'")?>
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="nip" id="nip" value="<?=$users->nip?>">
<input type="hidden" name="nama" id="nama" value="<?=$users->nama?>">
<input type="hidden" name="jabatan" id="jabatan" value="<?=$users->jabatan?>">
<?php echo form_close()?>
<div class="row mb-3">
    <div class="col-sm-12">
        <button class="btn btn-sm btn-primary" id="btn-export-pdf-penilaian"><i class="fa fa-file-pdf-o me-1"></i> Download PDF</button>
    </div>
</div>
<div class="row mb-3">
    <div class="col-sm-12">
        <div id="space-content-penilaian"></div>
    </div>
    <div id="space-content-saran"></div>
</div>
<div id="activator"></div>
<script type="text/javascript">
    function loadPenilaianKompetensi() {
        var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/bangkom/penilaian_kompetensi_content',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function (html) {
				$("#space-content-penilaian").html(html);
			}
		});
    }

    function loadSaranKompetensi() {
        var form = $('#form-filter')[0];
		var data = new FormData(form);
		$.ajax({
			type: "POST",
			dataType: 'html',
			enctype: 'multipart/form-data',
			url: '<?php echo site_url();?>ewai/bangkom/penilaian_kompetensi_saran',
			data: data,
			processData: false,
			contentType: false,
			cache: false,
			success: function (html) {
				$("#space-content-saran").html(html);
			}
		});
    }

    function loadFormSaranKompetensi(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>ewai/bangkom/penilaian_kompetensi_saran_form',
			data: {
                id: id,
                nip: '<?=$users->nip?>',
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

    function deleteSaranKompetensi(id) {
        if (confirm('Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url();?>ewai/bangkom/penilaian_kompetensi_saran_delete',
                data: {
                    id: id,
                },
                dataType: 'json',
                success: function (dt) {
                    loadSaranKompetensi();
                    showToast(dt.msg, dt.status);
                }
            })
        }
    }

    $(document).ready(function() {
        loadPenilaianKompetensi();
        loadSaranKompetensi();

        $('body').on('change', '#kelompok_id, #tahun', function() {
            loadPenilaianKompetensi();
        });

        $('body').on('click', '.manage-saran', function() {
            var id = $(this).attr('id');
            loadFormSaranKompetensi(id);
        });

        $('body').on('click', '.delete-saran', function() {
            var id = $(this).attr('id');
            deleteSaranKompetensi(id);
        });

        $(document).on('click', '#btn-export-pdf-penilaian', function(e) {
            e.preventDefault();
            var content = $('#space-content-penilaian').html();
            if (!content || content.trim() === '') {
                alert('Konten belum tersedia...');
                return;
            }
            var w = window.open('', '_blank');
            var styles = '';
            
            document.querySelectorAll('link[rel="stylesheet"]').forEach(function(link) {
                styles += '<link rel="stylesheet" href="' + link.href + '">';
            });
            
            document.querySelectorAll('style').forEach(function(style) {
                styles += '<style>' + style.innerHTML + '</style>';
            });
            
            styles += '<style>@page { size: A4 landscape; margin: 10mm; } @media print { body { margin: 0; padding: 0; } } body { font-family: Arial, sans-serif; }</style>';
            
            w.document.write('<html><head><title>Penilaian Kompetensi</title>' + styles + '</head><body><h2>Penilaian Kompetensi</h2>' + content + '</body></html>');
            w.document.close();
            w.focus();
            setTimeout(function() { w.print(); }, 700);
        });
    });
</script>