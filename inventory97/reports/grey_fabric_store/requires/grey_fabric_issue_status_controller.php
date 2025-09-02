<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$po_number_arr = return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');


if ($action=="load_drop_down_buyer")
{
	//$data=explode('_',$data);
	echo create_drop_down( "cbo_buyer_id", 150, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "",0);  
	exit();
}

if ($action=="job_no_popup")
{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	$year_id=$data[2]; 
?>	
    <script>
	var selected_id = new Array, selected_name = new Array(); selected_attach_id = new Array();
	 
	function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
	function js_set_value(id)
	{
		var str=id.split("_");
		toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFFF' );
		var strdt=str[2];
		str=str[1];
	
		if( jQuery.inArray(  str , selected_id ) == -1 ) {
			selected_id.push( str );
			selected_name.push( strdt );
		}
		else {
			for( var i = 0; i < selected_id.length; i++ ) {
				if( selected_id[i] == str  ) break;
			}
			selected_id.splice( i, 1 );
			selected_name.splice( i,1 );
		}
		var id = '';
		var ddd='';
		for( var i = 0; i < selected_id.length; i++ ) {
			id += selected_id[i] + ',';
			ddd += selected_name[i] + ',';
		}
		id = id.substr( 0, id.length - 1 );
		ddd = ddd.substr( 0, ddd.length - 1 );
		$('#job_no_id').val( id );
		$('#job_no_val').val( ddd );
	} 
		  
	</script>
     <input type="hidden" id="job_no_id" />
     <input type="hidden" id="job_no_val" />
 <?
	if ($data[1]==0) $buyer_name=""; else $buyer_name=" and buyer_name=$data[1]";
	if($db_type==0)
	{
		$year_field_by="and YEAR(insert_date)"; 
		$year_cond= "year(insert_date) as year";
	}
	else if($db_type==2)
	{
		$year_field_by=" and to_char(insert_date,'YYYY')";
		$year_cond= "TO_CHAR(insert_date,'YYYY') as year";
	}
	if(trim($year_id!=0)) $year_cond_search=" $year_field_by=$year_id"; else $year_cond_search="";
	
	$sql="select id, job_no_prefix_num, job_no, $year_cond, buyer_name, style_ref_no, style_description from wo_po_details_master where company_name=$data[0] and is_deleted=0 $buyer_name  $year_cond_search ORDER BY job_no DESC";	
	$buyer=return_library_array( "select id,buyer_name from lib_buyer", "id", "buyer_name"  );
	$arr=array(2=>$buyer);

	echo  create_list_view("list_view", "Job No,Year,Buyer,Style Ref.,Style Desc.", "70,70,110,150,180","620","350",0, $sql, "js_set_value", "id,job_no_prefix_num", "", 1, "0,0,buyer_name,0,0,0", $arr , "job_no_prefix_num,year,buyer_name,style_ref_no,style_description", "grey_fabric_issue_status_controller",'setFilterGrid("list_view",-1);','0,0,0,0,0,0','',1) ;
	disconnect($con);
	exit();
}

if ($action=="batch_no_popup")
{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	//print_r ($data); 
?>	
    <script>
	var selected_id = new Array, selected_name = new Array(); selected_attach_id = new Array();
	 
	function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
	function js_set_value(id)
	{
		var str=id.split("_");
		toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFFF' );
		var strdt=str[2];
		str=str[1];
	
		if( jQuery.inArray(  str , selected_id ) == -1 ) {
			selected_id.push( str );
			selected_name.push( strdt );
		}
		else {
			for( var i = 0; i < selected_id.length; i++ ) {
				if( selected_id[i] == str  ) break;
			}
			selected_id.splice( i, 1 );
			selected_name.splice( i,1 );
		}
		var id = '';
		var ddd='';
		for( var i = 0; i < selected_id.length; i++ ) {
			id += selected_id[i] + ',';
			ddd += selected_name[i] + ',';
		}
		id = id.substr( 0, id.length - 1 );
		ddd = ddd.substr( 0, ddd.length - 1 );
		$('#batch_no_id').val( id );
		$('#batch_no_val').val( ddd );
	} 
		  
	</script>
     <input type="hidden" id="batch_no_id" />
     <input type="hidden" id="batch_no_val" />
 <?
	if ($data[1]==0) $buyer_name=""; else $buyer_name=" and buyer_name=$data[1]";
	$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
	$sql="select id, batch_no, extention_no, batch_for, booking_no, color_id, batch_weight from pro_batch_create_mst where entry_form=0 and company_id=$data[0] and is_deleted=0 ";//entry_form=16 and
	$arr=array(2=>$color_library);
	
	echo  create_list_view("list_view", "Batch No,Batch Ext.,Color,Booking No, Batch For,Batch Weight ", "100,60,100,130,100,80","640","350",0, $sql, "js_set_value", "id,batch_no", "", 1, "0,0,color_id,0,0,0", $arr , "batch_no,extention_no,color_id,booking_no,batch_for,batch_weight", "employee_info_controller",'setFilterGrid("list_view",-1);','0,0,0,0,0,2','',1) ;
	disconnect($con);
	exit();
}//BatchNumberShow;

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	$cbo_company=str_replace("'","",$cbo_company_id);
	$cbo_buyer=str_replace("'","",$cbo_buyer_id);
	$job_no_mst=str_replace("'","",$txt_job_no);
	$job_no_id=str_replace("'","",$txt_job_no_id);
	$batch_no_id=str_replace("'","",$txt_batch_no_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	$cbo_year= str_replace("'","",$cbo_year);
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
	$constArr=return_library_array( "select id,construction from  lib_yarn_count_determina_mst", "id", "construction"  );
	$countArr=return_library_array( "select id,yarn_count from  lib_yarn_count", "id", "yarn_count"  );
	$buyer_arr = return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$batch_arr = return_library_array( "select id, batch_no from pro_batch_create_mst",'id','batch_no');
	ob_start();	
	?>
    <div>
    <table width="1370px" cellpadding="0" cellspacing="0" id="caption" align="center">
        <tr>
           <td align="center" width="100%" colspan="15" class="form_caption"><strong style="font-size:18px">Company Name:<? echo $company_library[$cbo_company]; ?></strong></td>
        </tr> 
        <tr>  
           <td align="center" width="100%" colspan="15" class="form_caption" ><strong style="font-size:14px"><? echo $report_title; ?></strong></td>
        </tr>
        <tr>  
           <td align="center" width="100%" colspan="15" class="form_caption" ><strong style="font-size:14px"> <? echo "From : ".change_date_format(str_replace("'","",$txt_date_from))." To : ".change_date_format(str_replace("'","",$txt_date_to))."" ;?></strong></td>
        </tr>  
    </table>
    <table width="1370px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all"> 
        <thead>
            <tr>
                <th width="35">SL</th>
                <th width="60">Prod. Id</th>
                <th width="80">Issue Date</th>
                <th width="120">Body Part</th>
                <th width="120">Construction</th>
                <th width="150">Composition</th>
                <th width="80">Dia/Width </th>
                <th width="80">GSM</th>
                <th width="80">Issue Qty.</th>
                <th width="80">Yarn Lot</th>
                <th width="80">Yrn. Count</th>
                <th width="100">Order No</th>
                <th width="120">Buyer</th>
                <th width="70">Job No</th>
                <th>Batch No</th>
            </tr>
        </thead>
    </table>
    <div style="width:1390px; max-height:300px; overflow-y:scroll" id="scroll_body" > 
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1370px" class="rpt_table" id="tbl_issue_status" >
	<?
	$composition_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	if(count($data_array)>0)
	{
		foreach( $data_array as $row )
		{
			if(array_key_exists($row[csf('id')],$composition_arr))
			{
				$composition_arr[$row[csf('id')]]=$row[csf('construction')];
			}
		}
	}	
	//var_dump($composition_arr);
	if ($cbo_buyer==0) $buyer_id=""; else $buyer_id=" and a.buyer_id=$cbo_buyer";
	//if ($job_no_id=="") $buyer_job_no=""; else $buyer_job_no=" and a.order_id in ( $job_no_id )";
	if ($batch_no_id=="") $batch_no=""; else $batch_no=" and a.batch_no in ( $batch_no_id )";
	if($db_type==0)
		{
		if( $date_from==0 && $date_to==0 ) $issue_date=""; else $issue_date= " and a.issue_date between '".change_date_format($date_from,'yyyy-mm-dd')."' and '".change_date_format($date_to,'yyyy-mm-dd')."'";
		}
  if($db_type==2)
		{
		if( $date_from==0 && $date_to==0 ) $issue_date=""; else $issue_date= " and a.issue_date between '".change_date_format($date_from,'','',1)."' and '".change_date_format($date_to,'','',1)."'";
		}
	$cbo_year=str_replace("'","",$cbo_year);
	if(trim($cbo_year)!=0) 
	{
		if($db_type==0) $year_cond=" and YEAR(a.insert_date)=$cbo_year";
		else if($db_type==2) $year_cond=" and to_char(a.insert_date,'YYYY')=$cbo_year";
		else $year_cond="";
	}
	else $year_cond="";
	
	//if(trim($cbo_year)!=0) $year_cond=" $year_field_by=$cbo_year"; else $year_cond="";
	$determ_arr = return_library_array( "select mst_id, copmposition_id from lib_yarn_count_determina_dtls",'mst_id','copmposition_id');
	$body_part_arr = return_library_array( "select lib_yarn_count_deter_id, body_part_id from wo_pre_cost_fabric_cost_dtls",'lib_yarn_count_deter_id','body_part_id');
	//$body_part_arr_job = return_library_array( "select job_no, body_part_id from wo_pre_cost_fabric_cost_dtls",'job_no','body_part_id');

	
	$body_part_array=array();
	$job_sql=sql_select("select job_no, lib_yarn_count_deter_id as deter_id, body_part_id from wo_pre_cost_fabric_cost_dtls where status_active=1 and is_deleted=0 ");
	foreach( $job_sql as $job_row )
	{
		$body_part_array[$job_row[csf('job_no')]][$job_row[csf('deter_id')]]['body']=$job_row[csf('body_part_id')];
		//$job_array[$job_row[csf('job_no')]]['deter_id']=$job_row[csf('po_number')];
	}//print_r($body_part_array);
	
	//====
	if($cbo_buyer==0)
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
		$buyer_id_cond=" and a.buyer_name in (".str_replace("'","",$cbo_buyer).")";
	}
	if($db_type==0)
	{
	$year_field_by="and YEAR(a.insert_date)"; 
	$year_field="SUBSTRING_INDEX(a.insert_date, '-', 1) as year"; 
	}
	else if($db_type==2)
	{
	$year_field_by=" and to_char(a.insert_date,'YYYY')";
	$year_field="to_char(a.insert_date,'YYYY') as year";	
	}
	if(trim($cbo_year)!=0) $year_cond_search=" $year_field_by=$cbo_year"; else $year_cond_search="";
	$job_no=str_replace("'","",$txt_job_no);
	if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ($job_no) ";
	//echo $job_no_cond;
	if ($batch_no=="") $batch_no_cond=""; else $batch_no_cond=" and a.batch_no in ('$batch_no') ";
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
	
	$poDataArray=sql_select("select a.job_no,b.id,b.pub_shipment_date,$year_field, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style from  wo_po_break_down b,wo_po_details_master a where  a.job_no=b.job_no_mst and a.company_name=$cbo_company and b.status_active=1 and b.is_deleted=0 $buyer_id_cond $po_cond $job_no_cond");// and  
		$all_po_id='';
		$job_array=array(); $all_job_id='';
		foreach($poDataArray as $row)
		{
		$job_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['jobno']=$row[csf('job_no')];
		if($all_po_id=="") $all_po_id=$row[csf('id')]; else $all_po_id.=",".$row[csf('id')]; //echo $all_po_id;
		}
		
		$po_id_cond="";
		if( $job_no!="" || $cbo_buyer!=0)
		{
			$po_id_cond=" and e.po_breakdown_id in($all_po_id)";
		}
			
if($db_type==0)
	{	
    $dtls_sql="SELECT a.id, a.company_id, a.buyer_id,a.booking_no, a.batch_no, e.po_breakdown_id as order_id, a.issue_basis, 
     b.prod_id, b.issue_qnty,a.issue_date, b.yarn_lot  as yarn_lot , b.yarn_count,
     d.gsm, d.dia_width, d.detarmination_id from  inv_issue_master a, inv_grey_fabric_issue_dtls b, product_details_master d,order_wise_pro_details e
     where a.id=b.mst_id and b.prod_id=d.id  and e.trans_id=b.trans_id  and e.prod_id=d.id and a.entry_form in(16,61) and a.item_category=13 and a.company_id=$cbo_company and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and d.status_active=1 and d.is_deleted=0 $po_id_cond $batch_no $issue_date $year_cond order by a.id ";
	}
	
if($db_type==2)
	{	
   /* $dtls_sql="SELECT a.id, a.company_id, a.buyer_id, a.booking_no, a.batch_no, a.order_id, a.issue_basis, 
     b.prod_id,a.issue_date, b.issue_qnty, CAST(b.yarn_lot as varchar2(500)) as yarn_lot , b.yarn_count,
     d.gsm, d.dia_width, d.detarmination_id
     from  inv_issue_master a, inv_grey_fabric_issue_dtls b, product_details_master d
     where a.id=b.mst_id and b.prod_id=d.id and a.entry_form=16 and a.item_category=13 and a.company_id=$cbo_company and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and d.status_active=1 and d.is_deleted=0 $buyer_id $buyer_job_no $batch_no $issue_date $year_cond order by a.id ";*/
	$dtls_sql="SELECT a.id, a.company_id, a.buyer_id, a.booking_no, a.batch_no, e.po_breakdown_id as order_id, a.issue_basis, 
    b.prod_id,a.issue_date, b.issue_qnty, CAST(b.yarn_lot as varchar2(500)) as yarn_lot , b.yarn_count,
     d.gsm, d.dia_width, d.detarmination_id from  inv_issue_master a, inv_grey_fabric_issue_dtls b, product_details_master d,order_wise_pro_details e
     where a.id=b.mst_id and b.prod_id=d.id and e.trans_id=b.trans_id  and e.prod_id=d.id and a.entry_form in(16,61) and a.item_category=13 and a.company_id=$cbo_company and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and d.status_active=1 and d.is_deleted=0  $po_id_cond $batch_no $issue_date $year_cond order by a.id ";
	}
	
	//echo $dtls_sql;
	$dtls_sql_result=sql_select($dtls_sql);
	$i=1;
	foreach ( $dtls_sql_result as $row )
	{
		if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			
		 $detarm_id=$row[csf("detarmination_id")];
		 $job=$job_array[$row[csf('order_id')]]['jobno'];
		$body_part_array[$job_row[csf('job_no')]][$job_row['deter_id']]['body'];
		$body=$body_part_array[$job][$detarm_id]['body'];
		//echo $body_part_arr[$detarm_id];
		?>
		<tr bgcolor="<? echo $bgcolor;  ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
             <td width="35"><p><? echo $i; ?></p></td>
             <td width="60"><p><? echo $row[csf("prod_id")]; ?></p></td>
              <td width="80"><p><? echo change_date_format($row[csf("issue_date")]); ?></p></td>
             <td width="120"><p><? echo $body_part[$body]; ?></p></td>
             <td width="120"><p><? echo $constArr[$row[csf("detarmination_id")]]; ?></p></td>
             <td width="150"><p><? echo $composition[$determ_arr[$detarm_id]]; ?></p></td>
             <td width="80"><p><? echo $row[csf("dia_width")]; ?></p></td>
             <td width="80"><p><? echo $row[csf("gsm")]; ?></p></td>
             <td width="80" align="right"><? echo number_format($row[csf("issue_qnty")],2); ?></td>
             <td width="80"><p><? echo $row[csf("yarn_lot")]; ?></p></td>
             <td width="80"><p><? echo $countArr[$row[csf("yarn_count")]]; ?></p></td>
             <td width="100"><p><? echo $po_number_arr[$row[csf('order_id')]]; ?></p></td>
             <td width="120"><p><? echo $buyer_arr[$row[csf("buyer_id")]];//$buyer_arr[$job_array[$row[csf('order_id')]]['buyer']]; ?></p></td>
             <td width="70" align="center"><p><? echo $job_array[$row[csf('order_id')]]['job']; ?></p></td>
             <td width=""><p><? echo $batch_arr[$row[csf("batch_no")]]; ?></p></td>
         </tr>
 		<?
		$tot_qnty+=$row[csf("issue_qnty")];
		$i++;
		
	}
	?>
    </table>
    <table width="1370px " border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all"> 
        <thead>
            <th width="35">&nbsp;</th>
            <th width="60">&nbsp;</th>
            <th width="80">&nbsp;</th>
            <th width="120">&nbsp;</th>
            <th width="120">&nbsp;</th>
            <th width="150">&nbsp;</th>
            <th width="80">&nbsp;</th>
            <th width="80">&nbsp;</th>
            <th width="80" align="right">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<? echo number_format($tot_qnty,2); ?></th>
            <th width="80">&nbsp;</th>
            <th width="80">&nbsp;</th>
            <th width="100">&nbsp;</th>
            <th width="120">&nbsp;</th>
            <th width="70">&nbsp;</th>
            <th width="">&nbsp;</th>
        </thead>
    </table>
    </div>
    </div>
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
	//echo "$total_data####$filename";
	exit();      
	
}
?>