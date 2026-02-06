<header class="site-header">
  <div class="site-logo">
    <a href="{{ home_url('/') }}">
      <img src="{{ asset('images/logo.svg') }}" alt="{{ $siteName }}" width="150" height="40">
    </a>
  </div>
  
  <button class="mobile-menu-toggle" aria-label="Toggle Menu">
    <i class="fas fa-bars"></i>
  </button>
  
  <nav class="main-navigation">
    {!! wp_nav_menu([
      'theme_location' => 'primary_navigation',
      'container' => false,
      'echo' => false,
      'fallback_cb' => '__return_false',
    ]) !!}
    
    @if (!has_nav_menu('primary_navigation'))
      <ul>
        <li><a href="{{ home_url('/') }}">Home</a></li>
        <li><a href="{{ home_url('/shop/') }}">Shop</a></li>
        <li><a href="{{ home_url('/about/') }}">About</a></li>
        <li><a href="{{ home_url('/contact/') }}">Contact</a></li>
      </ul>
    @endif
    
    <div class="header-actions">
      @if (class_exists('WooCommerce'))
        <a href="{{ wc_get_cart_url() }}" class="cart-icon">
          <i class="fas fa-shopping-cart"></i>
          <span class="cart-count">{{ WC()->cart->get_cart_contents_count() }}</span>
        </a>
      @endif
    </div>
  </nav>
</header>
