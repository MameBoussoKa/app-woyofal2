#!/bin/bash

# Script de démarrage pour AppWoyofal
# Démarre le serveur de développement PHP

echo "🔌 === AppWoyofal - Démarrage du serveur ==="
echo ""

# Vérifier que PHP est installé
if ! command -v php &> /dev/null; then
    echo "❌ PHP n'est pas installé ou non disponible dans le PATH"
    exit 1
fi

# Vérifier la version PHP
PHP_VERSION=$(php -v | head -n1 | cut -d" " -f2 | cut -c1-3)
if [[ "$PHP_VERSION" < "8.1" ]]; then
    echo "⚠️ PHP 8.1+ requis. Version détectée: $PHP_VERSION"
    echo "   L'application peut ne pas fonctionner correctement."
fi

# Vérifier que le dossier public existe
if [ ! -d "public" ]; then
    echo "❌ Dossier public/ non trouvé"
    echo "   Assurez-vous d'être dans le répertoire racine du projet"
    exit 1
fi

# Configuration du serveur
HOST="localhost"
PORT="8000"
DOCROOT="public"

# Vérifier si le port est libre
if lsof -Pi :$PORT -sTCP:LISTEN -t >/dev/null; then
    echo "⚠️ Le port $PORT est déjà utilisé"
    echo "   Arrêtez le processus ou changez le port"
    exit 1
fi

echo "🚀 Démarrage du serveur PHP..."
echo "   URL: http://$HOST:$PORT"
echo "   Document Root: $DOCROOT"
echo ""
echo "📡 Endpoints disponibles:"
echo "   GET  http://$HOST:$PORT/api/compteur/{numero}"
echo "   POST http://$HOST:$PORT/api/achat"
echo "   GET  http://$HOST:$PORT/api/tranches"
echo ""
echo "🛑 Appuyez sur Ctrl+C pour arrêter le serveur"
echo ""
echo "════════════════════════════════════════════"

# Démarrer le serveur PHP
php -S $HOST:$PORT -t $DOCROOT
