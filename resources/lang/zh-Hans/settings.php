<?php

return [
    'rights' => '可对日志执行的操作。阅读日志需要查看和读取文件的权限。',
    'right_share' => '通过有期限的链接向没有账号的人展示日志，并可撤回这些链接。还需要查看和读取文件的权限。',
    'places' => '更多日志位置',
    'places_help' => '每个预设一行：名称、冒号，然后是位置。* 代表名称中的任意内容。例如：My game: data/logs/*.log, server.txt。名称填 * 表示所有预设。凡是可以读取文件的人都能打开并分享匹配的文件。',
    'places_shape' => '需要名称、冒号和至少一个位置：:line',
    'places_ending' => '每个位置必须以日志扩展名结尾：.log、.txt、.out、.err、.json、.csv 或 .gz，且不能有连续两个点：:line',
    'places_egg' => '没有此名称的预设：:line',
    'megabytes' => '最大文件（MB）',
    'megabytes_help' => '更大的文件不会打开。文件分段读取，但节点每次都从头发送，因此超大文件较慢。压缩文件也最多展开到此大小。',
    'hint' => '在控制台显示原因',
    'hint_help' => '当服务器因已知问题而停止时，其控制台页面会说明原因。',
    'own_rules' => '自定义规则',
    'own_rules_help' => 'JSON，格式与 data/rules.json 中的规则列表相同，并自带 title 和 do。README 中有示例。保存前每条规则都会用自己的测试行验证。',
    'share_on' => '供无账号人员使用的链接',
    'share_on_help' => '关闭后任何人都不能分享，已有链接在重新开启前也会失效。',
    'share_days' => '链接最长有效期（天）',
    'share_days_help' => '分享者可选择不超过此时长的有效期。',
    'mclogs' => '同时提供 mclo.gs',
    'mclogs_help' => '第三方 Minecraft 日志服务。选择后，清理过的文本会离开此面板并保存在对方的机器上，直到 90 天无人查看。',
];
