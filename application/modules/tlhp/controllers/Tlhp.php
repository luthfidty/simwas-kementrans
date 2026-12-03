<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tlhp extends Cms_Controller {

	var $module_path = '/tlhp';
	var $controller_path = '/tlhp';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('audit_internal_tlhp_model', null, true);
		$this->load->model('audit_eksternal_model', null, true);
	}

	public function index()
	{
		Template::set('toolbar_title', 'Portal TLRHP');
		Template::set('bpk_url', site_url('tlhp/tlhp/bpk'));
		Template::set('bpkp_url', site_url('tlhp/tlhp/bpkp'));
		Template::set('internal_url', site_url('tlhp/tlhp/internal'));
		Template::set_view('tlhp/portal');
		Template::render('wide_simwas');
	}

	public function bpk()
	{
		if ($this->auth->role_id() == 11 || $this->auth->role_id() == 14 || $this->auth->role_id() == 27 || $this->auth->role_id() == 36)
		{
			Template::redirect($this->module_path.'/dashboard/eselon1');
		}
		else if ($this->auth->role_id() == 12)
		{
			Template::redirect($this->module_path.'/dashboard/obrik');
		}
		else if ($this->auth->role_id() == 4 || $this->auth->role_id() == 6 || $this->auth->role_id() == 8)
		{
			Template::redirect($this->module_path.'/dashboard/inspektorat');
		}
		else if ($this->auth->role_id() == 31)
		{
			Template::redirect($this->module_path.'/dashboard/bpk');
		}
		else if ($this->auth->role_id() == 33)
		{
			//dumas
			Template::redirect($this->module_path.'/report_dumas/dashboard');
		}
		else if ($this->auth->role_id() == 19)
		{
			//PIC TLHP
			Template::redirect($this->module_path.'/laporan/lhp_pemantauan_eksternal');
		}
		else
		{
			Template::redirect($this->module_path.'/dashboard/sekretariat');
		}
	}

	public function internal()
	{
		$this->_render_maintenance(
			'TLRHP Internal',
			'Inspektorat I & Inspektorat II',
			'Modul Tindak Lanjut Rekomendasi Hasil Pengawasan Internal (Inspektorat I dan Inspektorat II) sedang dalam tahap pengembangan dan penyiapan basis data.'
		);
	}

	public function bpkp()
	{
		$this->_render_maintenance(
			'TLRHP Eksternal — BPKP',
			'Badan Pengawasan Keuangan dan Pembangunan',
			'Modul Tindak Lanjut Rekomendasi Hasil Pengawasan Eksternal BPKP sedang dalam tahap pengembangan. Saat ini layanan TLRHP Eksternal yang aktif digunakan adalah BPK.'
		);
	}

	private function _render_maintenance($judul, $subjudul, $pesan)
	{
		Template::set('toolbar_title', $judul . ' - Under Maintenance');
		Template::set('mt_judul', $judul);
		Template::set('mt_subjudul', $subjudul);
		Template::set('mt_pesan', $pesan);
		Template::set_view('tlhp/maintenance');
		Template::render();
	}

	public function view() 
	{
		$this->auth->restrict('Tlhp.Tlhp.Index');

		if ($this->input->post('cari')) 
		{
			$tahun = $this->input->post('tahun');
		}
		else
		{
			$tahun = date('Y');
		}

		$this->db->select("COUNT(a.id) as jumlah_rekomendasi, a.satker_id, b.nama as satker", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b","a.satker_id = b.id");
		$this->db->join("z_audit_eksternal c","a.eksternal_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("c.tahun_audit", $tahun);
		}
		$this->db->group_by("a.satker_id");
		$this->db->order_by("jumlah_rekomendasi","DESC");
		$this->db->order_by("a.status","ASC");
		$this->db->limit(5);
		$rekomendasi_satker = $this->db->get()->result();
		Template::set('rekomendasi_satker', $rekomendasi_satker);

		$this->db->select("COUNT(a.id) as jumlah_rekomendasi, a.esselon_id, b.nama as eselon, b.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b","a.esselon_id = b.id");
		$this->db->join("z_audit_eksternal c","a.eksternal_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("c.tahun_audit", $tahun);
		}
		$this->db->group_by("a.esselon_id");
		$this->db->order_by("jumlah_rekomendasi","DESC");
		$this->db->order_by("a.status","ASC");
		$this->db->limit(5);
		$rekomendasi_eselon = $this->db->get()->result();
		Template::set('rekomendasi_eselon', $rekomendasi_eselon);

		$this->db->select("SUM(a.nilai) as nilai_rekomendasi, a.esselon_id, b.nama as eselon, b.kode as eselon_kode", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b","a.esselon_id = b.id");
		$this->db->join("z_audit_eksternal c","a.eksternal_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("c.tahun_audit", $tahun);
		}
		$this->db->group_by("a.esselon_id");
		$this->db->order_by("nilai_rekomendasi","ASC");
		$rekomendasi_eselon_nilai = $this->db->get()->result();
		Template::set('rekomendasi_eselon_nilai', $rekomendasi_eselon_nilai);

		$this->db->select("a.*, SUM(a.nilai) as nilai_rekomendasi", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$this->db->group_by("a.status");
		$rekomendasi_nilai_pie = $this->db->get()->result();
		Template::set('rekomendasi_nilai_pie', $rekomendasi_nilai_pie);

		$this->db->select("COUNT(*) as jumlah", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("a.status", 0);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$rekomendasi_belum_tl = $this->db->get()->row();
		Template::set('rekomendasi_belum_tl', $rekomendasi_belum_tl);

		$this->db->select("COUNT(*) as jumlah", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("a.status", 1);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$rekomendasi_progress = $this->db->get()->row();
		Template::set('rekomendasi_progress', $rekomendasi_progress);

		$this->db->select("COUNT(*) as jumlah", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("a.status", 2);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$rekomendasi_belum_sesuai = $this->db->get()->row();
		Template::set('rekomendasi_belum_sesuai', $rekomendasi_belum_sesuai);

		$this->db->select("COUNT(*) as jumlah", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("a.status", 3);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$rekomendasi_tidak_tl = $this->db->get()->row();
		Template::set('rekomendasi_tidak_tl', $rekomendasi_tidak_tl);

		$this->db->select("COUNT(*) as jumlah", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		$this->db->where("a.status", 4);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$rekomendasi_sesuai = $this->db->get()->row();
		Template::set('rekomendasi_sesuai', $rekomendasi_sesuai);

		$this->db->select("a.*, SUM(a.nilai) as nilai_temuan", false);
		$this->db->from("z_audit_eksternal_temuan a");
		$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("b.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("b.tahun_audit", $tahun);
		}
		$this->db->group_by("a.id");
		$this->db->order_by("nilai_temuan","DESC");
		$this->db->limit(5);
		$temuan_all = $this->db->get()->result();
		Template::set('temuan_all', $temuan_all);

		$this->db->select("a.*, SUM(a.nilai) as nilai_temuan, b.kode as eselon", false);
		$this->db->from("z_audit_eksternal_satker_rekomendasi a");
		$this->db->join("z_manajemen_auditee b","a.esselon_id = b.id");
		$this->db->join("z_audit_eksternal c","a.eksternal_id = c.id","LEFT");
		$this->db->where("a.deleted", 0);
		$this->db->where("c.deleted", 0);
		if ($tahun != '') 
		{
			$this->db->where("c.tahun_audit", $tahun);
		}
		$this->db->group_by("a.esselon_id");
		$this->db->order_by("nilai_temuan","DESC");
		$this->db->limit(6);
		$temuan_all_eselon = $this->db->get()->result();
		Template::set('temuan_all_eselon', $temuan_all_eselon);

		Template::set('tahun', $tahun);
		Template::set('toolbar_title','Dashboard TLHP');
		Template::render('wide_simwas');
	}

	public function dashboard_eselon1() 
	{
		$this->auth->restrict('Tlhp.Tlhp.Index');

		$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, b.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users',$users);

		$eselon_id = $users->eselon_id;
		Template::set('eselon_id',$eselon_id);
		//Dashboard Internal
		$jumlah_all = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('ESELON1','ALL',$eselon_id);
		$jumlah_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('ESELON1',1,$eselon_id);
		$jumlah_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('ESELON1',2,$eselon_id);
		$jumlah_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('ESELON1',3,$eselon_id);
		$jumlah_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('ESELON1',4,$eselon_id);

		$report_lhp = $this->audit_internal_tlhp_model->get_lhp_rekomendasi('ESELON1',$eselon_id);
		$report_nilai = $this->audit_internal_tlhp_model->get_nilai_rekomendasi('ESELON1',$eselon_id);
		Template::set('report_lhp', $report_lhp);
		Template::set('report_nilai', $report_nilai);

		$persentase_jumlah_status1 = round(($jumlah_status1 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status2 = round(($jumlah_status2 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status3 = round(($jumlah_status3 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status4 = round(($jumlah_status4 / $jumlah_all) * 100, 2);

		Template::set('jumlah_all',$jumlah_all);
		Template::set('jumlah_status1',$jumlah_status1);
		Template::set('jumlah_status2',$jumlah_status2);
		Template::set('jumlah_status3',$jumlah_status3);
		Template::set('jumlah_status4',$jumlah_status4);
		Template::set('persentase_jumlah_status1',$persentase_jumlah_status1);
		Template::set('persentase_jumlah_status2',$persentase_jumlah_status2);
		Template::set('persentase_jumlah_status3',$persentase_jumlah_status3);
		Template::set('persentase_jumlah_status4',$persentase_jumlah_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1','ALL',$eselon_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1',4,$eselon_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1',2,$eselon_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1',1,$eselon_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('ESELON1',3,$eselon_id);

		Template::set('nilai_eksternal_all',$nilai_eksternal_all);
		Template::set('nilai_eksternal_status1',$nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2',$nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3',$nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4',$nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1','ALL',$eselon_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1',4,$eselon_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1',2,$eselon_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1',1,$eselon_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('ESELON1',3,$eselon_id);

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

		$report_lhp_eksternal = $this->audit_eksternal_model->get_lhp_rekomendasi('ESELON1',$eselon_id);
		Template::set('report_lhp_eksternal', $report_lhp_eksternal);

		$tindaklanjut_eksternal_approval = $this->audit_eksternal_model->get_tindaklanjut(3,$eselon_id);
		Template::set('tindaklanjut_eksternal_approval', $tindaklanjut_eksternal_approval);

		Template::set('toolbar_title','Dashboard Unit Eselon I');
		Template::set_view('dashboard/eselon1');
		Template::render('wide_simwas');
	}

	public function dashboard_obrik() 
	{
		$this->auth->restrict('Tlhp.Tlhp.Index');

		$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, b.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users',$users);

		$satker_id = $users->satker_id;
		Template::set('satker_id',$satker_id);
		//Dashboard Internal
		$jumlah_all = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK','ALL',$satker_id);
		$jumlah_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',1,$satker_id);
		$jumlah_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',2,$satker_id);
		$jumlah_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',3,$satker_id);
		$jumlah_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('OBRIK',4,$satker_id);

		$report_lhp = $this->audit_internal_tlhp_model->get_lhp_rekomendasi('OBRIK',$satker_id);
		$report_nilai = $this->audit_internal_tlhp_model->get_nilai_rekomendasi('OBRIK',$satker_id);
		Template::set('report_lhp', $report_lhp);
		Template::set('report_nilai', $report_nilai);

		$persentase_jumlah_status1 = round(($jumlah_status1 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status2 = round(($jumlah_status2 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status3 = round(($jumlah_status3 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status4 = round(($jumlah_status4 / $jumlah_all) * 100, 2);

		$tindaklanjut_approval = $this->audit_internal_tlhp_model->get_tindaklanjut(2,$satker_id);
		Template::set('tindaklanjut_approval', $tindaklanjut_approval);

		$tindaklanjut_pending = $this->audit_internal_tlhp_model->get_tindaklanjut(1,$satker_id);
		Template::set('tindaklanjut_pending', $tindaklanjut_pending);

		$tindaklanjut_draft = $this->audit_internal_tlhp_model->get_tindaklanjut(0,$satker_id);
		Template::set('tindaklanjut_draft', $tindaklanjut_draft);

		Template::set('jumlah_all',$jumlah_all);
		Template::set('jumlah_status1',$jumlah_status1);
		Template::set('jumlah_status2',$jumlah_status2);
		Template::set('jumlah_status3',$jumlah_status3);
		Template::set('jumlah_status4',$jumlah_status4);
		Template::set('persentase_jumlah_status1',$persentase_jumlah_status1);
		Template::set('persentase_jumlah_status2',$persentase_jumlah_status2);
		Template::set('persentase_jumlah_status3',$persentase_jumlah_status3);
		Template::set('persentase_jumlah_status4',$persentase_jumlah_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK','ALL',$satker_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK',4,$satker_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK',2,$satker_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK',1,$satker_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('OBRIK',3,$satker_id);

		Template::set('nilai_eksternal_all',$nilai_eksternal_all);
		Template::set('nilai_eksternal_status1',$nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2',$nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3',$nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4',$nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK','ALL',$satker_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK',4,$satker_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK',2,$satker_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK',1,$satker_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('OBRIK',3,$satker_id);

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

		$toolbar_title = 'Dashboard Unit Obrik';
		Template::set('toolbar_title',$toolbar_title);
		Template::set_view('dashboard/obrik');
		Template::render('wide_simwas');
	}

	public function dashboard_inspektorat() 
	{
		$this->auth->restrict('Tlhp.Tlhp.Index');

		$this->db->select("a.auditee_id as satker_id, b.esselon_id as eselon_id, a.inspektorat_id", false);
		$this->db->from("z_manajemen_auditor a");
		$this->db->join("z_manajemen_auditee b","a.auditee_id = b.id","LEFT");
		$this->db->where("a.users_id", $this->auth->user_id());
		$users = $this->db->get()->row();
		Template::set('users',$users);

		$inspektorat_id = $users->inspektorat_id;
		Template::set('inspektorat_id',$inspektorat_id);
		//Dashboard Internal
		$jumlah_all = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR','ALL',$inspektorat_id);
		$jumlah_status1 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',1,$inspektorat_id);
		$jumlah_status2 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',2,$inspektorat_id);
		$jumlah_status3 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',3,$inspektorat_id);
		$jumlah_status4 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi('IR',4,$inspektorat_id);

		$report_lhp = $this->audit_internal_tlhp_model->get_lhp_rekomendasi('IR',$inspektorat_id);
		$report_nilai = $this->audit_internal_tlhp_model->get_nilai_rekomendasi('IR',$inspektorat_id);
		Template::set('report_lhp', $report_lhp);
		Template::set('report_nilai', $report_nilai);

		$persentase_jumlah_status1 = round(($jumlah_status1 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status2 = round(($jumlah_status2 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status3 = round(($jumlah_status3 / $jumlah_all) * 100, 2);
		$persentase_jumlah_status4 = round(($jumlah_status4 / $jumlah_all) * 100, 2);
		Template::set('jumlah_all',$jumlah_all);
		Template::set('jumlah_status1',$jumlah_status1);
		Template::set('jumlah_status2',$jumlah_status2);
		Template::set('jumlah_status3',$jumlah_status3);
		Template::set('jumlah_status4',$jumlah_status4);
		Template::set('persentase_jumlah_status1',$persentase_jumlah_status1);
		Template::set('persentase_jumlah_status2',$persentase_jumlah_status2);
		Template::set('persentase_jumlah_status3',$persentase_jumlah_status3);
		Template::set('persentase_jumlah_status4',$persentase_jumlah_status4);

		//Dashboard Eksternal
		$nilai_eksternal_all = $this->audit_eksternal_model->get_nilai_rekomendasi('IR','ALL',$inspektorat_id);
		$nilai_eksternal_status1 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR',4,$inspektorat_id);
		$nilai_eksternal_status2 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR',2,$inspektorat_id);
		$nilai_eksternal_status3 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR',1,$inspektorat_id);
		$nilai_eksternal_status4 = $this->audit_eksternal_model->get_nilai_rekomendasi('IR',3,$inspektorat_id);

		Template::set('nilai_eksternal_all',$nilai_eksternal_all);
		Template::set('nilai_eksternal_status1',$nilai_eksternal_status1);
		Template::set('nilai_eksternal_status2',$nilai_eksternal_status2);
		Template::set('nilai_eksternal_status3',$nilai_eksternal_status3);
		Template::set('nilai_eksternal_status4',$nilai_eksternal_status4);

		$jumlah_eksternal_all = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR','ALL',$inspektorat_id);
		$jumlah_eksternal_status1 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR',4,$inspektorat_id);
		$jumlah_eksternal_status2 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR',2,$inspektorat_id);
		$jumlah_eksternal_status3 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR',1,$inspektorat_id);
		$jumlah_eksternal_status4 = $this->audit_eksternal_model->get_jumlah_rekomendasi('IR',3,$inspektorat_id);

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

		$toolbar_title = 'Dashboard Inspektorat';
		Template::set('toolbar_title',$toolbar_title);
		Template::set_view('dashboard/inspektorat');
		Template::render('wide_simwas');
	}
}