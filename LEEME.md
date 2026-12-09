# Caso 07 · Asistencia a tutorías
Taller de Programación Web · IESTP Benjamín Franklin

## Abrir el proyecto en Windows
1. Extrae el ZIP con clic derecho → **Extraer todo**. Copia la carpeta **tutorias** dentro de C:\xampp\htdocs. Comprueba que exista C:\xampp\htdocs\tutorias\public\index.php.
2. En XAMPP Control Panel pulsa **Start** junto a **Apache** y **MySQL**. Usa PHP 8.0 o superior con PDO MySQL.
3. Abre http://localhost/phpmyadmin. En **Importar**, elige **sql/01_esquema.sql** y pulsa **Importar**. Repite con **sql/02_datos.sql**. Haz esto una sola vez en una base nueva. Si ya existe una instalación con datos, consérvala.
4. Abre http://localhost/tutorias/public/. En una instalación típica de XAMPP, el ejemplo ya usa la cuenta local root sin clave. Si tu MySQL usa otra clave o puerto, copia **config/ejemplo.php** como **config/local.php** y ajusta esa copia.
5. Entra con **marco** y la clave **Tutoria07**. Deben aparecer TU-18, Ana y Luis, con el total en cero. Composer declara los requisitos del entorno. La aplicación funciona sin descargar paquetes adicionales.

| Cuenta de práctica | Qué puedes ver |
|---|---|
| marco | TU-18, Introducción a PHP |
| E-101 / E-102 | Registros propios de Ana o Luis en TU-18 |
| E-103 | Registro de Rosa en TU-19 |
| elena | TU-19, Consultas en MySQL |

Todas estas cuentas ficticias usan **Tutoria07**.

## Qué presentar primero
El primer avance pide registrar una presencia (RF2) y verla en el listado (RF3). Entra como Marco, escribe E-101 y pulsa **Marcar presente**. Busca a Ana Torres en el listado inferior. Repite la operación y mira el total. Debe quedar en uno, con Luis sin marca. Prueba E-103 antes de cerrar. Para enseñar RF4, pulsa **Cerrar tutoría** al final. Para ver el resultado como Ana, sal e ingresa con E-101.

## Cómo leer el programa
- **public/index.php** recibe el formulario. Identifica la cuenta que inició sesión, comprueba el rol y manda los datos a la función que registra la asistencia.
- **src/tutorias.php** contiene la regla. Lee la sesión del tutor, comprueba si está abierta y busca al estudiante en la lista de esa sesión. Si su marca vale 0, la cambia a 1. Si ya vale 1, devuelve un aviso.
- **sql/** define y carga los datos. En participacion, la pareja (sesion_id, estudiante_id) identifica una fila. E-101 puede asistir a varias sesiones, pero solo tiene una marca en TU-18.
- **vistas/pagina.php** muestra la lista de habilitados y luego los presentes. El total cuenta a quienes tienen la marca activa.
- **evidencias.md** explica cómo repetir cada prueba. Las salidas de la carpeta evidencias permiten comparar la pantalla con los valores de la base.

## Tres preguntas para repasar
1. **¿Qué diferencia hay entre habilitado y presente?** Estar habilitado significa tener un cupo en esa sesión. Estar presente significa que el tutor ya confirmó tu asistencia.
2. **¿Por qué E-103 recibe un rechazo?** Rosa tiene cuenta y participa en TU-19. Cuando PHP la busca en TU-18, no encuentra una fila para esa combinación.
3. **¿Qué ocurre si Marco hace dos intentos al mismo tiempo?** La transacción reserva la sesión mientras comprueba y guarda el cambio. El segundo intento lee la marca actualizada y recibe el aviso de duplicado.

## Preparar el enlace Git
El ZIP conserva el historial Git local. Para publicarlo desde tu cuenta, abre **GitHub Desktop → File → Add local repository**, selecciona la carpeta **tutorias** y pulsa **Publish repository**. Verifica la visibilidad que pide tu docente. Abre el repositorio en GitHub y copia su dirección para entregarla junto al ZIP. Si lo dejas privado, concede acceso al docente. Si personalizas el trabajo, registra los cambios y sube la versión que realmente presentes.
