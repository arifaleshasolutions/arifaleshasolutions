<?
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
//function load_html_head_contents($title, $path, $filter, $popup, $unicode, $multi_select, $am_chart)
echo load_html_head_contents("User Creation","../", $filter, 1, $unicode,'','');
 
?>
<script language="javascript">
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";  
	var permission='<? echo $permission; ?>';
	
function fnc_user_creation( operation )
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
        </div>
		  <table>
			  <tr>
				  <td colspan="3" align="center">
				  <fieldset style="width:95%;">
				  <legend>Pending Requisition List</legend>
				  <?   
				  $companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
				  $arr=array (1=>$companyarr);
				  
				  //function create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn)
				  
				  echo  create_list_view ( "list_view", "Store Name,Company Name,Location Name", "150,150","510","220",0, "select id,store_name,company_id,store_location from  lib_store_location where is_deleted=0", "get_php_form_data", "id", "'load_php_data_to_form'", 1, "0,company_id,0", $arr , "store_name,company_id,store_location", "../general_info/requires/store_location_controller", 'setFilterGrid("list_view",-1);' ) ;
				  
				   ?>
				  </fieldset>
				  </td>
			  </tr>
		  </table>
          <?
		  //function load_submit_buttons( $permission, $sub_func, $is_update, $is_show_print, $refresh_function, $btn_id, $is_show_approve)
				  //function reset_form( forms, divs, fields, default_val, extra_func, non_refresh_ids
				  
				  //echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1','','')",1,1) ;	
				  ?>							 
						

<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>






