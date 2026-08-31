<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>@yield('title', 'Aakar Architects & Consultants | Mumbai')</title>
<meta name="description" content="@yield('meta_description', 'Aakar Architects & Consultants — a single window liaisoning consultant simplifying real estate approvals across the Mumbai Metropolitan Region since 2005.')">
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=DM+Sans:wght@300;400;500&family=DM+Mono:wght@300;400&display=swap" rel="stylesheet">
<link href="{{ asset('css/site.css') }}?v=9" rel="stylesheet">
@stack('styles')
</head>
<body>
<div class="cursor-dot" id="cursorDot"></div>
<div class="cursor-ring" id="cursorRing"></div>

@include('partials.nav')

@yield('content')

@include('partials.footer')

<script src="{{ asset('js/site.js') }}?v=8"></script>
@stack('scripts')
</body>
</html>
