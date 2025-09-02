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
	$txt_req_no=str_replace("'","",$txt_req_no);
	$cbo_job_year=str_replace("'","",$cbo_job_year);
	$txt_wo_no=str_replace("'","",$txt_wo_no);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	$str_cond="";
	if($cbo_location>0) $str_cond.="and a.location_id='$cbo_location'";
	if($txt_req_no!="") $str_cond.="and a.requ_prefix_num like '%$txt_req_no%'";
	if($txt_wo_no!="")
	{
		if($db_type==0)
		{
			$wo_req_id=return_field_value("requisition_no","wo_non_order_info_mst","wo_number_prefix_num like '%$txt_wo_no%' and year(insert_date)='$cbo_job_year'","requisition_no");
		}
		else if($db_type==2)
		{
			$wo_req_id=return_field_value("requisition_no","wo_non_order_info_mst","wo_number_prefix_num like '%$txt_wo_no%' and TO_CHAR(insert_date,'YYYY')='$cbo_job_year'","requisition_no");
		}
		$str_cond.="and a.id in($wo_req_id)";
		//echo "select requisition_no from wo_non_order_info_mst where wo_number_prefix_num like '%$txt_wo_no%' and TO_CHAR(insert_date,'YYYY')='$cbo_job_year'";die;
	}
	if($txt_date_from!="" && $txt_date_to!="") $str_cond.="and a.requisition_date between '$txt_date_from' and '$txt_date_to'";
	//echo $cbo_based_on;die;
	//LISTAGG(CAST(b.pi_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.pi_id) as pi_id
	if($db_type==2)
	{
		$sql_requisition="select a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom,LISTAGG(CAST(b.required_for AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.required_for) as required_for, sum(b.quantity) as req_quantity, sum(b.amount) as amount, c.id as prod_id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.product_name_details 
		from inv_purchase_requisition_mst a,  inv_purchase_requisition_dtls b, product_details_master c 
		where a.id=b.mst_id and b.product_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_id='$cbo_company_name' $str_cond
		group by a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom, c.id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.product_name_details";
	}
	else if($db_type==0)
	{
		$sql_requisition="select a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom,group_concat(b.required_for) as required_for, sum(b.quantity) as req_quantity, sum(b.amount) as amount, c.id as prod_id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.product_name_details
		from inv_purchase_requisition_mst a,  inv_purchase_requisition_dtls b, product_details_master c 
		where a.id=b.mst_id and b.product_id=c.id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $str_cond
		group by a.id, a.requ_no, a.requ_prefix_num, a.requisition_date, a.company_id, a.item_category_id,a.store_name, a.pay_mode, a.source, a.cbo_currency, a.delivery_date,b.cons_uom, c.id, c.item_group_id, c.sub_group_name, c.unit_of_measure, c.item_code, c.product_name_details";
	}
	//echo $sql_requisition;
	
	$req_result=sql_select($sql_requisition);
	
	$wo_req_sql=sql_select("select a.id, a.requisition_no, a.wo_number_prefix_num, a.wo_number, a.supplier_id, a.wo_date, a.currency_id, c.mst_id, c.product_id from  wo_non_order_info_mst a,  wo_non_order_info_dtls b, inv_purchase_requisition_dtls c where a.id=b.mst_id and b.requisition_dtls_id=c.id and a.wo_basis_id=1 and a.status_active=1 and a.is_deleted=0");
	foreach($wo_req_sql as $row)
	{
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['id']=$row[csf('id')];
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['wo_number_prefix_num']=$row[csf('wo_number_prefix_num')];
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['wo_number']=$row[csf('wo_number')];
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['supplier_id']=$row[csf('supplier_id')];
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['wo_date']=$row[csf('wo_date')];
		$wo_req_arr[$row[csf('mst_id')]][$row[csf('product_id')]]['currency_id']=$row[csf('currency_id')];
	}
	
	//var_dump($wo_req_arr);
	//echo "jahid";die;
	
	//var_dump($wo_req_arr);
	
	
	$req_wo_recv_sql=sql_select("select a.id as recv_id, a.booking_id, b.order_uom, sum(b.order_qnty) as recv_qnty, sum(b.order_amount) as recv_amt, b.prod_id from  inv_receive_master a, inv_transaction b where a.id=b.mst_id and b.transaction_type=1 and  a.receive_basis=2 and a.booking_id>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.booking_id, b.prod_id, b.order_uom");
	foreach($req_wo_recv_sql as $row)
	{
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]]['recv_id']=$row[csf("recv_id")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]]['recv_qnty']=$row[csf("recv_qnty")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]]['recv_amt']=$row[csf("recv_amt")];
		$req_wo_recv_arr[$row[csf("booking_id")]][$row[csf("prod_id")]]['order_uom']=$row[csf("order_uom")];
	}
	//var_dump($req_wo_recv_arr);die;
	//echo $sql_requisition;die;
	
	
	?>
    <div style="width:2200px">
        <table width="2100" cellpadding="0" cellspacing="0" id="caption"  align="left">
        <tr>
            <td align="center" width="100%"  class="form_caption" ><strong style="font-size:18px">Company Name:<? echo " ". $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
        </tr> 
        <tr>  
            <td align="center" width="100%" class="form_caption" ><strong style="font-size:18px"><? echo $report_title; ?></strong></td>
        </tr>
        <tr>  
            <td align="center" width="100%"  class="form_caption" ><strong style="font-size:18px">From : <? echo $txt_date_from; ?> To : <? echo $txt_date_to; ?></strong></td>
        </tr>
        </table>
    	<br />
        <?
		if(count($req_result)>0)
		{
			$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
			$item_group_arr=return_library_array( "select id, item_name from lib_item_group",'id','item_name');
			?>
            <table width="2200" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_1"  align="left">
            <thead>
            	<tr>
                	<th colspan="18">Requisiton Details</th>
                    <th colspan="7">Work Order and Receive Details</th>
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
                    <th width="70">WO Date</th>
                    <th width="130">Supplier</th>
                    <th width="80">Recv Qty.</th>
                    <th width="60">Rate</th>
                    <th width="100">Amount</th>
                    <th >Currency</th>
                </tr>
            </thead>
        </table>
        <div style="width:2200px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body">
        <table width="2182" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body" align="left">
            <tbody>
            <?
            $k=1;
			foreach($req_result as $val)
			{
				if($wo_req_arr[$val[csf("id")]][$val[csf("prod_id")]]['id']>0)
				{
					$tem_arr[$wo_req_arr[$val[csf("id")]][$val[csf("prod_id")]]['id']]++;
				}
			}
			//print_r($tem_arr);die;
			$array_check=array();
            foreach($req_result as $row)
            {
				if ($k%2==0)
				$bgcolor="#E9F3FF";
				else
				$bgcolor="#FFFFFF";
				$id=$row_result[csf('id')];
				$reqsn_rate=$row[csf("amount")]/$row[csf("req_quantity")];
				$recv_rate=$req_wo_recv_arr[$wo_req_arr[$row[csf("id")]]['id']]['recv_amt']/$req_wo_recv_arr[$wo_req_arr[$row[csf("id")]]['id']]['recv_qnty'];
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
					if($wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']>0)
					{
						
						if(!in_array($wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id'],$array_check))
						{
							$array_check[]=$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id'];
							?>
							<td width="60" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle" align="center"><p><? echo $wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['wo_number_prefix_num']; ?>&nbsp;</p></td>
							<td width="70" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle" align="center"><p><? echo $wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['wo_date']; ?>&nbsp;</p></td>
							<td width="130" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle"><p><? echo $supplier_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['supplier_id']]; ?>&nbsp;</p></td>
							<td width="80" align="right" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle"><p><? echo number_format($req_wo_recv_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']][$row[csf("prod_id")]]['recv_qnty'],0); ?>&nbsp;</p></td>
							<td width="60" align="right" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle"><p><? echo number_format($recv_rate,2); ?>&nbsp;</p></td>
							<td width="100" align="right" rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle"><p><? echo number_format($req_wo_recv_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']][$row[csf("prod_id")]]['recv_amt'],2); ?>&nbsp;</p></td>
							<td rowspan="<? echo $tem_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']]; ?>" valign="middle"><p><? echo $unit_of_measurement[$req_wo_recv_arr[$wo_req_arr[$row[csf("id")]][$row[csf("prod_id")]]['id']][$row[csf("prod_id")]]['order_uom']]; ?>&nbsp;</p></td>
							<?
						}
					}
					else
					{
						?>
						<td width="60"><p>&nbsp;</p></td>
						<td width="70"><p>&nbsp;</p></td>
						<td width="130"><p>&nbsp;</p></td>
						<td width="80" align="right"><p>&nbsp;</p></td>
						<td width="60" align="right"><p>&nbsp;</p></td>
						<td width="100" align="right"><p>&nbsp;</p></td>
						<td ><p>&nbsp;</p></td>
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
		<table width="2200" class="rpt_table" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_header_1"  align="left">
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
                    <th width="70">&nbsp;</th>
                    <th width="130">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th >&nbsp;</th>
                </tr>
            </tfoot>
        </table>
        <?
		}
		?>
    </div>
    <?
	exit();
	
}
if($action=="po_id_details")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	$po_id=str_replace("'","",$po_id);
	//print_r($po_id);die;
?> 

<div style="width:460px">
<fieldset style="width:100%"  >
    <table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="440">
        <thead>
            <th width="120">PO NO</th>
            <th width="110">PO Qnty</th>
            <th width="110">PO Attach Qnty</th>
            <th width="100">Invoice Qnty</th>
        </thead>
    </table>
	<div style="width:460px; max-height:280px; overflow-y:scroll">   
    <table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="440">
		<?
		if($db_type==0)
		{
			$company_sql="select c.invoice_no, b.po_number, b.po_quantity, a.po_breakdown_id, a.current_invoice_qnty from com_export_invoice_ship_dtls a, wo_po_break_down b, com_export_invoice_ship_mst c where a.po_breakdown_id=b.id and a.mst_id=c.id and c.id='$po_id' and a.current_invoice_qnty not in(0) and a.status_active=1 and a.is_deleted=0";
		}
		else if($db_type==2)
		{
			$company_sql="select c.invoice_no, b.po_number, b.po_quantity, a.po_breakdown_id, a.current_invoice_qnty from com_export_invoice_ship_dtls a, wo_po_break_down b, com_export_invoice_ship_mst c where a.po_breakdown_id=b.id and a.mst_id=c.id and c.id='$po_id' and a.current_invoice_qnty not in(0) and a.status_active=1 and a.is_deleted=0";
		}
        
		//echo $company_sql;die;
        //$sql_re=sql_select($sql);
		$i=$k+1;
        $sql_re=sql_select($company_sql);
        $total_invoice_qty=0;  $total_order_qty=0;  $total_attach_qty=0;
        $result=0;
        foreach($sql_re as $row)
        {  
        ?>
    
        <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
        	<td width="120"><p><? echo $row[csf('po_number')]; ?></p></td>
            <td width="110" align="right">
            <p><? 
            echo number_format($row[csf('po_quantity')],0); 
            $total_order_qty +=$row[csf('po_quantity')];
            ?></p>
            </td>
            <td width="110" align="right">
            <p><? 
			$borken_id=number_format($row[csf('po_breakdown_id')],0);
            $att_qnty_lc=return_field_value("sum(attached_qnty)","com_export_lc_order_info","wo_po_break_down_id='$borken_id' and status_active=1 and is_deleted=0 ");
			//echo $att_qnty_lc;
            $att_qnty_sc=return_field_value("sum(attached_qnty)","com_sales_contract_order_info","wo_po_break_down_id='$borken_id' and status_active=1 and is_deleted=0");
            $attached_qnty=$att_qnty_lc+$att_qnty_sc;
            echo number_format($attached_qnty,0); 
            $total_attach_qty+=$attached_qnty;
            ?></p>
            </td>
            <td align="right" width="100">
            <p><? 
            $result=$row[csf('current_invoice_qnty')]; 
            echo number_format( $result,0);
            $total_invoice_qty+=$result;
            ?></p>
            </td>
        
        </tr>
		<?
		$i++;
        }
        ?>
        
        <tr >
            <td align="right" width="120">Total</td>
            <td align="right" width="110"><p><?php echo number_format($total_order_qty,0); ?></p></td>
            <td align="right" width="110"><p><?php echo number_format($total_attach_qty,0); ?></p></td>
            <td align="right" width="100"><p><?php echo number_format($total_invoice_qty,0); ?></p></td>
        </tr>
    </table>
    </div>
</fieldset>
</div>
<?
exit();
}

disconnect($con);
?>


