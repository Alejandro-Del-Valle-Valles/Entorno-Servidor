<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Persona extends CI_Controller {

    public function __construct() {
        parent::__construct();

        $this->load->model('Persona_model');
        $this->load->model('Aficion_model');
        $this->load->model('Pais_model');
    }

    public function index() {
        $data = [
            'personas' => $this->Persona_model->get_all()
        ];

        frame($this, 'persona/index', $data);
    }

    public function create_update_view($id = null) {
        $data = [
            'id' => $id,
            'aficiones' => $this->Aficion_model->get_all(),
            'paises' => $this->Pais_model->get_all()
        ];

        frame($this, 'persona/create_update', $data);
    }

    public function create() {
        $data = [
            'nombre' => $this->input->post('name'),
            'apellido' => $this->input->post('surname'),
            'tlf' => $this->input->post('tlf'),
            'idVive' => $this->input->post('liveId'),
            'idNace' => $this->input->post('bornId'),
            'idGustos' => $this->input->post('likesId'),
            'idOdios' => $this->input->post('dislikesId'),
        ];
        $this->Persona_model->create($data);
        $this->index();
    }

    public function update() {
        $data = [
            'id' => $this->input->post('id'),
            'nombre' => $this->input->post('name'),
            'apellido' => $this->input->post('surname'),
            'tlf' => $this->input->post('tlf'),
            'idVive' => $this->input->post('liveId'),
            'idNace' => $this->input->post('bornId'),
            'idGustos' => $this->input->post('likesId'),
            'idOdios' => $this->input->post('dislikesId'),
        ];
        $this->Persona_model->update($data);
        $this->index();
    }

    public function delete() {
        $id = $this->input->post('id');
        $this->Persona_model->delete($id);
        $this->index();
    }
}
?>