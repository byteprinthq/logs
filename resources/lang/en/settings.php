<?php

return [
    'rights' => 'What people may do with logs. Reading them needs the rights to see and to read files.',
    'right_share' => 'Show logs to people without an account, by a link that ends, and withdraw such links. Needs the rights to see and to read files as well.',
    'places' => 'More places for logs',
    'places_help' => 'One line per egg: its name, a colon, then the places. * stands for anything in one name. Example: My game: data/logs/*.log, server.txt. Use * as the name for all eggs. Everybody who may read files can open and share what fits.',
    'places_shape' => 'A name, a colon and at least one place are needed: :line',
    'places_ending' => 'Each place has to end like a log: .log, .txt, .out, .err, .json, .csv or .gz, without two dots in a row: :line',
    'places_egg' => 'There is no egg with this name: :line',
    'megabytes' => 'Largest file, in MB',
    'megabytes_help' => 'Larger ones are not opened. Files are read in parts, but the node sends each one from its start, so very large files cost time. Packed files are opened up to this size, too.',
    'hint' => 'Reason on the console',
    'hint_help' => 'When a server is off and a known problem kept it from running, its console page says so.',
    'own_rules' => 'Own rules',
    'own_rules_help' => 'JSON, a list of rules like those in data/rules.json, with your own title and do. The README shows an example. Each rule is tried on its own test lines before it is saved.',
    'share_on' => 'Links for people without an account',
    'share_on_help' => 'Off: nobody can share, and links that exist stop working until you switch it on again.',
    'share_days' => 'Longest time of a link, in days',
    'share_days_help' => 'The person who shares picks a time up to this one.',
    'mclogs' => 'Offer mclo.gs as well',
    'mclogs_help' => 'A service of others for Minecraft logs. When a person chooses it, the cleaned text leaves this panel and lies on their machines until nobody has looked at it for 90 days.',
];
