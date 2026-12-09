# Pruebas del Caso 07
Versión del código probada en todas las filas: commit `dd33c37`. Se usó Chromium con PHP 8.4 y MariaDB 11.8. Las salidas enlazadas contienen el texto de la pantalla y la consulta posterior de la base. Las cuentas y los nombres son ficticios. Para repetir la secuencia, comienza con los datos iniciales de los dos archivos SQL.

| RF y cuenta | Pasos | Resultado esperado | Resultado observado y estado posterior |
|---|---|---|---|
| RF1/RF3 · marco | Ingresar y abrir TU-18 del 08/12/2026. | Ver dos habilitados y cero presentes. | Mathias y Roy figuran sin marca. E-103 pertenece a TU-19. [Salida 1](evidencias/01-inicial.txt) |
| RF2/RF3 · marco | Escribir E-101 y pulsar Marcar presente. | Ver a Mathias en el listado. | Aviso de registro correcto. E-101 = 1 y E-102 = 0. Total 1. [Captura](evidencias/02-valida.png) · [Salida 2](evidencias/02-valida.txt) |
| RF2/RF3 · marco | Repetir E-101 en TU-18. | Avisar que ya estaba registrado y conservar el total. | El listado mantiene una presencia y las filas SQL coinciden con la prueba anterior. [Captura](evidencias/03-repetida.png) · [Salida 3](evidencias/03-repetida.txt) |
| RF2 · marco | Ingresar E-103 en TU-18. | Rechazar al estudiante ajeno a la sesión. | Aviso de estudiante no habilitado. No se creó una fila para Gian en TU-18. [Salida 4](evidencias/04-no-habilitado.txt) |
| RF4/RF3 · marco | Abrir TU-18 en dos pestañas. En la primera cerrar la tutoría y confirmar. | Cerrar y mantener el listado final. | TU-18 queda cerrada con Mathias presente. [Salida 5](evidencias/05-cierre.txt) |
| RF2/RF4 · marco | Desde la segunda pestaña aún abierta, intentar marcar E-102. | Rechazar incluso desde un formulario anterior al cierre. | Mensaje de sesión cerrada. Roy continúa en 0. [Salida 6](evidencias/06-cerrada.txt) |
| Consulta propia · E-101 | Salir de Marco e ingresar como E-101. | Ver la asistencia personal de Mathias. | Aparece TU-18 con estado Presente. [Salida 7](evidencias/07-estudiante.txt) |
| RF2/RNF1 · elena | Ingresar en TU-19. En la prueba del formulario se sustituyó el identificador enviado por TU-18 y se intentó marcar E-102. | Rechazar la modificación de otra tutoría. | Aviso de tutor a cargo. TU-18 conserva su única presencia y TU-19 sigue abierta. [Salida 8](evidencias/08-otro-tutor.txt) |

## Dónde se comprueba la regla
En **src/tutorias.php**, la función **actualizarSesion** comprueba el tutor, el estado de la sesión y la fila del estudiante. La marca cambia dentro de una transacción. Si alguna condición falla, se revierte la operación. La clave primaria compuesta de **sql/01_esquema.sql** impide repetir la pareja sesión-estudiante. **public/index.php** controla el rol de la cuenta y filtra el historial personal por el usuario conectado. Los valores de los formularios se envían por separado a consultas preparadas.

## Apoyo de IA y ajuste
Se usó IA como apoyo para desarrollar y probar el programa. Una sugerencia fue guardar la asistencia en la tabla participacion. El ajuste para este caso fue cargar primero las filas de los estudiantes habilitados con presente = 0 y cambiar a 1 solo la fila existente. Las pruebas 2, 3 y 4 permiten comprobar que repetir E-101 o escribir E-103 no crea otra participación.
