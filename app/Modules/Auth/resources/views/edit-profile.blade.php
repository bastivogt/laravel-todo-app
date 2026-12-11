@extends(config('auth-module.layout'))


@section('title', 'Edit Profile')

@section('content')
<div class="card mb-3">
    <h3 class="card-header">Edit Profile</h3>
    <form method="POST" action="{{ route('auth.update.profile') }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </div>
    </form>
</div>
<div>
<a href="{{ route('auth.edit.password') }}">Edit Password</a>
</div>
<div>
<a href="{{ url(config('auth-module.home_url')) }}">{{ config('auth-module.home_label') }}</a>
</div>
@endsection