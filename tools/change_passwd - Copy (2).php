<?
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------

echo load_html_head_contents("User Creation","../", $filter, 1, $unicode,'','');
 
?>
<script language="javascript">
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  
	var permission='<? echo $permission; ?>';
	
function fnc_change_password( operation )
{
	if (form_validation('txt_user_id*txt_old_passwd*txt_new_passwd*txt_conf_passwd','User Name*Old Password*New Password*Confirm Password')==false)
	{
		return;
	}
	else if (trim(document.getElementById('txt_new_passwd').value)!=trim(document.getElementById('txt_conf_passwd').value))	
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Password and Confirm Password Should be Same.').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
			 document.getElementById('txt_conf_passwd').focus();
		 });
	}
	else
	{
		eval(get_submitted_variables('txt_user_id*txt_old_passwd*txt_new_passwd*txt_conf_passwd'));
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('txt_user_id*txt_old_passwd*txt_new_passwd*txt_conf_passwd',"../");
		 
		freeze_window(operation);
		 
		http.open("POST","requires/change_password_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_on_submit_reponse;
	}
}

function fnc_on_submit_reponse()
{
	if(http.readyState == 4) 
	{
		
		var reponse=trim(http.responseText).split('**');
		if (reponse[0].length>2) reponse[0]=10;
		show_msg(reponse[0]);
		//reset_form('user_creation_form','','');
		set_button_status(1, permission, 'fnc_change_password',1);
		release_freezing();
		
	}
}
</script>


<style type="text/css">
td{width:100px}

</style>
</head>
 

<body onLoad="set_hotkey()">
 <? echo load_freeze_divs ("../",$permission);  ?>
	<div align="center">
		<div style="width:500px; height:60px" align="center">
           
        </div>
		<form name="changepasswd_1" id="changepasswd_1" autocomplete="off">
			<h1>Users Approval Form</h1>
            <fieldset style="width:500px;">
				<legend align="center">List of Request</legend>
				<div style="width:100%; float:left;" align="center">
					<table cellspacing="3" border="1" >
						<tr>
							<th class="twidth">ID</th>
							<th class="twidth">company Name</th>
                            <th class="twidth">type</th>
                            <th class="twidth"> Show data</th>
								 
							
						</tr>
						<tr>
							<td class="twidth">0001</td>
							<td class="twidth"></td>
                            <td class="twidth"><?echo create_drop_down( "approval_type", 110, $approval_type,"", "", "", 1, "" ); ?></td>
							<td class="twidth"><input type="submit" onClick="" value="show"></td>
								 
							
						</tr>
						<tr>
							<td class="twidth">0002</td>
							<td class="twidth"></td>
                            <td class="twidth"></td>
							<td class="twidth"><input type="submit" onClick="" value="show"></td>
						</tr>
						<tr>
							<td class="twidth">0003</td>
							<td class="twidth"></td>
                            <td class="twidth"></td>
							<td class="twidth"><input type="submit" onClick="" value="show"></td>
						</tr> 
						<tr>
							 
							<td >0004</td>
							<td ></td>
                            <td ></td>
							<td><input type="submit" onClick="" value="show"></td>
						</tr>
					</table>
				</div>
			</fieldset>	
		</form>
	</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>






