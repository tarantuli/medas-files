<?php

declare(strict_types=1);

use Medas\Files\FilesPackage;
use Medas\ObjectInstantiator\ObjectInstantiator;
use Medas\ObjectInstantiator\ObjectInstantiatorPackage;
use Medas\ServiceManager\{ServiceConfigBuilder, ServiceManager};

chdir(__DIR__);

new ServiceManager(function (): ServiceConfigBuilder {
    $config = new ServiceConfigBuilder(ObjectInstantiator::class);

    $config->addPackages([
        FilesPackage::instance(),
        ObjectInstantiatorPackage::instance(),
    ]);

    return $config;
});
