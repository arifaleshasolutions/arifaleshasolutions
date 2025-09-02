<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$user_id = $_SESSION['logic_erp']["user_id"];


$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
$location_arr=return_library_array("select id,location_name from  lib_location","id","location_name");
$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');


if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_location=str_replace("'","",$cbo_location);
	$cbo_item_category_id=str_replace("'","",$cbo_item_category_id);
	$txt_req_no=str_replace("'","",$txt_req_no);
	$cbo_job_year=str_replace("'","",$cbo_job_year);
	$txt_wo_no=str_replace("'","",$txt_wo_no);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	$str_cond=$str_cond_independ="";
	if($cbo_location>0) $str_cond.="and a.location_id='$cbo_location'";
	if($cbo_item_category_id>0) $str_cond.="and a.item_category_id='$cbo_item_category_id'";
	if($txt_req_no!="") $str_cond.="and a.requ_prefix_num like '%$txt_req_no%'";
	if($txt_wo_no!="") $str_cond.="and d.wo_number_prefix_num like '%$txt_wo_no%'";
	if($txt_date_from!="" && $txt_date_to!="") $str_cond.="and a.requisition_date between '$txt_date_from' and '$txt_date_to'";
	
	if($cbo_item_category_id>0) $str_cond_independ.="and a.item_category='$cbo_item_category_id'";
	if($txt_wo_no!="") $str_cond_independ.="and a.wo_number_prefix_num like '%$txt_wo_no%'";
	if($txt_date_from!="" && $txt_date_to!="") $str_cond_independ.="and a.wo_date between '$txt_date_from' and '$txt_date_to'";
	//echo $cbo_based_on;die;
	//LISTAGG(CAST(b.pi_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.pi_id) as pi_id
	if($db_type==2)
	{
		$sql_req_wo="select a.id as req_id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom,LISTAGG(CAST(b.required_for AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.required_for) as required_for, sum(b.quantity) as req_quantity, sum(b.amount) as amount, c.id as prod_id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, (c.item_description|| c.item_size) as product_name_details , d.id as wo_id, d.wo_number_prefix_num, d.supplier_id, d.wo_date, d.currency_id, sum(e.supplier_order_quantity) as wo_qnty, sum(e.amount) as wo_value
		from inv_purchase_requisition_mst a, product_details_master c,  inv_purchase_requisition_dtls b 
		left join  wo_non_order_info_dtls e  on  b.id=e.requisition_dtls_id and e.status_active=1 and e.is_deleted=0 
		left join wo_non_order_info_mst d on d.id=e.mst_id  and d.status_active=1 and d.is_deleted=0
		where a.id=b.mst_id and b.product_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id='$cbo_company_name' $str_cond
		group by  d.id, d.wo_number_prefix_num, d.supplier_id, d.wo_date, d.currency_id, a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom, c.id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.item_description,c.item_size
		order by d.id,c.id,a.id";
	}
	else if($db_type==0)
	{
		$sql_req_wo="select a.id as req_id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom,group_concat(b.required_for) as required_for, sum(b.quantity) as req_quantity, sum(b.amount) as amount, c.id as prod_id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, concat(c.item_description, c.item_size) as product_name_details, d.id as wo_id, d.wo_number_prefix_num, d.supplier_id, d.wo_date, d.currency_id, sum(e.supplier_order_quantity) as wo_qnty, sum(e.amount) as wo_value
		from inv_purchase_requisition_mst a, product_details_master c,  inv_purchase_requisition_dtls b 
		left join  wo_non_order_info_dtls e  on  b.id=e.requisition_dtls_id and e.status_active=1 and e.is_deleted=0 
		left join wo_non_order_info_mst d on d.id=e.mst_id  and d.status_active=1 and d.is_deleted=0
		where a.id=b.mst_id and b.product_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id='$cbo_company_name' $str_cond
		group by  d.id, d.wo_number_prefix_num, d.supplier_id, d.wo_date, d.currency_id, a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom, c.id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.item_description,c.item_size
		order by d.id,c.id,a.id";
	}
	//echo $sql_req_wo;
	$req_result=sql_select($sql_req_wo);
	
	
	$req_wo_recv_sql=sql_select("select a.id as recv_id, a.booking_id, a.currency_id, b.prod_id, b.order_uom, sum(b.order_qnty) as recv_qnty, sum(b.order_amount) as recv_amt 
	from  inv_receive_master a, inv_transaction b where a.id=b.mst_id and b.transaction_type=1 and b.item_category in(1,4,5,6,7,23,8,9,10,11,15,16,17,18,19,20,21,22) and  a.receive_basis=2 and a.booking_id>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.booking_id, a.currency_id, b.prod_id, b.order_uom");
	foreach($req_wo_recv_sql as $row)
	{
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][1]['recv_id']=$row[csf("recv_id")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][1]['recv_qnty']+=$row[csf("recv_qnty")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][1]['recv_amt']+=$row[csf("recv_amt")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][1]['order_uom']=$row[csf("order_uom")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][1]['currency_id']=$row[csf("currency_id")];
	}
	
	$req_req_recv_sql=sql_select("select a.id as recv_id, a.booking_id, a.currency_id, b.prod_id, b.order_uom, sum(b.order_qnty) as recv_qnty, sum(b.order_amount) as recv_amt 
	from  inv_receive_master a, inv_transaction b where a.id=b.mst_id and b.transaction_type=1 and b.item_category in(1,4,5,6,7,23,8,9,10,11,15,16,17,18,19,20,21,22) and  a.receive_basis=7 and a.booking_id>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.currency_id, a.booking_id, b.prod_id, b.order_uom");
	foreach($req_req_recv_sql as $row)
	{
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][2]['recv_id']=$row[csf("recv_id")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][2]['recv_qnty']+=$row[csf("recv_qnty")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][2]['recv_amt']+=$row[csf("recv_amt")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][2]['order_uom']=$row[csf("order_uom")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]][2]['currency_id']=$row[csf("currency_id")];
	}
	//var_dump($req_wo_recv_arr[186][4546][2]['recv_qnty']);die;
	//echo $sql_requisition;die;
	$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
	$item_group_arr=return_library_array( "select id, item_name from lib_item_group",'id','item_name');
	ob_start();
	?>
    <div style="width:2540px">
        <table width="2440" cellpadding="0" cellspacing="0" id="caption"  align="left">
        <tr>
            <td align="center" width="100%"  class="form_caption" colspan="26"><strong style="font-size:18px">Company Name:<? echo " ". $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
        </tr> 
        <tr>  
            <td align="center" width="100%" class="form_caption" colspan="26"><strong style="font-size:18px"><? echo $report_title; ?></strong></td>
        </tr>
        <tr>  
            <td align="center" width="100%"  class="form_caption" colspan="26"><strong style="font-size:18px">From : <? echo $txt_date_from; ?> To : <? echo $txt_date_to; ?></strong></td>
        </tr>
        </table>
    	<br />
        <table width="2440"  align="left">
        	<tr>
            	<td style="font-size:18; font-weight:bold;">Based on Requisition</td>
            </tr>
        </table>
        <br />
            <table width="2540" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_1"  align="left">
            <thead>
            	<tr>
                	<th colspan="18">Requisiton Details</th>
                    <th colspan="11">Work Order and Receive Details</th>
                </tr>
                <tr>
                    <th width="30">Sl</th>
                    <th width="60">Req. No</th>
                    <th width="70">Req. Date</th>
                    <th width="100">Store Name</th>
                    <th width="70">Pay Mode</th>
                    <th width="70">Source</th>
                    <th width="70">Currency</th>
                    <th width="70">Delivery Date</th>
                    <th width="120">Item Category</th>
                    <th width="130">Item Group</th>
                    <th width="100">Item Sub. Group</th>
                    <th width="80">Item Code</th>
                    <th width="200">Item Description</th>
                    <th width="100">Required For</th>
                    <th width="60">UOM</th>
                    <th width="80">Reqsn Quantity</th>
                    <th width="70">Rate</th>
                    <th width="100">Amount</th>
                    <th width="60">WO No</th>
                    <th width="80">WO Qnty</th>
                    <th width="100">WO Value</th>
                    <th width="70">WO Date</th>
                    <th width="80">WO Balance</th>
                    <th width="130">Supplier</th>
                    <th width="80">Recv Qty.</th>
                    <th width="60">Rate</th>
                    <th width="100">Amount</th>
                    <th width="80">Recv Balance</th>
                    <th >Recv Currency</th>
                </tr>
            </thead>
        </table>
        <div style="width:2540px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body" align="left">
        <table width="2522" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body" align="left">
            <tbody>
            <?
            $k=1;
			foreach($req_result as $val)
			{
				if($val[csf("wo_id")]>0)
				{
					$tem_arr[$val[csf("wo_id")]][$val[csf("prod_id")]]++;
				}
			}
			//var_dump($tem_arr);die;
			$array_check=array();
            foreach($req_result as $row)
            {
				if ($k%2==0)
				$bgcolor="#E9F3FF";
				else
				$bgcolor="#FFFFFF";
				$id=$row_result[csf('req_id')];
				$reqsn_rate=$row[csf("amount")]/$row[csf("req_quantity")];
				
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
                    <td width="30" align="center"><p><? echo $k;//$row_result[csf('id')];?>&nbsp;</p></td>
                    <td width="60" align="center"><p><? echo $row[csf("requ_prefix_num")]; ?>&nbsp;</p></td>
                    <td width="70" align="center"><p><? if($row[csf("requisition_date")]!="" && $row[csf("requisition_date")]!='0000-00-00') echo change_date_format($row[csf("requisition_date")]); ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $store_arr[$row[csf("store_name")]]; ?>&nbsp;</p></td>
                    <td width="70"><p><? echo $pay_mode[$row[csf("pay_mode")]]; ?>&nbsp;</p></td>
                    <td width="70"><p><? echo $source[$row[csf("source")]]; ?>&nbsp;</p></td>
                    <td width="70"><p><? echo $currency[$row[csf("cbo_currency")]]; ?>&nbsp;</p></td>
                    <td width="70"><p><? if($row[csf("delivery_date")]!="" && $row[csf("delivery_date")]!='0000-00-00') echo change_date_format($row[csf("delivery_date")]); ?>&nbsp;</p></td>
                    <td width="120"><p><? echo $item_category[$row[csf("item_category_id")]]; ?>&nbsp;</p></td>
                    <td width="130"><p><? echo $item_group_arr[$row[csf("item_group_id")]]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $row[csf("sub_group_name")]; ?>&nbsp;</p></td>
                    <td width="80"><p><? echo $row[csf("item_code")]; ?>&nbsp;</p></td>
                    <td width="200"><p><? echo $row[csf("product_name_details")]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $row[csf("required_for")]; ?>&nbsp;</p></td>
                    <td width="60"><p><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?>&nbsp;</p></td>
                    <td width="80" align="right"><p><? echo number_format($row[csf("req_quantity")],0); ?>&nbsp;</p></td>
                    <td width="70" align="right"><p><? echo number_format($reqsn_rate,2); ?>&nbsp;</p></td>
                    <td width="100" align="right"><p><? echo number_format($row[csf("amount")],2); ?>&nbsp;</p></td>
                    <?
					if($row[csf("wo_id")]>0)
					{
						$recv_rate=$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['recv_amt']/$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['recv_qnty'];
						if(!in_array($row[csf("wo_id")].'*'.$row[csf("prod_id")],$array_check))
						{
							$array_check[]=$row[csf("wo_id")].'*'.$row[csf("prod_id")];
							?>
							<td width="60"  valign="middle" align="center" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo  $row[csf("wo_number_prefix_num")]; ?>&nbsp;</p></td>
                            <td width="80"  valign="middle" align="right" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo  number_format($row[csf("wo_qnty")],2); ?>&nbsp;</p></td>
                            <td width="100"  valign="middle" align="right" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo  number_format($row[csf("wo_value")],2); ?>&nbsp;</p></td>
							<td width="70"  valign="middle" align="center" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? if($row[csf("wo_date")]!="" && $row[csf("wo_date")]!='0000-00-00') echo change_date_format($row[csf("wo_date")]); ?>&nbsp;</p></td>
                            <td width="80"  valign="middle" align="right" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? $wo_balance=$row[csf("req_quantity")]-$row[csf("wo_qnty")]; echo  number_format($wo_balance,2); ?>&nbsp;</p></td>
							<td width="130"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo $supplier_arr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td>
							<td width="80" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><a href="##" onClick="openmypage_popup(<? echo $row[csf("wo_id")]; ?>,'<? echo $row[csf("prod_id")]; ?>','2','Receive Info','receive_popup');" ><p><? echo number_format($req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['recv_qnty'],2); ?>&nbsp;</p></a></td>
							<td width="60" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo number_format($recv_rate,2); ?>&nbsp;</p></td>
							<td width="100" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo number_format($req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['recv_amt'],2); ?>&nbsp;</p></td>
                            <td width="80" align="right"  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? $receive_balance=$row[csf("wo_qnty")]-$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['recv_qnty']; echo number_format($receive_balance,2); ?>&nbsp;</p></td>
							<td  valign="middle" rowspan="<? echo ($tem_arr[$row[csf("wo_id")]][$row[csf("prod_id")]]); ?>"><p><? echo $currency[$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][1]['currency_id']]; ?>&nbsp;</p></td>
							<?
						}
					}
					else
					{
						$recv_rate=$req_wo_recv_arr[$row[csf("req_id")]][$row[csf("prod_id")]][2]['recv_amt']/$req_wo_recv_arr[$row[csf("req_id")]][$row[csf("prod_id")]][2]['recv_qnty'];
						?>
						<td width="60"><p>&nbsp;</p></td>
                        <td width="80"><p>&nbsp;</p></td>
                        <td width="100"><p>&nbsp;</p></td>
						<td width="70"><p>&nbsp;</p></td>
                       	<td width="80"  valign="middle" align="right"><p>&nbsp;</p></td>
                        <td width="130"  valign="middle"><p><? echo $supplier_arr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td>
                        <td width="80" align="right"  valign="middle"><a href="##" onClick="openmypage_popup(<? echo $row[csf("req_id")]; ?>,'<? echo $row[csf("prod_id")]; ?>','7','Receive Info','receive_popup');" ><p><? echo number_format($req_wo_recv_arr[$row[csf("req_id")]][$row[csf("prod_id")]][2]['recv_qnty'],2); ?>&nbsp;</p></a></td>
                        <td width="60" align="right"  valign="middle"><p><? echo number_format($recv_rate,2); ?>&nbsp;</p></td>
                        <td width="100" align="right"  valign="middle" ><p><? echo number_format($req_wo_recv_arr[$row[csf("req_id")]][$row[csf("prod_id")]][2]['recv_amt'],2); ?>&nbsp;</p></td>
                        <td width="80" align="right"  valign="middle" ><p><? $receive_balance=$row[csf("req_quantity")]-$req_wo_recv_arr[$row[csf("req_id")]][$row[csf("prod_id")]][2]['recv_qnty']; echo number_format($receive_balance,2); ?>&nbsp;</p></td>
                        <td  valign="middle" ><p><? echo $currency[$req_wo_recv_arr[$row[csf("wo_id")]][$row[csf("prod_id")]][2]['currency_id']]; ?>&nbsp;</p></td>
						<?
					}
					?>
				</tr>
				<?
				$k++;
            }
            ?>
            </tbody>
        </table>
        </div>
		<table width="2540" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_footer_1"  align="left">
            <tfoot>
                <tr>
                    <th width="30">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="120">&nbsp;</th>
                    <th width="130">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="200">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="130">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th >&nbsp;</th>
                </tr>
            </tfoot>
        </table>
        </div>
    	<br />
        <?
		if($db_type==0) $select_prod_size=",concat(c.item_description, c.item_size) as product_name_details"; else if($db_type==2) $select_prod_size=",(c.item_description||c.item_size) as product_name_details";
		$sql_wo_independ="select a.id, a.wo_number_prefix_num, a.wo_number, a.wo_date, a.supplier_id, a.pay_mode, a.source, a.currency_id, a.delivery_date, a.item_category, c.id as prod_id, c.item_group_id, c.sub_group_name, c.item_code $select_prod_size, c.unit_of_measure , b.supplier_order_quantity as wo_qnty , b.amount as wo_value
		from wo_non_order_info_mst a, wo_non_order_info_dtls b,  product_details_master c
		where a.id=b.mst_id and b.item_id=c.id and a.wo_basis_id=2 $str_cond_independ ";
		
		//echo $sql_wo_independ;
		$req_result_independ=sql_select($sql_wo_independ);
			?>
            <div style="width:1880px;" align="left">
            <table width="1800"  align="left">
                <tr>
                    <td style="font-size:18; font-weight:bold;">Based on Independent</td>
                </tr>
            </table>
            <br />
			<table width="1880" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_2"  align="left">
				<thead>
					<tr>
						<th width="30">Sl</th>
						<th width="60">WO No</th>
						<th width="70">WO Date</th>
						<th width="100">Supplier</th>
						<th width="100">Store Name</th>
						<th width="70">Pay Mode</th>
						<th width="70">Source</th>
						<th width="70">Currency</th>
						<th width="70">Delivery Date</th>
						<th width="130">Item Category</th>
						<th width="100">Item Group</th>
						<th width="80">Item Sub. Group</th>
						<th width="80">Item Code</th>
						<th width="200">Item Description</th>
						<th width="60">UOM</th>
                        <th width="80">WO Qnty</th>
                        <th width="100">WO Value</th>
						<th width="80">Recv Qty.</th>
						<th width="70">Rate</th>
						<th width="100">Amount</th>
                        <th >Recv Balance</th>
					</tr>
				</thead>
			</table>
        	<div style="width:1880px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body2" align="left">
			<table width="1862" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body2">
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
					$wo_rate_inde=$req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_amt']/$req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_qnty'];
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
						<td width="30" align="center"><p><? echo $i;//$row_result[csf('id')];?>&nbsp;</p></td>
						<td width="60" align="center"><p><? echo $row[csf("wo_number_prefix_num")]; ?>&nbsp;</p></td>
						<td width="70" align="center"><p><? if($row[csf("wo_date")]!="" && $row[csf("wo_date")]!='0000-00-00') echo change_date_format($row[csf("wo_date")]); ?>&nbsp;</p></td>
						<td width="100"><p><? echo $supplier_arr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td>
                        <td width="100"><p><? //echo $supplier_arr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td>
						<td width="70"><p><? echo $pay_mode[$row[csf("pay_mode")]]; ?>&nbsp;</p></td>
						<td width="70"><p><? echo $source[$row[csf("source")]]; ?>&nbsp;</p></td>
						<td width="70"><p><? echo $currency[$row[csf("currency_id")]]; ?>&nbsp;</p></td>
						<td width="70"><p><? if($row[csf("delivery_date")]!="" && $row[csf("delivery_date")]!='0000-00-00') echo change_date_format($row[csf("delivery_date")]); ?>&nbsp;</p></td>
						<td width="130"><p><? echo $item_category[$row[csf("item_category")]]; ?>&nbsp;</p></td>
						<td width="100"><p><? echo $item_group_arr[$row[csf("item_group_id")]]; ?>&nbsp;</p></td>
						<td width="80"><p><? echo $row[csf("sub_group_name")]; ?>&nbsp;</p></td>
						<td width="80"><p><? echo $row[csf("item_code")]; ?>&nbsp;</p></td>
						<td width="200"><p><? echo $row[csf("product_name_details")]; ?>&nbsp;</p></td>
						<td width="60"><p><? echo $unit_of_measurement[$row[csf("unit_of_measure")]]; ?>&nbsp;</p></td>
                        <td width="80" align="right"><p><? echo number_format($row[csf("wo_qnty")],2); ?>&nbsp;</p></td>
                        <td width="100" align="right"><p><? echo number_format($row[csf("wo_value")],2); ?>&nbsp;</p></td>
						<td width="80" align="right"><a href="##" onClick="openmypage_popup(<? echo $row[csf("id")]; ?>,'<? echo $row[csf("prod_id")]; ?>','2','Receive Info','receive_popup');" ><p><? echo number_format($req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_qnty'],0); ?></p></a></td>
						<td width="70" align="right"><p><? echo number_format($wo_rate_inde,2); ?>&nbsp;</p></td>
						<td  align="right" width="100"><p><? echo number_format($req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_amt'],2); ?>&nbsp;</p></td>
						<td  align="right" ><p><? $wo_balance=$row[csf("wo_qnty")]-$req_wo_recv_arr[$row[csf("id")]][$row[csf("prod_id")]]['recv_qnty']; echo number_format($wo_balance,2); $wo_balance=0; ?>&nbsp;</p></td>
					</tr>
					<?
					$k++;
					$i++;
				}
				?>
				</tbody>
			</table>
            </div>
			<table width="1880" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_footer_2"  align="left">
				<tfoot>
					<tr>
                    	<th width="30">&nbsp;</th>
						<th width="60">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="130">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="200">&nbsp;</th>
						<th width="60">&nbsp;</th>
                        <th width="80">&nbsp;</th>
                        <th width="100">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="100">&nbsp;</th>
                        <th >&nbsp;</th
					</tr>
				</tfoot>
			</table>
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
	echo "$total_data####$filename";
	exit();
}

if($action=='receive_popup')
{
	echo load_html_head_contents("Date Wise Production Report", "../../../", 1, 1,$unicode,'','');
 	extract($_REQUEST);
	//echo $receive_basis;die;
	$wo_num_arr=return_library_array("select id, wo_number from wo_non_order_info_mst","id","wo_number");
	$req_num_arr=return_library_array("select id, requ_no from inv_purchase_requisition_mst","id","requ_no");
	$item_group_arr=return_library_array("select id, item_name from  lib_item_group","id","item_name");
	
	$sql_item_cat=sql_select("select id, item_category_id, item_description, item_group_id from product_details_master where id=$prod_id");

	$req_wo_recv_sql=sql_select("select a.id as recv_id, a.recv_number, a.receive_date, a.remarks, a.receive_basis, a.booking_id, b.prod_id, sum(b.order_qnty) as recv_qnty
	from  inv_receive_master a, inv_transaction b 
	where a.id=b.mst_id and b.transaction_type=1 and a.booking_id=$wo_id and b.prod_id=$prod_id and a.receive_basis=$receive_basis and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0
	group by a.id, a.recv_number, a.receive_date, a.remarks, a.receive_basis, a.booking_id, b.prod_id");
	
?>	
<script>
	function print_window()
	{
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
		d.close();
	}
	
	function window_close()
	{
		parent.emailwindow.hide();
	}
	
</script>	
<fieldset style="width:630px; margin-left:10px" >
    <input type="button" value="Print" onClick="print_window()" style="width:100px; margin-left:250px;"  class="formbutton" /><br /><br />
    <div style="100%" id="report_container">
        <table cellpadding="0" cellspacing="0" border="0" rules="all" width="630">
        	<tr>
            	<td width="90">Item Category : &nbsp; </td>
                <td width="100"><? echo $item_category[$sql_item_cat[0][csf("item_category_id")]]; ?></td>
                <td width="80">Item Group : &nbsp; </td>
                <td width="100"><? echo $item_group_arr[$sql_item_cat[0][csf("item_group_id")]]; ?></td>
                <td width="80">Item Name : &nbsp; </td>
                <td ><? echo $sql_item_cat[0][csf("item_description")]; ?></td>		
            </tr>
        </table>
        <br />
        <table cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="630">
            <thead>
                <tr>
                	<th width="40" >SI</th>
                    <th width="130">MRR No</th>
                    <th width="100">MRR Date</th>
                	<th width="80">MRR Qty.</th>
                    <?
					if($receive_basis==2)
					{
						?>
						<th width="120">WO No</th>
						<?
					}
					else
					{
						?>
						<th width="120">Reqsition No</th>
						<?
					}
					?>
                    <th >Remarks</th>
                </tr>
            </thead>
            <tbody>
            <?
			$i=1;
			foreach($req_wo_recv_sql as $row)
			{
				if ($i%2==0)
				$bgcolor="#E9F3FF";
				else
				$bgcolor="#FFFFFF";
				?>
                <tr bgcolor="<? echo $bgcolor; ?>">
                	<td><? echo $i; ?></td>
                    <td><p><? echo $row[csf("recv_number")]; ?> &nbsp;</p></td>
                    <td><p><? if($row[csf("receive_date")]!="" && $row[csf("receive_date")]!="0000-00-00") echo change_date_format($row[csf("receive_date")]); ?> &nbsp;</p></td>
                    <td align="right"><? echo number_format($row[csf("recv_qnty")],2); $grand_tot_in+=$row[csf("recv_qnty")]; ?></td>
                    <td><p><? if($receive_basis==2)  echo $wo_num_arr[$row[csf("booking_id")]]; else  echo $req_num_arr[$row[csf("booking_id")]]; ?> &nbsp;</p></td>
                    <td><p><? echo $row[csf("remarks")]; ?> &nbsp;</p></td>
                </tr>
                <?
				$i++;
			}
			?>
            </tbody>
            <tfoot>
                <th >&nbsp;</th>
                <th>&nbsp;</th>
                <th >Total:</th>
                <th ><? echo number_format($grand_tot_in,2); ?></th>
                <th >&nbsp;</th>
                <th>&nbsp;</th>
            </tfoot>
        </table>
        </div>
    </fieldset>
<?	
}
disconnect($con);
?>


