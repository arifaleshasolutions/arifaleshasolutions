<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../../includes/common.php');
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
//--------------------------------------------------------------------------------------------------------------------
$company_library=return_library_array( "select id, company_name from lib_company where status_active =1 and is_deleted=0", "id", "company_name"  );
$buyer_arr_library=return_library_array( "select id, buyer_name from lib_buyer where status_active =1 and is_deleted=0", "id", "buyer_name"  );


$team_leader_arr_library=return_library_array( "select id,team_leader_name from lib_marketing_team where status_active =1 and is_deleted=0", "id", "team_leader_name"  );


//$agent_arr_library=return_library_array( "select a.id,a.buyer_name from lib_buyer a, lib_buyer_tag_company b where a.status_active =1 and a.is_deleted=0 and b.buyer_id=a.id  and a.id in (select  buyer_id from lib_buyer_party_type where party_type in (20,21)) order by a.buyer_name", "id", "buyer_name"  );
$agent_arr_library=return_library_array( "select a.id,a.buyer_name from lib_buyer a, lib_buyer_tag_company b where a.status_active =1 and a.is_deleted=0 and b.buyer_id=a.id  and a.id in (select  buyer_id from lib_buyer_party_type where party_type in (20,21)) and a.status_active =1 and a.is_deleted=0 group by a.id,a.buyer_name order by buyer_name", "id", "buyer_name"  );
$order_arr=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number"  );
if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 130, "select buy.buyer_name, buy.id from lib_buyer buy where status_active =1 and is_deleted=0 order by buy.buyer_name","id,buyer_name", 1, "-- All Buyer --", $selected, "" );   	 
	exit();
}

$tmplte=explode("**",$data);
if ($tmplte[0]=="viewtemplate") $template=$tmplte[1]; else $template=$lib_report_template_array[$_SESSION['menu_id']]['0'];
if ($template=="") $template=1;

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$company_name=str_replace("'","",$cbo_company_name);
	$agent_name=str_replace("'","",$cbo_agent);
	$buyer_id_cond="";
	if(str_replace("'","",$cbo_buyer_name)==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="")
			{
				$buyer_id_cond=" and a.buyer_id in (".$_SESSION['logic_erp']["buyer_id"].")";
				$buyer_id_cond_2=" and a.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")";
			}
			else
			{
				$buyer_id_cond="";
				$buyer_id_cond_2="";
			}
		}
		else
		{
			$buyer_id_cond="";
			$buyer_id_cond_2="";
		}
	}
	else
	{
		$buyer_id_cond=" and a.buyer_id=$cbo_buyer_name";//.str_replace("'","",$cbo_buyer_name)
		$buyer_id_cond_2=" and a.buyer_name=$cbo_buyer_name";//.str_replace("'","",$cbo_buyer_name)
	}
	
	if($agent_name==0)
	{
	 $agent_cond="";
	 $agent_cond_order="";
	}
	else
	{
		$agent_cond=" and a.agent=$agent_name";
		$agent_cond_order=" and a.agent_name=$agent_name";
	}
	
	if(str_replace("'","",$cbo_team_leader)==0)
	{
		$team_leader_cond="";
	}
	else
	{
		$team_leader_cond=" and a.team_leader=$cbo_team_leader";
	}
	
	
	
	//echo $buyer_id_cond;die;
	//if($year_from!=0 && $month_from!=0)
	//{
	$year_from=str_replace("'","",$cbo_year_from);
	$month_from=str_replace("'","",$cbo_month_from);
	$start_date=$year_from."-".$month_from."-01";
	
	$year_to=str_replace("'","",$cbo_year_to);
	$month_to=str_replace("'","",$cbo_month_to);
	$num_days = cal_days_in_month(CAL_GREGORIAN, $month_to, $year_to);
	$end_date=$year_to."-".$month_to."-$num_days";
	
	if($db_type==0) 
		{
			$date_cond_sales=" and b.sales_target_date between '$start_date' and '$end_date'";
			$date_cond_order=" and b.pub_shipment_date between '$start_date' and '$end_date'";
		}
		if($db_type==2) 
		{
			 $date_cond_sales=" and b.sales_target_date between '".date("j-M-Y",strtotime($start_date))."' and '".date("j-M-Y",strtotime($end_date))."'";
			 $date_cond_order=" and b.pub_shipment_date between '".date("j-M-Y",strtotime($start_date))."' and '".date("j-M-Y",strtotime($end_date))."'";
		}
		
	//}
	
ob_start();
	$buyer_tem_arr=array();$agent_tem_arr=array();$date_arr=array();
		
	$sql_order= sql_select("select a.buyer_name,a.agent_name,a.team_leader, sum(b.po_quantity*a.total_set_qnty) as po_quantity,b.pub_shipment_date, sum(b.po_total_price/a.total_set_qnty) as amount,b.is_confirmed from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and b.status_active=1 and a.company_name='$company_name' $buyer_id_cond_2 $agent_cond_order $team_leader_cond $date_cond_order GROUP BY b.is_confirmed,a.buyer_name,a.agent_name,a.team_leader,b.pub_shipment_date order by a.buyer_name");
	
	foreach ($sql_order as $row)
	{ 
		$key=$row[csf("buyer_name")].$row[csf("agent_name")];
		if($row[csf("is_confirmed")]==1){
		$order_data_arr[date("Y-m",strtotime($row[csf("pub_shipment_date")]))][$key]['confirmqty']+=$row[csf("po_quantity")];
		$order_data_arr[date("Y-m",strtotime($row[csf("pub_shipment_date")]))][$key]['confirmamount']+=$row[csf("amount")];
		}
		else
		{
		$order_data_arr[date("Y-m",strtotime($row[csf("pub_shipment_date")]))][$key]['projectqty']+=$row[csf("po_quantity")];
		$order_data_arr[date("Y-m",strtotime($row[csf("pub_shipment_date")]))][$key]['projectamount']+=$row[csf("amount")];
		}
		$buyer_tem_arr[$key]=$row[csf("buyer_name")];
		$agent_tem_arr[$key]=$row[csf("agent_name")];
		$date_arr[date("Y-m",strtotime($row[csf("pub_shipment_date")]))]=date("Y-m",strtotime($row[csf("pub_shipment_date")]));
		$team_leader_arr[$key]=$row[csf("team_leader")];

	
	}
	
//var_dump($date_arr);	

		
		 $sql_sales=sql_select("select a.buyer_id,a.agent,a.team_leader, b.sales_target_date ,a.agent,b.sales_target_qty as sales_target_qty,b.sales_target_value from wo_sales_target_mst  a,wo_sales_target_dtls b where a.id=b.sales_target_mst_id and a.status_active=1 and a.is_deleted=0 and a.company_id=$company_name $buyer_id_cond $agent_cond $team_leader_cond  $date_cond_sales order by a.buyer_id");
	$sale_data_arr=array();
		foreach($sql_sales as $row)
		{
		$key=$row[csf("buyer_id")].$row[csf("agent")];
		$sale_data_arr[date("Y-m",strtotime($row[csf("sales_target_date")]))][$key]['target_qty']+=$row[csf("sales_target_qty")];
		$sale_data_arr[date("Y-m",strtotime($row[csf("sales_target_date")]))][$key]['target_val']+=$row[csf("sales_target_value")];
		$sale_data_arr[date("Y-m",strtotime($row[csf("sales_target_date")]))][$key]['buyer_id']=$row[csf("buyer_id")];
		//$sale_data_arr[date("Y-m",strtotime($row[csf("sales_target_date")]))][$row[csf("buyer_id")]]['agent']=$row[csf("agent")];
		$date_arr[date("Y-m",strtotime($row[csf("sales_target_date")]))]=date("Y-m",strtotime($row[csf("sales_target_date")]));
		
		$buyer_tem_arr[$key]=$row[csf("buyer_id")];
		$agent_tem_arr[$key]=$row[csf("agent")];
		$team_leader_arr[$key]=$row[csf("team_leader")];
		
		} //var_dump($sale_data_arr['2015-01'][30]['target_qty']);
			//$noOfPo=count($poDataArray);
		$total_month=count($date_arr);
		$width=$total_month*(2*90)+(450+100+150)+($total_month*20);
		//$width=($total_month*735)+100; 
		$colspan=$total_month;
		$colspan_mon=$total_month+2;
		asort($date_arr);
		asort($buyer_tem_arr);
		
?>
<br>
 <fieldset style="width:<? echo $width+20; ?>px;">
        	<table cellpadding="0" cellspacing="0" width="<? echo $width; ?>">
                <tr>
                   <td align="center" width="100%" colspan="<? echo $total_month*2+5+1 ?>" class="form_caption" style="font-size:16px;"><? echo $company_library[$company_name]; ?></td>
                </tr>
                 <tr>
                   <td align="center" width="100%" colspan="<? echo $total_month*2+5+1 ?>" class="form_caption"><strong>Sales Forecasting </strong></td>
                </tr>
            </table>	
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="<? echo $width; ?>" class="rpt_table" >
                <thead>
                	<tr>
                        <th width="40" rowspan="2">SL</th>
                        <th width="100" rowspan="2">Buyer Name</th>
                        <th width="100" rowspan="2">Agent Name</th>
                        <th width="100" rowspan="2">Perticulars</th>
                        <?
							foreach($date_arr as $yearMonth=>$val)
							{
								 $month_arr=explode("-",$yearMonth);
								$month_val=($month_arr[1]*1);
							?>
                            	<th width="200" colspan="2"><p><? echo  $months[$month_val]; ?></p></th>
                            <?	
							}
						?>
                    <th colspan="2" width="200">Total</th>
                    <th rowspan="2">Team Leader</th>
                    </tr>
                    <tr>
                    	<?
							for($z=1;$z<=$total_month;$z++)
							{
							?>
                            	<th width="90">Quantity</th>
                                <th width="110">Value</th>
                            <?	
							}
						?>
                        <th width="90">Quantity</th>
                        <th width="110">Value</th>
                    </tr>
                </thead>
            </table>
			<div style="width:<? echo $width+18; ?>px; overflow-y:scroll; max-height:330px;" id="scroll_body">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="<? echo $width; ?>" class="rpt_table" id="table_body" >
					<? 
					   $i=1;
                        foreach($buyer_tem_arr as $key=>$buyer_id)
                        { 
                            if ($i%2==0)  
                                $bgcolor="#E9F3FF";
                            else
                                $bgcolor="#FFFFFF";
								 $sales_qnty=$sale_data_arr[$month_id][$key]['target_qty'];
								$agent_id=$agent_tem_arr[$key]
                       	?>
<!-- //Forecast.......................................................--> 
                            <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_colors('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
                                <td width="40" rowspan="4" valign="middle" align="center"><? echo $i; ?></td>
                                <td width="100" rowspan="4" valign="middle"><p><? echo $buyer_arr_library[$buyer_id]; ?>&nbsp;</p></td>
                                <td width="100" rowspan="4" valign="middle"><p><? echo  $agent_arr_library[$agent_id]; ?>&nbsp;</p></td>
                                <td width="100"><p>Forecast</p></td>
                                <? //$agent_arr_library
									$tot_sales_qty=0; $tot_sales_qnty_val=0; $z=1;
								 	foreach($date_arr as $month_id=>$result)
									{
										 //echo $buyer_id;
										$sales_qnty=$sale_data_arr[$month_id][$key]['target_qty'];
										$sales_qnty_val=$sale_data_arr[$month_id][$key]['target_val'];
									?>
                                        <td width="90" align="right"><? echo number_format($sales_qnty); ?></td>
                                        <td width="110" align="right"><? echo number_format($sales_qnty_val,2); ?></td>
                                    <?
										$z++;
										$tot_sales_qty+=$sales_qnty;	
										$tot_sales_qnty_val+=$sales_qnty_val;	
										$tot_sales_qty_month[$month_id]+=$sales_qnty;	
										$tot_sales_qnty_val_month[$month_id]+=$sales_qnty_val;	
									}
								?>
                                <td align="right" width="90"><? echo number_format($tot_sales_qty); ?></td>
                                <td align="right" width="110"><? echo number_format($tot_sales_qnty_val,2,'.',','); ?></td>
                           		<td rowspan="4" valign="middle"><p><? echo $team_leader_arr_library[$team_leader_arr[$key]]; ?></p></td>
                            </tr>

<!-- //Projection.......................................................--> 
                            <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_colors('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>1"> 
                               <td width="100"><p>Projection</p></td>
                                <? //$agent_arr_library
									$tot_projectqty=0; $tot_projectqty=0; $z=1;
								 	foreach($date_arr as $month_id=>$result)
									{
										 //echo $buyer_id;
										$projectqty=$order_data_arr[$month_id][$key]['projectqty'];
										$projectamount=$order_data_arr[$month_id][$key]['projectamount'];
									?>
                                        <td width="90" align="right"><? echo number_format($projectqty); ?></td>
                                        <td width="90" align="right"><? echo number_format($projectamount,2); ?></td>
                                    <?
										$z++;
										$tot_projectqty+=$projectqty;	
										$tot_projectamount+=$projectamount;	
										$tot_projectqty_month[$month_id]+=$projectqty;	
										$tot_projectamount_month[$month_id]+=$projectamount;	
									}
								?>
                                <td align="right" width="90"><? echo number_format($tot_projectqty,2,'.',','); ?></td>
                                <td align="right"><? echo number_format($tot_projectamount,2,'.',','); ?></td>
                            </tr>



<!-- //Confirm.......................................................--> 
                            <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_colors('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>2"> 
                               <td width="100"><p>Confirm</p></td>
                                <? //$agent_arr_library
									$tot_confirmqty=0; $tot_confirmamount=0; $z=1;
								 	foreach($date_arr as $month_id=>$result)
									{
										 //echo $buyer_id;
										$confirmqty=$order_data_arr[$month_id][$key]['confirmqty'];
										$confirmamount=$order_data_arr[$month_id][$key]['confirmamount'];
									?>
                                        <td width="90" align="right"><? echo number_format($confirmqty); ?></td>
                                        <td width="90" align="right"><? echo number_format($confirmamount,2); ?></td>
                                    <?
										$z++;
										$tot_confirmqty+=$confirmqty;	
										$tot_confirmamount+=$confirmamount;	
										$tot_confirmqty_month[$month_id]+=$confirmqty;	
										$tot_confirmamount_month[$month_id]+=$confirmamount;	
									}
								?>
                                <td align="right" width="90"><? echo number_format($tot_confirmqty,2,'.',','); ?></td>
                                <td align="right"><? echo number_format($tot_confirmamount,2,'.',','); ?></td>
                            </tr>

<!-- //Variance.......................................................--> 
                            <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_colors('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>3"> 
                               <td width="100"><b>Variance</b></td>
                                <? //$agent_arr_library
									$tot_variance_qnty=0; $tot_variance_amount=0; $z=1;
								 	foreach($date_arr as $month_id=>$result)
									{
										 //echo $buyer_id;
										
										$sales_qnty=$sale_data_arr[$month_id][$key]['target_qty'];
										$sales_qnty_val=$sale_data_arr[$month_id][$key]['target_val'];

										$projectqty=$order_data_arr[$month_id][$key]['projectqty'];
										$projectamount=$order_data_arr[$month_id][$key]['projectamount'];

										$confirmqty=$order_data_arr[$month_id][$key]['confirmqty'];
										$confirmamount=$order_data_arr[$month_id][$key]['confirmamount'];
										
										
										$variance_qnty=($projectqty+$confirmqty)-$sales_qnty;
										$variance_amount=($projectamount+$confirmamount)-$sales_qnty_val;
										$td_va_color=$td_vq_color='';
										if( $variance_qnty < 0){$td_vq_color="#f00";}
										if( $variance_amount < 0){$td_va_color="#f00";}
									?>
                                        <td width="90" align="right" bgcolor="<? echo $td_vq_color;?>"><b><? echo number_format($variance_qnty); ?></b></td>
                                        <td width="90" align="right" bgcolor="<? echo $td_va_color;?>"><b><? echo number_format($variance_amount,2); ?></b></td>
                                    <?
										$z++;
										$tot_variance_qnty+=$variance_qnty;	
										$tot_variance_amount+=$variance_amount;	
										$tot_variance_qnty_month[$month_id]+=$variance_qnty;	
										$tot_variance_amount_month[$month_id]+=$variance_amount;	
									}
								
										$td_va_color=$td_vq_color='';
										if( $tot_variance_qnty < 0){$td_vq_color="#f00";}
										if( ($tot_confirmamount+$tot_projectamount)-$tot_sales_qnty_val < 0){$td_va_color="#f00";}
								?>
                                <td align="right" width="90" bgcolor="<? echo $td_vq_color;?>"><b><? echo number_format($tot_variance_qnty); ?></b></td>
                                <td align="right" bgcolor="<? echo $td_va_color;?>"><b><? echo number_format(($tot_confirmamount+$tot_projectamount)-$tot_sales_qnty_val,2,'.',',');//echo number_format($tot_variance_amount,2,'.',','); ?></b></td>
                            </tr>


                            <?
                            $i++;
							
							$total_sales_qty+=$tot_sales_qty;
							$total_tot_sales_qnty_val+=$tot_sales_qnty_val;
							
							$grand_projectqty+=$tot_projectqty;
							$grand_projectamount+=$tot_projectamount;
							
							$grand_confirmqty+=$tot_confirmqty;
							$grand_confirmamount+=$tot_confirmamount;
							
							$grand_variance_qnty+=$tot_variance_qnty;
							$grand_variance_amount+=$tot_variance_amount;
						
						}
					?>
                    
                	<tfoot>
                    	<tr style="background:#FF9">
                            <th rowspan="4" colspan="2" align="right">Total</th>
                            <td colspan="2" align="right"><b>Forecast</b></td>
							<?
                                foreach($date_arr as $month_id=>$result)
                                {
                                    ?>
                            <td align="right"><b><? echo number_format($tot_sales_qty_month[$month_id]); ?></b></td>
                            <td align="right"><b><? echo number_format($tot_sales_qnty_val_month[$month_id],2,'.',','); ?></b></td>
                            <?	
                                }
                            ?>
                                
                           
                            <td align="right"><b><? echo number_format($total_sales_qty); ?></b></td>
                            <td align="right"><b><? echo number_format($total_tot_sales_qnty_val,2,'.',','); ?></b></td>
                            <th rowspan="4"></th>
                        </tr>

                    	<tr>
                            <th colspan="2">Projection</th>
                            <?
                                foreach($date_arr as $month_id=>$result)
                                {
                                    ?>
                            <th align="right"><? echo number_format($tot_projectqty_month[$month_id]); ?></th>
                            <th align="right"><? echo number_format($tot_projectamount_month[$month_id],2,'.',','); ?></th>
                            <?	
                                }
                            ?>
                            <th align="right"><? echo number_format($grand_projectqty,2,'.',','); ?></th>
                            <th align="right"><? echo number_format($grand_projectamount,2,'.',','); ?></th>
                        </tr>
                        
                        <tr>
                            <th colspan="2">Confirm</th>
                            <?
                                foreach($date_arr as $month_id=>$result)
                                {
                                    ?>
                            <th align="right"><? echo number_format($tot_confirmqty_month[$month_id]); ?></th>
                            <th align="right"><? echo number_format($tot_confirmamount_month[$month_id],2,'.',','); ?></th>
                            <?	
                                }
                            ?>
                            <th align="right"><? echo number_format($grand_confirmqty); ?></th>
                            <th align="right"><? echo number_format($grand_confirmamount,2,'.',','); ?></th>
                        </tr>
                        
                    	<tr style="background:#FF9">
                            <td align="right" colspan="2"><b>Variance(Proj+Conf)-Forecast</b></td>
                            <?
                                foreach($date_arr as $month_id=>$result)
                                {
									$td_va_color=$td_vq_color='';
									if( $tot_variance_qnty_month[$month_id] < 0){$td_vq_color="#f00";}
									if($tot_variance_amount_month[$month_id] < 0){$td_va_color="#f00";}
										   
									?>
                            <td align="right" bgcolor="<? echo $td_vq_color;?>"><b><? echo number_format($tot_variance_qnty_month[$month_id]); ?></b></td>
                            <td align="right" bgcolor="<? echo $td_va_color;?>"><b><? echo number_format($tot_variance_amount_month[$month_id],2,'.',','); ?></b></td>
                            <?	
                                }
								
								$td_va_color=$td_vq_color='';
								if( $grand_variance_qnty < 0){$td_vq_color="#f00";}
								if((($grand_projectamount+$grand_confirmamount)-$total_tot_sales_qnty_val) < 0){$td_va_color="#f00";}
								
                            ?>
                            <td align="right" bgcolor="<? echo $td_vq_color;?>"><b><? echo number_format($grand_variance_qnty); ?></b></td>
                            <td align="right" bgcolor="<? echo $td_va_color;?>"><b><? echo number_format(($grand_projectamount+$grand_confirmamount)-$total_tot_sales_qnty_val,2,'.',',');//echo number_format($grand_variance_amount,2,'.',','); ?></b></td>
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


