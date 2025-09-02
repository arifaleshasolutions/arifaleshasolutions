<?
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------

echo load_html_head_contents("User Creation","../", 1, 1, $unicode,'','');
?>

<script language="javascript">
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  	 

var permission='<? echo $permission; ?>';

function openmypage(page_link,title)
{
	if (title=="Company Selection")
		var data=document.getElementById('cbo_unit_name').value;
	else
		var data= document.getElementById('cbo_user_buyer').value;
		
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link+"&data="+data, title, 'width=630px,height=330px,center=1,resize=0,scrolling=0',' ')
	
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
		var order_id=this.contentDoc.getElementById("txt_selected_id")
		var order_no=this.contentDoc.getElementById("txt_selected") //Access form field with id="emailfield"
		if (title=="Company Selection")
		{
			document.getElementById('cbo_unit_name_show').value=order_no.value;	
			document.getElementById('cbo_unit_name').value=order_id.value;	
		}
		else
		{
			document.getElementById('cbo_user_buyer_show').value=order_no.value;	
			document.getElementById('cbo_user_buyer').value=order_id.value;	
		}
		 
	}
}
function fnc_user_creation(operation)
{
	if (form_validation('txt_request_user_id*txt_request_first_name*txt_request_last_name*txt_request_telephone*txt_request_email*cbo_request_office_level*txt_us_user_id*txt_us_first_name*txt_us_last_name*cbo_us_gender_level*txt_us_title*cbo_us_office*txt_us_location*txt_us_mobile*txt_us_email*txt_admin_user_id*txt_admin_start_date*cbo_admin_ac_level','User ID*First Name*Last Name*Mobile*Email*Office*Info User ID*First Name*Last Name*Gender*Title*Office*Location*Mobile*Email*User ID*Start Date*Account Type')==false)
	{
		return;
	}
	else if (trim(document.getElementById('txt_passwd').value)!=trim(document.getElementById('txt_conf_passwd').value))	
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Password and Confirm Password Should be Same.').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
			 document.getElementById('txt_conf_passwd').focus();
		 });
	}
	else
	{
		eval(get_submitted_variables('txt_user_id*txt_passwd*txt_full_user_name*cbo_designation*cbo_user_level*cbo_user_buyer*cbo_data_level_sec*cbo_unit_name*txt_ip_addres*txt_exp_date*cbo_user_sts*update_id'));
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('txt_user_id*txt_passwd*txt_full_user_name*cbo_designation*cbo_user_level*cbo_user_buyer*cbo_data_level_sec*cbo_unit_name*txt_ip_addres*txt_exp_date*cbo_user_sts*update_id',"../");
		//alert(data);return;
		freeze_window(operation);
		http.open("POST","requires/user_creation_controller.php",true);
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
		//alert(http.responseText);release_freezing();return;
		//if (reponse[0].length>2) reponse[0]=10;
		if(reponse[0]==0 || reponse[0]==1)
		{
			show_msg(reponse[0]);
			release_freezing();
			set_button_status(0, permission, 'fnc_user_creation',1);
		}
		else if(reponse[0]==2)
		{
			show_msg(reponse[0]);
			reset_form('usercreationform_1','','','','','');
			release_freezing();
		}
		else
		{
			show_msg(reponse[0]);
			release_freezing();
		}
		
	}
}
</script>
     
</head>

<body onLoad="set_hotkey()">
	 <div style="width:auto;" align="center">
     <? echo load_freeze_divs ("../",$permission);  ?>
    	<form name="usercreationform_1" id="usercreationform_1" autocomplete="off">
				<fieldset style="width:200px;">
					<legend> User Registration form</legend>
                    <table width="100%">
                    	<tr>
                        	<td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> Requsition member</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="250">
                                <tr>
                                    <td>User ID</td>
                                    <td>
                                         
                                            <input type="text" name="txt_request_user_id" tabindex="2" id="txt_request_user_id" class="text_boxes" style="width:120px" onBlur= "get_php_form_data( this.value, 'populate_user_info', '../tools/requires/user_creation_controller' )" />
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>First Name</td>
                                    <td>
                                         
                                            <input type="text" name="txt_request_first_name" tabindex="2" id="txt_request_first_name" class="text_boxes" style="width:120px">
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>Last Name</td>
                                    <td>
                                         
                                            <input type="text" name="txt_request_last_name" tabindex="2" id="txt_request_last_name" class="text_boxes" style="width:120px">
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>Telephone</td>
                                    <td>
                                         
                                            <input type="text" name="txt_request_telephone" tabindex="2" id="txt_request_telephone" class="text_boxes" style="width:120px" >
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>
                                         
                                            <input type="text" name="txt_request_email" tabindex="2" id="txt_request_email" class="text_boxes" style="width:120px" >
                                         
                                         
                                    </td>
                                </tr>
    
                                <tr>
                                    <td>Office</td>
                                    <td>
                                    	<? 
											echo create_drop_down( "cbo_request_office_level", 132, "select id, company_name from lib_company", "id,company_name", "", 1, "" );
										?>	
                                         
                                    </td>
                                </tr>
    
                            </table>
                        </div>
                    			</fieldset>
                            </td>
                            <td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> User Info</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="250">
                                <tr>
                                    <td>User ID</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_user_id" tabindex="2" id="txt_us_user_id" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>First Name</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_first_name" tabindex="2" id="txt_us_first_name" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Last Name</td>
                                    <td> 
                                            <input type="text" name="txt_us_last_name" tabindex="2" id="txt_us_last_name" class="text_boxes" style="width:220px" >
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
                                         
                                            <input type="text" name="txt_us_title" tabindex="2" id="txt_us_title" class="text_boxes" style="width:220px" >	 
                                    </td>
                                </tr>
                                <tr>
                                    <td>Office</td>
                                            <td>
                                        <? 
											echo create_drop_down( "cbo_request_office_level", 132, "select id, company_name from lib_company", "id,company_name", "", 1, "" );
										?>	
                                    </td>								 
                                </tr>
                                <tr>
                                    <td>Location</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_location" tabindex="2" id="txt_us_location" class="text_boxes" style="width:220px" >
                                    </td>
                                </tr>
                                <tr>
                                    <td>Mobile</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_mobile" tabindex="2" id="txt_us_mobile" class="text_boxes" style="width:220px">
                                         
                                         
                                    </td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>
                                         
                                            <input type="text" name="txt_us_email" tabindex="2" id="txt_us_email" class="text_boxes" style="width:220px">
                                         
                                         
                                    </td>
                                </tr>
                                  <tr>
                                  		<td colspan="2" align="center">
                                        	<table width="80%">
                                            	<tr>
                                                	<td width="50%" class="image_uploader"   onClick="file_uploader ( '../', document.getElementById('update_id').value,'', 'user_info', 0 ,0)" align="center"><strong>CLICK TO ADD IMAGE</strong> </td>
                                                    <td width="50%" class="image_uploader"   onClick="file_uploader ( '../', document.getElementById('update_id').value,'', 'user_info', 0 ,0)" align="center"><strong>CLICK TO ADD IMAGE</strong> </td>
                                                </tr>
                                             </tr>
                                         </td>
                                         </table>
    
                            </table>
                        </div>
                    			</fieldset>
                            </td>
                            </td>

                          <td width="33%" align="center" valign="top">
                            	<fieldset style="width:95%;">
								<legend> Admin/Privilege</legend>
                                    <div style="width:100%;"  align="center">
                            <table width="250">
                                    	<tr>
                                    <td width="100">User ID</td>
                                    <td>
                                         
                                            <input type="text" name="txt_admin_user_id" tabindex="2" id="txt_admin_user_id" class="text_boxes" style="width:100px">
                                         
                                         
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>Start Date</td>
                                    <td>
                                         
                                        <input type="text" size="12" name="txt_admin_start_date" id="txt_admin_start_date" tabindex="8" class="datepicker"  style="width:100px"/>									 
                                         
                                    </td>
                                </tr>
                                    <tr>
                                    <td>Account type</td>
                                    <td>
                                        <select name="cbo_admin_ac_level" id="cbo_admin_ac_level" class="combo_boxes" tabindex="5" style="width:110px" >
                                            <option value="0">-- Select --</option>
                                            <option value="1">General User</option>
                                            <option value="2">Admin User</option>
                                            <option value="3">Demo User</option>
                                            <option value="4">Buyer User</option>
                                        </select>
                                    </td>
                                </tr>
                                
                                
                                    <tr>
                                    <td>Make AC similar existing AC</td>
                                    <td>
                                         
                                            <input type="text" name="txt_admin_make_ac_exis_ac" tabindex="2" id="txt_admin_make_ac_exis_ac" class="text_boxes" style="width:100px" >
                                         
                                         
                                    </td>
                                </tr>
                            
                                   
                            </table>
                        </div>
                    			</fieldset>
                            </td>
                            </td>
                        
                        <tr>
                        	<td colspan="3" align="center" class="button_container">
                             <? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1','','')",1) ; ?>
                            </td>
                        </tr>

                    </fieldset>
                         </div>
                        <tr>
                        	<td colspan="3" align="center">
                            	<fieldset style="width:95%;">
								<legend>Pending Requisition List</legend>
                             <?   
                        $companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
$arr=array(0=>$companyarr);
$sql="select id,company_id,store_location,store_name from  lib_store_location where is_deleted=0";
echo create_list_view("list_view", "Company Name,Location Name,Store Name","150,150","500","230",0, $sql , "get_php_form_data", "id", "'test'", 1, "company_id,0,0", $arr, "company_id,store_location,store_name", "requires/change_password_controller",'setFilterGrid("list_view",-1);','0,0,0') ;	
	
                         //echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1','','')",1) ; ?>
                         </fieldset>
                            </td>
                        </tr>
                        
                    </table>
                     
				</fieldset>
                 

             <div>
			<p style="float:left;background-color:#96B6E0;text-align:center;margin-top:5px;" height="30"> <input type="hidden" name="update_id" id="update_id"/> 
									
			</p>
			</div>
		</form>
        </div><br>

       
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>