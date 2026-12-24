<?php

// What a rule of data/rules.json found, and what to do about it.
return [
    'port-taken' => [
        'title' => 'Le port est déjà utilisé',
        'do' => 'Un autre programme occupe le port que ce serveur demande. Arrêtez l’autre serveur, ou donnez un autre port à celui-ci sur la page Réseau, puis redémarrez-le.',
    ],
    'address-wrong' => [
        'title' => 'Le serveur demande une adresse que cette machine n’a pas',
        'do' => 'Retirez l’adresse de ses réglages (pour Minecraft : laissez server-ip vide dans server.properties) et démarrez-le à nouveau.',
    ],
    'memory-java' => [
        'title' => 'Java n’a plus de mémoire',
        'do' => 'Le serveur a eu besoin de plus de mémoire que Java ne peut en utiliser. Donnez-lui plus de mémoire, ou réduisez les plugins, les mods et les chunks chargés. Si cela revient après quelques heures, un plugin remplit peut-être la mémoire.',
    ],
    'memory-metaspace' => [
        'title' => 'Java n’a plus de place pour ses classes',
        'do' => 'Beaucoup de plugins ou de mods sont chargés. Retirez la limite -XX:MaxMetaspaceSize de la commande de démarrage ou augmentez-la, et redémarrez au lieu de recharger.',
    ],
    'memory-threads' => [
        'title' => 'Le serveur ne peut plus lancer de threads',
        'do' => 'Quelque chose lance des threads sans fin, ou le serveur a atteint la limite de son nœud. Redémarrez-le. Si cela revient, demandez au propriétaire du panel d’augmenter la limite de processus.',
    ],
    'memory-start' => [
        'title' => 'Java demande plus de mémoire qu’il n’y en a',
        'do' => 'Java n’a pas pu réserver sa mémoire au démarrage. Baissez -Xms et -Xmx dans la commande de démarrage, ou donnez plus de mémoire au serveur.',
    ],
    'memory-killed' => [
        'title' => 'Le serveur a été arrêté car il dépassait sa limite de mémoire',
        'do' => 'Donnez-lui plus de mémoire, ou laissez de la marge à Java : -Xmx doit rester nettement sous la limite du serveur.',
    ],
    'java-flag' => [
        'title' => 'Java ne connaît pas l’option :flag',
        'do' => 'Elle a été supprimée dans les versions récentes ou elle est mal écrite. Retirez-la de la commande de démarrage.',
    ],
    'java-old' => [
        'title' => 'Java est trop ancien : il faut la version :need, la version :have est utilisée',
        'do' => 'Choisissez l’image avec Java :need sur la page Démarrage, puis démarrez à nouveau le serveur.',
    ],
    'java-new' => [
        'title' => 'Java est trop récent pour cette version du serveur',
        'do' => 'Elle fonctionne au plus avec Java :need. Choisissez une image Java plus ancienne sur la page Démarrage, ou mettez le serveur à jour.',
    ],
    'jar-missing' => [
        'title' => 'Le fichier du programme :file n’est pas là',
        'do' => 'Cherchez son vrai nom dans les fichiers et indiquez-le sur la page Démarrage, ou réinstallez le serveur.',
    ],
    'jar-broken' => [
        'title' => 'Le fichier du programme :file est abîmé',
        'do' => 'Le téléchargement a sans doute été coupé. Supprimez le fichier et téléchargez-le à nouveau.',
    ],
    'jar-web' => [
        'title' => 'Le fichier du programme :file est une page web',
        'do' => 'L\'adresse de téléchargement de l\'egg a répondu par une page web, enregistrée à la place du programme. Choisissez le logiciel et la version sur la page Versions, qui récupère elle-même le programme. Un administrateur doit corriger l\'egg, sinon une réinstallation enregistre la même page.',
        'do_alone' => 'Un administrateur doit corriger l\'adresse de téléchargement de l\'egg. Une réinstallation avant cela enregistre la même page.',
    ],
    'jar-no-program' => [
        'title' => ':file n’est pas un programme que l’on peut lancer',
        'do' => 'C’est souvent un plugin, un mod ou un installateur. Indiquez le fichier du serveur lui-même sur la page Démarrage.',
    ],
    'java-crash' => [
        'title' => 'Java lui-même a planté',
        'do' => 'Ce n’est pas une erreur normale de plugin. Regardez le fichier hs_err_pid le plus récent. Une autre version de Java aide souvent ; si cela se répète, faites vérifier la mémoire de la machine.',
    ],
    'eula' => [
        'title' => 'La licence de Minecraft n’a pas été acceptée',
        'do' => 'Lisez-la sur aka.ms/MinecraftEULA. Si vous l’acceptez, écrivez eula=true dans le fichier eula.txt et démarrez à nouveau le serveur.',
    ],
    'world-locked' => [
        'title' => 'Le monde est déjà ouvert ailleurs',
        'do' => 'Une autre exécution de ce serveur le tient encore. Arrêtez complètement le serveur, attendez un instant et redémarrez-le. Deux serveurs ne doivent jamais utiliser le même monde.',
    ],
    'world-newer' => [
        'title' => 'Le monde a été enregistré par une version plus récente de Minecraft',
        'do' => 'Revenir à une version plus ancienne abîme les mondes. Reprenez la version récente, ou restaurez une sauvegarde d’avant la mise à jour.',
    ],
    'world-broken' => [
        'title' => 'Des parties du monde sont abîmées',
        'do' => 'Arrêtez le serveur et faites une sauvegarde maintenant. Restaurez ensuite une sauvegarde plus ancienne ou, pour level.dat, renommez level.dat_old en level.dat.',
    ],
    'datapack' => [
        'title' => 'Un pack de données empêche le monde de se charger',
        'do' => 'Retirez de world/datapacks le dernier pack ajouté et redémarrez. Les packs de données doivent correspondre à la version de Minecraft.',
    ],
    'watchdog' => [
        'title' => 'Le serveur était bloqué et a été arrêté',
        'do' => 'Un tick a duré trop longtemps. Les lignes sous le message montrent ce qu’il faisait ; un plugin ou un mod cité là est la cause probable.',
    ],
    'too-slow' => [
        'title' => 'Le serveur ne suit plus',
        'do' => 'Il a pris du retard plusieurs fois, les joueurs le ressentent comme du lag. Baissez view-distance et simulation-distance, et cherchez les plugins, les fermes ou les nombreux animaux qui prennent du temps.',
    ],
    'plugin-twice' => [
        'title' => 'Le plugin :plugin est présent deux fois',
        'do' => ':first et :second sont le même plugin. Supprimez le fichier le plus ancien et redémarrez.',
    ],
    'plugin-needs' => [
        'title' => ':plugin a besoin d’un autre plugin : :missing',
        'do' => 'Installez :missing dans une version adaptée, puis redémarrez.',
    ],
    'plugin-circle' => [
        'title' => 'Des plugins s’attendent en boucle',
        'do' => 'Chacun veut démarrer après l’autre. Les lignes suivantes les nomment. Mettez-les à jour ou retirez-en un.',
    ],
    'plugin-no-info' => [
        'title' => 'Un fichier dans plugins n’est pas un plugin pour ce serveur',
        'do' => 'Il n’a pas de plugin.yml valide. C’est peut-être un mod, un plugin de proxy ou un téléchargement abîmé.',
    ],
    'plugin-api' => [
        'title' => 'Un plugin est fait pour une version plus récente (:version)',
        'do' => 'Mettez le serveur à jour vers cette version, ou installez une version plus ancienne du plugin.',
    ],
    'plugin-java' => [
        'title' => 'Le fichier de plugin :file n’a pas pu être chargé',
        'do' => 'La ligne en dessous dit pourquoi. Cherchez une version du plugin faite pour votre version du serveur.',
    ],
    'plugin-start' => [
        'title' => ':plugin a échoué au démarrage',
        'do' => 'Le plugin est maintenant désactivé. Mettez-le d’abord à jour. Si la cause cite un réglage ou une base de données, corrigez cela dans le dossier du plugin.',
    ],
    'plugin-event' => [
        'title' => ':plugin a une erreur',
        'do' => 'Il a échoué pendant :event. Le serveur continue. Mettez le plugin à jour et envoyez ces lignes à son auteur si cela persiste.',
    ],
    'plugin-command' => [
        'title' => 'La commande :command de :plugin échoue',
        'do' => 'Mettez le plugin à jour, vérifiez ses réglages et envoyez ces lignes à son auteur si cela persiste.',
    ],
    'plugin-task' => [
        'title' => ':plugin échoue en arrière-plan',
        'do' => 'Une tâche du plugin s’est terminée par une erreur. Mettez-le à jour et envoyez ces lignes à son auteur si cela persiste.',
    ],
    'plugin-old' => [
        'title' => 'Un plugin est fait pour une autre version de Minecraft',
        'do' => 'Il a été construit pour :version et utilise des parties internes disparues. Les lignes suivantes le nomment. Installez une version adaptée à la vôtre.',
    ],
    'config-broken' => [
        'title' => 'Un fichier de réglages est illisible',
        'do' => 'Il contient une faute d’écriture, souvent une tabulation, un guillemet manquant ou un mauvais retrait. Le message indique la ligne. Corrigez-la et redémarrez.',
    ],
    'mod-needs' => [
        'title' => 'Il manque quelque chose au mod :mod',
        'do' => 'Il a besoin de : :need. Installez-le dans le dossier mods et redémarrez.',
    ],
    'mod-wrong-version' => [
        'title' => 'Le mod :mod a besoin d’une autre version',
        'do' => 'Il demande : :need, mais :have est installé. Changez la version de l’un des deux.',
    ],
    'mod-conflict' => [
        'title' => 'Le mod :mod ne va pas avec un autre',
        'do' => 'Il refuse : :other. Retirez l’un des deux ou cherchez des versions plus récentes.',
    ],
    'mod-needs-forge' => [
        'title' => 'Le mod :mod a besoin de :need, qui manque',
        'do' => 'Installez :need (versions :range) dans le dossier mods et redémarrez.',
    ],
    'mod-wrong-forge' => [
        'title' => 'Le mod :mod a besoin d’une autre version de :need',
        'do' => 'Il demande :range, mais :have est installé. Changez la version de l’un des deux.',
    ],
    'mod-twice' => [
        'title' => 'Un mod est présent deux fois',
        'do' => 'Deux fichiers du dossier mods contiennent le même mod. Le message les nomme. Supprimez le plus ancien.',
    ],
    'mod-client' => [
        'title' => 'Un mod pour joueurs se trouve sur le serveur',
        'do' => 'Il ne fonctionne que dans le jeu lui-même, comme les cartes, les shaders et les menus. Les lignes suivantes le nomment. Retirez-le du dossier mods.',
    ],
    'mod-mixin' => [
        'title' => 'Le mod :mod ne convient pas',
        'do' => 'Il n’a pas pu modifier le jeu comme il le voulait. Mettez-le à jour, ou retirez les mods qui modifient la même chose.',
    ],
    'client-old' => [
        'title' => 'Un joueur a une version plus ancienne du jeu',
        'do' => 'Le serveur demande la version :version. Le joueur doit la choisir dans le launcher, ou vous installez ViaBackwards avec ViaVersion.',
    ],
    'client-new' => [
        'title' => 'Un joueur a une version plus récente du jeu',
        'do' => 'Le serveur est encore en :version. Le joueur doit choisir cette version dans le launcher, ou vous mettez le serveur à jour ou installez ViaVersion.',
    ],
    'sign-in-service' => [
        'title' => 'Le service de connexion de Minecraft n’a pas répondu',
        'do' => 'Les joueurs ne peuvent pas être vérifiés et ne peuvent donc pas entrer. Cela passe souvent tout seul. Sinon, vérifiez que le serveur atteint Internet.',
    ],
    'proxy-bungee' => [
        'title' => 'Les joueurs doivent passer par le proxy',
        'do' => 'Ce serveur n’accepte que les joueurs qui arrivent par BungeeCord. Connectez-vous à l’adresse du proxy, pas à celle de ce serveur. Si c’est déjà le cas, mettez ip_forward: true dans le config.yml de BungeeCord et redémarrez le proxy.',
    ],
    'proxy-velocity' => [
        'title' => 'Ce serveur n’accepte que les joueurs venant de Velocity',
        'do' => 'Entrez par l’adresse du proxy. Si c’est déjà le cas, vérifiez que le mode de transmission est modern et que le secret est le même des deux côtés.',
    ],
    'disk-full' => [
        'title' => 'Le disque est plein',
        'do' => 'Le serveur ne peut plus rien enregistrer. Supprimez d’anciennes sauvegardes, des journaux ou des mondes, ou augmentez la limite, et redémarrez-le seulement ensuite.',
    ],
    'no-rights' => [
        'title' => 'Le serveur ne peut pas utiliser :file',
        'do' => 'Le fichier appartient à quelqu’un d’autre ou est verrouillé. Redémarrez le serveur, ce qui rétablit le propriétaire, ou changez les permissions dans le gestionnaire de fichiers.',
    ],
    'no-names' => [
        'title' => 'Le serveur n’a pas trouvé une adresse sur Internet',
        'do' => 'La recherche du nom a échoué. Cela passe souvent tout seul. Sinon, le propriétaire du panel doit vérifier le DNS du nœud.',
    ],
    'library-missing' => [
        'title' => 'Une bibliothèque système manque : :file',
        'do' => 'L’image de ce serveur ne la contient pas. Choisissez une autre image sur la page Démarrage ou prévenez le propriétaire du panel.',
    ],
    'library-old' => [
        'title' => 'L’image est trop ancienne pour ce programme',
        'do' => 'Le programme demande :version. Choisissez une image plus récente sur la page Démarrage ou prévenez le propriétaire du panel.',
    ],
    'wrong-machine' => [
        'title' => 'Ce programme est fait pour un autre type de processeur',
        'do' => 'Par exemple un programme x86 sur une machine ARM. Prenez la version pour le processeur de ce nœud.',
    ],
    'sqlite-busy' => [
        'title' => 'Un fichier de base de données est verrouillé',
        'do' => 'Deux programmes ou plugins l’utilisent en même temps. Redémarrez le serveur. Si cela persiste, passez ce plugin à MySQL.',
    ],
    'database-sign-in' => [
        'title' => 'La base de données refuse l’utilisateur :user',
        'do' => 'Le nom, le mot de passe ou l’adresse autorisée est faux. Comparez les réglages avec la page Bases de données.',
    ],
    'database-away' => [
        'title' => 'La base de données ne répond pas',
        'do' => 'Vérifiez l’adresse et le port dans les réglages, et si la base fonctionne. Dans un serveur, localhost désigne le serveur lui-même.',
    ],
    'database-many' => [
        'title' => 'La base de données a trop de connexions ouvertes',
        'do' => 'Réduisez la taille des pools dans les réglages des plugins, ou augmentez la limite de la base.',
    ],
    'steam-disk' => [
        'title' => 'Steam n’a pas de place pour le téléchargement',
        'do' => 'L’erreur 0x202 de l’application :app signifie en général un manque d’espace disque. Une mise à jour peut demander presque deux fois la taille du jeu. Libérez de l’espace et réinstallez.',
    ],
    'steam-failed' => [
        'title' => 'Steam n’a pas pu finir la mise à jour',
        'do' => 'L’application :app s’est arrêtée avec l’état :code. Relancez-la. Si cela persiste, faites d’abord une sauvegarde, puis supprimez le dossier steamapps et réinstallez le serveur. Les notes de Steam sur le téléchargement et le contenu du Workshop partent avec ce dossier et sont retéléchargés ; l’installation peut aussi écraser des fichiers que vous avez modifiés.',
    ],
    'steam-sign-in' => [
        'title' => 'Steam ne donne pas ce programme sans compte',
        'do' => 'L’application :app demande un compte Steam qui possède le jeu. Indiquez-en un dans les réglages du serveur si l’egg le permet.',
    ],
    'source-map' => [
        'title' => 'La carte :map n’est pas là',
        'do' => 'Vérifiez son nom dans la commande de démarrage, ou téléchargez la carte dans le dossier maps.',
    ],
    'source-update' => [
        'title' => 'Une version plus récente du jeu est sortie',
        'do' => 'Les joueurs qui ont la nouvelle version ne peuvent plus entrer. Redémarrez le serveur pour qu’il se mette à jour.',
    ],
    'source-token' => [
        'title' => 'Aucun jeton Steam n’est défini',
        'do' => 'Sans jeton, le serveur peut manquer dans la liste ou n’être joignable que sur le réseau local. Créez-en un sur steamcommunity.com/dev/managegameservers.',
    ],
    'sourcemod-plugin' => [
        'title' => 'Le plugin SourceMod :plugin ne se charge pas',
        'do' => 'SourceMod dit : :why. Mettez le plugin à jour ou installez ce qu’il demande.',
    ],
    'umod-compile' => [
        'title' => 'Le plugin :plugin ne va pas avec cette version',
        'do' => 'Il n’a pas pu être compilé : :why. Le plus souvent, le jeu a été mis à jour. Cherchez une version plus récente du plugin.',
    ],
    'umod-needs' => [
        'title' => 'Le plugin :plugin a besoin d’un autre plugin : :missing',
        'do' => 'Placez :missing dans le même dossier que le plugin. Il se charge tout seul.',
    ],
    'umod-hook' => [
        'title' => 'Le plugin :plugin a une erreur',
        'do' => 'Il a échoué sur :hook. Mettez-le à jour et envoyez ces lignes à son auteur si cela persiste.',
    ],
    'umod-start' => [
        'title' => 'Le plugin :plugin a échoué au démarrage',
        'do' => 'Souvent, ses réglages ne conviennent plus. Renommez son fichier dans le dossier config, rechargez-le et saisissez à nouveau vos réglages.',
    ],
    'fivem-key' => [
        'title' => 'La clé de licence FiveM n’est pas acceptée',
        'do' => 'Vérifiez qu’il ne manque rien dans sv_licenseKey, dans server.cfg. Si elle est complète, créez une nouvelle clé sur portal.cfx.re et inscrivez-la à cet endroit.',
    ],
    'fivem-no-resource' => [
        'title' => 'La ressource :resource n’est pas là',
        'do' => 'Vérifiez le nom dans server.cfg. Ce doit être le nom du dossier dans resources, et ce dossier doit contenir un fxmanifest.lua.',
    ],
    'fivem-resource' => [
        'title' => 'La ressource :resource n’a pas pu démarrer',
        'do' => 'Les lignes au-dessus disent pourquoi, souvent une dépendance manque. Démarrez avant elle ce qu’il lui faut dans server.cfg.',
    ],
    'fivem-script' => [
        'title' => 'La ressource :resource a une erreur',
        'do' => 'Dans :file : :why. S’il y manque le nom d’une autre ressource, démarrez celle-ci en premier dans server.cfg.',
    ],
    'node-module' => [
        'title' => 'Le paquet :module n’est pas installé',
        'do' => 'Ajoutez-le à package.json et laissez npm install s’exécuter, en général par un redémarrage ou une réinstallation.',
    ],
    'python-module' => [
        'title' => 'Le paquet Python :module n’est pas installé',
        'do' => 'Ajoutez-le à requirements.txt et redémarrez le serveur.',
    ],
    'bot-token' => [
        'title' => 'Le jeton du bot est faux',
        'do' => 'Copiez-en un nouveau depuis la page développeur de votre bot et indiquez-le dans les réglages. Ne l’envoyez jamais à personne.',
    ],
    'bot-intents' => [
        'title' => 'Le bot demande des droits qui ne sont pas activés',
        'do' => 'Activez les intents privilégiés sur la page développeur du bot, ou retirez-les du code.',
    ],
];
