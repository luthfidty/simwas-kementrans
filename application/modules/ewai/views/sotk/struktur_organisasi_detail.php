<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.7/viewer.min.css" />
<div class="card h-100">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2"><i class="menu-icon mdi menu-icon mdi mdi-sitemap me-2"></i><?=$toolbar_title?></h5>
        <?php
        if ($this->auth->role_id() == 1 || $this->auth->role_id() == 7 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30) {
            ?>
            <div class="dropdown">
            <button class="btn p-0" type="button" id="transactionID" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="mdi mdi-dots-vertical mdi-24px"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="transactionID">
                <a class="dropdown-item waves-effect manage-sotk" id="<?=$detail->id?>" href="javascript:void(0);">Ubah</a>
                <a class="dropdown-item waves-effect delete-sotk" id="<?=$detail->id?>" href="javascript:void(0);">Hapus</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item waves-effect" id="btn-download-pdf-sotk" href="javascript:void(0);">Download PDF</a>
            </div>
            </div>
        <?php
        }
        ?>
    </div>
    <div class="card-body border-top">
        <div class="wrap">
            <h4 class="fw800 ffSystemUi">Preview Inline → klik untuk fullsize (zoom & drag)</h4>
            <!-- Inline preview -->
            <img class="preview-image" src="<?=base_url()?>uploads/lampiran/ewai/<?=$detail->file_pendukung?>?auto=format&fit=crop" alt="Gambar SOTK" />
            <p class="mt-3">Tip: Scroll untuk zoom, drag untuk geser saat mode fullsize.</p>
        </div>
    </div>
</div>
<script>
    // Inisialisasi viewer untuk semua gambar dengan class .preview-image
    document.querySelectorAll('.preview-image').forEach(function(img) {
        new Viewer(img, {
            movable: true,
            zoomable: true,
            zoomOnWheel: true,
            fullscreen: true,
            navbar: false,
            tooltip: true,
            toolbar: {
                zoomIn: 1,
                zoomOut: 1,
                oneToOne: 1,
                reset: 1,
                rotateLeft: 1,
                rotateRight: 1,
                flipHorizontal: 1,
                flipVertical: 1,
                fullscreen: 1,
            },
        });
    });

    $(document).on('click', '#btn-download-pdf-sotk', function(e) {
        e.preventDefault();
        var imageSrc = $('.preview-image').attr('src');
        if (!imageSrc) {
            alert('Gambar tidak tersedia...');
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
        
        styles += '<style>@page { size: A4 landscape; margin: 10mm; } @media print { body { margin: 0; padding: 0; } img { max-width: 100%; height: auto; } } body { font-family: Arial, sans-serif; text-align: center; }</style>';
        
        var htmlContent = '<html><head><meta charset="UTF-8"><title>Struktur Organisasi</title>' + styles + '</head><body><h2>Struktur Organisasi</h2><img src="' + imageSrc + '" style="max-width: 100%; height: auto;" /></body></html>';
        w.document.write(htmlContent);
        w.document.close();
        w.focus();
        setTimeout(function() { w.print(); }, 700);
    });
</script>