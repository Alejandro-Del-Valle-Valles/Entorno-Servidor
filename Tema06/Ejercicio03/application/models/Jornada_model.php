<?php
class Jornada_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    function get_all() {
        return R::findAll('jornada');
    }

    function get_by_numero($number) {
        return R::findOne('jornada', 'numero = ?', [$number]);
    }

    function create($data) {
        $numero = $data['numero'];
        if(R::count('jornada', 'numero = ?', [$numero]) > 0) return false;
        $jornada = R::dispense('jornada');
        $jornada->numero = $numero;
        $jornada->fechaInicio = $data['fechaInicio'];
        $jornada->fechaFin = $data['fechaFin'];
        return R::store($jornada) > 0;
    }
}
?>