
USE cabinet_dentaire;

-- Le compte administrateur Dr Dupont existe déjà 
INSERT IGNORE INTO patients (id, nom, prenom, email, telephone) VALUES
(1, 'Martin', 'Lucas', 'lucas.martin@test.fr', '0600000001'),
(2, 'Durand', 'Sophie', 'sophie.durand@test.fr', '0600000002'),
(3, 'Petit', 'Thomas', 'thomas.petit@test.fr', '0600000003');

INSERT IGNORE INTO services (id, nom, description) VALUES
(1, 'Consultation', 'Consultation générale et bilan dentaire'),
(2, 'Détartrage', 'Nettoyage et détartrage des dents'),
(3, 'Orthodontie', 'Suivi et soins orthodontiques');

INSERT IGNORE INTO rendez_vous (id, patient_id, service_id, date_heure, statut, motif) VALUES
(1, 1, 1, '2027-12-15 09:00:00', 'en_attente', 'Consultation de contrôle'),
(2, 2, 2, '2027-12-16 10:30:00', 'confirme', 'Détartrage'),
(3, 3, 3, '2027-12-17 14:00:00', 'en_attente', 'Demande de consultation');

INSERT IGNORE INTO actualites (id, utilisateur_id, titre, contenu, date_publication) VALUES
(1, 1, 'Conseils pour une bonne hygiène dentaire',
 'Un brossage régulier des dents, deux fois par jour, contribue à préserver une bonne santé bucco-dentaire. Pensez également à consulter régulièrement votre dentiste.',
 '2026-12-12');

-- Exemple d'horaire de test 
INSERT IGNORE INTO horaires_ouverture (id, utilisateur_id, jour, heure_debut, heure_fin) VALUES
(1, 1, 'Lundi', '09:00:00', '17:00:00');
