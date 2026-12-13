@extends('landing.layouts.app')

@section('title', 'Beranda E-Voting - ' . ($room['title'] ?? 'Pemilihan Umum'))

@section('content')
    {{-- 1. Hero Section --}}
    @include('landing.sections.hero')

    {{-- 2. Keunggulan Sistem E-Voting --}}
    @include('landing.sections.services')

    {{-- 3. Bilik Akses Input Room Key (Token) --}}
    @include('landing.sections.appointment')

    {{-- 4. Daftar Kandidat Paslon --}}
    @include('landing.sections.team')

    {{-- 5. Alur Pemilihan --}}
    @include('landing.sections.process')

    {{-- 6. Tanya Jawab (FAQ) --}}
    @include('landing.sections.faq')
@endsection
