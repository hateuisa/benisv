<?php

require_once __DIR__ . '/Database.php';

/**
 * Producto  —  Clase PADRE abstracta
 * ====================================
 * Contiene todos los atributos comunes del catálogo.
 * No se puede instanciar directamente; usa Panaderia o Pasteleria.
 *
 * Patrón: Class Table Inheritance (CTI)
 *   - Tabla propia: `productos`
 *   - Las hijas tienen su propia tabla con producto_id FK
 */
abstract class Producto
{
    // ── Ruta base de imágenes ──────────────────────────────────
    const RUTA_IMAGEN = 'assets/img/productos/';

    // ── Propiedades (mapean columnas de `productos`) ───────────
    protected ?int    $id            = null;
    protected string  $nombre;
    protected ?string $descripcion   = null;
    protected string  $slug;
    protected ?string $imagen        = null;   // solo el nombre: "tarta-queso.jpg"
    protected float   $precio;
    protected ?float  $precioOferta  = null;
    protected int     $stock         = 0;
    protected bool    $disponible    = true;
    protected bool    $destacado     = false;
    protected string  $tipo;                   // 'panaderia' | 'pasteleria'
    protected ?int    $categoriaId   = null;
    protected ?string $creadoEn      = null;
    protected ?string $actualizadoEn = null;

    // ── Constructor ────────────────────────────────────────────
    public function __construct(
        string  $nombre,
        float   $precio,
        string  $slug,
        ?int    $categoriaId = null
    ) {
        $this->nombre      = $nombre;
        $this->precio      = $precio;
        $this->slug        = $slug;
        $this->categoriaId = $categoriaId;
    }

    // ── Método abstracto: cada hija lo implementa ──────────────
    /**
     * Devuelve un array con los atributos específicos de la subclase.
     * Se usa internamente para persistir en la tabla hija.
     */
    abstract protected function getAtributosEspecificos(): array;

    /**
     * Persiste los atributos específicos en la tabla hija.
     * Cada subclase implementa su propia lógica de INSERT/UPDATE.
     */
    abstract protected function guardarEspecificos(PDO $pdo): void;

    /**
     * Rellena las propiedades específicas desde un array de BD.
     */
    abstract protected function cargarEspecificos(array $fila): void;

    // ── Persistencia ───────────────────────────────────────────

    /**
     * Guarda el producto (INSERT si es nuevo, UPDATE si ya existe).
     * Primero guarda en `productos`, luego llama a guardarEspecificos().
     */
    public function guardar(): bool
    {
        $pdo = Database::conexion();

        if ($this->id === null) {
            // ── INSERT ──
            $sql = "INSERT INTO productos
                        (nombre, descripcion, slug, imagen, precio, precio_oferta,
                         stock, disponible, destacado, tipo, categoria_id)
                    VALUES
                        (:nombre, :descripcion, :slug, :imagen, :precio, :precio_oferta,
                         :stock, :disponible, :destacado, :tipo, :categoria_id)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute($this->parametrosBase());
            $this->id = (int) $pdo->lastInsertId();

        } else {
            // ── UPDATE ──
            $sql = "UPDATE productos SET
                        nombre        = :nombre,
                        descripcion   = :descripcion,
                        slug          = :slug,
                        imagen        = :imagen,
                        precio        = :precio,
                        precio_oferta = :precio_oferta,
                        stock         = :stock,
                        disponible    = :disponible,
                        destacado     = :destacado,
                        categoria_id  = :categoria_id
                    WHERE id = :id";

            $params = $this->parametrosBase();
            $params[':id'] = $this->id;
            unset($params[':tipo']); // tipo no se actualiza

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }

        // Delegar el guardado de los atributos específicos a la subclase
        $this->guardarEspecificos($pdo);

        return true;
    }

    /**
     * Elimina el producto de la BD.
     * Por CASCADE en FK, también elimina su fila en la tabla hija.
     */
    public function eliminar(): bool
    {
        if ($this->id === null) return false;

        $stmt = Database::conexion()->prepare(
            'DELETE FROM productos WHERE id = :id'
        );
        return $stmt->execute([':id' => $this->id]);
    }

    // ── Consultas estáticas ────────────────────────────────────

    /**
     * Devuelve todos los productos disponibles.
     * Usa la vista v_catalogo que ya hace el JOIN con las tablas hijas.
     *
     * @return Producto[]
     */
    public static function todos(bool $soloDisponibles = true): array
    {
        $sql = 'SELECT * FROM v_catalogo';
        if ($soloDisponibles) {
            $sql .= ' WHERE disponible = 1';
        }
        $sql .= ' ORDER BY nombre';

        $filas = Database::conexion()->query($sql)->fetchAll();
        return array_map([self::class, 'fabricar'], $filas);
    }

    /**
     * Busca un producto por su ID.
     * Devuelve la subclase correcta (Panaderia o Pasteleria) o null.
     */
    public static function buscarPorId(int $id): ?static
    {
        $stmt = Database::conexion()->prepare(
            'SELECT * FROM v_catalogo WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();

        return $fila ? self::fabricar($fila) : null;
    }

    /**
     * Busca un producto por su slug.
     */
    public static function buscarPorSlug(string $slug): ?static
    {
        $stmt = Database::conexion()->prepare(
            'SELECT * FROM v_catalogo WHERE slug = :slug'
        );
        $stmt->execute([':slug' => $slug]);
        $fila = $stmt->fetch();

        return $fila ? self::fabricar($fila) : null;
    }

    /**
     * Devuelve los productos destacados.
     *
     * @return Producto[]
     */
    public static function destacados(): array
    {
        $stmt = Database::conexion()->query(
            'SELECT * FROM v_catalogo WHERE destacado = 1 AND disponible = 1'
        );
        return array_map([self::class, 'fabricar'], $stmt->fetchAll());
    }

    /**
     * Devuelve todos los productos de una categoría.
     *
     * @return Producto[]
     */
    public static function porCategoria(int $categoriaId): array
    {
        $stmt = Database::conexion()->prepare(
            'SELECT * FROM v_catalogo WHERE categoria_id = :cid AND disponible = 1'
        );
        $stmt->execute([':cid' => $categoriaId]);
        return array_map([self::class, 'fabricar'], $stmt->fetchAll());
    }

    // ── Fábrica ────────────────────────────────────────────────

    /**
     * A partir de una fila de BD, devuelve la subclase correcta.
     * Este es el método que implementa el polimorfismo de carga.
     */
    protected static function fabricar(array $fila): static
    {
        return match ($fila['tipo']) {
            'panaderia'  => Panaderia::desdeArray($fila),
            'pasteleria' => Pasteleria::desdeArray($fila),
            default      => throw new \InvalidArgumentException(
                "Tipo de producto desconocido: {$fila['tipo']}"
            ),
        };
    }

    /**
     * Hidrata una instancia con los campos comunes de la fila.
     * Las subclases llaman a este método y luego cargan sus específicos.
     */
    protected function hidratarBase(array $fila): void
    {
        $this->id            = (int) $fila['id'];
        $this->nombre        = $fila['nombre'];
        $this->descripcion   = $fila['descripcion']   ?? null;
        $this->slug          = $fila['slug'];
        $this->imagen        = $fila['imagen']        ?? null;
        $this->precio        = (float) $fila['precio'];
        $this->precioOferta  = isset($fila['precio_oferta']) ? (float) $fila['precio_oferta'] : null;
        $this->stock         = (int) $fila['stock'];
        $this->disponible    = (bool) $fila['disponible'];
        $this->destacado     = (bool) $fila['destacado'];
        $this->categoriaId   = isset($fila['categoria_id']) ? (int) $fila['categoria_id'] : null;
        $this->creadoEn      = $fila['created_at']    ?? null;
        $this->actualizadoEn = $fila['updated_at']    ?? null;
    }

    // ── Helpers ────────────────────────────────────────────────

    /** Devuelve la ruta completa de la imagen principal */
    public function getRutaImagen(): string
    {
        return $this->imagen
            ? self::RUTA_IMAGEN . $this->imagen
            : self::RUTA_IMAGEN . 'placeholder.jpg';
    }

    /** ¿Tiene precio de oferta activo? */
    public function tieneOferta(): bool
    {
        return $this->precioOferta !== null && $this->precioOferta < $this->precio;
    }

    /** Precio que se muestra (oferta si existe, normal si no) */
    public function getPrecioActual(): float
    {
        return $this->tieneOferta() ? $this->precioOferta : $this->precio;
    }

    /** ¿Hay stock disponible? */
    public function hayStock(): bool
    {
        return $this->disponible && $this->stock > 0;
    }

    // ── Array de parámetros comunes para PDO ───────────────────
    private function parametrosBase(): array
    {
        return [
            ':nombre'        => $this->nombre,
            ':descripcion'   => $this->descripcion,
            ':slug'          => $this->slug,
            ':imagen'        => $this->imagen,
            ':precio'        => $this->precio,
            ':precio_oferta' => $this->precioOferta,
            ':stock'         => $this->stock,
            ':disponible'    => (int) $this->disponible,
            ':destacado'     => (int) $this->destacado,
            ':tipo'          => $this->tipo,
            ':categoria_id'  => $this->categoriaId,
        ];
    }

    // ── Getters y Setters ──────────────────────────────────────
    public function getId(): ?int          { return $this->id; }
    public function getNombre(): string    { return $this->nombre; }
    public function getSlug(): string      { return $this->slug; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function getImagen(): ?string   { return $this->imagen; }
    public function getPrecio(): float     { return $this->precio; }
    public function getPrecioOferta(): ?float { return $this->precioOferta; }
    public function getStock(): int        { return $this->stock; }
    public function isDisponible(): bool   { return $this->disponible; }
    public function isDestacado(): bool    { return $this->destacado; }
    public function getTipo(): string      { return $this->tipo; }
    public function getCategoriaId(): ?int { return $this->categoriaId; }
    public function getCreadoEn(): ?string { return $this->creadoEn; }

    public function setNombre(string $v): void    { $this->nombre = $v; }
    public function setDescripcion(?string $v): void { $this->descripcion = $v; }
    public function setSlug(string $v): void      { $this->slug = $v; }
    public function setImagen(?string $v): void   { $this->imagen = $v; }
    public function setPrecio(float $v): void     { $this->precio = $v; }
    public function setPrecioOferta(?float $v): void { $this->precioOferta = $v; }
    public function setStock(int $v): void        { $this->stock = $v; }
    public function setDisponible(bool $v): void  { $this->disponible = $v; }
    public function setDestacado(bool $v): void   { $this->destacado = $v; }
    public function setCategoriaId(?int $v): void { $this->categoriaId = $v; }
}