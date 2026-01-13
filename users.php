<?php
// users.php
// Demo user: username = admin, password = Admin@12345
return [
    'admin' => [
        'name' => 'Admin User',
        // Generate your own hash once using password_hash('Admin@12345', PASSWORD_DEFAULT)
        'password_hash' => '$2y$10$oGZzf58r7MAsdePpCi3n5e7QIYpccBBDcf43pAIzxbWMEV46xNO22'
    ],
];
