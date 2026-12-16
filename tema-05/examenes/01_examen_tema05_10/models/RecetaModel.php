<?php

declare(strict_types=1);

/*
    Clase: RecetaModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla recetas
                 (relación 1:N con categorias y M:N con ingredientes)
*/
class RecetaModel
{
    private PDO $conexion;

    // Valores válidos del ENUM dificultad
    public const DIFICULTADES = ['facil' => 'Fácil', 'media' => 'Media', 'dificil' => 'Difícil'];

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /*
        Método: sqlListado()
        Descripción: SELECT base del listado (receta + categoría + ingredientes concatenados) sin ORDER BY
    */
    private function sqlListado(): string
    {
        return "
            SELECT
                recetas.id,
                recetas.titulo,
                recetas.descripcion,
                categorias.nombre AS categoria,
                (
                    SELECT GROUP_CONCAT(DISTINCT ingredientes.nombre ORDER BY ingredientes.nombre SEPARATOR ', ')
                    FROM recetas_ingredientes
                    INNER JOIN ingredientes
                        ON recetas_ingredientes.ingrediente_id = ingredientes.id
                    WHERE recetas_ingredientes.receta_id = recetas.id
                ) AS ingredientes,
                recetas.tiempo_minutos,
                recetas.raciones,
                recetas.dificultad
            FROM recetas
            INNER JOIN categorias
                ON recetas.categoria_id = categorias.id
        ";
    }

    /*
        Método: obtenerRecetas()
        Descripción: Consulta todas las recetas con su categoría e ingredientes ordenadas por ID
        Devuelve: PDOStatement (filas como stdClass)
    */
    public function obtenerRecetas(): PDOStatement
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($this->sqlListado() . ' ORDER BY recetas.id ASC');
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las recetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Devuelve [id => categoria] ordenado alfabéticamente
    */
    public function obtenerCategorias(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC')
                ->fetchAll();
        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientes()
        Descripción: Devuelve [id => ingrediente] ordenado alfabéticamente
    */
    public function obtenerIngredientes(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS ingrediente FROM ingredientes ORDER BY nombre ASC')
                ->fetchAll();
        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener los ingredientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: insertarIngredientes()
        Descripción: Inserta las filas de la tabla intermedia para una receta (se usa dentro de una transacción)
    */
    private function insertarIngredientes(int $receta_id, array $ingredientes): void
    {
        $stmt = $this->conexion->prepare('
            INSERT INTO recetas_ingredientes (receta_id, ingrediente_id)
            VALUES (:receta_id, :ingrediente_id)
        ');
        $stmt->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
        $ingrediente_id = 0;
        $stmt->bindParam(':ingrediente_id', $ingrediente_id, PDO::PARAM_INT);

        foreach (array_unique($ingredientes) as $valor) {
            $ingrediente_id = (int) $valor;
            $stmt->execute();
        }
    }

    /*
        Método: createReceta()
        Descripción: Inserta una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */
    public function createReceta(Receta $receta, array $ingredientes): bool
    {
        try {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('
                INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id)
                VALUES (:titulo, :descripcion, :tiempo_minutos, :raciones, :dificultad, :categoria_id)
            ');
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->execute();

            $receta_id = (int) $this->conexion->lastInsertId();

            $this->insertarIngredientes($receta_id, $ingredientes);

            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
        Método: readRecetas()
        Descripción: Consulta todas las recetas con su categoría e ingredientes ordenadas por ID
        Devuelve: PDOStatement (filas como stdClass)
    */
    public function readRecetas(): PDOStatement
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($this->sqlListado() . ' ORDER BY recetas.id ASC');
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las recetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
    /*
        Método: obtenerIngredientesReceta()
        Descripción: Devuelve [id => ingrediente] ordenado alfabéticamente
    */
    public function obtenerIngredientesReceta(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS ingrediente FROM ingredientes ORDER BY nombre ASC')
                ->fetchAll();
        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener los ingredientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateReceta()
        Descripción: Actualiza una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */

    public function updateReceta(Receta $receta, array $ingredientes): bool
    {
        try {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('
                INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id)
                VALUES (:titulo, :descripcion, :tiempo_minutos, :raciones, :dificultad, :categoria_id)
            ');
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->execute();

            $receta_id = (int) $this->conexion->lastInsertId();

            $this->insertarIngredientes($receta_id, $ingredientes);

            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: showReceta()
        Descripción: Muestra una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - devuelve un getMessage().
    */

    public function showReceta(int $receta_id): ?stdClass
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            $stmt = $this->conexion->prepare($this->sqlListado() . ' WHERE recetas.id = :receta_id');
            $stmt->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch() ?: null;
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteReceta()
        Descripción: Elimina una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */

    public function deleteReceta(int $receta_id): bool
    {
        try {
            $this->conexion->beginTransaction();

            // Eliminar los ingredientes asociados a la receta
            $stmtIngredientes = $this->conexion->prepare('DELETE FROM recetas_ingredientes WHERE receta_id = :receta_id');
            $stmtIngredientes->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
            $stmtIngredientes->execute();

            // Eliminar la receta
            $stmtReceta = $this->conexion->prepare('DELETE FROM recetas WHERE id = :receta_id');
            $stmtReceta->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
            $stmtReceta->execute();

            $this->conexion->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al eliminar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
