<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "","");  
	exit();
	
}

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_id", 150, "select id,location_name from lib_location where status_active=1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "-- Select Location --", $selected, "load_drop_down( 'requires/line_wise_productivity_analysis_report_controller', this.value, 'load_drop_down_floor', 'floor_td' );load_drop_down( 'requires/line_wise_productivity_analysis_report_controller',document.getElementById('cbo_floor_id').value+'_'+this.value+'_'+document.getElementById('cbo_company_id').value+'_'+document.getElementById('txt_date').value, 'load_drop_down_line', 'line_td' );",0 ); 
	exit();    	 
}

if ($action=="load_drop_down_floor")
{
	echo create_drop_down( "cbo_floor_id", 130, "select id,floor_name from lib_prod_floor where status_active =1 and is_deleted=0 and location_id='$data' order by floor_name","id,floor_name", 1, "-- Select Floor --", $selected, "load_drop_down( 'requires/line_wise_productivity_analysis_report_controller', this.value+'_'+document.getElementById('cbo_location_id').value+'_'+document.getElementById('cbo_company_id').value+'_'+document.getElementById('txt_date').value, 'load_drop_down_line', 'line_td' );",0 );     	 	
	exit();    	 
}

if ($action=="load_drop_down_line")
{
	$explode_data = explode("_",$data);
	$prod_reso_allo=return_field_value("auto_update","variable_settings_production","company_name=$explode_data[2] and variable_list=23 and is_deleted=0 and status_active=1");
	$txt_date = $explode_data[3];
	
	$cond="";
	if($prod_reso_allo==1)
	{
		$line_library=return_library_array( "select id,line_name from lib_sewing_line", "id", "line_name"  );
		$line_array=array();
		
		if($txt_date=="")
		{
			if( $explode_data[0]==0 && $explode_data[1]!=0 ) $cond = " and location_id= $explode_data[1]";
			if( $explode_data[0]!=0 ) $cond = " and floor_id= $explode_data[0]";
			$line_data=sql_select("select id, line_number from prod_resource_mst where is_deleted=0 $cond");
		}
		else
		{
			if( $explode_data[0]==0 && $explode_data[1]!=0 ) $cond = " and a.location_id= $explode_data[1]";
			if( $explode_data[0]!=0 ) $cond = " and a.floor_id= $explode_data[0]";
			
			$line_data=sql_select("select a.id, a.line_number from prod_resource_mst a, prod_resource_dtls b where a.id=b.mst_id and b.pr_date='".change_date_format($txt_date,'yyyy-mm-dd')."' and a.is_deleted=0 and b.is_deleted=0 $cond group by a.id");
		}
		
		foreach($line_data as $row)
		{
			$line='';
			$line_number=explode(",",$row[csf('line_number')]);
			foreach($line_number as $val)
			{
				if($line=='') $line=$line_library[$val]; else $line.=",".$line_library[$val];
			}
			$line_array[$row[csf('id')]]=$line;
		}

		echo create_drop_down( "cbo_line", 130,$line_array,"", 1, "-- Select Line --", $selected, "",0,0 );
	}
	else
	{
		if( $explode_data[0]==0 && $explode_data[1]!=0 ) $cond = " and location_name= $explode_data[1]";
		if( $explode_data[0]!=0 ) $cond = " and floor_name= $explode_data[0]";

		echo create_drop_down( "cbo_line", 130, "select id,line_name from lib_sewing_line where is_deleted=0 and status_active=1 and floor_name!=0 $cond order by line_name","id,line_name", 1, "-- Select Line --", $selected, "",0,0 );
	}
	exit();
}

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));

	$companyArr = return_library_array("select id,company_name from lib_company","id","company_name"); 
	$buyerArr = return_library_array("select id,short_name from lib_buyer","id","short_name"); 
	$locationArr = return_library_array("select id,location_name from lib_location","id","location_name"); 
	$floorArr = return_library_array("select id,floor_name from lib_prod_floor","id","floor_name"); 
	$lineArr = return_library_array("select id,sewing_line_serial from lib_sewing_line","id","sewing_line_serial"); 
	$costing_per_arr = return_library_array("select job_no,costing_per from wo_pre_cost_mst","job_no","costing_per"); 
	//$tot_cost_arr = return_library_array("select job_no, (total_cost-cm_cost) as total_cost from wo_pre_cost_dtls","job_no","total_cost"); 
	$tot_cost_arr = return_library_array("select job_no, cm_for_sipment_sche from wo_pre_cost_dtls","job_no","cm_for_sipment_sche"); 
	$prod_reso_arr=return_library_array( "select id, line_number from prod_resource_mst",'id','line_number');

	$comapny_id=str_replace("'","",$cbo_company_id);
	
	$prod_reso_allo=return_field_value("auto_update","variable_settings_production","company_name=$comapny_id and variable_list=23 and is_deleted=0 and status_active=1");

	if(str_replace("'","",$cbo_buyer_name)==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and a.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and a.buyer_name=$cbo_buyer_name";
	}
	
	if(str_replace("'","",$cbo_location_id)==0) $location="%%"; else $location=str_replace("'","",$cbo_location_id);
	if(str_replace("'","",$cbo_floor_id)==0) $floor="%%"; else $floor=str_replace("'","",$cbo_floor_id);
    if(str_replace("'","",$cbo_line)==0) $line="%%"; else $line=str_replace("'","",$cbo_line);
	
	$prod_resource_array=array();
	$dataArray=sql_select("select a.id, a.location_id, a.floor_id, a.line_number, b.active_machine, b.pr_date, b.man_power, b.operator, b.helper, b.line_chief, b.target_per_hour, b.working_hour from prod_resource_mst a, prod_resource_dtls b where a.id=b.mst_id and a.company_id=$comapny_id");

	foreach($dataArray as $row)
	{
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['man_power']=$row[csf('man_power')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['operator']=$row[csf('operator')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['helper']=$row[csf('helper')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['line_chief']=$row[csf('line_chief')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['active_machine']=$row[csf('active_machine')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['tpd']=$row[csf('target_per_hour')]*$row[csf('working_hour')];
		$prod_resource_array[$row[csf('id')]][$row[csf('pr_date')]]['tsmv']=$row[csf('man_power')]*$row[csf('working_hour')]*60;
	}
	
	$pr_date=str_replace("'","",$txt_date);
   	$sql="select a.job_no, a.company_name, a.buyer_name, a.style_ref_no, a.order_uom, a.gmts_item_id, a.set_break_down, a.total_set_qnty as ratio, group_concat(distinct(b.id)) as po_id, group_concat(concat_ws('**',b.id,b.po_number,b.po_quantity)) as po_data, c.item_number_id, c.location, c.floor_id, c.prod_reso_allo, c.sewing_line, sum(c.production_quantity) as qnty from wo_po_details_master a, wo_po_break_down b, pro_garments_production_mst c where a.job_no=b.job_no_mst and a.company_name='$comapny_id' and b.id=c.po_break_down_id and c.location like '$location' and c.floor_id like '$floor' and c.sewing_line like '$line' and production_date=$txt_date and production_type=5 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $buyer_id_cond group by a.job_no, c.location, c.floor_id, c.prod_reso_allo, c.sewing_line order by c.sewing_line, c.floor_id, c.location  ";
    $result = sql_select($sql);
    $i=1; $k=1; $html=''; $location_array=array(); $floor_array=array(); $buyer_data_array=array();
    $total_order_qnty=0; $total_machine_qnty=0; $tot_worker=0; $tot_operator=0; $tot_helper=0; $tot_prev_input_qnty=0; $tot_prev_out_qnty=0; 
    $tot_prev_wip=0; $tot_today_target=0; $tot_today_input_qnty=0; $tot_today_out_qnty=0; $tot_today_smv=0; $tot_item_smv=0; $tot_achv_smv=0; 
    $tot_cm_value=0; $grand_tot_prod=0; $tot_wip=0; $grand_tot_smv_used=0; $grand_tot_achv_smv=0;
    
    foreach( $result as $row )
    {
        if(in_array($row[csf("location")], $location_array))
        {
            if(!in_array($row[csf("floor_id")], $floor_array))
            {
                if($k!=1)
                {
					$html.='<tr bgcolor="#CCCCCC">
							<td colspan="6" align="right">Floor Total</td>
							<td align="right">&nbsp;</td>
							<td align="right">'.$floor_machine_qnty.'&nbsp;</td>
							<td align="right">'.$floor_worker.'&nbsp;</td>
							<td align="right">'.$floor_operator.'&nbsp;</td>
							<td align="right">'.$floor_helper.'&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_prev_input_qnty.'&nbsp;</td>
							<td align="right">'.$floor_prev_out_qnty.'&nbsp;</td>
							<td align="right">'.$floor_prev_wip.'&nbsp;</td>
							<td align="right">'.$floor_today_target.'&nbsp;</td>
							<td align="right">'.$floor_today_input_qnty.'&nbsp;</td>
							<td align="right">'.$floor_today_out_qnty.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_today_smv.'&nbsp;</td>
							<td align="right">'.$floor_item_smv.'&nbsp;</td>
							<td align="right">'.$floor_achv_smv.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.number_format($floor_cm_value,2,'.','').'&nbsp;</td>
							<td align="right">'.$floor_tot_prod.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_wip.'&nbsp;</td>
							<td align="right">'.number_format($floor_tot_smv_used,2,'.','').'&nbsp;</td>
							<td align="right">'.number_format($floor_tot_achv_smv,2,'.','').'&nbsp;</td>
							<td>&nbsp;</td>
						</tr>';
						
						$floor_order_qnty=0; 
						$floor_machine_qnty=0; 
						$floor_worker=0; 
						$floor_operator=0; 
						$floor_helper=0; 
						$floor_prev_input_qnty=0; 
						$floor_prev_out_qnty=0;
						$floor_prev_wip=0;
						$floor_today_target=0; 
						$floor_today_input_qnty=0; 
						$floor_today_out_qnty=0; 
						$floor_today_smv=0; 
						$floor_item_smv=0; 
						$floor_achv_smv=0; 
						$floor_cm_value=0; 
						$floor_tot_prod=0; 
						$floor_wip=0; 
						$floor_tot_smv_used=0; 
						$floor_tot_achv_smv=0;
                }
                
                $html.='<tr bgcolor="#EFEFEF"><td colspan="31"><b>Floor name: '.$floorArr[$row[csf('floor_id')]].'; Location name: '.$locationArr[$row[csf('location')]].'</b></td></tr>';
                $k++;
                $floor_array[]=$row[csf("floor_id")];
            }
        }
        else
        {
            if($k!=1)
            {
				$html.='<tr bgcolor="#CCCCCC">
							<td colspan="6" align="right">Floor Total</td>
							<td align="right">&nbsp;</td>
							<td align="right">'.$floor_machine_qnty.'&nbsp;</td>
							<td align="right">'.$floor_worker.'&nbsp;</td>
							<td align="right">'.$floor_operator.'&nbsp;</td>
							<td align="right">'.$floor_helper.'&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_prev_input_qnty.'&nbsp;</td>
							<td align="right">'.$floor_prev_out_qnty.'&nbsp;</td>
							<td align="right">'.$floor_prev_wip.'&nbsp;</td>
							<td align="right">'.$floor_today_target.'&nbsp;</td>
							<td align="right">'.$floor_today_input_qnty.'&nbsp;</td>
							<td align="right">'.$floor_today_out_qnty.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_today_smv.'&nbsp;</td>
							<td align="right">'.$floor_item_smv.'&nbsp;</td>
							<td align="right">'.$floor_achv_smv.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.number_format($floor_cm_value,2,'.','').'&nbsp;</td>
							<td align="right">'.$floor_tot_prod.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$floor_wip.'&nbsp;</td>
							<td align="right">'.number_format($floor_tot_smv_used,2,'.','').'&nbsp;</td>
							<td align="right">'.number_format($floor_tot_achv_smv,2,'.','').'&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr bgcolor="#E9F3FF">
							<td colspan="6" align="right">Location Total</td>
							<td align="right">&nbsp;</td>
							<td align="right">'.$location_machine_qnty.'&nbsp;</td>
							<td align="right">'.$location_worker.'&nbsp;</td>
							<td align="right">'.$location_operator.'&nbsp;</td>
							<td align="right">'.$location_helper.'&nbsp;</td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$location_prev_input_qnty.'&nbsp;</td>
							<td align="right">'.$location_prev_out_qnty.'&nbsp;</td>
							<td align="right">'.$location_prev_wip.'&nbsp;</td>
							<td align="right">'.$location_today_target.'&nbsp;</td>
							<td align="right">'.$location_today_input_qnty.'&nbsp;</td>
							<td align="right">'.$location_today_out_qnty.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$location_today_smv.'&nbsp;</td>
							<td align="right">'.$location_item_smv.'&nbsp;</td>
							<td align="right">'.$location_achv_smv.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.number_format($location_cm_value,2,'.','').'&nbsp;</td>
							<td align="right">'.$location_tot_prod.'&nbsp;</td>
							<td>&nbsp;</td>
							<td align="right">'.$location_wip.'&nbsp;</td>
							<td align="right">'.number_format($location_tot_smv_used,2,'.','').'&nbsp;</td>
							<td align="right">'.number_format($location_tot_achv_smv,2,'.','').'&nbsp;</td>
							<td>&nbsp;</td>
						</tr>';
           
                $location_order_qnty=0; 
                $location_machine_qnty=0; 
                $location_worker=0; 
                $location_operator=0; 
                $location_helper=0; 
                $location_prev_input_qnty=0; 
                $location_prev_out_qnty=0;
                $location_prev_wip=0;
                $location_today_target=0; 
                $location_today_input_qnty=0; 
                $location_today_out_qnty=0; 
                $location_today_smv=0; 
                $location_item_smv=0; 
                $location_achv_smv=0; 
                $location_cm_value=0; 
                $location_tot_prod=0; 
                $location_wip=0; 
                $location_tot_smv_used=0; 
                $location_tot_achv_smv=0;
                
                $floor_order_qnty=0; 
                $floor_machine_qnty=0; 
                $floor_worker=0; 
                $floor_operator=0; 
                $floor_helper=0; 
                $floor_prev_input_qnty=0; 
                $floor_prev_out_qnty=0;
                $floor_prev_wip=0;
                $floor_today_target=0; 
                $floor_today_input_qnty=0; 
                $floor_today_out_qnty=0; 
                $floor_today_smv=0; 
                $floor_item_smv=0; 
                $floor_achv_smv=0; 
                $floor_cm_value=0; 
                $floor_tot_prod=0; 
                $floor_wip=0; 
                $floor_tot_smv_used=0; 
                $floor_tot_achv_smv=0;	
            }
            
          $html.='<tr bgcolor="#EFEFEF"><td colspan="31"><b>Floor name: '.$floorArr[$row[csf('floor_id')]].'; Location name: '.$locationArr[$row[csf('location')]].'</b></td></tr>';
            
            $k++;
            $location_array[]=$row[csf("location")];
            $floor_array=array();
            $floor_array[]=$row[csf("floor_id")];
        }
        
        if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
        
        $po_number=''; $po_quantity=0; $item_smv=0; $po_array=array();
		 
        $exp_grmts_item = explode("__",$row["set_break_down"]);
        foreach($exp_grmts_item as $value)
        {
            $grmts_item_qty = explode("_",$value);
            if($row[csf('item_number_id')]==$grmts_item_qty[0])
            {
                $set_qty=$grmts_item_qty[1];
                $item_smv=$grmts_item_qty[2];
                break;
            }
        }
		
		$po_data = explode(",",$row["po_data"]);
		foreach($po_data as $val)
		{
			$po_val=explode("**",$val);
			$po_array[$po_val[0]]['no']=$po_val[1];
			$po_array[$po_val[0]]['qnty']=$po_val[2];
		}
		
		$po_ids = explode(",",$row["po_id"]);
		foreach($po_ids as $id)
		{
			if($po_number=="") $po_number=$po_array[$id]['no']; else $po_number.=",".$po_array[$id]['no'];
			$po_quantity+=$po_array[$id]['qnty']*$set_qty;
		}
		
        $mst_sql= "SELECT  
                        min(CASE WHEN production_type ='4' THEN production_date END) AS 1stinput_date,
                        sum(CASE WHEN production_type ='4' and production_date=$txt_date THEN production_quantity ELSE 0 END) AS today_input_qnty,
                        sum(CASE WHEN production_type ='4' and production_date<$txt_date THEN production_quantity ELSE 0 END) AS prev_input_qnty,
                        sum(CASE WHEN production_type ='5' and production_date<$txt_date THEN production_quantity ELSE 0 END) AS prev_out_qnty
                    from 
                        pro_garments_production_mst 
                    where  
                        po_break_down_id in(".$row[csf("po_id")].") and item_number_id='".$row[csf("item_number_id")]."' and location='".$row[csf("location")]."' and floor_id='".$row[csf("floor_id")]."' and prod_reso_allo='".$row[csf("prod_reso_allo")]."' and sewing_line='".$row[csf("sewing_line")]."' and is_deleted=0 and status_active=1"; 
        
        $dataArray = sql_select($mst_sql);
        
        $fstinput_date=$dataArray[0][csf('1stinput_date')]; 
        $prev_input_qnty=$dataArray[0][csf('prev_input_qnty')]; 
        $prev_out_qnty=$dataArray[0][csf('prev_out_qnty')]; 
        $prev_wip=$prev_input_qnty-$prev_out_qnty; 
        $today_input_qnty=$dataArray[0][csf('today_input_qnty')]; 
        $today_ach_perc=$row[csf('qnty')]/$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd']*100;
        $today_smv=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tsmv'];
        $achv_smv=$row[csf('qnty')]*$item_smv; 
        $today_aff_perc=$achv_smv/$today_smv*100;
        $total_prod=$row[csf('qnty')]+$prev_out_qnty;	
        $wip=$prev_input_qnty+$today_input_qnty-$total_prod;
		
       // $no_of_days=return_field_value("count(id)","lib_capacity_calc_dtls","date_calc between '$fstinput_date' and $txt_date and day_status=1");
		$dataLibArray=sql_select("select b.date_calc from lib_capacity_calc_mst a, lib_capacity_calc_dtls b where a.id=b.mst_id and a.comapny_id='$comapny_id' and b.date_calc between '$fstinput_date' and $txt_date and day_status=1");
		$no_of_days=0; $total_smv_used=0;
		foreach($dataLibArray as $libRow)
		{
			$total_smv_used+=$prod_resource_array[$row[csf('sewing_line')]][$libRow[csf('date_calc')]]['tsmv'];
			$no_of_days++;
		}
		//$total_smv_used=$today_smv*$no_of_days;
        $avg_per_day=$total_prod/$no_of_days;
        $total_smv_achv=$item_smv*$total_prod;
        $avg_aff_perc=$total_smv_achv/$total_smv_used*100;
        
        $dzn_qnty=0; $cm_value=0;
        if($costing_per_arr[$row[csf('job_no')]]==1) $dzn_qnty=12;
        else if($costing_per_arr[$row[csf('job_no')]]==3) $dzn_qnty=12*2;
        else if($costing_per_arr[$row[csf('job_no')]]==4) $dzn_qnty=12*3;
        else if($costing_per_arr[$row[csf('job_no')]]==5) $dzn_qnty=12*4;
        else $dzn_qnty=1;
		
		$dzn_qnty=$dzn_qnty*$row[csf('ratio')];
        $cm_value=($tot_cost_arr[$row[csf('job_no')]]/$dzn_qnty)*$row[csf('qnty')];

		$sewing_line='';
		if($row[csf('prod_reso_allo')]==1)
		{
			$line_number=explode(",",$prod_reso_arr[$row[csf('sewing_line')]]);
			foreach($line_number as $val)
			{
				if($sewing_line=='') $sewing_line=$lineArr[$val]; else $sewing_line.=",".$lineArr[$val];
			}
		}
		else $sewing_line=$lineArr[$row[csf('sewing_line')]];
		
		$html.="<tr bgcolor='$bgcolor' onclick=change_color('tr_$i','$bgcolor') id=tr_$i>";
		$html.='<td width="40">'.$i.'</td>
					<td width="50"><p>'.$sewing_line.'</p></td>
					<td width="70"><p>'.$buyerArr[$row[csf('buyer_name')]].'</p></td>
					<td width="110"><p>'.$po_number.'</p></td>
					<td width="110"><p>'.$row[csf('style_ref_no')].'</p></td>
					<td width="140"><p>'.$garments_item[$row[csf('item_number_id')]].'</p></td>
					<td width="75" align="right">'.$po_quantity.'&nbsp;</td>
					<td width="70" align="right">'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['active_machine'].'&nbsp;</td>
					<td width="60" align="right">'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power'].'&nbsp;</td>
					<td width="60" align="right">'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator'].'&nbsp;</td>
					<td width="60" align="right">'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper'].'&nbsp;</td>
					<td width="120"><p>'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['line_chief'].'&nbsp;</p></td>
					<td width="80" align="center">'.change_date_format($fstinput_date).'&nbsp;</td>
					<td width="75" align="right"><a href="##" onclick="openmypage('.$comapny_id.",'".$row[csf('po_id')]."',".$row[csf('item_number_id')].",".$row[csf('location')].",".$row[csf('floor_id')].",".$row[csf('sewing_line')].",".$txt_date.",'prev_qnty',4".",".$row[csf('prod_reso_allo')].')">'.$prev_input_qnty.'</a>&nbsp;</td>
					<td width="75" align="right"><a href="##" onclick="openmypage('.$comapny_id.",'".$row[csf('po_id')]."',".$row[csf('item_number_id')].",".$row[csf('location')].",".$row[csf('floor_id')].",".$row[csf('sewing_line')].",".$txt_date.",'prev_qnty',5".",".$row[csf('prod_reso_allo')].')">'.$prev_out_qnty.'</a>&nbsp;</td>
					<td width="75" align="right">'.$prev_wip.'&nbsp;</td>
					<td width="75" align="right">'.$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd'].'&nbsp;</td>
					<td width="75" align="right">'.$today_input_qnty.'&nbsp;</td>
					<td width="75" align="right"><a href="##" onclick="openmypage('.$comapny_id.",'".$row[csf('po_id')]."',".$row[csf('item_number_id')].",".$row[csf('location')].",".$row[csf('floor_id')].",".$row[csf('sewing_line')].",".$txt_date.",'today_prod',5".",".$row[csf('prod_reso_allo')].')">'.$row[csf('qnty')].'</a>&nbsp;</td>
					<td width="75" align="right">'.number_format($today_ach_perc,2).'&nbsp;</td>
					<td width="75" align="right">'.$today_smv.'&nbsp;</p></td>
					<td width="70" align="right">'.$item_smv.'&nbsp;</td>
					<td width="100" align="right">'.$achv_smv.'&nbsp;</td>
					<td width="75" align="right">'.number_format($today_aff_perc,2).'&nbsp;</td>
					<td width="110" align="right">'.number_format($cm_value,2,'.','').'&nbsp;</td>
					<td width="90" align="right"><a href="##" onclick="openmypage('.$comapny_id.",'".$row[csf('po_id')]."',".$row[csf('item_number_id')].",".$row[csf('location')].",".$row[csf('floor_id')].",".$row[csf('sewing_line')].",".$txt_date.",'tot_prod',5".",".$row[csf('prod_reso_allo')].')">'.$total_prod.'</a>&nbsp;</td>
					<td width="80" align="right">'.number_format($avg_per_day,2,'.','').'&nbsp;</td>
					<td width="80" align="right">'.$wip.'&nbsp;</td>
					<td width="100" align="right"><a href="##" onclick="openmypage('.$comapny_id.",'".$row[csf('po_id')]."',".$row[csf('item_number_id')].",".$row[csf('location')].",".$row[csf('floor_id')].",".$row[csf('sewing_line')].",".$txt_date.",'tot_smv_used',"."'".$fstinput_date."'".",".$row[csf('prod_reso_allo')].')">'.number_format($total_smv_used,2,'.','').'</a>&nbsp;</td>
					<td width="100" align="right">'.number_format($total_smv_achv,2,'.','').'&nbsp;</td>
					<td align="right">'.number_format($avg_aff_perc,2,'.','').'&nbsp;</td>
				</tr>';
   
        $i++;
        
        $total_order_qnty+=$po_quantity; 
        $total_machine_qnty+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['active_machine']; 
        $tot_worker+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power']; 
        $tot_operator+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator']; 
        $tot_helper+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper']; 
        $tot_prev_input_qnty+=$prev_input_qnty; 
        $tot_prev_out_qnty+=$prev_out_qnty;
        $tot_prev_wip+=$prev_wip;
        $tot_today_target+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd']; 
        $tot_today_input_qnty+=$today_input_qnty; 
        $tot_today_out_qnty+=$row[csf('qnty')]; 
        $tot_today_smv+=$today_smv; 
        $tot_item_smv+=$item_smv; 
        $tot_achv_smv+=$achv_smv; 
        $tot_cm_value+=$cm_value; 
        $grand_tot_prod+=$total_prod; 
        $tot_wip+=$wip; 
        $grand_tot_smv_used+=$total_smv_used; 
        $grand_tot_achv_smv+=$total_smv_achv;
		
        $location_order_qnty+=$po_quantity; 
        $location_machine_qnty+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['active_machine']; 
        $location_worker+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power']; 
        $location_operator+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator']; 
        $location_helper+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper']; 
        $location_prev_input_qnty+=$prev_input_qnty; 
        $location_prev_out_qnty+=$prev_out_qnty;
        $location_prev_wip+=$prev_wip;
        $location_today_target+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd']; 
        $location_today_input_qnty+=$today_input_qnty; 
        $location_today_out_qnty+=$row[csf('qnty')]; 
        $location_today_smv+=$today_smv; 
        $location_item_smv+=$item_smv; 
        $location_achv_smv+=$achv_smv; 
        $location_cm_value+=$cm_value; 
        $location_tot_prod+=$total_prod; 
        $location_wip+=$wip; 
        $location_tot_smv_used+=$total_smv_used; 
        $location_tot_achv_smv+=$total_smv_achv;
        
        $floor_order_qnty+=$po_quantity; 
        $floor_machine_qnty+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['active_machine']; 
        $floor_worker+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power']; 
        $floor_operator+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator']; 
        $floor_helper+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper']; 
        $floor_prev_input_qnty+=$prev_input_qnty; 
        $floor_prev_out_qnty+=$prev_out_qnty;
        $floor_prev_wip+=$prev_wip;
        $floor_today_target+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd']; 
        $floor_today_input_qnty+=$today_input_qnty; 
        $floor_today_out_qnty+=$row[csf('qnty')]; 
        $floor_today_smv+=$today_smv; 
        $floor_item_smv+=$item_smv; 
        $floor_achv_smv+=$achv_smv; 
        $floor_cm_value+=$cm_value; 
        $floor_tot_prod+=$total_prod; 
        $floor_wip+=$wip; 
        $floor_tot_smv_used+=$total_smv_used; 
        $floor_tot_achv_smv+=$total_smv_achv;
		
		$buyer_data_array[$row[csf('buyer_name')]]['toin']+=$today_input_qnty;
		$buyer_data_array[$row[csf('buyer_name')]]['topd']+=$row[csf('qnty')];
		$buyer_data_array[$row[csf('buyer_name')]]['tosmv']+=$today_smv;
		$buyer_data_array[$row[csf('buyer_name')]]['achv_smv']+=$achv_smv;
		$buyer_data_array[$row[csf('buyer_name')]]['tpd']+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd'];
		$buyer_data_array[$row[csf('buyer_name')]]['man_power']+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power'];
		$buyer_data_array[$row[csf('buyer_name')]]['operator']+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator'];
		$buyer_data_array[$row[csf('buyer_name')]]['helper']+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper'];
		$buyer_data_array[$row[csf('buyer_name')]]['cm']+=$cm_value;
		
		if($duplicate_array[$row[csf('prod_reso_allo')]][$row[csf('sewing_line')]]=="")
		{
			$total_actual_machine_qnty+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['active_machine']; 
			$tot_actual_worker+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['man_power']; 
			$tot_actual_operator+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['operator']; 
			$tot_actual_helper+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['helper'];
			$tot_actual_today_target+=$prod_resource_array[$row[csf('sewing_line')]][$pr_date]['tpd']; 
			$tot_actual_today_smv+=$today_smv; 
			
			$duplicate_array[$row[csf('prod_reso_allo')]][$row[csf('sewing_line')]]=$row[csf('sewing_line')];
		}
    }
    
    if(count($result)>0)
    {
		$html.='<tr bgcolor="#CCCCCC">
					<td colspan="6" align="right">Floor Total</td>
					<td align="right">&nbsp;</td>
					<td align="right">'.$floor_machine_qnty.'&nbsp;</td>
					<td align="right">'.$floor_worker.'&nbsp;</td>
					<td align="right">'.$floor_operator.'&nbsp;</td>
					<td align="right">'.$floor_helper.'&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$floor_prev_input_qnty.'&nbsp;</td>
					<td align="right">'.$floor_prev_out_qnty.'&nbsp;</td>
					<td align="right">'.$floor_prev_wip.'&nbsp;</td>
					<td align="right">'.$floor_today_target.'&nbsp;</td>
					<td align="right">'.$floor_today_input_qnty.'&nbsp;</td>
					<td align="right">'.$floor_today_out_qnty.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$floor_today_smv.'&nbsp;</td>
					<td align="right">'.$floor_item_smv.'&nbsp;</td>
					<td align="right">'.$floor_achv_smv.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.number_format($floor_cm_value,2,'.','').'&nbsp;</td>
					<td align="right">'.$floor_tot_prod.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$floor_wip.'&nbsp;</td>
					<td align="right">'.number_format($floor_tot_smv_used,2,'.','').'&nbsp;</td>
					<td align="right">'.number_format($floor_tot_achv_smv,2,'.','').'&nbsp;</td>
					<td>&nbsp;</td>
				</tr>
				<tr bgcolor="#E9F3FF">
					<td colspan="6" align="right">Location Total</td>
					<td align="right">&nbsp;</td>
					<td align="right">'.$location_machine_qnty.'&nbsp;</td>
					<td align="right">'.$location_worker.'&nbsp;</td>
					<td align="right">'.$location_operator.'&nbsp;</td>
					<td align="right">'.$location_helper.'&nbsp;</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$location_prev_input_qnty.'&nbsp;</td>
					<td align="right">'.$location_prev_out_qnty.'&nbsp;</td>
					<td align="right">'.$location_prev_wip.'&nbsp;</td>
					<td align="right">'.$location_today_target.'&nbsp;</td>
					<td align="right">'.$location_today_input_qnty.'&nbsp;</td>
					<td align="right">'.$location_today_out_qnty.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$location_today_smv.'&nbsp;</td>
					<td align="right">'.$location_item_smv.'&nbsp;</td>
					<td align="right">'.$location_achv_smv.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.number_format($location_cm_value,2,'.','').'&nbsp;</td>
					<td align="right">'.$location_tot_prod.'&nbsp;</td>
					<td>&nbsp;</td>
					<td align="right">'.$location_wip.'&nbsp;</td>
					<td align="right">'.number_format($location_tot_smv_used,2,'.','').'&nbsp;</td>
					<td align="right">'.number_format($location_tot_achv_smv,2,'.','').'&nbsp;</td>
					<td>&nbsp;</td>
				</tr>';
    
    }
	ob_start();	
    ?>
	<fieldset style="width:2580px">
        <table width="2570" cellpadding="0" cellspacing="0"> 
            <tr class="form_caption">
                <td colspan="31" align="center"><strong><? echo $report_title; ?></strong></td> 
            </tr>
            <tr class="form_caption">
                <td colspan="31" align="center"><strong><? echo $companyArr[$comapny_id]; ?></strong></td> 
            </tr>
        </table>
        <!--<b>Summary</b>
        <table id="table_header" class="rpt_table" width="1300" cellpadding="0" cellspacing="0" border="1" rules="all">
            <thead>
                <th width="40">SL</th>
                <th width="80">Buyer</th>
                <th width="110">Today Input</th>
                <th width="110">Today Target</th>
                <th width="110">Today Prod.</th>
                <th width="100">Achv. %</th>
                <th width="110">Today SMV</th>
                <th width="110">Achieved SMV</th>
                <th width="100">Eff. %</th>
                <th width="100">Worker Used</th>
                <th width="100">Operator Engaged</th>
                <th width="100">Helper Engaged</th>
                <th>CM Value</th>
            </thead>-->
			<?
			/*$z=1;
            foreach($buyer_data_array as $key=>$val)
            {
				if($z%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				
				$achv_perc=$buyer_data_array[$key]['topd']/$buyer_data_array[$key]['tpd']*100;
				$eff_perc=$buyer_data_array[$key]['achv_smv']/$buyer_data_array[$key]['tosmv']*100;*/
            ?>
             	<!--<tr bgcolor="<?echo $bgcolor;?>" onclick="change_color('trs_<?echo $z; ?>','<?echo $bgcolor;?>')" id="trs_<?echo $z; ?>">
                    <td width="40"><?echo $z; ?></td>
                    <td width="80"><?echo $buyerArr[$key]; ?></td>
                    <td width="110" align="right"><?echo $buyer_data_array[$key]['toin']; ?>&nbsp;</td>
                    <td width="110" align="right"><?echo $buyer_data_array[$key]['tpd']; ?>&nbsp;</td>
                    <td width="110" align="right"><?echo $buyer_data_array[$key]['topd']; ?>&nbsp;</td>
                    <td width="100" align="right"><?echo number_format($achv_perc,2,'.',''); ?>&nbsp;</td>
                    <td width="110" align="right"><?echo $buyer_data_array[$key]['tosmv']; ?>&nbsp;</td>
                    <td width="110" align="right"><?echo $buyer_data_array[$key]['achv_smv']; ?>&nbsp;</td>
                    <td width="100" align="right"><?echo number_format($eff_perc,2,'.',''); ?>&nbsp;</td>
                    <td width="100" align="right"><?echo $buyer_data_array[$key]['man_power']; ?>&nbsp;</td>
                    <td width="100" align="right"><?echo $buyer_data_array[$key]['operator']; ?>&nbsp;</td>
                    <td width="100" align="right"><?echo $buyer_data_array[$key]['helper']; ?>&nbsp;</td>
                    <td align="right"><?echo number_format($buyer_data_array[$key]['cm'],2,'.',''); ?>&nbsp;</th>
                </tr>-->
            <?
			
				/*$summ_toin+=$buyer_data_array[$key]['toin'];
				$summ_tpd+=$buyer_data_array[$key]['tpd'];
				$summ_topd+=$buyer_data_array[$key]['topd'];
				$summ_tosmv+=$buyer_data_array[$key]['tosmv'];
				$summ_achv_smv+=$buyer_data_array[$key]['achv_smv'];
				$summ_man_power+=$buyer_data_array[$key]['man_power'];
				$summ_operator+=$buyer_data_array[$key]['operator'];
				$summ_helper+=$buyer_data_array[$key]['helper'];
				$summ_cm+=$buyer_data_array[$key]['cm'];
				$z++;   
            }
			
			$summ_achv_perc=$summ_topd/$summ_tpd*100;
			$summ_eff_perc=$summ_achv_smv/$summ_tosmv*100;*/
            ?>
           <!-- <tfoot>
                <th colspan="2" align="right">Total</th>
                <th align="right"><?//echo $summ_toin; ?>&nbsp;</th>
                <th align="right"><?//echo $summ_tpd; ?>&nbsp;</th>
                <th align="right"><?//echo $summ_topd; ?>&nbsp;</th>
                <th align="right"><?//echo number_format($summ_achv_perc,2,'.',''); ?>&nbsp;</th>
                <th align="right"><?//echo $summ_tosmv; ?>&nbsp;</th>
                <th align="right"><?//echo $summ_achv_smv; ?>&nbsp;</th>
                <th align="right"><?//echo number_format($summ_eff_perc,2,'.',''); ?>&nbsp;</th>
                <th align="right"><?//echo $summ_man_power; ?>&nbsp;</th>
                <th align="right"><?//echo $summ_operator; ?>&nbsp;</th>
                <th align="right"><?//echo $summ_helper; ?>&nbsp;</th>
                <th align="right"><?//echo number_format($summ_cm,2,'.',''); ?>&nbsp;</th>
            </tfoot>-->
            
			 
			<? // $total_man=return_field_value( "count(emp_code) as emp_code", "hrm_employee", "status_active=1 and is_deleted=0 and designation_id=15","emp_code", integration_params( 2 ));?>
			
			
           <!-- <tfoot>
                <th colspan="9" align="right">Total Manpower (HRM System)</th>
                <th align="right"><?echo $total_man; ?>&nbsp;</th>
                <th align="right"><?echo $total_man; ?>&nbsp;</th>
                <th align="right"><?echo $total_man; ?>&nbsp;</th>
                <th align="right"><?echo number_format($total_man,2,'.',''); ?>&nbsp;</th>
            </tfoot>
        </table>
        <br />-->
        <table id="table_header_1" class="rpt_table" width="2570" cellpadding="0" cellspacing="0" border="1" rules="all">
            <thead>
                <th width="40">SL</th>
                <th width="50">Line No</th>
                <th width="70">Buyer</th>
                <th width="110">Order No</th>
                <th width="110">Style Ref.</th>
                <th width="140">Garments Item</th>
                <th width="75">Order Qnty</th>
                <th width="70">Machine Qnty</th>
                <th width="60">Worker</th>
                <th width="60">Operator</th>
                <th width="60">Helper</th>
                <th width="120">Line Chief</th>
                <th width="80">1st Input Date</th>
                <th width="75">Prev. Input Qnty</th>
                <th width="75">Prev. Prod. Qnty</th>
                <th width="75">Prev. WIP</th>
                <th width="75">Today Target</th>
                <th width="75">Today Input</th>
                <th width="75">Today Prod.</th>
                <th width="75">Today Achv. %</th>
                <th width="75">Today SMV</th>
                <th width="70">Item SMV</th>
                <th width="100">Achieved SMV</th>
                <th width="75">Today Eff. %</th>
                <th width="110">Today CM Value</th>
                <th width="90">Total Prod.</th>
                <th width="80">Avg. Prod./Day</th>
                <th width="80">WIP</th>
                <th width="100">TTL SMV Used</th>
                <th width="100">TTL SMV Achv.</th>
                <th>Avg. Eff. %</th>
            </thead>
        </table>
        <div style="width:2570px; max-height:400px; overflow-y:scroll" id="scroll_body">
            <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body">
            	<? echo $html; ?>
                <tfoot>
                	<!--<tr>
                        <th colspan="6" align="right">Grand Total</th>
                        <th align="right"><?//echo $total_order_qnty; ?>&nbsp;</th>
                        <th align="right"><?echo $total_machine_qnty; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_worker; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_operator; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_helper; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><?echo $tot_prev_input_qnty; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_prev_out_qnty; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_prev_wip; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_today_target; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_today_input_qnty; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_today_out_qnty; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><?echo $tot_today_smv; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_item_smv; ?>&nbsp;</th>
                        <th align="right"><?echo $tot_achv_smv; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><?echo number_format($tot_cm_value,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><?echo $grand_tot_prod; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><?echo $tot_wip; ?>&nbsp;</th>
                        <th align="right"><?echo number_format($grand_tot_smv_used,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><?echo number_format($grand_tot_achv_smv,2,'.',''); ?>&nbsp;</th>
                        <th>&nbsp;</th>
                    </tr>-->
                    <tr>
                        <th colspan="6" align="right">Actual Total</th>
                        <th align="right"><? //echo $total_order_qnty; ?>&nbsp;</th>
                        <th align="right"><? echo $total_actual_machine_qnty; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_actual_worker; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_actual_operator; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_actual_helper; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><? echo $tot_prev_input_qnty; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_prev_out_qnty; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_prev_wip; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_actual_today_target; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_today_input_qnty; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_today_out_qnty; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><? echo $tot_actual_today_smv; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_item_smv; ?>&nbsp;</th>
                        <th align="right"><? echo $tot_achv_smv; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><? echo number_format($tot_cm_value,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><? echo $grand_tot_prod; ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th align="right"><? echo $tot_wip; ?>&nbsp;</th>
                        <th align="right"><? echo number_format($grand_tot_smv_used,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><? echo number_format($grand_tot_achv_smv,2,'.',''); ?>&nbsp;</th>
                        <th>&nbsp;</th>
                    </tr>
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

if($action=="prev_qnty")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	if($prod_type==4) $caption="Input"; else $caption="Production";
	
?>
<script>

	function print_window()
	{
		document.getElementById('scroll_body').style.overflow="auto";
		document.getElementById('scroll_body').style.maxHeight="none";
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
		document.getElementById('scroll_body').style.overflowY="scroll";
		document.getElementById('scroll_body').style.maxHeight="230px";
	}	
	
</script>	
	<div style="width:455px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>
	<fieldset style="width:440px; margin-left:17px">
		<div id="report_container">
			<table border="1" class="rpt_table" rules="all" width="420" cellpadding="0" cellspacing="0">
				<thead>
                	<th width="50">SL</th>
                    <th width="120"><? echo $caption; ?> Date</th>
                    <th><? echo $caption; ?> Qnty</th>
				</thead>
             </table>
             <div style="width:437px; max-height:320px; overflow-y:scroll" id="scroll_body">
                 <table border="1" class="rpt_table" rules="all" width="420" cellpadding="0" cellspacing="0">
                    <? 
                    $i=1; $total_qnty=0;
                    $sql="SELECT production_date, sum(production_quantity) AS qnty from pro_garments_production_mst 
                    where po_break_down_id in(".$po_id.") and item_number_id='".$item_id."' and location='".$location."' and floor_id='".$floor_id."' and sewing_line='".$sewing_line."' and prod_reso_allo='".$prod_reso_allo."' and production_type='$prod_type' and production_date<'$prod_date' and is_deleted=0 and status_active=1 group by production_date";
                    $result=sql_select($sql);
                    $result=sql_select($sql);
        			foreach($result as $row)
                    {
                        if ($i%2==0)  
                            $bgcolor="#E9F3FF";
                        else
                            $bgcolor="#FFFFFF";	
                    
                        $total_qnty+=$row[csf('qnty')];
                    ?>
                        <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                            <td width="50"><? echo $i; ?></td>
                            <td width="120" align="center"><? echo change_date_format($row[csf('production_date')]); ?></td>
                            <td align="right"><? echo $row[csf('qnty')]; ?>&nbsp;</td>
                        </tr>
                    <?
                    $i++;
                    }
                    ?>
                    <tfoot>
                        <th colspan="2" align="right">Total</th>
                        <th align="right"><? echo $total_qnty; ?>&nbsp;</th>
                    </tfoot>
                </table>
            </div>	
        </div>
	</fieldset>   
<?
exit();
}

if($action=="tot_prod")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);

?>
<script>

	function print_window()
	{
		document.getElementById('scroll_body').style.overflow="auto";
		document.getElementById('scroll_body').style.maxHeight="none";
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
		document.getElementById('scroll_body').style.overflowY="scroll";
		document.getElementById('scroll_body').style.maxHeight="230px";
	}	
	
</script>	
	<div style="width:455px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>
	<fieldset style="width:340px; margin-left:70px">
		<div id="report_container">
			<table border="1" class="rpt_table" rules="all" width="320" cellpadding="0" cellspacing="0">
				<thead>
                	<th width="50">SL</th>
                    <th width="120">Production Date</th>
                    <th>Production Qnty</th>
				</thead>
             </table>
             <div style="width:337px; max-height:270px; overflow-y:scroll" id="scroll_body">
                 <table border="1" class="rpt_table" rules="all" width="320" cellpadding="0" cellspacing="0">
                    <?
                    $i=1; $total_qnty=0;
                    $sql="SELECT production_date, sum(production_quantity) AS qnty from pro_garments_production_mst 
                    where po_break_down_id in (".$po_id.") and item_number_id='".$item_id."' and location='".$location."' and floor_id='".$floor_id."' and sewing_line='".$sewing_line."' and prod_reso_allo='".$prod_reso_allo."' and production_type='$prod_type' and production_date<='$prod_date' and is_deleted=0 and status_active=1 group by production_date";
                    $result=sql_select($sql);
        			foreach($result as $row)
                    {
                        if ($i%2==0)  
                            $bgcolor="#E9F3FF";
                        else
                            $bgcolor="#FFFFFF";	
                    
                        $total_qnty+=$row[csf('qnty')];
                    ?>
                        <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                            <td width="50"><? echo $i; ?></td>
                            <td width="120" align="center"><? echo change_date_format($row[csf('production_date')]); ?></td>
                            <td align="right"><? echo $row[csf('qnty')]; ?>&nbsp;</td>
                        </tr>
                    <?
                    $i++;
                    }
                    ?>
                    <tfoot>
                        <th colspan="2" align="right">Total</th>
                        <th align="right"><? echo $total_qnty; ?>&nbsp;</th>
                    </tfoot>
                </table>
            </div>	
        </div>
	</fieldset>   
<?
exit();
}

if($action=="today_prod")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);

?>
<script>

	function print_window()
	{
		document.getElementById('scroll_body').style.overflow="auto";
		document.getElementById('scroll_body').style.maxHeight="none";
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
		document.getElementById('scroll_body').style.overflowY="scroll";
		document.getElementById('scroll_body').style.maxHeight="230px";
	}	
	
</script>	
	<div style="width:840px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>
	<fieldset style="width:830px; margin-left:5px">
		<div id="report_container">
			<table border="1" class="rpt_table" rules="all" width="830" cellpadding="0" cellspacing="0">
				<thead>
                	<th width="30">SL</th>
                    <th width="60">Before 9AM</th>
                    <th width="70">9AM</th>
                    <th width="70">10AM</th>
                    <th width="70">11AM</th>
                    <th width="70">12pm</th>
                    <th width="70">1PM</th>
                    <th width="70">3PM</th>
                    <th width="70">4PM</th>
                    <th width="70">5PM</th>
                    <th width="70">After 5PM</th>
                    <th>Total</th>
				</thead>
             </table>
             <div style="width:830px; max-height:270px; overflow-y:scroll" id="scroll_body">
                 <table border="1" class="rpt_table" rules="all" width="100%" cellpadding="0" cellspacing="0">
                    <?
                    $i=1; $total_qnty=0;
                    $sql="SELECT production_date, 
						sum(case when production_hour between 1 and 8 then production_quantity else 0 end ) AS 'before9am',
						sum(case when production_hour=9 then production_quantity else 0 end ) AS '9am',
						sum(case when production_hour=10 then production_quantity else 0 end ) AS '10am',
						sum(case when production_hour=11 then production_quantity else 0 end ) AS '11am',
						sum(case when production_hour=12 then production_quantity else 0 end ) AS '12pm',
						sum(case when production_hour=13 then production_quantity else 0 end ) AS '1pm',
						sum(case when production_hour in(14,15) then production_quantity else 0 end ) AS '3pm',
						sum(case when production_hour=16 then production_quantity else 0 end ) AS '4pm',
						sum(case when production_hour=17 then production_quantity else 0 end ) AS '5pm',
						sum(case when production_hour between 18 and 24 then production_quantity else 0 end ) AS 'after5pm'
					 from pro_garments_production_mst 
                    where po_break_down_id in(".$po_id.") and item_number_id='".$item_id."' and location='".$location."' and floor_id='".$floor_id."' and sewing_line='".$sewing_line."' and prod_reso_allo='".$prod_reso_allo."' and production_type='$prod_type' and production_date='$prod_date' and is_deleted=0 and status_active=1";
                    $result=sql_select($sql);
        			foreach($result as $row)
                    {
                        if ($i%2==0)  
                            $bgcolor="#E9F3FF";
                        else
                            $bgcolor="#FFFFFF";	
                    
                        $total_qnty+=$row[csf('before9am')]+$row[csf('9am')]+$row[csf('10am')]+$row[csf('11am')]+$row[csf('12pm')]+$row[csf('1pm')]+$row[csf('3pm')]+$row[csf('4pm')]+$row[csf('5pm')]+$row[csf('after5pm')];
                    ?>
                        <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                            <td width="30"><? echo $i; ?></td>
                            <td width="60" align="right"><? echo $row[csf('before9am')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('9am')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('10am')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('11am')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('12pm')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('1pm')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('3pm')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('4pm')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('5pm')]; ?>&nbsp;</td>
                            <td width="70" align="right"><? echo $row[csf('after5pm')]; ?>&nbsp;</td>
                            <td align="right"><? echo $total_qnty; ?>&nbsp;</td>
                        </tr>
                    <?
                    $i++;
                    }
                    ?>
                </table>
            </div>	
        </div>
	</fieldset>   
<?
exit();
}

if($action=="tot_smv_used")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	$fstinput_date=$prod_type;
	
	$prod_resource_array=array();
	$dataArray=sql_select("select b.pr_date, b.man_power, b.working_hour from prod_resource_mst a, prod_resource_dtls b where a.id=b.mst_id and a.company_id=$company_id and a.id='$sewing_line'");

	foreach($dataArray as $row)
	{
		$prod_resource_array[$row[csf('pr_date')]]['smv']=$row[csf('man_power')]*$row[csf('working_hour')]*60;
		$prod_resource_array[$row[csf('pr_date')]]['mp']=$row[csf('man_power')];
		$prod_resource_array[$row[csf('pr_date')]]['wh']=$row[csf('working_hour')];
	}
?>
<script>

	function print_window()
	{
		document.getElementById('scroll_body').style.overflow="auto";
		document.getElementById('scroll_body').style.maxHeight="none";
		
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
	
		d.close();
		document.getElementById('scroll_body').style.overflowY="scroll";
		document.getElementById('scroll_body').style.maxHeight="230px";
	}	
	
</script>	
	<div style="width:455px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>
	<fieldset style="width:450px; margin-left:17px">
		<div id="report_container">
			<table border="1" class="rpt_table" rules="all" width="440" cellpadding="0" cellspacing="0">
				<thead>
                	<th width="40">SL</th>
                    <th width="90">Production Date</th>
                    <th width="90">Manpower</th>
                    <th width="100">Working Hour</th>
                    <th>SMV</th>
				</thead>
             </table>
             <div style="width:457px; max-height:280px; overflow-y:scroll" id="scroll_body">
                 <table border="1" class="rpt_table" rules="all" width="440" cellpadding="0" cellspacing="0">
                    <?
                    $i=1; $total_smv_used=0;
                    $sql="select b.date_calc from lib_capacity_calc_mst a, lib_capacity_calc_dtls b where a.id=b.mst_id and a.comapny_id='$company_id' and  b.date_calc between '$fstinput_date' and '$prod_date' and day_status=1";
                    $result=sql_select($sql);
        			foreach($result as $row)
                    {
                        if ($i%2==0)  
                            $bgcolor="#E9F3FF";
                        else
                            $bgcolor="#FFFFFF";	
                    	
						$day_smv=$prod_resource_array[$row[csf('date_calc')]]['smv'];
                        $total_smv_used+=$day_smv;
                    ?>
                        <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                            <td width="40"><? echo $i; ?></td>
                            <td width="90" align="center"><? echo change_date_format($row[csf('date_calc')]); ?></td>
                            <td width="90" align="center"><? echo $prod_resource_array[$row[csf('date_calc')]]['mp']; ?>&nbsp;</td>
                            <td width="100" align="center"><? echo $prod_resource_array[$row[csf('date_calc')]]['wh']; ?>&nbsp;</td>
                            <td align="right"><? echo number_format($day_smv,2); ?>&nbsp;</td>
                        </tr>
                    <?
                    $i++;
                    }
                    ?>
                    <tfoot>
                        <th colspan="4" align="right">Total</th>
                        <th align="right"><? echo number_format($total_smv_used,2); ?>&nbsp;</th>
                    </tfoot>
                </table>
            </div>	
        </div>
	</fieldset>     
<?
exit();
}
