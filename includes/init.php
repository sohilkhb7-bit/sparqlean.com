<?php
// includes/init.php
// MUST be at top of every page

if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

require_once __DIR__ . '/../app/functions.php';
