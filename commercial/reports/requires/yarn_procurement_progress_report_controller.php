<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$user_id = $_SESSION['logic_erp']["user_id"];



if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$buyer_arr=return_library_array("select id,buyer_name from  lib_buyer","id","buyer_name");
	$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$yarnCount_arr=return_library_array( "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1",'id','yarn_count');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$bank_arr=return_library_array( "select id, bank_name from lib_bank",'id','bank_name');
	//("cbo_company_name*cbo_year*cbo_based_on*txt_search_no*txt_date_from*txt_date_to","../../")
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_year=str_replace("'","",$cbo_year);
	$cbo_based_on=str_replace("'","",$cbo_based_on);
	$txt_search_no=str_replace("'","",$txt_search_no);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	$str_cond=$str_cond_independ="";
	// req condition check here
	if($db_type==0)
	{
		$txt_date_from=change_date_format($txt_date_from,'yyyy-mm-dd');
		$txt_date_to=change_date_format($txt_date_to,'yyyy-mm-dd');
	}
	else if($db_type==2)
	{
		$txt_date_from=change_date_format($txt_date_from,'','',-1);
		$txt_date_to=change_date_format($txt_date_to,'','',-1);
	}
	
	$str_cond=$str_cond_independ=$pi_cond=$btb_cond="";
	if($cbo_based_on==1)
	{
		$str_cond.=" and a.requ_prefix_num like '%$txt_search_no%'";
		if($txt_date_from!="" && $txt_date_to!="") $str_cond.=" and a.requisition_date between '$txt_date_from' and '$txt_date_to'";
	}
	else if($cbo_based_on==2)
	{
		$str_cond.=" and d.wo_number_prefix_num like '%$txt_search_no%'";
		if($txt_date_from!="" && $txt_date_to!="")  $str_cond.=" and d.wo_date between '$txt_date_from' and '$txt_date_to'";
		$str_cond_independ.=" and d.wo_number_prefix_num like '%$txt_search_no%'";
		if($txt_date_from!="" && $txt_date_to!="") $str_cond_independ.=" and d.wo_date between '$txt_date_from' and '$txt_date_to'";
	}
	else if($cbo_based_on==3)
	{
		$pi_cond.=" and a.pi_number like '%$txt_search_no%'";
		if($txt_date_from!="" && $txt_date_to!="") $pi_cond.=" and a.pi_date between '$txt_date_from' and '$txt_date_to'";
	}
		
	/*if($txt_req_no!="") $str_cond.="and a.requ_no like '%$txt_req_no%'";
	if($txt_date_from!="" && $txt_date_to!="")
	{
		if($db_type==0)
		{
			$txt_date_from=change_date_format($txt_date_from,'yyyy-mm-dd');
			$txt_date_to=change_date_format($txt_date_to,'yyyy-mm-dd');
		}
		else if($db_type==2)
		{
			$txt_date_from=change_date_format($txt_date_from,'','',-1);
			$txt_date_to=change_date_format($txt_date_to,'','',-1);
		}
		$str_cond.="and a.requisition_date between '$txt_date_from' and '$txt_date_to'";
	}
	// wo condition check here
	if($txt_wo_no!="")
	{
		$str_cond.="and d.wo_number_prefix_num like '%$txt_wo_no%'";
		$str_cond_independ="and d.wo_number_prefix_num like '%$txt_wo_no%'";
	}
	if($txt_wo_date_from!="" && $txt_wo_date_to!="")
	{
		if($db_type==0)
		{
			$txt_wo_date_from=change_date_format($txt_wo_date_from,'yyyy-mm-dd');
			$txt_wo_date_to=change_date_format($txt_wo_date_to,'yyyy-mm-dd');
		}
		else if($db_type==2)
		{
			$txt_wo_date_from=change_date_format($txt_wo_date_from,'','',-1);
			$txt_wo_date_to=change_date_format($txt_wo_date_to,'','',-1);
		}
		$str_cond.="and d.wo_date between '$txt_wo_date_from' and '$txt_wo_date_to'";
		$str_cond_independ.="and d.wo_date between '$txt_wo_date_from' and '$txt_wo_date_to'";
	}*/
	
	
	$sql_pi=sql_select("select a.id as pi_id, a.supplier_id as pi_suplier, a.pi_number, a.pi_date, a.last_shipment_date, a.currency_id, b.work_order_id, b.work_order_dtls_id, b.color_id, b.count_name, b.yarn_composition_item1, b.yarn_composition_percentage1, b.yarn_composition_item2, b.yarn_composition_percentage2, b.yarn_type, b.uom, b.quantity, b.rate, b.amount from com_pi_master_details a, com_pi_item_details b where a.pi_basis_id=1 and a.item_category_id=1 and a.id=b.pi_id and a.status_active=1 and b.status_active=1 $pi_cond");
	//echo $sql_pi;die;
	$pi_data_arr=array();
	foreach($sql_pi as $row)
	{
		$pi_wo_dtls_id_all[]=$row[csf("work_order_dtls_id")];
		$pi_id_arr[]=$row[csf("pi_id")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["work_order_dtls_id"]=$row[csf("work_order_dtls_id")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["pi_id"]=$row[csf("pi_id")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["pi_id_all"].=$row[csf("pi_id")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["pi_suplier"].=$row[csf("pi_suplier")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["pi_number"].=$row[csf("pi_number")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["pi_date"].=$row[csf("pi_date")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["last_shipment_date"].=$row[csf("last_shipment_date")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["currency_id"].=$row[csf("currency_id")].",";
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["work_order_id"]=$row[csf("work_order_id")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["color_id"]=$row[csf("color_id")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["count_name"]=$row[csf("count_name")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["yarn_composition_item1"]=$row[csf("yarn_composition_item1")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["yarn_composition_percentage1"]=$row[csf("yarn_composition_percentage1")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["yarn_composition_item2"]=$row[csf("yarn_composition_item2")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["yarn_comp_percent2nd"]=$row[csf("yarn_comp_percent2nd")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["yarn_type"]=$row[csf("yarn_type")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["uom"]=$row[csf("uom")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["quantity"]+=$row[csf("quantity")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["rate"]=$row[csf("rate")];
		$pi_data_arr[$row[csf("work_order_dtls_id")]]["amount"]+=$row[csf("amount")];
	}
	if($cbo_based_on==3)
	{
		$pi_id_arr_all=array_chunk(array_unique($pi_id_arr),999);
		$sql_btb="select a.id as btb_id, a.lc_number, a.lc_date, a.issuing_bank_id, a.payterm_id, a.tenor, a.lc_value, b.pi_id from com_btb_lc_master_details a, com_btb_lc_pi b where a.id=b.com_btb_lc_master_details_id and a.item_category_id=1 and a.status_active=1 and b.status_active=1";
		$p=1;
		if(!empty($pi_id_arr_all))
		{
			foreach($pi_id_arr_all as $pi_id)
			{
				if($p==1) $sql_btb .=" and (b.pi_id in(".implode(',',$pi_id).")"; else $sql_btb .=" or b.pi_id in(".implode(',',$pi_id).")";
				$p++;
			}
			$sql_btb .=" ) ";
		}
		
		//echo $sql_btb;die;
	}
	else
	{
		$sql_btb="select a.id as btb_id, a.lc_number, a.lc_date, a.issuing_bank_id, a.payterm_id, a.tenor, a.lc_value, b.pi_id from com_btb_lc_master_details a, com_btb_lc_pi b where a.id=b.com_btb_lc_master_details_id and a.item_category_id=1 and a.status_active=1 and b.status_active=1";
	}
	$sql_btb_result=sql_select($sql_btb);
	$btb_data_arr=array();
	foreach($sql_btb_result as $row)
	{
		$btb_data_arr[$row[csf("pi_id")]]["pi_id"]=$row[csf("pi_id")];
		$btb_data_arr[$row[csf("pi_id")]]["btb_id"]=$row[csf("btb_id")];
		$btb_data_arr[$row[csf("pi_id")]]["btb_id_all"].=$row[csf("btb_id")].",";
		$btb_data_arr[$row[csf("pi_id")]]["lc_number"].=$row[csf("lc_number")].",";
		$btb_data_arr[$row[csf("pi_id")]]["lc_date"].=$row[csf("lc_date")].",";
		$btb_data_arr[$row[csf("pi_id")]]["issuing_bank_id"].=$row[csf("issuing_bank_id")].",";
		$btb_data_arr[$row[csf("pi_id")]]["payterm_id"].=$row[csf("payterm_id")].",";
		$btb_data_arr[$row[csf("pi_id")]]["tenor"].=$row[csf("tenor")].",";
		$btb_data_arr[$row[csf("pi_id")]]["lc_value"]+=$row[csf("lc_value")];
	}
	$req_wo_recv_sql=sql_select("select a.receive_basis, a.booking_id, c.color, c.yarn_type, c.yarn_count_id, c.yarn_comp_type1st, sum(b.order_qnty) as recv_qnty, sum(b.order_amount) as recv_amt 
	from  inv_receive_master a, inv_transaction b, product_details_master c 
	where a.id=b.mst_id and b.prod_id=c.id and b.transaction_type=1 and a.item_category=1 and a.booking_id>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.booking_id, a.receive_basis, c.color, c.yarn_type, c.yarn_count_id, c.yarn_comp_type1st");
	foreach($req_wo_recv_sql as $row)
	{
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("receive_basis")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]['booking_id']=$row[csf("booking_id")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("receive_basis")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]['recv_qnty']=$row[csf("recv_qnty")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("receive_basis")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]['recv_amt']=$row[csf("recv_amt")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("receive_basis")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]['receive_basis']=$row[csf("receive_basis")];
	}
	
	$wo_qty_arr=sql_select("select a.id as wo_id, b.color_name as color, b.yarn_type as yarn_type, b.yarn_count as yarn_count_id, b.yarn_comp_type1st as yarn_comp_type1st, sum(b.supplier_order_quantity) as qty from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.company_name=$cbo_company_name and a.item_category in (1) and a.pay_mode<>2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 
	group by a.id,b.color_name,b.yarn_type,b.yarn_count,b.yarn_comp_type1st");
	$wo_pipe_array=array();
	foreach($wo_qty_arr as $row)
	{
		$wo_pipe_array[$row[csf("wo_id")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]=$row[csf("qty")];
	}
	
	$pi_qty_arr=sql_select("select a.id as pi_id, b.color_id as color, b.yarn_type as yarn_type, b.count_name as yarn_count_id, b.yarn_composition_item1 as yarn_comp_type1st, sum(b.quantity) as qty from com_pi_master_details a, com_pi_item_details b where a.id=b.pi_id and a.importer_id=$cbo_company_name and a.item_category_id in (1) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, b.color_id, b.yarn_type, b.count_name, b.yarn_composition_item1"); 
	$pi_pipe_array=array();
	foreach($pi_qty_arr as $row)
	{
		$pi_pipe_array[$row[csf("pi_id")]][$row[csf("color")]][$row[csf("yarn_type")]][$row[csf("yarn_count_id")]][$row[csf("yarn_comp_type1st")]]=$row[csf("qty")];
	}
	
	
	if($cbo_based_on==3)
	{
		
			$pi_wo_dtls_id_all_arr=array_chunk(array_unique($pi_wo_dtls_id_all),999);
			$sql_req_wo="select a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, b.buyer_id, b.id as req_dtls_id, b.color_id, b.count_id, b.composition_id, b.com_percent, b.yarn_type_id, b.cons_uom as req_uom, b.quantity as req_qnty, b.rate as req_rate, b.amount as req_amt, b.yarn_inhouse_date, d.id as wo_id, d.wo_number_prefix_num, d.wo_date, e.id as wo_dtls_id, e.color_name as wo_color, e.yarn_count as wo_count, e.yarn_comp_type1st as wo_yarn_comp_type1st, e.yarn_comp_percent1st as wo_yarn_comp_percent1st, e.yarn_comp_type2nd, e.yarn_comp_percent2nd,  e.yarn_type as wo_yarn_type, e.uom as wo_uom, e.supplier_order_quantity as wo_qnty, e.rate as wo_rate, e.amount as wo_amount
			from inv_purchase_requisition_mst a,  inv_purchase_requisition_dtls b 
			left join  wo_non_order_info_dtls e  on  b.id=e.requisition_dtls_id and e.status_active=1 and e.is_deleted=0 
			left join wo_non_order_info_mst d on d.id=e.mst_id  and d.status_active=1 and d.is_deleted=0
			where a.id=b.mst_id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id='$cbo_company_name' $str_cond ";
			//echo $sql_req_wo;die;
			if(!empty($pi_wo_dtls_id_all_arr))
			{
				$p=1;
			
				foreach($pi_wo_dtls_id_all_arr as $pi_wo_dtls_id)
				{
					if($p==1) $sql_req_wo .=" and (e.id in(".implode(',',$pi_wo_dtls_id).")"; else $sql_req_wo .=" or e.id in(".implode(',',$pi_wo_dtls_id).")";
					$p++;
				}
				$sql_req_wo .=" ) ";
			}
		
		
	}
	else
	{
		$sql_req_wo="select a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, b.buyer_id, b.id as req_dtls_id, b.color_id, b.count_id, b.composition_id, b.com_percent, b.yarn_type_id, b.cons_uom as req_uom, b.quantity as req_qnty, b.rate as req_rate, b.amount as req_amt, b.yarn_inhouse_date, d.id as wo_id, d.wo_number_prefix_num, d.wo_date, e.id as wo_dtls_id, e.color_name as wo_color, e.yarn_count as wo_count, e.yarn_comp_type1st as wo_yarn_comp_type1st, e.yarn_comp_percent1st as wo_yarn_comp_percent1st, e.yarn_comp_type2nd, e.yarn_comp_percent2nd, e.yarn_type as wo_yarn_type, e.uom as wo_uom, e.supplier_order_quantity as wo_qnty, e.rate as wo_rate, e.amount as wo_amount
		from inv_purchase_requisition_mst a,  inv_purchase_requisition_dtls b 
		left join  wo_non_order_info_dtls e  on  b.id=e.requisition_dtls_id and e.status_active=1 and e.is_deleted=0 
		left join wo_non_order_info_mst d on d.id=e.mst_id  and d.status_active=1 and d.is_deleted=0
		where a.id=b.mst_id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id='$cbo_company_name' $str_cond ";
	}
	//echo $sql_req_wo;die;
	$req_result=sql_select($sql_req_wo);
	//echo "jahid";die;
	ob_start();
	?>
    <div style="width:3930px">
        <table width="3800" cellpadding="0" cellspacing="0" id="caption"  align="left">
        <tr>
            <td align="center" width="100%"  class="form_caption" colspan="47"><strong style="font-size:18px">Company Name:<? echo " ". $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
        </tr> 
        <tr>  
            <td align="center" width="100%" class="form_caption"  colspan="47"><strong style="font-size:18px"><? echo $report_title; ?></strong></td>
        </tr>
        <tr>  
            <td align="center" width="100%"  class="form_caption"  colspan="47"><strong style="font-size:18px">From : <? echo $txt_date_from; ?> To : <? echo $txt_date_to; ?></strong></td>
        </tr>
        </table>
    	<br />
        <table width="3800"  align="left">
        	<tr>
            	<td style="font-size:18; font-weight:bold;">Based on Requisition</td>
            </tr>
        </table>
        <br />       
            <table width="3930" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_1"  align="left">
            <thead>
            	<tr>
                	<th width="30" rowspan="2">Sl</th>
                	<th colspan="12">Requisiton Details</th>
                    <th colspan="9">Work Order Details</th>
                    <th colspan="13">PI Details</th>
                    <th colspan="6">BTB LC Details</th>
                    <th colspan="4">Matarials Received Information</th>
                </tr>
                <tr>
                    <th width="50">Req. No</th>
                    <th width="70">Req. Date</th>
                    <th width="100">Buyer</th>
                    <th width="80">Yarn Color</th>
                    <th width="50">Count</th>
                    <th width="150">Composition</th>
                    <th width="80">Yarn Type</th>
                    <th width="50">UOM</th>
                    <th width="80">Req. Qnty.</th>
                    <th width="70">Req. Rate</th>
                    <th width="100">Req. Amount</th>
                    <th width="75">Yarn Inhouse Date</th>
                    <th width="50">WO No.</th>
                    <th width="80">Yarn Color</th>
                    <th width="50">Count</th>
                    <th width="250">Composition</th>
                    <th width="80">Yarn Type</th>
                    <th width="50">UOM</th>
                    <th width="80">WO Qnty</th>
                    <th width="70">WO Rate</th>
                    <th width="100">WO Amount</th>
                    <th width="150">Supplier</th>
                    <th width="100">PI No.</th>
                    <th width="70">PI Date</th>
                    <th width="70">Last Ship Date</th>
                    <th width="80">Yarn Color</th>
                    <th width="50">Count</th>
                    <th width="250">Composition</th>
                    <th width="80">Yarn Type</th>
                    <th width="50">UOM</th>
                    <th width="80">PI Qnty</th>
                    <th width="70">PI Rate</th>
                    <th width="100">PI Amount</th>
                    <th width="70">Currency</th>
                    <th width="70">LC Date</th>
                    <th width="100">LC No</th>
                    <th width="100">Issuing Bank</th>
                    <th width="70">Pay Term</th>
                    <th width="80">Tenor</th>
                    <th width="100">LC Amount</th>
                    <th width="80">MRR Qnty</th>
                    <th width="100">MRR Value</th>
                    <th width="80">Short Value</th>
                    <th >Pipe Line</th>
                </tr>
            </thead>
        </table>
        <div style="width:3930px; overflow-y:scroll; max-height:200px;font-size:12px; overflow-x:hidden;" id="scroll_body" align="left">
        <table width="3912" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body" align="left">
            <tbody>
            <?
            $k=1;
			
			/*foreach($req_result as $val)
			{
				if($val[csf("wo_id")]>0)
				{
					$tem_arr[$val[csf("wo_id")]][$val[csf("prod_id")]]++;
				}
			}*/
			
			//var_dump($tem_arr);die;
			
			$array_check=array();$m=1;
            foreach($req_result as $row)
            {
				if(!in_array($row[csf("id")],$temp_arr_req))
				{
					$temp_arr_req[]=$row[csf("id")];
					if($m%2==0)$bgcolor="#F8F9D0";else $bgcolor="#C8C4FD"; 
					$m++;
				}
				$id=$row_result[csf('id')];
				$reqsn_rate=$row[csf("amount")]/$row[csf("req_quantity")];
				$mrr_qnty=$mrr_value=0;
				
				
				?>
                
        
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
                    <td width="30" align="center"><p><? echo $k;//$row_result[csf('id')];?></p></td>
                    <td width="50" align="center"><p><? echo $row[csf("requ_prefix_num")]; ?></p></td>
                    <td width="70" align="center"><p>&nbsp;<? if($row[csf("requisition_date")]!="" && $row[csf("requisition_date")]!='0000-00-00') echo change_date_format($row[csf("requisition_date")]); ?></p></td>
                    <td width="100"><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?></p></td>
                    <td width="80"><p><? echo $color_arr[$row[csf("color_id")]]; ?></p></td>
                    <td width="50" align="center"><p>&nbsp;<? echo $yarnCount_arr[$row[csf("count_id")]]; ?></p></td>
                    <td width="150"><p><? echo $composition[$row[csf("composition_id")]]." ".$row[csf("com_percent")]."%"; ?></p></td>
                    <td width="80"><p><? echo $yarn_type[$row[csf("yarn_type_id")]]; ?></p></td>
                    <td width="50"><p><? echo $unit_of_measurement[$row[csf("req_uom")]]; ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($row[csf("req_qnty")],0); ?></p></td>
                    <td width="70" align="right"><p><? echo number_format($row[csf("req_rate")],2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($row[csf("req_amt")],2); ?></p></td>
                    <td width="75"  align="center"><p>&nbsp;<? if($row[csf("yarn_inhouse_date")]!="" && $row[csf("yarn_inhouse_date")]!="0000-00-00") echo change_date_format($row[csf("yarn_inhouse_date")]); ?></p></td>
                    <td width="50" align="center"><p><? echo $row[csf("wo_number_prefix_num")]; ?></p></td>
                    <td width="80"><p><? echo $color_arr[$row[csf("wo_color")]]; ?></p></td>
                    <td width="50" align="center"><p>&nbsp;<? echo $yarnCount_arr[$row[csf("wo_count")]]; ?></p></td>
                    <td width="250"><p>
					<? 
					if($row[csf("yarn_comp_type2nd")]>0) $wo_com_percent2=$row[csf("yarn_comp_percent2nd")]."%"; else $wo_com_percent2=" ";
					echo $composition[$row[csf("wo_yarn_comp_type1st")]]." ".$row[csf("wo_yarn_comp_percent1st")]."% ".$composition[$row[csf("yarn_comp_type2nd")]]." ".$wo_com_percent2; ?></p></td>
                    <td width="80"><p><? echo $yarn_type[$row[csf("wo_yarn_type")]]; ?></p></td>
                    <td width="50"><p><? echo $unit_of_measurement[$row[csf("wo_uom")]]; ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($row[csf("wo_qnty")],2); ?></p></td>
                    <td width="70" align="right"><p><? echo number_format($row[csf("wo_rate")],2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($row[csf("wo_amount")],2); ?></p></td>
                   
                    <td width="150"><p><? $suplier_pi_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_suplier"]," , "))); echo $supplier_arr[$suplier_pi_arr[0]]; ?></p></td>
                    <td width="100"><p><? $pi_num_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_number"]," , "))); echo $pi_num_arr[0]; ?></p></td>
                    <td width="70"><p>&nbsp;
					<? 
					$pi_date_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_date"]," , "))); 
					if($pi_date_arr[0]!="" && $pi_date_arr[0]!="0000-00-00") echo change_date_format($pi_date_arr[0]); 
					?></p></td>
                    <td width="70"><p>&nbsp;
					<? 
					$pi_last_ship_date_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["last_shipment_date"]," , "))); 
					if($pi_last_ship_date_arr[0]!="" && $pi_last_ship_date_arr[0]!="0000-00-00") echo change_date_format($pi_last_ship_date_arr[0]); 
					?></p></td>
                    <td width="80"><p><? echo  $color_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["color_id"]]; ?></p></td>
                    <td width="50"><p>&nbsp;<? echo  $yarnCount_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["count_name"]]; ?></p></td>
                    <td width="250"><p>
					<?
					if($pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item2"]>0) $com_percent2=$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_comp_percent2nd"]."%"; else $com_percent2="";
					if($pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item1"]>0) $com_percent=$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_percentage1"]."%"; else $com_percent="";
					echo  $composition[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item1"]]." ".$com_percent." ".$composition[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item2"]]." ".$com_percent2;
					?></p></td>
                    <td width="80"><p><? echo  $yarn_type[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_type"]]; ?></p></td>
                    <td width="50"><p><? echo  $unit_of_measurement[$pi_data_arr[$row[csf("wo_dtls_id")]]["uom"]]; ?></p></td>
                    <td width="80" align="right"><p><? $pi_qnty=$pi_data_arr[$row[csf("wo_dtls_id")]]["quantity"]; echo  number_format($pi_qnty,2); ?></p></td>
                    <td width="70" align="right"><p><? $pi_rate=$pi_data_arr[$row[csf("wo_dtls_id")]]["rate"]; echo  number_format($pi_rate,2); ?></p></td>
                    <td width="100" align="right"><p><? $pi_amt=$pi_data_arr[$row[csf("wo_dtls_id")]]["amount"]; echo  number_format($pi_amt,2); ?></p></td>
                    <td width="70"><p><? $pi_curency_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["currency_id"]," , "))); echo  $currency[$pi_curency_arr[0]]; ?></p></td>
                    <?
					$btb_lc_no=$btb_issue_bank=$btb_pay_term=$btb_tenor="";$btb_lc_amount=0; $btb_tenor="";$btb_lc_date="";
					if(!in_array($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"],$temp_arr_btb))
					{
						$temp_arr_btb[]=$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"];
						$btb_lc_no_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_number"]," , ")));
						$btb_lc_no=$btb_lc_no_arr[0];
						$btb_issue_bank_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["issuing_bank_id"]," , "))); 
						$btb_issue_bank=$btb_issue_bank_arr[0];
						$btb_pay_tarm_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["payterm_id"]," , ")));
						$btb_pay_term=$btb_pay_tarm_arr[0];
						$btb_tenor_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["tenor"]," , ")));
						$btb_tenor=$btb_tenor_arr[0];
						$btb_lc_amount=$btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_value"];
						$btb_lc_date_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_date"]," , "))); 
						$btb_lc_date=$btb_lc_date_arr[0];
						
					}
					else
					{
						$btb_lc_no=$btb_issue_bank=$btb_pay_term="";
						$btb_lc_amount=0;
						$btb_tenor="";
						$btb_lc_date="";
					}
					?>
                    <td width="70"><p>&nbsp;<? if($btb_lc_date!="" && $btb_lc_date!="0000-00-00") echo change_date_format($btb_lc_date); else echo "";  ?></p></td>
                    
                    <td width="100"><p><?  echo $btb_lc_no;  ?></p></td>
                    <td width="100"><p><? echo $bank_arr[$btb_issue_bank];  ?></p></td>
                    <td width="70"><p><? echo $pay_term[$btb_pay_term];  ?></p></td>
                    <td width="80"><p><? if($btb_tenor!="") echo $btb_tenor." Days";  ?></p></td>
                    <td width="100" align="right"><p><? if($btb_lc_amount>0) echo number_format($btb_lc_amount,2); ?></p></td>
					<?
					$mrr_qnty=$pine_wo_qnty=$pipe_pi_qnty=$pipe_line=0;
					$mrr_value=0;
					$booking_id=$receive_basis="";
					if(!in_array($row[csf("wo_id")],$temp_arr_rcv))
					{
						$temp_arr_rcv[]=$row[csf("wo_id")];
						if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_qnty']!="") $mrr_qnty=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_qnty']; 
						else $mrr_qnty=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_qnty'];
						if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_amt']!="") $mrr_value=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_amt']; 
						else $mrr_value=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['recv_amt'];
						if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['booking_id']!="")
						{
							$booking_id=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['booking_id'];
							$receive_basis=2;
						}
						else
						{
							$booking_id=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]]['booking_id'];
							$receive_basis=1;
						}
						$recv_rate=$mrr_value/$mrr_qnty;
						
						if($mrr_qnty>0)
						{  
							?>
							<td width="80" align="right"><p><a href="##" onclick="fn_mrr_details('<? echo $booking_id;?>','<? echo $receive_basis;?>','<? echo $row[csf("color_id")];?>','<? echo $row[csf("yarn_type_id")];?>','<? echo $row[csf("count_id")];?>','<? echo $row[csf("composition_id")];?>','receive_details_popup')"><? echo number_format($mrr_qnty,2); ?></a></p></td>
							<?
						}
						else
						{
							?>
                            <td width="80" align="right"><p></p></td>
                            <?
						}
					}
					else
					{
						$mrr_qnty=$mrr_value=0;
						?>
                       	<td width="80" align="right"><p></p></td>
                        <?
					}
					?>
                    <td width="100" align="right"><p><? if($mrr_value>0) echo number_format($mrr_value,2); ?></p></td>
                    <td align="right" width="80"><p><? $short_amt=$btb_lc_amount-$mrr_value; if($short_amt!="") echo number_format($short_amt,2); ?></p></td>
                    <td align="right"><p>
					<?
					//$pine_wo_qnty=$pipe_pi_qnty=$pipe_line 
					$pine_wo_qnty=$wo_pipe_array[$row[csf("wo_id")]][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]];
					$pipe_pi_qnty=$pi_pipe_array[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][$row[csf("color_id")]][$row[csf("yarn_type_id")]][$row[csf("count_id")]][$row[csf("composition_id")]];
					$pipe_line=(($pine_wo_qnty+$pipe_pi_qnty)-$mrr_qnty);
					echo number_format($pipe_line,2); 
					?>
                    </p></td>
                    <?
					/*if($row[csf("wo_id")]>0)
					{
						if(!in_array($row[csf("wo_id")].'*'.$row[csf("prod_id")],$array_check))
						{
							$array_check[]=$row[csf("wo_id")].'*'.$row[csf("prod_id")];
							?>
							<td width="60"  valign="middle" align="center" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo  $row[csf("wo_number_prefix_num")]; ?></p></td>
                            <td width="80"  valign="middle" align="right" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo  number_format($row[csf("wo_qnty")],2); ?></p></td>
							<td width="70"  valign="middle" align="center" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? if($row[csf("wo_date")]!="" && $row[csf("wo_date")]!='0000-00-00') echo change_date_format($row[csf("wo_date")]); ?></p></td>
							<td width="130"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo $supplier_arr[$row[csf("supplier_id")]]; ?></p></td>
							<td width="80" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo number_format($req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]['recv_qnty'],0); ?></p></td>
							<td width="60" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo number_format($recv_rate,2); ?></p></td>
							<td width="100" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo number_format($req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]['recv_amt'],2); ?></p></td>
							<td  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo $unit_of_measurement[$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]['order_uom']]; ?></p></td>
							<?
						}
					}
					else
					{
						?>
						<td width="60"><p></p></td>
                        <td width="80"><p></p></td>
						<td width="70"><p></p></td>
						<td width="130"><p></p></td>
						<td width="80" align="right"><p></p></td>
						<td width="60" align="right"><p></p></td>
						<td width="100" align="right"><p></p></td>
						<td ><p></p></td>
						<?
					}*/
					?>
				</tr>
				<?
				$k++;
            }
            ?>
            </tbody>
        </table>
        </div>
        </div>
    	<br />
        <div style="width:2770px" >
        <?
		
		if($cbo_based_on==3)
		{
			if(!empty($pi_wo_dtls_id_all_arr))
			{
				$pi_wo_dtls_id_all_arr=array_chunk(array_unique($pi_wo_dtls_id_all),999);
				$sql_wo_independ="select d.id as wo_id, d.wo_number_prefix_num, d.wo_date, d.supplier_id, e.id as wo_dtls_id, e.color_name as wo_color, e.yarn_count as wo_count, e.yarn_comp_type1st as wo_yarn_comp_type1st, e.yarn_comp_percent1st as wo_yarn_comp_percent1st, e.yarn_comp_type2nd, e.yarn_comp_percent2nd, e.yarn_type as wo_yarn_type, e.uom as wo_uom, e.supplier_order_quantity as wo_qnty, e.rate as wo_rate, e.amount as wo_amount
			from wo_non_order_info_mst d, wo_non_order_info_dtls e
			where d.id=e.mst_id and d.wo_basis_id=2 and d.item_category=1  $str_cond_independ ";
				$p=1;
				foreach($pi_wo_dtls_id_all_arr as $pi_wo_dtls_id)
				{
					if($p==1) $sql_wo_independ .=" and (e.id in(".implode(',',$pi_wo_dtls_id).")"; else $sql_wo_independ .=" or e.id in(".implode(',',$pi_wo_dtls_id).")";
					$p++;
				}
				$sql_wo_independ .=" ) ";
			}
			
		}
		else
		{
			$sql_wo_independ="select d.id as wo_id, d.wo_number_prefix_num, d.wo_date, d.supplier_id, e.id as wo_dtls_id, e.color_name as wo_color, e.yarn_count as wo_count, e.yarn_comp_type1st as wo_yarn_comp_type1st, e.yarn_comp_percent1st as wo_yarn_comp_percent1st, e.yarn_comp_type2nd, e.yarn_comp_percent2nd, e.yarn_type as wo_yarn_type, e.uom as wo_uom, e.supplier_order_quantity as wo_qnty, e.rate as wo_rate, e.amount as wo_amount
		from wo_non_order_info_mst d, wo_non_order_info_dtls e
		where d.id=e.mst_id and d.wo_basis_id=2 and d.item_category=1  $str_cond_independ ";
		}
		//echo $sql_wo_independ;die;
		$req_result_independ=sql_select($sql_wo_independ);
		if($cbo_based_on==2 || $cbo_based_on==3)
		{
			?>
			<table width="2950"  align="left">
				<tr>
					<td style="font-size:18; font-weight:bold;">Based on Independent WO</td>
				</tr>
			</table>
			<br />
			<table width="2950" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_2"  align="left">
				<thead>
					<tr>
						<th width="30" rowspan="2">Sl</th>
						<th colspan="10">Work Order Details</th>
						<th colspan="12">PI Details</th>
						<th colspan="6">BTB LC Details</th>
						<th colspan="4">Matarials Received Information</th>
					</tr>
					<tr>
						<th width="50">WO No.</th>
						<th width="80">Yarn Color</th>
						<th width="50">Count</th>
						<th width="230">Composition</th>
						<th width="80">Yarn Type</th>
						<th width="50">UOM</th>
						<th width="80">WO Qnty</th>
						<th width="70">WO Rate</th>
						<th width="100">WO Amount</th>
						<th width="150">Supplier</th>
						<th width="100">PI No.</th>
						<th width="70">PI Date</th>
						<th width="70">Last Ship Date</th>
						<th width="80">Yarn Color</th>
						<th width="50">Count</th>
						<th width="230">Composition</th>
						<th width="80">Yarn Type</th>
						<th width="50">UOM</th>
						<th width="80">PI Qnty</th>
						<th width="70">PI Rate</th>
						<th width="100">PI Amount</th>
						<th width="70">Currency</th>
						<th width="70">LC Date</th>
						<th width="100">LC No</th>
						<th width="100">Issuing Bank</th>
						<th width="70">Pay Term</th>
						<th width="80">Tenor</th>
						<th width="100">LC Amount</th>
						<th width="80">MRR Qnty</th>
						<th width="100">MRR Value</th>
						<th width="100">Short Value</th>
                        <th >Pipe Line</th>
					</tr>
				</thead>
			</table>
			<div style="width:2950px; overflow-y:scroll; max-height:200px;font-size:12px; overflow-x:hidden;" id="scroll_body2" align="left">
			<table width="2932" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body2" align="left">
				<tbody>
				<?
				$i=1;
				//var_dump($tem_arr);die;
				$array_check=array();
				foreach($req_result_independ as $row)
				{
					if ($i%2==0)
					$bgcolor="#E9F3FF";
					else
					$bgcolor="#FFFFFF";
					$pine_wo_qnty=$pipe_pi_qnty=$pipe_line="";
					$wo_rate_inde=$req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_amt']/$req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_qnty'];
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
					<td width="30"><? echo $i; ?></td>
					<td width="50" align="center"><p><? echo $row[csf("wo_number_prefix_num")]; ?></p></td>
					<td width="80"><p><? echo $color_arr[$row[csf("wo_color")]]; ?></p></td>
					<td width="50" align="center"><p>&nbsp;<? echo $yarnCount_arr[$row[csf("wo_count")]]; ?></p></td>
					<td width="230"><p>
					<?
					if ($row[csf("yarn_comp_type2nd")]>0) $compo_percent2=$row[csf("yarn_comp_percent2nd")]."%"; else $compo_percent2="";
					echo $composition[$row[csf("wo_yarn_comp_type1st")]]." ".$row[csf("wo_yarn_comp_percent1st")]."% ".$composition[$row[csf("yarn_comp_type2nd")]]." ".$compo_percent2; 
					?></p></td>
					<td width="80"><p><? echo $yarn_type[$row[csf("wo_yarn_type")]]; ?></p></td>
					<td width="50"><p><? echo $unit_of_measurement[$row[csf("wo_uom")]]; ?></p></td>
					<td width="80" align="right"><p><? echo number_format($row[csf("wo_qnty")],0); ?></p></td>
					<td width="70" align="right"><p><? echo number_format($row[csf("wo_rate")],2); ?></p></td>
					<td width="100" align="right"><p><? echo number_format($row[csf("wo_amount")],2); ?></p></td>
				   
					<td width="150"><p><? echo $supplier_arr[$row[csf("supplier_id")]]; ?></p></td>
					<td width="100"><p><? $pi_num_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_number"]," , "))); echo $pi_num_arr[0]; ?></p></td>
					<td width="70"><p>&nbsp;
					<? 
					$pi_date_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["pi_date"]," , "))); 
					if($pi_date_arr[0]!="" && $pi_date_arr[0]!="0000-00-00") echo change_date_format($pi_date_arr[0]); 
					?></p></td>
					<td width="70"><p>&nbsp;
					<? 
					$pi_last_ship_date_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["last_shipment_date"]," , "))); 
					if($pi_last_ship_date_arr[0]!="" && $pi_last_ship_date_arr[0]!="0000-00-00") echo change_date_format($pi_last_ship_date_arr[0]); 
					?></p></td>
					<td width="80"><p><? echo  $color_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["color_id"]]; ?></p></td>
					<td width="50"><p>&nbsp;<? echo  $yarnCount_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["count_name"]]; ?></p></td>
					<td width="230"><p>
					<?
					if($pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item2"]>0) $com_percent2=$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_comp_percent2nd"]."%"; else $com_percent2="";
					if($pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item1"]>0) $com_percent=$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_percentage1"]."%"; else $com_percent="";
					echo  $composition[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item1"]]." ".$com_percent." ".$composition[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_composition_item2"]]." ".$com_percent2;  
					?></p></td>
					<td width="80"><p><? echo  $yarn_type[$pi_data_arr[$row[csf("wo_dtls_id")]]["yarn_type"]]; ?></p></td>
					<td width="50"><p><? echo  $unit_of_measurement[$pi_data_arr[$row[csf("wo_dtls_id")]]["uom"]]; ?></p></td>
					<td width="80" align="right"><p><? $pi_qnty=$pi_data_arr[$row[csf("wo_dtls_id")]]["quantity"]; echo  number_format($pi_qnty,0); ?></p></td>
					<td width="70" align="right"><p><? $pi_rate=$pi_data_arr[$row[csf("wo_dtls_id")]]["rate"]; echo  number_format($pi_rate,2); ?></p></td>
					<td width="100" align="right"><p><? $pi_amt=$pi_data_arr[$row[csf("wo_dtls_id")]]["amount"]; echo  number_format($pi_amt,2); ?></p></td>
					<td width="70"><p><? $pi_curency_arr=array_unique(explode(",",chop($pi_data_arr[$row[csf("wo_dtls_id")]]["currency_id"]," , "))); echo  $currency[$pi_curency_arr[0]]; ?></p></td>
					<td width="70"><p>&nbsp;
					<? 
					$btb_lc_date_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_date"]," , "))); 
					if($btb_lc_date_arr[0]!="" && $btb_lc_date_arr[0]!="0000-00-00") echo change_date_format($btb_lc_date_arr[0]); 
					?></p></td>
					<td width="100"><p><? $btb_lc_no_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_number"]," , "))); echo $btb_lc_no_arr[0];  ?></p></td>

					<td width="100"><p><? $btb_issue_bank_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["issuing_bank_id"]," , "))); echo $bank_arr[$btb_issue_bank_arr[0]];  ?></p></td>
					<td width="70"><p><? $btb_pay_tarm_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["payterm_id"]," , "))); echo $pay_term[$btb_pay_tarm_arr[0]];  ?></p></td>
					<td width="80"><p><? $btb_tenor_arr=array_unique(explode(",",chop($btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["tenor"]," , "))); if($btb_tenor_arr[0]!="") echo $btb_tenor_arr[0]. " Days";  ?></p></td>
					<td width="100" align="right"><p><? $btb_lc_amount=$btb_data_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]]["lc_value"]; echo number_format($btb_lc_amount,2); ?></p></td>
                    <?
					
					if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_qnty']!="") $mrr_qnty=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_qnty']; 
					else $mrr_qnty=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_qnty'];
					if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_amt']!="") $mrr_value=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_amt']; 
					else $mrr_value=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['recv_amt'];
					
					if($req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['booking_id']!="")
					{
						$booking_id=$req_wo_recv_arr[$row[csf("wo_id")]][2][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['booking_id'];
						$receive_basis=2;
					}
					else
					{
						$booking_id=$req_wo_recv_arr[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][1][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]]['booking_id'];
						$receive_basis=1;
					}
					
					if($mrr_qnty>0)
					{
						?>
						<td width="80" align="right"><p><a href="##" onclick="fn_mrr_details('<? echo $booking_id;?>','<? echo $receive_basis;?>','<? echo $row[csf("wo_color")];?>','<? echo $row[csf("wo_yarn_type")];?>','<? echo $row[csf("wo_count")];?>','<? echo $row[csf("wo_yarn_comp_type1st")];?>','receive_details_popup')"><? echo number_format($mrr_qnty,2);?> </a></p></td>
						<?
					}
					else
					{
						?>
						<td width="80" align="right"></td>
						<?
					}
					?>
					<td width="100" align="right"><p> <? echo number_format($mrr_value,2); ?></p></td>
					<td align="right" width="100"><p><? $short_amt=$btb_lc_amount-$mrr_value; echo number_format($short_amt,2); ?></p></td>
                    <td align="right"><p>
					<?
					//$pine_wo_qnty=$pipe_pi_qnty=$pipe_line 
					$pine_wo_qnty=$wo_pipe_array[$row[csf("wo_id")]][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]];
					$pipe_pi_qnty=$pi_pipe_array[$pi_data_arr[$row[csf("wo_dtls_id")]]["pi_id"]][$row[csf("wo_color")]][$row[csf("wo_yarn_type")]][$row[csf("wo_count")]][$row[csf("wo_yarn_comp_type1st")]];
					$pipe_line=(($pine_wo_qnty+$pipe_pi_qnty)-$mrr_qnty);
					echo number_format($pipe_line,2); 
					?>
                    </p></td>
					</tr>
					<?
					$k++;
					$i++;
				}
				?>
				</tbody>
			</table>
			</div>
			<?
		}
		?>
    </div>
    <br />
    <div style="width:2030px" >
    <?
	if($cbo_based_on==3)
    {
    	$sql_independent_pi="select a.id as pi_id, a.supplier_id as pi_suplier, a.pi_number, a.pi_date, a.last_shipment_date, a.currency_id, b.work_order_id, b.work_order_dtls_id, b.color_id, b.count_name, b.yarn_composition_item1, b.yarn_composition_percentage1, b.yarn_composition_item2, b.yarn_composition_percentage2, b.yarn_type, b.uom, b.quantity, b.rate, b.amount from com_pi_master_details a, com_pi_item_details b where a.pi_basis_id=2 and a.item_category_id=1 and a.id=b.pi_id and a.status_active=1 and b.status_active=1 $pi_cond";
    	$req_result_pi_independ=sql_select($sql_independent_pi);
	}
		//echo $sql_independent_pi;die;
	if($cbo_based_on==3)
	{
		?>
		<table width="2150"  align="left">
			<tr>
				<td style="font-size:18; font-weight:bold;">Based on Independent PI</td>
			</tr>
		</table>
		<br />
		<table width="2150" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_3"  align="left">
			<thead>
				<tr>
					<th width="30" rowspan="2">Sl</th>
					<th colspan="14">PI Details</th>
					<th colspan="6">BTB LC Details</th>
					<th colspan="4">Matarials Received Information</th>
				</tr>
				<tr>
					<th width="150">Supplier</th>
					<th width="100">PI No.</th>
					<th width="70">PI Date</th>
					<th width="70">Last Ship Date</th>
					<th width="80">Yarn Color</th>
					<th width="50">Count</th>
					<th width="230">Composition</th>
					<th width="80">Yarn Type</th>
					<th width="50">UOM</th>
					<th width="80">PI Qnty</th>
					<th width="70">PI Rate</th>
					<th width="100">PI Amount</th>
					<th width="70">Currency</th>
					<th width="70">LC Date</th>
					<th width="100">LC No</th>
					<th width="100">Issuing Bank</th>
					<th width="70">Pay Term</th>
					<th width="80">Tenor</th>
					<th width="100">LC Amount</th>
					<th width="80">MRR Qnty</th>
					<th width="100">MRR Value</th>
					<th width="100">Short Value</th>
                    <th >Pipe Line</th>
				</tr>
			</thead>
		</table>
		<div style="width:2150px; overflow-y:scroll; max-height:200px;font-size:12px; overflow-x:hidden;" id="scroll_body3" align="left">
		<table width="2132" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body3" align="left">
			<tbody>
			<?
			$i=1;
			//var_dump($tem_arr);die;
			$array_check=array();
			foreach($req_result_pi_independ as $row)
			{
				if ($i%2==0)
				$bgcolor="#E9F3FF";
				else
				$bgcolor="#FFFFFF";
				$pipe_pi_qnty=$pipe_line="";
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
                    <td width="30"><? echo $i; ?></td>
                    <td width="150"><p><? echo $supplier_arr[$row[csf("pi_suplier")]]; ?></p></td>
                    <td width="100"><p><? echo $row[csf("pi_number")]; ?></p></td>
                    <td width="70"><p>&nbsp;
                    <? 
                    if($row[csf("pi_date")]!="" && $row[csf("pi_date")]!="0000-00-00") echo change_date_format($row[csf("pi_date")]); 
                    ?></p></td>
                    <td width="70"><p>&nbsp;
                    <? 
                    if($row[csf("last_shipment_date")]!="" && $row[csf("last_shipment_date")]!="0000-00-00") echo change_date_format($row[csf("last_shipment_date")]); 
                    ?></p></td>
                    <td width="80"><p><? echo $color_arr[$row[csf("color_id")]]; ?></p></td>
                    <td width="50"><p>&nbsp;<? echo $yarnCount_arr[$row[csf("count_name")]]; ?></p></td>
                    <td width="230"><p>
                    <? 
                    if($row[csf("yarn_composition_item2")]>0) $comp_percent2=$row[csf("yarn_composition_percentage2")]."%"; else $comp_percent2="";
                    echo $composition[$row[csf("yarn_composition_item1")]]." ".$row[csf("yarn_composition_percentage1")]."% ".$composition[$row[csf("yarn_composition_item2")]]; 
                    ?></p></td>
                    <td width="80"><p><? echo $yarn_type[$row[csf("yarn_type")]];?></p></td>
                    <td width="50"><p><? echo $unit_of_measurement[$row[csf("uom")]];?></p></td>
                    <td width="80" align="right"><p><? echo  number_format($row[csf("quantity")],0); ?> </p></td>
                    <td width="70" align="right"><p><? echo  number_format($row[csf("rate")],2); ?> </p></td>
                    <td width="100" align="right"><p><? echo number_format($row[csf("amount")],2); ?> </p></td>
                    <td width="70"><p><? echo $currency[$row[csf("currency_id")]]; ?></p></td>
                    <td width="70"><p>&nbsp;
                    <? 
                    $btb_lc_date_arr=array_unique(explode(",",chop($btb_data_arr[$row[csf("pi_id")]]["lc_date"]," , "))); 
                    if($btb_lc_date_arr[0]!="" && $btb_lc_date_arr[0]!="0000-00-00") echo change_date_format($btb_lc_date_arr[0]); 
                    ?> </p></td>
                    <td width="100"><p><? $btb_lc_no_arr=array_unique(explode(",",chop($btb_data_arr[$row[csf("pi_id")]]["lc_number"]," , "))); echo $btb_lc_no_arr[0];  ?></p></td>
    
                    <td width="100"><p><? $btb_issue_bank_arr=array_unique(explode(",",chop($btb_data_arr[$row[csf("pi_id")]]["issuing_bank_id"]," , "))); echo $bank_arr[$btb_issue_bank_arr[0]];  ?></p></td>
                    <td width="70"><p><? $btb_pay_tarm_arr=array_unique(explode(",",chop($btb_data_arr[$row[csf("pi_id")]]["payterm_id"]," , "))); echo $btb_pay_tarm_arr[0];  ?></p></td>
                    <td width="80"><p><? $btb_tenor_arr=array_unique(explode(",",chop($btb_data_arr[$row[csf("pi_id")]]["tenor"]," , "))); echo $pay_term[$btb_tenor_arr[0]];  ?></p></td>
                    <td width="100" align="right"><p><? $btb_lc_amount=$btb_data_arr[$row[csf("pi_id")]]["lc_value"]; echo number_format($btb_lc_amount,2); ?> </p></td>
                    <?
                    $mrr_qnty=0;
                    //$mrr_qnty=$req_wo_recv_arr[$row[csf("pi_id")]][1]['recv_qnty'];
                    
                    $mrr_qnty=$req_wo_recv_arr[$row[csf("pi_id")]][1][$row[csf("color_id")]][$row[csf("yarn_type")]][$row[csf("count_name")]][$row[csf("yarn_composition_item1")]]['recv_qnty'];
                    $mrr_value=0;
                    //$mrr_value=$req_wo_recv_arr[$row[csf("pi_id")]][1]['recv_amt'];
                    $mrr_value=$req_wo_recv_arr[$row[csf("pi_id")]][1][$row[csf("color_id")]][$row[csf("yarn_type")]][$row[csf("count_name")]][$row[csf("yarn_composition_item1")]]['recv_amt'];
                    $pi_id_ref=$req_wo_recv_arr[$row[csf("pi_id")]][1][$row[csf("color_id")]][$row[csf("yarn_type")]][$row[csf("count_name")]][$row[csf("yarn_composition_item1")]]['booking_id'];
                    $receive_basis=1;
                    ?>
                    <td width="80" align="right"><p><a href="##" onclick="fn_mrr_details('<? echo $pi_id_ref;?>','<? echo $receive_basis;?>','<? echo $row[csf("color_id")];?>','<? echo $row[csf("yarn_type")];?>','<? echo $row[csf("count_name")];?>','<? echo $row[csf("yarn_composition_item1")];?>','receive_details_popup')"><? echo number_format($mrr_qnty,2); ?></a></p></td>
                    <td width="100" align="right"><p><? echo number_format($mrr_value,2);?></p></td>
                    <td align="right"><p><? $short_amt=$btb_lc_amount-$mrr_value; echo number_format($short_amt,2); ?></p></td>
                	<td align="right"><p>
					<?
					//$pipe_pi_qnty=$pipe_line 
					$pipe_pi_qnty=$pi_pipe_array[$row[csf("pi_id")]][$row[csf("color_id")]][$row[csf("yarn_type")]][$row[csf("count_name")]][$row[csf("yarn_composition_item1")]];
					$pipe_line=($pipe_pi_qnty-$mrr_qnty);
					echo number_format($pipe_line,2); 
					?>
                    </p></td>
				</tr>
				<?
				$k++;
				$i++;
			}
			?>
			</tbody>
		</table>
		</div>
		<?
	}
    ?>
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
	echo "$total_data####$filename####$cbo_based_on";
	exit();
}


if($action=="receive_details_popup")
{
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	//echo $color_id."&&".$yarn_type."&&".$count_id."&&".$composition;die;
	?>
    	<div style="width:520px;">
    	<table width="500" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_pop">
        	<thead>
            	<tr>
                	<th width="30">SL</th>
                    <th width="120">WO/PI No</th>
                    <th width="130">MRR No.</th>
                    <th width="70">Receive Date</th>
                    <th width="50">UOM</th>
                    <th>Receive Qty</th>
                </tr>
            </thead>
        </table>
        <div style="width:520px; overflow-y:scroll; max-height:200px;font-size:12px; overflow-x:hidden;" id="scroll_body_pop" >
        <table width="500" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body_pop">
        	<tbody>
            <?
			$wo_num_arr=return_library_array( "select id, wo_number from wo_non_order_info_mst",'id','wo_number');
			$pi_num_arr=return_library_array( "select id, pi_number from  com_pi_master_details",'id','pi_number');
			
			//echo "select a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date, max(b.cons_uom) as cons_uom, sum(b.cons_quantity) as mrr_qnty from inv_receive_master a, inv_transaction b where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.receive_basis=$book_basis and a.booking_id=$booking_id and a.receive_basis in(1,2) group by a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date";
			/*echo "select a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date, max(b.cons_uom) as cons_uom, sum(b.cons_quantity) as mrr_qnty 
			from inv_receive_master a, inv_transaction b, product_details_master c
			where a.id=b.mst_id and b.prod_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.receive_basis=$book_basis and a.booking_id=$booking_id and c.color=$color_id and c.yarn_type=$yarn_type and c.yarn_count_id=$count_id and c.yarn_comp_type1st=$composition 
			group by a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date";*/
			
			$rcv_sql=sql_select("select a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date, max(b.cons_uom) as cons_uom, sum(b.cons_quantity) as mrr_qnty 
			from inv_receive_master a, inv_transaction b, product_details_master c
			where a.id=b.mst_id and b.prod_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.receive_basis=$book_basis and a.booking_id=$booking_id and c.color=$color_id and c.yarn_type=$yarn_type and c.yarn_count_id=$count_id and c.yarn_comp_type1st=$composition 
			group by a.id, a.recv_number, a.receive_basis, a.booking_id, a.receive_date");
			
			$k=1;
			foreach($rcv_sql as $row)
			{
				if ($k%2==0)
				$bgcolor="#E9F3FF";
				else
				$bgcolor="#FFFFFF";
				?>
            	<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
                	<td width="30" align="center"><? echo $k; ?></td>
                    <?
					$wo_pi_no="";
					if($row[csf("receive_basis")]==1)
					{
						$wo_pi_no=$pi_num_arr[$row[csf("booking_id")]];
					}
					else
					{
						$wo_pi_no=$wo_num_arr[$row[csf("booking_id")]];
					}
					?>
                    <td width="120"><p><? echo $wo_pi_no; ?></p></td>
                    <td width="130"><p><? echo $row[csf("recv_number")]; ?></p></td>
                    <td align="center" width="70"><p>&nbsp;<? if($row[csf("receive_date")]!="" && $row[csf("receive_date")]!="0000-00-00") echo change_date_format($row[csf("receive_date")]); ?></p></td>
                    <td  align="center" width="50"><p><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("mrr_qnty")],2); $total_mrr_qnty+=$row[csf("mrr_qnty")]; ?></p></td>
                </tr>
                <?
				$k++;
			}
			?>
            </tbody>
            <tfoot>
            	<tr>
                	<th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th>Total</th>
                    <th><? echo number_format($total_mrr_qnty,2); ?></th>
                </tr>
            </tfoot>
        </table>
        </div>
        </div>
        <script>setFilterGrid("table_body_pop",-1);</script>
    <?
	exit();
}
	disconnect($con);
?>


