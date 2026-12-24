<?php

// What a rule of data/rules.json found, and what to do about it.
return [
    'port-taken' => [
        'title' => 'Der Port ist schon belegt',
        'do' => 'Ein anderes Programm hält den Port, den dieser Server will. Beende den anderen Server oder gib diesem auf der Seite Netzwerk einen anderen Port und starte ihn neu.',
    ],
    'address-wrong' => [
        'title' => 'Der Server will eine Adresse, die dieser Rechner nicht hat',
        'do' => 'Nimm die Adresse aus seinen Einstellungen (bei Minecraft: server-ip in server.properties leer lassen) und starte ihn wieder.',
    ],
    'memory-java' => [
        'title' => 'Java ist der Speicher ausgegangen',
        'do' => 'Der Server brauchte mehr Speicher, als Java nutzen darf. Gib ihm mehr oder verringere Plugins, Mods und geladene Chunks. Kommt es nach einigen Stunden wieder, füllt vielleicht ein Plugin den Speicher.',
    ],
    'memory-metaspace' => [
        'title' => 'Java hat keinen Platz mehr für seine Klassen',
        'do' => 'Es sind sehr viele Plugins oder Mods geladen. Entferne die Grenze -XX:MaxMetaspaceSize aus dem Startbefehl oder erhöhe sie, und starte neu, statt neu zu laden.',
    ],
    'memory-threads' => [
        'title' => 'Der Server darf keine weiteren Threads starten',
        'do' => 'Etwas startet Threads ohne Ende, oder der Server hat die Grenze seiner Node erreicht. Starte ihn neu. Kommt es wieder, bitte den Besitzer des Panels, die Prozessgrenze zu erhöhen.',
    ],
    'memory-start' => [
        'title' => 'Java verlangt mehr Speicher, als da ist',
        'do' => 'Java konnte seinen Speicher beim Start nicht reservieren. Senke -Xms und -Xmx im Startbefehl oder gib dem Server mehr Speicher.',
    ],
    'memory-killed' => [
        'title' => 'Der Server wurde beendet, weil er mehr Speicher nutzte, als er darf',
        'do' => 'Gib ihm mehr Speicher oder lass Java etwas Luft: -Xmx sollte deutlich unter der Grenze des Servers liegen.',
    ],
    'java-flag' => [
        'title' => 'Java kennt die Option :flag nicht',
        'do' => 'Sie wurde in neueren Versionen entfernt oder ist falsch geschrieben. Nimm sie aus dem Startbefehl.',
    ],
    'java-old' => [
        'title' => 'Java ist zu alt: Version :need wird gebraucht, Version :have läuft',
        'do' => 'Wähle auf der Seite Start das Image mit Java :need und starte den Server wieder.',
    ],
    'java-new' => [
        'title' => 'Java ist zu neu für diese Serverversion',
        'do' => 'Sie läuft höchstens mit Java :need. Wähle auf der Seite Start ein älteres Java-Image oder aktualisiere den Server.',
    ],
    'jar-missing' => [
        'title' => 'Die Programmdatei :file ist nicht da',
        'do' => 'Sieh in den Dateien nach dem richtigen Namen und trage ihn auf der Seite Start ein, oder installiere den Server neu.',
    ],
    'jar-broken' => [
        'title' => 'Die Programmdatei :file ist beschädigt',
        'do' => 'Der Download wurde wohl abgebrochen. Lösche die Datei und lade sie noch einmal.',
    ],
    'jar-web' => [
        'title' => 'Die Programmdatei :file ist eine Webseite',
        'do' => 'Die Download-Adresse des Eggs hat mit einer Webseite geantwortet, und diese wurde statt des Programms gespeichert. Wählen Sie Software und Version auf der Seite Versions, die das Programm selbst holt. Ein Administrator muss das Egg korrigieren, sonst speichert eine Neuinstallation wieder dieselbe Seite.',
        'do_alone' => 'Ein Administrator muss die Download-Adresse des Eggs korrigieren. Eine Neuinstallation davor speichert wieder dieselbe Seite.',
    ],
    'jar-no-program' => [
        'title' => ':file ist kein Programm, das man starten kann',
        'do' => 'Oft ist das ein Plugin, eine Mod oder ein Installer. Trage auf der Seite Start die Datei des Servers selbst ein.',
    ],
    'java-crash' => [
        'title' => 'Java selbst ist abgestürzt',
        'do' => 'Das ist kein normaler Fehler eines Plugins. Sieh in die neueste Datei namens hs_err_pid. Oft hilft eine andere Java-Version; passiert es immer wieder, lass den Speicher der Maschine prüfen.',
    ],
    'eula' => [
        'title' => 'Die Lizenz von Minecraft ist nicht angenommen',
        'do' => 'Lies sie unter aka.ms/MinecraftEULA. Wenn du zustimmst, setze in der Datei eula.txt eula=true und starte den Server wieder.',
    ],
    'world-locked' => [
        'title' => 'Die Welt ist schon woanders geöffnet',
        'do' => 'Ein anderer Lauf dieses Servers hält sie noch. Beende den Server ganz, warte kurz und starte ihn wieder. Lass nie zwei Server dieselbe Welt nutzen.',
    ],
    'world-newer' => [
        'title' => 'Die Welt wurde mit einer neueren Version von Minecraft gespeichert',
        'do' => 'Der Weg zurück zu einer älteren Version beschädigt Welten. Nutze wieder die neuere Version oder spiele ein Backup von vor dem Update ein.',
    ],
    'world-broken' => [
        'title' => 'Teile der Welt sind beschädigt',
        'do' => 'Beende den Server und mache jetzt ein Backup. Spiele dann ein älteres Backup ein, oder benenne bei level.dat die Datei level.dat_old in level.dat um.',
    ],
    'datapack' => [
        'title' => 'Ein Datenpaket verhindert, dass die Welt lädt',
        'do' => 'Nimm das zuletzt hinzugefügte Datenpaket aus world/datapacks und starte wieder. Datenpakete müssen zur Version von Minecraft passen.',
    ],
    'watchdog' => [
        'title' => 'Der Server hing und wurde beendet',
        'do' => 'Ein Tick dauerte zu lange. Die Zeilen unter der Meldung zeigen, was er gerade tat; ein dort genanntes Plugin oder eine Mod ist die wahrscheinliche Ursache.',
    ],
    'too-slow' => [
        'title' => 'Der Server kommt nicht hinterher',
        'do' => 'Er lag mehrmals zurück, Spieler merken das als Ruckeln. Senke view-distance und simulation-distance und suche nach Plugins, Farmen oder vielen Tieren, die Zeit kosten.',
    ],
    'plugin-twice' => [
        'title' => 'Das Plugin :plugin ist doppelt da',
        'do' => ':first und :second sind dasselbe Plugin. Lösche die ältere Datei und starte neu.',
    ],
    'plugin-needs' => [
        'title' => ':plugin braucht ein weiteres Plugin: :missing',
        'do' => 'Installiere :missing in einer passenden Version und starte neu.',
    ],
    'plugin-circle' => [
        'title' => 'Plugins warten im Kreis aufeinander',
        'do' => 'Jedes will nach dem anderen starten. Die Zeilen darunter nennen sie. Aktualisiere sie oder entferne eines davon.',
    ],
    'plugin-no-info' => [
        'title' => 'Eine Datei in plugins ist kein Plugin für diesen Server',
        'do' => 'Sie hat keine gültige plugin.yml. Vielleicht ist es eine Mod, ein Plugin für einen Proxy oder ein kaputter Download.',
    ],
    'plugin-api' => [
        'title' => 'Ein Plugin ist für eine neuere Version gemacht (:version)',
        'do' => 'Aktualisiere den Server auf diese Version oder installiere eine ältere Version des Plugins.',
    ],
    'plugin-java' => [
        'title' => 'Die Plugin-Datei :file konnte nicht geladen werden',
        'do' => 'Die Zeile darunter sagt, warum. Suche eine Ausgabe des Plugins für deine Version des Servers.',
    ],
    'plugin-start' => [
        'title' => ':plugin ist beim Start gescheitert',
        'do' => 'Das Plugin ist jetzt aus. Aktualisiere es zuerst. Nennt die Ursache eine Einstellung oder eine Datenbank, berichtige das im Ordner des Plugins.',
    ],
    'plugin-event' => [
        'title' => ':plugin hat einen Fehler',
        'do' => 'Es scheiterte bei :event. Der Server läuft weiter. Aktualisiere das Plugin und schicke dem Autor diese Zeilen, wenn es bleibt.',
    ],
    'plugin-command' => [
        'title' => 'Der Befehl :command von :plugin scheitert',
        'do' => 'Aktualisiere das Plugin, prüfe seine Einstellungen und schicke dem Autor diese Zeilen, wenn es bleibt.',
    ],
    'plugin-task' => [
        'title' => ':plugin scheitert im Hintergrund',
        'do' => 'Eine Aufgabe des Plugins endete mit einem Fehler. Aktualisiere es und schicke dem Autor diese Zeilen, wenn es bleibt.',
    ],
    'plugin-old' => [
        'title' => 'Ein Plugin ist für eine andere Version von Minecraft gemacht',
        'do' => 'Es wurde für :version gebaut und nutzt innere Teile, die es nicht mehr gibt. Die Zeilen darunter nennen es. Installiere eine Ausgabe für deine Version.',
    ],
    'config-broken' => [
        'title' => 'Eine Einstellungsdatei ist nicht lesbar',
        'do' => 'In ihr ist ein Schreibfehler, oft ein Tabulator, ein fehlendes Anführungszeichen oder eine falsche Einrückung. Die Meldung nennt die Zeile. Berichtige sie und starte neu.',
    ],
    'mod-needs' => [
        'title' => 'Der Mod :mod fehlt etwas',
        'do' => 'Sie braucht :need. Installiere es in den Ordner mods und starte wieder.',
    ],
    'mod-wrong-version' => [
        'title' => 'Die Mod :mod braucht eine andere Version',
        'do' => 'Sie braucht :need, installiert ist aber :have. Ändere die Version von einem der beiden.',
    ],
    'mod-conflict' => [
        'title' => 'Die Mod :mod verträgt sich nicht mit einer anderen',
        'do' => 'Sie lehnt :other ab. Entferne eine der beiden oder suche neuere Versionen.',
    ],
    'mod-needs-forge' => [
        'title' => 'Die Mod :mod braucht :need, das fehlt',
        'do' => 'Installiere :need (Versionen :range) in den Ordner mods und starte wieder.',
    ],
    'mod-wrong-forge' => [
        'title' => 'Die Mod :mod braucht eine andere Version von :need',
        'do' => 'Sie braucht :range, installiert ist aber :have. Ändere die Version von einem der beiden.',
    ],
    'mod-twice' => [
        'title' => 'Eine Mod ist doppelt da',
        'do' => 'Zwei Dateien im Ordner mods enthalten dieselbe Mod. Die Meldung nennt sie. Lösche die ältere.',
    ],
    'mod-client' => [
        'title' => 'Eine Mod für Spieler liegt auf dem Server',
        'do' => 'Sie läuft nur im Spiel selbst, wie Karten, Shader und Menüs. Die Zeilen darunter nennen sie. Entferne sie aus dem Ordner mods.',
    ],
    'mod-mixin' => [
        'title' => 'Die Mod :mod passt nicht',
        'do' => 'Sie konnte das Spiel nicht so ändern, wie sie will. Aktualisiere sie oder entferne Mods, die dasselbe ändern.',
    ],
    'client-old' => [
        'title' => 'Ein Spieler hat eine ältere Version des Spiels',
        'do' => 'Der Server will Version :version. Der Spieler muss sie im Launcher wählen, oder du installierst ViaBackwards zusammen mit ViaVersion.',
    ],
    'client-new' => [
        'title' => 'Ein Spieler hat eine neuere Version des Spiels',
        'do' => 'Der Server ist noch auf :version. Der Spieler muss diese Version im Launcher wählen, oder du aktualisierst den Server oder installierst ViaVersion.',
    ],
    'sign-in-service' => [
        'title' => 'Der Anmeldedienst von Minecraft hat nicht geantwortet',
        'do' => 'Spieler können nicht geprüft werden und daher nicht beitreten. Meist geht das von selbst vorbei. Bleibt es, prüfe, ob der Server ins Internet kommt.',
    ],
    'proxy-bungee' => [
        'title' => 'Spieler müssen über den Proxy beitreten',
        'do' => 'Dieser Server lässt nur Spieler herein, die über BungeeCord kommen. Tritt mit der Adresse des Proxys bei, nicht mit der dieses Servers. Machst du das schon, setze ip_forward: true in der config.yml von BungeeCord und starte den Proxy neu.',
    ],
    'proxy-velocity' => [
        'title' => 'Dieser Server nimmt nur Spieler an, die über Velocity kommen',
        'do' => 'Tritt über die Adresse des Proxys bei. Tust du das schon, prüfe, ob der Modus der Weiterleitung modern ist und das Geheimnis auf beiden Seiten gleich.',
    ],
    'disk-full' => [
        'title' => 'Die Festplatte ist voll',
        'do' => 'Der Server kann nichts mehr speichern. Lösche alte Backups, Logs oder Welten oder erhöhe die Grenze, und starte ihn erst dann wieder.',
    ],
    'no-rights' => [
        'title' => 'Der Server darf :file nicht nutzen',
        'do' => 'Die Datei gehört jemand anderem oder ist gesperrt. Starte den Server neu, das setzt den Besitzer wieder, oder ändere die Rechte im Dateimanager.',
    ],
    'no-names' => [
        'title' => 'Der Server fand eine Adresse im Internet nicht',
        'do' => 'Die Namensauflösung schlug fehl. Meist geht das von selbst vorbei. Bleibt es, muss der Besitzer des Panels das DNS der Node prüfen.',
    ],
    'library-missing' => [
        'title' => 'Eine Systembibliothek fehlt: :file',
        'do' => 'Das Image dieses Servers enthält sie nicht. Wähle auf der Seite Start ein anderes Image oder sag es dem Besitzer des Panels.',
    ],
    'library-old' => [
        'title' => 'Das Image ist zu alt für dieses Programm',
        'do' => 'Das Programm braucht :version. Wähle auf der Seite Start ein neueres Image oder sag es dem Besitzer des Panels.',
    ],
    'wrong-machine' => [
        'title' => 'Dieses Programm ist für einen anderen Prozessor gemacht',
        'do' => 'Zum Beispiel ein Programm für x86 auf einer ARM-Maschine. Hol dir die Ausgabe für den Prozessor dieser Node.',
    ],
    'sqlite-busy' => [
        'title' => 'Eine Datenbankdatei ist gesperrt',
        'do' => 'Zwei Programme oder Plugins nutzen sie zugleich. Starte den Server neu. Bleibt es, stelle das Plugin auf MySQL um.',
    ],
    'database-sign-in' => [
        'title' => 'Die Datenbank weist den Benutzer :user ab',
        'do' => 'Name, Passwort oder erlaubte Adresse stimmen nicht. Vergleiche die Einstellungen mit der Seite Datenbanken.',
    ],
    'database-away' => [
        'title' => 'Die Datenbank antwortet nicht',
        'do' => 'Prüfe Adresse und Port in den Einstellungen und ob die Datenbank läuft. In einem Server meint localhost den Server selbst.',
    ],
    'database-many' => [
        'title' => 'Die Datenbank hat zu viele offene Verbindungen',
        'do' => 'Verkleinere die Pools in den Einstellungen der Plugins oder erhöhe die Grenze der Datenbank.',
    ],
    'steam-disk' => [
        'title' => 'Steam hat keinen Platz für den Download',
        'do' => 'Fehler 0x202 bei App :app heißt meist: zu wenig Speicherplatz. Ein Update kann fast die doppelte Größe des Spiels brauchen. Schaffe Platz und installiere neu.',
    ],
    'steam-failed' => [
        'title' => 'Steam konnte das Update nicht beenden',
        'do' => 'App :app hielt mit dem Zustand :code an. Starte es noch einmal. Bleibt es, mach zuerst ein Backup, lösche dann den Ordner steamapps und installiere den Server neu. Mit dem Ordner gehen Steams Notizen zum Download und die Workshop-Inhalte, sie werden neu geladen. Die Installation kann auch Dateien überschreiben, die du geändert hast.',
    ],
    'steam-sign-in' => [
        'title' => 'Steam gibt dieses Programm nicht ohne Konto heraus',
        'do' => 'App :app braucht ein Steam-Konto, das das Spiel besitzt. Trage eines in den Einstellungen des Servers ein, wenn das Egg es anbietet.',
    ],
    'source-map' => [
        'title' => 'Die Karte :map ist nicht da',
        'do' => 'Prüfe die Schreibweise im Startbefehl oder lade die Karte in den Ordner maps.',
    ],
    'source-update' => [
        'title' => 'Es gibt eine neuere Version des Spiels',
        'do' => 'Spieler mit der neuen Version können nicht mehr beitreten. Starte den Server neu, damit er sich aktualisiert.',
    ],
    'source-token' => [
        'title' => 'Es ist kein Steam-Token gesetzt',
        'do' => 'Ohne Token steht der Server vielleicht nicht in der Liste oder ist nur im lokalen Netz erreichbar. Erstelle eines unter steamcommunity.com/dev/managegameservers.',
    ],
    'sourcemod-plugin' => [
        'title' => 'Das SourceMod-Plugin :plugin lädt nicht',
        'do' => 'SourceMod sagt: :why. Aktualisiere das Plugin oder installiere, was es verlangt.',
    ],
    'umod-compile' => [
        'title' => 'Das Plugin :plugin passt nicht zu dieser Version',
        'do' => 'Es ließ sich nicht übersetzen: :why. Meist wurde das Spiel aktualisiert. Suche eine neuere Version des Plugins.',
    ],
    'umod-needs' => [
        'title' => 'Das Plugin :plugin braucht ein weiteres Plugin: :missing',
        'do' => 'Lege :missing in denselben Ordner wie das Plugin. Es wird von selbst geladen.',
    ],
    'umod-hook' => [
        'title' => 'Das Plugin :plugin hat einen Fehler',
        'do' => 'Es scheiterte bei :hook. Aktualisiere es und schicke dem Autor diese Zeilen, wenn es bleibt.',
    ],
    'umod-start' => [
        'title' => 'Das Plugin :plugin ist beim Start gescheitert',
        'do' => 'Oft passen seine Einstellungen nicht mehr. Benenne seine Datei im Ordner config um, lade es neu und trage deine Einstellungen wieder ein.',
    ],
    'fivem-key' => [
        'title' => 'Der Lizenzschlüssel von FiveM wird nicht angenommen',
        'do' => 'Prüfe, ob in sv_licenseKey in der server.cfg Zeichen fehlen. Ist er vollständig, erstelle unter portal.cfx.re einen neuen und trage ihn dort ein.',
    ],
    'fivem-no-resource' => [
        'title' => 'Die Ressource :resource ist nicht da',
        'do' => 'Prüfe den Namen in server.cfg. Es muss der Name des Ordners in resources sein, und in diesem Ordner muss eine fxmanifest.lua liegen.',
    ],
    'fivem-resource' => [
        'title' => 'Die Ressource :resource konnte nicht starten',
        'do' => 'Die Zeilen darüber sagen, warum, oft fehlt eine Abhängigkeit. Starte in server.cfg vorher, was sie braucht.',
    ],
    'fivem-script' => [
        'title' => 'Die Ressource :resource hat einen Fehler',
        'do' => 'In :file: :why. Fehlt dort der Name einer anderen Ressource, starte diese in server.cfg zuerst.',
    ],
    'node-module' => [
        'title' => 'Das Paket :module ist nicht installiert',
        'do' => 'Trage es in package.json ein und lass npm install laufen, meist durch einen Neustart oder eine neue Installation.',
    ],
    'python-module' => [
        'title' => 'Das Python-Paket :module ist nicht installiert',
        'do' => 'Trage es in requirements.txt ein und starte den Server neu.',
    ],
    'bot-token' => [
        'title' => 'Das Token des Bots stimmt nicht',
        'do' => 'Kopiere ein neues von der Entwicklerseite deines Bots und trage es in den Einstellungen ein. Schicke es niemals jemandem.',
    ],
    'bot-intents' => [
        'title' => 'Der Bot verlangt Rechte, die nicht eingeschaltet sind',
        'do' => 'Schalte die privilegierten Intents auf der Entwicklerseite des Bots ein oder nimm sie aus dem Code.',
    ],
];
