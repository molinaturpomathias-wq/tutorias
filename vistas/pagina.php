<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asistencia a tutorías</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <div class="barra">
        <strong>IESTP Benjamín Franklin</strong>
        <?php if ($usuario): ?>
            <form method="post" class="cuenta">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <span><?= h($usuario['nombre']) ?></span>
                <button class="secundario" name="accion" value="salir">Salir</button>
            </form>
        <?php endif ?>
    </div>
</header>
<main>
    <h1>Asistencia a tutorías</h1>
    <?php if ($aviso): ?><p role="status"><?= h($aviso) ?></p><?php endif ?>

    <?php if (!$usuario): ?>
        <section class="ingreso">
            <h2>Iniciar sesión</h2>
            <form method="post">
                <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                <label>Cuenta<input name="cuenta" autocomplete="username" required></label>
                <label>Contraseña<input type="password" name="clave" autocomplete="current-password" required></label>
                <button name="accion" value="entrar">Ingresar</button>
            </form>
        </section>
    <?php elseif ($usuario['rol'] === 'tutor'): ?>
        <nav aria-label="Mis sesiones">
            <strong>Mis sesiones</strong>
            <?php foreach ($sesiones as $item): ?>
                <a href="?sesion=<?= rawurlencode($item['id']) ?>" <?= $item['id'] === $sesion ? 'aria-current="page"' : '' ?>>
                    <?= h($item['id'].' · '.$item['fecha']) ?>
                </a>
            <?php endforeach ?>
        </nav>
        <?php if ($actual): ?>
            <section class="resumen">
                <div>
                    <small><?= h($actual['id'].' · '.$actual['fecha']) ?></small>
                    <h2><?= h($actual['tema']) ?></h2>
                    <span class="estado <?= $actual['abierta'] ? 'activo' : '' ?>">Sesión <?= $actual['abierta'] ? 'abierta' : 'cerrada' ?></span>
                </div>
                <div class="balance">
                    <p class="total">Total de presentes: <strong><?= count($asistentes) ?></strong></p>
                    <small><?= count($lista) ?> habilitados · <?= count($lista) - count($asistentes) ?> sin marca</small>
                    <progress aria-label="Asistencia registrada" max="<?= max(1, count($lista)) ?>" value="<?= count($asistentes) ?>"></progress>
                </div>
            </section>
            <div class="paneles">
                <section>
                    <h2>Estudiantes habilitados</h2>
                    <?php if ($actual['abierta']): ?>
                        <form method="post">
                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                            <input type="hidden" name="sesion" value="<?= h($sesion) ?>">
                            <input type="hidden" name="accion" value="marcar">
                            <label for="codigo">Código de estudiante</label>
                            <div class="registro">
                                <input id="codigo" name="estudiante" placeholder="E-101" required maxlength="10">
                                <button>Marcar presente</button>
                            </div>
                        </form>
                    <?php endif ?>
                    <ul>
                        <?php foreach ($lista as $e): ?>
                            <li>
                                <span><strong><?= h($e['nombre']) ?></strong><small><?= h($e['id']) ?></small></span>
                                <div class="acciones-alumno">
                                    <span class="estado <?= $e['presente'] ? 'activo' : '' ?>"><?= $e['presente'] ? 'Presente' : 'Sin marca' ?></span>
                                    <?php if ($actual['abierta'] && !$e['presente']): ?>
                                        <form method="post">
                                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                                            <input type="hidden" name="sesion" value="<?= h($sesion) ?>">
                                            <input type="hidden" name="estudiante" value="<?= h($e['id']) ?>">
                                            <button name="accion" value="marcar" aria-label="Marcar presente a <?= h($e['nombre']) ?>">Marcar</button>
                                            <button class="secundario" onclick="return confirm('¿Retirar a este estudiante de esta tutoría?')" name="accion" value="retirar" aria-label="Retirar a <?= h($e['nombre']) ?>">Retirar</button>
                                        </form>
                                    <?php endif ?>
                                </div>
                            </li>
                        <?php endforeach ?>
                    </ul>
                    <?php if ($actual['abierta'] && $disponibles): ?>
                        <form method="post" class="incorporar">
                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                            <input type="hidden" name="sesion" value="<?= h($sesion) ?>">
                            <label for="alumno-disponible">Estudiante para añadir</label>
                            <div class="registro">
                                <select id="alumno-disponible" name="estudiante" required>
                                    <option value="">Selecciona un estudiante</option>
                                    <?php foreach ($disponibles as $e): ?>
                                        <option value="<?= h($e['id']) ?>"><?= h($e['nombre'].' · '.$e['id']) ?></option>
                                    <?php endforeach ?>
                                </select>
                                <button name="accion" value="anadir">Añadir</button>
                            </div>
                        </form>
                    <?php endif ?>
                    <?php if ($actual['abierta']): ?>
                        <form method="post" onsubmit="return confirm('¿Cerrar esta tutoría? Se conservará el listado final.')">
                            <input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
                            <input type="hidden" name="sesion" value="<?= h($sesion) ?>">
                            <button class="secundario" name="accion" value="cerrar">Cerrar tutoría</button>
                        </form>
                    <?php endif ?>
                </section>
                <section>
                    <h2>Listado de asistentes</h2>
                    <small><?= h($sesion.' · '.$actual['fecha']) ?></small>
                    <?php if (!$asistentes): ?><p>Aún no hay asistencias registradas.</p><?php endif ?>
                    <ul>
                        <?php foreach ($asistentes as $e): ?>
                            <li><strong><?= h($e['nombre']) ?></strong><small><?= h($e['id']) ?></small></li>
                        <?php endforeach ?>
                    </ul>
                </section>
            </div>
        <?php else: ?>
            <p>No hay una sesión disponible con ese código para tu cuenta.</p>
        <?php endif ?>
    <?php else: ?>
        <section>
            <h2>Mis registros</h2>
            <?php if (!$historial): ?><p>No tienes registros de tutoría.</p><?php endif ?>
            <ul>
                <?php foreach ($historial as $r): ?>
                    <li>
                        <span><strong><?= h($r['tema']) ?></strong><small><?= h($r['id'].' · '.$r['fecha']) ?></small></span>
                        <span class="estado <?= $r['presente'] ? 'activo' : '' ?>"><?= $r['presente'] ? 'Presente' : 'Sin marca' ?></span>
                    </li>
                <?php endforeach ?>
            </ul>
        </section>
    <?php endif ?>
</main>
</body>
</html>
