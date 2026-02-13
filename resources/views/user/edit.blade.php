@extends('layouts.main', ['title' => 'User'])
@section('title-content')
<i class="fas fa-user-tie mr-2"></i> User
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" class="card card-yellow card-outline" action="{{ route('user.update', ['user'=>$user->id]) }}">
            <div class="card-header">
                <h3 class="card-title">Ubah User</h3>
            </div>

            <div class="card-body">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <x-input name="name" type="text" :value="$user->name"/>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <x-input name="username" type="text" :value="$user->username"/>
                </div>
                <div class="form-group">
                    <label>Role / Peran</label>
                    <x-select name="role" :value="$user->role" :options="[['', 'Pilih:'], ['petugas', 'Petugas'], ['admin', 'Administrator']]" />
                </div>
                    <div class="form-group">
                        <label>Password Baru <br>
                        (kosongkan jika tidak ingin diubah)</label>
                        <div class="input-group">
                            <x-input id="password_baru" name="password_baru" type="password" class="form-control" />
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" id="toggle-password-edit">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div id="password-progress-edit" class="progress-bar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <ul id="password-requirements-edit" class="text-muted small mt-2">
                            <li id="req-length-edit">❌ Minimal 8 karakter</li>
                            <li id="req-lower-edit">❌ Ada huruf kecil</li>
                            <li id="req-upper-edit">❌ Ada huruf besar</li>
                            <li id="req-number-edit">❌ Ada angka</li>
                            <li id="req-symbol-edit">❌ Ada simbol (@$!%*#?&)</li>
                        </ul>
                    </div>
                <div class="form-group">
                    <label>Password Konfirmasi</label>
                    <x-input name="password_baru_confirmation" type="password" />
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update User
                </button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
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
</script>
@endpush
