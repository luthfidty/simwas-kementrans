<div id="calendar" class="m-0"></div>

<?php
$ci =& get_instance();
$tahun_sekarang = date('Y');

// 1. AMBIL DATA ULANG TAHUN
$ci->db->select('nama, tgl_lahir'); 
$ci->db->from('z_manajemen_auditor');
$ci->db->where('deleted', 0);
$pegawai_ultah = $ci->db->get()->result();

$ultah_dict = array();
for ($thn = $tahun_sekarang - 2; $thn <= $tahun_sekarang + 5; $thn++) {
    foreach($pegawai_ultah as $p) {
        if(!empty($p->tgl_lahir) && $p->tgl_lahir != '0000-00-00') {
            $tgl_ultah = $thn . '-' . date('m-d', strtotime($p->tgl_lahir));
            $nama_p = explode(' ', trim($p->nama))[0];
            $ultah_dict[$tgl_ultah] = isset($ultah_dict[$tgl_ultah]) ? $ultah_dict[$tgl_ultah] . ", " . $nama_p : $nama_p;
        }
    }
}

// 2. DATA HARI BESAR (STRUKTUR BARU)
$hari_besar_dict = array();

// --- Kategori: HARI LIBUR TETAP (Merah) ---
$libur_tetap = array(
    "01-01" => "Tahun Baru Masehi",
    "05-01" => "Hari Buruh Internasional",
    "06-01" => "Hari Lahir Pancasila",
    "08-17" => "HUT Kemerdekaan RI",
    "12-25" => "Hari Raya Natal"
);

// --- Kategori: HARI PERINGATAN (Kuning Stabilo) ---
$peringatan_tetap = array(
    "02-09" => "Hari Pers Nasional",
    "02-28" => "Hari Gizi Nasional",
    "04-06" => "Hari Nelayan Nasional",
    "04-07" => "Hari Kesehatan Dunia",
    "04-21" => "Hari Kartini",
    "05-02" => "Hari Pendidikan Nasional",
    "05-20" => "Hari Kebangkitan Nasional",
    "07-23" => "Hari Anak Nasional",
    "10-02" => "Hari Batik Nasional",
    "10-28" => "Hari Sumpah Pemuda",
    "11-10" => "Hari Pahlawan",
    "12-12" => "Hari Bakti Transmigrasi",
    "12-22" => "Hari Ibu"
);

// Gabungkan ke dictionary utama dengan penanda TIPE
for ($thn = $tahun_sekarang - 2; $thn <= $tahun_sekarang + 5; $thn++) {
    foreach($libur_tetap as $tgl => $nama) {
        $hari_besar_dict[$thn . '-' . $tgl] = array("nama" => $nama, "tipe" => "libur");
    }
    foreach($peringatan_tetap as $tgl => $nama) {
        $hari_besar_dict[$thn . '-' . $tgl] = array("nama" => $nama, "tipe" => "peringatan");
    }
}

// 3. AMBIL DARI DATABASE (Biasanya Idul Fitri dkk adalah LIBUR)
$ci->db->select('tanggal, keterangan');
$ci->db->from('z_parameter_hari_libur');
$hari_libur_db = $ci->db->get()->result();

foreach($hari_libur_db as $hl) {
    $hari_besar_dict[$hl->tanggal] = array("nama" => $hl->keterangan, "tipe" => "libur");
}

$ultah_json = json_encode($ultah_dict);
$hari_besar_json = json_encode($hari_besar_dict);
?>

<script type="text/javascript">
    $(document).ready(function () {
        var hariUltah = <?php echo $ultah_json; ?>;
        var hariBesar = <?php echo $hari_besar_json; ?>;

        $('#calendar').fullCalendar({
            header: { left: '', center: 'title', right: '' },
            validRange: { start: '<?=$start_date?>', end: '<?=$end_date?>' },
            dayRender: function(date, cell) {
                var tgl = date.format('YYYY-MM-DD');

                // Logika Render Hari Besar / Peringatan
                if (hariBesar[tgl]) {
                    var data = hariBesar[tgl];
                    var warnaText, warnaBg, borderClr;

                    if (data.tipe === 'libur') {
                        warnaText = '#c62828'; warnaBg = '#ffeaea'; borderClr = '#ffcdd2';
                    } else {
                        warnaText = '#221b03'; warnaBg = '#ffff00cf'; borderClr = '#e6e600';
                    }

                    cell.append(
                        '<div style="font-size: 9px; color:'+warnaText+'; font-weight: 700; padding: 2px 4px; margin-bottom: 2px; text-align: left; line-height:1.1;">' 
                        + data.nama + 
                        '</div>'
                    );
                    cell.css('background-color', warnaBg);
                }

                // Render Hari Ulang Tahun
                if (hariUltah[tgl]) {
                    cell.append(
                        '<div style="margin-top: 4px; margin-left: 2px; margin-right: 2px; padding: 3px 5px; background: #fce4ec; border-left: 3px solid #d81b60; color: #ad1457; font-size: 10px; font-weight: 600; border-radius: 0px 4px 4px 0px; line-height: 1.2;">' +
                        '<i class="fa fa-birthday-cake" style="margin-right: 5px; color: #d81b60;"></i>' + hariUltah[tgl] + 
                        '</div>'
                    );
                }
            },
            
            events : [
            <?php
            $first = true;
            if ($result) {
                foreach ($result as $row) {
                    $bg_tipe = '#666cff'; // Default Audit
                    if ($row->tipe_pengawasan == 'Reviu') $bg_tipe = '#26c6f9';
                    else if ($row->tipe_pengawasan == 'Evaluasi') $bg_tipe = '#444';
                    else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') $bg_tipe = '#ff4d49';
                    else if ($row->tipe_pengawasan == 'Non Audit') $bg_tipe = '#72e128';
                    else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') $bg_tipe = '#fdb528';

                    if (!$first) echo ","; $first = false;
            ?>
            {
                id : '<?=$row->id?>',
                title : '<?=$row->tipe_pengawasan?>',
                start : '<?=$row->start_date_header?>T00:01:00',
                end : '<?=$row->end_date_header?>T23:59:00',
                url : '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/<?=base64_encode($row->internal_id)?>',
                backgroundColor : '<?=$bg_tipe?>',
                borderColor : '<?=$bg_tipe?>',
                textColor : 'white',
                modal : 'true',
                allDay : false,
                icon : "fa fa-dot-circle-o",
                description : '<?=$row->tipe_pengawasan?>'
            }
            <?php } } ?>
            ],
            eventRender: function(event, element) {
                if(event.icon){ element.find(".fc-title").prepend("&nbsp;<i class='"+event.icon+"'></i>"); }
            },
            eventMouseover: function (data, event, view) {
                tooltip = '<div class="tooltiptopicevent" style="font-size:14px;width:500px;height:auto;background:#ffe68e;position:absolute;z-index:10001;padding:10px;line-height:200%;"><b>Deskripsi : </b><br>' + data.description + '</div>';
                $("body").append(tooltip);
                $(this).mouseover(function (e) {
                    $('.tooltiptopicevent').fadeIn('500');
                }).mousemove(function (e) {
                    $('.tooltiptopicevent').css('top', e.pageY + 10).css('left', e.pageX + 20);
                });
            },
            eventMouseout: function (data, event, view) {
                $('.tooltiptopicevent').remove();
            },
            eventClick: function(event) {
                if (event.url && "true" == event.modal) {
                    $.blockUI({ css: { border: 'none', backgroundColor: '#000', opacity: .5, color: '#fff' } });
                    $.get(event.url, function(a) {
                        setTimeout(function(){
                            $.unblockUI();
                            $("#activator").html(a);
                        }, 500);
                    });
                    return false;
                }
            }
        });
    });
</script>