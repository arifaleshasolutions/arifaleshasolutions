<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Subcon Batch Creation
Functionality	:	
JS Functions	:
Created by		:	Kausar 
Creation date 	: 	03.05.2014
Updated by 		: 		
Update date		: 
Oracle Convert 	:	Kausar		
Convert date	: 	24-05-2014	   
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
echo load_html_head_contents("Subcon Batch Creation Info", "../", 1, 1,'','','');

?>	
<script>

	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';
	
	var str_color = [<? echo substr(return_library_autocomplete( "select color_name from lib_color group by color_name", "color_name" ), 0, -1); ?>];

	$(document).ready(function(e)
	 {
            $("#txt_batch_color").autocomplete({
			 source: str_color
		  });
     });

	function add_break_down_tr( i )
	{ 
		if (form_validation('cbo_company_id','Company Name')==false)
		{
			return;
		}
		var row_num=$('#tbl_item_details tbody tr').length;
		
		if (row_num!=i)
		{
			return false;
		}
		else
		{ 
			i++;
	
			$("#tbl_item_details tbody tr:last").clone().find("input,select").each(function(){
				  
			$(this).attr({ 
			  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ i },
			  'name': function(_, name) { var name=name.split("_"); return name[0] +"_"+ i },
			  'value': function(_, value) { return value }              
			});
			 
			}).end().appendTo("#tbl_item_details");
				
			$("#tbl_item_details tbody tr:last").removeAttr('id').attr('id','tr_'+i);
			//$('#tr_' + i).find("td:eq(1)").removeAttr('id').attr('id','poNoTd_'+i);
			$('#tr_' + i).find("td:eq(1)").removeAttr('id').attr('id','itemDescTd_'+i);
			$('#tr_' + i).find("td:eq(2)").removeAttr('id').attr('id','DiaWidthType_'+i);
			
			$('#updateIdDtls_'+i).removeAttr("value").attr("value","");
			$('#processId_'+i).removeAttr("value").attr("value","");
			$('#txtRollNo_'+i).removeAttr("value").attr("value","");
			$('#txtItemDesc_'+i).removeAttr("value").attr("value","");
			$('#txtGsm_'+i).removeAttr("value").attr("value","");
			$('#txtDia_'+i).removeAttr("value").attr("value","");
			$('#txtBatchQnty_'+i).removeAttr("value").attr("value","");
			$('#processId_'+i).removeAttr("value").attr("value","");
			$('#txtPoNo_'+i).removeAttr("onDblClick").attr("onDblClick","openmypage_po("+i+");");
			//$('#cboDiaWidthType_'+i).val(0);
			
/*					$('#txtRollNo_'+i).removeAttr('placeholder','placeholder');
				$('#txtRollNo_'+i).removeAttr('onDblClick','onDblClick');
				$('#txtRollNo_'+i).removeAttr('readonly','readonly');
*/				
			$('#increase_'+i).removeAttr("value").attr("value","+");
			$('#decrease_'+i).removeAttr("value").attr("value","-");
			$('#increase_'+i).removeAttr("onclick").attr("onclick","add_break_down_tr("+i+");");
			$('#decrease_'+i).removeAttr("onclick").attr("onclick","fn_deleteRow("+i+");");
		}
		calculate_batch_qnty();
	}
	
	function fn_deleteRow(rowNo) 
	{ 
		var numRow = $('#tbl_item_details tbody tr').length; 
		if(numRow==rowNo && rowNo!=1)
		{
			var updateIdDtls=$('#updateIdDtls_'+rowNo).val();
			var txt_deleted_id=$('#txt_deleted_id').val();
			var selected_id='';
		
			if(updateIdDtls!='')
			{
				if(txt_deleted_id=='') selected_id=updateIdDtls; else selected_id=txt_deleted_id+','+updateIdDtls;
				$('#txt_deleted_id').val( selected_id );
			}
			
			$('#tbl_item_details tbody tr:last').remove();
		}
		calculate_batch_qnty();
	}
	
	function calculate_batch_qnty()
	{
		var numRow = $('#tbl_item_details tbody tr').length;
		var ddd={ dec_type:2, comma:0}
		math_operation( "txt_total_batch_qnty", "txtBatchQnty_", "+",numRow,ddd );
	}
	
	function openmypage_po(row_no)
	{
		var cbo_company_id=$('#cbo_company_id').val();
		var hide_job_no=$('#hide_job_no').val();
		var no_of_row=$('#tbl_item_details tbody tr').length;
		
		if(form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		
		var title = 'PO Selection Form';	
		var page_link = 'requires/subcon_batch_creation_controller.php?cbo_company_id='+cbo_company_id+'&hide_job_no='+hide_job_no+'&no_of_row='+no_of_row+'&action=po_popup';
 		
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=650px,height=370px,center=1,resize=1,scrolling=0','');
		
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var po_id=this.contentDoc.getElementById("po_id").value;
			var po_no=this.contentDoc.getElementById("po_no").value; 
			var job_no=this.contentDoc.getElementById("job_no").value;
			var item_id=this.contentDoc.getElementById("item_id").value;
			var process_id=this.contentDoc.getElementById("process_id").value;
			//alert (item_id);
			$('#poId_'+row_no).val(po_id);
			$('#txtPoNo_'+row_no).val(po_no);
			$('#processId_'+row_no).val(process_id);
			$('#hide_job_no').val(job_no);
			
			load_drop_down( 'requires/subcon_batch_creation_controller', po_id+"**"+row_no+"**"+item_id+"**"+process_id, 'load_drop_down_item_desc', 'itemDescTd_'+row_no );
		}
	}
	
	function fnc_batch_creation(operation)
	{
		if(operation==2)
		{
			show_msg('13');
			return;
		}
		
		if($('#txt_batch_weight').val()*1 < 0.1)
		{
			alert('Please Insert Batch Weight.');
			$('#txt_batch_weight').focus();
			return;
		}

		if($('#txt_batch_weight').val()*1!=($('#txt_total_batch_qnty').val()*1+$('#txt_tot_trims_weight').val()*1))
		{
			alert('Batch Weight and Total Batch Qnty+Trims Weight should be same.');
			return;
		}
		
		if( form_validation('cbo_company_id*txt_batch_number*txt_batch_date*txt_batch_weight*txt_batch_color','Company*Batch No*Batch Date*Batch Weight*Batch Color')==false )
		{
			return;
		}
		
		var txt_deleted_id=$('#txt_deleted_id').val();
		var row_num=$('#tbl_item_details tbody tr').length;
		var data_all="";
		//alert (row_num); return;

		for (var i=1; i<=row_num; i++)
		{
			var item_des_text=get_dropdown_text('cboItemDesc_'+i);
			//alert (item_des_text);return;
			$('#txtItemDesc_'+i).val(item_des_text);
			if (form_validation('txtBatchQnty_'+i,'Batch Qty')==false)
			{
				return;
			}
			data_all+=get_submitted_data_string('txtPoNo_'+i+'*poId_'+i+'*cboItemDesc_'+i+'*txtItemDesc_'+i+'*txtGsm_'+i+'*txtDia_'+i+'*txtRollNo_'+i+'*txtBatchQnty_'+i+'*updateIdDtls_'+i+'*cboDiaWidthType_'+i,"../",i);
		}
		
		//alert(data_all);return;
		var data="action=save_update_delete&operation="+operation+get_submitted_data_string('txt_batch_sl_no*cbo_company_id*cbo_batch_against*batch_no_creation*txt_batch_number*txt_batch_date*txt_batch_weight*txt_tot_trims_weight*txt_ext_no*txt_batch_color*cbo_color_range*txt_process_id*update_id*hide_update_id',"../")+data_all+'&total_row='+row_num+'&txt_deleted_id='+txt_deleted_id;
		//alert (data);return;
		freeze_window(operation);
		
		http.open("POST","requires/subcon_batch_creation_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange =fnc_batch_creation_Reply_info;
	}
	
	function fnc_batch_creation_Reply_info()
	{
		if(http.readyState == 4) 
		{
			//release_freezing(); 
			//alert(http.responseText);//return;
			var reponse=trim(http.responseText).split('**');	
				
			show_msg(reponse[0]);
			if(reponse[0]==15) 
			{ 
				 setTimeout('fnc_batch_creation('+ reponse[1] +')',8000); 
				 return;
			}
			else if((reponse[0]==0 || reponse[0]==1))
			{
				document.getElementById('update_id').value = reponse[1];
				document.getElementById('txt_batch_sl_no').value = reponse[2];
				document.getElementById('txt_batch_number').value = reponse[3];
				
				var batch_against=$('#cbo_batch_against').val();
				
				if(batch_against==2)
				{
					document.getElementById('hide_update_id').value = reponse[1];
				}
				else
				{
					document.getElementById('hide_update_id').value = '';
				}
				//alert (reponse[1])
				
				show_list_view(batch_against+'**'+reponse[1],'batch_details','batch_details_container','requires/subcon_batch_creation_controller','');
				set_button_status(1, permission, 'fnc_batch_creation',1);
				//reset_form('batchcreation_1','','txtPoNo_1*poId_1*processId_1*cboItemDesc_1*txtItemDesc_1*txtGsm_1*txtDia_1*cboDiaWidthType_1*txtRollNo_1*updateIdDtls_1*txtBatchQnty_1*txt_total_batch_qnty','','$(\'#tbl_item_details tbody tr:not(:first)\').remove();')
			}
			release_freezing();	
		}
	}
	
	function openmypage_batchNo()
	{
		
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		else
		{ 
			var cbo_company_id = $('#cbo_company_id').val();
			var batch_against = $('#cbo_batch_against').val();
			
			var title = 'Batch No Selection Form';	
			var page_link = 'requires/subcon_batch_creation_controller.php?cbo_company_id='+cbo_company_id+'&action=batch_popup';
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=650px,height=370px,center=1,resize=1,scrolling=0','');
			
			emailwindow.onclose=function()
			{
				var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
				var batch_id=this.contentDoc.getElementById("hidden_batch_id").value;
				//alert(batch_id);return;
				if(batch_id!="")
				{
					freeze_window(5);
					get_php_form_data(batch_against+'**'+batch_id, "populate_data_from_search_popup", "requires/subcon_batch_creation_controller" );
				    show_list_view(batch_against+'**'+batch_id,'batch_details','batch_details_container','requires/subcon_batch_creation_controller','');
					release_freezing();
					$('#txt_deleted_id').val('');
					calculate_batch_qnty();
				} 
			}
		}
	}
	
	function openmypage_process()
	{
		var txt_process_id = $('#txt_process_id').val();
		var title = 'Process Name Selection Form';	
		var page_link = 'requires/subcon_batch_creation_controller.php?txt_process_id='+txt_process_id+'&action=process_name_popup';
		  
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=400px,height=370px,center=1,resize=1,scrolling=0','');
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var process_id=this.contentDoc.getElementById("hidden_process_id").value;	 //Access form field with id="emailfield"
			var process_name=this.contentDoc.getElementById("hidden_process_name").value;
			$('#txt_process_id').val(process_id);
			$('#txt_process_name').val(process_name);
		}
	}
	
	function active_inactive(batch_against)
	{
		reset_form('','','txt_ext_no*cbo_color_range*txt_process_name*txt_process_id*txt_batch_color*txtPoNo_1*poId_1*cboItemDesc_1*txtRollNo_1*txtBatchQnty_1*txt_total_batch_qnty*hide_job_no','','$(\'#tbl_item_details tbody tr:not(:first)\').remove();','');//
		//var batch_against= $('#cbo_batch_against').val();
		
		$('#txtRollNo_1').val('');
		
		if(batch_against==1 )
		{
			$('#txt_ext_no').attr('disabled','disabled');
			$('#txt_batch_color').removeAttr('disabled','disabled');
			$('#cbo_color_range').removeAttr('disabled','disabled');
			$('#txt_process_name').removeAttr('disabled','disabled');
			$('#txt_batch_number').removeAttr('readOnly','readOnly');
			$('#txtBatchQnty_1').removeAttr('disabled','disabled');
			
		 	$('#txtRollNo_1').removeAttr('disabled','disabled');
		}
		else if(batch_against==2)
		{
			$('#txt_ext_no').removeAttr('disabled','disabled');
			$('#txt_batch_number').val('');
			$('#txt_batch_number').attr('readOnly','readOnly');
			$('#txtBatchQnty_1').attr('disabled','disabled');
			$('#txt_batch_color').attr('disabled','disabled');
			$('#update_id').val('');
			$('#hide_update_id').val('');
			$('#hide_batch_against').val('');
			$('#cbo_color_range').attr('disabled','disabled');
			$('#txt_process_name').attr('disabled','disabled');
			$('#txtPoNo_1').attr('disabled','disabled');
			$('#cboItemDesc_1').attr('disabled','disabled');
			$('#txtGsm_1').attr('disabled','disabled');
			$('#txtDia_1').attr('disabled','disabled');
			$('#txtRollNo_1').attr('disabled','disabled');
			$('#cboDiaWidthType_1').attr('disabled','disabled');
		}
	}
 </script>
</head>

<body onLoad="set_hotkey();">
<div style="width:100%;">
	<? echo load_freeze_divs ("../",$permission); ?>
    <div style="width:870px; float:left" align="center">
    <fieldset style="width:870px;">
    <legend>Batch Creation</legend> 
        <form name="batchcreation_1" id="batchcreation_1"> 
            <fieldset style="width:840px;">
                <table width="830" align="center" border="0">
                    <tr>
                        <td width="110" colspan="2" align="right"><b>Batch Serial No</b></td>
                        <td colspan="2">
                            <input type="text" name="txt_batch_sl_no" id="txt_batch_sl_no" class="text_boxes" style="width:160px;" placeholder="Display" disabled />
                        </td>
                    </tr>
                    <tr><td></td></tr>
                    <tr>
                        <td class="must_entry_caption">Company</td>
                        <td>
                            <?
                                echo create_drop_down( "cbo_company_id", 172, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, '--Select Company--', 0,"",'','','','','',3);
                            ?>                              
                        </td>
                        <td class="must_entry_caption">Batch Color</td>
                        <td>
                            <input type="text" name="txt_batch_color" id="txt_batch_color" class="text_boxes" value="" style="width:160px;" tabindex="10" />
                        </td>
                    </tr>
                    <tr>
                        <td width="110" class="must_entry_caption">Batch Against</td>
                        <td>
                            <?
                                echo create_drop_down( "cbo_batch_against", 172, $batch_against,"", 1, '--- Select ---', 1, "active_inactive(this.value);",'','1,2','','','',1 );
                            ?>                              
                        </td>
                        <td>Color Range</td>
                        <td>
                            <?
                                echo create_drop_down( "cbo_color_range", 172, $color_range,"",1, "-- Select --", 0, "" );
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="must_entry_caption">Batch Number</td>
                        <td>
                            <input type="text" name="txt_batch_number" id="txt_batch_number" class="text_boxes" style="width:160px;" placeholder="Browse or Edit" onDblClick="openmypage_batchNo()" tabindex="4" />
                        </td>
                        <td width="110" class="must_entry_caption">Batch Weight </td>
                        <td>
                            <input type="text" name="txt_batch_weight" id="txt_batch_weight" class="text_boxes_numeric" style="width:160px;" tabindex="7" />
                        </td>
                    </tr>
                    <tr>
                        <td>Extention No.</td>
                        <td>
                            <input type="text" name="txt_ext_no" id="txt_ext_no" class="text_boxes_numeric" style="width:160px;" disabled="disabled" tabindex="5" />
                        </td>
                        <td>Total Trims Weight</td>
                        <td>
                            <input type="text" name="txt_tot_trims_weight" id="txt_tot_trims_weight" class="text_boxes_numeric" style="width:160px;" tabindex="8"/>
                        </td>
                    </tr>
                    <tr>
                        <td width="130" class="must_entry_caption">Batch Date</td>
                        <td>
                            <input type="text" name="txt_batch_date" id="txt_batch_date" class="datepicker" style="width:160px;" tabindex="6" value="<? echo date("d-m-Y"); ?>" />
                        </td>
                        <td>Process Name</td>
                        <td>
                            <input type="text" name="txt_process_name" id="txt_process_name" class="text_boxes" style="width:300px;" placeholder="Double Click To Search" onDblClick="openmypage_process();" tabindex="12" readonly />
                            <input type="hidden" name="txt_process_id" id="txt_process_id" />
                        </td>
                    </tr>
                 </table>
            </fieldset>                 
            <fieldset style="width:850px; margin-top:10px">
            <legend>Item Details</legend>
                <table cellpadding="0" cellspacing="0" width="830" class="rpt_table" border="1" rules="all" id="tbl_item_details">
                    <thead>
                        <th class="must_entry_caption">PO No.</th>
                        <th>Item Description</th>
                        <th>GSM</th>
                        <th>Dia</th>
                        <th>Dia/ W. Type</th>
                        <th>Roll No.</th>
                        <th class="must_entry_caption">Batch Qty</th>
                        <th></th>
                    </thead>
                    <tbody id="batch_details_container">
                        <tr class="general" id="tr_1">
                            <td id="">	
                            	<input type="text" name="txtPoNo_1"  id="txtPoNo_1" class="text_boxes" style="width:100px" placeholder="Double Click or Write" onDblClick="openmypage_po(1)" />
                                <input type="hidden" name="poId_1" id="poId_1" style="width:50px" class="text_boxes" readonly />
                                <input type="hidden" name="processId_1" id="processId_1" style="width:50px" class="text_boxes" readonly />
                            </td>                             
                            <td id="itemDescTd_1">
                                <?
                                    echo create_drop_down( "cboItemDesc_1", 180, $blank_array,"", 1, "-- Select Item Desc --", 0, "" );
                                ?>
                                 <input type="hidden" name="txtItemDesc_1" id="txtItemDesc_1" class="text_boxes" style="width:60px" />
                            </td>
                            <td>
                                <input type="text" name="txtGsm_1" id="txtGsm_1" class="text_boxes_numeric" style="width:60px" />
                            </td>
                            <td>
                                <input type="text" name="txtDia_1" id="txtDia_1" class="text_boxes_numeric" style="width:60px" />
                            </td>
                            <td id="DiaWidthType_1">
                                <?
									echo create_drop_down( "cboDiaWidthType_1", 110, $fabric_typee,"",1, "-- Select --", 0, "" );
                                ?>
                            </td>                              
                            <td>
                                <input type="text" name="txtRollNo_1" id="txtRollNo_1" class="text_boxes_numeric" style="width:80px" />
                                <input type="hidden" name="hideRollNo_1" id="hideRollNo_1" class="text_boxes" readonly />
                                
                                <input type="hidden" name="updateIdDtls_1" id="updateIdDtls_1" class="text_boxes" readonly />
                            </td>
                            <td>
                                <input type="text" name="txtBatchQnty_1"  id="txtBatchQnty_1" class="text_boxes_numeric" onKeyUp="calculate_batch_qnty();" style="width:90px" />
                            </td>
                            <td width="65">
                                <input type="button" id="increase_1" name="increase_1" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(1)" />
                                <input type="button" id="decrease_1" name="decrease_1" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);" />
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="tbl_bottom">
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>Sum</td>
                        <td><input type="text" name="txt_total_batch_qnty" id="txt_total_batch_qnty" class="text_boxes_numeric" style="width:90px" readonly /></td>
                        <td><input type="hidden" name="txt_deleted_id" id="txt_deleted_id" class="text_boxes_numeric" style="width:90px" readonly /></td>
                    </tfoot>
                </table>
            </fieldset> 
            <table width="830">
                <tr>
                    <td colspan="4" align="center" class="button_container">
                        <? 
                            $date=date('d-m-Y');
							//echo load_submit_buttons($permission,"fnc_batch_creation",0,0,"reset_form('batchcreation_1','list_color','txtPoNo_1*poId_1*processId_1*cboItemDesc_1*cboDiaWidthType_1*txtRollNo_1*updateIdDtls_1*txtBatchQnty_1','','$(\'#tbl_item_details tbody tr:not(:first)\').remove();')",1);
                            echo load_submit_buttons($permission, "fnc_batch_creation",0,0,"reset_form('batchcreation_1','list_color','','cbo_batch_against,1*txt_batch_date,".$date."','disable_enable_fields(\'cbo_color_range*txt_batch_color*txt_process_name*txtPoNo_1*poId_1*cboItemDesc_1*txtItemDesc_1*txtGsm_1*txtDia_1*cboDiaWidthType_1*txtRollNo_1*txtBatchQnty_1*hide_job_no\',0)');$('#txt_ext_no').val('');$('#txt_ext_no').attr('disabled','disabled');$('#txt_batch_number').removeAttr('readOnly','readOnly');$('#tbl_item_details tbody tr:not(:first)').remove();",1);
                        ?> 
                        <input type="hidden" name="update_id" id="update_id"/>
                        <input type="hidden" name="hide_update_id" id="hide_update_id"/>
                        <input type="hidden" name="hide_batch_against" id="hide_batch_against"/>
                        <input type="hidden" name="roll_maintained" id="roll_maintained" readonly>
                        <input type="hidden" name="batch_no_creation" id="batch_no_creation" readonly>
                        <input type="hidden" name="hide_job_no" id="hide_job_no" readonly><!--For Duplication Check-->
                    </td>	  
                </tr>
            </table>
        </form>
    </fieldset>
    </div>
    <div id="list_color" style="width:350px; overflow:auto; float:left; padding-top:5px; margin-top:5px; position:relative; margin-left:10px"></div>
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>