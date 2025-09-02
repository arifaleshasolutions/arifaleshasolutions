<?
/*-------------------------------------------- Comments
Version                  :   V1
Purpose			         : 	This form will create  Monthly Capacity and order qty Report
Functionality	         :	
JS Functions	         :
Created by		         :	Saidul Islam 
Creation date 	         :  05 July,2015
Requirment Client        : 
Requirment By            : 
Requirment type          : 
Requirment               : 
Affected page            : 
Affected Code            :                   
DB Script                : 
Updated by 		         : 		
Update date		         : 		   
QC Performed BY	         :		
QC Date			         :	
Comments		         : From this version oracle conversion is start
*/

include('../../../../includes/common.php');
session_start();
extract($_REQUEST);
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$date=date('Y-m-d');


$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$buyer_short_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');


if($action=="report_generate")
{
ob_start();
	extract($_REQUEST);
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_year_name=str_replace("'","",$cbo_year_name);
	$cbo_month=str_replace("'","",$cbo_month);
	$cbo_month_end=str_replace("'","",$cbo_month_end);
	$cbo_end_year_name=str_replace("'","",$cbo_end_year_name);

	$sql_data_smv=sql_select("select comapny_id,year, basic_smv from lib_capacity_calc_mst where year between $cbo_year_name and $cbo_end_year_name");
	foreach( $sql_data_smv as $row)
	{
		$basic_smv_arr[$row[csf("comapny_id")]][$row[csf("year")]]=$row[csf("basic_smv")];
	}


	$daysinmonth=cal_days_in_month(CAL_GREGORIAN, $cbo_month_end, $cbo_year_name);
	$s_date=$cbo_year_name."-".$cbo_month."-"."01";
	$e_date=$cbo_end_year_name."-".$cbo_month_end."-".$daysinmonth;
	if($db_type==2)
	{
		$s_date=change_date_format($s_date,'yyyy-mm-dd','-',1);
		$e_date=change_date_format($e_date,'yyyy-mm-dd','-',1);
	}
	
	
	$tot_month = datediff( 'm', $s_date,$e_date);
	for($i=0; $i<= $tot_month; $i++ )
	{
		$next_month=month_add($s_date,$i);
		$month_arr[]=date("Y-m",strtotime($next_month));
	}
	
	
	
	

	$sql_con_po="SELECT a.buyer_name,b.shipment_date,(b.po_quantity*a.total_set_qnty) as po_quantity,b.unit_price,b.po_total_price
	FROM wo_po_details_master a,wo_po_break_down b,lib_buyer c
	WHERE a.job_no=b.job_no_mst AND a.company_name=$cbo_company_name AND b.shipment_date between '$s_date' and '$e_date' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.buyer_name=c.id order by c.buyer_name asc";

	$sql_data_po=sql_select($sql_con_po);
	foreach( $sql_data_po as $row_po)
	{
		$date_key=date("Y-m",strtotime($row_po[csf("shipment_date")]));
		$po_qnty_as_buyer[$date_key][$row_po[csf("buyer_name")]]+=$row_po[csf("po_quantity")];
		$po_val_as_buyer[$date_key][$row_po[csf("buyer_name")]]+=$row_po[csf("po_total_price")];
	
	}

$grand_tot_qty=$grand_tot_val=0;
foreach($month_arr as $month){
	list($y,$m)=explode('-',$month); $m=$m*1; 
	
	$cQtyData='[';
	$cValData='[';
	foreach($po_qnty_as_buyer[$month] as $buyer=>$qty):
		$cQtyData.="{name: '".$buyer_short_arr[$buyer]."',y: $qty},";
		$cValData.="{name: '".$buyer_short_arr[$buyer]."',y: ".$po_val_as_buyer[$month][$buyer]."},";
	endforeach;
	$cQtyData=rtrim($cQtyData,',');
	$cValData=rtrim($cValData,',');
	$cQtyData.=']';
	$cValData.=']';
	

?>  

    <table border="0" style="margin-top:10px;">
     <tr>
     <td width="450" valign="top">
        <fieldset style="margin-right:5px; width:450px;">
         <div id="container<? echo $y.$m;?>1"></div>
         <script>hs_chart(<? echo $y.$m;?>1,<? echo $cValData;?>,'Value');</script>
         </fieldset>
     </td>
     <td>
     <fieldset>
        <div style="430px; text-align:center; margin:5px 0;">
              <h2>Summary: <? echo $months[$m].', '.$y; ?></h2>
         </div>
        <table cellspacing="0" width="430"  border="1" rules="all" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="120" align="center">Buyer</th>
                <th width="80" align="center">PO Qty (Pcs)</th>
                <th width="80" align="center">Avg. Rate</th>
                <th align="center">Po Value ($)</th>
            </thead>
            <tbody>
            
    <?
            $i=1; $tot_qty=$tot_val=0;
            foreach($po_qnty_as_buyer[$month] as $buyer_id=>$buyer_qty)
            {
                $bgcolor=($i%2==0)?"#E9F3FF":"#FFFFFF";
                $buyer_rate =  $po_val_as_buyer[$month][$buyer_id]/$buyer_qty;
                $buyer_val = $po_val_as_buyer[$month][$buyer_id];
                $tot_qty+=$buyer_qty;
                $tot_val+=$buyer_val;
                $grand_tot_qty+=$buyer_qty;
                $grand_tot_val+=$buyer_val;
            ?>
           
                <tr bgcolor="<? echo $bgcolor ; ?>" onclick="change_color('tr_<? echo $y.$m.$i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $y.$m.$i; ?>">
                    <td width="40" align="center"><? echo $i; ?></td>
                    <td align="left" width="120"><p><? echo $buyer_arr[$buyer_id]; ?></p></td>
                    <td align="right" width="80"><? echo $buyer_qty; ?></td>
                    <td align="right" width="80"><? echo number_format($buyer_rate,4);?></td>
                    <td align="right"><? echo number_format($buyer_val,2);?></td> 
                </tr>
            <?
            $i++;
            }
        
                $nameArray=sql_select( "select id,capacity_in_value,currency_id from  variable_settings_commercial where company_name='$cbo_company_name' and variable_list=5 order by id" );
        
        
        ?>
           </tbody>
           <tfoot>
                <tr>
                    <th colspan="2">Total </th>
                    <th align="right" width="80"><? echo $tot_qty;?></th>
                    <th align="right" width="80"><? echo number_format($tot_val/$tot_qty,4); ?></th>
                    <th align="right" width="104"><? echo number_format($tot_val,2);?></th>
                </tr>
                <tr>
                    <th colspan="4">Capacity Value </th>
                    <th align="right" width="104"><? echo number_format($nameArray[0][csf('capacity_in_value')],2);?></th>
                </tr>
                <tr>
                    <th colspan="4">Balance Value </th>
                    <th align="right" width="104"><? echo number_format($nameArray[0][csf('capacity_in_value')]-$tot_val,2);?></th>
                </tr>
                <tr>
                    <th colspan="4">Capacity Booked(%) </th>
                    <th align="right" width="104"><? echo number_format(($tot_val/$nameArray[0][csf('capacity_in_value')])*100,2);?></th>
                </tr>
                <tr>
                    <th colspan="4">Status </th>
                    <th width="104">
                    <? 
                    if($tot_val<$nameArray[0][csf('capacity_in_value')])
                    {
                        echo "<div style='background:#093; color:#000; text-align:center;'> Under Booked </div>";
                    }
                    else
                    {
                        echo "<div style='background:#F00; color:#000; text-align:center;'> Over Booked </div>";
                    }
                    ?>
                    </th>
                </tr>
            </tfoot>
        </table>
      </fieldset>  
      </td>
      <td width="450" valign="top">
        <fieldset style="margin-left:5px; width:450px;">
            <div id="container<? echo $y.$m;?>2"></div>
            <script>hs_chart(<? echo $y.$m;?>2,<? echo $cQtyData;?>,'Qty');</script>
        </fieldset>
      </td>
      </tr>
    </table>  
    
    
    <?
	}
	
	
	foreach (glob("*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$filename=time().".xls";
	$create_new_doc = fopen($filename, 'w');
	$fdata=ob_get_contents();
	fwrite($create_new_doc,$fdata);
	ob_end_clean();
	
	echo "$fdata####$filename";
	
	exit();	


	
}


?>