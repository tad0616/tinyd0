<?php

if( ! defined( 'XOOPS_ROOT_PATH' ) ) exit ;

include_once dirname( __FILE__ ) . '/functions.inc.php' ;

// referer check

$ref = xoops_getenv('HTTP_REFERER');

if( $ref == '' || strpos( $ref , XOOPS_URL.'/modules/system/admin.php' ) === 0 ) {

	/* TinyD specific part */

	global $xoopsDB ;

	$tinyd_table = $xoopsDB->prefix( "tinycontent{$mydirnumber}" ) ;

	// update D blocks's edit_func

	$result = $xoopsDB->query( "SELECT mid FROM ".$xoopsDB->prefix('modules')." WHERE dirname='".$xoopsDB->escape( $modversion['dirname'] )."'" ) ;

	list( $mid ) = $xoopsDB->fetchRow( $result ) ;

	$mid = (int) $mid ;

	tinyd_db_exec( "UPDATE ".$xoopsDB->prefix("newblocks")." SET edit_func='b_tinycontent_content_edit' WHERE show_func='b_tinycontent_content_show' AND mid='$mid'" ) ;

	// last_modified from TinyContent（舊版 timestamp(14) 寫法在 MySQL 5.5+ 無效，改為可為 NULL 的 timestamp，由程式寫入時間）

	if( ! tinyd_column_exists( $tinyd_table , 'last_modified' ) ) {

		tinyd_db_exec( "ALTER TABLE `$tinyd_table` ADD `last_modified` timestamp NULL DEFAULT NULL" ) ;

	}

	// created & html_header from TinyD <= 2.0x

	if( ! tinyd_column_exists( $tinyd_table , 'created' ) ) {

		tinyd_db_exec( "ALTER TABLE `$tinyd_table` ADD `created` datetime NOT NULL DEFAULT '2001-01-01 00:00:00'" ) ;

	}

	if( ! tinyd_column_exists( $tinyd_table , 'html_header' ) ) {

		tinyd_db_exec( "ALTER TABLE `$tinyd_table` ADD `html_header` text DEFAULT NULL" ) ;

	}

	// MyISAM -> InnoDB

	$result = $xoopsDB->query( "SHOW TABLE STATUS LIKE '".$xoopsDB->escape( $tinyd_table )."'" ) ;

	$tinyd_status = $result ? $xoopsDB->fetchArray( $result ) : false ;

	if( is_array( $tinyd_status ) && isset( $tinyd_status['Engine'] ) && strtolower( (string) $tinyd_status['Engine'] ) !== 'innodb' ) {

		tinyd_db_exec( "ALTER TABLE `$tinyd_table` ENGINE=InnoDB" ) ;

	}

	/* General part */

	// Keep the values of block's options when module is updated (by nobunobu)

	include dirname( __FILE__ ) . "/updateblock.inc.php" ;

}
