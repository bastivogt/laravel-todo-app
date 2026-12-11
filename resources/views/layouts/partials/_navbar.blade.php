<nav class="navbar navbar-expand-lg bg-dark navbar-dark" data-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/">Todo App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
      </ul>
      <ul class="navbar-nav mb-2 mb-lg-0">
        @guest
          <li class="nav-item">
            <a class="nav-link" href="{{ route('auth.show.login.form') }}">Login</a>
          </li>
        @endguest
        @auth
            <li class="nav-item d-flex align-items-center">
                <a href="{{ route('auth.edit.profile') }}" class="nav-link">Hello, {{ auth()->user()->name }}!</a>
            </li>

          <li class="nav-item d-flex align-items-center">
            <form method="POST" action="{{ route('auth.logout') }}">
              @csrf
              <button type="submit" class="nav-link btn btn-link" style="display: inline; padding: 0; border: none; background: none;">Logout</button>
            </form>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>