<?php
// Admin header/footer helpers (same structure as tadtools: Xmf admin navigation + stylesheet)

require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
require_once dirname(__DIR__) . '/include/functions.inc.php';

xoops_loadLanguage('modinfo', $xoopsModule->getVar('dirname'));
xoops_loadLanguage('admin', $xoopsModule->getVar('dirname'));

function tinyd_cp_header($menu = '')
{
    global $xoTheme;

    xoops_cp_header();

    // Bootstrap 5：後台佈景已內建時不重複載入，否則改用 tadtools 內建檔案（不再從外部 CDN 載入）
    $bootstrap_css = tinyd_bootstrap5_css_url();
    if ('' !== $bootstrap_css && !tinyd_admin_theme_has_bootstrap5()) {
        $xoTheme->addStylesheet($bootstrap_css);
    }

    echo "<style>
	.CPbigTitle { display: none; }
	.tinyd-admin table.outer { width: 100%; margin-bottom: 1rem; border-collapse: collapse; border: 1px solid #dee2e6; }
	.tinyd-admin table.outer th { background: #f8f9fa; padding: .5rem .75rem; border: 1px solid #dee2e6; }
	.tinyd-admin table.outer td { padding: .5rem .75rem; border: 1px solid #dee2e6; vertical-align: middle; }
	.tinyd-admin table.outer td.head { background: #f8f9fa; font-weight: 600; width: 25%; }
	.tinyd-admin input[type=text], .tinyd-admin input[type=file], .tinyd-admin input[type=password], .tinyd-admin select, .tinyd-admin textarea { display: inline-block; max-width: 100%; padding: .375rem .75rem; border: 1px solid #ced4da; border-radius: .375rem; }
	.tinyd-admin { --mod-primary: #0a3d91; --mod-primary-hover: #08306f; --mod-muted: #4d4d4d; --mod-danger: #8b0000; }
	.tinyd-admin input[type=submit], .tinyd-admin input[type=button], .tinyd-admin input[type=reset], .tinyd-admin button { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; min-width: 44px; padding: .375rem .75rem; color: #fff; background: var(--mod-primary); border: 1px solid var(--mod-primary); border-radius: .375rem; cursor: pointer; }
	.tinyd-admin .btn { display: inline-flex; align-items: center; justify-content: center; gap: .375rem; min-height: 44px; min-width: 44px; line-height: 1.25; }
	.tinyd-admin .btn-primary { --bs-btn-bg: var(--mod-primary); --bs-btn-border-color: var(--mod-primary); --bs-btn-hover-bg: var(--mod-primary-hover); --bs-btn-hover-border-color: var(--mod-primary-hover); --bs-btn-active-bg: var(--mod-primary-hover); --bs-btn-active-border-color: var(--mod-primary-hover); --bs-btn-disabled-bg: var(--mod-primary); --bs-btn-disabled-border-color: var(--mod-primary); color: #fff !important; }
	.tinyd-admin .btn-outline-primary { --bs-btn-color: var(--mod-primary); --bs-btn-border-color: var(--mod-primary); --bs-btn-hover-bg: var(--mod-primary); --bs-btn-hover-border-color: var(--mod-primary); --bs-btn-hover-color: #fff; --bs-btn-active-bg: var(--mod-primary-hover); --bs-btn-disabled-color: var(--mod-primary); --bs-btn-disabled-border-color: var(--mod-primary); background: #fff; }
	.tinyd-admin .btn-outline-secondary { --bs-btn-color: var(--mod-muted); --bs-btn-border-color: var(--mod-muted); --bs-btn-hover-bg: var(--mod-muted); --bs-btn-hover-border-color: var(--mod-muted); --bs-btn-hover-color: #fff; background: #fff; }
	.tinyd-admin .btn-outline-danger { --bs-btn-color: var(--mod-danger); --bs-btn-border-color: var(--mod-danger); --bs-btn-hover-bg: var(--mod-danger); --bs-btn-hover-border-color: var(--mod-danger); --bs-btn-hover-color: #fff; background: #fff; }
	.tinyd-admin a:not(.btn) { color: var(--mod-primary); }
	.tinyd-admin a.text-danger { color: var(--mod-danger) !important; }
	.tinyd-admin .text-muted, .tinyd-admin .form-text { color: var(--mod-muted) !important; }
	.tinyd-admin :focus-visible { outline: 3px solid #000; outline-offset: 2px; }
	.tinyd-admin input[type=reset] { color: #212529; background: #e9ecef; border-color: var(--mod-muted); }
	.tinyd-admin input[type=submit]:disabled { opacity: .65; cursor: not-allowed; }
</style>\n";

    $adminObject = \Xmf\Module\Admin::getInstance();
    $adminObject->displayNavigation($menu);

    echo "<div class='tinyd-admin container-fluid'>\n";
}

function tinyd_cp_footer()
{
    echo "</div>\n";
    xoops_cp_footer();
}
