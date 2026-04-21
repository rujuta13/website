<?php
$db_file = __DIR__ . '/portfolio.db';
$new = !file_exists($db_file);

try {
    $pdo = new PDO('sqlite:' . $db_file, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

if ($new) {
    $pdo->exec("
        CREATE TABLE projects (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            title       TEXT NOT NULL,
            stack       TEXT,
            description TEXT,
            sort_order  INTEGER DEFAULT 0,
            created_at  TEXT DEFAULT (datetime('now'))
        );
        INSERT INTO projects (title, stack, description, sort_order) VALUES
            ('Integrated Travel and Homestay Portal', 'MongoDB · Express · React · Node.js',       'Full-stack MERN platform for property listings, booking, and reviews. Simplified the reservation process and eliminated manual coordination for hosts and guests.', 1),
            ('Financial Report Summarizer',           'Python · Web Scraping · TF-IDF · HTML/CSS', 'Tool to scrape, convert, and summarize SEC 10-K filings using web scraping, HTML-to-text conversion, and TF-IDF summarization for faster extraction of key financial insights.', 2),
            ('Semantic Change Detection',             'Python · PyTorch · Computer Vision · Git',  'Built TERRA-CD, a dataset of 5,221 Sentinel-2 image pairs from 232 cities. Achieved 93.2% accuracy on semantic change detection using STANet, Siamese, and PCC models.', 3),
            ('Ingredient Detection',                  'Python · Computer Vision · Dataset Labeling','Created and labeled a dataset of 3,000+ images across 25 fridge ingredient classes to train computer vision models for automated kitchen inventory detection.', 4);
    ");
}
