<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pais extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Pais_model');
    }

    public function index() {
        $data['paises'] = $this->Pais_model->get_all();
        $this->load->view('pais/list', $data);
    }
}
?>