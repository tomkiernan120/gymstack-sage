@extends('layouts.app')

@section('content')
  {{-- Blog Header --}}
  <section class="blog-header">
    <div class="container">
      <h1 class="page-title">Latest Articles</h1>
      <p>Tips, guides, and insights to fuel your fitness journey</p>
    </div>
  </section>

  <div class="container" style="padding: 4rem 0;">
    <main class="site-content">
      @if (have_posts())
        
        <div class="blog-grid">
          @while(have_posts()) @php(the_post())
            
            <article id="post-{{ get_the_ID() }}" @php(post_class('blog-card'))>
              @if (has_post_thumbnail())
                <a href="{{ get_permalink() }}" class="blog-card-image">
                  {!! get_the_post_thumbnail(null, 'large') !!}
                </a>
              @endif
              
              <div class="blog-card-content">
                <div class="blog-card-meta">
                  <span class="blog-date"><i class="fas fa-calendar"></i> {{ get_the_date() }}</span>
                  <span class="blog-author"><i class="fas fa-user"></i> {{ get_the_author() }}</span>
                </div>
                
                <h2 class="blog-card-title">
                  <a href="{{ get_permalink() }}">{{ get_the_title() }}</a>
                </h2>
                
                <div class="blog-card-excerpt">
                  @php(the_excerpt())
                </div>
                
                <a href="{{ get_permalink() }}" class="btn btn-primary">Read More <i class="fas fa-arrow-right"></i></a>
              </div>
            </article>
            
          @endwhile
        </div>
        
        <div class="blog-pagination">
          {!! paginate_links([
            'mid_size' => 2,
            'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
            'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
          ]) !!}
        </div>
        
      @else
        
        <div class="no-posts">
          <i class="fas fa-inbox" style="font-size: 4rem; color: var(--color-gray-400); margin-bottom: 1rem;"></i>
          <h2>Nothing Found</h2>
          <p>It seems we can't find what you're looking for. Perhaps searching can help.</p>
          {!! get_search_form(false) !!}
        </div>
        
      @endif
    </main>
  </div>
@endsection
