<?php
if (!isset($pageTitle)) {
    $pageTitle = "KaraKick";
}
if (!isset($pageCss)) {
    $pageCss = "";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="/img/logo.svg">
    <link rel="shortcut icon" href="/img/logo.svg">
    <link rel="stylesheet" href="/css/style.css">
<?php if ($pageCss !== ""): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($pageCss) ?>">
<?php endif; ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var fields = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"], input[type="tel"], textarea');
        var sqlPattern = /(\b(select|insert|update|delete|drop|union|alter|create|truncate|exec|sleep|benchmark)\b|--|;|\/\*|\*\/)/i;

        fields.forEach(function (field) {
            var allowSpaces = field.id === 'contact-message' || field.name === 'message';

            function sanitize() {
                if (!allowSpaces) {
                    var withoutSpaces = field.value.replace(/\s+/g, '');
                    if (withoutSpaces !== field.value) {
                        field.value = withoutSpaces;
                    }
                }

                if (sqlPattern.test(field.value)) {
                    field.setCustomValidity('Entrée non autorisée.');
                } else {
                    field.setCustomValidity('');
                }
            }

            field.addEventListener('input', sanitize);
            field.addEventListener('keydown', function (event) {
                if (!allowSpaces && event.key === ' ') {
                    event.preventDefault();
                }
            });

            sanitize();
        });
    });

    // ── Menu hamburger ────────────────────────────────────────────────────────
    (function () {
        var toggle = document.getElementById('NavToggle');
        var nav    = document.querySelector('.HeaderNavigationBar');
        if (!toggle || !nav) return;

        function openMenu() {
            nav.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Fermer le menu');
        }

        function closeMenu() {
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Ouvrir le menu');
        }

        toggle.addEventListener('click', function () {
            nav.classList.contains('is-open') ? closeMenu() : openMenu();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMenu();
        });

        document.addEventListener('click', function (e) {
            if (nav.classList.contains('is-open') && !nav.contains(e.target)) {
                closeMenu();
            }
        });
    }());
    </script>
</head>
<body>
    <header>
        <nav class="HeaderNavigationBar NavigationBar">
            <div class="NavigationContainer">
                <a class="BrandLink" href="/" aria-label="Retour à l'accueil">
                    <img src="/img/logo.svg" class="LogoImg" alt="Logo KaraKick">
                    <span class="LogoText">KaraKick</span>
                </a>
                <button class="NavToggle" id="NavToggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="NavigationMenu">
                    <span class="NavToggleBar"></span>
                    <span class="NavToggleBar"></span>
                    <span class="NavToggleBar"></span>
                </button>
                <ul class="NavigationMenu" id="NavigationMenu">
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/">Accueil</a></li>
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/compte">Compte</a></li>
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/catalogue">Catalogue</a></li>
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/panier">Panier</a></li>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/deconnexion">Déconnexion</a></li>
                    <?php else: ?>
                    <li class="NavigationElementBase NavigationElementHeader"><a href="/connexion">Se Connecter</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
