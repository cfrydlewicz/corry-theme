<?php get_header(); ?>

<?php while ( have_posts() ) : ?>
  <?php
    the_post();
    // store data for the post footer widgets
    $thisPostId = get_the_ID();
    echo $thisPostId[0];
    $thisPostTitle = get_the_title($thisPostId);
    $thisPostShortUrl = "https://corry.us/?p=".get_the_ID($thisPostId);
    $thisPostShortDescUrl = "https://corry.us/".$post->post_name;
    $thisPostShortPrettyUrl = "corry.us/".$post->post_name;
    $thisPostCommentNum = get_comments_number($thisPostId);
  ?>

  <?php if ( has_post_thumbnail() ) : ?>
    <div class="stretched-bg" style="background-image: url('<?php the_post_thumbnail_url(); ?>');"><?php post_thumbnail(); ?></div>
  <?php endif; ?>

  <div class="main-columns-wrapper inner-wrapper">

    <main>
      <article id="post-<?php the_ID(); ?>" <?php post_class('article-content'); ?>>

        <header class="entry-header">
          <?php if ( has_post_thumbnail() ) : ?>
            <?php post_thumbnail(); ?>
          <?php elseif ( is_category(700) ) : ?>
            <img alt="default microblog thumbnail" src="/wp-content/themes/corry/assets/images/thumbnail-microblog.jpg">
          <?php else : ?>
            <img alt="default thumbnail" src="/wp-content/themes/corry/assets/images/thumbnail-default.jpg" class="u_attn">
          <?php endif; ?>
          <div id="skip-to-content" class="title-container">
            <h1 id="sticky-title" class="entry-title"><?php the_title(); ?></h1>
          </div>
        </header>

        <section class="entry-content">
          <div class="inner-wrapper">

            <?php if ( has_tag('old-post') ) : ?>
              <div class="disclaimer_old-posts alert warning">
                <div>
                  <p><strong>This post contains outdated information.</strong> I only remove <em>harmful</em> content and try to keep old posts visible, even if they're <em>embarrassing</em>. Thanks for considering this as you read.<br>
                    (<a href="#respond" class="i_chat">comment</a> or <a href="mailto:cfrydlewicz@gmail.com" class="i_mail">contact me</a> to request an update about its subject matter)</p>
                </div>
              </div>
            <?php elseif ( has_tag('unfinished') ) : ?>
              <div class="disclaimer_unfinished alert warning">
                <div>
                  <p><strong>This post is unfinished.</strong> I published it anyway because I believe it still has <em>some</em> value. On the bright side, it'll probably be short! 😇<br>
                    (<a href="#respond" class="i_chat">comment</a> or <a href="mailto:cfrydlewicz@gmail.com" class="i_mail">contact me</a> to request an update about its subject matter)</p>
                </div>
              </div>
            <?php elseif ( has_tag('social-groups') ) : ?>
              <div class="alert info">
                <div>
                  <p><strong>Social Group Update</strong><br>
                    This is a casual update for friends in one of <a href="https://docs.google.com/spreadsheets/d/1J-UrZlLQ_k2HyFtOqvnBH0s38iCn1ganTReYEhj-QjI/edit?usp=sharing" target="_blank">my activity groups</a>. If you're interested in joining any of them, <a href="mailto:cfrydlewicz@gmail.com" class="i_mail">let me know</a>!</p>
                </div>
              </div>
            <?php endif; ?>

            <?php the_content(); ?>
          </div>
        </section>

      </article>
    </main>

    <aside class="sidebar sticky" role="complementary">
      <div class="sidebar-inner">

        <section class="post-meta">
          <p>
            <span class="post-date u_nowrap"><?php the_date(); ?></span><br>
            <span class="word-count u_nowrap"><?php word_count(); ?> words</span>
          </p>
          <p class="categories">Categories: <?php the_category(', '); ?></p>
          <p class="tags"><?php the_tags(); ?></p>
        </section>

        <section class="discuss">
          <div class="sidebar_header">Discuss</div>
          <ul class="flow-list markerless">
            <?php if ( comments_open() ) : ?>
              <li><a class="i_chat" href="#end-of-article">
                <?php if ( $thisPostCommentNum = 1 ) : ?>
                  <span class="comments-count"><?php echo $thisPostCommentNum; ?></span><span class="u_visually-hidden"> Comment</span>
                <?php elseif ( $thisPostCommentNum != 0 ) : ?>
                  <span class="comments-count"><?php echo $thisPostCommentNum; ?></span><span class="u_visually-hidden"> Comments</span>
                <?php else : ?>
                  <span class="u_visually-hidden">Leave the First Comment</span>
                <?php endif; ?>
              </a></li>
            <?php endif; ?>
            <li><a class="i_bluesky" href="https://bsky.app/intent/compose?text=@corry.us%0A<?php echo $thisPostShortDescUrl; ?>" target="_blank" rel="noreferrer" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://bsky.app']);">
              <span class="u_visually-hidden">Discuss on Bluesky</span>
            </a></li>
          </ul>
        </section>

        <?php if ( !empty($thisPostShortDescUrl) ) : ?>
          <section class="share-container">
            <div class="sidebar_header">Share</div>
            <ul class="flow-list markerless">
              <li><a class="i_mail" href="mailto:%20?subject=<?php echo $thisPostTitle; ?>&body=<?php echo $thisPostShortDescUrl; ?>" target="_blank">
                <span class="u_visually-hidden">Email</span></a></li>
              <li><a class="i_bluesky" href="https://bsky.app/intent/compose?text=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://bsky.app']);">
                <span class="u_visually-hidden">Bluesky</span></a></li>
              <li><a class="i_facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://facebook.com']);">
                <span class="u_visually-hidden">Facebook</span></a></li>
              <li><a class="i_twitter" href="https://twitter.com/intent/tweet?url=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://x.com']);">
                <span class="u_visually-hidden">Twitter</span></a></li>
              <li><a class="i_linkedin" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://linkedin.com']);">
                <span class="u_visually-hidden">LinkedIn</span></a></li>
            </ul>
            <p class="short-url f_smallest"><span class="u_visually-hidden">URL: </span><a href="<?php echo $thisPostShortDescUrl; ?>"><?php echo $thisPostShortPrettyUrl; ?></a></p>
          </section>
        <?php endif; ?>

        <section class="follow-container">
          <div class="sidebar_header">Follow</div>
          <ul class="flow-list markerless">
            <li><a class="i_mail" href="https://forms.gle/NiPokd4kjcp6D32z7" target="_blank">
              <span class="u_visually-hidden">Email</span></a></li>
            <li><a class="i_rss" href="/subscribe-to-corrys-blog-with-rss/" target="_blank">
              <span class="u_visually-hidden">RSS</span></a></li>
            <li><a class="i_bluesky" href="/bluesky" rel="noreferrer" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://bsky.app']);">
              <span class="u_visually-hidden">Bluesky</span></a></li>
            <li><a class="i_youtube u_nowrap" href="https://www.youtube.com/@cfrydlewicz" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://youtube.com']);">
              <span class="u_visually-hidden">YouTube</span></a></li>
          </ul>
        </section>

        <?php if ( is_active_sidebar( 'widget_post-sidebar1' ) ) : ?>
          <ul class="widget-area">
            <?php dynamic_sidebar( 'widget_post-sidebar1' ); ?>
          </ul>
        <?php endif; ?>

      </div>
    </aside>

  </div>

  <footer>

    <div id="end-of-article" class="post-footer inner-wrapper">

      <section class="thanks-for-reading">
        <div class="thanks-main">
          <div class="thanks-header">Thanks for reading!</div>

          <div class="discuss">
            <div class="label">Discuss</div>
            <ul class="flow-list markerless">
              <?php if ( comments_open() ) : ?>
                <li><a class="i_chat" href="#end-of-article">
                  <?php if ( $thisPostCommentNum = 1 ) : ?>
                    <span class="comments-count"><?php echo $thisPostCommentNum; ?></span><span class="u_visually-hidden"> Comment</span>
                  <?php elseif ( $thisPostCommentNum != 0 ) : ?>
                    <span class="comments-count"><?php echo $thisPostCommentNum; ?></span><span class="u_visually-hidden"> Comments</span>
                  <?php else : ?>
                    <span class="u_visually-hidden">Leave the First Comment</span>
                  <?php endif; ?>
                </a></li>
              <?php endif; ?>
              <li><a class="i_bluesky" href="https://bsky.app/intent/compose?text=@corry.us%0A<?php echo $thisPostShortDescUrl; ?>" target="_blank" rel="noreferrer" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://bsky.app']);">
                <span class="u_visually-hidden">Discuss on Bluesky</span>
              </a></li>
            </ul>
          </div>

          <?php if ( !empty($thisPostShortDescUrl) ) : ?>
            <div class="share">
              <div class="label">Share</div>
              <ul class="flow-list markerless">
                <li><a class="i_mail" href="mailto:%20?subject=<?php echo $thisPostTitle; ?>&body=<?php echo $thisPostShortDescUrl; ?>" target="_blank">
                  <span class="u_visually-hidden">Email</span></a></li>
                <li><a class="i_bluesky" href="https://bsky.app/intent/compose?text=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://bsky.app']);">
                  <span class="u_visually-hidden">Bluesky</span></a></li>
                <li><a class="i_facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://facebook.com']);">
                  <span class="u_visually-hidden">Facebook</span></a></li>
                <li><a class="i_twitter" href="https://twitter.com/intent/tweet?url=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://x.com']);">
                  <span class="u_visually-hidden">Twitter</span></a></li>
                <li><a class="i_linkedin" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo $thisPostShortDescUrl; ?>" target="_blank" onclick="javascript:_gaq.push(['_trackEvent','outbound-widget','https://linkedin.com']);">
                  <span class="u_visually-hidden">LinkedIn</span></a></li>
              </ul>
              <p class="short-url f_smallest"><span class="u_visually-hidden">URL: </span><a href="<?php echo $thisPostShortDescUrl; ?>"><?php echo $thisPostShortPrettyUrl; ?></a></p>
            </div>
          <?php endif; ?>

        </div>
        <div class="post-stats">
          <p class="categories">Categories: <?php the_category(', '); ?></p>
          <p class="tags"><?php the_tags(); ?></p>
        </div>
      </section>

      <?php if ( comments_open() ) : ?>
        <section id="comments_top" class="comments-container t_slides-up">
          <?php if ( $thisPostCommentNum > 0 ) : ?>
            <div class="post-footer_header">Comments <span class="comments-count">(<?php echo $thisPostCommentNum; ?>)</span></div>
          <?php endif; ?>
          <?php comments_template(); ?>
        </section>
      <?php endif; ?>

      <section class="read-more-container" role="complementary">
        <?php if ( is_active_sidebar( 'widget_single-post-footer1' ) ) : ?>
          <ul class="widget-area">
            <?php dynamic_sidebar( 'widget_single-post-footer1' ); ?>
          </ul>
        <?php else : ?>
          <ul class="u_attn">
            <li>
              <div class="post-footer_header widget-title">Continue Reading</div>
              <div>
                <ul>
                  <li><a href="/tag/favorite-post/">My Favorite Posts</a></li>
                  <li><a href="/top-tens/">My Top Ten <em>Everything</em></a></li>
                </ul>
              </div>
            </li>
          </ul>
        <?php endif; ?>
      </section>

    </div>

<?php endwhile; ?>

<?php // <footer> ENDs in footer.php
  get_footer(); ?>
