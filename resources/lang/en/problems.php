<?php

// What a rule of data/rules.json found, and what to do about it.
return [
    'port-taken' => [
        'title' => 'The port is already in use',
        'do' => 'Another program holds the port this server wants. Stop the other server, or give this one another port on the page Network and restart it.',
    ],
    'address-wrong' => [
        'title' => 'The server wants an address this machine does not have',
        'do' => 'Remove the address from its settings (for Minecraft: leave server-ip in server.properties empty) and start it again.',
    ],
    'memory-java' => [
        'title' => 'Java ran out of memory',
        'do' => 'The server needed more memory than Java may use. Give it more memory, or run fewer plugins, mods and loaded chunks. If it happens again after some hours, one plugin may be filling the memory.',
    ],
    'memory-metaspace' => [
        'title' => 'Java has no room left for its classes',
        'do' => 'Very many plugins or mods are loaded. Remove the limit -XX:MaxMetaspaceSize from the start command or raise it, and restart instead of reloading.',
    ],
    'memory-threads' => [
        'title' => 'The server may not start more threads',
        'do' => 'Something starts threads without end, or the server has reached the limit of its node. Restart it. If it comes back, ask the owner of the panel to raise the process limit.',
    ],
    'memory-start' => [
        'title' => 'Java asks for more memory than there is',
        'do' => 'Java could not reserve its memory at the start. Lower -Xms and -Xmx in the start command, or give the server more memory.',
    ],
    'memory-killed' => [
        'title' => 'The server was ended because it used more memory than it may',
        'do' => 'Give it more memory, or leave Java some air: -Xmx should be clearly below the limit of the server.',
    ],
    'java-flag' => [
        'title' => 'Java does not know the option :flag',
        'do' => 'It was removed in newer versions of Java or is misspelled. Take it out of the start command.',
    ],
    'java-old' => [
        'title' => 'Java is too old: version :need is needed, version :have is running',
        'do' => 'Choose the image with Java :need on the page Startup and start the server again.',
    ],
    'java-new' => [
        'title' => 'Java is too new for this server version',
        'do' => 'It runs with Java :need at most. Choose an older Java image on the page Startup, or update the server.',
    ],
    'jar-missing' => [
        'title' => 'The program file :file is not there',
        'do' => 'Look in the files for the real name and enter it on the page Startup, or install the server again.',
    ],
    'jar-broken' => [
        'title' => 'The program file :file is damaged',
        'do' => 'The download was probably cut off. Delete the file and download it again.',
    ],
    'jar-web' => [
        'title' => 'The program file :file is a web page',
        'do' => 'The download address of the egg answered with a web page, and it was saved instead of the program. Choose the software and version on the page Versions, which fetches the program itself. An administrator has to correct the egg, or installing again saves the same page.',
        'do_alone' => 'An administrator has to correct the download address of the egg. Installing again before that saves the same page.',
    ],
    'jar-no-program' => [
        'title' => ':file is not a program that can be started',
        'do' => 'This is often a plugin, a mod or an installer. Enter the file of the server itself on the page Startup.',
    ],
    'java-crash' => [
        'title' => 'Java itself crashed',
        'do' => 'This is not a normal error of a plugin. Look at the newest file named hs_err_pid. Another Java version often helps; if it happens again and again, have the memory of the machine checked.',
    ],
    'eula' => [
        'title' => 'The licence of Minecraft has not been accepted',
        'do' => 'Read it at aka.ms/MinecraftEULA. If you agree, set eula=true in the file eula.txt and start the server again.',
    ],
    'world-locked' => [
        'title' => 'The world is already open somewhere else',
        'do' => 'Another run of this server still holds it. Stop the server completely, wait a moment and start it again. Never let two servers use the same world.',
    ],
    'world-newer' => [
        'title' => 'The world was saved by a newer version of Minecraft',
        'do' => 'Going back to an older version damages worlds. Use the newer version again, or bring back a backup from before the update.',
    ],
    'world-broken' => [
        'title' => 'Parts of the world are damaged',
        'do' => 'Stop the server and make a backup now. Then bring back an older backup, or for level.dat rename level.dat_old to level.dat.',
    ],
    'datapack' => [
        'title' => 'A data pack keeps the world from loading',
        'do' => 'Take the data pack you added last out of world/datapacks and start again. Data packs have to fit the version of Minecraft.',
    ],
    'watchdog' => [
        'title' => 'The server hung and was ended',
        'do' => 'One tick took too long. The lines below the message show what it was doing; a plugin or mod named there is the likely cause.',
    ],
    'too-slow' => [
        'title' => 'The server cannot keep up',
        'do' => 'It fell behind several times, players notice this as lag. Lower view-distance and simulation-distance, and look for plugins, farms or many animals that take the time.',
    ],
    'plugin-twice' => [
        'title' => 'The plugin :plugin is there twice',
        'do' => ':first and :second are the same plugin. Delete the older file and restart.',
    ],
    'plugin-needs' => [
        'title' => ':plugin needs another plugin: :missing',
        'do' => 'Install :missing in a version that fits, then restart.',
    ],
    'plugin-circle' => [
        'title' => 'Plugins wait for each other in a circle',
        'do' => 'Each one wants to start after the other. The lines below name them. Update them or remove one of them.',
    ],
    'plugin-no-info' => [
        'title' => 'A file in plugins is not a plugin for this server',
        'do' => 'It has no valid plugin.yml. It may be a mod, a plugin for a proxy, or a broken download.',
    ],
    'plugin-api' => [
        'title' => 'A plugin is made for a newer version (:version)',
        'do' => 'Update the server to that version, or install an older version of the plugin.',
    ],
    'plugin-java' => [
        'title' => 'The plugin file :file could not be loaded',
        'do' => 'The line below it says why. Look for a version of the plugin made for your version of the server.',
    ],
    'plugin-start' => [
        'title' => ':plugin failed while starting',
        'do' => 'The plugin is switched off now. Update it first. If the cause names a setting or a database, correct that in the folder of the plugin.',
    ],
    'plugin-event' => [
        'title' => ':plugin has an error',
        'do' => 'It failed while handling :event. The server runs on. Update the plugin, and send its author these lines if it stays.',
    ],
    'plugin-command' => [
        'title' => 'The command :command of :plugin fails',
        'do' => 'Update the plugin, check its settings, and send its author these lines if it stays.',
    ],
    'plugin-task' => [
        'title' => ':plugin fails in the background',
        'do' => 'A task of the plugin ended with an error. Update it, and send its author these lines if it stays.',
    ],
    'plugin-old' => [
        'title' => 'A plugin is made for another version of Minecraft',
        'do' => 'It was built for :version and uses inner parts that are gone. The lines below name it. Install a version for yours.',
    ],
    'config-broken' => [
        'title' => 'A settings file cannot be read',
        'do' => 'There is a mistake in its spelling, often a tab, a missing quote or a wrong indent. The message names the line. Correct it and restart.',
    ],
    'mod-needs' => [
        'title' => 'The mod :mod needs something that is missing',
        'do' => 'It needs :need. Install it into the folder mods and start again.',
    ],
    'mod-wrong-version' => [
        'title' => 'The mod :mod needs another version',
        'do' => 'It needs :need, but :have is installed. Change the version of one of the two.',
    ],
    'mod-conflict' => [
        'title' => 'The mod :mod does not go together with another one',
        'do' => 'It refuses :other. Remove one of the two or look for newer versions.',
    ],
    'mod-needs-forge' => [
        'title' => 'The mod :mod needs :need, which is missing',
        'do' => 'Install :need (versions :range) into the folder mods and start again.',
    ],
    'mod-wrong-forge' => [
        'title' => 'The mod :mod needs another version of :need',
        'do' => 'It needs :range, but :have is installed. Change the version of one of the two.',
    ],
    'mod-twice' => [
        'title' => 'A mod is there twice',
        'do' => 'Two files in the folder mods hold the same mod. The message names them. Delete the older one.',
    ],
    'mod-client' => [
        'title' => 'A mod for players is on the server',
        'do' => 'It only works in the game itself, such as maps, shaders and menus. The lines below name it. Remove it from the folder mods.',
    ],
    'mod-mixin' => [
        'title' => 'The mod :mod does not fit',
        'do' => 'It could not change the game the way it wants to. Update it, or remove mods that change the same thing.',
    ],
    'client-old' => [
        'title' => 'A player has an older version of the game',
        'do' => 'The server wants version :version. The player has to choose it in the launcher, or you install ViaBackwards together with ViaVersion.',
    ],
    'client-new' => [
        'title' => 'A player has a newer version of the game',
        'do' => 'The server is still on :version. The player has to choose that version in the launcher, or you update the server or install ViaVersion.',
    ],
    'sign-in-service' => [
        'title' => 'The sign-in service of Minecraft did not answer',
        'do' => 'Players cannot be checked, so they cannot join. This usually passes by itself. If it stays, check whether the server can reach the internet.',
    ],
    'proxy-bungee' => [
        'title' => 'Players have to join through the proxy',
        'do' => 'This server only lets players in who come through BungeeCord. Join with the address of the proxy, not of this server. If you already do, set ip_forward: true in the config.yml of BungeeCord and restart the proxy.',
    ],
    'proxy-velocity' => [
        'title' => 'This server only accepts players who come through Velocity',
        'do' => 'Join through the address of the proxy. If you do, check that the forwarding mode is modern and the secret is the same on both sides.',
    ],
    'disk-full' => [
        'title' => 'The disk is full',
        'do' => 'The server cannot save any more. Delete old backups, logs or worlds, or raise the disk limit, and only then start it again.',
    ],
    'no-rights' => [
        'title' => 'The server may not use :file',
        'do' => 'The file belongs to somebody else or is locked. Restart the server, which sets the owner again, or change the permissions in the file manager.',
    ],
    'no-names' => [
        'title' => 'The server could not find an address on the internet',
        'do' => 'The name lookup failed. Usually this passes by itself. If it stays, the owner of the panel has to check the DNS of the node.',
    ],
    'library-missing' => [
        'title' => 'A system library is missing: :file',
        'do' => 'The image of this server does not hold it. Choose another image on the page Startup or tell the owner of the panel.',
    ],
    'library-old' => [
        'title' => 'The image is too old for this program',
        'do' => 'The program needs :version. Choose a newer image on the page Startup or tell the owner of the panel.',
    ],
    'wrong-machine' => [
        'title' => 'This program is made for another kind of processor',
        'do' => 'For example a program for x86 on an ARM machine. Get the version for the processor of this node.',
    ],
    'sqlite-busy' => [
        'title' => 'A database file is locked',
        'do' => 'Two programs or plugins use it at once. Restart the server. If it stays, change that plugin to MySQL.',
    ],
    'database-sign-in' => [
        'title' => 'The database refuses the user :user',
        'do' => 'User name, password or allowed address are wrong. Compare the settings with the page Databases.',
    ],
    'database-away' => [
        'title' => 'The database does not answer',
        'do' => 'Check the address and port in the settings, and whether the database runs. Inside a server, localhost means the server itself.',
    ],
    'database-many' => [
        'title' => 'The database has too many open connections',
        'do' => 'Lower the pool size in the settings of the plugins, or raise the limit of the database.',
    ],
    'steam-disk' => [
        'title' => 'Steam has no room for the download',
        'do' => 'Error 0x202 of app :app usually means too little disk space. An update can need almost twice the size of the game. Free some space and install again.',
    ],
    'steam-failed' => [
        'title' => 'Steam could not finish the update',
        'do' => 'App :app stopped with the state :code. Start it again. If it stays, make a backup first, then delete the folder steamapps and install the server again. Steam\'s notes about the download and the workshop content go with that folder and are loaded anew; installing may also overwrite files you changed.',
    ],
    'steam-sign-in' => [
        'title' => 'Steam does not hand out this program without an account',
        'do' => 'App :app needs a Steam account that owns the game. Enter one in the settings of the server if the egg offers it.',
    ],
    'source-map' => [
        'title' => 'The map :map is not there',
        'do' => 'Check the spelling in the start command, or download the map into the folder maps.',
    ],
    'source-update' => [
        'title' => 'A newer version of the game is out',
        'do' => 'Players with the new version cannot join any more. Restart the server so that it updates.',
    ],
    'source-token' => [
        'title' => 'No Steam token is set',
        'do' => 'Without one the server may not be listed or only reachable in the local network. Create a token at steamcommunity.com/dev/managegameservers.',
    ],
    'sourcemod-plugin' => [
        'title' => 'The SourceMod plugin :plugin does not load',
        'do' => 'SourceMod says: :why. Update the plugin or install what it asks for.',
    ],
    'umod-compile' => [
        'title' => 'The plugin :plugin does not fit this version',
        'do' => 'It could not be compiled: :why. Usually the game was updated. Look for a newer version of the plugin.',
    ],
    'umod-needs' => [
        'title' => 'The plugin :plugin needs another plugin: :missing',
        'do' => 'Put :missing into the same folder as the plugin. It is loaded by itself.',
    ],
    'umod-hook' => [
        'title' => 'The plugin :plugin has an error',
        'do' => 'It failed at :hook. Update it, and send its author these lines if it stays.',
    ],
    'umod-start' => [
        'title' => 'The plugin :plugin failed while starting',
        'do' => 'Often its settings no longer fit. Rename its file in the folder config, load it again and enter your settings anew.',
    ],
    'fivem-key' => [
        'title' => 'The licence key of FiveM is not accepted',
        'do' => 'Check sv_licenseKey in server.cfg for missing characters. If it is complete, create a new key at portal.cfx.re and enter it there.',
    ],
    'fivem-no-resource' => [
        'title' => 'The resource :resource is not there',
        'do' => 'Check the name in server.cfg. It has to be the name of the folder in resources, and that folder needs an fxmanifest.lua.',
    ],
    'fivem-resource' => [
        'title' => 'The resource :resource could not start',
        'do' => 'The lines above it say why, often a missing dependency. Start what it needs before it in server.cfg.',
    ],
    'fivem-script' => [
        'title' => 'The resource :resource has an error',
        'do' => 'In :file: :why. If the name of another resource is missing there, start that one first in server.cfg.',
    ],
    'node-module' => [
        'title' => 'The package :module is not installed',
        'do' => 'Add it to package.json and let npm install run, usually by a restart or a new installation.',
    ],
    'python-module' => [
        'title' => 'The Python package :module is not installed',
        'do' => 'Add it to requirements.txt and restart the server.',
    ],
    'bot-token' => [
        'title' => 'The token of the bot is wrong',
        'do' => 'Copy a new one from the developer page of your bot and enter it in the settings. Never send it to anybody.',
    ],
    'bot-intents' => [
        'title' => 'The bot asks for rights that are not switched on',
        'do' => 'Switch on the privileged intents in the developer page of the bot, or leave them out of the code.',
    ],
    'java-need' => [
        'title' => 'Java is too old: :program needs Java :need',
        'do' => 'Choose the image with Java :need on the page Startup and start the server again.',
    ],
    'java-reader' => [
        'title' => 'A program that reads Java files does not know Java :need yet',
        'do' => 'A plugin or mod, or the Java the server runs with, is newer than the program that reads it. Update the plugin named in the lines around it, or choose an older Java image on the page Startup.',
    ],
    'java-heap' => [
        'title' => 'The memory settings of Java do not make sense',
        'do' => 'Look at -Xms and -Xmx in the start command on the page Startup. Both need a real size such as 2048M, and -Xms may not be larger than -Xmx.',
    ],
    'java-collector' => [
        'title' => 'The start command chooses two ways of cleaning memory at once',
        'do' => 'Java takes only one of the options that begin with -XX:+Use and end with GC. Leave one of them in the start command and remove the others.',
    ],
    'java-experimental' => [
        'title' => 'Java wants permission for the option :flag',
        'do' => 'Put -XX:+UnlockExperimentalVMOptions in front of it in the start command, or take :flag out.',
    ],
    'java-class' => [
        'title' => 'Java cannot find the program :class',
        'do' => 'Java took :class for the name of the program. Often a space is in the wrong place in the start command, or -jar is missing before the file. Correct it on the page Startup.',
    ],
    'java-args' => [
        'title' => 'The file with the start options is missing: :file',
        'do' => 'The start command reads its options from this file. With Forge and NeoForge the installer makes it: install the server again, or correct the path on the page Startup.',
    ],
    'java-agent' => [
        'title' => 'A helper program of the start command is missing or damaged: :file',
        'do' => 'It is named after -javaagent in the start command. Upload the file again, or take that option out.',
    ],
    'java-stack' => [
        'title' => 'A part of the server called itself without end',
        'do' => 'This is a fault in a plugin, a mod or a data pack. The lines below name it. Update it, or take out what you added last.',
    ],
    'zip-broken' => [
        'title' => 'A packed file is damaged or was not uploaded completely',
        'do' => 'A jar or zip ends too early. The lines around it name the file. Delete it and upload or download it again.',
    ],
    'certificate' => [
        'title' => 'The other side of a secure connection could not be trusted',
        'do' => 'The certificate of that address is self-made, has run out, or is newer than the list this image knows. Check the address, and choose a newer image on the page Startup. Do not switch the check off.',
    ],
    'open-files' => [
        'title' => 'The server holds too many files open',
        'do' => 'Restart it. If it comes back after some time, a plugin or script opens files and never closes them; otherwise the owner of the panel can raise the limit of the node.',
    ],
    'program-missing' => [
        'title' => 'The program :file is not there',
        'do' => 'The installation did not finish, or the name in the start command is wrong. Look in the files for the real name, or install the server again.',
    ],
    'command-missing' => [
        'title' => 'This image has no program called :command',
        'do' => 'It is misspelled in the start command, or the image on the page Startup is the wrong one for this server.',
    ],
    'script-lines' => [
        'title' => 'The script :file cannot be started',
        'do' => 'Most often it was saved on Windows and its lines end differently. Save it with Unix line ends (LF), or check the first line, which names the program that runs it.',
    ],
    'program-crash' => [
        'title' => 'The program crashed (segmentation fault)',
        'do' => 'The program itself broke, not a setting. If it began after a change, take that change back: the last mod, plugin or update. If the files may be damaged, install the server again.',
    ],
    'cpu-old' => [
        'title' => 'The processor of this machine does not know a command the program uses',
        'do' => 'The program was built for a newer processor. Ask the owner of the panel for a machine with a newer one, or whether a virtual machine hides part of it.',
    ],
    'read-only' => [
        'title' => 'The server may not write to :file',
        'do' => 'A server may only write inside its own folder, /home/container. Correct the path in the settings. If :file lies inside that folder, the owner of the panel has to look at the disk of the node.',
    ],
    'node-file' => [
        'title' => 'The file :file is not there',
        'do' => 'If this is the file the server starts with, correct its name on the page Startup or upload it. Otherwise a file of the program itself is missing: upload the program again completely.',
    ],
    'node-package' => [
        'title' => 'The file package.json is not there',
        'do' => 'npm needs it to know what the program is. Your files are probably missing or lie one folder too deep. package.json has to lie directly in the folder of the server.',
    ],
    'node-script' => [
        'title' => 'package.json does not say what :script means',
        'do' => 'Add a line for :script under "scripts" in package.json, for example "node index.js", or start the file itself on the page Startup.',
    ],
    'node-kind' => [
        'title' => 'The program mixes the two kinds of Node.js modules',
        'do' => 'For files that use import, put "type": "module" into package.json or name them .mjs. When a package is the cause, use import for it instead of require, or install an older version of it.',
    ],
    'node-syntax' => [
        'title' => 'A script has a typing mistake: :why',
        'do' => 'The lines above it name the file and the place. Often a bracket, a comma or a quotation mark is missing. If the code is not yours, the Node.js version may be too old for it.',
    ],
    'json-broken' => [
        'title' => 'A settings file in JSON has a typing mistake',
        'do' => 'The line says where. In JSON every name stands in double quotes, and there is no comma after the last entry. If the text came from the internet, the other side may have answered with something else.',
    ],
    'node-memory' => [
        'title' => 'Node.js ran out of memory',
        'do' => 'Give the server more memory. If its limit is already high, raise the one of Node.js with --max-old-space-size in the start command. If it fills up again and again, the program keeps things it no longer needs.',
    ],
    'node-version' => [
        'title' => 'A package needs another version of Node.js: :need',
        'do' => 'Choose an image with a fitting Node.js on the page Startup, or install an older version of the package.',
    ],
    'node-undefined' => [
        'title' => 'A script used something that was not there: :name',
        'do' => 'It expected a value and got none, often a setting that was not filled in or an answer that stayed away. The first line below that names a file of yours is the place.',
    ],
    'service-away' => [
        'title' => 'Nobody answers at :at',
        'do' => 'The program wanted to talk to another one there. Check the address and port in the settings, and that the other program runs. Inside a server localhost and 127.0.0.1 mean the server itself.',
    ],
    'python-file' => [
        'title' => 'The start file :file is not there',
        'do' => 'Correct the name of the file on the page Startup, or upload it. Capital and small letters count.',
    ],
    'python-syntax' => [
        'title' => 'A Python file has a typing mistake: :why',
        'do' => 'The lines above it name the file and the line. Watch the spaces at the beginning of the lines: Python does not take tabs and spaces mixed. Very old code is written for Python 2 and has to be replaced.',
    ],
    'python-setting' => [
        'title' => 'The program misses the setting :name',
        'do' => 'It expects a variable of that name. Fill it in on the page Startup, or in the file .env if the program reads one.',
    ],
    'file-absent' => [
        'title' => 'The program looked for a file that is not there: :file',
        'do' => 'Often it is the settings file, and an example of it lies beside it. Copy the example, give it the right name and fill it in.',
    ],
    'python-name' => [
        'title' => 'The package :module has no :name',
        'do' => 'Two versions do not fit together: the program was written for another version of :module. Write the version it needs into requirements.txt. If a file of yours has the same name as the package, rename it.',
    ],
    'python-memory' => [
        'title' => 'Python ran out of memory',
        'do' => 'Give the server more memory, or let the program work on less at once.',
    ],
    'python-list' => [
        'title' => 'The list of packages :file is not there',
        'do' => 'pip reads from it what to install. Upload it, write its real name on the page Startup, or make an empty one when the program needs no packages.',
    ],
    'python-package' => [
        'title' => 'pip found no fitting package :package',
        'do' => 'The name or version is wrong in requirements.txt, or there is none for this version of Python. Check it on pypi.org, or choose another Python image on the page Startup.',
    ],
    'python-loop' => [
        'title' => 'A Python function called itself without end',
        'do' => 'The lines above it repeat the place. The program needs a correction there; if it is not yours, update it.',
    ],
    'node-none' => [
        'title' => 'npm does not know the package :package',
        'do' => 'The name is probably misspelled, or the package was withdrawn or is private. Correct it in package.json or in the list of packages on the page Startup.',
    ],
    'mod-java' => [
        'title' => 'The mod :mod needs Java :need, version :have is running',
        'do' => 'Choose the image with Java :need on the page Startup and start the server again.',
    ],
    'mod-game' => [
        'title' => 'The mod :mod is made for another version of Minecraft',
        'do' => 'The server runs :have, the mod wants :need. Take the file of the mod made for :have, or remove it from the folder mods.',
    ],
    'client-details' => [
        'title' => 'A player came past the proxy or the proxy uses another secret',
        'do' => 'This server only takes players who come through its proxy. Let them join the address of the proxy. If they do, the secret in the settings of the server and in forwarding.secret of the proxy are not the same.',
    ],
    'client-session' => [
        'title' => 'The sign-in of :player was not valid',
        'do' => 'The player should close the game and the launcher, open them again and sign in. A copy of the game without an account cannot join a server that checks accounts.',
    ],
    'proxy-server' => [
        'title' => 'The proxy cannot reach the server :name',
        'do' => 'Look whether :name is running, and whether its address and port in the settings of the proxy are right. Between two servers of a panel use the address from the page Network, not localhost.',
    ],
    'crash-entity' => [
        'title' => 'One thing in the world makes the server crash (:what)',
        'do' => 'The crash report names it with its place, under "Entity Type" or "Block". Update the mod it belongs to. Make a backup of the world before anything is removed from it.',
    ],
    'crash-report' => [
        'title' => 'Minecraft crashed and wrote down why',
        'do' => 'Open :file here in Logs. The first lines say what it was doing, and names of mods or plugins in it show where to look.',
    ],
    'fivem-hitch' => [
        'title' => 'The server stood still for moments, the last time :ms ms',
        'do' => 'Players notice this as jerking. Often one resource takes too long or waits for the database. Look with the command resmon in the game for the one that uses the most time.',
    ],
    'fivem-parse' => [
        'title' => 'A script of the resource :resource has a typing mistake',
        'do' => 'In :file: :why. Take back your last change there, or upload the resource again.',
    ],
    'fivem-needs' => [
        'title' => 'The resource :resource needs :need, which is not there',
        'do' => 'Put :need into the folder resources, and start it before :resource in server.cfg.',
    ],
    'factorio-newer' => [
        'title' => 'The saved game is from a newer Factorio (:saved), the server has :have',
        'do' => 'Factorio cannot open newer saves. Update the server to :saved or later, or use an older save.',
    ],
    'factorio-mod' => [
        'title' => 'The Factorio mod :mod has a fault',
        'do' => 'Update :mod and the mods it builds on. If that does not help, set it to false in mods/mod-list.json and start again; things of the mod disappear from the map, so make a backup first.',
    ],
    'factorio-map' => [
        'title' => 'Factorio cannot run this saved game: :why',
        'do' => 'Try an autosave from the folder saves. If mods were changed since the save, bring back the ones it was made with.',
    ],
    'zomboid-download' => [
        'title' => 'Steam did not deliver the workshop item :item (code :code)',
        'do' => 'Start the server once more. If it stays, the item may have been removed from the workshop or made private: look at its page, and take the number out of WorkshopItems if it is gone.',
    ],
    'zomboid-mod' => [
        'title' => 'The Project Zomboid mod :mod is not there',
        'do' => 'Two lists belong together in the settings: WorkshopItems holds the number of its workshop page, Mods holds the name :mod. Check that both are filled in.',
    ],
    'zomboid-password' => [
        'title' => 'Project Zomboid waits for a password for its administrator',
        'do' => 'It asks once, at the first start, and goes on only after the answer. Fill in the admin password on the page Startup, or type it into the console twice.',
    ],
    'zomboid-world' => [
        'title' => 'The world does not fit the mods any more',
        'do' => 'Project Zomboid notes in the world which items exist. A mod is missing or broken since then. Bring back the mods the world was made with, or a backup from before the change.',
    ],
    'unreal-crash' => [
        'title' => 'The game server crashed (signal :signal)',
        'do' => 'The lines above it say what it was doing. First take back what changed last: a mod, a setting or an update. Without changes, check the game files by installing again after a backup.',
    ],
    'unreal-memory' => [
        'title' => 'The game server ran out of memory',
        'do' => 'It asked for :bytes bytes more and got none. Give the server more memory. Servers of this kind grow with the size of the world and with time, so a restart every day helps too.',
    ],
    'unreal-fatal' => [
        'title' => 'The game server gave up with an error of its own (:file, line :line)',
        'do' => 'The next line says what it could not do. When it names a file of the game or of a mod, that file is damaged or does not fit the version: update the mods and the server.',
    ],
    'terraria-world' => [
        'title' => 'Terraria cannot open the world',
        'do' => 'The world file is damaged, or it was made with a newer Terraria or with other mods. Check the name of the world in the settings, and bring back a backup if the file itself is broken.',
    ],
    'dotnet' => [
        'title' => 'This image has no fitting .NET',
        'do' => 'The lines below name the version the program needs, after "Framework:". Choose an image with that version on the page Startup.',
    ],
    'dotnet-icu' => [
        'title' => '.NET misses its tables for languages',
        'do' => 'Set the variable DOTNET_SYSTEM_GLOBALIZATION_INVARIANT to 1 for the server, or choose an image that brings ICU along. An administrator can add the variable to the egg.',
    ],
    'steam-slow' => [
        'title' => 'Steam did not answer in time',
        'do' => 'Start the server again in some minutes. If other servers of the panel have it too, Steam or the network of the node has trouble.',
    ],
    'steam-limit' => [
        'title' => 'Steam refuses sign-ins for a while, there were too many',
        'do' => 'Stop the server and wait about an hour; every new try makes it longer. If the game can be downloaded without an account, leave the Steam user empty on the page Startup.',
    ],
];
