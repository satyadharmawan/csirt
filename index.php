<?php 
session_start();
// include 'api/conn.php';
header("Content-type:Application-json");

include ('header.php');

  $page='home';
  if(isset($_GET['h']) && $_GET['h'] !="")
  {
    if(file_exists('page/'.$_GET['h'].'.php'))
    {
    	$page=$_GET['h'];
    }
    else
    {
    	$page='404';
    }
    
  }
  include_once("page/".$page.".php");

  include ('footer.php');
?>