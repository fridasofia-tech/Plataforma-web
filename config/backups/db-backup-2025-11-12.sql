

CREATE TABLE `actividad` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(256) NOT NULL,
  `descripcion` varchar(256) NOT NULL,
  `profesor_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `profesor_id` (`profesor_id`),
  CONSTRAINT `actividad_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesor` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO actividad VALUES("1","Meditación de 3 o 5 minutos","Siéntate con la espalda recta, inhala y exhala profundamente, enfocándote en la sensación de la respiración en tu cuerpo. Cuando tu mente se distraiga, tráela de vuelta a la respiración con amabilidad.","6");
INSERT INTO actividad VALUES("3","Escaneo corporal","jijijijajaja","6");
INSERT INTO actividad VALUES("4","respira","\n\nji","6");
INSERT INTO actividad VALUES("5","platicar con alguien","platica con alguien 2 minutos","6");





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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO alumno VALUES("7","GBMO231125","Marlene Melissa","Gomez","Benite","Femenino","iti","gbmo231125@upemor.edu.mx","mar","$2y$10$NIJ6wuOvqlJDF1iMTSSgre6tN1Oali4fprh2Dl62iiaXSPkq9z8DC");
INSERT INTO alumno VALUES("13","AGO23001","Victor Hugo","Aragon","Gaytan","Masculino","iti","AGO23001@upemor.edu.mx","hugo1","$2y$10$FHng.woipm2LY8oo7XP8UuJJ4ZvyIaiVgnvcFnWggIROOKeMBVGOW");
INSERT INTO alumno VALUES("14","CVFO230052","Frida","Cabrera","Valenzuela","Femenino","IID","frida@upemor.com","frida","$2y$10$dcv.cmd7LkBQJciuOUcmq.kpsyto4mSVH5pDLEkuUm8QGIbi9w1iG");
INSERT INTO alumno VALUES("15","CVFO230052","Melissa","Gomez","Benitez","F","ITI","mel.gb@gmail.com","Mel123","$2y$10$zgTtqdVmUwEKcFHwPvX.XOwbuiplAtEJgulvbtoekq7H7LXnzZHne");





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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO asignacion VALUES("1","1","6","7","2025-11-10","1","2025-11-11","0");
INSERT INTO asignacion VALUES("2","1","6","7","2025-11-10","1","2025-11-11","0");
INSERT INTO asignacion VALUES("3","3","7","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("4","4","4","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("5","5","6","7","2025-11-11","1","2025-11-11","0");
INSERT INTO asignacion VALUES("6","1","6","7","2025-11-11","0","2025-11-13","0");
INSERT INTO asignacion VALUES("8","3","6","7","2025-11-11","0","2025-11-09","1");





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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO calificacion VALUES("1","3","Escaneo corporal","7","4","2025-11-10 18:19:30");
INSERT INTO calificacion VALUES("2","1","Meditación de 3 o 5 minutos","7","4","2025-11-10 18:20:08");
INSERT INTO calificacion VALUES("3","1","Meditación de 3 o 5 minutos","7","3","2025-11-10 18:22:08");
INSERT INTO calificacion VALUES("4","4","respira","7","4","2025-11-10 21:35:34");
INSERT INTO calificacion VALUES("5","5","platicar con alguien","7","4","2025-11-11 10:36:32");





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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






CREATE TABLE `pregunta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_encuesta` int(11) NOT NULL,
  `texto` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_encuesta` (`id_encuesta`),
  CONSTRAINT `pregunta_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;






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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO profesor VALUES("1","lsa123","sandra","leon","sosa","Femenino","IA","lsandra@upe.com","sandy","$2y$10$5J/w.eeqz0sSSSjmooS/2eX/uan0oF2vOU9UH4lPpyXBWSuDT0vC6");
INSERT INTO profesor VALUES("4","sdeny1234","Deny","Sanchez","Hernandez","Femenino","AI","sdeny@upemor.edu.mx","sdeny","$2y$10$EDgML9eTLxKuAPPxuCE98ufXK00rXDOTgFin7exDJ5WzKOKQc4HCS");
INSERT INTO profesor VALUES("6","Jzagal0512","Jose","Zagal","solan","","Redes","jzagal@upemor.edu.mx","zagalito","$2y$10$rZVK9noVVFd7Nn.g/K14pe1sZQbRHvS8HgNAeBG61vzoczbKlYmI.");
INSERT INTO profesor VALUES("7","jps12","Juan Paulo","Sanchez","Hernandez","Masculino","Desarrollo de Software","jsanchez@upemor.edu.mx","jpaulo","$2y$10$gEJTeFQ9I4/UqbnVE8J/4O9yKCoGC9nWU1.ob7wUfkeZzfCA7QrJe");
INSERT INTO profesor VALUES("12","lsa123","Melissa","Gomez","Benitez","F","Redes","mel.gb@upemor.com","mar1234","$2y$10$RW9Mtsgyg9v351hmFJUYm.9PGT3NOCtB9us.aok.4Nwbd3WLjRpRm");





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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




