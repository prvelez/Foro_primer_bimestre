<?php
session_start(); // Iniciar la sesión

// Verificar si ya está logueado
if (isset($_SESSION['usuario_id'])) {
    header("Location: pagina_protegida.php"); // Si ya está logueado, redirigir a la página protegida
    exit;
}

// Generar un captcha simple (operación algebraica)
if (!isset($_SESSION['captcha_result'])) {
    // Generar dos números aleatorios entre 1 y 10
    $num1 = rand(1, 10);
    $num2 = rand(1, 10);

    // Guardar la respuesta correcta en la sesión
    $_SESSION['captcha_result'] = $num1 + $num2;
    // Guardar los números en la sesión para mostrarlos correctamente
    $_SESSION['captcha_num1'] = $num1;
    $_SESSION['captcha_num2'] = $num2;
} else {
    // Si ya hay un captcha guardado, solo asignamos los números de la operación actual
    $num1 = $_SESSION['captcha_num1'];
    $num2 = $_SESSION['captcha_num2'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];
    $captcha_input = $_POST['captcha']; // Resultado ingresado por el usuario en el captcha

    // Verificar captcha
    if ($captcha_input != $_SESSION['captcha_result']) {
        // Si el captcha es incorrecto, generar una nueva operación
        $error_message = "Captcha incorrecto. Intenta nuevamente.";
        // Generar una nueva operación si la respuesta es incorrecta
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $_SESSION['captcha_result'] = $num1 + $num2;
        $_SESSION['captcha_num1'] = $num1;
        $_SESSION['captcha_num2'] = $num2;
    } else {
        // Consultar si el correo existe en la base de datos
        include('db.php'); // Incluir la conexión a la base de datos
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$correo]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verificar si el usuario existe y si la contraseña es correcta
        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['usuario_id'] = $usuario['id']; // Guardar ID del usuario en la sesión
            $_SESSION['nombre'] = $usuario['nombre']; // Guardar nombre en la sesión
            header("Location: pagina_protegida.php"); // Redirigir a la página protegida
            exit; // Asegurarse de que no se ejecute más código
        } else {
            $error_message = "Correo o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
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

        .login-box {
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

        input[type="email"], input[type="password"], input[type="text"] {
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

        .register-link {
            margin-top: 15px;
            font-size: 16px;
            color: #007BFF;
        }

        .register-link a {
            text-decoration: none;
            color: #007BFF;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .captcha-container {
            margin-top: 10px;
            font-size: 16px;
        }

        .captcha-container input {
            width: 80px;
            padding: 10px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h2>Iniciar sesión</h2>
            
            <!-- Mensaje de error -->
            <?php if (isset($error_message)): ?>
                <div class="error"><?= $error_message ?></div>
            <?php endif; ?>

            <!-- Formulario de login -->
            <form method="POST">
                <!-- Los campos de entrada se mantienen vacíos -->
                <input type="email" name="correo" placeholder="Correo electrónico" required><br>
                <input type="password" name="contrasena" placeholder="Contraseña" required><br>

                <!-- Captcha matemático -->
                <div class="captcha-container">
                    <p>Resuelve: <?php echo $num1; ?> + <?php echo $num2; ?> = ?</p>
                    <input type="text" name="captcha" placeholder="Respuesta" required><br>
                </div>

                <button type="submit">Iniciar sesión</button>
            </form>

            <!-- Enlace de registro -->
            <div class="register-link">
                ¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a>
            </div>
        </div>
    </div>
</body>
</html>
