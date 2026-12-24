<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="color-scheme" content="light dark">
<title>{{ trans('ext-logs::guest.gone') }}</title>
<style>{!! $style !!}</style>
</head>
<body>
<header>
<h1>{{ trans('ext-logs::guest.gone') }}</h1>
<p>{{ trans('ext-logs::guest.gone_text') }}</p>
</header>
</body>
</html>
