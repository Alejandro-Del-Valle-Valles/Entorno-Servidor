<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pais extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Pais_model');
    }

    public function index() {
        $data['paises'] = $this->Pais_model->get_all();
        frame($this, 'pais/index', $data);
    }

    public function create_update_view($id = null) {
        $data = [
            'id' => $id
        ];

        frame($this, 'pais/create_update', $data);
    }

    public function create() {
        $data = [
            'name' => $this->input->post('name')
        ];

        $this->Pais_model->create($data);
        $this->index();
    }

    public function update() {
        $data = [
            'id' => $this->input->post('id'),
            'name' => $this->input->post('name')
        ];

        $this->Pais_model->update($data);
        $this->index();
    }

    public function delete() {
        $id = $this->input->post('id');
        $this->Pais_model->delete($id);
        $this->index();
    }
}
?>