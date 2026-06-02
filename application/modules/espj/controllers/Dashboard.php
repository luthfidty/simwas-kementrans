<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends Cms_Controller {

	var $module_path = '/espj';
	var $controller_path = '/dashboard';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('spj_model', null, true);
		$this->load->model('dashboard_model', null, true);
	}

  public function rpd()
  {
    $this->auth->restrict('Espj.Dashboard.Rpd');
    $tahun = date('Y');
    $bulan = date('m');

    $list_tahun = [
      date('Y') => date('Y'),
      date('Y')-1 => date('Y')-1
    ];
    Template::set('list_tahun', $list_tahun);

    $list_bulan = [
      '01' => 'Januari',
      '02' => 'Februari',
      '03' => 'Maret',
      '04' => 'April',
      '05' => 'Mei',
      '06' => 'Juni',
      '07' => 'Juli',
      '08' => 'Agustus',
      '09' => 'September',
      '10' => 'Oktober',
      '11' => 'November',
      '12' => 'Desember'
    ];
		Template::set('list_bulan', $list_bulan);

    $kode_sts_history = $this->db->query("SELECT * FROM z_anggaran_status WHERE tahun = '$tahun' ORDER BY created_at DESC")->row()->kode_sts_history;

    $list_anggaran_status[''] = 'Status Anggaran';
    $query = $this->db->query("SELECT * FROM z_anggaran_status WHERE tahun = '$tahun' ORDER BY created_at DESC")->result();
    foreach ($query as $row) { $list_anggaran_status[$row->kode_sts_history] = $row->kode_sts_history.' - '.$row->jenis_revisi; }
    Template::set('list_anggaran_status', $list_anggaran_status);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('kode_sts_history', $kode_sts_history);
		Template::set('toolbar_title','Dashboard RPD');
    Template::render();
  }

  public function rpd_content()
  {
    $this->auth->restrict('Espj.Dashboard.Rpd');
    $tahun            = $this->input->post('tahun');
    $bulan            = $this->input->post('bulan');
    $kode_sts_history = $this->input->post('kode_sts_history');
    $tanggal_awal     = date($tahun.'-'.$bulan.'-01');
    $tanggal_akhir    = date("Y-m-t", strtotime($tanggal_awal));

    $rpd_barang = $this->dashboard_model->get_rpd($tahun, $kode_sts_history, '52');
    Template::set('rpd_barang', $rpd_barang);

    $rpd_modal = $this->dashboard_model->get_rpd($tahun, $kode_sts_history, '53');
    Template::set('rpd_modal', $rpd_modal);

    $rpd_pegawai = $this->dashboard_model->get_rpd($tahun, $kode_sts_history, '51');
    Template::set('rpd_pegawai', $rpd_pegawai);

    // Perjadin
		$bb_sp2d_perjadin = $this->dashboard_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, 'z_sp2d');
    $bm_sp2d_perjadin = 0;
    $bp_sp2d_perjadin = 0;
    $bb_spby_perjadin = $this->dashboard_model->get_summary_pembayaran_perjadin($tanggal_awal, $tanggal_akhir, 'z_spby');
    $bm_spby_perjadin = 0;
    $bp_spby_perjadin = 0;
    $bb_outstanding_perjadin = $this->dashboard_model->get_summary_perjadin_outstanding($tanggal_awal, $tanggal_akhir);
    $bm_outstanding_perjadin = 0;
    $bp_outstanding_perjadin = 0;

    // Paket Meeting
    $bb_sp2d_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_sp2d', '52');
    $bm_sp2d_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_sp2d', '53');
    $bp_sp2d_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_sp2d', '51');
    $bb_spby_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_spby', '52');
    $bm_spby_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_spby', '53');
    $bp_spby_paket_meeting = $this->dashboard_model->get_summary_pembayaran_paket_meeting($tanggal_awal, $tanggal_akhir, 'z_spby', '51');
    $bb_outstanding_paket_meeting = $this->dashboard_model->get_summary_paket_meeting_outstanding($tanggal_awal, $tanggal_akhir, '52');
    $bm_outstanding_paket_meeting = $this->dashboard_model->get_summary_paket_meeting_outstanding($tanggal_awal, $tanggal_akhir, '53');
    $bp_outstanding_paket_meeting = $this->dashboard_model->get_summary_paket_meeting_outstanding($tanggal_awal, $tanggal_akhir, '51');

    // Narsum
    $bb_sp2d_narsum = $this->dashboard_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, 'z_sp2d');
    $bm_sp2d_narsum = 0;
    $bp_sp2d_narsum = 0;
    $bb_spby_narsum = $this->dashboard_model->get_summary_pembayaran_narsum($tanggal_awal, $tanggal_akhir, 'z_spby');
    $bm_spby_narsum = 0;
    $bp_spby_narsum = 0;
    $bb_outstanding_narsum = $this->dashboard_model->get_summary_narsum_outstanding($tanggal_awal, $tanggal_akhir);
    $bm_outstanding_narsum = 0;
    $bp_outstanding_narsum = 0;

    // Non Perjadin
    $bb_sp2d_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_sp2d', '52');
    $bm_sp2d_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_sp2d', '53');
    $bp_sp2d_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_sp2d', '51');
    $bb_spby_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_spby', '52');
    $bm_spby_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_spby', '53');
    $bp_spby_nonperjadin = $this->dashboard_model->get_summary_pembayaran_nonperjadin($tanggal_awal, $tanggal_akhir, 'z_spby', '51');
    $bb_outstanding_nonperjadin = $this->dashboard_model->get_summary_nonperjadin_outstanding($tanggal_awal, $tanggal_akhir, '52');
    $bm_outstanding_nonperjadin = $this->dashboard_model->get_summary_nonperjadin_outstanding($tanggal_awal, $tanggal_akhir, '53');
    $bp_outstanding_nonperjadin = $this->dashboard_model->get_summary_nonperjadin_outstanding($tanggal_awal, $tanggal_akhir, '51');

    // Belanja Pegawai
    $bb_sp2d_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_sp2d', '52');
    $bm_sp2d_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_sp2d', '53');
    $bp_sp2d_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_sp2d', '51');
    $bb_spby_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_spby', '52');
    $bm_spby_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_spby', '53');
    $bp_spby_belanja_pegawai = $this->dashboard_model->get_summary_pembayaran_belanja_pegawai($tanggal_awal, $tanggal_akhir, 'z_spby', '51');
    $bb_outstanding_belanja_pegawai = $this->dashboard_model->get_summary_belanja_pegawai_outstanding($tanggal_awal, $tanggal_akhir, '52');
    $bm_outstanding_belanja_pegawai = $this->dashboard_model->get_summary_belanja_pegawai_outstanding($tanggal_awal, $tanggal_akhir, '53');
    $bp_outstanding_belanja_pegawai = $this->dashboard_model->get_summary_belanja_pegawai_outstanding($tanggal_awal, $tanggal_akhir, '51');

    // Kontraktual
    $bb_sp2d_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_sp2d', '52');
    $bm_sp2d_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_sp2d', '53');
    $bp_sp2d_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_sp2d', '51');
    $bb_spby_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_spby', '52');
    $bm_spby_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_spby', '53');
    $bp_spby_kontraktual = $this->dashboard_model->get_summary_pembayaran_kontraktual($tanggal_awal, $tanggal_akhir, 'z_spby', '51');
    $bb_outstanding_kontraktual = $this->dashboard_model->get_summary_kontraktual_outstanding($tanggal_awal, $tanggal_akhir, '52');
    $bm_outstanding_kontraktual = $this->dashboard_model->get_summary_kontraktual_outstanding($tanggal_awal, $tanggal_akhir, '53');
    $bp_outstanding_kontraktual = $this->dashboard_model->get_summary_kontraktual_outstanding($tanggal_awal, $tanggal_akhir, '51');

    // Honor SK
    $bb_sp2d_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_sp2d', '52');
    $bm_sp2d_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_sp2d', '53');
    $bp_sp2d_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_sp2d', '51');
    $bb_spby_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_spby', '52');
    $bm_spby_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_spby', '53');
    $bp_spby_sk = $this->dashboard_model->get_summary_pembayaran_sk($tanggal_awal, $tanggal_akhir, 'z_spby', '51');
    $bb_outstanding_sk = $this->dashboard_model->get_summary_sk_outstanding($tanggal_awal, $tanggal_akhir, '52');
    $bm_outstanding_sk = $this->dashboard_model->get_summary_sk_outstanding($tanggal_awal, $tanggal_akhir, '53');
    $bp_outstanding_sk = $this->dashboard_model->get_summary_sk_outstanding($tanggal_awal, $tanggal_akhir, '51');

    // Total Belanja Barang
    $bb_sp2d_total = $bb_sp2d_perjadin->total_nominal + $bb_sp2d_paket_meeting->total_nominal + $bb_sp2d_narsum->total_nominal + $bb_sp2d_nonperjadin->total_nominal + $bb_sp2d_belanja_pegawai->total_nominal + $bb_sp2d_kontraktual->total_nominal + $bb_sp2d_sk->total_nominal;
    $bb_spby_total = $bb_spby_perjadin->total_nominal + $bb_spby_paket_meeting->total_nominal + $bb_spby_narsum->total_nominal + $bb_spby_nonperjadin->total_nominal + $bb_spby_belanja_pegawai->total_nominal + $bb_spby_kontraktual->total_nominal + $bb_spby_sk->total_nominal;
    $bb_outstanding_total = $bb_outstanding_perjadin->total_nominal + $bb_outstanding_paket_meeting->total_nominal + $bb_outstanding_narsum->total_nominal + $bb_outstanding_nonperjadin->total_nominal + $bb_outstanding_belanja_pegawai->total_nominal + $bb_outstanding_kontraktual->total_nominal + $bb_outstanding_sk->total_nominal;
    Template::set('bb_sp2d_total', $bb_sp2d_total);
    Template::set('bb_spby_total', $bb_spby_total);
    Template::set('bb_outstanding_total', $bb_outstanding_total);

    // Total Belanja Modal
    $bm_sp2d_total = $bm_sp2d_perjadin + $bm_sp2d_paket_meeting->total_nominal + $bm_sp2d_narsum + $bm_sp2d_nonperjadin->total_nominal + $bm_sp2d_belanja_pegawai->total_nominal + $bm_sp2d_kontraktual->total_nominal + $bm_sp2d_sk->total_nominal;
    $bm_spby_total = $bm_spby_perjadin + $bm_spby_paket_meeting->total_nominal + $bm_spby_narsum + $bm_spby_nonperjadin->total_nominal + $bm_spby_belanja_pegawai->total_nominal + $bm_spby_kontraktual->total_nominal + $bm_spby_sk->total_nominal;
    $bm_outstanding_total = $bm_outstanding_perjadin + $bm_outstanding_paket_meeting->total_nominal + $bm_outstanding_narsum + $bm_outstanding_nonperjadin->total_nominal + $bm_outstanding_belanja_pegawai->total_nominal + $bm_outstanding_kontraktual->total_nominal + $bm_outstanding_sk->total_nominal;
    Template::set('bm_sp2d_total', $bm_sp2d_total);
    Template::set('bm_spby_total', $bm_spby_total);
    Template::set('bm_outstanding_total', $bm_outstanding_total);

    // Total Belanja Pegawai
    $bp_sp2d_total = $bp_sp2d_perjadin + $bp_sp2d_paket_meeting->total_nominal + $bp_sp2d_narsum + $bp_sp2d_nonperjadin->total_nominal + $bp_sp2d_belanja_pegawai->total_nominal + $bp_sp2d_kontraktual->total_nominal + $bp_sp2d_sk->total_nominal;
    $bp_spby_total = $bp_spby_perjadin + $bp_spby_paket_meeting->total_nominal + $bp_spby_narsum + $bp_spby_nonperjadin->total_nominal + $bp_spby_belanja_pegawai->total_nominal + $bp_spby_kontraktual->total_nominal + $bp_spby_sk->total_nominal;
    $bp_outstanding_total = $bp_outstanding_perjadin + $bp_outstanding_paket_meeting->total_nominal + $bp_outstanding_narsum + $bp_outstanding_nonperjadin->total_nominal + $bp_outstanding_belanja_pegawai->total_nominal + $bp_outstanding_kontraktual->total_nominal + $bp_outstanding_sk->total_nominal;
    Template::set('bp_sp2d_total', $bp_sp2d_total);
    Template::set('bp_spby_total', $bp_spby_total);
    Template::set('bp_outstanding_total', $bp_outstanding_total);

		Template::set('tahun', $tahun);
		Template::set('bulan', $bulan);
		Template::set('kode_sts_history', $kode_sts_history);
    Template::set('tanggal_awal', $tanggal_awal);
    Template::set('tanggal_akhir', $tanggal_akhir);
    Template::render();
  }

  public function shortlink()
  {
    $this->auth->restrict('Espj.Espj.Index');
    Template::render();
  }

	public function rekap_tahunan()
	{
		$this->auth->restrict('Espj.Espj.Index');
    $tahun               = $this->input->post('tahun');
    $satker_id           = $this->input->post('satker_id');
    $realisasi_satker_id = $this->input->post('realisasi_satker_id');
    $jenis_biaya         = $this->input->post('jenis_biaya');

    for ($i=0; $i < 12; $i++)
    {
      $bulan          = $this->mapping_bulan($i)['id'];
      $nama_bulan     = $this->mapping_bulan($i)['name'];
      $tanggal_awal   = date($tahun.'-'.$bulan.'-01');
      $tanggal_akhir  = date("Y-m-t", strtotime($tanggal_awal));

      if ($jenis_biaya == 1)
      {
        // barang
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
      }
      else if ($jenis_biaya == 2)
      {
        // modal
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
      }
      else if ($jenis_biaya == 3)
      {
        // pegawai
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
      }
      else
      {
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 'ALL');
      }

      $total_biaya    = $result_kontraktual->total_biaya + $result_pegawai->total_biaya + $result_perjadin->total_biaya + $result_narsum->total_biaya + $result_paketmeeting->total_biaya + $result_nonperjadin->total_biaya + $result_sk->total_biaya;

      $content[] = array(
        'tahun'        => $tahun,
        'nama_bulan'   => $nama_bulan,
        'index'        => $i,
        'total_biaya'  => $total_biaya * 1,
      );
    }

    Template::set('content', $content);
    Template::set('tahun', $tahun);
    Template::set('satker_id', $satker_id);
    Template::set('realisasi_satker_id', $realisasi_satker_id);
    Template::set('jenis_biaya', $jenis_biaya);
    Template::render();
  }

  public function rekap_jumlah()
  {
    $this->auth->restrict('Espj.Espj.Index');
    $tahun = $this->input->post('tahun');

    $users               = $this->spj_model->get_data_users();
    $status_spj_ttd      = $this->dashboard_model->get_pengajuan_status('PENDING', 'TTD', $users->id, $tahun);
		$status_belum_terbit = $this->dashboard_model->get_pengajuan_status('PENDING', '0', $users->id, $tahun);
		$status_terbit       = $this->dashboard_model->get_pengajuan_status('PENDING', '1', $users->id, $tahun);
		$status_spj_0        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '0', $users->id, $tahun);
		$status_spj_1        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '1', $users->id, $tahun);
		$status_spj_2        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '2', $users->id, $tahun);
		$status_spj_3        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '3', $users->id, $tahun);
		$status_spj_4        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '4', $users->id, $tahun);
		$status_spj_5        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '5', $users->id, $tahun);
		$status_spj_6        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '6', $users->id, $tahun);
		$status_spj_7        = $this->dashboard_model->get_pengajuan_status('PUBLISH', '7', $users->id, $tahun);
		Template::set('status_spj_ttd', $status_spj_ttd);
		Template::set('status_belum_terbit', $status_belum_terbit);
		Template::set('status_terbit', $status_terbit);
		Template::set('status_spj_0', $status_spj_0);
		Template::set('status_spj_1', $status_spj_1);
		Template::set('status_spj_2', $status_spj_2);
		Template::set('status_spj_3', $status_spj_3);
		Template::set('status_spj_4', $status_spj_4);
		Template::set('status_spj_5', $status_spj_5);
		Template::set('status_spj_6', $status_spj_6);
		Template::set('status_spj_7', $status_spj_7);

    $status_spj_all = COUNT($status_belum_terbit) + COUNT($status_terbit) + COUNT($status_spj_0) + COUNT($status_spj_1) + COUNT($status_spj_2) + COUNT($status_spj_3) + COUNT($status_spj_4) + COUNT($status_spj_5) + COUNT($status_spj_6) + COUNT($status_spj_7);
		Template::set('status_spj_all', $status_spj_all);

    Template::set('tahun', $tahun);
    Template::render();
  }

  public function rekap_persentase()
  {
    $this->auth->restrict('Espj.Espj.Index');
    $tahun               = $this->input->post('tahun');
    $satker_id           = $this->input->post('satker_id');
    $realisasi_satker_id = $this->input->post('realisasi_satker_id');
    $jenis_biaya         = $this->input->post('jenis_biaya');

    $result              = $this->spj_model->get_data_master_satker();
    Template::set('result', $result);

    $tanggal_awal        = date($tahun.'-01-01');
    $tanggal_akhir       = date($tahun.'-12-31');
   
    $all_biaya = 0;
    foreach ($result as $row)
    {
      if ($jenis_biaya == 1)
      {
        // barang
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 1);
      }
      else if ($jenis_biaya == 2)
      {
        // modal
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 2);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 2);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 2);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 2);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 2);
      }
      else if ($jenis_biaya == 3)
      {
        // pegawai
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 3);
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 3);
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 3);
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 3);
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 3);
      }
      else
      {
        $result_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
        $result_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $row->id, $realisasi_satker_id, 'ALL');
      }

      $total_biaya  = $result_kontraktual->total_biaya + $result_pegawai->total_biaya + $result_perjadin->total_biaya + $result_narsum->total_biaya + $result_paketmeeting->total_biaya + $result_nonperjadin->total_biaya + $result_sk->total_biaya;
      $all_biaya   += $total_biaya;

      $content[] = array(
        'nama'        => $row->nama,
        'total_biaya' => $total_biaya
      );
    }

    $content[0]['all_biaya'] = $all_biaya * 1;

    // Jenis Belanja
    // Belanja Pegawai
    $bp_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);

    // Belanja Barang
    $bb_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);

    // Belanja Modal
    $bm_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);

    $jumlah_belanja_pegawai = ($bp_kontraktual->total_biaya * 1) + ($bp_pegawai->total_biaya * 1) + ($bp_paketmeeting->total_biaya * 1) + ($bp_nonperjadin->total_biaya * 1) + ($bp_sk->total_biaya * 1);
    $jumlah_belanja_barang  = ($bb_kontraktual->total_biaya * 1) + ($bb_pegawai->total_biaya * 1) + ($bb_perjadin->total_biaya * 1) + ($bb_narsum->total_biaya * 1) + ($bb_paketmeeting->total_biaya * 1) + ($bb_nonperjadin->total_biaya * 1) + ($bb_sk->total_biaya * 1);
    $jumlah_belanja_modal   = ($bm_kontraktual->total_biaya * 1) + ($bm_pegawai->total_biaya * 1) + ($bm_paketmeeting->total_biaya * 1) + ($bm_nonperjadin->total_biaya * 1) + ($bm_sk->total_biaya * 1);
    $total_belanja          = $jumlah_belanja_pegawai * 1 + $jumlah_belanja_barang * 1 + $jumlah_belanja_modal * 1;

    $persen_belanja_pegawai = ($jumlah_belanja_pegawai / $total_belanja) * 100;
    $persen_belanja_barang  = ($jumlah_belanja_barang / $total_belanja) * 100;
    $persen_belanja_modal   = ($jumlah_belanja_modal / $total_belanja) * 100;

    $content2 = array(
      'jumlah_belanja_pegawai' => $jumlah_belanja_pegawai,
      'jumlah_belanja_barang'  => $jumlah_belanja_barang,
      'jumlah_belanja_modal'   => $jumlah_belanja_modal,
      'total_belanja'          => $total_belanja,
      'persen_belanja_pegawai' => $persen_belanja_pegawai,
      'persen_belanja_barang'  => $persen_belanja_barang,
      'persen_belanja_modal'   => $persen_belanja_modal
    );

    Template::set('content', $content);
    Template::set('content2', $content2);
    Template::set('tahun', $tahun);
    Template::set('satker_id', $satker_id);
    Template::set('realisasi_satker_id', $realisasi_satker_id);
    Template::set('jenis_biaya', $jenis_biaya);
    Template::render();
  }

  public function rekap_belanja()
  {
    $this->auth->restrict('Espj.Espj.Index');
    $tahun               = $this->input->post('tahun');
    $satker_id           = $this->input->post('satker_id');
    $realisasi_satker_id = $this->input->post('realisasi_satker_id');

    $tanggal_awal        = date($tahun.'-01-01');
    $tanggal_akhir       = date($tahun.'-12-31');

    // Belanja Pegawai
    $bp_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);
    $bp_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 3);

    // Belanja Barang
    $bb_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_perjadin     = $this->dashboard_model->get_nilai_perjadin_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_narsum       = $this->dashboard_model->get_nilai_honorarium_narsum($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);
    $bb_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 1);

    // Belanja Modal
    $bm_kontraktual  = $this->dashboard_model->get_summary_kontraktual($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_pegawai      = $this->dashboard_model->get_summary_belanja_pegawai($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_paketmeeting = $this->dashboard_model->get_nilai_paket_meeting($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_nonperjadin  = $this->dashboard_model->get_nilai_non_perjadin($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);
    $bm_sk           = $this->dashboard_model->get_nilai_surat_keputusan($tanggal_awal, $tanggal_akhir, $satker_id, $realisasi_satker_id, 2);

    $jumlah_belanja_pegawai = ($bp_kontraktual->total_biaya * 1) + ($bp_pegawai->total_biaya * 1) + ($bp_paketmeeting->total_biaya * 1) + ($bp_nonperjadin->total_biaya * 1) + ($bp_sk->total_biaya * 1);
    $jumlah_belanja_barang  = ($bb_kontraktual->total_biaya * 1) + ($bb_pegawai->total_biaya * 1) + ($bb_perjadin->total_biaya * 1) + ($bb_narsum->total_biaya * 1) + ($bb_paketmeeting->total_biaya * 1) + ($bb_nonperjadin->total_biaya * 1) + ($bb_sk->total_biaya * 1);
    $jumlah_belanja_modal   = ($bm_kontraktual->total_biaya * 1) + ($bm_pegawai->total_biaya * 1) + ($bm_paketmeeting->total_biaya * 1) + ($bm_nonperjadin->total_biaya * 1) + ($bm_sk->total_biaya * 1);

    $content = array(
      'jumlah_belanja_pegawai' => $jumlah_belanja_pegawai,
      'jumlah_belanja_barang'  => $jumlah_belanja_barang,
      'jumlah_belanja_modal'   => $jumlah_belanja_modal,
    );

    Template::set('content', $content);
    Template::set('tahun', $tahun);
    Template::set('satker_id', $satker_id);
    Template::set('realisasi_satker_id', $realisasi_satker_id);
    Template::render();
  }

  public function mapping_bulan($angka)
  {
    if ($angka == 0)
    {
      $data['id']   = '01';
      $data['name'] = 'Januari';
    }
    else if ($angka == 1)
    {
      $data['id']   = '02';
      $data['name'] = 'Februari';
    }
    else if ($angka == 2)
    {
      $data['id']   = '03';
      $data['name'] = 'Maret';
    }
    else if ($angka == 3)
    {
      $data['id']   = '04';
      $data['name'] = 'April';
    }
    else if ($angka == 4)
    {
      $data['id']   = '05';
      $data['name'] = 'Mei';
    }
    else if ($angka == 5)
    {
      $data['id']   = '06';
      $data['name'] = 'Juni';
    }
    else if ($angka == 6)
    {
      $data['id']   = '07';
      $data['name'] = 'Juli';
    }
    else if ($angka == 7)
    {
      $data['id']   = '08';
      $data['name'] = 'Agustus';
    }
    else if ($angka == 8)
    {
      $data['id']   = '09';
      $data['name'] = 'September';
    }
    else if ($angka == 9)
    {
      $data['id']   = '10';
      $data['name'] = 'Oktober';
    }
    else if ($angka == 10)
    {
      $data['id']   = '11';
      $data['name'] = 'November';
    }
    else
    {
      $data['id']   = '12';
      $data['name'] = 'Desember';
    }

    return $data;
  }

  public function get_anggaran_status()
	{
    $this->auth->restrict('Espj.Dashboard.Rpd');
		$tahun = $this->input->post('tahun');
    $data = $this->db->query("SELECT * FROM z_anggaran_status WHERE tahun = '$tahun' ORDER BY created_at DESC")->result();
		die(json_encode($data));
	}
}
