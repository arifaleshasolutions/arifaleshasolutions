<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="single_entry_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm"  id="search_order_frm">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="200px" id="search_by_td_up">Journal Type</th>
                        <th width="200px" id="search_by_td_up">Enter Journal No</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 180,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td id="search_by_td">
						<input type="text" style="width:200px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list")
{
	echo "DB Table is not create";
}
if ($action=="single_entry_popup_code")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_code"  id="search_order_frm_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="200px" id="search_by_td_up">Main Group</th>
                        <th width="200px" id="search_by_td_up">Sub Group</th>
                        <th width="200px" id="search_by_td_up">Search Type</th>
                        <th width="200px" id="search_by_td_up">Search Text</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                       <td>
                        <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>


                        <td id="search_by_td">
						<input type="text" style="width:140px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_code','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}

if ($action=="coa_code_list_code")
{
	echo "Table is not create for Single entry.";
}

if ($action=="single_entry_popup_dr_code")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="150px" id="search_by_td_up">Main Group</th>
                        <th width="150px" id="search_by_td_up">Sub Group</th>
                        <th width="150px" id="search_by_td_up">Search Type</th>
                        <th width="150px" id="search_by_td_up">Search Text</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                       <td>
                        <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>


                        <td id="search_by_td">
						<input type="text" style="width:140px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_dr_code','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}

if ($action=="coa_code_list_dr_code")
{
	echo "Table is not create for Single entry.";
}
if ($action=="single_entry_popup_share_holder")
{

	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="150px" id="search_by_td_up">Search Type</th>
                        <th width="150px" id="search_by_td_up">Enter LC/SC No</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 180,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td id="search_by_td">
						<input type="text" style="width:160px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_share_holder','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_share_holder")
{
	echo "Table is not create for Single entry.";
}

if ($action=="single_entry_popup_lc_search")
{

	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="150px" id="search_by_td_up">Company</th>
                        <th width="150px" id="search_by_td_up">Supplier</th>
                        <th width="150px" id="search_by_td_up">Item Category</th>
                        <th width="150px" id="search_by_td_up">Enter LC No</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                         <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>

                        <td id="search_by_td">
						<input type="text" style="width:140px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_lc_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_lc_search")
{
	echo "Table is not create for Single entry.";
}
if($action=="single_entry_popup_ac_sub_code_search")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="150px" id="search_by_td_up">Search Type</th>
                        <th width="150px" id="search_by_td_up">Search Text</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td id="search_by_td">
						<input type="text" style="width:140px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_ac_sub_code_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
      
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_ac_sub_code_search")
{
	echo "Table is not create for Single entry.";
}
if($action=="single_entry_popup_employee_search")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:700px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="700px" class="rpt_table">
                	<thead>
                        <th width="150px" id="search_by_td_up">Company</th>
                        <th width="150px" id="search_by_td_up">Category </th>
                        <th width="150px" id="search_by_td_up">Search By</th>
                        <th width="150px" id="search_by_td_up">Enter Employee Code</th>
                        <th width="100px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                         <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>

                        <td id="search_by_td">
						<input type="text" style="width:140px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_empleey_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_empleey_search")
{
	echo "Table is not create for Single entry.";
}
if ($action=="single_entry_popup_supplier_search")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:700px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:500px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="500px" class="rpt_table">
                	<thead>
                        <th width="200px" id="search_by_td_up">Enter Supplier Name</th>
                        <th width="200px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">

                        <td id="search_by_td">
						<input type="text" style="width:200px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('txt_search_text').value,'coa_code_list_supplier_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_supplier_search")
{
	echo "Table is not create for Single entry.";
}
if($action=="single_entry_popup_cust_order_search")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:750px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code" autocomplete="off">
		<fieldset style="width:850px;" >
            <legend>Enter search words </legend>
           
            	<table align="center" cellpadding="0" cellspacing="0" width="850px" class="rpt_table">
                	<thead>
                        <th width="120px" >Company Name</th>
                        <th width="120px">Buyer Name</th>
                        <th width="200px">Date Range</th>
                        <th width="110px">Search By</th>
                         <th width="110px">Enter</th>
                        <th width="80px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 120,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 120,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        
                    	<td align="center">
                         <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"><strong>To</strong>
					  	 <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					 	</td>
                        <td>
                        <input type="text" style="width:110px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
                        </td>
                        <td>
                        <input type="text" style="width:110px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
                        </td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_cust_order_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_cust_order_search")
{
	echo "Table is not create for Single entry.";
}
if ($action=="single_entry_popup_work_order_search")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>

<script>
</script>
</head>

<div align="left" style="width:750px;">
		<form name="search_order_frm_dr_code"  id="search_order_frm_dr_code">
		<fieldset style="width:750px;">
            <legend>Enter search words </legend>
           
            	<table cellpadding="0" cellspacing="0" width="750px" class="rpt_table">
                	<thead>
                        <th width="110px" id="search_by_td_up">Company Name</th>
                        <th width="110px" id="search_by_td_up">Buyer Name</th>
                        <th width="110px" id="search_by_td_up">Item Category</th>
                        <th width="120px" id="search_by_td_up">Search By:</th>
                        <th width="120px" id="search_by_td_up">Work Order</th>
                        <th width="80px"><input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" /></th>
                     </thead>
                     <tr class="general">
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                         <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>
                        <td>
                         <?php 
						 echo create_drop_down( "cbo_main_accounts_group", 150,$accounts_main_group,"0", 1, "-- Select --", $selected, "" );
						 ?> 
                        </td>

                        <td id="search_by_td">
						<input type="text" style="width:120px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                        <td id="search_by_td">
						<input type="text" style="width:120px" class="text_boxes"  name="txt_search_text" id="txt_search_text" />
            			</td>
                         <td>
                          	<input type="hidden" name="id_field" id="id_field" value="" />
                            <input type="hidden" name="code" id="code" value="" />                            
                            <input type="hidden" name="code_description" id="code_description" value="" />
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view(document.getElementById('cbo_main_accounts_group').value+'_'+document.getElementById('txt_search_text').value,'coa_code_list_work_order_search','livesearch1','single_entry_controller','setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                 		 </td>
					</tr>
                </table>
                <table width="100%">
					<tr>
                    	<td colspan="9">
                        	<div style="width:600px; margin-top:10px" id="livesearch1" align="left"></div>
                        </td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>	
<?
}
if ($action=="coa_code_list_work_order_search")
{
	echo "Table is not create for Single entry.";
}
?>