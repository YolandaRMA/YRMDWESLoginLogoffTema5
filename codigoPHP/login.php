<?php
/**
 * @author: Yolanda Rodríguez Moreno
 * @since: 16/11/2026
 * Proyecto Login Logoff Tema 5.
 *
 * Esta página permite iniciar sesión en la aplicación.
 * Comprueba los datos introducidos, verifica el usuario y la contraseña
 * en la base de datos y si son correctos guarda sus datos en la sesión
 * para acceder a la parte privada de la aplicación.
 */
// Se inicia la sesión para poder guardar los datos del usuario
// que ha iniciado sesión y utilizarlos en las páginas privadas.
session_start();
// Si el usuario ya ha iniciado la sesión, se le redirige al acceso privado.
if (isset($_SESSION['userYRMDWESLoginLogoffTema5'])) {
    header("Location: inicioPrivado.php");
    exit;
}
// Se comprueba si se ha pulsado el botón Cancelar.
// Si se ha pulsado, se vuelve a la página de inicio pública.
if (isset($_REQUEST['cancelar'])) {
    header("Location: ../indexProyectoLoginLogoffTema5.php");
    exit();
}
// Se incluye el archivo que contiene los datos de conexión
// necesarios para establecer la conexión con la base de datos mediante PDO.
require_once '../config/configDB00.php';
// Se incluye la librería que contiene los métodos utilizados para validar los datos introducidos en el formulario.
require_once '../core/231018libreriaValidacion.php';
// Se preparan los textos del formulario según el idioma guardado en la cookie.
// Se consulta directamente $_COOKIE['cookieIdioma'] sin utilizar
// una variable auxiliar para almacenar el idioma.
// Si todavía no existe la cookie, se muestran los textos en español.
if (($_COOKIE['cookieIdioma'] ?? 'es') === 'pt') {
    $tituloPagina = "Início de sessão";
    $textoUsuario = "Utilizador:";
    $textoContrasena = "Palavra-passe:";
    $textoCancelar = "Cancelar";
    $textoEntrar = "Entrar";
    $textoErrorCredenciales = "Utilizador ou palavra-passe incorretos.";
    $textoErrorConexion = "Erro na base de dados.";
} else {
    $tituloPagina = "Inicio de sesión";
    $textoUsuario = "Usuario:";
    $textoContrasena = "Contraseña:";
    $textoCancelar = "Cancelar";
    $textoEntrar = "Entrar";
    $textoErrorCredenciales = "Usuario o contraseña incorrectos.";
    $textoErrorConexion = "Error en la base de datos.";
}
// Se inicializa la variable que indica si los datos del formulario son válidos.
$entradaOK = true;
// Se crea un array asociativo para guardar los mensajes de error
// correspondientes a cada uno de los campos del formulario.
// Se incluyen también los errores producidos durante la validación
// de las credenciales y el acceso a la base de datos.
$aErrores = [
    'usuario' => null,
    'contrasena' => null
];
// Se inicializa la variable que almacenará el código de usuario introducido.
// Así se puede conservar su contenido si se produce algún error.
$usuarioIntroducido = "";
// Se inicializa la variable que almacenará la contraseña introducida.
$contrasenaIntroducida = "";
// Se inicializa la variable que almacenará el registro del usuario.
$registroUsuario = null;
// Se inicializa la variable de conexión.
$miDB = null;
// Se comprueba si se ha enviado el formulario pulsando el botón Entrar.
if (isset($_REQUEST['login'])) {
    // Se recogen los datos del formulario mediante POST.
    // El operador ?? evita avisos si algún campo no está definido.
    $usuarioIntroducido = strtolower($_POST['usuario'] ?? '');
    $contrasenaIntroducida = $_POST['contrasena'] ?? '';
    // Se comprueba que el código de usuario sea alfabético,
    // tenga entre 4 y 8 caracteres y sea obligatorio.
    $aErrores['usuario'] = validacionFormularios::comprobarAlfabetico($usuarioIntroducido, 8, 4, 1);
    // Se comprueba que la contraseña sea alfanumérica,
    // tenga entre 4 y 16 caracteres y sea obligatoria.
    $aErrores['contrasena'] = validacionFormularios::comprobarAlfaNumerico($contrasenaIntroducida, 16, 4, 1);
    // Se comprueba que el código de usuario no contenga espacios en blanco.
    if (preg_match('/\s/', $usuarioIntroducido)) {
        $aErrores['usuario'] = "El usuario no puede contener espacios en blanco.";
    }
    // Se comprueba que la contraseña no contenga espacios en blanco.
    if (preg_match('/\s/', $contrasenaIntroducida)) {
        $aErrores['contrasena'] = "La contraseña no puede contener espacios en blanco.";
    }
    // Solamente se accede a la base de datos si los datos
    // introducidos en el formulario han superado las validaciones de formato.
    if ($aErrores['usuario'] == null && $aErrores['contrasena'] == null) {
        try {
            // Se establece la conexión con la base de datos mediante PDO.
            // HOST contiene la cadena DSN completa y USER y PASS
            // contienen las credenciales definidas en el archivo de configuración.
            $miDB = new PDO(HOST, USER, PASS);
            // Se prepara una consulta para comprobar si existe un usuario
            // cuyo código y contraseña coincidan con los datos introducidos.
            // SHA2 calcula el hash de la combinación del código de usuario
            // y la contraseña, igual que se hizo al insertar los usuarios.
            // En lugar de recuperar todos los campos mediante SELECT *,
            // se indican únicamente los campos que se necesitan en la aplicación.
            // Se utiliza AS para asignar un alias a cada columna de la consulta.
            // De esta forma, las claves del array asociativo no contienen
            // el prefijo T01_ y son más sencillas de utilizar en las demás páginas.
            // Los nombres originales de las columnas de la base de datos no se modifican.
            // No se recupera el hash de la contraseña, ya que solo se necesita
            // para comprobar las credenciales y no para almacenar los datos en la sesión.
            $sqlConsultaUsuario = <<<SQL
                SELECT
                    T01_CodUsuario AS codUsuario,
                    T01_DescUsuario AS descUsuario,
                    T01_NumConexiones AS numConexiones,
                    T01_FechaHoraUltimaConexion AS fechaHoraUltimaConexion,
                    T01_Perfil AS perfil,
                    T01_ImagenUsuario AS imagenUsuario
                FROM T01_Usuario
                WHERE T01_CodUsuario = :codigoUsuario
                AND T01_Password = SHA2(CONCAT(:codigoUsuarioHash, :contrasena), 256)
            SQL;
            // Se prepara la consulta SQL antes de ejecutarla.
            // Los parámetros permiten incorporar los datos del formulario
            // sin concatenarlos directamente en la sentencia SQL.
            $consultaUsuario = $miDB->prepare($sqlConsultaUsuario);
            // Se ejecuta la consulta sustituyendo cada parámetro por su valor.
            // Se utiliza el código de usuario junto con la contraseña
            // para calcular el mismo hash que está almacenado en la base de datos.
            $consultaUsuario->execute([
                ':codigoUsuario' => $usuarioIntroducido,
                ':codigoUsuarioHash' => $usuarioIntroducido,
                ':contrasena' => $contrasenaIntroducida
            ]);
            // Se obtiene el registro que cumple las condiciones de la consulta.
            // fetch() devuelve un array asociativo con los datos del usuario
            // o false si no existe ningún registro que coincida.
            // Al utilizar PDO::FETCH_ASSOC, las claves del array se corresponden
            // con los alias que se han definido previamente en la consulta SQL.
            $registroUsuario = $consultaUsuario->fetch(PDO::FETCH_ASSOC);
            // Se comprueba si se ha encontrado un usuario con esas credenciales.
            // Si no se encuentra ningún registro, se almacena el mensaje
            // correspondiente en el array de errores.
            if (!$registroUsuario) {
                $aErrores['contrasena'] = $textoErrorCredenciales;
            }
        } catch (PDOException $miExcepcionPDO) {
            // Si se produce un error durante la conexión o la consulta,
            // se almacena el mensaje correspondiente en el array de errores.
            $aErrores['contrasena'] = $textoErrorConexion;
        }
    }
    // Se recorren todos los mensajes de error del formulario una vez
    // finalizada la validación del formato y de las credenciales.
    // Si alguno contiene un mensaje, los datos no son válidos.
    foreach ($aErrores as $mensajeError) {
        if ($mensajeError != null) {
            $entradaOK = false;
        }
    }
} else {
    // Si todavía no se ha enviado el formulario,
    // no se realiza ninguna consulta a la base de datos.
    $entradaOK = false;
}
// Solamente se realiza el tratamiento de los datos si se han
// superado todas las validaciones y no existen errores.
if ($entradaOK) {
    try {
        // Se guarda la fecha de la última conexión anterior antes de actualizarla,
        // para poder mostrarla después en la página privada.
        // Se añade una nueva posición al propio array del usuario,
        // llamada fechaHoraUltimaConexionAnterior, en la que se conserva
        // la fecha recuperada de la base de datos antes de realizar el UPDATE.
        // Así se mantienen diferenciadas la conexión anterior y la actual
        // sin necesidad de crear otra variable de sesión independiente.
        $registroUsuario['fechaHoraUltimaConexionAnterior'] =
                $registroUsuario['fechaHoraUltimaConexion'];
        // Se guarda la fecha y hora de la conexión que se está realizando ahora.
        $fechaHoraConexionActual = date('Y-m-d H:i:s');
        // Se prepara una consulta para incrementar el número de conexiones
        // y actualizar la fecha y hora de la última conexión del usuario.
        // En esta consulta se mantienen los nombres originales de las columnas,
        // ya que los alias anteriores solo afectan al resultado del SELECT.
        $sqlActualizarUsuario = <<<SQL
            UPDATE T01_Usuario
            SET T01_NumConexiones = T01_NumConexiones + 1,
                T01_FechaHoraUltimaConexion = :fechaHoraConexionActual
            WHERE T01_CodUsuario = :codigoUsuario
        SQL;
        // Se prepara la consulta de actualización.
        $actualizarUsuario = $miDB->prepare($sqlActualizarUsuario);
        // Se ejecuta la actualización indicando el código del usuario
        // y la fecha y hora de la conexión actual.
        $actualizarUsuario->execute([
            ':codigoUsuario' => $usuarioIntroducido,
            ':fechaHoraConexionActual' => $fechaHoraConexionActual
        ]);
        // Se actualizan los datos del registro recuperado para que
        // la sesión contenga también el número y la fecha de conexión nuevos.
        // El array contiene todavía los datos obtenidos antes del UPDATE,
        // por lo que también se incrementa su número de conexiones.
        $registroUsuario['numConexiones']++;
        // Se guarda la fecha y hora de la conexión actual en el registro del usuario.
        // La fecha anterior no se pierde porque se ha conservado previamente
        // en la posición fechaHoraUltimaConexionAnterior del mismo array.
        $registroUsuario['fechaHoraUltimaConexion'] = $fechaHoraConexionActual;
        // No es necesario eliminar el hash de la contraseña del array,
        // ya que no se ha recuperado ese campo en la consulta SELECT.
        // Se regenera el identificador de sesión después de comprobar
        // que las credenciales son correctas, evitando reutilizar
        // el identificador que existía antes de iniciar sesión.
        session_regenerate_id(true);
        // Se guardan los datos del usuario en una variable de sesión.
        // $_SESSION permite conservar esta información entre páginas
        // mientras la sesión permanezca activa.
        // Se almacena el array completo, incluyendo la fecha de conexión
        // actual y la anterior. De esta forma, toda la información
        // relacionada con el usuario queda agrupada en una única
        // posición de $_SESSION y se evita duplicar variables.
        $_SESSION['userYRMDWESLoginLogoffTema5'] = $registroUsuario;
        // Se cierran las consultas y la conexión con la base de datos.
        unset($consultaUsuario, $actualizarUsuario, $miDB);
        // Si las credenciales son correctas, se redirige al usuario
        // a la página de acceso privado de la aplicación.
        header("Location: inicioPrivado.php");
        exit();
    } catch (PDOException $miExcepcionPDO) {
        // Si se produce un error durante la actualización de los datos,
        // se almacena el mensaje correspondiente en el array de errores.
        $aErrores['contrasena'] = $textoErrorConexion;
        $entradaOK = false;
    }
}
// Se liberan las consultas y la conexión con la base de datos
// cuando no se ha podido completar el inicio de sesión.
unset($consultaUsuario, $actualizarUsuario, $miDB);
?>
<!DOCTYPE html>
<html lang="<?php echo ($_COOKIE['cookieIdioma'] ?? 'es') === 'pt' ? 'pt' : 'es'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tituloPagina; ?></title>
    <link rel="stylesheet" href="../webroot/css/estilos.css">
</head>
<body>
    <header>
        <div class="cabecera-logo">
            <img src="../webroot/images/logoCandado.jpg" alt="Logo Login Logoff">
        </div>
        <div class="cabecera-titulos">
            <h1><?php echo $tituloPagina; ?></h1>
        </div>
    </header>
    <main>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <div class="campo">
                <label for="usuario"><?php echo $textoUsuario; ?></label>
                <input type="text" name="usuario" id="usuario" value="<?php echo htmlspecialchars($usuarioIntroducido); ?>">
                <?php
                // Se muestra el mensaje de validación del usuario
                // solamente cuando se ha producido algún error.
                if (!empty($aErrores['usuario'])) {
                    echo "<p class='error'>" . $aErrores['usuario'] . "</p>";
                }
                ?>
            </div>
            <div class="campo">
                <label for="contrasena"><?php echo $textoContrasena; ?></label>
                <input type="password" name="contrasena" id="contrasena">
                <?php
                // Se muestra el mensaje de validación de la contraseña
                // solamente cuando se ha producido algún error.
                // En este campo se muestran también los errores de credenciales
                // y los producidos durante el acceso a la base de datos.
                if (!empty($aErrores['contrasena'])) {
                    echo "<p class='error'>" . $aErrores['contrasena'] . "</p>";
                }
                ?>
            </div>
            <input type="submit" name="cancelar" id="cancelar"value="<?php echo $textoCancelar; ?>">
            <input type="submit" name="login" id="login"value="<?php echo $textoEntrar; ?>">
        </form>
    </main>
    <footer>
        <p><a href="../../YRMDWESProyectoDWES/indexProyectoDWES.php">Home</a></p>
        <div class="footer-text">
            <p>2026-27 IES Los Sauces. &copy; Todos los derechos reservados.
                <a href="../../index.html">Yolanda Rodríguez Moreno</a>
            </p>
            <time datetime="2026-12-14">Última actualización: 14 de Diciembre de 2026</time>
            <a class="icono" href="https://github.com/YolandaRMA/YRMDWESLoginLogoffTema5" target="_blank">
                <img src="../webroot/images/iconoGitHub.png" alt="">
            </a>
        </div>
    </footer>
</body>
</html>