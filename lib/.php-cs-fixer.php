<?php

// Formatters use the closest directory with a composer.json file as root.
// Therefore the main config has to be loaded here explicitly.
return require __DIR__ . '/../.php-cs-fixer.php';
