<?php
/*
 * Configuration du concours.
 * 1. Copiez ce fichier sous le nom config.php (dans le même dossier).
 * 2. Remplacez les mots de passe et l'adresse d'envoi.
 * config.php n'est jamais publié sur GitHub.
 */
return [
    // Adresse publique de l'application, sans barre finale.
    'base_url' => 'https://concours.example.fr',

    // Mots de passe d'accès (à changer avant la mise en ligne).
    'mot_de_passe_organisatrice' => 'a-changer-organisatrice',
    'mot_de_passe_jury'          => 'a-changer-jury',

    // Le concours (hypothèses de la note de cadrage, modifiables ici).
    'concours' => [
        'titre'            => 'La galette des rois revisitée',
        'date_iso'         => '2027-01-09 14:00',      // date et heure du concours
        'date_texte'       => 'samedi 9 janvier 2027, 14 h',
        'lieu'             => 'Le Four du Canal, à la boutique',
        'cloture_iso'      => '2027-01-05 23:59',      // fin des inscriptions
        'cloture_texte'    => 'mardi 5 janvier 2027 à 23 h 59',
        'places'           => 20,
        'conservation'     => '3 mois après le concours',
    ],

    // Les trois jurés (affichés dans l'espace jury).
    'jures' => [
        1 => 'La cheffe pâtissière',
        2 => "L'artisan invité",
        3 => 'Le client tiré au sort',
    ],

    // E-mails.
    // mode 'reel'    : envoi réel avec la fonction mail() de l'hébergement (O2Switch).
    // mode 'smtp'    : envoi réel par SMTP authentifié avec la boîte e-mail ci-dessous (recommandé chez O2Switch).
    // mode 'journal' : rien n'est envoyé, les e-mails sont seulement enregistrés dans le journal (tests).
    'mail' => [
        'mode'      => 'journal',
        'from'      => 'concours@example.fr',   // adresse créée dans le cPanel O2Switch
        'from_name' => 'Le Four du Canal',
        'reply_to'  => 'concours@example.fr',
        'smtp'      => [
            'host'     => 'mail.example.fr',      // serveur de la boîte (O2Switch : mail.votredomaine.fr)
            'port'     => 465,
            'user'     => 'concours@example.fr',  // adresse complète de la boîte
            'password' => '',                     // mot de passe de la boîte e-mail
        ],
    ],
];
