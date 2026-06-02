<table class="table table-sm table-bordered ffRoboto fs14 mb-0 mt-1">
    <?php
    if ($result) {
        foreach ($result as $row) {
            $filesArray = [];
            if (!empty($row->file_pendukung)) {
                $decoded = json_decode($row->file_pendukung, true);
                if (is_array($decoded)) {
                    $filesArray = $decoded;
                } else {
                    $filesArray = [$row->file_pendukung];
                }
            }
            ?>
            <tr>
                <td width="50%">
                    <?php if (!empty($filesArray)) { ?>
                        <a href="#" class="open-files-spp" data-files='<?=json_encode($filesArray)?>' data-nomor='<?=htmlspecialchars($row->nomor, ENT_QUOTES)?>' data-tanggal='<?=tanggal2($row->tanggal)?>' title="Lihat Lampiran"><?=$row->nomor?></a>
                    <?php } else { ?>
                        <span><?=$row->nomor?></span>
                    <?php } ?>
                    <i class="fa fa-trash text-danger ml-2 delete-spp" id="<?=$row->id?>" title="Hapus SPP"></i>
                </td>
                <td align="right"><b class="fw800 text-success">Rp <?=rupiah2($row->nominal)?></b></td>
            </tr>
            <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="2" align="center" class="text-gray"><i class="fa fa-info-circle mr-2"></i>SPP belum tersedia</td>
        </tr>
        <?php
    }
    ?>
</table>

<!-- Modal daftar lampiran dengan tabs -->
<div class="modal fade" id="modalLampiranSPP" tabindex="-1" role="dialog" aria-labelledby="modalLampiranSPPLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content ffRoboto">
      <div class="modal-header">
        <h5 class="modal-title fs16 ffSystemUi" id="modalLampiranSPPLabel">Lampiran SPP</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0">
        <ul class="nav nav-tabs fs14" id="lampiranTabs" role="tablist"></ul>
        <div class="tab-content p-3" id="lampiranTabContent"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
    function isImage(fname) {
        var ext = fname.split('.').pop().toLowerCase();
        return ['png','jpg','jpeg','gif','bmp','webp'].includes(ext);
    }
    function isPDF(fname) {
        var ext = fname.split('.').pop().toLowerCase();
        return ext === 'pdf';
    }

    // Buka modal preview tabs untuk 1 file atau banyak file
    $('.open-files-spp').on('click', function(e) {
        e.preventDefault();
        var files = $(this).data('files');
        var nomor = $(this).data('nomor') || '';
        var tanggalLabel = $(this).data('tanggal') || '';
        try { if (!Array.isArray(files)) { files = JSON.parse(files); } } catch (_) { files = []; }
        var base = '<?=base_url()?>uploads/lampiran/espj/';

        // Set modal title: "<nomor> - <tanggal>"
        $('#modalLampiranSPPLabel').text(nomor + (tanggalLabel ? ' - ' + tanggalLabel : ''));

        // Bangun tabs
        var tabsHtml = '';
        var contentHtml = '';
        files.forEach(function(fname, i){
            var tabId = 'lampiran-tab-' + i;
            var paneId = 'lampiran-pane-' + i;
            var activeClass = i === 0 ? 'active' : '';
            var ariaSelected = i === 0 ? 'true' : 'false';
            tabsHtml += '<li class="nav-item" role="presentation">'
                      + '<a class="nav-link '+activeClass+'" id="'+tabId+'" data-toggle="tab" href="#'+paneId+'" role="tab" aria-controls="'+paneId+'" aria-selected="'+ariaSelected+'">Doc '+(i+1)+'</a>'
                      + '</li>';

            var url = base + fname;
            var paneContent = '';
            if (isPDF(fname)) {
                // Tambahkan parameter untuk menyembunyikan sidebar/thumbnail panel
                var pdfUrl = url + '#navpanes=0'; // beberapa viewer menghormati navpanes=0
                paneContent = '<object data="'+pdfUrl+'" type="application/pdf" width="100%" height="700px">'
                            + '<p>Browser tidak mendukung preview PDF. <a href="'+url+'" target="_blank">Buka di tab baru</a></p>'
                            + '</object>';
            } else if (isImage(fname)) {
                // Preview image
                paneContent = '<div class="text-center">'
                            + '<img src="'+url+'" alt="'+fname+'" class="img-fluid" style="max-height:700px" />'
                            + '</div>';
            } else {
                // Tampilkan stack center: icon, nama file, tombol
                paneContent = '<div class="d-flex flex-column justify-content-center align-items-center" style="min-height:400px">'
                            + '<i class="fa fa-file-o fa-3x mb-3"></i>'
                            + '<div class="mb-3 text-center">'+fname+'</div>'
                            + '<a class="btn btn-primary btn-sm" href="'+url+'" download>Unduh</a>'
                            + '</div>';
            }
            contentHtml += '<div class="tab-pane fade '+(i===0?'show active':'')+'" id="'+paneId+'" role="tabpanel" aria-labelledby="'+tabId+'">'+paneContent+'</div>';
        });

        $('#lampiranTabs').html(tabsHtml);
        $('#lampiranTabContent').html(contentHtml);
        $('#modalLampiranSPP').modal('show');
    });

    $('.delete-spp').on('click', function(e) {
        var id = $(this).attr('id');
        var setuju = confirm('Apakah anda yakin akan menghapus SPP ini?');
        if(setuju == true) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000
            });

            $.ajax({
                type: 'POST',
                url: '<?php echo site_url('/espj/transaksi/delete_spp') ?>',
                data: {id: id},
                dataType: 'json',
                success: function (dt) {
                    Toast.fire({
                        icon: dt.status,
                        title: dt.msg
                    });

                    if (dt.status == 'success') {
                        loadSPP('<?=$kategori?>','<?=$kode?>');
                    }
                }
            });
        }
        e.preventDefault();
    });
</script>