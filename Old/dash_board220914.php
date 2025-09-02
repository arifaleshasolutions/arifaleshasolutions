<?
/*-------------------------------------------- Comments -----------------------
Purpose			: 	This Form Will Create Fabric Receive Status Report.
Functionality	:	
JS Functions	:
Created by		:	Fuad 
Creation date 	: 	11-08-2013
Updated by 		: 		
Update date		: 		   
QC Performed BY	:		
QC Date			:	
Comments		:
*/

session_start();
//if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('includes/common.php');
 
$_SESSION['page_permission']=$permission;

//--------------------------------------------------------------------------------------------------------------------

?>	
    <script src="Chart.js-master/Chart.js"></script>
	<div style="margin-left:15px; margin-top:15px">
		<div style="width:32%; height:300px; float:left; position:relative; border:solid 1px">
            <table style="font-size:12px">
            	<tr>
                	<td colspan="8">Capacity, Booked, Produced and Delivery In SMV &nbsp;<a href="index.php">Main Page</a></td>
                </tr>
                <tr>
                    <td bgcolor="orange" width="10"></td>
                    <td>Capacity</td>
                    <td bgcolor="red" width="10"></td>
                    <td>Booked</td>
                    <td bgcolor="blue" width="10"></td>
                    <td>Produced</td>
                    <td bgcolor="green" width="10"></td>
                    <td>Delivery</td>
                </tr>
            </table>
            <canvas id="canvas" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:300px; float:left; position:relative; margin-left:10px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Order In Hand & Delivery</td>
                </tr>
                <tr>
                    <td bgcolor="red" width="10"></td>
                    <td>Order Value</td>
                    <td bgcolor="blue" width="10"></td>
                    <td>Ex-fac Value</td>
                </tr>
            </table>
            <canvas id="canvas2" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:300px; float:left; position:relative; margin-left:10px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Delivery Pending</td>
                </tr>
            </table>
            <canvas id="canvas3" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:300px; float:left; position:relative; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Garments Production Trend</td>
                </tr>
                <tr>
                    <td bgcolor="#FF3300" width="10"></td>
                    <td>Target</td>
                    <td bgcolor="#0066FF" width="10"></td>
                    <td>Production</td>
                </tr>
            </table>
            <canvas id="canvas4" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:300px; float:left; position:relative; margin-left:10px; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Sewing Target Achieve Trend In %</td>
                </tr>
            </table>
            <canvas id="canvas5" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:300px; float:left; position:relative; margin-left:10px; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Sewing Efficiency Trend In %</td>
                </tr>
            </table>
            <canvas id="canvas6" height="300" width="500"></canvas>
		</div>
        <div style="width:32%; height:280px; float:left; position:relative; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Yarn Stock Trend</td>
                </tr>
            </table>
            <canvas id="canvas7" height="280" width="500"></canvas>
		</div>
        <div style="width:32%; height:280px; float:left; position:relative; margin-left:10px; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Knitting Production Trend</td>
                </tr>
                <tr>
                    <td bgcolor="#FF3300" width="10"></td>
                    <td>Capacity</td>
                    <td bgcolor="#0066FF" width="10"></td>
                    <td>Production</td>
                </tr>
            </table>
            <canvas id="canvas8" height="280" width="500"></canvas>
		</div>
        <div style="width:32%; height:280px; float:left; position:relative; margin-left:10px; margin-top:5px; border:solid 1px">
        	<table style="margin-left:60px; font-size:12px">
            	<tr>
                	<td colspan="4">Dyeing Finishing Production Trend</td>
                </tr>
                <tr>
                    <td bgcolor="#FF3300" width="10"></td>
                    <td>Capacity</td>
                    <td bgcolor="#0066FF" width="10"></td>
                    <td>Production</td>
                </tr>
            </table>
            <canvas id="canvas9" height="280" width="500"></canvas>
		</div>
	</div>
	<?
        $month_array=array();	
        $month_prev=add_month(date("Y-m-d",time()),-3);
        $month_next=add_month(date("Y-m-d",time()),8);
        
        $start_yr=date("Y",strtotime($month_prev));
        $end_yr=date("Y",strtotime($month_next));
        for($e=0;$e<=11;$e++)
        {
            $tmp=add_month(date("Y-m-d",strtotime($month_prev)),$e);
            $yr_mon_part[$e]=date("Y-m",strtotime($tmp));
            $month_array[$e]=date("M",strtotime($tmp))." '".date("y",strtotime($tmp));
        }
        
        $month_array= json_encode($month_array); 
        if($db_type==0)
        {
            $country_ship_date_fld="a.country_ship_date";
            $manufacturing_company=return_field_value("group_concat(comp.id) as company_id","lib_company as comp", "comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond","company_id");
        }
        else
        {
            $country_ship_date_fld="to_char(a.country_ship_date,'YYYY-MM-DD')";
            $manufacturing_company=return_field_value("listagg(comp.id,',') within group (order by comp.id) as company_id","lib_company comp", "comp.core_business=1 and comp.status_active=1 and comp.is_deleted=0 $company_cond","company_id");
        }

        $machine_arr=array(); $machine_id_arr=array(); $machine_finish_id_arr=array();
        $machine_sql_arr = sql_select("select id, prod_capacity, category_id from lib_machine_name where category_id in(1,4) and is_deleted=0 and status_active=1");
        foreach($machine_sql_arr as $machineRow)
        {
			$machine_arr[$machineRow[csf('id')]]=$machineRow[csf('prod_capacity')];
			
			if($machineRow[csf('category_id')]==1)
			{
				$machine_id_arr[]=$machineRow[csf('id')];
			}
			else
			{
				$machine_finish_id_arr[]=$machineRow[csf('id')];
			}
        }
        //print_r($machine_id_arr);
        $idle_machine_array=array();
        $sql_machine_idle=sql_select("select machine_entry_tbl_id, from_date, to_date from pro_cause_of_machine_idle where machine_idle_cause in(1,2,3,6,7,8) and is_deleted=0 and status_active=1");
        foreach($sql_machine_idle as $idleRow)
        {
            $from_date=date("Y-m-d", strtotime($idleRow[csf('from_date')]));
            $to_date=date("Y-m-d", strtotime($idleRow[csf('to_date')]));
            $datediff_n = datediff( 'd', $from_date, $to_date);
            
            for($k=0; $k<$datediff_n; $k++)
            {
                $newdate_n=add_date(str_replace("'","",$from_date),$k);
                $idle_machine_array[$newdate_n].=$idleRow[csf('machine_entry_tbl_id')].",";
            }
        }
		
        $item_smv_array=array();
        $sql_item="select b.id, a.set_break_down from wo_po_details_master a, wo_po_break_down b where b.job_no_mst=a.job_no and a.company_name in($manufacturing_company) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active";
        $resultItem=sql_select($sql_item);
        foreach($resultItem as $itemData)
        {
            $item_smv_array[$itemData[csf('id')]]=$itemData[csf('set_break_down')];
        }

        $datediff=7; $today=date('Y-m-d'); //$today='2014-06-04';
        if($db_type==0)
        {
            $firstDate = date("Y-m-d", strtotime("-7 day", strtotime($today)));
            $lastDate = date("Y-m-d", strtotime("-1 day", strtotime($today)));
        }
        else
        {
            $firstDate = date("d-M-Y", strtotime("-7 day", strtotime($today)));
            $lastDate = date("d-M-Y", strtotime("-1 day", strtotime($today)));	
        }
        
        $yarn_stock_array=array(); $knit_array=array(); $finish_array=array(); 
        $sql_yarn="select "; $sql_knit="select "; $sql_fin="select "; $sql_subcon="select ";
        for($j=0;$j<$datediff;$j++)
        {
            $newdate =add_date($firstDate,$j);
            $date_array[$j]=date("d-M", strtotime($newdate));
            
            if($db_type==0) $trans_date=date("Y-m-d", strtotime($newdate)); else $trans_date=date("d-M-Y", strtotime($newdate));
            
            if($j!=0) $add_comma=',';
            $sql_yarn.="$add_comma sum(case when a.transaction_type in (1,4) and a.transaction_date<='".$trans_date."' then a.cons_quantity else 0 end) as recv_$j,
                        sum(case when a.transaction_type in (2,3) and a.transaction_date<='".$trans_date."' then a.cons_quantity else 0 end) as issue_$j";
            
            $sql_knit.="$add_comma sum(case when a.receive_date='".$trans_date."' then b.grey_receive_qnty else 0 end) as knit_$j";
            $sql_fin.="$add_comma sum(case when a.receive_date='".$trans_date."' then b.receive_qnty else 0 end) as fin_$j";
			
			$sql_subcon.="$add_comma sum(case when a.product_type=2 and a.product_date='".$trans_date."' then b.product_qnty else 0 end) as knit_subcon_$j,
                        sum(case when a.product_type=4 and a.product_date='".$trans_date."' then b.product_qnty else 0 end) as fin_subcon_$j";
        } 
        
        $sql_yarn.=" FROM inv_transaction a, product_details_master b WHERE a.prod_id=b.id and a.company_id in($manufacturing_company) and a.item_category=1 and a.transaction_type in(1,2,3,4) and a.transaction_date<='$lastDate' and a.status_active=1 and a.is_deleted=0 and b.item_category_id=1 and b.status_active=1 and b.is_deleted=0";
        $yarnData=sql_select($sql_yarn);
        
        $sql_knit.=" FROM inv_receive_master a, pro_grey_prod_entry_dtls b WHERE a.id=b.mst_id and a.company_id in($manufacturing_company) and a.item_category=13 and a.entry_form=2 and a.knitting_source=1 and a.receive_date<='$lastDate' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
        $knitData=sql_select($sql_knit);
        
        $sql_fin.=" FROM inv_receive_master a, pro_finish_fabric_rcv_dtls b WHERE a.id=b.mst_id and a.company_id in($manufacturing_company) and a.item_category=2 and a.entry_form=7 and a.knitting_source=1 and a.receive_date<='$lastDate' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
        $finData=sql_select($sql_fin);
		
		$sql_subcon.=" FROM subcon_production_mst a, subcon_production_dtls b WHERE a.id=b.mst_id and a.company_id in($manufacturing_company) and a.product_date<='$lastDate' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
        $subconData=sql_select($sql_subcon);
        
        $tpdArr=array(); $tsmvArr=array();
        $tpd_data_arr=sql_select( "select b.id, a.pr_date, sum(a.target_per_hour*a.working_hour) tpd, sum(a.man_power*a.working_hour) tsmv from prod_resource_dtls a, prod_resource_mst b where b.id=a.mst_id and b.company_id in($manufacturing_company) and a.pr_date between '$firstDate' and '$lastDate' and a.is_deleted=0 and b.is_deleted=0 group by b.id, a.pr_date");
        foreach($tpd_data_arr as $row)
        {
            $tpdArr[$row[csf('pr_date')]]+=$row[csf('tpd')];
            $tsmvArr[$row[csf('pr_date')]][$row[csf('id')]]=$row[csf('tsmv')]*60;
        }
        
        $sewProdArr=array(); $lineArr=array(); $effi_data_arr=array(); $effi_perc_arr=array(); $sew_target_achv_trend_arr=array(); 
        $sew_data_arr=sql_select( "select production_date, sewing_line, prod_reso_allo, po_break_down_id, item_number_id, sum(production_quantity) as production_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 and production_type=5 and company_id in($manufacturing_company) and production_date between '$firstDate' and '$lastDate' group by production_date, sewing_line, prod_reso_allo, po_break_down_id, item_number_id");//used for daily prduction
        foreach($sew_data_arr as $row)
        {
            $production_date=date("Y-m-d", strtotime($row[csf('production_date')])); 
            
            $sewProdArr[$production_date]+=$row[csf('production_quantity')];
            $effi_data_arr[$production_date].=$row[csf('sewing_line')]."**".$row[csf('production_quantity')]."**".$row[csf('po_break_down_id')]."**".$row[csf('item_number_id')]."**".$row[csf('prod_reso_allo')].",";
            
            if($row[csf('prod_reso_allo')]==1)
            {
                $lineArr[$production_date].=$row[csf('sewing_line')].",";
            }
        }

		$prod_capacity_arr=array(); $finish_capacity_arr=array();	
        for($j=0;$j<$datediff;$j++)
        {
            $newdate=add_date($firstDate,$j);
            $prod_date=date("Y-m-d", strtotime($newdate)); 
            
            if($tpdArr[$prod_date]<=0) $tpd=0; else $tpd=$tpdArr[$prod_date];
            $tpd_arr[]=$tpd;
            
            if($sewProdArr[$prod_date]<=0) $production_quantity=0; else $production_quantity=$sewProdArr[$prod_date];
            $sew_prod_arr[]=$production_quantity;
            
            $sew_target_achv_trend=($production_quantity*100)/$tpd;
            if($sew_target_achv_trend=="") $sew_target_achv_trend=0;
            $sew_target_achv_trend_arr[]=number_format($sew_target_achv_trend,2,'.','');
            
            $today_smv=0;
            $today_line=array_unique(explode(",",substr($lineArr[$prod_date],0,-1)));
            foreach($today_line as $line)
            {
                $today_smv+=$tsmvArr[$prod_date][$line];
            }
            
            $achv_smv=0;
            $effi_data=explode(",",substr($effi_data_arr[$prod_date],0,-1));
            foreach($effi_data as $data)
            {
                $data=explode("**",$data);
                $sewing_line=$data[0];
                $production_quantity=$data[1];
                $po_break_down_id=$data[2];
                $item_number_id=$data[3];
                
                $item_smv=0;
                $exp_grmts_item = explode("__",$item_smv_array[$po_break_down_id]);
                foreach($exp_grmts_item as $value)
                {
                    $grmts_item_qty = explode("_",$value);
                    if($item_number_id==$grmts_item_qty[0])
                    {
                        $item_smv=$grmts_item_qty[2];
                        break;
                    }
                }
                
                $achv_smv+=$production_quantity*$item_smv;
            }
            //echo $achv_smv."**".$today_smv."<br>";
            $today_aff_perc=$achv_smv/$today_smv*100;
            $effi_perc_arr[]=number_format($today_aff_perc,2,'.','');

            $yarn_stcok=$yarnData[0][csf('recv_'.$j)]-$yarnData[0][csf('issue_'.$j)];
            $yarn_stock_array[]=number_format($yarn_stcok,2,'.','');
            
            $knit_array[]=number_format($knitData[0][csf('knit_'.$j)]+$subconData[0][csf('knit_subcon_'.$j)],2,'.','');
            
            $finish_array[]=number_format($finData[0][csf('fin_'.$j)]+$subconData[0][csf('fin_subcon_'.$j)],2,'.','');
            
            $idle_machine=explode(",",substr($idle_machine_array[$prod_date],0,-1));
            $active_machine=array_diff($machine_id_arr,$idle_machine);
            $machine_capacity=0;
            foreach($active_machine as $machine)
            {
                $machine_capacity+=$machine_arr[$machine];
            }
            $prod_capacity_arr[]=$machine_capacity;
			
			$fin_active_machine=array_diff($machine_finish_id_arr,$idle_machine);
            $fin_machine_capacity=0;
            foreach($fin_active_machine as $machine_fin)
            {
                $fin_machine_capacity+=$machine_arr[$machine_fin];
            }
            $finish_capacity_arr[]=$fin_machine_capacity;
        }
        
        $date_array= json_encode($date_array);
        $tpd_arr= json_encode($tpd_arr); 
        $sew_prod_arr= json_encode($sew_prod_arr);
        $sew_target_achv_trend_arr= json_encode($sew_target_achv_trend_arr);
        $yarn_stock_array= json_encode($yarn_stock_array);
        $knit_array= json_encode($knit_array);
        $finish_array= json_encode($finish_array);
        $effi_perc_arr= json_encode($effi_perc_arr);
        $prod_capacity_arr=json_encode($prod_capacity_arr);
		$finish_capacity_arr=json_encode($finish_capacity_arr);
        
        $exFactory_arr=array(); $exFactory_qnty_arr=array();
        $data_arr=sql_select( "select po_break_down_id, country_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id, country_id");
        foreach($data_arr as $row)
        {
            $exFactory_arr[$row[csf('po_break_down_id')]][$row[csf('country_id')]]=$row[csf('ex_factory_qnty')];
            $exFactory_qnty_arr[$row[csf('po_break_down_id')]]+=$row[csf('ex_factory_qnty')];
        }
        
        $sewOutQnty_arr=array();
        $dataSew_arr=sql_select( "select po_break_down_id, country_id, sum(production_quantity) as production_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 and production_type=5 group by po_break_down_id, country_id");//used for mothly prduction
        foreach($dataSew_arr as $row)
        {
            $sewOutQnty_arr[$row[csf('po_break_down_id')]][$row[csf('country_id')]]=$row[csf('production_quantity')];
        }
        
        $allocation_lib_arr=array();
        $allocationData=sql_select("select a.year, b.month_id, sum(b.capacity_month_min) as capa_min from lib_capacity_calc_mst a, lib_capacity_year_dtls b where a.id=b.mst_id and a.comapny_id in($manufacturing_company) and a.status_active=1 and a.is_deleted=0 group by a.year, b.month_id");
        foreach($allocationData as $row)
        {
            $allocation_lib_arr[$row[csf('year')]][$row[csf('month_id')]]=$row[csf('capa_min')];
        }
        
        $i=1; $capacity_array=array(); $booked_array=array(); $order_val_array=array(); $exFactory_val_array=array(); $pending_qty_array=array(); $produced_array=array(); $delivery_array=array(); 
        foreach($yr_mon_part as $key=>$val)
        {
            //if($i==12) echo $sql;
            $sql="select b.id as po_id, b.unit_price, a.country_id, c.set_smv, sum(a.order_quantity) AS qnty, sum(a.order_total) AS amnt from wo_po_color_size_breakdown a, wo_po_break_down b, wo_po_details_master c where a.po_break_down_id=b.id and b.job_no_mst=c.job_no and c.company_name in($manufacturing_company) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and $country_ship_date_fld like '".$val."-%"."' group by b.id, b.unit_price, c.set_smv, a.country_id";
            //,b.unit_price echo $sql ;die;
            $result=sql_select($sql);
            $poQty=0; $poVal=0; $sewOutQnty=0; $exFactoryQty=0; $exFactoryVal=0; $bookedQty=0; $producedQnty=0; $deliveryQty=0;
            foreach($result as $row)
            { 
                $poQty+=$row[csf('qnty')];
                $poVal+=$row[csf('amnt')]; 
                $sewOutQnty+=$sewOutQnty_arr[$row[csf('po_id')]][$row[csf('country_id')]];
                $exFactoryQty+=$exFactory_arr[$row[csf('po_id')]][$row[csf('country_id')]];
                $exFactoryVal+=$exFactory_arr[$row[csf('po_id')]][$row[csf('country_id')]]*$row[csf('unit_price')];
                
                $bookedQty+=$row[csf('qnty')]*$row[csf('set_smv')];
                $producedQnty+=$sewOutQnty_arr[$row[csf('po_id')]][$row[csf('country_id')]]*$row[csf('set_smv')];
                $deliveryQty+=$exFactory_arr[$row[csf('po_id')]][$row[csf('country_id')]]*$row[csf('set_smv')];
            }
            
            $booked_array[]=$bookedQty;
            $order_val_array[]=number_format($poVal,2,'.','');
            $produced_array[]=$producedQnty;
            $delivery_array[]=$deliveryQty;
            $exFactory_val_array[]=number_format($exFactoryVal,2,'.','');
            //$pending_qty_array[$i]=$poQty-$exFactoryQty;
            
            $year=date("Y",strtotime($val));
            $month=date("m",strtotime($val));
            
            if($allocation_lib_arr[$year][(int) $month]=="") $capacity=0; else $capacity=$allocation_lib_arr[$year][(int) $month];
            $capacity_array[]=$capacity;
            $i++;
        }
        
        $pending_month_array=array(); $pending_month_data_array=array();
        if($db_type==0) $today=date('Y-m-d'); else $today=date('d-M-Y'); $po='';
        $pendingData="select a.id, a.pub_shipment_date, a.shiping_status, (a.po_quantity*b.total_set_qnty) as po_qnty from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and b.company_name in($manufacturing_company) and a.shiping_status!=3 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and a.pub_shipment_date<'$today' order by a.pub_shipment_date";
        $resultPend=sql_select($pendingData);
        foreach($resultPend as $pendRow)
        {
            $pend_month=date("Y-m",strtotime($pendRow[csf('pub_shipment_date')]));
            if($pendRow[csf('shiping_status')]==2) $exFactory_qnty=$exFactory_qnty_arr[$pendRow[csf('id')]]; else $exFactory_qnty=0;
            $pending_qty=$pendRow[csf('po_qnty')]-$exFactory_qnty;
            $pending_month_data_array[$pend_month]+=$pending_qty;
        }
        foreach($pending_month_data_array as $key=>$value)
        {
            $pend_month=date("M",strtotime($key))." '".date("y",strtotime($key));
            $pending_month_array[]=$pend_month;
            $pending_qty_array[]=$value;
        }
        
        $booked_array= json_encode($booked_array);
        $order_val_array= json_encode($order_val_array); 
        $produced_array= json_encode($produced_array); 
        $delivery_array= json_encode($delivery_array); 
        $exFactory_val_array= json_encode($exFactory_val_array); 
        $capacity_array= json_encode($capacity_array);
        $pending_month_array= json_encode($pending_month_array);
        $pending_qty_array= json_encode($pending_qty_array);
    ?>
    <script>
        //var randomScalingFactor = function(){ return Math.round(Math.random()*200)};
        var barChartData = {
            //labels : ["January","February","March","April","May","June","July","August","September","October","November","December"],
            labels : <? echo $month_array; ?>,
            datasets : [
                {
                    fillColor : "orange",
                    //strokeColor : "rgba(151,187,205,0.8)",
                    //highlightFill : "rgba(151,187,205,0.75)",
                    //highlightStroke : "rgba(151,187,205,1)",
                    data : <? echo $capacity_array; ?>
                }
                ,
                {
                    fillColor : "red",
                    //strokeColor : "rgba(220,220,220,0.8)",
                    //highlightFill: "rgba(220,220,220,0.75)",
                    //highlightStroke: "rgba(220,220,220,1)",
                    //data : [randomScalingFactor(),randomScalingFactor(),randomScalingFactor(),randomScalingFactor(),randomScalingFactor(),randomScalingFactor(),randomScalingFactor()]
                    data : <? echo $booked_array; ?>
                },
                {
                    fillColor : "blue",
                    //strokeColor : "rgba(151,187,205,0.8)",
                    //highlightFill : "rgba(151,187,205,0.75)",
                    //highlightStroke : "rgba(151,187,205,1)",
                    data : <? echo $produced_array; ?>
                }
                ,
                {
                    fillColor : "green",
                    //strokeColor : "rgba(151,187,205,0.8)",
                    //highlightFill : "rgba(151,187,205,0.75)",
                    //highlightStroke : "rgba(151,187,205,1)",
                    data : <? echo $delivery_array; ?>
                }
            ]
        }
       
        var barChartData2 = {
            labels : <? echo $month_array; ?>,
            datasets : [
                {
                    fillColor : "red",
                    //strokeColor : "rgba(220,220,220,0.8)",
                    //highlightFill: "rgba(220,220,220,0.75)",
                    //highlightStroke: "rgba(220,220,220,1)",
                    data : <? echo $order_val_array; ?>
                },
                {
                    fillColor : "blue",
                    //strokeColor : "rgba(151,187,205,0.8)",
                    //highlightFill : "rgba(151,187,205,0.75)",
                    //highlightStroke : "rgba(151,187,205,1)",
                    data : <? echo $exFactory_val_array; ?>
                }
            ]
        }
        
        var barChartData3 = {
            labels : <? echo $pending_month_array; ?>,
            datasets : [
                {
                    fillColor : "red",
                    //strokeColor : "rgba(220,220,220,0.8)",
                    //highlightFill: "rgba(220,220,220,0.75)",
                    //highlightStroke: "rgba(220,220,220,1)",
                    data : <? echo $pending_qty_array; ?>
                }
            ]
        }
        
        var lineChartData = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#FF3300",
                    pointColor : "#FF3300",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#FF3300",
                    data : <? echo $tpd_arr; ?>
                },
                {
                    //label: "My Second dataset",
                    fillColor : "rgba(151,187,205,0.2)",
                    strokeColor : "#0066FF",
                    pointColor : "#0066FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#0066FF",
                    data : <? echo $sew_prod_arr; ?>
                }
            ]

        }
        
        var lineChartData2 = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#0066FF",
                    pointColor : "#0066FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#0066FF",
                    data : <? echo $sew_target_achv_trend_arr; ?>
                }
            ]

        }
        
        var lineChartData3 = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#0066FF",
                    pointColor : "#0066FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#0066FF",
                    data : <? echo $effi_perc_arr; ?>
                }
            ]

        }
        
        var lineChartData4 = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#FF00FF",
                    pointColor : "#FF00FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#FF00FF",
                    data : <? echo $yarn_stock_array; ?>
                }
            ]

        }
        
        var lineChartData5 = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#FF3300",
                    pointColor : "#FF3300",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#FF3300",
                    data : <? echo $prod_capacity_arr; ?>
                }
                ,
                {
                    //label: "My Second dataset",
                    fillColor : "rgba(151,187,205,0.2)",
                    strokeColor : "#0066FF",
                    pointColor : "#0066FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#0066FF",
                    data : <? echo $knit_array; ?>
                }
            ]

        }
        
        var lineChartData6 = {
            labels : <? echo $date_array; ?>,
            datasets : [
                {
                    //label: "My First dataset",
                    fillColor : "rgba(220,220,220,0.2)",
                    strokeColor : "#FF3300",
                    pointColor : "#FF3300",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#FF3300",
                    data : <? echo $finish_capacity_arr; ?>
                }
				,
                {
                    //label: "My Second dataset",
                    fillColor : "rgba(151,187,205,0.2)",
                    strokeColor : "#0066FF",
                    pointColor : "#0066FF",
                    pointStrokeColor : "#fff",
                    pointHighlightFill : "#fff",
                    pointHighlightStroke : "#0066FF",
                    data : <? echo $finish_array; ?>
                }
            ]

        }
    
        window.onload = function(){
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myBar = new Chart(ctx).Bar(barChartData, {
                responsive : true
            });
            
            var ctx2 = document.getElementById("canvas2").getContext("2d");
            window.myBar = new Chart(ctx2).Bar(barChartData2, {
                responsive : true
            });
            
            var ctx3 = document.getElementById("canvas3").getContext("2d");
            window.myBar = new Chart(ctx3).Bar(barChartData3, {
                responsive : true
            });
            
            var ctx = document.getElementById("canvas4").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData, {
                responsive: true
            });
            
            var ctx = document.getElementById("canvas5").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData2, {
                responsive: true
            });
            
            var ctx = document.getElementById("canvas6").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData3, {
                responsive: true
            });
            
            var ctx = document.getElementById("canvas7").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData4, {
                responsive: true
            });
            
            var ctx = document.getElementById("canvas8").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData5, {
                responsive: true
            });
            
            var ctx = document.getElementById("canvas9").getContext("2d");
            window.myLine = new Chart(ctx).Line(lineChartData6, {
                responsive: true
            });
        }
    </script>
 
<?
function add_month($orgDate,$mon){
  $cd = strtotime($orgDate);
  $retDAY = date('Y-m-d', mktime(0,0,0,date('m',$cd)+$mon,1,date('Y',$cd)));
  return $retDAY;
}
?>
