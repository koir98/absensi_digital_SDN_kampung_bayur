@extends('layouts.app')

@section('title', $setting->nama_sekolah . ' – Profil Sekolah')
@section('page-title', 'Profil Sekolah')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-8 py-8">
    @include('public.partials.hero')
    @include('public.partials.profil')
    @include('public.partials.staff')
    @include('public.partials.fasilitas')
    @include('public.partials.galeri')
    @include('public.partials.berita')
    @include('public.partials.pengumuman')
    @include('public.partials.ppdb')
    @include('public.partials.kontak')
</div>
@endsection