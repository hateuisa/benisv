<?php

require_once __DIR__ . '/Producto.php';

/**
 * Panaderia  —  Clase HIJA de Producto
 * ======================================
 * Añade los atributos específicos de los productos de panadería.
 * Tabla propia: `productos_panaderia`
 *
 * Subcategorías disponibles:
 *   dulce | salado | sin_gluten | vegano | integral | tradicional
 */
class Panaderia extends Producto
{
    // ── Subcategorías válidas ──────────────────────────────────
    const SUBCATEGORIAS = [
        'dulce'       => 'Dulce',
        'salado'      => 'Salado',
        'sin_gluten'  => 'Sin gluten',
        'vegano'      => 'Vegano',
        'integral'    => 'Integral',
        'tradicional' => 'Tradicional',
    ];

    // ── Atributos específicos de panadería ────────────────────
    private string  $subcategoria;
    private ?int    $pesoGramos      = null;   // peso del producto (gramos)
    private int     $unidadesPaquete = 1;      // nº de unidades por paquete
    private ?string $ingredientes    = null;   // lista de ingredientes

    // ── Constructor ────────────────────────────────────────────
    public function __construct(
        string  $nombre,
        float   $precio,
        string  $slug,
        string  $subcategoria  = 'tradicional',
        ?int    $categoriaId   = null
    ) {
        parent::__construct($nombre, $precio, $slug, $categoriaId);
        $this->tipo          = 'panaderia';
        $this->subcategoria  = $subcategoria;
    }

    // ── Implementación de métodos abstractos ───────────────────

    protected function getAtributosEspecificos(): array
    {
        return [
            'subcategoria'     => $this->subcategoria,
            'peso_gramos'      => $this->pesoGramos,
            'unidades_paquete' => $this->unidadesPaquete,
            'ingredientes'     => $this->ingredientes,
        ];
    }

    protected function guardarEspecificos(PDO $pdo): void
    {
        // Comprueba si ya existe fila en la tabla hija
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM productos_panaderia WHERE producto_id = :id'
        );
        $stmt->execute([':id' => $this->id]);
        $existe = (bool) $stmt->fetchColumn();

        if (!$existe) {
            // INSERT en la tabla hija
            $sql = "INSERT INTO productos_panaderia
                        (producto_id, subcategoria, peso_gramos, unidades_paquete, ingredientes)
                    VALUES
                        (:producto_id, :subcategoria, :peso_gramos, :unidades_paquete, :ingredientes)";
        } else {
            // UPDATE en la tabla hija
            $sql = "UPDATE productos_panaderia SET
                        subcategoria     = :subcategoria,
                        peso_gramos      = :peso_gramos,
                        unidades_paquete = :unidades_paquete,
                        ingredientes     = :ingredientes
                    WHERE producto_id = :producto_id";
        }

        $pdo->prepare($sql)->execute([
            ':producto_id'     => $this->id,
            ':subcategoria'    => $this->subcategoria,
            ':peso_gramos'     => $this->pesoGramos,
            ':unidades_paquete'=> $this->unidadesPaquete,
            ':ingredientes'    => $this->ingredientes,
        ]);
    }

    protected function cargarEspecificos(array $fila): void
    {
        $this->subcategoria    = $fila['subcategoria']     ?? 'tradicional';
        $this->pesoGramos      = isset($fila['peso_gramos'])      ? (int) $fila['peso_gramos']      : null;
        $this->unidadesPaquete = isset($fila['unidades_paquete']) ? (int) $fila['unidades_paquete'] : 1;
        $this->ingredientes    = $fila['ingredientes']     ?? null;
    }

    // ── Fábrica: crea una instancia desde una fila de BD ──────
    public static function desdeArray(array $fila): static
    {
        $obj = new static(
            $fila['nombre'],
            (float) $fila['precio'],
            $fila['slug'],
            $fila['subcategoria'] ?? 'tradicional',
            isset($fila['categoria_id']) ? (int) $fila['categoria_id'] : null
        );
        $obj->hidratarBase($fila);
        $obj->cargarEspecificos($fila);
        return $obj;
    }

    // ── Consultas propias de panadería ─────────────────────────

    /**
     * Devuelve todos los productos de panadería.
     * @return Panaderia[]
     */
    public static function todos(bool $soloDisponibles = true): array
    {
        $sql = "SELECT * FROM v_catalogo WHERE tipo = 'panaderia'";
        if ($soloDisponibles) $sql .= ' AND disponible = 1';
        $sql .= ' ORDER BY nombre';

        $filas = Database::conexion()->query($sql)->fetchAll();
        return array_map(fn($f) => static::desdeArray($f), $filas);
    }

    /**
     * Filtra por subcategoría (p.ej. 'vegano', 'dulce').
     * @return Panaderia[]
     */
    public static function porSubcategoria(string $subcategoria): array
    {
        $stmt = Database::conexion()->prepare(
            "SELECT * FROM v_catalogo
             WHERE tipo = 'panaderia' AND subcategoria = :sub AND disponible = 1
             ORDER BY nombre"
        );
        $stmt->execute([':sub' => $subcategoria]);
        return array_map(fn($f) => static::desdeArray($f), $stmt->fetchAll());
    }

    // ── Helpers ────────────────────────────────────────────────

    /** Etiqueta legible de la subcategoría */
    public function getLabelSubcategoria(): string
    {
        return self::SUBCATEGORIAS[$this->subcategoria] ?? ucfirst($this->subcategoria);
    }

    /** Descripción del peso/cantidad: "800 g" o "6 unidades" */
    public function getDescripcionCantidad(): string
    {
        if ($this->unidadesPaquete > 1) {
            return $this->unidadesPaquete . ' unidades';
        }
        if ($this->pesoGramos !== null) {
            return $this->pesoGramos >= 1000
                ? round($this->pesoGramos / 1000, 2) . ' kg'
                : $this->pesoGramos . ' g';
        }
        return '';
    }

    // ── Getters y Setters ──────────────────────────────────────
    public function getSubcategoria(): string    { return $this->subcategoria; }
    public function getPesoGramos(): ?int        { return $this->pesoGramos; }
    public function getUnidadesPaquete(): int    { return $this->unidadesPaquete; }
    public function getIngredientes(): ?string   { return $this->ingredientes; }

    public function setSubcategoria(string $v): void   { $this->subcategoria = $v; }
    public function setPesoGramos(?int $v): void        { $this->pesoGramos = $v; }
    public function setUnidadesPaquete(int $v): void    { $this->unidadesPaquete = $v; }
    public function setIngredientes(?string $v): void   { $this->ingredientes = $v; }
}