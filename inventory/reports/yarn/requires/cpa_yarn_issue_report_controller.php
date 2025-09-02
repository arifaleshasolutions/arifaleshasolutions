<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id=$_SESSION['logic_erp']['user_id'];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$company_arr=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier", "id", "supplier_name"  );
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
$color_arr=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
$order_arr=return_library_array( "select id,po_number from wo_po_break_down", "id", "po_number"  );

	
if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 180, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$data $buyer_cond order by buy.buyer_name","id,buyer_name", 1, "--Select Buyer--", $selected, "","" );
	exit();
}

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$txt_cpa_booking_no=str_replace("'","",$txt_cpa_booking_no);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	
	$buyer_cond=$booking_cond="";
	if($cbo_buyer_name!=0) $buyer_cond=" and a.buyer_id=$cbo_buyer_name";
	if($txt_cpa_booking_no!="") $booking_cond=" and a.booking_id in(".$txt_cpa_booking_no.")";
	
	$dataArray_booking=sql_select( "select a.id, a.booking_no, a.booking_no_prefix_num, a.job_no from wo_booking_mst a where a.booking_type=1 and a.is_short=1 and a.company_id=$cbo_company_name $buyer_cond $booking_cond" );
	$booking_data_arr=$boking_check=array();
	foreach($dataArray_booking as $row)
	{
		$boking_check[$row[csf('id')]]=$row[csf('id')];
		$booking_data_arr[$row[csf('id')]]['booking_no']=$row[csf('booking_no')];
		$booking_data_arr[$row[csf('id')]]['booking_no_prefix_num']=$row[csf('booking_no_prefix_num')];
		$booking_data_arr[$row[csf('id')]]['job_no']=$row[csf('job_no')];
	}
	
	$dataArray_requisition=sql_select("select a.id, a.booking_no, a.booking_no_prefix_num, a.job_no, d.requisition_no from wo_booking_mst a, ppl_planning_info_entry_mst b, ppl_planning_info_entry_dtls c, ppl_yarn_requisition_entry d where a.booking_no=b.booking_no and b.id=c.mst_id and c.id=d.knit_id and a.booking_type=1 and a.is_short=1 and a.company_id=$cbo_company_name $buyer_cond $booking_cond group by d.requisition_no, a.id, a.booking_no, a.booking_no_prefix_num, a.job_no");
	$req_data_arr=$req_check=array();
	foreach($dataArray_requisition as $row)
	{
		$req_check[$row[csf('requisition_no')]]=$row[csf('requisition_no')];
		$req_data_arr[$row[csf('requisition_no')]]['booking_no']=$row[csf('booking_no')];
		$req_data_arr[$row[csf('requisition_no')]]['booking_no_prefix_num']=$row[csf('booking_no_prefix_num')];
		$req_data_arr[$row[csf('requisition_no')]]['job_no']=$row[csf('job_no')];
	}
	$product_data=sql_select("select id, yarn_count_id, yarn_comp_type1st, yarn_comp_percent1st, yarn_type, color from product_details_master where status_active=1 and item_category_id=1");
	$product_data_arr=array();
	foreach($product_data as $val)
	{
		$product_data_arr[$val[csf("id")]]['prod_id']=$val[csf("id")];
		$product_data_arr[$val[csf("id")]]['yarn_count_id']=$val[csf("yarn_count_id")];
		$product_data_arr[$val[csf("id")]]['yarn_comp_type1st']=$val[csf("yarn_comp_type1st")];
		$product_data_arr[$val[csf("id")]]['yarn_comp_percent1st']=$val[csf("yarn_comp_percent1st")];
		$product_data_arr[$val[csf("id")]]['yarn_type']=$val[csf("yarn_type")];
		$product_data_arr[$val[csf("id")]]['color']=$val[csf("color")];
	}
	ob_start();
	?>
    <div style="width:1220px" align="left">
    <fieldset style="width:100%;">
        <table cellpadding="0" cellspacing="0" width="1200">
            <tr>
               <td align="center" width="100%" colspan="12" style="font-size:16px"><strong><? echo $report_title; ?></strong></td>
            </tr>
            <tr>
               <td align="center" width="100%" colspan="12" style="font-size:16px"><strong><? echo $company_arr[$cbo_company_name]; ?></strong></td>
            </tr>
        </table>
        <div style="font-size:16px; font-weight:bold">In-house</div>
        <table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
            <thead>
                <th width="30">SL</th>
                <th width="100">Buyer Name</th>
                <th width="120">Order No</th>
                <th width="120">Job No</th>
                <th width="60">CPA NO</th>
                <th width="150">Issue Party Name</th>
                <th width="60">Yarn Count</th>
                <th width="120">Composition</th>
                <th width="100">Yarn Type</th>
                <th width="100">Colour</th>
                <th width="80">Yarn Issued Qty</th>
                <th >Remarks</th>
            </thead>
        </table>
        <div style="width:1220px; overflow-y: scroll; max-height:280px;" id="scroll_body">
			<table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table" id="tbl_body">    
                <tbody>
                <?
					$sql_inside="select a.id as mst_id, a.buyer_id, a.booking_id, a.knit_dye_source, a.knit_dye_company, a.remarks, b.id as trans_id, b.requisition_no, c.po_breakdown_id, c.prod_id, c.quantity 
					from inv_issue_master a, inv_transaction b, order_wise_pro_details c 
					where a.id=b.mst_id and b.id=c.trans_id and a.item_category=1 and a.entry_form=3 and a.company_id=$cbo_company_name and a.issue_date between '$txt_date_from' and '$txt_date_to' and b.item_category=1 and b.transaction_type=2 and a.issue_basis in(1,3) and b.receive_basis in(1,3) and a.knit_dye_source=1 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
					order by a.knit_dye_source,a.issue_number, a.issue_date";
					//echo $sql_inside;die;
					
					$result=sql_select($sql_inside);
					$i=1;$issue_qnty_inhouse=0;
					foreach($result as $row)
					{
						if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						$composition_id="";
						if($boking_check[$row[csf('booking_id')]]!="")
						{
							$composition_id=$product_data_arr[$row[csf('prod_id')]]['yarn_comp_type1st'];
							?>
							<tr bgcolor="<? echo $bgcolor;?>" onclick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
								<td width="30"><? echo $i; ?></td>
								<td width="100" ><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
								<td width="120"><p><? echo $order_arr[$row[csf("po_breakdown_id")]]; ?>&nbsp;</p></td>	
								<td width="120"><p><? echo $booking_data_arr[$row[csf('booking_id')]]['job_no']; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $booking_data_arr[$row[csf('booking_id')]]['booking_no_prefix_num']; ?>&nbsp;</p></td>
								<td width="150"><p><? echo $company_arr[$row[csf('knit_dye_company')]]; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $count_arr[$product_data_arr[$row[csf('prod_id')]]['yarn_count_id']]; ?>&nbsp;</p></td>
								<td width="120" ><p><? if($composition_id!="")  echo $composition[$composition_id]." ".$product_data_arr[$row[csf('prod_id')]]['yarn_comp_percent1st']."%"; ?>&nbsp;</p></td>
								<td width="100"><p><? echo $yarn_type[$product_data_arr[$row[csf('prod_id')]]['yarn_type']]; ?>&nbsp;</p></td>
								<td width="100" align="center"><p><? echo $color_arr[$product_data_arr[$row[csf('prod_id')]]['color']]; ?>&nbsp;</p></td>
								<td width="80" align="right"><p><? echo number_format($row[csf('quantity')],0); $issue_qnty_inhouse+=$row[csf('quantity')]; ?>&nbsp;</p></td>
								<td ><p><? echo $row[csf('remarks')]; ?>&nbsp;</p></td>
							</tr>   
							<?
							$i++;  
						}
						else if($req_check[$row[csf('requisition_no')]]!="")
						{
							?>
							<tr bgcolor="<? echo $bgcolor;?>" onclick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
								<td width="30"><? echo $i; ?></td>
								<td width="100" ><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
								<td width="120"><p><? echo $order_arr[$row[csf("po_breakdown_id")]]; ?>&nbsp;</p></td>	
								<td width="120"><p><? echo $req_data_arr[$row[csf('requisition_no')]]['job_no']; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $req_data_arr[$row[csf('requisition_no')]]['booking_no_prefix_num']; ?>&nbsp;</p></td>
								<td width="150"><p><? echo $company_arr[$row[csf('knit_dye_company')]]; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $count_arr[$product_data_arr[$row[csf('prod_id')]]['yarn_count_id']]; ?>&nbsp;</p></td>
								<td width="120" ><p><? if($composition_id!="")  echo $composition[$composition_id]." ".$product_data_arr[$row[csf('prod_id')]]['yarn_comp_percent1st']."%"; ?>&nbsp;</p></td>
								<td width="100"><p><? echo $yarn_type[$product_data_arr[$row[csf('prod_id')]]['yarn_type']]; ?>&nbsp;</p></td>
								<td width="100" align="center"><p><? echo $color_arr[$product_data_arr[$row[csf('prod_id')]]['color']]; ?>&nbsp;</p></td>
								<td width="80" align="right"><p><? echo number_format($row[csf('quantity')],0); $issue_qnty_inhouse+=$row[csf('quantity')]; ?>&nbsp;</p></td>
								<td ><p><? echo $row[csf('remarks')]; ?>&nbsp;</p></td>
							</tr>   
							<?
							$i++; 
						}
                        
					}
					?>
            	</tbody>
            </table>
        </div>
        <table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
            <tfoot>
                <th width="30">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="150">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="100">Sub Total:</th>
                <th width="80"><? echo number_format($issue_qnty_inhouse,0); ?></th>
                <th >&nbsp;</th>
            </tfoot>
        </table>
        <br />
        <div style="font-size:16px; font-weight:bold">Out-bound Subcontract</div>
        <table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
            <thead>
                <th width="30">SL</th>
                <th width="100">Buyer Name</th>
                <th width="120">Order No</th>
                <th width="120">Job No</th>
                <th width="60">CPA NO</th>
                <th width="150">Issue Party Name</th>
                <th width="60">Yarn Count</th>
                <th width="120">Composition</th>
                <th width="100">Yarn Type</th>
                <th width="100">Colour</th>
                <th width="80">Yarn Issued Qty</th>
                <th >Remarks</th>
            </thead>
        </table>
        <div style="width:1220px; overflow-y: scroll; max-height:280px;" id="scroll_body2">
			<table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table" id="tbl_body2">    
                <tbody>
                <?
					$sql_subcon="select a.id as mst_id, a.buyer_id, a.booking_id, a.knit_dye_source, a.knit_dye_company, a.remarks, b.id as trans_id, b.requisition_no, c.po_breakdown_id, c.prod_id, c.quantity 
					from inv_issue_master a, inv_transaction b, order_wise_pro_details c 
					where a.id=b.mst_id and b.id=c.trans_id and a.item_category=1 and a.entry_form=3 and a.company_id=$cbo_company_name and a.issue_date between '$txt_date_from' and '$txt_date_to' and b.item_category=1 and b.transaction_type=2 and a.issue_basis in(1,3) and b.receive_basis in(1,3) and a.knit_dye_source=3 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
					order by a.knit_dye_source,a.issue_number, a.issue_date";
					//echo $sql;die;
					$result_subcon=sql_select($sql_subcon);
					$j=1;$issue_qnty_subcon=0;
					foreach($result_subcon as $row)
					{
						if ($j%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
                    	$composition_id="";
						if($boking_check[$row[csf('booking_id')]]!="")
						{
							$composition_id=$product_data_arr[$row[csf('prod_id')]]['yarn_comp_type1st'];
							?>
							<tr bgcolor="<? echo $bgcolor;?>" onclick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
								<td width="30"><? echo $j; ?></td>
								<td width="100" ><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
								<td width="120"><p><? echo $order_arr[$row[csf("po_breakdown_id")]]; ?>&nbsp;</p></td>	
								<td width="120"><p><? echo $booking_data_arr[$row[csf('booking_id')]]['job_no']; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $booking_data_arr[$row[csf('booking_id')]]['booking_no_prefix_num']; ?>&nbsp;</p></td>
								<td width="150"><p><? echo $supplier_arr[$row[csf('knit_dye_company')]]; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $count_arr[$product_data_arr[$row[csf('prod_id')]]['yarn_count_id']]; ?>&nbsp;</p></td>
								<td width="120"><p><? if($composition_id!="")  echo $composition[$composition_id]." ".$product_data_arr[$row[csf('prod_id')]]['yarn_comp_percent1st']."%"; ?>&nbsp;</p></td>
								<td width="100"><p><? echo $yarn_type[$product_data_arr[$row[csf('prod_id')]]['yarn_type']]; ?>&nbsp;</p></td>
								<td width="100" align="center"><p><? echo $color_arr[$product_data_arr[$row[csf('prod_id')]]['color']]; ?>&nbsp;</p></td>
								<td width="80" align="right"><p><? echo number_format($row[csf('quantity')],0); $issue_qnty_subcon+=$row[csf('quantity')]; ?>&nbsp;</p></td>
								<td ><p><? echo $row[csf('remarks')]; ?>&nbsp;</p></td>
							</tr>   
							<?
							$j++;$i++;  
						}
						else if($req_check[$row[csf('requisition_no')]]!="")
						{
							?>
							<tr bgcolor="<? echo $bgcolor;?>" onclick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
								<td width="30"><? echo $j; ?></td>
								<td width="100" ><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
								<td width="120"><p><? echo $order_arr[$row[csf("po_breakdown_id")]]; ?>&nbsp;</p></td>	
								<td width="120"><p><? echo $req_data_arr[$row[csf('requisition_no')]]['job_no']; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $req_data_arr[$row[csf('requisition_no')]]['booking_no_prefix_num']; ?>&nbsp;</p></td>
								<td width="150"><p><? echo $supplier_arr[$row[csf('knit_dye_company')]]; ?>&nbsp;</p></td>
								<td width="60" align="center"><p><? echo $count_arr[$product_data_arr[$row[csf('prod_id')]]['yarn_count_id']]; ?>&nbsp;</p></td>
								<td width="120"><p><? if($composition_id!="")  echo $composition[$composition_id]." ".$product_data_arr[$row[csf('prod_id')]]['yarn_comp_percent1st']."%"; ?>&nbsp;</p></td>
								<td width="100"><p><? echo $yarn_type[$product_data_arr[$row[csf('prod_id')]]['yarn_type']]; ?>&nbsp;</p></td>
								<td width="100" align="center"><p><? echo $color_arr[$product_data_arr[$row[csf('prod_id')]]['color']]; ?>&nbsp;</p></td>
								<td width="80" align="right"><p><? echo number_format($row[csf('quantity')],0); $issue_qnty_subcon+=$row[csf('quantity')]; ?>&nbsp;</p></td>
								<td ><p><? echo $row[csf('remarks')]; ?>&nbsp;</p></td>
							</tr>   
							<?
							$j++; $i++;
						}
					}
					$gt_qnty=$issue_qnty_inhouse+$issue_qnty_subcon;
					?>
            	</tbody>
                
            </table>
        </div>
        <table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
            <tfoot>
                <th width="30">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="150">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="100">Sub Total:</th>
                <th width="80"><? echo number_format($issue_qnty_subcon,0); ?></th>
                <th ></th>
            </tfoot>
        </table>
        <table width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
            <tfoot>
                <th width="30">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="150">&nbsp;</th>
                <th width="60">&nbsp;</th>
                <th width="120">&nbsp;</th>
                <th width="100">&nbsp;</th>
                <th width="100">Grand Total:</th>
                <th width="80"><? echo number_format($gt_qnty,0); ?></th>
                <th ></th>
            </tfoot>
        </table>
    </div>
    </fieldset>      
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
	echo "$total_data####$filename";
	exit();
}
?>
