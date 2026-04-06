<?php get_header(); ?>
<main class="l-main">
  <!-- mv -->
  <div class="l-mv">
    <div class="p-mv">
      <h1 class="p-mv__title p-mv__title-lower">
        <span class="p-mv__title-service js-slide-up js-delay01">診療内容</span>
      </h1>
      <div class="p-mv__bg-lower">
        <img class="p-mv__bg-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_mv_service02.webp" alt="診察内容を受け取る人の手">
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
        <p class="p-breadcrumb__text">診療内容</p>
      </li>
    </ul>
  </div>
  <!-- 診療内容 -->
  <section class="l-lower">
    <div class="p-medical">
      <div class="p-medical_main">
        <h2 class="c-title01">診療内容</h2>
        <ul class="p-medical__list">
          <li class="p-medical__item js-slide-up02 js-delay01">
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
          <li class="p-medical__item p-medical__item2 js-slide-up02 js-delay01">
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
          <li class="p-medical__item p-medical__item3 js-slide-up02 js-delay01">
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
              </li>
              <li class="p-content__sub-item js-slide-up02">
                <img class="p-content__sub-item-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/img_sub02.webp" alt="紙を見つめる2人の女性看護師">
                <h4 class="p-content__sub-item-title u-color-green">ウェブ問診サービス</h4>
                <p class="p-content__sub-item-des">ご来院時の余分なお時間を省くため、事前に問診をご入力いただけるシステムをご用意しております。ご予約後になりますが、スマホ一つで行える問診サービスをぜひご利用ください。</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- 診療時間 -->
  <section class="l-medical-hours">
    <div class="p-medical-hours__wrapper">
      <div class="p-medical-hours">
        <h2 class="c-title01">診療時間のご案内</h2>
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
                <p class="p-medical-hours__info-item-text u-color-green"><a class="p-medical-hours__info-item-text-link u-color-green" href="https://ssc11.doctorqube.com/minatonomori-peds/" target="_blank">ウェブ予約</a>・問診可能です</p>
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
  </section>
</main>
<?php get_footer(); ?>