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
        if ($this->Equipo_model->create($data)) {
            prg('Equipo creado correctamente', 'equipo/list', 'success');
        } else {
            prg('No se pudo crear el quipo. Comprueba que el nombre no esté repetido.', 'equipo/create_view');
        }
    }
}
?>