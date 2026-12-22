<?php
declare(strict_types=1);

function homepageData(PDO $db): array {
    // One round trip to MySQL. Only send fixed SQL through the multi-statement
    // protocol. Restore native prepares before any parameterized queries run.
    $nativeSetting = $db->getAttribute(PDO::ATTR_EMULATE_PREPARES);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
    try {
        $rows = $db->query(<<<'SQL'
            SELECT initial_password FROM owners WHERE id=1;
            SELECT * FROM site WHERE id=1;
            SELECT * FROM services ORDER BY position,id;
            SELECT * FROM gallery ORDER BY position,id;
            SELECT * FROM marketing WHERE id=1;
            SELECT keywords FROM ad_keywords WHERE id=1;
            SELECT author,stars,body FROM featured_reviews ORDER BY id
            SQL);
        $initialPassword = $rows->fetchColumn();
        $rows->nextRowset();
        $site = $rows->fetch();
        $rows->nextRowset();
        $services = $rows->fetchAll();
        $rows->nextRowset();
        $photos = $rows->fetchAll();
        $rows->nextRowset();
        $marketing = $rows->fetch();
        $rows->nextRowset();
        $keywords = $rows->fetchColumn();
        $rows->nextRowset();
        $reviews = $rows->fetchAll();
        return [$initialPassword, $site, $services, $photos, $marketing, $keywords, $reviews];
    } finally {
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, $nativeSetting);
    }
}
