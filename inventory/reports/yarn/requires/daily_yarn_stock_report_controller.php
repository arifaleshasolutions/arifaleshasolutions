<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------

if ($action=="load_drop_down_store")
{	
	$data=explode("**",$data);
	if($data[1]==2) $disable=1; else $disable=0; 
	echo create_drop_down( "cbo_store_name", 100, "select a.id,a.store_name from lib_store_location a,lib_store_location_category b where a.id=b.store_location_id and  a.status_active=1 and a.is_deleted=0 and a.company_id=$data[0] and b.category_type in(1)  order by a.store_name","id,store_name", 1, "-- All Store--", 0, "",$disable );  	 
	exit();
}

//load drop down supplier
if ($action=="load_drop_down_supplier")
{	  
	echo create_drop_down( "cbo_supplier", 120, "select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$data' and b.party_type =2 and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name","id,supplier_name",0, "-- Select --", 0, "",0 );  	 
	exit();
}

if ($action=="eval_multi_select")
{
 	echo "set_multiselect('cbo_supplier','0','0','','0');\n";
	exit();
}

if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$companyArr = return_library_array("select id,company_name from lib_company","id","company_name"); 
	$companyArr[0]="All Company";
	$supplierArr = return_library_array("select id, short_name from lib_supplier","id","short_name"); 
	$yarn_count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$color_name_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$buy_short_name_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	
	if($db_type==0) 
	{
		$exchange_rate=return_field_value("conversion_rate","currency_conversion_rate","currency=2 and status_active=1 and is_deleted=0 order by id DESC limit 0,1");
		$from_date=change_date_format($from_date,'yyyy-mm-dd');
		$to_date=change_date_format($to_date,'yyyy-mm-dd');
	}
	else if($db_type==2) 
	{
		$exchange_rate=return_field_value("conversion_rate","(SELECT conversion_rate FROM currency_conversion_rate where currency=2 and status_active=1 and is_deleted=0 ORDER BY id DESC)","ROWNUM = 1");
		$from_date=change_date_format($from_date,'','',1);
		$to_date=change_date_format($to_date,'','',1);
	}
	else  
	{
		$from_date=""; $to_date=""; $exchange_rate=1;
	}
	
	$txt_lot_no=trim($txt_lot_no);
	$txt_composition=trim($txt_composition);

	$search_cond="";

	if($cbo_dyed_type==0) $search_cond .= ""; 
	else if($cbo_dyed_type==1) $search_cond .= " and c.receive_purpose=2"; 
	else if($cbo_dyed_type==2) $search_cond .= " and c.receive_purpose!=2";
	
	if($cbo_yarn_type==0) $search_cond .= ""; else $search_cond .= " and a.yarn_type in ($cbo_yarn_type)";
	if($txt_count=="") $search_cond .= ""; else $search_cond .= " and a.yarn_count_id in($txt_count)";
	if($txt_lot_no=="") $search_cond .= ""; else $search_cond .= " and a.lot='$txt_lot_no'";
	if($value_with==0) $search_cond .=""; else $search_cond .= "  and a.current_stock>0";
	if($cbo_supplier==0) $search_cond .=""; else $search_cond .= "  and a.supplier_id in($cbo_supplier)";
	if($txt_composition=="") $search_cond .= ""; else $search_cond .= " and a.product_name_details like '%$txt_composition%'";
	
	if($show_val_column==1) 
	{
		$value_width=300;
		$span=3;
		$column='<th rowspan="2" width="90">Avg. Rate (Tk)</th><th rowspan="2" width="110">Stock Value</th><th rowspan="2" width="100">Stock Value (USD)</th>';
	}
	else 
	{
		$value_width=0;
		$span=0;
		$column='';
	}
	
	if($store_wise==1) 
	{
		if($store_name==0) $store_cond .=""; else $store_cond .= " and a.store_id=$store_name";
		$table_width='2510'+$value_width;
		$colspan='28'+$span;
		
		if($db_type==0) $select_field="group_concat(distinct(a.store_id))";
		else if($db_type==2) $select_field="listagg(a.store_id,',') within group (order by a.store_id)";
		
		$store_arr=return_library_array("select id, store_name from lib_store_location",'id','store_name');
	}
	else
	{
		$select_field="0";
		$table_width='2610'+$value_width;
		$colspan='29'+$span;
	}
	
	if($cbo_company_name==0)
	{
		$company_cond="";
		$nameArray=sql_select("select allocation from variable_settings_inventory where item_category_id=1 and variable_list=18 and status_active=1 and is_deleted=0");
	}
	else
	{
		$company_cond= " and a.company_id=$cbo_company_name";
		$nameArray=sql_select("select allocation from variable_settings_inventory where company_name=$cbo_company_name and item_category_id=1 and variable_list=18 and status_active=1 and is_deleted=0");
	}
	$allocated_qty_variable_settings=$nameArray[0][csf('allocation')];
	//$allocated_qty_variable_settings=0;
	
	$receive_array=array();
	$sql_receive="Select a.prod_id, $select_field as store_id, max(a.weight_per_bag) as weight_per_bag, max(a.weight_per_cone) as weight_per_cone,
		sum(case when a.transaction_type in (1,4) and a.transaction_date<'".$from_date."' then a.cons_quantity else 0 end) as rcv_total_opening,
		sum(case when a.transaction_type in (1) and c.receive_purpose<>5 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as purchase,
		sum(case when a.transaction_type in (1) and c.receive_purpose=5 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as rcv_loan,
		sum(case when a.transaction_type=4 and c.knitting_source=1 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as rcv_inside_return,
		sum(case when a.transaction_type=4 and c.knitting_source!=1 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as rcv_outside_return 
		from inv_transaction a, inv_receive_master c where a.mst_id=c.id and a.transaction_type in (1,4) and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $company_cond $store_cond group by a.prod_id";
	$result_sql_receive = sql_select($sql_receive);
	foreach($result_sql_receive as $row)
	{
		$receive_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
		$receive_array[$row[csf("prod_id")]]['rcv_total_opening']=$row[csf("rcv_total_opening")];
		$receive_array[$row[csf("prod_id")]]['purchase']=$row[csf("purchase")];
		$receive_array[$row[csf("prod_id")]]['rcv_loan']=$row[csf("rcv_loan")];
		$receive_array[$row[csf("prod_id")]]['rcv_inside_return']=$row[csf("rcv_inside_return")];
		$receive_array[$row[csf("prod_id")]]['rcv_outside_return']=$row[csf("rcv_outside_return")];
		$receive_array[$row[csf("prod_id")]]['weight_per_bag']=$row[csf("weight_per_bag")];
		$receive_array[$row[csf("prod_id")]]['weight_per_cone']=$row[csf("weight_per_cone")];
	}
	
	unset($result_sql_receive);
			
	$issue_array=array();
	$sql_issue="select a.prod_id, $select_field as store_id,
		sum(case when a.transaction_type in (2,3) and a.transaction_date<'".$from_date."' then a.cons_quantity else 0 end) as issue_total_opening,
		sum(case when a.transaction_type=2 and c.knit_dye_source=1 and c.issue_purpose<>5 and a.transaction_date  between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as issue_inside,
		sum(case when a.transaction_type=2 and c.knit_dye_source!=1 and c.issue_purpose<>5 and a.transaction_date  between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as issue_outside,
		sum(case when a.transaction_type=3 and c.entry_form=8 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as rcv_return,
		sum(case when a.transaction_type=2 and c.issue_purpose=5 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as issue_loan		
		from inv_transaction a, inv_issue_master c
		where a.mst_id=c.id and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $store_cond group by a.prod_id";
	$result_sql_issue=sql_select($sql_issue);
	foreach($result_sql_issue as $row)
	{
		$issue_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
		$issue_array[$row[csf("prod_id")]]['issue_total_opening']=$row[csf("issue_total_opening")];
		$issue_array[$row[csf("prod_id")]]['issue_inside']=$row[csf("issue_inside")];
		$issue_array[$row[csf("prod_id")]]['issue_outside']=$row[csf("issue_outside")];
		$issue_array[$row[csf("prod_id")]]['rcv_return']=$row[csf("rcv_return")];
		$issue_array[$row[csf("prod_id")]]['issue_loan']=$row[csf("issue_loan")];
	}
	
	unset($result_sql_issue);
	
	$transfer_qty_array=array();
	$sql_transfer="select a.prod_id,
	 	sum(case when a.transaction_type=6 and a.transaction_date<'".$from_date."' then a.cons_quantity else 0 end) as trans_out_total_opening,
		sum(case when a.transaction_type=5 and a.transaction_date<'".$from_date."' then a.cons_quantity else 0 end) as trans_in_total_opening,
		sum(case when a.transaction_type=6 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as transfer_out_qty,
		sum(case when a.transaction_type=5 and a.transaction_date between '".$from_date."' and '".$to_date."' then a.cons_quantity else 0 end) as transfer_in_qty 
		from inv_transaction a, inv_item_transfer_mst c where a.mst_id=c.id and a.transaction_type in (5,6) and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.transfer_criteria=1 and c.is_deleted=0 $store_cond group by a.prod_id";
	$result_sql_transfer = sql_select($sql_transfer);
	foreach($result_sql_transfer as $transRow)
	{
		$transfer_qty_array[$transRow[csf("prod_id")]]['transfer_out_qty']=$transRow[csf("transfer_out_qty")];
		$transfer_qty_array[$transRow[csf("prod_id")]]['transfer_in_qty']=$transRow[csf("transfer_in_qty")];
		$transfer_qty_array[$transRow[csf("prod_id")]]['trans_out_total_opening']=$transRow[csf("trans_out_total_opening")];
		$transfer_qty_array[$transRow[csf("prod_id")]]['trans_in_total_opening']=$transRow[csf("trans_in_total_opening")];
	} 
	//var_dump($transfer_qty_array);
	unset($result_sql_transfer);
	
	if($db_type==0)
	{
		$yarn_allo_sql=sql_select("select product_id, group_concat(buyer_id) as buyer_id, group_concat(allocate_qnty) as allocate_qnty from com_balk_yarn_allocate where status_active=1 group by product_id");
		//LISTAGG(CAST( a.lc_sc_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.lc_sc_id) as lc_id
	}
	else if($db_type==2)
	{
		$yarn_allo_sql=sql_select("select product_id, LISTAGG(CAST(buyer_id as VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY buyer_id) as buyer_id, LISTAGG(CAST(allocate_qnty AS VARCHAR(4000)),',') WITHIN GROUP(ORDER BY allocate_qnty) as allocate_qnty from com_balk_yarn_allocate where status_active=1 group by product_id");
	}
	$yarn_allo_arr=array();
	foreach($yarn_allo_sql as $row)
	{
		$yarn_allo_arr[$row[csf("product_id")]]['product_id']=$row[csf("product_id")];
		$yarn_allo_arr[$row[csf("product_id")]]['buyer_id']=implode(",",array_unique(explode(",",$row[csf("buyer_id")])));
		$yarn_allo_arr[$row[csf("product_id")]]['allocate_qnty']=implode(",",array_unique(explode(",",$row[csf("allocate_qnty")])));
	}
	
	unset($yarn_allo_sql);
	
	if($type==1)
	{
		$date_array=array();
		$returnRes_date="select prod_id, min(transaction_date) as min_date, max(transaction_date) as max_date from inv_transaction where is_deleted=0 and status_active=1 and item_category=1 group by prod_id";
		$result_returnRes_date = sql_select($returnRes_date);
		foreach($result_returnRes_date as $row)	
		{
			$date_array[$row[csf("prod_id")]]['min_date']=$row[csf("min_date")];
			$date_array[$row[csf("prod_id")]]['max_date']=$row[csf("max_date")];
		}
		
		//var_dump($date_array);
		if($cbo_dyed_type==0)
		{	
			$sql="select a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit from product_details_master a
		where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit order by a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.id"; 
		}
		else
		{
			$sql="select a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit from product_details_master a, inv_transaction b, inv_receive_master c
		where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type=1 $company_cond $search_cond group by a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit order by a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd,a.yarn_type,a.id"; 	
		}
		//echo $sql;die;//echo count($result);
		$result = sql_select($sql);	
		$i=1;
		ob_start();	
		?>
		<div> 
            <table width="<? echo $table_width; ?>" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
                <thead>
                    <tr class="form_caption" style="border:none;">
                        <td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:16px; font-weight:bold" >Daily Yarn Stock </td> 
                    </tr>
                    <tr style="border:none;">
                        <td colspan="<? echo $colspan; ?>" align="center" style="border:none; font-size:14px;">
                            Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:12px; font-weight:bold">
                            <? if($from_date!="" && $to_date!="") echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th rowspan="2" width="30">SL</th>
                        <th rowspan="2" width="120">Company Name</th>
                        <th colspan="7">Description</th>
                        <th rowspan="2" width="100">Wgt. Bag/Cone</th>
                        <th rowspan="2" width="110">Opening Stock</th>
                        <th colspan="6">Receive</th>
                        <th colspan="6">Delivery</th>
                        <th rowspan="2" width="100">Stock In Hand</th>
                        <? 
							echo $column;
							if($store_wise==1)
							{
								echo '<th rowspan="2" width="100">Store Name</th>';
							}
							else
							{
								echo '<th rowspan="2" width="100">Allocated to Order</th>';
								echo '<th rowspan="2" width="100">Un Allocated Qty.</th>';
							}
						?>
                        <th rowspan="2" width="50">Age (Days)</th>
                        <th rowspan="2" width="50">DOH</th>
                        <th rowspan="2">Remarks</th>
                    </tr> 
                    <tr>                         
                        <th width="60">Prod.ID</th>
                        <th width="60">Count</th>
                        <th width="100">Composition</th>
                        <th width="100">Yarn Type</th>
                        <th width="80">Color</th>
                        <th width="100">Lot</th>
                        <th width="80">Supplier</th>
                        <th width="90">Purchase</th>
                        <th width="90">Inside Return</th> 
                        <th width="90">Outside Return</th>
                        <th width="90">Transfer In</th>
                        <th width="90">Loan</th>
                        <th width="100">Total Received</th>
                        <th width="90">Inside</th>
                        <th width="90">Outside</th>
                        <th width="90">Receive Return</th>
                        <th width="90">Transfer Out</th>
                        <th width="90">Loan</th>
                        <th width="100">Total Delivery</th> 
                    </tr> 
                </thead>
			</table>  
			<div style="width:<? echo $table_width+20; ?>px; overflow-y:scroll; max-height:350px" id="scroll_body" > 
				<table width="<? echo $table_width; ?>" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body">   
					<?
                    $tot_stock_value=0;
                    foreach($result as $row)
                    {
                        $ageOfDays = datediff("d",$date_array[$row[csf("id")]]['min_date'],date("Y-m-d"));
                        $daysOnHand = datediff("d",$date_array[$row[csf("id")]]['max_date'],date("Y-m-d"));
                        
                        $compositionDetails = $composition[$row[csf("yarn_comp_type1st")]]." ".$row[csf("yarn_comp_percent1st")]."%\n";
                        if($row[csf("yarn_comp_type2nd")]!=0) $compositionDetails.=$composition[$row[csf("yarn_comp_type2nd")]]." ".$row[csf("yarn_comp_percent2nd")]."%";
                        $transfer_in_qty=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
						$transfer_out_qty=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
						
						$trans_out_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_out_total_opening'];
						$trans_in_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_in_total_opening'];
						
                        $openingBalance = ($receive_array[$row[csf("id")]]['rcv_total_opening']+$trans_in_total_opening)-($issue_array[$row[csf("id")]]['issue_total_opening']+$trans_out_total_opening);
                        
                        $totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan']+$transfer_in_qty;
                        $totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan']+$transfer_out_qty;
						
                        $stockInHand=$openingBalance+$totalRcv-$totalIssue;
                       
                        //subtotal and group-----------------------
                        $check_string=$row[csf("yarn_count_id")].$compositionDetails.$row[csf("yarn_type")];
                        
                        if((($get_upto==1 && $ageOfDays>$txt_days) || ($get_upto==2 && $ageOfDays<$txt_days) || ($get_upto==3 && $ageOfDays>=$txt_days) || ($get_upto==4 && $ageOfDays<=$txt_days) || ($get_upto==5 && $ageOfDays==$txt_days) || $get_upto==0) && (($get_upto_qnty==1 && $stockInHand>$txt_qnty) || ($get_upto_qnty==2 && $stockInHand<$txt_qnty) || ($get_upto_qnty==3 && $stockInHand>=$txt_qnty) || ($get_upto_qnty==4 && $stockInHand<=$txt_qnty) || ($get_upto_qnty==5 && $stockInHand==$txt_qnty) || $get_upto_qnty==0))
                        {
                            if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF"; 
                                                
                            if( !in_array($check_string,$checkArr) )
                            {
                                $checkArr[$i]=$check_string;
                                if($i>1)
                                {
                                ?>
                                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                                        <td colspan="10" align="right">Sub Total</td>
                                        <td width="110" align="right"><? echo number_format($total_opening_balance,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_purchase,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_inside_return,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_outside_return,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_transfer_in_qty,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_rcv_loan,2); ?></td>
                                        <td width="100" align="right"><? echo number_format($total_total_rcv,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_issue_inside,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_issue_outside,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_receive_return,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_transfer_out_qty,2); ?></td>
                                        <td width="90" align="right"><? echo number_format($total_issue_loan,2); ?></td>
                                        <td width="100" align="right"><? echo number_format($total_total_delivery,2); ?></td> 
                                        <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                                        <?
                                            if($show_val_column==1) 
                                            {
                                                echo '<td width="90" align="right">&nbsp;</td>';
                                                echo '<td width="110" align="right">'.number_format($sub_stock_value,2).'</td>';
												echo '<td width="100" align="right">'.number_format($sub_stock_value_usd,2).'</td>';
                                            }
                                            if($store_wise==1) 
                                            {
                                                echo '<td width="100">&nbsp;</td>';
                                            }
                                            else
                                            {
                                                if($allocated_qty_variable_settings==1) 
                                                {
                                                    echo '<td width="100" align="right">'.number_format($total_alocatted,2).'</td>';
                                                    echo '<td width="100" align="right">'.number_format($total_free_stock,2).'</td>';
                                                }
                                                else 
                                                {
                                                    echo '<td width="100" align="right">&nbsp;</td>';
                                                    echo '<td width="100" align="right">&nbsp;</td>';
                                                }
                                            } 
                                        ?> 
                                        <td width="50" align="right">&nbsp;</td> 
                                        <td width="50" align="right">&nbsp;</td> 
                                        <td width="" align="right"></td> 
                                    </tr>
                                <?
                                    $total_opening_balance=0;
                                    $total_purchase=0;
                                    $total_inside_return=0;
                                    $total_outside_return=0;
                                    $total_rcv_loan=0;
                                    $total_total_rcv=0;
                                    $total_issue_inside=0;
                                    $total_issue_outside=0;
                                    $total_receive_return=0;
                                    $total_issue_loan=0;
                                    $total_total_delivery=0;
                                    $total_stock_in_hand=0;
                                    $total_alocatted=0;
                                    $total_free_stock=0;
                                    $sub_stock_value=0;
									$sub_stock_value_usd=0;
									$total_transfer_out_qty=0;
									$total_transfer_in_qty=0;
                                }
                            }

                            ?>                                 
                            <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                                <td width="30"><? echo $i; ?></td>		
                                <td width="120"><p><? echo $companyArr[$row[csf("company_id")]]; ?>&nbsp;</p></td>						
                                <td width="60"><? echo $row[csf("id")]; ?></td>                                 
                                <td width="60"><p><? echo $yarn_count_arr[$row[csf("yarn_count_id")]]; ?>&nbsp;</p></td>
                                <td width="100"><p><? echo $compositionDetails; ?>&nbsp;</p></td>
                                <td width="100"><p><? echo $yarn_type[$row[csf("yarn_type")]]; ?>&nbsp;</p></td> 
                                <td width="80"><p><? echo $color_name_arr[$row[csf("color")]]; ?>&nbsp;</p></td> 
                                <td width="100"><p><? echo $row[csf("lot")]; ?>&nbsp;</p></td> 
                                <td width="80"><p><? echo $supplierArr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td> 
                                <td width="100"><p><? echo 'Bg:'.$receive_array[$row[csf("id")]]['weight_per_bag'].'; '.'Cn:'.$receive_array[$row[csf("id")]]['weight_per_cone']; ?>&nbsp;</p></td>   
                                <td width="110" align="right"><p><? echo number_format($openingBalance,2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['purchase'],2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_inside_return'],2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_outside_return'],2); ?></p></td>
                                 <td width="90" align="right"><p><? echo number_format($transfer_in_qty,2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_loan'],2); ?></p></td>
                                <td width="100" align="right"><p><? echo number_format($totalRcv,2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_inside'],2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_outside'],2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['rcv_return'],2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($transfer_out_qty,2); ?></p></td>
                                <td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_loan'],2); ?></p></td>                              
                                <td width="100" align="right"><p><? echo number_format($totalIssue,2); ?></p></td>
                                <td width="100" align="right"><? echo number_format($stockInHand,2); ?></td> 
                                <?
                                    $stock_value=0;
                                    if($show_val_column==1) 
                                    {
                                        $stock_value=$stockInHand*$row[csf("avg_rate_per_unit")];
										$stock_value_usd=($stockInHand*$row[csf("avg_rate_per_unit")])/$exchange_rate;
                                        echo '<td width="90" align="right">'.number_format($row[csf("avg_rate_per_unit")],2).'</td>';
                                        echo '<td width="110" align="right">'.number_format($stock_value,2).'</td>';
										echo '<td width="100" align="right">'.number_format($stock_value_usd,2).'</td>';
                                    }
                                    
                                    if($store_wise==1) 
                                    {
                                        $store_name='';
                                        $receive_store_id=explode(",",$receive_array[$row[csf("id")]]['store_id']);
                                        $issue_store_id=explode(",",$issue_array[$row[csf("id")]]['store_id']);
                                        $store_id=array_unique(array_merge($receive_store_id,$issue_store_id));
                                        foreach($store_id as $val)
                                        {
                                            if($store_name=="") $store_name=$store_arr[$val]; else $store_name.=", ".$store_arr[$val];
                                        }
                                        echo '<td width="100"><p>'.$store_name.'&nbsp;</p></td>';
                                    }
                                    else
                                    {
                                        if($allocated_qty_variable_settings==1) 
                                        {
                                            echo "<td width='100' align='right'><a href='##' onclick=\"openmypage('".$row[csf('id')]."','allocation_popup')\">".number_format($row[csf("allocated_qnty")],2)."</a></td>";
                                            echo '<td width="100" align="right">'.number_format($row[csf("available_qnty")],2).'</td>';
                                        }
                                        else 
                                        {
                                            echo '<td width="100" align="right">&nbsp;</td>';
                                            echo '<td width="100" align="right">&nbsp;</td>';
                                        }
                                    }
                                ?>  
                                <td width="50" align="right"><? echo $ageOfDays; //$ageOfDays; ?></td> 
                                <td width="50" align="right"><? if($stockInHand>0) echo $daysOnHand; else echo "&nbsp;"; //$daysOnHand; ?></td>
                                <td width="" align="right"><p>
								<? 
								$buyer_id_arr=explode(",",$yarn_allo_arr[$row[csf("id")]]['buyer_id']);
								$allocate_qnty_arr=explode(",",$yarn_allo_arr[$row[csf("id")]]['allocate_qnty']);
								$buyer_all="";$m=0;
								foreach($buyer_id_arr as $buy_id)
								{
									if($buyer_all!="") $buyer_all.="<br>";
									$buyer_all .= $buy_short_name_arr[$buy_id];
									if($buyer_all!="") $buyer_all.="&nbsp;Qnty: ".$allocate_qnty_arr[$m];
									$m++;
								}
								echo $buyer_all;
								?>&nbsp;</p></td>
                            </tr>
                            <? 												
                            $i++; 
                            
                            $total_opening_balance+=$openingBalance;
                            $total_purchase+=$receive_array[$row[csf("id")]]['purchase'];
                            $total_inside_return+=$receive_array[$row[csf("id")]]['rcv_inside_return'];
                            $total_outside_return+=$receive_array[$row[csf("id")]]['rcv_outside_return'];
                            $total_rcv_loan+=$receive_array[$row[csf("id")]]['rcv_loan'];
                            $total_total_rcv+=$totalRcv;
                            $total_issue_inside+=$issue_array[$row[csf("id")]]['issue_inside'];
                            $total_issue_outside+=$issue_array[$row[csf("id")]]['issue_outside'];
                            $total_receive_return+=$issue_array[$row[csf("id")]]['rcv_return'];
                            $total_issue_loan+=$issue_array[$row[csf("id")]]['issue_loan'];
                            $total_total_delivery+=$totalIssue;
                            $total_stock_in_hand+=$stockInHand;
                            $total_alocatted+=$row[csf("allocated_qnty")];
                            $total_free_stock+=$row[csf("available_qnty")];
                            $sub_stock_value+=$stock_value;
							$sub_stock_value_usd+=$stock_value_usd;
							$total_transfer_out_qty+=$transfer_out_qty;
							$total_transfer_in_qty+=$transfer_in_qty;
                            
                            //grand total===========================
                            $grand_total_opening_balance+=$openingBalance;
                            $grand_total_purchase+=$receive_array[$row[csf("id")]]['purchase'];
                            $grand_total_inside_return+=$receive_array[$row[csf("id")]]['rcv_inside_return'];
                            $grand_total_outside_return+=$receive_array[$row[csf("id")]]['rcv_outside_return'];
                            $grand_total_rcv_loan+=$receive_array[$row[csf("id")]]['rcv_loan'];
                            $grand_total_total_rcv+=$totalRcv;
                            $grand_total_issue_inside+=$issue_array[$row[csf("id")]]['issue_inside'];
                            $grand_total_issue_outside+=$issue_array[$row[csf("id")]]['issue_outside'];
                            $grand_total_receive_return+=$issue_array[$row[csf("id")]]['rcv_return'];
                            $grand_total_issue_loan+=$issue_array[$row[csf("id")]]['issue_loan'];
                            $grand_total_total_delivery+=$totalIssue;
                            $grand_total_stock_in_hand+=$stockInHand;
                            $grand_total_alocatted+=$row[csf("allocated_qnty")];
                            $grand_total_free_stock+=$row[csf("available_qnty")];
                            $tot_stock_value+=$stock_value;
							$tot_stock_value_usd+=$stock_value_usd;
							
							$grand_total_transfer_out_qty+=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
							$grand_total_transfer_in_qty+=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
                        }
                    }
                    ?> 
                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                        <td colspan="10" align="right">Sub Total</td>
                        <td width="110" align="right"><? echo number_format($total_opening_balance,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_purchase,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_inside_return,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_outside_return,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_transfer_in_qty,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_rcv_loan,2); ?></td>
                        <td width="100" align="right"><? echo number_format($total_total_rcv,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_issue_inside,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_issue_outside,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_receive_return,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_transfer_out_qty,2); ?></td>
                        <td width="90" align="right"><? echo number_format($total_issue_loan,2); ?></td>
                        <td width="100" align="right"><? echo number_format($total_total_delivery,2); ?></td>
                        <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                        <? 
                            if($show_val_column==1) 
                            {
                                echo '<td width="90" align="right">&nbsp;</td>';
                                echo '<td width="110" align="right">'.number_format($sub_stock_value,2).'</td>';
								echo '<td width="100" align="right">'.number_format($sub_stock_value_usd,2).'</td>';
                            }
                            
                            if($store_wise==1) 
                            {
                                echo '<td width="100">&nbsp;</td>';
                            }
                            else
                            {
                                if($allocated_qty_variable_settings==1) 
                                {
                                    echo '<td width="100" align="right">'.number_format($total_alocatted,2).'</td>';
                                    echo '<td width="100" align="right">'.number_format($total_free_stock,2).'</td>';
                                }
                                else 
                                {
                                    echo '<td width="100" align="right">&nbsp;</td>';
                                    echo '<td width="100" align="right">&nbsp;</td>';
                                }
                            } 
                        ?> 
                        <td width="50" align="right">&nbsp;</td> 
                        <td width="50" align="right">&nbsp;</td>
                        <td width="" align="right">&nbsp;</td>  
                    </tr>
                </table>  
            </div>  
            <table width="<? echo $table_width; ?>" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_footer">  
                <tr class="tbl_bottom">
                    <td width="30"></td>
                    <td width="120"></td>
                    <td width="60"></td>
                    <td width="60"></td>
                    <td width="100"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="100" align="right">Grand Total</td>
                    <td width="110" align="right" id="value_total_opening_balance"><? echo number_format($grand_total_opening_balance,2); ?></td>
                    <td width="90" align="right" id="value_total_purchase"><? echo number_format($grand_total_purchase,2); ?></td>
                    <td width="90" align="right" id="value_total_inside_return"><? echo number_format($grand_total_inside_return,2); ?></td>
                    <td width="90" align="right" id="value_total_outside_return"><? echo number_format($grand_total_outside_return,2); ?></td>
                     <td width="90" align="right" id="value_total_transfer_in"><? echo number_format($grand_total_transfer_in_qty,2); ?></td>
                    <td width="90" align="right" id="value_total_rcv_loan"><? echo number_format($grand_total_rcv_loan,2); ?></td>
                    <td width="100" align="right" id="value_total_total_rcv"><? echo number_format($grand_total_total_rcv,2); ?></td>
                    <td width="90" align="right" id="value_total_issue_inside"><? echo number_format($grand_total_issue_inside,2); ?></td>
                    <td width="90" align="right" id="value_total_issue_outside"><? echo number_format($grand_total_issue_outside,2); ?></td>
                    <td width="90" align="right" id="value_total_receive_return"><? echo number_format($grand_total_receive_return,2); ?></td>
                     <td width="90" align="right" id="value_total_transfer_out"><? echo number_format($grand_total_transfer_out_qty,2); ?></td>
                    <td width="90" align="right" id="value_total_issue_loan"><? echo number_format($grand_total_issue_loan,2); ?></td>
                    <td width="100" align="right" id="value_total_total_delivery"><? echo number_format($grand_total_total_delivery,2); ?></td>
                    <td width="100" align="right" id="value_total_stock_in_hand"><? echo number_format($grand_total_stock_in_hand,2); ?></td>
                    <? 
                        if($show_val_column==1) 
                        {
                            echo '<td width="90" align="right">&nbsp;</td>';
                            echo '<td width="110" align="right">'.number_format($tot_stock_value,2).'</td>';
							echo '<td width="100" align="right">'.number_format($tot_stock_value_usd,2).'</td>';
                        }
                        
                        if($store_wise==1) 
                        {
                            echo '<td width="100">&nbsp;</td>';
                        }
                        else
                        {
                            if($allocated_qty_variable_settings==1) 
                            {
                                echo '<td width="100" align="right" id="value_total_alocatted">'.number_format($grand_total_alocatted,2).'</td>';
                                echo '<td width="100" align="right" id="value_total_free_stock">'.number_format($grand_total_free_stock,2).'</td>';
                            }
                            else 
                            {
                                echo '<td width="100" align="right" id="value_total_alocatted">&nbsp;</td>';
                                echo '<td width="100" align="right" id="value_total_free_stock">&nbsp;</td>';
                                
                            }
                        } 
                    ?>  
                    <td width="50" align="right">&nbsp;</td> 
                    <td width="50" align="right">&nbsp;</td>
                    <td width="" align="right">&nbsp;</td>  
                </tr>
            </table>
		</div>    
	<?	 
	}
	else if($type==2)
	{
		$count_arr=array();
		if($cbo_dyed_type==0)
		{	
			$sql="select a.id, a.yarn_count_id, a.yarn_type from product_details_master a where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by a.id, a.yarn_count_id, a.yarn_type order by a.yarn_count_id, a.yarn_type"; 
		}
		else
		{
			$sql="select a.id, a.yarn_count_id, a.yarn_type from product_details_master a, inv_transaction b, inv_receive_master c where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type=1 $company_cond $search_cond group by a.id, a.yarn_count_id, a.yarn_type order by a.yarn_count_id, a.yarn_type"; 	
		}	
		//echo $sql;//die;
		$result = sql_select($sql);	
		foreach($result as $row)
		{
			
			$transfer_in_qty=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
			$transfer_out_qty=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
			$trans_out_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_out_total_opening'];
			$trans_in_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_in_total_opening'];
			
			$openingBalance =( $receive_array[$row[csf("id")]]['rcv_total_opening']+$trans_in_total_opening)-($issue_array[$row[csf("id")]]['issue_total_opening']+$trans_out_total_opening);
			$totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan']+$transfer_in_qty;
			$totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan']+$transfer_out_qty;
			$stockInHand=($openingBalance+$totalRcv)-$totalIssue;
			$count_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]]+=$stockInHand;
		}
		$i=1;
		ob_start();
		?>
		<div style="margin-top:5px"> 
            <table width="702" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
                <thead>
                    <tr class="form_caption" style="border:none;">
                        <td colspan="4" align="center" style="border:none;font-size:16px; font-weight:bold">Count Wise Yarn Stock Summary Report</td> 
                    </tr>
                    <tr style="border:none;">
                        <td colspan="4" align="center" style="border:none; font-size:14px;">
                            Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td colspan="4" align="center" style="border:none;font-size:12px; font-weight:bold">
                            <? if($from_date!="" && $to_date!="") echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th width="70">SL</th>
                        <th width="150">Count</th>
                        <th width="200">Type</th>
                        <th>Stock In Hand</th>
                    </tr> 
                </thead>
			</table> 
			<div style="width:720px; overflow-y:scroll; max-height:350px" id="scroll_body" > 
				<table width="702" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body">   
				<?
                    $tot_stock_qty=0;
                    foreach($count_arr as $count=>$value)
                    {
						foreach($value as $type=>$stock_qnty)
						{
							if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
							if( !in_array($count,$checkArr))
							{
								$checkArr[$i]=$count;
								if($i>1)
								{
								?>
									<tr bgcolor="#CCCCCC" style="font-weight:bold">
										<td colspan="3" align="right">Sub Total</td>
										<td align="right"><? echo number_format($count_tot_qnty,2); ?></td>
									</tr>
								<?
									$count_tot_qnty=0;
								}
							}
			
							?>                                 
							<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
								<td width="70"><? echo $i; ?></td>								
								<td width="150"><p><? echo $yarn_count_arr[$count]; ?>&nbsp;</p></td>                                 
								<td width="200"><p><? echo $yarn_type[$type]; ?>&nbsp;</p></td>
								<td align="right"><? echo number_format($stock_qnty,2); ?></td> 
							</tr>
							<? 												
							$i++; 
							
							$count_tot_qnty+=$stock_qnty;
							$tot_stock_qty+=$stock_qnty;
						}
                    }
                    ?> 
                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                        <td colspan="3" align="right">Sub Total</td>
                        <td align="right"><? echo number_format($count_tot_qnty,2); ?></td>
                    </tr>
                </table> 
			</div>
            <table width="720" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_footer">   
               <tr class="tbl_bottom">
                    <td width="70">&nbsp;</td>
                    <td width="150">&nbsp;</td>
                    <td width="200">Total</td>
                    <td align="right" style="padding-right:18px"><? echo number_format($tot_stock_qty,2); ?></td>
                </tr>
            </table>
		</div>     
    <?        
	}
	else if($type==3)
	{
		$type_arr=array();
		if($cbo_dyed_type==0)
		{	
			$sql="select a.id, a.yarn_type, a.yarn_count_id from product_details_master a where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by a.id, a.yarn_type, a.yarn_count_id order by a.yarn_type, a.yarn_count_id"; 
		}
		else
		{
			$sql="select a.id, a.yarn_type, a.yarn_count_id from product_details_master a, inv_transaction b, inv_receive_master c where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type=1 $company_cond $search_cond group by a.id, a.yarn_type, a.yarn_count_id order by a.yarn_type, a.yarn_count_id"; 	
		}	
		//echo $sql;die;
		$result = sql_select($sql);	
		foreach($result as $row)
		{
			
			$transfer_in_qty=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
			$transfer_out_qty=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
			$trans_out_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_out_total_opening'];
			$trans_in_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_in_total_opening'];
			
			$openingBalance = ($receive_array[$row[csf("id")]]['rcv_total_opening']+$trans_in_total_opening)-($issue_array[$row[csf("id")]]['issue_total_opening']+$trans_out_total_opening);
			$totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan']+$transfer_in_qty;
			$totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan']+$transfer_out_qty;
			$stockInHand=($openingBalance+$totalRcv)-$totalIssue;
			$type_arr[$row[csf("yarn_type")]][$row[csf("yarn_count_id")]]+=$stockInHand;
		}
		$i=1;
		ob_start();
		?>
		<div style="margin-top:5px"> 
            <table width="702" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
                <thead>
                    <tr class="form_caption" style="border:none;">
                        <td colspan="4" align="center" style="border:none;font-size:16px; font-weight:bold">Count Wise Yarn Stock Summary Report</td> 
                    </tr>
                    <tr style="border:none;">
                        <td colspan="4" align="center" style="border:none; font-size:14px;">
                            Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td colspan="4" align="center" style="border:none;font-size:12px; font-weight:bold">
                            <? if($from_date!="" && $to_date!="") echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th width="70">SL</th>
                        <th width="200">Type</th>
                        <th width="150">Count</th>
                        <th>Stock In Hand</th>
                    </tr> 
                </thead>
			</table> 
			<div style="width:720px; overflow-y:scroll; max-height:350px" id="scroll_body" > 
				<table width="702" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body">   
				<?
                    $tot_stock_qty=0;
                    foreach($type_arr as $type=>$value)
                    {
						foreach($value as $count=>$stock_qnty)
						{
							if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
							if( !in_array($type,$checkArr))
							{
								$checkArr[$i]=$type;
								if($i>1)
								{
								?>
									<tr bgcolor="#CCCCCC" style="font-weight:bold">
										<td colspan="3" align="right">Sub Total</td>
										<td align="right"><? echo number_format($count_tot_qnty,2); ?></td>
									</tr>
								<?
									$count_tot_qnty=0;
								}
							}
			
							?>                                 
							<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
								<td width="70"><? echo $i; ?></td>	
                                <td width="200"><p><? echo $yarn_type[$type]; ?>&nbsp;</p></td>							
								<td width="150"><p><? echo $yarn_count_arr[$count]; ?>&nbsp;</p></td>                                 
								<td align="right"><? echo number_format($stock_qnty,2); ?></td> 
							</tr>
							<? 												
							$i++; 
							
							$count_tot_qnty+=$stock_qnty;
							$tot_stock_qty+=$stock_qnty;
						}
                    }
                    ?> 
                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                        <td colspan="3" align="right">Sub Total</td>
                        <td align="right"><? echo number_format($count_tot_qnty,2); ?></td>
                    </tr>
                </table> 
			</div>
            <table width="720" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_footer">   
               <tr class="tbl_bottom">
                    <td width="70">&nbsp;</td>
                    <td width="150">&nbsp;</td>
                    <td width="200">Total</td>
                    <td align="right" style="padding-right:18px"><? echo number_format($tot_stock_qty,2); ?></td>
                </tr>
            </table>
		</div>     
    <?        
	}
	else if($type==4)
	{
		$pipe_line_purchase_arr=array();
		$pipe_line_ydbooking_arr=array();
		$pipe_line_pi_arr=array();
		$sql_booking=sql_select("select b.yarn_count, b.yarn_type, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.color_name, sum(b.supplier_order_quantity) as qnty from wo_non_order_info_mst a, wo_non_order_info_dtls b where a.id=b.mst_id and a.pay_mode!=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0  group by b.yarn_count, b.yarn_type, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.color_name");//and a.wo_number='OG-15-00043'
		foreach($sql_booking as $row)
		{
			if ($row[csf("yarn_comp_type2nd")]!=0)
			{
				$compositionDtls=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")].'**'.$row[csf("yarn_comp_type2nd")].'**'.$row[csf("yarn_comp_percent2nd")];
			}
			else
			{
				$compositionDtls=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")];
			}
			$pipe_line_purchase_arr[$row[csf("yarn_count")]][$row[csf("yarn_type")]][$compositionDtls][$row[csf("color_name")]]=$row[csf("qnty")];
		}
		//print_r($pipe_line_purchase_arr);
		$sql_ywdbooking=sql_select("select c.yarn_type, c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.color, sum(b.yarn_wo_qty) as qnty from wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b, product_details_master c where a.id=b.mst_id and b.product_id=c.id and c.item_category_id=1 and a.pay_mode!=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.yarn_type, c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.color");
		foreach($sql_ywdbooking as $row)
		{
			if($row[csf("yarn_comp_type2nd")]!=0)
			{
				$compositionDtl=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")].'**'.$row[csf("yarn_comp_type2nd")].'**'.$row[csf("yarn_comp_percent2nd")];
			}
			else
			{
				$compositionDtl=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")];
			}
			$pipe_line_ydbooking_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$compositionDtl][$row[csf("color")]]=$row[csf("qnty")];
		}
		
		$sql_pi=sql_select("select b.count_name, b.yarn_type, b.yarn_composition_item1, b.yarn_composition_percentage1, b.yarn_composition_item2, b.yarn_composition_percentage2, b.color_id, sum(b.quantity) as qnty from com_pi_master_details a, com_pi_item_details b where a.id=b.pi_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.count_name, b.yarn_type, b.yarn_composition_item1, b.yarn_composition_percentage1, b.yarn_composition_item2, b.yarn_composition_percentage2, b.color_id");  //and a.id in (1161,1162)
		foreach($sql_pi as $row)
		{
			if($row[csf("yarn_composition_item2")]!=0)
			{
				$compositionDtlPi=$row[csf("yarn_composition_item1")].'**'.$row[csf("yarn_composition_percentage1")].'**'.$row[csf("yarn_composition_item2")].'**'.$row[csf("yarn_composition_percentage2")];
			}
			else
			{
				$compositionDtlPi=$row[csf("yarn_composition_item1")].'**'.$row[csf("yarn_composition_percentage1")];
			}
			$pipe_line_pi_arr[$row[csf("count_name")]][$row[csf("yarn_type")]][$compositionDtlPi][$row[csf("color_id")]]=$row[csf("qnty")];
		}
		//print_r ($pipe_line_pi_arr); 
		$pipelineArr=array();
		if($cbo_dyed_type==0)
		{	
			$sql_ppl="select a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color from product_details_master a where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by  a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color order by a.yarn_type, a.yarn_count_id"; 
		}
		else
		{
			$sql_ppl="select  a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color, c.receive_basis,	c.receive_purpose from product_details_master a, inv_transaction b, inv_receive_master c where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type in(1,4) $company_cond $search_cond group by a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color, c.receive_basis, c.receive_purpose order by a.yarn_type, a.yarn_count_id"; 	//and c.recv_number in ('OG-YRV-15-00040','OG-YRV-15-00041','OG-YRV-15-00042','OG-YRV-15-00043','OG-YRV-15-00044') 
		}	
		$result_ppl = sql_select($sql_ppl);	
		foreach($result_ppl as $row)
		{
			if ($row[csf("yarn_comp_type2nd")]!=0)
			{
				$composition_val=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")].'**'.$row[csf("yarn_comp_type2nd")].'**'.$row[csf("yarn_comp_percent2nd")];
			}
			else
			{
				$composition_val=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")];
			}
			if($row[csf("receive_basis")]==2)
			{
				if($row[csf("receive_purpose")]==16)
				{
					$pipelineArr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]+=$pipe_line_purchase_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]];
				}
				else if($row[csf("receive_purpose")]==2)
				{
					$pipelineArr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]+=$pipe_line_ydbooking_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]];
				}
			}
			else
			{
				$pipelineArr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]+=$pipe_line_pi_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]];
			}
			//$pipelineArr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]=$pipe_line_qty;
		}
		//print_r($pipelineArr);
		$type_arr=array(); 
		
		if($cbo_dyed_type==0)
		{	
			$sql="select a.id, a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color from product_details_master a where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by a.id, a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color order by a.yarn_type, a.yarn_count_id"; 
		}
		else
		{
			$sql="select a.id, a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color from product_details_master a, inv_transaction b, inv_receive_master c where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type=1 $company_cond $search_cond group by a.id, a.yarn_type, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.color order by a.yarn_type, a.yarn_count_id"; 	
		}	
		//echo $sql;die;
		$result = sql_select($sql);	
		foreach($result as $row)
		{
			//$pipe_line_qty=0;
			 $transfer_in_qty=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
			 $transfer_out_qty=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
			 
			$trans_out_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_out_total_opening'];
			$trans_in_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_in_total_opening'];
			
			$openingBalance = ($receive_array[$row[csf("id")]]['rcv_total_opening']+$trans_in_total_opening)-($issue_array[$row[csf("id")]]['issue_total_opening']+$trans_out_total_opening);
			$totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan']+$transfer_in_qty;
			$totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan']+$transfer_out_qty;
			$stockInHand=($openingBalance+$totalRcv)-$totalIssue;
			if ($row[csf("yarn_comp_type2nd")]!=0)
			{
				$composition_val=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")].'**'.$row[csf("yarn_comp_type2nd")].'**'.$row[csf("yarn_comp_percent2nd")];
			}
			else
			{
				$composition_val=$row[csf("yarn_comp_type1st")].'**'.$row[csf("yarn_comp_percent1st")];
			}
			
			$pipe_line_qty=$pipelineArr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]];
			
			$type_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]+=$stockInHand;
			$pipe_line_arr[$row[csf("yarn_count_id")]][$row[csf("yarn_type")]][$composition_val][$row[csf("color")]]=$pipe_line_qty;
		}
		//print_r($pipe_line_arr);
		$colorArr=return_library_array( "select id, color_name from lib_color","id","color_name");
		$i=1;
		ob_start();
		?>
		<div style="margin-top:5px"> 
            <table width="802" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
                <thead>
                    <tr class="form_caption" style="border:none;">
                        <td colspan="7" align="center" style="border:none;font-size:16px; font-weight:bold">Composition Wise Yarn Stock Summary Report</td> 
                    </tr>
                    <tr style="border:none;">
                        <td colspan="7" align="center" style="border:none; font-size:14px;">
                            Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td colspan="7" align="center" style="border:none;font-size:12px; font-weight:bold">
                            <? if($from_date!="" && $to_date!="") echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th width="50">SL</th>
                        <th width="100">Count</th>
                        <th width="200">Composition</th>
                        <th width="100">Type</th>
                        <th width="100">Color</th>
                        <th width="100">Stock In Hand</th>
                        <th>Pipe Line</th>
                    </tr> 
                </thead>
			</table> 
			<div style="width:820px; overflow-y:scroll; max-height:350px" id="scroll_body" > 
				<table width="802" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body">   
				<?
                    $tot_stock_qty=0;
                    foreach($type_arr as $count=>$value)
                    {
						foreach($value as $type=>$type_val)
						{
							foreach($type_val as $compo=>$comp_val)
							{
								foreach($comp_val as $color=>$stock_qty)
								{
									$pipeline_qty=$pipe_line_arr[$count][$type][$compo][$color];
									$bal_pipeline_qty=$pipeline_qty-$stock_qty;
									//echo $pipeline_qty.'=='.$stock_qty;
									$ex_comp=explode('**',$compo);
									$comp_1type=$ex_comp[0];
									$comp_1per=$ex_comp[1];
									$comp_2type=$ex_comp[2];
									$comp_2per=$ex_comp[3];
									$fullCompositionValue="";
									if($comp_2type!=0)
									{
										$fullCompositionValue=$composition[$comp_1type].','.$comp_1per.'%  '.$composition[$comp_2type].','.$comp_2per.'%';
									}
									else
									{
										$fullCompositionValue=$composition[$comp_1type].','.$comp_1per.'% ';
									}
									
									if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
									/*if( !in_array($type,$checkArr))
									{
										$checkArr[$i]=$type;
										if($i>1)
										{
										?>
											<tr bgcolor="#CCCCCC" style="font-weight:bold">
												<td colspan="3" align="right">Sub Total</td>
												<td align="right"><? echo number_format($count_tot_qnty,2); ?></td>
											</tr>
										<?
											$count_tot_qnty=0;
										}
									}*/
									//print_r ($ex_comp);
									?>                                 
									<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
										<td width="50"><? echo $i; ?></td>	
										<td width="100"><p><? echo $yarn_count_arr[$count]; ?>&nbsp;</p></td>
                                        <td width="200"><p><? echo $fullCompositionValue; ?>&nbsp;</p></td>	
										<td width="100"><p><? echo $yarn_type[$type]; ?>&nbsp;</p></td>							
										<td width="100"><p><? echo $colorArr[$color]; ?>&nbsp;</p></td>									 
										<td width="100" align="right"><? echo number_format($stock_qty,2); ?></td> 
                                        <td align="right"><? echo number_format($bal_pipeline_qty,2); ?></td> 
									</tr>
									<? 												
									$i++; 
									
									$count_tot_qnty+=$stock_qty;
									$tot_stock_qty+=$stock_qty;
									$tot_pipeline_qty+=$bal_pipeline_qty;
								}
							}
						}
                    }
                    ?> 
                    <!--<tr bgcolor="#CCCCCC" style="font-weight:bold">
                        <td colspan="3" align="right">Sub Total</td>
                        <td align="right"><?// echo number_format($count_tot_qnty,2); ?></td>
                    </tr>-->
                </table> 
			</div>
            <table width="820" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_footer">   
               <tr class="tbl_bottom">
                    <td width="50">&nbsp;</td>
                    <td width="100">&nbsp;</td>
                    <td width="200">Total</td>
                    <td width="100">&nbsp;</td>
                    <td width="100">&nbsp;</td>
                    <td width="100" align="right"><? echo number_format($tot_stock_qty,2); ?></td>
                    <td align="right" style="padding-right:18px"><? echo number_format($tot_pipeline_qty,2); ?></td>
                </tr>
            </table>
		</div>     
    <?        
	}
	else if($type==5)
	{
		$date_array=array();
		$returnRes_date="select prod_id, min(transaction_date) as min_date, max(transaction_date) as max_date from inv_transaction where is_deleted=0 and status_active=1 and item_category=1 group by prod_id";
		$result_returnRes_date = sql_select($returnRes_date);
		foreach($result_returnRes_date as $row)	
		{
			$date_array[$row[csf("prod_id")]]['min_date']=$row[csf("min_date")];
			$date_array[$row[csf("prod_id")]]['max_date']=$row[csf("max_date")];
		}
		unset($result_returnRes_date);
		
		//var_dump($date_array);
		if($cbo_dyed_type==0)
		{	
			$sql="select a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit from product_details_master a
		where a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 $company_cond $search_cond group by a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit order by a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.id"; // and a.company_id=$cbo_company_name
		}
		else
		{
			$sql="select a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit from product_details_master a, inv_transaction b, inv_receive_master c
		where a.id=b.prod_id and b.mst_id=c.id and a.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and c.entry_form=1 and b.transaction_type=1 $company_cond $search_cond group by a.id, a.company_id, a.supplier_id, a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd, a.yarn_type, a.color, a.lot, a.allocated_qnty, a.available_qnty, a.avg_rate_per_unit order by a.yarn_count_id, a.yarn_comp_type1st, a.yarn_comp_percent1st, a.yarn_comp_type2nd, a.yarn_comp_percent2nd,a.yarn_type, a.id";// and a.company_id=$cbo_company_name 	
		}
		//echo $sql;die;//echo count($result);
		$result = sql_select($sql);	
		$i=1;
		ob_start();	
		?>
		<div> 
            <table width="1340" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_header_1" > 
                <thead>
                    <tr class="form_caption" style="border:none;">
                        <td colspan="14" align="center" style="border:none;font-size:16px; font-weight:bold" >Daily Yarn Stock </td> 
                    </tr>
                    <tr style="border:none;">
                        <td colspan="14" align="center" style="border:none; font-size:14px;">
                            Company Name : <? echo $companyArr[str_replace("'","",$cbo_company_name)]; ?>                                
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td colspan="14" align="center" style="border:none;font-size:12px; font-weight:bold">
                            <? if($from_date!="" && $to_date!="") echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th rowspan="2" width="40">SL</th>
                        <th rowspan="2" width="120">Company Name</th>
                        <th colspan="7">Description</th>
                        <th rowspan="2" width="100">Stock In Hand</th>
                        <th rowspan="2" width="90">Avg. Rate (USD)</th>
                        <!--<th rowspan="2" width="110">Stock Value (Tk)</th>-->
                        <th rowspan="2" width="100">Stock Value (USD)</th>
                        <th rowspan="2" width="50">Age (Days)</th>
                        <th rowspan="2">Remarks</th>
                    </tr> 
                    <tr>                         
                        <th width="60">Prod.ID</th>
                        <th width="60">Count</th>
                        <th width="150">Composition</th>
                        <th width="100">Yarn Type</th>
                        <th width="80">Color</th>
                        <th width="100">Lot</th>
                        <th width="80">Supplier</th>
                    </tr> 
                </thead>
			</table>  
			<div style="width:1340px; overflow-y:scroll; max-height:350px" id="scroll_body" > 
				<table width="1320" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body">   
					<?
                    $tot_stock_value=0;
                    foreach($result as $row)
                    {
                        $ageOfDays = datediff("d",$date_array[$row[csf("id")]]['min_date'],date("Y-m-d"));
                        
                        $compositionDetails = $composition[$row[csf("yarn_comp_type1st")]]." ".$row[csf("yarn_comp_percent1st")]."%\n";
                        if($row[csf("yarn_comp_type2nd")]!=0) $compositionDetails.=$composition[$row[csf("yarn_comp_type2nd")]]." ".$row[csf("yarn_comp_percent2nd")]."%";
                        $transfer_in_qty=$transfer_qty_array[$row[csf("id")]]['transfer_in_qty'];
						$transfer_out_qty=$transfer_qty_array[$row[csf("id")]]['transfer_out_qty'];
						
						$trans_out_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_out_total_opening'];
						$trans_in_total_opening=$transfer_qty_array[$row[csf("id")]]['trans_in_total_opening'];
						
                        $openingBalance = ($receive_array[$row[csf("id")]]['rcv_total_opening']+$trans_in_total_opening)-($issue_array[$row[csf("id")]]['issue_total_opening']+$trans_out_total_opening);
                        
                        $totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan']+$transfer_in_qty;
                        $totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan']+$transfer_out_qty;
						
                        $stockInHand=$openingBalance+$totalRcv-$totalIssue;
                       
                        //subtotal and group-----------------------
                        $check_string=$row[csf("yarn_count_id")].$compositionDetails.$row[csf("yarn_type")];
                        
                        if((($get_upto==1 && $ageOfDays>$txt_days) || ($get_upto==2 && $ageOfDays<$txt_days) || ($get_upto==3 && $ageOfDays>=$txt_days) || ($get_upto==4 && $ageOfDays<=$txt_days) || ($get_upto==5 && $ageOfDays==$txt_days) || $get_upto==0) && (($get_upto_qnty==1 && $stockInHand>$txt_qnty) || ($get_upto_qnty==2 && $stockInHand<$txt_qnty) || ($get_upto_qnty==3 && $stockInHand>=$txt_qnty) || ($get_upto_qnty==4 && $stockInHand<=$txt_qnty) || ($get_upto_qnty==5 && $stockInHand==$txt_qnty) || $get_upto_qnty==0))
                        {
                            if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF"; 
                                                
                            if( !in_array($check_string,$checkArr) )
                            {
                                $checkArr[$i]=$check_string;
                                if($i>1)
                                {
                                ?>
                                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                                        <td colspan="9" align="right">Sub Total</td>
                                        <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                                        <td width="90" align="right">&nbsp;</td>
                                        <!--<td width="110" align="right"><?echo number_format($sub_stock_value,2); ?></td>-->
                                        <td width="100" align="right"><? echo number_format($sub_stock_value_usd,2); ?></td>
                                        <td width="50" align="right">&nbsp;</td> 
                                        <td width="" align="right">&nbsp;</td> 
                                    </tr>
                                <?
                                   
                                    $total_stock_in_hand=0;
                                    $sub_stock_value=0;
									$sub_stock_value_usd=0;
                                }
                            }
							
							$stock_value=$stockInHand*$row[csf("avg_rate_per_unit")];
							$avg_rate_usd=$row[csf("avg_rate_per_unit")]/$exchange_rate;
							$stock_value_usd=($stockInHand*$row[csf("avg_rate_per_unit")])/$exchange_rate;

                            ?>                                 
                            <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                                <td width="40"><? echo $i; ?></td>	
                                <td width="120"><p><? echo $companyArr[$row[csf("company_id")]]; ?>&nbsp;</p></td>							
                                <td width="60"><? echo $row[csf("id")]; ?></td>                                 
                                <td width="60"><p><? echo $yarn_count_arr[$row[csf("yarn_count_id")]]; ?>&nbsp;</p></td>
                                <td width="150"><p><? echo $compositionDetails; ?>&nbsp;</p></td>
                                <td width="100"><p><? echo $yarn_type[$row[csf("yarn_type")]]; ?>&nbsp;</p></td> 
                                <td width="80"><p><? echo $color_name_arr[$row[csf("color")]]; ?>&nbsp;</p></td> 
                                <td width="100"><p><? echo $row[csf("lot")]; ?>&nbsp;</p></td> 
                                <td width="80"><p><? echo $supplierArr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td> 
                                <td width="100" align="right"><a href='##' onclick="openmypage_stock(<? echo $row[csf('id')] ?>,'stock_popup')"><? echo number_format($stockInHand,2); ?></a></td> 
                                <td width="90" align="right"><? echo number_format($avg_rate_usd,4); ?></td>
                                <!--<td width="110" align="right"><?echo number_format($stock_value,2); ?></td>-->
								<td width="100" align="right"><? echo number_format($stock_value_usd,2); ?></td>
                                <td width="50" align="right"><? echo $ageOfDays; ?></td> 
                                <td width="" align="right">
                                	<p>
										<? 
											$buyer_id_arr=explode(",",$yarn_allo_arr[$row[csf("id")]]['buyer_id']);
											$allocate_qnty_arr=explode(",",$yarn_allo_arr[$row[csf("id")]]['allocate_qnty']);
											$buyer_all="";$m=0;
											foreach($buyer_id_arr as $buy_id)
											{
												if($buyer_all!="") $buyer_all.="<br>";
												$buyer_all .= $buy_short_name_arr[$buy_id];
												if($buyer_all!="") $buyer_all.="&nbsp;Qnty: ".$allocate_qnty_arr[$m];
												$m++;
											}
											echo $buyer_all;
                                   		?>&nbsp;
                                    </p>
                                </td>
                            </tr>
                            <? 												
                            $i++; 
                            
                            $total_stock_in_hand+=$stockInHand;
                            $sub_stock_value+=$stock_value;
							$sub_stock_value_usd+=$stock_value_usd;
							
                            $grand_total_stock_in_hand+=$stockInHand;
                            $tot_stock_value+=$stock_value;
							$tot_stock_value_usd+=$stock_value_usd;
                        }
                    }
                    ?> 
                    <tr bgcolor="#CCCCCC" style="font-weight:bold">
                        <td colspan="9" align="right">Sub Total</td>
                        <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                        <td width="90" align="right">&nbsp;</td>
                        <!--<td width="110" align="right"><echo number_format($sub_stock_value,2); ?></td>-->
                        <td width="100" align="right"><? echo number_format($sub_stock_value_usd,2); ?></td>
                        <td width="50" align="right">&nbsp;</td> 
                        <td align="right">&nbsp;</td> 
                    </tr>
                </table>  
            </div>  
            <table width="1320" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_footer">  
                <tr class="tbl_bottom">
                    <td width="40"></td>
                    <td width="120"></td>
                    <td width="60"></td>
                    <td width="60"></td>
                    <td width="150"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="80" align="right">Grand Total</td>
                    <td width="100" align="right" id="value_total_stock_in_hand"><? echo number_format($grand_total_stock_in_hand,2); ?></td>
                    <td width="90" align="right">&nbsp;</td>
                    <!--<td width="110" align="right"><?echo number_format($tot_stock_value,2); ?></td>-->
                    <td width="100" align="right"><? echo number_format($tot_stock_value_usd,2); ?></td>
                    <td width="50" align="right">&nbsp;</td>
                    <td width="" align="right">&nbsp;</td>  
                </tr>
            </table>
		</div>    
	<?	 
	}
    $html = ob_get_contents();
    ob_clean();
    //$new_link=create_delete_report_file( $html, 2, $delete, "../../../" );
    foreach (glob("*.xls") as $filename) {
    //if( @filemtime($filename) < (time()-$seconds_old) )
    @unlink($filename);
    }
    //---------end------------//
    $name=time();
    $filename=$user_id."_".$name.".xls";
    $create_new_doc = fopen($filename, 'w');	
    $is_created = fwrite($create_new_doc, $html);
    echo "$html**$filename"; 
    exit();
}

if($action=="allocation_popup")
{
	echo load_html_head_contents("Allocation Statement", "../../../../", 1, 1,$unicode,'','');
 	extract($_REQUEST);
	//echo $prod_id;
	$issue_array=array();
	$sql_issue="select c.po_breakdown_id, sum(c.quantity) as issue_qty
	from inv_issue_master a, inv_transaction b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.trans_id and a.issue_purpose in(1,2) and c.trans_type=2 and a.entry_form=3 and b.item_category=1 and c.prod_id=$prod_id group by c.po_breakdown_id";
	$result_issue = sql_select($sql_issue);	
	foreach($result_issue as $row)
	{
		$issue_array[$row[csf("po_breakdown_id")]]=$row[csf("issue_qty")];
	}
	
	$issue_return_array=array();
	$sql_return="Select c.po_breakdown_id, sum(c.quantity) as issue_return_qty from inv_receive_master a, inv_transaction b, order_wise_pro_details c where a.id=b.mst_id and c.trans_type=4 and a.entry_form=9 and b.id=c.trans_id and b.item_category=1 and c.issue_purpose in(1,2) and c.prod_id=$prod_id group by c.po_breakdown_id";
	$result_return = sql_select($sql_return);	
	foreach($result_return as $row)
	{
		$issue_return_array[$row[csf("po_breakdown_id")]]=$row[csf("issue_return_qty")];
	}
	//var_dump($issue_array);
	$sql_allocation="select item_id, allocation_date, job_no, po_break_down_id, booking_no, qnty as allocate_qty from inv_material_allocation_dtls where status_active=1 and is_deleted=0 and item_id='$prod_id' and qnty>0";
	?>
	<div align="center">
        <table width="870" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all">
            <thead>
                <th width="30">SL</th>
                <th width="75">Date</th>
                <th width="60">Ref. No.</th>
                <th width="110">Job No.</th>
                <th width="110">Order No.</th>
                <th width="110">Booking No.</th>
                <th width="80">Allocated Qty</th>
                <th width="80">Issue Qty</th>
                <th width="80">Issue Rtn Qty</th>
                <th width="">Cumul. Balance</th>
            </thead>
        </table>
        <div style="width:870px; overflow-y:scroll; max-height:300px" id="scroll_body">	
            <table width="852" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body">
            <?
            $po_number_arr=return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
            $i=1;
            $result_allocation = sql_select($sql_allocation);
            $balance='';
            foreach($result_allocation as $row)
            {
                if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
                $issue_qty=$issue_array[$row[csf("po_break_down_id")]];
                $return_qty=$issue_return_array[$row[csf("po_break_down_id")]];
                ?>
                <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                    <td width="30"><? echo $i; ?></td>
                    <td width="75" align="center"><? echo change_date_format($row[csf("allocation_date")]); ?>&nbsp;</td>
                    <td width="60"><? //echo $row[csf("job_no")]; ?>&nbsp;</td>
                    <td width="110"><p><? echo $row[csf("job_no")]; ?></p></td>
                    <td width="110"><p><? echo $po_number_arr[$row[csf("po_break_down_id")]]; ?></p></td>
                    <td width="110"><p><? echo $row[csf("booking_no")]; ?></p></td>
                    <td width="80" align="right"><? echo number_format($row[csf("allocate_qty")],2); ?>&nbsp;</td>
                    <td width="80" align="right"><? echo number_format($issue_qty,2); ?>&nbsp;</td>
                    <td width="80" align="right"><? echo number_format($return_qty,2); ?>&nbsp;</td>
                    <td align="right"><? $balance=$balance+$row[csf("allocate_qty")]-$issue_qty+$return_qty;  echo $balance; ?>&nbsp;</td>
                </tr>
                <?
                $i++;
            }
            ?>
            </table>
        </div>
    </div>
<?
	exit();
}

if($action=="stock_popup")
{
	echo load_html_head_contents("Receive Details", "../../../../", 1, 1,$unicode,'','');
 	extract($_REQUEST);
	
	?>
	<fieldset style="width:720px">
    	<legend>Yarn Receive Details</legend>
        <table width="720" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all">
            <thead>
                <th width="50">SL</th>
                <th width="120">MRR No.</th>
                <th width="100">Receive Date</th>
                <th width="110">Receive Qty.</th>
                <th width="110">Receive Basis</th>
                <th>BTB LC No.</th>
            </thead>
        </table>
        <div style="width:720px; overflow-y:scroll; max-height:300px" id="scroll_body">	
            <table width="700" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body">
            <?
            $i=1; $tot_recv_qnty='';
			$btblc_arr=return_library_array("select b.pi_id, a.lc_number from com_btb_lc_master_details a, com_btb_lc_pi b where a.id=b.com_btb_lc_master_details_id and a.item_category_id=1",'pi_id','lc_number');
			$sql="select c.id, c.recv_number, c.receive_date, c.receive_basis, c.booking_id, sum(b.cons_quantity) as qnty from inv_transaction b, inv_receive_master c
		where b.mst_id=c.id and b.prod_id=$prod_id and c.entry_form=1 and b.transaction_type=1 and b.item_category=1 and b.status_active=1 and b.is_deleted=0 group by c.id, c.recv_number, c.receive_date, c.receive_basis, c.booking_id order by c.id"; 	
            $result = sql_select($sql);
            foreach($result as $row)
            {
                if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
				
                $receive_qty=$row[csf("qnty")];
				$tot_recv_qnty+=$receive_qty;
				$btblc_no='';
				if($row[csf("receive_basis")]==1)
				{
					$btblc_no=$btblc_arr[$row[csf("booking_id")]];
				}
                ?>
                <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                    <td width="50"><? echo $i; ?></td>
                    <td width="120"><p><? echo $row[csf("recv_number")]; ?></p></td>
                    <td width="100" align="center"><? echo change_date_format($row[csf("receive_date")]); ?>&nbsp;</td>
                    <td width="110" align="right"><? echo number_format($receive_qty,2); ?>&nbsp;</td>
                    <td width="110"><p><? echo $receive_basis_arr[$row[csf("receive_basis")]]; ?></p></td>
                    <td><p><? echo $btblc_no; ?>&nbsp;</p></td>
                </tr>
                <?
                $i++;
            }
            ?>
            <tfoot>
            	<th colspan="3">Total</th>
                <th><? echo number_format($tot_recv_qnty,2); ?>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tfoot>
            </table>
        </div>
    </fieldset>
<?
	exit();
}
?>
