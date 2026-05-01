<?php
declare(strict_types=1);

class LegalController
{
    public static function index(): void
    {
        render('legal/index.php', [
            'pageTitle' => 'Informations légales - KaraKick',
            'pageCss'   => '',
        ]);
    }

    public static function mentionsLegales(): void
    {
        render('legal/mentions-legales.php', [
            'pageTitle' => 'Mentions légales - KaraKick',
            'pageCss'   => '',
        ]);
    }

    public static function politiqueConfidentialite(): void
    {
        render('legal/politique-confidentialite.php', [
            'pageTitle' => 'Politique de confidentialité - KaraKick',
            'pageCss'   => '',
        ]);
    }

    public static function cgv(): void
    {
        render('legal/cgv.php', [
            'pageTitle' => 'CGV - KaraKick',
            'pageCss'   => '',
        ]);
    }
}
