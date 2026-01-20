<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package kotobukiyu
 */

?>

<div class="onfooter">
	<ul>
		<li><a href="#news">お知らせ</a></li>
		<li><a href="#intro">施設案内</a></li>
		<li><a href="#price">営業時間・料金</a></li>
		<li><a href="#qa">よくある質問</a></li>
		<li><a href="#access">アクセス</a></li>
		<li><a href="#contact">お問い合わせ</a></li>
	</ul>
</div>
<footer class="site-footer">
	<p>©️ copyright 2024 中野寿湯温泉</p>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<script>
	window.addEventListener('DOMContentLoaded', () => {
		const anchorLinks = document.querySelectorAll('a[href^="#"]');
		const anchorLinksArr = Array.prototype.slice.call(anchorLinks);

		anchorLinksArr.forEach(link => {
			link.addEventListener('click', e => {
				e.preventDefault();
				const targetId = link.hash;
				const targetElement = document.querySelector(targetId);
				const targetOffsetTop = window.pageYOffset + targetElement.getBoundingClientRect().top - 100;
				window.scrollTo({
					top: targetOffsetTop,
					behavior: "smooth"
				});
			});
		});
	});
</script>
</body>

</html>