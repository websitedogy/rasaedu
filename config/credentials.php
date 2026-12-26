<?php
/**
 * Database credentials are supplied through the PHP process environment.
 */
if (defined('DB_HOST')) {
    return;
}

define('DB_HOST', getenv('RASA_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('RASA_DB_NAME') ?: '');
define('DB_USER', getenv('RASA_DB_USER') ?: '');
define('DB_PASS', getenv('RASA_DB_PASS') ?: '');