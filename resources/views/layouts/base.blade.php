<!DOCTYPE html>
<html
      lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

      {{-- @PwaHead --}}
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <meta name="user-authenticated" content="{{ auth()->check() ? 'true' : 'false' }}">
      <meta property="og:url" content="@yield('url', config('app.url'))" />
      <meta property="og:site_name" content="{{ setting('name', 'starter') }}" />

      @php($title=Str::title(str_replace(['.', '_'], ' ',  request()->route()->getName())))
      <title>@yield('title', $title) - {{ setting('name', 'starter') }}</title>
      <meta property="og:title" content="@yield('title', $title) - {{ setting('name', 'starter') }}" />
      <meta name="twitter:title" content="@yield('title', $title) - {{ setting('name', 'starter') }}" />

      <meta name="description" content="@yield('description', setting('details', 'dummy description') ) - {{ setting('name', 'starter') }}">
      <meta property="og:description" content="@yield('description', setting('details', 'dummy description') ) - {{ setting('name', 'starter') }}" />
      <meta name="twitter:description" content="@yield('description', setting('details', 'dummy description') ) - {{ setting('name', 'starter') }}" />

      <meta property="og:image:width" content="1536" />
      <meta property="og:image:height" content="1024" />
      <meta name="twitter:card" content="summary" />
      {{-- <link rel="shortcut icon" href="{{ url(asset('logo.png')) }}"> --}}
      {{-- <link rel="shortcut icon" href="@yield('image', getSettingImage('iconImage', 'icon'))">
      <meta property="og:image" content="@yield('image', getSettingImage('iconImage', 'icon'))" />
      <meta property="og:image:secure_url" content="@yield('image', getSettingImage('iconImage', 'icon'))" />
      <meta name="twitter:image" content="@yield('image', getSettingImage('iconImage', 'icon'))" /> --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body 
 x-cloak
      x-data="{ 
          theme: $persist(null)
      }" 
      :data-theme="theme">
        @yield('body')
        <x-toast />
        {{-- @RegisterServiceWorkerScript --}}


    </body>

</html>
