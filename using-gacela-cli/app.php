#!/usr/bin/env php
<?php

declare(strict_types = 1);

use Gacela\Framework\Gacela;

$cwd = __DIR__;
if (!file_exists($autoloadPath = $cwd . '/vendor/autoload.php')) {
    exit("Cannot load composer's autoload file: " . $autoloadPath);
}

require $autoloadPath;

Gacela::bootstrap($cwd);

# --force, because the modules already exist in src/
foreach (['App/FullNameCustomModule', '--short-name App/SortNameModule'] as $arguments) {
    exec('vendor/bin/gacela make:module --force ' . $arguments, $output, $resultCode);
    if ($resultCode !== 0) {
        exit($resultCode);
    }
}

dump($output);
