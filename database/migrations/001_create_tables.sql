-- Migration pour le système Woyofal SENELEC
-- Version: 1.0
-- Date: <?= date('Y-m-d H:i:s') ?>

-- Table des clients
CREATE TABLE IF NOT EXISTS clients (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) UNIQUE NOT NULL,
    adresse TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des compteurs
CREATE TABLE IF NOT EXISTS compteurs (
    id SERIAL PRIMARY KEY,
    numero VARCHAR(50) UNIQUE NOT NULL,
    client_id INTEGER REFERENCES clients(id) ON DELETE CASCADE,
    solde_actuel DECIMAL(10,2) DEFAULT 0.00,
    consommation_mensuelle DECIMAL(10,2) DEFAULT 0.00,
    statut BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des tranches tarifaires
CREATE TABLE IF NOT EXISTS tranches (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    limite_kwh DECIMAL(10,2) NOT NULL,
    prix_unitaire DECIMAL(10,4) NOT NULL,
    ordre_priorite INTEGER NOT NULL,
    actif BOOLEAN DEFAULT true,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des achats
CREATE TABLE IF NOT EXISTS achats (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(50) UNIQUE NOT NULL,
    compteur_id INTEGER REFERENCES compteurs(id) ON DELETE CASCADE,
    montant DECIMAL(10,2) NOT NULL,
    kwh_achetes DECIMAL(10,2) NOT NULL,
    ancien_solde DECIMAL(10,2) NOT NULL,
    nouveau_solde DECIMAL(10,2) NOT NULL,
    statut VARCHAR(20) DEFAULT 'success',
    date_achat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des logs
CREATE TABLE IF NOT EXISTS logs (
    id SERIAL PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    entite VARCHAR(50) NOT NULL,
    entite_id INTEGER,
    details TEXT,
    user_info TEXT,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des consommations mensuelles
CREATE TABLE IF NOT EXISTS consommations_mensuelles (
    id SERIAL PRIMARY KEY,
    compteur_id INTEGER REFERENCES compteurs(id) ON DELETE CASCADE,
    mois INTEGER NOT NULL CHECK (mois >= 1 AND mois <= 12),
    annee INTEGER NOT NULL,
    kwh_consommes DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    montant_facture DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(compteur_id, mois, annee)
);

-- Index pour optimiser les performances
CREATE INDEX IF NOT EXISTS idx_compteurs_numero ON compteurs(numero);
CREATE INDEX IF NOT EXISTS idx_achats_reference ON achats(reference);
CREATE INDEX IF NOT EXISTS idx_achats_compteur_id ON achats(compteur_id);
CREATE INDEX IF NOT EXISTS idx_achats_date ON achats(date_achat);
CREATE INDEX IF NOT EXISTS idx_logs_timestamp ON logs(timestamp);
CREATE INDEX IF NOT EXISTS idx_logs_entite ON logs(entite, entite_id);
CREATE INDEX IF NOT EXISTS idx_consommations_compteur ON consommations_mensuelles(compteur_id);
CREATE INDEX IF NOT EXISTS idx_consommations_periode ON consommations_mensuelles(annee, mois);

-- Trigger pour mettre à jour updated_at automatiquement
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Appliquer le trigger aux tables concernées
CREATE TRIGGER update_clients_updated_at BEFORE UPDATE ON clients
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_compteurs_updated_at BEFORE UPDATE ON compteurs
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_tranches_updated_at BEFORE UPDATE ON tranches
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_consommations_updated_at BEFORE UPDATE ON consommations_mensuelles
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
