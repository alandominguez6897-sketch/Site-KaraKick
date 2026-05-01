<?php
declare(strict_types=1);

class Order
{
    public function __construct(
        public readonly int    $id,
        public readonly int    $userId,
        public readonly array  $items,
        public readonly float  $total,
        public readonly string $createdAt,
    ) {}

    // ── Récupère toutes les commandes d'un utilisateur ─────────────────────────
    public static function FindByUser(int $userId): array
    {
        $pdo = Database::getInstance();
        $commandeColumns = self::tableColumns($pdo, 'COMMANDE');

        $idCol    = self::firstExistingColumn($commandeColumns, ['idCommande', 'id', 'commandeId']);
        $userCol  = self::firstExistingColumn($commandeColumns, ['idUtilisateur', 'idUser', 'userId', 'idClient', 'utilisateurId']);
        $dateCol  = self::firstExistingColumn($commandeColumns, ['dateCommande', 'dateCreation', 'createdAt']);
        $totalCol = self::firstExistingColumn($commandeColumns, ['montantTotal', 'montant', 'total', 'prixTotal', 'montantCommande', 'totalTtc']);

        if ($idCol === null || $userCol === null) {
            return [];
        }

        $orderBy = $dateCol ?? $idCol;

        // 1. Récupère les commandes
        $stmt = $pdo->prepare(
            'SELECT * FROM COMMANDE
             WHERE ' . $userCol . ' = ?
             ORDER BY ' . $orderBy . ' DESC'
        );
        $stmt->execute([$userId]);
        $commandes = $stmt->fetchAll();

        if (empty($commandes)) {
            return [];
        }

        // 2. Pour chaque commande, récupère ses lignes avec le détail chanson
        $orders = [];
        foreach ($commandes as $row) {
            $stmtLignes = $pdo->prepare(
                'SELECT lc.*, c.titre, c.artiste, c.prixBase, o.libelle AS optionLibelle
                 FROM LIGNE_COMMANDE lc
                 JOIN CHANSON c ON c.idChanson = lc.idChanson
                 LEFT JOIN OPTION_PRODUIT o ON o.idOption = lc.idOption
                 WHERE lc.idCommande = ?'
            );
            $stmtLignes->execute([(int) $row[$idCol]]);
            $lignes = $stmtLignes->fetchAll();

            $orders[] = new self(
                id:        (int)   $row[$idCol],
                userId:    (int)   $row[$userCol],
                items:             $lignes,
                total:     (float) ($totalCol !== null ? ($row[$totalCol] ?? 0) : 0),
                createdAt:         (string) ($dateCol !== null ? ($row[$dateCol] ?? '') : ''),
            );
        }

        return $orders;
    }

    // ── Crée une commande depuis le panier session + vide le panier ────────────
    public static function CreateFromCart(int $userId): ?self
    {
        $items = Cart::GetItems();

        if (empty($items)) {
            return null;
        }

        $pdo   = Database::getInstance();
        $total = Cart::GetTotalPrice();
        $commandeColumns = self::tableColumns($pdo, 'COMMANDE');

        $userCol   = self::firstExistingColumn($commandeColumns, ['idUtilisateur', 'idUser', 'userId', 'idClient', 'utilisateurId']);
        $dateCol   = self::firstExistingColumn($commandeColumns, ['dateCommande', 'dateCreation', 'createdAt']);
        $statusCol = self::firstExistingColumn($commandeColumns, ['statut', 'status']);
        $totalCol  = self::firstExistingColumn($commandeColumns, ['montantTotal', 'montant', 'total', 'prixTotal', 'montantCommande', 'totalTtc']);

        if ($userCol === null) {
            throw new RuntimeException('Impossible de trouver la colonne utilisateur dans COMMANDE.');
        }

        // Transaction : tout réussit ou rien n'est enregistré
        $pdo->beginTransaction();

        try {
            $optionAssistanceId = null;
            $stmtOption = $pdo->prepare(
                "SELECT idOption FROM OPTION_PRODUIT WHERE libelle LIKE ? LIMIT 1"
            );
            $stmtOption->execute(['%assistance%']);
            $rowOption = $stmtOption->fetch();
            if ($rowOption) {
                $optionAssistanceId = (int) $rowOption['idOption'];
            }

            // 1. Insère la commande
            $insertColumns = [$userCol];
            $insertValues  = ['?'];
            $insertParams  = [$userId];

            if ($dateCol !== null) {
                $insertColumns[] = $dateCol;
                $insertValues[]  = 'NOW()';
            }

            if ($statusCol !== null) {
                $insertColumns[] = $statusCol;
                $insertValues[]  = '?';
                $insertParams[]  = 'en_attente';
            }

            if ($totalCol !== null) {
                $insertColumns[] = $totalCol;
                $insertValues[]  = '?';
                $insertParams[]  = $total;
            }

            $stmtCommande = $pdo->prepare(
                'INSERT INTO COMMANDE (' . implode(', ', $insertColumns) . ')
                 VALUES (' . implode(', ', $insertValues) . ')'
            );
            $stmtCommande->execute($insertParams);
            $commandeId = (int) $pdo->lastInsertId();

            // 2. Insère une ligne par article
            $stmtLigne = $pdo->prepare(
                'INSERT INTO LIGNE_COMMANDE (idCommande, idChanson, idOption, prixCapture)
                 VALUES (?, ?, ?, ?)'
            );
            foreach ($items as $item) {
                $idOption = ($item['VocalAssist'] && $optionAssistanceId !== null)
                    ? $optionAssistanceId
                    : null;

                $stmtLigne->execute([
                    $commandeId,
                    $item['SongId'],
                    $idOption,
                    $item['prixTotal'],
                ]);
            }

            $pdo->commit();

            // 3. Vide le panier session
            (new Cart())->Clear();

            return new self(
                id:        $commandeId,
                userId:    $userId,
                items:     $items,
                total:     $total,
                createdAt: date('Y-m-d H:i:s'),
            );

        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function tableColumns(PDO $pdo, string $table): array
    {
        $stmt = $pdo->query('SHOW COLUMNS FROM ' . $table);

        $columns = [];
        foreach ($stmt->fetchAll() as $row) {
            $field = (string) ($row['Field'] ?? '');
            if ($field !== '') {
                $columns[strtolower($field)] = $field;
            }
        }

        return $columns;
    }

    private static function firstExistingColumn(array $columns, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            $key = strtolower($candidate);
            if (isset($columns[$key])) {
                return $columns[$key];
            }
        }

        return null;
    }
}
