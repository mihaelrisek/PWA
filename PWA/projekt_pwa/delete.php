<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

require_admin();

$articleId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$article = fetch_article($pdo, $articleId);

if ($article) {
    delete_uploaded_image($article['image_path']);

    $statement = $pdo->prepare('DELETE FROM articles WHERE id = :id');
    $statement->execute(['id' => $articleId]);
}

header('Location: admin.php');
exit;
