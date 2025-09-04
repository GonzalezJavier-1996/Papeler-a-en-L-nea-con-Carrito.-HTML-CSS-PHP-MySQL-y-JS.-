DROP DATABASE IF EXISTS proyecto_final_baseDatos;
CREATE DATABASE proyecto_final_baseDatos;
USE proyecto_final_baseDatos;

CREATE TABLE clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(70) NOT NULL,
    apellido_pa VARCHAR(50) NOT NULL,
    apellido_ma VARCHAR(50),
    num_celular VARCHAR(15) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    contrasena VARCHAR(250) NOT NULL
);
  
CREATE TABLE direcciones_clientes (
    id_direccion INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    calle VARCHAR(100) NOT NULL,
    num_interior VARCHAR(20),
    num_exterior VARCHAR(20) NOT NULL,
    piso_depto VARCHAR(10),
    ciudad VARCHAR(50) NOT NULL,
    municipio VARCHAR(50) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    colonia VARCHAR(30) NOT NULL,
    es_principal BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE
);

create table tarjetas_usuarios(
id_nueva_tarjeta int primary key auto_increment,
id_cliente INT NOT NULL,
nombre_titular varchar (100),
numero_tarjeta varchar(20),
fecha_expiracion varchar (5),
codigo_clave varchar (3),
FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE
);

create table usuarios_sistema(
	id_usuarios_sistema int primary key auto_increment,
    nombre_usuario varchar (100),
    contrasena_usuario varchar (100),
    nombre varchar (70),
    apellido_pa varchar (50),
    apellido_ma varchar (50),
    correo_usuario varchar (100),
    rol_usuario varchar (50),
    fecha_ingreso date
    );

CREATE TABLE productos(
    id_producto INT PRIMARY KEY AUTO_INCREMENT,
    imagen_producto varchar (250),
    nombre_producto VARCHAR(100),
    descripcion_producto VARCHAR(255),
    codigo_barras VARCHAR(100) UNIQUE,
    precio_unitario DECIMAL(10, 2),
    stock INT
	);

CREATE table orden_venta(
	id_orden int primary key auto_increment,
    numero_ticket varchar (100) unique not null,
    id_cliente int,
    fecha_orden datetime default current_timestamp,
    total_venta decimal(10,2),
    id_usuario_sistema INT,
    estado VARCHAR(50) DEFAULT 'pendiente',
    foreign key (id_cliente) references clientes(id_cliente),
    FOREIGN KEY (id_usuario_sistema) REFERENCES usuarios_sistema(id_usuarios_sistema)
    );

create table detalle_venta (
	id_detalle_venta int primary key auto_increment,
    id_orden int,
    id_producto int, 
    cantidad int ,
    precio_unitario DECIMAL(10,2),
    foreign key (id_orden) references orden_venta(id_orden),
    foreign key (id_producto) references productos(id_producto)
    );
    