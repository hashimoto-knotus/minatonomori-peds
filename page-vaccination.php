<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <h1 class="p-mv__title p-mv__title-lower">
        <span class="p-mv__title-service js-slide-up js-delay01">予防接種</span>
      </h1>
      <div class="p-mv__bg-lower">
        <img class="p-mv__bg-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv_vaccination.webp" alt="緑の多い広場の写真">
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
        <a class="p-breadcrumb__link" href="<?php echo esc_url( home_url('service') ); ?>">診療内容</a>
      </li>
      <li class="p-breadcrumb__item">
        <img class="p-breadcrumb__arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
      </li>
      <li class="p-breadcrumb__item">
        <p class="p-breadcrumb__text">予防接種</p>
      </li>
    </ul>
  </div>
  <!-- 予防接種 -->
  <section class="l-lower">
    <img class="p-medical-lower__bird-pink p-medical-lower__bird-pink02 js-slide-up js-illust-anim-bird01" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_pink.png" alt="ピンクの鳥のイラスト">
    <img class="p-medical-lower__bird-yellow p-medical-lower__bird-yellow02 js-slide-up js-illust-anim-bird02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_yellow.png" alt="黄色の鳥のイラスト">
    <img class="p-medical-lower__leaf02 p-medical-lower__leaf02-02 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_bg_leaf02.png" alt="木のイラスト">
    <div class="p-medical-lower u-mt128 u-mt96-sm">
      <h2 class="c-title01 js-slide-up02">定期予防接種</h2>
      <p class="p-medical-lower__des js-slide-up02">
        国が推奨する、公費で受けられるワクチンです。<br>対象年齢内であれば公費で受けられ、感染症の予防に重要な役割を担っています。
      </p>
      <ul class="c-list-tag p-medical-lower__tag js-slide-up02">
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">ヒブ</p>
        </li> -->
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">小児用肺炎球菌</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">B型肝炎</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">ロタウイルス</p>
        </li>
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">四種混合</p>
        </li> -->
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">五種混合</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">BCG</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">麻しん風しん混合</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">水痘</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">日本脳炎</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">二種混合</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">子宮頸がん</p>
        </li>
      </ul>
    </div>
    <div class="p-medical-lower u-mt128 u-mt96-sm u-mb272 u-mb160-sm">
      <h2 class="c-title01 js-slide-up02">任意予防接種</h2>
      <p class="p-medical-lower__des js-slide-up02">
        必要に応じて自費で受けるワクチンです。<br>集団生活前の感染予防や流行時期に備えて、接種が推奨される場合があります。
      </p>
      <ul class="c-list-tag p-medical-lower__tag js-slide-up02">
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">おたふくかぜ</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">水痘</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">B型肝炎</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">就学前三種混合</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">不活化ポリオ</p>
        </li>
        <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">インフルエンザなどの接種</p>
        </li>
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">咳・鼻水・咽頭痛</p>
        </li> -->
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">三種混合</p>
        </li> -->
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">けいれん・頭痛</p>
        </li> -->
        <!-- <li class="c-list-tag__item">
          <img class="c-list-tag__img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
          <p class="c-list-tag__text">A型肝炎</p>
        </li> -->
      </ul>
    </div>
    <div class="p-doctor__sub-wrapper">
      <div class="p-content__sub">
        <div class="p-content__sub-container">
          <hgroup class="c-title02">
            <img class="c-title02__circle" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
            <h3 class="c-title02__text">理事長メッセージ</h3>
          </hgroup>
          <div class="p-content__sub-list02 js-slide-up02">
            <div class="p-doctor-lower__info02">
              <img class="p-doctor__item-img p-doctor__item-img-lower02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_director.webp" alt="笑顔でこちらを見る理事長">
              <p class="p-doctor__item-position">理事長</p>
              <hgroup class="p-doctor__item-name">
                <h3 class="p-doctor__item-name-ja u-color-green">大内 勇児</h3>
                <p class="p-doctor__item-name-en u-font-en u-color-green">Ouchi Yuji</p>
              </hgroup>
              <p class="p-doctor__item-list u-color-green">
                医学博士<br>
                日本小児科学会認定小児科専門医
              </p>
            </div>
            <div class="p-doctor-lower__right02">
              <div class="p-doctor-lower__right-content">
                <hgroup class="c-title02">
                  <img class="c-title02__circle" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
                  <h3 class="c-title02__text">メッセージ</h3>
                </hgroup>
                <p class="p-doctor-lower__right-des">
                  当院では、感染が懸念されるお子さまと接触することのないよう、平日午後の予防接種専用時間帯に予約制にて各種予防接種を行っております。<br>
                  <br>
                  年長児、小・中学生のお子さまで、通常診察時間帯での接種をご希望される場合には、柔軟に対応いたします。<br>
                  <br>
                  また、ご希望に応じて接種前に、生後2・3・5・6〜7か月、1歳で身長や体重を計測できます。<br>生後4・9か月は乳幼児健診で成長を確認できます。
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>