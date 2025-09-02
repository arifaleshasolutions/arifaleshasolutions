<?
/*-------------------------------------------- Comments----------------
Version                  :   V2
Purpose			         : 	This form will create  Capacity & order Booking Status Report
Functionality	         :	
JS Functions	         :
Created by		         :	Monzu 
Creation date 	         : 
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
Comments		         :  Oracle Compatible Version
-----------------------------------------------------------------------*/
session_start();
include('../../../../includes/common.php');

extract($_REQUEST);
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$date=date('Y-m-d');
$buyer_short_name_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
$buyer_full_name_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');

$company_short_name_arr=return_library_array( "select id,company_short_name from lib_company",'id','company_short_name');
$company_team_name_arr=return_library_array( "select id,team_name from lib_marketing_team",'id','team_name');
$company_team_member_name_arr=return_library_array( "select id,team_member_name from  lib_mkt_team_member_info",'id','team_member_name');
$imge_arr=return_library_array( "select master_tble_id,image_location from common_photo_library where file_type=1",'master_tble_id','image_location');
$commission_for_shipment_schedule_arr=return_library_array( "select job_no,commission from  wo_pre_cost_dtls",'job_no','commission');

$costing_per_arr=return_library_array( "select job_no,costing_per from  wo_pre_cost_mst",'job_no','costing_per');
$company_arr=return_library_array( "select id, company_name from  lib_company",'id','company_name');
$country_name_arr=return_library_array( "select id, country_name from lib_country",'id','country_name');


if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 172, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );   	 
} 

if ($action=="load_drop_down_team_member")
{
	echo create_drop_down( "cbo_team_member", 172, "select id,team_member_name 	 from lib_mkt_team_member_info  where team_id='$data' and status_active=1 and is_deleted=0 order by team_member_name","id,team_member_name", 1, "-Select Team Member-", $selected, "" );   	 
}

if ($action=="cbo_factory_merchant")
{
	echo create_drop_down( "cbo_factory_merchant", 172, "select id,team_member_name from lib_mkt_team_member_info where team_id='$data' and status_active =1 and is_deleted=0 order by team_member_name","id,team_member_name", 1, "-- Select --", $selected, "" );
}

if($type=="report_generate")
{
	$data=explode("_",$data);
	if($data[0]==0) $company_name="%%"; else $company_name=$data[0];
	if($data[1]==0) $buyer_name="%%"; else $buyer_name=$data[1];
	if(trim($data[2])!="") $start_date=$data[2];
	if(trim($data[3])!="") $end_date=$data[3];
	if(trim($data[4])=="0") $team_leader="%%"; else $team_leader="$data[4]";
	if(trim($data[5])=="0") $dealing_marchant="%%"; else $dealing_marchant="$data[5]";
	if(trim($data[11])=="0") $factory_marchant="%%"; else $factory_marchant="$data[11]";
	if($db_type==0)
	{
	$start_date=change_date_format($start_date,'yyyy-mm-dd','-');
	$end_date=change_date_format($end_date,'yyyy-mm-dd','-');
    }
	if($db_type==2)
	{
	$start_date=change_date_format($start_date,'yyyy-mm-dd','-',1);
	$end_date=change_date_format($end_date,'yyyy-mm-dd','-',1);
    }
	$cbo_category_by=$data[6];
	$zero_value=$data[7];
	$cbo_capacity_source=$data[8];
	$cbo_year=$data[9];
	if(trim($data[10])!="") $style_ref_cond="%".trim($data[10])."%"; else $style_ref_cond="%%";
	
	$cbo_year=str_replace("'","",$cbo_year);
	if($db_type==0)
	{
		if(trim($cbo_year)!=0) $year_cond_2=" and YEAR(a.insert_date)=$cbo_year"; else $year_cond="";
	}
	else if($db_type==2)
	{
		$year_field_con=" and to_char(a.insert_date,'YYYY')";
		if(trim($cbo_year)!=0) $year_cond_2=" $year_field_con=$cbo_year"; else $year_cond="";
	}
	
	if($cbo_category_by==1)
	{
		if ($start_date!="" && $end_date!="")
		{
			$date_cond="and c.country_ship_date between '$start_date' and  '$end_date'";
			$date_cond_target_basic="and b.date between '$start_date' and  '$end_date'";
		}
		else	
		{
			$date_cond="";
			$date_cond_target_basic="";
		}
	}
	else
	{
		if ($start_date!="" && $end_date!="")
		{
			$date_cond=" and b.pub_shipment_date between '$start_date' and  '$end_date'";
			$date_cond_target_basic="and b.date between '$start_date' and  '$end_date'";
		}
		else	
		{
			$date_cond="";
			$date_cond_target_basic="";
		}
	}
	
	if($cbo_capacity_source==1)
	{
		$capacity_source_cond="and c.capacity_source=1";
	}
	else if($cbo_capacity_source==3)
	{
		$capacity_source_cond="and c.capacity_source=3";
	}
	else
	{
		$capacity_source_cond="";
	}
	
	if ($start_date!="" && $end_date!="")
	{
		$year="";
		$sy = date('Y',strtotime($start_date));
		$ey = date('Y',strtotime($end_date));
		$dif_y=$ey-$sy;
		for($i=1; $i<$dif_y; $i++)
		{
		 $year.= $sy+$i.","; 
		}
		$tot_year= $sy;
		if($year !="")
		{
			$tot_year.=",".$year;
		}
		if($ey!=$sy)
		{
			if($year=="")
			{
			$tot_year.=",".$ey;
			}
			else
			{
			$tot_year.=$ey;	
			}
		}
		$year_cond="and a.year_id in($tot_year)";
	}
    $target_basic_qnty=array();
	$total_target_basic_qnty=0;
    $sm = date('m',strtotime($start_date));
	$em = date('m',strtotime($end_date));
	
	if($db_type==0)
	{
    $sql_con="SELECT  a.company_id,b.buyer_id,b.allocation_percentage";
	}
	
	if($db_type==2)
	{
    $sql_con="SELECT  b.buyer_id";
	}
	
	for($i=1;$i<=12;$i++)
	{
		 $sql_con .= ",SUM(CASE WHEN d.month_id =".$i. " THEN (d.capacity_month_pcs)   END) AS capa$i ,SUM(CASE WHEN d.month_id =".$i. " THEN (d.capacity_month_pcs* b.allocation_percentage)/100   END) AS sum$i";
	}
	$sql_con .= " FROM lib_capacity_allocation_mst a,lib_capacity_allocation_dtls b, lib_capacity_calc_mst c,  lib_capacity_year_dtls d
	WHERE 
	a.id=b.mst_id AND 
	a.year_id=c.year AND 
	a.month_id=d.month_id  AND 
	c.id=d.mst_id AND 
	a.company_id=$company_name   AND 
	c.comapny_id=$company_name AND
	a.year_id=$sy and 
	d.month_id between $sm and $em 
	$capacity_source_cond  and 
	a.status_active=1 and 
	a.is_deleted=0 and 
	b.status_active=1 and 
	b.is_deleted=0 and 
	c.status_active=1 and 
	c.is_deleted=0  
	GROUP BY b.buyer_id";
	
	//echo $sql_con;die;
	
	
	$sql_data=sql_select($sql_con);
	foreach( $sql_data as $row)
		{
			$total_sum1 = $total_sum1+$row[csf("sum1")];
			$total_sum2 = $total_sum2+$row[csf("sum2")];
			$total_sum3 = $total_sum3+$row[csf("sum3")];
			$total_sum4 = $total_sum4+$row[csf("sum4")];
			$total_sum5 = $total_sum5+$row[csf("sum5")];
			$total_sum6 = $total_sum6+$row[csf("sum6")];
			$total_sum7 = $total_sum7+$row[csf("sum7")];
			$total_sum8 = $total_sum8+$row[csf("sum8")];
			$total_sum9 = $total_sum9+$row[csf("sum9")];
			$total_sum10 = $total_sum10+$row[csf("sum10")];
			$total_sum11 = $total_sum11+$row[csf("sum11")];
			$total_sum12 = $total_sum12+$row[csf("sum12")];
			$total_cap=$row[csf("sum1")]+$row[csf("sum2")]+$row[csf("sum3")]+$row[csf("sum4")]+$row[csf("sum5")]+$row[csf("sum6")]+$row[csf("sum7")]+$row[csf("sum8")]+$row[csf("sum9")]+$row[csf("sum10")]+$row[csf("sum11")]+$row[csf("sum12")];
			$target_basic_qnty[$row[csf("buyer_id")]]=$total_cap;
			$total_target_basic_qnty+=$total_cap;
		}
  $asking_avg_rate_arr=return_library_array( "select company_id, asking_avg_rate from lib_standard_cm_entry",'company_id','asking_avg_rate');
  $basic_smv_arr=return_library_array( "select comapny_id, basic_smv from lib_capacity_calc_mst where year=$sy",'comapny_id','basic_smv');
  $job_smv_arr=return_library_array( "select job_no, set_smv from wo_po_details_master",'job_no','set_smv');
  $buy_sew_effi_percent_arr=return_library_array( "select id, sewing_effi_plaing_per from lib_buyer",'id','sewing_effi_plaing_per');
  
 
$sql_data=sql_select("select a.company_id,a.location_id,a.year_id,a.month_id, b.buyer_id,b.allocation_percentage from lib_capacity_allocation_mst a, lib_capacity_allocation_dtls b where a.id=b.mst_id and a.company_id like '$company_name' and b.buyer_id like '$buyer_name'  $year_cond and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
$company_buyer_array=array();
foreach ($sql_data as $row)
{
	$company_buyer_array[$row[csf("company_id")]][$row[csf("buyer_id")]]= array("order_qty_pcs"=>0,"order_value"=>0,"ex_factory"=>0,"smv"=>0);
	$company_buyer_array_confirm[$row[csf("company_id")]][$row[csf("buyer_id")]]= array("order_qty_pcs"=>0,"order_value"=>0,"ex_factory"=>0);
	$company_buyer_array_projected[$row[csf("company_id")]][$row[csf("buyer_id")]]= array("order_qty_pcs"=>0,"order_value"=>0,"ex_factory"=>0);
}
$po_total_price_tot=0;
$quantity_tot=0;
$exfactory_tot=0;


$po_total_price_tot_c=0;
$quantity_tot_c=0;

$po_total_price_tot_p=0;
$quantity_tot_p=0;

$booked_basic_qnty_tot_c=0;
$booked_basic_qnty_tot_p=0;
/*$data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(c.order_quantity/a.total_set_qnty) as po_quantity, sum(c.order_quantity) as po_quantity_pcs, b.pub_shipment_date, b.po_received_date, DATEDIFF(c.country_ship_date, '$date') date_diff_1, DATEDIFF(c.country_ship_date, '$date') date_diff_2, b.unit_price, sum(c.order_total) as po_total_price, b.details_remarks, b.shiping_status,c.country_ship_date,c.country_id, sum(d.ex_factory_qnty) as ex_factory_qnty, MAX(d.ex_factory_date) as ex_factory_date, DATEDIFF(c.country_ship_date, MAX(d.ex_factory_date)) date_diff_3, DATEDIFF(c.country_ship_date,MAX(d.ex_factory_date)) date_diff_4, b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c LEFT JOIN pro_ex_factory_mst d on c.po_break_down_id = d.po_break_down_id and c.country_id=d.country_id and d.status_active=1 and d.is_deleted=0 where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id   and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by b.id,c.country_id order by c.country_ship_date,a.job_no_prefix_num,b.id");*/
$exfactory_data_array=array();
if($cbo_category_by==1)
{
	$exfactory_data=sql_select("select po_break_down_id,country_id,sum(ex_factory_qnty) as ex_factory_qnty, MAX(ex_factory_date) as ex_factory_date from pro_ex_factory_mst  where status_active=1 and is_deleted=0 group by po_break_down_id,country_id");
	foreach($exfactory_data as $exfatory_row)
	{
		$exfactory_data_array[$exfatory_row[csf('po_break_down_id')]][$exfatory_row[csf('country_id')]][ex_factory_qnty]=$exfatory_row[csf('ex_factory_qnty')];
		$exfactory_data_array[$exfatory_row[csf('po_break_down_id')]][$exfatory_row[csf('country_id')]][ex_factory_date]=$exfatory_row[csf('ex_factory_date')];
	}
}
else
{
	$exfactory_data=sql_select("select po_break_down_id,sum(ex_factory_qnty) as ex_factory_qnty, MAX(ex_factory_date) as ex_factory_date from pro_ex_factory_mst  where status_active=1 and is_deleted=0 group by po_break_down_id");
	foreach($exfactory_data as $exfatory_row)
	{
		$exfactory_data_array[$exfatory_row[csf('po_break_down_id')]][ex_factory_qnty]=$exfatory_row[csf('ex_factory_qnty')];
		$exfactory_data_array[$exfatory_row[csf('po_break_down_id')]][ex_factory_date]=$exfatory_row[csf('ex_factory_date')];
	}
}
if($db_type==0)
{
	if($cbo_category_by==1)
	{
$data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(c.order_quantity/a.total_set_qnty) as po_quantity, sum(c.order_quantity) as po_quantity_pcs, b.pub_shipment_date, b.po_received_date, DATEDIFF(c.country_ship_date, '$date') date_diff_1, DATEDIFF(c.country_ship_date, '$date') date_diff_2, b.unit_price, sum(b.po_total_price) as po_total_price, b.details_remarks, b.grouping,b.file_no,c.shiping_status,c.country_remarks,c.country_ship_date,c.country_id,  b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id   and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.style_ref_no like '$style_ref_cond' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' and a.factory_marchant like  '$factory_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.pub_shipment_date,b.po_received_date,b.unit_price,b.details_remarks,b.grouping,b.file_no,b.t_year, b.t_month,c.country_id,c.country_remarks,c.country_ship_date,c.shiping_status order by c.country_ship_date,a.job_no_prefix_num,b.id");
	}
	else
	{
	 $data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(b.po_quantity/a.total_set_qnty) as po_quantity, sum(b.po_quantity) as po_quantity_pcs,b.shiping_status, b.pub_shipment_date, b.po_received_date, DATEDIFF(b.pub_shipment_date, '$date') date_diff_1, DATEDIFF(b.pub_shipment_date, '$date') date_diff_2, b.unit_price, b.po_total_price as order_total, b.details_remarks, b.grouping,b.file_no, b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.style_ref_no like '$style_ref_cond' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' and a.factory_marchant like  '$factory_marchant' $date_cond and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.pub_shipment_date,b.po_received_date,b.unit_price,b.po_total_price,b.details_remarks,b.grouping,b.file_no,b.t_year, b.t_month order by a.job_no_prefix_num,b.id order by b.pub_shipment_date,a.job_no_prefix_num,b.id");
	}


/*$data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(c.order_quantity/a.total_set_qnty) as po_quantity, sum(c.order_quantity) as po_quantity_pcs, b.pub_shipment_date, b.po_received_date, DATEDIFF(c.country_ship_date, '$date') date_diff_1, DATEDIFF(c.country_ship_date, '$date') date_diff_2, b.unit_price, sum(c.order_total) as po_total_price, b.details_remarks, c.shiping_status,c.country_ship_date,c.country_id,  b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id   and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.pub_shipment_date,b.po_received_date,b.unit_price,b.details_remarks,b.t_year, b.t_month,c.country_id,c.country_ship_date,c.shiping_status order by c.country_ship_date,a.job_no_prefix_num,b.id");*/
}
if($db_type==2)
{
	$date=date('d-m-Y');
if($cbo_category_by==1)
	{
	$data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(c.order_quantity/a.total_set_qnty) as po_quantity, sum(c.order_quantity) as po_quantity_pcs,sum(c.order_total) as order_total,  b.pub_shipment_date, b.po_received_date, (c.country_ship_date - to_date('$date','dd-mm-yyyy')) date_diff_1, (c.country_ship_date - to_date('$date','dd-mm-yyyy')) date_diff_2, b.unit_price, b.po_total_price, b.details_remarks,b.grouping,b.file_no, c.shiping_status,c.country_remarks,c.country_ship_date,c.country_id,  b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id   and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.style_ref_no like '$style_ref_cond' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' and a.factory_marchant like  '$factory_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0   group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.pub_shipment_date,b.po_received_date,b.unit_price,b.po_total_price,b.details_remarks,b.grouping,b.file_no,b.t_year, b.t_month,c.country_id,c.country_remarks,c.country_ship_date,c.shiping_status order by c.country_ship_date,a.job_no_prefix_num,b.id");
	}
	else
	{
		//echo "select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(b.po_quantity) as po_quantity, sum(b.po_quantity*a.total_set_qnty) as po_quantity_pcs,b.shiping_status, b.pub_shipment_date, b.po_received_date, (b.pub_shipment_date - to_date('$date','dd-mm-yyyy')) date_diff_1, (b.pub_shipment_date - to_date('$date','dd-mm-yyyy')) date_diff_2, b.unit_price, b.po_total_price as order_total, b.details_remarks,b.grouping,b.file_no, b.shiping_status as shiping_status2,b.details_remarks as country_remarks, b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1  and b.is_deleted=0 group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.shiping_status,b.pub_shipment_date,b.po_received_date,b.unit_price,b.po_total_price,b.details_remarks,b.grouping,b.file_no,b.t_year, b.t_month order by b.pub_shipment_date, b.id";
	$data_array=sql_select("select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code, b.id, b.is_confirmed, b.po_number, sum(b.po_quantity) as po_quantity, sum(b.po_quantity*a.total_set_qnty) as po_quantity_pcs,b.shiping_status, b.pub_shipment_date, b.po_received_date, (b.pub_shipment_date - to_date('$date','dd-mm-yyyy')) date_diff_1, (b.pub_shipment_date - to_date('$date','dd-mm-yyyy')) date_diff_2, b.unit_price, b.po_total_price as order_total, b.details_remarks,b.grouping,b.file_no, b.shiping_status as shiping_status2, b.t_year, b.t_month  from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name like '$company_name' and a.buyer_name like '$buyer_name' and a.style_ref_no like '$style_ref_cond' and a.team_leader like '$team_leader'  and a.dealing_marchant like '$dealing_marchant' and a.factory_marchant like  '$factory_marchant' $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1  and b.is_deleted=0 group by a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, a.agent_name, a.style_ref_no, a.style_description, a.job_quantity, a.product_category, a.job_no, a.location_name, a.gmts_item_id, a.total_set_qnty, a.order_uom, a.team_leader, a.dealing_marchant,a.factory_marchant,a.product_code,b.id,b.is_confirmed,b.po_number,b.shiping_status,b.pub_shipment_date,b.po_received_date,b.unit_price,b.po_total_price,b.details_remarks,b.grouping,b.file_no,b.t_year, b.t_month order by b.pub_shipment_date,a.job_no_prefix_num,b.id");
	//$data_array=sql_select($sql); //a.job_no_prefix_num,b.id 
	}
}
foreach ($data_array as $row)
{
 $y = date('Y',strtotime($row[csf("pub_shipment_date")]));
 $po_total_price_tot+=$row[csf("order_total")];
 $quantity_tot+=$row[csf("po_quantity_pcs")];
 //$exfactory_tot+=$row[csf("ex_factory_qnty")];
 $exfactory_tot+=$exfactory_data_array[$row[csf("id")]][$row[csf("country_id")]][ex_factory_qnty];
 $company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][order_qty_pcs]+=$row[csf("po_quantity_pcs")];
 $company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][order_value]+=$row[csf("order_total")];
 //$company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$row[csf("ex_factory_qnty")];
 if($cbo_category_by==1)
 {
	  $company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][$row[csf("country_id")]][ex_factory_qnty];

 }
 else
 {
	 $company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][ex_factory_qnty];
 
 }
 $company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][smv]+=($job_smv_arr[$row[csf("job_no")]])*$row[csf('po_quantity')];
 if($precost_smv_arr[$row[csf("job_no")]] !="" || $job_smv_arr[$row[csf("job_no")]] !=0)
 {
	$booked_basic_qnty=($row[csf("po_quantity")]*($job_smv_arr[$row[csf("job_no")]]))/$basic_smv_arr[$row[csf("company_name")]];
	$company_buyer_array[$row[csf("company_name")]][$row[csf("buyer_name")]][booked_basic_qnty]+=$booked_basic_qnty;
	$booked_basic_qnty_tot+=$booked_basic_qnty;
 }

if($row[csf("is_confirmed")]==1)
{
$po_total_price_tot_c+=$row[csf("order_total")];
$quantity_tot_c+=$row[csf("po_quantity_pcs")];
$company_buyer_array_confirm[$row[csf("company_name")]][$row[csf("buyer_name")]][order_qty_pcs]+=$row[csf("po_quantity_pcs")];
$company_buyer_array_confirm[$row[csf("company_name")]][$row[csf("buyer_name")]][order_value]+=$row[csf("order_total")];
if($cbo_category_by==1)
 {
	 $company_buyer_array_confirm[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][$row[csf("country_id")]][ex_factory_qnty];
 }
 else
 {
	$company_buyer_array_confirm[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][ex_factory_qnty];
 
 }
if($precost_smv_arr[$row[csf("job_no")]] !="" || $job_smv_arr[$row[csf("job_no")]] !=0)
 {
	$booked_basic_qnty_c=($row[csf("po_quantity")]*($job_smv_arr[$row[csf("job_no")]]))/$basic_smv_arr[$row[csf("company_name")]];
	$company_buyer_array_confirm[$row[csf("company_name")]][$row[csf("buyer_name")]][booked_basic_qnty]+=$booked_basic_qnty_c;
	$booked_basic_qnty_tot_c+=$booked_basic_qnty_c;
 }
}

if($row[csf("is_confirmed")]==2)
{
$po_total_price_tot_p+=$row[csf("order_total")];
$quantity_tot_p+=$row[csf("po_quantity_pcs")];
$company_buyer_array_projected[$row[csf("company_name")]][$row[csf("buyer_name")]][order_qty_pcs]+=$row[csf("po_quantity_pcs")];
$company_buyer_array_projected[$row[csf("company_name")]][$row[csf("buyer_name")]][order_value]+=$row[csf("order_total")];
if($cbo_category_by==1)
 {
	$company_buyer_array_projected[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][$row[csf("country_id")]][ex_factory_qnty];
 }
 else
 {
	$company_buyer_array_projected[$row[csf("company_name")]][$row[csf("buyer_name")]][ex_factory]+=$exfactory_data_array[$row[csf("id")]][ex_factory_qnty];
 }
if($precost_smv_arr[$row[csf("job_no")]] !="" || $job_smv_arr[$row[csf("job_no")]] !=0)
 {
	$booked_basic_qnty_p=($row[csf("po_quantity")]*($job_smv_arr[$row[csf("job_no")]]))/$basic_smv_arr[$row[csf("company_name")]];
	$company_buyer_array_projected[$row[csf("company_name")]][$row[csf("buyer_name")]][booked_basic_qnty]+=$booked_basic_qnty_p;
 }
$booked_basic_qnty_tot_p+=$booked_basic_qnty_p;
}
}
?>
<div>
<table width="100%">
<tr>
<td align="center" id="projected_and_confirmed_order">
<table width="1320" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all" >
<thead>
<tr>
<th>
<input type="button" id="projected_and_confirmed_order_print_button" value="Print" onclick="print_report_part_by_part('projected_and_confirmed_order','#projected_and_confirmed_order_print_button')"/>
</th>
<th colspan="18">Projected and Confirmed Order - <?  echo date('M,Y',strtotime($start_date));?> </th>
</tr>

<tr>
<th width="50">SL</th>
<th width="70">Company Name</th>
<th width="70">Buyer Name</th>
<th width="50">Avg.SMV</th>
<th width="100">Ord. Qty. (Pcs)</th>
<th width="100">Allocated Capacity (Pcs)</th>
<th width="50">%</th>
<th width="100">Booked Basic  Qty (Pcs)</th>
<th width="50">%</th>
<th width="80">Balance Basic (Pcs)</th>
<th width="50"> %</th>
<th width="100">Ex-factory Qty. (Pcs)</th>
<th width="100">Yet to Ex-factory (Pcs)</th>
<th width="50">Ex-fac Bal. %</th>
<th width="100">Ord. Value (USD)</th>
<th width="50">Avg.Rate (USD)</th>
<th width="50">Buyer Share % </th>
<th width="50">Avg Basic Rate (USD)</th>
<th width="">Stnd. Devn.(USD)</th>
</tr> 
</thead>
<tbody>
<?
/*$ordv = array();
foreach ($company_buyer_array as $key=>$value)
{
	$i=0;
	

	foreach($value as $buyer=> $value1)
	{
		$ordv[]=$value1[order_value];
	}
}*/

function cmp($a, $b) {
    if ($a[order_value] == $b[order_value]) {
        return 0;
    }
    return ($a[order_value] > $b[order_value]) ? -1 : 1;
}

class SortMdArray {
    public $sort_order = 'asc'; // default
    public $sort_key = 'order_value'; // default
     
    public function sortByKey(&$value) {       
        uasort($value, array(__CLASS__, 'sortByKeyCallback'));     
    }
     
    function sortByKeyCallback($a, $b) {
        if($this->sort_order == 'asc') {
            $return = $a[$this->sort_key] - $b[$this->sort_key];
        } else if($this->sort_order == 'desc') {
            $return = $b[$this->sort_key] - $a[$this->sort_key];
        }
        return $return;
    } 
}

$total_avg_sam=0;
$avg_rate=0;
$percent_total=0;
$exfactory_tot_yet=0;
$exfactory_tot_over=0;
foreach ($company_buyer_array as $key=>$value)
{
	$sort = new SortMdArray;
	$sort->sort_order = 'desc';
    $sort->sortByKey($value);
    //uasort($value,'cmp');

	$i=0;
	foreach($value as $buyer=> $value1)
	{
		if($zero_value==0)
		{
		if($value1[order_qty_pcs]>0 || $target_basic_qnty[$buyer] > 0 || $value1[booked_basic_qnty] > 0 || $value1[ex_factory] > 0  || $value1[order_value] > 0)
		{
$i++;
if ($i%2==0)  
$bgcolor="#E9F3FF";
else
$bgcolor="#FFFFFF";	
	?>
<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
<td width="50" align="center"><? echo $i;?></td>
<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer]?></td>
<td width="50" align="right"><? echo number_format($value1[smv]/$value1[order_qty_pcs],2); $total_avg_sam+=$value1[smv];?></td>
<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
<td width="100" align="right" bgcolor="#CCCCCC"><? echo number_format($target_basic_qnty[$buyer],0); $target_basic_qnty_tot+=$target_basic_qnty[$buyer];?></td>
<td width="50" align="right" bgcolor="#CCCCCC">
<?  echo number_format(($target_basic_qnty[$buyer]/$total_target_basic_qnty)*100,2); $percent_total+=($target_basic_qnty[$buyer]/$total_target_basic_qnty)*100; ?>
</td>
<td width="100" align="right" bgcolor="#CCCCCC"><? echo number_format($value1[booked_basic_qnty],0);?></td>
<td width="50" align="right" bgcolor="#CCCCCC"><? echo number_format(($value1[booked_basic_qnty]/$target_basic_qnty[$buyer])*100,2); ?></td>
<td width="80" align="right" bgcolor="#CCCCCC"><? echo number_format($target_basic_qnty[$buyer]-$value1[booked_basic_qnty],0);?></td>
<td width="50" align="right" bgcolor="#CCCCCC"><? echo number_format((($target_basic_qnty[$buyer]-$value1[booked_basic_qnty])/$target_basic_qnty[$buyer])*100,2);?></td> 
<td width="100" align="right"><? echo number_format($value1[ex_factory],0);?></td> 
<td width="100" align="right">
<? 
echo number_format($value1[order_qty_pcs]-$value1[ex_factory],0);
if($value1[order_qty_pcs]-$value1[ex_factory]>=0)
{
$exfactory_tot_yet+=($value1[order_qty_pcs]-$value1[ex_factory]);
}
else
{
$exfactory_tot_over+=($value1[order_qty_pcs]-$value1[ex_factory]);
}
?>
</td>
<td width="50" align="right"><? echo number_format((($value1[order_qty_pcs]-$value1[ex_factory])/$value1[order_qty_pcs])*100,2); //echo number_format((($value1[order_qty_pcs]-$value1[ex_factory])/$quantity_tot)*100,2);?></td> 
<td width="100" align="right"><? echo  number_format($value1[order_value],2);?></td>
<td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot)*100 ,2);  ?></td>
<td width="50" align="right" title="<? echo "Asking Avg Rate: ".$asking_avg_rate_arr[$key]; $avg_rate=$asking_avg_rate_arr[$key];?>"><? echo number_format(($value1[order_value]/$value1[booked_basic_qnty]),2); ?></td>
<td width="" align="right" title="<? echo "Avg Basic Rate-Asking Avg Rate";?>"><? echo number_format((($value1[order_value]/$value1[booked_basic_qnty])-$asking_avg_rate_arr[$key]),2); ?></td>
</tr>
<?
		}
		}
		else
		{
            $i++;
			if ($i%2==0)  
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";	
				?>
			<tr bgcolor="<? echo $bgcolor; ?>">
			<td width="50" align="center"><? echo $i;?></td>
			<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
			<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer]?></td>
			<td width="50" align="right"><? echo number_format($value1[smv]/$value1[order_qty_pcs],2); $total_avg_sam+=$value1[smv];?></td>
			<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
			<td width="100" align="right" bgcolor="#CCCCCC"><? echo number_format($target_basic_qnty[$buyer],0); $target_basic_qnty_tot+=$target_basic_qnty[$buyer];?></td>
			<td width="50" align="right" bgcolor="#CCCCCC"><?  echo number_format(($target_basic_qnty[$buyer]/$total_target_basic_qnty)*100,2); $percent_total+=($target_basic_qnty[$buyer]/$total_target_basic_qnty)*100; ?></td>
			<td width="100" align="right" bgcolor="#CCCCCC"><? echo number_format($value1[booked_basic_qnty],0);?></td>
			<td width="50" align="right" bgcolor="#CCCCCC"><? echo number_format(($value1[booked_basic_qnty]/$target_basic_qnty[$buyer])*100,2); ?></td>
			<td width="80" align="right" bgcolor="#CCCCCC"><? echo number_format($target_basic_qnty[$buyer]-$value1[booked_basic_qnty],0);?></td>
			<td width="50" align="right" bgcolor="#CCCCCC"><? echo number_format((($target_basic_qnty[$buyer]-$value1[booked_basic_qnty])/$target_basic_qnty[$buyer])*100,2);?></td> 
			<td width="100" align="right"><? echo number_format($value1[ex_factory],0);?></td> 
			<td width="100" align="right">
			<? 
			echo number_format($value1[order_qty_pcs]-$value1[ex_factory],0);
			if($value1[order_qty_pcs]-$value1[ex_factory]>=0)
			{
			$exfactory_tot_yet+=($value1[order_qty_pcs]-$value1[ex_factory]);
			}
			else
			{
			$exfactory_tot_over+=($value1[order_qty_pcs]-$value1[ex_factory]);
			}
			?>
            </td>
			<td width="50" align="right"><? echo number_format((($value1[order_qty_pcs]-$value1[ex_factory])/$value1[order_qty_pcs])*100,2); //echo number_format((($value1[order_qty_pcs]-$value1[ex_factory])/$quantity_tot)*100,2);?></td> 
			<td width="100" align="right"><? echo  number_format($value1[order_value],2);?></td>
			<td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
			<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot)*100 ,2);  ?></td>
			<td width="50" align="right" title="<? echo "Asking Avg Rate: ".$asking_avg_rate_arr[$key]; $avg_rate=$asking_avg_rate_arr[$key];?>"><? echo number_format(($value1[order_value]/$value1[booked_basic_qnty]),2); ?></td>
			<td width="" align="right" title="<? echo "Avg Basic Rate-Asking Avg Rate";?>"><? echo number_format((($value1[order_value]/$value1[booked_basic_qnty])-$asking_avg_rate_arr[$key]),2); ?></td>
			</tr>
            
            <?
		}
	}
}
?>
</tbody>
<tfoot>
<tr>
<th width="50"></th>
<th width="70"></th>
<th width="70"></th>
<th width="50"><? echo number_format($total_avg_sam/$quantity_tot,2); ?></th>
<th width="100"><? echo number_format($quantity_tot,0); ?></th>

<th width="100"><? echo number_format($target_basic_qnty_tot,0); ?></th>
<th width="50"><? echo number_format($percent_total,2); ?></th>
<th width="100"><? echo number_format($booked_basic_qnty_tot,0); ?></th>
<th width="50"><? echo number_format($booked_basic_qnty_tot/$target_basic_qnty_tot*100,2); ?></th>
<th width="80"><? echo number_format($target_basic_qnty_tot-$booked_basic_qnty_tot,0); ?></th>
<th width="50"><? echo number_format((($target_basic_qnty_tot-$booked_basic_qnty_tot)/$target_basic_qnty_tot)*100,2); ?></th>
<th width="100"><? echo number_format($exfactory_tot,0); ?></th> 
<th width="100"><? echo number_format($quantity_tot-$exfactory_tot,0); ?></th>
<th width="50"><? echo number_format((($quantity_tot-$exfactory_tot)/$quantity_tot)*100,2); ?></th> 
<th width="100"><?  echo number_format($po_total_price_tot,2); ?></th>
<th width="50"><?  echo number_format($po_total_price_tot/$quantity_tot,2); ?> </th>
<th width="50"><?  //echo number_format($total_target_basic_qnty,2); ?></th>

<th width="50" title="<? echo "Asking Avg Rate: ".$avg_rate;?>"><? echo number_format($po_total_price_tot/$booked_basic_qnty_tot,2); ?></th>
<th width="" title="<? echo "Avg Basic Rate-Asking Avg Rate";?>"><? echo number_format(($po_total_price_tot/$booked_basic_qnty_tot)-$avg_rate,2); ?></th>
</tr>
<tr>
<th width="50"></th>
<th width="70"></th>
<th width="70"></th>
<th width="50">&nbsp;</th>
<th width="100">&nbsp;</th>

<th width="100">&nbsp;</th>
<th width="50">&nbsp;</th>
<th width="100">&nbsp;</th>
<th width="50">&nbsp;</th>
<th width="80">&nbsp;</th>

<th width="100" colspan="2">Short Shipment</th> 
<th width="100"><? echo number_format($exfactory_tot_yet,0); ?></th>
<th width="50">&nbsp;</th> 
<th width="100">&nbsp;</th>
<th width="50">&nbsp; </th>
<th width="50">&nbsp;</th>

<th width="50" >&nbsp;</th>
<th width="" >&nbsp;</th>
</tr>
<tr>
<th width="50"></th>
<th width="70"></th>
<th width="70"></th>
<th width="50">&nbsp;</th>
<th width="100">&nbsp;</th>

<th width="100">&nbsp;</th>
<th width="50">&nbsp;</th>
<th width="100">&nbsp;</th>
<th width="50">&nbsp;</th>
<th width="80">&nbsp;</th>

<th width="100" colspan="2">Over Shipment</th> 
<th width="100"><? echo number_format(ltrim($exfactory_tot_over,'-'),0); ?></th>
<th width="50">&nbsp;</th> 
<th width="100">&nbsp;</th>
<th width="50">&nbsp; </th>
<th width="50">&nbsp;</th>

<th width="50" >&nbsp;</th>
<th width="" >&nbsp;</th>
</tr>


<tr>
<td colspan="19">&nbsp;</td>
</tr>
<tr>
<td width="" colspan="2" align="right"></td>

<td width="" colspan="2"  align="center"><strong>Ord. Qty. (Pcs)</strong></td>

<td width="" colspan="2" align="center"><strong> Eqv. Basic Qty.</strong></td>
<td width="" colspan="2" align="center"><strong>Ord. Value (USD)</strong></td>
<td width="" colspan="2" align="center"><strong>Ord. Avg.Rate (USD)</strong></td>
<td width="" colspan="2" align="center"><strong>Basic Avg.Rate (USD)</strong></td>



<td width="" colspan="6" align="right"> <strong>Company Avg. Rate (USD)</strong></td>

<td width="" align="right"><?  echo number_format($po_total_price_tot/$booked_basic_qnty_tot,2); ?></td>
</tr>
<tr>
<td width="" colspan="2" align="right"> <strong>Confirmed Order</strong></td>

<td width="" colspan="2"  align="right"><? echo number_format($quantity_tot_c,0); ?></td>

<td width="" colspan="2" align="right"><? echo number_format($booked_basic_qnty_tot_c,0); ?></td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_c,2); ?></td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_c/$quantity_tot_c,2); ?> </td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_c/$booked_basic_qnty_tot_c,2); ?> </td>


<td width="50" colspan="6" align="right"> Company Asking Avg. Rate (USD)</td>
<td width="" align="right"><?  echo number_format($avg_rate,2); ?></td>
</tr>
<tr>
<td width="" colspan="2" align="right"><strong>Projected Order</strong></td>

<td width="" colspan="2"  align="right"> <? echo number_format($quantity_tot_p,0); ?></td>

<td width="" colspan="2" align="right"><? echo number_format($booked_basic_qnty_tot_p,0); ?></td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_p,2); ?></td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_p/$quantity_tot_p,2); ?> </td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_p/$booked_basic_qnty_tot_p,2); ?> </td>

<td width="" colspan="6" align="right"> Company Stnd. Devn. (USD)</td>
<td width="" align="right"><? echo number_format(($po_total_price_tot/$booked_basic_qnty_tot)-$avg_rate,2); ?></td>
</tr>
<tr>
<td width="" colspan="2" align="right"><strong>Total</strong></td>

<td width="" colspan="2"  align="right"> <? echo number_format($quantity_tot_c+$quantity_tot_p,0); ?></td>

<td width="" colspan="2" align="right"><? echo number_format($booked_basic_qnty_tot_c+$booked_basic_qnty_tot_p,0); ?></td>
<td width="" colspan="2" align="right"><?  echo number_format($po_total_price_tot_c+$po_total_price_tot_p,2); ?></td>
<td width="" colspan="2" align="right"><?  //echo number_format($po_total_price_tot_p/$quantity_tot_p,2); ?> </td>
<td width="" colspan="2" align="right"><?  //echo number_format($po_total_price_tot_p/$booked_basic_qnty_tot_p,2); ?> </td>

<td width="" colspan="6" align="right"> </td>
<td width="" align="right"><? //echo number_format(($po_total_price_tot/$booked_basic_qnty_tot)-$avg_rate,2); ?></td>
</tr>
</tfoot>
</table>
</td>
</tr>
</table> 

<table width="100%">
<tr>
<td width="50%" id="confirmed_order">
<table width="650" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all">
<thead>
<tr>
<th><input type="button" id="confirmed_order_print_button" value="Print" onclick="print_report_part_by_part('confirmed_order','#confirmed_order_print_button')"/></th>
<th colspan="8">Confirmed Order - <?  echo date('M,Y',strtotime($start_date));?></th>
</tr>
<tr>
<th width="50">SL</th>
<th width="70">Company Name</th>
<th width="70">Buyer Name</th>
<th width="100">Ord. Qty. (Pcs)</th>
<th width="100">Eqv. Basic Qty. (Pcs)</th>
<th width="100">Ord. Value (USD)</th>
<th width="50">Buyer Share %</th>
<th width="50">Ord. Avg.Rate (USD)</th>
<th width="">Basic. Avg.Rate (USD)</th>
</tr>
</thead>
<tbody>
<?
$chart_cap="";
$chart_data="";
$i=0;
$pie_chart="[";
$chart="[
		 {
		key: 'Cumulative Return',
		   values: [
			 ";
foreach ($company_buyer_array_confirm as $key=>$value)
{
	$sort = new SortMdArray;
	$sort->sort_order = 'desc';
    $sort->sortByKey($value);
	foreach($value as $buyer=> $value1)
	{
		if($zero_value==0)
		{
		if($value1[order_qty_pcs] > 0 || $value1[booked_basic_qnty] > 0 || $value1[order_value] >0)
		{
		$i++;
		if ($i%2==0)  
		$bgcolor="#E9F3FF";
		else
		$bgcolor="#FFFFFF";	
		$chart.="{
			'label': '".$buyer_short_name_arr[$buyer]."',
            'value': ".$value1[order_qty_pcs]."},
			";
			$pie_chart.="{
      'key': '".$buyer_short_name_arr[$buyer]."',
      'y': ".$value1[order_qty_pcs]."},
    ";
		?>
		<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_3nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_3nd<? echo $i; ?>">
		<td width="50" align="center"><? echo $i;?></td>
		<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
		<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer];?></td>
		<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
		
		<td width="100" align="right"><? echo number_format($value1[booked_basic_qnty],0);?></td>
		
		
		<td width="100" align="right"><? echo  number_format($value1[order_value],2);?></td>
		<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot_c)*100 ,2);  ?></td>
        <td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
        <td width="" align="right"><? echo number_format($value1[order_value]/$value1[booked_basic_qnty],2);?></td>
		</tr>
		<?
		}
		}
		else
		{
		$i++;
		if ($i%2==0)  
		$bgcolor="#E9F3FF";
		else
		$bgcolor="#FFFFFF";	
		$chart.="{
			'label': '".$buyer_short_name_arr[$buyer]."',
            'value': ".$value1[order_qty_pcs]."},
			";
			$pie_chart.="{
      'key': '".$buyer_short_name_arr[$buyer]."',
      'y': ".$value1[order_qty_pcs]."},";
    
		?>
		<tr bgcolor="<? echo $bgcolor; ?>">
		<td width="50" align="center"><? echo $i;?></td>
		<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
		<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer];?></td>
		<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
		
		<td width="100" align="right"><? echo number_format($value1[booked_basic_qnty],0);?></td>
		
		
		<td width="100" align="right"><? echo  number_format($value1[order_value],2);?></td>
		<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot_c)*100 ,2);  ?></td>
        <td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
        <td width="" align="right"><? echo number_format($value1[order_value]/$value1[booked_basic_qnty],2);?></td>
		</tr>
            
            <?
		}
	}
}
$chart.="]
		 }
		 ];
";
$pie_chart.="];";
//echo $pie_chart;
?>
</tbody>
<tfoot>
<th width="50"></th>
<th width="70"></th>
<th width="70"></th>
<th width="100"><? echo number_format($quantity_tot_c,0); ?></th>
<th width="100"><? echo number_format($booked_basic_qnty_tot_c,0); ?></th>
<th width="100"><?  echo number_format($po_total_price_tot_c,2); ?></th>
<th width="50"><?  //echo number_format(($po_total_price_tot/$po_total_price_tot)*100,2); ?></th>
<th width="50"><?  echo number_format($po_total_price_tot_c/$quantity_tot_c,2); ?> </th>
<th width=""><?  echo number_format($po_total_price_tot_c/$booked_basic_qnty_tot_c,2); ?> </th>
</tfoot>
</table>
</td>
<td width="50%" valign="top">
<table width="650" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all" style="margin-left:10px">
<thead>
<tr>
<th>Buyer wise Confirmed Order Chart</th>
</tr>
<tr>
<th></th>
</tr>
</thead>
<tbody>
<tr>
<td align="center">
<!--<iframe align="middle" src="chart/examples/pieChart.php?cardata=<? //echo $pie_chart;  ?>" width="650" height="400"></iframe>-->
</td>
</tr>
</tbody>
<tfoot>

</tfoot>

</table>
</td>
</tr>
</table>


<table width="100%">
<tr>
<td width="50%" id="projected_order">
<table width="650" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all">
<thead>
<tr>
<th><input type="button" id="projected_order_print_button" value="Print" onclick="print_report_part_by_part('projected_order','#projected_order_print_button')"/></th>
<th colspan="8">Projected Order - <?  echo date('M,Y',strtotime($start_date));?></th>
</tr>
<tr>
<th width="50">SL</th>
<th width="70">Company Name</th>
<th width="70">Buyer Name</th>
<th width="100">Ord. Qty. (Pcs)</th>
<th width="100">Eqv. Basic Qty. (Pcs)</th>

<th width="100">Ord. Value (USD)</th>
<th width="50">Buyer Share %</th>
<th width="50"> Ord. Avg.Rate (USD)</th>
<th width=""> Basic. Avg.Rate (USD)</th>
</tr>
</thead>
<tbody>
<?
$i=0;
$pie_chart1="[";

$chart1="[
		 {
		key: 'Cumulative Return',
		   values: [
			 ";
foreach ($company_buyer_array_projected as $key=>$value)
{
	$sort = new SortMdArray;
	$sort->sort_order = 'desc';
    $sort->sortByKey($value);
	foreach($value as $buyer=> $value1)
	{
		if($zero_value==0)
		{
		if($value1[order_qty_pcs] > 0 || $value1[booked_basic_qnty] > 0 || $value1[order_value] >0)
		{
		$i++;
		if ($i%2==0)  
		$bgcolor="#E9F3FF";
		else
		$bgcolor="#FFFFFF";	
		$chart1.="{
			'label': '".$buyer_short_name_arr[$buyer]."',
            'value': ".$value1[order_qty_pcs]."},
			";
			$pie_chart1.="{
      'key': '".$buyer_short_name_arr[$buyer]."',
      'y': ".$value1[order_qty_pcs]."},";
		?>
		<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_4nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_4nd<? echo $i; ?>">
		<td width="50" align="center"><? echo $i;?></td>
		<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
		<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer];?></td>
		<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
		<td width="100" align="right"><? echo number_format($value1[booked_basic_qnty],0);?></td>
		<td width="100" align="right"><? echo number_format($value1[order_value],2);?></td>
		<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot_p)*100 ,2);  ?></td>
        <td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
        <td width="" align="right"><? echo number_format($value1[order_value]/$value1[booked_basic_qnty],2);?></td>
		</tr>
		<?
		}
		}
		else
		{
			$i++;
		if ($i%2==0)  
		$bgcolor="#E9F3FF";
		else
		$bgcolor="#FFFFFF";	
		$chart1.="{
			'label': '".$buyer_short_name_arr[$buyer]."',
            'value': ".$value1[order_qty_pcs]."},
			"
		?>
		<tr bgcolor="<? echo $bgcolor; ?>">
		<td width="50" align="center"><? echo $i;?></td>
		<td width="70" align="center"><? echo $company_short_name_arr[$key];?></td>
		<td width="70" align="center"><? echo $buyer_short_name_arr[$buyer];?></td>
		<td width="100" align="right"><? echo number_format($value1[order_qty_pcs],0);?></td>
		
		<td width="100" align="right"><? echo number_format($value1[booked_basic_qnty],0);?></td>
		
		
		<td width="100" align="right"><? echo number_format($value1[order_value],2);?></td>
		<td width="50" align="right"><? echo number_format(($value1[order_value]/$po_total_price_tot_p)*100 ,2);  ?></td>
        <td width="50" align="right"><? echo number_format($value1[order_value]/$value1[order_qty_pcs],2);?></td>
        <td width="" align="right"><? echo number_format($value1[order_value]/$value1[booked_basic_qnty],2);?></td>
		</tr>
            <?
		}
	}
}
$chart1.="]
		 }
		 ];
";
$pie_chart1.="];";

?>
</tbody>
<tfoot>
<th width="50"></th>
<th width="70"></th>
<th width="70"></th>
<th width="100"><? echo number_format($quantity_tot_p,0); ?></th>
<th width="100"><? echo number_format($booked_basic_qnty_tot_p,0); ?></th>

<th width="100"><?  echo number_format($po_total_price_tot_p,2); ?></th>
<th width="50"><?  //echo number_format(($po_total_price_tot/$po_total_price_tot)*100,2); ?></th>
<th width=""><?  echo number_format($po_total_price_tot_p/$quantity_tot_p,2); ?> </th>
<th width=""><?  echo number_format($po_total_price_tot_p/$booked_basic_qnty_tot_p,2); ?> </th>
</tfoot>

</table>
</td>
<td width="50%" valign="top">
<table width="650" cellspacing="0" cellpadding="0" class="rpt_table" border="1" rules="all" style=" margin-left:10px">
<thead>
<tr>
<th>Buyer wise Projected Order Chart</th>
</tr>

</thead>
<tbody>
<tr>
<td>
<!--<iframe src="chart/examples/pieChart.php?cardata=<? //echo $pie_chart1;  ?>" width="650" height="450"></iframe>-->
</td>
</tr>
</tbody>
<tfoot>

</tfoot>

</table>
</td>
</tr>
</table>
<br/>
<table>
<tr>
<td bgcolor="orange" height="15" width="30"></td>
<td>Maximum 10 Days Remaing To Ship</td>
<td bgcolor="green" height="15" width="30">&nbsp;</td>
<td>On Time Shipment</td>
<td bgcolor="#2A9FFF" height="15" width="30"></td>
<td>Delay shipment</td>
<td bgcolor="red" height="15" width="30"></td>
<td>Shipment Date Over & Pending</td>


</tr>
</table>

<h3 align="left" id="accordion_h4" class="accordion_h" onClick="accordion_menu( this.id,'content_report_panel', '')"> -Report Panel </h3>
            <div id="content_report_panel"> 
                <table width="3740" id="table_header_1" border="1" class="rpt_table" rules="all">
                    <thead>
                        <tr>
                            <th width="50">SL</th>
                            <th width="65" >Company</th>
                            <th width="60">Job No</th>
                            <th  width="50">Buyer</th>
                            <th  width="150">Order No</th>
                            <th  width="100">Pord. Dept Code</th>
                            <th width="30">Img</th>
                            <th width="150">Item</th>
                            <th width="90">Style Ref</th>
                            <th width="150">Style Des</th>
                            <th width="100">Country</th>
                        	 <? 
							 if($cbo_category_by==1)
							{ ?>
                            <th width="80">Country Ship Date</th>
							<? }
							else
							{ ?>
							<th width="80">Pub Ship Date</th>
							 <? }
							 ?>
                            
                            <th  width="100">SMV</th>
                            <th  width="100">Total SMV</th>
                            <th width="90">Order Qnty</th>
                            <th width="30">Uom</th>
                            <th width="90">Order Qnty(Pcs)</th>
                            <th width="100">Eqv. Basic Qty. (Pcs)</th>
                            <th  width="50">Per Unit Price</th>
                            <th width="100">Order Value</th>
                            <th width="100">Commission</th>
                            <th width="100">Net Order Value</th>
                            <th width="90">Ex-Fac Qnty (Pcs) </th>
                            <th  width="90">Ex-factory Bal. (Pcs)</th>
                            <th  width="90">Ex-factory Over (Pcs)</th>
                            <th width="120">Ex-factory Bal. Value</th>
                            <th width="120">Ex-factory Over. Value</th>
                            <th width="60">Short/ Over</th>
                            <th width="60">Order Status</th>
                            <th width="70">Prod. Catg</th>
                            <th width="80">PO Rec. Date</th>
                            <th  width="50">Days in Hand</th>
                            <th width="100" >Shipping Status</th>
                            <th width="150"> Team Member</th>
                            <th width="150">Factory Merchant</th>
                            <th width="150">Team Name</th>
                            <th width="100">Internal Ref/ Grouping</th>
                            <th width="100">File No</th>
                            <th width="30">Id</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                </table>
                <div style=" max-height:400px; overflow-y:scroll; width:3740px"  align="left" id="scroll_body">
                    <table width="3720" border="1" class="rpt_table" rules="all" id="table-body">
                    <?
					
					$template_id_arr=return_library_array("select po_number_id, template_id from tna_process_mst group by po_number_id, template_id","po_number_id","template_id");
					
                    $i=1;
                    $order_qnty_pcs_tot=0;
                    $order_qntytot=0;
                    $oreder_value_tot=0;
                    $total_ex_factory_qnty=0;
                    $total_short_access_qnty=0;
                    $total_short_access_value=0;
                    $yarn_req_for_po_total=0;
                    foreach ($data_array as $row)
                    {
						$template_id=$template_id_arr[$row[csf('id')]];
						 
						if ($i%2==0)  
						$bgcolor="#E9F3FF";
						else
						$bgcolor="#FFFFFF";	
						
						if($row['is_confirmed']==2)
						{
							$color_font="#F00";
						}
						else
						{
							$color_font="#000";
						}
						
						if($cbo_category_by==1)
						{
						$ex_factory_date=$exfactory_data_array[$row[csf('id')]][$row[csf('country_id')]][ex_factory_date];
						$date_diff_3=datediff( "d", $ex_factory_date , $row[csf('country_ship_date')]);
						$date_diff_4=datediff( "d", $ex_factory_date , $row[csf('country_ship_date')]);
						}
						else
						{
						$ex_factory_date=$exfactory_data_array[$row[csf('id')]][ex_factory_date];
						$date_diff_3=datediff( "d", $ex_factory_date , $row[csf('pub_shipment_date')]);
						$date_diff_4=datediff( "d", $ex_factory_date , $row[csf('pub_shipment_date')]);
						}
					
						$cons=0;
						$costing_per_pcs=0;
						/*$data_array_costing_per=sql_select("select costing_per from  wo_pre_cost_mst where  job_no='".$row[csf('job_no')]."'");
						list($costing_per)=$data_array_costing_per;*/
                        $costing_per=$costing_per_arr[$row[csf('job_no')]];
						if($costing_per ==1)
						{
						  $costing_per_pcs=1*12;	
						}
						else if($costing_per==2)
						{
						 $costing_per_pcs=1*1;	
						}
						else if($costing_per==3)
						{
						 $costing_per_pcs=2*12;	
						}
						else if($costing_per==4)
						{
						 $costing_per_pcs=3*12;	
						}
						else if($costing_per==5)
						{
						 $costing_per_pcs=4*12;	
						}
						
						/*$data_array_yarn_cons=sql_select("select yarn_cons_qnty from  wo_pre_cost_sum_dtls where  job_no='".$row[csf('job_no')]."'");
						$yarn_req_for_po=0;
						foreach($data_array_yarn_cons as $row_yarn_cons)
						{
							$cons=$row_yarn_cons[csf('yarn_cons_qnty')];
							$yarn_req_for_po=($row_yarn_cons[csf('yarn_cons_qnty')]/ $costing_per_pcs)*$row[csf('po_quantity')];
						}*/
						
						//--Calculation Yarn Required-------
						//--Color Determination-------------
						//==================================
						$shipment_performance=0;
						if($row[csf('shiping_status')]==1 && $row[csf('date_diff_1')]>10 )
						{
						$color="";	
						$number_of_order['yet']+=1;
						$shipment_performance=0;
						}
						if($row[csf('shiping_status')]==1 && ($row[csf('date_diff_1')]<=10 && $row[csf('date_diff_1')]>=0))
						{
						$color="orange";
						$number_of_order['yet']+=1;
						$shipment_performance=0;
						}
						if($row[csf('shiping_status')]==1 &&  $row[csf('date_diff_1')]<0)
						{
						$color="red";	
						$number_of_order['yet']+=1;
						$shipment_performance=0;
						}
						//=====================================
						if($row[csf('shiping_status')]==2 && $row[csf('date_diff_1')]>10 )
						{
						$color="";	
						}
						if($row[csf('shiping_status')]==2 && ($row[csf('date_diff_1')]<=10 && $row[csf('date_diff_1')]>=0))
						{
						$color="orange";	
						}
						if($row[csf('shiping_status')]==2 &&  $row[csf('date_diff_1')]<0)
						{
						$color="red";	
						}
						if($row[csf('shiping_status')]==2 &&  $row[csf('date_diff_2')]>=0)
						{
						$number_of_order['ontime']+=1;
						$shipment_performance=1;	
						}
						if($row[csf('shiping_status')]==2 &&  $row[csf('date_diff_2')]<0)
						{
						$number_of_order['after']+=1;
						$shipment_performance=2;	
						}
						//========================================
						if($row[csf('shiping_status')]==3 && $date_diff_3 >=0 )
						{
						$color="green";	
						}
						if($row[csf('shiping_status')]==3 &&  $date_diff_3<0)
						{
						$color="#2A9FFF";	
						}
						if($row[csf('shiping_status')]==3 && $date_diff_4>=0 )
						{
						$number_of_order['ontime']+=1;
						$shipment_performance=1;
						}
						if($row[csf('shiping_status')]==3 && $date_diff_4<0)
						{
						$number_of_order['after']+=1;
						$shipment_performance=2;	
						}
						
						if($cbo_category_by==1)
						{
							$country_name=$country_name_arr[$row[csf('country_id')]];
							$ship_date=$row[csf('country_ship_date')];
							$country_remarks="";
							if($row[csf('details_remarks')] !="" && $row[csf('country_remarks')] !="")
							{
							$country_remarks.=$row[csf('country_remarks')]." ,".$row[csf('details_remarks')];
							}
							else if($row[csf('details_remarks')] !="" && $row[csf('country_remarks')] =="")
							{
								$country_remarks.=$row[csf('details_remarks')];
							}
							else if($row[csf('details_remarks')] =="" && $row[csf('country_remarks')] !="")
							{
								$country_remarks.=$row[csf('country_remarks')];
							}
						}
						else
						{
							$country_name="";
						 	$country_id=array_unique(explode(",",$row[csf('country_id')]));
							foreach($country_id as $c_id)
							{	
							if($country_name=="") $country_name=$country_name_arr[$c_id]; else $country_name.=",".$country_name_arr[$c_id];
							
							}
							$ship_date=$row[csf('pub_shipment_date')];
							
						 	$country_remarks=$row[csf('details_remarks')];
							
							
							//$remark=$row[csf('country_remarks')];
						}
						 
							
							
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" style="vertical-align:middle" height="25" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i; ?>" >
								<td width="50" align="center" bgcolor="<? echo $color; ?>" style="word-wrap: break-word;word-break: break-all;"> <? echo $i; ?> </td>
								<td width="65" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $company_short_name_arr[$row[csf('company_name')]];?></td>
                                <td width="60" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('job_no_prefix_num')];?></td>
								<td  width="50" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $buyer_short_name_arr[$row[csf('buyer_name')]];?></td>
                                <td  width="150" align="center" style="word-wrap: break-word;word-break: break-all;">
                                <font style="color:<? echo $color_font; ?>">
                                
                                	<a href='#report_details' onclick="order_dtls_popup('<? echo $row[csf('job_no')]; ?>','<? echo $row[csf('id')]; ?>','<? echo $template_id; ?>','<? echo $tna_process_type; ?>');"><? echo $row[csf('po_number')];  ?></a><br />
                                	
                                </font>
                                </td>
                                 <td  width="100" align="center" style="word-wrap: break-word;word-break: break-all;">
                                 <font style="color:<? echo $color_font; ?>">
								 <? echo $row[csf('product_code')];?><br />
                                 <a href='#report_details' onclick="progress_comment_popup('<? echo $row[csf('job_no')]; ?>','<? echo $row[csf('id')]; ?>','<? echo $template_id; ?>','<? echo $tna_process_type; ?>');">TNA Prog. Report</a>
                                 </font></td>
                                <td width="30" onclick="openmypage_image('requires/capacity_and_order_booking_status_controller.php?action=show_image&job_no=<? echo $row[csf("job_no")] ?>','Image View')" style="word-wrap: break-word;word-break: break-all;"><img  src='../../../<? echo $imge_arr[$row[csf('job_no')]]; ?>' height='25' width='30' /></td>
                                <td width="150" align="center" style="word-wrap: break-word;word-break: break-all;">
								<?
								$gmts_item_name="";
								$gmts_item_id=explode(',',$row[csf('gmts_item_id')]);
								for($j=0; $j<count($gmts_item_id); $j++)
								{
								$gmts_item_name.= $garments_item[$gmts_item_id[$j]].",";
								}
								?>
                                <p> <? echo rtrim($gmts_item_name,","); ?> </p>
								</td>
                                <td width="90" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('style_ref_no')];?></td>
                                <td width="150" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('style_description')];?></td>
                                <td width="100" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $country_name; ?></td>
                                <td width="80" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo change_date_format($ship_date,'dd-mm-yyyy','-');?></td>
                                <td  width="100" align="right" style="word-wrap: break-word;word-break: break-all;">
								<?   
								//echo number_format($job_smv_arr[$row['job_no']],2); 
								echo number_format($job_smv_arr[$row[csf('job_no')]],2); 
								?>
                                </td>
                                
								<td  width="100" align="right" style="word-wrap: break-word;word-break: break-all;"><?  $smv= ($job_smv_arr[$row[csf('job_no')]])*$row[csf('po_quantity')]; $smv_tot+=$smv; echo number_format($smv,2); ?></td>
								<td width="90" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								echo number_format( $row[csf('po_quantity')],0);
								$order_qntytot=$order_qntytot+$row[csf('po_quantity')];
								$gorder_qntytot=$gorder_qntytot+$row[csf('po_quantity')];
								?>
								</td>
								<td width="30" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $unit_of_measurement[$row[csf('order_uom')]];?></td>
								<td width="90" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								echo number_format(($row[csf('po_quantity')]*$row[csf('total_set_qnty')]),0);  
								$order_qnty_pcs_tot=$order_qnty_pcs_tot+($row[csf('po_quantity')]*$row[csf('total_set_qnty')]);
								$gorder_qnty_pcs_tot=$gorder_qnty_pcs_tot+($row[csf('po_quantity')]*$row[csf('total_set_qnty')]);
								?>
                                </td>
								<td width="100" align="right" title="<? echo "Basic SMV:".$basic_smv_arr[$row[csf("company_name")]];?>" style="word-wrap: break-word;word-break: break-all;">
								<? 
								$basic_qnty_pcs= (($job_smv_arr[$row[csf('job_no')]])*$row[csf('po_quantity')])/$basic_smv_arr[$row[csf("company_name")]];
								$basic_qnty_pcs_tot+=$basic_qnty_pcs;
								echo number_format($basic_qnty_pcs,0);
								
								?>
                                </td>
								<td  width="50" align="right" style="word-wrap: break-word;word-break: break-all;"><? echo number_format($row[csf('unit_price')],2);?></td>
								<td width="100" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								echo number_format($row[csf('order_total')],2);
								$oreder_value_tot=$oreder_value_tot+$row[csf('order_total')];
								$goreder_value_tot=$goreder_value_tot+$row[csf('order_total')];
								?>
                                </td>
								<td width="100"  align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								$commission=($row[csf('po_quantity')]/$costing_per_pcs)*$commission_for_shipment_schedule_arr[$row[csf('job_no')]]; $commission_tot+=$commission; echo number_format($commission,2); 
								?>
                                </td>
                                <td width="100" align="right" style="word-wrap: break-word;word-break: break-all;"><? $net_order_value=$row[csf('order_total')]-$commission;$net_order_value_tot+=$net_order_value; echo number_format ($net_order_value,2); ?></td>
								<td width="90" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								if($cbo_category_by==1)
								{
									$ex_factory_qnty=$exfactory_data_array[$row[csf("id")]][$row[csf("country_id")]][ex_factory_qnty]; 
								}
								else
								{
									$ex_factory_qnty=$exfactory_data_array[$row[csf("id")]][ex_factory_qnty]; 
								}
								
								echo  number_format( $ex_factory_qnty,0); 
								$total_ex_factory_qnty=$total_ex_factory_qnty+$ex_factory_qnty ;
								$gtotal_ex_factory_qnty=$gtotal_ex_factory_qnty+$ex_factory_qnty ;;
								if ($shipment_performance==0)
								{
								$po_qnty['yet']+=($row[csf('po_quantity')]*$row[csf('total_set_qnty')]);
								$po_value['yet']+=100;
								}
								else if ($shipment_performance==1)
								{
								$po_qnty['ontime']+=$ex_factory_qnty;
								$po_value['ontime']+=((100*$ex_factory_qnty)/($row[csf('po_quantity')]*$row[csf('total_set_qnty')]));
								$po_qnty['yet']+=(($row[csf('po_quantity')]*$row[csf('total_set_qnty')])-$ex_factory_qnty);
								}
								else if ($shipment_performance==2)
								{
								$po_qnty['after']+=$ex_factory_qnty;
								$po_value['after']+=((100*$ex_factory_qnty)/($row[csf('po_quantity')]*$row[csf('total_set_qnty')]));
								$po_qnty['yet']+=(($row[csf('po_quantity')]*$row[csf('total_set_qnty')])-$ex_factory_qnty);
								}
								?> 
								</td>
								<td  width="90" align="right" style="word-wrap: break-word;word-break: break-all;">
								<?
								$short_over_shipment="";
								$short_access_qnty=(($row[csf('po_quantity')]*$row[csf('total_set_qnty')])-$ex_factory_qnty); 
								if($short_access_qnty>=0){
								echo number_format($short_access_qnty,0);
								$total_short_access_qnty=$total_short_access_qnty+$short_access_qnty;
								$gtotal_short_access_qnty=$gtotal_short_access_qnty+$short_access_qnty;
								$short_over_shipment="Short Shipment";
								}
								?>
                                </td>
                                <td  width="90" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								//$short_access_qnty=(($row['po_quantity']*$row['total_set_qnty'])-$ex_factory_qnty); 
								if($short_access_qnty<0){
								echo number_format(ltrim($short_access_qnty,'-'),0);
								$total_over_access_qnty=$total_over_access_qnty+$short_access_qnty;
								//$gtotal_short_access_qnty=$gtotal_short_access_qnty+$short_access_qnty;
								$short_over_shipment="Over Shipment";
								}
								?>
                                </td>
								<td width="120" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								if($short_access_qnty>=0){
								$short_access_value=$short_access_qnty*$row[csf('unit_price')];
								echo  number_format($short_access_value,2);
								$total_short_access_value=$total_short_access_value+$short_access_value;
								$gtotal_short_access_value=$gtotal_short_access_value+$short_access_value;
								}
								?>
                                </td>
                                <td width="120" align="right" style="word-wrap: break-word;word-break: break-all;">
								<? 
								if($short_access_qnty<0){
								$short_over_value=$short_access_qnty*$row[csf('unit_price')];
								echo  number_format(ltrim($short_over_value,'-'),2);
								$total_over_access_value=$total_over_access_value+$short_over_value;
								//$gtotal_short_access_value=$gtotal_short_access_value+$short_access_value;
								}
								?>
                                </td>
                                <td width="60" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo  $short_over_shipment;?></td>
                                <td width="60" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo  $order_status[$row[csf('is_confirmed')]];?></td>
								<td width="70" align="center"  style="word-wrap: break-word;word-break: break-all;"><? echo $product_category[$row[csf('product_category')]];?></td>
                                <td width="80" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo change_date_format($row[csf('po_received_date')],'dd-mm-yyyy','-');?></td>
								<td  width="50" align="center" bgcolor="<? echo $color; ?>" style="word-wrap: break-word;word-break: break-all;"> 
								<?
								if($row[csf('shiping_status')]==1 || $row[csf('shiping_status')]==2)
								{
								echo $row[csf('date_diff_1')];
								}
								if($row[csf('shiping_status')]==3)
								{
								echo $date_diff_3;
								}
								?>
								</td>
								<td width="100" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $shipment_status[$row[csf('shiping_status')]]; ?></td>
								<td width="150" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $company_team_member_name_arr[$row[csf('dealing_marchant')]];?></td>
                                <td width="150" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $company_team_member_name_arr[$row[csf('factory_marchant')]];?></td>
								<td width="150" align="center" style="word-wrap: break-word;word-break: break-all;"><? echo $company_team_name_arr[$row[csf('team_leader')]];?></td>
                                <td width="100" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('grouping')]; ?></td>
                                <td width="100" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('file_no')]; ?></td>
								<td width="30" style="word-wrap: break-word;word-break: break-all;"><? echo $row[csf('id')]; ?></td>
								<td style="word-wrap: break-word;word-break: break-all;"><? echo $country_remarks; ?></td>
							</tr>
                    <?
                    $i++;
					}
                    ?>
                    </table>
                </div>
                <table width="3740" id="report_table_footer" border="1" class="rpt_table" rules="all">
                    <tfoot>
                        <tr>
                            <th width="50"></th>
                            <th width="65" ></th>
                            <th width="60"></th>
                            <th  width="50"></th>
                            <th  width="150"></th>
                            <th  width="100"></th>
                            <th width="30"></th>
                            <th width="150"></th>
                            <th width="90"></th>
                            <th width="150"></th>
                            <th width="100"></th>
                            <th width="80"></th>
                            <th  width="100" id=""></th>  
                            <th  width="100" id="value_smv_tot"><? echo number_format($smv_tot,2); ?></th>
                           <th width="90" id="total_order_qnty"><? //echo number_format($order_qntytot,0); ?></th>
                            <th width="30"></th>
                            
                            <th width="90" id="total_order_qnty_pcs"><? echo number_format($order_qnty_pcs_tot,0); ?></th>
                            <th width="100" id="value_yarn_req_tot"><? echo number_format($basic_qnty_pcs_tot,2); ?></th>
                             <th  width="50"></th>
                             <th width="100" id="value_total_order_value"><? echo number_format($oreder_value_tot,2); ?></th>
                            <th width="100" id="value_total_commission"><? echo number_format($commission_tot,2); ?></th>
                            <th width="100" id="value_total_net_order_value"><? echo number_format($net_order_value_tot,2); ?></th>
                            <th width="90" id="total_ex_factory_qnty"> <? echo number_format($total_ex_factory_qnty,0); ?></th>
                            <th  width="90" id="total_short_access_qnty"><? echo number_format($total_short_access_qnty,0); ?></th>
                             <th  width="90" id="total_over_access_qnty"><? echo number_format(ltrim($total_over_access_qnty,'-'),0); ?></th>
                            <th width="120" id="value_total_short_access_value"><? echo number_format($total_short_access_value,2); ?></th>
                            <th width="120" id="value_total_over_access_value"><? echo number_format(ltrim($total_over_access_value,'-'),2); ?></th>
                            <th width="60"></th>
                            <th width="60"></th>
                            <th width="70"></th>
                            <th width="80"></th>
                            <th  width="50"></th>
                            <th width="100" ></th>
                            <th width="150"> </th>
                            <th width="150"> </th>
                            <th width="150"></th>
                            <th width="100"></th>
                            <th width="100"></th>
                            <th width="30"></th>
                            <th></th>
                        </tr>
                       
                    </tfoot>
                </table>
                <div id="shipment_performance">
                    <fieldset>
                        <table width="600" border="1" cellpadding="0" cellspacing="1" class="rpt_table" rules="all" >
                        <thead>
                        <tr>
                        <th colspan="4"> <font size="4">Shipment Performance</font></th>
                        </tr>
                        <tr>
                        <th>Particulars</th><th>No of PO</th><th>PO Qnty</th><th> %</th>
                        </tr>
                        </thead>
                        <tr bgcolor="#E9F3FF">
                        <td>On Time Shipment</td><td><? echo $number_of_order['ontime']; ?></td><td align="right"><? echo number_format($po_qnty['ontime'],0); ?></td><td align="right"><? echo number_format(((100*$po_qnty['ontime'])/$order_qnty_pcs_tot),2); ?></td>
                        </tr>
                        <tr bgcolor="#FFFFFF">
                        <td> Delivery After Shipment Date</td><td><? echo $number_of_order['after']; ?></td><td align="right"><? echo number_format($po_qnty['after'],0); ?></td><td align="right"><? echo number_format(((100*$po_qnty['after'])/$order_qnty_pcs_tot),2); ?></td>
                        </tr>
                        <tr bgcolor="#E9F3FF">
                        <td>Yet To Shipment </td><td><? echo $number_of_order['yet']; ?></td><td align="right"><? echo number_format($po_qnty['yet'],0); ?></td><td align="right"><? echo number_format(((100*$po_qnty['yet'])/$order_qnty_pcs_tot),2); ?></td>
                        </tr>
                        
                        <tr bgcolor="#E9F3FF">
                        <td> </td><td></td><td align="right"><? echo number_format($po_qnty['yet']+$po_qnty['ontime']+$po_qnty['after'],0); ?></td><td align="right"><? echo number_format(((100*$po_qnty['yet'])/$order_qnty_pcs_tot)+((100*$po_qnty['after'])/$order_qnty_pcs_tot)+((100*$po_qnty['ontime'])/$order_qnty_pcs_tot),2); ?></td>
                        </tr>
                        </table>
                    </fieldset>
                </div>
            </div>
     </div>
        
<?
}

if($action=="show_image")
{
	echo load_html_head_contents("Set Entry","../../../../", 1, 1, $unicode);
    extract($_REQUEST);
	//echo "select image_location  from common_photo_library  where master_tble_id='$job_no' and form_name='knit_order_entry' and is_deleted=0 and file_type=1";
	$data_array=sql_select("select image_location  from common_photo_library  where master_tble_id='$job_no' and form_name='knit_order_entry' and is_deleted=0 and file_type=1");
	
	?>
    <table>
    <tr>
    <?
    foreach ($data_array as $row)
	{ 
	?>
    <td><img src='../../../../<? echo $row[csf('image_location')]; ?>' height='250' width='300' /></td>
    <?
	}
	?>
    </tr>
    </table>
    
    <?
}

if($action=="work_progress_report_details")
{
	echo load_html_head_contents("Set Entry","../../../../", 1, 1, $unicode);
    extract($_REQUEST);
	$mst_data_arr=sql_select("select a.id, a.company_name,a.job_no, a.buyer_name, a.style_ref_no, a.product_dept, a.product_category, a.gmts_item_id, a.set_smv,b.po_number from wo_po_details_master a,wo_po_break_down b  where a.job_no=b.job_no_mst and a.job_no='$job_no' and b.id='$po_id' and a.is_deleted=0");
	
	?>
<script>
	
	$(function() {
		$( "#nevbar" ).tabs({
			beforeLoad: function( event, ui ) {
				ui.jqXHR.fail(function() {
				ui.panel.html(
				"Couldn't load this tab. We'll try to fix this as soon as possible. " +
				"If this wouldn't be a demo." );
				});
			}
		});
	});
	
	
	function new_window()
	{
		//document.getElementById('approval_div').style.overflow="auto";
		//document.getElementById('approval_div').style.maxHeight="none";
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
		'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print" /><title></title></head><body>'+document.getElementById('print_report_container').innerHTML+'</body</html>');
		d.close();
		//document.getElementById('approval_div').style.overflowY="scroll";
		//document.getElementById('approval_div').style.maxHeight="380px";
	}	
	
	
</script>
<fieldset style="width:99%;">
    <table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
    <tr>
    	<td width="90"><strong>Company Name</strong></td>
        <td width="120"><?php echo $company_arr[$mst_data_arr[0][csf('company_name')]]; ?></td>
    	<td width="90"><strong>Buyer Name</strong></td>
        <td width="150"><?php echo $buyer_full_name_arr[$mst_data_arr[0][csf('buyer_name')]]; ?></td>
        <td width="60"><strong>Job No</strong></td>
        <td width="120"><?php echo $job_no; ?></td>
    	<td width="90"><strong>Style Ref</strong></td>
        <td><?php echo $mst_data_arr[0][csf('style_ref_no')]; ?></td>
    </tr>
    <tr>
    	<td><strong>Order No</strong></td>
        <td><?php echo $mst_data_arr[0][csf('po_number')]; ?></td>
    	<td><strong>Garments Item</strong></td>
        <td><?php echo $item_category[$mst_data_arr[0][csf('gmts_item_id')]]; ?></td>
    	<td><strong>SMV</strong></td>
        <td><?php echo $mst_data_arr[0][csf('set_smv')]; ?></td>
    	<td><strong>Product Dept.</strong></td>
        <td><?php echo $mst_data_arr[0][csf('product_dept')]; ?></td>
    </tr>
    </table>
</fieldset>   
 <style>
#nevbar li a {
    padding: 0.5em 1.2em;
} 
</style>   

<fieldset style="width:99%;">
<div id="nevbar">
    <ul>
        <li><a href="#order_details">Order Details</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=gmts_image&job_no=<? echo $job_no;?>">Gmts.Image</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=size_color_dtls&job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>">Size and Color Details</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=cost_info&txt_job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>&cbo_company_name=<? echo $mst_data_arr[0][csf('company_name')];?>">Cost Info</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=fab_info&txt_job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>&cbo_company_name=<? echo $mst_data_arr[0][csf('company_name')];?>">Fabric Info</a></li>
        
        <li><a href="capacity_and_order_booking_status_controller.php?action=sample_approval&job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>">Sample Approval</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=labdip_approval&job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>">Labdip Approval</a></li>
        <li><a href="capacity_and_order_booking_status_controller.php?action=trims_approval&job_no=<? echo $job_no;?>&po_id=<? echo $po_id;?>">Trims App</a></li>
        
    </ul>
<div id="order_details">
<?
$count_lib_arr=return_library_array( "select id,yarn_count from lib_yarn_count",'id','yarn_count');

$order_data_arr=sql_select("SELECT 
a.gmts_item_id,a.dealing_marchant,
b.job_no_mst, b.po_number,b.po_quantity, b.po_received_date, b.unit_price, b.shipment_date, b.factory_received_date,b.po_total_price as order_value
FROM wo_po_details_master a, wo_po_break_down b
WHERE b.id=$po_id and b.job_no_mst='$job_no' and a.job_no=b.job_no_mst
");

$pre_cost_data_arr=sql_select("select machine_line,prod_line_hr from wo_pre_cost_mst where job_no='$job_no' and is_deleted=0 and status_active=1");

$pre_cost_dtls_data_arr=sql_select("select a.fabric_description,a.body_part_id,a.gsm_weight_yarn,a.avg_cons_yarn, a.avg_cons, a.fabric_source from wo_pre_cost_fabric_cost_dtls a where a.job_no='$job_no' order by a.id");
foreach($pre_cost_dtls_data_arr as $rows)
{
$fb_des[]=$rows[csf('fabric_description')];
if($rows[csf('fabric_source')]==1)$fb_con+=$rows[csf('avg_cons_yarn')];
$yarn_req[]=$rows[csf('avg_cons')];	
if($rows[csf('body_part_id')]==1)$gsm_top.=$rows[csf('gsm_weight_yarn')].',';
if($rows[csf('body_part_id')]==20)$gsm_bottom.=$rows[csf('gsm_weight_yarn')].',';
}


$pre_cost_dtls_data_arr=sql_select("select b.count_id from  wo_pre_cost_fab_yarn_cost_dtls b where b.job_no='$job_no' order by b.id");
foreach($pre_cost_dtls_data_arr as $rows)
{
$yarn_coun[]=$count_lib_arr[$rows[csf('count_id')]];	
}


$yarn_coun=array_unique($yarn_coun);
$yarn_coun=implode(',',$yarn_coun);
$fb_des=implode(',',$fb_des);
$yarn_req=implode(',',$yarn_req);
?>
<fieldset>	
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
    <tr bgcolor="#FFFFFF">
        <td width="150">&nbsp; Order Qnty</td>
        <td width="200">&nbsp; <?php echo $order_data_arr[0][csf('po_quantity')];?></td>
        <td width="150">&nbsp; Fabric Description</td>
        <td>&nbsp; <?php echo $fb_des;//$order_data_arr[0][csf('gmts_item_id')];?></td>
     </tr>
     <tr bgcolor="#E9F3FF">  
        <td>&nbsp; Unit Price</td><td>&nbsp; <?php echo $order_data_arr[0][csf('unit_price')];?></td>
        <td>&nbsp; Fabric Consumption</td><td>&nbsp; <?php echo $fb_con;?></td>
     </tr>
     <tr bgcolor="#FFFFFF">  
        <td>&nbsp; Order Value</td><td>&nbsp; <?php echo $order_data_arr[0][csf('order_value')];?></td>
        <td>&nbsp; Yarn Required</td><td>&nbsp; <?php  echo $yarn_req;?></td>
     </tr>
     <tr bgcolor="#E9F3FF">  
        <td>&nbsp; Shipment Date</td><td>&nbsp; <?php echo $order_data_arr[0][csf('shipment_date')];?></td>
        <td>&nbsp; Count</td><td>&nbsp; <?php echo $yarn_coun;?></td>
     </tr>
     <tr bgcolor="#FFFFFF">  
        <td>&nbsp; P.O Received Date</td><td>&nbsp; <?php echo $order_data_arr[0][csf('po_received_date')];?></td>
        <td>&nbsp; GSM</td><td>&nbsp; <?php echo 'Top: '.$gsm_top.' Bottom: '.$gsm_bottom;?></td>
     </tr>
     <tr bgcolor="#E9F3FF">  
        <td>&nbsp; Factory Recv.Date</td><td>&nbsp; <?php echo $order_data_arr[0][csf('factory_received_date')];?></td>
        <td>&nbsp; Machine/Line</td><td>&nbsp; <?php echo $pre_cost_data_arr[0][csf('machine_line')];?></td>
     </tr>
     <tr bgcolor="#FFFFFF">  
        <td>&nbsp; Dealing Merchant</td><td>&nbsp; <?php echo $company_team_member_name_arr[$order_data_arr[0][csf('dealing_marchant')]];?></td>
        <td>&nbsp; Prod/Line/Hrs</td><td>&nbsp; <?php echo $pre_cost_data_arr[0][csf('prod_line_hr')];?></td>
    </tr>
</table>
</fieldset>
</div>
</div>
</fieldset>

    <?
	exit;
}



if($action=="gmts_image")
{
    extract($_REQUEST);
	$data_array=sql_select("select image_location  from common_photo_library  where master_tble_id='$job_no' and form_name='knit_order_entry' and is_deleted=0 and file_type=1");
	?>
<fieldset>	
   <div style="max-height:300px; overflow-y:scroll;">
    <?
    foreach ($data_array as $row)
	{ 
	?>
    <img src='../../../../<? echo $row[csf('image_location')]; ?>' style="width:310px; margin:5px; float:left;" />
    <?
	}
	?>
    </div>
</fieldset>
    <?
exit;	
}

if($action=="size_color_dtls")
{
	$size_lib_arr=return_library_array( "select id,size_name from lib_size",'id','size_name');
	$color_lib_arr=return_library_array( "select id,color_name from lib_color",'id','color_name');
	
	$color_size_arr=sql_select("SELECT order_quantity,color_number_id,size_number_id FROM wo_po_color_size_breakdown WHERE job_no_mst='$job_no' and po_break_down_id='$po_id'");
	
	foreach($color_size_arr as $rows)
	{
	$size_arr[$rows[csf('size_number_id')]]=$rows[csf('size_number_id')];	
	$data_arr[$rows[csf('color_number_id')]][$rows[csf('size_number_id')]]=$rows[csf('order_quantity')];	
	}
	
	
?>
<fieldset>	
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
<thead>
    <th width="35">Sl</th>
    <th width="100">Size/Color</th>
    <? foreach($size_arr as $val):?>
    <th width="100"><? echo $size_lib_arr[$val];?></th>
    <? endforeach; ?>
    <th>Color Total</th>
</thead>

<tbody>
<? $i=1;
	foreach($data_arr as $color=>$size):
	$bgcolor=$i%2==0?'#E9F3FF':'#FFFFFF';
	?>
    <tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" style="cursor:pointer;">
        <td align="center"><? echo $i;?></td>
        <td><? echo $color_lib_arr[$color];?></td>
      <? foreach($size_arr as $size_id){ 
	  ${'tot_qty'.$color}+=$data_arr[$color][$size_id];
	  ${'grand_qty'.$size_id}+=$data_arr[$color][$size_id];
	  
	   ?> 
        <td align="right"><? echo $data_arr[$color][$size_id];?></td>
        <? } ?>
        <td align="right"><? echo ${'tot_qty'.$color};?></td>
    </tr>
<? $i++;
endforeach;?>

</tbody>
<tfoot>
    <th width="35"></th>
    <th width="100">Size/Total</th>
    <? foreach($size_arr as $size):
		$grand_total+=${'grand_qty'.$size};
		?>
    <th width="100"><? echo ${'grand_qty'.$size};?></th>
    <? endforeach; ?>
    <th><? echo $grand_total; ?></th>
</tfoot>
</table>
</fieldset>
<?
exit;	
}



//start cost info-----------------------------------------------------
if($action=="cost_info")
{
?>
<fieldset>	

<?	
	
	
	//echo $po_id;
	$zero_value=1;
	if($txt_job_no=="") $job_no=''; else $job_no=" and a.job_no='".$txt_job_no."'";
	
	$txt_costing_date=change_date_format(str_replace("'","",$txt_costing_date),'yyyy-mm-dd','-');
	if($cbo_company_name=="") $company_name=''; else $company_name=" and a.company_name=".$cbo_company_name."";
	if($cbo_buyer_name=="") $cbo_buyer_name=''; else $cbo_buyer_name=" and a.buyer_name=".$cbo_buyer_name."";
	if($txt_style_ref=="") $txt_style_ref=''; else $txt_style_ref=" and a.style_ref_no=".$txt_style_ref."";
	if($txt_costing_date=="") $txt_costing_date=''; else $txt_costing_date=" and b.costing_date='".$txt_costing_date."'";
 	
	
	//array for display name
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$comp=return_library_array( "select id, company_name from lib_company",'id','company_name');
	
	$gsm_weight_top=return_field_value("gsm_weight", "wo_pre_cost_fabric_cost_dtls", "job_no='$txt_job_no' and body_part_id=1");
	$gsm_weight_bottom=return_field_value("gsm_weight", "wo_pre_cost_fabric_cost_dtls", "job_no='$txt_job_no' and body_part_id=20");
	 $po_qty=0;
	 $po_plun_cut_qty=0;
	 $total_set_qnty=0;
	 $sql_po="select a.job_no,a.total_set_qnty,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty  from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst   and b.id=c.po_break_down_id  and a.job_no ='".$txt_job_no."'   and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 order by b.id";
	$sql_po_data=sql_select($sql_po);
	foreach($sql_po_data as $sql_po_row)
	{
	$po_qty+=$sql_po_row[csf('order_quantity')];
	$po_plun_cut_qty+=$sql_po_row[csf('plan_cut_qnty')];
	$total_set_qnty=$sql_po_row[csf('total_set_qnty')];
	}
	
	//echo $po_qty;
	
	$gmtsitem_ratio_array=array();
	$gmtsitem_ratio_sql=sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where job_no ='".$txt_job_no."'");// where job_no ='FAL-14-01157'
	foreach($gmtsitem_ratio_sql as $gmtsitem_ratio_sql_row)
	{
	$gmtsitem_ratio_array[$gmtsitem_ratio_sql_row[csf('job_no')]][$gmtsitem_ratio_sql_row[csf('gmts_item_id')]]=$gmtsitem_ratio_sql_row[csf('set_item_ratio')];	
	}
	$costing_per_arr=return_library_array( "select job_no,costing_per from wo_pre_cost_mst where job_no ='".$txt_job_no."'", "job_no", "costing_per");// where job_no ='FAL-14-01157'
	$financial_para=array();
	$sql_std_para=sql_select("select interest_expense,income_tax,cost_per_minute from lib_standard_cm_entry where company_id=$cbo_company_name and status_active=1 and	is_deleted=0 order by id");	
	foreach($sql_std_para as $sql_std_row)
	{
		$financial_para[interest_expense]=$sql_std_row[csf('interest_expense')];
		$financial_para[income_tax]=$sql_std_row[csf('income_tax')];
		$financial_para[cost_per_minute]=$sql_std_row[csf('cost_per_minute')];
	} 
	$fab_knit_req_kg_avg=0;
	$fab_woven_req_yds_avg=0;
	if($db_type==0)
	{
	$sql = "select a.job_no,a.company_name,a.buyer_name,a.style_ref_no,a.gmts_item_id,a.order_uom,a.job_quantity,a.avg_unit_price,b.costing_per,b.sew_smv,b.cut_smv,b.sew_effi_percent, 	b.cut_effi_percent,c.fab_knit_req_kg,c.fab_knit_fin_req_kg,c.fab_woven_req_yds,c.fab_woven_fin_req_yds,c.fab_yarn_req_kg from wo_po_details_master a, wo_pre_cost_mst b,wo_pre_cost_sum_dtls c where a.job_no=b.job_no and b.job_no=c.job_no and a.status_active=1 $job_no $company_name $cbo_buyer_name $txt_style_ref $txt_costing_date order by a.job_no";  
	}
	if($db_type==2)
	{
    $sql = "select a.job_no,a.company_name,a.buyer_name,a.style_ref_no,a.gmts_item_id,a.order_uom,a.job_quantity,a.avg_unit_price,b.costing_per,b.sew_smv,b.cut_smv,b.sew_effi_percent, 	b.cut_effi_percent,c.fab_knit_req_kg,c.fab_knit_fin_req_kg,c.fab_woven_req_yds,c.fab_woven_fin_req_yds,c.fab_yarn_req_kg from wo_po_details_master a, wo_pre_cost_mst b,wo_pre_cost_sum_dtls c where a.job_no=b.job_no and b.job_no=c.job_no and a.status_active=1 $job_no $company_name $cbo_buyer_name $txt_style_ref order by a.job_no";  
	}
	$data_array=sql_select($sql);
	
	
	?>
     <button style="float:left; cursor:pointer; border:1px solid #999; border-radius:3px;" onclick="new_window();">Print</button> 
    <div id="print_report_container">
    <table style="width:850px">
    	<tr><th align="center"><h3><? echo $comp[str_replace("'","",$cbo_company_name)]; ?></h3></th></tr>
    	<tr><th align="center">Pre- Costing</th></tr>
    </table>
   
	<?
	$uom="";
	$sew_smv=0;
	$cut_smv=0;
	$sew_effi_percent=0;
	$cut_effi_percent=0;
	foreach ($data_array as $row)
	{	
		$order_price_per_dzn=0;
		$order_job_qnty=0;
		$avg_unit_price=0;
		$sew_smv=$row[csf("sew_smv")];
	    $cut_smv=$row[csf("cut_smv")];
	    $sew_effi_percent=$row[csf("sew_effi_percent")];
	    $cut_effi_percent=$row[csf("cut_effi_percent")];
		
		$order_values = $row[csf("job_quantity")]*$row[csf("avg_unit_price")];
		$result =sql_select("select po_number,pub_shipment_date from wo_po_break_down where job_no_mst='$txt_job_no' and status_active=1 and is_deleted=0 order by pub_shipment_date DESC");
		$job_in_orders = '';$pulich_ship_date='';
		foreach ($result as $val)
		{
			$job_in_orders .= $val[csf('po_number')].", ";
			$pulich_ship_date = $val[csf('pub_shipment_date')];
		}
		$job_in_orders = substr(trim($job_in_orders),0,-1);
		
		?>
            	<table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px" rules="all">
                	<tr>
                    	<td width="80">Job Number</td>
                        <td width="80"><b><? echo $row[csf("job_no")]; ?></b></td>
                        <td width="90">Buyer</td>
                        <td width="100"><b><? echo $buyer_arr[$row[csf("buyer_name")]]; ?></b></td>
                        <td width="80">Garments Item</td>
                        <? 
							$grmnt_items = "";
							if($garments_item[$row[csf("gmts_item_id")]]=="")
							{
								
								$grmts_sql = sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where job_no='$txt_job_no'");
								foreach($grmts_sql as $key=>$val){
									$grmnt_items .=$garments_item[$val[csf("gmts_item_id")]].", ";
								}
								$grmnt_items = substr_replace($grmnt_items,"",-1,1);
							}else{
								$grmnt_items = $garments_item[$row[csf("gmts_item_id")]];
							}
							
						?>
                        <td width="100"><b><? echo $grmnt_items; ?></b></td>
                    </tr>
                    <tr>
                    	<td>Style Ref. No </td>
                        <td colspan=""><b><? echo $row[csf("style_ref_no")]; ?></b></td>
                        
                        <td>Job Qnty</td>
                        <td><b><? $uom=$row[csf("order_uom")]; echo $row[csf("job_quantity")]." ". $unit_of_measurement[$row[csf("order_uom")]]; ?></b></td>
                         <td>Plan Cut Qty</td>
                       <td><b><? echo $po_plun_cut_qty/$total_set_qnty." ". $unit_of_measurement[$row[csf("order_uom")]];?></b></td>
                    </tr>
                    <tr>
                    	<td>Order Numbers</td>
                        <td colspan="5"><? echo $job_in_orders; ?></td>
                    </tr>
                    <tr>
                    	<td>Knit Fabric Cons</td>
                        <td><b><? echo $row[csf("fab_knit_req_kg")];$fab_knit_req_kg_avg+=$row[csf("fab_knit_req_kg")]; ?> (Kg)</b></td>
	
                        <td>Woven Fabric Cons</td>
                        <td><b><? echo $row[csf("fab_woven_req_yds")];$fab_woven_req_yds_avg+= $row[csf("fab_woven_req_yds")];?> (Yds)</b></td>
                        <td>Price Per Unit</td>
                        <td><b><? echo $row[csf("avg_unit_price")]; ?> USD</b></td>
                    </tr>
                    <tr>
                    	<td>Avg Yarn Req</td>
                        <td><b><? echo $row[csf("fab_yarn_req_kg")] ?> (Kg)</b></td>
                        <td>Costing Per</td>
                        <td><b><? echo $costing_per[$row[csf("costing_per")]];?></b></td>
                        <td>Shipment Date </td>
                        <td><b><? echo change_date_format($pulich_ship_date); ?></b></td>
                    </tr>
                    <tr>
                    <td>Knit Fin Fabric Cons</td>
                        <td><b><? echo $row[csf("fab_knit_fin_req_kg")] ?> (Kg)</b></td>
                        <td>Woven Fin Fabric Cons</td>
                        <td><b><? echo $row[csf("fab_woven_fin_req_yds")]; ?>(Yds)</b></td>
                    	<td>GSM</td>
                        <td><b><? echo $gsm_weight_top.",".$gsm_weight_bottom ?></b></td>
                       
                    </tr>
                    <tr>
                    <td>SMV</td>
                        <td colspan="5"><b>
                        <?
							echo return_field_value("set_smv", "wo_po_details_master","job_no='".$row[csf("job_no")]."' and status_active =1 and is_deleted=0");

						?>
                        </b></td>
                    </tr>
                </table>
               
            <?	
			
			if($row[csf("costing_per")]==1){$order_price_per_dzn=12;$costing_for=" DZN";}
			else if($row[csf("costing_per")]==2){$order_price_per_dzn=1;$costing_for=" PCS";}
			else if($row[csf("costing_per")]==3){$order_price_per_dzn=24;$costing_for=" 2 DZN";}
			else if($row[csf("costing_per")]==4){$order_price_per_dzn=36;$costing_for=" 3 DZN";}
			else if($row[csf("costing_per")]==5){$order_price_per_dzn=48;$costing_for=" 4 DZN";}
			$order_job_qnty=$row[csf("job_quantity")];
			$avg_unit_price=$row[csf("avg_unit_price")];
			
	}//end first foearch
	
	
	//id, fab_yarn_req_kg,fab_woven_req_yds,fab_knit_req_kg,fab_amount,yarn_cons_qnty,yarn_amount,conv_req_qnty,conv_charge_unit,conv_amount,trim_cons,trim_rate,trim_amount,emb_amount,comar_rate,comar_amount,commis_rate,commis_amount	 	
	// 	costing_per_id 	order_uom_id 	fabric_cost 	fabric_cost_percent 	trims_cost 	trims_cost_percent 	embel_cost 	
	//embel_cost_percent 	comm_cost 	comm_cost_percent 	commission 	commission_percent 	lab_test 	lab_test_percent 	inspection 	
	//inspection_percent 	cm_cost,cm_cost_percent 	freight,freight_percent,common_oh,common_oh_percent,total_cost ,total_cost_percent
	// 	price_dzn,price_dzn_percent,margin_dzn,margin_dzn_percent,price_pcs_or_set,price_pcs_or_set_percent,margin_pcs_set,margin_pcs_set_percent,cm_for_sipment_sche	
	//margin_pcs_set,margin_pcs_set_percent,cm_for_sipment_sche
	
	
	//start	all summary report here -------------------------------------------
	
 	?>
    
    
        
         
 
       
      
      <?
	
	 $sql_new = "select fabric_cost,fabric_cost_percent,trims_cost,trims_cost_percent,embel_cost,embel_cost_percent,wash_cost,wash_cost_percent,comm_cost,comm_cost_percent,commission,commission_percent,lab_test,lab_test_percent,inspection,inspection_percent,cm_cost,cm_cost_percent,freight,freight_percent,currier_pre_cost,currier_percent,certificate_pre_cost,certificate_percent,common_oh,common_oh_percent,depr_amor_pre_cost,total_cost ,total_cost_percent,price_dzn,price_dzn_percent,margin_dzn,margin_dzn_percent,price_pcs_or_set,price_pcs_or_set_percent,margin_pcs_set,margin_pcs_set_percent,cm_for_sipment_sche
			from wo_pre_cost_dtls
			where job_no='".$txt_job_no."' and status_active=1 and is_deleted=0";
			
			$data_array_new=sql_select($sql_new);
			$summary_data=array();
            foreach( $data_array_new as $row_new )
            {
				$summary_data[price_dzn]=$row_new[csf("price_dzn")];
				$summary_data[price_dzn_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("price_dzn")];
				
			    $summary_data[commission]=$row_new[csf("commission")];
				$summary_data[commission_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("commission")];
				
				
				$summary_data[trims_cost]=$row_new[csf("trims_cost")];
				
				$summary_data[emb_cost]=$row_new[csf("embel_cost")];
				$summary_data[emb_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("embel_cost")];
				
				$summary_data[lab_test]=$row_new[csf("lab_test")];
				$summary_data[lab_test_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("lab_test")];
				
				$summary_data[inspection]=$row_new[csf("inspection")];
				$summary_data[inspection_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("inspection")];
				
				$summary_data[freight]=$row_new[csf("freight")];
				$summary_data[freight_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("freight")];
				
				$summary_data[currier_pre_cost]=$row_new[csf("currier_pre_cost")];
				$summary_data[currier_pre_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("currier_pre_cost")];

				$summary_data[certificate_pre_cost]=$row_new[csf("certificate_pre_cost")];
				$summary_data[certificate_pre_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("certificate_pre_cost")];
				$summary_data[wash_cost]=$row_new[csf("wash_cost")];
				$summary_data[wash_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("wash_cost")];
				
				$summary_data[OtherDirectExpenses]=$row_new[csf("lab_test")]+$row_new[csf("inspection")]+$row_new[csf("freight")]+$row_new[csf("currier_pre_cost")]+$row_new[csf("certificate_pre_cost")]+$row_new[csf("wash_cost")];
				
				$summary_data[OtherDirectExpenses_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$summary_data[OtherDirectExpenses];
				 
				$summary_data[cm_cost]=$row_new[csf("cm_cost")];
				$summary_data[cm_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("cm_cost")];
				
				$summary_data[comm_cost]=$row_new[csf("comm_cost")];
				$summary_data[comm_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("comm_cost")];
				
				$summary_data[common_oh]=$row_new[csf("common_oh")];
				$summary_data[common_oh_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("common_oh")];
				$summary_data[depr_amor_pre_cost]=$row_new[csf("depr_amor_pre_cost")];
				$summary_data[depr_amor_pre_cost_job]=($po_qty/($total_set_qnty*$order_price_per_dzn))*$row_new[csf("depr_amor_pre_cost")];
				
				
				
				//$summary_data[total_cost]=$row_new[csf("total_cost")];
				//$summary_data[trims_cost_percent]=$row_new[csf("trims_cost_percent")];
				//$summary_data[embel_cost_percent]=$row_new[csf("embel_cost_percent")];
				//$summary_data[embel_cost_percent]=$row_new[csf("embel_cost_percent")];
			}






$yarn_data=array();
$sql_yarn="select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.id as yarn_id,f.cons_qnty,f.avg_cons_qnty,f.rate,f.amount   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_yarn_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and  c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and d.id=f.fabric_cost_dtls_id   and e.cons !=0  and  a.job_no ='".$txt_job_no."' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 order by b.id,pre_cost_dtls_id";
$data_arr_yarn=sql_select($sql_yarn);
foreach($data_arr_yarn as $yarn_row)
{
    $costing_per_qty=0;
	$costing_per=$costing_per_arr[$yarn_row[csf('job_no')]];
	if($costing_per==1)
	{
	$costing_per_qty=12	;
	}
	if($costing_per==2)
	{
	$costing_per_qty=1;	
	}
	if($costing_per==3)
	{
	$costing_per_qty=24	;
	}
	if($costing_per==4)
	{
	$costing_per_qty=36	;
	}
	if($costing_per==5)
	{
	$costing_per_qty=48	;
	}

	$set_item_ratio=$gmtsitem_ratio_array[$yarn_row[csf('job_no')]][$yarn_row[csf('item_number_id')]];
	$reqyarnqnty =def_number_format(($yarn_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$yarn_row[csf("cons_qnty")],5,"");
	
	$yarnamount=def_number_format(($reqyarnqnty*$yarn_row[csf("RATE")]),5,"");

	//$yarnamount =def_number_format(($yarn_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$yarn_row[csf("amount")],5,"");

	
	$summary_data[yarn_cost][$yarn_row[csf("yarn_id")]]=$yarn_row[csf("amount")];
	$summary_data[yarn_cost_job]+=$yarnamount;
	//$summary_data[yarn_job_qty]+=$yarn_row[csf("plan_cut_qnty")];
	  //$yarn_data[$yarn_row[csf('job_no')]][$yarn_row[csf('id')]][$yarn_row[csf('item_number_id')]][$yarn_row[csf('country_id')]][$yarn_row[csf('color_number_id')]][$yarn_row[csf('size_number_id')]]['req_yarn_qnty']+=$reqyarnqnty;
	//$yarn_data[$yarn_row[csf('job_no')]][$yarn_row[csf('id')]][$yarn_row[csf('item_number_id')]][$yarn_row[csf('country_id')]][$yarn_row[csf('color_number_id')]][$yarn_row[csf('size_number_id')]]['yarn_amount']+=$yarnamount;

}


// Conversion 
$conv_data=array();
 $sql_conv="select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.id as con_id,f.cons_process,f.req_qnty,f.avg_req_qnty,f.charge_unit,f.amount,f.color_break_down   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and d.id=f.fabric_description and e.pre_cost_fabric_cost_dtls_id=f.fabric_description  and e.cons !=0 and  a.job_no ='".$txt_job_no."' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1
UNION ALL
select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.id as con_id,f.cons_process,f.req_qnty,f.avg_req_qnty,f.charge_unit,f.amount,f.color_break_down   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and f.fabric_description=0  and e.cons !=0  and  a.job_no ='".$txt_job_no."' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 ";
$data_arr_conv=sql_select($sql_conv);
foreach($data_arr_conv as $conv_row)
{
    $costing_per_qty=0;
	$costing_per=$costing_per_arr[$conv_row[csf('job_no')]];
	if($costing_per==1)
	{
	$costing_per_qty=12	;
	}
	if($costing_per==2)
	{
	$costing_per_qty=1;	
	}
	if($costing_per==3)
	{
	$costing_per_qty=24	;
	}
	if($costing_per==4)
	{
	$costing_per_qty=36	;
	}
	if($costing_per==5)
	{
	$costing_per_qty=48	;
	}
	
	$set_item_ratio=$gmtsitem_ratio_array[$conv_row[csf('job_no')]][$conv_row[csf('item_number_id')]];
	$convcolorrate=array();
	if($conv_row[csf('color_break_down')] !="")
	{
		$arr_1=explode("__",$conv_row[csf('color_break_down')]);
		for($ci=0;$ci<count($arr_1);$ci++)
		{
		$arr_2=explode("_",$arr_1[$ci]);
		$convcolorrate[$arr_2[0]]=$arr_2[1];
			
		}
	}
	//print_r($convcolorrate);
	//echo "<br/>";
	$convrate=0;
	$convqnty =def_number_format(($conv_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$conv_row[csf("req_qnty")],5,"");

	/*if($conv_row[csf('color_break_down')] !="")
	{
	$convrate=$convcolorrate[$conv_row[csf('color_number_id')]];
	}
	else
	{
	$convrate=$conv_row[csf('charge_unit')];
	}*/
	$convrate=$conv_row[csf('charge_unit')];
	$convamount=def_number_format($convqnty*$convrate,5,"");

	//$convamount =def_number_format(($conv_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$conv_row[csf("amount")],5,"");
	
	//$conv_data[$conv_row[csf('job_no')]][$conv_row[csf('id')]][$conv_row[csf('item_number_id')]][$conv_row[csf('country_id')]][$conv_row[csf('color_number_id')]][$conv_row[csf('size_number_id')]]['conv_qnty']+=$convqnty;
	$conv_data[cons_process][$conv_row[csf('con_id')]]=$conv_row[csf('cons_process')];
	$conv_data[amount][$conv_row[csf('con_id')]]=$conv_row[csf('amount')];
	$conv_data[amount_job][$conv_row[csf('con_id')]]+=$convamount;
	$summary_data[conver_cost_job]+=$convamount;

}

//die;
//Conversion End

//start	Trims Cost part report here -------------------------------------------
   	$sql_trim = "select id, job_no, trim_group,description,brand_sup_ref, cons_uom, cons_dzn_gmts, rate, amount, apvl_req, nominated_supp,status_active
			from wo_pre_cost_trim_cost_dtls  
			where job_no='".$txt_job_no."'";
	$data_array_trim=sql_select($sql_trim);
	$total_trims_cost=0; 
            foreach( $data_array_trim as $row_trim )
            { 
			   $order_qty_tr=0;
			   $dtls_data=sql_select("select po_break_down_id,cons,country_id from wo_pre_cost_trim_co_cons_dtls where wo_pre_cost_trim_cost_dtls_id=".$row_trim[csf("id")]." and cons !=0");
			   foreach($dtls_data as $dtls_data_row )
			   {
				   if($dtls_data_row[csf('country_id')]==0)
					 {
						 $txt_country_cond="";
					 }
					 else
					 {
						 $txt_country_cond ="and c.country_id in (".$dtls_data_row[csf('country_id')].")";
					 }
					 
					 $sql_po_qty=sql_select("select sum(c.order_quantity) as order_quantity,(sum(c.order_quantity)/a.total_set_qnty) as order_quantity_set  from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id and  b.id=".$dtls_data_row[csf('po_break_down_id')]."  $txt_country_cond  and a.status_active=1 and b.status_active=1 and c.status_active=1 group by b.id,a.total_set_qnty");
	                 list($sql_po_qty_row)=$sql_po_qty;
	                 $po_qty=$sql_po_qty_row[csf('order_quantity_set')];
					 $order_qty_tr+=$po_qty;
			   }
				//$row[csf("cons_dzn_gmts")] = $row[csf("cons_dzn_gmts")]/$order_price_per_dzn*$order_qty_tr;
				$trim_amount = $row_trim[csf("amount")]/$order_price_per_dzn*$order_qty_tr;
				
 				//$trim_group=return_library_array( "select item_name,id from  lib_item_group where id=".$row[csf("trim_group")], "id", "item_name" ); 
				$total_trims_cost += $trim_amount;
				$summary_data[trims_cost_job]+=$trim_amount;
			}

//End	Trims Cost part report here -------------------------------------------


//-----------------------reza

$NetFOBValue=$summary_data[price_dzn]-$summary_data[commission];
$interest_expense=$NetFOBValue*$financial_para[interest_expense]/100;
$income_tax=$NetFOBValue*$financial_para[income_tax]/100;
foreach($conv_data[cons_process] as $key => $value){ 
$tot_conv_cost+=$conv_data[amount][$key];
}
$tot_amount_usd= array_sum($summary_data[yarn_cost])+$tot_conv_cost+$summary_data[trims_cost]+$summary_data[emb_cost]+$summary_data[lab_test]+$summary_data[inspection]+$summary_data[freight]+$summary_data[currier_pre_cost]+$summary_data[certificate_pre_cost]+$summary_data[wash_cost]+$summary_data[cm_cost]+$summary_data[comm_cost]+$summary_data[common_oh]+$summary_data[depr_amor_pre_cost]+$interest_expense+$income_tax+$summary_data[commission];
//----------------------


	  ?>
       <div style="margin-top:15px">
         <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
          <tr style="font-weight:bold">
                            
                            <td width="380" colspan="5">Order Porfitability</td>
                                               
                        </tr>
                        <tr style="font-weight:bold">
                            <td width="80">Line Items</td>
                            <td width="380">Particulars</td>
                            <td width="100">Amount (USD)/<? echo $costing_for; ?></td>
                            <td width="100">Total Value</td>
                            <td width="100">%</td>                     
                        </tr>
                        <!--<tr>
                            <td width="80">1</td>
                            <td width="380" align="left" style="font-weight:bold">Gross FOB Value</td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($summary_data[price_dzn],4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($summary_data[price_dzn_job],4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($summary_data[price_dzn_job]/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        <!--<tr>
                            <td width="80">2</td>
                            <td width="380" align="left" style=" padding-left:15px">Less: commission</td>
                            <td width="100" align="right"><? //echo number_format($summary_data[commission],4); ?></td>
                            <td width="100" align="right"><? //echo number_format($summary_data[commission_job],4); ?></td>
                            <td width="180" align="right"><? //echo number_format(($summary_data[commission_job]/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        <!--<tr>
                           <td width="80">3</td>
                            <?
							$NetFOBValue=$summary_data[price_dzn]-$summary_data[commission];
							$NetFOBValue_job=$summary_data[price_dzn_job]-$summary_data[commission_job];
							?>
                            <td width="380" align="left" style="font-weight:bold"><b>Net FOB Value (1-2)</b></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($NetFOBValue,4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($NetFOBValue_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($NetFOBValue_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        <!--<tr>
                            <td width="80">4</td>
                            <td width="380" align="left" style="font-weight:bold"><b>Less: Cost of Material & Services (5+6+7+8+9) </b></td>
                            <?
							$Less_Cost_Material_Services=array_sum($summary_data[yarn_cost])+array_sum($conv_data[amount])+$summary_data[trims_cost]+$summary_data[emb_cost]+$summary_data[lab_test]+$summary_data[inspection]+$summary_data[freight]+$summary_data[currier_pre_cost]+$summary_data[certificate_pre_cost]+$summary_data[wash_cost];
							
							$Less_Cost_Material_Services_job=$summary_data[yarn_cost_job]+$summary_data[conver_cost_job]+$summary_data[trims_cost_job]+$summary_data[emb_cost_job]+$summary_data[OtherDirectExpenses_job];
							//+$summary_data[lab_test]+$summary_data[inspection]+$summary_data[freight]+$summary_data[currier_pre_cost]+$summary_data[certificate_pre_cost]+$summary_data[wash_cost];
							?>
                            <td width="100" align="right" style="font-weight:bold"> <? //echo number_format($Less_Cost_Material_Services,4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($Less_Cost_Material_Services_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($Less_Cost_Material_Services_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                       <tr>
                            <td width="80">1</td>
                            <td width="380" align="left" style=" padding-left:100px;">Yarn Cost</td>
                            <td width="100" align="right" > <? echo number_format(array_sum($summary_data[yarn_cost]),4); ?></td>
                            <td width="100" align="right"> <? $a= number_format($summary_data[yarn_cost_job],4); echo $a;$tot_val+=str_replace(',','',$a);?></td>
                            <td width="180" align="right"><? $a= number_format((array_sum($summary_data[yarn_cost])/$tot_amount_usd)*100,4); echo $a; $tot_per+=$a?></td>                     
                        </tr>
                        <tr>
                            <td width="80" valign="top">2</td>
                            <td width="380" align="left" style=" padding-left:100px" valign="bottom">

                                <table width="100%">
                                <tr><td width="180">Conversion Cost</td></tr>
                                </table>
                            
                                <table border="1" class="rpt_table" rules="all">
                                <? foreach($conv_data[cons_process] as $key => $value){ ?>
                                <tr>
                                <td width="180" align="left"><? echo $conversion_cost_head_array[$conv_data[cons_process][$key]]; ?></td>
                               
                                </tr>
                                <? }?>
                                </table>
                            </td>
                            
                            <td width="100" align="right" valign="bottom">
							<? //echo number_format(array_sum($conv_data[amount]),4); ?>
                            
                             <table>
                            <tr>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format(array_sum($conv_data[amount]),4); ?></td>
                            </tr>
                            </table>
                            
                            <table border="1" class="rpt_table" rules="all" valign="bottom">
                            <? foreach($conv_data[cons_process] as $key => $value){ ?>
                            <tr>
                            
                            <td width="100" align="right"><? echo number_format($conv_data[amount][$key],4);?></td>
                            </tr>
                            <? }?>
                            </table>
                            </td>
                            <td width="100" align="right" valign="bottom">
							
                            <table width="100%">
                            <tr>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($summary_data[conver_cost_job],4); ?></td>
                            </tr>
                            </table>
                            
                            <table border="1" class="rpt_table" rules="all">
                            <? foreach($conv_data[cons_process] as $key => $value){ ?>
                            <tr>
                            
                            <td width="100" align="right"><? echo number_format($conv_data[amount_job][$key],4);$tot_val+=number_format($conv_data[amount_job][$key],4)?></td>
                            </tr>
                            <? }?>
                            </table>
                            </td>
                            <td width="180" align="right" valign="bottom">
							
                            <table width="100%">
                            <tr>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format(($summary_data[conver_cost_job]/$summary_data[price_dzn_job])*100,4);?></td>
                            </tr>
                            </table>
                            
                            <table border="1" class="rpt_table" rules="all">
                            <? foreach($conv_data[cons_process] as $key => $value){ ?>
                            <tr>
                            
                            <td width="180" align="right"><? $a= number_format(($conv_data[amount][$key]/$tot_amount_usd)*100,4); echo $a;?></td>
                            </tr>
                            <? }?>
                            </table>
                            </td>                     
                        </tr>
                        
                        <tr>
                            <td width="80">3</td>
                            <td width="380" align="left" style=" padding-left:100px;" >Trim Cost</td>
                            <td width="100" align="right"> <? echo number_format($summary_data[trims_cost],4); ?></td>
                            <td width="100" align="right"><? $a= number_format($summary_data[trims_cost_job],4); echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[trims_cost]/$tot_amount_usd)*100,4);  echo $a;?></td>                     
                        </tr>
                        <tr>
                            <td width="80">4</td>
                            <td width="380" align="left" style=" padding-left:100px;">Embelishment Cost</td>
                            <td width="100" align="right"> <? echo number_format($summary_data[emb_cost],4); ?></td>
                            <td width="100" align="right"><? $a= number_format($summary_data[emb_cost_job],4); echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[emb_cost]/$tot_amount_usd)*100,4); echo $a;?></td>                     
                        </tr>
                        <tr>
                         <?
						 //$OtherDirectExpenses=$summary_data[lab_test]+$summary_data[inspection]+$summary_data[freight]+$summary_data[currier_pre_cost]+$summary_data[certificate_pre_cost]+$summary_data[wash_cost];
						  
							//$OtherDirectExpenses_job_qty=($po_qty/($total_set_qnty*$order_price_per_dzn))*$OtherDirectExpenses;
							
						 ?>
                            <td width="80" valign="top">5</td>
                            <td width="380" align="left" style=" padding-left:100px" valign="bottom">
                            
                            <table width="100%">
                            <tr>
                            <td>Other Direct Expenses</td>
                           
                            </tr>
                            </table>
                            
                
                            <table border="1" class="rpt_table" rules="all" width="100%">
                            
                            <tr>
                            <td width="180" align="left">Lab Test</td>
                            
                            </tr>
                            
                            <tr>
                            <td width="180" align="left">Inspection</td>
                           
                            </tr>
                            
                            <tr>
                            <td width="180" align="left">Freight Cost</td>
                            
                            </tr>
                            
                            <tr>
                            <td width="180" align="left">Courier Cost</td>
                            
                            </tr>
                            
                             <tr>
                            <td width="180" align="left">Certificate Cost</td>
                           
                            </tr>
                            
                            <tr>
                            <td width="180" align="left">Garments Wash Cost</td>
                           
                            </tr>
                            
                            </table>
                            </td>
                            <td width="100" align="right" valign="bottom">
                            <table>
                            <tr>
                            <td width="100" align="right" ><? //echo number_format($summary_data[OtherDirectExpenses],4); ?></td>
                            </tr>
                            </table>
                            <table border="1" class="rpt_table" rules="all">
                            
                            <tr>
                            
                            <td width="100" align="right"><? echo number_format($summary_data[lab_test],4);?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="100" align="right"><? echo number_format($summary_data[inspection],4);?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="100" align="right"><? echo number_format($summary_data[freight],4);?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="100" align="right"><? echo number_format($summary_data[currier_pre_cost],4);?></td>
                            </tr>
                            
                             <tr>
                           
                            <td width="100" align="right"><? echo number_format($summary_data[certificate_pre_cost],4);?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="100" align="right"><? echo number_format($summary_data[wash_cost],4);?></td>
                            </tr>
                            
                            </table>
                            </td>
                            
                            
                            <td width="100" align="right" valign="bottom">
							<? //echo number_format($summary_data[OtherDirectExpenses_job],4); ?>
                            <table>
                            <tr>
                            <td width="100" align="right"><? //echo number_format($summary_data[OtherDirectExpenses_job],4); ?></td>
                            </tr>
                            </table>
                            <table border="1" class="rpt_table" rules="all">
                            
                            <tr>
                            
                            <td width="100" align="right"><? $a= number_format($summary_data[lab_test_job],4); echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="100" align="right"><? $a= number_format($summary_data[inspection_job],4);echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="100" align="right"><? $a= number_format($summary_data[freight_job],4);echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="100" align="right"><? $a= number_format($summary_data[currier_pre_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                             <tr>
                           
                            <td width="100" align="right"><? $a= number_format($summary_data[certificate_pre_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="100" align="right"><? $a= number_format($summary_data[wash_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a); ?></td>
                            </tr>
                            
                            </table>
                            </td>
                            <td width="180" align="right" valign="bottom">
							
                            <table>
                            <tr>
                            <td width="180" align="right"><? //echo number_format(($summary_data[OtherDirectExpenses_job]/$tot_amount_usd)*100,4);?></td>
                            </tr>
                            </table>
                            <table border="1" class="rpt_table" rules="all">
                            
                            <tr>
                            
                            <td width="180" align="right"><? $a= number_format(($summary_data[lab_test]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="180" align="right"><? $a= number_format(($summary_data[inspection]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                            <tr>
                            
                            <td width="180" align="right"><? $a= number_format(($summary_data[freight]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="180" align="right"><? $a= number_format(($summary_data[currier_pre_cost]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                             <tr>
                           
                            <td width="180" align="right"><? $a= number_format(($summary_data[certificate_pre_cost]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                            <tr>
                           
                            <td width="180" align="right"><? $a= number_format(($summary_data[wash_cost]/$tot_amount_usd)*100,4);echo $a;?></td>
                            </tr>
                            
                            </table>
                            </td>                     
                        </tr>
                         <!--<tr>
                            <td width="80">10</td>
                            <td width="380" align="left" style="font-weight:bold">Contributions/Value Additions (3-4)</td>
                            <?
							$Contribution_Margin=$NetFOBValue-$Less_Cost_Material_Services;
							$Contribution_Margin_job=$NetFOBValue_job-$Less_Cost_Material_Services_job;
							?>
                            <td width="100" align="right" style="font-weight:bold"> <? //echo number_format($Contribution_Margin,4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($Contribution_Margin_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($Contribution_Margin_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        <tr>
                            <td width="80">6</td>
                            <td width="380" align="left" style=" padding-left:15px">CM Cost </td>
                            <td width="100" align="right"><? echo number_format($summary_data[cm_cost],4); ?> </td>
                            <td width="100" align="right"><? $a= number_format($summary_data[cm_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[cm_cost]/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        <!--<tr>
                            <td width="80">12</td>
                            <td width="380" align="left" style="font-weight:bold">Gross Profit (10-11)</td>
                            <?
							$Gross_Profit=$Contribution_Margin-$summary_data[cm_cost];
							$Gross_Profit_job=$Contribution_Margin_job-$summary_data[cm_cost_job];
							?>
                            <td width="100" align="right" style="font-weight:bold"> <? //echo number_format($Gross_Profit,4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($Gross_Profit_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($Gross_Profit_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        
                        <tr>
                            <td width="80">7</td>
                            <td width="380" align="left" style=" padding-left:15px">Commercial Cost</td>
                            
                            <td width="100" align="right"> <? echo number_format( $summary_data[comm_cost],4); ?></td>
                            <td width="100" align="right"><? $a= number_format( $summary_data[comm_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[comm_cost]/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        <tr>
                            <td width="80">8</td>
                            <td width="380" align="left" style=" padding-left:15px">Operating Expensees</td>
                            
                            <td width="100" align="right"><? echo number_format( $summary_data[common_oh],4); ?> </td>
                            <td width="100" align="right"><? $a= number_format( $summary_data[common_oh_job],4);echo $a; $tot_val+=str_replace(',','',$a);  ?> </td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[common_oh]/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        
                        <!--<tr >
                            <td width="80">15</td>
                            <td width="380" align="left" style="font-weight:bold">Operating Profit/ Loss (12-(13+14))</td>
                            <?
							$OperatingProfitLoss=$Gross_Profit-($summary_data[comm_cost]+$summary_data[common_oh]);
							$OperatingProfitLoss_job=$Gross_Profit_job-($summary_data[comm_cost_job]+$summary_data[common_oh_job]);
							?>
                            <td width="100" align="right" style="font-weight:bold"> <? //echo number_format($OperatingProfitLoss,4); ?></td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format($OperatingProfitLoss_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($OperatingProfitLoss_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                         <tr>
                            <td width="80">9</td>
                            <td width="380" align="left" style=" padding-left:15px">Depreciation & Amortization </td>
                            
                            <td width="100" align="right"> <? echo number_format( $summary_data[depr_amor_pre_cost],4); ?></td>
                            <td width="100" align="right"><? $a= number_format( $summary_data[depr_amor_pre_cost_job],4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[depr_amor_pre_cost]/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        
                        <tr>
                        <?
						$interest_expense=$NetFOBValue*$financial_para[interest_expense]/100;
						$income_tax=$NetFOBValue*$financial_para[income_tax]/100;
						$interest_expense_job=$NetFOBValue_job*$financial_para[interest_expense]/100;
						$income_tax_job=$NetFOBValue_job*$financial_para[income_tax]/100;
						?>
                            <td width="80">10</td>
                            <td width="380" align="left" style=" padding-left:15px">Interest </td>
                            
                            <td width="100" align="right"> <? echo number_format( $interest_expense,4); ?></td>
                            <td width="100" align="right"><? $a= number_format( $interest_expense_job,4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($interest_expense/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                         <tr>
                            <td width="80">11</td>
                            <td width="380" align="left" style=" padding-left:15px">Income Tax</td>
                            
                            <td width="100" align="right"> <? echo number_format( $income_tax,4); ?></td>
                            <td width="100" align="right"><? $a= number_format( $income_tax_job,4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($income_tax/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        <!--<tr>
                            <? 
							$Netprofit=$OperatingProfitLoss-($summary_data[depr_amor_pre_cost]+$interest_expense+$income_tax);
							$Netprofit_job=$OperatingProfitLoss_job-($summary_data[depr_amor_pre_cost_job]+$interest_expense_job+$income_tax_job);
							?>
                            <td width="80">12</td>
                            <td width="380" align="left" style="font-weight:bold">Net Profit (15-(16+17+18))</td>
                            
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format( $Netprofit,4); ?> </td>
                            <td width="100" align="right" style="font-weight:bold"><? //echo number_format( $Netprofit_job,4); ?></td>
                            <td width="180" align="right" style="font-weight:bold"><? //echo number_format(($Netprofit_job/$tot_amount_usd)*100,4);?></td>                     
                        </tr>-->
                        
                        
                        <tr>
                            <td width="80">12</td>
                            <td width="380" align="left" style=" padding-left:15px">Commission</td>
                            <td width="100" align="right"><? echo number_format($summary_data[commission],4); ?></td>
                            <td width="100" align="right"><? $a= number_format($summary_data[commission_job],4);echo $a; $tot_val+=str_replace(',','',$a);  ?></td>
                            <td width="180" align="right"><? $a= number_format(($summary_data[commission]/$tot_amount_usd)*100,4);echo $a;?></td>                     
                        </tr>
                        
                        <tr>
                            <td width="380" align="center" colspan="2"><b>Total Cost:</b></td>
                            <td width="100" align="right"><? echo $tot_amount_usd; ?></td>
                            <td width="100" align="right"><? echo $tot_val; ?></td>
                            <td width="180" align="right"><? echo ($tot_amount_usd/$tot_amount_usd)*100; ?></td>                     
                        </tr>
                        
                        
                        </table>
         </div>
      <?
	//End all summary report here -------------------------------------------
	
	
	
	//2	All Fabric Cost part here------------------------------------------- 	   	
	$sql = "select id, job_no, body_part_id, fab_nature_id, color_type_id, fabric_description, avg_cons,avg_cons_yarn, fabric_source,gsm_weight, rate, amount,avg_finish_cons,status_active   
			from wo_pre_cost_fabric_cost_dtls 
			where job_no='".$txt_job_no."'";
			
			
	$data_array=sql_select($sql);
	$knit_fab="";$woven_fab="";
 		 
		$knit_subtotal_avg_cons=0;
		$knit_subtotal_amount=0;
		$woven_subtotal_avg_cons=0;
		$woven_subtotal_amount=0;
		$grand_total_amount=0;
        $i=2;$j=2;
		foreach( $data_array as $row )
        {
            if($row[csf("fab_nature_id")]==2)//knit fabrics
			{
				$item_descrition = $body_part[$row[csf("body_part_id")]].", ".$color_type[$row[csf("color_type_id")]].", ".$row[csf("fabric_description")].", ".$row[csf("gsm_weight")];
				$i++;	
                $knit_fab .= '<tr>
                    <td align="left">'.$item_descrition.'</td>
                    <td align="left">'.$fabric_source[$row[csf("fabric_source")]].'</td>
                    <td align="right">'.number_format($row[csf("avg_cons")],4).'</td>
					 <td align="right">'.number_format($row[csf("avg_cons_yarn")],4).'</td>
                    <td align="right">'.number_format($row[csf("rate")],4).'</td>
                    <td align="right">'.number_format($row[csf("avg_cons_yarn")]*$row[csf("rate")],4).'</td>  
                </tr>';		
            
				$knit_subtotal_avg_cons += $row[csf("avg_cons")];
				$knit_subtotal_avg_cons_yarn += $row[csf("avg_cons_yarn")];
				$knit_subtotal_amount += $row[csf("avg_cons_yarn")]*$row[csf("rate")]; 
			}
			
			if($row[csf("fab_nature_id")]==3)//woven fabrics
			{
				$item_descrition = $body_part[$row[csf("body_part_id")]].", ".$color_type[$row[csf("color_type_id")]].", ".$row[csf("fabric_description")].", ".$row[csf("gsm_weight")];
				$j++;
                $woven_fab .= '<tr>
                    <td align="left">'.$item_descrition.'</td>
                    <td align="left">'.$fabric_source[$row[csf("fabric_source")]].'</td>
                    <td align="right">'.number_format($row[csf("avg_cons")],4).'</td>
					<td align="right">'.number_format($row[csf("avg_cons_yarn")],4).'</td>
                    <td align="right">'.number_format($row[csf("rate")],4).'</td>
                    <td align="right">'.number_format($row[csf("avg_cons_yarn")]*$row[csf("rate")],4).'</td>  
                </tr>';		
             
				$woven_subtotal_avg_cons += $row[csf("avg_cons")];
				$woven_subtotal_avg_cons_yarn += $row[csf("avg_cons_yarn")];
				$woven_subtotal_amount += $row[csf("avg_cons_yarn")]*$row[csf("rate")]; 
			}
        }	
	
		$knit_fab= '<div style="margin-top:15px">
				<table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
					<label><b>All Fabric Cost  </b></label>
						<tr style="font-weight:bold"  align="center">
							<td width="80" rowspan="'.$i.'" ><div><b>Knit Fabric</b></div></td>
							<td width="350">Description</td>
							<td width="100">Source</td>
							<td width="100">Fab. Cons/Dzn</td>
							<td width="100">Avg. Fab. Cons/Dzn</td>
							<td width="100">Rate (USD)</td>
							<td width="100">Amount (USD)</td>
						</tr>'.$knit_fab;
		$woven_fab= '<tr><td colspan="7">&nbsp;</td></tr><tr>
						<td width="80" rowspan="'.$j.'"><div><b>Woven Fabric</b></div></td></tr>'.$woven_fab;	
						
		//knit fabrics table here
		$fab_knit_req_kg_avg_amount=$knit_subtotal_amount/$knit_subtotal_avg_cons*$fab_knit_req_kg_avg;
		$knit_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="2" align="left">Sub Total</td>
						<td align="right">'.number_format($knit_subtotal_avg_cons,4).'</td>
						<td align="right">'.number_format($knit_subtotal_avg_cons_yarn,4).'</td>
						<td></td>
						<td align="right">'.number_format($knit_subtotal_amount,4).'</td>
					</tr>';
					/*$knit_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="2" align="left">Sub Total (Avg)</td>
						<td align="right">'.number_format($fab_knit_req_kg_avg,4).'</td>
						<td align="right">'.number_format($fab_knit_req_kg_avg,4).'</td>
						<td></td>
						<td align="right">'.number_format($fab_knit_req_kg_avg_amount,4).'</td>
					</tr>';*/
					if($zero_value==1)
					{
  		               echo $knit_fab;
					}
					else
					{
						if($row[csf("avg_cons")]>0)
						{
							echo $knit_fab;
						}
						else
						{
							echo "";
						}
						
					}
		
		//woven fabrics table here 
		$fab_woven_req_yds_avg_amount=$woven_subtotal_amount/$woven_subtotal_avg_cons*$fab_woven_req_yds_avg;
		$woven_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="2" align="left">Sub Total</td>
						<td align="right">'.number_format($woven_subtotal_avg_cons,4).'</td>
						<td align="right">'.number_format($woven_subtotal_avg_cons_yarn,4).'</td>
						<td></td>
						<td align="right">'.number_format($woven_subtotal_amount,4).'</td>
					</tr>';
					/*$woven_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="2" align="left">Sub Total (Avg)</td>
						<td align="right">'.number_format($fab_woven_req_yds_avg,4).'</td>
						<td align="right">'.number_format($fab_woven_req_yds_avg,4).'</td>
						<td></td>
						<td align="right">'.number_format($fab_woven_req_yds_avg_amount,4).'</td>
					</tr>';*/
   					$woven_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="4" align="left">Total</td>
						<td align="right"></td>
						<td></td>
						<td align="right">'.number_format(($woven_subtotal_amount+$knit_subtotal_amount),4).'</td>
					</tr></table></div>';
					/*$woven_fab .='<tr class="rpt_bottom" style="font-weight:bold">
						<td colspan="4" align="left">Total (Avg)</td>
						<td align="right"></td>
						<td></td>
						<td align="right">'.number_format(($fab_woven_req_yds_avg_amount+$fab_knit_req_kg_avg_amount),4).'</td>
					</tr></table></div>';*/
        // echo $woven_fab; 
		 if($zero_value==1)
					{
  		               echo $woven_fab;
					}
					else
					{
						if($row[csf("avg_cons")]>0)
						{
							echo $woven_fab;
						}
						else
						{
							echo "";
						}
						
					}
  		$grand_total_amount = $knit_subtotal_amount+$woven_subtotal_amount;
		//end 	All Fabric Cost part report-------------------------------------------
  	
	
		//Start	Yarn Cost part report here -------------------------------------------
		$lib_yarn_count=return_library_array( "select yarn_count,id from lib_yarn_count", "id", "yarn_count"  );
		//mysql
		/*$sql = "select id, count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id, cons_ratio, sum(cons_qnty) as cons_qnty, rate, sum(amount) as amount
				from wo_pre_cost_fab_yarn_cost_dtls 
				where job_no=".$txt_job_no." group by count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id, rate";*/
				//oracle 
				 $sql = "select min(id) as id, count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id, min(cons_ratio) as cons_ratio , sum(cons_qnty) as cons_qnty, rate, sum(amount) as amount
				from wo_pre_cost_fab_yarn_cost_dtls 
				where job_no='".$txt_job_no."' group by count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id, rate";
		$data_array=sql_select($sql);
		if($zero_value==1)
		{
		?>
        <div style="margin-top:15px">
        	<table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
                <tr style="font-weight:bold">
                    <td width="70" rowspan="<? echo count($data_array)+2; ?>"><div><b>Yarn Cost</b></div></td>
                    <td width="350">Yarn Desc</td>
                    <td width="100">Yarn Qnty</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
			<?
            $total_qnty=0;$total_amount=0;
			foreach( $data_array as $row )
            { 
				if($row[csf("percent_one")]==100)
					$item_descrition = $lib_yarn_count[$row[csf("count_id")]]." ".$composition[$row[csf("copm_one_id")]]." ".$row[csf("percent_one")]."% ".$yarn_type[$row[csf("type_id")]];
            	else
					$item_descrition = $lib_yarn_count[$row[csf("count_id")]]." ".$composition[$row[csf("copm_one_id")]]." ".$row[csf("percent_one")]."% ".$composition[$row[csf("copm_two_id")]]." ".$row[csf("percent_two")]."% ".$yarn_type[$row[csf("type_id")]];
 			
			?>	 
                <tr>
                    <td align="left"><? echo $item_descrition; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_qnty")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
				 $total_qnty += $row[csf("cons_qnty")];
				 $total_amount += $row[csf("amount")];
            }
            ?>
            	<tr class="rpt_bottom" style="font-weight:bold">
                    <td>Total</td>
                    <td align="right"><? echo number_format($total_qnty,4); ?></td>
                    <td></td>
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>
        	</table>
      </div>
      <?
	  $grand_total_amount +=$total_amount;
	  }
	  else
	  {
		  if($fabric_cost>0)
		  {
		  ?>
           <div style="margin-top:15px">
        	<table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
                <tr style="font-weight:bold">
                    <td width="70" rowspan="<? echo count($data_array)+2; ?>"><div class="verticalText"><b>Yarn Cost</b></div></td>
                    <td width="350">Yarn Desc</td>
                    <td width="100">Yarn Qnty</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
			<?
            $total_qnty=0;$total_amount=0;
			foreach( $data_array as $row )
            { 
				if($row[csf("percent_one")]==100)
					$item_descrition = $lib_yarn_count[$row[csf("count_id")]]." ".$composition[$row[csf("copm_one_id")]]." ".$row[csf("percent_one")]."% ".$yarn_type[$row[csf("type_id")]];
            	else
					$item_descrition = $lib_yarn_count[$row[csf("count_id")]]." ".$composition[$row[csf("copm_one_id")]]." ".$row[csf("percent_one")]."% ".$composition[$row[csf("copm_two_id")]]." ".$row[csf("percent_two")]."% ".$yarn_type[$row[csf("type_id")]];
 			
			?>	 
                <tr>
                    <td align="left"><? echo $item_descrition; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_qnty")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
				 $total_qnty += $row[csf("cons_qnty")];
				 $total_amount += $row[csf("amount")];
            }
            ?>
            	<tr class="rpt_bottom" style="font-weight:bold">
                    <td>Total</td>
                    <td align="right"><? echo number_format($total_qnty,4); ?></td>
                    <td></td>
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>
        	</table>
      </div>
      <?
	      $grand_total_amount +=$total_amount;
		  }
		  else
		  {
			 echo ""; 
		  }
	  }
	//End Yarn Cost part report here -------------------------------------------
  	
  
  
  	//start	Conversion Cost to Fabric report here -------------------------------------------
   	$sql = "select a.id,a.fabric_description as fabric_description_id, a.job_no, a.cons_process, a.req_qnty, a.charge_unit, a.amount, a.status_active,b.body_part_id,b.fab_nature_id,b.color_type_id,b.fabric_description 
			from wo_pre_cost_fab_conv_cost_dtls a left join wo_pre_cost_fabric_cost_dtls b on a.job_no=b.job_no and a.fabric_description=b.id
			where a.job_no='".$txt_job_no."' ";
	$data_array=sql_select($sql);
	if($zero_value==1)
	{
	?>

        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
                <tr style="font-weight:bold">
                    <td width="80" rowspan="<? echo count($data_array)+3; ?>"><div><b>Conversion Cost to Fabric</b></div></td>
                    <td width="350">Particulars</td>
                    <td width="100">Process</td>
                    <td width="100">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
			if($row[csf("fabric_description_id")] !=0)
			{
 				$item_descrition = $body_part[$row[csf("body_part_id")]].", ".$color_type[$row[csf("color_type_id")]].", ".$row[csf("fabric_description")];
			}
			else
			{
				$item_descrition = "All Fabrics";
			}
			?>	 
                <tr>
                    <td align="left"><? echo $item_descrition; ?></td>
                    <td align="left"><? echo $conversion_cost_head_array[$row[csf("cons_process")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("req_qnty")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("charge_unit")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="4">Total</td>                    
                    <td align="right"><? echo $total_amount; ?></td>
                </tr>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td align="left" colspan="4">Total Fabric Cost</td>                    
                    <td align="right"><? echo number_format(($grand_total_amount+$total_amount),4); ?></td>
                </tr>
            </table>
      </div>
      <?
	}
	else
	{
		if($fabric_cost>0)
		{
	?>
     <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
                <tr style="font-weight:bold">
                    <td width="80" rowspan="<? echo count($data_array)+3; ?>"><div><b>Conversion Cost to Fabric</b></div></td>
                    <td width="350">Particulars</td>
                    <td width="100">Process</td>
                    <td width="100">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
			if($row[csf("fabric_description_id")] !=0)
			{
 				$item_descrition = $body_part[$row[csf("body_part_id")]].", ".$color_type[$row[csf("color_type_id")]].", ".$row[csf("fabric_description")];
			}
			else
			{
				$item_descrition = "All Fabrics";
			}
			?>	 
                <tr>
                    <td align="left"><? echo $item_descrition; ?></td>
                    <td align="left"><? echo $conversion_cost_head_array[$row[csf("cons_process")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("req_qnty")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("charge_unit")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="4">Total</td>                    
                    <td align="right"><? echo $total_amount; ?></td>
                </tr>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td align="left" colspan="4">Total Fabric Cost</td>                    
                    <td align="right"><? echo number_format(($grand_total_amount+$total_amount),4); ?></td>
                </tr>
            </table>
      </div>
    <?	
		}
		else
		{
			echo "";
		}
	}
	//End Conversion Cost to Fabric report here -------------------------------------------
  	
  
 
  	//start	Trims Cost part report here -------------------------------------------
   	$sql = "select id, job_no, trim_group,description,brand_sup_ref, cons_uom, cons_dzn_gmts, rate, amount, apvl_req, nominated_supp,status_active
			from wo_pre_cost_trim_cost_dtls  
			where job_no='".$txt_job_no."'";
	$data_array=sql_select($sql);
	if($zero_value==1)
	{
	?>
 

        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Trims Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Item Group</td>
                    <td width="150">Description</td>
                    <td width="150">Brand/Supp Ref</td>
                    <td width="100">UOM</td>
                    <td width="100">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
 				$trim_group=return_library_array( "select item_name,id from  lib_item_group where id=".$row[csf("trim_group")], "id", "item_name"  );
            	
			?>	 
                <tr>
                    <td align="left"><? echo $trim_group[$row[csf("trim_group")]]; ?></td>
                    <td align="left"><? echo $row[csf("description")]; ?></td>
                    <td align="left"><? echo $row[csf("brand_sup_ref")]; ?></td>
                    <td align="left"><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_dzn_gmts")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="6">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
      <?
	}
	else
	{
		if($trims_cost>0)
		{
	?>
    <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Trims Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Item Group</td>
                    <td width="150">Description</td>
                    <td width="150">Brand/Supp Ref</td>
                    <td width="100">UOM</td>
                    <td width="100">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
 				$trim_group=return_library_array( "select item_name,id from  lib_item_group where id=".$row[csf("trim_group")], "id", "item_name"  );
            	
			?>	 
                <tr>
                    <td align="left"><? echo $trim_group[$row[csf("trim_group")]]; ?></td>
                    <td align="left"><? echo $row[csf("description")]; ?></td>
                    <td align="left"><? echo $row[csf("brand_sup_ref")]; ?></td>
                    <td align="left"><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_dzn_gmts")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="6">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
	<?
		}
		else
		{
		   echo "";	
		}
	}
	 //End Trims Cost Part report here -------------------------------------------	
  
  
 	
	//start	Embellishment Details part report here -------------------------------------------
    	$sql = "select id, job_no, emb_name, emb_type, cons_dzn_gmts, rate, amount,status_active
			from wo_pre_cost_embe_cost_dtls  
			where job_no='".$txt_job_no."'";
	$data_array=sql_select($sql);
	if($zero_value==1)
	{
	?> 
 

        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Embellishment Details</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="150">Type</td>
                    <td width="150">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
 				//$emblishment_name_array=array(1=>"Printing",2=>"Embroidery",3=>"Wash",4=>"Special Works",5=>"Others");
 				if($row[csf("emb_name")]==1)$em_type = $emblishment_print_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==2)$em_type = $emblishment_embroy_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==3)$em_type = $emblishment_wash_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==4)$em_type = $emblishment_spwork_type[$row[csf("emb_type")]];
			?>	 
                <tr>
                    <td align="left"><? echo $emblishment_name_array[$row[csf("emb_name")]]; ?></td>
                    <td align="left"><? echo $em_type; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_dzn_gmts")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="4">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
      <?
	}
	else
	{
		if($embel_cost>0)
		{
	?>
     <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Embellishment Details</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="150">Type</td>
                    <td width="150">Cons/Dzn</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
 				//$emblishment_name_array=array(1=>"Printing",2=>"Embroidery",3=>"Wash",4=>"Special Works",5=>"Others");
 				if($row[csf("emb_name")]==1)$em_type = $emblishment_print_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==2)$em_type = $emblishment_embroy_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==3)$em_type = $emblishment_wash_type[$row[csf("emb_type")]];
				else if($row[csf("emb_name")]==4)$em_type = $emblishment_spwork_type[$row[csf("emb_type")]];
			?>	 
                <tr>
                    <td align="left"><? echo $emblishment_name_array[$row[csf("emb_name")]]; ?></td>
                    <td align="left"><? echo $em_type; ?></td>
                    <td align="right"><? echo number_format($row[csf("cons_dzn_gmts")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="4">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
    <?	
		}
		else
		{
			echo "";
		}
	}
	 //End Embellishment Details Part report here -------------------------------------------	
  
  
  	//start	Commercial Cost part report here -------------------------------------------
   	$sql = "select id, job_no, item_id, rate, amount, status_active
			from  wo_pre_cost_comarci_cost_dtls  
			where job_no='".$txt_job_no."'";
	$data_array=sql_select($sql);
	if($zero_value==1)
	{
	?> 
 
        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Commercial Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="100">Rate In %</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
  			?>	 
                <tr>
                    <td align="left"><? echo $camarcial_items[$row[csf("item_id")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="2">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
      <?
	}
	else
	{
		if($comm_cost>0)
		{
		?>
        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Commercial Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
  			?>	 
                <tr>
                    <td align="left"><? echo $camarcial_items[$row[csf("item_id")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="2">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
        <?
		}
		else
		{
			echo "";
		}
		
	}
	 //End Commercial Cost Part report here -------------------------------------------	
  
   
  	//start	Commission Cost part report here -------------------------------------------
   	$sql = "select id,job_no,particulars_id,commission_base_id,commision_rate,commission_amount, status_active
			from  wo_pre_cost_commiss_cost_dtls  
			where job_no='".$txt_job_no."'";
	$data_array=sql_select($sql);
	if($zero_value==1)
	{
	?> 
  

        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Commission Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="150">Commission Basis</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
  			?>	 
                <tr>
                    <td align="left"><? echo $commission_particulars[$row[csf("particulars_id")]]; ?></td>
                    <td align="left"><? echo $commission_base_array[$row[csf("commission_base_id")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("commision_rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("commission_amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("commission_amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="3">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
      <?
	}
	else
	{
		if($commission>0)
		{
		?>
        <div style="margin-top:15px">
            <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:850px;text-align:center;" rules="all">
            <label><b>Commission Cost</b></label>
                <tr style="font-weight:bold">
                    <td width="150">Particulars</td>
                    <td width="150">Commission Basis</td>
                    <td width="100">Rate (USD)</td>
                    <td width="100">Amount (USD)</td>
                 </tr>
            <?
            $total_amount=0;
            foreach( $data_array as $row )
            { 
  			?>	 
                <tr>
                    <td align="left"><? echo $commission_particulars[$row[csf("particulars_id")]]; ?></td>
                    <td align="left"><? echo $commission_base_array[$row[csf("commission_base_id")]]; ?></td>
                    <td align="right"><? echo number_format($row[csf("commision_rate")],4); ?></td>
                    <td align="right"><? echo number_format($row[csf("commission_amount")],4); ?></td>
                </tr>
            <?
                 $total_amount += $row[csf("commission_amount")];
            }
            ?>
                <tr class="rpt_bottom" style="font-weight:bold">
                    <td colspan="3">Total</td>                    
                    <td align="right"><? echo number_format($total_amount,4); ?></td>
                </tr>                
            </table>
      </div>
        <?
		}
		else
		{
		   echo "";	
		}
		
	}
	 //End Commission Cost Part report here -------------------------------------------	
  
  
	?>
    <table class="rpt_table" border="1" cellpadding="1" cellspacing="1" style="width:300px;" rules="all">
            <label><b>CM Details</b></label>
                <tr>
                    <td width="150">CPM (TK)</td>
                    <td width="150"><? echo $financial_para[cost_per_minute] ?></td>
                    
                 </tr>
                  <tr>
                    <td width="150">SMV</td>
                    <td width="150"><? echo $sew_smv .", ".$cut_smv ?></td>
                 </tr>
                 <tr>
                    <td width="150">EFF %</td>
                    <td width="150"><? echo $sew_effi_percent .", ".$cut_effi_percent; ?></td>
                 </tr>
                 
  </table>
  </div>		
</fieldset>
 
<?
exit;	
}//cost_info
//end cost info-----------------------------------------------------




if($action=="sample_approval")
{
$sample_lib_arr=return_library_array( "select id,sample_name from lib_sample", "id", "sample_name"  );

$color_lib_arr=return_library_array( "select a.color_mst_id ,b.color_name from wo_po_color_size_breakdown a, lib_color b where a.color_number_id=b.id  and a.po_break_down_id='$po_id' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by a.po_break_down_id ,b.color_name, a.color_mst_id order by b.color_name",'color_mst_id','color_name');


$samp_app_data_arr=sql_select("select color_number_id, sample_type_id,target_approval_date, submitted_to_buyer, send_to_factory_date, approval_status, approval_status_date, sample_comments from wo_po_sample_approval_info where job_no_mst='$job_no' and po_break_down_id='$po_id' and is_deleted=0 and status_active=1");
foreach($samp_app_data_arr as $rows):
	$data_arr[$rows[csf('sample_type_id')]][$rows[csf('color_number_id')]]=array(
			'target_approval_date'	=>$rows[csf('target_approval_date')],
			'send_to_factory_date'	=>$rows[csf('send_to_factory_date')],
			'submitted_to_buyer'	=>$rows[csf('submitted_to_buyer')],
			'approval_status'		=>$rows[csf('approval_status')],
			'approval_status_date'	=>$rows[csf('approval_status_date')],
			'sample_comments'		=>$rows[csf('sample_comments')]
		);
endforeach;	




?>
<fieldset>
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
    <thead>
        <th width="35">Sl</th>
        <th width="150">Sample Type</th>
        <th width="80">Color</th>
        <th width="80">Target App. Date</th>
        <th width="80">Sent To Factory</th>
        <th width="80">Sub to Buyer</th>
        <th width="80">Status</th>
        <th width="80">Status Date</th>
        <th>Comment</th>
    </thead>
</table>
<div style="max-height:280px; overflow-y:scroll;">
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
	<tbody>
<?
$i=1;
foreach($data_arr as $sample_id=>$color_rows):
$bgcolor=$i%2==0?'#E9F3FF':'#FFFFFF';
$rowspan=count($color_rows);
?>
    <tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" style="cursor:pointer;">
        <td width="35" align="center" rowspan="<? echo $rowspan;?>"><? echo $i; ?></td>
        <td width="150" rowspan="<? echo $rowspan;?>"><? echo $sample_lib_arr[$sample_id]; ?></td>
       <? foreach($color_rows as $color=>$row):?>
                <td width="80" align="center"><? echo $color_lib_arr[$color]; ?></td>
                <td width="80" align="center"><? echo change_date_format($row['target_approval_date']);?></td>
                <td width="80" align="center"><? echo change_date_format($row['send_to_factory_date']);?></td>
                <td width="80" align="center"><? echo change_date_format($row['submitted_to_buyer']);?></td>
                <td width="80" align="center"><? echo $approval_status[$row['approval_status']];?></td>
                <td width="80" align="center"><? echo change_date_format($row['approval_status_date']);?></td>
                <td><? echo $row['sample_comments'];?></td>
            </tr>
	<?
	endforeach;
$i++;
endforeach;
 ?>

</tbody>
</table>

</div>
</fieldset>
<?
exit;	
}

if($action=="labdip_approval")
{
//$sample_lib_arr=return_library_array( "select id,sample_name from lib_sample", "id", "sample_name"  );

$color_lib_arr=return_library_array( "select id,color_name from lib_color where is_deleted=0 and  status_active=1",'id','color_name');


$ldp_app_data_arr=sql_select("select color_name_id,lapdip_target_approval_date, send_to_factory_date, recv_from_factory_date, submitted_to_buyer, approval_status, approval_status_date, lapdip_no, lapdip_comments from wo_po_lapdip_approval_info where job_no_mst='$job_no' and po_break_down_id='$po_id' and is_deleted=0 and status_active=1");
?>
<fieldset>
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
    <thead>
        <th width="35">Sl</th>
        <th width="80">Color</th>
        <th width="90">Target App. Date</th>
        <th width="90">Sent To Lab Section</th>
        <th width="90">Recv. From Lab Section</th>
        <th width="90">Submission to Buyer</th>
        <th width="90">Status</th>
        <th width="90">Status Date</th>
        <th width="90">Lapdip No</th>
        <th>Comment</th>
    </thead>
</table>
<div style="max-height:280px; overflow-y:scroll;">
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
<tbody>
<?
$i=1;
foreach($ldp_app_data_arr as $row):
$bgcolor=$i%2==0?'#E9F3FF':'#FFFFFF';
?>
    <tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" style="cursor:pointer;">
        <td width="35" align="center"><? echo $i; ?></td>
        <td width="80" align="center"><? echo $color_lib_arr[$row[csf('color_name_id')]]; ?></td>
        <td width="90" align="center"><? echo change_date_format($row[csf('lapdip_target_approval_date')]); ?></td>
        <td width="90" align="center"><? echo change_date_format($row[csf('send_to_factory_date')]);?></td>
        <td width="90" align="center"><? echo change_date_format($row[csf('recv_from_factory_date')]);?></td>
        <td width="90" align="center"><? echo change_date_format($row[csf('submitted_to_buyer')]);?></td>
        <td width="90" align="center"><? echo $approval_status[$row[csf('approval_status')]];?></td>
        <td width="90" align="center"><? echo change_date_format($row[csf('approval_status_date')]);?></td>
        <td width="90"><? echo $row[csf('lapdip_no')];?></td>
        <td><? echo $row[csf('lapdip_comments')];?></td>
    </tr>
	<?
$i++;
endforeach;
 ?>

</tbody>
</table>
</div>
</fieldset>
<?
exit;	
}

if($action=="fab_info")
{
$sql_po_cond=" and b.id =$po_id";
$company_name=$cbo_company_name;
$txt_job_no=trim($txt_job_no); 
if(trim($txt_job_no)!=""){$job_no_cond=" and a.job_no='$txt_job_no'";}
//----------------------
$color_array=return_library_array( "select id, color_name from lib_color", "id", "color_name"  );

if($db_type==0)
{
	$fabric_desc_details=return_library_array( "select job_no, group_concat(distinct(fabric_description)) as fabric_description from wo_pre_cost_fabric_cost_dtls group by job_no", "job_no", "fabric_description");
}
else
{
	$fabric_desc_details=return_library_array( "select job_no, LISTAGG(cast(fabric_description as varchar2(4000)), ',') WITHIN GROUP (ORDER BY id) as fabric_description from wo_pre_cost_fabric_cost_dtls group by job_no", "job_no", "fabric_description");
}

//----------------------
		$dataArrayWo=array();
		$sql_wo="select b.po_break_down_id, a.id, a.booking_no, a.insert_date, a.item_category, a.fabric_source, a.company_id, a.booking_type, a.booking_no_prefix_num, a.job_no, a.is_short, a.is_approved, b.fabric_color_id, sum(b.fin_fab_qnty) as req_qnty, sum(b.grey_fab_qnty) as grey_req_qnty from wo_booking_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and a.item_category in(2,13) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 $color_cond_search $wo_po_cond group by b.po_break_down_id, a.id, a.booking_no, a.insert_date, a.item_category, a.fabric_source, a.company_id, a.booking_type, a.booking_no_prefix_num, a.job_no, a.is_short, a.is_approved, b.fabric_color_id";
		$resultWo=sql_select($sql_wo);
		foreach($resultWo as $woRow)
		{
			$dataArrayWo[$woRow[csf('po_break_down_id')]].=$woRow[csf('id')]."**".$woRow[csf('booking_no')]."**".$woRow[csf('insert_date')]."**".$woRow[csf('item_category')]."**".$woRow[csf('fabric_source')]."**".$woRow[csf('company_id')]."**".$woRow[csf('booking_type')]."**".$woRow[csf('booking_no_prefix_num')]."**".$woRow[csf('job_no')]."**".$woRow[csf('is_short')]."**".$woRow[csf('is_approved')]."**".$woRow[csf('fabric_color_id')]."**".$woRow[csf('req_qnty')]."**".$woRow[csf('grey_req_qnty')].",";
		}
	
//------------------------------	
	$yarn_sql="select job_no, count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id, sum(cons_qnty) as qnty from wo_pre_cost_fab_yarn_cost_dtls where status_active=1 and is_deleted=0 group by job_no, count_id, copm_one_id, percent_one, copm_two_id, percent_two, type_id";
	$resultYarn=sql_select($yarn_sql);
	foreach($resultYarn as $yarnRow)
	{
		$dataArrayYarn[$yarnRow[csf('job_no')]].=$yarnRow[csf('count_id')]."**".$yarnRow[csf('copm_one_id')]."**".$yarnRow[csf('percent_one')]."**".$yarnRow[csf('copm_two_id')]."**".$yarnRow[csf('percent_two')]."**".$yarnRow[csf('type_id')]."**".$yarnRow[csf('qnty')].",";
	}
//-----------------------
$costing_per_id_library=array(); $costing_date_library=array();
$costing_sql=sql_select("select job_no, costing_per, costing_date from wo_pre_cost_mst");
foreach($costing_sql as $row)
{
	$costing_per_id_library[$row[csf('job_no')]]=$row[csf('costing_per')]; 
	$costing_date_library[$row[csf('job_no')]]=$row[csf('costing_date')];
}

//---------------------------

		$dataArrayTrans=sql_select("select po_breakdown_id, 
								sum(CASE WHEN entry_form ='2' THEN quantity ELSE 0 END) AS grey_receive,
								sum(CASE WHEN entry_form ='16' THEN quantity ELSE 0 END) AS grey_issue,
								sum(CASE WHEN entry_form ='61' THEN quantity ELSE 0 END) AS grey_issue_rollwise,
								sum(CASE WHEN entry_form ='11' and trans_type=5 THEN quantity ELSE 0 END) AS transfer_in_qnty_yarn,
								sum(CASE WHEN entry_form ='11' and trans_type=6 THEN quantity ELSE 0 END) AS transfer_out_qnty_yarn,
								sum(CASE WHEN entry_form ='13' and trans_type=5 THEN quantity ELSE 0 END) AS transfer_in_qnty_knit,
								sum(CASE WHEN entry_form ='13' and trans_type=6 THEN quantity ELSE 0 END) AS transfer_out_qnty_knit
								from order_wise_pro_details where status_active=1 and is_deleted=0 and entry_form in(2,11,13,16,61) and po_breakdown_id = $po_id group by po_breakdown_id");
		foreach($dataArrayTrans as $row)
		{
			$trans_qnty_arr[$row[csf('po_breakdown_id')]]['yarn_trans']=$row[csf('transfer_in_qnty_yarn')]-$row[csf('transfer_out_qnty_yarn')];
			$trans_qnty_arr[$row[csf('po_breakdown_id')]]['knit_trans']=$row[csf('transfer_in_qnty_knit')]-$row[csf('transfer_out_qnty_knit')];
			
			$grey_receive_qnty_arr[$row[csf('po_breakdown_id')]]=$row[csf('grey_receive')];
			$grey_issue_qnty_arr[$row[csf('po_breakdown_id')]]=$row[csf('grey_issue')]+$row[csf('grey_issue_rollwise')];
		}

//-------------------------------
		$dataArrayTrans=sql_select("select po_breakdown_id, color_id, 
								sum(CASE WHEN entry_form ='7' THEN quantity ELSE 0 END) AS finish_receive,
								sum(CASE WHEN entry_form ='66' THEN quantity ELSE 0 END) AS finish_receive_rollwise,
								sum(CASE WHEN entry_form ='37' THEN quantity ELSE 0 END) AS finish_purchase,
								sum(CASE WHEN entry_form ='68' THEN quantity ELSE 0 END) AS finish_purchase_rollwise,
								sum(CASE WHEN entry_form ='18' THEN quantity ELSE 0 END) AS finish_issue,
								sum(CASE WHEN entry_form ='71' THEN quantity ELSE 0 END) AS finish_issue_roll_wise,
								sum(CASE WHEN entry_form ='15' and trans_type=5 THEN quantity ELSE 0 END) AS transfer_in_qnty,
								sum(CASE WHEN entry_form ='15' and trans_type=6 THEN quantity ELSE 0 END) AS transfer_out_qnty
								from order_wise_pro_details where status_active=1 and is_deleted=0 and entry_form in(7,15,18,37,66,71,68)  and po_breakdown_id = $po_id group by po_breakdown_id, color_id");
		foreach($dataArrayTrans as $row)
		{
			$trans_qnty_fin_arr[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['trans']=$row[csf('transfer_in_qnty')]-$row[csf('transfer_out_qnty')];
			$finish_receive_qnty_arr[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]=$row[csf('finish_receive')]+$row[csf('finish_receive_rollwise')];
			$finish_issue_qnty_arr[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]=$row[csf('finish_issue')]+$row[csf('finish_issue_roll_wise')];
		}


//-------------------------

		$greyDeliveryArray=array();
		$sql_grey_delivery="select order_id, sum(current_delivery) as grey_delivery_qty from pro_grey_prod_delivery_dtls where entry_form in(53,56) and status_active=1 and is_deleted=0 and order_id =$po_id group by order_id";
		$data_grey_delivery=sql_select($sql_grey_delivery);
		foreach($data_grey_delivery as $greyDel)
		{
			$greyDeliveryArray[$greyDel[csf('order_id')]]=$greyDel[csf('grey_delivery_qty')];
		}

//----------------------------
		$batch_qnty_arr=array();
		$sql_batch="select a.color_id, b.po_id, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a,pro_batch_create_dtls b where a.id=b.mst_id and a.batch_against<>2 and a.entry_form=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $batch_po_cond group by a.color_id, b.po_id";
		$resultBatch=sql_select($sql_batch);
		foreach($resultBatch as $batchRow)
		{
			$batch_qnty_arr[$batchRow[csf('po_id')]][$batchRow[csf('color_id')]]=$batchRow[csf('batch_qnty')];
		}
//----------------------------

		$sql_grey_purchase="select c.po_breakdown_id, sum(c.quantity) as grey_purchase_qnty from inv_receive_master a,pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.receive_basis<>9 and a.entry_form=22 and c.entry_form=22 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $grey_purchase_po_cond group by c.po_breakdown_id";
		$dataArrayGreyPurchase=sql_select($sql_grey_purchase);
		foreach($dataArrayGreyPurchase as $greyRow)
		{
			$greyPurchaseQntyArray[$greyRow[csf('po_breakdown_id')]]=$greyRow[csf('grey_purchase_qnty')];
		}
//----------------------------
		$dye_qnty_arr=array();
		$sql_dye="select b.po_id, a.color_id, sum(b.batch_qnty) as dye_qnty from pro_batch_create_mst a,pro_batch_create_dtls b, pro_fab_subprocess c where a.id=b.mst_id and a.id=c.batch_id and c.load_unload_id=2 and c.entry_form=35 and a.batch_against<>2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $dye_po_cond group by b.po_id, a.color_id";
		$resultDye=sql_select($sql_dye);
		foreach($resultDye as $dyeRow)
		{
			$dye_qnty_arr[$dyeRow[csf('po_id')]][$dyeRow[csf('color_id')]]=$dyeRow[csf('dye_qnty')];
		}

//----------------------------
		$dataArrayYarnIssue=array();
		$sql_yarn_iss="select a.po_breakdown_id, b.yarn_count_id, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.yarn_type, 
				sum(CASE WHEN a.entry_form ='3' THEN a.quantity ELSE 0 END) AS issue_qnty,
				sum(CASE WHEN a.entry_form ='9' THEN a.quantity ELSE 0 END) AS return_qnty
				from order_wise_pro_details a, product_details_master b where a.prod_id=b.id and b.item_category_id=1 and a.status_active=1 and a.is_deleted=0 and b.is_deleted=0 and b.status_active=1 and a.issue_purpose!=2 $yarn_iss_po_cond group by a.po_breakdown_id, b.yarn_count_id, b.yarn_comp_type1st, b.yarn_comp_percent1st, b.yarn_comp_type2nd, b.yarn_comp_percent2nd, b.yarn_type";
		$dataArrayIssue=sql_select($sql_yarn_iss);
		foreach($dataArrayIssue as $row_yarn_iss)
		{
			$dataArrayYarnIssue[$row_yarn_iss[csf('po_breakdown_id')]].=$row_yarn_iss[csf('yarn_count_id')]."**".$row_yarn_iss[csf('yarn_comp_type1st')]."**".$row_yarn_iss[csf('yarn_comp_percent1st')]."**".$row_yarn_iss[csf('yarn_comp_type2nd')]."**".$row_yarn_iss[csf('yarn_comp_percent2nd')]."**".$row_yarn_iss[csf('yarn_type')]."**".$row_yarn_iss[csf('issue_qnty')]."**".$row_yarn_iss[csf('return_qnty')].",";
		}
		
//------------------------
		$finDeliveryArray=array();
		$sql_fin_delivery="select a.order_id, b.color, sum(a.current_delivery) as fin_delivery_qty from pro_grey_prod_delivery_dtls a, product_details_master b where a.product_id=b.id and a.entry_form in(54,67) and a.status_active=1 and a.is_deleted=0  and b.status_active=1 and b.is_deleted=0 $fin_delivery_po_cond group by a.order_id, b.color";
		
		$data_fin_delivery=sql_select($sql_fin_delivery);
		foreach($data_fin_delivery as $finDel)
		{
			$finDeliveryArray[$finDel[csf('order_id')]][$finDel[csf('color')]]=$finDel[csf('fin_delivery_qty')];
		}


//------------------------
		$sql_fin_purchase="select c.po_breakdown_id, c.color_id, sum(c.quantity) as finish_purchase from inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id  and a.entry_form in(37,68) and c.entry_form in(37,68) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $fin_purchase_po_cond group by c.po_breakdown_id, c.color_id";//and a.receive_basis<>9
		$dataArrayFinPurchase=sql_select($sql_fin_purchase);
		foreach($dataArrayFinPurchase as $finRow)
		{
			$finish_purchase_qnty_arr[$finRow[csf('po_breakdown_id')]][$finRow[csf('color_id')]]=$finRow[csf('finish_purchase')];
		}




//------------------------

	$sql="select a.company_name, a.buyer_name, a.job_no_prefix_num, a.job_no, a.style_ref_no, a.gmts_item_id, a.order_uom, a.total_set_qnty as ratio, b.id as po_id, b.po_number, b.po_quantity as po_qnty, b.pub_shipment_date, b.shiping_status, b.insert_date, b.po_received_date, b.plan_cut from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name='$company_name' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 $job_no_cond $sql_po_cond order by b.pub_shipment_date, b.id";


$nameArray=sql_select($sql);
?>
<div style="width:2800px; overflow-y:auto;">
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
<thead>
<tr>
	<th width="35" rowspan="2">Sl</th>
	<th colspan="4">Yarn Status</th>
	<th colspan="4">Knitting Production</th>
	<th colspan="4">Grey Fabric Store</th>
	<th colspan="4">Deying Production</th>
	<th colspan="4">Finish Fabric Production</th>
	<th colspan="5">Finish Fabric Store</th>
    <th width="100" rowspan="2">Finish Fab. Cons/DZN</th>
    <th rowspan="2">Fabric Description</th>
</tr>
<tr>
    <th width="100">Required</th>
    <th width="100">Issued</th>
    <th width="100">Net Transfer</th>
    <th width="100">Balance</th>
    
    <th width="100">Required</th>
    <th width="100">Knitting Production</th>
    <th width="100">Knitting Balance</th>
    <th width="100">Grey Fab Deli. TO Store</th>
    
    <th width="100">Grey Recv./ Purchase</th>
    <th width="100">Net Transfer</th>
    <th width="100">Receive Balance</th>
    <th width="100">Grey Issue</th>
    <th width="100">Fabric Color</th>
    <th width="100">Batch Qnty</th>
    <th width="100">Dye Qnty</th>
    <th width="100">Balance Qnty</th>
    <th width="100">Req. Qty</th>
    <th width="100">Production Qty</th>
    <th width="100">Balance Qty</th>
    <th width="100">Finish Fab. Deli. TO Store</th>
    <th width="100">Receive Qty.</th>
    <th width="100">Net Transfer</th>
    <th width="100">Rcvd. Balance</th>
    <th width="100">Issue to Cutting</th>
    <th width="100">Fabric Stock/ Left Over</th>
</tr>
</thead>
</table>
</div>
<div style="width:2800px; overflow-y:auto;">
<table class="rpt_table" width="100%" cellpadding="0" cellspacing="0" border="1" rules="all">
<tbody>
<?
//=============================================================

	$k=1; $i=1;
	foreach($nameArray as $row)
	{
		$plan_cut_qnty=$row[csf('plan_cut')]*$row[csf('ratio')];
		
		
		
		$template_id=$template_id_arr[$row[csf('po_id')]];
		$order_qnty_in_pcs=$row[csf('po_qnty')]*$row[csf('ratio')];
		$order_qty_array[$row[csf('buyer_name')]]+=$order_qnty_in_pcs;
		$gmts_item='';
		$gmts_item_id=explode(",",$row[csf('gmts_item_id')]);
		foreach($gmts_item_id as $item_id)
		{
			if($gmts_item=="") $gmts_item=$garments_item[$item_id]; else $gmts_item.=",".$garments_item[$item_id];
		}
		
		$dzn_qnty=0; $balance=0; $job_mkt_required=0; $yarn_issued=0;
		if($costing_per_id_library[$row[csf('job_no')]]==1) $dzn_qnty=12;
		else if($costing_per_id_library[$row[csf('job_no')]]==3) $dzn_qnty=12*2;
		else if($costing_per_id_library[$row[csf('job_no')]]==4) $dzn_qnty=12*3;
		else if($costing_per_id_library[$row[csf('job_no')]]==5) $dzn_qnty=12*4;
		else $dzn_qnty=1;
		$dzn_qnty=$dzn_qnty*$row[csf('ratio')];

		$yarn_data_array=array(); $mkt_required_array=array(); $yarn_desc_array_for_popup=array(); $yarn_desc_array=array(); $yarn_iss_qnty_array=array(); $s=1;
		$dataYarn=explode(",",substr($dataArrayYarn[$row[csf('job_no')]],0,-1));
		
		foreach($dataYarn as $yarnRow)
		{
			$yarnRow=explode("**",$yarnRow);
			$qnty=$yarnRow[6];
			$mkt_required=$plan_cut_qnty*($qnty/$dzn_qnty);
			
			$count_id=$yarnRow[0];
			$copm_one_id=$yarnRow[1];
			$percent_one=$yarnRow[2];
			$copm_two_id=$yarnRow[3];
			$percent_two=$yarnRow[4];
			$type_id=$yarnRow[5];
			
			$mkt_required_array[$s]=$mkt_required;
			$job_mkt_required+=$mkt_required;
			
			$yarn_data_array['count'][$s]=$yarn_count_details[$count_id];
			$yarn_data_array['type'][$s]=$yarn_type[$type_id];
			
			if($percent_two!=0)
			{
				$compos=$composition[$copm_one_id]." ".$percent_one." %"." ".$composition[$copm_two_id]." ".$percent_two." %";
			}
			else
			{
				$compos=$composition[$copm_one_id]." ".$percent_one." %"." ".$composition[$copm_two_id];
			}

			$yarn_data_array['comp'][]=$compos;
			
			$yarn_desc_array[$s]=$yarn_count_details[$count_id]." ".$compos." ".$yarn_type[$type_id];
			
			$yarn_desc_for_popup=$count_id."__".$copm_one_id."__".$percent_one."__".$copm_two_id."__".$percent_two."__".$type_id;
			$yarn_desc_array_for_popup[$s]=$yarn_desc_for_popup;
			
			$s++;
		}
		
		$dataYarnIssue=explode(",",substr($dataArrayYarnIssue[$row[csf('po_id')]],0,-1));
		foreach($dataYarnIssue as $yarnIssueRow)
		{
			$yarnIssueRow=explode("**",$yarnIssueRow);
			$yarn_count_id=$yarnIssueRow[0];
			$yarn_comp_type1st=$yarnIssueRow[1];
			$yarn_comp_percent1st=$yarnIssueRow[2];
			$yarn_comp_type2nd=$yarnIssueRow[3];
			$yarn_comp_percent2nd=$yarnIssueRow[4];
			$yarn_type_id=$yarnIssueRow[5];
			$issue_qnty=$yarnIssueRow[6];
			$return_qnty=$yarnIssueRow[7];
			
			if($yarn_comp_percent2nd!=0)
			{
				$compostion_not_req=$composition[$yarn_comp_type1st]." ".$yarn_comp_percent1st." % ".$composition[$yarn_comp_type2nd]." ".$yarn_comp_percent2nd." %";
			}
			else
			{
				$compostion_not_req=$composition[$yarn_comp_type1st]." ".$yarn_comp_percent1st." % ".$composition[$yarn_comp_type2nd];
			}
	
			$desc=$yarn_count_details[$yarn_count_id]." ".$compostion_not_req." ".$yarn_type[$yarn_type_id];
			
			$net_issue_qnty=$issue_qnty-$return_qnty;
			$yarn_issued+=$net_issue_qnty;
			if(!in_array($desc,$yarn_desc_array))
			{
				$yarn_iss_qnty_array['not_req']+=$net_issue_qnty;
			}
			else
			{
				$yarn_iss_qnty_array[$desc]+=$net_issue_qnty;
			}
		}
		
		$grey_purchase_qnty=$greyPurchaseQntyArray[$row[csf('po_id')]];
		$grey_recv_qnty=$grey_receive_qnty_arr[$row[csf('po_id')]];
		$grey_fabric_issue=$grey_issue_qnty_arr[$row[csf('po_id')]];
		
		if(($cbo_discrepancy==1 && $grey_recv_qnty>$yarn_issued) || ($cbo_discrepancy==0))
		{
			if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			$buyer_name_array[$row[csf('buyer_name')]]=$buyer_short_name_library[$row[csf('buyer_name')]];
			
			$booking_array=array(); $color_data_array=array();
			$required_qnty=0; $main_booking=''; $sample_booking=''; $main_booking_excel=''; $sample_booking_excel='';
			$dataArray=array_filter(explode(",",substr($dataArrayWo[$row[csf('po_id')]],0,-1)));
			if(count($dataArray)>0)
			{
				foreach($dataArray as $woRow)
				{
					$woRow=explode("**",$woRow);
					$id=$woRow[0];
					$booking_no=$woRow[1];
					$insert_date=$woRow[2];
					$item_category=$woRow[3];
					$fabric_source=$woRow[4];
					$company_id=$woRow[5];
					$booking_type=$woRow[6];
					$booking_no_prefix_num=$woRow[7];
					$job_no=$woRow[8];
					$is_short=$woRow[9];
					$is_approved=$woRow[10];
					$fabric_color_id=$woRow[11];
					$req_qnty=$woRow[12];
					$grey_req_qnty=$woRow[13];
					
					$required_qnty+=$grey_req_qnty;

					if(!in_array($id,$booking_array))
					{
						$system_date=date('d-M-Y', strtotime($insert_date));
						
						if($booking_type==4)
						{
							$sample_booking.="<a href='##' style='color:#000' onclick=\"generate_worder_report('3','".$booking_no."','".$company_id."','".$row[csf('po_id')]."','".$item_category."','".$fabric_source."','".$job_no."','".$is_approved."')\"><font style='font-weight:bold' color='$wo_color;'>".$booking_no."(".$system_date.")"."</font></a><br>";
							$sample_booking_excel.="<font style='font-weight:bold' color='$wo_color;'>".$booking_no."(".$system_date.")"."</font><br>";
						}
						else
						{
							if($is_short==1) $pre="S"; else $pre="M"; 
							
							$main_booking.="<a href='##' style='color:#000' onclick=\"generate_worder_report('".$is_short."','".$booking_no."','".$company_id."','".$row[csf('po_id')]."','".$item_category."','".$fabric_source."','".$job_no."','".$is_approved."')\"><font style='font-weight:bold' color='$wo_color;'>".$booking_no."(".$system_date.")".$pre."</font></a><br>";
							$main_booking_excel.="<font style='font-weight:bold' color='$wo_color;'>".$booking_no."(".$system_date.")".$pre."</font><br>";
						}
						
						$booking_array[]=$id;
					}
					$color_data_array[$fabric_color_id]+=$req_qnty;
				}
			}
			else
			{
				$main_booking.="No Booking";
				$main_booking_excel.="No Booking";
				$sample_booking.="No Booking";
				$sample_booking_excel.="No Booking";
			}
			
			if($main_booking=="")
			{
				$main_booking.="No Booking";
				$main_booking_excel.="No Booking";
			}
			
			if($sample_booking=="") 
			{
				$sample_booking.="No Booking";
				$sample_booking_excel.="No Booking";
			}
			
			$finish_color=array_unique(explode(",",$po_color_arr[$row[csf('po_id')]]));
			foreach($finish_color as $color_id)
			{
				if($color_id>0)
				{ 
					$color_data_array[$color_id]+=0;
				}
			}
			//var_dump($color_data_array); 
			$yarn_issue_array[$row[csf('buyer_name')]]+=$yarn_issued;
			
			$grey_required_array[$row[csf('buyer_name')]]+=$required_qnty;

			$net_trans_yarn=$trans_qnty_arr[$row[csf('po_id')]]['yarn_trans'];
			$yarn_issue_array[$row[csf('buyer_name')]]+=$net_trans_yarn;
			
			//$balance=$mkt_required_value-($yarn_issued+$net_trans_yarn);
			$balance=$required_qnty-($yarn_issued+$net_trans_yarn);
			
			$yarn_balance_array[$row[csf('buyer_name')]]+=$balance;
			
			$knitted_array[$row[csf('buyer_name')]]+=$grey_recv_qnty+$grey_purchase_qnty;
			
			$net_trans_knit=$trans_qnty_arr[$row[csf('po_id')]]['knit_trans'];
			$knitted_array[$row[csf('buyer_name')]]+=$net_trans_knit;
			
			$grey_balance=$required_qnty-($grey_recv_qnty+$net_trans_knit+$grey_purchase_qnty);
			$grey_prod_balance=$required_qnty-$grey_recv_qnty;
			$grey_del_store=$greyDeliveryArray[$row[csf('po_id')]];
			$total_grey_del_store+=$grey_del_store;
			
			$grey_balance_array[$row[csf('buyer_name')]]+=$grey_balance;
			
			$grey_issue_array[$row[csf('buyer_name')]]+=$grey_fabric_issue;
			
			$grey_available=$grey_recv_qnty+$grey_purchase_qnty+$net_trans_knit;
			$tot_order_qnty+=$order_qnty_in_pcs;
			$tot_mkt_required+=$job_mkt_required;
			$tot_yarn_issue_qnty+=$yarn_issued;
			$tot_fabric_req+=$required_qnty;
			$tot_balance+=$balance;
			$tot_grey_recv_qnty+=$grey_recv_qnty;
			$tot_grey_purchase_qnty+=$grey_purchase_qnty;
			$tot_grey_balance+=$grey_available;
			$tot_grey_prod_balance+=$grey_prod_balance;
			$tot_grey_issue+=$grey_fabric_issue;
			
			
			$tot_grey_available+=$grey_available;
			//$required_qnty;
	
			if($required_qnty>$job_mkt_required) $bgcolor_grey_td='#FF0000'; $bgcolor_grey_td='';
			
			$po_entry_date=date('d-m-Y', strtotime($row[csf('insert_date')]));
			$costing_date=$costing_date_library[$row[csf('job_no')]];
			
			$tot_color=count($color_data_array);	
			//echo $tot_color.'kkk';
			if($tot_color>0)
			{
				$z=1;
				foreach($color_data_array as $key=>$value)
				{
					if($z==1) 
					{
						$display_font_color="";
						$font_end="";
					}
					else 
					{
						$display_font_color="<font style='display:none' color='$bgcolor'>";
						$font_end="</font>";
					}
					$batch_qnty=$batch_qnty_arr[$row[csf('po_id')]][$key];
					$batch_qnty_array[$row[csf('buyer_name')]]+=$batch_qnty;
					$tot_batch_qnty+=$batch_qnty;
					
					$fin_delivery_qty=$finDeliveryArray[$row[csf('po_id')]][$key];
					
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
						<td width="35"><? echo $display_font_color.$i.$font_end; ?></td>
						<td width="100" align="right">
							<? 
								if($z==1)
								{
									echo "<font color='$bgcolor' style='display:none'>".number_format(array_sum($mkt_required_array),2,'.','')."</font>\n";
									$d=1; 
									foreach($mkt_required_array as $mkt_required_value)
									{
										if($d!=1)
										{
											echo "<hr/>";
										}
										$yarn_desc_for_popup_req=explode("__",$yarn_desc_array_for_popup[$d]);
										?>
										<a href="##" onclick="openmypage('<? echo $row[csf('po_id')]; ?>','yarn_req','<? echo $yarn_desc_for_popup_req[0]; ?>','<? echo $yarn_desc_for_popup_req[1]; ?>','<? echo $yarn_desc_for_popup_req[2]; ?>','<? echo $yarn_desc_for_popup_req[3]; ?>','<? echo $yarn_desc_for_popup_req[4]; ?>','<? echo $yarn_desc_for_popup_req[5]; ?>')"><? echo number_format($mkt_required_value,2,'.','');?></a>
									<?
									$d++;
									}
								}
								
							?>
						</td>
						<td width="100" align="right" bgcolor="<? echo $discrepancy_td_color; ?>">
							<? 
								if($z==1)
								{
									echo "<font color='$bgcolor' style='display:none'>".number_format($yarn_issued,2,'.','')."</font>\n";
									$d=1;
									foreach($yarn_desc_array as $yarn_desc)
									{
										if($d!=1)
										{
											echo "<hr/>";
										}
										
										$yarn_iss_qnty=$yarn_iss_qnty_array[$yarn_desc];
										$yarn_desc_for_popup=explode("__",$yarn_desc_array_for_popup[$d]);
										
										?>
										<a href="##" onclick="openmypage('<? echo $row[csf('po_id')]; ?>','yarn_issue','<? echo $yarn_desc_for_popup[0]; ?>','<? echo $yarn_desc_for_popup[1]; ?>','<? echo $yarn_desc_for_popup[2]; ?>','<? echo $yarn_desc_for_popup[3]; ?>','<? echo $yarn_desc_for_popup[4]; ?>','<? echo $yarn_desc_for_popup[5]; ?>')"><? echo number_format($yarn_iss_qnty,2,'.','');?></a>
										<?
										$d++;
									}
									
									if($d!=1)
									{
										echo "<hr/>";
									}
									
									$yarn_desc=join(",",$yarn_desc_array);
									
									$iss_qnty_not_req=$yarn_iss_qnty_array['not_req'];
									
									?>
									<a href="##" onclick="openmypage('<? echo $row[csf('po_id')]; ?>','yarn_issue_not','<? echo $yarn_desc; ?>','','','','','')"><? echo number_format($iss_qnty_not_req,2);?></a>
								<?
								}
								?>
						</td>
						<td width="100" align="right">
						<? 
							if($z==1) 
							{
							?>
								<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','yarn_trans','')"><? echo number_format($net_trans_yarn,2,'.','');  ?></a>
							<?	
								$tot_net_trans_yarn_qnty+=$net_trans_yarn;
							}
						?>
						</td>
						<td width="100" align="right"> 
						<? 
							if($z==1) 
							{
								echo number_format($balance,2,'.','');
							}
						?>
						</td>
						<td width="100" align="right" bgcolor="<? echo $bgcolor_grey_td; ?>">
						<? 
							if($z==1) 
							{
								echo number_format($required_qnty,2,'.',''); 
							}
						?>
						</td>
						<td width="100" align="right" bgcolor="<? echo $discrepancy_td_color; ?>">
							<? 
								if($z==1)
								{
								?>
									<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_receive','')"><? echo number_format($grey_recv_qnty,2,'.',''); ?></a>
								<?
								}
							?>
						</td>
						<td width="100" align="right">
						<? 
							if($z==1) 
							{
								echo number_format($grey_prod_balance,2,'.','');
							}
						?>
						</td>
						<td width="100" align="right">
						<? 
							if($z==1) 
							{
								?>
									<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_delivery_to_store','')"><? echo number_format($grey_del_store,2,'.',''); ?></a>
								<?
							}
						?>
						</td>
						<td width="100" align="right">
							<? 
								if($z==1)
								{
								?>
									<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_purchase','')"><? echo number_format($grey_purchase_qnty,2,'.',''); ?></a>
								<?
								}
							?>
						</td>
						<? $html.="</td><td>"; ?>
						<td width="100" align="right">
						<? 
							if($z==1) 
							{
							?>
								<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','knit_trans','')"><? echo number_format($net_trans_knit,2,'.','');  ?></a>
							<?
								$tot_net_trans_knit_qnty+=$net_trans_knit;
							}
						?>
						</td>
						<td width="100" align="right">
							<? 
								if($z==1)
								{
									echo number_format($grey_balance,2,'.',''); 
								}
							?>
						</td>
						<td width="100" align="right">
							<? 
								if($z==1)
								{
								?>
									<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_issue','')"><? echo number_format($grey_fabric_issue,2,'.',''); ?></a>
								<?
								}
							?>
						</td>
						<td width="100" align="center" bgcolor="#FF9BFF">
							<p>
								<? 
									if($key==0) 
									{
										echo "-";
									}
									else
									{ 
										echo $color_array[$key]; 
									}
								?>
							</p>
						</td>
						<td width="100" align="right">
							<? 
								$batch_color_qnty=$batch_qnty_arr[$row[csf('po_id')]][$key];
								$tot_batch_qnty_excel+=$batch_color_qnty;
								
							?>
								<a href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')].'_'.$key; ?>','batch_qnty','')"><? echo number_format($batch_color_qnty,2,'.',''); ?></a>
						</td>
					   <? 
							$fab_recv_qnty=$finish_receive_qnty_arr[$row[csf('po_id')]][$key];
							$fab_purchase_qnty=$finish_purchase_qnty_arr[$row[csf('po_id')]][$key];
							$issue_to_cut_qnty=$finish_issue_qnty_arr[$row[csf('po_id')]][$key];
							
							$dye_qnty=$dye_qnty_arr[$row[csf('po_id')]][$key];
						?>
						<td width="100" align="right">
							<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','dye_qnty','<? echo $key; ?>')"><? echo number_format($dye_qnty,2,'.',''); ?></a>
							<?
								$dye_qnty_array[$row[csf('buyer_name')]]+=$dye_qnty;
								$tot_dye_qnty+=$dye_qnty; 
							?>
						</td>
						<td width="100" align="right">
							<? 
								$dyeing_balance=$batch_color_qnty-$dye_qnty;
								echo number_format($dyeing_balance,2,'.',''); 
								$tot_dye_qnty_balance+=$dyeing_balance;  
							?>
						</td>
					   <td width="100" align="right">
							<? 
								echo number_format($value,2,'.','');
								
								$fin_fab_Requi_array[$row[csf('buyer_name')]]+=$value;
								$tot_color_wise_req+=$value; 
							?>
						</td>
						<td width="100" align="right">
							<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','fabric_receive','<? echo $key; ?>')"><? echo number_format($fab_recv_qnty,2,'.',''); ?></a>
							<?
								$fin_fab_recei_array[$row[csf('buyer_name')]]+=$fab_recv_qnty;
								$tot_fabric_recv+=$fab_recv_qnty;
								$tot_fabric_recv_excel+=$fab_recv_qnty;
							?>
						</td>
						<td width="100" align="right">
							<?
								$finish_balance=$value-$fab_recv_qnty;
								echo number_format($finish_balance,2,'.','');
								
								$fin_fab_recei_array[$row[csf('buyer_name')]]+=$finish_balance;
								$tot_fabric_recv_balance+=$finish_balance;
							?>
						</td>
						<td width="100" align="right">
									<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')].'_'.$key; ?>','finish_delivery_to_store','')"><? echo number_format($fin_delivery_qty,2,'.',''); ?></a>
								<?
								
								$fin_fab_recei_array[$row[csf('buyer_name')]]+=$fin_delivery_qty;
								$tot_fin_delivery_qty+=$fin_delivery_qty;
							?>
						</td>
						<td width="100" align="right">
							<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','fabric_purchase','<? echo $key; ?>')"><? echo number_format($fab_purchase_qnty,2,'.',''); ?></a>
							<?
								$fin_fab_recei_array[$row[csf('buyer_name')]]+=$fab_purchase_qnty;
								$tot_fabric_purchase+=$fab_purchase_qnty;
							?>
						</td>
						<td width="100" align="right">
							<? 
								$net_trans_finish=$trans_qnty_fin_arr[$row[csf('po_id')]][$key]['trans'];
								$fin_fab_recei_array[$row[csf('buyer_name')]]+=$net_trans_finish;
							?>
								<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','finish_trans','<? echo $key; ?>')"><? echo number_format($net_trans_finish,2,'.','');  ?></a>
							<?	
								$tot_net_trans_finish_qnty+=$net_trans_finish; 
								$fabric_balance=$value-($fab_recv_qnty+$fab_purchase_qnty+$net_trans_finish);
								$fin_balance_array[$row[csf('buyer_name')]]+=$fabric_balance;
							?>
						</td>
						<td width="100" align="right">
							<?
								$fabric_available=$fab_purchase_qnty+$net_trans_finish;
								echo number_format($fabric_available,2,'.',''); 
								$tot_fabric_available+=$fabric_available;
							?>
						</td>
						<td width="100" align="right">
							<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','issue_to_cut','<? echo $key; ?>')"><? echo number_format($issue_to_cut_qnty,2,'.',''); ?></a>
							<?
								$issue_to_cut_array[$row[csf('buyer_name')]]+=$issue_to_cut_qnty;
								$tot_issue_to_cut_qnty+=$issue_to_cut_qnty;
							?>
						</td>
						<td width="100" align="right">
							<?
								$fabric_left_over=($fab_recv_qnty+$fabric_available)-$issue_to_cut_qnty;
								echo number_format($fabric_left_over,2,'.',''); 
								$tot_fabric_left_over+=$fabric_left_over;
								$tot_fabric_left_over_excel+=$fabric_left_over;
								
							?>
						</td>
						<td width="100" align="right">
							<?
								//$fabric_left_over=($fab_recv_qnty+$fabric_available)-$issue_to_cut_qnty;
								//echo number_format($fabric_left_over,2,'.',''); 
								//$html.=number_format($fabric_left_over,2);
								//$tot_fabric_left_over+=$fabric_left_over;
							?>
						</td>
						<td> 
							<p>
								<? $fabric_desc=explode(",",$fabric_desc_details[$row[csf('job_no')]]); echo $display_font_color.join(",<br>",array_unique($fabric_desc)).$font_end; ?>
							</p>
						</td>
					</tr>
				<?	
				$z++;
				$k++;
				}
			}
			else
			{ 
			?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $k; ?>">
					<td width="35"><? echo $i; ?></td>
					<td width="100" align="right">
						<? 
							$d=1;
							foreach($mkt_required_array as $mkt_required_value)
							{
								if($d!=1){echo "<hr/>";}
								echo number_format($mkt_required_value,2,'.','');
							$d++;
							}
							
						?>
					</td>
					<td width="100" align="right" bgcolor="<? echo $discrepancy_td_color; ?>">
						<? 
							echo "<font color='$bgcolor' style='display:none'>".number_format($yarn_issued,2,'.','')."</font>\n";
							$d=1;
							foreach($yarn_desc_array as $yarn_desc)
							{
								if($d!=1){echo "<hr/>";}
								echo $yarn_iss_qnty=$yarn_iss_qnty_array[$yarn_desc];
								$d++;
							}
							
							if($d!=1)
							{
								echo "<hr/>";
							}
							$yarn_desc=join(",",$yarn_desc_array);
							$iss_qnty_not_req=$yarn_iss_qnty_array['not_req'];
							?>
							<a href="##" onclick="openmypage('<? echo $row[csf('po_id')]; ?>','yarn_issue_not','<? echo $yarn_desc; ?>','','','','','')"><? echo number_format($iss_qnty_not_req,2);?></a>
					</td>

					<td width="100" align="right">
						 <a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','yarn_trans','')"><? echo number_format($net_trans_yarn,2,'.','');  ?></a>
						<? 
							$html.=number_format($net_trans_yarn,2); 
							$tot_net_trans_yarn_qnty+=$net_trans_yarn;
						?>
					</td>
					<td width="100" align="right">
						<? 
							echo number_format($balance,2,'.','');
						?>
					</td>
					<td width="100" align="right" bgcolor="<? echo $bgcolor_grey_td; ?>"> <? echo number_format($required_qnty,2,'.',''); ?></td>
					<td width="100" align="right" bgcolor="<? echo $discrepancy_td_color; ?>"><a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_receive','')"><? echo number_format($grey_recv_qnty,2,'.',''); ?></a></td>
					<td width="100" align="right">
						<? 
							echo number_format($grey_prod_balance,2,'.','');
						?>
					</td>
					<td width="100" align="right"><a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_purchase','')"><? echo number_format($grey_del_store,2,'.',''); ?></a></td>
					<td width="100" align="right"><a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_purchase','')"><? echo number_format($grey_purchase_qnty,2,'.',''); ?></a></td>
					<td width="100" align="right">
						<a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','knit_trans','')"><? echo number_format($net_trans_knit,2,'.','');  ?></a>
						<? 
							$tot_net_trans_knit_qnty+=$net_trans_knit;
						?>
					</td>
					<td width="100" align="right"><? echo number_format($grey_balance,2,'.',''); ?></td>
					<td width="100" align="right"><a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','grey_issue','')"><? echo number_format($grey_fabric_issue,2,'.',''); ?></a>
					</td>
					<td width="100">&nbsp;</td>
					<td width="100" align="right"><a  href="##" onclick="open_febric_receive_status_order_wise_popup('<? echo $row[csf('po_id')]; ?>','batch_qnty','')"><?  //echo number_format($batch_color_qnty,2,'.',''); ?></a></td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td width="100">&nbsp;</td>
					<td> 
						<p>
							<? $fabric_desc=explode(",",$fabric_desc_details[$row[csf('job_no')]]); echo join(",<br>",array_unique($fabric_desc)); ?>
						</p>
					</td>
				</tr>
				<?	
					$tot_batch_qnty_excel+=$batch_qnty;
			$k++;
			}
		$i++;	
		}
	}// end main query  
				
?>
</tbody></table>
<?
exit;	
}



if($action=="trims_approval")
{
?>	
Not Found XL Design
<?
exit;	
}




if($action=="generate_report_summary")
{
	
	
	if(str_replace("'","",$cbo_company_name)==0) $company_name=""; else $company_name=" and a.company_name=".str_replace("'","",$cbo_company_name)."";
	if(str_replace("'","",$cbo_buyer_name)==0) $buyer_name=""; else $buyer_name=" and a.buyer_name=".str_replace("'","",$cbo_buyer_name)."";
	if(trim($txt_date_from)!="") $start_date=$txt_date_from;
	if(trim($txt_date_to)!="") $end_date=$txt_date_to;
	if(str_replace("'","",$cbo_team_name)=="0") $team_leader=""; else $team_leader=" and a.team_leader=".str_replace("'","",$cbo_team_name)."";
	if(str_replace("'","",$cbo_team_member)=="0") $dealing_marchant=""; else $dealing_marchant=" and a.dealing_marchant=".str_replace("'","",$cbo_team_member)."";
	//echo $txt_date_from;die;
	$strar_month=str_replace("0","",date('m', strtotime($txt_date_from)));
	$end_month=str_replace("0","",date('m', strtotime($txt_date_to)));
	//echo change_date_format(".$txt_date_from.");die;
	$end_year=date('Y', strtotime($txt_date_to));
	//echo $start_year."dd".$end_year;die;

	if ($start_date!="" && $end_date!="")
		{
			$date_cond="and b.pub_shipment_date between $start_date and  $end_date";
		}
		else	
		{
			$date_cond="";
		}
   
   if($cbo_category_by==1)
	{
		 if($db_type==2) $shipment_year="  extract(year from c.country_ship_date) as year";
		if($db_type==0) $shipment_year="  year(c.country_ship_date) as year";
		if($db_type==2) $shipment_month="  extract(month from c.country_ship_date) as month";
		if($db_type==0) $shipment_month="  month(c.country_ship_date) as month";
	}
	else
	{
		 if($db_type==2) $shipment_year="  extract(year from b.pub_shipment_date) as year";
		if($db_type==0) $shipment_year="  year(b.pub_shipment_date) as year";
		if($db_type==2) $shipment_month="  extract(month from b.pub_shipment_date) as month";
		if($db_type==0) $shipment_month="  month(b.pub_shipment_date) as month";
	}
   
	if (str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
		{
			if($cbo_category_by==1)
			{
				$date_cond="and c.country_ship_date between $txt_date_from and  $txt_date_to";
			}
			else
			{
				$date_cond="and b.pub_shipment_date between $txt_date_from and  $txt_date_to";	
			}
			
		}
	else	
		{
			$date_cond="";
		}
 if($cbo_category_by==1)
	{
		$data_array=sql_select("select   a.company_name, a.buyer_name,  b.is_confirmed,  sum(c.order_quantity) as po_quantity_pcs, $shipment_year,$shipment_month,  sum(c.order_total) as po_total_price from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id  $company_name $buyer_name $team_leader $dealing_marchant $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by  a.company_name, a.buyer_name,  b.is_confirmed,c.country_ship_date order by c.country_ship_date ");
	}
	else
	{
		$data_array=sql_select("select   a.company_name, a.buyer_name,  b.is_confirmed,  sum(c.order_quantity) as po_quantity_pcs, $shipment_year,$shipment_month,  sum(c.order_total) as po_total_price from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and b.id=c.po_break_down_id  $company_name $buyer_name $team_leader $dealing_marchant $date_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by  a.company_name, a.buyer_name,  b.is_confirmed,b.pub_shipment_date order by b.pub_shipment_date ");
		
	}
		
		$project_data_arr=array();
		$confrim_data_arr=array();
		$month_count_arr=array();
		$total_buyer_arr=array();
		$total_qty_arr=array();
		$total_confrim=array();
		$total_project=array();
		$grand_confirm_buyer=array();
		$grand_project_buyer=array();
		
		$buyer_total=array();
	    foreach($data_array as $row)
		  {
			 $total_buyer_arr[$row[csf('company_name')]][$row[csf('buyer_name')]]=$row[csf('buyer_name')];
			 $month_count_arr[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['year']=$row[csf('year')];
			 $month_count_arr[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['month']=$row[csf('month')];
			 $total_qty_arr[$row[csf('company_name')]][$row[csf('buyer_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			 $buyer_total[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			 $buyer_total[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['amount']+=$row[csf('po_total_price')];
			 
		if($row[csf('is_confirmed')]==1)
		   {
			 $confrim_data_arr[$row[csf('company_name')]][$row[csf('buyer_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			 $confrim_data_arr[$row[csf('company_name')]][$row[csf('buyer_name')]][$row[csf('year')]][$row[csf('month')]]['amount']+=$row[csf('po_total_price')]; 
			  $total_confrim[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			  $total_confrim[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['amount']+=$row[csf('po_total_price')]; 
			  $grand_confirm_buyer[$row[csf('company_name')]][$row[csf('buyer_name')]]['poqty']+=$row[csf('po_quantity_pcs')]; 
			  $grand_confirm_buyer[$row[csf('company_name')]][$row[csf('buyer_name')]]['amount']+=$row[csf('po_total_price')]; 
			  
			  $grand_total_confirm_po+=$row[csf('po_quantity_pcs')];
			  $grand_total_confirm_amount+=$row[csf('po_total_price')];      
		   }
		   if($row[csf('is_confirmed')]==2)
		   {
			 $project_data_arr[$row[csf('company_name')]][$row[csf('buyer_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			 $project_data_arr[$row[csf('company_name')]][$row[csf('buyer_name')]][$row[csf('year')]][$row[csf('month')]]['amount']+=$row[csf('po_total_price')];
			  $total_project[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['poqty']+=$row[csf('po_quantity_pcs')];
			  $total_project[$row[csf('company_name')]][$row[csf('year')]][$row[csf('month')]]['amount']+=$row[csf('po_total_price')];
			  $grand_project_buyer[$row[csf('company_name')]][$row[csf('buyer_name')]]['poqty']+=$row[csf('po_quantity_pcs')]; 
			  $grand_project_buyer[$row[csf('company_name')]][$row[csf('buyer_name')]]['amount']+=$row[csf('po_total_price')];
			  $grand_total_poject_po+=$row[csf('po_quantity_pcs')];
			  $grand_total_poject_amount+=$row[csf('po_total_price')];  
			
		   }
			
			//$month_count_arr[$row[csf('year')]][$row[csf('month')]]=$row[csf('month')];	
				
		  }
	
	            $total_month=0;
	            foreach($month_count_arr as $company_id=>$compnay_val)
                      {
                         foreach($compnay_val as $year_id=>$year_val)
                          {
                              foreach($year_val as $month_id=>$month_val)
                               {
                                $total_month=$total_month+1;
                               }
                           }
                         
                       }
	
	$table_width=120+($total_month*530)+590;
	$col_span=2+($total_month*7)+8;
	//echo $col_span;die;
	
	ob_start();
	
	?>
  <fieldset style="width:<? echo $table_width+10;  ?>px;">  
  <table id="" class="" width="<? echo $table_width;  ?>" cellspacing="0" >
     <tr class="" style="border:none; ">
       <td colspan="<? echo $col_span; ?>" align="center" style="font-size:24px"> Order booking Summary</td>
     </tr>
      <tr class="" style="border:none;">
       <td colspan="<? echo $col_span; ?>" align="center" style="font-size:20px">Company Name:  <? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></td>
     </tr>
      <tr class="" style="border:none;">
       <td colspan="<? echo $col_span; ?>" align="center" style="font-size:20px">
       Date: 
	   <? 
	    if($db_type==0){     echo change_date_format(str_replace("'","",$txt_date_from))." To  ".change_date_format(str_replace("'","",$txt_date_to)); }
		if($db_type==2){ echo str_replace("'","",$txt_date_from)."  To  ".str_replace("'","",$txt_date_to); }
	    ?> 
        
        </td>
     </tr>
  </table>
    <table id="table_header" class="rpt_table" width="<? echo $table_width;  ?>" cellpadding="0" cellspacing="0" border="1" rules="all">
      <thead>
           <tr >
                <th width="40" rowspan="2">SL</th>
                <th width="80" rowspan="2">Buyer</th>
                  <?
                    foreach($month_count_arr as $company_id=>$compnay_val)
                      {
                         foreach($compnay_val as $year_id=>$year_val)
                          {
                              foreach($year_val as $month_id=>$month_val)
                               {
                                 ?>  
                                   <th width="530" colspan="7"><?   echo $months[$month_val['month']]."   ".$month_val['year']; ?></th>
                                
                                  <?
                               }
                           }
                         
                       }
                  ?>
                 <th width="590" colspan="8">Total</th>
            </tr>
            <tr>
            <?
                  foreach($month_count_arr as $company_id=>$compnay_val)
                     {
                        foreach($compnay_val as $year_id=>$year_val)
                        {
                            foreach($year_val as $month_id=>$month_val)
                            {
                               ?>  
                                    <th width="80" >Proj. Qty</th>
                                    <th width="80" >Proj. Amt </th>
                                    <th width="80" >Conf. Qty</th>
                                    <th width="80" >Conf. Amt</th>
                                    <th width="80" >Total Qty</th>
                                    <th width="80" >Total Amt</th>
                                    <th width="50" >%</th>
                                <?
                            }
                        }
                         
                     }
            ?> 
            
                    <th width="80" >Proj. Qty</th>
                    <th width="80" >Proj. Amt </th>
                    <th width="80" >Conf. Qty</th>
                    <th width="80" >Conf. Amt</th>
                    <th width="80" >Total Qty</th>
                    <th width="80" >Total Amt</th>
                    <th width="50" >%</th>
                    <th width="60" >Avg Price</th>
            </tr>
        </thead>
        <tbody>
              <?
			  $i=1;
			    foreach($total_buyer_arr as $com_id=>$com_val)
				{
				   foreach($com_val as $buy_id=>$buy_val)
						{	
					     if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						   ?>
					  
							 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_2nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_2nd<? echo $i; ?>">
                                    <td> <? echo $i; ?>  </td>
                                    <td align="center"> <? echo $buyer_short_name_arr[$buy_val]; ?>  </td>
										<?
                                           foreach($month_count_arr as $company_id=>$compnay_val)
                                             {
                                                foreach($compnay_val as $year_id=>$year_val)
                                                {
                                                    foreach($year_val as $month_id=>$month_val)
                                                    {
													  $buyer_pc_total=$project_data_arr[$com_id][$buy_id][$year_id][$month_id]['poqty']+$confrim_data_arr[$com_id][$buy_id][$year_id][$month_id]['poqty'];
													  	  $buyer_pc_total_amount=$project_data_arr[$com_id][$buy_id][$year_id][$month_id]['amount']+$confrim_data_arr[$com_id][$buy_id][$year_id][$month_id]['amount'];
                                                       ?>  
                                                            <td width="80"  align="right"><? echo  number_format($project_data_arr[$com_id][$buy_id][$year_id][$month_id]['poqty'],0);  ?></td>
                                                            <td width="80"  align="right"><? echo  number_format($project_data_arr[$com_id][$buy_id][$year_id][$month_id]['amount'],2);  ?> </td>
                                                            <td width="80"  align="right"><? echo  number_format($confrim_data_arr[$com_id][$buy_id][$year_id][$month_id]['poqty'],0);  ?></td>
                                                            <td width="80"  align="right"><? echo  number_format($confrim_data_arr[$com_id][$buy_id][$year_id][$month_id]['amount'],2);  ?></td>
                                                            <td width="80"  align="right"><? echo  number_format($buyer_pc_total,0);  ?></td>
                                                            <td width="80"  align="right"><? echo  number_format($buyer_pc_total_amount,2);  ?></td>
                                                            <td width="50"  align="center"><? echo  number_format(($buyer_pc_total_amount/$buyer_total[$company_id][$year_id][$month_id]['amount'])*100,2);  ?></td>
                                                            
                                                       
                                                        
                                                        <?
                                                    }
                                                }
                                                 
                                             }
                                        
                                        ?>
                                        <td width="80" align="right"><? echo  number_format($grand_project_buyer[$company_id][$buy_id]['poqty'],0);  ?></td>
                                        <td width="80" align="right"><? echo  number_format($grand_project_buyer[$company_id][$buy_id]['amount'],2);  ?> </td>
                                        <td width="80" align="right"><? echo  number_format($grand_confirm_buyer[$company_id][$buy_id]['poqty'],0);  ?></td>
                                        <td width="80" align="right"><? echo  number_format($grand_confirm_buyer[$company_id][$buy_id]['amount'],2);  ?></td>
                                        <td width="80" align="right"><? echo  number_format($grand_project_buyer[$company_id][$buy_id]['poqty']+$grand_confirm_buyer[$company_id][$buy_id]['poqty'],0);  ?></td>
                                        <td width="80" align="right"><? echo  number_format($grand_project_buyer[$company_id][$buy_id]['amount']+$grand_confirm_buyer[$company_id][$buy_id]['amount'],2);  ?></td>
                                        <td width="50" align="center">

										<?
										
										$buyer_wise_grand_total=($grand_project_buyer[$company_id][$buy_id]['amount']+$grand_confirm_buyer[$company_id][$buy_id]['amount']);
										$grand_total_all_buyer=$grand_total_poject_amount+$grand_total_confirm_amount;
										 echo number_format(($buyer_wise_grand_total/$grand_total_all_buyer)*100,2);
										  ?>

                                        </td>
                                        <td width="60" align="right">
										<?
									  	$grand_total_price_all_buyer=$grand_project_buyer[$company_id][$buy_id]['poqty']+$grand_confirm_buyer[$company_id][$buy_id]['poqty'];
										$buyer_wise_grand_total_price=$grand_project_buyer[$company_id][$buy_id]['amount']+$grand_confirm_buyer[$company_id][$buy_id]['amount'];
										
										
										  echo number_format(($buyer_wise_grand_total_price/$grand_total_price_all_buyer),2);
										 
										 
										   ?>
                                        
                                        
                                        
                                        </td>
							 </tr>
							
							<?
							$i++;
						}
				}
				?>
        </tbody>
        <tfoot>
            <tr> 
                <th width="40" ></th>
                <th width="120" >Total</th>
                <?
				  foreach($month_count_arr as $company_id=>$compnay_val)
						 {
							foreach($compnay_val as $year_id=>$year_val)
							{
								foreach($year_val as $month_id=>$month_val)
								{
								   ?>  
										<th width="80" align="right" ><? echo  number_format($total_project[$company_id][$year_id][$month_id]['poqty'],0);  ?></th>
										<th width="80" align="right"> <? echo  number_format($total_project[$company_id][$year_id][$month_id]['amount'],2);  ?></th>
										<th width="80" align="right"><? echo  number_format($total_confrim[$company_id][$year_id][$month_id]['poqty'],0);  ?></th>
										<th width="80" align="right"><? echo  number_format($total_confrim[$company_id][$year_id][$month_id]['amount'],2);  ?></th>
										<th width="80" align="right"><? echo  number_format($buyer_total[$company_id][$year_id][$month_id]['poqty'],0);  ?></th>
										<th width="80" align="right"><? echo  number_format($buyer_total[$company_id][$year_id][$month_id]['amount'],2);  ?></th>
										<th width="50" align="right" ></th>
									<?
								}
							}
							 
						 }
				 ?> 
            
                    <th width="80" align="right"><? echo  number_format($grand_total_poject_po,0); ?></th>
                    <th width="80" align="right"><? echo  number_format($grand_total_poject_amount,2); ?></th>
                    <th width="80" align="right"><? echo  number_format($grand_total_confirm_po,0); ?></th>
                    <th width="80" align="right"><? echo  number_format($grand_total_confirm_amount,2); ?></th>
                    <th width="80" align="right"><? echo  number_format($grand_total_poject_po+$grand_total_confirm_po,0); ?></th>
                    <th width="80" align="right"><? echo  number_format($grand_total_poject_amount+$grand_total_confirm_amount,2); ?></th>
                    <th width="50" align="right"></th>
                    <th width="60" align="right"> <? echo  number_format(($grand_total_poject_amount+$grand_total_confirm_amount)/($grand_total_poject_po+$grand_total_confirm_po),2); ?></th>
            </tr>
        </tfoot>
    </table>
    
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
		//$filename=$user_id."_".$name.".xls";
		echo "$total_data####$filename";
		exit(); 
	
}

?>