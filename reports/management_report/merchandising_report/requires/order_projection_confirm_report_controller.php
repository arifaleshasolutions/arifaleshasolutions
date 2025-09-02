<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_id", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "--Select Buyer--", $selected, "" );   
	exit();	 
} 

if($action=="report_generate")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	if(str_replace("'","",$cbo_buyer_id)==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and c.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and c.buyer_name=$cbo_buyer_id";
	}
	$company_id=str_replace("'","",$cbo_company_id);
	$from_month=str_replace("'","",$cbo_from_month);
	$to_month=str_replace("'","",$cbo_to_month);
	$cbo_year=str_replace("'","",$cbo_year_id);
	
	$start_date=$cbo_year."-".$from_month;
	$end_date=$cbo_year."-".$to_month;
	$total_months=datediff("m",$start_date,$end_date);
	//strlen($from_month);
	$num_days1 = cal_days_in_month(CAL_GREGORIAN, $from_month, $cbo_year);
	
	$start_date_ship=$cbo_year."-".$from_month."-01";
	//echo $start_date_ship;
	if($total_months>0)
	{
		for ($j=0;$j<=$total_months;$j++)
		{
			$tmp=date("Y-m",strtotime("+$j months", strtotime($start_date_ship)));
			//echo $tmp.'<br>';
			$all_month[$j]=$tmp;
		}
	}
	else
	{
		$tmp=date("Y-m",strtotime("+0 months", strtotime($start_date_ship)));
			//echo $tmp.'<br>';
		$all_month[0]=$tmp;
	}
	// print_r($all_month); die;
	if(trim($cbo_year)!=0) 
	{
		if($db_type==0)
		{
			$year_cond=" and YEAR(a.insert_date)=$cbo_year";
		}
		else
		{
			$year_cond=" and to_char(a.insert_date,'YYYY')=$cbo_year";	
		}
	}
	$buyer_id_arr=array();
	foreach($all_month as $key=>$val)
	{
		//echo '=='.$val."<br>";
		/*if($db_type==0) 
		{
			$sql="select c.company_name, c.buyer_name, b.id as po_id, c.total_set_qnty as ratio, b.unit_price, a.country_id, 
			sum(CASE WHEN b.is_confirmed=1 THEN a.order_total ELSE 0 END) AS 'confpoval', 
			sum(CASE WHEN b.is_confirmed=2 THEN a.order_total ELSE 0 END) AS 'projpoval',
			sum(CASE WHEN b.is_confirmed=1 THEN a.order_quantity ELSE 0 END) AS 'confpoqty', 
			sum(CASE WHEN b.is_confirmed=2 THEN a.order_quantity ELSE 0 END) AS 'projpoqty' 
			from wo_po_color_size_breakdown as a, wo_po_break_down as b, wo_po_details_master as c where a.po_break_down_id=b.id and b.job_no_mst=c.job_no and c.company_name=$company_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and a.country_ship_date like '".$val."-%"."' $buyer_id_cond group by b.id, a.country_id";
		}
		else
		{
			$sql="select c.company_name, c.buyer_name, b.id as po_id, c.total_set_qnty as ratio, b.unit_price, a.country_id, 
			sum(CASE WHEN b.is_confirmed=1 THEN a.order_total ELSE 0 END) AS confpoval, 
			sum(CASE WHEN b.is_confirmed=2 THEN a.order_total ELSE 0 END) AS projpoval,
			sum(CASE WHEN b.is_confirmed=1 THEN a.order_quantity ELSE 0 END) AS confpoqty, 
			sum(CASE WHEN b.is_confirmed=2 THEN a.order_quantity ELSE 0 END) AS projpoqty 
			from wo_po_color_size_breakdown a, wo_po_break_down b, wo_po_details_master c where a.po_break_down_id=b.id and b.job_no_mst=c.job_no and c.company_name=$company_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and to_char(a.country_ship_date,'YYYY-MM-DD') like '".$val."-%"."' $buyer_id_cond group by c.company_name, c.buyer_name, b.id, a.country_id,c.total_set_qnty,b.unit_price";	 
		}*/
		
		if($db_type==0) 
		{
			$sql="select c.company_name, c.buyer_name, b.id as po_id, c.total_set_qnty as ratio, b.unit_price,
			sum(b.original_po_qty) AS projpoqty, 
			sum(CASE WHEN b.is_confirmed=2 THEN b.original_po_qty ELSE 0 END) AS projpoqty1,
			sum(CASE WHEN b.is_confirmed=1 THEN b.po_quantity ELSE 0 END) AS confpoqty 
			from wo_po_break_down as b, wo_po_details_master as c where b.job_no_mst=c.job_no and c.company_name=$company_id and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and b.pub_shipment_date like '".$val."-%"."' $buyer_id_cond group by b.id, c.buyer_name";
		}
		else
		{
			$sql="select c.company_name, c.buyer_name, b.id as po_id, c.total_set_qnty as ratio, b.unit_price,
			sum(b.original_po_qty) AS projpoqty,
			sum(CASE WHEN b.is_confirmed=2 THEN b.original_po_qty ELSE 0 END) AS projpoqty1,
			sum(CASE WHEN b.is_confirmed=1 THEN b.po_quantity ELSE 0 END) AS confpoqty
			from wo_po_break_down b, wo_po_details_master c where b.job_no_mst=c.job_no and c.company_name=$company_id and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and to_char(b.pub_shipment_date,'YYYY-MM-DD') like '".$val."-%"."' $buyer_id_cond group by c.company_name, c.buyer_name, b.id, c.total_set_qnty, b.unit_price";	
		}
		//echo $sql;
		$result=sql_select($sql);
		
		$confPoQty=0; $projPoQty=0; 
		foreach($result as $row)
		{ 
			$buyer_id_arr[$row[csf('company_name')]][$row[csf('buyer_name')]]=$row[csf('unit_price')];
			$confPoQty+=$row[csf('confpoqty')]; 
			$projPoQty+=$row[csf('projpoqty')];
			$conf_tot_for_graph_stack[$row[csf('company_name')]][$row[csf('buyer_name')]][$val]['conf']+=$row[csf('confpoqty')]; 
			$proj_tot_for_graph_stack[$row[csf('company_name')]][$row[csf('buyer_name')]][$val]['proj']+=$row[csf('projpoqty')]; 
		}
	}
	//print_r($proj_tot_for_graph_stack);
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$buyerArr = return_library_array("select id,short_name from lib_buyer where status_active=1 and is_deleted=0","id","short_name");
	
	$tbl_width=160+(($total_months+1)*240);
	$colspan=($total_months+1)*2;
	//echo $tbl_width.'='.$colspan;
	ob_start();
	?>
	<div>
        <table width="<? echo $tbl_width; ?>" cellspacing="0">
            <tr class="form_caption" style="border:none;">
                <td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:14px; font-weight:bold" ><? echo $report_title; ?></td>
            </tr>
            <tr style="border:none;">
                <td colspan="<? echo $colspan; ?>" align="center" style="border:none; font-size:16px; font-weight:bold">
                Company Name:<? echo $company_library[$company_id]; ?>                                
                </td>
            </tr>
            <tr style="border:none;">
                <td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:12px; font-weight:bold">
                <? echo "From : ".$months[$from_month]." To ".$months[$to_month].', '.$cbo_year; ?>
                </td>
            </tr>
        </table>
        <br /> 
        <table width="<? echo $tbl_width; ?>" cellspacing="0" border="1" class="rpt_table" rules="all" id="" >
            <thead>
                <tr>
                    <th width="30" rowspan="2">SL.</th>    
                    <th width="120" rowspan="2">Buyer Name</th>
                    <? 
                    foreach($all_month as $key=>$val)
                    {
                        ?>
                        <th colspan="2"><? echo date('M,Y',strtotime($val)); ?></th>
                        <?
                    }
                    ?>
                </tr>
                <tr>
                    <? 
                    foreach($all_month as $key=>$val)
                    {
                        ?>
                        <th width="120">Projected Qty.</th>
                        <th width="120">Confirm Qty.</th>
                        <?
                    }
                    ?>
                </tr>
            </thead>
        </table>
        <div style="width:<? echo $tbl_width+20; ?>px; max-height:350px; overflow-y:scroll" id="scroll_body" > 
            <table width="<? echo $tbl_width; ?>" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="">
            <?
            $i=1; $tot_qty_arr=array();
            foreach($buyer_id_arr as $company=>$val)
            {
                foreach($val as $buyer=>$key)
                {
                    if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF";
                    ?>
                    <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                        <td width="30"><? echo $i; ?></td>
                        <td width="120"><? echo $buyerArr[$buyer]; ?></td>
                        <? 
                        foreach($all_month as $inc=>$month_val)
                        {
                            ?>
                            <td width="120" align="right"><? echo number_format($proj_tot_for_graph_stack[$company][$buyer][$month_val]['proj']); ?></td>
                            <td width="120" align="right"><? echo number_format($conf_tot_for_graph_stack[$company][$buyer][$month_val]['conf']); ?></td>
                            <?
                            $tot_qty_arr[$month_val]['proj']+=$proj_tot_for_graph_stack[$company][$buyer][$month_val]['proj'];
                            $tot_qty_arr[$month_val]['conf']+=$conf_tot_for_graph_stack[$company][$buyer][$month_val]['conf'];
                        }
                        ?>
                    </tr>
                    <?
                    $i++;
                }	
            }
            ?>
            </table>
            <table width="<? echo $tbl_width; ?>" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all">
                <tr>
                    <td width="30">&nbsp;</td>
                    <td width="120">Total</td>
                    <? 
                    foreach($all_month as $inc=>$month_val)
                    {
                        ?>
                        <td width="120" align="right"><? echo number_format($tot_qty_arr[$month_val]['proj']); ?></td>
                        <td width="120" align="right"><? echo number_format($tot_qty_arr[$month_val]['conf']); ?></td>
                        <?
                    }
                    ?>
                 </tr>
            </table>
        </div>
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
    echo "$html####$filename"; 
	exit();	
}

