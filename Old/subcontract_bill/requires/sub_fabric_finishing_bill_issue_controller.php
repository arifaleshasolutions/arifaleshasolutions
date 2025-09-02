<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 150, "select id,location_name from lib_location where company_id='$data' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "--Select Location--", $selected, "","","","","","",3 );
	exit();	 
}

if ($action=="load_drop_down_party_name")
{
	$data=explode('_',$data);
	if($data[1]==2)
	{
		echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data[0]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "show_list_view(document.getElementById('cbo_party_source').value+'***'+this.value,'dyingfinishing_delivery_list_view','dyeingfinishing_info_list','requires/sub_fabric_finishing_bill_issue_controller','setFilterGrid(\'list_view_issue\',-1)');","","","","","",5 );
	}
	else if($data[1]==1)
	{	
		echo create_drop_down( "cbo_party_name", 150, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name",1, "-- Select Party --", $selected, "show_list_view(document.getElementById('cbo_party_source').value+'***'+this.value,'dyingfinishing_delivery_list_view','dyeingfinishing_info_list','requires/sub_fabric_finishing_bill_issue_controller','setFilterGrid(\'list_view_issue\',-1)');","","","","","",5 ); 
	}
	else
	{
		echo create_drop_down( "cbo_party_name", 150, $blank_array,"", 1, "-- Select Party --", $selected, "",0,"","","","",5);
	}
	exit();
}

if ($action=="load_drop_down_party_name_popup")
{ 
	$data=explode('_',$data);
	echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data[0]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "","","","","","",5 );
	exit(); 
}

if ($action=="load_variable_settings")
{
	echo "$('#variable_check').val(0);\n";
	$sql_result = sql_select("select dyeing_fin_bill from  variable_settings_subcon where company_id='$data' and variable_list=1 order by id");
 	foreach($sql_result as $result)
	{
		echo "$('#variable_check').val(".$result[csf("dyeing_fin_bill")].");\n";
		if ($result[csf("dyeing_fin_bill")]==1)
		{
			echo "$('#bill_on').text('Bill On Grey Qty');\n"; 
		}
		else if ($result[csf("dyeing_fin_bill")]==2)
		{
			echo "$('#bill_on').text('Bill On Delivery Qty');\n"; 
		}
	}
 	exit();
}

if ($action=="bill_no_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode,'','');
	$exdata=explode('_',$data);
	?>
	<script>
		function js_set_value(id)
		{ 
			document.getElementById('issue_id').value=id;
			parent.emailwindow.hide();
		}
	</script>
	</head>
	<body>
        <div align="center">
            <form name="dyingfinishingbill_1"  id="dyingfinishingbill_1" autocomplete="off">
                <table width="720" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                    <thead>                	 
                        <th width="150">Company Name</th>
                        <th width="150">Party Name</th>
                        <th width="80">Issue ID</th>
                        <th width="200">Date Range</th>
                        <th><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>           
                    </thead>
                    <tbody>
                        <tr>
                            <td> 
                                <input type="hidden" id="issue_id">  
                                <?   
                                    echo create_drop_down( "cbo_company_id", 150, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name",1, "-- Select Company --", $exdata[0],"load_drop_down( 'sub_fabric_finishing_bill_issue_controller', this.value, 'load_drop_down_party_name_popup', 'party_td' );",0 );
                                ?>
                            </td>
                            <td width="150" id="party_td">
                                <?
                                    echo create_drop_down( "cbo_party_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data[0]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $exdata[1], "",0,"","","","");
                                ?> 
                            </td>
                            <td>
                                <input type="text" name="txt_search_common" id="txt_search_common" class="text_boxes_numeric" style="width:75px" />
                            </td>
                            <td align="center">
                                <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:65px">
                                <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:65px">
                            </td> 
                            <td align="center">
                                <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_search_common').value, 'dyeingfinishing_bill_list_view', 'search_div', 'sub_fabric_finishing_bill_issue_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" align="center" height="40" valign="middle">
                                <? echo load_month_buttons(1);  ?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" align="center" valign="top" id=""><div id="search_div"></div></td>
                        </tr>
                    </tbody>
                </table>    
            </form>
        </div>
	</body>           
	<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if ($action=="dyeingfinishing_bill_list_view")
{
	$data=explode('_',$data);
	if ($data[0]!=0) $company_name=" and company_id='$data[0]'"; else { echo "Please Select Company First."; die; }
	if ($data[1]!=0) $party_name=" and party_id='$data[1]'"; else $party_name="";
	
	if($db_type==0)
	{ 
		if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2],'yyyy-mm-dd')."' and '".change_date_format($data[3],'yyyy-mm-dd')."'"; else $return_date ="";
	}
	else
	{
		if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2], "", "",1)."' and '".change_date_format($data[3], "", "",1)."'"; else $return_date ="";
	}
	
	//if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2], "mm-dd-yyyy", "/",1)."' and '".change_date_format($data[3], "mm-dd-yyyy", "/",1)."'"; else $return_date="";
	if ($data[4]!='') $bill_id_cond=" and prefix_no_num='$data[4]'"; else $bill_id_cond="";
	
	$company_id=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$location=return_library_array( "select id,location_name from lib_location",'id','location_name');
	$party_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	
	$arr=array (2=>$location,4=>$party_arr,5=>$knitting_source,6=>$bill_for);
	
	if($db_type==0)
	{
		$year_cond= "year(insert_date)as year";
	}
	else if($db_type==2)
	{
		$year_cond= "TO_CHAR(insert_date,'YYYY') as year";
	}
	
	$sql= "select id, bill_no, prefix_no_num, $year_cond, location_id, bill_date, party_id, party_source, bill_for from subcon_inbound_bill_mst where process_id=4 and status_active=1 $company_name $party_name $return_date $bill_id_cond order by id DESC";
	
	echo  create_list_view("list_view", "Bill No,Year,Location,Bill Date,Party,Source,Bill For", "50,40,80,70,100,140,140","700","250",0, $sql , "js_set_value", "id", "", 1, "0,0,location_id,0,party_id,party_source,bill_for", $arr , "prefix_no_num,year,location_id,bill_date,party_id,party_source,bill_for", "sub_fabric_finishing_bill_issue_controller","",'0,0,0,3,0,0,0');
	exit();
}

if ($action=="load_php_data_to_form_issue")
{
	$nameArray= sql_select("select id, bill_no, company_id, location_id, bill_date, party_id, party_source, bill_for from subcon_inbound_bill_mst where id='$data'");
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_bill_no').value 					= '".$row[csf("bill_no")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller', document.getElementById('cbo_company_id').value, 'load_drop_down_location', 'location_td' );\n";
		echo "document.getElementById('cbo_location_name').value			= '".$row[csf("location_id")]."';\n"; 
		echo "document.getElementById('txt_bill_date').value 				= '".change_date_format($row[csf("bill_date")])."';\n";   
		echo "document.getElementById('cbo_party_source').value				= '".$row[csf("party_source")]."';\n"; 
		echo "load_drop_down( 'requires/sub_fabric_finishing_bill_issue_controller', document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_party_source').value, 'load_drop_down_party_name', 'party_td' );\n";
		echo "document.getElementById('cbo_party_name').value				= '".$row[csf("party_id")]."';\n"; 
		
		echo "disable_enable_fields('cbo_party_name',1,'','');\n";	
		echo "document.getElementById('cbo_bill_for').value					= '".$row[csf("bill_for")]."';\n"; 
	    echo "document.getElementById('update_id').value            		= '".$row[csf("id")]."';\n";
		//echo "show_list_view(document.getElementById('cbo_party_source').value+'_'+document.getElementById('cbo_party_name').value+'_'+document.getElementById('update_id').value+'_'+document.getElementById('issue_id_all').value,'dyingfinishing_delivery_list_view','dyeingfinishing_info_list','requires/sub_fabric_finishing_bill_issue_controller','set_all()');\n";
		echo "set_button_status(1, permission, 'fnc_dyeing_finishing_bill_issue',1);\n";
	}
	exit();
}

if ($action=="dyingfinishing_delivery_list_view")
{
	echo load_html_head_contents("Popup Info","../", 1, 1, $unicode,1,'');
	//echo $data;
	$data=explode('***',$data);
	$delv_id=implode(',',explode('_',$data[3]));
	if($data[0]==2)
	{
		?>
            <div >
                <table cellspacing="0" cellpadding="0" border="1" rules="all"  align="center" width="1000px" class="rpt_table">
                    <thead>
						<th width="30">SL</th>
						<th width="90">Process</th>
						<th width="80">Challan No</th>
						<th width="70">Delivery Date</th>
						<th width="100">Order No</th>
                        <th width="100">Batch No</th>
                        <th width="120">Sub-Process</th>                    
						<th width="160">Fabric Description</th>
                        <th width="80">Grey Qty</th>
						<th width="80">Delivery Qty</th>
						<th width="" >Currency</th>
                    </thead>
                 </table>
            </div>
            <div style="width:1000px;max-height:180px; overflow-y:scroll" id="sewing_production_list_view" align="center">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="980px" class="rpt_table" id="list_view_issue">
				<? 
				$rec_febricdesc_arr=return_library_array( "select id,material_description from sub_material_dtls",'id','material_description');
				$prod_febricdesc_arr=return_library_array( "select id,fabric_description from subcon_production_dtls",'id','fabric_description');
				
				$batch_arr=return_library_array( "select id, batch_no from pro_batch_create_mst",'id','batch_no');
				
				$grey_qty_array=array();
				$grey_fabric_array=array();
				$grey_sql="Select b.id, b.fabric_from, b.po_id, b.id, b.item_description, b.fin_dia, b.batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.entry_form=36 and b.status_active=1 and b.is_deleted=0";
				$grey_sql_result =sql_select($grey_sql);
				
				foreach($grey_sql_result as $row)
				{
					$item_name=explode(',',$row[csf('item_description')]);
					$grey_qty_array[$row[csf('po_id')]][$row[csf('id')]]=$row[csf('batch_qnty')];
					$grey_fabric_array[$row[csf('id')]]=$row[csf('item_description')];
				}
				// var_dump($grey_qty_array);
				$order_arr=return_library_array( "select id, order_no from subcon_ord_dtls",'id','order_no');
				$currency_arr=return_library_array( "select b.id, a.currency_id from  subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst",'id','currency_id');
                $i=1;
				//$old_delivery_id=implode(',',explode('_',$data[3]));
				if($db_type==0)
				{
					if(!$data[3])
					{
						$sql="select a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from  subcon_delivery_mst a, subcon_delivery_dtls b where b.bill_status=0 and a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and a.status_active=1 and a.is_deleted=0 group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id"; 
					}
					else
					{
						$sql="(select a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and a.status_active=1 and b.bill_status=0 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id)
						 union 
						 (select a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and b.id in ( $delv_id ) and a.status_active=1 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id) order by id";
					}
				}
				else if ($db_type==2)
				{
					if(!$data[3])
					{
						$sql="select a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id,
						listagg(b.id,'_') within group (order by b.id) as id,
						listagg(b.process_id,'_') within group (order by b.process_id) as process_id,
						listagg(b.item_id,'_') within group (order by b.item_id) as item_id,
						sum(b.delivery_qty) as delivery_qty, 0 as type
		from  subcon_delivery_mst a, subcon_delivery_dtls b where b.bill_status=0 and a.id=b.mst_id and a.party_id='$data[1]' and a.process_id=4 and b.process_id in (3,4) and a.status_active=1 and a.is_deleted=0 group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id order by a.challan_no"; 
					}
					else
					{
						$sql="(select a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id,
						listagg(b.id,'_') within group (order by b.id) as id,
						listagg(b.process_id,'_') within group (order by b.process_id) as process_id,
						listagg(b.item_id,'_') within group (order by b.item_id) as item_id,
						sum(b.delivery_qty) as delivery_qty, 0 as type 
						from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]'  and a.process_id=4 and b.process_id in (3,4) and a.status_active=1 and b.bill_status=0 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id)
						 union 
						 (select a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id,
						 listagg(b.id,'_') within group (order by b.id) as id,
						listagg(b.process_id,'_') within group (order by b.process_id) as process_id,
						listagg(b.item_id,'_') within group (order by b.item_id) as item_id,
						sum(b.delivery_qty) as delivery_qty,  1 as type 
						  from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]'  and a.process_id=4 and b.process_id in (3,4) and b.id in ($delv_id) and a.status_active=1 and b.bill_status=1 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id) order by id";
					}
				}
				//echo $sql;
				$sql_result =sql_select($sql);
					
				foreach($sql_result as $row)
				{
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					if ($row[csf('type')]==0) $row_color=$bgcolor; else $row_color="Yellow";
					
				
					
					$sub_process_id=array_unique(explode(',',$row[csf('sub_process_id')]));
					$subprocess_val='';
					foreach ($sub_process_id as $val)
					{
						if($subprocess_val=='') $subprocess_val=$conversion_cost_head_array[$val]; else $subprocess_val.=" + ".$conversion_cost_head_array[$val];
					}
					
					$process_id=array_unique(explode('_',$row[csf('process_id')]));
					$process_val='';
					foreach ($process_id as $val)
					{
						if($process_val=='') $process_val=$production_process[$val]; else $process_val.=", ".$production_process[$val];
					}
					
					$delivery_id=array_unique(explode(',',$row[csf('id')]));
					$delivery_id_val='';
					foreach ($delivery_id as $val)
					{
						if($delivery_id_val=='') $delivery_id_val=$val; else $delivery_id_val.="_".$val;
					}
					
					$item_id=array_unique(explode('_',$row[csf('item_id')]));
					$item_name=''; $grey_qty='';
					foreach ($item_id as $val)
					{
						if($item_name=='') $item_name=$grey_fabric_array[$val]; else $item_name.=",<br>".$grey_fabric_array[$val];
						if($grey_qty=='') $grey_qty=$grey_qty_array[$row[csf('order_id')]][$val]; else $grey_qty+=$grey_qty_array[$row[csf('order_id')]][$val];
					}
					
					?>
					<tr id="tr_<? echo $row[csf('id')]; ?>" bgcolor="<? echo $bgcolor; ?>"  style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $row[csf('id')]."***".$currency_arr[$row[csf('order_id')]]; ?>');" >
						<td width="30" align="center"><? echo $i; ?></td>
                        <td width="90" align="center"><? echo $process_val; ?></td>
						<td width="80" align="center"><p><? echo $row[csf('challan_no')]; ?></p></td>
						<td width="70" align="center"><? echo change_date_format($row[csf('delivery_date')]); ?></td>
						<td width="100" align="center"><? echo $order_arr[$row[csf('order_id')]]; ?></td>
                        <td width="100" align="center"><? echo $batch_arr[$row[csf('batch_id')]]; ?></td>
						<?
							//$item_name=$grey_fabric_array[$row[csf('item_id')]];
						?>
                        <td width="120" align="center"><? echo $subprocess_val; ?></td>
						<td width="160" align="center"><p><? echo $item_name; ?></p></td>
                        <td width="80" align="right"><? echo $grey_qty;//$grey_qty_array[$row[csf('order_id')]][$row[csf('item_id')]]; ?>&nbsp;</td>
						<td width="80" align="right"><? echo $row[csf('delivery_qty')]; ?>&nbsp;</td>
						
						<td align="center"><? echo $currency[$currency_arr[$row[csf('order_id')]]]; ?>
						<input type="hidden" id="currid<? echo $row[csf('id')]; ?>" style="width:50px" value="<? echo $currency_arr[$row[csf('order_id')]]; ?>"></td>
					</tr>
					<?
					$i++;
				}
				?>
		   </table>
		</div>
		   <table width="933px">
				<tr align="center">
					<td align="center">
						<input type="button" id="show_button" align="middle" class="formbutton" style="width:100px" value="Close" onClick="window_close()" />
					</td>
				</tr>
		   </table>
	</body>           
	<script src="../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
    <?
	}
	else if($data[0]==1)
	{
		?>
            <div >
                <table cellspacing="0" cellpadding="0" border="1" rules="all"  align="center" width="1017px" class="rpt_table">
                    <thead>
						<th width="30">SL</th>
						<th width="50">Challan No</th>
						<th width="60">Rec. Date</th>
                        <th width="80">Color</th>
                        <th width="60">Job No</th>
                        <th width="100">Style Ref.</th>
						<th width="100">Order No</th>
                        <th width="70">Batch No</th>
                        <th width="30">Ext.</th>
                        <th width="120">Sub-Process</th>                    
						<th width="160">Fabric Description</th>
                        <th width="70">Grey Qty</th>
						<th width="">Rec. Qty</th>
                    </thead>
                 </table>
            </div>
            <div style="width:1017px;max-height:180px; overflow-y:scroll" id="sewing_production_list_view" align="center">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="999px" class="rpt_table" id="list_view_issue">
				<? 
				$prod_name=return_library_array( "select id, product_name_details from product_details_master",'id','product_name_details');
				$color_name=return_library_array( "select id, color_name from lib_color",'id','color_name');
				
				$batch_array=array();
				$grey_sql="Select a.id, a.batch_no, a.extention_no, a.process_id, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.entry_form!=36 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no, a.process_id";
				$grey_sql_result =sql_select($grey_sql);
				
				foreach($grey_sql_result as $row)
				{
					$batch_array[$row[csf('id')]]['batch_no']=$row[csf('batch_no')];
					$batch_array[$row[csf('id')]]['extention_no']=$row[csf('extention_no')];
					$batch_array[$row[csf('id')]]['process_id']=$row[csf('process_id')];
					$batch_array[$row[csf('id')]]['batch_qnty']=$row[csf('batch_qnty')];
				}
				// var_dump($grey_qty_array);
				$po_array=array();
				$po_sql=sql_select( "select a.style_ref_no, a.job_no_prefix_num, b.id, b.po_number from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
				foreach($po_sql as $row)
				{
					$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
					$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
					$po_array[$row[csf('id')]]['order']=$row[csf('po_number')];
				}
				
                $i=1;
				//$old_delivery_id=implode(',',explode('_',$data[3]));
				if($db_type==0)
				{
					if(!$data[3])
					{
						$sql="select a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from  subcon_delivery_mst a, subcon_delivery_dtls b where b.bill_status=0 and a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and a.status_active=1 and a.is_deleted=0 group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id"; 
					}
					else
					{
						$sql="(select a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and a.status_active=1 and b.bill_status=0 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id)
						 union 
						 (select a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id, group_concat(b.id SEPARATOR '_') as id, group_concat(b.process_id SEPARATOR '_') as process_id, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.delivery_qty) as delivery_qty from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id and a.party_id='$data[1]' and b.process_id in (3,4) and b.id in ( $delv_id ) and a.status_active=1 group by a.challan_no, a.delivery_date,b.sub_process_id, b.batch_id, b.order_id) order by id";
					}
				}
				else if ($db_type==2)
				{
					if(!$data[3])
					{
						$sql="SELECT a.recv_number_prefix_num || '_' || c.po_breakdown_id || '_' || b.prod_id || '_' || b.body_part_id || '_' || b.fabric_description_id as delivery_id, a.recv_number_prefix_num, a.receive_date, TO_CHAR(a.insert_date,'YYYY') as year, b.batch_id, b.prod_id, b.color_id, sum(c.quantity) as rec_qnty, c.po_breakdown_id 
						FROM inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c 
						WHERE a.id=b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form=37 and a.entry_form=37 AND a.knitting_source=1 AND a.knitting_company=$data[1] and a.receive_basis in (2,9) and a.item_category=2 
						and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
						group by a.id, a.recv_number_prefix_num, c.po_breakdown_id, b.prod_id, b.body_part_id, b.color_id, b.fabric_description_id, b.batch_id, a.receive_date, a.insert_date order by a.id DESC"; 
					}
					else
					{
						$sql="SELECT a.recv_number_prefix_num || '_' || c.po_breakdown_id || '_' || b.prod_id || '_' || b.body_part_id || '_' || b.fabric_description_id as delivery_id, a.recv_number_prefix_num, a.receive_date, TO_CHAR(a.insert_date,'YYYY') as year, b.batch_id, b.prod_id, b.color_id, sum(c.quantity) as rec_qnty, c.po_breakdown_id 
						FROM inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c 
						WHERE a.id=b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form=37 and a.entry_form=37 AND a.knitting_source=1 AND a.knitting_company=$data[1] and a.receive_basis in (2,9) and a.item_category=2 
						and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 
						group by a.id, a.recv_number_prefix_num, c.po_breakdown_id, b.prod_id, b.body_part_id, b.color_id, b.fabric_description_id, b.batch_id, a.receive_date, a.insert_date order by a.id DESC";
					}
				}
				//echo $sql;
				$sql_result =sql_select($sql);
					
				foreach($sql_result as $row)
				{
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					//if ($row[csf('type')]==0) $row_color=$bgcolor; else $row_color="Yellow";
					
					$process_id=array_unique(explode(',',$batch_array[$row[csf('batch_id')]]['process_id']));
					$process_name='';
					foreach ($process_id as $val)
					{
						if($process_name=='') $process_name=$conversion_cost_head_array[$val]; else $process_name.=",".$conversion_cost_head_array[$val];
					}
					
					?>
					<tr id="tr_<? echo $row[csf('delivery_id')]; ?>" bgcolor="<? echo $bgcolor; ?>"  style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $row[csf('delivery_id')]."***".'1'; ?>');" >
						<td width="30" align="center"><? echo $i; ?></td>
						<td width="50" align="center"><? echo $row[csf('recv_number_prefix_num')]; ?></td>
						<td width="60"><? echo change_date_format($row[csf('receive_date')]); ?></td>
                        <td width="80"><p><? echo $color_name[$row[csf('color_id')]]; ?></p></td>
                        <td width="60" align="center"><? echo $po_array[$row[csf('po_breakdown_id')]]['job']; ?></td>
                        <td width="100" ><p><? echo $po_array[$row[csf('po_breakdown_id')]]['style']; ?></p></td>
                        <td width="100"><p><? echo $po_array[$row[csf('po_breakdown_id')]]['order']; ?></p></td>
                        <td width="70"><p><? echo $batch_array[$row[csf('batch_id')]]['batch_no']; ?></p></td>
                        <td width="30"><? echo $batch_array[$row[csf('batch_id')]]['extention_no']; ?></td>
                        <td width="120" ><p><? echo $process_name; ?></p></td>
						<td width="160"><p><? echo $prod_name[$row[csf('prod_id')]]; ?></p></td>
                        <td width="70" align="right"><? echo number_format($batch_array[$row[csf('batch_id')]]['batch_qnty'],2,'.',''); ?></td>
						<td align="right"><? echo number_format($row[csf('rec_qnty')],2,'.',''); ?>
						<input type="hidden" id="currid<? echo $row[csf('delivery_id')]; ?>" style="width:50px" value="<? echo '1'; ?>"></td>
					</tr>
					<?
					$i++;
				}
				?>
		   </table>
		</div>
		   <table width="933px">
				<tr align="center">
					<td align="center">
						<input type="button" id="show_button" align="middle" class="formbutton" style="width:100px" value="Close" onClick="window_close()" />
					</td>
				</tr>
		   </table>
	</body>           
	<script src="../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
    <?
	}
	exit();
}

if ($action=="load_php_dtls_form")  //new issue 
{
	//echo $data;
	$data = explode("***",$data);
	if ($data[4]==2)
	{
		$old_selected_id="'".implode("','",explode(",",$data[0]))."'";
		$old_issue_id="'".implode("','",explode(",",$data[1]))."'";
		
		$old_bill_id=array_intersect(explode(",",$old_selected_id), explode(",",$old_issue_id));
		$old_bill_id=implode(",",$old_bill_id);
		
		$data_selected=implode(',',explode('_',$data[0]));
		$data_issue=implode(',',explode('_',$data[1]));
		
		$del_id=array_diff(explode(",",$data_selected), explode(",",$data_issue));
		//$bill_id=array_intersect(explode(",",$data_selected), explode(",",$data_issue));
		//$delete_id=array_diff(explode(",",$data_issue), explode(",",$data_selected));
		$bill_id=array_intersect(explode(",",$old_selected_id), explode(",",$old_issue_id));
		$delete_id=array_diff(explode(",",$old_issue_id), explode(",",$old_selected_id));
		
		$del_id=implode(",",$del_id); $bill_id=implode(",",$bill_id);   $delete_id=implode(",",$delete_id);
		
		
		
		$color_arr=return_library_array( "select id,color_name from lib_color",'id','color_name');
		$rec_febricdesc_arr=return_library_array( "select id,material_description from sub_material_dtls",'id','material_description');
		$prod_febricdesc_arr=return_library_array( "select id,fabric_description from subcon_production_dtls",'id','fabric_description');
		$color_id_arr=return_library_array( "select id, color_id from subcon_delivery_dtls",'id','color_id');
		$prod_process_arr=return_library_array( "select cons_comp_id, process from subcon_production_dtls",'cons_comp_id','process');
		
		$order_array=array();
		$order_sql="Select a.currency_id, b.id, b.order_no, b.order_uom, b.cust_buyer, b.cust_style_ref, b.main_process_id, b.process_id, b.rate, b.amount, c.process_loss from subcon_ord_mst a, subcon_ord_dtls b, subcon_ord_breakdown c where a.subcon_job=b.job_no_mst and b.id=c.order_id and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0";
		$order_sql_result =sql_select($order_sql);
		foreach ($order_sql_result as $row)
		{
			$order_array[$row[csf("id")]]['order_no']=$row[csf("order_no")];
			$order_array[$row[csf("id")]]['order_uom']=$row[csf("order_uom")];
			$order_array[$row[csf("id")]]['cust_buyer']=$row[csf("cust_buyer")];
			$order_array[$row[csf("id")]]['cust_style_ref']=$row[csf("cust_style_ref")];
			$order_array[$row[csf("id")]]['rate']=$row[csf("rate")];
			$order_array[$row[csf("id")]]['amount']=$row[csf("amount")];
			$order_array[$row[csf("id")]]['currency_id']=$row[csf("currency_id")];
			$order_array[$row[csf("id")]]['main_process_id']=$row[csf("main_process_id")];
			$order_array[$row[csf("id")]]['process_id']=$row[csf("process_id")];
			$order_array[$row[csf("id")]]['process_loss']=$row[csf("process_loss")];
		}
		
		$grey_qty_array=array();
		$grey_fabric_array=array();
		$grey_sql="Select a.color_id, a.batch_no, a.extention_no, b.id, b.fabric_from, b.po_id,
		 b.item_description, b.fin_dia, b.batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.entry_form=36 and b.status_active=1 and b.is_deleted=0";
		$grey_sql_result =sql_select($grey_sql);
		foreach($grey_sql_result as $row)
		{
			$item_name=explode(',',$row[csf('item_description')]);
			$grey_qty_array[$row[csf('po_id')]]=$row[csf('batch_qnty')];
			$grey_fabric_array[$row[csf('po_id')]][$row[csf('id')]]=$row[csf('item_description')];
		}	
		if($db_type==0)
		{
			if( $data[2]!="" )
			{
				$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, color_id from subcon_inbound_bill_dtls where mst_id in ($data[2]) and status_active=1 and process_id  in (3,4)"; 
			}
			else
			{
				if($bill_id!="" && $del_id!="")
					$sql="(select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, null as batch_id, color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4))
					 union
					 (select 0 as upd_id,  group_concat(b.id SEPARATOR '_') as delivery_id, a.delivery_date, a.challan_no, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id, b.color_id as color_id from  subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and b.process_id in (3,4) group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, b.color_id)";
				else if($bill_id!="" && $del_id=="")
					$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($old_bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4)";
				else  if($bill_id=="" && $del_id!="")
					$sql="select 0 as upd_id,  group_concat(b.id SEPARATOR '_') as delivery_id, a.delivery_date, a.challan_no, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id,  b.color_id as color_id
		 from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and a.is_deleted=0 and b.process_id in (3,4) group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, b.color_id ";
			}
		}
		else if ($db_type==2)
		{
			if( $data[2]!="" )
			{
				$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, color_id from subcon_inbound_bill_dtls where mst_id in ($data[2]) and status_active=1 and process_id  in (3,4)"; 
			}
			else
			{
				if($bill_id!="" && $del_id!="")
					$sql="(select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, null as batch_id, color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4))
					 union
					 (select 0 as upd_id,  listagg(b.id,'_') within group (order by b.id) as delivery_id, a.delivery_date, a.challan_no, listagg(b.item_id,'_') within group (order by b.item_id) as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id, b.color_id as color_id from  subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and b.process_id in (3,4) group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, b.color_id)";
				else if($bill_id!="" && $del_id=="")
					$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id,  color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($old_bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4)";
				else  if($bill_id=="" && $del_id!="")
					$sql="select 0 as upd_id,  listagg(b.id,'_') within group (order by b.id) as delivery_id, a.delivery_date, a.challan_no, listagg(b.item_id,'_') within group (order by b.item_id) as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id,  listagg(b.color_id,',') within group (order by b.color_id) as color_id
		 from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and a.is_deleted=0 and b.process_id in (3,4) group by   a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id ";
			}
		}
		//echo $sql; //die;
		$sql_result =sql_select($sql);
		$k=0;
		
		if(count($sql_result>0))
		{
			$num_rowss=count($sql_result);
			foreach ($sql_result as $row)
			{
				$k++;
				if( $data[2]!="" )
				{
					if($data[1]=="") $data[1]=$row[csf("delivery_id")]; else $data[1].=",".$row[csf("delivery_id")];
				}
			?>
				<tr align="center">				
				   <td>
						<? if ($k==$num_rowss) { ?>
							<input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:50px" value="<? echo $data[1]; ?>" />
							<input type="hidden" name="delete_id" id="delete_id"  style="width:50px" value="<? echo $delete_id; ?>" />
						<? } ?>
						<input type="hidden" name="curanci_<? echo $k; ?>" id="curanci_<? echo $k; ?>"  style="width:50px" value="<? echo $order_array[$row[csf("order_id")]]['currency_id']; ?>" />
						<input type="hidden" name="updateiddtls_<? echo $k; ?>" id="updateiddtls_<? echo $k; ?>" value="<? echo ($row[csf("upd_id")] != 0 ? $row[csf("upd_id")] : "") ?>">
						<input type="hidden" name="deliveryid_<? echo $k; ?>" id="deliveryid_<? echo $k; ?>" value="<? echo $row[csf("delivery_id")]; ?>">
						<input type="text" name="txt_deleverydate_<? echo $k; ?>" id="txt_deleverydate_<? echo $k; ?>"  class="datepicker" style="width:60px" value="<? echo change_date_format($row[csf("delivery_date")]); ?>" disabled />									
					</td>
					<td>
						<input type="text" name="txt_challenno_<? echo $k; ?>" id="txt_challenno_<? echo $k; ?>"  class="text_boxes" style="width:45px" value="<? echo $row[csf("challan_no")]; ?>" readonly />							 
					</td>
					<td>
						<input type="hidden" name="ordernoid_<? echo $k; ?>" id="ordernoid_<? echo $k; ?>" value="<? echo $row[csf("order_id")]; ?>" style="width:40px" > 
						<input type="text" name="txt_orderno_<? echo $k; ?>" id="txt_orderno_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo $order_array[$row[csf("order_id")]]['order_no']; ?>" readonly />										
					</td>
					<td>
						<input type="text" name="txt_stylename_<? echo $k; ?>" id="txt_stylename_<? echo $k; ?>"  class="text_boxes" style="width:75px;" value="<? echo $order_array[$row[csf("order_id")]]['cust_style_ref']; ?>"  />
					</td>
					<td>
						<input type="text" name="txt_buyername_<? echo $k; ?>" id="txt_buyername_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo $order_array[$row[csf("order_id")]]['cust_buyer']; ?>"  />								
					</td>
					<td>			
						<input name="txt_numberroll_<? echo $k; ?>" id="txt_numberroll_<? echo $k; ?>" type="text" class="text_boxes" style="width:40px" value="<? echo $row[csf("carton_roll")]; ?>" readonly />							
					</td> 
					<td>
                        <input type="hidden" name="bodypartid_<? echo $k; ?>" id="bodypartid_<? echo $k; ?>" value="<? echo $row[csf("body_part_id")]; ?>">
                        <input type="hidden" name="compoid_<? echo $k; ?>" id="compoid_<? echo $k; ?>" value="<? echo $row[csf("febric_description_id")]; ?>">
						<input type="hidden" name="itemid_<? echo $k; ?>" id="itemid_<? echo $k; ?>" value="<? echo $row[csf("item_id")]; ?>">
						<?
							$item_id=array_unique(explode('_',$row[csf('item_id')]));
							$item_name='';
							foreach ($item_id as $val)
							{
								if($item_name=='') $item_name=$grey_fabric_array[$row[csf('order_id')]][$val]; else $item_name.=",".$grey_fabric_array[$row[csf('order_id')]][$val];
							}
						
							//$item_name=$grey_fabric_array[$row[csf('order_id')]][$row[csf('item_id')]];
						?>
						<input type="text" name="text_febricdesc_<? echo $k; ?>" id="text_febricdesc_<? echo $k; ?>"  class="text_boxes" style="width:100px" value="<? echo $item_name; ?>" readonly/>
					</td>
					<td>
						 <input type="hidden" name="color_process_<? echo $k; ?>" id="color_process_<? echo $k; ?>" value="<? echo $order_array[$row[csf("order_id")]]['main_process_id']; ?>">
						 <input type="hidden" name="color_id_<? echo $k; ?>" id="color_id_<? echo $k; ?>" value="<? $color_id=implode(',',array_unique(explode(',',$row[csf('color_id')]))); echo $color_id; ?>">
						<input type="text" name="txt_color_process_<? echo $k; ?>" id="txt_color_process_<? echo $k; ?>"  class="text_boxes" style="width:80px" value="<? echo $color_arr[$color_id].'/'.$production_process[$order_array[$row[csf("order_id")]]['main_process_id']];//$grey_color_array[$row[csf('order_id')]][$row[csf('item_id')]] ?>" readonly/>
					</td>
					<td>
						<?
							$process=explode(',',$row[csf("sub_process_id")]);
							$add_process="";
							foreach($process as $inf)
							{
								if($add_process=="") $add_process=$conversion_cost_head_array[$inf]; else $add_process.=",".$conversion_cost_head_array[$inf];
							}
						?>
		
						<input type="hidden" name="add_process_<? echo $k; ?>" id="add_process_<? echo $k; ?>" value="<? echo $row[csf("sub_process_id")]; ?>">
						<input type="text" name="txt_add_process_<? echo $k; ?>" id="txt_add_process_<? echo $k; ?>" class="text_boxes" style="width:115px" value="<? echo $add_process; ?>" readonly/>
					</td>
					<td>
						<?
							$bill_qty='';
							if($row[csf("upd_id")]==0)
							{
								if($data[3]==1)
								{
									$gray_qty=$row[csf("delivery_qty")]/(1-($order_array[$row[csf("order_id")]]['process_loss'] /100));
									$bill_qty=$gray_qty;
								}
								else
								{
									$bill_qty=$row[csf("delivery_qty")];
								}
							}
							else
							{
								$bill_qty=$row[csf("delivery_qty")] ;
							}
						?>
						<input type="text" name="txt_deliveryqnty_<? echo $k; ?>" id="txt_deliveryqnty_<? echo $k; ?>" onBlur="qnty_caluculation(<? echo $k; ?>);" class="text_boxes_numeric" style="width:50px" value="<? echo number_format($bill_qty, 2, '.', ''); ?>"  />
					</td>
					<td>
						<?
							$rate_change='';
							if($row[csf("upd_id")]!=0)
							{
								$rate_change=$row[csf("rate")] ;
							}
							else
							{
								$rate_change=$order_array[$row[csf("order_id")]]['rate'];
							}
						
						?>
						<input type="text" name="txt_rate_<? echo $k; ?>" id="txt_rate_<? echo $k; ?>" onBlur="qnty_caluculation(<? echo $k; ?>);"  class="text_boxes_numeric" style="width:40px" value="<? echo $rate_change; ?>" />
					</td>
					<td>
						<?
							$total_amount=$bill_qty*$rate_change;
						?>
						<input type="text" name="txt_amount_<? echo $k; ?>" id="txt_amount_<? echo $k; ?>" style="width:55px"  class="text_boxes_numeric"  value="<? echo  $total_amount; ?>" readonly />
					</td>
					<td>
						<input type="text" name="txt_remarks_<? echo $k; ?>" id="txt_remarks_<? echo $k; ?>"  class="text_boxes" style="width:80px" value="<? echo $row[csf("remarks")]; ?>" />
				   </td>
				</tr>
			<?	
			}
		}
		else
		{
			?>
			<tr align="center">				
				<td>
					<input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:50px" />
					<input type="hidden" name="updateiddtls_1" id="updateiddtls_1" style="width:50px">
					<input type="text" name="txt_deleverydate_1" id="txt_deleverydate_1"  class="datepicker" style="width:60px" readonly />									
				</td>
				<td>
					<input type="text" name="txt_challenno_1" id="txt_challenno_1"  class="text_boxes" style="width:45px" readonly />							 
				</td>
				<td>
					<input type="hidden" name="ordernoid_1" id="ordernoid_1" value="" style="width:50px">
					<input type="text" name="txt_orderno_1" id="txt_orderno_1"  class="text_boxes" style="width:65px" readonly />										
				</td>
				<td>
					<input type="text" name="txt_stylename_1" id="txt_stylename_1"  class="text_boxes" style="width:75px;" />
				</td>
				<td>
					<input type="text" name="txt_buyername_1" id="txt_buyername_1"  class="text_boxes" style="width:65px" />								
				</td>
				<td>			
					<input type="text" name="txt_numberroll_1" id="txt_numberroll_1" class="text_boxes" style="width:40px" readonly />							
				</td>  
				<td>
					<input type="text" name="text_febricdesc_1" id="text_febricdesc_1"  class="text_boxes_numeric" style="width:120px" readonly/>
				</td>
				<td>
					<input type="text" name="txt_color_process_1" id="txt_color_process_1"  class="text_boxes" style="width:80px" readonly/>
				</td>
				<td>
					<input type="hidden" name="add_process_1" id="add_process_1" value="">
					<input type="text" name="txt_add_process_1" id="txt_add_process_1" class="text_boxes" style="width:115px" readonly/>
				</td>
				<td>
					<input type="text" name="txt_qnty_1" id="txt_qnty_1"  class="text_boxes_numeric" style="width:50px" readonly />
				</td>
				<td>
					<input type="text" name="txt_rate_1" id="txt_rate_1"  class="text_boxes" style="width:40px" readonly />
				</td>
				<td>
					<input type="text" name="txt_amount_1" id="txt_amount_1" class="text_boxes" style="width:55px"  readonly />
				</td>
				<td>
					<input type="text" name="txt_remarks_1" id="txt_remarks_1"  class="text_boxes" style="width:80px" />
				</td>
			</tr>
			<?
		}
	}
	else if ($data[4]==1)
	{
		$color_arr=return_library_array( "select id,color_name from lib_color",'id','color_name');
		$buyer_arr=return_library_array( "select id,short_name from lib_buyer",'id','short_name');
		$prod_febricdesc_arr=return_library_array( "select id,product_name_details from product_details_master",'id','product_name_details');
		$color_id_arr=return_library_array( "select id, color_id from subcon_delivery_dtls",'id','color_id');
		$prod_process_arr=return_library_array( "select cons_comp_id, process from subcon_production_dtls",'cons_comp_id','process');
		
		//echo $data[0];
		
		$old_selected_id=explode(",",$data[0]); 
		$challan=""; $po_id=""; $item_id=""; $body_part_id=""; $febric_description_id="";// $selected_id_arr=array();
		foreach($old_selected_id as $val)
		{
			$selected_id_arr[]=$val;
			$ex_data=explode("_",$val);
			if($challan=="") $challan=$ex_data[0]; else $challan.=','.$ex_data[0];
			if($po_id=="") $po_id=$ex_data[1]; else $po_id.=','.$ex_data[1];
			if($item_id=="") $item_id=$ex_data[2]; else $item_id.=','.$ex_data[2];
			if($body_part_id=="") $body_part_id=$ex_data[3]; else $body_part_id.=','.$ex_data[3];
			if($febric_description_id=="") $febric_description_id=$ex_data[4]; else $febric_description_id.=','.$ex_data[4];
		}	
		
		$old_issue_id=explode(",",$data[1]); 
		$old_challan=""; $old_po_id=""; $old_item_id=""; $old_body_part_id=""; $old_febric_description_id=""; 
		foreach($old_issue_id as $value)
		{
			$old_selected_id_arr[]=$value;
			$old_data=explode("_",$value);
			if($old_challan=="") $old_challan=$old_data[0]; else $old_challan.=','.$old_data[0];
			if($old_po_id=="") $old_po_id=$old_data[1]; else $old_po_id.=','.$old_data[1];
			if($old_item_id=="") $old_item_id=$old_data[2]; else $old_item_id.=','.$old_data[2];
			if($old_body_part_id=="") $old_body_part_id=$old_data[3]; else $old_body_part_id.=','.$old_data[3];
			if($old_febric_description_id=="") $old_febric_description_id=$old_data[4]; else $old_febric_description_id.=','.$old_data[4];
		}		
		$del_challan=implode(",",array_diff(explode(",",$challan), explode(",",$old_challan)));
		$del_po_id=implode(",",array_diff(explode(",",$po_id), explode(",",$old_po_id)));
		$del_item_id=implode(",",array_diff(explode(",",$item_id), explode(",",$old_item_id)));
		$del_body_part_id=implode(",",array_diff(explode(",",$body_part_id), explode(",",$old_body_part_id)));
		$del_febric_description_id=implode(",",array_diff(explode(",",$febric_description_id), explode(",",$old_febric_description_id)));	
		$add_del_item_id="'".implode("','",explode(",",$del_item_id))."'";
		
		$bill_challan=implode(",",array_intersect(explode(",",$challan), explode(",",$old_challan)));
		$bill_po_id=implode(",",array_intersect(explode(",",$po_id), explode(",",$old_po_id)));
		$bill_item_id=implode(",",array_intersect(explode(",",$item_id), explode(",",$old_item_id)));
		$bill_body_part_id=implode(",",array_intersect(explode(",",$body_part_id), explode(",",$old_body_part_id)));
		
		$bill_febric_description_id=implode(",",array_intersect(explode(",",$febric_description_id), explode(",",$old_febric_description_id)));
		$dele_item_id="'".implode("','",explode(",",$bill_item_id))."'";
		
		$old_bill_id=array_intersect(explode(",",$old_selected_id), explode(",",$old_issue_id));
		$old_bill_id=implode(",",$old_bill_id);
		
		$data_selected=implode(',',explode('_',$data[0]));
		$data_issue=implode(',',explode('_',$data[1]));
		
		$del_id=array_diff(explode(",",$data_selected), explode(",",$data_issue));
		//print_r($del_id);
		$bill_id=array_intersect(explode(",",$data_selected), explode(",",$data_issue));
		//$delete_id=array_diff(explode(",",$data_issue), explode(",",$data_selected));
		//$bill_id=array_intersect(explode(",",$old_selected_id), explode(",",$old_issue_id));
		$delete_id=array_diff(explode(",",$old_issue_id), explode(",",$old_selected_id));
		
		$del_id=implode(",",$del_id); $bill_id=implode(",",$bill_id); $delete_id=implode(",",$delete_id);
		
		$po_array=array();
		$po_sql=sql_select( "select a.style_ref_no, a.job_no_prefix_num, a.buyer_name, b.id, b.po_number from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
		foreach($po_sql as $row)
		{
			$po_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
			$po_array[$row[csf('id')]]['order']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['buyer_name']=$row[csf('buyer_name')];
		}
		
		$batch_array=array();
		$grey_sql="Select a.id, a.batch_no, a.extention_no, a.process_id as sub_process_id, sum(b.batch_qnty) as batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.entry_form!=36 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.batch_no, a.extention_no, a.process_id";
		$grey_sql_result =sql_select($grey_sql);
		
		foreach($grey_sql_result as $row)
		{
			$batch_array[$row[csf('id')]]['batch_no']=$row[csf('batch_no')];
			$batch_array[$row[csf('id')]]['extention_no']=$row[csf('extention_no')];
			$batch_array[$row[csf('id')]]['sub_process_id']=$row[csf('sub_process_id')];
			$batch_array[$row[csf('id')]]['batch_qnty']=$row[csf('batch_qnty')];
		}	
		if($del_body_part_id!="") $body_part_cond=" and b.body_part_id in ($body_part_id)"; else $body_part_cond="";
		if($del_challan!="") $del_challan_cond=" and a.recv_number_prefix_num in ($challan)"; else $del_challan_cond="";
		if($del_po_id!="") $del_po_id_cond="  and c.po_breakdown_id in ($po_id)"; else $del_po_id_cond="";
		if($add_del_item_id!="") $del_item_id_cond="  and c.prod_id in ($add_del_item_id)"; else $del_item_id_cond="";
		if($del_febric_description_id!="") $del_febric_id_cond="  and b.febric_description_id in ($febric_description_id)"; else $del_febric_id_cond="";
		
		if($db_type==0)
		{
			if( $data[2]!="" )
			{
				$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, color_id from subcon_inbound_bill_dtls where mst_id in ($data[2]) and status_active=1 and process_id  in (3,4)"; 
			}
			else
			{
				if($bill_id!="" && $del_id!="")
					$sql="(select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, null as batch_id, color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4))
					 union
					 (select 0 as upd_id,  group_concat(b.id SEPARATOR '_') as delivery_id, a.delivery_date, a.challan_no, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id, b.color_id as color_id from  subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and b.process_id in (3,4) group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, b.color_id)";
				else if($bill_id!="" && $del_id=="")
					$sql="select id as upd_id, delivery_id, delivery_date, challan_no, item_id, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id, add_process as sub_process_id, color_id as color_id from subcon_inbound_bill_dtls where delivery_id in ($old_bill_id) and status_active=1 and is_deleted=0 and process_id in (3,4)";
				else  if($bill_id=="" && $del_id!="")
					$sql="select 0 as upd_id,  group_concat(b.id SEPARATOR '_') as delivery_id, a.delivery_date, a.challan_no, group_concat(b.item_id SEPARATOR '_') as item_id, sum(b.carton_roll) as carton_roll, sum(b.delivery_qty) as delivery_qty, null as rate, null as amount, null as remarks, b.order_id, b.sub_process_id, b.batch_id,  b.color_id as color_id
		 from subcon_delivery_mst a, subcon_delivery_dtls b where a.id=b.mst_id  and a.process_id=4 and b.id in ($del_id) and a.status_active=1 and a.is_deleted=0 and b.process_id in (3,4) group by a.challan_no, a.delivery_date, b.sub_process_id, b.batch_id, b.order_id, b.color_id ";
			}
		}
		else if ($db_type==2)
		{
			if( $data[2]!="" )
			{
				$sql="select id as upd_id, delivery_date, challan_no, item_id, body_part_id, febric_description_id, color_id, add_process, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id from subcon_inbound_bill_dtls where mst_id in ($data[2]) and status_active=1";
				 
				$sql_result_arr =sql_select($sql);
				foreach ($sql_result_arr as $row)
				{
					$update_chk_str[]=$row[csf("challan_no")].'_'.$row[csf('order_id')].'_'.$row[csf('item_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
					$issue_chk_str[]=$row[csf("challan_no")].'_'.$row[csf('order_id')].'_'.$row[csf('item_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
				}
			}
			else
			{
				if($bill_id!="" && $del_id!="")
					$sql="(select id as upd_id, delivery_date, challan_no, item_id, body_part_id, color_id, febric_description_id, add_process, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id from subcon_inbound_bill_dtls where challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and status_active=1 and is_deleted=0)
					 union
					 (select 0 as upd_id, a.receive_date as delivery_date, a.recv_number_prefix_num as challan_no, listagg(b.prod_id,',') within group (order by b.prod_id) as item_id, b.body_part_id, b.color_id, b.fabric_description_id as febric_description_id, null as add_process, sum(b.no_of_roll) as carton_roll, sum(c.quantity) as delivery_qty, sum(b.rate) as rate, sum(b.amount) as amount, null as remarks, c.po_breakdown_id as order_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=1 and c.trans_type=1 and a.entry_form=37 and c.entry_form=37 and a.item_category=2  and a.receive_basis in (2,9) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $del_challan_cond $del_po_id_cond $del_item_id_cond $body_part_cond  $del_febric_id_cond group by a.id, a.recv_number_prefix_num, a.receive_date, b.prod_id, b.body_part_id, b.color_id, b.fabric_description_id, c.po_breakdown_id) order by challan_no)";
				else if($bill_id!="" && $del_id=="")
					$sql="select id as upd_id, delivery_date, challan_no, item_id, body_part_id, color_id, febric_description_id, add_process, packing_qnty as carton_roll, delivery_qty, rate, amount, remarks, order_id from subcon_inbound_bill_dtls where challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and status_active=1 and is_deleted=0";
				else  if($bill_id=="" && $del_id!="")
					$sql="select 0 as upd_id, a.receive_date as delivery_date, a.recv_number_prefix_num as challan_no, c.prod_id as item_id, b.body_part_id, b.color_id, b.batch_id, b.fabric_description_id as febric_description_id, null as add_process, sum(b.no_of_roll) as carton_roll, sum(c.quantity) as delivery_qty, null as remarks, c.po_breakdown_id as order_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=1 and c.trans_type=1 and a.entry_form=37 and c.entry_form=37 and a.item_category=2 and a.receive_basis in (2,9) and a.recv_number_prefix_num in ($challan) and c.po_breakdown_id in ($po_id) and c.prod_id in ($item_id) and b.body_part_id in ($body_part_id) and b.fabric_description_id in ($febric_description_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.receive_date, c.prod_id, b.body_part_id, b.color_id, b.batch_id, b.fabric_description_id, c.po_breakdown_id";
			}
		}
		//echo $sql; //die;
		$sql_result =sql_select($sql);
		$k=0; $num_rowss=count($sql_result); $previous_chk_str="";
		
		if(count($sql_result>0))
		{
			//$num_rowss=count($sql_result);
			foreach ($sql_result as $row)
			{
				//$k++;
				if( $data[2]!="" )
				{
					//if($data[1]=="") $data[1]=$row[csf("delivery_id")]; else $data[1].=",".$row[csf("delivery_id")];
					foreach ($issue_chk_str as $val)
					{
						if($data[1]=="") $data[1]=$val; else $data[1].=",".$val;
					}
				}
				$item_id=implode(",",array_unique(explode(",",$row[csf('item_id')])));
				$chk_str=$row[csf("challan_no")].'_'.$row[csf('order_id')].'_'.$item_id.'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
				if($data[2]=="") $previous_chk_str=$selected_id_arr;  else $previous_chk_str=$update_chk_str;
				//print_r ($previous_chk_str);
				$count_selected_id_arr=count($selected_id_arr);
				if(in_array($chk_str,$previous_chk_str))
				{
					$k++;
				?>
					<tr align="center">				
					   <td>
							<? if ($k==$count_selected_id_arr) { ?>
								<input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:50px" value="<? echo $data[1]; ?>" />
								<input type="hidden" name="delete_id" id="delete_id"  style="width:50px" value="<? echo $delete_id; ?>" />
							<? } ?>
							<input type="hidden" name="curanci_<? echo $k; ?>" id="curanci_<? echo $k; ?>"  style="width:50px" value="<? echo '1'; ?>" />
							<input type="hidden" name="updateiddtls_<? echo $k; ?>" id="updateiddtls_<? echo $k; ?>" value="<? echo ($row[csf("upd_id")] != 0 ? $row[csf("upd_id")] : "") ?>">
							<input type="hidden" name="deliveryid_<? echo $k; ?>" id="deliveryid_<? echo $k; ?>" value="<? echo $row[csf("delivery_id")]; ?>">
							<input type="text" name="txt_deleverydate_<? echo $k; ?>" id="txt_deleverydate_<? echo $k; ?>"  class="datepicker" style="width:60px" value="<? echo change_date_format($row[csf("delivery_date")]); ?>" disabled />									
						</td>
						<td>
							<input type="text" name="txt_challenno_<? echo $k; ?>" id="txt_challenno_<? echo $k; ?>"  class="text_boxes" style="width:45px" value="<? echo $row[csf("challan_no")]; ?>" readonly />							 
						</td>
						<td>
							<input type="hidden" name="ordernoid_<? echo $k; ?>" id="ordernoid_<? echo $k; ?>" value="<? echo $row[csf("order_id")]; ?>" style="width:40px" > 
							<input type="text" name="txt_orderno_<? echo $k; ?>" id="txt_orderno_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo $po_array[$row[csf('order_id')]]['order'] ?>" readonly />										
						</td>
						<td>
							<input type="text" name="txt_stylename_<? echo $k; ?>" id="txt_stylename_<? echo $k; ?>"  class="text_boxes" style="width:75px;" value="<? echo $po_array[$row[csf('order_id')]]['style']; ?>"  />
						</td>
						<td>
							<input type="text" name="txt_buyername_<? echo $k; ?>" id="txt_buyername_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo $buyer_arr[$po_array[$row[csf('order_id')]]['buyer_name']]; ?>"  />								
						</td>
						<td>			
							<input name="txt_numberroll_<? echo $k; ?>" id="txt_numberroll_<? echo $k; ?>" type="text" class="text_boxes" style="width:40px" value="<? echo $row[csf("carton_roll")]; ?>" readonly />							
						</td> 
						<td>
                        	<input type="hidden" name="bodypartid_<? echo $k; ?>" id="bodypartid_<? echo $k; ?>" value="<? echo $row[csf("body_part_id")]; ?>">
                            <input type="hidden" name="compoid_<? echo $k; ?>" id="compoid_<? echo $k; ?>" value="<? echo $row[csf("febric_description_id")]; ?>">
							<input type="hidden" name="itemid_<? echo $k; ?>" id="itemid_<? echo $k; ?>" value="<? echo $row[csf("item_id")]; ?>">
							<?
								$item_id=array_unique(explode('_',$row[csf('item_id')]));
								$item_name='';
								foreach ($item_id as $val)
								{
									if($item_name=='') $item_name=$prod_febricdesc_arr[$val]; else $item_name.=",".$prod_febricdesc_arr[$val];
								}
							?>
							<input type="text" name="text_febricdesc_<? echo $k; ?>" id="text_febricdesc_<? echo $k; ?>"  class="text_boxes" style="width:100px" value="<? echo $item_name; ?>" readonly/>
						</td>
						<td>
							 <input type="hidden" name="color_process_<? echo $k; ?>" id="color_process_<? echo $k; ?>" value="<? //echo $order_array[$row[csf("order_id")]]['main_process_id']; ?>">
							 <input type="hidden" name="color_id_<? echo $k; ?>" id="color_id_<? echo $k; ?>" value="<? $color_id=implode(',',array_unique(explode(',',$row[csf('color_id')]))); echo $color_id; ?>">
							<input type="text" name="txt_color_process_<? echo $k; ?>" id="txt_color_process_<? echo $k; ?>"  class="text_boxes" style="width:80px" value="<? echo $color_arr[$row[csf("color_id")]];//$grey_color_array[$row[csf('order_id')]][$row[csf('item_id')]] ?>" readonly/>
						</td>
						<td>
							<?
								if($row[csf("upd_id")]==0) { $process=explode(',',$batch_array[$row[csf('batch_id')]]['sub_process_id']); }
								else { $process=explode(',',$row[csf('add_process')]); }
								$add_process="";
								foreach($process as $inf)
								{
									if($add_process=="") $add_process=$conversion_cost_head_array[$inf]; else $add_process.=",".$conversion_cost_head_array[$inf];
								}
							?>
			
							<input type="hidden" name="add_process_<? echo $k; ?>" id="add_process_<? echo $k; ?>" value="<? echo $batch_array[$row[csf('batch_id')]]['sub_process_id']; ?>">
							<input type="text" name="txt_add_process_<? echo $k; ?>" id="txt_add_process_<? echo $k; ?>" class="text_boxes" style="width:115px" value="<? echo $add_process; ?>" readonly/>
						</td>
						<td>
							<?
								$bill_qty='';
								if($row[csf("upd_id")]==0)
								{
									if($data[3]==1)
									{
										$gray_qty=$row[csf("delivery_qty")]/(1-($order_array[$row[csf("order_id")]]['process_loss'] /100));
										$bill_qty=$gray_qty;
									} else { $bill_qty=$row[csf("delivery_qty")]; }
								}
								else { $bill_qty=$row[csf("delivery_qty")]; }
							?>
							<input type="text" name="txt_deliveryqnty_<? echo $k; ?>" id="txt_deliveryqnty_<? echo $k; ?>" onBlur="qnty_caluculation(<? echo $k; ?>);" class="text_boxes_numeric" style="width:50px" value="<? echo number_format($bill_qty, 2, '.', ''); ?>"  />
						</td>
						<td>
							<?
								//$rate_change='';
								//if($row[csf("upd_id")]!=0) { $rate_change=$row[csf("rate")]; } else { $rate_change=$order_array[$row[csf("order_id")]]['rate']; }
							?>
							<input type="text" name="txt_rate_<? echo $k; ?>" id="txt_rate_<? echo $k; ?>" onBlur="qnty_caluculation(<? echo $k; ?>);"  class="text_boxes_numeric" style="width:40px" value="<? echo $row[csf("rate")]; ?>" />
						</td>
						<td>
							<?
								//$total_amount=$bill_qty*$rate_change;
							?>
							<input type="text" name="txt_amount_<? echo $k; ?>" id="txt_amount_<? echo $k; ?>" style="width:55px"  class="text_boxes_numeric"  value="<? echo  $row[csf("amount")]; ?>" readonly />
						</td>
						<td>
							<input type="text" name="txt_remarks_<? echo $k; ?>" id="txt_remarks_<? echo $k; ?>"  class="text_boxes" style="width:80px" value="<? echo $row[csf("remarks")]; ?>" />
					   </td>
					</tr>
				<?
				}
			}
		}
		else
		{
			?>
			<tr align="center">				
				<td>
					<input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:50px" />
					<input type="hidden" name="updateiddtls_1" id="updateiddtls_1" style="width:50px">
					<input type="text" name="txt_deleverydate_1" id="txt_deleverydate_1"  class="datepicker" style="width:60px" readonly />									
				</td>
				<td>
					<input type="text" name="txt_challenno_1" id="txt_challenno_1"  class="text_boxes" style="width:45px" readonly />							 
				</td>
				<td>
					<input type="hidden" name="ordernoid_1" id="ordernoid_1" value="" style="width:50px">
					<input type="text" name="txt_orderno_1" id="txt_orderno_1"  class="text_boxes" style="width:65px" readonly />										
				</td>
				<td>
					<input type="text" name="txt_stylename_1" id="txt_stylename_1"  class="text_boxes" style="width:75px;" />
				</td>
				<td>
					<input type="text" name="txt_buyername_1" id="txt_buyername_1"  class="text_boxes" style="width:65px" />								
				</td>
				<td>			
					<input type="text" name="txt_numberroll_1" id="txt_numberroll_1" class="text_boxes" style="width:40px" readonly />							
				</td>  
				<td>
					<input type="text" name="text_febricdesc_1" id="text_febricdesc_1"  class="text_boxes_numeric" style="width:120px" readonly/>
				</td>
				<td>
					<input type="text" name="txt_color_process_1" id="txt_color_process_1"  class="text_boxes" style="width:80px" readonly/>
				</td>
				<td>
					<input type="hidden" name="add_process_1" id="add_process_1" value="">
					<input type="text" name="txt_add_process_1" id="txt_add_process_1" class="text_boxes" style="width:115px" readonly/>
				</td>
				<td>
					<input type="text" name="txt_qnty_1" id="txt_qnty_1"  class="text_boxes_numeric" style="width:50px" readonly />
				</td>
				<td>
					<input type="text" name="txt_rate_1" id="txt_rate_1"  class="text_boxes" style="width:40px" readonly />
				</td>
				<td>
					<input type="text" name="txt_amount_1" id="txt_amount_1" class="text_boxes" style="width:55px"  readonly />
				</td>
				<td>
					<input type="text" name="txt_remarks_1" id="txt_remarks_1"  class="text_boxes" style="width:80px" />
				</td>
			</tr>
			<?
		}
	}
	exit();
}

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if ($operation==0)   // Insert Here========================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		if (is_duplicate_field( "delivery_id", "subcon_inbound_bill_dtls", "mst_id=$update_id" )==1)
		{
		echo "11**0"; 
		die;			
		}
		if($db_type==0)
		{
			$year_cond=" and YEAR(insert_date)";	
		}
		else if($db_type==2)
		{
			$year_cond=" and TO_CHAR(insert_date,'YYYY')";	
		}
		
		for($i=1; $i<=$tot_row; $i++)
		{
			$color_process="color_process_".$i;  
		}
		/*if (str_replace("'",'',$$color_process)==3)
		{
			$new_bill_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'DYE', date("Y",time()), 5, "select prefix_no,prefix_no_num from  subcon_inbound_bill_mst where company_id=$cbo_company_id and process_id=".$$color_process." $year_cond=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
		}
		else if (str_replace("'",'',$$color_process)==4)
		{*/
			$new_bill_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'DFB', date("Y",time()), 5, "select prefix_no, prefix_no_num from  subcon_inbound_bill_mst where company_id=$cbo_company_id and process_id=4 $year_cond=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
		//}
			$id=return_next_id( "id", "subcon_inbound_bill_mst", 1 ) ; 	
		//if(str_replace("'",'',$update_id)=="")
		//{
			$field_array="id, prefix_no, prefix_no_num, bill_no, company_id, location_id, bill_date, party_id, party_source, bill_for, process_id, inserted_by, insert_date";
			$data_array="(".$id.",'".$new_bill_no[1]."','".$new_bill_no[2]."','".$new_bill_no[0]."',".$cbo_company_id.",".$cbo_location_name.",".$txt_bill_date.",".$cbo_party_name.",".$cbo_party_source.",".$cbo_bill_for.",4,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
			//echo "INSERT INTO subcon_inbound_bill_mst (".$field_array.") VALUES ".$data_array; //die;
			$rID=sql_insert("subcon_inbound_bill_mst",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0;
			$return_no=$new_bill_no[0];
		/*}
		else
		{
			$id=str_replace("'",'',$update_id);
			$field_array="bill_no*company_id*location_id*bill_date*party_id*party_source*bill_for*updated_by*update_date";
			$data_array="".$txt_bill_no."*".$cbo_company_id."*".$cbo_location_name."*".$txt_bill_date."*".$cbo_party_name."*".$cbo_party_source."*".$cbo_bill_for."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
			$rID=sql_update("subcon_inbound_bill_mst",$field_array,$data_array,"id",$update_id,0);
			$return_no=str_replace("'",'',$txt_bill_no);
		}*/
		$id1=return_next_id( "id", "subcon_inbound_bill_dtls",1);
		
		$field_array1 ="id, mst_id, delivery_id, delivery_date, challan_no, order_id, item_id, febric_description_id, body_part_id, add_process, packing_qnty, delivery_qty, rate, amount, remarks, currency_id, process_id, color_id, inserted_by, insert_date";
		$field_array_up ="delivery_id*delivery_date*challan_no*order_id*item_id*febric_description_id*body_part_id*add_process*color_id*packing_qnty*delivery_qty*rate*amount*remarks*currency_id*updated_by*update_date";
		$field_array_delivery="bill_status";
		$field_array_order="cust_buyer*cust_style_ref";
		$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
		{
			$delivery_id="deliveryid_".$i;
			$delevery_date="txt_deleverydate_".$i;
			$challen_no="txt_challenno_".$i;
			$orderid="ordernoid_".$i;
			$item_id="itemid_".$i;
			$compoid="compoid_".$i;
			$bodypartid="bodypartid_".$i;
			$style_name="txt_stylename_".$i;
			$buyer_name="txt_buyername_".$i;
			$number_roll="txt_numberroll_".$i;
			$quantity="txt_deliveryqnty_".$i;
			$rate="txt_rate_".$i;
			$amount="txt_amount_".$i;
			$curanci="curanci_".$i;
			$remarks="txt_remarks_".$i;
			$updateid_dtls="updateiddtls_".$i;
			$color_process="color_process_".$i;
			$color_id="color_id_".$i;
			$add_process="add_process_".$i;
			  
			if(str_replace("'",'',$$updateid_dtls)=="")  
			{ 
				if ($add_comma!=0) $data_array1.=",";
				$data_array1.="(".$id1.",".$id.",".$$delivery_id.",".$$delevery_date.",".$$challen_no.",".$$orderid.",".$$item_id.",".$$compoid.",".$$bodypartid.",".$$add_process.",".$$number_roll.",".$$quantity.",".$$rate.",".$$amount.",".$$remarks.",'".str_replace("'",'',$$curanci)."','".str_replace("'",'',$$color_process)."','".str_replace("'",'',$$color_id)."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id1=$id1+1;
				$add_comma++;
				$id_arr_deli=implode(',',explode('_',str_replace("'",'',$$delivery_id)));
				$delv_id=explode(',',$id_arr_deli);
				//$id_arr_delivery=explode(',',$id_arr_deli);
				//$data_array_delivery[explode(',',str_replace("'",'',$$delivery_id))] =explode("*",("1"));
				foreach($delv_id as $val)
				{
					$id_arr_delivery[]=$val;
					$data_array_delivery[$val] =explode("*",("1"));
				}
			}
			else
			{
				$id_arr[]=str_replace("'",'',$$updateid_dtls);
				$data_array_up[str_replace("'",'',$$updateid_dtls)] =explode("*",("".$$delivery_id."*".$$delevery_date."*".$$challen_no."*".$$orderid."*".$$item_id."*".$$add_process."*".$$color_id."*".$$number_roll."*".$$quantity."*".$$rate."*".$$amount."*".$$remarks."*".$$curanci."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				$id_arr_deli=implode(',',explode('_',str_replace("'",'',$$delivery_id)));
				$delv_id=explode(',',$id_arr_deli);
				//$id_arr_delivery=explode(',',$id_arr_deli);
				//$data_array_delivery[explode(',',str_replace("'",'',$$delivery_id))] =explode("*",("1"));
				foreach($delv_id as $val)
				{
					$id_arr_delivery[]=$val;
					$data_array_delivery[$val] =explode("*",("1"));
				}
			}
			// echo $data_array1;die;
			//order table insert====================================================================================================
			if(str_replace("'",'',$$style_name)=="" || str_replace("'",'',$$buyer_name)=="")  
			{
				$order_id_arr[]=str_replace("'",'',$$orderid);
				$data_array_order[str_replace("'",'',$$orderid)] =explode("*",("".$$buyer_name."*".$$style_name.""));
			}
			else
			{
				$order_id_arr[]=str_replace("'",'',$$orderid);
				$data_array_order[str_replace("'",'',$$orderid)] =explode("*",("".$$buyer_name."*".$$style_name.""));	
			}
		}
		//$rID1=execute_query(bulk_update_sql_statement("subcon_inbound_bill_dtls", "id",$field_array_up,$data_array_up,$id_arr ));
			//echo bulk_update_sql_statement( "subcon_inbound_bill_dtls", "id",$field_array_up,$data_array_up,$id_arr );
		if (str_replace("'",'',$cbo_party_source)==2)
		{
			$rID2=execute_query(bulk_update_sql_statement( "subcon_delivery_dtls", "id",$field_array_delivery,$data_array_delivery,$id_arr_delivery ));
			if($rID2) $flag=1; else $flag=0;
			$rID4=execute_query(bulk_update_sql_statement( "subcon_ord_dtls", "id",$field_array_order,$data_array_order,$order_id_arr ));
			if($rID4) $flag=1; else $flag=0;
		}
		
		if($data_array1!="")
		{
			//echo "insert into subcon_inbound_bill_dtls (".$field_array1.") values ".$data_array1; die; 
			$rID1=sql_insert("subcon_inbound_bill_dtls",$field_array1,$data_array1,1);
			if($rID1) $flag=1; else $flag=0;
		}
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			/*else if($rID)
			{
				mysql_query("ROLLBACK");  
				echo "5**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}*/
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		if($db_type==2)
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			/*else if($rID)
			{
				oci_rollback($con);
				echo "5**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}*/
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}	
		
		disconnect($con);
		die;
	}
	else if ($operation==1)   // Update Here=============================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$id=str_replace("'",'',$update_id);
		$field_array="bill_no*company_id*location_id*bill_date*party_id*party_source*bill_for*updated_by*update_date";
		$data_array="".$txt_bill_no."*".$cbo_company_id."*".$cbo_location_name."*".$txt_bill_date."*".$cbo_party_name."*".$cbo_party_source."*".$cbo_bill_for."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
		$return_no=str_replace("'",'',$txt_bill_no);
		
		
		$sql_dtls="Select id from subcon_inbound_bill_dtls where mst_id=$update_id and status_active=1 and is_deleted=0";
		$nameArray=sql_select( $sql_dtls );
		foreach($nameArray as $row)
		{
			$dtls_update_id_array[]=$row[csf('id')];
		}
		
		$id1=return_next_id( "id", "subcon_inbound_bill_dtls",1);
		
		$field_array1 ="id, mst_id, delivery_id, delivery_date, challan_no, order_id, item_id, febric_description_id, body_part_id, add_process, packing_qnty, delivery_qty, rate, amount, remarks, currency_id, process_id, color_id, inserted_by, insert_date";
			
		$field_array_up ="packing_qnty*delivery_qty*rate*amount*remarks*currency_id*updated_by*update_date";
		
		$field_array_delivery="bill_status";
		$field_array_order="cust_buyer*cust_style_ref";
		
		$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
		{
			$delivery_id="deliveryid_".$i;
			$delevery_date="txt_deleverydate_".$i;
			$challen_no="txt_challenno_".$i;
			$orderid="ordernoid_".$i;
			$item_id="itemid_".$i;
			$compoid="compoid_".$i;
			$bodypartid="bodypartid_".$i;
			$style_name="txt_stylename_".$i;
			$buyer_name="txt_buyername_".$i;
			$number_roll="txt_numberroll_".$i;
			$quantity="txt_deliveryqnty_".$i;
			$rate="txt_rate_".$i;
			$amount="txt_amount_".$i;
			$curanci="curanci_".$i;
			$remarks="txt_remarks_".$i;
			$updateid_dtls="updateiddtls_".$i;
			$color_process="color_process_".$i;
			$color_id="color_id_".$i;
			$add_process="add_process_".$i;
				
			if(str_replace("'",'',$$updateid_dtls)=="")  
			{ 
				  if ($add_comma!=0) $data_array1 .=",";
				  $data_array1 .="(".$id1.",".$id.",".$$delivery_id.",".$$delevery_date.",".$$challen_no.",".$$orderid.",".$$item_id.",".$$compoid.",".$$bodypartid.",".$$add_process.",".$$number_roll.",".$$quantity.",".$$rate.",".$$amount.",".$$remarks.",'".str_replace("'",'',$$curanci)."',".$$color_process.",".$$color_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				  $id1=$id1+1;
				  $add_comma++;
				
				$id_arr_deli=implode(',',explode('_',str_replace("'",'',$$delivery_id)));
				$delv_id=explode(',',$id_arr_deli);
				//$id_arr_delivery=explode(',',$id_arr_deli);
				//$data_array_delivery[explode(',',str_replace("'",'',$$delivery_id))] =explode("*",("1"));
				foreach($delv_id as $val)
				{
					$id_arr_delivery[]=$val;
					$data_array_delivery[$val] =explode("*",("1"));
				}
			}
			else
			{
				$id_arr[]=str_replace("'",'',$$updateid_dtls);
				
				$data_array_up[str_replace("'",'',$$updateid_dtls)] =explode("*",("".$$number_roll."*".$$quantity."*".$$rate."*".$$amount."*".$$remarks."*".$$curanci."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));

				$id_arr_deli=implode(',',explode('_',str_replace("'",'',$$delivery_id)));
				$delv_id=explode(',',$id_arr_deli);
				//$id_arr_delivery=explode(',',$id_arr_deli);
				//$data_array_delivery[explode(',',str_replace("'",'',$$delivery_id))] =explode("*",("1"));
				foreach($delv_id as $val)
				{
					$id_arr_delivery[]=$val;
					$data_array_delivery[$val] =explode("*",("1"));
				}
			}
			//print_r ($data_array_delivery);
		//order table insert====================================================================================================
			if(str_replace("'",'',$$style_name)=="" || str_replace("'",'',$$buyer_name)=="")  
			{
				$order_id_arr[]=str_replace("'",'',$$orderid);
				$data_array_order[str_replace("'",'',$$orderid)] =explode("*",("".$$buyer_name."*".$$style_name.""));
			}
			else
			{
				$order_id_arr[]=str_replace("'",'',$$orderid);
				$data_array_order[str_replace("'",'',$$orderid)] =explode("*",("".$$buyer_name."*".$$style_name.""));	
			}
		//order table insert====================================================================================================
		}
		
		$rID=sql_update("subcon_inbound_bill_mst",$field_array,$data_array,"id",$id,0);
		if($rID) $flag=1; else $flag=0;
		
		$rID1=execute_query(bulk_update_sql_statement("subcon_inbound_bill_dtls", "id",$field_array_up,$data_array_up,$id_arr ));
		if($rID1) $flag=1; else $flag=0;
			//echo $flag;die;
		
			
		if($data_array1!="")
		{
			//echo "insert into subcon_inbound_bill_dtls (".$field_array1.") values ".$data_array1;die;
			$rID1=sql_insert("subcon_inbound_bill_dtls",$field_array1,$data_array1,0);
			if($rID1) $flag=1; else $flag=0;
		}
		
		//echo $delete_id; die;
		if (str_replace("'",'',$cbo_party_source)==1)
		{
			if(implode(',',$id_arr)!="")
			{
				$distance_delete_id=implode(',',array_diff($dtls_update_id_array,$id_arr));
			}
			else
			{
				$distance_delete_id=implode(',',$dtls_update_id_array);
			}
			if(str_replace("'",'',$distance_delete_id)!="")
			{
				$rID3=execute_query( "delete from subcon_inbound_bill_dtls where id in ($distance_delete_id)",0);
				if($rID3) $flag=1; else $flag=0;
			}
		}
		else
		{
			if(str_replace("'",'',$delete_id)!="")
			{
				$dele_id=str_replace("'",'',$delete_id);
				$delete_id_all="'".implode("','",explode(",",$dele_id))."'";
				$rID3=execute_query( "delete from subcon_inbound_bill_dtls where delivery_id in ($delete_id_all)",0);
				if($rID3) $flag=1; else $flag=0;
				
				//echo "delete from subcon_inbound_bill_dtls where delivery_id in ($delete_id_all)";die;
				$new_delete_id=implode(",",explode("_",str_replace("'",'',$delete_id)));
				$all_delv_id=explode(",",$new_delete_id);
				//print_r ($all_delv_id);die;
				for ($i=0;$i<count($all_delv_id);$i++)
				{
					$id_delivery[]=$all_delv_id[$i];
					$data_delivery[str_replace("'",'',$all_delv_id[$i])] =explode(",",("0"));
				}
				//echo bulk_update_sql_statement( "subcon_delivery_dtls", "id",$field_array_delivery,$data_array_delivery,$id_arr_delivery ); die;
				
				//print_r ($id_delivery);die;
				if($id_delivery!='')
				{
					//echo bulk_update_sql_statement( "subcon_delivery_dtls", "id",$field_array_delivery,$data_delivery,$id_delivery );die;
					$rID6=execute_query(bulk_update_sql_statement( "subcon_delivery_dtls", "id",$field_array_delivery,$data_delivery,$id_delivery ));
					if($rID6) $flag=1; else $flag=0;
				}
			}
		}
		if (str_replace("'",'',$cbo_party_source)==2)
		{
			$rID2=execute_query(bulk_update_sql_statement( "subcon_delivery_dtls", "id",$field_array_delivery,$data_array_delivery,$id_arr_delivery ));
			if($rID2) $flag=1; else $flag=0;
			
			//echo bulk_update_sql_statement( "subcon_ord_dtls", "id",$field_array_order,$data_array_order,$order_id_arr );die;
			$rID4=execute_query(bulk_update_sql_statement( "subcon_ord_dtls", "id",$field_array_order,$data_array_order,$order_id_arr ));
			if($rID4) $flag=1; else $flag=0;
		}

				
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			/*else if($rID && $rID1 && $rID2 && $rID4)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}*/
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		if($db_type==2)
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			/*else if($rID && $rID1 && $rID2 && $rID4)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}*/
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}	
		disconnect($con);
		die;
	}
	else if ($operation==2)  //Delete here======================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$id=str_replace("'",'',$update_id);
		$return_no=str_replace("'",'',$txt_bill_no);
		$field_array_delivery="bill_status";
		if(str_replace("'",'',$delete_id)!="")
		{
			$delete_id=str_replace("'",'',$delete_id);
			$rID3=execute_query( "delete from subcon_inbound_bill_dtls where delivery_id in ($delete_id)",0);
			$delete_id=explode(",",str_replace("'",'',$delete_id));
			for ($i=0;$i<count($delete_id);$i++)
			{
				$id_delivery[]=$delete_id[$i];
				$data_delivery[str_replace("'",'',$delete_id[$i])] =explode(",",("0"));
			}
		}
		//echo bulk_update_sql_statement( "subcon_delivery", "id",$field_array_delivery,$data_delivery,$id_delivery );
		$rID4=execute_query(bulk_update_sql_statement( "subcon_delivery", "id",$field_array_delivery,$data_delivery,$id_delivery ));
		
		if($db_type==0)
		{
			if($rID3 && $rID4)
			{
				mysql_query("COMMIT");  
				echo "2**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		disconnect($con);
		die;
	}
}
//======================================================================Bill Print============================================================================================
if($action=="fabric_finishing_print") 
 {
    extract($_REQUEST);
	$data=explode('*',$data);

	$imge_arr=return_library_array( "select master_tble_id,image_location from common_photo_library",'master_tble_id','image_location');
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name");
	$party_library=return_library_array( "select id,buyer_name from lib_buyer", "id","buyer_name");
	$color_library=return_library_array( "select id,color_name from  lib_color", "id","color_name");
	$color_id_arr=return_library_array( "select id, color_id from subcon_delivery_dtls",'id','color_id');
	$inv_item_arr=return_library_array( "select id,material_description from sub_material_dtls",'id','material_description');
	$prod_item_arr=return_library_array( "select id,fabric_description from subcon_production_dtls",'id','fabric_description');
	$prod_process_arr=return_library_array( "select cons_comp_id, process from subcon_production_dtls",'cons_comp_id','process');
	
	$batch_array=array();
	$grey_color_array=array();
	$grey_sql="Select a.color_id, b.fabric_from, b.po_id, b.id, b.item_description from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.entry_form=36 and b.status_active=1 and b.is_deleted=0";
	$grey_sql_result =sql_select($grey_sql);
	foreach($grey_sql_result as $row)
	{
		//$batch_array[$row[csf('id')]]=$row[csf('fabric_from')];
		$batch_array[$row[csf('id')]]['color']=$row[csf('color_id')];
		$batch_array[$row[csf('id')]]['item_description']=$row[csf('item_description')];
	}	
	
	$order_array=array();
	$order_sql="select id, order_no, order_uom, cust_buyer, cust_style_ref from subcon_ord_dtls where status_active=1 and is_deleted=0";
	$order_sql_result =sql_select($order_sql);
	foreach($order_sql_result as $row)
	{
		$order_array[$row[csf('id')]]['order_no']=$row[csf('order_no')];
		$order_array[$row[csf('id')]]['order_uom']=$row[csf('order_uom')];
		$order_array[$row[csf('id')]]['cust_buyer']=$row[csf('cust_buyer')];
		$order_array[$row[csf('id')]]['cust_style_ref']=$row[csf('cust_style_ref')];
	}
	//var_dump($order_array);
	
	$sql_mst="Select id, bill_no, bill_date, party_id, party_source, bill_for, terms_and_condition from subcon_inbound_bill_mst where company_id=$data[0] and id='$data[1]' and status_active=1 and is_deleted=0";
	$dataArray=sql_select($sql_mst);
	?>
    <div style="width:930px;">
       <table width="100%" cellpadding="0" cellspacing="0" >
       <tr>
           <td width="70" align="right"> 
               <img  src='../<? echo $imge_arr[str_replace("'","",$data[0])]; ?>' height='70%' width='70%' />
           </td>
           <td>
        <table width="800" cellspacing="0" align="center">
        <tr>
            <td align="center" style="font-size:x-large"><strong ><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td  align="center" style="font-size:14px">  
				<?
					$nameArray=sql_select( "select plot_no, level_no, road_no, block_no, contact_no, country_id, province, city, zip_code, contact_no, email, website, vat_number from lib_company where id=$data[0] and status_active=1 and is_deleted=0"); 
					foreach ($nameArray as $result)
					{ 
					?>
						<? echo $result[csf('plot_no')]; ?> &nbsp; 
                        <? echo $result[csf('level_no')]?> &nbsp; 
                        <? echo $result[csf('road_no')]; ?> &nbsp; 
                        <? echo $result[csf('block_no')];?> &nbsp; 
                        <? echo $result[csf('city')];?> &nbsp; 
                        <? echo $result[csf('zip_code')]; ?> &nbsp; 
                        <? echo $result[csf('province')];?> &nbsp; 
                        <? echo $country_arr[$result[csf('country_id')]]; ?>&nbsp; <br>
                        <? echo $result[csf('contact_no')];?> &nbsp; 
                        <? echo $result[csf('email')];?> &nbsp; 
                        <? echo $result[csf('website')]; ?> <br>
                        <b> Vat No : <? echo $result[csf('vat_number')]; ?></b> <?
					}
                ?> 
            </td>  
        </tr>
        <tr>
            <td align="center" style="font-size:18px"><strong><? echo $data[3]; ?></strong></td>
        </tr>
        </table>
        </td>
        </tr>
    </table> 
    <table width="930" cellspacing="0" align="" border="0">   
    	  <tr><td colspan="6" align="center"><hr></hr></td></tr>
             <tr>
			 <?
			 	if($dataArray[0][csf('party_source')]==2)
				{
					$party_add=$dataArray[0][csf('party_id')];
					$nameArray=sql_select( "select address_1, web_site, buyer_email, country_id from  lib_buyer where id=$party_add"); 
					foreach ($nameArray as $result)
					{ 
                    	$address="";
						if($result!="") $address=$result[csf('address_1')];//.'<br>'.$country_arr[$result['country_id']].'<br>'.$result['email'].'<br>'.$result['web_site']
					}
				}
			 ?>
             
                <td width="300" rowspan="4" valign="top" colspan="2"><strong>Party :<? echo $party_library[$party_add]; ?><br><? echo $address; ?> </strong></td>
                <td width="130"><strong>Bill No :</strong></td> <td width="175"><? echo $dataArray[0][csf('bill_no')]; ?></td>
                <td width="130"><strong>Bill Date: </strong></td><td width="175px"> <? echo change_date_format($dataArray[0][csf('bill_date')]); ?></td>
            </tr>
             <tr>
                <td><strong>Source :</strong></td> <td><? echo $knitting_source[$dataArray[0][csf('party_source')]]; ?></td>
                <td><strong>&nbsp;</strong></td> <td><? //echo $knitting_source[$dataArray[0][csf('party_source')]]; ?></td>
            </tr>
        </table>
         <br>
         <?
		 if($data[4]==1)
		 {
		 ?>
	<div style="width:100%;">
		<table align="right" cellspacing="0" width="930"  border="1" rules="all" class="rpt_table" >
            <thead bgcolor="#dddddd" align="center">
                <th width="30">SL</th>
                <th width="65" align="center">Challan & <br> Delv. Date</th>
                <th width="90" align="center">Order</th> 
                <th width="70" align="center">Buyer  & <br> Style</th>
                <th width="100" align="center">Fabric Des.</th>
                <th width="70" align="center">Color</th>
                <th width="130" align="center">Process</th>
                <th width="30" align="center">Roll</th>
                <th width="60" align="center">Bill Qty</th>
                <th width="30" align="center">UOM</th>
                <th width="30" align="center">Rate</th>
                <th width="70" align="center">Amount</th>
                <th width="" align="center">Remarks</th>
            </thead>
		 <?
     		$i=1;
			$mst_id=$dataArray[0][csf('id')];
			//echo "select id, delivery_id, delivery_date, challan_no, order_id, item_id, packing_qnty, delivery_qty, rate, amount, remarks, currency_id, process_id from subcon_inbound_bill_dtls  where mst_id='$mst_id' and process_id in (3,4) and status_active=1 and is_deleted=0";
			$sql_result =sql_select("select id, delivery_id, delivery_date, challan_no, order_id, item_id, color_id, packing_qnty, delivery_qty, rate, amount, remarks, currency_id, process_id, add_process from subcon_inbound_bill_dtls  where mst_id='$mst_id' and process_id in (3,4) and status_active=1 and is_deleted=0"); 
			foreach($sql_result as $row)
			{
				if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				//echo $row[csf("add_process")].'kausar';
				$process=explode(',',$row[csf("add_process")]);
				$add_process="";
				foreach($process as $inf)
				{
					if($add_process=="") $add_process=$conversion_cost_head_array[$inf]; else $add_process.=", ".$conversion_cost_head_array[$inf];
				}
                
					/*if($grey_fabric_array[$row[csf('order_id')]][$row[csf('item_id')]]==1)
					{
						$item_name= $inv_item_arr[$row[csf('item_id')]];
					}
					else if($grey_fabric_array[$row[csf('order_id')]][$row[csf('item_id')]]==2)
					{
						$item_name= $prod_item_arr[$row[csf('item_id')]];
					}
					*/
				$item_all= explode(',',$batch_array[$row[csf('item_id')]]['item_description']);
				$item_name="";
				foreach($item_all as $inf)
				{
					if($item_name=="") $item_name=$inf; else $item_name.=", ".$inf;
				}
			?>
				<tr bgcolor="<? echo $bgcolor; ?>"> 
                    <td><? echo $i; ?></td>
                    <td align="center"><p><? echo $row[csf('challan_no')].'<br>'.change_date_format($row[csf('delivery_date')]);; ?></p></td>
                    <td><p><? echo $order_array[$row[csf('order_id')]]['order_no']; ?></p></td>
                    <td align="center"><p><? echo $order_array[$row[csf('order_id')]]['cust_buyer'].'<br>'.$order_array[$row[csf('order_id')]]['cust_style_ref']; ?></p></td>
                    <td><p><? echo $item_name; ?></p></td>
                    <td><p><? echo $color_library[$row[csf('color_id')]];//$color_library[$grey_color_array[$row[csf('order_id')]][$row[csf('item_id')]]]; ?></p></td>
                    <td><p><? echo $add_process; ?></p></td>
                    <td align="right"><p><? echo $row[csf('packing_qnty')]; $tot_packing_qty+=$row[csf('packing_qnty')]; ?>&nbsp;</p></td>
                    <td align="right"><p><? echo number_format($row[csf('delivery_qty')],2,'.',''); $tot_delivery_qty+=$row[csf('delivery_qty')]; ?>&nbsp;</p></td>
                    <td><p><? echo $unit_of_measurement[$order_array[$row[csf('order_id')]]['order_uom']]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf('rate')],2,'.',''); ?>&nbsp;</p></td>
                    <td align="right"><p><? echo number_format($row[csf('amount')],2,'.','');  $total_amount += $row[csf('amount')]; ?>&nbsp;</p></td>
                    <td><p><? echo $row[csf('remarks')]; ?></p></td>
                    <? 
					$carrency_id=$row['currency_id'];
					if($carrency_id==1){$paysa_sent="Paisa";} else if($carrency_id==2){$paysa_sent="CENTS";}
				   ?>
                </tr>
                <?php
                $i++;
			}
			?>
        	<tr> 
                <td align="right" colspan="7"><strong>Total</strong></td>
                <td align="right"><? echo $tot_packing_qty; ?>&nbsp;</td>
                <td align="right"><? echo number_format($tot_delivery_qty,2,'.',''); ?>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td align="right"><? echo $format_total_amount=number_format($total_amount,2,'.',''); ?>&nbsp;</td>
                <td>&nbsp;</td>
			</tr>
           <tr>
               <td colspan="13" align="left"><b>In Word: <? echo number_to_words($format_total_amount,$currency[$carrency_id],$paysa_sent); ?></b></td>
           </tr>
        </table>
        <?
		 }
		 elseif($data[4]==2)
		 {
			 ?>
            <div style="width:100%;">
            <table align="right" cellspacing="0" width="930"  border="1" rules="all" class="rpt_table" >
                <thead bgcolor="#dddddd" align="center">
                    <th width="30">SL</th>
                    <th width="65" align="center">Challan & <br> Delv. Date</th>
                    <th width="100" align="center">Order</th> 
                    <th width="80" align="center">Buyer  & <br> Style</th>
                    <th width="90" align="center">Color</th>
                    <th width="150" align="center">Process</th>
                    <th width="30" align="center">Roll</th>
                    <th width="80" align="center">Bill Qty</th>
                    <th width="50" align="center">Rate</th>
                    <th width="80" align="center">Amount</th>
                    <th width="" align="center">Remarks</th>
                </thead>
             <?
                $i=1;
                $mst_id=$dataArray[0][csf('id')];
                //echo "select delivery_date, challan_no, order_id, max(item_id) as item_id, sum(packing_qnty) as packing_qnty, sum(delivery_qty) as delivery_qty, rate, sum(amount) as amount, add_process, max(remarks) as remarks from subcon_inbound_bill_dtls  where mst_id='$mst_id' and process_id in (3,4) and status_active=1 and is_deleted=0 group by delivery_date, challan_no, order_id, rate, add_process order by delivery_date, challan_no, order_id, rate, add_process";
                $sql_result =sql_select("select delivery_date, challan_no, order_id, color_id, sum(packing_qnty) as packing_qnty, sum(delivery_qty) as delivery_qty, rate, sum(amount) as amount, add_process, max(remarks) as remarks from subcon_inbound_bill_dtls  where mst_id='$mst_id' and process_id in (3,4) and status_active=1 and is_deleted=0 group by delivery_date, challan_no, order_id, color_id, rate, add_process order by delivery_date, challan_no, order_id, color_id, rate, add_process"); 
                foreach($sql_result as $row)
                {
                    if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
                    
					$process=explode(',',$row[csf("add_process")]);
					$add_process="";
					foreach($process as $inf)
					{
						if($add_process=="") $add_process=$conversion_cost_head_array[$inf]; else $add_process.=", ".$conversion_cost_head_array[$inf];
					}
				
					/*if($grey_fabric_array[$row[csf('order_id')]][$row[csf('item_id')]]==1)
					{
						$item_name= $inv_item_arr[$row[csf('item_id')]];
					}
					else if($grey_fabric_array[$row[csf('order_id')]][$row[csf('item_id')]]==2)
					{
						$item_name= $prod_item_arr[$row[csf('item_id')]];
					}
					*/
					//$item_name= $batch_array[$row[csf('item_id')]]['item_description'];
                ?>
                    <tr bgcolor="<? echo $bgcolor; ?>"> 
                        <td><? echo $i; ?></td>
                        <td align="center"><p><? echo $row[csf('challan_no')].'<br>'.change_date_format($row[csf('delivery_date')]);; ?></p></td>
                        <td><p><? echo $order_array[$row[csf('order_id')]]['order_no']; ?></p></td>
                        <td align="center"><p><? echo $order_array[$row[csf('order_id')]]['cust_buyer'].'<br>'.$order_array[$row[csf('order_id')]]['cust_style_ref']; ?></p></td>
                        <td><p><? echo $color_library[$row[csf('color_id')]];//$color_library[$grey_color_array[$row[csf('order_id')]][$row[csf('item_id')]]]; ?></p></td>
                        <td><p><? echo $add_process; ?></p></td>
                        <td align="right"><p><? echo $row[csf('packing_qnty')]; $tot_packing_qty+=$row[csf('packing_qnty')]; ?>&nbsp;</p></td>
                        <td align="right"><p><? echo number_format($row[csf('delivery_qty')],2,'.',''); $tot_delivery_qty+=$row[csf('delivery_qty')]; ?>&nbsp;</p></td>
                        <td align="right"><p><? echo number_format($row[csf('rate')],2,'.',''); ?>&nbsp;</p></td>
                        <td align="right"><p><? echo number_format($row[csf('amount')],2,'.','');  $total_amount += $row[csf('amount')]; ?>&nbsp;</p></td>
                        <td><p><? echo $row[csf('remarks')]; ?></p></td>
                        <? 
                        $carrency_id=$row['currency_id'];
                        if($carrency_id==1){$paysa_sent="Paisa";} else if($carrency_id==2){$paysa_sent="CENTS";}
                       ?>
                    </tr>
                    <?php
                    $i++;
                }
                ?>
                <tr> 
                    <td align="right" colspan="6"><strong>Total</strong></td>
                    <td align="right"><? echo $tot_packing_qty; ?>&nbsp;</td>
                    <td align="right"><? echo number_format($tot_delivery_qty,2,'.',''); ?>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td align="right"><? echo $format_total_amount=number_format($total_amount,2,'.',''); ?>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
               <tr>
                   <td colspan="11" align="left"><b>In Word: <? echo number_to_words($format_total_amount,$currency[$carrency_id],$paysa_sent); ?></b></td>
               </tr>
            </table>
        <?			 
		 }
		?>
        <table width="930" align="left" > 
        	<tr><td colspan="2">&nbsp;</td> </tr>
            <tr><td colspan="2" align="center"><b>TERMS & CONDITION</b></td> </tr>
        <?
			/*$terms_cond_id=$dataArray[0][csf('terms_and_condition')];
			$bill_no=$dataArray[0][csf('bill_no')];
			if ($terms_cond_id!='')
			{*/
				
			$bill_no=$dataArray[0][csf('bill_no')];
			$sql_terms="Select id,terms from subcon_terms_condition where entry_form=2 and bill_no='$bill_no' ";
			$result_sql_terms =sql_select($sql_terms);
			//}
			$i=1;
			if(count($result_sql_terms)>0)
			{
				foreach($result_sql_terms as $rows)
				{
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				?>
					<tr bgcolor="<? echo $bgcolor; ?>"> 
						<td width="30"><? echo $i; ?></td>
						<td><p><? echo $rows[csf('terms')]; ?></p></td>
					</tr>
				<?
				$i++;
				}
			}
			?>
        </table>
        <br>
		 <?
            echo signature_table(48, $data[0], "930px");
         ?>
   </div>
   </div>
<?
}

if($action=="terms_condition_popup")
{
	echo load_html_head_contents("Trems & Condition Search","../../", 1, 1, $unicode);
	extract($_REQUEST);
	
	$_SESSION['page_permission']=$permission;
?>
	<script>
	var permission='<? echo $permission; ?>';
	function add_break_down_tr(i) 
	{
		var row_num=$('#tbl_termcondi_details tr').length-1;
		if (row_num!=i)
		{
			return false;
		}
		else
		{
			i++;
			
			$("#tbl_termcondi_details tr:last").clone().find("input,select").each(function() {
			$(this).attr({
			'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ i },
			'name': function(_, name) { return name + i },
			'value': function(_, value) { return value }              
			});  
			}).end().appendTo("#tbl_termcondi_details");
			$('#increase_'+i).removeAttr("onClick").attr("onClick","add_break_down_tr("+i+");");
			$('#decrease_'+i).removeAttr("onClick").attr("onClick","fn_deletebreak_down_tr("+i+")");
			$('#termscondition_'+i).val("");
			$('#sltd_'+i).val(i);
			//$('#sl_td').i
			//alert(i)
			//document.getElementById('sltd_'+i).innerHTML=i;
		}
	}

	function fn_deletebreak_down_tr(rowNo) 
	{   
		var numRow = $('table#tbl_termcondi_details tbody tr').length; 
		if(numRow==rowNo && rowNo!=1)
		{
			$('#tbl_termcondi_details tbody tr:last').remove();
		}
	}

	function fnc_fabric_finishing_terms_condition( operation )
	{
		var row_num=$('#tbl_termcondi_details tr').length-1;
		var data_all="";
		for (var i=1; i<=row_num; i++)
		{
			if (form_validation('termscondition_'+i,'Term Condition')==false)
			{
				return;
			}
			data_all=data_all+get_submitted_data_string('txt_bill_no*termscondition_'+i,"../../");
		}
		var data="action=save_update_delete_terms_condition&operation="+operation+'&total_row='+row_num+data_all;
		//freeze_window(operation);
		http.open("POST","sub_fabric_finishing_bill_issue_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_fabric_finishing_terms_condition_reponse;
	}

	function fnc_fabric_finishing_terms_condition_reponse()
	{
		if(http.readyState == 4) 
		{
			var reponse=trim(http.responseText).split('**');
			//if (reponse[0].length>2) reponse[0]=10;
			if(reponse[0]==0 || reponse[0]==1)
			{
				parent.emailwindow.hide();
			}
		}
	}
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
<? echo load_freeze_divs ("../../",$permission);  ?>
    <fieldset>
    <input type="hidden" id="txt_bill_no" name="txt_bill_no" value="<? echo str_replace("'","",$txt_bill_no) ?>"/>
        <form id="termscondi_1" autocomplete="off">
        <table width="650" cellspacing="0" class="rpt_table" border="0" id="tbl_termcondi_details" rules="all">
            <thead>
                <tr>
                    <th width="50">Sl</th><th width="530">Terms</th><th ></th>
                </tr>
            </thead>
            <tbody>
				<?
                $data_array=sql_select("select id, terms from  subcon_terms_condition where bill_no=$txt_bill_no");// quotation_id='$data'
                if(count($data_array)>0)
                {
					$i=0;
					foreach( $data_array as $row )
					{
						if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						$i++;
						?>
						<tr id="settr_1" align="center" bgcolor="<? echo $bgcolor;  ?>">
                            <td >
                                <input type="text" id="sltd_<? echo $i;?>"   name="sltd_<? echo $i;?>" style="width:100%;background-color:<? echo $bgcolor;  ?>"  value="<? echo $i; ?>"   /> 
                            </td>
                            <td>
                                <input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>"  /> 
                            </td>
                            <td> 
                                <input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
                                <input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?>);" />
                            </td>
                        </tr>
                        <?
					}
                }
                else
                {
					$data_array=sql_select("select id, terms from  lib_terms_condition where is_default=1");// quotation_id='$data'
					foreach( $data_array as $row )
					{
						if ($i%2==0) $bgcolor="#E9F3FF";  else  $bgcolor="#FFFFFF";
						$i++;
						?>
						<tr id="settr_1" align="center" bgcolor="<? echo $bgcolor;  ?>">
                            <td >
                                <input type="text" id="sltd_<? echo $i;?>"   name="sltd_<? echo $i;?>" style="width:100%; background-color:<? echo $bgcolor;  ?>"  value="<? echo $i; ?>"   /> 
                            </td>
                            <td>
                                <input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>"  /> 
                            </td>
                            <td>
                                <input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
                                <input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?> );" />
                            </td>
						</tr>
						<? 
					}
                } 
                ?>
            </tbody>
        </table>
        <table width="650" cellspacing="0" class="" border="0">
            <tr>
                <td align="center" height="15" width="100%"> </td>
            </tr>
            <tr>
                <td align="center" width="100%" class="button_container">
					<?
						echo load_submit_buttons( $permission, "fnc_fabric_finishing_terms_condition", 0,0 ,"reset_form('termscondi_1','','','','')",1) ; 
                    ?>
                </td> 
            </tr>
        </table>
        </form>
    </fieldset>
	</div>
	</body>           
	<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if($action=="save_update_delete_terms_condition")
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
		
		//if  ( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}		
		 $id=return_next_id( "id", "subcon_terms_condition", 1 ) ;
		 $field_array="id,bill_no,terms,entry_form";
		 for ($i=1;$i<=$total_row;$i++)
		 {
			$termscondition="termscondition_".$i;
			if ($i!=1) $data_array .=",";
			$data_array .="(".$id.",".$txt_bill_no.",".$$termscondition.",2)";
			$id=$id+1;
		 }
		// echo  $data_array;
		$rID_de3=execute_query( "delete from subcon_terms_condition where  bill_no =".$txt_bill_no."",0);

		$rID=sql_insert("subcon_terms_condition",$field_array,$data_array,1);
		//check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "0**".$txt_bill_no;
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".$txt_bill_no;
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID ){
				oci_commit($con);  
				echo "0**".$txt_bill_no;
			}
			else{
				oci_rollback($con);  
				echo "10**".$txt_bill_no;
			}
		}
		disconnect($con);
		die;
	}		
}
?>
