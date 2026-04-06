<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <h1 class="p-mv__title p-mv__title-lower">
        <span class="p-mv__title-service js-slide-up js-delay01">施設案内</span>
      </h1>
      <div class="p-mv__bg-lower">
        <img class="p-mv__bg-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv_patients.webp" alt="施設内の案内をする女性看護師">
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
        <p class="p-breadcrumb__text">施設案内</p>
      </li>
    </ul>
  </div>
  <!-- 施設案内 -->
  <section class="l-lower">
    <img class="p-medical-lower__bird-pink p-medical-lower__bird-pink03 js-slide-up js-illust-anim-bird01" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_pink.png" alt="ピンクの鳥のイラスト">
    <img class="p-medical-lower__bird-yellow p-medical-lower__bird-yellow03 js-slide-up js-illust-anim-bird02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bird_yellow.png" alt="黄色の鳥のイラスト">
    <img class="p-medical-lower__leaf02 p-medical-lower__leaf02-03 js-slide-up02" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_bg_leaf02.png" alt="木のイラスト">
    <div class="p-medical">
      <div class="p-medical-hours__wrapper u-mt128 u-mt96-sm">
        <div class="p-medical-hours p-medical-hours02">
          <h2 class="c-title01 js-slide-up02">診療時間のご案内</h2>
          <div class="p-medical-hours__content">
            <div class="p-medical-hours__schedule-wrapper js-slide-up02">
              <div class="p-medical-hours__schedule">
                <table class="p-medical-hours__schedule-table">
                  <tbody class="p-medical-hours__schedule-tbody">
                    <tr class="p-medical-hours__schedule-tr u-bg-green01">
                      <td class="p-medical-hours__schedule-td"></td>
                      <td class="p-medical-hours__schedule-td u-color-white">月</td>
                      <td class="p-medical-hours__schedule-td u-color-white">火</td>
                      <td class="p-medical-hours__schedule-td u-color-white">水</td>
                      <td class="p-medical-hours__schedule-td u-color-white">木</td>
                      <td class="p-medical-hours__schedule-td u-color-white">金</td>
                      <td class="p-medical-hours__schedule-td u-color-white">土</td>
                      <td class="p-medical-hours__schedule-td u-color-white">日祝</td>
                    </tr>
                    <tr class="p-medical-hours__schedule-tr">
                      <td class="p-medical-hours__schedule-td">午前診</td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-green">●</span></td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                    </tr>
                    <tr class="p-medical-hours__schedule-tr">
                      <td class="p-medical-hours__schedule-td p-medical-hours__schedule-td-small">予防接種・健診</td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-red">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-red">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-red">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-red">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-red">●</span></td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                    </tr>
                    <tr class="p-medical-hours__schedule-tr">
                      <td class="p-medical-hours__schedule-td">夕診</td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-blue">●</span></td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-blue">●</span></td>
                      <td class="p-medical-hours__schedule-td"><span class="u-color-blue">●</span></td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                      <td class="p-medical-hours__schedule-td">ー</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p class="p-medical-hours__schedule-info"><span class="u-color-green">●</span> 09:00-12:00（土のみ13時まで）<br><span class="u-color-red">●</span> 14:00-15:30　<span class="u-color-blue">●</span> 16:00-19:00</p>
            </div>
            <div class="p-medical-hours__info js-slide-up02">
              <p class="p-medical-hours__info-address">〒651-0085 神戸市中央区八幡通4丁目2-12 フラワーロード第3ビル8階</p>
              <div class="p-medical-hours__info-tel">
                <span class="p-medical-hours__info-tel-text">電話番号</span>
                <span class="p-medical-hours__info-tel-num u-font-en u-color-green">078-862-3470</span>
              </div>
              <ul class="p-medical-hours__info-list">
                <li class="p-medical-hours__info-item">
                  <img class="p-medical-hours__info-item-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_reserve.svg" alt="">
                  <p class="p-medical-hours__info-item-text u-color-green">初診の方でもご予約承ります</p>
                </li>
                <li class="p-medical-hours__info-item">
                  <img class="p-medical-hours__info-item-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_reserve.svg" alt="">
                  <p class="p-medical-hours__info-item-text u-color-green"><a class="p-medical-hours__info-item-text-link u-color-green" href="https://ssc11.doctorqube.com/minatonomori-peds/" target="_blank">ウェブ予約</a>・<a class="p-medical-hours__info-item-text-link u-color-green" href="https://www.melp.life/s/w1a1i" target="_blank">問診</a>可能です</p>
                </li>
                <li class="p-medical-hours__info-item">
                  <img class="p-medical-hours__info-item-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_reserve.svg" alt="">
                  <p class="p-medical-hours__info-item-text u-color-green">各種感染対策や個室もご準備</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="p-content__sub-container u-mb272 u-mb160-sm">
        <h2 class="c-title01 js-slide-up02">施設の特徴</h2>
        <div class="p-content__sub-inner02">
          <div class="p-content__sub-title js-slide-up02">
            <p class="p-content__sub-title03">子育てとお仕事</p>
            <p class="p-content__sub-title04">その両立を支援します</p>
          </div>
          <ul class="p-content__sub-list js-slide-up02">
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_feature01.webp" alt="待機個室内の写真">
              <h4 class="p-content__sub-item-title u-color-green">3つの待機個室</h4>
              <p class="p-content__sub-item-des">院内には壁で仕切られた3つの個室を完備し、感染予防に配慮した安心の環境をご用意しています。</p>
            </li>
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_feature02.webp" alt="アクセスのイメージ画像">
              <h4 class="p-content__sub-item-title u-color-green">アクセス良好</h4>
              <p class="p-content__sub-item-des">さんちか、神戸市役所・区役所、神戸市立三宮駐車場から雨に濡れずにお越しいただける、アクセス良好な立地です。</p>
            </li>
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_feature03.webp" alt="病児保育室併設、施設内の写真">
              <h4 class="p-content__sub-item-title u-color-green">病児保育室併設</h4>
              <p class="p-content__sub-item-des">病気やけがで通園・通学が難しいお子さまや、ご家庭での看護が一時的に困難な際にお預かりいたします。</p>
            </li>
            <li class="p-content__sub-item">
              <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_feature04.webp" alt="みなと元町小児科の外観写真">
              <h4 class="p-content__sub-item-title u-color-green">日祝は本院で診察可</h4>
              <p class="p-content__sub-item-des">神戸元町にある分院「<a class="p-content__sub-item-des-link" href="https://minato-motomachi.com/" target="_blank">みなと元町小児科</a>」では、日曜・祝日も診察が可能です。</p>
            </li>
          </ul>
        </div>
      </div>
      <div class="p-doctor__sub-wrapper">
        <div class="p-content__sub">
          <div class="p-content__sub-container">
            <hgroup class="c-title02">
              <img class="c-title02__circle" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle01.png" alt="">
              <h3 class="c-title02__text">ギャラリー</h3>
            </hgroup>
            <ul class="p-content__sub-list03">
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery01.webp" alt="外観写真">
              </li>
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery02.webp" alt="施設内を案内する女性看護師">
              </li>
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery03.webp" alt="駅構内の写真">
              </li>
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery04.webp" alt="噴水の写真">
              </li>
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery05.webp" alt="施設内の内観写真">
              </li>
              <li class="p-content__sub-list03-item js-slide-up02">
                <img class="p-content__sub-list03-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_gallery06.webp" alt="施設周辺の広場の写真">
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>