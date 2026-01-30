<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include("../modelo/iasports.php");

$bd = new iasports();

$usuarioIngresado = trim($_POST['usuario']);
$passwordIngresado = $_POST['password'];

$sql = "SELECT id, nombre, usuario, password FROM usuarios WHERE usuario=? OR correo=? LIMIT 1";
$stmt = $bd->conn->prepare($sql);
$stmt->bind_param("ss", $usuarioIngresado, $usuarioIngresado);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "
    <script>
        alert('Usuario o correo no encontrado.');
        window.location.href = '../index.html';
    </script>
    ";
    exit;
}

$stmt->bind_result($id, $nombre, $usuario, $passwordHash);
$stmt->fetch();

if (password_verify($passwordIngresado, $passwordHash)) {
    $_SESSION['id'] = $id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['usuario'] = $usuario;
    header("Location: ../IaSports.html");
    exit;
} else {
    echo "
    <script>
        alert('Usuario o contraseña incorrecto.');
        window.location.href = '../index.html';
    </script>
    ";
    exit;
}
?>
