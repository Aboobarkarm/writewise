<?php
// Navbar component for Writewise
// Load configuration first (before any session starts)
require_once 'config.php';
require_once 'auth_functions.php';

// Check if user is logged in
$isLoggedIn = isLoggedIn();
$currentUser = getCurrentUser();
?>
<nav class="navbar">
  <div class="nav-container">
    <div class="nav-brand">
      <a href="index.php">Writewise</a>
    </div>
    
    <button class="nav-toggle" onclick="toggleNav()">
      <span></span>
      <span></span>
      <span></span>
    </button>
    
    <div class="nav-menu" id="navMenu">
      <a href="index.php" class="nav-link">Home</a>
      
      <?php if ($isLoggedIn): ?>
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <div class="nav-user">
          <a href="logout.php" class="nav-link logout-link">Logout</a>
        </div>
      <?php else: ?>
        <a href="login.php" class="nav-link">Login</a>
        <a href="register.php" class="nav-link">Register</a>
      <?php endif; ?>
      
      <a href="#" class="nav-link">About</a>
      <a href="#" class="nav-link">Contact</a>
    </div>
  </div>
</nav>

<style>
.navbar {
  background-color: #1a1a1a;
  border-bottom: 1px solid #333;
  position: sticky;
  top: 0;
  z-index: 1000;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 60px;
}

.nav-brand a {
  color: #00bfff;
  text-decoration: none;
  font-size: 1.5rem;
  font-weight: bold;
}

.nav-menu {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.nav-link {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s ease;
}

.nav-link:hover {
  color: #00bfff;
}

.nav-user {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-name {
  color: #00bfff;
  font-weight: 500;
  font-size: 0.9rem;
}

.logout-link {
  color: #ff4444 !important;
  font-weight: bold;
}

.logout-link:hover {
  color: #ff6666 !important;
}

.nav-toggle {
  display: none;
  flex-direction: column;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.5rem;
}

.nav-toggle span {
  width: 25px;
  height: 3px;
  background-color: #00bfff;
  margin: 3px 0;
  transition: 0.3s;
  border-radius: 2px;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .nav-toggle {
    display: flex;
  }
  
  .nav-menu {
    position: absolute;
    top: 60px;
    left: 0;
    right: 0;
    background-color: #1a1a1a;
    flex-direction: column;
    padding: 1rem 0;
    gap: 1rem;
    border-bottom: 1px solid #333;
    transform: translateY(-100%);
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
  }
  
  .nav-menu.active {
    transform: translateY(0);
    opacity: 1;
    visibility: visible;
  }
  
  .nav-link {
    padding: 0.5rem 2rem;
    width: 100%;
    text-align: center;
  }
  
  .nav-link:hover {
    background-color: #222;
  }
}
</style>

<script>
function toggleNav() {
  const navMenu = document.getElementById('navMenu');
  navMenu.classList.toggle('active');
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
  const navMenu = document.getElementById('navMenu');
  const navToggle = document.querySelector('.nav-toggle');
  
  if (!navMenu.contains(event.target) && !navToggle.contains(event.target)) {
    navMenu.classList.remove('active');
  }
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(link => {
  link.addEventListener('click', function() {
    const navMenu = document.getElementById('navMenu');
    navMenu.classList.remove('active');
  });
});
</script> 