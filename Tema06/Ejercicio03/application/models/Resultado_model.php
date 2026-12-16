<?php
class Resultado_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    function get_all_by_jornada($jornada) {
        $resultados = R::find('resultado', 'jornada_id = ?', [$jornada->id]);
        foreach ($resultados as $resultado) {
            $resultado->equipoLocal = R::load('equipo', $resultado->equipoLocal_id);
            $resultado->equipoVisitante = R::load('equipo', $resultado->equipoVisitante_id);
        }

        return $resultados;
    }

    function create($data) {
        $jornada = R::load('jornada', $data['jornadaId']);
        $equipoLocal = R::load('equipo', $data['equipoLocal']);
        $equipoVisitante = R::load('equipo', $data['equipoVisitante']);
        $resultado = R::dispense('resultado');
        $resultado->jornada = $jornada;
        $resultado->equipoLocal = $equipoLocal;
        $resultado->equipoVisitante = $equipoVisitante;
        $resultado->golesLocal = $data['golesLocal'];
        $resultado->golesVisitante = $data['golesVisitante'];
        return R::store($resultado) > 0;
    }
}
?>