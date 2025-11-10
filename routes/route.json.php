<?php

// Routes API JSON pour AppWoyofal
return [
    // Route principale pour acheter un crédit
    'POST /api/achat' => 'App\Controller\AchatController@create',

    // Vérifier l'existence d'un compteur
    'GET /api/compteur/{numeroCompteur}' => 'App\Controller\AchatController@verifyCompteur',

    // Obtenir l'historique des achats d'un compteur
    'GET /api/achat/historique/{numeroCompteur}' => 'App\Controller\AchatController@getHistorique',

    // Obtenir les tranches tarifaires actuelles
    'GET /api/tranches' => 'App\Controller\AchatController@getTranches',

    // Obtenir un achat par ID
    'GET /api/achat/{id}' => 'App\Controller\AchatController@getAchatById'
];
