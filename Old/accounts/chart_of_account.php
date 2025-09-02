
<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create chart of account
Functionality	:	
JS Functions	:
Created by		:	CTO 
Creation date 	: 	06.03.2013
Updated by 		: 		
Update date		: 		   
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
echo load_html_head_contents("Chart of Accounts", "../",1, 1,$unicode,1,'');

	//$ac_code_length = return_field_value("ac_code_length","lib_company","id = ".$_SESSION['logic_erp']["user_id"]." and status_active = 1 and is_deleted=0");
?>	
<script>
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
var permission='<? echo $permission; ?>';

function fnc_chart_of_ac( operation )
{
	var clength=document.getElementById('ac_code_length').value;
	var tlength=document.getElementById('txt_ac_code').value.length;
	if(clength !=tlength)
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Minimum Account Code Length '+clength).removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
		 });
		$('#txt_ac_code').focus(); 
		return;
	}
	else if (form_validation('cbo_applied_for*cbo_sub_group*txt_ac_code*cbo_restricted_user','Applied For*Account Subgroup*Account Code*Restricted User')==false)
	{
		return;
	}
	else
	{
		//eval(get_submitted_variables('cbo_applied_for*cbo_sub_group*txt_ac_code*txt_ac_description*cbo_control_ac*cbo_ac_nature*cbo_intercompany_ac*cbo_currency_name*cbo_restricted_user*cbo_income_sum_ac*cbo_origin_depri_ac*cbo_cost_center_based*cbo_status*mst_id*update_id'));
		
		var selected_company_id=document.getElementById('selected_company_id').value;
		data="action=save_update_delete&operation="+operation+"&cbo_applied_for='"+selected_company_id+"'"+get_submitted_data_string('cbo_sub_group*txt_ac_code*txt_ac_description*cbo_control_ac*cbo_ac_nature*cbo_intercompany_ac*cbo_currency_name*cbo_restricted_user*cbo_income_sum_ac*cbo_origin_depri_ac*cbo_cost_center_based*cbo_status*update_id',"../../");
		//alert (data);return;
		freeze_window(operation);
		http.open("POST","requires/chart_of_account_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_chart_of_ac_reponse;
	}
}

function fnc_chart_of_ac_reponse()
{
	if(http.readyState == 4)
	{
		var reponse=trim(http.responseText).split('**');
		//alert (reponse); return;
		if (reponse[0].length>2) reponse[0]=10;
		document.getElementById('ac_code').value=reponse[1];
		document.getElementById('update_id').value=reponse[0];
		show_msg(reponse[0]);
		set_button_status(0, permission, 'fnc_chart_of_ac',1);
		release_freezing();
	}
}

function fnc_sub_ac_head( operation )
{
	if (form_validation('txt_ac_code*txt_description*update_id','Account Code*Account details code*Description*Mst Info')==false)
	{
		return;
	}
	else
	{
		//eval(get_submitted_variables('ac_code*txt_description*update_id'));
		data="action=save_update_delete_dtls&operation="+operation+get_submitted_data_string('txt_code_dtls*txt_description*txt_ac_code*update_id*update_id_dtls',"../../");
		//alert (data);return;
		freeze_window(operation);
		http.open("POST","requires/chart_of_account_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_sub_ac_head_reponse;
	}
}

function fnc_sub_ac_head_reponse()
{
	if(http.readyState == 4) 
	{
		var reponse=trim(http.responseText).split('**');
		//alert (reponse[1]);return;
		if (reponse[0].length>2) reponse[0]=10;
		show_msg(reponse[0]);
		show_list_view(reponse[1],'sub_ac_head_list_view','sub_ac_head_list_view','requires/chart_of_account_controller','setFilterGrid("list_view",-1)');
		//set_button_status(1, permission, 'fnc_sub_ac_head',2);
		release_freezing();
	}
}

function openmypage(page_link,title)
{
	if(document.getElementById('cbo_applied_for').value=="")
	{
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Please Select Company Name').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
		 });
		return;
	}
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0] //Access the form inside the modal window
		var theemail=this.contentDoc.getElementById("id_field");
		//alert (theemail.value);return;
		freeze_window(5);
		 get_php_form_data(theemail.value,"load_php_data_form_accode", "requires/chart_of_account_controller" );
		var ac_code=document.getElementById('txt_ac_code').value;
		show_list_view(ac_code,'sub_ac_head_list_view','sub_ac_head_list_view','requires/chart_of_account_controller','setFilterGrid("list_view",-1)');
		set_button_status(1, permission, 'fnc_chart_of_ac',1);
		release_freezing();
	}
}

function openmypage_appliedfor(page_link,title)
{
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=320px,height=250px,center=1,resize=0,scrolling=0','')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0] //Access the form inside the modal window
		var txt_selected_id=this.contentDoc.getElementById("txt_selected_id");
		var txt_selected=this.contentDoc.getElementById("txt_selected");
		var txt_attach_id=this.contentDoc.getElementById("txt_attach_id");
		
		document.getElementById('cbo_applied_for').value= txt_selected.value;
		document.getElementById('selected_company_id').value= txt_selected_id.value; 
		document.getElementById('ac_code_length').value= txt_attach_id.value; 
		document.getElementById('txt_ac_code').maxLength=txt_attach_id.value;
	}
}
 
function minimum_length_validation( code )
{
	var clength=document.getElementById('ac_code_length').value;
	var tlength=code.length;
	if(clength !=tlength)
	{ 
		$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
		 { 
			$(this).html('Minimum Account Code Length '+clength).removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
		 });
		 
		$('#txt_ac_code').focus(); return;
	}
}
	  
</script>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../",$permission);  ?>
    
     <fieldset style="width:900px;height:auto;">
     <legend>New Account Entry</legend>
<form name="chartofaccount_1" id="chartofaccount_1" autocomplete="off"> 

 	<table width="1000" >
                    <tr>
                        <td>
                            <table width="500" id="tbl_coa_mst">
                                 <tr>
                                    <td>Applied For</td>
                                    <td><input type="hidden" name="update_id" id="update_id"/>
                                     <input type="hidden" name="ac_code_length" id="ac_code_length"/>
                                     <input type="hidden" name="selected_company_id" id="selected_company_id"/>
                                     <input type="text" name="cbo_applied_for" onDblClick="openmypage_appliedfor('requires/chart_of_account_controller.php?action=chart_of_account_company','A/C Code')" id="cbo_applied_for" readonly  placeholder="Double Click" class="text_boxes" style="width:250px">
                                    </td>
                                </tr>
                                <tr>
                                    <td width="200">Account Subgroup</td>
                                    <td width="300" id="subgroup_td">
                                     <?php 
						 			echo create_drop_down( "cbo_sub_group", 260,"select id,sub_group from lib_account_group where status_active=1 and is_deleted=0 order by sub_group","id,sub_group", 1, "-- Select --",$selected,"get_php_form_data(this.value,'populate_sub_group_info', 'requires/chart_of_account_controller')",0);
									?> 
                               </tr>
                               <tr>
                                    <td>Account Code</td>
                                    <td>
                                    <input name="txt_ac_code" type="text"  class="text_boxes_numeric" id="txt_ac_code" placeholder="Double Click" style="width:250px" onDblClick="openmypage('requires/chart_of_account_controller.php?action=chart_of_account_popup','A/C Code')" onBlur="minimum_length_validation( this.value )" maxlength="0"/>
                                   <input type="hidden" name="ac_code" id="ac_code" value="" />
                                    </td>
                                </tr>  
                                <tr>
                                    <td>Account Description</td>
                                    <td>
                                    <input type="text" id="txt_ac_description" name="txt_ac_description"  class="text_boxes"  style="width:250px"  />
                                    </td>
                               </tr>
                               <tr>
                                    <td>Control Account</td>
                                    <td> 
                                    <?php 
						 			echo create_drop_down( "cbo_control_ac", 260,$control_accounts,"0", 1, "-- Select --", $selected, "" );
									?> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td>Account Nature</td>
                                    <td>
                                    <?php 
						 			echo create_drop_down( "cbo_ac_nature", 260,$account_nature,"0", 1, "-- Select --", $selected, "" );
									?> 
                                    </td>
                                </tr>
                                <tr>
                                <tr>
                                    <td>Intercompany A/C With</td>
                                    <td> 
                                     <?php 
									 echo create_drop_down( "cbo_intercompany_ac", 260,$blank_array,"id,inter_company_ac_with", 1, "-- Select --", $selected, "" );
									 ?> 
                                    </td>
                                </tr>   
                                <tr>
                                    <td>Foreign Currency Account</td>
                                    <td width="170px"> 
                                    <?php 
						 			echo create_drop_down( "cbo_currency_name", 260,$currency,"0", 1, "-- Select --", 1, "" );
									?>  
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>Restricted User</td>
                                    <td>
									<?php 
						 			echo create_drop_down("cbo_restricted_user",260,"select id,user_name from user_passwd  where valid=1","id,user_name", 0, "", 1, "");
								    ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>Income Summary Account</td>
                                    <td width="170px"> 
                                     <?php 
						 			echo create_drop_down( "cbo_income_sum_ac", 260,"select id,concat(ac_code,' ',ac_description) as descr from ac_coa_mst where ac_description='Retained Earnings'","id,descr", 1, "-- Select --", "0", "" );
									?>  
                                    </td>
                                </tr>
                                <tr>
                                    <td>Respective Asset A/C</td>
                                    <td width="170px"> 
                                    <?php 
						 			echo create_drop_down( "cbo_origin_depri_ac", 260,$accounts_main_group,"", 1, "-- Select --", $selected, "" );
									?>  
                                    </td>
                                </tr>
                                 <tr>
                                 	<td colspan="2">
                                    	<table width="100%">
                                        	<tr>
                                            	<td width="195">Cost Center Based</td>
                                                <td width="90">
                                                <?php 
												 	echo create_drop_down( "cbo_cost_center_based", 90, $yes_no,'', 0, '',1,0); ?> 
                                                </td>
                                                <td  width="75" align="right">Status</td>
                                                <td  width="">
                                                 <?php echo create_drop_down( "cbo_status", 90, $row_status,'', 0, '',1,0); ?> 
                                                </td>
                                            </tr>
                                        </table>
                                    </td> 
                                </tr> 
                                                     	
                            </table>
                        </td>
                        
    <!--==============================Start Stutus Table============================-->
                        <td style="vertical-align:top;">
                          <fieldset>
                             <legend align="left">Status</legend>
                                <table width="400" style="vertical-align:top" id="coa_status_display">
                                    <tr>
                                        <td width="150">Statement Type</td>
                                        <td width="250">
                                        <input type="text" id="txt_statement_type" name="txt_statement_type"  class="text_boxes" style="width:95%" readonly /></td>
                                    </tr>
                                    <tr>
                                        <td>Main group</td>
                                        <td>
                                        <input type="text" id="txt_main_group" name="txt_main_group"  class="text_boxes" style="width:95%" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Normal Balance</td>
                                        <td>
                                        <input type="text" id="txt_normal_balance" name="txt_normal_balance"  class="text_boxes" style="width:50%" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Opening Balance</td>
                                        <td >
                                        <input type="text" id="txt_opening_balance" name="txt_opening_balance"  class="text_boxes_numeric" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Current Balance</td>
                                        <td>
                                        <input type="text" id="txt_current_balance" name="txt_current_balance"  class="text_boxes_numeric" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Debit Total</td>
                                        <td>
                                        <input type="text" id="txt_debit_total" name="txt_debit_total"  class="text_boxes_numeric" style="width:50%;text-align:right" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Credit Total</td>
                                        <td>
                                        <input type="text" id="txt_credit_total" name="txt_credit_total"  class="text_boxes_numeric" style="width:50%;text-align:right" readonly />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Net Change</td>
                                        <td>
                                        <input type="text" id="txt_net_change" name="txt_net_change"  class="text_boxes_numeric " style="width:50%;text-align:right" readonly />
                                        </td>
                                    </tr>
                                </table>
                            </fieldset>
                        </td>
            		</tr>
                    <tr>
                    	<td colspan="2" align="center" height="35" valign="middle" class="button_container"><? 
                              				echo load_submit_buttons( $permission, "fnc_chart_of_ac", 0,0,"",1);//reset_form('chartofaccount_1','','')
                              				?> </td>
                    </tr>
    		</table>
 </form>
 </fieldset>
 
  <fieldset style="width:500px;">
	<legend>Sub Account Head</legend>
	<form name="chartofaccount_2" id="chartofaccount_2" autocomplete="off">
	<div style="width:500px;" >
	<table cellpadding="0" cellspacing="0"  width="100%" class="rpt_table">
		<thead>
        	<th width="100">Code</th>
            <th width="150">Description</th>
        </thead>
        <tr>
            <td align="center"><input type="hidden"  name="update_id_dtls" id="update_id_dtls" class="text_boxes" style="width:130px" readonly/>
            <input type="text"  name="txt_code_dtls" id="txt_code_dtls" class="text_boxes" style="width:130px" readonly/>
            </td>
            <td align="center"><input type="text" name="txt_description" id="txt_description" class="text_boxes" style="width:200px" />
            </td>
        </tr>
        <tr>&nbsp;</tr>
        <tr>
        	<td colspan="2" align="center"  valign="middle" class="button_container">
            <?
            echo load_submit_buttons( $permission,"fnc_sub_ac_head", 0,0,"reset_form('chartofaccount_2','','')",2 );
			?>
            </td>
        </tr>
        <tr>
            <td colspan="3"> 
           <div style="width:500px; margin-top:10px" id="chart_of_ac_list_view" align="left"></div> 
            </td>
        </tr>
	</table>
	<div style="width:500px; margin-top:10px" id="sub_ac_head_list_view" align="left"></div>    
	</div>
   	</form>
	</fieldset>
     </div>
</body>
<script>set_multiselect('cbo_restricted_user','0*0','0','','__populate_sub_group_info__requires/chart_of_account_controller');</script>

<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>