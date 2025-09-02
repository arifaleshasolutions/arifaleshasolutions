<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<script type="text/javascript" src="includes/functions.js"></script>
	<script language="JavaScript">
		document.onkeydown = checkKeycode;
		
		// sandbox="allow-scripts"
	</script>
</head>

<?php 

session_start();
if($_SESSION['menu_id']==$_GET["mid"])
{
	//echo "double"; die;
}

$_SESSION['menu_id']="";
$_SESSION['menu_id']=$_GET["mid"];



$natt=explode("__",$_GET["fnat"]);
$_SESSION['fabric_nature']=$natt[1] ;
$_SESSION['page_title']=$natt[0] ;	

	$form_loc=$_REQUEST["m"];
	$heigt_scr =  $_SESSION['logic_erp']['scr_height'] - 230; //245
 
?>
<iframe id="content_iframe" style="width:100%; height:<?php echo "$heigt_scr"."px"; ?>" src="<?php echo $form_loc; ?>" align="left" id="page_container"> </iframe>