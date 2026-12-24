<?php

return [
    'rights' => 'Lo que se puede hacer con los registros. Leerlos requiere los permisos de ver y leer archivos.',
    'right_share' => 'Mostrar registros a personas sin cuenta con un enlace que caduca, y retirar esos enlaces. También necesita los derechos de ver y leer archivos.',
    'places' => 'Más lugares para registros',
    'places_help' => 'Una línea por egg: su nombre, dos puntos y los lugares. * vale por cualquier cosa dentro de un nombre. Ejemplo: My game: data/logs/*.log, server.txt. Usa * como nombre para todos los eggs. Quien pueda leer archivos puede abrir y compartir lo que encaje.',
    'places_shape' => 'Se necesita un nombre, dos puntos y al menos un lugar: :line',
    'places_ending' => 'Cada lugar debe terminar como un registro: .log, .txt, .out, .err, .json, .csv o .gz, sin dos puntos seguidos: :line',
    'places_egg' => 'No hay ningún egg con este nombre: :line',
    'megabytes' => 'Archivo más grande, en MB',
    'megabytes_help' => 'Los mayores no se abren. Los archivos se leen por partes, pero el nodo los envía desde el principio, así que los muy grandes tardan. Los comprimidos también se abren hasta este tamaño.',
    'hint' => 'Motivo en la consola',
    'hint_help' => 'Cuando un servidor está apagado por un problema conocido, la página de su consola lo dice.',
    'own_rules' => 'Reglas propias',
    'own_rules_help' => 'JSON, una lista de reglas como las de data/rules.json, con tus propios title y do. El README muestra un ejemplo. Cada regla se prueba con sus líneas de test antes de guardarse.',
    'share_on' => 'Enlaces para personas sin cuenta',
    'share_on_help' => 'Desactivado: nadie puede compartir y los enlaces existentes dejan de funcionar hasta que lo actives.',
    'share_days' => 'Duración máxima de un enlace, en días',
    'share_days_help' => 'Quien comparte elige un tiempo hasta este límite.',
    'mclogs' => 'Ofrecer también mclo.gs',
    'mclogs_help' => 'Un servicio ajeno para registros de Minecraft. Cuando alguien lo elige, el texto limpio sale de este panel y queda en sus máquinas hasta que nadie lo mire durante 90 días.',
];
