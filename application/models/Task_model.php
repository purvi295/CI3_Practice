<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->ensure_table();
	}

	/**
	 * Auto-create the tasks table on first run so Docker deployments work out of the box.
	 */
	private function ensure_table()
	{
		$sql = "CREATE TABLE IF NOT EXISTS `tasks` (
			`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
			`title` VARCHAR(150) NOT NULL,
			`description` TEXT NULL,
			`status` ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
			`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
		$this->db->query($sql);
	}

	public function get_all()
	{
		return $this->db->order_by('id', 'DESC')->get('tasks')->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('tasks', array('id' => (int) $id))->row();
	}

	public function insert($data)
	{
		return $this->db->insert('tasks', $data);
	}

	public function update($id, $data)
	{
		return $this->db->where('id', (int) $id)->update('tasks', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', (int) $id)->delete('tasks');
	}
}
