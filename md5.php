<?php
$a = "Vishal";
echo md5($a)."<br>";
echo md5($a,true)."<br>";
echo sha1($a,true)."<br>";
echo sha1($a)."<br>";
//md5(string,raw);
//raw have two value these are :

// true->16 character in binary formate
// false->32 character in hex format and it is default value

//sha1(string,raw);
//raw have two value these are :

// true->20 character in binary formate
// false->40 character in hex format and it is default value