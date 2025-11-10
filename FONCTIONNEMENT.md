# 🔌 API AppWoyofal - Résumé de Fonctionnement

## ✅ Statut : OPÉRATIONNELLE

L'API AppWoyofal simule parfaitement le système de prépaiement électrique SENELEC avec les fonctionnalités suivantes :

## 🚀 Endpoints Disponibles

### 1. 💰 Achat de Crédit

```http
POST /api/achat
Content-Type: application/json

{
  "numero_compteur": "WOY001234567",
  "montant": 5000
}
```

**Réponse:**

```json
{
  "data": {
    "reference": "WOY202507292358473803",
    "numero_compteur": "WOY001234567",
    "montant": 5000,
    "kwh_achete": 61.16,
    "code_rechargement": "8121-0801-8677-8267-5211",
    "details_tranches": [
      {
        "tranche_id": 1,
        "nom": "Tranche sociale",
        "prix_par_kwh": 79.99,
        "kwh_achete": 50,
        "montant_utilise": 3999.5
      },
      {
        "tranche_id": 2,
        "nom": "Tranche normale",
        "prix_par_kwh": 89.67,
        "kwh_achete": 11.16,
        "montant_utilise": 1000.5
      }
    ],
    "compteur": {
      "numero": "WOY001234567",
      "client": "Amadou Diop"
    },
    "date_achat": "2025-07-29 23:58:47"
  },
  "statut": "success",
  "code": 201,
  "message": "Achat effectué avec succès"
}
```

### 2. 🔍 Vérification de Compteur

```http
GET /api/compteur/{numero}
```

### 3. 📊 Tranches Tarifaires

```http
GET /api/tranches
```

## 💡 Système de Tranches Progressives

| Tranche            | Limite kWh | Prix FCFA/kWh | Description               |
| ------------------ | ---------- | ------------- | ------------------------- |
| Sociale            | 0-50       | 79.99         | Tarif social subventionné |
| Normale            | 50-150     | 89.67         | Résidentiel standard      |
| Moyenne Tension    | 150-500    | 99.24         | Consommation élevée       |
| Haute Consommation | 500+       | 109.45        | Industriel/Commercial     |

## 🧮 Exemple de Calcul

**Achat : 10 000 FCFA**

1. **50 kWh** × 79.99 = 3 999.50 FCFA (Tranche sociale)
2. **66.92 kWh** × 89.67 = 6 000.50 FCFA (Tranche normale)

**Total : 116.92 kWh pour 10 000 FCFA**

## 🔧 Données de Test

- **Compteur valide:** `WOY001234567` (Client: Amadou Diop)
- **Montant minimum:** 100 FCFA
- **Montant maximum:** 500 000 FCFA

## 🌐 Mode de Fonctionnement

- **Base de données:** SQLite en mémoire (mode développement)
- **Données statiques:** Tranches tarifaires et compteur de test
- **Validation:** Numéro compteur + montant requis
- **Réponses:** Format JSON standard avec codes HTTP appropriés

## 🎯 Points Clés

✅ **Simplicité:** Seulement 2 champs requis pour l'achat  
✅ **Calcul intelligent:** Répartition automatique selon les tranches  
✅ **Code de rechargement:** Génération automatique unique  
✅ **Traçabilité:** Référence unique pour chaque transaction  
✅ **Validation:** Contrôles métier et technique complets

## 🚀 Prêt pour la Production

L'API est prête à être déployée avec une vraie base de données PostgreSQL pour un environnement de production complet.

---

**⚡ Développé pour la digitalisation du secteur énergétique sénégalais**
