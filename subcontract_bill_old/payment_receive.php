<?
/*--- ----------------------------------------- Comments
Purpose			: 	This form will create Sub-contract Payment Receive
Functionality	:	
					
JS Functions	:
Created by		:	Sohel 
Creation date 	: 	24-6-2013
Updated by 		: 		
Update date		:
Oracle Convert 	:	Kausar		
Convert date	: 	01-06-2014	   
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
echo load_html_head_contents("Payment Receive", "../", 1,1, $unicode,1,'');
?>
<script>
	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';

	function disable_field(str)
	{
		if(str==4)	 	
		{
			document.getElementById("text_net_amount").disabled = true;
			document.getElementById("text_bank_name").disabled = true;
			document.getElementById("text_instrument_date").disabled = true;
			document.getElementById("text_instrument_no").disabled = true;
			document.getElementById("cbo_adjustment_type").disabled = false;
			document.getElementById("text_adjust_amount").disabled = false;
		}
		else if(str==5)	 	
		{
			document.getElementById("text_net_amount").disabled = true;
			document.getElementById("text_bank_name").disabled = true;
			document.getElementById("text_instrument_date").disabled = true;
			document.getElementById("text_instrument_no").disabled = true;
			document.getElementById("cbo_adjustment_type").disabled = false;
			document.getElementById("text_adjust_amount").disabled = false;
		}
		else if(str==2)      
		{
			document.getElementById("cbo_adjustment_type").disabled = true;
			document.getElementById("text_adjust_amount").disabled = true;
			document.getElementById("text_bank_name").disabled = false;
			document.getElementById("text_instrument_date").disabled = false;
			document.getElementById("text_instrument_no").disabled = false;
			document.getElementById("text_net_amount").disabled = false;
		}
		else if(str==3)      
		{
			document.getElementById("cbo_adjustment_type").disabled = true;
			document.getElementById("text_adjust_amount").disabled = true;
			document.getElementById("text_bank_name").disabled = false;
			document.getElementById("text_instrument_date").disabled = false;
			document.getElementById("text_instrument_no").disabled = false;
			document.getElementById("text_net_amount").disabled = false;
		}
		else if(str==1)  
		{ 
			document.getElementById("cbo_adjustment_type").disabled = true;
			document.getElementById("text_adjust_amount").disabled = true;
			document.getElementById("text_bank_name").disabled = true;
			document.getElementById("text_instrument_date").disabled = true;
			document.getElementById("text_instrument_no").disabled = true;
			document.getElementById("text_net_amount").disabled = false;
		}
	}

	function openmypage_system_id()
	{ 
		var data=document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_name').value;
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/payment_receive_controller.php?data='+data+'&action=receive_no_popup','Receive Popup', 'width=750px,height=400px,center=1,resize=1,scrolling=0','')
		
		emailwindow.onclose=function()
		{
			var theemail=this.contentDoc.getElementById("payment_id") 
			if (theemail.value!="")
			{
				freeze_window(5);
				get_php_form_data( theemail.value, "load_php_data_to_form_payment", "requires/payment_receive_controller" );
				show_list_view(document.getElementById('cbo_party_name').value+'_'+document.getElementById('update_id').value+'_'+document.getElementById('cbo_currency').value+'_'+document.getElementById('cbo_bill_type').value,'payment_receive_list_view','payment_receive_list_view','requires/payment_receive_controller','');
				disable_field(document.getElementById('cbo_instrument').value)
				set_button_status(1, permission, 'fnc_payment_receive',1);
				release_freezing();
			}
		}
	}

	function amount_distebute( val,curency )
	{
		var remain=val;
		var tot_row=$('#list_view_payment tbody tr').length-1;
		
		if((document.getElementById('total_bill').value*1)<remain)
		{
			alert ('Over Payment Not Allowed');return;
		}
		
		var total=0;
		for(var k=1; k<=tot_row; k++)
		{
			if((document.getElementById('billamount_'+k).value*1)>remain)
			{
				document.getElementById('currentpayment_'+k).value=remain;
				document.getElementById('latestbalance_'+k).value=document.getElementById('billamount_'+k).value-remain;
				total=(total*1)+(remain*1);
				document.getElementById('total_payment').value=total;
				if(curency==1)
				{
					document.getElementById('exchengerate_'+k).value=1;
					document.getElementById('exchengamount_'+k).value=(document.getElementById('currentpayment_'+k).value*1)*(document.getElementById('exchengerate_'+k).value*1);
					document.getElementById('exchengerate_'+k).disabled = true;
				}
				return;
			}
			else
			{
				document.getElementById('currentpayment_'+k).value=document.getElementById('billamount_'+k).value;
				document.getElementById('latestbalance_'+k).value=0;
				total=(total*1)+(document.getElementById('billamount_'+k).value*1);
				//alert (total+'ggggg');
				remain=remain-document.getElementById('billamount_'+k).value;
				if(curency==1)
				{
					document.getElementById('exchengerate_'+k).value=1;
					document.getElementById('exchengamount_'+k).value=(document.getElementById('currentpayment_'+k).value*1)*(document.getElementById('exchengerate_'+k).value*1);
					document.getElementById('exchengerate_'+k).disabled = true;
				}
			}
		}
	}

	function exchenge_rate_val(rate)
	{
		var tot_row=$('#list_view_payment tbody tr').length-1;
		var amount_total=0;
		for(var k=1; k<=tot_row; k++)
		{
			amount_total=(document.getElementById('currentpayment_'+k).value*1)*(rate*1);
			document.getElementById('exchengamount_'+k).value=amount_total;
		}
	}

	function fnc_payment_receive( operation )
	{
		if( form_validation('cbo_company_id*cbo_party_name*txt_receipt_date*cbo_currency*exchengerate_1','Company Name*Party Name*receipt date*currency*exchenge rate')==false)
		{
			return;
		}
		else
		{
			var tot_row=$('#list_view_payment tbody tr').length-1;
			var data1="action=save_update_delete&operation="+operation+"&tot_row="+tot_row+get_submitted_data_string('txt_system_id*cbo_company_id*cbo_party_name*cbo_bill_type*txt_receipt_date*cbo_instrument*cbo_currency*text_net_amount*cbo_adjustment_type*text_adjust_amount*text_bank_name*text_instrument_date*text_instrument_no*update_id',"../");
			
			var data2='';
			for(var i=1; i<=tot_row; i++)
			{
				if(trim($("#currentpayment_"+i).val())!="")
				{
					data2+=get_submitted_data_string('processid_'+i+'*billno_'+i+'*billdate_'+i+'*billamount_'+i+'*currentpayment_'+i+'*latestbalance_'+i+'*exchengerate_'+i+'*exchengamount_'+i+'*updateiddtls_'+i,"../");
				}
			}
			var data=data1+data2;
			//alert (data);return;
			freeze_window(operation);
			http.open("POST","requires/payment_receive_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_payment_receive_response;
		}
	}

	function fnc_payment_receive_response()
	{
		if(http.readyState == 4) 
		{
			var response=trim(http.responseText).split('**');
			//if (response[0].length>2) reponse[0]=10;
			show_msg(response[0]);
			document.getElementById('update_id').value = response[1];
			document.getElementById('txt_system_id').value = response[2];
			release_freezing();
		}
	}
</script>
</head>
<body onLoad="set_hotkey()">
    <div align="center" style="width:100%;">
    <? echo load_freeze_divs ("../",$permission);  ?>
    <form id="paymentreceive_1" name="paymentreceive_1" autocomplete="off">
        <fieldset style="width:800px;">
        <legend>Payment Receive info </legend>
            <table cellpadding="2" cellspacing="2" width="790">
                <tr>
                    <td align="right" colspan="3"><strong>System ID</strong></td>
                    <td width="140" align="justify">
                        <input type="hidden" name="update_id" id="update_id" />
                        <input type="text" name="txt_system_id" id="txt_system_id" class="text_boxes" style="width:140px" placeholder="Double Click to Search" onDblClick="openmypage_system_id();" readonly tabindex="1" >
                    </td>
                </tr>
                <tr>
                    <td width="110" class="must_entry_caption" >Company Name</td>
                    <td width="150">
						<? 
							echo create_drop_down( "cbo_company_id",150,"select id,company_name from lib_company comp where is_deleted=0 and status_active=1 $company_cond order by company_name","id,company_name", 1, "--Select Company--", $selected, "load_drop_down( 'requires/payment_receive_controller',this.value, 'load_drop_down_party_name', 'party_td' );","","","","","",2);	
                        ?>
                    </td>
                    <td width="110" class="must_entry_caption">Party Name</td>
                    <td width="140" id="party_td">
						<?
							echo create_drop_down( "cbo_party_name", 150, $blank_array,"", 1, "-- Select Party --", $selected, "",1,"","","","",3);
                        ?> 
                    </td>
                    <td width="110">Bill Type</td>                                              
                    <td width="150">
						<?
							echo create_drop_down( "cbo_bill_type", 150, $production_process,"", 1, "-- Select Party --", $selected, "",0,"","","","",4);
                        ?> 
                    </td>
                </tr> 
                <tr>
                    <td class="must_entry_caption">Receipt Date</td>                                              
                    <td>
                        <input class="datepicker" type="text" style="width:140px" name="txt_receipt_date" id="txt_receipt_date" tabindex="5" readonly />
                    </td>
                    <td>Instrument</td>
                    <td>
						<?
							$instrument_payment=array(1=>"Cash",2=>"Cheque",3=>"Pay Order",4=>"LC",5=>"Non-Cash");
							echo create_drop_down( "cbo_instrument", 150, $instrument_payment,"", 1, "-- Select Instrument --",1, "disable_field(this.value)",0,"","","","",6);
                        ?> 
                    </td>
                    <td class="must_entry_caption">Currency</td>                                              
                    <td id="currency_td">
						<?
							echo create_drop_down( "cbo_currency", 150, $currency,"", 1, "-- Select Currency --",$selected,"show_list_view(document.getElementById('cbo_party_name').value+'_'+document.getElementById('update_id').value+'_'+ this.value+'_'+document.getElementById('cbo_bill_type').value,'payment_receive_list_view','payment_receive_list_view','requires/payment_receive_controller','');", "","","","","",7 );
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Net Amount</td>                                              
                    <td id="amount_td">
                        <input class="text_boxes_numeric" style="width:140px"  name="text_net_amount" id="text_net_amount" type="text" tabindex="8" onBlur="amount_distebute(this.value,document.getElementById('cbo_currency').value)"/>
                    </td>
                    <td>Adjustment Type</td>
                    <td id="adjustment_td">
						<?
							$adjustment_type=array(1=>"Discount",2=>"Bad Debts",3=>"Write Off",5=>"Others");
							echo create_drop_down( "cbo_adjustment_type", 150, $adjustment_type,"", 1, "-- Select Instrument --", $selected, "",1,"","","","",9);
                        ?> 
                    </td>
                    <td>Adjusted Amount</td>                                              
                    <td id="adamt_td">
                        <input class="text_boxes" style="width:140px"  name="text_adjust_amount" id="text_adjust_amount" type="text" tabindex="10" onBlur="amount_distebute(this.value)" disabled />
                    </td>
                </tr>
                <tr>
                    <td>Bank Name</td>                                              
                    <td id="bank_td">
                        <input class="text_boxes" style="width:140px"  name="text_bank_name" id="text_bank_name" type="text" tabindex="11" disabled />
                    </td>
                    <td>Instrument Date</td>                                              
                    <td>
                        <input class="datepicker" type="text" style="width:140px" name="text_instrument_date " id="text_instrument_date" tabindex="12" disabled />
                    </td>
                    <td>Instrument No</td>                                              
                    <td id="instrument_td">
                        <input class="text_boxes" style="width:140px"  name="text_instrument_no" id="text_instrument_no" type="text" tabindex="13" disabled />
                    </td>
                </tr>
            </table>
            <br>
          <div id="payment_receive_list_view"></div>
        </fieldset> 
    </form>
    </div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
