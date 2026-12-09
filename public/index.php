<?php
session_start();
require __DIR__ . '/../src/tutorias.php';
function h($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
function campo(array $datos, string $clave): string
{
    return is_string($datos[$clave] ?? null) ? trim($datos[$clave]) : '';
}
$config = __DIR__ . '/../config/local.php';
$cfg = require (is_file($config) ? $config : __DIR__ . '/../config/ejemplo.php');
try {
    $db = new PDO($cfg['dsn'], $cfg['usuario'], $cfg['clave'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    http_response_code(503);
    exit('No se pudo conectar. Revisa MySQL, la importación SQL y config/local.php.');
}
$_SESSION['token'] ??= bin2hex(random_bytes(24));
$usuario = $_SESSION['usuario'] ?? null;
$sesion = campo($_GET, 'sesion');
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = campo($_POST, 'accion');
    $sesion = campo($_POST, 'sesion');
    try {
        if (!hash_equals($_SESSION['token'], campo($_POST, 'token'))) {
            throw new DomainException('Actualiza la página y vuelve a intentar.');
        }
        if ($accion === 'entrar') {
            $fila = consultar($db, 'SELECT * FROM usuario WHERE cuenta = ?', [campo($_POST, 'cuenta')])->fetch();
            if (!$fila || !password_verify(campo($_POST, 'clave'), $fila['clave'])) {
                throw new DomainException('Revisa tu cuenta y contraseña.');
            }
            session_regenerate_id(true);
            unset($fila['clave']);
            $_SESSION['usuario'] = $fila;
            $_SESSION['token'] = bin2hex(random_bytes(24));
        } elseif ($accion === 'salir') {
            $_SESSION = [];
            session_regenerate_id(true);
        } else {
            if (($usuario['rol'] ?? '') !== 'tutor') {
                throw new DomainException('Esta operación requiere una cuenta de tutor.');
            }
            $_SESSION['aviso'] = actualizarSesion($db, $usuario['id'], $sesion, $accion, campo($_POST, 'estudiante'));
        }
    } catch (DomainException $e) {
        $_SESSION['aviso'] = $e->getMessage();
    }
    header('Location: index.php' . ($sesion !== '' ? '?sesion=' . rawurlencode($sesion) : ''), true, 303);
    exit;
}
if (($usuario['rol'] ?? '') === 'tutor') {
    $sesiones = consultar($db, 'SELECT * FROM sesion_tutoria WHERE tutor_id = ? ORDER BY fecha DESC, id', [$usuario['id']])->fetchAll();
    $sesion = $sesion ?: ($sesiones[0]['id'] ?? '');
    $actual = null;
    foreach ($sesiones as $item) {
        if ($item['id'] === $sesion) {
            $actual = $item;
        }
    }
    if ($actual) {
        $lista = consultar($db, 'SELECT e.id, u.nombre, p.presente FROM participacion p JOIN estudiante e ON e.id = p.estudiante_id JOIN usuario u ON u.id = e.usuario_id WHERE p.sesion_id = ? ORDER BY e.id', [$sesion])->fetchAll();
        $asistentes = array_filter($lista, fn($e) => $e['presente']);
        if ($actual['abierta']) {
            $disponibles = consultar($db, 'SELECT e.id, u.nombre FROM estudiante e JOIN usuario u ON u.id = e.usuario_id WHERE NOT EXISTS (SELECT 1 FROM participacion p WHERE p.sesion_id = ? AND p.estudiante_id = e.id) ORDER BY u.nombre, e.id', [$sesion])->fetchAll();
        }
    }
} elseif ($usuario) {
    $historial = consultar($db, 'SELECT s.id, s.tema, s.fecha, p.presente FROM participacion p JOIN sesion_tutoria s ON s.id = p.sesion_id JOIN estudiante e ON e.id = p.estudiante_id WHERE e.usuario_id = ? ORDER BY s.fecha DESC', [$usuario['id']])->fetchAll();
}
require __DIR__ . '/../vistas/pagina.php';
