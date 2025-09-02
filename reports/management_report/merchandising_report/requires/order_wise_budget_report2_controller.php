<?
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../../../includes/common.php');
require_once('../../../../includes/class.reports.php');
require_once('../../../../includes/class.yarns.php');
require_once('../../../../includes/class.conversions.php');
require_once('../../../../includes/class.emblishments.php');
require_once('../../../../includes/class.commisions.php');
require_once('../../../../includes/class.commercials.php');
require_once('../../../../includes/class.others.php');
require_once('../../../../includes/class.trims.php');
require_once('../../../../includes/class.washes.php');


$_SESSION['page_permission']=$permission;
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name");
$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name");
//$item_library=return_library_array( "select id, item_name from lib_item_group", "id", "item_name"  );
//$yarn_count_library=return_library_array( "select id, yarn_count from lib_yarn_count", "id", "yarn_count");
//$order_arr=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");
//$approve_arr=return_library_array( "select job_no, approved from wo_pre_cost_mst", "job_no", "approved");

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$costing_per_arr=return_library_array( "select job_no, costing_per from wo_pre_cost_mst",'job_no','costing_per');
	$report_type=str_replace("'","",$reporttype);
	$company_name=str_replace("'","",$cbo_company_name);
	$season=str_replace("'","",$txt_season);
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
		$buyer_id_cond=" and a.buyer_name=$cbo_buyer_name";//.str_replace("'","",$cbo_buyer_name)
	}

	$cbo_year=str_replace("'","",$cbo_year);
	if($db_type==0)
	{
		if(trim($cbo_year)!=0) $year_cond=" and YEAR(a.insert_date)=$cbo_year"; else $year_cond="";
	}
	else if($db_type==2)
	{
		$year_field_con=" and to_char(a.insert_date,'YYYY')";
		if(trim($cbo_year)!=0) $year_cond=" $year_field_con=$cbo_year"; else $year_cond="";
	}
	
	$order_status_id=str_replace("'","",$cbo_order_status);
	$order_status_cond='';
	if($order_status_id==0)
	{
		$order_status_cond=" and b.is_confirmed in(1,2)";
	}
	else if($order_status_id!=0)
	{
		$order_status_cond=" and b.is_confirmed=$order_status_id";	
	}

	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	
	$date_cond='';
	if(str_replace("'","",$cbo_search_date)==1)
	{
		if(str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
		{
			if($db_type==0)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
			}
			else if($db_type==2)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
			}
			$date_cond=" and b.pub_shipment_date between '$start_date' and '$end_date'";
			$date_max_profit=" and applying_period_to_date between '$start_date' and '$end_date'";
		}
	}
	else if(str_replace("'","",$cbo_search_date)==2)
	{
		if(str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
		{
			if($db_type==0)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
			}
			else if($db_type==2)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
			}
			$date_cond=" and b.po_received_date between '$start_date' and '$end_date'";
			$date_max_profit=" and applying_period_to_date between '$start_date' and '$end_date'";
		}//applying_period_date,applying_period_to_date
	}
	else if(str_replace("'","",$cbo_search_date)==3)// PO Insert Date
	{
		if(str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
		{
			if($db_type==0)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
				$date_cond=" and b.insert_date between '".$start_date."' and '".$end_date." 23:59:59'";
			}
			else if($db_type==2)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
				$date_cond=" and b.insert_date between '".$start_date."' and '".$end_date." 11:59:59 PM'";
			}
			$date_max_profit=" and applying_period_to_date between '$start_date' and '$end_date'";
		}//applying_period_date,applying_period_to_date
	}
		
	$job_no=str_replace("'","",$txt_job_no);
	//echo $job_no;die;
	if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ($job_no) ";
	if($season=="") $season_cond=""; else $season_cond=" and a.season in('".implode("','",explode(",",$season))."')";
	
	$order_no=str_replace("'","",$txt_order_id);
	$order_num=str_replace("'","",$txt_order_no);
	if(str_replace("'","",$txt_order_id)!="" && str_replace("'","",$txt_order_id)!=0) $order_id_cond_trans=" and b.id in ($order_no)";
	else if ($order_num=="") $order_no_cond=""; else $order_no_cond=" and  b.po_number in ('$order_num') ";
	if($report_type==5)
	{
		
			$style1="#E9F3FF"; 
			$style="#FFFFFF";
				
			$asking_profit_arr=array();  $actual_shipout_arr=array();
			
		
			
			$asking_profit=sql_select("select id,company_id,asking_profit,max_profit from lib_standard_cm_entry where status_active=1 and is_deleted=0 $date_max_profit");
			foreach($asking_profit as $ask_row )
			{
				$asking_profit_arr[$ask_row[csf('company_id')]]['asking_profit']=$ask_row[csf('asking_profit')];
				$asking_profit_arr[$ask_row[csf('company_id')]]['max_profit']=$ask_row[csf('max_profit')];
			} //var_dump($asking_profit_arr);
			
			
			$act_ahip_arr=sql_select("select po_break_down_id, sum(ex_factory_qnty) as shipout_qty from  pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id");// quotation_id='$data'
			foreach($act_ahip_arr as $row)
			{
				$actual_shipout_arr[$row[csf('po_break_down_id')]]['shipout_qty']=$row[csf('shipout_qty')];
			}
			
			$financial_para=array();
			$sql_std_para=sql_select("select interest_expense,income_tax,cost_per_minute from lib_standard_cm_entry where company_id=$company_name and status_active=1 and	is_deleted=0 and interest_expense>0 and income_tax>0 order by id");	
			foreach($sql_std_para as $sql_std_row)
			{
				$financial_para[csf('interest_expense')]=$sql_std_row[csf('interest_expense')];
				$financial_para[csf('income_tax')]=$sql_std_row[csf('income_tax')];
				$financial_para[csf('cost_per_minute')]=$sql_std_row[csf('cost_per_minute')];
			}
		ob_start();
		?>
	<br/>   
	<fieldset>	
        <table width="3900">
            <tr class="form_caption">
                <td colspan="39" align="center"><strong>Order Wise Budget On Shipout Report</strong></td>
            </tr>
            <tr class="form_caption">
                <td colspan="39" align="center"><strong><? echo $company_library[$company_name]; ?></strong></td>
            </tr>
        </table>
        <table class="rpt_table" width="3905" cellpadding="0" cellspacing="0" border="1" rules="all">
            <thead>
                <tr>
                    <th width="35" rowspan="2">SL</th>
                    <th width="120" rowspan="2">Buyer</th>
                    <th width="100" rowspan="2">Job</th>
                    <th width="110" rowspan="2">Style Ref.</th>
                    <th width="100" rowspan="2">Order No</th>
                    <th width="100" rowspan="2">Order Qty(Pcs)</th>
                    <th width="80" rowspan="2">File No</th>
                    <th width="80" rowspan="2">Internal Ref: No</th>
                    <th width="100" rowspan="2">Actual Shipment Qty(Pcs)</th>
                    <th width="110" rowspan="2">Particulars</th>
                    <th width="100" rowspan="2">Gross FOB Value</th>
                    <th width="100" rowspan="2">Less Commission</th>
                    <th width="100" rowspan="2">Net FOB Value</th>
                    <th width="100" rowspan="2">Less Cost Of Material & Service</th>
                    <th width="100" rowspan="2">Yarn Cost</th>
                    <th width="100" rowspan="2">Conversion Cost</th>
                    <th colspan="8">Conversion Cost(Dyeing & Finishing)</th>
                    <th width="100" rowspan="2">Trims Cost</th>
                    <th width="100" rowspan="2">Embellishment Cost</th>
                    <th colspan="3">Embell. Cost</th>
                    <th width="100" rowspan="2">Other Direct Exp.</th>
                    <th width="100" rowspan="2">Contribution /Value Additions</th>
                    <th width="100" rowspan="2">Less CM Cost</th>
                    <th width="100" rowspan="2">Gross Profit/Loss Cost</th>
                    <th width="100" rowspan="2">Less Commercial Cost</th>
                    <th width="100" rowspan="2">Less Operating Exp.</th>
                    <th width="100" rowspan="2">Operation Profit/Loss</th>
                    <th width="100" rowspan="2">Less Deprecation & Amortization</th>
                    <th width="100" rowspan="2">Less Interest</th>
                    <th width="100" rowspan="2">Less Income Tex</th>
                    <th rowspan="2">Net Profit</th>
                </tr>
                <tr>
                	 <th width="100">Knitting Cost</th>
                      <th width="100">Dyeing Cost</th>
                      <th width="100">Yarn Dyed Cost</th>
					  <th width="100">AOP Cost</th>
                      <th width="100">Heat Setting</th>
                      <th width="100">Finishing Cost</th>
                      <th width="100">Washing Cost</th>
                      <th width="100">Other Cost</th>
                      
                      <th width="80">Printing</th>
                      <th width="85">Embroidery</th>
                      <th width="80">Special Works</th>
                </tr>
            </thead>
        </table>
        <div style="width:3925px; max-height:250px; overflow-y:scroll" id="scroll_body">
        <table class="rpt_table" width="3905" cellpadding="0" cellspacing="0" border="1" rules="all" id="table_body">
        <? 
        	$i=1;$total_order_value=0;$total_commission_cost=0;$total_net_fob_value=0;$total_yarn_costing=0;$total_tot_conversion_cost=0;$total_tot_trim_cost=0;
			$total_tot_embell_cost=0;$total_cost_of_material_service=0;$total_other_direct_expenses=0;$total_contribution_value=0;$total_cm_cost=0;			  	
			$total_gross_profit=0;$total_tot_commercial_cost=0;$total_operating_expense=0;$total_operating_profit=0;$total_depreciation_amortization=0;	
			$total_interest_expense=0;$total_income_tax=0;$total_net_profit=0;
					$total_pro_order_value=0; $total_pro_commission_cost=0;$total_pro_net_fob_value=0;$total_pro_cost_of_material_service=0;$total_pro_yarn_costing=0;$total_pro_conversion_cost=0;$total_pro_knit_cost=0;$total_pro_fabric_dyeing_cost=0;
		$total_pro_yarn_dyed_cost=0;$total_pro_heat_setting_cost=0;$total_pro_fabric_finish=0;$total_pro_washing_cost=0;$total_pro_all_over_cost=0;$total_pro_other_cost_conv=0;$total_pro_trim_cost=0;$total_pro_embell_cost=0;
		$total_pro_print_cost=0;$total_pro_embroidery_cost=0;$total_pro_special_cost=0;
		$total_pro_other_direct_expenses=0;$total_pro_contribution_value=0;$total_pro_cm_cost=0;$total_pro_gross_profit=0;$total_pro_tot_commercial_cost=0;$total_pro_operating_expense=0;$total_pro_operating_profit=0;
		$total_pro_depreciation_amortization=0;$total_pro_interest_expense=0;$total_pro_income_tax=0;$total_pro_net_profit=0;
						//Total Variance %
		$total_per_order_value=0; $total_pro_commission_cost=0;$total_per_net_fob_value=0;$total_per_cost_of_material_service=0;$total_per_yarn_costing=0;$total_per_conversion_cost=0;$total_per_trim_cost=0;
		$total_per_embell_cost=0;$total_per_other_direct_expenses=0;$total_per_contribution_value=0;
		$total_per_cm_cost=0;$total_per_gross_profit=0;$total_per_tot_commercial_cost=0;$total_per_operating_expense=0;$total_per_operating_profit=0;$total_per_depreciation_amortization=0;$total_per_interest_expense=0;$total_per_income_tax=0;$total_per_net_profit=0;$total_actual_shipout_val=0; $total_actual_commission_cost=0;
		$total_actual_net_fob_value=0;$total_actual_cost_of_material_service=0;
		$total_actual_yarn_costing=0;$total_actual_conversion_cost=0;$total_actual_tot_knit_cost=0;$total_actual_fabric_dyeing_cost=0;$total_actual_yarn_dyed_cost=0;
		$total_actual_all_over_cost=0;	$total_actual_heat_setting_cost=0;$total_actual_fabric_finish=0;
		$total_actual_washing_cost=0;$total_actual_other_cost_conv=0;
		$total_actual_trim_cost=0;$total_actual_embell_cost=0;
		$total_actual_print_cost=0;$total_actual_embroidery_cost=0;$total_actual_special_cost=0;$total_actual_other_direct_expenses=0;$total_actual_contribution_value=0;$total_actual_cm_cost=0;
		$total_actual_gross_profit=0;$total_actual_tot_commercial_cost=0;
		$total_actual_operating_expense=0;$total_actual_operating_profit=0;$total_actual_depreciation_amortization=0;
		$total_actual_interest_expense=0;$total_actual_income_tax=0;$total_actual_net_profit=0;
			 $sql="select a.job_no_prefix_num, a.job_no, a.buyer_name, a.style_ref_no, a.avg_unit_price, a.total_set_qnty as ratio, b.id as po_id, b.po_number, b.po_quantity, b.plan_cut, b.unit_price, b.shiping_status, b.grouping, b.file_no, b.po_total_price from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name='$company_name' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $date_cond $buyer_id_cond  $year_cond $job_no_cond $order_id_cond_trans $order_no_cond $order_status_cond $season_cond order by b.id ";// and b.shiping_status=3
        	//echo $sql;//die;
        	$result=sql_select($sql);
        	$tot_rows=count($result);
			
			$JobArr=array();
			foreach($result as $result_sql_budget_row){
				$JobArr[]=$result_sql_budget_row[csf('job_no')];
			}
             $yarn= new yarn($JobArr,'job');
			$yarn_costing_arr=$yarn->getOrderWiseYarnAmountArray();
			$yarn_des_data=$yarn->getCountCompositionAndTypeWiseYarnQtyAndAmountArray();
			$yarn->unsetDataArray();
			
			$conversion= new conversion($JobArr,'job');
			$conversion_costing_arr=$conversion->getAmountArray_by_order();
			$conversion_costing_arr_process=$conversion->getAmountArray_by_orderAndProcess();
			$conversion->unsetDataArray();
			$trims= new trims($JobArr,'job');
			$trims_costing_arr=$trims->getAmountArray_by_order();
			$trims->unsetDataArray();
			$emblishment= new emblishment($JobArr,'job');
			$emblishment_costing_arr=$emblishment->getAmountArray_by_order();
			$emblishment_costing_arr_name=$emblishment->getAmountArray_by_orderAndEmbname();
			$emblishment->unsetDataArray();
			$other= new other($JobArr,'job');
			$other_costing_arr=$other->getAmountArray_by_order();
			$other->unsetDataArray();
			$commercial= new commercial($JobArr,'job');
			$commercial_costing_arr=$commercial->getAmountArray_by_order();
			$commercial->unsetDataArray();
			$commission= new commision($JobArr,'job');
			$commission_costing_arr=$commission->getAmountArray_by_orderAndItemid();
			$commission->unsetDataArray();
			
			$wash= new wash($JobArr,'job');
			//$emblishment_costing_arr=$emblishment->getAmountArray_by_order();
			$emblishment_costing_arr_name=$wash->getAmountArray_by_orderAndEmbname();
			$wash->unsetDataArray();
			
			
			
        	foreach($result as $row)
        	{
        		if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				
				$dzn_qnty=0;
				$costing_per_id=$costing_per_arr[$row[csf('job_no')]];//$fabriccostArray[$row[csf('job_no')]]['costing_per_id'];
				if($costing_per_id==1) $dzn_qnty=12;
				else if($costing_per_id==3) $dzn_qnty=12*2;
				else if($costing_per_id==4) $dzn_qnty=12*3;
				else if($costing_per_id==5) $dzn_qnty=12*4;
				else $dzn_qnty=1;
				
				$dzn_qnty_yarn=$dzn_qnty*$row[csf('ratio')];
				$dzn_qnty=$dzn_qnty*$row[csf('ratio')];
				$order_qty_pcs=$row[csf('po_quantity')]*$row[csf('ratio')];
				$plan_cut_qnty=$row[csf('plan_cut')]*$row[csf('ratio')];
				
				$order_value=$row[csf('po_total_price')];//$row[csf('po_quantity')]*$row[csf('avg_unit_price')];
				$gross_fob_value=$row[csf('po_total_price')];//$row[csf('po_quantity')]*$row[csf('avg_unit_price')];
				$actual_shipout_qty=$actual_shipout_arr[$row[csf('po_id')]]['shipout_qty'];
				$actual_shipout_val=$actual_shipout_qty*$row[csf('unit_price')];
				
				$foreign=$commission_costing_arr[$row[csf('po_id')]][1];//($commission_array[$row[csf('job_no')]]['foreign']/$dzn_qnty)*$order_qty_pcs;
				$local=$commission_costing_arr[$row[csf('po_id')]][2];//($commission_array[$row[csf('job_no')]]['local']/$dzn_qnty)*$order_qty_pcs;
				$commission_cost=$foreign+$local;
				$net_fob_value=$gross_fob_value-$commission_cost;
				
				$kniting_cost=$knit_arr[$row[csf('job_no')]]['knit']+$knit_arr[$row[csf('job_no')]]['weaving']+$knit_arr[$row[csf('job_no')]]['collar_cuff']+$knit_arr[$row[csf('job_no')]]['feeder_stripe'];
				$tot_knit_cost=$conversion_costing_arr_process[$row[csf('po_id')]][1]+$conversion_costing_arr_process[$row[csf('po_id')]][2]+$conversion_costing_arr_process[$row[csf('po_id')]][3];//($kniting_cost/$dzn_qnty)*$plan_cut_qnty;
				//$fabric_dyeing_cost=($knit_arr[$row[csf('job_no')]]['fabric_dyeing']/$dzn_qnty)*$plan_cut_qnty;
				$fabric_dyeingCost1=$conversion_costing_arr_process[$row[csf('po_id')]][25];
				$fabric_dyeingCost2=$conversion_costing_arr_process[$row[csf('po_id')]][31];
				$fabric_dyeingCost3=$conversion_costing_arr_process[$row[csf('po_id')]][32];
				$fabric_dyeingCost4=$conversion_costing_arr_process[$row[csf('po_id')]][60];
				$fabric_dyeingCost5=$conversion_costing_arr_process[$row[csf('po_id')]][61];
				$fabric_dyeingCost6=$conversion_costing_arr_process[$row[csf('po_id')]][62];
				$fabric_dyeingCost7=$conversion_costing_arr_process[$row[csf('po_id')]][63];
				$fabric_dyeingCost8=$conversion_costing_arr_process[$row[csf('po_id')]][72];
				$fabric_dyeingCost9=$conversion_costing_arr_process[$row[csf('po_id')]][80];
				$fabric_dyeingCost10=$conversion_costing_arr_process[$row[csf('po_id')]][81];
				$fabric_dyeingCost11=$conversion_costing_arr_process[$row[csf('po_id')]][84];
				$fabric_dyeingCost12=$conversion_costing_arr_process[$row[csf('po_id')]][85];
				$fabric_dyeingCost13=$conversion_costing_arr_process[$row[csf('po_id')]][86];
				$fabric_dyeingCost14=$conversion_costing_arr_process[$row[csf('po_id')]][87];
				$fabric_dyeingCost15=$conversion_costing_arr_process[$row[csf('po_id')]][38];
				$fabric_dyeingCost16=$conversion_costing_arr_process[$row[csf('po_id')]][74];
				$fabric_dyeingCost17=$conversion_costing_arr_process[$row[csf('po_id')]][78];
				$fabric_dyeingCost18=$conversion_costing_arr_process[$row[csf('po_id')]][79];
				
				$fabric_dyeing_cost=$fabric_dyeingCost1+$fabric_dyeingCost2+$fabric_dyeingCost3+$fabric_dyeingCost4+$fabric_dyeingCost5+$fabric_dyeingCost6+$fabric_dyeingCost7+$fabric_dyeingCost8+$fabric_dyeingCost9+$fabric_dyeingCost10+$fabric_dyeingCost11+$fabric_dyeingCost12+$fabric_dyeingCost13+$fabric_dyeingCost14+$fabric_dyeingCost15+$fabric_dyeingCost16+$fabric_dyeingCost17+$fabric_dyeingCost18;
					
				$yarn_dyed_cost=$conversion_costing_arr_process[$row[csf('po_id')]][30];
				$aop_cost1=$conversion_costing_arr_process[$row[csf('po_id')]][35];
				$aop_cost2=$conversion_costing_arr_process[$row[csf('po_id')]][36];
				$aop_cost3=$conversion_costing_arr_process[$row[csf('po_id')]][37];
				//($knit_arr[$row[csf('job_no')]]['yarn_dyeing']/$dzn_qnty)*$plan_cut_qnty;
				$heat_setting_cost=$conversion_costing_arr_process[$row[csf('po_id')]][33];//($knit_arr[$row[csf('job_no')]]['heat']/$dzn_qnty)*$plan_cut_qnty;
				$fabricFinish1=$conversion_costing_arr_process[$row[csf('po_id')]][34];
				$fabricFinish2=$conversion_costing_arr_process[$row[csf('po_id')]][65];
				$fabricFinish3=$conversion_costing_arr_process[$row[csf('po_id')]][66];
				$fabricFinish4=$conversion_costing_arr_process[$row[csf('po_id')]][67];
				$fabricFinish5=$conversion_costing_arr_process[$row[csf('po_id')]][68];
				$fabricFinish6=$conversion_costing_arr_process[$row[csf('po_id')]][69];
				$fabricFinish7=$conversion_costing_arr_process[$row[csf('po_id')]][70];
				$fabricFinish8=$conversion_costing_arr_process[$row[csf('po_id')]][71];
				$fabricFinish9=$conversion_costing_arr_process[$row[csf('po_id')]][73];
				$fabricFinish10=$conversion_costing_arr_process[$row[csf('po_id')]][75];
				$fabricFinish11=$conversion_costing_arr_process[$row[csf('po_id')]][77];
				$fabricFinish12=$conversion_costing_arr_process[$row[csf('po_id')]][76];
				$fabricFinish13=$conversion_costing_arr_process[$row[csf('po_id')]][77];
				$fabricFinish14=$conversion_costing_arr_process[$row[csf('po_id')]][88];
				$fabricFinish15=$conversion_costing_arr_process[$row[csf('po_id')]][90];
				$fabricFinish16=$conversion_costing_arr_process[$row[csf('po_id')]][91];
				$fabricFinish17=$conversion_costing_arr_process[$row[csf('po_id')]][92];
				$fabricFinish18=$conversion_costing_arr_process[$row[csf('po_id')]][93];
				$fabricFinish19=$conversion_costing_arr_process[$row[csf('po_id')]][100];
				$fabricFinish20=$conversion_costing_arr_process[$row[csf('po_id')]][125];
				$fabricFinish21=$conversion_costing_arr_process[$row[csf('po_id')]][127];
				$fabricFinish22=$conversion_costing_arr_process[$row[csf('po_id')]][128];
				$fabricFinish23=$conversion_costing_arr_process[$row[csf('po_id')]][129];
				
				$fabric_finish=$fabricFinish1+$fabricFinish2+$fabricFinish3+$fabricFinish4+$fabricFinish5+$fabricFinish6+$fabricFinish7+$fabricFinish8+$fabricFinish9+$fabricFinish10+$fabricFinish11+$fabricFinish12+$fabricFinish13+$fabricFinish14+$fabricFinish15+$fabricFinish16+$fabricFinish17+$fabricFinish18+$fabricFinish18+$fabricFinish19+$fabricFinish20+$fabricFinish21+$fabricFinish22+$fabricFinish23;
					
				//$fabric_finish=($knit_arr[$row[csf('job_no')]]['fabric_finish']/$dzn_qnty)*$plan_cut_qnty;
				$washingCost1=$conversion_costing_arr_process[$row[csf('po_id')]][64];
				$washingCost2=$conversion_costing_arr_process[$row[csf('po_id')]][64];
				$washingCost3=$conversion_costing_arr_process[$row[csf('po_id')]][89];
				$washing_cost=$washingCost1+$washingCost2+$washingCost3;	
				//$washing_cost=($knit_arr[$row[csf('job_no')]]['washing']/$dzn_qnty)*$plan_cut_qnty;
				$all_over_cost=$aop_cost1+$aop_cost2+$aop_cost3;//($knit_arr[$row[csf('job_no')]]['all_over']/$dzn_qnty)*$plan_cut_qnty;
				//4,3,2,1,30,35,36,37,64,82,89,33,25,31,32,60,61,62,63,72,80,81,84,85,86,87,38,74,78,79,34,65,66,67,68,69,70,71,73,75,76,77,88,90,91,92,93,100,125,127,128,129;
				$other_cost1=$conversion_costing_arr_process[$row[csf('po_id')]][4];
				$other_cost2=$conversion_costing_arr_process[$row[csf('po_id')]][3];
				$other_cost3=$conversion_costing_arr_process[$row[csf('po_id')]][2];
				$other_cost4=$conversion_costing_arr_process[$row[csf('po_id')]][1];
				$other_cost5=$conversion_costing_arr_process[$row[csf('po_id')]][30];
				$other_cost6=$conversion_costing_arr_process[$row[csf('po_id')]][35];
				$other_cost7=$conversion_costing_arr_process[$row[csf('po_id')]][36];
				$other_cost8=$conversion_costing_arr_process[$row[csf('po_id')]][37];
				$other_cost9=$conversion_costing_arr_process[$row[csf('po_id')]][64];
				$other_cost10=$conversion_costing_arr_process[$row[csf('po_id')]][82];
				$other_cost11=$conversion_costing_arr_process[$row[csf('po_id')]][89];
				$other_cost12=$conversion_costing_arr_process[$row[csf('po_id')]][33];
				$other_cost13=$conversion_costing_arr_process[$row[csf('po_id')]][25];
				$other_cost14=$conversion_costing_arr_process[$row[csf('po_id')]][31];
				$other_cost15=$conversion_costing_arr_process[$row[csf('po_id')]][32];
				$other_cost16=$conversion_costing_arr_process[$row[csf('po_id')]][60];
				$other_cost17=$conversion_costing_arr_process[$row[csf('po_id')]][61];
				$other_cost18=$conversion_costing_arr_process[$row[csf('po_id')]][62];
				$other_cost19=$conversion_costing_arr_process[$row[csf('po_id')]][63];
				$other_cost20=$conversion_costing_arr_process[$row[csf('po_id')]][72];
				$other_cost21=$conversion_costing_arr_process[$row[csf('po_id')]][80];
				$other_cost22=$conversion_costing_arr_process[$row[csf('po_id')]][81];
				$other_cost23=$conversion_costing_arr_process[$row[csf('po_id')]][84];
				$other_cost24=$conversion_costing_arr_process[$row[csf('po_id')]][85];
				$other_cost25=$conversion_costing_arr_process[$row[csf('po_id')]][86];
				$other_cost26=$conversion_costing_arr_process[$row[csf('po_id')]][87];
				$other_cost27=$conversion_costing_arr_process[$row[csf('po_id')]][38];
				$other_cost28=$conversion_costing_arr_process[$row[csf('po_id')]][74];
				$other_cost29=$conversion_costing_arr_process[$row[csf('po_id')]][78];
				$other_cost30=$conversion_costing_arr_process[$row[csf('po_id')]][79];
				$other_cost31=$conversion_costing_arr_process[$row[csf('po_id')]][34];
				$other_cost32=$conversion_costing_arr_process[$row[csf('po_id')]][65];
				$other_cost33=$conversion_costing_arr_process[$row[csf('po_id')]][66];
				$other_cost34=$conversion_costing_arr_process[$row[csf('po_id')]][67];
				$other_cost35=$conversion_costing_arr_process[$row[csf('po_id')]][68];
				$other_cost36=$conversion_costing_arr_process[$row[csf('po_id')]][69];
				$other_cost37=$conversion_costing_arr_process[$row[csf('po_id')]][70];
				$other_cost38=$conversion_costing_arr_process[$row[csf('po_id')]][71];
				$other_cost39=$conversion_costing_arr_process[$row[csf('po_id')]][73];
				$other_cost40=$conversion_costing_arr_process[$row[csf('po_id')]][75];
				$other_cost41=$conversion_costing_arr_process[$row[csf('po_id')]][76];
				$other_cost42=$conversion_costing_arr_process[$row[csf('po_id')]][77];
				
				$other_cost43=$conversion_costing_arr_process[$row[csf('po_id')]][88];
				$other_cost44=$conversion_costing_arr_process[$row[csf('po_id')]][90];
				$other_cost45=$conversion_costing_arr_process[$row[csf('po_id')]][91];
				$other_cost46=$conversion_costing_arr_process[$row[csf('po_id')]][92];
				$other_cost47=$conversion_costing_arr_process[$row[csf('po_id')]][93];
				$other_cost48=$conversion_costing_arr_process[$row[csf('po_id')]][100];
				
				$other_cost49=$conversion_costing_arr_process[$row[csf('po_id')]][125];
				$other_cost50=$conversion_costing_arr_process[$row[csf('po_id')]][127];
				$other_cost50=$conversion_costing_arr_process[$row[csf('po_id')]][128];
				$other_cost51=$conversion_costing_arr_process[$row[csf('po_id')]][129];
				
							
				
				$other_cost_conv=$other_cost1+$other_cost2+$other_cost3+$other_cost4+$other_cost5+$other_cost6+$other_cost7+$other_cost8+$other_cost9+$other_cost10+$other_cost11+$other_cost12+$other_cost13+$other_cost14+$other_cost15+$other_cost16+$other_cost17+$other_cost18+$other_cost19+$other_cost20+$other_cost21+$other_cost22+$other_cost23+$other_cost24+$other_cost25+$other_cost26+$other_cost27+$other_cost28+$other_cost29+$other_cost30+$other_cost31+$other_cost32+$other_cost33+$other_cost34+$other_cost35+$other_cost35+$other_cost36+$other_cost37+$other_cost38+$other_cost39+$other_cost40+$other_cost41+$other_cost42+$other_cost43+$other_cost44+$other_cost45+$other_cost46+$other_cost47+$other_cost48+$other_cost49+$other_cost50+$other_cost51+$other_cost51;//($knit_arr[$row[csf('job_no')]]['other_cost']/$dzn_qnty)*$plan_cut_qnty;
				
				$yarn_costing=$yarn_costing_arr[$row[csf('po_id')]];
				$actual_yarn_costing=($yarn_costing_arr[$row[csf('po_id')]]/$plan_cut_qnty)*$actual_shipout_qty;
				
				$tot_trim_cost= $trims_costing_arr[$row[csf('po_id')]];//$trim_qty_arr[$row[csf('po_id')]];//($fabriccostArray[$row[csf('job_no')]]['trims_cost']/$dzn_qnty)*$order_qty_pcs;
				$print_cost=$emblishment_costing_arr_name[$row[csf('po_id')]][1];//($fab_emb[$row[csf('job_no')]]['print']/$dzn_qnty)*$order_qty_pcs;
				$embroidery_cost=$emblishment_costing_arr_name[$row[csf('po_id')]][2];//($fab_emb[$row[csf('job_no')]]['embroidery']/$dzn_qnty)*$order_qty_pcs;
				$special_cost=$emblishment_costing_arr_name[$row[csf('po_id')]][4];//($fab_emb[$row[csf('job_no')]]['special']/$dzn_qnty)*$order_qty_pcs;
				$tot_embell_cost=$emblishment_costing_arr[$row[csf('po_id')]];//$print_cost+$embroidery_cost+$special_cost;
				
				$freight_cost=$other_costing_arr[$row[csf('po_id')]]['freight']; //$fabriccostArray[$row[csf('job_no')]]['freight']/$dzn_qnty*$order_qty_pcs;
				$inspection=$other_costing_arr[$row[csf('po_id')]]['inspection'];//$fabriccostArray[$row[csf('job_no')]]['inspection']/$dzn_qnty*$order_qty_pcs;
				$certificate_cost=$other_costing_arr[$row[csf('po_id')]]['certificate_pre_cost'];//$fabriccostArray[$row[csf('job_no')]]['certificate_pre_cost']/$dzn_qnty*$order_qty_pcs;
				
				$wash_cost=$emblishment_costing_arr_name[$row[csf('po_id')]][3];//($fab_emb[$row[csf('job_no')]]['wash']/$dzn_qnty)*$order_qty_pcs;
				$currier_cost=$other_costing_arr[$row[csf('po_id')]]['currier_pre_cost'];//$fabriccostArray[$row[csf('job_no')]]['currier_pre_cost']/$dzn_qnty*$order_qty_pcs;
				$lab_test_cost=$other_costing_arr[$row[csf('po_id')]]['lab_test'];//$fabriccostArray[$row[csf('job_no')]]['lab_test']/$dzn_qnty*$order_qty_pcs;
				$other_direct_expenses=$freight_cost+$inspection+$certificate_cost+$currier_cost+$lab_test_cost+$wash_cost;
				
				$tot_conversion_cost=$conversion_costing_arr[$row[csf('po_id')]];//$conv_data[$row[csf('po_id')]]['conv_amount'];//$tot_knit_cost+$fabric_dyeing_cost+$yarn_dyed_cost+$heat_setting_cost+$fabric_finish+$washing_cost+$all_over_cost;
				$cost_of_material_service=$yarn_costing+$tot_conversion_cost+$tot_trim_cost+$tot_embell_cost+$other_direct_expenses;
				
				$contribution_value=$net_fob_value-$cost_of_material_service;
				$cm_cost=$other_costing_arr[$row[csf('po_id')]]['cm_cost'];//$fabriccostArray[$row[csf('job_no')]]['c_cost']/$dzn_qnty*$order_qty_pcs;
				$gross_profit=$contribution_value-$cm_cost;
				$commercial_cost=$fabriccostArray[$row[csf('job_no')]]['comm_cost'];
				$tot_commercial_cost=$commercial_costing_arr[$row[csf('po_id')]];//($commercial_cost/$dzn_qnty)*$order_qty_pcs;
				$operating_expense=$other_costing_arr[$row[csf('po_id')]]['common_oh'];//$fabriccostArray[$row[csf('job_no')]]['common_oh']/$dzn_qnty*$order_qty_pcs;
				$operating_profit=$gross_profit-($tot_commercial_cost+$operating_expense);
				$depreciation_amortization=$other_costing_arr[$row[csf('po_id')]]['depr_amor_pre_cost'];//$fabriccostArray[$row[csf('job_no')]]['depr_amor_cost']/$dzn_qnty*$order_qty_pcs;
				$interest_expense=$net_fob_value*$financial_para[csf('interest_expense')]/100;
				$income_tax=$net_fob_value*$financial_para[csf('income_tax')]/100;
				$net_profit=$operating_profit-($depreciation_amortization+$interest_expense+$income_tax);
				//=========================Actual_shipout========
				$actual_foreign=($commission_costing_arr[$row[csf('po_id')]][1]/$order_qty_pcs)*$actual_shipout_qty;//($commission_array[$row[csf('job_no')]]['foreign']/$dzn_qnty)*$actual_shipout_qty;
				$actual_local=($commission_costing_arr[$row[csf('po_id')]][2]/$order_qty_pcs)*$actual_shipout_qty;//($commission_array[$row[csf('job_no')]]['local']/$dzn_qnty)*$actual_shipout_qty;
				$actual_commission_cost=$actual_foreign+$actual_local;
				$actual_net_fob_value=$actual_shipout_val-$actual_commission_cost;
				
				$actual_knit_cost=($conversion_costing_arr_process[$row[csf('po_id')]][1]/$plan_cut_qnty)*$actual_shipout_qty;//($kniting_cost/$dzn_qnty)*$actual_shipout_qty;
				$actual_fabric_dyeing_cost=($fabric_dyeing_cost/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['fabric_dyeing']/$dzn_qnty)*$actual_shipout_qty;
				$actual_yarn_dyed_cost=($yarn_dyed_cost/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['yarn_dyeing']/$dzn_qnty)*$actual_shipout_qty;
				$actual_heat_setting_cost=($heat_setting_cost/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['heat']/$dzn_qnty)*$actual_shipout_qty;
				$actual_fabric_finish=($fabric_finish/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['fabric_finish']/$dzn_qnty)*$actual_shipout_qty;
				$actual_washing_cost=($washing_cost/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['washing']/$dzn_qnty)*$actual_shipout_qty;
				$actual_all_over_cost=($all_over_cost/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['all_over']/$dzn_qnty)*$actual_shipout_qty;
				$actual_other_cost_conv=($other_cost_conv/$plan_cut_qnty)*$actual_shipout_qty;//($knit_arr[$row[csf('job_no')]]['other_cost']/$dzn_qnty)*$actual_shipout_qty;
				
				//$yarn_cost_percent=($yarn_costing/$total_gross_fob_plancut_value)*100;
				// $trim_qty_arr[$row[csf('po_id')]]
				$actual_trim_cost=($tot_trim_cost/$order_qty_pcs)*$actual_shipout_qty;//($fabriccostArray[$row[csf('job_no')]]['trims_cost']/$dzn_qnty)*$actual_shipout_qty;
				$actual_print_cost=($print_cost/$plan_cut_qnty)*$actual_shipout_qty;//($fab_emb[$row[csf('job_no')]]['print']/$dzn_qnty)*$actual_shipout_qty;
				$actual_embroidery_cost=($embroidery_cost/$plan_cut_qnty)*$actual_shipout_qty;//($fab_emb[$row[csf('job_no')]]['embroidery']/$dzn_qnty)*$actual_shipout_qty;
				$actual_special_cost=($special_cost/$plan_cut_qnty)*$actual_shipout_qty;//($fab_emb[$row[csf('job_no')]]['special']/$dzn_qnty)*$actual_shipout_qty;
				$actual_embell_cost=($tot_embell_cost/$plan_cut_qnty)*$actual_shipout_qty;//$actual_print_cost+$actual_embroidery_cost+$actual_special_cost;
				
				$actual_freight_cost=($freight_cost/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['freight']/$dzn_qnty*$actual_shipout_qty;
				$actual_inspection=($inspection/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['inspection']/$dzn_qnty*$actual_shipout_qty;
				$actual_certificate_cost=($certificate_cost/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['certificate_pre_cost']/$dzn_qnty*$actual_shipout_qty;
				
				$actual_wash_cost=($wash_cost/$plan_cut_qnty)*$actual_shipout_qty;//($fab_emb[$row[csf('job_no')]]['wash']/$dzn_qnty)*$actual_shipout_qty;
				$actual_currier_cost=($currier_cost/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['currier_pre_cost']/$dzn_qnty*$actual_shipout_qty;
				$actual_lab_test_cost=($lab_test_cost/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['lab_test']/$dzn_qnty*$actual_shipout_qty;
				$actual_other_direct_expenses=$actual_freight_cost+$actual_inspection+$actual_certificate_cost+$actual_currier_cost+$actual_lab_test_cost+$actual_wash_cost;
				
				$actual_conversion_cost=($conversion_costing_arr[$row[csf('po_id')]]/$plan_cut_qnty)*$actual_shipout_qty;//$conv_data[$row[csf('po_id')]]['conv_amount'];
				//$actual_knit_cost+$actual_fabric_dyeing_cost+$actual_yarn_dyed_cost+$actual_heat_setting_cost+$actual_fabric_finish+$actual_washing_cost+$actual_all_over_cost;
				$actual_cost_of_material_service=$actual_yarn_costing+$actual_conversion_cost+$actual_trim_cost+$actual_embell_cost+$actual_other_direct_expenses;
				
				$actual_contribution_value=$actual_net_fob_value-$actual_cost_of_material_service;
				$actual_cm_cost=($cm_cost/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['c_cost']/$dzn_qnty*$actual_shipout_qty;
				$actual_gross_profit=$actual_contribution_value-$actual_cm_cost;
				//$actual_commercial_cost=$fabriccostArray[$row[csf('job_no')]]['comm_cost'];
				$actual_tot_commercial_cost=($tot_commercial_cost/$order_qty_pcs)*$actual_shipout_qty;//($commercial_cost/$dzn_qnty)*$actual_shipout_qty;
				$actual_operating_expense=($operating_expense/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['common_oh']/$dzn_qnty*$actual_shipout_qty;
				$actual_operating_profit=$actual_gross_profit-($actual_tot_commercial_cost+$actual_operating_expense);
				$actual_depreciation_amortization=($depreciation_amortization/$order_qty_pcs)*$actual_shipout_qty;//$fabriccostArray[$row[csf('job_no')]]['depr_amor_cost']/$dzn_qnty*$actual_shipout_qty;
				$actual_interest_expense=$actual_net_fob_value*$financial_para[csf('interest_expense')]/100;
				$actual_income_tax=$actual_net_fob_value*$financial_para[csf('income_tax')]/100;
				$actual_net_profit=$actual_operating_profit-($actual_depreciation_amortization+$actual_interest_expense+$actual_income_tax);
				
				$total_order_value+=$order_value; $total_commission_cost+=$commission_cost;
				$total_net_fob_value+=$net_fob_value;
				$total_yarn_costing+=$yarn_costing;
				$total_cost_of_material_service+=$cost_of_material_service;
				$total_tot_conversion_cost+=$tot_conversion_cost;
				
				$total_tot_knit_cost+=$tot_knit_cost;
				$total_fabric_dyeing_cost+=$fabric_dyeing_cost;
				$total_yarn_dyed_cost+=$yarn_dyed_cost;
				$total_all_over_cost+=$all_over_cost;
				$total_heat_setting_cost+=$heat_setting_cost;
				$total_fabric_finish+=$fabric_finish;
				$total_washing_cost+=$washing_cost;
				$total_other_cost_conv+=$other_cost_conv;
				//echo $plan_cut_qnty;
				$total_tot_trim_cost+=$tot_trim_cost;
				$total_tot_embell_cost+=$tot_embell_cost;
				
				$total_print_cost+=$print_cost;
				$total_embroidery_cost+=$embroidery_cost;
				$total_special_cost+=$special_cost;
				
				$total_other_direct_expenses+=$other_direct_expenses;
				$total_contribution_value+=$contribution_value;
				$total_cm_cost+=$cm_cost;
				$total_gross_profit+=$gross_profit;
				$total_tot_commercial_cost+=$tot_commercial_cost;
				$total_operating_expense+=$operating_expense;
				$total_operating_profit+=$operating_profit;
				$total_depreciation_amortization+=$depreciation_amortization;
				$total_interest_expense+=$interest_expense;
				$total_income_tax+=$income_tax;
				$total_net_profit+=$net_profit;
				//Total Actual Achievment
				$total_actual_shipout_val+=$actual_shipout_val; $total_actual_commission_cost+=$actual_commission_cost;
				$total_actual_net_fob_value+=$actual_net_fob_value;
				$total_actual_cost_of_material_service+=$actual_cost_of_material_service;
				$total_actual_yarn_costing+=$actual_yarn_costing;
				$total_actual_conversion_cost+=$actual_conversion_cost;
				
				$total_actual_tot_knit_cost+=$actual_knit_cost;
				$total_actual_fabric_dyeing_cost+=$actual_fabric_dyeing_cost;
				$total_actual_yarn_dyed_cost+=$actual_yarn_dyed_cost;
				$total_actual_all_over_cost+=$actual_all_over_cost;
				$total_actual_heat_setting_cost+=$actual_heat_setting_cost;
				$total_actual_fabric_finish+=$actual_fabric_finish;
				$total_actual_washing_cost+=$actual_washing_cost;
				$total_actual_other_cost_conv+=$actual_other_cost_conv;
				
				$total_actual_trim_cost+=$actual_trim_cost;
				$total_actual_embell_cost+=$actual_embell_cost;
				
				$total_actual_print_cost+=$actual_print_cost;
				$total_actual_embroidery_cost+=$actual_embroidery_cost;
				$total_actual_special_cost+=$actual_special_cost;
				
				
				
				$total_actual_other_direct_expenses+=$actual_other_direct_expenses;
				$total_actual_contribution_value+=$actual_contribution_value;
				$total_actual_cm_cost+=$actual_cm_cost;
				$total_actual_gross_profit+=$actual_gross_profit;
				$total_actual_tot_commercial_cost+=$actual_tot_commercial_cost;
				$total_actual_operating_expense+=$actual_operating_expense;
				$total_actual_operating_profit+=$actual_operating_profit;
				$total_actual_depreciation_amortization+=$actual_depreciation_amortization;
				$total_actual_interest_expense+=$actual_interest_expense;
				$total_actual_income_tax+=$actual_income_tax;
				$total_actual_net_profit+=$actual_net_profit;
				
				?>
                <tr bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i; ?>">
                    <td width="35" rowspan="4"><? echo $i; ?></td>
                    <td width="120" rowspan="4"><p><? echo $buyer_library[$row[csf('buyer_name')]] ?></p></td>
                    <td width="100" rowspan="4"><p><? echo $row[csf('job_no')]; ?></p></td>
                    <td width="110" rowspan="4"><p><? echo  $row[csf('style_ref_no')]; ?></p></td>
                    <td width="100" rowspan="4"><p><? echo $row[csf('po_number')]; ?></p></td>
                    <td width="100" rowspan="4" align="right"><p><? echo number_format($row[csf('po_quantity')],2); ?></p></td>
                    <td width="80" rowspan="4"><p><? echo $row[csf('file_no')]; ?></p></td>
                    <td width="80" rowspan="4"><p><? echo $row[csf('grouping')]; ?></p></td>
                    <td width="100" rowspan="4" align="right"><p><? echo number_format($actual_shipout_qty,2); ?></p></td>
                    <td width="110"><p><strong>Budget Value</strong></p></td>
                    <td width="100" align="right"><p><? echo number_format($order_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($commission_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($net_fob_value,2); ?></p></td>
                    <td width="100" align="right" title="Yarn Costing+Conversion Cost+Trim Cost+Embell Cost+Other Direct Expenses"><p><? echo number_format($cost_of_material_service,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($yarn_costing,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($tot_conversion_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($tot_knit_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($fabric_dyeing_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($yarn_dyed_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($all_over_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($heat_setting_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($fabric_finish,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($washing_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($other_cost_conv,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($tot_trim_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($tot_embell_cost,2); ?></p></td>
                    
                    <td width="80" align="right"><p><? echo number_format($print_cost,2); ?></p></td>
                    <td width="85" align="right"><p><? echo number_format($embroidery_cost,2); ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($special_cost,2); ?></p></td>
                    
                    <td width="100" align="right" title="Freight Cost + Inspection + Certificate Cost+Currier Cost+Lab Test Cost+Wash Cost"><p><? echo number_format($other_direct_expenses,2); ?></p></td>
                    <td width="100" align="right" title=" Net Fob Value-Actual Cost Of Material Service"><p><? echo number_format($contribution_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($cm_cost,2); ?></p></td>
                    <td width="100" align="right" title=" Contribution Value-Actual Cm Cost"><p><? echo number_format($gross_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($tot_commercial_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($operating_expense,2); ?></p></td>
                    <td width="100" align="right" title="Gross Profit-(Actual Tot Commercial Cost+Actual Operating Expense)"><p><? echo number_format($operating_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($depreciation_amortization,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($interest_expense,2); ?></p></td>
                    <td width="100" align="right" title="Net_fob_value*Financial_para/100"><p><? echo number_format($income_tax,2); ?></p></td>
                    <td align="right" title=" operating_profit-(Actual_depreciation_amortization+Actual_interest_expense+Actual_income_tax)"><p><? echo number_format($net_profit,2); ?></p></td>
                </tr>
                <tr>
                	<td width="90"><p><strong>Budget Achivement</strong></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_shipout_val,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_commission_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_net_fob_value,2); ?></p></td>
                    <td width="100" align="right" title="Actual Yarn Costing+Conversion Cost + Trim Cost + Embell Cost + Other Direct Expenses"><p><? echo number_format($actual_cost_of_material_service,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_yarn_costing,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_conversion_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_knit_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_fabric_dyeing_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_yarn_dyed_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_all_over_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_heat_setting_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_fabric_finish,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_washing_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_other_cost_conv,2); ?></p></td>
                
                    <td width="100" align="right"><p><? echo number_format($actual_trim_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_embell_cost,2); ?></p></td>
                    
                    <td width="80" align="right"><p><? echo number_format($actual_print_cost,2); ?></p></td>
                    <td width="85" align="right"><p><? echo number_format($actual_embroidery_cost,2); ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($actual_special_cost,2); ?></p></td>
                    
                    <td width="100" align="right" title="Freight Cost + Inspection + Certificate Cost+Currier Cost+Lab Test Cost+Wash Cost"><p><? echo number_format($actual_other_direct_expenses,2); ?></p></td>
                    <td width="100" align="right" title="Actual Net Fob Value-Actual Cost Of Material Service"><p><? echo number_format($actual_contribution_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_cm_cost,2); ?></p></td>
                    <td width="100" align="right" title="Actual Contribution Value-Actual Cm Cost"><p><? echo number_format($actual_gross_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_tot_commercial_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_operating_expense,2); ?></p></td>
                    <td width="100" align="right" title="Actual Gross Profit-(Actual Tot Commercial Cost+Actual Operating Expense)"><p><? echo number_format($actual_operating_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_depreciation_amortization,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($actual_interest_expense,2); ?></p></td>
                    <td width="100" align="right" title="Actual Net_fob_value*Financial_para/100"><p><? echo number_format($actual_income_tax,2); ?></p></td>
                    <td align="right" title=" Actual_operating_profit-(Actual_depreciation_amortization+Actual_interest_expense+Actual_income_tax)"><p><? echo number_format($actual_net_profit,2); ?></p></td>
                </tr>
                <?
					$pro_order_value=$actual_shipout_val-$order_value;
					$pro_commission_cost=$commission_cost-$actual_commission_cost;
					$pro_net_fob_value=$actual_net_fob_value-$net_fob_value;
					$pro_cost_of_material_service=$cost_of_material_service-$actual_cost_of_material_service;
					$pro_yarn_costing=$yarn_costing-$actual_yarn_costing;
					$pro_conversion_cost=$tot_conversion_cost-$actual_conversion_cost;
					
					$pro_trim_cost=$tot_trim_cost-$actual_trim_cost;
					$pro_embell_cost=$tot_embell_cost-$actual_embell_cost;
					
					$pro_print_cost=$print_cost-$actual_print_cost;
					$pro_embroidery_cost=$embroidery_cost-$actual_embroidery_cost;
					$pro_special_cost=$special_cost-$actual_special_cost;
					
					$pro_other_direct_expenses=$other_direct_expenses-$actual_other_direct_expenses;
					$pro_contribution_value=$contribution_value-$actual_contribution_value;
					$pro_cm_cost=$cm_cost-$actual_cm_cost;
					$pro_gross_profit=$gross_profit-$actual_gross_profit;
					$pro_commercial_cost=$tot_commercial_cost-$actual_tot_commercial_cost;
					$pro_operating_expense=$operating_expense-$actual_operating_expense;
					$pro_operating_profit=$operating_profit-$actual_operating_profit;
					$pro_depreciation_amortization=$depreciation_amortization-$actual_depreciation_amortization;
					$pro_interest_expense=$interest_expense-$actual_interest_expense;
					$pro_income_tax=$income_tax-$actual_income_tax;
					$pro_net_profit=$net_profit-$actual_net_profit;
					
					$pro_knit_cost=$actual_knit_cost-$tot_knit_cost;
					$pro_fabric_dyeing_cost=$actual_fabric_dyeing_cost-$fabric_dyeing_cost;
					$pro_yarn_dyed_cost=$actual_yarn_dyed_cost-$yarn_dyed_cost;
					$pro_heat_setting_cost=$actual_heat_setting_cost-$heat_setting_cost;
					$pro_fabric_finish=$actual_fabric_finish-$fabric_finish;
					$pro_washing_cost=$actual_washing_cost-$washing_cost;
					$pro_all_over_cost=$actual_all_over_cost-$all_over_cost;
					$pro_other_cost_conv=$actual_other_cost_conv-$other_cost_conv;
				
				?>
                <tr>
                	<td width="90"><p><strong>Variance</strong></p></td>
                    <td width="100" align="right" title="Net Profit-Actual_Net_profit"><p><? echo number_format($pro_order_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_commission_cost,2); ?></p></td>
                    <td width="100" align="right" title="Actual_net_fob_value-Net_fob_value"><p><? echo number_format($pro_net_fob_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_cost_of_material_service,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_yarn_costing,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_conversion_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_knit_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_fabric_dyeing_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_yarn_dyed_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_all_over_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_heat_setting_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_fabric_finish,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_washing_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($pro_other_cost_conv,2); ?></p></td>
                     
                     
                    <td width="100" align="right"><p><? echo number_format($pro_trim_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_embell_cost,2); ?></p></td>
                    
                    <td width="80" align="right"><p><? echo number_format($pro_print_cost,2); ?></p></td>
                    <td width="85" align="right"><p><? echo number_format($pro_embroidery_cost,2); ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($pro_special_cost,2); ?></p></td>
                    
                    <td width="100" align="right"><p><? echo number_format($pro_other_direct_expenses,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_contribution_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_cm_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_gross_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_commercial_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_operating_expense,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_operating_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_depreciation_amortization,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_interest_expense,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($pro_income_tax,2); ?></p></td>
                    <td align="right"><p><? echo number_format($pro_net_profit,2); ?></p></td>
                </tr>
                <?
					$per_order_value=($pro_order_value/$order_value)*100;
					$per_commission_cost=($pro_commission_cost/$commission_cost)*100;
					$per_net_fob_value=($pro_net_fob_value/$net_fob_value)*100;
					$per_cost_of_material_service=($pro_cost_of_material_service/$cost_of_material_service)*100;
					$per_yarn_costing=($pro_yarn_costing/$yarn_costing)*100;
					$per_conversion_cost=($pro_conversion_cost/$tot_conversion_cost)*100;
					$per_trim_cost=($pro_trim_cost/$tot_trim_cost)*100;
					$per_embell_cost=($pro_embell_cost/$tot_embell_cost)*100;
					$per_other_direct_expenses=($pro_other_direct_expenses/$other_direct_expenses)*100;
					$per_contribution_value=($pro_contribution_value/$contribution_value)*100;
					$per_cm_cost=($pro_cm_cost/$cm_cost)*100;
					$per_gross_profit=($pro_gross_profit/$gross_profit)*100;
					$per_commercial_cost=($pro_commercial_cost/$tot_commercial_cost)*100;
					$per_operating_expense=($pro_operating_expense/$operating_expense)*100;
					$per_operating_profit=($pro_operating_profit/$operating_profit)*100;
					$per_depreciation_amortization=($pro_depreciation_amortization/$depreciation_amortization)*100;
					$per_interest_expense=($pro_interest_expense/$interest_expense)*100;
					$per_income_tax=($pro_income_tax/$income_tax)*100;
					$per_net_profit=($pro_net_profit/$net_profit)*100;
					//echo $pro_knit_cost.'=='.$tot_knit_cost;
					$per_knit_cost=($pro_knit_cost/$tot_knit_cost)*100;
					$per_fabric_dyeing_cost=($pro_fabric_dyeing_cost/$fabric_dyeing_cost)*100;
					$per_yarn_dyed_cost=($pro_yarn_dyed_cost/$yarn_dyed_cost)*100;
					$per_all_over_cost=($pro_all_over_cost/$all_over_cost)*100;
					$per_heat_setting_cost=($pro_heat_setting_cost/$heat_setting_cost)*100;
					$per_fabric_finish=($pro_fabric_finish/$fabric_finish)*100;
					$per_washing_cost=($pro_washing_cost/$washing_cost)*100;
					
					$per_other_cost_conv=($pro_other_cost_conv/$other_cost_conv)*100;
					
				?>
                 <tr>
                	<td width="90"><p><strong>Variance %</strong></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_order_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_commission_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_net_fob_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_cost_of_material_service,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_yarn_costing,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_conversion_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_knit_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_fabric_dyeing_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_yarn_dyed_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_all_over_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_heat_setting_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_fabric_finish,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_washing_cost,2); ?></p></td>
                     <td width="100" align="right"><p><? echo number_format($per_other_cost_conv,2); ?></p></td>
                    
                    <td width="100" align="right"><p><? echo number_format($per_trim_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_embell_cost,2); ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($per_embell_cost,2); ?></p></td>
                    <td width="85" align="right"><p><? echo number_format($per_embell_cost,2); ?></p></td>
                    <td width="80" align="right"><p><? echo number_format($per_embell_cost,2); ?></p></td>
                    
                    <td width="100" align="right"><p><? echo number_format($per_other_direct_expenses,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_contribution_value,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_cm_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_gross_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_commercial_cost,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_operating_expense,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_operating_profit,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_depreciation_amortization,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_interest_expense,2); ?></p></td>
                    <td width="100" align="right"><p><? echo number_format($per_income_tax,2); ?></p></td>
                    <td align="right"><p><? echo number_format($per_net_profit,2); ?></p></td>
                </tr>
				<?
				//Total Variance
				$total_pro_order_value+=$pro_order_value; $total_pro_commission_cost+=$pro_commission_cost;
				$total_pro_net_fob_value+=$pro_net_fob_value;
				$total_pro_cost_of_material_service+=$pro_cost_of_material_service;
				$total_pro_yarn_costing+=$pro_yarn_costing;
				$total_pro_conversion_cost+=$pro_conversion_cost;
				
				$total_pro_knit_cost+=$pro_knit_cost;
				$total_pro_fabric_dyeing_cost+=$pro_fabric_dyeing_cost;
				$total_pro_yarn_dyed_cost+=$pro_yarn_dyed_cost;
				$total_pro_heat_setting_cost+=$pro_heat_setting_cost;
				$total_pro_fabric_finish+=$pro_fabric_finish;
				$total_pro_washing_cost+=$pro_washing_cost;
				$total_pro_all_over_cost+=$pro_all_over_cost;
				$total_pro_other_cost_conv+=$pro_other_cost_conv;
				
				$total_pro_trim_cost+=$pro_trim_cost;
				$total_pro_embell_cost+=$pro_embell_cost;
				
				$total_pro_print_cost+=$pro_print_cost;
				$total_pro_embroidery_cost+=$pro_embroidery_cost;
				$total_pro_special_cost+=$pro_special_cost;
				
				
				$total_pro_other_direct_expenses+=$pro_other_direct_expenses;
				$total_pro_contribution_value+=$pro_contribution_value;
				$total_pro_cm_cost+=$pro_cm_cost;
				$total_pro_gross_profit+=$pro_gross_profit;
				$total_pro_tot_commercial_cost+=$pro_tot_commercial_cost;
				$total_pro_operating_expense+=$pro_operating_expense;
				$total_pro_operating_profit+=$pro_operating_profit;
				$total_pro_depreciation_amortization+=$pro_depreciation_amortization;
				$total_pro_interest_expense+=$pro_interest_expense;
				$total_pro_income_tax+=$pro_income_tax;
				$total_pro_net_profit+=$pro_net_profit;
				//Total Variance %
				$total_per_order_value+=$per_order_value; $total_pro_commission_cost+=$per_commission_cost;
				$total_per_net_fob_value+=$per_net_fob_value;
				$total_per_cost_of_material_service+=$per_cost_of_material_service;
				$total_per_yarn_costing+=$per_yarn_costing;
				$total_per_conversion_cost+=$per_conversion_cost;
				$total_per_trim_cost+=$per_trim_cost;
				$total_per_embell_cost+=$per_embell_cost;
				$total_per_other_direct_expenses+=$per_other_direct_expenses;
				$total_per_contribution_value+=$per_contribution_value;
				$total_per_cm_cost+=$per_cm_cost;
				$total_per_gross_profit+=$per_gross_profit;
				$total_per_tot_commercial_cost+=$per_tot_commercial_cost;
				$total_per_operating_expense+=$per_operating_expense;
				$total_per_operating_profit+=$per_operating_profit;
				$total_per_depreciation_amortization+=$per_depreciation_amortization;
				$total_per_interest_expense+=$per_interest_expense;
				$total_per_income_tax+=$per_income_tax;
				$total_per_net_profit+=$per_net_profit;
				
                $i++;
            }
			//echo $tot_order_value;
			?>
            </table>
            <table class="tbl_bottom" width="3905" id="report_table_footer" cellpadding="0" cellspacing="0" border="1" rules="all">
                <tr>
               <td width="35"></td>
                    <td width="120"></td>
                    <td width="100"></td>
                    <td width="110"></td>
                    <td width="100"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="110">Total</td>
                    <td width="100"><? echo number_format($total_order_value,2);?></td>
                    <td width="100"><? echo number_format($total_commission_cost,2);?></td>
                    <td width="100"><? echo number_format($total_net_fob_value,2);?></td>
                    <td width="100"><? echo number_format($total_cost_of_material_service,2);?></td>
                    <td width="100"><? echo number_format($total_yarn_costing,2);?></td>
                    <td width="100"><? echo number_format($total_tot_conversion_cost,2);?></td>
                    <td width="100"><? echo number_format($total_tot_knit_cost,2);?></td>
                    <td width="100"><? echo number_format($total_fabric_dyeing_cost,2);?></td>
                    <td width="100"><? echo number_format($total_yarn_dyed_cost,2);?></td>
                    <td width="100"><? echo number_format($total_all_over_cost,2);?></td>
                    <td width="100"><? echo number_format($total_heat_setting_cost,2);?></td>
                    <td width="100"><? echo number_format($total_fabric_finish,2);?></td>
                    <td width="100"><? echo number_format($total_washing_cost,2);?></td>
                    <td width="100"><? echo number_format($total_other_cost_conv,2);?></td>
                   
                    
                    <td width="100"><? echo number_format($total_tot_trim_cost,2);?></td>
                    <td width="100"><? echo number_format($total_tot_embell_cost,2);?></td>
                    
                    <td width="80"><? echo number_format($total_print_cost,2);?></td>
                    <td width="85"><? echo number_format($total_embroidery_cost,2);?></td>
                    <td width="80"><? echo number_format($total_special_cost,2);?></td>
                    
                    
                    <td width="100"><? echo number_format($total_other_direct_expenses,2);?></td>
                    <td width="100"><? echo number_format($total_contribution_value,2);?></td>
                    <td width="100"><? echo number_format($total_cm_cost,2);?></td>
                    <td width="100"><? echo number_format($total_gross_profit,2);?></td>
                    <td width="100"><? echo number_format($total_tot_commercial_cost,2);?></td>
                    <td width="100"><? echo number_format($total_operating_expense,2);?></td>
                    <td width="100"><? echo number_format($total_operating_profit,2);?></td>
                    <td width="100"><? echo number_format($total_depreciation_amortization,2);?></td>
                    <td width="100"><? echo number_format($total_interest_expense,2);?></td>
                    <td width="100"><? echo number_format($total_income_tax,2);?></td>
                    <td><? echo number_format($total_net_profit,2);?></td>
                
                </tr>
                <tr>
               <td width="35"></td>
                    <td width="120"></td>
                    <td width="100"></td>
                    <td width="110"></td>
                    <td width="100"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="110">Actual Total</td>
                    <td width="100"><? echo number_format($total_actual_shipout_val,2);?></td>
                    <td width="100"><? echo number_format($total_actual_commission_cost,2);?></td>
                    <td width="100"><? echo number_format($total_actual_net_fob_value,2);?></td>
                    <td width="100"><? echo number_format($total_actual_cost_of_material_service,2);?></td>
                    <td width="100"><? echo number_format($total_actual_yarn_costing,2);?></td>
                    <td width="100"><? echo number_format($total_actual_tot_conversion_cost,2);?></td>
                    
                     <td width="100"><? echo number_format($total_actual_tot_knit_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_fabric_dyeing_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_yarn_dyed_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_all_over_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_heat_setting_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_fabric_finish,2);?></td> 
                     <td width="100"><? echo number_format($total_actual_washing_cost,2);?></td>
                     <td width="100"><? echo number_format($total_actual_other_cost_conv,2);?></td>
                     
                    
                    <td width="100"><? echo number_format($total_actual_tot_trim_cost,2);?></td>
                    <td width="100"><? echo number_format($total_actual_tot_embell_cost,2);?></td>
                    
                    <td width="80"><? echo number_format($total_actual_print_cost,2);?></td>
                    <td width="85"><? echo number_format($total_actual_embroidery_cost,2);?></td>
                    <td width="80"><? echo number_format($total_actual_special_cost,2);?></td>
                    
                    <td width="100"><? echo number_format($total_actual_other_direct_expenses,2);?></td>
                    <td width="100"><? echo number_format($total_actual_contribution_value,2);?></td>
                    <td width="100"><? echo number_format($total_actual_cm_cost,2);?></td>
                    <td width="100"><? echo number_format($total_actual_gross_profit,2);?></td>
                    <td width="100"><? echo number_format($total_actual_tot_commercial_cost,2);?></td>
                    <td width="100"><? echo number_format($total_actual_operating_expense,2);?></td>
                    <td width="100"><? echo number_format($total_actual_operating_profit,2);?></td>
                    <td width="100"><? echo number_format($total_actual_depreciation_amortization,2);?></td>
                    <td width="100"><? echo number_format($total_actual_interest_expense,2);?></td>
                    <td width="100"><? echo number_format($total_actual_income_tax,2);?></td>
                    <td><? echo number_format($total_actual_net_profit,2);?></td>
                
                </tr>
                <tr>
               <td width="35"></td>
                    <td width="120"></td>
                    <td width="100"></td>
                    <td width="110"></td>
                    <td width="100"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="110">Variance Total</td>
                    <td width="100"><? echo number_format($total_pro_order_value,2);?></td>
                    <td width="100"><? echo number_format($total_pro_commission_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_net_fob_value,2);?></td>
                    <td width="100"><? echo number_format($total_pro_cost_of_material_service,2);?></td>
                    <td width="100"><? echo number_format($total_pro_yarn_costing,2);?></td>
                    <td width="100"><? echo number_format($total_pro_tot_conversion_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_knit_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_fabric_dyeing_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_yarn_dyed_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_all_over_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_heat_setting_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_fabric_finish,2);?></td>
                    <td width="100"><? echo number_format($total_pro_washing_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_other_cost_conv,2);?></td>
                    
                    <td width="100"><? echo number_format($total_pro_tot_trim_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_tot_embell_cost,2);?></td>
                    
                     <td width="80"><? echo number_format($total_pro_print_cost,2);?></td>
                     <td width="85"><? echo number_format($total_pro_embroidery_cost,2);?></td>
                     <td width="80"><? echo number_format($total_pro_special_cost,2);?></td>
                       
                    <td width="100"><? echo number_format($total_pro_other_direct_expenses,2);?></td>
                    <td width="100"><? echo number_format($total_pro_contribution_value,2);?></td>
                    <td width="100"><? echo number_format($total_pro_cm_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_gross_profit,2);?></td>
                    <td width="100"><? echo number_format($total_pro_tot_commercial_cost,2);?></td>
                    <td width="100"><? echo number_format($total_pro_operating_expense,2);?></td>
                    <td width="100"><? echo number_format($total_pro_operating_profit,2);?></td>
                    <td width="100"><? echo number_format($total_pro_depreciation_amortization,2);?></td>
                    <td width="100"><? echo number_format($total_pro_interest_expense,2);?></td>
                    <td width="100"><? echo number_format($total_pro_income_tax,2);?></td>
                    <td><? echo number_format($total_pro_net_profit,2);?></td>
                
                </tr>
                <tr>
               <td width="35"></td>
                    <td width="120"></td>
                    <td width="100"></td>
                    <td width="110"></td>
                    <td width="100"></td>
                    <td width="100"></td>
                    <td width="80"></td>
                    <td width="80"></td>
                    <td width="100"></td>
                    <td width="110">Variance %</td>
                    <td width="100"><? echo number_format(($total_pro_order_value/$total_order_value)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_commission_cost/$total_commission_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_net_fob_value/$total_net_fob_value)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_cost_of_material_service/$total_cost_of_material_service)*100,2); ?></td>
                    <td width="100"><? echo number_format(($total_pro_yarn_costing/$total_yarn_costing)*100,2); ?></td>
                    <td width="100"><? echo number_format(($total_pro_tot_conversion_cost/$total_tot_conversion_cost)*100,2);?></td>
                    
                    <td width="100"><? echo number_format(($total_pro_knit_cost/$total_tot_knit_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_fabric_dyeing_cost/$total_fabric_dyeing_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_yarn_dyed_cost/$total_yarn_dyed_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_all_over_cost/$total_all_over_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_heat_setting_cost/$total_heat_setting_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_fabric_finish/$total_fabric_finish)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_washing_cost/$total_washing_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_other_cost_conv/$total_other_cost_conv)*100,2);?></td>
                    
                    
                    <td width="100"><? echo number_format(($total_pro_tot_trim_cost/$total_tot_trim_cost)*100,2); ?></td>
                    <td width="100"><? echo number_format(($total_pro_tot_embell_cost/$total_tot_embell_cost)*100,2); ?></td>
                    
                     <td width="80"><? echo number_format(($total_pro_print_cost/$total_print_cost)*100,2); ?></td>
                     <td width="85"><? echo number_format(($total_pro_embroidery_cost/$total_embroidery_cost)*100,2); ?></td>
                     <td width="80"><? echo number_format(($total_pro_special_cost/$total_special_cost)*100,2); ?></td>
                       
                    
                    <td width="100"><? echo number_format(($total_pro_other_direct_expenses/$total_other_direct_expenses)*100,2); ?></td>
                    <td width="100"><? echo number_format(($total_pro_contribution_value/$total_contribution_value)*100,2); ?></td>
                    <td width="100"><? echo number_format(($total_pro_cm_cost/$total_cm_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_gross_profit/$total_gross_profit)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_tot_commercial_cost/$total_tot_commercial_cost)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_operating_expense/$total_operating_expense)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_operating_profit/$total_operating_profit)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_depreciation_amortization/$total_depreciation_amortization)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_interest_expense/$total_interest_expense)*100,2);?></td>
                    <td width="100"><? echo number_format(($total_pro_income_tax/$total_income_tax)*100,2);?></td>
                    <td><? echo number_format(($total_pro_net_profit/$total_net_profit)*100,2);?></td>
                
                </tr>
            </table>
        </div>
        </fieldset>
        </div>
        <?
		
		
	}
	$html = ob_get_contents();
    ob_clean();
	 foreach (glob("*.xls") as $filename) {
    //if( @filemtime($filename) < (time()-$seconds_old) )
    @unlink($filename);
    }
	$name=time();
    $filename=$user_id."_".$name.".xls";
    $create_new_doc = fopen($filename, 'w');	
    $is_created = fwrite($create_new_doc, $html);
    echo "$html****$filename****$report_type"; 
	
//echo "$total_data****$filename****$tot_rows";
exit();
}


?>