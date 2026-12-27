@extends('layout')

@section('title', 'Delete Course - Padhai')

@section('content')
  <div class="page">
    <main>
      <section>
        <h2>Delete Course</h2>

        @if ($error)
          <p class="error">{{ $error }}</p>
        @endif

        <p>Are you sure you want to delete <strong>{{ $title }}</strong>?</p>

        <form method="post" class="form-actions">
          <button type="submit" class="button button-danger">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>
@endsection
