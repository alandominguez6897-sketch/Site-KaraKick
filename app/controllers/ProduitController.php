<?php
declare(strict_types=1);

class ProduitController
{
    public static function index(): void
    {
        $songId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$songId) {
            header('Location: /catalogue');
            exit;
        }

        $song = Song::FindById($songId);

        if ($song === null) {
            header('Location: /catalogue');
            exit;
        }

        $similarSongs = array_values(array_slice(
            array_filter(
                Song::FindByCategory($song->category),
                fn(Song $s) => $s->id !== $song->id
            ),
            0,
            4
        ));

        $isPurchased = false;
        $hasPurchasedNoAssist = false;
        $hasPurchasedAssist = false;
        if (!empty($_SESSION['user_id'])) {
            $orders = Order::FindByUser((int) $_SESSION['user_id']);
            foreach ($orders as $order) {
                foreach ($order->items as $item) {
                    if ((int) ($item['idChanson'] ?? 0) === $song->id) {
                        $isPurchased = true;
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
            }
        }

        $cartEntry = Cart::FindEntryBySongId($song->id);
        $isInCart = $cartEntry !== null;
        $cartHasAssist = !empty($cartEntry['VocalAssist']);

        $audioSlug = preg_replace('/[^A-Za-z0-9]/', '', $song->artist . $song->title);
        $audioBasePath = __DIR__ . '/../../public/songs/';

        $showcaseFile = '/songs/' . $audioSlug . '_SHOWCASE.mp3';
        $noAssistFile = '/songs/' . $audioSlug . '_NOASSISTANCE.mp3';
        $assistFile   = '/songs/' . $audioSlug . '_ASSISTANCE.mp3';

        $audioShowcaseUrl = file_exists($audioBasePath . $audioSlug . '_SHOWCASE.mp3') ? $showcaseFile : null;
        $audioNoAssistUrl = file_exists($audioBasePath . $audioSlug . '_NOASSISTANCE.mp3') ? $noAssistFile : null;
        $audioAssistUrl   = file_exists($audioBasePath . $audioSlug . '_ASSISTANCE.mp3') ? $assistFile : null;

        $audioUrl = $isPurchased
            ? (!empty($_GET['vocal']) && $audioAssistUrl ? $audioAssistUrl : ($audioNoAssistUrl ?? $audioAssistUrl))
            : $audioShowcaseUrl;

        render('produit.php', [
            'pageTitle'      => htmlspecialchars($song->artist . ' - ' . $song->title) . ' - KaraKick',
            'pageCss'        => '',
            'songId'         => $song->id,
            'songName'       => $song->artist . ' - ' . $song->title,
            'description'    => $song->description,
            'prixBase'       => $song->price,
            'surcoutVocal'   => 8.0,
            'vocalPreChecked'=> !empty($_GET['vocal']),
            'isPurchased'    => $isPurchased,
            'hasPurchasedNoAssist' => $hasPurchasedNoAssist,
            'hasPurchasedAssist'   => $hasPurchasedAssist,
            'isInCart'       => $isInCart,
            'cartHasAssist'  => $cartHasAssist,
            'audioUrl'       => $audioUrl,
            'audioShowcaseUrl' => $audioShowcaseUrl,
            'audioNoAssistUrl' => $audioNoAssistUrl,
            'audioAssistUrl'   => $audioAssistUrl,
            'similarSongs'   => $similarSongs,
        ]);
    }
}
