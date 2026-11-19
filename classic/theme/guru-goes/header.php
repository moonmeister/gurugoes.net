<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width">
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url(get_theme_file_uri('assets/favicon.svg')); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php $nav = guru_nav_items(); ?>
<div class="grid auto-cols-auto grid-cols-1">
	<header class="z-10 col-start-1 col-end-2 row-start-1 row-end-2 p-4">
		<div class="mx-auto max-w-7xl px-4 sm:px-6">
			<nav class="relative flex items-center justify-between sm:h-10 md:justify-center" aria-label="Global">
				<div class="flex flex-1 items-center md:absolute md:inset-y-0 md:left-0">
					<div class="flex w-full items-center justify-between md:w-auto">
						<div class="-mr-2 flex items-center md:hidden">
							<button type="button" id="main-menu" aria-haspopup="true" class="inline-flex items-center justify-center rounded-md bg-gray-50 p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:ring-2 focus:ring-indigo-500 focus:outline-hidden focus:ring-inset">
								<span class="sr-only">Open main menu</span>
								<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
							</button>
						</div>
					</div>
				</div>
				<div class="hidden md:flex md:space-x-10">
					<?php foreach ($nav as $item) : if ($item['current']) continue; ?>
						<a class="button" role="menuitem" href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['name']); ?></a>
					<?php endforeach; ?>
				</div>
			</nav>
		</div>
		<div id="mobile-menu" data-closed="true" class="absolute inset-x-0 top-0 origin-top-right p-2 transition data-[closed=true]:hidden md:hidden">
			<div class="overflow-hidden rounded-lg bg-white shadow-md ring-1 ring-black/5">
				<div class="flex items-center justify-between px-5 pt-4">
					<button id="close-menu" type="button" class="inline-flex items-center justify-center rounded-md bg-white p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:ring-2 focus:ring-indigo-500 focus:outline-hidden focus:ring-inset">
						<span class="sr-only">Close menu</span>
						<svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
					</button>
				</div>
				<div role="menu" aria-orientation="vertical">
					<?php foreach ($nav as $item) : if ($item['current']) continue; ?>
						<div class="px-2 pt-2 pb-3" role="none">
							<a class="button block px-3 py-2 hover:bg-gray-50" role="menuitem" href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['name']); ?></a>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</header>
	<div class="col-start-1 col-end-2 row-start-1 row-end-3">
		<div class="relative overflow-hidden bg-green-100">
			<div class="relative pt-6 pb-16 sm:pb-24">
				<main class="mx-auto mt-16 max-w-7xl px-4 sm:mt-24">
