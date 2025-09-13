<?php
require_once 'vendor/autoload.php';
try {
    $reflector = new ReflectionMethod('\Doctrine\Common\DataFixtures\AbstractFixture', 'getReference');
    print_r($reflector->getParameters());
} catch (Exception $e) {
    echo $e->getMessage();
}
