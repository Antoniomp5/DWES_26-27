<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    /**
     * Constructor: recibe la conexión mediante inyección de dependencias.
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerProductos(): mysqli_result
    {
        try {
            $sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id
            ';

            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todas las categorías en un array asociativo.
     */
    public function obtenerCategorias(): array
    {
        try {
            $sql = 'SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC';
            $result = $this->conexion->query($sql);

            $categorias = [];
            while ($fila = $result->fetch_assoc()) {
                $categorias[] = $fila;
            }

            return $categorias;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Añade un nuevo producto a la tabla productos.
     */
    public function createProducto(Producto $producto): bool
    {
        try {
            $prepare_sql = '
                INSERT INTO productos (
                    id,
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES (null, ?, ?, ?, ?, ?)
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene los detalles básicos de un producto para editar (sin JOIN).
     */
    public function readProducto(int|string $id): ?array
    {
        $id = (int) $id;

        try {
            $prepare_sql = '
                SELECT id, nombre, descripcion, precio, stock, categoria_id 
                FROM productos 
                WHERE id = ? 
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $stmt->bind_result(
                $prod_id,
                $nombre,
                $descripcion,
                $precio,
                $stock,
                $categoria_id
            );

            $producto = null;
            if ($stmt->fetch()) {
                $producto = [
                    'id'           => $prod_id,
                    'nombre'       => $nombre,
                    'descripcion'  => $descripcion,
                    'precio'       => $precio,
                    'stock'        => $stock,
                    'categoria_id' => $categoria_id,
                ];
            }

            $stmt->close();

            return $producto;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al leer el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Actualiza los detalles de un producto.
     */
    public function updateProducto(Producto $producto, int|string $id): bool
    {
        $id = (int) $id;

        try {
            $prepare_sql = '
                UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    stock = ?,
                    categoria_id = ?
                WHERE id = ?
            ';

            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * DELETE: Elimina un producto por su ID.
     */
    public function deleteProducto(int|string $id): bool
    {
        $id = (int) $id;

        try {
            $prepare_sql = 'DELETE FROM productos WHERE id = ? LIMIT 1';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('i', $id);

            $resultado = $stmt->execute();
            $stmt->close();

            return $resultado;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * SHOW: Obtiene todos los detalles de un producto (incluyendo el nombre de la categoría).
     */
    public function showProducto(int|string $id): ?array
    {
        $id = (int) $id;

        try {
            $prepare_sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE productos.id = ?
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $stmt->bind_result(
                $prod_id,
                $nombre,
                $descripcion,
                $categoria,
                $stock,
                $precio
            );

            $producto = null;
            if ($stmt->fetch()) {
                $producto = [
                    'id'          => $prod_id,
                    'nombre'      => $nombre,
                    'descripcion' => $descripcion,
                    'categoria'   => $categoria,
                    'stock'       => $stock,
                    'precio'      => $precio,
                ];
            }

            $stmt->close();

            return $producto;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al mostrar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * FILTER: Filtra productos por expresión de búsqueda (nombre, descripción o categoría).
     */
    public function filterProductos(string $expresion): array
    {
        try {
            $prepare_sql = '
                SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                WHERE CONCAT_WS(" ",
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre,
                    productos.stock,
                    productos.precio
                ) LIKE ?
                ORDER BY productos.id ASC
            ';

            $termino = '%' . $expresion . '%';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bind_param('s', $termino);
            $stmt->execute();

            $stmt->bind_result(
                $prod_id,
                $nombre,
                $descripcion,
                $categoria,
                $stock,
                $precio
            );

            $productos = [];
            while ($stmt->fetch()) {
                $productos[] = [
                    'id'          => $prod_id,
                    'nombre'      => $nombre,
                    'descripcion' => $descripcion,
                    'categoria'   => $categoria,
                    'stock'       => $stock,
                    'precio'      => $precio,
                ];
            }

            $stmt->close();

            return $productos;
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /**
     * ORDER: Ordena los productos según un criterio seguro (lista blanca de columnas).
     */
    public function orderProductos(int|string $criterio): mysqli_result
    {
        // Lista blanca para evitar inyección SQL en ORDER BY
        $columnasPermitidas = [
            1 => 'productos.id',
            2 => 'productos.nombre',
            3 => 'productos.descripcion',
            4 => 'categorias.nombre',
            5 => 'productos.stock',
            6 => 'productos.precio',
        ];
        $columnaOrden = $columnasPermitidas[(int) $criterio] ?? 'productos.id';
        try {
            $sql = "
SELECT
productos.id,
productos.nombre,
productos.descripcion,
categorias.nombre AS categoria,
productos.stock,
productos.precio
FROM productos
INNER JOIN categorias
ON productos.categoria_id = categorias.id
ORDER BY {$columnaOrden} ASC
";
            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
