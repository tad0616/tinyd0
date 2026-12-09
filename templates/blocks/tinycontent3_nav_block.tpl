<div id="mainmenu" class="tinyd-nav-block list-group list-group-flush">
<{foreach item=link from=$block.links}>
	<a class="menuMain list-group-item list-group-item-action" href="<{$block.mod_url}>/<{$link.href}>"><{$link.title}><{* <{$link.date|ryus_date:"new"}> *}></a>
<{/foreach}>
</div>
