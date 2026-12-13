<meta charset="UTF-8">
<link rel="shortcut icon" href="{{ asset('landing/images/evote/logo.svg') }}" type="image/svg+xml">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'E-Voting')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.6.0/remixicon.css">
<link rel="stylesheet" href="{{ asset('landing/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('landing/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('landing/css/slick.css') }}">
<link rel="stylesheet" href="{{ asset('landing/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('landing/css/media.css') }}">
<style>
.nav-link-item {
    font-size: 18px;
    font-weight: 600;
    line-height: 24px;
    color: #FFF;
    transition: all .3s ease;
    text-decoration: none;
}
.nav-link-item:hover, .nav-link-item.active {
    color: #9FD456 !important;
}
.evote-icon-box {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: rgba(159, 212, 86, 0.14);
    border: 1px solid rgba(159, 212, 86, 0.35);
    color: #9FD456;
    font-size: 30px;
}
.evote-icon-box--center {
    background-color: #E7F0E9;
    border-color: #CBE0CE;
    color: #10271D;
}
.evote-step-circle {
    background-color: #F4F8F4;
    border: 1px solid #DCE8DC;
    color: #10271D;
    font-size: 64px;
}
</style>
@stack('styles')