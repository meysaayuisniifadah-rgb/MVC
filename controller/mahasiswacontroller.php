<?php

require_once "model/mahasiswa.php";

class mahasiswacontroller {
    public function index() {
        $model = new mahasiswa();
        $data = $model->getData();

        require_once "view/mahasiswa_view.php";
    }
}
?>