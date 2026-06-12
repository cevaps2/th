<?php
/**
 * Front page template.
 *
 * @package TanHukuk
 */

get_header();

$asset_uri = get_template_directory_uri() . '/assets/images/';

$services = array(
	array( 'icon' => 'scales', 'title' => 'Şirketler Hukuku', 'text' => 'Şirket kuruluşu, sözleşmeler ve kurumsal danışmanlık.' ),
	array( 'icon' => 'document', 'title' => 'Ticaret Hukuku', 'text' => 'Ticari sözleşmeler, alacak takibi ve iflas hukuku.' ),
	array( 'icon' => 'users', 'title' => 'Aile Hukuku', 'text' => 'Boşanma, velayet, mal rejimi ve aileye ilişkin uyuşmazlıklar.' ),
	array( 'icon' => 'home', 'title' => 'Gayrimenkul Hukuku', 'text' => 'Gayrimenkul işlemleri, kira uyuşmazlıkları ve danışmanlık.' ),
	array( 'icon' => 'landmark', 'title' => 'İdare ve Vergi Hukuku', 'text' => 'İdari işlemler, vergi uyuşmazlıkları ve danışmanlık.' ),
	array( 'icon' => 'gavel', 'title' => 'Dava ve Uyuşmazlık Çözümleri', 'text' => 'Her türlü dava takibi ve uyuşmazlık çözümü.' ),
);

$team = array(
	array( 'image' => 'team-yalper.jpg', 'name' => 'Av. Yalper Tan', 'role' => 'Kurucu Avukat' ),
	array( 'image' => 'team-ece.jpg', 'name' => 'Av. Ece Tan', 'role' => 'Avukat' ),
	array( 'image' => 'team-mert.jpg', 'name' => 'Av. Mert Tan', 'role' => 'Avukat' ),
);

$articles = array(
	array( 'image' => 'article-books.jpg', 'category' => 'Ticaret Hukuku', 'title' => 'Ticari Sözleşmelerde Dikkat Edilmesi Gereken Hususlar', 'date' => '15 Mayıs 2024' ),
	array( 'image' => 'article-pen.jpg', 'category' => 'Şirketler Hukuku', 'title' => 'Anonim Şirketlerde Genel Kurul Toplantıları', 'date' => '2 Mayıs 2024' ),
	array( 'image' => 'article-building.jpg', 'category' => 'Gayrimenkul Hukuku', 'title' => 'Kira Sözleşmelerinde Tarafların Hak ve Yükümlülükleri', 'date' => '20 Nisan 2024' ),
);
?>

<main id="primary" class="site-main">
	<section class="hero" style="--hero-image: url('<?php echo esc_url( $asset_uri . 'hero-office.jpg' ); ?>');">
		<div class="hero__overlay"></div>
		<div class="container hero__inner">
			<div class="hero__content">
				<h1>Hukukun Gücü,<br>Güveninizin Temelidir.</h1>
				<span class="section-rule"></span>
				<p>Tan Hukuk, müvekkillerine hukuki danışmanlık ve dava takibi alanlarında güvenilir, etkin ve çözüm odaklı hizmet sunar.</p>
				<a class="button button--outline" href="<?php echo esc_url( home_url( '/calisma-alanlarimiz/' ) ); ?>">Çalışma Alanlarımız <span aria-hidden="true">&rarr;</span></a>
			</div>
		</div>
	</section>

	<section id="calisma-alanlari" class="practice section-band section-band--light">
		<div class="container">
			<div class="section-heading section-heading--center">
				<h2>Çalışma Alanlarımız</h2>
				<span class="section-rule"></span>
			</div>
			<div class="practice-grid">
				<?php foreach ( $services as $service ) : ?>
					<article class="practice-card animate-on-scroll">
						<div class="practice-card__icon"><?php echo tan_hukuk_icon( $service['icon'] ); ?></div>
						<h3><?php echo esc_html( $service['title'] ); ?></h3>
						<p><?php echo esc_html( $service['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="team section-band">
		<div class="container team__inner">
			<div class="team__intro animate-on-scroll">
				<div class="section-heading">
					<h2>Ekibimiz</h2>
					<span class="section-rule"></span>
				</div>
				<p>Alanında deneyimli avukatlarımız, müvekkillerimizin ihtiyaçlarına özel hukuki çözümler üretir.</p>
				<a class="text-link" href="<?php echo esc_url( home_url( '/ekibimiz/' ) ); ?>">Ekibi İnceleyin <span aria-hidden="true">&rarr;</span></a>
			</div>
			<div class="team-grid">
				<?php foreach ( $team as $member ) : ?>
					<article class="team-card animate-on-scroll">
						<img src="<?php echo esc_url( $asset_uri . $member['image'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>">
						<h3><?php echo esc_html( $member['name'] ); ?></h3>
						<p><?php echo esc_html( $member['role'] ); ?></p>
						<a href="<?php echo esc_url( home_url( '/ekibimiz/' ) ); ?>">Profili İncele <span aria-hidden="true">&rarr;</span></a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="articles section-band section-band--light">
		<div class="container">
			<div class="articles__head">
				<h2>Makaleler</h2>
				<a class="text-link" href="<?php echo esc_url( home_url( '/makaleler/' ) ); ?>">Tüm Makaleler <span aria-hidden="true">&rarr;</span></a>
			</div>
			<div class="article-grid">
				<?php foreach ( $articles as $article ) : ?>
					<article class="article-card animate-on-scroll">
						<img src="<?php echo esc_url( $asset_uri . $article['image'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>">
						<div class="article-card__body">
							<p class="eyebrow"><?php echo esc_html( $article['category'] ); ?></p>
							<h3><a href="<?php echo esc_url( home_url( '/makaleler/' ) ); ?>"><?php echo esc_html( $article['title'] ); ?></a></h3>
							<time><?php echo esc_html( $article['date'] ); ?></time>
							<a class="article-card__link" href="<?php echo esc_url( home_url( '/makaleler/' ) ); ?>">İncele <span aria-hidden="true">&rarr;</span></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
