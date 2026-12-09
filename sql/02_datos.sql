USE tutorias_caso07;
START TRANSACTION;
INSERT INTO usuario (id, cuenta, nombre, clave, rol) VALUES
(1,'marco','Marco Rojas','$2y$12$5hUA/0VmDUVk6F85jSDSc.KXJeYj5iUps64Miy4/pkAtA6zj.Kjeu','tutor'),
(2,'E-101','Ana Torres','$2y$12$5hUA/0VmDUVk6F85jSDSc.KXJeYj5iUps64Miy4/pkAtA6zj.Kjeu','estudiante'),
(3,'E-102','Luis Flores','$2y$12$5hUA/0VmDUVk6F85jSDSc.KXJeYj5iUps64Miy4/pkAtA6zj.Kjeu','estudiante'),
(4,'E-103','Rosa Díaz','$2y$12$5hUA/0VmDUVk6F85jSDSc.KXJeYj5iUps64Miy4/pkAtA6zj.Kjeu','estudiante'),
(5,'elena','Elena Paredes','$2y$12$5hUA/0VmDUVk6F85jSDSc.KXJeYj5iUps64Miy4/pkAtA6zj.Kjeu','tutor');
INSERT INTO estudiante (id, usuario_id) VALUES ('E-101',2), ('E-102',3), ('E-103',4);
INSERT INTO sesion_tutoria (id,tutor_id,tema,fecha) VALUES
('TU-18',1,'Introducción a PHP','2026-12-08'),
('TU-19',5,'Consultas en MySQL','2026-12-09');
INSERT INTO participacion (sesion_id,estudiante_id) VALUES
('TU-18','E-101'), ('TU-18','E-102'), ('TU-19','E-103');
COMMIT;
