<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <div class="p-mv__title">
        <p class="p-mv__title01 js-slide-up js-delay02">身近な小児科として</p>
        <p class="p-mv__title02 js-slide-up js-delay03">親と子の健やかな日々を守る</p>
      </div>
      <!-- <img class="p-mv__director js-slide-up js-illust-anim" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_director.png" alt="赤ちゃんを抱く笑顔の院長"> -->
      <div class="swiper p-mv__bg js-slide-up02 js-delay01">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="swiper-img p-mv__bg-inner">
              <img class="p-mv__bg-img p-mv__bg-img-sp" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv02.webp" alt="3人の医師が外で笑っている写真" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </div>
    <img class="p-mv__bg-wave01" src="<?php echo get_stylesheet_directory_uri(); ?>/img/bg_wave01.png" alt="">
    <img class="p-mv__bg-wave02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/bg_wave02.png" alt="">
    <img class="p-mv__bird-pink js-slide-up js-delay04 js-illust-anim-bird01" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_pink.png" alt="ピンクの鳥のイラスト">
    <img class="p-mv__bird-yellow js-slide-up js-delay04 js-illust-anim-bird02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_yellow.png" alt="黄色の鳥のイラスト">
  </div>
  <!-- latest news -->
  <div class="l-latest-news js-slide-up js-delay04">
    <p class="p-latest-news__title u-font-en">News</p>
    <?php
    $args = array(
      'post_type' => 'post',
      'posts_per_page' => 1,
    );
    $latest_post = new WP_Query($args);
    if ($latest_post->have_posts()) :
      while ($latest_post->have_posts()) : $latest_post->the_post(); ?>
        <a class="p-latest-news__content" href="<?php the_permalink(); ?>">
          <p class="p-latest-news__content-number u-font-en"><?php echo get_the_date('Y.n.j'); ?></p>
          <p class="p-latest-news__content-title"><?php the_title(); ?></p>
        </a>
    <?php
      endwhile;
      wp_reset_postdata();
    endif;
    ?>
  </div>
  <!-- 診療内容 -->
  <section class="l-medical">
    <div class="p-medical">
      <img class="p-medical__leaf01 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_bg_leaf01.png" alt="葉っぱのイラスト">
      <img class="p-medical__leaf02 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_bg_leaf02.png" alt="木のイラスト">
      <div class="p-medical_main">
        <h2 class="c-title01">診療内容</h2>
        <ul class="p-medical__list">
          <li class="p-medical__item js-slide-up02">
            <div class="p-medical__item-top">
              <hgroup class="p-medical__item-title">
                <p class="p-medical__item-title-en u-font-en">Primary Care</p>
                <h3 class="p-medical__item-title-ja">一般診療</h3>
              </hgroup>
              <p class="p-medical__item-des">お子さまの病状を的確に評価した上で、ご家族に寄り添い、個々の症状や生活環境に合わせた対応を心がけております。</p>
            </div>
            <div class="p-medical__item-bottom">
              <ul class="p-medical__item-cat">
                <li class="p-medical__item-cat-list">一般診療</li>
                <li class="p-medical__item-cat-list">アレルギー</li>
                <li class="p-medical__item-cat-list">夜尿症</li>
              </ul>
              <a class="p-medical__item-link" href="<?php echo esc_url( home_url('service/primary-care') ); ?>">
                <img class="p-medical__item-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                <span class="p-medical__item-link-text">詳しく見る</span>
              </a>
            </div>
          </li>
          <li class="p-medical__item p-medical__item2 js-slide-up02">
            <div class="p-medical__item-top">
              <hgroup class="p-medical__item-title">
                <p class="p-medical__item-title-en u-font-en">Health Checkup</p>
                <h3 class="p-medical__item-title-ja">乳幼児健診</h3>
              </hgroup>
              <p class="p-medical__item-des">成長の節目で実施し、病気の予防と早期発見により、お子さまの健康保持と増進に努めます。</p>
            </div>
            <div class="p-medical__item-bottom">
              <ul class="p-medical__item-cat">
                <li class="p-medical__item-cat-list">身体測定・診察</li>
                <li class="p-medical__item-cat-list">栄養相談</li>
                <li class="p-medical__item-cat-list">生活指導</li>
                <li class="p-medical__item-cat-list">月齢発達チェック</li>
              </ul>
              <a class="p-medical__item-link" href="<?php echo esc_url( home_url('service/health-checkup') ); ?>">
                <img class="p-medical__item-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                <span class="p-medical__item-link-text">詳しく見る</span>
              </a>
            </div>
          </li>
          <li class="p-medical__item p-medical__item3 js-slide-up02">
            <div class="p-medical__item-top">
              <hgroup class="p-medical__item-title">
                <p class="p-medical__item-title-en u-font-en">Vaccination</p>
                <h3 class="p-medical__item-title-ja">予防接種</h3>
              </hgroup>
              <p class="p-medical__item-des">小さなお子さまを守るという観点からも、なるべく早く免疫をつけるため、当院では同時接種をお勧めしております。</p>
            </div>
            <div class="p-medical__item-bottom">
              <ul class="p-medical__item-cat">
                <li class="p-medical__item-cat-list">定期予防接種</li>
                <li class="p-medical__item-cat-list">任意予防接種</li>
              </ul>
              <a class="p-medical__item-link" href="<?php echo esc_url( home_url('service/vaccination') ); ?>">
                <img class="p-medical__item-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                <span class="p-medical__item-link-text">詳しく見る</span>
              </a>
            </div>
          </li>
        </ul>
      </div>
      <div class="p-medical__sub-wrapper">
        <div class="p-content__sub">
          <div class="p-content__sub-inner">
            <div class="p-content__sub-title">
              <p class="p-content__sub-title01">安心して</p>
              <p class="p-content__sub-title02">ご来院ください</p>
            </div>
            <ul class="p-content__sub-list">
              <li class="p-content__sub-item js-slide-up02">
                <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_sub01.webp" alt="電話をする女性看護師">
                <h4 class="p-content__sub-item-title u-color-green">ご来院予約</h4>
                <p class="p-content__sub-item-des">空いたお時間にお待たせしないよう、当院ではウェブ・お電話にてご来院予約を受付しております（初めてご来院の方でもご利用いただけます）。もちろん、直接のご来院でも受付は可能です。</p>
                <p class="p-content__sub-item-notes"><span class="u-color-red">※</span>原則予約制にさせていただいております</p>
                <a class="c-btn01 u-bg-green02 u-mt32 u-mt24-sm" href="https://ssc11.doctorqube.com/minatonomori-peds/" target="_blank">
                  <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                  <span class="c-btn01__text">ご来院予約</span>
                </a>
              </li>
              <li class="p-content__sub-item js-slide-up02">
                <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_sub02.webp" alt="紙を見つめる2人の女性看護師">
                <h4 class="p-content__sub-item-title u-color-green">ウェブ問診サービス</h4>
                <p class="p-content__sub-item-des">ご来院時の余分なお時間を省くため、事前に問診をご入力いただけるシステムをご用意しております。ご予約後になりますが、スマホ一つで行える問診サービスをぜひご利用ください。</p>
                <a class="c-btn01 u-bg-green02 u-mt32 u-mt24-sm" href="https://www.melp.life/s/w1a1i" target="_blank">
                  <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                  <span class="c-btn01__text">ウェブ問診</span>
                </a>
              </li>
              <li class="p-content__sub-card p-content__sub-card-top js-slide-up02">
                <div class="p-content__sub-card-inner">
                  <hgroup class="c-title02">
                    <img class="c-title02__circle" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
                    <h3 class="c-title02__text c-title02__text02">インフルエンザ予防接種予診票</h3>
                  </hgroup>
                  <p class="p-content__sub-card-des">インフルエンザワクチン接種ご希望の方はご記入の上、当日ご持参ください。</p>
                </div>
                <a class="c-btn01 u-bg-green02" href="https://minatonomori-peds.com/wp/wp-content/uploads/2025/09/influ_sheet.pdf" target="_blank">
                  <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
                  <span class="c-btn01__text">予診票ダウンロード</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- 医師紹介 -->
  <section class="l-doctor">
    <img class="p-doctor__tree01 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_tree01.png" alt="">
    <img class="p-doctor__tree02 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_tree02.png" alt="">
    <img class="p-doctor__tree01-sp js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_tree01-sp.png" alt="">
    <img class="p-doctor__tree02-sp js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_tree02-sp.png" alt="">
    <div class="p-doctor__main-wrapper">
      <div class="p-doctor__main">
        <h2 class="c-title01 p-doctor__title">医師紹介</h2>
        <ul class="p-doctor__list">
          <li class="p-doctor__item js-slide-up02">
            <img class="p-doctor__item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_doctor03.webp" alt="こちらを見る女性院長の写真">
            <p class="p-doctor__item-position">院長</p>
            <hgroup class="p-doctor__item-name">
              <h3 class="p-doctor__item-name-ja u-color-green">兵頭 さやか</h3>
              <p class="p-doctor__item-name-en u-font-en u-color-green">Hyodo Sayaka</p>
            </hgroup>
            <p class="p-doctor__item-des">総合病院および小児専門病院で培った経験を活かし、信頼していただけるかかりつけ医を目指します。</p>
          </li>
          <li class="p-doctor__item js-slide-up02">
            <img class="p-doctor__item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_doctor02.webp" alt="笑顔でこちらを見る女性医師の写真">
            <p class="p-doctor__item-position">医師</p>
            <hgroup class="p-doctor__item-name">
              <h3 class="p-doctor__item-name-ja u-color-green">香山 尚美</h3>
              <p class="p-doctor__item-name-en u-font-en u-color-green">Koyama Naomi</p>
            </hgroup>
            <p class="p-doctor__item-des">火曜午前の外来と健診・予防接種を担当。アレルギーを専門に、寄り添う診療を心がけています。</p>
          </li>
          <li class="p-doctor__item js-slide-up02">
            <img class="p-doctor__item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_doctor01.webp" alt="笑顔でこちらを見る理事長の写真">
            <p class="p-doctor__item-position">理事長</p>
            <hgroup class="p-doctor__item-name">
              <h3 class="p-doctor__item-name-ja u-color-green">大内 勇児</h3>
              <p class="p-doctor__item-name-en u-font-en u-color-green">Ouchi Yuji</p>
            </hgroup>
            <p class="p-doctor__item-des">2020年の開院以来、元町地域で小児医療を提供してきた当院が、地域の声に応え、三宮に分院を開設します。</p>
          </li>
        </ul>
        <a class="c-btn01 u-mt48 u-mt32-sm js-slide-up02" href="<?php echo esc_url( home_url('doctor') ); ?>">
          <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
          <span class="c-btn01__text">もっと見る</span>
        </a>
      </div>
      <div class="c-text-slider p-doctor__slider">
        <p class="c-text-slider-text u-font-en">Our Doctors</p>
        <p class="c-text-slider-text u-font-en">Our Doctors</p>
        <p class="c-text-slider-text u-font-en">Our Doctors</p>
      </div>
    </div>
    <div class="p-doctor__sub-wrapper">
      <div class="p-content__sub">
        <div class="p-content__sub-inner">
          <div class="p-content__sub-title">
            <p class="p-content__sub-title03">子育てとお仕事</p>
            <p class="p-content__sub-title04">その両立を支援します</p>
          </div>
          <ul class="p-content__sub-list js-slide-up02">
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_sub03.webp" alt="待機個室の内観写真">
              <h4 class="p-content__sub-item-title u-color-green">3つの待機個室</h4>
              <p class="p-content__sub-item-des">院内には壁で仕切られた3つの個室を完備し、感染予防に配慮した安心の環境をご用意しています。</p>
            </li>
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_sub04.webp" alt="小児科周辺の写真">
              <h4 class="p-content__sub-item-title u-color-green">アクセス良好</h4>
              <p class="p-content__sub-item-des">さんちか、神戸市役所・区役所、神戸市立三宮駐車場から雨に濡れずにお越しいただける、アクセス良好な立地です。</p>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- ニュース -->
  <section class="l-news">
    <div class="p-news">
      <div class="p-news__title">
        <h2 class="c-title01 p-news__title-text">ニュース</h2>
        <a class="c-btn01 u-bg-green02 u-mt48 u-mt32-sm" href="<?php echo esc_url( home_url('news') ); ?>">
          <img class="c-btn01__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
          <span class="c-btn01__text">もっと見る</span>
        </a>
      </div>
      <ul class="p-news__list">
        <?php
        $args = array(
          'post_type' => 'post',
          'posts_per_page' => 3
        );
        $the_query = new WP_Query($args);
        ?>
        <?php if($the_query->have_posts()):?>
          <?php while($the_query->have_posts()):?>
            <?php $the_query->the_post();?>
            <?php
            // カテゴリーのデータを取得
            $cat = get_the_category();
            $cat = $cat[0];
            ?>
            <li class="p-news__item js-slide-up02">
              <a class="p-news__link" href="<?php the_permalink(); ?>">
                <p class="p-news__link-date u-font-en"><?php the_time( 'Y.n.j' ); ?></p>
                <h3 class="p-news__link-title"><?php the_title(); ?></h3>
              </a>
            </li>
          <?php endwhile;?>
        <?php endif;?>
        <?php wp_reset_postdata();?>
      </ul>
    </div>
  </section>
</main>
<?php get_footer(); ?>