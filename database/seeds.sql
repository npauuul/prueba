USE ecommerce;

-- Insertar usuarios
INSERT INTO usuarios (nombre, email, contrasena, direccion, telefono, rol) VALUES
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '123 Admin St', '123-456-7890', 'administrador'),
('Cliente Uno', 'cliente1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '456 Client Ave', '098-765-4321', 'cliente'),
('Cliente Dos', 'cliente2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '789 Customer Blvd', '111-222-3333', 'cliente');

-- Insertar categorías
INSERT INTO categorias (nombre, descripcion) VALUES
('Electrónicos', 'Dispositivos y gadgets electrónicos'),
('Libros', 'Libros de diversos géneros y autores'),
('Ropa', 'Ropa para hombres, mujeres y niños');

-- Insertar productos
-- Productos de Electrónicos
INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES
('Smartphone X', 'Un smartphone de última generación con 128GB de almacenamiento.', 699.99, 50, 1),
('Laptop Pro', 'Laptop potente para profesionales y creativos.', 1299.99, 30, 1),
('Auriculares Inalámbricos', 'Auriculares con cancelación de ruido y alta fidelidad de sonido.', 199.99, 100, 1);

-- Productos de Libros
INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES
('El Gran Gatsby', 'Un clásico de la literatura americana por F. Scott Fitzgerald.', 15.50, 120, 2),
('Cien Años de Soledad', 'La obra maestra de Gabriel García Márquez.', 22.00, 80, 2),
('Sapiens: De animales a dioses', 'Un breve recorrido por la historia de la humanidad.', 25.99, 95, 2);

-- Productos de Ropa
INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES
('Camiseta de Algodón', 'Camiseta básica de algodón 100%, disponible en varios colores.', 19.99, 200, 3),
('Jeans Slim Fit', 'Pantalones vaqueros de corte moderno y cómodo.', 49.95, 150, 3),
('Chaqueta de Invierno', 'Chaqueta acolchada resistente al agua, ideal para el frío.', 89.99, 70, 3);

-- Insertar imágenes de productos
INSERT INTO imagenes_productos (producto_id, url_imagen, descripcion_alt) VALUES
-- Smartphone X
(1, 'https://via.placeholder.com/600x400.png?text=Smartphone+X', 'Vista frontal del Smartphone X'),
(1, 'https://via.placeholder.com/600x400.png?text=Smartphone+X+Trasera', 'Vista trasera del Smartphone X'),
-- Laptop Pro
(2, 'https://via.placeholder.com/600x400.png?text=Laptop+Pro', 'Laptop Pro abierta mostrando pantalla y teclado'),
-- Auriculares Inalámbricos
(3, 'https://via.placeholder.com/600x400.png?text=Auriculares', 'Auriculares inalámbricos sobre una superficie blanca'),
-- El Gran Gatsby
(4, 'https://via.placeholder.com/600x400.png?text=El+Gran+Gatsby', 'Portada del libro El Gran Gatsby'),
-- Cien Años de Soledad
(5, 'https://via.placeholder.com/600x400.png?text=Cien+Años+de+Soledad', 'Portada del libro Cien Años de Soledad'),
-- Sapiens
(6, 'https://via.placeholder.com/600x400.png?text=Sapiens', 'Portada del libro Sapiens'),
-- Camiseta, Jeans, Chaqueta
(7, 'https://via.placeholder.com/600x400.png?text=Camiseta', 'Camiseta de algodón doblada'),
(8, 'https://via.placeholder.com/600x400.png?text=Jeans', 'Un par de jeans slim fit'),
(9, 'https://via.placeholder.com/600x400.png?text=Chaqueta', 'Chaqueta de invierno con capucha');

-- Insertar direcciones de envío
INSERT INTO direcciones_envio (usuario_id, direccion, ciudad, estado, pais, codigo_postal, es_principal) VALUES
(2, 'Calle Falsa 123', 'Springfield', 'Illinois', 'EE. UU.', '62704', true),
(2, 'Avenida Siempreviva 742', 'Springfield', 'Illinois', 'EE. UU.', '62704', false),
(3, 'Boulevard del Ocaso 45', 'Los Ángeles', 'California', 'EE. UU.', '90001', true);

-- Insertar reseñas
INSERT INTO resenas (producto_id, usuario_id, calificacion, comentario) VALUES
(1, 2, 5, '¡Excelente smartphone! La cámara es increíble y la batería dura todo el día.'),
(4, 2, 4, 'Un clásico que todo el mundo debería leer. La edición es de buena calidad.'),
(2, 3, 5, 'Esta laptop es una bestia. Perfecta para mi trabajo de edición de video.'),
(8, 3, 3, 'Los jeans son cómodos, pero el color es un poco más oscuro de lo que esperaba.');
