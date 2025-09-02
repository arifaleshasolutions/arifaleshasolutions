<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create chart of account
Functionality	:	
JS Functions	:
Created by		:	CTO 
Creation date 	: 	01.05.2013
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

$account_calculation_method=array(1=>"Copy same amount",2=>"Previous Trend",3=>"Same as previous year",4=>"Increase by fixed %",5=>"Increase by fixed amount");
$account_distribution_method=array(1=>"Apply to next all month",2=>"Two month same",3=>"Three month same",4=>"Six month same");
 $allocation_center=array(1=>"Location",2=>"Division",3=>"Department",4=>"Section");
 
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Budget Entry", "../",1, 1,$unicode,1,'');

	//$ac_code_length = return_field_value("ac_code_length","lib_company","id = ".$_SESSION['logic_erp']["user_id"]." and status_active = 1 and is_deleted=0");
?>	
<script>
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
var permission='<? echo $permission; ?>';

function fnc_budget_entry_dtls( operation )
{
	if (form_validation('cbo_company_name*cbo_account_period*cbo_allocation_type*budget_id','Company Name*Accounting Period*Allocation Type*Budget')==false) 
	{
		return;
	}
	else
	{
		 
		var data3='';
		var rowCount = $('#tble_budget_id tr').length-1;
		
		for( var i=1; i<=rowCount; i++)
		{
			data3+=get_submitted_data_string('center_id_'+i+'*txt_amount_'+i+'*update_id_'+i, "../../");
		}
		var data="action=save_update_delete&operation="+operation+ data3 + '&rowCount='+rowCount+
		get_submitted_data_string('cbo_company_name*cbo_account_period*cbo_allocation_type*budget_id*update_dtls_value',"../../");
		//freeze_window(operation);
		http.open("POST","requires/cost_center_budget_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send( data );
		http.onreadystatechange = fnc_budget_entry_dtls_reponse;
	}
}

function fnc_budget_entry_dtls_reponse()
{
	if(http.readyState == 4)
	{
		var reponse=trim(http.responseText).split('**');
		//alert (reponse); return;
		if (reponse[0].length>2) reponse[0]=10;
		//show_list_view( document.getElementById('cbo_account_period').value+'_'+document.getElementById('cbo_company_name').value,'populate_budget_list','populate_budget_list','requires/budget_entry_controller','');
		show_msg(reponse[0]);
		//set_button_status(0, permission, 'fnc_chart_of_ac',1);
		// release_freezing();
	}
}
  
function show_data_function(id,control,location)
{
	if(document.getElementById('cbo_allocation_type').value==0 || document.getElementById('cbo_company_name').value==0 || document.getElementById('cbo_account_period').value==0)
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		{ 
			$(this).html('Please select All parameter').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
		 });
		return;
	}
	
	show_list_view(id+"_"+document.getElementById('cbo_allocation_type').value+"_"+document.getElementById('cbo_company_name').value+"_"+document.getElementById('cbo_account_period').value,control,'show_load_cost_center',location);
}
 
</script>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../",$permission);  ?>
    
     <fieldset style="width:950px;height:auto;">
     <legend>Budget Entry</legend>
		<form name="budgetentry_1" id="budgetentry_1" autocomplete="off"> 

 	<table width="100%">
    	<tr>
        	<td>Company Name</td> 
            <td><?php 
					echo create_drop_down( "cbo_company_name", 160,"select id,company_name from lib_company comp where status_active=1 and is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select --",$selected,"load_drop_down( 'requires/cost_center_budget_controller', this.value, 'load_drop_down_acc_period', 'period_td' );document.getElementById('show_load_cost_center').innerHTML='';");
				?>
            </td> 
            <td>Accounting Year</td> 
            <td id="period_td">
				<?php 
					echo create_drop_down( "cbo_account_period", 160,$blank_array,"", 1, "-- Select --",$selected,"");
				?>
            </td>
            <td>Allocation Center</td> 
            <td>
            	<?php
					
					echo create_drop_down( "cbo_allocation_type", 160,$allocation_center,"", 1, "-- Select --",$selected,"");
				?> 
            </td>  
        </tr>
         
        <tr>
            <td colspan="6" align="center" valign="top" height="15">  
            </td>
        </tr>
        
        <tr>
            <td colspan="6" align="center" valign="top" id="show_load_cost_center">  
            </td>
        </tr>
        
        <tr>
            <td colspan="6" align="center" height="35" valign="middle" class="button_container">
            <input type="hidden" id="update_id" name="update_id">
			<? 
				echo load_submit_buttons( $permission, "fnc_budget_entry_dtls", 0,0,"",1);//reset_form('chartofaccount_1','','')
			?> </td>
        </tr>
        <tr>
            <td colspan="6" align="center" height="10" valign="top">  
            </td>
        </tr>
        <tr>
            <td colspan="6" align="center" valign="top" id="populate_budget_list">  
            </td>
        </tr>
    </table>
</form>
</fieldset>
</div>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>