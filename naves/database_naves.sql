-- =========================================================
-- Caso de Estudio #2 - Administracion de Naves Espaciales
-- Base de datos independiente para el modulo de Naves.
-- El login/usuarios del proyecto base sigue usando la BD "phpmvc".
-- =========================================================

CREATE DATABASE IF NOT EXISTS CasoEstudioNaves
    CHARACTER SET utf8mb4;

USE CasoEstudioNaves;

CREATE TABLE IF NOT EXISTS NavesSistema (
    IDNAVE          BIGINT       NOT NULL AUTO_INCREMENT,
    NOMBRENAVE      VARCHAR(50)  NOT NULL,
    MODELO          VARCHAR(50)  NOT NULL,
    CAPACIDAD       INT          NOT NULL,
    ESTADO          VARCHAR(20)  NOT NULL,
    PILOTOASIGNADO  VARCHAR(50)  NULL,
    DESTINO         VARCHAR(50)  NULL,
    FECHASALIDA     DATETIME     NULL,
    PRIMARY KEY (IDNAVE)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos iniciales
INSERT INTO NavesSistema (NombreNave, Modelo, Capacidad, Estado, PilotoAsignado, Destino, FechaSalida)
VALUES ('Nebula X1', 'Exploradora', 8, 'Disponible', NULL, NULL, NULL);

INSERT INTO NavesSistema (NombreNave, Modelo, Capacidad, Estado, PilotoAsignado, Destino, FechaSalida)
VALUES ('Titan Z4', 'Carga', 20, 'Mantenimiento', NULL, NULL, NULL);

INSERT INTO NavesSistema (NombreNave, Modelo, Capacidad, Estado, PilotoAsignado, Destino, FechaSalida)
VALUES ('Orion V2', 'Combate', 5, 'Disponible', NULL, NULL, NULL);

-- =========================================================
-- Procedimientos almacenados
-- =========================================================

DROP PROCEDURE IF EXISTS sp_ListarNaves;
DROP PROCEDURE IF EXISTS sp_AsignarMision;

DELIMITER //

-- Lista naves, con filtro opcional por estado exacto y/o busqueda
-- parcial por nombre. Las naves Disponibles aparecen primero.
CREATE PROCEDURE sp_ListarNaves(
    IN p_estado VARCHAR(20),
    IN p_nombre VARCHAR(50)
)
BEGIN
    SELECT IDNAVE, NOMBRENAVE, MODELO, CAPACIDAD, ESTADO, PILOTOASIGNADO, DESTINO, FECHASALIDA
    FROM NavesSistema
    WHERE (p_estado IS NULL OR p_estado = '' OR ESTADO = p_estado)
      AND (p_nombre IS NULL OR p_nombre = '' OR NOMBRENAVE LIKE CONCAT('%', p_nombre, '%'))
    ORDER BY (ESTADO = 'Disponible') DESC, NOMBRENAVE ASC;
END //

-- Asigna una mision a una nave, solo si esta Disponible.
-- Devuelve p_exito (1/0) y p_mensaje describiendo el resultado.
CREATE PROCEDURE sp_AsignarMision(
    IN p_idnave BIGINT,
    IN p_piloto VARCHAR(50),
    IN p_destino VARCHAR(50),
    OUT p_exito TINYINT,
    OUT p_mensaje VARCHAR(100)
)
BEGIN
    DECLARE v_estado VARCHAR(20);

    SELECT ESTADO INTO v_estado
    FROM NavesSistema
    WHERE IDNAVE = p_idnave
    LIMIT 1;

    IF v_estado IS NULL THEN
        SET p_exito = 0;
        SET p_mensaje = 'La nave indicada no existe.';
    ELSEIF v_estado <> 'Disponible' THEN
        SET p_exito = 0;
        SET p_mensaje = 'La nave ya no esta disponible para asignacion.';
    ELSE
        UPDATE NavesSistema
        SET ESTADO = 'En misión',
            PILOTOASIGNADO = p_piloto,
            DESTINO = p_destino,
            FECHASALIDA = NOW()
        WHERE IDNAVE = p_idnave;

        SET p_exito = 1;
        SET p_mensaje = 'Mision asignada correctamente.';
    END IF;
END //

DELIMITER ;
