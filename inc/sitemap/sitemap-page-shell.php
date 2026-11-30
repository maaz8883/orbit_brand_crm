<?php
declare(strict_types=1);

$config = sitemap_brand_config();
$banner = is_array($config['banner'] ?? null) ? $config['banner'] : [];
$style = is_array($config['style'] ?? null) ? $config['style'] : [];

$bannerImage = (string) ($banner['image'] ?? 'assets/img/new-banner-2.webp');
$bannerHeading = (string) ($banner['heading'] ?? 'Sitemap');
$bannerSubtitle = sitemap_brand_text((string) ($banner['subtitle'] ?? 'Browse every page on {brand}.'));
$sectionBg = (string) ($style['section_bg'] ?? 'rgb(81 223 207)');
$linkHover = (string) ($style['link_hover'] ?? $sectionBg);
?>

<section class="inner-banner lozad bg py-5" data-background-image="<?= htmlspecialchars($bannerImage, ENT_QUOTES, 'UTF-8') ?>">
	<div class="container-lg py-5 mt-sm-5">
		<div class="row justify-content-center text-center">
			<div class="col-md-10 mt-5">
				<h1 class="f-60 fw-700 main-head"><?= htmlspecialchars($bannerHeading, ENT_QUOTES, 'UTF-8') ?></h1>
				<p class="fw-500 f-20 main-head">
					<?= htmlspecialchars($bannerSubtitle, ENT_QUOTES, 'UTF-8') ?>
				</p>
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb justify-content-center">
						<li class="breadcrumb-item"><a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>">Home</a></li>
						<li class="breadcrumb-item active" aria-current="page">Sitemap</li>
					</ol>
				</nav>
			</div>
		</div>
	</div>
</section>

<style>
	.inner-banner {
		min-height: 320px;
		display: flex;
		align-items: center;
	}

	.breadcrumb-item a {
		color: #fff;
	}

	.breadcrumb-item.active {
		color: rgba(255, 255, 255, .75);
	}

	.breadcrumb-item + .breadcrumb-item::before {
		color: rgba(255, 255, 255, .5);
	}

	.sitemap-section {
		margin-bottom: 2.5rem;
	}

	.sitemap-section__title {
		background: <?= htmlspecialchars($sectionBg, ENT_QUOTES, 'UTF-8') ?>;
		color: #fff;
		font-size: 1.25rem;
		font-weight: 700;
		letter-spacing: 0.06em;
		padding: 0.85rem 1.5rem;
		text-transform: uppercase;
		margin-bottom: 1.5rem;
	}

	.sitemap-link-grid {
		list-style: none;
		margin: 0;
		padding: 0;
	}

	.sitemap-link-item {
		margin-bottom: 0.75rem;
	}

	.sitemap-link-item a {
		color: #333;
		display: inline-flex;
		align-items: flex-start;
		font-weight: 500;
		gap: 0.5rem;
		text-decoration: none;
		transition: color 0.2s ease;
	}

	.sitemap-link-item a:hover {
		color: <?= htmlspecialchars($linkHover, ENT_QUOTES, 'UTF-8') ?>;
	}

	.sitemap-link-item__icon {
		align-items: center;
		background: #333;
		border-radius: 50%;
		color: #fff;
		display: inline-flex;
		flex-shrink: 0;
		font-size: 0.65rem;
		height: 1.1rem;
		justify-content: center;
		margin-top: 0.15rem;
		width: 1.1rem;
	}
</style>
