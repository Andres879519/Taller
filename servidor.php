<?php
// Validaciones en el servidor

$errores = [];

// Validar nombre
if (empty($_POST['nombre'])) {
    $errores[] = "El nombre es obligatorio.";
} elseif (strlen($_POST['nombre']) > 20) {
    $errores[] = "El nombre no puede superar los 20 caracteres.";
}

// Validar correo
if (empty($_POST['correo'])) {
    $errores[] = "El correo es obligatorio.";
} elseif (!filter_var($_POST['correo'], FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del correo no es válido.";
}

// Validar tipo de problema
if (empty($_POST['problema'])) {
    $errores[] = "Debe seleccionar un tipo de problema.";
}

// Validar descripción
if (empty($_POST['descripcion'])) {
    $errores[] = "La descripción es obligatoria.";
} elseif (strlen($_POST['descripcion']) > 200) {
    $errores[] = "La descripción no puede superar los 200 caracteres.";
}

// Mostrar resultados
if (count($errores) > 0) {
    echo "<h3>Errores encontrados:</h3><ul>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul><a href='index.html'>Volver</a>";
} else {
    echo "<h3>Solicitud de soporte recibida correctamente</h3>";
    echo "<p><strong>Nombre:</strong> " . htmlspecialchars($_POST['nombre']) . "</p>";
    echo "<p><strong>Correo:</strong> " . htmlspecialchars($_POST['correo']) . "</p>";
    echo "<p><strong>Problema:</strong> " . htmlspecialchars($_POST['problema']) . "</p>";
    echo "<p><strong>Descripción:</strong> " . htmlspecialchars($_POST['descripcion']) . "</p>";
}
?>
