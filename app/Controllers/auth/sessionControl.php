<?php
namespace App\Controllers\auth;

use App\Controllers\BaseController;
class sessionControl extends BaseController {
  // Set session 
  function setSession($key, $value){
    if(!empty(session_id())){
        $_SESSION[$key] = $value;
        return true;
    }
    return false;
  }
  // Lay du lieu tu session  
  function getSession($key = ''){
    if(empty($key)){
        return $_SESSION;
    } else {
        if(isset($_SESSION[$key])){
            return $_SESSION[$key];
        }
    }
    return false;
  }
  function removeSession($key = ''){
    if(empty($key)){
        session_destroy();
        return true;
    } else {
        if(isset($_SESSION[$key])){
            unset($_SESSION[$key]);
        }
        return true;
    }
    return false;
  }
}