<article>
  @if (!empty($course['image']))
    <img src="{{ $course['image'] }}" alt="{{ $course['alt'] ?? '' }}" />
  @endif
  <h3>{{ $course['title'] }}</h3>
  <p>{{ $course['description'] ?? '' }}</p>
  <p><span>{{ ucfirst($course['level']) }} · {{ $course['length'] }}</span></p>
  <p class="card-actions">
    <a href="#notes">See notes</a>
    <a class="edit" href="edit.php?id={{ (int) $course['CourseID'] }}">Edit</a>
    <a class="delete" href="delete.php?id={{ (int) $course['CourseID'] }}">Delete</a>
  </p>
</article>
