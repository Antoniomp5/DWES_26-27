<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: ProductoModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla productos
*/
class ProductoModel
{
    // Manejador de la conexión a la base de datos
    private PDO $conexion;

    /*
        Método: __construct()
        Descripción: Inicializa el modelo inyectando la conexión activa a la base de datos
        Parámetros:
            - $conexion (PDO): Objeto de conexión PDO activo
        Devuelve: void
    */
    public function __construct(PDO $conexion)
    {
        // Almacena la conexión recibida en la propiedad privada
        $this->conexion = $conexion;
    }

    /*
        Método: obtenerProductos()
        Descripción: Consulta todos los productos junto con el nombre de su categoría ordenados por ID
        Parámetros: Ninguno
        Devuelve: PDOStatement - Sentencia ya ejecutada; se recorre con foreach o fetch()
                  (cada fila llega como objeto stdClass por FETCH_OBJ)
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
        Nota: query() se usa porque la SQL no contiene datos del usuario; si los
              tuviera habría que usar prepare() + execute() para evitar inyección SQL.
    */
    public function obtenerProductos(): PDOStatement
    {
        try {
            // Consulta SQL para obtener todos los productos con su categoría asociada, así como las etiquetas asociadas a cada producto, ordenados por ID
            $sql = "
               SELECT
                    productos.id,
                    productos.nombre,
                    productos.descripcion,
                    categorias.nombre AS categoria,
                    productos.stock,
                    productos.precio,
                    (
                        SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                        FROM productos_etiquetas
                        INNER JOIN etiquetas
                            ON productos_etiquetas.etiqueta_id = etiquetas.id
                        WHERE productos_etiquetas.producto_id = productos.id
                    ) AS etiquetas
                FROM productos
                INNER JOIN categorias
                    ON productos.categoria_id = categorias.id
                ORDER BY productos.id ASC
            ";

            // Cambia el modo de fetch por defecto a objetos anónimos (stdClass).
            // Debe hacerse ANTES de query(): el PDOStatement hereda el modo en el momento de crearse
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            // Ejecuta la consulta directa y devuelve el objeto PDOStatement
            return $this->conexion->query($sql);
        } catch (PDOException $e) {
            // Relanza una excepción descriptiva si falla la consulta
            throw new RuntimeException(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Obtiene todas las categorías ordenadas alfabéticamente para poblar listas desplegables
        Parámetros: Ninguno
        Devuelve: array - Array asociativo con el id y nombre (categoria) de cada categoría
    */
    public function obtenerCategorias(): array
    {
        try {
            // Consulta SQL para obtener todas las categorías ordenadas por nombre
            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Establecer tipo fetch para obtener un array asociativo con id => categoria
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);

            // Con FETCH_KEY_PAIR, fetchAll() devuelve [id => categoria, ...]
            return $resultado->fetchAll();
        } catch (PDOException $e) {
            // Relanza una excepción descriptiva si falla la consulta de categorías
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerEtiquetas()
        Descripción: Obtiene todas las etiquetas ordenadas alfabéticamente para poblar listas de checkboxes
        Parámetros: Ninguno
        Devuelve: array - Array asociativo con el id y nombre (etiqueta) de cada etiqueta
    */
    public function obtenerEtiquetas(): array
    {
        try {
            // Consulta SQL para obtener todas las etiquetas ordenadas por nombre
            $sql = "SELECT id, nombre as etiqueta FROM etiquetas ORDER BY nombre ASC";

            // Modo de fetch KEY_PAIR (id => etiqueta); se fija antes de query() para que el
            // PDOStatement lo herede (si se fija después, no afecta a la sentencia ya creada)
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);

            // Devuelve [id => etiqueta, ...]
            return $resultado->fetchAll();
        } catch (PDOException $e) {
            // Relanza una excepción descriptiva si falla la consulta de etiquetas
            throw new Exception(
                'Error al obtener las etiquetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerEtiquetasProducto()
        Descripción: Obtiene un array simple con los IDs de las etiquetas asignadas a un producto
        Parámetros:
            - $id (int): ID del producto
        Devuelve: array - Array indexado con los IDs de las etiquetas (ej:)
        Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
    */
    public function obtenerEtiquetasProducto(int $id): array
    {
        try {
            $sql = '
                SELECT etiqueta_id
                FROM productos_etiquetas
                WHERE producto_id = :producto_id
            ';

            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':producto_id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las etiquetas del producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto()
        Descripción: Inserta un producto y sus etiquetas (tabla intermedia productos_etiquetas)
                     dentro de UNA ÚNICA TRANSACCIÓN.
        Parámetros:
            - $producto (Producto): Objeto con los datos del nuevo producto a insertar
            - $etiquetas (array): IDs de las etiquetas asignadas (puede estar vacío)
        Devuelve: bool - true si todo se confirmó (commit)
        Lanza: RuntimeException - Si algo falla, tras deshacer los cambios (rollBack)
    */
    public function createProducto(Producto $producto, array $etiquetas): bool
    {
        try {
            // Desactiva el autocommit: los cambios no son definitivos hasta llamar a commit()
            $this->conexion->beginTransaction();

            // Plantilla SQL parametrizada para insertar un nuevo producto
            $prepare_sql = '
                INSERT INTO productos (
                    nombre,
                    descripcion,
                    precio,
                    stock,
                    categoria_id
                ) VALUES ( 
                    :nombre, 
                    :descripcion, 
                    :precio, 
                    :stock, 
                    :categoria_id
                )
            ';

            // Prepara la sentencia SQL y obtiene el objeto PDOStatement
            $stmt = $this->conexion->prepare($prepare_sql);

            $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
            $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
            $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);

            // Ejecuta la sentencia preparada
            $stmt->execute();

            // Obtiene el ID autogenerado del producto recién insertado
            $producto_id = (int) $this->conexion->lastInsertId();

            // Inserta las etiquetas asociadas al producto en la tabla intermedia productos_etiquetas
            if (!empty($etiquetas)) {
                $insert_etiqueta_sql = '
                    INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
                    VALUES (:producto_id, :etiqueta_id)
                ';
                $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);

                $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
                $etiqueta_id_param = 0;
                $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

                foreach ($etiquetas as $etiqueta_id) {
                    $etiqueta_id_param = (int) $etiqueta_id;
                    $stmt_etiqueta->execute();
                }
            }

            // Confirma la transacción: producto y etiquetas se hacen permanentes a la vez
            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
Método: updateProducto()
Descripción: Actualiza los datos de un producto y sincroniza sus etiquetas
(tabla intermedia productos_etiquetas) dentro de UNA ÚNICA TRANSACCIÓN.
Parámetros:
- $producto (Producto): Objeto con los datos actualizados del producto (incluyendo su id)
- $etiquetas (array): IDs de las nuevas etiquetas asignadas (puede estar vacío)
Devuelve: bool - true si todo se confirmó (commit)
Lanza: RuntimeException - Si algo falla, tras deshacer los cambios (rollBack)
*/
    public function updateProducto(Producto $producto, array $etiquetas): bool
    {
        try {
            // Desactiva el autocommit: los cambios no son definitivos hasta llamar a commit()
            $this->conexion->beginTransaction();
            // 1. Actualiza los datos del producto existente
            $update_sql = '
UPDATE productos SET
nombre = :nombre,
descripcion = :descripcion,
precio = :precio,
stock = :stock,
categoria_id = :categoria_id
WHERE id = :id
';
            $stmt = $this->conexion->prepare($update_sql);
            $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
            $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
            $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
            $stmt->bindValue(':id', $producto->id, PDO::PARAM_INT);
            $stmt->execute();
            // 2. Elimina las etiquetas que tenía asignadas anteriormente este producto
            $delete_etiquetas_sql = '
DELETE FROM productos_etiquetas
WHERE producto_id = :producto_id
';
            $stmt_delete = $this->conexion->prepare($delete_etiquetas_sql);
            $stmt_delete->bindValue(':producto_id', $producto->id, PDO::PARAM_INT);
            $stmt_delete->execute();
            // 3. Inserta las nuevas etiquetas seleccionadas (si hay alguna)
            if (!empty($etiquetas)) {
                $insert_etiqueta_sql = '
INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
VALUES (:producto_id, :etiqueta_id)
';
                $stmt_etiqueta = $this->conexion->prepare($insert_etiqueta_sql);
                $producto_id = (int) $producto->id;
                $etiqueta_id_param = 0;
                $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
                $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);
                foreach ($etiquetas as $etiqueta_id) {
                    $etiqueta_id_param = (int) $etiqueta_id;
                    $stmt_etiqueta->execute();
                }
            }
            // Confirma la transacción: actualización y nuevas etiquetas se hacen permanentes
            $this->conexion->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            throw new RuntimeException(
                'Error al actualizar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
Método: showProducto()
Descripción: Obtiene los datos de un único producto por su ID junto con su categoría y etiquetas
Parámetros:
- $id (int): Identificador único del producto a consultar
Devuelve: object|false - Objeto stdClass con los datos del producto, o false si no existe
Lanza: RuntimeException - Envuelve la PDOException original si falla la consulta
*/
    public function showProducto(int $id): object|false
    {
        try {
            $sql = "
SELECT
productos.id,
productos.nombre,
productos.descripcion,
productos.categoria_id,
categorias.nombre AS categoria,
productos.stock,
productos.precio,
(
SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
FROM productos_etiquetas
INNER JOIN etiquetas
ON productos_etiquetas.etiqueta_id = etiquetas.id
WHERE productos_etiquetas.producto_id = productos.id
) AS etiquetas
FROM productos
INNER JOIN categorias
ON productos.categoria_id = categorias.id
WHERE productos.id = :id
LIMIT 1
";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
Método: orderProductos()
Descripción: Obtiene todos los productos ordenados según un criterio permitido
Parámetros:
- $criterio (int|string): Número de columna o nombre del campo por el que ordenar
Devuelve: PDOStatement - Sentencia ejecutada con resultados como stdClass
Lanza: RuntimeException - Si falla la consulta SQL
*/
    public function orderProductos(int|string $criterio): PDOStatement
    {
        try {
            // Lista blanca de columnas permitidas para evitar inyección SQL en ORDER BY
            $columnasPermitidas = [
                1 => 'productos.id',
                2 => 'productos.nombre',
                3 => 'productos.descripcion',
                4 => 'categorias.nombre',
                5 => 'productos.stock',
                6 => 'productos.precio',
                'id' => 'productos.id',
                'nombre' => 'productos.nombre',
                'descripcion' => 'productos.descripcion',
                'categoria' => 'categorias.nombre',
                'stock' => 'productos.stock',
                'precio' => 'productos.precio'
            ];
            // Si el criterio no está en la lista blanca, ordena por ID por defecto
            $orden = $columnasPermitidas[$criterio] ?? 'productos.id';
            $sql = "
SELECT
productos.id,
productos.nombre,
productos.descripcion,
categorias.nombre AS categoria,
productos.stock,
productos.precio,
(
SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
FROM productos_etiquetas
INNER JOIN etiquetas
ON productos_etiquetas.etiqueta_id = etiquetas.id
WHERE productos_etiquetas.producto_id = productos.id
) AS etiquetas
FROM productos
INNER JOIN categorias
ON productos.categoria_id = categorias.id
ORDER BY {$orden} ASC
";
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            return $this->conexion->query($sql);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
Método: deleteProducto()
Descripción: Elimina un producto y sus relaciones en productos_etiquetas dentro de una transacción
Parámetros:
- $id (int): ID del producto a eliminar
Devuelve: bool - true si el producto existía y fue eliminado, false si no se encontró
Lanza: RuntimeException - Si ocurre un error SQL durante el borrado
*/
    public function deleteProducto(int $id): bool
    {
        try {
            $this->conexion->beginTransaction();
            // 1. Elimina primero las etiquetas asociadas en la tabla intermedia
            $sqlEtiquetas = "DELETE FROM productos_etiquetas WHERE producto_id = :id";
            $stmtEtiquetas = $this->conexion->prepare($sqlEtiquetas);
            $stmtEtiquetas->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtEtiquetas->execute();
            // 2. Elimina el producto de la tabla principal
            $sqlProducto = "DELETE FROM productos WHERE id = :id";
            $stmtProducto = $this->conexion->prepare($sqlProducto);
            $stmtProducto->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtProducto->execute();
            $eliminado = $stmtProducto->rowCount() > 0;
            $this->conexion->commit();
            return $eliminado;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }
            throw new RuntimeException(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
Método: filterProductos()
Descripción: Filtra productos por una expresión de búsqueda en nombre, descripción, categoría o etiquetas
Parámetros:
- $expresion (string): Texto introducido por el usuario en el buscador
Devuelve: PDOStatement - Sentencia ejecutada con los productos que coinciden (como stdClass)
Lanza: RuntimeException - Si falla la consulta SQL
*/
    public function filterProductos(string $expresion): PDOStatement
    {
        try {
            $sql = "
SELECT
productos.id,
productos.nombre,
productos.descripcion,
categorias.nombre AS categoria,
productos.stock,
productos.precio,
(
SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
FROM productos_etiquetas
INNER JOIN etiquetas
ON productos_etiquetas.etiqueta_id = etiquetas.id
WHERE productos_etiquetas.producto_id = productos.id
) AS etiquetas
FROM productos
INNER JOIN categorias
ON productos.categoria_id = categorias.id
WHERE CONCAT_WS(' ',
productos.id,
productos.nombre,
productos.descripcion,
categorias.nombre,
productos.stock,
productos.precio,
(
SELECT GROUP_CONCAT(etiquetas.nombre SEPARATOR ' ')
FROM productos_etiquetas
INNER JOIN etiquetas
ON productos_etiquetas.etiqueta_id = etiquetas.id
WHERE productos_etiquetas.producto_id = productos.id
)
) LIKE :expresion
ORDER BY productos.id ASC
";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);
            $stmt->execute();
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            return $stmt;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
