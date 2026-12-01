<?php
class Pais_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('pais');
    }

    public function get_by_id($id) {
        return R::load('pais', $id);
    }

    public function create($data) {
        $pais = R::dispense('pais');
        $pais->nombre = $data['name'];
        return R::store($pais);
    }

    public function update($data) {
        
        $pais = R::load('pais', $data['id']);
        $pais->nombre = $data['name'];
        return R::store($pais);
    }

    public function delete($id) {
        return R::trash('pais', $id);
    }
}
?>