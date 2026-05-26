<?php

declare(strict_types=1);

require_once __DIR__ . '/../db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function is_admin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        header('Location: login.php?access=denied');
        exit;
    }
}

function ensure_default_admin(PDO $pdo): void
{
    $statement = $pdo->query('SELECT COUNT(*) FROM users');
    $userCount = (int) $statement->fetchColumn();

    if ($userCount === 0) {
        $insert = $pdo->prepare(
            'INSERT INTO users (username, password, full_name, role) VALUES (:username, :password, :full_name, :role)'
        );

        $insert->execute([
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'full_name' => 'Administrator',
            'role' => 'admin',
        ]);
    }
}

function normalize_category(string $category): string
{
    $category = strtolower(trim($category));
    return $category === 'sport' ? 'sport' : 'politika';
}

function category_label(string $category): string
{
    return strtoupper($category === 'sport' ? 'Sport' : 'Politik');
}

function card_meta_text(array $article): string
{
    $parts = [category_label($article['category'])];

    if (!empty($article['subtitle'])) {
        $parts[] = strtoupper((string) $article['subtitle']);
    }

    return implode(' / ', $parts);
}

function format_date_local(string $date): string
{
    $timestamp = strtotime($date);
    return date('d.m.Y. H:i', $timestamp);
}

function time_ago(string $date): string
{
    $published = strtotime($date);
    $difference = time() - $published;

    if ($difference < 3600) {
        $minutes = max(1, (int) floor($difference / 60));
        return 'prije ' . $minutes . ' min';
    }

    if ($difference < 86400) {
        $hours = (int) floor($difference / 3600);
        return 'prije ' . $hours . ' h';
    }

    $days = (int) floor($difference / 86400);
    return 'prije ' . $days . ' dana';
}

function fetch_homepage_articles(PDO $pdo, string $category): array
{
    $statement = $pdo->prepare(
        'SELECT * FROM articles
         WHERE category = :category AND show_on_homepage = 1
         ORDER BY published_at DESC, id DESC
         LIMIT 3'
    );
    $statement->execute(['category' => normalize_category($category)]);
    return $statement->fetchAll();
}

function fetch_all_articles(PDO $pdo): array
{
    $statement = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC, id DESC');
    return $statement->fetchAll();
}

function fetch_article(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
    $statement->execute(['id' => $id]);
    $article = $statement->fetch();

    return $article ?: null;
}

function article_image_path(array $article): string
{
    if (!empty($article['image_path'])) {
        return $article['image_path'];
    }

    return 'images/default-news.svg';
}

function validate_article_input(array $data, bool $isEdit = false): array
{
    $errors = [];

    if (trim($data['title'] ?? '') === '') {
        $errors[] = 'Naslov članka je obavezan.';
    }

    if (trim($data['summary'] ?? '') === '') {
        $errors[] = 'Kratki sadržaj je obavezan.';
    }

    if (trim($data['content'] ?? '') === '') {
        $errors[] = 'Puni tekst članka je obavezan.';
    }

    if (!in_array($data['category'] ?? '', ['politika', 'sport'], true)) {
        $errors[] = 'Kategorija mora biti politika ili sport.';
    }

    if (trim($data['published_at'] ?? '') === '') {
        $errors[] = 'Datum objave je obavezan.';
    } elseif (strtotime((string) $data['published_at']) === false) {
        $errors[] = 'Datum objave nije ispravan.';
    }

    if (!$isEdit && empty($_FILES['image']['name'])) {
        $errors[] = 'Slika članka je obavezna.';
    }

    return $errors;
}

function handle_image_upload(string $fieldName, ?string $currentImage = null): ?string
{
    if (empty($_FILES[$fieldName]['name'])) {
        return $currentImage;
    }

    if (!isset($_FILES[$fieldName]['error']) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Greška prilikom uploada slike.');
    }

    $allowedMimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $_FILES[$fieldName]['tmp_name']);
    finfo_close($fileInfo);

    if (!isset($allowedMimeTypes[$mimeType])) {
        throw new RuntimeException('Dozvoljene su samo JPG, JPEG i PNG slike.');
    }

    $extension = $allowedMimeTypes[$mimeType];
    $fileName = uniqid('article_', true) . '.' . $extension;
    $destination = __DIR__ . '/../uploads/' . $fileName;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $destination)) {
        throw new RuntimeException('Slika nije uspješno spremljena.');
    }

    if ($currentImage && str_starts_with($currentImage, 'uploads/') && file_exists(__DIR__ . '/../' . $currentImage)) {
        unlink(__DIR__ . '/../' . $currentImage);
    }

    return 'uploads/' . $fileName;
}

function delete_uploaded_image(?string $imagePath): void
{
    if ($imagePath && str_starts_with($imagePath, 'uploads/')) {
        $absolutePath = __DIR__ . '/../' . $imagePath;
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }
}
