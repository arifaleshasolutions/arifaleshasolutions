<?
/*
Created by		:	Monir
Creation date 	: 	07-10-2015


*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;

//--------------------------------------------------------------------------------------------------------------------

echo load_html_head_contents("User Requisition Approval","../", 1, 1, $unicode,1,1); 
?>	

<script>
var permission='<? echo $permission; ?>';
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";
$('#txt_pass_id').focus(); 

  	
function app_request(operation)
{
	
	if (form_validation('user_name*ur_pass*ur_con_pass','User ID*password*con. password')==false)
	{
		return;
	}
		
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('user_name*ur_pass*ur_con_pass',"../");
		
		freeze_window(operation);
		http.open("POST","requires/user_requisition_approval_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_user_requisition_reponse;
}

function fnc_user_requisition_reponse()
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



</script>
</head>

<body onLoad="set_hotkey();">
    <div style="width:100%; border-radius:10px" align="center">
    <? echo load_freeze_divs ("../../",$permission); ?><br />   
   <fieldset style="width:780px; margin-left:50px">
    <table>
      <tr>
        <td> <fieldset style="width:750px;">		
        <form name="pending_request_1" id="pending_request_1" autocomplete="off" >
            <div style="width:680px; margin:0 auto">
            <?
            //function create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn )
            
            $sql="select request_id,request_first_name,request_last_name,request_email from  user_requisition";
			
			
            echo create_list_view("list_view","Request Id,First Name,Last Name,Email","150,150,150","650","230",0,$sql,"get_php_form_data","request_id","'action_for_ctlr'",1,'',$blank, 'request_id,request_first_name,request_last_name,request_email',"requires/user_requisition_approval_controller",'setFilterGrid("list_view",-1);','0,0,0') ;	
            ?>
            </div>
        </form>  
    </fieldset>
	</div>      
		<div style="width:auto;" align="center">
		<fieldset  style="width:550px; margin-top:5px; margin-left:50px">
		<form name="userrequisitionapproval_1" id="userrequisitionapproval_1" autocomplete="off">
		<legend>Approval Form</legend>
		<div style="width:100%;"  align="center">
        <table width="100%">
          <tr>
          <td>User Id</td>
          <td>
          <input type="text" name="user_name" tabindex="2" id="user_name" class="text_boxes" style="width:120px">
          </td>
          </tr>
          <tr>
          <td>Password</td>
          <td>
          <input type="password" name="ur_pass" tabindex="2" id="ur_pass" class="text_boxes" style="width:120px">
          </td>
          </tr>
          <tr>
          <td>Con. Password</td>
          <td>
          <input type="password" name="ur_con_pass" tabindex="2" id="ur_con_pass" class="text_boxes" style="width:120px" >
          </td><td><input type="button" value="Approve" name="show" id="show" class="formbutton" style="width:100px" onClick="app_request()"/></td>
          </tr>
      </table>
		     </div>
		</form>
		</fieldset> 
		</div>  </td>
      </tr>
      <tr>
      <td><?
	  //create_drop_down( $field_id, $field_width, $query, $field_list, $show_select, $select_text_msg, $selected_index, $onchange_func, $is_disabled, $array_index, $fixed_options, $fixed_values, $not_show_array_index, $tab_index, $new_conn, $field_name );
	  
	
 
	  echo create_drop_down("cbo_user_requisition","200","select * from user_requisition","id,request_email",1,"---select---",'9','myFunction()');
	  
	  
	  
	  ?>
      
<script>
function myFunction() {
    var x = document.getElementById("cbo_user_requisition").value;
    document.getElementById("demo").innerHTML = "You selected: " + x;
	
	if(x){
		alert("You Have Selected:" + x);
	}
}

</script>
<p id="demo"></p>
	  </td>
      </tr>
    </table>
   </fieldset>
   <?php
 
 echo add_time($event_time,15);
   ?>
</body>  
<script src="../includes/functions_bottom.js" type="text/javascript"></script> 
</html>
