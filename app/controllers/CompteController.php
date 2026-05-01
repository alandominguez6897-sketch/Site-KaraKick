<?php
declare(strict_types=1);

class CompteController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $orders          = Order::FindByUser((int) $_SESSION['user_id']);
        $purchasesBySong = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $songId = (int) ($item['idChanson'] ?? 0);
                if ($songId <= 0) {
                    continue;
                }

                $hasAssist = !empty($item['idOption']) || stripos((string) ($item['optionLibelle'] ?? ''), 'assistance') !== false;

                if (!isset($purchasesBySong[$songId])) {
                    $purchasesBySong[$songId] = [
                        'songId' => $songId,
                        'song' => $item['artiste'] . ' - ' . $item['titre'],
                        'hasAssist' => $hasAssist,
                    ];
                    continue;
                }

                if ($hasAssist && !$purchasesBySong[$songId]['hasAssist']) {
                    $purchasesBySong[$songId]['hasAssist'] = true;
                }
            }
        }

        $recentPurchases = array_values(array_map(
            static fn(array $item): array => [
                'songId' => $item['songId'],
                'song' => $item['song'],
            ],
            $purchasesBySong
        ));

        render('compte.php', [
            'pageTitle'       => 'Mon Compte - KaraKick',
            'pageCss'         => '',
            'recentPurchases' => array_slice($recentPurchases, 0, 3),
        ]);
    }

    public static function supprimerCompte(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        User::Delete($userId);

        $_SESSION = [];
        session_destroy();

        header('Location: /inscription');
        exit;
    }
}
