<!DOCTYPE html>
<html lang="<{$langcode|default:'en'}>">
<head>
	<meta charset="<{$charset|default:'UTF-8'}>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><{$title}> - <{$sitename}></title>
	<meta name="GENERATOR" content="TinyContent-Duplicatable with XOOPS" />
	<{if $bootstrap_css|default:''}><link rel="stylesheet" href="<{$bootstrap_css}>" /><{/if}>
	<style>
		.tinyd-print a { color: #0a3d91; }
		.tinyd-print .tinyd-muted { color: #4d4d4d; }
		.tinyd-print .tinyd-print-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; min-width: 44px; padding: .375rem 1rem; color: #fff; background: #0a3d91; border: 1px solid #0a3d91; border-radius: .375rem; }
		.tinyd-print .tinyd-print-btn:hover, .tinyd-print .tinyd-print-btn:focus { background: #08306f; border-color: #08306f; }
		.tinyd-print .tinyd-print-btn:focus-visible { outline: 3px solid #000; outline-offset: 2px; }
		@media print { .container { max-width: 100%; } a { text-decoration: none; } }
	</style>
</head>
<body class="tinyd-print">
	<main class="container my-4" style="max-width: 900px;">
		<div class="d-print-none text-end mb-3">
			<button type="button" class="tinyd-print-btn" onclick="window.print();"><{$lang_print|default:'Print'}></button>
		</div>
		<header class="text-center mb-4 pb-3 border-bottom">
			<img src="<{$xoops_url}>/images/logo.gif" class="img-fluid mb-2" alt="<{$sitename}>" />
			<h1 class="h3"><{$title}></h1>
		</header>

		<div class="mb-4"><{$content}></div>

		<footer class="border-top pt-3 small tinyd-muted">
			<div><{$lang_comesfrom}> <a href="<{$site_url}>/"><{$site_url}></a></div>
			<div><{$lang_contentfrom}> <a href="<{$content_url}>"><{$content_url}></a></div>
		</footer>
	</main>
</body>
</html>
