<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="/Login_system/index.php">iSecure</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <?php
      if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
        echo '<li class="nav-item">
          <a class="nav-link" href="/Login_system/welcome.php">Welcome</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/Login_system/logout.php">Logout</a>
        </li>';
      } else {
        echo '<li class="nav-item">
          <a class="nav-link" href="/Login_system/login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/Login_system/signup.php">Signup</a>
        </li>';
      }
      ?>
    </ul>
  </div>
</nav>