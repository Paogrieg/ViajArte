-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-12-2025 a las 05:48:28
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
-- Base de datos: `viajarte1`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `ActualizarReservacion` (IN `p_idreserva` INT, IN `p_estado` VARCHAR(50))   BEGIN
    UPDATE reservaciones 
    SET estado_reserva = p_estado
    WHERE idreserva = p_idreserva;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `BuscarViajes` (IN `p_busqueda` VARCHAR(50))   BEGIN
    SELECT 
        v.idviaje,
        v.viaje,
        v.descripcion,
        v.precio,
        v.cupoDis,
        d.nombre AS destino,
        d.pais,
        d.categoria
    FROM viaje v
    INNER JOIN destino d ON v.iddestino = d.iddestino
    WHERE d.nombre LIKE CONCAT('%', p_busqueda, '%')
       OR d.pais LIKE CONCAT('%', p_busqueda, '%')
       OR v.viaje LIKE CONCAT('%', p_busqueda, '%')
       OR d.categoria LIKE CONCAT('%', p_busqueda, '%');
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertarReservacion` (IN `p_personas` INT, IN `p_idUsuario` INT, IN `p_idviaje` INT)   BEGIN
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_total DECIMAL(10,2);
    DECLARE v_cupo_actual INT;

    -- Obtener precio y cupo actual
    SELECT precio, cupoDis INTO v_precio, v_cupo_actual 
    FROM viaje WHERE idviaje = p_idviaje;

    -- Validar Cupo
    IF v_cupo_actual >= p_personas THEN
        -- Calcular total
        SET v_total = v_precio * p_personas;

        -- Insertar la reserva (MySQL pone la fecha y el ID automáticos)
        INSERT INTO reservaciones (personas, total, idUsuario, idviaje)
        VALUES (p_personas, v_total, p_idUsuario, p_idviaje);
        
        -- SELECT 'Reservación exitosa' AS mensaje;
    ELSE
        -- Si no hay cupo, lanzamos un error que PHP puede capturar
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Error: No hay suficiente cupo disponible.';
    END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino`
--

CREATE TABLE `destino` (
  `iddestino` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `ciudad` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(30) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `destino`
--

INSERT INTO `destino` (`iddestino`, `nombre`, `pais`, `ciudad`, `descripcion`, `categoria`, `imagen`) VALUES
(1, 'Londres', 'Inglaterra', 'Londres', 'Ciudad icónica con historia.', 'Cultural', NULL),
(2, 'Paris', 'Francia', 'Paris', 'La ciudad del amor.', 'Cultural', NULL),
(3, 'Santorini', 'Grecia', 'Santorini', 'Vistas al mar Egeo.', 'Playa', NULL),
(4, 'Cusco', 'Perú', 'Cusco', 'Entrada a Machu Picchu.', 'Histórico', NULL),
(5, 'Merida', 'México', 'Yucatán', 'Ciudad colonial.', 'Cultural', NULL),
(6, 'Petra', 'Jordania', 'Petra', 'Paraíso Arquitectonico.', 'Arquitectura', NULL),
(7, 'AI Haram', 'Egipto', 'AI Haram', 'La ciudad de las priramides.', 'Piramides', NULL),
(8, 'Agra', 'India', 'Agra', 'Vistas al Taj Mahal.', 'Historia', NULL),
(9, 'Granada', 'España', 'Granada', 'Vistas hermosas', 'Paseo', NULL),
(10, 'Roma', 'Italia', 'Roma', 'Coliseo Romano', 'Cultural', '12.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `informacion_pago`
--

CREATE TABLE `informacion_pago` (
  `idpago` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `metodo` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `idreserva` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lugares`
--

CREATE TABLE `lugares` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `url_foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `lugares`
--

INSERT INTO `lugares` (`id`, `nombre`, `url_foto`) VALUES
(1, 'Londres', 'IMG/3.webp'),
(2, 'Paris', 'IMG/4.webp'),
(3, 'Santorini', 'IMG/1.webp'),
(4, 'Cusco', 'IMG/5.webp'),
(5, 'Merida', 'IMG/7.webp'),
(6, 'Petra', 'IMG/6.webp'),
(7, 'AI Haram', 'IMG/8.webp'),
(8, 'Agra', 'IMG/9.webp'),
(9, 'Granada', 'IMG/10.webp'),
(10, 'Roma', 'IMG/11.webp');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservaciones`
--

CREATE TABLE `reservaciones` (
  `idreserva` int(11) NOT NULL,
  `fReseva` datetime DEFAULT current_timestamp(),
  `personas` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `estado_reserva` varchar(50) DEFAULT 'Pendiente',
  `idUsuario` int(11) DEFAULT NULL,
  `idviaje` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservaciones`
--

INSERT INTO `reservaciones` (`idreserva`, `fReseva`, `personas`, `total`, `estado_reserva`, `idUsuario`, `idviaje`) VALUES
(3, '2025-12-02 10:59:12', 2, 64000.00, 'Cancelada', 6, 3),
(4, '2025-12-02 11:00:59', 2, 64000.00, 'Cancelada', 6, 3),
(5, '2025-12-02 14:37:14', 4, 128000.00, 'Pendiente', 7, 3),
(6, '2025-12-02 14:38:51', 4, 112000.00, 'Pendiente', 7, 2),
(7, '2025-12-04 17:32:57', 4, 112000.00, 'Pendiente', 6, 2),
(8, '2025-12-04 22:01:09', 1, 18000.00, 'Pendiente', 6, 5);

--
-- Disparadores `reservaciones`
--
DELIMITER $$
CREATE TRIGGER `actualizarCupo_AfterInsert` AFTER INSERT ON `reservaciones` FOR EACH ROW BEGIN
    UPDATE viaje 
    SET cupoDis = cupoDis - NEW.personas
    WHERE idviaje = NEW.idviaje;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `registrarPago_AfterUpdate` AFTER UPDATE ON `reservaciones` FOR EACH ROW BEGIN
    IF NEW.estado_reserva = 'Confirmada' AND OLD.estado_reserva != 'Confirmada' THEN
        INSERT INTO informacion_pago (fecha, metodo, total, idreserva)
        VALUES (NOW(), 'Pendiente', NEW.total, NEW.idreserva);
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `restaurarCupo_AfterUpdate` AFTER UPDATE ON `reservaciones` FOR EACH ROW BEGIN
    -- Solo si cambia a Cancelada
    IF NEW.estado_reserva = 'Cancelada' AND OLD.estado_reserva != 'Cancelada' THEN
        UPDATE viaje 
        SET cupoDis = cupoDis + NEW.personas
        WHERE idviaje = NEW.idviaje;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `apellido` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `pais_residencia` varchar(50) DEFAULT NULL,
  `fRegistro` datetime DEFAULT current_timestamp(),
  `rol` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `nombre`, `apellido`, `email`, `contraseña`, `telefono`, `pais_residencia`, `fRegistro`, `rol`) VALUES
(2, 'Yosselin', 'Olivas', 'olivasyoss20@email.com', '7110eda4d09e062aa5e4a390b0a572ac0d2c0220', '6521023650', 'México', '2025-12-01 22:14:45', 'user'),
(6, 'Paola', 'Griego', 'griegopaola1@gmail.com', '8cb2237d0679ca88db6464eac60da96345513964', '6361346901', 'México', '2025-12-02 10:53:50', 'user'),
(7, 'Saul', 'Andazola', 'saul@gmail.com', '8cb2237d0679ca88db6464eac60da96345513964', '6361306789', 'México', '2025-12-02 14:36:22', 'user'),
(9, 'Paola', 'Griego', 'prueba@email.com', '8cb2237d0679ca88db6464eac60da96345513964', '6361346901', 'México', '2025-12-04 22:22:50', 'admin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viaje`
--

CREATE TABLE `viaje` (
  `idviaje` int(11) NOT NULL,
  `viaje` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `inicio` date DEFAULT NULL,
  `fin` date DEFAULT NULL,
  `cupoDis` int(11) DEFAULT NULL,
  `iddestino` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `viaje`
--

INSERT INTO `viaje` (`idviaje`, `viaje`, `descripcion`, `precio`, `inicio`, `fin`, `cupoDis`, `iddestino`) VALUES
(1, 'London Explorer', 'Tour completo por Londres', 25000.00, '2025-06-01', '2025-06-07', 19, 1),
(2, 'Paris Romance', 'Experiencia romántica', 28000.00, '2025-07-15', '2025-07-22', 10, 2),
(3, 'Santorini Sunset', 'Viaje a las islas griegas', 32000.00, '2025-08-10', '2025-08-17', 16, 3),
(4, 'Inca Trail', 'Expedición a Machu Picchu', 22000.00, '2025-09-05', '2025-09-12', 12, 4),
(5, 'Yucatan Maya', 'Tour por las ruinas mayas', 18000.00, '2025-10-01', '2025-10-07', 24, 5),
(6, 'Petra', 'Tour completo por Petra', 35000.00, '2025-06-01', '2025-06-07', 40, 6),
(7, 'AI Haram', 'Experiencia Visual', 38000.00, '2025-07-15', '2025-07-22', 41, 7),
(8, 'Agra', 'Viaje al Taj Mahal', 23000.00, '2025-08-10', '2025-08-17', 20, 8),
(9, 'Granada', 'Festividades', 12000.00, '2025-09-05', '2025-09-12', 21, 9),
(10, 'Roma', 'Tour por el coliseo Romano', 23000.00, '2025-10-01', '2025-10-07', 25, 10);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `destino`
--
ALTER TABLE `destino`
  ADD PRIMARY KEY (`iddestino`);

--
-- Indices de la tabla `informacion_pago`
--
ALTER TABLE `informacion_pago`
  ADD PRIMARY KEY (`idpago`),
  ADD KEY `idreserva` (`idreserva`);

--
-- Indices de la tabla `lugares`
--
ALTER TABLE `lugares`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reservaciones`
--
ALTER TABLE `reservaciones`
  ADD PRIMARY KEY (`idreserva`),
  ADD KEY `idUsuario` (`idUsuario`),
  ADD KEY `idviaje` (`idviaje`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `viaje`
--
ALTER TABLE `viaje`
  ADD PRIMARY KEY (`idviaje`),
  ADD KEY `iddestino` (`iddestino`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `destino`
--
ALTER TABLE `destino`
  MODIFY `iddestino` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `informacion_pago`
--
ALTER TABLE `informacion_pago`
  MODIFY `idpago` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `lugares`
--
ALTER TABLE `lugares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `reservaciones`
--
ALTER TABLE `reservaciones`
  MODIFY `idreserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `viaje`
--
ALTER TABLE `viaje`
  MODIFY `idviaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `informacion_pago`
--
ALTER TABLE `informacion_pago`
  ADD CONSTRAINT `informacion_pago_ibfk_1` FOREIGN KEY (`idreserva`) REFERENCES `reservaciones` (`idreserva`);

--
-- Filtros para la tabla `reservaciones`
--
ALTER TABLE `reservaciones`
  ADD CONSTRAINT `reservaciones_ibfk_1` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`),
  ADD CONSTRAINT `reservaciones_ibfk_2` FOREIGN KEY (`idviaje`) REFERENCES `viaje` (`idviaje`);

--
-- Filtros para la tabla `viaje`
--
ALTER TABLE `viaje`
  ADD CONSTRAINT `viaje_ibfk_1` FOREIGN KEY (`iddestino`) REFERENCES `destino` (`iddestino`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
