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
exec('vendor/bin/gacela make:module --force App/FullNameCustomModule', $output);
exec('vendor/bin/gacela make:module --force --short-name App/SortNameModule', $output);
dump($output);
