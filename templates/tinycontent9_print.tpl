<!DOCTYPE html>
<html lang="<{$langcode|default:'en'}>">
<head>
	<meta charset="<{$charset|default:'UTF-8'}>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<title><{$title}> - <{$sitename}></title>
	<meta name="GENERATOR" content="TinyContent-Duplicatable with XOOPS" />
	<{if $bootstrap_css|default:''}><link rel="stylesheet" href="<{$bootstrap_css}>" /><{/if}>
	<style>
		.tinyd-print {
			--mod-primary: #0a3d91;
			--mod-primary-hover: #08306f;
			--mod-panel-bg: #f8f9fa;
			--mod-border: #e5e7eb;
			--mod-muted: #4d4d4d;
			background-color: #fff;
			color: #1f2937;
		}
		.tinyd-print a { color: var(--mod-primary); }
		.tinyd-print .tinyd-muted { color: var(--mod-muted); }
		.tinyd-print .tinyd-print-toolbar {
			display: flex;
			justify-content: flex-end;
			padding: 0.75rem 1rem;
			margin-bottom: 1.5rem;
			background-color: var(--mod-panel-bg);
			border-radius: 0.5rem;
		}
		.tinyd-print .tinyd-print-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 0.375rem;
			min-height: 44px;
			min-width: 44px;
			padding: 0.375rem 1.25rem;
			color: #fff;
			background: var(--mod-primary);
			border: 1px solid var(--mod-primary);
			border-radius: 0.375rem;
			font-weight: 500;
			cursor: pointer;
		}
		.tinyd-print .tinyd-print-btn:hover,
		.tinyd-print .tinyd-print-btn:focus {
			background: var(--mod-primary-hover);
			border-color: var(--mod-primary-hover);
		}
		.tinyd-print .tinyd-print-btn:focus-visible {
			outline: 3px solid #000;
			outline-offset: 2px;
		}
		.tinyd-print .tinyd-print-header {
			text-align: center;
			margin-bottom: 2rem;
			padding-bottom: 1.25rem;
			border-bottom: 1px solid var(--mod-border);
		}
		.tinyd-print .tinyd-print-body {
			line-height: 1.75;
			margin-bottom: 2rem;
		}
		.tinyd-print .tinyd-print-body img {
			max-width: 100%;
			height: auto;
			border-radius: 0.375rem;
		}
		.tinyd-print .tinyd-print-footer {
			padding: 1rem 1.25rem;
			background-color: var(--mod-panel-bg);
			border-radius: 0.5rem;
			font-size: 0.875rem;
			line-height: 1.6;
		}
		@media print {
			.container { max-width: 100% !important; margin: 0 !important; }
			.tinyd-print .tinyd-print-footer { background: transparent; border-top: 1px solid #ccc; border-radius: 0; padding: 0.75rem 0 0; }
			a { text-decoration: none; }
		}
	</style>
</head>
<body class="tinyd-print">
	<main class="container my-4" style="max-width: 860px;">
		<div class="d-print-none tinyd-print-toolbar">
			<button type="button" class="tinyd-print-btn" onclick="window.print();"><{$lang_print|default:'Print'}></button>
		</div>
		<header class="tinyd-print-header">
			<img src="<{$xoops_url}>/images/logo.gif" class="img-fluid mb-3" alt="<{$sitename}>" />
			<h1 class="h3 fw-bold mb-0"><{$title}></h1>
		</header>

		<div class="tinyd-print-body"><{$content}></div>

		<footer class="tinyd-print-footer tinyd-muted">
			<div><{$lang_comesfrom}> <a href="<{$site_url}>/"><{$site_url}></a></div>
			<div><{$lang_contentfrom}> <a href="<{$content_url}>"><{$content_url}></a></div>
		</footer>
	</main>
</body>
</html>
