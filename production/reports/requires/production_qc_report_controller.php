<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');
$user_id = $_SESSION['logic_erp']["user_id"];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------------------------------

if ($action=="load_drop_down_location")
{
	//echo "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name";die;
	echo create_drop_down( "cbo_location", 110, "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "-- Select --", $selected, "load_drop_down( 'requires/production_qc_report_controller', $data+'_'+this.value, 'load_drop_down_floor', 'floor_td' );",0 );     	 
}

if ($action=="load_drop_down_floor")
{
	$data=explode("_",$data);
	echo create_drop_down( "cbo_floor", 110, "select id,floor_name from lib_prod_floor where status_active =1 and is_deleted=0 and company_id=$data[0] and location_id='$data[1]' order by floor_name","id,floor_name", 1, "-- Select --", $selected, "",0 );     	 
}

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 110, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "-- Select --", $selected, "" );     	 
	exit();
}

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$buyerArr = return_library_array("select id,short_name from lib_buyer where status_active=1 and is_deleted=0","id","short_name"); 
	$lineArr = return_library_array("select id,line_name from lib_sewing_line order by id","id","line_name"); 
	$prod_reso_line_arr=return_library_array( "select id, line_number from prod_resource_mst",'id','line_number');
	
	if($db_type==2)
	{
		$prod_reso_arr=return_library_array( "select a.id, b.line_name from prod_resource_mst a, lib_sewing_line b where  REGEXP_SUBSTR( a.line_number, '[^,]+', 1)=b.id order by b.floor_name, b.sewing_line_serial","id","line_name");
	}
	else if($db_type==0)
	{
		$prod_reso_arr=return_library_array( "select a.id, b.line_name from prod_resource_mst a, lib_sewing_line b where  SUBSTRING_INDEX( a.line_number, ' , ', 1)=b.id order by b.floor_name, b.sewing_line_serial","id","line_name");
	}
	
	$location = str_replace("'","",$cbo_location);
	
	if(str_replace("'","",$cbo_company_name)==0)$company_name=""; else $company_name=" and a.company_id=$cbo_company_name";
	if(str_replace("'","",$cbo_buyer_name)==0)$buyer_name="";else $buyer_name=" and b.buyer_name=$cbo_buyer_name";
	if(str_replace("'","",trim($txt_date_from))=="" || str_replace("'","",trim($txt_date_to))=="") $txt_date="";
	else $txt_date=" and a.production_date between $txt_date_from and $txt_date_to";
	$fromDate = change_date_format( str_replace("'","",trim($txt_date_from)) );
	$toDate = change_date_format( str_replace("'","",trim($txt_date_to)) );
	if ($location==0) $location_cond=""; else $location_cond=" and a.location=".$location." "; 
	if(str_replace("'","",$cbo_floor)==0) $floor_name="";else $floor_name=" and a.floor_id=$cbo_floor";
	$prod_type=str_replace("'","",$cbo_production_type);
	if($type==1)
	{
		if ($prod_type==5)
		{
			$colspan=36;
			$tbl_width=3100;
		}
		else
		{
			$colspan=35;
			$tbl_width=3000;
		}
		ob_start();
		?>
		<div>
		<table width="<? echo $tbl_width; ?>" cellspacing="0">
			<tr class="form_caption" style="border:none;">
				<td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:14px; font-weight:bold" ><? echo $report_title; ?> (<? echo $production_type[$prod_type]; ?>)</td>
			</tr>
			<tr style="border:none;">
				<td colspan="<? echo $colspan; ?>" align="center" style="border:none; font-size:16px; font-weight:bold">
				Company Name:<? echo $company_library[str_replace("'","",$cbo_company_name)]; ?>                                
				</td>
			</tr>
			<tr style="border:none;">
				<td colspan="<? echo $colspan; ?>" align="center" style="border:none;font-size:12px; font-weight:bold">
				<? echo "From $fromDate To $toDate" ;?>
				</td>
			</tr>
		</table>
		<br /> 
		<table width="<? echo $tbl_width; ?>" cellspacing="0" border="1" class="rpt_table" rules="all" id="" >
			<thead>
				<tr>
					<th width="30" rowspan="2">Sl.</th>    
					<th width="100" rowspan="2">Buyer Name</th>
					<th width="100" rowspan="2">Order No</th>
					<th width="100" rowspan="2">Order Qty</th>
					<? if ($prod_type==5) {?><th width="100" rowspan="2">Line No</th><? }?>
					<th colspan="19">Defect Counting Alter</th>
					<th colspan="2">Defect Counting Spot</th>
					
					<th width="100" rowspan="2">Total Gmts Alter</th>
					<th width="90" rowspan="2">Alter % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Spot</th>
					<th width="90" rowspan="2">Spot % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Reject</th>
					
					<th width="90" rowspan="2">Reject % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Defect</th>
					<th width="90" rowspan="2">Defect % To Total QC</th>
					<th width="100" rowspan="2">Total Qc Passed Pcs.</th>
					<th width="100" rowspan="2">Total QC Pcs.</th>
				 </tr>
				 <tr>
					<? foreach($sew_fin_alter_defect_type as $id=>$val) { ?>
					<th width="80"><? echo $val; ?></th>
					<? } foreach($sew_fin_spot_defect_type as $key=>$value) {?>
					<th width="80"><? echo $value; ?></th>
					<? }?>
				 </tr>
			</thead>
		</table>
		<div style="width:<? echo $tbl_width+17; ?>px; max-height:350px; overflow-y:scroll" id="scroll_body" > 
		<table width="<? echo $tbl_width; ?>" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id=""><!--table_body-->
		<?
		$po_array=array();
		$po_sql=sql_select("select a.buyer_name, b.id, b.po_number, sum(b.po_quantity) as po_quantity from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.buyer_name, b.id, b.po_number");
		foreach($po_sql as $row)
		{
			$po_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
			$po_array[$row[csf('id')]]['po']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['po_qty']=$row[csf('po_quantity')];
		}
		
		if(str_replace("'","",$cbo_company_name)==0) $company_qc_cond=""; else $company_qc_cond=" and company_id=$cbo_company_name";
		//if(str_replace("'","",$cbo_buyer_name)==0)$buyer_name="";else $buyer_name=" and b.buyer_name=$cbo_buyer_name";
		if(str_replace("'","",trim($txt_date_from))=="" || str_replace("'","",trim($txt_date_to))=="") $txt_date_qc_cond="";
		else $txt_date_qc_cond=" and production_date between $txt_date_from and $txt_date_to";
		$fromDate = change_date_format( str_replace("'","",trim($txt_date_from)) );
		$toDate = change_date_format( str_replace("'","",trim($txt_date_to)) );
		if ($location==0) $location_qc_cond=""; else $location_qc_cond=" and location=".$location." "; 
		if(str_replace("'","",$cbo_floor)==0) $floor_name_cond="";else $floor_name_cond=" and floor_id=$cbo_floor";
	
		
		$prod_qty_arr=array();
		$prod_sql=sql_select("select po_break_down_id, sewing_line, sum(production_quantity) as qs_pass_qty, sum(alter_qnty) as alter_qnty, sum(reject_qnty) as reject_qnty, sum(spot_qnty) as spot_qnty from pro_garments_production_mst where production_type='$prod_type' and status_active=1 and is_deleted=0 $company_qc_cond $txt_date_qc_cond $location_qc_cond $floor_name_cond group by po_break_down_id, sewing_line");
		foreach($prod_sql as $rowVal)
		{
			$prod_qty_arr[$rowVal[csf('po_break_down_id')]][$rowVal[csf('sewing_line')]]['qc']=$rowVal[csf('qs_pass_qty')];
			$prod_qty_arr[$rowVal[csf('po_break_down_id')]][$rowVal[csf('sewing_line')]]['alt']=$rowVal[csf('alter_qnty')];
			$prod_qty_arr[$rowVal[csf('po_break_down_id')]][$rowVal[csf('sewing_line')]]['spt']=$rowVal[csf('spot_qnty')];
			$prod_qty_arr[$rowVal[csf('po_break_down_id')]][$rowVal[csf('sewing_line')]]['rjt']=$rowVal[csf('reject_qnty')];
		}
		
		$sql = "select a.po_break_down_id, a.prod_reso_allo, a.sewing_line,";
		foreach($sew_fin_alter_defect_type as $id=>$val) {
			$sql.= "sum(case when b.defect_type_id=1 and b.defect_point_id=$id then b.defect_qty else 0 end) as altdefect_qty_$id,";
		}
		foreach($sew_fin_spot_defect_type as $key=>$val) {
			$sql.= "sum(case when b.defect_type_id=2 and b.defect_point_id=$key then b.defect_qty else 0 end) as sptdefect_qty_$key,";
		}
		$sql.= "sum(a.spot_qnty) as spot_qty  
		 from pro_garments_production_mst a, pro_gmts_prod_dft b where a.production_type='$prod_type' and a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 $company_name $txt_date $location_cond $floor_name group by a.po_break_down_id, a.prod_reso_allo, a.sewing_line order by a.po_break_down_id";
		//echo $sql;
		$i=1;
		$result = sql_select($sql); $alt_dft_qty=array(); $spt_dft_qty=array();
		//echo $sql;
		foreach($result as $row)
		{
			if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF";
			$qc_pass_qty=0; $alter_qty=0; $spot_qty=0; $reject_qty=0;
			$qc_pass_qty=$prod_qty_arr[$row[csf('po_break_down_id')]][$row[csf('sewing_line')]]['qc'];
			$alter_qty=$prod_qty_arr[$row[csf('po_break_down_id')]][$row[csf('sewing_line')]]['alt'];
			$spot_qty=$prod_qty_arr[$row[csf('po_break_down_id')]][$row[csf('sewing_line')]]['spt'];
			$reject_qty=$prod_qty_arr[$row[csf('po_break_down_id')]][$row[csf('sewing_line')]]['rjt'];
			
			if($row[csf("prod_reso_allo")]==1)
			{
				$line_resource_mst_arr=explode(",",$prod_reso_line_arr[$row[csf('sewing_line')]]);
				$line_name="";
				foreach($line_resource_mst_arr as $resource_id)
				{
					$line_name.=$lineArr[$resource_id].", ";
				}
				$line_name=chop($line_name," , ");
			}
			else
			{
				$line_name=$lineArr[$row[('sewing_line')]];
			}  
			?>
			<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
				<td width="30"><? echo $i; ?></td>
				<td width="100"><div style="word-wrap:break-word; width:100px"><? echo $buyerArr[$po_array[$row[csf('po_break_down_id')]]['buyer']]; ?></div></td>
				<td width="100"><div style="word-wrap:break-word; width:100px"><? echo $po_array[$row[csf('po_break_down_id')]]['po']; ?></div></td>
				<td width="100" align="right"><? if($po_array[$row[csf('po_break_down_id')]]['po_qty']>0) echo number_format($po_array[$row[csf('po_break_down_id')]]['po_qty'],2); ?></td>
				<? if ($prod_type==5) {?><td width="100" align="center"><div style="word-wrap:break-word; width:100px"><? echo $line_name; ?></div></td><? }?>
				<? 
				$row_tot_alt=0; $row_tot_spt=0;
				foreach($sew_fin_alter_defect_type as $id=>$val) { 
					$alt_dft_qty[$id]+=$row[csf('altdefect_qty_'.$id)];
				?>
				<td width="80" align="right"><? if($row[csf('altdefect_qty_'.$id)]>0) echo number_format($row[csf('altdefect_qty_'.$id)],2); 
				$row_tot_alt+=$row[csf('altdefect_qty_'.$id)];
				?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value) {
					
					$spt_dft_qty[$key]+=$row[csf('sptdefect_qty_'.$key)];
					?>
				<td width="80" align="right"><? if($row[csf('sptdefect_qty_'.$key)]>0) echo number_format($row[csf('sptdefect_qty_'.$key)],2); $row_tot_spt+=$row[csf('sptdefect_qty_'.$key)]; ?></td>
				<? }?>
				<td width="100" align="right"><?
					$pcs_inspaction=0;
					$row_tot_defect=0; 
					//$row_tot_defect=$row_tot_alt+$row_tot_spt+$row[csf('reject_qnty')];
					$row_tot_defect=$alter_qty+$spot_qty+$reject_qty;
					$pcs_inspaction=$qc_pass_qty+$row_tot_defect;
					
					if($alter_qty>0) echo number_format($alter_qty,2); ?></td>
				<td width="90" align="right"><? $row_tot_alt_per=0; $row_tot_alt_per=($alter_qty/$pcs_inspaction)*100; if($row_tot_alt_per>0) echo number_format($row_tot_alt_per,2).'%'; ?></td>
				<td width="100" align="right"><? if($spot_qty>0) echo number_format($spot_qty,2); ?></td>
				<td width="90" align="right"><?  $row_tot_spt_per=0; $row_tot_spt_per=($spot_qty/$pcs_inspaction)*100; if($row_tot_spt_per>0) echo number_format($row_tot_spt_per,2).'%'; ?></td>
				<td width="100" align="right"><? if($reject_qty>0) echo number_format($reject_qty,2); ?></td>
				<td width="90" align="right"><? $reject_qnty_per=0; $reject_qnty_per=($reject_qty/$pcs_inspaction)*100; if($reject_qnty_per>0) echo number_format($reject_qnty_per,2).'%'; ?></td>
				<td width="100" align="right"><? echo number_format($row_tot_defect,2); ?></td>
				<td width="90" align="right"><? $row_tot_defect_per=0; $row_tot_defect_per=($row_tot_defect/$pcs_inspaction)*100; if($row_tot_defect_per>0) echo number_format($row_tot_defect_per,2).'%'; ?></td>
				<td width="100" align="right"><?  if($qc_pass_qty>0) echo number_format($qc_pass_qty,2); ?></td>
				<td align="right"><?  if($pcs_inspaction>0) echo number_format($pcs_inspaction,2); ?></td>
				
			</tr>
			<?
			$tot_po_qty+=$po_array[$row[csf('po_break_down_id')]]['po_qty'];
			$tot_reject_qty+=$reject_qty;
			$tot_alter_qty+=$alter_qty;
			$tot_spot_qty+=$spot_qty;
			$tot_defect_qty+=$row_tot_defect;
			$tot_pcs_inspaction+=$pcs_inspaction;
			$tot_qc_pass_qty+=$qc_pass_qty;
			$i++;
		}
		?>
		</table>
        </div>
		<table width="<? echo $tbl_width; ?>" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all">
			<tr>
				<td width="30">&nbsp;</td>
				<td width="100">&nbsp;</td>
				<td width="100">Total</td>
				<td width="100" align="right"><? //echo number_format($tot_po_qty,2); ?></td>
				<? if ($prod_type==5) {?><td width="100">&nbsp;</td><? }
				foreach($sew_fin_alter_defect_type as $id=>$val) { 
				?>
				<td width="80" align="right"><? echo number_format($alt_dft_qty[$id],2); 
				?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value) {
					?>
				<td width="80" align="right"><? echo number_format($spt_dft_qty[$key],2); ?></td>
				<? }?>
				<td width="100" align="right"><? echo number_format($tot_alter_qty,2); ?></td>
				
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_spot_qty,2); ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_reject_qty,2); $reject_qty_arr=array(); $reject_qty_arr[]=$tot_reject_qty; ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_defect_qty,2); ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_qc_pass_qty,2); ?></td>
				<td align="right"><? echo number_format($tot_pcs_inspaction,2); ?></td>
				
			</tr>
			<tr>
				<td width="30">&nbsp;</td>
				<td width="100">&nbsp;</td>
				<td width="200" colspan="2">Defect Counting % To Total QC</td>
				<? if ($prod_type==5) {?><td width="100">&nbsp;</td><? }?>
				<? 
				$alt_dft_qty_per=array(); $spt_dft_qty_per=array();
				foreach($sew_fin_alter_defect_type as $id=>$val) { 
				$alt_dft_qty_per[$id]=($alt_dft_qty[$id]/$tot_pcs_inspaction)*100;
				?>
				<td width="80" align="right"><? echo number_format($alt_dft_qty_per[$id],2)."%"; 
				?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value) {
					$spt_dft_qty_per[$key]=($spt_dft_qty[$key]/$tot_pcs_inspaction)*100;
					?>
				<td width="80" align="right"><? echo number_format($spt_dft_qty_per[$key],2).'%'; ?></td>
				<? }?>
				<td width="100" align="right">&nbsp;</td>
				
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td align="right">&nbsp;</td>
			</tr>
		</table>
		</div>
		&nbsp;
		<div align="left" style="width:100%;">
			<div align="center" style="width:1450px; height:500px;  margin-left:20px; border:solid 1px">
				<table style="margin-left:60px; font-size:12px" align="left">
				<tr>
					<td align="left" bgcolor="red" width="10"></td>
					<td><? echo $production_type[$prod_type]; ?> QC CHART</td>
				</tr>
				</table>
				<canvas id="canvas" height="400" width="1400"></canvas>
			</div>
		</div>
		<?
		$reject_qty_type=array(0=>"Reject");
		$bar_arr=array();$val_arr=array();
		foreach($sew_fin_alter_defect_type as $kk=>$vv)
		{
			$bar_arr[]=$vv;
			$val_arr[]=$alt_dft_qty[$kk];
		}
		
		foreach($sew_fin_spot_defect_type as $key=>$val)
		{
			$bar_arr[]=$val;
			$val_arr[]=$spt_dft_qty[$key];
		}
		
		foreach($reject_qty_type as $keyr=>$valr)
		{
			$bar_arr[]=$valr;
			$val_arr[]=$reject_qty_arr[$keyr];
		}
		
		$bar_arr= json_encode($bar_arr);
		$val_arr= json_encode($val_arr);
		?>
	   <script>
			var barChartData = {
			labels : <? echo $bar_arr; ?>,
			datasets : [
					{
						fillColor : "red",
						//strokeColor : "rgba(220,220,220,0.8)",
						//highlightFill: "rgb(255,99,71)",
						//highlightStroke: "rgba(220,220,220,1)",
						data : <? echo $val_arr; ?>
					}
				]
			}
			
			var ctx = document.getElementById("canvas").getContext("2d");
			window.myBar = new Chart(ctx).Bar(barChartData, {
			responsive : true
			});
	   </script>
		<?
	}
	else if($type==2)
	{
		/*if ($prod_type==5)
		{*/
			$colspanm=33;
			$tbl_widthm=2800;
		/*}
		else
		{
			$colspan=35;
			$tbl_width=3000;
		}*/
		
		ob_start();
		?>
		<div>
		<table width="<? echo $tbl_widthm; ?>" cellspacing="0">
			<tr class="form_caption" style="border:none;">
				<td colspan="<? echo $colspanm; ?>" align="center" style="border:none;font-size:14px; font-weight:bold" ><? echo $report_title; ?> Monthly, (<? echo $production_type[$prod_type]; ?>)</td>
			</tr>
			<tr style="border:none;">
				<td colspan="<? echo $colspanm; ?>" align="center" style="border:none; font-size:16px; font-weight:bold">Company Name:<? echo $company_library[str_replace("'","",$cbo_company_name)]; ?></td>
			</tr>
			<tr style="border:none;">
				<td colspan="<? echo $colspanm; ?>" align="center" style="border:none;font-size:12px; font-weight:bold"><? echo "From $fromDate To $toDate" ;?></td>
			</tr>
		</table>
		<table width="<? echo $tbl_widthm; ?>" cellspacing="0" border="1" class="rpt_table" rules="all">
			<thead>
				<tr>
					<th width="30" rowspan="2">SL.</th>    
					<th width="100" rowspan="2">Date</th>
					<th colspan="19">Defect Counting Alter</th>
					<th colspan="2">Defect Counting Spot</th>
					
					<th width="100" rowspan="2">Total Gmts Alter</th>
					<th width="90" rowspan="2">Alter % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Spot</th>
					<th width="90" rowspan="2">Spot % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Reject</th>
					
					<th width="90" rowspan="2">Reject % To Total QC</th>
					<th width="100" rowspan="2">Total Gmts Defect</th>
					<th width="90" rowspan="2">Defect % To Total QC</th>
					<th width="100" rowspan="2">Total Qc Passed Pcs.</th>
					<th width="100" rowspan="2">Total QC Pcs.</th>
				 </tr>
				 <tr>
					<? foreach($sew_fin_alter_defect_type as $id=>$val) { ?>
					<th width="80"><? echo $val; ?></th>
					<? } foreach($sew_fin_spot_defect_type as $key=>$value) {?>
					<th width="80"><? echo $value; ?></th>
					<? }?>
				 </tr>
			</thead>
		</table>
		<div style="width:<? echo $tbl_widthm+17; ?>px; max-height:350px; overflow-y:scroll" id="scroll_body" > 
		<table width="<? echo $tbl_widthm; ?>" border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" id="table_body"><!--table_body-->
		<?
		if(str_replace("'","",$cbo_company_name)==0) $company_qc_cond=""; else $company_qc_cond=" and company_id=$cbo_company_name";
		if(str_replace("'","",trim($txt_date_from))=="" || str_replace("'","",trim($txt_date_to))=="") $txt_date_qc_cond="";
		else $txt_date_qc_cond=" and production_date between $txt_date_from and $txt_date_to";
		$fromDate = change_date_format( str_replace("'","",trim($txt_date_from)) );
		$toDate = change_date_format( str_replace("'","",trim($txt_date_to)) );
		if ($location==0) $location_qc_cond=""; else $location_qc_cond=" and location=".$location." "; 
		if(str_replace("'","",$cbo_floor)==0) $floor_name_cond="";else $floor_name_cond=" and floor_id=$cbo_floor";
		
		$prod_qty_arr=array();
		$prod_sql=sql_select("select production_date, sum(production_quantity) as qs_pass_qty, sum(alter_qnty) as alter_qnty, sum(reject_qnty) as reject_qnty, sum(spot_qnty) as spot_qnty from pro_garments_production_mst where production_type='$prod_type' and status_active=1 and is_deleted=0 $company_qc_cond $txt_date_qc_cond $location_qc_cond $floor_name_cond group by production_date");
		foreach($prod_sql as $rowVal)
		{
			$prod_qty_arr[change_date_format($rowVal[csf('production_date')])]['qc']=$rowVal[csf('qs_pass_qty')];
			$prod_qty_arr[change_date_format($rowVal[csf('production_date')])]['alt']=$rowVal[csf('alter_qnty')];
			$prod_qty_arr[change_date_format($rowVal[csf('production_date')])]['spt']=$rowVal[csf('spot_qnty')];
			$prod_qty_arr[change_date_format($rowVal[csf('production_date')])]['rjt']=$rowVal[csf('reject_qnty')];
		}
		
		$sql = "select a.production_date,";
		foreach($sew_fin_alter_defect_type as $id=>$val) {
			$sql.= "sum(case when b.defect_type_id=1 and b.defect_point_id=$id then b.defect_qty else 0 end) as altdefect_qty_$id,";
		}
		foreach($sew_fin_spot_defect_type as $key=>$val) {
			$sql.= "sum(case when b.defect_type_id=2 and b.defect_point_id=$key then b.defect_qty else 0 end) as sptdefect_qty_$key,";
		}
		$sql.= "sum(a.spot_qnty) as spot_qty  
		 from pro_garments_production_mst a, pro_gmts_prod_dft b where a.production_type='$prod_type' and a.id=b.mst_id and a.status_active=1 and a.is_deleted=0 $company_name $txt_date $location_cond $floor_name group by a.production_date";
		//echo $sql;
		
		$result = sql_select($sql); $defect_val_arr=array();
		foreach($result as $row)
		{
			foreach($sew_fin_alter_defect_type as $id=>$val)
			{
				$defect_val_arr[change_date_format($row[csf('production_date')])][$id]['alt']=$row[csf('altdefect_qty_'.$id)];
			}
			foreach($sew_fin_spot_defect_type as $key=>$value)
			{
				$defect_val_arr[change_date_format($row[csf('production_date')])][$key]['spt']=$row[csf('sptdefect_qty_'.$key)];
			}
		}
		$alt_dft_qty=array(); $spt_dft_qty=array(); $i=1;
		for($j=0;$j<$datediff;$j++)
		{
			if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF";
			
			$date_all=add_date(str_replace("'","",$txt_date_from),$j);
			$newdate =change_date_format($date_all);
			
			$qc_pass_qty=0; $alter_qty=0; $spot_qty=0; $reject_qty=0;
			$qc_pass_qty=$prod_qty_arr[$newdate]['qc'];
			$alter_qty=$prod_qty_arr[$newdate]['alt'];
			$spot_qty=$prod_qty_arr[$newdate]['spt'];
			$reject_qty=$prod_qty_arr[$newdate]['rjt'];
			?>
			<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
				<td width="30"><? echo $i; ?></td>
				<td width="100"><div style="word-wrap:break-word; width:100px">&nbsp;<? echo $newdate; ?></div></td>
				<? 
				$row_tot_alt=0; $row_tot_spt=0; 
				foreach($sew_fin_alter_defect_type as $id=>$val) 
				{ 
					$alter_defect_val=0;
					$alter_defect_val=$defect_val_arr[$newdate][$id]['alt'];
					$alt_dft_qty[$id]+=$alter_defect_val;
				?>
				<td width="80" align="right"><? if($alter_defect_val>0) echo number_format($alter_defect_val,2); $row_tot_alt+=$alter_defect_val; ?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value)
				{
					$spot_defect_val=0;
					$spot_defect_val=$defect_val_arr[$newdate][$key]['spt'];
					$spt_dft_qty[$key]+=$spot_defect_val;
					?>
				<td width="80" align="right"><? if($spot_defect_val>0) echo number_format($spot_defect_val,2); $row_tot_spt+=$spot_defect_val; ?></td>
				<? }?>
				<td width="100" align="right"><?
					$pcs_inspaction=0;
					$row_tot_defect=0; 
					$row_tot_defect=$alter_qty+$spot_qty+$reject_qty;
					$pcs_inspaction=$qc_pass_qty+$row_tot_defect;
					
					if($alter_qty>0) echo number_format($alter_qty,2); ?></td>
				<td width="90" align="right"><? $row_tot_alt_per=0; $row_tot_alt_per=($alter_qty/$pcs_inspaction)*100; if($row_tot_alt_per>0) echo number_format($row_tot_alt_per,2).'%'; ?></td>
				<td width="100" align="right"><? if($spot_qty>0) echo number_format($spot_qty,2); ?></td>
				<td width="90" align="right"><?  $row_tot_spt_per=0; $row_tot_spt_per=($spot_qty/$pcs_inspaction)*100; if($row_tot_spt_per>0) echo number_format($row_tot_spt_per,2).'%'; ?></td>
				<td width="100" align="right"><? if($reject_qty>0) echo number_format($reject_qty,2); ?></td>
				<td width="90" align="right"><? $reject_qnty_per=0; $reject_qnty_per=($reject_qty/$pcs_inspaction)*100; if($reject_qnty_per>0) echo number_format($reject_qnty_per,2).'%'; ?></td>
				<td width="100" align="right"><? echo number_format($row_tot_defect,2); ?></td>
				<td width="90" align="right"><? $row_tot_defect_per=0; $row_tot_defect_per=($row_tot_defect/$pcs_inspaction)*100; if($row_tot_defect_per>0) echo number_format($row_tot_defect_per,2).'%'; ?></td>
				<td width="100" align="right"><?  if($qc_pass_qty>0) echo number_format($qc_pass_qty,2); ?></td>
				<td align="right"><?  if($pcs_inspaction>0) echo number_format($pcs_inspaction,2); ?></td>
			</tr>
			<?
			$tot_reject_qty+=$reject_qty;
			$tot_alter_qty+=$alter_qty;
			$tot_spot_qty+=$spot_qty;
			$tot_defect_qty+=$row_tot_defect;
			$tot_pcs_inspaction+=$pcs_inspaction;
			$tot_qc_pass_qty+=$qc_pass_qty;
			$i++;
		}
		?>
		</table>
        </div>
		<table width="<? echo $tbl_widthm; ?>" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all">
			<tr>
				<td width="30">&nbsp;</td>
				<td width="100">Total</td>
				<? 
				foreach($sew_fin_alter_defect_type as $id=>$val) { 
				?>
				<td width="80" align="right"><? echo number_format($alt_dft_qty[$id],2); ?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value) {
					?>
				<td width="80" align="right"><? echo number_format($spt_dft_qty[$key],2); ?></td>
				<? }?>
				<td width="100" align="right"><? echo number_format($tot_alter_qty,2); ?></td>
				
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_spot_qty,2); ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_reject_qty,2); $reject_qty_arr=array(); $reject_qty_arr[]=$tot_reject_qty; ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_defect_qty,2); ?></td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right"><? echo number_format($tot_qc_pass_qty,2); ?></td>
				<td align="right"><? echo number_format($tot_pcs_inspaction,2); ?></td>
			</tr>
			<tr>
				<td width="30">&nbsp;</td>
				<td width="100"><div style="word-wrap:break-word; width:100px">Defect Counting % To Total QC</div></td>
				<? 
				$alt_dft_qty_per=array(); $spt_dft_qty_per=array();
				foreach($sew_fin_alter_defect_type as $id=>$val) { 
				$alt_dft_qty_per[$id]=($alt_dft_qty[$id]/$tot_pcs_inspaction)*100;
				?>
				<td width="80" align="right"><? echo number_format($alt_dft_qty_per[$id],2)."%"; ?></td>
				<? } foreach($sew_fin_spot_defect_type as $key=>$value) {
					$spt_dft_qty_per[$key]=($spt_dft_qty[$key]/$tot_pcs_inspaction)*100;
					?>
				<td width="80" align="right"><? echo number_format($spt_dft_qty_per[$key],2).'%'; ?></td>
				<? }?>
				<td width="100" align="right">&nbsp;</td>
				
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td width="90" align="right">&nbsp;</td>
				<td width="100" align="right">&nbsp;</td>
				<td align="right">&nbsp;</td>
			</tr>
		</table>
		</div>
		&nbsp;
		<div align="left" style="width:100%;">
			<div align="center" style="width:1450px; height:500px;  margin-left:20px; border:solid 1px">
				<table style="margin-left:60px; font-size:12px" align="left">
				<tr>
					<td align="left" bgcolor="red" width="10"></td>
					<td><? echo $production_type[$prod_type]; ?> QC CHART</td>
				</tr>
				</table>
				<canvas id="canvas" height="400" width="1400"></canvas>
			</div>
		</div>
		<?
		$reject_qty_type=array(0=>"Reject");
		$bar_arr=array();$val_arr=array();
		foreach($sew_fin_alter_defect_type as $kk=>$vv)
		{
			$bar_arr[]=$vv;
			$val_arr[]=$alt_dft_qty[$kk];
		}
		
		foreach($sew_fin_spot_defect_type as $key=>$val)
		{
			$bar_arr[]=$val;
			$val_arr[]=$spt_dft_qty[$key];
		}
		
		foreach($reject_qty_type as $keyr=>$valr)
		{
			$bar_arr[]=$valr;
			$val_arr[]=$reject_qty_arr[$keyr];
		}
		
		$bar_arr= json_encode($bar_arr);
		$val_arr= json_encode($val_arr);
		?>
	   <script>
			var barChartData = {
			labels : <? echo $bar_arr; ?>,
			datasets : [
					{
						fillColor : "red",
						//strokeColor : "rgba(220,220,220,0.8)",
						//highlightFill: "rgb(255,99,71)",
						//highlightStroke: "rgba(220,220,220,1)",
						data : <? echo $val_arr; ?>
					}
				]
			}
			
			var ctx = document.getElementById("canvas").getContext("2d");
			window.myBar = new Chart(ctx).Bar(barChartData, {
			responsive : true
			});
	   </script>
		<?
	}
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
    echo "$html**$filename**$type"; 
    exit();
}