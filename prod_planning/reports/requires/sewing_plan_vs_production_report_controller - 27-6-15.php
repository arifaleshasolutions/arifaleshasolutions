<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$user_name=$_SESSION['logic_erp']['user_id'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "- All Buyer -", $selected, "" );     	 
	exit();
}

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_id", 140, "select id,location_name from lib_location where status_active =1 and is_deleted=0 and company_id='$data' order by location_name","id,location_name", 1, "--Select Location--", $selected, "",0 );
	exit();     	 
}

if($action=="job_no_popup")
{
	echo load_html_head_contents("Job Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<script>
	
		function js_set_value(str)
		{
			var splitData = str.split("_");
			//alert (splitData[1]);
			$("#hide_job_id").val(splitData[0]); 
			$("#hide_job_no").val(splitData[1]); 
			parent.emailwindow.hide();
		}
    </script>
    </head>
    <body>
    <div align="center">
        <form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:580px;">
            <table width="570" cellspacing="0" cellpadding="0" border="1" rules="all" align="center" class="rpt_table" id="tbl_list">
            	<thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="170">Please Enter Job No</th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset" style="width:100px;" onClick="reset_form('styleRef_form','search_div','','','','');"></th> 					<input type="hidden" name="hide_job_id" id="hide_job_id" value="" />
                    <input type="hidden" name="hide_job_no" id="hide_job_no" value="" />
                </thead>
                <tbody>
                	<tr>
                        <td align="center">
                        	 <? 
								echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$companyID $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",$buyer_name,"",0 );
							?>
                        </td>                 
                        <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Job No",2=>"Style Ref");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 130, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                        </td>     
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+'<? echo $cbo_year_id; ?>'+'**'+'<? echo $cbo_month_id; ?>', 'create_job_no_search_list_view', 'search_div', 'sewing_plan_vs_production_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    </td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
    </div>
    </body>           
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
    <?
	exit(); 
}

if($action=="create_job_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	$year_id=$data[4];
	$month_id=$data[5];
	//echo $month_id;
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	if($data[1]==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and buyer_name=$data[1]";
	}
	
	$search_by=$data[2];
	$search_string="%".trim($data[3])."%";
	if($search_by==2) $search_field="style_ref_no"; else $search_field="job_no";
	//$year="year(insert_date)";
	if($db_type==0) $year_field="YEAR(insert_date) as year"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY') as year";
	else $year_field="";
	
	if($db_type==0)
	{
		if($year_id!=0) $year_cond=" and year(insert_date)=$year_id"; else $year_cond="";	
	}
	else if($db_type==2)
	{
		$year_field_con=" and to_char(insert_date,'YYYY')";
		if($year_id!=0) $year_cond="$year_field_con=$year_id"; else $year_cond="";	
	}
	//if($month_id!=0) $month_cond=" and month(insert_date)=$month_id"; else $month_cond="";
	$arr=array (0=>$company_arr,1=>$buyer_arr);
	$sql= "select id, job_no, job_no_prefix_num, company_name, buyer_name, style_ref_no, $year_field from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $year_cond  order by job_no";
	
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Job No,Year,Style Ref. No", "120,130,80,60","600","240",0, $sql , "js_set_value", "id,job_no_prefix_num", "", 1, "company_name,buyer_name,0,0,0", $arr , "company_name,buyer_name,job_no_prefix_num,year,style_ref_no", "",'','0,0,0,0,0','') ;
	exit(); 
} // Job Search end

if ($action=="order_no_popup")
{
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	//print_r ($data); 
	?>	
	<script>
		function js_set_value(str)
		{
			var splitData = str.split("_");
			//alert (splitData[1]);
			$("#order_no_id").val(splitData[0]); 
			$("#order_no_val").val(splitData[1]); 
			parent.emailwindow.hide();
		}
	</script>
	<input type="hidden" id="order_no_id" />
	<input type="hidden" id="order_no_val" />
	<?
	if ($data[1]==0) $buyer_name=""; else $buyer_name=" and b.buyer_name=$data[1]";
	if ($data[2]=="") $order_no=""; else $order_no=" and a.po_number=$data[2]";
	$job_no=str_replace("'","",$txt_job_id);
	if($db_type==0)
	{
		if ($data[2]=="") $job_no_cond=""; else $job_no_cond="  and FIND_IN_SET(b.job_no_prefix_num,'$data[2]')";
	}
	else if($db_type==2)
	{
		if ($data[2]=="") $job_no_cond=""; else $job_no_cond="  and ',' || b.job_no_prefix_num || ',' LIKE '%$data[2]%' ";
	}
	
	$sql="select a.id, a.po_number, b.job_no_prefix_num, b.job_no, b.buyer_name, b.style_ref_no from wo_po_details_master b, wo_po_break_down a  where b.job_no=a.job_no_mst and b.company_name=$data[0] and b.is_deleted=0 $buyer_name $job_no_cond ORDER BY b.job_no";
	//echo $sql;
	$buyer=return_library_array( "select id,buyer_name from lib_buyer", "id", "buyer_name");
	$arr=array(1=>$buyer);
	
	echo  create_list_view("list_view", "Job No,Buyer,Style Ref.,Order No", "110,110,150,180","610","350",0, $sql, "js_set_value", "id,po_number", "", 1, "0,buyer_name,0,0,0", $arr , "job_no_prefix_num,buyer_name,style_ref_no,po_number", "sewing_plan_vs_production_report_controller",'setFilterGrid("list_view",-1);','0,0,0,0,0','') ;
	disconnect($con);
	exit(); 
}



if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$company_id=str_replace("'","",$cbo_company_id);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$cbo_location_id=str_replace("'","",$cbo_location_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	$job_no=str_replace("'","",$txt_job_no);
	$order_no=str_replace("'","",$txt_order_no);
	//echo $cbo_location_id;die;
	
	$company_library=return_library_array( "select id, company_short_name from lib_company", "id", "company_short_name"  );
	$supplier_details=return_library_array( "select id, supplier_name from lib_supplier", "id", "supplier_name"  );
	$buyer_arr=return_library_array( "select id, short_name from lib_buyer", "id", "short_name"  );
	$color_type_arr=return_library_array( "select id, color_type_id from wo_pre_cost_fabric_cost_dtls",'id','color_type_id');
	$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
	$machine_arr=return_library_array( "select id, machine_no from lib_machine_name",'id','machine_no');
	//$feeder=array(1=>"Full Feeder",2=>"Half Feeder");
	$location_library=return_library_array( "select id, location_name from lib_location",'id','location_name');
	$line_name_library=return_library_array( "select id, line_name from lib_sewing_line",'id','line_name');
	//--------------------------------------------------------------------------------------------------------------------
	
	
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
		if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ('$job_no') ";
		if($order_no=="")
		{
			$po_cond="";
		}
		else
		{
			if(str_replace("'","",$hide_order_id)!="")
			{
				$po_id=str_replace("'","",$hide_order_id);
				$po_cond="and b.id in(".$po_id.")";
			}
			else
			{
				$po_number=trim($order_no)."%";
				$po_cond="and b.po_number like '$po_number'";
			}
		}
		$start_date_db=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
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
		
		$poDataArray=sql_select("select b.id,b.pub_shipment_date, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style from  wo_po_break_down b,wo_po_details_master a where  a.job_no=b.job_no_mst and a.company_name=$company_id and b.status_active=1 and b.is_deleted=0 $date_cond $buyer_id_cond $po_cond $job_no_cond  "); 
		//$po_array=array(); 
		$all_po_id='';
		$job_array=array(); $all_job_id='';
		//$buyer_array=array();$all_buyer_id='';
		foreach($poDataArray as $row)
		{
		//$po_array[$row[csf('id')]]=$row[csf('po_number')];
		$job_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		if($all_po_id=="") $all_po_id=$row[csf('id')]; else $all_po_id.=",".$row[csf('id')]; //echo $all_po_id;
		} //echo $all_po_id;
	//$sql_data=sql_select("select b.id,b.pub_shipment_date, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style from   product_details_master b,ppl_sewing_plan_board a where  a.job_no=b.job_no_mst and a.company_name=$company_id and b.status_active=1 and b.is_deleted=0  $buyer_id_cond $po_cond $job_no_cond  ");
	
		 $sql_data=("select c.location_id,c.line_id,c.plan_qnty,c.plan_id,c.start_hour,c.end_hour,c.duration,c.comp_level,c.first_day_output,c.increment_qty,c.terget,c.day_wise_plan,c.company_id,c.item_number_id ,c.off_day_plan,  b.id as po_id,b.pub_shipment_date,b.po_quantity,c.start_date,c.end_date, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style 
		from  wo_po_break_down b,wo_po_details_master a, ppl_sewing_plan_board c where  a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.company_name=$company_id and b.status_active=1 and b.is_deleted=0  $buyer_id_cond $po_cond $date_cond $job_no_cond "); //order by c.start_date asc
		$data_result=sql_select($sql_data);
		$sewing_data=array();
		$rowcount=count($data_result);
		$i=0;
		$start_date_db=date("Y-m-d",strtotime($start_date));
		
		foreach( $data_result as $row)
		{
			$i++;
			if( date("Y-m-d",strtotime($row[csf("start_date")]))< $start_date_db) $start_date_db=date("Y-m-d",strtotime($row[csf("start_date")]));
			if( date("Y-m-d",strtotime($row[csf("end_date")]))> $end_date_db) $end_date_db=date("Y-m-d",strtotime($row[csf("end_date")]));
			//echo $start_date_db."==".$end_date_db; die;
			//if($i==1) $start_date=date("Y-m-d",strtotime($row[csf("start_date")]));
			if( $check_duppli[$row[csf("po_id")]][$row[csf("line_id")]]=='')
			{	
				$po_no_array[$row[csf("po_id")]]++;
				$check_duppli[$row[csf("po_id")]][$row[csf("line_id")]]=$row[csf("line_id")];
			}
				
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['po']=$sewing_data;
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['plan_id']=$row[csf("plan_id")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['plan_qnty']+=$row[csf("plan_qnty")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['start']=$row[csf("start_hour")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['end']=$row[csf("end_hour")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['duration']=$row[csf("duration")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['comp']=$row[csf("comp_level")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['first_day']=$row[csf("first_day_output")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['increment']=$row[csf("increment_qty")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['terget']=$row[csf("terget")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['day_wise']=$row[csf("day_wise_plan")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['item_id']=$row[csf("item_number_id")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['off_day']=$row[csf("off_day_plan")];
			
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['po_qty']+=$row[csf("po_quantity")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['buyer']=$row[csf("buyer_name")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['job']=$row[csf("job_no_prefix_num")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['style']=$row[csf("style")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['po_number']=$row[csf("po_number")];
			$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['pub_shipment']=$row[csf("pub_shipment_date")];
			
		}
		echo $start_date_db."==".$end_date_db;  
		$num_days=datediff("d",$start_date_db,$end_date_db);
		?>
        
        <div>
            <fieldset style="width:1090px;">
                <table width="1090" cellspacing="0" cellpadding="0" border="0" rules="all" class="rpt_table"  >
                	<thead>
                      
                        <th width="40">SL</th>
                        <th width="150">Buyer/Style Ref/Job No</th>
                        <th width="120">Order No & Ship Date</th>
                        <th width="80">Order Qty</th>
                        <th width="80">Prod. Qty</th>
                        <th width="80">Yet to Prod.</th>
                        <th width="100">Line No/ Input Qty</th>
                        <th width="100">Line Prod. Total</th>
                        <th width="100">Line Avg./ Day</th>
                        <th width="150">Particulars</th>
                         <?
                        for($m=0;$m<$num_days;$m++)
                        {
                            $ddate=add_date($start_date_db,$m)
                            ?>
                                <th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
                            <?
                        }
                        ?>
                    </thead>
                    <?
					
					foreach($sewing_data as $po_id=>$linedata)
					{
						$k=0;
						foreach($linedata as $lineid=>$pdata)
						{
							if($k==0) //Full TR
							{
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
									<td width="40" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><? echo $i; ?></td>
									<td width="150" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><p><? echo $buyer_arr[$val['buyer']].'<br>'.$val['style'].'<br>'.$val['job'].'<br>'; ?> </p></td>
									<td width="120" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><p><? echo $val['po_number'].'<br>'.change_date_format($val['shipment_date']).'<br>'; ?> </p></td>
									<td width="80" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><p><? echo number_format($val['po_qty'],2); ?> </p> </td>
									<td width="80" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><p><? //echo $val; ?> </p> </td>
									<td width="80" rowspan="<? echo $po_no_array[$po_id]*3; ?>"> <p><? //echo $val; ?> </p></td>
									<td width="100" rowspan="3" ><p><?  echo $line_name_library[$val['line']]; ?> </p> </td>
									<td width="100" rowspan="3" > <p><? //echo $val; ?> </p></td>
									<td width="100" rowspan="3" > <p><? //echo $val; ?> </p></td>
                                  	
									<td width="150"><p>Planed</p> </td>
									 <?
									for($m=0;$m<$num_days;$m++)
									{
										$ddate=add_date($start_date_db,$m)
										?>
											<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
										<?
									}
									?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									
									<td width="150"><p>Actual</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m)
											?>
												<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
											<?
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									 
									<td width="150"><p>Variance</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m)
											?>
												<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
											<?
										}
										?>			
								</tr>
							   <?
							}
							else //
							{
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									<td width="100" rowspan="3" ><p><?  echo $line_name_library[$val['line']]; ?> </p> </td>
									<td width="100" rowspan="3" > <p><? //echo $val; ?> </p></td>
									<td width="100" rowspan="3" > <p><? //echo $val; ?> </p></td>
                                  	
									<td width="150"><p>Planed</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m)
											?>
												<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
											<?
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									
									<td width="150"><p>Actual</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m)
											?>
												<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
											<?
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
									 
									<td width="150"><p>Variance</p> </td>
									 <?
									for($m=0;$m<$num_days;$m++)
									{
										$ddate=add_date($start_date_db,$m)
										?>
											<th width="80"><? echo  date("M-d",strtotime($ddate)); ?></th>
										<?
									}
									?>
								</tr>
							   <?
							}
							$k++;
						}
						
					}
				
					?>
                    
                </table>
                
        <?
		 
		
}



?>
      
 