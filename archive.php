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
        <p class="p-breadcrumb__text">ニュース</p>
      </li>
    </ul>
  </div>
  <!-- ニュース -->
  <section class="l-lower">
    <div class="p-medical-lower js-slide-up02 u-mt128 u-mt96-sm u-mb192 u-mb144-sm">
      <ul class="c-list-link">
        <!-- すべて -->
        <li class="c-list-link__item">
          <a class="c-list-link__link <?php if (is_home() || is_archive() && is_post_type_archive('post')) echo 'current'; ?>" href="<?php echo esc_url(home_url('news')); ?>">すべて</a>
        </li>
        <?php
          $terms = get_terms('category'); // 投稿カテゴリの取得
          if (!empty($terms) && !is_wp_error($terms)) {
              foreach ($terms as $term) {
                  // 現在のカテゴリと一致するかをチェック（is_category もしくは is_tax）
                  $current_class = '';
                  if (is_category($term->term_id) || (is_single() && has_category($term->term_id))) {
                      $current_class = 'current';
                  }
                  echo '<li class="c-list-link__item">
                          <a class="c-list-link__link ' . $current_class . '" href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a>
                        </li>';
              }
          }
        ?>
      </ul>
    </div>
    <div class="p-doctor__sub-wrapper">
      <div class="p-content__sub">
        <div class="p-content__sub-container02">
          <ul class="p-news__list02">
            <?php 
            // クエリの引数を設定
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 12,
                'paged' => $paged
            );

            // WP_Queryを使って新しいクエリを作成
            $the_query = new WP_Query($args); 

            if ( $the_query->have_posts() ) : 
              while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                <!-- 繰り返したい内容　ここから -->
                <li class="p-news__item js-slide-up02">
                  <a class="p-news__link" href="<?php the_permalink(); ?>">
                    <p class="p-news__link-date u-font-en"><?php the_time( 'Y.n.j' ); ?></p>
                    <h3 class="p-news__link-title"><?php the_title(); ?></h3>
                  </a>
                </li>
                <!-- 繰り返したい内容　ここまで -->
              <?php endwhile; 
            else : ?>
              <p>まだ投稿はありません。</p>
            <?php endif; 
            
            // クエリをリセット
            wp_reset_postdata(); 
            ?>
          </ul>
          <div class="c-pager u-mt64 u-mt48-sm">
            <?php
            $previous_post = get_previous_posts_link();
            if (!empty( $previous_post )): ?>
            <a class="c-btn01 u-bg-green02" href="<?php echo get_previous_posts_page_link(); ?>">
              <span class="c-btn01__text">前へ</span>
              <img class="c-btn01__arrow c-btn01__arrow02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
            </a>
            <?php endif; ?>
            <?php
            $next_post = get_next_posts_link();
            if (!empty( $next_post )): ?>
            <a class="c-btn01 u-bg-green02" href="<?php echo get_next_posts_page_link(); ?>">
              <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
              <span class="c-btn01__text">次へ</span>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>