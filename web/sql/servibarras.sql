-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-08-2025 a las 21:34:29
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `servibarras`
--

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
('10.3.24.203', 'Royal', '', ''),
('10.3.24.204', 'Elevador 104', 'HDA083JCHCY', '18:FD:74:CE:9B:84'),
('10.3.24.206', 'Montacargas 111', 'HCQ08DXVQX3', '18:FD:74:30:5D:70'),
('10.3.24.208', 'Elevador 108', 'HCQ0887H42T', '18:FD:74:30:55:83'),
('10.3.24.210', 'Elevador 101', 'BED709E7B585', 'B8:69:F4:78:56:A6'),
('10.3.24.211', 'Impresora Despacho', 'BED60B75CA11', ''),
('10.3.24.212', 'Elevador 107', 'A631091142DD', 'B8:69:F4:F4:DD:B2'),
('10.3.24.215', 'Elevador 115', 'HCQ085FPG2C', '18:FD:74:35:1B:A4'),
('10.3.24.216', 'Elevador 114', '7DF2094BE63C', 'B8:69:F4:3A:F9:A3'),
('10.3.24.224', 'Montacargas 110', 'HDE087B55P0', '18:FD:74:F9:C2:5B'),
('10.3.24.226', 'Elevador 113', 'HE108G2WRMM', '48:A9:8A:36:6B:C5'),
('10.3.24.230', 'Montacargas 106', 'HCQ082HJDSQ', '18:FD:74:30:55:B1'),
('10.3.24.231', 'Montacargas 112', 'HDA08DVGBYD', '18:FD:74:CE:A2:46'),
('10.3.24.234', 'Montacargas 102', 'HDA08A4Y079', '18:FD:74:CE:A0:DD'),
('10.3.24.235', 'Montacargas 109', 'HDA08DBY789', '18:FD:74:CE:6F:9E'),
('10.3.24.236', 'Elevador 105', 'HDA081EV73E', '18:FD:74:CE:9E:CA');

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

--
-- Volcado de datos para la tabla `dispositivos`
--

INSERT INTO `dispositivos` (`IP`, `Nombre`, `Ubicacion`, `No_Maquina`) VALUES
('10.3.24.230', 'PC-Caja-1', 'Caja 1', '1001');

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
('10.3.24.80', 'ETIQUETADORA 1', '', '0803', 'GAB2025-2', 'Z511', 'Activo', '00:07:4d:ef:01:76'),
('10.3.24.81', 'ETIQUETADORA 2', '', '0804', 'GAB2025-3', 'Z500', 'Activo', '00:07:4D:80:34:77'),
('10.3.24.82', 'ETIQUETADORA 3', 'E4J224000116', '0807', 'PAPS203', 'Z511', 'Activo', '00:07:4D:N1:NF:27'),
('10.3.24.83', 'ETIQUETADORA 4', '67J18140007', '0806', 'GAB2025-1', 'Z500', 'Activo', '00:07:4D:85:85:C5'),
('10.3.24.84', 'ETIQUETADORA 5', '', '0800', 'GAB2025-6', 'Z500', 'Activo', '00:07:4D:80:34:0B'),
('10.3.24.85', 'ETIQUETADORA 6', '', '0817', 'GAB2025-4', 'Z511', 'Activo', '60:95:32:36:DF:38'),
('10.3.24.86', 'DUPLEX 1', 'E4J225100124', '0801', 'PAPS203', 'Z511', 'Activo', '00:07:4D:EF:03:E2'),
('10.3.24.87', 'DUPLEX 3', '67J174500106', '0805', 'PAS1W100 2025-5', 'Z500', 'Activo', '00:07:4D:CB:B6:8E'),
('10.3.24.89', 'DUPLEX 2', 'E4J225100125', '0808', '', 'Z511', 'Activo', '00:07:4D:EF:03:4N'),
('10.3.24.90', 'ETIQUETADORA 10', '', '0819', 'GAB2025-7', 'Z500', 'Activo', '00:07:4d:7e:e8:c2'),
('10.3.24.91', 'ETIQUETADORA 0', '67J1745000106', '0802', '', 'Z500', 'Activo', '00:07:4D:80:34:1C');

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
  `IP_AP` varchar(45) DEFAULT NULL,
  `Pass_Reader` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `wms`
--

INSERT INTO `wms` (`IP_Reader`, `No_Maquina`, `Tipo`, `Ingreso`, `Serial`, `IP_AP`, `Pass_Reader`) VALUES
('10.3.24.101', '9641', 'Elevador', 'FX7500F8973B', '19059010507534', '10.3.24.210', 'Servib2023+'),
('10.3.24.102', '5953', 'Montacargas', 'FX9600F05A79', '17351010501772', '10.3.24.234', 'Servib2023+'),
('10.3.24.103', 'Royal', 'Royal', 'FX96005FA49F', '21329010552994', '10.3.24.203', 'Servib2023+'),
('10.3.24.104', '4311', 'Elevador', 'FX9600F2B231', '18168010504078', '10.3.24.204', 'Servib2023+'),
('10.3.24.105', '9911', 'Elevador', 'FX7500743598', '23173010557345', '10.3.24.201', 'Servib2023+'),
('10.3.24.106', '8141', 'Montacargas', 'FX7500F3BA1F', '18246010509126', '10.3.24.230', 'Servib2023+'),
('10.3.24.107', '0141', 'Elevador', 'FX9600F43B3D', '18267010511489', '10.3.24.212', 'Servib2023+'),
('10.3.24.108', '1191', 'Elevador', 'FX75007435A9', '23173010557344', '10.3.24.208', 'Servib2023+'),
('10.3.24.109', '2411', 'Montacargas', 'FX9600F2B231', '23078010550027', '10.3.24.235', 'Servib2023+'),
('10.3.24.110', '8151', 'Montacargas', 'FX9600FCBA46', '20304010557006', '10.3.24.224', 'Servib2023+'),
('10.3.24.111', '5881', 'Montacargas', 'FX9600F2B5AF', '18168010508958', '10.3.24.206', 'Servib2023+'),
('10.3.24.112', '2441', 'Montacargas', 'FX750074357F', '23173010557346', '10.3.24.231', 'Servib2023+'),
('10.3.24.113', '6361', 'Elevador', 'FX7500F3BA32', '18246010509128', '10.3.24.229', 'Servib2023+'),
('10.3.24.114', '3621', 'Elevador', 'FX96005FA41C', '21329010553001', '10.3.24.216', 'Servib2023+'),
('10.3.24.115', '8601', 'Elevador', 'FX9600F13A7F', '18070010501299', '10.3.24.215', 'Servib2023+');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `ap`
--
ALTER TABLE `ap`
  ADD PRIMARY KEY (`IP`);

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
-- Indices de la tabla `wms`
--
ALTER TABLE `wms`
  ADD PRIMARY KEY (`IP_Reader`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
