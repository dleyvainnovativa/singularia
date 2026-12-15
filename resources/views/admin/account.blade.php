@extends('layouts.admin')
@section('title', 'Mi cuenta')
@section('page-title', 'Mi cuenta')

@section('content')
    <div class="admin-card" style="max-width:560px">
        <h2>Datos</h2>
        <p class="card-sub">{{ $user->name }} · {{ $user->email }}</p>
    </div>

    <div class="admin-card" style="max-width:560px">
        <h2>Cambiar contraseña</h2>

        @if($errors->updatePassword->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->updatePassword->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.account.password') }}" data-loading>
            @csrf @method('PUT')
            <div class="form-field">
                <label for="current_password">Contraseña actual</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password" required>
            </div>
            <div class="form-field">
                <label for="password">Nueva contraseña</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required>
            </div>
            <div class="form-field">
                <label for="password_confirmation">Confirmar nueva contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn"><i class="fa-solid fa-check"></i> Actualizar contraseña</button>
            </div>
        </form>
    </div>
@endsection
