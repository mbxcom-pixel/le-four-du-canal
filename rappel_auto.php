<?php
/*
 * Rappel automatique la veille du concours.
 * Lancé chaque jour à 18 h par une tâche planifiée (cron) cPanel :
 *   php /chemin/vers/le/site/rappel_auto.php
 * N'envoie rien, sauf la veille du concours, et seulement si aucun rappel n'est déjà parti ce jour-là.
 * Option --test : affiche ce qui se passerait, sans rien envoyer.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}
require __DIR__ . '/lib.php';

$test = in_array('--test', $argv, true);
$k = cfg('concours');
$aujourdhui = date('Y-m-d');
$veille = date('Y-m-d', strtotime($k['date_iso'] . ' -1 day'));
$deja = db()->prepare("SELECT COUNT(*) FROM emails WHERE type = 'rappel' AND substr(cree_le, 1, 10) = ?");
$deja->execute([$aujourdhui]);

$prefixe = date('Y-m-d H:i') . ' ';
if ($aujourdhui !== $veille) {
    echo $prefixe . "Pas la veille du concours (prévue le $veille) : rien à envoyer.\n";
} elseif ((int) $deja->fetchColumn() > 0) {
    echo $prefixe . "Rappel déjà envoyé aujourd'hui : rien à envoyer.\n";
} elseif ($test) {
    echo $prefixe . 'Mode test : ' . nb_inscrits() . " rappel(s) seraient envoyés.\n";
} else {
    [$nb, $bilan] = envoyer_rappels();
    echo $prefixe . "Rappel envoyé à $nb inscrit(s) : " . json_encode($bilan, JSON_UNESCAPED_UNICODE) . "\n";
}
