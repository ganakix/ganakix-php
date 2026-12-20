<?php

declare(strict_types=1);

// For use without Composer: require this file. With Composer, its PSR-4 autoload does the same.
spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'Ganakix\\')) {
        $file = __DIR__ . '/src/' . substr($class, 8) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});
