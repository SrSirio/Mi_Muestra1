<?php

require_once "../config/Database.php";
require_once "../controllers/AlumnoController.php";

$db = new DataBase();
$con = $db->conectar();

$controller =
new AlumnoController($con);

$controller->guardar(
    $_POST['nombre'],
    $_POST['carrera']
);

echo "ok";