<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Ready To Sewing
				
Functionality	:	
JS Functions	:
Created by		:	Jahid
Creation date 	: 	15-03-2015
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
echo load_html_head_contents("Ready To Sewing","../", 1, 1, $unicode,0,0); 

?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';
	
	function openmypage_requisition()
	{ 
		var cbo_company_id = $('#cbo_company_id').val();
		
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/ready_to_sewing_entry_controller.php?action=requisition_popup&company_id='+cbo_company_id,'Requisition Popup', 'width=780px,height=350px,center=1,resize=1,scrolling=0','')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var reqn_id=this.contentDoc.getElementById("hidden_reqn_id").value;	 //Requisition Id and Number
			
			if(reqn_id!="")
			{
				freeze_window(5);
				reset_form('requisitionEntry_1','','','','','');
				get_php_form_data(reqn_id, "populate_data_from_requisition", "requires/ready_to_sewing_entry_controller" );
				var list_view = trim(return_global_ajax_value(reqn_id, 'populate_list_view', '', 'requires/ready_to_sewing_entry_controller'));
				$("#scanning_tbl tbody").html(list_view);	
				set_all_onclick();
				set_button_status(1, permission, 'fnc_fabric_requisition_for_cutting',1);
				release_freezing();
			}
		}
	}
	
	function openmypage_po()
	{
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		else
		{
			var cbo_company_id = $('#cbo_company_id').val();
			var cbo_buyer_name = $('#cbo_buyer_name').val(); 	
			var cbo_year = $('#cbo_year').val(); 
			var title = 'Fabric Selection Form';	
			var page_link ='requires/ready_to_sewing_entry_controller.php?company_id='+cbo_company_id+'&cbo_buyer_name='+cbo_buyer_name+'&cbo_year='+cbo_year+'&action=po_popup';
			var popup_width="740px";
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width='+popup_width+',height=400px,center=1,resize=1,scrolling=0','');
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var order_id_ref=this.contentDoc.getElementById("hidden_data").value.split('**');	
				var order_id=order_id_ref[0];
				var order_num=order_id_ref[1];
				$("#txt_order_no").val(order_num);
				$("#txt_order_id").val(order_id);
				//alert(order_id);return;
				show_list_view( order_id, 'order_details_list', 'sewing_dtls_container', 'requires/ready_to_sewing_entry_controller', '' ) ;
				show_list_view( order_id, 'trims_status_list', 'trims_status_container', 'requires/ready_to_sewing_entry_controller', '' ) ;
				show_list_view( order_id, 'approval_status_list', 'approval_container', 'requires/ready_to_sewing_entry_controller', '' ) ;
			}
		}
	}
	
	function fnc_fabric_requisition_for_cutting( operation )
	{
		if(operation==2)
		{
			show_msg('13');
			return;
		}
		
		if(operation==4)
		{
			var report_title=$( "div.form_caption" ).html();
			//generate_report_file( $('#cbo_company_id').val()+'*'+$('#txt_challan_no').val()+'*'+$('#update_id').val()+'*'+report_title,'grey_delivery_print');
			return;
		}
		
	 	if(form_validation('cbo_company_id*txt_requisition_date','Company*Requisition Date')==false)
		{
			return; 
		}
		var current_date='<? echo date("d-m-Y"); ?>';
		if(date_compare($('#txt_requisition_date').val(), current_date)==false)
		{
			alert("Requisition Date Can not Be Greater Than Today");
			return;
		}	
		
		var row_num=$('#scanning_tbl tbody tr').length;
		var dataString=""; var j=0;
		for (var i=1; i<=row_num; i++)
		{
			var buyerId=$('#buyerId'+i).val();
			var jobNo=$('#jobNo'+i).val();
			var poId=$('#poId'+i).val();
			var itemId=$('#itemId'+i).val();
			var bodyPartId=$('#bodyPartId'+i).val();
			var deterId=$('#deterId'+i).val();
			var gsm=$('#gsm'+i).text();
			var dia=$('#dia'+i).text();
			var colorId=$('#colorId'+i).val();
			var sizeId=$('#sizeId'+i).val();
			var reqsnQty=$('#reqsnQty'+i).val()*1;
			var dtlsId=$('#dtlsId'+i).val();
			
			if(reqsnQty>0 || dtlsId!="")
			{
				j++;
				dataString+='&buyerId' + j + '=' + buyerId + '&jobNo' + j + '=' + jobNo + '&poId' + j + '=' + poId + '&itemId' + j + '=' + itemId + '&bodyPartId' + j + '=' + bodyPartId + '&deterId' + j + '=' + deterId + '&gsm' + j + '=' + gsm + '&dia' + j + '=' + dia + '&colorId' + j + '=' + colorId + '&sizeId' + j + '=' + sizeId + '&reqsnQty' + j + '=' + reqsnQty + '&dtlsId' + j + '=' + dtlsId;
			}
		}
		
		if(j<1)
		{
			alert('No data');
			return;
		}
		
		var data="action=save_update_delete&operation="+operation+'&tot_row='+j+get_submitted_data_string('cbo_company_id*layPlan_id*txt_requisition_date*txt_requisition_no*update_id',"../")+dataString;
		//alert(data);return;
		freeze_window(operation);
		
		http.open("POST","requires/ready_to_sewing_entry_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange =fnc_fabric_requisition_for_cutting_Reply_info;
	}

	function fnc_fabric_requisition_for_cutting_Reply_info()
	{
		if(http.readyState == 4) 
		{
			//release_freezing();return;
			var response=trim(http.responseText).split('**');
			show_msg(response[0]);
			
			if((response[0]==0 || response[0]==1))
			{
				document.getElementById('update_id').value = response[1];
				document.getElementById('txt_requisition_no').value = response[2];
				var list_view = trim(return_global_ajax_value(response[1], 'populate_list_view', '', 'requires/ready_to_sewing_entry_controller'));
				$("#scanning_tbl tbody").html(list_view);
				set_button_status(1, permission, 'fnc_fabric_requisition_for_cutting',1);
			}
			release_freezing();
		}
	}
	
</script>
</head>
<body onLoad="set_hotkey();">
		<div align="left" style="width:100%;">
        	<div style="float:left; width:670px;">
    <form name="readytosewing_1" id="readytosewing_1"> 
            <? echo load_freeze_divs ("../",$permission); ?>
            <fieldset style="width:660px;">
				<legend>Fabric Requisition</legend>
                <table cellpadding="0" cellspacing="2" width="650">
                    <tr>
                        <td align="right" colspan="3"><b>System Id</b></td>
                        <td colspan="3">
                        	<input type="text" name="txt_requisition_no" id="txt_requisition_no" class="text_boxes" style="width:140px;" onDblClick="openmypage_requisition()" placeholder="Browse For System Id" readonly/>
                            <input type="hidden" name="update_id" id="update_id"/>
                        </td>
                    </tr>
                    <tr>
                    	<td height="5" colspan="6"></td>
                    </tr>
                    <tr>
                        <td class="must_entry_caption" width="100" align="right">Company</td>
                        <td width="150">
                            <? 
                                echo create_drop_down( "cbo_company_id", 132, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select Company --", 0, "load_drop_down( 'requires/ready_to_sewing_entry_controller',this.value, 'load_drop_down_buyer', 'buyer_td' );",0 );
                            ?>
                        </td>
                        <td width="100"  align="right">Buyer</td>
                        <td id="buyer_td" width="150">
						<? 
							echo create_drop_down( "cbo_buyer_name", 130, $blank_array,"", 1, "-- Select Buyer --", $selected, "",0,"" );
						?>
                        </td>
                        <td width="50"  align="right">Year</td>
                        <td>
                           <?
								echo create_drop_down( "cbo_year", 70, create_year_array(),"", 1,"-- All --", date("Y",time()), "",0,"" );
							?>
                        </td>
                    </tr>
                    <tr>
                        <td  class="must_entry_caption"  align="right">Entry Date</td>
                        <td><input type="text" name="txt_sewing_date" id="txt_sewing_date" class="datepicker" style="width:120px;" readonly /></td>
                        <td align="right">Order No</td>
                        <td>
                            <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:120px;" placeholder="Browse" onDblClick="openmypage_po()" readonly/>
                            <input type="hidden" name="txt_order_id" id="txt_order_id" class="text_boxes"/>
                        </td>
                    </tr>
                </table>
			</fieldset>
			<br>
			<fieldset style="width:660px;text-align:left">
                 <div style="width:660px;" align="left" id="sewing_dtls_container"></div>
			</fieldset>
	</form>
            </div>
            <div style="float:left; width:650px; margin-left:5px; margin-top:25px;">
            	<div style="width:100%" id="trims_status_container"></div>
                <div style="width:100%" id="approval_container"></div>
            </div>
			
    	</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
