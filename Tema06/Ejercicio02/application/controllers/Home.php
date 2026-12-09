<?php
class Home extends CI_Controller
{
    public function index()
    {
        $this->landing_page();
    }
    public function landing_page()
    {
        frame($this, 'home/landing');
    }
}
?>