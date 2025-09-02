<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


if ($action=="item_account_popup")
{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, '');
	extract($_REQUEST);
	$data=explode('_',$data);
	//print_r ($data);  
?>	
    <script>
	var selected_id = new Array, selected_name = new Array(); selected_attach_id = new Array();
	function check_all_data()
	{
		var tbl_row_count = document.getElementById('list_view' ).rows.length;
		tbl_row_count = tbl_row_count - 1;

		for( var i = 1; i <= tbl_row_count; i++ )
		{
			$('#tr_'+i).trigger('click'); 
		}
	}
	 
	function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
	function js_set_value(id)
	{
		alert (id)
		var str=id.split("_");
		toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFFF' );
		var strdt=str[2];
		str=str[1];
	
		if( jQuery.inArray(  str , selected_id ) == -1 ) {
			selected_id.push( str );
			selected_name.push( strdt );
		}
		else {
			for( var i = 0; i < selected_id.length; i++ ) {
				if( selected_id[i] == str  ) break;
			}
			selected_id.splice( i, 1 );
			selected_name.splice( i,1 );
		}
		var id = '';
		var ddd='';
		for( var i = 0; i < selected_id.length; i++ ) {
			id += selected_id[i] + ',';
			ddd += selected_name[i] + ',';
		}
		id = id.substr( 0, id.length - 1 );
		ddd = ddd.substr( 0, ddd.length - 1 );
		$('#item_account_id').val( id );
		$('#item_account_val').val( ddd );
	} 
		  
	</script>
     <input type="hidden" id="item_account_id" />
     <input type="hidden" id="item_account_val" />
 <?
	
	$sql="SELECT id, item_category_id, product_name_details from product_details_master where item_category_id=$data[1] and status_active=1 and is_deleted=0"; 
	$arr=array(0=>$item_category);
	echo  create_list_view("list_view", "Item Category,Fabric Description,Product ID", "120,250,60","490","300",0, $sql, "js_set_value", "id,product_name_details", "", 1, "item_category_id,0,0", $arr, "item_category_id,product_name_details,id", "","setFilterGrid('list_view',-1);","0,0,0","",1) ;
	//echo create_list_view("tbl_list_search", "Party Name", "380","380","270",0, $sql , "js_set_value", "id,party_name", "", 1, "0", $arr , "party_name", "",'setFilterGrid("tbl_list_search",-1);','0','',1) ;

	exit();
}

if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	if ($cbo_company_id==0) $company_id =""; else $company_id =" and a.company_id='$cbo_company_id'";
	if ($txt_product_id=="") 
	{
		$item_account=""; 
		$prod_cond="";
	}
	else 
	{
		$item_account=" and a.prod_id in ($txt_product_id)";
		$prod_cond=" and a.id in ($txt_product_id)";
	}
	
	if ($cbo_store_id==0){ $store_id="";}else{$store_id=" and a.store_id='$cbo_store_id'";}
	
	if($db_type==0) 
	{
		$from_date=change_date_format($from_date,'yyyy-mm-dd');
		$to_date=change_date_format($to_date,'yyyy-mm-dd');
	}
	else if($db_type==2) 
	{
		$from_date=change_date_format($from_date,'','',1);
		$to_date=change_date_format($to_date,'','',1);
	}
	
	$companyArr = return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0","id","company_name"); 
	$determinaArr = return_library_array("select id,construction from lib_yarn_count_determina_mst where status_active=1 and is_deleted=0","id","construction");
	
	$data_array=array();
		
	$sql_scrap="select b.prod_id, sum(case when a.selling_date<'".$from_date."' then b.sales_qty else 0 end) as sales_total_opening, sum(case when a.selling_date between '".$from_date."' and '".$to_date."' then b.sales_qty else 0 end) as sales_qty from  inv_scrap_sales_mst a, inv_scrap_sales_dtls b where a.id=b.mst_id and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.prod_id";
	$sql_scrap_result=sql_select($sql_scrap);
	foreach($sql_scrap_result as $row)
	{
		$data_array[$row[csf('prod_id')]]['opening']=$row[csf('sales_total_opening')];
		$data_array[$row[csf('prod_id')]]['scrip']=$row[csf('sales_qty')];
	}
	
	//echo $rpt_type;die;
		
	ob_start();	
	if($rpt_type==1)
	{
		?>
		<div>
			<table style="width:1100px" border="1" cellpadding="2" cellspacing="0"  id="caption" rules="all"> 
				<thead>
					<tr class="form_caption" style="border:none;">
						<td colspan="11" align="center" style="border:none;font-size:16px; font-weight:bold" ><? echo $report_title; ?></td> 
					</tr>
					<tr class="form_caption" style="border:none;">
						<td colspan="11" align="center" style="border:none; font-size:14px;">
						   <b>Company Name : <? echo $companyArr[$cbo_company_id]; ?></b>                               
						</td>
					</tr>
					<tr class="form_caption" style="border:none;">
						<td colspan="11" align="center" style="border:none;font-size:12px; font-weight:bold">
							<? if($from_date!="" || $to_date!="") echo "From : ".change_date_format($from_date)." To : ".change_date_format($to_date)."" ;?>
						</td>
					</tr>
				</thead>
			</table>
			<table width="1120" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all">
				<thead>
					<tr>
						<th rowspan="2" width="40">SL</th>
						<th rowspan="2" width="60">Prod.ID</th>
						<th colspan="4">Description</th>
						<th rowspan="2" width="110">Opening Stock</th>
						<th rowspan="2" width="100">Reject Qty.</th>
						<th rowspan="2" width="100">Scrap Out Qty</th>
						<th rowspan="2" width="100">Closing Stock</th>
						<th rowspan="2">Remarks</th>
					</tr>
					<tr>                         
						<th width="120">Construction</th>
						<th width="180">Composition</th>
						<th width="70">GSM</th>
						<th width="100">Dia/Width</th>
					</tr> 
				</thead>
			</table>
			<div style="width:1120px; max-height:350px; overflow-y:scroll" id="scroll_body" > 
				<table width="1100" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body">
				<?
					$composition_arr=array(); $i=1;
					$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
					$deterdata_array=sql_select($sql_deter);
					if(count($deterdata_array)>0)
					{
						foreach( $deterdata_array as $row )
						{
							if(array_key_exists($row[csf('id')],$composition_arr))
							{
								$composition_arr[$row[csf('id')]]=$composition_arr[$row[csf('id')]]." ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
							}
							else
							{
								$composition_arr[$row[csf('id')]]=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
							}
						}
					}
					
					$sql = "select a.id, a.detarmination_id, b.gsm, b.width, 
					sum(case when c.transaction_type=1 and c.transaction_date<'".$from_date."' then c.cons_reject_qnty else 0 end) as rej_total_opening,
					sum(case when c.transaction_type=1 and c.transaction_date between '".$from_date."' and '".$to_date."' then c.cons_reject_qnty else 0 end) as rej_qty 
					from product_details_master a, pro_grey_prod_entry_dtls b, inv_transaction c 
					where c.company_id='$cbo_company_id' and a.id=b.prod_id and b.trans_id=c.id and c.transaction_type=1 and c.cons_reject_qnty!=0 and c.cons_reject_qnty!=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.item_category_id='$cbo_category_id' and c.item_category='$cbo_category_id' $prod_cond group by a.id, a.detarmination_id, b.gsm, b.width order by a.id ASC";
					 	
					//$trans; die;
					$result = sql_select($sql);
					foreach($result as $row)
					{
						if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
		
						$opening=$row[csf("rej_total_opening")]-$data_array[$row[csf('id')]]['opening'];
						$reject_qty=$row[csf("rej_qty")];
						$scrap_out_qty=$data_array[$row[csf('id')]]['scrip'];
						
						$closingStock=$opening+$reject_qty-$scrap_out_qty;
						$tot_opening+=$opening;
						$tot_reject_qty+=$reject_qty;
						$tot_scrap_out_qty+=$scrap_out_qty;
						$tot_closingStock+=$closingStock;
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
								<td width="40"><? echo $i; ?></td>	
								<td width="60" align="center"><p><? echo $row[csf("id")]; ?></p></td>
								<td width="120"><? echo $determinaArr[$row[csf("detarmination_id")]]; ?></td>                                 
								<td width="180"><p><? echo $composition_arr[$row[csf('detarmination_id')]]; ?></p></td>
								<td width="70"><p><? echo $row[csf("gsm")]; ?></p></td> 
								<td width="100"><p><? echo $row[csf("width")]; ?></p></td> 
								<td width="110" align="right"><p><? echo number_format($opening,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($reject_qty,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($scrap_out_qty,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($closingStock,2); ?></p></td>
								<td>&nbsp;</td>
							</tr>
						<? 												
						 $i++; 				
						}
					?>
				</table>
			</div> 
			<table width="1120" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all" > 
			   <tr>
					<td width="40" align="right">&nbsp;</th>
					<td width="60" align="right">&nbsp;</th>  
					<td width="120" align="right">&nbsp;</th>
					<td width="180" align="right">&nbsp;</th>
					<td width="70" align="right">&nbsp;</th>
					<td width="100" align="right">Total</th>
					<td width="110" align="right" id="value_tot_opening"><? echo number_format($tot_opening,2);  ?></td>
					<td width="100" align="right" id="value_tot_reject_qty"><? echo number_format($tot_reject_qty,2);  ?></td>
					<td width="100" align="right" id="value_tot_scrap_out_qty"><? echo number_format($tot_scrap_out_qty,2);  ?></td>
					<td width="100" align="right" id="value_tot_closingStock"><? echo number_format($tot_closingStock,2);  ?></td>
					<td align="right">&nbsp;</td>
				</tr>
			</table>
		</div>
		<?
	}
	else if($rpt_type==2)
	{
		if ($txt_product_id=="") 
		{
			$prod_cond="";
		}
		else 
		{
			$prod_cond=" and b.prod_id in ($txt_product_id)";
		}
		?>
		<div style="width:1720px;">
			<table style="width:1700px" border="1" cellpadding="2" cellspacing="0"  id="caption" rules="all"> 
				<thead>
					<tr class="form_caption" style="border:none;">
						<td colspan="18" align="center" style="border:none;font-size:16px; font-weight:bold" ><? echo $report_title; ?></td> 
					</tr>
					<tr class="form_caption" style="border:none;">
						<td colspan="18" align="center" style="border:none; font-size:14px;">
						   <b>Company Name : <? echo $companyArr[$cbo_company_id]; ?></b>                               
						</td>
					</tr>
					<tr class="form_caption" style="border:none;">
						<td colspan="18" align="center" style="border:none;font-size:12px; font-weight:bold">
							<? if($from_date!="" || $to_date!="") echo "From : ".change_date_format($from_date)." To : ".change_date_format($to_date)."" ;?>
						</td>
					</tr>
				</thead>
			</table>
			<table width="1720" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all">
				<thead>
					<tr>
						<th rowspan="2" width="40">SL</th>
						<th rowspan="2" width="60">Job No</th>
                        <th rowspan="2" width="50">Year</th>
                        <th rowspan="2" width="120">Buyer</th>
                        <th rowspan="2" width="130">Stype</th>
                        <th rowspan="2" width="130">Order</th>
                        <th rowspan="2" width="130">Fabric Booking No</th>
                        <th rowspan="2" width="60">Prod.ID</th>
						<th colspan="4">Description</th>
						<th rowspan="2" width="110">Opening Stock</th>
						<th rowspan="2" width="100">Reject Qty.</th>
						<th rowspan="2" width="100">Scrap Out Qty</th>
						<th rowspan="2" width="100">Closing Stock</th>
						<th rowspan="2">Remarks</th>
					</tr>
					<tr>                         
						<th width="120">Construction</th>
						<th width="180">Composition</th>
						<th width="70">GSM</th>
						<th width="100">Dia/Width</th>
					</tr> 
				</thead>
			</table>
			<div style="width:1720px; max-height:350px; overflow-y:scroll" id="scroll_body" > 
				<table width="1700" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body">
				<?
					$composition_arr=array(); $i=1;
					$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
					$deterdata_array=sql_select($sql_deter);
					if(count($deterdata_array)>0)
					{
						foreach( $deterdata_array as $row )
						{
							if(array_key_exists($row[csf('id')],$composition_arr))
							{
								$composition_arr[$row[csf('id')]]=$composition_arr[$row[csf('id')]]." ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
							}
							else
							{
								$composition_arr[$row[csf('id')]]=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
							}
						}
					}
					
					/*$sql = "select a.id, a.detarmination_id, b.gsm, b.width, 
					sum(case when c.transaction_type=1 and c.transaction_date<'".$from_date."' then c.cons_reject_qnty else 0 end) as rej_total_opening,
					sum(case when c.transaction_type=1 and c.transaction_date between '".$from_date."' and '".$to_date."' then c.cons_reject_qnty else 0 end) as rej_qty 
					from product_details_master a, pro_grey_prod_entry_dtls b, inv_transaction c 
					where c.company_id='$cbo_company_id' and a.id=b.prod_id and b.trans_id=c.id and c.transaction_type=1 and c.cons_reject_qnty!=0 and c.cons_reject_qnty!=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.item_category_id='$cbo_category_id' and c.item_category='$cbo_category_id' $prod_cond group by a.id, a.detarmination_id, b.gsm, b.width order by a.id ASC";*/
					
					$buyer_arr = return_library_array("select id, buyer_name from lib_buyer","id","buyer_name"); 
					//$booking_arr = return_library_array("select id, booking_no from wo_booking_mst","id","booking_no");
					
					$sql_prod=sql_select("select id, item_description, detarmination_id from product_details_master");
					$prod_data_arr=array();
					foreach($sql_prod as $row)
					{
						$prod_data_arr[$row[csf("id")]]['id']=$row[csf("id")];
						$prod_data_arr[$row[csf("id")]]['item_description']=$row[csf("item_description")];
						$prod_data_arr[$row[csf("id")]]['detarmination_id']=$row[csf("detarmination_id")];
					}
					
					$sql_detail=sql_select("select id, trans_id, gsm, width from pro_grey_prod_entry_dtls");
					$dtls_data_arr=array();
					foreach($sql_detail as $row)
					{
						$dtls_data_arr[$row[csf("trans_id")]]['id']=$row[csf("id")];
						$dtls_data_arr[$row[csf("trans_id")]]['trans_id']=$row[csf("trans_id")];
						$dtls_data_arr[$row[csf("trans_id")]]['gsm']=$row[csf("gsm")];
						$dtls_data_arr[$row[csf("trans_id")]]['width']=$row[csf("width")];
					}
					
					if($db_type==0) $select_year=" year(a.insert_date) as job_yer"; else if($db_type==2) $select_year=" to_char(a.insert_date,'YYYY') as job_yer";
					$job_sql=sql_select("select a.id as job_id, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, $select_year , b.id as po_id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst");
					$order_data_arr=array();
					foreach($job_sql as $row)
					{
						$order_data_arr[$row[csf("po_id")]]['po_id']=$row[csf("po_id")];
						$order_data_arr[$row[csf("po_id")]]['job_id']=$row[csf("job_id")];
						$order_data_arr[$row[csf("po_id")]]['job_no_prefix_num']=$row[csf("job_no_prefix_num")];
						$order_data_arr[$row[csf("po_id")]]['buyer_name']=$row[csf("buyer_name")];
						$order_data_arr[$row[csf("po_id")]]['style_ref_no']=$row[csf("style_ref_no")];
						$order_data_arr[$row[csf("po_id")]]['job_yer']=$row[csf("job_yer")];
						$order_data_arr[$row[csf("po_id")]]['po_number']=$row[csf("po_number")];
					}
					
					$sql_production=sql_select("select id, receive_basis, booking_id, booking_no from inv_receive_master where entry_form=2");
					$product_data_arr=array();
					foreach($sql_production as $row)
					{
						$product_data_arr[$row[csf("id")]]['id']=$row[csf("id")];
						$product_data_arr[$row[csf("id")]]['receive_basis']=$row[csf("receive_basis")];
						$product_data_arr[$row[csf("id")]]['booking_id']=$row[csf("booking_id")];
						$product_data_arr[$row[csf("id")]]['booking_no']=$row[csf("booking_no")];
					}
					
					$plan_booking_arr = return_library_array("select a.id, b.booking_no from ppl_planning_info_entry_dtls a, ppl_planning_info_entry_mst b where a.mst_id=b.id","id","booking_no");
					
					
					
					$sql_new="select a.id as receive_id, a.receive_basis, a.booking_id, a.booking_no, a.entry_form, b.id as trans_id, b.prod_id, c.po_breakdown_id,
					sum(case when c.trans_type=1 and b.transaction_date<'".$from_date."' then c.reject_qty else 0 end) as rej_total_opening,
					sum(case when c.trans_type=1 and b.transaction_date between '".$from_date."' and '".$to_date."' then c.reject_qty else 0 end) as rej_qty 
					from inv_receive_master a, inv_transaction b, order_wise_pro_details c 
					where a.id=b.mst_id and b.id=c.trans_id and a.entry_form in(2,22) and c.entry_form in(2,22) and a.company_id='$cbo_company_id' and b.item_category='$cbo_category_id' and b.transaction_type=1 and c.trans_type=1 and c.reject_qty!=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0  $prod_cond 
					group by a.id, a.receive_basis, a.booking_id, a.booking_no, a.entry_form, b.id, b.prod_id, c.po_breakdown_id";
					
					//echo $sql_new;die;
					
					
					 	
					//$trans; die;
					$result = sql_select($sql_new);
					foreach($result as $row)
					{
						if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
		
						$opening=$row[csf("rej_total_opening")]-$data_array[$row[csf('prod_id')]]['opening'];
						$reject_qty=$row[csf("rej_qty")];
						$scrap_out_qty=$data_array[$row[csf('prod_id')]]['scrip'];
						
						$closingStock=$opening+$reject_qty-$scrap_out_qty;
						$tot_opening+=$opening;
						$tot_reject_qty+=$reject_qty;
						$tot_scrap_out_qty+=$scrap_out_qty;
						$tot_closingStock+=$closingStock;
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
								<td width="40"><? echo $i; ?></td>	
								<td width="60" align="center"><p><? echo $order_data_arr[$row[csf("po_breakdown_id")]]['job_no_prefix_num'] ; ?></p></td>
                                <td width="50" align="center"><p><? echo $order_data_arr[$row[csf("po_breakdown_id")]]['job_yer']; ?></p></td>
                                <td width="120" align="center"><p><? echo $buyer_arr[$order_data_arr[$row[csf("po_breakdown_id")]]['buyer_name']]; ?></p></td>
                                <td width="130" align="center"><p><? echo $order_data_arr[$row[csf("po_breakdown_id")]]['style_ref_no']; ?></p></td>
                                <td width="130" align="center"><p><? echo $order_data_arr[$row[csf("po_breakdown_id")]]['po_number']; ?></p></td>
                                <td width="130" align="center"><p>
								<?
								 if($row[csf("entry_form")]==2)
								 {
									 if($row[csf("receive_basis")]==1) echo $row[csf("booking_no")];
									 else if($row[csf("receive_basis")]==2) echo $plan_booking_arr[$row[csf("booking_id")]];
								 }
								 else if($row[csf("entry_form")]==22)
								 {
									 if($row[csf("receive_basis")]==9)
									 {
										 if($product_data_arr[$row[csf("booking_id")]]['receive_basis']==1) echo $product_data_arr[$row[csf("booking_id")]]['booking_no'];
										 else if($product_data_arr[$row[csf("booking_id")]]['receive_basis']==2) echo $plan_booking_arr[$product_data_arr[$row[csf("booking_id")]]['booking_id']];
									 }
									 else if($row[csf("receive_basis")]==2) echo $row[csf("booking_no")];
									 
								 }
								?>
                                &nbsp;</p></td>
                                <td width="60" align="center"><p><? echo $row[csf("prod_id")]; ?></p></td>
								<td width="120"><? echo $determinaArr[$prod_data_arr[$row[csf("prod_id")]]['detarmination_id']]; ?></td>                                 
								<td width="180"><p><? echo $composition_arr[$prod_data_arr[$row[csf("prod_id")]]['detarmination_id']]; ?></p></td>
								<td width="70" align="center"><p><? echo $dtls_data_arr[$row[csf("trans_id")]]['gsm']; ?></p></td> 
								<td width="100" align="center"><p><? echo $dtls_data_arr[$row[csf("trans_id")]]['width']; ?></p></td> 
								<td width="110" align="right"><p><? echo number_format($opening,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($reject_qty,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($scrap_out_qty,2); ?></p></td>
								<td width="100" align="right"><p><? echo number_format($closingStock,2); ?></p></td>
								<td>&nbsp;</td>
							</tr>
						<? 												
						 $i++; 				
						}
					?>
				</table>
			</div> 
			<table width="1720" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all" > 
			   <tr>
					<td width="40" align="right">&nbsp;</th>
                    <td width="60" align="right">&nbsp;</th>
                    <td width="50" align="right">&nbsp;</th>
                    <td width="120" align="right">&nbsp;</th>
                    <td width="130" align="right">&nbsp;</th>
                    <td width="130" align="right">&nbsp;</th>
                    <td width="130" align="right">&nbsp;</th>
					<td width="60" align="right">&nbsp;</th>  
					<td width="120" align="right">&nbsp;</th>
					<td width="180" align="right">&nbsp;</th>
					<td width="70" align="right">&nbsp;</th>
					<td width="100" align="right">Total</th>
					<td width="110" align="right" id="value_tot_opening"><? echo number_format($tot_opening,2);  ?></td>
					<td width="100" align="right" id="value_tot_reject_qty"><? echo number_format($tot_reject_qty,2);  ?></td>
					<td width="100" align="right" id="value_tot_scrap_out_qty"><? echo number_format($tot_scrap_out_qty,2);  ?></td>
					<td width="100" align="right" id="value_tot_closingStock"><? echo number_format($tot_closingStock,2);  ?></td>
					<td align="right">&nbsp;</td>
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
    echo "$html**$filename**$rpt_type"; 
    exit();
}
?>