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
    'java-need' => [
        'title' => 'Java ist zu alt: :program braucht Java :need',
        'do' => 'Wähle auf der Seite Start das Image mit Java :need und starte den Server wieder.',
    ],
    'java-reader' => [
        'title' => 'Ein Programm, das Java-Dateien liest, kennt Java :need noch nicht',
        'do' => 'Ein Plugin, eine Mod oder das Java des Servers ist neuer als das Programm, das es liest. Aktualisiere das Plugin, das in den Zeilen daneben steht, oder wähle auf der Seite Start ein älteres Java-Image.',
    ],
    'java-heap' => [
        'title' => 'Die Speicherangaben für Java ergeben keinen Sinn',
        'do' => 'Sieh dir -Xms und -Xmx im Startbefehl auf der Seite Start an. Beide brauchen eine echte Größe wie 2048M, und -Xms darf nicht größer sein als -Xmx.',
    ],
    'java-collector' => [
        'title' => 'Der Startbefehl wählt zwei Speicherbereiniger zugleich',
        'do' => 'Java nimmt nur eine der Optionen, die mit -XX:+Use beginnen und mit GC enden. Lass eine davon im Startbefehl und nimm die anderen heraus.',
    ],
    'java-experimental' => [
        'title' => 'Java will für die Option :flag eine Erlaubnis',
        'do' => 'Setze im Startbefehl -XX:+UnlockExperimentalVMOptions davor oder nimm :flag heraus.',
    ],
    'java-class' => [
        'title' => 'Java findet das Programm :class nicht',
        'do' => 'Java hielt :class für den Namen des Programms. Oft steht im Startbefehl ein Leerzeichen an der falschen Stelle, oder vor der Datei fehlt -jar. Berichtige das auf der Seite Start.',
    ],
    'java-args' => [
        'title' => 'Die Datei mit den Startoptionen fehlt: :file',
        'do' => 'Der Startbefehl liest seine Optionen aus dieser Datei. Bei Forge und NeoForge legt sie der Installer an: Installiere den Server neu oder berichtige den Pfad auf der Seite Start.',
    ],
    'java-agent' => [
        'title' => 'Ein Hilfsprogramm im Startbefehl fehlt oder ist beschädigt: :file',
        'do' => 'Es steht im Startbefehl hinter -javaagent. Lade die Datei neu hoch oder nimm diese Option heraus.',
    ],
    'java-stack' => [
        'title' => 'Ein Teil des Servers rief sich endlos selbst auf',
        'do' => 'Das ist ein Fehler in einem Plugin, einer Mod oder einem Datenpaket. Die Zeilen darunter nennen es. Aktualisiere es oder nimm heraus, was du zuletzt hinzugefügt hast.',
    ],
    'zip-broken' => [
        'title' => 'Eine gepackte Datei ist beschädigt oder unvollständig hochgeladen',
        'do' => 'Ein jar oder zip endet zu früh. Die Zeilen daneben nennen die Datei. Lösche sie und lade sie neu.',
    ],
    'certificate' => [
        'title' => 'Der Gegenseite einer sicheren Verbindung war nicht zu trauen',
        'do' => 'Das Zertifikat dieser Adresse ist selbst gemacht, abgelaufen oder neuer als die Liste, die dieses Image kennt. Prüfe die Adresse und wähle auf der Seite Start ein neueres Image. Schalte die Prüfung nicht ab.',
    ],
    'open-files' => [
        'title' => 'Der Server hält zu viele Dateien offen',
        'do' => 'Starte ihn neu. Kommt es nach einiger Zeit wieder, öffnet ein Plugin oder Skript Dateien und schließt sie nie; sonst kann der Besitzer des Panels die Grenze der Node erhöhen.',
    ],
    'program-missing' => [
        'title' => 'Das Programm :file ist nicht da',
        'do' => 'Die Installation wurde nicht fertig, oder der Name im Startbefehl stimmt nicht. Sieh in den Dateien nach dem richtigen Namen oder installiere den Server neu.',
    ],
    'command-missing' => [
        'title' => 'Dieses Image hat kein Programm namens :command',
        'do' => 'Es ist im Startbefehl falsch geschrieben, oder das Image auf der Seite Start passt nicht zu diesem Server.',
    ],
    'script-lines' => [
        'title' => 'Das Skript :file lässt sich nicht starten',
        'do' => 'Meist wurde es unter Windows gespeichert, und seine Zeilen enden anders. Speichere es mit Unix-Zeilenenden (LF) oder prüfe die erste Zeile, die das Programm nennt, das es ausführt.',
    ],
    'program-crash' => [
        'title' => 'Das Programm ist abgestürzt (segmentation fault)',
        'do' => 'Das Programm selbst ging kaputt, nicht eine Einstellung. Begann es nach einer Änderung, nimm sie zurück: die letzte Mod, das letzte Plugin oder Update. Sind vielleicht Dateien beschädigt, installiere den Server neu.',
    ],
    'cpu-old' => [
        'title' => 'Der Prozessor dieser Maschine kennt einen Befehl des Programms nicht',
        'do' => 'Das Programm wurde für einen neueren Prozessor gebaut. Frage den Besitzer des Panels nach einer Maschine mit einem neueren, oder ob eine virtuelle Maschine einen Teil davon verbirgt.',
    ],
    'read-only' => [
        'title' => 'Der Server darf nicht nach :file schreiben',
        'do' => 'Ein Server darf nur in seinem eigenen Ordner /home/container schreiben. Berichtige den Pfad in den Einstellungen. Liegt :file in diesem Ordner, muss der Besitzer des Panels die Festplatte der Node ansehen.',
    ],
    'node-file' => [
        'title' => 'Die Datei :file ist nicht da',
        'do' => 'Ist das die Datei, mit der der Server startet, berichtige ihren Namen auf der Seite Start oder lade sie hoch. Sonst fehlt eine Datei des Programms: Lade das Programm noch einmal ganz hoch.',
    ],
    'node-package' => [
        'title' => 'Die Datei package.json ist nicht da',
        'do' => 'npm braucht sie, um das Programm zu kennen. Wahrscheinlich fehlen deine Dateien oder liegen einen Ordner zu tief. package.json muss direkt im Ordner des Servers liegen.',
    ],
    'node-script' => [
        'title' => 'package.json sagt nicht, was :script bedeutet',
        'do' => 'Ergänze unter "scripts" in package.json eine Zeile für :script, zum Beispiel "node index.js", oder starte die Datei selbst über die Seite Start.',
    ],
    'node-kind' => [
        'title' => 'Das Programm mischt die zwei Arten von Node.js-Modulen',
        'do' => 'Für Dateien mit import trage "type": "module" in package.json ein oder nenne sie .mjs. Liegt es an einem Paket, nutze dafür import statt require oder installiere eine ältere Version davon.',
    ],
    'node-syntax' => [
        'title' => 'Ein Skript hat einen Schreibfehler: :why',
        'do' => 'Die Zeilen darüber nennen Datei und Stelle. Oft fehlt eine Klammer, ein Komma oder ein Anführungszeichen. Ist der Code nicht von dir, ist vielleicht Node.js zu alt dafür.',
    ],
    'json-broken' => [
        'title' => 'Eine Einstellungsdatei in JSON hat einen Schreibfehler',
        'do' => 'Die Zeile sagt, wo. In JSON steht jeder Name in doppelten Anführungszeichen, und nach dem letzten Eintrag kommt kein Komma. Kam der Text aus dem Internet, hat die Gegenseite vielleicht etwas anderes geantwortet.',
    ],
    'node-memory' => [
        'title' => 'Node.js ist der Speicher ausgegangen',
        'do' => 'Gib dem Server mehr Speicher. Ist seine Grenze schon hoch, erhöhe die von Node.js mit --max-old-space-size im Startbefehl. Füllt er sich immer wieder, behält das Programm Dinge, die es nicht mehr braucht.',
    ],
    'node-version' => [
        'title' => 'Ein Paket braucht eine andere Version von Node.js: :need',
        'do' => 'Wähle auf der Seite Start ein Image mit passendem Node.js oder installiere eine ältere Version des Pakets.',
    ],
    'node-undefined' => [
        'title' => 'Ein Skript griff auf etwas zu, das nicht da war: :name',
        'do' => 'Es erwartete einen Wert und bekam keinen, oft eine nicht ausgefüllte Einstellung oder eine ausgebliebene Antwort. Die erste Zeile darunter, die eine deiner Dateien nennt, ist die Stelle.',
    ],
    'service-away' => [
        'title' => 'Unter :at antwortet niemand',
        'do' => 'Das Programm wollte dort mit einem anderen sprechen. Prüfe Adresse und Port in den Einstellungen und ob das andere Programm läuft. In einem Server meinen localhost und 127.0.0.1 den Server selbst.',
    ],
    'python-file' => [
        'title' => 'Die Startdatei :file ist nicht da',
        'do' => 'Berichtige den Namen der Datei auf der Seite Start oder lade sie hoch. Groß- und Kleinschreibung zählt.',
    ],
    'python-syntax' => [
        'title' => 'Eine Python-Datei hat einen Schreibfehler: :why',
        'do' => 'Die Zeilen darüber nennen Datei und Zeile. Achte auf die Leerzeichen am Anfang der Zeilen: Python nimmt Tabs und Leerzeichen nicht gemischt. Sehr alter Code ist für Python 2 geschrieben und muss ersetzt werden.',
    ],
    'python-setting' => [
        'title' => 'Dem Programm fehlt die Einstellung :name',
        'do' => 'Es erwartet eine Variable mit diesem Namen. Trage sie auf der Seite Start ein oder in der Datei .env, wenn das Programm eine liest.',
    ],
    'file-absent' => [
        'title' => 'Das Programm suchte eine Datei, die nicht da ist: :file',
        'do' => 'Oft ist es die Datei mit den Einstellungen, und ein Beispiel liegt daneben. Kopiere das Beispiel, gib ihm den richtigen Namen und fülle es aus.',
    ],
    'python-name' => [
        'title' => 'Das Paket :module hat kein :name',
        'do' => 'Zwei Versionen passen nicht zusammen: Das Programm wurde für eine andere Version von :module geschrieben. Trage die nötige Version in requirements.txt ein. Heißt eine deiner Dateien wie das Paket, benenne sie um.',
    ],
    'python-memory' => [
        'title' => 'Python ist der Speicher ausgegangen',
        'do' => 'Gib dem Server mehr Speicher oder lass das Programm weniger auf einmal bearbeiten.',
    ],
    'python-list' => [
        'title' => 'Die Liste der Pakete :file ist nicht da',
        'do' => 'pip liest daraus, was zu installieren ist. Lade sie hoch, trage auf der Seite Start den richtigen Namen ein oder lege eine leere an, wenn das Programm keine Pakete braucht.',
    ],
    'python-package' => [
        'title' => 'pip fand kein passendes Paket :package',
        'do' => 'Name oder Version in requirements.txt stimmen nicht, oder es gibt keines für diese Python-Version. Prüfe es auf pypi.org oder wähle auf der Seite Start ein anderes Python-Image.',
    ],
    'python-loop' => [
        'title' => 'Eine Python-Funktion rief sich endlos selbst auf',
        'do' => 'Die Zeilen darüber wiederholen die Stelle. Dort muss das Programm berichtigt werden; ist es nicht deins, aktualisiere es.',
    ],
    'node-none' => [
        'title' => 'npm kennt das Paket :package nicht',
        'do' => 'Der Name ist wohl falsch geschrieben, oder das Paket wurde zurückgezogen oder ist privat. Berichtige ihn in package.json oder in der Liste der Pakete auf der Seite Start.',
    ],
    'mod-java' => [
        'title' => 'Die Mod :mod braucht Java :need, es läuft Version :have',
        'do' => 'Wähle auf der Seite Start das Image mit Java :need und starte den Server wieder.',
    ],
    'mod-game' => [
        'title' => 'Die Mod :mod ist für eine andere Version von Minecraft gemacht',
        'do' => 'Der Server läuft mit :have, die Mod will :need. Nimm die Datei der Mod für :have oder entferne sie aus dem Ordner mods.',
    ],
    'client-details' => [
        'title' => 'Ein Spieler kam am Proxy vorbei, oder der Proxy hat ein anderes Geheimnis',
        'do' => 'Dieser Server nimmt nur Spieler, die über seinen Proxy kommen. Lass sie die Adresse des Proxys nutzen. Tun sie das schon, stimmt das Geheimnis in den Einstellungen des Servers nicht mit forwarding.secret des Proxys überein.',
    ],
    'client-session' => [
        'title' => 'Die Anmeldung von :player war nicht gültig',
        'do' => 'Der Spieler soll das Spiel und den Launcher schließen, wieder öffnen und sich anmelden. Eine Kopie des Spiels ohne Konto kommt nicht auf einen Server, der Konten prüft.',
    ],
    'proxy-server' => [
        'title' => 'Der Proxy erreicht den Server :name nicht',
        'do' => 'Sieh nach, ob :name läuft und ob Adresse und Port in den Einstellungen des Proxys stimmen. Zwischen zwei Servern eines Panels gilt die Adresse von der Seite Netzwerk, nicht localhost.',
    ],
    'crash-entity' => [
        'title' => 'Ein Ding in der Welt bringt den Server zum Absturz (:what)',
        'do' => 'Der Absturzbericht nennt es mit seinem Ort unter "Entity Type" oder "Block". Aktualisiere die Mod, zu der es gehört. Mach ein Backup der Welt, bevor etwas daraus entfernt wird.',
    ],
    'crash-report' => [
        'title' => 'Minecraft ist abgestürzt und hat den Grund aufgeschrieben',
        'do' => 'Öffne :file hier in den Protokollen. Die ersten Zeilen sagen, was es gerade tat, und Namen von Mods oder Plugins darin zeigen, wo zu suchen ist.',
    ],
    'fivem-hitch' => [
        'title' => 'Der Server stand immer wieder kurz still, zuletzt :ms ms',
        'do' => 'Spieler merken das als Ruckeln. Oft braucht eine Ressource zu lange oder wartet auf die Datenbank. Suche im Spiel mit dem Befehl resmon die, die am meisten Zeit nimmt.',
    ],
    'fivem-parse' => [
        'title' => 'Ein Skript der Ressource :resource hat einen Schreibfehler',
        'do' => 'In :file: :why. Nimm deine letzte Änderung dort zurück oder lade die Ressource neu hoch.',
    ],
    'fivem-needs' => [
        'title' => 'Die Ressource :resource braucht :need, das nicht da ist',
        'do' => 'Lege :need in den Ordner resources und starte es in server.cfg vor :resource.',
    ],
    'factorio-newer' => [
        'title' => 'Der Spielstand stammt aus einem neueren Factorio (:saved), der Server hat :have',
        'do' => 'Factorio kann neuere Spielstände nicht öffnen. Aktualisiere den Server auf :saved oder später oder nimm einen älteren Spielstand.',
    ],
    'factorio-mod' => [
        'title' => 'Die Factorio-Mod :mod hat einen Fehler',
        'do' => 'Aktualisiere :mod und die Mods, auf denen sie aufbaut. Hilft das nicht, setze sie in mods/mod-list.json auf false und starte neu; Dinge der Mod verschwinden von der Karte, also mach vorher ein Backup.',
    ],
    'factorio-map' => [
        'title' => 'Factorio kann diesen Spielstand nicht betreiben: :why',
        'do' => 'Versuche einen Autosave aus dem Ordner saves. Wurden seitdem Mods geändert, hole die zurück, mit denen er entstand.',
    ],
    'zomboid-download' => [
        'title' => 'Steam lieferte den Workshop-Inhalt :item nicht (Code :code)',
        'do' => 'Starte den Server noch einmal. Bleibt es, wurde der Inhalt vielleicht aus dem Workshop entfernt oder ist privat: Sieh auf seiner Seite nach und nimm die Nummer aus WorkshopItems, wenn er weg ist.',
    ],
    'zomboid-mod' => [
        'title' => 'Die Project-Zomboid-Mod :mod ist nicht da',
        'do' => 'In den Einstellungen gehören zwei Listen zusammen: WorkshopItems enthält die Nummer ihrer Workshop-Seite, Mods den Namen :mod. Prüfe, ob beides eingetragen ist.',
    ],
    'zomboid-password' => [
        'title' => 'Project Zomboid wartet auf ein Passwort für seinen Administrator',
        'do' => 'Es fragt einmal beim ersten Start und macht erst nach der Antwort weiter. Trage das Admin-Passwort auf der Seite Start ein oder tippe es zweimal in die Konsole.',
    ],
    'zomboid-world' => [
        'title' => 'Die Welt passt nicht mehr zu den Mods',
        'do' => 'Project Zomboid merkt sich in der Welt, welche Gegenstände es gibt. Seitdem fehlt eine Mod oder ist kaputt. Hole die Mods zurück, mit denen die Welt entstand, oder ein Backup von vor der Änderung.',
    ],
    'unreal-crash' => [
        'title' => 'Der Spielserver ist abgestürzt (Signal :signal)',
        'do' => 'Die Zeilen darüber sagen, was er gerade tat. Nimm zuerst zurück, was sich zuletzt geändert hat: eine Mod, eine Einstellung oder ein Update. Ohne Änderung prüfe die Spieldateien, indem du nach einem Backup neu installierst.',
    ],
    'unreal-memory' => [
        'title' => 'Dem Spielserver ist der Speicher ausgegangen',
        'do' => 'Er wollte :bytes Bytes mehr und bekam keine. Gib dem Server mehr Speicher. Solche Server wachsen mit der Größe der Welt und mit der Zeit, ein täglicher Neustart hilft also auch.',
    ],
    'unreal-fatal' => [
        'title' => 'Der Spielserver gab mit einem eigenen Fehler auf (:file, Zeile :line)',
        'do' => 'Die nächste Zeile sagt, was er nicht konnte. Nennt sie eine Datei des Spiels oder einer Mod, ist diese beschädigt oder passt nicht zur Version: Aktualisiere die Mods und den Server.',
    ],
    'terraria-world' => [
        'title' => 'Terraria kann die Welt nicht öffnen',
        'do' => 'Die Weltdatei ist beschädigt, oder sie entstand mit einem neueren Terraria oder anderen Mods. Prüfe den Namen der Welt in den Einstellungen und hole ein Backup zurück, wenn die Datei selbst kaputt ist.',
    ],
    'dotnet' => [
        'title' => 'Dieses Image hat kein passendes .NET',
        'do' => 'Die Zeilen darunter nennen nach "Framework:" die Version, die das Programm braucht. Wähle auf der Seite Start ein Image mit dieser Version.',
    ],
    'dotnet-icu' => [
        'title' => '.NET fehlen seine Tabellen für Sprachen',
        'do' => 'Setze für den Server die Variable DOTNET_SYSTEM_GLOBALIZATION_INVARIANT auf 1 oder wähle ein Image, das ICU mitbringt. Ein Administrator kann die Variable im Egg ergänzen.',
    ],
    'steam-slow' => [
        'title' => 'Steam hat nicht rechtzeitig geantwortet',
        'do' => 'Starte den Server in einigen Minuten noch einmal. Haben andere Server des Panels es auch, gibt es Ärger bei Steam oder im Netz der Node.',
    ],
    'steam-limit' => [
        'title' => 'Steam lehnt Anmeldungen eine Weile ab, es waren zu viele',
        'do' => 'Stoppe den Server und warte etwa eine Stunde; jeder neue Versuch verlängert es. Lässt sich das Spiel ohne Konto laden, lass den Steam-Benutzer auf der Seite Start leer.',
    ],
];
