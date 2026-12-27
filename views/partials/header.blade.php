<header>
  <div class="header-text">
    <h1 class="logo">Padhai</h1>
  </div>

  <nav>
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add Course</a></li>
      <li><a href="index.php#notes">Notes</a></li>
      <li><a href="index.php#media">Video and Audio</a></li>
      <li><a href="index.php#contact">Contact</a></li>
      @if ($username)
        <li><span class="nav-user">{{ $username }}</span></li>
        <li><a href="logout.php">Logout</a></li>
      @else
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      @endif
    </ul>
  </nav>
</header>
