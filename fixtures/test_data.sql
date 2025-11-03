-- Données de test pour le système de gestion de patrimoine
-- Exécuter après la migration : php bin/console doctrine:migrations:migrate

-- Insérer des utilisateurs de test
-- Les mots de passe seront hashés via le script create_users.php
-- INSERT INTO user (email, roles, password, nom, prenom, telephone, actif, created_at) VALUES
-- ('admin@patrimoine.com', '["ROLE_ADMIN"]', 'HASHED_PASSWORD', 'Administrateur', 'Système', '0123456789', 1, NOW()),
-- ('proprietaire1@patrimoine.com', '["ROLE_PROPRIETAIRE"]', 'HASHED_PASSWORD', 'Dupont', 'Jean', '0123456788', 1, NOW()),
-- ('locataire1@patrimoine.com', '["ROLE_LOCATAIRE"]', 'HASHED_PASSWORD', 'Martin', 'Sophie', '0123456787', 1, NOW());

-- Insérer des personnes (propriétaires)
INSERT INTO personne (nom, prenom, email, telephone, adresse, code_postal, ville, pays, date_naissance, numero_identite, created_at) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', '0123456788', '15 Rue de la Paix', '75001', 'Paris', 'France', '1975-03-15', '175031512345678', NOW()),
('Durand', 'Marie', 'marie.durand@email.com', '0123456786', '23 Avenue des Champs-Élysées', '75008', 'Paris', 'France', '1980-07-22', '180072212345678', NOW()),
('Bernard', 'Pierre', 'pierre.bernard@email.com', '0123456785', '8 Boulevard Saint-Michel', '75005', 'Paris', 'France', '1968-11-30', '168113012345678', NOW());

-- Insérer des propriétaires
INSERT INTO proprietaire (personne_id, type_propriete, pourcentage_possession, created_at) VALUES
(1, 'individuel', 100.00, NOW()),
(2, 'individuel', 100.00, NOW()),
(3, 'individuel', 100.00, NOW());

-- Insérer des personnes (locataires)
INSERT INTO personne (nom, prenom, email, telephone, adresse, code_postal, ville, pays, date_naissance, numero_identite, created_at) VALUES
('Martin', 'Sophie', 'sophie.martin@email.com', '0123456787', '45 Rue de la République', '69002', 'Lyon', 'France', '1992-05-18', '192051812345678', NOW()),
('Petit', 'Thomas', 'thomas.petit@email.com', '0123456784', '12 Place Bellecour', '69002', 'Lyon', 'France', '1988-09-25', '188092512345678', NOW()),
('Leroy', 'Camille', 'camille.leroy@email.com', '0123456783', '78 Cours Victor Hugo', '69003', 'Lyon', 'France', '1995-12-10', '195121012345678', NOW());

-- Insérer des locataires
INSERT INTO locataire (personne_id, type_locataire, nom_employeur, siret_employeur, salaire_mensuel, situation_familiale, nombre_enfants, garant_nom, garant_telephone, garant_email, garant_revenu_mensuel, created_at) VALUES
(4, 'particulier', 'Tech Solutions', '12345678901234', 2800.00, 'célibataire', 0, 'Dupont Paul', '0123456790', 'paul.dupont@email.com', 3500.00, NOW()),
(5, 'particulier', 'Marketing Pro', '98765432109876', 3200.00, 'marié', 2, 'Durand Marie', '0123456791', 'marie.durand@email.com', 4200.00, NOW()),
(6, 'particulier', 'Design Studio', '56789012345678', 2500.00, 'célibataire', 0, 'Bernard Jean', '0123456792', 'jean.bernard@email.com', 3800.00, NOW());

-- Insérer des biens immobiliers
INSERT INTO bien (titre, description, adresse, code_postal, ville, pays, surface, nombre_pieces, nombre_chambres, valeur_estimee, valeur_achat, date_achat, reference_cadastrale, etat, disponible, loyer_mensuel, charges_mensuelles, depot_garantie, created_at) VALUES
('Appartement T3 Paris Centre', 'Bel appartement T3 en plein centre de Paris, proche des commerces et transports', '15 Rue de la Paix', '75001', 'Paris', 'France', 75.50, 3, 2, 450000.00, 380000.00, '2018-06-15', '750011234567890', 'excellent', 1, 1200.00, 150.00, 2400.00, NOW()),
('Studio Lyon Confluence', 'Studio moderne dans le quartier dynamique de Confluence', '45 Rue de la République', '69002', 'Lyon', 'France', 28.00, 1, 1, 180000.00, 150000.00, '2020-03-20', '690022345678901', 'bon', 1, 650.00, 80.00, 1300.00, NOW()),
('Maison Familille Banlieue', 'Maison de famille avec jardin, idéale pour les enfants', '123 Avenue des Tilleuls', '92200', 'Neuilly-sur-Seine', 'France', 120.00, 5, 4, 750000.00, 620000.00, '2016-09-10', '922003456789012', 'très bon', 0, 2200.00, 250.00, 4400.00, NOW()),
('Appartement T4 Marseille Vieux-Port', 'Spacieux T4 avec vue sur le Vieux-Port', '8 Quai des Belges', '13001', 'Marseille', 'France', 95.00, 4, 3, 380000.00, 320000.00, '2019-11-05', '130014567890123', 'bon', 1, 950.00, 120.00, 1900.00, NOW()),
('Loft Bordeaux Chartrons', 'Loft atypique dans le quartier branché des Chartrons', '56 Rue Notre-Dame', '33000', 'Bordeaux', 'France', 85.00, 2, 1, 420000.00, 360000.00, '2021-01-12', '330005678901234', 'excellent', 1, 1100.00, 140.00, 2200.00, NOW());

-- Associer les biens aux propriétaires
INSERT INTO bien_proprietaire (bien_id, proprietaire_id) VALUES
(1, 1),
(2, 1),
(3, 2),
(4, 3),
(5, 3);

-- Insérer des contrats de location
INSERT INTO contrat (reference, type_contrat, bien_id, locataire_id, proprietaire_id, date_debut, date_fin, montant_loyer, montant_charges, depot_garantie, periodicite_paiement, date_premier_paiement, duree_preavis, indexation_loyer, statut, conditions_particulieres, mode_paiement, iban, created_at) VALUES
('CONT-2024-001', 'location', 1, 1, 1, '2024-01-01', '2026-12-31', 1200.00, 150.00, 2400.00, 'mensuel', '2024-01-01', 3, 2.50, 'actif', 'Interdiction des animaux, sous-location autorisée avec accord', 'virement', 'FR7630004000031234567890143', NOW()),
('CONT-2024-002', 'location', 2, 2, 1, '2024-02-01', '2025-01-31', 650.00, 80.00, 1300.00, 'mensuel', '2024-02-01', 1, 2.50, 'actif', 'Location meublée, entretien hebdomadaire inclus', 'virement', 'FR7630004000031234567890144', NOW()),
('CONT-2024-003', 'location', 4, 3, 3, '2024-03-01', '2027-02-28', 950.00, 120.00, 1900.00, 'mensuel', '2024-03-01', 3, 3.00, 'actif', 'Animaux autorisés sous conditions, travaux de peinture prévus', 'virement', 'FR7630004000031234567890145', NOW());

-- Insérer des dépenses
INSERT INTO depense (bien_id, libelle, description, montant, date_depense, categorie, sous_categorie, type_depense, fournisseur, facture_reference, date_facture, mode_paiement, date_paiement, payee, deductible_fiscalement, tva, notes, created_at) VALUES
(1, 'Réparation chaudière', 'Intervention pour dépannage chaudière en panne', 450.00, '2024-01-15', 'entretien', 'chauffage', 'réparation', 'Plomberie Express', 'FAC-2024-001', '2024-01-15', 'carte', '2024-01-16', 1, 1, 20.00, 'Urgence, intervention dans la journée', NOW()),
(1, 'Assurance habitation', 'Prime annuelle assurance PNO', 320.00, '2024-01-10', 'assurance', 'pno', 'annuel', 'AXA Assurance', 'FAC-2024-002', '2024-01-10', 'virement', '2024-01-10', 1, 1, 20.00, 'Contrat multirisque habitation', NOW()),
(2, 'Peinture salon', 'Rafraîchissement peinture murs salon', 800.00, '2024-02-20', 'travaux', 'peinture', 'amélioration', 'Artisan Peintre Pro', 'FAC-2024-003', '2024-02-20', 'chèque', '2024-02-25', 1, 0, 20.00, 'Travaux avant nouvelle location', NOW()),
(3, 'Taxe foncière', 'Taxe foncière 2024', 1250.00, '2024-10-15', 'impôts', 'taxe foncière', 'annuel', 'Trésor Public', 'TF-2024-001', '2024-10-15', 'prélèvement', '2024-10-15', 1, 1, 0.00, 'Paiement en 10 mensualités', NOW()),
(4, 'Nettoyage vitres', 'Nettoyage trimestriel des vitres', 120.00, '2024-03-01', 'entretien', 'propreté', 'récurrent', 'Net Pro', 'FAC-2024-004', '2024-03-01', 'virement', '2024-03-05', 1, 0, 20.00, 'Contrat annuel', NOW());

-- Insérer des revenus
INSERT INTO revenu (bien_id, contrat_id, libelle, description, montant, date_revenu, categorie, sous_categorie, type_revenu, source, reference_paiement, mode_paiement, date_encaissement, encaisse, imposable, tva, notes, created_at) VALUES
(1, 1, 'Loyer janvier 2024', 'Loyer mensuel appartement T3', 1200.00, '2024-01-01', 'loyer', 'loyer nu', 'mensuel', 'Sophie Martin', 'PAI-2024-001', 'virement', '2024-01-02', 1, 1, 0.00, 'Paiement en temps', NOW()),
(1, 1, 'Charges janvier 2024', 'Provisions pour charges', 150.00, '2024-01-01', 'charges', 'provisions', 'mensuel', 'Sophie Martin', 'PAI-2024-002', 'virement', '2024-01-02', 1, 0, 0.00, 'Régularisation annuelle prévue', NOW()),
(2, 2, 'Loyer février 2024', 'Loyer mensuel studio', 650.00, '2024-02-01', 'loyer', 'loyer meublé', 'mensuel', 'Thomas Petit', 'PAI-2024-003', 'virement', '2024-02-01', 1, 1, 20.00, 'Location meublée', NOW()),
(4, 3, 'Loyer mars 2024', 'Loyer mensuel T4', 950.00, '2024-03-01', 'loyer', 'loyer nu', 'mensuel', 'Camille Leroy', 'PAI-2024-004', 'virement', '2024-03-02', 1, 1, 0.00, 'Paiement avec 1 jour de retard', NOW()),
(5, NULL, 'Parking location', 'Location parking mensuel', 80.00, '2024-03-01', 'divers', 'parking', 'mensuel', 'Auto Park', 'PAI-2024-005', 'virement', '2024-03-01', 1, 1, 20.00, 'Revenu complémentaire', NOW());

-- Insérer des documents
INSERT INTO document (bien_id, contrat_id, proprietaire_id, locataire_id, titre, description, nom_fichier, chemin_fichier, type_document, sous_type, extension, taille, mime_type, date_document, date_expiration, reference, statut, public, obligatoire, tags, notes, created_at) VALUES
(1, 1, NULL, NULL, 'Contrat de location T3', 'Contrat de location pour appartement T3 Paris Centre', 'contrat_location_t3.pdf', '/documents/contrats/contrat_location_t3.pdf', 'contrat', 'location', 'pdf', 245760, 'application/pdf', '2024-01-01', '2026-12-31', 'CONT-2024-001', 'valide', 0, 1, 'contrat,location,t3', 'Signé par les deux parties', NOW()),
(1, NULL, 1, NULL, 'Carte d''identité propriétaire', 'Copie carte d''identité Jean Dupont', 'ci_jean_dupont.jpg', '/documents/identites/ci_jean_dupont.jpg', 'identite', 'carte identite', 'jpg', 153600, 'image/jpeg', '2023-12-15', '2028-12-15', 'CI-JD-001', 'valide', 0, 1, 'identite,proprietaire', 'Valide 5 ans', NOW()),
(1, 1, NULL, 1, 'Justificatif de domicile locataire', 'Facture électricité Sophie Martin', 'justificatif_domicile_sophie.pdf', '/documents/justificatifs/justificatif_domicile_sophie.pdf', 'justificatif', 'domicile', 'pdf', 131072, 'application/pdf', '2023-12-20', NULL, 'JD-SM-001', 'valide', 0, 1, 'justificatif,domicile,locataire', 'Moins de 3 mois', NOW()),
(2, 2, NULL, NULL, 'État des lieux entrée', 'État des lieux d''entrée studio Lyon', 'etat_lieux_entree_studio.pdf', '/documents/etats_lieux/etat_lieux_entree_studio.pdf', 'etat_lieux', 'entree', 'pdf', 524288, 'application/pdf', '2024-02-01', NULL, 'EDL-2024-002', 'valide', 0, 1, 'etat_lieux,entree,studio', 'Photos incluses', NOW()),
(3, NULL, 2, NULL, 'Diagnostic de performance énergétique', 'DPE maison Neuilly', 'dpe_maison_neuilly.pdf', '/documents/diagnostics/dpe_maison_neuilly.pdf', 'diagnostic', 'dpe', 'pdf', 393216, 'application/pdf', '2023-11-10', '2033-11-10', 'DPE-2023-003', 'valide', 0, 1, 'dpe,diagnostic,energie', 'Classe D', NOW()),
(4, 3, NULL, NULL, 'Attestation assurance habitation', 'Attestation assurance Camille Leroy', 'attestation_assurance_camille.pdf', '/documents/assurances/attestation_assurance_camille.pdf', 'assurance', 'habitation', 'pdf', 196608, 'application/pdf', '2024-02-28', '2025-02-28', 'ASS-2024-004', 'valide', 0, 1, 'assurance,habitation,locataire', 'Multirisque', NOW()),
(5, NULL, 3, NULL, 'Titre de propriété', 'Titre de propriété loft Bordeaux', 'titre_propriete_loft.pdf', '/documents/titres/titre_propriete_loft.pdf', 'titre', 'propriete', 'pdf', 786432, 'application/pdf', '2021-01-12', NULL, 'TP-2021-005', 'valide', 0, 1, 'titre,propriete,loft', 'Authentifié par notaire', NOW());
