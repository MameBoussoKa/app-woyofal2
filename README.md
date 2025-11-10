# � AppWoyofal - API Simulation Prépaiement SENELEC

[![PHP Version](https://img.shields.io/badge/php-%5E8.1-blue.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)
[![PostgreSQL](https://img.shields.io/badge/database-PostgreSQL-blue.svg)](https://www.postgresql.org/)

API REST moderne qui simule le système de prépaiement électrique de la SENELEC (Société Nationale d'Électricité du Sénégal). L'application permet aux clients d'acheter du crédit électrique selon un système de tranches tarifaires progressives.

## ✨ Fonctionnalités

- ✅ **Vérification de compteur** : Validation des numéros de compteurs existants
- 💰 **Achat de crédit** : Simulation d'achat avec calcul des kWh selon les tranches
- 📊 **Tranches tarifaires** : Système progressif de tarification électrique
- 📝 **Historique des achats** : Traçabilité complète des transactions
- 🔐 **Sécurité JWT** : Authentification et autorisation (en préparation)

- 🏗️ **Architecture en couches** : Entity, Repository, Service, Controller
- 🚀 **PHP 8.1+** avec typage strict et fonctionnalités modernes
- 📡 **Routage RESTful** personnalisable
- 🛡️ **Middleware** pour authentification, CORS, validation
- 🗄️ **Abstraction base de données** avec PDO
- 🌐 **Support multilingue** intégré
- ✅ **Validation** des données entrantes
- 🔧 **Configuration** flexible par environnement
- 📋 **PSR-12** compatible
- 🧪 **Tests** unitaires prêts

## 📋 Prérequis

- PHP >= 8.1
- Extension PDO
- Composer

## 🚀 Installation rapide

```bash
composer create-project ton-vendor/php-api-template mon-api
cd mon-api
```

## 📁 Structure du projet

```
├── app/
│   ├── config/          # Configuration de l'application
│   │   ├── bootstrap.php    # Initialisation
│   │   ├── env.php          # Variables d'environnement
│   │   ├── services.yaml    # Services container
│   │   └── middlewares.php  # Configuration middleware
│   ├── core/            # Cœur du framework
│   │   ├── App.php          # Application principale
│   │   ├── Database.php     # Gestion BDD
│   │   ├── Router.php       # Routage
│   │   ├── Session.php      # Gestion sessions
│   │   ├── Validator.php    # Validation données
│   │   ├── abstract/        # Classes abstraites
│   │   ├── interfaces/      # Interfaces
│   │   └── middlewares/     # Middlewares système
│   └── translate/       # Fichiers de traduction
├── public/
│   └── index.php        # Point d'entrée
├── routes/
│   ├── route.json.php   # Routes API JSON
│   └── route.web.php    # Routes web
├── src/
│   ├── controller/      # Contrôleurs
│   ├── entity/          # Entités métier
│   ├── repository/      # Accès aux données
│   └── service/         # Logique métier
├── migrations/          # Migrations BDD
└── seeders/            # Données de test
```

## ⚙️ Configuration

### 1. Configuration de la base de données

Copiez et modifiez le fichier de configuration :

```php
// app/config/env.php

```

### 2. Serveur de développement

```bash
php -S localhost:8000 -t public/
```

Votre API sera accessible sur `http://localhost:8000`

## 🎯 Utilisation

### Créer une entité

```php
// src/entity/User.php
<?php
namespace App\Entity;

use Core\Abstract\AbstractEntity;

class User extends AbstractEntity
{
    private int $id;
    private string $email;
    private string $name;

    // Getters et setters...
}
```

### Créer un repository

```php
// src/repository/UserRepository.php
<?php
namespace App\Repository;

use Core\Abstract\AbstractRepository;
use App\Entity\User;

class UserRepository extends AbstractRepository
{
    protected string $table = 'users';
    protected string $entity = User::class;

    public function findByEmail(string $email): ?User
    {
        // Implémentation...
    }
}
```

### Créer un service

```php
// src/service/UserService.php
<?php
namespace App\Service;

use App\Repository\UserRepository;
use App\Entity\User;

class UserService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function createUser(array $data): User
    {
        // Logique métier...
    }
}
```

### Créer un contrôleur

```php
// src/controller/UserController.php
<?php
namespace App\Controller;

use Core\Abstract\AbstractController;
use App\Service\UserService;

class UserController extends AbstractController
{
    public function __construct(
        private UserService $userService
    ) {}

    public function create(): array
    {
        $data = $this->getJsonInput();
        $user = $this->userService->createUser($data);

        return $this->json($user, 201);
    }
}
```

### Définir les routes

```php
// routes/route.json.php
<?php
use App\Controller\UserController;

return [
    'POST /api/users' => [UserController::class, 'create'],
    'GET /api/users/{id}' => [UserController::class, 'show'],
    'PUT /api/users/{id}' => [UserController::class, 'update'],
    'DELETE /api/users/{id}' => [UserController::class, 'delete'],
];
```

## 🛠️ Commandes de développement

```bash
# Installer les dépendances
composer install
```

## 📚 Documentation

- [Architecture](docs/architecture.md)
- [Routage](docs/routing.md)
- [Middleware](docs/middleware.md)
- [Base de données](docs/database.md)
- [Tests](docs/testing.md)

## 🤝 Contribution

1. Fork le projet
2. Créez votre branche (`git checkout -b feature/AmazingFeature`)
3. Commitez vos changements (`git commit -m 'Add AmazingFeature'`)
4. Push sur la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 License

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 🙏 Remerciements

- Inspiré par les meilleures pratiques de Symfony et Laravel
- Suit les recommandations PSR de PHP-FIG
- Architecture hexagonale et Domain Driven Design
