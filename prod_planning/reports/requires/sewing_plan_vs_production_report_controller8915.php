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
	$buyer_arr=return_library_array( "select id, short_name from lib_buyer", "id", "short_name"  );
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
		if ($cbo_location_id==0) $location_id_cond=""; else $location_id_cond=" and c.location_id=$cbo_location_id ";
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
		if($db_type==0) $lead_day="DATEDIFF(pub_shipment_date,po_received_date) as  date_diff";
		else if($db_type==2) $lead_day="(b.pub_shipment_date-b.po_received_date) as  date_diff";
			if ($cbo_location_id==0) $location_id_cond_res=""; else $location_id_cond_res=" and location_id=$cbo_location_id ";
			if ($cbo_location_id==0) $location_id_cond_sewing=""; else $location_id_cond_sewing=" and location=$cbo_location_id ";
			//echo "select id,line_number from  prod_resource_mst where company_id='$company_id'  and is_deleted=0 $location_id_cond_res order by id ";
			$prod_res_arr=array();
			$prod_reso=sql_select("select id,line_number from  prod_resource_mst where company_id='$company_id'  and is_deleted=0 $location_id_cond_res order by id ");
			foreach($prod_reso as $row)
			{
				$line_ids=explode(",",$row[csf('line_number')]);
				
				 $prod_res_arr[$row[csf('id')]]=$line_ids[0];
			}
		 //$prod_reso_arr=return_library_array("select id,line_number from  prod_resource_mst where company_id='$company_id'  and is_deleted=0 $location_id_cond_res order by id ", "id","line_number");
		 $sql_data=("select c.location_id,c.line_id,c.plan_qnty,c.plan_id,c.start_hour,c.end_hour,c.duration,$lead_day,c.comp_level,c.first_day_output,c.increment_qty,c.terget,c.day_wise_plan,c.company_id,c.item_number_id ,c.off_day_plan,  b.id as po_id,b.pub_shipment_date,b.po_quantity,c.start_date,c.end_date, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style 
		from  wo_po_break_down b,wo_po_details_master a, ppl_sewing_plan_board c where  a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.company_name=$company_id and b.status_active=1 and b.is_deleted=0  $buyer_id_cond $po_cond $date_cond $job_no_cond $location_id_cond "); //order by c.start_date asc
		$data_result=sql_select($sql_data);
		$sewing_data=array();$sewing_data2=array();
		$rowcount=count($data_result);
		$i=0;
		$start_date_db=date("Y-m-d",strtotime($start_date));
		$end_date_db=date("Y-m-d",strtotime($end_date));
		foreach( $data_result as $row)
		{
			$i++;
			if( date("Y-m-d",strtotime($row[csf("start_date")]))< $start_date_db) $start_date_db=date("Y-m-d",strtotime($row[csf("start_date")]));
			if( date("Y-m-d",strtotime($row[csf("end_date")]))> $end_date_db) $end_date_db=date("Y-m-d",strtotime($row[csf("end_date")]));
			
			//if($i==1) $start_date=date("Y-m-d",strtotime($row[csf("start_date")]));
			if( $check_duppli[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]=='')
			{	
				$po_no_array[$row[csf("po_id")]]++;
				$check_duppli[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]=$row[csf("line_id")];
			}
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['po']=$sewing_data;
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['plan_id']=$row[csf("plan_id")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['plan_qnty']=$row[csf("plan_qnty")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['start']=$row[csf("start_hour")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['end']=$row[csf("end_hour")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['duration']=$row[csf("duration")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['comp']=$row[csf("comp_level")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['first_day']=$row[csf("first_day_output")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['increment']=$row[csf("increment_qty")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['terget']=$row[csf("terget")];
			//$sewing_data[$row[csf("po_id")]][$row[csf("line_id")]]['day_wise']=$row[csf("day_wise_plan")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['item_id']=$row[csf("item_number_id")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['off_day']=$row[csf("off_day_plan")];
			
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['po_qty']=$row[csf("po_quantity")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['lead_day']=$row[csf("date_diff")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['buyer']=$row[csf("buyer_name")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['job']=$row[csf("job_no_prefix_num")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['style']=$row[csf("style")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['po_number']=$row[csf("po_number")];
			$sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]]['pub_shipment']=$row[csf("pub_shipment_date")];
			$plan_data=explode(",",$row[csf("day_wise_plan")]);
			//$d=0;
			$d=0;
			foreach($plan_data as $qty)
			{
				$ddate=add_date($start_date_db,$d);
				
				 $sewing_data[$row[csf("location_id")]][$row[csf("po_id")]][$row[csf("line_id")]][date("M-d",strtotime($ddate))]['day_wise']=$qty;
				 
				  $d++;
			}
		}
			$total_sewing_data_arr=array();$total_sewing_data_arr2=array();$total_sewing_data_arr3=array();
			$tot_sewing_prod=sql_select( "select production_date,production_quantity as prod_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 and production_type=5 ");
		
		foreach($tot_sewing_prod as $row)
		{
			 $ddate=add_date($start_date_db,$d);
			 $prod_date=date("M-d",strtotime($row[csf('production_date')]));
			 $total_sewing_data_arr3[$prod_date]+=$row[csf('prod_quantity')];
		} 
			$sql_sewing_prod=sql_select( "select po_break_down_id,location, item_number_id, sum(production_quantity) as production_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 and production_type=5   group by po_break_down_id, item_number_id,location");//Output qty//Actual Qty
		
		foreach($sql_sewing_prod as $row)
		{
			 $ddate=add_date($start_date_db,$d);
			 $prod_date=date("M-d",strtotime($row[csf('production_date')]));
			 $total_sewing_data_arr2[$row[csf('location')]][$row[csf('po_break_down_id')]][$row[csf('item_number_id')]]['qty']=$row[csf('production_quantity')];
		}
			$sql_sewing=sql_select( "select po_break_down_id,production_date,location, item_number_id,sewing_line,prod_reso_allo, sum(production_quantity) as production_quantity from pro_garments_production_mst where company_id=$company_id  and status_active=1 and is_deleted=0 and production_type=5 $location_id_cond_sewing   group by po_break_down_id, item_number_id, location,sewing_line,production_date,prod_reso_allo");
		foreach($sql_sewing as $row) //Output qty/Actual Qty
		{
			 $ddate=add_date($start_date_db,$d);
			 $prod_date=date("M-d",strtotime($row[csf('production_date')]));
			 
			 $prod_reso_allo=$row[csf('prod_reso_allo')]; 
			 $total_sewing_data_arr[$row[csf('location')]][$row[csf('po_break_down_id')]][$row[csf('item_number_id')]]['prod_reso_allo']=$row[csf('prod_reso_allo')];
			
			if($prod_reso_allo==0)
			{
				 $total_sewing_data_arr[$row[csf('location')]][$row[csf('po_break_down_id')]][$row[csf('sewing_line')]][$row[csf('item_number_id')]][$prod_date]['prod_qty']=$row[csf('production_quantity')];
			}
			else
			{ 
				//echo $row[csf('sewing_line')];
				 $line_number=$prod_res_arr[$row[csf('sewing_line')]];
				 //print_r( $line_number);
				 //explode(",",$prod_res_arr[$row[csf('sewing_line')]]);
				//print_r($line_number);
				 $total_sewing_data_arr[$row[csf('location')]][$row[csf('po_break_down_id')]][$line_number][$row[csf('item_number_id')]][$prod_date]['prod_qty']=$row[csf('production_quantity')];
			}
		} 
			$total_sewing_input_data_arr=array();
			$sql=sql_select( "select po_break_down_id,production_date,location, item_number_id,sewing_line, sum(production_quantity) as production_quantity from pro_garments_production_mst where status_active=1 and is_deleted=0 and production_type=4  group by po_break_down_id, item_number_id,location, sewing_line,production_date");
		foreach($sql as $row)
		{
			$ddate=add_date($start_date_db,$d);
			$prod_date=date("M-d",strtotime($row[csf('production_date')]));
			$total_sewing_input_data_arr[$row[csf('location')]][$row[csf('po_break_down_id')]][$row[csf('sewing_line')]][$row[csf('item_number_id')]]=$row[csf('production_quantity')];
		} 
			$production_days_data_arr=array();
			$sql_prod_day= "SELECT count(distinct(production_date)) as ids,po_break_down_id as po_id,sewing_line,location,item_number_id FROM pro_garments_production_mst  WHERE status_active=1 and is_deleted=0 group by po_break_down_id,sewing_line,location,item_number_id";
			$result_day = sql_select( $sql_prod_day );
		foreach( $result_day as $row)
		{
			$production_days_data_arr[$row[csf("location")]][$row[csf("po_id")]][$row[csf("sewing_line")]][$row[csf("item_number_id")]]['day']=$row[csf("ids")];
		}
			//echo $start_date_db."==".$end_date_db;
			$num_days=datediff("d",$start_date_db,$end_date_db);
			$total_day=$num_days;
			$width=$total_day*80+920;
			ob_start();	
		?>
        <div>
            <fieldset style="width:<? echo $width+10; ?>px;">
                <table width="<? echo $width; ?>" cellspacing="0" cellpadding="0" border="0" rules="all" class="rpt_table"  >
                	<thead>
                        <th width="40">SL</th>
                        <th width="90">Buyer/Style Ref/Job No</th>
                        <th width="90">Order No & Ship Date</th>
                        <th width="70">Order Qty</th>
                        <th width="80">Prod. Qty</th>
                        <th width="80">Yet to Prod.</th>
                        <th width="50">Early/ Late By</th>
                        <th width="100">Line No/Input Qty</th>
                        <th width="80">Line Prod. Total</th>
                        <th width="70">Line Avg./Day</th>
                        <th width="100">Particulars</th>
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
             	</table>
                <div style="width:<? echo $width+20; ?>px; overflow-y:scroll; max-height:330px;" id="scroll_body">
                <table width="<? echo $width; ?>" cellspacing="0" cellpadding="0" border="0" rules="all" class="rpt_table">
                <?
				//echo $num_days;
    foreach($sewing_data as $unit_key=>$sewing_data_arr) //Unit Start Here
	{
				?>
                <tr  bgcolor="#BEC6BB">
                <td align="left" colspan="<? echo $num_days+11 ?>"><strong> Sewing Unit : <? echo $location_library[$unit_key]; ?> </strong></td>
                </tr>
                    <?
					$j=1;$actual_line_balance_array=array(); $date_actual_qty_arr=array();$date_actual_qty_arr2=array();$order_wise_actual_qty_arr=array();
					foreach($sewing_data_arr as $po_id=>$linedata)
					{
						 if ($k%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";
						$k=0;$prod_qty=0;$order_check_arr=array();$order_qty_arr=array();//$tot_input_qty=0;
						//echo $daily_production=$tna_task_update_data[$po_id][86]['doneqnty']/$production_days_data_arr[$po_id]['day'];
						foreach($linedata as $lineid=>$pdata)
						{
							$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
							$prod_qty=$total_sewing_data_arr2[$unit_key][$po_id][$item_id]['qty'];
							$production_days=$production_days_data_arr[$unit_key][$po_id][$lineid][$item_id]['day'];
							$daily_production=$prod_qty/$production_days;
							$balance=$pdata['po_qty']-$prod_qty;
							$days_required=ceil($balance/$daily_production);
							$to_be_end=add_date(date("Y-m-d",time()),$days_required);
							$late_early=datediff("d",$to_be_end,$pdata['pub_shipment']);
							if($late_early<3)
							{
								$color="red";
							}
							 $late_early=$late_early-2;
							//	$tot_input_qty=0;
							//echo $pdata['pub_shipment'];
							if($k==0) //Full TR
							{
								$z=1;
								$data_check=$po_id;
								if(!in_array($data_check,$order_check_arr))
								{
									if($j!=1) // Order wise sum/total here------------
									{ 
								
									?>
										<tr class="tbl_bottom">
                                             <td width="90" colspan="3">Sub Total</td>
                                             <td width="70"><? echo  number_format($order_qty,2);$order_qty_unit+=$order_qty;$order_qty_grand+=$order_qty;$order_qty=0; ?></td>
                                             <td width="80"><? echo number_format($tot_prod_qty,2);$prod_qty_unit+=$tot_prod_qty;$prod_qty_grand+=$tot_prod_qty;
											 $tot_prod_qty=0;?></td>
                                             <td width="80"><? echo number_format($tot_yet_to_prod,2);$yet_prod_qty_unit+=$tot_yet_to_prod; $yet_prod_qty_grand+=$tot_yet_to_prod;
											  $tot_yet_to_prod=0;?></td>
                                              <td width="50"></td>
                                             <td width="100"><? echo number_format($tot_input_qty,2); $tot_input_qty_unit +=$tot_input_qty; $tot_input_qty_grnd +=$tot_input_qty;
											 $tot_input_qty=0;?></td>
                                             <td width="80"><? echo number_format($tot_actual,2);$actual_qty_tot_unit +=$tot_actual;  $actual_qty_tot_grnd +=$tot_actual;
											 $tot_actual=0;  ?></td>	 			 
                                             <td width="70"></td>
                                            
                                             <td width="100"></td>
                                            <? $order_wise_actual_qty=0;
											 for($m=0;$m<$num_days;$m++)
												{
													$ddate=add_date($start_date_db,$m);
													$pdate=date("M-d",strtotime($ddate));
													$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
													$actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
													$order_wise_actual_qty=$order_wise_actual_qty_arr[$pdate];
													?>
												<td width="80"><? echo  $order_wise_actual_qty_arr[$pdate]; $order_wise_actual_qty_arr[$pdate]=0; ?></td>
													<?
												}
												//empty($order_wise_actual_qty_arr);
                                          unset($order_wise_actual_qty_arr[$pdate]); 
										?>
										</tr>
                                        <?
										$order_check_arr[]=$data_check;
									} //$j++; 
										?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $j; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $j; ?>"> 
									<td width="40" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><? echo $j; ?></td>
									<td width="90" align="center" rowspan="<? echo $po_no_array[$po_id]*3; ?>">
                                    <p><? echo $buyer_arr[$pdata['buyer']].'<br>'.$pdata['style'].'<br>'.$pdata['job']; ?> </p></td>
									<td width="90" align="center" rowspan="<? echo $po_no_array[$po_id]*3; ?>">
                                    <p><? echo $pdata['po_number'].'<br>'.change_date_format($pdata['pub_shipment']).'<br>'.$pdata['lead_day'].' Days'; ?> </p></td>
									<td width="70" align="right" rowspan="<? echo $po_no_array[$po_id]*3; ?>"><p><? $order_qty+=$pdata['po_qty'];echo number_format($pdata['po_qty']); ?> </p>                           </td>
									<td width="80"  align="right" rowspan="<? echo $po_no_array[$po_id]*3; ?>">
                                    <p><? 
									$tot_prod_qty+=$prod_qty;
									echo number_format($prod_qty,2); ?> </p> </td>
									<td width="80"  align="right" rowspan="<? echo $po_no_array[$po_id]*3; ?>"> 
                                    <p><? $yet_to_prod=$prod_qty-$pdata['po_qty'];$tot_yet_to_prod+=$yet_to_prod;echo number_format($yet_to_prod); ?> </p></td>
                                    <td width="50" bgcolor="<? echo $color; ?>" rowspan="<? echo $po_no_array[$po_id]*3; ?>" title="Early/Late By" align="center" > <p><? echo $late_early; ?> </p></td>
                                    
									<td width="100" align="center" rowspan="3" title="Sewing Input" ><p><? 
									$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
									//echo $unit_key.'='.$po_id.'='.$lineid.'='.$item_id;
									$total_sewing_input_data_arr[$unit_key][$po_id][$lineid][$item_id];
									$sewing_input=$total_sewing_input_data_arr[$unit_key][$po_id][$lineid][$item_id];
									$tot_input_qty+=$sewing_input;
									 echo $line_name_library[$lineid].'<br>'.number_format($sewing_input); ?> </p> </td>
									<td width="80" rowspan="3"  align="right"><p><?
									 $tot_line_prod_qty=0;$tot_row=0;$actual_qty_tot=0;
										for($p=0;$p<$num_days;$p++)
										{
											$ddate=add_date($start_date_db,$p);
											$pdate=date("M-d",strtotime($ddate));
											$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
											$actual_qty_tot+=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
											$tot_row+=count($total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty']);
											$tot_line_prod_qty+=$actual_qty_tot;
										} 
										$tot_actual+=$actual_qty_tot;
									echo number_format($actual_qty_tot); ?> </p></td>
									<td width="70" rowspan="3"  align="right" > <p><? echo number_format($actual_qty_tot/$tot_row); ?> </p></td>
                                    
									<td width="100"><p>Planed</p> </td>
									 <?
									for($m=0;$m<$num_days;$m++)
									{
										//print_r($planed_qty);
										?>
                                    <td align="right" width="80"><? 
                                   // echo $pdate;
								     $ddate=add_date($start_date_db,$m);
									 $pdate=date("M-d",strtotime($ddate));
									 $duration=$sewing_data[$unit_key][$po_id][$lineid][$pdate]['duration'];
								     $plan_qty=$sewing_data[$unit_key][$po_id][$lineid][$pdate]['day_wise'];
										if($plan_qty==0 || $plan_qty=="")
											{
											echo "";	
											}
										else
											{
											echo  number_format($plan_qty);
											}
                                     ?></td>
										<?
									}
									?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tract_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tract_<? echo $k; ?>">
									<td width="100"><p>Actual</p> </td>
									 <?
									 $tot_line_prod_qty=0;$tot_row=0;$actual_line_balance_array=array();
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m);
											$pdate=date("M-d",strtotime($ddate));
											$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
											$actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
											$tot_row+=count($actual_qty);
											?>
                                        <td align="right" width="80"><? $tot_line_prod_qty+=$actual_qty;
                                        if($actual_qty==0 || $actual_qty=="")
                                            {
                                                echo "";
                                            }
                                        else
                                            {
                                            echo  number_format($actual_qty);
                                            }
                                        ?></td>
											<?
											$order_wise_actual_qty_arr[$pdate]+=$actual_qty;
											$date_actual_qty_arr[$pdate]+=$actual_qty;
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('trvari_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="trvari_<? echo $k; ?>">
									<td width="100"><p>Variance</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m);
										 	$pdate=date("M-d",strtotime($ddate));
											$plan_qty=$sewing_data[$unit_key][$po_id][$lineid][$pdate]['day_wise'];
										 
											$ddate=add_date($start_date_db,$m);
											$pdate=date("M-d",strtotime($ddate));
											$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
											$actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
											
											?>
                                        <td align="right" width="80"><? $tot_variance=$actual_qty-$plan_qty;
                                        if($tot_variance==0 || $tot_variance=="")
                                            {
                                             echo "";	
                                            }
                                        else
                                            {
                                            echo  number_format($tot_variance);	
                                            }
                                      ?></td>
											<?
										}
										?>			
								</tr>
							   <?
								} //check end
								//$k++;
							}
							else  
							{
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $j; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $j; ?>">
									<td width="100" align="center" rowspan="3" title="Sewing Input" ><p><?  
									$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
									$sewing_input=$total_sewing_input_data_arr[$unit_key][$po_id][$lineid][$item_id];
									$tot_input_qty+=$sewing_input;
									echo $line_name_library[$lineid].'<br>'.number_format($sewing_input); ?> </p> </td>
									<td width="80"  rowspan="3"  align="right"  > <p><? 
									$tot_row=0;$actual_qty_tot=0;
									for($p=0;$p<$num_days;$p++)
									{
										$ddate=add_date($start_date_db,$p);
										$pdate=date("M-d",strtotime($ddate));
										$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
										$actual_qty_tot+=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
										$tot_row+=count($total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty']);
									} 
									$tot_actual+=$actual_qty_tot;
									echo number_format($actual_qty_tot,2); ?> </p></td>
									<td width="70" rowspan="3" align="right" > <p><? 
									echo number_format($actual_qty_tot/$tot_row); ?> </p></td>
									<td width="100"><p>Planed</p> </td>
									 <?
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m);
											$pdate=date("M-d",strtotime($ddate));
											$plan_qty=$sewing_data[$unit_key][$po_id][$lineid][$pdate]['day_wise'];
											?>
                                    <td align="right" width="80"><?
										if($plan_qty==0 || $plan_qty=="")
											{
											 echo " ";	
											}
										else
											{
											echo  number_format($plan_qty);
											}
                                    ?></td>
											<?
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tract_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="tract_<? echo $k; ?>">
									<td width="100"><p>Actual</p> </td>
									 <?
									  $tot_line_prod_qty=0;$tot_row=0;
										for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m);
											$pdate=date("M-d",strtotime($ddate));
											$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
											//$prod_reso_allo=$total_sewing_data_arr[$unit_key][$po_id][$item_id]['prod_reso_allo'];
											$actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];											
											$tot_row+=count($actual_qty);
											?>
									<td align="right" width="80"><?  $tot_line_prod_qty+=$actual_qty; 
											if($actual_qty==0 || $actual_qty=="")
											{
												echo  "";	
											}
											else
											{
												echo  number_format($actual_qty);
											}
									 ?></td>
											<?
											$order_wise_actual_qty_arr[$pdate]+=$actual_qty;
											$date_actual_qty_arr[$pdate]+=$actual_qty;
										}
										?>
								</tr>
                                <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('trvari_<? echo $k; ?>','<? echo $bgcolor; ?>')" id="trvari_<? echo $k; ?>">
									<td width="100"><p>Variance</p> </td>
									 <?
									for($m=0;$m<$num_days;$m++)
										{
											$ddate=add_date($start_date_db,$m);
										 	$pdate=date("M-d",strtotime($ddate));
											$plan_qty=$sewing_data[$unit_key][$po_id][$lineid][$pdate]['day_wise'];
											$item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
											$actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$pdate]['prod_qty'];
											?>
                                    <td  align="right" width="80"><? $tot_variance=$actual_qty-$plan_qty; 
											if($tot_variance==0 || $tot_variance=="")
											{
												echo "";
											}
											else
											{
												echo  number_format($tot_variance);
											}
                                     ?></td>
											<?
										}
									?>
								</tr>
							   <?
							}
							$k++;
						}
						$j++;
					}
					if(count($sewing_data_arr>0))
					{
						?>
                       <tr class="tbl_bottom">
                                        	
                         <td width="90" colspan="3">Sub Total</td>
                         <td width="70"><? echo  number_format($order_qty,2);$order_qty_unit+=$order_qty;$order_qty_grand+=$order_qty;$order_qty=0; ?></td>
                         <td width="80"><? echo number_format($tot_prod_qty,2);$prod_qty_unit+=$tot_prod_qty;$prod_qty_grand+=$tot_prod_qty;$tot_prod_qty=0;?></td>
                         <td width="80"><? echo number_format($tot_yet_to_prod,2);$yet_prod_qty_unit+=$tot_yet_to_prod;$yet_prod_qty_grand+=$tot_yet_to_prod;$tot_yet_to_prod=0;?>
                         </td>
                         <td width="50"></td>
                         <td width="100"><? echo number_format($tot_input_qty,2); $tot_input_qty_grnd +=$tot_input_qty; $tot_input_qty_unit +=$tot_input_qty; $tot_input_qty=0;
                          //unset($tot_input_qty);  ?></td>
                          <td width="80"><? echo number_format($tot_actual,2);$actual_qty_tot_unit +=$tot_actual;  $actual_qty_tot_grnd +=$tot_actual;
							 $tot_actual=0;  ?>
                          </td>
                          <td width="70"></td>
                          <td width="100"></td>
                        <? $order_wise_actual_qty=0;
                         for($m=0;$m<$num_days;$m++)
                            {
                                $ddate=add_date($start_date_db,$m);
                                $pdate=date("M-d",strtotime($ddate));
                                $item_id=$sewing_data[$unit_key][$po_id][$lineid]['item_id'];
                                $actual_qty=$total_sewing_data_arr[$unit_key][$po_id][$lineid][$item_id][$pdate]['prod_qty'];
                                $order_wise_actual_qty=$order_wise_actual_qty_arr[$pdate];
                                ?>
                            <td width="80"><? echo  $order_wise_actual_qty_arr[$pdate]; $order_wise_actual_qty_arr[$pdate]=0; ?></td>
                                <?
                            }
                            //empty($order_wise_actual_qty_arr);
                      unset($order_wise_actual_qty_arr[$pdate]); 
                    ?>
                    </tr> 
                        <?
					}
					?>
                        <tr class="tbl_bottom">
                            <td colspan="3"> Unit Wise  Total</td>
                             <td width="70"><? echo number_format($order_qty_unit,2);$order_qty_unit=0;?></td>
                             <td width="80"><? echo number_format($prod_qty_unit,2);$prod_qty_unit=0;?></td>
                             <td width="80"><? echo number_format($yet_prod_qty_unit,2); $yet_prod_qty_unit=0;?></td>
                             <td width="50"></td>
                             <td width="100"><? echo number_format($tot_input_qty_unit,2); $tot_input_qty_unit=0; ?></td>
                             <td width="80"><? echo number_format($actual_qty_tot_unit,2); $actual_qty_tot_unit=0; ?></td>
                             <td width="70"></td>
                             <td width="100"></td>
                                <?
                                $total_actual_qty=0;$actual_line_balance_array=array();
                                for($m=0;$m<$num_days;$m++)
                                {
                                    $ddate=add_date($start_date_db,$m);
                                   $pdate=date("M-d",strtotime($ddate));
                                    $date_actual_qty_arr[$pdate];
                                ?>
                            <td width="80"> <? echo number_format($date_actual_qty_arr[$pdate]); ?></td>
                            <?
                            $date_actual_qty_arr2[$pdate]+=$date_actual_qty_arr[$pdate];
                                }
                        ?>
                        </tr>
                       
        <?
	} // Unit wise end
				 if($num_days!="") //Grand Total
				{ //echo $width;
	?>				
     				<tr class="tbl_bottom">
                        <td colspan="3"> Grand Total </td>
                         <td width="70"><? echo  number_format($order_qty_grand,2);?></td>
                         <td width="80"><? echo  number_format($prod_qty_grand,2);?></td>
                         <td width="80"><? echo  number_format($yet_prod_qty_grand,2);?></td>
                         <td width="50"></td>
                         <td width="100"><? echo number_format($tot_input_qty_grnd,2);?></td>
                         <td width="80"><? echo number_format($actual_qty_tot_grnd,2);?></td>
                         <td width="70"> <?  //echo $tot_input_qty;?></td>
                         <td width="100"></td>
                            <?
                            for($m=0;$m<$num_days;$m++)
                            {
                                $ddate=add_date($start_date_db,$m);
                               $pdate=date("M-d",strtotime($ddate));
                               // $date_actual_qty_arr2[$pdate];
                            ?>
						 <td width="80" align="right"> <? echo number_format($date_actual_qty_arr2[$pdate]); ?></td>
						<?
						}
					?>
					</tr>
                    <?
				}
				?>
                 </table>
                 </div>
                 </fieldset>
                 </div>
		<?
	foreach (glob("$user_name*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$name=time();
	$filename=$user_name."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');
	$is_created = fwrite($create_new_doc,ob_get_contents());
	$filename="".$user_name."_".$name.".xls";
	echo "$total_data####$filename";
	
	exit();
		
}


?>
      
 