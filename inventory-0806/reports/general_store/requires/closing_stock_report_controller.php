<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_store")
{
	echo create_drop_down( "cbo_store_name", 120, "select a.id,a.store_name from lib_store_location a,lib_store_location_category b where a.id=b.store_location_id and a.status_active=1 and a.is_deleted=0 and a.company_id='$data' and  b.category_type in(8,9,10,11,15,16,17,18,19,20,21,22) group by a.id,a.store_name","id,store_name", 1, "--Select Store--", 0, "",0 );
	exit();
}


//item group search------------------------------//
if($action=="item_group_such_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	//echo $style_id;die;

	?>
    <script>
		
		var selected_id = new Array;
		var selected_name = new Array;
		var selected_no = new Array;
		
    	function check_all_data() 
		{
			var tbl_row_count = document.getElementById( 'list_view' ).rows.length;
			tbl_row_count = tbl_row_count - 0;
			for( var i = 1; i <= tbl_row_count; i++ ) 
			{
				var onclickString = $('#tr_' + i).attr('onclick');
				var paramArr = onclickString.split("'");
				var functionParam = paramArr[1];
				js_set_value( functionParam );
				
			}
		}
		
		function toggle( x, origColor ) 
		{
			var newColor = 'yellow';
			if ( x.style ) 
			{ 
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( strCon ) 
		{
			//alert(strCon);
				var splitSTR = strCon.split("_");
				var str = splitSTR[0];
				var selectID = splitSTR[1];
				var selectDESC = splitSTR[2];
				//$('#txt_individual_id' + str).val(splitSTR[1]);
				//$('#txt_individual' + str).val('"'+splitSTR[2]+'"');
				
				toggle( document.getElementById( 'tr_' + str), '#FFFFCC' );
				
				if( jQuery.inArray( selectID, selected_id ) == -1 ) {
					selected_id.push( selectID );
					selected_name.push( selectDESC );
					selected_no.push( str );				
				}
				else {
					for( var i = 0; i < selected_id.length; i++ ) {
						if( selected_id[i] == selectID ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 );
					selected_no.splice( i, 1 ); 
				}
				var id = ''; var name = ''; var job = ''; var num='';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + ',';
					num += selected_no[i] + ','; 
				}
				id 		= id.substr( 0, id.length - 1 );
				name 	= name.substr( 0, name.length - 1 ); 
				num 	= num.substr( 0, num.length - 1 );
				//alert(num);
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name ); 
				$('#txt_selected_no').val( num );
		}
		
    </script>
    <?
	$company=str_replace("'","",$company);
	$cbo_item_category_id=str_replace("'","",$cbo_item_category_id);
	$txt_item_group=str_replace("'","",$txt_item_group);
	$txt_item_group_id=str_replace("'","",$txt_item_group_id);
	$txt_item_group_no=str_replace("'","",$txt_item_group_no);
	$sql="SELECT id,item_name from  lib_item_group where item_category in($cbo_item_category_id) and status_active=1 and is_deleted=0";
	//echo $sql; die;
	$arr=array();
	echo create_list_view("list_view", "Item Category","250","300","300",0, $sql , "js_set_value", "id,item_name", "", 1, "0", $arr, "item_name", "","setFilterGrid('list_view',-1)","0","",1);
		
	echo "<input type='hidden' id='txt_selected_id' />";
	echo "<input type='hidden' id='txt_selected' />";
	echo "<input type='hidden' id='txt_selected_no' />";
	
	?>
    <script language="javascript" type="text/javascript">
	var txt_item_group_no='<? echo $txt_item_group_no;?>';
	var txt_item_group_id='<? echo $txt_item_group_id;?>';
	var txt_item_group='<? echo $txt_item_group;?>';
	//alert(style_id);
	if(txt_item_group_no!="")
	{
		item_group_no_arr=txt_item_group_no.split(",");
		item_group_id_arr=txt_item_group_id.split(",");
		item_group_arr=txt_item_group.split(",");
		var item_group="";
		for(var k=0;k<item_group_no_arr.length; k++)
		{
			item_group=item_group_no_arr[k]+'_'+item_group_id_arr[k]+'_'+item_group_arr[k];
			js_set_value(item_group);
		}
	}
	</script>
    
    <?
	
	exit();
}

//item group search------------------------------//
if($action=="item_account_such_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	//echo $style_id;die;

	?>
    <script>
		
		var selected_id = new Array;
		var selected_name = new Array;
		var selected_no = new Array;
		
    	function check_all_data() 
		{
			var tbl_row_count = document.getElementById( 'list_view' ).rows.length;
			tbl_row_count = tbl_row_count - 0;
			for( var i = 1; i <= tbl_row_count; i++ ) 
			{
				var onclickString = $('#tr_' + i).attr('onclick');
				var paramArr = onclickString.split("'");
				var functionParam = paramArr[1];
				js_set_value( functionParam );
				
			}
		}
		
		function toggle( x, origColor ) 
		{
			var newColor = 'yellow';
			if ( x.style ) 
			{ 
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( strCon ) 
		{
			//alert(strCon);
				var splitSTR = strCon.split("_");
				var str = splitSTR[0];
				var selectID = splitSTR[1];
				var selectDESC = splitSTR[2];
				//$('#txt_individual_id' + str).val(splitSTR[1]);
				//$('#txt_individual' + str).val('"'+splitSTR[2]+'"');
				
				toggle( document.getElementById( 'tr_' + str), '#FFFFCC' );
				
				if( jQuery.inArray( selectID, selected_id ) == -1 ) {
					selected_id.push( selectID );
					selected_name.push( selectDESC );
					selected_no.push( str );				
				}
				else {
					for( var i = 0; i < selected_id.length; i++ ) {
						if( selected_id[i] == selectID ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 );
					selected_no.splice( i, 1 ); 
				}
				var id = ''; var name = ''; var job = ''; var num='';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + ',';
					num += selected_no[i] + ','; 
				}
				id 		= id.substr( 0, id.length - 1 );
				name 	= name.substr( 0, name.length - 1 ); 
				num 	= num.substr( 0, num.length - 1 );
				//alert(num);
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name ); 
				$('#txt_selected_no').val( num );
		}
		
    </script>
    <?
	$itemgroupArr = return_library_array("select id,item_name from  lib_item_group where status_active=1 and is_deleted=0","id","item_name");
	$supplierArr = return_library_array("select id,supplier_name from lib_supplier where status_active=1 and is_deleted=0","id","supplier_name");
	$company=str_replace("'","",$company);
	$cbo_item_category_id=str_replace("'","",$cbo_item_category_id);
	$txt_item_acc=str_replace("'","",$txt_item_acc);
	$txt_item_account_id=str_replace("'","",$txt_item_account_id);
	$txt_item_acc_no=str_replace("'","",$txt_item_acc_no);
	$sql="SELECT id,item_account,item_category_id,item_group_id,item_description,supplier_id from  product_details_master where item_category_id in($cbo_item_category_id) and status_active=1 and is_deleted=0"; 
	//echo $sql; die;
	$arr=array(1=>$item_category,2=>$itemgroupArr,4=>$supplierArr);
	//echo create_list_view("list_view", "Item Category","250","300","300",0, $sql , "js_set_value", "id,item_name", "", 1, "0", $arr, "item_name", "","setFilterGrid('list_view',-1)","0","",1);
	
		
	//$sql="SELECT id,item_account,item_category_id,item_group_id,item_description,supplier_id from  product_details_master where item_category_id=$data[1] and status_active=1 and is_deleted=0"; 
		echo  create_list_view("list_view", "Item Account,Item Category,Item Group,Item Description,Supplier,Product ID", "70,110,130,150,100","690","320",0, $sql , "js_set_value", "id,item_description", "", 1, "0,item_category_id,item_group_id,0,supplier_id,0", $arr , "item_account,item_category_id,item_group_id,item_description,supplier_id,id", "",'setFilterGrid("list_view",-1);','0,0,0,0,0,0','',1) ;
		
	echo "<input type='hidden' id='txt_selected_id' />";
	echo "<input type='hidden' id='txt_selected' />";
	echo "<input type='hidden' id='txt_selected_no' />";
	
	?>
    <script language="javascript" type="text/javascript">
	var item_acc_no_arr=item_acc_id_arr=item_acc_arr=new Array();
	var txt_item_acc_no='<? echo $txt_item_acc_no;?>';
	var txt_item_account_id='<? echo $txt_item_account_id;?>';
	var txt_item_acc='<? echo $txt_item_acc;?>';
	//alert(txt_item_acc_no);
	if(txt_item_acc_no !="")
	{
		item_acc_no_arr=txt_item_acc_no.split(",");
		item_acc_id_arr=txt_item_account_id.split(",");
		item_acc_arr=txt_item_acc.split(",");
		var item_account="";
		for(var k=0;k<item_acc_no_arr.length; k++)
		{
			item_account=item_acc_no_arr[k]+'_'+item_acc_id_arr[k]+'_'+item_acc_arr[k];
			js_set_value(item_account);
		}
	}
	</script>
    
    <?
	
	exit();
}


if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$cbo_item_category_id=str_replace("'","",$cbo_item_category_id);
	$item_group_id=str_replace("'","",$item_group_id);
	$item_account_id=str_replace("'","",$item_account_id);
	$cbo_store_name=str_replace("'","",$cbo_store_name);
	
	//echo $cbo_item_category_id."__".$item_group_id."__".$item_account_id;die;
	
	$str_cond="";
	if ($cbo_company_name!=0) $str_cond =" and a.company_id='$cbo_company_name'";
	if ($cbo_item_category_id!="") $str_cond .=" and b.item_category_id in($cbo_item_category_id)";
	if ($item_group_id!="") $str_cond .=" and b.item_group_id in($item_group_id)";
	if ($item_account_id!="") $str_cond .=" and a.prod_id in ($item_account_id)";
	if ($cbo_store_name!=0) $str_cond .=" and a.store_id='$cbo_store_name'";
	if($db_type==0) $select_from_date=change_date_format($from_date,'yyyy-mm-dd');
	if($db_type==2) $select_from_date=change_date_format($from_date,'','',1);
	
	if($db_type==0) $select_to_date=change_date_format($to_date,'yyyy-mm-dd');
	if($db_type==2) $select_to_date=change_date_format($to_date,'','',1);

	$companyArr = return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0","id","company_name"); 
	$supplierArr = return_library_array("select id,supplier_name from lib_supplier where status_active=1 and is_deleted=0","id","supplier_name"); 
	$itemgroupArr = return_library_array("select id,item_name from lib_item_group where status_active=1 and is_deleted=0","id","item_name");
				
	$days_doh=array();
	if($db_type==2)
	{
		$returnRes="select prod_id, min(transaction_date) || ',' || max(transaction_date )  as total_date from inv_transaction where transaction_type in (1,2,3,4) and item_category in (8,9,10,11,15,16,17,18,19,20,21,22)  and status_active=1 and is_deleted=0 group by prod_id ";
		$returnRes_result = sql_select($returnRes);
	}
	else
	{
		$returnRes="select prod_id, concat(min(transaction_date),',',max(transaction_date))  as total_date from inv_transaction where transaction_type in (1,2,3,4) and item_category in (8,9,10,11,15,16,17,18,19,20,21,22)  and status_active=1 and is_deleted=0 group by prod_id ";
		$returnRes_result = sql_select($returnRes);
	}
	
	foreach($returnRes_result as $row_d)
	{
		$date_total=explode(",",$row_d[csf('total_date')]);
		if($db_type==2)
		{
			$today= change_date_format(date("Y-m-d"),'','',1);	
			$daysOnHand = datediff("d",change_date_format($date_total[1],'','',1),$today);
		}
		else
		{
			$today= change_date_format(date("Y-m-d"));	
			$daysOnHand = datediff("d",change_date_format($date_total[1]),$today);	
		}
		$days_doh[$row_d[csf('prod_id')]]['daysonhand']=$daysOnHand ;
	
	}
	
	
	$sql="Select a.prod_id,b.id,b.item_code ,b.store_id,b.item_category_id,b.item_group_id,b.avg_rate_per_unit,b.sub_group_name,b.item_description,b.item_size,b.unit_of_measure,
		sum(case when a.transaction_date<'".$select_from_date."' and a.transaction_type in (1,4)  then a.cons_quantity else 0 end) as opening_total_receive,
		sum(case when a.transaction_date<'".$select_from_date."' and a.transaction_type in (2,3)  then a.cons_quantity else 0 end) as opening_total_issue,
		sum(case when a.transaction_type=1 and a.transaction_date  between '".$select_from_date."' and '".$select_to_date."' then a.cons_quantity else 0 end) as purchase,
		sum(case when a.transaction_type=3 and a.transaction_date  between '".$select_from_date."' and '".$select_to_date."' then a.cons_quantity else 0 end) as receive_return,
		sum(case when a.transaction_type=2 and a.transaction_date  between '".$select_from_date."' and '".$select_to_date."' then a.cons_quantity else 0 end) as issue,
		sum(case when a.transaction_type=4 and a.transaction_date  between '".$select_from_date."' and '".$select_to_date."' then a.cons_quantity else 0 end) as issue_return 
		
		from inv_transaction a, product_details_master b 
		where a.prod_id=b.id and a.transaction_type in (1,2,3,4)  and a.item_category in (8,9,10,11,15,16,17,18,19,20,21,22) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0  $str_cond
		group by a.prod_id,b.id,b.store_id,b.item_category_id,b.item_group_id,b.avg_rate_per_unit,b.sub_group_name,b.item_description,b.item_size,b.unit_of_measure,b.item_code order by b.item_category_id";
	
	 	//echo  $sql;die;
	$result = sql_select($sql);
	$i=1;
	ob_start();	
	?>
    <div> 
        <table style="width:1730px" border="1" cellpadding="2" cellspacing="0" class="rpt_table" id="table_header_1" > 
            <thead>
                <tr class="form_caption" style="border:none;">
                    <td colspan="20" align="center" style="border:none;font-size:16px; font-weight:bold" ><? echo $report_title; ?></td> 
                </tr>
                <tr style="border:none;">
                    <td colspan="20" align="center" style="border:none; font-size:14px;">
                       <b>Company Name : <? echo $companyArr[$cbo_company_name]; ?></b>                               
                    </td>
                </tr>
                <tr style="border:none;">
                    <td colspan="20" align="center" style="border:none;font-size:12px; font-weight:bold">
                        <? if($from_date!="" || $to_date!="")echo "From : ".change_date_format($from_date,'dd-mm-yyyy')." To : ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                    </td>
                </tr>
                <tr>
                    <th rowspan="2" width="40">SL</th>
                    <th colspan="8">Description</th>
                    <th rowspan="2" width="110">Opening Stock</th>
                    <th colspan="3">Receive</th>
                    <th colspan="3">Issue</th>
                    <th rowspan="2" width="100">Closing Stock</th>
                    <th rowspan="2" width="100">Avg. Rate</th>
                    <th rowspan="2" width="100">Stock Value</th>
                    <th rowspan="2" width="60">DOH</th>
                </tr> 
                <tr>                         
                    <th width="60">Prod.ID</th>
                    <th width="60">Item Code</th>
                    <th width="100">Item Category</th>
                    <th width="100">Item Group</th>
                    <th width="70">Item Sub-group</th>
                    <th width="180">Item Description</th>
                    <th width="70">Item Size</th>
                    <th width="60">UoM</th>
                    
                    <th width="80">Purchase</th>
                    <th width="80">Issue Return</th> 
                    <th width="100">Total Received</th>
                    
                    <th width="80">Issue</th>
                    <th width="80">Receive Return</th>
                    <th width="100">Total Issue</th> 
                </tr> 
            </thead>
        </table>
        <div style="width:1750px; max-height:350px; overflow-y:scroll;" id="scroll_body"  > 
        <table style="width:1730px" border="1" cellpadding="2" cellspacing="0" class="rpt_table" rules="all" id="table_body">
        <?
            foreach($result as $row)
            {
                if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
                if( $row[csf("transaction_type")]==1 || $row[csf("transaction_type")]==2 || $row[csf("transaction_type")]==3 || $row[csf("transaction_type")]==4 ) 
                    $stylecolor='style="color:#A61000"';
                else
                    $stylecolor='style="color:#000000"';
				
				$openingBalance = $row[csf("opening_total_receive")]-$row[csf("opening_total_issue")];
				$totalReceive = $row[csf("purchase")]+$row[csf("issue_return")];
				$totalIssue =$row[csf("issue")]+$row[csf("receive_return")];
				$closingStock=$totalReceive-$totalIssue+$openingBalance;
				$stockValue=$closingStock*$row[csf('avg_rate_per_unit')];
				$total_openingBalance+=$openingBalance;
				$total_stockValue+=$stockValue;
				$total_purchase+=$row[csf("purchase")];
				$total_issue_return+=$row[csf("issue_return")];
				$total_receive_amount+=$totalReceive;
				$total_issue_amount+=$row[csf("issue")];
				$total_receive_return_amount+=$row[csf("receive_return")];
				$total_issue_recv_return_amount+=$totalIssue;
				$total_closing_stock+=$closingStock;
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
						<td width="40"><? echo $i; ?></td>								
						<td width="60"><? echo $row[csf("prod_id")]; ?></td>  
                        <td width="60"><? echo $row[csf("item_code")]; ?></td>                                 
						<td width="100"><p><? echo $item_category[$row[csf("item_category_id")]]; ?></p></td>
						<td width="100"><p><? echo $itemgroupArr[$row[csf("item_group_id")]]; ?></p></td> 
						<td width="70"><p><? echo $row[csf("sub_group_name")]; ?></p></td> 
						<td width="180"><p><? echo $row[csf("item_description")]; ?></p></td> 
						<td width="70"><p><? echo $row[csf("item_size")]; ?></p></td>
                        <td width="60" align="center"><p><? echo $unit_of_measurement[$row[csf("unit_of_measure")]]; ?></p></td>  
						<td width="110" align="right"><? echo  number_format($openingBalance,2);//$openingBalance ?>&nbsp;</td>
						
						<td width="80" align="right"><? echo number_format($row[csf("purchase")],2); ?>&nbsp;</td>
						<td width="80" align="right"><? echo number_format($row[csf("issue_return")],2); ?>&nbsp;</td>
						<td width="100" align="right"><? echo number_format($totalReceive,2); ?>&nbsp;</td>
                        
						<td width="80" align="right"><? echo number_format($row[csf("issue")],2); ?>&nbsp;</td>
						<td width="80" align="right"><? echo number_format($row[csf("receive_return")],2); ?>&nbsp;</td>
						<td width="100" align="right"><? echo number_format($totalIssue,2); ?>&nbsp;</td>
                        
                        <td width="100" align="right"><? echo number_format($closingStock,2); ?>&nbsp;</td>
                        <td width="100" align="right"><? echo number_format($row[csf('avg_rate_per_unit')],2); ?>&nbsp;</td>
                        <td width="100" align="right"><? echo number_format($stockValue,2); ?>&nbsp;</td>
						
						<td width="60" align="center"><? echo $days_doh[$row[csf('prod_id')]]['daysonhand']; //$daysOnHand; ?></td>
					</tr>
                <? 	
															
                    $i++; 				
			}
		?>
            <tr bgcolor="#CCCCCC" style="font-weight:bold">
            	
                <td colspan="9" align="right"><strong>Grand Total</strong></td>
                <td  align="right"><? echo number_format($total_openingBalance,2); ?></td>
                <td align="right"><? echo number_format($total_purchase,2); ?></td>
                <td align="right"><? echo number_format($total_issue_return,2); ?></td>
                <td align="right"><? echo number_format($total_receive_amount,2); ?></td>
                <td align="right"><? echo number_format($total_issue_amount,2); ?></td>
                <td align="right"><? echo number_format($total_receive_return_amount,2); ?></td>
                <td  align="right"><? echo number_format($total_issue_recv_return_amount,2); ?></td>
                <td  align="right"><? echo number_format($total_closing_stock,2); ?></td>
                <td>&nbsp;</td>
                <td  align="right"><? echo number_format($total_stockValue,2); ?></td>
                <td>&nbsp;</td>
            </tr>
        </table>
        </div>  
        </div> 
    <?
    $html = ob_get_contents();
    ob_clean();
    foreach (glob("*.xls") as $filename) {
    @unlink($filename);
    }
    //---------end------------//
    $name=time();
    $filename=$user_id."_".$name.".xls";
    $create_new_doc = fopen($filename, 'w');	
    $is_created = fwrite($create_new_doc, $html);
    echo "$html**$filename"; 
    exit();
}
?>