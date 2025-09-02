<?
/*--- ----------------------------------------- Comments
Purpose			: 	This form will create Sub-contract Dyeing & Finishing Bill Issue
Functionality	:	
JS Functions	:
Created by		:	Kausar 
Creation date 	: 	02-07-2013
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
echo load_html_head_contents("Dyeing & Finishing Bill Issue", "../", 1,1, $unicode,1,'');
?>
<script>
	if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../logout.php"; 
	var permission='<? echo $permission; ?>';

	function openmypage_bill()
	{ 
		var data=document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_name').value;
		emailwindow=dhtmlmodal.open('EmailBox', 'iframe','requires/sub_fabric_finishing_bill_issue_controller.php?data='+data+'&action=bill_no_popup','Bill Popup', 'width=750px,height=400px,center=1,resize=1,scrolling=0','')
		
		emailwindow.onclose=function()
		{
			var theemail=this.contentDoc.getElementById("issue_id"); //Access form field with id="emailfield"
			if (theemail.value!="")
			{
				freeze_window(5);
				get_php_form_data( theemail.value, "load_php_data_to_form_issue", "requires/sub_fabric_finishing_bill_issue_controller" );
				window_close( theemail.value );
				show_list_view(document.getElementById('cbo_party_source').value+'***'+document.getElementById('cbo_party_name').value+'***'+document.getElementById('update_id').value+'***'+document.getElementById('issue_id_all').value,'dyingfinishing_delivery_list_view','dyeingfinishing_info_list','requires/sub_fabric_finishing_bill_issue_controller','set_all();','','');
				accounting_integration_check($('#hidden_acc_integ').val());
				setFilterGrid('list_view_issue',-1);
				set_button_status(1, permission, 'fnc_dyeing_finishing_bill_issue',1);
				set_all_onclick();
				release_freezing();
			}
		}
	}

	function set_all()
	{
		selected_id = new Array();
		var old=document.getElementById('issue_id_all').value;
		var party_source=document.getElementById('cbo_party_source').value;
		//alert(old);return;
		if(party_source==2)
		{
			if(old!="")
			{   
				old=old.split(",");
				for(var i=0; i<old.length; i++)
				{   
					js_set_value( old[i]+"***"+document.getElementById('currid'+old[i]).value );
				}
			}
		}
		else if(party_source==1)
		{
			if(old!="")
			{   
				old=old.split(",");
				for(var i=0; i<old.length; i++)
				{   
					js_set_value( old[i]+"***"+'1');
				}
			}
		}
	}

	function window_close( frm )
	{
		if ( !frm ) var frm='';
		 
		if ($('#update_id').val()!=frm)
			var issue_id=document.getElementById('issue_id_all').value;
		else
			var issue_id='';
		var data=document.getElementById('selected_order_id').value+"***"+issue_id+"***"+frm+"***"+document.getElementById('variable_check').value+"***"+document.getElementById('cbo_party_source').value;
		var list_view_orders = return_global_ajax_value( data, 'load_php_dtls_form', '', 'requires/sub_fabric_finishing_bill_issue_controller');
		if(list_view_orders!='')
		{
			$("#bill_issue_table tr").remove();
			$("#bill_issue_table").append(list_view_orders);
		}
		var tot_row=$('#bill_issue_table tr').length;
		math_operation( "txt_tot_qnty", "txt_deliveryqnty_", "+", tot_row );
		math_operation( "txt_tot_amount", "txt_amount_", "+", tot_row );
		set_all_onclick();
	}
	
	function fnc_dyeing_finishing_bill_issue( operation )
	{
		if ( form_validation('cbo_company_id*txt_bill_date*cbo_party_name*cbo_party_source','Company Name*Bill Date*Party Name*Party Source')==false )
		{
			return;
		}
		else
		{
			var tot_row=$('#bill_issue_table tr').length;
			var data1="action=save_update_delete&operation="+operation+"&tot_row="+tot_row+get_submitted_data_string('txt_bill_no*cbo_company_id*cbo_location_name*txt_bill_date*cbo_party_name*cbo_party_source*cbo_bill_for*update_id',"../");
			var data2='';
			for(var i=1; i<=tot_row; i++)
			{
				if ( form_validation('txt_challenno_'+i+'*txt_rate_'+i,'Challen No*Rate')==false )
				{
					return;
				}
				else
				{
					data2+=get_submitted_data_string('txt_deleverydate_'+i+'*txt_challenno_'+i+'*ordernoid_'+i+'*color_process_'+i+'*color_id_'+i+'*add_process_'+i+'*itemid_'+i+'*compoid_'+i+'*bodypartid_'+i+'*txt_numberroll_'+i+'*txt_deliveryqnty_'+i+'*txt_rate_'+i+'*txt_amount_'+i+'*txt_remarks_'+i+'*txt_stylename_'+i+'*txt_buyername_'+i+'*deliveryid_'+i+'*curanci_'+i+'*updateiddtls_'+i+'*delete_id',"../");
				}
			}
			var data=data1+data2;
			 //alert (data);return;
			freeze_window(operation);
			http.open("POST","requires/sub_fabric_finishing_bill_issue_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_dyeing_finishing_bill_issue_reponse;
		}
	}

	function fnc_dyeing_finishing_bill_issue_reponse()
	{
		if(http.readyState == 4) 
		{
			//alert (http.responseText);
			var response=trim(http.responseText).split('**');
			show_msg(response[0]);
			if(response[0]*1==14*1)
			{
				release_freezing();
				alert(response[1]);
				return;
			}
			else if(response[0]==0 || response[0]==1)
			{
				document.getElementById('update_id').value = response[1];
				document.getElementById('txt_bill_no').value = response[2];
				window_close(response[1]);
				set_button_status(1, permission, 'fnc_dyeing_finishing_bill_issue',1);
			}
			release_freezing();
		}
	}

	var selected_id = new Array(); var selected_currency_id = new Array();

	function check_all_data()
	{
		var tbl_row_count = document.getElementById( 'list_view_issue' ).rows.length;
		tbl_row_count = tbl_row_count - 1;
		
		for( var i = 1; i <= tbl_row_count; i++ ) {
			eval($('#tr_'+i).attr("onclick"));  
		}
	}

	function toggle( x, origColor ) {
		//alert (x);
		var newColor = 'yellow';
		if ( x.style ) {
		x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
		}
	}

	function js_set_value(id)
	{
		//alert (id);
		var str=id.split("***");
		if( jQuery.inArray( str[1], selected_currency_id ) != -1  || selected_currency_id.length<1 )
		{
			toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFFF' );
			if( jQuery.inArray(  str[0] , selected_id ) == -1) {
				
				selected_id.push( str[0] );
				selected_currency_id.push( str[1] );
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
				if( selected_id[i] == str[0]  ) break;
			}
				selected_id.splice( i, 1 );
				selected_currency_id.splice( i, 1 );
			}
			var id = ''; var currency = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				currency += selected_currency_id[i] + ',';
			}
			id = id.substr( 0, id.length - 1 );
			currency = currency.substr( 0, currency.length - 1 );
			
			$('#selected_order_id').val( id );
			$('#selected_currency_no').val( currency );
		}
		else
		{
			$('#messagebox_main', window.parent.document).fadeTo(100,1,function() //start fading the messagebox
			 { 
				$(this).html('Currency Mix Not Allowed').removeClass('messagebox').addClass('messagebox_error').fadeOut(2500);
			 });
		}
	}
	
	function open_terms_condition_popup(page_link,title)
	{
		var txt_bill_no=document.getElementById('txt_bill_no').value;
		if (txt_bill_no=="")
		{
			alert("Save The Finishing Bill First.");
			return;
		}	
		else
		{
			page_link=page_link+get_submitted_data_string('txt_bill_no','../');
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=720px,height=370px,center=1,resize=1,scrolling=0','')
			emailwindow.onclose=function(){};
		}
	}
	
	function qnty_caluculation(id)
	{
		$("#txt_amount_"+id).val(($("#txt_deliveryqnty_"+id).val()*1)*($("#txt_rate_"+id).val()*1));
		var tot_row=$('#bill_issue_table tr').length;
		math_operation( "txt_tot_qnty", "txt_deliveryqnty_", "+", tot_row );
		math_operation( "txt_tot_amount", "txt_amount_", "+", tot_row );
	}
	
	function generate_report(type)
	{
		if ( $('#txt_bill_no').val()=='')
		{
			alert ('Bill Not Save.');
			return;
		}
		else
		{		
			var report_title=$( "div.form_caption" ).html();
			print_report( $('#cbo_company_id').val()+'*'+$('#update_id').val()+'*'+$('#txt_bill_no').val()+'*'+report_title+'*'+type, "fabric_finishing_print", "requires/sub_fabric_finishing_bill_issue_controller") 
			//return;
			show_msg("3");
		}
	}
	
	function accounting_integration_check(val)
	{
		var tot_row=$('#bill_issue_table tr').length;
		//alert (val);
		if(val==1)
		{
			$('#cbo_company_id').attr('disabled','disabled');
			$('#cbo_location_name').attr('disabled','disabled');
			$('#txt_bill_date').attr('disabled','disabled');
			$('#cbo_party_source').attr('disabled','disabled');
			$('#cbo_party_name').attr('disabled','disabled');
			$('#cbo_bill_for').attr('disabled','disabled');
			for(var i=1; i<=tot_row; i++)
			{
				$('#txt_numberroll_'+i).attr('disabled','disabled');
				$('#txt_deliveryqnty_'+i).attr('disabled','disabled');
				$('#txt_rate_'+i).attr('disabled','disabled');
			}
		}
		else
		{
			$('#cbo_company_id').removeAttr('disabled','disabled');
			$('#cbo_location_name').removeAttr('disabled','disabled');
			$('#txt_bill_date').removeAttr('disabled','disabled');
			$('#cbo_party_source').removeAttr('disabled','disabled');
			$('#cbo_party_name').removeAttr('disabled','disabled');
			$('#cbo_bill_for').removeAttr('disabled','disabled');
			for(var i=1; i<=tot_row; i++)
			{
				$('#txt_numberroll_'+i).removeAttr('disabled','disabled');
				$('#txt_deliveryqnty_'+i).removeAttr('disabled','disabled');
				$('#txt_rate_'+i).removeAttr('disabled','disabled');
			}
		}
	}
	
	function fnc_qty_condition(val)
	{
		var tot_row=$('#bill_issue_table tr').length;
		for(var i=1; i<=tot_row; i++)
		{
			if(val==1)
			{
				$('#txt_deliveryqnty_'+i).attr('readonly','readonly');
			}
			else
			{
				$('#txt_deliveryqnty_'+i).removeAttr('readonly','readonly');
			}
		}
	}
</script>
</head>
<body onLoad="set_hotkey()">
    <div align="center" style="width:100%;">
    <? echo load_freeze_divs ("../",$permission);  ?>
    <form name="dyinfinishbillissue_1" id="dyinfinishbillissue_1"  autocomplete="off"  >
    <fieldset style="width:1000px;">
    <legend>Dyeing & Finishing Bill Info </legend>
        <table width="1000"  cellspacing="1" cellpadding="0" border="0" >
            <tr>
                <td width="800">
                <fieldset>
                    <table cellpadding="0" cellspacing="2" width="100%">
                        <tr>
                            <td align="right" colspan="3"><strong>Bill No </strong></td>
                            <td width="140" align="justify">
                            	<input type="hidden" name="hidden_acc_integ" id="hidden_acc_integ" />
                                <input type="hidden" name="selected_order_id" id="selected_order_id" />
                                <input type="hidden" name="selected_currency_no" id="selected_currency_no" />
                                <input type="hidden" name="update_id" id="update_id" />
                                <input type="text" name="variable_check" id="variable_check" />
                                <input type="text" name="txt_bill_no" id="txt_bill_no" class="text_boxes" style="width:140px" placeholder="Double Click to Search" onDblClick="openmypage_bill();" readonly tabindex="1" >
                            </td>
                         </tr>
                         <tr>
                            <td width="110" class="must_entry_caption">Company</td>
                            <td width="150">
                                <? 
                                    echo create_drop_down( "cbo_company_id",150,"select id, company_name from lib_company comp where status_active=1 and is_deleted=0 $company_cond order by company_name","id,company_name", 1, "--Select Company--", $selected, "load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller', this.value, 'load_drop_down_location', 'location_td'); get_php_form_data(this.value,'load_variable_settings','requires/sub_fabric_finishing_bill_issue_controller'); fnc_qty_condition(document.getElementById('variable_check').value);","","","","","",2);	
                                ?>
                            </td>
                            <td width="110">Location</td>                                              
                            <td width="150" id="location_td">
                                <? 
                                    echo create_drop_down( "cbo_location_name", 150, $blank_array,"", 1, "--Select Location--", $selected,"","","","","","",3);
                                ?>
                            </td>
                            <td width="110" class="must_entry_caption">Bill Date</td>                                              
                            <td width="150">
                                <input class="datepicker" type="text" style="width:140px" name="txt_bill_date" id="txt_bill_date" tabindex="4" value="<? echo date('d-m-Y'); ?>"/>
                            </td>
                        </tr> 
                        <tr>
                            <td class="must_entry_caption">Party Source</td>
                            <td >
                                <?
                                    echo create_drop_down( "cbo_party_source", 150, $knitting_source,"", 1, "-- Select Party --", $selected, "load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller',document.getElementById('cbo_company_id').value+'_'+this.value, 'load_drop_down_party_name', 'party_td' );",0,"1,2","","","",4);     //setFilterGrid('list_view',-1)
                                ?> 
                            </td>
                            
                            <td class="must_entry_caption">Party Name</td>
                            <td id="party_td">
                                <?
                                    echo create_drop_down( "cbo_party_name", 150, $blank_array,"", 1, "-- Select Party --", $selected, "",0,"","","","",5);
                                ?> 
                            </td>
                            
                            <td>Bill For</td>
                            <td>
                                <?
                                    echo create_drop_down( "cbo_bill_for", 150, $bill_for,"", 1, "-- Select Party --", $selected, "",0,"","","","",7);
                                ?> 
                            </td>
                        </tr>
                        
                    </table>
                </fieldset>
                </td>
            </tr>
            <tr>
                <td align="center"> 
                </td> 
            </tr>   
        </table>
        </fieldset>
        <br>
        <fieldset style="width:900px;">
    	<legend>Dyeing & Finishing Bill Info </legend>
        <table  style="border:none; width:900px;" cellpadding="0" cellspacing="1" border="0" id="">
            <thead class="form_table_header">
                <th width="65">Delivery Date </th>
                <th width="50" class="must_entry_caption">Challan No.</th>
                <th width="70">Order </th>
                <th width="80">Style</th>
                <th width="70">Buyer</th>
                <th width="40">No. Roll</th>
                <th width="120">Fabric Des.</th>
                <th width="80">Color/Process</th>
                <th width="100">Additional Process</th>
                <th width="50">Qty(Kg)</th>
                <th width="40" class="must_entry_caption">Rate</th>
                <th width="55">Amount</th>
                <th>Remarks</th>
            </thead>
            <tbody id="bill_issue_table">
                <tr align="center">				
                    <td>
                    	<input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:50px" />
                        <input type="hidden" name="updateiddtls_1" id="updateiddtls_1" style="width:50px">
                        <input type="text" name="txt_deleverydate_1" id="txt_deleverydate_1"  class="datepicker" style="width:60px" readonly />									
                    </td>
                    <td>
                        <input type="text" name="txt_challenno_1" id="txt_challenno_1"  class="text_boxes" style="width:45px" readonly />							 
                    </td>
                    <td>
                        <input type="hidden" name="ordernoid_1" id="ordernoid_1" value="" style="width:50px">
                        <input type="text" name="txt_orderno_1" id="txt_orderno_1"  class="text_boxes" style="width:65px" readonly />										
                    </td>
                    <td>
                        <input type="text" name="txt_stylename_1" id="txt_stylename_1"  class="text_boxes" style="width:75px;" />
                    </td>
                    <td>
                        <input type="text" name="txt_buyername_1" id="txt_buyername_1"  class="text_boxes" style="width:65px" />								
                    </td>
                    <td>			
                        <input type="text" name="txt_numberroll_1" id="txt_numberroll_1" class="text_boxes" style="width:40px" readonly />							
                    </td>  
                    <td>
                        <input type="text" name="text_febricdesc_1" id="text_febricdesc_1"  class="text_boxes_numeric" style="width:120px" readonly/>
                    </td>
                    <td>
                        <input type="text" name="txt_color_process_1" id="txt_color_process_1"  class="text_boxes" style="width:80px" readonly/>
                    </td>
                    <td>
                        <input type="hidden" name="add_process_1" id="add_process_1" value="">
                        <input type="text" name="txt_add_process_1" id="txt_add_process_1" class="text_boxes" style="width:115px" readonly/>
                    </td>
                    <td>
                        <input type="text" name="txt_qnty_1" id="txt_qnty_1"  class="text_boxes_numeric" style="width:50px" readonly />
                    </td>
                    <td>
                        <input type="text" name="txt_rate_1" id="txt_rate_1"  class="text_boxes" style="width:40px" readonly />
                    </td>
                    <td>
                        <input type="text" name="txt_amount_1" id="txt_amount_1" class="text_boxes" style="width:55px"  readonly />
                    </td>
                    <td>
                        <input type="text" name="txt_remarks_1" id="txt_remarks_1"  class="text_boxes" style="width:80px" />
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                	<td width="70px">&nbsp;</td>
                    <td width="80px">&nbsp;</td>
                    <td width="60px">&nbsp;</td>
                    <td width="80px">&nbsp;</td>
                    <td width="70px">&nbsp;</td>
                    <td width="40px">&nbsp;</td>
                    <td width="120px"><input type="button" id="set_button" class="image_uploader" style="width:120px" value="Terms & Condition" onClick="open_terms_condition_popup('requires/sub_fabric_finishing_bill_issue_controller.php?action=terms_condition_popup','Terms Condition')" /></td>
                    <td width="85px">&nbsp;</td>
                    <td width="140px" align="right">Total Qty:</td>
                    <td width="40px">
                    	<input type="text" name="txt_tot_qnty" id="txt_tot_qnty"  class="text_boxes_numeric" style="width:50px" readonly disabled />
                    </td>
                    <td width="40px" align="right">Total:</td>
                    <td width="40px">
                    	<input type="text" name="txt_tot_amount" id="txt_tot_amount"  class="text_boxes_numeric" style="width:55px" readonly  disabled/>
                    </td>
                </tr>                
                <tr>
                    <td colspan="13" height="15" align="center"><div id="accounting_integration_div" style="float:center; font-size:18px; color:#FF0000;"></div></td>
                </tr>
                <tr>
                    <td colspan="13" align="center" class="button_container"><div id="bill_on" style="float:left; font-size:18px; color:#FF0000;"></div>
						<? 
							$date=date('d-m-Y');
							echo load_submit_buttons($permission,"fnc_dyeing_finishing_bill_issue",0,0,"reset_form('dyinfinishbillissue_1','dyeingfinishing_info_list','','txt_bill_date,".$date."','$(\'#bill_issue_table tr:not(:first)\').remove();')",1);
                        ?> 
                        <input type="button" name="search" id="search" value="Print" onClick="generate_report(1)" style="width:70px" class="formbutton" />
                        <input type="button" name="search" id="search" value="Short Bill" onClick="generate_report(2)" style="width:100px" class="formbutton" />
                    </td>
                </tr> 
                <tr>
                    <td colspan="11" id="list_view" align="center"></td>
                </tr>
            </tfoot>                                                             
        </table>
        </fieldset> 
        </form>
        <br>
        <div id="dyeingfinishing_info_list"></div>                           
   </div>
</body>
<script>
//$('#cbo_company_id').val(2);
//load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller', $('#cbo_company_id').val(), 'load_drop_down_location', 'location_td');
//load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller',document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_source').value, 'load_drop_down_party_name', 'party_td' );
</script>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>
		
			