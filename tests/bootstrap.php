<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

// Load Ramsey 3's factory before PHPUnit converts notices into test failures.
// Its implicit nullable parameter remains visible on PHP 8.4 and later.
Ramsey\Uuid\Uuid::getFactory();
