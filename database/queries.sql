-- Este archivo contiene ejemplos de consultas SQL para operaciones comunes en la base de datos de ecommerce.
-- Nota: En los ejemplos, valores como '1', 'cliente1@example.com' o '2023-01-01' deben ser reemplazados por los valores reales deseados.

-- 1. Obtener todos los productos de una categoría específica (ej: categoría con id = 1)
-- Útil para mostrar la página de una categoría.
SELECT
    p.id,
    p.nombre,
    p.descripcion,
    p.precio,
    p.stock
FROM
    productos p
JOIN
    categorias c ON p.categoria_id = c.id
WHERE
    c.id = 1;


-- 2. Obtener todos los pedidos de un usuario específico (ej: usuario con id = 2)
-- Útil para la página "Mis Pedidos" de un cliente.
SELECT
    id,
    fecha_pedido,
    estado,
    total
FROM
    pedidos
WHERE
    usuario_id = 2
ORDER BY
    fecha_pedido DESC;


-- 3. Obtener los detalles de un pedido específico (ej: pedido con id = 1)
-- Útil para mostrar la página de detalle de un pedido.
SELECT
    pr.nombre AS producto_nombre,
    pd.cantidad,
    pd.precio_unitario,
    (pd.cantidad * pd.precio_unitario) AS subtotal
FROM
    pedido_detalles pd
JOIN
    productos pr ON pd.producto_id = pr.id
WHERE
    pd.pedido_id = 1;


-- 4. Encontrar los 5 productos más vendidos
-- Útil para el panel de administración o para mostrar productos populares.
SELECT
    p.id,
    p.nombre,
    SUM(pd.cantidad) AS total_vendido
FROM
    pedido_detalles pd
JOIN
    productos p ON pd.producto_id = p.id
GROUP BY
    p.id, p.nombre
ORDER BY
    total_vendido DESC
LIMIT 5;


-- 5. Calcular los ingresos totales en un rango de fechas (ej: mes de enero de 2024)
-- Útil para reportes de ventas en el panel de administración.
SELECT
    SUM(monto) AS ingresos_totales
FROM
    pagos
WHERE
    estado_pago = 'completado'
    AND fecha_pago >= '2024-01-01 00:00:00'
    AND fecha_pago <= '2024-01-31 23:59:59';


-- 6. Obtener todas las reseñas de un producto específico (ej: producto con id = 1)
-- Útil para la página de detalle de un producto.
SELECT
    u.nombre AS nombre_usuario,
    r.calificacion,
    r.comentario,
    r.fecha_resena
FROM
    resenas r
JOIN
    usuarios u ON r.usuario_id = u.id
WHERE
    r.producto_id = 1
ORDER BY
    r.fecha_resena DESC;


-- 7. Buscar productos por un término de búsqueda (ej: 'laptop')
-- Útil para la funcionalidad de búsqueda de la tienda.
SELECT
    id,
    nombre,
    descripcion,
    precio
FROM
    productos
WHERE
    nombre LIKE '%laptop%' OR descripcion LIKE '%laptop%';


-- 8. Obtener el contenido del carrito de un usuario (ej: usuario con id = 2)
SELECT
    p.nombre,
    cd.cantidad,
    cd.precio_unitario
FROM
    carrito_detalles cd
JOIN
    productos p ON cd.producto_id = p.id
JOIN
    carritos c ON cd.carrito_id = c.id
WHERE
    c.usuario_id = 2;
