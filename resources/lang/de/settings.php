<?php

return [
    'rights' => 'Was Leute mit Logs dürfen. Zum Lesen braucht man die Rechte, Dateien zu sehen und zu lesen.',
    'right_share' => 'Logs Leuten ohne Konto zeigen, über einen Link, der endet, und solche Links zurückziehen. Braucht auch die Rechte, Dateien zu sehen und zu lesen.',
    'places' => 'Weitere Orte für Logs',
    'places_help' => 'Eine Zeile je Egg: sein Name, ein Doppelpunkt, dann die Orte. * steht für alles in einem Namen. Beispiel: My game: data/logs/*.log, server.txt. Mit * als Name gilt es für alle Eggs. Wer Dateien lesen darf, kann Passendes öffnen und teilen.',
    'places_shape' => 'Gebraucht werden ein Name, ein Doppelpunkt und mindestens ein Ort: :line',
    'places_ending' => 'Jeder Ort muss wie ein Log enden: .log, .txt, .out, .err, .json, .csv oder .gz, ohne zwei Punkte hintereinander: :line',
    'places_egg' => 'Es gibt kein Egg mit diesem Namen: :line',
    'megabytes' => 'Größte Datei, in MB',
    'megabytes_help' => 'Größere werden nicht geöffnet. Dateien werden in Teilen gelesen, die Node schickt sie aber jedes Mal von vorn, daher kosten sehr große Dateien Zeit. Auch gepackte Dateien werden bis zu dieser Größe geöffnet.',
    'hint' => 'Grund auf der Konsole',
    'hint_help' => 'Ist ein Server aus und ein bekanntes Problem hat ihn gehindert, sagt es die Seite der Konsole.',
    'own_rules' => 'Eigene Regeln',
    'own_rules_help' => 'JSON, eine Liste von Regeln wie in data/rules.json, mit eigenem title und do. Die README zeigt ein Beispiel. Jede Regel wird vor dem Speichern an ihren eigenen Testzeilen probiert.',
    'share_on' => 'Links für Leute ohne Konto',
    'share_on_help' => 'Aus: Niemand kann teilen, und bestehende Links ruhen, bis du es wieder einschaltest.',
    'share_days' => 'Längste Dauer eines Links, in Tagen',
    'share_days_help' => 'Wer teilt, wählt eine Zeit bis zu dieser.',
    'mclogs' => 'Auch mclo.gs anbieten',
    'mclogs_help' => 'Ein Dienst von anderen für Logs von Minecraft. Wählt ihn jemand, verlässt der bereinigte Text dieses Panel und liegt auf deren Rechnern, bis ihn 90 Tage lang niemand angesehen hat.',
];
