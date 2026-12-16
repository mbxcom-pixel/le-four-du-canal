# Le Four du Canal · concours amateur de pâtisserie

Cas pratique UNCODE SCHOOL, réalisé entièrement avec l'IA (Claude) par Marie-Béatrix Fontaine, MBx Com.

Une petite application web pour le premier concours amateur de la pâtisserie Le Four du Canal : la page du concours avec l'inscription, l'espace du jury, le classement et les e-mails.

**Niveau réalisé : 3** (landing page + application + e-mails).

- Démo : https://fourducanal.mbxcom.fr (espaces organisation et jury protégés par mot de passe, communiqués sur demande)
- Démo du parcours principal (PDF commenté) : [docs/parcours-demo.pdf](docs/parcours-demo.pdf)
- Note de cadrage (modèle UNCODE en 9 sections) : [NOTE-DE-CADRAGE.md](NOTE-DE-CADRAGE.md)
- Cahier des charges résumé (description, objectifs, user stories, roadmap, maintenance) : [CAHIER-DES-CHARGES.md](CAHIER-DES-CHARGES.md)
- Design system : [designsystem.md](designsystem.md)

## Ce qui fonctionne réellement

| Fonction | État | Détail |
| --- | --- | --- |
| Page du concours | Fonctionne | Date, lieu, thème, déroulé, critères du jury, règlement. Adaptée au mobile. |
| Menu collant | Fonctionne | Toujours visible en haut : liens Déroulé, Jury, Règlement, Questions, lien discret « Espace organisation » (qui mène aussi à l'espace jury) et bouton « S'inscrire ». Sur mobile, seul le bouton reste. |
| Questions fréquentes | Fonctionne | 9 questions dépliables, sans JavaScript. |
| Compteur de places | Fonctionne | Une fève par place (20), mis à jour à chaque inscription. |
| Inscription | Fonctionne | Contrôle des champs côté serveur, messages d'erreur sous chaque champ, valeurs conservées, message de confirmation à l'écran avec le numéro du candidat. |
| Fermeture automatique | Fonctionne | Formulaire remplacé par un message à 20 inscrits ou après la date limite. |
| Droit à l'image | Fonctionne | Case facultative dans le bloc « Accords » ; choix visible et modifiable dans l'espace organisation. |
| Doublons et robots | Fonctionne | Une adresse e-mail ne peut s'inscrire qu'une fois ; champ piège invisible contre les robots. |
| Espace organisation | Fonctionne | Mot de passe. Liste des inscrits, modification, suppression, compteurs. |
| Espace jury | Fonctionne | Mot de passe distinct. Chaque juré choisit son nom et note 4 critères sur 10. Il ne voit ni les coordonnées des candidats ni les notes des autres jurés. |
| Classement | Fonctionne | Calcul automatique, visible seulement par l'organisatrice. |
| Résultats en ligne | Fonctionne | L'organisatrice publie le podium (3 premiers, prénom et initiale) sur la page du concours quand elle le décide, et peut le retirer. |
| E-mail de confirmation | Fonctionne | Envoyé automatiquement à chaque inscription. |
| E-mail de rappel | Fonctionne, automatique | Envoyé tout seul la veille à 18 h par une tâche planifiée cPanel (`rappel_auto.php`), sauf s'il est déjà parti ce jour-là. Le bouton « Envoyer le rappel » reste disponible. |
| Lien de désistement | Fonctionne | Dans la confirmation et le rappel : le candidat annule en un clic (page de confirmation), sa place est libérée et ses données supprimées. |
| Pointage du jour J | Fonctionne | Boutons Présent / Absent par inscrit, compteur des présents. |
| Export et impression | Fonctionne | Liste des inscrits en CSV (Excel, Google Sheets) ; classement imprimable proprement. |
| Journal des e-mails | Fonctionne | Chaque e-mail est enregistré avec son statut réel. |

**Envois d'e-mails : réels ou simulés ?** Sur la démo en ligne, les envois sont **réels**, par SMTP authentifié via Brevo (offre gratuite, domaine expéditeur vérifié). Le réglage `mail.mode` de `config.php` permet trois modes :
- `smtp` : envoi réel par un serveur SMTP authentifié (Brevo sur la démo). Le journal indique « accepté par le serveur SMTP ».
- `reel` : envoi par la fonction `mail()` de l'hébergement. Le journal indique « remis au serveur d'envoi », ce qui ne garantit pas l'arrivée.
- `journal` : rien ne part, les e-mails sont seulement inscrits dans le journal avec le statut « simulé ». Réglage par défaut, pour les tests.

Pourquoi Brevo : lors de la mise en ligne, les e-mails envoyés par la boîte de l'hébergement étaient acceptés par le serveur mais n'arrivaient jamais (problème propre à cette boîte, constaté aussi hors de l'application). Le passage par Brevo a réglé le problème : confirmation et rappel reçus dans Gmail.

## Règles de calcul

- Chaque juré note Goût, Aspect, Créativité et Respect du thème de 0 à 10 (demi-points acceptés).
- Note d'un juré sur 20 : (Goût × 2 + Aspect + Créativité + Thème) ÷ 5 × 2.
- Note finale : moyenne des jurés. Seuls les candidats notés par les 3 jurés reçoivent un rang.
- Égalité : la meilleure moyenne en Goût l'emporte, puis l'ordre d'inscription.

Ces règles sont des **hypothèses** de la note de cadrage, à confirmer avec la cliente.

## Intervention humaine (human-in-the-loop)

Le code a été produit par l'IA. Marie-Béatrix Fontaine a piloté, relu et testé, et a imposé des exigences que le brief ne demandait pas. Ces exigences anticipent les critères de l'examen final, pour prendre de bonnes habitudes dès maintenant :

| Exigence de Marie-Béatrix | Pourquoi | Ce qui a été fait |
| --- | --- | --- |
| Champs obligatoires signalés par un astérisque rouge | Convention de formulaire connue de tous | Astérisque rouge sur chaque champ obligatoire, avec une légende en tête de formulaire, et masqué pour les lecteurs d'écran qui annoncent déjà « obligatoire » |
| Conformité RGPD (non demandée) | Un « vrai site » doit avoir des mentions légales et une politique de confidentialité | Pages Mentions légales et Données personnelles (9 rubriques), consentement explicite, données minimales, suppression à 3 mois, jury sans accès aux coordonnées |
| Accessibilité (non demandée) | Critère de l'examen, et obligation de qualité | Auto-évaluation RGAA, lien d'évitement, erreurs reliées aux champs, contrastes vérifiés |
| Éco-conception (non demandée) | Critère de l'examen | Page d'environ 65 Ko, aucun traceur, polices hébergées sur place, compression et cache, EcoIndex estimé à 87/100 (A) |
| Survol des boutons clairs illisible | Défaut repéré en testant | Corrigé (contraste de 12,5:1), voir la vérification n° 19 |
| Pas de retour rapide au site depuis l'espace jury | Repéré en testant | Lien « Retour au site » ajouté (vérification n° 20b) |
| Accès jury peu visible sur l'écran de connexion organisation | Repéré en testant | Lien remplacé par un bouton « Aller à l'espace jury » (vérification n° 20c) |
| Demi-points : 4,5 ou 4.5 ? | Question fréquente des utilisateurs, en relisant le cahier des charges | Les deux écritures sont acceptées, la consigne est affichée aux jurés, une valeur comme 4,3 est refusée (vérification n° 8b) |
| Case « lettre d'information » avec sa finalité | Idée vue dans un autre projet ; un consentement RGPD doit dire à quoi il sert | Case facultative, décochée par défaut, avec la finalité (événements, concours, nouveautés, créations du chef), colonne et export pour l'organisatrice, durée de conservation précisée (vérification n° 17h) |
| Annonce des résultats sur le site | Idée vue dans un autre projet | Bouton « Publier les résultats », podium public avec prénom et initiale seulement (RGPD), figé à la publication (vérification n° 17i) |
| Accès organisation et jury depuis le menu | Idée en testant le menu collant | Lien « Espace organisation » ajouté au menu |
| E-mails fiables | La boîte d'envoi de l'hébergeur ne délivrait pas les messages | Passage par Brevo, puis test de réception réel (vérification n° 16) |

## RGPD, accessibilité et sobriété

- **Pages légales** : `mentions-legales.php` (éditeur MBx Com, hébergeur O2Switch, Brevo, cookies) et `confidentialite.php` (9 rubriques : responsable, données et durées, destinataires, transferts hors UE, cookies, droits, sécurité, mineurs, mises à jour). Liens dans le pied de chaque page publique et depuis la case de consentement.
- **Minimisation** : seules les données utiles au concours ; suppression 3 mois après ; le jury ne voit ni e-mail ni téléphone ; un seul cookie technique, donc pas de bandeau cookies.
- **Accessibilité** (auto-évaluation RGAA, page `accessibilite.php`) : lien d'évitement, titres hiérarchisés, étiquettes et erreurs reliées aux champs, astérisques expliqués, contrastes ≥ 4,5:1, focus visible, animation coupée si l'utilisateur réduit les animations.
- **Sobriété** (RGESN) : ≈ 65 Ko et 5 requêtes pour la page d'accueil, illustration vectorielle, polices WOFF2 hébergées sur place, aucun traceur ni bibliothèque JavaScript, compression et cache serveur (`.htaccess`). EcoIndex estimé ≈ 87/100 (A).

## Lancer le projet en local

Prérequis : PHP 8.1 ou plus, avec l'extension `pdo_sqlite` (présente par défaut).

```
cp config.sample.php config.php
php -S localhost:8000
```

Puis ouvrir http://localhost:8000. La base de données (`data/concours.sqlite`) se crée toute seule au premier affichage.

- Espace organisation : http://localhost:8000/admin.php (mot de passe dans `config.php`)
- Espace jury : http://localhost:8000/jury.php (mot de passe jury dans `config.php`)

## Mettre en ligne sur O2Switch (sans ligne de commande)

1. **Créer le sous-domaine.** cPanel → Domaines → Créer un domaine, par exemple `concours.mondomaine.fr`. Noter le dossier racine proposé.
2. **Activer le HTTPS.** cPanel → Let's Encrypt SSL (ou AutoSSL) sur le nouveau sous-domaine.
3. **Créer l'adresse d'envoi.** cPanel → Comptes de messagerie → Créer, par exemple `concours@mondomaine.fr`.
4. **Installer les fichiers.** cPanel → Git Version Control → Créer → cloner `https://github.com/mbxcom-pixel/le-four-du-canal.git` dans le dossier du sous-domaine. Les mises à jour se font ensuite avec « Mettre à jour depuis le dépôt distant ». (Autre possibilité : télécharger le ZIP depuis GitHub et l'extraire avec le Gestionnaire de fichiers.)
5. **Configurer.** Dans le Gestionnaire de fichiers, copier `config.sample.php` en `config.php`, puis le modifier : adresse du site, deux mots de passe (sans apostrophe), adresse d'envoi, et `'mode' => 'smtp'` avec les identifiants SMTP (Brevo : `smtp-relay.brevo.com`, port 465, identifiant et clé SMTP du compte).
6. **Tester.** Ouvrir l'adresse du sous-domaine, s'inscrire avec sa propre adresse, vérifier la réception de l'e-mail, puis se connecter à `admin.php`.
7. **Relier au site WordPress.** Tableau de bord WordPress → Apparence → Menus → Liens personnalisés : ajouter l'adresse du sous-domaine avec le libellé « Concours ».

Le fichier `.htaccess` bloque l'accès direct à `config.php`, `lib.php` et au dossier `data/`.

## Structure

| Fichier | Rôle |
| --- | --- |
| `index.php` | Page publique du concours et formulaire d'inscription |
| `admin.php` | Espace organisation : inscrits, classement, e-mails |
| `jury.php` | Espace jury : fiches de notation |
| `lib.php` | Fonctions communes : base de données, sécurité, calcul, e-mails |
| `config.sample.php` | Modèle de configuration (le vrai `config.php` n'est pas publié) |
| `assets/` | Feuille de style, polices hébergées localement, illustrations SVG |
| `data/` | Base SQLite, créée au premier lancement, inaccessible depuis le web |
| `VERIFICATIONS.md` | Vérifications effectuées et résultats |

## Limites du prototype

- Un mot de passe commun pour les trois jurés : on ne peut pas prouver quel juré a saisi quelle note.
- Pas de liste d'attente au-delà de 20 inscrits, pas d'annonce des résultats par e-mail.
- Les mots de passe sont stockés en clair dans `config.php`, sur le serveur uniquement.
- Les e-mails dépendent d'un service tiers (Brevo, offre gratuite limitée à 300 e-mails par jour, largement suffisant pour 20 candidats).

## Prochaine étape utile

Faire valider les hypothèses de la note de cadrage par la gérante (30 minutes), puis organiser un test à blanc dans la boutique avec les trois jurés.
