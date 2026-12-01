<?php
class Aficion_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('aficion');
    }

    public function get_by_id($id) {
        return R::load('aficion', $id);
    }

    public function create($data) {
        $aficion = R::dispense('aficion');
        $aficion->nombre = $data['name'];
        return R::store($aficion);
    }

    public function update($data) {
        $aficion = R::load('aficion', $data['id']);
        $aficion->nombre = $data['name'];
        return R::store($aficion);
    }

    public function delete($id) {
        $aficion = R::load('aficion', $id);
        return R::trash($aficion);
    }
}
?>