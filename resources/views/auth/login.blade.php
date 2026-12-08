@extends('layouts.app')

@section('content') 
<div class="card" style="max-width: 400px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="{{ route('auth.login') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email">Email address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>

            </div>

            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</div>
@endsection