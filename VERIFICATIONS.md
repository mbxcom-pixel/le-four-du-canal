# Vérifications effectuées

## En local (15/12/2026, PHP 8.3, mode e-mail « journal »)

| # | Vérification | Résultat attendu | Résultat obtenu |
| --- | --- | --- | --- |
| 1 | Envoi du formulaire vide, avec un e-mail et un téléphone invalides | Inscription refusée, message général et une erreur sous chaque champ fautif | Conforme : 8 erreurs affichées, aucune inscription créée |
| 2 | Inscription valide | Redirection vers le message « C'est noté », numéro attribué, compteur à 19 places, e-mail de confirmation dans le journal | Conforme |
| 3 | Même adresse e-mail en majuscules | Refus « adresse déjà inscrite » | Conforme |
| 4 | 21ᵉ inscription | Formulaire remplacé par « Les 20 places sont prises » | Conforme : 20 inscrits, 20 confirmations, la 21ᵉ refusée |
| 5 | Connexion jury avec un mauvais mot de passe | Refus | Conforme |
| 6 | Le jury consulte ses fiches | Aucune adresse e-mail ni téléphone visible | Conforme : 0 occurrence d'adresse dans la page jury |
| 7 | Le jury tente d'ouvrir l'espace organisation | Page de connexion organisation | Conforme |
| 8 | Note hors limite (Goût = 12) | Refus avec message explicite | Conforme |
| 8b | Demi-points saisis avec une virgule puis avec un point (4,5 et 4.5), puis 4,3 (remarque de Marie-Béatrix) | 4,5 et 4.5 enregistrés à l'identique ; 4,3 refusé ; consigne visible sur l'écran du jury | Conforme |
| 9 | 3 jurés notent 3 candidats | Classement : candidat Goût 8, Aspect 7, Créativité 7,5, Thème 8 = 15,40 / 20 ; candidat non noté sans rang | Conforme (calcul vérifié à la main : 38,5 ÷ 5 × 2 = 15,4) |
| 10 | Bouton « Envoyer le rappel » avec 4 inscrits | 4 rappels dans le journal, statut « simulé » | Conforme |
| 17 | Pages légales et pied de page | 3 pages en 200, liens présents sur chaque page publique | Conforme |
| 17b | Champs obligatoires (exigence de Marie-Béatrix) | Astérisque rouge sur chaque champ obligatoire, légende en tête de formulaire | Conforme : 8 champs et cases marqués, « Allergènes » sans astérisque car facultatif |
| 17c | Menu collant et ancres (idée retenue au live du 16/12) | Menu visible pendant le défilement, liens vers chaque section | Conforme : le clic sur « Questions » amène la section sous le menu, sans qu'elle soit masquée ; sur mobile, seul « S'inscrire » reste |
| 17d | Case droit à l'image facultative | Inscription possible sans la cocher ; choix enregistré | Conforme : inscription avec la case cochée, valeur 1 enregistrée en base ; base existante mise à jour automatiquement |
| 17e | Rappel automatique (script lancé par la tâche planifiée) | Rien hors de la veille ; envoi la veille ; pas de doublon | Conforme : « rien à envoyer » le 16/12 ; date du concours simulée au lendemain : 9 rappels envoyés (mode journal), deuxième lancement : « déjà envoyé aujourd'hui » |
| 17f | Lien de désistement | Page de confirmation, puis suppression ; lien inutilisable ensuite | Conforme : inscription supprimée après confirmation ; le même lien affiche « Lien non valable » ; un jeton inventé aussi |
| 17g | Pointage et export | Présent enregistré, compteur à jour ; CSV lisible dans Excel | Conforme : statut « Présent » affiché, CSV avec accents (UTF-8 BOM, séparateur point-virgule) ; aperçu avant impression sans menu ni boutons |
| 17h | Case lettre d'information facultative (idée de Marie-Béatrix) | Décochée par défaut, finalité indiquée ; inscription possible sans la cocher ; choix visible dans l'espace organisation et l'export | Conforme |
| 17i | Publication des résultats (idée de Marie-Béatrix) | Rien de visible avant publication ; après : section et lien « Résultats », podium 1-2-3 avec prénom + initiale, sans note ; retrait possible | Conforme : testé en local (avant 0 section, après 1 section + lien de menu, retrait OK, affichage mobile vérifié) |
| 18 | Navigation clavier : première tabulation | Le lien « Aller au contenu » apparaît | Conforme |
| 19 | Contrastes (chiffres dorés, bordures de champs) | ≥ 4,5:1 pour le texte, ≥ 3:1 pour les bordures | Conforme après correction (4,73:1 et 5,1:1 ; avant : 2,29:1 et 2,26:1). Survol des boutons clairs (Modifier, Annuler, Se déconnecter) : texte bleu sur fond bleu foncé, illisible, repéré par Marie-Béatrix ; corrigé (fond pierre, 12,5:1) |
| 20b | Retour au site depuis les espaces jury et organisation (remarque de Marie-Béatrix en testant) | Un lien visible sans revenir en arrière plusieurs fois | Conforme : lien « Retour au site du concours » sur les écrans de connexion et dans l'en-tête du jury |
| 20c | Accès à l'espace jury depuis l'écran de connexion organisation (remarque de Marie-Béatrix) | Accès bien visible | Conforme : bouton « Aller à l'espace jury », doublon « Revenir à la page du concours » retiré |
| 20 | Poids de la page d'accueil | < 100 Ko, < 10 requêtes | Conforme : ≈ 65 Ko, 5 requêtes, 216 éléments, EcoIndex estimé ≈ 87 (A) |

## En ligne, https://fourducanal.mbxcom.fr (15/12/2026)

| # | Vérification | Résultat attendu | Résultat obtenu |
| --- | --- | --- | --- |
| 11 | Accès direct à `config.php`, `lib.php`, `data/concours.sqlite`, `.git/config`, `README.md` | Accès refusé | Conforme : 403 sur les 7 fichiers testés |
| 12 | Page publique en HTTPS | Certificat valide | Conforme (Let's Encrypt) |
| 13 | Inscription réelle | Message « C'est noté », numéro 1, compteur à 19 places | Conforme |
| 14 | Connexion à l'espace organisation | Liste des inscrits et compteurs | Conforme |
| 15 | E-mail de confirmation avec la fonction `mail()` de l'hébergement | Reçu | **Non conforme** : accepté par le serveur, jamais reçu. Problème de la boîte d'envoi, reproduit hors application |
| 16 | E-mail de rappel par SMTP Brevo vers une adresse Gmail | Reçu dans la boîte de réception | Conforme : reçu en moins d'une minute, mise en forme correcte |
