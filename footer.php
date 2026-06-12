<?php
/**
 * Footer template.
 *
 * @package TanHukuk
 */
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="footer-brand">
			<a class="site-logo site-logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="site-logo__name">Tan Hukuk</span>
				<span class="site-logo__tagline">Avukatlık Bürosu</span>
			</a>
			<p>Tan Hukuk, müvekkillerine hukuki danışmanlık ve dava takibi alanlarında güvenilir, etkin ve çözüm odaklı hizmet sunar.</p>
		</div>

		<div class="footer-links">
			<h2>Hızlı Linkler</h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Ana Sayfa</a></li>
				<li><a href="<?php echo esc_url( home_url( '/hakkimizda/' ) ); ?>">Hakkımızda</a></li>
				<li><a href="<?php echo esc_url( home_url( '/ekibimiz/' ) ); ?>">Ekibimiz</a></li>
				<li><a href="<?php echo esc_url( home_url( '/calisma-alanlarimiz/' ) ); ?>">Çalışma Alanlarımız</a></li>
				<li><a href="<?php echo esc_url( home_url( '/makaleler/' ) ); ?>">Makaleler</a></li>
				<li><a href="<?php echo esc_url( home_url( '/iletisim/' ) ); ?>">İletişim</a></li>
			</ul>
		</div>

		<div class="footer-contact">
			<h2>İletişim</h2>
			<ul>
				<li><?php echo tan_hukuk_icon( 'phone' ); ?><a href="tel:+902121234567">+90 212 123 45 67</a></li>
				<li><?php echo tan_hukuk_icon( 'mail' ); ?><a href="mailto:info@tanhukuk.com">info@tanhukuk.com</a></li>
				<li><?php echo tan_hukuk_icon( 'pin' ); ?><span>Esentepe Mah. Büyükdere Cad. No: 123 Kat: 8 Şişli / İstanbul</span></li>
			</ul>
		</div>
	</div>

	<div class="site-footer__bottom">
		<div>
			<a href="<?php echo esc_url( home_url( '/kvkk-aydinlatma-metni/' ) ); ?>">KVKK Aydınlatma Metni</a>
			<a href="<?php echo esc_url( home_url( '/gizlilik-politikasi/' ) ); ?>">Gizlilik Politikası</a>
			<a href="<?php echo esc_url( home_url( '/cerez-politikasi/' ) ); ?>">Çerez Politikası</a>
		</div>
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Tan Hukuk. Tüm hakları saklıdır.</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
