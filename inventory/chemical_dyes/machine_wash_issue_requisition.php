<?
/*************************************************Comments***********************************
* Purpose			: 	This form will create Machine Wash Issue Requisition Entry     			*
* Functionality	:                                                                           *	
* JS Functions	:                                                                           *
* Created by		:	Fuad                                                               	*
* Creation date 	: 	06-04-2015                                                          *
* Updated by 		:                                           							*		
* Update date		:                                                          				*		   
* QC Performed BY	:                                                                       *		
* QC Date			:                                                                       *	
* Comments		:                                                                           *
********************************************************************************************/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
echo load_html_head_contents("Dyes And Chemical Issue Requisition","../../", 1, 1, $unicode,1,1); 
//--------------------------------------------------------------------------------------------------------------------

?>	

<script>
	var permission='<? echo $permission; ?>';
	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";

	function rcv_basis_reset()
	{
		reset_form('chemicaldyesissuerequisition_1','list_container_recipe_items','','','','cbo_company_name');
	} 
	
	function fnc_chemical_dyes_issue_requisition(operation)
	{
		if(operation==4)
		{
			var report_title=$( "div.form_caption" ).html();
			print_report( $('#cbo_company_name').val()+'*'+$('#update_id').val()+'*'+report_title, "chemical_dyes_issue_requisition_print", "requires/machine_wash_issue_requisition_controller" );
			return;
		}
		else if(operation==0 || operation==1 || operation==2)
		{
			if(operation==2)
			{
				show_msg('13');
				return;
			}
		
			if( form_validation('cbo_company_name*txt_requisition_date*txt_machine_no*txt_tot_liquor','Company Name*Requisition Date*Machine No*Total Liquor (ltr)')==false )
			{
				return;
			}
			var row_num=$('#tbl_list_search tbody tr').length; var data_all=""; var i=0;
			for (var j=1; j<=row_num; j++)
			{
				var txt_reqn_qnty=$('#txt_reqn_qnty_'+j).val()*1;
			
				if(txt_reqn_qnty>0)
				{
					i++;
					data_all+="&txt_prod_id_" + i + "='" + $('#txt_prod_id_'+j).val()+"'"+"&txt_item_cat_" + i + "='" + $('#txt_item_cat_'+j).val()+"'"+"&cbo_dose_base_" + i + "='" + $('#cbo_dose_base_'+j).val()+"'"+"&txt_ratio_" + i + "='" + $('#txt_ratio_'+j).val()+"'"+"&txt_recipe_qnty_" + i + "='" + $('#txt_recipe_qnty_'+j).val()+"'"+"&txt_reqn_qnty_" + i + "='" + $('#txt_reqn_qnty_'+j).val()+"'"+"&updateIdDtls_" + i + "='" + $('#updateIdDtls_'+j).val()+"'";
				}
			}
			
			var data="action=save_update_delete&operation="+operation+'&total_row='+i+data_all+get_submitted_data_string('txt_mrr_no*update_id*cbo_company_name*cbo_location_name*txt_requisition_date*cbo_receive_basis*txt_tot_liquor*cbo_method*machine_id',"../../");;
			freeze_window(operation);
			http.open("POST","requires/machine_wash_issue_requisition_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_chemical_dyes_issue_requisition_reponse;
		}
	}

	function fnc_chemical_dyes_issue_requisition_reponse()
	{	
		if(http.readyState == 4) 
		{   
			var reponse=trim(http.responseText).split('**');	
			show_msg(reponse[0]);
			
			if((reponse[0]==0 || reponse[0]==1))
			{
				document.getElementById('txt_mrr_no').value = reponse[1];
				document.getElementById('update_id').value = reponse[2];
				var company = $("#cbo_company_name").val();
				$('#cbo_company_name').attr('disabled','disabled');
				show_list_view(company+"**"+reponse[2], 'item_details', 'list_container_recipe_items', 'requires/machine_wash_issue_requisition_controller', '');
				set_button_status(1, permission, 'fnc_chemical_dyes_issue_requisition',1,1);
			}
			release_freezing();	
		}
	}

	function open_mrrpopup()
	{
		if( form_validation('cbo_company_name','Company Name')==false )
		{
			return;
		}
		var company = $("#cbo_company_name").val();	
		var page_link='requires/machine_wash_issue_requisition_controller.php?action=mrr_popup&company='+company; 
		var title="Requisition Popup";
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=870px,height=370px,center=1,resize=0,scrolling=0','../')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]; 
			var reqnId=this.contentDoc.getElementById("hidden_sys_id").value; 
			
			reset_form('','list_container_recipe_items','','','','');
			
			get_php_form_data(reqnId, "populate_data_from_data", "requires/machine_wash_issue_requisition_controller");
			show_list_view(company+"**"+reqnId, 'item_details', 'list_container_recipe_items', 'requires/machine_wash_issue_requisition_controller', '');
		}
	}
	
	function show_details()
	{
		var cbo_company_name = $('#cbo_company_name').val();
		if(form_validation('cbo_company_name','Company')==false)
		{
			return;
		}
		
		show_list_view(cbo_company_name, 'item_details', 'list_container_recipe_items', 'requires/machine_wash_issue_requisition_controller', '');
	}

	function calculate_requs_qty(type,i)
	{
		if(form_validation('txt_tot_liquor','Total Liquor (ltr)')==false)
		{
			$("#txt_recipe_qnty_"+i).val('');
			$("#txt_ratio_"+i).val('');
			$("#txt_reqn_qnty_"+i).val('');
			return;
		}
		
		var txt_tot_liquor = $('#txt_tot_liquor').val()*1;
		var ratio = $("#txt_ratio_"+i).val()*1;	
		var txt_reqn_qnty = $("#txt_reqn_qnty_"+i).val()*1;
		
		var requisition_qty=0;
		if(type==1)
		{
			requisition_qty=(ratio*txt_tot_liquor)/1000;
			$("#txt_reqn_qnty_"+i).val(requisition_qty.toFixed(6));
			$("#txt_recipe_qnty_"+i).val(requisition_qty.toFixed(6));
		}
		else
		{
			requisition_qty=(txt_reqn_qnty/txt_tot_liquor)*1000;
			$("#txt_ratio_"+i).val(requisition_qty.toFixed(6));
			$("#txt_recipe_qnty_"+i).val(txt_reqn_qnty.toFixed(6));
		}
	}
	
	function fn_machine_seach()
	{
		var cbo_company_id = $('#cbo_company_name').val();
		
		if (form_validation('cbo_company_name','Company')==false)
		{
			return;
		}
		else
		{ 	
			var title = 'Machine No Selection Form';	
			var page_link = 'requires/machine_wash_issue_requisition_controller.php?cbo_company_id='+cbo_company_id+'&action=machineNo_popup';
			  
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=755px,height=350px,center=1,resize=1,scrolling=0','../');
			
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var machine_id=this.contentDoc.getElementById("hidden_machine_id").value;	
				var machine_name=this.contentDoc.getElementById("hidden_machine_name").value;	
				
				$('#machine_id').val(machine_id);
				$('#txt_machine_no').val(machine_name);
			}
		}
	}
	
	
</script>
</head>
<body onLoad="set_hotkey()">
	<div style="width:100%;" align="center">
		<? echo load_freeze_divs ("../../",$permission);  ?>   		 
        <form name="chemicaldyesissuerequisition_1" id="chemicaldyesissuerequisition_1" autocomplete="off" > 
    		<div style="width:950px;">       
            	<fieldset style="width:930px;">
                <legend>Dyes And Chemical Issue Requisition</legend>
                	<table width="930" cellspacing="2" cellpadding="0" border="0" id="tbl_master">
                        <tr>
                            <td colspan="6" align="center">&nbsp;<b>Requisition Number</b>
                                <input type="text" name="txt_mrr_no" id="txt_mrr_no" class="text_boxes" style="width:155px" placeholder="Double Click To Search" onDblClick="open_mrrpopup()" readonly /> <input type="hidden" name="update_id" id="update_id" />
                            </td>
                       </tr>
                       <tr>
                           <td width="130" align="right" class="must_entry_caption">Company Name </td>
                           <td width="170">
                                <? 
                                	echo create_drop_down( "cbo_company_name", 170, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select Company --", $selected, "rcv_basis_reset();load_drop_down( 'requires/machine_wash_issue_requisition_controller', this.value, 'load_drop_down_location', 'location_td')","");
                                ?>
                           </td>
                           <td width="130" align="right"> Location </td>
                           <td width="170" id="location_td">
                               <? echo create_drop_down( "cbo_location_name", 170, $blank_array,"", 1, "-- Select Location --", 0, "" ); ?>
                           </td>
                           <td  width="130" align="right" class="must_entry_caption" >Requisition Date </td>
                           <td width="170">
                               <input type="text" name="txt_requisition_date" id="txt_requisition_date" class="datepicker" style="width:160px;" placeholder="Select Date" />
                           </td>
                        </tr>
                        <tr>
                           <td align="right" class="must_entry_caption"> Issue Basis </td>
                           <td>
                                <? echo create_drop_down("cbo_receive_basis",170,$receive_basis_arr,"",0,"- Select Basis -",4,"","1","4"); ?>
                           </td>
                           <td align="right" class="must_entry_caption">Machine No</td>
                           <td>
                                <input type="text" name="txt_machine_no" id="txt_machine_no" class="text_boxes" style="width:158px;" onDblClick="fn_machine_seach();" placeholder="Browse" readonly/>
                                <input type="hidden" name="machine_id" id="machine_id" class="text_boxes"/>
                            </td>
                            <td align="right" class="must_entry_caption"> Total Liquor (ltr)</td>
                           	<td>
                           		<input type="text" name="txt_tot_liquor" id="txt_tot_liquor" class="text_boxes_numeric" style="width:160px;"/>
                        	</td>
                        </tr>
                        <tr>
                           <td align="right">Method</td>
                           <td><? echo create_drop_down( "cbo_method", 170, $dyeing_method,"", 1, "--Select Method--", $selected, "",0 ); ?></td>
                           <td></td>
                           <td><input type="button" value="Show Items" name="show" id="show" class="formbuttonplasminus" style="width:100px" onClick="show_details()"/></td>
                       </tr>
					</table>
				</fieldset>
			</div>
            <div style="width:940px;">  
                <fieldset>
                    <table cellpadding="0" cellspacing="1" width="100%">
                    	<tr> 
                           <td colspan="6" align="center"><div id="list_container_recipe_items" style="margin-top:10px"></div></td>				
                        </tr>
                        <tr>
                            <td align="center" colspan="4" valign="middle" class="button_container">
                            	<input type="hidden" name="update_dtls_id" id="update_dtls_id" readonly>
								<? echo load_submit_buttons($permission, "fnc_chemical_dyes_issue_requisition", 0,1,"	reset_form('chemicaldyesissuerequisition_1','list_container_recipe_items','','','','');",1); ?>
                            </td>
                       	</tr> 
                    </table>                 
              	</fieldset>
    		</div>
		</form>
	</div>    
</body>  
<script src="../../includes/functions_bottom.js" type="text/javascript"></script> 
</html>
