<{* Bootstrap 5 layout (soft-editorial). Requires Bootstrap 5 CSS to be loaded by the theme. *}>
<{* Last Modified: <{$last_modified|date_format:"%Y-%m-%d"}> *}>

<div class="tinyd-frontend">
	<article class="tinycontent-article">
		<header class="tinycontent-header">
			<h1 class="h3 tinycontent-title"><{$tinyd_title}></h1>
		</header>

		<div class="tinycontent-body clearfix">
			<{$content}>
		</div>
	</article>

	<{if $is_display_pagenav }>
	<nav class="tinycontent-pagenav d-print-none" aria-label="<{$lang_pagenav|default:''}>">
		<div class="row align-items-start g-3">
			<div class="col-12 col-md-4 text-start">
			<{if $prev_link }>
				<a class="btn btn-outline-primary btn-sm" href="<{$vmod_url}>/<{$prev_link}>" accesskey="P">&laquo; <{$lang_prevpage}></a>
				<div class="tinycontent-navtitle"><{$prev_title}></div>
			<{/if}>
			</div>
			<div class="col-12 col-md-4 text-start text-md-center">
				<a class="btn btn-outline-secondary btn-sm" href="<{$vmod_url}>/<{$top_link}>" accesskey="H"><{$lang_topofcontents}></a>
			</div>
			<div class="col-12 col-md-4 text-start text-md-end">
			<{if $next_link }>
				<a class="btn btn-outline-primary btn-sm" href="<{$vmod_url}>/<{$next_link}>" accesskey="N"><{$lang_nextpage}> &raquo;</a>
				<div class="tinycontent-navtitle"><{$next_title}></div>
			<{/if}>
			</div>
		</div>
	</nav>
	<{/if}>
</div>
