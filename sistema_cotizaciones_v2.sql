-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2025 a las 05:08:16
-- Versión del servidor: 10.4.16-MariaDB
-- Versión de PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_cotizaciones_v2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbldocumentosmaestro`
--

CREATE TABLE `tbldocumentosmaestro` (
  `IdDocumento` int(11) NOT NULL,
  `TipoDocumento` enum('Cotizacion','Consolidado') NOT NULL,
  `IdVehiculo` int(11) NOT NULL,
  `Placa` varchar(10) NOT NULL,
  `FechaGeneracion` date NOT NULL,
  `EstatusDocumento` varchar(50) NOT NULL DEFAULT 'Pendiente',
  `CostoTotal` decimal(10,2) DEFAULT 0.00,
  `Aclaraciones` text DEFAULT NULL,
  `VigenciaDias` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbldocumentosmaestro`
--

INSERT INTO `tbldocumentosmaestro` (`IdDocumento`, `TipoDocumento`, `IdVehiculo`, `Placa`, `FechaGeneracion`, `EstatusDocumento`, `CostoTotal`, `Aclaraciones`, `VigenciaDias`) VALUES
(1, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 20.00, NULL, NULL),
(2, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 20.00, NULL, NULL),
(3, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 20.00, NULL, NULL),
(4, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 20.00, NULL, NULL),
(5, 'Cotizacion', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 100.00, NULL, NULL),
(6, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 22.00, NULL, NULL),
(7, 'Consolidado', 1, 'ABC-1234', '2025-11-23', 'Pendiente', 2020.00, NULL, NULL),
(8, 'Consolidado', 1, 'ABC-1234', '2025-11-24', 'Pendiente', 160.00, NULL, NULL),
(9, 'Cotizacion', 3, 'QWE-9012', '2025-07-14', 'Pendiente', 1000.00, NULL, NULL),
(10, 'Cotizacion', 1, 'ABC-1234', '2025-07-08', 'Pendiente', 6400.00, NULL, NULL),
(11, 'Consolidado', 3, 'QWE-9012', '2025-10-03', 'Pendiente', 7350.00, NULL, NULL),
(12, 'Cotizacion', 1, 'ABC-1234', '2025-09-17', 'Pendiente', 3250.00, NULL, NULL),
(13, 'Cotizacion', 1, 'ABC-1234', '2025-06-07', 'Pendiente', 6400.00, NULL, NULL),
(14, 'Consolidado', 1, 'ABC-1234', '2025-11-18', 'Pendiente', 4350.00, NULL, NULL),
(15, 'Cotizacion', 3, 'QWE-9012', '2025-09-03', 'Pendiente', 4450.00, NULL, NULL),
(16, 'Consolidado', 1, 'ABC-1234', '2025-09-15', 'Pendiente', 1600.00, NULL, NULL),
(17, 'Cotizacion', 2, 'XYZ-5678', '2025-11-13', 'Pendiente', 650.00, NULL, NULL),
(18, 'Consolidado', 3, 'QWE-9012', '2025-07-30', 'Pendiente', 150.00, NULL, NULL),
(19, 'Consolidado', 1, 'ABC-1234', '2025-09-17', 'Pendiente', 650.00, NULL, NULL),
(20, 'Consolidado', 1, 'ABC-1234', '2025-09-18', 'Pendiente', 400.00, NULL, NULL),
(21, 'Consolidado', 2, 'XYZ-5678', '2025-07-11', 'Pendiente', 4950.00, NULL, NULL),
(22, 'Consolidado', 2, 'XYZ-5678', '2025-06-06', 'Pendiente', 2500.00, NULL, NULL),
(23, 'Cotizacion', 2, 'XYZ-5678', '2025-09-01', 'Pendiente', 2800.00, NULL, NULL),
(24, 'Cotizacion', 3, 'QWE-9012', '2025-08-10', 'Pendiente', 4500.00, NULL, NULL),
(25, 'Cotizacion', 3, 'QWE-9012', '2025-10-19', 'Pendiente', 3050.00, NULL, NULL),
(26, 'Consolidado', 3, 'QWE-9012', '2025-11-11', 'Pendiente', 2750.00, NULL, NULL),
(27, 'Cotizacion', 2, 'XYZ-5678', '2025-08-21', 'Pendiente', 2300.00, NULL, NULL),
(28, 'Cotizacion', 3, 'QWE-9012', '2025-06-14', 'Pendiente', 6600.00, NULL, NULL),
(29, 'Cotizacion', 3, 'QWE-9012', '2025-11-21', 'Pendiente', 5600.00, NULL, NULL),
(30, 'Consolidado', 2, 'XYZ-5678', '2025-06-09', 'Pendiente', 6850.00, NULL, NULL),
(31, 'Cotizacion', 1, 'ABC-1234', '2025-10-10', 'Pendiente', 7200.00, NULL, NULL),
(32, 'Cotizacion', 3, 'QWE-9012', '2025-08-11', 'Pendiente', 3550.00, NULL, NULL),
(33, 'Consolidado', 3, 'QWE-9012', '2025-08-03', 'Pendiente', 3400.00, NULL, NULL),
(34, 'Cotizacion', 1, 'ABC-1234', '2025-11-03', 'Pendiente', 8700.00, NULL, NULL),
(35, 'Cotizacion', 1, 'ABC-1234', '2025-09-18', 'Pendiente', 9050.00, NULL, NULL),
(36, 'Consolidado', 2, 'XYZ-5678', '2025-06-16', 'Pendiente', 17400.00, NULL, NULL),
(37, 'Consolidado', 2, 'XYZ-5678', '2025-08-02', 'Pendiente', 2100.00, NULL, NULL),
(38, 'Cotizacion', 2, 'XYZ-5678', '2025-05-29', 'Pendiente', 6900.00, NULL, NULL),
(39, 'Cotizacion', 2, 'XYZ-5678', '2025-11-20', 'Pendiente', 12900.00, NULL, NULL),
(40, 'Consolidado', 2, 'XYZ-5678', '2025-05-24', 'Pendiente', 150.00, NULL, NULL),
(41, 'Cotizacion', 2, 'XYZ-5678', '2025-09-28', 'Pendiente', 7300.00, NULL, NULL),
(42, 'Consolidado', 1, 'ABC-1234', '2025-07-18', 'Pendiente', 6100.00, NULL, NULL),
(43, 'Consolidado', 2, 'XYZ-5678', '2025-08-25', 'Pendiente', 12600.00, NULL, NULL),
(44, 'Consolidado', 1, 'ABC-1234', '2025-10-03', 'Pendiente', 150.00, NULL, NULL),
(45, 'Consolidado', 3, 'QWE-9012', '2025-07-27', 'Pendiente', 3400.00, NULL, NULL),
(46, 'Consolidado', 2, 'XYZ-5678', '2025-05-30', 'Pendiente', 3200.00, NULL, NULL),
(47, 'Cotizacion', 3, 'QWE-9012', '2025-09-05', 'Pendiente', 1300.00, NULL, NULL),
(48, 'Consolidado', 3, 'QWE-9012', '2025-08-27', 'Pendiente', 2000.00, NULL, NULL),
(49, 'Consolidado', 2, 'XYZ-5678', '2025-06-04', 'Pendiente', 1850.00, NULL, NULL),
(50, 'Cotizacion', 3, 'QWE-9012', '2025-07-19', 'Pendiente', 8050.00, NULL, NULL),
(51, 'Consolidado', 1, 'ABC-1234', '2025-11-07', 'Pendiente', 500.00, NULL, NULL),
(52, 'Cotizacion', 2, 'XYZ-5678', '2025-08-31', 'Pendiente', 5000.00, NULL, NULL),
(53, 'Consolidado', 1, 'ABC-1234', '2025-09-25', 'Pendiente', 3700.00, NULL, NULL),
(54, 'Consolidado', 3, 'QWE-9012', '2025-08-17', 'Pendiente', 4900.00, NULL, NULL),
(55, 'Cotizacion', 1, 'ABC-1234', '2025-05-26', 'Pendiente', 3400.00, NULL, NULL),
(56, 'Cotizacion', 3, 'QWE-9012', '2025-09-08', 'Pendiente', 1100.00, NULL, NULL),
(57, 'Cotizacion', 2, 'XYZ-5678', '2025-11-21', 'Pendiente', 6600.00, NULL, NULL),
(58, 'Consolidado', 2, 'XYZ-5678', '2025-09-20', 'Pendiente', 2500.00, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblproveedores`
--

CREATE TABLE `tblproveedores` (
  `IdProveedor` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Correo` varchar(100) NOT NULL,
  `Telefono` varchar(20) DEFAULT NULL,
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp(),
  `TipoProveedor` varchar(50) DEFAULT 'General',
  `Estatus` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblproveedores`
--

INSERT INTO `tblproveedores` (`IdProveedor`, `Nombre`, `Correo`, `Telefono`, `FechaRegistro`, `TipoProveedor`, `Estatus`) VALUES
(1, 'Proveedor de Llantas del Norte', 'novosrpf@gmail.com', '555-123-4567', '2025-11-23 21:38:42', 'General', 'Activo'),
(2, 'Refaccionaria Lopez', 'novosrpf@gmail.com', '555-987-6543', '2025-11-23 21:38:42', 'General', 'Activo'),
(3, 'Servicios Mecanicos Express', 'novosrpf@gmail.com', '555-111-2222', '2025-11-23 21:38:42', 'General', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblserviciosdetalle`
--

CREATE TABLE `tblserviciosdetalle` (
  `IdDetalle` int(11) NOT NULL,
  `IdDocumento` int(11) NOT NULL,
  `Partida` int(11) NOT NULL,
  `TipoItem` enum('Servicio','Refaccion') NOT NULL,
  `Descripcion` text NOT NULL,
  `Cantidad` decimal(10,2) NOT NULL,
  `CostoUnitario` decimal(10,2) NOT NULL,
  `CostoSubtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblserviciosdetalle`
--

INSERT INTO `tblserviciosdetalle` (`IdDetalle`, `IdDocumento`, `Partida`, `TipoItem`, `Descripcion`, `Cantidad`, `CostoUnitario`, `CostoSubtotal`) VALUES
(1, 1, 1, 'Servicio', 'Sistema electrico', 1.00, 20.00, 20.00),
(2, 2, 1, 'Servicio', 'Sistema electrico', 1.00, 20.00, 20.00),
(3, 3, 1, 'Servicio', 'Sistema electrico', 1.00, 20.00, 20.00),
(4, 4, 1, 'Servicio', 'Sistema electrico', 1.00, 20.00, 20.00),
(5, 5, 1, 'Refaccion', 'bateria', 1.00, 100.00, 100.00),
(6, 6, 1, 'Refaccion', 'sdfsdfs', 1.00, 2.00, 2.00),
(7, 6, 2, 'Refaccion', 'dfgdfgdfg', 2.00, 10.00, 20.00),
(8, 7, 1, 'Refaccion', 'Sistema electrico', 10.00, 200.00, 2000.00),
(9, 7, 2, 'Refaccion', 'dfgdfgdfg', 1.00, 20.00, 20.00),
(10, 8, 1, 'Refaccion', 'fdgdfgdfgsdfgsdfgdf', 4.00, 40.00, 160.00),
(11, 9, 1, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(12, 10, 1, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(13, 10, 2, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(14, 10, 3, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(15, 10, 4, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(16, 11, 1, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(17, 11, 2, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(18, 11, 3, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(19, 11, 4, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(20, 12, 1, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(21, 12, 2, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(22, 12, 3, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(23, 12, 4, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(24, 12, 5, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(25, 13, 1, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(26, 13, 2, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(27, 13, 3, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(28, 13, 4, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(29, 13, 5, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(30, 14, 1, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(31, 14, 2, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(32, 14, 3, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(33, 14, 4, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(34, 14, 5, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(35, 15, 1, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(36, 15, 2, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(37, 15, 3, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(38, 15, 4, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(39, 15, 5, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(40, 16, 1, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(41, 16, 2, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(42, 17, 1, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(43, 18, 1, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(44, 19, 1, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(45, 20, 1, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(46, 21, 1, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(47, 21, 2, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(48, 21, 3, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(49, 22, 1, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(50, 23, 1, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(51, 23, 2, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(52, 24, 1, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(53, 24, 2, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(54, 24, 3, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(55, 24, 4, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(56, 25, 1, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(57, 25, 2, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(58, 25, 3, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(59, 25, 4, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(60, 25, 5, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(61, 26, 1, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(62, 26, 2, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(63, 26, 3, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(64, 27, 1, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(65, 27, 2, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(66, 27, 3, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(67, 28, 1, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(68, 28, 2, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(69, 28, 3, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(70, 28, 4, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(71, 29, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(72, 29, 2, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(73, 29, 3, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(74, 30, 1, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(75, 30, 2, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(76, 30, 3, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(77, 30, 4, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(78, 30, 5, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(79, 31, 1, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(80, 31, 2, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(81, 31, 3, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(82, 31, 4, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(83, 32, 1, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(84, 32, 2, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(85, 32, 3, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(86, 32, 4, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(87, 32, 5, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(88, 33, 1, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(89, 33, 2, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(90, 34, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(91, 34, 2, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(92, 34, 3, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(93, 34, 4, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(94, 34, 5, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(95, 35, 1, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(96, 35, 2, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(97, 35, 3, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(98, 35, 4, 'Refaccion', 'Pastillas de freno', 1.00, 650.00, 650.00),
(99, 35, 5, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(100, 36, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(101, 36, 2, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(102, 36, 3, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(103, 36, 4, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(104, 36, 5, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(105, 37, 1, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(106, 37, 2, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(107, 38, 1, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(108, 38, 2, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(109, 38, 3, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(110, 38, 4, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(111, 39, 1, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00),
(112, 39, 2, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(113, 39, 3, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(114, 39, 4, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(115, 40, 1, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(116, 41, 1, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(117, 41, 2, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(118, 41, 3, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(119, 41, 4, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(120, 42, 1, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(121, 42, 2, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(122, 42, 3, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(123, 42, 4, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(124, 43, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(125, 43, 2, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(126, 43, 3, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(127, 43, 4, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(128, 43, 5, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(129, 44, 1, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(130, 45, 1, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(131, 45, 2, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(132, 46, 1, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(133, 46, 2, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(134, 46, 3, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(135, 47, 1, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(136, 48, 1, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(137, 48, 2, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(138, 49, 1, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(139, 49, 2, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(140, 49, 3, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(141, 50, 1, 'Refaccion', 'Bujías (Juego)', 1.00, 400.00, 400.00),
(142, 50, 2, 'Refaccion', 'Filtro de aceite', 1.00, 150.00, 150.00),
(143, 50, 3, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(144, 50, 4, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(145, 50, 5, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(146, 51, 1, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(147, 52, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(148, 53, 1, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(149, 53, 2, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(150, 53, 3, 'Refaccion', 'Pastillas de freno', 2.00, 650.00, 1300.00),
(151, 53, 4, 'Servicio', 'Cambio de aceite', 2.00, 800.00, 1600.00),
(152, 54, 1, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(153, 54, 2, 'Servicio', 'Mano de obra general', 1.00, 500.00, 500.00),
(154, 54, 3, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(155, 54, 4, 'Servicio', 'Afinación mayor', 1.00, 1200.00, 1200.00),
(156, 54, 5, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(157, 55, 1, 'Servicio', 'Afinación mayor', 2.00, 1200.00, 2400.00),
(158, 55, 2, 'Servicio', 'Mano de obra general', 2.00, 500.00, 1000.00),
(159, 56, 1, 'Servicio', 'Cambio de aceite', 1.00, 800.00, 800.00),
(160, 56, 2, 'Refaccion', 'Filtro de aceite', 2.00, 150.00, 300.00),
(161, 57, 1, 'Refaccion', 'Amortiguadores delanteros', 2.00, 2500.00, 5000.00),
(162, 57, 2, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(163, 57, 3, 'Refaccion', 'Bujías (Juego)', 2.00, 400.00, 800.00),
(164, 58, 1, 'Refaccion', 'Amortiguadores delanteros', 1.00, 2500.00, 2500.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblusuarios`
--

CREATE TABLE `tblusuarios` (
  `IdUsuario` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Contrasena` varchar(255) NOT NULL,
  `Rol` varchar(50) NOT NULL DEFAULT 'Usuario',
  `Estatus` enum('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  `FechaRegistro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblusuarios`
--

INSERT INTO `tblusuarios` (`IdUsuario`, `Nombre`, `Contrasena`, `Rol`, `Estatus`, `FechaRegistro`) VALUES
(1, 'Administrador', '$2y$10$6hEEesL0fjb.mUKMHVwiXe9Hja5jaSDqg0LfwqQSywM6iMlaUSC8q', 'Administrador', 'Activo', '2025-11-23 22:54:32'),
(2, 'r.palos', '$2y$10$xgdjssFMEyslcnudpMbdK.6Tf.1LHII5P8sDLdZ7ZStQ/fp4BWGQ6', 'Usuario', 'Activo', '2025-11-23 23:00:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tblvehiculos`
--

CREATE TABLE `tblvehiculos` (
  `IdVehiculo` int(11) NOT NULL,
  `IdDependencia` int(11) NOT NULL,
  `Dependencia` varchar(150) NOT NULL,
  `Placa` varchar(10) NOT NULL,
  `Anio` year(4) DEFAULT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Marca` varchar(50) NOT NULL,
  `Modelo` varchar(50) NOT NULL,
  `Motor` varchar(100) DEFAULT NULL,
  `Serie` varchar(100) DEFAULT NULL,
  `Puertas` int(11) DEFAULT NULL,
  `Cilindros` int(11) DEFAULT NULL,
  `Direccion` varchar(50) DEFAULT NULL,
  `Transmision` varchar(50) DEFAULT NULL,
  `Tipo` varchar(50) DEFAULT NULL,
  `Estatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tblvehiculos`
--

INSERT INTO `tblvehiculos` (`IdVehiculo`, `IdDependencia`, `Dependencia`, `Placa`, `Anio`, `Color`, `Marca`, `Modelo`, `Motor`, `Serie`, `Puertas`, `Cilindros`, `Direccion`, `Transmision`, `Tipo`, `Estatus`) VALUES
(1, 101, 'Dirección de Finanzas', 'ABC-1234', '2018', 'Blanco', 'Nissan', 'Sentra', 'SR20DET-123', 'VIN1234567890ABCD', 4, 4, 'Hidráulica', 'Automática', 'Sedan', 'Activo'),
(2, 202, 'Secretaría de Obras', 'XYZ-5678', '2022', 'Rojo', 'Ford', 'Ranger', 'ECOBOOST-456', 'VIN0987654321EFGH', 2, 6, 'Asistida', 'Manual', 'Pick-up', 'En Taller'),
(3, 303, 'Coordinación de Logística', 'QWE-9012', '2015', 'Gris', 'VW', 'Jetta', 'EA888-789', 'VIN1122334455IJKL', 4, 5, 'Hidráulica', 'Automática', 'Sedan', 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tbldocumentosmaestro`
--
ALTER TABLE `tbldocumentosmaestro`
  ADD PRIMARY KEY (`IdDocumento`),
  ADD KEY `IdVehiculo` (`IdVehiculo`);

--
-- Indices de la tabla `tblproveedores`
--
ALTER TABLE `tblproveedores`
  ADD PRIMARY KEY (`IdProveedor`);

--
-- Indices de la tabla `tblserviciosdetalle`
--
ALTER TABLE `tblserviciosdetalle`
  ADD PRIMARY KEY (`IdDetalle`),
  ADD UNIQUE KEY `UQ_Documento_Partida` (`IdDocumento`,`Partida`);

--
-- Indices de la tabla `tblusuarios`
--
ALTER TABLE `tblusuarios`
  ADD PRIMARY KEY (`IdUsuario`);

--
-- Indices de la tabla `tblvehiculos`
--
ALTER TABLE `tblvehiculos`
  ADD PRIMARY KEY (`IdVehiculo`),
  ADD UNIQUE KEY `Placa` (`Placa`),
  ADD UNIQUE KEY `Serie` (`Serie`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tbldocumentosmaestro`
--
ALTER TABLE `tbldocumentosmaestro`
  MODIFY `IdDocumento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de la tabla `tblproveedores`
--
ALTER TABLE `tblproveedores`
  MODIFY `IdProveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tblserviciosdetalle`
--
ALTER TABLE `tblserviciosdetalle`
  MODIFY `IdDetalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT de la tabla `tblusuarios`
--
ALTER TABLE `tblusuarios`
  MODIFY `IdUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tblvehiculos`
--
ALTER TABLE `tblvehiculos`
  MODIFY `IdVehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tbldocumentosmaestro`
--
ALTER TABLE `tbldocumentosmaestro`
  ADD CONSTRAINT `tbldocumentosmaestro_ibfk_1` FOREIGN KEY (`IdVehiculo`) REFERENCES `tblvehiculos` (`IdVehiculo`);

--
-- Filtros para la tabla `tblserviciosdetalle`
--
ALTER TABLE `tblserviciosdetalle`
  ADD CONSTRAINT `tblserviciosdetalle_ibfk_1` FOREIGN KEY (`IdDocumento`) REFERENCES `tbldocumentosmaestro` (`IdDocumento`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
