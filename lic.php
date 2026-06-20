<?php

$digest="unknown";

$salt = isset($_GET['salt'])?$_GET["salt"]:"";

$today = date("Ymd");

if(strlen($salt)>=16)

{

    $digest = md5("de3b66f0fa0e987a090e68172a1d16b0$salt$today");

}

$ret_arr = array(
	"copyrights" => "本软件已依法授权给北京中普达技术有限公司, 其他单位和个人禁止使用, 违者必究.杰创软件拥有版权 www.jatools.com",

   "key" => "LIC_HERE:kYWRjOMjUwYjAwMjcyMjQyMDU1MTI2MDMzZTFiM2Q3ZjU1NTg0YTNlMmQ1YjVlMjUwYzNkMmQyNzE5NDk1ZTMwMWI1NTIxNGExMDA2MTIzYTI3MTgxODYxMDMzMzBmM2UzZjRhMWYxODRkMDMwMDBiMjM0ZjJhMTIyNzFlMWQ2MzJiMTEyZDIyMDIwMTMxNDc0NzE0Mzk1NTFjNTUwNTU0MmUzYzNhMDQ0NjFkNWMwYTU4MjcwZTViMTkxYjQ3NWEzNjVhMTAxYjIzMDgyMTU5NTcxYjA4NGEwMTA1NTkxYjNjNjkxODBkMDkxNjJiNDI1ZTUyMDUyNzJkMzQ0MzQwMzEyZDI2MTY1YTZiMjM1NjQwMWQ1YjA1MWMwNTJiNGUwZjBhM2Y0NzI1NTI0MjA1MjAyYjQ1NzQwMDJlNWMwNzM1NjMyNjA2MTE1ZDIyMTQxZTdkMzgxNTAzMjgxNjQyMjQ1MzNlMTUyNDFlNWMxYTA5MTQyOTAzMjU1NTMzMjcyMTNhMjAzYzIxNTkzOTMzMzgyNTU4NzQ1YjBkMzYzOTE2MDAxNzY4MTI1MTA1MjYxODFjMmYyMDE4MGIxNjJkNDI3ZjJlMDYyNDAzMjY2ZTI4NTQzYjBjM2U1MTRl",

   "digest" => "$digest"
);
echo json_encode($ret_arr, true);
exit;

