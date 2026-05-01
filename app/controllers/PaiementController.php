<?php

class PaiementController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        render('paiement/index.php', [
            'pageTitle' => 'Paiement - KaraKick',
            'pageCss'   => '',
            'cartTotal' => Cart::GetTotalPrice(),
        ]);
    }

    public static function confirmation(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        // Transforme le panier en commande au moment de la validation paiement.
        if (!empty(Cart::GetItems())) {
            Order::CreateFromCart((int) $_SESSION['user_id']);
        }

        render('paiement/confirmation.php', [
            'pageTitle' => 'Paiement validé - KaraKick',
            'pageCss'   => '',
        ]);
    }
}
