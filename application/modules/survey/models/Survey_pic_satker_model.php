<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Survey_pic_satker_model extends BF_Model
{
	protected $table_name 	= 'z_survey_pic_satker';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function get_detail($id)
	{
		$this->db->select('*');
		$this->db->from('z_survey_pic_satker');
		$this->db->where('id', $id);
		$this->db->where('deleted', 0);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_satker_name($satker_id)
	{
		$this->db->select('*');
		$this->db->from('z_manajemen_auditee');
		$this->db->where('id', $satker_id);
		$query = $this->db->get();
		return $query->row();
	}
}