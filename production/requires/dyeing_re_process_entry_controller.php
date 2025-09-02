<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_location")
{
	$data=explode("_",$data);
	echo create_drop_down( "cbo_location", 152, "select id,location_name from lib_location where company_id='$data[0]' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "-- Select Location --", 0, "" );
	exit();
}

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 152, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,2,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "",1);  
	exit();
}

if ($action=="recipe_popup")
{
	echo load_html_head_contents("Recipe No Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script>
		function js_set_value(id)
		{
			$('#hidden_recipe_id').val(id);
			parent.emailwindow.hide();
		}
    </script>
</head>

<body>
<div align="center" style="width:100%;">
    <form name="searchfrm" id="searchfrm">
        <fieldset style="width:940px;">
        <legend>Enter search words</legend>
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="800" class="rpt_table">
                <thead>
                 	<tr>
                        <th colspan="5"><? echo create_drop_down( "cbo_string_search_type", 130, $string_search_type,'', 1, "-- Searching Type --" ); ?></th>
                    </tr>
                    <tr>
                        <th>Recipe Date Range</th>
                        <th>System ID</th>
                        <th width="150">Labdip No</th>
                        <th width="150">Recipe Description</th>
                        <th>
                            <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                            <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                            <input type="hidden" name="hidden_recipe_id" id="hidden_recipe_id" class="text_boxes" value="">
                        </th>
                    </tr>
                </thead>
                <tr class="general">
                    <td>
                        <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px;">
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_sysId" id="txt_search_sysId" placeholder="Search" />
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_labdip" id="txt_search_labdip" placeholder="Search" />
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_recDes" id="txt_search_recDes" placeholder="Search" />
                    </td>
                    <td>
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_labdip').value+'_'+document.getElementById('txt_search_sysId').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value+'_'+document.getElementById('txt_search_recDes').value+'_'+document.getElementById('cbo_string_search_type').value+'_'+<? echo $cbo_dyeing_re_process; ?>, 'create_recipe_search_list_view', 'search_div', 'dyeing_re_process_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
                <tr>
                    <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
            </table>
            <div style="width:100%; margin-top:10px; margin-left:3px;" id="search_div" align="left"></div>
    	</fieldset>
    </form>
</div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_recipe_search_list_view")
{
	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$batch_name_arr=array(); $batch_ext_arr=array();
	$batchData=sql_select( "select id, batch_no, extention_no from pro_batch_create_mst");
	foreach($batchData as $bRow)
	{
		$batch_name_arr[$bRow[csf('id')]]=$bRow[csf('batch_no')];
		$batch_ext_arr[$bRow[csf('id')]]=$bRow[csf('extention_no')];
	}

	$data = explode("_",$data);
	$labdip=$data[0];
	$sysid=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];
	$rec_des =trim($data[5]);
	$search_type =$data[6];
	$dyeing_re_process =$data[7];

	if($start_date!="" && $end_date!="")
	{
		 if($db_type==0) 
		 {
			$date_cond="and a.recipe_date between '".change_date_format(trim($start_date),"yyyy-mm-dd","-",1)."' and '".change_date_format(trim($end_date),"yyyy-mm-dd","-",1)."'";
		 }
		 else if($db_type==2) 
		 {
			$date_cond="and a.recipe_date between '".change_date_format(trim($start_date),"mm-dd-yyyy","/",1)."' and '".change_date_format(trim($end_date),"mm-dd-yyyy","/",1)."'";
		 }
	}
	else
	{
		$date_cond="";
	}
	
	if($search_type==1)
	{
		if ($labdip!='') $labdip_cond=" and a.labdip_no='$labdip'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and a.id=$sysid"; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and a.recipe_description='$rec_des'"; else $rec_des_cond="";
	}
	else if($search_type==4 || $search_type==0)
	{
		if ($labdip!='') $labdip_cond=" and a.labdip_no like '%$labdip%'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and a.id like '%$sysid%' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and a.recipe_description like '%$rec_des%'"; else $rec_des_cond="";
	}
	else if($search_type==2)
	{
		if ($labdip!='') $labdip_cond=" and a.labdip_no like '$labdip%'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and a.id like '$sysid%' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and a.recipe_description like '$rec_des%'"; else $rec_des_cond="";
	}
	else if($search_type==3)
	{
		if ($labdip!='') $labdip_cond=" and a.labdip_no like '%$labdip'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and a.id like '%$sysid' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and a.recipe_description like '%$rec_des'"; else $rec_des_cond="";
	}
	
	if($dyeing_re_process==1)
	{
		$sql = "select a.id, a.labdip_no, a.recipe_description, a.recipe_date, a.order_source, a.style_or_order, a.buyer_id, a.color_id, a.color_range, a.batch_id from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.id and a.company_id='$company_id' and a.entry_form=59 and a.status_active=1 and a.is_deleted=0 $labdip_cond $sysid_cond $rec_des_cond $date_cond order by a.id DESC"; 
	}
	else
	{
		$sql = "select a.id, a.labdip_no, a.recipe_description, a.recipe_date, a.order_source, a.style_or_order, a.buyer_id, a.color_id, a.color_range, a.batch_id from pro_recipe_entry_mst a where a.company_id='$company_id' and a.entry_form=59 and a.status_active=1 and a.is_deleted=0 $labdip_cond $sysid_cond $rec_des_cond $date_cond order by a.id DESC"; 
	}
	//echo $sql;
	
	$arr=array(2=>$batch_name_arr,3=>$batch_ext_arr,6=>$knitting_source,8=>$buyer_arr,9=>$color_arr,10=>$color_range);
	
	echo create_list_view("tbl_list_search", "ID,Labdip No,Batch No,Ext. No,Recipe Description,Recipe Date,Order Source,Booking,Buyer,Color,Color Range", "50,70,90,55,100,70,80,100,60,90","925","220",0, $sql, "js_set_value", "id", "", 1, "0,0,batch_id,batch_id,0,0,order_source,0,buyer_id,color_id,color_range", $arr, "id,labdip_no,batch_id,batch_id,recipe_description,recipe_date,order_source,style_or_order,buyer_id,color_id,color_range","","",'0,0,0,0,0,3,0,0,0,0,0','');
	
	exit();
}

if($action=="load_batch")
{
	$batch_data='[';
	$sql = "select b.id, b.batch_no, b.extention_no from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.re_dyeing_from and b.re_dyeing_from>0 and a.id='$data' and a.entry_form=59 and a.status_active=1 and a.is_deleted=0 group by b.id, b.batch_no, b.extention_no order by b.extention_no"; 
	$data_array=sql_select($sql);
	//echo $sql;die;
	foreach ($data_array as $row)
	{
		$batch_data.= "{id:".$row[csf('id')].",name:'".$row[csf('batch_no')]."-".$row[csf('extention_no')]."'},";
	}
	$batch_data=chop($batch_data,",");
	$batch_data.=']';
	echo $batch_data;
	exit();	
}

if($action=='populate_data_from_recipe_search_popup')
{
	$data_array=sql_select("select id, labdip_no, company_id, location_id, recipe_description, batch_id, method, recipe_date, order_source, style_or_order, booking_id, total_liquor, batch_ratio, liquor_ratio, remarks, buyer_id, color_id, color_range from pro_recipe_entry_mst where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_recipe_no').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('txt_labdip_no').value 				= '".$row[csf("labdip_no")]."';\n";
		echo "document.getElementById('cbo_location').value 				= '".$row[csf("location_id")]."';\n";
		echo "document.getElementById('txt_recipe_date').value 				= '".change_date_format($row[csf("recipe_date")])."';\n";
		echo "document.getElementById('cbo_order_source').value 			= '".$row[csf("order_source")]."';\n";
		echo "document.getElementById('txt_recipe_des').value 				= '".$row[csf("recipe_description")]."';\n";
		echo "document.getElementById('cbo_method').value 					= '".$row[csf("method")]."';\n";
		echo "document.getElementById('txt_remarks').value 					= '".$row[csf("remarks")]."';\n";
		echo "document.getElementById('txt_liquor').value 					= '".$row[csf("total_liquor")]."';\n";
		echo "document.getElementById('hide_actual_liquor').value 			= '".$row[csf("total_liquor")]."';\n";
		echo "document.getElementById('txt_batch_ratio').value 				= '".$row[csf("batch_ratio")]."';\n";
		echo "document.getElementById('txt_liquor_ratio').value 			= '".$row[csf("liquor_ratio")]."';\n";
		exit();
	}
}

if($action=='populate_data_from_batch')
{
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	if($db_type==0)
	{
		$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, group_concat(b.po_id) as po_id, group_concat(b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$data." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no"; 
	}
	else if($db_type==2)
	{
		$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, listagg(b.po_id,',') within group (order by b.po_id) as po_id, listagg(b.prod_id,',') within group (order by b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$data." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form"; 
	}	

	$order_no=''; $buyer='';
	$result=sql_select($sql);
	$po_id=implode(",",array_unique(explode(",",$result[0][csf("po_id")])));
	$prod_id=implode(",",array_unique(explode(",",$result[0][csf("prod_id")])));
	
	if($result[0][csf("entry_form")]==36)
	{
		$batch_type="<b> SUBCONTRACT ORDER </b>";
		$orderData=sql_select("select b.id,b.order_no,a.party_id from subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst and b.id in(".$po_id.")");
	}
	else
	{
		$batch_type="<b> SELF ORDER </b>";
		$orderData=sql_select("select b.id,b.po_number as order_no, a.buyer_name as party_id from wo_po_details_master a,  wo_po_break_down b where a.job_no=b.job_no_mst and b.id in(".$po_id.")");
	}
	
	foreach($orderData as $row)
	{
		if($order_no=="") $order_no=$row[csf('order_no')]; else $order_no.=", ".$row[csf('order_no')];
		$buyer=$row[csf('party_id')];
	}
	
	echo "document.getElementById('txt_batch_id').value 			= '".$result[0][csf("id")]."';\n";
	echo "document.getElementById('txt_batch_no').value 			= '".$result[0][csf("batch_no")]."';\n";
	echo "document.getElementById('txt_actual_batch_wgt').value 	= '".$result[0][csf("batch_weight")]."';\n";
	echo "document.getElementById('txt_batch_weight').value 		= '".$result[0][csf("batch_weight")]."';\n";
	echo "document.getElementById('txt_booking_no').value 			= '".$result[0][csf("booking_no")]."';\n";
	echo "document.getElementById('txt_booking_id').value 			= '".$result[0][csf("booking_no_id")]."';\n";
	echo "document.getElementById('cbo_buyer_name').value 			= '".$buyer."';\n";
	echo "document.getElementById('txt_color').value 				= '".$color_arr[$result[0][csf("color_id")]]."';\n";
	echo "document.getElementById('txt_color_id').value 			= '".$result[0][csf("color_id")]."';\n";
	echo "document.getElementById('cbo_color_range').value 			= '".$result[0][csf("color_range_id")]."';\n";
	echo "document.getElementById('txt_trims_weight').value 		= '".$result[0][csf("total_trims_weight")]."';\n";
	echo "document.getElementById('txt_order').value 				= '".$order_no."';\n";
	echo "document.getElementById('batch_type').innerHTML 			= '".$batch_type."';\n";
	
	if($db_type==0)
	{
		$sql_prod="Select group_concat(a.yarn_lot) as yarn_lot, group_concat(a.brand_id) as brand_id, group_concat(a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
	}
	else
	{
		$sql_prod="Select listagg((cast(a.yarn_lot as varchar2(4000))),',') within group (order by a.yarn_lot) as yarn_lot, listagg(cast(a.brand_id as varchar2(4000)),',') within group (order by a.brand_id) as brand_id, listagg((cast(a.yarn_count as varchar2(4000))),',') within group (order by a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";	
	}
	
	$result_prod=sql_select($sql_prod);
	$yarn_lot=implode(",",array_filter(array_unique(explode(",",$result_prod[0][csf('yarn_lot')]))));
	$brand_id=array_unique(explode(",",$result_prod[0][csf('brand_id')]));
	$brand_name=""; $count_name="";
	foreach($brand_id as $val)
	{
		if($val>0)
		{
			if($brand_name=="") $brand_name=$brand_arr[$val]; else $brand_name.=", ".$brand_arr[$val];
		}
	}
	
	$yarn_count=array_unique(explode(",",$result_prod[0][csf('yarn_count')]));
	foreach($yarn_count as $val)
	{
		if($val>0)
		{
			if($count_name=="") $count_name=$count_arr[$val]; else $count_name.=", ".$count_arr[$val];
		}
	}
	echo "document.getElementById('txt_yarn_lot').value 			= '".$yarn_lot."';\n";
	echo "document.getElementById('txt_brand').value 				= '".$brand_name."';\n";
	echo "document.getElementById('txt_count').value 				= '".$count_name."';\n";

	exit();
}

if($action=='populate_data_from_search_popup')
{
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$data_array=sql_select("select id, labdip_no, company_id, location_id, recipe_description, batch_id, method, recipe_date, order_source, style_or_order, booking_id, total_liquor, batch_ratio, liquor_ratio, remarks, buyer_id, color_id, color_range from pro_recipe_entry_mst where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_recipe_no').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('txt_labdip_no').value 				= '".$row[csf("labdip_no")]."';\n";
		echo "document.getElementById('cbo_location').value 				= '".$row[csf("location_id")]."';\n";
		echo "document.getElementById('txt_recipe_date').value 				= '".change_date_format($row[csf("recipe_date")])."';\n";
		echo "document.getElementById('cbo_order_source').value 			= '".$row[csf("order_source")]."';\n";
		echo "document.getElementById('txt_recipe_des').value 				= '".$row[csf("recipe_description")]."';\n";
		echo "document.getElementById('txt_batch_id').value 				= '".$row[csf("batch_id")]."';\n";
		echo "document.getElementById('cbo_method').value 					= '".$row[csf("method")]."';\n";
		echo "document.getElementById('txt_liquor').value 					= '".$row[csf("total_liquor")]."';\n";
		echo "document.getElementById('txt_batch_ratio').value 				= '".$row[csf("batch_ratio")]."';\n";
		echo "document.getElementById('txt_liquor_ratio').value 			= '".$row[csf("liquor_ratio")]."';\n";
		echo "document.getElementById('hide_actual_liquor').value 			= '".$row[csf("total_liquor")]."';\n";
		echo "document.getElementById('txt_remarks').value 					= '".$row[csf("remarks")]."';\n";
		
		if($db_type==0)
		{
			$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, group_concat(b.po_id) as po_id, group_concat(b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$row[csf("batch_id")]." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no"; 
		}
		else if($db_type==2)
		{
			$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, listagg(b.po_id,',') within group (order by b.po_id) as po_id, listagg(b.prod_id,',') within group (order by b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$row[csf("batch_id")]." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form"; 
		}	

		$order_no=''; $buyer='';
		$result=sql_select($sql);
		$po_id=implode(",",array_unique(explode(",",$result[0][csf("po_id")])));
		$prod_id=implode(",",array_unique(explode(",",$result[0][csf("prod_id")])));
		
		if($result[0][csf("entry_form")]==36)
		{
			$batch_type="<b> SUBCONTRACT ORDER </b>";
			$orderData=sql_select("select b.id,b.order_no,a.party_id from subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst and b.id in(".$po_id.")");
		}
		else
		{
			$batch_type="<b> SELF ORDER </b>";
			$orderData=sql_select("select b.id,b.po_number as order_no, a.buyer_name as party_id from wo_po_details_master a,  wo_po_break_down b where a.job_no=b.job_no_mst and b.id in(".$po_id.")");
		}
		
		foreach($orderData as $row)
		{
			if($order_no=="") $order_no=$row[csf('order_no')]; else $order_no.=", ".$row[csf('order_no')];
			$buyer=$row[csf('party_id')];
		}
		
		echo "document.getElementById('txt_batch_no').value 			= '".$result[0][csf("batch_no")]."';\n";
		echo "document.getElementById('txt_actual_batch_wgt').value 	= '".$result[0][csf("batch_weight")]."';\n";
		echo "document.getElementById('txt_batch_weight').value 		= '".$result[0][csf("batch_weight")]."';\n";
		echo "document.getElementById('txt_booking_no').value 			= '".$result[0][csf("booking_no")]."';\n";
		echo "document.getElementById('txt_booking_id').value 			= '".$result[0][csf("booking_no_id")]."';\n";
		echo "document.getElementById('cbo_buyer_name').value 			= '".$buyer."';\n";
		echo "document.getElementById('txt_color').value 				= '".$color_arr[$result[0][csf("color_id")]]."';\n";
		echo "document.getElementById('txt_color_id').value 			= '".$result[0][csf("color_id")]."';\n";
		echo "document.getElementById('cbo_color_range').value 			= '".$result[0][csf("color_range_id")]."';\n";
		echo "document.getElementById('txt_trims_weight').value 		= '".$result[0][csf("total_trims_weight")]."';\n";
		echo "document.getElementById('txt_order').value 				= '".$order_no."';\n";
		echo "document.getElementById('batch_type').innerHTML 			= '".$batch_type."';\n";
		
		if($db_type==0)
		{
			$sql_prod="Select group_concat(a.yarn_lot) as yarn_lot, group_concat(a.brand_id) as brand_id, group_concat(a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
		}
		else
		{
			$sql_prod="Select listagg((cast(a.yarn_lot as varchar2(4000))),',') within group (order by a.yarn_lot) as yarn_lot, listagg(cast(a.brand_id as varchar2(4000)),',') within group (order by a.brand_id) as brand_id, listagg((cast(a.yarn_count as varchar2(4000))),',') within group (order by a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";	
		}
		
		$result_prod=sql_select($sql_prod);
		$yarn_lot=implode(",",array_filter(array_unique(explode(",",$result_prod[0][csf('yarn_lot')]))));
		$brand_id=array_unique(explode(",",$result_prod[0][csf('brand_id')]));
		$brand_name=""; $count_name="";
		foreach($brand_id as $val)
		{
			if($val>0)
			{
				if($brand_name=="") $brand_name=$brand_arr[$val]; else $brand_name.=", ".$brand_arr[$val];
			}
		}
		
		$yarn_count=array_unique(explode(",",$result_prod[0][csf('yarn_count')]));
		foreach($yarn_count as $val)
		{
			if($val>0)
			{
				if($count_name=="") $count_name=$count_arr[$val]; else $count_name.=", ".$count_arr[$val];
			}
		}
		echo "document.getElementById('txt_yarn_lot').value 			= '".$yarn_lot."';\n";
		echo "document.getElementById('txt_brand').value 				= '".$brand_name."';\n";
		echo "document.getElementById('txt_count').value 				= '".$count_name."';\n";

		exit();
	}
}

if($action=='populate_data_from_recipe')
{
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$data_array=sql_select("select id, dyeing_re_process, recipe_id, labdip_no, company_id, location_id, recipe_description, batch_id, new_batch_weight, method, recipe_date, order_source, style_or_order, booking_id, total_liquor, batch_ratio, liquor_ratio, remarks, buyer_id, color_id, color_range from pro_recipe_entry_mst where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_sys_id').value 					= '".$row[csf("id")]."';\n";
		echo "document.getElementById('cbo_dyeing_re_process').value 		= '".$row[csf("dyeing_re_process")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "document.getElementById('txt_recipe_no').value 				= '".$row[csf("recipe_id")]."';\n";
		echo "document.getElementById('txt_labdip_no').value 				= '".$row[csf("labdip_no")]."';\n";
		echo "document.getElementById('cbo_location').value 				= '".$row[csf("location_id")]."';\n";
		echo "document.getElementById('txt_recipe_date').value 				= '".change_date_format($row[csf("recipe_date")])."';\n";
		echo "document.getElementById('cbo_order_source').value 			= '".$row[csf("order_source")]."';\n";
		echo "document.getElementById('txt_recipe_des').value 				= '".$row[csf("recipe_description")]."';\n";
		
		if($row[csf("dyeing_re_process")]==1)
		{
			$bacth_array=array();
			$query = "select b.id, b.batch_no, b.extention_no from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.re_dyeing_from and b.re_dyeing_from>0 and a.id='".$row[csf("recipe_id")]."' and a.entry_form=59 and a.status_active=1 and a.is_deleted=0 group by b.id, b.batch_no, b.extention_no";
			$batch_data_array=sql_select($query);
			//echo $sql;die;
			foreach ($batch_data_array as $rowB)
			{
				$bacth_array[$rowB[csf('id')]]= $rowB[csf('batch_no')]."-".$rowB[csf('extention_no')];
			}
			
			$dropdown=create_drop_down("txt_batch_no", 80, $bacth_array,"", 1,"-- Select --", 0,"load_batch_data(this.value);");
			echo "document.getElementById('batch_td').innerHTML 			= '".$dropdown."';\n";
		}
		else
		{
			echo "document.getElementById('batch_td').innerHTML 			= '".'<input type="text" name="txt_batch_no" id="txt_batch_no" class="text_boxes" style="width:70px;" placeholder="Display" disabled />'."';\n";
		}
		
		$actual_liquor_ratio=return_field_value("total_liquor","pro_recipe_entry_mst","id='".$row[csf("recipe_id")]."'");
		
		echo "document.getElementById('txt_batch_id').value 				= '".$row[csf("batch_id")]."';\n";
		echo "document.getElementById('txt_batch_weight').value 			= '".$row[csf("new_batch_weight")]."';\n";
		echo "document.getElementById('cbo_method').value 					= '".$row[csf("method")]."';\n";
		echo "document.getElementById('txt_liquor').value 					= '".$row[csf("total_liquor")]."';\n";
		echo "document.getElementById('txt_batch_ratio').value 				= '".$row[csf("batch_ratio")]."';\n";
		echo "document.getElementById('txt_liquor_ratio').value 			= '".$row[csf("liquor_ratio")]."';\n";
		echo "document.getElementById('hide_actual_liquor').value 			= '".$actual_liquor_ratio."';\n";
		echo "document.getElementById('txt_remarks').value 					= '".$row[csf("remarks")]."';\n";
		echo "document.getElementById('update_id').value 					= '".$row[csf("id")]."';\n";
		
		if($db_type==0)
		{
			$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, group_concat(b.po_id) as po_id, group_concat(b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$row[csf("batch_id")]." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no"; 
		}
		else if($db_type==2)
		{
			$sql = "select a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form, listagg(b.po_id,',') within group (order by b.po_id) as po_id, listagg(b.prod_id,',') within group (order by b.prod_id) as prod_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id=".$row[csf("batch_id")]." and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no, a.batch_weight, a.total_trims_weight, a.batch_date, a.color_id, a.color_range_id, a.booking_no, a.booking_no_id, a.entry_form"; 
		}	

		$order_no=''; $buyer='';
		$result=sql_select($sql);
		$po_id=implode(",",array_unique(explode(",",$result[0][csf("po_id")])));
		$prod_id=implode(",",array_unique(explode(",",$result[0][csf("prod_id")])));
		
		if($result[0][csf("entry_form")]==36)
		{
			$batch_type="<b> SUBCONTRACT ORDER </b>";
			$orderData=sql_select("select b.id,b.order_no,a.party_id from subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst and b.id in(".$po_id.")");
		}
		else
		{
			$batch_type="<b> SELF ORDER </b>";
			$orderData=sql_select("select b.id,b.po_number as order_no, a.buyer_name as party_id from wo_po_details_master a,  wo_po_break_down b where a.job_no=b.job_no_mst and b.id in(".$po_id.")");
		}
		
		foreach($orderData as $rowOrd)
		{
			if($order_no=="") $order_no=$rowOrd[csf('order_no')]; else $order_no.=", ".$rowOrd[csf('order_no')];
			$buyer=$row[csf('party_id')];
		}
		
		if($row[csf("dyeing_re_process")]==1)
		{
			echo "document.getElementById('txt_batch_no').value 			= '".$row[csf("batch_id")]."';\n";
		}
		else
		{ 
			echo "document.getElementById('txt_batch_no').value 			= '".$result[0][csf("batch_no")]."';\n";
		}
		
		echo "document.getElementById('txt_actual_batch_wgt').value 	= '".$result[0][csf("batch_weight")]."';\n";
		echo "document.getElementById('txt_booking_no').value 			= '".$result[0][csf("booking_no")]."';\n";
		echo "document.getElementById('txt_booking_id').value 			= '".$result[0][csf("booking_no_id")]."';\n";
		echo "document.getElementById('cbo_buyer_name').value 			= '".$buyer."';\n";
		echo "document.getElementById('txt_color').value 				= '".$color_arr[$result[0][csf("color_id")]]."';\n";
		echo "document.getElementById('txt_color_id').value 			= '".$result[0][csf("color_id")]."';\n";
		echo "document.getElementById('cbo_color_range').value 			= '".$result[0][csf("color_range_id")]."';\n";
		echo "document.getElementById('txt_trims_weight').value 		= '".$result[0][csf("total_trims_weight")]."';\n";
		echo "document.getElementById('txt_order').value 				= '".$order_no."';\n";
		echo "document.getElementById('batch_type').innerHTML 			= '".$batch_type."';\n";
		
		if($db_type==0)
		{
			$sql_prod="Select group_concat(a.yarn_lot) as yarn_lot, group_concat(a.brand_id) as brand_id, group_concat(a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
		}
		else
		{
			$sql_prod="Select listagg((cast(a.yarn_lot as varchar2(4000))),',') within group (order by a.yarn_lot) as yarn_lot, listagg(cast(a.brand_id as varchar2(4000)),',') within group (order by a.brand_id) as brand_id, listagg((cast(a.yarn_count as varchar2(4000))),',') within group (order by a.yarn_count) as yarn_count from pro_grey_prod_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id in ($po_id) and b.prod_id in ($prod_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";	
		}
		
		$result_prod=sql_select($sql_prod);
		$yarn_lot=implode(",",array_filter(array_unique(explode(",",$result_prod[0][csf('yarn_lot')]))));
		$brand_id=array_unique(explode(",",$result_prod[0][csf('brand_id')]));
		$brand_name=""; $count_name="";
		foreach($brand_id as $val)
		{
			if($val>0)
			{
				if($brand_name=="") $brand_name=$brand_arr[$val]; else $brand_name.=", ".$brand_arr[$val];
			}
		}
		
		$yarn_count=array_unique(explode(",",$result_prod[0][csf('yarn_count')]));
		foreach($yarn_count as $val)
		{
			if($val>0)
			{
				if($count_name=="") $count_name=$count_arr[$val]; else $count_name.=", ".$count_arr[$val];
			}
		}
		echo "document.getElementById('txt_yarn_lot').value 			= '".$yarn_lot."';\n";
		echo "document.getElementById('txt_brand').value 				= '".$brand_name."';\n";
		echo "document.getElementById('txt_count').value 				= '".$count_name."';\n";
		
		echo "disable_enable_fields('cbo_dyeing_re_process*cbo_company_id*txt_recipe_no',1);\n";
		
		exit();
	}
}

if($action=="recipe_item_details")
{
	$data=explode("**",$data);
	$recipe_id=$data[0];
	$dyeing_re_process=$data[1];
	
	$process_array=array();
	if($dyeing_re_process==2)
	{
		$sql="select a.id, a.sub_process_id as sub_process_id from pro_recipe_entry_dtls a, product_details_master b where a.prod_id=b.id and a.mst_id='$recipe_id' and a.status_active=1 and a.is_deleted=0 and a.ratio>0 and b.item_category_id=6 order by a.id";
	}
	else
	{
		$sql="select id, sub_process_id as sub_process_id from pro_recipe_entry_dtls where mst_id='$recipe_id' and status_active=1 and is_deleted=0 order by id";
	}
	$nameArray=sql_select( $sql );
	foreach($nameArray as $row)
	{
		if (!in_array( $row[csf("sub_process_id")],$process_array) )
		{
			$process_array[]=$row[csf("sub_process_id")];
		}
	}
    foreach($process_array as $sub_provcess_id)
	{
	?>
        <h3 align="left" id="accordion_h<? echo $sub_provcess_id; ?>" style="width:910px" class="accordion_h" onClick="fnc_item_details(<? echo $sub_provcess_id; ?>,'1')"><span id="accordion_h<? echo $sub_provcess_id; ?>span">+</span><? echo $dyeing_sub_process[$sub_provcess_id]; ?></h3>
	<?
	}
	exit();
}

if($action=="recipe_items")
{
	$data=explode("**",$data);
	$update_id=$data[0];
	$recipe_id=$data[1];
	$dyeing_re_process=$data[2];
	
	$prev_process_array=return_library_array("select sub_process_id from pro_recipe_entry_dtls where mst_id='$update_id' and status_active=1 and is_deleted=0 and ratio>0 group by sub_process_id",'sub_process_id','sub_process_id');
	if($dyeing_re_process==2)
	{
		$sql="select a.id, a.sub_process_id as sub_process_id from pro_recipe_entry_dtls a, product_details_master b where a.prod_id=b.id and a.mst_id='$recipe_id' and a.status_active=1 and a.is_deleted=0 and a.ratio>0 and b.item_category_id=6 order by a.id";
	}
	else
	{
		$sql="select id, sub_process_id as sub_process_id from pro_recipe_entry_dtls where mst_id='$recipe_id' and status_active=1 and is_deleted=0 order by id";
	}
	$process_array=array();
	$nameArray=sql_select( $sql );
	foreach($nameArray as $row)
	{
		if (!in_array( $row[csf("sub_process_id")],$prev_process_array) )
		{
			$prev_process_array[$row[csf("sub_process_id")]]=$row[csf("sub_process_id")];
			$process_array[]=$row[csf("sub_process_id")];
		}
	}
    foreach($process_array as $sub_provcess_id)
	{
	?>
        <h3 align="left" id="accordion_h<? echo $sub_provcess_id; ?>" style="width:180px" class="accordion_h" onClick="fnc_item_details(<? echo $sub_provcess_id; ?>, '0')"><span id="accordion_h<? echo $sub_provcess_id; ?>span">+</span><? echo $dyeing_sub_process[$sub_provcess_id]; ?></h3>
	<?
	}
	exit();
}

if($action=="item_details")
{
	$data=explode("**",$data);
	$company_id=$data[0];
	$sub_process_id=$data[1];
	$update_id=$data[2];
	$recipe_id=$data[3];
	$dyeing_re_process=$data[4];
	$new_process=$data[5];
	//if($dyeing_re_process==2) $item_catg="6"; else $item_catg="5,6,7";
	$item_catg="5,6,7";
	$batch_weight=$data[6];
	$total_liquor=$data[7];
	$actual_batch_weight=$data[8];
	$actual_total_liquor=$data[9];
	
	/*$recipeData=sql_select("select a.total_liquor, b.batch_weight from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.id and a.id=$recipe_id");
	$total_liquor=$recipeData[0][csf('total_liquor')];
	$batch_weight=$recipeData[0][csf('batch_weight')];*/
	
	$item_group_arr=return_library_array( "select id,item_name from lib_item_group",'id','item_name');
	
	if($update_id!="")
	{	
		$ratio_arr=return_library_array("select prod_id,ratio from pro_recipe_entry_dtls where mst_id=$recipe_id and sub_process_id=$sub_process_id order by id",'prod_id','ratio');
		$iss_arr=return_library_array("select b.product_id, sum(b.required_qnty) as qnty from inv_issue_master a, dyes_chem_issue_dtls b, dyes_chem_requ_recipe_att c where a.req_no=c.mst_id and a.id=b.mst_id and a.entry_form=5 and a.issue_basis=7 and c.recipe_id=$update_id and b.sub_process=$sub_process_id group by b.product_id",'product_id','qnty');
	}
	
	$recipe_data_arr=array(); $recipe_prod_id_arr=array(); $product_data_arr=array();
	if($update_id=="")
	{
		if($new_process==1)
		{
			$sql="select id, item_category_id, item_group_id, sub_group_name, item_description, item_size, unit_of_measure, current_stock from product_details_master where company_id='$company_id' and item_category_id in($item_catg) and status_active=1 and is_deleted=0";
		}
		else
		{
			$recipeData=sql_select("select prod_id, item_lot, dose_base, ratio, seq_no from pro_recipe_entry_dtls where mst_id=$recipe_id and sub_process_id=$sub_process_id and status_active=1 and is_deleted=0 and ratio>0 order by seq_no");
			foreach($recipeData as $row)
			{
				$recipe_data_arr[$row[csf('prod_id')]][1]=$row[csf('item_lot')];
				$recipe_data_arr[$row[csf('prod_id')]][2]=$row[csf('dose_base')];
				$recipe_data_arr[$row[csf('prod_id')]][3]=$row[csf('ratio')];
				$recipe_data_arr[$row[csf('prod_id')]][4]=$row[csf('seq_no')];
				$recipe_prod_id_arr[]=$row[csf('prod_id')];
			}
			$sql="select id, item_category_id, item_group_id, sub_group_name, item_description, item_size, unit_of_measure, current_stock from product_details_master where company_id='$company_id' and item_category_id in($item_catg) and status_active=1 and is_deleted=0";
			
			/*$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.item_size, a.unit_of_measure, a.current_stock, b.item_lot, b.dose_base, b.ratio, b.seq_no from product_details_master a left join pro_recipe_entry_dtls b on a.id=b.prod_id and b.mst_id=$recipe_id and b.sub_process_id=$sub_process_id and b.status_active=1 and b.is_deleted=0 and b.ratio>0 where a.company_id='$company_id' and a.item_category_id in ($item_catg) and a.status_active=1 and a.is_deleted=0";*/
		}
	}
	else
	{
		$recipeData=sql_select("select prod_id, mst_id, id as dtls_id, item_lot, dose_base, ratio, seq_no, adj_type, adj_ratio, adj_perc, adj_qnty, new_item from pro_recipe_entry_dtls where mst_id=$update_id and sub_process_id=$sub_process_id and status_active=1 and is_deleted=0 and ratio>0 order by seq_no");
		foreach($recipeData as $row)
		{
			$recipe_data_arr[$row[csf('prod_id')]][1]=$row[csf('item_lot')];
			$recipe_data_arr[$row[csf('prod_id')]][2]=$row[csf('dose_base')];
			$recipe_data_arr[$row[csf('prod_id')]][3]=$row[csf('ratio')];
			$recipe_data_arr[$row[csf('prod_id')]][4]=$row[csf('seq_no')];
			$recipe_data_arr[$row[csf('prod_id')]][5]=$row[csf('mst_id')];
			$recipe_data_arr[$row[csf('prod_id')]][6]=$row[csf('dtls_id')];
			$recipe_data_arr[$row[csf('prod_id')]][7]=$row[csf('adj_type')];
			$recipe_data_arr[$row[csf('prod_id')]][8]=$row[csf('adj_perc')];
			$recipe_data_arr[$row[csf('prod_id')]][9]=$row[csf('adj_qnty')];
			$recipe_data_arr[$row[csf('prod_id')]][10]=$row[csf('new_item')];
			$recipe_data_arr[$row[csf('prod_id')]][11]=$row[csf('adj_ratio')];
			$recipe_prod_id_arr[]=$row[csf('prod_id')];
		}
		
		/*$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.item_size, a.unit_of_measure, a.current_stock, b.mst_id, b.id as dtls_id, b.item_lot, b.dose_base, b.ratio, b.seq_no, b.adj_type, b.adj_perc, b.adj_qnty, b.new_item from product_details_master a left join pro_recipe_entry_dtls b on a.id=b.prod_id and b.mst_id=$update_id and b.sub_process_id=$sub_process_id and b.status_active=1 and b.is_deleted=0 and b.ratio>0 where a.company_id='$company_id' and a.item_category_id in ($item_catg) and a.status_active=1 and a.is_deleted=0 order by b.seq_no, b.id";*/
		$sql="select id, item_category_id, item_group_id, sub_group_name, item_description, item_size, unit_of_measure, current_stock from product_details_master where company_id='$company_id' and item_category_id in($item_catg) and status_active=1 and is_deleted=0";
	}
	//echo $sql;
	$nameArray=sql_select( $sql );
	foreach($nameArray as $row)
	{
		$product_data_arr[$row[csf('id')]]=$row[csf('item_category_id')]."**".$row[csf('item_group_id')]."**".$row[csf('sub_group_name')]."**".$row[csf('item_description')]."**".$row[csf('item_size')]."**".$row[csf('unit_of_measure')]."**".$row[csf('current_stock')];
	}
	//print_r($recipe_prod_id_arr);
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1225" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="80">Item Category</th>
                <th width="80">Item Group</th>
                <th width="100">Item Description</th>
                <th width="80">Item Lot</th>
                <th width="40">UOM</th>
                <th width="70">Dose Base</th>
                <th width="55">Ratio</th>
                <th width="70">Pv. Recp Qty</th>
                <th width="70">Recipe Qty</th>
                <th width="75">Adj. Type</th>
                <th width="57">New Ratio</th>
                <th width="53">Req. %</th>
                <th width="72">Req. Qnty.</th>
                <th width="45">Seq. No</th>
                <th width="90">Sub Process</th>
                <th width="50">Prod. ID</th>
                <th>Stock Qty</th>
            </thead>
        </table>
        <div style="width:1225px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1207" class="rpt_table" id="tbl_list_search">
            	<tbody>
					<?
                        $i=1;
                        if(count($recipe_prod_id_arr)>0)
						{
							foreach($recipe_prod_id_arr as $prodId)
							{
								if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								
								$prodData=explode("**",$product_data_arr[$prodId]);
								$item_category_id=$prodData[0];
								$item_group_id=$prodData[1];
								$sub_group_name=$prodData[2];
								$item_description=$prodData[3];
								$item_size=$prodData[4];
								$unit_of_measure=$prodData[5];
								$current_stock=$prodData[6];
								
								$disbled=""; $disbled2="disabled='disabled'"; $disbled3="disabled='disabled'"; $disbledDropdown=1; $disbledDropdown2=0; 
								$prev_recipe_qty=0; $recipe_qty=0; $seq_no='';
								//$ratio=$selectResult[csf('ratio')];
								$item_lot=$recipe_data_arr[$prodId][1];
								$ratio=$recipe_data_arr[$prodId][3];
								$mst_id=$recipe_data_arr[$prodId][5];
								$dtls_id=$recipe_data_arr[$prodId][6];
								$adj_type=$recipe_data_arr[$prodId][7];
								$adj_perc=$recipe_data_arr[$prodId][8];
								$adj_qnty=$recipe_data_arr[$prodId][9];
								$new_item=$recipe_data_arr[$prodId][10];
								$adj_ratio=$recipe_data_arr[$prodId][11];
								
								//if($selectResult[csf('new_item')]==0 && $selectResult[csf('mst_id')]>0)
								if($new_item==0 && $mst_id>0)
								{
									$ratio=$ratio_arr[$prodId];
								}
								
								if($ratio>0)
								{
									//$selected_dose=$selectResult[csf('dose_base')];
									//$seq_no=$selectResult[csf('seq_no')];
									$selected_dose=$recipe_data_arr[$prodId][2];
									$seq_no=$recipe_data_arr[$prodId][4];
									$bgcolor="yellow";
									
									$disbled="disabled='disabled'";
									$disbledDropdown=0;	
									$disbledDropdown2=1;
									$disbled2="";
									$disbled3="";
									
									//if($selectResult[csf('new_item')]==0 || $selectResult[csf('new_item')]=="")
									if($new_item==0 || $new_item=="")
									{
										if($selected_dose==1) 
										{
											$recipe_qty=number_format(($total_liquor*$ratio)/1000,4);
											$prev_recipe_qty=number_format(($actual_total_liquor*$ratio)/1000,4);
										}
										else if($selected_dose==2) 
										{
											$recipe_qty=number_format(($batch_weight*$ratio)/100,4);
											$prev_recipe_qty=number_format(($actual_batch_weight*$ratio)/100,4);
											$disbled3="disabled='disabled'";
										}
									}
									else
									{
										$disbledDropdown2=0;
										$disbledDropdown=1;
										$disbled2="disabled='disabled'";	
										$disbled="";
									}
								}
								else
								{
									if($item_category_id==6) $selected_dose=2;
									else $selected_dose=1;
								}
	
								$iss_qty=$iss_arr[$prodId];
								if($update_id!="" && $ratio>0 && $iss_qty>0)
								{
									$disbled="disabled='disabled'";	
								}
								
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i; ?>"> 
									<td width="30" align="center" id="sl_<? echo $i; ?>"><? echo $i; ?></td>
									<td width="80" id="item_category_<? echo $i; ?>"><p><? echo $item_category[$item_category_id]; ?></p></td>	
									<td width="80" id="item_group_id_<? echo $i; ?>"><p><? echo $item_group_arr[$item_group_id]; ?></p></td>
									<td width="100" id="item_description_<? echo $i; ?>"><p><? echo $item_description." ".$item_size; ?></p></td> 
									<td width="80" id="item_lot_<? echo $i; ?>"><input type="text" name="txt_item_lot[]" id="txt_item_lot_<? echo $i; ?>" class="text_boxes" style="width:68px" onDblClick="openmypage_itemLot(<? echo $i; ?>)" placeholder="Browse" value="<? echo $item_lot; ?>">
									</td>
									<td width="40" align="center" id="uom_<? echo $i; ?>"><? echo $unit_of_measurement[$unit_of_measure]; ?>&nbsp;</td>
									<td width="70" align="center" id="dose_base_<? echo $i; ?>"><? echo create_drop_down("cbo_dose_base_$i", 68, $dose_base, "", 1, "-Select Dose Base-",$selected_dose,"",$disbledDropdown2); ?></td>
									<td width="55" align="center" id="ratio_<? echo $i; ?>"><input type="text" name="txt_ratio[]" id="txt_ratio_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px;" value="<? echo $ratio; ?>" onBlur="color_row(<? echo $i; ?>); seq_no_val(<? echo $i; ?>); " <? echo $disbled; ?>></td>
									<td width="68" style="padding-right:2px" align="right" id="prev_recipe_qty_<? echo $i; ?>"><? echo $prev_recipe_qty; ?></td>
									<td width="68" style="padding-right:2px" align="right" id="recipe_qty_<? echo $i; ?>"><? echo $recipe_qty; ?></td>
									<td width="75" align="center" id="adj_type_<? echo $i; ?>"><? echo create_drop_down("cbo_adj_type_$i", 70, $increase_decrease, "", 1, "- Select -",0,"",1);//calculate($i,'cbo_adj_type_')$disbledDropdown $selectResult[csf('adj_type')] ?></td>
									<td width="57" align="center" id="adj_ratio_<? echo $i; ?>"><input type="text" name="txt_adj_ratio[]" id="txt_adj_ratio_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" value="<? echo $adj_ratio; ?>" onKeyUp="calculate(<? echo $i; ?>,'txt_adj_ratio_')" <? echo $disbled3; ?>></td>
									<td width="53" align="center" id="adj_per_<? echo $i; ?>"><input type="text" name="txt_adj_per[]" id="txt_adj_per_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" value="<? echo $adj_perc; ?>" onKeyUp="calculate(<? echo $i; ?>,'txt_adj_per_')" <? echo $disbled2; ?>></td>
									<td width="72"><input type="text" name="adj_qnty[]" id="adj_qnty_<? echo $i;?>" class="text_boxes_numeric" value="<? echo $adj_qnty; ?>" onKeyUp="calculate(<? echo $i; ?>,'adj_qnty_')" style="width:58px" <? echo $disbled2; ?>></td>
									<td width="45" align="center" id="seqno_<? echo $i; ?>"><input type="text" name="txt_seqno[]" id="txt_seqno_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" value="<? echo $seq_no; ?>" onBlur="row_sequence(<? echo $i; ?>);"></td>
									<td width="90" id="sub_process_<? echo $i; ?>"><p><? echo $dyeing_sub_process[$sub_process_id]; ?></p></td>
									<td width="50" align="center" id="product_id_<? echo $i; ?>"><? echo $prodId; ?></td>
									<td align="right" id="stock_qty_<? echo $i; ?>"><? echo number_format($current_stock,2,'.',''); ?>
										<input type="hidden" name="updateIdDtls[]" id="updateIdDtls_<? echo $i; ?>" value="<? echo $dtls_id; ?>">
										<input type="hidden" name="product_id[]" id="product_id_<? echo $i; ?>" value="<? echo $prodId; ?>">
									</td>
								</tr>
								<?
								$i++;
							}
						}
						
						foreach($product_data_arr as $prodId=>$data)
						{
							if(!in_array($prodId,$recipe_prod_id_arr))
							{
								if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								
								$prodData=explode("**",$product_data_arr[$prodId]);
								$item_category_id=$prodData[0];
								$item_group_id=$prodData[1];
								$sub_group_name=$prodData[2];
								$item_description=$prodData[3];
								$item_size=$prodData[4];
								$unit_of_measure=$prodData[5];
								$current_stock=$prodData[6];
								
								$disbled=""; $disbled2="disabled='disabled'"; $disbledDropdown=1; $disbledDropdown2=0; $prev_recipe_qty=0; $recipe_qty=0; $seq_no='';
								//$ratio=$selectResult[csf('ratio')];
								$item_lot=$recipe_data_arr[$prodId][1];
								$ratio=$recipe_data_arr[$prodId][3];
								$mst_id=$recipe_data_arr[$prodId][5];
								$dtls_id=$recipe_data_arr[$prodId][6];
								$adj_type=$recipe_data_arr[$prodId][7];
								$adj_perc=$recipe_data_arr[$prodId][8];
								$adj_qnty=$recipe_data_arr[$prodId][9];
								$new_item=$recipe_data_arr[$prodId][10];
								$adj_ratio=$recipe_data_arr[$prodId][11];
								
								//if($selectResult[csf('new_item')]==0 && $selectResult[csf('mst_id')]>0)
								if($new_item==0 && $mst_id>0)
								{
									$ratio=$ratio_arr[$prodId];
								}
								
								if($ratio>0)
								{
									//$selected_dose=$selectResult[csf('dose_base')];
									//$seq_no=$selectResult[csf('seq_no')];
									$selected_dose=$recipe_data_arr[$prodId][2];
									$seq_no=$recipe_data_arr[$prodId][4];
									$bgcolor="yellow";
									
									$disbled="disabled='disabled'";
									$disbledDropdown=0;	
									$disbledDropdown2=1;
									$disbled2="";
									
									//if($selectResult[csf('new_item')]==0 || $selectResult[csf('new_item')]=="")
									if($new_item==0 || $new_item=="")
									{
										if($selected_dose==1) 
										{
											$recipe_qty=number_format(($total_liquor*$ratio)/1000,4);
											$prev_recipe_qty=number_format(($actual_total_liquor*$ratio)/1000,4);
										}
										else if($selected_dose==2) 
										{
											$recipe_qty=number_format(($batch_weight*$ratio)/100,4);
											$prev_recipe_qty=number_format(($actual_batch_weight*$ratio)/100,4);
										}
									}
									else
									{
										$disbledDropdown2=0;
										$disbledDropdown=1;
										$disbled2="disabled='disabled'";	
										$disbled="";
									}
								}
								else
								{
									if($item_category_id==6) $selected_dose=2;
									else $selected_dose=1;
								}
	
								$iss_qty=$iss_arr[$prodId];
								if($update_id!="" && $ratio>0 && $iss_qty>0)
								{
									$disbled="disabled='disabled'";	
								}
								
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i; ?>"> 
									<td width="30" align="center" id="sl_<? echo $i; ?>"><? echo $i; ?></td>
									<td width="80" id="item_category_<? echo $i; ?>"><p><? echo $item_category[$item_category_id]; ?></p></td>	
									<td width="80" id="item_group_id_<? echo $i; ?>"><p><? echo $item_group_arr[$item_group_id]; ?></p></td>
									<td width="100" id="item_description_<? echo $i; ?>"><p><? echo $item_description." ".$item_size; ?></p></td> 
									<td width="80" id="item_lot_<? echo $i; ?>"><input type="text" name="txt_item_lot[]" id="txt_item_lot_<? echo $i; ?>" class="text_boxes" style="width:68px" onDblClick="openmypage_itemLot(<? echo $i; ?>)" placeholder="Browse" value="<? echo $item_lot; ?>">
									</td>
									<td width="40" align="center" id="uom_<? echo $i; ?>"><? echo $unit_of_measurement[$unit_of_measure]; ?>&nbsp;</td>
									<td width="70" align="center" id="dose_base_<? echo $i; ?>"><? echo create_drop_down("cbo_dose_base_$i", 68, $dose_base, "", 1, "-Select Dose Base-",$selected_dose,"",$disbledDropdown2); ?></td>
									<td width="55" align="center" id="ratio_<? echo $i; ?>"><input type="text" name="txt_ratio[]" id="txt_ratio_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px;" value="<? echo $ratio; ?>" onBlur="color_row(<? echo $i; ?>); seq_no_val(<? echo $i; ?>); " <? echo $disbled; ?>></td>
									<td width="68" style="padding-right:2px" align="right" id="prev_recipe_qty_<? echo $i; ?>"><? echo $prev_recipe_qty; ?></td>
									<td width="68" style="padding-right:2px" align="right" id="recipe_qty_<? echo $i; ?>"><? echo $recipe_qty; ?></td>
									<td width="75" align="center" id="adj_type_<? echo $i; ?>"><? echo create_drop_down("cbo_adj_type_$i", 70, $increase_decrease, "", 1, "- Select -",0,"",1);//calculate($i,'cbo_adj_type_')$disbledDropdown $selectResult[csf('adj_type')] ?></td>
									<td width="57" align="center" id="adj_ratio_<? echo $i; ?>"><input type="text" name="txt_adj_ratio[]" id="txt_adj_ratio_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" value="<? echo $adj_ratio; ?>" onKeyUp="calculate(<? echo $i; ?>,'txt_adj_ratio_')" <? echo $disbled2; ?>></td>
									<td width="53" align="center" id="adj_per_<? echo $i; ?>"><input type="text" name="txt_adj_per[]" id="txt_adj_per_<? echo $i; ?>" class="text_boxes_numeric" style="width:40px" value="<? echo $adj_perc; ?>" onKeyUp="calculate(<? echo $i; ?>,'txt_adj_per_')" <? echo $disbled2; ?>></td>
									<td width="72"><input type="text" name="adj_qnty[]" id="adj_qnty_<? echo $i;?>" class="text_boxes_numeric" value="<? echo $adj_qnty; ?>" onKeyUp="calculate(<? echo $i; ?>,'adj_qnty_')" style="width:58px" <? echo $disbled2; ?>></td>
									<td width="45" align="center" id="seqno_<? echo $i; ?>"><input type="text" name="txt_seqno[]" id="txt_seqno_<? echo $i; ?>" class="text_boxes_numeric" style="width:30px" value="<? echo $seq_no; ?>" onBlur="row_sequence(<? echo $i; ?>);"></td>
									<td width="90" id="sub_process_<? echo $i; ?>"><p><? echo $dyeing_sub_process[$sub_process_id]; ?></p></td>
									<td width="50" align="center" id="product_id_<? echo $i; ?>"><? echo $prodId; ?></td>
									<td align="right" id="stock_qty_<? echo $i; ?>"><? echo number_format($current_stock,2,'.',''); ?>
										<input type="hidden" name="updateIdDtls[]" id="updateIdDtls_<? echo $i; ?>" value="<? echo $dtls_id; ?>">
										<input type="hidden" name="product_id[]" id="product_id_<? echo $i; ?>" value="<? echo $prodId; ?>">
									</td>
								</tr>
								<?
								$i++;
							}
						}
                    ?>
           		</tbody>
            </table>
        </div>
	</div> 
<?
	exit();	
}

if ($action=="itemLot_popup")
{
	echo load_html_head_contents("Item Lot Info", "../../", 1, 1,'',1,'');
	extract($_REQUEST);
?>	
	<script>
	var selected_id = new Array();
	
	function toggle( x, origColor ) 
	{
		var newColor = 'yellow';
		if ( x.style ) {
			x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
		}
	}
		
	function js_set_value(id)
	{
		var str=id.split("_");
		toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFFF' );
		str=str[1];
	
		if( jQuery.inArray(  str , selected_id ) == -1 ) {
			selected_id.push( str );
		}
		else {
			for( var i = 0; i < selected_id.length; i++ ) {
				if( selected_id[i] == str  ) break;
			}
			selected_id.splice( i, 1 );
		}
		var id = '';
		for( var i = 0; i < selected_id.length; i++ ) {
			id += selected_id[i] + ',';
		}
		id = id.substr( 0, id.length - 1 );
		$('#item_lot').val( id );
	} 
    </script>
    <input type="hidden" id="item_lot" />
    <?
	if($db_type==0)
	{
		$sql="SELECT distinct batch_lot from inv_transaction where prod_id='$txt_prod_id' and status_active=1 and is_deleted=0 and batch_lot!=''"; 
	}
	else if($db_type==2)
	{
		$sql="SELECT distinct batch_lot from inv_transaction where prod_id='$txt_prod_id' and status_active=1 and is_deleted=0 and batch_lot is not null"; 
	}
	//echo $sql;
		
	echo create_list_view("list_view", "Item Lot", "200","330","250",0, $sql , "js_set_value", "batch_lot", "", 1, "", 0 , "batch_lot", "recipe_entry_controller",'setFilterGrid("list_view",-1);','0','',1) ;
	die; 
}


if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if ($operation==0)  // Insert Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
	 	
		$recipe_update_id='';
		if(str_replace("'","",$update_id)=="")
		{
			$id=return_next_id( "id","pro_recipe_entry_mst", 1 ) ;
					 
			$field_array="id, entry_form, dyeing_re_process, recipe_id, labdip_no, company_id, location_id, recipe_description, batch_id, new_batch_weight, method, recipe_date, order_source, style_or_order, booking_id, color_id, buyer_id, color_range, total_liquor, batch_ratio, liquor_ratio, remarks, inserted_by, insert_date";
			//echo $txt_liquor;
			$data_array="(".$id.",60,".$cbo_dyeing_re_process.",".$txt_recipe_no.",".$txt_labdip_no.",".$cbo_company_id.",".$cbo_location.",".$txt_recipe_des.",".$txt_batch_id.",".$txt_batch_weight.",".$cbo_method.",".$txt_recipe_date.",".$cbo_order_source.",".$txt_booking_no.",".$txt_booking_id.",".$txt_color_id.",".$cbo_buyer_name.",".$cbo_color_range.",".$txt_liquor.",".$txt_batch_ratio.",".$txt_liquor_ratio.",".$txt_remarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			$recipe_update_id=$id;
		}
		else
		{
			if(is_duplicate_field( "sub_process_id", "pro_recipe_entry_dtls", "mst_id=$update_id and sub_process_id=$cbo_sub_process" )==1)
			{
				echo "11**0"; 
				die;			
			}
			
			$field_array_update="recipe_id*labdip_no*location_id*recipe_description*batch_id*new_batch_weight*method*recipe_date*order_source*style_or_order*color_id*buyer_id*color_range*booking_id*total_liquor*batch_ratio*liquor_ratio*remarks*updated_by*update_date";
			
			$data_array_update=$txt_recipe_no."*".$txt_labdip_no."*".$cbo_location."*".$txt_recipe_des."*".$txt_batch_id."*".$txt_batch_weight."*".$cbo_method."*".$txt_recipe_date."*".$cbo_order_source."*".$txt_booking_no."*".$txt_color_id."*".$cbo_buyer_name."*".$cbo_color_range."*".$txt_booking_id."*".$txt_liquor."*".$txt_batch_ratio."*".$txt_liquor_ratio."*".$txt_remarks."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			$recipe_update_id=str_replace("'","",$update_id);
		}

		$field_array_dtls="id,mst_id,sub_process_id,prod_id,item_lot,dose_base,ratio,seq_no,adj_type,adj_ratio,adj_perc,adj_qnty,new_item,new_batch_weight,new_total_liquor,inserted_by,insert_date"; 
		$dtls_id=return_next_id( "id","pro_recipe_entry_dtls", 1 ) ;
		
		$txt_batch_weight=str_replace("'","",$txt_batch_weight);
		$txt_liquor=str_replace("'","",$txt_liquor);
		
		for($i=1;$i<=$total_row;$i++)
		{
			$product_id="product_id_".$i;  
			$txt_item_lot="txt_item_lot_".$i;
			$cbo_dose_base="cbo_dose_base_".$i;
			$txt_ratio="txt_ratio_".$i; 
			$txt_seqno="txt_seqno_".$i;
			$recipe_qty="recipe_qty_".$i;
			$cbo_adj_type="cbo_adj_type_".$i;
			$txt_adj_per="txt_adj_per_".$i;
			$adj_qnty="adj_qnty_".$i;
			$adj_ratio="txt_adj_ratio_".$i;
			
			$tot_qty=0; $new_item=1;
			
			if(str_replace("'","",$$adj_qnty)>0)
			{
				/*if(str_replace("'","",$$cbo_adj_type)==1) $tot_qty=str_replace("'","",$$recipe_qty)+str_replace("'","",$$adj_qnty);
				else if(str_replace("'","",$$cbo_adj_type)==2) $tot_qty=str_replace("'","",$$recipe_qty)-str_replace("'","",$$adj_qnty);
				else $tot_qty=str_replace("'","",$$recipe_qty);*/
				
				$tot_qty=str_replace("'","",$$adj_qnty);
				if(str_replace("'","",$$cbo_dose_base)==1) 
				{
					$ratio=number_format(($tot_qty*1000)/$txt_liquor,4);
				}
				else if(str_replace("'","",$$cbo_dose_base)==2) 
				{
					$ratio=number_format(($tot_qty*100)/$txt_batch_weight,4);
				}
				$new_item=0;
			}
			else $ratio=str_replace("'","",$$txt_ratio);
			
			if ($data_array_dtls!="") $data_array_dtls .=",";
			$data_array_dtls.="(".$dtls_id.",".$recipe_update_id.",".$cbo_sub_process.",'".str_replace("'","",$$product_id)."','".str_replace("'","",$$txt_item_lot)."','".str_replace("'","",$$cbo_dose_base)."','".$ratio."','".str_replace("'","",$$txt_seqno)."','".str_replace("'","",$$cbo_adj_type)."','".str_replace("'","",$$adj_ratio)."','".str_replace("'","",$$txt_adj_per)."','".str_replace("'","",$$adj_qnty)."',".$new_item.",".$txt_batch_weight.",".$txt_liquor.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
			
			$dtls_id=$dtls_id+1;
		}
		
		if(str_replace("'","",$update_id)=="")
		{
			$rID=sql_insert("pro_recipe_entry_mst",$field_array,$data_array,0);
		}
		else
		{
			$rID=sql_update("pro_recipe_entry_mst",$field_array_update,$data_array_update,"id",$update_id,1);
		}
		
		//echo "insert into pro_recipe_entry_mst (".$field_array.") values ".$data_array;die;
		$rID2=sql_insert("pro_recipe_entry_dtls",$field_array_dtls,$data_array_dtls,1);

		//echo $rID."&&".$rID2;die;	
		if($db_type==0)
		{
			if($rID && $rID2)
			{
				mysql_query("COMMIT");  
				echo "0**".$recipe_update_id."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**0";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2)
			{
				oci_commit($con);
				echo "0**".$recipe_update_id."**0";
			}
			else
			{	oci_rollback($con);
				echo "5**0**0";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)   // Update Here
	{ 
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array_update="recipe_id*labdip_no*location_id*recipe_description*batch_id*new_batch_weight*method*recipe_date*order_source*style_or_order*color_id*buyer_id*color_range*booking_id*total_liquor*batch_ratio*liquor_ratio*remarks*updated_by*update_date";
			
		$data_array_update=$txt_recipe_no."*".$txt_labdip_no."*".$cbo_location."*".$txt_recipe_des."*".$txt_batch_id."*".$txt_batch_weight."*".$cbo_method."*".$txt_recipe_date."*".$cbo_order_source."*".$txt_booking_no."*".$txt_color_id."*".$cbo_buyer_name."*".$cbo_color_range."*".$txt_booking_id."*".$txt_liquor."*".$txt_batch_ratio."*".$txt_liquor_ratio."*".$txt_remarks."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$field_array_dtls="id,mst_id,sub_process_id,prod_id,item_lot,dose_base,ratio,seq_no,adj_type,adj_ratio,adj_perc,adj_qnty,new_item,new_batch_weight,new_total_liquor,inserted_by,insert_date"; 
		$field_array_dtls_update="prod_id*item_lot*dose_base*ratio*seq_no*sub_process_id*adj_type*adj_ratio*adj_perc*adj_qnty*new_batch_weight*new_total_liquor*updated_by*update_date";
		$dtls_id=return_next_id( "id","pro_recipe_entry_dtls", 1 ) ;
		
		$txt_batch_weight=str_replace("'","",$txt_batch_weight);
		$txt_liquor=str_replace("'","",$txt_liquor);
		
		for($i=1;$i<=$total_row;$i++)
		{
			$product_id="product_id_".$i;  
			$txt_item_lot="txt_item_lot_".$i;
			$cbo_dose_base="cbo_dose_base_".$i;
			$txt_ratio="txt_ratio_".$i;
			$txt_seqno="txt_seqno_".$i;
			$recipe_qty="recipe_qty_".$i;
			$cbo_adj_type="cbo_adj_type_".$i;
			$txt_adj_per="txt_adj_per_".$i;
			$adj_qnty="adj_qnty_".$i;
			$adj_ratio="txt_adj_ratio_".$i;
			$updateIdDtls="updateIdDtls_".$i;
			
			$tot_qty=0; $new_item=1;
			if(str_replace("'","",$$adj_qnty)>0)
			{
				/*if(str_replace("'","",$$cbo_adj_type)==1) $tot_qty=str_replace("'","",$$recipe_qty)+str_replace("'","",$$adj_qnty);
				else if(str_replace("'","",$$cbo_adj_type)==2) $tot_qty=str_replace("'","",$$recipe_qty)-str_replace("'","",$$adj_qnty);
				else $tot_qty=str_replace("'","",$$recipe_qty);*/
				
				$tot_qty=str_replace("'","",$$adj_qnty);
				if(str_replace("'","",$$cbo_dose_base)==1) 
				{
					$ratio=number_format(($tot_qty*1000)/$txt_liquor,4);
				}
				else if(str_replace("'","",$$cbo_dose_base)==2) 
				{
					$ratio=number_format(($tot_qty*100)/$txt_batch_weight,4);
				}
				$new_item=0;
			}
			else $ratio=str_replace("'","",$$txt_ratio);
			
			if(str_replace("'","",$$updateIdDtls)!="")
			{
				$id_arr[]=str_replace("'",'',$$updateIdDtls);
				$data_array_dtls_update[str_replace("'",'',$$updateIdDtls)] = explode("*",(str_replace("'","",$$product_id)."*'".str_replace("'","",$$txt_item_lot)."'*'".str_replace("'","",$$cbo_dose_base)."'*'".$ratio."'*'".str_replace("'","",$$txt_seqno)."'*".$cbo_sub_process."*'".str_replace("'","",$$cbo_adj_type)."'*'".str_replace("'","",$$adj_ratio)."'*'".str_replace("'","",$$txt_adj_per)."'*'".str_replace("'","",$$adj_qnty)."'*'".$txt_batch_weight."'*'".$txt_liquor."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
			}
			else
			{
				if($data_array_dtls!="") $data_array_dtls .=",";
				$data_array_dtls.="(".$dtls_id.",".$update_id.",".$cbo_sub_process.",'".str_replace("'","",$$product_id)."','".str_replace("'","",$$txt_item_lot)."','".str_replace("'","",$$cbo_dose_base)."','".$ratio."','".str_replace("'","",$$txt_seqno)."','".str_replace("'","",$$cbo_adj_type)."','".str_replace("'","",$$adj_ratio)."','".str_replace("'","",$$txt_adj_per)."','".str_replace("'","",$$adj_qnty)."',".$new_item.",".$txt_batch_weight.",".$txt_liquor.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
				
				$dtls_id=$dtls_id+1;
			}
		}
		
		//echo "10**";die;
		// Update
		$rID=sql_update("pro_recipe_entry_mst",$field_array_update,$data_array_update,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; 
		
		if(count($data_array_dtls_update)>0)
		{
			$rID2=execute_query(bulk_update_sql_statement( "pro_recipe_entry_dtls", "id", $field_array_dtls_update, $data_array_dtls_update, $id_arr ),1);
			//echo bulk_update_sql_statement( "pro_recipe_entry_dtls", "id", $field_array_dtls_update, $data_array_dtls_update, $id_arr );die;
			if($flag==1) 
			{	
				if($rID2) $flag=1; else $flag=0; 
			}  
		}
		
		if($data_array_dtls!="")
		{
			//echo "insert into pro_recipe_entry_dtls (".$field_array_dtls.") Values ".$data_array_dtls."";die;
			$rID2=sql_insert("pro_recipe_entry_dtls",$field_array_dtls,$data_array_dtls,1);
			if($flag==1) 
			{
				if($rID2) $flag=1; else $flag=0; 
			} 
		}
		
		if($db_type==0)
		{
			$reqsn_update=execute_query("update dyes_chem_issue_requ_mst a, dyes_chem_requ_recipe_att b set a.is_apply_last_update=2, a.updated_by=".$_SESSION['logic_erp']['user_id'].", a.update_date='".$pc_date_time."' where a.id=b.mst_id and b.recipe_id=".$update_id);
		}
		else
		{
			$reqsn_update=execute_query("update dyes_chem_issue_requ_mst a set a.is_apply_last_update=2, a.updated_by=".$_SESSION['logic_erp']['user_id'].", a.update_date='".$pc_date_time."' where exists( select b.mst_id from dyes_chem_requ_recipe_att b where a.id=b.mst_id and b.recipe_id=".$update_id.")");
		}
		
		$reqsn_update_att=execute_query("update dyes_chem_requ_recipe_att set is_apply_last_update=2 where recipe_id=".$update_id);
		
		if($flag==1) 
		{
			if($reqsn_update && $reqsn_update_att) 
			{
				$flag=1;
			}
			else 
			{
				$flag=0; 
			}
		} 
			
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**0**1";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "1**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				oci_rollback($con);
				echo "6**0**1";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==2)   // Delete Here
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
				
		$rID = sql_delete("pro_recipe_entry_dtls","updated_by*update_date*status_active*is_deleted","".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1",'mst_id*sub_process_id',$update_id."*".$cbo_sub_process,1);
					
		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");  
				echo "2**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "7**".str_replace("'", '', $update_id)."**0";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID)
			{
				oci_commit($con);   
				echo "2**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				oci_rollback($con);
				echo "7**".str_replace("'", '', $update_id)."**0";
			}
		}
		disconnect($con);
		die;
	}
}

if ($action=="systemid_popup")
{
	echo load_html_head_contents("Recipe Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script>
		function js_set_value(id)
		{
			$('#hidden_update_id').val(id);
			parent.emailwindow.hide();
		}
    </script>
</head>

<body>
<div align="center" style="width:100%;">
    <form name="searchlabdipfrm" id="searchlabdipfrm">
        <fieldset style="width:860px;">
        <legend>Enter search words</legend>
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="800" class="rpt_table">
                <thead>
                 	<tr>
                        <th colspan="5"><? echo create_drop_down( "cbo_string_search_type", 130, $string_search_type,'', 1, "-- Searching Type --" ); ?></th>
                    </tr>
                    <tr>
                        <th>Recipe Date Range</th>
                        <th>System ID</th>
                        <th width="150">Labdip No</th>
                        <th width="150">Recipe Description</th>
                        <th>
                            <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                            <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                            <input type="hidden" name="hidden_update_id" id="hidden_update_id" class="text_boxes" value="">
                        </th>
                    </tr>
                </thead>
                <tr class="general">
                    <td>
                        <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px;">
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_sysId" id="txt_search_sysId" placeholder="Search" />
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_labdip" id="txt_search_labdip" placeholder="Search" />
                    </td>
                    <td>
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_recDes" id="txt_search_recDes" placeholder="Search" />
                    </td>
                    <td>
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_labdip').value+'_'+document.getElementById('txt_search_sysId').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value+'_'+document.getElementById('txt_search_recDes').value+'_'+document.getElementById('cbo_string_search_type').value, 'recipe_search_list_view', 'search_div', 'dyeing_re_process_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
                <tr>
                    <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
            </table>
            <div style="width:100%; margin-top:5px; margin-left:3px;" id="search_div" align="left"></div>
    	</fieldset>
    </form>
</div>
</body>
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="recipe_search_list_view")
{
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$data = explode("_",$data);
	$labdip=$data[0];
	$sysid=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];
	$rec_des =trim($data[5]);
	$search_type =$data[6];

	if($start_date!="" && $end_date!="")
	{
		 if($db_type==0) 
		 {
			$date_cond="and recipe_date between '".change_date_format(trim($start_date), "yyyy-mm-dd","-",1)."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-",1)."'";
		 }
		 else if($db_type==2) 
		 {
			$date_cond="and recipe_date between '".change_date_format(trim($start_date), "mm-dd-yyyy","/",1)."' and '".change_date_format(trim($end_date), "mm-dd-yyyy", "/",1)."'";
		 }
	}
	else
	{
		$date_cond="";
	}
	
	if($search_type==1)
	{
		if ($labdip!='') $labdip_cond=" and labdip_no='$labdip'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and id=$sysid"; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and recipe_description='$rec_des'"; else $rec_des_cond="";
	}
	else if($search_type==4 || $search_type==0)
	{
		if ($labdip!='') $labdip_cond=" and labdip_no like '%$labdip%'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and id like '%$sysid%' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and recipe_description like '%$rec_des%'"; else $rec_des_cond="";
	}
	else if($search_type==2)
	{
		if ($labdip!='') $labdip_cond=" and labdip_no like '$labdip%'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and id like '$sysid%' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and recipe_description like '$rec_des%'"; else $rec_des_cond="";
	}
	else if($search_type==3)
	{
		if ($labdip!='') $labdip_cond=" and labdip_no like '%$labdip'"; else $labdip_cond="";
		if ($sysid!='') $sysid_cond=" and id like '%$sysid' "; else $sysid_cond="";
		if ($rec_des!='') $rec_des_cond=" and recipe_description like '%$rec_des'"; else $rec_des_cond="";
	}
	
	$sql = "select id, labdip_no, recipe_description, recipe_date, order_source, style_or_order, buyer_id, color_id, color_range from pro_recipe_entry_mst where company_id='$company_id' and entry_form=60 and status_active=1 and is_deleted=0 $labdip_cond $sysid_cond $rec_des_cond $date_cond order by id DESC"; 
	//echo $sql;
	
	$arr=array(4=>$knitting_source,6=>$buyer_arr,7=>$color_arr,8=>$color_range);
	
	echo create_list_view("tbl_list_search", "ID,Labdip No,Recipe Description,Recipe Date,Order Source,Booking,Buyer,Color,Color Range", "50,90,130,70,80,110,100,70,90","850","230",0, $sql, "js_set_value", "id", "", 1, "0,0,0,0,order_source,0,buyer_id,color_id,color_range", $arr, "id,labdip_no,recipe_description,recipe_date,order_source,style_or_order,buyer_id,color_id,color_range","","",'0,0,0,3,0,0,0,0,0','');
	
	exit();
}

if($action=="recipe_entry_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name");
	$party_library=return_library_array( "select id, supplier_name from lib_supplier", "id","supplier_name");
	$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id","buyer_name");
	$order_array=return_library_array( "select id, order_no from subcon_ord_dtls", "id","order_no");
	$po_arr=return_library_array( "select id,po_number from wo_po_break_down",'id','po_number');
	$item_group_arr=return_library_array( "select id,item_name from lib_item_group",'id','item_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	$batch_array=array();
	if($db_type==0)
	{
		$sql = "select a.id, a.batch_no, a.entry_form, a.total_trims_weight, group_concat(b.po_id) as po_id, group_concat(b.prod_id) as prod_id, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a,  pro_batch_create_dtls b where a.id=b.mst_id and a.company_id='$data[0]' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id order by a.id DESC"; 
	}
	elseif($db_type==2)
	{
		$sql = "select a.id, a.batch_no,a.entry_form, a.total_trims_weight, listagg(b.po_id,',') within group (order by b.po_id) as po_id, listagg(b.prod_id,',') within group (order by b.prod_id) as prod_id,  sum(b.batch_qnty) as batch_qnty  from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.company_id='$data[0]' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.entry_form, a.total_trims_weight order by a.id DESC"; 
	}	
	//echo $sql;
	$result_sql=sql_select($sql);
	foreach ($result_sql as $row)
	{
		$order_no='';
		$order_id=array_unique(explode(",",$row[csf("po_id")]));
		if($row[csf("entry_form")]==36)
		{
			$batch_type="<b> SUBCONTRACT ORDER </b>";
			foreach($order_id as $val)
			{
				if($order_no=="") $order_no=$order_array[$val]; else $order_no.=", ".$order_array[$val];
			}
		}
		else
		{
			$batch_type="<b> SELF ORDER </b>";
			foreach($order_id as $val)
			{
				if($order_no=="") $order_no=$po_arr[$val]; else $order_no.=", ".$po_arr[$val];
			}
		}
		$batch_array[$row[csf("id")]]['batch_no']=$row[csf("batch_no")];
		$batch_array[$row[csf("id")]]['total_trims_weight']=$row[csf("total_trims_weight")];
		$batch_array[$row[csf("id")]]['batch_qty']=$row[csf("batch_qnty")];
		$batch_array[$row[csf("id")]]['order']=$order_no;
		$batch_array[$row[csf("id")]]['batch_type']=$batch_type;
	}
	
	/*$recipeData=sql_select("select a.total_liquor, b.batch_weight from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.id and a.id=$recipe_id");
	$total_liquor=$recipeData[0][csf('total_liquor')];
	$batch_weight=$recipeData[0][csf('batch_weight')];
	
	$ratio_arr=return_library_array( "select prod_id, ratio from pro_recipe_entry_dtls where mst_id=$recipe_id and sub_process_id=$sub_process_id order by id",'prod_id','ratio');*/
	
	$sql_mst="select id, recipe_id, labdip_no, company_id, location_id, recipe_description, batch_id, new_batch_weight, method, recipe_date, order_source, style_or_order, booking_id, total_liquor, batch_ratio, liquor_ratio, remarks, buyer_id, color_id, color_range, remarks from pro_recipe_entry_mst where id='$data[1]'";
	$dataArray=sql_select($sql_mst);
	$recipe_id=$dataArray[0][csf('recipe_id')];
	$total_liquor=$dataArray[0][csf('total_liquor')];
	$batch_weight=$dataArray[0][csf('new_batch_weight')];
	
	/*$recipeData=sql_select("select a.total_liquor, b.batch_weight from pro_recipe_entry_mst a, pro_batch_create_mst b where a.batch_id=b.id and a.id=$recipe_id");
	$total_liquor=$recipeData[0][csf('total_liquor')];
	$batch_weight=$recipeData[0][csf('batch_weight')];*/
	$ratio_arr=array();
	$prevRatioData=sql_select( "select prod_id, sub_process_id, ratio from pro_recipe_entry_dtls where mst_id=$recipe_id");
	foreach($prevRatioData as $prevRow)
	{
		$ratio_arr[$prevRow[csf('sub_process_id')]][$prevRow[csf('prod_id')]]=$prevRow[csf('ratio')];
	}
	//print_r($ratio_arr);
	?>
    <div style="width:930px; font-size:6px">
         <table width="930" cellspacing="0" align="right" border="0">
            <tr>
                <td colspan="6" align="center" style="font-size:x-large"><strong><? echo $company_library[$data[0]]; ?></strong></td>
            </tr>
            <tr>
                <td colspan="6" align="center">
                    <?
                        $nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
                        foreach ($nameArray as $result)
                        { 
                        ?>
                            Plot No: <? echo $result[csf('plot_no')]; ?> 
                            Level No: <? echo $result[csf('level_no')]; ?>
                            Road No: <? echo $result[csf('road_no')]; ?> 
                            Block No: <? echo $result[csf('block_no')]; ?> 
                            Zip Code: <? echo $result[csf('zip_code')]; 
                        }
                    ?> 
                </td>
            </tr>           
        	<tr>
                <td colspan="6" align="center" style="font-size:20px"><u><strong><? echo $data[3]; ?></strong></u></td>
            </tr>
            <tr>
                <td width="140"><strong>System ID:</strong></td> <td width="175"><? echo $dataArray[0][csf('id')]; ?></td>
                <td width="130"><strong>Labdip No: </strong></td><td width="175"> <? echo $dataArray[0][csf('labdip_no')]; ?></td>
                <td width="130"><strong>Recipe Desc.:</strong></td> <td width="175"><? echo $dataArray[0][csf('recipe_description')]; ?></td>
            </tr>
            <tr>
                <td><strong>Batch No:</strong></td> <td><? echo $batch_array[$dataArray[0][csf('batch_id')]]['batch_no']; ?></td>
                <td><strong>Recipe Date:</strong></td><td> <? echo change_date_format($dataArray[0][csf('recipe_date')]); ?></td>
                <td><strong>Order Source:</strong></td> <td><? echo $order_source[$dataArray[0][csf('order_source')]]; ?></td>
            </tr>
            <tr>
                <td><strong>Buyer Name:</strong></td> <td><? echo $buyer_library[$dataArray[0][csf('buyer_id')]]; ?></td>
                <td><strong>Booking:</strong></td> <td><? echo $dataArray[0][csf('style_or_order')]; ?></td>
                <td><strong>Color:</strong></td><td> <? echo $color_arr[$dataArray[0][csf('color_id')]]; ?></td>
            </tr>
            <tr>
                <td><strong>Color Range:</strong></td> <td><? echo $color_range[$dataArray[0][csf('color_range')]]; ?></td>
                <td><strong>B/L Ratio:</strong></td> <td><? echo $dataArray[0][csf('batch_ratio')].':'.$dataArray[0][csf('liquor_ratio')]; ?></td>
                <td><strong>Total Liquor:</strong></td><td> <? echo $dataArray[0][csf('total_liquor')]; ?></td>
            </tr>
            <tr>
            	<td><strong>Batch Weight:</strong></td><td><? echo $batch_array[$dataArray[0][csf('batch_id')]]['batch_qty']; ?></td>
                <td><strong>Trims Weight:</strong></td> <td><? echo $batch_array[$dataArray[0][csf('batch_id')]]['total_trims_weight']; ?></td>
                <td><strong>Order No:</strong></td> <td><? echo $batch_array[$dataArray[0][csf('batch_id')]]['order']; ?></td>
            </tr>
            <tr>
                <td><strong>New Batch Weight:</strong></td><td><? echo $batch_weight; ?></td>
                <td><strong>Method:</strong></td><td><? echo $dyeing_method[$dataArray[0][csf('method')]]; ?></td>
            </tr>
            <tr>
                <td><strong>Remarks:</strong></td> <td colspan="5"><? echo$dataArray[0][csf('remarks')]; ?></td>
            </tr>
        </table>
        <br>
        <div style="width:100%;">
		<table align="right" cellspacing="0" width="930"  border="1" rules="all" class="rpt_table" >
            <thead bgcolor="#dddddd" align="center">
                <th width="30">SL</th>
                <th width="110">Item Category</th>
                <th width="110">Item Group</th>
                <th width="130">Item Description</th> 
                <th width="80">Item Lot</th>
                <th width="50">UOM</th>
                <th width="70">Dose Base</th>                   
                <th width="80">Prev Ratio</th>
                <th width="70">Recipe Qty.</th>
                <th width="70">Req. Qty.</th>
                <th>Ratio</th>
            </thead>         
         <?	
			$i=1;  $j=1;
			$mst_id=$data[1];
			$com_id=$data[0];
			
			$process_array=array(); $sub_process_data_array=array();
			$sql="select id, sub_process_id as sub_process_id from pro_recipe_entry_dtls where mst_id=$mst_id and status_active=1 and is_deleted=0 order by id";
			$nameArray=sql_select( $sql );
			foreach($nameArray as $row)
			{
				if (!in_array( $row[csf("sub_process_id")],$process_array) )
				{
					$process_array[]=$row[csf("sub_process_id")];
				}
			}
			
			if($db_type==2)
			{
				$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.item_size, a.unit_of_measure, b.id as dtls_id, b.sub_process_id, b.prod_id, b.item_lot, b.dose_base, b.ratio, b.adj_type, b.adj_perc, b.adj_qnty, b.new_item, b.new_batch_weight, b.new_total_liquor from product_details_master a, pro_recipe_entry_dtls b where a.id=b.prod_id and b.mst_id=$mst_id and b.status_active=1 and b.is_deleted=0 and a.company_id='$com_id' and a.item_category_id in(5,6,7) and a.status_active=1 and a.is_deleted=0 and b.ratio>0 order by b.sub_process_id, b.seq_no";
			}
			else if($db_type==0)
			{
				$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.item_size, a.unit_of_measure, b.id as dtls_id, b.sub_process_id, b.prod_id, b.item_lot, b.dose_base, b.ratio, b.adj_type, b.adj_perc, b.adj_qnty, b.new_item, b.new_batch_weight, b.new_total_liquor from product_details_master a, pro_recipe_entry_dtls b where a.id=b.prod_id and b.mst_id=$mst_id and b.status_active=1 and b.is_deleted=0 and a.company_id='$com_id' and a.item_category_id in(5,6,7) and a.status_active=1 and a.is_deleted=0 and b.ratio>0 order by b.sub_process_id, b.seq_no DESC";
			}	
			//echo $sql;	
			$sql_result =sql_select($sql);
			foreach($sql_result as $row)
			{
				$sub_process_data_array[$row[csf("sub_process_id")]].=$row[csf("id")]."**".$row[csf("item_category_id")]."**".$row[csf("item_group_id")]."**".$row[csf("sub_group_name")]."**".$row[csf("item_description")]."**".$row[csf("item_size")]."**".$row[csf("unit_of_measure")]."**".$row[csf("dtls_id")]."**".$row[csf("sub_process_id")]."**".$row[csf("item_lot")]."**".$row[csf("dose_base")]."**".$row[csf("ratio")]."**".$row[csf("adj_type")]."**".$row[csf("adj_perc")]."**".$row[csf("adj_qnty")]."**".$row[csf("new_item")]."**".$row[csf("prod_id")]."**".$row[csf("new_batch_weight")]."**".$row[csf("new_total_liquor")].",";
			}
			
			foreach($process_array as $process_id)
			{
			?>
                <tr bgcolor="#EEEFF0">
                    <td colspan="11" align="left" ><b>Sub Process Name:- <? echo $dyeing_sub_process[$process_id]; ?></b></td>
                </tr>
            <?
				$tot_ratio=0;
				$sub_process_data=explode(",",substr($sub_process_data_array[$process_id],0,-1));
				foreach($sub_process_data as $data)
				{
					$data=explode("**",$data);
					$id=$data[0];
					$item_category_id=$data[1];
					$item_group_id=$data[2];
					$sub_group_name=$data[3];
					$item_description=$data[4];
					$item_size=$data[5];
					$unit_of_measure=$data[6];
					$dtls_id=$data[7];
					$sub_process_id=$data[8];
					$item_lot=$data[9];
					$dose_base_id=$data[10];
					$ratio=$data[11];
					$adj_type=$data[12];
					$adj_perc=$data[13];
					$adj_qnty=$data[14];
					$new_item=$data[15];
					$prod_id=$data[16];
					$batch_weight=$data[17];
					$total_liquor=$data[18];
					
					if($new_item==1) 
					{
						$prev_ratio='';
						$recipe_qty='';
						$adj_type='';
					}
					else 
					{
						$prev_ratio=$ratio_arr[$sub_process_id][$prod_id];
						if($dose_base_id==1) $recipe_qty=number_format(($total_liquor*$prev_ratio)/1000,4);
						else if($dose_base_id==2) $recipe_qty=number_format(($batch_weight*$prev_ratio)/100,4);
						$adj_type=$increase_decrease[$adj_type];
						//$ratio=$adj_perc;
					}
					
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				?>
					<tr bgcolor="<? echo $bgcolor; ?>"> 
						<td><? echo $i; ?></td>
						<td><p><? echo $item_category[$item_category_id]; ?></p></td>
						<td><p><? echo $item_group_arr[$item_group_id]; ?></p></td>
						<td><p><? echo $item_description; ?></p></td>
						<td><p><? echo $item_lot; ?></p></td>
						<td align="center"><? echo $unit_of_measurement[$unit_of_measure]; ?>&nbsp;</td>
						<td><p><? echo $dose_base[$dose_base_id]; ?></p></td>
						<td align="right"><? echo $prev_ratio; ?>&nbsp;</td>
                        <td align="right"><? echo $recipe_qty; ?>&nbsp;</td>
                        <td align="right"><? echo $adj_qnty; ?>&nbsp;</td>
                        <td align="right"><? echo number_format($ratio,6,'.',''); ?>&nbsp;</td>
					</tr>
				<?
					$tot_ratio+=$ratio;
					$grand_tot_ratio+=$ratio;
					$i++;
				}
				?>
				<tr class="tbl_bottom">
                    <td align="right" colspan="10"><strong>Sub Process Total</strong></td>
                    <td align="right"><? echo number_format($tot_ratio,6,'.',''); ?>&nbsp;</td>
                </tr>
				<?
			}
			?>
            
        	<tr class="tbl_bottom"> 
                <td align="right" colspan="10"><strong>Grand Total</strong></td>
                <td align="right"><? echo number_format($grand_tot_ratio,6,'.',''); ?>&nbsp;</td>
			</tr>
        </table>
        <br>
		 <?
            echo signature_table(62, $data[0], "930px");
         ?>
   </div>
   </div>
	<?
}
?>