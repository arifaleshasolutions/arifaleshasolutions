<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	$cbo_company=str_replace("'","",$cbo_company_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	$operation=str_replace("'","",$operation);
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$costing_per_arr = return_library_array("select job_no, costing_per from wo_pre_cost_mst","job_no","costing_per"); 
	$tot_cost_arr = return_library_array("select job_no, cm_for_sipment_sche from wo_pre_cost_dtls","job_no","cm_for_sipment_sche"); 
	
	ob_start();	
	
	if($operation==3)
	{
	?>
        <table width="2110px" cellpadding="0" cellspacing="0" id="caption" align="center">
            <tr>
            <td align="center" width="100%" colspan="20" class="form_caption"><strong style="font-size:18px">Company Name:<? echo $company_library[$cbo_company]; ?></strong></td>
            </tr> 
            <tr>  
               <td align="center" width="100%" colspan="20" class="form_caption" ><strong style="font-size:14px"><? echo $report_title; ?></strong></td>
            </tr>
            <tr>  
               <td align="center" width="100%" colspan="20" class="form_caption" ><strong style="font-size:14px"> <? echo "From : ".change_date_format(str_replace("'","",$txt_date_from))." To : ".change_date_format(str_replace("'","",$txt_date_to))."" ;?></strong></td>
            </tr>  
        </table>
        <table width="2110px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all"> 
            <thead>
            	<tr>
                    <th width="35" rowspan="3" valign="middle">SL</th>
                    <th width="90" rowspan="3" valign="middle">Production Date</th>
                    <th colspan="14">Shipping Status </th>
                    <th colspan="6">Order value and SMV</th>
                    <th colspan="2">Ex-Factory Dtls</th>
                    <th rowspan="3" valign="middle">CM Value (On Sewing Qty)</th>
                </tr>
            	<tr>
                    <th width="80" rowspan="2" valign="middle">Knitting </th>
                    <th width="80" rowspan="2" valign="middle">Finish Fabric</th>
                    <th width="80" rowspan="2" valign="middle">Printing</th>
                    <th width="80" rowspan="2" valign="middle">Emb.</th>
                    <th colspan="3">Cutting</th>
                    <th colspan="3">Sewing</th>
                    <th colspan="3">Finish</th>
                    <th width="80" rowspan="2" valign="middle">Carton</th>
                    <th colspan="3">Order Value (On Sewing Qty)</th>
                    <th colspan="3">SMV (On Sewing Qty)</th>
                    <th rowspan="2" width="100">Ex-Factory Qty</th>
                    <th rowspan="2" width="80">Ex-Factory Value</th>
                </tr>
            	<tr>
                    <th width="80">In House</th>
                    <th width="80">Sub Contact</th>
                    <th width="80">Total</th>
                    <th width="80">In House</th>
                    <th width="80">Sub Contact</th>
                    <th width="80">Total</th>
                    <th width="80">In House</th>
                    <th width="80">Sub Contact</th>
                    <th width="80">Total</th>
                    <th width="100">In House</th>
                    <th width="80">Sub Contact</th>
                    <th width="100">Total</th>
                    <th width="100">SMV Available</th>
                    <th width="100">SMV Produced</th>
                    <th width="100">Efficiency</th>
                </tr>
            </thead>
        </table>
        <div style="max-height:420px; overflow-y:scroll; width:2130px" id="scroll_body">
        <table cellspacing="0" border="1" class="rpt_table"  width="2110px" rules="all" id="scroll_body" >
      <?
	  
		$smv_source=return_field_value("smv_source","variable_settings_production","company_name in ($cbo_company) and variable_list=25 and status_active=1 and is_deleted=0");
		//echo $smv_source;die;
		if($smv_source=="") $smv_source=0; else $smv_source=$smv_source;
		$item_smv_array=array();
		//$smv_source=2;
		if($smv_source==3)
		{
			$sql_item="select b.id, a.sam_style, a.gmts_item_id from ppl_gsd_entry_mst a, wo_po_break_down b where b.job_no_mst=a.po_job_no and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1";
			$resultItem=sql_select($sql_item);
			foreach($resultItem as $itemData)
			{
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]=$itemData[csf('sam_style')];
			}
		}
		else
		{
			$sql_item="select b.id, a.set_break_down, c.gmts_item_id, c.set_item_ratio, c.smv_pcs, c.smv_pcs_precost from wo_po_details_master a, wo_po_break_down b, wo_po_details_mas_set_details c where b.job_no_mst=a.job_no and b.job_no_mst=c.job_no and a.company_name in($cbo_company) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1";
			$resultItem=sql_select($sql_item);
			foreach($resultItem as $itemData)
			{
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]['smv_pcs']=$itemData[csf('smv_pcs')];
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]['smv_pcs_precost']=$itemData[csf('smv_pcs_precost')];
			}
		}
		
		$tpdArr=array(); $tsmvArr=array();
        $tpd_data_arr=sql_select( "select a.pr_date, sum(a.target_per_hour*a.working_hour) tpd, sum(a.man_power*a.working_hour) tsmv from prod_resource_dtls a, prod_resource_mst b where b.id=a.mst_id and b.company_id in($cbo_company) and a.pr_date between '$date_from' and '$date_to' and a.is_deleted=0 and b.is_deleted=0 group by  a.pr_date");
        foreach($tpd_data_arr as $row)
        {
			$production_date=date("Y-m-d", strtotime($row[csf('pr_date')])); 
           // $tpdArr[$production_date]+=$row[csf('tpd')];
			 $tsmvArr[change_date_format($production_date)]['smv']=$row[csf('tsmv')]*60;
        } //var_dump($tsmvArr[$production_date]['smv']);

		
		
		$job_array=array(); 
		$job_sql="select a.id, a.unit_price, b.job_no, b.total_set_qnty from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 ";
		$job_sql_result=sql_select($job_sql);
		foreach($job_sql_result as $row)
		{
			$job_array[$row[csf("id")]]['unit_price']=$row[csf("unit_price")];
			$job_array[$row[csf("id")]]['job_no']=$row[csf("job_no")];
			$job_array[$row[csf("id")]]['total_set_qnty']=$row[csf("total_set_qnty")];
		}	  
	  
		  $total_knit=0;
		  $total_finishing=0;
		  $total_print=0;
		  $total_emb=0;
		  $total_cutting=0;
		  $total_cutting_inhouse=0;
		  $total_cutting_subcontract=0;
		  $total_sew=0;
		  $total_sew_inhouse=0;
		  $total_sew_subcontract=0;
		  $total_finishg=0;
		  $total_finish_inhouse=0;
		  $total_finish_subcontract=0;
		  $total_carton=0;
		 
		  $dtls_sql="SELECT production_date, po_break_down_id as po_breakdown_id, item_number_id,
					sum(CASE WHEN production_type =1 THEN production_quantity END) AS cutting_qnty,
					sum(CASE WHEN production_type =1 and production_source=1 THEN production_quantity END) AS cutting_qnty_inhouse,
					sum(CASE WHEN production_type =1 and production_source=3 THEN production_quantity END) AS cutting_qnty_outbound, 
					
					sum(CASE WHEN production_type =3 and embel_name=1 THEN production_quantity END) AS printing_qnty,
					sum(CASE WHEN production_type =3 and embel_name=1 and production_source=1 THEN production_quantity END) AS printing_qnty_inhouse,
					sum(CASE WHEN production_type =3 and embel_name=1 and production_source=3 THEN production_quantity END) AS printing_qnty_outbound, 
					
					sum(CASE WHEN production_type =3 and embel_name=2 THEN production_quantity END) AS emb_qnty,
					sum(CASE WHEN production_type =3 and embel_name=2 and production_source=1 THEN production_quantity END) AS emb_qnty_inhouse,
					sum(CASE WHEN production_type =3 and embel_name=2 and production_source=3 THEN production_quantity END) AS emb_qnty_outbound,
					 
					sum(CASE WHEN production_type =5 THEN production_quantity END) AS sewing_qnty,
					sum(CASE WHEN production_type =5 and production_source=1 THEN production_quantity END) AS sewingout_qnty_inhouse,
					sum(CASE WHEN production_type =5 and production_source=3 THEN production_quantity END) AS sewingout_qnty_outbound, 
					
					sum(CASE WHEN production_type =8 THEN production_quantity END) AS finish_qnty,
					sum(CASE WHEN production_type =8 and production_source=1 THEN production_quantity END) AS finish_qnty_inhouse, 
					sum(CASE WHEN production_type =8 and production_source=3 THEN production_quantity END) AS finish_qnty_outbound,
					sum(CASE WHEN production_type =8  THEN carton_qty END) AS carton_qty 
					from pro_garments_production_mst 
					where company_id like '$cbo_company' and production_date between '$date_from' and '$date_to' and is_deleted=0 and status_active=1 group by production_date, po_break_down_id, item_number_id order by production_date asc";
			
			 $dtls_sql_result=sql_select($dtls_sql);
			 $prod_date=array();$po_id=""; $po_sewing_qty=array();
			 foreach($dtls_sql_result as $row)
			 {
				 //if($po_id=="")$po_id=$row[csf("po_breakdown_id")]; else $po_id=$po_id.",".$row[csf("po_breakdown_id")];
				 
				 $production_date=date("Y-m-d", strtotime($row[csf('production_date')])); 
				 $prod_date[change_date_format($row[csf("production_date")])]['po_breakdown_id'].=$row[csf("po_breakdown_id")].",";
				 $prod_date[change_date_format($row[csf("production_date")])]['production_date']=$row[csf("production_date")];
				 $prod_date[change_date_format($row[csf("production_date")])]['printing_qnty']+=$row[csf("printing_qnty")];
				 $prod_date[change_date_format($row[csf("production_date")])]['emb_qnty']+=$row[csf("emb_qnty")];
				 $prod_date[change_date_format($row[csf("production_date")])]['cutting_qnty_inhouse']+=$row[csf("cutting_qnty_inhouse")];
				 $prod_date[change_date_format($row[csf("production_date")])]['cutting_qnty_outbound']+=$row[csf("cutting_qnty_outbound")];
				 $prod_date[change_date_format($row[csf("production_date")])]['cutting_qnty']+=$row[csf("cutting_qnty")];
				 $prod_date[change_date_format($row[csf("production_date")])]['sewingout_qnty_inhouse']+=$row[csf("sewingout_qnty_inhouse")];
				 $prod_date[change_date_format($row[csf("production_date")])]['sewingout_qnty_outbound']+=$row[csf("sewingout_qnty_outbound")];
				 $prod_date[change_date_format($row[csf("production_date")])]['sewing_qnty']+=$row[csf("sewing_qnty")];
				 
				 $item_smv=0;
				if($smv_source==2)
				{
					$item_smv=$item_smv_array[$row[csf("po_breakdown_id")]][$row[csf("item_number_id")]]['smv_pcs_precost'];
				}
				else if($smv_source==3)
				{
					$item_smv=$item_smv_array[$row[csf("po_breakdown_id")]][$row[csf("item_number_id")]];	
				}
				else
				{
					$item_smv=$item_smv_array[$row[csf("po_breakdown_id")]][$row[csf("item_number_id")]]['smv_pcs'];	
				}
				 
				 $prod_date[change_date_format($row[csf("production_date")])]['sewing_qnty_smv']+=$row[csf("sewing_qnty")]*$item_smv;
				 
				 $prod_date[change_date_format($row[csf("production_date")])]['finish_qnty_inhouse']+=$row[csf("finish_qnty_inhouse")];
				 $prod_date[change_date_format($row[csf("production_date")])]['finish_qnty_outbound']+=$row[csf("finish_qnty_outbound")];
				 $prod_date[change_date_format($row[csf("production_date")])]['finish_qnty']+=$row[csf("finish_qnty")];
				 $prod_date[change_date_format($row[csf("production_date")])]['carton_qty']+=$row[csf("carton_qty")];
				 
				 $prod_date[change_date_format($row[csf("production_date")])]['sewingout_value_inhouse']+=$row[csf("sewingout_qnty_inhouse")]*$job_array[$row[csf("po_breakdown_id")]]['unit_price'];
				 $prod_date[change_date_format($row[csf("production_date")])]['sewingout_value_outbound']+=$row[csf("sewingout_qnty_outbound")]*$job_array[$row[csf("po_breakdown_id")]]['unit_price'];
				 
				 $cm_value=0;
				 $sewing_qnty=$row[csf("sewing_qnty")];
				 $job_no=$job_array[$row[csf("po_breakdown_id")]]['job_no'];
				 $total_set_qnty=$job_array[$row[csf("po_breakdown_id")]]['total_set_qnty'];
				 $costing_per=$costing_per_arr[$job_no];
				 
				 if($costing_per==1) $dzn_qnty=12;
				 else if($costing_per==3) $dzn_qnty=12*2;
				 else if($costing_per==4) $dzn_qnty=12*3;
				 else if($costing_per==5) $dzn_qnty=12*4;
				 else $dzn_qnty=1;
							
				 $dzn_qnty=$dzn_qnty*$total_set_qnty;
				 $cm_value=($tot_cost_arr[$job_no]/$dzn_qnty)*$sewing_qnty;
				
				 $prod_date[change_date_format($row[csf("production_date")])]['cm_value']+=$cm_value;
			}

			$knited_query="select a.receive_date as production_date, sum(b.grey_receive_qnty) as kniting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.company_id='$cbo_company' and a.receive_date between '$date_from' and '$date_to' and a.entry_form=2 and a.item_category=13 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by a.receive_date";
			
			$knited_query_result=sql_select($knited_query);
			$count_knit=count($knited_query_result);
			foreach( $knited_query_result as $knit_row)
			{
				$prod_date[change_date_format($knit_row[csf("production_date")])]['kniting_qnty']=$knit_row[csf("kniting_qnty")];
			}
			//var_dump($prod_datek);

			$finish_query="select a.receive_date as production_date, sum(b.receive_qnty) as finishing_qnty from  inv_receive_master a, pro_finish_fabric_rcv_dtls b where a.id=b.mst_id and a.company_id='$cbo_company' and a.receive_date between '$date_from' and '$date_to' and a.entry_form=7 and a.item_category=2 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by a.receive_date";
			//echo $finish_query;
			$finish_query_result=sql_select($finish_query);
			$count_finish=count($finish_query_result);
			foreach( $finish_query_result as $finish_row)
			{
				$prod_date[change_date_format($finish_row[csf("production_date")])]['finishing_qnty']=$finish_row[csf("finishing_qnty")];
			}
			//var_dump($prod_date);
			
			$exfactory_res = sql_select("select ex_factory_date, po_break_down_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where is_deleted=0 and status_active=1 and ex_factory_date between '$date_from' and '$date_to' group by ex_factory_date, po_break_down_id");
			foreach($exfactory_res as $ex_row)
			{
				$prod_date[change_date_format($ex_row[csf("ex_factory_date")])]['ex_factory']+=$ex_row[csf("ex_factory_qnty")];
				$prod_date[change_date_format($ex_row[csf("ex_factory_date")])]['ex_factory_val']+=$ex_row[csf("ex_factory_qnty")]*($job_array[$ex_row[csf("po_break_down_id")]]['unit_price']/$job_array[$ex_row[csf("po_break_down_id")]]['total_set_qnty']);
			}
			
			 ksort($prod_date);
			 $i=1;
			 $printing=0; $embing=0; $cuting_in=0; $cuting_out=0; $cuting=0; $sewing_in=0; $sewing_out=0; $sewing=0; $finish_in=0; $finish_out=0; $finish=0; $carton=0; $ord_in=0; $ord_out=0; $ord_tot=0;
			
			for($j=0;$j<$datediff;$j++)
			{
				if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
				$date_all=add_date(str_replace("'","",$txt_date_from),$j);
				$newdate =change_date_format($date_all);
				$po_id=$prod_date[$newdate]['po_breakdown_id'];
				$produce_qty=$prod_date[$newdate]['sewing_qnty_smv'];
				$effiecy_aff_perc=$produce_qty/$tsmvArr[$newdate]['smv']*100;
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                    <td width="35" ><? echo $i; ?></td>
					<td width="90"><? echo $newdate; $date=$date_all; //change_date_format($date_all); ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'grey_receive_qnty')"><?  echo number_format($prod_date[$newdate]['kniting_qnty'],2); ?></a><? $total_knit+=$prod_date[$newdate]['kniting_qnty']; //echo $po_id;  ?></td>
					<td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'finish_receive_qnty')"> <? echo number_format($prod_date[$newdate]['finishing_qnty'],2); ?></a><? $total_finishing+=$prod_date[$newdate]['finishing_qnty'];?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'printreceived')"><? echo number_format($prod_date[$newdate]['printing_qnty'],2); ?></a> <? $total_print+=$prod_date[$newdate]['printing_qnty']; if($val['printing_qnty']>0) $printing++;  ?></td>
					<td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'emb_qnty')"><? echo number_format($prod_date[$newdate]['emb_qnty'],2); ?></a><? $total_emb+=$prod_date[$newdate]['emb_qnty']; if($prod_date[$newdate]['emb_qnty']>0) $embing++; ?></td>
                    
					<td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'cutting_inhouse')"><? echo number_format($prod_date[$newdate]['cutting_qnty_inhouse'],2); ?></a><? $total_cutting_inhouse+=$prod_date[$newdate]['cutting_qnty_inhouse']; if($prod_date[$newdate]['cutting_qnty_inhouse']>0) $cuting_in++; ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'cutting_subcontract')"><? echo number_format($prod_date[$newdate]['cutting_qnty_outbound'],2); ?></a><? $total_cutting_outbound+=$prod_date[$newdate]['cutting_qnty_outbound']; if($prod_date[$newdate]['cutting_qnty_outbound']>0) $cuting_out++; ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'cutting')"><? echo number_format($prod_date[$newdate]['cutting_qnty'],2); ?></a><? $total_cutting+=$prod_date[$newdate]['cutting_qnty']; if($prod_date[$newdate]['cutting_qnty']>0) $cuting++; ?></td>
                    
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'sewingout_inhouse')"><? echo number_format($prod_date[$newdate]['sewingout_qnty_inhouse'],2); ?></a><?  $total_sew_inhouse+=$prod_date[$newdate]['sewingout_qnty_inhouse']; if($prod_date[$newdate]['sewingout_qnty_inhouse']>0) $sewing_in++; ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'sewingout_subcontract')"><? echo number_format($prod_date[$newdate]['sewingout_qnty_outbound'],2); ?></a><? $total_sew_outbound+=$prod_date[$newdate]['sewingout_qnty_outbound']; if($prod_date[$newdate]['sewingout_qnty_outbound']>0) $sewing_out++; ?></td>
					<td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'sewingout')"><? echo number_format($prod_date[$newdate]['sewing_qnty'],2); ?></a><? $total_sew+=$prod_date[$newdate]['sewing_qnty']; if($prod_date[$newdate]['sewing_qnty']>0) $sewing++; ?></td>
					
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'finish_inhouse')"><? echo number_format($prod_date[$newdate]['finish_qnty_inhouse'],2); ?></a><? $total_finishg_inhouse+=$prod_date[$newdate]['finish_qnty_inhouse']; if($prod_date[$newdate]['finish_qnty_inhouse']>0) $finish_in++; ?></td>
					<td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'finish_subcontract')"><? echo number_format($prod_date[$newdate]['finish_qnty_outbound'],2); ?></a><? $total_finish_outbound+=$prod_date[$newdate]['finish_qnty_outbound']; if($prod_date[$newdate]['finish_qnty_outbound']>0) $finish_out++; ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'finish')"><? echo number_format($prod_date[$newdate]['finish_qnty'],2); ?></a><? $total_finish+=$prod_date[$newdate]['finish_qnty']; if($prod_date[$newdate]['finish_qnty']>0) $finish++; ?></td>
                    <td width="80" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'carton')"><? echo number_format($prod_date[$newdate]['carton_qty'],2); ?></a><? $total_carton+=$prod_date[$newdate]['carton_qty']; if($prod_date[$newdate]['carton_qty']>0) $carton++; ?></td>
                    
                    <td width="100" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'ord_sew_inhouse')"><? $swing_val_inhouse=$prod_date[$newdate]['sewingout_value_inhouse']; echo number_format($swing_val_inhouse,2);  $total_sewin_order_value+=$swing_val_inhouse; if($swing_val_inhouse>0) $ord_in++; ?></a></td>
                    <td width="80" align="right"><?
					$swing_val_outbound=$prod_date[$newdate]['sewingout_value_outbound']; echo number_format($swing_val_outbound,2);  $total_sewout_order_value+=$swing_val_outbound; if($swing_val_outbound>0) $ord_out++; ?></td>
                    <td width="100" align="right"><? echo number_format(($swing_val_inhouse+$swing_val_outbound),2);  $total_sew_order_value+=($swing_val_inhouse+$swing_val_outbound); if(($swing_val_inhouse+$swing_val_outbound)>0) $ord_tot++; ?></td>
                     <td width="100" align="right"><? $swing_val_availble=$tsmvArr[$newdate]['smv']; echo number_format($swing_val_availble,2);  $total_swing_val_availble_value+=$swing_val_availble; ?></td>
                    <td width="100" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'smv_sewing_popup')"><? $swing_val_produced=$produce_qty; echo number_format($swing_val_produced,2);  $total_sewout_order_value_produced+=$swing_val_produced; ?></a></td>
                    <td width="100" align="right"><? echo number_format(($effiecy_aff_perc),2);  $total_effiecy_aff_perc+=$effiecy_aff_perc; ?></td>

                    <td width="100" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'ex_factory_qty_popup')"><? $ex_factory_qty=$prod_date[$newdate]['ex_factory']; echo number_format($ex_factory_qty,2);  $total_ex_factory_qty+=$ex_factory_qty; if($ex_factory_qty>0) $ex_fac++; ?></a></td>
                    <td width="80" align="right"><? $ex_factory_value=$prod_date[$newdate]['ex_factory_val']; echo number_format($ex_factory_value,2);  $total_ex_factory_value+=$ex_factory_value; if($ex_factory_value>0) $ex_val++; ?></td>
                    <td width="" align="right"><a href="##" onclick="openmypage2(<? echo "'".$date."'"  ?>,<? echo "'".$cbo_company."'"  ?>,<? echo "'".$po_id."'"  ?>,'cm_value_popup')"><? $cm_value=$prod_date[$newdate]['cm_value']; echo number_format($cm_value,2); $total_cm_value+=$cm_value; if($cm_value>0) $cm_val++; ?></a>
                    </td>
				</tr>
			<?
		$i++;
	}
	?>
    </table>
    <table width="2110px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all"> 
        <tfoot>
            <tr>
                <th width="35" >&nbsp;</th>
                <th width="90" >Total</th>
                <th width="80" ><? echo number_format($total_knit,2); ?></th>
                <th width="80" ><? echo number_format($total_finishing,2); ?></th>
                <th width="80" ><? echo number_format($total_print,2); ?></th>
                <th width="80" ><? echo number_format($total_emb,2); ?></th>
                <th width="80"><? echo number_format($total_cutting_inhouse,2); ?></th>
                <th width="80"><? echo number_format($total_cutting_outbound,2); ?></th>
                <th width="80"><? echo number_format($total_cutting,2); ?></th>
                <th width="80"><? echo number_format($total_sew_inhouse,2); ?></th>
                <th width="80"><? echo number_format($total_sew_outbound,2); ?></th>
                <th width="80"><? echo number_format($total_sew,2); ?></th>
                <th width="80"><? echo number_format($total_finishg_inhouse,2); ?></th>
                <th width="80"><? echo number_format($total_finish_outbound,2); ?></th>
                <th width="80"><? echo number_format($total_finish,2); ?></th>
                <th width="80"><? echo number_format($total_carton,2); ?></th>
                <th width="100"><? echo number_format($total_sewin_order_value,2); ?></th>
                <th width="80"><? echo number_format($total_sewout_order_value,2); ?></th>
                <th width="100"><? echo number_format($total_sew_order_value,2); ?></th>
                
                <th width="100"><? echo number_format($total_swing_val_availble_value,2); ?></th>
                <th width="100"><? echo number_format($total_sewout_order_value_produced,2); ?></th>
                <th width="100"><?  //echo number_format($total_effiecy_aff_perc,2); ?></th>
                
                <th width="100"><? echo number_format($total_ex_factory_qty,2); ?></th>
                <th width="80"><? echo number_format($total_ex_factory_value,2); ?></th>
                <th width=""><? echo number_format($total_cm_value,2); ?></th>
            </tr>
            <tr>
                <th width="35" >&nbsp;</th>
                <th width="90" >Avg.</th>
                <th width="80" ><? echo number_format($total_knit/$count_knit,2); ?></th>
                <th width="80" ><? echo number_format($total_finishing/$count_finish,2); ?></th>
                <th width="80" ><? echo number_format($total_print/$printing,2); ?></th>
                <th width="80" ><? echo number_format($total_emb/$embing,2); ?></th>
                <th width="80"><? echo number_format($total_cutting_inhouse/$cuting_in,2); ?></th>
                <th width="80"><? echo number_format($total_cutting_outbound/$cuting_out,2); ?></th>
                <th width="80"><? echo number_format($total_cutting/ $cuting,2); ?></th>
                <th width="80"><? echo number_format($total_sew_inhouse/$sewing_in,2); ?></th>
                <th width="80"><? echo number_format($total_sew_outbound/$sewing_out,2); ?></th>
                <th width="80"><? echo number_format($total_sew/$sewing,2); ?></th>
                <th width="80"><? echo number_format($total_finishg_inhouse/$finish_in,2); ?></th>
                <th width="80"><? echo number_format($total_finish_outbound/$finish_out,2); ?></th>
                <th width="80"><? echo number_format($total_finish/$finish,2); ?></th>
                <th width="80"><? echo number_format($total_carton/$carton,2); ?></th>
                <th width="100"><? echo number_format($total_sewin_order_value/$ord_in,2); ?></th>
                <th width="80"><? echo number_format($total_sewout_order_value/$ord_out,2); ?></th>
                <th width="100"><? echo number_format($total_sew_order_value/$ord_tot,2); ?></th>
                <th width="100"><? //echo number_format($total_sewin_order_value/$ord_in,2); ?></th>
                <th width="100"><? //echo number_format($total_sewout_order_value/$ord_out,2); ?></th>
                <th width="100"><? //echo number_format($total_sew_order_value/$ord_tot,2); ?></th>
                <th width="100"><? echo number_format($total_ex_factory_qty/$ex_fac,2); ?></th>
                <th width="80"><? echo number_format($total_ex_factory_value/$ex_val,2); ?></th>
                <th width=""><? echo number_format($total_cm_value/$cm_val,2); ?></th>
            </tr>
        </tfoot>
    </table>
    </div>
    <? 
	}
	
	else if($operation==4)
	{
		$cbo_company=str_replace("'","",$cbo_company_id);
		$date_from=str_replace("'","",$txt_date_from);
		$date_to=str_replace("'","",$txt_date_to);
		if($cbo_company>0) $com_cond=" and a.company_id=$cbo_company"; else $com_cond="";
		if($date_from!="" && $date_to!="") $date_cond=" and a.receive_date between '$date_from' and '$date_to'"; else $date_cond="";
		
		$sql_day_target=sql_select("select target_date, sum(target_qnty) as qnty from  tna_grey_fab_target where status_active=1 and target_date between '$date_from' and '$date_to'  group by target_date");
		$target_qty_arr=array();
		foreach($sql_day_target as $row)
		{
			$target_qty_arr[change_date_format($row[csf("target_date")])]=$row[csf("qnty")];
		}
		
		$knitting_prod_sql=sql_select("select a.receive_date,
							sum(case when a.knitting_source=1 then b.grey_receive_qnty else 0 end) as knit_receive_inside,
							sum(case when a.knitting_source=3 then b.grey_receive_qnty else 0 end) as knit_receive_outside
							from inv_receive_master a, pro_grey_prod_entry_dtls b
							where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.entry_form=2 $com_cond $date_cond
							group by a.receive_date
							order by a.receive_date");
		
		//echo $knitting_prod_sql;
		$kintting_arr=array();
		foreach($knitting_prod_sql as $row)
		{
			$kintting_arr[change_date_format($row[csf("receive_date")])]['knit_receive_inside']=$row[csf("knit_receive_inside")];
			$kintting_arr[change_date_format($row[csf("receive_date")])]['knit_receive_outside']=$row[csf("knit_receive_outside")];
		}
		
		$sql_grey_delivery=sql_select("select a.issue_date, sum(b.issue_qnty) as current_delivery from inv_issue_master a, inv_grey_fabric_issue_dtls b where a.id=b.mst_id and a.entry_form=16 and a.issue_date between '$date_from' and '$date_to' $com_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.issue_date order by a.issue_date");
		
		$grey_delivery_arr=array();
		foreach($sql_grey_delivery as $row)
		{
			$grey_delivery_arr[change_date_format($row[csf("issue_date")])]['current_delivery']=$row[csf("current_delivery")];
		}
		$sql_batch=sql_select("select a.batch_date, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.batch_date between '$date_from' and '$date_to' $com_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.batch_date order by a.batch_date");
		
		$batch_arr=array();
		foreach($sql_batch as $row)
		{
			$batch_arr[change_date_format($row[csf("batch_date")])]['batch_qnty']=$row[csf("batch_qnty")];
		}
		$sql_dyeing=sql_select("select a.process_end_date, sum(c.batch_qnty) as dyeing_qnty from pro_fab_subprocess a, pro_batch_create_mst b, pro_batch_create_dtls c where a.batch_id=b.id and b.id=c.mst_id and a.process_end_date between '$date_from' and '$date_to' $com_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.entry_form=35 and a.load_unload_id=2  group by a.process_end_date order by a.process_end_date");
		
		$dyeing_arr=array();
		foreach($sql_dyeing as $row)
		{
			$dyeing_arr[change_date_format($row[csf("process_end_date")])]['dyeing_qnty']=$row[csf("dyeing_qnty")];
		}
		
		$finishing_prod_sql=sql_select("select a.receive_date,
							sum(case when a.knitting_source=1 then b.receive_qnty else 0 end) as fin_receive_inside,
							sum(case when a.knitting_source=3 then b.receive_qnty else 0 end) as fin_receive_outside
							from inv_receive_master a, pro_finish_fabric_rcv_dtls b
							where a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.entry_form=7 $com_cond $date_cond
							group by a.receive_date
							order by a.receive_date");
		//echo $knitting_prod_sql;
		$finishing_arr=array();
		foreach($finishing_prod_sql as $row)
		{
			$finishing_arr[change_date_format($row[csf("receive_date")])]['fin_receive_inside']=$row[csf("fin_receive_inside")];
			$finishing_arr[change_date_format($row[csf("receive_date")])]['fin_receive_outside']=$row[csf("fin_receive_outside")];
		}
		
		$sql_finish_delivery=sql_select("select a.issue_date, sum(b.issue_qnty) as current_delivery from inv_issue_master a,  inv_finish_fabric_issue_dtls b where a.id=b.mst_id and a.entry_form=18 and a.issue_date between '$date_from' and '$date_to' $com_cond  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.issue_date order by a.issue_date");
		
		$finish_delivery_arr=array();
		foreach($sql_finish_delivery as $row)
		{
			$finish_delivery_arr[change_date_format($row[csf("issue_date")])]['current_delivery']=$row[csf("current_delivery")];
		}
		
		?>
        <table width="1320px" cellpadding="0" cellspacing="0" id="caption" align="center">
            <tr>
            <td align="center" width="100%" colspan="14" class="form_caption"><strong style="font-size:18px">Company Name:<? echo $company_library[$cbo_company]; ?></strong></td>
            </tr> 
            <tr>  
               <td align="center" width="100%" colspan="14" class="form_caption" ><strong style="font-size:14px"><? echo $report_title; ?></strong></td>
            </tr>
            <tr>  
               <td align="center" width="100%" colspan="14" class="form_caption" ><strong style="font-size:14px"> <? echo "From : ".change_date_format(str_replace("'","",$txt_date_from))." To : ".change_date_format(str_replace("'","",$txt_date_to))."" ;?></strong></td>
            </tr>
            <tr>  
               <td width="100%" colspan="14" style="color:#FF0000; font-weight:bold;">Note: Without Receive Return & Issue Return.</td>
            </tr>  
        </table>
        <table width="1320px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all"> 
            <thead>
            	<tr>
                    <th width="30" rowspan="2" valign="middle">SL</th>
                    <th width="100" rowspan="2" valign="middle">Production Date</th>
                    <th width="100" rowspan="2" valign="middle">Day Target</th>
                    <th colspan="3">Knitting Section Production</th>
                    <th width="90" rowspan="2" valign="middle">Grey Delivery</th>
                    <th width="90" rowspan="2" valign="middle">Batching Done</th>
                    <th colspan="3">Dyeing Section Production</th>
                    <th colspan="3">Dyeing Finishing Production</th>
                    <th rowspan="2" valign="middle"  width="100">Fin Fab Delivery</th>
                </tr>
            	<tr>
                    <th width="90">Inside </th>
                    <th width="90">Outside</th>
                    <th width="90">Total</th>
                    <th width="90">Inside </th>
                    <th width="90">Outside</th>
                    <th width="90">Total</th>
                    <th width="90">Inside </th>
                    <th width="90">Outside</th>
                    <th width="90">Total</th>
                </tr>
            </thead>
        </table>
        <div style="max-height:300px; overflow-y:scroll; width:1338px" id="scroll_body">
        <table cellspacing="0" border="1" class="rpt_table"  width="1320px" rules="all" id="scroll_body" >
        	<tbody>
            	<?
				$i=1;$kit_in=$knit_out=$grand_knit=$grey_del=$batch_count=$dye_in=$dye_out=$grand_dye=$fini_in=$fini_out=$fin_tot_count=$fini_deve_count=$target_count=0;
				for($j=0;$j<$datediff;$j++)
				{
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
					$date_all=add_date(str_replace("'","",$txt_date_from),$j);
					$newdate =change_date_format($date_all);
					$tot_knit=$kintting_arr[$newdate]['knit_receive_inside']+$kintting_arr[$newdate]['knit_receive_outside'];
					$tot_dye=$dyeing_arr[$newdate]['dyeing_qnty']+$finishing_arr[$newdate]['fin_receive_outside'];
					$tot_fin=$finishing_arr[$newdate]['fin_receive_inside']+$finishing_arr[$newdate]['fin_receive_outside'];
					?>
                    <tr>
                    	<td width="30"><? echo $i; ?></td>
                        <td width="100" align="center"><? echo $newdate; ?></td>
                        <td width="100" align="right">
						<? 
							echo number_format($target_qty_arr[$newdate],2); 
							$total_target_qnty+=$target_qty_arr[$newdate];
							if($target_qty_arr[$newdate]>0) $target_count++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($kintting_arr[$newdate]['knit_receive_inside'],2);
							$total_knit_inside+=$kintting_arr[$newdate]['knit_receive_inside'];
							if($kintting_arr[$newdate]['knit_receive_inside']>0) $kit_in++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($kintting_arr[$newdate]['knit_receive_outside'],2); 
							$total_knit_outside+=$kintting_arr[$newdate]['knit_receive_outside'];
							if($kintting_arr[$newdate]['knit_receive_outside']>0) $knit_out++;   
						?></td>
                        <td width="90" align="right">
						<? 
							echo number_format($tot_knit,2);
							$grand_tot_knit+=$tot_knit;
							if($tot_knit>0) $grand_knit++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($grey_delivery_arr[$newdate]['current_delivery'],2);
							$total_grey_delivery+=$grey_delivery_arr[$newdate]['current_delivery'];
							if($grey_delivery_arr[$newdate]['current_delivery']>0) $grey_del++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($batch_arr[$newdate]['batch_qnty'],2);
							$total_batch+=$batch_arr[$newdate]['batch_qnty'];
							if($batch_arr[$newdate]['batch_qnty']>0) $batch_count++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($dyeing_arr[$newdate]['dyeing_qnty'],2); 
							$total_dye_in+=$dyeing_arr[$newdate]['dyeing_qnty'];
							if($dyeing_arr[$newdate]['dyeing_qnty']>0) $dye_in++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($finishing_arr[$newdate]['fin_receive_outside'],2); 
							$total_dye_out+=$finishing_arr[$newdate]['fin_receive_outside'];
							if($finishing_arr[$newdate]['fin_receive_outside']>0) $dye_out++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($tot_dye,2); 
							$grand_tot_dyeing+=$tot_dye;
							if($tot_dye>0) $grand_dye++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($finishing_arr[$newdate]['fin_receive_inside'],2);
							$total_finish_in+=$finishing_arr[$newdate]['fin_receive_inside'];
							if($finishing_arr[$newdate]['fin_receive_inside']>0) $fini_in++;   
						?></td>
                        <td width="90" align="right">
						<? 
							echo number_format($finishing_arr[$newdate]['fin_receive_outside'],2); 
							$total_finish_out+=$finishing_arr[$newdate]['fin_receive_outside'];
							if($finishing_arr[$newdate]['fin_receive_outside']>0) $fini_out++;   
						?>
                        </td>
                        <td width="90" align="right">
						<? 
							echo number_format($tot_fin,2); 
							$grand_tot_finish+=$tot_fin;
							if($tot_fin>0) $fin_tot_count++;   
						?>
                        </td>
                        <td align="right"  width="100">
						<? 
							echo number_format($finish_delivery_arr[$newdate]['current_delivery'],2);
							$total_finish_delivery+=$finish_delivery_arr[$newdate]['current_delivery'];
							if($finish_delivery_arr[$newdate]['current_delivery']>0) $fini_deve_count++;   
						?>
                        </td>
                    </tr>
                    <?
					$i++;
				}
				?>
            </tbody>
        </table>
        </div>
        <table width="1320px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all">
        	<tfoot>
                <tr>
                    <th width="30"></th>
                    <th width="100">Total:</th>
                    <th width="100"><? echo number_format($total_target_qnty,2); ?></th>
                    <th width="90"><? echo number_format($total_knit_inside,2); ?></th>
                    <th width="90"><? echo number_format($total_knit_outside,2); ?></th>
                    <th width="90"><? echo number_format($grand_tot_knit,2); ?></th>
                    <th width="90"><? echo number_format($total_grey_delivery,2); ?></th>
                    <th width="90"><? echo number_format($total_batch,2); ?></th>
                    <th width="90"><? echo number_format($total_dye_in,2); ?></th>
                    <th width="90"><? echo number_format($total_dye_out,2); ?></th>
                    <th width="90"><? echo number_format($grand_tot_dyeing,2); ?></th>
                    <th width="90"><? echo number_format($total_finish_in,2); ?></th>
                    <th width="90"><? echo number_format($total_finish_out,2); ?></th>
                    <th width="90"><? echo number_format($grand_tot_finish,2); ?></th>
                    <th width="100"><? echo number_format($total_finish_delivery,2); ?></th>
                </tr>
                
                <tr>
                    <th width="30"></th>
                    <th width="100">Average:</th>
                    <th width="100"><? $target_avg=$total_target_qnty/$target_count; echo number_format($target_avg,2); ?></th>
                    <th width="90"><? $kit_in_avg=$total_knit_inside/$kit_in; echo number_format($kit_in_avg,2); ?></th>
                    <th width="90"><? $kit_out_avg=$total_knit_outside/$knit_out; echo number_format($kit_out_avg,2); ?></th>
                    <th width="90"><? $grand_kint_avg=$grand_tot_knit/$grand_knit; echo number_format($grand_kint_avg,2); ?></th>
                    <th width="90"><? $grery_dev_avg=$total_grey_delivery/$grey_del; echo number_format($grery_dev_avg,2); ?></th>
                    <th width="90"><? $batch_avg=$total_batch/$batch_count; echo number_format($batch_avg,2); ?></th>
                    <th width="90"><? $dye_in_avg=$total_dye_in/$dye_in; echo number_format($dye_in_avg,2); ?></th>
                    <th width="90"><? $dye_out_avg=$total_dye_out/$dye_out; echo number_format($dye_out_avg,2); ?></th>
                    <th width="90"><? $grand_dye_avg=$grand_tot_dyeing/$grand_dye; echo number_format($grand_dye_avg,2); ?></th>
                    <th width="90"><? $fin_in_avg=$total_finish_in/$fini_in; echo number_format($fin_in_avg,2); ?></th>
                    <th width="90"><? $fin_out_avg=$total_finish_out/$fini_out; echo number_format($fin_out_avg,2); ?></th>
                    <th width="90"><? $garnd_fin_avg=$grand_tot_finish/$fin_tot_count; echo number_format($garnd_fin_avg,2); ?></th>
                    <th  width="100"><? $fin_delivery_avg=$total_finish_delivery/$fini_deve_count; echo number_format($fin_delivery_avg,2); ?></th>
                </tr>
                
            </tfoot> 
        </table>
        <?
		
		
		
	}
	
	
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

if($action=="grey_receive_qnty")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date." ".$po_id;die;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Knitting <? echo change_date_format($date);  ?></b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Knitting Qty</th>
           </tr>
        </thead>
    <?
		$order_array=array();
		$po_sql="select b.id, a.buyer_name, a.job_no_prefix_num, a.style_ref_no, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
		$po_sql_result=sql_select($po_sql);
		foreach ($po_sql_result as $row)
		{
			$order_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$order_array[$row[csf('id')]]['po_number']=$row[csf('po_number')];
			$order_array[$row[csf('id')]]['buyer_name']=$row[csf('buyer_name')];
			$order_array[$row[csf('id')]]['style_ref_no']=$row[csf('style_ref_no')];
		}
		
        $total_grey_receive_qnty=0;
		if($db_type==0)
		{
			$knited_query="select a.receive_date as production_date, sum(c.quantity) as kniting_qnty, c.po_breakdown_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id='$company_id' and a.receive_date='$date' and a.entry_form=2 and c.entry_form=2 and c.trans_type=1 and a.item_category=13 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 group by a.receive_date, c.po_breakdown_id";
		}
		else if($db_type==2)
		{	$date2=change_date_format($date,'','',1);
			$knited_query="select a.receive_date as production_date, sum(c.quantity) as kniting_qnty, c.po_breakdown_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id='$company_id' and a.receive_date='$date2' and a.entry_form=2 and c.entry_form=2 and c.trans_type=1 and a.item_category=13 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 group by a.receive_date, c.po_breakdown_id";
		}
		
		$knited_query_result=sql_select($knited_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($knited_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $order_array[$row[csf('po_breakdown_id')]]['job']; ?></td>
                <td width="100px"><? echo $order_array[$row[csf('po_breakdown_id')]]['po_number']; ?></td>
                <td width="100px"><? echo $buyerArr[$order_array[$row[csf('po_breakdown_id')]]['buyer_name']]; ?></td>
                <td width="120px"><? echo $order_array[$row[csf('po_breakdown_id')]]['style_ref_no']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('kniting_qnty')],2); $total_grey_receive_qnty+=$row[csf('kniting_qnty')]; ?></td>
			</tr>
			<?
			$i++;
        }//while ($row=mysql_fetch_array($company_sql)) 
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_grey_receive_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="finish_receive_qnty")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date." ".$po_id;die;//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Finishing <? echo change_date_format($date);  ?></b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Finishing Qty</th>
           </tr>
        </thead>
    <?
		$order_array=array();
		$po_sql="select b.id, a.buyer_name, a.job_no_prefix_num, a.style_ref_no, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
		$po_sql_result=sql_select($po_sql);
		foreach ($po_sql_result as $row)
		{
			$order_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$order_array[$row[csf('id')]]['po_number']=$row[csf('po_number')];
			$order_array[$row[csf('id')]]['buyer_name']=$row[csf('buyer_name')];
			$order_array[$row[csf('id')]]['style_ref_no']=$row[csf('style_ref_no')];
		}        
		
		$total_finish_qnty=0;
		if($db_type==0)
		{
			$finish_query="select a.receive_date as production_date, sum(c.quantity) as finishing_qnty, c.po_breakdown_id from  inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id='$company_id' and a.receive_date='$date' and a.entry_form=7 and a.item_category=2 and c.entry_form=7 and c.trans_type=1 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by a.receive_date, c.po_breakdown_id";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$finish_query="select a.receive_date as production_date, sum(c.quantity) as finishing_qnty, c.po_breakdown_id from  inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id='$company_id' and a.receive_date='$date2' and a.entry_form=7 and a.item_category=2 and c.entry_form=7 and c.trans_type=1 and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by a.receive_date, c.po_breakdown_id";
		}
		
		$finish_query_result=sql_select($finish_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($finish_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $order_array[$row[csf('po_breakdown_id')]]['job']; ?></td>
                <td width="100px"><? echo $order_array[$row[csf('po_breakdown_id')]]['po_number']; ?></td>
                <td width="100px"><? echo $buyerArr[$order_array[$row[csf('po_breakdown_id')]]['buyer_name']]; ?></td>
                <td width="120px"><? echo$order_array[$row[csf('po_breakdown_id')]]['style_ref_no']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('finishing_qnty')],2); $total_finish_qnty+=$row[csf('finishing_qnty')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_finish_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="printreceived")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Printing (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Printing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_printing_qnty=0;
		if($db_type==0)
		{
			$printing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=3 and embel_name=1 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$printing_query="select sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=3 and embel_name=1 and status_active=1 and is_deleted=0  group by po_break_down_id";
		}
	
		$printing_query_result=sql_select($printing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($printing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_printing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_printing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="emb_qnty")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Embellishment (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Embellishment Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_embellishment_qnty=0;
		if($db_type==0)
		{
			$embellishment_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=3 and embel_name=2 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$embellishment_query="select  sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=3 and embel_name=2 and status_active=1 and is_deleted=0  group by po_break_down_id";
		}
		
		$embellishment_query_result=sql_select($embellishment_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($embellishment_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_embellishment_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_embellishment_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="cutting_inhouse")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Cutting In House (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po Number</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Cutting Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
	
        $total_cutting_qnty=0;
		if($db_type==0)
		{
			$cutting_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=1 and production_source=1 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$cutting_query="select sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=1 and production_source=1 and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $printing_query;
		$cutting_query_result=sql_select($cutting_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($cutting_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_cutting_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_cutting_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="cutting_subcontract")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Cutting Sub-Contract (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po Number</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Cutting Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
	
        $total_cutting_qnty=0;
		if($db_type==0)
		{
			$cutting_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=1 and production_source=3 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$cutting_query="select sum(production_quantity) as production_quantity,po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=1 and production_source=3 and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $cutting_query;
		$cutting_query_result=sql_select($cutting_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($cutting_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_cutting_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_cutting_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="cutting")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Cutting Total (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po Number</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Cutting Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
	
        $total_cutting_qnty=0;
		if($db_type==0)
		{
			$cutting_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=1 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$cutting_query="select sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=1 and status_active=1 and is_deleted=0  group by po_break_down_id";
		}
		
		$cutting_query_result=sql_select($cutting_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($cutting_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style'] ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_cutting_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_cutting_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="sewingout_subcontract")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Sewing Sub-Contract (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Sewing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
	
        $total_sewing_qnty=0;
		if($db_type==0)
		{
			$sewing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=5 and production_source=3 and status_active=1 and is_deleted=0 ";
		}
		else if($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$sewing_query="select sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=5 and production_source=3 and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $sewing_query;
		$sewing_query_result=sql_select($sewing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($sewing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_sewing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_sewing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="sewingout_inhouse")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Sewing In House (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Sewing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_sewing_qnty=0;
		if($db_type==0)
		{
			$sewing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=5 and production_source=1 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			 $date2=change_date_format($date,'','',1);
			$sewing_query="select  sum(production_quantity) as production_quantity,  po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=5 and production_source=1 and status_active=1 and is_deleted=0  group by po_break_down_id";
		}
		
		$sewing_query_result=sql_select($sewing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($sewing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_sewing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_sewing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="sewingout")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="100%">
        <thead>
            <tr>
                <th colspan="6"><b>Sewing Total (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Sewing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_sewing_qnty=0;
		if($db_type==0)
		{
			$sewing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=5 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$sewing_query="select sum(production_quantity) as production_quantity,  po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=5 and status_active=1 and is_deleted=0 group by po_break_down_id ";
		}
		
		//echo $sewing_query;
		$sewing_query_result=sql_select($sewing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($sewing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_sewing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_sewing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="finish_inhouse")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Finishing In House (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Finishing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_finishing_qnty=0;
		if($db_type==0)
		{
			$finishing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=8 and production_source=1 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$finishing_query="select id,sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=8 and production_source=1 and status_active=1 and is_deleted=0 group by id,po_break_down_id";
		}
		
		$finishing_query_result=sql_select($finishing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($finishing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_finishing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_finishing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="finish_subcontract")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="100%">
        <thead>
            <tr>
                <th colspan="6"><b>Finishing Sub-Contract (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po No</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Finishing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_finishing_qnty=0;
		if($db_type==0)
		{
			$finishing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=8 and production_source=3 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$finishing_query="select  sum(production_quantity) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=8 and production_source=3 and status_active=1 and is_deleted=0  group by po_break_down_id";
		}
		//echo $sewing_query;
		$finishing_query_result=sql_select($finishing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($finishing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_finishing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_finishing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="finish")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720">
        <thead>
            <tr>
                <th colspan="6"><b>Finishing (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po Number</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Finishing Qty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
		
        $total_finishing_qnty=0;
		if($db_type==0)
		{
			$finishing_query="select id, sum(production_quantity) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=8 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$finishing_query="select  sum(production_quantity) as production_quantity,po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=8 and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $sewing_query;
		$finishing_query_result=sql_select($finishing_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($finishing_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_finishing_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_finishing_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="carton")
{
	extract($_REQUEST);
	echo load_html_head_contents("Production Report", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720px">
        <thead>
            <tr>
                <th colspan="6"><b>Carton (<? echo change_date_format($date);  ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="100px">Po Number</th>
                <th width="100px">Buyer</th>
                <th width="120px">Style</th>
                <th width="90px">Carton Qnty</th>
           </tr>
        </thead>
    <?
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		}
        $total_carton_qnty=0;
		if($db_type==0)
		{
			$carton_query="select id, sum(carton_qty) as production_quantity, production_date, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date' and production_type=8 and status_active=1 and is_deleted=0 ";
		}
		elseif($db_type==2)
		{
			$date2=change_date_format($date,'','',1);
			$carton_query="select  sum(carton_qty) as production_quantity, po_break_down_id from pro_garments_production_mst where company_id like '$company_id' and production_date='$date2' and production_type=8 and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $carton_query;
		$carton_query_result=sql_select($carton_query);
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
        $i=1;
        foreach ($carton_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('production_quantity')],2); $total_carton_qnty+=$row[csf('production_quantity')]; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th width="90px"><? echo number_format($total_carton_qnty,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="ex_factory_qty_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("Ex-Factory Qty Popup", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720px">
        <thead>
            <tr>
                <th colspan="7"><b>Ex-Factory Date (<? echo change_date_format($date); ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="120px">Buyer</th>
                <th width="120px">Style</th>
                <th width="120px">Po Number</th>
                <th width="100px">Ex-Factory Qty</th>
                <th>Ex-Factory Value</th>
           </tr>
        </thead>
    <?
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
		
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no_prefix_num, a.buyer_name, a.style_ref_no, a.total_set_qnty, b.id, b.po_number, b.unit_price from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['unit_price']=$row[csf('unit_price')];
			$po_array[$row[csf('id')]]['set_qnty']=$row[csf('total_set_qnty')];
		}
		
		if($db_type==0)
		{
			$date_cond=$date;
		}
		elseif($db_type==2)
		{
			$date_cond=change_date_format($date,'','',1);
		}
		$exfactory_query="select ex_factory_date, po_break_down_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where ex_factory_date='$date_cond' and status_active=1 and is_deleted=0 group by ex_factory_date, po_break_down_id";

		$exfactory_query_result=sql_select($exfactory_query); $i=1; //$total_exfactory_qnty=0;
        foreach ($exfactory_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			$ex_factory_val=$row[csf("ex_factory_qnty")]*($po_array[$row[csf("po_break_down_id")]]['unit_price']/$po_array[$row[csf("po_break_down_id")]]['set_qnty']);
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="120px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="120px"><? echo $po_array[$row[csf('po_break_down_id')]]['po'];; ?></td>
                <td width="100px" align="right"><? echo number_format($row[csf('ex_factory_qnty')],2); $total_ex_factory_qnty+=$row[csf('ex_factory_qnty')]; ?></td>
                <td align="right"><? echo number_format($ex_factory_val,2); $total_exfactory_value+=$ex_factory_val; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th><? echo number_format($total_ex_factory_qnty,2) ?></th>
            <th><? echo number_format($total_exfactory_value,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="cm_value_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("CM Value Popup", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720px">
        <thead>
            <tr>
                <th colspan="8"><b>CM Value Popup (<? echo change_date_format($date); ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="110px">Buyer</th>
                <th width="110px">Style</th>
                <th width="110px">Po Number</th>
                <th width="90px">Sewing Qty</th>
                <th width="90px">CM Per Pcs</th>
                <th>CM Value</th>
           </tr>
        </thead>
    <?
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
		$costing_per_arr = return_library_array("select job_no, costing_per from wo_pre_cost_mst","job_no","costing_per"); 
		$tot_cost_arr = return_library_array("select job_no, cm_for_sipment_sche from wo_pre_cost_dtls","job_no","cm_for_sipment_sche"); 
		
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, a.total_set_qnty, b.id, b.po_number, b.unit_price from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job_no']=$row[csf('job_no')];
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['unit_price']=$row[csf('unit_price')];
			$po_array[$row[csf('id')]]['set_qnty']=$row[csf('total_set_qnty')];
		}
		
		if($db_type==0)
		{
			$date_cond=$date;
		}
		elseif($db_type==2)
		{
			$date_cond=change_date_format($date,'','',1);
		}
		$cm_query="SELECT production_date, po_break_down_id, sum(production_quantity) AS sewing_qnty from pro_garments_production_mst where company_id='$company_id' and production_date='$date_cond' and production_type =5 and is_deleted=0 and status_active=1 group by production_date, po_break_down_id";

		$cm_query_result=sql_select($cm_query); $i=1; //$total_exfactory_qnty=0;
        foreach ($cm_query_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			$cm_val=$row[csf("sewing_qnty")]*($po_array[$row[csf("po_break_down_id")]]['unit_price']/$po_array[$row[csf("po_break_down_id")]]['set_qnty']);
			
			$costing_per=$costing_per_arr[$po_array[$row[csf('po_break_down_id')]]['job_no']];
			if($costing_per==1) $dzn_qnty=12;
			else if($costing_per==3) $dzn_qnty=12*2;
			else if($costing_per==4) $dzn_qnty=12*3;
			else if($costing_per==5) $dzn_qnty=12*4;
			else $dzn_qnty=1;
						
			$dzn_qnty=$dzn_qnty*$po_array[$row[csf("po_break_down_id")]]['set_qnty'];
			$cm_per_pcs=$tot_cost_arr[$po_array[$row[csf('po_break_down_id')]]['job_no']]/$dzn_qnty;
			$cm_value=($tot_cost_arr[$po_array[$row[csf('po_break_down_id')]]['job_no']]/$dzn_qnty)*$row[csf('sewing_qnty')];
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="110px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['po'];; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf('sewing_qnty')],2); $total_cm_qnty+=$row[csf('sewing_qnty')]; ?></td>
                <td width="90px" align="right"><? echo number_format($cm_per_pcs,2); $total_cm_per_pcs+=$cm_per_pcs; ?></td>
                <td align="right"><? echo number_format($cm_value,2); $total_cm_value+=$cm_value; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th><? echo number_format($total_cm_qnty,2) ?></th>
            <th><? //echo number_format($total_cm_per_pcs,2) ?></th>
            <th><? echo number_format($total_cm_value,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="ord_sew_inhouse")
{
	extract($_REQUEST);
	echo load_html_head_contents("Inhouse Order Value (On Sewing Qty) Popup", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720px">
        <thead>
            <tr>
                <th colspan="8"><b>Inhouse Order Value (On Sewing Qty) Popup (<? echo change_date_format($date); ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="110px">Buyer</th>
                <th width="110px">Style</th>
                <th width="110px">Po Number</th>
                <th width="90px">Sewing Qty</th>
                <th width="90px">Unite Price</th>
                <th>Sewing Ord. Qty</th>
           </tr>
        </thead>
    <?
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
		$costing_per_arr = return_library_array("select job_no, costing_per from wo_pre_cost_mst","job_no","costing_per"); 
		$tot_cost_arr = return_library_array("select job_no, cm_for_sipment_sche from wo_pre_cost_dtls","job_no","cm_for_sipment_sche"); 
		
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, a.total_set_qnty, b.id, b.po_number, b.unit_price from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job_no']=$row[csf('job_no')];
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['unit_price']=$row[csf('unit_price')];
			$po_array[$row[csf('id')]]['set_qnty']=$row[csf('total_set_qnty')];
		}
		
		if($db_type==0)
		{
			$date_cond=$date;
		}
		elseif($db_type==2)
		{
			$date_cond=change_date_format($date,'','',1);
		}
		$ord_sew_inhouse_sql="SELECT production_date, po_break_down_id, sum(production_quantity) AS sewing_qnty from pro_garments_production_mst where company_id='$company_id' and production_date='$date_cond' and is_deleted=0 and production_type=5 and production_source=1 and status_active=1 group by production_date, po_break_down_id order by production_date asc";
			
		$ord_sew_inhouse_sql_result=sql_select($ord_sew_inhouse_sql); $i=1; //$total_exfactory_qnty=0;
        foreach ($ord_sew_inhouse_sql_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			$ord_sew_val=$row[csf("sewing_qnty")]*$po_array[$row[csf("po_break_down_id")]]['unit_price'];
			
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="110px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['po'];; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf("sewing_qnty")],2); $total_sewing_qnty+=$row[csf("sewing_qnty")]; ?></td>
                <td width="90px" align="right"><? echo number_format($po_array[$row[csf("po_break_down_id")]]['unit_price'],2); $total_unit_price+=$po_array[$row[csf("po_break_down_id")]]['unit_price']; ?></td>
                <td align="right"><? echo number_format($ord_sew_val,2); $total_ord_sew_val+=$ord_sew_val; ?></td>
			</tr>
			<?
			$i++;
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th><? echo number_format($total_sewing_qnty,2) ?></th>
            <th><? //echo number_format($total_cm_per_pcs,2) ?></th>
            <th><? echo number_format($total_ord_sew_val,2) ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}

if($action=="smv_sewing_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("SMV (On Sewing Qty) Popup", "../../../", 1, 1,$unicode,'','');	
	//echo $date;//company_id
	?>
    <table border="1" class="rpt_table" rules="all" width="720px">
        <thead>
            <tr>
                <th colspan="8"><b>SMV (On Sewing Qty) Popup (<? echo change_date_format($date); ?>)</b></th>
            </tr>
            <tr>
            	<th width="30px">SL</th>
                <th width="70px">Job</th>
                <th width="110px">Buyer</th>
                <th width="110px">Style</th>
                <th width="110px">Po Number</th>
                <th width="90px">Sewing Qty</th>
                <th width="90px">SMV Produced Qty</th>
                <th>Efficiency</th>
           </tr>
        </thead>
    <?
        $buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
		
		$smv_source=return_field_value("smv_source","variable_settings_production","company_name in ($company_id) and variable_list=25 and status_active=1 and is_deleted=0");
		//echo $smv_source;die;
		if($smv_source=="") $smv_source=0; else $smv_source=$smv_source;
		$item_smv_array=array();
		//$smv_source=2;
		if($smv_source==3)
		{
			$sql_item="select b.id, a.sam_style, a.gmts_item_id from ppl_gsd_entry_mst a, wo_po_break_down b where b.job_no_mst=a.po_job_no and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1";
			$resultItem=sql_select($sql_item);
			foreach($resultItem as $itemData)
			{
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]=$itemData[csf('sam_style')];
			}
		}
		else
		{
			$sql_item="select b.id, a.set_break_down, c.gmts_item_id, c.set_item_ratio, c.smv_pcs, c.smv_pcs_precost from wo_po_details_master a, wo_po_break_down b, wo_po_details_mas_set_details c where b.job_no_mst=a.job_no and b.job_no_mst=c.job_no and a.company_name in ($company_id) and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1";
			$resultItem=sql_select($sql_item);
			foreach($resultItem as $itemData)
			{
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]['smv_pcs']=$itemData[csf('smv_pcs')];
				$item_smv_array[$itemData[csf('id')]][$itemData[csf('gmts_item_id')]]['smv_pcs_precost']=$itemData[csf('smv_pcs_precost')];
			}
		}
			
		$po_array=array();
		$query_po_break_down=sql_select("select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, a.total_set_qnty, b.id, b.po_number, b.unit_price from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach ($query_po_break_down as $row)
		{
			$po_array[$row[csf('id')]]['job_no']=$row[csf('job_no')];
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['unit_price']=$row[csf('unit_price')];
			$po_array[$row[csf('id')]]['set_qnty']=$row[csf('total_set_qnty')];
		}
		
		if($db_type==0) { $date_cond=$date; } elseif($db_type==2) { $date_cond=change_date_format($date,'','',1); }
		$smv_array=array();
		$tpd_data_arr=sql_select( "select a.pr_date, sum(a.target_per_hour*a.working_hour) tpd, sum(a.man_power*a.working_hour) tsmv from prod_resource_dtls a, prod_resource_mst b where b.id=a.mst_id and b.company_id='$company_id' and a.pr_date='$date_cond' and a.is_deleted=0 and b.is_deleted=0 group by  a.pr_date");
        foreach($tpd_data_arr as $row)
        {
			$production_date=date("Y-m-d", strtotime($row[csf('pr_date')])); 
           // $tpdArr[$production_date]+=$row[csf('tpd')];
			$smv_array[change_date_format($production_date)]['smv']=$row[csf('tsmv')]*60;
        }
		//var_dump ($smv_array);
		$ord_sew_inhouse_sql="SELECT production_date, po_break_down_id, item_number_id, sum(production_quantity) AS sewing_qnty from pro_garments_production_mst where company_id='$company_id' and production_date='$date_cond' and is_deleted=0 and production_type=5 and production_source=1 and status_active=1 group by production_date, po_break_down_id, item_number_id order by production_date asc";
					
		$ord_sew_inhouse_sql_result=sql_select($ord_sew_inhouse_sql); $i=1;
        foreach ($ord_sew_inhouse_sql_result as $row)  
        {
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			$production_date=change_date_format(date("Y-m-d", strtotime($row[csf('production_date')]))); 
			$item_smv=0;
			if($smv_source==2)
			{
				$item_smv=$item_smv_array[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]]['smv_pcs_precost'];
			}
			else if($smv_source==3)
			{
				$item_smv=$item_smv_array[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]];	
			}
			else
			{
				$item_smv=$item_smv_array[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]]['smv_pcs'];	
			}
			$ord_sew_smv=$row[csf("sewing_qnty")]*$item_smv;
			$effiecy_aff_perc=$ord_sew_smv/$smv_array[$production_date]['smv']*100;
			?>
			<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
            	<td width="30px"><? echo $i; ?></td>
                <td width="70px"><? echo $po_array[$row[csf('po_break_down_id')]]['job']; ?></td>
                <td width="110px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['style']; ?></td>
                <td width="110px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></td>
                <td width="90px" align="right"><? echo number_format($row[csf("sewing_qnty")],2); $total_sewing_qnty+=$row[csf("sewing_qnty")]; ?></td>
                <td width="90px" align="right"><? echo number_format($ord_sew_smv,2); $total_ord_sew_smv+=$ord_sew_smv; ?></td>
                <td align="right"><? echo number_format($effiecy_aff_perc,2); $total_effiecy_aff_perc+=$effiecy_aff_perc; ?></td>
			</tr>
			<?
			$i++; 
        }
        ?>
        <tfoot>
            <th colspan="5">Total</th>
            <th><? echo number_format($total_sewing_qnty,2); ?></th>
            <th><? echo number_format($total_ord_sew_smv,2); ?></th>
            <th><? echo number_format($total_effiecy_aff_perc,2); ?></th>
        </tfoot>
    </table>
	<?
    exit();	
}
?>