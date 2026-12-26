<?php

// What a rule of data/rules.json found, and what to do about it.
return [
    'port-taken' => [
        'title' => 'El puerto ya está en uso',
        'do' => 'Otro programa ocupa el puerto que quiere este servidor. Detén el otro servidor o dale a este otro puerto en la página Red y reinícialo.',
    ],
    'address-wrong' => [
        'title' => 'El servidor pide una dirección que esta máquina no tiene',
        'do' => 'Quita la dirección de sus ajustes (en Minecraft: deja server-ip vacío en server.properties) e inícialo de nuevo.',
    ],
    'memory-java' => [
        'title' => 'Java se quedó sin memoria',
        'do' => 'El servidor necesitó más memoria de la que Java puede usar. Dale más, o usa menos plugins, mods y chunks cargados. Si vuelve a pasar tras unas horas, puede que un plugin esté llenando la memoria.',
    ],
    'memory-metaspace' => [
        'title' => 'Java no tiene más sitio para sus clases',
        'do' => 'Hay muchísimos plugins o mods cargados. Quita el límite -XX:MaxMetaspaceSize del comando de inicio o súbelo, y reinicia en vez de recargar.',
    ],
    'memory-threads' => [
        'title' => 'El servidor no puede iniciar más hilos',
        'do' => 'Algo inicia hilos sin fin, o el servidor llegó al límite de su nodo. Reinícialo. Si vuelve a pasar, pide al dueño del panel que suba el límite de procesos.',
    ],
    'memory-start' => [
        'title' => 'Java pide más memoria de la que hay',
        'do' => 'Java no pudo reservar su memoria al iniciar. Baja -Xms y -Xmx en el comando de inicio, o dale más memoria al servidor.',
    ],
    'memory-killed' => [
        'title' => 'El servidor fue detenido porque usó más memoria de la permitida',
        'do' => 'Dale más memoria, o deja margen a Java: -Xmx debe quedar claramente por debajo del límite del servidor.',
    ],
    'java-flag' => [
        'title' => 'Java no conoce la opción :flag',
        'do' => 'Se eliminó en versiones nuevas o está mal escrita. Quítala del comando de inicio.',
    ],
    'java-old' => [
        'title' => 'Java es demasiado antiguo: hace falta la versión :need y se usa la :have',
        'do' => 'Elige la imagen con Java :need en la página Inicio e inicia el servidor de nuevo.',
    ],
    'java-new' => [
        'title' => 'Java es demasiado nuevo para esta versión del servidor',
        'do' => 'Funciona como mucho con Java :need. Elige una imagen de Java más antigua en la página Inicio, o actualiza el servidor.',
    ],
    'jar-missing' => [
        'title' => 'El archivo del programa :file no está',
        'do' => 'Busca su nombre correcto en los archivos y escríbelo en la página Inicio, o instala el servidor de nuevo.',
    ],
    'jar-broken' => [
        'title' => 'El archivo del programa :file está dañado',
        'do' => 'Es probable que la descarga se cortara. Borra el archivo y descárgalo otra vez.',
    ],
    'jar-web' => [
        'title' => 'El archivo del programa :file es una página web',
        'do' => 'La dirección de descarga del egg respondió con una página web, que se guardó en lugar del programa. Elige el software y la versión en la página Versions, que descarga ella misma el programa. Un administrador tiene que corregir el egg; si no, reinstalar guarda la misma página.',
        'do_alone' => 'Un administrador tiene que corregir la dirección de descarga del egg. Reinstalar antes de eso guarda la misma página.',
    ],
    'jar-no-program' => [
        'title' => ':file no es un programa que se pueda iniciar',
        'do' => 'Suele ser un plugin, un mod o un instalador. Escribe en la página Inicio el archivo del propio servidor.',
    ],
    'java-crash' => [
        'title' => 'Java mismo falló',
        'do' => 'No es un error normal de un plugin. Mira el archivo hs_err_pid más reciente. Otra versión de Java suele ayudar; si se repite, haz revisar la memoria de la máquina.',
    ],
    'eula' => [
        'title' => 'No se ha aceptado la licencia de Minecraft',
        'do' => 'Léela en aka.ms/MinecraftEULA. Si estás de acuerdo, pon eula=true en el archivo eula.txt e inicia el servidor de nuevo.',
    ],
    'world-locked' => [
        'title' => 'El mundo ya está abierto en otro sitio',
        'do' => 'Otra ejecución de este servidor aún lo retiene. Detén el servidor del todo, espera un momento e inícialo. Nunca dejes que dos servidores usen el mismo mundo.',
    ],
    'world-newer' => [
        'title' => 'El mundo se guardó con una versión más nueva de Minecraft',
        'do' => 'Volver a una versión anterior daña los mundos. Usa otra vez la versión nueva, o recupera una copia de antes de la actualización.',
    ],
    'world-broken' => [
        'title' => 'Hay partes del mundo dañadas',
        'do' => 'Detén el servidor y haz una copia ahora. Después recupera una copia más antigua o, si es level.dat, cambia el nombre de level.dat_old a level.dat.',
    ],
    'datapack' => [
        'title' => 'Un paquete de datos impide que cargue el mundo',
        'do' => 'Saca de world/datapacks el último que añadiste e inicia de nuevo. Los paquetes de datos deben corresponder a la versión de Minecraft.',
    ],
    'watchdog' => [
        'title' => 'El servidor se quedó colgado y fue detenido',
        'do' => 'Un tick duró demasiado. Las líneas bajo el mensaje muestran qué estaba haciendo; el plugin o mod que aparezca ahí es la causa probable.',
    ],
    'too-slow' => [
        'title' => 'El servidor no da abasto',
        'do' => 'Se retrasó varias veces y los jugadores lo notan como lag. Baja view-distance y simulation-distance, y busca plugins, granjas o muchos animales que consuman el tiempo.',
    ],
    'plugin-twice' => [
        'title' => 'El plugin :plugin está dos veces',
        'do' => ':first y :second son el mismo plugin. Borra el archivo más antiguo y reinicia.',
    ],
    'plugin-needs' => [
        'title' => ':plugin necesita otro plugin: :missing',
        'do' => 'Instala :missing en una versión adecuada y reinicia.',
    ],
    'plugin-circle' => [
        'title' => 'Hay plugins que se esperan en círculo',
        'do' => 'Cada uno quiere iniciar después del otro. Las líneas siguientes los nombran. Actualízalos o quita uno.',
    ],
    'plugin-no-info' => [
        'title' => 'Un archivo de plugins no es un plugin para este servidor',
        'do' => 'No tiene un plugin.yml válido. Puede ser un mod, un plugin para un proxy o una descarga dañada.',
    ],
    'plugin-api' => [
        'title' => 'Un plugin está hecho para una versión más nueva (:version)',
        'do' => 'Actualiza el servidor a esa versión, o instala una versión anterior del plugin.',
    ],
    'plugin-java' => [
        'title' => 'No se pudo cargar el archivo de plugin :file',
        'do' => 'La línea siguiente dice por qué. Busca una versión del plugin hecha para tu versión del servidor.',
    ],
    'plugin-start' => [
        'title' => ':plugin falló al iniciar',
        'do' => 'El plugin está ahora desactivado. Primero actualízalo. Si la causa nombra un ajuste o una base de datos, corrígelo en la carpeta del plugin.',
    ],
    'plugin-event' => [
        'title' => ':plugin tiene un error',
        'do' => 'Falló al tratar :event. El servidor sigue funcionando. Actualiza el plugin y envía estas líneas a su autor si continúa.',
    ],
    'plugin-command' => [
        'title' => 'El comando :command de :plugin falla',
        'do' => 'Actualiza el plugin, revisa sus ajustes y envía estas líneas a su autor si continúa.',
    ],
    'plugin-task' => [
        'title' => ':plugin falla en segundo plano',
        'do' => 'Una tarea del plugin terminó con un error. Actualízalo y envía estas líneas a su autor si continúa.',
    ],
    'plugin-old' => [
        'title' => 'Un plugin está hecho para otra versión de Minecraft',
        'do' => 'Se creó para :version y usa partes internas que ya no existen. Las líneas siguientes lo nombran. Instala una versión para la tuya.',
    ],
    'config-broken' => [
        'title' => 'No se puede leer un archivo de ajustes',
        'do' => 'Tiene un error de escritura, a menudo un tabulador, una comilla que falta o una sangría incorrecta. El mensaje indica la línea. Corrígela y reinicia.',
    ],
    'mod-needs' => [
        'title' => 'Al mod :mod le falta algo',
        'do' => 'Necesita :need. Instálalo en la carpeta mods e inicia de nuevo.',
    ],
    'mod-wrong-version' => [
        'title' => 'El mod :mod necesita otra versión',
        'do' => 'Necesita :need, pero está instalada :have. Cambia la versión de uno de los dos.',
    ],
    'mod-conflict' => [
        'title' => 'El mod :mod no es compatible con otro',
        'do' => 'Rechaza :other. Quita uno de los dos o busca versiones más nuevas.',
    ],
    'mod-needs-forge' => [
        'title' => 'El mod :mod necesita :need, que falta',
        'do' => 'Instala :need (versiones :range) en la carpeta mods e inicia de nuevo.',
    ],
    'mod-wrong-forge' => [
        'title' => 'El mod :mod necesita otra versión de :need',
        'do' => 'Necesita :range, pero está instalada :have. Cambia la versión de uno de los dos.',
    ],
    'mod-twice' => [
        'title' => 'Un mod está dos veces',
        'do' => 'Dos archivos de la carpeta mods contienen el mismo mod. El mensaje los nombra. Borra el más antiguo.',
    ],
    'mod-client' => [
        'title' => 'Hay un mod para jugadores en el servidor',
        'do' => 'Solo funciona en el propio juego, como mapas, shaders y menús. Las líneas siguientes lo nombran. Quítalo de la carpeta mods.',
    ],
    'mod-mixin' => [
        'title' => 'El mod :mod no encaja',
        'do' => 'No pudo cambiar el juego como quería. Actualízalo, o quita mods que cambien lo mismo.',
    ],
    'client-old' => [
        'title' => 'Un jugador tiene una versión anterior del juego',
        'do' => 'El servidor pide la versión :version. El jugador debe elegirla en el launcher, o instalas ViaBackwards junto con ViaVersion.',
    ],
    'client-new' => [
        'title' => 'Un jugador tiene una versión más nueva del juego',
        'do' => 'El servidor sigue en :version. El jugador debe elegir esa versión en el launcher, o actualizas el servidor o instalas ViaVersion.',
    ],
    'sign-in-service' => [
        'title' => 'El servicio de inicio de sesión de Minecraft no respondió',
        'do' => 'No se puede comprobar a los jugadores, así que no pueden entrar. Suele pasar solo. Si continúa, comprueba que el servidor llega a Internet.',
    ],
    'proxy-bungee' => [
        'title' => 'Los jugadores tienen que entrar por el proxy',
        'do' => 'Este servidor solo admite a jugadores que llegan por BungeeCord. Entra con la dirección del proxy, no con la de este servidor. Si ya lo haces, pon ip_forward: true en el config.yml de BungeeCord y reinicia el proxy.',
    ],
    'proxy-velocity' => [
        'title' => 'Este servidor solo acepta a quienes llegan por Velocity',
        'do' => 'Entra por la dirección del proxy. Si ya lo haces, comprueba que el modo de reenvío sea modern y que el secreto sea igual en ambos lados.',
    ],
    'disk-full' => [
        'title' => 'El disco está lleno',
        'do' => 'El servidor ya no puede guardar. Borra copias, registros o mundos antiguos, o sube el límite del disco, y solo entonces inícialo de nuevo.',
    ],
    'no-rights' => [
        'title' => 'El servidor no puede usar :file',
        'do' => 'El archivo es de otro usuario o está bloqueado. Reinicia el servidor, lo que restablece el dueño, o cambia los permisos en el gestor de archivos.',
    ],
    'no-names' => [
        'title' => 'El servidor no encontró una dirección en Internet',
        'do' => 'Falló la búsqueda del nombre. Suele pasar solo. Si continúa, el dueño del panel debe revisar el DNS del nodo.',
    ],
    'library-missing' => [
        'title' => 'Falta una biblioteca del sistema: :file',
        'do' => 'La imagen de este servidor no la incluye. Elige otra imagen en la página Inicio o avisa al dueño del panel.',
    ],
    'library-old' => [
        'title' => 'La imagen es demasiado antigua para este programa',
        'do' => 'El programa necesita :version. Elige una imagen más nueva en la página Inicio o avisa al dueño del panel.',
    ],
    'wrong-machine' => [
        'title' => 'Este programa es para otro tipo de procesador',
        'do' => 'Por ejemplo, un programa para x86 en una máquina ARM. Consigue la versión para el procesador de este nodo.',
    ],
    'sqlite-busy' => [
        'title' => 'Un archivo de base de datos está bloqueado',
        'do' => 'Dos programas o plugins lo usan a la vez. Reinicia el servidor. Si continúa, pasa ese plugin a MySQL.',
    ],
    'database-sign-in' => [
        'title' => 'La base de datos rechaza al usuario :user',
        'do' => 'El nombre, la contraseña o la dirección permitida no son correctos. Compara los ajustes con la página Bases de datos.',
    ],
    'database-away' => [
        'title' => 'La base de datos no responde',
        'do' => 'Comprueba la dirección y el puerto en los ajustes, y si la base funciona. Dentro de un servidor, localhost es el propio servidor.',
    ],
    'database-many' => [
        'title' => 'La base de datos tiene demasiadas conexiones abiertas',
        'do' => 'Reduce el tamaño de los pools en los ajustes de los plugins, o sube el límite de la base de datos.',
    ],
    'steam-disk' => [
        'title' => 'Steam no tiene sitio para la descarga',
        'do' => 'El error 0x202 de la aplicación :app suele indicar poco espacio en disco. Una actualización puede necesitar casi el doble del tamaño del juego. Libera espacio e instala de nuevo.',
    ],
    'steam-failed' => [
        'title' => 'Steam no pudo terminar la actualización',
        'do' => 'La aplicación :app se detuvo con el estado :code. Iníciala otra vez. Si continúa, haz primero una copia de seguridad, luego borra la carpeta steamapps e instala el servidor de nuevo. Con esa carpeta se van las notas de Steam sobre la descarga y el contenido del Workshop, que se descargan otra vez; la instalación también puede sobrescribir archivos que cambiaste.',
    ],
    'steam-sign-in' => [
        'title' => 'Steam no entrega este programa sin una cuenta',
        'do' => 'La aplicación :app necesita una cuenta de Steam que tenga el juego. Indica una en los ajustes del servidor si el egg lo permite.',
    ],
    'source-map' => [
        'title' => 'El mapa :map no está',
        'do' => 'Comprueba cómo está escrito en el comando de inicio, o descarga el mapa en la carpeta maps.',
    ],
    'source-update' => [
        'title' => 'Hay una versión más nueva del juego',
        'do' => 'Los jugadores con la versión nueva ya no pueden entrar. Reinicia el servidor para que se actualice.',
    ],
    'source-token' => [
        'title' => 'No hay ningún token de Steam',
        'do' => 'Sin él, el servidor puede no aparecer en la lista o ser accesible solo en la red local. Crea uno en steamcommunity.com/dev/managegameservers.',
    ],
    'sourcemod-plugin' => [
        'title' => 'El plugin de SourceMod :plugin no carga',
        'do' => 'SourceMod dice: :why. Actualiza el plugin o instala lo que pide.',
    ],
    'umod-compile' => [
        'title' => 'El plugin :plugin no sirve para esta versión',
        'do' => 'No se pudo compilar: :why. Lo normal es que el juego se haya actualizado. Busca una versión más nueva del plugin.',
    ],
    'umod-needs' => [
        'title' => 'El plugin :plugin necesita otro plugin: :missing',
        'do' => 'Pon :missing en la misma carpeta que el plugin. Se carga solo.',
    ],
    'umod-hook' => [
        'title' => 'El plugin :plugin tiene un error',
        'do' => 'Falló en :hook. Actualízalo y envía estas líneas a su autor si continúa.',
    ],
    'umod-start' => [
        'title' => 'El plugin :plugin falló al iniciar',
        'do' => 'A menudo sus ajustes ya no sirven. Cambia el nombre de su archivo en la carpeta config, cárgalo de nuevo y vuelve a poner tus ajustes.',
    ],
    'fivem-key' => [
        'title' => 'No se acepta la clave de licencia de FiveM',
        'do' => 'Comprueba que no falten caracteres en sv_licenseKey, en server.cfg. Si está completa, crea una clave nueva en portal.cfx.re y ponla ahí.',
    ],
    'fivem-no-resource' => [
        'title' => 'El recurso :resource no está',
        'do' => 'Comprueba el nombre en server.cfg. Debe ser el nombre de la carpeta en resources, y esa carpeta necesita un fxmanifest.lua.',
    ],
    'fivem-resource' => [
        'title' => 'El recurso :resource no pudo iniciar',
        'do' => 'Las líneas anteriores dicen por qué, a menudo falta una dependencia. Inicia antes lo que necesita en server.cfg.',
    ],
    'fivem-script' => [
        'title' => 'El recurso :resource tiene un error',
        'do' => 'En :file: :why. Si ahí falta el nombre de otro recurso, inicia ese primero en server.cfg.',
    ],
    'node-module' => [
        'title' => 'El paquete :module no está instalado',
        'do' => 'Añádelo a package.json y deja que se ejecute npm install, normalmente con un reinicio o una nueva instalación.',
    ],
    'python-module' => [
        'title' => 'El paquete de Python :module no está instalado',
        'do' => 'Añádelo a requirements.txt y reinicia el servidor.',
    ],
    'bot-token' => [
        'title' => 'El token del bot no es correcto',
        'do' => 'Copia uno nuevo de la página de desarrollador de tu bot y ponlo en los ajustes. No se lo envíes nunca a nadie.',
    ],
    'bot-intents' => [
        'title' => 'El bot pide permisos que no están activados',
        'do' => 'Activa los intents privilegiados en la página de desarrollador del bot, o quítalos del código.',
    ],
    'java-need' => [
        'title' => 'Java es demasiado antiguo: :program necesita Java :need',
        'do' => 'Elige la imagen con Java :need en la página Inicio y vuelve a iniciar el servidor.',
    ],
    'java-reader' => [
        'title' => 'Un programa que lee archivos de Java aún no conoce Java :need',
        'do' => 'Un plugin, un mod o el Java del servidor es más nuevo que el programa que lo lee. Actualiza el plugin que aparece en las líneas cercanas, o elige una imagen de Java más antigua en la página Inicio.',
    ],
    'java-heap' => [
        'title' => 'Los ajustes de memoria de Java no tienen sentido',
        'do' => 'Mira -Xms y -Xmx en el comando de inicio, en la página Inicio. Ambos necesitan un tamaño real como 2048M, y -Xms no puede ser mayor que -Xmx.',
    ],
    'java-collector' => [
        'title' => 'El comando de inicio elige dos recolectores de memoria a la vez',
        'do' => 'Java solo acepta una de las opciones que empiezan por -XX:+Use y acaban en GC. Deja una en el comando de inicio y quita las demás.',
    ],
    'java-experimental' => [
        'title' => 'Java pide permiso para la opción :flag',
        'do' => 'Pon -XX:+UnlockExperimentalVMOptions delante de ella en el comando de inicio, o quita :flag.',
    ],
    'java-class' => [
        'title' => 'Java no encuentra el programa :class',
        'do' => 'Java tomó :class por el nombre del programa. A menudo hay un espacio mal puesto en el comando de inicio, o falta -jar antes del archivo. Corrígelo en la página Inicio.',
    ],
    'java-args' => [
        'title' => 'Falta el archivo con las opciones de inicio: :file',
        'do' => 'El comando de inicio lee sus opciones de este archivo. Con Forge y NeoForge lo crea el instalador: instala el servidor otra vez, o corrige la ruta en la página Inicio.',
    ],
    'java-agent' => [
        'title' => 'Falta un programa auxiliar del comando de inicio o está dañado: :file',
        'do' => 'Aparece tras -javaagent en el comando de inicio. Sube el archivo otra vez, o quita esa opción.',
    ],
    'java-stack' => [
        'title' => 'Una parte del servidor se llamó a sí misma sin fin',
        'do' => 'Es un fallo de un plugin, un mod o un paquete de datos. Las líneas de abajo lo nombran. Actualízalo, o quita lo último que añadiste.',
    ],
    'zip-broken' => [
        'title' => 'Un archivo comprimido está dañado o incompleto',
        'do' => 'Un jar o zip termina antes de tiempo. Las líneas cercanas nombran el archivo. Bórralo y súbelo o descárgalo de nuevo.',
    ],
    'certificate' => [
        'title' => 'No se pudo confiar en el otro lado de una conexión segura',
        'do' => 'El certificado de esa dirección es autofirmado, ha caducado o es más nuevo que la lista que conoce esta imagen. Comprueba la dirección y elige una imagen más nueva en la página Inicio. No desactives la comprobación.',
    ],
    'open-files' => [
        'title' => 'El servidor mantiene demasiados archivos abiertos',
        'do' => 'Reinícialo. Si vuelve al cabo de un tiempo, un plugin o script abre archivos y nunca los cierra; si no, el dueño del panel puede subir el límite del nodo.',
    ],
    'program-missing' => [
        'title' => 'El programa :file no está',
        'do' => 'La instalación no terminó, o el nombre en el comando de inicio está mal. Busca el nombre real en los archivos, o instala el servidor otra vez.',
    ],
    'command-missing' => [
        'title' => 'Esta imagen no tiene un programa llamado :command',
        'do' => 'Está mal escrito en el comando de inicio, o la imagen de la página Inicio no es la de este servidor.',
    ],
    'script-lines' => [
        'title' => 'El script :file no se puede iniciar',
        'do' => 'Casi siempre se guardó en Windows y sus líneas terminan de otra forma. Guárdalo con finales de línea de Unix (LF), o revisa la primera línea, que nombra el programa que lo ejecuta.',
    ],
    'program-crash' => [
        'title' => 'El programa se cayó (segmentation fault)',
        'do' => 'Falló el programa mismo, no un ajuste. Si empezó tras un cambio, deshazlo: el último mod, plugin o actualización. Si puede haber archivos dañados, instala el servidor otra vez.',
    ],
    'cpu-old' => [
        'title' => 'El procesador de esta máquina no conoce una instrucción del programa',
        'do' => 'El programa se hizo para un procesador más nuevo. Pide al dueño del panel una máquina más nueva, o pregunta si una máquina virtual oculta parte de él.',
    ],
    'read-only' => [
        'title' => 'El servidor no puede escribir en :file',
        'do' => 'Un servidor solo escribe dentro de su carpeta, /home/container. Corrige la ruta en los ajustes. Si :file está en esa carpeta, el dueño del panel debe revisar el disco del nodo.',
    ],
    'node-file' => [
        'title' => 'El archivo :file no está',
        'do' => 'Si es el archivo con el que arranca el servidor, corrige su nombre en la página Inicio o súbelo. Si no, falta un archivo del programa: sube el programa completo otra vez.',
    ],
    'node-package' => [
        'title' => 'El archivo package.json no está',
        'do' => 'npm lo necesita para saber qué programa es. Tus archivos faltan o están una carpeta más adentro. package.json debe estar directamente en la carpeta del servidor.',
    ],
    'node-script' => [
        'title' => 'package.json no dice qué significa :script',
        'do' => 'Añade una línea para :script en "scripts" de package.json, por ejemplo "node index.js", o inicia el archivo mismo desde la página Inicio.',
    ],
    'node-kind' => [
        'title' => 'El programa mezcla los dos tipos de módulos de Node.js',
        'do' => 'Para archivos que usan import, pon "type": "module" en package.json o llámalos .mjs. Si la causa es un paquete, usa import en vez de require, o instala una versión más antigua.',
    ],
    'node-syntax' => [
        'title' => 'Un script tiene un error de escritura: :why',
        'do' => 'Las líneas de arriba nombran el archivo y el lugar. A menudo falta un paréntesis, una coma o una comilla. Si el código no es tuyo, quizá Node.js sea demasiado antiguo para él.',
    ],
    'json-broken' => [
        'title' => 'Un archivo de ajustes en JSON tiene un error de escritura',
        'do' => 'La línea dice dónde. En JSON cada nombre va entre comillas dobles y no hay coma tras el último elemento. Si el texto venía de Internet, quizá el otro lado respondió otra cosa.',
    ],
    'node-memory' => [
        'title' => 'Node.js se quedó sin memoria',
        'do' => 'Da más memoria al servidor. Si su límite ya es alto, sube el de Node.js con --max-old-space-size en el comando de inicio. Si se llena una y otra vez, el programa guarda cosas que ya no necesita.',
    ],
    'node-version' => [
        'title' => 'Un paquete necesita otra versión de Node.js: :need',
        'do' => 'Elige en la página Inicio una imagen con un Node.js adecuado, o instala una versión más antigua del paquete.',
    ],
    'node-undefined' => [
        'title' => 'Un script usó algo que no estaba: :name',
        'do' => 'Esperaba un valor y no lo recibió, a menudo un ajuste sin rellenar o una respuesta que no llegó. La primera línea de abajo que nombra un archivo tuyo es el lugar.',
    ],
    'service-away' => [
        'title' => 'Nadie responde en :at',
        'do' => 'El programa quería hablar allí con otro. Comprueba la dirección y el puerto en los ajustes, y que el otro programa funcione. Dentro de un servidor, localhost y 127.0.0.1 son el propio servidor.',
    ],
    'python-file' => [
        'title' => 'El archivo de inicio :file no está',
        'do' => 'Corrige el nombre del archivo en la página Inicio, o súbelo. Las mayúsculas y minúsculas cuentan.',
    ],
    'python-syntax' => [
        'title' => 'Un archivo de Python tiene un error de escritura: :why',
        'do' => 'Las líneas de arriba nombran el archivo y la línea. Fíjate en los espacios al principio: Python no acepta mezclar tabuladores y espacios. El código muy antiguo es para Python 2 y hay que sustituirlo.',
    ],
    'python-setting' => [
        'title' => 'Al programa le falta el ajuste :name',
        'do' => 'Espera una variable con ese nombre. Rellénala en la página Inicio, o en el archivo .env si el programa lo lee.',
    ],
    'file-absent' => [
        'title' => 'El programa buscó un archivo que no está: :file',
        'do' => 'Suele ser el archivo de ajustes, con un ejemplo al lado. Copia el ejemplo, ponle el nombre correcto y rellénalo.',
    ],
    'python-name' => [
        'title' => 'El paquete :module no tiene :name',
        'do' => 'Dos versiones no encajan: el programa se escribió para otra versión de :module. Pon la versión necesaria en requirements.txt. Si un archivo tuyo se llama igual que el paquete, cámbiale el nombre.',
    ],
    'python-memory' => [
        'title' => 'Python se quedó sin memoria',
        'do' => 'Da más memoria al servidor, o haz que el programa trabaje con menos a la vez.',
    ],
    'python-list' => [
        'title' => 'La lista de paquetes :file no está',
        'do' => 'pip lee en ella qué instalar. Súbela, pon su nombre real en la página Inicio, o crea una vacía si el programa no necesita paquetes.',
    ],
    'python-package' => [
        'title' => 'pip no encontró un paquete adecuado: :package',
        'do' => 'El nombre o la versión está mal en requirements.txt, o no hay ninguno para esta versión de Python. Compruébalo en pypi.org, o elige otra imagen de Python en la página Inicio.',
    ],
    'python-loop' => [
        'title' => 'Una función de Python se llamó a sí misma sin fin',
        'do' => 'Las líneas de arriba repiten el lugar. Hay que corregir el programa ahí; si no es tuyo, actualízalo.',
    ],
    'node-none' => [
        'title' => 'npm no conoce el paquete :package',
        'do' => 'Quizá el nombre está mal escrito, o el paquete se retiró o es privado. Corrígelo en package.json o en la lista de paquetes de la página Inicio.',
    ],
    'mod-java' => [
        'title' => 'El mod :mod necesita Java :need y funciona la versión :have',
        'do' => 'Elige la imagen con Java :need en la página Inicio y vuelve a iniciar el servidor.',
    ],
    'mod-game' => [
        'title' => 'El mod :mod es para otra versión de Minecraft',
        'do' => 'El servidor usa :have y el mod quiere :need. Usa el archivo del mod hecho para :have, o quítalo de la carpeta mods.',
    ],
    'client-details' => [
        'title' => 'Un jugador entró sin pasar por el proxy, o el proxy tiene otro secreto',
        'do' => 'Este servidor solo acepta jugadores que llegan por su proxy. Que entren por la dirección del proxy. Si ya lo hacen, el secreto del servidor y forwarding.secret del proxy no coinciden.',
    ],
    'client-session' => [
        'title' => 'La sesión de :player no era válida',
        'do' => 'El jugador debe cerrar el juego y el lanzador, abrirlos de nuevo e iniciar sesión. Una copia sin cuenta no puede entrar en un servidor que comprueba las cuentas.',
    ],
    'proxy-server' => [
        'title' => 'El proxy no llega al servidor :name',
        'do' => 'Mira si :name está en marcha y si su dirección y puerto son correctos en los ajustes del proxy. Entre dos servidores de un panel usa la dirección de la página Red, no localhost.',
    ],
    'crash-entity' => [
        'title' => 'Una cosa del mundo hace caer el servidor (:what)',
        'do' => 'El informe del fallo la nombra con su lugar, en "Entity Type" o "Block". Actualiza el mod al que pertenece. Haz una copia del mundo antes de quitar nada de él.',
    ],
    'crash-report' => [
        'title' => 'Minecraft se cayó y anotó por qué',
        'do' => 'Abre :file aquí en los registros. Las primeras líneas dicen qué estaba haciendo, y los nombres de mods o plugins muestran dónde buscar.',
    ],
    'fivem-hitch' => [
        'title' => 'El servidor se paró por momentos, la última vez :ms ms',
        'do' => 'Los jugadores lo notan como tirones. A menudo un recurso tarda demasiado o espera a la base de datos. Busca en el juego, con el comando resmon, el que más tiempo usa.',
    ],
    'fivem-parse' => [
        'title' => 'Un script del recurso :resource tiene un error de escritura',
        'do' => 'En :file: :why. Deshaz tu último cambio ahí, o sube el recurso otra vez.',
    ],
    'fivem-needs' => [
        'title' => 'El recurso :resource necesita :need, que no está',
        'do' => 'Pon :need en la carpeta resources e inícialo antes de :resource en server.cfg.',
    ],
    'factorio-newer' => [
        'title' => 'La partida es de un Factorio más nuevo (:saved) y el servidor tiene :have',
        'do' => 'Factorio no puede abrir partidas más nuevas. Actualiza el servidor a :saved o posterior, o usa una partida más antigua.',
    ],
    'factorio-mod' => [
        'title' => 'El mod de Factorio :mod tiene un fallo',
        'do' => 'Actualiza :mod y los mods de los que depende. Si no ayuda, ponlo en false en mods/mod-list.json e inicia de nuevo; sus cosas desaparecen del mapa, así que haz antes una copia.',
    ],
    'factorio-map' => [
        'title' => 'Factorio no puede ejecutar esta partida: :why',
        'do' => 'Prueba un guardado automático de la carpeta saves. Si los mods cambiaron desde entonces, recupera los que tenía la partida.',
    ],
    'zomboid-download' => [
        'title' => 'Steam no entregó el elemento del Workshop :item (código :code)',
        'do' => 'Inicia el servidor otra vez. Si sigue, quizá se quitó del Workshop o es privado: mira su página, y quita el número de WorkshopItems si ya no existe.',
    ],
    'zomboid-mod' => [
        'title' => 'El mod de Project Zomboid :mod no está',
        'do' => 'En los ajustes hay dos listas que van juntas: WorkshopItems lleva el número de su página del Workshop y Mods el nombre :mod. Comprueba que estén ambas.',
    ],
    'zomboid-password' => [
        'title' => 'Project Zomboid espera una contraseña para su administrador',
        'do' => 'Lo pregunta una vez, en el primer inicio, y solo sigue tras la respuesta. Rellena la contraseña de administrador en la página Inicio, o escríbela dos veces en la consola.',
    ],
    'zomboid-world' => [
        'title' => 'El mundo ya no encaja con los mods',
        'do' => 'Project Zomboid anota en el mundo qué objetos existen. Desde entonces falta un mod o está roto. Recupera los mods con los que se creó el mundo, o una copia anterior al cambio.',
    ],
    'unreal-crash' => [
        'title' => 'El servidor del juego se cayó (señal :signal)',
        'do' => 'Las líneas de arriba dicen qué estaba haciendo. Deshaz primero el último cambio: un mod, un ajuste o una actualización. Si no hubo cambios, revisa los archivos del juego instalando de nuevo tras una copia.',
    ],
    'unreal-memory' => [
        'title' => 'El servidor del juego se quedó sin memoria',
        'do' => 'Pidió :bytes bytes más y no los obtuvo. Da más memoria al servidor. Estos servidores crecen con el mundo y con el tiempo, así que un reinicio diario también ayuda.',
    ],
    'unreal-fatal' => [
        'title' => 'El servidor del juego se rindió con un error propio (:file, línea :line)',
        'do' => 'La línea siguiente dice qué no pudo hacer. Si nombra un archivo del juego o de un mod, está dañado o no encaja con la versión: actualiza los mods y el servidor.',
    ],
    'terraria-world' => [
        'title' => 'Terraria no puede abrir el mundo',
        'do' => 'El archivo del mundo está dañado, o se creó con un Terraria más nuevo o con otros mods. Comprueba el nombre del mundo en los ajustes, y recupera una copia si el archivo está roto.',
    ],
    'dotnet' => [
        'title' => 'Esta imagen no tiene un .NET adecuado',
        'do' => 'Las líneas de abajo nombran, tras "Framework:", la versión que necesita el programa. Elige una imagen con esa versión en la página Inicio.',
    ],
    'dotnet-icu' => [
        'title' => 'A .NET le faltan sus tablas de idiomas',
        'do' => 'Pon la variable DOTNET_SYSTEM_GLOBALIZATION_INVARIANT a 1 para el servidor, o elige una imagen que incluya ICU. Un administrador puede añadir la variable al egg.',
    ],
    'steam-slow' => [
        'title' => 'Steam no respondió a tiempo',
        'do' => 'Inicia el servidor de nuevo en unos minutos. Si les pasa a otros servidores del panel, Steam o la red del nodo tiene problemas.',
    ],
    'steam-limit' => [
        'title' => 'Steam rechaza inicios de sesión por un rato, hubo demasiados',
        'do' => 'Detén el servidor y espera una hora más o menos; cada intento lo alarga. Si el juego se puede descargar sin cuenta, deja vacío el usuario de Steam en la página Inicio.',
    ],
];
