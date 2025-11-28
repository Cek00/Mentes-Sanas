-- Crear base de datos
CREATE DATABASE Msanas;
USE Msanas;

-- ==========================
-- Tablas principales
-- ==========================

CREATE TABLE dominio (
    iddom BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomdom VARCHAR(100) NOT NULL
);

CREATE TABLE valor (
    idval BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomval VARCHAR(100) NOT NULL,
    iddom BIGINT(11) NOT NULL
);

CREATE TABLE ubicacion (
    idubi BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomubi VARCHAR(100) NOT NULL,
    depubi VARCHAR(100) NOT NULL
);

CREATE TABLE perfil(
    idper BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomper VARCHAR(100),
    pgini BIGINT(11), -- pagina de inicio de sesion 
    insper TINYINT(1), 
    updper TINYINT(1),
    eliper TINYINT(1)
);

CREATE TABLE foro (
    idfor BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomfor VARCHAR(100) NOT NULL,
    tipfor VARCHAR(50),
    arcfor VARCHAR(100)
);

CREATE TABLE usuxfor (
    idfor BIGINT(11),  
    idusu BIGINT(11),
    fecha_participacion DATETIME DEFAULT CURRENT_TIMESTAMP, -- fecha de cuando participa el usu en el foro
    PRIMARY KEY (idfor, idusu)
);

CREATE TABLE  arcxpub(
    idarc BIGINT(11),
    idpub BIGINT(11),
    PRIMARY KEY ( idarc, idpub)
);

CREATE TABLE usuario (
    idusu BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    actusu TINYINT(1) NOT NULL,
    ndusu BIGINT(11) UNIQUE,         
    nomusu VARCHAR(100) NOT NULL,
    apeusu VARCHAR(100),              
    telusu VARCHAR(20),
    corusu VARCHAR(100),
    conusu VARCHAR(255),
    idubi BIGINT(11) NOT NULL,
    idper BIGINT(11) NOT NULL
);

CREATE TABLE archivo (
    idarc BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nomarc VARCHAR(150) NOT NULL,             -- Nombre o título del archivo
    urlarchivo VARCHAR(255) NOT NULL,         -- Ruta del archivo en el servidor
    idval BIGINT(11) NOT NULL,                -- Relación con valor (por categoría o tipo de archivo)
    fecha_subida DATETIME DEFAULT CURRENT_TIMESTAMP,  -- Fecha en que se subió el contenido
    idpub BIGINT(11) NOT NULL
);

CREATE TABLE directorio (
    iddir BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    idubi BIGINT(11) NOT NULL,
    nomdir VARCHAR(20) NOT NULL,
    emaildir VARCHAR(100) NOT NULL,
    teldir VARCHAR(20) NOT NULL,
    cordir VARCHAR(100)
);

CREATE TABLE comentario (
    idcom BIGINT(11) AUTO_INCREMENT PRIMARY KEY,   -- ID único del comentario
    idusu BIGINT(11) NOT NULL,                     -- Usuario que escribe el comentario
    texto TEXT NOT NULL,                            -- Contenido del comentario
    feccom DATETIME DEFAULT CURRENT_TIMESTAMP,      -- Fecha y hora de creación
    idpub BIGINT(11) NOT NULL, 
    idfor BIGINT(11) NOT NULL    
);

CREATE TABLE publicacion (
    idpub BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nompub VARCHAR(100) NOT NULL,
    fecpub DATE NOT NULL,
    descpub TEXT, -- descripcion publicacion
    idarc BIGINT(11)
);

CREATE TABLE pagina (
    idpag BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nompag VARCHAR(100) NOT NULL,
    rutpag VARCHAR(255),
    pagmos TINYINT(1),
    pagord TINYINT(1), 
    icopag VARCHAR(255)   
);

CREATE TABLE perxpag (
    idper BIGINT(11),
    idpag BIGINT(11),
    PRIMARY KEY (idper, idpag)
);

CREATE TABLE configuracion (
    idconf BIGINT(11) AUTO_INCREMENT PRIMARY KEY,
    nit VARCHAR(20),
    nomemp VARCHAR(100),
    dircon VARCHAR(100),
    mosdir TINYINT(1),
    telcon VARCHAR(20),
    moscel TINYINT(1),
    emacon VARCHAR(100),
    mosema TINYINT(1),
    logocon VARCHAR(255)
);

-- Relaciones Angie queda pendiente la tabla de gestor de lenguaje
-- Dominio y valor 
ALTER TABLE valor ADD CONSTRAINT fkvaldom FOREIGN KEY (iddom) REFERENCES dominio (iddom);

-- UsuarioxForo
ALTER TABLE usuxfor ADD CONSTRAINT fkusufor FOREIGN KEY (idusu) REFERENCES usuario (idusu);
ALTER TABLE usuxfor ADD CONSTRAINT fkforusu FOREIGN KEY (idfor) REFERENCES foro (idfor);

-- forxcom
ALTER TABLE comentario ADD CONSTRAINT fkcomfor FOREIGN KEY (idfor) REFERENCES foro (idfor);

-- Usuario 
ALTER TABLE usuario ADD CONSTRAINT fkusuubi FOREIGN KEY (idubi) REFERENCES ubicacion (idubi);
ALTER TABLE usuario ADD CONSTRAINT fkusuper FOREIGN KEY (idper) REFERENCES perfil (idper);

-- Archivo
ALTER TABLE archivo ADD CONSTRAINT fkarcval FOREIGN KEY (idval) REFERENCES valor (idval);
ALTER TABLE archivo ADD CONSTRAINT fkarcpub FOREIGN KEY (idpub) REFERENCES publicacion (idpub);

-- Directorio 
ALTER TABLE directorio ADD CONSTRAINT fkdirubi FOREIGN KEY (idubi) REFERENCES ubicacion (idubi);

-- Comentario 
ALTER TABLE comentario ADD CONSTRAINT fkcomusu FOREIGN KEY (idusu) REFERENCES usuario (idusu);
ALTER TABLE comentario ADD CONSTRAINT fkcompub FOREIGN KEY (idpub) REFERENCES publicacion (idpub);

-- PerfilxPagina
ALTER TABLE perxpag ADD CONSTRAINT fkperpagper FOREIGN KEY (idper) REFERENCES perfil (idper);
ALTER TABLE perxpag ADD CONSTRAINT fkperpagpag FOREIGN KEY (idpag) REFERENCES pagina (idpag);

-- Publicacion 
ALTER TABLE publicacion ADD CONSTRAINT fkpubcon FOREIGN KEY (idarc) REFERENCES archivo (idarc);

-- ContenidoxPublicacion 
ALTER TABLE arcxpub ADD CONSTRAINT fkpubconpub FOREIGN KEY (idpub) REFERENCES publicacion (idpub);
ALTER TABLE arcxpub ADD CONSTRAINT fkpubconcon FOREIGN KEY (idarc) REFERENCES Archivo (idarc);
-- =============================
-- TABLAS BASE PARA USUARIOS
-- =============================

-- PERFIL
INSERT INTO perfil(idper, nomper, pgini, insper, updper, eliper) VALUES
(1, 'Administrador', 127, 1, 1, 1),
(2, 'Usuario', 128, 1, 2, 2);

-- PAGINA
INSERT INTO pagina(idpag, nompag, rutpag, pagmos, icopag) VALUES
(126, 'Pagina Principal', 'views/vdash.php', 1, 'fas fa-border-all'),
(127, 'usuario', 'views/vusu.php', 1, 'fa-solid fa-users'),
(128, 'Perfil', 'views/vper.php', 1, 'fa-regular fa-user'),
(129, 'Páginas', 'views/vpag.php', 1, 'fa-solid fa-file-circle-plus'),
(130, 'Ubicación', 'views/vubi.php', 1, 'fas fa-map-marker-alt'),
(131, 'Directorio', 'views/vdirect.php', 1, 'fas fa-phone'),
(132, 'Configuración', 'views/vcofi.php', 1, 'fas fa-cog'),
(133, 'Archivos', 'views/varch.php', 1, 'fa-solid fa-newspaper'),
(134, 'Dominios', 'views/vdom.php', 1, 'fa-solid fa-server'),
(135, 'Foro', 'views/vfor.php', 1, 'fa-regular fa-comments'),
(136, 'Valor', 'views/vval.php', 1, 'fa-solid fa-check-to-slot'),
(137, 'Publicación', 'views/vpub.php', 1, 'fa-solid fa-book-open');

-- RELACIÓN PERFIL - PÁGINA
INSERT INTO perxpag(idper, idpag) VALUES
-- Administrador 
(1, 126),
(1, 127),
(1, 128),
(1, 129),
(1, 130),
(1, 131),
(1, 132),
(1, 133),
(1, 134),
(1, 135),
(1, 136),
(1, 137),

-- Usuario
(2, 127),
(2, 131),
(2, 132),
(2, 135),
(2, 137);



-- Insertar un foro básico ejemplo 
INSERT INTO foro (idfor, nomfor, tipfor, arcfor) VALUES
(1, 'Foro general', 'Bienvenida', NULL);

-- Insertar ubicación básica requerida por usuario de ejemplo
INSERT INTO ubicacion (idubi, nomubi, depubi) VALUES
(1, 'Desconocido', 'Desconocido');


-- Ubicacion
INSERT INTO ubicacion (idubi, nomubi, depubi) VALUES
(5, 'ANTIOQUIA', 0);

-- Administrador
INSERT INTO usuario (
    idusu, ndusu, nomusu, apeusu, telusu, corusu,
    conusu, actusu, idubi, idper
) VALUES (
    1, 1234, 'Admin', 'Sanas', '3100000000', 'correo@correo.com', 
    'b814bb6e547dcacfa22a6b9822e655408417f2e6#N1c0fu3nt3s*', 1, 5, 1

);

-- Usuario
INSERT INTO usuario (
    idusu, ndusu, nomusu, apeusu, telusu, corusu,
    conusu, actusu, idubi, idper
) VALUES (
    2, 123456, 'Usua', 'Sanas', '3100000000', 'usuario@correo.com', 
    'b814bb6e547dcacfa22a6b9822e655408417f2e6#N1c0fu3nt3s*', 1, 5, 2

);

-- Perxpag
INSERT IGNORE INTO perxpag(idper, idpag)
VALUES (1, 127), (1, 128), (1, 129), (2, 128);
