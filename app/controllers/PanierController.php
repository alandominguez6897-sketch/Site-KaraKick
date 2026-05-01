<?php
declare(strict_types=1);

class PanierController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $cartItems = Cart::GetItems();
        $cartTotal = Cart::GetTotalPrice();

        render('panier.php', [
            'pageTitle' => 'Mon Panier - KaraKick',
            'pageCss'   => '',
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
        ]);
    }

    public static function ajouter(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $songId      = filter_input(INPUT_POST, 'song_id',       FILTER_VALIDATE_INT);
        $vocalAssist = filter_input(INPUT_POST, 'vocal_assist',  FILTER_VALIDATE_BOOLEAN);
        $vocalSurcout = (float) ($_POST['vocal_surcout'] ?? 0.0);

        if ($songId !== null && $songId !== false) {
            $hasPurchasedNoAssist = false;
            $hasPurchasedAssist   = false;

            $orders = Order::FindByUser((int) $_SESSION['user_id']);
            foreach ($orders as $order) {
                foreach ($order->items as $item) {
                    if ((int) ($item['idChanson'] ?? 0) !== (int) $songId) {
                        continue;
                    }

                    $hasOption = !empty($item['idOption'])
                        || stripos((string) ($item['optionLibelle'] ?? ''), 'assistance') !== false;

                    if (!$hasOption) {
                        $prixCapture = isset($item['prixCapture']) ? (float) $item['prixCapture'] : null;
                        $prixBase = isset($item['prixBase']) ? (float) $item['prixBase'] : null;
                        if ($prixCapture !== null && $prixBase !== null) {
                            $hasOption = abs($prixCapture - $prixBase) > 0.01;
                        }
                    }

                    if ($hasOption) {
                        $hasPurchasedAssist = true;
                    } else {
                        $hasPurchasedNoAssist = true;
                    }
                }
            }

            $existingEntry = Cart::FindEntryBySongId((int) $songId);
            $existingHasAssist = !empty($existingEntry['VocalAssist']);

            if ($hasPurchasedAssist || $existingHasAssist) {
                $referer = self::buildRedirectUrl((int) $songId, (bool) $vocalAssist);
                header('Location: ' . $referer);
                exit;
            }

            $isUpgrade = false;
            if ($hasPurchasedNoAssist) {
                if (!(bool) $vocalAssist) {
                    $referer = self::buildRedirectUrl((int) $songId, (bool) $vocalAssist);
                    header('Location: ' . $referer);
                    exit;
                }

                $isUpgrade = true;
            }

            $cart = new Cart();
            $cart->UpsertItem((int) $songId, (bool) $vocalAssist, $vocalSurcout, $isUpgrade);
        }

        $referer = self::buildRedirectUrl((int) ($songId ?: 0), (bool) $vocalAssist);
        header('Location: ' . $referer);
        exit;
    }

    private static function buildRedirectUrl(int $songId, bool $vocalAssist): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/catalogue';

        if (!$vocalAssist || strpos($referer, '/produit') === false) {
            return $referer;
        }

        $parts = parse_url($referer);
        $path = $parts['path'] ?? '/produit';

        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $query['vocal'] = '1';
        if (!isset($query['id']) && $songId > 0) {
            $query['id'] = (string) $songId;
        }

        return $path . '?' . http_build_query($query);
    }

    public static function supprimer(): void
    {
        $index = filter_input(INPUT_POST, 'index', FILTER_VALIDATE_INT);

        if ($index !== null && $index !== false) {
            $cart = new Cart();
            $cart->RemoveItem($index);
        }

        header('Location: /panier');
        exit;
    }
}
