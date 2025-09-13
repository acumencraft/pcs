<?php
require_once 'vendor/autoload.php';

try {
    $reflector = new ReflectionClass('\App\Entity\Program');
    $methods = $reflector->getMethods();
    
    foreach ($methods as $method) {
        if (strpos($method->getName(), 'set') === 0 || strpos($method->getName(), 'get') === 0) {
            echo $method->getName() . "\n";
        }
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
