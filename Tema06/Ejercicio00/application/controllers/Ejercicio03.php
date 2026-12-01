<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ejercicio03 extends CI_Controller {
    public function index() {
        $this->load->model('Ejercicio03_model');
        $data['links'] = $this->Ejercicio03_model->getLinks();
        $this->load->view('Ejercicio03/index', $data);
    }
}
?>