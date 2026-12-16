<?php
class Resultado extends CI_Controller {
    function __construct() {
        parent::__construct();

        $this->load->model('Resultado_model');
        $this->load->model('Jornada_model');
        $this->load->model('Equipo_model');
    }

    function list() {
        $number = $this->input->get('numero');
        $jornada = $this->Jornada_model->get_by_numero($number);
        if($jornada == null) frame($this, 'home/index');
        $resultados = $this->Resultado_model->get_all_by_jornada($jornada);
        $data = [
            'jornada' => $jornada,
            'resultados' => $resultados
        ];
        frame($this, 'resultado/list', $data);
    }

    function create() {
        $data = [
            'jornadaId' => $this->input->post('jornadaId'),
            'equipoLocal' => $this->input->post('equipoLocal'),
            'equipoVisitante' => $this->input->post('equipoVisitante'),
            'golesLocal' => $this->input->post('golesLocal'),
            'golesVisitante' => $this->input->post_get('golesVisitante')
        ];
        if($this->Resultado_model->create($data)) {
            prg('Resultado creada correctamente', 'home/index', 'success');
        } else {
            prg('No se pudo crear el resultado, comprueba que todos los datos estén rellenos.', 'resultado/create_view');
        }
    }

    function create_view() {
        $data = [
            'jornadas' => $this->Jornada_model->get_all(),
            'equipos' => $this->Equipo_model->get_all()
        ];
        frame($this, 'resultado/create', $data);
    }
}
?>