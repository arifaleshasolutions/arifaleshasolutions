<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create Dyeing Production Entry

Functionality	:	
JS Functions	:
Created by		:	Aziz
Creation date 	: 	12-04-2014
Updated by 		: 	Ashraful 	
Update date		: 	28-2-2015   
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
echo load_html_head_contents("Slitting Squeezing Entry Info","../../", 1, 1, "",'1','');

?>
<script>
var permission='<? echo $permission; ?>';
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php";
	
var str_color = [<? echo substr(return_library_autocomplete( "select color_name from lib_color group by color_name", "color_name" ), 0, -1); ?>];
$(document).ready(function(e)
 {
		$("#txt_color").autocomplete({
		 source: str_color
	  });
 });


function scan_batchnumber(str)
{
var cbo_company_id = $('#cbo_company_id').val();
var response=return_global_ajax_value( cbo_company_id+"**"+str, 'check_batch_no_scan', '', 'requires/slitting_squeezing_controller');
$('#txt_batch_no').val(response);
 $('#cbo_company_id').focus();	return;
/*var response=response.split("_");
if(response[0]==0)
	{
		$('#txt_batch_no').val('');
		$('#hidden_batch_id').val(''); 
		//$('#cbo_company_id').val(''); 
		$('#txt_update_id').val(''); 
		$('#cbo_sub_process').val('');
		$('#txt_process_end_date').val('');
		$('#txt_end_hours').val('');
		$('#txt_end_minutes').val('');
		$('#cbo_machine_name').val('');
		$('#txt_remarks').val('');
		reset_form('slittingsqueezing_1','','','','$(\'#list_fabric_desc_container tr:not(:first)\').remove();');
	}
else
	{
	$('#hidden_batch_id').val(response[1]);
	get_php_form_data(response[1]+'_'+str, "populate_data_from_batch", "requires/slitting_squeezing_controller" );
	var cbo_company_id = $('#cbo_company_id').val();
	
	show_list_view(response[1]+'_'+cbo_company_id,'show_fabric_desc_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
	get_php_form_data(document.getElementById('cbo_company_id').value+'**'+document.getElementById('cbo_floor').value+'**'+document.getElementById('cbo_machine_name').value, 'populate_data_from_machine', 'requires/slitting_squeezing_controller' );
	var roll_variable = $('#roll_maintained').val();
	show_list_view( response[1]+"_"+roll_variable,'show_dtls_list_view','list_container','requires/slitting_squeezing_controller','');
	//$('#txt_batch_no').focus();
	 $('#cbo_company_id').focus();	
	}*/
}


$('#txt_batch_no').live('keydown', function(e) {
	
    if (e.keyCode === 13) 
	 {
     e.preventDefault();
	 scan_batchnumber(this.value); 
     }
});


function openmypage_batchnum()
{
	
	//if (form_validation('cbo_company_id','Company')==false)
	//{
	//	return;
//	}
	//else
	//{
		$("#txt_batch_no").val('');
		var page_link='requires/slitting_squeezing_controller.php?cbo_company_id='+cbo_company_id+'&action=batch_number_popup';
		var title='Batch Number Popup';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=820px,height=420px,center=1,resize=1,scrolling=0','../');
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0];
			var batch_id=this.contentDoc.getElementById("hidden_batch_id").value;
			//alert( batch_id)
			if(batch_id!="")
			{
				freeze_window(5);
				get_php_form_data(batch_id, "populate_data_from_batch", "requires/slitting_squeezing_controller" );
				var cbo_company_id = $('#cbo_company_id').val();
				show_list_view(batch_id+'_'+cbo_company_id,'show_fabric_desc_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
				var roll_variable = $('#roll_maintained').val();
				show_list_view( batch_id+"_"+roll_variable,'show_dtls_list_view','list_container','requires/slitting_squeezing_controller','');
				release_freezing();
			}
			get_php_form_data(document.getElementById('cbo_company_id').value+'**'+document.getElementById('cbo_floor').value+'**'+document.getElementById('cbo_machine_name').value, 'populate_data_from_machine', 'requires/slitting_squeezing_controller' );
			if($("#roll_maintained").val()==1)
			{
			$('#txt_issue_chalan').focus();
			}
		}
	//}
}
	
function check_batch()
{
	var batch_no=$('#txt_batch_no').val();
	var cbo_company_id = $('#cbo_company_id').val();
	if(batch_no!="")
	{
		var response=return_global_ajax_value( cbo_company_id+"**"+batch_no, 'check_batch_no', '', 'requires/slitting_squeezing_controller');
		var response=response.split("_");
		if(response[0]==0)
		{
			alert('Batch no not found.');
			$('#txt_batch_no').val('');
			$('#hidden_batch_id').val(''); 
			//$('#cbo_company_id').val(''); 
			$('#txt_update_id').val(''); 
			$('#cbo_sub_process').val('');
			$('#txt_process_end_date').val('');
			$('#txt_end_hours').val('');
			$('#txt_end_minutes').val('');
			$('#cbo_machine_name').val('');
			$('#txt_remarks').val('');
			reset_form('slittingsqueezing_1','','','','$(\'#list_fabric_desc_container tr:not(:first)\').remove();');
		}
		else
		{
			$('#hidden_batch_id').val(response[1]);
		
			//get_php_form_data(response[1], "populate_data_from_batch", "requires/slitting_squeezing_controller" );
			get_php_form_data(response[1]+'_'+batch_no, "populate_data_from_batch", "requires/slitting_squeezing_controller" );
			var cbo_company_id = $('#cbo_company_id').val();
			show_list_view(response[1]+'_'+cbo_company_id,'show_fabric_desc_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
			var roll_variable = $('#roll_maintained').val();
			show_list_view( response[1]+"_"+roll_variable,'show_dtls_list_view','list_container','requires/slitting_squeezing_controller','');
			get_php_form_data(document.getElementById('cbo_company_id').value+'**'+document.getElementById('cbo_floor').value+'**'+document.getElementById('cbo_machine_name').value, 'populate_data_from_machine', 'requires/slitting_squeezing_controller' );
		 $('#cbo_sub_process').focus();	
		}
	}
}


function fnc_move_cursor(val,id, field_id,lnth,max_val)
{
	var str_length=val.length;
	if(str_length==lnth)
	{
		$('#'+field_id).select();
		$('#'+field_id).focus();
	}
	if(val>max_val)
	{
		document.getElementById(id).value=max_val;
	}
}


function fnc_pro_fab_subprocess( operation )
{
	
	
	
	if( form_validation('cbo_company_id*txt_batch_no*txt_process_end_date*txt_process_start_date*txt_process_date*txt_process_end_date*txt_batch_ID','Company* Batch No*Production Date*Start Date*Process Date*Batch ID')==false )
	{
	return;
	} 
	
	
	if($("#cbo_service_source").val()==3)
	{
	if( form_validation('txt_recevied_chalan','Received Chalan')==false )
	{
	return;
	} 
	
		
	}
	var end_hours=document.getElementById('txt_end_hours').value;	
	var end_minutes=document.getElementById('txt_end_minutes').value;
	var start_hours=document.getElementById('txt_start_hours').value;	
	var start_minutes=document.getElementById('txt_start_minutes').value;
	if( end_hours=="" ||  end_minutes=="" || start_hours=="" ||  start_minutes=="")
	{
	alert('Hour & Minute Must fill Up');
	return;	
	} 
	var row_num=$('#tbl_item_details tbody tr').length-1;
	var data_all="";

   if($("#roll_maintained"	).val()==1)
	{
		
		for (var i=1; i<=row_num; i++)
		{
		if (document.getElementById('checkRow_'+i).checked==true)
		{ 
			document.getElementById('checkRow_'+i).value=1;
			if (form_validation('txtroll_'+i+'*txtproductionqty_'+i,'Roll*Prod Qnty')==false)
			{
			return;
			}
		 
		}
		else { document.getElementById('checkRow_'+i).value=0;}	
		data_all+=get_submitted_data_string('txtconscomp_'+i+'*txtgsm_'+i+'*txtbodypart_'+i+'*txtdiawidth_'+i+'*txtbatchqnty_'+i+'*txtprodid_'+i+'*updateiddtls_'+i+'*txtdiawidthID_'+i+'*txtroll_'+i+'*txtproductionqty_'+i+'*txtproductionqty_'+i+'*txtlot_'+i+'*txtyarncount_'+i+'*rollid_'+i+'*checkRow_'+i,"../../",i);
		}
}
else
{
	
	for (var i=1; i<=row_num; i++)
	{
		/*if (form_validation('txtroll_'+i+'*txtproductionqty_'+i,'Roll*Prod Qnty')==false)
		{
		return;
		}*/
		data_all+=get_submitted_data_string('txtconscomp_'+i+'*txtgsm_'+i+'*txtbodypart_'+i+'*txtdiawidth_'+i+'*txtbatchqnty_'+i+'*txtprodid_'+i+'*updateiddtls_'+i+'*txtdiawidthID_'+i+'*txtroll_'+i+'*txtproductionqty_'+i,"../../",i);
		
	}
}
		
	var data="action=save_update_delete&operation="+operation+get_submitted_data_string('cbo_company_id*txt_issue_chalan*txt_issue_mst_id*cbo_service_source*cbo_service_company*txt_recevied_chalan*txt_batch_no*hidden_batch_id*txt_batch_ID*cbo_sub_process*txt_process_end_date*txt_process_date*txt_end_hours*txt_end_minutes*cbo_machine_name*txt_remarks*txt_ext_id*txt_update_id*cbo_floor*cbo_shift_name*txt_process_start_date*txt_start_hours*txt_start_minutes*roll_maintained',"../../")+data_all+'&total_row='+row_num;
	//alert(data);return;
//freeze_window(operation);
http.open("POST","requires/slitting_squeezing_controller.php",true);
http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
http.send(data);
http.onreadystatechange = fnc_pro_fab_subprocess_response;
}
	function fnc_pro_fab_subprocess_response()
	{
	if(http.readyState == 4) 
	{
		//alert (http.responseText);
		var reponse=trim(http.responseText).split('**');
		show_msg(reponse[0]);
		//document.getElementById('txt_batch_no').value = reponse[1];
		document.getElementById('txt_update_id').value = reponse[1];
		var batch_id=$("#txt_batch_ID").val();
		
		show_list_view( batch_id+"_"+reponse[2],'show_dtls_list_view','list_container','requires/slitting_squeezing_controller','');//show_list_view(document.getElementById('txt_batch_ID').value,'show_fabric_desc_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
        $("#list_fabric_desc_container").text('');
		set_button_status(0, permission, 'fnc_pro_fab_subprocess',1,1);
		//release_freezing();
	}
	}
	function fnResetForm()
	{
		reset_form('slittingsqueezing_1','','','','$(\'#list_fabric_desc_container tr:not(:first)\').remove();');
	}
	
	

function openmypage_process()
	{
		var txt_process_id = $('#txt_process_id').val();
		var title = 'Process Name Selection Form';	
		var page_link = 'requires/slitting_squeezing_controller.php?txt_process_id='+txt_process_id+'&action=process_name_popup';
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=400px,height=370px,center=1,resize=1,scrolling=0','../');
		emailwindow.onclose=function()
		{
		var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
		var process_id=this.contentDoc.getElementById("hidden_process_id").value;	 //Access form field with id="emailfield"
		var process_name=this.contentDoc.getElementById("hidden_process_name").value;
		$('#txt_process_id').val(process_id);
		$('#txt_process_name').val(process_name);
		}
	}
	
	function openmypage_issue_challan()
	{
		var cbo_company_id = $('#cbo_company_id').val();
		var batch_id = $('#txt_batch_ID').val();
		
		if (form_validation('cbo_company_id','Company')==false)
		{
			return;
		}
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/slitting_squeezing_controller.php?cbo_company_id='+cbo_company_id+'&action=issue_challan_popup','Issue Popup', 'width=780px,height=350px,center=1,resize=1,scrolling=0','../')
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
			var issue_id=this.contentDoc.getElementById("hidden_system_id").value;	 //challan Id and Number
			if(issue_id!="")
			{
				
				get_php_form_data(issue_id, "populate_data_from_data", "requires/slitting_squeezing_controller");
				var hidden_roll_id = $('#txt_roll_id').val();
				show_list_view(batch_id+'_'+hidden_roll_id+'_'+cbo_company_id,'show_fabric_issue_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
			
				
			}
		}
	}
	
	
	
	
	
	$('#txt_issue_chalan').live('keydown', function(e) {
	
    if (e.keyCode === 13) 
	 {
     e.preventDefault();
	 check_issue_challan_scan(this.value); 
     }
     });
	
	function check_issue_challan_scan(str) //Issue Challan
	{
		var issue_chalan=$('#txt_issue_chalan').val();
		var cbo_company_id = $('#cbo_company_id').val();
		var batch_id=$('#hidden_batch_id').val();
		if(issue_chalan!="")
		{
			var response=return_global_ajax_value( cbo_company_id+"**"+issue_chalan, 'check_issue_challan_no_scan', '', 'requires/slitting_squeezing_controller');
			var response=response.split("_");			
			if(response[0]==0)
			{
				alert('Issue Challan  not found.');
				$('#txt_issue_chalan').val('');
				$('#txt_issue_mst_id').val(''); 
				$('#txt_roll_id').val('');
				$('#cbo_service_source').val('');
				$('#cbo_service_company').val('');
				$('#txt_recevied_chalan').val('');
			}
			else
			{
				
				get_php_form_data(response[1], "populate_data_from_data", "requires/slitting_squeezing_controller" );
				var hidden_roll_id = $('#txt_roll_id').val();
				show_list_view(batch_id+'_'+hidden_roll_id+'_'+cbo_company_id,'show_fabric_issue_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
			}
		
		}
	}
	
	
	
	
	
	
	
	
	function check_issue_challan() //Issue Challan
	{
		var issue_chalan=$('#txt_issue_chalan').val();
		var cbo_company_id = $('#cbo_company_id').val();
		var batch_id=$('#hidden_batch_id').val();
		if(issue_chalan!="")
		{
			var response=return_global_ajax_value( cbo_company_id+"**"+issue_chalan, 'check_issue_challan_no', '', 'requires/slitting_squeezing_controller');
			var response=response.split("_");
			
			if(response[0]==0)
			{
				alert('Issue Challan  not found.');
				$('#txt_issue_chalan').val('');
				$('#txt_issue_mst_id').val(''); 
				$('#txt_roll_id').val('');
				$('#cbo_service_source').val('');
				$('#cbo_service_company').val('');
				$('#txt_recevied_chalan').val('');
			}
			else
			{
				
				get_php_form_data(response[1], "populate_data_from_data", "requires/slitting_squeezing_controller" );
				var hidden_roll_id = $('#txt_roll_id').val();
				show_list_view(batch_id+'_'+hidden_roll_id+'_'+cbo_company_id,'show_fabric_issue_listview','list_fabric_desc_container','requires/slitting_squeezing_controller','');
			}
		
		}
	}
	
	
	
	function roll_maintain()
	{ 
		var com=$('#cbo_company_id').val();
		get_php_form_data($('#cbo_company_id').val(),'roll_maintained','requires/slitting_squeezing_controller' );
		var roll_maintained=$('#roll_maintained').val();
		if(roll_maintained==1)
		{
		//$("txt_issue_chalan").removeAttr('disabled');
		$('#txt_issue_chalan').removeAttr('disabled','disabled');
		//$('#txt_issue_chalan').attr('disabled','disabled');
		$('#txt_issue_chalan').attr('placeholder','Write/Browse/Scan');
		$('#roll_status_td').text('Roll No');
		
		}
		else
		{
		$('#roll_status_td').text('Number of Roll');
		$('#txt_issue_chalan').attr('disabled','disabled');
		}
	}
	
function change_css(source_id)	
{
	if(source_id==3)
	{
		document.getElementById('recevied_chalan_td').innerHTML="Received Challan";
		$('#recevied_chalan_td').css('color','blue');
	}
	else
	{
		document.getElementById('recevied_chalan_td').innerHTML="Received Challan";
		$('#recevied_chalan_td').css('color','black');
	}
}
</script>
</head>
<body onLoad="set_hotkey();$('#txt_batch_no').focus();">
<div style="width:100%;" align="center">
<? echo load_freeze_divs ("../../",$permission); ?>
    <form name="slittingsqueezing_1" id="slittingsqueezing_1" autocomplete="off" >
    <div style="width:1150px; float:left;"  align="center">   
        <fieldset style="width:1150px;">
        <table cellpadding="0" cellspacing="1" width="1150" border="0" align="center">
            <tr>
                <td width="23%" valign="top">
                    <fieldset>
                    <legend>Input Area</legend>
                    <table cellpadding="0" cellspacing="2" width="100%" id="main_tbl">
                        <tr> 
                            <td width="" class="must_entry_caption">Batch No.</td>
                            <td>
                                <input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:122px;" placeholder="Write/Browse/Scan" maxlength="20" title="Maximum 20 Character" onDblClick="openmypage_batchnum();" onChange="check_batch();" />
                                <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" class="text_boxes" readonly />
                               <!-- <input type="hidden" name="txt_ext_id" id="txt_ext_id" style="width:100px;" class="text_boxes" readonly />-->
                            </td>
                        </tr>
                        <tr>
                         <td class="must_entry_caption" width="130">Company</td>
                            <td>
                                <?
                                    echo create_drop_down( "cbo_company_id", 135, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, "--Select Company--", $selected, "load_drop_down('requires/slitting_squeezing_controller', this.value, 'load_drop_floor', 'floor_td' );roll_maintain();" );
                                ?>
                                <input type="hidden" name="txt_update_id" id="txt_update_id" style="width:100px;" class="text_boxes" readonly />
                            </td>
                        </tr>
                          <tr>
                            <td class="">Issue Challan</td>
                            <td>
                                <input type="text" name="txt_issue_chalan" id="txt_issue_chalan"  class="text_boxes" style="width:122px;" placeholder="Write/Browse/Scan"  onDblClick="openmypage_issue_challan();" onChange="check_issue_challan();"   />
                                <input type="hidden" name="txt_issue_mst_id" id="txt_issue_mst_id" style="width:100px;" class="text_boxes" readonly />
                                <input type="hidden" name="txt_roll_id" id="txt_roll_id" style="width:100px;" class="text_boxes" readonly />
                                 <input type="hidden" name="roll_maintained" id="roll_maintained" style="width:100px;" class="text_boxes"  />
                            </td>
                        </tr>
                        <tr>
                        <td class="must_entry_caption">Service Source</td>
                        <td>
							<?
                                echo create_drop_down( "cbo_service_source", 135, $knitting_source, "", 1, "-- Select --", $selected, "load_drop_down( 'requires/slitting_squeezing_controller',this.value+'**'+$('#cbo_company_id').val(),'load_drop_down_knitting_com','dyeing_company_td' );change_css(this.value);","","1,3" );
                            ?>
                        </td>
                        
                        </tr>
                        <tr>
                        <td  class="must_entry_caption">Service Company</td>
                        <td id="dyeing_company_td">
                            <?
                                echo create_drop_down( "cbo_service_company", 135, $blank_array,"", 1, "-- Select --", $selected, "","","" );
                            ?>
                        </td>
                        </tr>
                         <tr>
                            <td class="must_entry_caption" id="recevied_chalan_td">Received Chalan</td>
                            <td>
                                <input type="text" name="txt_recevied_chalan" id="txt_recevied_chalan"  class="text_boxes" style="width:122px;"   />
                            </td>
                        </tr>
                         
                        <tr>
                            <td class="">Process </td>
                            <td>
                               <?
								   echo create_drop_down( "cbo_sub_process", 135, $conversion_cost_head_array,"", 0, "-- Select --", 0, "","","63" );
                               ?>
                                <!--<input type="text" name="txt_process_name" id="txt_process_name" class="text_boxes" style="width:122px;" placeholder="Double Click To Search" onDblClick="openmypage_process();" readonly />
                            <input type="hidden" name="txt_process_id" id="txt_process_id" />-->
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Production Date</td>
                            <td>
                                <input type="text" name="txt_process_end_date" id="txt_process_end_date" class="datepicker" style="width:122px;" readonly/>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Process Start Date</td>
                            <td>
                                <input type="text" name="txt_process_start_date" id="txt_process_start_date" class="datepicker" style="width:122px;" readonly/>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Process Start Time</td>
                            <td>
                                 <input type="text" name="txt_start_hours" id="txt_start_hours" class="text_boxes_numeric" placeholder="Hours" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_start_hours','txt_start_minutes',2,23)" />
                                <input type="text" name="txt_start_minutes" id="txt_start_minutes" class="text_boxes_numeric" placeholder="Minutes" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_start_minutes','txt_end_date',2,59)" />
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Process End Date</td>
                            <td>
                                <input type="text" name="txt_process_date" id="txt_process_date" class="datepicker" style="width:122px;" readonly/>
                            </td>
                        </tr>
                        <tr>
                            <td class="must_entry_caption">Process End Time</td>
                            <td>
                                 <input type="text" name="txt_end_hours" id="txt_end_hours" class="text_boxes_numeric" placeholder="Hours" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_end_hours','txt_end_minutes',2,23)" />
                                <input type="text" name="txt_end_minutes" id="txt_end_minutes" class="text_boxes_numeric" placeholder="Minutes" style="width:50px;" onKeyUp="fnc_move_cursor(this.value,'txt_end_minutes','txt_end_date',2,59)" />
                            </td>
                        </tr>
                           <td>Floor</td>
                            <td id="floor_td">
								<?
									 echo create_drop_down( "cbo_floor", 135, "select id,floor_name from lib_prod_floor where status_active=1 and is_deleted=0 order by floor_name limit 0 ,0","id,floor_name", 1, "-- Select Floor --", $selected, "",0,"","","","",4 );
                                ?>
                            </td>
                        <tr>
                        <tr>
                            <td>Machine Name</td>
                            <td id="machine_td">
								<?
									echo create_drop_down("cbo_machine_name", 135, $blank_array,"", 1, "-- Select Machine --", 0, "",0 ); 
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Shift Name</td>
                            <td>
								<?
									echo create_drop_down("cbo_shift_name", 135, $shift_name,"", 1, "-- Select Shift --", 0, "",0 ,"","","","",""); 
                                ?>
                            </td>
                        </tr>
                        <tr>
                                <td width="100">Remarks:</td>
                                <td>
                                    <input type="text" name="txt_remarks" id="txt_remarks" class="text_boxes" style="width:120px;"  />
                                </td>
                      </tr>
                    </table>
                    </fieldset>
                </td>
                <td width="1%" valign="top">&nbsp;</td>
                <td width="72%" valign="top">
                    <table cellpadding="0" cellspacing="1" width="100%" border="0" align="left">
                        <tr>
                            <td colspan="3"> <center> <legend>Reference Display</legend></center> </td>
                        </tr>
                        <tr>
                            <td  valign="top">
                                <fieldset>
                                    <table width="800" align="left" id="tbl_body1">
                                        <tr>
                                            <td width="70">Batch ID</td>
                                            <td width="110">
                                                <input type="text" name="txt_batch_ID" id="txt_batch_ID" class="text_boxes" style="width:100px;" readonly />
                                                
                                            </td>
                                            <td width="90">Dyeing Start</td>
                                            <td width="110">
                                                <input type="text" name="txt_dying_started" id="txt_dying_started" class="text_boxes" style="width:100px;" readonly  />
                                            </td>
                                       
                                       
                                            <td>Color</td>
                                            <td>
                                                <input type="text" name="txt_color" id="txt_color" class="text_boxes" style="width:100px;"  readonly />
                                            </td>
                                        
                                            <td >Dyeing End</td>
                                            <td>
                                                <input type="text" name="txt_dying_end" id="txt_dying_end" class="text_boxes" style="width:100px;" readonly  />
                                            </td>
                                       </tr>
                                        <tr> 
                                            <td>Job No</td>
                                            <td>
                                                <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:100px;"  readonly />
                                            </td>
                                            <td >M/C Floor</td>
                                            <td id="machine_fg_td">
                                                <input type="text" name="txt_machine_no" id="txt_machine_no" class="text_boxes" style="width:100px;" readonly />
                                            </td>
                                       
                                       
                                            <td >Buyer</td>
                                            <td>
                                                <input type="text" name="txt_buyer" id="txt_buyer" class="text_boxes" style="width:100px;"  readonly />
                                            </td>
                                            <td >M/C Group</td>
                                            <td id="">
                                               <input type="text" name="txt_mc_group" id="txt_mc_group" class="text_boxes" style="width:100px;" value="<? echo $data;?>" readonly />
                                            </td>
                                         </tr>
                                        <tr>
                                            <td>Order No.</td>
                                            <td>
                                                <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:100px;" readonly />
                                            </td>
                                       
                                             <td>Extn.No.</td>
                                            <td>
                                                 <input type="text" name="txt_ext_id" id="txt_ext_id" style="width:100px;" class="text_boxes" readonly />
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="3"> <div id="batch_type" style="color:#F00"> </div> </td>
                                             <td>
                                            </td>
                                            <td> </td>
                                            <td>
                                            </td>
                                            <td width="90"> </td>
                                            <td width="110">
                                            </td>
                                        </tr>
                                    </table>
                                </fieldset>
                              </td>
                        </tr>
                        <fieldset>
                             <legend>Fabric Details </legend>
                                     <table width="800" align="left" class="rpt_table" rules="all" id="tbl_item_details">
                                     
                                        <thead>
                                        <tr>
                                            <th width="60">Sl</th> 
                                            <th width="150">Const/Composition</th> 
                                            <th width="60">GSM</th>
                                            <th width="60">Dia/Width</th> 
                                            <th width="60">D/W Type</th>
                                            <th width="60" id="roll_status_td">Number of Roll</th>
                                            <th width="60">Batch Qty</th>
                                            <th width="60">Prod. Qty</th>
                                            <th width="60">Lot</th>
                                            <th width="60">Yarn Count</th>
                                            <th width="60">Brand</th>
                                         </tr>
                                        </thead>
                                       <tbody id="list_fabric_desc_container">
                                       <tr class="general" id="row_<? echo $i; ?>">
            <td width="60" id="sl_<? echo $i; ?>"><input type="checkbox" id="checkRow_<? echo $i; ?>" name="checkRow[]" > &nbsp; &nbsp;<? echo $i; ?></td>
            <td title="<? echo $cons_comps; ?>"><input type="text" name="txtconscomp_<? echo $i; ?>" id="txtconscomp_<? echo $i; ?>" class="text_boxes" style="width:150px;" value="<? echo $cons_comps; ?>" disabled/></td>
            <td><input type="text" name="txtgsm_<? echo $i; ?>" id="txtgsm_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px;" value="<? echo $gsm; ?>" /></td>
            <td><input type="text" name="txtbodypart_<? echo $i; ?>" id="txtbodypart_<? echo $i; ?>" class="text_boxes" style="width:40px;" value="<? echo $dia_width; //$row[csf('width_dia_type')]; ?>" disabled/></td>
            <td><input type="text" name="txtdiawidth_<? echo $i; ?>" id="txtdiawidth_<? echo $i; ?>" class="text_boxes" style="width:50px;"  value="<? echo $fabric_typee[$row[csf('width_dia_type')]];?>" disabled/>
            <input type="hidden" name="txtdiawidthID_<? echo $i; ?>" id="txtdiawidthID_<? echo $i; ?>" value="<? echo $row[csf('width_dia_type')];?>" readonly />
            </td>
             <td>
             <input type="text" name="txtroll_<? echo $i; ?>" id="txtroll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px;" value="<? echo $row[csf('roll_no')];?>"/>
             <input type="hidden" name="rollid_<? echo $i; ?>" id="rollid_<? echo $i; ?>" style="width:50px;" value="<? echo $row[csf('roll_id')];?>" class="text_boxes_numeric" />
             
             </td>
            <td><input type="text" name="txtbatchqnty_<? echo $i; ?>" id="txtbatchqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px;" value="<? echo number_format($row[csf('batch_qnty')],2); ?>" disabled/>
            <input type="hidden" name="txtprodid_<? echo $i; ?>" id="txtprodid_<? echo $i; ?>"  value="<? echo $row[csf('prod_id')];?>" />
			<input type="hidden" name="updateiddtls_<? echo $i; ?>" id="updateiddtls_<? echo $i; ?>" class="text_boxes" value="<? //echo $row[csf('id')];?>" readonly />
            </td>
            <td><input type="text" name="txtproductionqty_<? echo $i; ?>" id="txtproductionqty_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px;"/></td>
           
            <td><input type="text" name="txtlot_<? echo $i; ?>" id="txtlot_<? echo $i; ?>" class="text_boxes_numeric" style="width:60px;"  value="<? echo $lot;?>" disabled /></td>
            <td><input type="text" name="txtyarncount_<? echo $i; ?>" id="txtyarncount_<? echo $i; ?>" class="text_boxes_numeric" style="width:60px;"  value="<? echo $yarn_count_value;?>"  disabled /></td>
            <td><input type="text" name="txtbrand_<? echo $i; ?>" id="txtbrand_<? echo $i; ?>" class="text_boxes_numeric" style="width:60px;"  value="<? echo $brand_value;?>"  disabled/></td>
        </tr>
                                       </tbody>
                                  </table>
                        </fieldset>
                    </table>
                </td>
            </tr>
            
            <tr>
                <td align="center" colspan="4" class="button_container">
                    <?
                        echo load_submit_buttons($permission, "fnc_pro_fab_subprocess", 0,0,"fnResetForm()",1);
                    ?>
                </td>
            </tr>
        </table>
        </fieldset>
         <br>
        <div id="list_container" style="width:800px; margin:0 auto; text-align:center;"></div>
        </div>
      </div>
	</form>
</div>
</body>
<!--<script> set_multiselect('cbo_sub_process','0','0','','0'); </script>-->
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>