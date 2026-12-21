INSERT INTO formateurs (id, user_name, email) VALUES
(1, 'Karim Alaoui', 'karim.alaoui@veillehub.ma'),
(2, 'Salma Bennani', 'salma.bennani@veillehub.ma'),
(3, 'Youssef Idrissi', 'youssef.idrissi@veillehub.ma');

-- 10 sujets (les sujets 9 et 10 ne sont jamais présentés)
INSERT INTO sujets (id, titre, categorie, difficulte, description, formateur_id) VALUES
(1, 'Flexbox et Grid', 'front', 1, 'Mise en page en CSS', 1),
(2, 'Le DOM en JavaScript', 'front', 2, 'Manipuler une page web', 1),
(3, 'Les sessions en PHP', 'back', 2, 'Garder un utilisateur connecté', 2),
(4, 'PDO et requêtes préparées', 'back', 2, 'Se protéger des injections SQL', 2),
(5, 'Les jointures SQL', 'bdd', 2, 'INNER JOIN et LEFT JOIN', 3),
(6, 'La normalisation', 'bdd', 3, 'Les formes normales', 3),
(7, 'Git et les branches', 'outils', 1, 'Travailler avec les branches', 1),
(8, 'Parler en public', 'soft_skills', 1, NULL, 2),
(9, 'Docker pour débuter', 'outils', 2, 'Images et conteneurs', 3),
(10, 'Gérer son temps', 'soft_skills', 1, NULL, 1);

-- 12 apprenants (l'apprenant 12 n'a aucune présentation)
INSERT INTO apprenants (id, user_name, email, classe) VALUES
(1, 'Amine Tazi', 'amine.tazi@example.com', 'A1'),
(2, 'Sara El Amrani', 'sara.elamrani@example.com', 'A1'),
(3, 'Mehdi Chraibi', 'mehdi.chraibi@example.com', 'A1'),
(4, 'Imane Fassi', 'imane.fassi@example.com', 'A1'),
(5, 'Hamza Berrada', 'hamza.berrada@example.com', 'A1'),
(6, 'Nada Lahlou', 'nada.lahlou@example.com', 'A1'),
(7, 'Omar Ziani', 'omar.ziani@example.com', 'A2'),
(8, 'Khadija Naciri', 'khadija.naciri@example.com', 'A2'),
(9, 'Anas Mouline', 'anas.mouline@example.com', 'A2'),
(10, 'Hiba Sqalli', 'hiba.sqalli@example.com', 'A2'),
(11, 'Reda Kettani', 'reda.kettani@example.com', 'A2'),
(12, 'Lina Ouazzani', 'lina.ouazzani@example.com', 'A2');

-- 15 présentations (12 notées, 3 non notées)
INSERT INTO presentations (apprenant_id, sujet_id, date_presentation, note, feedback) VALUES
(1, 1, '2026-12-01', 15.00, 'Bonne présentation'),
(2, 2, '2026-12-02', 17.50, 'Très claire'),
(3, 3, '2026-12-03', 12.00, 'Ajouter des exemples'),
(4, 4, '2026-12-04', 18.00, 'Excellent travail'),
(5, 5, '2026-12-07', 14.00, NULL),
(6, 6, '2026-12-08', 11.50, 'Revoir la 3e forme normale'),
(7, 7, '2026-12-09', 16.00, 'Démo réussie'),
(8, 8, '2026-12-10', 13.00, 'Parler plus fort'),
(9, 1, '2026-12-11', 10.00, 'Trop courte'),
(10, 2, '2026-12-14', 15.50, NULL),
(11, 3, '2026-12-15', 9.00, 'À retravailler'),
(1, 4, '2026-12-16', 16.50, 'Beaux progrès'),
(2, 5, '2026-12-22', NULL, NULL),
(3, 6, '2026-12-23', NULL, NULL),
(4, 7, '2026-12-24', NULL, NULL);