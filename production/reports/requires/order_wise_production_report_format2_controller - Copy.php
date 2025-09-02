<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------------------------------

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location", 120, "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "-- Select --", $selected, "load_drop_down( 'requires/date_wise_production_report_controller', this.value, 'load_drop_down_floor', 'floor_td' );",0 );     	 
}

if ($action=="load_drop_down_floor")
{
	echo create_drop_down( "cbo_floor", 110, "select id,floor_name from lib_prod_floor where status_active =1 and is_deleted=0 and location_id='$data' order by floor_name","id,floor_name", 1, "-- Select --", $selected, "",0 );     	 
}

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "-- Select --", $selected, "" );     	 
	exit();
}
$color_Arr_library=return_library_array( "select id,color_name from lib_color", "id", "color_name" );	


if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$cbo_location=str_replace("'","",$cbo_location);
	$cbo_floor=str_replace("'","",$cbo_floor);
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);
	$txt_order_no=str_replace("'","",$txt_order_no);
	$cbo_job_year=str_replace("'","",$cbo_job_year);
	if($txt_date_from!="" && $txt_date_to!="")
	{
		if($db_type==0)
		{
			$txt_datefrom=change_date_format($txt_date_from,'yyyy-mm-dd');
			$txt_dateto=change_date_format($txt_date_to,'yyyy-mm-dd');
		}
		else if($db_type==2)
		{
			$txt_datefrom=change_date_format($txt_date_from,'','',-1);
			$txt_dateto=change_date_format($txt_date_to,'','',-1);
		}
	}

	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
 	$buyer_short_library=return_library_array( "select id,short_name from lib_buyer", "id", "short_name"  );
 	$location_library=return_library_array( "select id,location_name from lib_location", "id", "location_name"  ); 
	$floor_library=return_library_array( "select id,floor_name from lib_prod_floor", "id", "floor_name"  ); 
	$line_library=return_library_array( "select id,line_name from lib_sewing_line", "id", "line_name"  ); 
 	$country_library=return_library_array( "select id,country_name from lib_country", "id", "country_name"  );

	if($type==1)
	{
		
		$str_cond_product="";
		if($txt_order_no!="")
		{
			$po_id=return_field_value("id as po_id","wo_po_break_down","po_number='$txt_order_no' and status_active=1 and is_deleted=0","po_id");
			if($po_id!="") $str_cond_product =" and c.po_break_down_id=$po_id";
		}
		
		if($txt_datefrom!="" && $txt_dateto!="") $str_cond_product.=" and c.country_ship_date between  '$txt_datefrom' and '$txt_dateto'";
		
		
		if($db_type==0)
		{
			$prod_sql="SELECT c.po_break_down_id, c.item_number_id,e.country_id,e.color_number_id,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN d.production_qnty ELSE 0 END),0) AS cutting_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' THEN d.production_qnty ELSE 0 END),0) AS printing_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS print,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS emb,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS wash,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS special,
				IFNULL(sum(CASE WHEN c.production_type ='3' THEN d.production_qnty ELSE 0 END),0) AS printreceived_qnty, 
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS printr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS embr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS washr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS specialr,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_out,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_out,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN d.production_qnty ELSE 0 END),0) AS iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN d.production_qnty ELSE 0 END),0) AS finish_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN d.reject_qty ELSE 0 END),0) AS cutting_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN d.reject_qty ELSE 0 END),0) AS finish_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='5' THEN d.reject_qty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c, pro_garments_production_dtls d,  wo_po_color_size_breakdown e
			where  
				c.id=d.mst_id and d.color_size_break_down_id=e.id and c.status_active=1 and c.is_deleted=0 $str_cond_product 
			group by c.po_break_down_id, c.item_number_id,e.country_id,e.color_number_id";
		}
		else
		{
			$prod_sql= "SELECT c.po_break_down_id, c.item_number_id,e.country_id,e.color_number_id,
				NVL(sum(CASE WHEN c.production_type ='1' THEN d.production_qnty ELSE 0 END),0) AS cutting_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' THEN d.production_qnty ELSE 0 END),0) AS printing_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS print,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS emb,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS wash,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS special,
				NVL(sum(CASE WHEN c.production_type ='3' THEN d.production_qnty ELSE 0 END),0) AS printreceived_qnty, 
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS printr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS embr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS washr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS specialr,
				
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_out,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_out,
				
				NVL(sum(CASE WHEN c.production_type ='7' THEN d.production_qnty ELSE 0 END),0) AS iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN d.production_qnty ELSE 0 END),0) AS finish_qnty,
				NVL(sum(CASE WHEN c.production_type ='1' THEN d.reject_qty ELSE 0 END),0) AS cutting_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN d.reject_qty ELSE 0 END),0) AS finish_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='5' THEN d.reject_qty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c, pro_garments_production_dtls d,  wo_po_color_size_breakdown e
			where  
				c.id=d.mst_id and d.color_size_break_down_id=e.id and c.status_active=1 and c.is_deleted=0 $str_cond_product
			group by c.po_break_down_id, c.item_number_id,e.country_id,e.color_number_id";
		}
		//echo $prod_sql;die;
			
		$gmts_prod_arr=array();
		$res_gmtsData=sql_select($prod_sql);
		foreach($res_gmtsData as $gmtsRow)
		{
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['cutting_qnty']=$gmtsRow[csf('cutting_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['printing_qnty']=$gmtsRow[csf('printing_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['print']=$gmtsRow[csf('print')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['emb']=$gmtsRow[csf('emb')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['wash']=$gmtsRow[csf('wash')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['special']=$gmtsRow[csf('special')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['printreceived_qnty']=$gmtsRow[csf('printreceived_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['printr']=$gmtsRow[csf('printr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['embr']=$gmtsRow[csf('embr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['washr']=$gmtsRow[csf('washr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['specialr']=$gmtsRow[csf('specialr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingin_qnty_in']=$gmtsRow[csf('sewingin_qnty_in')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_in']=$gmtsRow[csf('sewingout_qnty_in')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingin_qnty_out']=$gmtsRow[csf('sewingin_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_out']=$gmtsRow[csf('sewingout_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_out']=$gmtsRow[csf('sewingout_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty']=$gmtsRow[csf('sewingout_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['iron_qnty']=$gmtsRow[csf('iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['re_iron_qnty']=$gmtsRow[csf('re_iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['finish_qnty']=$gmtsRow[csf('finish_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['cutting_rej_qnty']=$gmtsRow[csf('cutting_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_rej_qnty']=$gmtsRow[csf('sewingout_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('country_id')]][$gmtsRow[csf('color_number_id')]]['finish_rej_qnty']=$gmtsRow[csf('finish_rej_qnty')];
			
		}
		
		
		
		
		$str_cond="";
		if($cbo_company_name!=0) $str_cond=" and a.company_name=$cbo_company_name";
		if($cbo_buyer_name!=0) $str_cond.=" and a.buyer_name=$cbo_buyer_name";
		if($cbo_location!=0) $str_cond.=" and a.location_name=$cbo_location";
		if($cbo_job_year!=0)
		{
			if($db_type==0) $str_cond.=" and year(a.insert_date)='$cbo_job_year'";
			if($db_type==2) $str_cond.=" and to_char(a.insert_date,'YYYY')='$cbo_job_year'";
			if($txt_order_no!="") $str_cond.=" and b.po_number='$txt_order_no'";
		}
		else
		{
			if($txt_order_no!="") $str_cond.=" and b.po_number like '$txt_order_no'";
		}
		if($txt_datefrom!="" && $txt_dateto!="") $str_cond.=" and c.country_ship_date between  '$txt_datefrom' and '$txt_dateto'";
		
		
		$ex_factory_arr=array();
		$ex_factory_data=sql_select("select a.po_break_down_id, a.item_number_id, c.country_id, c.color_number_id, MAX(a.ex_factory_date) AS ex_factory_date,sum(b.production_qnty) AS ex_factory_qnty from pro_ex_factory_mst a, pro_ex_factory_dtls b, wo_po_color_size_breakdown c where a.id=b.mst_id and b.color_size_break_down_id=c.id and a.status_active=1 and a.is_deleted=0 group by a.po_break_down_id, a.item_number_id, c.country_id, c.color_number_id");
		foreach($ex_factory_data as $exRow)
		{
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]][$exRow[csf('country_id')]][$exRow[csf('color_number_id')]]['date']=$exRow[csf('ex_factory_date')];
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]][$exRow[csf('country_id')]][$exRow[csf('color_number_id')]]['qty']=$exRow[csf('ex_factory_qnty')];
		}
		
		
		
		$order_sql="select a.id job_id, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, b.id as po_id, b.po_number, b.excess_cut, c.item_number_id as item_number_id, c.country_id, c.country_ship_date, c.color_number_id, sum(c.order_quantity) as order_quantity, sum(c.order_total) as order_total ,max(c.shiping_status) as shiping_status
		from wo_po_details_master a,wo_po_break_down b, wo_po_color_size_breakdown c 
		where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.shiping_status<>3 $str_cond
		group by a.id,a.job_no_prefix_num,a.company_name,a.buyer_name,a.style_ref_no,b.id,b.po_number, b.excess_cut, c.item_number_id, c.country_id, c.country_ship_date, c.color_number_id
		order by c.country_ship_date, c.item_number_id,c.country_id,c.color_number_id";
		//echo $order_sql;
		
		ob_start();
		
		
		$result=sql_select($order_sql);
		$i=0; $k=0; $date=date("Y-m-d"); 
		$days_in_hand="";
		foreach($result as $orderRes)
		{ 
		
		   $i++;
		   if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
		   
			$k++;
			
			$ex_factory_date=$ex_factory_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['date'];
			$ex_factory_qnty=$ex_factory_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['qty'];
			
			$po_quantity_in_pcs=$orderRes[csf("order_quantity")];
			$color=""; $days_remian="";
			$days_remian=datediff("d",$date,$orderRes[csf("country_ship_date")]); 
			$days_in_hand=datediff("d",$date,$orderRes[csf("country_ship_date")]); 
			if($orderRes[csf("country_ship_date")] > $date) 
			{
				$color="";
			}
			else if($orderRes[csf("country_ship_date")] < $date) 
			{
				$color="red";
			}														
			else if($orderRes[csf("country_ship_date")] >= $date && $days_remian<=5 ) 
			{
				$color="orange";
			}
			//end if condition
			//if($days_in_hand<0) $days_in_hand=abs($days_in_hand)." Days Pass";
			//print_r($gmts_prod_arr[$orderRes[csf("id")]]);
			
			
			
			$cutting_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['cutting_qnty'];
			$embl_recv_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['printreceived_qnty'];
			$sewingin_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['sewingin_qnty_in'];
			$sewingout_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['sewingout_qnty_in'];
			$sewingin_subcon=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['sewingin_qnty_out'];
			$sewingout_subcon=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['sewingout_qnty_out'];
			$iron_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['iron_qnty'];
			$re_iron_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['re_iron_qnty'];
			$finish_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['finish_qnty'];
			$print_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['print'];
			$embl_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['emb'];
			$wash_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['wash'];
			$spwork_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['special'];
			$print_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['printr'];
			$emb_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['embr'];
			$wash_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['washr'];
			$spcial_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['specialr'];
			$cutting_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['cutting_rej_qnty'];
			$sewing_out_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['sewingout_rej_qnty'];
			$finish_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("country_id")]][$orderRes[csf("color_number_id")]]['finish_rej_qnty'];

			
			$buyer_array[$orderRes[csf("buyer_name")]]['print']+=$print_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['emb']+=$embl_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['wash']+=$wash_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['spwork']+=$spwork_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['print_rec']+=$print_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['emb_rec']+=$emb_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['wash_rec']+=$wash_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['spwork_rec']+=$spcial_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['poQty']+=$po_quantity_in_pcs;
			$buyer_array[$orderRes[csf("buyer_name")]]['poVal']+=$orderRes[csf("order_total")];
			$buyer_array[$orderRes[csf("buyer_name")]]['ex']+=$ex_factory_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['cQty']+=$cutting_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['prQty']+=$embl_recv_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['sQty']+=$sewingin_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['soQty']+=$sewingout_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewing']+=$sewingin_subcon;
			$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewout']+=$sewingout_subcon;
			$buyer_array[$orderRes[csf("buyer_name")]]['iQty']+=$iron_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['reiQty']+=$re_iron_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['fQty']+=$finish_qnty;
			$actual_exces_cut = $cutting_qnty;
			if($actual_exces_cut < $po_quantity_in_pcs) $actual_exces_cut=""; else $actual_exces_cut=number_format( (($actual_exces_cut-$po_quantity_in_pcs)/$po_quantity_in_pcs)*100,2)."%";

			$embl_iss_qty=$print_issue+$embl_issue+$wash_issue+$spwork_issue;
			$embl_receive_total="";	
			$embl_recv_qty=$print_rec+$emb_rec+$wash_rec+$spcial_rec;
			$rej_value=$cutting_reject+$sewing_out_reject+$finish_reject;
			$shortage = $po_quantity_in_pcs-$ex_factory_qnty;
			$finish_status = $finish_qnty*100/$po_quantity_in_pcs;
			
			$company_name=$orderRes[csf("company_name")];
			$po_id=$orderRes[csf("po_id")];
			$item_id=$orderRes[csf("item_number_id")];
			if(($ex_factory_date=="" || $ex_factory_date=="0000-00-00")) $ex_factory_date="&nbsp;"; else $ex_factory_date=change_date_format($ex_factory_date);
			//if($orderRes[csf("shiping_status")]==3) $days_remian=$days_remian; else $days_remian="---";
			//if(round($actual_exces_cut) > round($orderRes[csf("excess_cut")])) $excess_bgcolor="bgcolor='#FF0000'"; else $excess_bgcolor="";
			$total_rej_value+=$rej_value; 
			//$template_id=$template_id_arr[$orderRes[csf('id')]];
			$html.="<tr bgcolor='$bgcolor' onclick=change_color('tr_2nd$k','$bgcolor') id=tr_2nd$k>";
			$html.='<td width="30">'.$display_font_color.$i.$font_end.'</td>
					<td width="130"><p><a href="##" onclick="progress_comment_popup('.$orderRes[csf("po_id")].",'".$template_id."',".$tna_process_type.')">'.$display_font_color.$orderRes[csf("po_number")].$font_end.'</a></p></td>
					
					<td width="60"><p>'.$display_font_color.$buyer_short_library[$orderRes[csf("buyer_name")]].$font_end.'</p></td>
					<td width="80" align="center"><p>'.$display_font_color.$orderRes[csf("job_no_prefix_num")].$font_end.'</p></td>
					<td width="120"><p>'.$display_font_color.$orderRes[csf("style_ref_no")].$font_end.'</p></td>
					<td width="130"><p>'.$garments_item[$orderRes[csf("item_number_id")]].'</p></td>
					<td width="80" align="center" bgcolor="'.$color.'">'.change_date_format($orderRes[csf("country_ship_date")]).'&nbsp;</td>
					<td width="80" align="center" bgcolor="'.$color.'">'.$country_library[$orderRes[csf("country_id")]].'&nbsp;</p></td>
					<td width="80" align="center" bgcolor="'.$color.'"><p>'.$color_Arr_library[$orderRes[csf("color_number_id")]].'&nbsp;</td>
					<td width="80" align="right"><a href="##" onclick="openmypage_order('.$po_id.",".$company_name.",".$item_id.",0,'OrderPopup'".')">'.$po_quantity_in_pcs.'</a></td>
					<td width="80" align="right">&nbsp;'.$days_in_hand.'</td>
					<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'exfactory','','','','0'".')">'.$ex_factory_date.'</a></td>
					<td width="80" align="center">'.$days_remian.'&nbsp;</td>
					<td width="80" align="right">&nbsp;'.number_format($orderRes[csf("excess_cut")],2)." %".'</td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','1','1','product_popup'".')">'.$cutting_qnty.'</a></td>
					<td width="80" align="right" '.$excess_bgcolor.'>&nbsp;'.$actual_exces_cut.'</td>
					
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','2','1','product_popup'".')">'.$print_issue.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','3','1','product_popup'".')">'.$print_rec.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','2','2','product_popup'".')">'.$embl_issue.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','3','2','product_popup'".')">'.$emb_rec.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','2','4','product_popup'".')">'.$spwork_issue.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','3','4','product_popup'".')">'.$spcial_rec.'</a></td>
					
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','4','1','product_popup'".')">'.$sewingin_qnty.'</a></td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','5','1','product_popup'".')">'.$sewingout_qnty.'</a></td>
					
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','4','3','product_popup'".')">'.$sewingin_subcon.'</a></td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','5','3','product_popup'".')">'.$sewingout_subcon.'</a></td>
					
				
					<td width="80" align="right">'.($sewingin_qnty+$sewingin_subcon).'</td>
					<td width="80" align="right">'.($sewingout_subcon+$sewingout_qnty).'</td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','2','3','product_popup'".')">'.$wash_issue.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','3','3','product_popup'".')">'.$wash_rec.'</a></td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','7','1','product_popup'".')">'.$iron_qnty.'</a></td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','7','2','product_popup'".')">'.$re_iron_qnty.'</a></td>
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','8','1','product_popup'".')">'.$finish_qnty.'</a></td>
					<td width="80" align="right">&nbsp;'.number_format($finish_status,2)." %".'</td>
					
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_rej('.$po_id.",".$item_id.",'reject_qty','','','$type',''".')">'.$rej_value.'</a></td>
					<td width="80" align="right"><a href="##" onclick="openmypage_popup('.$po_id.",'".$item_id."','".$orderRes[csf("country_id")]."','".$orderRes[csf("color_number_id")]."','10','1','product_popup'".')">'.$ex_factory_qnty.'</a></td>
					<td width="80" align="right">&nbsp;'.$shortage.'</td>
					<td width="85">'.$shipment_status[$orderRes[csf("shiping_status")]].'</td>
					<td>&nbsp;<a href="##" onclick="openmypage_remark('.$po_id.",".$item_id.",0,'date_wise_production_report'".')">Veiw</a></td>
				</tr>';
		}// end main foreach  exfactory
		?>
        <div>
			<table width="1500" cellspacing="0" >
				<tr class="form_caption" style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:16px; font-weight:bold" >
						<? 
							echo "Order Wise RMG Production Status";
						
						?>    
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none; font-size:14px;">
						Company Name : <? echo $company_library[str_replace("'","",$cbo_company_name)]; ?>                                
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:12px; font-weight:bold">
						<?
							if(str_replace("'","",trim($txt_date_from))!="" && str_replace("'","",trim($txt_date_to))!="")
							{
								echo "From $fromDate To $toDate" ;
							}
						?>
					</td>
				</tr>
			</table>
			<div style="float:left; width:1930px">
				<table width="1880" cellspacing="0" border="1" class="rpt_table" rules="all" id="" >
					<thead>
						
						 <tr>
							<th rowspan="2" width="30">Sl.</th>    
							<th rowspan="2" width="80">Buyer Name</th>
							<th rowspan="2" width="80">Order Qty.(Pcs)</th>
							<th rowspan="2" width="80"> Cut Qty</th>
							<th rowspan="2" width="80">Sent to Print</th>
							<th rowspan="2" width="80">Rev Print</th>
							<th rowspan="2" width="80">Sent to Emb</th>
							<th rowspan="2"  width="80">Rev Emb</th>
							<th rowspan="2"  width="80">Sent to Sp. Works</th>
							<th rowspan="2" width="80">Rev Sp. Works</th>
							<th width="160" colspan="2">InHouse</th>
							<th width="160" colspan="2">Sub-Contact</th>
							<th rowspan="2" width="80">Total Sewing Input Qty</th>
							<th rowspan="2" width="80">Total Sewing Output Qty</th>
							<th rowspan="2" width="80">Sent to Wash</th>
							<th rowspan="2" width="80">Rev Wash</th>
							<th rowspan="2" width="80">Total Iron Qty</th>
							<th  rowspan="2" width="80">Total Finish Qty</th>
							<th rowspan="2"  width="80">Fin Goods Status %</th>
							<th rowspan="2" width="80">Ex-Fac</th>
							<th rowspan="2" >Ex-Fac%</th>
						 </tr>
						<tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
						 </tr>
					   
					</thead>
				</table>
				<div style="max-height:425px; overflow-y:scroll; width:1900px" >
					<table cellspacing="0" border="1" class="rpt_table"  width="1880" rules="all" id="" >
					<?
						$i=1; $total_po_quantity=0;$total_po_value=0; $total_cut=0; $total_print_iss=0;
						$total_print_re=0; $total_sew_input=0; $total_sew_out=0; $total_iron=0; $total_re_iron=0; $total_finish=0;$total_ex_factory=0;
						foreach($buyer_array as $buyer_id=>$value)
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							?>
							<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
								<td width="30"><? echo $i;?></td>
								<td width="80"><? echo $buyer_short_library[$buyer_id]; ?></td>
								<td width="80" align="right"><? echo number_format($value["poQty"]);?></td>
								<td width="80" align="right"><? echo number_format($value["cQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork_rec"]); ?></td>
                                <td width="80" align="right"><? echo number_format($value["sQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewout"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["sQty"]+$value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]+$value["subcon_sewout"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["iQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["fQty"]); ?></td>
								<? $finish_gd_status = ($value["fQty"]/$value["poQty"])*100; ?>
								<td width="80" align="right"><? echo number_format($finish_gd_status,2); ?></td>
								<td width="80" align="right"><? echo number_format($value["ex"]); ?></td>
								<? $ex_gd_status = ($value["ex"]/$value["poQty"])*100; ?>
								<td width="" align="right"><? echo  number_format($ex_gd_status,2); ?></td>
							</tr>	
							<?		
								$total_po_quantity+=$value["poQty"];
								$total_cut+=$value["cQty"];
								$total_sent_print+=$value["print"];
								$total_print_re+=$value["print_rec"];
								$total_emb+=$value["emb"];
								$total_emb_re+=$value["emb_rec"];
								$total_wash+=$value["wash"];
								$total_wash_re+=$value["wash_rec"];
								$total_spwork+=$value["spwork"];
								$total_spwork_re+=$value["spwork_rec"];
								$total_sew_input+=$value["sQty"];
								$total_sew_out+=$value["soQty"];
								$total_subcon_sewing+=$value["subcon_sewing"];
								$total_subcon_sewout+=$value["subcon_sewout"];
								$total_iron+=$value["iQty"];
								$total_re_iron+=$value["reiQty"];
								$total_finish+=$value["fQty"];
								$total_ex_factory+=$value["ex"];
							$i++;
						}//end foreach 1st
						
						$chart_data_qnty="Order Qty;".$total_po_quantity."\n"."Cutting;".$total_cut."\n"."Sew In;".$total_sew_input."\n"."Sew Out ;".$total_sew_out."\n"."Iron ;".$total_iron."\n"."Finish ;".$total_finish."\n"."Ex-Fact;".$total_ex_factory."\n";
					?>
					</table>
					<table border="1" class="tbl_bottom"  width="1880" rules="all" id="" >
						<tr> 
							<td width="30">&nbsp;</td> 
							<td width="80" align="right">Total</td> 
							<td width="80" id="tot_po_quantity"><? echo number_format($total_po_quantity); ?></td> 
							<td width="80" id="tot_cutting"><? echo number_format($total_cut); ?></td>
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sent_print); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_print_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_emb); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_emb_re); ?></td>
							<td width="80" id="tot_sew_out"><? echo number_format($total_spwork); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_spwork_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewing); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_subcon_sewout); ?></td>
							<td width="80" id="tot_iron"><? echo number_format($total_sew_input+$total_subcon_sewing); ?></td>
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewout+$total_sew_out); ?></td>  
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sew_input); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_sew_out); ?></td> 
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_wash); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_wash_re); ?></td> 
							<td width="80" id="tot_iron"><? echo number_format($total_iron); ?></td> 
							<td width="80" id="tot_finish"><? echo number_format($total_finish); ?></td>
							<? $total_finish_gd_status = ($total_finish/$total_po_quantity)*100; ?>
							<td width="80"><? echo number_format($total_finish_gd_status,2); ?></td >
							<td width="80"><? echo number_format($total_ex_factory); ?></td >
							<? $total_ex_status = ($total_ex_factory/$total_po_quantity)*100; ?>
							<td width=""><? echo number_format($total_ex_status,2); ?></td>
						</tr>
					 </table>
					 <input type="hidden" id="graph_data" value="<? echo substr($chart_data_qnty,0,-1); ?>"/>
				</div>
			</div>
			<div style="float:left; width:600px">   
				<table>
					<tr>
						<td height="21" width="600"><div id="chartdiv"> </div></td>
					</tr>    
				</table>
			</div> 
			<div style="clear:both"></div>
			<table width="3260" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1">
				<thead>
					<tr>
						<th rowspan="2" width="30">SL</th>    
						<th rowspan="2" width="130">Order Number</th>
						<th rowspan="2" width="60">Buyer Name</th>
						<th rowspan="2" width="80">Job Number</th>
						<th rowspan="2" width="120">Style Name</th>
						<th rowspan="2" width="130">Item Name</th>
						<th rowspan="2" width="80">Country Ship Date</th>
						<th rowspan="2" width="80">Country Name</th>
                        <th rowspan="2" width="80">Color Name</th>
                        <th rowspan="2" width="80">Order Qty.</th>
						<th rowspan="2" width="80">Days in Hand</th>
						<th rowspan="2" width="80">Ex-Factory Date</th>
						<th rowspan="2" width="80">Delay</th>
						<th rowspan="2" width="80">Stan. Exc. Cut %</th>
						<th rowspan="2" width="80">Total Cut Qty</th>
						<th rowspan="2" width="80">Actual Exc. Cut %</th>
						<th rowspan="2" width="80">Sent to Print</th>
						<th rowspan="2" width="80">Rev Print</th>
						<th rowspan="2" width="80">Sent to Emb</th>
						<th rowspan="2"  width="80">Rev Emb</th>
						<th rowspan="2"  width="80">Sent to Sp. Works</th>
						<th rowspan="2" width="80">Rev Sp. Works</th>
						<th width="160" colspan="2">InHouse</th>
						<th width="160" colspan="2">Out-bound Sub-Contact</th>
						<th rowspan="2" width="80">Total Sewing Input Qty</th>
						<th rowspan="2" width="80">Total Sewing Output Qty</th>
						<th rowspan="2" width="80">Sent to Wash</th>
						<th rowspan="2" width="80">Rev Wash</th>
						<th rowspan="2" width="80">Total Iron Qty</th>
						<th rowspan="2" width="80">Total Re-Iron Qty</th>
						<th rowspan="2" width="80">Total Finish Qty</th>
						<th rowspan="2" width="80">Fin Goods Status</th>
						<th rowspan="2" width="80">Reject Qty</th>
						<th rowspan="2" width="80">Total Ex-Factory</th>
						<th rowspan="2" width="80">Shortage/ Excess</th>
						<th rowspan="2" width="85">Status</th>
						<th rowspan="2" >Remarks</th>
					 </tr>
					 <tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
					</tr>
				</thead>
			</table>
			<div style="max-height:425px; overflow-y:scroll; width:3280px" id="scroll_body">
				<table border="1" class="rpt_table" width="3260" rules="all" id="table_body">
					<?  echo $html; ?>  
				</table>	
				<table border="1" class="tbl_bottom" width="3260" rules="all" id="report_table_footer_1" >
					<tr>
						<td width="30"></td>
						<td width="130"></td>
						<td width="60"></td>
						<td width="80"></td>
						<td width="120"></td>
						<td width="130"></td>
						<td width="80"></td>
                        <td width="80"></td>
                        <td width="80">Total</td>
                        <td width="80" id="total_order_quantity"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80" id="total_cutting"></td>
						<td width="80"></td>
						<td width="80" id="total_print_issue"></td>
						<td width="80" id="total_print_receive"></td>
						<td width="80" id="total_emb_issue"></td>
						<td width="80" id="total_emb_receive"></td>
						<td width="80" id="total_sp_issue"></td>
						<td width="80" id="total_sp_receive"></td>
						<td width="80" id="total_sewing_input"></td>
						<td width="80" id="total_sewing_out"></td>
						 <td width="80" id="total_subcon_sewing_input"></td>
						<td width="80" id="total_subcon_sewing_out"></td>
						 <td width="80" id="total_sewing_input_all_qnty"></td>
						<td width="80" id="total_sewing_output_all_qnty"></td>
						<td width="80" id="total_wash_issue"></td>
						<td width="80" id="total_wash_receive"></td>
						<td width="80" id="total_iron_qnty"></td>
						<td width="80" id="total_re_iron_qnty"></td>
						<td width="80" id="total_finish_qnty"></td>
						 <td width="80"></td>
						<td width="80" align="right" id="total_rej_value_td"></td>
						<td width="80" id="total_out"></td>
						<td width="80" id="total_shortage"></td>
						<td width="85"></td>
						<td></td>
					 </tr>
				</table>
			</div>
		 </div> 
        <?
	}
	else if($type==2)
	{
		$str_cond_product="";
		if($txt_order_no!="")
		{
			$po_id=return_field_value("id as po_id","wo_po_break_down","po_number='$txt_order_no' and status_active=1 and is_deleted=0","po_id");
			if($po_id!="") $str_cond_product =" and c.po_break_down_id=$po_id";
		}
		
		if($txt_datefrom!="" && $txt_dateto!="") $str_cond_product.=" and c.country_ship_date between  '$txt_datefrom' and '$txt_dateto'";
		if($db_type==0)
		{
			$prod_sql="SELECT c.po_break_down_id, c.item_number_id,e.color_number_id,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN d.production_qnty ELSE 0 END),0) AS cutting_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' THEN d.production_qnty ELSE 0 END),0) AS printing_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS print,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS emb,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS wash,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS special,
				IFNULL(sum(CASE WHEN c.production_type ='3' THEN d.production_qnty ELSE 0 END),0) AS printreceived_qnty, 
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS printr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS embr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS washr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS specialr,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_out,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_out,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN d.production_qnty ELSE 0 END),0) AS iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN d.production_qnty ELSE 0 END),0) AS finish_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN d.reject_qty ELSE 0 END),0) AS cutting_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN d.reject_qty ELSE 0 END),0) AS finish_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='5' THEN d.reject_qty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c, pro_garments_production_dtls d,  wo_po_color_size_breakdown e
			where  
				c.id=d.mst_id and d.color_size_break_down_id=e.id and c.status_active=1 and c.is_deleted=0 $str_cond_product
			group by c.po_break_down_id, c.item_number_id,e.color_number_id";
		}
		else
		{
			$prod_sql= "SELECT c.po_break_down_id, c.item_number_id,e.color_number_id,
				NVL(sum(CASE WHEN c.production_type ='1' THEN d.production_qnty ELSE 0 END),0) AS cutting_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' THEN d.production_qnty ELSE 0 END),0) AS printing_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS print,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS emb,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS wash,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS special,
				NVL(sum(CASE WHEN c.production_type ='3' THEN d.production_qnty ELSE 0 END),0) AS printreceived_qnty, 
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN d.production_qnty ELSE 0 END),0) AS printr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN d.production_qnty ELSE 0 END),0) AS embr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN d.production_qnty ELSE 0 END),0) AS washr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN d.production_qnty ELSE 0 END),0) AS specialr,
				
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingin_qnty_out,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN d.production_qnty ELSE 0 END),0) AS sewingout_qnty_out,
				
				NVL(sum(CASE WHEN c.production_type ='7' THEN d.production_qnty ELSE 0 END),0) AS iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN d.production_qnty ELSE 0 END),0) AS finish_qnty,
				NVL(sum(CASE WHEN c.production_type ='1' THEN d.reject_qty ELSE 0 END),0) AS cutting_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN d.reject_qty ELSE 0 END),0) AS finish_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='5' THEN d.reject_qty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c, pro_garments_production_dtls d,  wo_po_color_size_breakdown e
			where  
				c.id=d.mst_id and d.color_size_break_down_id=e.id and c.status_active=1 and c.is_deleted=0 $str_cond_product
			group by c.po_break_down_id, c.item_number_id,e.color_number_id";
		}
		//echo $prod_sql;die;
			
		$gmts_prod_arr=array();
		$res_gmtsData=sql_select($prod_sql);
		foreach($res_gmtsData as $gmtsRow)
		{
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['cutting_qnty']=$gmtsRow[csf('cutting_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['printing_qnty']=$gmtsRow[csf('printing_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['print']=$gmtsRow[csf('print')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['emb']=$gmtsRow[csf('emb')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['wash']=$gmtsRow[csf('wash')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['special']=$gmtsRow[csf('special')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['printreceived_qnty']=$gmtsRow[csf('printreceived_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['printr']=$gmtsRow[csf('printr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['embr']=$gmtsRow[csf('embr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['washr']=$gmtsRow[csf('washr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['specialr']=$gmtsRow[csf('specialr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingin_qnty_in']=$gmtsRow[csf('sewingin_qnty_in')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_in']=$gmtsRow[csf('sewingout_qnty_in')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingin_qnty_out']=$gmtsRow[csf('sewingin_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_out']=$gmtsRow[csf('sewingout_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty_out']=$gmtsRow[csf('sewingout_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_qnty']=$gmtsRow[csf('sewingout_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['iron_qnty']=$gmtsRow[csf('iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['re_iron_qnty']=$gmtsRow[csf('re_iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['finish_qnty']=$gmtsRow[csf('finish_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['cutting_rej_qnty']=$gmtsRow[csf('cutting_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['sewingout_rej_qnty']=$gmtsRow[csf('sewingout_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][$gmtsRow[csf('color_number_id')]]['finish_rej_qnty']=$gmtsRow[csf('finish_rej_qnty')];
			
		}
		
		
		
		
		$str_cond="";
		if($cbo_company_name!=0) $str_cond=" and a.company_name=$cbo_company_name";
		if($cbo_buyer_name!=0) $str_cond.=" and a.buyer_name=$cbo_buyer_name";
		if($cbo_location!=0) $str_cond.=" and a.location_name=$cbo_location";
		if($cbo_job_year!=0)
		{
			if($db_type==0) $str_cond.=" and year(a.insert_date)='$cbo_job_year'";
			if($db_type==2) $str_cond.=" and to_char(a.insert_date,'YYYY')='$cbo_job_year'";
			if($txt_order_no!="") $str_cond.=" and b.po_number='$txt_order_no'";
		}
		else
		{
			if($txt_order_no!="") $str_cond.=" and b.po_number like '$txt_order_no'";
		}
		if($txt_datefrom!="" && $txt_dateto!="") $str_cond.=" and c.country_ship_date between  '$txt_datefrom' and '$txt_dateto'";
		
		
		$ex_factory_arr=array();
		$ex_factory_data=sql_select("select a.po_break_down_id, a.item_number_id, c.color_number_id, MAX(a.ex_factory_date) AS ex_factory_date,sum(b.production_qnty) AS ex_factory_qnty from pro_ex_factory_mst a, pro_ex_factory_dtls b, wo_po_color_size_breakdown c where a.id=b.mst_id and b.color_size_break_down_id=c.id and a.status_active=1 and a.is_deleted=0 group by a.po_break_down_id, a.item_number_id, c.color_number_id");
		foreach($ex_factory_data as $exRow)
		{
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]][$exRow[csf('color_number_id')]]['date']=$exRow[csf('ex_factory_date')];
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]][$exRow[csf('color_number_id')]]['qty']=$exRow[csf('ex_factory_qnty')];
		}
		
		
		
		$order_sql="select a.id job_id, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, b.id as po_id, b.po_number, b.excess_cut, c.item_number_id as item_number_id, c.country_ship_date, c.color_number_id, sum(c.order_quantity) as order_quantity, sum(c.order_total) as order_total ,max(c.shiping_status) as shiping_status
		from wo_po_details_master a,wo_po_break_down b, wo_po_color_size_breakdown c 
		where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.shiping_status<>3 $str_cond
		group by a.id,a.job_no_prefix_num,a.company_name,a.buyer_name,a.style_ref_no,b.id,b.po_number, b.excess_cut, c.item_number_id, c.country_ship_date, c.color_number_id
		order by c.country_ship_date, c.item_number_id,c.color_number_id";
		//echo $order_sql;
		
		ob_start();
		
		
		$result=sql_select($order_sql);
		$i=0; $k=0; $date=date("Y-m-d"); 
		$days_in_hand="";
		foreach($result as $orderRes)
		{ 
		
		   $i++;
		   if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
		   
			$k++;
			
			$ex_factory_date=$ex_factory_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['date'];
			$ex_factory_qnty=$ex_factory_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['qty'];
			
			$po_quantity_in_pcs=$orderRes[csf("order_quantity")];
			$color=""; $days_remian="";
			$days_remian=datediff("d",$date,$orderRes[csf("country_ship_date")]); 
			$days_in_hand=datediff("d",$date,$orderRes[csf("country_ship_date")]); 
			if($orderRes[csf("country_ship_date")] > $date) 
			{
				$color="";
			}
			else if($orderRes[csf("country_ship_date")] < $date) 
			{
				$color="red";
			}														
			else if($orderRes[csf("country_ship_date")] >= $date && $days_remian<=5 ) 
			{
				$color="orange";
			}
			//end if condition
			//if($days_in_hand<0) $days_in_hand=abs($days_in_hand)." Days Pass";
			//print_r($gmts_prod_arr[$orderRes[csf("id")]]);
			
			
			
			$cutting_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['cutting_qnty'];
			$embl_recv_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['printreceived_qnty'];
			$sewingin_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['sewingin_qnty_in'];
			$sewingout_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['sewingout_qnty_in'];
			$sewingin_subcon=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['sewingin_qnty_out'];
			$sewingout_subcon=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['sewingout_qnty_out'];
			$iron_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['iron_qnty'];
			$re_iron_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['re_iron_qnty'];
			$finish_qnty=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['finish_qnty'];
			$print_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['print'];
			$embl_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['emb'];
			$wash_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['wash'];
			$spwork_issue=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['special'];
			$print_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['printr'];
			$emb_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['embr'];
			$wash_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['washr'];
			$spcial_rec=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['specialr'];
			$cutting_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['cutting_rej_qnty'];
			$sewing_out_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['sewingout_rej_qnty'];
			$finish_reject=$gmts_prod_arr[$orderRes[csf("po_id")]][$orderRes[csf("item_number_id")]][$orderRes[csf("color_number_id")]]['finish_rej_qnty'];

			
			$buyer_array[$orderRes[csf("buyer_name")]]['print']+=$print_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['emb']+=$embl_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['wash']+=$wash_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['spwork']+=$spwork_issue;
			$buyer_array[$orderRes[csf("buyer_name")]]['print_rec']+=$print_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['emb_rec']+=$emb_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['wash_rec']+=$wash_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['spwork_rec']+=$spcial_rec;
			$buyer_array[$orderRes[csf("buyer_name")]]['poQty']+=$po_quantity_in_pcs;
			$buyer_array[$orderRes[csf("buyer_name")]]['poVal']+=$orderRes[csf("order_total")];
			$buyer_array[$orderRes[csf("buyer_name")]]['ex']+=$ex_factory_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['cQty']+=$cutting_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['prQty']+=$embl_recv_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['sQty']+=$sewingin_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['soQty']+=$sewingout_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewing']+=$sewingin_subcon;
			$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewout']+=$sewingout_subcon;
			$buyer_array[$orderRes[csf("buyer_name")]]['iQty']+=$iron_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['reiQty']+=$re_iron_qnty;
			$buyer_array[$orderRes[csf("buyer_name")]]['fQty']+=$finish_qnty;
			$actual_exces_cut = $cutting_qnty;
			if($actual_exces_cut < $po_quantity_in_pcs) $actual_exces_cut=""; else $actual_exces_cut=number_format( (($actual_exces_cut-$po_quantity_in_pcs)/$po_quantity_in_pcs)*100,2)."%";

			$embl_iss_qty=$print_issue+$embl_issue+$wash_issue+$spwork_issue;
			$embl_receive_total="";	
			$embl_recv_qty=$print_rec+$emb_rec+$wash_rec+$spcial_rec;
			$rej_value=$cutting_reject+$sewing_out_reject+$finish_reject;
			$shortage = $po_quantity_in_pcs-$ex_factory_qnty;
			$finish_status = $finish_qnty*100/$po_quantity_in_pcs;
			
			$company_name=$orderRes[csf("company_name")];
			$po_id=$orderRes[csf("po_id")];
			$item_id=$orderRes[csf("item_number_id")];
			if(($ex_factory_date=="" || $ex_factory_date=="0000-00-00")) $ex_factory_date="&nbsp;"; else $ex_factory_date=change_date_format($ex_factory_date);
			//if($orderRes[csf("shiping_status")]==3) $days_remian=$days_remian; else $days_remian="---";
			//if(round($actual_exces_cut) > round($orderRes[csf("excess_cut")])) $excess_bgcolor="bgcolor='#FF0000'"; else $excess_bgcolor="";
			$total_rej_value+=$rej_value; 
			//$template_id=$template_id_arr[$orderRes[csf('id')]];
			$html.="<tr bgcolor='$bgcolor' onclick=change_color('tr_2nd$k','$bgcolor') id=tr_2nd$k>";
			$html.='<td width="30">'.$display_font_color.$i.$font_end.'</td>
					<td width="130"><p><a href="##" onclick="progress_comment_popup('.$orderRes[csf("po_id")].",'".$template_id."',".$tna_process_type.')">'.$display_font_color.$orderRes[csf("po_number")].$font_end.'</a></p></td>
					
					<td width="60"><p>'.$display_font_color.$buyer_short_library[$orderRes[csf("buyer_name")]].$font_end.'</p></td>
					<td width="80" align="center"><p>'.$display_font_color.$orderRes[csf("job_no_prefix_num")].$font_end.'</p></td>
					<td width="120"><p>'.$display_font_color.$orderRes[csf("style_ref_no")].$font_end.'</p></td>
					<td width="130"><p>'.$garments_item[$orderRes[csf("item_number_id")]].'</p></td>
					<td width="80" align="center" bgcolor="'.$color.'">'.change_date_format($orderRes[csf("country_ship_date")]).'&nbsp;</td>
					<td width="80" align="center" bgcolor="'.$color.'"><p>'.$color_Arr_library[$orderRes[csf("color_number_id")]].'&nbsp;</td>
					<td width="80" align="right"><a href="##" onclick="openmypage_order('.$po_id.",".$company_name.",".$item_id.",0,'OrderPopup'".')">'.$po_quantity_in_pcs.'</a></td>
					<td width="80" align="right">&nbsp;'.$days_in_hand.'</td>
					<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'exfactory','','','','0'".')">'.$ex_factory_date.'</a></td>
					<td width="80" align="center">'.$days_remian.'&nbsp;</td>
					<td width="80" align="right">&nbsp;'.number_format($orderRes[csf("excess_cut")],2)." %".'</td>
					<td width="80" align="right">&nbsp;'.$cutting_qnty.'</td>
					<td width="80" align="right" '.$excess_bgcolor.'>&nbsp;'.$actual_exces_cut.'</td>
					
					<td width="80" align="right">'.$print_issue.'</td>
					<td width="80" align="right">'.$print_rec.'</td>
					<td width="80" align="right">'.$embl_issue.'</td>
					<td width="80" align="right">'.$emb_rec.'</td>
					<td width="80" align="right">'.$spwork_issue.'</td>
					<td width="80" align="right">'.$spcial_rec.'</td>
					
					<td width="80" align="right">&nbsp;'.$sewingin_qnty.'</td>
					<td width="80" align="right">&nbsp;'.$sewingout_qnty.'</td>
					
					<td width="80" align="right">&nbsp;'.$sewingin_subcon.'</td>
					<td width="80" align="right">&nbsp;'.$sewingout_subcon.'</td>
					
				
					<td width="80" align="right">'.($sewingin_qnty+$sewingin_subcon).'</td>
					<td width="80" align="right">'.($sewingout_subcon+$sewingout_qnty).'</td>
					<td width="80" align="right">'.$wash_issue.'</td>
					<td width="80" align="right">'.$wash_rec.'</td>
					<td width="80" align="right">&nbsp;'.$iron_qnty.'</td>
					<td width="80" align="right">&nbsp;'.$re_iron_qnty.'</td>
					<td width="80" align="right">&nbsp;'.$finish_qnty.'</td>
					<td width="80" align="right">&nbsp;'.number_format($finish_status,2)." %".'</td>
					
					<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_rej('.$po_id.",".$item_id.",'reject_qty','','','$type',''".')">'.$rej_value.'</a></td>
					<td width="80" align="right">'.$ex_factory_qnty.'</td>
					<td width="80" align="right">&nbsp;'.$shortage.'</td>
					<td width="85">'.$shipment_status[$orderRes[csf("shiping_status")]].'</td>
					<td>&nbsp;<a href="##" onclick="openmypage_remark('.$po_id.",".$item_id.",0,'date_wise_production_report'".')">Veiw</a></td>
				</tr>';
		}// end main foreach  exfactory
		?>
        <div>
			<table width="1500" cellspacing="0" >
				<tr class="form_caption" style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:16px; font-weight:bold" >
						<? 
							echo "Order Wise RMG Production Status";
						
						?>    
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none; font-size:14px;">
						Company Name : <? echo $company_library[str_replace("'","",$cbo_company_name)]; ?>                                
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:12px; font-weight:bold">
						<?
							if(str_replace("'","",trim($txt_date_from))!="" && str_replace("'","",trim($txt_date_to))!="")
							{
								echo "From $fromDate To $toDate" ;
							}
						?>
					</td>
				</tr>
			</table>
			<div style="float:left; width:1930px">
				<table width="1880" cellspacing="0" border="1" class="rpt_table" rules="all" id="" >
					<thead>
						
						 <tr>
							<th rowspan="2" width="30">Sl.</th>    
							<th rowspan="2" width="80">Buyer Name</th>
							<th rowspan="2" width="80">Order Qty.(Pcs)</th>
							<th rowspan="2" width="80"> Cut Qty</th>
							<th rowspan="2" width="80">Sent to Print</th>
							<th rowspan="2" width="80">Rev Print</th>
							<th rowspan="2" width="80">Sent to Emb</th>
							<th rowspan="2"  width="80">Rev Emb</th>
							<th rowspan="2"  width="80">Sent to Sp. Works</th>
							<th rowspan="2" width="80">Rev Sp. Works</th>
							<th width="160" colspan="2">InHouse</th>
							<th width="160" colspan="2">Sub-Contact</th>
							<th rowspan="2" width="80">Total Sewing Input Qty</th>
							<th rowspan="2" width="80">Total Sewing Output Qty</th>
							<th rowspan="2" width="80">Sent to Wash</th>
							<th rowspan="2" width="80">Rev Wash</th>
							<th rowspan="2" width="80">Total Iron Qty</th>
							<th  rowspan="2" width="80">Total Finish Qty</th>
							<th rowspan="2"  width="80">Fin Goods Status %</th>
							<th rowspan="2" width="80">Ex-Fac</th>
							<th rowspan="2" >Ex-Fac%</th>
						 </tr>
						<tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
						 </tr>
					   
					</thead>
				</table>
				<div style="max-height:425px; overflow-y:scroll; width:1900px" >
					<table cellspacing="0" border="1" class="rpt_table"  width="1880" rules="all" id="" >
					<?
						$i=1; $total_po_quantity=0;$total_po_value=0; $total_cut=0; $total_print_iss=0;
						$total_print_re=0; $total_sew_input=0; $total_sew_out=0; $total_iron=0; $total_re_iron=0; $total_finish=0;$total_ex_factory=0;
						foreach($buyer_array as $buyer_id=>$value)
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							?>
							<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
								<td width="30"><? echo $i;?></td>
								<td width="80"><? echo $buyer_short_library[$buyer_id]; ?></td>
								<td width="80" align="right"><? echo number_format($value["poQty"]);?></td>
								<td width="80" align="right"><? echo number_format($value["cQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork_rec"]); ?></td>
                                <td width="80" align="right"><? echo number_format($value["sQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewout"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["sQty"]+$value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]+$value["subcon_sewout"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["iQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["fQty"]); ?></td>
								<? $finish_gd_status = ($value["fQty"]/$value["poQty"])*100; ?>
								<td width="80" align="right"><? echo number_format($finish_gd_status,2); ?></td>
								<td width="80" align="right"><? echo number_format($value["ex"]); ?></td>
								<? $ex_gd_status = ($value["ex"]/$value["poQty"])*100; ?>
								<td width="" align="right"><? echo  number_format($ex_gd_status,2); ?></td>
							</tr>	
							<?		
								$total_po_quantity+=$value["poQty"];
								$total_cut+=$value["cQty"];
								$total_sent_print+=$value["print"];
								$total_print_re+=$value["print_rec"];
								$total_emb+=$value["emb"];
								$total_emb_re+=$value["emb_rec"];
								$total_wash+=$value["wash"];
								$total_wash_re+=$value["wash_rec"];
								$total_spwork+=$value["spwork"];
								$total_spwork_re+=$value["spwork_rec"];
								$total_sew_input+=$value["sQty"];
								$total_sew_out+=$value["soQty"];
								$total_subcon_sewing+=$value["subcon_sewing"];
								$total_subcon_sewout+=$value["subcon_sewout"];
								$total_iron+=$value["iQty"];
								$total_re_iron+=$value["reiQty"];
								$total_finish+=$value["fQty"];
								$total_ex_factory+=$value["ex"];
							$i++;
						}//end foreach 1st
						
						$chart_data_qnty="Order Qty;".$total_po_quantity."\n"."Cutting;".$total_cut."\n"."Sew In;".$total_sew_input."\n"."Sew Out ;".$total_sew_out."\n"."Iron ;".$total_iron."\n"."Finish ;".$total_finish."\n"."Ex-Fact;".$total_ex_factory."\n";
					?>
					</table>
					<table border="1" class="tbl_bottom"  width="1880" rules="all" id="" >
						<tr> 
							<td width="30">&nbsp;</td> 
							<td width="80" align="right">Total</td> 
							<td width="80" id="tot_po_quantity"><? echo number_format($total_po_quantity); ?></td> 
							<td width="80" id="tot_cutting"><? echo number_format($total_cut); ?></td>
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sent_print); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_print_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_emb); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_emb_re); ?></td>
							<td width="80" id="tot_sew_out"><? echo number_format($total_spwork); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_spwork_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewing); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_subcon_sewout); ?></td>
							<td width="80" id="tot_iron"><? echo number_format($total_sew_input+$total_subcon_sewing); ?></td>
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewout+$total_sew_out); ?></td>  
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sew_input); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_sew_out); ?></td> 
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_wash); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_wash_re); ?></td> 
							<td width="80" id="tot_iron"><? echo number_format($total_iron); ?></td> 
							<td width="80" id="tot_finish"><? echo number_format($total_finish); ?></td>
							<? $total_finish_gd_status = ($total_finish/$total_po_quantity)*100; ?>
							<td width="80"><? echo number_format($total_finish_gd_status,2); ?></td >
							<td width="80"><? echo number_format($total_ex_factory); ?></td >
							<? $total_ex_status = ($total_ex_factory/$total_po_quantity)*100; ?>
							<td width=""><? echo number_format($total_ex_status,2); ?></td>
						</tr>
					 </table>
					 <input type="hidden" id="graph_data" value="<? echo substr($chart_data_qnty,0,-1); ?>"/>
				</div>
			</div>
			<div style="float:left; width:600px">   
				<table>
					<tr>
						<td height="21" width="600"><div id="chartdiv"> </div></td>
					</tr>    
				</table>
			</div> 
			<div style="clear:both"></div>
			<table width="3180" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1">
				<thead>
					<tr>
						<th rowspan="2" width="30">SL</th>    
						<th rowspan="2" width="130">Order Number</th>
						<th rowspan="2" width="60">Buyer Name</th>
						<th rowspan="2" width="80">Job Number</th>
						<th rowspan="2" width="120">Style Name</th>
						<th rowspan="2" width="130">Item Name</th>
						<th rowspan="2" width="80">Country Ship Date</th>
                        <th rowspan="2" width="80">Color Name</th>
                        <th rowspan="2" width="80">Order Qty.</th>
						<th rowspan="2" width="80">Days in Hand</th>
						<th rowspan="2" width="80">Ex-Factory Date</th>
						<th rowspan="2" width="80">Delay</th>
						<th rowspan="2" width="80">Stan. Exc. Cut %</th>
						<th rowspan="2" width="80">Total Cut Qty</th>
						<th rowspan="2" width="80">Actual Exc. Cut %</th>
						<th rowspan="2" width="80">Sent to Print</th>
						<th rowspan="2" width="80">Rev Print</th>
						<th rowspan="2" width="80">Sent to Emb</th>
						<th rowspan="2"  width="80">Rev Emb</th>
						<th rowspan="2"  width="80">Sent to Sp. Works</th>
						<th rowspan="2" width="80">Rev Sp. Works</th>
						<th width="160" colspan="2">InHouse</th>
						<th width="160" colspan="2">Out-bound Sub-Contact</th>
						<th rowspan="2" width="80">Total Sewing Input Qty</th>
						<th rowspan="2" width="80">Total Sewing Output Qty</th>
						<th rowspan="2" width="80">Sent to Wash</th>
						<th rowspan="2" width="80">Rev Wash</th>
						<th rowspan="2" width="80">Total Iron Qty</th>
						<th rowspan="2" width="80">Total Re-Iron Qty</th>
						<th rowspan="2" width="80">Total Finish Qty</th>
						<th rowspan="2" width="80">Fin Goods Status</th>
						<th rowspan="2" width="80">Reject Qty</th>
						<th rowspan="2" width="80">Total Ex-Factory</th>
						<th rowspan="2" width="80">Shortage/ Excess</th>
						<th rowspan="2" width="85">Status</th>
						<th rowspan="2" >Remarks</th>
					 </tr>
					 <tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
					</tr>
				</thead>
			</table>
			<div style="max-height:425px; overflow-y:scroll; width:3200px" id="scroll_body">
				<table border="1" class="rpt_table" width="3180" rules="all" id="table_body">
					<?  echo $html; ?>  
				</table>	
				<table border="1" class="tbl_bottom" width="3180" rules="all" id="report_table_footer_1" >
					<tr>
						<td width="30"></td>
						<td width="130"></td>
						<td width="60"></td>
						<td width="80"></td>
						<td width="120"></td>
						<td width="130"></td>
                        <td width="80"></td>
                        <td width="80">Total</td>
                        <td width="80" id="total_order_quantity"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80" id="total_cutting"></td>
						<td width="80"></td>
						<td width="80" id="total_print_issue"></td>
						<td width="80" id="total_print_receive"></td>
						<td width="80" id="total_emb_issue"></td>
						<td width="80" id="total_emb_receive"></td>
						<td width="80" id="total_sp_issue"></td>
						<td width="80" id="total_sp_receive"></td>
						<td width="80" id="total_sewing_input"></td>
						<td width="80" id="total_sewing_out"></td>
						 <td width="80" id="total_subcon_sewing_input"></td>
						<td width="80" id="total_subcon_sewing_out"></td>
						 <td width="80" id="total_sewing_input_all_qnty"></td>
						<td width="80" id="total_sewing_output_all_qnty"></td>
						<td width="80" id="total_wash_issue"></td>
						<td width="80" id="total_wash_receive"></td>
						<td width="80" id="total_iron_qnty"></td>
						<td width="80" id="total_re_iron_qnty"></td>
						<td width="80" id="total_finish_qnty"></td>
						 <td width="80"></td>
						<td width="80" align="right" id="total_rej_value_td"></td>
						<td width="80" id="total_out"></td>
						<td width="80" id="total_shortage"></td>
						<td width="85"></td>
						<td></td>
					 </tr>
				</table>
			</div>
		 </div> 
        <?
	}
	else
	{
		if($db_type==0)
		{
			$prod_sql="SELECT c.po_break_down_id, c.item_number_id,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN c.production_quantity ELSE 0 END),0) AS cutting_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' THEN c.production_quantity ELSE 0 END),0) AS printing_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN c.production_quantity ELSE 0 END),0) AS print,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN c.production_quantity ELSE 0 END),0) AS emb,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN c.production_quantity ELSE 0 END),0) AS wash,
				IFNULL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN c.production_quantity ELSE 0 END),0) AS special,
				IFNULL(sum(CASE WHEN c.production_type ='3' THEN c.production_quantity ELSE 0 END),0) AS printreceived_qnty, 
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN c.production_quantity ELSE 0 END),0) AS printr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN c.production_quantity ELSE 0 END),0) AS embr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN c.production_quantity ELSE 0 END),0) AS washr,
				IFNULL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN c.production_quantity ELSE 0 END),0) AS specialr,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN c.production_quantity ELSE 0 END),0) AS sewingin_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN c.production_quantity ELSE 0 END),0) AS sewingin_qnty_out,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN c.production_quantity ELSE 0 END),0) AS sewingout_qnty_in,
				IFNULL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN c.production_quantity ELSE 0 END),0) AS sewingout_qnty_out,
				
				
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN c.production_quantity ELSE 0 END),0) AS iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN c.production_quantity ELSE 0 END),0) AS finish_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='1' THEN c.reject_qnty ELSE 0 END),0) AS cutting_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='8' THEN c.reject_qnty ELSE 0 END),0) AS finish_rej_qnty,
				IFNULL(sum(CASE WHEN c.production_type ='5' THEN c.reject_qnty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c
			where  
				c.status_active=1 and c.is_deleted=0 group by c.po_break_down_id, c.item_number_id";
		}
		else
		{
			$prod_sql= "SELECT c.po_break_down_id, c.item_number_id,
				NVL(sum(CASE WHEN c.production_type ='1' THEN c.production_quantity ELSE 0 END),0) AS cutting_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' THEN c.production_quantity ELSE 0 END),0) AS printing_qnty,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=1 THEN c.production_quantity ELSE 0 END),0) AS print,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=2 THEN c.production_quantity ELSE 0 END),0) AS emb,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=3 THEN c.production_quantity ELSE 0 END),0) AS wash,
				NVL(sum(CASE WHEN c.production_type ='2' and embel_name=4 THEN c.production_quantity ELSE 0 END),0) AS special,
				NVL(sum(CASE WHEN c.production_type ='3' THEN c.production_quantity ELSE 0 END),0) AS printreceived_qnty, 
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=1 THEN c.production_quantity ELSE 0 END),0) AS printr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=2 THEN c.production_quantity ELSE 0 END),0) AS embr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=3 THEN c.production_quantity ELSE 0 END),0) AS washr,
				NVL(sum(CASE WHEN c.production_type ='3' and embel_name=4 THEN c.production_quantity ELSE 0 END),0) AS specialr,
				
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source=1 THEN c.production_quantity ELSE 0 END),0) AS sewingin_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='4' and c.production_source<>1 THEN c.production_quantity ELSE 0 END),0) AS sewingin_qnty_out,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source=1 THEN c.production_quantity ELSE 0 END),0) AS sewingout_qnty_in,
				NVL(sum(CASE WHEN c.production_type ='5' and c.production_source<>1 THEN c.production_quantity ELSE 0 END),0) AS sewingout_qnty_out,
				
				NVL(sum(CASE WHEN c.production_type ='7' THEN c.production_quantity ELSE 0 END),0) AS iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='7' THEN c.re_production_qty ELSE 0 END),0) AS re_iron_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN c.production_quantity ELSE 0 END),0) AS finish_qnty,
				NVL(sum(CASE WHEN c.production_type ='1' THEN c.reject_qnty ELSE 0 END),0) AS cutting_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='8' THEN c.reject_qnty ELSE 0 END),0) AS finish_rej_qnty,
				NVL(sum(CASE WHEN c.production_type ='5' THEN c.reject_qnty ELSE 0 END),0) AS sewingout_rej_qnty
			from 
				pro_garments_production_mst c
			where  
				c.status_active=1 and c.is_deleted=0 group by c.po_break_down_id, c.item_number_id";
		}
			//echo $prod_sql;die;
			
		$gmts_prod_arr=array();
		$res_gmtsData=sql_select($prod_sql);
		foreach($res_gmtsData as $gmtsRow)
		{
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][1]['cQty']=$gmtsRow[csf('cutting_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][2]['pQty']=$gmtsRow[csf('printing_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][2]['print']=$gmtsRow[csf('print')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][2]['emb']=$gmtsRow[csf('emb')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][2]['wash']=$gmtsRow[csf('wash')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][2]['special']=$gmtsRow[csf('special')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][3]['prQty']=$gmtsRow[csf('printreceived_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][3]['print']=$gmtsRow[csf('printr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][3]['emb']=$gmtsRow[csf('embr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][3]['wash']=$gmtsRow[csf('washr')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][3]['special']=$gmtsRow[csf('specialr')];
			
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][4]['sQty']=$gmtsRow[csf('sewingin_qnty_in')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][5]['soQty']=$gmtsRow[csf('sewingout_qnty_in')];
			
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][4]['subcon_sewingin']=$gmtsRow[csf('sewingin_qnty_out')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][5]['subcon_sewingout']=$gmtsRow[csf('sewingout_qnty_out')];
			
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][5]['all_sewingout']=$gmtsRow[csf('sewingout_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][7]['iQty']=$gmtsRow[csf('iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][7]['riQty']=$gmtsRow[csf('re_iron_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][8]['fQty']=$gmtsRow[csf('finish_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][1]['crQty']=$gmtsRow[csf('cutting_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][5]['sorQty']=$gmtsRow[csf('sewingout_rej_qnty')];
			$gmts_prod_arr[$gmtsRow[csf('po_break_down_id')]][$gmtsRow[csf('item_number_id')]][8]['frQty']=$gmtsRow[csf('finish_rej_qnty')];
		}
		ob_start();
		
		
		
		$ex_factory_arr=array();
		$ex_factory_data=sql_select("select po_break_down_id, item_number_id, MAX(ex_factory_date) AS ex_factory_date,sum(ex_factory_qnty) AS ex_factory_qnty from pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id, item_number_id");
		foreach($ex_factory_data as $exRow)
		{
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]]['date']=$exRow[csf('ex_factory_date')];
			$ex_factory_arr[$exRow[csf('po_break_down_id')]][$exRow[csf('item_number_id')]]['qty']=$exRow[csf('ex_factory_qnty')];
		}
	
		$garments_nature=str_replace("'","",$cbo_garments_nature);
		if($garments_nature==1)$garments_nature="";
	
		if(str_replace("'","",$cbo_company_name)==0) $company_name=""; else $company_name=" and b.company_name=$cbo_company_name";
		
		if(str_replace("'","",$cbo_buyer_name)==0)
		{
			if ($_SESSION['logic_erp']["data_level_secured"]==1)
			{
				if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_name=" and b.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_name="";
			}
			else
			{
				$buyer_name="";
			}
		}
		else
		{
			$buyer_name=" and b.buyer_name=$cbo_buyer_name";
		}
		
		//if(str_replace("'","",$cbo_buyer_name)==0) $buyer_name="";else $buyer_name=" and b.buyer_name=$cbo_buyer_name";
		
		if(str_replace("'","",$cbo_location)==0) $location=""; else $location=" and c.location=$cbo_location";
		if(str_replace("'","",$cbo_floor)==0) $floor=""; else $floor=" and c.floor_id=$cbo_floor";
		
		if(str_replace("'","",trim($txt_order_no))!="") $search_string="%".str_replace("'","",trim($txt_order_no))."%"; else $search_string="%%";
		
		if(str_replace("'","",trim($txt_date_from))=="" || str_replace("'","",trim($txt_date_to))=="") $txt_date="";
		else $txt_date=" and a.pub_shipment_date between '$txt_date_from' and '$txt_date_to'";
		$fromDate = change_date_format( str_replace("'","",trim($txt_date_from)) );
		$toDate = change_date_format( str_replace("'","",trim($txt_date_to)) );
		//print_r($ex_factory_arr[107]);die;
		$template_id_arr=return_library_array("select po_number_id, template_id from tna_process_mst group by po_number_id, template_id","po_number_id","template_id");
		
		$buyer_array=array(); 
		$order_sql="select a.id, b.job_no_prefix_num, a.po_number, a.po_quantity, a.unit_price, a.po_total_price, a.job_no_mst, a.pub_shipment_date as shipment_date, a.shiping_status, a.excess_cut, a.plan_cut, b.company_name, b.buyer_name, b.set_break_down, b.style_ref_no from wo_po_details_master b,wo_po_break_down a where a.job_no_mst=b.job_no and a.status_active=1 and a.is_deleted=0 and a.po_number like '$search_string' and b.status_active=1 and b.is_deleted=0 $txt_date $company_name $buyer_name $garmentsNature order by a.pub_shipment_date, a.id";
		
		//echo $order_sql;
		$result=sql_select($order_sql);
		$i=0; $k=0; $date=date("Y-m-d"); 
		$days_in_hand="";
		foreach($result as $orderRes)
		{ 
		
		   $i++;
		   if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
		   $setArr = explode("__",$orderRes[csf("set_break_down")] );
		   $countArr = count($setArr); 
		
		   if($countArr==0) $countArr=1; 
		   for($j=0;$j<$countArr;$j++)
		   {
			   $setItemArr = explode("_",$setArr[$j]);
			   $item_id=$setItemArr[0];
			   $set_qnty=$setItemArr[1];
			   if($item_id>0)
			   {
				   	$k++;
				   	$po_quantity_in_pcs = $orderRes[csf("po_quantity")]*$set_qnty;
					$unit_price=$orderRes[csf("unit_price")]/$set_qnty;
				   	$ex_factory_date=$ex_factory_arr[$orderRes[csf("id")]][$item_id]['date'];
					$ex_factory_qnty=$ex_factory_arr[$orderRes[csf("id")]][$item_id]['qty'];
					$color=""; $days_remian="";
					if($orderRes[csf("shiping_status")]==1 || $orderRes[csf("shiping_status")]==2)
					{
						$days_remian=datediff("d",$date,$orderRes[csf("shipment_date")]); 
						$days_in_hand=datediff("d",$date,$orderRes[csf("shipment_date")]); 
						if($orderRes[csf("shipment_date")] > $date) 
						{
							$color="";
						}
						else if($orderRes[csf("shipment_date")] < $date) 
						{
							$color="red";
						}														
						else if($orderRes[csf("shipment_date")] >= $date && $days_remian<=5 ) 
						{
							$color="orange";
						}
					} 
					else if($orderRes[csf("shiping_status")]==3)
					{
						$days_remian=datediff("d",$ex_factory_date,$orderRes[csf("shipment_date")]);
						if($orderRes[csf("shipment_date")] >= $ex_factory_date) 
						{ 
							$color="green";
						}
						else if($orderRes[csf("shipment_date")] < $ex_factory_date) 
						{ 
							$color="#2A9FFF";
						}
						$days_in_hand="";
						
					}//end if condition
					//if($days_in_hand<0) $days_in_hand=abs($days_in_hand)." Days Pass";
					//print_r($gmts_prod_arr[$orderRes[csf("id")]]);
					$cutting_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][1]['cQty'];
					$embl_recv_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['prQty'];
					$sewingin_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][4]['sQty'];
					$sewingout_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][5]['soQty'];
					$sewingin_subcon=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][4]['subcon_sewingin'];
					$sewingout_subcon=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][5]['subcon_sewingout'];
					$iron_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][7]['iQty'];
					$re_iron_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][7]['riQty'];
					$finish_qnty=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][8]['fQty'];
					$print_issue=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['print'];
					$embl_issue=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['emb'];
					$wash_issue=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['wash'];
					$spwork_issue=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['special'];
					$print_rec=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['print'];
					$emb_rec=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['emb'];
					$wash_rec=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['wash'];
					$spcial_rec=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['special'];
					$buyer_array[$orderRes[csf("buyer_name")]]['print']+=$print_issue;
					$buyer_array[$orderRes[csf("buyer_name")]]['emb']+=$embl_issue;
					$buyer_array[$orderRes[csf("buyer_name")]]['wash']+=$wash_issue;
					$buyer_array[$orderRes[csf("buyer_name")]]['spwork']+=$spwork_issue;
					$buyer_array[$orderRes[csf("buyer_name")]]['print_rec']+=$print_rec;
					$buyer_array[$orderRes[csf("buyer_name")]]['emb_rec']+=$emb_rec;
					$buyer_array[$orderRes[csf("buyer_name")]]['wash_rec']+=$wash_rec;
					$buyer_array[$orderRes[csf("buyer_name")]]['spwork_rec']+=$spcial_rec;
					$buyer_array[$orderRes[csf("buyer_name")]]['poQty']+=$po_quantity_in_pcs;
					$buyer_array[$orderRes[csf("buyer_name")]]['poVal']+=$po_quantity_in_pcs*$unit_price;
					$buyer_array[$orderRes[csf("buyer_name")]]['ex']+=$ex_factory_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['cQty']+=$cutting_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['prQty']+=$embl_recv_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['sQty']+=$sewingin_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['soQty']+=$sewingout_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewing']+=$sewingin_subcon;
					$buyer_array[$orderRes[csf("buyer_name")]]['subcon_sewout']+=$sewingout_subcon;
					$buyer_array[$orderRes[csf("buyer_name")]]['iQty']+=$iron_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['reiQty']+=$re_iron_qnty;
					$buyer_array[$orderRes[csf("buyer_name")]]['fQty']+=$finish_qnty;
					$actual_exces_cut = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][1]['cQty'];
					if($actual_exces_cut < $po_quantity_in_pcs) $actual_exces_cut=""; else $actual_exces_cut=number_format( (($actual_exces_cut-$po_quantity_in_pcs)/$po_quantity_in_pcs)*100,2)."%";

					$issue_print = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['print'];
					$issue_emb = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['emb'];
					$issue_wash = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['wash'];
					$issue_special = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][2]['special'];
					$embl_iss_qty=$issue_print+$issue_emb+$issue_wash+$issue_special;
					$rcv_print = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['print'];
					$rcv_emb = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['emb'];
					$rcv_wash = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['wash'];
					$rcv_special = $gmts_prod_arr[$orderRes[csf("id")]][$item_id][3]['special'];
					$embl_receive_total="";	
					$embl_recv_qty=$rcv_print+$rcv_emb+$rcv_wash+$rcv_special;
					//$rej_value=$proRes[csf("finish_rej_qnty")]+$proRes[csf("sewingout_rej_qnty")];	
					$rej_value=$gmts_prod_arr[$orderRes[csf("id")]][$item_id][1]['crQty']+$gmts_prod_arr[$orderRes[csf("id")]][$item_id][5]['sorQty']+$gmts_prod_arr[$orderRes[csf("id")]][$item_id][8]['frQty'];
					$shortage = $po_quantity_in_pcs-$ex_factory_qnty;
					$finish_status = $finish_qnty*100/$po_quantity_in_pcs;
					if($j==0) 
					{
						$display_font_color="";
						$font_end="";
					}
					else 
					{
						$display_font_color="&nbsp;<font style='display:none'>";
						$font_end="</font>";
					}
					
					$company_name=$orderRes[csf("company_name")];
					$po_id=$orderRes[csf("id")];
					if(($ex_factory_date=="" || $ex_factory_date=="0000-00-00")) $ex_factory_date="&nbsp;"; else $ex_factory_date=change_date_format($ex_factory_date);
					if($orderRes[csf("shiping_status")]==3) $days_remian=$days_remian; else $days_remian="---";
					if(round($actual_exces_cut) > round($orderRes[csf("excess_cut")])) $excess_bgcolor="bgcolor='#FF0000'"; else $excess_bgcolor="";
					$total_rej_value+=$rej_value; 
					$template_id=$template_id_arr[$orderRes[csf('id')]];
				   	$html.="<tr bgcolor='$bgcolor' onclick=change_color('tr_2nd$k','$bgcolor') id=tr_2nd$k>";
					$html.='<td width="30">'.$display_font_color.$i.$font_end.'</td>
					
								<td width="130"><p><a href="##" onclick="progress_comment_popup('.$orderRes[csf("id")].",'".$template_id."',".$tna_process_type.')">'.$display_font_color.$orderRes[csf("po_number")].$font_end.'</a></p></td>
								
								<td width="60"><p>'.$display_font_color.$buyer_short_library[$orderRes[csf("buyer_name")]].$font_end.'</p></td>
								<td width="80" align="center"><p>'.$display_font_color.$orderRes[csf("job_no_prefix_num")].$font_end.'</p></td>
								<td width="120"><p>'.$display_font_color.$orderRes[csf("style_ref_no")].$font_end.'</p></td>
								<td width="130"><p>'.$garments_item[$item_id].'</p></td>
								<td width="80" align="right"><a href="##" onclick="openmypage_order('.$po_id.",".$company_name.",".$item_id.",0,'OrderPopup'".')">'.$po_quantity_in_pcs.'</a></td>
								<td width="80" align="center" bgcolor="'.$color.'">'.change_date_format($orderRes[csf("shipment_date")]).'&nbsp;</td>
								<td width="80" align="right">&nbsp;'.$days_in_hand.'</td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'exfactory','','','','0'".')">'.$ex_factory_date.'</a></td>
								<td width="80" align="center">'.$days_remian.'&nbsp;</td>
								<td width="80" align="right">&nbsp;'.number_format($orderRes[csf("excess_cut")],2)." %".'</td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'1','','','$type',''".')">'.$cutting_qnty.'</a></td>
								<td width="80" align="right" '.$excess_bgcolor.'>&nbsp;'.$actual_exces_cut.'</td>
								
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'2','1','','$type',''".')">'.$issue_print.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'3','1','','$type',''".')">'.$rcv_print.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'2','2','','$type',''".')">'.$issue_emb.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'3','2','','$type',''".')">'.$rcv_emb.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'2','3','','$type',''".')">'.$issue_wash.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'3','3','','$type',''".')">'.$rcv_wash.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'2','4','','$type',''".')">'.$issue_special.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'3','4','','$type',''".')">'.$rcv_special.'</a></td>
								
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'4','','','$type',''".')">'.$sewingin_qnty.'</a></td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'5','','','$type',''".')">'.$sewingout_qnty.'</a></td>
								
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'4','','','$type',''".')">'.$sewingin_subcon.'</a></td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'5','','','$type',''".')">'.$sewingout_subcon.'</a></td>
								
							
								<td width="80" align="center"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'4','','','$type',''".')">'.($sewingin_qnty+$sewingin_subcon).'</a></td>
								<td width="80" align="center">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'5','','','$type',''".')">'.($sewingout_subcon+$sewingout_qnty).'</a></td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'7','','','$type',''".')">'.$iron_qnty.'</a></td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'9','','','$type',''".')">'.$re_iron_qnty.'</a></td>
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage('.$po_id.",".$item_id.",'8','','','$type',''".')">'.$finish_qnty.'</a></td>
								<td width="80" align="right">&nbsp;'.number_format($finish_status,2)." %".'</td>
								
								<td width="80" align="right">&nbsp;<a href="##" onclick="openmypage_rej('.$po_id.",".$item_id.",'reject_qty','','','$type',''".')">'.$rej_value.'</a></td>
								<td width="80" align="right"><a href="##" onclick="openmypage('.$po_id.",".$item_id.",'exfactory','','','','0'".')">'.$ex_factory_qnty.'</a></td>
								<td width="80" align="right">&nbsp;'.$shortage.'</td>
								<td width="85">'.$shipment_status[$orderRes[csf("shiping_status")]].'</td>
								<td>&nbsp;<a href="##" onclick="openmypage_remark('.$po_id.",".$item_id.",0,'date_wise_production_report'".')">Veiw</a></td>
							</tr>';
				}
			} //end for loop
		}// end main foreach  exfactory
		?>
		<div>
			<table width="1500" cellspacing="0" >
				<tr class="form_caption" style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:16px; font-weight:bold" >
						<? 
							echo "Order Wise RMG Production Status";
						
						?>    
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none; font-size:14px;">
						Company Name : <? echo $company_library[str_replace("'","",$cbo_company_name)]; ?>                                
					</td>
				</tr>
				<tr style="border:none;">
					<td colspan="20" align="center" style="border:none;font-size:12px; font-weight:bold">
						<?
							if(str_replace("'","",trim($txt_date_from))!="" && str_replace("'","",trim($txt_date_to))!="")
							{
								echo "From $fromDate To $toDate" ;
							}
						?>
					</td>
				</tr>
			</table>
			<div style="float:left; width:1930px">
				<table width="1880" cellspacing="0" border="1" class="rpt_table" rules="all" id="" >
					<thead>
						
						 <tr>
							<th rowspan="2" width="30">Sl.</th>    
							<th rowspan="2" width="80">Buyer Name</th>
							<th rowspan="2" width="80">Order Qty.(Pcs)</th>
							<th rowspan="2" width="80"> Cut Qty</th>
							<th rowspan="2" width="80">Sent to Print</th>
							<th rowspan="2" width="80">Rev Print</th>
							<th rowspan="2" width="80">Sent to Emb</th>
							<th rowspan="2"  width="80">Rev Emb</th>
							<th rowspan="2" width="80">Sent to Wash</th>
							<th rowspan="2" width="80">Rev Wash</th>
							<th rowspan="2"  width="80">Sent to Sp. Works</th>
							<th rowspan="2" width="80">Rev Sp. Works</th>
							<th width="160" colspan="2">InHouse</th>
							<th width="160" colspan="2">Sub-Contact</th>
							 <th rowspan="2" width="80">Total Sewing Input Qty</th>
							<th rowspan="2" width="80">Total Sewing Output Qty</th>
							<th rowspan="2" width="80">Total Iron Qty</th>
						
							<th  rowspan="2" width="80">Total Finish Qty</th>
							<th rowspan="2"  width="80">Fin Goods Status %</th>
							<th rowspan="2" width="80">Ex-Fac</th>
							<th rowspan="2" >Ex-Fac%</th>
						 </tr>
					   
						<tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
						 </tr>
					   
					</thead>
				</table>
				<div style="max-height:425px; overflow-y:scroll; width:1900px" >
					<table cellspacing="0" border="1" class="rpt_table"  width="1880" rules="all" id="" >
					<?
						$i=1; $total_po_quantity=0;$total_po_value=0; $total_cut=0; $total_print_iss=0;
						$total_print_re=0; $total_sew_input=0; $total_sew_out=0; $total_iron=0; $total_re_iron=0; $total_finish=0;$total_ex_factory=0;
						foreach($buyer_array as $buyer_id=>$value)
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							?>
							<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
								<td width="30"><? echo $i;?></td>
								<td width="80"><? echo $buyer_short_library[$buyer_id]; ?></td>
								<td width="80" align="right"><? echo number_format($value["poQty"]);?></td>
								<td width="80" align="right"><? echo number_format($value["cQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["print_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["emb_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["wash_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["spwork_rec"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["sQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["subcon_sewout"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["sQty"]+$value["subcon_sewing"]); ?></td>
								<td width="80" align="right"><? echo number_format($value["soQty"]+$value["subcon_sewout"]); ?></td>
							   
								<td width="80" align="right"><? echo number_format($value["iQty"]); ?></td>
							   
								<td width="80" align="right"><? echo number_format($value["fQty"]); ?></td>
								<? $finish_gd_status = ($value["fQty"]/$value["poQty"])*100; ?>
								<td width="80" align="right"><? echo number_format($finish_gd_status,2); ?></td>
								<td width="80" align="right"><? echo number_format($value["ex"]); ?></td>
								<? $ex_gd_status = ($value["ex"]/$value["poQty"])*100; ?>
								<td width="" align="right"><? echo  number_format($ex_gd_status,2); ?></td>
							</tr>	
							<?		
								$total_po_quantity+=$value["poQty"];
								$total_cut+=$value["cQty"];
								$total_sent_print+=$value["print"];
								$total_print_re+=$value["print_rec"];
								$total_emb+=$value["emb"];
								$total_emb_re+=$value["emb_rec"];
								$total_wash+=$value["wash"];
								$total_wash_re+=$value["wash_rec"];
								$total_spwork+=$value["spwork"];
								$total_spwork_re+=$value["spwork_rec"];
								$total_sew_input+=$value["sQty"];
								$total_sew_out+=$value["soQty"];
								$total_subcon_sewing+=$value["subcon_sewing"];
								$total_subcon_sewout+=$value["subcon_sewout"];
								$total_iron+=$value["iQty"];
								$total_re_iron+=$value["reiQty"];
								$total_finish+=$value["fQty"];
								$total_ex_factory+=$value["ex"];
							$i++;
						}//end foreach 1st
						
						$chart_data_qnty="Order Qty;".$total_po_quantity."\n"."Cutting;".$total_cut."\n"."Sew In;".$total_sew_input."\n"."Sew Out ;".$total_sew_out."\n"."Iron ;".$total_iron."\n"."Finish ;".$total_finish."\n"."Ex-Fact;".$total_ex_factory."\n";
					?>
					</table>
					<table border="1" class="tbl_bottom"  width="1880" rules="all" id="" >
						<tr> 
							<td width="30">&nbsp;</td> 
							<td width="80" align="right">Total</td> 
							<td width="80" id="tot_po_quantity"><? echo number_format($total_po_quantity); ?></td> 
							<td width="80" id="tot_cutting"><? echo number_format($total_cut); ?></td>
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sent_print); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_print_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_emb); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_emb_re); ?></td>  
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_wash); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_wash_re); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_spwork); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_spwork_re); ?></td>  
							<td width="80" id="tot_emb_rcv"><? echo number_format($total_sew_input); ?></td> 
							<td width="80" id="tot_sew_in"><? echo number_format($total_sew_out); ?></td> 
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewing); ?></td>   
							<td width="80" id="tot_iron"><? echo number_format($total_subcon_sewout); ?></td>
							<td width="80" id="tot_iron"><? echo number_format($total_sew_input+$total_subcon_sewing); ?></td>
							<td width="80" id="tot_sew_out"><? echo number_format($total_subcon_sewout+$total_sew_out); ?></td>  
							<td width="80" id="tot_iron"><? echo number_format($total_iron); ?></td> 
						 
							<td width="80" id="tot_finish"><? echo number_format($total_finish); ?></td>
							<? $total_finish_gd_status = ($total_finish/$total_po_quantity)*100; ?>
							<td width="80"><? echo number_format($total_finish_gd_status,2); ?></td >
							<td width="80"><? echo number_format($total_ex_factory); ?></td >
							<? $total_ex_status = ($total_ex_factory/$total_po_quantity)*100; ?>
							<td width=""><? echo number_format($total_ex_status,2); ?></td>
						</tr>
					 </table>
					 <input type="hidden" id="graph_data" value="<? echo substr($chart_data_qnty,0,-1); ?>"/>
				</div>
			</div>
			<div style="float:left; width:600px">   
				<table>
					<tr>
						<td height="21" width="600"><div id="chartdiv"> </div></td>
					</tr>    
				</table>
			</div> 
			<div style="clear:both"></div>
			<table width="3100" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1">
				<thead>
					<tr>
						<th rowspan="2" width="30">SL</th>    
						<th rowspan="2" width="130">Order Number</th>
						<th rowspan="2" width="60">Buyer Name</th>
						<th rowspan="2" width="80">Job Number</th>
						<th rowspan="2" width="120">Style Name</th>
						<th rowspan="2" width="130">Item Name</th>
						<th rowspan="2" width="80">Order Qty.</th>
						<th rowspan="2" width="80">Ship Date</th>
						<th rowspan="2" width="80">Days in Hand</th>
						<th rowspan="2" width="80">Ex-Factory Date</th>
						<th rowspan="2" width="80">Delay</th>
						<th rowspan="2" width="80">Stan. Exc. Cut %</th>
						<th rowspan="2" width="80">Total Cut Qty</th>
						<th rowspan="2" width="80">Actual Exc. Cut %</th>
						<th rowspan="2" width="80">Sent to Print</th>
						<th rowspan="2" width="80">Rev Print</th>
						<th rowspan="2" width="80">Sent to Emb</th>
						<th rowspan="2"  width="80">Rev Emb</th>
						<th rowspan="2" width="80">Sent to Wash</th>
						<th rowspan="2" width="80">Rev Wash</th>
						<th rowspan="2"  width="80">Sent to Sp. Works</th>
						<th rowspan="2" width="80">Rev Sp. Works</th>
						<th width="160" colspan="2">InHouse</th>
						<th width="160" colspan="2">Out-bound Sub-Contact</th>
						<th rowspan="2" width="80">Total Sewing Input Qty</th>
						<th rowspan="2" width="80">Total Sewing Output Qty</th>
						<th rowspan="2" width="80">Total Iron Qty</th>
						<th rowspan="2" width="80">Total Re-Iron Qty</th>
						<th rowspan="2" width="80">Total Finish Qty</th>
						<th rowspan="2" width="80">Fin Goods Status</th>
						
						<th rowspan="2" width="80">Reject Qty</th>
						<th rowspan="2" width="80">Total Ex-Factory</th>
						<th rowspan="2" width="80">Shortage/ Excess</th>
						<th rowspan="2" width="85">Status</th>
						<th rowspan="2" >Remarks</th>
					 </tr>
					 <tr>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
							<th  width="80">Sew Input.</th>    
							<th  width="80">Sew OutPut </th>
					</tr>
				</thead>
			</table>
			<div style="max-height:425px; overflow-y:scroll; width:3130px" id="scroll_body">
				<table border="1" class="rpt_table" width="3100" rules="all" id="table_body">
					<?  echo $html; ?>  
				</table>	
				<table border="1" class="tbl_bottom" width="3100" rules="all" id="report_table_footer_1" >
					<tr>
						<td width="30"></td>
						<td width="130"></td>
						<td width="60"></td>
						<td width="80"></td>
						<td width="120"></td>
						<td width="130">Total</td>
						<td width="80" id="total_order_quantity"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80"></td>
						<td width="80" id="total_cutting"></td>
						<td width="80"></td>
						<td width="80" id="total_print_issue"></td>
						<td width="80" id="total_print_receive"></td>
						<td width="80" id="total_emb_issue"></td>
						<td width="80" id="total_emb_receive"></td>
						<td width="80" id="total_wash_issue"></td>
						<td width="80" id="total_wash_receive"></td>
						<td width="80" id="total_sp_issue"></td>
						<td width="80" id="total_sp_receive"></td>
						
						
						
						
						<td width="80" id="total_sewing_input"></td>
						<td width="80" id="total_sewing_out"></td>
						 <td width="80" id="total_subcon_sewing_input"></td>
						 
						<td width="80" id="total_subcon_sewing_out"></td>
						 <td width="80" id="total_sewing_input_all_qnty"></td>
						<td width="80" id="total_sewing_output_all_qnty"></td>
						<td width="80" id="total_iron_qnty"></td>
						<td width="80" id="total_re_iron_qnty"></td>
						<td width="80" id="total_finish_qnty"></td>
						
						 <td width="80"></td>
						<td width="80" align="right" id="total_rej_value_td"></td>
						<td width="80" id="total_out"></td>
						<td width="80" id="total_shortage"></td>
						<td width="85"></td>
						<td></td>
					 </tr>
				</table>
			</div>
		 </div>   
		<?
	}
	
	
	

	$html = ob_get_contents();
	ob_clean();
	$new_link=create_delete_report_file( $html, 1, 1, "../../../" );
	
	echo "$html**$type";
	exit();	
}
//-------------------------------------------END Show Date Wise------------------------

if($action=="update_tna_progress_comment")
{
	//echo load_html_head_contents("TNA Info","../../../", 1, 1, $unicode,'','');
	extract($_REQUEST);
	
	if($db_type==0) $blank_date="0000-00-00"; else $blank_date="";

	$tna_task_arr=return_library_array( "select task_name, task_short_name from lib_tna_task",'task_name','task_short_name');
	
	$tna_task_id=array(); $plan_start_array=array(); $plan_finish_array=array();
	$actual_start_array=array();
	$actual_finish_array=array();
	
	$notice_start_array=array();
	$notice_finish_array=array();
	
	$task_sql= sql_select("select a.task_number,a.task_start_date,a.task_finish_date,a.actual_start_date,a.actual_finish_date,a.notice_date_start,a.notice_date_end from tna_process_mst a, lib_tna_task b where a.task_number=b.task_name and a.template_id=$template_id and a.po_number_id=$po_id order by b.task_sequence_no asc");
	foreach ($task_sql as $row_task)
	{
		$tna_task_id[]=$row_task[csf("task_number")];
		
		$plan_start_array[$row_task[csf("task_number")]] =$row_task[csf("task_start_date")];
		$plan_finish_array[$row_task[csf("task_number")]]=$row_task[csf("task_finish_date")];
		
		$actual_start_array[$row_task[csf("task_number")]] =$row_task[csf("actual_start_date")];
		$actual_finish_array[$row_task[csf("task_number")]]=$row_task[csf("actual_finish_date")];
		
		$notice_start_array[$row_task[csf("task_number")]] =$row_task[csf("notice_date_start")];
		$notice_finish_array[$row_task[csf("task_number")]]=$row_task[csf("notice_date_end")];
	}
	
	
	
	$comments_array=array(); $responsible_array=array();
	$res_comm_sql= sql_select("select task_id, comments, responsible from tna_progress_comments where tamplate_id=$template_id and order_id=$po_id");
	foreach ($res_comm_sql as $row_res_comm)
	{
		$comments_array[$row_res_comm[csf("task_id")]] =$row_res_comm[csf("comments")];
		$responsible_array[$row_res_comm[csf("task_id")]]=$row_res_comm[csf("responsible")];
	}
	
	$execution_time_array=array();
	$execution_time_sql= sql_select("select tna_task_id, execution_days from tna_task_template_details where task_template_id=$template_id");
	foreach ($execution_time_sql as $row_execution_time)
	{
		$execution_time_array[$row_execution_time[csf("tna_task_id")]] =$row_execution_time[csf("execution_days")];
	}
	
	$lead_time=return_library_array("select task_template_id,lead_time from tna_task_template_details group by task_template_id,lead_time","task_template_id","lead_time");
?>


	<fieldset style="width:1010px"> 
        <div class="form_caption" align="center"><strong>TNA Progress Comment</strong></div>
        <table style="margin-top:10px" width="1000" border="1" rules="all" class="rpt_table">
            <?php
			$sql ="select b.company_name,b.buyer_name,a.po_number,b.job_no,b.style_ref_no,b.gmts_item_id,a.po_received_date,a.shipment_date from wo_po_break_down a,wo_po_details_master b where a.id=$po_id and a.job_no_mst=b.job_no";
			$result=sql_select($sql);
            foreach($result as $row)
            {
            ?>
            	<thead>
                    <tr bgcolor="#E9F3FF">
                        <th width="130">Company</th>
                        <td width="196" style="padding-left:5px"><?php echo $company_short_name_arr[$row[csf('company_name')]];  ?></td>
                        <th width="130">Buyer</th>
                        <td width="186" style="padding-left:5px"><?php echo $buyer_short_name_arr[$row[csf('buyer_name')]];  ?></td>
                        <th width="130">Order No</th>
                        <td width="186" style="padding-left:5px"><p><?php echo $row[csf('po_number')]; ?></p></td>
                    </tr>
                    <tr bgcolor="#FFFFFF">
                        <th>Style Ref.</th>
                        <td style="padding-left:5px"><p><?php echo $row[csf('style_ref_no')]; ?></p></td>
                        <th>RMG Item</th>
                        <td style="padding-left:5px"><p><?php echo $garments_item[$row[csf('gmts_item_id')]]; ?></p></td>
                        <th>Order Recv. Date</th>
                        <td style="padding-left:5px"><?php echo change_date_format($row[csf('po_received_date')]); ?></td>
                    </tr>
                    <tr bgcolor="#E9F3FF">
                        <th>Ship Date</th>
                        <td style="padding-left:5px"><?php echo change_date_format($row[csf('shipment_date')]); ?></td>
                        <th>Lead Time</th>
                        <td style="padding-left:5px">
                            <?
								$template_id=str_replace("'","",$template_id);
								
								if($tna_process_type==1)
								{
									$lead_timee=$lead_time[$template_id];
								}
								else
								{
									$lead_timee=$template_id;
								}
								//echo $lead_time=return_field_value("lead_time","tna_task_template_details", "task_template_id='$template_id' and status_active=1 and is_deleted=0");
								echo $lead_timee;
							?>
                        </td>
                        <th>Job Number</th>
                        <td style="padding-left:5px">
							<? echo $row[csf('job_no')];   ?>
                        </td>
                    </tr>
                </thead>
            <?php
            }
            ?>
        </table>
        <table style="margin-top:5px" cellpadding="0" width="1000" class="rpt_table" rules="all" border="1">
            <thead>
                <th width="50">Task No</th>
                <th width="150">Task Name</th>
                <th width="60">Allowed Days</th>
                <th width="80">Plan Start Date</th>
                <th width="80">Plan Finish Date</th>
                <th width="80">Actual Start Date</th>
                <th width="80">Actual Finish Date</th>
                <th width="80">Start Delay/ Early By</th>
                <th width="80">Finish Delay/ Early By</th>
                <th width="100">Responsible</th>
                <th>Comments</th>
            </thead> 	 	
        </table>
        
          
        
            <table cellpadding="0" width="1000" cellspacing="0" border="1" rules="all" class="rpt_table">
                <? 
				
				
				$i=1;
                foreach($tna_task_id as $key)
                { 
                    if($i%2==0) $trcolor="#E9F3FF"; else $trcolor="#FFFFFF";
					
					$bgcolor1=""; $bgcolor="";
									
					if ($plan_start_array[$key]!=$blank_date) 
					{
						if (strtotime($notice_start_array[$key])<=strtotime(date("Y-m-d",time())) && strtotime(date("Y-m-d",time()))<=strtotime($plan_start_array[$key]))  $bgcolor="#FFFF00";
						else if (strtotime($plan_start_array[$key])<strtotime(date("Y-m-d",time())))  $bgcolor="#FF0000";
						else $bgcolor="";
						
					}
					 
					if ($plan_finish_array[$key]!=$blank_date) {
						if (strtotime($notice_finish_array[$key])<=strtotime(date("Y-m-d",time())) && strtotime(date("Y-m-d",time()))<=strtotime($plan_finish_array[$key]))  $bgcolor1="#FFFF00";
						else if (strtotime($plan_finish_array[$key])<strtotime(date("Y-m-d",time())))  $bgcolor1="#FF0000"; else $bgcolor1="";
					}
					
					if ($actual_start_array[$key]!=$blank_date) $bgcolor="";
					if ($actual_finish_array[$key]!=$blank_date) $bgcolor1="";
					
					// Delay / Early............
									
					$bgcolor5=""; $bgcolor6="";
					$delay=""; $early="";
					
					if($actual_start_array[$key]!=$blank_date)
					{
						$start_diff1 = datediff( "d", $actual_start_array[$key], $plan_start_array[$key]);
						$finish_diff1 = datediff( "d", $actual_finish_array[$key], $plan_finish_array[$key]);
						
						$start_diff=$start_diff1-1;
						$finish_diff=$finish_diff1-1;
						
						if($start_diff<0)
						{
							$bgcolor5="#2A9FFF";	//Blue
							$start="(Delay)";
						}
						if($start_diff>0)
						{
							$bgcolor5="";
							$start="(Early)";
							
						}
						if($finish_diff<0)
						{
							$bgcolor6="#2A9FFF";
							$finish="(Delay)";
						}
						if($finish_diff>0)
						{	
							$bgcolor6="";
							$finish="(Early)";
						}
						
						
					}
					else
					{
						if(date("Y-m-d")>$plan_start_array[$key])
						{
							$start_diff1 = datediff( "d", $plan_start_array[$key], date("Y-m-d"));
							$start_diff=$start_diff1-1;
							$bgcolor5="#FF0000";		//Red
							$start="(Delay)";
						}
						if(date("Y-m-d")>$plan_finish_array[$key])
						{
							$finish_diff1 = datediff( "d", $plan_finish_array[$key], date("Y-m-d"));
							$finish_diff=$finish_diff1-1;
							$bgcolor6="#FF0000";
							$finish="(Delay)";
						}
						if(date("Y-m-d")<=$plan_start_array[$key])
						{
							$start_diff = "";
							$bgcolor5="";
							$start="(Ac. Start Dt. Not Found)";
						}
						if(date("Y-m-d")<=$plan_finish_array[$key])
						{
							$finish_diff = "";
							$bgcolor6="";
							$finish="(Ac. Finish Dt. Not Found)";
							
						}
					}
							
                    ?>
                    <tr bgcolor="<? echo $trcolor; ?>" id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')">
                        <td align="center" width="50"><? echo $i; ?></td>
                        <td width="150"><? echo $tna_task_arr[$key]; ?></td>
                        <td align="center" width="60"><? echo $execution_time_array[$key]; ?></td>
                        <td align="center" width="80"><? echo change_date_format($plan_start_array[$key]); ?>&nbsp;</td>
                        <td align="center" width="80"><? echo change_date_format($plan_finish_array[$key]); ?>&nbsp;</td>
                        <td align="center" width="80" bgcolor="<? echo $bgcolor;  ?>">
                            <? 
                                if($actual_start_array[$key]=="0000-00-00" || $actual_start_array[$key]=="") echo "&nbsp;";
                                else echo change_date_format($actual_start_array[$key]);
                            ?>
                        </td>
                        <td align="center" width="80" bgcolor="<? echo $bgcolor1;  ?>">
                            <?  
                                 if($actual_finish_array[$key]=="0000-00-00" || $actual_finish_array[$key]=="") echo "&nbsp;";
                                 else echo change_date_format($actual_finish_array[$key]);
                            ?>
                        </td>
                        <td align="center" width="80" bgcolor="<? echo $bgcolor5;  ?>">
							<?  
                                echo $start_diff." ".$start;
                            ?>
                        </td>
                        <td align="center" width="80" bgcolor="<? echo $bgcolor6;  ?>">
                            <?  
                                echo $finish_diff." ".$finish;
                            ?>
                        </td>
                        <td width="100"><p><?php echo $responsible_array[$key]; ?>&nbsp;</p></td>
                        <td><p><?php echo $comments_array[$key]; ?>&nbsp;</p></td>
                    </tr>
              	<? 
                    $i++;
                }
                ?>
            </table>
    </fieldset>
<?
exit();
}
if ($action=='OrderPopup')
{
	echo load_html_head_contents("Order Wise Production Report", "../../../", 1, 1,$unicode,'','');
	$po_break_down_id=$_REQUEST['po_break_down_id'];
	$item_id=$_REQUEST['item_id'];
	$company_name=str_replace("'","",$_REQUEST['company_name']);
	$color_variable_setting=return_field_value("ex_factory","variable_settings_production","company_name='$company_name' and variable_list=1 and status_active=1 and is_deleted=0","ex_factory");
	$ex_fact_qty_arr=array();
	if($color_variable_setting==2 || $color_variable_setting==3)
	{
		$sql_exfect="select c.color_number_id, c.size_number_id, sum(b.production_qnty) as production_qnty from pro_ex_factory_mst a,pro_ex_factory_dtls b, wo_po_color_size_breakdown c where a.id=b.mst_id and b.color_size_break_down_id=c.id and a.po_break_down_id in ($po_break_down_id) and a.status_active=1 and a.is_deleted=0 group by  c.color_number_id, c.size_number_id";
		$sql_result_exfact=sql_select($sql_exfect);
		foreach($sql_result_exfact as $row)
		{
			$ex_fact_qty_arr[$row[csf("color_number_id")]][$row[csf("size_number_id")]]=$row[csf("production_qnty")];
		}
	}
	//var_dump($ex_fact_qty_arr);
	
?>
 <div id="data_panel" align="center" style="width:100%">
         <script>
		 	function new_window()
			 {
				var w = window.open("Surprise", "#");
				var d = w.document.open();
				d.write(document.getElementById('details_reports').innerHTML);
				d.close();
			 }
         </script>
 	<input type="button" value="Print" id="print" class="formbutton" style="width:100px;" onclick="new_window()" />
 </div>
  
<div style="width:700px" align="center" id="details_reports"> 
  	<legend>Color And Size Wise Summary</legend>
    <table id="tbl_id" class="rpt_table" width="" border="1" rules="all" >
    	<thead>
        	<tr>
            	<th width="100">Buyer</th>
                <th width="100">Job Number</th>
                <th width="100">Style Name</th>
                <th width="300">Order Number</th>
                <th width="100">Ship Date</th>
                <th width="100">Item Name</th>
                <th width="100">Order Qty.</th>
            </tr>
        </thead>
       	<?
        	$buyer_short_library=return_library_array( "select id,short_name from lib_buyer", "id", "short_name"  );
			if($db_type==0)
			{
 				$sql = "select a.job_no_mst,group_concat(distinct(a.po_number)) as po_number,a.pub_shipment_date, sum(a.po_quantity) as po_quantity,a.packing,b.set_break_down, b.company_name, b.order_uom, b.buyer_name, b.style_ref_no,c.set_item_ratio 
					from wo_po_break_down a, wo_po_details_master b, wo_po_details_mas_set_details c 
					where a.job_no_mst=b.job_no and b.job_no=c.job_no and a.id in ($po_break_down_id) and c.gmts_item_id=$item_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
			}
			else
			{
				$sql = "select a.job_no_mst, LISTAGG(a.po_number, ',') WITHIN GROUP (ORDER BY a.id) as po_number,max(a.pub_shipment_date) as pub_shipment_date, sum(a.po_quantity) as po_quantity,a.packing,b.set_break_down, b.company_name, b.order_uom, b.buyer_name, b.style_ref_no,c.set_item_ratio 
					from wo_po_break_down a, wo_po_details_master b, wo_po_details_mas_set_details c 
					where a.job_no_mst=b.job_no and b.job_no=c.job_no and a.id in ($po_break_down_id) and c.gmts_item_id=$item_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.job_no_mst, a.packing,b.set_break_down, b.company_name, b.order_uom, b.buyer_name, b.style_ref_no,c.set_item_ratio";
			}
			//echo $sql;die;
			$resultRow=sql_select($sql);
				
			$cons_embr=return_field_value("sum(cons_dzn_gmts) as cons_dzn_gmts","wo_pre_cost_embe_cost_dtls","job_no='".$resultRow[0][csf("job_no_mst")]."' and status_active=1 and is_deleted=0","cons_dzn_gmts");
			
 		?> 
        <tr>
        	<td><? echo $buyer_short_library[$resultRow[0][csf("buyer_name")]]; ?></td>
            <td><p><? echo $resultRow[0][csf("job_no_mst")]; ?></p></td>
            <td><p><? echo $resultRow[0][csf("style_ref_no")]; ?></p></td>
            <td><p><? echo implode(",",array_unique(explode(",",$resultRow[0][csf("po_number")]))); ?></p></td>
            <td><? echo change_date_format($resultRow[0][csf("pub_shipment_date")]); ?></td>
            <td><? echo $garments_item[$item_id]; ?></td>
            <td><? echo $resultRow[0][csf("po_quantity")]*$resultRow[0][csf("set_item_ratio")]; ?></td>
        </tr>
         <?
         $prod_sewing_sql=sql_select("SELECT sum(alter_qnty) as alter_qnty, sum(reject_qnty) as reject_qnty from pro_garments_production_mst where production_type=5 and po_break_down_id in ($po_break_down_id) and is_deleted=0 and status_active=1");
		 foreach($prod_sewing_sql as $sewingRow);
		?> 	
        <tr>
        	<td colspan="2">Total Alter Sewing Qty : <b><? echo $sewingRow[csf("alter_qnty")]; ?></b></td>
        	<td colspan="2">Total Reject Sewing Qty : <b><? echo $sewingRow[csf("reject_qnty")]; ?></b></td>
            <td colspan="2">Pack Assortment: <b><? echo $packing[$resultRow[csf("packing")]]; ?></b></td>
        </tr>
    </table>
    <?
				  
	  $size_Arr_library=return_library_array( "select id,size_name from lib_size", "id", "size_name" );
	  
	  $color_library=sql_select("select distinct(color_number_id) as color_number_id from wo_po_color_size_breakdown where po_break_down_id in ($po_break_down_id) and color_mst_id!=0 and status_active=1 ");
	  $size_library=sql_select("select distinct(size_number_id) as size_number_id from wo_po_color_size_breakdown where po_break_down_id in ($po_break_down_id) and size_mst_id!=0 and status_active=1");
	  $count = count($size_library);	
	  $width= $count*70+350; 		
	  	  
	?>
    <table id="tblDtls_id" class="rpt_table" width="<? echo $width; ?>" border="1" rules="all" >
	 	<thead>
        	<tr>
            	<th width="100">Color Name</th>
                <th width="170">Production Type</th>
 				<?
				foreach($size_library as $sizeRes)
				{
				 	?><th width="80"><? echo $size_Arr_library[$sizeRes[csf("size_number_id")]]; ?></th><?
				}
				?>
     		    <th width="60">Total</th>
           </tr>
        </thead>
        <?
		  
		  foreach($color_library as $colorRes)
		  {
			  if($color_variable_setting==2 || $color_variable_setting==3) $row_span=17; else $row_span=16;  
			?>	  
			<tr>
				<td rowspan="<? echo $row_span; ?>"><? echo $color_Arr_library[$colorRes[csf("color_number_id")]]; ?></td>
			
 			<?
            	  $i=0;$j=0;$sqlPart="";
				  foreach($size_library as $sizeRes)
				  {
					  $i++;$j++;
					  if($i>1) $sqlPart .=",";
					  $sqlPart .= 'SUM( CASE WHEN color_number_id='.$colorRes[csf("color_number_id")].' and size_number_id='.$sizeRes[csf("size_number_id")].' THEN order_quantity ELSE 0 END ) as '."col".$i;
					  $sqlPart .= ',SUM( CASE WHEN color_number_id='.$colorRes[csf("color_number_id")].' and size_number_id='.$sizeRes[csf("size_number_id")].' THEN plan_cut_qnty ELSE 0 END ) as '."pcut".$i;
					  $sqlPart .= ',SUM( CASE WHEN color_number_id='.$colorRes[csf("color_number_id")].' and size_number_id='.$sizeRes[csf("size_number_id")].' THEN excess_cut_perc ELSE 0 END ) as '."excess_cut".$i;
				  }
				  if($j>1)
				  {
					 $sqlPart .=',SUM( CASE WHEN color_number_id='.$colorRes[csf("color_number_id")].' THEN order_quantity ELSE 0 END ) as totalorderqnty';
					 $sqlPart .=',SUM( CASE WHEN color_number_id='.$colorRes[csf("color_number_id")].' THEN plan_cut_qnty ELSE 0 END ) as totalplancutqnty';
				  }
				$sql = sql_select("select avg(excess_cut_perc) as avg_excess_cut_perc,max(excess_cut_perc) as excess_cut_perc,". $sqlPart ." from wo_po_color_size_breakdown where status_active=1 and po_break_down_id in ($po_break_down_id) and item_number_id=$item_id");
				//echo $sql;die;
				foreach($sql as $resRow); 
 					$bgcolor1="#E9F3FF"; 
					$bgcolor2="#FFFFFF";
				?>
					</tr>
					<tr bgcolor="<? echo $bgcolor1; ?>">
						<td><b>Order Quantity</b></td>	
                        <? for($k=1;$k<=$i;$k++) {	$col = 'col'.$k; ?>	
                         	<td><? echo $resRow[csf($col)]; ?></td>
						<? } ?>
                         <td><? echo $resRow[csf("totalorderqnty")]; ?></td> 
					</tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Plan To Cut (AVG <? echo number_format($resRow[csf("avg_excess_cut_perc")],2); ?>)% </b></td>	
                        <? for($k=1;$k<=$i;$k++){ $col = 'pcut'.$k;$excess_cut = 'excess_cut'.$k;	?>	
                         	<td title="Excess Cut <? echo $resRow[csf($excess_cut)]; ?>%"><? echo $resRow[csf($col)]; ?></td>
						<? } ?>
                         <td><? echo $resRow[csf("totalplancutqnty")]; ?></td> 
                    </tr>
					
                <?
 				$total_cutting=0;$total_sew_in=0;$total_sew_out=0;$total_fin_in=0;$total_fin_out=0;$total_iron_out=0; $total_exfact_qnty=0;
				$total_print_issue=0;$total_print_rcv=0;$total_embro_issue=0;$total_embro_rcv=0; $total_sp_issue=0;$total_sp_rcv=0; $total_wash_issue=0;$total_wash_rcv=0;
				$cutting_html='';$sewin_html='';$sewout_html='';$finisin_html='';$finisout_html='';$iron_html=''; $exfact_html='';
				$printiss_html=''; $printrcv_html=''; $embroiss_html=''; $embrorcv_html=''; $spiss_html=''; $sprcv_html=''; $washiss_html=''; $washrcv_html='';
				$k=0;
				foreach($size_library as $sizeRes)
				{ 
					$k++;
					if($db_type==0)
					{
						$prod_sql= sql_select("SELECT  
								IFNULL(sum(CASE WHEN c.production_type ='1' THEN c.production_qnty  ELSE 0 END),0) AS cutting_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=1 THEN c.production_qnty ELSE 0 END),0) AS printing_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=1 THEN c.production_qnty ELSE 0 END),0) AS printreceived_qnty, 
								IFNULL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=2 THEN c.production_qnty ELSE 0 END),0) AS emb_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=2 THEN c.production_qnty ELSE 0 END),0) AS embreceived_qnty, 
								IFNULL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=3 THEN c.production_qnty ELSE 0 END),0) AS wash_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=3 THEN c.production_qnty ELSE 0 END),0) AS washreceived_qnty, 
								IFNULL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=4 THEN c.production_qnty ELSE 0 END),0) AS sp_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=4 THEN c.production_qnty ELSE 0 END),0) AS spreceived_qnty, 
								IFNULL(sum(CASE WHEN c.production_type ='4' THEN c.production_qnty ELSE 0 END),0) AS sewingin_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='5' THEN c.production_qnty ELSE 0 END),0) AS sewingout_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='6' THEN c.production_qnty ELSE 0 END),0) AS finishin_qnty, 
								IFNULL(sum(CASE WHEN c.production_type ='7' THEN c.production_qnty ELSE 0 END),0) AS iron_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='8' THEN c.production_qnty ELSE 0 END),0) AS finish_qnty 
							from 
								pro_garments_production_mst a, pro_garments_production_dtls c,wo_po_color_size_breakdown d
							where  
								a.id=c.mst_id and d.po_break_down_id in (".$po_break_down_id.") and d.item_number_id='$item_id' and d.color_number_id=".$colorRes[csf("color_number_id")]." and d.size_number_id=".$sizeRes[csf("size_number_id")]." and c.color_size_break_down_id=d.id and c.status_active=1 $location $floor ");
								/*IFNULL(sum(CASE WHEN c.production_type ='2' THEN c.production_qnty ELSE 0 END),0) AS printing_qnty,
								IFNULL(sum(CASE WHEN c.production_type ='3' THEN c.production_qnty ELSE 0 END),0) AS printreceived_qnty, */
					}
					else
					{
						$prod_sql=sql_select("SELECT  
								NVL(sum(CASE WHEN c.production_type ='1' THEN c.production_qnty  ELSE 0 END),0) AS cutting_qnty,
								NVL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=1 THEN c.production_qnty ELSE 0 END),0) AS printing_qnty,
								NVL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=1 THEN c.production_qnty ELSE 0 END),0) AS printreceived_qnty,
								NVL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=2 THEN c.production_qnty ELSE 0 END),0) AS emb_qnty,
								NVL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=2 THEN c.production_qnty ELSE 0 END),0) AS embreceived_qnty, 
								NVL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=3 THEN c.production_qnty ELSE 0 END),0) AS wash_qnty,
								NVL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=3 THEN c.production_qnty ELSE 0 END),0) AS washreceived_qnty, 
								NVL(sum(CASE WHEN c.production_type ='2' AND a.embel_name=4 THEN c.production_qnty ELSE 0 END),0) AS sp_qnty,
								NVL(sum(CASE WHEN c.production_type ='3' AND a.embel_name=4 THEN c.production_qnty ELSE 0 END),0) AS spreceived_qnty, 
								NVL(sum(CASE WHEN c.production_type ='4' THEN c.production_qnty ELSE 0 END),0) AS sewingin_qnty,
								NVL(sum(CASE WHEN c.production_type ='5' THEN c.production_qnty ELSE 0 END),0) AS sewingout_qnty,
								NVL(sum(CASE WHEN c.production_type ='6' THEN c.production_qnty ELSE 0 END),0) AS finishin_qnty, 
								NVL(sum(CASE WHEN c.production_type ='7' THEN c.production_qnty ELSE 0 END),0) AS iron_qnty,
								NVL(sum(CASE WHEN c.production_type ='8' THEN c.production_qnty ELSE 0 END),0) AS finish_qnty 
							from 
								pro_garments_production_mst a, pro_garments_production_dtls c, wo_po_color_size_breakdown d
							where  
								a.id=c.mst_id and d.po_break_down_id in (".$po_break_down_id.") and d.item_number_id='$item_id' and d.color_number_id=".$colorRes[csf("color_number_id")]." and d.size_number_id=".$sizeRes[csf("size_number_id")]." and c.color_size_break_down_id=d.id and c.status_active=1 $location $floor ");	
								/*NVL(sum(CASE WHEN c.production_type ='2' THEN  c.production_qnty  ELSE 0 END),0) AS printing_qnty,
								NVL(sum(CASE WHEN c.production_type ='3' THEN  c.production_qnty  ELSE 0 END),0) AS printreceived_qnty, */
					}
					//echo $prod_sql;
					foreach($prod_sql as $prodRow);  
					$col = 'col'.$k;
                    if($prodRow[csf("cutting_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("cutting_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("cutting_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'"; 
					$cutting_html .='<td '.$bgCol.'>'.$prodRow[csf("cutting_qnty")].'</td>';
                    $total_cutting+=$prodRow[csf("cutting_qnty")];
                 	
					if($cons_embr>0)
					{
						if($prodRow[csf("printing_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("printing_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("printing_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
                    $printiss_html .='<td '.$bgCol.'>'.$prodRow[csf("printing_qnty")].'</td>';
                    $total_print_issue+=$prodRow[csf("printing_qnty")];
                    
					if($cons_embr>0)
					{
						if($prodRow[csf("printreceived_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("printreceived_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("printreceived_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
					
                    $printrcv_html .='<td '.$bgCol.'>'.$prodRow[csf("printreceived_qnty")].'</td>';
                    $total_print_rcv+=$prodRow[csf("printreceived_qnty")];
					
					if($cons_embr>0)
					{
						if($prodRow[csf("emb_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("emb_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("emb_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
                    $embroiss_html .='<td '.$bgCol.'>'.$prodRow[csf("emb_qnty")].'</td>';
                    $total_embro_issue+=$prodRow[csf("emb_qnty")];
                    
					if($cons_embr>0)
					{
						if($prodRow[csf("embreceived_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("embreceived_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("embreceived_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
					
                    $embrorcv_html .='<td '.$bgCol.'>'.$prodRow[csf("embreceived_qnty")].'</td>';
                    $total_embro_rcv+=$prodRow[csf("embreceived_qnty")];
					
					if($cons_embr>0)
					{
						if($prodRow[csf("sp_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("sp_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("sp_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
                    $spiss_html .='<td '.$bgCol.'>'.$prodRow[csf("sp_qnty")].'</td>';
                    $total_sp_issue+=$prodRow[csf("sp_qnty")];
                    
					if($cons_embr>0)
					{
						if($prodRow[csf("spreceived_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("spreceived_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("spreceived_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
					
                    $sprcv_html .='<td '.$bgCol.'>'.$prodRow[csf("spreceived_qnty")].'</td>';
                    $total_sp_rcv+=$prodRow[csf("spreceived_qnty")];
					
					if($cons_embr>0)
					{
						if($prodRow[csf("wash_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("wash_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("wash_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
                    $washiss_html .='<td '.$bgCol.'>'.$prodRow[csf("wash_qnty")].'</td>';
                    $total_wash_issue+=$prodRow[csf("wash_qnty")];
                    
					if($cons_embr>0)
					{
						if($prodRow[csf("washreceived_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
						else if($prodRow[csf("washreceived_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
						else if($prodRow[csf("washreceived_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					}
					else $bgCol='';
					
                    $washrcv_html .='<td '.$bgCol.'>'.$prodRow[csf("washreceived_qnty")].'</td>';
                    $total_wash_rcv+=$prodRow[csf("washreceived_qnty")];
                    
					if($prodRow[csf("sewingin_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("sewingin_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("sewingin_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'"; 
                    $sewin_html .='<td '.$bgCol.'>'.$prodRow[csf("sewingin_qnty")].'</td>';
                    $total_sew_in+=$prodRow[csf("sewingin_qnty")];
                    
					if($prodRow[csf("sewingout_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("sewingout_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("sewingout_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";  
                    $sewout_html .='<td '.$bgCol.'>'.$prodRow[csf("sewingout_qnty")].'</td>';
                    $total_sew_out+=$prodRow[csf("sewingout_qnty")];
                    
					/*if($prodRow[csf("finishin_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("finishin_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("finishin_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'"; 
                    $finisin_html .='<td '.$bgCol.'>'.$prodRow[csf("finishin_qnty")].'</td>';
                    $total_fin_in+=$prodRow[csf("finishin_qnty")];*/
                    
					if($prodRow[csf("finish_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("finish_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("finish_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'"; 
                    $finisout_html .='<td '.$bgCol.'>'.$prodRow[csf("finish_qnty")].'</td>';
                    $total_fin_out+=$prodRow[csf("finish_qnty")];
					
					if($prodRow[csf("iron_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					else if($prodRow[csf("iron_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					else if($prodRow[csf("iron_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'"; 
                    $iron_html .='<td '.$bgCol.'>'.$prodRow[csf("iron_qnty")].'</td>';
                    $total_iron_out+=$prodRow[csf("iron_qnty")];
					
					//if($prodRow[csf("iron_qnty")]==0)$bgCol="bgcolor='#FF0000'"; 
					//else if($prodRow[csf("iron_qnty")] < $resRow[csf($col)]) $bgCol="bgcolor='#FFFF00'"; 
					//else if($prodRow[csf("iron_qnty")] >= $resRow[csf($col)]) $bgCol="bgcolor='#00FF00'";
					if($color_variable_setting==2 || $color_variable_setting==3)
					{ 
						$bgCol=="bgcolor='#FFFFFF'";
						$exfact_html.='<td>'.$ex_fact_qty_arr[$colorRes[csf("color_number_id")]][$sizeRes[csf("size_number_id")]].'&nbsp;</td>';
						
						$total_exfact_qnty+=$ex_fact_qty_arr[$colorRes[csf("color_number_id")]][$sizeRes[csf("size_number_id")]];
					}
					
 				 
				}// end size foreach loop	
				
				?>
					<tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Cutting</b></td>
                        <? echo $cutting_html; ?> 
                        <td><? echo $total_cutting; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Print Issue</b></td>
                        <? echo $printiss_html; ?> 
                        <td><? echo $total_print_issue; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Print Received</b></td>
                        <? echo $printrcv_html; ?> 
                        <td><? echo $total_print_rcv; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Embro Issue</b></td>
                        <? echo $embroiss_html; ?> 
                        <td><? echo $total_embro_issue; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Embro Received</b></td>
                        <? echo $embrorcv_html; ?> 
                        <td><? echo $total_embro_rcv; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Issue For Special Works</b></td>
                        <? echo $spiss_html; ?> 
                        <td><? echo $total_sp_issue; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Recv. From Special Works</b></td>
                        <? echo $sprcv_html; ?> 
                        <td><? echo $total_sp_rcv; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Sewing Input</b></td>
                       <? echo $sewin_html; ?> 
                        <td><? echo $total_sew_in; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Sewing Output</b></td>
                        <? echo $sewout_html; ?> 
                        <td><? echo $total_sew_out; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Issue For Wash</b></td>
                        <? echo $washiss_html; ?> 
                        <td><? echo $total_wash_issue; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Recv. From Wash</b></td>
                        <? echo $washrcv_html; ?> 
                        <td><? echo $total_wash_rcv; ?></td> 
                    </tr>
                    <tr bgcolor="<? echo $bgcolor2; ?>">
                    	<td><b>Iron Output</b></td>
                        <? echo $iron_html; ?> 
                        <td><? echo $total_iron_out; ?></td> 
                    </tr>
                   <tr bgcolor="<? echo $bgcolor1; ?>">
                    	<td><b>Finishing Output</b></td>
                       <? echo $finisout_html; ?> 
                        <td><? echo $total_fin_out; ?></td> 
                    </tr>
                    <? 
					if($color_variable_setting==2 || $color_variable_setting==3)
					{
						?>
						<tr>
							<td><b>Ex-Factory Qty.</b></td>
							 <? echo $exfact_html; ?> 
							<td><? echo $total_exfact_qnty; ?>&nbsp;</td> 
						</tr>
						<?
					}
					?>
			<?	
			}// end color foreach loop
			?>
           
		 
 </table>
</div>    


<?
exit();

}// end if condition

if ($action=='product_popup')  // All Production Data popup
{
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	
	$po_break_down_id=str_replace("'","",$po_break_down_id);
	$item_id=str_replace("'","",$item_id);
	$country_id=str_replace("'","",$country_id);
	$color_id=str_replace("'","",$color_id);
	$prod_popup_type=str_replace("'","",$prod_popup_type);
	$prod_popup_lelel=str_replace("'","",$prod_popup_lelel);
	
	$sizearr_order=return_library_array("select size_number_id,size_number_id from wo_po_color_size_breakdown where po_break_down_id=$po_break_down_id","size_number_id","size_number_id");
	
	
	
	$sql_order_size= sql_select("SELECT c.size_number_id, sum(c.order_quantity) as order_quantity, sum(c.plan_cut_qnty) as plan_cut_qnty
	from wo_po_color_size_breakdown c 
	where c.status_active=1 and c.is_deleted=0 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id
	group by  c.size_number_id order by c.size_number_id");
	foreach($sql_order_size as $row)
	{
		$order_size_qnty[$row[csf('size_number_id')]]=$row[csf('order_quantity')];
		$plan_order_size_qnty[$row[csf('size_number_id')]]=$row[csf('plan_cut_qnty')];
	}
	
	if($prod_popup_type==1 && $prod_popup_lelel==1) //for cutting
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=1 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==2 && $prod_popup_lelel==1) //for emb print issue
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=2 and a.embel_name=1 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==3 && $prod_popup_lelel==1) //for emb print receive
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=3 and a.embel_name=1 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==2 && $prod_popup_lelel==2) //for emb ebroidery issue
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=2 and a.embel_name=2 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	if($prod_popup_type==3 && $prod_popup_lelel==2) //for emb ebroidery receive
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=3 and a.embel_name=2 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==2 && $prod_popup_lelel==4) //for emb sp issue
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=2 and a.embel_name=4 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==3 && $prod_popup_lelel==4) //for emb sp receive
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=3 and a.embel_name=4 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==4 && $prod_popup_lelel==1) //for emb sewing input
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=4 and a.production_source=1 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==5 && $prod_popup_lelel==1) //for emb sewing output
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=5 and a.production_source=1 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==4 && $prod_popup_lelel==3) //for emb sewing input subcon
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=4 and a.production_source=3 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==5 && $prod_popup_lelel==3) //for emb sewing output subcon
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=5 and a.production_source=3 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==2 && $prod_popup_lelel==3) //for emb wash issue
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=2 and a.embel_name=3 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==3 && $prod_popup_lelel==3) //for emb wash receive
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=3 and a.embel_name=4 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	if($prod_popup_type==7 && $prod_popup_lelel==1) //for iron
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=7 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	
	if($prod_popup_type==8 && $prod_popup_lelel==1) //for finish
	{
		$sql_color_size= sql_select("SELECT c.size_number_id, sum(b.production_qnty) as production_qnty
	from pro_garments_production_mst a,  pro_garments_production_dtls b,  wo_po_color_size_breakdown c 
	where a.id=b.mst_id and b.color_size_break_down_id=c.id  and a.production_type=8 and c.po_break_down_id=$po_break_down_id and c.item_number_id=$item_id and c.country_id=$country_id and c.color_number_id=$color_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
	group by c.size_number_id
	order by c.size_number_id");
	
		foreach($sql_color_size as $row)
		{
			$prod_color_size_data[$row[csf('size_number_id')]] =$row[csf('production_qnty')];
		}
	}
	
	
	
	
	
	
	
	
	
	
	
	//echo 
}



if ($action=='exfactory')  // exfactory date popup
{
	 
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	
 	?>
    <fieldset>
    <div style="margin-left:60px">
        <table width="500" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1" >
            <thead>
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Ex Factory Date</th>
                        <th width="">Ex Factory Qnty</th>
               		</tr>
            </thead>
        </table>
        <div style="max-height:425px; overflow-y:scroll; width:518px;" id="scroll_body">
            <table cellspacing="0" border="1" class="rpt_table"  width="500" rules="all" id="table_body" >
            <?
             $total_quantity=0;
             $sql=sql_select("select sum(ex_factory_qnty) as ex_factory_qnty, ex_factory_date from pro_ex_factory_mst where po_break_down_id in ($po_break_down_id) and item_number_id='$item_id' and status_active=1 and is_deleted=0 group by ex_factory_date"); 
            //echo $sql; 
			$i=1;
            foreach($sql as $resultRow)
            {
                 if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
             	?>
                 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                    <td width="50"><? echo $i;?></td>
                    <td width="200" align="right"><? if($resultRow[csf("ex_factory_date")]!="0000-00-00") echo change_date_format($resultRow[csf("ex_factory_date")]); ?></td>
                    <td width="" align="right"><? echo number_format($resultRow[csf("ex_factory_qnty")]); ?></td>
                 </tr>	
                 <?		
                    $total_quantity+=$resultRow[csf("ex_factory_qnty")];
            	 	$i++;
            
        }//end foreach 1st
        ?>
        </table>
        <table cellspacing="0" border="1" class="tbl_bottom"  width="500" rules="all" id="body_bottom" >
                 <tr> 
                    <td width="50">&nbsp;</td> 
                    <td width="200">Total</td> 
                    <td width=""><? echo number_format($total_quantity); ?></td>
                  </tr>
         </table>
       </div>
     </div>
     </fieldset>
    <?
 	
 exit();
 
}

if($action=='date_wise_production_report') 
{	
	extract($_REQUEST); 
 	echo load_html_head_contents("Remarks", "../../../", 1, 1,$unicode,'',''); 
	?>
    <div align="center">
        <fieldset style="width:480px">
        <legend>Cutting</legend>
            <? 
                 
                 $sql= "SELECT id,production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='1' and is_deleted=0 and status_active=1";
                 //echo $sql;
                 echo  create_list_view ( "list_view_1", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
                
            ?>
        </fieldset>
        
        <fieldset style="width:480px">
        <legend>Print/Embr Issue</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='2' and is_deleted=0 and status_active=1";
                  
                 echo  create_list_view ( "list_view_2", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
        
        <fieldset style="width:480px">
        <legend>Print/Embr Receive</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='3' and is_deleted=0 and status_active=1";
                  
                 echo  create_list_view ( "list_view_3", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
        
        
        <fieldset style="width:480px">
        <legend>Sewing Input</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='4' and is_deleted=0 and status_active=1";
                  
                 echo  create_list_view ( "list_view_4", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
        
        
        <fieldset>
        <legend style="width:480px">Sewing Output</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='5' and is_deleted=0 and status_active=1";
                  
                 echo  create_list_view ( "list_view_5", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
        
        
        <fieldset style="width:480px">
        <legend>Finish Input</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='6' and is_deleted=0 and status_active=1";
                  
                 echo  create_list_view ( "list_view_6", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
        
        <fieldset style="width:480px">
        <legend>Finish Output</legend>
            <? 
                 
                  $sql= "SELECT production_date,production_quantity,remarks from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type='8' and is_deleted=0 and status_active=1";
                 
                  echo  create_list_view ( "list_view_7", "Date,Production Qnty,Remarks", "100,120,280","470","220",1, $sql, "", "","", 1, '0,0,0', $arr, "production_date,production_quantity,remarks", "../requires/order_wise_production_report_controller", '','3,1,0','0,0,production_quantity,0');
            ?>
        </fieldset>
	</div>  
<?
exit();
}//end if 

if ($action=="reject_qty")
{
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	//echo $po_id;
	?>
     <div style="width:500px;" align="center"> 
       <table width="490" cellspacing="0" border="1" class="rpt_table" rules="all" > 
             <thead>
             	<tr>
                	<th colspan="5">Reject Qty Details</th>
                </tr>
                <tr>
                    <th width="30">SL</th>
                    <th width="110">Cutting Reject Qty</th>
                    <th width="110">Sewing Out Reject Qty</th>
                    <th width="110">Finish Reject Qty.</th>
                    <th width="110">Total Reject Qty.</th>
                 </tr>
              </thead>
              <tbody> 
			 <?
			 
		
			 
			$sql_qry="Select sum(CASE WHEN production_type ='1' THEN reject_qnty ELSE 0 END) AS cutting_rej_qnty,
			 				sum(CASE WHEN production_type ='8' THEN reject_qnty ELSE 0 END) AS finish_rej_qnty,
							sum(CASE WHEN production_type ='5' THEN reject_qnty ELSE 0 END) AS sewingout_rej_qnty
							from pro_garments_production_mst 
							where po_break_down_id in ($po_id) and item_number_id='$item_id' and status_active=1 and is_deleted=0    group by po_break_down_id";
			//echo $sql_qry;
			$sql_result=sql_select($sql_qry);

			$i=1;	 
			foreach($sql_result as $row)
			{
			 	if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF"; 
			?>
                 <tr bgcolor="<? echo $bgcolor; ?>">
                    <td><? echo $i; ?></td>
                    <td align="right"><? echo $row[csf('cutting_rej_qnty')]; ?>&nbsp;</td>
                    <td align="right"><? echo $row[csf('sewingout_rej_qnty')]; ?>&nbsp;</td>
                    <td align="right"><? echo $row[csf('finish_rej_qnty')]; ?>&nbsp;</td>
                    <td align="right"><? $total_reject=$row[csf('cutting_rej_qnty')]+$row[csf('sewingout_rej_qnty')]+$row[csf('finish_rej_qnty')]; echo $total_reject; ?>&nbsp;</td>
                 </tr>   
             <? 
			  	$i++; 
			 } 
			 ?> 
             </tbody>
            
         </table>
     </div>    
	<?
	exit();
}

//-------------------------------------------END Show Date Location Floor & Line Wise------------------------
//-------------------------------------------end-----------------------------------------------------------------------------//
		

if ($action==1 || $action==5) 
{
	 
 	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	
	if($country_id=='') $country_cond=""; else $country_cond=" and country_id='$country_id'";
	
 	?>
    <script>
		
	 var tableFilters_sewout = 
		{
			//col_0: "none",col_1:"none",display_all_text: " -- All --",
			col_operation: { 
				id: ["total_sew_qty"],
				col: [4],
				operation: ["sum"],
				write_method: ["innerHTML"]
			}
		}
	
		function openmypage(po_break_down_id,item_id,prod_type,location_id,floor_id,dateOrLocWise,country_id,prod_date,action)
		{
			var popupWidth = "width=550px,height=320px,";	
			emailwindow=dhtmlmodal.open('EmailBox', 'iframe', 'order_wise_production_report_format2_controller.php?po_break_down_id='+po_break_down_id+'&item_id='+item_id+'&action='+action+'&location_id='+location_id+'&floor_id='+floor_id+'&dateOrLocWise='+dateOrLocWise+'&country_id='+country_id+'&prod_date='+prod_date+'&prod_type='+prod_type, 'Production Quantity', popupWidth+'center=1,resize=0,scrolling=0','../../');
		}
	</script>
    <fieldset>
    <div style="margin-left:50px">
        <table width="620" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1" >
            <thead>
                 <? if($action==1){ ?>
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="100">Cutting Date</th>
                        <th width="160">Cutt. Qty(In-house)</th>
                        <th width="160">Cutt. Qty(Out-bound)</th>
                        <th width="">Cutting Company</th>
                 	</tr>
				<? } else if($action==5){ ?>
                    <tr>
                        <th width="30">Sl.</th>    
                        <th width="80">Output Date</th>
                        <th width="80">PO No</th>
                        <th width="80">Sewing Line</th>
                        <th width="80">Sew.Qty</th>
                        <th width="100">Source</th>
                        <th width="">Sewing Company</th>
                    </tr>
 				<? } ?>
            </thead>
        </table>
        <div style="max-height:370px; overflow-y:scroll; width:638px;" id="scroll_body">
            <table cellspacing="0" border="1" class="rpt_table" width="620" rules="all" id="table_body" >
            <?
             $total_in_quantity=0;$total_out_quantity=0;
             $i=1;
 			 $company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
 			 $supplier_library=return_library_array( "select id,supplier_name from  lib_supplier", "id", "supplier_name" );
			 $po_array=return_library_array( "select id,po_number from  wo_po_break_down where id in ($po_break_down_id)", "id", "po_number");
			 $sewing_library=return_library_array( "select id,line_name from  lib_sewing_line", "id", "line_name");
			 $prod_reso_arr=return_library_array( "select id, line_number from prod_resource_mst",'id','line_number');
			
			 $location="";$floor="";
			 if($dateOrLocWise==2 || $dateOrLocWise==4) // only for location floor and line wise
			 {
				 if($location_id!="") $location=" and location=$location_id";
				 if($floor_id!="") $floor=" and floor_id=$floor_id";
			 }
			 if($action==5)
			 {
				 $sql=sql_select("select po_break_down_id,production_date,prod_reso_allo,sewing_line,production_source,serving_company,
					  SUM(production_quantity) as production_quantity
					  from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type=$action and status_active=1 $location $floor $country_cond group by serving_company,production_date,po_break_down_id,prod_reso_allo,sewing_line,production_source"); 
			 }
			 else
			 {
				 $sql=sql_select("select po_break_down_id,production_date,production_source,serving_company,
					  SUM(CASE WHEN production_source=1 THEN production_quantity ELSE 0 END) as in_house_cut_qnty,
					  SUM(CASE WHEN production_source=3 THEN production_quantity ELSE 0 END) as out_bound_cut_qnty
					  from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type=$action and status_active=1 $location $floor $country_cond group by po_break_down_id,serving_company,production_date,production_source");
			 }
				  
            foreach($sql as $resultRow)
            {
                 if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				 if($action==5)
				 {
					$sewing_line='';
					if($resultRow[csf('prod_reso_allo')]==1)
					{
						$line_number=explode(",",$prod_reso_arr[$resultRow[csf('sewing_line')]]);
						foreach($line_number as $val)
						{
							if($sewing_line=='') $sewing_line=$sewing_library[$val]; else $sewing_line.=",".$sewing_library[$val];
						}
					}
					else $sewing_line=$sewing_library[$resultRow[csf('sewing_line')]];
             	?>
                 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                    <td width="30"><? echo $i;?></td>
                    <td width="80"><a href="##" onclick="openmypage('<? echo $po_break_down_id ?>','<? echo $item_id ?>','<? echo $action ?>','<? echo $location_id ?>','<? echo $floor_id ?>','<? echo $dateOrLocWise ?>','<? echo $country_id ?>','<? echo $resultRow[csf("production_date")]; ?>','challanPopup')"><? echo change_date_format($resultRow[csf("production_date")]); ?></a></td>
                    <td width="80"><p><? echo $po_array[$resultRow[csf("po_break_down_id")]]; ?></p></td>
                    <td width="80"><? echo $sewing_line; ?></td>
                    <td width="80" align="right"><? echo number_format($resultRow[csf("production_quantity")]); ?>&nbsp;</td>
                    <td width="100"><? echo $knitting_source[$resultRow[csf("production_source")]]; ?></td>
                    <?
                    	$source= $resultRow[csf('production_source')];
					    if($source==3)
						{
							$serving_company= $supplier_library[$resultRow[csf('serving_company')]];
						}
						else
						{
							$serving_company= $company_library[$resultRow[csf('serving_company')]];
						}
					?>
                    <td width=""><p><? echo $serving_company; ?></p></td>
                 </tr>	
                 <?	
				 }
				 else
				 {
             	?>
                 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                    <td width="50"><? echo $i;?></td>
                    <td width="100"><a href="##" onclick="openmypage('<? echo $po_break_down_id ?>','<? echo $item_id ?>','<? echo $action ?>','<? echo $location_id ?>','<? echo $floor_id ?>','<? echo $dateOrLocWise ?>','<? echo $country_id ?>','<? echo $resultRow[csf("production_date")]; ?>','challanPopup')"><? echo change_date_format($resultRow[csf("production_date")]); ?></a></td>
                    <td width="160" align="right"><? echo number_format($resultRow[csf("in_house_cut_qnty")]); ?></td>
                    <td width="160" align="right"><? echo number_format($resultRow[csf("out_bound_cut_qnty")]); ?></td>
                    <?
                    	$source= $resultRow[csf('production_source')];
					    if($source==3)
						{
							$serving_company= $supplier_library[$resultRow[csf('serving_company')]];
						}
						else
						{
							$serving_company= $company_library[$resultRow[csf('serving_company')]];
						}
					?>
                    <td width=""><p><? echo $serving_company; ?></p></td>
                 </tr>	
                 <?	
				 }
				 	
				$total_sewing_quantity+=$resultRow[csf("production_quantity")];
				$total_in_quantity+=$resultRow[csf("in_house_cut_qnty")];
				$total_out_quantity+=$resultRow[csf("out_bound_cut_qnty")];
				$i++;
			}//end foreach 1st
			?>
			</table>
        <table width="500" cellspacing="0" border="1" class="tbl_bottom" rules="all" id="body_bottom" >	
           <?
			if($action==5)
			{
			?>
            	<tfoot class="tbl_bottom">
                     <tr> 
                        <td width="30">&nbsp;</td> 
                        <td width="80">&nbsp;</td> 
                        <td width="80">&nbsp;</td> 
                        <td width="80">Total</td> 
                        <td width="80" id="total_sew_qty"><? echo number_format($total_sewing_quantity); ?>&nbsp;</td>
                        <td width="100">&nbsp;</td>
                        <td>&nbsp;</td> 
                     </tr>
                 </tfoot>
			 <?
			 }
			 else
			 {
			?>
            	<tfoot class="tbl_bottom">
                     <tr> 
                        <td width="50">&nbsp;</td> 
                        <td width="100">Total</td> 
                        <td width="160"><? echo number_format($total_in_quantity); ?> </td>
                        <td width="160"><? echo number_format($total_out_quantity); ?></td>
                        <td width="">&nbsp;</td> 
                     </tr>
                 </tfoot>
			 <?
			 }
			 ?>
			</table>
		</div>
	</div>
	</fieldset>
    <script>
	var action=<? echo $action; ?>;
	if(action==5) setFilterGrid("table_body",-1,tableFilters_sewout);
	</script>
    <?
 exit();
 
}


//---- sewing input-4, iron input-7, finish-8, re_iron input-9-----------popup--------// 
if ($action==4 || $action==7 || $action==8 || $action==9) // popup
{
	 
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	?>
	 <script>
	 var tableFilters_sewin = 
	{
		//col_0: "none",col_1:"none",display_all_text: " -- All --",
		col_operation: { 
			id: ["total_issue_qty"],
			col: [4],
			operation: ["sum"],
			write_method: ["innerHTML"]
		}
 	}
	</script>
    <?
	if($country_id=='') $country_cond=""; else $country_cond=" and country_id='$country_id'";
	
 	?>
    <fieldset>
    <div style="margin-left:60px">
        <table width="500" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1" >
            <thead>
				<? if($action==2){ ?>
                
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Print/ Emb. Issue Date</th>
                        <th width="">Print/ Emb. Issue Qnty</th>
                    </tr>
                
				<? } else if($action==3){ ?>
               
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Print/ Emb. Receive Date</th>
                        <th width="">Print/ Emb. Receive Qnty</th>
                    </tr>
                
				<? } else if($action==4){ ?>
                
                    <tr>
                        <th width="30">Sl.</th>    
                        <th width="70">Sewing Date</th>
                        <th width="80">PO No</th>
                        <th width="80">Sewing Line</th>
                        <th width="80">Sewing Qty</th>
                        <th width="">Source</th>
                    </tr>
                <? } else if($action==7){ ?>
                
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Iron Output Date</th>
                        <th width="">Iron Output Qnty</th>
                    </tr>
                <? } else if($action==8){ ?>
                
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Finish Date</th>
                        <th width="">Finish Qty</th>
                    </tr>
                <? } else if($action==9){ ?>
                    <tr>
                        <th width="50">Sl.</th>    
                        <th width="200">Iron Output Date</th>
                        <th width="">Re-Iron Output Qty</th>
                    </tr>
               <? } ?> 
            </thead>
        </table>
        <div style="max-height:425px; overflow-y:scroll; width:518px;" id="scroll_body">
            <table width="500" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_body" >
            <?
				$po_array=return_library_array( "select id,po_number from  wo_po_break_down", "id", "po_number");
				$sewing_library=return_library_array( "select id,line_name from  lib_sewing_line", "id", "line_name");
				$prod_reso_arr=return_library_array( "select id, line_number from prod_resource_mst",'id','line_number');
             $total_quantity=0;
             $i=1;
			 $location="";$floor="";
			 if($dateOrLocWise==2 || $dateOrLocWise==4) // only for location floor and line wise
			 {
				 if($location_id!="") $location=" and location=$location_id";
				 if($floor_id!="") $floor=" and floor_id=$floor_id";
			 }
			 if ($action==9)
			 {
				 $sql=sql_select("select production_date, sum(re_production_qty) as production_quantity	  
				  from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and re_production_qty!=0 and item_number_id=$item_id and status_active=1 and is_deleted=0 and production_type=7 $location $floor $country_cond group by production_date");
			 }
			 else if ($action==4)
			 {
				 $sql=sql_select("select po_break_down_id,production_date,prod_reso_allo,sewing_line,production_source,sum(production_quantity) as production_quantity
				  from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and status_active=1 and is_deleted=0 and production_type=$action $location $floor $country_cond group by po_break_down_id,production_date,prod_reso_allo,sewing_line,production_source");
			 }
			 else
			 {
				 $sql=sql_select("select production_date,sum(production_quantity) as production_quantity
				  from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and status_active=1 and is_deleted=0 and production_type=$action $location $floor $country_cond group by production_date"); 
			 }
 
            foreach($sql as $resultRow)
            {
                 if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				 if ($action==4)
				 {
					 $sewing_line='';
					if($resultRow[csf('prod_reso_allo')]==1)
					{
						$line_number=explode(",",$prod_reso_arr[$resultRow[csf('sewing_line')]]);
						foreach($line_number as $val)
						{
							if($sewing_line=='') $sewing_line=$sewing_library[$val]; else $sewing_line.=",".$sewing_library[$val];
						}
					}
					else $sewing_line=$sewing_library[$resultRow[csf('sewing_line')]];
             	?>
                     <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                        <td width="30"><? echo $i;?></td>
                        <td width="70" align="center"><? echo change_date_format($resultRow[csf("production_date")]); ?></td>
                        <td width="80" align="center"><p><? echo $po_array[$resultRow[csf("po_break_down_id")]]; ?></p></td>
                        <td width="80" align="center"><? echo $sewing_line; ?></td>
                        <td width="80" align="right"><? echo number_format($resultRow[csf("production_quantity")],0); ?>&nbsp;</td>
                        <td><? echo $knitting_source[$resultRow[csf("production_source")]]; ?></td>
                     </tr>	
                 <?	
				 }
				 else
				 {
             	?>
                 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                    <td width="50"><? echo $i;?></td>
                    <td width="200" align="right"><? echo change_date_format($resultRow[csf("production_date")]); ?></td>
                    <td width="" align="right"><? echo number_format($resultRow[csf("production_quantity")],0); ?>&nbsp;</td>
                 </tr>	
                 <?	
				 }
                    $total_quantity+=$resultRow[csf("production_quantity")];
            	 	$i++;
            
        }//end foreach 1st
        ?>
        </table>
        <table width="500" cellspacing="0" border="1" class="tbl_bottom" rules="all" id="body_bottom" >
        	<?
			if ($action==4)
			{
			?>
                 <tr> 
                    <td width="30">&nbsp;</td>
                    <td width="70">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="80">Total</td> 
                    <td width="80" id="total_issue_qty"><? echo number_format($total_quantity,0); ?>&nbsp;</td>
                    <td>&nbsp;</td>
                 </tr>
             <?
			}
			else
			{
			?>
                 <tr> 
                    <td width="50">&nbsp;</td> 
                    <td width="200">Total</td> 
                    <td><? echo number_format($total_quantity,0); ?>&nbsp;</td>
                 </tr>
             <?
			}
			 ?>
         </table>
       </div>
     </div>
     </fieldset>
     <script>
	var action=<? echo $action; ?>;
	
	//if (action==4) setFilterGrid("tableFilters_sewin",-1);
	if(action==4) setFilterGrid("table_body",-1,tableFilters_sewin);
	
	</script>
    <?
 	
 exit();
 
}



//--print/emb issue-2,print/emb receive-3,
if ($action==2 || $action==3)
{
	 
	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,1,1);
	
	if($country_id=='') $country_cond=""; else $country_cond=" and country_id='$country_id'";
	$emple_type=$location_id;
	if($emple_type==1) $hedding="Pringing";
	if($emple_type==2) $hedding="Embroidery";
	if($emple_type==3) $hedding="Wash";
	if($emple_type==4) $hedding="Special Work";
 	?>
    <div id="data_panel" align="center" style="width:100%">
         <script>
		 	function new_window()
			 {
				var w = window.open("Surprise", "#");
				var d = w.document.open();
				d.write(document.getElementById('details_reports').innerHTML);
				d.close();
			 }
          </script>
 	<input type="button" value="Print" id="print" class="formbutton" style="width:100px;" onclick="new_window()" />
 	</div>
    <div id="details_reports">
        <table width="400" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1" >
            <thead>
                   
                 <? if ($action==2) { ?>  
                   <tr>
                        <th width="30" rowspan="2">Sl.</th>    
                        <th width="80" rowspan="2">Date</th>
                        <th colspan="3"><? echo $hedding; ?> &nbsp; Issue</th>
                        
                    </tr> 
                 <? } else {?>
                 	<tr>
                        <th width="30" rowspan="2">Sl.</th>    
                        <th width="80" rowspan="2">Date</th>
                        <th colspan="3"><? echo $hedding; ?> &nbsp; Receive</th>
                       
                    </tr> 
                 <? } ?>   
                    
                    <tr>
                      
                      <th width="70">In-house</th>
                      <th width="70">Outside</th>
                      <th width="80">Embl. Company</th>
                      
                    
                    </tr>
            </thead>
        </table>
        <div style="max-height:425px; overflow-y:scroll; width:420px;" id="scroll_body">
            <table cellspacing="0" border="1" class="rpt_table"  width="399" rules="all" id="table_body" >
            <?
			$company_library=return_library_array( "select id,company_short_name from lib_company", "id", "company_short_name" );
 			$supplier_library=return_library_array( "select id,short_name from  lib_supplier", "id", "short_name" );	
 			 
			$sql = sql_select("SELECT production_date,production_source,serving_company,
						SUM(CASE WHEN production_source =1 AND embel_name=$emple_type THEN production_quantity ELSE 0 END) AS prod11,  
						SUM(CASE WHEN production_source =3 AND embel_name=$emple_type THEN production_quantity ELSE 0 END) AS prod31  
 					FROM
						pro_garments_production_mst 
					WHERE 
						status_active=1 and is_deleted=0 and production_type=$action and po_break_down_id in ($po_break_down_id) and item_number_id=$item_id $country_cond
					GROUP BY production_date,production_source,serving_company");
			// echo $sql; die;
			
		   	$printing_in_qnty=0;$emb_in_qnty=0;$wash_in_qnty=0;$special_in_qnty=0;
			$printing_out_qnty=0;$emb_out_qnty=0;$wash_out_qnty=0;$special_out_qnty=0;
			$dataArray=array();$companyArray=array();
            $i=1;
			foreach($sql as $resultRow)
            {
                 if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				 
				 if($resultRow[csf('production_source')]==3)
					$serving_company= $supplier_library[$resultRow[csf('serving_company')]];
				else
					$serving_company= $company_library[$resultRow[csf('serving_company')]];
				$td_count = 2;	
             	?>
                 <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                    <td width="30"><? echo $i;?></td>
                    <td width="80" align="center"><? echo change_date_format($resultRow[csf("production_date")]); ?></td>
                    
                    <td width="70" align="right"><? if($resultRow[csf('production_source')]==1){ echo $resultRow[csf("prod11")];$printing_in_qnty+=$resultRow[csf("prod11")];}else echo "0"; ?></td>
                    <td width="70" align="right"><? if($resultRow[csf('production_source')]==3){ echo $resultRow[csf("prod31")];$printing_out_qnty+=$resultRow[csf("prod31")];}else echo "0"; ?></td>
                    <td width="80"><p>&nbsp;<? if($resultRow[csf('prod11')]>0 || $resultRow[csf('prod31')]>0) echo $serving_company; ?></p></td>
                    <? 
					$companyArray[$serving_company]=$serving_company;
					$dataArray[1][$serving_company]+=$resultRow[csf("prod11")]+$resultRow[csf("prod31")] ?>
                  </tr> 
 				 <?		
             	$i++;
            
        }//end foreach 1st
        ?>
        		<tfoot>
                    <tr>
                       <th align="right" colspan="2">Grand Total</th>
                       <th align="right"><? echo $printing_in_qnty; ?></th>
                       <th align="right"><? echo $printing_out_qnty; ?></th>
                       <th align="right">&nbsp;</th>
                       
                     </tr>
               </tfoot>      
        </table>
       </div>
     
     
     
 </div>    
    
<?
  exit();
 
}



//cutting-1,sewing ouput-5--------------------popup-----------//
if ($action=="challanPopup") 
{
 	extract($_REQUEST);
 	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode,'','');
	
	if($country_id=='') $country_cond=""; else $country_cond=" and country_id='$country_id'";
	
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
			document.getElementById('scroll_body').style.maxHeight="260px";
		}	
		
	</script>
    <div style="width:530px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>
    <fieldset style="width:530px; margin-left:5px">
        <div id="report_container">
            <table width="500" cellspacing="0" border="1" class="rpt_table" rules="all" id="table_header_1" >
                <thead>
                    <th width="50">Sl.</th>    
                    <th width="150">Production Date</th>
                    <th width="160">Challan No</th>
                    <th>Quantity</th>
                </thead>
            </table>
            <div style="max-height:260px; overflow-y:scroll; width:520px;" id="scroll_body">
                <table cellspacing="0" border="1" class="rpt_table" width="500" rules="all" id="table_body" >
                <?
					 $i=1; $total_quantity=0; $location="";$floor="";
					 if($dateOrLocWise==2 || $dateOrLocWise==4) // only for location floor and line wise
					 {
						 if($location_id!="") $location=" and location=$location_id";
						 if($floor_id!="") $floor=" and floor_id=$floor_id";
					 }
					 
					 $sql=sql_select("select production_date, challan_no, SUM(production_quantity) as production_quantity from pro_garments_production_mst where po_break_down_id in ($po_break_down_id) and item_number_id=$item_id and production_type=$prod_type and status_active=1 and production_date='$prod_date' $location $floor $country_cond group by production_date, challan_no");
					foreach($sql as $resultRow)
					{
						if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
                    ?>
                         <tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                            <td width="50"><? echo $i;?></td>
                            <td width="150" align="center"><? echo change_date_format($resultRow[csf("production_date")]); ?></td>
                            <td width="160"><? echo $resultRow[csf("challan_no")]; ?>&nbsp;</td>
                            <td align="right" style="padding-right:2px"><? echo number_format($resultRow[csf("production_quantity")]); ?></td>
                         </tr>	
                        <?	
                        $total_sewing_quantity+=$resultRow[csf("production_quantity")];
                        $i++;
                    }
                    ?>
                   <tfoot class="tbl_bottom">
                        <td>&nbsp;</td> 
                        <td>&nbsp;</td> 
                        <td align="right">Total</td> 
                        <td align="right" style="padding-right:2px"><? echo number_format($total_sewing_quantity); ?></td>
					</tfoot>
                </table>
            </div>
        </div>
	</fieldset>
    <?
 exit();
 
}


?>