<style type="text/css">
  .dnone {
    display: none;
  }
  .bg-aliceblue {
    background: aliceblue;
  }
</style>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'") ?>
            </div>
            <div class="col-md-6 text-right">
                <button id="btn-export-pdf-diklat" class="btn btn-sm btn-primary">Download PDF</button>
            </div>
        </div>
    </div>
</div>

<div id="space-statistik-diklat" class="row">
    <div class="col-sm-6">
        <div class="card">
            <div class="card-body" style="min-height: 300px;">
                <div id="statistik-diklat-kategori"></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="card">
          <div class="card-body" style="min-height: 300px;">
            <div id="statistik-diklat-satker"></div>
          </div>
        </div>
    </div>
</div>

<script>
    function loadStatistikDiklatKategori() {
        $.ajax({
            type: 'POST',
            url: '<?= base_url('ewai/bangkom/statistik_diklat_kategori'); ?>',
            data: {
                tahun: $('#tahun').val(),
                status_pegawai: 'ALL'
            },
            dataType: 'html',
            success: function (html) {
                $('#statistik-diklat-kategori').html(html);
                $('#statistik-diklat-kategori').show();
                $('#chart-alert').hide();
            }
        })
    }

    function loadStatistikDiklatSatker() {
        $.ajax({
            type: 'POST',
            url: '<?= base_url('ewai/bangkom/statistik_diklat_satker'); ?>',
            data: {
                tahun: $('#tahun').val(),
                status_pegawai: 'ALL'
            },
            dataType: 'html',
            success: function (html) {
                $('#statistik-diklat-satker').html(html);
                $('#statistik-diklat-satker').show();
                $('#chart-alert').hide();
            }
        })
    }

    $(document).ready(function() {
        loadStatistikDiklatKategori()
        loadStatistikDiklatSatker()
        $("#tahun").on("change", function (e) {
            e.preventDefault();
            loadStatistikDiklatKategori()
            loadStatistikDiklatSatker()
        });
    })
</script>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jspdf.umd.min.js"></script>
<script>
    $('body').on('click', '#btn-export-pdf-diklat', function() {
        var $target = $('#space-statistik-diklat');
        if (!$target.length || !$target.html() || $target.html().trim() === '') {
            alert('Konten belum tersedia untuk di-download. Silakan tunggu sampai semua grafik termuat.');
            return;
        }
        var el = $target[0];
        html2canvas(el, { scale: 2 }).then(function(canvas) {
            try {
                const { jsPDF } = window.jspdf;
                var imgData = canvas.toDataURL('image/png');
                var pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });
                var pdfWidth = pdf.internal.pageSize.getWidth();
                var pdfHeight = pdf.internal.pageSize.getHeight();
                var imgWidth = canvas.width;
                var imgHeight = canvas.height;
                var ratio = Math.min(pdfWidth / imgWidth, pdfHeight / imgHeight);
                var imgW = imgWidth * ratio;
                var imgH = imgHeight * ratio;
                var marginX = (pdfWidth - imgW) / 2;
                var marginY = 20;
                pdf.addImage(imgData, 'PNG', marginX, marginY, imgW, imgH);
                var filename = 'statistik_diklat_' + (new Date()).toISOString().slice(0,10) + '.pdf';
                pdf.save(filename);
            } catch (e) {
                console.error(e);
                alert('Gagal membuat PDF: ' + e.message);
            }
        }).catch(function(err){
            console.error(err);
            alert('Gagal mengambil tampilan. Pastikan semua konten sudah termuat sepenuhnya.');
        });
    });
</script>