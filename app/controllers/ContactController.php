<?php
declare(strict_types=1);

class ContactController
{
    public static function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        render('contact.php', [
            'pageTitle' => 'Contact - KaraKick',
            'pageCss'   => '',
        ]);
    }

    public static function handleContact(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /connexion');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $message = trim($_POST['message'] ?? '');

        if (inputIsForbidden($message, true)) {
            header('Location: /contact');
            exit;
        }

        if ($message === '') {
            header('Location: /contact');
            exit;
        }

        self::saveMessage($userId, $message);

        $to      = 'contact@karakick.fr';
        $subject = 'Message de contact KaraKick';
        $body    = wordwrap($message, 70, "\r\n");
        mail($to, $subject, $body);

        header('Location: /');
        exit;
    }

    private static function saveMessage(int $userId, string $message): void
    {
        $pdo = Database::getInstance();
        $columns = self::tableColumns($pdo, 'MESSAGE');

        if (empty($columns)) {
            return;
        }

        $userCol = self::firstExistingColumn($columns, [
            'idUtilisateur',
            'idUser',
            'userId',
            'utilisateurId',
            'idClient',
        ]);
        $messageCol = self::firstExistingColumn($columns, [
            'message',
            'contenu',
            'texte',
            'corps',
            'body',
        ]);
        $dateCol = self::firstExistingColumn($columns, [
            'dateMessage',
            'dateCreation',
            'createdAt',
            'created_at',
            'dateEnvoi',
        ]);

        if ($userCol === null || $messageCol === null) {
            return;
        }

        $insertColumns = [$userCol, $messageCol];
        $insertValues = ['?', '?'];
        $params = [$userId, $message];

        if ($dateCol !== null) {
            $insertColumns[] = $dateCol;
            $insertValues[] = 'NOW()';
        }

        $escapedColumns = array_map(
            static fn(string $col): string => '`' . $col . '`',
            $insertColumns
        );

        $stmt = $pdo->prepare(
            'INSERT INTO `MESSAGE` (' . implode(', ', $escapedColumns) . ') '
            . 'VALUES (' . implode(', ', $insertValues) . ')'
        );
        $stmt->execute($params);
    }

    private static function tableColumns(PDO $pdo, string $table): array
    {
        $stmt = $pdo->query('SHOW COLUMNS FROM `' . $table . '`');

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $field = (string) ($row['Field'] ?? '');
            if ($field !== '') {
                $result[strtolower($field)] = $field;
            }
        }

        return $result;
    }

    private static function firstExistingColumn(array $columns, array $candidates): ?string
    {
        foreach ($candidates as $candidate) {
            $key = strtolower($candidate);
            if (isset($columns[$key])) {
                return $columns[$key];
            }
        }

        return null;
    }
}
