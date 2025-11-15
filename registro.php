<?php
// Iniciar la sesión
session_start();

// Conexión a la base de datos
include('db.php');

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $id = $_POST['id']; // Número de cédula (id del usuario)
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena']; // Confirmación de contraseña

    // Validar que las contraseñas coincidan
    if ($contrasena != $confirmar_contrasena) {
        $error_message = "Las contraseñas no coinciden.";
    } else {
        // Hashear la contraseña antes de guardarla
        $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);

        // Verificar si el número de cédula ya está registrado
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $usuario_existente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario_existente) {
            $error_message = "Este número de cédula ya está registrado.";
        } else {
            // Verificar si el correo ya está registrado
            $sql = "SELECT * FROM usuarios WHERE correo = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$correo]);
            $usuario_existente_correo = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario_existente_correo) {
                $error_message = "Este correo electrónico ya está registrado.";
            } else {
                // Insertar el nuevo usuario en la base de datos
                $sql = "INSERT INTO usuarios (id, nombre, correo, contrasena) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id, $nombre, $correo, $hashed_password]);

                // Redirigir a la página de login
                header("Location: login.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #1A1A1A; /* Fondo oscuro elegante */
            margin: 0;
            padding: 0;
            height: 100vh;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            text-align: center;
        }

        .register-box {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 400px;
            border: 1px solid #ddd;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #333333;
            font-weight: bold;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .login-link {
            margin-top: 15px;
            font-size: 16px;
            color: #007BFF;
        }

        .login-link a {
            text-decoration: none;
            color: #007BFF;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-box">
            <h2>Registro de Usuario</h2>

            <!-- Mensaje de error -->
            <?php if (isset($error_message)): ?>
                <div class="error"><?= $error_message ?></div>
            <?php endif; ?>

            <!-- Formulario de registro -->
            <form method="POST">
                <input type="text" name="id" placeholder="Número de cédula" required><br> <!-- Campo para el id -->
                <input type="text" name="nombre" placeholder="Nombre completo" required><br>
                <input type="email" name="correo" placeholder="Correo electrónico" required><br>
                <input type="password" name="contrasena" placeholder="Contraseña" required><br>
                <input type="password" name="confirmar_contrasena" placeholder="Confirmar contraseña" required><br>

                <button type="submit">Registrarse</button>
            </form>

            <!-- Enlace de login -->
            <div class="login-link">
                ¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</body>
</html>

