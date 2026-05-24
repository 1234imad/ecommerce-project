<?php
// Serveur simple pour les pages HTML
$request_uri = $_SERVER['REQUEST_URI'];
$request_uri = strtok($request_uri, '?');

// Enlever le slash du début
$request_uri = ltrim($request_uri, '/');

// Si c'est vide, aller à index.html
if ($request_uri === '') {
    $request_uri = 'index.html';
}

// Ajouter .html si pas d'extension
if (!strpos($request_uri, '.')) {
    $request_uri .= '.html';
}

// Chemin vers le fichier
$file = __DIR__ . '/../templates/pages/' . $request_uri;

// Vérifier si le fichier existe
if (file_exists($file)) {
    // Déterminer le type MIME
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    if ($ext === 'html') {
        header('Content-Type: text/html');
    } elseif ($ext === 'png') {
        header('Content-Type: image/png');
    }
    readfile($file);
} else {
    http_response_code(404);
    echo "<h1>404 - Page not found</h1>";
    echo "<p>Fichier demandé: " . htmlspecialchars($request_uri) . "</p>";
    echo "<p><a href='index.html'>Retour à l'accueil</a></p>";
}
