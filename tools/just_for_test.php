<?
/*
Created by:		:Monir Hossain
Date:			:07/10/15






****************************************************************************/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------

echo load_html_head_contents("User Creation","../", 1, 1, $unicode,'','');
	
							//($title, $path, $filter, $popup, $unicode, $multi_select, $am_chart)
?>
<script language="javascript">
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  	 
var permission='<? echo $permission; ?>';

//get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )
alert('This Form is Under Construction.');
</script>

</head>
<body onLoad="set_hotkey()">
<div align="center" style="width:80%;">
	 <? echo load_freeze_divs ("../",$permission);  ?>
     <fieldset style="height:200px; border-radius:10px; margin-left:100px; border:5px solid #0CF; box-shadow:3px 3px 3px #000;  ">
     <form name="justfortest_1" id="justfortest_1" autocomplete="off">
<table border="1">
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
</table>

</form>
</fieldset>
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
