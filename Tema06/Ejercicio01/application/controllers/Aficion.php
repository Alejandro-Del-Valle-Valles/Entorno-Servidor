<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Aficion extends CI_Controller {

public function __construct() {
        parent::__construct();

        $this->load->model('Aficion_model');
    }

    public function index() {
        $data['aficiones'] = $this->Aficion_model->get_all();
        frame($this, 'aficion/index', $data);
    }

    public function create_update_view($id = null) {
        $data = [
            'id' => $id
        ];

        frame($this, 'aficion/create_update', $data);
    }

    public function create() {
        $data = [
            'name' => $this->input->post('name')
        ];

        $this->Aficion_model->create($data);
        $this->index();
    }

    public function update() {
        $data = [
            'id' => $this->input->post('id'),
            'name' => $this->input->post('name')
        ];

        $this->Aficion_model->update($data);
        $this->index();
    }

    public function delete() {
        $id = $this->input->post('id');
        $this->Aficion_model->delete($id);
        $this->index();
    }
}
?>