@extends(config('auth-module.layout'))

@section('title', "Login")

@section('content') 
<div class="card mb-3" style="max-width: 400px; margin: 0 auto;">
    <h3 class="card-header">Login</h3>

    <form method="POST" action="{{ route('auth.login') }}" novalidate>
        @csrf
        <div class="card-body">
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
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Login</button>
        </div>
    </form>
    
</div>
<div style="max-width: 400px; margin: 0 auto;">
    <a href="{{ route('auth.show.register.form') }}">Don't have an account? Register here.</a>
</div>
@endsection