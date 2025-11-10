-- Données de base pour le système Woyofal
-- Version: 1.0

-- Insertion des tranches tarifaires SENELEC
INSERT INTO tranches (nom, limite_kwh, prix_unitaire, ordre_priorite, actif) VALUES
('Tranche sociale', 50.0, 79.99, 1, true),
('Tranche normale', 150.0, 89.67, 2, true),
('Tranche moyenne tension', 500.0, 99.24, 3, true),
('Tranche haute consommation', 9999999.0, 109.45, 4, true)
ON CONFLICT DO NOTHING;

-- Insertion d'un client et compteur de test
INSERT INTO clients (nom, prenom, telephone, adresse) VALUES
('Diop', 'Amadou', '+221771234567', 'Dakar, Plateau')
ON CONFLICT (telephone) DO NOTHING;

-- Récupérer l'ID du client pour créer le compteur
INSERT INTO compteurs (numero, client_id, solde_actuel, consommation_mensuelle) VALUES
('WOY001234567', 
 (SELECT id FROM clients WHERE telephone = '+221771234567' LIMIT 1), 
 0.00, 
 0.00)
ON CONFLICT (numero) DO NOTHING;

-- Commentaires sur les tranches tarifaires
COMMENT ON TABLE tranches IS 'Tranches tarifaires progressives pour la facturation électrique SENELEC';
COMMENT ON COLUMN tranches.limite_kwh IS 'Limite maximale en kWh pour cette tranche (9999999 = illimité)';
COMMENT ON COLUMN tranches.prix_unitaire IS 'Prix unitaire en FCFA par kWh pour cette tranche';
COMMENT ON COLUMN tranches.ordre_priorite IS 'Ordre d''application des tranches (1 = première)';

-- Commentaires sur les autres tables
COMMENT ON TABLE compteurs IS 'Compteurs électriques des clients avec solde et consommation';
COMMENT ON TABLE achats IS 'Historique des achats de crédit électrique avec calculs kWh';
COMMENT ON TABLE logs IS 'Journal des actions effectuées dans le système';
