@extends('layouts.app')

@section('content')
  <div class="container">
    <main class="site-content" style="padding: 4rem 0;">
      @while(have_posts()) @php(the_post())
        <article id="post-{{ get_the_ID() }}" @php(post_class('page-content'))>
          
          <header class="entry-header" style="margin-bottom: 3rem; text-align: center;">
            <h1 class="entry-title" style="font-size: 3.5rem; margin-bottom: 1rem;">{{ get_the_title() }}</h1>
          </header>
          
          @if (has_post_thumbnail())
            <div class="page-featured-image" style="border-radius: 1rem; overflow: hidden; margin-bottom: 3rem; max-width: 1000px; margin-left: auto; margin-right: auto;">
              {!! get_the_post_thumbnail(null, 'large', ['style' => 'width: 100%; height: auto;']) !!}
            </div>
          @endif
          
          <div class="entry-content" style="font-size: var(--text-lg); line-height: 1.8;">
            @php(the_content())
            
            {!! wp_link_pages([
              'before' => '<div class="page-links" style="margin-top: 2rem;">Pages: ',
              'after'  => '</div>',
              'echo' => false
            ]) !!}
          </div>
          
          @if (comments_open() || get_comments_number())
            <div class="comments-section" style="margin-top: 4rem;">
              @php(comments_template())
            </div>
          @endif
          
        </article>
      @endwhile
    </main>
  </div>
@endsection
