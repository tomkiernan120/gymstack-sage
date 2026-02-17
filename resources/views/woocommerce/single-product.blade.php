@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
    @php($product = wc_get_product(get_the_ID()))
    
    <div class="single-product-container container">
      <div class="single-product-layout">
        {{-- Product Image --}}
        <div class="single-product-image">
          @if (has_post_thumbnail())
            {!! get_the_post_thumbnail(null, 'large') !!}r
          @else
            <div class="product-placeholder-large">
              <i class="fas fa-box-open"></i>
              <p>Product Image</p>
            </div>
          @endif
          
          @if ($product && $product->is_on_sale())
            <span class="product-badge-large sale"><i class="fas fa-tag"></i> Sale</span>
          @endif
        </div>

        {{-- Product Info --}}
        <div class="single-product-info">
          <h1 class="product-title">{{ get_the_title() }}</h1>
          
          <div class="product-price-single">
            @if ($product)
              {!! $product->get_price_html() !!}
            @endif
          </div>

          <div class="product-meta">
            <span class="meta-item">
              <i class="fas fa-box"></i>
              @if ($product && $product->is_in_stock())
                <span class="in-stock">In Stock</span>
              @else
                <span class="out-of-stock">Out of Stock</span>
              @endif
            </span>
            <span class="meta-item">
              <i class="fas fa-tag"></i>
              {!! wc_get_product_category_list($product->get_id(), ', ') !!}
            </span>
          </div>

          {{-- Short Description --}}
          <div class="product-short-description">
            @if ($product)
              {!! $product->get_short_description() !!}
            @endif
          </div>

          {{-- Add to Cart Form --}}
          @if ($product)
            <form class="cart" action="{{ esc_url($product->add_to_cart_url()) }}" method="post">
              <div class="quantity-wrapper">
                <label for="quantity">Quantity:</label>
                <input type="number" 
                       id="quantity" 
                       name="quantity" 
                       value="1" 
                       min="1" 
                       max="{{ $product->get_stock_quantity() ?: '99' }}" 
                       step="1">
              </div>
              <button type="submit" class="btn btn-primary btn-large add-to-cart-single">
                <i class="fas fa-shopping-cart"></i> Add to Cart
              </button>
            </form>
          @endif

          {{-- Product Features --}}
          <div class="product-features">
            <div class="feature-item">
              <i class="fas fa-shipping-fast"></i>
              <span>Free shipping on orders over $50</span>
            </div>
            <div class="feature-item">
              <i class="fas fa-undo"></i>
              <span>30-day money-back guarantee</span>
            </div>
            <div class="feature-item">
              <i class="fas fa-shield-alt"></i>
              <span>100% secure checkout</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Product Tabs --}}
      <div class="product-tabs">
        <div class="tabs-navigation">
          <button class="tab-button active" data-tab="description">
            <i class="fas fa-align-left"></i> Description
          </button>
          <button class="tab-button" data-tab="ingredients">
            <i class="fas fa-flask"></i> Ingredients
          </button>
          <button class="tab-button" data-tab="reviews">
            <i class="fas fa-star"></i> Reviews
          </button>
        </div>

        <div class="tabs-content">
          {{-- Description Tab --}}
          <div class="tab-pane active" id="tab-description">
            @php(the_content())
          </div>

          {{-- Ingredients Tab --}}
          <div class="tab-pane" id="tab-ingredients">
            @php($ingredients = get_post_meta(get_the_ID(), '_product_ingredients', true))
            @if ($ingredients)
              {!! wpautop($ingredients) !!}
            @else
              <p>Ingredients information coming soon.</p>
            @endif
          </div>

          {{-- Reviews Tab --}}
          <div class="tab-pane" id="tab-reviews">
            @php(comments_template())
          </div>
        </div>
      </div>

      {{-- Related Products --}}
      @php($related_products = wc_get_related_products($product->get_id(), 4))
      @if ($related_products)
        <div class="related-products">
          <h2>You May Also Like</h2>
          <div class="products-grid">
            @foreach ($related_products as $related_id)
              @php($related_product = wc_get_product($related_id))
              @if ($related_product)
                <div class="product-card">
                  <a href="{{ get_permalink($related_id) }}" class="product-link">
                    <div class="product-image">
                      {!! $related_product->get_image('medium') !!}
                    </div>
                    <div class="product-info">
                      <h3 class="product-title">{{ $related_product->get_name() }}</h3>
                      <div class="product-price">
                        {!! $related_product->get_price_html() !!}
                      </div>
                    </div>
                  </a>
                  <div class="product-actions">
                    <a href="{{ esc_url($related_product->add_to_cart_url()) }}" 
                       class="btn btn-primary add-to-cart" 
                       data-product-id="{{ esc_attr($related_id) }}">
                      <i class="fas fa-shopping-cart"></i> Add to Cart
                    </a>
                  </div>
                </div>
              @endif
            @endforeach
          </div>
        </div>
      @endif
    </div>

    @push('scripts')
      <script>
      // Product tabs functionality
      document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabPanes = document.querySelectorAll('.tab-pane');
        
        tabButtons.forEach(button => {
          button.addEventListener('click', function() {
            const tabName = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));
            
            // Add active class to clicked button and corresponding pane
            this.classList.add('active');
            document.getElementById('tab-' + tabName).classList.add('active');
          });
        });
      });
      </script>
    @endpush
    
  @endwhile
@endsection
