<?php
declare(strict_types=1);

/**
 * Digital LEAP Internship Management System
 * Front controller. Every request enters here.
 */

// The offline badge probes with HEAD to test reachability. Answer it without
// booting a session or writing an audit row; a 404 here made the probe look
// like a broken page in developer tools.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') {
    http_response_code(204);
    exit;
}

require __DIR__ . '/app/bootstrap.php';
