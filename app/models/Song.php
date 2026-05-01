<?php
declare(strict_types=1);

class Song
{
    public function __construct(
        public readonly int    $id,
        public readonly string $title,
        public readonly string $artist,
        public readonly string $category,
        public readonly float  $price,
        public readonly string $description,
    ) {}

    // ── Fabrique un Song à partir d'une ligne SQL ──────────────────────────────
    private static function fromRow(array $row): self
    {
        return new self(
            id:          (int)   $row['idChanson'],
            title:               $row['titre'],
            artist:              $row['artiste'],
            category:            $row['categorie'] ?? '',
            price:       (float) $row['prixBase'],
            description:         $row['description'] ?? '',
        );
    }

    // ── Toutes les chansons actives ────────────────────────────────────────────
    public static function All(): array
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM CHANSON ORDER BY artiste, titre'
        );
        $stmt->execute();

        return array_map(
            fn(array $row) => self::fromRow($row),
            $stmt->fetchAll()
        );
    }

    // ── Recherche par ID ───────────────────────────────────────────────────────
    public static function FindById(int $id): ?self
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM CHANSON WHERE idChanson = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    // ── Recherche par catégorie ────────────────────────────────────────────────
    public static function FindByCategory(string $category): array
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM CHANSON WHERE categorie = ? ORDER BY artiste, titre'
        );
        $stmt->execute([$category]);

        return array_map(
            fn(array $row) => self::fromRow($row),
            $stmt->fetchAll()
        );
    }
}
