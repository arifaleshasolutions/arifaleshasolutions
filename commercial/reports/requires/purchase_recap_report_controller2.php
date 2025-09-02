<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$user_id=$_SESSION['logic_erp']['user_id'];




if($action=="report_generate")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	 
	$company_arr=return_library_array( "select id, company_short_name from lib_company",'id','company_short_name');
	$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$bank_arr=return_library_array( "select id, bank_name from lib_bank",'id','bank_name');
	
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_item_category_id=str_replace("'","",$cbo_item_category_id);
	$txt_req_no=str_replace("'","",$txt_req_no);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	if($db_type==0)
	{
		$txt_date_from=change_date_format($txt_date_from,'YYYY-MM-DD');
		$txt_date_to=change_date_format($txt_date_to,'YYYY-MM-DD');
	}
	else if($db_type==2)
	{
		$txt_date_from=change_date_format($txt_date_from,'','',-1);
		$txt_date_to=change_date_format($txt_date_to,'','',-1);
	}
	
	$sql_cond="";
	if($cbo_company_name>0) $sql_cond.=" and a.company_id='$cbo_company_name' ";
	if($cbo_item_category_id>0) $sql_cond.=" and a.item_category_id='$cbo_item_category_id' ";
	if($txt_req_no!="") $sql_cond.=" and a.requ_no like '%$txt_req_no%' ";
	if($txt_date_from!="" && $txt_date_to!="") $sql_cond.=" and a.requisition_date between  '$txt_date_from' and '$txt_date_to'";
	
	$prod_sql=sql_select("select id as prod_id, item_group_id, sub_group_code, sub_group_name, item_code, item_description, product_name_details, unit_of_measure from product_details_master where status_active=1 and is_deleted=0 and company_id=$cbo_company_name and item_category_id in($cbo_item_category_id)");
	$prod_data_array=array();
	foreach($prod_sql as $row)
	{
		$prod_data_array[$row[csf("prod_id")]]["prod_id"]=$row[csf("prod_id")];
		$prod_data_array[$row[csf("prod_id")]]["item_group_id"]=$row[csf("item_group_id")];
		$prod_data_array[$row[csf("prod_id")]]["sub_group_code"]=$row[csf("sub_group_code")];
		$prod_data_array[$row[csf("prod_id")]]["sub_group_name"]=$row[csf("sub_group_name")];
		$prod_data_array[$row[csf("prod_id")]]["item_code"]=$row[csf("item_code")];
		$prod_data_array[$row[csf("prod_id")]]["item_description"]=$row[csf("item_description")];
		$prod_data_array[$row[csf("prod_id")]]["product_name_details"]=$row[csf("product_name_details")];
		$prod_data_array[$row[csf("prod_id")]]["unit_of_measure"]=$row[csf("unit_of_measure")];
	}
	$req_sql=sql_select("select a.id as req_id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date, a.item_category_id, b.id as req_dtsl_id, b.product_id as prod_id, b.required_for, b.quantity, b.rate, b.amount from inv_purchase_requisition_mst a, inv_purchase_requisition_dtls b where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $sql_cond");
	$req_data_array=$req_dtls_id_arr=array();
	foreach($req_sql as $row)
	{
		$req_dtls_id_arr[$row[csf("req_dtsl_id")]]=$row[csf("req_dtsl_id")];
		$req_data_array[$row[csf("req_dtsl_id")]]["req_id"]=$row[csf("req_id")];
		$req_data_array[$row[csf("req_dtsl_id")]]["requ_no"]=$row[csf("requ_no")];
		$req_data_array[$row[csf("req_dtsl_id")]]["requ_prefix_num"]=$row[csf("requ_prefix_num")];
		$req_data_array[$row[csf("req_dtsl_id")]]["requisition_date"]=$row[csf("requisition_date")];
		$req_data_array[$row[csf("req_dtsl_id")]]["store_name"]=$row[csf("store_name")];
		$req_data_array[$row[csf("req_dtsl_id")]]["pay_mode"]=$row[csf("pay_mode")];
		$req_data_array[$row[csf("req_dtsl_id")]]["cbo_currency"]=$row[csf("cbo_currency")];
		$req_data_array[$row[csf("req_dtsl_id")]]["delivery_date"]=$row[csf("delivery_date")];
		$req_data_array[$row[csf("req_dtsl_id")]]["item_category_id"]=$row[csf("item_category_id")];
		$req_data_array[$row[csf("req_dtsl_id")]]["prod_id"]=$row[csf("prod_id")];
		$req_data_array[$row[csf("req_dtsl_id")]]["required_for"]=$row[csf("required_for")];
		$req_data_array[$row[csf("req_dtsl_id")]]["quantity"]=$row[csf("quantity")];
		$req_data_array[$row[csf("req_dtsl_id")]]["rate"]=$row[csf("rate")];
		$req_data_array[$row[csf("req_dtsl_id")]]["amount"]=$row[csf("amount")];
	}
	
	//var_dump($req_dtls_id_arr);die;
	if(!empty($req_dtls_id_arr))
	{
		$sql_wo=sql_select("select a.id as wo_mst_id, a.wo_number, a.wo_number_prefix_num, a.wo_date, a.supplier_id, b.id as wo_dtls_id, b.requisition_dtls_id, b.item_id as prod_id, b.supplier_order_quantity, b.rate, b.amount from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_name=$cbo_company_name and a.item_category in($cbo_item_category_id) and b.requisition_dtls_id in(".implode(",",$req_dtls_id_arr).")");
		$wo_data_array=array();
		foreach($sql_wo as $row)
		{
			$wo_data_array[$row[csf("requisition_dtls_id")]]["wo_mst_id"].=$row[csf("wo_mst_id")].",";
			$wo_data_array[$row[csf("requisition_dtls_id")]]["wo_number"].=$row[csf("wo_number")].",";
			$wo_data_array[$row[csf("requisition_dtls_id")]]["wo_number_prefix_num"].=$row[csf("wo_number_prefix_num")].",";
			$wo_data_array[$row[csf("requisition_dtls_id")]]["wo_date"]=$row[csf("wo_date")];
			$wo_data_array[$row[csf("requisition_dtls_id")]]["wo_dtls_id"].=$row[csf("wo_dtls_id")].",";
			$wo_data_array[$row[csf("requisition_dtls_id")]]["supplier_id"]=$row[csf("supplier_id")];
			$wo_data_array[$row[csf("requisition_dtls_id")]]["prod_id"].=$row[csf("prod_id")].",";
			$wo_data_array[$row[csf("requisition_dtls_id")]]["supplier_order_quantity"]+=$row[csf("supplier_order_quantity")];
			$wo_data_array[$row[csf("requisition_dtls_id")]]["amount"]+=$row[csf("amount")];
		}
	
		$sql_pi=sql_select("select a.id as pi_id, a.pi_number, a.pi_date, a.last_shipment_date, a.supplier_id, a.item_category_id, a.currency_id, a.intendor_name, b.id as pi_dtls_id, b.item_prod_id as prod_id, b.uom, b.quantity, b.amount, c.id as wo_dtls_id, c.requisition_dtls_id from com_pi_master_details a, com_pi_item_details b, wo_non_order_info_dtls c where a.id=b.pi_id and b.work_order_dtls_id=c.id and a.item_category_id in($cbo_item_category_id) and c.requisition_dtls_id in(".implode(",",$req_dtls_id_arr).")");
		$pi_data_arr=$pi_id_arr=array();
		foreach($sql_pi as $row)
		{
			$pi_id_arr[$row[csf("pi_id")]]=$row[csf("pi_id")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["requisition_dtls_id"]=$row[csf("requisition_dtls_id")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["pi_id"].=$row[csf("pi_id")].",";
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["pi_number"].=$row[csf("pi_number")].",";
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["pi_date"]=$row[csf("pi_date")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["last_shipment_date"]=$row[csf("last_shipment_date")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["supplier_id"]=$row[csf("supplier_id")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["item_category_id"]=$row[csf("item_category_id")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["currency_id"]=$row[csf("currency_id")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["intendor_name"]=$row[csf("intendor_name")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["pi_dtls_id"].=$row[csf("pi_dtls_id")].",";
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["prod_id"].=$row[csf("prod_id")].",";
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["uom"]=$row[csf("uom")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["quantity"]+=$row[csf("quantity")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["amount"]+=$row[csf("amount")];
			$pi_data_arr[$row[csf("requisition_dtls_id")]]["wo_dtls_id"].=$row[csf("wo_dtls_id")].",";
		} 
	}
	
	if(!empty($pi_id_arr))
	{
		$sql_btb=sql_select("select a.id as lc_id, a.lc_number, a.lc_date, a.payterm_id, a.tenor, a.lc_value, a.last_shipment_date, a.lc_expiry_date, b.pi_id from com_btb_lc_master_details a, com_btb_lc_pi b where a.id=b.com_btb_lc_master_details_id and a.status_active=1 and a.is_deleted=0 and b.pi_id in (".implode(",",$pi_id_arr).")");
		$btb_data_array=array();
		foreach($sql_btb as $row)
		{
			$btb_data_array[$row[csf("pi_id")]]["pi_id"]=$row[csf("pi_id")];
			$btb_data_array[$row[csf("pi_id")]]["lc_id"]=$row[csf("lc_id")];
			$btb_data_array[$row[csf("pi_id")]]["lc_number"]=$row[csf("lc_number")];
			$btb_data_array[$row[csf("pi_id")]]["lc_date"]=$row[csf("lc_date")];
			$btb_data_array[$row[csf("pi_id")]]["payterm_id"]=$row[csf("payterm_id")];
			$btb_data_array[$row[csf("pi_id")]]["tenor"]=$row[csf("tenor")];
			$btb_data_array[$row[csf("pi_id")]]["lc_value"]=$row[csf("lc_value")];
			$btb_data_array[$row[csf("pi_id")]]["last_shipment_date"]=$row[csf("last_shipment_date")];
			$btb_data_array[$row[csf("pi_id")]]["lc_expiry_date"]=$row[csf("lc_expiry_date")];
		}
		
		if($db_type==0)
		{
			$sql_invoice_pay=sql_select("select group_concat(a.pi_id) as pi_id, b.id as invoice_id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.id as accept_id, c.accepted_ammount 
			from com_btb_lc_pi a, com_import_invoice_mst b,  com_import_payment c 
			where a.com_btb_lc_master_details_id=b.btb_lc_id and b.id=c.invoice_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.pi_id in (".implode(",",$pi_id_arr).") 
			group by b.id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.id, c.accepted_ammount");
		}
		else if($db_type==2)
		{
			//LISTAGG(CAST(doc_submission_mst_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY doc_submission_mst_id) as id
			$sql_invoice_pay=sql_select("select LISTAGG(CAST(a.pi_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY pi_id) as pi_id, b.id as invoice_id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.id as accept_id, c.accepted_ammount 
		from com_btb_lc_pi a, com_import_invoice_mst b,  com_import_payment c 
		where a.com_btb_lc_master_details_id=b.btb_lc_id and b.id=c.invoice_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.pi_id in (".implode(",",$pi_id_arr).") 
		group by b.id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.id, c.accepted_ammount");
		}
		
		$inv_pay_data_array=array();
		$temp_inv_array=$temp_accept_id=array();
		foreach($sql_invoice_pay as $row)
		{
			$all_pi_id=array_unique(explode(",",$row[csf("pi_id")]));
			foreach($all_pi_id as $pi_id)
			{
				$inv_pay_data_array[$pi_id]["pi_id"]=$pi_id;
				$inv_pay_data_array[$pi_id]["invoice_id"].=$row[csf("invoice_id")].",";
				$inv_pay_data_array[$pi_id]["invoice_no"].=$row[csf("invoice_no")].",";
				$inv_pay_data_array[$pi_id]["document_value"]+=$row[csf("document_value")];
				$inv_pay_data_array[$pi_id]["invoice_date"]=$row[csf("invoice_date")];
				$inv_pay_data_array[$pi_id]["inco_term"]=$row[csf("inco_term")];
				$inv_pay_data_array[$pi_id]["inco_term_place"]=$row[csf("inco_term_place")];
				$inv_pay_data_array[$pi_id]["bill_no"]=$row[csf("bill_no")];
				$inv_pay_data_array[$pi_id]["bill_date"]=$row[csf("bill_date")];
				$inv_pay_data_array[$pi_id]["mother_vessel"]=$row[csf("mother_vessel")];
				$inv_pay_data_array[$pi_id]["feeder_vessel"]=$row[csf("feeder_vessel")];
				$inv_pay_data_array[$pi_id]["container_no"]=$row[csf("container_no")];
				$inv_pay_data_array[$pi_id]["doc_to_cnf"]=$row[csf("doc_to_cnf")];
				$inv_pay_data_array[$pi_id]["bill_of_entry_no"]=$row[csf("bill_of_entry_no")];
				$inv_pay_data_array[$pi_id]["maturity_date"]=$row[csf("maturity_date")];
				$inv_pay_data_array[$pi_id]["payment_date"]=$row[csf("payment_date")];
				
				if($temp_inv_array[$row[csf("invoice_id")]]=="")
				{
					$temp_inv_array[$row[csf("invoice_id")]]=$row[csf("invoice_id")];
					$inv_pay_data_array[$pi_id]["pkg_quantity"]+=$row[csf("pkg_quantity")];
					
				}
				if($temp_accept_id[$row[csf("accept_id")]]=="")
				{
					$temp_accept_id[$row[csf("accept_id")]]=$row[csf("accept_id")];
					$inv_pay_data_array[$pi_id]["accepted_ammount"]+=$row[csf("accepted_ammount")];
					
				}
			}
			
		}
		
		
	}
	
	
	
	/*echo "select LISTAGG(CAST(a.pi_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY pi_id) as pi_id, b.id as invoice_id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.accepted_ammount 
	from com_btb_lc_pi a, com_import_invoice_mst b,  com_import_payment c 
	where a.com_btb_lc_master_details_id=b.btb_lc_id and b.id=c.invoice_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.pi_id in (".implode(",",$pi_id_arr).") 
	group by b.id, b.invoice_no, b.document_value, b.invoice_date, b.inco_term, b.inco_term_place, b.bill_no, b.bill_date, b.mother_vessel, b.feeder_vessel, b.container_no, b.pkg_quantity, b.doc_to_cnf, b.bill_of_entry_no, b.maturity_date, c.payment_date, c.accepted_ammount";*/
	
	
	$sql_receive=sql_select("select a.receive_basis, a.booking_id, b.prod_id, sum(b.order_qnty) as rcv_qnty, sum(b.order_amount) as rcv_amt from inv_receive_master a, inv_transaction b where a.id= b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id=$cbo_company_name and a.receive_basis in(1,2,7) and b.transaction_type in(1) and b.item_category  in($cbo_item_category_id) group by a.receive_basis, a.booking_id, b.prod_id");
	$recv_data_array=array();
	foreach($sql_receive as $row)
	{
		$recv_data_array[$row[csf("receive_basis")]][$row[csf("booking_id")]][$row[csf("prod_id")]]["rcv_qnty"]=$row[csf("rcv_qnty")];
		$recv_data_array[$row[csf("receive_basis")]][$row[csf("booking_id")]][$row[csf("prod_id")]]["rcv_amt"]=$row[csf("rcv_amt")];
	}
	
	$wo_qty_arr=sql_select("select b.requisition_dtls_id, b.item_id as prod_id, sum(b.supplier_order_quantity) as qty from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.company_name=$cbo_company_name and a.item_category in ($cbo_item_category_id) and a.wo_basis_id=1 and a.pay_mode<>2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and  b.requisition_dtls_id>0 
	group by b.requisition_dtls_id,b.item_id");
	$wo_pipe_array=array();
	foreach($wo_qty_arr as $row)
	{
		$wo_pipe_array[$row[csf("requisition_dtls_id")]][$row[csf("prod_id")]]=$row[csf("qty")];
	}
	$pi_qty_arr=sql_select("select c.requisition_dtls_id, b.item_prod_id as prod_id, sum(b.quantity) as qty from com_pi_master_details a, com_pi_item_details b, wo_non_order_info_dtls c where a.id=b.pi_id and b.work_order_dtls_id=c.id and a.importer_id=$cbo_company_name and a.item_category_id in ($cbo_item_category_id) and a.pi_basis_id=1 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by c.requisition_dtls_id,b.item_prod_id"); 
	$pi_pipe_array=array();
	foreach($pi_qty_arr as $row)
	{
		$pi_pipe_array[$row[csf("requisition_dtls_id")]][$row[csf("prod_id")]]=$row[csf("qty")];
	}
	$item_group_array = return_library_array("select id,item_name from  lib_item_group ","id","item_name");
	$store_array = return_library_array("select id,store_name from  lib_store_location ","id","store_name");
	$suplier_array = return_library_array("select id,supplier_name from  lib_supplier ","id","supplier_name");
	$indentor_name_array = return_library_array("select a.id,a.supplier_name from lib_supplier a,lib_supplier_party_type b where a.id = b.supplier_id and b.party_type = 40","id","supplier_name");
	ob_start();
	?>
    <div style="width:5660px; margin-left:10px">
        <fieldset style="width:100%;">	 
            <table width="5500" cellpadding="0" cellspacing="0" id="caption">
                <tr>
                	<td align="center" width="100%" colspan="20" class="form_caption" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
                </tr> 
                <tr>  
                	<td align="center" width="100%" colspan="20" class="form_caption" style="font-size:16px"><strong><? echo $report_title; ?></strong></td>
                </tr>  
            </table>
        	<br />
            <table width="5660" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all">
                <thead>
                    <tr>
                        <th colspan="13" >Requisiton Details</th>
                        <th colspan="12" >Work Order Details</th>
                        <th colspan="10" >PI Details</th>
                        <th colspan="7">L/C Details</th>
                        <th colspan="13">Invoice Details</th>
                        <th colspan="4">Payment Details</th>
                        <th colspan="4">Store details</th>
                    </tr>
                    <tr>
                        <!--1210 requisition details-->    
                        <th width="30">SL</th>
                        <th width="50">Req. No</th>
                        <th width="70">Req. Date</th>
                        <th width="150">Store Name</th>
                        <th width="70">Delivery Date</th>
                        <th width="100">Item Category</th>
                        <th width="100">Item Group</th> 
                        <th width="100">Item Sub. Group</th>
                        <th width="80">Item Code</th>
                        <th width="150">Item Description</th>
                        <th width="100">Required For</th>
                        <th width="70"> UOM</th>
                        <th width="100">Req. Quantity </th>
                        
                        <!--1110 wo details-->
                        <th width="50">WO No</th>
                        <th width="100">Item Category</th>
                        <th width="100">Item Group</th>
                        <th width="100">Item Sub. Group</th>
                        <th width="80">Item Code</th>
                        <th width="150">Item Description</th>
                        <th width="80">WO Qnty</th>
                        <th width="80">Wo Rate</th>
                        <th width="80">WO Amount</th>
                        <th width="70">WO Date</th>
                        <th width="80">WO Balance</th>
                        <th width="150">Supplier</th>
                        
                        <!--840 pi details-->
                        <th width="130">PI No</th>
                        <th width="70">PI Date</th>
                        <th width="150">Supplier</th>
                        <th width="100">Item Category</th>
                        <th width="70">UOM</th>
                        <th width="80">PI Quantity</th>
                        <th width="80">Unit Price</th>
                        <th width="80">PI Value</th>
                        <th width="70">Currency</th>
                        <th width="100">Indentor Name</th>
                        
                        <!--550 lc details-->
                        <th width="70">LC Date</th>
                        <th width="120">LC No</th>
                        <th width="80">Pay Term</th>
                        <th width="50">Tenor</th>
                        <th width="80">LC Amount</th>
                        <th width="70">Shipment Date</th>
                        <th width="80">Expiry Date</th>
                        
                        <!--1100 Invoice details-->
                        <th width="150">Invoice No</th>
                        <th width="70">Invoice Date</th>
                        <th width="80">Inco Term</th>
                        <th width="100">Inco Term Place</th>
                        <th width="80">B/L No</th>
                        <th width="70">BL Date</th>
                        <th width="100">Mother Vassel</th>
                        <th width="100">Feedar Vassel</th>
                        <th width="100">Continer No</th>
                        <th width="80">Pkg Qty</th>
                        <th width="100">Doc Send to CNF</th>
                        <th width="70">NN Doc Received Date</th>
                        <th width="80">Bill Of Entry No</th>
                        
                        <!--290 Payment details-->
                        <th width="70">Maturity Date</th>
                        <th width="70">Maturity Month</th>
                        <th width="70">Payment Date</th>
                        <th width="80">Paid Amount</th>
                        
                        <!--340 MRR details-->
                        <th width="80">MRR Qnty</th>
                        <th width="80">MRR Value</th>
                        <th width="80">Short Value</th>
                        <th >Pipeline</th>
                    </tr>
                </thead>
            </table>
            <div style="width:5660px; max-height:300px; overflow-y:scroll" id="scroll_body">
            <table width="5640" class="rpt_table" cellspacing="0" cellpadding="0" border="1" rules="all" id="table_body">
            	<tbody>
                <?
				$i=1;
				$btb_tem_lc_array=$inv_temp_array=array();
				foreach($req_data_array as $req_dtls_id=>$row)
				{
					$wo_no=$wo_supplier="";$wo_qnty=$wo_rate=$wo_amount=$wo_balance=0;
					$pi_no=$pi_date=$pi_suplier=$pi_indore_name=$pi_id_all=$rcv_qnty=$rcv_value=$wo_mst_id_all=$pipe_line=$short_value=$pipe_pi_qnty=$pipe_wo_qnty=""; $pi_rate=0;
					$lc_date=$lc_no=$lc_pay_term=$lc_tenor=$lc_amt=$lc_ship_date=$lc_expire_date="";
					$invoice_id=$invoice_no=$invoice_date=$inco_term=$inco_term_place=$bl_no=$bl_date=$mother_vasel=$feder_vasel=$continer_no=$pakag_qnty=$doc_send_cnf=$bill_entry_no=$maturity_date=$maturity_month=$pay_date=$pay_amt="";
					
					if ($i%2==0)
					$bgcolor="#E9F3FF";
					else
					$bgcolor="#FFFFFF";
					?>
                    <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                        <td width="30" align="center"><p><? echo $i; ?></p></td>
                        <td width="50" align="center"><p><? echo $row["requ_prefix_num"]; ?></p></td>
                        <td width="70" align="center"><p><? if($row["requisition_date"]!="" && $row["requisition_date"]!="0000-00-00") echo change_date_format($row["requisition_date"]); ?></p></td>
                        <td width="150"><p><? echo $store_array[$row["store_name"]]; ?></p></td>
                        <td width="70" align="center"><p><? if($row["delivery_date"]!="" && $row["delivery_date"]!="0000-00-00") echo change_date_format($row["delivery_date"]); ?></p></td>
                        <td width="100"><p><? echo $item_category[$row["item_category_id"]]; ?></p></td>
                        <td width="100"><p><? echo $item_group_array[$prod_data_array[$row["prod_id"]]["item_group_id"]]; ?></p></td> 
                        <td width="100"><p><? echo $prod_data_array[$row["prod_id"]]["sub_group_name"]; ?></p></td>
                        <td width="80"><p><? echo $prod_data_array[$row["prod_id"]]["item_code"]; ?></p></td>
                        <td width="150"><p><? echo $prod_data_array[$row["prod_id"]]["item_description"]; ?></p></td>
                        <td width="100"><p><? echo $row["required_for"]; ?></p></td>
                        <td width="70"><p><? echo $unit_of_measurement[$prod_data_array[$row["prod_id"]]["unit_of_measure"]]; ?></p></td>
                        <td width="100" align="right"><p><? echo number_format($row["quantity"],2);$total_req_qnty+=$row["quantity"]; ?></p></td>
                        
                        <?
						if(chop($wo_data_array[$req_dtls_id]["wo_mst_id"]," , ")!="")
						{
							?>
							<td width="50" align="center"><p>
							<?
							$wo_no=implode(",",array_unique(explode(",",chop($wo_data_array[$req_dtls_id]["wo_number_prefix_num"]," , "))));
							echo $wo_no;
							?>
							</p></td>
							<td width="100"><p><? echo $item_category[$row["item_category_id"]]; ?></p></td>
							<td width="100"><p><? echo $item_group_array[$prod_data_array[$row["prod_id"]]["item_group_id"]]; ?></p></td> 
							<td width="100"><p><? echo $prod_data_array[$row["prod_id"]]["sub_group_name"]; ?></p></td>
							<td width="80"><p><? echo $prod_data_array[$row["prod_id"]]["item_code"]; ?></p></td>
							<td width="150"><p><? echo $prod_data_array[$row["prod_id"]]["item_description"]; ?></p></td>
							<td width="80" align="right"><p><? echo number_format($wo_data_array[$req_dtls_id]["supplier_order_quantity"],2); $total_wo_qnty+=$wo_data_array[$req_dtls_id]["supplier_order_quantity"]; ?></p></td>
							<td width="80" align="right"><p><? $wo_rate=$wo_data_array[$req_dtls_id]["amount"]/$wo_data_array[$req_dtls_id]["supplier_order_quantity"]; echo number_format($wo_rate,2);  ?></p></td>
							<td width="80" align="right"><p><? echo number_format($wo_data_array[$req_dtls_id]["amount"],2); $total_wo_amt+=$wo_data_array[$req_dtls_id]["amount"]; ?></p></td>
							<td width="70" title="last wo date" align="center"><p><? if($wo_data_array[$req_dtls_id]["wo_date"]!="" && $wo_data_array[$req_dtls_id]["wo_date"]!="0000-00-00") echo change_date_format($wo_data_array[$req_dtls_id]["wo_date"]); ?></p></td>
							<td width="80" align="right" title="Requisition Quantity-Wo Quantity"><p>
                            <?
							$wo_balance=$row["quantity"]-$wo_data_array[$req_dtls_id]["supplier_order_quantity"];
							echo number_format($wo_balance,2); $total_wo_balance+=$wo_balance;
							?>
                            </p></td>
							<td width="150"><p><? $wo_supplier=$suplier_array[$wo_data_array[$req_dtls_id]["supplier_id"]]; echo $wo_supplier; ?> </p></td>
							<?
						}
						else
						{
							?>
							<td width="50" align="center"></td>
							<td width="100"></td>
							<td width="100"></td> 
							<td width="100"></td>
							<td width="80"></td>
							<td width="150"></td>
							<td width="80" align="right"></td>
							<td width="80" align="right"></td>
							<td width="80" align="right"></td>
							<td width="70"></td>
							<td width="80"></td>
							<td width="150"></td>
							<?
						}
						
						if(chop($pi_data_arr[$req_dtls_id]["pi_id"]," , ") !="")
						{
							?>
							<td width="130" align="center"><p>
							<?
							$pi_no=implode(",",array_unique(explode(",",chop($pi_data_arr[$req_dtls_id]["pi_number"]," , "))));
							echo $pi_no;
							?>
							</p></td>
							<td width="70" align="center" title="Last PI Date"><p><? if($pi_data_arr[$req_dtls_id]["pi_date"]!="" && $pi_data_arr[$req_dtls_id]["pi_date"]!="0000-00-00") echo change_date_format($pi_data_arr[$req_dtls_id]["pi_date"]); ?></p></td>
							<td width="150"><p><? $pi_suplier=$suplier_array[$pi_data_arr[$req_dtls_id]["supplier_id"]]; echo $pi_suplier; ?> </p></td>
							<td width="100"><p><? echo $item_category[$row["item_category_id"]]; ?></p></td>
							<td width="70" align="center"><P><? echo $unit_of_measurement[$pi_data_arr[$req_dtls_id]["uom"]]; ?></P></td>
							<td width="80" align="right"><p><? echo number_format($pi_data_arr[$req_dtls_id]["quantity"],2); $total_pi_qnty+=$pi_data_arr[$req_dtls_id]["quantity"]; ?></p></td>
							<td width="80" align="right"><P><? $pi_rate=$pi_data_arr[$req_dtls_id]["amount"]/$pi_data_arr[$req_dtls_id]["quantity"]; echo number_format($pi_rate,2); ?></P></td>
							<td width="80" align="right"><p><? echo number_format($pi_data_arr[$req_dtls_id]["amount"],2); $total_pi_amt+=$pi_data_arr[$req_dtls_id]["amount"]; ?></p></td>
							<td width="70"><P><? echo $currency[$pi_data_arr[$req_dtls_id]["currency_id"]]; ?></P></td>
							<td width="100"><p><? $pi_indore_name=$indentor_name_array[$pi_data_arr[$req_dtls_id]["intendor_name"]]; echo $pi_indore_name; ?></p></td>
                            <?
							$pi_id_arr=array_unique(explode(",",chop($pi_data_arr[$req_dtls_id]["pi_id"]," , ")));
							
							foreach($pi_id_arr as $piID)
							{
								
								if(!in_array($btb_data_array[$piID]["lc_id"],$btb_tem_lc_array))
								{
									$btb_tem_lc_array[$btb_data_array[$piID]["lc_id"]]=$btb_data_array[$piID]["lc_id"];
									$lc_date=$btb_data_array[$piID]["lc_date"];
									$lc_no.=$btb_data_array[$piID]["lc_number"].",";
									$lc_pay_term=$pay_term[$btb_data_array[$piID]["payterm_id"]];
									$lc_tenor+=$btb_data_array[$piID]["tenor"];
									$lc_amt+=$btb_data_array[$piID]["lc_value"];
									$lc_ship_date=$btb_data_array[$piID]["last_shipment_date"];
									$lc_expire_date=$btb_data_array[$piID]["lc_expiry_date"];
								}
								
								if(!in_array($inv_pay_data_array[$piID]["invoice_id"],$inv_temp_array))
								{
									$inv_temp_array[$inv_pay_data_array[$piID]["invoice_id"]]=$inv_pay_data_array[$piID]["invoice_id"];
									$invoice_id.=$inv_pay_data_array[$piID]["invoice_id"].",";
									$invoice_no.=$inv_pay_data_array[$piID]["invoice_no"].",";
									$invoice_date=$inv_pay_data_array[$piID]["invoice_date"];
									$inco_term=$inv_pay_data_array[$piID]["inco_term"];
									$inco_term_place=$inv_pay_data_array[$piID]["inco_term_place"];
									$bl_no=$inv_pay_data_array[$piID]["bill_no"];
									$bl_date=$inv_pay_data_array[$piID]["bill_date"];
									$mother_vasel=$inv_pay_data_array[$piID]["mother_vessel"];
									$feder_vasel=$inv_pay_data_array[$piID]["feeder_vessel"];
									$continer_no=$inv_pay_data_array[$piID]["container_no"];
									$pakag_qnty=$inv_pay_data_array[$piID]["pkg_quantity"];
									$doc_send_cnf=$inv_pay_data_array[$piID]["doc_to_cnf"];
									$bill_entry_no=$inv_pay_data_array[$piID]["bill_of_entry_no"];
									$maturity_date=$inv_pay_data_array[$piID]["maturity_date"];
									$maturity_month=$inv_pay_data_array[$piID]["maturity_date"];
									$pay_date=$inv_pay_data_array[$piID]["payment_date"];
									$pay_amt+=$inv_pay_data_array[$piID]["accepted_ammount"];
								}
								
							}
							?>
							<td width="70" align="center"><P><? if($lc_date!="" && $lc_date!="0000-00-00") echo change_date_format($lc_date); ?></P></td>
							<td width="120"><P><? echo $lc_no=implode(",",array_unique(explode(",",chop($lc_no," , ")))); ?></P></td>
							<td width="80"><P><? echo $lc_pay_term; ?></P></td>
							<td width="50" align="center"><P><? echo $lc_tenor; ?></P></td>
							<td width="80" align="right"><P><? echo number_format($lc_amt,2); $total_lc_amt+=$lc_amt; ?></P></td>
							<td width="70" align="center" title="Last Ship Date"><P><? if($lc_ship_date!="" && $lc_ship_date!="0000-00-00") echo change_date_format($lc_ship_date); ?></P></td>
							<td width="80"  align="center" title="Last Expire Date"><P><? if($lc_expire_date!="" && $lc_expire_date!="0000-00-00") echo change_date_format($lc_expire_date); ?></P></td>
							
							<td width="150"><P><? echo $invoice_no=implode(",",array_unique(explode(",",chop($invoice_no," , ")))); ?></P></td>
							<td width="70" align="center" title="Last Invoice Date"><P><? if($invoice_date!="" && $invoice_date!="0000-00-00") echo change_date_format($invoice_date); ?></P></td>
							<td width="80"><P><? echo $inco_term; ?></P></td>
							<td width="100"><P><? echo $inco_term_place; ?></P></td>
							<td width="80"><P><? echo $bl_no; ?></P></td>
							<td width="70" align="center"><P><? if($bl_date!="" && $bl_date!="0000-00-00") echo change_date_format($bl_date); ?></P></td>
							<td width="100"><P><? echo $mother_vasel; ?></P></td>
							<td width="100"><P><? echo $feder_vasel; ?></P></td>
							<td width="100"><P><? echo $continer_no; ?></P></td>
							<td width="80" align="right"><P><? echo number_format($pakag_qnty,2); $total_pkg_qnty+=$pakag_qnty; ?></P></td>
							<td width="100" align="center"><P><? if($doc_send_cnf!="" && $doc_send_cnf!="0000-00-00") echo change_date_format($doc_send_cnf); ?></P></td>
							<td width="70"></td>
							<td width="80"><P><? echo $bill_entry_no; ?></P></td>
							
							<td width="70" align="center"><P><? if($maturity_date!="" && $maturity_date!="0000-00-00") echo change_date_format($maturity_date); ?></P></td>
							<td width="70" align="center"><P><? if($maturity_month!="" && $maturity_month!="0000-00-00") echo change_date_format($maturity_month); ?></P></td>
							<td width="70" align="center"><P><? if($pay_date!="" && $pay_date!="0000-00-00") echo change_date_format($pay_date); ?></P></td>
							<td width="80" align="right"><P><? echo number_format($pay_amt,2); $total_pay_amt+=$pay_amt; ?></P></td>
							<?
						}
						else
						{
							?>
							<td width="130"></td>
							<td width="70"></td>
							<td width="150"></td>
							<td width="100"></td>
							<td width="70"></td>
							<td width="80"></td>
							<td width="80"></td>
							<td width="80"></td>
							<td width="70"></td>
							<td width="100"></td>
                            
							<td width="70"></td>
							<td width="120"></td>
							<td width="80"></td>
							<td width="50"></td>
							<td width="80"></td>
							<td width="70"></td>
							<td width="80"></td>
							
							<td width="150"></td>
							<td width="70"></td>
							<td width="80"></td>
							<td width="100"></td>
							<td width="80"></td>
							<td width="70"></td>
							<td width="100"></td>
							<td width="100"></td>
							<td width="100"></td>
							<td width="80"></td>
							<td width="100"></td>
							<td width="70"></td>
							<td width="80"></td>
							
							<td width="70"></td>
							<td width="70"></td>
							<td width="70"></td>
							<td width="80"></td>
							<?
						}
						//$rcv_qnty=$rcv_value
						$pipe_pi_qnty=$pi_pipe_array[$req_dtls_id][$row[("prod_id")]];
						$pi_id_all=array_unique(explode(",",chop($pi_data_arr[$req_dtls_id]["pi_id"]," , ")));
						$wo_mst_id_all=array_unique(explode(",",chop($wo_data_array[$req_dtls_id]["wo_mst_id"]," , ")));
						$recv_pi_wo_req="";
						foreach($pi_id_all as $val)
						{
							
							$rcv_qnty+=$recv_data_array[1][$val][$row[("prod_id")]]["rcv_qnty"];
							$rcv_value+=$recv_data_array[1][$val][$row[("prod_id")]]["rcv_amt"];
							$recv_pi_wo_req.=$val.",";
						}
						$recv_pi_wo_req=chop($recv_pi_wo_req," , ");
						if($recv_pi_wo_req!="") $recv_pi_wo_req=$recv_pi_wo_req."**1";
						if($rcv_qnty=="")
						{
							$recv_pi_wo_req="";
							foreach($wo_mst_id_all as $val)
							{
								$rcv_qnty+=$recv_data_array[2][$val][$row[("prod_id")]]["rcv_qnty"];
								$rcv_value+=$recv_data_array[2][$val][$row[("prod_id")]]["rcv_amt"];
								$recv_pi_wo_req.=$val.",";
							}
							$recv_pi_wo_req=chop($recv_pi_wo_req," , ");
							if($recv_pi_wo_req!="") $recv_pi_wo_req=$recv_pi_wo_req."**2";
							
						}
						if($rcv_qnty=="")
						{
							$recv_pi_wo_req="";
							$rcv_qnty=$recv_data_array[7][$req_data_array[$req_dtls_id]["req_id"]][$row[("prod_id")]]["rcv_qnty"];
							$rcv_value=$recv_data_array[7][$req_data_array[$req_dtls_id]["req_id"]][$row[("prod_id")]]["rcv_amt"];
							$recv_pi_wo_req=$req_data_array[$req_dtls_id]["req_id"];
							if($recv_pi_wo_req!="") $recv_pi_wo_req=$recv_pi_wo_req."**7";
						}
						?>
                        <td width="80" align="right"><p><a href="##" onClick="openmypage_popup('<? echo $recv_pi_wo_req; ?>','<? echo $row[("prod_id")]; ?>','Receive Info','receive_popup');" > <? echo number_format($rcv_qnty,2); $total_mrr_qnty+=$rcv_qnty; ?> </a></p></td>
                        <td width="80" align="right"><p><? echo number_format($rcv_value,2); $total_mrr_amt+=$rcv_value; ?></p></td>
                        <td align="right" title="Wo Value-Receive Value" width="80"><p><? $short_value=$wo_data_array[$req_dtls_id]["amount"]-$rcv_value; echo number_format($short_value,2);  $total_short_amt+=$short_value; ?></p></td>
                        <?
						$pipe_wo_qnty+=$wo_pipe_array[$req_dtls_id][$row[("prod_id")]];
						$pipe_line=(($pipe_wo_qnty+$pipe_pi_qnty)-$rcv_qnty);
						?>
                        <!--<td  align="right"><P><a href="##" onClick="openmypage_popup('<?// echo $recv_pi_wo_req; ?>','<?// echo $row[("prod_id")]; ?>','Pipe Line Info','pipe_line_popup');" > <?// echo number_format($pipe_wo_qnty,2); $total_pipe_line+=$pipe_line;?></a></P></td>-->
                        <td  align="right"><P> <? echo number_format($pipe_wo_qnty,2); $total_pipe_line+=$pipe_line;?></P></td>
                    </tr>
                    <?
					$i++;
					$pipe_wo_qnty=0;
				}
				?>
                </tbody>
            </table>
            </div>
            <table width="5640" class="rpt_table" cellspacing="0" cellpadding="0" border="1" rules="all" id="table_footer">
            	<tfoot>
                    <tr>
                        <!--1210 requisition details-->
                        
                        <th width="30"></th>
                        <th width="50"></th>
                        <th width="70"></th>
                        <th width="150"></th>
                        <th width="70"></th>
                        <th width="100"></th>
                        <th width="100"></th> 
                        <th width="100"></th>
                        <th width="80"></th>
                        <th width="150"></th>
                        <th width="100"></th>
                        <th width="70"> </th>
                        <th width="100" id="value_total_req_qnty" align="right"><? echo number_format($total_req_qnty,0); ?> </th>
                        
                        <!--1110 wo details-->
                        <th width="50"></th>
                        <th width="100"></th>
                        <th width="100"></th>
                        <th width="100"></th>
                        <th width="80"></th>
                        <th width="150"></th>
                        <th width="80" id="value_total_wo_qnty" align="right"><? echo number_format($total_wo_qnty,0); ?></th>
                        <th width="80"></th>
                        <th width="80" id="value_total_wo_amt" align="right"><? echo number_format($total_wo_amt,2); ?></th>
                        <th width="70"></th>
                        <th width="80" id="value_total_wo_balance" align="right"><? echo number_format($total_wo_balanc,2); ?></th>
                        <th width="150"></th>
                        
                        <!--840 pi details-->
                        <th width="130"></th>
                        <th width="70"></th>
                        <th width="150"></th>
                        <th width="100"></th>
                        <th width="70"></th>
                        <th width="80" width="value_total_pi_qnty" align="right"><? echo number_format($total_pi_qnty,0); ?></th>
                        <th width="80"></th>
                        <th width="80" id="value_total_pi_amt" align="right"><? echo number_format($total_pi_amt,2); ?></th>
                        <th width="70"></th>
                        <th width="100"></th>
                        
                        <!--550 lc details-->
                        <th width="70"></th>
                        <th width="100"></th>
                        <th width="70"></th>
                        <th width="80"></th>
                        <th width="80" id="value_total_lc_amt" align="right"><? echo number_format($total_lc_amt,2); ?></th>
                        <th width="70"></th>
                        <th width="80"></th>
                        
                        <!--1100 Invoice details-->
                        <th width="150"></th>
                        <th width="70"></th>
                        <th width="80"></th>
                        <th width="100"></th>
                        <th width="80"></th>
                        <th width="70"></th>
                        <th width="100"></th>
                        <th width="100"></th>
                        <th width="100"></th>
                        <th width="80" id="value_total_pkg_qnty" align="right"><? echo number_format($total_pkg_qnty,0); ?></th>
                        <th width="100"></th>
                        <th width="70"></th>
                        <th width="80"></th>
                        
                        <!--290 Payment details-->
                        <th width="70"></th>
                        <th width="70"></th>
                        <th width="70"></th>
                        <th width="80" id="value_total_pay_amt" align="right"><? echo number_format($total_pay_amt,2); ?></th>
                        
                        <!--340 MRR details-->
                        <th width="80" id="value_total_mrr_qnty" align="right"><? echo number_format($total_mrr_qnty,0); ?></th>
                        <th width="80" id="value_total_mrr_amt" align="right"><? echo number_format($total_mrr_amt,2); ?></th>
                        <th width="80" id="value_total_short_amt" align="right"><? echo number_format($total_short_amt,2); ?></th>
                        <th id="value_total_pipe_line" align="right"><? echo number_format($total_pipe_line,2); ?></th>
                    </tr>
                </tfoot>
            </table>
        </fieldset>
    </div>
	<?
	foreach (glob("$user_id*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$name=time();
	$filename=$user_id."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');
	$is_created = fwrite($create_new_doc,ob_get_contents());
	$filename=$user_id."_".$name.".xls";
	echo "$total_data****$filename";
	exit();
}

if($action=="receive_popup")
{
	
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	$wo_pi_req=str_replace("'","",$wo_pi_req);
	$wo_pi_req_arr=explode("**",$wo_pi_req);
	$wo_pi_req_no=$wo_pi_req_arr[0];
	$rcv_basis=$wo_pi_req_arr[1];
	?>
	<script>
	function print_window()
	{
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
	}	
	
	</script>	
	<p><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></p>
    <br />
    <div id="report_container" align="center" style="width:700px">
	<fieldset style="width:700px; margin-left:10px">
            <table class="rpt_table" border="1" rules="all" width="700" cellpadding="0" cellspacing="0">
             	<thead>
                    <th width="50">Product Id</th>
                    <th width="140">Item Category</th>
                    <th width="100">Item Group</th>
                    <th width="100">Item Sub-group</th>
                    <th width="200">Item Description</th>
                    <th>Item Size</th>
                </thead>
                <tbody>
                <?
				$item_group_arr=return_library_array("select id, item_name from  lib_item_group","id","item_name");
				$sql="select id,item_category_id,item_group_id,sub_group_name,item_description,item_size from  product_details_master where id=$prod_id";
				$result=sql_select($sql);
				foreach($result as $row)  
				{
					?>
					<tr>
						<td align="center"><? echo $row[csf('id')]; ?></td>
						<td><p><? echo $item_category[$row[csf('item_category_id')]]; ?></p></td>
						<td><? echo $item_group_arr[$row[csf('item_group_id')]]; ?></td>
						<td><? echo $row[csf('sub_group_name')]; ?></td>
						<td><? echo $row[csf('item_description')]; ?></td>
                        <td><? echo $row[csf('item_size')]; ?></td>
					</tr>
					<?
				}
				?>
                </tbody>   
            </table>
            <br />
            <table class="rpt_table" border="1" rules="all" width="700" cellpadding="0" cellspacing="0">
                <thead>
                    <th width="40">SL</th>
                    <th width="140">MRR No.</th>
                    <th width="80">Receive Date</th>
                    <th width="70">UOM</th>
                    <th width="80">Qty</th>
                    <th width="100">Value</th>
                    <th>Remarks</th>
                    
                </thead>
                <tbody>
                <? 
                    $i=1; $total_qty=0; 
                    $sql_rcv="select a.recv_number, a.receive_date, a.remarks, b.cons_uom, sum(b.order_qnty) as qnty, sum(b.order_amount) as rcv_amt 
					from inv_receive_master a, inv_transaction b 
					where a.id=b.mst_id and a.receive_basis=$rcv_basis and a.booking_id in($wo_pi_req_no) and b.prod_id=$prod_id and b.transaction_type=1 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.recv_number, a.receive_date, a.remarks, b.cons_uom";
					//echo $sql_rcv;
                    $result_rcv=sql_select($sql_rcv);
                    foreach($result_rcv as $row)  
                    {
                       
                        if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						?>
						<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
							<td><? echo $i; ?></td>
							<td><p><? echo $row[csf('recv_number')]; ?></p></td>
							<td align="center"><? echo change_date_format($row[csf('receive_date')]); ?></td>
							<td align="center"><? echo $unit_of_measurement[$row[csf('cons_uom')]]; ?></td>
							<td align="right"><? echo number_format($row[csf('qnty')],2);  $total_qty += $row[csf('qnty')]; ?></td>
							<td align="right"><? echo number_format($row[csf('rcv_amt')],2); $total_amt+=$row[csf('rcv_amt')]; ?></td>
                            <td><? echo $row[csf('remarks')]; ?></td>
						</tr>
						<?
                        $i++;
					}
					?>
                </tbody>
                
                 <tfoot>
                    <tr class="tbl_bottom">
                        <td colspan="4" align="right">Total</td>
                        <td align="right"><? echo number_format($total_qty,2); ?></td>
                        <td align="right"><? echo number_format($total_amt,2); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </fieldset>
    </div>
	<?
    exit();

}

if($action=="pipe_line_popup")
{
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$prod_id=str_replace("'","",$prod_id);
	$wo_pi_req=str_replace("'","",$wo_pi_req);
	$wo_pi_req_arr=explode("**",$wo_pi_req);
	$wo_pi_req_no=$wo_pi_req_arr[0];
	$rcv_basis=$wo_pi_req_arr[1];
	
	$product_sql=sql_select("select id,  item_category_id, item_group_id, sub_group_name, item_description, product_name_details, item_size from product_details_master where id=$prod_id");
	$item_group_name = return_field_value("item_name","lib_item_group","id=".$product_sql[0][csf("item_group_id")],"item_name");	
	?>
	<script>
	function print_window()
	{
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
	}	
	
	</script>	
	<p><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></p>
    <br />
    <div id="report_container" style="width:700px">
    <table width="630" cellpadding="0" cellspacing="0" class="rpt_table" border="1" rules="all">
    	<thead>
        	<tr>
            	<th width="50">Product Id</th>
                <th width="120">Item Category</th>
                <th width="100">Item Group</th>
                <th width="100">Item Sub-group</th>
                <th width="150">Item Description</th>
                <th >Item Size</th>
            </tr>
        </thead>
        <tbody>
        	<tr>
            	<td align="center"><p><? echo $product_sql[0][csf("id")]; ?>&nbsp;</p></td>
                <td><p><? echo $item_category[$product_sql[0][csf("item_category_id")]]; ?>&nbsp;</p></td>
                <td><p><? echo $item_group_name; ?>&nbsp;</p></td>
                <td><p><? echo $product_sql[0][csf("sub_group_name")]; ?>&nbsp;</p></td>
                <td><p><? echo $product_sql[0][csf("item_description")]; ?>&nbsp;</p></td>
                <td><p><? echo $product_sql[0][csf("item_size")]; ?>&nbsp;</p></td>
            </tr>
        </tbody>
    </table>
    <br />
    <table width="680" cellpadding="0" cellspacing="0" class="rpt_table" border="1" rules="all">
    	<thead>
        	<tr>
            	<th width="30">SL</th>
                <th width="70">WO/PI Date</th>
                <th width="100">WO/PI No</th>
                <th width="30">Type</th>
                <th width="70">Pay Mode</th>
                <th width="70">UOM</th>
                <th width="80">WO/PI Qty.</th>
                <th width="80">Rcv. Qnty</th>
                <th width="80">Balance</th>
                <th >Remarks</th>
            </tr>
        </thead>
        <tbody>
		<?
		
		$rcv_qnty_array=return_library_array("select a.booking_id, sum(b.cons_quantity) as cons_quantity from  inv_receive_master a,  inv_transaction b where a.id=b.mst_id and a.receive_basis in(1,2) and b.transaction_type=1 and b.prod_id=$prod_id and b.status_active=1 group by a.booking_id","booking_id","cons_quantity");
		
		if($rcv_basis==1)
		{
			$details_sql="select b.id as wo_po_id, b.pi_number as wo_po_no, b.pi_date as wo_po_date, 0 as wo_po_mode, max(c.uom) as wo_po_uom, sum(c.quantity) as wo_po_qnty, 2 as type 
			from com_pi_master_details b, com_pi_item_details c 
			where b.id=c.pi_id and b.id in($wo_pi_req_no) and c.item_prod_id=$prod_id and b.status_active=1  and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
			group by b.id, b.pi_number, b.pi_date";
		}
		else if($rcv_basis==2)
		{
			$details_sql="select b.id as wo_po_id, b.wo_number as wo_po_no, b.wo_date as wo_po_date, b.pay_mode as wo_po_mode, max(c.uom) as wo_po_uom, sum(c.supplier_order_quantity) as wo_po_qnty, 1 as type 
			from wo_non_order_info_mst b,  wo_non_order_info_dtls c 
			where b.id=c.mst_id and b.id in($wo_pi_req_no) and c.item_id=$prod_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and b.pay_mode<>2 and c.is_deleted=0 
			group by b.id, b.wo_number, b.wo_date, b.pay_mode";
		}
		
		
		/*$details_sql="select b.id as wo_po_id, b.wo_number as wo_po_no, b.wo_date as wo_po_date, b.pay_mode as wo_po_mode, max(c.uom) as wo_po_uom, sum(c.supplier_order_quantity) as wo_po_qnty, 1 as type from wo_non_order_info_mst b,  wo_non_order_info_dtls c where b.id=c.mst_id and c.item_id=$prod_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and b.item_category in (5,6,7) and b.pay_mode<>2 and c.is_deleted=0 group by b.id, b.wo_number, b.wo_date, b.pay_mode
		union all
		select b.id as wo_po_id, b.pi_number as wo_po_no, b.pi_date as wo_po_date, 0 as wo_po_mode, max(c.uom) as wo_po_uom, sum(c.quantity) as wo_po_qnty, 2 as type from com_pi_master_details b, com_pi_item_details c where b.id=c.pi_id and b.item_category_id in (5,6,7) and c.item_prod_id=$prod_id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by b.id, b.pi_number, b.pi_date";*/
		//echo $details_sql;
		$sql_result=sql_select($details_sql);
		$i=1;
		foreach($sql_result as $row)
		{
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
			$rcv_qnty=$rcv_qnty_array[$row[csf("wo_po_id")]];
			$balance=$row[csf("wo_po_qnty")]-$rcv_qnty;
			if($row[csf("type")]==1) $type="WO"; else $type="PI";
			
        	?>
        	<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td align="center"><p><? echo $i; ?>&nbsp;</p></td>
                <td><p><? if($row[csf("wo_po_date")]!="" && $row[csf("wo_po_date")]!="0000-00-00") echo change_date_format($row[csf("wo_po_date")]); ?>&nbsp;</p></td>
                <td><p><? echo $row[csf("wo_po_no")]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $type; ?>&nbsp;</p></td>
                <td><p><? echo $pay_mode[$row[csf("wo_po_mode")]]; ?>&nbsp;</p></td>
                <td><p><? echo $unit_of_measurement[$row[csf("wo_po_uom")]]; ?>&nbsp;</p></td>
                <td align="right"><p><? echo number_format($row[csf("wo_po_qnty")],0); $total_wo_qnty+=$row[csf("wo_po_qnty")]; ?></p></td>
                <td align="right"><p><? echo number_format($rcv_qnty,0); $total_rcv_qnty+=$rcv_qnty; ?></p></td>
                <td align="right"><p><? echo number_format($balance,0); $total_bal_qnty+=$balance;  ?></p></td>
                <td><p><? echo $row[csf("")]; ?>&nbsp;</p></td>
            </tr>
            <?
			$i++;
		}
		?>
        </tbody>
        <tfoot>
        	<tr>
            	<th >&nbsp;</th>
                <th >&nbsp;</th>
                <th >&nbsp;</th>
                <th >&nbsp;</th>
                <th >&nbsp;</th>
                <th >Total</th>
                <th ><? echo number_format($total_wo_qnty,0); ?></th>
                <th ><? echo number_format($total_rcv_qnty,0); ?></th>
                <th ><? echo number_format($total_bal_qnty,0); ?></th>
                <th >&nbsp;</th>
            </tr>
        </tfoot>
    </table>
    </div>
    <?
}

disconnect($con);
?>
