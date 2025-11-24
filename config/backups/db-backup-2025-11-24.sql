

DROP TABLE IF EXISTS `actividad`;


CREATE TABLE `actividad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(256) NOT NULL,
  `descripcion` varchar(256) NOT NULL,
  `profesor_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `profesor_id` (`profesor_id`),
  CONSTRAINT `actividad_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesor` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO actividad VALUES("1","Meditación de 3 o 5 minutos","Siéntate con la espalda recta, inhala y exhala profundamente, enfocándote en la sensación de la respiración en tu cuerpo. Cuando tu mente se distraiga, tráela de vuelta a la respiración con amabilidad.","6");
INSERT INTO actividad VALUES("3","Escaneo corporal","jijijijajaja","6");
INSERT INTO actividad VALUES("4","respira","\n\nji","6");
INSERT INTO actividad VALUES("5","platicar con alguien","platica con alguien 2 minutos","6");
INSERT INTO actividad VALUES("9","Ejercicio de respiración consciente","consiste en guiar al alumno a enfocarse en su respiración de manera lenta y deliberada, con el fin de mejorar la atención plena, reducir el estrés y promover un estado de calma.","6");





DROP TABLE IF EXISTS `administrador`;


CREATE TABLE `administrador` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO administrador VALUES("7","Gadiel","dimas","salgado","gadi13@upemor.com","gady","$2y$10$tqVJJsYAEIGAWUtCDHVEDuRHSQcuanPpL718ikJPm4h8bt8g58Uwe");
INSERT INTO administrador VALUES("8","Eduardo","Flores","Garcia","eflores@upemor.edu.mx","eflores","$2y$10$lUjqIDin1TSiAKJ1r3xHh.ikc4GC06d9iFqo9nhmXEQYu/ASgc1jO");





DROP TABLE IF EXISTS `alumno`;


CREATE TABLE `alumno` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `matricula` varchar(256) NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `genero` varchar(256) NOT NULL,
  `programaE` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO alumno VALUES("7","GBMO231125","Marlene Melissa","Gomez","Benitez","Femenino","iti","gbmo231125@upemor.edu.mx","mar","$2y$10$NIJ6wuOvqlJDF1iMTSSgre6tN1Oali4fprh2Dl62iiaXSPkq9z8DC");
INSERT INTO alumno VALUES("13","AGO23001","Victor Hugo","Aragon","Gaytan","Masculino","iti","AGO23001@upemor.edu.mx","hugo1","$2y$10$FHng.woipm2LY8oo7XP8UuJJ4ZvyIaiVgnvcFnWggIROOKeMBVGOW");
INSERT INTO alumno VALUES("14","CVFO230052","Frida","Cabrera","Valenzuela","Femenino","IID","frida@upemor.com","frida","$2y$10$dcv.cmd7LkBQJciuOUcmq.kpsyto4mSVH5pDLEkuUm8QGIbi9w1iG");
INSERT INTO alumno VALUES("15","CVFO230052","Melissa","Gomez","Benitez","F","ITI","mel.gb@gmail.com","Mel123","$2y$10$zgTtqdVmUwEKcFHwPvX.XOwbuiplAtEJgulvbtoekq7H7LXnzZHne");
INSERT INTO alumno VALUES("16","axa123422","Axa","Gomez","Beni","Femenino","iti","hahag@upemor.edu.mx","axa123","$2y$10$0stkbsOO8aL/PD7.HXJybOAmZ4I1fDZLc3kWS5NnBvf2U.DZIR0N2");
INSERT INTO alumno VALUES("17","","Roberto Enrique","Lopez","Diaz","Masculino","","rlopezd@upemor.edu.mx","rlopezd","$2y$10$VO6yDm/pWGGn5BMd3ggkluw7Een8azM48flDOAz8VDyc8UY9oUFA.");
INSERT INTO alumno VALUES("18","PRO22","oscar","Paulin","Ramirez","Masculino","iti","oscar123@upemor.edu.mx","oscar123","$2y$10$EbH2X00CVrwvzi/2LWK8CO/53Gx7.mALo.Mzu7ZwPpVrQWeoe7kAO");
INSERT INTO alumno VALUES("19","rvd24","Marco","Romero","Vazquez","Masculino","iti","marco@upemor.edu.mx","marco","$2y$10$2q2DZSrnsRE5vr8e9k5KcuPtbPDsescKyRyjx27skHty1wODYhWka");
INSERT INTO alumno VALUES("21","greg1234","gregorio","leon","Benitez","Masculino","iti","greg@upemor.edu.mx","gregorio123","$2y$10$9JTTwK.DNRevEUN50pSd8e3aqswwvl503giysqJxSj8//F1YhzBCG");
INSERT INTO alumno VALUES("22","1233","Melissa","leon","sosa","Femenino","iti","mel183@upemor.edu.mx","mel345","$2y$10$17SjXxsDf/ii8qAgH5IoluYLyf8BAOVX1Fu.Xkue/HQ.CMxWQtYoG");
INSERT INTO alumno VALUES("24","cleo230028","Erick","Cortina","Lazcano","Masculino","iti","cleo230028@upemor.edu.mx","ErickL","$2y$10$HBVl86LhZehBYQRFoU77Z.ET67F3qdfm4m3FeMaUrWGy21eimE4aG");
INSERT INTO alumno VALUES("26","audrey1234","Audrey","Arrioja","Arizpe","Femenino","iti","audrey123@upemor.edu.mx","audrey123","$2y$10$wWh7UcG/XFk.E4c7xGi5ruVsPPb9P2pr/KDxauIZiD.QZnadxKnSi");
INSERT INTO alumno VALUES("27","arturo123","Arturo","Hernandez","Martinez","Masculino","iti","arturo@upemor.edu.mx","arturo1","$2y$10$IkvFmz3l/mF4mnMmzscDq.zM9mk934P0gqwMtDWb0brKvuXorJu9y");





DROP TABLE IF EXISTS `asignacion`;


CREATE TABLE `asignacion` (
  `id_asignacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_actividad` int(11) NOT NULL,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `fecha_asignacion` date NOT NULL DEFAULT curdate(),
  `completada` tinyint(1) DEFAULT 0,
  `fecha_limite` date NOT NULL DEFAULT curdate(),
  `vencida` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id_asignacion`),
  KEY `fk_asignacion_actividad` (`id_actividad`),
  KEY `fk_asignacion_profesor` (`id_profesor`),
  KEY `fk_asignacion_alumno` (`id_alumno`),
  CONSTRAINT `fk_asignacion_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_asignacion_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_asignacion_profesor` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO asignacion VALUES("1","1","6","7","2025-11-10","1","2025-11-11","0");
INSERT INTO asignacion VALUES("2","1","6","7","2025-11-10","1","2025-11-11","0");
INSERT INTO asignacion VALUES("3","3","7","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("4","4","4","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("5","5","6","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("6","1","6","7","2025-11-11","1","2025-11-13","0");
INSERT INTO asignacion VALUES("8","3","6","7","2025-11-11","0","2025-11-09","1");
INSERT INTO asignacion VALUES("9","1","6","7","2025-11-13","1","2025-11-14","0");
INSERT INTO asignacion VALUES("10","9","6","7","2025-11-22","1","2025-11-23","0");
INSERT INTO asignacion VALUES("11","9","6","7","2025-11-22","1","2025-11-22","1");
INSERT INTO asignacion VALUES("12","1","6","7","2025-11-24","1","2025-11-24","0");
INSERT INTO asignacion VALUES("13","9","6","7","2025-11-24","1","2025-11-24","0");





DROP TABLE IF EXISTS `avisos`;


CREATE TABLE `avisos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_publicacion` date DEFAULT NULL,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_profesor` (`id_profesor`),
  KEY `id_alumno` (`id_alumno`),
  CONSTRAINT `avisos_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  CONSTRAINT `id_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `calificacion`;


CREATE TABLE `calificacion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_actividad` int(11) NOT NULL,
  `nombre_actividad` varchar(255) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `puntuacion` tinyint(4) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_actividad` (`id_actividad`),
  KEY `id_alumno` (`id_alumno`),
  CONSTRAINT `calificacion_ibfk_1` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`),
  CONSTRAINT `calificacion_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO calificacion VALUES("1","3","Escaneo corporal","7","4","2025-11-10 18:19:30");
INSERT INTO calificacion VALUES("2","1","Meditación de 3 o 5 minutos","7","4","2025-11-10 18:20:08");
INSERT INTO calificacion VALUES("3","1","Meditación de 3 o 5 minutos","7","3","2025-11-10 18:22:08");
INSERT INTO calificacion VALUES("4","4","respira","7","4","2025-11-10 21:35:34");
INSERT INTO calificacion VALUES("5","5","platicar con alguien","7","4","2025-11-11 10:36:32");
INSERT INTO calificacion VALUES("6","9","Ejercicio de respiración consciente","7","5","2025-11-23 18:22:46");
INSERT INTO calificacion VALUES("7","9","Ejercicio de respiración consciente","7","5","2025-11-23 18:59:14");
INSERT INTO calificacion VALUES("8","1","Meditación de 3 o 5 minutos","7","4","2025-11-24 15:42:39");





DROP TABLE IF EXISTS `comentarios`;


CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `publicacion_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_usuario` enum('alumno','profesor') NOT NULL,
  `comentario` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `publicacion_id` (`publicacion_id`),
  CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO comentarios VALUES("1","11","6","profesor","hola prueba","2025-11-21 18:57:43");
INSERT INTO comentarios VALUES("5","14","6","profesor","hola","2025-11-21 19:31:01");
INSERT INTO comentarios VALUES("6","14","6","profesor","adios","2025-11-21 19:31:18");
INSERT INTO comentarios VALUES("7","14","6","profesor","si","2025-11-21 19:32:53");
INSERT INTO comentarios VALUES("8","14","6","profesor","hola","2025-11-21 19:51:14");
INSERT INTO comentarios VALUES("9","13","6","profesor","no","2025-11-21 19:51:27");
INSERT INTO comentarios VALUES("12","17","6","profesor","hola Melissa, que bueno que te ayudó, la haremos","2025-11-21 20:00:34");
INSERT INTO comentarios VALUES("19","21","6","profesor","holis","2025-11-22 01:19:55");
INSERT INTO comentarios VALUES("26","21","7","alumno","hola","2025-11-22 01:51:19");
INSERT INTO comentarios VALUES("31","21","7","alumno","hola otra vez","2025-11-24 22:43:50");





DROP TABLE IF EXISTS `encuesta`;


CREATE TABLE `encuesta` (
  `id_encuesta` int(11) NOT NULL AUTO_INCREMENT,
  `encuesta` varchar(100) NOT NULL,
  `pregunta` varchar(100) NOT NULL,
  `id_profesor` int(11) DEFAULT NULL,
  `id_actividad` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_encuesta`),
  KEY `id_profesor` (`id_profesor`),
  KEY `id_actividad` (`id_actividad`),
  CONSTRAINT `encuesta_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  CONSTRAINT `encuesta_ibfk_2` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO encuesta VALUES("4","Encuesta de Actividad de Escaneo Corporal","¿Te funcionó está actividad?","6","1");
INSERT INTO encuesta VALUES("5","Encuesta de Actividad de Escaneo Corporal","¿Te funcionó está actividad?","6","3");
INSERT INTO encuesta VALUES("6","Encuesta de Actividad de Escaneo Corporal 2","¿Te funcionó está actividad?","6","1");
INSERT INTO encuesta VALUES("7","Retroalimentación sobre respiración consciente","Relajación Profunda","6","9");





DROP TABLE IF EXISTS `encuesta_alumno`;


CREATE TABLE `encuesta_alumno` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_encuesta` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `fecha_asignacion` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_encuesta` (`id_encuesta`),
  KEY `id_alumno` (`id_alumno`),
  CONSTRAINT `encuesta_alumno_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`) ON DELETE CASCADE,
  CONSTRAINT `encuesta_alumno_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO encuesta_alumno VALUES("2","4","7","2025-11-17 17:24:24");
INSERT INTO encuesta_alumno VALUES("3","5","7","2025-11-18 10:47:50");
INSERT INTO encuesta_alumno VALUES("5","6","7","2025-11-20 12:09:22");
INSERT INTO encuesta_alumno VALUES("6","7","7","2025-11-22 09:43:30");





DROP TABLE IF EXISTS `pregunta`;


CREATE TABLE `pregunta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_encuesta` int(11) NOT NULL,
  `texto` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_encuesta` (`id_encuesta`),
  CONSTRAINT `pregunta_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO pregunta VALUES("2","4","¿Ocupas más?");
INSERT INTO pregunta VALUES("6","4","¿Como te ayudó esta actividad con tu ansiedad?");
INSERT INTO pregunta VALUES("7","4","¿Como te ayudó esta actividad con tu crisis?");
INSERT INTO pregunta VALUES("8","4","¿Como te ayudó esta actividad?");
INSERT INTO pregunta VALUES("9","4","¿Ocupas más?");





DROP TABLE IF EXISTS `profesor`;


CREATE TABLE `profesor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(256) NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `genero` varchar(256) NOT NULL,
  `especialidad` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO profesor VALUES("1","lsa123","sandra","leon","sosa","Femenino","IA","lsandra@upe.com","sandy","$2y$10$5J/w.eeqz0sSSSjmooS/2eX/uan0oF2vOU9UH4lPpyXBWSuDT0vC6");
INSERT INTO profesor VALUES("4","sdeny1234","Deny","Sanchez","Hernandez","Femenino","AI","sdeny@upemor.edu.mx","sdeny","$2y$10$EDgML9eTLxKuAPPxuCE98ufXK00rXDOTgFin7exDJ5WzKOKQc4HCS");
INSERT INTO profesor VALUES("6","Jzagal0512","Jose Enrique","Zagal","solano","","Redes","jzagal@upemor.edu.mx","zagalito","$2y$10$rZVK9noVVFd7Nn.g/K14pe1sZQbRHvS8HgNAeBG61vzoczbKlYmI.");
INSERT INTO profesor VALUES("7","jps12","Juan Paulo","Sanchez","Hernandez","Masculino","Desarrollo de Software","jsanchez@upemor.edu.mx","jpaulo","$2y$10$gEJTeFQ9I4/UqbnVE8J/4O9yKCoGC9nWU1.ob7wUfkeZzfCA7QrJe");
INSERT INTO profesor VALUES("12","lsa123","Melissa","Gomez","Benitez","F","Redes","mel.gb@upemor.com","mar1234","$2y$10$RW9Mtsgyg9v351hmFJUYm.9PGT3NOCtB9us.aok.4Nwbd3WLjRpRm");
INSERT INTO profesor VALUES("13","1234","Cesar","Ponciano","Sosa","Masculino","IA","ponciano123@upemor.edu.mx","cesar","$2y$10$2NcHcZnko1PuSP6NenwmduWoZ/rqNwuRReHTUz4Vm/Q00pBhVAki2");
INSERT INTO profesor VALUES("20","ghg","juan","solis","Barrera","Masculino","Redes","solis@upemor.edu.mx","solis123","$2y$10$Gu3uQsrF9wf/qnZJeViHbOiKaKEcsaKrm0ceCnRT/P/HecOHrEOIq");
INSERT INTO profesor VALUES("21","ghg","juan","solis","Barrera","Masculino","Redes","solis@upemor.edu.mx","solis123","$2y$10$6CYWwezWt3CMDSnAHnuBOuvIoEfce8FaoITdJ6BfTK/wRvag8LPUS");
INSERT INTO profesor VALUES("22","12345","Cesar","Minauro","Cervantes","Masculino","Desarrollo de Software","cminauro@upemor.edu.mx","cminauro","$2y$10$EWGFuHSu.n.WkEzD7IDD0echjYhww7iWxCTy91oX7BPmtA0G7qAJe");





DROP TABLE IF EXISTS `publicaciones`;


CREATE TABLE `publicaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `foro_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_usuario` enum('alumno','profesor') NOT NULL,
  `contenido` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO publicaciones VALUES("9","1","6","profesor","Hola","2025-11-21 18:35:36");
INSERT INTO publicaciones VALUES("10","0","6","","hola otra vez","2025-11-21 18:52:29");
INSERT INTO publicaciones VALUES("11","0","6","","hola una vez más","2025-11-21 18:54:41");
INSERT INTO publicaciones VALUES("13","1","6","profesor","una vez más","2025-11-21 19:13:48");
INSERT INTO publicaciones VALUES("14","1","6","profesor","bye","2025-11-21 19:15:06");
INSERT INTO publicaciones VALUES("17","1","7","alumno","Hola, la actividad de respirar (ji) me ayudó mucho, háganlaaa","2025-11-21 20:00:18");
INSERT INTO publicaciones VALUES("21","1","6","profesor","hola nueva prueba","2025-11-22 01:19:41");





DROP TABLE IF EXISTS `recomendacion`;


CREATE TABLE `recomendacion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_actividad` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_creacion` date NOT NULL DEFAULT curdate(),
  `estado` varchar(20) NOT NULL,
  `fecha_publicacion` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_profesor` (`id_profesor`),
  KEY `id_alumno` (`id_alumno`),
  KEY `id_actividad` (`id_actividad`),
  CONSTRAINT `recomendacion_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  CONSTRAINT `recomendacion_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`),
  CONSTRAINT `recomendacion_ibfk_3` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






DROP TABLE IF EXISTS `respuesta`;


CREATE TABLE `respuesta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_encuesta` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `respuesta` text NOT NULL,
  `fecha_respuesta` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_encuesta` (`id_encuesta`),
  KEY `id_alumno` (`id_alumno`),
  CONSTRAINT `respuesta_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`),
  CONSTRAINT `respuesta_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO respuesta VALUES("1","4","7","si","2025-11-17 17:24:59");
INSERT INTO respuesta VALUES("2","4","7","mejoré en mi ansiedad","2025-11-17 17:24:59");
INSERT INTO respuesta VALUES("3","5","7","si","2025-11-18 10:48:16");
INSERT INTO respuesta VALUES("4","5","7","a mejorar","2025-11-18 10:48:16");
INSERT INTO respuesta VALUES("5","4","7","sí","2025-11-20 12:07:03");
INSERT INTO respuesta VALUES("6","4","7","no","2025-11-20 12:07:03");
INSERT INTO respuesta VALUES("7","4","7","sí","2025-11-20 12:07:03");
INSERT INTO respuesta VALUES("8","4","7","no","2025-11-20 12:07:03");
INSERT INTO respuesta VALUES("9","4","7","sí","2025-11-20 12:07:03");
INSERT INTO respuesta VALUES("10","6","7","sí","2025-11-20 12:09:53");
INSERT INTO respuesta VALUES("11","6","7","sí","2025-11-20 12:09:53");
INSERT INTO respuesta VALUES("12","7","7","sí","2025-11-22 09:44:56");
INSERT INTO respuesta VALUES("13","7","7","sí","2025-11-22 09:44:56");
INSERT INTO respuesta VALUES("14","7","7","sí","2025-11-22 09:44:56");
INSERT INTO respuesta VALUES("15","7","7","sí","2025-11-22 09:44:56");
INSERT INTO respuesta VALUES("16","4","7","sí","2025-11-24 15:43:29");
INSERT INTO respuesta VALUES("17","4","7","no","2025-11-24 15:43:29");
INSERT INTO respuesta VALUES("18","4","7","sí","2025-11-24 15:43:29");
INSERT INTO respuesta VALUES("19","4","7","no","2025-11-24 15:43:29");
INSERT INTO respuesta VALUES("20","4","7","no","2025-11-24 15:43:29");



