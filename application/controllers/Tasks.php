<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Task_model');
		$this->load->helper(array('url', 'form'));
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['tasks'] = $this->Task_model->get_all();
		$this->load->view('tasks/index', $data);
	}

	public function create()
	{
		$this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[150]');

		if ($this->form_validation->run() === FALSE)
		{
			$data['task'] = NULL;
			$data['action'] = site_url('tasks/create');
			$this->load->view('tasks/form', $data);
			return;
		}

		$this->Task_model->insert(array(
			'title'       => $this->input->post('title', TRUE),
			'description' => $this->input->post('description', TRUE),
			'status'      => $this->input->post('status', TRUE) === 'completed' ? 'completed' : 'pending',
		));

		redirect('tasks');
	}

	public function edit($id = NULL)
	{
		$task = $this->Task_model->get_by_id($id);
		if ( ! $task)
		{
			show_404();
		}

		$this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[150]');

		if ($this->form_validation->run() === FALSE)
		{
			$data['task'] = $task;
			$data['action'] = site_url('tasks/edit/' . $task->id);
			$this->load->view('tasks/form', $data);
			return;
		}

		$this->Task_model->update($task->id, array(
			'title'       => $this->input->post('title', TRUE),
			'description' => $this->input->post('description', TRUE),
			'status'      => $this->input->post('status', TRUE) === 'completed' ? 'completed' : 'pending',
		));

		redirect('tasks');
	}

	public function delete($id = NULL)
	{
		$this->Task_model->delete($id);
		redirect('tasks');
	}
}
