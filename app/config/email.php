<?php
// app/config/email.php

return [
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'omoleyemarvellous@gmail.com',
        'password' => 'msgl ngyu bbbf lzmf',
        'encryption' => 'tls',
        'from_email' => 'omoleyemarvellous@gmail.com',
        'from_name' => APP_NAME
    ],
    
    // For development - set to false in production
    'debug' => false,
    
    // Test mode - set to true to log emails instead of sending
    'test_mode' => false
];