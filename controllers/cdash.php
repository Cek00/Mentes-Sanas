<?php
require_once("models/musu.php");
require_once("models/mpub.php");
require_once("models/mfor.php");

class cdashboard {

    public function getData() {

        $u = new musu();
        $p = new mpub();
        $f = new mfor();

        return [
            "totalUsuarios"=> $u->countAll(),
            "totalPublicaciones"=> $p->countAll(),
            "totalForos"=> $f->countAll(),
            "recientes"=> $p->getLast(5)
        ];
    }
}
