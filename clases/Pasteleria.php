<?php

require_once __DIR__ . '/Producto.php';

/**
 * Pasteleria  —  Clase HIJA de Producto
 * =======================================
 * Añade los atributos específicos de los productos de pastelería.
 * Tabla propia: `productos_pasteleria`
 *
 * Tamaños: individual | pequeño | mediano | grande | xl
 * Especialidades: cumpleanos | boda | bautizo | comunion | corporativo | sin_ocasion
 */
class Pasteleria extends Producto
{
    // ── Valores válidos ────────────────────────────────────────
    const TAMANIOS = [
        'individual' => 'Individual',
        'pequeño'    => 'Pequeño',
        'mediano'    => 'Mediano',
        'grande'     => 'Grande',
        'xl'         => 'XL',
    ];

    const ESPECIALIDADES = [
        'cumpleanos'  => 'Cumpleaños',
        'boda'        => 'Boda',
        'bautizo'     => 'Bautizo',
        'comunion'    => 'Comunión',
        'corporativo' => 'Corporativo',
        'sin_ocasion' => 'Sin ocasión especial',
    ];

    // ── Atributos específicos de pastelería ───────────────────
    private string  $tamanio;
    private string  $especialidad        = 'sin_ocasion';
    private bool    $personalizable      = false;
    private ?string $notaPersonalizacion = null;   // texto/dedicatoria del cliente
    private ?int    $porciones           = null;   // raciones estimadas
    private int     $diasAntelacion      = 0;      // días mínimos de encargo

    // ── Constructor ────────────────────────────────────────────
    public function __construct(
        string  $nombre,
        float   $precio,
        string  $slug,
        string  $tamanio      = 'mediano',
        string  $especialidad = 'sin_ocasion',
        ?int    $categoriaId  = null
    ) {
        parent::__construct($nombre, $precio, $slug, $categoriaId);
        $this->tipo         = 'pasteleria';
        $this->tamanio      = $tamanio;
        $this->especialidad = $especialidad;
    }

    // ── Implementación de métodos abstractos ───────────────────

    protected function getAtributosEspecificos(): array
    {
        return [
            'tamanio'              => $this->tamanio,
            'especialidad'         => $this->especialidad,
            'personalizable'       => $this->personalizable,
            'nota_personalizacion' => $this->notaPersonalizacion,
            'porciones'            => $this->porciones,
            'dias_antelacion'      => $this->diasAntelacion,
        ];
    }

    protected function guardarEspecificos(PDO $pdo): void
    {
        $stmt = $pdo->prepare(
            'SELECT COUNT(*) FROM productos_pasteleria WHERE producto_id = :id'
        );
        $stmt->execute([':id' => $this->id]);
        $existe = (bool) $stmt->fetchColumn();

        if (!$existe) {
            $sql = "INSERT INTO productos_pasteleria
                        (producto_id, tamanio, especialidad, personalizable,
                         nota_personalizacion, porciones, dias_antelacion)
                    VALUES
                        (:producto_id, :tamanio, :especialidad, :personalizable,
                         :nota_personalizacion, :porciones, :dias_antelacion)";
        } else {
            $sql = "UPDATE productos_pasteleria SET
                        tamanio              = :tamanio,
                        especialidad         = :especialidad,
                        personalizable       = :personalizable,
                        nota_personalizacion = :nota_personalizacion,
                        porciones            = :porciones,
                        dias_antelacion      = :dias_antelacion
                    WHERE producto_id = :producto_id";
        }

        $pdo->prepare($sql)->execute([
            ':producto_id'          => $this->id,
            ':tamanio'              => $this->tamanio,
            ':especialidad'         => $this->especialidad,
            ':personalizable'       => (int) $this->personalizable,
            ':nota_personalizacion' => $this->notaPersonalizacion,
            ':porciones'            => $this->porciones,
            ':dias_antelacion'      => $this->diasAntelacion,
        ]);
    }

    protected function cargarEspecificos(array $fila): void
    {
        $this->tamanio              = $fila['tamanio']              ?? 'mediano';
        $this->especialidad         = $fila['especialidad']         ?? 'sin_ocasion';
        $this->personalizable       = (bool) ($fila['personalizable'] ?? false);
        $this->notaPersonalizacion  = $fila['nota_personalizacion'] ?? null;
        $this->porciones            = isset($fila['porciones'])     ? (int) $fila['porciones'] : null;
        $this->diasAntelacion       = isset($fila['dias_antelacion']) ? (int) $fila['dias_antelacion'] : 0;
    }

    // ── Fábrica ────────────────────────────────────────────────
    public static function desdeArray(array $fila): static
    {
        $obj = new static(
            $fila['nombre'],
            (float) $fila['precio'],
            $fila['slug'],
            $fila['tamanio']      ?? 'mediano',
            $fila['especialidad'] ?? 'sin_ocasion',
            isset($fila['categoria_id']) ? (int) $fila['categoria_id'] : null
        );
        $obj->hidratarBase($fila);
        $obj->cargarEspecificos($fila);
        return $obj;
    }

    // ── Consultas propias de pastelería ────────────────────────

    /**
     * Devuelve todos los productos de pastelería.
     * @return Pasteleria[]
     */
    public static function todos(bool $soloDisponibles = true): array
    {
        $sql = "SELECT * FROM v_catalogo WHERE tipo = 'pasteleria'";
        if ($soloDisponibles) $sql .= ' AND disponible = 1';
        $sql .= ' ORDER BY nombre';

        $filas = Database::conexion()->query($sql)->fetchAll();
        return array_map(fn($f) => static::desdeArray($f), $filas);
    }

    /**
     * Filtra por especialidad (p.ej. 'boda', 'cumpleanos').
     * @return Pasteleria[]
     */
    public static function porEspecialidad(string $especialidad): array
    {
        $stmt = Database::conexion()->prepare(
            "SELECT * FROM v_catalogo
             WHERE tipo = 'pasteleria' AND especialidad = :esp AND disponible = 1
             ORDER BY tamanio"
        );
        $stmt->execute([':esp' => $especialidad]);
        return array_map(fn($f) => static::desdeArray($f), $stmt->fetchAll());
    }

    /**
     * Devuelve los productos personalizables.
     * @return Pasteleria[]
     */
    public static function personalizables(): array
    {
        $stmt = Database::conexion()->query(
            "SELECT * FROM v_catalogo
             WHERE tipo = 'pasteleria' AND personalizable = 1 AND disponible = 1"
        );
        return array_map(fn($f) => static::desdeArray($f), $stmt->fetchAll());
    }

    // ── Helpers ────────────────────────────────────────────────

    /** Etiqueta legible del tamaño */
    public function getLabelTamanio(): string
    {
        return self::TAMANIOS[$this->tamanio] ?? ucfirst($this->tamanio);
    }

    /** Etiqueta legible de la especialidad */
    public function getLabelEspecialidad(): string
    {
        return self::ESPECIALIDADES[$this->especialidad] ?? ucfirst($this->especialidad);
    }

    /** ¿Necesita encargo con antelación? */
    public function requiereAntelacion(): bool
    {
        return $this->diasAntelacion > 0;
    }

    /** Texto descriptivo del plazo de encargo */
    public function getTextoAntelacion(): string
    {
        if (!$this->requiereAntelacion()) return 'Disponible al momento';

        return $this->diasAntelacion === 1
            ? 'Encargar con 1 día de antelación'
            : "Encargar con {$this->diasAntelacion} días de antelación";
    }

    // ── Getters y Setters ──────────────────────────────────────
    public function getTamanio(): string              { return $this->tamanio; }
    public function getEspecialidad(): string         { return $this->especialidad; }
    public function isPersonalizable(): bool          { return $this->personalizable; }
    public function getNotaPersonalizacion(): ?string { return $this->notaPersonalizacion; }
    public function getPorciones(): ?int              { return $this->porciones; }
    public function getDiasAntelacion(): int          { return $this->diasAntelacion; }

    public function setTamanio(string $v): void              { $this->tamanio = $v; }
    public function setEspecialidad(string $v): void         { $this->especialidad = $v; }
    public function setPersonalizable(bool $v): void         { $this->personalizable = $v; }
    public function setNotaPersonalizacion(?string $v): void { $this->notaPersonalizacion = $v; }
    public function setPorciones(?int $v): void              { $this->porciones = $v; }
    public function setDiasAntelacion(int $v): void          { $this->diasAntelacion = $v; }
}