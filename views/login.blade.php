@extends('layout')

@section('title', 'Login - Padhai')

@section('content')
  <div class="page">
    <main>
      <section>
        <h2>Login</h2>

        @if ($error)
          <ul class="errors">
            <li>{{ $error }}</li>
          </ul>
        @endif

        <form method="post" class="course-form">
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ $enteredUsername }}">
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
          </div>

          <div class="form-actions">
            <button type="submit" class="button">Login</button>
            <a href="register.php">Need an account?</a>
          </div>
        </form>
      </section>
    </main>
  </div>
@endsection
