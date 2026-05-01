<?php
declare(strict_types=1);

class HomeController
{
    public static function index(): void
    {
        try {
            $popularSongs = array_slice(Song::All(), 0, 4);
        } catch (Exception $e) {
            $popularSongs = [];
        }

        render('accueil.php', [
            'pageTitle'    => 'Accueil - KaraKick',
            'pageCss'      => '/css/accueil.css',
            'popularSongs' => $popularSongs,
        ]);
    }
}
