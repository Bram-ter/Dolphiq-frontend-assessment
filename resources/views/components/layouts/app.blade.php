<!DOCTYPE html>

<!--[if lte IE 2]>
<comment> Developed by: Dolphiq - The Software Tailors | info@dolphiq.nl | https://dolphiq.nl</comment>
<pre>

  ____        _       _     _               _
 |  _ \  ___ | |_ __ | |__ (_) __ _   _ __ | |
 | | | |/ _ \| |  _ \|  _ \| |/ _  | |  _ \| |
 | |_| | (_) | | |_) | | | | | (_| |_| | | | |
 |____/ \___/|_| .__/|_| |_|_|\__, (_)_| |_|_|
               |_|               |_|

</pre>
<![endif]-->

<html lang="{{ str_replace(" _", "-" , app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link rel="icon" type="image/png" href="/build/portal/images/favicon-96x96.png" sizes="96x96"/>
    <link rel="icon" type="image/svg+xml" href="/build/portal/images/favicon.svg"/>
    <link rel="shortcut icon" href="/build/portal/images/favicon.ico"/>
    <link rel="apple-touch-icon" sizes="180x180" href="/build/portal/images/apple-touch-icon.png"/>
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name', 'Laravel') }}"/>
    <link rel="manifest" href="/build/portal/images/site.webmanifest"/>
    <meta name="theme-color" content="var(--color-primary)"/>

    {{ Vite::useHotFile(storage_path('vite.hot'))->useBuildDirectory('build')->useManifestFilename('manifest.json')->withEntryPoints(['resources/css/app.css', 'resources/js/app.js']) }}

    @livewireStyles
</head>
<body class="antialiased flex flex-col min-h-screen">

<x-partials.header class="shadow-md relative z-100 bg-white container"/>

{{ $slot }}

<x-partials.footer class="grow-0 mt-auto"/>

@livewireScripts
@fluxScripts
</body>
</html>
