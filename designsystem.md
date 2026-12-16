# Design system · Le Four du Canal

La référence pour toute nouvelle page ou tout nouvel e-mail. Les valeurs viennent de `assets/style.css`, qui fait foi.

## Intention

Une pâtisserie de quartier au bord d'un canal : **l'eau** (bleu canal profond) et **la croûte dorée** d'une galette. C'est chaleureux et artisanal, sans le look « template » : pas de dégradés, pas de cartes identiques à ombre grise, pas de crème beige générique. L'élément mémorable est unique : la galette dessinée en rosace, en haut de page. Tout le reste reste sobre.

## Couleurs

| Nom | Valeur | Rôle |
| --- | --- | --- |
| Canal | `#17434D` | Couleur dominante : bandeau, ouverture, pied de page, boutons |
| Canal foncé | `#0F2F37` | Survol des boutons, bandeau des places |
| Croûte | `#D9A23C` | Décor sur fond sombre, fèves prises, contour de focus |
| Or lisible | `#9A6A12` | Doré pour du texte sur fond clair (numéros d'étapes, podium) |
| Beurre | `#F5D98B` | Titres sur fond canal, onglet actif |
| Pierre | `#EEF1EE` | Fond clair des pages |
| Encre | `#182628` | Texte courant |
| Cerise | `#B3263E` | Erreurs, astérisques obligatoires, suppression |
| Vert | `#2F6B4F` | Succès, fiche notée |

Contrastes vérifiés (minimum RGAA : 4,5:1 pour le texte) :

| Texte sur fond | Ratio |
| --- | --- |
| Encre sur pierre | 13,7:1 |
| Blanc sur canal | 10,8:1 |
| Beurre sur canal | 7,8:1 |
| Or lisible sur blanc | 4,7:1 |
| Cerise sur blanc | 6,4:1 |
| Vert sur blanc | 6,3:1 |
| Croûte sur canal (décor et grands textes seulement) | 4,7:1 |

Règle : la croûte `#D9A23C` ne s'utilise jamais pour du texte sur fond clair (2,3:1). On prend alors l'or lisible.

## Typographie

| Usage | Police | Réglages |
| --- | --- | --- |
| Titres | Young Serif (400) | h1 de 2,5 à 4,8 rem selon l'écran ; h2 de 1,6 à 2,1 rem ; h3 1,2 rem ; interligne 1,15 |
| Texte, formulaires, boutons | Instrument Sans | 1,0625 rem (17 px), interligne 1,55 ; étiquettes et boutons en 600 |
| Aide sous un champ | Instrument Sans | 0,92 rem, gris `#4A5A5C` |

Les deux polices sont sous licence SIL Open Font License, au format WOFF2, et hébergées sur le serveur, sans appel à Google Fonts. Pas de capitales décoratives, pas de mot isolé en couleur dans un titre.

## Composants

**Boutons** : en pilule (rayon 999 px), texte 600.
- Principal : fond canal, texte blanc, canal foncé au survol. Exemples : « Envoyer mon inscription », « Se connecter ».
- Clair : fond blanc, bordure et texte canal, fond pierre au survol. Exemples : « Modifier », « Se déconnecter », « Aller à l'espace jury ».
- Doré : fond croûte, texte encre, beurre au survol. Réservé au bouton « S'inscrire » du bandeau.
- Danger : fond cerise, plus foncé au survol. Exemple : « Supprimer ».
- Petit : 0,95 rem, pour les tableaux et les en-têtes.
- Un bouton dit exactement ce qu'il fait, par exemple « Envoyer le rappel aux 4 inscrits » plutôt que « Valider ».

**Champs** : bordure de 2 px `#5E7173` (5,1:1), rayon 6 px, fond blanc. Au survol, la bordure passe au canal ; au focus, un contour croûte de 3 px. Chaque champ a :
1. une étiquette en gras, avec un astérisque cerise s'il est obligatoire (masqué pour les lecteurs d'écran, qui annoncent déjà « obligatoire ») ;
2. une aide facultative en gris ;
3. un message d'erreur en cerise sous le champ, relié par `aria-describedby`.

**Bandeau** : collant en haut de l'écran, fond canal, liens blancs en 600, lien « Espace organisation » plus discret (400, gris clair, séparé par un filet) et bouton doré « S'inscrire » (fond croûte, texte encre, 6,8:1). Sous 760 px, seuls le nom et le bouton restent.

**Questions fréquentes** : éléments `details` dépliables, séparés par un filet gris, avec un triangle or lisible. Aucun JavaScript.

**Messages** : bandeau avec une bordure gauche de 5 px, vert pour un succès, cerise pour une erreur.

**Fiches du jury** : fond blanc, rayon 8 px, bordure gauche de 6 px, grise à noter, verte une fois notée.

**Fèves** : ovales inclinés de -20°, contour beurre ; une fève remplie de croûte correspond à une place prise.

## Mise en page

- Largeur de lecture : 38 rem au plus pour les textes longs.
- Marges latérales fluides : de 1 à 3 rem selon l'écran.
- Mobile d'abord : les grilles passent sur une colonne en dessous de 860 px, avec un second palier à 520 px.
- Alignement à gauche, jamais de texte justifié.

## Mouvement

Une seule animation : au chargement, la galette « sort du four » (elle glisse et pivote en un peu plus d'une seconde). Elle est désactivée si l'utilisateur a demandé à réduire les animations (`prefers-reduced-motion`).

## E-mails

Gabarit HTML simple, sur une colonne de 560 px : un liseré croûte de 6 px en haut, le nom « Le Four du Canal » en serif, le texte en police système et l'essentiel en gras (date, numéro de candidat). Le ton est chaleureux et direct, en vouvoiement.

## Accessibilité et sobriété

- Contrastes d'au moins 4,5:1, focus toujours visible, lien « Aller au contenu ».
- Aucune image photographique, aucun traceur, une seule ligne de JavaScript.
- Cible de poids : moins de 100 Ko pour une page (actuellement environ 65 Ko).
