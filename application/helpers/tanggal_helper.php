<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('tanggal'))
{
	function tanggal($tgl)
	{
		if (($tgl!='') && (substr($tgl,0,2)!='00'))
		{
			$bulan = array(
				'Januari', 
				'Februari', 
				'Maret', 
				'April', 
				'Mei', 
				'Juni', 
				'Juli', 
				'Agustus', 
				'September', 
				'Oktober', 
				'November', 
				'Desember'
			);
			
			$thn = substr($tgl,0,4);
			$bln = $bulan[((substr($tgl,5,2) - 1) * 1)];
			$tgl = substr($tgl,8,2);
			
			return $tgl.' '.$bln.' '.$thn;
		}
	}   

	function tanggal2($tgl)
	{
		if (($tgl!='') && (substr($tgl,0,2)!='00'))
		{
			$bulan = array(
				'Januari', 
				'Februari', 
				'Maret', 
				'April', 
				'Mei', 
				'Juni', 
				'Juli', 
				'Agustus', 
				'September', 
				'Oktober', 
				'November', 
				'Desember'
			);
			
			$thn = substr($tgl,0,4);
			$bln = $bulan[((substr($tgl,5,2) - 1) * 1)];

			$tgl = substr($tgl,8,2);
			$tgl_awal = substr($tgl,0,1);
			if ($tgl_awal == 0) 
			{
				$tanggal = substr($tgl,1,1);
			}
			else
			{
				$tanggal = $tgl;
			}

			return $tanggal.' '.$bln.' '.$thn;
		}
	} 

	function hari($tanggal)
	{
		if (($tanggal!='') && (substr($tanggal,0,2)!='00'))
		{			
			$extanggal	= explode("-",$tanggal);			$tgl = $extanggal[1].'/'.$extanggal[2].'/'.$extanggal[0];			$unix = strtotime($tgl);			$hari = date("D", $unix); 
		// hasilnya 3 huruf nama hari bahasa inggris			# supaya harinya menjadi bahasa indonesia maka harus kita gant/replace			$hari = str_replace('Sun', 'Minggu', $hari);			$hari = str_replace('Mon', 'Senin', $hari);			$hari = str_replace('Tue', 'Selasa', $hari);			$hari = str_replace('Wed', 'Rabu', $hari);			$hari = str_replace('Thu', 'Kamis', $hari);			$hari = str_replace('Fri', 'Jumat', $hari);			$hari = str_replace('Sat', 'Sabtu', $hari);			return $hari;
		}
	}
}

if (!function_exists('tanggal3'))
{
  function tanggal3($waktu)
  {
    $hari_array = array(
      'Minggu',
      'Senin',
      'Selasa',
      'Rabu',
      'Kamis',
      'Jumat',
      'Sabtu'
    );
    $hr = date('w', strtotime($waktu));
    $hari = $hari_array[$hr];
    $tanggal = date('j', strtotime($waktu));
    $bulan_array = array(
      1 => 'Januari',
      2 => 'Februari',
      3 => 'Maret',
      4 => 'April',
      5 => 'Mei',
      6 => 'Juni',
      7 => 'Juli',
      8 => 'Agustus',
      9 => 'September',
      10 => 'Oktober',
      11 => 'November',
      12 => 'Desember',
    );
    $bl = date('n', strtotime($waktu));
    $bulan = $bulan_array[$bl];
    $tahun = date('Y', strtotime($waktu));
    $jam = date( 'H:i:s', strtotime($waktu));

    return $hari.'|'.$tanggal.'|'.$bulan.'|'.$tahun;
  }
}

if (!function_exists('tanggal4'))
{
  function tanggal4($tgl)
  {
    $hari_array = array(
      'Min',
      'Sen',
      'Sel',
      'Rab',
      'Kam',
      'Jum',
      'Sab'
    );
    $hr = date('w', strtotime($tgl));
    $hari = $hari_array[$hr];
    $tanggal = date('j', strtotime($tgl));
    $bulan_array = array(
      1 => 'Jan',
      2 => 'Feb',
      3 => 'Mar',
      4 => 'Apr',
      5 => 'Mei',
      6 => 'Jun',
      7 => 'Jul',
      8 => 'Agu',
      9 => 'Sep',
      10 => 'Okt',
      11 => 'Nov',
      12 => 'Des',
    );
    $bl = date('n', strtotime($tgl));
    $bulan = $bulan_array[$bl];
    $tahun = date('Y', strtotime($tgl));
    $jam = date( 'H:i:s', strtotime($tgl));

    return $tanggal.' '.$bulan.' '.$tahun;
  }
}

if (!function_exists('tanggal5'))
{
  function tanggal5($tgl)
  {
    $hari_array = array(
      'Min',
      'Sen',
      'Sel',
      'Rab',
      'Kam',
      'Jum',
      'Sab'
    );
    $hr = date('w', strtotime($tgl));
    $hari = $hari_array[$hr];
    $tanggal = date('j', strtotime($tgl));
    $bulan_array = array(
      1 => 'Jan',
      2 => 'Feb',
      3 => 'Mar',
      4 => 'Apr',
      5 => 'Mei',
      6 => 'Jun',
      7 => 'Jul',
      8 => 'Agu',
      9 => 'Sep',
      10 => 'Okt',
      11 => 'Nov',
      12 => 'Des',
    );
    $bl = date('n', strtotime($tgl));
    $bulan = $bulan_array[$bl];
    $tahun = date('Y', strtotime($tgl));
    $jam = date( 'H:i:s', strtotime($tgl));

    return $hari.', '.$tanggal.' '.$bulan.' '.$tahun;
  }
}

if (!function_exists('tanggal6'))
{
  function tanggal6($start_date, $end_date)
  {
    $hari_awal     = explode('|', tanggal3($start_date))[0];
    $hari_akhir    = explode('|', tanggal3($end_date))[0];
    $tanggal_awal  = date('j', strtotime($start_date));
    $tanggal_akhir = date('j', strtotime($end_date));
    $bulan_awal    = date('M', strtotime($start_date));
    $bulan_akhir   = date('M', strtotime($end_date));
    $tahun_awal    = date('Y', strtotime($start_date));
    $tahun_akhir   = date('Y', strtotime($end_date));
    if ($start_date != $end_date) {
      if ($bulan_awal != $bulan_akhir) {
        $tanggal_penugasan = $hari_awal." - ".$hari_akhir.", ".$tanggal_awal." ".$bulan_awal." - ".$tanggal_akhir." ".$bulan_akhir." ".$tahun_akhir."";
      } else {
        $tanggal_penugasan = $hari_awal." - ".$hari_akhir.", ".$tanggal_awal." - ".$tanggal_akhir." ".$bulan_awal." ".$tahun_akhir."";
      }
    } else {
      $tanggal_penugasan = $hari_awal.", ".$tanggal_awal." ".$bulan_awal." ".$tahun_awal."";
    }
    return $tanggal_penugasan;
  }
}

if (!function_exists('tanggal7'))
{
  function tanggal7($tgl)
  {
    $hari_array = array(
      'Minggu',
      'Senin',
      'Selasa',
      'Rabu',
      'Kamis',
      'Jumat',
      'Sabtu'
    );
    $hr = date('w', strtotime($tgl));
    $hari = $hari_array[$hr];
    $tanggal = date('j', strtotime($tgl));
    $bulan_array = array(
      1 => 'Jan',
      2 => 'Feb',
      3 => 'Mar',
      4 => 'Apr',
      5 => 'Mei',
      6 => 'Jun',
      7 => 'Jul',
      8 => 'Agu',
      9 => 'Sep',
      10 => 'Okt',
      11 => 'Nov',
      12 => 'Des',
    );
    $bl = date('n', strtotime($tgl));
    $bulan = $bulan_array[$bl];
    $tahun = date('Y', strtotime($tgl));
    $jam = date( 'H:i:s', strtotime($tgl));

    return $hari.', '.$tanggal.' '.$bulan.' '.$tahun;
  }
}

if (!function_exists('tanggal8'))
{
  function tanggal8($tgl)
  {
    $hari_array = array(
      'Minggu',
      'Senin',
      'Selasa',
      'Rabu',
      'Kamis',
      'Jumat',
      'Sabtu'
    );
    $hr = date('w', strtotime($tgl));
    $hari = $hari_array[$hr];
    $tanggal = date('j', strtotime($tgl));
    $bulan_array = array(
      1 => 'Januari',
      2 => 'Februari',
      3 => 'Maret',
      4 => 'April',
      5 => 'Mei',
      6 => 'Juni',
      7 => 'Juli',
      8 => 'Agustus',
      9 => 'September',
      10 => 'Oktober',
      11 => 'November',
      12 => 'Desember',
    );
    $bl = date('n', strtotime($tgl));
    $bulan = $bulan_array[$bl];
    $tahun = date('Y', strtotime($tgl));
    $jam = date( 'H:i:s', strtotime($tgl));

    return $hari.', '.$tanggal.' '.$bulan.' '.$tahun;
  }
}

if (!function_exists('getRangeBulanTahun'))
{
  function getRangeBulanTahun($tanggal_awal, $tanggal_akhir) {
    // Array nama bulan dalam bahasa Indonesia
    $bulanIndo = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    // Mengubah format tanggal ke timestamp
    $timeAwal = strtotime($tanggal_awal);
    $timeAkhir = strtotime($tanggal_akhir);
    
    // Mendapatkan bulan dan tahun dari masing-masing tanggal
    $bulanAwal = date('n', $timeAwal);
    $tahunAwal = date('Y', $timeAwal);
    $bulanAkhir = date('n', $timeAkhir);
    $tahunAkhir = date('Y', $timeAkhir);

    // Jika tahun sama
    if ($tahunAwal == $tahunAkhir) {
        // Jika bulan sama
        if ($bulanAwal == $bulanAkhir) {
            return $bulanIndo[$bulanAwal] . " " . $tahunAwal;
        } else {
            return $bulanIndo[$bulanAwal] . " - " . $bulanIndo[$bulanAkhir] . " " . $tahunAwal;
        }
    } else {
        // Jika tahun berbeda
        return $bulanIndo[$bulanAwal] . " " . $tahunAwal . " s.d. " . $bulanIndo[$bulanAkhir] . " " . $tahunAkhir;
    }
  }
}

if (!function_exists('hitungWaktuLalu'))
{
  function hitungWaktuLalu($waktuInput) {
    // Ubah input waktu menjadi timestamp
    $timestampWaktu = strtotime($waktuInput);
    $timestampSekarang = time();

    // Hitung selisih waktu dalam detik
    $selisihDetik = $timestampSekarang - $timestampWaktu;

    // Definisikan batas waktu untuk berbagai kategori
    $detikDalamMenit = 60;
    $detikDalamJam = 60 * 60;
    $detikDalamHari = 24 * 60 * 60;
    $detikDalamBulan = 30 * 24 * 60 * 60;

    // Cek kategori waktu
    if ($selisihDetik < $detikDalamMenit) {
        return $selisihDetik . " detik yang lalu";
    } elseif ($selisihDetik < $detikDalamJam) {
        $selisihMenit = floor($selisihDetik / $detikDalamMenit);
        return $selisihMenit . " menit yang lalu";
    } elseif ($selisihDetik < $detikDalamHari) {
        $selisihJam = floor($selisihDetik / $detikDalamJam);
        return $selisihJam . " jam yang lalu";
    } elseif ($selisihDetik < $detikDalamBulan) {
        $selisihHari = floor($selisihDetik / $detikDalamHari);
        return $selisihHari . " hari yang lalu";
    } else {
        // Jika lebih dari 1 bulan, tampilkan format tanggal
        return tanggal2(date("Y-m-d", $timestampWaktu));
    }
  }
}

if (!function_exists('hitungWaktuLalu2'))
{
  function hitungWaktuLalu2($waktuInput) {
    // Ubah input waktu menjadi timestamp
    $timestampWaktu = strtotime($waktuInput);
    $timestampSekarang = time();

    // Hitung selisih waktu dalam detik
    $selisihDetik = $timestampSekarang - $timestampWaktu;

    // Definisikan batas waktu untuk berbagai kategori
    $detikDalamMenit = 60;
    $detikDalamJam = 60 * 60;
    $detikDalamHari = 24 * 60 * 60;
    $detikDalamBulan = 30 * 24 * 60 * 60;

    // Cek kategori waktu
    if ($selisihDetik < $detikDalamMenit) {
        return $selisihDetik . " sec ago";
    } elseif ($selisihDetik < $detikDalamJam) {
        $selisihMenit = floor($selisihDetik / $detikDalamMenit);
        return $selisihMenit . " min ago";
    } elseif ($selisihDetik < $detikDalamHari) {
        $selisihJam = floor($selisihDetik / $detikDalamJam);
        return $selisihJam . " hour ago";
    } elseif ($selisihDetik < $detikDalamBulan) {
        $selisihHari = floor($selisihDetik / $detikDalamHari);
        return $selisihHari . " day ago";
    } else {
        // Jika lebih dari 1 bulan, tampilkan format tanggal
        return tanggal2(date("Y-m-d", $timestampWaktu));
    }
  }
}

if (!function_exists('formatTime'))
{
  function formatTime($time) {
    // Pecah string berdasarkan spasi
    $parts = explode(' ', $time);
    $result = [];

    // Loop setiap bagian untuk menghapus yang bernilai "0"
    for ($i = 0; $i < count($parts); $i += 2) {
        if ($parts[$i] != '0') {
            $result[] = $parts[$i] . ' ' . $parts[$i + 1];
        }
    }

    // Gabungkan kembali menjadi string
    return !empty($result) ? implode(' ', $result) : '0 detik';
  }
}

/* End of file tanggal_helper.php */
/* Location: ./application/helpers/tanggal_helper.php */
