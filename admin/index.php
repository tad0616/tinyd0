<?php

use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\Utility;
use Xmf\Request;

$mydirname = basename(dirname(dirname(__FILE__)));

if (!preg_match('/^(\D+)(\d*)$/', $mydirname, $regs)) {
    echo ("invalid dirname: " . htmlspecialchars($mydirname));
}

$mydirnumber = $regs[2] === '' ? '' : intval($regs[2]);

// includes

include '../../../include/cp_header.php';

include_once "../include/constants.inc.php";

include_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';

include_once '../class/tinyd.textsanitizer.php';

include_once '../include/functions.inc.php';

require_once __DIR__ . '/header.php';

// branch for altsys

if (defined('XOOPS_TRUST_PATH') && '' !== Request::getString('lib', '', 'GET')) {

    $mydirname = basename(dirname(dirname(__FILE__)));

    $mydirpath = dirname(dirname(__FILE__));

    // common libs (eg. altsys)

    $lib = preg_replace('/[^a-zA-Z0-9_-]/', '', Request::getString('lib', '', 'GET'));

    $page = preg_replace('/[^a-zA-Z0-9_-]/', '', Request::getString('page', '', 'GET'));

    if (file_exists(XOOPS_TRUST_PATH . '/libs/' . $lib . '/' . $page . '.php')) {

        include XOOPS_TRUST_PATH . '/libs/' . $lib . '/' . $page . '.php';

    } else if (file_exists(XOOPS_TRUST_PATH . '/libs/' . $lib . '/index.php')) {

        include XOOPS_TRUST_PATH . '/libs/' . $lib . '/index.php';

    } else {

        die('wrong request');

    }

    exit;

}

// also reading language files of modinfo & main

if (file_exists("../language/{$xoopsConfig['language']}/modinfo.php")) {

    include "../language/{$xoopsConfig['language']}/modinfo.php";

    include "../language/{$xoopsConfig['language']}/main.php";

} else {

    include "../language/english/modinfo.php";

    include "../language/english/main.php";

}

// emulates mb functions

if (!function_exists('mb_convert_encoding')) {

    function mb_convert_encoding($str)
    {return $str;}

}

if (!function_exists('mb_internal_encoding')) {

    function mb_internal_encoding($str)
    {return "UTF-8";}

}

// these initializing code is provisional. they will be removed

// 維持原本 GET 優先於 POST 的讀取順序
$op = Request::hasVar('op', 'GET') ? Request::getCmd('op', '', 'GET') : Request::getCmd('op', '', 'POST');

$id = Request::hasVar('id', 'GET') ? Request::getInt('id', 0, 'GET') : Request::getInt('id', 0, 'POST');

// end of initialization

// submit redirection

$is_preview = '' !== Request::getString('preview', '', 'POST');

if ($is_preview && $op == 'add') {
    $op = 'submit';
}

if ($is_preview && $op == 'editit') {
    $op = 'edit';
}

if ('' !== Request::getString('moveto', '', 'POST') && $op == 'update') {
    $op = 'moveto';
}

if ('' !== Request::getString('cancel', '', 'POST')) {

    redirect_header('index.php?op=show', 0, _CANCEL);

    exit;

}

// utility variables

$mymodpath = XOOPS_ROOT_PATH . "/modules/$mydirname";

$mymodurl = XOOPS_URL . "/modules/$mydirname";

$mytablename = $xoopsDB->prefix("tinycontent{$mydirnumber}");

$myts = TinyDTextSanitizer::getInstance();

// ------------------------------------------------------------------------- //

// Switch Statement for the different operations                             //

// ------------------------------------------------------------------------- //

$xoopsDB = XoopsDatabaseFactory::getDatabaseConnection();

switch ($op) {

// ------------------------------------------------------------------------- //

// Show Content Page -> Overview                                             //

// ------------------------------------------------------------------------- //

    default:

    case "show":

        tinyd_cp_header('index.php?op=show');

        // get all instances of TinyD using newblocks table

        $rs = $xoopsDB->query("SELECT mid FROM " . $xoopsDB->prefix("newblocks") . " WHERE func_file='tinycontent_navigation.php'");

        $whr_mid = 'mid IN (';

        while (list($mid) = $xoopsDB->fetchRow($rs)) {

            $whr_mid .= intval($mid) . ',';

        }

        $whr_mid .= "0)";

        $rs = $xoopsDB->query("SELECT mid,dirname,name FROM " . $xoopsDB->prefix("modules") . " WHERE $whr_mid ORDER BY weight,mid");

        $dest_options = array();

        while (list($mid, $dirname, $name) = $xoopsDB->fetchRow($rs)) {

            if ($dirname == $mydirname) {
                continue;
            }

            if (!$xoopsUser->isAdmin($mid)) {
                continue;
            }

            $name4disp = htmlspecialchars($name, ENT_QUOTES);

            $dest_options[] = array('mid' => $mid, 'name' => $name4disp);

        }

        $rows = array();

        $result = $xoopsDB->query("SELECT storyid,blockid,title,visible,homepage,        link,submenu,nohtml,UNIX_TIMESTAMP(last_modified),UNIX_TIMESTAMP(created) FROM $mytablename ORDER BY blockid");

                while (list($id, $weight, $title, $visible, $homepage, $link, $submenu, $nohtml, $last_modified, $created_ts) = $xoopsDB->fetchRow($result)) {

                    $date_ts = ($last_modified > 86400) ? $last_modified : (($created_ts > 86400) ? $created_ts : 0);
                    $date4show = $date_ts ? date('Y-m-d H:i', $date_ts) : '-';

            $title4show = $myts->htmlSpecialChars($title);

            $op_for_edit = 'edit';

            $opname_for_edit = _TC_EDIT;

            if ($link > 0) {

                // legacy wrapped page (can no longer be created or edited)

                $op_for_edit = 'show';

                $opname_for_edit = '';

                $content_type = "WRAP$link";

            } else {

                $content_types = array(
                    '18' => 'Text_Wiki (+bb)',
                    '16' => 'Text_Wiki',
                    '10' => 'PHP (+bb)',
                    '8' => 'PHP',
                    '3' => 'TEXT (-bb)',
                    '2' => 'HTML (-bb)',
                    '1' => 'TEXT (+bb)',
                    '0' => 'HTML (+bb)',
                );

                $content_type = isset($content_types[(string) $nohtml]) ? $content_types[(string) $nohtml] : 'unknown';

            }

            $rows[] = array(
                'id' => $id,
                'weight' => $weight,
                'title' => $title4show,
                'visible' => $visible,
                'homepage' => $homepage,
                'submenu' => $submenu,
                'content_type' => $content_type,
                'date' => $date4show,
                'op_for_edit' => $op_for_edit,
                'edit_label' => $opname_for_edit,
            );

        }

        $bootstrap_table = BootstrapTable::render(false, false, true);

        $xoopsTpl->assign('bootstrap_table', $bootstrap_table);

        $xoopsTpl->assign('module_name', $xoopsModule->getVar('name'));

        $xoopsTpl->assign('module_desc', _MI_TINYCONTENT_DESC);

        $xoopsTpl->assign('preferences_url', XOOPS_URL . '/modules/system/admin.php?fct=preferences&op=showmod&mod=' . (int) $xoopsModule->getVar('mid'));

        $xoopsTpl->assign('ticket_html', $GLOBALS['xoopsSecurity']->getTokenHTML());

        $xoopsTpl->assign('rows', $rows);

        $xoopsTpl->assign('row_count', count($rows));

        $xoopsTpl->assign('row_count_text', sprintf(_TC_TOTAL_COUNT, count($rows)));

        $xoopsTpl->assign('dest_options', $dest_options);

        $xoopsTpl->assign('has_dest_options', !empty($dest_options));

        echo $xoopsTpl->fetch('file:' . XOOPS_ROOT_PATH . '/modules/' . $mydirname . '/templates/admin/tinycontent_admin_index.tpl');

        tinyd_cp_footer();

        break;

// ------------------------------------------------------------------------- //

// Update Content -> Show Content Page                                       //

// ------------------------------------------------------------------------- //

    case "update":

        // Token Check

        tinyd_check_token();

        $post_ids = Request::getArray('id', [], 'POST');

        if (empty($post_ids)) {
            redirect_header("index.php?op=show", 1, _TC_DBUPDATED);
            exit;
        }

        $homepage = Request::getInt('homepage', 0, 'POST');

        $post_blockid = Request::getArray('blockid', [], 'POST');

        $post_visible = Request::getArray('visible', [], 'POST');

        $post_submenu = Request::getArray('submenu', [], 'POST');

        // 支援 Bootstrap-Table 分頁／搜尋：先確認不在本次送出清單中的文章是否已有首頁
        $posted_id_ints = array_values(array_filter(array_map('intval', $post_ids)));
        $other_has_homepage = false;
        if (!empty($posted_id_ints)) {
            $id_list_sql = implode(',', $posted_id_ints);
            $hp_rs = $xoopsDB->query("SELECT COUNT(*) FROM $mytablename WHERE homepage > 0 AND storyid NOT IN ($id_list_sql)");
            if ($hp_rs) {
                list($other_hp_count) = $xoopsDB->fetchRow($hp_rs);
                $other_has_homepage = ((int) $other_hp_count > 0);
            }
            // 若本次明確指定新的首頁，先清除其他未在本次送出清單中的舊首頁標記
            if ($homepage > 0) {
                tinyd_db_exec("UPDATE $mytablename SET homepage='0',last_modified=last_modified WHERE homepage > 0 AND storyid NOT IN ($id_list_sql)");
            }
        }

        foreach ($post_ids as $storyid) {

            $storyid = intval($storyid);

            if ($homepage == 0 && !$other_has_homepage) {

                $hp_flag = 1;

                $homepage = $storyid;

            } else {

                $hp_flag = ($homepage > 0 && $storyid == $homepage) ? 1 : 0;

            }

            $blockid = empty($post_blockid[$storyid]) ? 0 : (int) $post_blockid[$storyid];

            $visible = empty($post_visible[$storyid]) ? 0 : 1;

            $submenu = empty($post_submenu[$storyid]) ? 0 : 1;

            $sql = "UPDATE $mytablename SET blockid='$blockid',visible='$visible',homepage='$hp_flag',submenu='$submenu',last_modified=last_modified WHERE storyid='$storyid'";

            tinyd_db_exec($sql) or die(_TC_ERRORINSERT);

        }

        redirect_header("index.php?op=show", 1, _TC_DBUPDATED);

        exit;

        break;

// ------------------------------------------------------------------------- //

// Show add or edit content Page                                             //

// ------------------------------------------------------------------------- //

    case "submit":

    case "edit":

        // 預覽會把內容寫入 session 並於 preview.php 渲染，必須先驗證 XOOPS Token 再做任何處理
        if ($is_preview) {
            tinyd_check_token();
        }

        tinyd_cp_header('index.php?op=submit');

        // initialization

        if ($is_preview) {

            $globals = array(

                'id' => 0,

                'title' => '',

                'message' => '',

                'visible' => 0,

                'nohtml' => 0,

                'nosmiley' => 0,

                'nobreaks' => 0,

                'submenu' => 0,

                'last_modified' => 0,

                'created' => 0,

                'html_header' => '',

            );

            foreach ($globals as $global => $default) {

                if (Request::hasVar($global, 'POST')) {
                    $$global = Request::getText($global, '', 'POST');
                } else {
                    $$global = $default;
                }

            }

            $storyid = intval($id);

            // write posted data into sesion

            $_SESSION['tinyd_preview_post'] = array(

                'message' => $message,

                'nohtml' => tinyd_sanitize_nohtml($nohtml),

                'nosmiley' => intval($nosmiley),

                'nobreaks' => intval($nobreaks),

            );

            /* $content_cache = "{$mydirname}_preview_" . time() ;

        $fp = fopen( XOOPS_CACHE_PATH . '/' . $content_cache , 'w' ) ;

        if( $fp === false ) {

        unset( $_POST['preview'] ) ;

        } else {

        fwrite( $fp , $message , 65536 ) ;

        fclose( $fp ) ;

        }*/

        } else if ($op == 'edit') {

            $result = $xoopsDB->query("SELECT storyid,title,text,visible,nohtml,nosmiley,            nobreaks,submenu,UNIX_TIMESTAMP(last_modified),UNIX_TIMESTAMP(created),html_header FROM $mytablename WHERE storyid='$id'");

                        list($storyid, $title, $message, $visible, $nohtml, $nosmiley, $nobreaks, $submenu, $last_modified, $created, $html_header) = $xoopsDB->fetchRow($result);

        } else {

                        list($storyid, $title, $message, $visible, $nohtml, $nosmiley, $nobreaks, $submenu, $last_modified, $created, $html_header) = array(0, '', '', 1, 0, 0, 1, 1, 0, 0, '');

        }

        if ($op == 'edit') {

            $form_title = _TC_EDITCONTENT;

            $next_op = "editit";

        } else {

            $form_title = _TC_ADDCONTENT;

            $next_op = "add";

        }

        // get configs

        $header_tarea_height = empty($xoopsModuleConfig['tc_header_tarea_height']) ? 0 : intval($xoopsModuleConfig['tc_header_tarea_height']);

        $tarea_width = empty($xoopsModuleConfig['tc_tarea_width']) ? 35 : intval($xoopsModuleConfig['tc_tarea_width']);

        // content body (CKEditor from tadtools)

        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/$mydirname/");
        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/$mydirname/image");
        Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/$mydirname/file");
        $ck = new CkEditor($mydirname, "message", $message);
        $ck->setHeight(500);
        $editor = $ck->render();

        $xoopsTpl->assign('module_name', $xoopsModule->getVar('name'));
        $xoopsTpl->assign('module_desc', _MI_TINYCONTENT_DESC);
        $xoopsTpl->assign('form_title', $form_title);
        $xoopsTpl->assign('is_edit', $op == 'edit');
        $xoopsTpl->assign('next_op', $next_op);
        $xoopsTpl->assign('storyid', intval($storyid));
        $xoopsTpl->assign('title', $title);
        $xoopsTpl->assign('html_header', $html_header);
        $xoopsTpl->assign('show_html_header', $header_tarea_height > 0);
        $xoopsTpl->assign('header_rows', max(1, $header_tarea_height));
        $xoopsTpl->assign('editor', $editor);
        $xoopsTpl->assign('nosmiley', $nosmiley);
        $xoopsTpl->assign('visible', $visible);
        $xoopsTpl->assign('submenu', $submenu);
        $xoopsTpl->assign('last_modified', $last_modified);
        $xoopsTpl->assign('last_modified_text', $last_modified ? formatTimestamp($last_modified) : '-');
        $xoopsTpl->assign('created_text', $created ? formatTimestamp($created) : '-');
        $xoopsTpl->assign('ticket_html', $GLOBALS['xoopsSecurity']->getTokenHTML());

        echo $xoopsTpl->fetch('file:' . XOOPS_ROOT_PATH . '/modules/' . $mydirname . '/templates/admin/tinycontent_admin_form.tpl');

        tinyd_cp_footer();

        // preview popup

        if ($is_preview) {

            // Token 已於本段開頭驗證

            echo '

		<script type="text/javascript">

		<!--//

		preview_window = openWithSelfMain( "' . $mymodurl . '/preview.php" , "popup" , 680 , 450 ) ;

		//-->

		</script>';

        }

        break;

// ------------------------------------------------------------------------- //

// INSERT or UPDATE content to database                                      //

// ------------------------------------------------------------------------- //

    case "add":

    case "editit":

        // Token Check

        tinyd_check_token();

        // 以 Xmf\Request::getText() 取原始字串（不過濾 HTML），再以資料庫層跳脫
        $title4save = $xoopsDB->escape(\Xmf\Request::getText('title', '', 'POST'));

        $html_header4save = $xoopsDB->escape(\Xmf\Request::getText('html_header', '', 'POST'));

        $text4save = $xoopsDB->escape(\Xmf\Request::getText('message', '', 'POST'));

        $visible = Request::getInt('visible', 0, 'POST') ? 1 : 0;

        // 內容型態只允許 0～3，避免寫入 8/10（PHP eval）等危險型態
        $nohtml = tinyd_sanitize_nohtml(\Xmf\Request::getInt('nohtml', 0, 'POST'));

        $nosmiley = Request::getInt('nosmiley', 0, 'POST') ? 1 : 0;

        $nobreaks = Request::getInt('nobreaks', 0, 'POST') ? 1 : 0;

        $submenu = Request::getInt('submenu', 0, 'POST') ? 1 : 0;

        // hp flag is set if there are no records which has flag of homepage

        $result = $xoopsDB->query("SELECT COUNT(*) FROM $mytablename WHERE homepage>0");

        list($count_home) = $xoopsDB->fetchRow($result);

        $hp_flag = $count_home > 0 ? 0 : 1;

        $sql_set = "SET title='$title4save',text='$text4save',visible='$visible',nohtml='$nohtml',nosmiley='$nosmiley',nobreaks='$nobreaks',link='0',submenu='$submenu',html_header='$html_header4save'";

        if ($op == 'add' || '' !== Request::getString('saveas', '', 'POST')) {

            // last_modified 欄位在 MySQL 5.6.6+（explicit_defaults_for_timestamp）不會自動更新，明確寫入
            $sql = "INSERT INTO $mytablename $sql_set,created=NOW(),last_modified=NOW(),homepage='$hp_flag'";

        } else {

            // 勾選「勿自動更新」時保留原值，否則明確寫入目前時間
            if (Request::getInt('dont_update_last_modified', 0, 'POST')) {
                $sql_set .= ",last_modified=last_modified";
            } else {
                $sql_set .= ",last_modified=NOW()";
            }

            // change homepage only when it should be turned on

            if ($hp_flag) {
                $sql_set .= ",homepage='$hp_flag'";
            }

            $id = Request::getInt('id', 0, 'POST');

            $sql = "UPDATE $mytablename $sql_set WHERE storyid='$id'";

        }

        $result = tinyd_db_exec($sql) or die(_TC_ERRORINSERT);

        redirect_header("index.php?op=show", 1, _TC_DBUPDATED);

        exit;

        break;

// ------------------------------------------------------------------------- //

// Delete Content - Confirmation Question                                    //

// ------------------------------------------------------------------------- //

    case "delete":

        tinyd_cp_header();

        xoops_confirm(array('id' => $id, 'op' => 'deleteit'), 'index.php', _TC_RUSUREDEL, _YES);

                tinyd_cp_footer();

        break;

// ------------------------------------------------------------------------- //

// Delete it definitely                                                      //

// ------------------------------------------------------------------------- //

    case "deleteit":

        // Token Check

        tinyd_check_token();

        $id = Request::getInt('id', 0, 'POST');

        $result = tinyd_db_exec("DELETE FROM $mytablename WHERE storyid='$id'");

        redirect_header("index.php?op=show", 1, _TC_DBUPDATED);

        exit;

        break;

// ------------------------------------------------------------------------- //

// Export to the other TinyD

// ------------------------------------------------------------------------- //

    case "moveto":

        // Token Check

        tinyd_check_token();

        $destModule = $module_handler->get(Request::getInt('dest_tinyd', 0, 'POST'));

        $checked_ids = Request::getArray('checked_ids', [], 'POST');

        // error check

        if (empty($checked_ids) || !is_object($destModule)) {

            redirect_header("index.php?op=show", 1, _TC_DBUPDATED);

            exit;

        }

        $dest_dirname = $destModule->getVar('dirname');

        if (!preg_match('/^(\D+)(\d*)$/', $dest_dirname, $regs)) {
            echo ("invalid dirname: " . htmlspecialchars($dest_dirname));
        }

        $dest_dirnumber = $regs[2] === '' ? '' : intval($regs[2]);

        $dest_tablename = $xoopsDB->prefix("tinycontent{$dest_dirnumber}");

        $src_mid = $xoopsModule->getVar('mid');

        $dest_mid = $destModule->getVar('mid');

        // authority check

        if (!$xoopsUser->isAdmin($dest_mid)) {

            redirect_header(XOOPS_URL . '/', 1, _NOPERM);

            exit;

        }

        foreach ($checked_ids as $src_id => $val) {

            if (!$val) {
                continue;
            }

            $rs = $xoopsDB->query("SELECT * FROM $mytablename WHERE storyid='" . intval($src_id) . "'");

            if (!($rows = $xoopsDB->fetchArray($rs))) {
                continue;
            }

            $set_sql = '';

            foreach ($rows as $colname => $colval) {

                if ($colname == 'storyid' || $colname == 'homepage') {
                    continue;
                }

                // NULL 欄位維持 NULL，其餘以資料庫層跳脫
                $set_sql .= null === $colval ? "`$colname`=NULL," : "`$colname`='" . $xoopsDB->escape($colval) . "',";

            }

            $set_sql = substr($set_sql, 0, -1);

            $ins_rs = tinyd_db_exec("INSERT INTO $dest_tablename SET $set_sql");

            $dest_id = $xoopsDB->getInsertId();

            if (!$ins_rs || $dest_id <= 0) {

                redirect_header("index.php?op=show", 5, 'The target module should be updated');

                exit;

            }

            // delete the record

            $del_rs = tinyd_db_exec("DELETE FROM $mytablename WHERE storyid='" . intval($src_id) . "'");

        }

        redirect_header("index.php?op=show", 1, _TC_DBUPDATED);

        exit;

        break;

}
