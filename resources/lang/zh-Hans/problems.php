<?php

// What a rule of data/rules.json found, and what to do about it.
return [
    'port-taken' => [
        'title' => '端口已被占用',
        'do' => '另一个程序占用了此服务器需要的端口。请停止另一个服务器，或在“网络”页面给此服务器换一个端口，然后重启。',
    ],
    'address-wrong' => [
        'title' => '服务器想使用这台机器没有的地址',
        'do' => '请从设置中删除该地址（Minecraft：将 server.properties 中的 server-ip 留空），然后重新启动。',
    ],
    'memory-java' => [
        'title' => 'Java 内存不足',
        'do' => '服务器需要的内存超过了 Java 可用的上限。请增加内存，或减少插件、模组和已加载的区块。如果几小时后再次出现，可能是某个插件在不断占用内存。',
    ],
    'memory-metaspace' => [
        'title' => 'Java 没有空间存放类了',
        'do' => '加载的插件或模组太多。请从启动命令中删除或调高 -XX:MaxMetaspaceSize 限制，并用重启代替重载。',
    ],
    'memory-threads' => [
        'title' => '服务器不能再启动更多线程',
        'do' => '有程序在不停地启动线程，或服务器达到了节点的上限。请重启。如果再次出现，请联系面板所有者提高进程上限。',
    ],
    'memory-start' => [
        'title' => 'Java 要求的内存超过现有内存',
        'do' => 'Java 启动时无法预留内存。请在启动命令中调低 -Xms 和 -Xmx，或给服务器更多内存。',
    ],
    'memory-killed' => [
        'title' => '服务器因内存超限而被终止',
        'do' => '请增加内存，或给 Java 留些余量：-Xmx 应明显低于服务器的上限。',
    ],
    'java-flag' => [
        'title' => 'Java 不认识选项 :flag',
        'do' => '它已在新版本中移除，或拼写有误。请从启动命令中删除。',
    ],
    'java-old' => [
        'title' => 'Java 版本过旧：需要 :need，当前为 :have',
        'do' => '请在“启动”页面选择 Java :need 的镜像，然后重新启动服务器。',
    ],
    'java-new' => [
        'title' => 'Java 对此服务器版本来说太新',
        'do' => '它最高支持 Java :need。请在“启动”页面选择较旧的 Java 镜像，或更新服务器。',
    ],
    'jar-missing' => [
        'title' => '找不到程序文件 :file',
        'do' => '请在文件中查找正确的名称并填入“启动”页面，或重新安装服务器。',
    ],
    'jar-broken' => [
        'title' => '程序文件 :file 已损坏',
        'do' => '下载很可能中断了。请删除该文件并重新下载。',
    ],
    'jar-web' => [
        'title' => '程序文件 :file 是一个网页',
        'do' => 'egg 的下载地址返回了一个网页，它被当作程序保存了下来。请在 Versions 页面选择软件和版本，该页面会自行下载程序。管理员需要修正 egg，否则重新安装还会保存同一个网页。',
        'do_alone' => '管理员需要修正 egg 的下载地址。在此之前重新安装还会保存同一个网页。',
    ],
    'jar-no-program' => [
        'title' => ':file 不是可以启动的程序',
        'do' => '它通常是插件、模组或安装程序。请在“启动”页面填写服务器本身的文件。',
    ],
    'java-crash' => [
        'title' => 'Java 本身崩溃了',
        'do' => '这不是普通的插件错误。请查看最新的 hs_err_pid 文件。换一个 Java 版本通常有帮助；如果反复出现，请检查机器的内存。',
    ],
    'eula' => [
        'title' => '尚未接受 Minecraft 的许可协议',
        'do' => '请在 aka.ms/MinecraftEULA 阅读。如果同意，请在 eula.txt 中写入 eula=true，然后重新启动服务器。',
    ],
    'world-locked' => [
        'title' => '世界已在别处打开',
        'do' => '此服务器的另一次运行仍占用着它。请完全停止服务器，稍等片刻再启动。绝不要让两个服务器使用同一个世界。',
    ],
    'world-newer' => [
        'title' => '世界由更新版本的 Minecraft 保存',
        'do' => '退回旧版本会损坏世界。请重新使用较新的版本，或恢复更新之前的备份。',
    ],
    'world-broken' => [
        'title' => '世界的部分内容已损坏',
        'do' => '请停止服务器并立即备份。然后恢复较早的备份；如果是 level.dat，请将 level.dat_old 改名为 level.dat。',
    ],
    'datapack' => [
        'title' => '某个数据包导致世界无法加载',
        'do' => '请从 world/datapacks 中取出最后添加的数据包，然后重新启动。数据包必须与 Minecraft 版本相符。',
    ],
    'watchdog' => [
        'title' => '服务器卡死并被终止',
        'do' => '某一刻耗时过长。消息下面的行显示了它当时在做什么；其中提到的插件或模组很可能就是原因。',
    ],
    'too-slow' => [
        'title' => '服务器跟不上',
        'do' => '它多次落后，玩家会感到卡顿。请调低 view-distance 和 simulation-distance，并查找耗时的插件、农场或大量动物。',
    ],
    'plugin-twice' => [
        'title' => '插件 :plugin 重复了',
        'do' => ':first 和 :second 是同一个插件。请删除较旧的文件并重启。',
    ],
    'plugin-needs' => [
        'title' => ':plugin 需要另一个插件：:missing',
        'do' => '请安装合适版本的 :missing，然后重启。',
    ],
    'plugin-circle' => [
        'title' => '插件互相等待，形成循环',
        'do' => '每个都想在另一个之后启动。下面的行列出了它们。请更新它们或移除其中一个。',
    ],
    'plugin-no-info' => [
        'title' => 'plugins 中有一个文件不是此服务器的插件',
        'do' => '它没有有效的 plugin.yml。可能是模组、代理端插件或损坏的下载。',
    ],
    'plugin-api' => [
        'title' => '某个插件是为更新的版本（:version）制作的',
        'do' => '请将服务器更新到该版本，或安装该插件的旧版本。',
    ],
    'plugin-java' => [
        'title' => '无法加载插件文件 :file',
        'do' => '下面一行说明了原因。请寻找适合您服务器版本的插件版本。',
    ],
    'plugin-start' => [
        'title' => ':plugin 启动失败',
        'do' => '该插件现已关闭。请先更新它。如果原因提到某项设置或数据库，请在插件文件夹中更正。',
    ],
    'plugin-event' => [
        'title' => ':plugin 出现错误',
        'do' => '它在处理 :event 时失败。服务器仍在运行。请更新插件；如果问题仍在，请把这些行发给作者。',
    ],
    'plugin-command' => [
        'title' => ':plugin 的命令 :command 执行失败',
        'do' => '请更新插件并检查其设置；如果问题仍在，请把这些行发给作者。',
    ],
    'plugin-task' => [
        'title' => ':plugin 在后台出错',
        'do' => '该插件的一个任务以错误结束。请更新它；如果问题仍在，请把这些行发给作者。',
    ],
    'plugin-old' => [
        'title' => '某个插件是为其他 Minecraft 版本制作的',
        'do' => '它为 :version 构建，使用了已不存在的内部部分。下面的行指出了它。请安装适合您版本的插件。',
    ],
    'config-broken' => [
        'title' => '某个设置文件无法读取',
        'do' => '其中有书写错误，常见的是制表符、缺少引号或缩进不对。消息指出了行号。请更正并重启。',
    ],
    'mod-needs' => [
        'title' => '模组 :mod 缺少所需的内容',
        'do' => '它需要：:need。请将其安装到 mods 文件夹，然后重新启动。',
    ],
    'mod-wrong-version' => [
        'title' => '模组 :mod 需要其他版本',
        'do' => '它需要：:need，但已安装的是 :have。请更改两者之一的版本。',
    ],
    'mod-conflict' => [
        'title' => '模组 :mod 与另一个模组不兼容',
        'do' => '它不接受：:other。请移除其中一个或寻找更新的版本。',
    ],
    'mod-needs-forge' => [
        'title' => '模组 :mod 需要 :need，但它不存在',
        'do' => '请将 :need（版本 :range）安装到 mods 文件夹，然后重新启动。',
    ],
    'mod-wrong-forge' => [
        'title' => '模组 :mod 需要 :need 的其他版本',
        'do' => '它需要 :range，但已安装的是 :have。请更改两者之一的版本。',
    ],
    'mod-twice' => [
        'title' => '有一个模组重复了',
        'do' => 'mods 文件夹中有两个文件包含同一个模组。消息列出了它们。请删除较旧的那个。',
    ],
    'mod-client' => [
        'title' => '服务器上有一个只供玩家使用的模组',
        'do' => '它只能在游戏本身中运行，例如地图、光影和菜单。下面的行指出了它。请从 mods 文件夹中移除。',
    ],
    'mod-mixin' => [
        'title' => '模组 :mod 不适配',
        'do' => '它无法按预期修改游戏。请更新它，或移除修改相同内容的模组。',
    ],
    'client-old' => [
        'title' => '有玩家的游戏版本较旧',
        'do' => '服务器需要版本 :version。玩家须在启动器中选择它，或由您安装 ViaBackwards 和 ViaVersion。',
    ],
    'client-new' => [
        'title' => '有玩家的游戏版本较新',
        'do' => '服务器仍为 :version。玩家须在启动器中选择该版本，或由您更新服务器或安装 ViaVersion。',
    ],
    'sign-in-service' => [
        'title' => 'Minecraft 的登录服务没有响应',
        'do' => '无法验证玩家，因此他们无法加入。这通常会自行恢复。如果没有，请检查服务器能否访问互联网。',
    ],
    'proxy-bungee' => [
        'title' => '玩家必须通过代理加入',
        'do' => '此服务器只接受经由 BungeeCord 进入的玩家。请使用代理的地址加入，而不是此服务器的地址。如果已经如此，请在 BungeeCord 的 config.yml 中设置 ip_forward: true，然后重启代理。',
    ],
    'proxy-velocity' => [
        'title' => '此服务器只接受通过 Velocity 进入的玩家',
        'do' => '请通过代理的地址加入。如果已经如此，请检查转发模式是否为 modern，且两边的密钥一致。',
    ],
    'disk-full' => [
        'title' => '磁盘已满',
        'do' => '服务器无法再保存。请删除旧的备份、日志或世界，或提高磁盘上限，然后再启动。',
    ],
    'no-rights' => [
        'title' => '服务器无权使用 :file',
        'do' => '该文件属于其他用户或被锁定。请重启服务器以重新设置所有者，或在文件管理器中更改权限。',
    ],
    'no-names' => [
        'title' => '服务器找不到互联网上的某个地址',
        'do' => '名称解析失败。这通常会自行恢复。如果没有，面板所有者需要检查节点的 DNS。',
    ],
    'library-missing' => [
        'title' => '缺少系统库：:file',
        'do' => '此服务器的镜像不包含它。请在“启动”页面选择其他镜像，或告知面板所有者。',
    ],
    'library-old' => [
        'title' => '镜像对此程序来说太旧',
        'do' => '程序需要 :version。请在“启动”页面选择较新的镜像，或告知面板所有者。',
    ],
    'wrong-machine' => [
        'title' => '此程序是为另一种处理器制作的',
        'do' => '例如在 ARM 机器上运行 x86 程序。请获取适合此节点处理器的版本。',
    ],
    'sqlite-busy' => [
        'title' => '数据库文件被锁定',
        'do' => '两个程序或插件同时在使用它。请重启服务器。如果问题仍在，请将该插件改用 MySQL。',
    ],
    'database-sign-in' => [
        'title' => '数据库拒绝用户 :user',
        'do' => '用户名、密码或允许的地址不正确。请将设置与“数据库”页面核对。',
    ],
    'database-away' => [
        'title' => '数据库没有响应',
        'do' => '请检查设置中的地址和端口，以及数据库是否在运行。在服务器内部，localhost 指服务器自身。',
    ],
    'database-many' => [
        'title' => '数据库打开的连接过多',
        'do' => '请在插件设置中减小连接池，或提高数据库的上限。',
    ],
    'steam-disk' => [
        'title' => 'Steam 没有空间进行下载',
        'do' => '应用 :app 的错误 0x202 通常表示磁盘空间不足。更新可能需要接近游戏两倍的空间。请腾出空间并重新安装。',
    ],
    'steam-failed' => [
        'title' => 'Steam 无法完成更新',
        'do' => '应用 :app 停在状态 :code。请再次启动。如果问题仍在，请先创建备份，再删除 steamapps 文件夹并重新安装服务器。该文件夹中的 Steam 下载记录和创意工坊内容会一并删除，之后重新下载；安装还可能覆盖您修改过的文件。',
    ],
    'steam-sign-in' => [
        'title' => '没有账号时 Steam 不提供此程序',
        'do' => '应用 :app 需要拥有该游戏的 Steam 账号。如果预设支持，请在服务器设置中填写。',
    ],
    'source-map' => [
        'title' => '找不到地图 :map',
        'do' => '请检查启动命令中的拼写，或将地图下载到 maps 文件夹。',
    ],
    'source-update' => [
        'title' => '游戏有了新版本',
        'do' => '使用新版本的玩家无法再加入。请重启服务器以便更新。',
    ],
    'source-token' => [
        'title' => '没有设置 Steam 令牌',
        'do' => '没有令牌时，服务器可能不会出现在列表中，或只能在本地网络访问。请在 steamcommunity.com/dev/managegameservers 创建。',
    ],
    'sourcemod-plugin' => [
        'title' => 'SourceMod 插件 :plugin 无法加载',
        'do' => 'SourceMod 提示：:why。请更新插件或安装它要求的内容。',
    ],
    'umod-compile' => [
        'title' => '插件 :plugin 不适合此版本',
        'do' => '无法编译：:why。通常是因为游戏更新了。请寻找更新的插件版本。',
    ],
    'umod-needs' => [
        'title' => '插件 :plugin 需要另一个插件：:missing',
        'do' => '请将 :missing 放到与该插件相同的文件夹中，它会自动加载。',
    ],
    'umod-hook' => [
        'title' => '插件 :plugin 出现错误',
        'do' => '它在 :hook 处失败。请更新它；如果问题仍在，请把这些行发给作者。',
    ],
    'umod-start' => [
        'title' => '插件 :plugin 启动失败',
        'do' => '通常是其设置不再适用。请重命名它在 config 文件夹中的文件，重新加载，再填写您的设置。',
    ],
    'fivem-key' => [
        'title' => 'FiveM 许可密钥未被接受',
        'do' => '请检查 server.cfg 中的 sv_licenseKey 是否缺少字符。如果密钥完整，请在 portal.cfx.re 新建一个并填入该处。',
    ],
    'fivem-no-resource' => [
        'title' => '找不到资源 :resource',
        'do' => '请检查 server.cfg 中的名称。它必须是 resources 中文件夹的名称，且该文件夹需要包含 fxmanifest.lua。',
    ],
    'fivem-resource' => [
        'title' => '资源 :resource 无法启动',
        'do' => '上面的行说明了原因，通常是缺少依赖。请在 server.cfg 中先启动它所需的资源。',
    ],
    'fivem-script' => [
        'title' => '资源 :resource 出现错误',
        'do' => '在 :file 中：:why。如果那里缺少的是另一个资源的名称，请在 server.cfg 中先启动它。',
    ],
    'node-module' => [
        'title' => '软件包 :module 未安装',
        'do' => '请将它加入 package.json 并运行 npm install，通常重启或重新安装即可。',
    ],
    'python-module' => [
        'title' => 'Python 软件包 :module 未安装',
        'do' => '请将它加入 requirements.txt 并重启服务器。',
    ],
    'bot-token' => [
        'title' => '机器人的令牌不正确',
        'do' => '请从机器人的开发者页面复制新的令牌并填入设置。切勿发送给任何人。',
    ],
    'bot-intents' => [
        'title' => '机器人请求了未启用的权限',
        'do' => '请在机器人的开发者页面启用特权 intents，或从代码中移除。',
    ],
];
