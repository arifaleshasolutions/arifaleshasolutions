<?
/*-------------------------------------------- Comments
Purpose			: 	

Functionality	:	
JS Functions	:
Created by		:	Ashraful 
Creation date 	: 	31-14-2014
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

include('../../../../includes/common.php');

session_start();
extract($_REQUEST);
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$date=date('Y-m-d');

$buyer_short_name_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$company_short_name_arr=return_library_array( "select id,company_short_name from lib_company",'id','company_short_name');
$company_team_name_arr=return_library_array( "select id,team_name from lib_marketing_team",'id','team_name');
$company_team_member_name_arr=return_library_array( "select id,team_member_name from  lib_mkt_team_member_info",'id','team_member_name');
$imge_arr=return_library_array( "select master_tble_id,image_location from   common_photo_library",'master_tble_id','image_location');
$cm_for_shipment_schedule_arr=return_library_array( "select job_no,cm_for_sipment_sche from  wo_pre_cost_dtls",'job_no','cm_for_sipment_sche');

if($action=="shipment_pending_report")
{
	
	$data=explode("_",$data);
	if($data[0]==0) $company_name="%%"; else $company_name=$data[0];
	if(trim($data[1])!="") $job_number="%".$data[1]."%"; else  $job_number="%%";
	if(trim($data[2])!="") $txt_style_number="%".$data[2]."%"; else $txt_style_number="%%";
	if(trim($data[3])!="") $txt_po_number="%".trim($data[3])."%"; else $txt_po_number="%%";
	if(trim($data[4])!="") $txt_order_qnty="%".$data[4]."%"; else $txt_order_qnty="%%";
	if(trim($data[5])!="") $buyer_name="%".$data[5]."%"; else $buyer_name="%%";
	
	if(trim($data[5])!="") 
	{
		$buyer_cond="and b.buyer_name in(select id from lib_buyer where buyer_name like '$buyer_name' and status_active=1 and is_deleted=0)";	
	}
	else
	{
		$buyer_cond="";
	}
	

		$start_date = return_field_value("min(a.country_ship_date)" ,"wo_po_color_size_breakdown a, wo_po_details_master b"," b.job_no=a.job_no_mst and b.company_name like '$company_name' and b.job_no like '$job_number' and b.style_ref_no like '$txt_style_number'   and a.shiping_status!=3 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $buyer_cond $item_cond");
	$end_date=date("Y-m-01"); 

	$start_month=date("Y-m",strtotime($start_date));
	$end_month=date("Y-m",strtotime("-1 days"));
	$end_date2=date("Y-m-d",strtotime("-1 days"));
	
	if($db_type==2)
	{
		$start_date=change_date_format($start_date,'yyyy-mm-dd','-',1);
		$end_date2=change_date_format($end_date2,'yyyy-mm-dd','-',1);
	}
	
	$total_months=datediff("m",$start_month,$end_month);
	$last_month=date("Y-m", strtotime("+1 Months", strtotime($end_month)));
	$previous_month_year=date("Y-m",strtotime("-1 Months", strtotime($end_month)));
	$array_previous_month_year=explode("-",$previous_month_year);
	$number_of_dayes_prev_moth=cal_days_in_month(CAL_GREGORIAN, $array_previous_month_year[1], $array_previous_month_year[0]);
	$previous_month_end_date=$previous_month_year."-".$number_of_dayes_prev_moth;
	
	if($db_type==2)
	{
		$previous_month_end_date=change_date_format($previous_month_end_date,'yyyy-mm-dd','-',1);
	}
	
	$month_identify=explode("-",$end_date2);
	$month=$month_identify[1];
	$year=$month_identify[0];
	$num_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

	$current_month_end_date=date("Y-m-d",strtotime("-1 days"));
	if($db_type==2)
	{
		$current_month_end_date=change_date_format($current_month_end_date,'yyyy-mm-dd','-',1);
	}
	
	$str_cond3="  and a.country_ship_date between '$start_date' and '$current_month_end_date'";
	$str_cond3="  and a.country_ship_date between '01-Oct-2014' and '$current_month_end_date'";
	
	
?>


<!--=============================================================Total Summary Start=============================================================================================-->
<div style="width:790px">
  
<?


	$exFactory_arr=array();
	$cut_qty_arr=array();
	$sew_qty_arr=array();
	$finish_qty_arr=array();
	$data_arr=sql_select( "select po_break_down_id, country_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 
	and is_deleted=0 group by po_break_down_id, country_id");
	foreach($data_arr as $row)
	{
	$exFactory_arr[$row[csf('po_break_down_id')]][$row[csf('country_id')]]=$row[csf('ex_factory_qnty')];
	}
	$data_arr_cut=sql_select( "select po_break_down_id, country_id, sum(production_quantity) as production_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 group by po_break_down_id, country_id");
	foreach($data_arr_cut as $row_cut)
	{
	$cut_qty_arr[$row_cut[csf('po_break_down_id')]][$row_cut[csf('country_id')]]=$row_cut[csf('production_quantity')];
	}
	
	$sewing_qnty=sql_select("SELECT po_break_down_id,country_id,sum(production_quantity) AS production_quantity  from pro_garments_production_mst where production_type ='5' and is_deleted=0 and status_active=1 group by po_break_down_id,country_id ");
	foreach($sewing_qnty as $row_sew)
	{
	$sew_qty_arr[$row_sew[csf('po_break_down_id')]][$row_sew[csf('country_id')]]=$row_sew[csf('production_quantity')];
	}
				
	$finish_qnty=sql_select("SELECT po_break_down_id,country_id,sum(production_quantity) AS production_quantity  from pro_garments_production_mst where production_type ='5' and is_deleted=0 and status_active=1 group by po_break_down_id,country_id ");
	foreach($finish_qnty as $row_finish)
	{
	$finish_qty_arr[$row_finish[csf('po_break_down_id')]][$row_finish[csf('country_id')]]=$row_finish[csf('production_quantity')];
	}
	$sql_order_level=sql_select("select b.id as po_id,b.po_number,c.job_no,c.buyer_name, c.job_no_prefix_num, c.style_ref_no,  a.country_id,a.country_ship_date,a.item_number_id,a.shiping_status, a.order_quantity AS po_quantity,a.plan_cut_qnty, a.order_total AS amnt from wo_po_color_size_breakdown a, wo_po_break_down b, wo_po_details_master c where a.po_break_down_id=b.id and a.job_no_mst=b.job_no_mst and a.job_no_mst=c.job_no and c.company_name =$company_name and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and a.shiping_status!=3  $str_cond3 order by country_ship_date desc");
	    // $month_arr=array();
		$sql_order_level_arr=array();
		$item_number_arr=array();
		foreach($sql_order_level as $sql_order_level_row)
		{
			
			//$month_arr[ date("Y-m",strtotime($sql_order_level_row[csf('country_ship_date')]))]=date("Y-m",strtotime($sql_order_level_row[csf('country_ship_date')]));
																																		  
			$sql_order_level_arr[job_no][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('job_no_prefix_num')];
			$sql_order_level_arr[buyer_name][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('buyer_name')];
			$sql_order_level_arr[po_number][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('po_number')];
			$sql_order_level_arr[style_ref_no][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('style_ref_no')];
			$sql_order_level_arr[po_quantity][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]+=$sql_order_level_row[csf('po_quantity')];
			$sql_order_level_arr[country_ship_date][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('country_ship_date')];
			$sql_order_level_arr[shiping_status][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]=$sql_order_level_row[csf('shiping_status')];
			$sql_order_level_arr[plan_cut_qnty][$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]]+=$sql_order_level_row[csf('plan_cut_qnty')];
			
			$item_number_arr[$sql_order_level_row[csf('po_id')]][$sql_order_level_row[csf('country_id')]][item_number_id][]=$sql_order_level_row[csf('item_number_id')];
			
		}
		//print_r($month_arr);die;
?>
     
    
</div>

<br/>      
<!--=============================================================Total Summary End=============================================================================================-->


<!--=============================================================Total Current Month Strat=======================================================================================-->
<fieldset style="width:1250px">
<legend>Month Wise Total Summary</legend>
   
    </fieldset>
    <br/>
    <?
    ob_start();	
    ?>
    <div id="scroll_body" align="center" style="height:auto; width:auto; margin:0 auto; padding:0;">
    <fieldset>
    <legend> Details Report</legend>
    <!--<div style="width:1670px;">-->
        <table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="100%">
        	<thead>
            	<tr>
                    <th width="40">SL</th>
                    <th width="70" >Job No</th>
                    <th width="80" >Buyer Name</th>
                    <th width="110" >Po Number</th>
                    <th width="120" >Style Name</th>
                    <th width="140" >Item Name</th>
                    <th width="100" > Po Qnty.</th>
                    <th width="90">Ship Date</th>
                    <th width="60">Delay</th>
                    <th width="90">Plan Cut Qnty</th>
                    <th width="90">Cut Qnty</th>
                    <th width="80">Cut Wastage</th>
                    <th width="90">Sewing Qnty </th>
                    <th width="90">Finish Qnty</th>
                    <th width="90">Finish Pending</th>
                    <th width="90">Ship Qnty</th>
                    <th width="100">Pending PO Qnty.</th>
                    <th>Remarks</th>
                </tr>
               <tr>
                	<th width="40">&nbsp;</th>
                	<th width="70"><input type="text" value="<? echo str_replace("%","",$job_number); ?>" onKeyUp="show_inner_filter(event);" name="txt_job_number" id="txt_job_number" class="text_boxes" style="width:50px" /></th>
                    <th width="80" ><input type="text" name="buyer_name"  onkeyup="show_inner_filter(event);" value="<? echo str_replace("%","",$buyer_name); ?>" id="buyer_name" class="text_boxes" style="width:60px" /></th>
                    <th width="110" ><input type="text" name="txt_po_number"  onkeyup="show_inner_filter(event);" value="<? echo str_replace("%","",$txt_po_number); ?>" id="txt_po_number" class="text_boxes" style="width:80px" /></th>
                    <th width="120" ><input type="text" name="txt_style_number"  onkeyup="show_inner_filter(event);" value="<? echo str_replace("%","",$txt_style_number); ?>" id="txt_style_number" class="text_boxes" style="width:80px" /></th>
                    <th width="140" ><input type="text" name="txt_order_qnty"  onkeyup="show_inner_filter(event);" value="<? echo str_replace("%","",$txt_order_qnty); ?>" id="txt_order_qnty" class="text_boxes" style="width:80px" /></th>
                    <th width="100" ><input type="text" name="txt_order_qnty"  onkeyup="show_inner_filter(event);" value="<? echo str_replace("%","",$txt_order_qnty); ?>" id="txt_order_qnty" class="text_boxes" style="width:80px" /></th>
                    <th colspan="11">&nbsp;</th>
                </tr>
        	</thead>
		</table>
    <div style="width:1670px; max-height:410px; overflow-y: scroll;" id="scroll_body2">
        <table align="center" cellspacing="0" cellpadding="0"  width="1670px"  border="1" rules="all" class="rpt_table" id="tbl_ship_pending" >
			<?
        
            $ii=1; $k=1; $total_po_qnty=0; $total_cut_quantity=0; $total_sew_qnty=0; $total_finish_qnty=0; $total_ship_qnty=0; $total_balance_qnty=0;
			$total_plan_cut_qaty=0;
            foreach( $sql_order_level_arr[job_no] as $po_id=> $value)
            {
			foreach($value as $country_id=> $value1)
			{
				
			    $month=date("Y-m",strtotime($sql_order_level_arr[country_ship_date][$po_id][$country_id]));
                if(!in_array($month, $month_array))
                {
                    if ($k!=1)
                    {
                    ?>
                        <tr bgcolor="#CCCCCC">
                            <td colspan="6" align="right"><b>Monthly Total</b></td>
                            <td align="right"><? echo  number_format($monthly_total_po_qnty,0);?></td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td align="right"><? echo number_format($monthly_plan_cut_qaty,0); ?></td>
                            <td align="right"><? echo number_format($monthly_total_cut_qnty,0); ?></td>
                            <td>&nbsp;</td>
                            <td align="right"><? echo number_format($monthly_total_sew_qnty,0); ?></td>
                            <td align="right"><? echo number_format($monthly_total_finish_qnty,0); ?></td>
                            <td align="right"><? echo number_format($monthly_total_po_qnty-$monthly_total_finish_qnty,0); ?></td>
                            <td align="right"><? echo number_format($monthly_total_ship_qnty,0); ?></td>
                            <td align="right"><? echo number_format($monthly_total_po_qnty - $monthly_total_ship_qnty,0); ?></td>
                            <td>&nbsp;</td>
                        </tr>
                    <?
                        $monthly_total_po_qnty = 0;
						$monthly_plan_cut_qaty=0;
                        $monthly_total_cut_qnty = 0;
                        $monthly_total_sew_qnty = 0;
                        $monthly_total_finish_qnty = 0;
                        $monthly_total_ship_qnty = 0;
                      }
                    $k++;
                    ?>
                    <tr bgcolor="#EFEFEF">
                        <td colspan="17"><b><?php echo date("F",strtotime($sql_order_level_arr[country_ship_date][$po_id][$country_id])).", ".date("Y",strtotime($sql_order_level_arr[country_ship_date][$po_id][$country_id]));?></b></td>
                    </tr>
                <?
                    $month_array[]=$month;
                }
				
                if ($ii%2==0)  
                    $bgcolor="#E9F3FF";
                else
                    $bgcolor="#FFFFFF";
                ?>
                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $ii;?>','<? echo $bgcolor;?>')" id="tr_<? echo $ii;?>">
                    <td width="40"><? echo $ii; ?></td>
                    <td width="70" align="center"><? echo $sql_order_level_arr[job_no][$po_id][$country_id]; ?></td>
                    <td width="80"><? echo $buyer_short_name_arr[$sql_order_level_arr[buyer_name][$po_id][$country_id]]; ?></td>
                    <td width="110"><p><a href="##" onClick="show_cost_sheet_popup('<? echo $row_order_level[csf('job_no_mst')];?>', '<? echo $row_order_level[csf('id')]; ?>')"><? echo $sql_order_level_arr[po_number][$po_id][$country_id];?></a></p></td>
                    <td width="120"><?  echo $sql_order_level_arr[style_ref_no][$po_id][$country_id];  ?></td>
                    <td width="140">
                    <? 
					
					$item_naume="";
					 foreach(array_unique($item_number_arr[$po_id][$country_id][item_number_id]) as $item_id)
					 {
					 if($item_naume!="")  $item_naume.=",".$garments_item[$item_id]; else $item_naume=$garments_item[$item_id];
					 }
					 echo $item_naume;
					  ?>
                    </td>
                    
                    <td align="right" width="100">
					<? 
					echo number_format($sql_order_level_arr[po_quantity][$po_id][$country_id],0);
					$tot_po_quantity+=$sql_order_level_arr[po_quantity][$po_id][$country_id];
					$monthly_total_po_qnty+=$sql_order_level_arr[po_quantity][$po_id][$country_id];
					?>
                    </td>
                    <td width="90" align="center"><? echo change_date_format($sql_order_level_arr[country_ship_date][$po_id][$country_id],'dd-mm-yyyy','-'); ?></td>
                  
                    <td width="60" align="center" bgcolor="<? echo $color; ?>" >
					<?
					 $days_remian=datediff("d",$sql_order_level_arr[country_ship_date][$po_id][$country_id],date("Y-m-d"));
					 echo $days_remian; 
					 ?> 
                     
                     </td>
                  
                    <td align="right" width="90">
					<? 
					$plan_cut_qaty=$sql_order_level_arr[plan_cut_qnty][$po_id][$country_id];
					$total_plan_cut_qaty+=$plan_cut_qaty;
					$monthly_plan_cut_qaty+=$plan_cut_qaty;
					
					echo $plan_cut_qaty; 
				    ?>
                    </td>
                  
                    <td align="right" width="90" title="Cutting Qnty Not Exceed Order Qnty" bgcolor="<? echo $bg_color ?>">
                    <?
					  echo number_format($cut_qty_arr[$po_id][$country_id],0); 
					  $total_cut_quantity+=$cut_qty_arr[$po_id][$country_id];
					  $monthly_total_cut_qnty+=$cut_qty_arr[$po_id][$country_id];
					  $cutting_percentage=($cut_qty_arr[$po_id][$country_id]/$plan_cut_qaty*100);
					  if($cutting_percentage>100)  $plan_color="#FF0000"; else $plan_color=$bgcolor;
                    ?>
                    </td>
                  
                    <td align="right" width="80" bgcolor="<? echo $plan_color ?>">
                    <?
                    
					echo number_format($cutting_percentage,2)."%";
					?>
                    </td>
                   
                    <td align="right" width="90">
					<? 
					$sew_quantity=$sew_qty_arr[$po_id][$country_id]; $total_sew_qnty+=$sew_quantity; 
					$monthly_total_sew_qnty=$sew_qty_arr[$po_id][$country_id];
					echo number_format($sew_quantity,0); 
					 ?></td>
                    <td align="right" width="90">
					<? 
					$finish_quantity=$finish_qty_arr[$po_id][$country_id]; $total_finish_qnty+=$finish_quantity;
					$monthly_total_finish_qnty+=$finish_qty_arr[$po_id][$country_id];;
					 echo number_format($finish_quantity,0); 
					
					?></td>
                    <td align="right" width="90"><?  echo number_format($sql_order_level_arr[po_quantity][$po_id][$country_id]-$finish_quantity,0); ?></td>
                    <td align="right" width="90">
					<?   
					$ex_qty=$exFactory_arr[$po_id][$country_id]; $total_ex_fac+= $ex_qty; 
					$monthly_total_ship_qnty+=$ex_qty;
					  echo number_format($ex_qty,0);
					 ?></td>
                    <td align="right" width="100">
					<? 
					$panding_qty=$sql_order_level_arr[po_quantity][$po_id][$country_id]-$exFactory_arr[$po_id][$country_id];
					$tot_panding_qty+=$panding_qty;
					echo number_format($panding_qty,0);
					//$tot_po_quantity+=$sql_order_level_arr[po_quantity][$po_id][$country_id];
					?></td>
                    <td><div style="word-wrap:break-word; width:120px"><? echo $row_order_level[csf('remarks')]; ?></div></td>
               </tr>
        <?
		$ii++;
		}
        }
     
        ?>
             <tr>
                <th colspan="6" align="right">Grand Total</th>
                <th align="right"><? echo  number_format($tot_po_quantity,0);?></th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th align="right"><? echo number_format($total_plan_cut_qaty,0); ?></th>
                <th align="right"><? echo number_format($total_cut_quantity,0); ?></th>
                <th>&nbsp;</th>
                <th align="right"><? echo number_format($total_sew_qnty,0); ?></th>
                <th align="right"><? echo number_format($total_finish_qnty,0); ?></th>
                <th align="right"><? echo number_format($total_po_qnty-$total_finish_qnty,0); ?></th>
                <th align="right"><? echo number_format($total_ex_fac,0); ?></th>
                <th align="right"><? echo number_format($tot_panding_qty,0); ?></th>
                <th>&nbsp;</th>
            </tr>
        </table> 
    </div>
    </fieldset> 
</div>   
<?
	$html = ob_get_contents();
	ob_clean();
	 
	foreach (glob($_SESSION['logic_erp']['user_id']."*") as $filename) {
	@unlink($filename);
	}
	$name=time();
	$filename=$_SESSION['logic_erp']['user_id']."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');	
	$is_created = fwrite($create_new_doc,$html);
	echo "$html****$filename";
		
}  // end if($type=="sewing_production_summary")
exit();	
?>