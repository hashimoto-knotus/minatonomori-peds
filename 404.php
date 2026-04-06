<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <h1 class="p-mv__title p-mv__title-lower">
        <span class="p-mv__title-404 js-slide-up js-delay01">ページが見つかりませんでした</span>
      </h1>
      <div class="p-mv__bg-lower">
        <img class="p-mv__bg-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv_patients.webp" alt="施設を案内する女性看護師">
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
        <p class="p-breadcrumb__text">ページが見つかりませんでした</p>
      </li>
    </ul>
  </div>
  <!-- 診療内容 -->
  <section class="l-lower02">
    <div class="p-doctor__sub-wrapper u-mt272 u-mt160-sm">
      <div class="p-content__sub">
        <div class="p-content__sub-container02">
          <p class="p-404__des js-slide-up02">
            お探しのページが見つかりませんでした。<br>更新などでURLが変更になったか、URLが正しく入力されていない可能性があります。<br>お手数をおかけしますが、トップページ、またはメニューより改めてお探しいただきますようお願いいたします。
          </p>
          <a class="c-btn01 u-bg-green02 u-mt48 u-mt32-sm js-slide-up02" href="<?php echo esc_url( home_url('') ); ?>">
            <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
            <span class="c-btn01__text">トップページへ</span>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>