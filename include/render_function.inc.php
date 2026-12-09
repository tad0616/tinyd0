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
// Hacker: GIJ=CHECKMATE (AKA GIJOE)                                         //
// Site: http://www.peak.ne.jp/xoops/                                        //
// ------------------------------------------------------------------------- //

if( ! defined( 'TC_RENDER_FUNCTIONS_INCLUDED' ) ) {

define( 'TC_RENDER_FUNCTIONS_INCLUDED' , 1 ) ;

function tc_content_render( $text , $nohtml , $nosmiley , $nobreaks , $nbsp = 0 )
{
	$myts = TinyDTextSanitizer::getInstance();

	if( $nohtml >= 8 ) {

		// 舊版 PHP（8/10）與 Text_Wiki（16/18）型態已停用，不再 eval 或載入 PEAR，改以純文字安全顯示
		$content = htmlspecialchars( (string) $text , ENT_QUOTES , defined( '_CHARSET' ) ? _CHARSET : 'UTF-8' ) ;
		if( ! $nobreaks ) $content = nl2br( $content ) ;

	} else if( $nohtml < 4 ) {

		switch( $nohtml ) {
			case 0 : // HTML with BB
				$content = $myts->displayTarea( $text , 1 , ! $nosmiley , 1 , 1 , ! $nobreaks , $nbsp ) ;
				break ;
			case 1 : // Text with BB
				$content = $myts->displayTarea( $text , 0 , ! $nosmiley , 1 , 1 , ! $nobreaks , $nbsp ) ;
				break ;
			case 2 : // HTML without BB
				$content = $text ;
				break ;
			case 3 : // Text without BB
				$content = htmlspecialchars( $text , ENT_QUOTES ) ;
				if( ! $nobreaks ) $content = nl2br( $content ) ;
				break ;
		}

	} else {

		$content = $text ;

	}

	return $content ;
}


function tc_change_srchref( $content , $wrap_base_url )
{
	$patterns = array( "/src\=\"(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" , "/src\=\'(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" , "/src\=(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" , "/href\=\"(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" , "/href\=\'(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" , "/href\=(?!http:|https:)([^, \r\n\"\(\)'<>]+)/i" ) ;
	$replacements = array( "src=\"$wrap_base_url/\\1" , "src='$wrap_base_url/\\1" , "src=$wrap_base_url/\\1" , "href=\"$wrap_base_url/\\1" , "href='$wrap_base_url/\\1" , "href=$wrap_base_url/\\1" ) ;

	return preg_replace($patterns, $replacements, $content);
}



if( ! function_exists( 'mb_convert_encoding' ) ) {
	function mb_convert_encoding( $str ) { return $str ; }
}

if( ! function_exists( 'mb_internal_encoding' ) ) {
	function mb_internal_encoding( $str ) { return "UTF-8" ; }
}


}

?>