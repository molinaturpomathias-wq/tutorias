<?php
function consultar(PDO $db, string $sql, array $valores = []): PDOStatement
{
    $consulta = $db->prepare($sql);
    $consulta->execute($valores);
    return $consulta;
}

function actualizarSesion(PDO $db, int $tutor, string $sesion, string $accion, string $codigo): string
{
    $db->beginTransaction();
    try {
        // Bloquea esta sesión hasta terminar, incluso si el tutor abre dos pestañas.
        $fila = consultar($db, 'SELECT abierta FROM sesion_tutoria WHERE id = ? AND tutor_id = ? FOR UPDATE', [$sesion, $tutor])->fetch();
        if (!$fila) {
            throw new DomainException('Solo el tutor a cargo puede modificar esta sesión.');
        }
        if (!$fila['abierta']) {
            throw new DomainException('La sesión está cerrada.');
        }
        if ($accion === 'cerrar') {
            consultar($db, 'UPDATE sesion_tutoria SET abierta = 0 WHERE id = ?', [$sesion]);
            $mensaje = 'Sesión cerrada. Puedes consultar la lista final.';
        } elseif ($accion === 'anadir') {
            $alumno = consultar($db, 'SELECT id FROM estudiante WHERE id = ?', [$codigo])->fetch();
            if (!$alumno) {
                throw new DomainException('El estudiante no existe.');
            }
            $fila = consultar($db, 'SELECT presente FROM participacion WHERE sesion_id = ? AND estudiante_id = ?', [$sesion, $codigo])->fetch();
            if ($fila) {
                throw new DomainException('El estudiante ya está en la lista.');
            }
            consultar($db, 'INSERT INTO participacion (sesion_id, estudiante_id, presente) VALUES (?, ?, 0)', [$sesion, $codigo]);
            $mensaje = 'Estudiante añadido a la tutoría.';
        } elseif ($accion === 'retirar') {
            $borrado = consultar($db, 'DELETE FROM participacion WHERE sesion_id = ? AND estudiante_id = ? AND presente = 0', [$sesion, $codigo]);
            if (!$borrado->rowCount()) {
                throw new DomainException('Solo se puede retirar a un estudiante sin marca de esta lista.');
            }
            $mensaje = 'Estudiante retirado de la tutoría.';
        } elseif ($accion === 'marcar') {
            $fila = consultar($db, 'SELECT presente FROM participacion WHERE sesion_id = ? AND estudiante_id = ?', [$sesion, $codigo])->fetch();
            if (!$fila) {
                throw new DomainException('El estudiante no está habilitado en esta sesión.');
            }
            if ($fila['presente']) {
                throw new DomainException('El estudiante ya estaba registrado.');
            }
            consultar($db, 'UPDATE participacion SET presente = 1 WHERE sesion_id = ? AND estudiante_id = ?', [$sesion, $codigo]);
            $mensaje = 'Asistencia registrada.';
        } else {
            throw new DomainException('Acción desconocida.');
        }
        $db->commit();
        return $mensaje;
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}
