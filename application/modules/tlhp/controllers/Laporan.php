<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan extends Cms_Controller {

	var $module_path = '/tlhp';
	var $controller_path = '/laporan';

	//--------------------------------------------------------------------

	public function __construct()
	{
		parent::__construct();
		$this->load->model('audit_internal_tlhp_model', null, true);
		$this->load->model('audit_eksternal_model', null, true);
		$this->load->model('audit_internal_pemantauan_model', null, true);
		$this->load->model('audit_eksternal_pemantauan_model', null, true);
	}

	public function rekap_eselon1()
	{
		$this->auth->restrict('Tlhp.Laporan.Rekap_eselon1');
		if ($this->input->post('cari')) {
			$tahun        = $this->input->post('tahun');
			$eksternal_id = $this->input->post('eksternal_id');
			$eselon_id    = $this->input->post('eselon_id');
			$satker_id    = $this->input->post('satker_id');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		}
		else
		{
			$tahun        = 'ALL';
			$eksternal_id = 'ALL';
			$eselon_id    = 'ALL';
			$satker_id    = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31)
		{
			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		}
		else
		{
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
			{
				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			}
			else
			{
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());
				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}


		$this->db->select("a.*, b.judul, b.id as eksternal_id, b.tahun_audit, c.nama as satker, d.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->join("z_manajemen_auditee c","a.satker_id = c.id","LEFT");
		$this->db->join("z_manajemen_auditee d","c.esselon_id = d.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if ($tahun != 'ALL')
		{
			$this->db->where("b.tahun_audit",$tahun);
		}
		if ($eksternal_id != 'ALL')
		{
			$this->db->where("b.id",$eksternal_id);
		}
		if ($cek_inspektorat != '')
		{
			$this->db->where("c.inspektorat_id",$cek_inspektorat);
		}
		if ($eselon_id != 'ALL')
		{
			$this->db->where("a.esselon_id",$eselon_id);
		}
		if ($satker_id != 'ALL')
		{
			$this->db->where("a.satker_id",$satker_id);
		}
		$this->db->group_by("b.id");
		$this->db->group_by("a.satker_id");
		$this->db->order_by("b.tahun_audit","DESC");
		$report_lhp_eksternal = $this->db->get()->result();
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		Template::set('tahun', $tahun);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('toolbar_title','Rekap TL Unit Eselon I');
		Template::render('wide_simwas');
	}

	public function rekap_obrik()
	{
		$this->auth->restrict('Tlhp.Laporan.Rekap_obrik');
		if ($this->input->post('cari'))
		{
			$satker_id = $this->input->post('satker_id');
		}
		else
		{
			if ($this->auth->role_id() == 1)
			{
				$satker_id = 'ALL';
			}
			else
			{
				$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, b.inspektorat_id", false);
				$this->db->from("z_manajemen_auditor a");
				$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
				$this->db->where("a.users_id", $this->auth->user_id());
				$users = $this->db->get()->row();
				Template::set('users',$users);

				$satker_id = $users->satker_id;
			}
		}
		Template::set('satker_id',$satker_id);

		$tahun_awal  = '2005';
		$tahun_akhir = date('Y');

		// //Dashboard Internal
		// $jumlah_all = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK','ALL',$satker_id);
		// $jumlah_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',1,$satker_id);
		// $jumlah_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',2,$satker_id);
		// $jumlah_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',3,$satker_id);
		// $jumlah_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',4,$satker_id);
		//
		// $report_lhp = $this->audit_internal_tlhp_model->get_lhp_rekomendasi('OBRIK',$satker_id);
		// $report_nilai = $this->audit_internal_tlhp_model->get_nilai_rekomendasi('OBRIK',$satker_id);
		// Template::set('report_lhp', $report_lhp);
		// Template::set('report_nilai', $report_nilai);
		//
		// $persentase_jumlah_status1 = round(($jumlah_status1 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status2 = round(($jumlah_status2 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status3 = round(($jumlah_status3 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status4 = round(($jumlah_status4 / $jumlah_all) * 100, 2);
		//
		// $tindaklanjut_approval = $this->audit_internal_tlhp_model->get_tindaklanjut(2,$satker_id,'OBRIK');
		// Template::set('tindaklanjut_approval', $tindaklanjut_approval);
		//
		// $tindaklanjut_pending = $this->audit_internal_tlhp_model->get_tindaklanjut(1,$satker_id,'OBRIK');
		// Template::set('tindaklanjut_pending', $tindaklanjut_pending);
		//
		// $tindaklanjut_closing = $this->audit_internal_tlhp_model->get_tindaklanjut_closing($satker_id,'OBRIK');
		// Template::set('tindaklanjut_closing', $tindaklanjut_closing);
		//
		// $tindaklanjut_draft = $this->audit_internal_tlhp_model->get_tindaklanjut(0,$satker_id,'OBRIK');
		// Template::set('tindaklanjut_draft', $tindaklanjut_draft);
		//
		// Template::set('jumlah_all',$jumlah_all);
		// Template::set('jumlah_status1',$jumlah_status1);
		// Template::set('jumlah_status2',$jumlah_status2);
		// Template::set('jumlah_status3',$jumlah_status3);
		// Template::set('jumlah_status4',$jumlah_status4);
		// Template::set('persentase_jumlah_status1',$persentase_jumlah_status1);
		// Template::set('persentase_jumlah_status2',$persentase_jumlah_status2);
		// Template::set('persentase_jumlah_status3',$persentase_jumlah_status3);
		// Template::set('persentase_jumlah_status4',$persentase_jumlah_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', $satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 4, 'ALL', 'ALL', $satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 2, 'ALL', 'ALL', $satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 1, 'ALL', 'ALL', $satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 3, 'ALL', 'ALL', $satker_id);

		Template::set('nilai_eksternal_all',$nilai_eksternal_all);
		Template::set('nilai_eksternal_status1',$nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2',$nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3',$nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4',$nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 'ALL', 'ALL', 'ALL', $satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 4, 'ALL', 'ALL', $satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 2, 'ALL', 'ALL', $satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 1, 'ALL', 'ALL', $satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK', $tahun_awal, $tahun_akhir, 3, 'ALL', 'ALL', $satker_id);

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		Template::set('jumlah_eksternal_all',$jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1',$jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2',$jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3',$jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4',$jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1',$persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2',$persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3',$persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4',$persentase_jumlah_eksternal_status4);

		$report_lhp_eksternal = $this->audit_eksternal_model->get_lhp_rekomendasi('OBRIK',$satker_id);
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		$list_satker['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon != 'Eselon 1' ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_satker[$row->id] = $row->nama; }
		Template::set('list_satker', $list_satker);

		Template::set('toolbar_title','Rekap TL Unit Obrik');
		Template::render('wide_simwas');
	}

	public function rekap_inspektorat()
	{
		$this->auth->restrict('Tlhp.Laporan.Rekap_inspektorat');
		if ($this->input->post('cari'))
		{
			$inspektorat_id = $this->input->post('inspektorat_id');
		}
		else
		{
			if ($this->auth->role_id() == 1)
			{
				$inspektorat_id = 'ALL';
			}
			else
			{
				$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, a.inspektorat_id", false);
				$this->db->from("z_manajemen_auditor a");
				$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
				$this->db->where("a.users_id", $this->auth->user_id());
				$users = $this->db->get()->row();
				Template::set('users',$users);

				$inspektorat_id = $users->inspektorat_id;
			}
		}
		Template::set('inspektorat_id',$inspektorat_id);
		$tahun_awal  = '2005';
		$tahun_akhir = date('Y');

		//Dashboard Internal
		// $jumlah_all = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR','ALL',$inspektorat_id);
		// $jumlah_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',1,$inspektorat_id);
		// $jumlah_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',2,$inspektorat_id);
		// $jumlah_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',3,$inspektorat_id);
		// $jumlah_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',4,$inspektorat_id);
		//
		// $report_lhp = $this->audit_internal_tlhp_model->get_lhp_rekomendasi('IR',$inspektorat_id);
		// $report_nilai = $this->audit_internal_tlhp_model->get_nilai_rekomendasi('IR',$inspektorat_id);
		// Template::set('report_lhp', $report_lhp);
		// Template::set('report_nilai', $report_nilai);
		//
		// $persentase_jumlah_status1 = round(($jumlah_status1 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status2 = round(($jumlah_status2 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status3 = round(($jumlah_status3 / $jumlah_all) * 100, 2);
		// $persentase_jumlah_status4 = round(($jumlah_status4 / $jumlah_all) * 100, 2);
		// Template::set('jumlah_all',$jumlah_all);
		// Template::set('jumlah_status1',$jumlah_status1);
		// Template::set('jumlah_status2',$jumlah_status2);
		// Template::set('jumlah_status3',$jumlah_status3);
		// Template::set('jumlah_status4',$jumlah_status4);
		// Template::set('persentase_jumlah_status1',$persentase_jumlah_status1);
		// Template::set('persentase_jumlah_status2',$persentase_jumlah_status2);
		// Template::set('persentase_jumlah_status3',$persentase_jumlah_status3);
		// Template::set('persentase_jumlah_status4',$persentase_jumlah_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, 'ALL', 'ALL');
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, 'ALL', 'ALL');
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, 'ALL', 'ALL');
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, 'ALL', 'ALL');
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, 'ALL', 'ALL');

		Template::set('nilai_eksternal_all', $nilai_eksternal_all);
		Template::set('nilai_eksternal_status1', $nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2', $nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3', $nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4', $nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 'ALL', $inspektorat_id, 'ALL', 'ALL');
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 4, $inspektorat_id, 'ALL', 'ALL');
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 2, $inspektorat_id, 'ALL', 'ALL');
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 1, $inspektorat_id, 'ALL', 'ALL');
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR', $tahun_awal, $tahun_akhir, 3, $inspektorat_id, 'ALL', 'ALL');

		$persentase_jumlah_eksternal_status1 = round(($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status2 = round(($jumlah_eksternal_status2 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status3 = round(($jumlah_eksternal_status3 / $jumlah_eksternal_all) * 100, 2);
		$persentase_jumlah_eksternal_status4 = round(($jumlah_eksternal_status4 / $jumlah_eksternal_all) * 100, 2);

		Template::set('jumlah_eksternal_all',$jumlah_eksternal_all);
		Template::set('jumlah_eksternal_status1',$jumlah_eksternal_status1);
		Template::set('jumlah_eksternal_status2',$jumlah_eksternal_status2);
		Template::set('jumlah_eksternal_status3',$jumlah_eksternal_status3);
		Template::set('jumlah_eksternal_status4',$jumlah_eksternal_status4);
		Template::set('persentase_jumlah_eksternal_status1',$persentase_jumlah_eksternal_status1);
		Template::set('persentase_jumlah_eksternal_status2',$persentase_jumlah_eksternal_status2);
		Template::set('persentase_jumlah_eksternal_status3',$persentase_jumlah_eksternal_status3);
		Template::set('persentase_jumlah_eksternal_status4',$persentase_jumlah_eksternal_status4);

		$report_lhp_eksternal = $this->audit_eksternal_model->get_lhp_rekomendasi('IR',$inspektorat_id);
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		$list_unit['ALL'] = 'Pilih Semua';
		$query_satker = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id IN('3','4','5','6') ORDER BY nama")->result();
		foreach ($query_satker as $row) { $list_unit[$row->id] = $row->nama; }
		Template::set('list_unit', $list_unit);

		Template::set('toolbar_title','Rekap TL Inspektorat');
		Template::render('wide_simwas');
	}

	public function lhp_pemantauan_eksternal()
	{
		$this->auth->restrict('Tlhp.Laporan.Lhp_pemantauan_eksternal');
		if ($this->input->post('cari')) {
			$tahun_audit    = $this->input->post('tahun_audit');
			$eksternal_id   = $this->input->post('eksternal_id');
			$inspektorat_id = $this->input->post('inspektorat_id');
			$eselon_id      = $this->input->post('eselon_id');
			$satker_id      = $this->input->post('satker_id');
			$status_by      = $this->input->post('status_by');
			$status_tl      = $this->input->post('status_tl');
			$status_tl2     = $this->input->post('status_tl2');
			$status         = $this->input->post('status');
			$status_bpk     = $this->input->post('status_bpk');
			$tanggal_awal   = $this->input->post('tanggal_awal');
			$tanggal_akhir  = $this->input->post('tanggal_akhir');
			$tanggal_tindaklanjut = $this->input->post('tanggal_tindaklanjut');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun_audit    = date('Y');
			$eksternal_id   = 'ALL';
			$inspektorat_id = 'ALL';
			$eselon_id      = 'ALL';
			$satker_id      = 'ALL';
			$status_by      = 'ITJEN';
			$status_tl      = 'ALL';
			$status_tl2     = 'ALL';
			$status         = 'ALL';
			$status_bpk     = 'ALL';
			$tanggal_awal         = date('Y-01-01');
			$tanggal_akhir        = date('Y-12-t');
			$tanggal_tindaklanjut = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_eksternal WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22) {
			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id NOT IN ('1','2') ORDER BY nama ASC")->result();
			foreach ($query_inspektorat as $row) {
				$list_inspektorat[$row->id] = $row->nama;
			}
			Template::set('list_inspektorat', $list_inspektorat);

			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$list_inspektorat['ALL'] = 'Pilih Semua';
				Template::set('list_inspektorat', $list_inspektorat);

				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());

				$list_inspektorat['ALL'] = 'Pilih Semua';
				$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$cek_inspektorat' ORDER BY nama ASC")->result();
				foreach ($query_inspektorat as $row) {
					$list_inspektorat[$row->id] = $row->nama;
				}
				Template::set('list_inspektorat', $list_inspektorat);

				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}

		if ($this->session->userdata('role_id') == 31) {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND status IN('9','12') AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		} else {
			$list_status_tl['ALL'] = 'Pilih Semua';
			$query_status = $this->db->query("SELECT * FROM z_parameter_tlhp_status_pengajuan WHERE kategori = 'EKSTERNAL' AND deleted = 0 ORDER BY status")->result();
			foreach ($query_status as $row) {
				$list_status_tl[$row->status] = $row->nama;
			}
			Template::set('list_status_tl', $list_status_tl);
		}

		$list_status = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Belum Ditindaklanjuti',
			'2' => 'Belum Sesuai',
			'3' => 'Tidak Dapat Ditindaklanjuti',
			'4' => 'Sudah Sesuai',
		);
		Template::set('list_status', $list_status);

		$list_status_tl2 = array(
			'PENDING' => 'Proses Pengajuan',
			'DONE'    => 'Proses Selesai',
			'ALL'     => 'Seluruh Tindak Lanjut',
		);
		Template::set('list_status_tl2', $list_status_tl2);

		$result = $this->audit_eksternal_pemantauan_model->get_eksternal($tahun_audit, $eksternal_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
		Template::set('result', $result);

		Template::set('tahun_audit', $tahun_audit);
		Template::set('eksternal_id', $eksternal_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status_by', $status_by);
		Template::set('status_tl', $status_tl);
		Template::set('status_tl2', $status_tl2);
		Template::set('status', $status);
		Template::set('status_bpk', $status_bpk);
		Template::set('tanggal_tindaklanjut', $tanggal_tindaklanjut);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Daftar LHP BPK');
		Template::render();
	}

	public function lhp_pemantauan_internal()
	{
		$this->auth->restrict('Tlhp.Laporan.Lhp_pemantauan_internal');
		if ($this->input->post('cari')) {
			$tahun_audit          = $this->input->post('tahun_audit');
			$internal_tlhp_id     = $this->input->post('internal_tlhp_id');
			$inspektorat_id       = $this->input->post('inspektorat_id');
			$eselon_id            = $this->input->post('eselon_id');
			$satker_id            = $this->input->post('satker_id');
			$status_tl            = $this->input->post('status_tl');
			$status               = $this->input->post('status');
			$tanggal_awal         = $this->input->post('tanggal_awal');
			$tanggal_akhir        = $this->input->post('tanggal_akhir');
			$tanggal_tindaklanjut = $this->input->post('tanggal_tindaklanjut');

			$list_satker['ALL'] = 'Pilih Semua';
			$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
			foreach ($query_satker as $row) {
				$list_satker[$row->id] = $row->nama;
			}
			Template::set('list_satker', $list_satker);
		} else {
			$tahun_audit    	  = date('Y');
			$internal_tlhp_id     = 'ALL';
			$inspektorat_id 	  = 'ALL';
			$eselon_id      	  = 'ALL';
			$satker_id      	  = 'ALL';
			$status_tl      	  = 'ALL';
			$status         	  = 'ALL';
			$tanggal_awal         = date('Y-01-01');
			$tanggal_akhir        = date('Y-12-t');
			$tanggal_tindaklanjut = 'ALL';

			$list_satker['ALL'] = 'Pilih Semua';
			Template::set('list_satker', $list_satker);
		}

		$list_lhp['ALL'] = 'Pilih Semua';
		$query_lhp = $this->db->query("SELECT * FROM z_audit_internal_tlhp WHERE deleted = 0 ORDER BY tahun_audit")->result();
		foreach ($query_lhp as $row) {
			$list_lhp[$row->id] = $row->judul;
		}
		Template::set('list_lhp', $list_lhp);

		if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35 || $this->session->userdata('role_id') == 22) {
			$list_inspektorat['ALL'] = 'Pilih Semua';
			$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id NOT IN ('1','2') ORDER BY nama ASC")->result();
			foreach ($query_inspektorat as $row) {
				$list_inspektorat[$row->id] = $row->nama;
			}
			Template::set('list_inspektorat', $list_inspektorat);

			$list_eselon['ALL'] = 'Pilih Semua';
			$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' ORDER BY kode DESC")->result();
			foreach ($query_eselon as $row) {
				$list_eselon[$row->id] = $row->kode;
			}
			Template::set('list_eselon', $list_eselon);
		} else {
			if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
				$list_inspektorat['ALL'] = 'Pilih Semua';
				Template::set('list_inspektorat', $list_inspektorat);

				$cek_auditee = $this->audit_eksternal_model->cek_auditee($this->auth->user_id());
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND id = '$cek_auditee' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);

				$eselon_id = $cek_auditee;
				if ($eselon_id != '' || $eselon_id != '0') {
					$list_satker['ALL'] = 'Pilih Semua';
					$query_satker = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon_id = '$eselon_id' ORDER BY nama")->result();
					foreach ($query_satker as $row) {
						$list_satker[$row->id] = $row->nama;
					}
					Template::set('list_satker', $list_satker);
				}
			} else {
				$cek_inspektorat = $this->audit_eksternal_model->cek_inspektorat($this->auth->user_id());

				$list_inspektorat['ALL'] = 'Pilih Semua';
				$query_inspektorat = $this->db->query("SELECT * FROM z_parameter_pegawai_inspektorat WHERE deleted = 0 AND id = '$cek_inspektorat' ORDER BY nama ASC")->result();
				foreach ($query_inspektorat as $row) {
					$list_inspektorat[$row->id] = $row->nama;
				}
				Template::set('list_inspektorat', $list_inspektorat);

				$list_eselon['ALL'] = 'Pilih Semua';
				$query_eselon = $this->db->query("SELECT * FROM z_manajemen_auditee WHERE deleted = 0 AND esselon = 'Eselon 1' AND inspektorat_id = '$cek_inspektorat' ORDER BY kode DESC")->result();
				foreach ($query_eselon as $row) {
					$list_eselon[$row->id] = $row->kode;
				}
				Template::set('list_eselon', $list_eselon);
			}
		}

		$list_status_tl = array(
			'ALL' => 'Pilih Semua',
			'0' => 'Draft',
			'1' => 'Diajukan Ke APIP',
			'2' => 'Verifikasi Oleh APIP',
			'3' => 'Dikembalikan Oleh APIP',
			'4' => 'Telah Ditetapkan Status TL',
			'5' => 'Proses Pengajuan Selesai',
		);
		Template::set('list_status_tl', $list_status_tl);

		$list_status_rekomendasi = array(
			'ALL' => 'Pilih Semua',
			'1' => 'Sesuai',
			'2' => 'Belum Sesuai',
			'3' => 'Belum Ditindaklanjuti',
			'4' => 'Tidak Dapat Ditindaklanjuti',
		);
		Template::set('list_status_rekomendasi', $list_status_rekomendasi);

		$result = $this->audit_internal_pemantauan_model->get_lhp($tahun_audit, $internal_tlhp_id, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
		Template::set('result', $result);

		Template::set('tahun_audit', $tahun_audit);
		Template::set('internal_tlhp_id', $internal_tlhp_id);
		Template::set('inspektorat_id', $inspektorat_id);
		Template::set('eselon_id', $eselon_id);
		Template::set('satker_id', $satker_id);
		Template::set('status_tl', $status_tl);
		Template::set('status', $status);
		Template::set('tanggal_tindaklanjut', $tanggal_tindaklanjut);
		Template::set('tanggal_awal', $tanggal_awal);
		Template::set('tanggal_akhir', $tanggal_akhir);
		Template::set('toolbar_title', 'Daftar LHP APIP');
		Template::render();
	}
}
