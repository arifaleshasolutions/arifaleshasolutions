<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Sub-contract delivery Entry
				
Functionality	:	
JS Functions	:
Created by		:	Kausar
Creation date 	: 	28-05-2013
Updated by 		: 		
Update date		: 
Oracle Convert 	:	Kausar		
Convert date	: 	26-05-2014	   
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
echo load_html_head_contents("Delivery Info","../", 1, 1, '','','');
?>
<script>
	var permission='<? echo $permission; ?>';
	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php";

	function openmypage()
	{
		var data=document.getElementById('cbo_company_name').value;
		if( form_validation('cbo_company_name','Company Name')==false )
		{
			return;
		}
		var page_link = 'requires/subcon_delivery_entry_controller.php?data='+data+'&action=order_number_popup';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link,'Order Number Form', 'width=850px,height=400px,center=1,resize=0,scrolling=0','')
		emailwindow.onclose=function()
		{
			var order_id=this.contentDoc.getElementById("hidden_order_id");
			if (order_id!="")
			{
				freeze_window(5);
				get_php_form_data(order_id.value, "populate_data_from_search_popup", "requires/subcon_delivery_entry_controller" );
				show_list_view(order_id.value,'delivery_entry_list_view','delivery_entry_list_view','requires/subcon_delivery_entry_controller','setFilterGrid("list_view",-1)');
				reset_form('','','txt_dalivery_item*txt_delivery_qnty*txt_carton_roll_no*txt_remarks');
				release_freezing();
			}
		}
	}
	
	function fnc_subcon_delivery_entry(operation)
	{
		if(operation==4)
		{
			 var report_title=$( "div.form_caption" ).html();
			 print_report( $('#cbo_company_name').val()+'*'+$('#update_id').val()+'*'+$('#txt_order_id').val()+'*'+report_title, "subcon_delivery_entry_print", "requires/subcon_delivery_entry_controller" ) 
			 return;
		}
		else if(operation==0 || operation==1 || operation==2)
		{
/*			if( form_validation('cbo_company_name*txt_order_no*txt_delivery_date*txt_dalivery_item*txt_delivery_qnty','Company Name*Order Number*Delivery Date*Dalivery Item*Delivery Qnty')==false )
			{
				return;
			}
			else
			{
*/				var data="action=save_update_delete&operation="+operation+get_submitted_data_string('cbo_company_name*cbo_location*txt_order_id*txt_job_no*cbo_party_name*cbo_process_name*txt_delivery_date*delivery_item_id*txt_delivery_qnty*txt_carton_roll_no*txt_challan_no*txt_transport_company*cbo_forwarder*txt_remarks*update_id*update_id_dtls',"../");
				//alert (data);
				freeze_window(operation);
				http.open("POST","requires/subcon_delivery_entry_controller.php",true);
				http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
				http.send(data);
				http.onreadystatechange =fnc_subcon_delivery_entry_respone;
			//}
		}
	}
	
	function fnc_subcon_delivery_entry_respone()
	{
		if(http.readyState == 4) 
		{
			var reponse=trim(http.responseText).split('**');	
			show_msg(reponse[0]);
			document.getElementById('update_id').value = reponse[1];
			var challan_no=document.getElementById('txt_challan_no').value;
			if (challan_no=='')
			{
				document.getElementById('txt_challan_no').value = reponse[1];
			}
			show_list_view(reponse[2],'delivery_entry_list_view','delivery_entry_list_view','requires/subcon_delivery_entry_controller','setFilterGrid("list_view",-1)');
			reset_form('','','txt_dalivery_item*txt_delivery_qnty*txt_carton_roll_no*txt_remarks*update_id_dtls');
			set_button_status(0, permission, 'fnc_subcon_delivery_entry',1,0);	
			release_freezing();	
		}
	}

	function openmypage_dalivery_item()
	{
		var data=document.getElementById('txt_order_id').value+"_"+document.getElementById('cbo_process_name').value;
		if( form_validation('txt_delivery_date','Delivery Date')==false )
		{
			return;
		}
		var page_link = 'requires/subcon_delivery_entry_controller.php?data='+data+'&action=dalivery_item_popup';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link,'Dalivery Item Popup', 'width=700px,height=300px,center=1,resize=0,scrolling=0','')
		emailwindow.onclose=function()
		{
			var const_composition=this.contentDoc.getElementById("hidd_item_id");
			var response=const_composition.value.split('_');
			if (const_composition!="")
			{
				freeze_window(5);
				document.getElementById('delivery_item_id').value = response[0];
				document.getElementById('txt_dalivery_item').value = response[1];
				release_freezing();
			}
		}
	}
	
	function qty_validation(val,field_id)
	{
		var order_id=document.getElementById('txt_order_id').value;
		var process_id=document.getElementById('cbo_process_name').value;
		var item_id=document.getElementById('delivery_item_id').value;
		var data=order_id+'**'+process_id+'**'+item_id+'**'+val;
		var response=return_global_ajax_value(data, 'delivery_qty_check', '', 'requires/subcon_delivery_entry_controller');
		var response_value=response.split('_');
		//alert (field_id)
		var tot_qty=response_value[0]-response_value[1];
		if (response_value[0]<val && val>tot_qty )
		{
			alert ("Qnty Excceded From Production.");
			//$("#txt_delivery_qnty").val('');
			$('#'+field_id).val('');
			$('#'+field_id).select();
			$('#'+field_id).focus();
			return;
		}
	}
	
	function selected_row(rowNo)
	{
		var isChecked=$('#tbl_'+rowNo).is(":checked");
		
		var in_out=$('#challan_'+rowNo).val();
		
		if(isChecked==true)
		{
			var tot_row=$('#table_body tbody tr').length;
			
			for(var i=1; i<=tot_row; i++)
			{ 
				if(i!=rowNo)
				{
					try 
					{
						if ($('#tbl_'+i).is(":checked"))
						{
							var inOut_noCurrent=$('#challan_'+i).val();
							if((in_out!=inOut_noCurrent))
							{
								alert("Please Select Same Challan No.");
								$('#tbl_'+rowNo).attr('checked',false);
								return;
							}
						}
					}
					catch(e) 
					{
						//got error no operation
					}
				}
			}
		}
	}
	
	function generate_delivery_challan_report()
	{ 
		var challan_nos = ""; var dtls_ids=""; var total_tr=$('#table_body tbody tr').length;
		for(i=1; i<=total_tr; i++)
		{
			try 
			{
				if ($('#tbl_'+i).is(":checked"))
				{
					dtlsid = $('#dtlsid_'+i).val();
					
					challan = $('#challan_'+i).val();
					if(dtls_ids=="") dtls_ids= dtlsid; else dtls_ids +=','+dtlsid;
					if(challan_nos=="") challan_nos= challan; //else challan_nos +=','+challan;
				}
			}
			catch(e) 
			{
				//got error no operation
			}
		}
		//alert (challan_nos);
		if(challan_nos=="")
		{
			alert("Please Select At Least One Program");
			return;
		}
	
		print_report( $('#cbo_company_name').val()+'*'+$('#update_id').val()+'*'+$('#txt_order_id').val()+'*'+challan_nos+'*'+dtls_ids, "subcon_delivery_entry_print", "requires/subcon_delivery_entry_controller" ) 
	}	
</script>
</head>
<body onLoad="set_hotkey()">
    <div style="width:100%;" align="center">
    <div style="width:810px;" align="center">
     <? echo load_freeze_divs ("../",$permission);  ?>
    </div>
        <fieldset style="width:800px"> 
        <legend>Delivery Entry</legend>
        <form name="deliveryentry_1" id="deliveryentry_1" action=""  autocomplete="off">
            <fieldset>
                <table width="100%">
                    <tr>
                        <td align="right" colspan="3"><strong> System ID </strong></td>
                        <td width="140" align="justify">
                            <input type="hidden" name="update_id" id="update_id" />
                            <input type="text" name="txt_sys_id" id="txt_sys_id" class="text_boxes" style="width:140px" placeholder="Double Click" onDblClick="openmypage_sys_id();" readonly >
                        </td>
                    </tr>
                     <tr>
                        <td width="100" class="must_entry_caption">Company </td>
                        <td width="140">
                            <?
                                echo create_drop_down( "cbo_company_name", 152, "select id,company_name from lib_company comp where is_deleted=0 and status_active=1 $company_cond order by company_name","id,company_name", 1, "-- Select Company --", $selected, "load_drop_down( 'requires/subcon_delivery_entry_controller', this.value, 'load_drop_down_location', 'location_td' );",0 );	
                            ?>
                        </td>
                        <td width="100">Location</td>
                        <td width="140" id="location_td">
                             <?
                            echo create_drop_down( "cbo_location", 152, $blank_array,"", 1, "-- Select Location --", $selected, "",0 );	
                             ?> 
                        </td>
                        <td class="must_entry_caption"  width="100">Order No.</td>
                        <td width="140"><input type="hidden" id="txt_order_id"> 
                            <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:140px;" placeholder="Click to search" onDblClick="openmypage();" readonly />
                        </td>
                     </tr>
                     <tr>
                        <td>Job No.</td>
                        <td >
                            <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:140px;" disabled />
                        </td>
                        <td>Party</td>
                        <td>
                            <?
                            echo create_drop_down( "cbo_party_name", 152, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id $buyer_cond  and buy.id in (select buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "",'1' ); 
                            ?>
                        </td>
                        <td>Process</td>
                        <td>
							<? echo create_drop_down( "cbo_process_name", 152, $production_process,"", 1, "--Select Process--",0,"", "1","" );?>
                        </td>
                     </tr>
                     <tr>
                        <td>Order Date</td>
                        <td>
                            <input type="date" name="txt_order_date" id="txt_order_date" class="datepicker" style="width:140px;" disabled />
                        </td>
                        <td>Order Qty</td>
                        <td>
                            <input type="text" name="txt_ordr_qnty" id="txt_ordr_qnty" class="text_boxes_numeric" style="width:85px;" disabled />
                            <input type="text" name="txt_uom" id="txt_uom" class="text_boxes" style="width:40px;" disabled />
                        </td>
                        <td>Style</td>
                        <td>
                            <input type="text" name="txt_style" id="txt_style" class="text_boxes" style="width:140px;" disabled />
                        </td>
                     </tr>
                    <tr>
                        <td>Challan No</td>
                        <td>
                            <input type="text" name="txt_challan_no" id="txt_challan_no" class="text_boxes_numeric" style="width:140px;" placeholder="Write Or Auto Create" />
                        </td>
                        <td class="must_entry_caption">Delivery Date</td>
                        <td>
                            <input type="date" name="txt_delivery_date" id="txt_delivery_date" class="datepicker" style="width:140px;" placeholder="Date" readonly />
                        </td>
                        <td>Forwarder</td>
                        <td>
                             <?
                                  echo create_drop_down( "cbo_forwarder", 152, "select b.id,b.supplier_name,a.party_type from lib_supplier_party_type a, lib_supplier b where b.id=a.supplier_id and a.party_type in (30,32) group by supplier_name","id,supplier_name", 1, "-- Select Forwarder --", $selected, "",0 );	
                             ?> 
                        </td>
                    </tr>
                    <tr>
                        <td>Transport Company</td>
                        <td>
                            <input type="text" name="txt_transport_company" id="txt_transport_company" class="text_boxes" placeholder="Transport Company" style="width:140px;" />
                        </td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                 </table>
            </fieldset>
            &nbsp;
            <table cellpadding="0" cellspacing="1" width="800" align="left">
            	<tr><td colspan="4">&nbsp;</td></tr>
            	<tr>
                	<td width="50%" valign="top" >
                    	<fieldset>
                        <legend>New Entry</legend>
                        	 <table  cellpadding="0" cellspacing="2" width="100%">
                                <tr>
                                	<td width="100" class="must_entry_caption">Delivery Item</td><input type="hidden" id="delivery_item_id">
                                	<td width="140" align="left" id="dalivery_td">
                                        <input type="date" name="txt_dalivery_item" id="txt_dalivery_item" class="text_boxes" style="width:140px;" placeholder="DblClick to search" onDblClick="openmypage_dalivery_item();" readonly />
                                    </td>
                                </tr>
                                <tr>
                                	<td class="must_entry_caption">Delivery Qty</td>
                                    <td>
                                    	<input type="text" name="txt_delivery_qnty" id="txt_delivery_qnty" class="text_boxes_numeric" style="width:140px;" /><!--onBlur="qty_validation(this.value,'txt_delivery_qnty');" -->
                                    </td>
                                </tr>
                                <tr>
                                	<td >No of Carton/Roll</td>
                                    <td>
                                    	<input type="text" name="txt_carton_roll_no" id="txt_carton_roll_no" class="text_boxes_numeric" style="width:140px;" />
                                    </td>
                                </tr>
                                <tr>
                                	<td>Remarks</td>
                                    <td>
                                    	<input type="text" name="txt_remarks" id="txt_remarks" class="text_boxes" style="width:220px;" maxlength="150" title="Maximum 150 Character" />
                                    </td>
                                </tr>
                             </table>
                        </fieldset>
                    </td>
                    <td width="2%" valign="top">&nbsp;</td>
                    <td width="35%" valign="top">
                    	<fieldset>
                        <legend>Display</legend>
                        	<table cellpadding="0" cellspacing="2" width="100%">
                            	<tr>
                                	<td width="120">Cumul. Delivery Qty</td>
                                    <td width="100">
                                    	<input type="text" name="txt_cumul_delivery_qty" id="txt_cumul_delivery_qty" class="text_boxes" style="width:100px;" disabled />
                                    </td>
                                </tr>
                                <tr>
                                	<td>Delivery Pending Qty</td>
                                    <td>
                                    	<input type="text" name="txt_del_panding_qnty" id="txt_del_panding_qnty" class="text_boxes" style="width:100px;" disabled />
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                    </td>
                    <td width="13%" valign="top">&nbsp;</td>
                </tr>
                <tr>
                	<td colspan="4">&nbsp;</td>
                </tr>
                <tr>
                	<td align="center" colspan="4" valign="middle" class="button_container">
						<?
                        echo load_submit_buttons( $permission, "fnc_subcon_delivery_entry", 0,0 ,"reset_form('deliveryentry_1','delivery_entry_list_view','','','')",1); 
                        ?><input type="hidden" id="update_id_dtls"><input type="button" value="Delivery Challan" name="generate" id="generate" class="formbutton" style="width:150px" onClick="generate_delivery_challan_report()"/>
                    </td>
                </tr>
                <tr>
                	<td colspan="4">&nbsp;</td>
                </tr>
            </table>
            <fieldset><div style="width:810px;" id="delivery_entry_list_view" ></div></fieldset>
        </form>
        </fieldset>
    </div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>  
</html>
