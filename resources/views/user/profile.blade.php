@extends('layouts.main', ['title' => 'Profile'])
@section('title-content')
<i class="fas fa-user-cog mr-2"></i> Profile
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-purple card-outline text-center">
            <!-- Header / Background -->
            <div class="profile-header" style="position: relative;">
                <img src="{{ asset('images/profile-bg.jpg') }}" class="img-fluid w-100" style="height:180px; object-fit:cover; filter:blur(3px);">
                <div style="position:absolute; top:90%; left:50%; transform:translate(-50%, -50%);">
                    <img src="{{ $user->profile_photo ? asset('storage/'.$user->profile_photo) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=random&size=128' }}" 
                        class="rounded-circle border" style="width:150px; height:150px; object-fit:cover; border:5px solid white;">
                </div>
            </div>
            <!-- Body -->
            <div class="card-body mt-5">
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->role }}</p>

                <div class="row text-center mt-4">
                    <div class="col">
                        <p class="text-muted">DI BUAT</p>
                        <h5>{{ $user->created_at }}</h5>
                    </div>
                    <div class="col">
                        <p class="text-muted">USERNAME</p>
                        <h5>{{ $user->username }}</h5>
                    </div>
                    <div class="col">
                        <p class="text-muted">DI UPDATE</p>
                        <h5>{{ $user->updated_at }}</h5>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer">
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection
