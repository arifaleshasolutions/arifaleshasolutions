<?
/*-------------------------------------------- Comments
Purpose			: 	This form will create shareholder profile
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
echo load_html_head_contents("Single Entry", "../", 1, 1,$unicode,'','');
?>	
<script>
if( $('#index_page', window.parent.document).val()!=1) window.location.href = "../../logout.php"; 
var permission='<? echo $permission; ?>';

function openmypage(page_link,title)
{
	emailwindow=dhtmlmodal.open('EmailBox', 'iframe', page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
	emailwindow.onclose=function()
	{
		var theform=this.contentDoc.forms[0];
		var po_id=this.contentDoc.getElementById("hidden_mst_id").value;
		
		if(po_id!="")
		{
		freeze_window(5);
		//get_php_form_data(po_id, "finishing_update_from_search_popup", "requires/finishing_update_controller" );
		release_freezing();
		}
		
	}
}
function openmypage2(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
function openmypage3(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
		  
function openmypage4(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
		  
function openmypage5(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
function openmypage6(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
		  
function openmypage7(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
		  
function openmypage8(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=720px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
function openmypage9(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=860px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
function openmypage10(page_link,title)
		{
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe',  page_link, title, 'width=800px,height=400px,center=1,resize=0,scrolling=0','')
			/*emailwindow.onclose=function()
			{
				
				var theform=this.contentDoc.forms[0] //Access the form inside the modal window
				var theemail=this.contentDoc.getElementById("txt_selected_id").value;
			
				freeze_window(5);
				get_php_form_data(theemail,"load_php_data_to_form", "requires/chart_of_account_controller" );
				//set_button_status(0, permission, 'fnc_shareholder_profile',1);
				release_freezing();
		
			}*/
		  }
</script>
</head>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../",$permission);  ?>
    
        <form name="singleentry_1" id="singleentry_1" autocomplete="off">
            <fieldset style="width:1000px;height:480px;;">
          	   <div style="width:1000px;"> 
                  <div style="1000px; float:left;">
                    <table width="1000" id="tbl_single_top" >
                    	<tr>
                        	<td width="100"><strong>A/C Year</strong></td>
                                <td width="100">
                                <?php 
						 		echo create_drop_down( "cbo_ac_year", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                                </td>
                        	<td colspan="1" align="right"><strong>Comapny Name:</strong></td>
                            <td colspan="1" align="left">
                                <?php 
						 		echo create_drop_down( "cbo_company", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                             <td>
                             <input style="visibility:hidden" type="button" id="show_jr_list" name="show_jr_list" class="formbutton" value="Show Jr." onClick="show_all_single_jr_list('single_jr_list_with_form','all_jr_list')";>
                             </td>
                            <td>
                            
                            </td>
                        </tr>
                        <tr>
                            <td width="120">Journal Id</td>
                            <td width="200">
                                <input type="text" style="width:150px" id="txt_journal_id" name="txt_journal_id"  class="text_boxes" placeholder="Double Click" onDblClick="openmypage('requires/single_entry_controller.php?action=single_entry_popup','A/C Code')" readonly/>  
                                <input type="hidden" name="journal_mst_table_id" id="journal_mst_table_id" value="" />
                            </td>
                            <td width="100">Journal Date</td>
                            <td width="200"><input type="date" id="journal_date" name="journal_date" class="datepicker" style="width:150px" value= "<? echo date('d-m-Y');?>" onChange="show_all_single_jr_list('single_jr_list_with_form','all_jr_list')" /></td>
                            <td width="100">Journal Type</td>
                            <td width="200">
                                <?php 
						 		echo create_drop_down( "cbo_journal_type", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                        </tr>
                        <tr>
                        	<td>Cr. A/C Code</td>
                            <td>
                                <input type="text" style="width:150px" id="txt_cr_ac_code" name="txt_cr_ac_code"  class="text_boxes" placeholder="Double Click"  ondblclick="openmypage2('requires/single_entry_controller.php?action=single_entry_popup_code','A/C Code Search')" readonly />
                                <input type="hidden" name="cr_coa_id" id="cr_coa_id" value="" style="width:150px" class="text_boxes" />
                                <input type="hidden" name="hidden_ac_code_cr" id="hidden_ac_code_cr" value="" style="width:150px" class="text_boxes" />
                                <input type="hidden" name="dtls_table_id" id="dtls_table_id_cr" value="" style="width:150px" class="text_boxes" /> 
                                <input type="hidden" name="hidden_cr_amt" id="hidden_cr_amt" value="" style="width:150px" class="text_boxes" /> 
                            </td>
                            <td>Cr. A/C Head</td>
                            <td><input type="text" id="txt_cr_ac_head" name="txt_cr_ac_head" class="text_boxes" style="width:150px" disabled/></td>
                          	<td>Pay To</td>
                            <td><input type="text" id="txt_pay_to" name="txt_pay_to" class="text_boxes" style="width:150px"/></td>
                        </tr>
                        <tr>
                        	<td>Instrument Number</td>
                            <td><input type="text" class="text_boxes" name="txt_instrument_number" id="txt_instrument_number" style="width:150px"  /></td>
                            <td>Instrument Date</td>
                            <td><input type="date" id="instrument_date" name="instrument_date" class="datepicker" style="width:150px"  /></td>
                            <td>Instrument Type</td>
                            <td> <!--Instrument array-->
                                <?php 
						 		echo create_drop_down( "cbo_instrumrnt_type", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>           
                        </tr> 
                        <tr>
                       		<td align="">Narration</td>
                             <td colspan="4"><textarea style="width:650px; height:20px;" id="txt_mst_narration" name="txt_mst_narration" class="text_area" ></textarea>  
                        </td>
                         <tr height="10"></tr>                      
                    </table> 
                    
                    <table width="1000" id="tbl_single_body">
                    	<tr>
                        <td colspan="6" class="button_container">
                        </tr>
                    	 <tr height="10">
                         	<td ></td>
                         	<td colspan="1">
                                  <label for="check_multiple_jr"> <input type="checkbox" id="check_multiple_jr" name="check_multiple_jr" onClick="multiple_jr()" value="0"/> <strong>Multiple Invoice</strong></label>
                             </td>
                         	<td></td>
                            <td></td>
                            <td></td>
                            <td></td>               
                         </tr>
                        <tr>
                        	<td width="100">Dr. A/C Code</td>
                            <td width="250">
                            <!--onKeyUp="match_ac_code(document.getElementById('txt_ac_code').value)"-->
                                <input type="text" style="width:150px" id="txt_ac_code" name="txt_ac_code"  class="text_boxes" placeholder="Double Click"  ondblclick="openmypage3('requires/single_entry_controller.php?action=single_entry_popup_dr_code','A/C Code Search')" onClick="check_mst_ac_code()"/>
                                
                                 
                                <input type="hidden" name="coa_id" id="coa_id" value="" style="width:150px" class="text_boxes" />
                                <input type="hidden" name="row_id" id="row_id" value="" style="width:150px" class="text_boxes" />
                                <input type="hidden" name="dtls_table_id" id="dtls_table_id" value="" style="width:150px" class="text_boxes" />
                  				<input type="hidden" name="hidden_ac_code" id="hidden_ac_code" value="" style="width:150px" class="text_boxes" />
                            </td>
                            <td width="130px">Profit Centre</td>
                            <td width="200px">
                                <?php 
						 		echo create_drop_down( "cbo_profit_center", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>  
                            <td>Export/Contract Ref</td>
                            <td>
                                <input  type="text" id="txt_export_contract_ref" name="txt_export_contract_ref" placeholder="Double Click" class="text_boxes" style="width:150px" onDblClick="openmypage4('requires/single_entry_controller.php?action=single_entry_popup_share_holder','Share Holder Search')" />
                                <input type="hidden" id="txt_export_contract_ref_id" name="txt_export_contract_ref_id" class="text_boxes" style="width:150px" />
                                <input type="hidden" id="txt_lc_sc_type" name="txt_lc_sc_type" class="text_boxes" style="width:150px" /><!--1=Lc; 2=Sc-->
                            </td>
                                                                       
                        </tr>
                        <tr>
                        	<td>Dr. A/C Head</td>
                            <td><input type="text" id="txt_ac_head" name="txt_ac_head" class="text_boxes" style="width:150px"  disabled/></td>
                        	<td>Location</td> <!--Location-->
                            <td>
                                <?php 
						 		echo create_drop_down( "cbo_location", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                            <td width="130">Import Ref</td>
                            <td width="180">
                                <input type="text" id="txt_import_ref" name="txt_import_ref" placeholder="Double Click" class="text_boxes" style="width:150px" onDblClick="openmypage5('requires/single_entry_controller.php?action=single_entry_popup_lc_search','BTB Lc Search')" />
                                <input type="hidden" id="txt_import_ref_id" name="txt_import_ref_id" class="text_boxes" style="width:150px" />
                            </td>
                        </tr>
                        <tr>
                            <td>Dr. Amount</td>
                            <td>
                            <input  type="text" id="txt_debit_amt" name="txt_debit_amt" class="text_boxes" style="width:150px" />
                            <input type="hidden" id="hidden_dr_amt" name="hidden_dr_amt" style="width:150px;" class="text_boxes">
                            </td>
                            <td>Cost Centre</td> <!--Division-->
                            <td>
                                <?php 
						 		echo create_drop_down( "cbo_cost_center", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                            
                            <td></td>
                            <td>
                                
                            </td> 
                        </tr>
                        <tr>
                            <td>Sub A/C Code</td>
                            <td>
                                <input type="text" style="width:150px" id="txt_sub_account_code" name="txt_sub_account_code"  class="text_boxes" placeholder="Double Click"  ondblclick="openmypage6('requires/single_entry_controller.php?action=single_entry_popup_ac_sub_code_search','A/C Sub Code Search')" />
                                <input type="hidden" name="sub_coa_id" id="sub_coa_id" value="" style="width:150px" class="text_boxes"/>
                           
                            </td>
                            <td>Sub-Cost Centre</td> <!--Department-->
                            <td>                            
                                <?php 
						 		echo create_drop_down( "cbo_sub_cost_center", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                            <td></td>
                            <td>
                                
                            </td>
                        </tr>
                        <tr>
                        	<td>Sub A/C Head</td>
                            <td><input type="text" id="txt_sub_account_head" name="txt_sub_account_head" class="text_boxes" style="width:150px"  disabled/></td>                             
                            <td>Sub Sub-Cost Centre</td> <!--Section-->
                            <td>
                                <?php 
						 		echo create_drop_down( "cbo_sub_sub_cost_center", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                            <td></td>
                            <td>
                               
                           </td>
                        </tr>
                        <tr>
                        	<td>Customer</td>
                            <td>
                                <?php 
						 		echo create_drop_down( "cbo_customer", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                            </td>
                            
                            <td>Employee</td>
                            <td>
                                <input  type="text" id="txt_employee_name" name="txt_employee_name" placeholder="Doubble Click " class="text_boxes" style="width:150px" onDblClick="openmypage7('requires/single_entry_controller.php?action=single_entry_popup_employee_search','Employee Search')"/>
                                <input type="hidden" id="txt_employee_id" name="txt_employee_id" class="text_boxes" style="width:150px" />
                                <input type="hidden" id="txt_employee_code" name="txt_employee_code" class="text_boxes" style="width:150px" />
                            </td>
                        </tr>
                        <tr>
                        	<td>Supplier</td>
                            <td>
                                <input  type="text" id="txt_supplier" name="txt_supplier" class="text_boxes" style="width:150px" placeholder="Double Click" onDblClick="openmypage8('requires/single_entry_controller.php?action=single_entry_popup_supplier_search','Supplier Search')"/>
                                <input type="hidden" id="txt_supplier_id" name="txt_supplier_id" class="text_boxes" style="width:150px" />
                            </td>                         
                            <td>Individual</td> <!--supplier whose has indivual flag-->
                             <td>
                                <?php 
						 		echo create_drop_down( "cbo_individual", 160,$blank_array,"id,country_name", 1, "-- Select --", $selected, "" );
								 ?>   
                             </td>
                         </tr>
                         <tr>
                         	<td>Customer Inv.</td>
                            <td>
                            	<input  type="text" id="txt_customer_invoice" name="txt_customer_invoice" onDblClick="show_customer_inv_dtls('cust_inv_dtls')" class="text_boxes" style="width:150px" />
                                <input type="hidden" id="txt_customer_invoice_no" name="txt_customer_invoice_no" placeholder="Double Click" class="text_boxes" />
                                <input type="hidden" id="customer_invoice_tbl_id" name="customer_invoice_tbl_id" class="text_boxes"/>
                                <input type="hidden" id="customer_invoice_amt" name="customer_invoice_amt" class="text_boxes" style="width:150px" />
                                <input type="hidden" id="customer_invoice_total_amt" name="customer_invoice_total_amt" class="text_boxes" style="width:150px" />
                            </td>
                            <td>Cust. Order Ref</td>
                            <td>
                                <input type="text" id="txt_customer_order_ref" name="txt_customer_order_ref" placeholder="Double Click" class="text_boxes" style="width:150px" onDblClick="openmypage9('requires/single_entry_controller.php?action=single_entry_popup_cust_order_search','Customer Order Search')" />                                
                                <input type="hidden" id="txt_customer_order_ref_id" name="txt_customer_order_ref_id" class="text_boxes" style="width:150px" />
                            </td>    
                         </tr>
                         <tr>
                            <td>Supplier Inv.</td>
                            <td>
                            	<input type="text" id="txt_supplier_invoice" name="txt_supplier_invoice" onDblClick="show_supplier_inv_dtls('supp_inv_dtls')"  class="text_boxes" style="width:150px" />
                                 <input type="hidden" id="supplier_invoice_amt" name="supplier_invoice_amt" class="text_boxes" style="width:150px"/>
                                <input type="hidden" id="supplier_invoice_tbl_id" name="supplier_invoice_tbl_id" class="text_boxes"/>
                                <input type="hidden" id="supplier_invoice_total_amt" name="supplier_invoice_total_amt" class="text_boxes" style="width:150px"/>
                            </td>
                            <td>Work Order Ref</td>
                            <td>
                                <input  type="text" id="txt_work_order_ref" name="txt_work_order_ref" placeholder="Double Click" class="text_boxes" style="width:150px" onDblClick="openmypage10('requires/single_entry_controller.php?action=single_entry_popup_work_order_search','Work Order Search')" />
                                <input type="hidden" id="txt_work_order_ref_id" name="txt_work_order_ref_id" class="text_boxes" style="width:150px" />
                            </td>
                         </tr>
                        <tr>
                            <td>Narration</td>
                            <td colspan="4">
                                <textarea  style="width:680px; height:20px;" id="txt_narration" name="txt_narration" class="text_area"></textarea>
                            </td>
                        </tr>
                        <tr height="10"></tr>
                    </table>
                    <table width="1000" id="tbl_journal_calculation">
                    	<tr>
                        	 <td colspan="6" align="center">
                            	<table id="tbl_single_calculation" class="rpt_table" rules="all" width="200" align="center">
                                	<thead>
                                    	<th width="67px" align="center"><strong>Total Dr.</strong></th>
                                        <th width="67px" align="center"><strong>Total Cr.</strong></th>
                                        <th width="66px" align="center"><strong>Out of Bal.</strong></th>
                                    </thead>
                                    <tr class="general">
                                    	<td><input type="text" id="tot_dr" name="tot_dr" class="text_boxes" value="0" readonly/></td>
                                        <td><input type="text" id="tot_cr" name="tot_cr" class="text_boxes" value="0" readonly/></td>
                                        <td><input type="text" id="tot_bal" name="tot_bal" class="text_boxes" value="0" readonly/></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                     </table>
                    <table width="1000">      
                        <tr>
                             <td colspan="6" align="center" >
                              <? 
                              echo load_submit_buttons( $permission, "fnc_single_entry", 0,0 ,"reset_form('singleentry_1','','')",1);
                              ?> 
                            </td>
                        </tr>                                               
                    </table>
                 </div>
                <div style="width:500px; float:right;" id="all_jr_list" ></div>
             </div>
  </fieldset>
  </form>
  
     
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>