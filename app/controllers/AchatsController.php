<?php
declare(strict_types=1);

class AchatsController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $orders    = Order::FindByUser((int) $_SESSION['user_id']);
        $purchasesBySong = [];

        foreach ($orders as $order) {
            $date = (new DateTime($order->createdAt))->format('d M Y');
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
                        'date' => $date,
                        'hasAssist' => $hasAssist,
                    ];
                    continue;
                }

                // Si un achat avec assistance existe, on le préfère à la version sans assistance.
                if ($hasAssist && !$purchasesBySong[$songId]['hasAssist']) {
                    $purchasesBySong[$songId] = [
                        'songId' => $songId,
                        'song' => $item['artiste'] . ' - ' . $item['titre'],
                        'date' => $date,
                        'hasAssist' => true,
                    ];
                }
            }
        }

        $purchases = array_values(array_map(
            static fn(array $item): array => [
                'songId' => $item['songId'],
                'song' => $item['song'],
                'date' => $item['date'],
            ],
            $purchasesBySong
        ));

        render('achats.php', [
            'pageTitle' => 'Mes Achats - KaraKick',
            'pageCss'   => '',
            'purchases' => $purchases,
        ]);
    }
}
