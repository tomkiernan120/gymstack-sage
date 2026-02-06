</div><!-- .site-main -->

<footer class="site-footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-widget">
        <h4>About GymStack</h4>
        <p>Premium gym supplements to fuel your fitness journey. Quality products backed by science.</p>
        <div class="social-links" style="display: flex; gap: 1rem; margin-top: 1rem; font-size: 1.5rem;">
          <a href="https://facebook.com" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
          <a href="https://instagram.com" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://twitter.com" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="https://youtube.com" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      
      <div class="footer-widget">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ home_url('/shop/') }}">Shop All Products</a></li>
          <li><a href="{{ home_url('/about/') }}">About Us</a></li>
          <li><a href="{{ home_url('/blog/') }}">Blog</a></li>
          <li><a href="{{ home_url('/contact/') }}">Contact</a></li>
          <li><a href="{{ home_url('/faq/') }}">FAQ</a></li>
        </ul>
      </div>
      
      <div class="footer-widget">
        <h4>Customer Service</h4>
        <ul>
          <li><a href="{{ home_url('/shipping/') }}">Shipping Info</a></li>
          <li><a href="{{ home_url('/returns/') }}">Returns</a></li>
          <li><a href="{{ home_url('/privacy-policy/') }}">Privacy Policy</a></li>
          <li><a href="{{ home_url('/terms/') }}">Terms & Conditions</a></li>
        </ul>
      </div>
      
      <div class="footer-widget">
        <h4>Download Theme</h4>
        <p>Love this design? Get the GymStack theme for your own store!</p>
        <a href="#download" class="btn btn-primary" style="margin-top: 1rem;">Download Theme</a>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</p>
      
      <div class="footer-links">
        <span>Developed by:</span>
        <a href="https://tomkiernan.com" target="_blank" rel="noopener">Tom Kiernan</a>
        <span>•</span>
        <a href="https://github.com/tomkiernan" target="_blank" rel="noopener">GitHub</a>
        <span>•</span>
        <a href="https://linkedin.com/in/tomkiernan" target="_blank" rel="noopener">LinkedIn</a>
      </div>
    </div>
  </div>
</footer>
