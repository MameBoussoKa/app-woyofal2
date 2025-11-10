<?php

// Configuration des dépendances pour l'injection de dépendance

use App\Core\Database;
use App\Repository\AchatRepository;
use App\Repository\CompteurRepository;
use App\Repository\TrancheRepository;
use App\Repository\LogRepository;

// Configuration simple de container de dépendances
class DependencyContainer
{
    private static array $instances = [];

    public static function get(string $className)
    {
        if (!isset(self::$instances[$className])) {
            self::$instances[$className] = self::create($className);
        }

        return self::$instances[$className];
    }

    private static function create(string $className)
    {
        switch ($className) {
            case 'Database':
                return Database::getInstance();

            case 'AchatRepository':
                return new AchatRepository();

            case 'CompteurRepository':
                return new CompteurRepository();

            case 'TrancheRepository':
                return new TrancheRepository();

            case 'LogRepository':
                return new LogRepository();

            default:
                throw new Exception("Service {$className} not found");
        }
    }

    public static function set(string $className, $instance): void
    {
        self::$instances[$className] = $instance;
    }
}
