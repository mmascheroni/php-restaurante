SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    genero ENUM('Masculino','Femenino','Otro') NOT NULL,
    contrasenia VARCHAR (255) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    tipo ENUM('admin','cliente') NOT NULL
);
CREATE TABLE IF NOT EXISTS menues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio INT NOT NULL,
    descripcion VARCHAR(100) NOT NULL,
    categoria ENUM('Entrada','Plato Principal','Postre','Bebida') NOT NULL,
    imagen VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS usuario_favoritos (
    idUsuario INT NOT NULL,
    idMenu INT NOT NULL,
    PRIMARY KEY (idUsuario, idMenu),
    FOREIGN KEY (idUsuario) REFERENCES usuarios(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
    FOREIGN KEY (idMenu) REFERENCES menues(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (idUsuario) REFERENCES usuarios(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS pedido_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idPedido INT NOT NULL,
    idMenu INT NOT NULL,
    cantidad INT NOT NULL,
    precioUnitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,

    FOREIGN KEY (idPedido) REFERENCES pedidos(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (idMenu) REFERENCES menues(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

INSERT INTO usuarios (usuario, nombre, apellido, telefono, genero, contrasenia, email, tipo) VALUES ("admin", "Administrador", "Administrador", "1234abcd", "Otro", "admin", "admin@admin.com", "admin");
INSERT INTO usuarios (usuario, nombre, apellido, telefono, genero, contrasenia, email, tipo) VALUES ("cliente", "Cliente", "Cliente", "1234abcd", "Otro", "cliente", "cliente@cliente.com", "cliente");
INSERT INTO usuarios (usuario, nombre, apellido, telefono, genero, contrasenia, email, tipo) VALUES ("juan", "Juan", "Pérez", "1234abcd", "Masculino", "1234abcd", "juan@email.com", "cliente");
INSERT INTO usuarios (usuario, nombre, apellido, telefono, genero, contrasenia, email, tipo) VALUES ("maria", "María", "Gómez", "1234abcd", "Femenino", "1234abcd", "maria@email.com", "cliente");
INSERT INTO usuarios (usuario, nombre, apellido, telefono, genero, contrasenia, email, tipo) VALUES ("carlos", "Carlos", "Rodríguez", "098765432", "Masculino", "1234abcd", "carlos@email.com", "cliente");

INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (1,"Milanesa con papas", 420,"Carne doblemente empanizada con una lluvia de papas fritas","Plato Principal", "../../../img/imagen1.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (2,"Flan con dulce de leche", 290, "Flan casero de la casa", "Postre", "../../../img/imagen2.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (3,"Refresco Cola", 150, "Lata de 310mL", "Bebida", "../../../img/imagen3.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (4,"Refresco Cola Zero", 150, "Lata de 310mL", "Bebida", "../../../img/imagen4.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (5,"Refresco Naranja", 150, "Lata de 310mL", "Bebida", "../../../img/imagen5.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (6,"Refresco Naranja Zero", 150, "Lata de 310mL", "Bebida", "../../../img/imagen6.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (7,"Refresco Limón", 150, "Lata de 310mL", "Bebida", "../../../img/imagen7.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (8,"Refresco Limón Zero", 150, "Lata de 310mL", "Bebida", "../../../img/imagen8.jpg");
INSERT INTO menues (id ,nombre, precio, descripcion, categoria, imagen) VALUES (9, "Ensalada César", 250,"Ensalada con aderezo César", "Plato Principal", "../../../img/imagen9.jpg");

INSERT INTO usuario_favoritos (idUsuario, idMenu) VALUES (2, 1);
INSERT INTO usuario_favoritos (idUsuario, idMenu) VALUES (1, 2);