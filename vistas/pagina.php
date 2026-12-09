<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Asistencia a tutorías</title><link rel="stylesheet" href="estilos.css"></head><body>
<header><div><strong>IESTP Benjamín Franklin</strong><span>Tutorías académicas</span></div>
<?php if ($usuario): ?><form method="post"><input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>"><span><?= h($usuario['nombre']) ?></span> <button name="accion" value="salir">Salir</button></form><?php endif ?></header>
<main><h1>Asistencia a tutorías</h1>
<?php if ($aviso): ?><p role="status"><?= h($aviso) ?></p><?php endif ?>
<?php if (!$usuario): ?>
<section class="ingreso"><h2>Ingresar</h2><form method="post"><input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
<label>Cuenta<input name="cuenta" autocomplete="username" required></label>
<label>Contraseña<input type="password" name="clave" autocomplete="current-password" required></label>
<button name="accion" value="entrar">Ingresar</button></form></section>
<?php elseif ($usuario['rol'] === 'tutor'): ?>
<section><h2>Mis sesiones</h2><nav><?php foreach ($sesiones as $item): ?><a href="?sesion=<?= rawurlencode($item['id']) ?>"><?= h($item['id']) ?> · <?= h($item['fecha']) ?></a><?php endforeach ?></nav></section>
<?php if ($actual): ?>
<section><small><?= h($actual['id']) ?> · <?= h($actual['fecha']) ?></small><h2><?= h($actual['tema']) ?></h2>
<p>Sesión <strong><?= $actual['abierta'] ? 'abierta' : 'cerrada' ?></strong></p><h3>Estudiantes habilitados</h3>
<ul><?php foreach ($lista as $e): ?><li><?= h($e['id'].' · '.$e['nombre']) ?> <b><?= $e['presente'] ? 'Presente' : 'Sin marca' ?></b></li><?php endforeach ?></ul>
<?php if ($actual['abierta']): ?><form method="post"><input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>"><input type="hidden" name="sesion" value="<?= h($sesion) ?>">
<label>Código de estudiante<input name="estudiante" placeholder="E-101" required></label><button name="accion" value="marcar">Marcar presente</button></form><?php endif ?></section>
<section><h2>Listado de asistentes</h2><small><?= h($sesion.' · '.$actual['fecha']) ?></small><p>Total de presentes: <strong><?= count($asistentes) ?></strong></p>
<?php if (!$asistentes): ?><p>Aún no hay asistencias registradas.</p><?php else: ?><ul><?php foreach ($asistentes as $e): ?><li><?= h($e['id'].' · '.$e['nombre']) ?></li><?php endforeach ?></ul><?php endif ?>
<?php if ($actual['abierta']): ?><form method="post" onsubmit="return confirm('¿Cerrar esta tutoría? Se conservará el listado final.')"><input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>"><input type="hidden" name="sesion" value="<?= h($sesion) ?>"><button class="sec" name="accion" value="cerrar">Cerrar tutoría</button></form><?php endif ?></section>
<?php else: ?><p>No hay una sesión disponible con ese código para tu cuenta.</p><?php endif ?>
<?php else: ?><section><h2>Mis registros</h2><?php if (!$historial): ?><p>No tienes registros de tutoría.</p><?php endif ?>
<ul><?php foreach ($historial as $r): ?><li><span><?= h($r['id'].' · '.$r['fecha'].' · '.$r['tema']) ?></span> <b><?= $r['presente'] ? 'Presente' : 'Sin marca' ?></b></li><?php endforeach ?></ul></section><?php endif ?>
</main></body></html>
