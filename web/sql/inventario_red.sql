-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 05-06-2026 a las 22:20:05
-- Versión del servidor: 10.11.14-MariaDB-0ubuntu0.24.04.1
-- Versión de PHP: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inventario_red`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `almacen`
--

CREATE TABLE `almacen` (
  `id` int(11) UNSIGNED NOT NULL,
  `Proceso` varchar(100) DEFAULT NULL,
  `Descripcion` text DEFAULT NULL,
  `Cod` varchar(50) DEFAULT NULL,
  `Rotacion` varchar(50) DEFAULT NULL,
  `Stock_Antiguo` int(11) DEFAULT NULL,
  `Codigo_SIESA` varchar(50) DEFAULT NULL,
  `Stock_Semana` int(11) DEFAULT NULL,
  `Faltante` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `almacen`
--

INSERT INTO `almacen` (`id`, `Proceso`, `Descripcion`, `Cod`, `Rotacion`, `Stock_Antiguo`, `Codigo_SIESA`, `Stock_Semana`, `Faltante`) VALUES
(1, 'Montacargas', 'CBL:RF,RPTNC-N MALE STR,LMR-240,68\"', 'CBLRD', 'Alta', 8, 'SB-A-CBLRD', 14, -6),
(2, 'Montacargas', 'Convertidor DC-DC Buck 48V a 24V 120W', 'E20', 'Alta', 5, 'SB-A-E20', 1, 4),
(3, 'Montacargas', 'ANTENNA-SLIM RFID,10.8\"x 8.4\"US', 'AN610', 'Alta', 3, 'SB-A-AN610', 0, 3),
(4, 'Montacargas', 'Cargador USB doble', 'NC1', 'Alta', 4, 'SB-A-NC1', 0, 4),
(5, 'Montacargas', 'DC-DC CONVERTER 12V-24V 120-240W', 'E21', 'Alta', 4, 'SB-A-E21', 2, 2),
(6, 'Montacargas', 'IREADER RFID ZEBRA FX9600', 'RRFID', 'Muy Baja', 2, 'SB-MB-RRFID', 2, 0),
(7, 'Montacargas', 'Conversor DC Buck LM2596 doble', 'E19', 'Media', 5, 'SB-A-E19', 7, -2),
(8, 'Enfardado/Ensacado - P&A', 'Válvula 3/2 DE 1/4', 'N13', 'Media', 2, 'SB-M-N13', 1, 1),
(9, 'Enfardado/Ensacado - P&A', 'Plc unitronics jazz', 'E2', 'Baja', 1, 'SB-A-E2', 0, 1),
(10, 'Enfardado/Ensacado - P&A', 'Sensor Final De Carrera 1 Cable', 'N17', 'Alta', 3, 'SB-A-N17', 3, 0),
(11, 'Enfardado/Ensacado - P&A', 'Kit Printhead 203 dpi ZE511-4 RH & LH', 'KPH511', 'Alta', 4, 'SB-A-KPH', 4, 0),
(12, 'Enfardado/Ensacado - P&A', 'Kit Printhead 203 dpi ZE500-4 RH & LH', 'KPH500', 'Alta', 3, 'SB-A-KPH', 6, -3),
(13, 'Enfardado/Ensacado - P&A', 'Kit Platen Roller ZE500-4 RH & L', 'KPR072', 'Alta', 3, 'SB-A-KPR', 5, -2),
(14, 'Enfardado/Ensacado - P&A', 'Sensor Inductivo Enbobinado', 'E3', 'Alta', 1, 'SB-A-E3', 1, 0),
(15, 'Enfardado/Ensacado - P&A', 'Capacitor', 'E7', 'Alta', 1, 'SB-A-E7', 1, 0),
(16, 'Enfardado/Ensacado - P&A', 'Rele pastilla', 'E9', 'Alta', 1, 'SB-A-E9', 1, 0),
(17, 'Enfardado/Ensacado - P&A', 'Unidad De Mto Neumatico', 'N19', 'Media', 3, 'SB-M-N19', 1, 2),
(18, 'Enfardado/Ensacado - P&A', 'Racor Rectos De 1/4 X 8Mm', 'N5', 'Alta', 3, 'SB-A-N5', 9, -6),
(19, 'Enfardado/Ensacado - P&A', 'Racor Codo De 1/8 X 8Mm', 'N4', 'Alta', 3, 'SB-A-N4', 3, 0),
(20, 'Enfardado/Ensacado - P&A', 'Pistas', 'M1', 'Alta', 2, 'SB-A-M1', 0, 2),
(21, 'Enfardado/Ensacado - P&A', 'Base Sensor De Tamplow', 'M32', 'Media', 1, 'SB-A-M32', 1, 0),
(22, 'Enfardado/Ensacado - P&A', 'Sensor Aplicador Supresor Fondos', 'E5', 'Alta', 3, 'SB-A-E5', 2, 1),
(23, 'Enfardado/Ensacado - P&A', 'Sensor Producto', 'E4', 'Alta', 3, 'SB-A-E4', 2, 1),
(24, 'Enfardado/Ensacado - P&A', 'Eyector', 'N14', 'Alta', 1, 'SB-A-N14', 3, -2),
(25, 'Enfardado/Ensacado - P&A', 'Flauta', 'M23', 'Alta', 2, 'SB-A-M23', 2, 0),
(26, 'Enfardado/Ensacado - P&A', 'Tamplabow', 'N22', 'Alta', 2, 'SB-A-N22', 2, 0),
(27, 'Enfardado/Ensacado - P&A', 'Mts Manguera De 6Mm', 'N11', 'Alta', 5, 'SB-A-N11', 0, 5),
(28, 'Enfardado/Ensacado - P&A', 'Racor Reguladores De Velocidad De 1/8 X 6Mm', 'N15', 'Alta', 3, 'SB-A-N15', 0, 3),
(29, 'Enfardado/Ensacado - P&A', 'Valvula 5/2 1/8 medio dev. r/elect 24V DC', 'N12', 'Alta', 3, 'SB-A-N12', 3, 0),
(30, 'Enfardado/Ensacado - P&A', 'Oring', 'N30', 'Alta', 2, 'SB-A-N30', 5, -3),
(31, 'Enfardado/Ensacado - P&A', 'Racor Codo De 1/8 X 6Mm', 'N3', 'Alta', 5, 'SB-A-N3', 0, 5),
(32, 'Enfardado/Ensacado - P&A', 'Mts Manguera De 8Mm', 'N10', 'Alta', 16, 'SB-A-N10', 0, 16),
(33, 'Enfardado/Ensacado - P&A', 'Resortes', 'M19', 'Alta', 11, 'SB-A-M19-M', 0, 11),
(34, 'Enfardado/Ensacado - P&A', 'Pin Candado', 'M29', 'Alta', 13, 'SB-A-M29', 8, 5),
(35, 'Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-1.0 A', 'E18', 'Alta', 13, 'SB-A-E18', 21, -8),
(36, 'Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-5.0 A', 'E22', 'Alta', 18, 'SB-A-E22', 9, 9),
(37, 'Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-2.0 A', 'E24', 'Alta', 18, 'SB-A-E24', 0, 18),
(38, 'Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-0.5 A', 'E17', 'Alta', 19, 'SB-A-E17', 16, 3),
(39, 'Enfardado/Ensacado - P&A', 'Fusible de vidrio - 1/2\"-10 A', 'N1', 'Baja', 2, 'SB-A-N1', 3, -1),
(40, 'Enfardado/Ensacado - P&A', 'Cable gpio', 'NC2', 'Media', 2, 'SB-A-NC2', 3, -1),
(41, 'Enfardado/Ensacado - P&A', 'Resistencia 2.2k', 'NC3', 'Alta', 10, 'SB-A-NC3', 0, 10),
(42, 'Enfardado/Ensacado - P&A', 'Resistencia 4.7k', 'NC4', 'Alta', 10, 'SB-A-NC4', 10, 0),
(43, 'Enfardado/Ensacado - P&A', 'Resistencia 10k', 'NC5', 'Alta', 10, 'SB-A-NC5', 20, -10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ap`
--

CREATE TABLE `ap` (
  `IP` varchar(45) NOT NULL,
  `Ubicacion` varchar(150) DEFAULT NULL,
  `Serial` varchar(100) DEFAULT NULL,
  `MAC` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ap`
--

INSERT INTO `ap` (`IP`, `Ubicacion`, `Serial`, `MAC`) VALUES
('10.2.2.2', 'cancha', '12345', 'ee:ee:eee'),
('10.3.24.201', 'Elevador 101', 'HH80A2CWHFE', 'F4:1E:57:67:3B:7F'),
('10.3.24.202', 'Montacargas 102', 'HDA08A4Y079', '18:FD:74:CE:A0:DD'),
('10.3.24.203', 'Royal', 'HH80A0TPH2X', 'F4:1E:57:66:32:D8'),
('10.3.24.204', 'Elevador 104', 'HDA083JCHCY', '18:FD:74:CE:9B:84'),
('10.3.24.205', 'Elevador 105', 'HDA083JCHCY', '18:FD:74:CE:9B:84'),
('10.3.24.206', 'Montacargas 106', 'HCQ082HJDSQ', '18:FD:74:30:55:B1'),
('10.3.24.207', 'Elevador 107', 'A631091142DD', 'B8:69:F4:F4:DD:B2'),
('10.3.24.208', 'Elevador 108', 'HE108G2WRMM', '48:A9:8A:36:6B:C5'),
('10.3.24.209', 'Montacargas 109', 'HDA08DBY789', '18:FD:74:CE:6F:9E'),
('10.3.24.210', 'Montacargas 110', 'B8DE0D7D101B', '08:55:31:18:BB:C6'),
('10.3.24.211', 'Montacargas 111', 'HCQ08DXVQX3', '18:FD:74:30:5D:70'),
('10.3.24.212', 'Montacargas 112', 'HDA08DVGBYD', '18:FD:74:CE:A2:46'),
('10.3.24.213', 'Elevador 113', 'HCQ0887H42T', '18:FD:74:30:55:83'),
('10.3.24.214', 'Elevador 114', 'HDA08BCK3SG', '18:FD:74:CE:9E:E4'),
('10.3.24.215', 'Elevador 115', 'HCQ085FPG2C', '18:FD:74:35:1B:A4'),
('10.3.24.220', 'Impresora Despacho', 'BED60B75CA11', 'C4:AD:34:8C:65:E3');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aviso_mantenimiento`
--

CREATE TABLE `aviso_mantenimiento` (
  `id` int(11) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `fecha_actualizacion` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `aviso_mantenimiento`
--

INSERT INTO `aviso_mantenimiento` (`id`, `mensaje`, `fecha_actualizacion`) VALUES
(1, '- Aislar AP´s del chasis, no debe tener continuidad el ap con la masa del elevador', '2026-03-13 18:25:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dispositivos`
--

CREATE TABLE `dispositivos` (
  `IP` varchar(45) NOT NULL,
  `Nombre` varchar(150) DEFAULT NULL,
  `Ubicacion` varchar(150) DEFAULT NULL,
  `No_Maquina` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etiquetadoras`
--

CREATE TABLE `etiquetadoras` (
  `IP_Impresora` varchar(45) NOT NULL,
  `No_linea` varchar(50) DEFAULT NULL,
  `Serial` varchar(100) DEFAULT NULL,
  `Activo_Fijo` varchar(100) DEFAULT NULL,
  `Serial_Aplicador` varchar(100) DEFAULT NULL,
  `Modelo` varchar(50) DEFAULT NULL,
  `Observaciones` text DEFAULT NULL,
  `MAC` varchar(17) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `etiquetadoras`
--

INSERT INTO `etiquetadoras` (`IP_Impresora`, `No_linea`, `Serial`, `Activo_Fijo`, `Serial_Aplicador`, `Modelo`, `Observaciones`, `MAC`) VALUES
('10.3.24.230', 'Backup #1', '0000', '0805', 'GAB2025-9', 'ZE500', '', '00:00:00:00:00:00'),
('10.3.24.231', 'Backup #2', 'ZBR8757410', '0811', 'Pas1-ze511-2023-3', 'ZE500', 'Activo', '00:07:4d:85:a0:a2'),
('10.3.24.232', 'Backup #3', 'ZBR8401931', '0800', 'GAB2025-0', 'ZE500', '', '00:07:4D:80:34:0B'),
('10.3.24.233', 'Backup #4', '64J174500104', '0809', 'GAB2025-9', 'ZE500', '', '00:07:4D:80:34:4A'),
('10.3.24.80', '#1', 'E4J225100116', '0803', 'GAB2025-2', 'ZE511', '', '00:07:4D:EF:0B:76'),
('10.3.24.81', '#2', 'ZBR8402039', '0804', 'GAB2025-3', 'ZE500', 'Activo', '00:07:4D:80:34:77'),
('10.3.24.82', '#3', '67J175000106', '0802', 'PAP2022-1', 'ZE500', '', '00:07:4D:80:34:1C'),
('10.3.24.83', '#4', '67J181400075', '0806', 'GAB2025-1', 'ZE500', 'Activo', '00:07:4D:85:85:C5'),
('10.3.24.84', '#5', 'ZBR8317122', '0819', 'GAB2025-7', 'ZE500', 'Activo', '00:07:4D:7E:E8:C2'),
('10.3.24.85', '#6', 'E4J244600521', '0817', 'GAB2025-4', 'ZE511', '', '60:95:32:36:DF:38'),
('10.3.24.86', 'DUPLEX #1', 'E4J225100124', '0801', 'PAS1.1-ZE511-2023 4', 'ZE511', '', '00:07:4D:EF:03:E2'),
('10.3.24.87', 'DUPLEX #3', 'E4J225100125', '0808', 'pas1 ZE511 2023-2', 'ZE511', '', '00:07:4D:80:34:0B'),
('10.3.24.89', 'DUPLEX #2', 'ZBR8757363', '0810', 'GAB2025-8', 'ZE500', '', '00:07:4D:85:A0:73'),
('10.3.24.90', '#10', 'E4J224000116', '0807', 'Pas1-ze511-2023-1', 'ZE511', '', '00:07:4D:E1:EF:27'),
('10.3.24.91', '#0', '67J174500105', '0818', 'GAB2025-6', 'ZE500', '', '00:07:4D:56:05:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `etq_activos`
--

CREATE TABLE `etq_activos` (
  `Activo_Fijo` varchar(10) NOT NULL,
  `Serial` varchar(50) DEFAULT NULL,
  `Modelo` varchar(50) NOT NULL,
  `MAC` varchar(17) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `etq_activos`
--

INSERT INTO `etq_activos` (`Activo_Fijo`, `Serial`, `Modelo`, `MAC`) VALUES
('0800', 'ZBR8401931', 'ZE500', '00:07:4D:80:34:0B'),
('0801', 'E4J225100124', 'ZE511', '00:07:4D:EF:03:E2'),
('0803', 'E4J225100116', 'ZE511', '00:07:4D:EF:0B:76'),
('0804', 'ZBR8402039', 'ZE500', '00:07:4D:80:34:77'),
('0808', 'E4J225100125', 'ZE511', '00:07:4D:80:34:0B'),
('0806', '67J181400075', 'ZE500', '00:07:4D:85:85:C5'),
('0819', 'ZBR8317122', 'ZE500', '00:07:4D:7E:E8:C2'),
('0817', 'E4J244600521', 'ZE511', '60:95:32:36:DF:38'),
('0810', 'ZBR8757363', 'ZE500', '00:07:4D:85:A0:73'),
('0805', '0000000000000', 'ZE500', '00:00:00:00:00:00'),
('0811', 'ZBR8757410', 'ZE500', '00:07:4d:85:a0:a2'),
('0818', '67J174500105', 'ZE500', '00:07:4D:56:05:38'),
('0809', '64J174500104', 'ZE500', '00:07:4D:80:34:4A'),
('0807', 'E4J224000116', 'ZE511', '00:07:4D:E1:EF:27'),
('0802', '67J175000106', 'ZE500', '00:07:4D:80:34:1C');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id` int(11) NOT NULL,
  `grupo` enum('print_apply','wms') NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `realizado` tinyint(1) NOT NULL DEFAULT 0,
  `tecnico` varchar(100) DEFAULT NULL,
  `anotacion` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id`, `grupo`, `nombre`, `realizado`, `tecnico`, `anotacion`, `updated_at`) VALUES
(1, 'print_apply', 'Línea paqueteo #1', 1, 'Jose Ruiz', 'limpieza de rodillos,cabezal y aplicador, se ajustan parámetros de impresión.', '2026-03-13 11:11:25'),
(2, 'print_apply', 'Línea paqueteo #2', 1, 'Richard Prado', 'Se realiza mtto general, se lubrican partes moviles, se quita pegostre de etiqueta y se utiliza traba roscas en el cilindro para fijar, se deja operativo', '2026-03-04 18:47:05'),
(3, 'print_apply', 'Línea paqueteo #3', 1, 'Jose Ruiz', 'limpieza de rodillos,cabezal y aplacador, se ajustan parámetros de impresión.', '2026-03-13 14:27:52'),
(4, 'print_apply', 'Línea paqueteo #4', 1, 'Jose Ruiz', 'limpieza de cabezal, rodillos y aplicador, calibración y ajuste de insumos y parámetros de impresión.', '2026-03-21 07:18:55'),
(5, 'print_apply', 'Línea paqueteo #5', 0, NULL, NULL, '2026-02-24 04:23:01'),
(6, 'print_apply', 'Línea paqueteo #6', 1, 'Richard Prado', 'Se realiza mtto general, se arregla base de flauta, se ajusta tornilleria suelta y se lubrica piston', '2026-02-26 06:49:52'),
(7, 'print_apply', 'Línea paqueteo #0', 1, 'Juan Vargas', 'se realiza mantenimiento general, se realiza sopletiado y limpieza, se retira exceso de basura y restos de etiquetas', '2026-03-12 05:26:38'),
(8, 'print_apply', 'Línea paqueteo #10', 1, 'Juan Vargas', 'se realiza mantenimiento general, se limpian partes y se retira exceso de basura y restos de etiquetas', '2026-03-12 05:25:58'),
(9, 'print_apply', 'Línea Duplex #1', 0, NULL, NULL, '2026-02-24 04:23:01'),
(10, 'print_apply', 'Línea Duplex #2', 1, 'Adriana Betancourt', 'mantenimiento general, limpieza y lubricación de piezas. (sensor de cierre tapa de impresora dañado)', '2026-03-18 14:15:42'),
(11, 'print_apply', 'Línea Duplex #3', 0, NULL, NULL, '2026-02-24 04:23:01'),
(12, 'wms', 'Elevador 101', 0, NULL, NULL, '2026-02-24 04:23:01'),
(13, 'wms', 'Montacargas 102', 0, NULL, NULL, '2026-02-24 04:23:01'),
(14, 'wms', 'Montacargas 103', 1, 'Jose Ruiz', 'se realiza mantenimiento general, limpieza y ajuste de cableado y antena.', '2026-03-17 10:04:10'),
(15, 'wms', 'Elevador 104', 0, NULL, NULL, '2026-02-24 04:23:01'),
(16, 'wms', 'Elevador 105', 0, NULL, NULL, '2026-02-24 04:23:01'),
(17, 'wms', 'Montacargas 106', 0, NULL, NULL, '2026-02-24 04:23:01'),
(18, 'wms', 'Elevador 107', 0, NULL, NULL, '2026-02-24 04:23:01'),
(19, 'wms', 'Elevador 108', 0, NULL, NULL, '2026-02-24 04:23:01'),
(20, 'wms', 'Montacargas 109', 1, 'Adriana Betancourt', 'Limpieza general, revisión eléctrica, cambio de caja dexon', '2026-03-02 08:34:16'),
(21, 'wms', 'Montacargas 110', 0, NULL, '13 marzo se realizo cambio de cable.', '2026-03-13 23:28:57'),
(22, 'wms', 'Montacargas 111', 1, 'Juan Vargas', 'se realiza revision electrica, se limpian componentes, se debe aislar el AP programado para el dia jueves 12', '2026-03-12 04:00:45'),
(23, 'wms', 'Montacargas 112', 0, NULL, NULL, '2026-02-24 04:23:01'),
(24, 'wms', 'Elevador 113', 1, 'Adriana Betancourt', 'Limpieza general, revisión eléctrica, Nota: No hay pachas, se hace adaptación temporal.', '2026-03-05 07:33:13'),
(25, 'wms', 'Elevador 114', 0, NULL, NULL, '2026-02-24 04:23:01'),
(26, 'wms', 'Elevador 115', 1, 'Jose Ruiz', 'se realiza mantenimiento general, limpieza y ajuste de tornilleria de los dispositivos de red,cajas y antena.', '2026-03-20 06:23:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos_historial`
--

CREATE TABLE `mantenimientos_historial` (
  `id` int(11) NOT NULL,
  `mantenimiento_id` int(11) NOT NULL,
  `realizado` tinyint(1) NOT NULL,
  `tecnico` varchar(255) DEFAULT NULL,
  `anotacion` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `mantenimientos_historial`
--

INSERT INTO `mantenimientos_historial` (`id`, `mantenimiento_id`, `realizado`, `tecnico`, `anotacion`) VALUES
(1, 1, 1, 'Richard Prado', NULL),
(2, 2, 0, NULL, NULL),
(3, 3, 1, 'Adriana Betancourt', NULL),
(4, 4, 0, NULL, NULL),
(5, 5, 1, 'Richard Prado', NULL),
(6, 6, 0, NULL, NULL),
(7, 7, 1, 'Adriana Betancourt', NULL),
(8, 8, 0, NULL, NULL),
(9, 9, 1, 'Jose Ruiz', NULL),
(10, 10, 1, 'Jose Ruiz', NULL),
(11, 11, 0, NULL, NULL),
(12, 12, 1, 'Adriana Betancourt', NULL),
(13, 13, 1, 'Adriana Betancourt', NULL),
(14, 14, 1, 'Juan Vargas', NULL),
(15, 15, 1, 'Adriana Betancourt', NULL),
(16, 16, 1, 'Jose Ruiz', NULL),
(17, 17, 1, 'Jose Ruiz', NULL),
(18, 18, 0, NULL, NULL),
(19, 19, 1, 'Jose Ruiz', NULL),
(20, 20, 1, 'Richard Prado', NULL),
(21, 21, 1, 'Richard Prado', NULL),
(22, 22, 0, NULL, NULL),
(23, 23, 1, 'Adriana Betancourt', NULL),
(24, 24, 1, 'Richard Prado', NULL),
(25, 25, 0, NULL, NULL),
(26, 26, 1, 'Juan Vargas', NULL),
(27, 27, 0, NULL, NULL),
(28, 1, 1, 'Richard Prado', NULL),
(29, 2, 0, NULL, NULL),
(30, 3, 1, 'Adriana Betancourt', NULL),
(31, 4, 0, NULL, NULL),
(32, 5, 1, 'Richard Prado', NULL),
(33, 6, 1, 'Adriana Betancourt', NULL),
(34, 7, 1, 'Adriana Betancourt', NULL),
(35, 8, 0, NULL, NULL),
(36, 9, 1, 'Jose Ruiz', NULL),
(37, 10, 1, 'Adriana Betancourt', NULL),
(38, 11, 1, 'Adriana Betancourt', NULL),
(39, 12, 1, 'Adriana Betancourt', NULL),
(40, 13, 1, 'Adriana Betancourt', NULL),
(41, 14, 1, 'Juan Vargas', NULL),
(42, 15, 1, 'Adriana Betancourt', NULL),
(43, 16, 1, 'Jose Ruiz', NULL),
(44, 17, 1, 'Adriana Betancourt', NULL),
(45, 18, 1, 'Jose Ruiz', NULL),
(46, 19, 1, 'Jose Ruiz', NULL),
(47, 20, 1, 'Richard Prado', NULL),
(48, 21, 1, 'Richard Prado', NULL),
(49, 22, 1, 'Jose Ruiz', 'cambio de caja'),
(50, 23, 1, 'Adriana Betancourt', NULL),
(51, 24, 1, 'Richard Prado', NULL),
(52, 25, 1, 'Jose Ruiz', 'ajuste de reader y caja metálica'),
(53, 26, 1, 'Juan Vargas', NULL),
(54, 27, 1, 'Richard Prado', 'Se etiqueta y se deja operativo'),
(55, 1, 1, 'Adriana Betancourt', 'Limpieza, lubricación de piezas, ajustes de parámetros y revisión eléctrica'),
(56, 2, 1, 'Richard Prado', 'Mtto general '),
(57, 3, 1, 'Jose Ruiz', 'limpieza, reparación de botón de encendido, cambio de fusible de entrada y mantenimiento general'),
(58, 4, 1, 'Richard Prado', 'enfardadora mala, por eso se hizo mtto'),
(59, 5, 1, 'Adriana Betancourt', 'Limpieza, lubricación de piezas, ajustes de parámetros y revisión eléctrica'),
(60, 6, 1, 'Juan Vargas', 'Mantenimiento General'),
(61, 7, 1, 'Richard Prado', NULL),
(62, 8, 1, 'Adriana Betancourt', 'Limpieza, lubricación de piezas y revisión eléctrica'),
(63, 9, 1, 'Juan Vargas', 'cambio de maquina '),
(64, 10, 1, 'Adriana Betancourt', 'Limpieza general, cabezal, sensores, ajustes de parámetros y lubricación de piezas'),
(65, 11, 1, 'Jose Ruiz', 'limpieza y ajuste de parámetros de impresion'),
(66, 12, 1, 'Richard Prado', 'Se corrige todo el cableado eléctrico, se endereza y se reestructura la caja metálica, se aísla el AP del chasis y se instala AP configurado por TI'),
(67, 13, 1, 'Adriana Betancourt', 'limpieza, revisión conexión eléctrica'),
(68, 14, 1, 'Adriana Betancourt', 'Limpieza de cajas, cambio de antena y path cord'),
(69, 15, 1, 'Adriana Betancourt', 'limpieza, revisión en la conexión eléctrica, cambio de path cord, tensado de cable'),
(70, 16, 1, 'Juan Vargas', 'limpieza general, revision antena por fallas de lectura, se tensiona cable del sistema'),
(71, 17, 1, 'Adriana Betancourt', 'limpieza general, revisión eléctrica, cambio de path cord, pacha y antena'),
(72, 18, 1, 'Adriana Betancourt', 'limpieza general, revisión eléctrica, cambio de path cord, fusileras y ajustes en antena'),
(73, 19, 1, 'Richard Prado', 'limpieza general, reponchado electrico, cambio defusilera y reparacion de antena'),
(74, 20, 1, 'Adriana Betancourt', 'Path cord, fusileras'),
(75, 21, 1, 'Adriana Betancourt', 'Cambio de caja Dexon, path cord, fusileras'),
(76, 22, 1, 'Jose Ruiz', 'se realiza limpieza y mantenimiento de la antena, regleta, conexiones eléctricas y de red.'),
(77, 23, 1, 'Jose Ruiz', 'limpieza, mantenimiento de antena y dispositivos de red y eléctricos. '),
(78, 24, 1, 'Richard Prado', 'Mtto general, se cambia toda la tornilleria de caja, se instala caja nueva plastica'),
(79, 25, 1, 'Juan Vargas', '\r\n'),
(80, 26, 1, 'Jose Ruiz', 'limpieza, mantenimiento de antena y dispositivos de red y eléctricos. '),
(81, 27, 1, 'Adriana Betancourt', 'Sistema Retirado del equipo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','logistica','tecnico') NOT NULL DEFAULT 'tecnico',
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `rol`, `fecha_creacion`, `activo`) VALUES
(1, 'admin', '$2y$10$IfevA497Oiz.0gEl3Y7k9.J12d3CVgq.8AkROVlwTebjRe9W7AWrK', 'admin', '2026-01-30 12:26:42', 1),
(2, 'logistica', '$2y$10$BD1MefCMRiHsayyYdvcc0eBB9bMeVp05A7Tx.HcIgp7ijdQhjvkX6', 'logistica', '2026-01-30 12:26:42', 1),
(3, 'tecnico', '$2y$10$BD1MefCMRiHsayyYdvcc0eBB9bMeVp05A7Tx.HcIgp7ijdQhjvkX6', 'tecnico', '2026-01-30 12:26:42', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `wms`
--

CREATE TABLE `wms` (
  `IP_Reader` varchar(45) NOT NULL,
  `No_Maquina` varchar(50) DEFAULT NULL,
  `Tipo` varchar(100) DEFAULT NULL,
  `Ingreso` varchar(100) DEFAULT NULL,
  `Serial` varchar(100) DEFAULT NULL,
  `Activo` varchar(10) DEFAULT NULL,
  `IP_AP` varchar(45) DEFAULT NULL,
  `Pass_Reader` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `wms`
--

INSERT INTO `wms` (`IP_Reader`, `No_Maquina`, `Tipo`, `Ingreso`, `Serial`, `Activo`, `IP_AP`, `Pass_Reader`) VALUES
('10.3.24.101', '9251', 'Elevador', 'FX7500F8973B', '19059010507534', '0827', '10.3.24.201', 'Servib2023+'),
('10.3.24.102', '5953', 'Montacargas', 'FX9600842726', '25205010550270', '0832', '10.3.24.202', 'Servib2023+'),
('10.3.24.103', 'Royal', 'Montacargas', 'FX96005FA49F', '21329010552994', NULL, NULL, NULL),
('10.3.24.104', '4311', 'Elevador', 'FX9600F2B231', '18168010504078', '0836', '10.3.24.204', 'Servib2023+'),
('10.3.24.105', '9911', 'Elevador', 'FX7500743598', '23173010557345', '0820', '10.3.24.205', 'Servib2023+'),
('10.3.24.106', '8141', 'Montacargas', 'FX7500F3BA1F', '18246010509126', '0828', '10.3.24.206', 'Servib2023+'),
('10.3.24.107', '0141', 'Elevador', 'FX9600F43B3D', '18267010511489', '0837', '10.3.24.207', 'Servib2023+'),
('10.3.24.108', '1191', 'Elevador', 'FX75007435A9', '23173010557344', '0821', '10.3.24.208', 'Servib2023+'),
('10.3.24.109', '2422', 'Montacargas', 'FX9600711096', '23078010550027', '0838', '10.3.24.209', 'Servib2023+'),
('10.3.24.110', '8151', 'Montacargas', 'FX9600FCBA46', '20304010557006', '0823', '10.3.24.210', 'Servib2023+'),
('10.3.24.111', '5881', 'Montacargas', 'FX9600F2B5AF', '18168010508958', '0831', '10.3.24.211', 'Servib2023+'),
('10.3.24.112', '2441', 'Montacargas', 'FX750074357F', '23173010557346', '0829', '10.3.24.212', 'Servib2023+'),
('10.3.24.113', '6361', 'Elevador', 'FX7500F3BA32', '18246010509128', '0822', '10.3.24.213', 'Servib2023+'),
('10.3.24.114', '3621', 'Elevador', 'FX96005FA41C', '21329010553001', '0835', '10.3.24.214', 'Servib2023+'),
('10.3.24.115', '8601', 'Elevador', 'FX9600F13A7F', '18070010501299', '0824', '10.3.24.215', 'Servib2023+'),
('10.3.24.116', '2551', 'Elevador', 'FX9600F69E57', '18345010507343', '0830', '10.3.24.216', 'Servib2023+');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `wms_activos`
--

CREATE TABLE `wms_activos` (
  `id` int(11) NOT NULL,
  `Hostname` varchar(50) NOT NULL,
  `Serial` varchar(50) NOT NULL,
  `Activo` varchar(20) DEFAULT NULL,
  `Notas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `wms_activos`
--

INSERT INTO `wms_activos` (`id`, `Hostname`, `Serial`, `Activo`, `Notas`) VALUES
(1, 'FX7500F8973B', '19059010507534', '0827', NULL),
(2, 'FX9600F05A79', '17351010501772', '0826', NULL),
(3, 'FX96005FA49F', '21329010552994', '0825', NULL),
(4, 'FX9600F2B231', '18168010504078', '0836', ''),
(5, 'FX7500743598', '23173010557345', '0820', NULL),
(6, 'FX7500F3BA1F', '18246010509126', '0828', NULL),
(7, 'FX9600F43B3D', '18267010511489', '0837', ''),
(8, 'FX75007435A9', '23173010557344', '0821', NULL),
(9, 'FX9600711096', '23078010550027', '0838', ''),
(10, 'FX9600FCBA46', '20304010557006', '0823', NULL),
(11, 'FX9600F2B5AF', '18168010508958', '0831', ''),
(12, 'FX750074357F', '23173010557346', '0829', NULL),
(13, 'FX7500F3BA32', '18246010509128', '0822', NULL),
(14, 'FX96005FA41C', '21329010553001', '0835', ''),
(15, 'FX9600F13A7F', '18070010501299', '0824', NULL),
(16, 'FX9600F69E57', '18345010507343', '0830', NULL),
(17, 'FX9600842726', '25205010550270', '0832', NULL),
(18, 'FX9600F69E86', '18345010507556', '0834', NULL),
(19, 'FX7500743575', '23173010557347', '0833', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `almacen`
--
ALTER TABLE `almacen`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ap`
--
ALTER TABLE `ap`
  ADD PRIMARY KEY (`IP`);

--
-- Indices de la tabla `aviso_mantenimiento`
--
ALTER TABLE `aviso_mantenimiento`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indices de la tabla `dispositivos`
--
ALTER TABLE `dispositivos`
  ADD PRIMARY KEY (`IP`);

--
-- Indices de la tabla `etiquetadoras`
--
ALTER TABLE `etiquetadoras`
  ADD PRIMARY KEY (`IP_Impresora`);

--
-- Indices de la tabla `etq_activos`
--
ALTER TABLE `etq_activos`
  ADD PRIMARY KEY (`Activo_Fijo`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mantenimientos_historial`
--
ALTER TABLE `mantenimientos_historial`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Indices de la tabla `wms`
--
ALTER TABLE `wms`
  ADD PRIMARY KEY (`IP_Reader`);

--
-- Indices de la tabla `wms_activos`
--
ALTER TABLE `wms_activos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `almacen`
--
ALTER TABLE `almacen`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT de la tabla `aviso_mantenimiento`
--
ALTER TABLE `aviso_mantenimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `mantenimientos_historial`
--
ALTER TABLE `mantenimientos_historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `wms_activos`
--
ALTER TABLE `wms_activos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
