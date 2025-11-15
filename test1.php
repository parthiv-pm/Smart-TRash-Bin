<?php
// Generate BCrypt hashes for passwords
echo "admin (trashbin123): " . password_hash('trashbin123', PASSWORD_BCRYPT) . "\n";
echo "user1 (userpass123): " . password_hash('userpass123', PASSWORD_BCRYPT) . "\n";
?>