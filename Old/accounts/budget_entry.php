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

function fnc_budget_entry( operation )
{
	if (form_validation('cbo_company_name*cbo_account_period*txt_ac_code*cbo_calculation_method','Company Name*Accounting Period*Account Code*Calculation Method')==false) 
	{
		return;
	}
	else
	{
		if (document.getElementById('cbo_calculation_method').value==4 || document.getElementById('cbo_calculation_method').value==5)
		{
			if(document.getElementById('cbo_distribution_method').value==0) 
			{
				$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
				 { 
					$(this).html('Please Select Distribution Method.').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
				 });
				return;
			}
			
			if((document.getElementById('txt_increased_value').value*1)<1) 
			{
				$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
				 { 
					$(this).html('Please Enter a valid increment amount.').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
				 });
				return;
			}
		}
		var data3='';
		for( var i=1; i<=12; i++)
		{
			data3+=get_submitted_data_string('txt_current_budget_'+i+'*period_id_'+i,"../../");
		}
		var data="action=save_update_delete&operation="+operation+ data3 +
		get_submitted_data_string('cbo_company_name*cbo_account_period*txt_ac_code*cbo_calculation_method*cbo_distribution_method*txt_increased_value*txt_ac_code_id*update_id',"../../");
		freeze_window(operation);
		http.open("POST","requires/budget_entry_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send( data );
		http.onreadystatechange = fnc_budget_entry_reponse;
	}
}

function fnc_budget_entry_reponse()
{
	if(http.readyState == 4)
	{
		var reponse=trim(http.responseText).split('**');
		//alert (reponse); return;
		if (reponse[0].length>2) reponse[0]=10;
		show_list_view( document.getElementById('cbo_account_period').value+'_'+document.getElementById('cbo_company_name').value,'populate_budget_list','populate_budget_list','requires/budget_entry_controller','');
		show_msg(reponse[0]);
		set_button_status(0, permission, 'fnc_chart_of_ac',1);
		 release_freezing();
	}
}
 
function openmypage(page_link,title)
{
	if (document.getElementById('cbo_account_period').value==0)
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Please Select account period.').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);

		 });
		return;
	}
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0] //Access the form inside the modal window
		var theemail=this.contentDoc.getElementById("id_field");
		freeze_window(5);
		get_php_form_data(theemail.value,"load_php_data_form_accode", "requires/budget_entry_controller" );
		release_freezing();
	}
}

function budget_distribution_process( id )
{
	//cbo_calculation_method cbo_distribution_method txt_increased_value
	var ids=(id*1)+1;
	
	//$account_calculation_method=array(1=>"Copy same amount",2=>"Previous Trend",3=>"Same as previous year",4=>"Increase by fixed %",5=>"Increase by fixed amount");
	//$account_distribution_method=array(1=>"Apply to next all month",2=>"Two month same",3=>"Three month same",4=>"Six month same");
 	if(document.getElementById('cbo_calculation_method').value==1)
	{
		for(var i=ids; i<13;  i++)
			document.getElementById('txt_current_budget_'+i).value=document.getElementById('txt_current_budget_'+id).value; 
	}
	else if(document.getElementById('cbo_calculation_method').value==2)
	{
		for(var i=ids; i<13;  i++)
			document.getElementById('txt_current_budget_'+i).value=document.getElementById('txt_current_budget_'+id).value; 
	}
	else if(document.getElementById('cbo_calculation_method').value==3)
	{
		for(var i=ids; i<13;  i++)
			document.getElementById('txt_current_budget_'+i).value=document.getElementById('txt_current_budget_'+id).value; 
	}
	else if(document.getElementById('cbo_calculation_method').value==4 || document.getElementById('cbo_calculation_method').value==5)
	{
		if(document.getElementById('cbo_distribution_method').value==0)
		{
			$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
			 { 
				$(this).html('Please select Distribution Menthod').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
			 });
			return;
		}
		else if(document.getElementById('cbo_distribution_method').value==1) pgap=1; 
		else if(document.getElementById('cbo_distribution_method').value==2) pgap=2; 
		else if(document.getElementById('cbo_distribution_method').value==3) pgap=3; 
		else pgap=6;
		
		var amount=document.getElementById('txt_current_budget_'+id).value;
		
		var k=1;
		for(var i=ids; i<13;  i++)
		{
			if (k==pgap)
			{
				k=0;
				if (document.getElementById('cbo_calculation_method').value==4) amount = ((amount*document.getElementById('txt_increased_value').value)/100)+(amount*1);
				if(document.getElementById('cbo_calculation_method').value==5)  amount= ((amount*1)+(document.getElementById('txt_increased_value').value*1));
			}
			document.getElementById('txt_current_budget_'+i).value=Math.round(amount,0); //document.getElementById('txt_current_budget_'+id).value; 
			k++;
		}
	}
	math_operation( 'txt_current_total', 'txt_current_budget_', '+', 12)
}
function show_load_chart_of_account(data)
{
	var dd=data.split("_");
	show_list_view(dd[2],'populate_budget_periods','populate_budget_periods','requires/budget_entry_controller','');
	get_php_form_data(data,"load_php_data_form_accode", "requires/budget_entry_controller" );
	set_button_status(1, permission, 'fnc_budget_entry',1);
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
					echo create_drop_down( "cbo_company_name", 160,"select id,company_name from lib_company where status_active=1 and is_deleted=0 order by company_name","id,company_name", 1, "-- Select --",$selected,"load_drop_down( 'requires/budget_entry_controller', this.value, 'load_drop_down_acc_period', 'period_td' )");
				?>
            </td> 
            <td>Accounting Year</td> 
            <td id="period_td">
				<?php 
					echo create_drop_down( "cbo_account_period", 160,$blank_array,"", 1, "-- Select --",$selected,"");
				?>
            </td>
            <td>Accounting Code</td> 
            <td>
            	<input type="hidden" id="txt_ac_code_id" name="txt_ac_code_id">
				 <input name="txt_ac_code" type="text"  class="text_boxes_numeric" id="txt_ac_code" readonly placeholder="Double Click" style="width:150px" onDblClick="openmypage('requires/budget_entry_controller.php?action=chart_of_account_popup','A/C Code')" />
            </td>  
        </tr>
        <tr>
        	<td>Code Description</td> 
            <td><input name="txt_ac_description" type="text"  class="text_boxes" id="txt_ac_description" disabled style="width:150px"/> 
            </td> 
            <td>Statement Type</td> 
            <td >
				<input name="txt_statement_type" type="text"  class="text_boxes" id="txt_statement_type" disabled style="width:150px"/> 
            </td>
            <td>Main Group</td> 
            <td>
				 <input name="txt_main_group" type="text"  class="text_boxes" id="txt_main_group" disabled style="width:150px"/> 
            </td>  
            
   

        </tr>
        <tr>
        	<td>Sub Group</td> 
            <td>
            	<?php 
					echo create_drop_down( "cbo_sub_group", 160,"select id,sub_group from lib_account_group where status_active=1 and is_deleted=0 order by sub_group","id,sub_group", 1, "-- Select --",$selected,'',1);
				?> 
             
            </td> 
            <td>Cost Center Based</td> 
            <td>
            	<?php 
					echo create_drop_down( "cbo_cost_center_based", 160, $yes_no,'', 1, '','',0,1); ?> 
				 
            </td>
            <td>Calculation Method</td> 
            <td>
				<?
					echo create_drop_down( "cbo_calculation_method", 160, $account_calculation_method,"0", 1, "-- Select --", $selected, "get_php_form_data(this.value,'check_calculation_method', 'requires/budget_entry_controller' );" ); 
				?>
            </td>
        </tr>
        <tr>
        	<td>Distribution Method</td> 
            <td><? echo create_drop_down( "cbo_distribution_method", 160, $account_distribution_method,"0", 1, "-- Select --", $selected, "",1 ); ?>
            </td> 
            <td>Increase Value</td> 
            <td id="">
				 <input name="txt_increased_value" type="text"  class="text_boxes_numeric" id="txt_increased_value" disabled style="width:150px"/> 
            </td>
            <td></td> 
            <td>
				
            </td>  
        </tr>
        <tr>
            <td colspan="6" align="center" valign="top" height="15">  
            </td>
        </tr>
        
        <tr>
            <td colspan="6" align="center" valign="top" id="populate_budget_periods">  
            </td>
        </tr>
        
        <tr>
            <td colspan="6" align="center" height="35" valign="middle" class="button_container">
            <input type="hidden" id="update_id" name="update_id">
			<? 
				echo load_submit_buttons( $permission, "fnc_budget_entry", 0,0,"",1);//reset_form('chartofaccount_1','','')
			?> </td>
        </tr>
        <tr>
            <td colspan="6" align="center" height="20" valign="top">  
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