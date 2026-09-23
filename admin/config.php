<?php
/**
 * config.php
 * ----------
 * Database credentials for the CIML site, kept out of verify.php on purpose.
 *
 * IMPORTANT:
 * - Rotate the DB password before using this — the old one was pasted
 *   into a chat conversation and should be treated as compromised.
 * - Ideally move this file ONE LEVEL ABOVE your public web root so it
 *   can never be downloaded directly even if PHP misconfigures and
 *   serves source. If you do that, update the require path in
 *   verify.php to match (e.g. require dirname(__DIR__) . '/config.php';).
 */

return [
    'host' => 'localhost',
    'user' => 'aietglob_cimlgb',
    'pass' => 'lagoscity85',
    'name' => 'aietglob_cimlgb',
];
