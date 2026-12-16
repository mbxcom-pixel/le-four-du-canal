# Note de cadrage · Le Four du Canal

## Identification

| Champ | Valeur |
| --- | --- |
| Projet | Concours amateur de pâtisserie : page d'inscription, outil du jury et e-mails |
| Commanditaire / organisation | Le Four du Canal, pâtisserie indépendante |
| Version | 1.1 |
| Date | 15 décembre 2026 |
| Rédigé par | Marie-Béatrix Fontaine, MBx Com |
| Validé par | En attente : la gérante du Four du Canal (nom à obtenir) |
| Date de validation | En attente |

| Version | Date | Auteur | Ce qui change |
| --- | --- | --- | --- |
| 0.1 | 14/12/2026 | M.-B. Fontaine | Premier cadrage : besoin, hypothèses, niveau visé |
| 1.0 | 15/12/2026 | M.-B. Fontaine | Reprise au format de la note de cadrage en neuf sections |
| 1.1 | 15/12/2026 | M.-B. Fontaine | Envoi des e-mails par Brevo ; exigences RGPD, accessibilité et éco-conception ajoutées au périmètre et aux contraintes |

## 1. Contexte et enjeux

Le Four du Canal est une pâtisserie indépendante de quartier, avec un site vitrine sous WordPress. Elle organise son premier concours amateur de pâtisserie, sur le thème de la galette des rois revisitée.

Aujourd'hui, rien n'est outillé : les inscriptions se prendraient au comptoir, par téléphone ou par message, les notes du jury sur papier et le classement à la calculatrice. La gérante pilote seule, avec la cheffe pâtissière et deux jurés invités.

Déclencheur : la gérante a contacté MBx Com le vendredi 11 décembre 2026 pour un concours prévu trois semaines plus tard. Enjeu : faire connaître la boutique et fidéliser la clientèle locale pendant la saison des galettes, sa période la plus forte.

## 2. Diagnostic : irritants et opportunités

| Irritant, dysfonctionnement ou risque | Effet observé | Opportunité de digitalisation associée |
| --- | --- | --- |
| Inscriptions dispersées entre comptoir, téléphone et messages | Doublons, coordonnées incomplètes, impossible de savoir combien de places restent (non chiffré, premier concours) | Un point d'entrée unique, avec les champs obligatoires et le décompte des places |
| Aucune confirmation envoyée au candidat | Le candidat ne sait pas s'il est inscrit et rappelle la boutique | Une confirmation automatique dès l'inscription |
| Notes sur papier, classement calculé à la main | Risque d'erreur de calcul et attente des candidats le jour J, devant le public | Une grille de saisie par juré et un classement calculé automatiquement |
| Pas de rappel avant l'événement | Absences le jour du concours, places perdues | Un rappel envoyé à tous les inscrits la veille |
| Site WordPress existant fragile à modifier en urgence | Risque de casser le site vitrine pour un événement ponctuel | Une page séparée, reliée au site par un simple lien |

**Le problème traité.** Les inscriptions au concours n'ont pas de point d'entrée unique, et les notes du jury reposent sur un calcul manuel. La gérante ne sait pas à tout moment qui est inscrit, et le classement risque d'être lent ou faux le jour J.

## 3. Parties prenantes et besoins

| Partie prenante | Type | Rôle dans le projet | Besoin reformulé | Priorité |
| --- | --- | --- | --- | --- |
| La gérante (nom à obtenir) | Direction | Sponsor, utilisatrice | Savoir à tout moment qui est inscrit et combien de places restent | Must |
| La gérante | Direction | Sponsor, utilisatrice | Prévenir tous les inscrits la veille sans les appeler un par un | Should |
| La cheffe pâtissière, l'artisan invité, le client juré | Métier | Utilisateurs (jury) | Saisir ses notes sur place, sur téléphone ou tablette, sans calcul | Must |
| Les candidats amateurs (20 au plus) | Métier | Utilisateurs | S'inscrire en 2 minutes depuis un téléphone et recevoir une confirmation | Must |
| MBx Com, prestataire web du site WordPress | IT | Contributeur | Ne pas toucher au site existant, sauf un lien dans le menu | Must |
| Les clients de la boutique | Métier | Informés | Découvrir le concours depuis le site | Could |

Aucun interlocuteur sécurité ou juridique : la gérante est responsable du traitement des données des candidats.

### Qui voit quoi, qui fait quoi

| Rôle | Ce qu'il voit | Ce qu'il peut faire | Ce qu'il ne doit pas voir |
| --- | --- | --- | --- |
| Candidat | La page du concours, son e-mail de confirmation | S'inscrire | La liste des autres candidats, les notes |
| Juré | Le numéro, le prénom et la création de chaque candidat, sa propre grille | Saisir et corriger ses notes | Les e-mails et téléphones des candidats, les notes des autres jurés |
| Gérante (organisatrice) | Tout : inscrits, coordonnées, notes, classement | Modifier ou supprimer un inscrit, envoyer le rappel, afficher le classement | Aucune restriction |

## 4. Vision et objectifs

**Vision.** Une page unique où les amateurs s'inscrivent en deux minutes, et un outil où le jury note sur place pendant que le classement se calcule tout seul. Bénéfices : la gérante sait à tout moment qui vient, les candidats sont prévenus, et les résultats tombent sans erreur ni attente. Utilisateurs : les candidats, les trois jurés et la gérante.

| Objectif (grandeur, valeur cible, date) | Indicateur de succès | Valeur de départ, ou action pour l'établir |
| --- | --- | --- |
| 20 inscriptions complètes enregistrées dans l'outil au 5 janvier 2027 | Nombre d'inscrits dans l'outil | 0 : premier concours |
| 100 % des inscrits reçoivent leur confirmation en moins de 5 minutes, dès la mise en ligne | Part des inscriptions avec e-mail parti, dans le journal d'envoi | 0 % : aucune confirmation aujourd'hui |
| Classement affiché moins de 10 minutes après la dernière note, le 9 janvier 2027 | Délai entre la dernière note saisie et l'annonce | Inconnu : chronométrer un calcul manuel sur 20 fiches lors du test à blanc |
| Moins de 2 absents sur 20 le jour J | Nombre d'inscrits absents | Inconnu : premier concours |

## 5. Périmètre

Niveau de réalisation retenu : **niveau 3** (page + application + e-mails), construit dans l'ordre. Chaque niveau est terminé et vérifié avant d'ouvrir le suivant ; si le temps manque, la livraison s'arrête au dernier niveau complet.

**Dans le périmètre**

- Page du concours : présentation, règlement, date, lieu, thème, places restantes.
- Formulaire d'inscription avec contrôle des champs, consentement RGPD et message de confirmation à l'écran.
- Fermeture automatique des inscriptions à 20 inscrits ou après le 5 janvier 2027.
- Espace organisatrice : liste des inscrits, modification, suppression.
- Espace jury : grille de notes par juré, sur téléphone ou tablette.
- Classement calculé automatiquement selon les règles de la section 8.
- E-mail de confirmation envoyé dès l'inscription.
- E-mail de rappel envoyé à tous les inscrits quand la gérante clique sur « Envoyer le rappel ».
- Un lien « Concours » ajouté au menu du site WordPress.
- Pages Mentions légales et Données personnelles (RGPD), liées depuis le pied de page et la case de consentement.
- Page Accessibilité et sobriété : auto-évaluation RGAA et mesures d'éco-conception.

**Hors périmètre**

- L'envoi automatique et programmé du rappel : exclu de ce projet, le clic manuel suffit pour un seul événement.
- L'annonce des résultats par e-mail aux candidats, que la gérante pourrait croire incluse : les résultats sont annoncés sur place.
- Le paiement de frais d'inscription : le concours est gratuit.
- Une liste d'attente au-delà de 20 inscrits.
- Des comptes individuels par juré : un accès jury commun suffit.
- L'intégration de la page dans le thème graphique WordPress.
- La gestion des lots et des partenaires.

## 6. Contraintes

| Registre | Contrainte | Qui l'impose |
| --- | --- | --- |
| Métier et organisation | 20 places au plus, inscriptions closes le 5 janvier 2027 à 23 h 59 | La gérante |
| Métier et organisation | Concours le samedi 9 janvier 2027 à 14 h, à la boutique | La gérante |
| Technique (existant, intégrations) | Le site WordPress existant n'est pas modifié, sauf un lien dans le menu | La gérante |
| Technique (existant, intégrations) | Hébergement sur l'offre O2Switch déjà utilisée, sans abonnement supplémentaire | MBx Com, prestataire |
| Réglementaire (RGPD) | Consentement explicite à l'inscription, données supprimées 3 mois après le concours, droit de suppression sur simple demande, mentions légales et politique de confidentialité publiées | RGPD ; la gérante, responsable du traitement |
| Sécurité et accès aux données | Les coordonnées des candidats ne sont visibles que de la gérante ; outil protégé par mot de passe | La gérante |
| Accessibilité | Viser le RGAA (WCAG 2.1 niveau AA) : formulaire utilisable au clavier et au lecteur d'écran, contrastes d'au moins 4,5:1, champs obligatoires signalés par un astérisque | MBx Com (exigence qualité, anticipée pour l'examen) |
| Éco-conception | Suivre le RGESN : page de moins de 100 Ko, aucun traceur ni service tiers superflu, polices hébergées sur place | MBx Com (exigence qualité, anticipée pour l'examen) |
| Budget et délai | Page en ligne au plus tard le 18 décembre 2026 pour laisser trois semaines d'inscriptions | La gérante |

## 7. Faisabilité no code et recommandation

| Critère | Ce que disent les échanges | Feu |
| --- | --- | --- |
| Volume de données | 20 candidats, 3 jurés, 4 critères : moins de 300 valeurs au total | Vert |
| Complexité des règles métier | Une moyenne pondérée et une règle de départage, énonçables en une phrase | Vert |
| Sensibilité des données | Nom, e-mail, téléphone de particuliers : données personnelles courantes, sans donnée sensible | Orange |
| Intégrations nécessaires | Un lien depuis WordPress et un envoi d'e-mails, rien d'autre | Vert |
| Criticité | Si l'outil tombe le jour J, le jury note sur papier et on calcule à la main | Vert |

**Verdict de la grille : feu vert sur l'approche no code.** Réserve : les coordonnées des candidats doivent rester invisibles du jury et hébergées en France ou dans l'Union européenne.

**Limites.** Un seul accès commun pour les trois jurés : on ne sait pas quel juré a saisi quelle note. Le rappel part sur un clic, pas à une date programmée.

**Risques.** Les e-mails n'arrivent pas si l'envoi est mal configuré : constaté en test avec la boîte de l'hébergeur, résolu en passant par Brevo, service d'envoi français (offre gratuite, 300 e-mails par jour). Le jury n'a pas de réseau dans la boutique le jour J.

**Conditions de succès.** Un test à blanc avec les trois jurés avant le 9 janvier. Un envoi d'e-mails authentifié, par Brevo.

**Recommandation : no code partiel, avec l'application générée par IA.** Toutes les briques sont faisables en no code, mais un assemblage de quatre ou cinq outils (formulaire, tableur, application, automatisation) multiplie les abonnements et les points de rupture pour un événement unique. Une petite application générée par IA, hébergée sur l'offre O2Switch existante, couvre la page, le jury et les e-mails en un seul outil, sans coût supplémentaire, avec des données hébergées en France ; seul l'envoi des e-mails passe par Brevo (société française, données dans l'Union européenne).

## 8. Hypothèses clés à valider

La gérante n'a pas encore répondu aux questions de cadrage. Les réponses ci-dessous sont des hypothèses, paramétrables dans l'outil, classées par ce qu'elles feraient tomber.

| Hypothèse | Ce qui casse si elle est fausse | Comment je la teste | Priorité |
| --- | --- | --- | --- |
| Notation : 3 jurés notent Goût (coefficient 2), Aspect, Créativité et Respect du thème sur 10 ; moyenne ramenée sur 20 ; à égalité, la meilleure note de Goût l'emporte | La grille du jury et le calcul du classement sont à refaire | Faire valider par la gérante et la cheffe une grille remplie sur 3 candidats fictifs | Haute |
| Le jury a un téléphone ou une tablette et du réseau dans la boutique | La saisie en direct est impossible le jour J | Test à blanc dans la boutique, sur le wifi et en 4G | Haute |
| Tous les candidats ont une adresse e-mail valide | Confirmation et rappel n'arrivent pas | Rendre l'e-mail obligatoire et suivre les erreurs d'envoi la première semaine | Haute |
| 20 places, gratuit, amateurs de 18 ans et plus | Formulaire, règlement et compteur de places à reprendre | Question directe à la gérante | Moyenne |
| Concours le 9 janvier 2027 à 14 h, thème galette des rois revisitée, inscriptions closes le 5 janvier | Textes de la page et des e-mails à corriger | Question directe à la gérante | Moyenne |
| Les clients découvrent le concours par le site et la boutique | Moins de 20 inscrits | Suivre le nombre d'inscrits chaque semaine | Basse |

Questions encore ouvertes : les lots à gagner, l'adresse exacte de la boutique et le nom de la gérante. L'envoi des e-mails est réglé (Brevo).

## 9. Organisation et validation

| Jalon | Ce qui est livré | Qui valide | Date |
| --- | --- | --- | --- |
| 1. Note de cadrage validée | Cette note, hypothèses confirmées ou corrigées | La gérante | 16/12/2026 |
| 2. Page d'inscription en ligne | Page, formulaire, e-mail de confirmation, lien dans le menu WordPress | La gérante | 18/12/2026 |
| 3. Outil du jury testé à blanc | Grille de notes, classement, rappel testés dans la boutique avec les 3 jurés | La gérante et la cheffe pâtissière | 06/01/2027 |
| 4. Concours et classement | Notes saisies, classement annoncé sur place | La gérante | 09/01/2027 |

**Suivi.** Un point de 15 minutes par téléphone chaque lundi avec la gérante jusqu'au concours, plus un message le jour de chaque jalon.

**Avant de démarrer.** Obtenir le nom de la gérante et les réponses aux hypothèses de priorité haute.

**Retour du commanditaire.** Note pas encore présentée : la cliente étant fictive dans ce cas pratique, les hypothèses ont été posées par la prestataire et restent à confirmer.
