<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

if (!function_exists('tinyd_db_exec')) {
    /**
     * 執行寫入類 SQL（INSERT/UPDATE/DELETE）
     * XOOPS 2.7.x 提供 exec()，query() 用於寫入會被嚴格模式警告；2.5.x 則改用 queryF()
     *
     * @param string $sql
     * @return bool
     */
    function tinyd_db_exec($sql)
    {
        global $xoopsDB;

        if (method_exists($xoopsDB, 'exec')) {
            return (bool) $xoopsDB->exec($sql);
        }

        return (bool) $xoopsDB->queryF($sql);
    }
}

if (!function_exists('tinyd_column_exists')) {
    /**
     * 檢查資料表欄位是否存在（供升級程式使用）
     *
     * @param string $table  已加前綴的完整資料表名稱
     * @param string $column 欄位名稱
     * @return bool
     */
    function tinyd_column_exists($table, $column)
    {
        global $xoopsDB;

        $result = $xoopsDB->query('SHOW COLUMNS FROM `' . str_replace('`', '', $table) . "` LIKE '" . $xoopsDB->escape($column) . "'");

        return $result && $xoopsDB->getRowsNum($result) > 0;
    }
}

if (!function_exists('tinyd_bootstrap5_css_url')) {
    /**
     * 取得 tadtools 內建的 Bootstrap 5 CSS 網址（找不到檔案時回傳空字串）
     *
     * @return string
     */
    function tinyd_bootstrap5_css_url()
    {
        $file = XOOPS_ROOT_PATH . '/modules/tadtools/bootstrap5/css/bootstrap.min.css';

        return is_file($file) ? XOOPS_URL . '/modules/tadtools/bootstrap5/css/bootstrap.min.css' : '';
    }
}

if (!function_exists('tinyd_admin_theme_has_bootstrap5')) {
    /**
     * 判斷目前後台佈景是否已自行載入 Bootstrap 5（例如 tad_simple 的 xo_metas.tpl）
     *
     * @return bool
     */
    function tinyd_admin_theme_has_bootstrap5()
    {
        $cpanel = isset($GLOBALS['xoopsConfig']['cpanel']) ? basename((string) $GLOBALS['xoopsConfig']['cpanel']) : '';
        if ('' === $cpanel) {
            return false;
        }
        $theme_dir = XOOPS_ROOT_PATH . "/modules/system/themes/{$cpanel}";
        foreach (["{$theme_dir}/xotpl/xo_metas.tpl", "{$theme_dir}/theme.tpl", "{$theme_dir}/{$cpanel}.php"] as $file) {
            if (is_file($file)) {
                $code = (string) file_get_contents($file);
                if (false !== strpos($code, 'bootstrap5/css/bootstrap') || false !== strpos($code, 'bootstrap@5')) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!function_exists('tinyd_check_token')) {
    /**
     * 驗證 XOOPS 安全權杖（XOOPS_TOKEN_REQUEST），失敗則導回後台列表並結束
     *
     * @param string $redirect
     * @return void
     */
    function tinyd_check_token($redirect = 'index.php?op=show')
    {
        $security = $GLOBALS['xoopsSecurity'] ?? null;
        if (!is_object($security) || !$security->check()) {
            $errors = is_object($security) ? $security->getErrors(true) : '';
            redirect_header($redirect, 3, $errors ?: _NOPERM);
            exit;
        }
    }
}

if (!function_exists('tinyd_sanitize_nohtml')) {
    /**
     * 限制內容型態只能是 0～3（HTML/TEXT 與是否套用 BB Code）
     * 8 以上（PHP eval、Text_Wiki）不允許從表單寫入
     *
     * @param mixed $nohtml
     * @return int
     */
    function tinyd_sanitize_nohtml($nohtml)
    {
        $nohtml = (int) $nohtml;

        return ($nohtml >= 0 && $nohtml <= 3) ? $nohtml : 0;
    }
}
