<?php
require __DIR__ . '/lib.php';

$k = cfg('concours');

/* ---------- Connexion ---------- */
if (($_POST['action'] ?? '') === 'connexion') {
    csrf_verifier();
    if (connecter('organisatrice', (string) ($_POST['mot_de_passe'] ?? ''))) {
        header('Location: admin.php');
        exit;
    }
    $erreur_connexion = 'Mot de passe incorrect.';
}
if (($_POST['action'] ?? '') === 'deconnexion') {
    csrf_verifier();
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (role() !== 'organisatrice') {
    entete('Espace organisation · Le Four du Canal', 'page-outil');
    ?>
    <main class="connexion">
      <p class="retour"><a href="./">Retour au site du concours</a></p>
      <h1>Espace organisation</h1>
      <p>Réservé à la gérante du Four du Canal.</p>
      <?php if (!empty($erreur_connexion)): ?><p class="flash flash--erreur" role="alert"><?= e($erreur_connexion) ?></p><?php endif; ?>
      <form method="post">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="connexion">
        <div class="champ">
          <label for="mdp">Mot de passe</label>
          <input type="password" id="mdp" name="mot_de_passe" autocomplete="current-password" required autofocus>
        </div>
        <button class="bouton" type="submit">Se connecter</button>
      </form>
      <div class="acces-jury">
        <p>Vous faites partie du jury ?</p>
        <a class="bouton bouton--clair" href="jury.php">Aller à l'espace jury</a>
      </div>
    </main>
    <?php
    pied();
    exit;
}

/* ---------- Actions (organisatrice connectée) ---------- */
$action = $_POST['action'] ?? '';
if ($action !== '') {
    csrf_verifier();
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'supprimer' && $id) {
        db()->prepare('DELETE FROM candidats WHERE id = ?')->execute([$id]);
        $_SESSION['flash'] = 'Inscription n° ' . $id . ' supprimée, avec ses notes. La place est de nouveau libre.';
        header('Location: admin.php');
        exit;
    }
    if ($action === 'modifier' && $id) {
        $champs = ['prenom', 'nom', 'email', 'telephone', 'creation_nom', 'creation_description', 'allergenes'];
        $val = [];
        foreach ($champs as $c) {
            $val[$c] = trim((string) ($_POST[$c] ?? ''));
        }
        $obligatoires = array_diff($champs, ['allergenes']);
        $manque = array_filter($obligatoires, fn($c) => $val[$c] === '');
        if ($manque || !filter_var($val['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_erreur'] = 'Modification non enregistrée : tous les champs sauf les allergènes sont obligatoires, et l\'e-mail doit être valide.';
            header('Location: admin.php?modifier=' . $id);
            exit;
        }
        $val['photo'] = !empty($_POST['photo']) ? 1 : 0;
        $val['newsletter'] = !empty($_POST['newsletter']) ? 1 : 0;
        try {
            db()->prepare('UPDATE candidats SET prenom=?, nom=?, email=?, telephone=?, creation_nom=?, creation_description=?, allergenes=?, photo=?, newsletter=? WHERE id=?')
                ->execute([...array_values($val), $id]);
            $_SESSION['flash'] = 'Inscription n° ' . $id . ' modifiée.';
            header('Location: admin.php');
        } catch (PDOException $ex) {
            $_SESSION['flash_erreur'] = 'Modification non enregistrée : cette adresse e-mail est déjà utilisée par une autre inscription.';
            header('Location: admin.php?modifier=' . $id);
        }
        exit;
    }
    if ($action === 'pointage' && $id) {
        $etat = $_POST['etat'] ?? '';
        $valeur = $etat === '1' ? 1 : ($etat === '0' ? 0 : null);
        db()->prepare('UPDATE candidats SET present = ? WHERE id = ?')->execute([$valeur, $id]);
        header('Location: admin.php#c' . $id);
        exit;
    }
    if ($action === 'publier' || $action === 'retirer') {
        publier_resultats($action === 'publier');
        $_SESSION['flash'] = $action === 'publier'
            ? 'Résultats publiés : le podium est visible sur la page du concours.'
            : 'Résultats retirés de la page du concours.';
        header('Location: admin.php?vue=classement');
        exit;
    }
    if ($action === 'rappel') {
        [$nb, $bilan] = envoyer_rappels();
        $txt = [];
        foreach ($bilan as $s => $n) {
            $txt[] = $n . ' : ' . $s;
        }
        $_SESSION['flash'] = $nb
            ? 'Rappel traité pour ' . $nb . ' inscrit(s). ' . implode(' ; ', $txt) . '.'
            : 'Aucun inscrit : aucun rappel envoyé.';
        header('Location: admin.php?vue=emails');
        exit;
    }
}

/* ---------- Export CSV (ouvrable dans Excel ou Google Sheets) ---------- */
if (($_GET['export'] ?? '') === 'csv') {
    $lignes = db()->query('SELECT * FROM candidats ORDER BY id')->fetchAll();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inscrits-four-du-canal-' . date('Y-m-d') . '.csv"');
    $sortie = fopen('php://output', 'w');
    fwrite($sortie, "\xEF\xBB\xBF");
    fputcsv($sortie, ['N°', 'Prénom', 'Nom', 'E-mail', 'Téléphone', 'Création', 'Description', 'Allergènes', 'Accord photo', 'Lettre d\'information', 'Présent', 'Inscrit le'], ';');
    foreach ($lignes as $c) {
        fputcsv($sortie, [$c['id'], $c['prenom'], $c['nom'], $c['email'], $c['telephone'], $c['creation_nom'], $c['creation_description'], $c['allergenes'],
            $c['photo'] ? 'oui' : 'non', $c['newsletter'] ? 'oui' : 'non', $c['present'] === null ? '' : ($c['present'] ? 'présent' : 'absent'), date('d/m/Y H:i', strtotime($c['cree_le']))], ';');
    }
    exit;
}

/* ---------- Affichage ---------- */
$vue = $_GET['vue'] ?? 'inscrits';
$flash = $_SESSION['flash'] ?? null;
$flash_erreur = $_SESSION['flash_erreur'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_erreur']);
$mode_mail = ['reel' => 'réel (fonction mail du serveur)', 'smtp' => 'réel (SMTP authentifié)'][cfg('mail')['mode']] ?? 'journal (aucun e-mail ne part)';

entete('Espace organisation · Le Four du Canal', 'page-outil');
?>
<header class="outil-entete">
  <a class="marque" href="admin.php">Le Four du Canal · organisation</a>
  <nav aria-label="Sections">
    <a href="admin.php" <?= $vue === 'inscrits' ? 'aria-current="page"' : '' ?>>Inscrits</a>
    <a href="admin.php?vue=classement" <?= $vue === 'classement' ? 'aria-current="page"' : '' ?>>Classement</a>
    <a href="admin.php?vue=emails" <?= $vue === 'emails' ? 'aria-current="page"' : '' ?>>E-mails</a>
    <a href="./">Page publique</a>
  </nav>
  <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="deconnexion"><button class="bouton bouton--clair bouton--petit" type="submit">Se déconnecter</button></form>
</header>
<main class="outil">
  <?php if ($flash): ?><p class="flash" role="status"><?= e($flash) ?></p><?php endif; ?>
  <?php if ($flash_erreur): ?><p class="flash flash--erreur" role="alert"><?= e($flash_erreur) ?></p><?php endif; ?>

<?php if (isset($_GET['modifier'])):
    $st = db()->prepare('SELECT * FROM candidats WHERE id = ?');
    $st->execute([(int) $_GET['modifier']]);
    $c = $st->fetch();
    if (!$c): ?>
      <p>Cette inscription n'existe plus. <a href="admin.php">Retour à la liste</a></p>
    <?php else: ?>
      <h1>Modifier l'inscription n° <?= (int) $c['id'] ?></h1>
      <form method="post" class="bloc" style="max-width:38rem">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="modifier">
        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
        <?php foreach (['prenom' => 'Prénom', 'nom' => 'Nom', 'email' => 'E-mail', 'telephone' => 'Téléphone', 'creation_nom' => 'Nom de la création', 'creation_description' => 'Description', 'allergenes' => 'Allergènes (facultatif)'] as $cle => $lib): ?>
          <div class="champ">
            <label for="m-<?= $cle ?>"><?= e($lib) ?></label>
            <?php if ($cle === 'creation_description'): ?>
              <textarea id="m-<?= $cle ?>" name="<?= $cle ?>" rows="3"><?= e($c[$cle]) ?></textarea>
            <?php else: ?>
              <input type="<?= $cle === 'email' ? 'email' : 'text' ?>" id="m-<?= $cle ?>" name="<?= $cle ?>" value="<?= e($c[$cle]) ?>">
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
        <div class="champ case">
          <input type="checkbox" id="m-photo" name="photo" value="1" <?= !empty($c['photo']) ? 'checked' : '' ?>>
          <label for="m-photo">Accepte d'être photographié(e) et que les photos soient publiées</label>
        </div>
        <div class="champ case">
          <input type="checkbox" id="m-newsletter" name="newsletter" value="1" <?= !empty($c['newsletter']) ? 'checked' : '' ?>>
          <label for="m-newsletter">Souhaite recevoir la lettre d'information</label>
        </div>
        <div class="actions">
          <button class="bouton" type="submit">Enregistrer les modifications</button>
          <a class="bouton bouton--clair" href="admin.php">Annuler</a>
        </div>
      </form>
    <?php endif; ?>

<?php elseif ($vue === 'classement'):
    $lignes = classement();
    $nb_jures = count(cfg('jures'));
    $complets = count(array_filter($lignes, fn($l) => $l['complet']));
    ?>
    <h1>Classement</h1>
    <p><?= $complets ?> candidat(s) sur <?= count($lignes) ?> noté(s) par les <?= $nb_jures ?> jurés. Les candidats incomplets apparaissent en bas, sans rang.</p>
    <p class="aide">Note de chaque juré sur 20 : (Goût × 2 + Aspect + Créativité + Thème) ÷ 5 × 2. Note finale : moyenne des jurés. Égalité : meilleure moyenne en goût.</p>
    <?php $publie = resultats_publies_le(); $classes = count(array_filter($lignes, fn($l) => $l['rang'] !== null)); ?>
    <div class="publication sans-impression">
      <?php if ($publie): ?>
        <p><strong class="statut-ok">Résultats en ligne</strong> depuis le <?= e(date('d/m/Y à H:i', strtotime($publie))) ?>. <a href="./#resultats">Voir le podium sur le site</a></p>
        <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="retirer"><button class="bouton bouton--clair bouton--petit" type="submit">Retirer les résultats du site</button></form>
      <?php else: ?>
        <p><strong>Les résultats ne sont pas encore visibles sur le site.</strong> Une fois publiés, la page du concours affiche le podium : les 3 premiers, avec leur prénom, l'initiale de leur nom et le nom de leur création. Aucune note n'est affichée. Le podium est figé au moment de la publication : si vous corrigez une note ensuite, retirez puis republiez.</p>
        <?php if ($classes < count($lignes)): ?><p class="aide"><?= count($lignes) - $classes ?> candidat(s) pas encore noté(s) par tous les jurés : vérifiez avant de publier.</p><?php endif; ?>
        <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="publier"><button class="bouton bouton--petit" type="submit" <?= $classes ? '' : 'disabled' ?>>Publier les résultats sur le site</button></form>
      <?php endif; ?>
    </div>
    <p class="sans-impression"><button class="bouton bouton--clair bouton--petit" type="button" onclick="window.print()">Imprimer le classement</button></p>
    <p class="seulement-impression">Classement imprimé le <?= e(date('d/m/Y à H:i')) ?>.</p>
    <div class="tableau-defile">
      <table class="tableau">
        <thead><tr><th>Rang</th><th>N°</th><th>Candidat</th><th>Création</th><th class="num">Notes reçues</th><th class="num">Moyenne goût /10</th><th class="num">Note finale /20</th></tr></thead>
        <tbody>
        <?php if (!$lignes): ?><tr><td colspan="10">Aucun inscrit pour l'instant.</td></tr><?php endif; ?>
        <?php foreach ($lignes as $l): ?>
          <tr class="<?= $l['rang'] && $l['rang'] <= 3 ? 'podium' : '' ?>">
            <td><?= $l['rang'] ?? '–' ?></td>
            <td><?= (int) $l['id'] ?></td>
            <td><?= e($l['prenom'] . ' ' . $l['nom']) ?></td>
            <td><?= e($l['creation_nom']) ?></td>
            <td class="num <?= $l['complet'] ? 'statut-ok' : 'statut-attente' ?>"><?= $l['nb_notes'] ?> / <?= $nb_jures ?></td>
            <td class="num"><?= $l['gout'] !== null ? number_format($l['gout'], 2, ',', ' ') : '–' ?></td>
            <td class="num"><strong><?= $l['score'] !== null ? number_format($l['score'], 2, ',', ' ') : '–' ?></strong></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

<?php elseif ($vue === 'emails'):
    $emails = db()->query('SELECT * FROM emails ORDER BY id DESC LIMIT 200')->fetchAll();
    $dernier_rappel = db()->query("SELECT MAX(cree_le) FROM emails WHERE type = 'rappel'")->fetchColumn();
    ?>
    <h1>E-mails</h1>
    <p>Mode d'envoi actuel : <strong><?= e($mode_mail) ?></strong>.</p>
    <div class="bloc">
      <h2>Rappel la veille du concours</h2>
      <p>Envoie à chaque inscrit un rappel avec la date, l'heure, le lieu et son numéro. À faire le <?= e(date('d/m/Y', strtotime($k['date_iso'] . ' -1 day'))) ?>.</p>
      <p><strong>Envoi automatique :</strong> le rappel part tout seul le <?= e(date('d/m/Y', strtotime($k['date_iso'] . ' -1 day'))) ?> à 18 h, sauf s'il a déjà été envoyé ce jour-là avec le bouton ci-dessous.</p>
      <?php if ($dernier_rappel): ?><p class="statut-attente">Déjà envoyé le <?= e(date('d/m/Y à H:i', strtotime($dernier_rappel))) ?>. Un nouvel envoi enverra un second rappel à tout le monde.</p><?php endif; ?>
      <form method="post" onsubmit="return confirm('Envoyer le rappel aux <?= nb_inscrits() ?> inscrit(s) ?');">
        <?= csrf_champ() ?><input type="hidden" name="action" value="rappel">
        <button class="bouton" type="submit" <?= nb_inscrits() ? '' : 'disabled' ?>>Envoyer le rappel aux <?= nb_inscrits() ?> inscrit(s)</button>
      </form>
    </div>
    <h2>Journal des envois</h2>
    <div class="tableau-defile">
      <table class="tableau">
        <thead><tr><th>Date</th><th>Type</th><th>Destinataire</th><th>Objet</th><th>Statut</th></tr></thead>
        <tbody>
        <?php if (!$emails): ?><tr><td colspan="5">Aucun e-mail pour l'instant. La confirmation part à chaque inscription.</td></tr><?php endif; ?>
        <?php foreach ($emails as $m): ?>
          <tr>
            <td><?= e(date('d/m H:i', strtotime($m['cree_le']))) ?></td>
            <td><?= e($m['type']) ?></td>
            <td><?= e($m['destinataire']) ?></td>
            <td><?= e($m['sujet']) ?></td>
            <td><?= e($m['statut']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

<?php else:
    $candidats = db()->query('SELECT c.*, (SELECT COUNT(*) FROM notes n WHERE n.candidat_id = c.id) AS nb_notes FROM candidats c ORDER BY c.id')->fetchAll();
    ?>
    <h1>Inscrits</h1>
    <div class="compteurs">
      <p><strong><?= count($candidats) ?> / <?= (int) $k['places'] ?></strong>inscrits</p>
      <p><strong><?= places_restantes() ?></strong>places restantes</p>
      <p><strong><?= inscriptions_closes_par_date() ? 'Closes' : 'Ouvertes' ?></strong>inscriptions, jusqu'au <?= e($k['cloture_texte']) ?></p>
      <p><strong><?= count(array_filter($candidats, fn($c) => $c['present'] !== null && (int) $c['present'] === 1)) ?></strong>présents le jour J</p>
    </div>
    <p><a class="bouton bouton--clair bouton--petit" href="admin.php?export=csv">Télécharger la liste (CSV, pour Excel)</a></p>
    <div class="tableau-defile">
      <table class="tableau">
        <thead><tr><th>N°</th><th>Candidat</th><th>Contact</th><th>Création</th><th>Allergènes</th><th>Photo</th><th>Lettre</th><th>Jour J</th><th class="num">Notes</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$candidats): ?><tr><td colspan="9">Aucun inscrit pour l'instant. Partagez le lien de la page du concours pour lancer les inscriptions.</td></tr><?php endif; ?>
        <?php foreach ($candidats as $c): ?>
          <tr id="c<?= (int) $c['id'] ?>">
            <td><?= (int) $c['id'] ?></td>
            <td><?= e($c['prenom'] . ' ' . $c['nom']) ?><br><span class="aide">inscrit le <?= e(date('d/m à H:i', strtotime($c['cree_le']))) ?></span></td>
            <td><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a><br><?= e($c['telephone']) ?></td>
            <td><strong><?= e($c['creation_nom']) ?></strong><br><?= e($c['creation_description']) ?></td>
            <td><?= e($c['allergenes'] ?: '–') ?></td>
            <td><?= !empty($c['photo']) ? 'Oui' : '<strong>Non</strong>' ?></td>
            <td><?= !empty($c['newsletter']) ? 'Oui' : 'Non' ?></td>
            <td>
              <form method="post" class="pointage">
                <?= csrf_champ() ?><input type="hidden" name="action" value="pointage"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                <?php if ($c['present'] === null): ?>
                  <button class="bouton bouton--clair bouton--petit" name="etat" value="1" aria-label="<?= e($c['prenom']) ?> est présent">Présent</button>
                  <button class="bouton bouton--clair bouton--petit" name="etat" value="0" aria-label="<?= e($c['prenom']) ?> est absent">Absent</button>
                <?php else: ?>
                  <span class="<?= (int) $c['present'] === 1 ? 'statut-ok' : 'statut-attente' ?>"><?= (int) $c['present'] === 1 ? 'Présent' : 'Absent' ?></span>
                  <button class="lien-bouton" name="etat" value="">annuler</button>
                <?php endif; ?>
              </form>
            </td>
            <td class="num"><?= (int) $c['nb_notes'] ?> / <?= count(cfg('jures')) ?></td>
            <td>
              <div class="actions">
                <a class="bouton bouton--clair bouton--petit" href="admin.php?modifier=<?= (int) $c['id'] ?>">Modifier</a>
                <form method="post" onsubmit="return confirm('Supprimer l\'inscription de <?= e(addslashes($c['prenom'] . ' ' . $c['nom'])) ?> et ses notes ?');">
                  <?= csrf_champ() ?><input type="hidden" name="action" value="supprimer"><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                  <button class="bouton bouton--danger bouton--petit" type="submit">Supprimer</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php endif; ?>
</main>
<?php pied();
