<?php
declare(strict_types=1);

class InformationsController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $user = User::FindById((int) $_SESSION['user_id']);

        if ($user === null) {
            session_destroy();
            header('Location: /connexion');
            exit;
        }

        render('informations/index.php', [
            'pageTitle' => 'Informations personnelles - KaraKick',
            'pageCss'   => '',
            'user'      => $user,
            'showPhone' => User::supportsPhone(),
            'showCompany' => User::supportsCompany(),
        ]);
    }

    public static function modifier(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $user  = User::FindById((int) $_SESSION['user_id']);
        if ($user === null) { session_destroy(); header('Location: /connexion'); exit; }

        $error = $_SESSION['info_error'] ?? null;
        unset($_SESSION['info_error']);

        render('informations/modifier.php', [
            'pageTitle' => 'Modifier mes informations - KaraKick',
            'pageCss'   => '',
            'user'      => $user,
            'error'     => $error,
            'showPhone' => User::supportsPhone(),
            'showCompany' => User::supportsCompany(),
        ]);
    }

    public static function handleModifier(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $nom      = trim($_POST['nom']      ?? '');
        $prenom   = trim($_POST['prenom']   ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';
        $phone    = trim($_POST['phone']    ?? '');
        $company  = trim($_POST['company']  ?? '');

        if (
            inputIsForbidden($nom)
            || inputIsForbidden($prenom)
            || inputIsForbidden($email)
            || inputIsForbidden($password)
            || inputIsForbidden($phone)
            || inputIsForbidden($company)
        ) {
            $_SESSION['info_error'] = 'Entrée non autorisée.';
            header('Location: /informations/modifier');
            exit;
        }

        if ($nom === '' || $prenom === '' || $email === '') {
            $_SESSION['info_error'] = 'Les champs Nom, Prénom et Email sont obligatoires.';
            header('Location: /informations/modifier');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info_error'] = 'Adresse email invalide.';
            header('Location: /informations/modifier');
            exit;
        }

        User::Update((int) $_SESSION['user_id'], $nom, $prenom, $email, $password, $phone, $company);

        header('Location: /informations');
        exit;
    }
}
