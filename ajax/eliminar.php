<<?php

require_once "../config/Database.php";
require_once "../controlllers/AlumnoController.php";

$db = new DataBase();
$con = $db->conectar();

$controller =
new AlumnoController($con);

$controller->eliminar($con);

$controller->eliminar(
    $_POST['id']
);

echo "ok";