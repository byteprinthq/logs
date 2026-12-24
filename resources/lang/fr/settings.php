<?php

return [
    'rights' => 'Ce que l’on peut faire avec les journaux. Les lire demande les droits de voir et de lire les fichiers.',
    'right_share' => 'Montrer des journaux à des personnes sans compte par un lien qui expire, et retirer ces liens. Nécessite aussi les droits de voir et de lire les fichiers.',
    'places' => 'Autres emplacements de journaux',
    'places_help' => 'Une ligne par egg : son nom, deux-points, puis les emplacements. * remplace tout dans un nom. Exemple : My game: data/logs/*.log, server.txt. Mettez * comme nom pour tous les eggs. Toute personne pouvant lire les fichiers peut ouvrir et partager ce qui correspond.',
    'places_shape' => 'Il faut un nom, deux-points et au moins un emplacement : :line',
    'places_ending' => 'Chaque emplacement doit finir comme un journal : .log, .txt, .out, .err, .json, .csv ou .gz, sans deux points de suite : :line',
    'places_egg' => 'Aucun egg ne porte ce nom : :line',
    'megabytes' => 'Plus grand fichier, en Mo',
    'megabytes_help' => 'Les plus grands ne sont pas ouverts. Les fichiers sont lus par parties, mais le nœud les envoie depuis le début, donc les très grands prennent du temps. Les fichiers compressés sont aussi ouverts jusqu’à cette taille.',
    'hint' => 'Raison sur la console',
    'hint_help' => 'Quand un serveur est arrêté à cause d’un problème connu, la page de sa console le dit.',
    'own_rules' => 'Règles personnelles',
    'own_rules_help' => 'JSON, une liste de règles comme dans data/rules.json, avec vos propres title et do. Le README montre un exemple. Chaque règle est essayée sur ses lignes de test avant l’enregistrement.',
    'share_on' => 'Liens pour les personnes sans compte',
    'share_on_help' => 'Désactivé : personne ne peut partager, et les liens existants cessent de fonctionner jusqu’à la réactivation.',
    'share_days' => 'Durée maximale d’un lien, en jours',
    'share_days_help' => 'La personne qui partage choisit une durée jusqu’à celle-ci.',
    'mclogs' => 'Proposer aussi mclo.gs',
    'mclogs_help' => 'Un service tiers pour les journaux Minecraft. Quand une personne le choisit, le texte nettoyé quitte ce panel et reste sur leurs machines jusqu’à 90 jours sans consultation.',
];
