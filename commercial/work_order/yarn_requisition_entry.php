<?
/*-------------------------------------------- Comments
Purpose			: 	Yarn Requisition entry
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

require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Yarn Requisiton Entry","../../", 1, 1, $unicode,'',''); 

/*$color_sql = sql_select("select id,color_name from lib_color order by id");
$color_name = "";
foreach($color_sql as $result)
{ 
	$color_name.= "{value:'".$result[csf('color_name')]."',id:".$result[csf('id')]."},";
}*/

/*$x = "a";
$y = "b";
$x ^= $y;
$y ^= $x;
$x ^= $y;
echo $x."===".$y;die;*/
 
?> 
<script>
	var permission='<? echo $permission; ?>';
	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";


	var str_color = [<? echo substr(return_library_autocomplete( "select color_name from lib_color group by color_name", "color_name" ), 0, -1); ?>];

	
	function add_auto_complete(i)
	{
		 $("#txtyarncolor_"+i).autocomplete({
			 source: str_color
		  });
	}
	
	/*$(document).ready(function(e) {
        $('input[name^="txtyarncolor"]').each(function(index, element) {
			//alert(1);
            this.autocomplete({
			 source: str_color
		  });
        });
    });*/
	 

	function openmypage_req()
	{
		if( form_validation('cbo_company_name*cbo_item_category','Company Name*Item Category')==false )
		{
			return;
		}
		
		var company = $("#cbo_company_name").val();
		var itemCategory = $("#cbo_item_category").val();
		var page_link = 'requires/yarn_requisition_entry_controller.php?action=req_popup&company='+company+'&itemCategory='+itemCategory;
		var title = "Requisition Search"; 
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=850px,height=370px,center=1,resize=0,scrolling=0','../')
		emailwindow.onclose=function()
		{
			freeze_window(5);
			var theform=this.contentDoc.forms[0];
			var hidden_wo_number=this.contentDoc.getElementById("hidden_wo_number").value.split("_"); 
			
			$("#txt_wo_number").val(hidden_wo_number[0]);
			$("#update_id").val(hidden_wo_number[1]);
			//reset_form('yarnWorkOrder_1','details_container','','','','cbo_item_category*cbo_currency');
			get_php_form_data(hidden_wo_number[1], "populate_data_from_search_popup", "requires/yarn_requisition_entry_controller" );
			show_list_view(hidden_wo_number[1],'show_dtls_listview_update','details_part_list','requires/yarn_requisition_entry_controller','');
			set_button_status(1, permission, 'fnc_yarn_req_entry',1,1);	
			release_freezing();
		}
	}
	
	
	
	function openmypage_job(row_no)
	{
		if (form_validation('cbo_company_name','Company Name')==false)
		{
			return;
		}	
		else
		{
		
			var company = $("#cbo_company_name").val();
			//alert(company);
			//alert(row_no);
			var title="Job No Popup";
			page_link='requires/yarn_requisition_entry_controller.php?action=order_search_popup&company='+company;
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=620px,height=390px,center=1,resize=1,scrolling=0','../')
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0];;
				var data=this.contentDoc.getElementById("hidden_tbl_id").value.split("_");
				//freeze_window(5);
				var dtls_html=return_global_ajax_value(data[0]+'_'+data[1]+'_'+row_no, 'dtls_part_html_row', '', 'requires/yarn_requisition_entry_controller');
				if(dtls_html!="")
				{
					$('#tr_'+row_no).remove();
					$('#details_part_list').append(dtls_html);
				}
				set_all_onclick();
				//release_freezing();
		
			}
		}
	}
	
	function fnc_yarn_req_entry(operation)
	{
		if(operation==4)
		 {
			var report_title=$( "div.form_caption" ).html();
			print_report( $('#cbo_company_name').val()+'*'+$('#update_id').val()+'*'+report_title,"yarn_requisition_print", "requires/yarn_requisition_entry_controller")
			return;
		 }
		else if(operation==0 || operation==1 || operation==2)
		{
			if( form_validation('cbo_company_name*cbo_item_category*txt_delivery_date*cbo_pay_mode*txt_wo_date*cbo_currency*cbo_source','Company Name*Item Category*Delivery Date*Pay Mode*WO Date*Currency*Source')==false )
			{
				return;
			}
			
			
			var total_row = $("#tbl_purchase_item tbody tr").length;
			// save data here
			var detailsData="";
			for(var i=1;i<=total_row;i++)
			{
				try
				{
					if($('#reqqnty_'+i).val()!="")
					{
						
						if( form_validation('txtyarncolor_'+i+'*cbocount_'+i+'*cbocompone_'+i+'*cbotype_'+i+'*cbouom_'+i+'*reqqnty_'+i,'Color*Count*Yarn Count*Yarn Composition*Yarn Type*UOM*Quantity')==false )
						{
							return;
						}
	
						if( $("#txt_quantity_"+i).val()*1 <= 0)
						{
							alert("Quantity Can not be 0 or less than 0");
							$("#reqqnty_"+i).focus();
							return;
						}
									  
						detailsData+='*txtjobno_'+i+'*txtjobid_'+i+'*cbobuyername_'+i+'*txtstyleno_'+i+'*txtyarncolor_'+i+'*cbocount_'+i+'*cbocompone_'+i+'*txtpacent_'+i+'*cbotype_'+i+'*cbouom_'+i+'*reqqnty_'+i+'*txtrate_'+i+'*txtamount_'+i+'*txtyarndate_'+i+'*txtremarks_'+i+'*txtrowid_'+i+'*hiderow_'+i;
					}
				}
				catch(err){}
			}
			

			var data="action=save_update_delete&operation="+operation+'&total_row='+total_row+get_submitted_data_string('update_id*txt_wo_number*cbo_company_name*cbo_item_category*cbo_supplier*txt_delivery_date*cbo_pay_mode*txt_wo_date*cbo_currency*cbo_source*txt_do_no*txt_attention*txt_remarks*cbo_ready_to_approved'+detailsData,"../../");
			
			//alert(data);return;
			
			freeze_window(operation);
			http.open("POST","requires/yarn_requisition_entry_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_yarn_req_entry_reponse;
		}
	}

	function fnc_yarn_req_entry_reponse()
	{	
		if(http.readyState == 4)
		{
			//alert(http.responseText);release_freezing(); return; 		
			var reponse=trim(http.responseText).split('**');
			show_msg(trim(reponse[0]));
			if(reponse[0]==0 || reponse[0]==1)
			{
				$("#txt_wo_number").val(reponse[1]);
				$("#update_id").val(reponse[2]);
				show_list_view(reponse[2],'show_dtls_listview_update','details_part_list','requires/yarn_requisition_entry_controller','');
				set_all_onclick();
				set_button_status(1, permission, 'fnc_yarn_req_entry',1);	
				
			}
			release_freezing();
			//reset_form('yarnWorkOrder_1','details_container','','','','cbo_item_category*cbo_currency');
		}
	}
	
	
	// amount calculation here
	function calculate_amount(row_id)
	{
		var tot_amount=($('#reqqnty_'+row_id).val()*1)*($('#txtrate_'+row_id).val()*1);
		$('#txtamount_'+row_id).val(number_format_common(tot_amount,4));
	}
	
	//details part row incriment here
	function add_break_down_tr(i)
	{
		if( form_validation('cbo_company_name','Company Name')==false )
		{
			return;
		}
		if(trim($('#txtjobid_'+i).val())!="")
		{
			return false;
		}
		
		var row_num=$('#tbl_purchase_item tbody tr').length;
		if (row_num!=i)
		{
			return false;
		}
		else
		{ 
			i++;
		    var k=i-1;
			$("#tbl_purchase_item tbody tr:last").clone().find("input,select").each(function(){
			$(this).attr({ 
			  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ i },
			  'name': function(_, name) { var name=name.split("_"); return name[0] +"_"+ i },
			  'value': function(_, value) { return value }              
			});
			}).end().appendTo("#tbl_purchase_item");
			
			$("#tbl_purchase_item tbody tr:last").css({"height":"10px","background-color":"#FFF"});	
			$("#tbl_purchase_item tbody tr:last ").removeAttr('id').attr('id','tr_'+i);
			
			$('#txtrowid_'+i).val('');
			$('#cbobuyername_'+i).val('');
			$('#txtstyleno_'+i).val('');
			$('#reqqnty_'+i).val('');
			$('#txtrate_'+i).val('');
			$('#txtamount_'+i).val('');
			$('#txtremarks_'+i).val('');
			
			$('#txtremarks_'+i).removeAttr("onclick").attr("onclick","add_break_down_tr("+i+");");
			$('#txtjobno_'+i).removeAttr("onDblClick").removeAttr("placeholder");
			$('#txtjobno_'+k).removeAttr("onDblClick").removeAttr("placeholder");
			$('#reqqnty_'+i).removeAttr("onKeyUp").attr("onKeyUp","calculate_amount("+i+");");
			$('#txtrate_'+i).removeAttr("onKeyUp").attr("onKeyUp","calculate_amount("+i+");");
			$('#txtyarncolor_'+i).removeAttr("onFocus").attr("onFocus","add_auto_complete("+i+");");
			$('#decrease_'+i).removeAttr("onclick").attr("onclick","fn_deletebreak_down_tr("+i+");");
		}
	}
	
	function fn_deletebreak_down_tr(rowNo) 
	{
		var row_num=$('#tbl_purchase_item tbody tr').length;
		if(row_num!=rowNo)
		{  
			$('#tr_'+rowNo).hide();
			$('#hiderow_'+rowNo).val(1);
		}
	}
	
	
	
	function open_terms_condition_popup(page_link,title)
	{
		var txt_id_no=document.getElementById('update_id').value;
		if (txt_id_no=="")
		{
			alert("Save The Yarn Work Order First");
			return;
		}	
		else
		{
			page_link=page_link+get_submitted_data_string('update_id','../../');
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=720px,height=370px,center=1,resize=1,scrolling=0','../')
			emailwindow.onclose=function(){};
		}
	}

</script>	
<body onLoad="set_hotkey()">
<div align="center">
    <div style="width:1050px;">
        <? echo load_freeze_divs ("../../",$permission);  ?><br />
    </div>
		<fieldset style="width:1100px">
			<form name="yarnRequisition_1" id="yarnRequisition_1" method="" >
				<table cellpadding="0" cellspacing="2" width="900" border="1" rules="all">
					<tr>
					  <td>&nbsp;</td>
					  <td>&nbsp;</td>
					  <td align="right">Requisition No&nbsp;</td>
					  <td><input type="text" name="txt_wo_number"  id="txt_wo_number" class="text_boxes" style="width:159px" placeholder="Double Click to Search" onDblClick="openmypage_req('x','WO Number Search');" readonly />
                      <input type="hidden" id="update_id" name="update_id" >
                      </td>
					  <td>&nbsp;</td>
					  <td>&nbsp;</td>
				  </tr>
					<tr>
						<td width="94" class="must_entry_caption" align="right">Company&nbsp;</td>
						<td width="211">
                        	<?
							   	echo create_drop_down( "cbo_company_name", 170, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "-- Select --", 0, "load_drop_down( 'requires/yarn_requisition_entry_controller', this.value, 'load_drop_down_supplier', 'supplier_td' );load_drop_down( 'requires/yarn_requisition_entry_controller', this.value+'__'+1, 'load_drop_down_buyer1', 'buy_td' );" );
 							?>
						</td>
                        <td width="122" class="must_entry_caption" align="right">Item Category&nbsp;</td>
						<td width="168"> 
                        	<?
							   	echo create_drop_down( "cbo_item_category", 170, $item_category,"", 1, "-- Select --", 1, "",1 );
 							?> 
                        </td>
                        <!--this field temporary hidden-->
						<td width="118" style="display:none" align="right">Supplier&nbsp;</td>
						<td width="171" id="supplier_td" style="display:none"> 
						  	<?
							   	echo create_drop_down( "cbo_supplier", 170, $blank_array,"", 1, "-- Select --", 0, "",0 );
 							?>
						</td>
                         <!--this field temporary hidden-->
                         <td  class="must_entry_caption" align="right">Delivery Date&nbsp;</td>
						<td ><input type="text" name="txt_delivery_date"  id="txt_delivery_date" class="datepicker"  style="width:159px" /></td>
					</tr>
					<tr>
						
						<td class="must_entry_caption" align="right">Pay Mode&nbsp;</td>
						<td ><?
							   	echo create_drop_down( "cbo_pay_mode", 170, $pay_mode,"", 1, "-- Select --", 0, "",0 );
 							?></td>
                        <td class="must_entry_caption" align="right">Requisition Date&nbsp;</td>
						<td ><input type="text" name="txt_wo_date" id="txt_wo_date" class="datepicker" style="width:159px"/></td>
                        <td align="right" class="must_entry_caption">Currency&nbsp;</td>
						<td ><?
							   	echo create_drop_down( "cbo_currency", 170, $currency,"", 1, "-- Select --", 2, "",0 );
 							?>						  <!-- when update and decrease row --></td>
					</tr>
					<tr>
                    	
						<td class="must_entry_caption" align="right">Source&nbsp;</td>
						<td ><?
							   	echo create_drop_down( "cbo_source", 170, $source,"", 1, "-- Select --", 0, "",0 );
 							?></td> 
						<td align="right">D/O No.&nbsp;</td>
						<td ><input type="text" name="txt_do_no"  id="txt_do_no" style="width:159px " class="text_boxes" /></td>
                        <td align="right">Attention&nbsp;</td>
						<td ><input type="text" name="txt_attention"  id="txt_attention" style="width:159px " class="text_boxes" /></td>
					</tr>
					<tr>
						<td align="right">Remarks&nbsp;</td>
						<td colspan="3"><input type="text" name="txt_remarks"  id="txt_remarks" style="width:492px " class="text_boxes" maxlength="150" /></td>
                        <td align="right">Ready to Approve&nbsp;</td>
                        <td>
                        <?
                        	echo create_drop_down( "cbo_ready_to_approved", 170, $yes_no,"", 1, "-- Select--", 2, "","","" );
                        ?>
                        </td>
					</tr>
                    
					<tr>
						<td align="center" height="10" colspan="6">
                        	<input type="button" id="set_button" class="image_uploader" style="width:100px; margin-left:30px; margin-top:2px;" value="Terms Condition" onClick="open_terms_condition_popup('requires/yarn_requisition_entry_controller.php?action=terms_condition_popup','Terms Condition')" />
                        </td>
					</tr>
                </table>
                <br />
                <table class="rpt_table" width="1080" cellspacing="0" cellpadding="0" id="tbl_purchase_item" border="1" rules="all">
                    <thead>
                        <th width="80">Job No</th>
                        <th width="90">Buyer Name</th>
                        <th width="120">Style</th>
                        <th width="80">Yarn Color</th>
                        <th width="70">Count</th>
                        <th width="100">Composition</th>
                        <th width="40">%</th>
                        <th width="100">Yarn Type</th>
                        <th width="60">UOM</th>
                        <th width="55">Requisition Qty.</th>
                        <th width="40">Rate</th>
                        <th width="55">Amount</th>
                        <th width="65">Yarn Inhouse Date</th>
                        <th width="80">Remarks</th>
                        <th > </th>
                    </thead>
                    <tbody id="details_part_list">
                        <tr class="general" id="tr_1">
                            <td align="center">
                            <input type="text" name="txtjobno_1" id="txtjobno_1" class="text_boxes" value="" style="width:75px;" onDblClick="openmypage_job(1)" placeholder="Doble Click For Job" readonly />
                            <input type="hidden" id="txtjobid_1" name="txtjobid_1" style="width:100px;">
                            <input type="hidden" name="txtrowid_1" id="txtrowid_1" class="text_boxes" value="" style="width:70px;" />
                            <input type="hidden" name="hiderow_1" id="hiderow_1" class="text_boxes" value="0" style="width:70px;" />
                            </td>
                            <td id="buy_td">
							<?
							   	echo create_drop_down( "cbobuyername_1", 90, "select id, buyer_name from lib_buyer where status_active=1 and is_deleted=0 order by buyer_name","id,buyer_name", 1, "-- Select --", 0, "" );
 							?>
                            </td>
                            <td align="center"><input type="text" name="txtstyleno_1" id="txtstyleno_1" class="text_boxes" value="" style="width:75px;" /></td>
                            <td align="center"><input type="text" name="txtyarncolor[]" id="txtyarncolor_1" class="text_boxes" value="GREY" style="width:75px;" onFocus="add_auto_complete( 1 )" /></td>
                            <td align="center">
                            <? 
								echo create_drop_down( "cbocount_1", 70, "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id,yarn_count",1,"-- Select --", 0, "",0,"" ); 
							?>
                            </td> 
                            <td align="center">
                            <?  
								echo create_drop_down( "cbocompone_1", 100, $composition,"", 1, "-- Select --", 0, "",0,"" ); 
							?>
                            </td> 
                            <td><input type="text" name="txtpacent_1" id="txtpacent_1" class="text_boxes" value="" style="width:40px;" /></td>
                            <td>
							<?  
								echo create_drop_down( "cbotype_1", 100, $yarn_type,"", 1, "-- Select --", $row[csf("type_id")], "",$disabled,"" ); 
							?>
                            </td>
                            <td>
                            <? 
								echo create_drop_down( "cbouom_1", 60, $unit_of_measurement,"", 1, "-- Select--", 12, "",1); 
							?>
                            </td>
                            <td><input type="text" id="reqqnty_1" name="reqqnty_1" class="text_boxes_numeric" style="width:55px" onKeyUp="calculate_amount(1)" /></td>
                            <td><input type="text" name="txtrate_1" id="txtrate_1" class="text_boxes_numeric" value="" style="width:40px;" onKeyUp="calculate_amount(1)" /></td>
                            <td><input type="text" name="txtamount_1" id="txtamount_1" class="text_boxes_numeric" value="" style="width:50px;" readonly /></td>
                            <td><input class="datepicker" type="text" style="width:65px;" name="txtyarndate_1" id="txtyarndate_1" placeholder="Select Date" /></td>	
                            <td><input type="text" name="txtremarks_1" id="txtremarks_1" class="text_boxes" value="" style="width:110px;" onClick="add_break_down_tr(1)" /></td>
                            <td><input type="button" id="decrease_1" name="decrease_1" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deletebreak_down_tr(1);" /></td>
                        </tr>
                    </tbody>
                </table>
				<table cellpadding="0" cellspacing="2" width="100%">
                	<tr>
				  		<td align="center" colspan="6" valign="middle" class="button_container"><div id="approved" style="float:left; font-size:24px; color:#FF0000;"></div>
							<?
								echo load_submit_buttons( $permission, "fnc_yarn_req_entry", 0,1 ,"reset_form('yarnRequisition_1','','','','','');",1); 
							?>
						</td>				
					</tr>
				</table> 
			</form>
		</fieldset>
    </div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>