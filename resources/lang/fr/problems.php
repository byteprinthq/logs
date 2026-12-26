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
    'java-need' => [
        'title' => 'Java est trop ancien : :program demande Java :need',
        'do' => 'Choisissez l’image avec Java :need sur la page Démarrage, puis relancez le serveur.',
    ],
    'java-reader' => [
        'title' => 'Un programme qui lit des fichiers Java ne connaît pas encore Java :need',
        'do' => 'Un plugin, un mod ou le Java du serveur est plus récent que le programme qui le lit. Mettez à jour le plugin nommé dans les lignes voisines, ou choisissez une image Java plus ancienne sur la page Démarrage.',
    ],
    'java-heap' => [
        'title' => 'Les réglages de mémoire de Java sont incohérents',
        'do' => 'Regardez -Xms et -Xmx dans la commande de démarrage sur la page Démarrage. Les deux demandent une vraie taille comme 2048M, et -Xms ne peut pas dépasser -Xmx.',
    ],
    'java-collector' => [
        'title' => 'La commande de démarrage choisit deux ramasse-miettes à la fois',
        'do' => 'Java n’accepte qu’une seule des options qui commencent par -XX:+Use et finissent par GC. Gardez-en une dans la commande de démarrage et retirez les autres.',
    ],
    'java-experimental' => [
        'title' => 'Java demande une autorisation pour l’option :flag',
        'do' => 'Placez -XX:+UnlockExperimentalVMOptions devant elle dans la commande de démarrage, ou retirez :flag.',
    ],
    'java-class' => [
        'title' => 'Java ne trouve pas le programme :class',
        'do' => 'Java a pris :class pour le nom du programme. Souvent, une espace est mal placée dans la commande de démarrage, ou -jar manque devant le fichier. Corrigez cela sur la page Démarrage.',
    ],
    'java-args' => [
        'title' => 'Le fichier des options de démarrage manque : :file',
        'do' => 'La commande de démarrage lit ses options dans ce fichier. Avec Forge et NeoForge, c’est l’installateur qui le crée : réinstallez le serveur, ou corrigez le chemin sur la page Démarrage.',
    ],
    'java-agent' => [
        'title' => 'Un programme auxiliaire de la commande de démarrage manque ou est abîmé : :file',
        'do' => 'Il est nommé après -javaagent dans la commande de démarrage. Envoyez de nouveau le fichier, ou retirez cette option.',
    ],
    'java-stack' => [
        'title' => 'Une partie du serveur s’est appelée elle-même sans fin',
        'do' => 'C’est un défaut d’un plugin, d’un mod ou d’un pack de données. Les lignes en dessous le nomment. Mettez-le à jour, ou retirez ce que vous avez ajouté en dernier.',
    ],
    'zip-broken' => [
        'title' => 'Un fichier compressé est abîmé ou incomplet',
        'do' => 'Un jar ou un zip s’arrête trop tôt. Les lignes voisines nomment le fichier. Supprimez-le et envoyez-le ou téléchargez-le de nouveau.',
    ],
    'certificate' => [
        'title' => 'L’autre bout d’une connexion sécurisée n’a pas pu être vérifié',
        'do' => 'Le certificat de cette adresse est auto-signé, expiré, ou plus récent que la liste connue par cette image. Vérifiez l’adresse et choisissez une image plus récente sur la page Démarrage. Ne désactivez pas la vérification.',
    ],
    'open-files' => [
        'title' => 'Le serveur garde trop de fichiers ouverts',
        'do' => 'Redémarrez-le. Si cela revient après un moment, un plugin ou un script ouvre des fichiers sans les fermer ; sinon, le propriétaire du panneau peut relever la limite du nœud.',
    ],
    'program-missing' => [
        'title' => 'Le programme :file n’est pas là',
        'do' => 'L’installation ne s’est pas terminée, ou le nom dans la commande de démarrage est faux. Cherchez le vrai nom dans les fichiers, ou réinstallez le serveur.',
    ],
    'command-missing' => [
        'title' => 'Cette image n’a pas de programme nommé :command',
        'do' => 'Il est mal écrit dans la commande de démarrage, ou l’image choisie sur la page Démarrage ne convient pas à ce serveur.',
    ],
    'script-lines' => [
        'title' => 'Le script :file ne peut pas démarrer',
        'do' => 'Le plus souvent, il a été enregistré sous Windows et ses lignes finissent autrement. Enregistrez-le avec des fins de ligne Unix (LF), ou vérifiez la première ligne, qui nomme le programme qui l’exécute.',
    ],
    'program-crash' => [
        'title' => 'Le programme a planté (segmentation fault)',
        'do' => 'C’est le programme lui-même qui a cédé, pas un réglage. Si cela a commencé après un changement, annulez-le : dernier mod, plugin ou mise à jour. Si des fichiers sont peut-être abîmés, réinstallez le serveur.',
    ],
    'cpu-old' => [
        'title' => 'Le processeur de cette machine ignore une instruction du programme',
        'do' => 'Le programme a été conçu pour un processeur plus récent. Demandez au propriétaire du panneau une machine plus récente, ou si une machine virtuelle en cache une partie.',
    ],
    'read-only' => [
        'title' => 'Le serveur ne peut pas écrire dans :file',
        'do' => 'Un serveur n’écrit que dans son propre dossier, /home/container. Corrigez le chemin dans les réglages. Si :file se trouve dans ce dossier, le propriétaire du panneau doit examiner le disque du nœud.',
    ],
    'node-file' => [
        'title' => 'Le fichier :file n’est pas là',
        'do' => 'S’il s’agit du fichier de départ du serveur, corrigez son nom sur la page Démarrage ou envoyez-le. Sinon, il manque un fichier du programme : renvoyez le programme en entier.',
    ],
    'node-package' => [
        'title' => 'Le fichier package.json n’est pas là',
        'do' => 'npm en a besoin pour connaître le programme. Vos fichiers manquent sans doute, ou se trouvent un dossier trop bas. package.json doit être directement dans le dossier du serveur.',
    ],
    'node-script' => [
        'title' => 'package.json ne dit pas ce que signifie :script',
        'do' => 'Ajoutez une ligne pour :script sous "scripts" dans package.json, par exemple "node index.js", ou lancez le fichier lui-même depuis la page Démarrage.',
    ],
    'node-kind' => [
        'title' => 'Le programme mélange les deux sortes de modules Node.js',
        'do' => 'Pour les fichiers qui utilisent import, mettez "type": "module" dans package.json ou nommez-les .mjs. Si un paquet en est la cause, utilisez import au lieu de require, ou installez une version plus ancienne.',
    ],
    'node-syntax' => [
        'title' => 'Un script contient une faute de frappe : :why',
        'do' => 'Les lignes au-dessus nomment le fichier et l’endroit. Il manque souvent une parenthèse, une virgule ou un guillemet. Si le code n’est pas de vous, Node.js est peut-être trop ancien pour lui.',
    ],
    'json-broken' => [
        'title' => 'Un fichier de réglages en JSON contient une faute de frappe',
        'do' => 'La ligne dit où. En JSON, chaque nom est entre guillemets doubles, et il n’y a pas de virgule après le dernier élément. Si le texte venait d’Internet, l’autre côté a peut-être répondu autre chose.',
    ],
    'node-memory' => [
        'title' => 'Node.js n’a plus de mémoire',
        'do' => 'Donnez plus de mémoire au serveur. Si sa limite est déjà haute, relevez celle de Node.js avec --max-old-space-size dans la commande de démarrage. Si elle se remplit sans cesse, le programme garde des choses inutiles.',
    ],
    'node-version' => [
        'title' => 'Un paquet demande une autre version de Node.js : :need',
        'do' => 'Choisissez sur la page Démarrage une image avec un Node.js qui convient, ou installez une version plus ancienne du paquet.',
    ],
    'node-undefined' => [
        'title' => 'Un script a utilisé quelque chose d’absent : :name',
        'do' => 'Il attendait une valeur et n’en a pas reçu, souvent un réglage non rempli ou une réponse qui n’est pas venue. La première ligne en dessous qui nomme un de vos fichiers est l’endroit.',
    ],
    'service-away' => [
        'title' => 'Personne ne répond à :at',
        'do' => 'Le programme voulait y parler à un autre. Vérifiez l’adresse et le port dans les réglages, et que l’autre programme fonctionne. Dans un serveur, localhost et 127.0.0.1 désignent le serveur lui-même.',
    ],
    'python-file' => [
        'title' => 'Le fichier de départ :file n’est pas là',
        'do' => 'Corrigez le nom du fichier sur la page Démarrage, ou envoyez-le. Les majuscules et les minuscules comptent.',
    ],
    'python-syntax' => [
        'title' => 'Un fichier Python contient une faute de frappe : :why',
        'do' => 'Les lignes au-dessus nomment le fichier et la ligne. Regardez les espaces en début de ligne : Python refuse le mélange de tabulations et d’espaces. Un code très ancien est écrit pour Python 2 et doit être remplacé.',
    ],
    'python-setting' => [
        'title' => 'Il manque au programme le réglage :name',
        'do' => 'Il attend une variable de ce nom. Remplissez-la sur la page Démarrage, ou dans le fichier .env si le programme en lit un.',
    ],
    'file-absent' => [
        'title' => 'Le programme a cherché un fichier absent : :file',
        'do' => 'C’est souvent le fichier de réglages, avec un exemple à côté. Copiez l’exemple, donnez-lui le bon nom et remplissez-le.',
    ],
    'python-name' => [
        'title' => 'Le paquet :module n’a pas de :name',
        'do' => 'Deux versions ne vont pas ensemble : le programme a été écrit pour une autre version de :module. Indiquez la version voulue dans requirements.txt. Si un de vos fichiers porte le nom du paquet, renommez-le.',
    ],
    'python-memory' => [
        'title' => 'Python n’a plus de mémoire',
        'do' => 'Donnez plus de mémoire au serveur, ou faites traiter moins de choses à la fois par le programme.',
    ],
    'python-list' => [
        'title' => 'La liste des paquets :file n’est pas là',
        'do' => 'pip y lit ce qu’il faut installer. Envoyez-la, indiquez son vrai nom sur la page Démarrage, ou créez-en une vide si le programme n’a besoin d’aucun paquet.',
    ],
    'python-package' => [
        'title' => 'pip n’a trouvé aucun paquet qui convient : :package',
        'do' => 'Le nom ou la version est faux dans requirements.txt, ou il n’en existe pas pour cette version de Python. Vérifiez sur pypi.org, ou choisissez une autre image Python sur la page Démarrage.',
    ],
    'python-loop' => [
        'title' => 'Une fonction Python s’est appelée elle-même sans fin',
        'do' => 'Les lignes au-dessus répètent l’endroit. Le programme doit y être corrigé ; s’il n’est pas de vous, mettez-le à jour.',
    ],
    'node-none' => [
        'title' => 'npm ne connaît pas le paquet :package',
        'do' => 'Le nom est sans doute mal écrit, ou le paquet a été retiré ou est privé. Corrigez-le dans package.json ou dans la liste des paquets de la page Démarrage.',
    ],
    'mod-java' => [
        'title' => 'Le mod :mod demande Java :need, la version :have est en marche',
        'do' => 'Choisissez l’image avec Java :need sur la page Démarrage, puis relancez le serveur.',
    ],
    'mod-game' => [
        'title' => 'Le mod :mod est fait pour une autre version de Minecraft',
        'do' => 'Le serveur tourne en :have, le mod veut :need. Prenez le fichier du mod prévu pour :have, ou retirez-le du dossier mods.',
    ],
    'client-details' => [
        'title' => 'Un joueur a contourné le proxy, ou le proxy a un autre secret',
        'do' => 'Ce serveur n’accepte que les joueurs venus par son proxy. Faites-les passer par l’adresse du proxy. S’ils le font déjà, le secret du serveur et forwarding.secret du proxy ne sont pas identiques.',
    ],
    'client-session' => [
        'title' => 'La connexion de :player n’était pas valide',
        'do' => 'Le joueur doit fermer le jeu et le lanceur, les rouvrir et se connecter. Une copie du jeu sans compte ne peut pas rejoindre un serveur qui vérifie les comptes.',
    ],
    'proxy-server' => [
        'title' => 'Le proxy n’atteint pas le serveur :name',
        'do' => 'Vérifiez que :name fonctionne et que son adresse et son port sont justes dans les réglages du proxy. Entre deux serveurs d’un panneau, utilisez l’adresse de la page Réseau, pas localhost.',
    ],
    'crash-entity' => [
        'title' => 'Une chose dans le monde fait planter le serveur (:what)',
        'do' => 'Le rapport de plantage la nomme avec sa position, sous "Entity Type" ou "Block". Mettez à jour le mod dont elle vient. Sauvegardez le monde avant d’en retirer quoi que ce soit.',
    ],
    'crash-report' => [
        'title' => 'Minecraft a planté et a noté pourquoi',
        'do' => 'Ouvrez :file ici dans les journaux. Les premières lignes disent ce qu’il faisait, et les noms de mods ou de plugins montrent où chercher.',
    ],
    'fivem-hitch' => [
        'title' => 'Le serveur s’est figé par moments, :ms ms la dernière fois',
        'do' => 'Les joueurs le ressentent comme des saccades. Souvent, une ressource est trop lente ou attend la base de données. Cherchez en jeu, avec la commande resmon, celle qui prend le plus de temps.',
    ],
    'fivem-parse' => [
        'title' => 'Un script de la ressource :resource contient une faute de frappe',
        'do' => 'Dans :file : :why. Annulez votre dernier changement à cet endroit, ou renvoyez la ressource.',
    ],
    'fivem-needs' => [
        'title' => 'La ressource :resource demande :need, qui n’est pas là',
        'do' => 'Mettez :need dans le dossier resources et lancez-la avant :resource dans server.cfg.',
    ],
    'factorio-newer' => [
        'title' => 'La partie vient d’un Factorio plus récent (:saved), le serveur a :have',
        'do' => 'Factorio ne peut pas ouvrir une sauvegarde plus récente. Mettez le serveur à jour vers :saved ou plus, ou prenez une sauvegarde plus ancienne.',
    ],
    'factorio-mod' => [
        'title' => 'Le mod Factorio :mod a un défaut',
        'do' => 'Mettez à jour :mod et les mods dont il dépend. Si cela ne suffit pas, mettez-le à false dans mods/mod-list.json et relancez ; ses objets disparaissent de la carte, faites donc d’abord une sauvegarde.',
    ],
    'factorio-map' => [
        'title' => 'Factorio ne peut pas faire tourner cette partie : :why',
        'do' => 'Essayez une sauvegarde automatique du dossier saves. Si des mods ont changé depuis, remettez ceux avec lesquels elle a été faite.',
    ],
    'zomboid-download' => [
        'title' => 'Steam n’a pas livré l’élément du Workshop :item (code :code)',
        'do' => 'Relancez le serveur. Si cela reste, l’élément a peut-être été retiré du Workshop ou rendu privé : regardez sa page, et retirez le numéro de WorkshopItems s’il n’existe plus.',
    ],
    'zomboid-mod' => [
        'title' => 'Le mod Project Zomboid :mod n’est pas là',
        'do' => 'Dans les réglages, deux listes vont ensemble : WorkshopItems contient le numéro de sa page Workshop, Mods contient le nom :mod. Vérifiez que les deux sont remplies.',
    ],
    'zomboid-password' => [
        'title' => 'Project Zomboid attend un mot de passe pour son administrateur',
        'do' => 'Il le demande une fois, au premier démarrage, et ne continue qu’après la réponse. Remplissez le mot de passe administrateur sur la page Démarrage, ou tapez-le deux fois dans la console.',
    ],
    'zomboid-world' => [
        'title' => 'Le monde ne va plus avec les mods',
        'do' => 'Project Zomboid note dans le monde quels objets existent. Depuis, un mod manque ou est cassé. Remettez les mods avec lesquels le monde a été créé, ou une sauvegarde d’avant le changement.',
    ],
    'unreal-crash' => [
        'title' => 'Le serveur de jeu a planté (signal :signal)',
        'do' => 'Les lignes au-dessus disent ce qu’il faisait. Annulez d’abord le dernier changement : mod, réglage ou mise à jour. Sans changement, vérifiez les fichiers du jeu en réinstallant après une sauvegarde.',
    ],
    'unreal-memory' => [
        'title' => 'Le serveur de jeu n’a plus de mémoire',
        'do' => 'Il a demandé :bytes octets de plus sans les obtenir. Donnez plus de mémoire au serveur. Ces serveurs grossissent avec le monde et avec le temps, un redémarrage quotidien aide donc aussi.',
    ],
    'unreal-fatal' => [
        'title' => 'Le serveur de jeu a abandonné avec une erreur interne (:file, ligne :line)',
        'do' => 'La ligne suivante dit ce qu’il n’a pas pu faire. Si elle nomme un fichier du jeu ou d’un mod, il est abîmé ou ne va pas avec la version : mettez à jour les mods et le serveur.',
    ],
    'terraria-world' => [
        'title' => 'Terraria ne peut pas ouvrir le monde',
        'do' => 'Le fichier du monde est abîmé, ou il a été créé avec un Terraria plus récent ou d’autres mods. Vérifiez le nom du monde dans les réglages, et remettez une sauvegarde si le fichier est cassé.',
    ],
    'dotnet' => [
        'title' => 'Cette image n’a pas de .NET qui convient',
        'do' => 'Les lignes en dessous nomment, après "Framework:", la version demandée. Choisissez une image avec cette version sur la page Démarrage.',
    ],
    'dotnet-icu' => [
        'title' => 'Il manque à .NET ses tables de langues',
        'do' => 'Mettez la variable DOTNET_SYSTEM_GLOBALIZATION_INVARIANT à 1 pour le serveur, ou choisissez une image qui contient ICU. Un administrateur peut ajouter la variable à l’egg.',
    ],
    'steam-slow' => [
        'title' => 'Steam n’a pas répondu à temps',
        'do' => 'Relancez le serveur dans quelques minutes. Si d’autres serveurs du panneau l’ont aussi, Steam ou le réseau du nœud a des ennuis.',
    ],
    'steam-limit' => [
        'title' => 'Steam refuse les connexions pour un moment, il y en a eu trop',
        'do' => 'Arrêtez le serveur et attendez environ une heure ; chaque essai allonge l’attente. Si le jeu se télécharge sans compte, laissez l’utilisateur Steam vide sur la page Démarrage.',
    ],
];
