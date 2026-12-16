<?php
require __DIR__ . '/lib.php';

$k = cfg('concours');
$erreurs = [];
$v = ['prenom' => '', 'nom' => '', 'email' => '', 'telephone' => '', 'creation_nom' => '', 'creation_description' => '', 'allergenes' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    foreach ($v as $cle => $_) {
        $v[$cle] = trim((string) ($_POST[$cle] ?? ''));
    }
    // Champ piège invisible : rempli uniquement par les robots.
    if (($_POST['site'] ?? '') !== '') {
        header('Location: ?merci=1#inscription');
        exit;
    }
    if ($fermeture = raison_fermeture()) {
        $erreurs['general'] = $fermeture;
    }
    if ($v['prenom'] === '') $erreurs['prenom'] = 'Indiquez votre prénom.';
    if ($v['nom'] === '') $erreurs['nom'] = 'Indiquez votre nom.';
    if ($v['email'] === '') {
        $erreurs['email'] = 'Indiquez votre adresse e-mail : la confirmation y sera envoyée.';
    } elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Cette adresse e-mail n\'est pas valide. Exemple : prenom.nom@exemple.fr';
    }
    $chiffres = preg_replace('/\D/', '', $v['telephone']);
    if ($v['telephone'] === '') {
        $erreurs['telephone'] = 'Indiquez un numéro pour vous joindre le jour J.';
    } elseif (strlen($chiffres) < 10 || strlen($chiffres) > 13 || !preg_match('/^[0-9 +.\-()]+$/', $v['telephone'])) {
        $erreurs['telephone'] = 'Ce numéro n\'est pas valide. Exemple : 06 12 34 56 78';
    }
    if ($v['creation_nom'] === '') $erreurs['creation_nom'] = 'Donnez un nom à votre galette, même provisoire.';
    if ($v['creation_description'] === '') {
        $erreurs['creation_description'] = 'Décrivez votre galette en une ou deux phrases.';
    } elseif (mb_strlen($v['creation_description']) > 300) {
        $erreurs['creation_description'] = '300 caractères au maximum (vous en avez ' . mb_strlen($v['creation_description']) . ').';
    }
    if (empty($_POST['majeur'])) $erreurs['majeur'] = 'Le concours est réservé aux amateurs de 18 ans et plus.';
    if (empty($_POST['accord'])) $erreurs['accord'] = 'Cochez cette case pour valider votre inscription.';
    $photo = !empty($_POST['photo']) ? 1 : 0;
    $newsletter = !empty($_POST['newsletter']) ? 1 : 0;

    if (!$erreurs) {
        $pdo = db();
        $pdo->beginTransaction();
        $existe = $pdo->prepare('SELECT 1 FROM candidats WHERE lower(email) = lower(?)');
        $existe->execute([$v['email']]);
        if ($existe->fetchColumn()) {
            $erreurs['email'] = 'Cette adresse est déjà inscrite. Vérifiez votre boîte de réception, ou répondez à l\'e-mail de confirmation pour toute modification.';
            $pdo->rollBack();
        } elseif (places_restantes() === 0) {
            $erreurs['general'] = raison_fermeture();
            $pdo->rollBack();
        } else {
            $pdo->prepare('INSERT INTO candidats (prenom, nom, email, telephone, creation_nom, creation_description, allergenes, photo, newsletter, jeton, cree_le) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$v['prenom'], $v['nom'], $v['email'], $v['telephone'], $v['creation_nom'], $v['creation_description'], $v['allergenes'], $photo, $newsletter, $jeton = nouveau_jeton(), maintenant()]);
            $id = (int) $pdo->lastInsertId();
            $pdo->commit();
            [$sujet, $html] = email_confirmation(['id' => $id, 'jeton' => $jeton] + $v);
            envoyer_email($id, 'confirmation', $v['email'], $sujet, $html);
            $_SESSION['merci'] = ['prenom' => $v['prenom'], 'email' => $v['email'], 'id' => $id];
            header('Location: ?merci=1#inscription');
            exit;
        }
    }
}

$merci = isset($_GET['merci']) ? ($_SESSION['merci'] ?? null) : null;
$restantes = places_restantes();
$total = (int) $k['places'];
$fermeture = raison_fermeture();

function champ(string $nom, string $libelle, array $v, array $erreurs, string $type = 'text', string $extra = '', string $aide = ''): void
{
    $id = 'f-' . $nom;
    $err = $erreurs[$nom] ?? '';
    $decrit = trim(($aide ? "$id-aide " : '') . ($err ? "$id-err" : ''));
    echo '<div class="champ' . ($err ? ' champ--erreur' : '') . '">';
    $oblig = strpos($extra, 'required') !== false ? ' <span class="oblig" aria-hidden="true">*</span>' : '';
    echo '<label for="' . $id . '">' . e($libelle) . $oblig . '</label>';
    if ($aide) echo '<p class="aide" id="' . $id . '-aide">' . e($aide) . '</p>';
    $attrs = 'id="' . $id . '" name="' . $nom . '"' . ($decrit ? ' aria-describedby="' . $decrit . '"' : '') . ($err ? ' aria-invalid="true"' : '') . ' ' . $extra;
    if ($type === 'textarea') {
        echo '<textarea ' . $attrs . ' rows="3">' . e($v[$nom]) . '</textarea>';
    } else {
        echo '<input type="' . $type . '" ' . $attrs . ' value="' . e($v[$nom]) . '">';
    }
    if ($err) echo '<p class="erreur" id="' . $id . '-err">' . e($err) . '</p>';
    echo '</div>';
}

entete('Concours amateur : ' . $k['titre'] . ' · Le Four du Canal', 'page-publique');
?>
<?php bandeau_public(); ?>

<main id="contenu">
  <section class="ouverture">
    <div class="ouverture__texte">
      <h1>La galette des rois, revisitée par vous.</h1>
      <p class="chapo">Apportez votre galette, notre jury la goûte, et la meilleure repart avec les honneurs de la boutique.</p>
      <dl class="infos">
        <div><dt>Quand</dt><dd><?= e($k['date_texte']) ?></dd></div>
        <div><dt>Où</dt><dd><?= e($k['lieu']) ?></dd></div>
        <div><dt>Inscription</dt><dd>Gratuite, jusqu'au <?= e($k['cloture_texte']) ?></dd></div>
      </dl>
    </div>
    <div class="ouverture__galette" aria-hidden="true">
      <?php include __DIR__ . '/assets/galette.svg'; ?>
    </div>
  </section>

  <?php if (resultats_publies_le() && ($podium = podium_publie())): ?>
  <section class="resultats" id="resultats" aria-labelledby="titre-resultats">
    <h2 id="titre-resultats">Les résultats</h2>
    <p>Le jury a goûté, délibéré et noté. Bravo aux lauréats, et merci à tous les amateurs qui ont fait le déplacement !</p>
    <ol class="podium-public">
      <?php foreach ($podium as $p): ?>
        <li class="podium-public__place podium-public__place--<?= (int) $p['rang'] ?>">
          <span class="podium-public__rang"><?= $p['rang'] === 1 ? '1<sup>er</sup> prix' : (int) $p['rang'] . '<sup>e</sup> prix' ?></span>
          <strong class="podium-public__creation"><?= e($p['creation']) ?></strong>
          <span class="podium-public__nom">par <?= e($p['nom']) ?></span>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
  <?php endif; ?>

  <section class="places" aria-labelledby="titre-places">
    <h2 id="titre-places" class="places__titre">
      <?php if ($restantes > 0 && !inscriptions_closes_par_date()): ?>
        <?= $restantes ?> <?= $restantes > 1 ? 'places restantes' : 'place restante' ?> sur <?= $total ?>
      <?php else: ?>
        Inscriptions closes
      <?php endif; ?>
    </h2>
    <ul class="feves" aria-hidden="true">
      <?php for ($i = 0; $i < $total; $i++): ?>
        <li class="<?= $i < $total - $restantes ? 'prise' : '' ?>"></li>
      <?php endfor; ?>
    </ul>
    <p class="places__legende">Une fève par place. Les fèves dorées sont déjà prises.</p>
  </section>

  <section class="deroule" id="deroule" aria-labelledby="titre-deroule">
    <h2 id="titre-deroule">Comment ça se passe</h2>
    <ol class="etapes">
      <li><h3>Vous vous inscrivez</h3><p>Le formulaire ci-dessous prend deux minutes. Un e-mail confirme votre place et votre numéro.</p></li>
      <li><h3>Vous préparez chez vous</h3><p>Une galette entière, revisitée à votre façon : frangipane, pomme, chocolat, ou tout autre chose.</p></li>
      <li><h3>Vous l'apportez le <?= e(explode(',', $k['date_texte'])[0]) ?></h3><p>Rendez-vous à la boutique à 13 h 45. Un rappel vous est envoyé la veille.</p></li>
      <li><h3>Le jury goûte et note</h3><p>Trois jurés, quatre critères. Le classement est annoncé sur place, le jour même, puis le podium est publié sur cette page.</p></li>
    </ol>
  </section>

  <section class="jury" id="jury" aria-labelledby="titre-jury">
    <h2 id="titre-jury">Ce que le jury regarde</h2>
    <p>Chaque juré note sur 10. Le goût compte double : c'est une pâtisserie, pas une sculpture.</p>
    <table class="grille">
      <thead><tr><th scope="col">Critère</th><th scope="col">Poids</th></tr></thead>
      <tbody>
        <tr><td>Goût</td><td>× 2</td></tr>
        <tr><td>Aspect</td><td>× 1</td></tr>
        <tr><td>Créativité</td><td>× 1</td></tr>
        <tr><td>Respect du thème</td><td>× 1</td></tr>
      </tbody>
    </table>
    <p class="aide">Note finale sur 20 : la moyenne des trois jurés. En cas d'égalité, la meilleure note de goût l'emporte.</p>
  </section>

  <div class="zone-inscription">
  <section class="inscription" id="inscription" aria-labelledby="titre-inscription">
    <?php if ($merci): ?>
      <div class="merci" role="status" tabindex="-1" id="merci">
        <h2 id="titre-inscription">C'est noté, <?= e($merci['prenom']) ?> !</h2>
        <p>Votre inscription porte le numéro <strong><?= (int) $merci['id'] ?></strong>.</p>
        <p>Un e-mail de confirmation part vers <strong><?= e($merci['email']) ?></strong>. S'il n'arrive pas d'ici quelques minutes, regardez dans vos courriers indésirables.</p>
        <p><a href="./">Revenir à la page du concours</a></p>
      </div>
      <?php unset($_SESSION['merci']); ?>
    <?php elseif ($fermeture && empty($erreurs)): ?>
      <h2 id="titre-inscription">Inscription</h2>
      <p class="ferme"><?= e($fermeture) ?> Merci pour votre intérêt, et à l'année prochaine !</p>
    <?php else: ?>
      <h2 id="titre-inscription">Inscription</h2>
      <p>Les champs marqués d'un astérisque <span class="oblig" aria-hidden="true">*</span> sont obligatoires.</p>
      <?php if (!empty($erreurs)): ?>
        <div class="alerte" role="alert" tabindex="-1" id="alerte">
          <?php if (isset($erreurs['general'])): ?>
            <p><?= e($erreurs['general']) ?></p>
          <?php else: ?>
            <p>L'inscription n'est pas encore envoyée : <?= count($erreurs) ?> <?= count($erreurs) > 1 ? 'champs sont à corriger' : 'champ est à corriger' ?>, signalés en rouge.</p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <form method="post" action="#inscription" novalidate>
        <?= csrf_champ() ?>
        <div class="piege" aria-hidden="true"><label>Ne pas remplir <input type="text" name="site" tabindex="-1" autocomplete="off"></label></div>
        <fieldset>
          <legend>Vous</legend>
          <div class="duo">
            <?php champ('prenom', 'Prénom', $v, $erreurs, 'text', 'autocomplete="given-name" required maxlength="60"'); ?>
            <?php champ('nom', 'Nom', $v, $erreurs, 'text', 'autocomplete="family-name" required maxlength="60"'); ?>
          </div>
          <?php champ('email', 'Adresse e-mail', $v, $erreurs, 'email', 'autocomplete="email" required maxlength="120"', 'La confirmation et le rappel arrivent ici.'); ?>
          <?php champ('telephone', 'Téléphone', $v, $erreurs, 'tel', 'autocomplete="tel" required maxlength="20"', 'Seulement pour vous joindre le jour du concours.'); ?>
        </fieldset>
        <fieldset>
          <legend>Votre galette</legend>
          <?php champ('creation_nom', 'Nom de votre création', $v, $erreurs, 'text', 'required maxlength="80"', 'Par exemple : « La pistache du dimanche ».'); ?>
          <?php champ('creation_description', 'En deux phrases', $v, $erreurs, 'textarea', 'required maxlength="300"', 'Ce qui la rend différente. 300 caractères au maximum.'); ?>
          <?php champ('allergenes', 'Allergènes', $v, $erreurs, 'text', 'maxlength="120"', 'Fruits à coque, lait, œufs… Le jury en tient compte.'); ?>
        </fieldset>
        <fieldset class="cases">
          <legend>Accords</legend>
          <div class="case<?= isset($erreurs['majeur']) ? ' champ--erreur' : '' ?>">
            <input type="checkbox" id="f-majeur" name="majeur" value="1" <?= !empty($_POST['majeur']) ? 'checked' : '' ?> <?= isset($erreurs['majeur']) ? 'aria-invalid="true" aria-describedby="f-majeur-err"' : '' ?>>
            <label for="f-majeur">J'ai 18 ans ou plus et je ne suis pas pâtissier professionnel. <span class="oblig" aria-hidden="true">*</span></label>
            <?php if (isset($erreurs['majeur'])): ?><p class="erreur" id="f-majeur-err"><?= e($erreurs['majeur']) ?></p><?php endif; ?>
          </div>
          <div class="case<?= isset($erreurs['accord']) ? ' champ--erreur' : '' ?>">
            <input type="checkbox" id="f-accord" name="accord" value="1" <?= !empty($_POST['accord']) ? 'checked' : '' ?> <?= isset($erreurs['accord']) ? 'aria-invalid="true" aria-describedby="f-accord-err"' : '' ?>>
            <label for="f-accord">J'accepte le règlement du concours et que mes coordonnées servent uniquement à l'organisation du concours (<a href="confidentialite.php">détails sur vos données</a>). <span class="oblig" aria-hidden="true">*</span></label>
            <?php if (isset($erreurs['accord'])): ?><p class="erreur" id="f-accord-err"><?= e($erreurs['accord']) ?></p><?php endif; ?>
          </div>
          <div class="case">
            <input type="checkbox" id="f-photo" name="photo" value="1" aria-describedby="f-photo-aide" <?= !empty($_POST['photo']) ? 'checked' : '' ?>>
            <label for="f-photo">J'accepte d'être photographié(e) pendant le concours, et que ces photos soient publiées sur le site et les réseaux sociaux du Four du Canal (facultatif).</label>
            <p class="aide" id="f-photo-aide">Sans votre accord, nous veillons à ne pas vous photographier. Vous pouvez changer d'avis à tout moment.</p>
          </div>
          <div class="case">
            <input type="checkbox" id="f-newsletter" name="newsletter" value="1" aria-describedby="f-newsletter-aide" <?= !empty($_POST['newsletter']) ? 'checked' : '' ?>>
            <label for="f-newsletter">Je souhaite recevoir la lettre d'information du Four du Canal : prochains événements et concours, nouveautés en boutique, dernières créations du chef (facultatif).</label>
            <p class="aide" id="f-newsletter-aide">Sans rapport avec votre inscription au concours. Désinscription possible à tout moment, en un clic depuis chaque lettre.</p>
          </div>
        </fieldset>
        <button type="submit" class="bouton">Envoyer mon inscription</button>
      </form>
    <?php endif; ?>
  </section>
  <aside class="reglement" id="reglement" aria-labelledby="titre-reglement">
    <h2 id="titre-reglement">Règlement en bref</h2>
    <ul>
      <li>Concours gratuit, ouvert aux amateurs de 18 ans et plus. <?= $total ?> places, une inscription par personne.</li>
      <li>Une galette entière par candidat, faite maison, à apporter le jour du concours.</li>
      <li>Les décisions du jury sont sans appel.</li>
      <li>Vos données (nom, e-mail, téléphone) servent uniquement à organiser le concours. Elles sont supprimées <?= e($k['conservation']) ?>. Pour les consulter ou les faire supprimer plus tôt, écrivez à <?= e(cfg('mail')['reply_to']) ?>. <a href="confidentialite.php">En savoir plus</a>.</li>
    </ul>
  </aside>
  </div>

  <section class="questions" id="questions" aria-labelledby="titre-questions">
    <h2 id="titre-questions">Questions fréquentes</h2>
    <details>
      <summary>Qui peut participer ?</summary>
      <p>Toute personne de 18 ans ou plus qui pâtisse pour le plaisir. Les pâtissiers professionnels, en activité ou en formation, ne peuvent pas concourir.</p>
    </details>
    <details>
      <summary>Faut-il suivre une recette imposée ?</summary>
      <p>Non. Seul le thème compte : une galette des rois, revisitée à votre façon. Frangipane, fruits, chocolat, sans amande… tout est permis, tant que le jury reconnaît une galette.</p>
    </details>
    <details>
      <summary>Que dois-je apporter le jour J ?</summary>
      <p>Votre galette entière, faite maison, sur un plat ou dans une boîte. Arrivez 15 minutes avant le début pour la déposer.</p>
    </details>
    <details>
      <summary>Comment ma galette est-elle notée ?</summary>
      <p>Trois jurés notent le goût, l'aspect, la créativité et le respect du thème, chacun sur 10. Le goût compte double. Le détail est dans la partie <a href="#jury">Ce que le jury regarde</a>.</p>
    </details>
    <details>
      <summary>Qu'est-ce qu'on gagne ?</summary>
      <p>Les lots seront annoncés avant le concours, sur cette page et par e-mail aux inscrits.</p>
    </details>
    <details>
      <summary>Je ne peux plus venir, que faire ?</summary>
      <p>Répondez simplement à votre e-mail de confirmation. Votre inscription est annulée et la place revient à quelqu'un d'autre.</p>
    </details>
    <details>
      <summary>Ma galette contient des allergènes, est-ce un problème ?</summary>
      <p>Non, indiquez-les dans le formulaire. Le jury en tient compte, et un juré allergique ne goûtera pas votre création.</p>
    </details>
    <details>
      <summary>Serai-je photographié(e) ?</summary>
      <p>Seulement si vous avez coché la case prévue à l'inscription. Sinon, nous veillons à ne pas vous photographier. Vous pouvez changer d'avis à tout moment en écrivant à <?= e(cfg('mail')['reply_to']) ?>.</p>
    </details>
    <details>
      <summary>Que deviennent mes données ?</summary>
      <p>Elles servent uniquement à organiser le concours et sont supprimées <?= e($k['conservation']) ?>. Tous les détails sont sur la page <a href="confidentialite.php">Données personnelles</a>.</p>
    </details>
  </section>

</main>

<?php pied_public(); ?>
<script>
  // Place le focus sur le message de retour après l'envoi (lecteurs d'écran, mobile).
  (function () { var el = document.getElementById('merci') || document.getElementById('alerte'); if (el) el.focus(); })();
</script>
<?php pied();
