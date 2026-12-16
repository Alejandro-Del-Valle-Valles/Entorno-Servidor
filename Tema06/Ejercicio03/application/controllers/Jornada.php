<?php
class Jornada extends CI_Controller {
    function __construct() {
        parent::__construct();

        $this->load->model('Jornada_model');
    }

    function list() {
        $data = [
            'jornadas' => $this->Jornada_model->get_all()
        ];
        frame($this, 'jornada/list', $data);
    }

    function create() {
        $data = [
            'numero' => $this->input->post('numero'),
            'fechaInicio' => $this->input->post('fechaInicio'),
            'fechaFin' => $this->input->post('fechaFin'),
        ];
        if ($this->Jornada_model->create($data)) {
            prg('Jornada creada correctamente', 'jornada/list', 'success');
        } else {
            prg('No se pudo crear la jornada. Comprueba que el número no esté repetido.', 'jornada/create_view');
        }
    }

    function create_view() {
        frame($this, 'jornada/create');
    }
}
?>