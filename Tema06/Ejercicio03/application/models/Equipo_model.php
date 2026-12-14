<?php
class Equipo_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    function get_all() {
        return R::findAll('equipo');
    }

    function exist_by_name($nombre) {
        return 0 < R::count('equipo', 'nombre = ?', [$nombre]);
    }

    function create($data) {
        $nombre = trim($data['nombre']);
        if($nombre === '' || $this->exist_by_name($nombre)) return false;
        $equipo = R::dispense('equipo');
        $equipo->nombre = $nombre;
        return R::store($equipo) > 0;
    }
}
?>