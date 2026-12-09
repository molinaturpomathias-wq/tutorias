# Caso 07 · Asistencia a tutorías
Taller de Programación Web · IESTP Benjamín Franklin

## Abrir el proyecto en Laragon
1. Extrae el ZIP. En Laragon, pulsa **Root** y coloca allí la carpeta **tutorias**. En la instalación habitual queda en `C:\laragon\www\tutorias`.
2. Inicia **Apache** y **MySQL**. Abre la carpeta **tutorias** en Visual Studio Code.
3. Si es tu primera instalación, abre **Terminal → Nueva terminal** y escribe `cmd` si empieza por PS. Confirma el nombre de la carpeta de MySQL en `C:\laragon\bin\mysql`. Sustituye `CARPETA_MYSQL` en estos comandos y ejecútalos en orden.

```cmd
"C:\laragon\bin\mysql\CARPETA_MYSQL\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root < "sql\01_esquema.sql"
"C:\laragon\bin\mysql\CARPETA_MYSQL\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root < "sql\02_datos.sql"
```

4. Si ya instalaste el proyecto, usa la base existente. Para probar esta versión junto a la anterior, extrae la carpeta del ZIP en www y renómbrala tutorias_nuevo. Visita http://localhost/tutorias_nuevo/public/. Si configuraste una clave o puerto propios, copia tu config/local.php a la nueva carpeta. Las dos versiones comparten los registros.
5. Abre http://localhost/tutorias/public/. Entra con **marco** y la clave **Tutoria07**. Si MySQL usa otra clave o puerto, ajusta una copia de **config/ejemplo.php** guardada como **config/local.php**.

| Cuenta de práctica | Qué puedes ver |
|---|---|
| marco | TU-18, Taller de Programación |
| E-101 / E-102 | Registros propios de Mathias o Roy en TU-18 |
| E-103 | Registro de Gian en TU-19 |
| elena | TU-19, Consultas en MySQL |

Todas estas cuentas ficticias usan **Tutoria07**.

## Qué presentar primero
El primer avance pide registrar una presencia (RF2) y verla en el listado (RF3). Entra como Marco, escribe E-101 y pulsa **Marcar presente**. Busca a Mathias en el listado inferior. Repite la operación y mira el total. Debe quedar en uno, con Roy sin marca. Prueba E-103 antes de cerrar. Para enseñar RF4, pulsa **Cerrar tutoría** al final. Para ver el resultado como Mathias, sal e ingresa con E-101.

## Cómo leer el programa
- **public/index.php** recibe el formulario. Identifica la cuenta que inició sesión, comprueba el rol y manda los datos a la función que registra la asistencia.
- **src/tutorias.php** contiene la regla. Lee la sesión del tutor, comprueba si está abierta y busca al estudiante en la lista de esa sesión. Si su marca vale 0, la cambia a 1. Si ya vale 1, devuelve un aviso.
- **sql/** define y carga los datos. En participacion, la pareja (sesion_id, estudiante_id) identifica una fila. E-101 puede asistir a varias sesiones, pero solo tiene una marca en TU-18.
- **vistas/pagina.php** muestra la lista de habilitados y luego los presentes. El total cuenta a quienes tienen la marca activa.
- **evidencias.md** explica cómo repetir cada prueba. Las salidas de la carpeta evidencias permiten comparar la pantalla con los valores de la base.

## Tres preguntas para repasar
1. **¿Qué diferencia hay entre habilitado y presente?** Estar habilitado significa tener un cupo en esa sesión. Estar presente significa que el tutor ya confirmó tu asistencia.
2. **¿Por qué E-103 recibe un rechazo?** Gian tiene cuenta y participa en TU-19. Cuando PHP la busca en TU-18, no encuentra una fila para esa combinación.
3. **¿Qué ocurre si Marco hace dos intentos al mismo tiempo?** La transacción reserva la sesión mientras comprueba y guarda el cambio. El segundo intento lee la marca actualizada y recibe el aviso de duplicado.

## Preparar el enlace Git
El ZIP conserva el historial Git local. Para publicarlo desde tu cuenta, abre **GitHub Desktop → File → Add local repository**, selecciona la carpeta **tutorias** y pulsa **Publish repository**. Verifica la visibilidad que pide tu docente. Abre el repositorio en GitHub y copia su dirección para entregarla junto al ZIP. Si lo dejas privado, concede acceso al docente. Si personalizas el trabajo, registra los cambios y sube la versión que realmente presentes.

## Ensayo con los controles del tutor
1. En TU-18, comprueba que Mathias y Roy estén habilitados. El resumen muestra cuántos tienen marca.
2. Pulsa **Marcar** junto a Mathias. Comprueba que figure una sola vez en el listado. Para probar el duplicado, escribe E-101 en el campo de código.
3. Antes de añadir a Gian, intenta marcar E-103 por código. Debe aparecer el aviso de alumno no habilitado.
4. Selecciona a Gian y pulsa **Añadir**. Aparecerá sin marca. Pulsa **Retirar** en su fila y confirma. Esta operación se aplica a TU-18. Su cuenta y su participación en TU-19 se conservan.
5. Cierra la tutoría al final. El listado queda disponible para consulta. Los presentes conservan su registro.
