<?php
declare(strict_types=1);

class User
{
    private static ?array $utilisateurColumns = null;

    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $passwordHash,
        public readonly string $phone   = '',
        public readonly string $company = '',
    ) {}

    // ── Fabrique un User à partir d'une ligne SQL ──────────────────────────────
    private static function fromRow(array $row): self
    {
        $phone = '';
        foreach (['telephone', 'phone', 'tel', 'numeroTelephone'] as $key) {
            if (array_key_exists($key, $row)) {
                $phone = (string) ($row[$key] ?? '');
                break;
            }
        }

        $company = '';
        foreach (['entreprise', 'company', 'societe'] as $key) {
            if (array_key_exists($key, $row)) {
                $company = (string) ($row[$key] ?? '');
                break;
            }
        }

        return new self(
            id:           (int) $row['idUtilisateur'],
            name:         $row['prenom'] . ' ' . $row['nom'],
            email:        $row['email'],
            passwordHash: $row['motDePasseHash'],
            phone:        $phone,
            company:      $company,
        );
    }
    // ── Recherche par email + nom + prénom (récupération de compte) ────────────
    public static function FindByIdentity(string $email, string $nom, string $prenom): ?self
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM UTILISATEUR
             WHERE email = ? AND nom = ? AND prenom = ?
             LIMIT 1'
        );
        $stmt->execute([$email, $nom, $prenom]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }
    // ── Recherche par e-mail ───────────────────────────────────────────────────
    public static function FindByEmail(string $email): ?self
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM UTILISATEUR WHERE email = ? LIMIT 1'
        );
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    // ── Recherche par ID ───────────────────────────────────────────────────────
    public static function FindById(int $id): ?self
    {
        $stmt = Database::getInstance()->prepare(
            'SELECT * FROM UTILISATEUR WHERE idUtilisateur = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? self::fromRow($row) : null;
    }

    // ── Création d'un compte ───────────────────────────────────────────────────
    public static function Create(string $nom, string $prenom, string $email, string $password): ?self
    {
        $pdo = Database::getInstance();

        // Vérifie que l'e-mail n'est pas déjà pris
        if (self::FindByEmail($email) !== null) {
            return null;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            'INSERT INTO UTILISATEUR (nom, prenom, email, motDePasseHash, role, dateCreation)
             VALUES (?, ?, ?, ?, ?, NOW())'
        );
        $stmt->execute([$nom, $prenom, $email, $hash, 'client']);

        return self::FindById((int) $pdo->lastInsertId());
    }

    // ── Mise à jour du profil ──────────────────────────────────────────────────
    public static function Update(int $id, string $nom, string $prenom, string $email, string $password, string $phone, string $company): bool
    {
        $pdo = Database::getInstance();
        $columns = self::utilisateurColumns($pdo);

        $sets = ['nom = ?', 'prenom = ?', 'email = ?'];
        $params = [$nom, $prenom, $email];

        if ($password !== '') {
            $sets[] = 'motDePasseHash = ?';
            $params[] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (in_array('telephone', $columns, true)) {
            $sets[] = 'telephone = ?';
            $params[] = $phone;
        } elseif (in_array('phone', $columns, true)) {
            $sets[] = 'phone = ?';
            $params[] = $phone;
        } elseif (in_array('tel', $columns, true)) {
            $sets[] = 'tel = ?';
            $params[] = $phone;
        } elseif (in_array('numerotelephone', $columns, true)) {
            $sets[] = 'numeroTelephone = ?';
            $params[] = $phone;
        }

        if (in_array('entreprise', $columns, true)) {
            $sets[] = 'entreprise = ?';
            $params[] = $company;
        } elseif (in_array('company', $columns, true)) {
            $sets[] = 'company = ?';
            $params[] = $company;
        } elseif (in_array('societe', $columns, true)) {
            $sets[] = 'societe = ?';
            $params[] = $company;
        }

        $params[] = $id;

        $stmt = $pdo->prepare(
            'UPDATE UTILISATEUR SET ' . implode(', ', $sets) . ' WHERE idUtilisateur = ?'
        );

        return $stmt->execute($params);
    }

    public static function supportsPhone(): bool
    {
        $columns = self::utilisateurColumns(Database::getInstance());

        return in_array('telephone', $columns, true)
            || in_array('phone', $columns, true)
            || in_array('tel', $columns, true)
            || in_array('numerotelephone', $columns, true);
    }

    public static function supportsCompany(): bool
    {
        $columns = self::utilisateurColumns(Database::getInstance());

        return in_array('entreprise', $columns, true)
            || in_array('company', $columns, true)
            || in_array('societe', $columns, true);
    }

    // ── Suppression du compte (cascade manuelle) ───────────────────────────────
    public static function Delete(int $id): bool
    {
        $pdo = Database::getInstance();
        $pdo->beginTransaction();

        try {
            // 1. Lignes de commande liées aux commandes de l'utilisateur
            $pdo->prepare(
                'DELETE lc FROM LIGNE_COMMANDE lc
                 INNER JOIN COMMANDE c ON c.idCommande = lc.idCommande
                 WHERE c.idUtilisateur = ?'
            )->execute([$id]);

            // 2. Commandes de l'utilisateur
            $pdo->prepare(
                'DELETE FROM COMMANDE WHERE idUtilisateur = ?'
            )->execute([$id]);

            // 3. Messages de l'utilisateur (si la table existe)
            try {
                $pdo->prepare(
                    'DELETE FROM MESSAGE WHERE idUtilisateur = ?'
                )->execute([$id]);
            } catch (\PDOException $e) {
                // Table MESSAGE absente ou colonne différente : on ignore
            }

            // 4. Utilisateur
            $stmt = $pdo->prepare(
                'DELETE FROM UTILISATEUR WHERE idUtilisateur = ?'
            );
            $stmt->execute([$id]);

            $pdo->commit();
            return true;

        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function utilisateurColumns(PDO $pdo): array
    {
        if (self::$utilisateurColumns !== null) {
            return self::$utilisateurColumns;
        }

        $columnRows = $pdo->query('SHOW COLUMNS FROM UTILISATEUR')->fetchAll();
        self::$utilisateurColumns = array_map(
            fn(array $row): string => strtolower((string) $row['Field']),
            $columnRows
        );

        return self::$utilisateurColumns;
    }
}
