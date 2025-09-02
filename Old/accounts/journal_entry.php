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
echo load_html_head_contents("Shareholder Profile", "../", 1, 1,$unicode,'','');


?>	
<script>


</script>
<body onLoad="set_hotkey()">
<div align="center" style="width:100%;">
	<? echo load_freeze_divs ("../",$permission);  ?>
    
<form name="journalentry_1" id="journalentry_1" method="" autocomplete="off" action="">
    <fieldset style="width:1000px;height:550px;;">  
              <legend>New Journal Entry</legend> 
              
                         <table width="1200" id="jr_form_top" align="center">
                         
                            <tr>
                            	<td width="100" align="right"><strong>A/C Year</strong></td>
                                <td width="100">
                                	<select name="cbo_ac_year" id="cbo_ac_year" class="combo_boxes" style="width:98%"  tabindex="1">  
                                        <?php
                                          
                                        $company_sql = mysql_query("select name, id,is_locked from ac_year where type =3 order by name");
                                        while( $r_company = mysql_fetch_array( $company_sql ) ) {
                                        ?>
                                        <option value=<?php echo $r_company["name"]; if( $r_company["is_locked"] == 1 ) { ?> selected <?php }?>><?php echo "$r_company[name]"; ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td width="120" align="right"><strong>Comapny Name:</strong></td>
                                <td width="250" align="left">
                                    <select name="cbo_company" id="cbo_company" class="combo_boxes" style="width:88%" onChange="populate_location(this.value);variable_value(this.value);" tabindex="1">
                                       
                                        <option value="0">-- Select Company Name --</option>
                                        <?php
                                          
                                        $company_sql = mysql_db_query( $DB, "select company_name, id from lib_company where is_deleted=0 and status_active = 1 $company_cond order by company_name");
                                        while( $r_company = mysql_fetch_array( $company_sql ) ) {
                                        ?>
                                        <option value=<?php echo $r_company["id"]; if( $cbo_beneficiary_name1 == $r_company["id"] ) { ?> selected <?php }?>><?php echo "$r_company[company_name]"; ?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" id="is_integrated" name="is_integrated" value="" />
                                </td>
                                <td width="100"><strong>Journal Id</strong></td>
                                <td width="200">
                                    <input type="text" style="width:90%" id="txt_journal_id" name="txt_journal_id"  class="text_boxes" placeholder="Double Click"  ondblclick="search_journal()" tabindex="2" readonly/>           
                                    <input type="hidden" name="journal_mst_table_id" id="journal_mst_table_id" value="" />                                     
                                    <input type="hidden" name="txt_mst_is_locked" id="txt_mst_is_locked" value="" />                      
                                </td>
                                <td>
                                	<!--<input style="visibility:hidden" type="button" id="show_jr_list" name="show_jr_list" class="formbutton" value="Show Jr." onClick="show_all_jr_list('jr_list_with_form','all_jr_list')";>-->
                                  <label for="check_multiple_jr"> <input type="checkbox" id="check_multiple_jr" name="check_multiple_jr" onClick="multiple_jr()" value="0" tabindex="5"/> <strong>Multiple Invoice</strong></label>
                                </td>
                            </tr>
                            <tr>
                            <td></td><td></td>
                                <td align="right"><strong>Journal Type</strong></td>
                                <td>
                                    <select id="cbo_journal_type" name="cbo_journal_type" class="combo_boxes" style="width:88%" onChange="show_all_jr_list('jr_list_with_form','all_jr_list')" tabindex="3">
                                    <?
                                    foreach($accounts_journal_type as $key=>$value):
                                    ?>
                                        <option value=<? echo "$key";
                                        if ($cbo_uom1==$key){?> selected <? } ?>> <? echo "$value" ; ?> </option>
                                        <?		
                                        endforeach;
                                    ?>
                                    </select>
                                </td>
                                <td><strong>Journal Date</strong></td>
                                <td><input type="date" id="journal_date" name="journal_date" class="datepicker" style="width:50%" value= "<? echo date('d-m-Y');?>" onChange="show_all_jr_list('jr_list_with_form','all_jr_list')" tabindex="4"/></td>
                                <td><label for="chk_is_opening"><input type="checkbox" id="chk_is_opening" name="chk_is_opening" onClick="check()" value="0" tabindex="5"/><strong>Opening</strong></label></td> 
                            </tr>
                            <tr>
                            <td></td><td></td>
                            	<td align="right"><strong>Narration</strong></td>
                                <td colspan="3"><textarea style="width:97%; height:20px;" id="txt_mst_narration" name="txt_mst_narration" onKeyUp="block_character_text_area()" class="text_area"  tabindex="37"></textarea>  
                            </tr>
                            <tr height="10"></tr>
                        </table> 
                        
                        <table width="1000" id="tbl_journal_body" style="border-style:solid;">
                            <tr>
                                <td width="100">A/C Code</td>
                                <td width="250">
                                    <input type="text" style="width:50%" id="txt_ac_code" name="txt_ac_code"  class="text_boxes" placeholder="Double Click"  ondblclick="search_ac_code('ac_code_search')" onKeydown="Javascript: if (event.keyCode==32) search_ac_code('ac_code_search')" readonly tabindex="6"/>
                                    <input type="hidden" name="coa_id" id="coa_id" value="" style="width:50%" class="text_boxes" />
                                    <input type="hidden" name="row_id" id="row_id" value="" style="width:50%" class="text_boxes" />
                                    <input type="hidden" name="dtls_table_id" id="dtls_table_id" value="" style="width:50%" class="text_boxes" />
                                    <input type="hidden" name="hidden_ac_code" id="hidden_ac_code" value="" style="width:50%" class="text_boxes" />
                                </td>
                                <td width="130">Profit Centre</td>
                                <td width="200">
                                    <select name="cbo_profit_center" id="cbo_profit_center" class="combo_boxes" style="width:95%" tabindex="18">
                                        <option value="0">-- Select --</option> 
                                    </select>
                                </td> 
                                <td width="130">Import Ref</td>
                                <td width="180">
                                    <input type="text" id="txt_import_ref" name="txt_import_ref" placeholder="Double Click" class="text_boxes" style="width:95%" onDblClick="if(document.getElementById('is_integrated').value==1){search_btb_lc('btb_lc_search')}" onKeydown="if(document.getElementById('is_integrated').value==1){Javascript: if (event.keyCode==32) search_btb_lc('btb_lc_search')}" tabindex="33"/>
                                    <input type="hidden" id="txt_import_ref_id" name="txt_import_ref_id" class="text_boxes" style="width:90%" />
                                </td> 
                                                                           
                            </tr>
                            <tr>
                                <td>A/C Head</td>
                                <td><input type="text" id="txt_ac_head" name="txt_ac_head" class="text_boxes" style="width:95%" disabled/></td>
                                <td>Location</td> <!--Location-->
                                <td>
                                    <select id="cbo_location" name="cbo_location" class="combo_boxes" style="width:95%" onChange="populate_division( this.value );" tabindex="19">
                                        <option value="0">----Select----</option>                                           
                                    </select>
                                </td>
                                <td>Bank Ref</td>
                                <td>
                                	<input type="text" id="txt_bank_ref" name="txt_bank_ref" style="width:95%" class="text_boxes">
                                    <input type="hidden" id="txt_bank_ref_id" name="txt_bank_ref_id" style="width:95%" class="text_boxes">
                                </td>
                                
                            </tr>
                            <tr>
                                <td>Dr. Amount</td>
                                <td>
                                    <input type="text" id="txt_debit_amt" name="txt_debit_amt" class="text_boxes_numeric" style="width:50%" tabindex="7" onBlur="if(document.getElementById('txt_debit_amt').value!=''){document.getElementById('txt_credit_amt').value='';document.getElementById('txt_credit_foreign_currency').value='';}if(this.value==''){this.value='0.00'}" onClick="if(this.value==0.00){this.value=''}"/>
                                     <input type="hidden" id="hidden_dr_amt" name="hidden_dr_amt" style="width:100px;" class="text_boxes">
                                </td>
                                <td>Cost Centre</td> <!--Division-->
                                <td>
                                    <select id="cbo_cost_center" name="cbo_cost_center" class="combo_boxes" style="width:95%" onChange="populate_department( this.value );" tabindex="20">
                                        <option value="0">-- Select --</option>                                                                    
                                    </select>
                                </td>
                                <td width="120">Loan Ref.</td>
                                <td width=""><input type="text" id="txt_loan_ref" name="txt_loan_ref" class="text_boxes" style="width:95%"  tabindex="32"/></td>
                                
                            </tr>
                            <tr>
                                <td>Cr. Amount</td>
                                <td>
                                	<input type="text" id="txt_credit_amt" name="txt_credit_amt" class="text_boxes_numeric"  onClick="if(this.value==0.00){this.value=''}" onBlur="if(document.getElementById('txt_credit_amt').value!=''){document.getElementById('txt_debit_amt').value='';document.getElementById('txt_debit_foreign_currency').value='';}if(this.value==''){this.value='0.00'}" style="width:50%" tabindex="8"/>
                                    <input type="hidden" id="hidden_cr_amt" name="hidden_cr_amt" style="width:100px;" class="text_boxes">
                                </td>
                                <td>Sub-Cost Centre</td> <!--Department-->
                                <td>                            
                                    <select id="cbo_sub_cost_center" name="cbo_sub_cost_center" class="combo_boxes" style="width:95%" onChange="populate_section( this.value );"  tabindex="21">
                                        <option value="0">-- Select --</option>
                                    </select>                                
                                </td>
                                <td>Loan Type</td>
                                <td>
                                    <select id="cbo_loan_type" name="cbo_loan_type" class="combo_boxes" style="width:95%"  tabindex="34">
                                        <option value="0">Select</option>
                                        <?
                                            foreach($ac_loan_type as $key=>$value):									
                                        ?>
                                        <option value=<? echo $key; ?>><? echo $value; ?></option> 
                                        <?
                                            endforeach;
                                        ?>
                                    </select>
                                </td> 
                                
                            </tr>
                            <tr>
                                <td>Currency</td>
                                <td>
                                     <select name="cbo_jr_currency" id="cbo_jr_currency"  style="width:50%" class="combo_boxes" tabindex="9">                                     
                                        <?
                                        $is_dom=0;
                                        $mod_sql= mysql_db_query($DB, "select * from lib_list_currency where is_deleted=0 and status_active=1 order by id"); //where is_deleted=0 and status=0
                                        while ($r_mod=mysql_fetch_array($mod_sql))
                                        {
                                           if ($r_mod[is_domestic]==1)$is_dom=$r_mod[id];
                                             
                                        ?>
                                        <option value=<? echo $r_mod["id"];
                                        if ($is_dom==$r_mod["id"]){?> selected <?php }?>><? echo "$r_mod[currency_name]"; ?> </option>
                                        <?
                                        }
                                        ?>
                                    </select>
                                </td>                             
                                <td>Sub Sub-Cost Centre</td> <!--Section-->
                                <td>
                                    <select id="cbo_sub_sub_cost_center" name="cbo_sub_sub_cost_center" class="combo_boxes" style="width:95%"  tabindex="22" >
                                        <option value="0">----Select----</option>                                           
                                    </select>
                                </td>
                                <td>Shareholder Ref</td>
                                <td>
                                    <input type="text" id="txt_shareholder_ref" name="txt_shareholder_ref" class="text_boxes" style="width:95%" placeholder="Double Click" onDblClick="search_shareholder('shareholder_search')"  onKeydown="Javascript: if (event.keyCode==32) search_shareholder('shareholder_search')" tabindex="35"/>
                                    <input type="hidden" id="txt_shareholder_ref_id" name="txt_shareholder_ref_id" class="text_boxes" style="width:90%" />
                                </td>
                                
                            </tr>
                            <tr>
                                <td>Conv. Rate</td>
                                <td><input type="text" id="txt_conversion_rate" name="txt_conversion_rate" class="text_boxes_numeric" style="width:50%" onBlur="if(this.value!='')convert_fr_currency();" tabindex="10"/></td>
                                
                                <td>Employee</td>
                                <td>
                                    <input type="text" id="txt_employee_name" name="txt_employee_name" placeholder="Doubble Click " class="text_boxes" style="width:95%" onDblClick="search_employee()"  onKeydown="Javascript: if (event.keyCode==32) search_employee()" tabindex="23"/>
                                    <input type="hidden" id="txt_employee_id" name="txt_employee_id" class="text_boxes" style="width:90%" />
                                    <input type="hidden" id="txt_employee_code" name="txt_employee_code" class="text_boxes" style="width:90%" />
                                </td>
                                <td>Provisional Entry</td>
                                <td>
                                    <select id="txt_provisional_entry" name="txt_provisional_entry" class="text_boxes" style="width:50%"  tabindex="36">
                                        <option value="0">Yes</option>
                                        <option value="1" selected >No</option>
                                    </select>
                               </td>
                            </tr>
                            <tr>
                                <td>Dr. F.Currency</td>
                                <td><input type="text" id="txt_debit_foreign_currency" name="txt_debit_foreign_currency" class="text_boxes_numeric" style="width:50%" tabindex="11" onBlur="if(this.value>0){document.getElementById('txt_credit_foreign_currency').value='';document.getElementById('txt_credit_amt').value='';} if(this.value!='')convert_fr_currency();"/></td>                           
                                <td>Individual</td> <!--supplier whose has indivual flag-->
                                 <td>
                                    <select id="cbo_individual" name="cbo_individual" class="combo_boxes" style="width:95%"  tabindex="24">
                                        <option value="0">-- Select --</option>
                                        <?php
                                            $supplier_sql = mysql_db_query( $DB, "select supplier_name, id from lib_supplier where individual=1 and is_deleted=0 and status_active = 1  order by supplier_name");
                                            echo $supplier_sql ;
                                            while( $r_supplier = mysql_fetch_array( $supplier_sql ) ) {
                                            ?>
                                            <option value=<?php echo $r_supplier["id"]; if( $cbo_supplier == $r_supplier["id"] ) { ?> selected <?php }?>><?php echo "$r_supplier[supplier_name]"; ?></option>
                                            <?php } ?>                            
                                    </select>
                                 </td>
                             </tr>
                             <tr>
                                <td>Cr. F.Currency</td>
                                <td><input type="text" id="txt_credit_foreign_currency" name="txt_credit_foreign_currency" class="text_boxes_numeric" style="width:50%" tabindex="12" onBlur="if(this.value>0){document.getElementById('txt_debit_foreign_currency').value='';document.getElementById('txt_debit_amt').value='';} if(this.value!='')convert_fr_currency();"/> </td> 
                                <td>Instrument Number</td>
                                <td><input type="text" class="text_boxes" name="txt_instrument_number" id="txt_instrument_number" style="width:95%"  tabindex="25"/></td>
                             </tr>
                             <tr>
                                <td>Sub A/C Code</td>
                                <td>
                                    <input  type="text" style="width:50%" id="txt_sub_account_code" name="txt_sub_account_code"  class="text_boxes" placeholder="Double Click"  ondblclick="search_ac_sub_code('ac_sub_code_search')"  onKeydown="Javascript: if (event.keyCode==32) search_ac_sub_code('ac_sub_code_search')" tabindex="13"/>
                                    <input type="hidden" name="sub_coa_id" id="sub_coa_id" value="" style="width:50%" class="text_boxes"/>
                               
                                </td>
                                <td>Instrument Date</td>
                                <td><input type="date" id="instrument_date" name="instrument_date" class="datepicker" style="width:95%"  tabindex="26"/></td>
                             </tr>
                             <tr>
                                <td>Sub A/C Head</td>
                                <td><input type="text" id="txt_sub_account_head" name="txt_sub_account_head" class="text_boxes" style="width:95%" disabled/></td> 
                                <td>Instrument Type</td>
                                <td> <!--Instrument array-->
                                    <select id="cbo_instrumrnt_type" name="cbo_instrumrnt_type" class="combo_boxes" style="width:95%"  tabindex="27">
                                        <option value="0">Select</option>
                                        <?
                                            foreach($instrument_type as $key=>$value):
                                        ?>
                                            <option value=<? echo "$key"; ?>><? echo "$value";?></option>
                                            
                                        <?
                                            endforeach;
                                        ?>
                                    </select>
                                </td>                    
                            </tr>
                            <tr>
                                <td>Customer</td>
                                <td>
                                    <select name="cbo_customer" id="cbo_customer" class="combo_boxes"style="width:95%" tabindex="14">
                                          <option value="0">--- Select ---</option>
                                            <?
                                            $buyer_sql= mysql_db_query($DB, "select buyer_name,id from lib_buyer where is_deleted=0  and status_active=1 $buyer_cond order by buyer_name");
                                            while ($r_buyer=mysql_fetch_array($buyer_sql))
                                            {
                                            ?>
                                              <option value=<? echo $r_buyer["id"];
                                            if ($cbo_buyer_name1==$r_buyer["id"]){?> selected <?php }?>><? echo "$r_buyer[buyer_name]" ?></option>
                                              <?
                                            }
                                            ?>
                                     </select>
                                </td>
                                 <td>Pay To</td>
                                 <td><input type="text" id="txt_pay_to" name="txt_pay_to" class="text_boxes" style="width:95%"  tabindex="28"/></td>
                            </tr>
                            <tr>
                                <td>Supplier</td>
                                <td>
                                    <input type="text" id="txt_supplier" name="txt_supplier" class="text_boxes" style="width:95%" placeholder="Double Click" onDblClick="search_supplier('supplier')" onKeydown="Javascript: if (event.keyCode==32) search_supplier('supplier')" tabindex="15"/>
                                    <input type="hidden" id="txt_supplier_id" name="txt_supplier_id" class="text_boxes" style="width:95%" />
                                </td>
                                <td>Cust. Order Ref</td>
                                <td>
                              <!-- is_integrated   -->
                                    <input type="text" id="txt_customer_order_ref" name="txt_customer_order_ref" placeholder="Double Click" class="text_boxes" style="width:95%" onDblClick="if(document.getElementById('is_integrated').value==1){search_order()};"  onKeydown="if(document.getElementById('is_integrated').value==1){Javascript: if (event.keyCode==32) search_order()}" tabindex="29"/>                                
                                    <input type="hidden" id="txt_customer_order_ref_id" name="txt_customer_order_ref_id" class="text_boxes" style="width:90%" />
                                </td>                      
                            </tr>
                            <tr>
                                <td>Customer Inv.</td>
                                <td>
                                	<input type="text" id="txt_customer_invoice" placeholder="Double Click" name="txt_customer_invoice" onDblClick="show_customer_inv_dtls('cust_inv_dtls')" class="text_boxes" style="width:95%" tabindex="16"/>
                                    <input type="hidden" id="txt_customer_invoice_no" name="txt_customer_invoice_no" placeholder="Double Click" class="text_boxes" />
                                    <input type="hidden" id="customer_invoice_tbl_id" name="customer_invoice_tbl_id" class="text_boxes"/>
                                    <input type="hidden" id="customer_invoice_amt" name="customer_invoice_amt" class="text_boxes" style="width:95%" tabindex="16"/>
                                    <input type="hidden" id="customer_invoice_total_amt" name="customer_invoice_total_amt" class="text_boxes" style="width:95%" tabindex="16"/>
                                </td>
                                <td>Work Order Ref</td>
                                <td>
                                    <input type="text" id="txt_work_order_ref" name="txt_work_order_ref" placeholder="Double Click" class="text_boxes" style="width:95%" onDblClick="if(document.getElementById('is_integrated').value==1){search_wo_no()}"  onKeydown="if(document.getElementById('is_integrated').value==1){Javascript: if (event.keyCode==32) search_wo_no()}" tabindex="30"/>
                                    <input type="hidden" id="txt_work_order_ref_id" name="txt_work_order_ref_id" class="text_boxes" style="width:95%" />
                                </td>
                            </tr>
                            <tr>
                                <td>Supplier Inv.</td>
                                <td>
                                <input type="text" id="txt_supplier_invoice" name="txt_supplier_invoice" placeholder="Double Click" onDblClick="show_supplier_inv_dtls('supp_inv_dtls')"  class="text_boxes" style="width:95%" tabindex="17"/> 
                                <input type="hidden" id="supplier_invoice_amt" name="supplier_invoice_amt" class="text_boxes" style="width:95%"/>
                                <input type="hidden" id="supplier_invoice_tbl_id" name="supplier_invoice_tbl_id" class="text_boxes"/>
                                <input type="hidden" id="supplier_invoice_total_amt" name="supplier_invoice_total_amt" class="text_boxes" style="width:95%"/>
                                </td>
                                <td>Export/Contract Ref</td>
                                <td>
                                    <input type="text" id="txt_export_contract_ref" name="txt_export_contract_ref" placeholder="Double Click" class="text_boxes" style="width:95%" onDblClick="if(document.getElementById('is_integrated').value==1){search_ls_sc('lc_sc_search')}"  onKeydown="if(document.getElementById('is_integrated').value==1){Javascript: if (event.keyCode==32) search_ls_sc('lc_sc_search')}" tabindex="31"/>
                                    <input type="hidden" id="txt_export_contract_ref_id" name="txt_export_contract_ref_id" class="text_boxes" style="width:90%" />
                                    <input type="hidden" id="txt_lc_sc_type" name="txt_lc_sc_type" class="text_boxes" style="width:90%" /><!--1=Lc; 2=Sc-->
                                </td>
                                 <input type="hidden" id="list_view_row_id" name="list_view_row_id" class="text_boxes" style="width:90%" />
                            </tr>
                            <tr>
                                <td>Narration</td>
                                <td colspan="5">
                                    <textarea style="width:99%; height:20px;" id="txt_narration" name="txt_narration" class="text_area"  onKeyUp="block_character_text_area()" tabindex="37"></textarea>
                                </td>
                            </tr>
                            <tr height="10"></tr>
                        </table>
                        
                       
                                    <table class="rpt_table" rules="all" width="200" align="center" id="calculation">
                                        <thead>
                                            <th width="80" align="center"><strong>Total Dr.</strong></th>
                                            <th width="80" align="center"><strong>Total Cr.</strong></th>
                                            <th width="" align="center"><strong>Out of Bal.</strong></th>
                                        </thead>
                                        <tr class="general">
                                            <td><input type="text" id="tot_dr" name="tot_dr" class="text_boxes_numeric" value="0" readonly/></td>
                                            <td><input type="text" id="tot_cr" name="tot_cr" class="text_boxes_numeric" value="0" readonly/></td>
                                            <td><input type="text" id="tot_bal" name="tot_bal" class="text_boxes_numeric" value="0" readonly/></td>
                                        </tr>
                                    </table>
                         <br>
                        <table width="100%">      
                            <tr>
                                <td align="center"> 
                                <input type="button" value="Add" name="btn_add" id="btn_add" style="width:80px" class="formbutton" onclick='add_journal_row()' tabindex="38"/>
                                </td>
                                <td colspan="6" align="center" class="button_container">
                              	<? 
                              	echo load_submit_buttons( $permission, "fnc_journal_entry", 0,0 ,"reset_form('journalentry_1','','')",1);
                              	?> 
                            	</td>                            
                            </tr>                                                
                        </table>
                        
                    
                    <div style="width:350px;float:left;" id="all_jr_list" >
                    </div> 
                
  	</fieldset>
    
     		<div style="width:3000px;vertical-align:bottom" id="div_list_view">
              <fieldset style="width:3000px;height:auto;">
               <table id="tbl_journal_list_view" class="rpt_table" rules="all" border="0">
                </table>  
              </fieldset>             
             </div> 
</form>
</div>
</body>
<script src="../includes/functions_bottom.js" type="text/javascript"></script>
</html>