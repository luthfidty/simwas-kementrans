<style type="text/css">
    .card-notification {
        max-height: 200px;
        margin: 0;
        padding: 0;
        font-family: 'Roboto', sans-serif;
        list-style: none;
        overflow-x: hidden;
    }

    .card-notification:hover a {
        background: #eef5ff !important;
        transition: 0.2s;
    }

    /* Styling khusus untuk ikon bulat */
    .icon-notif-circle {
        float: left!important;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        color: white;
        margin: auto 12px auto auto;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>

<div class="card-header" style="padding: 15px 20px; color: #001f3f; border-bottom: 1px solid #dee2e6;">
    <h3 class="card-title fw800" style="font-size: 16px;">
        <i class="fa fa-bell-o mr-2"></i> You have <?=$notification->jumlah_notification?> new notifications
    </h3>
    <div class="card-tools">
        <span class="close_sidebar" title="Close" style="cursor: pointer; font-size: 18px;">&#x2715;</span>
    </div>
</div>

<div class="card-body pd0" style="overflow-y: auto; max-height: 85vh;">
    <div class="row">
        <div class="col-lg-12">
            <ul class="pd0" style="margin-bottom: 0;">
                <?php
                if ($notification_result) 
                {
                    foreach ($notification_result as $row) 
                    {
                        // 1. HITUNG DURASI WAKTU
                        $time = date('Y-m-d H:i:s');
                        $durasi_notif = (strtotime($time) - strtotime($row->created_on));
                        
                        // 2. TENTUKAN NAMA PENGIRIM
                        $sender_name = ($row->nama != '') ? $row->nama : $row->display_name;
                        
                        // 3. LOGIKA INDIKATOR UNREAD (BELUM DIBACA)
                        $is_unread = ($row->read == 0);
                        $bg_color  = $is_unread ? '#f4f8ff' : '#ffffff'; // Biru pudar jika belum dibaca
                        $font_weight = $is_unread ? 'bold' : 'normal';
                        $text_color  = $is_unread ? '#001f3f' : '#555555';

                        // 4. LOGIKA IKON DINAMIS BERDASARKAN KATA KUNCI (SUBJECT/MESSAGE)
                        $subject_lower = strtolower($row->subject);
                        $message_lower = strtolower($row->message);
                        
                        $icon_class = 'fa-info';      // Ikon default
                        $icon_bg    = '#17a2b8';      // Warna default (Info/Biru)

                        if (strpos($subject_lower, 'disetujui') !== false || strpos($message_lower, 'disetujui') !== false) {
                            $icon_class = 'fa-check';
                            $icon_bg    = '#28a745'; // Hijau (Sukses)
                        } 
                        elseif (strpos($subject_lower, 'ditolak') !== false || strpos($subject_lower, 'dikembalikan') !== false || strpos($message_lower, 'ditolak') !== false) {
                            $icon_class = 'fa-times';
                            $icon_bg    = '#dc3545'; // Merah (Gagal/Ditolak)
                        } 
                        elseif (strpos($subject_lower, 'divalidasi') !== false || strpos($subject_lower, 'proses') !== false) {
                            $icon_class = 'fa-hourglass-half';
                            $icon_bg    = '#ffc107'; // Kuning (Menunggu/Proses)
                        }
                        ?>
                        
                        <li class="card-notification" title="<?=$row->message?>">
                            <!-- Background dinamis berdasarkan status 'read' -->
                            <a href="#" id="read-notification-<?=$row->id?>" style="margin: 0; padding: 12px 15px; display: block; white-space: normal; border-bottom: 1px solid #dee2e6; background-color: <?=$bg_color?>; text-decoration: none;">
                                
                                <!-- Ikon Dinamis -->
                                <div class="icon-notif-circle" style="background-color: <?=$icon_bg?>;">
                                    <i class="fa <?=$icon_class?> fa-lg"></i>
                                </div>
                                
                                <!-- Konten Notifikasi -->
                                <h4 style="padding: 0; margin: 0 0 5px 55px; color: <?=$text_color?>; font-size: 14px; position: relative; font-weight: <?=$font_weight?>;">
                                    <?= $row->subject ?>
                                    
                                    <small style="color: #999999; font-size: 11px; position: absolute; top: 0; right: 0; font-weight: normal;">
                                        <i class="fa fa-clock-o"></i> 
                                        <?php
                                        date_default_timezone_set("Asia/Jakarta");
                                        $a = floor($durasi_notif / 86400);
                                        $sisa = $durasi_notif % 86400;
                                        $b  = floor($sisa / 3600);
                                        $sisa = $sisa % 3600;
                                        $c = floor($sisa / 60);
                                        $sisa = $sisa % 60;
                                        $d = floor($sisa / 1);
                                        
                                        if ($a) { echo "".$a."d"; } 
                                        elseif ($b) { echo "".$b."h"; } 
                                        elseif ($c) { echo "".$c."m"; } 
                                        elseif ($d) { echo "".$d."s"; }
                                        ?>
                                    </small>
                                </h4>
                                <p style="margin: 0 0 0 55px; font-size: 12px; color: #666; white-space: normal; word-wrap: break-word; line-height: 1.4;">
                                    <?= $row->message ?>
                                </p>
                            </a>
                        </li>

                        <!-- Script AJAX tetap sama persis seperti aslimu -->
                        <script type="text/javascript">
                            $(document).ready(function () {
                                $('#read-notification-<?=$row->id?>').bind('click', function(e) {
                                    e.preventDefault();
                                    $.ajax({
                                        type: "POST",
                                        url : "<?php echo site_url('/notification/notification/read_notification')?>",
                                        dataType: "json",
                                        data: {notification_id: '<?=$row->id?>'},
                                        success: function(json){    
                                            console.log(json);
                                            <?php
                                            if ($row->type == 'MODAL') 
                                            {
                                                ?>
                                                $.ajax({
                                                    url: '<?=$row->url?>',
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
                                                            $('#modal-notification').html(data);
                                                        }, 500);
                                                    }
                                                });
                                                <?php
                                            }
                                            else 
                                            {
                                                if (!empty($row->url)) {
                                                    ?>
                                                    window.location.href = "<?php echo site_url($row->url); ?>";
                                                    <?php
                                                } else {
                                                    ?>
                                                    window.location.reload();
                                                    <?php
                                                }
                                            }
                                            ?>
                                        },
                                        error: function() {
                                            <?php if (!empty($row->url)) : ?>
                                                window.location.href = "<?php echo site_url($row->url); ?>";
                                            <?php endif; ?>
                                        }
                                    });
                                });                                             
                            });
                        </script>
                        <?php
                    }
                }
                else
                {
                    ?>
                    <div style="text-align: center; padding: 40px 20px;">
                        <img src="<?php echo base_url(); ?>empty-notification.png" alt="No Notifications" style="width: 150px; opacity: 0.5; margin-bottom: 15px;">
                        <h5 style="color: #999; font-size: 15px;">Belum ada notifikasi baru</h5>
                    </div>
                    <?php
                }
                ?>
            </ul>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('.close_sidebar').bind('click', function(e) {
            e.preventDefault();
            $(".sidebar_notification").toggleClass('is-shift-sidebar-notification');
        });
    });
</script>