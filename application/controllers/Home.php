<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'CI3 Dummy Application';
        $data['message'] = 'My first CodeIgniter 3 application!';

        $this->load->view('home', $data);
    }
}