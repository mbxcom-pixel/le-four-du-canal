<?php
/* Fonctions communes : configuration, base de données, sécurité, e-mails, classement. */

declare(strict_types=1);
date_default_timezone_set('Europe/Paris');
mb_internal_encoding('UTF-8');

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

function cfg(?string $cle = null)
{
    static $config = null;
    if ($config === null) {
        $fichier = __DIR__ . '/config.php';
        if (!is_file($fichier)) {
            http_response_code(500);
            exit("Fichier config.php manquant : copiez config.sample.php sous le nom config.php.");
        }
        $config = require $fichier;
    }
    return $cle === null ? $config : ($config[$cle] ?? null);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $dossier = __DIR__ . '/data';
    if (!is_dir($dossier)) {
        mkdir($dossier, 0750, true);
    }
    $pdo = new PDO('sqlite:' . $dossier . '/concours.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS candidats (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            prenom TEXT NOT NULL,
            nom TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            telephone TEXT NOT NULL,
            creation_nom TEXT NOT NULL,
            creation_description TEXT NOT NULL,
            allergenes TEXT NOT NULL DEFAULT '',
            cree_le TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS notes (
            candidat_id INTEGER NOT NULL REFERENCES candidats(id) ON DELETE CASCADE,
            jure INTEGER NOT NULL,
            gout REAL NOT NULL,
            aspect REAL NOT NULL,
            creativite REAL NOT NULL,
            theme REAL NOT NULL,
            modifie_le TEXT NOT NULL,
            PRIMARY KEY (candidat_id, jure)
        );
        CREATE TABLE IF NOT EXISTS reglages (
            cle TEXT PRIMARY KEY,
            valeur TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS emails (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            candidat_id INTEGER,
            type TEXT NOT NULL,
            destinataire TEXT NOT NULL,
            sujet TEXT NOT NULL,
            statut TEXT NOT NULL,
            cree_le TEXT NOT NULL
        );
    ");
    // Migration : accord facultatif pour le droit à l'image (ajouté le 16/12/2026).
    $colonnes = array_column($pdo->query('PRAGMA table_info(candidats)')->fetchAll(), 'name');
    if (!in_array('photo', $colonnes, true)) {
        $pdo->exec('ALTER TABLE candidats ADD COLUMN photo INTEGER NOT NULL DEFAULT 0');
    }
    // Migration : accord facultatif pour la lettre d'information (16/12/2026).
    if (!in_array('newsletter', $colonnes, true)) {
        $pdo->exec('ALTER TABLE candidats ADD COLUMN newsletter INTEGER NOT NULL DEFAULT 0');
    }
    // Migration : pointage du jour J et lien de désistement (16/12/2026).
    if (!in_array('present', $colonnes, true)) {
        $pdo->exec('ALTER TABLE candidats ADD COLUMN present INTEGER');
    }
    if (!in_array('jeton', $colonnes, true)) {
        $pdo->exec("ALTER TABLE candidats ADD COLUMN jeton TEXT NOT NULL DEFAULT ''");
    }
    foreach ($pdo->query("SELECT id FROM candidats WHERE jeton = ''")->fetchAll() as $sans) {
        $pdo->prepare('UPDATE candidats SET jeton = ? WHERE id = ?')->execute([nouveau_jeton(), $sans['id']]);
    }
    return $pdo;
}

function e(?string $texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function nouveau_jeton(): string
{
    return bin2hex(random_bytes(16));
}

function lien_desistement(array $c): string
{
    return rtrim((string) cfg('base_url'), '/') . '/desistement.php?t=' . rawurlencode((string) ($c['jeton'] ?? ''));
}

/** Envoie le rappel à tous les inscrits. Retourne [nombre d'inscrits, bilan par statut]. */
function envoyer_rappels(): array
{
    $candidats = db()->query('SELECT * FROM candidats ORDER BY id')->fetchAll();
    $bilan = [];
    foreach ($candidats as $c) {
        [$sujet, $html] = email_rappel($c);
        $statut = envoyer_email((int) $c['id'], 'rappel', $c['email'], $sujet, $html);
        $bilan[$statut] = ($bilan[$statut] ?? 0) + 1;
    }
    return [count($candidats), $bilan];
}

function maintenant(): string
{
    return date('Y-m-d H:i:s');
}

/* ---------- Sécurité ---------- */

function csrf_jeton(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_champ(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_jeton()) . '">';
}

function csrf_verifier(): void
{
    if (!hash_equals(csrf_jeton(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Formulaire expiré. Revenez en arrière et rechargez la page.');
    }
}

/** Connexion : $role vaut 'organisatrice' ou 'jury'. */
function connecter(string $role, string $mot_de_passe): bool
{
    $attendu = (string) cfg($role === 'jury' ? 'mot_de_passe_jury' : 'mot_de_passe_organisatrice');
    if ($attendu !== '' && hash_equals($attendu, $mot_de_passe)) {
        session_regenerate_id(true);
        $_SESSION['role'] = $role;
        return true;
    }
    sleep(1); // freine les essais à répétition
    return false;
}

function role(): ?string
{
    return $_SESSION['role'] ?? null;
}

/* ---------- Concours ---------- */

function nb_inscrits(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM candidats')->fetchColumn();
}

function places_restantes(): int
{
    return max(0, (int) cfg('concours')['places'] - nb_inscrits());
}

function inscriptions_closes_par_date(): bool
{
    return time() > strtotime(cfg('concours')['cloture_iso']);
}

/** Raison de fermeture, ou null si les inscriptions sont ouvertes. */
function raison_fermeture(): ?string
{
    if (inscriptions_closes_par_date()) {
        return 'Les inscriptions sont closes depuis le ' . cfg('concours')['cloture_texte'] . '.';
    }
    if (places_restantes() === 0) {
        return 'Les ' . cfg('concours')['places'] . ' places sont prises. Les inscriptions sont closes.';
    }
    return null;
}

/* ---------- Notes et classement ---------- */

const CRITERES = [
    'gout'       => ['libelle' => 'Goût', 'coef' => 2],
    'aspect'     => ['libelle' => 'Aspect', 'coef' => 1],
    'creativite' => ['libelle' => 'Créativité', 'coef' => 1],
    'theme'      => ['libelle' => 'Respect du thème', 'coef' => 1],
];

/** Note d'un juré sur 20 : moyenne pondérée des critères (sur 10), multipliée par 2. */
function note_sur_20(array $n): float
{
    $total = 0;
    $coefs = 0;
    foreach (CRITERES as $cle => $c) {
        $total += $n[$cle] * $c['coef'];
        $coefs += $c['coef'];
    }
    return round($total / $coefs * 2, 2);
}

/**
 * Classement : moyenne des notes /20 des jurés ayant noté.
 * Les candidats notés par les 3 jurés passent devant les autres.
 * Égalité : meilleure moyenne en Goût, puis ordre d'inscription.
 */
/* ---------- Publication des résultats ---------- */

/** Date de publication des résultats (texte Y-m-d H:i:s), ou null s'ils ne sont pas publiés. */
function resultats_publies_le(): ?string
{
    $st = db()->prepare("SELECT valeur FROM reglages WHERE cle = 'resultats_publies_le'");
    $st->execute();
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}

function publier_resultats(bool $oui): void
{
    // Le podium est figé au moment de la publication : il ne bouge plus si une note est corrigée ensuite,
    // et il reste affiché après la suppression des données des candidats (3 mois après le concours).
    if ($oui) {
        $ins = db()->prepare('INSERT OR REPLACE INTO reglages (cle, valeur) VALUES (?, ?)');
        $ins->execute(['podium', json_encode(podium(), JSON_UNESCAPED_UNICODE)]);
        $ins->execute(['resultats_publies_le', maintenant()]);
    } else {
        db()->exec("DELETE FROM reglages WHERE cle IN ('resultats_publies_le', 'podium')");
    }
}

/** Le podium tel qu'il a été publié (vide s'il ne l'est pas). */
function podium_publie(): array
{
    $st = db()->prepare("SELECT valeur FROM reglages WHERE cle = 'podium'");
    $st->execute();
    $v = $st->fetchColumn();
    return $v === false ? [] : (json_decode($v, true) ?: []);
}

/** Le podium public : 3 premiers classés, prénom + initiale du nom seulement (minimisation RGPD). */
function podium(): array
{
    $podium = [];
    foreach (classement() as $l) {
        if ($l['rang'] !== null && $l['rang'] <= 3) {
            $initiale = mb_strtoupper(mb_substr(trim($l['nom']), 0, 1));
            $podium[] = [
                'rang'     => $l['rang'],
                'nom'      => trim($l['prenom']) . ($initiale !== '' ? ' ' . $initiale . '.' : ''),
                'creation' => $l['creation_nom'],
            ];
        }
    }
    return $podium;
}

function classement(): array
{
    $candidats = db()->query('SELECT id, prenom, nom, creation_nom FROM candidats ORDER BY id')->fetchAll();
    $notes = db()->query('SELECT * FROM notes')->fetchAll();
    $par_candidat = [];
    foreach ($notes as $n) {
        $par_candidat[$n['candidat_id']][] = $n;
    }
    $nb_jures = count(cfg('jures'));
    $lignes = [];
    foreach ($candidats as $c) {
        $ns = $par_candidat[$c['id']] ?? [];
        $nb = count($ns);
        $lignes[] = $c + [
            'nb_notes' => $nb,
            'complet'  => $nb === $nb_jures,
            'score'    => $nb ? round(array_sum(array_map('note_sur_20', $ns)) / $nb, 2) : null,
            'gout'     => $nb ? round(array_sum(array_column($ns, 'gout')) / $nb, 2) : null,
        ];
    }
    usort($lignes, function ($a, $b) {
        return [$b['complet'], $b['score'] ?? -1, $b['gout'] ?? -1, $a['id']]
           <=> [$a['complet'], $a['score'] ?? -1, $a['gout'] ?? -1, $b['id']];
    });
    $rang = 0;
    foreach ($lignes as &$l) {
        $l['rang'] = $l['complet'] ? ++$rang : null;
    }
    return $lignes;
}

/* ---------- E-mails ---------- */

/**
 * Envoie un e-mail (ou l'enregistre seulement, en mode 'journal').
 * Chaque tentative est inscrite dans la table emails avec son statut réel.
 */
function envoyer_email(?int $candidat_id, string $type, string $to, string $sujet, string $html): string
{
    $m = cfg('mail');
    $mode = $m['mode'] ?? 'journal';
    if ($mode === 'smtp') {
        try {
            smtp_envoyer($m, $to, $sujet, $html);
            $statut = 'accepté par le serveur SMTP';
        } catch (Throwable $ex) {
            $statut = 'échec SMTP : ' . mb_substr($ex->getMessage(), 0, 150);
        }
    } elseif ($mode !== 'reel') {
        $statut = 'simulé (mode journal, rien envoyé)';
    } else {
        $from = mb_encode_mimeheader($m['from_name'], 'UTF-8') . ' <' . $m['from'] . '>';
        $entetes = [
            'From: ' . $from,
            'Reply-To: ' . ($m['reply_to'] ?: $m['from']),
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];
        $ok = mail($to, mb_encode_mimeheader($sujet, 'UTF-8'), $html, implode("\r\n", $entetes), '-f' . $m['from']);
        $statut = $ok ? 'remis au serveur d\'envoi' : 'échec : refusé par le serveur';
    }
    db()->prepare('INSERT INTO emails (candidat_id, type, destinataire, sujet, statut, cree_le) VALUES (?,?,?,?,?,?)')
        ->execute([$candidat_id, $type, $to, $sujet, $statut, maintenant()]);
    return $statut;
}

/** Envoi par SMTP authentifié (SSL, port 465), sans bibliothèque externe. */
function smtp_envoyer(array $m, string $to, string $sujet, string $html): void
{
    $s = $m['smtp'];
    $fp = @stream_socket_client('ssl://' . $s['host'] . ':' . ($s['port'] ?? 465), $errno, $errstr, 15);
    if (!$fp) {
        throw new RuntimeException("connexion impossible ($errstr)");
    }
    stream_set_timeout($fp, 15);
    $lire = function () use ($fp): string {
        $rep = '';
        while (($ligne = fgets($fp, 515)) !== false) {
            $rep .= $ligne;
            if (isset($ligne[3]) && $ligne[3] === ' ') break;
        }
        return $rep;
    };
    $cmd = function (?string $c, array $attendus) use ($fp, $lire): void {
        if ($c !== null) fwrite($fp, $c . "\r\n");
        $rep = $lire();
        if (!in_array((int) substr($rep, 0, 3), $attendus, true)) {
            throw new RuntimeException(trim($rep) ?: 'pas de réponse');
        }
    };
    $cmd(null, [220]);
    $cmd('EHLO ' . (parse_url((string) cfg('base_url'), PHP_URL_HOST) ?: 'localhost'), [250]);
    $cmd('AUTH LOGIN', [334]);
    $cmd(base64_encode($s['user']), [334]);
    $cmd(base64_encode($s['password']), [235]);
    $cmd('MAIL FROM:<' . $m['from'] . '>', [250]);
    $cmd('RCPT TO:<' . $to . '>', [250, 251]);
    $cmd('DATA', [354]);
    $entetes = [
        'Date: ' . date('r'),
        'From: ' . mb_encode_mimeheader($m['from_name'], 'UTF-8') . ' <' . $m['from'] . '>',
        'To: <' . $to . '>',
        'Reply-To: ' . ($m['reply_to'] ?: $m['from']),
        'Subject: ' . mb_encode_mimeheader($sujet, 'UTF-8'),
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . substr(strrchr($m['from'], '@'), 1) . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    $corps = implode("\r\n", $entetes) . "\r\n\r\n" . chunk_split(base64_encode($html));
    $cmd($corps . "\r\n.", [250]);
    fwrite($fp, "QUIT\r\n");
    fclose($fp);
}

function gabarit_email(string $titre, string $corps): string
{
    return '<!doctype html><html lang="fr"><body style="margin:0;background:#EEF1EE;font-family:Arial,sans-serif;color:#182628">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:24px">'
        . '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-top:6px solid #D9A23C">'
        . '<tr><td style="padding:28px 32px 8px;font-family:Georgia,serif;font-size:22px;color:#17434D">Le Four du Canal</td></tr>'
        . '<tr><td style="padding:0 32px 8px;font-family:Georgia,serif;font-size:20px">' . e($titre) . '</td></tr>'
        . '<tr><td style="padding:8px 32px 28px;font-size:16px;line-height:1.55">' . $corps . '</td></tr>'
        . '</table></td></tr></table></body></html>';
}

function email_confirmation(array $c): array
{
    $k = cfg('concours');
    $sujet = 'Inscription confirmée : concours ' . $k['titre'];
    $corps = '<p>Bonjour ' . e($c['prenom']) . ',</p>'
        . '<p>Votre inscription au concours amateur <strong>' . e($k['titre']) . '</strong> est bien enregistrée, sous le numéro <strong>' . (int) $c['id'] . '</strong>.</p>'
        . '<p><strong>Rendez-vous :</strong> ' . e($k['date_texte']) . ', ' . e($k['lieu']) . '.<br>'
        . 'Apportez votre création, « ' . e($c['creation_nom']) . ' », entière et prête à être dégustée.</p>'
        . '<p>Un rappel vous sera envoyé la veille.</p>'
        . '<p>Un empêchement ? <a href="' . e(lien_desistement($c)) . '">Annulez votre inscription en un clic</a> : la place sera rendue à un autre amateur.</p>'
        . '<p>À très bientôt,<br>L\'équipe du Four du Canal</p>';
    return [$sujet, gabarit_email('Votre inscription est confirmée', $corps)];
}

function email_rappel(array $c): array
{
    $k = cfg('concours');
    $sujet = 'Rappel : le concours, c\'est demain';
    $corps = '<p>Bonjour ' . e($c['prenom']) . ',</p>'
        . '<p>Le concours <strong>' . e($k['titre']) . '</strong> a lieu demain : ' . e($k['date_texte']) . ', ' . e($k['lieu']) . '.</p>'
        . '<p>Votre numéro de candidat : <strong>' . (int) $c['id'] . '</strong>. Votre création : « ' . e($c['creation_nom']) . ' ».</p>'
        . '<p>Arrivez 15 minutes avant pour déposer votre galette. Le jury goûte, note, et les résultats sont annoncés sur place.</p>'
        . '<p>Un empêchement ? <a href="' . e(lien_desistement($c)) . '">Prévenez-nous en un clic</a>, ou répondez à cet e-mail.</p>'
        . '<p>À demain,<br>L\'équipe du Four du Canal</p>';
    return [$sujet, gabarit_email('C\'est demain !', $corps)];
}

/* ---------- Mise en page commune ---------- */

function entete(string $titre, string $classe = ''): void
{
    echo '<!doctype html><html lang="fr"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($titre) . '</title>'
        . '<link rel="icon" href="assets/feve.svg" type="image/svg+xml">'
        . '<link rel="stylesheet" href="assets/style.css?v=7">'
        . '</head><body class="' . e($classe) . '">';
}

/** Bandeau et pied communs aux pages publiques. */
function bandeau_public(): void
{
    echo '<a class="evitement" href="#contenu">Aller au contenu</a>'
        . '<header class="bandeau"><a class="marque" href="./">Le Four du Canal</a>'
        . '<nav class="bandeau__nav" aria-label="Sections de la page">'
        . (resultats_publies_le() ? '<a href="./#resultats">Résultats</a>' : '')
        . '<a href="./#deroule">Déroulé</a><a href="./#jury">Jury</a><a href="./#reglement">Règlement</a><a href="./#questions">Questions</a>'
        . '<a class="bandeau__acces" href="admin.php">Espace organisation</a>'
        . '</nav>'
        . '<a class="bouton bouton--dore" href="./#inscription">S\'inscrire</a></header>';
}

function pied_public(): void
{
    echo '<footer class="pied">'
        . '<nav aria-label="Informations légales"><a href="mentions-legales.php">Mentions légales</a>'
        . '<a href="confidentialite.php">Données personnelles</a>'
        . '<a href="accessibilite.php">Accessibilité et sobriété</a>'
        . '<a href="admin.php">Espace organisation</a></nav>'
        . '<p>Le Four du Canal est une pâtisserie fictive, imaginée pour un cas pratique de formation. Site réalisé par MBx Com.</p>'
        . '</footer>';
}

function pied(): void
{
    echo '</body></html>';
}
