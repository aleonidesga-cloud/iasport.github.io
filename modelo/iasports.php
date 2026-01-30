<?php
class iasports {
    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "Ale", "Yogui123&", "iasportU");
        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    /* =======================
            USUARIOS
    ======================= */

    public function altaSocio($nombre, $usuario, $correo, $password, $edad, $sexo, $altura, $peso, $objetivo) {

        // Verificar duplicados
        $sqlCheck = "SELECT id FROM usuarios WHERE correo=? OR usuario=? LIMIT 1";
        $stmtCheck = $this->conn->prepare($sqlCheck);
        $stmtCheck->bind_param("ss", $correo, $usuario);
        $stmtCheck->execute();
        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {
            return false;
        }

        // Hash de contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Insertar usuario
        $sql = "INSERT INTO usuarios 
        (nombre, usuario, correo, password, edad, sexo, altura, peso, objetivo, fecha_registro)
        VALUES (?,?,?,?,?,?,?,?,?,NOW())";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssisdds",
            $nombre,
            $usuario,
            $correo,
            $passwordHash,
            $edad,
            $sexo,
            $altura,
            $peso,
            $objetivo
        );

        return $stmt->execute();
    }

    public function bajaSocio($id) {
        $sql = "DELETE FROM usuarios WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function modificarSocio($id, $nombre, $usuario, $correo, $edad, $sexo, $altura, $peso, $objetivo) {

        $sql = "UPDATE usuarios SET
                nombre=?, usuario=?, correo=?, edad=?, sexo=?, altura=?, peso=?, objetivo=?
                WHERE id=?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssisiisi",
            $nombre,
            $usuario,
            $correo,
            $edad,
            $sexo,
            $altura,
            $peso,
            $objetivo,
            $id
        );

        return $stmt->execute();
    }

    public function consultarSocio($id) {
        $sql = "SELECT id, nombre, usuario, correo, edad, sexo, altura, peso, objetivo, fecha_registro
                FROM usuarios WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            return null;
        }

        $stmt->bind_result(
            $id,
            $nombre,
            $usuario,
            $correo,
            $edad,
            $sexo,
            $altura,
            $peso,
            $objetivo,
            $fecha
        );
        $stmt->fetch();

        return compact(
            "id",
            "nombre",
            "usuario",
            "correo",
            "edad",
            "sexo",
            "altura",
            "peso",
            "objetivo",
            "fecha"
        );
    }

    /* =======================
              DIETAS
    ======================= */

    public function agregarDieta($nombre, $descripcion, $calorias) {
        $sql = "INSERT INTO dietas (nombre_dieta, descripcion, calorias_diarias)
                VALUES (?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $nombre, $descripcion, $calorias);
        return $stmt->execute();
    }

    public function obtenerDietas() {
        return $this->conn->query("SELECT * FROM dietas");
    }

    /* =======================
            EJERCICIOS
    ======================= */

    public function agregarEjercicio($nombre, $descripcion, $categoria, $calorias, $duracion) {
        $sql = "INSERT INTO ejercicios
                (nombre, descripcion, categoria, calorias_quemadas, duracion_min)
                VALUES (?,?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $nombre, $descripcion, $categoria, $calorias, $duracion);
        return $stmt->execute();
    }

    public function obtenerEjercicios() {
        return $this->conn->query("SELECT * FROM ejercicios");
    }

    /* =======================
              PROGRESO
    ======================= */

    public function registrarProgreso($usuario_id, $peso, $imc, $grasa, $cintura) {
        $sql = "INSERT INTO progreso
                (usuario_id, peso, imc, grasa_corporal, medida_cintura)
                VALUES (?,?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idddd", $usuario_id, $peso, $imc, $grasa, $cintura);
        return $stmt->execute();
    }

    public function obtenerProgreso($usuario_id) {
        $sql = "SELECT id, usuario_id, peso, imc, grasa_corporal, medida_cintura, fecha_registro
                FROM progreso WHERE usuario_id=? ORDER BY fecha_registro DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $stmt->store_result();

        $stmt->bind_result(
            $id,
            $uid,
            $peso,
            $imc,
            $grasa,
            $cintura,
            $fecha
        );

        $data = [];
        while ($stmt->fetch()) {
            $data[] = compact(
                "id",
                "uid",
                "peso",
                "imc",
                "grasa",
                "cintura",
                "fecha"
            );
        }
        return $data;
    }

    /* =======================
            MEMBRESÍAS
    ======================= */

    public function agregarMembresia($tipo, $precio, $duracion) {
        $sql = "INSERT INTO membresias
                (tipo, precio, fecha_inicio, fecha_fin, estado)
                VALUES (?, ?, CURDATE(),
                DATE_ADD(CURDATE(), INTERVAL ? DAY), 'activa')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdi", $tipo, $precio, $duracion);
        return $stmt->execute();
    }

    public function obtenerMembresias() {
        return $this->conn->query("SELECT * FROM membresias");
    }
}
?>
