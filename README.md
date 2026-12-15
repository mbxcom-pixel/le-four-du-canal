# Le Four du Canal · concours amateur de pâtisserie

Cas pratique UNCODE SCHOOL, réalisé entièrement avec l'IA (Claude) par Marie-Béatrix Fontaine, MBx Com.

Une petite application web pour le premier concours amateur de la pâtisserie Le Four du Canal : la page du concours avec l'inscription, l'espace du jury, le classement et les e-mails.

**Niveau réalisé : 3** (landing page + application + e-mails).

- Démo : *URL à compléter après la mise en ligne*
- Note de cadrage (modèle UNCODE en 9 sections) : *lien à compléter*

## Ce qui fonctionne réellement

| Fonction | État | Détail |
| --- | --- | --- |
| Page du concours | Fonctionne | Date, lieu, thème, déroulé, critères du jury, règlement. Adaptée au mobile. |
| Compteur de places | Fonctionne | Une fève par place (20), mis à jour à chaque inscription. |
| Inscription | Fonctionne | Contrôle des champs côté serveur, messages d'erreur sous chaque champ, valeurs conservées, message de confirmation à l'écran avec le numéro du candidat. |
| Fermeture automatique | Fonctionne | Formulaire remplacé par un message à 20 inscrits ou après la date limite. |
| Doublons et robots | Fonctionne | Une adresse e-mail ne peut s'inscrire qu'une fois ; champ piège invisible contre les robots. |
| Espace organisation | Fonctionne | Mot de passe. Liste des inscrits, modification, suppression, compteurs. |
| Espace jury | Fonctionne | Mot de passe distinct. Chaque juré choisit son nom et note 4 critères sur 10. Il ne voit ni les coordonnées des candidats ni les notes des autres jurés. |
| Classement | Fonctionne | Calcul automatique, visible seulement par l'organisatrice. |
| E-mail de confirmation | Fonctionne | Envoyé automatiquement à chaque inscription. |
| E-mail de rappel | Fonctionne, déclenché à la main | Bouton « Envoyer le rappel » dans l'onglet E-mails, à utiliser la veille. Pas d'envoi programmé. |
| Journal des e-mails | Fonctionne | Chaque e-mail est enregistré avec son statut réel. |

**Envois d'e-mails : réels ou simulés ?** Cela dépend du réglage `mail.mode` dans `config.php` :
- `journal` : aucun e-mail ne part, ils sont seulement inscrits dans le journal avec le statut « simulé ». C'est le réglage par défaut, pour les tests.
- `reel` : les e-mails partent par le serveur d'envoi de l'hébergement (fonction `mail()` d'O2Switch). Le journal indique « remis au serveur d'envoi », ce qui ne garantit pas l'arrivée en boîte de réception.

Le mode utilisé pour la démo est indiqué dans la section Vérifications.

## Règles de calcul

- Chaque juré note Goût, Aspect, Créativité et Respect du thème de 0 à 10 (demi-points acceptés).
- Note d'un juré sur 20 : (Goût × 2 + Aspect + Créativité + Thème) ÷ 5 × 2.
- Note finale : moyenne des jurés. Seuls les candidats notés par les 3 jurés reçoivent un rang.
- Égalité : la meilleure moyenne en Goût l'emporte, puis l'ordre d'inscription.

Ces règles sont des **hypothèses** de la note de cadrage, à confirmer avec la cliente.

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
4. **Téléverser les fichiers.** Télécharger le projet depuis GitHub (bouton Code → Download ZIP). cPanel → Gestionnaire de fichiers → ouvrir le dossier du sous-domaine → Charger le ZIP → clic droit → Extraire. Les fichiers (`index.php`, `admin.php`…) doivent être directement dans le dossier, pas dans un sous-dossier.
5. **Configurer.** Dans le Gestionnaire de fichiers, copier `config.sample.php` en `config.php`, puis le modifier : adresse du site, deux mots de passe, adresse d'envoi, et `'mode' => 'reel'` pour envoyer de vrais e-mails.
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
- Le rappel part sur un clic, pas à une date programmée (amélioration possible : tâche cron O2Switch).
- Pas de liste d'attente au-delà de 20 inscrits, pas d'annonce des résultats par e-mail.
- Les mots de passe sont stockés en clair dans `config.php`, sur le serveur uniquement.
- Les e-mails passent par `mail()` sans authentification SMTP : risque de classement en indésirables si le domaine n'a pas de SPF/DKIM (O2Switch les configure par défaut sur ses domaines).

## Prochaine étape utile

Faire valider les hypothèses de la note de cadrage par la gérante (30 minutes), puis organiser un test à blanc dans la boutique avec les trois jurés.
