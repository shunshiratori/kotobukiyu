<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package kotobukiyu
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="stylesheet" href='<?php echo get_theme_file_uri() ?>/css/style.css'>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'kotobukiyu'); ?></a>

    <header id="masthead" class="site-header">
      <div class="header-flex">
        <div class="logo">
          <img src="<?php echo get_theme_file_uri() ?>/img/logo1.png" alt="">
        </div>

        <ul>
          <li><a href="#news">お知らせ</a></li>
          <li><a href="#intro">施設案内</a></li>
          <li><a href="#price">営業時間・料金</a></li>
          <li><a href="#qa">よくある質問</a></li>
          <li><a href="#access">アクセス</a></li>
          <li><a href="#contact">お問い合わせ</a></li>
        </ul>
      </div>
    </header>