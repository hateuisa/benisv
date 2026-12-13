<?php


require_once __DIR__ . '/Database.php';

/**
 * Categoria
 * ==========
 * Gestiona las categorías del catálogo.
 * Tabla: `categorias`
 */
class Categoria
{
    const RUTA_IMAGEN = 'assets/img/categorias/';

    private ?int $id = null;
    private string $nombre;
    private string $slug;
    private ?string $descripcion = null;
    private ?string $imagen = null;   // nombre de archivo: "pan-artesano.jpg"
    private bool $activo = true;
    private ?string $creadoEn = null;

    public function __construct(string $nombre, string $slug)
    {
        $this->nombre = $nombre;
        $this->slug = $slug;
    }

    // ── Persistencia ───────────────────────────────────────────

    public function guardar(): bool
    {
        $pdo = Database::conexion();

        if ($this->id === null) {
            $stmt = $pdo->prepare(
                "INSERT INTO categorias (nombre, slug, descripcion, imagen, activo)
                 VALUES (:nombre, :slug, :descripcion, :imagen, :activo)"
            );
            $stmt->execute($this->parametros());
            $this->id = (int)$pdo->lastInsertId();
        } else {
            $stmt = $pdo->prepare(
                "UPDATE categorias SET
                    nombre      = :nombre,
                    slug        = :slug,
                    descripcion = :descripcion,
                    imagen      = :imagen,
                    activo      = :activo
                 WHERE id = :id"
            );
            $params = $this->parametros();
            $params[':id'] = $this->id;
            $stmt->execute($params);
        }

        return true;
    }

    public function eliminar(): bool
    {
        if ($this->id === null) return false;
        $stmt = Database::conexion()->prepare(
            'DELETE FROM categorias WHERE id = :id'
        );
        return $stmt->execute([':id' => $this->id]);
    }

    // ── Consultas estáticas ────────────────────────────────────

    /** @return Categoria[] */
    public static function todas(bool $soloActivas = true): array
    {
        $sql = 'SELECT * FROM categorias';
        if ($soloActivas) $sql .= ' WHERE activo = 1';
        $sql .= ' ORDER BY nombre';

        $filas = Database::conexion()->query($sql)->fetchAll();
        return array_map([self::class, 'desdeArray'], $filas);
    }

    public static function buscarPorId(int $id): ?static
    {
        $stmt = Database::conexion()->prepare(
            'SELECT * FROM categorias WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $fila = $stmt->fetch();
        return $fila ? static::desdeArray($fila) : null;
    }

    public static function buscarPorSlug(string $slug): ?static
    {
        $stmt = Database::conexion()->prepare(
            'SELECT * FROM categorias WHERE slug = :slug'
        );
        $stmt->execute([':slug' => $slug]);
        $fila = $stmt->fetch();
        return $fila ? static::desdeArray($fila) : null;
    }

    // ── Fábrica ────────────────────────────────────────────────
    public static function desdeArray(array $fila): static
    {
        $obj = new static($fila['nombre'], $fila['slug']);
        $obj->id = (int)$fila['id'];
        $obj->descripcion = $fila['descripcion'] ?? null;
        $obj->imagen = $fila['imagen'] ?? null;
        $obj->activo = (bool)$fila['activo'];
        $obj->creadoEn = $fila['created_at'] ?? null;
        return $obj;
    }

    // ── Helper ─────────────────────────────────────────────────
    public function getRutaImagen(): string
    {
        return $this->imagen
            ? self::RUTA_IMAGEN . $this->imagen
            : self::RUTA_IMAGEN . 'placeholder.jpg';
    }

    private function parametros(): array
    {
        return [
            ':nombre' => $this->nombre,
            ':slug' => $this->slug,
            ':descripcion' => $this->descripcion,
            ':imagen' => $this->imagen,
            ':activo' => (int)$this->activo,
        ];
    }

    // ── Getters y Setters ──────────────────────────────────────
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function getCreadoEn(): ?string
    {
        return $this->creadoEn;
    }

    public function setNombre(string $v): void
    {
        $this->nombre = $v;
    }

    public function setSlug(string $v): void
    {
        $this->slug = $v;
    }

    public function setDescripcion(?string $v): void
    {
        $this->descripcion = $v;
    }

    public function setImagen(?string $v): void
    {
        $this->imagen = $v;
    }

    public function setActivo(bool $v): void
    {
        $this->activo = $v;
    }
}