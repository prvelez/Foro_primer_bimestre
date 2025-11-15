-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-11-2025 a las 22:08:23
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
-- Base de datos: `login_system`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` varchar(10) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contrasena`) VALUES
('0404131516', 'Jessica Andrea Pozo Pozo', 'j.pozo@utpl.edu.ec', '$2y$10$UaZXgsSPkLubQhatJSAOCuRVWdmzkDK3O3DHWFBR.P.2MtUzosefK'),
('0981233654', 'Nancy Elizabeth Nacimba Perez', 'n.nacimba@utpl.edu.ec', '$2y$10$vphLQEAGsf7h9Jo0ShOMxuQbh/vcwUMKhKdcsFQQrVUzW.pz6btEO'),
('1318319745', 'Andrés Joaquín Bermeo Juma', 'a.bermeo@utpl.edu.ec', '$2y$10$5qYWkt7B/VVuz/iZevrwMOYo1NOWcEBF.VRSdnVCZiRigyDHn6NzG'),
('1447744562', 'Raymundo Pabel Onofre Mejía', 'r.onofre@utpl.edu.ec', '$2y$10$LmiVsR3UXryyi1f9LAWYtOfL60fYaJzFgnEVVyRprNjsG/ni3YNr.'),
('1702622422', 'Wladimir Ivan Martinez Castro', 'w.martinez@utpl.edu.ec', '$2y$10$H0ZJ/O529uyq7bxDCaqhhuydTRpuzHkwFFMhi8ct5wDw.RPSfTTrG'),
('1703328516', 'Marco Hernán Espinosa Pallo', 'm.espinosa@utpl.edu.ec', '$2y$10$gisLg3bDrj5h3Qn/7OJoau8t80UvMUnB.HNVgDkz//rdOAhNd7c5O'),
('1713369580', 'Cristian Javier Murillo Murillo', 'c.murillo@utpl.edu.ec', '$2y$10$MAQQXrBgpsLiVLt5iUXXLePZilHP88kEYC7SPpU6c7uOhgAs/e7f.'),
('1720079836', 'Maria Josefina Hidrovo Peña', 'm.hidrovo@utpl.edu.ec', '$2y$10$Hb44HIhOYK6Vzt3N7Ee70OuZZyQcMvc4RHvh/EB/dV2tSAivX5rSe'),
('1722541123', 'Fernanda Tatiana Ortiz Lima', 'f.ortiz@utpl.edu.ec', '$2y$10$Ac0k67JJdttiOsYxhO1CGekl8KN5YYmzv8iL58wsmjZX0WmfeQU02'),
('1887744562', 'Pedro Miguel Quijije Segura', 'p.quijije@utpl.edu.ec', '$2y$10$3/gjzOS5EmEg/P55FOSQvOxqinTqb6eDb/ns9BC8i0nzZwzh38V/m');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
