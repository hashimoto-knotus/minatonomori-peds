<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <h1 class="p-mv__title p-mv__title-lower">
        <span class="p-mv__title-service js-slide-up js-delay01">ニュース</span>
      </h1>
      <div class="p-mv__bg-lower">
        <img class="p-mv__bg-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv_news.webp" alt="施設近辺の交差点の写真">
      </div>
    </div>
  </div>
  <div class="p-breadcrumb js-slide-up js-delay02">
    <ul class="p-breadcrumb__list">
      <li class="p-breadcrumb__item">
        <a class="p-breadcrumb__link" href="<?php echo esc_url( home_url('') ); ?>">トップ</a>
      </li>
      <li class="p-breadcrumb__item">
        <img class="p-breadcrumb__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
      </li>
      <li class="p-breadcrumb__item">
        <a class="p-breadcrumb__link" href="<?php echo esc_url( home_url('news') ); ?>">ニュース</a>
      </li>
      <li class="p-breadcrumb__item">
        <img class="p-breadcrumb__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
      </li>
      <li class="p-breadcrumb__item">
        <p class="p-breadcrumb__text"><?php the_title(); ?></p>
      </li>
    </ul>
  </div>
  <!-- ニュース -->
  <section class="l-lower02">
    <div class="p-doctor__sub-wrapper u-mt272 u-mt160-sm">
      <div class="p-content__sub">
        <div class="p-content__sub-container02">
          <h2 class="c-title01 js-slide-up02"><?php the_title(); ?></h2>
          <p class="p-news-post__info js-slide-up02">
            <span class="p-news-post__info-date u-font-en"><?php echo get_the_date('Y.n.j'); ?></span> - 
            <?php
              $categories = get_the_category();
              if ( ! empty( $categories ) ) :
            ?>
              <a class="p-news-post__info-cat" href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>">
                <?php echo esc_html( $categories[0]->name ); ?>
              </a>
            <?php endif; ?>
          </p>
          <div class="p-news-post__content js-slide-up02 u-mt80 u-mt48-sm">
            <?php if (has_post_thumbnail()) : ?>
              <img src="<?php the_post_thumbnail_url('full'); ?>" alt="投稿記事サムネイル画像">
            <?php endif; ?>
            <?php if(have_posts()): while(have_posts()): the_post(); ?>
              <?php the_content(); ?>
            <?php endwhile; endif; ?>
          </div>
          <div class="c-pager-post js-slide-up02 u-mt64 u-mt48-sm">
            <a class="c-btn01 u-bg-green02" href="<?php echo esc_url( home_url('news') ); ?>">
              <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
              <span class="c-btn01__text">一覧へ戻る</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>