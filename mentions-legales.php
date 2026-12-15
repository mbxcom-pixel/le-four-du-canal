<?php
require __DIR__ . '/lib.php';
$ed = (cfg('editeur') ?? []) + [
    'nom' => 'Marie-Béatrix Fontaine',
    'activite' => 'MBx Com, agence de communication',
    'statut' => 'Entreprise individuelle (EI)',
    'siret' => '880 234 604 00010',
    'adresse' => '3 rue du Puits de Bas, 56220 Malansac',
];
entete('Mentions légales · Le Four du Canal', 'page-publique');
bandeau_public();
?>
<main id="contenu" class="legal">
  <h1>Mentions légales</h1>
  <p class="avertissement">Ce site est une démonstration réalisée dans le cadre d'une formation (UNCODE SCHOOL). La pâtisserie Le Four du Canal et son concours sont fictifs. Les inscriptions éventuelles sont traitées comme des données réelles et protégées en conséquence.</p>

  <h2>Éditeur du site</h2>
  <p>
    <?= e($ed['nom'] ?? 'Marie-Béatrix Fontaine') ?>, <?= e($ed['activite'] ?? 'MBx Com, agence de communication') ?><br>
    <?php if (!empty($ed['statut'])): ?><?= e($ed['statut']) ?><br><?php endif; ?>
    <?php if (!empty($ed['siret'])): ?>SIRET : <?= e($ed['siret']) ?><br><?php endif; ?>
    <?php if (!empty($ed['adresse'])): ?>Adresse : <?= e($ed['adresse']) ?><br><?php endif; ?>
    Contact : <?= e(cfg('mail')['reply_to']) ?><br>
    Directrice de la publication : <?= e($ed['nom'] ?? 'Marie-Béatrix Fontaine') ?>
  </p>

  <h2>Hébergement</h2>
  <p>O2Switch, SARL au capital de 100 000 €, RCS Clermont-Ferrand 510 909 807, 222 boulevard Gustave Flaubert, 63000 Clermont-Ferrand, France. Les données sont hébergées en France.</p>

  <h2>Envoi des e-mails</h2>
  <p>Les e-mails de confirmation et de rappel sont envoyés par l'intermédiaire de Brevo SAS (RCS Paris 498 019 298, 9-17 rue Salneuve, 75017 Paris, France), données hébergées dans l’Union européenne.</p>

  <h2>Propriété intellectuelle</h2>
  <p>Les textes, l'illustration de la galette et la mise en page ont été créés pour ce site. Les polices Young Serif et Instrument Sans sont distribuées sous licence SIL Open Font License et hébergées sur ce serveur.</p>

  <h2>Cookies</h2>
  <p>Le site n'utilise ni cookie publicitaire ni mesure d'audience. Un seul cookie technique, dit « de session », est déposé : il protège le formulaire contre les envois frauduleux et maintient la connexion aux espaces organisation et jury. Il est strictement nécessaire au fonctionnement du site, ne nécessite donc pas de consentement, et s'efface à la fermeture du navigateur.</p>

  <h2>Données personnelles</h2>
  <p>Voir la page <a href="confidentialite.php">Données personnelles</a>.</p>
</main>
<?php pied_public(); pied();
