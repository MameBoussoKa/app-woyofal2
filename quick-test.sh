#!/bin/bash

# Script de test rapide pour l'API Woyofal
# Assure-toi que le serveur est démarré avec ./start-server.sh

API_BASE="http://localhost:8000/api"

echo "🧪 === Tests rapides API Woyofal ==="
echo ""

echo "1️⃣ Test: Récupération des tranches tarifaires"
echo "GET $API_BASE/tranches"
curl -s "$API_BASE/tranches" | jq . 2>/dev/null || curl -s "$API_BASE/tranches"
echo ""
echo ""

echo "2️⃣ Test: Vérification compteur WOY001234567"
echo "GET $API_BASE/compteur/WOY001234567"
curl -s "$API_BASE/compteur/WOY001234567" | jq . 2>/dev/null || curl -s "$API_BASE/compteur/WOY001234567"
echo ""
echo ""

echo "3️⃣ Test: Achat de crédit (5000 FCFA)"
echo "POST $API_BASE/achat"
curl -s -X POST "$API_BASE/achat" \
  -H "Content-Type: application/json" \
  -d '{"numero_compteur":"WOY001234567","montant":5000,"telephone":"771234567"}' | \
  jq . 2>/dev/null || curl -s -X POST "$API_BASE/achat" \
  -H "Content-Type: application/json" \
  -d '{"numero_compteur":"WOY001234567","montant":5000,"telephone":"771234567"}'
echo ""
echo ""

echo "4️⃣ Test: Compteur inexistant"
echo "GET $API_BASE/compteur/INEXISTANT"
curl -s "$API_BASE/compteur/INEXISTANT" | jq . 2>/dev/null || curl -s "$API_BASE/compteur/INEXISTANT"
echo ""
echo ""

echo "✅ Tests terminés!"
