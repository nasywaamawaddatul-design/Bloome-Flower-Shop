
@extends('layout.user')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 style="color: #8e5a9e; font-weight: 700;">Profil Saya ♡</h2>
        <p class="text-muted">Kelola informasi akun Bloomé kamu</p>
    </div>

    <div class="card shadow-sm mb-4"
         style="border: none; border-radius: 18px;">
        <div class="card-body p-4">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="card shadow-sm mb-4"
         style="border: none; border-radius: 18px;">
        <div class="card-body p-4">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="card shadow-sm"
         style="border: none; border-radius: 18px;">
        <div class="card-body p-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
