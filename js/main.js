/**
* @file
* メインJavaScriptファイル
*/

(() => {
  // フォントが3秒経過しても読み込まれない場合強制的に表示させる
  setTimeout(function() {
    if (document.getElementsByTagName("html")[0].classList.contains('wf-active') != true) {
        document.getElementsByTagName("html")[0].classList.add('loading-delay');
    }
  }, 4000);

  // ローディング
  document.addEventListener('DOMContentLoaded', function() {
    const loadingWrapper = document.getElementById('loadingWrapper');
    const mainContent = document.getElementById('mainContent');

    // フォントの読み込みを監視
    document.fonts.ready.then(function() {
      setTimeout(function() {
        loadingWrapper.classList.add('fade-out'); // フェードアウトクラス追加
        setTimeout(function() {
          loadingWrapper.style.display = 'none';
          mainContent.style.display = 'block'; // メインコンテンツを表示
        }, 2000); // CSSアニメーションの時間と合わせる
      }, 400);
    });
  });

  // スライドアップアニメーションの初期化関数
  function initializeSlideUpAnimation() {
    const slideUps = document.querySelectorAll('.js-slide-up, .js-slide-up02, .js-slide-up-opacity');
    slideUps.forEach(slideUp => {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-active');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1
      });
      observer.observe(slideUp);
    });
  }

  // フォントの読み込み完了を待ってから2秒後に実行
  document.fonts.ready.then(() => {
    setTimeout(() => {
      initializeSlideUpAnimation();
    }, 500);
  });

  // ハンバーガーメニュー
  document.addEventListener("DOMContentLoaded", function() {
    const hamburger = document.querySelector(".l-header__hamburger");
    const navSp = document.querySelector(".l-header__nav-sp");
    const headerInner = document.querySelector(".l-header__inner");
    const body = document.body;

    hamburger.addEventListener("click", () => {
      const isOpen = hamburger.classList.toggle("is-open");
      navSp.classList.toggle("is-open");
      headerInner.classList.toggle("is-open");

      if (isOpen) {
        body.classList.add("no-scroll");
      } else {
        body.classList.remove("no-scroll");
      }
    });
  });
})();