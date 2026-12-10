<?php
// vutils services (ConnectionManager, DeviceTokenManager) also run on pages that only load the autoloader.
\Utils\EntityManagerProvider::set(static function () {
    global $entityManager;
    if (!isset($entityManager)) {
        require __DIR__ . '/../bootstrap.php';
    }
    return $entityManager;
});
