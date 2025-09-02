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

<style>
td{width:100px};
</style>
</head>
 

<body onLoad="set_hotkey()">
 <? echo load_freeze_divs ("../",$permission);  ?>
	<div align="center">
		<div style="width:500px; height:60px" align="center">
           <h1>Users Approval Form</h1>
        </div>
		<form name="changepasswd_1" id="changepasswd_1" autocomplete="off">
            <fieldset style="width:500px;">
            <div style="width:100%; float:left;" align="center">
				<legend style="text-align:center">List of Request</legend>
                </div>
				<div style="width:100%; float:left;" align="center">
					<table cellspacing="3" border="1" >
						<tr>
							<th border="1">ID</th>
							<th>company Name</th>
                            <th>type</th>
                            <th> Show new From</th>
						</tr>
						<tr>
							<td>0001</td>
							<td></td>
                            <td><?echo create_drop_down( "approval_type", 110, $approval_type,"", "", "", 1, "" ); ?></td>
							<td><input type="submit" onClick="" value="show"></td>
								 
							
						</tr>
						<tr>
							<td>0002</td>
							<td></td>
                            <td></td>
							<td><input type="submit" onClick="" value="show"></td>
						</tr>
						<tr>
							<td>0003</td>
							<td></td>
                            <td></td>
							<td><input type="submit" onClick="" value="show"></td>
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
    
    <!--nkmkjkk-->
    <body   onLoad="set_hotkey()">
	<div align="center">
		<? echo load_freeze_divs ("../",$permission);  ?>
		<form name="userpriv_1" id="userpriv_1" autocomplete="off">
			<fieldset style="width:1024px;">
				<legend>Select user and module</legend>
				<table width="100%">
					<tr>
						<td width="150">User ID</td>
						<td width="220">
							<? 
                                echo create_drop_down( "cbo_user_name", 250, "select user_name,id from user_passwd where valid=1 order by user_name ASC",'id,user_name', 1, '--- Select User ---', 0, "" );
                            ?>
							 
						</td>
						<td width="150">Main Module Name</td>
						<td>
							<? 
                                echo create_drop_down( "cbo_main_module", 250, "select main_module,m_mod_id from main_module where status=1 order by main_module",'m_mod_id,main_module', 1, '--- Select Module ---', 1, "load_drop_down( 'requires/user_priviledge_controller', document.getElementById('cbo_user_name').value+'_'+this.value, 'load_priviledge_list', 'load_priviledge' )" );
                            ?>
          
						</td>
					</tr>
                    <tr> 
                    	<td colspan="4" height="20"></td>
                    </tr>
                    <tr> 
                    	<td colspan="4" id="load_priviledge"></td>
                    </tr>
				</table>
			</fieldset>
		</form>
	</div>
</body>
    <br>
    <div style="width:auto;" align="left">
     <? echo load_freeze_divs ("../",$permission);  ?>
    	<form name="usercreationform_1" id="usercreationform_1" autocomplete="off">
				<fieldset style="width:200px;float:left;">
					
					<div style="width:100%;"  align="center">
                    <legend style="text-align:center"> Display</legend>
                    <div style="width:100%;"  align="center">
                    <legend style="text-align:center">Admin info</legend>
                    </div>
                    <div style="width:100%;"  align="center">
                    <legend style="text-align:center">Field Edit</legend>
                    </div>
                    </div>
				</fieldset>
               
             	<fieldset style="width:200px;float:left;">
					<legend style="text-align:center">New admin create</legend>
					<div style="width:100%;"  align="center">
						<table width="80%">
							<tr>
								<td>User ID</td>
								<td>
									 
										<input type="text" name="txt_us_user_id" tabindex="2" id="txt_us_user_id" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
                                
							</tr>
                            <tr>
								<td>Position</td>
								<td>
									<select name="cbo_us_gender_level" id="cbo_us_gender_level" class="combo_boxes" tabindex="5" style="width:232px" >
										<option value="0">-- Select --</option>
										<option value="1">Admin</option>
										<option value="2">Programer</option>
										<option value="3"></option>
									</select>
								</td>
							</tr>
							<tr>
							<tr>
								<td>First Name</td>
								<td>
									 
										<input type="text" name="txt_us_first_name" tabindex="2" id="txt_us_first_name" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							<tr>
								<td>Last Name</td>
								<td>
									 
										<input type="text" name="txt_us_last_name" tabindex="2" id="txt_us_last_name" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							<tr>
								<td>Gender</td>
								<td>
									<select name="cbo_us_gender_level" id="cbo_us_gender_level" class="combo_boxes" tabindex="5" style="width:232px" >
										<option value="0">-- Select --</option>
										<option value="1">Male</option>
										<option value="2">Female</option>
										<option value="3">Other</option>
									</select>
								</td>
							</tr>
							<tr>
								<td>Title</td>
								<td>
									 
										<input type="text" name="txt_us_title" tabindex="2" id="txt_us_title" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							<tr>
								<td>Office</td>
									 	<td>
									<select name="cbo_us_office" id="cbo_us_office" class="combo_boxes" tabindex="5" style="width:232px" >
										<option value="0">-- Select --</option>
										<option value="1">Chittagong office</option>
										<option value="2">Dhaka head office</option>
										<option value="3">Khulna office</option>
                                        <option value="4">Rajshahi office</option>
									</select>
								</td>								 
							</tr>
							<tr>
								<td>Location</td>
								<td>
									 
										<input type="text" name="txt_us_location" tabindex="2" id="txt_us_location" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							<tr>
								<td>Mobile</td>
								<td>
									 
										<input type="text" name="txt_us_mobile" tabindex="2" id="txt_us_mobile" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							<tr>
								<td>Email</td>
								<td>
									 
										<input type="email" name="txt_us_email" tabindex="2" id="txt_us_email" class="text_boxes" style="width:220px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
									 
									 
								</td>
							</tr>
							  <tr>
								<td style="float:left;" width="150" height="25"  valign="left" class="image_uploader"   onClick="file_uploader ( '../', document.getElementById('update_id').value,'', 'user_info', 0 ,0)" align="center"><strong>New Admin</strong></td>
								<td  width="100" height="25"  valign="left" class="image_uploader"  onClick="file_uploader ( '../', document.getElementById('update_id').value,'', 'user_info', 0 ,0)" align="center"><strong><input type="submit" onClick="" value="save"></strong> 
								</td>
							</tr>
						</table>
					</div>
				</fieldset>

<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>






