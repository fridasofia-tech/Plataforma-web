-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2025 a las 05:15:57
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `mindfulness`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividad`
--

CREATE TABLE `actividad` (
  `id` int(11) NOT NULL,
  `titulo` varchar(256) NOT NULL,
  `descripcion` varchar(256) NOT NULL,
  `profesor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `actividad`
--

INSERT INTO `actividad` (`id`, `titulo`, `descripcion`, `profesor_id`) VALUES
(1, 'Meditación de 3 o 5 minutos', 'Siéntate con la espalda recta, inhala y exhala profundamente, enfocándote en la sensación de la respiración en tu cuerpo. Cuando tu mente se distraiga, tráela de vuelta a la respiración con amabilidad.', 6),
(3, 'Escaneo corporal', 'jijijijajaja', 6),
(4, 'respira', '\r\n\r\nji', 6),
(5, 'platicar con alguien', 'platica con alguien 2 minutos', 6),
(9, 'Ejercicio de respiración consciente', 'consiste en guiar al alumno a enfocarse en su respiración de manera lenta y deliberada, con el fin de mejorar la atención plena, reducir el estrés y promover un estado de calma.', 6);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`id`, `nombre`, `apellidop`, `apellidom`, `correo`, `username`, `pass`) VALUES
(7, 'Gadiel', 'dimas', 'salgado', 'gadi13@upemor.com', 'gady', '$2y$10$tqVJJsYAEIGAWUtCDHVEDuRHSQcuanPpL718ikJPm4h8bt8g58Uwe'),
(8, 'Eduardo', 'Flores', 'Garcia', 'eflores@upemor.edu.mx', 'eflores', '$2y$10$lUjqIDin1TSiAKJ1r3xHh.ikc4GC06d9iFqo9nhmXEQYu/ASgc1jO');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumno`
--

CREATE TABLE `alumno` (
  `id` int(11) NOT NULL,
  `matricula` varchar(256) NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `genero` varchar(256) NOT NULL,
  `programaE` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumno`
--

INSERT INTO `alumno` (`id`, `matricula`, `nombre`, `apellidop`, `apellidom`, `genero`, `programaE`, `correo`, `username`, `pass`) VALUES
(7, 'GBMO231125', 'Marlene Melissa', 'Gomez', 'Benitez', 'Femenino', 'iti', 'gbmo231125@upemor.edu.mx', 'mar', '$2y$10$NIJ6wuOvqlJDF1iMTSSgre6tN1Oali4fprh2Dl62iiaXSPkq9z8DC'),
(13, 'AGO23001', 'Victor Hugo', 'Aragon', 'Gaytan', 'Masculino', 'iti', 'AGO23001@upemor.edu.mx', 'hugo1', '$2y$10$FHng.woipm2LY8oo7XP8UuJJ4ZvyIaiVgnvcFnWggIROOKeMBVGOW'),
(14, 'CVFO230052', 'Frida', 'Cabrera', 'Valenzuela', 'Femenino', 'IID', 'frida@upemor.com', 'frida', '$2y$10$dcv.cmd7LkBQJciuOUcmq.kpsyto4mSVH5pDLEkuUm8QGIbi9w1iG'),
(15, 'CVFO230052', 'Melissa', 'Gomez', 'Benitez', 'F', 'ITI', 'mel.gb@gmail.com', 'Mel123', '$2y$10$zgTtqdVmUwEKcFHwPvX.XOwbuiplAtEJgulvbtoekq7H7LXnzZHne'),
(16, 'axa123422', 'Axa', 'Gomez', 'Beni', 'Femenino', 'iti', 'hahag@upemor.edu.mx', 'axa123', '$2y$10$0stkbsOO8aL/PD7.HXJybOAmZ4I1fDZLc3kWS5NnBvf2U.DZIR0N2'),
(17, '', 'Roberto Enrique', 'Lopez', 'Diaz', 'Masculino', '', 'rlopezd@upemor.edu.mx', 'rlopezd', '$2y$10$VO6yDm/pWGGn5BMd3ggkluw7Een8azM48flDOAz8VDyc8UY9oUFA.'),
(18, 'PRO22', 'oscar', 'Paulin', 'Ramirez', 'Masculino', 'iti', 'oscar123@upemor.edu.mx', 'oscar123', '$2y$10$EbH2X00CVrwvzi/2LWK8CO/53Gx7.mALo.Mzu7ZwPpVrQWeoe7kAO'),
(19, 'rvd24', 'Marco', 'Romero', 'Vazquez', 'Masculino', 'iti', 'marco@upemor.edu.mx', 'marco', '$2y$10$2q2DZSrnsRE5vr8e9k5KcuPtbPDsescKyRyjx27skHty1wODYhWka'),
(21, 'greg1234', 'gregorio', 'leon', 'Benitez', 'Masculino', 'iti', 'greg@upemor.edu.mx', 'gregorio123', '$2y$10$9JTTwK.DNRevEUN50pSd8e3aqswwvl503giysqJxSj8//F1YhzBCG'),
(22, '1233', 'Melissa', 'leon', 'sosa', 'Femenino', 'iti', 'mel183@upemor.edu.mx', 'mel345', '$2y$10$17SjXxsDf/ii8qAgH5IoluYLyf8BAOVX1Fu.Xkue/HQ.CMxWQtYoG'),
(24, 'cleo230028', 'Erick', 'Cortina', 'Lazcano', 'Masculino', 'iti', 'cleo230028@upemor.edu.mx', 'ErickL', '$2y$10$HBVl86LhZehBYQRFoU77Z.ET67F3qdfm4m3FeMaUrWGy21eimE4aG');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion`
--

CREATE TABLE `asignacion` (
  `id_asignacion` int(11) NOT NULL,
  `id_actividad` int(11) NOT NULL,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `fecha_asignacion` date NOT NULL DEFAULT curdate(),
  `completada` tinyint(1) DEFAULT 0,
  `fecha_limite` date NOT NULL DEFAULT curdate(),
  `vencida` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignacion`
--

INSERT INTO `asignacion` (`id_asignacion`, `id_actividad`, `id_profesor`, `id_alumno`, `fecha_asignacion`, `completada`, `fecha_limite`, `vencida`) VALUES
(1, 1, 6, 7, '2025-11-10', 1, '2025-11-11', 0),
(2, 1, 6, 7, '2025-11-10', 1, '2025-11-11', 0),
(3, 3, 7, 7, '2025-11-11', 1, '2025-11-11', 0),
(4, 4, 4, 7, '2025-11-11', 1, '2025-11-11', 0),
(5, 5, 6, 7, '2025-11-11', 1, '2025-11-11', 0),
(6, 1, 6, 7, '2025-11-11', 1, '2025-11-13', 0),
(8, 3, 6, 7, '2025-11-11', 0, '2025-11-09', 1),
(9, 1, 6, 7, '2025-11-13', 1, '2025-11-14', 0),
(10, 9, 6, 7, '2025-11-22', 1, '2025-11-23', 0),
(11, 9, 6, 7, '2025-11-22', 0, '2025-11-22', 1),
(12, 1, 6, 7, '2025-11-24', 0, '2025-11-24', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `avisos`
--

CREATE TABLE `avisos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_publicacion` date DEFAULT NULL,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificacion`
--

CREATE TABLE `calificacion` (
  `id` int(11) NOT NULL,
  `id_actividad` int(11) NOT NULL,
  `nombre_actividad` varchar(255) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `puntuacion` tinyint(4) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificacion`
--

INSERT INTO `calificacion` (`id`, `id_actividad`, `nombre_actividad`, `id_alumno`, `puntuacion`, `fecha`) VALUES
(1, 3, 'Escaneo corporal', 7, 4, '2025-11-11 00:19:30'),
(2, 1, 'Meditación de 3 o 5 minutos', 7, 4, '2025-11-11 00:20:08'),
(3, 1, 'Meditación de 3 o 5 minutos', 7, 3, '2025-11-11 00:22:08'),
(4, 4, 'respira', 7, 4, '2025-11-11 03:35:34'),
(5, 5, 'platicar con alguien', 7, 4, '2025-11-11 16:36:32'),
(6, 9, 'Ejercicio de respiración consciente', 7, 5, '2025-11-24 00:22:46'),
(7, 9, 'Ejercicio de respiración consciente', 7, 5, '2025-11-24 00:59:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `publicacion_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_usuario` enum('alumno','profesor') NOT NULL,
  `comentario` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `publicacion_id`, `usuario_id`, `tipo_usuario`, `comentario`, `fecha`) VALUES
(1, 11, 6, 'profesor', 'hola prueba', '2025-11-22 00:57:43'),
(5, 14, 6, 'profesor', 'hola', '2025-11-22 01:31:01'),
(6, 14, 6, 'profesor', 'adios', '2025-11-22 01:31:18'),
(7, 14, 6, 'profesor', 'si', '2025-11-22 01:32:53'),
(8, 14, 6, 'profesor', 'hola', '2025-11-22 01:51:14'),
(9, 13, 6, 'profesor', 'no', '2025-11-22 01:51:27'),
(12, 17, 6, 'profesor', 'hola Melissa, que bueno que te ayudó, la haremos', '2025-11-22 02:00:34'),
(19, 21, 6, 'profesor', 'holis', '2025-11-22 07:19:55'),
(26, 21, 7, 'alumno', 'hola', '2025-11-22 07:51:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuesta`
--

CREATE TABLE `encuesta` (
  `id_encuesta` int(11) NOT NULL,
  `encuesta` varchar(100) NOT NULL,
  `pregunta` varchar(100) NOT NULL,
  `id_profesor` int(11) DEFAULT NULL,
  `id_actividad` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `encuesta`
--

INSERT INTO `encuesta` (`id_encuesta`, `encuesta`, `pregunta`, `id_profesor`, `id_actividad`) VALUES
(4, 'Encuesta de Actividad de Escaneo Corporal', '¿Te funcionó está actividad?', 6, 1),
(5, 'Encuesta de Actividad de Escaneo Corporal', '¿Te funcionó está actividad?', 6, 3),
(6, 'Encuesta de Actividad de Escaneo Corporal 2', '¿Te funcionó está actividad?', 6, 1),
(7, 'Retroalimentación sobre respiración consciente', 'Relajación Profunda', 6, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encuesta_alumno`
--

CREATE TABLE `encuesta_alumno` (
  `id` int(11) NOT NULL,
  `id_encuesta` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `fecha_asignacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `encuesta_alumno`
--

INSERT INTO `encuesta_alumno` (`id`, `id_encuesta`, `id_alumno`, `fecha_asignacion`) VALUES
(2, 4, 7, '2025-11-17 17:24:24'),
(3, 5, 7, '2025-11-18 10:47:50'),
(5, 6, 7, '2025-11-20 12:09:22'),
(6, 7, 7, '2025-11-22 09:43:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pregunta`
--

CREATE TABLE `pregunta` (
  `id` int(11) NOT NULL,
  `id_encuesta` int(11) NOT NULL,
  `texto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pregunta`
--

INSERT INTO `pregunta` (`id`, `id_encuesta`, `texto`) VALUES
(2, 4, '¿Ocupas más?'),
(6, 4, '¿Como te ayudó esta actividad con tu ansiedad?'),
(7, 4, '¿Como te ayudó esta actividad con tu crisis?'),
(8, 4, '¿Como te ayudó esta actividad?'),
(9, 4, '¿Ocupas más?');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesor`
--

CREATE TABLE `profesor` (
  `id` int(11) NOT NULL,
  `clave` varchar(256) NOT NULL,
  `nombre` varchar(256) NOT NULL,
  `apellidop` varchar(256) NOT NULL,
  `apellidom` varchar(256) NOT NULL,
  `genero` varchar(256) NOT NULL,
  `especialidad` varchar(256) NOT NULL,
  `correo` varchar(256) NOT NULL,
  `username` varchar(256) NOT NULL,
  `pass` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesor`
--

INSERT INTO `profesor` (`id`, `clave`, `nombre`, `apellidop`, `apellidom`, `genero`, `especialidad`, `correo`, `username`, `pass`) VALUES
(1, 'lsa123', 'sandra', 'leon', 'sosa', 'Femenino', 'IA', 'lsandra@upe.com', 'sandy', '$2y$10$5J/w.eeqz0sSSSjmooS/2eX/uan0oF2vOU9UH4lPpyXBWSuDT0vC6'),
(4, 'sdeny1234', 'Deny', 'Sanchez', 'Hernandez', 'Femenino', 'AI', 'sdeny@upemor.edu.mx', 'sdeny', '$2y$10$EDgML9eTLxKuAPPxuCE98ufXK00rXDOTgFin7exDJ5WzKOKQc4HCS'),
(6, 'Jzagal0512', 'Jose Enrique', 'Zagal', 'solan', '', 'Redes', 'jzagal@upemor.edu.mx', 'zagalito', '$2y$10$rZVK9noVVFd7Nn.g/K14pe1sZQbRHvS8HgNAeBG61vzoczbKlYmI.'),
(7, 'jps12', 'Juan Paulo', 'Sanchez', 'Hernandez', 'Masculino', 'Desarrollo de Software', 'jsanchez@upemor.edu.mx', 'jpaulo', '$2y$10$gEJTeFQ9I4/UqbnVE8J/4O9yKCoGC9nWU1.ob7wUfkeZzfCA7QrJe'),
(12, 'lsa123', 'Melissa', 'Gomez', 'Benitez', 'F', 'Redes', 'mel.gb@upemor.com', 'mar1234', '$2y$10$RW9Mtsgyg9v351hmFJUYm.9PGT3NOCtB9us.aok.4Nwbd3WLjRpRm'),
(13, '1234', 'Cesar', 'Ponciano', 'Sosa', 'Masculino', 'IA', 'ponciano123@upemor.edu.mx', 'cesar', '$2y$10$2NcHcZnko1PuSP6NenwmduWoZ/rqNwuRReHTUz4Vm/Q00pBhVAki2'),
(20, 'ghg', 'juan', 'solis', 'Barrera', 'Masculino', 'Redes', 'solis@upemor.edu.mx', 'solis123', '$2y$10$Gu3uQsrF9wf/qnZJeViHbOiKaKEcsaKrm0ceCnRT/P/HecOHrEOIq'),
(21, 'ghg', 'juan', 'solis', 'Barrera', 'Masculino', 'Redes', 'solis@upemor.edu.mx', 'solis123', '$2y$10$6CYWwezWt3CMDSnAHnuBOuvIoEfce8FaoITdJ6BfTK/wRvag8LPUS');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicaciones`
--

CREATE TABLE `publicaciones` (
  `id` int(11) NOT NULL,
  `foro_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_usuario` enum('alumno','profesor') NOT NULL,
  `contenido` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `publicaciones`
--

INSERT INTO `publicaciones` (`id`, `foro_id`, `usuario_id`, `tipo_usuario`, `contenido`, `fecha`) VALUES
(9, 1, 6, 'profesor', 'Hola', '2025-11-22 00:35:36'),
(10, 0, 6, '', 'hola otra vez', '2025-11-22 00:52:29'),
(11, 0, 6, '', 'hola una vez más', '2025-11-22 00:54:41'),
(13, 1, 6, 'profesor', 'una vez más', '2025-11-22 01:13:48'),
(14, 1, 6, 'profesor', 'bye', '2025-11-22 01:15:06'),
(17, 1, 7, 'alumno', 'Hola, la actividad de respirar (ji) me ayudó mucho, háganla', '2025-11-22 02:00:18'),
(21, 1, 6, 'profesor', 'hola nueva prueba', '2025-11-22 07:19:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recomendacion`
--

CREATE TABLE `recomendacion` (
  `id` int(11) NOT NULL,
  `id_profesor` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `id_actividad` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_creacion` date NOT NULL DEFAULT curdate(),
  `estado` varchar(20) NOT NULL,
  `fecha_publicacion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuesta`
--

CREATE TABLE `respuesta` (
  `id` int(11) NOT NULL,
  `id_encuesta` int(11) NOT NULL,
  `id_alumno` int(11) NOT NULL,
  `respuesta` text NOT NULL,
  `fecha_respuesta` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuesta`
--

INSERT INTO `respuesta` (`id`, `id_encuesta`, `id_alumno`, `respuesta`, `fecha_respuesta`) VALUES
(1, 4, 7, 'si', '2025-11-17 17:24:59'),
(2, 4, 7, 'mejoré en mi ansiedad', '2025-11-17 17:24:59'),
(3, 5, 7, 'si', '2025-11-18 10:48:16'),
(4, 5, 7, 'a mejorar', '2025-11-18 10:48:16'),
(5, 4, 7, 'sí', '2025-11-20 12:07:03'),
(6, 4, 7, 'no', '2025-11-20 12:07:03'),
(7, 4, 7, 'sí', '2025-11-20 12:07:03'),
(8, 4, 7, 'no', '2025-11-20 12:07:03'),
(9, 4, 7, 'sí', '2025-11-20 12:07:03'),
(10, 6, 7, 'sí', '2025-11-20 12:09:53'),
(11, 6, 7, 'sí', '2025-11-20 12:09:53'),
(12, 7, 7, 'sí', '2025-11-22 09:44:56'),
(13, 7, 7, 'sí', '2025-11-22 09:44:56'),
(14, 7, 7, 'sí', '2025-11-22 09:44:56'),
(15, 7, 7, 'sí', '2025-11-22 09:44:56');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividad`
--
ALTER TABLE `actividad`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesor_id` (`profesor_id`);

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `alumno`
--
ALTER TABLE `alumno`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `fk_asignacion_actividad` (`id_actividad`),
  ADD KEY `fk_asignacion_profesor` (`id_profesor`),
  ADD KEY `fk_asignacion_alumno` (`id_alumno`);

--
-- Indices de la tabla `avisos`
--
ALTER TABLE `avisos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_profesor` (`id_profesor`),
  ADD KEY `id_alumno` (`id_alumno`);

--
-- Indices de la tabla `calificacion`
--
ALTER TABLE `calificacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_actividad` (`id_actividad`),
  ADD KEY `id_alumno` (`id_alumno`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publicacion_id` (`publicacion_id`);

--
-- Indices de la tabla `encuesta`
--
ALTER TABLE `encuesta`
  ADD PRIMARY KEY (`id_encuesta`),
  ADD KEY `id_profesor` (`id_profesor`),
  ADD KEY `id_actividad` (`id_actividad`);

--
-- Indices de la tabla `encuesta_alumno`
--
ALTER TABLE `encuesta_alumno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_encuesta` (`id_encuesta`),
  ADD KEY `id_alumno` (`id_alumno`);

--
-- Indices de la tabla `pregunta`
--
ALTER TABLE `pregunta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_encuesta` (`id_encuesta`);

--
-- Indices de la tabla `profesor`
--
ALTER TABLE `profesor`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recomendacion`
--
ALTER TABLE `recomendacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_profesor` (`id_profesor`),
  ADD KEY `id_alumno` (`id_alumno`),
  ADD KEY `id_actividad` (`id_actividad`);

--
-- Indices de la tabla `respuesta`
--
ALTER TABLE `respuesta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_encuesta` (`id_encuesta`),
  ADD KEY `id_alumno` (`id_alumno`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividad`
--
ALTER TABLE `actividad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `alumno`
--
ALTER TABLE `alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `asignacion`
--
ALTER TABLE `asignacion`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `avisos`
--
ALTER TABLE `avisos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `calificacion`
--
ALTER TABLE `calificacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `encuesta`
--
ALTER TABLE `encuesta`
  MODIFY `id_encuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `encuesta_alumno`
--
ALTER TABLE `encuesta_alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `pregunta`
--
ALTER TABLE `pregunta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `profesor`
--
ALTER TABLE `profesor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `recomendacion`
--
ALTER TABLE `recomendacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `respuesta`
--
ALTER TABLE `respuesta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actividad`
--
ALTER TABLE `actividad`
  ADD CONSTRAINT `actividad_ibfk_1` FOREIGN KEY (`profesor_id`) REFERENCES `profesor` (`id`);

--
-- Filtros para la tabla `asignacion`
--
ALTER TABLE `asignacion`
  ADD CONSTRAINT `fk_asignacion_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asignacion_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asignacion_profesor` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `avisos`
--
ALTER TABLE `avisos`
  ADD CONSTRAINT `avisos_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  ADD CONSTRAINT `id_alumno` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`);

--
-- Filtros para la tabla `calificacion`
--
ALTER TABLE `calificacion`
  ADD CONSTRAINT `calificacion_ibfk_1` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`),
  ADD CONSTRAINT `calificacion_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`);

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`publicacion_id`) REFERENCES `publicaciones` (`id`);

--
-- Filtros para la tabla `encuesta`
--
ALTER TABLE `encuesta`
  ADD CONSTRAINT `encuesta_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  ADD CONSTRAINT `encuesta_ibfk_2` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`);

--
-- Filtros para la tabla `encuesta_alumno`
--
ALTER TABLE `encuesta_alumno`
  ADD CONSTRAINT `encuesta_alumno_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`) ON DELETE CASCADE,
  ADD CONSTRAINT `encuesta_alumno_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pregunta`
--
ALTER TABLE `pregunta`
  ADD CONSTRAINT `pregunta_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recomendacion`
--
ALTER TABLE `recomendacion`
  ADD CONSTRAINT `recomendacion_ibfk_1` FOREIGN KEY (`id_profesor`) REFERENCES `profesor` (`id`),
  ADD CONSTRAINT `recomendacion_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`),
  ADD CONSTRAINT `recomendacion_ibfk_3` FOREIGN KEY (`id_actividad`) REFERENCES `actividad` (`id`);

--
-- Filtros para la tabla `respuesta`
--
ALTER TABLE `respuesta`
  ADD CONSTRAINT `respuesta_ibfk_1` FOREIGN KEY (`id_encuesta`) REFERENCES `encuesta` (`id_encuesta`),
  ADD CONSTRAINT `respuesta_ibfk_2` FOREIGN KEY (`id_alumno`) REFERENCES `alumno` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
