<?

session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../../includes/common.php');

$_SESSION['page_permission']=$permission;
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
//--------------------------------------------------------------------------------------------------------------------
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
$yarn_count_library=return_library_array( "select id, yarn_count from lib_yarn_count", "id", "yarn_count"  );
$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  $buyer_cond order by buyer_name","id,buyer_name", 1, "- All Buyer -", $selected, "" );     	 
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
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+'<? echo $cbo_year_id; ?>'+'**'+'<? echo $cbo_month_id; ?>', 'create_job_no_search_list_view', 'search_div', 'knitting_program_wise_grey_fab_stock_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    </td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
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
								echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$companyID $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",$buyer_name,"",0 );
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
	echo $data[1];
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
		$program_no= str_replace("'","",$txt_program_no);
		//echo $program_no;
		$type = str_replace("'","",$cbo_type);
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
			$buyer_id_cond=" and a.buyer_name in (".str_replace("'","",$cbo_buyer_name).")";
		}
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
		$date_cond=" and d.program_date between '$start_date' and '$end_date'";
		}
	
		$job_no=str_replace("'","",$txt_job_no);
		if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ($job_no) ";
		if ($program_no=="") $program_no_cond=""; else $program_no_cond=" and d.id in ($program_no) ";
	//if(trim($program_no)!="") $program_cond="%".trim($program_no); else $program_cond="%%";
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
	$yarn_lot_arr=array();
	$grey_qty_arr=array();
		if($db_type==0)
		{
			$yarn_lot_data=sql_select("select b.po_breakdown_id, a.prod_id,group_concat(distinct(a.yarn_lot)) as yarn_lot,sum(a.grey_receive_qnty) as grey_receive_qnty,a.yarn_count as yarn_count, group_concat(concat_ws('**',a.id,a.no_of_roll)) as no_of_roll from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.entry_form in(22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.prod_id, b.po_breakdown_id,a.yarn_count");
		}
		else if($db_type==2)
		{//LISTAGG(CAST( a.id || '*' || a.no_of_roll AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY a.id)  as responsible_dept,
		
		$yarn_lot_data=sql_select("select b.po_breakdown_id, a.prod_id,LISTAGG(CAST(a.yarn_lot AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY a.yarn_lot)  as yarn_lot,sum(a.grey_receive_qnty) as grey_receive_qnty,a.yarn_count as yarn_count, LISTAGG(CAST( a.id || '**' || a.no_of_roll AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY a.id) as no_of_roll from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.entry_form in(22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id,a.yarn_count,a.prod_id");
		}
		
		foreach($yarn_lot_data as $rows)
		{
			$yarn_lot=array_filter(explode(",",$rows[csf('yarn_lot')]));
			
			$yarn_lot_arr[$rows[csf('po_breakdown_id')]]['lot']=implode(",",array_unique($yarn_lot));
			$yarn_lot_arr[$rows[csf('po_breakdown_id')]]['ycount']=$rows[csf('yarn_count')]; 
			$yarn_lot_arr[$rows[csf('po_breakdown_id')]]['roll']=$rows[csf('no_of_roll')]; 
			$grey_qty_arr[$rows[csf('po_breakdown_id')]]['grey_receive_qnty']=$rows[csf('grey_receive_qnty')]; 
		}
		$knitDataArr=array();
		if($db_type==0)
		{
			$knitting_dataArray=sql_select("select a.booking_id, group_concat(distinct(a.id)) as knit_id, sum(b.grey_receive_qnty) as knitting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and  a.entry_form=2 and a.receive_basis=2 and a.status_active=1 and a.is_deleted=0");
		}
		else
		{
			$knitting_dataArray=sql_select("select a.booking_id, LISTAGG(a.id, ',') WITHIN GROUP (ORDER BY a.id) as knit_id, sum(b.grey_receive_qnty) as knitting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and item_category=13 and a.entry_form=2 and a.receive_basis=2 and b.status_active=1 and b.is_deleted=0 group by a.booking_id");	
		}
		foreach($knitting_dataArray as $row)
		{
			$knitDataArr[$row[csf('booking_id')]]['qnty']=$row[csf('knitting_qnty')];
			$knitDataArr[$row[csf('booking_id')]]['knit_id']=$row[csf('knit_id')];
		}
		$recv_array=array();
		$sql_recv=sql_select("select a.booking_id,sum(b.grey_receive_qnty) as knitting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and item_category=13 and a.entry_form=22 and a.receive_basis=9 and b.status_active=1 and b.is_deleted=0 group by a.booking_id");
		foreach($sql_recv as $row)
		{
			$recv_array[$row[csf('booking_id')]]=$row[csf('knitting_qnty')];
		}
		$knitting_recv_qnty_array=array(); $prod_id_arr=array();
		$sql_prod=sql_select("select a.id, a.booking_id, sum(b.grey_receive_qnty) as knitting_qnty, max(trans_id) as trans_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and item_category=13 and a.entry_form=2 and a.receive_basis=2 and b.status_active=1 and b.is_deleted=0 group by a.id, a.booking_id");
		foreach($sql_prod as $row)
		{
			if($row[csf('trans_id')]>0)
			{
				$knitting_recv_qnty_array[$row[csf('booking_id')]]+=$row[csf('knitting_qnty')];
			}
			else
			{ 
				$prod_id_arr[$row[csf('booking_id')]].=$row[csf('id')].",";
			}
		}
		//echo $prod_id_arr[2694];die;
		$knit_issue_arr=array();
		$sql_data=sql_select( "select b.program_no,b.remarks, sum(b.issue_qnty) as knitting_issue_qnty from  inv_issue_master a,inv_grey_fabric_issue_dtls b where a.id=b.mst_id and a.item_category=13 and a.entry_form=16 and a.issue_basis=3 and b.status_active=1 and b.is_deleted=0 group by b.program_no,b.remarks ");
	foreach($sql_data as $row)
		{
			$knit_issue_arr[$row[csf('program_no')]]['qnty']=$row[csf('knitting_issue_qnty')];
			$knit_issue_arr[$row[csf('program_no')]]['knit_id']=$row[csf('knit_id')];
			$knit_issue_arr[$row[csf('program_no')]]['remarks']=$row[csf('remarks')];
		}
		$booking_arr=array();
		$sql_book=sql_select("select  a.booking_no,sum(a.grey_fab_qnty) as grey_fab_qnty from wo_booking_dtls a,wo_booking_mst b where a.booking_no=b.booking_no and b.is_short=2 and b.booking_type=1 and  a.status_active=1 and a.is_deleted=0 group by a.booking_no");
		foreach($sql_book as $row_b)
		{
			//$yarn_lot=explode(",",$rows[csf('yarn_lot')]);
			$booking_arr[$row_b[csf('booking_no')]]['grey_fab_qnty']=$row_b[csf('grey_fab_qnty')];
		}
		$data_array=sql_select("select b.from_program,b.to_program, sum(b.transfer_qnty) as transfer_qnty,a.from_order_id,a.to_order_id from inv_item_transfer_dtls b,inv_item_transfer_mst a,order_wise_pro_details c where a.id=b.mst_id  and c.dtls_id=b.id and c.trans_type=6 and a.status_active=1 and a.is_deleted=0 and a.item_category=13 and a.transfer_criteria=4 and  b.from_program>0 and b.to_program>0 group by b.from_program,b.to_program,a.from_order_id,a.to_order_id");
		//$sql="select id, transfer_prefix_number, $year_field transfer_system_id, challan_no, company_id, transfer_date, transfer_criteria, item_category from inv_item_transfer_mst where item_category=13 and company_id=$company_id and $search_field like '$search_string' and transfer_criteria=4 and status_active=1 and is_deleted=0";
		$transfer_qty_arr=array();
		foreach($data_array as $row_b)
		{
			//$yarn_lot=explode(",",$rows[csf('yarn_lot')]);
			$transfer_qty_arr[$row_b[csf('from_program')]][$row_b[csf('from_order_id')]]['from_qnty']=$row_b[csf('transfer_qnty')];
			$transfer_qty_arr[$row_b[csf('to_program')]][$row_b[csf('to_order_id')]]['to_qnty']=$row_b[csf('transfer_qnty')];
		} //var_dump($transfer_qty_arr);die;
		
	ob_start();
?>
<fieldset style="width:2050px;">
 	<table width="2050" cellspacing="0" cellpadding="0" border="0" rules="all" >
            <tr class="form_caption">
                <td colspan="20" align="center" style="border:none;font-size:16px; font-weight:bold"> <? echo $report_title; ?></td>
            </tr>
            <tr class="form_caption">
                <td colspan="20" align="center"><? echo $company_library[$company_name]; ?></td>
            </tr>
        </table>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="2050" class="rpt_table" >
        <thead>
            <th width="40">SL</th>
            <th width="80">Prog. Date</th>
            <th width="100">Buyer</th>
            <th width="70">Job No</th>
            <th width="110">Order No</th>
            <th width="80">MC/F.Dia</th>
            <th width="70">YCount</th>
            <th width="70">Lot</th>
            <th width="150">Fab. Description</th>
            <th width="100">Fab. Color</th>
            <th width="60">FGSM</th>
            <th width="70">SL</th>
            <th width="100">Fab.Booking No</th>
            <th width="80">Book Qty/KG</th>
            <th width="70">Prog. No</th>
            <th width="80">Prog Qty/kg</th>
            <th width="60">Roll</th>
            <th width="80">Receive Qty(kg)</th>
            <th width="80">Trans In Qty(kg)</th>
            <th width="80">Total Qty(kg)</th>
            
            <th width="80">Delivery Qty(kg)</th>
            <th width="80">Trans Out Qty(kg)</th>
            <th width="80">Total Qty(kg)</th>
            <th width="80">Stock Qty(kg)</th>
            <th width="">Remarks</th>
        </thead>
    </table>
    <div style="width:2070px; overflow-y:scroll; max-height:450px;" id="scroll_body">
	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="2050" class="rpt_table" id="tbl_list_search">
		 <?
         $sql="select a.job_no_prefix_num, d.id as prog_no, d.program_date, a.job_no, a.company_name, a.buyer_name, b.id as po_id, d.machine_dia, b.po_number, c.gsm_weight, sum(c.program_qnty) as program_qnty, d.stitch_length, d.color_id, e.booking_no, e.fabric_desc from ppl_planning_entry_plan_dtls c, ppl_planning_info_entry_dtls d, ppl_planning_info_entry_mst e,wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and e.id=d.mst_id and c.dtls_id=d.id and c.po_id=b.id and a.company_name=$company_name $buyer_id_cond $po_cond $job_no_cond $program_no_cond $date_cond group by d.id, b.id, d.machine_dia, d.program_date, e.booking_no, e.fabric_desc, d.color_id, c.gsm_weight, d.stitch_length, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, b.po_number, a.insert_date order by a.buyer_name, a.job_no, b.id";
       //echo $sql;
        $nameArray=sql_select( $sql );
        $i=1;  $roll_arr=array();
         foreach($nameArray as $row)
         {
         if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
		 $po_no=$row[csf('po_id')];
         $booking_qty=$booking_arr[$row[csf('booking_no')]]['grey_fab_qnty'];
		//$grey_recv_qty=$grey_qty_arr[$po_no]['grey_receive_qnty'];
		//$roll_no=$yarn_lot_arr[$po_no]['roll'];
		 $roll_no='';
		 $roll_data=explode(",",$yarn_lot_arr[$po_no]['roll']);
		 foreach($roll_data as $val)
		 {
			 $val=explode("**",$val);
			 if(!in_array($val[0],$roll_arr))
			 {
				 $roll_no+=$val[1];
				 $roll_arr[]=$val[0];
			 }
		 }
			
       // echo $roll_no;
		$color_id=$row[csf('color_id')];
		$color=array_filter(explode(',',$color_id));
        $ylot=$yarn_lot_arr[$po_no]['lot'];
      	$y_count=$yarn_lot_arr[$po_no]['ycount'];
        $y_count_id=array_unique(explode(',',$y_count));
		//print_r($y_count_id);
        $yarn_count_value='';
        foreach($y_count_id as $val)
        {
            if($val>0)
            {
                if($yarn_count_value=='') $yarn_count_value=$yarn_count_library[$val]; else $yarn_count_value.=", ".$yarn_count_library[$val];
            } //print_r( $yarn_count_value);
        }
		 $color_id_value='';
        foreach($color as $cval)
        {
            if($cval>0)
            {
                if($color_id_value=='') $color_id_value=$color_library[$cval]; else $color_id_value.=", ".$color_library[$cval];
            }
        }
		$knit_issue_qty=$knit_issue_arr[$row[csf('prog_no')]]['qnty'];
		//echo $row[csf('prog_no')];
		$remark=$knit_issue_arr[$row[csf('prog_no')]]['remarks'];
		$tot_knit_grey_recv=$knit_recv_arr[$row[csf('prog_no')]]['qnty']+$knit_recv_arr[$row[csf('prog_no')]]['qnty'];
		$knitting_recv_qnty=$knitting_recv_qnty_array[$row[csf('prog_no')]];
		$knit_id=array_unique(explode(",",substr($prod_id_arr[$row[csf('prog_no')]],0,-1)));
		foreach($knit_id as $val)
		{
			$knitting_recv_qnty+=$recv_array[$val];
		}
		$trans_qty_out=$transfer_qty_arr[$row[csf('prog_no')]][$po_no]['from_qnty'];
		$trans_qty_in=$transfer_qty_arr[$row[csf('prog_no')]][$po_no]['to_qnty'];
		$totalRecv=$knitting_recv_qnty+$trans_qty_in;
		$totalIssue=$knit_issue_qty+$trans_qty_out;
		//echo $po_no.'hhh';
         ?>
         <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
            <td width="40"><? echo $i; ?></td>
            <td width="80"><p><? echo change_date_format($row[csf('program_date')]); ?></p></td>
            <td width="100"><p><? echo $buyer_library[$row[csf('buyer_name')]]; ?></p></td>
            <td width="70"><p><? echo $row[csf('job_no_prefix_num')]; ?></p></td>
            <td width="110"><p><? echo $row[csf('po_number')]; ?></p></td>
            <td width="80"><p><? echo $row[csf('machine_dia')]; ?></p></td>
            <td width="70"><p><? echo $yarn_count_value; ?></p></td>
            <td width="70" align="center"><p><? echo $ylot; ?></p></td>
            <td width="150" align="center"><p><? echo $row[csf('fabric_desc')]; ?></p></td>
            <td width="100"><p><? echo $color_id_value; ?></p></td>
            <td width="60" align="center"><p><? echo $row[csf('gsm_weight')]; ?></p></td>
            <td width="70" align="center"><p><? echo $row[csf('stitch_length')];  ?></p></td>
            <td width="100"><p><? echo $row[csf('booking_no')]; ?></p></td>
            <td width="80" align="right"><p><? echo number_format($booking_qty,2); ?></p></td>
            <td width="70" align="center"><p><? echo $row[csf('prog_no')]; ?></p></td>
            <td width="80" align="right"><p><? echo number_format($row[csf('program_qnty')],2); ?></p></td>
            <td align="center" width="60"><p><? echo $roll_no; ?></p></td>
            <td align="right" width="80"><p><a href='#report_details' onClick="openmypage_receive('<? echo $row[csf('po_id')]; ?>','<? echo $row[csf('prog_no')]; ?>','<? echo $row[csf('booking_no')];?>','receive_grey_popup');"><? echo number_format($knitting_recv_qnty,2,'.',''); ?> </a> </p></td>
             <td width="80" align="right"><p><? echo number_format($trans_qty_in,2); ?></p></td>
              <td width="80" align="right"><p><?  echo number_format($knitting_recv_qnty+$trans_qty_in,2); ?></p></td>
            <td align="right" width="80"><a href='#report_details' onClick="openmypage_issue('<? echo $row[csf('po_id')]; ?>','<? echo $row[csf('prog_no')]; ?>','<? echo  $row[csf('booking_no')];?>','issue_grey_popup');"><? echo number_format($knit_issue_qty,2,'.',''); ?> </a> </td>
             <td width="80" align="right"><p><? echo number_format($trans_qty_out,2); ?></p></td>
              <td width="80" align="right"><p><?  echo number_format($knit_issue_qty+$trans_qty_out,2); ?></p></td>
            <td align="right" width="80"><a href='#report_details' onClick="openmypage_issue('<? echo $row[csf('po_id')]; ?>','<? echo $row[csf('prog_no')]; ?>','<? echo  $row[csf('booking_no')];?>','stock_grey_popup');"><? $tot_balance=$totalRecv-$totalIssue; echo number_format($tot_balance,2,'.',''); ?></a></td>
            <td><? echo $remark; ?></td>
        </tr>
        <?
		$total_booking_qty+=$booking_qty;
		$total_program_qnty+=$row[csf('program_qnty')];
		$total_grey_qty+=$totalRecv;
		$total_knit_issue_qty+=$totalIssue;
		$total_stockbalance+=$tot_balance;
		
		$total_trans_qty_in+=$trans_qty_in;
		$total_Recv_qty+=$knitting_recv_qnty+$trans_qty_in;
		
		$total_trans_qty_out+=$trans_qty_out;
		$total_Issue_qty+=$knit_issue_qty+$trans_qty_out;
		
       $i++;  
	 }
?>
     </table>
     <table cellspacing="0" cellpadding="0" border="1" rules="all" width="2050" class="rpt_table">
         <tfoot>
            <th width="40"></th>
            <th width="80"></th>
            <th width="100"></th>
            <th width="70"></th>
            <th width="110"></th>
            <th width="80"></th>
            <th width="70"></th>
            <th width="70"></th>
            <th width="150"></th>
            <th width="100"></th>
            <th width="60"></th>
            <th width="70"></th>
            <th width="100"></th>
            <th width="80" id="total_booking_qty"><? echo number_format($total_booking_qty,2,'.',''); ?></th>
            <th width="70"><? //echo number_format($total_prod_qnty,2,'.',''); ?></th>
            <th width="80" id="total_program_qnty"><? echo number_format($total_program_qnty,2,'.',''); ?></th>
            <th width="60"></th>
            <th width="80" id="total_grey_qty"><? echo number_format($total_grey_qty,2,'.',''); ?></th>
            <th width="80" id="total_trans_qty_in"><? echo number_format($total_trans_qty_in,2,'.',''); ?></th>
            <th width="80" id="total_Recv_qty"><? echo number_format($total_Recv_qty,2,'.',''); ?></th>
            <th width="80" id="total_knit_issue_qty"><? echo number_format($total_knit_issue_qty,2,'.',''); ?></th>
            <th width="80" id="total_trans_qty_out"><? echo number_format($total_trans_qty_out,2,'.',''); ?></th>
            <th width="80" id="total_Issue_qty"><? echo number_format($total_Issue_qty,2,'.',''); ?></th>
            <th width="80" id="total_stockbalance"><? echo number_format($total_stockbalance,2,'.',''); ?></th>
            <th width=""></th>
        </tfoot>
     </table>
    </div>
</fieldset>
<?
	exit();
}

if($action=="receive_grey_popup")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $po_id;
	?>
    <script>
	function print_window()
	{
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
		d.close();
	}
	var tableFilters = 
	{
		col_10: "none",
		col_operation: {
		id: ["value_total_balance"],
		col: [5],
		operation: ["sum"],
		write_method: ["innerHTML"]
		}
	}	
</script>	
<fieldset style="width:640px; margin-left:3px">
        <input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/>
        <div id="report_container" style="width:100%">
			<table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="table_header">
                 <caption>
                    <b>Knit Grey Fabrics Received Info</b>
               </caption>
				<thead>
                    <th width="30">Sl</th>
                     <th width="80">Receive Date</th>
                     <th width="70">Prog. No</th>
                    <th width="100">Receive ID</th>
                     <th width="50">Receive Ch. No</th>
                     <th width="80">Receive Qty</th>
                     <th width="80">Trans. In Qty</th>
                    <th width="50">Roll</th>
                    <th >Rack No</th>
				</thead>
            </table>
            <div style="width:640px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body">
			<table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="table_body">
                <tbody>
                <?
					$i=1;
					
					$sql_data=("select b.from_program,b.to_program, b.transfer_qnty as transfer_qnty,a.from_order_id from inv_item_transfer_dtls b,inv_item_transfer_mst a,order_wise_pro_details c where a.id=b.mst_id  and c.dtls_id=b.id and c.trans_type=6 and a.status_active=1 and a.is_deleted=0 and a.item_category=13 and a.transfer_criteria=4 and  b.from_program='$prog_no' and b.to_program='$prog_no' and a.from_order_id in($po_id) and b.from_program>0 and b.to_program>0 ");
					//echo $sql_data;
					$data_array=sql_select($sql_data);
					$transfer_qty_arr=array();
					foreach($data_array as $row_b)
					{
						$transfer_qty_arr[$row_b[csf('from_program')]][$row_b[csf('from_order_id')]]['from_qnty']=$row_b[csf('transfer_qnty')];
						//$transfer_qty_arr[$row_b[csf('to_program')]][$row_b[csf('po_breakdown_id')]]['to_qnty']=$row_b[csf('transfer_qnty')];
					} //var_dump($transfer_qty_arr);die;
		
					$knitting_recv_qnty_array=array(); $prod_id_arr=array();
					$sql_prod=("select a.id, a.booking_id,b.no_of_roll as roll,b.rack,b.order_id,a.recv_number, a.receive_date,a.challan_no, sum(b.grey_receive_qnty) as knitting_qnty, max(trans_id) as trans_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.item_category=13 and a.entry_form=2 and  a.company_id='$companyID' and  a.booking_id='$prog_no'  and a.receive_basis=2 and b.status_active=1 and b.is_deleted=0 group by a.id, a.booking_id,b.rack,b.order_id,a.recv_number, a.receive_date,b.no_of_roll,a.challan_no");
					//echo $sql_prod;
					$data_prod=sql_select($sql_prod);
					$recv_id='';$i=1;
					foreach($data_prod as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						//echo $row[csf('id')];
						$trans_in=$transfer_qty_arr[$row[csf('booking_id')]][$row[csf('order_id')]]['from_qnty'];
						if($row[csf('trans_id')]>0)
						{
						?>
                            <tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?>&nbsp;</p></td>
                            <td width="80"><p><? echo change_date_format($row[csf('receive_date')]); ?>&nbsp;</p></td>
                            <td width="70"><p><? echo $prog_no; ?>&nbsp;</p></td>
                            <td width="100"><p><? echo $row[csf('recv_number')]; ?>&nbsp;</p></td>
                            <td width="50"><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>
                            <td width="80" align="right"><p><? echo number_format($row[csf('knitting_qnty')],2); ?></p></td>
                             <td width="80" align="right"><p><? echo number_format($trans_in,2); ?></p></td>
                            <td width="50"><p><? echo $row[csf('roll')]; ?>&nbsp;</p></td>
                            <td ><p><? echo $row[csf('rack')]; ?>&nbsp;</p></td>
                        </tr> 
						<?
						$tot_qty+=$row[csf('knitting_qnty')];
						$tot_trans_in_up+=$trans_in;
						}
						else
						{
							if($recv_id=='') $recv_id= $row[csf('id')]; else $recv_id.=','.$row[csf('id')];
						}
						$i++;
					}
					//var_dump($knitting_recv_qnty_array[$row[csf('booking_id')]]);
					$booking_full="'".$booking_no."'";
					$sql_recv="select a.id, a.booking_id,b.no_of_roll as roll,b.rack,b.order_id,a.recv_number, a.receive_date,a.challan_no,a.booking_id, sum(b.grey_receive_qnty) as knitting_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.item_category=13 and a.company_id='$companyID' and  a.booking_id in ($booking_full) and a.entry_form=22 and a.receive_basis=9 and b.status_active=1 and b.is_deleted=0 group by a.booking_id,a.id, a.booking_id,b.no_of_roll,b.rack,b.order_id,a.recv_number, a.receive_date,a.challan_no";
					$data_recv=sql_select($sql_recv);
					$j=1;
					foreach($data_recv as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";
							$trans_in=$transfer_qty_arr[$row[csf('booking_id')]][$row[csf('order_id')]]['from_qnty'];	
								?>
                            <tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $j; ?>&nbsp;</p></td>
                            <td width="80"><p><? echo change_date_format($row[csf('receive_date')]); ?>&nbsp;</p></td>
                            <td width="70"><p><? echo $prog_no; ?>&nbsp;</p></td>
                            <td width="100"><p><? echo $row[csf('recv_number')]; ?>&nbsp;</p></td>
                            <td width="50"><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>
                            <td width="80" align="right"><p><? echo number_format($row[csf('knitting_qnty')],2); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($trans_in,2); ?></p></td>
                            <td width="50"><p><? echo $row[csf('roll')]; ?>&nbsp;</p></td>
                            <td><p><? echo $row[csf('rack')]; ?>&nbsp;</p></td>
                        </tr> 
						<?
						$tot_qty_gery+=$row[csf('knitting_qnty')];
						$tot_trans_in_down+=$trans_in;
						$i++;$j++;
					}
					$total_balance=$tot_qty_gery+$tot_qty;
					$total_in_balance=$tot_trans_in_up+$tot_trans_in_down;
				?>
                </tbody>
            </table>
            </div>
            <table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="report_table_footer">
				<tfoot>
                    <th width="30">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="50">Total:</th>
                    <th width="80" id="value_total_balance"><? echo number_format($total_balance,2); ?></th>
                     <th width="80" id="value_total_balance"><? echo number_format($total_in_balance,2); ?></th>
                    <th width="50">&nbsp;</th>
                    <th >&nbsp;</th>
				</tfoot>
            </table>
        </div>
    </fieldset>
    <script>setFilterGrid('table_body',-1,tableFilters);</script>
    <?
	exit();
}
if($action=="issue_grey_popup")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $po_id;
	?>
    <script>
	function print_window()
	{
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
		d.close();
	}
	var tableFilters = 
	{
		col_10: "none",
		col_operation: {
		id: ["value_tot_qty"],
		col: [5],
		operation: ["sum"],
		write_method: ["innerHTML"]
		}
	}
		
</script>	
<fieldset style="width:620px; margin-left:3px">
        <input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/>
		<div style="width:100%" id="report_container">
			<table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="table_header">
                 <caption>
                    <b>Knit Grey Fabrics Received Info</b>
               </caption>
				<thead>
                    <th width="30">Sl</th>
                    <th width="80">Issue Date</th>
                    <th width="70">Prog. No</th>
                    <th width="100">Issue ID</th>
                    <th width="50">Issue Ch. No</th>
                    <th width="80">Delivery Qty</th>
                    <th width="80">Trans Out</th>
                    <th width="50">Roll</th>
                    <th >Rack No</th>
				</thead>
            </table>
            <div style="width:640px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body">
			<table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="table_body">
                <tbody>
                <?
					$i=1;
					$sql_data=("select b.from_program,b.to_program, b.transfer_qnty as transfer_qnty,a.to_order_id from inv_item_transfer_dtls b,inv_item_transfer_mst a,order_wise_pro_details c where a.id=b.mst_id  and c.dtls_id=b.id and c.trans_type=6 and a.status_active=1 and a.is_deleted=0 and a.item_category=13 and a.transfer_criteria=4 and  b.from_program='$prog_no' and b.to_program='$prog_no' and a.to_order_id in($po_id) and b.from_program>0 and b.to_program>0 ");
					$data_array=sql_select($sql_data);
		
					$transfer_qty_arr=array();
					foreach($data_array as $row_b)
					{
						//$transfer_qty_arr[$row_b[csf('from_program')]][$row_b[csf('po_breakdown_id')]]['from_qnty']=$row_b[csf('transfer_qnty')];
						$transfer_qty_arr[$row_b[csf('to_program')]]['to_order_id']=$row_b[csf('transfer_qnty')];
					}
					$mrr_sql=( "select a.issue_number,a.order_id,a.issue_date,a.challan_no,b.no_of_roll,b.rack,b.program_no, b.issue_qnty as knitting_issue_qnty from  inv_issue_master a,inv_grey_fabric_issue_dtls b where a.id=b.mst_id and a.item_category=13 and b.program_no='$prog_no' and a.entry_form=16 and a.issue_basis=3 and b.status_active=1 and b.is_deleted=0  group by b.program_no,b.issue_qnty,a.issue_number,a.issue_date,a.challan_no,b.no_of_roll,b.rack,a.order_id ");
					$dtlsArray=sql_select($mrr_sql);
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
							$trans_out=$transfer_qty_arr[$row[csf('program_no')]][$row[csf('order_id')]]['to_qnty'];
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?>&nbsp;</p></td>
                            <td width="80"><p><? echo change_date_format($row[csf('issue_date')]); ?>&nbsp;</p></td>
                            <td width="70"><p><? echo $prog_no; ?>&nbsp;</p></td>
                            <td width="100"><p><? echo $row[csf('issue_number')]; ?>&nbsp;</p></td>
                            <td width="50"><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>
                            <td width="80" align="right"><p><? echo number_format($row[csf('knitting_issue_qnty')],2); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($trans_out,2); ?></p></td>
                            <td width="50"><p><? echo $row[csf('no_of_roll')]; ?>&nbsp;</p></td>
                            <td ><p><? echo $row[csf('rack')]; ?>&nbsp;</p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('knitting_issue_qnty')];
						$tot_trans_qty+=$trans_out;
						$i++;
					}
				?>
                </tbody>
            </table>
            </div>
            <table border="1" class="rpt_table" rules="all" width="640" cellpadding="0" cellspacing="0" id="report_table_footer">
				<tfoot>
                    <th width="30">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="50">Total:</th>
                    <th width="80" id="value_tot_qty"><? echo number_format($tot_qty,2); ?></th>
                     <th width="80" id="value_tot_trans_qty"><? echo number_format($tot_trans_qty,2); ?></th>
                    <th width="50">&nbsp;</th>
                    <th >&nbsp;</th>
				</tfoot>
            </table>
        </div>
    </fieldset>
     <script>setFilterGrid('table_body',-1,tableFilters);</script>
    <?
	exit();
}

if($action=="stock_grey_popup")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $po_id;
	?>
    <script>
	function print_window()
	{
		document.getElementById('scroll_body').style.overflow="auto";
		document.getElementById('scroll_body').style.maxHeight="none";
		$('#table_body tbody tr:first').hide();
		var w = window.open("Surprise", "#");
		var d = w.document.open();
		d.write ('<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN""http://www.w3.org/TR/html4/strict.dtd">'+
	'<html><head><link rel="stylesheet" href="../../../css/style_common.css" type="text/css" media="print"/><title></title></head><body>'+document.getElementById('report_container').innerHTML+'</body</html>');
		d.close();
		$('#table_body tbody tr:first').show();
		document.getElementById('scroll_body').style.overflowY="scroll";
		document.getElementById('scroll_body').style.maxHeight="250px";
	}
	var tableFilters = 
	{
		col_10: "none",
		col_operation: {
		id: ["value_total_recv","value_total_iss","value_total_stock"],
		col: [3,4,5],
		operation: ["sum","sum","sum"],
		write_method: ["innerHTML","innerHTML","innerHTML"]
		}
	}	
</script>	
<fieldset style="width:560px; margin-left:3px">
        <input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/>
        <div id="report_container" style="width:100%">
			<table border="1" class="rpt_table" rules="all" width="540" cellpadding="0" cellspacing="0" id="table_header">
            	<caption>
                    <b>Knit Grey Fabrics Stock Info</b>
               	</caption>
				<thead>
                    <th width="40">Sl</th>
                    <th width="100">Rack No</th>
                    <th width="100">Shelf No</th>
                    <th width="100">Receive Qty</th>
                    <th width="100">Issue Qty</th>
                    <th>Stock Qty</th>
				</thead>
            </table>
            <div style="width:560px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;" id="scroll_body">
			<table border="1" class="rpt_table" rules="all" width="540" cellpadding="0" cellspacing="0" id="table_body">
                <tbody>
                <?
					$sql_data=("select b.from_program,b.to_program,b.rack, b.shelf, b.transfer_qnty as transfer_qnty,a.from_order_id from inv_item_transfer_dtls b,inv_item_transfer_mst a,order_wise_pro_details c where a.id=b.mst_id  and c.dtls_id=b.id and c.trans_type=6 and a.status_active=1 and a.is_deleted=0 and a.item_category=13 and a.transfer_criteria=4 and  b.from_program='$prog_no'  and a.from_order_id in($po_id) and b.from_program>0 and b.to_program>0 ");
					$data_array=sql_select($sql_data);
					$transfer_qty_arr=array();
					foreach($data_array as $row_b)
					{
						$transfer_qty_arr[$row_b[csf('rack')]][$row_b[csf('self')]]['from_qnty']+=$row_b[csf('transfer_qnty')];
					} //var_dump($transfer_qty_arr);
					$sql_result=("select b.from_program,b.to_program,b.rack, b.shelf, b.transfer_qnty as transfer_qnty,a.to_order_id from inv_item_transfer_dtls b,inv_item_transfer_mst a,order_wise_pro_details c where a.id=b.mst_id  and c.dtls_id=b.id and c.trans_type=6 and a.status_active=1 and a.is_deleted=0 and a.item_category=13 and a.transfer_criteria=4 and b.to_program='$prog_no' and a.to_order_id in($po_id) and b.from_program>0 and b.to_program>0 ");
					$data_array_issue=sql_select($sql_result);
		
					$transfer_qty_issue_arr=array();
					foreach($data_array_issue as $row_b)
					{
						$transfer_qty_issue_arr[$row_b[csf('rack')]][$row_b[csf('shelf')]]['from_qnty']+=$row_b[csf('transfer_qnty')];
						//$transfer_qty_arr[$row_b[csf('rack')]]['shelf']+=$row_b[csf('transfer_qnty')];
					}
					
					$i=1;
					$iss_arr=array(); $recv_arr=array(); $rack_shelf_arr=array(); $recv_arr_trans=array();
					$iss_data=sql_select("select b.rack, b.self, sum(b.issue_qnty) as issue_qnty from inv_issue_master a, inv_grey_fabric_issue_dtls b where a.id=b.mst_id and a.item_category=13 and b.program_no='$prog_no' and a.entry_form=16 and a.issue_basis=3 and b.status_active=1 and b.is_deleted=0 group by b.rack,b.self");
					foreach($iss_data as $row)
					{
						$iss_arr[$row[csf('rack')]][$row[csf('self')]]=$row[csf('issue_qnty')];
						$rack_shelf_arr[$row[csf('rack')]][$row[csf('self')]]=$row[csf('issue_qnty')];
					}
					
					$recv_id='';
					$sql_prod="select a.id, a.booking_id,b.order_id, b.rack, b.self, sum(b.grey_receive_qnty) as recv_qnty, max(trans_id) as trans_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.item_category=13 and a.entry_form=2 and a.company_id='$companyID' and a.booking_id='$prog_no' and a.receive_basis=2 and b.status_active=1 and b.is_deleted=0 group by a.id,a.booking_id,b.order_id,b.rack,b.self";
					$data_prod=sql_select($sql_prod);
					foreach($data_prod as $row)
					{
						if($row[csf('trans_id')]>0)
						{
							
							$recv_arr[$row[csf('rack')]][$row[csf('self')]]+=$row[csf('recv_qnty')];
							$rack_shelf_arr[$row[csf('rack')]][$row[csf('self')]]+=$row[csf('recv_qnty')];
							
						}
						else
						{
							if($recv_id=='') $recv_id= $row[csf('id')]; else $recv_id.=','.$row[csf('id')];
						}
						
					}
					//echo $recv_id;
					if($recv_id!="")
					{
						 $sql_recv="select b.rack, b.self, sum(b.grey_receive_qnty) as recv_qnty from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.item_category=13 and a.company_id='$companyID' and a.booking_id in($recv_id) and a.entry_form=22 and a.receive_basis=9 and b.status_active=1 and b.is_deleted=0 group by b.rack, b.self";
						$data_recv=sql_select($sql_recv);
						foreach($data_recv as $row)
						{
							$recv_arr[$row[csf('rack')]][$row[csf('self')]]+=$row[csf('recv_qnty')];
							$rack_shelf_arr[$row[csf('rack')]][$row[csf('self')]]+=$row[csf('recv_qnty')];//just print for rack shelf
						} 
					}
					
					$i=1;
					foreach($rack_shelf_arr as $rack=>$data)
					{
						foreach($data as $shelf=>$qty)
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
							
							$recv_qty=$recv_arr[$rack][$shelf];
							$iss_qty=$iss_arr[$rack][$shelf];
						    $trans_from_recv=$transfer_qty_arr[$rack][$shelf]['from_qnty'];
							$tran_to_issue=$transfer_qty_issue_arr[$rack][$shelf]['from_qnty'];
							$tot_recv=$recv_qty-$trans_from_recv;
							$tot_issue=$iss_qty-$tran_to_issue;
							$stock_qty=$tot_recv-$tot_issue;
						?>
                            <tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                                <td width="40"><p><? echo $i; ?>&nbsp;</p></td>
                                <td width="100"><p><? echo $rack; ?>&nbsp;</p></td>
                                <td width="100"><p><? echo $shelf; ?>&nbsp;</p></td>
                                <td width="100" align="right"><? echo number_format($tot_recv,2); ?></td>
                                <td width="100" align="right"><? echo number_format($tot_issue,2); ?></td>
                                <td align="right"><? echo number_format($stock_qty,2); ?></td>
                            </tr> 
						<?
							$i++;	
							$total_recv_qty=$tot_recv;
							$total_iss_qty=$tot_issue;
							$total_stock_qty=$stock_qty;
						}
					}
					
				?>
                </tbody>
            </table>
            </div>
            <table border="1" class="rpt_table" rules="all" width="540" cellpadding="0" cellspacing="0" id="report_table_footer">
				<tfoot>
                    <th width="40">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th align="right" width="100">Total:</th>
                    <th align="right" width="100" id="value_total_recv"><? echo number_format($total_recv_qty,2); ?></th>
                    <th align="right" width="100" id="value_total_iss"><? echo number_format($total_iss_qty,2); ?></th>
                    <th align="right" id="value_total_stock"><? echo number_format($total_stock_qty,2); ?></th>
				</tfoot>
            </table>
        </div>
    </fieldset>
    <script>setFilterGrid('table_body',-1,tableFilters);</script>
    <?
	exit();
}
?>