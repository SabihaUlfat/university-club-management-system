<?php
require_once __DIR__.'/includes/functions.php';
if(current_user()) audit((int)current_user()['id'],'LOGOUT','USER',(int)current_user()['id']);
$_SESSION=[]; if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',(time()-42000),$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy();header('Location: login.php');exit;
