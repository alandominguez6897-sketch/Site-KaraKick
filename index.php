<?php
// Redirige vers le front-controller dans public/.
// Le serveur PHP CLI doit être lancé avec -t public/ (voir .vscode/tasks.json).
header('Location: /');
exit;