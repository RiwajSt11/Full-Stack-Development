@extends('layout')

@section('title', 'Padhai')

@section('content')
  <section id="home" class="welcome">
    <div class="welcome-text">
      <h2>Welcome to Padhai</h2>
      <p>
        A free place for students to learn. Find courses, notes, videos and
        audio lessons.
      </p>
      <a href="#courses" class="button">See Courses</a>
    </div>
    <figure>
      <img
        src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800"
        alt="A student studying at a desk"
      />
      <figcaption>Ramrari padhna lai Padhai.</figcaption>
    </figure>
  </section>

  <div class="page">
    <main>
      <section id="courses">
        <h2>Courses ({{ number_format($totalRecords) }})</h2>
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search" value="{{ $search }}">
          <select name="filter">
            <option value="">All</option>
            @foreach ($levels as $level)
              <option value="{{ (int) $level['LevelID'] }}"
                {{ (string) $level['LevelID'] === $filter ? 'selected' : '' }}>
                {{ $level['LevelName'] }}
              </option>
            @endforeach
          </select>
          <button type="submit" class="button">Search</button>
          <a href="index.php" class="reset-link">Reset</a>
        </form>

        <div class="courses">
          @forelse ($courses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p>No courses match your search.</p>
          @endforelse
        </div>

        <div class="pagination">
          @foreach ($paginationLinks as $link)
            <a class="{{ $link['active'] ? 'active' : '' }}" href="{{ $link['url'] }}">{{ $link['page'] }}</a>
          @endforeach
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="courses">
          @forelse ($beginnerCourses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p>No beginner courses found.</p>
          @endforelse
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          @forelse ($courseSummaries as $summary)
            <li>{{ $summary }}</li>
          @empty
            <li>No courses to display.</li>
          @endforelse
        </ul>
        <p>Total study time: {{ formatDuration($totalWeeks) }}</p>
      </section>

      <section id="notes">
        <h2>Study Notes</h2>

        <div class="notes">
          <article>
            <h3>Notes</h3>
            <ul>
              <li><a href="#notes">Algebra summary</a></li>
              <li><a href="#notes">Laws of motion</a></li>
              <li><a href="#notes">How to write an essay</a></li>
            </ul>
          </article>

          <article>
            <h3>Practice Papers</h3>
            <ul>
              <li><a href="#notes">Maths test 1</a></li>
              <li><a href="#notes">Science quiz</a></li>
              <li><a href="#notes">Grammar sheet</a></li>
            </ul>
          </article>
        </div>
      </section>

      <section id="media">
        <h2>Video and Audio</h2>

        <div class="media">
          <figure>
            <video controls>
              <source
                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                type="video/mp4"
              />
              Your browser cannot play this video.
            </video>
            <figcaption>Video</figcaption>
          </figure>

          <figure>
            <audio controls>
              <source
                src="https://samplelib.com/mp3/sample-3s.mp3"
                type="audio/mpeg"
              />
              Your browser cannot play this audio.
            </audio>
            <figcaption>Audio</figcaption>
          </figure>
        </div>
      </section>
    </main>

    <aside>
      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#notes">Download notes</a></li>
        </ul>
      </section>

      <section>
        <h2>Important Dates</h2>
        <ul>
          <li>5 Dec - Maths quiz</li>
          <li>10 Dec - Science report</li>
          <li>20 Dec - Exams start</li>
        </ul>
      </section>
    </aside>
  </div>
@endsection
