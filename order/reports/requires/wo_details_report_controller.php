<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_id", 130, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "--Select Buyer--", $selected, "" );   	 
	exit();
}


if($action=="wo_no_popup")
{
  	echo load_html_head_contents("Order Info","../../../", 1, 1, '','1','');
	extract($_REQUEST);
	$ex_data=explode('_',$data);
	$company_id=$ex_data[0];
	$buyer_id=$ex_data[1];
	$year_id=$ex_data[2];
	$category_id=$ex_data[3];
	$wo_type=$ex_data[4];
?>
	<script>
		function js_set_value(wo_id,wo_no)
		{
			document.getElementById('txt_wo_no').value=wo_no;
			document.getElementById('txt_wo_id').value=wo_id;
			parent.emailwindow.hide();
		}
    </script>
</head>
<body>
	<fieldset style="width:630px;margin-left:10px">
        <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="620" class="rpt_table">
                <thead>
                    <th>Buyer</th>
                    <th>Search</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="txt_wo_no" id="txt_wo_no" value="" style="width:50px">
                        <input type="hidden" name="txt_wo_id" id="txt_wo_id" value="" style="width:50px">
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                        <?
							echo create_drop_down( "cbo_buyer_id", 130, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "--Select Buyer--", $buyer_id, "" );   	 
                        ?>       
                    </td>
                    <td align="center">				
                        <input type="text" style="width:150px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_buyer_id').value+'_'+<? echo $company_id; ?>+'_'+document.getElementById('txt_search_common').value+'_'+<? echo $year_id; ?>+'_'+<? echo $category_id; ?>+'_'+<? echo $wo_type; ?>, 'create_wo_search_list_view', 'search_div', 'wo_details_report_controller', 'setFilterGrid(\'list_view\',-1);')" style="width:100px;" />
                    </td>
                </tr>
            </table>
            <div id="search_div" style="margin-top:10px"></div>   
        </form>
    </fieldset>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if ($action=="create_wo_search_list_view")
{
	$data=explode('_',$data);
	if ($data[0]==0) $buyer_id=""; else $buyer_id=" and buyer_id=$data[0]";
	if ($data[1]==0) $company_id=""; else $company_id=" and company_id=$data[1]";
	if ($data[2]==0) $search_wo=""; else $search_wo=" and booking_no_prefix_num=$data[2]";
	
	if($db_type==0)
	{
		if ($data[3]==0) $year_id_cond=""; else $year_id_cond=" and YEAR(insert_date)=$data[3]";
	}
	elseif($db_type==2)
	{
		if ($data[3]==0) $year_id_cond=""; else $year_id_cond=" and TO_CHAR(insert_date,'YYYY')=$data[3]";
	}
	
	if ($data[4]==0) $category_id_cond=""; else $category_id_cond=" and item_category=$data[4]";
	if ($data[5]==1 || $data[5]==2)  $wo_type_cond=" and booking_type in (1,2) and is_short='$data[5]'"; else $wo_type_cond="";
	if ($data[5]==3) $wo_type_cond_sam="  and booking_type=4"; else $wo_type_cond_sam="";
	
	if($db_type==0)
	{
		$year=" YEAR(insert_date) as year";
	}
	elseif($db_type==2)
	{
		$year=" TO_CHAR(insert_date,'YYYY') as year";
	}
	
	$buyerArr = return_library_array("select id,buyer_name from lib_buyer ","id","buyer_name");
	if($data[5]==0)
	{
		$sql= "select id, booking_no, $year, booking_no_prefix_num, booking_date, buyer_id, booking_type, is_short, 0 as type from wo_booking_mst where status_active=1 and is_deleted=0 $company_id $buyer_id $year_id_cond $search_wo $category_id_cond $wo_type_cond $wo_type_cond_sam
		union all
		SELECT id, booking_no, $year, booking_no_prefix_num, booking_date, buyer_id, booking_type, is_short, 1 as type from wo_non_ord_samp_booking_mst where status_active=1 and is_deleted=0 $company_id $buyer_id $year_id_cond $search_wo $category_id_cond";
	}
	else if ($data[5]==1 || $data[5]==2 || $data[5]==3)
	{
		$sql= "select id, booking_no, $year, booking_no_prefix_num, booking_date, buyer_id, booking_type, is_short, 0 as type from wo_booking_mst where status_active=1 and is_deleted=0 $company_id $buyer_id $year_id_cond $search_wo $category_id_cond $wo_type_cond $wo_type_cond_sam";
	}
	else
	{
		$sql= "SELECT id, booking_no, $year, booking_no_prefix_num, booking_date, buyer_id, booking_type, is_short, 1 as type from wo_non_ord_samp_booking_mst where status_active=1 and is_deleted=0 $company_id $buyer_id $year_id_cond $search_wo $category_id_cond";
	}
	//echo $sql;
	
	//$arr=array(3=>$buyerArr);
	//echo  create_list_view("list_view", "WO No,Year,WO Type,Buyer,WO Date", "70,70,130,140,170","630","320",0, $sql , "js_set_value", "id,booking_no", "", 1, "0,0,0,buyer_id,0", $arr , "booking_no_prefix_num,year,style_ref_no,buyer_id,booking_date", "",'setFilterGrid("list_view",-1);','0,0,0,0,3','') ;
	
?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="80">WO No </th>
                <th width="80">Year</th>
                <th width="130">WO Type</th>
                <th width="150">Buyer</th>
                <th width="100">WO Date</th>
            </thead>
        </table>
        <div style="width:620px; overflow-y:scroll; max-height:300px;" id="" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" id="list_view" >
            <?
				$i=1;
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					
					if ($selectResult[csf("type")]==0)
					{	
						if ($selectResult[csf("booking_type")]==1 || $selectResult[csf("booking_type")]==2)
						{
							if ($selectResult[csf("is_short")]==1)
							{
								$wo_type="Short";
							}
							else
							{
								$wo_type="Main";
							}
						}
						elseif($selectResult[csf("booking_type")]==4)
						{
							$wo_type="Sample With Order";
						}
					}
					else
					{
						$wo_type="Sample Non Order";
					}					
				?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>,'<? echo $selectResult[csf('booking_no')]; ?>')"> 
                        <td width="30" align="center"><? echo $i; ?></td>	
                        <td width="80" align="center"><p><? echo $selectResult[csf('booking_no_prefix_num')]; ?></p></td>
                        <td width="80" align="center"><? echo $selectResult[csf('year')]; ?></td>
                        <td width="130"><p><? echo $wo_type; ?></p></td>
                        <td width="150"><p><? echo $buyerArr[$selectResult[csf('buyer_id')]]; ?></p></td>
                        <td  width="100" align="center"><? echo change_date_format($selectResult[csf('booking_date')]); ?></td>	
                    </tr>
                <?
                	$i++;
				}
			?>
            </table>
        </div>
	</div>           
	<?
	exit();
}


if ($action=="report_generate")
{
	extract($_REQUEST);
	$cbo_company=str_replace("'","",$cbo_company_id);
	$wo_type=str_replace("'","",$cbo_wo_type);
	$cbo_category=str_replace("'","",$cbo_category_id);
	$cbo_buyer=str_replace("'","",$cbo_buyer_id);
	$year_id=str_replace("'","",$cbo_year_id);
	$wo_no=str_replace("'","",$txt_wo_no);
	$wo_id=str_replace("'","",$hidd_wo_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	
	$sql_cond="";
	
	if($db_type==0)
	{
		if ($year_id==0) $year_id_cond=""; else $year_id_cond=" and YEAR(a.insert_date)=$year_id";
	}
	elseif($db_type==2)
	{ 
		if ($year_id==0) $year_id_cond=""; else $year_id_cond=" and TO_CHAR(a.insert_date,'YYYY')=$year_id";
	}
	
	if ($cbo_company!=0) $sql_cond=" and a.company_id=$cbo_company";
	if ($cbo_buyer!=0) $sql_cond.=" and a.buyer_id=$cbo_buyer";
	if ($cbo_category!=0)  $sql_cond.=" and a.item_category=$cbo_category";
	if ($wo_no!="")  $sql_cond.=" and a.booking_no like '%$wo_no%'";
	
	/*if ($wo_type==1 || $wo_type==2)  $sql_cond.=" and a.booking_type in (1,2) and a.is_short='$wo_type'"; 
	if ($wo_type==3) $sql_cond.="  and a.booking_type=4";*/
	
	//echo $file_no_cond.'=='.$internal_ref_cond;die;
	if($db_type==0)
	{
		if( $date_from=="" && $date_to=="" ) $booking_date_cond=""; else $booking_date_cond=" and a.booking_date between '".$date_from."' and '".$date_to."'";
	}
	if($db_type==2)
	{
		if( $date_from=="" && $date_to=="" ) $booking_date_cond=""; else $booking_date_cond=" and a.booking_date between '".change_date_format($date_from,'dd-mm-yyyy','-',1)."' and '".change_date_format($date_to,'dd-mm-yyyy','-',1)."'";
	}
	
	if($db_type==0) $select_year="year(a.insert_date) as job_year"; else if($db_type==2) $select_year="to_char(a.insert_date,'YYYY') as job_year";
	
	$order_sql=sql_select("select a.id as job_id, a.job_no, a.job_no_prefix_num, $select_year, a.style_ref_no, b.id as po_id, b.po_number  from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and b.status_active=1");
	$order_data_arr=array();
	foreach($order_sql as $row)
	{
		$order_data_arr[$row[csf("po_id")]]["po_id"]=$row[csf("po_id")];
		$order_data_arr[$row[csf("po_id")]]["job_id"]=$row[csf("job_id")];
		$order_data_arr[$row[csf("po_id")]]["job_no"]=$row[csf("job_no")];
		$order_data_arr[$row[csf("po_id")]]["job_no_prefix_num"]=$row[csf("job_no_prefix_num")];
		$order_data_arr[$row[csf("po_id")]]["job_year"]=$row[csf("job_year")];
		$order_data_arr[$row[csf("po_id")]]["style_ref_no"]=$row[csf("style_ref_no")];
		$order_data_arr[$row[csf("po_id")]]["po_number"]=$row[csf("po_number")];
	}
	
	$trims_sql=sql_select("select b.id as po_id, a.trim_group, sum(a.rate) as trims_rate from wo_pre_cost_trim_cost_dtls a, wo_po_break_down b where  a.job_no=b.job_no_mst and a.status_active=1 group by b.id, a.trim_group");
	$pre_cost_data_arr=array();
	foreach($trims_sql as $row)
	{
		$pre_cost_data_arr[$row[csf("po_id")]][$row[csf("trim_group")]]=$row[csf("trims_rate")];
	}
	
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$supplierArr=return_library_array( "select id,supplier_name from lib_supplier", "id", "supplier_name");	
	$buyerArr=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name");
	//$nonStyleArr=return_library_array( "select id, style_ref_no from sample_development_mst", "id", "style_ref_no");
	$description_arr=return_library_array( "select wo_trim_booking_dtls_id, description from  wo_trim_book_con_dtls", "wo_trim_booking_dtls_id", "description");		
	$trimsGroupArr=return_library_array( "select id, item_name from lib_item_group", "id", "item_name");
	/*echo "select b.po_breakdown_id, a.item_group_id, a.item_description, sum(b.quantity) as quantity   
	from  inv_trims_entry_dtls a , order_wise_pro_details b 
	where a.trans_id=b.trans_id and b.trans_type=1 and b.entry_form=24 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id, a.item_group_id,a.item_description";*/
	$receive_qty_data=sql_select("select b.po_breakdown_id, a.item_group_id, a.item_description, sum(b.quantity) as quantity   
	from  inv_trims_entry_dtls a , order_wise_pro_details b 
	where a.trans_id=b.trans_id and b.trans_type=1 and b.entry_form=24 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id, a.item_group_id,a.item_description");
	$receive_qty_array=array();
	foreach($receive_qty_data as $row)
	{
		$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][$row[csf('item_description')]]=$row[csf('quantity')];
	}
	//var_dump($receive_qty_array);
	if($wo_type==0)
	{
		$sql="select a.id as book_mst_id, a.booking_no as booking_no, a.booking_date as wo_date, a.booking_type as wo_type, a.supplier_id as supplier_id, a.buyer_id as buyer_id, a.item_category as item_category, a.remarks as remarks, b.id as dtls_id, b.po_break_down_id as po_id, b.pre_cost_fabric_cost_dtls_id as pre_cost_fabric_cost_dtls_id, b.trim_group as trim_group, b.construction as construction, b.copmposition as copmposition, b.uom as wo_uom, b.wo_qnty as wo_qnty, (b.rate/a.exchange_rate) as wo_rate, 1 as type 
		from wo_booking_mst a, wo_booking_dtls b
		where a.booking_no=b.booking_no and a.booking_type in(2,5) and a.item_category=4 and a.status_active=1 and a.is_deleted=0 $sql_cond $booking_date_cond
		union all
		select a.id as book_mst_id, a.booking_no as booking_no, a.booking_date as wo_date, a.booking_type as wo_type, a.supplier_id as supplier_id, a.buyer_id as buyer_id, a.item_category as item_category, null as remarks, b.id as dtls_id, 0 as po_id, 0 as pre_cost_fabric_cost_dtls_id, b.trim_group as trim_group, b.construction as construction, b.composition as copmposition, b.uom as wo_uom, b.trim_qty as wo_qnty, (b.rate/a.exchange_rate) as wo_rate , 2 as type
		from wo_non_ord_samp_booking_mst a, wo_non_ord_samp_booking_dtls b
		where a.booking_no=b.booking_no and a.booking_type in(2,5)  and a.item_category=4 and a.status_active=1 and a.is_deleted=0 $sql_cond $booking_date_cond order by book_mst_id";
	}
	else if ($wo_type==1 || $wo_type==2)
	{
		$sql="select a.id as book_mst_id, a.booking_no as booking_no, a.booking_date as wo_date, a.booking_type as wo_type, a.supplier_id as supplier_id, a.buyer_id as buyer_id, a.item_category as item_category, a.remarks as remarks, b.id as dtls_id, b.po_break_down_id as po_id, b.pre_cost_fabric_cost_dtls_id as pre_cost_fabric_cost_dtls_id, b.trim_group as trim_group, b.construction as construction, b.copmposition as copmposition, b.uom as wo_uom, b.wo_qnty as wo_qnty, (b.rate/a.exchange_rate) as wo_rate, 1 as type 
		from wo_booking_mst a, wo_booking_dtls b
		where a.booking_no=b.booking_no and a.booking_type in(2) and a.is_short=$wo_type and a.item_category=4 and a.status_active=1 and a.is_deleted=0 $sql_cond $booking_date_cond
		order by a.id";
	}
	else if ($wo_type==3)
	{
		$sql="select a.id as book_mst_id, a.booking_no as booking_no, a.booking_date as wo_date, a.booking_type as wo_type, a.supplier_id as supplier_id, a.buyer_id as buyer_id, a.item_category as item_category, a.remarks as remarks, b.id as dtls_id, b.po_break_down_id as po_id, b.pre_cost_fabric_cost_dtls_id as pre_cost_fabric_cost_dtls_id, b.trim_group as trim_group, b.construction as construction, b.copmposition as copmposition, b.uom as wo_uom, b.wo_qnty as wo_qnty, (b.rate/a.exchange_rate) as wo_rate, 1 as type 
		from wo_booking_mst a, wo_booking_dtls b
		where a.booking_no=b.booking_no and a.booking_type in(5) and a.item_category=4 and a.status_active=1 and a.is_deleted=0 $sql_cond $booking_date_cond
		order by a.id";
	}
	else
	{
		$sql="select a.id as book_mst_id, a.booking_no as booking_no, a.booking_date as wo_date, a.booking_type as wo_type, a.supplier_id as supplier_id, a.buyer_id as buyer_id, a.item_category as item_category, null as remarks, b.id as dtls_id, 0 as po_id, 0 as pre_cost_fabric_cost_dtls_id, b.trim_group as trim_group, b.construction as construction, b.composition as copmposition, b.uom as wo_uom, b.trim_qty as wo_qnty, (b.rate/a.exchange_rate) as wo_rate , 2 as type
		from wo_non_ord_samp_booking_mst a, wo_non_ord_samp_booking_dtls b
		where a.booking_no=b.booking_no and a.booking_type in(2,3)  and a.item_category=4 and a.status_active=1 and a.is_deleted=0 $sql_cond $booking_date_cond";
	}
	//echo $sql;die;
	
	ob_start();
	?>
    <fieldset>
        <table width="1900"  cellspacing="0" >
            <tr class="form_caption" style="border:none;">
                <td align="center" style="border:none; font-size:18px;" colspan="22">
                    <? echo $company_library[str_replace("'","",$cbo_company_id)]; ?>                                
                </td>
            </tr>
            <tr class="form_caption" style="border:none;">
                <td align="center" style="border:none;font-size:16px; font-weight:bold"  colspan="22"> <? echo $report_title ;?></td>
            </tr>
            <tr class="form_caption" style="border:none;">
                <td align="center" style="border:none;font-size:12px; font-weight:bold"  colspan="22"> <? echo "From ".change_date_format($date_from)." To ".change_date_format($date_to);?></td>
            </tr>
        </table>
        <table width="1900" cellspacing="0" border="1" class="rpt_table" rules="all">
            <thead>
                <th width="40">SL</th>  
                <th width="110">WO No</th>
                <th width="70">WO Date</th>
                <th width="90">WO Type</th>
                <th width="100">Supplier</th>
                <th width="100">Buyer</th>
                <th width="50">Job Year</th>
                <th width="50">Job No.</th>
                <th width="100">Style Ref.</th>
                <th width="100">Order No</th>
                <th width="120">Item Name</th>
                <th width="150">Descripetion</th>
                <th width="100">Item Category</th>
                <th width="60">UOM</th>
                <th width="80">WO Qty</th>
                <th width="70">WO Unit price</th>
                <th width="80">WO value</th>
                <th width="70">Budget Unit price</th>
                <th width="80">Precost value</th>
                <th width="80">Receive Qty</th>
                <th width="80">Receive Balance</th>
                <th >Remarks</th>
            </thead>
        </table>
        <div style="max-height:350px; overflow-y:scroll; width:1920px" id="scroll_body" >
            <table cellspacing="0" cellpadding="0" border="1" class="rpt_table"  width="1900" rules="all" id="table_body" >
            <?
			$sql_result=sql_select($sql); $i=1;
			foreach($sql_result as $row)
			{
				if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				if ($row[csf("type")]==1)
				{	
					if ($row[csf("wo_type")]==1 || $row[csf("wo_type")]==2  || $row[csf("wo_type")]==3  || $row[csf("wo_type")]==6)
					{
						if ($row[csf("is_short")]==1)
						{
							$wo_type="Short";
							$wo_typw_id=1;
						}
						else
						{
							$wo_type="Main";
							$wo_typw_id=2;
						}
					}
					elseif($row[csf("wo_type")]==4)
					{
						$wo_type="Sample With Order";
						$wo_typw_id=3;
					}
				}
				else
				{
					$wo_type="Sample Without Order";
					$wo_typw_id=4;
				}
				//$job_number=implode(",",array_unique(explode(",",$row[csf("job_no")])));
				$rcv_qnty=$rcv_balance=0;
				$rcv_qnty=$receive_qty_array[$row[csf("po_id")]][$row[csf("trim_group")]][$description_arr[$row[csf("dtls_id")]]];
				$rcv_balance=$row[csf("wo_qnty")]-$rcv_qnty;
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_1nd<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_1nd<? echo $i; ?>">
                	<td width="40" align="center"><? echo $i;?></td>  
                    <td width="110"><p><? echo $row[csf("booking_no")]; ?></td>
                    <td width="70" align="center"><p><? echo change_date_format($row[csf("wo_date")]); ?>&nbsp;</p></td>
                    <td width="90"><p><?  echo $wo_type; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $supplierArr[$row[csf("supplier_id")]]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $buyerArr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
                    <td width="50" align="center"><p><? echo $order_data_arr[$row[csf("po_id")]]["job_year"]; ?>&nbsp;</p></td>
                    <td width="50" align="center"><p><? echo $order_data_arr[$row[csf("po_id")]]["job_no_prefix_num"]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $order_data_arr[$row[csf("po_id")]]["style_ref_no"]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $order_data_arr[$row[csf("po_id")]]["po_number"]; ?>&nbsp;</p></td>
                    <td width="120"><p><? echo $trimsGroupArr[$row[csf("trim_group")]]; ?>&nbsp;</p></td>
                    <td width="150"><p><? echo $description_arr[$row[csf("dtls_id")]]; ?>&nbsp;</p></td>
                    <td width="100"><p><? echo $item_category[$row[csf("item_category")]]; ?>&nbsp;</p></td>
                    <td width="60"><p><? echo $unit_of_measurement[$row[csf("wo_uom")]]; ?>&nbsp;</p></td>
                    <td width="80" align="right"><p><? echo number_format($row[csf("wo_qnty")],2); ?>&nbsp;</p></td>
                    <td width="70" align="right"><p><? echo number_format($row[csf("wo_rate")],2); ?>&nbsp;</p></td>
                    <td width="80" align="right"><p><? $wo_value=$row[csf("wo_qnty")]*$row[csf("wo_rate")]; echo number_format($wo_value,2); ?>&nbsp;</p></td>
                    <td width="70" align="right"><p><? echo number_format($pre_cost_data_arr[$row[csf("po_id")]][$row[csf("trim_group")]],2); ?>&nbsp;</p></td>
                    <td width="80" align="right"><p><? $precost_value=$row[csf("wo_qnty")]*$pre_cost_data_arr[$row[csf("po_id")]][$row[csf("trim_group")]]; echo number_format($precost_value,2); ?>&nbsp;</p></td>
                    <td width="80" align="right"><p><a href='#report_details' onClick="openmypage_inhouse('<? echo $row[csf("po_id")]; ?>','<? echo $row[csf("trim_group")]; ?>','<? echo $description_arr[$row[csf("dtls_id")]]; ?>','booking_inhouse_info');"><? echo number_format($rcv_qnty,2);?></a> &nbsp;</p></td>
                    <td width="80" align="right"><p><? echo number_format($rcv_balance,2); ?> &nbsp;</p></td>
                    <td ><p><? echo $row[csf("remarks")]; ?> &nbsp;</p></td>
				</tr>
				<?
				$tot_wo_qnty+=$row[csf("wo_qnty")];
				$tot_wo_value+=$wo_value;
				$tot_receive_qnty+=$rcv_qnty;
				$tot_rcv_balance+=$rcv_balance;
				$i++;
			}
			?>
                <tfoot>
                    <th >&nbsp;</th>  
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th >Total:</th>
                    <th id="tot_wo_qnty"></th>
                    <th >&nbsp;</th>
                    <th id="value_tot_wo_value"></th>
                    <th >&nbsp;</th>
                    <th >&nbsp;</th>
                    <th id="tot_receive_qnty"></th>
                    <th id="value_tot_rcv_balance"></th>
                    <th >&nbsp;</th>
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


if($action=="booking_inhouse_info")
{

	echo load_html_head_contents("Receive Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $item_description;die;
	?>
	<!--<div style="width:780px" align="center"><input type="button" value="Print Preview" onClick="print_window()" style="width:100px"  class="formbutton"/></div>-->
	<fieldset style="width:650px; margin-left:3px">
		<div id="scroll_body" align="center">
			<table border="1" class="rpt_table" rules="all" width="650" cellpadding="0" cellspacing="0" align="center">
				<thead>
                    <th width="50">Sl</th>
                    <th width="70">Prod. ID</th>
                    <th width="120">Recv. ID</th>
                    <th width="100">Recv. Date</th>
                    <th width="170">Item Description.</th>
                    <th >Recv. Qty.</th>
				</thead>
                <tbody>
                <?
					$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier", "id", "supplier_name"  );
					$i=1;
					//$wo_sql="select a.item_group_id,a.prod_id,b.recv_number,b.receive_date,a.item_description,sum(a.cons_qnty) as cons_qnty  from inv_receive_master b, inv_trims_entry_dtls a where b.id=a.mst_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and b.item_category=4 group by a.item_group_id,a.prod_id,b.recv_number,b.receive_date,a.item_description";

					

					//echo $receive_qty_data=("select b.po_breakdown_id,c.id as prod_id,c.item_description,d.recv_number,d.receive_date, a.item_group_id,sum(b.quantity) as quantity from  inv_receive_master d,inv_trims_entry_dtls a ,order_wise_pro_details b,product_details_master c where d.id=a.mst_id and a.trans_id=b.trans_id and b.trans_type=1 and a.item_group_id='$item_name' and b.po_breakdown_id=$po_id and b.entry_form=24 and a.prod_id=c.id and c.id=b.prod_id and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id,a.item_group_id,c.item_description,d.recv_number,d.receive_date, a.item_group_id,c.id");

					$receive_qty_data=("select a.id, c.po_breakdown_id,b.item_group_id,b.prod_id as prod_id,b.item_description, a.recv_number, a.receive_date, SUM(c.quantity) as quantity
					from inv_receive_master a, inv_trims_entry_dtls b, order_wise_pro_details c 
					where a.id=b.mst_id  and a.entry_form=24 and  a.item_category=4  and b.id=c.dtls_id and c.trans_type=1 and  c.po_breakdown_id in($po_id)  and b.item_group_id='$item_name' and b.item_description='$item_description' and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 
					group by  c.po_breakdown_id,b.item_group_id,b.prod_id,a.id,b.item_description, a.recv_number, a.receive_date");
					$dtlsArray=sql_select($receive_qty_data);
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td align="center"><p><? echo $i; ?></p></td>
                            <td align="center"><p><? echo $row[csf('prod_id')]; ?></p></td>
                            <td ><p><? echo $row[csf('recv_number')]; ?></p></td>
                            <td align="center"><p><? echo  change_date_format($row[csf('receive_date')]); ?></p></td>
                            <td ><p><? echo $row[csf('item_description')]; ?></p></td>
                            <td align="right"><p><? echo number_format($row[csf('quantity')],2); ?></p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('quantity')];
						$i++;
					}
				?>
                </tbody>
                <tfoot>
                	<tr class="tbl_bottom">
                    	<td colspan="4" align="right"></td>
                        <td align="right">Total</td>
                        <td><? echo number_format($tot_qty,2); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </fieldset>
    <?
	exit();
}

?>
