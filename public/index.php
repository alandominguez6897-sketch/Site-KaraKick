<?php

define('ROOT', dirname(__DIR__).DIRECTORY_SEPARATOR);
define('APP', ROOT.'app'.DIRECTORY_SEPARATOR);
define('VIEW', APP.'views'.DIRECTORY_SEPARATOR);

require APP.'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader
spl_autoload_register(function (string $class): void {
    foreach ([APP.'controllers/', APP.'models/', APP.'core/', APP] as $dir) {
        $file = $dir.$class.'.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require APP.'Router.php';

// Helper de rendu
/**
 *
 * @param string $view  Chemin relatif depuis app/views/  (ex. 'catalogue.php')
 * @param array  $data  Variables disponibles dans la vue  (ex. ['pageTitle' => '…'])
 */
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);

    require VIEW.'layout/header.php';
    require VIEW.$view;
    require VIEW.'layout/footer.php';
}

function inputLooksLikeSql(string $value): bool
{
    return (bool) preg_match(
        '/(\b(select|insert|update|delete|drop|union|alter|create|truncate|exec|sleep|benchmark)\b|--|;|\/\*|\*\/)/i',
        $value
    );
}

function inputIsForbidden(string $value, bool $allowSpaces = false): bool
{
    if (!$allowSpaces && preg_match('/\s/', $value)) {
        return true;
    }

    return inputLooksLikeSql($value);
}

// Routes
$router = new Router();

$router->get('/', 'HomeController', 'index');
$router->get('/catalogue', 'CatalogueController', 'index');
$router->get('/produit', 'ProduitController', 'index');
$router->get('/panier', 'PanierController', 'index');
$router->post('/panier/supprimer', 'PanierController', 'supprimer');
$router->post('/panier/ajouter',   'PanierController',       'ajouter');
$router->get('/compte', 'CompteController', 'index');
$router->post('/compte/supprimer', 'CompteController', 'supprimerCompte');
$router->get('/achats', 'AchatsController', 'index');
$router->get('/connexion', 'AuthController', 'connexion');
$router->post('/connexion', 'AuthController', 'handleConnexion');
$router->get('/inscription', 'AuthController', 'inscription');
$router->post('/inscription', 'AuthController', 'handleInscription');
$router->get('/mot-de-passe-oublie', 'AuthController', 'motDePasseOublie');
$router->post('/mot-de-passe-oublie', 'AuthController', 'handleMotDePasseOublie');
$router->get('/paiement', 'PaiementController', 'index');
$router->get('/paiement/confirmation', 'PaiementController', 'confirmation');
$router->get('/informations', 'InformationsController', 'index');
$router->get('/informations/modifier', 'InformationsController', 'modifier');
$router->post('/informations/modifier', 'InformationsController', 'handleModifier');
$router->get('/apropos', 'AproposController', 'index');
$router->get('/contact', 'ContactController', 'index');
$router->post('/contact', 'ContactController', 'handleContact');
$router->get('/legal', 'LegalController', 'index');
$router->get('/legal/mentions-legales', 'LegalController', 'mentionsLegales');
$router->get('/legal/politique-confidentialite', 'LegalController', 'politiqueConfidentialite');
$router->get('/deconnexion', 'AuthController', 'deconnexion');
$router->get('/legal/cgv', 'LegalController', 'cgv');

$router->dispatch();