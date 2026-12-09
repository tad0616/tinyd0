<?php
//  ------------------------------------------------------------------------ //
//                XOOPS - PHP Content Management System                      //
//                    Copyright (c) 2000 XOOPS.org                           //
//                       <http://www.xoops.org/>                             //
//  ------------------------------------------------------------------------ //
//  This program is free software; you can redistribute it and/or modify     //
//  it under the terms of the GNU General Public License as published by     //
//  the Free Software Foundation; either version 2 of the License, or        //
//  (at your option) any later version.                                      //
//                                                                           //
//  You may not change or alter any portion of this comment or credits       //
//  of supporting developers from this source code or any supporting         //
//  source code which is considered copyrighted (c) material of the          //
//  original comment or credit authors.                                      //
//                                                                           //
//  This program is distributed in the hope that it will be useful,          //
//  but WITHOUT ANY WARRANTY; without even the implied warranty of           //
//  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the            //
//  GNU General Public License for more details.                             //
//                                                                           //
//  You should have received a copy of the GNU General Public License        //
//  along with this program; if not, write to the Free Software              //
//  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307 USA //
// ------------------------------------------------------------------------- //
// Project: The XOOPS Project                                                //
// ------------------------------------------------------------------------- //

if( ! defined( 'TC_BLOCK_CONTENT_INCLUDED' ) ) {

define( 'TC_BLOCK_CONTENT_INCLUDED' , 1 ) ;

function b_tinycontent_content_show( $options )
{
	global $xoopsDB , $xoopsConfig ;

	$mydirname = $options[0] ;
	if( ! preg_match( '/^(\D+)(\d*)$/' , $mydirname , $regs ) ) echo ( "invalid dirname: " . htmlspecialchars( $mydirname ) ) ;
	$mydirnumber = $regs[2] === '' ? '' : intval( $regs[2] ) ;

	$mytablename = $xoopsDB->prefix( "tinycontent{$mydirnumber}" ) ;
	$mymodpath = XOOPS_ROOT_PATH . "/modules/$mydirname" ;
	$mymoddir = XOOPS_URL . "/modules/$mydirname" ;

	if( ! class_exists( 'TinyDTextSanitizer' ) ) {
		include_once( "$mymodpath/class/tinyd.textsanitizer.php" ) ;
	}
	if( ! defined( 'TC_RENDER_FUNCTIONS_INCLUDED' ) ) {
		include_once( "$mymodpath/include/render_function.inc.php" ) ;
	}

	if( ! defined( 'TINYCONTENT_MB_LOADED' ) ) {
		if ( file_exists( "$mymodpath/language/{$xoopsConfig['language']}/main.php" ) ) {
			include_once( "$mymodpath/language/{$xoopsConfig['language']}/main.php" ) ;
		} else {
			include_once( "$mymodpath/language/english/main.php" ) ;
		}
	}

	// get my config
	$module_handler = xoops_gethandler('module');
	$config_handler = xoops_gethandler('config');
	$module = $module_handler->getByDirname($mydirname);
	$config = $config_handler->getConfigsByCat(0, $module->getVar('mid'));
	$space2nbsp = empty( $config['tc_space2nbsp'] ) ? 0 : 1 ;

	$storyid = empty( $options[1] ) ? 0 : (int) $options[1] ;
	$is_summary = false ;
	$result = $xoopsDB->query( "SELECT text,title,link,nohtml,nosmiley,nobreaks,address FROM $mytablename WHERE storyid='$storyid'" ) ;
	// 指定的文章不存在時不顯示區塊，避免把 null 傳入後續字串處理
	$row = $result ? $xoopsDB->fetchRow( $result ) : false ;
	if( empty( $row ) ) return array() ;
	list( $text,$title,$link,$nohtml,$nosmiley,$nobreaks,$address ) = $row ;

	// getting "content"
	if( $link > 0 ) {
	
		// external (=wrapped) content
		$wrap_file = "$mymodpath/content/$address" ;
		if( ! file_exists( $wrap_file ) ) {
			redirect_header( XOOPS_URL.'/' , 2 , _TC_FILENOTFOUND ) ;
			exit ;
		}

		ob_start() ;
		include( $wrap_file ) ;
		$content = tc_convert_wrap_to_ie( ob_get_contents() ) ;
		/* if( $link == TC_WRAPTYPE_CHANGESRCHREF ) */ $content = tc_change_srchref( $content , "$mymoddir/content" ) ;
		ob_end_clean() ;

	} else {

		$myts = TinyDTextSanitizer::getInstance();
		$shorten_text = $myts->tinyExtractSummary( $text ) ;
		$is_summary = ( $shorten_text != $text ) ;
		$content = tc_content_render( $shorten_text , $nohtml , $nosmiley , $nobreaks , $space2nbsp ) ;

	}

	// if template file exists, parse it.
	if( file_exists( "$mymodpath/templates/blocks/tinycontent_content_block.tpl" ) ) {
		$myts = TinyDTextSanitizer::getInstance() ;
		$tpl = new XoopsTpl();
		$tpl->assign( array(
			'storyid' => $storyid ,
			'mymoddir' => $mymoddir ,
			'is_summary' => $is_summary ,
			'lang_more' => _MORE ,
			'title' => $myts->htmlSpecialChars( $title ) ,
			'content' => $content
		) ) ;
		$block['content'] = $tpl->fetch( "file:$mymodpath/templates/blocks/tinycontent_content_block.tpl" ) ;

	} else {

		$block['content'] = $content ;

	}


	return $block ;
}


function b_tinycontent_content_edit( $options )
{
	global $xoopsDB , $xoopsConfig ;

	$mydirname = $options[0] ;
	if( ! preg_match( '/^(\D+)(\d*)$/' , $mydirname , $regs ) ) echo ( "invalid dirname: " . htmlspecialchars( $mydirname ) ) ;
	$mydirnumber = $regs[2] === '' ? '' : intval( $regs[2] ) ;

	$mytablename = $xoopsDB->prefix( "tinycontent{$mydirnumber}" ) ;
	$mymoddir = XOOPS_URL . "/modules/$mydirname" ;
	$mydirname4edit = htmlspecialchars( $mydirname , ENT_QUOTES ) ;
	$old_storyid = empty( $options[1] ) ? 0 : intval( $options[1] ) ;

	if( ! defined( 'TINYCONTENT_MB_LOADED' ) ) {
		if ( file_exists( XOOPS_ROOT_PATH . "/modules/$mydirname/language/{$xoopsConfig['language']}/main.php" ) ) {
			include_once( XOOPS_ROOT_PATH . "/modules/$mydirname/language/{$xoopsConfig['language']}/main.php" ) ;
		} else {
			include_once( XOOPS_ROOT_PATH . "/modules/$mydirname/language/english/main.php" ) ;
		}
	}
	$lang_select = htmlspecialchars( _TC_BLOCK_SELECTSTORY , ENT_QUOTES ) ;
	$lang_reflect = htmlspecialchars( _TC_BLOCK_REFLECT , ENT_QUOTES ) ;
	$lang_edit = htmlspecialchars( _TC_BLOCK_EDITSTORY , ENT_QUOTES ) ;

	$storyid_options = "<option value='0'>----</option>\n" ;
	$result = $xoopsDB->query( "SELECT storyid,title FROM $mytablename" ) ;
	while( list( $storyid , $title ) = $xoopsDB->fetchRow( $result ) ) {
		$selected = $storyid == $old_storyid ? "selected='selected'" : "" ;
		$storyid_options .= "<option value='$storyid' $selected>".htmlspecialchars(xoops_substr($title,0,50),ENT_QUOTES)."</option>\n" ;
	}

	$ret = "
		<input type='hidden' name='options[0]' value='$mydirname4edit' />
		<input type='hidden' name='id4js' value='$old_storyid' />
		<input type='hidden' name='title4js' value='----' />
		<select name='options[1]' aria-label='$lang_select' onchange='this.form.elements[\"id4js\"].value=this.value;this.form.elements[\"title4js\"].value=this.options[this.selectedIndex].text;'>$storyid_options</select>
		<button type='button' class='btn btn-sm btn-outline-secondary' style='min-height:44px;min-width:44px;' onclick=\"var f=this.form,t=f.elements['title']||f.elements['btitle'];if(t){t.value=f.elements['title4js'].value;}\"><img src='$mymoddir/images/reflect.gif' alt='' /> $lang_reflect</button>
		<button type='button' class='btn btn-sm btn-outline-secondary' style='min-height:44px;min-width:44px;' onclick=\"window.open('{$mymoddir}/admin/index.php?op=edit&amp;id='+this.form.elements['id4js'].value,'_blank','noopener');return(false);\"><img src='$mymoddir/images/editicon.gif' alt='' /> $lang_edit</button>
	\n" ;

	return $ret ;
}



}


?>