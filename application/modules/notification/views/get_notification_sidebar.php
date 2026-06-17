<style type="text/css">
    .card-notification {
        max-height: 200px;
        margin: 0;
        padding: 0;
        font-family: 'Roboto';
        list-style: none;
        overflow-x: hidden;
    }

    .card-notification:hover {
        background: #c3dbff;
    }
</style>
<div class="card-header" style="padding: 10px 20px 10px 10px;color: #001f3f;">
    <h3 class="card-title fw200">You have <?=$notification->jumlah_notification?> notifications</h3>
    <div class="card-tools">
        <span class="close_sidebar" title="Close" style="cursor: pointer;">&#x2715;</span>
    </div>
</div>
<div class="card-body pd0">
    <div class="row">
        <div class="col-lg-12">
            <ul class="pd0">
                <?php
                if ($notification_result) 
                {
                    foreach ($notification_result as $row) 
                    {
                        $time = date('Y-m-d H:i:s');
                        $durasi_notif = (strtotime($time) - strtotime($row->created_on));
                        if ($row->foto != '') 
                        {
                            $foto = $row->foto;
                        }
                        else
                        {
                            $foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
                        }

                        if ($row->nama != '') 
                        {
                            $sender_name = $row->nama;
                        }
                        else
                        {
                            $sender_name = $row->display_name;
                        }
                        ?>
                        <li class="card-notification" title="<?=$row->message?>">
                            <a href="#" id="read-notification-<?=$row->id?>" style="margin: 0;padding: 10px 10px;display: block;white-space: nowrap;border-bottom: 1px solid #dee2e6;">
                                <div class="pull-left" style="float: left!important;">
                                    <img src="<?=$foto?>" class="img-circle" alt="User Image" style="margin: auto 10px auto auto;width: 40px;height: 40px;">
                                </div>
                                <h4 style="padding: 0;margin: 0 0 0 45px;color: #001f3f;font-size: 15px;position: relative;">
                                    <?=$sender_name?>
                                    <small style="color: #999999;font-size: 10px;position: absolute;top: 0;right: 0;"><i class="fa fa-clock-o"></i> 
                                        <?php
                                        date_default_timezone_set("Asia/Jakarta");
                                        $a = floor($durasi_notif / 86400);
                                        $sisa = $durasi_notif % 86400;
                                        $b  = floor($sisa / 3600);
                                        $sisa = $sisa % 3600;
                                        $c = floor($sisa / 60);
                                        $sisa = $sisa % 60;
                                        $d = floor($sisa / 1);
                                        if ($a) {
                                            echo "".$a." Days";
                                        } elseif ($b) {
                                            echo "".$b." Hours";
                                        } elseif ($c) {
                                            echo "".$c." Mins";
                                        } elseif ($d) {
                                            echo "".$d." Secs";
                                        }
                                        ?>
                                    </small>
                                </h4>
                                <p style="margin: 0 0 0 45px;font-size: 12px;color: #888888;white-space: normal; word-wrap: break-word;"><?= $row->subject ?> - <?= $row->message ?></p>
                            </a>
                        </li>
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
                                                // PERBAIKAN: Jika ada URL, langsung redirect di halaman yang sama (bukan open tab baru)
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
                                            // Fallback jika AJAX bermasalah agar user tetap bisa redirect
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
                    <img src="<?php echo base_url(); ?>empty-notification.png" class="user-image" alt="User Image" style="width: 100%;">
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