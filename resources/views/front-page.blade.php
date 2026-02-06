@extends('layouts.app')

@section('content')
  {{-- Hero Section --}}
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1>Fuel Your <span class="gradient-text">Performance</span></h1>
        <p>Premium gym supplements backed by science. Built for athletes, by athletes.</p>
        <div class="hero-cta">
          <a href="{{ home_url('/shop/') }}" class="btn btn-primary btn-large">Shop Now</a>
          <a href="{{ home_url('/about/') }}" class="btn btn-outline btn-large">Learn More</a>
        </div>
      </div>
    </div>
  </section>

  {{-- Features Section --}}
  <section class="features-section">
    <div class="container">
      <div class="features-grid">
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-flask"></i>
          </div>
          <h3>Science-Backed</h3>
          <p>Every product is formulated with clinically researched ingredients for maximum results.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <h3>Quality Tested</h3>
          <p>Third-party tested and certified to ensure purity, potency, and safety.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-shipping-fast"></i>
          </div>
          <h3>Fast Shipping</h3>
          <p>Free shipping on orders over $50. Get your supplements delivered fast.</p>
        </div>
        
        <div class="feature-item">
          <div class="feature-icon">
            <i class="fas fa-dumbbell"></i>
          </div>
          <h3>For Athletes</h3>
          <p>Designed specifically for serious athletes and fitness enthusiasts.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Products Section --}}
  <section class="featured-products">
    <div class="container">
      <div class="section-header">
        <h2>Featured Products</h2>
        <p>Our most popular supplements to power your training</p>
      </div>
      
      {!! do_shortcode('[products limit="6" columns="3" orderby="popularity"]') !!}
    </div>
  </section>

  {{-- CTA Section --}}
  <section class="cta-section">
    <div class="container">
      <h2>Ready to Transform Your Training?</h2>
      <p>Join thousands of athletes who trust GymStack for their supplement needs.</p>
      <a href="{{ home_url('/shop/') }}" class="btn btn-primary btn-large">Start Shopping</a>
    </div>
  </section>

  {{-- Testimonials Section --}}
  <section class="testimonials-section">
    <div class="container">
      <div class="section-header">
        <h2>What Our Customers Say</h2>
      </div>
      
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-rating">
            @for ($i = 0; $i < 5; $i++)
              <i class="fas fa-star"></i>
            @endfor
          </div>
          <p class="testimonial-text">"Best protein powder I've ever used. Mixes easily, tastes great, and the results speak for themselves. Gained 5kg of lean muscle in 3 months!"</p>
          <div class="testimonial-author">
            <div class="testimonial-author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="testimonial-author-name">Mike Johnson</div>
              <div class="testimonial-author-role">Bodybuilder</div>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-rating">
            @for ($i = 0; $i < 5; $i++)
              <i class="fas fa-star"></i>
            @endfor
          </div>
          <p class="testimonial-text">"The pre-workout gives me incredible energy without the jitters. Perfect for my early morning training sessions. Highly recommended!"</p>
          <div class="testimonial-author">
            <div class="testimonial-author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="testimonial-author-name">Sarah Williams</div>
              <div class="testimonial-author-role">CrossFit Athlete</div>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-rating">
            @for ($i = 0; $i < 5; $i++)
              <i class="fas fa-star"></i>
            @endfor
          </div>
          <p class="testimonial-text">"Clean ingredients, transparent labeling, and excellent customer service. This is the supplement company I've been looking for."</p>
          <div class="testimonial-author">
            <div class="testimonial-author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div>
              <div class="testimonial-author-name">David Chen</div>
              <div class="testimonial-author-role">Personal Trainer</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Download CTA --}}
  <section class="cta-section" id="download" style="background: linear-gradient(135deg, #1A1A1A 0%, #374151 100%);">
    <div class="container">
      <h2>Love This Design?</h2>
      <p>Get the GymStack WooCommerce theme for your own store. Modern, responsive, and SEO-optimized.</p>
      <a href="https://github.com/tomkiernan/gymstack-theme" class="btn btn-outline">Download on GitHub</a>
    </div>
  </section>
@endsection
