CREATE TABLE IF NOT EXISTS usuario (
  usuario_id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(35) NOT NULL,
  correo VARCHAR(100) NOT NULL,
  clave VARCHAR(80) NOT NULL,
  tipo_usuario VARCHAR(20),
  estado BOOLEAN NOT NULL
);

CREATE TABLE IF NOT EXISTS pisos (
  codigo_piso INT AUTO_INCREMENT PRIMARY KEY,
  calle VARCHAR(40) NOT NULL,
  numero INT NOT NULL,
  piso INT NOT NULL,
  puerta VARCHAR(5) NOT NULL,
  cp INT NOT NULL,
  metros INT NOT NULL,
  precio FLOAT NOT NULL,
  estado BOOLEAN NOT NULL,
  imagen VARCHAR(250) NOT NULL,
  usuario_id INT,
  FOREIGN KEY (usuario_id) REFERENCES usuario(usuario_id)
);

CREATE TABLE IF NOT EXISTS comprados (
  Id_compra INT AUTO_INCREMENT PRIMARY KEY,
  usuario_comprador INT NOT NULL,
  Codigo_piso INT NOT NULL,
  precio_final FLOAT NOT NULL,
  FOREIGN KEY (usuario_comprador) REFERENCES usuario(usuario_id),
  FOREIGN KEY (Codigo_piso) REFERENCES pisos(codigo_piso)
);