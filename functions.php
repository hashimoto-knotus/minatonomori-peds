<?php
function theme_setup() {

  // タイトルタグを WP（＋All in One SEO）に任せる
  add_theme_support( 'title-tag' );

  // アイキャッチ画像
  add_theme_support( 'post-thumbnails' );

  // ナビゲーションメニュー
  register_nav_menus( array(
    'gnav_menu' => 'ヘッダー用のメニューエリア',
  ) );
}
add_action( 'after_setup_theme', 'theme_setup' );

/*----------------------------------------------------------*/
/* 投稿アーカイブページの表示設定 */
/*----------------------------------------------------------*/
function post_has_archive($args, $post_type){
  if('post'== $post_type){
    $args['rewrite']=true;
    $args['has_archive']='news'; /* アーカイブにつけるスラッグ名 */
  }
  return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);