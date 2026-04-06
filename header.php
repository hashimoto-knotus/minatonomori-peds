<!DOCTYPE html>
<html lang="ja">
	<head>
		<meta charset="UTF-8">
		<meta name="format-detection" content="telephone=no" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
		<meta name="google-site-verification" content="C7__gLsuosmpA-jgbam-ezod4itCYYfsWezENQR8D3Y" />
		<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/normalize.css">
		<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css?<?php echo date('Ymd-His'); ?>">
		<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/custom.css?<?php echo date('Ymd-His'); ?>">
		<!--   swiper   -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
		<!--   adobe font   -->
		<script>
			(function(d) {
				var config = {
					kitId: 'jnh8alv',
					scriptTimeout: 3000,
					async: true
				},
				h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)
			})(document);
		</script>
    <?php wp_head(); ?>
	</head>
	<body>
		<div class="loading" id="loadingWrapper">
		</div>
		<header class="l-header">
			<div class="l-header__inner">
				<?php if ( is_front_page() || is_home() ) : ?>
          <h1 class="l-header__logo">
						<a class="l-header__logo-link" href="<?php echo esc_url( home_url('') ); ?>">
							<img class="l-header__logo-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo/logo.svg" alt="神戸・三宮の小児科｜予防接種・乳幼児健診・一般診療なら三宮みなとのもり小児科">
							<img class="l-header__logo-img-sp" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo/logo_horizontal.svg" alt="神戸・三宮の小児科｜予防接種・乳幼児健診・一般診療なら三宮みなとのもり小児科">
						</a>
					</h1>
        <?php else : ?>
          <div class="l-header__logo">
						<a class="l-header__logo-link" href="<?php echo esc_url( home_url('') ); ?>">
							<img class="l-header__logo-img" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo/logo.svg" alt="神戸・三宮の小児科｜予防接種・乳幼児健診・一般診療なら三宮みなとのもり小児科">
							<img class="l-header__logo-img-sp" src="<?php echo get_stylesheet_directory_uri(); ?>/img/logo/logo_horizontal.svg" alt="神戸・三宮の小児科｜予防接種・乳幼児健診・一般診療なら三宮みなとのもり小児科">
						</a>
					</div>
        <?php endif; ?>
        <nav class="l-header__nav">
          <ul class="l-header__nav-list">
            <li class="l-header__nav-item">
              <a class="l-header__nav-link" href="<?php echo esc_url( home_url('service') ); ?>">診療内容</a>
            </li>
            <li class="l-header__nav-item">
              <a class="l-header__nav-link" href="<?php echo esc_url( home_url('doctor') ); ?>">医師紹介</a>
            </li>
            <li class="l-header__nav-item">
              <a class="l-header__nav-link" href="<?php echo esc_url( home_url('for-patients') ); ?>">施設案内</a>
            </li>
            <li class="l-header__nav-item">
              <a class="l-header__nav-link" href="<?php echo esc_url( home_url('access') ); ?>">アクセス</a>
            </li>
            <li class="l-header__nav-item">
              <a class="l-header__nav-link" href="<?php echo esc_url( home_url('news') ); ?>">ニュース</a>
            </li>
          </ul>
					<a class="l-header__nav-reserve" href="https://ssc11.doctorqube.com/minatonomori-peds/" target="_blank">
						<div class="l-header__nav-reserve-inner">
							<span class="l-header__nav-reserve-text">診察予約</span>
							<img class="l-header__nav-reserve-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_reserve.svg" alt="">
						</div>
						<img class="l-header__nav-reserve-bg" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_bg_circle02.png" alt="">
					</a>
					<div class="l-header__hamburger">
						<button class="l-header__hamburger-inner" type="button">
							<span class="l-header__hamburger-line"></span>
							<span class="l-header__hamburger-line"></span>
							<span class="l-header__hamburger-line"></span>
						</button>
					</div>
					<nav class="l-header__nav-sp">
						<ul class="l-header__nav-sp-list">
							<li class="l-header__nav-sp-item">
								<a class="l-header__nav-sp-link" href="<?php echo esc_url( home_url('service') ); ?>">
									<img class="l-header__nav-sp-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
									<span class="l-header__nav-sp-link-text">診療内容</span>
								</a>
							</li>
							<li class="l-header__nav-sp-item">
								<a class="l-header__nav-sp-link" href="<?php echo esc_url( home_url('doctor') ); ?>">
									<img class="l-header__nav-sp-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
									<span class="l-header__nav-sp-link-text">医師紹介</span>
								</a>
							</li>
							<li class="l-header__nav-sp-item">
								<a class="l-header__nav-sp-link" href="<?php echo esc_url( home_url('for-patients') ); ?>">
									<img class="l-header__nav-sp-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
									<span class="l-header__nav-sp-link-text">施設案内</span>
								</a>
							</li>
							<li class="l-header__nav-sp-item">
								<a class="l-header__nav-sp-link" href="<?php echo esc_url( home_url('access') ); ?>">
									<img class="l-header__nav-sp-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
									<span class="l-header__nav-sp-link-text">アクセス</span>
								</a>
							</li>
							<li class="l-header__nav-sp-item">
								<a class="l-header__nav-sp-link" href="<?php echo esc_url( home_url('news') ); ?>">
									<img class="l-header__nav-sp-link-arrow" src="<?php echo get_stylesheet_directory_uri(); ?>/img/icon_arrow_green.svg" alt="">
									<span class="l-header__nav-sp-link-text">ニュース</span>
								</a>
							</li>
						</ul>
					</nav>
        </nav>
      </div>
		</header>