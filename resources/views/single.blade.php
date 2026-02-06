@extends('layouts.app')

@section('content')
  <div class="container">
    <main class="site-content" style="padding: 4rem 0;">
      @while(have_posts()) @php(the_post())
        
        <article id="post-{{ get_the_ID() }}" @php(post_class('single-post'))>
          
          @if (has_post_thumbnail())
            <div class="post-featured-image" style="border-radius: 1rem; overflow: hidden; margin-bottom: 2rem;">
              {!! get_the_post_thumbnail(null, 'large', ['style' => 'width: 100%; height: auto;']) !!}
            </div>
          @endif
          
          <header class="entry-header" style="margin-bottom: 2rem;">
            <h1 class="entry-title" style="font-size: 3rem; margin-bottom: 1rem;">{{ get_the_title() }}</h1>
            
            <div class="entry-meta" style="display: flex; gap: 1.5rem; color: var(--color-gray-600); font-size: var(--text-sm);">
              <span><i class="fas fa-calendar"></i> {{ get_the_date() }}</span>
              <span><i class="fas fa-user"></i> {{ get_the_author() }}</span>
              <span><i class="fas fa-folder"></i> {!! get_the_category_list(', ') !!}</span>
              @if (comments_open() || get_comments_number())
                <span><i class="fas fa-comments"></i> {!! comments_number('0 Comments', '1 Comment', '% Comments', null, false) !!}</span>
              @endif
            </div>
          </header>
          
          <div class="entry-content" style="font-size: var(--text-lg); line-height: 1.8; max-width: 800px;">
            @php(the_content())
            
            {!! wp_link_pages([
              'before' => '<div class="page-links">Pages: ',
              'after'  => '</div>',
              'echo' => false
            ]) !!}
          </div>
          
          <footer class="entry-footer" style="margin-top: 3rem; padding-top: 2rem; border-top: 2px solid var(--color-gray-200);">
            @php($tags_list = get_the_tag_list('', ', ', '', get_the_ID()))
            @if ($tags_list)
              <div class="tags-links" style="margin-bottom: 2rem;">
                <strong><i class="fas fa-tags"></i> Tags:</strong> {!! $tags_list !!}
              </div>
            @endif
            
            <div class="post-navigation" style="display: flex; justify-content: space-between; gap: 2rem; flex-wrap: wrap;">
              @php($prev_post = get_previous_post())
              @php($next_post = get_next_post())
              
              @if ($prev_post)
                <div class="nav-previous" style="flex: 1;">
                  <a href="{{ get_permalink($prev_post) }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Previous Post
                  </a>
                </div>
              @endif
              
              @if ($next_post)
                <div class="nav-next" style="flex: 1; text-align: right;">
                  <a href="{{ get_permalink($next_post) }}" class="btn btn-outline">
                    Next Post <i class="fas fa-arrow-right"></i>
                  </a>
                </div>
              @endif
            </div>
          </footer>
          
          @if (comments_open() || get_comments_number())
            @php(comments_template())
          @endif
          
        </article>
        
      @endwhile
    </main>
  </div>
@endsection
