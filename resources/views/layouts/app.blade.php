<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', __('messages.nav_brand') . ' | Software Developer & Backend Engineer')</title>

  <!-- SEO Meta Tags -->
  <meta name="description" content="@yield('meta_description', 'Official enterprise portfolio of Ahmed Mahmoud Ali Al-Faqih, Software Developer specializing in Laravel, PHP, Python, C++, MySQL backend engineering, and Cybersecurity.')">
  <meta name="keywords" content="Ahmed Mahmoud Ali Al-Faqih, Software Developer, Backend Developer, Laravel Developer, PHP, Cybersecurity, Python, C++, MySQL, REST API, Portfolio">
  <meta name="author" content="Ahmed Mahmoud Ali Al-Faqih">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Multilingual SEO Hreflang Tags -->
  <link rel="alternate" hreflang="en" href="{{ route('lang.switch', 'en') }}" />
  <link rel="alternate" hreflang="ar" href="{{ route('lang.switch', 'ar') }}" />

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="@yield('og_title', __('messages.nav_brand') . ' | Software Developer & Backend Engineer')">
  <meta property="og:description" content="@yield('og_description', 'Software Developer specializing in resilient backend architecture, Laravel, Python, C++, MySQL, and Cybersecurity principles.')">
  <meta property="og:image" content="{{ asset('assets/images/profile.png') }}">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Ahmed Mahmoud Ali Al-Faqih | Software Developer">
  <meta name="twitter:description" content="Portfolio of Ahmed Mahmoud Ali Al-Faqih - Software Developer & Cybersecurity Bachelor's Student.">
  <meta name="twitter:image" content="{{ asset('assets/images/profile.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Stylesheets -->
  <link rel="stylesheet" href="{{ asset('src/css/variables.css') }}">
  <link rel="stylesheet" href="{{ asset('src/css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('src/css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('src/css/layout.css') }}">
  @if (app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('src/css/rtl.css') }}">
  @endif

  <!-- Structured Data (Schema.org JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Person",
    "name": "Ahmed Mahmoud Ali Al-Faqih",
    "jobTitle": "Software Developer",
    "alumniOf": "Cybersecurity Studies",
    "knowsAbout": ["Software Engineering", "Laravel", "PHP", "Python", "C++", "MySQL", "Cybersecurity", "REST APIs"],
    "url": "https://ahmedalfaqih.dev"
  }
  </script>
</head>
<body>
  @yield('content')
</body>
</html>
