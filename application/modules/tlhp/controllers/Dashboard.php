<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends Cms_Controller
{

	var $module_path = '/tlhp';
	var $controller_path = '/dashboard';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_tlhp_model', null, true);
		$this->load->model('audit_eksternal_model', null, true);
		$this->load->model('audit_rekam_jejak_model', null, true);
		$this->load->model('rekam_jejak_master_model', null, true);
		$this->load->model('rekam_jejak_pegawai_model', null, true);
		$this->load->model('rekam_jejak_pegawai_catatan_model', null, true);
		$this->load->model('rekam_jejak_pegawai_lampiran_model', null, true);
		$this->load->model('rekam_jejak_sk_model', null, true);
	}

	public function index()
	{
		if ($this->auth->role_id() == 11) {
			$this->eselon1();
		} else if ($this->auth->role_id() == 12) {
			$this->obrik();
		} else if ($this->auth->role_id() == 4 || $this->auth->role_id() == 6 || $this->auth->role_id() == 8) {
			$this->inspektorat();
		} else if ($this->auth->role_id() == 31) {
			$this->bpk();
		} else {
			$this->sekretariat();
		}
	}

	public function bpk()
	{
		$this->auth->restrict('Tlhp.Dashboard.Bpk');

		if ($this->input->post('cari')) {
			$tahun_awal = $this->input->post('tahun_awal');
			$tahun_akhir = $this->input->post('tahun_akhir');
		} else {
			$tahun_awal = '2005';
			$tahun_akhir = date('Y');
		}

		$eselon_id   = 'ALL';
		$satker_id   = 'ALL';

		$period = new DatePeriod(
			new DateTime($tahun_awal . '-01-01'),
			new DateInterval('P1Y'),
			new DateTime($tahun_akhir . '-12-31')
		);

		foreach ($period as $key => $value) {
			$result_years[] = $value->format('Y');
		}

		// Dashboard Eksternal
		$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		Template::set('status_tl_group', $status_tl_group);

		$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', 'ALL');
		Template::set('status_tl_0', $status_tl_0);
		Template::set('status_tl_1', $status_tl_1);
		Template::set('status_tl_2', $status_tl_2);
		Template::set('status_tl_3', $status_tl_3);
		Template::set('status_tl_4', $status_tl_4);
		Template::set('status_tl_5', $status_tl_5);
		Template::set('status_tl_6', $status_tl_6);
		Template::set('status_tl_7', $status_tl_7);
		Template::set('status_tl_8', $status_tl_8);
		Template::set('status_tl_9', $status_tl_9);
		Template::set('status_tl_10', $status_tl_10);
		Template::set('status_tl_11', $status_tl_11);
		Template::set('status_tl_12', $status_tl_12);

		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', $eselon_id, $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, 'ALL', $eselon_id, $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, 'ALL', $eselon_id, $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, 'ALL', $eselon_id, $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, 'ALL', $eselon_id, $satker_id);

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', $eselon_id, $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, 'ALL', $eselon_id, $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, 'ALL', $eselon_id, $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, 'ALL', $eselon_id, $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, 'ALL', $eselon_id, $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		Template::set('jumlah_eksternal_all', $jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1', $jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2', $jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3', $jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4', $jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1', $persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2', $persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3', $persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4', $persentase_jumlah_eksternal_status4);

		$status_tl_all = COUNT($status_tl_0) + COUNT($status_tl_1) + COUNT($status_tl_2) + COUNT($status_tl_3) + COUNT($status_tl_4) + COUNT($status_tl_5) + COUNT($status_tl_6) + COUNT($status_tl_7) + COUNT($status_tl_8) + COUNT($status_tl_9) + COUNT($status_tl_10) + COUNT($status_tl_12);
		Template::set('status_tl_all', $status_tl_all);

		Template::set('result_years', $result_years);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Dashboard TLHP');
		Template::render();
	}

	public function sekretariat()
	{
		$this->auth->restrict('Tlhp.Dashboard.Sekretariat');

		if ($this->input->post('cari')) {
			$tahun_awal  = $this->input->post('tahun_awal');
			$tahun_akhir = $this->input->post('tahun_akhir');
			$eselon_id   = $this->input->post('eselon_id');
			$satker_id   = $this->input->post('satker_id');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun_awal  = '2005';
			$tahun_akhir = date('Y');
			$eselon_id   = 'ALL';
			$satker_id   = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$inspektorat_id = 'ALL';

		$period = new DatePeriod(
			new DateTime($tahun_awal . '-01-01'),
			new DateInterval('P1Y'),
			new DateTime($tahun_akhir . '-12-31')
		);

		foreach ($period as $key => $value) {
			$result_years[] = $value->format('Y');
		}

		//Dashboard Internal
		$status_tl_internal_0 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_1 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_2 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_3 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_4 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_none  = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-NONE', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_draft = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-DRAFT', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_final = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-FINAL', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('status_tl_internal_0', $status_tl_internal_0);
		Template::set('status_tl_internal_1', $status_tl_internal_1);
		Template::set('status_tl_internal_2', $status_tl_internal_2);
		Template::set('status_tl_internal_3', $status_tl_internal_3);
		Template::set('status_tl_internal_4', $status_tl_internal_4);
		Template::set('status_tl_internal_ba_none', $status_tl_internal_ba_none);
		Template::set('status_tl_internal_ba_draft', $status_tl_internal_ba_draft);
		Template::set('status_tl_internal_ba_final', $status_tl_internal_ba_final);

		$status_tl_internal_all = COUNT($status_tl_internal_0) + COUNT($status_tl_internal_1) + COUNT($status_tl_internal_2) + COUNT($status_tl_internal_3) + COUNT($status_tl_internal_4);
		Template::set('status_tl_internal_all', $status_tl_internal_all);

		$jumlah_internal_all 		 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('jumlah_internal_all', $jumlah_internal_all);
		Template::set('jumlah_internal_status1', $jumlah_internal_status1);
		Template::set('jumlah_internal_status2', $jumlah_internal_status2);
		Template::set('jumlah_internal_status3', $jumlah_internal_status3);
		Template::set('jumlah_internal_status4', $jumlah_internal_status4);

		$nilai_internal_all 		= $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status1 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status2 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status3 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status4 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('nilai_internal_all', $nilai_internal_all);
		Template::set('nilai_internal_status1', $nilai_internal_status1);
		Template::set('nilai_internal_status2', $nilai_internal_status2);
		Template::set('nilai_internal_status3', $nilai_internal_status3);
		Template::set('nilai_internal_status4', $nilai_internal_status4);

		// Dashboard Eksternal
		$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		Template::set('status_tl_group', $status_tl_group);

		$tindaklanjut_eksternal_approval = $this->audit_eksternal_model->get_tindaklanjut(4, 'ALL', '');
		Template::set('tindaklanjut_eksternal_approval', $tindaklanjut_eksternal_approval);

		$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ALL');
		Template::set('status_tl_0', $status_tl_0);
		Template::set('status_tl_1', $status_tl_1);
		Template::set('status_tl_2', $status_tl_2);
		Template::set('status_tl_3', $status_tl_3);
		Template::set('status_tl_4', $status_tl_4);
		Template::set('status_tl_5', $status_tl_5);
		Template::set('status_tl_6', $status_tl_6);
		Template::set('status_tl_7', $status_tl_7);
		Template::set('status_tl_8', $status_tl_8);
		Template::set('status_tl_9', $status_tl_9);
		Template::set('status_tl_10', $status_tl_10);
		Template::set('status_tl_11', $status_tl_11);
		Template::set('status_tl_12', $status_tl_12);

		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ALL', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		Template::set('jumlah_eksternal_all', $jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1', $jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2', $jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3', $jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4', $jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1', $persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2', $persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3', $persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4', $persentase_jumlah_eksternal_status4);

		$status_tl_all = COUNT($status_tl_0) + COUNT($status_tl_1) + COUNT($status_tl_2) + COUNT($status_tl_3) + COUNT($status_tl_4) + COUNT($status_tl_5) + COUNT($status_tl_6) + COUNT($status_tl_7) + COUNT($status_tl_8) + COUNT($status_tl_9) + COUNT($status_tl_10) + COUNT($status_tl_12);
		Template::set('status_tl_all', $status_tl_all);

		$list_eselon['ALL'] = 'Pilih Semua';
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		Template::set('result_years', $result_years);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title', 'Dashboard TLHP');
		Template::render();
	}

	// public function sekretariat2()
	// {
	// 	$this->auth->restrict('Tlhp.Dashboard.Sekretariat');

	// 	if ($this->input->post('cari')) {
	// 		$tahun_awal = $this->input->post('tahun_awal');
	// 		$tahun_akhir = $this->input->post('tahun_akhir');
	// 	} else {
	// 		$tahun_awal = '2005';
	// 		$tahun_akhir = date('Y');
	// 	}

	// 	$period = new DatePeriod(
	// 		new DateTime($tahun_awal . '-01-01'),
	// 		new DateInterval('P1Y'),
	// 		new DateTime($tahun_akhir . '-12-31')
	// 	);

	// 	foreach ($period as $key => $value) {
	// 		$result_years[] = $value->format('Y');
	// 	}

	// 	// Dashboard Internal
	// 	$tindaklanjut_approval = $this->audit_internal_tlhp_model->get_tindaklanjut(1, 'ALL', '');
	// 	Template::set('tindaklanjut_approval', $tindaklanjut_approval);

	// 	// Dashboard Eksternal
	// 	$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group('', '', 'ALL', 'ALL');
	// 	Template::set('status_tl_group', $status_tl_group);

	// 	$tindaklanjut_eksternal_approval = $this->audit_eksternal_model->get_tindaklanjut(4, 'ALL', '');
	// 	Template::set('tindaklanjut_eksternal_approval', $tindaklanjut_eksternal_approval);

	// 	$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', '', '', 'ALL', 'ALL');
	// 	$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', '', '', 'ALL', 'ALL');
	// 	$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', '', '', 'ALL', 'ALL');
	// 	$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', '', '', 'ALL', 'ALL');
	// 	$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', '', '', 'ALL', 'ALL');
	// 	$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', '', '', 'ALL', 'ALL');
	// 	$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', '', '', 'ALL', 'ALL');
	// 	$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', '', '', 'ALL', 'ALL');
	// 	$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', '', '', 'ALL', 'ALL');
	// 	$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', '', '', 'ALL', 'ALL');
	// 	$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', '', '', 'ALL', 'ALL');
	// 	$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', '', '', 'ALL', 'ALL');
	// 	$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', '', '', 'ALL', 'ALL');
	// 	Template::set('status_tl_0', $status_tl_0);
	// 	Template::set('status_tl_1', $status_tl_1);
	// 	Template::set('status_tl_2', $status_tl_2);
	// 	Template::set('status_tl_3', $status_tl_3);
	// 	Template::set('status_tl_4', $status_tl_4);
	// 	Template::set('status_tl_5', $status_tl_5);
	// 	Template::set('status_tl_6', $status_tl_6);
	// 	Template::set('status_tl_7', $status_tl_7);
	// 	Template::set('status_tl_8', $status_tl_8);
	// 	Template::set('status_tl_9', $status_tl_9);
	// 	Template::set('status_tl_10', $status_tl_10);
	// 	Template::set('status_tl_11', $status_tl_11);
	// 	Template::set('status_tl_12', $status_tl_12);

	// 	Template::set('result_years', $result_years);
	// 	Template::set('tahun_awal', $tahun_awal);
	// 	Template::set('tahun_akhir', $tahun_akhir);
	// 	Template::set('toolbar_title', 'Dashboard TLHP');
	// 	Template::render();
	// }

	public function sekretariat_cetak()
	{
		$this->auth->restrict('Tlhp.Dashboard.Sekretariat');

		Template::set_view('dashboard/print/sekretariat');
		Template::set('toolbar_title','Dashboard Sekretariat');
		Template::render('print_layout');
	}

	public function eselon1()
	{
		$this->auth->restrict('Tlhp.Dashboard.Eselon1');
		if ($this->input->post('cari')) {
			$eselon_id = $this->input->post('eselon_id');
		} else {
			if ($this->auth->role_id() == 1) {
				$eselon_id = 'ALL';
			} else {
				$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, b.inspektorat_id", false);
				$this->db->from("z_manajemen_auditor a");
				$this->db->join("z_manajemen_auditee b", "a.auditee_id = b.id", "LEFT");
				$this->db->where("a.users_id", $this->auth->user_id());
				$users = $this->db->get()->row();
				Template::set('users', $users);

				$eselon_id = $users->eselon_id;
			}
		}

		$inspektorat_id = 'ALL';
		$satker_id = 'ALL';

		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);

		$tahun_awal = '2005';
		$tahun_akhir = date('Y');

		$period = new DatePeriod(
			new DateTime($tahun_awal . '-01-01'),
			new DateInterval('P1Y'),
			new DateTime($tahun_akhir . '-12-31')
		);

		foreach ($period as $key => $value) {
			$result_years[] = $value->format('Y');
		}

		Template::set('result_years', $result_years);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);

		//Dashboard Internal
		$status_tl_internal_0 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_1 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_2 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_3 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_4 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_none  = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-NONE', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_draft = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-DRAFT', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_final = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-FINAL', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('status_tl_internal_0', $status_tl_internal_0);
		Template::set('status_tl_internal_1', $status_tl_internal_1);
		Template::set('status_tl_internal_2', $status_tl_internal_2);
		Template::set('status_tl_internal_3', $status_tl_internal_3);
		Template::set('status_tl_internal_4', $status_tl_internal_4);
		Template::set('status_tl_internal_ba_none', $status_tl_internal_ba_none);
		Template::set('status_tl_internal_ba_draft', $status_tl_internal_ba_draft);
		Template::set('status_tl_internal_ba_final', $status_tl_internal_ba_final);

		$status_tl_internal_all = COUNT($status_tl_internal_0) + COUNT($status_tl_internal_1) + COUNT($status_tl_internal_2) + COUNT($status_tl_internal_3) + COUNT($status_tl_internal_4);
		Template::set('status_tl_internal_all', $status_tl_internal_all);

		$jumlah_internal_all 		 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('jumlah_internal_all', $jumlah_internal_all);
		Template::set('jumlah_internal_status1', $jumlah_internal_status1);
		Template::set('jumlah_internal_status2', $jumlah_internal_status2);
		Template::set('jumlah_internal_status3', $jumlah_internal_status3);
		Template::set('jumlah_internal_status4', $jumlah_internal_status4);

		$nilai_internal_all 		= $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status1 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status2 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status3 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status4 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('nilai_internal_all', $nilai_internal_all);
		Template::set('nilai_internal_status1', $nilai_internal_status1);
		Template::set('nilai_internal_status2', $nilai_internal_status2);
		Template::set('nilai_internal_status3', $nilai_internal_status3);
		Template::set('nilai_internal_status4', $nilai_internal_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		Template::set('status_tl_group', $status_tl_group);

		$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'ESELON1');
		Template::set('status_tl_0', $status_tl_0);
		Template::set('status_tl_1', $status_tl_1);
		Template::set('status_tl_2', $status_tl_2);
		Template::set('status_tl_3', $status_tl_3);
		Template::set('status_tl_4', $status_tl_4);
		Template::set('status_tl_5', $status_tl_5);
		Template::set('status_tl_6', $status_tl_6);
		Template::set('status_tl_7', $status_tl_7);
		Template::set('status_tl_8', $status_tl_8);
		Template::set('status_tl_9', $status_tl_9);
		Template::set('status_tl_10', $status_tl_10);
		Template::set('status_tl_11', $status_tl_11);
		Template::set('status_tl_12', $status_tl_12);

		Template::set('jumlah_eksternal_all', $jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1', $jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2', $jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3', $jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4', $jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1', $persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2', $persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3', $persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4', $persentase_jumlah_eksternal_status4);

		$status_tl_all = COUNT($status_tl_0) + COUNT($status_tl_1) + COUNT($status_tl_2) + COUNT($status_tl_3) + COUNT($status_tl_4) + COUNT($status_tl_5) + COUNT($status_tl_6) + COUNT($status_tl_7) + COUNT($status_tl_8) + COUNT($status_tl_9) + COUNT($status_tl_10) + COUNT($status_tl_12);
		Template::set('status_tl_all', $status_tl_all);

		$report_lhp_eksternal = $this->audit_eksternal_model->get_lhp_rekomendasi('ESELON1', $eselon_id);
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		$tindaklanjut_eksternal_approval = $this->audit_eksternal_model->get_tindaklanjut(1, $eselon_id, 'ESELON1');
		Template::set('tindaklanjut_eksternal_approval', $tindaklanjut_eksternal_approval);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->nama;
		}
		Template::set('list_satker', $list_satker);

		Template::set('toolbar_title', 'Dashboard Unit Eselon I');
		Template::render();
	}

	public function obrik()
	{
		$this->auth->restrict('Tlhp.Dashboard.Obrik');
		if ($this->input->post('cari')) {
			$tahun_awal     = '2005';
			$tahun_akhir    = date('Y');
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = $this->input->post('satker_id');
		} else {
			if ($this->auth->role_id() == 1) {
				$tahun_awal     = '2005';
				$tahun_akhir    = date('Y');
				$inspektorat_id = 'ALL';
				$eselon_id      = 'ALL';
				$satker_id      = 'ALL';
			} else {
				$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, a.inspektorat_id", false);
				$this->db->from("z_manajemen_auditor a");
				$this->db->join("z_manajemen_auditee b", "a.auditee_id = b.id", "LEFT");
				$this->db->where("a.users_id", $this->auth->user_id());
				$users = $this->db->get()->row();
				Template::set('users', $users);

				$tahun_awal     = '2005';
				$tahun_akhir    = date('Y');
				$inspektorat_id = 'ALL';
				$eselon_id      = 'ALL';
				$satker_id      = $users->satker_id;
			}
		}
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);

		$period = new DatePeriod(
			new DateTime($tahun_awal . '-01-01'),
			new DateInterval('P1Y'),
			new DateTime($tahun_akhir . '-12-31')
		);

		foreach ($period as $key => $value) {
			$result_years[] = $value->format('Y');
		}
		Template::set('result_years', $result_years);

		//Dashboard Internal
		$status_tl_internal_0 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_1 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_2 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_3 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_4 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_none  = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-NONE', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_draft = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-DRAFT', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_final = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-FINAL', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('status_tl_internal_0', $status_tl_internal_0);
		Template::set('status_tl_internal_1', $status_tl_internal_1);
		Template::set('status_tl_internal_2', $status_tl_internal_2);
		Template::set('status_tl_internal_3', $status_tl_internal_3);
		Template::set('status_tl_internal_4', $status_tl_internal_4);
		Template::set('status_tl_internal_ba_none', $status_tl_internal_ba_none);
		Template::set('status_tl_internal_ba_draft', $status_tl_internal_ba_draft);
		Template::set('status_tl_internal_ba_final', $status_tl_internal_ba_final);

		$status_tl_internal_all = COUNT($status_tl_internal_0) + COUNT($status_tl_internal_1) + COUNT($status_tl_internal_2) + COUNT($status_tl_internal_3) + COUNT($status_tl_internal_4);
		Template::set('status_tl_internal_all', $status_tl_internal_all);

		$jumlah_internal_all 		 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('jumlah_internal_all', $jumlah_internal_all);
		Template::set('jumlah_internal_status1', $jumlah_internal_status1);
		Template::set('jumlah_internal_status2', $jumlah_internal_status2);
		Template::set('jumlah_internal_status3', $jumlah_internal_status3);
		Template::set('jumlah_internal_status4', $jumlah_internal_status4);

		$nilai_internal_all 		= $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status1 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status2 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status3 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status4 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('nilai_internal_all', $nilai_internal_all);
		Template::set('nilai_internal_status1', $nilai_internal_status1);
		Template::set('nilai_internal_status2', $nilai_internal_status2);
		Template::set('nilai_internal_status3', $nilai_internal_status3);
		Template::set('nilai_internal_status4', $nilai_internal_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		Template::set('status_tl_group', $status_tl_group);

		$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		Template::set('status_tl_0', $status_tl_0);
		Template::set('status_tl_1', $status_tl_1);
		Template::set('status_tl_2', $status_tl_2);
		Template::set('status_tl_3', $status_tl_3);
		Template::set('status_tl_4', $status_tl_4);
		Template::set('status_tl_5', $status_tl_5);
		Template::set('status_tl_6', $status_tl_6);
		Template::set('status_tl_7', $status_tl_7);
		Template::set('status_tl_8', $status_tl_8);
		Template::set('status_tl_9', $status_tl_9);
		Template::set('status_tl_10', $status_tl_10);
		Template::set('status_tl_11', $status_tl_11);
		Template::set('status_tl_12', $status_tl_12);

		Template::set('jumlah_eksternal_all', $jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1', $jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2', $jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3', $jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4', $jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1', $persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2', $persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3', $persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4', $persentase_jumlah_eksternal_status4);

		$status_tl_all = COUNT($status_tl_0) + COUNT($status_tl_1) + COUNT($status_tl_2) + COUNT($status_tl_3) + COUNT($status_tl_4) + COUNT($status_tl_5) + COUNT($status_tl_6) + COUNT($status_tl_7) + COUNT($status_tl_8) + COUNT($status_tl_9) + COUNT($status_tl_10) + COUNT($status_tl_12);
		Template::set('status_tl_all', $status_tl_all);

		$tindaklanjut_pending_eksternal = $this->audit_eksternal_model->get_tindaklanjut(1, $satker_id, 'OBRIK');
		Template::set('tindaklanjut_pending_eksternal', $tindaklanjut_pending_eksternal);

		$tindaklanjut_draft_eksternal = $this->audit_eksternal_model->get_tindaklanjut(0, $satker_id, 'OBRIK');
		Template::set('tindaklanjut_draft_eksternal', $tindaklanjut_draft_eksternal);

		$tindaklanjut_cancel_eksternal = $this->audit_eksternal_model->get_tindaklanjut(5, $satker_id, 'OBRIK');
		Template::set('tindaklanjut_cancel_eksternal', $tindaklanjut_cancel_eksternal);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon != 'Eselon 1' ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_satker[$row->id] = $row->nama;
		}
		Template::set('list_satker', $list_satker);

		Template::set('toolbar_title', 'Dashboard Unit Obrik');
		Template::render();
	}

	public function inspektorat()
	{
		$this->auth->restrict('Tlhp.Dashboard.Inspektorat');

		$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, a.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b", "a.auditee_id = b.id", "LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users', $users);

		if ($this->input->post('cari')) {
			$tahun_awal     = $this->input->post('tahun_awal');
			$tahun_akhir    = $this->input->post('tahun_akhir');
			$inspektorat_id = $this->input->post('inspektorat_id');
			$eselon_id      = $this->input->post('eselon_id');
			$satker_id      = $this->input->post('satker_id');

			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
				foreach ($query_satker as $row) {
					$list_satker[$row->id] = $row->nama;
				}
				Template::set('list_satker', $list_satker);
			}
		} else {
			if ($this->auth->role_id() == 1) {
				$tahun_awal     = '2005';
				$tahun_akhir    = date('Y');
				$inspektorat_id = 'ALL';
				$eselon_id      = 'ALL';
				$satker_id      = 'ALL';
			} else {
				$tahun_awal     = '2005';
				$tahun_akhir    = date('Y');
				$inspektorat_id = $users->inspektorat_id;
				$eselon_id      = 'ALL';
				$satker_id      = 'ALL';
			}

			if ($this->session->userdata('role_id') != 12) {
				$list_satker['ALL'] = 'Pilih Semua';
				Template::set('list_satker', $list_satker);
			}
		}

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31) {
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$satker_id   = $this->audit_eksternal_model->cek_obrik($this->auth->user_id());
				$eselon_id = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$eselon_id' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				if ($this->session->userdata('role_id') == 11) {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				} else {
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND id = '$satker_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$inspektorat_id = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$inspektorat_id' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				foreach ($query_eselon as $row_eselon) {
					$data['union'][] = $row_eselon->id;
				}
				$impeselon = "'" . implode("', '", $data['union']) . "'";
			}
		}

		$period = new DatePeriod(
			new DateTime($tahun_awal . '-01-01'),
			new DateInterval('P1Y'),
			new DateTime($tahun_akhir . '-12-31')
		);

		foreach ($period as $key => $value) {
			$result_years[] = $value->format('Y');
		}

		//Dashboard Internal
		$status_tl_internal_0 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_1 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_2 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_3 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_4 = $this->audit_internal_tlhp_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_none  = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-NONE', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_draft = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-DRAFT', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		$status_tl_internal_ba_final = $this->audit_internal_tlhp_model->get_tindaklanjut_status('BA-FINAL', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('status_tl_internal_0', $status_tl_internal_0);
		Template::set('status_tl_internal_1', $status_tl_internal_1);
		Template::set('status_tl_internal_2', $status_tl_internal_2);
		Template::set('status_tl_internal_3', $status_tl_internal_3);
		Template::set('status_tl_internal_4', $status_tl_internal_4);
		Template::set('status_tl_internal_ba_none', $status_tl_internal_ba_none);
		Template::set('status_tl_internal_ba_draft', $status_tl_internal_ba_draft);
		Template::set('status_tl_internal_ba_final', $status_tl_internal_ba_final);

		$status_tl_internal_all = COUNT($status_tl_internal_0) + COUNT($status_tl_internal_1) + COUNT($status_tl_internal_2) + COUNT($status_tl_internal_3) + COUNT($status_tl_internal_4);
		Template::set('status_tl_internal_all', $status_tl_internal_all);

		$jumlah_internal_all 		 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_internal_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('jumlah_internal_all', $jumlah_internal_all);
		Template::set('jumlah_internal_status1', $jumlah_internal_status1);
		Template::set('jumlah_internal_status2', $jumlah_internal_status2);
		Template::set('jumlah_internal_status3', $jumlah_internal_status3);
		Template::set('jumlah_internal_status4', $jumlah_internal_status4);

		$nilai_internal_all 		= $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status1 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status2 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status3 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_internal_status4 = $this->audit_internal_tlhp_model->get_nilai_rekomendasi($tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('nilai_internal_all', $nilai_internal_all);
		Template::set('nilai_internal_status1', $nilai_internal_status1);
		Template::set('nilai_internal_status2', $nilai_internal_status2);
		Template::set('nilai_internal_status3', $nilai_internal_status3);
		Template::set('nilai_internal_status4', $nilai_internal_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, $eselon_id, $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, $eselon_id, $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		$status_tl_group = $this->audit_eksternal_model->get_tindaklanjut_status_group($tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		Template::set('status_tl_group', $status_tl_group);

		$status_tl_0 = $this->audit_eksternal_model->get_tindaklanjut_status('0', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_1 = $this->audit_eksternal_model->get_tindaklanjut_status('1', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_2 = $this->audit_eksternal_model->get_tindaklanjut_status('2', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_3 = $this->audit_eksternal_model->get_tindaklanjut_status('3', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_4 = $this->audit_eksternal_model->get_tindaklanjut_status('4', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_5 = $this->audit_eksternal_model->get_tindaklanjut_status('5', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_6 = $this->audit_eksternal_model->get_tindaklanjut_status('6', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_7 = $this->audit_eksternal_model->get_tindaklanjut_status('7', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_8 = $this->audit_eksternal_model->get_tindaklanjut_status('8', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_9 = $this->audit_eksternal_model->get_tindaklanjut_status('9', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_10 = $this->audit_eksternal_model->get_tindaklanjut_status('10', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_11 = $this->audit_eksternal_model->get_tindaklanjut_status('11', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		$status_tl_12 = $this->audit_eksternal_model->get_tindaklanjut_status('12', $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, 'IR');
		Template::set('status_tl_0', $status_tl_0);
		Template::set('status_tl_1', $status_tl_1);
		Template::set('status_tl_2', $status_tl_2);
		Template::set('status_tl_3', $status_tl_3);
		Template::set('status_tl_4', $status_tl_4);
		Template::set('status_tl_5', $status_tl_5);
		Template::set('status_tl_6', $status_tl_6);
		Template::set('status_tl_7', $status_tl_7);
		Template::set('status_tl_8', $status_tl_8);
		Template::set('status_tl_9', $status_tl_9);
		Template::set('status_tl_10', $status_tl_10);
		Template::set('status_tl_11', $status_tl_11);
		Template::set('status_tl_12', $status_tl_12);

		$status_tl_all = COUNT($status_tl_0) + COUNT($status_tl_1) + COUNT($status_tl_2) + COUNT($status_tl_3) + COUNT($status_tl_4) + COUNT($status_tl_5) + COUNT($status_tl_6) + COUNT($status_tl_7) + COUNT($status_tl_8) + COUNT($status_tl_9) + COUNT($status_tl_10) + COUNT($status_tl_12);
		Template::set('status_tl_all', $status_tl_all);

		Template::set('jumlah_eksternal_all', $jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1', $jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2', $jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3', $jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4', $jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1', $persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2', $persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3', $persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4', $persentase_jumlah_eksternal_status4);

		$report_lhp_eksternal = $this->audit_eksternal_model->get_lhp_rekomendasi('IR', $inspektorat_id);
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		$list_unit['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id IN('3','4','5','6') ORDER BY nama")->result();
		foreach ($query_satker as $row) {
			$list_unit[$row->id] = $row->nama;
		}
		Template::set('list_unit', $list_unit);

		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('impeselon', $impeselon);
		Template::set('result_years', $result_years);

		Template::set('toolbar_title', 'Dashboard Inspektorat');
		Template::render();
	}

	public function tindaklanjut_pemantauan_internal()
	{
		// $this->auth->restrict('Tlhp.Dashboard.Obrik');
		$unit 	   = base64_decode($this->uri->segment(4));
		$tipe 	   = base64_decode($this->uri->segment(5));
		$satker_id = base64_decode($this->uri->segment(6));
		$status    = base64_decode($this->uri->segment(7));
		if ($tipe == 'CLOSING') {
			$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_closing($satker_id, $unit);
			Template::set('tindaklanjut', $tindaklanjut);
		} else {
			$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut($status, $satker_id, $unit);
			Template::set('tindaklanjut', $tindaklanjut);
		}

		Template::set('toolbar_title', 'Detail Pemantauan Tindak Lanjut');
		Template::set('unit', $unit);
		Template::set('tipe', $tipe);
		Template::set('satker_id', $satker_id);
		Template::set('status', $status);
		Template::set_view('dashboard/detail/tindaklanjut_pemantauan_internal');
		Template::render();
	}

	public function rekomendasi_pemantauan_internal()
	{
		$tahun_awal     = base64_decode($this->uri->segment(4));
		$tahun_akhir    = base64_decode($this->uri->segment(5));
		$inspektorat_id = base64_decode($this->uri->segment(6));
		$eselon_id      = base64_decode($this->uri->segment(7));
		$satker_id      = base64_decode($this->uri->segment(8));
		$status         = base64_decode($this->uri->segment(9));

		$this->db->select("a.*, b.nomor as nomor_temuan, b.judul as judul_temuan, c.tahun_audit, c.nomor as nomor_lhp, c.judul as judul_lhp, e.nama as satker_nama, f.nama as eselon_nama", false);
		$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
		$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id AND b.deleted = 0");
		$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id AND c.deleted = 0");
		$this->db->join("z_audit_internal_tlhp_satker d","a.satker_id = d.satker_id AND c.id = d.internal_tlhp_id AND d.deleted = 0");
		$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
		$this->db->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT");
		$this->db->where("a.deleted", 0);
		if ($tahun_awal != 'ALL' AND $tahun_akhir != 'ALL')
		{
			$this->db->where("c.tahun_audit >= '$tahun_awal' AND c.tahun_audit <= '$tahun_akhir'");
		}
		if ($status != 'ALL')
		{
			$this->db->where("a.status", $status);
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("e.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("e.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		$this->db->order_by("c.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title', 'Detail Pemantauan Rekomendasi');
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status', $status);
		Template::set_view('dashboard/detail/rekomendasi_pemantauan_internal');
		Template::render();
	}

	public function tindaklanjut_pemantauan_eksternal()
	{
		// $this->auth->restrict('Tlhp.Dashboard.Obrik');
		$unit 	   = base64_decode($this->uri->segment(4));
		$tipe 	   = base64_decode($this->uri->segment(5));
		$satker_id = base64_decode($this->uri->segment(6));
		$status    = base64_decode($this->uri->segment(7));

		$tindaklanjut = $this->audit_eksternal_model->get_tindaklanjut($status, $satker_id, $unit);
		Template::set('tindaklanjut', $tindaklanjut);

		Template::set('toolbar_title', 'Detail Pemantauan Tindak Lanjut');
		Template::set('unit', $unit);
		Template::set('tipe', $tipe);
		Template::set('satker_id', $satker_id);
		Template::set('status', $status);
		Template::set_view('dashboard/detail/tindaklanjut_pemantauan_eksternal');
		Template::render();
	}

	public function tindaklanjut_pemantauan_internal_status()
	{
		$status         = base64_decode($this->uri->segment(4));
		$tahun_awal     = base64_decode($this->uri->segment(5));
		$tahun_akhir    = base64_decode($this->uri->segment(6));
		$inspektorat_id = base64_decode($this->uri->segment(7));
		$eselon_id      = base64_decode($this->uri->segment(8));
		$satker_id      = base64_decode($this->uri->segment(9));

		$tindaklanjut = $this->audit_internal_tlhp_model->get_tindaklanjut_status($status, $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id);
		Template::set('tindaklanjut', $tindaklanjut);

		Template::set('toolbar_title', 'Detail Pemantauan Tindak Lanjut');
		Template::set('status', $status);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set_view('dashboard/detail/tindaklanjut_pemantauan_internal_status');
		Template::render();
	}

	public function tindaklanjut_pemantauan_eksternal_status()
	{
		// $this->auth->restrict('Tlhp.Dashboard.Obrik');
		$status         = base64_decode($this->uri->segment(4));
		$tahun_awal     = base64_decode($this->uri->segment(5));
		$tahun_akhir    = base64_decode($this->uri->segment(6));
		$inspektorat_id = base64_decode($this->uri->segment(7));
		$eselon_id      = base64_decode($this->uri->segment(8));
		$satker_id      = base64_decode($this->uri->segment(9));
		$unit           = base64_decode($this->uri->segment(10));

		if (trim($tahun_awal) == '') {
			$tahun_awal = '';
		} else {
			$tahun_awal = $tahun_awal;
		}

		if (trim($tahun_akhir) == '') {
			$tahun_akhir = '';
		} else {
			$tahun_akhir = $tahun_akhir;
		}

		$tindaklanjut = $this->audit_eksternal_model->get_tindaklanjut_status($status, $tahun_awal, $tahun_akhir, $inspektorat_id, $eselon_id, $satker_id, $unit);
		Template::set('tindaklanjut', $tindaklanjut);

		Template::set('toolbar_title', 'Detail Pemantauan Tindak Lanjut');
		Template::set('status', $status);
		Template::set('tahun_awal', $tahun_awal);
		Template::set('tahun_akhir', $tahun_akhir);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('unit', $unit);
		Template::set_view('dashboard/detail/tindaklanjut_pemantauan_eksternal_status');
		Template::render();
	}

	public function rekomendasi_pemantauan_eksternal()
	{
		// $this->auth->restrict('Tlhp.Dashboard.Obrik');
		$unit           = base64_decode($this->uri->segment(4));
		$tahun_awal     = base64_decode($this->uri->segment(5));
		$tahun_akhir    = base64_decode($this->uri->segment(6));
		$inspektorat_id = base64_decode($this->uri->segment(7));
		$eselon_id      = base64_decode($this->uri->segment(8));
		$satker_id      = base64_decode($this->uri->segment(9));
		$status         = base64_decode($this->uri->segment(10));

		$this->db->select("a.*, b.nama as eselon, c.nama as satker, d.tahun_audit, d.judul as judul_lhp, e.nomor as nomor_lhp, e.nomor_laporan as nomor_laporan, e.judul as judul_temuan", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b", "a.esselon_id = b.id", "LEFT");
		$this->db->join("z_manajemen_auditee c", "a.satker_id = c.id", "LEFT");
		$this->db->join("z_audit_eksternal d", "a.eksternal_id = d.id", "LEFT");
		$this->db->join("z_audit_eksternal_temuan e", "a.eksternal_temuan_id = e.id", "LEFT");
		$this->db->join("z_audit_eksternal_rekomendasi f", "a.rekomendasi_id = f.id", "LEFT");
		if ($tahun_awal != '' AND $tahun_akhir != '')
		{
			$this->db->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'");
		}
		if ($inspektorat_id != 'ALL')
		{
			$this->db->where("c.inspektorat_id", $inspektorat_id);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("c.esselon_id", $eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id", $satker_id);
		}
		if ($status != 'ALL') {
			if ($status == 0) {
				$this->db->where("a.status IN('0','1')");
			} else {
				$this->db->where("a.status", $status);
			}
		}
		$this->db->where("a.deleted", 0);
		$this->db->where("f.deleted", 0);
		$this->db->where("e.deleted", 0);
		$this->db->where("d.deleted", 0);
		$this->db->order_by("d.tahun_audit", "DESC");
		$result = $this->db->get()->result();
		Template::set('result', $result);

		Template::set('toolbar_title', 'Detail Pemantauan Rekomendasi');
		Template::set('unit', $unit);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status', $status);
		Template::set_view('dashboard/detail/rekomendasi_pemantauan_eksternal');
		Template::render();
	}

	public function rekam_jejak()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		Template::redirect($this->module_path . $this->controller_path . '/rekam_jejak_manage');

		$list_tahun = array(
			'ALL' => 'Pilih Semua',
			date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
			date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
			date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
			date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
			date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
			date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
			date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
			date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
			date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
			date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
			date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
			date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
			date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
			date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
			date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
			date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
			date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
			date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
			date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
			date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
			date('Y') => date('Y'),
			date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
		);
		Template::set('list_tahun', $list_tahun);

		$list_eselon['ALL'] = 'Pilih Semua';
		$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
		foreach ($query_eselon as $row) {
			$list_eselon[$row->id] = $row->kode;
		}
		Template::set('list_eselon', $list_eselon);

		$list_penerbit = array(
			'ALL' 	   => 'Pilih Semua', 
			'APIP'	   => 'APIP - Kementerian Komunikasi & Informatika', 
			'BPK'	   => 'BPK - Badan Pemeriksa Keuangan', 
			'BPKP' 	   => 'BPKP - Badan Pengawasan Keuangan dan Pembangunan', 
			'KEMENKEU' => 'KEMENKEU - Kementerian Keuangan', 
		);
		Template::set('list_penerbit', $list_penerbit);

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status', $list_status);

		Template::set('tahun', date('Y'));
		Template::set('toolbar_title', 'Dashboard Rekam Jejak');
		Template::render('wide_simwas');
	}

	// public function rekam_jejak_list()
	// {
	// 	$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
	// 	$tahun 			   = $this->input->post('tahun');
	// 	$eselon_id 		   = $this->input->post('eselon_id');
	// 	$instansi_penerbit = $this->input->post('instansi_penerbit');
	// 	$status 		   = $this->input->post('status');
	// 	$nama 			   = trim($this->input->post('nama'));

	// 	// Eksternal
	// 	if ($instansi_penerbit == 'ALL') {
	// 		$result_eksternal = $this->audit_rekam_jejak_model->get_list_eksternal($tahun, $eselon_id, $instansi_penerbit, $status, $nama);
	// 		$result_internal  = $this->audit_rekam_jejak_model->get_list_internal($tahun, $eselon_id, $instansi_penerbit, $status, $nama);
	// 	} else if ($instansi_penerbit == 'APIP') {
	// 		$result_internal  = $this->audit_rekam_jejak_model->get_list_internal($tahun, $eselon_id, $instansi_penerbit, $status, $nama);
	// 	} else {
	// 		$result_eksternal = $this->audit_rekam_jejak_model->get_list_eksternal($tahun, $eselon_id, $instansi_penerbit, $status, $nama);
	// 	}

	// 	foreach ($result_eksternal as $row_eksternal) {
	// 		if (trim($row_eksternal->nama) == '') { $nama_eksternal = 'Belum Diketahui'; } else { $nama_eksternal = $row_eksternal->nama; }
	// 		$data[] = array(
	// 			'nama' 					=> $nama_eksternal, 
	// 			'jabatan' 				=> $row_eksternal->jabatan, 
	// 			'kksa_deskripsi' 		=> $row_eksternal->deskripsi_kksa, 
	// 			'kksa_kategori' 		=> $row_eksternal->kategori, 
	// 			'kksa_keterangan' 		=> $row_eksternal->keterangan, 
	// 			'kksa_tanggal_awal' 	=> $row_eksternal->tanggal_awal, 
	// 			'kksa_tanggal_akhir' 	=> $row_eksternal->tanggal_akhir, 
	// 			'instansi_penerbit' 	=> $row_eksternal->instansi_penerbit, 
	// 			'tahun_audit' 			=> $row_eksternal->tahun_audit, 
	// 			'lhp_id' 				=> $row_eksternal->lhp_id, 
	// 			'lhp_nomor' 			=> $row_eksternal->lhp_nomor, 
	// 			'lhp_judul' 			=> $row_eksternal->lhp_judul, 
	// 			'temuan_nomor' 			=> $row_eksternal->temuan_nomor, 
	// 			'temuan_deskripsi' 		=> $row_eksternal->temuan_deskripsi, 
	// 			'temuan_nilai' 			=> $row_eksternal->temuan_nilai, 
	// 			'rekomendasi_id' 		=> $row_eksternal->rekomendasi_id, 
	// 			'rekomendasi_nomor' 	=> $row_eksternal->rekomendasi_nomor, 
	// 			'rekomendasi_deskripsi' => $row_eksternal->rekomendasi_deskripsi, 
	// 			'rekomendasi_nilai' 	=> $row_eksternal->rekomendasi_nilai, 
	// 			'rekomendasi_status' 	=> $row_eksternal->rekomendasi_status, 
	// 		);
	// 	}

	// 	foreach ($result_internal as $row_internal) {
	// 		if (trim($row_internal->nama) == '') { $nama_internal = 'Belum Diketahui'; } else { $nama_internal = $row_internal->nama; }
	// 		$data[] = array(
	// 			'nama' 					=> $nama_internal, 
	// 			'jabatan' 				=> $row_internal->jabatan, 
	// 			'kksa_deskripsi' 		=> $row_internal->deskripsi_kksa, 
	// 			'kksa_kategori' 		=> $row_internal->kategori, 
	// 			'kksa_keterangan' 		=> $row_internal->keterangan, 
	// 			'kksa_tanggal_awal' 	=> $row_internal->tanggal_awal, 
	// 			'kksa_tanggal_akhir' 	=> $row_internal->tanggal_akhir, 
	// 			'instansi_penerbit' 	=> 'APIP', 
	// 			'tahun_audit' 			=> $row_internal->tahun_audit, 
	// 			'lhp_id' 				=> $row_internal->lhp_id, 
	// 			'lhp_nomor' 			=> $row_internal->lhp_nomor, 
	// 			'lhp_judul' 			=> $row_internal->lhp_judul, 
	// 			'temuan_nomor' 			=> $row_internal->temuan_nomor, 
	// 			'temuan_deskripsi' 		=> $row_internal->temuan_deskripsi, 
	// 			'temuan_nilai' 			=> $row_internal->temuan_nilai, 
	// 			'rekomendasi_id' 		=> $row_internal->rekomendasi_id, 
	// 			'rekomendasi_nomor' 	=> $row_internal->rekomendasi_nomor, 
	// 			'rekomendasi_deskripsi' => $row_internal->rekomendasi_deskripsi, 
	// 			'rekomendasi_nilai' 	=> $row_internal->rekomendasi_nilai, 
	// 			'rekomendasi_status' 	=> $row_internal->rekomendasi_status, 
	// 		);
	// 	}

	// 	$sort_nama  	   		= array_column($data, 'nama');
	// 	$sort_instansi_penerbit = array_column($data, 'instansi_penerbit');

	// 	array_multisort($sort_nama, SORT_DESC, $sort_instansi_penerbit, SORT_DESC, $data);

	// 	Template::set('data', $data);
	// 	Template::set('tahun', $tahun);
	// 	Template::set('eselon_id', $eselon_id);
	// 	Template::set('instansi_penerbit', $instansi_penerbit);
	// 	Template::set('status', $status);
	// 	Template::set('nama', $nama);
	// 	Template::set_view('dashboard/detail/rekam_jejak_list');
	// 	Template::render();
	// }

	public function rekam_jejak_manage()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');

		$list_pegawai['ALL'] = 'Pilih Semua';
		$query_pegawai = $this->db->query("SELECT * FROM z_rekam_jejak_master WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) {
			if ($row->satker != '') {
				$list_pegawai[$row->id] = $row->nama.' - '.$row->satker;
			} else {
				$list_pegawai[$row->id] = $row->nama;
			}
		}
		Template::set('list_pegawai', $list_pegawai);

		Template::set('toolbar_title', 'Rekam Jejak (Profil Individu)');
		Template::render('wide_simwas');
	}

	public function rekam_jejak_master_list()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$pegawai_id = $this->input->post('pegawai_id');

		$result = $this->rekam_jejak_master_model->get_list($pegawai_id);
		Template::set('result', $result);

		Template::set_view('dashboard/detail/rekam_jejak_master_list');
		Template::render();
	}

	public function rekam_jejak_transaksi_list()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$pegawai_id = $this->input->post('pegawai_id');

		$result = $this->rekam_jejak_master_model->get_list_transaksi($pegawai_id);
		Template::set('result', $result);

		Template::set('pegawai_id', $pegawai_id);
		Template::set_view('dashboard/detail/rekam_jejak_transaksi_list');
		Template::render();
	}

	public function rekam_jejak_catatan_list()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$pegawai_id = $this->input->post('pegawai_id');

		$result = $this->rekam_jejak_master_model->get_list_catatan($pegawai_id);
		Template::set('result', $result);

		Template::set('pegawai_id', $pegawai_id);
		Template::set_view('dashboard/detail/rekam_jejak_catatan_list');
		Template::render();
	}

	public function rekam_jejak_catatan_cetak()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$pegawai_id = $this->input->post('pegawai_id');

		$detail = $this->rekam_jejak_master_model->get_detail($pegawai_id);
		Template::set('detail', $detail);

		$list_pejabat[''] = 'Pilih Pejabat';
		$query_pejabat = $this->db->query("SELECT nip, nama, jabatan FROM z_manajemen_auditor WHERE deleted = 0 AND nip IN('196611241987031001','196612131991031002','197808052008031001','197901052008031001','198104122008031002','197505101995021001') ORDER BY nama")->result();
		foreach ($query_pejabat as $row) { $list_pejabat[$row->nip.':'.$row->nama.':'.$row->jabatan] = $row->jabatan.' - '.$row->nama; }
		Template::set('list_pejabat', $list_pejabat);

		Template::set('pegawai_id', $pegawai_id);
		Template::set('toolbar_title', 'Cetak Pernyataan');
		Template::set_view('dashboard/detail/rekam_jejak_catatan_cetak');
		Template::render();
	}

	public function rekam_jejak_catatan_pdf()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$pegawai_id = base64_decode($this->uri->segment(4));
		$pejabat    = base64_decode($this->uri->segment(5));
		$nip        = explode(':', $pejabat)[0];
		$nama       = explode(':', $pejabat)[1];
		$jabatan    = explode(':', $pejabat)[2];

		$data['nip']     = $nip;
		$data['nama']    = $nama;
		$data['jabatan'] = $jabatan;

		$detail = $this->rekam_jejak_master_model->get_detail($pegawai_id);
		$data['detail'] = $detail;

		$result_bpk      = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Temuan BPK', $pegawai_id);
		$result_internal = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Temuan Internal', $pegawai_id);
		$result_lhkpn    = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('LHKPN', $pegawai_id);
		$result_medsos   = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Media Sosial', $pegawai_id);
		$result_dumaswbs = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Dumas & WBS', $pegawai_id);
		$result_lainnya  = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Observasi Lainnya', $pegawai_id);
		$kewajaran       = $this->rekam_jejak_pegawai_catatan_model->cek_kewajaran('ALL', $pegawai_id);
		$data['result_bpk']      = $result_bpk;
		$data['result_internal'] = $result_internal;
		$data['result_lhkpn']    = $result_lhkpn;
		$data['result_medsos']   = $result_medsos;
		$data['result_dumaswbs'] = $result_dumaswbs;
		$data['result_lainnya']  = $result_lainnya;
		$data['kewajaran']       = $kewajaran;

		$this->load->library('pdf');
		$html = $this->load->view('dashboard/print/rekam_jejak_pernyataan_pdf', $data, true);
		$this->pdf->createPDF($html, 'Cetak Pernyataan', false, 'A4', 'portrait');
	}

	public function rekam_jejak_master_manage()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id = $this->input->post('id');

		$detail = $this->rekam_jejak_master_model->get_detail($id);
		Template::set('detail', $detail);

		$list_satker['0'] = 'Pilih Satuan Kerja';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Kelola Master Pegawai Rekam Jejak');
		Template::set_view('dashboard/detail/rekam_jejak_master_manage');
		Template::render();
	}

	public function rekam_jejak_master_save()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id 	   = $this->input->post('id');
		$nip 	   = $this->input->post('nip');
		$nama      = $this->input->post('nama');
		$jabatan   = $this->input->post('jabatan');
		$satker_id = $this->input->post('satker_id');

		$data = array(
            'nip'       => $nip, 
            'nama'      => $nama, 
            'jabatan'   => $jabatan, 
        );

		$this->db->select('*');
		$this->db->from('z_manajemen_auditee');
		$this->db->where('id', $satker_id);
		$this->db->where('deleted', 0);
		$cek_satker = $this->db->get()->row();
		if ($cek_satker) {
			$data['satker_id'] = $cek_satker->id;
			$data['satker']    = $cek_satker->nama;
		} else {
			$data['satker_id'] = 0;
			$data['satker']    = null;
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_rekam_jejak_master", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->rekam_jejak_master_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data master pegawai rekam jejak berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data master pegawai rekam jejak gagal disimpan';
        }

        die(json_encode($result));
	}

	public function rekam_jejak_mapping_simpatik()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');

		$this->db->select("*", false);
		$this->db->from("z_rekam_jejak_pegawai_temporary");
		$this->db->where("active", 1);
		$this->db->group_by("nip");
		$result = $this->db->get()->result();
		foreach ($result as $row) {
			$jjabatan    = json_decode($row->jabatan_struktural_organisasi, true);
			$valjabatan	 = $jjabatan['jabatan'];

			$json = trim($row->organisasi, '"');
			if (strpos($json, '\\') !== false) {
				$json = stripslashes($json);
			}
			$jorganisasi = json_decode($json, true);
			$satker	     = $jorganisasi['nama'];

			if ($valjabatan != '') {
				$jabatan = $valjabatan;
			} else if ($row->nama_jabatan_fungsional_umum != '') {
				$jabatan = $row->nama_jabatan_fungsional_umum;
			} else if ($row->nama_jabatan_fungsional_tertentu != '') {
				$jabatan = $row->nama_jabatan_fungsional_tertentu;
			} else {
				$jabatan = null;
			}

			$data[] = array(
				'nip'       	   => $row->nip, 
				'nama'      	   => $row->name, 
				'jabatan'   	   => $jabatan, 
				'satker'    	   => $satker, 
				'created_by'       => $this->auth->user_id(), 
				'created_username' => $this->auth->user_name(), 
				'created_on'       => date('Y-m-d H:i:s', time()), 
			);
		}
		$hasil = $this->rekam_jejak_master_model->insert_batch($data);
        die(var_dump($hasil));
	}

	public function rekam_jejak_pegawai_manage()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id = $this->input->post('id');

		$detail = $this->rekam_jejak_pegawai_model->get_detail($id);
		Template::set('detail', $detail);

		$bukti_dukung = $this->rekam_jejak_pegawai_lampiran_model->get_list($id, 'ALL');
		Template::set('bukti_dukung', $bukti_dukung);

		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_rekam_jejak_master WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) {
			if (trim($row->satker != '')) {
				$list_pegawai[$row->id] = $row->nama.' - '.$row->satker; 
			} else {
				$list_pegawai[$row->id] = $row->nama; 
			}
		}
		Template::set('list_pegawai', $list_pegawai);

		$list_kategori = array(
			'' 	  				=> 'Pilih Kategori',
			'LHKPN'   			=> 'LHKPN',
			'Media Sosial'   	=> 'Media Sosial',
			'Dumas & WBS'   	=> 'Dumas & WBS',
			'Observasi Lainnya' => 'Observasi Lainnya',
		);
		Template::set('list_kategori', $list_kategori);		

		Template::set('id', $id);
		Template::set('toolbar_title', 'Kelola Rekam Jejak Pegawai');
		Template::set_view('dashboard/detail/rekam_jejak_pegawai_manage');
		Template::render();
	}

	public function rekam_jejak_catatan_manage()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id = $this->input->post('id');

		$detail = $this->rekam_jejak_pegawai_catatan_model->get_detail($id);
		Template::set('detail', $detail);

		$list_pegawai[''] = 'Pilih Pegawai';
		$query_pegawai = $this->db->query("SELECT * FROM z_rekam_jejak_master WHERE deleted = 0 ORDER BY nama")->result();
		foreach ($query_pegawai as $row) {
			if (trim($row->satker != '')) {
				$list_pegawai[$row->id] = $row->nama.' - '.$row->satker; 
			} else {
				$list_pegawai[$row->id] = $row->nama; 
			}
		}
		Template::set('list_pegawai', $list_pegawai);

		$list_kategori = array(
			'' 	  				=> 'Pilih Kategori',
			'Temuan BPK'   		=> 'Temuan BPK',
			'Temuan Internal'   => 'Temuan Internal',
			'LHKPN'   			=> 'LHKPN',
			'Media Sosial'   	=> 'Media Sosial',
			'Dumas & WBS'   	=> 'Dumas & WBS',
			'Observasi Lainnya' => 'Observasi Lainnya',
		);
		Template::set('list_kategori', $list_kategori);		

		Template::set('id', $id);
		Template::set('toolbar_title', 'Kelola Catatan APIP');
		Template::set_view('dashboard/detail/rekam_jejak_catatan_manage');
		Template::render();
	}

	public function rekam_jejak_pegawai_save()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id 	   = $this->input->post('id');
		$master_id = $this->input->post('master_id');
		$kategori  = $this->input->post('kategori');
		$periode   = $this->input->post('periode');
		$uraian    = $this->input->post('uraian');
		$master    = $this->rekam_jejak_master_model->get_detail($master_id);
		if ($periode == '') { $periode = null; }
		$data = array(
            'master_id' => $master_id, 
            'nip'       => $master->nip, 
            'nama'      => $master->nama, 
            'jabatan'   => $master->jabatan, 
            'kategori'  => $kategori, 
            'periode'   => $periode, 
            'uraian'    => $uraian, 
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_rekam_jejak_pegawai", $data);
			$rekam_jejak_id = $id;
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->rekam_jejak_pegawai_model->insert($data);
			$rekam_jejak_id = $hasil;
        }
        
        if ($hasil) {
			$uploaddir  = './uploads/lampiran/tlhp/';
			$fileStatus = false;
			$config = array(
				'upload_path'   => $uploaddir,
				'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
				'remove_spaces' => FALSE,
				'overwrite'     => TRUE,
			);
			$this->load->library('upload', $config);
			$files = array();
			foreach ($_FILES['files']['error'] as $key => $error) {
				if ($error == UPLOAD_ERR_OK) {
					$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
					$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
					$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
					$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
					$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
					$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
					$size_file              = $_FILES['files']['size'][$key];
					$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
					$files[]                = $nama_file;
					$config['file_name']    = $nama_file;
					$this->upload->initialize($config);

					if ($this->upload->do_upload('files[]')) {
						$upload = $this->upload->data();

						// Validasi MIME type dan isi file
						$file_path = $upload['full_path'];
						$result_file = check_file_content($file_path);
						if ($result_file['status']) {
							$fileStatus = true;
						} else {
							$fileStatus = false;
							$error = array('error' => $result_file['error']);
							unlink($file_path); // Hapus file yang tidak valid
						}

						if ($fileStatus) {
							$data_dukung = array(
								"rekam_jejak_id" => $rekam_jejak_id,
								"kategori" 		 => $kategori,
								"keterangan"	 => null,
							);
							$data_dukung['file_pendukung']   = $upload['file_name'];
							$data_dukung['file_ukuran']      = $size_file;
							$data_dukung['file_tipe']        = strtolower($ext_file);
							$data_dukung['created_by']       = $this->auth->user_id();
							$data_dukung['created_username'] = $this->auth->user_name();
							$data_dukung['created_on']       = date('Y-m-d H:i:s', time());
							$this->rekam_jejak_pegawai_lampiran_model->insert($data_dukung);
						}
					}
				}
			}

            $result['status'] = 'success';
            $result['msg']    = 'Data rekam jejak pegawai berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data rekam jejak pegawai gagal disimpan';
        }

        die(json_encode($result));
	}

	public function rekam_jejak_catatan_save()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id 	   = $this->input->post('id');
		$master_id = $this->input->post('master_id');
		$kategori  = $this->input->post('kategori');
		$periode   = $this->input->post('periode');
		$catatan   = $this->input->post('catatan');
		$status    = $this->input->post('status');
		$master    = $this->rekam_jejak_master_model->get_detail($master_id);
		if ($periode == '') { $periode = null; }
		$data = array(
            'master_id' => $master_id, 
            'nip'       => $master->nip, 
            'nama'      => $master->nama, 
            'jabatan'   => $master->jabatan, 
            'kategori'  => $kategori, 
            'periode'   => $periode, 
            'catatan'   => $catatan, 
			'status'    => $status
        );

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_rekam_jejak_pegawai_catatan", $data);
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->rekam_jejak_pegawai_catatan_model->insert($data);
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data catatan APIP berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data catatan APIP gagal disimpan';
        }

        die(json_encode($result));
	}

	public function get_rekam_jejak_pegawai()
	{
		$pegawai_id = $this->input->post('pegawai_id');
		$data 		= $this->rekam_jejak_master_model->get_detail($pegawai_id);
		if ($data) {
			$result['result'] = $data;
			$result['status'] = 'success';
		} else {
			$result['result'] = null;
			$result['status'] = 'error';
		}
		die(json_encode($result));
	}

	public function rekam_jejak_umum_list()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');

		$result = $this->rekam_jejak_sk_model->get_list();
		Template::set('result', $result);

		Template::set_view('dashboard/detail/rekam_jejak_umum_list');
		Template::render();
	}

	public function rekam_jejak_sk_manage()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id = $this->input->post('id');

		$detail = $this->rekam_jejak_sk_model->get_detail($id);
		Template::set('detail', $detail);

		Template::set('id', $id);
		Template::set('toolbar_title', 'Kelola Data Umum');
		Template::set_view('dashboard/detail/rekam_jejak_sk_manage');
		Template::render();
	}

	public function rekam_jejak_sk_save()
	{
		$this->auth->restrict('Tlhp.Dashboard.Rekam_jejak');
		$id    = $this->input->post('id');
		$nomor = $this->input->post('nomor');
		$judul = $this->input->post('judul');

		$data = array(
            'nomor'  => $nomor, 
            'judul'  => $judul, 
        );

		$uploaddir  = './uploads/lampiran/tlhp/';
		$fileStatus = false;
		$config = array(
			'upload_path'   => $uploaddir,
			'allowed_types' => 'doc|docx|xls|xlsx|ppt|pptx|jpeg|jpg|png|pdf',
			'remove_spaces' => FALSE,
			'overwrite'     => TRUE,
		);
		$this->load->library('upload', $config);
		$files = array();
		foreach ($_FILES['files']['error'] as $key => $error) {
			if ($error == UPLOAD_ERR_OK) {
				$_FILES['files[]']['name']        = $_FILES['files']['name'][$key];
				$_FILES['files[]']['type']        = $_FILES['files']['type'][$key];
				$_FILES['files[]']['tmp_name']    = $_FILES['files']['tmp_name'][$key];
				$_FILES['files[]']['error']       = $_FILES['files']['error'][$key];
				$_FILES['files[]']['size']        = $_FILES['files']['size'][$key];
				$nama_file              = time() . '_' . $_FILES['files']["name"][$key];
				$size_file              = $_FILES['files']['size'][$key];
				$ext_file               = pathinfo($nama_file, PATHINFO_EXTENSION);
				$files[]                = $nama_file;
				$config['file_name']    = $nama_file;
				$this->upload->initialize($config);

				if ($this->upload->do_upload('files[]')) {
					$upload = $this->upload->data();

					// Validasi MIME type dan isi file
					$file_path = $upload['full_path'];
					$result_file = check_file_content($file_path);
					if ($result_file['status']) {
						$fileStatus = true;
					} else {
						$fileStatus = false;
						$error = array('error' => $result_file['error']);
						unlink($file_path); // Hapus file yang tidak valid
					}

					if ($fileStatus) {
						$data['file_pendukung'] = $upload['file_name'];
					}
				}
			}
		}

		if ($id != '') {
			$data['modified_by']       = $this->auth->user_id();
			$data['modified_username'] = $this->auth->user_name();
			$data['modified_on']       = date('Y-m-d H:i:s', time());
            $this->db->where("id", $id);
            $hasil = $this->db->update("z_rekam_jejak_sk", $data);
			$rekam_jejak_id = $id;
        } else {
			$data['created_by']       = $this->auth->user_id();
			$data['created_username'] = $this->auth->user_name();
			$data['created_on']       = date('Y-m-d H:i:s', time());
            $hasil = $this->rekam_jejak_sk_model->insert($data);
			$rekam_jejak_id = $hasil;
        }
        
        if ($hasil) {
            $result['status'] = 'success';
            $result['msg']    = 'Data umum berhasil disimpan';
        } else {
            $result['status'] = 'error';
            $result['msg']    = 'Data umum gagal disimpan';
        }

        die(json_encode($result));
	}
}
