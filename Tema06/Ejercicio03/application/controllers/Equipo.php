<?php
class Equipo extends CI_Controller {
    function __construct() {
        parent::__construct();

        $this->load->model('Equipo_model');
    }

    function list() {
        $data['equipos'] = $this->Equipo_model->get_all();
        frame($this, 'equipo/list', $data);
    }

    function create_view() {
        frame($this, 'equipo/create');
    }

    function create() {
        $data = [
            'nombre' => $this->input->post('nombre')
        ];
        $this->Equipo_model->create($data);
        frame($this, 'home/landing');
    }
}
?>