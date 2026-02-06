@extends('layouts.app')

@section('content')
  <div class="shop-header">
    <div class="container">
      <h1 class="page-title">{{ woocommerce_page_title(false) }}</h1>
      @if (category_description())
        <div class="archive-description">{!! category_description() !!}</div>
      @endif
    </div>
  </div>

  <div class="shop-container container">
    <div class="shop-content">
      @if (have_posts())
        <div class="shop-toolbar">
          @php(do_action('woocommerce_before_shop_loop'))
        </div>

        <div class="products-grid">
          @while (have_posts())
            @php(the_post())
            @php($product = wc_get_product(get_the_ID()))
            
            <div class="product-card">
              <a href="{{ get_permalink() }}" class="product-link">
                <div class="product-image">
                  @if (has_post_thumbnail())
                    {!! get_the_post_thumbnail(null, 'medium') !!}
                  @else
                    <div class="product-placeholder">
                      <i class="fas fa-box-open"></i>
                    </div>
                  @endif
                  
                  @if ($product && $product->is_on_sale())
                    <span class="product-badge sale">Sale</span>
                  @endif
                </div>
                
                <div class="product-info">
                  <h3 class="product-title">{{ get_the_title() }}</h3>
                  @if ($product)
                    <div class="product-price">
                      {!! $product->get_price_html() !!}
                    </div>
                  @endif
                </div>
              </a>
              
              <div class="product-actions">
                @if ($product)
                  <a href="{{ esc_url($product->add_to_cart_url()) }}" 
                     class="btn btn-primary add-to-cart" 
                     data-product-id="{{ esc_attr($product->get_id()) }}">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                  </a>
                @endif
              </div>
            </div>
          @endwhile
        </div>

        @php(do_action('woocommerce_after_shop_loop'))
      @else
        <div class="no-products">
          <i class="fas fa-box-open" style="font-size: 4rem; color: var(--color-gray-light); margin-bottom: 1rem;"></i>
          <h2>No products found</h2>
          <p>Check back soon for new products!</p>
        </div>
      @endif
    </div>
  </div>
@endsection
