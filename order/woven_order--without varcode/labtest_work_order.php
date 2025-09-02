<?
/*-------------------------------------------- Comments
Version          :  V1
Purpose			 : This form will create print Booking
Functionality	 :	
JS Functions	 :
Created by		 : Ashraful Islam 
Creation date 	 : 
Requirment Client: 
Requirment By    : 
Requirment type  : 
Requirment       : 
Affected page    : 
Affected Code    :              
DB Script        : 
Updated by 		 : 
Update date		 : 
Report Created BY: 
QC Performed BY	 :		
QC Date			 :	
Comments		 : From this version oracle conversion is start
*/

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../includes/common.php');
extract($_REQUEST);
$_SESSION['page_permission']=$permission;
//--------------------------------------------------------------------------------------------------------------------
echo load_html_head_contents("Woven Fabric Booking", "../../", 1, 1,$unicode,1,'');

 
?>	
<script>
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
var permission='<? echo $permission; ?>';



   var str_item_color= [<? echo substr(return_library_autocomplete( "select color_name from  lib_color  group by color_name", "color_name" ), 0, -1); ?>];

	$(document).ready(function(e){
            $("#txt_color").autocomplete({
			 source: str_item_color
		  });
     });

function openmypage_wovalue(page_link,title)
{

	/*if (form_validation('txt_job_no*txt_wo_value','Job No*WO Value')==false)
	{
	return;
	}*/
	var wo_value = $("#txt_wo_value").val();
    var txt_job_no=$("#txt_job_no").val();
	var page_link = 'requires/labtest_work_order_controller.php?wo_value='+wo_value+'&txt_job_no='+txt_job_no+'&action=order_popup_wovalue';
	var title='';
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=500px,height=370px,center=1,resize=1,scrolling=0','../');
emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
		var theemail=this.contentDoc.getElementById("selected_job") //Access form field with id="emailfield"
		if (theemail.value!="")
		{
			$("#txt_job_no").val(theemail.value);
			release_freezing();
		}
	}
}


function openmypage()
{
	if (form_validation('cbo_company_name','Company Name')==false)
	{
	return;
	}
	var cbo_company_name = $("#cbo_company_name").val();
	var title = 'Job Selection Popup';
	var page_link = 'requires/labtest_work_order_controller.php?cbo_company_name='+cbo_company_name+'&action=order_popup';
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=950px,height=480px,center=1,resize=1,scrolling=0','../')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0]//("search_order_frm"); //Access the form inside the modal window
		var theemail=this.contentDoc.getElementById("selected_job") //Access form field with id="emailfield"
		if (theemail.value!="")
		{
			$("#txt_job_no").val(theemail.value);
			release_freezing();
		}
	}
}



function openmypage_booking()
{
	var cbo_company_name = $("#cbo_company_name").val();
	var page_link = 'requires/labtest_work_order_controller.php?cbo_company_name='+cbo_company_name+'&action=workorder_popup';
	var title='Print Booking Search';
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=1050px,height=450px,center=1,resize=1,scrolling=0','../')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0];
		var theemail=this.contentDoc.getElementById("selected_booking");
		if (theemail.value!="")
		{
		system_data=theemail.value.split('_');
		$("#txt_workorder_no").val(system_data[1]);
		//reset_form('','','','cbo_pay_mode,3*cbo_booking_year,2014*cbo_currency,2*cbo_ready_to_approved,2*cbo_pay_mode,1*cbo_source,3*cbo_booking_month,1');
		get_php_form_data( theemail.value, "load_php_mst_data", "requires/labtest_work_order_controller" );
		show_list_view(system_data[0],'load_dtls_data_view','data_panel','requires/labtest_work_order_controller','setFilterGrid(\'list_view\',-1)');
		set_button_status(1, permission, 'fnc_fabric_booking',1);
		release_freezing();
		}
	}
}


function fnc_fabric_booking( operation )
{
	
	if(operation==4)
	{
		var report_title=$( "div.form_caption" ).html();
		print_report( $('#cbo_company_name').val()+'*'+$('#update_id').val()+'*'+$('#cbo_currency').val()+'*'+$('#txt_workorder_date').val()+'*'+report_title, "show_trim_booking_report",
		"requires/labtest_work_order_controller" ) ;
		return;
	}
	
	if(operation==2)
	{
		alert("Delete Restricted")
		return;
	}
	
	/*if(document.getElementById('id_approved_id').value==1)
	{
		alert("This booking is approved")
		return;
	}*/
	
	if (form_validation('cbo_company_name*cbo_supplier*txt_workorder_date*cbo_currency','Company Name*Test Company*WO Date*Currency')==false)
	{
		return;
	}	
	else
	{
		var data="action=save_update_delete_mst&operation="+operation+get_submitted_data_string('cbo_company_name*txt_workorder_no*cbo_supplier*txt_workorder_date*cbo_currency*txt_exchange_rate*txt_delivery_date*cbo_pay_mode*cbo_ready_to_approved*txt_attention*txt_address*update_id',"../../");
	
		freeze_window(operation);
		http.open("POST","requires/labtest_work_order_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_fabric_booking_reponse;
	}
}

function fnc_fabric_booking_reponse()
{
	if(http.readyState == 4) 
	{
		var reponse=trim(http.responseText).split('**');
		show_msg(trim(reponse[0]));
		document.getElementById('txt_workorder_no').value=reponse[1];
		document.getElementById('update_id').value=reponse[2];
		set_button_status(1, permission, 'fnc_fabric_booking',1);
		release_freezing();
	}
}

function fnc_fabric_booking_dtls( operation )
{
	if(operation==2)
	{
	alert("Delete Restricted")
	return;
	}
	/*if(document.getElementById('id_approved_id').value==1)
	{
	alert("This booking is approved")
	return;
	}*/
	if (form_validation('txt_workorder_no*txt_job_no*cbo_test_for*txt_amount','Wo No*Job No*Test For*Test Item')==false)
	{
	return;
	}	
	data_all=get_submitted_data_string('txt_job_no*cbo_test_for*txt_remarks*txt_color*txt_test_item*txt_amount*txt_delivery_charge*txt_discount*txt_wo_value*update_dtls_id*txt_party_type_id*txt_party_type_name*update_id',"../../");
	var data="action=save_update_delete_dtls&operation="+operation+data_all;
	freeze_window(operation);
	http.open("POST","requires/labtest_work_order_controller.php",true);
	http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
	http.send(data);
	http.onreadystatechange = fnc_fabric_booking_dtls_reponse;
}

function fnc_fabric_booking_dtls_reponse()
{
	if(http.readyState == 4) 
	{
		var reponse=http.responseText.split('**');
		show_msg(trim(reponse[0]));
		release_freezing();
		document.getElementById('update_dtls_id').value=reponse[1];
		reset_form('printbooking_2','','','txt_workorder_date,<? echo date("d-m-Y"); ?>');
		//$("#txt_test_item").attr("placeholder","");
		show_list_view(reponse[2],'load_dtls_data_view','data_panel','requires/labtest_work_order_controller','setFilterGrid(\'list_view\',-1)');
		set_button_status(0, permission, 'fnc_fabric_booking_dtls',2);
		release_freezing();
	}
}


function openmypage_test_item()
	{
		if (form_validation('cbo_company_name*cbo_supplier*cbo_test_for*txt_workorder_date*cbo_currency','Company Name*Test Company*Test For*WO Date*Currency')==false)
		{
		return;
		}
		var cbo_company_name = $('#cbo_company_name').val();
		var cbo_test_for = $('#cbo_test_for').val();
		var cbo_supplier = $('#cbo_supplier').val();
		var cbo_currency = $('#cbo_currency').val();
		var txt_party_type_name = $('#txt_party_type_name').val();
		var txt_workorder_date = $('#txt_workorder_date').val();
		var txt_party_type_id = $('#txt_party_type_id').val();
		var title = 'Party Type Name Selection Form';	
		var page_link = 'requires/labtest_work_order_controller.php?cbo_test_for='+cbo_test_for+'&txt_party_type_id='+txt_party_type_id+'&cbo_supplier='+cbo_supplier+'&cbo_currency='+cbo_currency+'&txt_workorder_date='+txt_workorder_date+'&txt_party_type_name='+txt_party_type_name+'&cbo_company_name='+cbo_company_name+'&action=test_item_popup';
		//alert(page_link)
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=1020px,height=370px,center=1,resize=1,scrolling=0','../');
		emailwindow.onclose=function()
		{
			var theform=this.contentDoc.forms[0]; 
			var prodID=this.contentDoc.getElementById("txt_selected_id").value;
			var prodName=this.contentDoc.getElementById("txt_selected_name").value;
			var total_row=this.contentDoc.getElementById("txt_total_row").value;
			var total_selected=prodID.split(",");
			var total_length=total_selected.length;
			var prodDescription=this.contentDoc.getElementById("txt_selected").value; // product Description
			$("#txt_test_item").attr("placeholder","Total selected "+total_length+" of "+total_row);
			$("#txt_party_type_id").val(prodID);
			$("#txt_party_type_name").val(prodName);
			$("#txt_amount").val(number_format (prodDescription,4,'.' , ""));
			calculate_wo_value();
		}
	}

function calculate_wo_value()
	{
		var discount=$("#txt_discount").val()*1;
		
		var qc_charge=$("#txt_delivery_charge").val()*1;
		var amount=$("#txt_amount").val()*1;
		if(discount==undefined || discount=='')	 discount=0;
		if(qc_charge==undefined || qc_charge=='')	 qc_charge=0;
		//alert(discount)
		var total_amount=amount+qc_charge-discount;
		$("#txt_wo_value").val(total_amount);
	}
	
/*	function check_exchange_rate()
	{
		var cbo_currercy=$('#cbo_currency').val();
		var wo_date = $('#txt_workorder_date').val();
		var response=return_global_ajax_value( cbo_currercy+"**"+wo_date, 'check_conversion_rate', '', 'requires/labtest_work_order_controller');
		var response=response.split("_");
		$('#txt_exchange_rate').val(response[1]);
		
	}*/
</script>

</head>

<body onLoad="set_hotkey()">
<div style="width:100%;" align="center">
<? echo load_freeze_divs ("../../",$permission);  ?>
<form name="printbooking_1"  autocomplete="off" id="printbooking_1">
    <fieldset style="width:950px;">
    <legend>Lab Test Work Order</legend>
        <table  width="840" cellspacing="2" cellpadding="0" border="0">
            <tr>
                <td align="right" width="130"></td>   
                <td width="140"></td>
                <td  width="120" align="right" class="must_entry_caption"> Wo No </td>              
                <td  width="100" >
                <input class="text_boxes" type="text" style="width:160px" onDblClick="openmypage_booking()" readonly placeholder="Double Click for Booking" name="txt_workorder_no" id="txt_workorder_no"/>
                </td>
                <td align="right" width="130" ><input type="hidden" id="id_approved_id">
                	<input type="hidden" id="update_id" name="update_id">
                </td>
                <td width="170"></td>
            </tr>
            <tr>
                <td  align="right" class="must_entry_caption" width="">Company Name</td>
                <td>
                <? 
                echo create_drop_down( "cbo_company_name", 150, "select id,company_name from lib_company where status_active=1 and is_deleted=0 order by company_name", "id,company_name",1, "-- Select Company --", $selected, "","","" );
                ?>	  
                </td>
                <td  align="right" class="must_entry_caption">Test Company</td>
                <td>
                <? 
                 echo create_drop_down( "cbo_supplier", 170, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and b.party_type=26 order by a.supplier_name","id,supplier_name", 1, "-- Select Test Company--", 0, "","" );
                ?>	  
                </td>
                <td align="right" class="must_entry_caption" >WO Date</td>   
                <td id=""> 
               <input class="datepicker" type="text" style="width:160px" name="txt_workorder_date" id="txt_workorder_date" onChange="set_conversion_rate($('#cbo_currency').val(),this.value,'../../','txt_exchange_rate');" value="<? echo date("d-m-Y")?>" disabled />	
                </td>
            </tr>
            <tr>
                <td align="right" class="must_entry_caption" >Currency</td>   
                <td> 
                <? //set_conversion_rate(this.value,'','../../','txt_exchange_rate')
                	echo create_drop_down( "cbo_currency", 150, $currency,"", 1, "-- Select --",'', "set_conversion_rate(this.value,$('#txt_workorder_date').val(),'../../','txt_exchange_rate')",0 );	
                ?>
                </td>
                <td align="right">Exchange Rate</td>
                <td>
                <input style="width:160px;" type="text" class="text_boxes_numeric"  name="txt_exchange_rate"  id="txt_exchange_rate"  onChange="check_exchange_rate();"  readonly/>  
                </td>
                <td  width="130" align="right" >Delivery Date</td>
                <td width="170">
                <input class="datepicker" type="text" style="width:160px" name="txt_delivery_date" id="txt_delivery_date"/>	
                </td>
            </tr>
            <tr>
                <td  align="right">Pay Mode</td>
                <td>
                <?
                echo create_drop_down( "cbo_pay_mode", 150, $pay_mode,"", 1, "-- Select Pay Mode --", 1, "","" );
                ?> 
                </td>
                <td align="right">Attention</td>              <!-- 11-00030  -->
                <td  width="170" >
                <input class="text_boxes" type="text" style="width:160px;"  name="txt_attention" id="txt_attention" />
                </td>
                <td align="right">Ready To Approved</td>  
                <td height="10">
                <?
				$approved=array(0=>"No",1=>"Yes");
                echo create_drop_down( "cbo_ready_to_approved", 172, $approved,"", "", "", 0, "","","" );
                ?>
                </td>
            </tr>
            <tr>
            	 <td align="right">Address
                </td>
                <td  colspan="5">
                	<input class="text_boxes" type="text" style="width:730px;"  name="txt_address" id="txt_address" />
                </td>
            </tr>
            <tr>
                <td align="center" colspan="6" valign="middle" class="button_container">
                <? 
				$date=date("d-m-Y");
				echo load_submit_buttons( $permission, "fnc_fabric_booking", 0,1 ,"reset_form('printbooking_1','','','cbo_pay_mode,3*cbo_currency,2*cbo_ready_to_approved,2*cbo_pay_mode,1*txt_delivery_date,$date*txt_workorder_date,$date')",1) ; 
				?>
                </td>
            </tr>
          
        </table>
    </fieldset>
</form>
<br/>
<fieldset style="width:1000px;">
<legend>Details</legend>
    <form id="printbooking_2" name="printbooking_2" autocomplete="off">
       <br>
        <table class="rpt_table" width="1000" cellspacing="0" cellpadding="0" border="1" rules="all">
            <thead>
                <tr>
                	<th class="must_entry_caption">Job No</th>   
                    <th>Order Number</th> 
                    <th class="must_entry_caption">Test For</th>   
                    <th >Remarks</th> 
                    <th>Color</th>   
                    <th class="must_entry_caption">Test Item</th>
                    <th>Amount</th>   
                    <th >Quick Delv Charge (USD)</th>
                    <th>Discount</th> 
                    <th>WO Value</th>   
                </tr>
            </thead>
            <tbody class="">
                <tr>
                    <td>
                        <input style="width:90px;" type="text" class="text_boxes"  name="txt_job_no" id="txt_job_no" onDblClick="openmypage()" placeholder="Double Click" readonly/> 
                    </td>
                    <td>
                        <input style="width:90px;" type="text" class="text_boxes"  name="txt_order_no" id="txt_order_no" onDblClick="openmypage_wovalue()" placeholder="View" readonly/> 
                   
                    </td>
                    <td>
                        <?
                            echo create_drop_down( "cbo_test_for", 90, $test_for, 0, 1, "Select Test For",$selected, "", "", "" );
                        ?>	
                    </td>
                    <td>
                        <input class="text_boxes" type="text" style="width:160px" name="txt_remarks" id="txt_remarks"/>	
                     </td>
                      <td>
                        <input class="text_boxes" type="text" style="width:90px" name="txt_color" id="txt_color"/>	
                     </td>
                     <td>
                        <input class="text_boxes" type="text" style="width:120px" name="txt_test_item" id="txt_test_item" placeholder="Browse" onDblClick="openmypage_test_item()"/>	
                        <input type="text" id="txt_party_type_id" name="txt_party_type_id">
                         <input type="hidden" id="txt_party_type_name" name="txt_party_type_name">
                        <input type="hidden" id="update_dtls_id" name="update_dtls_id">
                        
                     </td>
                     <td>
                        <input class="text_boxes_numeric" type="text" style="width:80px" name="txt_amount" id="txt_amount" readonly/>	
                     </td>
                     <td>
                        <input class="text_boxes_numeric" type="text" style="width:70px" name="txt_delivery_charge" id="txt_delivery_charge" onBlur="calculate_wo_value()"/>	
                     </td>
                     <td>
                        <input class="text_boxes_numeric" type="text" style="width:70px" name="txt_discount" id="txt_discount" onBlur="calculate_wo_value()"/>	
                     </td>
                     <td>
                        <input class="text_boxes_numeric" type="text" style="width:100px" name="txt_wo_value" id="txt_wo_value" readonly/>	
                     </td>
                </tr>
                 <tr>
                <td align="center" colspan="10" valign="middle" class="button_container">
                <? 
				$date=date("d-m-Y");
				echo load_submit_buttons( $permission, "fnc_fabric_booking_dtls", 0,0 ,"reset_form('printbooking_2','','','')",2) ; 
				?>
                </td>
            </tr>
            </tbody>
        </table>
        <br>
        <div  align="center" id="data_panel"></div>
    </form>
</fieldset>
</div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>