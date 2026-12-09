<?php
foreach (['employe123', 'gestion123', 'admin123'] as $p) {
    echo $p . ' → ' . password_hash($p, PASSWORD_DEFAULT) . "\n";
}