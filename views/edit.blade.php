@extends('layout')

@section('title', 'Edit Course - Padhai')

@section('content')
  <div class="page">
    <main>
      <section>
        <h2>Edit Course</h2>

        @if ($errors)
          <ul class="errors">
            @foreach ($errors as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        @endif

        <form method="post" class="course-form">
          <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ $title }}">
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ $description }}</textarea>
          </div>

          <div class="form-group">
            <label for="length_weeks">Length (weeks)</label>
            <input type="number" id="length_weeks" name="length_weeks" min="1" value="{{ $lengthWeeks }}">
          </div>

          <div class="form-group">
            <label for="level_id">Level</label>
            <select id="level_id" name="level_id">
              <option value="">Unspecified</option>
              @foreach ($levels as $level)
                <option value="{{ (int) $level['LevelID'] }}"
                  {{ (string) $level['LevelID'] === (string) $levelId ? 'selected' : '' }}>
                  {{ $level['LevelName'] }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="image_url">Image URL</label>
            <input type="text" id="image_url" name="image_url" value="{{ $imageUrl }}">
          </div>

          <div class="form-group">
            <label for="image_alt">Image Alt Text</label>
            <input type="text" id="image_alt" name="image_alt" value="{{ $imageAlt }}">
          </div>

          <div class="form-actions">
            <button type="submit" class="button">Save changes</button>
            <a href="index.php">Cancel</a>
          </div>
        </form>
      </section>
    </main>
  </div>
@endsection
