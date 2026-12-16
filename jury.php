<?php
require __DIR__ . '/lib.php';

$jures = cfg('jures');

/* ---------- Connexion du jury ---------- */
if (($_POST['action'] ?? '') === 'connexion') {
    csrf_verifier();
    $jure = (int) ($_POST['jure'] ?? 0);
    if (!isset($jures[$jure])) {
        $erreur_connexion = 'Choisissez qui vous êtes dans la liste.';
    } elseif (connecter('jury', (string) ($_POST['mot_de_passe'] ?? ''))) {
        $_SESSION['jure'] = $jure;
        header('Location: jury.php');
        exit;
    } else {
        $erreur_connexion = 'Mot de passe incorrect.';
    }
}
if (($_POST['action'] ?? '') === 'deconnexion') {
    csrf_verifier();
    session_destroy();
    header('Location: jury.php');
    exit;
}

if (role() !== 'jury' || empty($_SESSION['jure'])) {
    entete('Espace jury · Le Four du Canal', 'page-outil');
    ?>
    <main class="connexion">
      <p class="retour"><a href="./">Retour au site du concours</a></p>
      <h1>Espace jury</h1>
      <p>Saisissez vos notes ici pendant la dégustation.</p>
      <?php if (!empty($erreur_connexion)): ?><p class="flash flash--erreur" role="alert"><?= e($erreur_connexion) ?></p><?php endif; ?>
      <form method="post">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="connexion">
        <div class="champ">
          <label for="jure">Vous êtes</label>
          <select id="jure" name="jure" required>
            <option value="">Choisir…</option>
            <?php foreach ($jures as $n => $nom): ?><option value="<?= $n ?>"><?= e($nom) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="champ">
          <label for="mdp">Mot de passe du jury</label>
          <input type="password" id="mdp" name="mot_de_passe" autocomplete="current-password" required>
        </div>
        <button class="bouton" type="submit">Accéder aux fiches</button>
      </form>
    </main>
    <?php
    pied();
    exit;
}

$jure = (int) $_SESSION['jure'];

/* ---------- Enregistrement d'une note ---------- */
if (($_POST['action'] ?? '') === 'noter') {
    csrf_verifier();
    $id = (int) ($_POST['id'] ?? 0);
    $valeurs = [];
    $ok = true;
    foreach (array_keys(CRITERES) as $cle) {
        $brut = str_replace(',', '.', trim((string) ($_POST[$cle] ?? '')));
        if ($brut === '' || !is_numeric($brut) || $brut < 0 || $brut > 10 || floor($brut * 2) != $brut * 2) {
            $ok = false;
        }
        $valeurs[$cle] = (float) $brut;
    }
    $existe = db()->prepare('SELECT prenom FROM candidats WHERE id = ?');
    $existe->execute([$id]);
    $prenom = $existe->fetchColumn();
    if (!$prenom) {
        $_SESSION['flash_erreur'] = 'Ce candidat n\'existe plus.';
    } elseif (!$ok) {
        $_SESSION['flash_erreur'] = 'Note du n° ' . $id . ' non enregistrée : chaque critère doit être noté de 0 à 10 (demi-points acceptés : 7,5 ou 7.5).';
    } else {
        db()->prepare('INSERT INTO notes (candidat_id, jure, gout, aspect, creativite, theme, modifie_le) VALUES (?,?,?,?,?,?,?)
                       ON CONFLICT(candidat_id, jure) DO UPDATE SET gout=excluded.gout, aspect=excluded.aspect, creativite=excluded.creativite, theme=excluded.theme, modifie_le=excluded.modifie_le')
            ->execute([$id, $jure, $valeurs['gout'], $valeurs['aspect'], $valeurs['creativite'], $valeurs['theme'], maintenant()]);
        $_SESSION['flash'] = 'Note du n° ' . $id . ' enregistrée : ' . number_format(note_sur_20($valeurs), 2, ',', ' ') . ' / 20.';
    }
    header('Location: jury.php#c' . $id);
    exit;
}

/* ---------- Fiches ---------- */
// Le jury ne voit ni les e-mails ni les téléphones des candidats, ni les notes des autres jurés.
$candidats = db()->query('SELECT id, prenom, creation_nom, creation_description, allergenes FROM candidats ORDER BY id')->fetchAll();
$st = db()->prepare('SELECT * FROM notes WHERE jure = ?');
$st->execute([$jure]);
$mes_notes = [];
foreach ($st->fetchAll() as $n) {
    $mes_notes[$n['candidat_id']] = $n;
}
$flash = $_SESSION['flash'] ?? null;
$flash_erreur = $_SESSION['flash_erreur'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_erreur']);

function fr($x): string
{
    return $x === null ? '' : rtrim(rtrim(number_format((float) $x, 1, ',', ''), '0'), ',');
}

entete('Espace jury · Le Four du Canal', 'page-outil');
?>
<header class="outil-entete">
  <span class="marque">Le Four du Canal · jury</span>
  <span><?= e($jures[$jure]) ?></span>
  <a class="lien-clair" href="./">Retour au site</a>
  <form method="post"><?= csrf_champ() ?><input type="hidden" name="action" value="deconnexion"><button class="bouton bouton--clair bouton--petit" type="submit">Se déconnecter</button></form>
</header>
<main class="outil">
  <h1>Vos fiches de notation</h1>
  <p><?= count($mes_notes) ?> candidat(s) noté(s) sur <?= count($candidats) ?>. Notez chaque critère de 0 à 10 ; les demi-points sont acceptés, avec une virgule ou un point (7,5 ou 7.5). Le goût compte double. Vous pouvez corriger une note à tout moment.</p>
  <?php if ($flash): ?><p class="flash" role="status"><?= e($flash) ?></p><?php endif; ?>
  <?php if ($flash_erreur): ?><p class="flash flash--erreur" role="alert"><?= e($flash_erreur) ?></p><?php endif; ?>
  <?php if (!$candidats): ?><p class="bloc">Aucun candidat inscrit pour l'instant.</p><?php endif; ?>
  <div class="fiches">
  <?php foreach ($candidats as $c): $n = $mes_notes[$c['id']] ?? null; ?>
    <section class="fiche<?= $n ? ' fiche--notee' : '' ?>" id="c<?= (int) $c['id'] ?>" aria-labelledby="t<?= (int) $c['id'] ?>">
      <h2 id="t<?= (int) $c['id'] ?>">N° <?= (int) $c['id'] ?> · <?= e($c['creation_nom']) ?></h2>
      <p class="creation"><?= e($c['creation_description']) ?><?= $c['allergenes'] ? '<br><strong>Allergènes :</strong> ' . e($c['allergenes']) : '' ?></p>
      <form method="post" action="jury.php">
        <?= csrf_champ() ?>
        <input type="hidden" name="action" value="noter">
        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
        <div class="criteres">
          <?php foreach (CRITERES as $cle => $crit): ?>
            <div>
              <label for="<?= $cle . $c['id'] ?>"><?= e($crit['libelle']) ?><?= $crit['coef'] > 1 ? ' (× ' . $crit['coef'] . ')' : '' ?></label>
              <input type="text" inputmode="decimal" id="<?= $cle . $c['id'] ?>" name="<?= $cle ?>" value="<?= e(fr($n[$cle] ?? null)) ?>" required pattern="^(10([.,]0)?|[0-9]([.,][05])?)$" title="Une note de 0 à 10, demi-points acceptés : 7,5 ou 7.5" placeholder="ex. 7,5">
            </div>
          <?php endforeach; ?>
        </div>
        <div class="actions">
          <button class="bouton bouton--petit" type="submit"><?= $n ? 'Mettre à jour la note' : 'Enregistrer la note' ?></button>
          <?php if ($n): ?><span class="statut-ok">Noté : <?= number_format(note_sur_20($n), 2, ',', ' ') ?> / 20</span><?php endif; ?>
        </div>
      </form>
    </section>
  <?php endforeach; ?>
  </div>
</main>
<?php pied();
