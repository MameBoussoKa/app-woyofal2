# Guide de Contribution

Merci de votre intérêt pour contribuer à ce projet ! 🎉

## Comment contribuer

### Signaler un bug

1. Vérifiez que le bug n'a pas déjà été signalé dans les [issues](../../issues)
2. Créez une nouvelle issue avec le template "Bug Report"
3. Incluez autant de détails que possible :
   - Version PHP utilisée
   - Steps pour reproduire le bug
   - Comportement attendu vs réel
   - Logs d'erreur si disponibles

### Proposer une fonctionnalité

1. Créez une issue avec le template "Feature Request"
2. Décrivez clairement la fonctionnalité souhaitée
3. Expliquez pourquoi cette fonctionnalité serait utile
4. Attendez la discussion avant de commencer le développement

### Soumettre des modifications

1. **Fork** le repository
2. **Créez une branche** pour votre fonctionnalité :
   ```bash
   git checkout -b feature/ma-super-fonctionnalite
   ```
3. **Commitez** vos changements :
   ```bash
   git commit -m "feat: ajoute ma super fonctionnalité"
   ```
4. **Respectez les conventions** :
   - Messages de commit en anglais (optionnel) ou français
   - Format : `type: description`
   - Types : `feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`
5. **Ajoutez des tests** pour votre code
6. **Vérifiez la qualité** :
   ```bash
   composer quality
   ```
7. **Push** votre branche :
   ```bash
   git push origin feature/ma-super-fonctionnalite
   ```
8. **Créez une Pull Request**

## Standards de code

- **PSR-12** pour le style de code
- **PHPDoc** pour documenter les méthodes publiques
- **Types stricts** PHP 8.1+
- **Tests unitaires** pour les nouvelles fonctionnalités
- **Couverture de code** > 80%

## Structure des commits

```
type(scope): description courte

Description plus détaillée si nécessaire.

- Point important 1
- Point important 2

Fixes #123
```

### Types de commits

- `feat`: Nouvelle fonctionnalité
- `fix`: Correction de bug
- `docs`: Documentation uniquement
- `style`: Changements de formatage
- `refactor`: Refactoring du code
- `test`: Ajout ou modification de tests
- `chore`: Maintenance, dépendances, configuration

## Configuration de développement

```bash
# Installation
git clone votre-fork
cd php-api-template
composer install

# Configuration pre-commit (optionnel)
cp .hooks/pre-commit .git/hooks/
chmod +x .git/hooks/pre-commit
```

## Questions ?

N'hésitez pas à :

- Ouvrir une issue pour toute question
- Rejoindre les discussions existantes
- Proposer des améliorations à ce guide

Merci pour vos contributions ! 🚀
