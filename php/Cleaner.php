<?php

declare(strict_types=1);

namespace Logs;

use Pterodactyl\Models\Server;
use Throwable;

/** Takes private things out of a text before others see it. The same thing gets the same number, so the text can still be followed. */
final class Cleaner
{
    /** @var array<string, array<string, int>> what was found, by kind */
    private array $seen = [];

    /** @var array<string, int> how often something was taken out, by kind */
    public array $counts = [];

    /**
     * @param  list<string>  $secrets  values that are secret on this server
     * @param  list<string>  $words  what the person wants out as well
     */
    public function __construct(private readonly array $secrets = [], private readonly array $words = []) {}

    /**
     * Passwords the panel knows for this server: in its variables and its databases.
     *
     * @return list<string>
     */
    public static function secrets(Server $server): array
    {
        $values = [];
        foreach ($server->variables()->get() as $variable) {
            if (preg_match('~pass|pwd|secret|token|key|auth|login|gslt|webhook~i', $variable->env_variable.' '.$variable->name)) {
                $values[] = (string) ($variable->server_value ?? '');
            }
        }
        foreach ($server->databases as $database) {
            try {
                $values[] = (string) decrypt($database->password);
            } catch (Throwable) {
                $values[] = (string) $database->password;
            }
        }

        // Everyday values would tear holes into the text.
        return array_values(array_unique(array_filter(array_map(trim(...), $values), fn (string $value): bool => strlen($value) >= 3 && ! preg_match('~^(?:true|false|null|none|yes|off|default|changeme|password|admin|root|\d{1,7})$~i', $value))));
    }

    /** Words that follow "password" in a sentence. */
    private const string TALK = '(?:is|was|are|not|has|have|had|must|should|can|cannot|could|will|may|for|from|in|on|of|at|to|by|with|and|or|but|if|as|the|an?|no|set|unset|changed|missing|empty|incorrect|wrong|invalid|required|protected|protection|accepted|rejected|failed|authentication|updated|configured|loaded|found|too|does|did|file|field|option|setting|value|length|check|mismatch|error)\b';

    /** What stands between a name and its value, also inside JSON in JSON and in the text of a web page. */
    private const string IS = '(?:[:=]|=>|&#0*(?:58|61);|&#x0*3[ad];|&colon;|&equals;|%3[ad]|\bis\b(?!\s+'.self::TALK.'))';

    private const string QUOTE = '(?:\\\\{0,4}["\'`]|&quot;|&apos;|&#0*3[49];|&#x0*2[27];|%2[27])';

    /** No address of a player begins with less than this and looks like a version; versions of programs rarely begin with more. */
    private const int SMALL = 40;

    /** Already taken out. */
    private const string OUT = '(?!\[(?:address|password|token|session|email|home|word) \d+\])';

    public function clean(string $text): string
    {
        $text = $this->swap('~-----BEGIN [A-Z ]*PRIVATE KEY-----.*?(?:-----END [A-Z ]*PRIVATE KEY-----|\z)~s', 'token', $text);
        foreach ($this->known() as $pattern) {
            $text = $this->swap($pattern, 'token', $text);
        }
        $words = $this->words;
        usort($words, fn (string $a, string $b): int => strlen($b) <=> strlen($a));
        foreach ($words as $word) {
            $text = $this->swap('~'.preg_quote($word, '~').'~iu', 'word', $text);
        }

        // Name and password inside an address: https://name:password@host
        $text = $this->swap('~(?<=://)[^\s/@:\[\]]*:[^\s/@\[\]]+(?=@)~', 'password', $text);
        // Shapes of keys everybody knows.
        $text = $this->swap('~(?<=/api/webhooks/)\d+/[\w-]+~', 'token', $text);
        $text = $this->swap('~\beyJ[\w-]{6,}\.[\w-]{6,}(?:\.[\w-]*)?~', 'token', $text);
        $text = $this->swap('~\b(?:gh[pousr]_\w{20,}|github_pat_\w{20,}|glpat-[\w-]{16,}|xox[abeprs]-[\w-]{10,}|sk[-_](?:live|test|proj|ant)?[\w-]{20,}|AKIA[0-9A-Z]{16}|AIza[\w-]{30,}|cfxk_\w{10,}|ptl[acr]_\w{20,}|mfa\.[\w-]{60,}|[MNO][\w-]{22,28}\.[\w-]{6}\.[\w-]{27,})~', 'token', $text);
        // The session of a Minecraft player.
        $text = $this->swap('~(?<=token:)[\w-]{8,}(?::[\w-]{8,})?~', 'session', $text);
        // Programs that take a password right after a short option.
        $text = $this->swap('~\b(?:mysql|mysqldump|mysqladmin|mysqlimport|mariadb|mariadb-dump|mariadb-admin)(?:\.exe)?\b[^\n]{0,300}?\s-p["\']?\K'.self::OUT.'[^\s"\']+~', 'password', $text);
        $text = $this->swap('~\b(?:sshpass\s+-p|redis-cli\b[^\n]{0,200}?\s(?:-a|--pass)|(?:curl|wget)\b[^\n]{0,300}?\s(?:-u|--user))\s*["\']?\K'.self::OUT.'[^\s"\']+~', 'password', $text);
        // After a word that announces a secret.
        $text = $this->swap('~\b(?:Bearer|Basic)\s+\K[\w.+/=-]{8,}~i', 'token', $text);
        $text = $this->after('(?:session[ _-]?(?:id|key|token)?|sessid|PHPSESSID|\bsid)', '(?!token:)[\w.:%+/=-]{6,}', 'session', $text);
        $text = $this->after('(?:pass(?:word|wd|phrase|wort|code)|(?<!com|by|tres|sur|over|under)pass|pwd|mot[ _-]de[ _-]passe|contrase(?:ñ|n)a|пароль|密码|كلمة (?:السر|المرور))', '(?![\[{(]\s)(?!(?:yes|no|null|none|true|false)\b)[^\s"\'`,;&)\\\\]{1,200}', 'password', $text);
        $text = $this->after('(?:(?:access|auth|api|app|bot|client|license|private|refresh|secret|security|steam|web)[ _.-]?(?:token|key|secret|id_token)|token|secret|apikey|licen[cs]eKey|gslt|authorization)', '(?!(?:null|none|true|false|Bearer|Basic)\b)[^\s"\'`,;&)\\\\]{4,300}', 'token', $text);
        // "rcon password X", without a sign between. Then the next word must not be one of a sentence.
        $text = $this->swap('~\brcon[ _.-]?pass(?:word|wd)?\s+["\']?\K'.self::OUT.'(?!'.self::TALK.')[^\s"\',;)]{3,}~i', 'password', $text);
        // The same without "rcon": only what does not look like a word.
        $text = $this->swap('~(?<!\[)\bpass(?:word|wd)?\s+["\']?\K'.self::OUT.'(?=[^\s"\',;)]*\d)(?=[^\s"\',;)]*[A-Za-z])[^\s"\',;)]{5,}(?=["\']?(?:\s|$))~im', 'password', $text);
        // "key" alone is a word for many things, so its value has to look like a key: letters and digits mixed, or very long.
        $text = $this->swap('~(?<![\w.-])key'.self::QUOTE.'?\s{0,3}'.self::IS.'\s{0,3}'.self::QUOTE.'?\K'.self::OUT.'(?![A-Za-z]+(?:[_-](?:[A-Za-z]+|\d{1,3}))*\d{0,3}(?![\w+/=-]))(?![\w-]+[:.][\w/])(?:(?=[\w+/=-]*\d)(?=[\w+/=-]*[A-Za-z])[\w+/=-]{8,}|[A-Za-z0-9+/=]{24,})~i', 'token', $text);
        $text = $this->swap('~(?:sv_setsteamaccount|sv_licenseKey|steam_webApiKey|rcon_password|rcon\.password|sv_password|--(?:accessToken|token|password))["\']?\s+["\']?\K'.self::OUT.'[^\s"\']{3,}~i', 'token', $text);

        // What a name announces, line by line, also where the value goes on below.
        $text = (new Secrets($this->mark(...)))->cover($text);
        // What a sentence says about a password: "password for admin: x", "password (rcon): x", "password set to x", "password","x".
        $text = $this->swap('~(?:password|passphrase|passwort|secret|token)(?:\h*\([^()\r\n]{1,40}\)\h*[:=]|\h+(?:for|of)\h+[^\s:=]{1,60}\h*[:=]|\h+(?:(?:was|is|has been)\h+)?(?:generated|created|changed|set|reset)\h*(?:[:=]|\bto\b:?(?=\h*\S*\d)))\h*["\'`]?\K'.self::OUT.'[^\s"\'`]{4,}~i', 'password', $text);
        $text = $this->swap('~(?:password|passwd|secret|token|_pass|_pwd)["\']?\h*[,;\t]\h*["\']?\K'.self::OUT.'(?=[^\s"\',;]*\d)(?=[^\s"\',;]*[A-Za-z])[^\s"\',;]{6,}~i', 'password', $text);
        $text = $this->swap('~\bmcrcon\b[^\r\n]*?\h-p\h*["\']?\K'.self::OUT.'[^\s"\']+|^\h*login\h+[\w.@-]+\h+\K'.self::OUT.'(?=\S*\d)(?=\S*[A-Za-z])\S{6,}~m', 'password', $text);

        $text = $this->swap('~(?<![\w.+-])[\w.+-]{1,64}@(?:[\w-]+\.)+[A-Za-z]{2,24}\b~u', 'email', $text);
        // Addresses, also inside other words. Four numbers of a version look the same: those with a small number in front stay when their word stands before them or .jar behind.
        $text = preg_replace_callback('~(?<![\d.])(?!127\.|0\.0\.0\.0(?!\d)|255\.255\.255\.)(?:0{0,2}(?:25[0-5]|2[0-4]\d|1?\d?\d)\.){3}(?:0{0,2}(?:25[0-5]|2[0-4]\d|1?\d?\d)(?!\d)|[x*](?!\w))~', function (array $found) use ($text): string {
            [$value, $at] = $found[0];
            if ((int) $value < self::SMALL && (preg_match('~[x*]$~', $value) === 1 || preg_match('~version:? "?$|\bv$~i', substr($text, max(0, $at - 12), min(12, $at))) === 1 || preg_match('~\G(?:\.\d|\+\d|[\w.-]{0,80}\.jar)~', $text, $ignored, 0, $at + strlen($value)) === 1)) {
                return $value;
            }

            return $this->mark('address', $value);
        }, $text, flags: PREG_OFFSET_CAPTURE) ?? throw new Refused('not_cleaned', 422);
        $text = $this->disguised($text);
        $text = $this->swap('~(?<=ip-|ec2-|host-)(?:\d{1,3}-){3}\d{1,3}(?!\d)|(?<![\d-])(?:\d{1,3}-){3}\d{1,3}(?=\.[a-z])~i', 'address', $text);
        $text = preg_replace_callback('~(?<![\w:.])(?=[0-9a-fA-F:]{0,40}\d)(?:[0-9a-fA-F]{0,4}:){2,7}[0-9a-fA-F]{0,4}(?![\w:])~', function (array $found): string {
            return $found[0] !== '::1' && filter_var($found[0], FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false ? $this->mark('address', $found[0]) : $found[0];
        }, $text) ?? throw new Refused('not_cleaned', 422);
        // Folders of people. The one of the server itself says nothing about anybody.
        $text = $this->swap('~(?<=/home/)(?!container\b)[^/\s:"\']+|(?<=/Users/)(?!Shared\b)[^/\s:"\']+|(?<=:[\\\\/]Users[\\\\/])(?!Public\b)[^\\\\/\r\n:"\']+|(?<=:\\\\\\\\Users\\\\\\\\)(?!Public\b)[^\\\\/\r\n:"\']+|(?<![\w.\~-])/\Kroot(?=/)~', 'home', $text);

        return $text;
    }

    /** Addresses written so that programs do not see them: 1[.]2[.]3[.]4, 1 . 2 . 3 . 4, 1%2E2, with digits of other scripts, or as one number. */
    private function disguised(string $text): string
    {
        // Signs that stand for a dot, and signs that do so only for numbers no version has.
        $sure = '\h?[\[({]\h?(?:\.|dot)\h?[\])}]\h?|%2[Ee]|&\#0*46;|&\#[xX]0*2[eE];|\\\\{1,2}\.|\h[Dd][Oo][Tt]\h|[\x{3002}\x{FF0E}\x{FF61}\x{2024}]|\x{200B}?\.\x{200B}?';
        $maybe = '\h{1,3}\.\h{1,3}|\.\h{1,3}|_|\h?\|\h?';
        $text = preg_replace_callback('~(?<![\p{Nd}.])(\p{Nd}{1,3})(?:(?<by>'.$sure.')|(?:'.$maybe.'))(\p{Nd}{1,3})(?:'.$sure.'|'.$maybe.')(\p{Nd}{1,3})(?:'.$sure.'|'.$maybe.')(\p{Nd}{1,3})(?!\p{Nd})~u', function (array $found): string {
            $parts = array_map(fn (string $part): int => (int) preg_replace_callback('~\p{Nd}~u', fn (array $one): string => (string) \IntlChar::charDigitValue($one[0]), $part), [$found[1], $found[3], $found[4], $found[5]]);
            $plain = preg_match('~^[\d.]+$~', $found[0]) === 1;

            // The plain ones were looked at before.
            return $plain || max($parts) > 255 || $parts[0] === 127 || $parts === [0, 0, 0, 0] || ($found['by'] === '' && $parts[0] < self::SMALL) ? $found[0] : $this->mark('address', $found[0]);
        }, $text) ?? throw new Refused('not_cleaned', 422);
        // As one number, with other bases or in a list: only where something says that it is an address.
        $text = $this->swap('~(?:(?<![A-Za-z])(?:ip|ipv4|addr|address|host)["\']?\h*[:=]?\h*["\']?[\[({]?\h*|https?://)\K(?:0[xX][0-9A-Fa-f]{8}|\d{9,10}|(?:0\d{1,3}|\d{1,3})(?:\.(?:0\d{1,3}|\d{1,3})){3}|\d{1,3}(?:\h*,\h*\d{1,3}){3})(?![\w.])(?<!127\.0\.0\.1|0\.0\.0\.0)~i', 'address', $text);
        $text = $this->swap('~\b0[xX][0-9A-Fa-f]{1,2}(?:\.0[xX][0-9A-Fa-f]{1,2}){3}\b~', 'address', $text);

        // The new kind inside a link or a name.
        return $this->swap('~(?<![0-9A-Za-z%])[0-9A-Fa-f]{1,4}(?=(?:[0-9A-Fa-f]*%3[Aa]){3})(?:(?:%3[Aa]){1,2}[0-9A-Fa-f]{1,4}){2,7}(?![0-9A-Za-z])|(?<![\w-])[0-9A-Fa-f-]{3,45}(?=\.ipv6-literal\.net)~', 'address', $text);
    }

    /**
     * The values the panel knows, longest first, in the ways they are written: as they are, in other capitals, in an address, in JSON, in a page, and in Base64.
     *
     * @return list<string> patterns
     */
    private function known(): array
    {
        $secrets = $this->secrets;
        usort($secrets, fn (string $a, string $b): int => strlen($b) <=> strlen($a));
        $patterns = [];
        foreach ($secrets as $secret) {
            $mixed = preg_match('~\d~', $secret) + preg_match('~\p{L}~u', $secret) + preg_match('~[^\p{L}\d]~u', $secret) > 1;
            $quoted = array_map(fn (string $one): string => preg_quote($one, '~'), array_unique([$secret, rawurlencode($secret), urlencode($secret), trim((string) json_encode($secret), '"'),
                trim((string) json_encode($secret, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), '"'), htmlspecialchars($secret, ENT_QUOTES)]));
            $any = '(?:'.implode('|', $quoted).')';
            if (strlen($secret) < 6) {
                // A short one is only taken out where it stands alone, and a plain word only where it is a value.
                $patterns[] = $mixed ? '~(?<![\w])'.$any.'(?![\w])~' : '~(?:[:=]\s*["\']?|["\'])\K'.$any.'(?![\w])~';

                continue;
            }
            // "Survival" as a password must not take out "survival" everywhere.
            $patterns[] = '~'.$any.'~'.($mixed || strlen($secret) >= 12 ? 'iu' : '');
            // Three ways, depending on what stands before it. The signs at both ends mix with the neighbours, so they are left to the pattern.
            $inside = [];
            foreach ([0, 1, 2] as $before) {
                $first = (int) ceil($before * 8 / 6);
                $last = intdiv(($before + strlen($secret)) * 8, 6);
                $inside[] = preg_quote(substr(base64_encode(str_repeat('a', $before).$secret), $first, $last - $first), '~');
            }
            $inside = array_unique([...$inside, ...array_map(fn (string $one): string => strtr($one, ['\+' => '\-', '/' => '_']), $inside)]);
            $patterns[] = '~[A-Za-z0-9+/_-]*(?:'.implode('|', $inside).')[A-Za-z0-9+/_-]*={0,2}~';
        }

        return $patterns;
    }

    /** The value after a name: up to the closing quote when there is one, else one word. */
    private function after(string $names, string $value, string $kind, string $text): string
    {
        $begin = $names.self::QUOTE.'?';
        $least = $kind === 'token' ? 4 : 1;
        $quoted = $kind === 'session' ? '' : '~(?<!unexpected )(?<!invalid )(?<!illegal )'.$begin.'\s{0,3}(?:'.self::IS.'\s{0,3}|\s)(?<q>'.self::QUOTE.')\K'.self::OUT.'(?!\k<q>)[^\r\n]{'.$least.',300}?(?=\k<q>|$)~imu';
        if ($quoted !== '') {
            $text = $this->swap($quoted, $kind, $text);
        }

        return $this->swap('~'.$begin.'\s{0,3}'.self::IS.'\s{0,3}'.self::QUOTE.'?\K'.self::OUT.$value.'~iu', $kind, $text);
    }

    private function swap(string $pattern, string $kind, string $text): string
    {
        // A pattern that gives up must not let the text pass as if it were clean.
        return preg_replace_callback($pattern, fn (array $found): string => $this->mark($kind, $found[0]), $text) ?? throw new Refused('not_cleaned', 422);
    }

    private function mark(string $kind, string $value): string
    {
        $this->counts[$kind] = ($this->counts[$kind] ?? 0) + 1;
        $value = $kind === 'word' ? mb_strtolower($value) : $value;
        $number = $this->seen[$kind][$value] ??= count($this->seen[$kind] ?? []) + 1;

        return "[$kind $number]";
    }
}
