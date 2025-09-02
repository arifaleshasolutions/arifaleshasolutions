<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
extract($_REQUEST);
$permission=$_SESSION['page_permission'];

include('../../../includes/common.php');

$user_name = $_SESSION['logic_erp']["user_id"];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$company_arr=return_library_array( "select id, company_short_name from lib_company",'id','company_short_name');
$yarn_count_details=return_library_array( "select id,yarn_count from lib_yarn_count", "id", "yarn_count"  );
$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 0, "-- All Buyer --", $selected, "" ,0); 
	exit();
}

if($action=="buyer_name_search_popup")
{
	echo load_html_head_contents("Buyer Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
     
	<script>
		
		var selected_id = new Array; var selected_name = new Array;
		
		function check_all_data()
		{
			var tbl_row_count = document.getElementById( 'list_view' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ )
			{
				$('#tr_'+i).trigger('click'); 
			}
		}
		
		function toggle( x, origColor ) 
		{
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( str ) {
			
			if (str!="") str=str.split("_");
			 
			toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFCC' );
			 
			if( jQuery.inArray( str[1], selected_id ) == -1 ) {
				selected_id.push( str[1] );
				selected_name.push( str[2] );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == str[1] ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
			}
			var id = ''; var name = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + '*';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_buyer_id').val( id );
			$('#hide_buyer_name').val( name );
		}
	
    </script>

	<input type="hidden" id="hide_buyer_id" name="hide_buyer_id">
    <input type="hidden" id="hide_buyer_name" name="hide_buyer_name">
<? 
	$arr=array();  
	$sql="select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active=1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$companyID' and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name";
	
	echo create_list_view("list_view","Buyer Name","300","370","280",0,$sql,"js_set_value","id,buyer_name",'',1,0,$arr,"buyer_name",'','setFilterGrid("list_view",-1);','0','',1);

	exit();	 
}

if($action=="order_no_search_popup")
{
	echo load_html_head_contents("Order No Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
     
	<script>
		
		var selected_id = new Array; var selected_name = new Array;
		
		function check_all_data()
		{
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ )
			{
				$('#tr_'+i).trigger('click'); 
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( str ) {
			
			if (str!="") str=str.split("_");
			 
			toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFCC' );
			 
			if( jQuery.inArray( str[1], selected_id ) == -1 ) {
				selected_id.push( str[1] );
				selected_name.push( str[2] );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == str[1] ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
			}
			var id = ''; var name = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + '*';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_order_id').val( id );
			$('#hide_order_no').val( name );
		}
	
    </script>

</head>

<body>
<div align="center">
	<form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:780px;">
            <table width="770" cellspacing="0" cellpadding="0" border="1" rules="all" align="center" class="rpt_table" id="tbl_list">
            	<thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="170">Please Enter Order No</th>
                    <th>Shipment Date</th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset"  style="width:100px;"></th> 
                    <input type="hidden" name="hide_order_no" id="hide_order_no" value="" />
                    <input type="hidden" name="hide_order_id" id="hide_order_id" value="" />
                </thead>
                <tbody>
                	<tr>
                        <td align="center">
                        	 <? 
								echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$companyID $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",0,"",0 );
							?>
                        </td>                 
                        <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Order No",2=>"Style Ref",3=>"Job No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 110, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                        </td>     
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 
                        <td align="center">
                            <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
                            <input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
                        </td>	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+document.getElementById('txt_date_from').value+'**'+document.getElementById('txt_date_to').value, 'create_order_no_search_list_view', 'search_div', 'buyer_order_wise_knitting_status_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    	</td>
                    </tr>
                    <tr>
                        <td colspan="5" height="20" valign="middle"><? echo load_month_buttons(1); ?></td>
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

if($action=="create_order_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	
	if($data[1]==0)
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
		$buyer_id_cond=" and a.buyer_name=$data[1]";
	}
	
	$search_by=$data[2];
	$search_string="%".trim($data[3])."%";

	if($search_by==1) 
		$search_field="b.po_number"; 
	else if($search_by==2) 
		$search_field="a.style_ref_no"; 	
	else 
		$search_field="a.job_no";
		
	$start_date =trim($data[4]);
	$end_date =trim($data[5]);	
	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and b.pub_shipment_date between '".change_date_format($start_date,"yyyy-mm-dd", "-")."' and '".change_date_format($end_date,"yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and b.pub_shipment_date between '".change_date_format($start_date,'','',1)."' and '".change_date_format($end_date,'','',1)."'";	
		}
	}
	else
	{
		$date_cond="";
	}
	
	if($db_type==0) $year_field="YEAR(a.insert_date) as year,"; 
	else if($db_type==2) $year_field="to_char(a.insert_date,'YYYY') as year,";
	else $year_field="";//defined Later
	
	$arr=array(0=>$company_arr,1=>$buyer_arr);
		
	$sql= "select b.id, $year_field a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, b.po_number, b.pub_shipment_date from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $date_cond order by b.id, b.pub_shipment_date";
		
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Year,Job No,Style Ref. No, Po No, Shipment Date", "80,130,50,60,130,130","760","220",0, $sql , "js_set_value", "id,po_number", "", 1, "company_name,buyer_name,0,0,0,0,0", $arr , "company_name,buyer_name,year,job_no_prefix_num,style_ref_no,po_number,pub_shipment_date", "",'','0,0,0,0,0,0,3','',1) ;
	
   exit(); 
}


if($action=="report_generate")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	$company_name= str_replace("'","",$cbo_company_name);
	$type = str_replace("'","",$cbo_type);
	if(str_replace("'","",$hide_buyer_id)==0)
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
		$buyer_id_cond=" and a.buyer_name in (".str_replace("'","",$hide_buyer_id).")";
	}
	
	$txt_job_no=str_replace("'","",$txt_job_no);
	//if(trim($txt_job_no)!="") $job_no="%".trim($txt_job_no); else $job_no="%%";
	if(trim($txt_job_no)!="") $job_no=trim($txt_job_no); else $job_no="%%";
	
	$cbo_year=str_replace("'","",$cbo_year);
	if(trim($cbo_year)!=0) 
	{
		if($db_type==0) 
		{
			$year_cond=" and YEAR(a.insert_date)=$cbo_year";
			$year_field=", YEAR(a.insert_date) as year ";
		}
		else if($db_type==2) 
		{
			$year_cond=" and to_char(a.insert_date,'YYYY')=$cbo_year";
			$year_field=", to_char(a.insert_date,'YYYY') as year ";
		}
		else 
		{
			$year_cond=""; $year_field="";
		}
	}
	else $year_cond="";
	
	if(str_replace("'","",trim($txt_order_no))=="")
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
			$po_number=trim(str_replace("'","",$txt_order_no))."%";
			$po_cond="and b.po_number like '$po_number'";
		}
	}
	
	if($type==1)
	{
		$start_date=str_replace("'","",trim($txt_date_from));
		$end_date=str_replace("'","",trim($txt_date_to));
		
		$date_cond=""; $print_unplanned=1;
		if($start_date!="" && $end_date!="")
		{
			$date_cond="and b.start_date between '".$start_date."' and '".$end_date."'";
			$print_unplanned=0;
		}
		
		$plan_data_array=array(); $program_qnty_array=array();
		$sql_plan=sql_select("select a.booking_no, a.po_id, a.dia, a.yarn_desc as pre_cost_id, a.fabric_desc, a.gsm_weight, a.determination_id, a.width_dia_type, a.program_qnty, b.id as prog_id, b.knitting_source, b.knitting_party, b.color_id, b.machine_dia, b.machine_gg, b.fabric_dia, b.stitch_length, b.start_date, b.end_date, b.status from ppl_planning_entry_plan_dtls a, ppl_planning_info_entry_dtls b where a.dtls_id=b.id and a.company_id=$company_name and b.program_qnty>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $date_cond order by b.knitting_source DESC");
		foreach($sql_plan as $planRow)
		{
			$plan_data_array[$planRow[csf('po_id')]].=$planRow[csf('booking_no')]."__".$planRow[csf('dia')]."__".$planRow[csf('pre_cost_id')]."__".$planRow[csf('fabric_desc')]."__".$planRow[csf('gsm_weight')]."__".$planRow[csf('program_qnty')]."__".$planRow[csf('prog_id')]."__".$planRow[csf('knitting_source')]."__".$planRow[csf('knitting_party')]."__".$planRow[csf('color_id')]."__".$planRow[csf('machine_dia')]."__".$planRow[csf('machine_gg')]."__".$planRow[csf('fabric_dia')]."__".$planRow[csf('stitch_length')]."__".$planRow[csf('start_date')]."__".$planRow[csf('end_date')]."__".$planRow[csf('status')]."__".$planRow[csf('determination_id')]."__".$planRow[csf('width_dia_type')]."**";
			
			$program_qnty_array[$planRow[csf('booking_no')]][$planRow[csf('po_id')]][$planRow[csf('determination_id')]][$planRow[csf('gsm_weight')]][$planRow[csf('dia')]][$planRow[csf('width_dia_type')]]+=$planRow[csf('program_qnty')];
		}
	
		$pre_cost_array=array();
		if($db_type==0)
		{
			$costing_sql=sql_select("select id,body_part_id,gsm_weight,concat_ws(', ',construction,composition) as fab_desc,lib_yarn_count_deter_id from wo_pre_cost_fabric_cost_dtls");
		}
		else
		{
			$costing_sql=sql_select("select id,body_part_id,gsm_weight, construction || ', ' || composition as fab_desc,lib_yarn_count_deter_id from wo_pre_cost_fabric_cost_dtls");	
		}
		foreach($costing_sql as $row)
		{
			$costing_per_id_library[$row[csf('id')]]['body_part']=$row[csf('body_part_id')];
			$costing_per_id_library[$row[csf('id')]]['gsm']=$row[csf('gsm_weight')]; 
			$costing_per_id_library[$row[csf('id')]]['desc']=$row[csf('fab_desc')]; 
			$costing_per_id_library[$row[csf('id')]]['determination_id']=$row[csf('lib_yarn_count_deter_id')]; 
		}
		
		$reqsDataArr=array();
		if($db_type==0)
		{
			$reqsDataArr=return_library_array( "select knit_id, group_concat(distinct(prod_id)) as prod_id from ppl_yarn_requisition_entry where status_active=1 and is_deleted=0 group by knit_id", "knit_id", "prod_id");
		}
		else
		{
			$reqsDataArr=return_library_array( "select knit_id, LISTAGG(prod_id, ',') WITHIN GROUP (ORDER BY prod_id) as prod_id from ppl_yarn_requisition_entry where status_active=1 and is_deleted=0 group by knit_id", "knit_id", "prod_id");	
		}
		
		$yarn_desc_array=array();
		$sql="select id, lot, yarn_comp_type1st, yarn_comp_percent1st, yarn_comp_type2nd, yarn_comp_percent2nd, yarn_count_id, yarn_type from product_details_master where item_category_id=1";
		$result = sql_select($sql);
		foreach($result as $row)
		{
			$compostion='';
			if($row[csf('yarn_comp_percent2nd')]!=0)
			{
				$compostion=$composition[$row[csf('yarn_comp_type1st')]]." ".$row[csf('yarn_comp_percent1st')]."%"." ".$composition[$row[csf('yarn_comp_type2nd')]]." ".$row[csf('yarn_comp_percent2nd')]."%";
			}
			else
			{
				$compostion=$composition[$row[csf('yarn_comp_type1st')]]." ".$row[csf('yarn_comp_percent1st')]."%"." ".$composition[$row[csf('yarn_comp_type2nd')]];
			}
	
			$yarn_desc=$yarn_count_details[$row[csf('yarn_count_id')]]." ".$compostion." ".$yarn_type[$row[csf('yarn_type')]];//$row[csf('lot')]." ".
			$yarn_desc_array[$row[csf('id')]]=$yarn_desc;
		}

		$bookingDataArr=array();
		$sql_wo=sql_select("select a.booking_no, b.pre_cost_fabric_cost_dtls_id, b.po_break_down_id, b.dia_width, sum(b.grey_fab_qnty) as qnty from wo_booking_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and a.company_id=$company_name and a.item_category=2 and a.fabric_source=1 and b.grey_fab_qnty>0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.booking_no, b.po_break_down_id, b.pre_cost_fabric_cost_dtls_id, b.dia_width order by b.dia_width");
		foreach($sql_wo as $woRow)
		{
			$bookingDataArr[$woRow[csf('po_break_down_id')]].=$woRow[csf('booking_no')]."**".$woRow[csf('pre_cost_fabric_cost_dtls_id')]."**".$woRow[csf('dia_width')]."**".$woRow[csf('qnty')]."__";
		}
		
		$prodDataArr=array();
		$sql_prod=sql_select("select c.po_breakdown_id, a.booking_id, sum(c.quantity) as knitting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and c.entry_form=2 and a.item_category=13 and a.entry_form=2 and a.receive_basis=2 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by c.po_breakdown_id, a.booking_id");
		foreach($sql_prod as $prodRow)
		{
			$prodDataArr[$prodRow[csf('po_breakdown_id')]][$prodRow[csf('booking_id')]]=$prodRow[csf('knitting_qnty')];
		}
	
		$sql="select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, b.id as po_id, b.po_number $year_field from wo_po_details_master a, wo_po_break_down b, wo_booking_dtls d where a.job_no=b.job_no_mst and b.id=d.po_break_down_id and a.company_name=$company_name and a.job_no_prefix_num like '$job_no' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and d.status_active=1 and d.is_deleted=0 and d.grey_fab_qnty>0 $buyer_id_cond $po_cond $year_cond group by b.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, b.po_number, a.insert_date order by a.buyer_name, a.job_no, b.id";
		//echo $sql;//die;a.job_no like 
		ob_start();
	?>
		<fieldset style="width:1685px;">
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1658" class="rpt_table" >
				<thead>
					<th width="40">SL</th>
					<th width="60">Job No</th>
					<th width="50">Year</th>
					<th width="110">Order No</th>
					<th width="120">Knitting Company</th>
					<th width="70">Program No</th>
					<th width="80">Start Date</th>
					<th width="80">End Date</th>
					<th width="180">Fabric Description</th>
					<th width="200">Yarn Description</th>
					<th width="80">Color</th>
					<th width="70">Stich Length</th>
					<th width="60">M/C Dia</th>
					<th width="60">F. Dia</th>
					<th width="70">GSM</th>
					<th width="100">Req. Qty</th>
					<th width="100">Prod. Qty</th>
					<th>Balance</th>
				</thead>
			</table>
			<div style="width:1680px; overflow-y:scroll; max-height:450px;" id="scroll_body">
				<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1658" class="rpt_table" id="tbl_list_search">
					<? 
						$i=1; $buyer_array=array(); $po_array=array();
						$nameArray=sql_select( $sql );
						foreach ($nameArray as $row)
						{
							if(!in_array($row[csf('buyer_name')], $buyer_array))
							{
								if($z>1)
								{
								?>
									<tr bgcolor="#CCCCCC">
										<td colspan="15" align="right"><b>Order Total</b></td>
										<td align="right"><b><? echo number_format($order_req_qnty,2,'.',''); ?></b></td>
										<td align="right"><b><? echo number_format($order_prod_qnty,2,'.',''); ?></b></td>
										<td align="right"><b><? echo number_format($order_balance,2,'.',''); ?></b></td>
									</tr>
									<tr bgcolor="#CCCCCC">
										<td colspan="15" align="right"><b>Buyer Total</b></td>
										<td align="right"><b><? echo number_format($buyer_req_qnty,2,'.',''); ?></b></td>
										<td align="right"><b><? echo number_format($buyer_prod_qnty,2,'.',''); ?></b></td>
										<td align="right"><b><? echo number_format($buyer_balance,2,'.',''); ?></b></td>
									</tr>
								<?
									$buyer_req_qnty = 0;
									$buyer_prod_qnty = 0;
									$buyer_balance = 0;
									
									$order_req_qnty = 0;
									$order_prod_qnty = 0;
									$order_balance = 0;
								}
							?>
								<tr bgcolor="#EFEFEF">
									<td colspan="18">
										<b>Buyer Name:- <?php echo $buyer_arr[$row[csf('buyer_name')]]; ?></b>
									</td>
								</tr>
							<?
								$buyer_array[]=$row[csf('buyer_name')];
							}
							else
							{
								if(!in_array($row[csf('po_id')], $po_array))
								{
									if($z>1)
									{
									?>
										<tr bgcolor="#CCCCCC">
											<td colspan="15" align="right"><b>Order Total</b></td>
											<td align="right"><b><? echo number_format($order_req_qnty,2,'.',''); ?></b></td>
											<td align="right"><b><? echo number_format($order_prod_qnty,2,'.',''); ?></b></td>
											<td align="right"><b><? echo number_format($order_balance,2,'.',''); ?></b></td>
										</tr>
									<?
										$order_req_qnty = 0;
										$order_prod_qnty = 0;
										$order_balance = 0;
									}
									$po_array[]=$row[csf('po_id')];
								}
							}
							
							$planData=array_filter(explode("**",substr($plan_data_array[$row[csf('po_id')]],0,-2)));
							$plannedArray=array(); $printArray=array(); $z=1;
							if(count($planData)>0)
							{
								foreach($planData as $planRow)
								{
									$planRow=explode("__",$planRow);
									$booking_no=$planRow[0];
									$dia=$planRow[1];
									$pre_cost_id=$planRow[2];
									$fabric_desc=$planRow[3];
									$gsm_weight=$planRow[4];
									$program_qnty=$planRow[5];
									$prog_id=$planRow[6];
									$knitting_source=$planRow[7];
									$knitting_party=$planRow[8];
									$color_id=$planRow[9];
									$machine_dia=$planRow[10];
									$machine_gg=$planRow[11];
									$fabric_dia=$planRow[12];
									$stitch_length=$planRow[13];
									$start_date=$planRow[14];
									$end_date=$planRow[15];
									$status=$planRow[16];
									$determination_id=$planRow[17];
									$width_dia_type=$planRow[18];
									
									$plannedArray[$booking_no][$row[csf('po_id')]][$pre_cost_id][$dia]=$program_qnty;
									$program_qnty=$program_qnty_array[$booking_no][$row[csf('po_id')]][$determination_id][$gsm_weight][$dia][$width_dia_type];
									
									if($status!=4)
									{
										if($printArray[$booking_no][$row[csf('po_id')]][$determination_id][$gsm_weight][$dia][$width_dia_type]=="")
										{
											$printArray[$booking_no][$row[csf('po_id')]][$determination_id][$gsm_weight][$dia][$width_dia_type]=$program_qnty;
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
											
											if($knitting_source==1)
												$knit_party=$company_arr[$knitting_party]; 
											else if($knitting_source==3)
												$knit_party=$supllier_arr[$knitting_party];
											else
												$knit_party="Without Source";
										
											$prog_no=$prog_id;
											$prod_qnty=$prodDataArr[$row[csf('po_id')]][$prog_id];
											
											$balance_qnty=$program_qnty-$prod_qnty;
				
											$yarn_desc='';
											$prod_id=array_unique(explode(",",$reqsDataArr[$prog_id]));
											foreach($prod_id as $value)
											{
												if($yarn_desc=='') $yarn_desc=$yarn_desc_array[$value]; else $yarn_desc.=",<br>".$yarn_desc_array[$value];
											}
											
											$color_name='';
											$color_id=array_unique(explode(",",$color_id));
											foreach($color_id as $value)
											{
												if($color_name=='') $color_name=$color_library[$value]; else $color_name.=",".$color_library[$value];
											}
											
											if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
											
											?>
											<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
												<td width="40"><? echo $display_font_color.$i.$font_end; ?>&nbsp;</td>
												<td width="60">&nbsp;&nbsp;<? echo $display_font_color.$row[csf('job_no_prefix_num')].$font_end; ?></td>
												<td width="50" align="center"><? echo $display_font_color.$row[csf('year')].$font_end; ?>&nbsp;</td>
												<td width="110"><p><? echo $display_font_color.$row[csf('po_number')].$font_end; ?>&nbsp;</p></td>
												<td width="120"><p><? echo $knit_party; ?></p></td>
												<td width="70"><p>&nbsp;&nbsp;<? echo $prog_no; ?></p></td>
												<td width="80" align="center">&nbsp;<? echo change_date_format($start_date); ?></td>
												<td width="80" align="center">&nbsp;<? echo change_date_format($end_date); ?></td>
												<td width="180"><p><? echo $fabric_desc; ?></p></td>
												<td width="200"><p><? echo $yarn_desc; ?>&nbsp;</p></td>
												<td width="80"><p><? echo $color_name; ?>&nbsp;</p></td>
												<td width="70"><p><? echo $stitch_length; ?>&nbsp;</p></td>
												<td width="60"><p><? echo $machine_dia."X".$machine_gg; ?>&nbsp;</p></td>
												<td width="60"><p><? echo $fabric_dia; ?>&nbsp;</p></td>
												<td width="70"><p><? echo $gsm_weight; ?>&nbsp;</p></td>
												<td align="right" width="100"><? echo number_format($program_qnty,2,'.',''); ?></td>
												<td align="right" width="100"><? echo number_format($prod_qnty,2,'.',''); ?></td>
												<td align="right"><? echo number_format($balance_qnty,2,'.',''); ?></td>
											</tr>
											<?
											
											$total_req_qnty+=$program_qnty;
											$total_prod_qnty+=$prod_qnty;
											$total_balance+=$balance_qnty;
											
											$buyer_req_qnty+=$program_qnty;
											$buyer_prod_qnty+=$prod_qnty;
											$buyer_balance+=$balance_qnty;
											
											$order_req_qnty+=$program_qnty;
											$order_prod_qnty+=$prod_qnty;
											$order_balance+=$balance_qnty;
				
											$i++;
											$z++;
										}
									}
								}
							}
							
							if($print_unplanned==1)
							{
								$bookingData=array_filter(explode("__",substr($bookingDataArr[$row[csf('po_id')]],0,-2)));
								if(count($bookingData)>0)
								{
									foreach($bookingData as $woRow)
									{
										$woRow=explode("**",$woRow);
										$booking_no=$woRow[0];
										$pre_cost_id=$woRow[1];
										$dia_width=$woRow[2];
										$req_qnty=$woRow[3];
										$program_qnty=$plannedArray[$booking_no][$row[csf('po_id')]][$pre_cost_id][$dia_width];
										
										if($program_qnty=="")
										{
											if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
											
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
											
											$knit_party="Unplanned";
											$fabric_desc=$costing_per_id_library[$pre_cost_id]['desc'];
											$gsm_weight=$costing_per_id_library[$pre_cost_id]['gsm'];
											$prog_no="&nbsp;";
											$prod_qnty=0;
											$balance_qnty=$req_qnty;
											
											?>
											<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
												<td width="40"><? echo $display_font_color.$i.$font_end; ?>&nbsp;</td>
												<td width="60">&nbsp;&nbsp;<? echo $display_font_color.$row[csf('job_no_prefix_num')].$font_end; ?></td>
												<td width="50" align="center"><? echo $display_font_color.$row[csf('year')].$font_end; ?>&nbsp;</td>
												<td width="110"><p><? echo $display_font_color.$row[csf('po_number')].$font_end; ?>&nbsp;</p></td>
												<td width="120"><p><? echo $knit_party; ?></p></td>
												<td width="70">&nbsp;</td>
												<td width="80" align="center">&nbsp;</td>
												<td width="80" align="center">&nbsp;</td>
												<td width="180"><p><? echo $fabric_desc; ?></p></td>
												<td width="200">&nbsp;</td>
												<td width="80">&nbsp;</td>
												<td width="70">&nbsp;</td>
												<td width="60">&nbsp;</td>
												<td width="60"><p><? echo $dia_width; ?>&nbsp;</p></td>
												<td width="70"><p><? echo $gsm_weight; ?>&nbsp;</p></td>
												<td align="right" width="100"><? echo number_format($req_qnty,2,'.',''); ?></td>
												<td align="right" width="100"><? echo number_format($prod_qnty,2,'.',''); ?></td>
												<td align="right"><? echo number_format($balance_qnty,2,'.',''); ?></td>
											</tr>
											<?
											
											$total_req_qnty+=$req_qnty;
											$total_prod_qnty+=$prod_qnty;
											$total_balance+=$balance_qnty;
											
											$buyer_req_qnty+=$req_qnty;
											$buyer_prod_qnty+=$prod_qnty;
											$buyer_balance+=$balance_qnty;
											
											$order_req_qnty+=$req_qnty;
											$order_prod_qnty+=$prod_qnty;
											$order_balance+=$balance_qnty;
			
											$i++;
											$z++;
										}
									}
								}
							}
						}
						
						if($z>1)
						{
						?>
							<tr bgcolor="#CCCCCC">
								<td colspan="15" align="right"><b>Order Total</b></td>
								<td align="right"><b><? echo number_format($order_req_qnty,2,'.',''); ?></b></td>
								<td align="right"><b><? echo number_format($order_prod_qnty,2,'.',''); ?></b></td>
								<td align="right"><b><? echo number_format($order_balance,2,'.',''); ?></b></td>
							</tr>
							<tr bgcolor="#CCCCCC" id="tr_<? echo $i; ?>">
								<td colspan="15" align="right"><b>Buyer Total</b></td>
								<td align="right"><b><? echo number_format($buyer_req_qnty,2,'.',''); ?></b></td>
								<td align="right"><b><? echo number_format($buyer_prod_qnty,2,'.',''); ?></b></td>
								<td align="right"><b><? echo number_format($buyer_balance,2,'.',''); ?></b></td>
							</tr>
						<?
						}
					?>
					<tfoot>
						<th colspan="15" align="right">Grand Total</th>
						<th align="right"><? echo number_format($total_req_qnty,2,'.',''); ?></th>
						<th align="right"><? echo number_format($total_prod_qnty,2,'.',''); ?></th>
						<th align="right"><? echo number_format($total_balance,2,'.',''); ?></th>
					</tfoot>
				</table>
			</div>
		</fieldset>
<?
	}
	else
	{
		$planDateArr=array();
		if($db_type==0)
		{
			$planData=sql_select("select b.po_id, min(case when a.start_date!='0000-00-00' then a.start_date end) as plan_start_date, max(a.end_date) as plan_end_date from ppl_planning_info_entry_dtls a, ppl_planning_entry_plan_dtls b where a.id=b.dtls_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.po_id");
		}
		else
		{
			$planData=sql_select("select b.po_id, min(case when a.start_date is not null then a.start_date end) as plan_start_date, max(a.end_date) as plan_end_date from ppl_planning_info_entry_dtls a, ppl_planning_entry_plan_dtls b where a.id=b.dtls_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.po_id");	
		}
		foreach($planData as $planRow)
		{
			$planDateArr[$planRow[csf('po_id')]]['start']=$planRow[csf('plan_start_date')];
			$planDateArr[$planRow[csf('po_id')]]['end']=$planRow[csf('plan_end_date')];
		}
		
		$trans_qnty_arr=array(); $grey_prod_qnty_arr=array(); $actualDateArr=array();
		$dataArrayTrans=sql_select("select po_breakdown_id, 
								sum(CASE WHEN entry_form ='2' THEN quantity ELSE 0 END) AS grey_receive,
								sum(CASE WHEN entry_form ='13' and trans_type=5 THEN quantity ELSE 0 END) AS transfer_in_qnty_knit,
								sum(CASE WHEN entry_form ='13' and trans_type=6 THEN quantity ELSE 0 END) AS transfer_out_qnty_knit
								from order_wise_pro_details where status_active=1 and is_deleted=0 and entry_form in(2,13) group by po_breakdown_id");
		foreach($dataArrayTrans as $row)
		{
			$trans_qnty_arr[$row[csf('po_breakdown_id')]]=$row[csf('transfer_in_qnty_knit')]-$row[csf('transfer_out_qnty_knit')];
			$grey_prod_qnty_arr[$row[csf('po_breakdown_id')]]=$row[csf('grey_receive')];
		}
		
		$sql_grey_prod="select min(a.receive_date) as prod_start_date, max(a.receive_date) as prod_end_date, c.po_breakdown_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.entry_form in(2,22) and c.entry_form in(2,22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by c.po_breakdown_id";
		$dataArrayGreyProd=sql_select($sql_grey_prod);
		foreach($dataArrayGreyProd as $greyRow)
		{
			$actualDateArr[$greyRow[csf('po_breakdown_id')]]['prod']['start']=date("Y-m-d",strtotime($greyRow[csf('prod_start_date')]));
			$actualDateArr[$greyRow[csf('po_breakdown_id')]]['prod']['end']=date("Y-m-d",strtotime($greyRow[csf('prod_end_date')]));
		}
		
		$sql_grey_purchase="select c.po_breakdown_id, sum(c.quantity) as grey_purchase_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.receive_basis<>9 and a.entry_form=22 and c.entry_form=22 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by c.po_breakdown_id";
		$dataArrayGreyPurchase=sql_select($sql_grey_purchase);
		foreach($dataArrayGreyPurchase as $greyRow)
		{
			$greyPurchaseQntyArray[$greyRow[csf('po_breakdown_id')]]=$greyRow[csf('grey_purchase_qnty')];
		}

		$transData=sql_select("select c.po_breakdown_id, min(a.transfer_date) as actual_trans_start_date, max(a.transfer_date) as actual_trans_end_date from inv_item_transfer_mst a, inv_item_transfer_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.item_category=13 and a.transfer_criteria=4 and c.trans_type=5 and c.entry_form=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.po_breakdown_id");
		foreach($transData as $transRow)
		{
			$actualDateArr[$transRow[csf('po_breakdown_id')]]['trans']['start']=date("Y-m-d",strtotime($transRow[csf('actual_trans_start_date')]));
			$actualDateArr[$transRow[csf('po_breakdown_id')]]['trans']['end']=date("Y-m-d",strtotime($transRow[csf('actual_trans_end_date')]));
		}
		
		$booking_qnty_arr=return_library_array( "select b.po_break_down_id, sum(b.grey_fab_qnty) as qnty from wo_booking_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and a.item_category in(2,13) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_break_down_id", "po_break_down_id", "qnty"  );
		
		$yarn_iss_arr=array();
		$yarn_iss_data=sql_select("select b.po_breakdown_id, a.transaction_date, sum(b.quantity) as iss_qnty from inv_transaction a, order_wise_pro_details b where a.id=b.trans_id and a.item_category=1 and a.transaction_type=2 and b.entry_form=3 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id, a.transaction_date");
		foreach($yarn_iss_data as $row)
		{
			$trans_date=date("Y-m-d",strtotime($row[csf('transaction_date')]));
			$yarn_iss_arr[$row[csf('po_breakdown_id')]][$trans_date]=$row[csf('iss_qnty')];
		}
		//print_r($yarn_iss_arr[4056]);
		
		$prod_arr=array();
		$prodData=sql_select("select c.po_breakdown_id, a.receive_date, sum(c.quantity) as prod_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.entry_form in(2,22) and c.entry_form in(2,22) and a.receive_basis<>9 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by c.po_breakdown_id, a.receive_date");
		foreach($prodData as $row)
		{
			$trans_date=date("Y-m-d",strtotime($row[csf('receive_date')]));
			$prod_arr[$row[csf('po_breakdown_id')]][$trans_date]=$row[csf('prod_qnty')];
		}
		
		$prod_trans_arr=array();
		$transData=sql_select("select c.po_breakdown_id, a.transfer_date, sum(case when c.trans_type=5 then c.quantity else 0 end) as in_qnty, sum(case when c.trans_type=6 then c.quantity else 0 end) as out_qnty from inv_item_transfer_mst a, inv_item_transfer_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.item_category=13 and a.transfer_criteria=4 and c.entry_form=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.po_breakdown_id, a.transfer_date");
		foreach($transData as $row)
		{
			$trans_date=date("Y-m-d",strtotime($row[csf('transfer_date')]));
			$prod_trans_arr[$row[csf('po_breakdown_id')]][$trans_date]=$row[csf('in_qnty')]-$row[csf('out_qnty')];
		}
		
		$start_date=str_replace("'","",trim($txt_date_from));
		$end_date=str_replace("'","",trim($txt_date_to));
		
		$today=date("Y-m-d");
		
		if($start_date!="" && $end_date!="")
		{
			$booking_qnty_arr=return_library_array("select b.po_break_down_id as po_id, sum(b.grey_fab_qnty) as qnty from wo_booking_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and a.item_category in(2,13) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_break_down_id",'po_id','qnty');
			$tna_search=1;
			$sql="select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, b.id as po_id, b.po_number, b.pub_shipment_date, t.task_start_date, t.task_finish_date $year_field from wo_po_details_master a, wo_po_break_down b, tna_process_mst t where a.job_no=b.job_no_mst and b.id=t.po_number_id and a.company_name=$company_name and a.job_no_prefix_num like '$job_no' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and t.is_deleted=0 and t.status_active=1 and t.task_number=60 and t.task_start_date between '$start_date' and '$end_date' $buyer_id_cond $po_cond $year_cond group by b.id, b.po_number, b.pub_shipment_date, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.insert_date, t.task_start_date, t.task_finish_date order by a.buyer_name, a.job_no";
		}
		else
		{
			$tna_array=array();
			$tna_sql=sql_select("select po_number_id, task_start_date, task_finish_date from tna_process_mst where task_number=60 and is_deleted=0 and status_active=1");
			foreach($tna_sql as $row)
			{
				$tna_array[$row[csf('po_number_id')]]['start_d']=$row[csf('task_start_date')];
				$tna_array[$row[csf('po_number_id')]]['finish_d']=$row[csf('task_finish_date')];
			}
			$tna_search=0;
			$sql="select a.job_no_prefix_num, a.job_no, a.company_name, a.buyer_name, b.id as po_id, b.po_number, b.pub_shipment_date, sum(d.grey_fab_qnty) as qnty $year_field from wo_po_details_master a, wo_po_break_down b, wo_booking_mst c, wo_booking_dtls d where a.job_no=b.job_no_mst and b.id=d.po_break_down_id and a.job_no=c.job_no and c.booking_no=d.booking_no and a.company_name=$company_name and c.item_category in(2,13) and a.job_no_prefix_num like '$job_no' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and d.status_active=1 and d.is_deleted=0 and d.grey_fab_qnty>0 $buyer_id_cond $po_cond $year_cond group by b.id, b.po_number, b.pub_shipment_date, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.insert_date order by a.buyer_name, a.job_no";
		}
		//echo $sql;//die;
		ob_start();
		?>
		<div style="width:100%; margin-top:5px;" align="center">
			<fieldset style="width:1450px;">
            	<table width="1330" cellpadding="0" cellspacing="0"> 
                    <tr class="form_caption">
                        <td colspan="18" align="center"><strong><? echo $report_title; ?></strong></td> 
                    </tr>
                </table>
				<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1430" class="rpt_table" align="left">
					<thead>
                    	<tr>
                            <th width="40" rowspan="2">SL</th>
                            <th width="55" rowspan="2">Job No</th>
                            <th width="40" rowspan="2">Year</th>
                            <th width="100" rowspan="2">Order No</th>
                            <th width="70" rowspan="2">Shipment Date</th>
                            <th width="180" colspan="2">TNA</th>
                            <th width="180" colspan="2">Plan</th>
                            <th width="180" colspan="2">Actual</th>
                            <th width="90" rowspan="2">Required Qty<br/><font style="font-size:9px; font-weight:100">(As Per Booking)</font></th>
                            <th width="80" rowspan="2">Grey Production</th>
                            <th width="50" rowspan="2">Prod. %</th>
                            <th width="80" rowspan="2">Grey Receive/ Purchase</th>
                            <th width="80" rowspan="2">Net Transfer</th>
                            <th width="90" rowspan="2">Grey Available</th>
                            <th rowspan="2">Balance</th>
                        </tr>
                        <tr>
                        	<th width="80">Start Date</th>
                            <th width="100">End Date</th>
                            <th width="80">Start Date</th>
                            <th width="100">End Date</th>
                            <th width="80">Start Date</th>
                            <th width="100">End Date</th>
                        </tr>
					</thead>
				</table>
				<div style="width:1450px; overflow-y:scroll; max-height:450px;" id="scroll_body" align="left">
					<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1430" class="rpt_table" id="tbl_list_search" align="left">
						<? 
							$i=1; $buyer_array=array(); $po_array=array();
							$nameArray=sql_select( $sql );
							foreach ($nameArray as $row)
							{
								$tna_start_date=''; $tna_end_date='';
								if($tna_search==0)
								{
									if($tna_array[$row[csf('po_id')]]['start_d']!="0000-00-00" && $tna_array[$row[csf('po_id')]]['start_d']!="")
									{
										$tna_start_date=change_date_format($tna_array[$row[csf('po_id')]]['start_d']);
									}
									
									if($tna_array[$row[csf('po_id')]]['finish_d']!="0000-00-00" && $tna_array[$row[csf('po_id')]]['finish_d']!="")
									{
										$tna_end_date=change_date_format($tna_array[$row[csf('po_id')]]['finish_d']);
									}
									$req_qnty=$row[csf('qnty')];
								}
								else
								{
									if($row[csf('task_start_date')]!="0000-00-00" && $row[csf('task_start_date')]!="")
									{
										$tna_start_date=change_date_format($row[csf('task_start_date')]);
									}
									
									if($row[csf('task_finish_date')]!="0000-00-00" && $row[csf('task_finish_date')]!="")
									{
										$tna_end_date=change_date_format($row[csf('task_finish_date')]);
									}
									
									$req_qnty=$booking_qnty_arr[$row[csf('po_id')]];
								}
								if($req_qnty>0)
								{
									if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
									
									if(!in_array($row[csf('buyer_name')], $buyer_array))
									{
										if($i!=1)
										{
										?>
											<tr bgcolor="#CCCCCC">
												<td colspan="11" align="right"><b>Buyer Total</b></td>
												<td align="right"><b><? echo number_format($buyer_req_qnty,2,'.',''); ?></b></td>
												<td align="right"><b><? echo number_format($buyer_prod_qnty,2,'.',''); ?></b></td>
                                                <td align="right">&nbsp;<b><? //echo number_format($tot_prod_percent,2,'.',''); ?></b></td>
												<td align="right"><b><? echo number_format($buyer_recv_qnty,2,'.',''); ?></b></td>
												<td align="right"><b><? echo number_format($buyer_net_trans_qnty,2,'.',''); ?></b></td>
												<td align="right"><b><? echo number_format($buyer_available_qnty,2,'.',''); ?></b></td>
												<td align="right"><b><? echo number_format($buyer_balance,2,'.',''); ?></b></td>
											</tr>
										<?
											$buyer_req_qnty = 0;
											$buyer_prod_qnty = 0;
											$buyer_recv_qnty = 0;
											$buyer_net_trans_qnty = 0;
											$buyer_available_qnty = 0;
											$buyer_balance = 0;
										}
									?>
										<tr bgcolor="#EFEFEF">
											<td colspan="18">
												<b>Buyer Name:- <?php echo $buyer_arr[$row[csf('buyer_name')]]; ?></b>
											</td>
										</tr>
									<?
										$buyer_array[]=$row[csf('buyer_name')];
									}
									
									$prod_qnty=$grey_prod_qnty_arr[$row[csf('po_id')]];
									$recv_qnty=$greyPurchaseQntyArray[$row[csf('po_id')]];
									$net_trans_qnty=$trans_qnty_arr[$row[csf('po_id')]];
									$available_qnty=$prod_qnty+$recv_qnty+$net_trans_qnty;
									$balance_qnty=$req_qnty-$available_qnty;
									$tot_prod_percent=$prod_qnty/$req_qnty*100;
									
									$plan_start_date=''; $plan_end_date='';
									if($planDateArr[$row[csf('po_id')]]['start']!="0000-00-00" && $planDateArr[$row[csf('po_id')]]['start']!="")
									{
										$plan_start_date=change_date_format($planDateArr[$row[csf('po_id')]]['start']);
									}
									
									if($planDateArr[$row[csf('po_id')]]['end']!="0000-00-00" && $planDateArr[$row[csf('po_id')]]['end']!="")
									{
										$plan_end_date=change_date_format($planDateArr[$row[csf('po_id')]]['end']);
									}
									
									$actual_start_date=''; $actual_end_date='';
									
									$prod_start_date=$actualDateArr[$row[csf('po_id')]]['prod']['start'];
									$prod_end_date=$actualDateArr[$row[csf('po_id')]]['prod']['end'];
									
									$trans_start_date=$actualDateArr[$row[csf('po_id')]]['trans']['start'];
									$trans_end_date=$actualDateArr[$row[csf('po_id')]]['trans']['end'];
									
									$actual_start_date=$prod_start_date;
									if($trans_start_date<$actual_start_date && $trans_start_date!="") $actual_start_date=$trans_start_date;
									
									if($prod_end_date>$trans_end_date) $actual_end_date=$prod_end_date; else $actual_end_date=$trans_end_date;
									
									if($actual_start_date!="") $actual_start_date=change_date_format($actual_start_date);
									if($actual_end_date!="") $actual_end_date=change_date_format($actual_end_date);

									$pub_shipment_date=change_date_format($row[csf('pub_shipment_date')]);
									
									$shipment_date=change_date_format($row[csf('pub_shipment_date')], "yyyy-mm-dd", "-");
									$yet_to_ship_days=datediff( d, $today, $shipment_date);
									
									$booking_qnty=$booking_qnty_arr[$row[csf('po_id')]];
									$dateDiff_trans=datediff( d, $tna_start_date, $tna_end_date);
									
									$tna_wise_iss_qnty=$yarn_iss_arr[$row[csf('po_id')]][$tna_start_date];
									
									$tna_wise_prod_qnty=$prod_arr[$row[csf('po_id')]][$tna_start_date];
									$tna_wise_prod_trans_qnty=$prod_trans_arr[$row[csf('po_id')]][$tna_start_date];
									$tna_wise_grey_availlable_qnty=$tna_wise_prod_qnty+$tna_wise_prod_trans_qnty;
									
									if($dateDiff_trans>0)
									{
										for($k=0;$k<$dateDiff_trans;$k++)
										{
											$newdate=add_date($tna_start_date,$k);
											$tna_wise_iss_qnty+=$yarn_iss_arr[$row[csf('po_id')]][$newdate];
											$tna_wise_grey_availlable_qnty+=$prod_arr[$row[csf('po_id')]][$newdate]+$prod_trans_arr[$row[csf('po_id')]][$newdate];
										}
									}
									$tna_wise_iss_perc=number_format(($tna_wise_iss_qnty/$booking_qnty)*100,2);
									$tna_wise_prod_perc=number_format(($tna_wise_grey_availlable_qnty/$booking_qnty)*100,2);
	
									$dateDiff_plan=datediff( d, $tna_start_date, $plan_end_date);
									$plan_wise_iss_qnty=$yarn_iss_arr[$row[csf('po_id')]][$tna_start_date];
									
									$plan_wise_prod_qnty=$prod_arr[$row[csf('po_id')]][$tna_start_date];
									$plan_wise_prod_trans_qnty=$prod_trans_arr[$row[csf('po_id')]][$tna_start_date];
									$plan_wise_grey_availlable_qnty=$plan_wise_prod_qnty+$plan_wise_prod_trans_qnty;
									
									if($dateDiff_plan>0)
									{
										for($k=0;$k<$dateDiff_plan;$k++)
										{
											$newdate=add_date($tna_start_date,$k);
											$plan_wise_iss_qnty+=$yarn_iss_arr[$row[csf('po_id')]][$newdate];
											$plan_wise_grey_availlable_qnty+=$prod_arr[$row[csf('po_id')]][$newdate]+$prod_trans_arr[$row[csf('po_id')]][$newdate];
										}
									}
									$plan_wise_iss_perc=number_format(($plan_wise_iss_qnty/$booking_qnty)*100,2);
									$plan_wise_prod_perc=number_format(($plan_wise_grey_availlable_qnty/$booking_qnty)*100,2);
	
									$dateDiff_actual=datediff( d, $tna_start_date, $actual_end_date);
									$actual_iss_qnty=$yarn_iss_arr[$row[csf('po_id')]][$trans_start_date];
									
									$actual_prod_qnty=$prod_arr[$row[csf('po_id')]][$tna_start_date];
									$actual_wise_prod_trans_qnty=$prod_trans_arr[$row[csf('po_id')]][$tna_start_date];
									$actual_grey_availlable_qnty=$actual_prod_qnty+$actual_wise_prod_trans_qnty;
									
									if($dateDiff_actual>0)
									{
										for($k=0;$k<$dateDiff_actual;$k++)
										{
											$newdate=add_date($tna_start_date,$k);
											$actual_iss_qnty+=$yarn_iss_arr[$row[csf('po_id')]][$newdate];
											$actual_grey_availlable_qnty+=$prod_arr[$row[csf('po_id')]][$newdate]+$prod_trans_arr[$row[csf('po_id')]][$newdate];
										}
									}
									$actual_iss_perc=number_format(($actual_iss_qnty/$booking_qnty)*100,2);
									$actual_prod_perc=number_format(($actual_grey_availlable_qnty/$booking_qnty)*100,2);
									
									$tdColor_tna_yarn=''; $tdColor_plan_yarn=''; $tdColor_actual_yarn='';
									$tdColor_tna_prod=''; $tdColor_plan_prod=''; $tdColor_actual_prod='';
									
									$tna_end_date_for_comp=change_date_format($tna_end_date, "yyyy-mm-dd", "-");
									$plan_end_date_for_comp=change_date_format($plan_end_date, "yyyy-mm-dd", "-");
									$actual_end_date_for_comp=change_date_format($actual_end_date, "yyyy-mm-dd", "-");
									
									if($today>$tna_end_date_for_comp) 
									{
										if($tna_wise_iss_qnty<$booking_qnty) $tdColor_tna_yarn='red';
										if($tna_wise_grey_availlable_qnty<$booking_qnty) $tdColor_tna_prod='red';
									}
									
									if($today>$plan_end_date_for_comp) 
									{
										if($plan_wise_iss_qnty<$booking_qnty) $tdColor_plan_yarn='red';
										if($plan_wise_grey_availlable_qnty<$booking_qnty) $tdColor_plan_prod='red';
									}
									
									if($actual_end_date_for_comp>$tna_end_date_for_comp) 
									{
										if($actual_iss_qnty<$booking_qnty) $tdColor_actual_yarn='red';
										if($actual_grey_availlable_qnty<$booking_qnty) $tdColor_actual_prod='red';
									}
									
									?>
									<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
										<td width="40"><? echo $i; ?></td>
										<td width="55">&nbsp;&nbsp;<? echo $row[csf('job_no_prefix_num')]; ?></td>
										<td width="40" align="center"><? echo $row[csf('year')]; ?>&nbsp;</td>
										<td width="100"><p><? echo $row[csf('po_number')]; ?></p></td>
                                        <td width="70" align="center"><p><a href="##" onClick="openmypage_greyAvailable('<? echo $row[csf('po_id')]; ?>','grey_yarn_info','<? echo $tna_start_date."_".$tna_end_date."_".$plan_start_date."_".$plan_end_date."_".$actual_start_date."_".$actual_end_date."_".$pub_shipment_date; ?>')"><? echo $pub_shipment_date; ?></a></p></td>
										<td width="80" align="center">&nbsp;<? echo $tna_start_date; ?></td>
										<td width="100" align="center">&nbsp;<? echo $tna_end_date; ?></td>
                                        <td width="80" align="center">&nbsp;<? echo $plan_start_date; ?></td>
										<td width="100" align="center">&nbsp;<? echo $plan_end_date; ?></td>
                                        <td width="80" align="center">&nbsp;<? echo $actual_start_date; ?></td>
										<td width="100" align="center">&nbsp;<? echo $actual_end_date; ?></td>
										<td align="right" width="90"><? echo number_format($req_qnty,2,'.',''); ?></td>
										<td align="right" width="80"><? echo number_format($prod_qnty,2,'.',''); ?></td>
                                        <td align="right" width="50"><? echo number_format($tot_prod_percent,2,'.',''); ?></td>
										<td align="right" width="80"><? echo number_format($recv_qnty,2,'.',''); ?></td>
										<td align="right" width="80"><? echo number_format($net_trans_qnty,2,'.',''); ?></td>
										<td align="right" width="90"><a href="##" onClick="openmypage_greyAvailable('<? echo $row[csf('po_id')]; ?>','grey_available','')"><? echo number_format($available_qnty,2,'.',''); ?></a></td>
										<td align="right"><? echo number_format($balance_qnty,2,'.',''); ?></td>
									</tr>
                                    <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_2<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_2<? echo $i; ?>"> 
										<td width="40">&nbsp;</td>
										<td width="55">&nbsp;&nbsp;</td>
										<td width="40" align="center">&nbsp;</td>
										<td width="100">&nbsp;</td>
                                        <td width="70" align="center" rowspan="2">Yet To Ship:<br><? echo $yet_to_ship_days." days"; ?></a>&nbsp;</td>
										<td width="80" align="center">Yarn Delivered:</td>
										<td width="100" align="right" bgcolor="<? echo $tdColor_tna_yarn; ?>"><? echo number_format($tna_wise_iss_qnty,2)." Kg/ ".$tna_wise_iss_perc."%"; ?></td>
                                        <td width="80" align="center">Yarn Delivered:</td>
										<td width="100" align="right" bgcolor="<? echo $tdColor_plan_yarn; ?>"><? echo number_format($plan_wise_iss_qnty,2)." Kg/ ".$plan_wise_iss_perc."%"; ?></td>
                                        <td width="80" align="center">Yarn Delivered:</td>
										<td width="100" align="right" bgcolor="<? echo $tdColor_actual_yarn; ?>"><? echo number_format($actual_iss_qnty,2)." Kg/ ".$actual_iss_perc."%"; ?></td>
										<td align="right" width="90">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
                                        <td align="right" width="50">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
										<td align="right" width="90">&nbsp;</td>
										<td align="right">&nbsp;</td>
									</tr>
                                    <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_3<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_3<? echo $i; ?>"> 
										<td width="40">&nbsp;</td>
										<td width="55">&nbsp;&nbsp;</td>
										<td width="40" align="center">&nbsp;</td>
										<td width="100">&nbsp;</td>
										<td width="80" align="center">Grey Production:</td>
										<td width="100" align="right" bgcolor="<? echo $tdColor_tna_prod; ?>"><? echo number_format($tna_wise_grey_availlable_qnty,2)." Kg/ ".$tna_wise_prod_perc."%"; ?></td>
                                        <td width="80" align="center">Grey Production:</td>
										<td width="100" align="right" bgcolor="<? echo $tdColor_plan_prod; ?>"><? echo number_format($plan_wise_grey_availlable_qnty,2)." Kg/ ".$plan_wise_prod_perc."%"; ?></td>
                                        <td width="80" align="center">Grey Production:</td>
										<td width="100" align="right" bgcolor="<? //echo $tdColor_actual_prod; ?>"><? echo number_format($actual_grey_availlable_qnty,2)." Kg/ ".$actual_prod_perc."%"; ?></td>
										<td align="right" width="90">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
                                        <td align="right" width="50">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
										<td align="right" width="80">&nbsp;</td>
										<td align="right" width="90">&nbsp;</td>
										<td align="right">&nbsp;</td>
									</tr>
									<?
									
									$total_req_qnty+=$req_qnty;
									$total_prod_qnty+=$prod_qnty;
									$total_recv_qnty+=$recv_qnty;
									$total_net_trans_qnty+=$net_trans_qnty;
									$total_available_qnty+=$available_qnty;
									$total_balance+=$balance_qnty;
									
									$buyer_req_qnty+=$req_qnty;
									$buyer_prod_qnty+=$prod_qnty;
									$buyer_recv_qnty+=$recv_qnty;
									$buyer_net_trans_qnty+=$net_trans_qnty;
									$buyer_available_qnty+=$available_qnty;
									$buyer_balance+=$balance_qnty;
		
									$i++;
								}
							}
							
							if($i>1)
							{
								$total_prod_percent_buyer=$buyer_req_qnty/$buyer_prod_qnty*100;
							?>
								<tr bgcolor="#CCCCCC" id="tr_<? echo $i; ?>">
									<td colspan="11" align="right"><b>Buyer Total</b></td>
									<td align="right"><b><? echo number_format($buyer_req_qnty,2,'.',''); ?></b></td>
                                    <td align="right"><b><? echo number_format($buyer_prod_qnty,2,'.',''); ?></b></td>
                                    <td align="right"><b>&nbsp;<? //echo number_format($total_prod_percent_buyer,2,'.',''); ?></b></td>
                                    <td align="right"><b><? echo number_format($buyer_recv_qnty,2,'.',''); ?></b></td>
                                    <td align="right"><b><? echo number_format($buyer_net_trans_qnty,2,'.',''); ?></b></td>
                                    <td align="right"><b><? echo number_format($buyer_available_qnty,2,'.',''); ?></b></td>
                                    <td align="right"><b><? echo number_format($buyer_balance,2,'.',''); ?></b></td>
								</tr>
							<?
							}
							$total_grand_prod_percent=$total_req_qnty/$total_prod_qnty*100;
						?>
						<tfoot>
							<th colspan="11" align="right">Grand Total</th>
							<th align="right"><? echo number_format($total_req_qnty,2,'.',''); ?></th>
							<th align="right"><? echo number_format($total_prod_qnty,2,'.',''); ?></th>
                            <th align="right">&nbsp;<? //echo number_format($total_grand_prod_percent,2,'.',''); ?></th>
                            <th align="right"><? echo number_format($total_recv_qnty,2,'.',''); ?></th>
                            <th align="right"><? echo number_format($total_net_trans_qnty,2,'.',''); ?></th>
                            <th align="right"><? echo number_format($total_available_qnty,2,'.',''); ?></th>
							<th align="right"><? echo number_format($total_balance,2,'.',''); ?></th>
						</tfoot>
					</table>
				</div>
			</fieldset>
		</div>
	<?	
	}
	
	foreach (glob("../../../ext_resource/tmp_report/$user_name*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$html=ob_get_contents();
	$name=time();
	$filename="../../../ext_resource/tmp_report/".$user_name."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');
	$is_created = fwrite($create_new_doc,$html);
	$filename="../../ext_resource/tmp_report/".$user_name."_".$name.".xls";
	echo "$total_data####$filename";
	exit();

}

if($action=="grey_yarn_info")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	$data=explode("_",$data);
	
	if($db_type==0)
	{
		$tna_start_date=change_date_format($data[0], "yyyy-mm-dd", "-");
		$tna_end_date=change_date_format($data[1], "yyyy-mm-dd", "-");
		$plan_start_date=change_date_format($data[2], "yyyy-mm-dd", "-");
		$plan_end_date=change_date_format($data[3], "yyyy-mm-dd", "-");
		$actual_start_date=change_date_format($data[4], "yyyy-mm-dd", "-");
		$actual_end_date=change_date_format($data[5], "yyyy-mm-dd", "-");
	}
	else
	{
		$tna_start_date=change_date_format($data[0],'','',1);
		$tna_end_date=change_date_format($data[1],'','',1);
		$plan_start_date=change_date_format($data[2],'','',1);
		$plan_end_date=change_date_format($data[3],'','',1);
		$actual_start_date=change_date_format($data[4],'','',1);
		$actual_end_date=change_date_format($data[5],'','',1);
	}
	
	$pub_shipment_date=change_date_format($data[6], "yyyy-mm-dd", "-");
	$today=date("Y-m-d");
	$yet_to_ship_days=datediff( d, $today, $pub_shipment_date);
	
	$booking_qnty=return_field_value("sum(b.grey_fab_qnty) as qnty","wo_booking_mst a, wo_booking_dtls b","a.booking_no=b.booking_no and a.item_category in(2,13) and b.po_break_down_id='$po_id' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0",'qnty');
	
	$yarn_iss_data=sql_select("select sum(case when a.transaction_date<='$tna_end_date' then b.quantity else 0 end) as tna_wise_iss_qnty, sum(case when a.transaction_date between '$tna_start_date' and '$plan_end_date' then b.quantity else 0 end) as plan_wise_iss_qnty, sum(case when a.transaction_date between '$tna_start_date' and '$actual_end_date' then b.quantity else 0 end) as actual_iss_qnty from inv_transaction a, order_wise_pro_details b where a.id=b.trans_id and a.item_category=1 and a.transaction_type=2 and b.po_breakdown_id='$po_id' and b.entry_form=3 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
	
	$tna_wise_iss_qnty=$yarn_iss_data[0][csf('tna_wise_iss_qnty')];
	$plan_wise_iss_qnty=$yarn_iss_data[0][csf('plan_wise_iss_qnty')];
	$actual_iss_qnty=$yarn_iss_data[0][csf('actual_iss_qnty')];
	
	$prodData=sql_select("select sum(case when a.receive_date<='$tna_end_date' then c.quantity else 0 end) as tna_wise_prod_qnty, sum(case when a.receive_date between '$tna_start_date' and '$plan_end_date' then c.quantity else 0 end) as plan_wise_prod_qnty, sum(case when a.receive_date between '$tna_start_date' and '$actual_end_date' then c.quantity else 0 end) as actual_prod_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id='$po_id' and a.entry_form in(2,22) and c.entry_form in(2,22) and a.receive_basis<>9 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0");
	
	$tna_wise_prod_qnty=$prodData[0][csf('tna_wise_prod_qnty')];
	$plan_wise_prod_qnty=$prodData[0][csf('plan_wise_prod_qnty')];
	$actual_prod_qnty=$prodData[0][csf('actual_prod_qnty')];
	
	$transData=sql_select("select sum(case when a.transfer_date<='$tna_end_date' and c.trans_type=5 then c.quantity else 0 end) as tna_wise_trans_in_qnty, sum(case when a.transfer_date between '$tna_start_date' and '$plan_end_date' and c.trans_type=5 then c.quantity else 0 end) as plan_wise_trans_in_qnty, sum(case when a.transfer_date between '$tna_start_date' and '$actual_end_date' and c.trans_type=5 then c.quantity else 0 end) as actual_trans_in_qnty, sum(case when a.transfer_date<='$tna_end_date' and c.trans_type=6 then c.quantity else 0 end) as tna_wise_trans_out_qnty, sum(case when a.transfer_date between '$tna_start_date' and '$plan_end_date' and c.trans_type=6 then c.quantity else 0 end) as plan_wise_trans_out_qnty, sum(case when a.transfer_date between '$tna_start_date' and '$actual_end_date' and c.trans_type=6 then c.quantity else 0 end) as actual_trans_out_qnty from inv_item_transfer_mst a, inv_item_transfer_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id='$po_id' and a.item_category=13 and a.transfer_criteria=4 and c.entry_form=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.po_breakdown_id");
	
	$tna_wise_grey_availlable_qnty=$tna_wise_prod_qnty+$transData[0][csf('tna_wise_trans_in_qnty')]-$transData[0][csf('tna_wise_trans_out_qnty')];
	$plan_wise_grey_availlable_qnty=$plan_wise_prod_qnty+$transData[0][csf('plan_wise_trans_in_qnty')]-$transData[0][csf('plan_wise_trans_out_qnty')];
	$actual_grey_availlable_qnty=$actual_prod_qnty+$transData[0][csf('actual_trans_in_qnty')]-$transData[0][csf('actual_trans_out_qnty')];
	
	$tna_wise_iss_perc=($tna_wise_iss_qnty/$booking_qnty)*100;
	$plan_wise_iss_perc=($plan_wise_iss_qnty/$booking_qnty)*100;
	$actual_iss_perc=($actual_iss_qnty/$booking_qnty)*100;
	
	$tna_wise_prod_perc=($tna_wise_grey_availlable_qnty/$booking_qnty)*100;
	$plan_wise_prod_perc=($plan_wise_grey_availlable_qnty/$booking_qnty)*100;
	$actual_prod_perc=($actual_grey_availlable_qnty/$booking_qnty)*100;
	
?>
	<fieldset style="width:730px; margin-left:5px">
        <table border="1" class="rpt_table" rules="all" width="720" cellpadding="0" cellspacing="0">
        	<thead>
                <tr>
                    <th width="100" rowspan="2">Yet To Ship</th>
                    <th width="200" colspan="2">TNA</th>
                    <th width="200" colspan="2">Plan</th>
                    <th width="200" colspan="2">Actual</th>
                </tr>
                <tr>
                    <th width="100">Yarn Delivered</th>
                    <th width="100">Grey Production</th>
                    <th width="100">Yarn Delivered</th>
                    <th width="100">Grey Production</th>
                    <th width="100">Yarn Delivered</th>
                    <th width="100">Grey Production</th>
                </tr>
            </thead>
            <tr bgcolor="#FFFFFF">
                <td align="center"><? echo $yet_to_ship_days." Days"; ?></td>
                <td align="right"><? echo number_format($tna_wise_iss_qnty,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($tna_wise_grey_availlable_qnty,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($plan_wise_iss_qnty,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($plan_wise_grey_availlable_qnty,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($actual_iss_qnty,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($actual_grey_availlable_qnty,2); ?>&nbsp;</td>
            </tr>
            <tr bgcolor="#E9F3FF">
                <td align="center">In %</td>
                <td align="right"><? echo number_format($tna_wise_iss_perc,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($tna_wise_prod_perc,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($plan_wise_iss_perc,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($plan_wise_prod_perc,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($actual_iss_perc,2); ?>&nbsp;</td>
                <td align="right"><? echo number_format($actual_prod_perc,2); ?>&nbsp;</td>
            </tr>
         </table>
	</fieldset>   
<?
exit();
}

if($action=="grey_available")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	$tna_start_date=''; $tna_end_date=''; $tna_start_date_print=''; $tna_end_date_print='';
	$tnaData=sql_select("select task_start_date, task_finish_date from tna_process_mst where task_number=60 and po_number_id='$po_id' and is_deleted=0 and status_active=1");
	if($tnaData[0][csf('task_start_date')]!="0000-00-00" && $tnaData[0][csf('task_start_date')]!="")
	{
		$tna_start_date=date("Y-m-d",strtotime($tnaData[0][csf('task_start_date')]));
		$tna_start_date_print=change_date_format($tnaData[0][csf('task_start_date')]);
	}
	
	if($tnaData[0][csf('task_finish_date')]!="0000-00-00" && $tnaData[0][csf('task_finish_date')]!="")
	{
		$tna_end_date=date("Y-m-d",strtotime($tnaData[0][csf('task_finish_date')]));
		$tna_end_date_print=change_date_format($tnaData[0][csf('task_finish_date')]);
	}
	$tna_days=datediff( d, $tna_start_date, $tna_end_date);
	
	$plan_start_date=''; $plan_end_date=''; $plan_start_date_print=''; $plan_end_date_print='';
	
	if($db_type==0)
	{
		$planData=sql_select("select min(case when a.start_date!='0000-00-00' then a.start_date end) as plan_start_date, max(a.end_date) as plan_end_date from ppl_planning_info_entry_dtls a, ppl_planning_entry_plan_dtls b where a.id=b.dtls_id and b.po_id='$po_id' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1");
	}
	else
	{
		$planData=sql_select("select min(case when a.start_date is not null then a.start_date end) as plan_start_date, max(a.end_date) as plan_end_date from ppl_planning_info_entry_dtls a, ppl_planning_entry_plan_dtls b where a.id=b.dtls_id and b.po_id='$po_id' and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1");
	}
	
	if($planData[0][csf('plan_start_date')]!="0000-00-00" && $planData[0][csf('plan_start_date')]!="")
	{
		$plan_start_date=date("Y-m-d",strtotime($planData[0][csf('plan_start_date')]));
		$plan_start_date_print=change_date_format($planData[0][csf('plan_start_date')]);
	}
	
	if($planData[0][csf('plan_end_date')]!="0000-00-00" && $planData[0][csf('plan_end_date')]!="")
	{
		$plan_end_date=date("Y-m-d",strtotime($planData[0][csf('plan_end_date')]));
		$plan_end_date_print=change_date_format($planData[0][csf('plan_end_date')]);
	}
	$plan_days=datediff(d,$plan_start_date, $plan_end_date);

	$actual_start_date=''; $actual_end_date=''; $actual_start_date_print=''; $actual_end_date_print='';
	$prodData=sql_select("select min(a.receive_date) as actual_start_date, max(a.receive_date) as actual_end_date from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id='$po_id' and a.entry_form in(2,22) and c.entry_form in(2,22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0");
	
	if($prodData[0][csf('actual_start_date')]!="0000-00-00" && $prodData[0][csf('actual_start_date')]!="")
	{
		$actual_start_date=date("Y-m-d",strtotime($prodData[0][csf('actual_start_date')]));
		$actual_start_date_print=change_date_format($prodData[0][csf('actual_start_date')]);
	}
	
	if($prodData[0][csf('actual_end_date')]!="0000-00-00" && $prodData[0][csf('actual_end_date')]!="")
	{
		$actual_end_date=date("Y-m-d",strtotime($prodData[0][csf('actual_end_date')]));
		$actual_end_date_print=change_date_format($prodData[0][csf('actual_end_date')]);
	}
	
	$actual_trans_start_date=''; $actual_trans_end_date='';
	$transData=sql_select("select min(a.transfer_date) as actual_trans_start_date, max(a.transfer_date) as actual_trans_end_date from inv_item_transfer_mst a, inv_item_transfer_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id='$po_id' and a.item_category=13 and a.transfer_criteria=4 and c.trans_type=5 and c.entry_form=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
	
	if($transData[0][csf('actual_trans_start_date')]!="0000-00-00" && $transData[0][csf('actual_trans_start_date')]!="")
	{
		$actual_trans_start_date=date("Y-m-d",strtotime($transData[0][csf('actual_trans_start_date')])); 
	}
	
	if($transData[0][csf('actual_trans_end_date')]!="0000-00-00" && $transData[0][csf('actual_trans_end_date')]!="")
	{
		$actual_trans_end_date=date("Y-m-d",strtotime($transData[0][csf('actual_trans_end_date')]));
	}

	if($actual_trans_start_date<$actual_start_date && $actual_trans_start_date!="") 
	{
		$actual_start_date=$actual_trans_start_date;
		$actual_start_date_print=change_date_format($transData[0][csf('actual_trans_start_date')]);
	}

	if($actual_trans_end_date>$actual_end_date) 
	{
		$actual_end_date=$actual_trans_end_date;
		$actual_end_date_print=change_date_format($transData[0][csf('actual_trans_end_date')]);
	}
	
	$actual_prod_days=datediff(d,$actual_start_date, $actual_end_date);
	
	$bg_color_plan=""; $bg_color_actual=""; $bg_color_plan_end=""; $bg_color_actual_end=""; $bg_color_deviation=""; $bg_color_actual_deviation="";
	
	if($plan_start_date>$tna_start_date)
	{
		$bg_color_plan="red";
	}
	
	if($actual_start_date>$tna_start_date)
	{
		$bg_color_actual="red";
	}
	
	if($plan_end_date>$tna_end_date)
	{
		$bg_color_plan_end="red";
	}
	
	if($actual_end_date>$tna_end_date)
	{
		$bg_color_actual_end="red";
	}
	
	/*$plan_deviation=$tna_days-$plan_days; 
	$actual_deviation=$tna_days-$actual_prod_days;*/
	if($plan_end_date!="" && $tna_end_date!="")
	{
		$plan_deviation=datediff(d,$plan_end_date, $tna_end_date);
		if($plan_deviation<=0) $plan_deviation=$plan_deviation-1;
		//$plan_deviation=$tna_end_date-$plan_end_date;
	}
	if($plan_end_date!="" && $actual_end_date!="")
	{
		$actual_deviation=datediff(d,$actual_end_date,$tna_end_date);
		if($actual_deviation<=0) $actual_deviation=$actual_deviation-1;
		//$actual_deviation=$plan_end_date-$actual_end_date;
	}
	
	
	if($plan_deviation<0)
	{
		$bg_color_deviation="red";
	}
	
	if($actual_deviation<0)
	{
		$bg_color_actual_deviation="red";
	}
	
?>
	<fieldset style="width:480px; margin-left:5px">
        <table border="1" class="rpt_table" rules="all" width="475" cellpadding="0" cellspacing="0">
            <thead>
                <th width="120">Particulars</th>
                <th width="100">Start Date</th>
                <th width="100">End Date</th>
                <th width="70">Days</th>
                <th>Deviation</th>
            </thead>
            <tr bgcolor="#E9F3FF">
                <td>As Per TNA</td>
                <td align="center"><? echo $tna_start_date_print; ?>&nbsp;</td>
                <td align="center"><? echo $tna_end_date_print; ?>&nbsp;</td>
                <td align="right" style="padding-right:5px">&nbsp;<? echo $tna_days; ?></td>
                <td align="right">&nbsp;</td>
            </tr>
            <tr bgcolor="#FFFFFF">
                <td>As Knitting Plan</td>
                <td align="center" bgcolor="<? echo $bg_color_plan; ?>"><? echo $plan_start_date_print; ?>&nbsp;</td>
                <td align="center" bgcolor="<? echo $bg_color_plan_end; ?>"><? echo $plan_end_date_print; ?>&nbsp;</td>
                <td align="right" style="padding-right:5px">&nbsp;<? if($plan_days>0) echo $plan_days; ?></td>
               <td align="right" bgcolor="<? echo $bg_color_deviation; ?>" style="padding-right:5px">&nbsp;<? if($plan_deviation!=0 && $plan_days>0) echo $plan_deviation; ?></td>
            </tr>
            <tr bgcolor="#E9F3FF">
                <td>As Per Actual Production</td>
                <td align="center" bgcolor="<? echo $bg_color_actual; ?>"><? echo $actual_start_date_print; ?>&nbsp;</td>
                <td align="center" bgcolor="<? echo $bg_color_actual_end; ?>"><? echo $actual_end_date_print; ?>&nbsp;</td>
                <td align="right" style="padding-right:5px">&nbsp;<? if($actual_prod_days>0) echo $actual_prod_days; ?></td>
                <td align="right" bgcolor="<? echo $bg_color_actual_deviation; ?>" style="padding-right:5px">&nbsp;<? if($actual_deviation!=0 && $actual_prod_days>0) echo $actual_deviation; ?></td>
            </tr>
         </table>
	</fieldset>   
<?
exit();
}
?>