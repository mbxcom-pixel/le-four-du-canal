# Cahier des charges · Le Four du Canal

*Version résumée pour la cliente : 5 minutes de lecture. Le détail figure dans la [note de cadrage](NOTE-DE-CADRAGE.md).*

| | |
| --- | --- |
| Cliente | Le Four du Canal, pâtisserie indépendante (la gérante) |
| Prestataire | MBx Com, Marie-Béatrix Fontaine |
| Version | 1.1 du 16 décembre 2026 (menu collant, questions fréquentes, droit à l'image) |
| Validation | Bon pour accord, date et signature de la cliente : ______________________ |

## 1. Le projet en quelques lignes

Le Four du Canal organise son premier concours amateur : **la galette des rois revisitée**, le samedi 9 janvier 2027 à 14 h, à la boutique. Il y a 20 places, l'inscription est gratuite et le concours est réservé aux plus de 18 ans.

MBx Com livre un petit site dédié, relié au site WordPress de la boutique par un lien dans le menu :

- **une page du concours** pour s'inscrire en 2 minutes depuis un téléphone ;
- **un espace jury** pour noter sur place, sans calcul ;
- **un espace organisation** pour suivre les inscrits, voir le classement et envoyer le rappel ;
- **des e-mails réels** : la confirmation à l'inscription et le rappel la veille.

## 2. Les objectifs sur lesquels on s'accorde

| Objectif | Comment on le mesure | Cible |
| --- | --- | --- |
| Remplir le concours | Nombre d'inscrits dans l'outil | 20 au 5 janvier 2027 |
| Rassurer chaque candidat | Part des inscrits ayant reçu leur confirmation | 100 %, en moins de 5 minutes |
| Annoncer les résultats sans attente | Délai entre la dernière note et l'annonce | Moins de 10 minutes |
| Limiter les absences | Inscrits absents le jour J | Moins de 2 sur 20 |

## 3. User stories

Chaque story a ses critères d'acceptation : ce sont les tests qui valident la livraison. Le numéro entre crochets renvoie à la [liste des vérifications](VERIFICATIONS.md).

### Page du concours (landing page)

**US1 · S'informer.** En tant que client de la boutique, je veux comprendre en un coup d'œil le thème, la date, le lieu et les règles, afin de décider si je participe.
- La date, l'heure, le lieu et la date limite sont visibles sans faire défiler la page, sur ordinateur comme sur mobile.
- Le règlement et les critères du jury sont lisibles avant le formulaire.
- Un menu reste visible en haut de l'écran pendant le défilement, avec un bouton « S'inscrire » et des liens vers le déroulé, le jury, le règlement et les questions.
- Une section « Questions fréquentes » répond aux doutes courants : qui peut participer, quoi apporter, que faire en cas d'empêchement, etc.

**US2 · S'inscrire.** En tant que pâtissier amateur, je veux m'inscrire en 2 minutes depuis mon téléphone, afin de réserver ma place.
- Le formulaire demande le prénom, le nom, l'e-mail, le téléphone, le nom et la description de la création, et les allergènes (facultatifs).
- Les champs obligatoires sont marqués d'un astérisque rouge.
- Après l'envoi, un message affiche mon numéro de candidat. [2, 13]

**US3 · Être guidé en cas d'erreur.** En tant que candidat, je veux savoir précisément ce qui manque, afin de corriger sans tout ressaisir.
- Chaque erreur s'affiche sous le champ concerné, et les valeurs déjà saisies sont conservées. [1]
- Une même adresse e-mail ne peut pas s'inscrire deux fois. [3]

**US4 · Savoir s'il reste de la place.** En tant que candidat, je veux voir le nombre de places restantes, afin de ne pas m'inscrire pour rien.
- Le compteur se met à jour à chaque inscription.
- À 20 inscrits ou après le 5 janvier 2027 à 23 h 59, le formulaire est remplacé par un message de clôture. [4]

### E-mails

**US5 · Recevoir une confirmation.** En tant que candidat, je veux recevoir un e-mail dès mon inscription, afin d'être sûr qu'elle est enregistrée.
- L'e-mail part automatiquement. Il rappelle mon numéro, ma création, la date et le lieu. [2, 16]

**US6 · Être prévenu la veille.** En tant qu'organisatrice, je veux envoyer un rappel à tous les inscrits en un clic, afin de limiter les absences.
- Le bouton « Envoyer le rappel » écrit à chaque inscrit. Chaque envoi est noté dans un journal avec son statut réel. [10, 16]

### Application : jury et organisation

**US7 · Noter sans calculer.** En tant que juré, je veux noter chaque galette sur téléphone ou tablette, afin de me concentrer sur la dégustation.
- 4 critères notés sur 10 (demi-points acceptés). Le goût compte double.
- Ma note sur 20 s'affiche dès l'enregistrement, et je peux la corriger à tout moment.
- Une note hors limite est refusée avec un message clair. [8]

**US8 · Protéger les candidats.** En tant que candidat, je veux que le jury ne voie pas mes coordonnées, afin que ma vie privée soit respectée.
- Le jury voit le numéro, le prénom et la création, jamais l'e-mail ni le téléphone. Il n'a pas accès à l'espace organisation. [6, 7]

**US9 · Suivre les inscriptions.** En tant qu'organisatrice, je veux voir, modifier ou supprimer les inscrits, afin de garder une liste à jour.
- L'accès est protégé par un mot de passe distinct de celui du jury. [5, 14]

**US10 · Obtenir le classement.** En tant qu'organisatrice, je veux un classement calculé automatiquement, afin d'annoncer les résultats sans erreur.
- Seuls les candidats notés par les 3 jurés reçoivent un rang. En cas d'égalité, la meilleure moyenne en goût l'emporte. [9]

### Conformité

**US11 · Connaître l'usage de mes données.** En tant que visiteur, je veux savoir qui traite mes données et comment les faire supprimer.
- Les pages Mentions légales et Données personnelles sont accessibles depuis chaque page. Les données sont supprimées 3 mois après le concours. [17]

**US13 · Choisir d'être photographié ou non.** En tant que candidat, je veux décider librement si l'on peut me photographier et publier les photos, afin de maîtriser mon image.
- La case est facultative : ne pas la cocher n'empêche pas l'inscription.
- L'organisatrice voit le choix de chaque inscrit (colonne « Photo ») et peut le modifier si le candidat change d'avis. [17d]

**US12 · Utiliser le site sans obstacle.** En tant que personne naviguant au clavier ou avec un lecteur d'écran, je veux pouvoir m'inscrire comme tout le monde.
- Le site respecte un lien d'évitement, des contrastes d'au moins 4,5:1 et des erreurs reliées aux champs. [18, 19]

## 4. Hors périmètre

L'envoi programmé du rappel, l'annonce des résultats par e-mail, le paiement, une liste d'attente, des comptes individuels par juré et la gestion des lots.

## 5. Pourquoi ces outils

| Critère | Choix retenu | Raison |
| --- | --- | --- |
| Imposé par la cliente | Ne pas modifier le site WordPress | Site séparé sur un sous-domaine, relié par un simple lien dans le menu |
| Budget | Aucun abonnement supplémentaire | Hébergement O2Switch déjà payé ; Brevo gratuit jusqu'à 300 e-mails par jour |
| Simplicité | Un seul outil plutôt que 4 ou 5 | Un assemblage no code (Tally + Sheets + Glide + n8n) aurait multiplié les comptes et les points de rupture pour un événement unique |
| Données personnelles | Hébergement en France | Base de données sur le serveur O2Switch ; seul l'envoi des e-mails passe par Brevo (France, données dans l'UE) |
| Délai | Application générée par IA (Claude), relue et testée | Livrée en 2 jours avec 23 vérifications documentées |
| Limite assumée | Du code plutôt que du no code | Une évolution future demandera l'IA ou un prestataire, pas un simple glisser-déposer |

## 6. Roadmap

| Jalon | Contenu | Validation | Date |
| --- | --- | --- | --- |
| 1. Cadrage | Note de cadrage et ce cahier des charges signés | La gérante | 18/12/2026 |
| 2. Mise en ligne | Page, inscription, e-mail de confirmation, lien dans le menu WordPress | La gérante | 18/12/2026 |
| 3. Test à blanc | 3 jurés notent 3 candidats fictifs dans la boutique, sur le wifi et en 4G | La gérante et la cheffe | 06/01/2027 |
| 4. Rappel | Clic sur « Envoyer le rappel » | La gérante | 08/01/2027 |
| 5. Concours | Notation en direct, classement annoncé sur place | La gérante | 09/01/2027 |
| 6. Clôture | Export des résultats, puis suppression des données | MBx Com | au plus tard le 09/04/2027 |

## 7. Après la livraison

**Maintenance corrective** (quelque chose ne marche plus) : la gérante écrit à MBx Com, qui répond sous 24 h ouvrées jusqu'au concours, et le jour J par téléphone. Elle est incluse jusqu'au 9 janvier 2027.

**Maintenance évolutive** (ajouter une fonction, réutiliser l'outil pour un autre concours) : sur devis.

**Après le concours**, trois options au choix de la cliente :
1. **Archiver** : le site affiche les résultats et un message de remerciement, et les données personnelles sont supprimées au bout de 3 mois. C'est l'option recommandée.
2. **Réutiliser** pour le concours suivant : remise à zéro de la base et nouvelles dates, sur devis.
3. **Débrancher** : suppression du sous-domaine et du lien dans le menu WordPress.

Gestion du contenu : aucun outil d'édition n'est prévu, les textes changent rarement pour un événement unique. Une modification de texte relève de la maintenance.
