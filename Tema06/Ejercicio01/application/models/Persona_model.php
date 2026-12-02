<?php
class Persona_model extends CI_Model {
    public function __construct() {
        parent::__construct();

        $this->load->library('Rb');
    }

    public function get_all() {
        return R::findAll('persona');
    }

    public function get_by_id($id) {
        return R::load('persona', $id);
    }

    public function create($data) {
        $persona = R::dispense('persona');
        $vive = R::load('pais', $data['idVive']);
        $nace = R::load('pais', $data['idNace']) ;
        $gustos = $data['idGustos'];
        $odios = $data['idOdios'];

        $persona->nombre = $data['nombre'];
        $persona->apellido = $data['apellido'];
        $persona->tlf = $data['tlf'];
        $persona->vive = $vive;
        $persona->nace = $nace;

        $persona->ownGustoList = [];
        foreach($gustos as $gustoId) {
            $aficion = R::load('aficion', $gustoId);
            $gusto = R::dispense('gusto');
            $gusto->aficion = $aficion;
            $gusto->persona = $persona;
            R::store($gusto);;
        }

        $persona->ownOdioList = [];
        foreach($odios as $odioId) {
            $aficion = R::load('aficion', $odioId);
            $odio = R::dispense('odio');
            $odio->aficion = $aficion;
            $odio->persona = $persona;
            R::store($odio);;
        }

        return R::store($persona);
    }

    public function update($data) {
        $persona = R::load('persona', $data['id']);
        $vive = R::load('pais', $data['idVive']);
        $nace = R::load('pais', $data['idNace']) ;
        $gustos = $data['idGustos'];
        $odios = $data['idOdios'];

        $persona->nombre = $data['nombre'];
        $persona->apellido = $data['apellido'];
        $persona->tlf = $data['tlf'];
        $persona->vive = $vive;
        $persona->nace = $nace;

        $persona->ownGustoList = [];
        foreach($gustos as $gustoId) {
            $aficion = R::load('aficion', $gustoId);
            $gusto = R::dispense('gusto');
            $gusto->aficion = $aficion;
            $gusto->persona = $persona;
            R::store($gusto);;
        }

        $persona->ownOdioList = [];
        foreach($odios as $odioId) {
            $aficion = R::load('aficion', $odioId);
            $odio = R::dispense('odio');
            $odio->aficion = $aficion;
            $odio->persona = $persona;
            R::store($odio);;
        }

        return R::store($persona);
    }

    public function delete($id) {
        $persona = R::load('persona', $id);
        return R::trash($persona );
    }
}
?>