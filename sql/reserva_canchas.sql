
-- SCRIPT BASE DE DATOS – SISTEMA RESERVA DE CANCHAS



-- 1. TABLAS BASE


-- Tabla Clientes
CREATE TABLE Clientes (
    CedulaID VARCHAR(20) PRIMARY KEY,
    Nombre VARCHAR(50),
    Apellido VARCHAR(50),
    Telefono VARCHAR(20),
    Correo VARCHAR(100)
);

-- Tabla Canchas
CREATE TABLE Cancha (
    CanchaID INT PRIMARY KEY IDENTITY(1,1), -- Autogenerado
    Nombre VARCHAR(50),
    Estado VARCHAR(20),
    PrecioPorHora DECIMAL(10,2),
    Descripcion TEXT,
    Tipo VARCHAR(30)
);

-- Tabla Usuarios (Autenticación y roles)
CREATE TABLE Usuarios (
    UsuarioID INT PRIMARY KEY IDENTITY(1,1),
    CedulaID VARCHAR(20),
    Correo VARCHAR(100) UNIQUE,
    Contrasena VARCHAR(255),
    Rol VARCHAR(20) CHECK (Rol IN ('admin', 'cliente')),
    Activo BIT DEFAULT 1,
    FOREIGN KEY (CedulaID) REFERENCES Clientes(CedulaID)
);

-- Tabla Reservaciones
CREATE TABLE Reservaciones (
    ReservaID INT PRIMARY KEY IDENTITY(1,1),
    CedulaID VARCHAR(20),
    CanchaID INT,
    Fecha DATE,
    HoraInicio TIME,
    HoraFin TIME,
    Estado VARCHAR(20),
    MontoTotal DECIMAL(10,2),
    FOREIGN KEY (CedulaID) REFERENCES Clientes(CedulaID),
    FOREIGN KEY (CanchaID) REFERENCES Cancha(CanchaID)
);

-- Tabla Pagos
CREATE TABLE Pagos (
    PagoID INT PRIMARY KEY IDENTITY(1,1),
    ReservaID INT,
    MontoPagado DECIMAL(10,2),
    FechaPago DATE,
    MetodoPago VARCHAR(30),
    EstadoPago VARCHAR(20),
    FOREIGN KEY (ReservaID) REFERENCES Reservaciones(ReservaID)
);

-- 2. ÍNDICE

CREATE INDEX idx_fecha_reserva ON Reservaciones(Fecha);


-- 3. TRIGGERS


-- Trigger: Calcular el monto total al insertar o actualizar una reservación
CREATE TRIGGER trg_CalcularMonto
ON Reservaciones
AFTER INSERT, UPDATE
AS
BEGIN
    UPDATE r
    SET MontoTotal = DATEDIFF(MINUTE, HoraInicio, HoraFin) / 60.0 * c.PrecioPorHora
    FROM Reservaciones r
    JOIN Cancha c ON r.CanchaID = c.CanchaID
    WHERE r.MontoTotal IS NULL;
END;

-- Trigger: Validar que no se crucen horarios de reservación
CREATE TRIGGER trg_ValidarHorario
ON Reservaciones
INSTEAD OF INSERT
AS
BEGIN
    IF EXISTS (
        SELECT 1
        FROM Reservaciones r
        JOIN inserted i ON r.CanchaID = i.CanchaID AND r.Fecha = i.Fecha
        WHERE i.HoraInicio < r.HoraFin AND i.HoraFin > r.HoraInicio
    )
    BEGIN
        RAISERROR('La cancha ya está reservada en ese horario.', 16, 1);
        ROLLBACK TRANSACTION;
    END
    ELSE
    BEGIN
        INSERT INTO Reservaciones (CedulaID, CanchaID, Fecha, HoraInicio, HoraFin, Estado, MontoTotal)
        SELECT CedulaID, CanchaID, Fecha, HoraInicio, HoraFin, Estado, MontoTotal FROM inserted;
    END
END;


-- 4. VISTAS


-- Vista: Reservaciones con cliente
CREATE VIEW vw_ReservasClientes AS
SELECT r.ReservaID, r.Fecha, r.HoraInicio, r.HoraFin,
       c.Nombre + ' ' + c.Apellido AS Cliente, r.Estado
FROM Reservaciones r
JOIN Clientes c ON r.CedulaID = c.CedulaID;

-- Vista: Pagos pendientes
CREATE VIEW vw_PagosPendientes AS
SELECT p.PagoID, p.MontoPagado, p.FechaPago, p.EstadoPago, r.ReservaID
FROM Pagos p
JOIN Reservaciones r ON p.ReservaID = r.ReservaID
WHERE p.EstadoPago = 'Pendiente';

-- Vista: Canchas disponibles hoy
CREATE VIEW vw_DisponibilidadCanchas AS
SELECT c.CanchaID, c.Nombre, c.Tipo, c.Estado
FROM Cancha c
WHERE c.CanchaID NOT IN (
    SELECT DISTINCT CanchaID FROM Reservaciones
    WHERE Fecha = CAST(GETDATE() AS DATE)
);


-- 5. PROCEDIMIENTOS ALMACENADOS


-- Insertar Cliente
CREATE PROCEDURE sp_InsertarCliente
    @CedulaID VARCHAR(20), @Nombre VARCHAR(50), @Apellido VARCHAR(50),
    @Telefono VARCHAR(20), @Correo VARCHAR(100)
AS
BEGIN
    INSERT INTO Clientes VALUES (@CedulaID, @Nombre, @Apellido, @Telefono, @Correo);
END;

-- Insertar Usuario
CREATE PROCEDURE sp_CrearUsuario
    @CedulaID VARCHAR(20), @Correo VARCHAR(100), @Contrasena VARCHAR(255), @Rol VARCHAR(20)
AS
BEGIN
    INSERT INTO Usuarios (CedulaID, Correo, Contrasena, Rol) VALUES
    (@CedulaID, @Correo, @Contrasena, @Rol);
END;

-- Insertar Reservación
CREATE PROCEDURE sp_InsertarReserva
    @CedulaID VARCHAR(20), @CanchaID INT,
    @Fecha DATE, @HoraInicio TIME, @HoraFin TIME, @Estado VARCHAR(20)
AS
BEGIN
    INSERT INTO Reservaciones (CedulaID, CanchaID, Fecha, HoraInicio, HoraFin, Estado)
    VALUES (@CedulaID, @CanchaID, @Fecha, @HoraInicio, @HoraFin, @Estado);
END;

-- Actualizar estado de pago
CREATE PROCEDURE sp_ActualizarEstadoPago
    @PagoID INT, @EstadoPago VARCHAR(20)
AS
BEGIN
    UPDATE Pagos SET EstadoPago = @EstadoPago WHERE PagoID = @PagoID;
END;

-- Eliminar reservación
CREATE PROCEDURE sp_EliminarReserva
    @ReservaID INT
AS
BEGIN
    DELETE FROM Reservaciones WHERE ReservaID = @ReservaID;
END;


-- 6. DATOS DE PRUEBA (Opcional)

-- Cliente y usuario de prueba
INSERT INTO Clientes VALUES ('0101', 'Greivin', 'González', '8888-9999', 'greivin@demo.com');
INSERT INTO Usuarios (CedulaID, Correo, Contrasena, Rol)
VALUES ('0101', 'greivin@demo.com', 'hashed_password', 'admin');

-- Canchas demo
INSERT INTO Cancha (Nombre, Estado, PrecioPorHora, Descripcion, Tipo)
VALUES ('Cancha 1', 'Disponible', 10000.00, 'Césped sintético', 'Fútbol 5');
