<!DOCTYPE html>
<html lang="en">

<head>
	<base href="<?php echo htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8'); ?>">
	<meta charset="utf-8">
	<meta name="google-site-verification" content="GkxZY3OCfiWp9aOXZHt8KO_ONFejhT09mfOW_zPkmN8" />
	<meta name="p:domain_verify" content="9c4967367ccf804ea078ebb7a92624a3"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="utf-8">
	<?php
	require_once __DIR__ . '/seo-helpers.php';
	require_once __DIR__ . '/sitemap/sitemap-integration.php';

	$pageSlug = isset($page) ? preg_replace('/\.php$/', '', (string) $page) : '';
	$uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
	$uri_segments = explode('/', $uri_path);
	$seg1 = $uri_segments[1] ?? '';
	$script = '';
	if (! empty($orbit_service_payload['service'])) {
		$class = 'service-dynamic';
		$svc = $orbit_service_payload['service'];
		$title = ! empty($svc['meta_title']) ? $svc['meta_title'] : (($svc['title'] ?? 'Service') . ' | Orbit Book Publishers');
		$discription = $svc['meta_description'] ?? '';
		$robots = 'INDEX, FOLLOW';
		$script = '';
	} elseif ($pageSlug === 'blogs') {
		$class = 'blogs-page';
		$title = 'Blog | Orbit Book Publishers';
		$discription = 'Explore expert articles, tips, and insights on book publishing, writing, editing, and marketing from Orbit Book Publishers.';
		$robots = 'INDEX, FOLLOW';
		$script = '';
	} elseif ($pageSlug === 'blog-detail') {
		// title / discription / robots / class are set inside blog-detail.php before head.php is included
		// so we only set defaults here if they haven't been set yet
		if (empty($title)) {
			$title       = 'Blog | Orbit Book Publishers';
		}
		if (empty($discription)) {
			$discription = 'Read the latest articles from Orbit Book Publishers.';
		}
		if (empty($robots)) {
			$robots      = 'INDEX, FOLLOW';
		}
		if (empty($class)) {
			$class       = 'blog-detail-page';
		}
		$script = '';
	} elseif ($pageSlug === 'location') {
		$class = 'location-page';
		$title = 'Locations | Orbit Book Publishers';
		$discription = 'Explore where Orbit Book Publishers serves authors across the United States. Find book publishing and marketing support in your state.';
		$robots = 'NOINDEX, NOFOLLOW';
		$script = '';
	} elseif (sitemap_is_html_page($pageSlug)) {
		$sitemapMeta = sitemap_seo_meta();
		$class = $sitemapMeta['class'] ?? 'sitemap-page';
		$title = $sitemapMeta['title'] ?? 'Sitemap';
		$discription = $sitemapMeta['description'] ?? '';
		$robots = $sitemapMeta['robots'] ?? 'INDEX, FOLLOW';
		$script = $sitemapMeta['script'] ?? '';
	} elseif ($seg1 == "index.php" || $seg1 == "") {
		$class = "home";
		$title = "Orbit Book Publishers | Professional Book Publishing";
		$discription = "Orbit Book Publishers provides professional book publishing, ghostwriting, editing, design, audiobook, and book marketing services worldwide.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"email\": \"info@orbitbookpublishers.com\",       \"sameAs\": [         \"https://www.facebook.com/orbitbookpublishers1/\",         \"https://www.instagram.com/orbitbookpublishers/\",         \"https://www.linkedin.com/company/orbit-book-publishers/\",         \"https://www.trustpilot.com/review/orbitbookpublishers.com\",         \"https://www.reviews.io/company-reviews/store/orbitbookpublishers-com\",         \"https://www.bark.com/en/us/company/orbit-book-publishers/n7Nb99/\"       ],       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"email\": \"info@orbitbookpublishers.com\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebSite\",       \"@id\": \"https://orbitbookpublishers.com/#website\",       \"url\": \"https://orbitbookpublishers.com/\",       \"name\": \"Orbit Book Publishers\",       \"publisher\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"potentialAction\": {         \"@type\": \"SearchAction\",         \"target\": \"https://orbitbookpublishers.com/?s={search_term_string}\",         \"query-input\": \"required name=search_term_string\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/#webpage\",       \"url\": \"https://orbitbookpublishers.com/\",       \"name\": \"Professional Book Publishing & Marketing Services for Authors\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },      {       \"@type\": \"Service\",       \"name\": \"Book Publishing Services\",       \"url\": \"https://orbitbookpublishers.com/book-publishing-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },     {       \"@type\": \"Service\",       \"name\": \"Book Editing Services\",       \"url\": \"https://orbitbookpublishers.com/book-editing-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },     {       \"@type\": \"Service\",       \"name\": \"Book Marketing Services\",       \"url\": \"https://orbitbookpublishers.com/book-marketing-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },     {       \"@type\": \"Service\",       \"name\": \"Book Writing Services\",       \"url\": \"https://orbitbookpublishers.com/book-writing-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },     {       \"@type\": \"Service\",       \"name\": \"Book Cover Services\",       \"url\": \"https://orbitbookpublishers.com/book-cover-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },     {       \"@type\": \"Service\",       \"name\": \"Author Website Services\",       \"url\": \"https://orbitbookpublishers.com/author-website-services\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What services do you offer?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We provide complete publishing solutions including writing, editing, publishing, and marketing. Every step is guided professionally by experienced book publishers.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Are you among the book publishers in the USA?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, we work with authors globally and are recognized among reliable book publishers in the USA, offering worldwide distribution and support.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Do you offer services as a book publisher online?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, as book publishers online, we provide flexible and remote publishing solutions accessible from anywhere.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can I hire a professional book publisher for my project?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, if you're looking for a book publisher for hire, our services are tailored to match your publishing goals.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Why should I hire a professional book publisher?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"When you hire a professional book publisher, you benefit from expert guidance, quality production, and stronger market reach.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-publishing-services") {
		$class = "book-publishing-services";
		$title = "Book Publishing Services in USA | Expert Publishing Solutions";
		$discription = "Orbit Book Publishers offers professional book services in USA including publishing, editing, formatting, and global distribution for authors.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-publishing-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-publishing-services/\",       \"name\": \"Professional Book Publishing Services in USA\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book publishing services in USA including editing, formatting, ISBN registration, and global distribution for authors.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-publishing-services/#service\",       \"name\": \"Book Publishing Services\",       \"description\": \"Complete book publishing services including editing, formatting, cover design, ISBN registration, and worldwide distribution.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"hasOfferCatalog\": {         \"@type\": \"OfferCatalog\",         \"name\": \"Book Publishing Solutions\",         \"itemListElement\": {           \"@type\": \"Offer\",           \"availability\": \"https://schema.org/InStock\"         }       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-publishing-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Publishing Services\",           \"item\": \"https://orbitbookpublishers.com/book-publishing-services/\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-publishing-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What do your book publishing services include?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our book publishing services include editing, formatting, cover design, ISBN registration, and global distribution. We handle the entire publishing process professionally.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What is the difference between self-publishing and traditional publishing?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We offer both self-publishing and traditional publishing solutions. Our expert team helps you choose the right option based on your goals and audience.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How do I hire a professional book publisher at Orbit?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Simply share your manuscript with us. Our professional book publishers evaluate your goals and create a customized publishing plan tailored to your book.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How long do your book publishing services take?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our professional publishing process typically takes 4 to 12 weeks depending on the project scope. We provide updates at every stage.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Which platforms do you distribute books on?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We distribute books on Amazon, Barnes & Noble, Google Books, Apple Books, and other major global platforms.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-marketing-services") {
		$class = "book-marketing-services";
		$title = "Book Marketing Services | Increase Book Sales & Visibility";
		$discription = "Boost your book sales with professional book marketing services including Amazon promotion, branding strategies, digital campaigns, and global distribution.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-marketing-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-marketing-services\",       \"name\": \"Professional Book Marketing Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book marketing services designed to increase visibility, boost sales, and promote books across major global platforms.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-marketing-services/#service\",       \"name\": \"Book Marketing Services\",       \"description\": \"Result-driven book marketing services including promotion, branding, digital campaigns, and global distribution support for authors.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-marketing-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Marketing Services\",           \"item\": \"https://orbitbookpublishers.com/book-marketing-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-marketing-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What are book writing services, and how can they help me?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our professional book writing services help turn your ideas into a polished, publish-ready manuscript. From concept development to final editing, we guide you through every step.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Do you offer book writing and book marketing services together?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, we combine expert book writing services with result-driven book marketing services so your book is well-written and effectively promoted.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can you help me if I don't know how to promote my book after writing?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Absolutely. We offer professional book promotion services to ensure your finished book reaches the right audience and gains strong visibility.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Are your services affordable for new authors?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We provide affordable book marketing services along with flexible book writing solutions, making it accessible for new and experienced authors.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Do you provide ebook writing and ebook marketing services?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, we offer complete ebook writing services along with targeted ebook marketing services to help you reach readers across global digital platforms.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-writing-services") {
		$class = "book-writing-services";
		$title = "Book Writing Services | Hire Professional Book Writers";
		$discription = "Bring your story to life with expert book writing services. Our professional writers craft compelling fiction, non-fiction, and business books with precision.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-writing-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-writing-services\",       \"name\": \"Professional Book Writing Services in USA\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book writing services in USA including fiction, nonfiction, memoirs, business books, and custom manuscript development.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-writing-services/#service\",       \"name\": \"Book Writing Services\",       \"description\": \"Comprehensive book writing services including fiction, nonfiction, memoirs, business books, and custom manuscript development tailored to authors.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-writing-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Writing Services\",           \"item\": \"https://orbitbookpublishers.com/book-writing-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-writing-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What types of book writing services do you offer?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We provide comprehensive book writing services including fiction, nonfiction, memoirs, business books, and custom book report writing services. Every manuscript is polished and market-ready.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can I hire professional book writers for my project?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, we connect you with experienced professional book writers for hire who bring your story to life while maintaining your unique voice and style.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How does your professional book-writing process work?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our process includes idea development, outlining, drafting, revisions, and final delivery of a market-ready manuscript tailored to your goals.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Do you provide book writing services in USA?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes, our book writing services in USA and worldwide support authors at every stage, from aspiring writers to established professionals.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What makes Orbit Book Publishers' book writing service different?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We provide personalized support, unlimited revisions, and access to professional writers to ensure your book is engaging, polished, and ready for its audience.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "author-website-services") {
		$class = "author-website-services";
		$title = "Author Website Services | Professional Websites for Authors";
		$discription = "Build your online presence with custom author website design services that showcase your books, strengthen branding, and connect you with readers worldwide.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/author-website-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/author-website-services\",       \"name\": \"Professional Author Website Design Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Custom author website design services including development, SEO optimization, mailing list integration, and ongoing support for authors.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/author-website-services/#service\",       \"name\": \"Author Website Services\",       \"description\": \"Professional author website design services including custom development, SEO optimization, mailing list integration, book pages, and post-launch support.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/author-website-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Author Website Services\",           \"item\": \"https://orbitbookpublishers.com/author-website-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/author-website-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What is included in your author website design services?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our author website design services include discovery, custom design, development, SEO optimization, mailing list integration, book pages, lead magnet setup, and post-launch support.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How is your custom author website design different from using a template builder?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our custom author website design is built from scratch with unique layouts, branding, and features tailored specifically to help you stand out.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Do I need technical skills to manage my author website after launch?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"No. We provide an easy-to-update backend and hands-on training so you can confidently manage your website without technical expertise.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can your author website designers help with SEO and discoverability?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes. Every website includes built-in SEO best practices such as optimized structure, metadata, fast loading speed, and mobile responsiveness.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Is professional website design for authors suitable for first-time writers?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes. Our professional website design services support debut and established authors by building scalable platforms that grow with their careers.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "audio-book-services") {
		$class = "audio-book-services";
		$title = "Audiobook Production Services | Professional Audio Publishing";
		$discription = "Convert your book into a high-quality audiobook with expert narration, editing, mastering, and distribution across leading audio platforms.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/audio-book-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/audio-book-services\",       \"name\": \"Professional Audiobook Production Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional audiobook production services including narration, recording, editing, mastering, and worldwide distribution to major platforms.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/audio-book-services/#service\",       \"name\": \"Audiobook Production Services\",       \"description\": \"Comprehensive audiobook production services including professional narration, studio recording, audio editing, mastering, and global distribution to leading audiobook platforms.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/audio-book-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Audiobook Services\",           \"item\": \"https://orbitbookpublishers.com/audio-book-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/audio-book-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"Why invest in professional audiobook production?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Quality audio elevates your book's reach and credibility. Our audiobook production company ensures your story is presented with the highest professional standards.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What services are included in audiobook production?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our audiobook production services cover narration, recording, editing, mastering, and platform-ready delivery, everything needed for a polished final product.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Are your services suitable for all genres?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes. We specialize in diverse genres, ensuring each audiobook is crafted to match its unique style and audience preferences.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How long does the production process take?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our team efficiently handles all aspects of audiobook production, typically completing projects within a few weeks, depending on book length.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can you help distribute my audiobook worldwide?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Absolutely. As a trusted audiobook production company, we help authors publish and distribute their audiobooks on global platforms for maximum reach.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-video-services") {
		$class = "book-video-services";
		$title = "Book Trailer & Video Services | Professional Book Promotion";
		$discription = "Promote your book with engaging book trailer and promotional video services designed to increase visibility, reader engagement, and sales conversions.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-video-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-video-services\",       \"name\": \"Professional Book Video & Trailer Production\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book trailer and video production services including scriptwriting, visuals, voiceover, and music for all genres.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-video-services/#service\",       \"name\": \"Book Video Services\",       \"description\": \"Comprehensive book trailer production including concept creation, scriptwriting, visuals, voiceover, music, and unlimited revisions tailored to your book's genre and style.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-video-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Video Services\",           \"item\": \"https://orbitbookpublishers.com/book-video-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-video-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"How does a book trailer help my story?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"A professional book trailer turns your book into a cinematic experience, giving readers a taste of your story before they even open the first page.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What's included in video book trailer production?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Every book trailer video production includes scriptwriting, visuals, voiceover, and music, all tailored to your book's mood and style.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can you create trailers for any type of book?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes! Our video book trailer services adapt to any genre, bringing thrillers, romances, or fantasy stories to life.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can I request changes during the process?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Definitely! Our book trailer service offers unlimited revisions to make sure the trailer matches your vision perfectly.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Are your book trailer services in USA limited to local authors?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Not at all. Our book trailer services in USA reach readers globally, helping your book get noticed everywhere.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-cover-services") {
		$class = "book-cover-services";
		$title = "Book Cover Design Services | Custom Covers That Sell";
		$discription = "Get professionally designed book covers tailored to your genre. Our creative design team delivers visually compelling covers that boost sales.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-cover-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-cover-services\",       \"name\": \"Professional Book Cover Design Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book cover design services including custom concepts, multiple drafts, unlimited revisions, and print & digital-ready files.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-cover-services/#service\",       \"name\": \"Book Cover Design Services\",       \"description\": \"Comprehensive book cover design including custom concepts, multiple drafts, unlimited revisions, and optimized covers for both print and digital formats.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-cover-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Cover Services\",           \"item\": \"https://orbitbookpublishers.com/book-cover-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-cover-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"Why should I hire a book cover designer?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"A skilled book cover designer can turn your ideas into a cover that grabs attention and tells your story visually, something most readers notice first!\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Can I see multiple designs before choosing?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Yes! Our book cover design services provide multiple drafts so you can design a book cover you truly love.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What if I need revisions?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"No problem! We offer unlimited revisions to make sure your book cover design perfectly matches your vision.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How do I start if I want to design a book cover?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Simply share your ideas and goals with us. Our experts guide you step by step on how to design a book cover that connects with readers.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Are your designs suitable for both print and digital?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Absolutely! Every cover from our book cover design services is optimized for both physical books and eBooks.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-illustration-services") {
		$class = "book-illustration-services";
		$title = "Book Illustration Services | Professional Custom Illustrations";
		$discription = "Enhance your book with professional custom illustrations for children’s books, novels, and graphic content designed to captivate readers.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-illustration-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-illustration-services\",       \"name\": \"Professional Book Illustration Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book illustration services including character design, storyboarding, custom artwork for authors, and illustrated book publishing support.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-illustration-services/#service\",       \"name\": \"Book Illustration Services\",       \"description\": \"Comprehensive book illustration services covering children's book illustrations, character and storyboard design, custom artwork for authors, unlimited revisions, and publishing-ready files for print and digital formats.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-illustration-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Illustration Services\",           \"item\": \"https://orbitbookpublishers.com/book-illustration-services\"         }       ]     },      {       \"@type\": \"FAQPage\",       \"@id\": \"https://orbitbookpublishers.com/book-illustration-services/#faq\",       \"mainEntity\": [         {           \"@type\": \"Question\",           \"name\": \"What types of books do you create children's book illustrations for?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"We create children's book illustrations for a wide range of books, including picture books, graphic novels, educational textbooks, and academic resources. Whether you're self-publishing or producing large print runs, our services are tailored to suit your genre, tone, and target audience.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"How does character and storyboard design fit into the illustration process?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Character & Storyboard Design is a core part of our process. After our initial Creative Discovery session, our illustrators develop sketches and storyboard concepts for your review and approval before full illustration begins, ensuring the creative direction aligns perfectly with your story from the very start.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What makes your Custom Artwork for Authors different from other services?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our Custom Artwork for Authors is built entirely around your unique manuscript, characters, and vision. We collaborate closely with you at every stage, ensuring the artwork authentically reflects your narrative tone and resonates deeply with your target readership rather than offering a one-size-fits-all solution.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"What does your illustrated book publishing support include?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Our Illustrated Book Publishing Support covers everything from initial concept sketches to final print and digital-ready files. We also offer unlimited revisions and ongoing support, so you can confidently bring your book to market without any unnecessary stress or hassle.\"           }         },         {           \"@type\": \"Question\",           \"name\": \"Why is creative visual storytelling important for a children's book?\",           \"acceptedAnswer\": {             \"@type\": \"Answer\",             \"text\": \"Creative visual storytelling is what transforms a good story into a truly memorable one. Illustrations don't just decorate pages; they translate emotions, bring characters to life, and create a visual experience that young readers feel and remember long after the book is closed.\"           }         }       ]     }    ] }</script>";
	} elseif ($uri_segments[1] == "terms-conditions") {
		$class = "terms-conditions";
		$title = "Terms & Conditions | Orbit Book Publishers";
		$discription = "Review the official terms and conditions of Orbit Book Publishers outlining service agreements, policies, and user responsibilities.";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	} elseif ($uri_segments[1] == "privacy-policy") {
		$class = "privacy-policy";
		$title = "Privacy Policy | Orbit Book Publishers";
		$discription = "Read the privacy policy of Orbit Book Publishers to understand how we collect, use, and protect your personal information.";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	} elseif ($uri_segments[1] == "about") {
		$class = "about";
		$title = "About Orbit Book Publishers | Trusted Publishing Experts";
		$discription = "Learn about Orbit Book Publishers, our mission, experienced team, and commitment to delivering professional publishing solutions for authors.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"email\": \"info@orbitbookpublishers.com\",       \"sameAs\": [         \"https://www.facebook.com/orbitbookpublishers1/\",         \"https://www.instagram.com/orbitbookpublishers/\",         \"https://www.linkedin.com/company/orbit-book-publishers/\",         \"https://www.trustpilot.com/review/orbitbookpublishers.com\",         \"https://www.reviews.io/company-reviews/store/orbitbookpublishers-com\",         \"https://www.bark.com/en/us/company/orbit-book-publishers/n7Nb99/\"       ],       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"AboutPage\",       \"@id\": \"https://orbitbookpublishers.com/about#aboutpage\",       \"url\": \"https://orbitbookpublishers.com/about\",       \"name\": \"About Orbit Book Publishers – Professional Book Publishing Services\",       \"description\": \"Learn about Orbit Book Publishers, a professional book publishing company offering services in writing, editing, publishing, and marketing. Our mission is to help authors bring their stories to life with expert guidance and global reach.\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"mainEntity\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     }    ] }</script>";
	} elseif ($uri_segments[1] == "contact") {
		$class = "contact";
		$title = "Contact Orbit Book Publishers | Start Your Publishing Journey";
		$discription = "Contact Orbit Book Publishers to discuss book publishing, ghostwriting, marketing, or editing services with our expert team.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"email\": \"info@orbitbookpublishers.com\",       \"sameAs\": [         \"https://www.facebook.com/orbitbookpublishers1/\",         \"https://www.instagram.com/orbitbookpublishers/\",         \"https://www.linkedin.com/company/orbit-book-publishers/\",         \"https://www.trustpilot.com/review/orbitbookpublishers.com\",         \"https://www.reviews.io/company-reviews/store/orbitbookpublishers-com\",         \"https://www.bark.com/en/us/company/orbit-book-publishers/n7Nb99/\"       ],       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"ContactPage\",       \"@id\": \"https://orbitbookpublishers.com/contact#contactpage\",       \"url\": \"https://orbitbookpublishers.com/contact\",       \"name\": \"Contact Orbit Book Publishers – Get in Touch\",       \"description\": \"Reach out to Orbit Book Publishers for inquiries, publishing services, or support. Our team is ready to help authors bring their books to life.\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"mainEntity\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       }     }    ] }</script>";
	} elseif ($uri_segments[1] == "book-editing-services") {
		$class = "book-editing-services";
		$title = "Professional Book Editing Services in USA";
		$discription = "Refine your manuscript with expert book editing services in USA. We offer developmental editing, proofreading, and manuscript polishing for authors.";
		$robots = "INDEX, FOLLOW";
		$script = "<script type=\"application/ld+json\">{   \"@context\": \"https://schema.org\",   \"@graph\": [      {       \"@type\": \"Organization\",       \"@id\": \"https://orbitbookpublishers.com/#organization\",       \"name\": \"Orbit Book Publishers\",       \"url\": \"https://orbitbookpublishers.com/\",       \"logo\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"contactPoint\": {         \"@type\": \"ContactPoint\",         \"telephone\": \"+1-754-225-2490\",         \"contactType\": \"customer service\",         \"areaServed\": \"US\",         \"availableLanguage\": \"English\"       }     },      {       \"@type\": \"LocalBusiness\",       \"@id\": \"https://orbitbookpublishers.com/#localbusiness\",       \"name\": \"Orbit Book Publishers\",       \"image\": \"https://orbitbookpublishers.com/assets/img/logo.png\",       \"url\": \"https://orbitbookpublishers.com/\",       \"telephone\": \"+1-754-225-2490\",       \"address\": {         \"@type\": \"PostalAddress\",         \"streetAddress\": \"800 Fairway Dr Ste 120\",         \"addressLocality\": \"Deerfield Beach\",         \"addressRegion\": \"FL\",         \"postalCode\": \"33441\",         \"addressCountry\": \"US\"       },       \"aggregateRating\": {         \"@type\": \"AggregateRating\",         \"ratingValue\": \"4.7\",         \"reviewCount\": \"62\"       }     },      {       \"@type\": \"WebPage\",       \"@id\": \"https://orbitbookpublishers.com/book-editing-services/#webpage\",       \"url\": \"https://orbitbookpublishers.com/book-editing-services\",       \"name\": \"Professional Book Editing Services\",       \"isPartOf\": {         \"@id\": \"https://orbitbookpublishers.com/#website\"       },       \"about\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"description\": \"Professional book editing services including developmental editing, copyediting, proofreading, and manuscript evaluation for all genres.\"     },      {       \"@type\": \"Service\",       \"@id\": \"https://orbitbookpublishers.com/book-editing-services/#service\",       \"name\": \"Book Editing Services\",       \"description\": \"Comprehensive book editing services to enhance your manuscript, including developmental editing, copyediting, proofreading, and detailed feedback for all book genres.\",       \"provider\": {         \"@id\": \"https://orbitbookpublishers.com/#organization\"       },       \"areaServed\": {         \"@type\": \"Country\",         \"name\": \"United States\"       },       \"offers\": {         \"@type\": \"Offer\",         \"availability\": \"https://schema.org/InStock\"       }     },      {       \"@type\": \"BreadcrumbList\",       \"@id\": \"https://orbitbookpublishers.com/book-editing-services/#breadcrumb\",       \"itemListElement\": [         {           \"@type\": \"ListItem\",           \"position\": 1,           \"name\": \"Home\",           \"item\": \"https://orbitbookpublishers.com/\"         },         {           \"@type\": \"ListItem\",           \"position\": 2,           \"name\": \"Book Editing Services\",           \"item\": \"https://orbitbookpublishers.com/book-editing-services\"         }       ]     }    ] }</script>";
	} elseif ($seg1 == "privacy-policy") {
		$class = "privacy-policy";
		$title = "Privacy Policy | Orbit Book Publishers ";
		$discription = "Read the privacy policy of Orbit Book Publishers and read about how we protect your data and the precautions we take to process it.";
		$robots = "NOINDEX , NOFOLLOW";
		$script = "";
	} elseif ($seg1 == "terms-conditions") {
		$class = "terms-conditions";
		$title = "Terms & Conditions of Orbit Book Publishers";
		$discription = "Read Orbit Book Publishers’ terms and conditions and get transparent guidelines about our terms.";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	} elseif ($seg1 == "404") {
		$class = "404";
		$title = "404 | Oops.. Page Not Found | Orbit Book Publishers";
		$discription = "404 - This page does not exist on Orbit Book Publishers and we’re sorry for the inconvenience.";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	} elseif ($seg1 == "thankyou") {
		$class = "thankyou";
		$title = "Thank You for Contacting to Orbit Book Publishers";
		$discription = "Thank you for reaching out to Orbit Book Publishers. One of our representatives will contact you soon!";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	} else {
		$class = "random";
		$title = "Orbit Book Publishers | Professional Book Publishing";
		$discription = "Orbit Book Publishers provides professional book publishing, ghostwriting, editing, design, audiobook, and book marketing services worldwide.";
		$robots = "NOINDEX, NOFOLLOW";
		$script = "";
	}

	$canonical_url = orbit_seo_current_canonical_url();
	$og_image = (string) $logo;
	if ($og_image !== '' && ! preg_match('#^https?://#i', $og_image)) {
		$og_image = rtrim(orbit_seo_absolute_url(''), '/') . '/' . ltrim($og_image, '/');
	}
	if ($og_image === '') {
		$og_image = rtrim(orbit_seo_absolute_url(''), '/') . '/assets/img/logo.png';
	}

	$service_schema_json = '';
	if (! empty($orbit_service_payload['service'])) {
		$svc = $orbit_service_payload['service'];
		$manual_ld = '';
		$content = $svc['content'] ?? null;
		if (is_array($content)) {
			$raw = $content['seo']['json_ld'] ?? '';
			if (is_string($raw) && trim($raw) !== '') {
				$decoded = json_decode(trim($raw), true);
				if (json_last_error() === JSON_ERROR_NONE && $decoded !== null) {
					$manual_ld = json_encode(
						$decoded,
						JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
					);
					if ($manual_ld === false) {
						$manual_ld = '';
					}
				}
			}
		}
		if ($manual_ld !== '') {
			$service_schema_json = $manual_ld;
		} else {
			$site_base = rtrim((string) $url, '/');
			$org_id = $site_base . '#organization';
			$graph = [];
			$graph[] = [
				'@type' => 'Organization',
				'@id' => $org_id,
				'name' => $bname,
				'url' => $site_base,
				'logo' => ['@type' => 'ImageObject', 'url' => $logo],
				'telephone' => $no,
				'address' => [
					'@type' => 'PostalAddress',
					'streetAddress' => $add,
				],
			];
			$graph[] = [
				'@type' => 'WebSite',
				'@id' => $site_base . '#website',
				'url' => $site_base,
				'name' => $bname,
				'publisher' => ['@id' => $org_id],
			];
			$graph[] = [
				'@type' => 'Service',
				'@id' => $canonical_url . '#service',
				'name' => $svc['title'] ?? 'Service',
				'description' => $discription !== '' ? $discription : ($svc['meta_description'] ?? ''),
				'url' => $canonical_url,
				'provider' => ['@id' => $org_id],
			];
			$trail = $svc['breadcrumb'] ?? [];
			if (is_array($trail) && $trail !== []) {
				$items = [];
				$acc = [];
				$pos = 1;
				foreach ($trail as $cr) {
					if (! is_array($cr)) {
						continue;
					}
					$slug = (string) ($cr['slug'] ?? '');
					if ($slug === '') {
						continue;
					}
					$acc[] = $slug;
					$items[] = [
						'@type' => 'ListItem',
						'position' => $pos++,
						'name' => (string) ($cr['title'] ?? ''),
						'item' => orbit_seo_absolute_url(implode('/', $acc)),
					];
				}
				if ($items !== []) {
					$graph[] = [
						'@type' => 'BreadcrumbList',
						'@id' => $canonical_url . '#breadcrumb',
						'itemListElement' => $items,
					];
				}
			}
			$service_schema_json = json_encode(
				['@context' => 'https://schema.org', '@graph' => $graph],
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
			);
			if ($service_schema_json === false) {
				$service_schema_json = '';
			}
		}
	} elseif (! empty($orbit_blog_data)) {
		$raw = $orbit_blog_data['json_ld'] ?? '';
		if (is_string($raw) && trim($raw) !== '') {
			$decoded = json_decode(trim($raw), true);
			if (json_last_error() === JSON_ERROR_NONE && $decoded !== null) {
				$service_schema_json = json_encode(
					$decoded,
					JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
				);
				if ($service_schema_json === false) {
					$service_schema_json = '';
				}
			}
		}

		// If no manual schema was provided, auto-generate default BlogPosting schema
		if ($service_schema_json === '') {
			$site_base = rtrim((string) $url, '/');
			$org_id = $site_base . '#organization';
			$graph = [];
			
			$graph[] = [
				'@type' => 'Organization',
				'@id' => $org_id,
				'name' => $bname,
				'url' => $site_base,
				'logo' => ['@type' => 'ImageObject', 'url' => $logo],
				'telephone' => $no,
				'address' => [
					'@type' => 'PostalAddress',
					'streetAddress' => $add,
				],
			];
			
			$graph[] = [
				'@type' => 'WebSite',
				'@id' => $site_base . '#website',
				'url' => $site_base,
				'name' => $bname,
				'publisher' => ['@id' => $org_id],
			];
			
			$blogPost = [
				'@type' => 'BlogPosting',
				'@id' => $canonical_url . '#blogposting',
				'headline' => $orbit_blog_data['title'] ?? 'Blog',
				'description' => $discription !== '' ? $discription : ($orbit_blog_data['short_description'] ?? ''),
				'url' => $canonical_url,
				'publisher' => ['@id' => $org_id],
				'author' => [
				    '@type' => 'Person',
				    'name' => $orbit_blog_data['author'] ?? ($orbit_blog_data['user']['name'] ?? 'Admin')
				],
				'datePublished' => $orbit_blog_data['created_at'] ?? '',
				'dateModified' => $orbit_blog_data['updated_at'] ?? ''
			];
			if (!empty($orbit_blog_data['featured_image'])) {
			    $blogPost['image'] = $orbit_blog_data['featured_image'];
			}
			$graph[] = $blogPost;
			
			$items = [];
			$items[] = [
				'@type' => 'ListItem',
				'position' => 1,
				'name' => 'Home',
				'item' => $site_base . '/'
			];
			$items[] = [
				'@type' => 'ListItem',
				'position' => 2,
				'name' => 'Blogs',
				'item' => $site_base . '/blogs'
			];
			$items[] = [
				'@type' => 'ListItem',
				'position' => 3,
				'name' => $orbit_blog_data['title'] ?? 'Blog',
				'item' => $canonical_url
			];
			
			$graph[] = [
				'@type' => 'BreadcrumbList',
				'@id' => $canonical_url . '#breadcrumb',
				'itemListElement' => $items,
			];
			
			$service_schema_json = json_encode(
				['@context' => 'https://schema.org', '@graph' => $graph],
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
			);
			if ($service_schema_json === false) {
				$service_schema_json = '';
			}
		}
	}
	?>

	<title><?php echo htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?></title>
	<meta name="description" content="<?php echo htmlspecialchars((string) $discription, ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="robots" content="<?php echo htmlspecialchars((string) $robots, ENT_QUOTES, 'UTF-8'); ?>" />
	<?php echo $script ?>
	<?php if ($service_schema_json !== '') { ?>
		<script type="application/ld+json">
			<?php echo $service_schema_json; ?>
		</script>
	<?php } ?>
	<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
	<!-- Open Graph (Facebook/LinkedIn) -->
	<meta property="og:type" content="website">
	<meta property="og:title" content="<?php echo htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?>">
	<meta property="og:description" content="<?php echo htmlspecialchars((string) $discription, ENT_QUOTES, 'UTF-8'); ?>">
	<meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
	<meta property="og:site_name" content="<?php echo htmlspecialchars((string) $bname, ENT_QUOTES, 'UTF-8'); ?>">
	<meta property="og:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="twitter:description" content="<?php echo htmlspecialchars((string) $discription, ENT_QUOTES, 'UTF-8'); ?>">
	<meta name="twitter:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>">

	<link rel="icon" type="image/png" href="<?php echo $url ?>assets/favicon-96x96.png" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="<?php echo $url ?>assets/favicon.svg" />
	<link rel="shortcut icon" href="<?php echo $url ?>assets/favicon.ico" />
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo $url ?>assets/apple-touch-icon.png" />
	<meta name="apple-mobile-web-app-title" content="Orbit Book Publishers" />
	<link rel="manifest" href="<?php echo $url ?>assets/site.webmanifest" />

	<link rel="preload" as="font" type="font/woff2" href="assets/css/fonts/HTx3L3I-JCGChYJ8VI-L6OO_au7B6xHT2g.woff2" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/woff2" href="assets/css/fonts/HTxwL3I-JCGChYJ8VI-L6OO_au7B46r2z3bWuQ.woff2" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/woff2" href="assets/css/fonts/iJWEBXyIfDnIV7nEnX661A.woff2" crossorigin="anonymous" media="all" />

	<link rel="preload" as="font" type="font/woff" href="assets/css/fonts/slick.woff" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/ttf" href="assets/css/fonts/slick.ttf" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/eot" href="assets/css/fonts/slick.eot" crossorigin="anonymous" media="all" />

	<link rel="preload" as="font" type="font/eot" href="assets/css/fonts/icomoon.eot" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/ttf" href="assets/css/fonts/icomoon.ttf" crossorigin="anonymous" media="all" />
	<link rel="preload" as="font" type="font/woff" href="assets/css/fonts/icomoon.woff" crossorigin="anonymous" media="all" />

	<link rel="preconnect" href="https://cdn.jsdelivr.net">
	<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
	<!--<link rel="stylesheet" rel="preload" as="style" type="text/css" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.min.css" />-->
	<!--<link rel="stylesheet" rel="preload" as="style" type="text/css" href="assets/css/vendor.css?<?php echo $date ?>" crossorigin="anonymous" media="all" />-->
	<!--<link rel="stylesheet" rel="preload" as="style" type="text/css" href="assets/css/style.css?<?php echo $date ?>" crossorigin="anonymous" media="all" />-->
	<link rel="stylesheet" as="style" type="text/css" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.min.css" />
	<link rel="stylesheet" as="style" type="text/css" href="assets/css/vendor.css?<?php echo $date ?>" crossorigin="anonymous" media="all" />
	<link rel="stylesheet" as="style" type="text/css" href="assets/css/style.css?<?php echo $date ?>" crossorigin="anonymous" media="all" />


	<link rel="preload" fetchpriority="high" as="image" href="assets/img/logo.webp" type="image/webp">
	<link rel="preload" fetchpriority="high" as="image" href="assets/img/new-banner-2.webp" type="image/webp">
	<link rel="preload" fetchpriority="high" as="image" href="assets/img/feature/feature-1.webp" type="image/webp">
	<link rel="preload" fetchpriority="high" as="image" href="assets/img/feature/feature-2.webp" type="image/webp">
	<link rel="preload" fetchpriority="high" as="image" href="assets/img/feature/feature-3.webp" type="image/webp">
	<link rel="preload" fetchpriority="high" href="assets/js/jquery-3.7.1.min.js" as="script">

	<link rel="preload" fetchpriority="high" href="assets/js/plugin.js" as="script">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    
	<!-- Google Tag Manager for SEO -->
	<script>
		(function(w, d, s, l, i) {
			w[l] = w[l] || [];
			w[l].push({
				'gtm.start': new Date().getTime(),
				event: 'gtm.js'
			});
			var f = d.getElementsByTagName(s)[0],
				j = d.createElement(s),
				dl = l != 'dataLayer' ? '&l=' + l : '';
			j.async = true;
			j.src =
				'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
			f.parentNode.insertBefore(j, f);
		})(window, document, 'script', 'dataLayer', 'GTM-TMST5CXW');
	</script>
	<!-- End Google Tag Manager for SEO-->
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-JS4PJ3EKLJ"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());

		gtag('config', 'G-JS4PJ3EKLJ');
	</script>

</head>

<body class="<?php echo $class ?>">
	<script type="text/javascript" src="assets/js/jquery-3.7.1.min.js"></script>

	<!-- Google Tag Manager (noscript) for SEO-->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TMST5CXW"
			height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) for SEO-->
