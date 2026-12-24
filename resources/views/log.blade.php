<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="color-scheme" content="light dark">
<title>{{ $name }}</title>
<style>{!! $style !!}</style>
</head>
<body>
<header>
<h1><bdi>{{ $name }}</bdi></h1>
<p>{{ trans('ext-logs::guest.until', ['date' => "\u{2068}$until\u{2069}"]) }} {{ trans('ext-logs::guest.cleaned') }}</p>
<a class="raw" href="{{ $raw }}">{{ trans('ext-logs::guest.raw') }}</a>
</header>
@if ($found !== [])
<section>
<h2>{{ trans('ext-logs::guest.found') }}</h2>
@foreach ($found as $one)
<article class="is-{{ $one['level'] }}">
<h3>{{ $one['title'] }}</h3>
<p>{{ $one['do'] }}</p>
<code dir="ltr">{{ $one['line'] }}</code>
</article>
@endforeach
</section>
@endif
<main dir="ltr">
@if ($left > 0)
<p class="left" dir="auto">{{ trans('ext-logs::guest.left', ['count' => $left]) }}</p>
@endif
{{ $lines }}
</main>
</body>
</html>
