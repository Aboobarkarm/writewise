<?php
// Footer component for Writewise
?>
<footer class="footer">
  <div class="footer-container">
    <div class="footer-content">
      <div class="footer-section">
        <h3>Writewise</h3>
        <p>Your personal space for writing, sharing, and connecting with readers.</p>
      </div>
      
      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="#">About</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h4>Connect</h4>
        <ul>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">LinkedIn</a></li>
          <li><a href="#">GitHub</a></li>
          <li><a href="#">Email</a></li>
        </ul>
      </div>
      
      <div class="footer-section">
        <h4>Newsletter</h4>
        <p>Stay updated with our latest posts and features.</p>
        <div class="newsletter-form">
          <input type="email" placeholder="Enter your email">
          <button type="submit">Subscribe</button>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2025 Writewise. All rights reserved.</p>
    </div>
  </div>
</footer>

<style>
.footer {
  background-color: #1a1a1a;
  border-top: 1px solid #333;
  margin-top: 4rem;
  padding: 3rem 0 1rem 0;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 2rem;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

.footer-section h3 {
  color: #00bfff;
  margin-bottom: 1rem;
  font-size: 1.5rem;
}

.footer-section h4 {
  color: #00bfff;
  margin-bottom: 1rem;
  font-size: 1.1rem;
}

.footer-section p {
  color: #aaa;
  line-height: 1.6;
  margin-bottom: 1rem;
}

.footer-section ul {
  list-style: none;
  padding: 0;
}

.footer-section ul li {
  margin-bottom: 0.5rem;
}

.footer-section ul li a {
  color: #aaa;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-section ul li a:hover {
  color: #00bfff;
}

.newsletter-form {
  display: flex;
  gap: 0.5rem;
  margin-top: 1rem;
}

.newsletter-form input {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid #333;
  border-radius: 5px;
  background-color: #000;
  color: #fff;
  font-size: 0.9rem;
}

.newsletter-form input::placeholder {
  color: #666;
}

.newsletter-form button {
  padding: 0.75rem 1rem;
  background-color: #00bfff;
  color: #000;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.newsletter-form button:hover {
  background-color: #009acd;
}

.footer-bottom {
  border-top: 1px solid #333;
  padding-top: 1rem;
  text-align: center;
}

.footer-bottom p {
  color: #666;
  margin: 0;
  font-size: 0.9rem;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .footer {
    padding: 2rem 0 1rem 0;
  }
  
  .footer-content {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .newsletter-form {
    flex-direction: column;
  }
  
  .newsletter-form button {
    width: 100%;
  }
}

@media (max-width: 480px) {
  .footer-container {
    padding: 0 1rem;
  }
}
</style> 