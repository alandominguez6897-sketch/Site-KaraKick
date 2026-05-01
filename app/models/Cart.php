<?php

class Cart
{
    private static function init() : void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public static function GetItems() : array
    {
        self::init();

        // Panier vide → rien à faire
        if (empty($_SESSION['cart'])) {
            return [];
        }

        // 1. Extraire tous les SongId stockés en session
        $songIds = array_column($_SESSION['cart'], 'SongId');

        // 2. Construire autant de "?" que d'IDs pour la clause IN
        $placeholders = implode(',', array_fill(0, count($songIds), '?'));

        // 3. Une seule requête pour toutes les chansons
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare("
            SELECT
                c.idChanson,
                c.titre,
                c.artiste,
                c.prixBase
            FROM CHANSON c
            WHERE c.idChanson IN ($placeholders)
        ");
        $stmt->execute($songIds);

        // 4. Indexer les résultats par idChanson pour un accès rapide
        $songs = [];
        foreach ($stmt->fetchAll() as $row) {
            $songs[(int) $row['idChanson']] = $row;
        }

        // 5. Fusionner les données BDD avec les données de session
        $items = [];
        foreach ($_SESSION['cart'] as $entry) {
            $id   = $entry['SongId'];
            $song = $songs[$id] ?? null;

            if ($song === null) {
                continue;
            }

            $surcout = $entry['VocalAssist'] ? (float) ($entry['VocalSurcout'] ?? 0.0) : 0.0;
            $isUpgrade = (bool) ($entry['IsUpgrade'] ?? false);
            $prixTotal = $isUpgrade ? $surcout : ((float) $song['prixBase'] + $surcout);

            $items[] = [
                'SongId'        => $id,
                'titre'         => $song['titre'],
                'artiste'       => $song['artiste'],
                'prixBase'      => (float) $song['prixBase'],
                'VocalAssist'   => $entry['VocalAssist'],
                'IsUpgrade'     => $isUpgrade,
                'optionLibelle' => $entry['VocalAssist'] ? 'Avec assistance vocale' : null,
                'optionSurcout' => $surcout,
                'prixTotal'     => $prixTotal,
            ];
        }

        return $items;
    }

    public function AddItem(int $SongId, bool $VocalAssist = false, float $VocalSurcout = 0.0, bool $IsUpgrade = false) : void
    {
        self::init();

        $_SESSION['cart'][] = [
            'SongId'       => $SongId,
            'VocalAssist'  => $VocalAssist,
            'VocalSurcout' => $VocalSurcout,
            'IsUpgrade'    => $IsUpgrade,
        ];
    }

    public function UpsertItem(int $SongId, bool $VocalAssist = false, float $VocalSurcout = 0.0, bool $IsUpgrade = false) : void
    {
        self::init();

        foreach ($_SESSION['cart'] as $index => $entry) {
            if ((int) ($entry['SongId'] ?? 0) !== $SongId) {
                continue;
            }

            $currentAssist = (bool) ($entry['VocalAssist'] ?? false);

            if ($currentAssist && !$VocalAssist) {
                return;
            }

            if ($VocalAssist && !$currentAssist) {
                $_SESSION['cart'][$index]['VocalAssist'] = true;
                $_SESSION['cart'][$index]['VocalSurcout'] = $VocalSurcout;
                $_SESSION['cart'][$index]['IsUpgrade'] = $IsUpgrade;
            }

            return;
        }

        $this->AddItem($SongId, $VocalAssist, $VocalSurcout, $IsUpgrade);
    }

    public static function FindEntryBySongId(int $SongId): ?array
    {
        self::init();

        foreach ($_SESSION['cart'] as $entry) {
            if ((int) ($entry['SongId'] ?? 0) === $SongId) {
                return $entry;
            }
        }

        return null;
    }

    public function RemoveItem(int $Index) : void
    {
        self::init();

        unset($_SESSION['cart'][$Index]);

        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }

    public function Clear() : void
    {
        self::init();

        $_SESSION['cart'] = [];
    }

    public static function GetTotalPrice() : float
    {
        return array_reduce(
            self::GetItems(),
            fn(float $carry, array $item) => $carry + $item['prixTotal'],
            0.0
        );
    }
}