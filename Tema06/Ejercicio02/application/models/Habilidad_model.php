<?php
class Habilidad_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('Habilidad');
    }

    public function get_by_id($id) {
        return R::load('Habilidad', $id);
    }

    public function create($data) {

    }

    public function update($data) {
        
    }

    public function delete($id) {
        $habilidad = R::load('Habilidad', $id);
        return R::trash($habilidad);
    } 
}
?>