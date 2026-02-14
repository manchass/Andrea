-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-02-2026 a las 01:53:55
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
-- Base de datos: `siacss`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `Id_alumno` int(11) NOT NULL,
  `Nombre` varchar(255) DEFAULT NULL,
  `Matricula` varchar(20) DEFAULT NULL,
  `Carrera` varchar(255) DEFAULT NULL,
  `Correo` varchar(255) DEFAULT NULL,
  `Usuario_id` int(11) DEFAULT NULL,
  `Estado` enum('Activo','Pendiente') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`Id_alumno`, `Nombre`, `Matricula`, `Carrera`, `Correo`, `Usuario_id`, `Estado`) VALUES
(1, 'María Antonieta', 'A12345', 'ING.SISTEMAS', 'AntonietaISC@gmail.com', 1, 'Activo'),
(2, 'Juan Antonio', '20654', 'Derecho', 'JuanAsc@gmail.com', 8, 'Activo'),
(3, 'Marisol Sánchez Pilar', '2023001', 'Sistemas', 'Marisolscu@gmail.com', 1, 'Activo'),
(4, 'Alexis Pérez', '2023004', 'Sistemas', 'AlexisPscu@gmail.com', 4, 'Activo'),
(5, 'Valentina Pilar', '2023004', 'Contaduria', 'ValePsc@gmail.com', 4, 'Activo'),
(6, 'Nuevo Alumno', '0000', 'Sin asignar', 'correo@ejemplo.com', 12, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asesores`
--

CREATE TABLE `asesores` (
  `Id_asesor` int(11) NOT NULL,
  `Nombre` varchar(255) DEFAULT NULL,
  `Especialidad` varchar(255) DEFAULT NULL,
  `Correo` varchar(255) DEFAULT NULL,
  `Usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion`
--

CREATE TABLE `configuracion` (
  `id` int(11) NOT NULL,
  `horas_requeridas` int(11) NOT NULL,
  `periodo_activo` varchar(100) NOT NULL,
  `correo_institucional` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `configuracion`
--

INSERT INTO `configuracion` (`id`, `horas_requeridas`, `periodo_activo`, `correo_institucional`) VALUES
(1, 240, 'Enero - Junio 2026', 'serviciosocial@institucion.edu');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `practicas_servicio_social`
--

CREATE TABLE `practicas_servicio_social` (
  `Id_actividad` int(11) NOT NULL,
  `Descripcion` text NOT NULL,
  `Fecha` date NOT NULL,
  `Horas` int(11) NOT NULL,
  `Alumno_id` int(11) NOT NULL,
  `Asesor_id` int(11) DEFAULT NULL,
  `Estado` enum('Pendiente','Aprobado','Rechazado') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `practicas_servicio_social`
--

INSERT INTO `practicas_servicio_social` (`Id_actividad`, `Descripcion`, `Fecha`, `Horas`, `Alumno_id`, `Asesor_id`, `Estado`) VALUES
(1, 'Mantenimiento de computadoras', '2025-02-23', 5, 1, NULL, 'Pendiente'),
(2, 'Ponchado de cable', '2025-01-12', 5, 1, NULL, 'Pendiente'),
(3, 'Informes financieros', '2025-03-23', 5, 6, NULL, 'Pendiente'),
(4, 'Declaración de impuestos', '0000-00-00', 5, 6, NULL, 'Pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `Id_rol` int(11) NOT NULL,
  `Nombre_rol` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`Id_rol`, `Nombre_rol`) VALUES
(1, 'Alumno'),
(2, 'Administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `Id_usuario` int(11) NOT NULL,
  `Nombre` varchar(255) DEFAULT NULL,
  `Correo` varchar(255) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Rol_id` int(11) DEFAULT NULL,
  `rol` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`Id_usuario`, `Nombre`, `Correo`, `Password`, `Rol_id`, `rol`) VALUES
(1, 'Marisol Sánchez Pilar', 'Marisolscu@gmail.com', '12345', 1, 'Alumno'),
(2, 'Pedro', 'Pedro1@gmail.com', '12345', 2, 'Administrador'),
(3, 'José Eduardo', 'JoseED@correo.com', '12345', 3, 'Asesor'),
(4, 'Alexis Pérez', 'AlexisPscu@gmail.com', '2311', 1, 'Alumno'),
(5, 'Martin', 'Martinez@gmail.com', '2311', 3, 'Administrador'),
(7, 'Diego', 'Diego12@gmail.com', '234', NULL, 'Administrador'),
(8, 'Martina', 'Martina56@gmail.com', '234', NULL, 'Asesor'),
(12, 'Valentina Pilar', 'ValePsc@gmail.com', '2311', 1, 'Alumno');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`Id_alumno`),
  ADD KEY `Usuario_id` (`Usuario_id`);

--
-- Indices de la tabla `asesores`
--
ALTER TABLE `asesores`
  ADD PRIMARY KEY (`Id_asesor`),
  ADD KEY `Usuario_id` (`Usuario_id`);

--
-- Indices de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `practicas_servicio_social`
--
ALTER TABLE `practicas_servicio_social`
  ADD PRIMARY KEY (`Id_actividad`),
  ADD KEY `Alumno_id` (`Alumno_id`),
  ADD KEY `Asesor_id` (`Asesor_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`Id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`Id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `Id_alumno` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `asesores`
--
ALTER TABLE `asesores`
  MODIFY `Id_asesor` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `configuracion`
--
ALTER TABLE `configuracion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `practicas_servicio_social`
--
ALTER TABLE `practicas_servicio_social`
  MODIFY `Id_actividad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `Id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `Id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`Usuario_id`) REFERENCES `usuarios` (`Id_usuario`);

--
-- Filtros para la tabla `asesores`
--
ALTER TABLE `asesores`
  ADD CONSTRAINT `asesores_ibfk_1` FOREIGN KEY (`Usuario_id`) REFERENCES `usuarios` (`Id_usuario`);

--
-- Filtros para la tabla `practicas_servicio_social`
--
ALTER TABLE `practicas_servicio_social`
  ADD CONSTRAINT `practicas_servicio_social_ibfk_1` FOREIGN KEY (`Alumno_id`) REFERENCES `alumnos` (`Id_alumno`),
  ADD CONSTRAINT `practicas_servicio_social_ibfk_2` FOREIGN KEY (`Asesor_id`) REFERENCES `usuarios` (`Id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
