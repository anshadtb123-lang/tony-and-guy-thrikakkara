<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/toni-private/app.php';

// The listing and credential always come from the server. An empty response
// leaves the featured reviews already rendered on the homepage in place.
header('Cache-Control: no-store');
$listing = marketing()['reviews_url'];
$id = liveReviewId($listing);
$cards = $id ? liveReviews($id, $listing) : [];
if (!$cards) {
    http_response_code(204);
    exit;
}
header('Content-Type: text/html; charset=UTF-8');
renderReviewSummary($cards, $listing);
renderReviewCards($cards, $listing);
