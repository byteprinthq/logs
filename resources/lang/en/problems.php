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
];
