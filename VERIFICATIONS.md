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
| 9 | 3 jurés notent 3 candidats | Classement : candidat Goût 8, Aspect 7, Créativité 7,5, Thème 8 = 15,40 / 20 ; candidat non noté sans rang | Conforme (calcul vérifié à la main : 38,5 ÷ 5 × 2 = 15,4) |
| 10 | Bouton « Envoyer le rappel » avec 4 inscrits | 4 rappels dans le journal, statut « simulé » | Conforme |

## En ligne (O2Switch)

*À compléter après la mise en ligne : envoi réel d'une confirmation et d'un rappel vers une adresse de test, affichage sur téléphone.*
