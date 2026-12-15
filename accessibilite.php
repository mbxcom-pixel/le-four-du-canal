<?php
require __DIR__ . '/lib.php';
entete('Accessibilité et sobriété · Le Four du Canal', 'page-publique');
bandeau_public();
?>
<main id="contenu" class="legal">
  <h1>Accessibilité et sobriété</h1>
  <p class="avertissement">Cette page présente une auto-évaluation faite par l'équipe du site le 15 décembre 2026. Ce n'est pas un audit officiel RGAA : aucune déclaration de conformité n'est revendiquée.</p>

  <h2>Accessibilité</h2>
  <p>Le site vise les critères du RGAA 4.1 (référentiel français, aligné sur les WCAG 2.1 niveau AA). Ce qui a été mis en place et vérifié :</p>
  <ul>
    <li>Un lien « Aller au contenu » en tout début de page, visible au clavier.</li>
    <li>Une structure claire : un seul titre principal par page, titres hiérarchisés, zones d'en-tête, de contenu et de pied de page identifiées.</li>
    <li>Le formulaire d'inscription : chaque champ a une étiquette, les champs obligatoires sont signalés par un astérisque expliqué en tête de formulaire, les erreurs sont écrites en clair sous le champ concerné et reliées à celui-ci pour les lecteurs d'écran.</li>
    <li>Les contrastes de texte atteignent au moins 4,5:1 (les chiffres dorés et les bordures de champs ont été foncés après vérification).</li>
    <li>Navigation possible entièrement au clavier, avec un contour de focus visible.</li>
    <li>L'illustration décorative est ignorée par les lecteurs d'écran ; l'animation s'arrête si votre système demande de réduire les animations.</li>
    <li>La page reste lisible avec un zoom à 200 % et sur mobile, sans défilement horizontal.</li>
    <li>La langue de la page est déclarée (français).</li>
  </ul>
  <p>Limites connues : pas de test complet avec un lecteur d'écran sur tous les navigateurs ; les espaces organisation et jury ont été moins testés que la page publique.</p>
  <p>Un problème pour utiliser le site ? Écrivez à <a href="mailto:<?= e(cfg('mail')['reply_to']) ?>"><?= e(cfg('mail')['reply_to']) ?></a> : nous vous inscrirons par un autre moyen.</p>

  <h2>Sobriété numérique</h2>
  <p>Le site suit les principes du Référentiel général d'écoconception de services numériques (RGESN). Concrètement :</p>
  <ul>
    <li>Une page d'environ 65 Ko au total à la première visite, en 5 requêtes (moins de 25 Ko de texte une fois compressé).</li>
    <li>Aucune image photographique : l'illustration est un dessin vectoriel de quelques kilo-octets.</li>
    <li>Deux polices seulement, hébergées sur ce serveur au format compressé WOFF2, sans appel à Google ni à un autre service tiers.</li>
    <li>Aucun traceur, aucune mesure d'audience, aucune vidéo, aucun widget de réseau social.</li>
    <li>Aucune bibliothèque JavaScript : une seule ligne de script, qui place le focus sur le message de confirmation. Le site fonctionne aussi sans script.</li>
    <li>Compression des fichiers et mise en cache longue des polices et feuilles de style par le serveur.</li>
    <li>Seules les données utiles au concours sont demandées, et elles sont supprimées trois mois après.</li>
  </ul>
  <p>Estimation EcoIndex de la page d'accueil, calculée à partir de ses mesures (poids, requêtes, éléments de la page) : environ 87 sur 100, classe A.</p>
</main>
<?php pied_public(); pied();
