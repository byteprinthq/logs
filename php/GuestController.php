<?php

declare(strict_types=1);

namespace Logs;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use IntlDateFormatter;

/** The page for people without an account. No scripts, nothing from other addresses, nothing for search engines. */
final class GuestController
{
    private const array LANGUAGES = ['en' => 'en', 'ar' => 'ar', 'de' => 'de', 'fr' => 'fr', 'es' => 'es', 'ru' => 'ru', 'zh' => 'zh-Hans'];

    /** So many lines are drawn. The whole text is one press away. */
    private const int DRAWN = 10_000;

    public function show(Request $request, string $key): Response
    {
        app()->setLocale(self::LANGUAGES[$request->getPreferredLanguage(array_keys(self::LANGUAGES)) ?? 'en'] ?? 'en');
        $share = $this->find($key);
        $style = (string) file_get_contents(__DIR__.'/../resources/guest.css');
        if ($share === null) {
            return $this->sealed(response()->view('ext-logs::gone', ['style' => $style], 404), $style);
        }
        $text = $share->plain();
        $part = Part::of($share->path, 0, $text, strlen($text));
        $first = max(0, count($part->lines) - self::DRAWN);

        return $this->sealed(response()->view('ext-logs::log', [
            'style' => $style,
            'name' => Lines::seen(Path::name($share->path)),
            'lines' => new \Illuminate\Support\HtmlString($this->draw($part, $first)),
            'left' => $first,
            'count' => count($part->lines),
            'until' => $this->day($share->ends_at ?? now()->toImmutable()),
            'raw' => url("/extensions/logs/$key/raw"),
            'found' => (new Known(Owner::rules(), 4))->find([$part]),
        ]), $style);
    }

    public function raw(string $key): Response
    {
        $share = $this->find($key);
        if ($share === null) {
            return $this->show(request(), $key);
        }

        return $this->closed(response(Lines::seen($share->plain()), 200, ['Content-Type' => 'text/plain; charset=utf-8', 'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'none'; sandbox"]));
    }

    private function find(string $key): ?Share
    {
        return preg_match('~^[A-Za-z0-9]{43}$~D', $key) && Owner::get('share_on') ? Share::at($key) : null;
    }

    private function draw(Part $part, int $first): string
    {
        $html = '';
        $steps = 0;
        $count = count($part->lines);
        for ($n = $first; $n < $count; $n++) {
            $mark = $part->marks[$n];
            if ($mark === 's' && $steps === 0) {
                for ($steps = 1; $n + $steps < $count && $part->marks[$n + $steps] === 's'; $steps++);
                $html .= $steps > 2 ? '<details><summary>'.e(self::steps($steps)).'</summary>' : '';
                $steps = $steps > 2 ? $steps : -$steps;
            }
            $html .= '<div class="m-'.$mark.'" id="L'.($n + 1).'"><a href="#L'.($n + 1).'" aria-label="'.($n + 1).'">'.($n + 1).'</a><span>'.e($part->lines[$n])."\n</span></div>";
            if ($steps !== 0) {
                $folded = $steps > 0;
                $steps += $folded ? -1 : 1;
                $html .= $folded && $steps === 0 ? '</details>' : '';
            }
        }

        return $html;
    }

    private static function steps(int $count): string
    {
        return trans_choice('ext-logs::guest.steps', $count, ['count' => $count]);
    }

    private function day(CarbonImmutable|\DateTimeInterface $day): string
    {
        return (string) IntlDateFormatter::create(app()->getLocale(), IntlDateFormatter::LONG, IntlDateFormatter::SHORT, 'UTC')?->format($day).' UTC';
    }

    private function sealed(Response $answer, string $style): Response
    {
        $answer->headers->set('Content-Security-Policy', "default-src 'none'; style-src 'sha256-".base64_encode(hash('sha256', $style, true))."'; base-uri 'none'; form-action 'none'; frame-ancestors 'none'");

        return $this->closed($answer);
    }

    private function closed(Response $answer): Response
    {
        foreach (['X-Robots-Tag' => 'noindex, nofollow, noarchive', 'Referrer-Policy' => 'no-referrer', 'X-Content-Type-Options' => 'nosniff', 'X-Frame-Options' => 'DENY', 'Cache-Control' => 'private, no-store'] as $name => $value) {
            $answer->headers->set($name, $value);
        }

        return $answer;
    }
}
