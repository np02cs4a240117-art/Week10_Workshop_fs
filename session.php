<?php

ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// For local development, secure=false; in production, set to 1 and use HTTPS
ini_set('session.cookie_secure', 0);
ini_set('session.use_only_cookies', 1);

session_start();
?>