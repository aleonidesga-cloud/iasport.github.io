<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("../modelo/iasports.php");

$bd = new iasports();

$nombre   = trim($_POST['nombre']);
$usuario  = trim($_POST['usuario']);
$correo   = trim($_POST['correo']);
$password_plain = $_POST['password'];
$confirmar = $_POST['confirmar'];
$edad     = intval($_POST['edad']);
$sexo     = $_POST['sexo'];
$altura   = floatval($_POST['altura']);
$peso     = floatval($_POST['peso']);
$objetivo = $_POST['objetivo'];

/* ======================
   VALIDACIONES
====================== */

// 1️⃣ Contraseñas iguales
if ($password_plain !== $confirmar) {
    echo "<script>
        alert('Las contraseñas no coinciden');
        history.back();
    </script>";
    exit;
}

// 2️⃣ Formato seguro de contraseña
$regex = "/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[#\$%&@!]).{8,}$/";

if (!preg_match($regex, $password_plain)) {
    echo "<script>
        alert(
            'La contraseña debe tener:\n' +
            '- Mínimo 8 caracteres\n' +
            '- Al menos 1 mayúscula\n' +
            '- Letras minúsculas\n' +
            '- Números\n' +
            '- Un carácter especial (# $ % & @ !)'
        );
        history.back();
    </script>";
    exit;
}

/* ======================
   REGISTRO
====================== */

$registrado = $bd->altaSocio(
    $nombre,
    $usuario,
    $correo,
    $password_plain, // se hashea en el modelo
    $edad,
    $sexo,
    $altura,
    $peso,
    $objetivo
);

if ($registrado) {
    echo "<script>
        alert('Registro exitoso. Ya puedes iniciar sesión');
    </script>";
} else {
    echo "<script>
        alert('El usuario o correo ya existe');
        history.back();
    </script>";
}
