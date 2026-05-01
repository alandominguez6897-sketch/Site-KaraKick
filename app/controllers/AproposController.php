<?php
declare(strict_types=1);

class AproposController
{
    public static function index(): void
    {
        render('apropos.php', [
            'pageTitle' => 'À propos - KaraKick',
            'pageCss'   => '',
        ]);
    }
}
