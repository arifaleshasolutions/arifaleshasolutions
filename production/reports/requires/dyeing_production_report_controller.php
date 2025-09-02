<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$user_name=$_SESSION['logic_erp']['user_id'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
$buyer_arr = return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
$floor_arr=return_library_array( "select id,floor_name from  lib_prod_floor",'id','floor_name');

$ltb_btb=array(1=>'BTB',2=>'LTB');

//--------------------------------------------------------------------------------------------------------------------

if($action=="check_color_id")
{	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<script type="text/javascript">
      function js_set_value(id)
      { //alert(id);
		  document.getElementById('selected_id').value=id;
		  parent.emailwindow.hide();
      }
    </script>
    <input type="hidden" id="selected_id" name="selected_id" /> 
    <?
        $sql="select id, color_name from lib_color where is_deleted=0 and status_active=1 order by id";
        $arr=array(1=>$color_library);
        echo  create_list_view("list_view", "ID,Color Name", "50,200","300","300",0, $sql, "js_set_value", "id,color_name", "", 1, "0,0", $arr , "id,color_name", "",'setFilterGrid("list_view",-1);','0') ;
	exit();	
}

if($action=="batchnumbershow")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script type="text/javascript">
        function js_set_value(id)
        { 
            document.getElementById('selected_id').value=id;
            parent.emailwindow.hide();
        }
    </script>
<input type="hidden" id="selected_id" name="selected_id" /> 
<? if($db_type==0) $field_grpby=" GROUP BY batch_no"; 
else if($db_type==2) $field_grpby="GROUP BY batch_no,id,batch_no,batch_for,booking_no,color_id,batch_weight";
$batch_type = str_replace("'","",$batch_type);
if ($batch_type==0 || $batch_type==1)
{
	$sql="select id,batch_no,batch_for,booking_no,color_id,batch_weight from pro_batch_create_mst where company_id=$company_name and entry_form in(0) and is_deleted = 0 $field_grpby ";	
}
if ($batch_type==0 || $batch_type==2)
{
	
$sql="select id,batch_no,batch_for,booking_no,color_id,batch_weight from pro_batch_create_mst where company_id=$company_name and entry_form in(36) and is_deleted = 0 $field_grpby ";	
}
$arr=array(1=>$color_library);
	echo  create_list_view("list_view", "Batch no,Color,Booking no, Batch for,Batch weight ", "100,100,100,100,170","620","350",0, $sql, "js_set_value", "id,batch_no", "", 1, "0,color_id,0,0,0", $arr , "batch_no,color_id,booking_no,batch_for,batch_weight", "employee_info_controller",'setFilterGrid("list_view",-1);','0') ;
	exit();
}
if ($action=="load_drop_down_floor")
{
	$ex_data=explode('_',$data);
	if($ex_data[1]!=0) $location_cond=" and b.location_id='$ex_data[1]'"; else $location_cond="";
	
	echo create_drop_down( "cbo_floor_id", 100, "select a.id, a.floor_name from lib_prod_floor a, lib_machine_name b where a.id=b.floor_id and b.category_id=2 and b.company_id='$ex_data[0]' and b.status_active=1 and b.is_deleted=0  $location_cond group by a.id, a.floor_name order by a.floor_name","id,floor_name", 1, "-- Select Floor --", 0, "","" );
  exit();	 
}

if($action=="machine_no_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	$im_data=explode('_',$data);
	//print_r ($im_data);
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
			
			$('#hid_machine_id').val( id );
			$('#hid_machine_name').val( name );
		}
		
		function hidden_field_reset()
		{
			$('#hid_machine_id').val('');
			$('#hid_machine_name').val( '' );
			selected_id = new Array();
			selected_name = new Array();
		}
    </script>
</head>
<input type="hidden" name="hid_machine_id" id="hid_machine_id" />
<input type="hidden" name="hid_machine_name" id="hid_machine_name" />
<?	
	$sql = "select a.id, a.machine_no, a.brand, a.origin, a.machine_group, b.floor_name  from lib_machine_name a, lib_prod_floor b where a.floor_id=b.id and a.category_id=2 and a.company_id=$im_data[0] and a.status_active=1 and a.is_deleted=0 and a.is_locked=0 order by a.machine_no, b.floor_name ";
	//echo  $sql;
	
	echo create_list_view("tbl_list_search", "Machine Name,Machine Group,Floor Name", "200,110,110","450","350",0, $sql , "js_set_value", "id,machine_no", "", 1, "0,0,0", $arr , "machine_no,machine_group,floor_name", "",'setFilterGrid(\'tbl_list_search\',-1);','0,0,0','',1) ;
	
   exit(); 
}
if($action=="load_drop_down_buyer")
{ 
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	$data=explode('_',$data);
	$company=$data[0];
	$report_type=$data[1];
	//echo $report_type;
	if($report_type==1 || $report_type==3)
	{
    echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, "" );
	}
	else if($report_type==2)
	{
		 echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3))  order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, "" );
	}
	else if($report_type==0)
	{
		echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,2,3,21,90))  order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, "" );
	}
	else
	{
	 echo create_drop_down( "cbo_buyer_name", 120, $blank_array,"", 1, "-- Select Party --", $selected, "",0,"","","","");	
	}
	exit();
}//cbo_buyer_name_td


if($action=="jobnumbershow")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?>
<script type="text/javascript">
  function js_set_value(id)
	  {
		document.getElementById('selected_id').value=id;
		parent.emailwindow.hide();
	  }
</script>
<input type="hidden" id="selected_id" name="selected_id" /> 
<?
$year_job = str_replace("'","",$year);
$batch_type = str_replace("'","",$batch_type);
if($db_type==0)
{
	$year_field_by="and YEAR(a.insert_date)"; 
	$year_field="SUBSTRING_INDEX(a.insert_date, '-', 1) as year"; 
	$field_grpby="GROUP BY a.job_no order by b.id desc"; 
}
else if($db_type==2)
{
$year_field_by=" and to_char(a.insert_date,'YYYY')";
$year_field="to_char(a.insert_date,'YYYY') as year";	
$field_grpby=" GROUP BY a.job_no,a.id,a.buyer_name,a.style_ref_no,a.gmts_item_id,b.po_number,a.job_no_prefix_num,a.insert_date,b.id order by b.id,a.job_no_prefix_num  desc ";
}

if(trim($year)!=0) $year_cond=" $year_field_by=$year_job"; else $year_cond="";
//echo $year_job;
//$cbo_buyer_name=($cbo_buyer_name==0)?"%%" : "%$cbo_buyer_name%";
if(trim($cbo_buyer_name)==0) $buyer_name_cond=""; else $buyer_name_cond=" and a.buyer_name=$cbo_buyer_name";
if(trim($cbo_buyer_name)==0) $sub_buyer_name_cond=""; else $sub_buyer_name_cond=" and a.party_id=$cbo_buyer_name";
if ($batch_type==0 || $batch_type==1)
{
$sql="select a.id,a.buyer_name,a.style_ref_no,a.gmts_item_id,b.po_number,a.job_no_prefix_num as job_prefix,$year_field from wo_po_details_master a,wo_po_break_down b where b.job_no_mst=a.job_no and a.company_name=$company_id  $buyer_name_cond $year_cond and a.is_deleted = 0 $field_grpby";
}
else
{
$sql="select a.id,a.party_id as buyer_name,c.item_id as gmts_item_id,b.cust_style_ref as style_ref_no,b.order_no as po_number,a.job_no_prefix_num as job_prefix,$year_field from  subcon_ord_mst a, subcon_ord_dtls b, subcon_ord_breakdown c where b.job_no_mst=a.subcon_job and a.id=c.mst_id and b.id=c.order_id and a.company_id=$company_id  $sub_buyer_name_cond $year_cond and a.is_deleted = 0 group by a.id,a.party_id,b.cust_style_ref,b.order_no ,a.job_no_prefix_num,a.insert_date,c.item_id";
	
}
//echo $sql;
$buyer=return_library_array( "select id,buyer_name from lib_buyer", "id", "buyer_name"  );
?>
<table width="580" border="1" rules="all" class="rpt_table">
	<thead>
         <tr><th colspan="7"><? if($batch_type==0 || $batch_type==1)
		 { echo "Self Batch Order";} else if($batch_type==2) { echo "SubCon Batch Order";}?>  </th></tr>

        <tr>
            <th width="35">SL</th>
            <th width="100">Po Number</th>
            <th width="100">Job no</th>
            <th width="50">Year</th>
            <th width="80">Buyer</th>
            <th width="100">Style</th>
            <th>Item Name</th>
        </tr>
   </thead>
</table>
<div style="max-height:300px; overflow-y:scroll; width:600px;">
<table id="table_body2" width="580" border="1" rules="all" class="rpt_table">
 <? $rows=sql_select($sql);
	 $i=1;
 foreach($rows as $data)
 {  if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
  ?>
	<tr bgcolor="<? echo $bgcolor; ?>" onClick="js_set_value('<? echo $data[csf('job_prefix')]; ?>')" style="cursor:pointer;">
		<td width="35"><? echo $i; ?></td>
		<td width="100"><p><? echo $data[csf('po_number')]; ?></p></td>
		<td width="100"><p><? echo $data[csf('job_prefix')]; ?></p></td>
        <td width="50"><p><? echo $data[csf('year')]; ?></p></td>
		<td width="80"><p><? echo $buyer[$data[csf('buyer_name')]]; ?></p></td>
		<td width="100"><p><? echo $data[csf('style_ref_no')]; ?></p></td>
		<td><p><? 
		$itemid=explode(",",$data[csf('gmts_item_id')]);
		foreach($itemid as $index=>$id){
			echo ($itemid[$index]==end($itemid))? $garments_item[$id] : $garments_item[$id].', ';
		}
		?></p></td>
	</tr>
    <? $i++; } ?>
</table>
</div>
<script> setFilterGrid("table_body2",-1); </script>
<?
	exit();
}//JobNumberShow

if($action=="order_number_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<script type="text/javascript">
	  function js_set_value(id)
		  { 
			document.getElementById('selected_id').value=id;
			parent.emailwindow.hide();
		  }
	</script>
	<input type="hidden" id="selected_id" name="selected_id" /> 
	<?
	$buyer = str_replace("'","",$buyer_name);
	$year = str_replace("'","",$year);
	$year_job = str_replace("'","",$year);
	if($db_type==0)
	{
		$year_field_by=" and YEAR(b.insert_date)"; 
		$year_field="SUBSTRING_INDEX(b.insert_date, '-', 1) as year "; 
	}
	else if($db_type==2)
	{
	$year_field_by=" and to_char(b.insert_date,'YYYY')";
	$year_field="to_char(b.insert_date,'YYYY') as year";	
	}
	if ($company_name==0) $company=""; else $company=" and b.company_name=$company_name";
	if(trim($year)!=0) $year_cond=" $year_field_by=$year"; else $year_cond="";
	//echo $buyer;die;
	if ($buyer==0) $buyername=""; else $buyername=" and b.buyer_name=$buyer";//$cbo_buyer_name=($cbo_buyer_name==0)?"%%" : "%$cbo_buyer_name%";
	if(trim($buyer)==0) $sub_buyer_name_cond=""; else $sub_buyer_name_cond=" and a.party_id=$buyer";
	if ($batch_type==0 || $batch_type==1)
	{
	$sql = "select distinct a.id,b.job_no,a.po_number,b.company_name,b.buyer_name,b.job_no_prefix_num as job_prefix,$year_field from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no $company $buyername $year_cond order by a.id asc"; 
	}
	else
	{
	$sql="select distinct a.id,b.job_no_mst as job_no ,a.party_id as buyer_name,a.company_id as company_name ,b.order_no as po_number,a.job_no_prefix_num as job_prefix,$year_field from  subcon_ord_mst a , subcon_ord_dtls b, subcon_ord_breakdown c where b.job_no_mst=a.subcon_job and a.id=c.mst_id and b.id=c.order_id and a.company_id=$company_name  $sub_buyer_name_cond $year_cond and a.is_deleted =0 group by a.id,a.party_id,b.job_no_mst,b.order_no ,a.job_no_prefix_num,a.company_id,b.insert_date";
	}
	$buyer=return_library_array( "select id,buyer_name from lib_buyer", "id", "buyer_name"  );
	?>
	<table width="490" border="1" rules="all" class="rpt_table">
		<thead>
		 <tr><th colspan="5"><? if($batch_type==0 || $batch_type==1) echo "Self Batch Order"; else echo "SubCon Batch Order";?>  </th></tr>
			<tr>
			<th width="30">SL</th>
			<th width="80">Order Number</th>
			<th width="50">Job no</th>
			<th width="80">Buyer</th>
			<th width="40">Year</th>
			</tr>
	   </thead>
	</table>
	<div style="max-height:300px; overflow:auto;">
	<table id="table_body2" width="490" border="1" rules="all" class="rpt_table">
	 <? $rows=sql_select($sql);
		 $i=1;
	 foreach($rows as $data)
	 {
		  if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
	  ?>
		<tr bgcolor="<? echo $bgcolor;?>" onClick="js_set_value('<? echo $data[csf('po_number')]; ?>')" style="cursor:pointer;">
			<td width="30"><? echo $i; ?></td>
			<td width="80"><p><? echo $data[csf('po_number')]; ?></p></td>
			<td width="50"><p><? echo $data[csf('job_prefix')]; ?></p></td>
			<td width="80"><p><? echo $buyer[$data[csf('buyer_name')]]; ?></p></td>
			<td width="40" align="center"><? echo $data[csf('year')]; ?></p></td>
		</tr>
		<? $i++; } ?>
	</table>
	</div>
	<script> setFilterGrid("table_body2",-1); </script>
	<?
	exit();
}

if($action=="dyeing_production_report")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if($db_type==0) $year_field_by="and YEAR(a.insert_date)"; 
	else if($db_type==2) $year_field_by=" and to_char(a.insert_date,'YYYY')";
	if($db_type==0) $field_concat="concat(machine_no,'-',brand) as machine_name"; 
	else if($db_type==2) $field_concat="machine_no || '-' || brand as machine_name";
// machine_no || '-' || brand as machine_name
	$company = str_replace("'","",$cbo_company_name);
	$buyer = str_replace("'","",$cbo_buyer_name);
	$job_number = str_replace("'","",$job_number);
	$job_number_id = str_replace("'","",$job_number_show);
	$batch_no = str_replace("'","",$batch_number_show);
	$color = str_replace("'","",$txt_color);
	$machine=str_replace("'","",$txt_machine_id);
	$floor_name=str_replace("'","",$cbo_floor_id);

	//echo $batch_no;die;
	$batch_number_hidden = str_replace("'","",$batch_number);
	$ext_num = str_replace("'","",$txt_ext_no);
	$hidden_ext = str_replace("'","",$hidden_ext_no);
	$txt_order = str_replace("'","",$order_no);
	$hidden_order = str_replace("'","",$hidden_order_no);
	$cbo_type = str_replace("'","",$cbo_type);
	$cbo_result_name = str_replace("'","",$cbo_result_name);
	$year = str_replace("'","",$cbo_year);
	$shift = str_replace("'","",$cbo_shift_name);
	//echo $cbo_type;die;
	$txt_date_from = str_replace("'","",$txt_date_from);
	$txt_date_to = str_replace("'","",$txt_date_to);
	//$jobdata=($job_number_id )? " and d.job_no_prefix_num='".$job_number_id ."'" : '';
	//if ($job_number==0) $sub_job_cond=""; else $sub_job_cond="  and d.job_no_prefix_num='".$job_number."' ";
	if ($buyer==0) $sub_buyer_cond=""; else $sub_buyer_cond="  and d.party_id='".$buyer."' ";
	if ($cbo_result_name==0) $result_name_cond=""; else $result_name_cond="  and f.result='".$cbo_result_name."' ";
	if ($shift==0) $shift_name_cond=""; else $shift_name_cond="  and f.shift_name='".$shift."' ";
	if ($machine=="") $machine_cond=""; else $machine_cond =" and f.machine_id in ( $machine ) ";
	if ($floor_name==0 || $floor_name=='') $floor_id_cond=""; else $floor_id_cond=" and f.floor_id=$floor_name";
	
	if ($buyer==0) $buyerdata=""; else $buyerdata="  and d.buyer_name='".$buyer."' ";
	if ($batch_no==0) $batch_num=""; else $batch_num="  and a.batch_no='".trim($batch_no)."' ";
	//$buyerdata=($buyer)?' and d.buyer_name='.$buyer : '';
	//$batch_num=($batch_no)?" and a.batch_no='".$batch_no."'" : '';
	
	//echo $cbo_batch_type;
	if(trim($ext_no)!="") $ext_no_search="%".trim($ext_no)."%"; else $ext_no_search="%%";
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
	{
	if ($txt_order!='') $order_no="  and c.po_number='$txt_order'"; else $order_no="";
		$jobdata=($job_number_id )? " and d.job_no_prefix_num='".$job_number_id ."'" : '';
	}
	
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
	{
		if ($txt_order!='') $suborder_no="and c.order_no='$txt_order'"; else $suborder_no="";
		if ($job_number_id!='') $sub_job_cond="  and d.job_no_prefix_num='".$job_number_id."' "; else $sub_job_cond="";
	}
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3)
	{
	if ($txt_order!='') $order_no="  and c.po_number='$txt_order'"; else $order_no="";
		$jobdata=($job_number_id )? " and d.job_no_prefix_num='".$job_number_id ."'" : '';
	}
	if ($color=="") $color_name=""; else $color_name="  and g.color_name='$color'";
	//echo $order_no;die;
	if ($ext_num=="") $ext_no=""; else $ext_no="  and a.extention_no=$ext_num ";
	if(trim($year)!=0) $year_cond=" $year_field_by=$year"; else $year_cond="";
	
	if($txt_date_from && $txt_date_to)
	{
		if($db_type==0)
		{
			$date_from=change_date_format($txt_date_from,'yyyy-mm-dd');
			$date_to=change_date_format($txt_date_to,'yyyy-mm-dd');
			$dates_com=" and  f.process_end_date BETWEEN '$date_from' AND '$date_to' ";
		}
		elseif($db_type==2)
		{
			$date_from=change_date_format($txt_date_from,'','',1);
			$date_to=change_date_format($txt_date_to,'','',1);
			$dates_com="and  f.process_end_date BETWEEN '$date_from' AND '$date_to'";
		}
	}
	$yarn_lot_arr=array();
	if($db_type==0)
	{
		$yarn_lot_data=sql_select("select b.po_breakdown_id, a.prod_id, group_concat(distinct(a.yarn_lot)) as yarn_lot from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.entry_form in(2,22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.yarn_lot!=''  group by a.prod_id, b.po_breakdown_id");
	}
	else if($db_type==2)
	{
		$yarn_lot_data=sql_select("select b.po_breakdown_id, a.prod_id, LISTAGG(CAST(a.yarn_lot AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY a.yarn_lot)  as yarn_lot from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.entry_form in(2,22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.yarn_lot!='0' group by a.prod_id, b.po_breakdown_id");
	}
	foreach($yarn_lot_data as $rows)
	{
		$yarn_lot=explode(",",$rows[csf('yarn_lot')]);
		$yarn_lot_arr[$rows['prod_id']][$rows['po_breakdown_id']]=implode(",",array_unique($yarn_lot));
	}
		//print_r($yarn_lot_arr);
	$load_hr=array();
	$load_min=array();
	$load_date=array();
	$water_flow_arr=array();
	$load_time_data=sql_select("select batch_id,water_flow_meter,batch_no,load_unload_id,process_end_date,end_hours,end_minutes from pro_fab_subprocess where load_unload_id=1 and entry_form=35 and company_id=$company and status_active=1  and is_deleted=0 ");
	foreach($load_time_data as $row_time)// for Loading time
	{
		$load_hr[$row_time[csf('batch_id')]]=$row_time[csf('end_hours')];
		$load_min[$row_time[csf('batch_id')]]=$row_time[csf('end_minutes')];
		$load_date[$row_time[csf('batch_id')]]=$row_time[csf('process_end_date')];
		$water_flow_arr[$row_time[csf('batch_id')]]=$row_time[csf('water_flow_meter')];
	}
	$subcon_load_hr=array();
	$subcon_load_min=array();
	$subcon_load_date=array();
	$subcon_water_flow_arr=array();
	$subcon_load_time_data=sql_select("select batch_id,water_flow_meter,batch_no,load_unload_id,process_end_date,end_hours,end_minutes from pro_fab_subprocess where load_unload_id=1 and entry_form=38 and company_id=$company and status_active=1  and is_deleted=0 ");
	foreach($subcon_load_time_data as $row_time)// for Loading time
	{
		$subcon_load_hr[$row_time[csf('batch_id')]]=$row_time[csf('end_hours')];
		$subcon_load_min[$row_time[csf('batch_id')]]=$row_time[csf('end_minutes')];
		$subcon_load_date[$row_time[csf('batch_id')]]=$row_time[csf('process_end_date')];
		$subcon_water_flow_arr[$row_time[csf('batch_id')]]=$row_time[csf('water_flow_meter')];
	}
	$subcon_unload_hr=array();
	$subcon_unload_min=array();
	$subcon_unload_date=array();
	$subcon_unload_time_data=sql_select("select batch_id,batch_no,load_unload_id,production_date,end_hours,end_minutes from pro_fab_subprocess where load_unload_id=2 and entry_form=38 and company_id=$company and status_active=1  and is_deleted=0 ");
	foreach($subcon_load_time_data as $row_time)// for Loading time
	{
	$subcon_unload_hr[$row_time[csf('batch_id')]]=$row_time[csf('end_hours')];
	$subcon_unload_min[$row_time[csf('batch_id')]]=$row_time[csf('end_minutes')];
	$subcon_unload_time_data[$row_time[csf('batch_id')]]=$row_time[csf('production_date')];
	}
	//var_dump($load_hr);
	
	$m_capacity=array();
	$unload_min=array();
	$machine_arr=return_library_array( "select id,$field_concat from  lib_machine_name",'id','machine_name');
	$machine_capacity_data=sql_select("select id,prod_capacity as m_capacity  from lib_machine_name where status_active=1  and is_deleted=0 ");
	foreach($machine_capacity_data as $capacity)// for Un-Loading time
	{
		$m_capacity[$capacity[csf('id')]]=$capacity[csf('m_capacity')];
	}
	
	$sql_batch_id=sql_select("select batch_id from  pro_fab_subprocess where entry_form=35 and load_unload_id=2 and status_active=1 and is_deleted=0");
	$i=1;
	foreach($sql_batch_id as $row_batch)
	{
		if($i!=1) $batch_id.=",";	
		$batch_id.=$row_batch[csf('batch_id')];	
		
		$i++;
	}//echo $batch_id;die;
	$sub_sql_batch_id=sql_select("select batch_id from  pro_fab_subprocess where entry_form=38 and load_unload_id=2 and status_active=1 and is_deleted=0");
	$k=1;
	foreach($sub_sql_batch_id as $row_batch)
	{
		if($k!=1) $sub_batch_id.=",";	
		$sub_batch_id.=$row_batch[csf('batch_id')];	
		
		$k++;
	}
	if($batch_id=="") $batch_id=0;
	if($sub_batch_id=="") $sub_batch_id=0;
	$group_by=str_replace("'",'',$cbo_group_by);
	if($group_by==1)
	{
		$order_by="order by f.floor_id";
	}
	else if($group_by==2)
	{
		$order_by="order by f.shift_name";
	}
	else
	{
		$order_by="order by a.batch_no";
	}
	if($db_type==0)
	{
		if($cbo_type==1)//  For Dyeing WIP
		{
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
				$sql="select a.company_id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against, SUM(b.batch_qnty) AS batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, group_concat( distinct c.po_number ) AS po_number, c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.remarks from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g	where a.company_id=$company $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $machine_cond $floor_id_cond and g.id=a.color_id and a.entry_form=0 and a.id=b.mst_id and f.batch_id=a.id and f.entry_form=35 and f.load_unload_id=1 and a.batch_against in(1,2,3) and a.id not in ($batch_id) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id order by a.batch_no ";
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
				$sql_subcon="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat(distinct c.order_no) AS po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=1 and a.batch_against in(0) and a.id not in ($sub_batch_id) and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $result_name_cond $machine_cond $floor_id_cond GROUP BY a.id, a.batch_no, a.company_id, d.party_id, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.subcon_job, d.job_no_prefix_num, d.party_id, f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.result, f.remarks ";
			}
		}
		else if($cbo_type==2)//  For Order Wise Dyeing Production
		{
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
				$sql="select a.batch_no,a.id, a.batch_weight, a.color_id, a.extention_no, SUM(b.batch_qnty) AS batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, group_concat( distinct c.po_number) AS po_number, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result  from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(1,2) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 
				group by a.batch_no, a.batch_weight, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
			 $sql_subcon="select a.batch_no,a.id, a.batch_weight, a.color_id, a.extention_no, SUM(b.batch_qnty) AS sub_batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, group_concat(c.order_no) AS po_number, d.job_no_prefix_num, d.party_id as buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result from pro_batch_create_dtls b, subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=2 and a.batch_against in(1,2)  and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond   $suborder_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond GROUP BY a.batch_no, a.batch_weight, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.party_id , f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) // Batch Against- Sample 
			{
				$sql_sam="select a.batch_no,a.id, a.batch_weight, a.color_id, a.extention_no, SUM(b.batch_qnty) AS batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, group_concat( distinct c.po_number) AS po_number, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result  from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(3) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 
				group by a.batch_no, a.batch_weight, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
		}
		else if($cbo_type==3)//  For Daily Right First Time 
		{
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
			$sql="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat( distinct c.po_number ) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description order by a.batch_no ";
			$sql_ltb="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat( distinct c.po_number ) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.ltb_btb_id=2 and f.result in(1,2,3,4,5) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description order by a.batch_no";
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
		  $sql_subcon="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat(distinct c.order_no) AS po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.production_date as process_end_date,f.process_end_date as production_date,f.ltb_btb_id,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id in(2) and a.batch_against in(1) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1  and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $result_name_cond $shift_name_cond $machine_cond $floor_id_cond GROUP BY a.id,a.batch_no,a.company_id, d.party_id,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,b.item_description,b.po_id,b.prod_id,b.width_dia_type,d.subcon_job,d.job_no_prefix_num,d.party_id,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks ";
		 
		 $sql_subcon_ltb="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat(distinct c.order_no) as po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.ltb_btb_id,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b, subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id in(2)   and a.batch_against in(1) and f.result in(1,2,3,4,5) and f.ltb_btb_id=2 and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $result_name_cond $shift_name_cond $machine_cond $floor_id_cond GROUP BY a.id,a.batch_no,a.company_id, d.party_id,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,b.item_description,b.po_id,b.prod_id,b.width_dia_type,d.subcon_job,d.job_no_prefix_num,d.party_id,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks,f.ltb_btb_id ";
			}
			
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) // Sample Production
			{
			$sql_btb_sam="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat( distinct c.po_number ) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description order by a.batch_no ";
			$sql_ltb_sam="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat( distinct c.po_number ) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.ltb_btb_id=2 and f.result in(1,2,3,4,5) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description order by a.batch_no";
			}
		}
		else if($cbo_type==4)//  For Daily Dyeing Reprocess Summary
		{
			$sql="select a.company_id, a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,group_concat( distinct c.po_number ) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g
	where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $result_name_cond $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2  and a.extention_no!=0 and a.batch_against in(2) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description order by a.batch_no ";
		}
	}
	else if($db_type==2)// Oracle start here
	{
		if($cbo_type==1)//  For Dyeing WIP
		{
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
			$wip_batch_id_arr=array_chunk(array_unique(explode(",",$batch_id)),999);
			$sql="select a.company_id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type, LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a, pro_fab_subprocess f,lib_color g	where a.company_id=$company $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $machine_cond $floor_id_cond and g.id=a.color_id and a.entry_form=0 and a.id=b.mst_id and f.batch_id=a.id and f.entry_form=35 and f.load_unload_id=1 and a.batch_against in(1,2,3)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 ";
			 $p=1;
			foreach($wip_batch_id_arr as $row_w)
			{
				if($p==1) $sql .="and (a.id not in(".implode(',',$row_w).")"; else  $sql .=" OR a.id not in(".implode(',',$row_w).")";
				$p++;
			}
			$sql .=")";
			$sql .=" GROUP BY b.id,a.company_id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.item_description, b.po_id, b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.remarks order by a.batch_no "; 
			//echo $sql ;
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
			$subwip_batch_id_arr=array_chunk(array_unique(explode(",",$sub_batch_id)),999);

			 $sql_subcon="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.order_no AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.order_no) AS po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=1 and a.batch_against in(1,2)  and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name  $machine_cond $floor_id_cond ";
			 $p=1;
			foreach($subwip_batch_id_arr as $subrow)
			{
				if($p==1) $sql_subcon .="and (a.id not in(".implode(',',$subrow).")"; else  $sql .=" OR a.id not in(".implode(',',$subrow).")";
				$p++;
			}
			$sql_subcon .=")";
			$sql_subcon .=" GROUP BY a.id,a.batch_no,a.company_id, d.party_id,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,b.item_description,b.po_id,b.prod_id,b.width_dia_type,d.subcon_job,d.job_no_prefix_num,d.party_id,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks ";
			//echo $sql_subcon ; 
			}
		}
		else if($cbo_type==2)//   For Order Wise Dyeing Production
		{
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
				 $sql="select a.batch_no, a.batch_weight,a.id, a.color_id, a.extention_no, SUM(b.batch_qnty) AS batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $result_name_cond $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(1,2) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 
			 GROUP BY a.batch_no, a.batch_weight,a.id, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
				$sql_subcon="select a.batch_no,a.id, a.batch_weight, a.color_id, a.extention_no, SUM(b.batch_qnty) AS sub_batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, LISTAGG(CAST(c.order_no AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.order_no) AS po_number, d.job_no_prefix_num, d.party_id as buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result from pro_batch_create_dtls b, subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=2 and a.batch_against in(1,2)  and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num  $sub_buyer_cond $suborder_no  $result_name_cond $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond 
				GROUP BY a.batch_no, a.id,a.batch_weight, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.party_id, f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
			
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) // Sample Production
			{
				 $sql_sam="select a.batch_no, a.batch_weight,a.id, a.color_id, a.extention_no, SUM(b.batch_qnty) AS batch_qnty, b.item_description, b.po_id, b.prod_id, b.width_dia_type, LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date as process_end_date,f.process_end_date as production_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $result_name_cond $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(3) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 
			 GROUP BY a.batch_no, a.batch_weight,a.id, a.color_id, a.extention_no, b.item_description, b.po_id, b.prod_id, b.width_dia_type, d.job_no_prefix_num, d.buyer_name, f.shift_name, f.production_date,f.process_end_date, f.end_hours, f.floor_id, f.water_flow_meter, f.end_minutes, f.machine_id, f.load_unload_id, f.result $order_by";
			}
		}
		else if($cbo_type==3)//  For Daily Right First Time 
		{
			
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
			{
			$sql="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date,f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ";
			$sql_ltb="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.ltb_btb_id=2 and f.result in(1,2,3,4,5) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date,f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no";
			}
	
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
			{
		  $sql_subcon="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.order_no AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.order_no)  AS po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.production_date as process_end_date,f.process_end_date as production_date,f.ltb_btb_id,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id in(2) and a.batch_against in(1) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1  and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $result_name_cond $shift_name_cond $machine_cond $floor_id_cond GROUP BY a.id,a.batch_no,a.company_id, d.party_id,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,b.item_description,b.po_id,b.prod_id,b.width_dia_type,d.subcon_job,d.job_no_prefix_num,d.party_id,f.production_date,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks ";
		 
		 $sql_subcon_ltb="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,d.party_id as buyer_name, SUM(b.batch_qnty) AS sub_batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.order_no AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.order_no) as po_number,d.subcon_job,d.job_no_prefix_num,d.party_id,f.ltb_btb_id,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks from pro_batch_create_dtls b, subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id in(2) and a.batch_against in(1) and f.result in(1,2,3,4,5)  and f.ltb_btb_id=2 and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $result_name_cond $shift_name_cond $machine_cond $floor_id_cond GROUP BY a.id,a.batch_no,a.company_id, d.party_id,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,b.item_description,b.po_id,b.prod_id,b.width_dia_type,d.subcon_job,d.job_no_prefix_num,d.party_id,f.production_date,f.process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks,f.ltb_btb_id ";
			}
			
			if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) // For Sample Production
			{
			 $sql_btb_sam="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.result in(1,2,3,4,5) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date,f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ";
			$sql_ltb_sam="select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.ltb_btb_id=2 and f.result in(1,2,3,4,5) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date,f.process_end_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no";
			}
		}
		else if($cbo_type==4)//  For Daily Dyeing Reprocess Summary
		{
			$sql="select a.company_id, a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.process_end_date as production_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g
	where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name  $result_name_cond $shift_name_cond $machine_cond $floor_id_cond and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2  and a.extention_no!=0 and a.batch_against in(2) and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date,f.process_end_date,f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.result, f.remarks  order by a.batch_no ";
		}	
	}
	//$batchdata=sql_select($sql);
		//echo $sql_subcon; die;sql_subcon_ltb
	if($cbo_type==3) // For RFT
	{
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
		{
			$sql_subcon_data_ltb=sql_select($sql_subcon_ltb);
			$sql_subcon_data_btb=sql_select($sql_subcon);
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
		{
			//$batchdata=sql_select($sql);
			$batchdata_ltb=sql_select($sql_ltb);
			$batchdata=sql_select($sql);
		}
		
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3)
		{
			//$batchdata=sql_select($sql);
			$batchdata_ltb_sam=sql_select($sql_ltb_sam);
			$batchdata_btb_sam=sql_select($sql_btb_sam);
		}
	}
	if($cbo_type==2) // Dyeing Production
	{
		
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
		{
			//echo $sql;
			$batchdata=sql_select($sql);
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
		{
			//echo $sql_subcon;
			$sql_subcon_data=sql_select($sql_subcon);
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) //Batch Aganist - Sample
		{
			//echo $sql_sam;
			$batchdata_sam=sql_select($sql_sam);
		}
	//print_r($sql_subcon_data);
	}
	if($cbo_type==1)
	{
		
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
		{
			$batchdata=sql_select($sql);
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
		{
			//echo $sql_subcon.'xdf';
			$sql_subcon_data=sql_select($sql_subcon);
		}
	//print_r($sql_subcon_data);
	}
	if($cbo_type==4)
	{
		$batchdata=sql_select($sql);
		/*if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
		{
			$batchdata=sql_select($sql);
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
		{
			//echo $sql_subcon.'xdf';
			$sql_subcon_data=sql_select($sql_subcon);
		}*/
	//print_r($sql_subcon_data);
	}
	
	ob_start();
	if($cbo_type==1)//Dyeing WIP Start
	{
	?>
	<div>
	<fieldset style="width:1110px;">
	<div  align="center"> <strong> <? echo $company_library[$company]; ?> </strong><br><strong> Dyeing WIP </strong> </div>
    <div>
    <? 
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
	{
		
	if (count($batchdata)>0)
	{
	?>
     <div align="left"> <b>Self batch </b></div>
	 <table class="rpt_table" width="1130" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<thead>
				<tr>
					<th width="30">SL</th>
					<th width="80">M/C No</th>
					<th width="100">Buyer</th>
					<th width="80">Job</th>
					<th width="90">PO No</th>
					<th width="100">Fabrics Type</th>
					<th width="70">Dia/Width Type</th>
					<th width="80">Color Name</th>
					<th width="90">Batch No</th>
					<th width="40">Ext. No</th>
					<th width="80">Dyeing Qty.</th>
					<th width="60">Lot No</th>
					<th width="100">Loading Date & Time</th>
					<th>Reprocess</th>
				</tr>
			</thead>
	</table>
	<div style=" max-height:360px; width:1140px; overflow-y:scroll;" id="scroll_body">
	<table class="rpt_table" id="table_body" width="1110" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	<tbody>
				<? 
				$i=1;
				$f=0;
				$btq=0;
				$batch_chk_arr=array();
				foreach($batchdata as $batch)
				{ 
				if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				$order_id=$batch[csf('po_id')];
				$color_id=$batch[csf('color_id')];
				$desc=explode(",",$batch[csf('item_description')]); 
				$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i; ?>">
					<? if (!in_array($batch[csf('batch_no')],$batch_chk_arr) )
							{ $f++;
								?>
					<td width="30"><? echo $f; ?></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? //echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
						<?	
						$batch_chk_arr[]=$batch[csf('batch_no')];
							} 
							else
							   { ?>
					<td width="30"><? //echo $sl; ?></td>
					<td  align="center" width="80"><p><? //echo $machine_id; ?></p></td>
					<td  width="100"><p><? //echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? //echo $color_library[$batch[csf('color_id')]]; ?>"><p><? //echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td width="90"><p><? //echo $batch[csf('po_number')]; ?></p></td>
							<? }
							?>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="70" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
					<td  align="center" width="40" title="<? echo $batch[csf('extention_no')]; ?>"><p><? echo $batch[csf('extention_no')]; ?></p></td>
					<td align="right" width="80"   title="<? echo $batch[csf('batch_qnty')];  ?>"><? echo number_format($batch[csf('batch_qnty')],2);  ?></td>
					<td align="left" width="60" title="<? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?>"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
					<td width="100"><p><?   echo  ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')] == '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?></p></td>
				  
					<td align="center"  title="<? if($batch[csf('batch_against')]==2) echo $batch_against[$batch[csf('batch_against')]]; ?>"><?  if($batch[csf('batch_against')]==2) echo $batch_against[$batch[csf('batch_against')]];?> &nbsp;</td>
				</tr>
	<? 
	$i++;
	$btq+=$batch[csf('batch_qnty')];
	} //batchdata froeach
	 ?>
	</tbody>
	</table>
	 <table class="rpt_table" width="1110" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<tfoot>
				<tr>
					<th width="30">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="70">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="130" colspan="" align="right">Total</th>
					<th width="80"><? echo number_format($btq,2); ?></th>
					<th width="60">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th>&nbsp;</th>
				</tr>
			</tfoot>
	</table>
	</div>
    <br/>
     <? 
	}
	
	}
	if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2) 
	{
		if(count($sql_subcon_data)>0)
		{
		?>
		<div align="left"> <b>SubCon batch </b></div>
			 <table class="rpt_table" width="1130" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
				<thead>
					<tr>
						<th width="30">SL</th>
						<th width="80">M/C No</th>
						<th width="100">Buyer</th>
						<th width="80">Job</th>
						<th width="90">PO No</th>
						<th width="100">Fabrics Type</th>
						<th width="70">Dia/Width Type</th>
						<th width="80">Color Name</th>
						<th width="90">Batch No</th>
						<th width="40">Ext. No</th>
						<th width="80">Dyeing Qty.</th>
						<th width="60">Lot No</th>
						<th width="100">Loading Date & Time</th>
						<th  width="">Reprocess</th>
					</tr>
				</thead>
			</table>
		<div style=" max-height:360px; width:1140px; overflow-y:scroll;" id="scroll_body">
		<table class="rpt_table" id="table_body2" width="1110" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
		<tbody>
					<? 
					$m=1;
					$n=0;
					$sub_btq=0;
					$subbatch_chk_arr=array();
					foreach($sql_subcon_data as $batch)
					{ 
					if ($m%2==0) $subbgcolor="#E9F3FF"; else $subbgcolor="#FFFFFF";
					$order_id=$batch[csf('po_id')];
					$color_id=$batch[csf('color_id')];
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>
					<tr bgcolor="<? echo $subbgcolor; ?>" onclick="change_color('tr_<? echo $m; ?>','<? echo $subbgcolor;?>')" id="tr_<? echo $m; ?>">
						<? if (!in_array($batch[csf('batch_no')],$subbatch_chk_arr) )
								{ $n++;
									?>
						<td width="30"><? echo $n; ?></td>
						<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
						<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
						<td  width="80" title="<? //echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
						<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
							<?	
							$subbatch_chk_arr[]=$batch[csf('batch_no')];
								} 
								else
								   { ?>
						<td width="30"><? //echo $sl; ?></td>
						<td  align="center" width="80"><p><? //echo $machine_id; ?></p></td>
						<td  width="100"><p><? //echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
						<td  width="80" title="<? //echo $color_library[$batch[csf('color_id')]]; ?>"><p><? //echo $color_library[$batch[csf('color_id')]]; ?></p></td>
						<td width="90"><p><? //echo $batch[csf('po_number')]; ?></p></td>
								<? }
								?>
						<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
						<td  width="70" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
						<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
						<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
						<td  align="center" width="40" title="<? echo $batch[csf('extention_no')]; ?>"><p><? echo $batch[csf('extention_no')]; ?></p></td>
						<td align="right" width="80"   title="<? echo $batch[csf('sub_batch_qnty')];  ?>"><? echo number_format($batch[csf('sub_batch_qnty')],2);  ?></td>
						<td align="left" width="60" title="<? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?>"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
						<td width="100"><p><?  echo  ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')] == '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?></p></td>
					  
						<td align="center"  title="<? if($batch[csf('batch_against')]==2) echo $batch_against[$batch[csf('batch_against')]]; ?>"><?  if($batch[csf('batch_against')]==2) echo $batch_against[$batch[csf('batch_against')]];?> &nbsp;</td>
					</tr>
		<? 
		$m++;
		$sub_btq+=$batch[csf('sub_batch_qnty')];
		} //batchdata froeach
		 ?>
		</tbody>
		</table>
		 <table class="rpt_table" width="1110" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
				<tfoot>
					<tr>
						<th width="30">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="90">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="90">&nbsp;</th>
						<th width="40">Total</th>
						<th width="80"><? echo number_format($sub_btq,2); ?></th>
						<th width="60">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th>&nbsp;</th>
					</tr>
				</tfoot>
		</table>
		</div>
		</div>
		 <?
		}
	}
	?>
	</fieldset>
	</div>
	<?
	}
	else if($cbo_type==2) //  Dyeing Production
	{
		?>
		<div>
		<fieldset style="width:1350px;">
		<div align="center"><strong> <? echo $company_library[$company]; ?> </strong><br> <strong> Daily Dyeing Production </strong><br>
		<?
			//echo  change_date_format($date_from).' '.To.' '.change_date_format($date_to);
			echo  ($date_from == '0000-00-00' || $date_from == '' ? '' : change_date_format($date_from)).' To ';echo  ($date_to == '0000-00-00' || $date_to == '' ? '' : change_date_format($date_to));
			?>
		 </div>
		 <?  
		 if ($cbo_result_name==1 || $cbo_result_name==0)
		 { 
		 ?>
		 <div>
			<table cellpadding="0"  width="1310" cellspacing="0" align="center" >
				 <tr>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="4">Self Batch (Shade Match)</th>
								</tr>
								<tr>
									<th>SL </th> 
									<th>Buyer </th>
									<th>Batch Total</th>
									<th>%</th>
								</tr>
							</thead>
							<tbody>
							<?
							if ($cbo_result_name==0 || $cbo_result_name==1) $result_name_cond_summary=" and f.result=1"; else $result_name_cond_summary=" ";
							if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1 || str_replace("'",'',$cbo_batch_type)==3)
							{
							$sql="select d.buyer_name, SUM(b.batch_qnty) AS batch_qnty from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(1,2,3)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond  $result_name_cond_summary GROUP BY d.buyer_name ";
							$sql_data=sql_select($sql);
							}
							
							$party_batch_arr=array(); 
							foreach($sql_data as $row)
							{
								$party_batch_arr[$row[csf('buyer_name')]]['qty']=$row[csf('batch_qnty')];
								$party_batch_arr[$row[csf('buyer_name')]]['buyer']=$row[csf('buyer_name')];
								$tot_batch_qty+=$row[csf('batch_qnty')];
							}
							$k=1;
							foreach($party_batch_arr as $key=>$val)
							{
								if ($k%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								?>
								  <tr bgcolor="<? echo $bgcolor; ?>" style="cursor:pointer;">
									  <td><? echo $k; ?></td>
									  <td><? echo $buyer_arr[$key] ?></td>
									  <td align="right"><? echo number_format($party_batch_arr[$key]['qty'],2,'.',''); $total_batch_qty+=$party_batch_arr[$key]['qty']; ?></td>
									  <td align="right"><? $batch_per=($party_batch_arr[$key]['qty']/$tot_batch_qty)*100; echo number_format($batch_per,2,'.','').'%'; ?></td>
								  </tr>
							<?
							$tot_batch_per+=$batch_per;
							$k++;
							}
							?>
							</tbody>
							<tfoot>
								<tr> 
									<th colspan="2" align="right">Total </th>
									<th align="left"><b><? echo number_format($total_batch_qty,2,'.','');?></b> </th>
									<th align="right"><? echo number_format($tot_batch_per,2,'.','').'%'; ?></th>
								</tr>
							</tfoot>
						</table>
					 </td>
					 <td width="50"></td>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="4">SubContact Batch (Shade Match)</th>
								</tr>
								<tr>
									<th>SL </th> 
									<th>Buyer </th>
									<th>Batch Total</th>
									<th>%</th>
								</tr>
							</thead>
							<tbody>
							<?
							//echo $batch_type=str_replace("'",'',$cbo_batch_type);
							if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
							{
						   $sql_sub="select d.party_id, SUM(b.batch_qnty) AS sub_batch_qnty from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=2 and a.batch_against in(1,2) and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond $result_name_cond_summary GROUP BY d.party_id ";
						   $sql_data_sub=sql_select($sql_sub);
							}
							$sub_party_batch_arr=array(); 
							foreach($sql_data_sub as $row)
							{
								$sub_party_batch_arr[$row[csf('party_id')]]['qty']=$row[csf('sub_batch_qnty')];
								$sub_party_batch_arr[$row[csf('party_id')]]['buyer']=$row[csf('party_id')];
								$tot_sub_batch_qty+=$row[csf('sub_batch_qnty')];
							}
							$p=1;
							foreach($sub_party_batch_arr as $id=>$sval)
							{
								if ($p%2==0) $bgcolor_sub="#E9F3FF"; else $bgcolor_sub="#FFFFFF";
								
								?>
								  <tr bgcolor="<? echo $bgcolor_sub; ?>" style="cursor:pointer;">
									  <td ><? echo $p; ?></td>
									  <td><? echo $buyer_arr[$id] ?></td>
									  <td align="right"><? echo number_format($sub_party_batch_arr[$id]['qty'],2,'.',''); $total_sub_batch_qty+=$sub_party_batch_arr[$id]['qty']; ?></td>
									  <td align="right"><? $batch_per_sub=($sub_party_batch_arr[$id]['qty']/$tot_sub_batch_qty)*100; echo number_format($batch_per_sub,2,'.','').'%'; ?></td>
								  </tr>
							<?
							$total_batch_per_sub+=$batch_per_sub;
							$p++;
							}
							?>
							</tbody>
							<tfoot>
								<tr> 
									<th colspan="2" align="right">Total </th>
									<th align="left"><b><? echo number_format($total_sub_batch_qty,2,'.','');?></b> </th>
									<th align="right"><? echo number_format($total_batch_per_sub,2,'.','').'%'; ?></th>
								</tr>
							</tfoot>
						</table>
					 </td>
					 <td width="50"></td>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="5">Summary Total(Shade Match)</th>
								</tr>
								<tr>
									<th>Self Batch</th>
									<th>SubCon Batch</th>
									<th>Total</th>
								</tr>
							</thead>
							<tbody>
								 <tr bgcolor="#FFFFFF"  style="cursor:pointer;">
									  <td width="30"><? echo $total_batch_qty; ?></td>
									  <td width="30"><? echo $total_sub_batch_qty; ?></td>
									  <td width="30"><?  echo $grand_total=$total_batch_qty+$total_sub_batch_qty; ?></td>
								  </tr>
								  <tr bgcolor="#E9F3FF"> 
								   <td><? 
									  echo number_format(($total_batch_qty/$grand_total)*100,2).'%'; ?></td>
									  <td><?  echo number_format(($total_sub_batch_qty/$grand_total)*100,2).'%'; ?></td>
									  <td><?  echo '100%'; ?></td>
								  </tr>
							</tbody>
						</table>
					 </td>
				 </tr>
			 </table>
		 </div>
		 <br />
		 <? 
		}
		 if ($cbo_result_name!=1 || $cbo_result_name==0)
		 {
		 ?>
		  <div>
			 <table cellpadding="0"  width="1310" cellspacing="0" align="center" >
				 <tr>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="4">Self Batch (Not Shade Match)</th>
								</tr>
								<tr>
									<th>SL </th> 
									<th>Buyer </th>
									<th>Batch Total</th>
									<th>%</th>
								</tr>
							</thead>
							<tbody>
							<?
							if ($cbo_result_name==0) $result_name_cond_summary_not=" and f.result!=1"; else $result_name_cond_summary_not="  and f.result='".$cbo_result_name."' ";
							if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1 || str_replace("'",'',$cbo_batch_type)==3)
							{
							$sql_not="select d.buyer_name, SUM(b.batch_qnty) AS batch_qnty from pro_batch_create_dtls b, wo_po_break_down c, wo_po_details_master d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=0 and  g.id=a.color_id and a.id=b.mst_id and f.entry_form=35 and f.load_unload_id=2 and a.batch_against in(1,2,3)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond $result_name_cond_summary_not GROUP BY d.buyer_name ";
							$sql_data_not=sql_select($sql_not);
							}
							
							$party_batch_arr_not=array(); 
							foreach($sql_data_not as $row)
							{
								$party_batch_arr_not[$row[csf('buyer_name')]]['qty']=$row[csf('batch_qnty')];
								$party_batch_arr_not[$row[csf('buyer_name')]]['buyer']=$row[csf('buyer_name')];
								$tot_batch_qty_not+=$row[csf('batch_qnty')];
							}
							$k=1;
							foreach($party_batch_arr_not as $key=>$val)
							{
								if ($k%2==0) $bgcolor_not="#E9F3FF"; else $bgcolor_not="#FFFFFF";
								?>
								  <tr bgcolor="<? echo $bgcolor_not; ?>" style="cursor:pointer;">
									  <td><? echo $k; ?></td>
									  <td><? echo $buyer_arr[$key] ?></td>
									  <td align="right"><? echo number_format($party_batch_arr_not[$key]['qty'],2,'.',''); $total_batch_qty_not+=$party_batch_arr_not[$key]['qty']; ?></td>                          <td align="right"><? $batch_per_not=($party_batch_arr_not[$key]['qty']/$tot_batch_qty_not)*100; echo number_format($batch_per,2,'.','').'%'; ?></td>                      	</tr>
							<?
							$total_batch_per_not+=$batch_per_not;
							$k++;
							
							}
							?>
							</tbody>
							<tfoot>
								<tr> 
									<th colspan="2" align="right">Total </th>
									<th align="left"><b><? echo number_format($total_batch_qty_not,2,'.','');?></b> </th>
									<th align="right"><? echo number_format($total_batch_per_not,2,'.','').'%'; ?></th>
								</tr>
							</tfoot>
						</table>
					 </td>
					 <td width="50"></td>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="4">SubContact Batch (Not Shade Match)</th>
								</tr>
								<tr>
									<th>SL </th> 
									<th>Buyer </th>
									<th>Batch Total</th>
									<th>%</th>
								</tr>
							</thead>
							<tbody>
							<?
							if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)
							{
						   $sql_sub_not="select d.party_id, SUM(b.batch_qnty) AS sub_batch_qnty from pro_batch_create_dtls b,  subcon_ord_dtls c, subcon_ord_mst d, pro_batch_create_mst a, pro_fab_subprocess f, lib_color g where a.company_id=$company and f.batch_id=a.id and a.entry_form=36 and g.id=a.color_id and a.id=b.mst_id and f.entry_form=38 and f.load_unload_id=2 and a.batch_against in(1,2) and b.po_id=c.id and d.subcon_job=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $dates_com $sub_job_cond $batch_num $sub_buyer_cond $suborder_no $year_cond $color_name $shift_name_cond $machine_cond $floor_id_cond $result_name_cond_summary_not GROUP BY d.party_id ";
						   $sql_data_sub_not=sql_select($sql_sub_not);
							}
							
							
							$sub_party_batch_arr_not=array(); 
							foreach($sql_data_sub_not as $row)
							{
								$sub_party_batch_arr_not[$row[csf('party_id')]]['qty']=$row[csf('sub_batch_qnty')];
								$sub_party_batch_arr_not[$row[csf('party_id')]]['buyer']=$row[csf('party_id')];
								$tot_sub_batch_qty_not+=$row[csf('sub_batch_qnty')];
							}
							$p=1;
							foreach($sub_party_batch_arr_not as $id=>$sval)
							{
								if ($p%2==0) $bgcolor_sub_not="#E9F3FF"; else $bgcolor_sub_not="#FFFFFF";
								
								?>
								  <tr bgcolor="<? echo $bgcolor_sub_not; ?>" style="cursor:pointer;">
									  <td ><? echo $p; ?></td>
									  <td><? echo $buyer_arr[$id] ?></td>
									  <td align="right"><? echo number_format($sub_party_batch_arr_not[$id]['qty'],2,'.',''); $total_sub_batch_qty_not+=$sub_party_batch_arr_not[$id]['qty']; ?></td>
									  <td align="right"><? $batch_per_sub_not=($sub_party_batch_arr_not[$id]['qty']/$tot_sub_batch_qty_not)*100; echo number_format($batch_per_sub,2,'.','').'%'; ?></td>
								  </tr>
							<?
							$total_batch_per_sub_not+=$batch_per_sub;
							$p++;
							}
							?>
							</tbody>
							<tfoot>
								<tr> 
									<th colspan="2" align="right">Total </th>
									<th align="left"><b><? echo number_format($total_sub_batch_qty_not,2,'.','');?></b> </th>
									<th align="right"><? echo number_format($total_batch_per_sub_not,2,'.','').'%'; ?></th>
								</tr>
							</tfoot>
						</table>
					 </td>
					 <td width="50"></td>
					 <td width="400">
						 <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
							<thead>
								<tr>
									<th colspan="5">Summary Total( Not Shade Match)</th>
								</tr>
								<tr>
									<th>Self Batch</th>
									<th>SubCon Batch</th>
									<th>Total</th>
								</tr>
							</thead>
							<tbody>
								 <tr bgcolor="#FFFFFF"  style="cursor:pointer;">
									  <td width="30"><? echo $total_batch_qty_not; ?></td>
									  <td width="30"><? echo $total_sub_batch_qty_not; ?></td>
									  <td width="30"><?  echo $grand_total_not=$total_batch_qty_not+$total_sub_batch_qty_not; ?></td>
								  </tr>
								  <tr bgcolor="#E9F3FF"> 
								   <td><? 
									  echo number_format(($total_batch_qty_not/$grand_total_not)*100,2).'%'; ?></td>
									  <td><?  echo number_format(($total_sub_batch_qty_not/$grand_total_not)*100,2).'%'; ?></td>
									  <td><?  echo '100%'; ?></td>
								  </tr>
							</tbody>
						</table>
					 </td>
				 </tr>
			 </table>
		 </div>
		 <br/>
		 <?
		 }
		 if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1)
		 {
			if (count($batchdata)>0)
			{
				$group_by=str_replace("'",'',$cbo_group_by);

			 ?>
			 <div align="left">
			 <div> <b>Self batch </b></div>
			 <table class="rpt_table" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                <thead>
                    <tr>
                        <th width="30">SL</th>
                        <th width="80">Prod. Date</th>
                        <th width="80">M/C No</th>
                        <? if($group_by==2 || $group_by==0){ ?>
                        <th width="80">Floor</th>  
                         <? } if($group_by==1 || $group_by==0){ ?> 
                        <th width="80">Shift Name</th>
                         <? } ?>
                        <th width="100">Buyer</th>
                        <th width="80">Job</th>
                        <th width="90">PO No</th>
                        <th width="100">Fabrics Type</th>
                        <th width="70">Dia/Width Type</th>
                        <th width="80">Color Name</th>
                        <th width="90">Batch No</th>
                        <th width="40">Extn. No</th>
                        <th width="70">Dyeing Qty.</th>
                        <th width="70">Water Cons.</th>
                        <th width="50">Lot No</th>
                        <th width="75">Load Date & Time</th>
                        <th width="75">UnLoad Date Time</th>
                        <th width="60">Time Used</th>
                        <th>Result</th>
                    </tr>
                </thead>
			</table>
			<div style=" max-height:350px; width:1570px; overflow-y:scroll;;" id="scroll_body">
            <table class="rpt_table" id="table_body" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                <tbody>
                <? 
                $i=1; $btq=0; $k=1;
                $batch_chk_arr=array(); $group_by_arr=array();
                foreach($batchdata as $batch)
				{ 
					if ($i%2==0)  $bgcolor_dyeing="#E9F3FF"; else $bgcolor_dyeing="#FFFFFF";
					if($group_by!=0)
					{
						if($group_by==1)
						{
							$group_value=$batch[csf('floor_id')];
							$group_name="Floor";
							$group_dtls_value=$floor_arr[$batch[csf('floor_id')]];
						}
						else if($group_by==2)
						{
							$group_value=$batch[csf('shift_name')];
							$group_name="Shift";
							$group_dtls_value=$shift_name[$batch[csf('shift_name')]];
						}
						if (!in_array($group_value,$group_by_arr) )
						{
							if($k!=1)
							{ 	
							?>
                                <tr class="tbl_bottom">
                                    <td width="30">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                     <? if($group_by==2 || $group_by==0){ ?>
                                    <td width="80">&nbsp;</td> 
                                     <? } if($group_by==1 || $group_by==0){ ?>  
                                    <td width="80">&nbsp;</td>
                                     <? } ?>
                                    <td width="100">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="90">&nbsp;</td>
                                    <td width="100">&nbsp;</td>
                                    <td width="70">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="130" colspan="2"><strong>Sub. Total : </strong></td>
                                    <td width="70"><? echo number_format($batch_qnty,2); ?></td>
                                    <td width="70"><? //echo number_format($btq,2); ?></td>
                                    <td width="50">&nbsp;</td>
                                    <td width="75">&nbsp;</td>
                                    <td width="75">&nbsp;</td>
                                    <td width="60">&nbsp;</td>
                                    <td>&nbsp;</td>
                                </tr>                                
								<?
								unset($batch_qnty);
							}
							?>
							<tr bgcolor="#EFEFEF">
								<td colspan="20" align="left" ><b><? echo $group_name; ?> : <? echo $group_dtls_value; ?></b></td>
							</tr>
							<?
							$group_by_arr[]=$group_value;            
							$k++;
						}					
					}
					
					
					$order_id=$batch[csf('po_id')];
					
					$batch_weight=$batch[csf('batch_weight')];
					$water_cons_unload=$batch[csf('water_flow_meter')];
					$water_cons_load=$water_flow_arr[$batch[csf('id')]];
					//echo $water_cons_load.'=='.$water_cons_unload;
					$water_cons_diff=($water_cons_load-$water_cons_unload)/$batch_weight*10;
					
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>
					<tr bgcolor="<? echo $bgcolor_dyeing; ?>"  id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor_dyeing; ?>')">
                        <td width="30"><? echo $i; ?></td>
                        <td width="80"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
                        <td align="center" width="80"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
                        <? if($group_by==2 || $group_by==0){ ?>
                        <td width="80"><p><? echo $floor_arr[$batch[csf('floor_id')]]; ?></p></td>
                        <? } if($group_by==1 || $group_by==0){ ?>
                        <td width="80"><p><? echo $shift_name[$batch[csf('shift_name')]]; ?></p></td>
                        <? } ?>
                        <td width="100"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
                        <td width="80"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
                        <td width="90"><p><? echo $po_number; ?></p></td>
                        <td width="100"><p><? echo $desc[0]; ?></p></td>
                        <td width="70"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
                        <td width="80"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
                        <td width="90"><p><? echo $batch[csf('batch_no')]; ?></p></td>
                        <td width="40"><p><? echo $batch[csf('extention_no')]; ?></p></td>
                        <td align="right" width="70"><? echo number_format($batch[csf('batch_qnty')],2);  ?></td>
                        <td align="right" width="70" ><? echo number_format($water_cons_diff,2);  ?></td>
                        <td width="50"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
                        <td width="75"><p><? $load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; echo  ($load_date[$batch[csf('id')]] == '0000-00-00' || $load_date[$batch[csf('id')]] == '' ? '' : change_date_format($load_date[$batch[csf('id')]])).' <br> '.$load_t;
						//echo $batch[csf('id')];
                        ?></p></td>
                        <td width="75"><p><? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]);
						echo  ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')] == '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];
						 //$unloadd=change_date_format($batch[csf('process_end_date')]).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];?></p></td>
                        <td align="center" width="60">
							<?     
                            $new_date_time_unload=($unload_date.' '.$unload_time.':'.'00');
                            $new_date_time_load=($load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
                            $total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
							//echo $new_date_time_unload.'=='.$new_date_time_load;
                            echo floor($total_time/60).":".$total_time%60;
                            //echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
                            ?>
                        </td>
                        <td align="center" title="<?  echo $dyeing_result[$batch[csf('result')]];   ?>"><p><? echo $dyeing_result[$batch[csf('result')]]; ?></p> </td>
					</tr>
					<? 
					$i++;
					$batch_qnty+=$batch[csf('batch_qnty')];
					$grand_total_batch_qty+=$batch[csf('batch_qnty')];
				} //batchdata froeach
				if($group_by!=0)
				{
			?>
                 <tr class="tbl_bottom">
                    <td width="30">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <? if($group_by==2 || $group_by==0){ ?>
                    <td width="80">&nbsp;</td> 
                    <? } if($group_by==1 || $group_by==0){ ?>  
                    <td width="80">&nbsp;</td>
                    <? } ?>
                    <td width="100">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="90">&nbsp;</td>
                    <td width="100">&nbsp;</td>
                    <td width="70">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="130" colspan="2"><strong>Sub. Total : </strong></td>
                    <td width="70"><? echo number_format($batch_qnty,2); ?></td>
                    <td width="70"><? //echo number_format($btq,2); ?></td>
                    <td width="50">&nbsp;</td>
                    <td width="75">&nbsp;</td>
                    <td width="75">&nbsp;</td>
                    <td width="60">&nbsp;</td>
                    <td>&nbsp;</td>
                </tr> 
			<? } ?>            
			</tbody>
            <tfoot>
                <tr>
                    <th width="30">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <? if($group_by==2 || $group_by==0){ ?>
                    <th width="80">&nbsp;</th> 
                    <? } if($group_by==1 || $group_by==0){ ?>  
                    <th width="80">&nbsp;</th>
                    <? } ?>
                    <th width="100">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="90">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="130" colspan="2"><strong>Grand Total : </strong></th>
                    <th width="70"><? echo number_format($grand_total_batch_qty,2); ?></th>
                    <th width="70"><? //echo number_format($btq,2); ?></th>
                    <th width="50">&nbsp;</th>
                    <th width="75">&nbsp;</th>
                    <th width="75">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th>&nbsp;</th>
                </tr>
            </tfoot>
        </table>
			</div>
			</div>
			<br/>
		<? }
		}
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2) 
		{
			if(count($sql_subcon_data)>0)
			{
		?>
		 <div align="left">
		  <div> <b> Subcon batch</b> </div>
		 <table class="rpt_table" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
				<thead>
					<tr>
						<th width="30">SL</th>
						<th width="80">Prod. Date</th>
						<th width="80">M/C No</th>
						<th width="80">Floor</th>
						<th width="80">Shift Name</th>
						<th width="100">Buyer</th>
						<th width="80">Job</th>
						<th width="90">PO No</th>
						<th width="100">Fabrics Type</th>
						<th width="70">Dia/Width Type</th>
						<th width="80">Color Name</th>
						<th width="90">Batch No</th>
						<th width="40">Extn. No</th>
						<th width="70">Dyeing Qty.</th>
						<th width="70">Water Cons.</th>
						<th width="50">Lot No</th>
						<th width="75">Load Date & Time</th>
						<th width="75">UnLoad Date Time</th>
						<th width="60">Time Used</th>
						<th>Result</th>
					</tr>
				</thead>
		</table>
		<div style=" max-height:350px; width:1570px; overflow-y:scroll;;" id="scroll_body">
		<table class="rpt_table" id="table_body2" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
		<tbody>
					<? 
					$i=1;
					$btq=0;
					$batch_chk_arr=array();
					foreach($sql_subcon_data as $batch)
					{ 
					if ($i%2==0)  
					$bgcolor_sub2="#E9F3FF";
					else
					$bgcolor_sub2="#FFFFFF";
					$order_id=$batch[csf('po_id')];
					$color_id=$batch[csf('color_id')];
					$batch_weight_sub=$batch[csf('batch_weight')];
					$water_cons_unload_sub=$batch[csf('water_flow_meter')];
					$water_cons_load_sub=$subcon_water_flow_arr[$batch[csf('id')]];
					//echo $water_cons_load.'=='.$water_cons_unload;
					$water_cons_diff_sub=($water_cons_load_sub-$water_cons_unload_sub)/$batch_weight_sub*10;
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					//echo $load_hr[$batch[csf('id')]].'ddddd';
					//echo $batch[csf('id')];
					?>
					<tr bgcolor="<? echo $bgcolor_sub2; ?>" id="trsub_<? echo $i; ?>" onclick="change_color('trsub_<? echo $i; ?>','<? echo $bgcolor; ?>')">
						<td width="30"><? echo $i; ?></td>
						<td width="80"><p><? echo ($batch[csf('production_date')] == '0000-00-00' || $batch[csf('production_date')] == '' ? '' : change_date_format($batch[csf('production_date')])); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
						<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
						<td  align="center" width="80" title="<? echo $floor_arr[$batch[csf('floor_id')]];  ?>"><p><? echo $floor_arr[$batch[csf('floor_id')]]; ?></p></td>
						<td  align="center" width="80" title="<? echo $shift_name[$batch[csf('shift_name')]];  ?>"><p><? echo $shift_name[$batch[csf('shift_name')]]; ?></p></td>
						<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
						<td  width="80" title="<? echo  $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
						<td  width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
						<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
						<td  width="70" title="<? echo  $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
						<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
						<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
						<td  align="center" width="40" title="<? echo $batch[csf('extention_no')]; ?>"><p><? echo $batch[csf('extention_no')]; ?></p></td>
						<td align="right" width="70" title="<? echo $batch[csf('batch_qnty')];  ?>"><? echo number_format($batch[csf('sub_batch_qnty')],2);  ?></td>
						<td align="right" width="70" title="<? echo number_format($water_cons_diff_sub,2);  ?>"><? echo number_format($water_cons_diff_sub,2);  ?></td>
						<td align="left" width="50" title="<? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?>"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
						<td width="75" title="<?  $sub_load_t=$subcon_load_hr[$batch[csf('id')]].':'.$subcon_load_min[$batch[csf('id')]];  echo ($subcon_load_date[$batch[csf('id')]] == '0000-00-00' || $subcon_load_date[$batch[csf('id')]]== '' ? '' : change_date_format($subcon_load_date[$batch[csf('id')]])).'  & '.$sub_load_t; ?>"><p><?   $sub_load_t=$subcon_load_hr[$batch[csf('id')]].':'.$subcon_load_min[$batch[csf('id')]]; echo  ($subcon_load_date[$batch[csf('id')]] == '0000-00-00' || $subcon_load_date[$batch[csf('id')]]== '' ? '' : change_date_format($subcon_load_date[$batch[csf('id')]])).' <br> '.$sub_load_t;
						 ?></p></td>
						<td width="75" title="<? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]); echo  $unloadd=change_date_format($batch[csf('process_end_date')]).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?>"><p><? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]); echo ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).' &amp;'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; // $unloadd=change_date_format($batch[csf('process_end_date')]).' &amp;'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];?></p></td>
						<td align="center" width="60">
					   <?     
					$new_date_time_unload=($unload_date.' '.$unload_time.':'.'00');
					$new_date_time_load=($subcon_load_date[$batch[csf('id')]].' '.$sub_load_t.':'.'00');
					$total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
					echo floor($total_time/60).":".$total_time%60;
					//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
							?>
						 </td>
						<td align="center" title="<?  echo $dyeing_result[$batch[csf('result')]];   ?>"><p><? echo $dyeing_result[$batch[csf('result')]]; ?></p> </td>
					</tr>
		<? 
		$i++;
		$btq_sub+=$batch[csf('sub_batch_qnty')];
		} //batchdata froeach
		 ?>
			</tbody>
		</table>
		<table class="rpt_table" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
				<tfoot>
					<tr>
						<th width="30">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="90">&nbsp;</th>
						<th width="100">&nbsp;</th>
						<th width="70">&nbsp;</th>
						<th width="80">&nbsp;</th>
						<th width="90">&nbsp;</th>
						<th width="40">Total</th>
						<th width="70"><? echo number_format($btq_sub,2); ?></th>
						<th width="70"><? //echo number_format($btq_sub,2); ?></th>
						<th width="50">&nbsp;</th>
						<th width="75">&nbsp;</th>
						<th width="75">&nbsp;</th>
						<th width="60">&nbsp;</th>
						<th>&nbsp;</th>
					</tr>
				</tfoot>
		</table>
		</div>
		</div>
		<?
		}
		} // Sub Cond End
		
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3) // Sample Production
		{
			if (count($batchdata_sam)>0)
			{
				$group_by=str_replace("'",'',$cbo_group_by);

			 ?>
			 <div align="left">
			 <div> <b>Sample Dyeing Production </b></div>
			 <table class="rpt_table" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                <thead>
                    <tr>
                        <th width="30">SL</th>
                        <th width="80">Prod. Date</th>
                        <th width="80">M/C No</th>
                        <? if($group_by==2 || $group_by==0){ ?>
                        <th width="80">Floor</th>  
                         <? } if($group_by==1 || $group_by==0){ ?> 
                        <th width="80">Shift Name</th>
                         <? } ?>
                        <th width="100">Buyer</th>
                        <th width="80">Job</th>
                        <th width="90">PO No</th>
                        <th width="100">Fabrics Type</th>
                        <th width="70">Dia/Width Type</th>
                        <th width="80">Color Name</th>
                        <th width="90">Batch No</th>
                        <th width="40">Extn. No</th>
                        <th width="70">Dyeing Qty.</th>
                        <th width="70">Water Cons.</th>
                        <th width="50">Lot No</th>
                        <th width="75">Load Date & Time</th>
                        <th width="75">UnLoad Date Time</th>
                        <th width="60">Time Used</th>
                        <th>Result</th>
                    </tr>
                </thead>
			</table>
			<div style=" max-height:350px; width:1570px; overflow-y:scroll;;" id="scroll_body">
            <table class="rpt_table" id="table_body" width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
                <tbody>
                <? 
                $i=1; $btq=0; $k=1;$grand_total_batch_qty_sam=0;$batch_qnty_sam=0;
                $batch_chk_arr=array(); $group_by_arr=array();
                foreach($batchdata_sam as $batch)
				{ 
					if ($i%2==0)  $bgcolor_dyeing="#E9F3FF"; else $bgcolor_dyeing="#FFFFFF";
					if($group_by!=0)
					{
						if($group_by==1)
						{
							$group_value=$batch[csf('floor_id')];
							$group_name="Floor";
							$group_dtls_value=$floor_arr[$batch[csf('floor_id')]];
						}
						else if($group_by==2)
						{
							$group_value=$batch[csf('shift_name')];
							$group_name="Shift";
							$group_dtls_value=$shift_name[$batch[csf('shift_name')]];
						}
						if (!in_array($group_value,$group_by_arr) )
						{
							if($k!=1)
							{ 	
							?>
                                <tr class="tbl_bottom">
                                    <td width="30">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                     <? if($group_by==2 || $group_by==0){ ?>
                                    <td width="80">&nbsp;</td> 
                                     <? } if($group_by==1 || $group_by==0){ ?>  
                                    <td width="80">&nbsp;</td>
                                     <? } ?>
                                    <td width="100">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="90">&nbsp;</td>
                                    <td width="100">&nbsp;</td>
                                    <td width="70">&nbsp;</td>
                                    <td width="80">&nbsp;</td>
                                    <td width="130" colspan="2"><strong>Sub. Total : </strong></td>
                                    <td width="70"><? echo number_format($batch_qnty_sam,2); ?></td>
                                    <td width="70"><? //echo number_format($btq,2); ?></td>
                                    <td width="50">&nbsp;</td>
                                    <td width="75">&nbsp;</td>
                                    <td width="75">&nbsp;</td>
                                    <td width="60">&nbsp;</td>
                                    <td>&nbsp;</td>
                                </tr>                                
								<?
								unset($batch_qnty);
							}
							?>
							<tr bgcolor="#EFEFEF">
								<td colspan="20" align="left" ><b><? echo $group_name; ?> : <? echo $group_dtls_value; ?></b></td>
							</tr>
							<?
							$group_by_arr[]=$group_value;            
							$k++;
						}					
					}
					$order_id=$batch[csf('po_id')];
					$batch_weight=$batch[csf('batch_weight')];
					$water_cons_unload=$batch[csf('water_flow_meter')];
					$water_cons_load=$water_flow_arr[$batch[csf('id')]];
					//echo $water_cons_load.'=='.$water_cons_unload;
					$water_cons_diff=($water_cons_load-$water_cons_unload)/$batch_weight*10;
					
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>
					<tr bgcolor="<? echo $bgcolor_dyeing; ?>"  id="trsam_<? echo $i; ?>" onclick="change_color('trsam_<? echo $i; ?>','<? echo $bgcolor_dyeing; ?>')">
                        <td width="30"><? echo $i; ?></td>
                        <td width="80"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
                        <td align="center" width="80"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
                        <? if($group_by==2 || $group_by==0){ ?>
                        <td width="80"><p><? echo $floor_arr[$batch[csf('floor_id')]]; ?></p></td>
                        <? } if($group_by==1 || $group_by==0){ ?>
                        <td width="80"><p><? echo $shift_name[$batch[csf('shift_name')]]; ?></p></td>
                        <? } ?>
                        <td width="100"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
                        <td width="80"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
                        <td width="90"><p><? echo $po_number; ?></p></td>
                        <td width="100"><p><? echo $desc[0]; ?></p></td>
                        <td width="70"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
                        <td width="80"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
                        <td width="90"><p><? echo $batch[csf('batch_no')]; ?></p></td>
                        <td width="40"><p><? echo $batch[csf('extention_no')]; ?></p></td>
                        <td align="right" width="70"><? echo number_format($batch[csf('batch_qnty')],2);  ?></td>
                        <td align="right" width="70" ><? echo number_format($water_cons_diff,2);  ?></td>
                        <td width="50"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
                        <td width="75"><p><? $load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; echo  ($load_date[$batch[csf('id')]] == '0000-00-00' || $load_date[$batch[csf('id')]] == '' ? '' : change_date_format($load_date[$batch[csf('id')]])).' <br> '.$load_t;
						//echo $batch[csf('id')];
                        ?></p></td>
                        <td width="75"><p><? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]);
						echo  ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')] == '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];
						 //$unloadd=change_date_format($batch[csf('process_end_date')]).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];?></p></td>
                        <td align="center" width="60">
							<?     
                            $new_date_time_unload=($unload_date.' '.$unload_time.':'.'00');
                            $new_date_time_load=($load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
                            $total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
							//echo $new_date_time_unload.'=='.$new_date_time_load;
                            echo floor($total_time/60).":".$total_time%60;
                            //echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
                            ?>
                        </td>
                        <td align="center" title="<?  echo $dyeing_result[$batch[csf('result')]];   ?>"><p><? echo $dyeing_result[$batch[csf('result')]]; ?></p> </td>
					</tr>
					<? 
					$i++;
					$batch_qnty_sam+=$batch[csf('batch_qnty')];
					$grand_total_batch_qty_sam+=$batch[csf('batch_qnty')];
				} //batchdata froeach
				if($group_by!=0)
				{
			?>
                 <tr class="tbl_bottom">
                    <td width="30">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <? if($group_by==2 || $group_by==0){ ?>
                    <td width="80">&nbsp;</td> 
                    <? } if($group_by==1 || $group_by==0){ ?>  
                    <td width="80">&nbsp;</td>
                    <? } ?>
                    <td width="100">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="90">&nbsp;</td>
                    <td width="100">&nbsp;</td>
                    <td width="70">&nbsp;</td>
                    <td width="80">&nbsp;</td>
                    <td width="130" colspan="2"><strong>Sub. Total : </strong></td>
                    <td width="70"><? echo number_format($batch_qnty_sam,2); ?></td>
                    <td width="70"><? //echo number_format($btq,2); ?></td>
                    <td width="50">&nbsp;</td>
                    <td width="75">&nbsp;</td>
                    <td width="75">&nbsp;</td>
                    <td width="60">&nbsp;</td>
                    <td>&nbsp;</td>
                </tr> 
			<? } ?>            
			</tbody>
            <tfoot>
                <tr>
                    <th width="30">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <? if($group_by==2 || $group_by==0){ ?>
                    <th width="80">&nbsp;</th> 
                    <? } if($group_by==1 || $group_by==0){ ?>  
                    <th width="80">&nbsp;</th>
                    <? } ?>
                    <th width="100">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="90">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="70">&nbsp;</th>
                    <th width="80">&nbsp;</th>
                    <th width="130" colspan="2"><strong>Grand Total : </strong></th>
                    <th width="70"><? echo number_format($grand_total_batch_qty_sam,2); ?></th>
                    <th width="70"><? //echo number_format($btq,2); ?></th>
                    <th width="50">&nbsp;</th>
                    <th width="75">&nbsp;</th>
                    <th width="75">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th>&nbsp;</th>
                </tr>
            </tfoot>
        </table>
			</div>
			</div>
			<br/>
		<? }
			?>
            
            
            <?
		}
		?>
		</fieldset>
		</div>
		<?
		} //Dyeing Production End
		
	else if($cbo_type==3) // Daily Right First Time
	{
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==1) 
		{
	?>
	<div>
	<fieldset style="width:1505px;">
	<div align="center"><strong> <? echo $company_library[$company]; ?> </strong><br> <strong> Daily Right First Time </strong><br>
	<?
		echo  change_date_format($date_from).' '.To.' '.change_date_format($date_to);
	?>
	 </div>
     <div>
     <table cellpadding="0"  width="400" cellspacing="0" align="center" >
             <tr>
                 <td width="400">
                     <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
                            <thead>
                        	<tr>
                            	<th colspan="4">Self Batch RFT Summary </th>
                            </tr>
                             <tr><th colspan="3">RFT </th> <th>OK %</th></tr>
                            </thead>
                            <?
							if($db_type==2) $group_concat="LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number";
							if($db_type==0) $group_concat="group_concat(c.po_number) as po_number";
							$sql_btb_data=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.result in(1) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ");
					 	$matched_btb=count($sql_btb_data);
					  
						$sql_ltb_data=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.ltb_btb_id=2 and f.result in(1) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no");
					$matched_ltb=count($sql_ltb_data);
	
	$sql_btb_data_not=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.result!=1 and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ");
	 			$matched_btb_not=count($sql_btb_data_not);
				$sql_ltb_data_not=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(1) and f.ltb_btb_id=2 and f.result!=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no");
				 $matched_ltb_not=count($sql_ltb_data_not);
				
				
				
				 $tot_ltb=$matched_ltb+$matched_ltb_not;
				  $ltb_percent=$matched_ltb/$tot_ltb*100;
				   $tot_btb=$matched_btb+$matched_btb_not;
				    $btb_percent=$matched_btb/$tot_btb*100;
					 $tot_rp=$matched_btb+$matched_btb_not+$matched_ltb+$matched_ltb_not;
					 $tot_ok=$matched_btb+$matched_ltb;
				  $tot_rp_percent=$tot_ok/$tot_rp*100;
	?>
                            <tr bgcolor="#E9F3FF">
                            	<td rowspan="2">LTB </td>
                                <td width="100">L OK </td>
                                <td align="right"> <? echo number_format($matched_ltb); ?></td>
                                <td rowspan="2" align="right"><? echo number_format($ltb_percent,2).'%'; ?> </td>
                            </tr>
                            <tr>
                                <td width="100">L Not OK </td>
                                <td width="60" align="right"><? echo number_format($matched_ltb_not); ?></td>
                            </tr>
                             <tr bgcolor="#FFFFFF">
                            	<td rowspan="2">BTB </td>
                                <td width="100">B OK </td>
                                <td align="right"> <? echo $matched_btb; ?></td>
                                <td rowspan="2" align="right"><? echo number_format($btb_percent,2).'%'  ?></td>
                            </tr>
                            <tr>
                                <td width="100">B Not OK </td>
                                <td width="60" align="right"><? echo number_format($matched_btb_not); ?></td>
                            </tr>
                             <tfoot>
                             <tr>
                            	<th> </th>
                                <th colspan="2">R/P</th>
                                <th align="right"> <? echo number_format($tot_rp_percent,2).'%'; ?></th>
                             </tr>
                            </tfoot>
                            </table>
                     </td>
                     </tr>  
                    </table>
     </div>
     <br>
     <div>
     <div align="left"> <b>Self batch </b><br>
     <Strong>Bulk To Bulk</Strong>
     </div>
	 <table class="rpt_table" width="1498" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	
			<thead>
				<tr>
					<th width="30">SL</th>
					<th width="80">Prod. Date</th>
					<th width="80">M/C No</th>
					<th width="100">Buyer</th>
					<th width="80">Job</th>
					<th width="90">PO No</th>
					<th width="100">Fabrics Type</th>
					<th width="80">Dia/Width Type</th>
					<th width="80">Color Name</th>
					<th width="90">Batch No</th>
					<th width="70">Dyeing Qty.</th>
					<th width="50">LTB/BTB</th>
					<th width="100">Unload Date & Time</th>
					<th width="60">Time Used</th>
					<th width="100">RFT</th>
					<th width="100">Remark</th>
					<th width="100">Machine Utilization</th>
					<th>Lot No</th>
				</tr>
			</thead>
	</table>
	<div style=" max-height:350px; width:1510px; overflow-y:scroll;" id="scroll_body">
	<table class="rpt_table" id="table_body" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	<tbody>
					<? 
					$i=1;
					$f=0;
					$btq=0;
					$batch_chk_arr=array();
			if (count($batchdata)>0)
			 {
					foreach($batchdata as $batch)
					{ 
					if ($i%2==0)  
					$bgcolor="#E9F3FF";
					else
					$bgcolor="#FFFFFF";
					$order_id=$batch[csf('po_id')];
					$color_id=$batch[csf('color_id')];
					if($batch[csf('result')]==1)
					{
					$shade="Shade Matched";	
					}
					else
					{
					$shade="Shade Not Matched";		
					}
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>	
				<tr bgcolor="<? echo $bgcolor; ?>"  id="tr_<? echo $i; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')">
					<td width="30"><? echo $i; ?></td>
					<td width="80" title="<? echo change_date_format($batch[csf('production_date')]); ?>"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch[csf('batch_qnty')]; ?>"><p><? echo $batch[csf('batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb[$batch[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb[$batch[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?  echo ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).' <br> '.$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?></p></td>
					  <td align="center" width="60"><? $hr=$batch[csf('end_hours')]-$load_hr[$batch[csf('id')]]; $min=$batch[csf('end_minutes')]-$load_min[$batch[csf('id')]]; //echo  $hr.':'.$min;
					$load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]];
					$unload_t=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];
					$new_date_time_unload=($unload_date.' '.$unload_t.':'.'00');
					$new_date_time_load=($load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
				   //$unload_time=strtotime($unload_date,$unload_time);
					//$load_time=strtotime($load_date,$load_t);
					$total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
					echo floor($total_time/60).":".$total_time%60;
				//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade;  ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch[csf('remarks')]; ?></p></td>
				  
					<td align="center" width="100" title="<?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?>"><?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?></p> </td>
				</tr>
	<? 
	$i++;
	$btq+=$batch[csf('batch_qnty')];
	} //batchdata froeach
	 ?>
			  <tr bgcolor="#CCCCCC">
				<td colspan="10" align="right"><Strong>BTB Total:</Strong> <? //echo $b_qty; ?> </td>
				<td align="right"><? echo number_format($btq,2); ?>&nbsp;</td>
				<td colspan="7">&nbsp;</td>
			 </tr>
			 <tr bgcolor="#C2DCFF">
				<td colspan="10"><strong>Lab To Bulk</strong></td><td colspan="8"> </td>
			 </tr>
		 <?
			 }
		 if (count($batchdata_ltb)>0)
		 {
				$d=1;
				foreach($batchdata_ltb as $batch_ltb)
				{ 
					if ($d%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					$order_id=$batch_ltb[csf('po_id')];
					$color_id=$batch_ltb[csf('color_id')];
					if($batch_ltb[csf('result')]==1)
					{
						$shade="Shade Matched";	
					}
					else
					{
						$shade="Shade Not Matched";
					}
					$desc=explode(",",$batch_ltb[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch_ltb[csf('po_number')]))); 
					?>
				<tr bgcolor="<? echo $bgcolor; ?>" id="trbluk_<? echo $d; ?>"  onclick="change_color('trbluk_<? echo $d; ?>','<? echo $bgcolor; ?>')">
					<td width="30"><? echo $d; ?></td>
					<td width="80" title="<? echo change_date_format($batch_ltb[csf('production_date')]); ?>"><p><? echo change_date_format($batch_ltb[csf('production_date')]);$unload_date1=$batch_ltb[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch_ltb[csf('color_id')]]; ?>"><p><? echo $color_library[$batch_ltb[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch_ltb[csf('batch_no')]; ?>"><p><? echo $batch_ltb[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch_ltb[csf('batch_qnty')]; ?>"><p><? echo $batch_ltb[csf('batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb[$batch_ltb[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb[$batch_ltb[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?   echo ($batch_ltb[csf('process_end_date')] == '0000-00-00' || $batch_ltb[csf('process_end_date')]== '' ? '' : change_date_format($batch_ltb[csf('process_end_date')])).'<br>'.$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')]; ?></p></td>
					   <td align="center" width="60" title="<? echo  $hr.':'.$min;  ?>"><? $hr=$batch_ltb[csf('end_hours')]-$load_hr[$batch_ltb[csf('id')]]; $min=$batch_ltb[csf('end_minutes')]-$load_min[$batch_ltb[csf('id')]]; //echo  $hr.':'.$min; 
					$load_time=$load_hr[$batch_ltb[csf('id')]].':'.$load_min[$batch_ltb[csf('id')]];
					$unload_time=$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')];
					$new_date_time_unload1=($unload_date1.' '.$unload_time.':'.'00');
					$new_date_time_load1=($load_date[$batch_ltb[csf('id')]].' '.$load_time.':'.'00');
					$total_time1=datediff(n,$new_date_time_load1,$new_date_time_unload1);
					echo floor($total_time1/60).":".$total_time1%60;
			//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch_ltb[csf('remarks')];  ?></p></td>
					<td align="center" width="100" title="<? //echo $hr.':'.$min;   ?>"><?  $utiliz=$batch_ltb[csf('batch_qnty')]/$m_capacity[$batch_ltb[csf('machine_id')]]*100; 		
					echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]]; ?></p> </td>
				</tr>
						<?			
				$d++;
				$total_ltb+=$batch_ltb[csf('batch_qnty')];
				}
				?>
				<table class="rpt_table" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<tfoot>
				<tr>
					<th width="30">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="70"><? echo number_format($total_ltb,2); ?></th>
					<th width="50">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="60">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th>&nbsp;</th>
				</tr>
			</tfoot>
	</table>
				<?
			 }
		 ?>    
	</tbody>
	</table>
	</div>
    </div>
    <br>
    <?
		} //Self batch  End
		
		
		if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==2)  // Suncond start
		{
	?>
     <div align="left"> <b>SubCon batch </b><br><Strong>Bulk To Bulk</Strong></div>
	 <table class="rpt_table" width="1498" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	
			<thead>
				<tr>
					<th width="30">SL</th>
					<th width="80">Prod. Date</th>
					<th width="80">M/C No</th>
					<th width="100">Buyer</th>
					<th width="80">Job</th>
					<th width="90">PO No</th>
					<th width="100">Fabrics Type</th>
					<th width="80">Dia/Width Type</th>
					<th width="80">Color Name</th>
					<th width="90">Batch No</th>
					<th width="70">Dyeing Qty.</th>
					<th width="50">LTB/BTB</th>
					<th width="100">Unload Date & Time</th>
					<th width="60">Time Used</th>
					<th width="100">RFT</th>
					<th width="100">Remark</th>
					<th width="100">Machine Utilization</th>
					<th>Lot No</th>
				</tr>
			</thead>
	</table>
	<div style=" max-height:350px; width:1510px; overflow-y:scroll;" id="scroll_body">
	<table class="rpt_table" id="table_body2" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	<tbody>
					<? 
					$p=1;
					$f=0;
					$sub_btq=0;
					$batch_chk_arr=array();
					$ltb_btb_sub=array(1=>'BTB',2=>'LTB');
					foreach($sql_subcon_data_btb as $batch)
					{ 
					if ($p%2==0)  
					$sub_bgcolor_btb="#E9F3FF";
					else
					$sub_bgcolor_btb="#FFFFFF";
					$order_id=$batch[csf('po_id')];
					$color_id=$batch[csf('color_id')];
					if($batch[csf('result')]==1)
					{
					$shade="Shade Matched";	
					}
					else
					{
					$shade="Shade Not Matched";	
					}
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>
				<tr bgcolor="<? echo $sub_bgcolor_btb; ?>" id="trsub_<? echo $p; ?>" onclick="change_color('trsub_<? echo $p; ?>','<? echo $sub_bgcolor_btb; ?>')">
					<td width="30"><? echo $p; ?></td>
					<td width="80" title="<? echo change_date_format($batch[csf('production_date')]); ?>"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch[csf('sub_batch_qnty')]; ?>"><p><? echo $batch[csf('sub_batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb_sub[$batch[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb_sub[$batch[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?  echo ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).' <br> '.$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?></p></td>
					  <td align="center" width="60"><? $hr=$batch[csf('end_hours')]-$load_hr[$batch[csf('id')]]; $min=$batch[csf('end_minutes')]-$load_min[$batch[csf('id')]]; //echo  $hr.':'.$min;
					$load_t=$subcon_load_hr[$batch[csf('id')]].':'.$subcon_load_min[$batch[csf('id')]];
					$unload_t=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];
					$new_date_time_unload=($unload_date.' '.$unload_t.':'.'00');
					$new_date_time_load=($subcon_load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
				   //$unload_time=strtotime($unload_date,$unload_time);
					//$load_time=strtotime($load_date,$load_t);
					$total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
					echo floor($total_time/60).":".$total_time%60;
				//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade;  ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch[csf('remarks')]; ?></p></td>
				  
					<td align="center" width="100" title="<?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?>"><?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?></p> </td>
				</tr>
	<? 
	$p++;
	$sub_btq+=$batch[csf('sub_batch_qnty')];
	} //batchdata froeach
	 ?>
			  <tr bgcolor="#CCCCCC">
				<td colspan="10" align="right"><Strong>BTB Total:</Strong> <? //echo $b_qty; ?> </td>
				<td align="right"><? echo number_format($sub_btq,2); ?>&nbsp;</td>
				<td colspan="7">&nbsp;</td>
			 </tr>
			 <tr bgcolor="#C2DCFF">
				<td colspan="10"><strong>Lab To Bulk</strong></td><td colspan="8" ></td>
			 </tr>
		 <?
		 if (count($sql_subcon_data_ltb)>0)
		 {
				$h=1;
				$sub_total_ltb=0;
				
				foreach($sql_subcon_data_ltb as $batch_ltb)
				{ 
					if ($h%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					$order_id=$batch_ltb[csf('po_id')];
					$color_id=$batch_ltb[csf('color_id')];
					if($batch_ltb[csf('result')]==1)
					{
						$shade="Shade Matched";	
					}
					else
					{
						$shade="Not Shade Matched";	
					}
					$desc=explode(",",$batch_ltb[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch_ltb[csf('po_number')]))); 
					?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $h; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $h; ?>">
					<td width="30"><? echo $h; ?></td>
					<td width="80" title="<? echo change_date_format($batch_ltb[csf('process_end_date')]); ?>"><p><? echo change_date_format($batch_ltb[csf('process_end_date')]);$unload_date1=$batch_ltb[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch_ltb[csf('color_id')]]; ?>"><p><? echo $color_library[$batch_ltb[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch_ltb[csf('batch_no')]; ?>"><p><? echo $batch_ltb[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch_ltb[csf('sub_batch_qnty')]; ?>"><p><? echo $batch_ltb[csf('sub_batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb_sub[$batch_ltb[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb_sub[$batch_ltb[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?   echo  change_date_format($batch_ltb[csf('process_end_date')]) .' <br>'.$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')]; ?></p></td>
					   <td align="center" width="60" title="<? echo  $hr.':'.$min;  ?>"><? $hr=$batch_ltb[csf('end_hours')]-$load_hr[$batch_ltb[csf('id')]]; $min=$batch_ltb[csf('end_minutes')]-$load_min[$batch_ltb[csf('id')]]; //echo  $hr.':'.$min; 
					$load_time=$subcon_load_hr[$batch_ltb[csf('id')]].':'.$subcon_load_min[$batch_ltb[csf('id')]];
					$unload_time=$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')];
					$new_date_time_unload1=($unload_date1.' '.$unload_time.':'.'00');
					$new_date_time_load1=($subcon_load_date[$batch_ltb[csf('id')]].' '.$load_time.':'.'00');
					$total_time1=datediff(n,$new_date_time_load1,$new_date_time_unload1);
					echo floor($total_time1/60).":".$total_time1%60;
			//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch_ltb[csf('remarks')];  ?></p></td>
					<td align="center" width="100" title="<? //echo $hr.':'.$min;   ?>"><?  $utiliz=$batch_ltb[csf('batch_qnty')]/$m_capacity[$batch_ltb[csf('machine_id')]]*100; 		
					echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]]; ?></p> </td>
				</tr>
						<?			
				$h++;
				$sub_total_ltb+=$batch_ltb[csf('sub_batch_qnty')];
				}
				?>
				<table class="rpt_table" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<tfoot>
				<tr>
					<th width="30">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="70"><? echo number_format($sub_total_ltb,2); ?></th>
					<th width="50">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="60">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th>&nbsp;</th>
				</tr>
			</tfoot>
	</table>
				<?
			 }
		 ?>    
	</tbody>
	</table>
	</div>
   
	</fieldset>
	</div>
	<?
		} // Sub Cond End
		
if(str_replace("'",'',$cbo_batch_type)==0 || str_replace("'",'',$cbo_batch_type)==3)  // Sample RFT
	{
			
			if (count($batchdata_btb_sam)>0)
			 {
				
			?>
            
	<div>
	<fieldset style="width:1505px;">
	<div align="center"><strong> <? echo $company_library[$company]; ?> </strong><br> <strong> Daily Right First Time(Sample Production) </strong><br>
	<?
		echo  change_date_format($date_from).' '.To.' '.change_date_format($date_to);
	?>
	 </div>
     <div>
     <table cellpadding="0"  width="400" cellspacing="0" align="center" >
             <tr>
                 <td width="400">
                     <table cellpadding="0"  width="400" cellspacing="0" align="center"  class="rpt_table" rules="all" border="1">
                            <thead>
                        	<tr>
                            	<th colspan="4">Self Batch RFT Summary(Sample)</th>
                            </tr>
                             <tr><th colspan="3">RFT </th> <th>OK %</th></tr>
                            </thead>
                            <?
							if($db_type==2) $group_concat="LISTAGG(CAST(c.po_number AS VARCHAR2(4000)),',') WITHIN GROUP ( ORDER BY c.po_number) AS po_number";
							if($db_type==0) $group_concat="group_concat(c.po_number) as po_number";
							$sql_btb_data=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.result in(1) and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ");
					 	$matched_btb=count($sql_btb_data);
						$sql_ltb_data=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.ltb_btb_id=2 and f.result in(1) and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no");
					$matched_ltb=count($sql_ltb_data);
	
	$sql_btb_data_not=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g	where a.company_id=$company and  f.batch_id=a.id  $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name	and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.result!=1 and f.ltb_btb_id=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no ");
	 			$matched_btb_not=count($sql_btb_data_not);
				$sql_ltb_data_not=sql_select("select a.company_id,a.id,a.batch_no,a.batch_date,a.batch_weight,a.color_id,a.booking_no_id,a.extention_no,a.batch_against,SUM(b.batch_qnty) AS batch_qnty,b.item_description,b.po_id,b.prod_id,b.width_dia_type,$group_concat,c.job_no_mst,d.job_no_prefix_num,d.buyer_name,f.production_date as process_end_date,f.end_hours,f.end_minutes,f.machine_id,f.load_unload_id,f.ltb_btb_id,f.result,f.remarks
	from pro_batch_create_dtls b,wo_po_break_down c,wo_po_details_master d,pro_batch_create_mst a,pro_fab_subprocess f,lib_color g where a.company_id=$company and  f.batch_id=a.id $dates_com $jobdata $batch_num $buyerdata $order_no $year_cond $color_name and  g.id=a.color_id and a.entry_form=0 and f.batch_id=a.id  and a.id=b.mst_id and a.batch_against in(3) and f.ltb_btb_id=2 and f.result!=1 and f.entry_form=35 and f.load_unload_id in(2)  and b.po_id=c.id and d.job_no=c.job_no_mst and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0 GROUP BY b.id,b.po_id, b.item_description,a.company_id, a.id, a.batch_no, a.batch_date, a.batch_weight, a.color_id, a.booking_no_id, a.extention_no, a.batch_against,b.prod_id, b.width_dia_type,c.job_no_mst, d.job_no_prefix_num, d.buyer_name, f.production_date, f.end_hours, f.end_minutes, f.machine_id, f.load_unload_id, f.ltb_btb_id, f.result, f.remarks order by a.batch_no");
				 $matched_ltb_not=count($sql_ltb_data_not);
				
				 $tot_ltb=$matched_ltb+$matched_ltb_not;
				  $ltb_percent=$matched_ltb/$tot_ltb*100;
				   $tot_btb=$matched_btb+$matched_btb_not;
				    $btb_percent=$matched_btb/$tot_btb*100;
					 $tot_rp=$matched_btb+$matched_btb_not+$matched_ltb+$matched_ltb_not;
					 $tot_ok=$matched_btb+$matched_ltb;
				 	 $tot_rp_percent=$tot_ok/$tot_rp*100;
	?>
                            <tr bgcolor="#E9F3FF">
                            	<td rowspan="2">LTB </td>
                                <td width="100">L OK </td>
                                <td align="right"> <? echo number_format($matched_ltb); ?></td>
                                <td rowspan="2" align="right"><? echo number_format($ltb_percent,2).'%'; ?> </td>
                            </tr>
                            <tr>
                                <td width="100">L Not OK </td>
                                <td width="60" align="right"><? echo number_format($matched_ltb_not); ?></td>
                            </tr>
                             <tr bgcolor="#FFFFFF">
                            	<td rowspan="2">BTB </td>
                                <td width="100">B OK </td>
                                <td align="right"> <? echo $matched_btb; ?></td>
                                <td rowspan="2" align="right"><? echo number_format($btb_percent,2).'%'  ?></td>
                            </tr>
                            <tr>
                                <td width="100">B Not OK </td>
                                <td width="60" align="right"><? echo number_format($matched_btb_not); ?></td>
                            </tr>
                             <tfoot>
                             <tr>
                            	<th> </th>
                                <th colspan="2">R/P</th>
                                <th align="right"> <? echo number_format($tot_rp_percent,2).'%'; ?></th>
                             </tr>
                            </tfoot>
                            </table>
                     </td>
                     </tr>  
                    </table>
     </div>
     <br>
     <div>
     <div align="left"> <b>Sample Dyeing Production </b><br>
     <Strong>Bulk To Bulk</Strong>
     </div>
	 <table class="rpt_table" width="1498" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	
			<thead>
				<tr>
					<th width="30">SL</th>
					<th width="80">Prod. Date</th>
					<th width="80">M/C No</th>
					<th width="100">Buyer</th>
					<th width="80">Job</th>
					<th width="90">PO No</th>
					<th width="100">Fabrics Type</th>
					<th width="80">Dia/Width Type</th>
					<th width="80">Color Name</th>
					<th width="90">Batch No</th>
					<th width="70">Dyeing Qty.</th>
					<th width="50">LTB/BTB</th>
					<th width="100">Unload Date & Time</th>
					<th width="60">Time Used</th>
					<th width="100">RFT</th>
					<th width="100">Remark</th>
					<th width="100">Machine Utilization</th>
					<th>Lot No</th>
				</tr>
			</thead>
	</table>
	<div style=" max-height:350px; width:1510px; overflow-y:scroll;" id="scroll_body">
	<table class="rpt_table" id="table_body" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	<tbody>
					<? 
					$i=1;
					$f=0;
					$btq_sam=0;
					$batch_chk_arr=array();
				foreach($batchdata_btb_sam as $batch)
					{ 
					if ($i%2==0)  
					$bgcolor="#E9F3FF";
					else
					$bgcolor="#FFFFFF";
					$order_id=$batch[csf('po_id')];
					$color_id=$batch[csf('color_id')];
					if($batch[csf('result')]==1)
					{
					$shade="Shade Matched";	
					}
					else
					{
					$shade="Shade Not Matched";		
					}
					$desc=explode(",",$batch[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
					?>	
				<tr bgcolor="<? echo $bgcolor; ?>"  id="trsam_<? echo $i; ?>" onclick="change_color('trsam_<? echo $i; ?>','<? echo $bgcolor; ?>')">
					<td width="30"><? echo $i; ?></td>
					<td width="80" title="<? echo change_date_format($batch[csf('production_date')]); ?>"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch[csf('batch_qnty')]; ?>"><p><? echo $batch[csf('batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb[$batch[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb[$batch[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?  echo ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).' <br> '.$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?></p></td>
					  <td align="center" width="60"><? $hr=$batch[csf('end_hours')]-$load_hr[$batch[csf('id')]]; $min=$batch[csf('end_minutes')]-$load_min[$batch[csf('id')]]; //echo  $hr.':'.$min;
					$load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]];
					$unload_t=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];
					$new_date_time_unload=($unload_date.' '.$unload_t.':'.'00');
					$new_date_time_load=($load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
				   //$unload_time=strtotime($unload_date,$unload_time);
					//$load_time=strtotime($load_date,$load_t);
					$total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
					echo floor($total_time/60).":".$total_time%60;
				//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade;  ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch[csf('remarks')]; ?></p></td>
				  
					<td align="center" width="100" title="<?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?>"><?  $utiliz=$batch[csf('batch_qnty')]/$m_capacity[$batch[csf('machine_id')]]*100; echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?></p> </td>
				</tr>
	<? 
	$i++;
	$btq_sam+=$batch[csf('batch_qnty')];
	} //batchdata froeach
	 ?>
			  <tr bgcolor="#CCCCCC">
				<td colspan="10" align="right"><Strong>BTB Total:</Strong> <? //echo $b_qty; ?> </td>
				<td align="right"><? echo number_format($btq_sam,2); ?>&nbsp;</td>
				<td colspan="7">&nbsp;</td>
			 </tr>
			 <tr bgcolor="#C2DCFF">
				<td colspan="10"><strong>Lab To Bulk </strong></td><td colspan="8"> </td>
			 </tr>
		 <?
			 }
		 if (count($batchdata_ltb_sam)>0)
		 {
				$d=1;$total_ltb_sam=0;
				foreach($batchdata_ltb_sam as $batch_ltb)
				{ 
					if ($d%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					$order_id=$batch_ltb[csf('po_id')];
					$color_id=$batch_ltb[csf('color_id')];
					if($batch_ltb[csf('result')]==1)
					{
						$shade="Shade Matched";	
					}
					else
					{
						$shade="Shade Not Matched";
					}
					$desc=explode(",",$batch_ltb[csf('item_description')]); 
					$po_number=implode(",",array_unique(explode(",",$batch_ltb[csf('po_number')]))); 
					?>
				<tr bgcolor="<? echo $bgcolor; ?>" id="trbluk_<? echo $d; ?>"  onclick="change_color('trbluk_<? echo $d; ?>','<? echo $bgcolor; ?>')">
					<td width="30"><? echo $d; ?></td>
					<td width="80" title="<? echo change_date_format($batch_ltb[csf('production_date')]); ?>"><p><? echo change_date_format($batch_ltb[csf('production_date')]);$unload_date1=$batch_ltb[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch_ltb[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch_ltb[csf('buyer_name')]]; ?></p></td>
					<td  width="80" title="<? echo $batch[csf('job_no_prefix_num')]; ?>"><p><? echo $batch[csf('job_no_prefix_num')]; ?></p></td>
					<td width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?>"><p><? echo $fabric_typee[$batch[csf('width_dia_type')]]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch_ltb[csf('color_id')]]; ?>"><p><? echo $color_library[$batch_ltb[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch_ltb[csf('batch_no')]; ?>"><p><? echo $batch_ltb[csf('batch_no')]; ?></p></td>
					<td  align="right" width="70" title="<? echo $batch_ltb[csf('batch_qnty')]; ?>"><p><? echo $batch_ltb[csf('batch_qnty')]; ?></p></td>
					<td align="center" width="50" title="<? echo $ltb_btb[$batch_ltb[csf('ltb_btb_id')]]; ?>"><? echo $ltb_btb[$batch_ltb[csf('ltb_btb_id')]]; ?></td>
					<td width="100" align="center" title="<? //echo $load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; ?>"><p><?   echo ($batch_ltb[csf('process_end_date')] == '0000-00-00' || $batch_ltb[csf('process_end_date')]== '' ? '' : change_date_format($batch_ltb[csf('process_end_date')])).'<br>'.$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')]; ?></p></td>
					   <td align="center" width="60" title="<? echo  $hr.':'.$min;  ?>"><? $hr=$batch_ltb[csf('end_hours')]-$load_hr[$batch_ltb[csf('id')]]; $min=$batch_ltb[csf('end_minutes')]-$load_min[$batch_ltb[csf('id')]]; //echo  $hr.':'.$min; 
					$load_time=$load_hr[$batch_ltb[csf('id')]].':'.$load_min[$batch_ltb[csf('id')]];
					$unload_time=$batch_ltb[csf('end_hours')].':'.$batch_ltb[csf('end_minutes')];
					$new_date_time_unload1=($unload_date1.' '.$unload_time.':'.'00');
					$new_date_time_load1=($load_date[$batch_ltb[csf('id')]].' '.$load_time.':'.'00');
					$total_time1=datediff(n,$new_date_time_load1,$new_date_time_unload1);
					echo floor($total_time1/60).":".$total_time1%60;
			//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?></td>
					<td width="100" title="<? echo $shade ?>"><p><?  echo $shade; ?></p></td>
					<td width="100" title="<? ?>"><p><? echo  $batch_ltb[csf('remarks')];  ?></p></td>
					<td align="center" width="100" title="<? //echo $hr.':'.$min;   ?>"><?  $utiliz=$batch_ltb[csf('batch_qnty')]/$m_capacity[$batch_ltb[csf('machine_id')]]*100; 		
					echo number_format($utiliz,2).'%'; ?> </td>
					<td align="left" title="<? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]];   ?>"><p><? echo  $yarn_lot_arr[$batch_ltb[csf('prod_id')]][$batch_ltb[csf('po_id')]]; ?></p> </td>
				</tr>
						<?			
				$d++;
				$total_ltb_sam+=$batch_ltb[csf('batch_qnty')];
				}
				?>
				<table class="rpt_table" width="1490" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<tfoot>
				<tr>
					<th width="30">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="70"><? echo number_format($total_ltb_sam,2); ?></th>
					<th width="50">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="60">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th>&nbsp;</th>
				</tr>
			</tfoot>
	</table>
				<?
			 }
		 ?>    
	</tbody>
	</table>
	</div>
    </div>
    <br>
			
	<? }
		
		
	}
	else if($cbo_type==4) // Dyeing Reprocess Summary
	{
	?>
	<div>
	<fieldset style="width:1250px;">
	<div align="center"><strong> <? echo $company_library[$company]; ?> </strong><br> <strong> Daily Dyeing Reprocess Summary </strong><br>
	<?
		echo  change_date_format($date_from).' '.To.' '.change_date_format($date_to);
		?>
	 </div>
	 <table class="rpt_table" width="1227" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<thead>
				<tr>
					<th width="30">SL</th>
					<th width="80">Prod. Date</th>
					<th width="80">M/C No</th>
					<th width="100">Buyer</th>
					<th width="90">PO No</th>
					<th width="100">Fabrics Type</th>
					<th width="80">Color Name</th>
					<th width="90">Batch No</th>
					<th width="40">Extn. No</th>
					<th width="70">Repro. Qty.</th>
					<th width="80">Lot No</th>
					<th width="90">Load Date & Time</th>
					<th width="90">UnLoad Date Time</th>
					<th width="60">Time Used</th>
					<th>Result</th>
				</tr>
			</thead>
	</table>
	<div style=" max-height:350px; width:1250px; overflow-y:scroll;" id="scroll_body">
	<table class="rpt_table" id="table_body" width="1220" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
	<tbody>
	<? 
	$sl=1;
	$i=1;
	$f=0;
	$btq=0;
	$buyer_arr = return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$batch_chk_arr=array();
	foreach($batchdata as $batch)
	{ 
	if ($i%2==0)  
	$bgcolor="#E9F3FF";
	else
	$bgcolor="#FFFFFF";
	$order_id=$batch[csf('po_id')];
	$color_id=$batch[csf('color_id')];
	$desc=explode(",",$batch[csf('item_description')]); 
	$po_number=implode(",",array_unique(explode(",",$batch[csf('po_number')]))); 
	?>
				<tr bgcolor="<? echo $bgcolor; ?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i; ?>">
					<td width="30"><? echo $i; ?></td>
					<td width="80" title="<? echo change_date_format($batch[csf('production_date')]); ?>"><p><? echo change_date_format($batch[csf('production_date')]); $unload_date=$batch[csf('process_end_date')]; ?></p></td>
					<td  align="center" width="80" title="<? echo $machine_arr[$batch[csf('machine_id')]]; ?>"><p><? echo $machine_arr[$batch[csf('machine_id')]]; ?></p></td>
					<td  width="100" title="<? echo $buyer_arr[$batch[csf('buyer_name')]]; ?>"><p><? echo $buyer_arr[$batch[csf('buyer_name')]]; ?></p></td>
					<td  width="90" title="<? echo $po_number; ?>"><p><? echo $po_number; ?></p></td>
					<td  width="100" title="<? echo $desc[0]; ?>"><p><? echo $desc[0]; ?></p></td>
					<td  width="80" title="<? echo $color_library[$batch[csf('color_id')]]; ?>"><p><? echo $color_library[$batch[csf('color_id')]]; ?></p></td>
					<td  align="center" width="90" title="<? echo $batch[csf('batch_no')]; ?>"><p><? echo $batch[csf('batch_no')]; ?></p></td>
					<td  align="center" width="40" title="<? echo $batch[csf('extention_no')]; ?>"><p><? echo $batch[csf('extention_no')]; ?></p></td>
					<td align="right" width="70" title="<? echo $batch[csf('batch_qnty')];  ?>"><? echo number_format($batch[csf('batch_qnty')],2);  ?></td>
					<td align="left" width="80" title="<? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]]; ?>"><p><? echo $yarn_lot_arr[$batch[csf('prod_id')]][$batch[csf('po_id')]];  ?></p></td>
					<td width="90" title="<?  $load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; echo change_date_format($load_date[$batch[csf('id')]]).'  & '.$load_t; ?>"><p><?   $load_t=$load_hr[$batch[csf('id')]].':'.$load_min[$batch[csf('id')]]; echo ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$load_t;
					 ?></p></td>
					<td width="90" title="<? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]); echo  $unloadd=change_date_format($batch[csf('process_end_date')]).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')]; ?>"><p><? $hr=strtotime($unload_date,$load_t); $min=($batch[csf('end_minutes')])-($load_min[$batch[csf('id')]]); echo  ($batch[csf('process_end_date')] == '0000-00-00' || $batch[csf('process_end_date')]== '' ? '' : change_date_format($batch[csf('process_end_date')])).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];  $unloadd=change_date_format($batch[csf('process_end_date')]).'<br>'.$unload_time=$batch[csf('end_hours')].':'.$batch[csf('end_minutes')];?></p></td>
					<td align="center" width="60">
				   <?     
				$new_date_time_unload=($unload_date.' '.$unload_time.':'.'00');
				$new_date_time_load=($load_date[$batch[csf('id')]].' '.$load_t.':'.'00');
				$total_time=datediff(n,$new_date_time_load,$new_date_time_unload);
				echo floor($total_time/60).":".$total_time%60;
				//echo ($total_time/60 - $total_time%3600/60)/60 .':'.$total_time%3600/60;
						?>
					 </td>
					<td align="center" title="<?  echo $dyeing_result[$batch[csf('result')]];   ?>"><p><? echo $dyeing_result[$batch[csf('result')]]; ?></p> </td>
				</tr>
	<? 
	$i++;
	$btq+=$batch[csf('batch_qnty')];
	} //batchdata froeach
	 ?>
		</tbody>
	</table>
	<table class="rpt_table" width="1220" cellpadding="0" cellspacing="0" border="1" rules="all" align="center">
			<tfoot>
				<tr>
					<th width="30">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="40">&nbsp;</th>
					<th width="70"><? echo number_format($btq,2); ?></th>
					<th width="80">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="90">&nbsp;</th>
					<th width="60">&nbsp;</th>
					<th>&nbsp;</th>
				</tr>
			</tfoot>
	</table>
	</div>
	</fieldset>
	</div>
		<? }
	exit();
}//Dyeing Report end
?>