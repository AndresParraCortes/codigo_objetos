<?php
session_start();
include "conexion.php";

if(isset($_POST['registrar'])){
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $celular = trim($_POST['celular']);
    $cedula = trim($_POST['cedula']);
    $clave = $_POST['clave'];
    $confirmar = $_POST['confirmar'];
    $altura = $_POST['altura'];
    $peso = $_POST['peso'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];

    // Validaciones del servidor
    $errores = [];

    // Validar que el nombre no contenga números
    if(preg_match('/[0-9]/', $nombre)){
        $errores[] = "El nombre no puede contener números";
    }

    // Validar que la cédula solo contenga números
    if(!empty($cedula) && !preg_match('/^[0-9]+$/', $cedula)){
        $errores[] = "La cédula solo puede contener números";
    }

    // Validar que el celular solo contenga números
    if(!empty($celular) && !preg_match('/^[0-9]+$/', $celular)){
        $errores[] = "El celular solo puede contener números";
    }

    // Validar que altura y peso sean numéricos
    if(!empty($altura) && !is_numeric($altura)){
        $errores[] = "La altura debe ser un valor numérico";
    }

    if(!empty($peso) && !is_numeric($peso)){
        $errores[] = "El peso debe ser un valor numérico";
    }

    // Validar que las contraseñas coincidan
    if($clave !== $confirmar){
        $errores[] = "Las contraseñas no coinciden";
    }

    if(empty($errores)){
        $clave_hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, celular, cedula, clave, altura, peso, edad, sexo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssddis", $nombre, $correo, $celular, $cedula, $clave_hash, $altura, $peso, $edad, $sexo);
        if($stmt->execute()){
            header("Location: inicio.php");
            exit;
        } else {
            $errores[] = "Error al registrar";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>FitLife Planner - Registro</title>
<link rel="stylesheet" href="css/estilos.css">
<style>
    .error {
        color: #ff4444;
        background-color: #ffeeee;
        padding: 10px;
        border-radius: 5px;
        margin: 10px 0;
        font-size: 14px;
    }
    .error-list {
        list-style: none;
        padding: 0;
        margin: 5px 0;
    }
    .error-list li {
        margin: 5px 0;
    }
</style>
</head>
<body>

<div class="login-box">
    <h2>FitLife Planner</h2>
    <h3>Registro</h3>

    <form method="POST" id="registroForm">
        <input type="text" name="nombre" id="nombre" placeholder="Nombre completo" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="text" name="celular" id="celular" placeholder="Celular" pattern="[0-9]*" title="Solo se permiten números">
        <input type="text" name="cedula" id="cedula" placeholder="Cédula" pattern="[0-9]+" title="Solo se permiten números" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>
        <input type="number" step="0.01" name="altura" id="altura" placeholder="Altura (m)" min="0">
        <input type="number" step="0.01" name="peso" id="peso" placeholder="Peso (kg)" min="0">
        <input type="number" name="edad" placeholder="Edad" min="1" max="120" required>
        <select name="sexo" required>
            <option value="">Seleccionar Sexo</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>
        <button type="submit" name="registrar">Registrar</button>
    </form>

    <a class="link" href="inicio.php">¿Ya tienes cuenta? Inicia sesión</a>

    <?php 
    if(isset($errores) && !empty($errores)) {
        echo "<div class='error'>";
        echo "<ul class='error-list'>";
        foreach($errores as $error) {
            echo "<li>• $error</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
    ?>
</div>

<script>
// Validación en tiempo real del lado del cliente
document.addEventListener('DOMContentLoaded', function() {
    const nombre = document.getElementById('nombre');
    const cedula = document.getElementById('cedula');
    const celular = document.getElementById('celular');
    const altura = document.getElementById('altura');
    const peso = document.getElementById('peso');

    // Validar que el nombre no contenga números
    nombre.addEventListener('input', function(e) {
        this.value = this.value.replace(/[0-9]/g, '');
    });

    // Validar que la cédula solo contenga números
    cedula.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Validar que el celular solo contenga números
    celular.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Validar que altura solo acepte números y punto decimal
    altura.addEventListener('keypress', function(e) {
        const char = String.fromCharCode(e.which);
        if(!/[0-9.]/.test(char)) {
            e.preventDefault();
        }
    });

    // Validar que peso solo acepte números y punto decimal
    peso.addEventListener('keypress', function(e) {
        const char = String.fromCharCode(e.which);
        if(!/[0-9.]/.test(char)) {
            e.preventDefault();
        }
    });

    // Validación adicional al enviar el formulario
    document.getElementById('registroForm').addEventListener('submit', function(e) {
        let errores = [];

        // Validar nombre sin números
        if(/[0-9]/.test(nombre.value)) {
            errores.push('El nombre no puede contener números');
        }

        // Validar cédula solo números
        if(cedula.value && !/^[0-9]+$/.test(cedula.value)) {
            errores.push('La cédula solo puede contener números');
        }

        // Validar celular solo números
        if(celular.value && !/^[0-9]+$/.test(celular.value)) {
            errores.push('El celular solo puede contener números');
        }

        if(errores.length > 0) {
            e.preventDefault();
            alert(errores.join('\n'));
        }
    });
});
</script>

</body>
</html>
