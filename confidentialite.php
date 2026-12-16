<?php
require __DIR__ . '/lib.php';
$k = cfg('concours');
$contact = cfg('mail')['reply_to'];
entete('Données personnelles · Le Four du Canal', 'page-publique');
bandeau_public();
?>
<main id="contenu" class="legal">
  <h1>Vos données personnelles</h1>
  <p><em>Dernière mise à jour : 16 décembre 2026</em></p>
  <p>Cette page explique quelles données le concours collecte, pourquoi, combien de temps elles sont gardées, à qui elles sont transmises et comment exercer vos droits, conformément au Règlement général sur la protection des données (RGPD) et à la loi Informatique et Libertés.</p>

  <h2>1. Qui est responsable de vos données ?</h2>
  <p>L'organisatrice du concours, Le Four du Canal (pâtisserie fictive, voir les <a href="mentions-legales.php">mentions légales</a>). Pour cette démonstration, le site est édité par MBx Com, entreprise individuelle de Marie-Béatrix Fontaine, qui traite les demandes à l'adresse <?= e($contact) ?>. Aucun délégué à la protection des données n'est désigné, ce qui n'est pas obligatoire ici.</p>

  <h2>2. Quelles données, pour quoi faire, et combien de temps ?</h2>
  <table>
    <thead><tr><th scope="col">Donnée</th><th scope="col">Pourquoi</th></tr></thead>
    <tbody>
      <tr><td>Prénom et nom</td><td>Identifier le candidat le jour du concours</td></tr>
      <tr><td>Adresse e-mail</td><td>Envoyer la confirmation d'inscription et le rappel la veille</td></tr>
      <tr><td>Téléphone</td><td>Joindre le candidat le jour du concours en cas d'imprévu</td></tr>
      <tr><td>Nom, description et allergènes de la création</td><td>Présenter la galette au jury et protéger les jurés allergiques</td></tr>
      <tr><td>Notes du jury</td><td>Établir le classement</td></tr>
      <tr><td>Pour les 3 lauréats : prénom, initiale du nom et nom de la création</td><td>Annoncer les résultats sur la page du concours, sans aucune note ni coordonnée</td></tr>
      <tr><td>Accord pour être photographié(e), facultatif</td><td>Savoir si nous pouvons vous photographier pendant le concours et publier ces photos sur le site et les réseaux sociaux du Four du Canal</td></tr>
      <tr><td>Accord pour recevoir la lettre d'information, facultatif</td><td>Vous informer des prochains événements et concours, des nouveautés en boutique et des dernières créations du chef</td></tr>
    </tbody>
  </table>
  <p><strong>Base légale :</strong> votre consentement, donné en cochant la case du formulaire, et l'exécution du règlement du concours auquel vous vous inscrivez. Le droit à l'image repose sur un consentement distinct et facultatif : refuser ne change rien à votre inscription, et vous pouvez le retirer à tout moment. Les photos déjà publiées sont alors retirées. La lettre d'information repose, elle aussi, sur un consentement distinct et facultatif : chaque lettre contient un lien de désinscription en un clic.</p>
  <p><strong>Durée :</strong> toutes ces données sont supprimées <?= e($k['conservation']) ?>, soit au plus tard le 9 avril 2027. Le podium publié (prénom, initiale du nom, nom de la création) reste affiché jusqu'au concours suivant ; un lauréat peut demander à tout moment d'en être retiré. Autre exception : si vous avez demandé la lettre d'information, vos prénom, nom et e-mail sont gardés pour l'envoyer, jusqu'à votre désinscription ou 3 ans sans aucun contact avec nous. Les journaux techniques du serveur (adresse IP, pages consultées) sont gardés par l'hébergeur pour la sécurité du site, 12 mois au plus.</p>
  <p>Seules les données utiles sont demandées. Les champs obligatoires sont signalés par un astérisque ; les allergènes sont facultatifs.</p>

  <h2>3. Qui reçoit vos données ?</h2>
  <ul>
    <li>L'organisatrice : toutes les données, depuis un espace protégé par mot de passe.</li>
    <li>Le jury : uniquement votre numéro, votre prénom et la description de votre création. Il ne voit ni votre e-mail ni votre téléphone.</li>
    <li>Les sous-traitants techniques : O2Switch (hébergement, serveurs en France) et Brevo (envoi des e-mails, société française, données hébergées dans l'Union européenne).</li>
  </ul>
  <p>Vos données ne sont jamais vendues, louées ni utilisées à d'autres fins.</p>

  <h2>4. Vos données quittent-elles l'Union européenne ?</h2>
  <p>Non. Le site et l'envoi des e-mails restent en France et dans l'Union européenne.</p>

  <h2>5. Cookies</h2>
  <p>Un seul cookie technique, dit « de session », est déposé : il protège le formulaire contre les envois frauduleux et maintient la connexion aux espaces organisation et jury. Il est indispensable, ne demande donc pas votre accord, et s'efface à la fermeture du navigateur. Pas de mesure d'audience, pas de publicité, pas de profilage : c'est pourquoi ce site n'affiche pas de bandeau cookies.</p>

  <h2>6. Vos droits</h2>
  <p>Vous pouvez consulter vos données, les faire corriger ou supprimer, en limiter l'utilisation ou vous y opposer, les récupérer dans un format lisible, et retirer votre consentement, ce qui annule votre inscription : le plus simple est d'utiliser le lien « Annulez votre inscription » de votre e-mail de confirmation. Sinon, écrivez à <?= e($contact) ?> : réponse sous un mois au plus. Une pièce d'identité ne sera demandée qu'en cas de doute raisonnable.</p>
  <p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la CNIL : cnil.fr/fr/plaintes, ou CNIL, 3 place de Fontenoy, TSA 80715, 75334 Paris Cedex 07.</p>

  <h2>7. Sécurité</h2>
  <p>Le site est servi en HTTPS. Les espaces organisation et jury sont protégés par deux mots de passe distincts, les formulaires sont protégés contre les envois frauduleux, et les fichiers de données sont inaccessibles depuis Internet.</p>

  <h2>8. Mineurs</h2>
  <p>Le concours est réservé aux personnes majeures : l'inscription demande de confirmer avoir 18 ans ou plus.</p>

  <h2>9. Modifications de cette page</h2>
  <p>Cette page peut évoluer, par exemple si un nouvel outil est ajouté au site. La date de dernière mise à jour figure en haut.</p>
</main>
<?php pied_public(); pied();
