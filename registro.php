<?php
session_start();
include "conexion.php";

if(isset($_POST['registrar'])){
    $nombre = trim($_POST['nombre']);
    $correo = $_POST['correo'];
    $celular = trim($_POST['celular']);
    $cedula = trim($_POST['cedula']);
    $clave = $_POST['clave'];
    $confirmar = $_POST['confirmar'];
    $altura = $_POST['altura'];
    $peso = $_POST['peso'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];

    // Validaciones del lado del servidor
    if(preg_match('/[0-9]/', $nombre)){
        $error = "El nombre no puede contener números";
    } elseif(!empty($cedula) && !is_numeric($cedula)){
        $error = "La cédula solo puede contener números";
    } elseif(!empty($celular) && !is_numeric($celular)){
        $error = "El celular solo puede contener números";
    } elseif(!empty($peso) && !is_numeric($peso)){
        $error = "El peso solo puede contener números";
    } elseif(!empty($altura) && !is_numeric($altura)){
        $error = "La altura solo puede contener números";
    } elseif($clave !== $confirmar){
        $error = "Las contraseñas no coinciden";
    } else {
        $clave_hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, celular, cedula, clave, altura, peso, edad, sexo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssddis", $nombre, $correo, $celular, $cedula, $clave_hash, $altura, $peso, $edad, $sexo);
        if($stmt->execute()){
            header("Location: inicio.php");
            exit;
        } else {
            $error = "Error al registrar";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>FitLife Planner - Registro</title>
<link rel="stylesheet" href="css/estilos.css">
<script>
function validarFormulario(event) {
    const nombre = document.querySelector('input[name="nombre"]').value;
    const cedula = document.querySelector('input[name="cedula"]').value;
    const celular = document.querySelector('input[name="celular"]').value;
    const peso = document.querySelector('input[name="peso"]').value;
    const altura = document.querySelector('input[name="altura"]').value;
    
    // Validar que el nombre no contenga números
    if(/[0-9]/.test(nombre)){
        alert("El nombre no puede contener números");
        event.preventDefault();
        return false;
    }
    
    // Validar que cédula solo contenga números
    if(cedula && !/^\d+$/.test(cedula)){
        alert("La cédula solo puede contener números");
        event.preventDefault();
        return false;
    }
    
    // Validar que celular solo contenga números
    if(celular && !/^\d+$/.test(celular)){
        alert("El celular solo puede contener números");
        event.preventDefault();
        return false;
    }
    
    return true;
}

function soloNumeros(event) {
    const charCode = event.which ? event.which : event.keyCode;
    // Permitir: backspace, delete, tab, escape, enter, punto decimal
    if (charCode == 46 || charCode == 8 || charCode == 9 || charCode == 27 || charCode == 13 ||
        // Permitir: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
        (charCode == 65 && event.ctrlKey === true) ||
        (charCode == 67 && event.ctrlKey === true) ||
        (charCode == 86 && event.ctrlKey === true) ||
        (charCode == 88 && event.ctrlKey === true)) {
        return;
    }
    // Asegurar que es un número
    if (charCode < 48 || charCode > 57) {
        event.preventDefault();
    }
}

function soloLetras(event) {
    const charCode = event.which ? event.which : event.keyCode;
    // Permitir: backspace, delete, tab, escape, enter, espacio
    if (charCode == 32 || charCode == 8 || charCode == 9 || charCode == 27 || charCode == 13 ||
        // Permitir: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
        (charCode == 65 && event.ctrlKey === true) ||
        (charCode == 67 && event.ctrlKey === true) ||
        (charCode == 86 && event.ctrlKey === true) ||
        (charCode == 88 && event.ctrlKey === true)) {
        return;
    }
    // Asegurar que es una letra (a-z, A-Z) o caracteres especiales del español
    if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122)) {
        event.preventDefault();
    }
}
</script>
</head>
<body>

<div class="login-box">
    <h2>FitLife Planner</h2>
    <h3>Registro</h3>

    <form method="POST" onsubmit="return validarFormulario(event)">
        <input type="text" name="nombre" placeholder="Nombre completo" onkeypress="soloLetras(event)" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="text" name="celular" placeholder="Celular" onkeypress="soloNumeros(event)">
        <input type="text" name="cedula" placeholder="Cédula" onkeypress="soloNumeros(event)" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <input type="password" name="confirmar" placeholder="Confirmar contraseña" required>
        <input type="number" step="0.01" name="altura" placeholder="Altura (m)">
        <input type="number" step="0.01" name="peso" placeholder="Peso (kg)">
        <input type="number" name="edad" placeholder="Edad" required>
        <select name="sexo" required>
            <option value="">Seleccionar Sexo</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
        </select>
        <button type="submit" name="registrar">Registrar</button>
    </form>

    <a class="link" href="inicio.php">¿Ya tienes cuenta? Inicia sesión</a>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
</div>

</body>
</html>
