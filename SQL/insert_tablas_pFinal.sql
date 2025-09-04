USE proyecto_final_baseDatos;

INSERT INTO productos (imagen_producto, nombre_producto, descripcion_producto, codigo_barras, precio_unitario, stock) VALUES
('imagenes/bic_azul12.jpg', 'Bolígrafo Bic Azul (12 unidades)', 'Paquete de 12 bolígrafos color azul, punta media.', '7501234560001', 22.50, 50),
('imagenes/bic_negra12.jpeg', 'Bolígrafo Bic Negro (12 unidades)', 'Bolígrafos negros para uso escolar y oficina.', '7501234560002', 22.50, 40),
('imagenes/bic_roja12.jpeg', 'Bolígrafo Bic Rojo (12 unidades)', 'Bolígrafos rojos, ideales para corrección.', '7501234560003', 22.50, 30),
('imagenes/colores_norma12.jpeg', 'Colores Norma (12 piezas)', 'Caja de colores escolares marca Norma, 12 tonos.', '7501234560004', 35.90, 60),
('imagenes/colores_norma24.jpeg', 'Colores Norma (24 piezas)', 'Caja de 24 colores vivos y resistentes.', '7501234560005', 59.99, 45),
('imagenes/colores_norma36.jpeg', 'Colores Norma (36 piezas)', 'Estuche de 36 colores profesionales.', '7501234560006', 78.00, 25),
('imagenes/engrapadora.jpeg', 'Engrapadora Metálica', 'Engrapadora de uso rudo para oficina.', '7501234560007', 95.00, 15),
('imagenes/goma_factis.jpeg', 'Goma Factis', 'Borrador blanco suave ideal para lápiz.', '7501234560008', 8.50, 100),
('imagenes/goma_pelican.jpeg', 'Goma Pelikan', 'Goma de borrar tipo lápiz, no mancha.', '7501234560009', 7.80, 90),
('imagenes/juego_maped.jpeg', 'Juego Geométrico Maped', 'Set de reglas, escuadra, transportador y compás.', '7501234560010', 45.00, 35),
('imagenes/juego_pelican.jpeg', 'Juego Geométrico Pelikan', 'Kit escolar con instrumentos geométricos.', '7501234560011', 42.00, 30),
('imagenes/lapiz_mirado.jpeg', 'Lápiz Mirado', 'Lápiz número 2 con goma, resistente y cómodo.', '7501234560012', 5.00, 200),
('imagenes/marcador_bic.jpeg', 'Marcadores BIC Pastel (6 colores)', 'Set de marcadores de texto en tonos pastel.', '7501234560013', 38.00, 40),
('imagenes/marcador_vision4.jpeg', 'Marcadores Vision (4 colores)', 'Marcadores fluorescentes con tapa de seguridad.', '7501234560014', 34.99, 35),
('imagenes/marcadores4.jpeg', 'Marcadores Sharpie (4 colores)', 'Marcadores permanentes de colores variados.', '7501234560015', 59.00, 20),
('imagenes/paquete_hojas_scribe.jpeg', 'Hojas Scribe Blancas', 'Paquete de 100 hojas blancas tamaño carta.', '7501234560016', 28.00, 100),
('imagenes/paquete_hojas_scribe_oficio.jpeg', 'Hojas Scribe Oficio', 'Paquete de hojas tamaño oficio.', '7501234560017', 32.00, 80),
('imagenes/prisma_color24.jpeg', 'Colores Prismacolor (24 piezas)', 'Set profesional de colores Prismacolor.', '7501234560018', 135.00, 20),
('imagenes/prisma_color48.jpeg', 'Colores Prismacolor (48 piezas)', 'Set premium de 48 colores intensos.', '7501234560019', 245.00, 15),
('imagenes/saca_puntas_doble48.jpeg', 'Sacapuntas Doble Maped', 'Sacapuntas doble con depósito.', '7501234560020', 18.00, 60),
('imagenes/saca_puntas_metalico.jpeg', 'Sacapuntas Metálico', 'Sacapuntas clásico de metal resistente.', '7501234560021', 12.00, 70);


INSERT INTO usuarios_sistema (nombre_usuario, contrasena_usuario, nombre, apellido_pa, apellido_ma, correo_usuario, rol_usuario, fecha_ingreso) 
VALUES
('admin', 'admin1234', 'Javier', 'Gonzalez', 'Ocampo', 'admin@papeleria.com', 'super_administrador', CURDATE()),
('vendedor1', 'Vendedor1', 'Regina', 'Flores', 'Bastida', 'regina_flores@papeleria.com', 'vendedor', CURDATE()),
('vendedor2', 'Vendedor', 'José', 'Martínez', 'López', 'jose@papeleria.com', 'vendedor', CURDATE());


SELECT * FROM orden_venta WHERE id_orden = 1;

insert into clientes (
    id_cliente,nombre, apellido_pa, apellido_ma, num_celular, correo, contrasena
)
values (1, 'Jvaier', 'Gonzalez', 'Ocampo', '5579262260', 'jav@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b');