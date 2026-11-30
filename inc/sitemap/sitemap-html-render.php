<?php
declare(strict_types=1);

require_once __DIR__ . '/sitemap-helpers.php';

/** @var array<int, array{title:string,links:array<int, array{path:string,label:string,href:string}>}> $sitemap_sections */
$sitemap_sections = $sitemap_sections ?? sitemap_group_for_html();
?>

<section class="py-5 sitemap-page-content">
	<div class="container-xl py-4">
		<?php if ($sitemap_sections === []) { ?>
			<div class="row justify-content-center text-center py-5">
				<div class="col-md-6">
					<h2 class="clr-1 f-30 fw-700">No Pages Found</h2>
					<p>Sitemap links could not be loaded at this time.</p>
					<a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>" class="btn mt-3">Back to Home</a>
				</div>
			</div>
		<?php } else { ?>
			<?php foreach ($sitemap_sections as $section) {
				$sectionTitle = (string) ($section['title'] ?? '');
				$links = $section['links'] ?? [];
				if ($links === []) {
					continue;
				}
				?>
			<div class="sitemap-section">
				<h2 class="sitemap-section__title"><?= htmlspecialchars($sectionTitle, ENT_QUOTES, 'UTF-8') ?></h2>
				<ul class="sitemap-link-grid row row-cols-1  g-3 <?php if($sectionTitle == 'Blog'){ echo 'row-cols-sm-2 row-cols-md-2 row-cols-lg-2 row-cols-xl-2';}else{ echo 'row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5';} ?>">
				    
					<?php foreach ($links as $link) {
						$href = (string) ($link['href'] ?? '');
						$label = (string) ($link['label'] ?? '');
						?>
					<li class="sitemap-link-item col">
						<a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
							<span class="sitemap-link-item__icon" aria-hidden="true">✓</span>
							<span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
						</a>
					</li>
					<?php } ?>
					
				</ul>
			</div>
			<?php } ?>
		<?php } ?>
	</div>
</section>
