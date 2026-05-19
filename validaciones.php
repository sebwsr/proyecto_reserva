<?php
require 'database.php';

session_start();

$error=null;
$productos = null;
function isTextFieldValid($value) {
    return preg_match('/^[\p{L} ]+$/u', $value);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = ($_POST['nombre'] );
    $apellidos = ($_POST['apellidos']);
    $email = ($_POST['email'] );
    $productos = ($_POST['productos'] );

    if (empty($nombre)  || empty($apellidos) || empty($email) || empty($productos)) {
        $error = 'Todos los campos son obligatorios.';
    }elseif (!isTextFieldValid($nombre) || !isTextFieldValid($apellidos)) {
        $error = 'El nombre y los apellidos deben ser solo texto y no contener números.';
    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido.';
    }elseif ($productos < 1 || $productos >=3) {
        $error = 'El número de productos debe ser entre 1 y 5.';
    }else{
        $checkEmail = $conn->prepare("SELECT COUNT(*) FROM reservas WHERE correo = :correo");
        $checkEmail->bindParam(":correo", $email);
        $checkEmail->execute();
        if ($checkEmail->fetchColumn() > 0) {
            $error = 'El correo electrónico ya está registrado.';
        } else {
            $statement = $conn->prepare("INSERT INTO  reservas (nombre, apellidos, correo, numero_productos_reservados) VALUES (:nombre, :apellidos, :correo, :numero_productos_reservados)");
            $statement->bindParam(":nombre", $nombre);
            $statement->bindParam(":apellidos", $apellidos);
            $statement->bindParam(":correo", $email);
            $statement->bindParam(":numero_productos_reservados", $productos);
            $statement->execute();
            header("Location: confirmacion.php");
            exit();
        }
    }
}
