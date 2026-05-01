<?php
declare(strict_types=1);

class CatalogueController
{
    public static function index(): void
    {
        $category = trim($_GET['category'] ?? '');

        $allSongsData  = Song::All();
        $allCategories = array_values(array_unique(
            array_filter(array_map(fn(Song $s) => $s->category, $allSongsData))
        ));

        $allSongs     = $category !== '' ? Song::FindByCategory($category) : $allSongsData;

        $filtresState = !empty($_GET['filtres']);

        render('catalogue.php', [
            'pageTitle'     => 'Catalogue - KaraKick',
            'pageCss'       => '',
            'allSongs'      => $allSongs,
            'allCategories' => $allCategories,
            'filtresState'  => $filtresState,
        ]);
    }
}
