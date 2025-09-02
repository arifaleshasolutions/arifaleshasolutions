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
	echo create_drop_down( "cbo_store_name", 110, "select a.id,a.store_name from lib_store_location a,lib_store_location_category b where a.id=b.store_location_id and  a.status_active=1 and a.is_deleted=0 and a.company_id=$data[0] and b.category_type in(1)  order by a.store_name","id,store_name", 1, "-- All Store--", 0, "",$disable );  	 
	exit();
	//select a.id, a.store_name from lib_store_location a,lib_store_location_category b  where a.id=b.store_location_id and a.company_id='$data' and b.category_type in(1) and a.status_active=1 and a.is_deleted=0 order by a.store_name
}

if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$companyArr = return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0","id","company_name"); 
	$supplierArr = return_library_array("select id,short_name from lib_supplier where status_active=1 and is_deleted=0","id","short_name"); 
	$yarn_count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$color_name_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	if($db_type==0) 
	{
		$select_from_date=change_date_format($from_date,'yyyy-mm-dd');
		$select_to_date=change_date_format($to_date,'yyyy-mm-dd');
	}
	else if($db_type==2) 
	{
		$select_from_date=change_date_format($from_date,'','',1);
		
	}
	else 
	{
		$select_from_date=""; $select_to_date="";
	}
	if($db_type==0) 
	if($db_type==2) $select_to_date=change_date_format($to_date,'','',1);
	else $select_to_date="";
	
	if($db_type==0) $select_grpby="group by a.prod_id";
	if($db_type==2) $select_grpby="group by a.prod_id, b.supplier_id, b.yarn_count_id, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.yarn_type, b.color, b.lot, b.allocated_qnty, b.available_qnty  ";
	else $select_grpby="";
	//echo $value_with;die;
	$search_cond="";

	if($cbo_dyed_type==0) $search_cond .= ""; else if($cbo_dyed_type==1) $search_cond .= " and b.receive_purpose=2"; else if($cbo_dyed_type==2) $search_cond .= " and b.receive_purpose!=2";
	if($cbo_yarn_type==0) $search_cond .= ""; else $search_cond .= " and yarn_type=$cbo_yarn_type";
	if($txt_count=="") $search_cond .= ""; else $search_cond .= " and yarn_count_id in($txt_count)";
	if($txt_lot_no=="") $search_cond .= ""; else $search_cond .= " and lot='$txt_lot_no'";
	if($value_with==0) $search_cond .=""; else $search_cond .= "  and current_stock>0";
	
	if($store_wise==1) 
	{
		if($store_name==0) $search_cond .=""; else $search_cond .= "  and store_id=$store_name";
		$group_by_cond="a.prod_id";
		$table_width='2000';
		$colspan='28';
		
		$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
	}
	else
	{
		$group_by_cond="a.prod_id";
		$table_width='2100';
		$colspan='29';
	}
	
	$nameArray=sql_select( "select allocation from variable_settings_inventory where company_name=$cbo_company_name and item_category_id=1 and variable_list=18" );
	$allocated_qty_variable_settings=$nameArray[0][csf('allocation')];
	if($db_type==1)
	{	
		$receive_array=array();
		$sql_receive="Select a.prod_id, a.store_id, a.transaction_type,
			sum(case when  a.transaction_date<'".change_date_format($from_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as rcv_total_opening,
			sum(case when a.transaction_type in (1) and c.receive_purpose<>5 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as purchase,
			sum(case when a.transaction_type in (1) and c.receive_purpose=5 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as rcv_loan,
			sum(case when a.transaction_type=4 and c.knitting_source=1 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as rcv_inside_return,
			sum(case when a.transaction_type=4 and c.knitting_source!=1 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as rcv_outside_return 
			from inv_transaction a, inv_receive_master c where a.mst_id=c.id  and a.transaction_type in (1,4,5) and a.company_id=$cbo_company_name and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $search_purpose_cond group by $group_by_cond";
				
		$result_sql_receive = sql_select($sql_receive);
		foreach($result_sql_receive as $row)
		{
			$receive_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
			$receive_array[$row[csf("prod_id")]]['transaction_type']=$row[csf("transaction_type")];
			$receive_array[$row[csf("prod_id")]]['rcv_total_opening']=$row[csf("rcv_total_opening")];
			$receive_array[$row[csf("prod_id")]]['purchase']=$row[csf("purchase")];
			$receive_array[$row[csf("prod_id")]]['rcv_loan']=$row[csf("rcv_loan")];
			$receive_array[$row[csf("prod_id")]]['rcv_inside_return']=$row[csf("rcv_inside_return")];
			$receive_array[$row[csf("prod_id")]]['rcv_outside_return']=$row[csf("rcv_outside_return")];
		}
					
		$issue_array=array();
		$sql_issue="select  a.prod_id,  a.store_id, a.transaction_type,
	sum(case when a.transaction_type in (2,3) and a.transaction_date<'".change_date_format($from_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as issue_total_opening,
	sum(case when a.transaction_type=2 and c.knit_dye_source=1 and c.issue_purpose<>5 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as issue_inside,
	sum(case when a.transaction_type=2 and c.knit_dye_source!=1 and c.issue_purpose<>5 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as issue_outside,
	sum(case when a.transaction_type=3 and c.entry_form=8 and a.transaction_date between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as rcv_return,
	sum(case when a.transaction_type=2 and c.issue_purpose=5 and a.transaction_date  between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."' then a.cons_quantity else 0 end) as issue_loan		
	from inv_transaction a, inv_issue_master c
	where a.mst_id=c.id and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.prod_id";  //die;
		
		
		$result_sql_issue=sql_select($sql_issue);
		foreach($result_sql_issue as $row)
		{
			$issue_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
			$issue_array[$row[csf("prod_id")]]['transaction_type']=$row[csf("transaction_type")];
			$issue_array[$row[csf("prod_id")]]['issue_total_opening']=$row[csf("issue_total_opening")];
			$issue_array[$row[csf("prod_id")]]['issue_inside']=$row[csf("issue_inside")];
			$issue_array[$row[csf("prod_id")]]['issue_outside']=$row[csf("issue_outside")];
			$issue_array[$row[csf("prod_id")]]['rcv_return']=$row[csf("rcv_return")];
			$issue_array[$row[csf("prod_id")]]['issue_loan']=$row[csf("issue_loan")];
		}
	}	
	else if($db_type==2)
	{	
		$receive_array=array();
		$sql_receive="Select a.prod_id, listagg(a.store_id,',') within group (order by a.store_id) as store_id, listagg(a.transaction_type,',') within group (order by a.transaction_type) as transaction_type,
				sum(case when  a.transaction_date<'".change_date_format($from_date,'','/',1)."' then a.cons_quantity else 0 end) as rcv_total_opening,
				sum(case when a.transaction_type in (1) and c.receive_purpose<>5 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as purchase,
				sum(case when a.transaction_type in (1) and c.receive_purpose=5 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as rcv_loan,
				sum(case when a.transaction_type=4 and c.knitting_source=1 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as rcv_inside_return,
				sum(case when a.transaction_type=4 and c.knitting_source!=1 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as rcv_outside_return 
				from inv_transaction a, inv_receive_master c where a.mst_id=c.id  and a.transaction_type in (1,4,5) and a.company_id=$cbo_company_name and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $search_purpose_cond group by a.prod_id ";
		$result_sql_receive = sql_select($sql_receive);
		foreach($result_sql_receive as $row)
		{
			$receive_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
			$receive_array[$row[csf("prod_id")]]['transaction_type']=$row[csf("transaction_type")];
			$receive_array[$row[csf("prod_id")]]['rcv_total_opening']=$row[csf("rcv_total_opening")];
			$receive_array[$row[csf("prod_id")]]['purchase']=$row[csf("purchase")];
			$receive_array[$row[csf("prod_id")]]['rcv_loan']=$row[csf("rcv_loan")];
			$receive_array[$row[csf("prod_id")]]['rcv_inside_return']=$row[csf("rcv_inside_return")];
			$receive_array[$row[csf("prod_id")]]['rcv_outside_return']=$row[csf("rcv_outside_return")];
		}
					
		$issue_array=array();
		$sql_issue="select  a.prod_id, listagg(a.store_id,',') within group (order by a.store_id) as store_id, listagg(a.transaction_type,',') within group (order by a.transaction_type) as transaction_type,
		sum(case when a.transaction_type in (2,3) and  a.transaction_date<'".change_date_format($from_date,'','/',1)."' then a.cons_quantity else 0 end) as issue_total_opening,
		sum(case when a.transaction_type=2 and c.knit_dye_source=1 and c.issue_purpose<>5 and a.transaction_date  between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as issue_inside,
		sum(case when a.transaction_type=2 and c.knit_dye_source!=1 and c.issue_purpose<>5 and a.transaction_date  between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as issue_outside,
		sum(case when a.transaction_type=3 and c.entry_form=8 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as rcv_return,
		sum(case when a.transaction_type=2 and c.issue_purpose=5 and a.transaction_date between '".change_date_format($from_date,'','/',1)."' and '".change_date_format($to_date,'','/',1)."' then a.cons_quantity else 0 end) as issue_loan
		from inv_transaction a, inv_issue_master c
		where a.mst_id=c.id and a.item_category=1 and a.status_active=1 and a.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.prod_id";  //die;
		
		$result_sql_issue=sql_select($sql_issue);
		foreach($result_sql_issue as $row)
		{
			$issue_array[$row[csf("prod_id")]]['store_id']=$row[csf("store_id")];
			$issue_array[$row[csf("prod_id")]]['transaction_type']=$row[csf("transaction_type")];
			$issue_array[$row[csf("prod_id")]]['issue_total_opening']=$row[csf("issue_total_opening")];
			$issue_array[$row[csf("prod_id")]]['issue_inside']=$row[csf("issue_inside")];
			$issue_array[$row[csf("prod_id")]]['issue_outside']=$row[csf("issue_outside")];
			$issue_array[$row[csf("prod_id")]]['rcv_return']=$row[csf("rcv_return")];
			$issue_array[$row[csf("prod_id")]]['issue_loan']=$row[csf("issue_loan")];
		}
	}
	//var_dump($issue_array);
	
	$date_array=array();
	if($db_type==0)
		$returnRes_date="select prod_id, min(transaction_date) as min_date, max(transaction_date) as max_date from inv_transaction where is_deleted=0 and status_active=1 group by prod_id";
	else if ($db_type==2)
		$returnRes_date="select prod_id, min(transaction_date) as min_date, max(transaction_date) as max_date from inv_transaction where is_deleted=0 and status_active=1 group by prod_id";
	
	$result_returnRes_date = sql_select($returnRes_date);
	foreach($result_returnRes_date as $row)	
	{
		$date_array[$row[csf("prod_id")]]['min_date']=$row[csf("min_date")];
		$date_array[$row[csf("prod_id")]]['max_date']=$row[csf("max_date")];
	}
	//var_dump($date_array);		
/*	$sql="select id, supplier_id, store_id, yarn_count_id, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color, lot, allocated_qnty, available_qnty from  product_details_master 
	where item_category_id=1 and status_active=1 and is_deleted=0 $search_cond group by id, supplier_id, store_id, yarn_count_id, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, color, lot, allocated_qnty, available_qnty order by yarn_count_id, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_type, id"; 	
*/
$sql="select c.id, c.supplier_id, c.store_id, c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.yarn_type, c.color, c.lot, c.allocated_qnty, c.available_qnty from inv_transaction a,inv_receive_master b,  product_details_master c
	where c.item_category_id=1 and c.status_active=1 and c.is_deleted=0 and b.entry_form=1 and b.id=a.mst_id and a.prod_id=c.id and a.prod_id=c.id $search_cond group by c.id, c.supplier_id, c.store_id, c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.yarn_type, c.color, c.lot, c.allocated_qnty, c.available_qnty order by c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.yarn_type, c.id"; 	
	
//echo $sql;
	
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
                            <? if($from_date!="" || $to_date!="")echo "From ".change_date_format($from_date,'dd-mm-yyyy')." To ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                        </td>
                    </tr>
                    <tr>
                        <th rowspan="2" width="30">SL</th>
                        <th colspan="7">Description</th>
                        <th rowspan="2" width="110">Opening Stock</th>
                        <th colspan="5">Receive</th>
                        <th colspan="5">Delivery</th>
                        <th rowspan="2" width="100">Stock In Hand</th>
                        <? 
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
                        <th rowspan="2" width="">DOH</th>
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
                        <th width="90">Loan</th>
                        <th width="100">Total Receved</th>
                        <th width="90">Inside</th>
                        <th width="90">Outside</th>
                        <th width="90">Receive Return</th>
                        <th width="90">Loan</th>
                        <th width="100">Total Delivery</th> 
                    </tr> 
                </thead>
          </table>  
          <div style="width:<? echo $table_width+20; ?>px; overflow-y:scroll; max-height:250px" id="scroll_body" > 
          <table width="<? echo $table_width; ?>" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id=""  >   
			<?
						
            foreach($result as $row)
            {
                if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
				if($receive_array[$row[csf("id")]]['transaction_type']==2 || $receive_array[$row[csf("id")]]['transaction_type']==3)
                    $stylecolor='style="color:#A61000"';
                else
                    $stylecolor='style="color:#000000"'; 
				                    
                $compositionDetails = $composition[$row[csf("yarn_comp_type1st")]]." ".$row[csf("yarn_comp_percent1st")]."%\n";
                if($row[csf("yarn_comp_type2nd")]!=0) $compositionDetails.=$composition[$row[csf("yarn_comp_type2nd")]]." ".$row[csf("yarn_comp_percent2nd")]."%";
                
				//if($store_wise==1) $store_cond=" and a.store_id=".$row[csf("store_id")]; else $store_cond="";
				$openingBalance = $receive_array[$row[csf("id")]]['rcv_total_opening']-$issue_array[$row[csf("id")]]['issue_total_opening'];
                
                $totalRcv = $receive_array[$row[csf("id")]]['purchase']+$receive_array[$row[csf("id")]]['rcv_inside_return']+$receive_array[$row[csf("id")]]['rcv_outside_return']+$receive_array[$row[csf("id")]]['rcv_loan'];
                $totalIssue = $issue_array[$row[csf("id")]]['issue_inside']+$issue_array[$row[csf("id")]]['issue_outside']+$issue_array[$row[csf("id")]]['rcv_return']+$issue_array[$row[csf("id")]]['issue_loan'];
                $stockInHand=$openingBalance+$totalRcv-$totalIssue;
                 
                //subtotal and group-----------------------
                $check_string=$row[csf("yarn_count_id")]. $compositionDetails.$row[csf("yarn_type")];
                if( in_array($check_string,$checkArr) )
                {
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
                   $total_alocatted +=$row[csf("allocated_qnty")];
                   $total_free_stock+=$row[csf("available_qnty")];
                }
                else
                {
                    $checkArr[$i]=$check_string;
                    if($i>1)
                    {
                    ?>
                        <tr bgcolor="#CCCCCC" style="font-weight:bold">
                            <td colspan="8" align="right">Sub Total</td>
                            <td width="110" align="right"><? echo number_format($total_opening_balance,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_purchase,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_inside_return,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_outside_return,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_rcv_loan,2); ?></td>
                            <td width="100" align="right"><? echo number_format($total_total_rcv,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_issue_inside,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_issue_outside,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_receive_return,2); ?></td>
                            <td width="90" align="right"><? echo number_format($total_issue_loan,2); ?></td>
                            <td width="100" align="right"><? echo number_format($total_total_delivery,2); ?></td> 
                            <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                            <? 
								if($store_wise==1) 
								{
									echo '<td width="100">&nbsp;</td>';
								}
								else
								{
									if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($total_alocatted,2).'</td>'; else echo '<td width="100" align="right">&nbsp;</td>';
									if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($total_free_stock,2).'</td>'; else echo '<td width="100" align="right">'.number_format($total_stock_in_hand,2).'</td>';
								} 
							?> 
                            <td width="50" align="right">&nbsp;</td> 
                            <td width="" align="right">&nbsp;</td> 
                        </tr>
                    <?
                    }
                    $total_opening_balance=$openingBalance;
                    $total_purchase=$receive_array[$row[csf("id")]]['purchase'];
                    $total_inside_return=$receive_array[$row[csf("id")]]['rcv_inside_return'];
                    $total_outside_return=$receive_array[$row[csf("id")]]['rcv_outside_return'];
                    $total_rcv_loan=$receive_array[$row[csf("id")]]['rcv_loan'];
                    $total_total_rcv=$totalRcv;
                    $total_issue_inside=$issue_array[$row[csf("id")]]['issue_inside'];
                    $total_issue_outside=$issue_array[$row[csf("id")]]['issue_outside'];
                    $total_receive_return=$issue_array[$row[csf("id")]]['rcv_return'];
                    $total_issue_loan=$issue_array[$row[csf("id")]]['issue_loan'];
                    $total_total_delivery=$totalIssue;
                    $total_stock_in_hand=$stockInHand;
                    $total_alocatted=0;
                    $total_free_stock=0;
                }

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
                   $grand_total_alocatted +=0;
                   $grand_total_free_stock+=0;
				?>                                 
					<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
						<td width="30"><? echo $i; ?></td>								
						<td width="60"><? echo $row[csf("id")]; ?></td>                                 
						<td width="60"><p><? echo $yarn_count_arr[$row[csf("yarn_count_id")]]; ?></p></td>
						<td width="100"><p><? echo $compositionDetails; ?></p></td>
						<td width="100"><p><? echo $yarn_type[$row[csf("yarn_type")]]; ?></p></td> 
						<td width="80"><p><? echo $color_name_arr[$row[csf("color")]]; ?></p></td> 
						<td width="100"><p><? echo $row[csf("lot")]; ?></p></td> 
						<td width="80"><p><? echo $supplierArr[$row[csf("supplier_id")]]; ?></p></td>  
						<td width="110" align="right"><p><? echo number_format($openingBalance,2); ?></p></td>
						
						<td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['purchase'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_inside_return'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_outside_return'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($receive_array[$row[csf("id")]]['rcv_loan'],2); ?></p></td>
						
						<td width="100" align="right"><p><? echo number_format($totalRcv,2); ?></p></td>
						
						<td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_inside'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_outside'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['rcv_return'],2); ?></p></td>
						<td width="90" align="right"><p><? echo number_format($issue_array[$row[csf("id")]]['issue_loan'],2); ?></p></td>                                        
						<td width="100" align="right"><p><? echo number_format($totalIssue,2); ?></p></td>
						<td width="100" align="right"><? echo number_format($stockInHand,2); ?></td> 
						<?
							if($store_wise==1) 
							{
								echo '<td width="100"><p>'.$store_arr[$row[csf("store_id")]].'</p></td>';
							}
							else
							{
								if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($row[csf("allocated_qnty")],2).'</td>'; else echo '<td width="100" align="right">'.'</td>';
								if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($row[csf("available_qnty")],2).'</td>'; else echo '<td width="100" align="right">'.number_format($stockInHand,2).'</td>';
							}
							//$returnRes=explode(",",$date_array[$row[csf("id")]]['transaction_date']);
							//echo change_date_format(date());//die;
							$ageOfDays = datediff("d",$date_array[$row[csf("id")]]['min_date'],date("Y-m-d"));
							$daysOnHand = datediff("d",$date_array[$row[csf("id")]]['max_date'],date("Y-m-d"));


						?>  
						<td width="50" align="right"><? echo $ageOfDays; //$ageOfDays; ?></td> 
						<td width="" align="right"><? echo $daysOnHand; //$daysOnHand; ?></td>
					</tr>
                <? 												
                    $i++; 
					
                } 
				?> <!---- END FOREACH LOOP-----> 
                <tr bgcolor="#CCCCCC" style="font-weight:bold">
                    <td colspan="8" align="right">Sub Total</td>
                    <td width="110" align="right"><? echo number_format($total_opening_balance,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_purchase,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_inside_return,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_outside_return,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_rcv_loan,2); ?></td>
                    <td width="100" align="right"><? echo number_format($total_total_rcv,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_issue_inside,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_issue_outside,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_receive_return,2); ?></td>
                    <td width="90" align="right"><? echo number_format($total_issue_loan,2); ?></td>
                    <td width="100" align="right"><? echo number_format($total_total_delivery,2); ?></td>
                    <td width="100" align="right"><? echo number_format($total_stock_in_hand,2); ?></td>
                    <? 
						if($store_wise==1) 
						{
							echo '<td width="100">&nbsp;</td>';
						}
						else
						{
							if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($total_alocatted,2).'</td>'; else echo '<td width="100" align="right">&nbsp;</td>';
							if($allocated_qty_variable_settings==1) echo '<td width="100" align="right">'.number_format($total_free_stock,2).'</td>'; else echo '<td width="100" align="right">'.number_format($total_stock_in_hand,2).'</td>';
						} 
					?> 
                    <td width="50" align="right">&nbsp;</td> 
                    <td width="" align="right">&nbsp;</td>  
                </tr>
            </table>  
        </div>  
        <table width="<? echo $table_width; ?>" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_footer">  
            <tr class="tbl_bottom">
                <td width="30"></td>
                <td width="60"></td>
                <td width="60"></td>
                <td width="100"></td>
                <td width="100"></td>
                <td width="80"></td>
                <td width="100"></td>
                <td width="80" align="right">Grand Total</td>
                <td width="110" align="right" id="value_total_opening_balance"><? echo number_format($grand_total_opening_balance,2); ?></td>
                <td width="90" align="right" id="value_total_purchase"><? echo number_format($grand_total_purchase,2); ?></td>
                <td width="90" align="right" id="value_total_inside_return"><? echo number_format($grand_total_inside_return,2); ?></td>
                <td width="90" align="right" id="value_total_outside_return"><? echo number_format($grand_total_outside_return,2); ?></td>
                <td width="90" align="right" id="value_total_rcv_loan"><? echo number_format($grand_total_rcv_loan,2); ?></td>
                <td width="100" align="right" id="value_total_total_rcv"><? echo number_format($grand_total_total_rcv,2); ?></td>
                <td width="90" align="right" id="value_total_issue_inside"><? echo number_format($grand_total_issue_inside,2); ?></td>
                <td width="90" align="right" id="value_total_issue_outside"><? echo number_format($grand_total_issue_outside,2); ?></td>
                <td width="90" align="right" id="value_total_receive_return"><? echo number_format($grand_total_receive_return,2); ?></td>
                <td width="90" align="right" id="value_total_issue_loan"><? echo number_format($grand_total_issue_loan,2); ?></td>
                <td width="100" align="right" id="value_total_total_delivery"><? echo number_format($grand_total_total_delivery,2); ?></td>
                <td width="100" align="right" id="value_total_stock_in_hand"><? echo number_format($grand_total_stock_in_hand,2); ?></td>
                <? 
					if($store_wise==1) 
					{
						echo '<td width="100">&nbsp;</td>';
					}
					else
					{
						if($allocated_qty_variable_settings==1) echo '<td width="100" align="right" id="value_total_alocatted">'.number_format($grand_total_alocatted,2).'</td>'; else echo '<td width="100" align="right" id="value_total_alocatted">&nbsp;</td>';
						if($allocated_qty_variable_settings==1) echo '<td width="100" align="right" id="value_total_free_stock">'.number_format($grand_total_free_stock,2).'</td>'; else echo '<td width="100" align="right" id="value_total_free_stock">'.number_format($grand_total_stock_in_hand,2).'</td>';
					} 
				?>  
                <td width="50" align="right">&nbsp;</td> 
                <td width="" align="right">&nbsp;</td>  
            </tr>
        </table>
    </div>    
	<?	 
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
?>
