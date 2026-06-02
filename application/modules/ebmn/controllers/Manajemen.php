<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Manajemen extends Cms_Controller {

	var $module_path = '/ebmn';
	var $controller_path = '/manajemen';

	//--------------------------------------------------------------------

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('bmn_model', null, true);
		$this->load->model('bmn_aset_tik_model', null, true);
		$this->load->model('bmn_aset_non_tik_model', null, true);
		$this->load->model('bmn_aset_alat_angkutan_model', null, true);
		$this->load->model('bmn_peminjaman_model', null, true);
	}

	public function pesanan() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');
		$tabs = $this->input->get('tabs');

		$result = $this->bmn_model->get_data_pesanan($this->auth->user_id());
		Template::set('result', $result);

		$result_proses = $this->bmn_model->get_data_pesanan_proses($this->auth->user_id());
		Template::set('result_proses', $result_proses);

		$result_terima = $this->bmn_model->get_data_pesanan_terima($this->auth->user_id());
		Template::set('result_terima', $result_terima);

		$result_tolak = $this->bmn_model->get_data_pesanan_tolak($this->auth->user_id());
		Template::set('result_tolak', $result_tolak);

		$result_pengembalian = $this->bmn_model->get_data_pesanan_pengembalian($this->auth->user_id());
		Template::set('result_pengembalian', $result_pengembalian);

		$result_selesai = $this->bmn_model->get_data_pesanan_selesai($this->auth->user_id());
		Template::set('result_selesai', $result_selesai);

		$data_peminjam = $this->bmn_model->get_data_peminjam($this->auth->user_id());
		Template::set('data_peminjam', $data_peminjam);

		if ($this->input->post('ajukan')) 
		{
			$checklist            = $this->input->post('checklist');
			$jumlah_unit		  = COUNT($checklist);
			if ($jumlah_unit > 0) 
			{
				$pengkodean        = 'P-BMN';
				$nopeminjaman      = $this->bmn_model->ambilnomor($pengkodean);
				$no_peminjaman     = $nopeminjaman;
				$update_peminjaman = $no_peminjaman + 1;
				$kode_pengajuan    = $pengkodean.'-'.$no_peminjaman;
				$this->bmn_model->updatenomor($pengkodean, $update_peminjaman);

				for ($i=0; $i < $jumlah_unit; $i++) 
				{ 
					$data_pinjaman = $this->bmn_model->get_data_transaksi_peminjaman($checklist[$i]);
					if ($data_pinjaman) 
					{
						$param = array(
							'kode_pengajuan'        => $kode_pengajuan, 
							'pengajuan'             => 1, 
							'pengajuan_by'          => $this->auth->user_id(), 
							'pengajuan_on'          => date('Y-m-d H:i:s', time()), 
							'pengajuan_status'      => 1, 
							'modified_by'           => $this->auth->user_id(), 
							'modified_username'     => $this->auth->user_name(), 
							'modified_on'           => date('Y-m-d H:i:s', time()) 
						);
						$this->db->where("id", $data_pinjaman->id);
						$hasil = $this->db->update("z_bmn_peminjaman", $param);
					}
				}
				if ($hasil) 
				{
					Template::set_message('Unit berhasil diajukan', 'success');
					Template::redirect($this->module_path.$this->controller_path.'/pesanan/?tabs=proses');
				}
				else
				{
					Template::set_message('Unit gagal diajukan, silahkan hubungi administrator', 'error');
					Template::redirect($this->module_path.$this->controller_path.'/pesanan');
				}
			}
			else
			{
				Template::set_message('Silahkan checklist terlebih dahulu unit yang akan dipinjam', 'error');
				Template::redirect($this->module_path.$this->controller_path.'/pesanan');
			}
		}

		Template::set('tabs', $tabs);
		Template::set('toolbar_title','Pesanan Saya');
		Template::render('wide_simwas');
	}

	public function pesanan_content() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_proses() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_proses($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_terima() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_terima($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_tolak() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_tolak($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_pengembalian() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_pengembalian($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_content_selesai() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');

		$result = $this->bmn_model->get_data_pesanan_selesai($this->auth->user_id());
		Template::set('result', $result);

		Template::render();
	}

	public function pesanan_batal() 
	{
		$this->auth->restrict('Ebmn.Manajemen.Pesanan');
		$id     = base64_decode($this->uri->segment(4));

		$data['deleted']      	   = 1;
		$data['status_master']     = 0;
		$data['modified_by']       = $this->auth->user_id();
		$data['modified_username'] = $this->auth->user_name();
		$data['modified_on']       = date('Y-m-d H:i:s', time());
		$this->db->where("id", $id);
		$hasil = $this->db->update("z_bmn_peminjaman", $data);
		if ($hasil) 
		{
			$result['status']    = 'success';
			$result['msg']       = 'Unit pesanan telah berhasil dibatalkan';
		}
		else 
		{
			$result['status']    = 'error';
			$result['msg']       = '';
		}

		die(json_encode($result));
	}
}