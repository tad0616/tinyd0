CREATE TABLE tinycontent2 (
  storyid int(8) NOT NULL auto_increment,
  blockid int(8) unsigned NOT NULL default '0',
  title varchar(255) NOT NULL default '',
  text text default NULL,
  visible tinyint(1) NOT NULL default '0',
  homepage tinyint(1) NOT NULL default '0',
  nohtml tinyint(1) NOT NULL default '0',
  nosmiley tinyint(1) NOT NULL default '0',
  nobreaks tinyint(1) NOT NULL default '0',
  nocomments tinyint(1) NOT NULL default '0',
  link tinyint(1) NOT NULL default '0',
  address varchar(255) default NULL,
  submenu tinyint(1) NOT NULL default '0',
  last_modified timestamp NULL DEFAULT NULL,
  created datetime NOT NULL default '2001-01-01 00:00:00',
  html_header text default NULL,
  KEY (blockid),
  PRIMARY KEY (storyid)
) ENGINE=InnoDB;

