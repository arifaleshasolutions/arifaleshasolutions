<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Knit Garments Order Entry
				
Functionality	:	
JS Functions	:
Created by		:	Ashraful 
Creation date 	: 	12-05-2014
Updated by 		: 	Kausar 	(Creating print report)
Update date		: 	11-01-2014	   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;

//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Yarn Receive Info","../", 1, 1, $unicode,1,1); 
?>	

<script>
var permission='<? echo $permission; ?>';
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";
$('#txt_pass_id').focus(); 

  	
// popup for WO/PI----------------------

function fnc_user_creation(){
	
	
	alert('Under Construction');
	
	
	}



</script>
</head>

<body onLoad="set_hotkey();">
	<div style="width:100%; border-radius:10px" align="center">
		<? /*echo load_freeze_divs ("../../",$permission);*/ echo "<h3 style='color:red'>User Approval Form</h3>";  ?><br />    		 
	    <!--<form name="frm_change_pass" id="frm_change_pass" autocomplete="off" >--> 
		    <div style="width:550px;">
			    <fieldset style="width:550px;">
			    <legend>Request Pending</legend>
	            <div align="right">
	              <?
				//function create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn )
				
				//$companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
				$companyarr=return_library_array( "select id, company_name from lib_company",'id','company_name');
				$arr=array(0=>$companyarr);
				$sql="select id,store_name,company_id,store_location from  lib_store_location where is_deleted=0";
				//$sql="select id,store_name,company_id,store_location from  lib_store_location where is_deleted=0";
				echo create_list_view("list_view", "Company Name,Location Name,Store Name","150,150","500","230",0, $sql , "get_php_form_data", "id", "'test'", 1, "company_id,0,0", $arr, "company_id,store_location,store_name", "requires/change_password_controller",'setFilterGrid("list_view",-1);','0,0,0') ;	
				
				?>
	              </div>
              </fieldset>
         </div>      
		<div style="width:auto;" align="center">
		<? //echo load_freeze_divs ("../",$permission);  ?>
		<form name="usercreationform_1" id="usercreationform_1" autocomplete="off">
		<fieldset  style="width:550px; margin-top:5px;">
		<legend>Edit and Approve</legend>
		<div style="width:100%;"  align="center">
		<table width="100%">
			<tr>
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
			</tr>
			
			
			<tr>
			<td colspan="3" align="center" class="button_container">
			<? echo load_submit_buttons( $permission, "fnc_user_creation", 0,0 ,"reset_form('usercreationform_1','','')"); ?>
			</td>
			</tr>
	        </table>
		</fieldset>
		</form>
		
		</div>  
			</body>  
<script src="../includes/functions_bottom.js" type="text/javascript"></script> 
</html>
