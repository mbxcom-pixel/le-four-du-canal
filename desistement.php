<?php
require __DIR__ . '/lib.php';

$jeton = (string) ($_GET['t'] ?? '');
$c = null;
if (preg_match('/^[a-f0-9]{32}$/', $jeton)) {
    $st = db()->prepare('SELECT * FROM candidats WHERE jeton = ?');
    $st->execute([$jeton]);
    $c = $st->fetch() ?: null;
}
$annule = false;
if ($c && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verifier();
    db()->prepare('DELETE FROM candidats WHERE id = ?')->execute([$c['id']]);
    $annule = true;
}

entete('Annuler mon inscription · Le Four du Canal', 'page-publique');
bandeau_public();
?>
<main id="contenu" class="legal">
  <?php if ($annule): ?>
    <h1>Inscription annulée</h1>
    <p role="status">C'est fait, <?= e($c['prenom']) ?> : votre inscription n° <?= (int) $c['id'] ?> est annulée et vos données sont supprimées. Votre place revient à un autre amateur.</p>
    <p>Merci de nous avoir prévenus, et à une prochaine fois !</p>
  <?php elseif ($c): ?>
    <h1>Annuler mon inscription</h1>
    <p>Bonjour <?= e($c['prenom']) ?>, vous êtes inscrit(e) sous le numéro <strong><?= (int) $c['id'] ?></strong> avec « <?= e($c['creation_nom']) ?> ».</p>
    <p>Si vous annulez, votre place est libérée et vos données sont supprimées. Cette action est définitive.</p>
    <form method="post">
      <?= csrf_champ() ?>
      <button class="bouton bouton--danger" type="submit">Oui, j'annule mon inscription</button>
    </form>
    <p><a href="./">Non, je garde ma place</a></p>
  <?php else: ?>
    <h1>Lien non valable</h1>
    <p>Ce lien d'annulation ne correspond à aucune inscription : elle a peut-être déjà été annulée. Pour toute question, écrivez à <?= e(cfg('mail')['reply_to']) ?>.</p>
  <?php endif; ?>
</main>
<?php pied_public(); pied();
