<?php
// Test passwords for admin and user1
$tests = [
    [
        'username' => 'admin',
        'password' => 'trashbin123',
        'hash' => '$2y$10$Q7Z2x9Y5mW8n3K4j6H0iP.1vL3tR5kX7qB9eF2gJ4hM6nT8pV0w'
    ],
    [
        'username' => 'user1',
        'password' => 'userpass123',
        'hash' => '$2y$10$X9Y2z7W4mN6k3J5h8P0iL.2tR4vK7qB9eF1gJ3hM5nT6pV8wX0y'
    ]
];

foreach ($tests as $test) {
    echo "Testing {$test['username']} with password '{$test['password']}':\n";
    if (password_verify($test['password'], $test['hash'])) {
        echo "Password is valid!\n";
    } else {
        echo "Password is invalid!\n";
    }
    echo "Hash: {$test['hash']}\n\n";
}
?>