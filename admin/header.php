<?php
// Admin header/footer helpers (same structure as tadtools: Xmf admin navigation + stylesheet)

require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
require_once dirname(__DIR__) . '/include/functions.inc.php';

xoops_loadLanguage('modinfo', $xoopsModule->getVar('dirname'));
xoops_loadLanguage('admin', $xoopsModule->getVar('dirname'));

function tinyd_cp_header($menu = '')
{
    global $xoTheme, $xoopsModule;

    xoops_cp_header();

    // Bootstrap 5：後台佈景已內建時不重複載入，否則改用 tadtools 內建檔案（不再從外部 CDN 載入）
    $bootstrap_css = tinyd_bootstrap5_css_url();
    if ('' !== $bootstrap_css && !tinyd_admin_theme_has_bootstrap5()) {
        $xoTheme->addStylesheet($bootstrap_css);
    }

    // 載入模組後台樣式表（帶 filemtime 破快取，使用動態目錄名相容可複製模組）
    $dirname = is_object($xoopsModule) ? $xoopsModule->getVar('dirname') : basename(dirname(__DIR__));
    $admin_css_path = dirname(__DIR__) . '/css/tinyd_admin.css';
    if (file_exists($admin_css_path)) {
        $admin_css_url = XOOPS_URL . "/modules/{$dirname}/css/tinyd_admin.css?v=" . filemtime($admin_css_path);
        if (isset($xoTheme) && is_object($xoTheme)) {
            $xoTheme->addStylesheet($admin_css_url);
        } else {
            echo '<link rel="stylesheet" type="text/css" href="' . htmlspecialchars($admin_css_url, ENT_QUOTES) . "\">\n";
        }
    }

    $adminObject = \Xmf\Module\Admin::getInstance();
    $adminObject->displayNavigation($menu);

    echo "<div class='tinyd-admin container-fluid'>\n";
}

function tinyd_cp_footer()
{
    echo "</div>\n";
    xoops_cp_footer();
}
