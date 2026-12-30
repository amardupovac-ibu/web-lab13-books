<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\BookSearch;
use App\OpenLibraryClient;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Only GET requests are allowed.']);
    exit;
}

try {
    $query = BookSearch::validateQuery($_GET['q'] ?? 'dune');
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

try {
    $raw = (new OpenLibraryClient())->search($query);
    echo json_encode(BookSearch::summarize($raw), JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('Book search failed: ' . $e->getMessage());
    http_response_code(502);
    echo json_encode(['error' => 'Could not load books from Open Library. Please try again.']);
}
