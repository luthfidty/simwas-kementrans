<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Audit_tsi_lampiran_model extends BF_Model
{
	/** @var string Name of the users table. */
	protected $table_name 	= 'z_audit_tsi_lampiran';
	protected $set_created	= false;
	protected $set_modified	= false;
	
	public function __construct()
	{
		parent::__construct();
	}

	public function count_by_kategori($kategori)
    {
        return $this->db
            ->where('kategori', $kategori)
            ->where('deleted', 0)
            ->count_all_results($this->table_name);
    }
}
