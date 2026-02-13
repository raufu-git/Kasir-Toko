@extends('layouts.main', ['title' => 'User'])
@section('title-content')
<i class="fas fa-user-tie mr-2"></i> User 
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data" class="p-4 border rounded shadow-sm bg-white">
            @csrf
            <h3 class="mb-4 text-center">Buat User Baru</h3>

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <x-input name="name" type="text" />
            </div>

            <!-- Username -->
            <div class="mb-3">
                <label>Username</label>
                <x-input name="username" type="text" />
            </div>

            <!-- Role -->
            <div class="mb-3">
                <label>Role / Peran</label>
                <x-select name="role" :options="[['', 'Pilih:'], ['petugas', 'Petugas'], ['admin', 'Administrator']]" />
            </div>

            <!-- Foto Profil -->
            <div class="mb-3">
                <label>Foto Profil (Opsional)</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*">
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label>Password</label>
                <div class="input-group">
                    <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}">
                    <div class="input-group-text" style="cursor:pointer;" onclick="togglePassword('password','toggleIcon1')">
                        <span id="toggleIcon1" class="fas fa-eye"></span>
                    </div>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                <div class="progress mt-2" style="height: 8px;">
                    <div id="password-progress" class="progress-bar" role="progressbar" style="width: 0%"></div>
                </div>
                <ul id="password-requirements" class="text-muted small mt-2">
                    <li id="req-length">❌ Minimal 8 karakter</li>
                    <li id="req-lower">❌ Ada huruf kecil</li>
                    <li id="req-upper">❌ Ada huruf besar</li>
                    <li id="req-number">❌ Ada angka</li>
                    <li id="req-symbol">❌ Ada simbol (@$!%*#?&)</li>
                </ul>
            </div>

            <!-- Password Konfirmasi -->
            <div class="mb-4">
                <label>Password Konfirmasi</label>
                <div class="input-group">
                    <input id="password-confirm" name="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" value="{{ old('password_confirmation') }}">
                    <div class="input-group-text" style="cursor:pointer;" onclick="togglePassword('password-confirm','toggleIcon2')">
                        <span id="toggleIcon2" class="fas fa-eye"></span>
                    </div>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Simpan User</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    // Password strength
    $('input[name="password"]').on('input', function () {
        const val = $(this).val();

        const rules = {
            length: val.length >= 8,
            lower: /[a-z]/.test(val),
            upper: /[A-Z]/.test(val),
            number: /[0-9]/.test(val),
            symbol: /[@$!%*#?&]/.test(val),
        };

        for (const [rule, passed] of Object.entries(rules)) {
            const el = $('#req-' + rule);
            if(el.length){
                el.text((passed ? '✅ ' : '❌ ') + el.text().replace(/^✅ |^❌ /, ''));
                el.css('color', passed ? 'green' : 'red');
            }
        }

        let score = Object.values(rules).filter(v => v).length;
        let percent = (score / 5) * 100;

        const progress = $('#password-progress');
        if(progress.length){
            progress.css('width', percent + '%');
            if (percent < 40) progress.removeClass().addClass('progress-bar bg-danger');
            else if (percent < 80) progress.removeClass().addClass('progress-bar bg-warning');
            else progress.removeClass().addClass('progress-bar bg-success');
        }
    });
});

function togglePassword(inputId, iconId) {
    const pass = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        pass.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>
@endpush
