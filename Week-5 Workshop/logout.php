<?php

require __DIR__ . '/session_config.php';

// Clear all session data
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;

