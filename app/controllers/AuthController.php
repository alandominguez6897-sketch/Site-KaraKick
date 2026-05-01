<?php
declare(strict_types=1);

class AuthController
{
    public static function connexion(): void
    {
        $error = $_SESSION['auth_error'] ?? null;
        unset($_SESSION['auth_error']);

        render('auth/connexion.php', [
            'pageTitle' => 'Connexion - KaraKick',
            'pageCss'   => '',
            'error'     => $error,
        ]);
    }

    public static function handleConnexion(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';

        if (inputIsForbidden($email) || inputIsForbidden($password)) {
            $_SESSION['auth_error'] = 'Entrée non autorisée.';
            header('Location: /connexion');
            exit;
        }

        if ($email === '' || $password === '') {
            header('Location: /connexion');
            exit;
        }

        $user = User::FindByEmail($email);

        if ($user !== null && password_verify($password, $user->passwordHash)) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user->id;
            $_SESSION['user_name'] = $user->name;
            header('Location: /compte');
            exit;
        }

        $_SESSION['auth_error'] = 'Email ou mot de passe incorrect.';
        header('Location: /connexion');
        exit;
    }

    public static function inscription(): void
    {
        $error = $_SESSION['inscription_error'] ?? null;
        unset($_SESSION['inscription_error']);

        render('auth/inscription.php', [
            'pageTitle' => 'Inscription - KaraKick',
            'pageCss'   => '',
            'error'     => $error,
        ]);
    }

    public static function handleInscription(): void
    {
        $nom      = trim($_POST['nom']      ?? '');
        $prenom   = trim($_POST['prenom']   ?? '');
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password'] ?? '';

        if (
            inputIsForbidden($nom)
            || inputIsForbidden($prenom)
            || inputIsForbidden($email)
            || inputIsForbidden($password)
        ) {
            $_SESSION['inscription_error'] = 'Entrée non autorisée.';
            header('Location: /inscription');
            exit;
        }

        if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
            header('Location: /inscription');
            exit;
        }

        if (empty($_POST['cgv_consent'])) {
            $_SESSION['inscription_error'] = 'Vous devez accepter les CGV et la politique de confidentialité.';
            header('Location: /inscription');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: /inscription');
            exit;
        }

        $user = User::Create($nom, $prenom, $email, $password);

        if ($user === null) {
            $_SESSION['inscription_error'] = 'Cette adresse email est déjà utilisée.';
            header('Location: /inscription');
            exit;
        }

        header('Location: /connexion');
        exit;
    }

    public static function deconnexion(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: /connexion');
        exit;
    }

    public static function motDePasseOublie(): void
    {
        $error = $_SESSION['forgot_error'] ?? null;
        unset($_SESSION['forgot_error']);

        render('auth/mot-de-passe-oublie.php', [
            'pageTitle' => 'Accès au compte - KaraKick',
            'pageCss'   => '',
            'error'     => $error,
        ]);
    }

    public static function handleMotDePasseOublie(): void
    {
        $email  = trim($_POST['email']  ?? '');
        $nom    = trim($_POST['nom']    ?? '');
        $prenom = trim($_POST['prenom'] ?? '');

        if (
            inputIsForbidden($email)
            || inputIsForbidden($nom)
            || inputIsForbidden($prenom)
            || $email === ''
            || $nom === ''
            || $prenom === ''
        ) {
            $_SESSION['forgot_error'] = 'Tous les champs sont requis.';
            header('Location: /mot-de-passe-oublie');
            exit;
        }

        $user = User::FindByIdentity($email, $nom, $prenom);

        if ($user === null) {
            $_SESSION['forgot_error'] = 'Aucun compte ne correspond à ces informations.';
            header('Location: /mot-de-passe-oublie');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']   = $user->id;
        $_SESSION['user_name'] = $user->name;

        header('Location: /compte');
        exit;
    }
}
