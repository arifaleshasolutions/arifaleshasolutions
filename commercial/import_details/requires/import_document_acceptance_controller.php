<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
include('../../../includes/common.php');
$user_id=$_SESSION['logic_erp']['user_id'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
$supplier_lib=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name'); 
$bank_array=return_library_array( "select id, bank_name from lib_bank",'id','bank_name'); 

if ($action=="load_supplier_dropdown")
{
	//echo $data;
	$data = explode('_',$data);
	
	if ($data[1]==0) 
	{
		echo create_drop_down( "cbo_supplier_id", 165, $blank_array,'', 1, '----Select----',0,0,0);
	}
	else if($data[1]==1)
	{
		echo create_drop_down( "cbo_supplier_id",165,"select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type =2 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);		
	}
	else if($data[1]==2 || $data[1]==3 || $data[1]==13 || $data[1]==14)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name, c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type =9 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	}
	else if($data[1]==4)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type in(4,5) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
		
	}
	else if($data[1]==5 || $data[1]==6 || $data[1]==7)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type=3 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	}
	else if($data[1]==8)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type = 7 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	}
	else if($data[1]==9 || $data[1]==10)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type = 6 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	} 
	else if($data[1]==11)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type = 8 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	}
	else if($data[1]==12 || $data[1]==24 || $data[1]==25)
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select c.supplier_name,c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type in(20,21,22,23,24,30,31,32,35,36,37,38,39) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name",'id,supplier_name', 1, '----Select----',0,0,0);
	}
	else
	{
		echo create_drop_down( "cbo_supplier_id", 165,"select DISTINCT(c.supplier_name),c.id from  lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data[0]' and b.party_type = 7 and c.status_active=1 and c.is_deleted=0",'id,supplier_name', 1, '-- Select Supplier --',0,'',0);
	} 
	exit(); 
}

if($action=="set_maturity_date")
{
	$data=explode("_",$data);
	$tenor_day=str_replace("'","",$data[1]);
	if($tenor_day=="") $tenor_day=0;
	$date=change_date_format($data[0],'yyyy-mm-dd','-');
	echo date('d-m-Y', strtotime($date. ' + '.$tenor_day.' days'));
}

if($action=="check_duplicate_invoice")
{
	$data=explode("_",$data);
	$invoice_no=return_field_value("invoice_no","com_import_invoice_mst","invoice_no='$data[0]' and  btb_lc_id=$data[1] and status_active=1 and is_deleted=0");
	echo trim($invoice_no);
	die;
}
 
 
if($action=="open_import_lc_popup")
{
	echo load_html_head_contents("BTB / Import LC List", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo "jahid";die;
	?>
	<script>
		function js_set_value(id)
		{
			$('#hidden_btb_id').val(id);
			parent.emailwindow.hide();
		}
	
    </script>
</head>

<body>
<div align="center" style="width:1050px;">
	<form name="searchscfrm"  id="searchscfrm">
		<fieldset style="width:1050px;">
            <legend>Enter search words</legend>           
            	<table cellpadding="0" cellspacing="0" width="1040" class="rpt_table" border="1" rules="all">
                	<thead>
                    	<th class="must_entry_caption">Company</th>
                    	<th>Bank Name</th>
                    	<th>Item Category</th>
                        <th>Supplier</th>
                        <th>L/C Date</th>
                        <th>Enter Lc No</th>
                        <th>
                        	<input type="reset" name="reset" id="reset" value="Reset" style="width:70px" class="formbutton" />
                        	<input type="hidden" name="id_field" id="id_field" value="" />
                        </th>
                    </thead>
                    <tr class="general">
                        <td>
                           <? 
						   //
								echo create_drop_down( "txt_company_id",150,"select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, 'Select',0,"",0); 
							?>  
                         </td>
                        <td> 
                             <? echo create_drop_down( "cbo_bank_name", 150, "select id,bank_name from  lib_bank where status_active=1 and is_deleted=0",'id,bank_name', 1, '--Select--',0,"",0); ?>  
                        </td>
                        <td> 
                             <? echo create_drop_down( "cbo_item_category_id", 150, $item_category,'', 1, '--Select--',0,"load_drop_down( 'import_document_acceptance_controller',document.getElementById('txt_company_id').value+'_'+this.value,'load_supplier_dropdown','supplier_td' );",0); ?>  
                        </td>
                         <td align="center" id="supplier_td">
                          <? echo create_drop_down( "cbo_supplier_id", 165,$blank_array,'', 1, '----Select----',0,0,0); ?>       
                          
                         </td>            
						<td> 
                        	 <input type="text" name="btb_start_date" id="btb_start_date" class="datepicker" style="width:70px;" />To
                             <input type="text" name="btb_end_date" id="btb_end_date" class="datepicker" style="width:70px;" />
                        </td>						
						<td>
							<input type="text" style="width:100px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                            <input type="hidden" id="hidden_btb_id" />
            			</td>                       
                         <td>
                 		  	<input type="button" id="search_button" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_company_id').value+'**'+document.getElementById('cbo_item_category_id').value+'**'+document.getElementById('cbo_supplier_id').value+'**'+document.getElementById('btb_start_date').value+'**'+document.getElementById('btb_end_date').value+'**'+document.getElementById('txt_search_common').value+'**'+document.getElementById('cbo_bank_name').value, 'create_btb_search_list_view', 'search_div', 'import_document_acceptance_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:70px;" />
                         </td>
					</tr>
               </table>
               <br>
                <div id="search_div"></div> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
}

if($action=="create_btb_search_list_view")
{
	$data=explode('**',$data);//0->company,1->Item Category, 2->Supplier,3->Start Date 4->End Date, 5->Search Text 
	$company_id = $data[0];
	$item_category_id = $data[1];
	$supplier_id = $data[2];
	$lc_start_date = $data[3];
	$lc_end_date = $data[4];
	$lc_no = $data[5];
	$bank_name = $data[6]; 
	
	if($company_id==0)
	{
		echo 'Select Importer';die;
	}
	
	if($item_category_id!=0)
	{
		$cat_id=" and item_category_id = '$data[1]'";
	}
	else
	{
		$cat_id="";
	}
	
	if ($company_id!=0) $company=$company_id; else $company='%%';
	if ($supplier_id!=0) $supplier=$supplier_id; else $supplier='%%';
	if ($bank_name!=0) $bank_name=$bank_name; else $bank_name='%%';
	if ($lc_no!='') $lc_number=$lc_no; else $lc_number='%%';

	if($lc_start_date!='' && $lc_end_date!='')
	{
		if($db_type==0)
		{
			$date = "and application_date between '".change_date_format($lc_start_date,'yyyy-mm-dd')."' and '".change_date_format($lc_end_date,'yyyy-mm-dd')."'";
		}
		else if($db_type==2)
		{
			$date = "and application_date between '".change_date_format($lc_start_date,'','',1)."' and '".change_date_format($lc_end_date,'','',1)."'";
		}
	}
	else
	{
		$date = "";
	}
	
	if($db_type==0) $year_field="YEAR(insert_date) as year"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY') as year";
	else $year_field="";//defined Later
	 
	$sql = "SELECT id,btb_prefix_number, btb_system_id, issuing_bank_id, lc_number, supplier_id, application_date, last_shipment_date, lc_date, lc_value, item_category_id, supplier_id, importer_id, payterm_id, $year_field FROM com_btb_lc_master_details WHERE lc_number like '%".$lc_number."' and importer_id like '".$company."' and supplier_id like '".$supplier."' and issuing_bank_id like '".$bank_name."' and payterm_id !=3 $date and status_active = 1 and is_deleted = 0 $cat_id order by id";
	//echo $sql;
	 
	$arr=array(2=>$bank_array,3=>$supplier_lib,4=>$item_category,10=>$pay_term);
			
	echo  create_list_view("list_view", "Sys Id,Year,Bank Name,Supplier,Category,L/C Number,L/C Date,L/C Value,Application Date,Last Ship Date,Pay Term", "50,50,110,130,100,110,70,100,70,70","1045","300",0, $sql , "js_set_value", "id", "", 1, "0,0,issuing_bank_id,supplier_id,item_category_id,0,0,0,0,0,payterm_id", $arr , "btb_prefix_number,year,issuing_bank_id,supplier_id,item_category_id,lc_number,lc_date,lc_value,application_date,last_shipment_date,payterm_id", "",'','0,0,0,0,0,0,3,2,3,3,0') ;

	exit();		 
}



if($action=="open_invoice_popup")
{
	echo load_html_head_contents("BTB / Import LC List", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
     
	<script>
		function js_set_value(id)
		{
			//alert(id)
			var id_array=id.split("_");
			$('#hidden_invoice_id').val(id_array[0]);
			$('#hidden_btb_id').val(id_array[1]);
			
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:970px;">
	<form name="searchscfrm"  id="searchscfrm">
		<fieldset style="width:100%;">
            <legend>Enter search words</legend>           
            	<table cellpadding="0" cellspacing="0" width="950" class="rpt_table">
                	<thead>
                    	<th class="must_entry_caption">Company</th>
                    	<th>Bank Name</th>
                    	<th>Item Category</th>
                        <th>Supplier</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>
                        	<input type="reset" name="reset" id="reset" value="Reset" style="width:80px" class="formbutton" />
                        	<input type="hidden" name="hidden_invoice_id" id="hidden_invoice_id" value="" />
                            <input type="hidden" id="hidden_btb_id" />
                        </th>
                    </thead>
                    <tr class="general">
                        <td>
                           <? 
								echo create_drop_down( "txt_company_id",140,"select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, 'Select',0,"",0); 
							?>  
                         </td>
                         <td> 
                             <? echo create_drop_down( "cbo_bank_name", 130, "select id,bank_name from  lib_bank where status_active=1 and is_deleted=0",'id,bank_name', 1, '--Select--',0,"",0); ?>  
                        </td>
                        <td> 
                             <? echo create_drop_down( "cbo_item_category_id", 140, $item_category,'', 1, '--Select--',0,"load_drop_down( 'import_document_acceptance_controller',document.getElementById('txt_company_id').value+'_'+this.value,'load_supplier_dropdown','supplier_td' );",0); ?>  
                        </td>
                         <td align="center" id="supplier_td">
                          <? echo create_drop_down( "cbo_supplier_id", 165,$blank_array,'', 1, '--Select--',0,0,0); ?>       
                          
                         </td>
                         <td> 
                        	 <input type="text" name="txt_inv_no" id="txt_inv_no" class="text_boxes" style="width:90px;" />
                        </td>            
						<td> 
                        	 <input type="text" name="btb_start_date" id="btb_start_date" class="datepicker" style="width:55px;" />To
                             <input type="text" name="btb_end_date" id="btb_end_date" class="datepicker" style="width:55px;" />
                        </td>						
						                     
                         <td>
                 		  	<input type="button" id="search_button" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_company_id').value+'**'+document.getElementById('cbo_item_category_id').value+'**'+document.getElementById('cbo_supplier_id').value+'**'+document.getElementById('btb_start_date').value+'**'+document.getElementById('btb_end_date').value+'**'+document.getElementById('cbo_bank_name').value+'**'+document.getElementById('txt_inv_no').value, 'create_invoice_list_view', 'search_div', 'import_document_acceptance_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:80px;" />
                         </td>
					</tr>
               </table>
               <table width="100%" style="margin-top:5px" align="center">
					<tr>
                    	<td colspan="6" id="search_div" align="center"></td>
                    </tr>
                </table> 
            </fieldset>
		</form>
	</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
 
}

if($action=="create_invoice_list_view")
{
	
	$data=explode('**',$data);//0->company,1->Item Category, 2->Supplier,3->Start Date 4->End Date, 5->Search Text 
	$company_id = $data[0];
	$item_category_id = $data[1];
	$supplier_id = $data[2];
	$invoice_start_date = $data[3];
	$invoice_end_date = $data[4];
	$bank_name_inv = $data[5];
	$txt_inv_no = str_replace("'","",$data[6]);
	
	
	if($company_id==0)
	{
		echo 'Select Importer';die;
	}
	
	if ($bank_name_inv!=0) $bnk_name=$bank_name_inv; else $bnk_name='%%'; 
	if ($company_id!=0) $company=$company_id;
	if ($item_category_id!=0) $item_category=$item_category_id; else $item_category='%%';
	if ($supplier_id!=0) $supplier=$supplier_id; else $supplier='%%';
	
	if($invoice_start_date!='' && $invoice_end_date!='')
	{
		if($db_type==0)
		{
			$date = "and b.invoice_date between '".change_date_format($invoice_start_date,'yyyy-mm-dd')."' and '".change_date_format($invoice_end_date,'yyyy-mm-dd')."'";
		}
		else if($db_type==2)
		{
			$date = "and b.invoice_date between '".change_date_format($invoice_start_date,'','',1)."' and '".change_date_format($invoice_end_date,'','',1)."'";
		}
	}
	else
	{
		$date = "";
	}
	if($txt_inv_no!="")
	{
		$invoice_cond=" and b.invoice_no like '%$txt_inv_no%'";
	}
	 
	$sql = "SELECT  a.issuing_bank_id,a.importer_id,a.supplier_id,a.lc_number,a.lc_value,b.invoice_no,b.invoice_date ,b.bank_ref,b.document_value,b.id,a.id as lc_id  FROM com_btb_lc_master_details a, com_import_invoice_mst b WHERE a.id=b.btb_lc_id and  a.importer_id = '".$company."' and a.supplier_id like '".$supplier."' and a.item_category_id like '".$item_category."' and issuing_bank_id like '".$bnk_name."' and is_lc=1 $date and a.status_active = 1 and a.is_deleted = 0 and b.status_active = 1 and b.is_deleted = 0 $invoice_cond";
	
	$arr=array(0=>$bank_array,1=>$company_library,2=>$supplier_lib);
			
	echo  create_list_view("list_view", "Bank Name,Company,Supplier,L/C Number,L/C Value,Invoice No,Invoice Date,Bank Ref.,Document Amount", "140,90,100,100,100,100,80,100,100","970","240",0, $sql , "js_set_value", "id,lc_id", "", 1, "issuing_bank_id,importer_id,supplier_id,0,0,0,0,0,0", $arr , "issuing_bank_id,importer_id,supplier_id,lc_number,lc_value,invoice_no,invoice_date,bank_ref,document_value", "",'','0,0,0,0,2,0,3,0,2') ;
	
	exit(); 
}

if($action=='populate_data_from_btb_lc')
{
	$data=explode("_",$data);
	
	$data_array=sql_select("select id,btb_system_id,lc_number,issuing_bank_id,lc_value,currency_id,tolerance,tenor,maturity_from_id,supplier_id,importer_id,payterm_id,lc_type_id,item_category_id,port_of_discharge,port_of_loading,inco_term_place,inco_term_id,delivery_mode_id from com_btb_lc_master_details where id='$data[0]'"); 
	foreach ($data_array as $row)
	{ 
		if($data[1]==1)
		{
			$internal_file_no="";
			$is_lc_sc_sql = sql_select("SELECT lc_sc_id, is_lc_sc FROM com_btb_export_lc_attachment where import_mst_id='".$row[csf("id")]."'");
			list($is_lc_sc_sql_row)=$is_lc_sc_sql;
			if($is_lc_sc_sql_row[csf("is_lc_sc")] == 0)
			{
				$internal_file_sql = sql_select("SELECT internal_file_no FROM com_export_lc where id='".$is_lc_sc_sql_row[csf("lc_sc_id")]."'");
				list($internal_file_sql_row)=$internal_file_sql;
				$internal_file_no=$internal_file_sql_row[csf("internal_file_no")];
			}
			else if($is_lc_sc_sql_row[csf("is_lc_sc")] == 1)
			{
				$internal_file_sql = sql_select("SELECT internal_file_no FROM com_sales_contract where id='".$is_lc_sc_sql_row[csf("lc_sc_id")]."'");
				list($internal_file_sql_row)=$internal_file_sql;
				$internal_file_no=$internal_file_sql_row[csf("internal_file_no")];
			}
			echo "document.getElementById('txt_lc_number').value 			= '".$row[csf("lc_number")]."';\n";
			echo "document.getElementById('btb_lc_id').value 			= '".$row[csf("id")]."';\n";
			echo "document.getElementById('cbo_issuing_bank').value 			= '".$row[csf("issuing_bank_id")]."';\n";
			echo "document.getElementById('txt_lc_value').value 				= '".$row[csf("lc_value")]."';\n";
			echo "document.getElementById('cbo_lc_currency_id').value 			= '".$row[csf("currency_id")]."';\n";
			echo "document.getElementById('hid_tolarance').value 			= '".$row[csf("tolerance")]."';\n";
			echo "document.getElementById('cbo_importer_id').value 				= '".$row[csf("importer_id")]."';\n";
			echo "document.getElementById('hid_tenor').value 			= '".$row[csf("tenor")]."';\n";
			echo "document.getElementById('hid_maturity_from').value 			= '".$row[csf("maturity_from_id")]."';\n";


			echo "load_drop_down( 'requires/import_document_acceptance_controller', '".$row[csf('importer_id')]."'+'_'+'".$row[csf('item_category_id')]."', 'load_supplier_dropdown', 'supplier_td');\n";
			echo "document.getElementById('cbo_supplier_id').value 			= '".$row[csf("supplier_id")]."';\n";
			echo "document.getElementById('cbo_supplier_id').disabled 			= true;\n";
			echo "document.getElementById('cbo_payterm_id').value 		= '".$row[csf("payterm_id")]."';\n";
			echo "document.getElementById('cbo_lc_type_id').value 			= '".$row[csf("lc_type_id")]."';\n";
			echo "$('#internal_file_no').val( '$internal_file_no' );\n";
			echo "$('#port_of_discharge').val( '$row[port_of_discharge]' );\n";   
			echo "$('#port_of_loading').val( '$row[port_of_loading]' );\n";   
			echo "$('#inco_term_place').val( '$row[inco_term_place]' );\n";   
			echo "$('#cbo_inco_term').val( '$row[inco_term_id]' );\n";   
			echo "$('#cbo_shipment_mode').val( '$row[delivery_mode_id]' );\n";
			exit();
		}
		if($data[1]==2)
		{
			$internal_file_no="";
			$is_lc_sc_sql = sql_select("SELECT lc_sc_id, is_lc_sc FROM com_btb_export_lc_attachment where import_mst_id='".$row[csf("id")]."'");
			list($is_lc_sc_sql_row)=$is_lc_sc_sql;
			if($is_lc_sc_sql_row[csf("is_lc_sc")] == 0)
			{
				$internal_file_sql = sql_select("SELECT internal_file_no FROM com_export_lc where id='".$is_lc_sc_sql_row[csf("lc_sc_id")]."'");
				list($internal_file_sql_row)=$internal_file_sql;
				$internal_file_no=$internal_file_sql_row[csf("internal_file_no")];
			}
			else if($is_lc_sc_sql_row[csf("is_lc_sc")] == 1)
			{
				$internal_file_sql = sql_select("SELECT internal_file_no FROM com_sales_contract where id='".$is_lc_sc_sql_row[csf("lc_sc_id")]."'");
				list($internal_file_sql_row)=$internal_file_sql;
				$internal_file_no=$internal_file_sql_row[csf("internal_file_no")];
			}
			echo "document.getElementById('txt_lc_number').value 			= '".$row[csf("lc_number")]."';\n";
			echo "document.getElementById('btb_lc_id').value 			= '".$row[csf("id")]."';\n";
			echo "document.getElementById('cbo_issuing_bank').value 			= '".$row[csf("issuing_bank_id")]."';\n";
			echo "document.getElementById('txt_lc_value').value 				= '".$row[csf("lc_value")]."';\n";
			echo "document.getElementById('cbo_lc_currency_id').value 			= '".$row[csf("currency_id")]."';\n";
			echo "document.getElementById('hid_tolarance').value 			= '".$row[csf("tolerance")]."';\n";
			echo "document.getElementById('hid_tenor').value 			= '".$row[csf("tenor")]."';\n";
			echo "document.getElementById('hid_maturity_from').value 			= '".$row[csf("maturity_from_id")]."';\n";
			echo "document.getElementById('cbo_importer_id').value 				= '".$row[csf("importer_id")]."';\n";
			echo "load_drop_down( 'requires/import_document_acceptance_controller', '".$row[csf('importer_id')]."'+'_'+'".$row[csf('item_category_id')]."', 'load_supplier_dropdown', 'supplier_td');\n";
			echo "document.getElementById('cbo_supplier_id').value 			= '".$row[csf("supplier_id")]."';\n";
			echo "document.getElementById('cbo_supplier_id').disabled 			= true;\n";
			echo "document.getElementById('cbo_payterm_id').value 		= '".$row[csf("payterm_id")]."';\n";
			echo "document.getElementById('cbo_lc_type_id').value 			= '".$row[csf("lc_type_id")]."';\n";
			echo "$('#internal_file_no').val( '$internal_file_no' );\n";
			//echo "$('#port_of_discharge').val( '$row[port_of_discharge]' );\n";   
			//echo "$('#port_of_loading').val( '$row[port_of_loading]' );\n";   
			//echo "$('#inco_term_place').val( '$row[inco_term_place]' );\n";   
			//echo "$('#cbo_inco_term').val( '$row[inco_term_id]' );\n";   
			//echo "$('#cbo_shipment_mode').val( '$row[delivery_mode_id]' );\n";
			exit();
		}
	}
}


if($action=='populate_data_from_invoice')
{
	$data_array=sql_select("select id,btb_lc_id,invoice_no,invoice_date,document_value,shipment_date,company_acc_date,bank_acc_date,bank_ref,acceptance_time,retire_source,remarks,bill_no,bill_date,shipment_mode,document_status,copy_doc_receive_date,original_doc_receive_date,doc_to_cnf,feeder_vessel,mother_vessel,eta_date,ic_receive_date,shipping_bill_no,inco_term,inco_term_place,port_of_loading,port_of_discharge,bill_of_entry_no,psi_reference_no,maturity_date,container_no,pkg_quantity from  com_import_invoice_mst where id='$data'"); 
	foreach ($data_array as $row)
	{ 
			
			//value=" echo  ($row[csf('plan_start')] == '0000-00-00' || $row[csf('plan_start')] == '' ? '' : change_date_format($row[csf('plan_start')])); ";
			echo "document.getElementById('btb_lc_id').value 			= '".$row[csf("btb_lc_id")]."';\n";
			echo "document.getElementById('invoice_id').value 	= '".$row[csf("id")]."';\n";
			echo "document.getElementById('txt_invoice_number').value 	= '".$row[csf("invoice_no")]."';\n";
			echo "document.getElementById('txt_invoice_date').value 	= '".($row[csf('invoice_date')] == '0000-00-00' || $row[csf('invoice_date')] == '' ? '' : change_date_format($row[csf('invoice_date')]))."';\n";
			//echo "document.getElementById('txt_invoice_date').value 	= '".change_date_format($row[csf("invoice_date")])."';\n";
			echo "document.getElementById('txt_document_value').value 	= '".$row[csf("document_value")]."';\n";
			echo "document.getElementById('txt_shipment_date').value 	= '".($row[csf('shipment_date')] == '0000-00-00' || $row[csf('shipment_date')] == '' ? '' : change_date_format($row[csf('shipment_date')]))."';\n";
			echo "document.getElementById('txt_company_acc_date').value 	= '".($row[csf('company_acc_date')] == '0000-00-00' || $row[csf('company_acc_date')] == '' ? '' : change_date_format($row[csf('company_acc_date')]))."';\n";
			echo "document.getElementById('txt_bank_acceptance_date').value 	= '".($row[csf('bank_acc_date')] == '0000-00-00' || $row[csf('bank_acc_date')] == '' ? '' : change_date_format($row[csf('bank_acc_date')]))."';\n";
			echo "document.getElementById('txt_bank_ref').value 	= '".$row[csf("bank_ref")]."';\n";
			echo "document.getElementById('cbo_acceptance_time').value 	= '".$row[csf("acceptance_time")]."';\n";
			echo "document.getElementById('cbo_retire_source').value 	= '".$row[csf("retire_source")]."';\n";
			echo "document.getElementById('txt_remarks').value 	= '".$row[csf("remarks")]."';\n";
			
            echo "document.getElementById('bill_no').value 	= '".$row[csf("bill_no")]."';\n";
			echo "document.getElementById('bill_date').value 	= '".($row[csf('bill_date')] == '0000-00-00' || $row[csf('bill_date')] == '' ? '' : change_date_format($row[csf('bill_date')]))."';\n";
			echo "document.getElementById('cbo_shipment_mode').value 	= '".$row[csf("shipment_mode")]."';\n";
			
			echo "document.getElementById('cbo_document_status').value 	= '".$row[csf("document_status")]."';\n";
			echo "document.getElementById('copy_doc_receive_date').value 	= '".($row[csf('copy_doc_receive_date')] == '0000-00-00' || $row[csf('copy_doc_receive_date')] == '' ? '' : change_date_format($row[csf('copy_doc_receive_date')]))."';\n";
			echo "document.getElementById('original_doc_receive_date').value 	= '".($row[csf('original_doc_receive_date')] == '0000-00-00' || $row[csf('original_doc_receive_date')] == '' ? '' : change_date_format($row[csf('original_doc_receive_date')]))."';\n";
			
			echo "document.getElementById('doc_to_cnf').value 	= '".($row[csf('doc_to_cnf')] == '0000-00-00' || $row[csf('doc_to_cnf')] == '' ? '' : change_date_format($row[csf('doc_to_cnf')]))."';\n";
			echo "document.getElementById('feeder_vessel').value 	= '".$row[csf("feeder_vessel")]."';\n";
			echo "document.getElementById('mother_vessel').value 	= '".$row[csf("mother_vessel")]."';\n";
			
			echo "document.getElementById('eta_date').value 	= '".($row[csf('eta_date')] == '0000-00-00' || $row[csf('eta_date')] == '' ? '' : change_date_format($row[csf('eta_date')]))."';\n";
			echo "document.getElementById('ic_receive_date').value 	= '".($row[csf('ic_receive_date')] == '0000-00-00' || $row[csf('ic_receive_date')] == '' ? '' : change_date_format($row[csf('ic_receive_date')]))."';\n";
			echo "document.getElementById('shipping_bill_no').value 	= '".$row[csf("shipping_bill_no")]."';\n";
			
			
			echo "document.getElementById('cbo_inco_term').value 	= '".$row[csf("inco_term")]."';\n";
			echo "document.getElementById('inco_term_place').value 	= '".$row[csf("inco_term_place")]."';\n";
			echo "document.getElementById('port_of_loading').value 	= '".$row[csf("port_of_loading")]."';\n";
			
			echo "document.getElementById('port_of_discharge').value 	= '".$row[csf("port_of_discharge")]."';\n";
			echo "document.getElementById('bill_of_entry_no').value 	= '".$row[csf("bill_of_entry_no")]."';\n";
			
			
			echo "document.getElementById('psi_reference_no').value 	= '".$row[csf("psi_reference_no")]."';\n";
			echo "document.getElementById('maturity_date').value 	= '".($row[csf('maturity_date')] == '0000-00-00' || $row[csf('maturity_date')] == '' ? '' : change_date_format($row[csf('maturity_date')]))."';\n";
			
			
			echo "document.getElementById('container_no').value 	= '".$row[csf("container_no")]."';\n";
			echo "document.getElementById('pkg_quantity').value 	= '".$row[csf("pkg_quantity")]."';\n";
			
			exit();
	}
}


if( $action == "pi_listview" ) {
    $data = explode('_',$data);
	
	if($db_type==0)
	{
		if($data[1] == 1)
		{
			$sql="select DISTINCT m.*,sum(current_acceptance_value) as cumulative_accept_amount   from   ( select  t2.*, SUM( t3.net_pi_amount) AS pi_value, t1.pi_id   from  com_btb_lc_pi AS t1 , com_pi_master_details AS t2, com_pi_item_details AS t3 WHERE  t2.id = t1.pi_id and  t3.pi_id = t1.pi_id and t1.com_btb_lc_master_details_id = $data[0]  AND t1.is_deleted = 0 AND t1.status_active = 1 and t3.is_deleted = 0 AND t3.status_active = 1 GROUP BY t3.pi_id  ) m  LEFT JOIN com_import_invoice_dtls i ON   m.pi_id=i.pi_id GROUP BY id";
		}
		if($data[1] == 2)
		{    
			 $sql="select DISTINCT m.*, current_acceptance_value,sum(current_acceptance_value) as cumulative_accept_amount   from   ( select  t2.*, SUM( t3.net_pi_amount) AS pi_value, t1.pi_id   from  com_btb_lc_pi AS t1 , com_pi_master_details AS t2, com_pi_item_details AS t3 WHERE  t2.id = t1.pi_id and  t3.pi_id = t1.pi_id and t1.com_btb_lc_master_details_id = $data[0]  AND t1.is_deleted = 0 AND t1.status_active = 1 and t3.is_deleted = 0 AND t3.status_active = 1 GROUP BY t3.pi_id  ) m  LEFT JOIN com_import_invoice_dtls i ON   m.pi_id=i.pi_id  GROUP BY id";
		}
	}
	else
	{
		$cumulative_array=return_library_array("select pi_id, sum(current_acceptance_value) as amount from com_import_invoice_dtls where status_active=1 and is_deleted=0 group by pi_id",'pi_id','amount'); 

		$sql="select b.id as pi_id, b.pi_number, b.item_category_id, SUM(c.net_pi_amount) AS pi_value from com_btb_lc_pi a, com_pi_master_details b, com_pi_item_details c where b.id=a.pi_id and b.id = c.pi_id and a.com_btb_lc_master_details_id = $data[0] AND a.is_deleted = 0 AND a.status_active = 1 and c.is_deleted = 0 AND c.status_active = 1 GROUP BY b.id, b.pi_number, b.item_category_id";//, sum(i.current_acceptance_value) as cumulative_accept_amount
	}
	//echo $sql;
?>
	
	<fieldset style="width:1024px;">
		<legend>BTB / Import LC PI List</legend>
        <div style="width:1000px;" align="left">  
		<table width="100%" border="0" cellpadding="0" cellspacing="0" class="rpt_table">
			<thead>
				<th width="140" class="must_entry_caption">PI Number</th>
				<th width="140">Item Category</th>
				<th width="140">PI Value</th>
				<th width="140">Current Acceptance Value  </th>
				<th width="140">MRR Value</th>
				<th width="140">Cumulative Accepted Amount</th>
                <th width="">Balance</th>
			</thead>
		</table>
        </div>
		<div style="width:1000px;">
			<table width="100%" border="0" id="tbl_list_search" cellpadding="0" cellspacing="0" class="rpt_table">
			<?
            $tot_current_acceptance_value = 0;
			$tot_cumu_acceptance_value = 0;
			//$result = mysql_query( $sql ) or die( $sql . "<br />" . mysql_error() );
			$data_array=sql_select($sql);
			$i = 0;            
			foreach ($data_array as $row)
	        {
				$i++;
				$cumulative_accept_amount=0;
				if($db_type==0)
				{
					$cumulative_accept_amount=$row[csf("cumulative_accept_amount")];
				}
				else
				{
					$cumulative_accept_amount=$cumulative_array[$row[csf('pi_id')]];
				}
				
               	$cumulative_receive_value = return_field_value("sum(order_amount)","inv_transaction","pi_wo_batch_no=".$row[csf('pi_id')]." and item_category=".$row[csf('item_category_id')]." and receive_basis=1 and transaction_type=1");
				
				if($data[1] == 2)
				{
					$current_acceptance_value=return_field_value("current_acceptance_value","com_import_invoice_dtls","import_invoice_id=$data[2] and btb_lc_id=$data[0] and pi_id =".$row[csf('pi_id')]." and status_active =1 and is_deleted=0");
				 	$tot_current_acceptance_value = $tot_current_acceptance_value+ $current_acceptance_value;
					$invoice_dtls_id=return_field_value("id","com_import_invoice_dtls","import_invoice_id=$data[2] and btb_lc_id=$data[0] and pi_id=".$row[csf('pi_id')]." and status_active =1 and is_deleted=0");
				}
				
				$tot_cumu_acceptance_value = $tot_cumu_acceptance_value+$cumulative_accept_amount;
				$balance=$row[csf("pi_value")] - $cumulative_accept_amount;
				$tot_cumu_avalance_value+=$balance;
			?>
				<tr>
					<td width="140">
						<input type="text" name="pi_number[]" id="pi_number_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('pi_number')]; ?>" style="width:125px;" readonly />
						<input type="hidden" name="pi_id[]" id="pi_id_<? echo $i; ?>" value="<? echo $row[csf('pi_id')]; ?>" />
					</td>
					<td width="140">
						<input type="text" name="item_category[]" id="item_category_<? echo $i; ?>" class="text_boxes" value="<? echo $item_category[$row[csf('item_category_id')]]; ?>" style="width:125px;" readonly />
						<input type="hidden" name="item_category_id[]" id="item_category_id_<? echo $i; ?>" value="<? echo $row[csf('item_category_id')]; ?>" />
					</td>
					<td width="140">
                    	<input type="text" name="pi_value[]" id="pi_value_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo $row[csf('pi_value')]; ?>" style="width:125px;" readonly>
                    </td>
					<td width="140">
                    	<input type="text" name="current_acceptance_value[]" id="current_acceptance_value_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo $current_acceptance_value;?>" onKeyUp="calculate(<? echo $i; ?>)"   style="width:125px;"  />
                        <input type="hidden" id="hide_current_acceptance_value_<? echo $i; ?>" value="<? echo $current_acceptance_value;?>" />
                    </td>
					<td width="140">
                    	<input type="text" name="cumulative_receive_value[]" id="cumulative_receive_value_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo  $cumulative_receive_value;?>" style="width:125px;" readonly />
                    </td>
					<td width="140">
                    	<input type="text" name="cumulative_accept_amount[]" id="cumulative_accept_amount_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo $cumulative_accept_amount;?>" style="width:125px;" readonly onClick="show_me_cumu_stat(<? echo $row[csf('pi_id')]; ?>)" />
                        <input type="hidden" id="hide_cumulative_accept_amount_<? echo $i; ?>" value="<?  echo $cumulative_accept_amount;?>" />
                    </td>
                    <td width="">
                    	<input type="text" name="cumulative_accept_balance[]" id="cumulative_accept_balance_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo $balance;?>" style="width:128px;" readonly />
                       <input type="hidden" id="invoice_dtls_id_<? echo $i; ?>" value="<?  echo $invoice_dtls_id;?>" />

                    </td>
				</tr>
			<? } ?>
                <tfoot>
                    <th colspan='3' style="text-align:right"><b>Total:</b></th>
                    <th style="text-align:right"><input type="text" id="tot_current_acceptance_value" class="text_boxes_numeric" style="width:125px;"  disabled value="<? echo $tot_current_acceptance_value; ?>" /></th>
                    <th ></th>
                    <th ><input type="text" id="tot_cumula_acceptance_value" class="text_boxes_numeric" style="width:125px;"  disabled value="<? echo $tot_cumu_acceptance_value; ?>" /></th>
                    <th ><input type="text" id="tot_cumula_balance_value" class="text_boxes_numeric" style="width:125px;"  disabled value="<? echo $tot_cumu_avalance_value; ?>" /></th>
               </tfoot>
			</table>
		</div>
	</fieldset>
	<?
	exit();
}


if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$cbo_payterm_id=str_replace("'","",$cbo_payterm_id);
	$hid_maturity_from=str_replace("'","",$hid_maturity_from);
	if($hid_maturity_from==1) $payment_date=str_replace("'","",$txt_bank_acceptance_date);
	else if($hid_maturity_from==2) $payment_date=str_replace("'","",$txt_shipment_date);
	//else if($hid_maturity_from==3) $payment_date=str_replace("'","",$nagotiate_date);
	else if($hid_maturity_from==3) $payment_date=str_replace("'","",$txt_invoice_date);
	else if($hid_maturity_from==4) $payment_date=str_replace("'","",$bill_date);

	if ($operation==0)  // Insert Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		//if  ( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}	
		$id=return_next_id( "id", "com_import_invoice_mst", 1 ) ;
		$field_array="id,btb_lc_id,is_lc,invoice_no,invoice_date,document_value,shipment_date,company_acc_date,bank_acc_date,bank_ref,acceptance_time,retire_source,remarks,bill_no,bill_date,shipment_mode,document_status,copy_doc_receive_date,original_doc_receive_date,doc_to_cnf,feeder_vessel,mother_vessel,eta_date,ic_receive_date,shipping_bill_no,inco_term,inco_term_place,port_of_loading,port_of_discharge,bill_of_entry_no,psi_reference_no,maturity_date,container_no,pkg_quantity,inserted_by,insert_date";
		$data_array ="(".$id.",".$btb_lc_id.",1,".$txt_invoice_number.",".$txt_invoice_date.",".$txt_document_value.",".$txt_shipment_date.",".$txt_company_acc_date.",".$txt_bank_acceptance_date.",".$txt_bank_ref.",".$cbo_acceptance_time.",".$cbo_retire_source.",".$txt_remarks.",".$bill_no.",".$bill_date.",".$cbo_shipment_mode.",".$cbo_document_status.",".$copy_doc_receive_date.",".$original_doc_receive_date.",".$doc_to_cnf.",".$feeder_vessel.",".$mother_vessel.",".$eta_date.",".$ic_receive_date.",".$shipping_bill_no.",".$cbo_inco_term.",".$inco_term_place.",".$port_of_loading.",".$port_of_discharge.",".$bill_of_entry_no.",".$psi_reference_no.",".$maturity_date.",".$container_no.",".$pkg_quantity.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		if($cbo_payterm_id==1)
		{
			if($payment_date!="")
			{
				if($db_type==2) $payment_date=change_date_format($payment_date,'','',-1);
				else if($db_type==2) $payment_date=change_date_format($payment_date,'yyyy-mm-dd');
				$conversation_rate=return_field_value("conversion_rate","currency_conversion_rate","con_date='".$payment_date."'","conversion_rate");
			}
			if($conversation_rate=="")
			{
				$conversation_rate=return_field_value("max(conversion_rate) as conversion_rate","currency_conversion_rate","con_date<'".$payment_date."'","conversion_rate");
			}
			if($conversation_rate=="") $conversation_rate=0;
			$pay_id=return_next_id( "id", "com_import_payment", 1 ) ;
			$domistic_currency=((str_replace("'","",$tot_current_acceptance_value)*1)*$conversation_rate);
			$field_array_payment="id,invoice_id,lc_id,payment_date,payment_head,adj_source,conversion_rate,accepted_ammount,domistic_currency,inserted_by,insert_date";
			$data_array_payment="(".$pay_id.",".$id.",".$btb_lc_id.",'".$payment_date."',40,".$cbo_retire_source.",'".$conversation_rate."',".$tot_current_acceptance_value.",'".$domistic_currency."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
			
		$id_dtls=return_next_id( "id", "com_import_invoice_dtls", 1 ) ;
		$field_array1="id,import_invoice_id,btb_lc_id,is_lc,pi_id,current_acceptance_value,inserted_by,insert_date";
		for ($i=1;$i<=$total_row;$i++)
		{
			$pi_id="pi_id_".$i;
			$current_acceptance_value="current_acceptance_value_".$i;
			if ($i!=1) $data_array1 .=",";
			$data_array1 .="(".$id_dtls.",".$id.",".$btb_lc_id.",1,".$$pi_id.",".$$current_acceptance_value.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_dtls=$id_dtls+1;
		}
		// when pay term at site or case in advance then pay table insert start
		
		/*$pay_id=return_next_id( "id", "com_import_payment", 1 ) ;
		$field_array_payment="id,invoice_id,lc_id,payment_date,payment_head,adj_source,adj_source_ref,conversion_rate,accepted_ammount,domistic_currency,remarks,inserted_by,insert_date";
		$data_array_payment="(".$pay_id.",".$id.",".$btb_lc_id.",".$txt_bank_acceptance_date.",40,".$cbo_retire_source.",".$adj_source_ref.",".$import_payment_conver_rate.",".$import_payment_accepted_ammount.",".$import_payment_dom_currency.",".$txt_remarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		$rID=sql_insert("com_import_payment",$field_array_payment,$data_array_payment,1);*/
		
		// pay term at site or case in advance then pay table insert end
		$PayID=true;
		$rID=sql_insert("com_import_invoice_mst",$field_array,$data_array,0);
		$rID2=sql_insert("com_import_invoice_dtls",$field_array1,$data_array1,1);
		if($cbo_payterm_id==1)
		{
			$PayID=sql_insert("com_import_payment",$field_array_payment,$data_array_payment,1);
		}
		//check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID && $rID2 && $PayID)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'","",$btb_lc_id)."**".$id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$btb_lc_id)."**".$id;
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2 && $PayID)
			{
				oci_commit($con);  
				echo "0**".str_replace("'","",$btb_lc_id)."**".$id;
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'","",$btb_lc_id)."**".$id;
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)   // Update Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		if  ( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**1"; die;}	
		$field_array_up="btb_lc_id*is_lc*invoice_no*invoice_date*document_value*shipment_date*company_acc_date*bank_acc_date*bank_ref*acceptance_time*retire_source*remarks*bill_no*bill_date*shipment_mode*document_status*copy_doc_receive_date*original_doc_receive_date*doc_to_cnf*feeder_vessel*mother_vessel*eta_date*ic_receive_date*shipping_bill_no*inco_term*inco_term_place*port_of_loading*port_of_discharge*bill_of_entry_no*psi_reference_no*maturity_date*container_no*pkg_quantity*updated_by*update_date";
		$data_array_up ="".$btb_lc_id."*1*".$txt_invoice_number."*".$txt_invoice_date."*".$txt_document_value."*".$txt_shipment_date."*".$txt_company_acc_date."*".$txt_bank_acceptance_date."*".$txt_bank_ref."*".$cbo_acceptance_time."*".$cbo_retire_source."*".$txt_remarks."*".$bill_no."*".$bill_date."*".$cbo_shipment_mode."*".$cbo_document_status."*".$copy_doc_receive_date."*".$original_doc_receive_date."*".$doc_to_cnf."*".$feeder_vessel."*".$mother_vessel."*".$eta_date."*".$ic_receive_date."*".$shipping_bill_no."*".$cbo_inco_term."*".$inco_term_place."*".$port_of_loading."*".$port_of_discharge."*".$bill_of_entry_no."*".$psi_reference_no."*".$maturity_date."*".$container_no."*".$pkg_quantity."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		if($cbo_payterm_id==1)
		{
			if($payment_date!="")
			{
				if($db_type==2) $payment_date=change_date_format($payment_date,'','',-1);
				else if($db_type==2) $payment_date=change_date_format($payment_date,'yyyy-mm-dd');
				$conversation_rate=return_field_value("conversion_rate","currency_conversion_rate","con_date='".$payment_date."'","conversion_rate");
			}
			if($conversation_rate=="")
			{
				$conversation_rate=return_field_value("max(conversion_rate) as conversion_rate","currency_conversion_rate","con_date<'".$payment_date."'","conversion_rate");
			}
			if($conversation_rate=="") $conversation_rate=0;
			$domistic_currency=((str_replace("'","",$tot_current_acceptance_value)*1)*$conversation_rate);
			$pay_id=return_field_value("id"," com_import_payment","invoice_id=$invoice_id and lc_id=$btb_lc_id","id");
			if($pay_id>0)
			{
			$field_array_payment="invoice_id*lc_id*payment_date*payment_head*adj_source*conversion_rate*accepted_ammount*domistic_currency*updated_by*update_date";
			$data_array_payment="".$invoice_id."*".$btb_lc_id."*".$payment_date."*40*".$cbo_retire_source."*'".$conversation_rate."'*".$tot_current_acceptance_value."*'".$domistic_currency."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			}
		}
		
		$field_array_up1="import_invoice_id*btb_lc_id*is_lc*pi_id*current_acceptance_value*updated_by*update_date";
		$field_array1="id,import_invoice_id,btb_lc_id,is_lc,pi_id,current_acceptance_value,inserted_by,insert_date";
		$id_dtls=return_next_id( "id", "com_import_invoice_dtls", 1 ) ;
		
		for ($i=1;$i<=$total_row;$i++)
		{
			$pi_id="pi_id_".$i;
			$current_acceptance_value="current_acceptance_value_".$i;
			$invoice_dtls_id="invoice_dtls_id_".$i;
			if(str_replace("'",'',$$invoice_dtls_id)!="")
			{
				$id_arr[]=str_replace("'",'',$$invoice_dtls_id);
				$data_array_up1[str_replace("'",'',$$invoice_dtls_id)] =explode("*",("".$invoice_id."*".$btb_lc_id."*1*".$$pi_id."*".$$current_acceptance_value."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
			}
			
			if(str_replace("'",'',$$invoice_dtls_id)=="")
			{
				if ($data_array1!="") $data_array1 .=",";
				$data_array1.="(".$id_dtls.",".$invoice_id.",".$btb_lc_id.",1,".$$pi_id.",".$$current_acceptance_value.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_dtls=$id_dtls+1;
			}
		}
		
		$rID2=execute_query(bulk_update_sql_statement( "com_import_invoice_dtls", "id", $field_array_up1, $data_array_up1, $id_arr ));
		$rID3=$PayID=true;
		if($data_array1!="")
		{
			$rID3=sql_insert("com_import_invoice_dtls",$field_array1,$data_array1,0);
		}
		$rID=sql_update("com_import_invoice_mst",$field_array_up,$data_array_up,"id","".$invoice_id."",1);
		
		if($cbo_payterm_id==1 || $cbo_payterm_id==3)
		{
			if($pay_id>0)
			{
				$PayID=sql_update("com_import_payment",$field_array_payment,$data_array_payment,"id","".$pay_id."",1);
			}
		}
		
		check_table_status( $_SESSION['menu_id'],0);
		
		if($db_type==0)
		{
			if($rID  && $rID2  && $rID3)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID  && $rID2  && $rID3)
			{
				oci_commit($con);  
				echo "1**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==2)   // Delete Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}

		$field_array="updated_by*update_date*status_active*is_deleted";
		$data_array="".$user_id."*'".$pc_date_time."'*'0'*'1'";
		$rID=sql_delete("com_import_invoice_mst",$field_array,$data_array,"id","".$invoice_id."",0);
		$rID2=sql_delete("com_import_invoice_dtls",$field_array,$data_array,"import_invoice_id","".$invoice_id."",1);

		if($db_type==0)
		{
			if($rID && $rID2)
			{
				mysql_query("COMMIT");  
				echo "2**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2)
			{
				oci_commit($con);
				echo "2**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
			else
			{
				oci_rollback($con); 
				echo "10**".str_replace("'","",$btb_lc_id)."**".str_replace("'","",$invoice_id);
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="cumulative_details_popup")
{
	echo load_html_head_contents("Cumulative Datails List", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	
</head>

<body>
    <div align="center" style="width:560px;">
        <fieldset style="width:100%;">
        <legend>Cumulative Details</legend>           
            <table cellpadding="0" cellspacing="0" width="500" class="rpt_table">
                <thead>
                    <th>PI Number</th>
                    <th>Invoice Number</th>
                    <th>Invoice Date</th>
                    <th>Invoice Value</th>
                </thead>
                <tbody>
                    <?
                    $pi_number_library=return_library_array( "select id, pi_number from com_pi_master_details", "id", "pi_number" );
                    $total=0;
                    $sql="select a.invoice_no,a.invoice_date,b.pi_id,b.current_acceptance_value from com_import_invoice_mst a,com_import_invoice_dtls b where a.id=b.import_invoice_id and pi_id=$pi_id";
                    $data_array=sql_select($sql);
                    foreach($data_array as $row)
                    {
                        //$pi_number=return_field_value("pi_number","com_pi_master_details","id=".$row[csf("pi_id")]);
                        $pi_number=$pi_number_library[$row[csf("pi_id")]];
                    ?>
                        <tr>
                            <td><? echo $pi_number; ?></td>
                            <td><? echo $row[csf("invoice_no")]; ?></td>
                            <td><? echo $row[csf("invoice_date")]; ?></td>
                            <td align="right"><? echo $row[csf("current_acceptance_value")];$total+= $row[csf("current_acceptance_value")]; ?></td>
                        </tr>
                    <?
                    }
                    ?>
                </tbody>
                <tfoot>
                    <th></th>
                    <th></th>
                    <th>Total:</th>
                    <th><? echo $total;?></th>
                </tfoot>
            </table>
        </fieldset>
    </div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if ($action=="import_document_acceptance_letter")
{
	//echo $data; die;
	$data=explode("**",$data);
	//Sales Contact Lien-------------
	if($data[0]==1)
	{
		$data_array=sql_select("select a.btb_lc_id, a.invoice_no, a.invoice_date, a.document_value, a.bank_acc_date, a.bank_ref, a.bill_no, a.bill_date, b.lc_number, b.issuing_bank_id, b.lc_value, b.lc_date, b.supplier_id, b.item_category_id from com_import_invoice_mst a, com_btb_lc_master_details b where a.id='$data[1]' and b.id=a.btb_lc_id");
		foreach ($data_array as $row)
		{ 
			$bank_ref			= $row[csf("bank_ref")];
			$document_value		= $row[csf("document_value")];	
			$invoice_no			= $row[csf("invoice_no")];
			$invoice_date		= $row[csf("invoice_date")];
			$lc_id				= $row[csf("btb_lc_id")];
			$bl_cargo_no		= $row[csf("bill_no")];
			$issuing_bank_id	= $row[csf("issuing_bank_id")];
			$supplier_id		= $row[csf("supplier_id")];
			$lc_number			= $row[csf("lc_number")];
			$lc_date			= $row[csf("lc_date")];
			$item_category_id	= $row[csf("item_category_id")];
			($row[csf('bank_acc_date')] == '0000-00-00' || $row[csf('bank_acc_date')] == '') ? $bank_acc_date='' : $bank_acc_date=change_date_format($row[csf('bank_acc_date')]);				
		}
		
		/*$data_array=sql_select("select id, btb_lc_id, invoice_no, invoice_date, document_value, bank_acc_date, bank_ref, bill_no, bill_date from com_import_invoice_mst where id='$data[1]'"); 
		foreach ($data_array as $row)
		{ 
			$bank_ref		= $row[csf("bank_ref")];
			$document_value	= $row[csf("document_value")];	
			$invoice_no		= $row[csf("invoice_no")];
			$invoice_date	= $row[csf("invoice_date")];
			$lc_id			= $row[csf("btb_lc_id")];
			$bl_cargo_no	= $row[csf("bill_no")];
			($row[csf('bank_acc_date')] == '0000-00-00' || $row[csf('bank_acc_date')] == '') ? $bank_acc_date='' : $bank_acc_date=change_date_format($row[csf('bank_acc_date')]);				
		}
		
		$data_array2=sql_select("select lc_number, issuing_bank_id, lc_value, lc_date, supplier_id, item_category_id from com_btb_lc_master_details where id='$lc_id'");
		foreach ($data_array2 as $row2)
		{ 
			$issuing_bank_id	= $row2[csf("issuing_bank_id")];
			$supplier_id		= $row2[csf("supplier_id")];
			$lc_number			= $row2[csf("lc_number")];
			$lc_date			= $row2[csf("lc_date")];
			$item_category_id	= $row2[csf("item_category_id")];
		}*/

		//bank information retriving here
		$data_array1=sql_select("select id, bank_name, branch_name, contact_person, address from lib_bank where id='$issuing_bank_id'");
		foreach ($data_array1 as $row1)
		{ 
			$bank_name		= $row1[csf("bank_name")];
			$branch_name	= $row1[csf("branch_name")];
			$contact_person	= $row1[csf("contact_person")];
			$address		= $row1[csf("address")];
		}
	}
	
	//letter body is retriving here
	$data_array2=sql_select("select letter_body from dynamic_letter where letter_type='$data[0]'");
	foreach ($data_array2 as $row2)
	{ 
		$letter_body = $row2[csf("letter_body")];
	}
	
	$raw_data=str_replace("BANKREF",$bank_ref,$letter_body);
	$raw_data=str_replace("BANKACCDATE",date('F d, Y', strtotime($lc_date)),$raw_data);
	$raw_data=str_replace("CONTACTPERSON",$contact_person,$raw_data);
	$raw_data=str_replace("BANKNAME",$bank_name,$raw_data);
	$raw_data=str_replace("BRANCHNAME",$branch_name,$raw_data);
	$raw_data=str_replace("ADDRESS",$address,$raw_data);
	$raw_data=str_replace("DOCUMENTVALUE",$document_value,$raw_data);
	$raw_data=str_replace("SUPPLIER",$supplier_lib[$supplier_id],$raw_data);
	$raw_data=str_replace("LCNUMBER",$lc_number,$raw_data);
	$raw_data=str_replace("LDDATE",date('d.m.Y', strtotime($lc_date)),$raw_data);
	$raw_data=str_replace("INVOICENUMBER",$invoice_no,$raw_data);
	$raw_data=str_replace("INVOICEDATE",date('d.m.Y', strtotime($invoice_date)),$raw_data);
	$raw_data=str_replace("BLCARGONO",$bl_cargo_no,$raw_data);
	$raw_data=str_replace("ITEMCATEGORY",$item_category[$item_category_id],$raw_data);
	echo $raw_data;
	exit();
}
?>


 