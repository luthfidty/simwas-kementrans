<style>
    .landing-features {
        padding-top: 3rem !important;
    }
</style>

<div id="space-menu-statistik" style="display: none;">
    <section id="landingFeatures" class="landing-features">
        <div class="container">
            <div class="features-icon-wrapper row gx-0 gy-12 gx-sm-6 mt-n4 mt-sm-0">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="filter-status-pegawai" class="form-label"><strong>Filter Status Pegawai:</strong></label>
                            <select id="filter-status-pegawai" class="form-select form-select-sm">
                                <option value="ALL" selected>Semua</option>
                                <option value="ASN">ASN</option>
                                <option value="Non-ASN">Non-ASN</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-pendidikan">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/1.png'; ?>" alt="Statistik Pegawai berdasarkan Tingkat Pendidikan">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Tingkat Pendidikan</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-jabatan">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/2.png'; ?>" alt="Statistik Pegawai berdasarkan Jabatan">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Jabatan</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-golongan">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/3.png'; ?>" alt="Statistik Pegawai berdasarkan Golongan">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Golongan</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-jenis-kelamin">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/4.png'; ?>" alt="Statistik Pegawai berdasarkan Jenis Kelamin">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Jenis Kelamin</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-kelas-jabatan">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/5.png'; ?>" alt="Statistik Pegawai berdasarkan Kelas Jabatan">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Kelas Jabatan</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-jurusan">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/6.png'; ?>" alt="Statistik Pegawai berdasarkan Jurusan">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Jurusan</h5>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 mt-5 text-center features-icon-box">
                                <div class="action-statistik-jabatan-kategori">
                                    <div class="features-icon mb-4">
                                        <img class="w-100" src="<?= base_url() . 'assets/materialize/img/icons/ewai_icon/7.png'; ?>" alt="Statistik Pegawai berdasarkan Jabatan Struktural, Fungsional, Pelaksana">
                                    </div>
                                    <h5 class="mb-2">Statistik Pegawai berdasarkan Jabatan Struktural, Fungsional, Pelaksana</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3 d-flex justify-content-start">
                                    <button class="btn btn-sm btn-primary" id="btn-export-pdf-statistik"><i class="fa fa-file-pdf-o me-1"></i> Download PDF</button>
                                </div>
                                <div id="chart-alert" style="display: none;">
                                    <div class="alert text-center alert-warning alert-dismissible p-3 bg-warning-light fs14 mb-2">
                                        <i class="fa fa-info-circle me-2"></i>Pilih menu statistik
                                    </div>
                                </div>
                                <div id="space-statistik-detail" style="display: none;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function () {
        $('#chart-alert').show();
        $('#space-menu-statistik').show();
        
        var selectedKategori = 'ALL';
        var lastSelectedStatistik = null;

        function reloadCurrentStatistik() {
            if (lastSelectedStatistik) {
                lastSelectedStatistik.trigger('click');
            }
        }

        $('#filter-status-pegawai').on('change', function() {
            reloadCurrentStatistik();
        });

        $('.action-statistik-pendidikan').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-pendidikan');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_pendidikan'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-jabatan').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-jabatan');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_jabatan'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-golongan').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-golongan');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_golongan'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-jenis-kelamin').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-jenis-kelamin');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_jenis_kelamin'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-kelas-jabatan').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-kelas-jabatan');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_kelas_jabatan'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-jurusan').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-jurusan');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_kelas_jurusan'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })
        $('.action-statistik-jabatan-kategori').on('click', function () {
            lastSelectedStatistik = $('.action-statistik-jabatan-kategori');
            selectedKategori = $('#filter-status-pegawai').val();
            var url = '<?= base_url('ewai/sotk/statistik_pegawai_jabatan_struktural'); ?>';
            if (selectedKategori !== 'ALL') {
                url += '?kategori=' + encodeURIComponent(selectedKategori);
            }
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'html',
                success: function (html) {
                    $('#space-statistik-detail').html(html);
                    $('#space-statistik-detail').show();
                    $('#chart-alert').hide();
                }
            })
        })

        $(document).on('click', '#btn-export-pdf-statistik', function(e) {
            e.preventDefault();
            var $content = $('#space-statistik-detail').clone();
            
            if (!$content.html() || $content.html().trim() === '') {
                alert('Pilih menu statistik terlebih dahulu...');
                return;
            }
            
            $content.find('.dataTables_wrapper, .dataTables_scrollBody, .dataTables_scrollHead, .dataTables_scrollFoot').each(function() {
                var $innerTable = $(this).find('table');
                if ($innerTable.length > 0) {
                    $(this).replaceWith($innerTable.clone());
                }
            });
            
            $content.find('.dataTables_info, .dataTables_paginate, .dataTables_length, .dataTables_filter, .dataTables_processing').remove();
            
            $content.find('table thead tr td').each(function() {
                var $th = $('<th>').html($(this).html()).attr('align', $(this).attr('align'));
                $(this).replaceWith($th);
            });
            
            $content.find('table tfoot tr td').each(function() {
                $(this).attr('align', 'center');
            });
            
            $content.find('table').each(function() {
                $(this).removeAttr('style').removeAttr('id').removeAttr('class');
                $(this).addClass('print-table');
            });
            
            $content.find('table tr').removeAttr('style').removeAttr('class');
            $content.find('table td').removeAttr('style').removeAttr('class').removeAttr('data-sort');
            $content.find('table th').removeAttr('style').removeAttr('class').removeAttr('data-sort');
            
            $content.find('table').each(function() {
                var maxCols = 0;
                $(this).find('tr').each(function() {
                    var cols = $(this).find('td, th').length;
                    if (cols > maxCols) maxCols = cols;
                });
                if (maxCols > 0) {
                    $(this).find('td, th').css('width', (100 / maxCols) + '%');
                }
            });
            
            $content.find('table.print-table').each(function() {
                $(this).wrap('<div style="margin: 10px 0; page-break-inside: avoid; width: 100%;"></div>');
            });
            
            var w = window.open('', '_blank');
            var styles = '';
            
            document.querySelectorAll('link[rel="stylesheet"]').forEach(function(link) {
                if (link.href) styles += '<link rel="stylesheet" href="' + link.href + '">';
            });
            
            document.querySelectorAll('style').forEach(function(style) {
                styles += '<style>' + style.innerHTML + '</style>';
            });
            
            styles += '<style>';
            styles += '@page { size: A4 landscape; margin: 5mm; }';
            styles += '@media print { body { margin: 0; padding: 5px; -webkit-print-color-adjust: exact; print-color-adjust: exact; } .no-print { display: none !important; } }';
            styles += 'body { font-family: Arial, sans-serif; font-size: 9px; line-height: 1.1; color: #333; }';
            styles += 'h2 { font-size: 13px; margin: 3px 0 8px 0; padding: 0; font-weight: bold; }';
            styles += '.row { margin: 0 !important; padding: 0 !important; }';
            styles += '.col-sm-12 { padding: 0 !important; margin: 0 !important; margin-bottom: 8px !important; }';
            styles += 'svg, .chartjs-render-monitor, canvas { max-width: 100% !important; height: auto !important; page-break-inside: avoid; -webkit-print-color-adjust: exact; print-color-adjust: exact; }';
            styles += 'svg path, svg circle, svg rect, svg polygon { -webkit-print-color-adjust: exact; print-color-adjust: exact; }';
            styles += 'svg text, svg tspan { -webkit-print-color-adjust: exact; print-color-adjust: exact; }';
            styles += '.dataTables_scrollBody, .dataTables_wrapper { overflow: visible !important; height: auto !important; margin: 0 !important; padding: 0 !important; }';
            styles += 'div[id*="chart"] { margin: 10px 0 !important; padding: 10px 0 !important; page-break-inside: avoid !important; }';
            styles += 'table, table tr, table td, table th { border-collapse: collapse !important; margin: 0 !important; padding: 0 !important; }';
            styles += 'table.print-table { width: 100% !important; table-layout: auto; border: 2px solid #999 !important; margin: 10px 0 0 0 !important; }';
            styles += 'table.print-table thead { background-color: #4472C4 !important; }';
            styles += 'table.print-table thead tr { background-color: #4472C4 !important; }';
            styles += 'table.print-table thead th, table.print-table thead td { background-color: #4472C4 !important; color: #ffffff !important; border: 1px solid #2a5aa0 !important; padding: 6px 4px !important; text-align: center !important; font-weight: bold !important; font-size: 9px !important; }';
            styles += 'table.print-table tbody { }';
            styles += 'table.print-table tbody tr { }';
            styles += 'table.print-table tbody td { border: 1px solid #ccc !important; padding: 5px 4px !important; font-size: 9px !important; text-align: center !important; }';
            styles += 'table.print-table tbody td:first-child { text-align: left !important; padding-left: 6px !important; }';
            styles += 'table.print-table tbody tr:nth-child(even) { background-color: #f8f8f8 !important; }';
            styles += 'table.print-table tbody tr:nth-child(odd) { background-color: #ffffff !important; }';
            styles += 'table.print-table tfoot { background-color: #D9E1F2 !important; }';
            styles += 'table.print-table tfoot tr { background-color: #D9E1F2 !important; }';
            styles += 'table.print-table tfoot td { background-color: #D9E1F2 !important; color: #000000 !important; border: 1px solid #999 !important; padding: 6px 4px !important; font-weight: bold !important; font-size: 9px !important; text-align: center !important; }';
            styles += 'table.print-table tfoot td:first-child { text-align: left !important; padding-left: 6px !important; }';
            styles += '.highcharts-contextmenu { display: none !important; }';
            styles += '.highcharts-menu { display: none !important; }';
            styles += 'button.highcharts-exporting-group { display: none !important; }';
            styles += '*[align="center"] { text-align: center !important; }';
            styles += '*[align="left"] { text-align: left !important; }';
            styles += '*[align="right"] { text-align: right !important; }';
            styles += '</style>';
            
            w.document.write('<html><head><meta charset="UTF-8"><title>Statistik Pegawai</title>' + styles + '</head><body><h2>Statistik Pegawai</h2>' + $content.html() + '</body></html>');
            w.document.close();
            w.focus();
            setTimeout(function() { w.print(); }, 700);
        });
    })
</script>