<?php

namespace App\Core;

use PDO;
use Exception;

class Database
{
  private static ?PDO $pdo = null;
  private static bool $mockMode = false;

  private function __construct() {}

  public static function getInstance()
  {
    if (self::$pdo === null) {
      try {
        if (DB_DRIVER === 'mysql') {
          self::$pdo = new PDO(DB_DSN_MYSQL, DB_USER_MYSQL, DB_PASS_MYSQL);
        } elseif (DB_DRIVER === 'postgres') {
          self::$pdo = new PDO(DB_DSN_POSTGRES, DB_USER_POSTGRES, DB_PASS_POSTGRES);
        }

        if (self::$pdo) {
          self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
      } catch (Exception $e) {
        // En mode développement, utiliser une base SQLite en mémoire pour les tests
        self::$pdo = new PDO('sqlite::memory:');
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$mockMode = true;

        // Créer les tables de base pour les tests
        self::createMockTables();
      }
    }
    return self::$pdo;
  }

  public static function isMockMode(): bool
  {
    return self::$mockMode;
  }

  private static function createMockTables(): void
  {
    $sql = "
            CREATE TABLE IF NOT EXISTS clients (
                id INTEGER PRIMARY KEY,
                nom TEXT,
                prenom TEXT,
                telephone TEXT,
                adresse TEXT
            );

            CREATE TABLE IF NOT EXISTS compteurs (
                id INTEGER PRIMARY KEY,
                numero_compteur TEXT,
                client_id INTEGER
            );

            CREATE TABLE IF NOT EXISTS tranches (
                id INTEGER PRIMARY KEY,
                nom TEXT,
                limite_kwh REAL,
                prix_unitaire REAL,
                ordre_priorite INTEGER,
                actif INTEGER DEFAULT 1
            );

            CREATE TABLE IF NOT EXISTS achats (
                id INTEGER PRIMARY KEY,
                reference TEXT,
                compteur_id INTEGER,
                montant REAL,
                kwh_achetes REAL,
                date_achat TEXT
            );

            CREATE TABLE IF NOT EXISTS logs (
                id INTEGER PRIMARY KEY,
                action TEXT,
                details TEXT,
                timestamp TEXT
            );

            -- Données de test
            INSERT OR IGNORE INTO clients (id, nom, prenom, telephone, adresse) VALUES 
            (1, 'Diop', 'Amadou', '+221771234567', 'Dakar, Plateau');

            INSERT OR IGNORE INTO compteurs (id, numero_compteur, client_id) VALUES 
            (1, 'WOY001234567', 1);

            INSERT OR IGNORE INTO tranches (id, nom, limite_kwh, prix_unitaire, ordre_priorite) VALUES 
            (1, 'Tranche sociale', 50.0, 79.99, 1),
            (2, 'Tranche normale', 150.0, 89.67, 2),
            (3, 'Tranche moyenne tension', 500.0, 99.24, 3),
            (4, 'Tranche haute consommation', 9999999.0, 109.45, 4);
        ";

    self::$pdo->exec($sql);
  }
}
