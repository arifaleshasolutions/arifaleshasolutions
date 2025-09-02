<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Knit Garments Order Entry
				
Functionality	:	
JS Functions	:
Created by		:	Mahbub 
Creation date 	: 	10-07-2014
Updated by 		: 	Mahbub 	(Creating print report)
Update date		: 	10-07-2014   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../includes/common.php');
//include('../../includes/array_function.php');
//include('../../includes/common_functions.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;

//--------------------------------------------------------------------------------------------------------------------
//load_html_head_contents    ($title,$path,$filter, $popup, $unicode, $multi_select, $am_chart)
echo load_html_head_contents("Global User Options","../", 1, 1, $unicode,1,1); 
?>	

<script>
var permission='<? echo $permission; ?>';
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";
$('#txt_pass_id').focus(); 

  function fnc_user_creation(operation)
{
	//alert('success');
	if (form_validation('cbo_user_name*Restrict_Login_To_Pc*User_Will_Have_Network*User_Will_Have_Page*User_Will_Have_Chat_Option*User_Will_Have_Notification_Option*txt_company_name*txt_location_name*txt_store_name','User ID*why not flup*cbo_user_name*Restrict_Login_To_Pc*User_Will_Have_Network*User_Will_Have_Page*User_Will_Have_Chat_Option*User_Will_Have_Notification_Option*txt_company_name*txt_location_name*txt_store_name')==false)
	{
		return;
	}
		
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('cbo_user_name*Restrict_Login_To_Pc*User_Will_Have_Network*User_Will_Have_Page*User_Will_Have_Chat_Option*User_Will_Have_Notification_Option*txt_company_name*txt_location_name*txt_store_name',"../");
		
		freeze_window(operation);
		http.open("POST","requires/global_user_options_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_user_creation_reponse;
}

function fnc_user_creation_reponse()
{
	if(http.readyState == 4) 
	{
		alert(http.responseText);
		var reponse=trim(http.responseText).split('**');
		/*if(reponse[0]==15) 
		{ 
			 setTimeout('fnc_yarn_count_info( 0 )',8000); 
		}
		else
		{
			if (reponse[0].length>2) reponse[0]=10;
			
			show_msg(reponse[0]);
			show_list_view(reponse[1],'search_list_view','yarn_count_list_view','../item_details/requires/yarn_count_controller','setFilterGrid("list_view",-1)');
			reset_form('yarncountinfo_1','','');
			set_button_status(0, permission, 'fnc_yarn_count_info',1);
			release_freezing();
		}*/
	}
}
	
// popup for WO/PI----------------------

function fnc_set_value(request_id,fname,lname)
{
	//alert("su..re");
	document.getElementById('txt_request_id').value=request_id;
	document.getElementById('txt_request_first_name').value=fname;
	document.getElementById('txt_request_last_name').value=lname;
		
	/*$('#txt_request_id').val(request_id);
	$('#txt_request_first_name').val(fname);
	$('#txt_request_last_name').val(lname);*/
}

</script>
</head>

<body onLoad="set_hotkey();">     
		<div style="width:auto;" align="center">
		<? echo load_freeze_divs ("../",$permission);  ?>
		
		<form name="usercreationform_1" id="usercreationform_1" autocomplete="off">
			<fieldset style="width:550px;">
				<legend>Global User Option</legend>
				<div style="width:100%; float:left;" align="center">
					<table>
						<tr>
							<td>User Name</td>
							 <td valign="top">
								<? 
                                echo create_drop_down( "cbo_user_name", 150, "select user_name,id from user_passwd where valid=1 order by user_name ASC",'id,user_name', 1, '--- Select User ---', 0, "" );
                            ?>
						</td>
							
						</tr>
						
						<tr>
							<td>Restrict Login To Pc</td>
							<td valign="top">
								<? echo create_drop_down( "Restrict_Login_To_Pc", 150, $yes_no, "", 1, "--- Select User ---",'','','' ); ?>
						
							</td>
						</tr> 
						<tr>
							 <tr>
							<td>User Will Have Network</td>
							<td valign="top">
								
                                     <? echo create_drop_down( "User_Will_Have_Network", 150, $yes_no, "", 1, "--- Select User ---",'','','' ); ?>
							</td>
						</tr> 
						<tr>
                        <tr>
							<td>User Will Home Page</td>
							<td valign="top">
								<? echo create_drop_down( "User_Will_Have_Page", 150, $yes_no, "", 1, "--- Select User ---",'','','' ); ?>
							</td>
						</tr> 
						<tr>
                        <tr>
							<td>User Will Have Chat Option</td>
							<td valign="top">
								<? echo create_drop_down( "User_Will_Have_Chat_Option", 150, $yes_no, "", 1, "--- Select User ---",'','','' ); ?>
							</td>
						</tr> 
						<tr>
                        <tr>
							<td>User Will Have Notification</td>
							<td valign="top">
								
                                   <? echo create_drop_down( "User_Will_Have_Notification_Option", 150, $yes_no, "", 1, "--- Select User ---",'','','' ); ?>
							</td>
						</tr> 
						<tr>
							<td colspan="2" align="center" style="padding-top:10px;">
                           <!--function load_submit_buttons( $permission, $sub_func, $is_update, $is_show_print, $refresh_function, $btn_id, $is_show_approve )--> 
                            	  <? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1','','')"); ?>
							</td>
						</tr>
					</table>
				</div>
			</fieldset>	

		</form>
	<!--............................................................................................-->	

		<form name="usercreationform_2" id="usercreationform_2" autocomplete="off">
		<fieldset  style="width:550px; margin-top:5px;">
		<legend>List Edit and Save</legend>
		<div style="width:100%;"  align="center">
		<table width="100%">
			<!--<tr>
			<td>Company Name</td>
			<td>
				<input type="text" name="txt_company_name" tabindex="2" id="txt_company_name" class="text_boxes" style="width:120px">
				</td>
			</tr>
			<tr>
			<td>Location Name</td>
			<td>
			
			<input type="text" name="txt_location_name" tabindex="2" id="txt_location_name" class="text_boxes" style="width:120px">
			
			
			</td>
			</tr>
			<tr>
			<td>Store Name</td>
			<td>
			
			<input type="text" name="txt_store_name" tabindex="2" id="txt_store_name" class="text_boxes" style="width:120px" >
			
			
			</td>
			</tr>-->
<tr>
			<td>request_id</td>
			<td>
				<input type="text" name="txt_request_id" tabindex="2" id="txt_request_id" class="text_boxes" style="width:120px">
				</td>
			</tr>
			<tr>
			<td>request_first_name</td>
			<td>
			
			<input type="text" name="txt_request_first_name" tabindex="2" id="txt_request_first_name" class="text_boxes" style="width:120px">
			
			
			</td>
			</tr>
			<tr>
			<td>request_last_name</td>
			<td>
			
			<input type="text" name="txt_request_last_name" tabindex="2" id="txt_request_last_name" class="text_boxes" style="width:120px" >
			
			
			</td>
			</tr>			
			<!--<tr>
			<td colspan="3" align="center" class="button_container">
			<?php /*?><? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_2','','')"); ?><?php */?>
			</td>
			</tr>-->
              <tr>
                <td colspan="2" align="center" style="padding-top:10px;">
               <!--function load_submit_buttons( $permission, $sub_func, $is_update, $is_show_print, $refresh_function, $btn_id, $is_show_approve )--> 
                      <? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_2','','')"); ?>
                </td>
            </tr>
	        </table>
            </div>
            
		</fieldset>      
		</form>
		<!--.................................................cdhgfjdgfdjhfju-->
		<?php /*?><form name="usercreationform_3" id="usercreationform_3" autocomplete="off">
		<fieldset  style="width:550px; margin-top:5px;">
		  <legend>List View</legend>
		<div style="width:100%;"  align="center">
			  
	            <?
				//function create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn )
				
				//$companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
				$companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
				
				//print_r($companyarr);
				
				$arr=array(0=>$companyarr);
				$sql="select id,store_name,company_id,store_location from  lib_store_location where is_deleted=0";
				//$sql="select id,store_name,company_id,store_location from  lib_store_location where is_deleted=0";
				echo create_list_view("list_view", "Company Name,Location Name,Store Name","150,150","500","230",0, $sql , "get_php_form_data", "id", "'save_update_delete'", 1, "company_id,0,0", $arr, "company_id,store_location,store_name", "requires/global_user_options_controller",'setFilterGrid("list_view",-1);','0,0,0') ;	
				
				?>
                  </div>
                </fieldset>      
		</form><?php */?>
       <!--glkjlghklggggggggggggggggggggggggggggggggggggggggg-->
		<form name="usercreationform_4" id="usercreationform_4" autocomplete="off">
            <fieldset  style="width:550px; margin-top:5px;">
                <legend>List View</legend>
                <div style="width:100%;"  align="center">
                <?
                $sql=sql_select("select request_id,request_last_name,request_first_name from user_requisition");
				//print_r($sql); 
                //echo create_list_view("list_view11", "Request Id,First Name,Last Name","150,150","500","230",0, $sql, "get_php_form_data", "request_id", "'load_php_data_to_form'", 1, '',$arr, 'request_id,request_first_name,request_last_name', "requires/global_user_options_controller",'setFilterGrid("list_view11",-1);','0,0,0') ;	
                ?>
                	<table class="rpt_table" border="1" rules="all">
                    	<thead>
                        	<th>request_id</th>
                            <th>request_first_name</th>
                            <th>request_last_name</th>
                        </thead>
                        <tbody>
                        <?
						foreach($sql as $row)
						{
							?>
                            <tr onClick="fnc_set_value('<?php echo $row[csf('request_id')]; ?>','<?php echo $row[csf('request_first_name')]; ?>','<?php echo $row[csf('request_last_name')]; ?>')"> 
                            	<td><?php echo $row[csf('request_id')]; ?></td>
                                <td><?php echo $row[csf('request_first_name')]; ?></td>
                                <td><?php echo $row[csf('request_last_name')]; ?></td>
                            </tr>
                            <?
						}
						?>	                        
                        </tbody>
                    </table>
                <?
				
				?>
                </div>
            </fieldset>      
		</form>
	</body>  
<script src="../includes/functions_bottom.js" type="text/javascript"></script> 
</html>
