<?
session_start();
include('../../includes/common.php');


$user_id = $_SESSION['logic_erp']["user_id"];
 
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
//************************************ Start *************************************************
$country_library=return_library_array( "select id,country_name from lib_country", "id", "country_name"  );
$lc_num_arr = return_library_array("select id, export_lc_no from com_export_lc where status_active=1 and is_deleted=0", "id", "export_lc_no"  );
$sc_num_arr = return_library_array("select id, contract_no from com_sales_contract where status_active=1 and is_deleted=0", "id", "contract_no");
$order_num_arr=return_library_array("select id, po_number from wo_po_break_down", "id", "po_number");


if ($action=="load_variable_settings")
{
	echo "$('#sewing_production_variable').val(0);\n";
	$sql_result = sql_select("select ex_factory,production_entry from variable_settings_production where company_name=$data and variable_list=1 and status_active=1");
 	foreach($sql_result as $result)
	{
		echo "$('#sewing_production_variable').val(".$result[csf("ex_factory")].");\n";
		echo "$('#styleOrOrderWisw').val(".$result[csf("production_entry")].");\n";
		if($result[csf("ex_factory")]==1)
		{
			echo "$('#txt_ex_quantity').attr('readonly',false);\n";
		}
		
	}
 	exit();
}

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 172, "select id,location_name from lib_location where company_id='$data' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "-- Select Location --", $selected, "" );		 
}

/*if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 172, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );   	 
}*/

if($action=="sys_surch_popup")
{
extract($_REQUEST);
echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
	<script>
	function js_set_value(str)
	{
 		$("#hidden_delivery_id").val(str);
    	parent.emailwindow.hide();
 	}
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
	<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="850" cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" rules="all">
             <thead>                	 
                <th width="160">Transport Com.</th>
                <th width="150">Buyer Name</th>
                <th width="100">Challan No</th>
                <th width="100">Order No</th>
                <th width="200">Ex-Factory Date Range</th>
                <th><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
            </thead>
            <tr align="center">
                <td>  
                <? 
                echo create_drop_down( "cbo_trans_com", 160, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and a.status_active=1 and a.is_deleted=0 and b.party_type=35   order by a.supplier_name","id,supplier_name", 1, "-- Select --", $selected, "",0 );
                ?>
                </td>
                <td>  
                <? 
					echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "",0 );
				?>
                </td>
                <td align="center" >				
                    <input type="text" style="width:100px" class="text_boxes"  name="txt_challan_no" id="txt_challan_no" />			
                </td>
                <td align="center" >				
                    <input type="text" style="width:100px" class="text_boxes"  name="txt_po_no" id="txt_po_no" />			
                </td>
                <td align="center">
                    <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly> To
                    <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
                </td> 
                <td align="center">
                    <input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_trans_com').value+'_'+document.getElementById('txt_challan_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+document.getElementById('txt_po_no').value, 'create_delivery_search_list', 'search_div_delivery', 'garments_delivery_entry_controller','setFilterGrid(\'tbl_invoice_list\',-1)')" style="width:100px;" />
                </td>
            </tr>
            <tr>
                <td align="center" height="40" colspan="6" valign="middle">
                    <? echo load_month_buttons(1);  ?>
                    <input type="hidden" id="hidden_delivery_id" >
                </td>
            </tr>
        </table>
        <div id="search_div_delivery" style="margin-top:20px;"></div>
    </form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?

}


if($action=="create_delivery_search_list")
{
	
 	$ex_data = explode("_",$data);
	$trans_com = $ex_data[0];
	$txt_challan_no = $ex_data[1];
	$txt_date_from = $ex_data[2];
	$txt_date_to = $ex_data[3];
	$company = $ex_data[4];
	$po_no = str_replace("'","",$ex_data[5]);
	//echo $trans_com;die;
	$sql_cond="";
	if($txt_date_from!="" || $txt_date_to!="") 
	{
		if($db_type==0){$sql_cond .= " and a.delivery_date between '".change_date_format($txt_date_from,'yyyy-mm-dd')."' and '".change_date_format($txt_date_to,'yyyy-mm-dd')."'";}
		if($db_type==2 || $db_type==1){ $sql_cond .= " and a.delivery_date between '".date("j-M-Y",strtotime($txt_date_from))."' and '".date("j-M-Y",strtotime($txt_date_to))."'";}
	}
	
	if(trim($company)!="") $sql_cond .= " and a.company_id='$company'";
	
	if(trim($txt_challan_no)!="") $sql_cond .= " and a.challan_no='$txt_challan_no'";
	if(trim($trans_com)!=0) $sql_cond .= " and a.transport_supplier='$trans_com'";
	if(trim($po_no)!="")
	{
		$po_no_id = return_field_value("id as po_id","wo_po_break_down","po_number='$po_no'","po_id");
		$po_cond="and b.po_break_down_id='$po_no_id'";
	}
	else
	{
		$po_cond="";
	}
	if($db_type==0)
	{
		$sql = "select a.id, a.sys_number_prefix_num, year(a.insert_date) as delivery_year, a.sys_number, a.company_id, a.location_id, a.challan_no, a.buyer_id, a.transport_supplier, a.delivery_date, a.lock_no, a.driver_name, a.truck_no, a.dl_no,group_concat(b.po_break_down_id) as po_break_down_id
	from  pro_ex_factory_delivery_mst a,  pro_ex_factory_mst b 
	where a.id=b.delivery_mst_id and a.status_active=1 and a.is_deleted=0 $sql_cond $po_cond
	group by  a.id, a.sys_number_prefix_num, year(a.insert_date), a.sys_number, a.company_id, a.location_id, a.challan_no, a.buyer_id, a.transport_supplier, a.delivery_date, a.lock_no, a.driver_name, a.truck_no, a.dl_no  order by a.id desc";
	}
	else
	{
		$sql = "select a.id, a.sys_number_prefix_num, to_char(a.insert_date,'YYYY') as delivery_year, a.sys_number, a.company_id, a.location_id, a.challan_no, a.buyer_id, a.transport_supplier, a.delivery_date, a.lock_no, a.driver_name, a.truck_no, a.dl_no, listagg(CAST(b.po_break_down_id as VARCHAR(4000)),',') within group (order by b.po_break_down_id) as po_break_down_id
	from  pro_ex_factory_delivery_mst a,  pro_ex_factory_mst b 
	where a.id=b.delivery_mst_id and a.status_active=1 and a.is_deleted=0 $sql_cond $po_cond
	group by  a.id, a.sys_number_prefix_num, to_char(a.insert_date,'YYYY'), a.sys_number, a.company_id, a.location_id, a.challan_no, a.buyer_id, a.transport_supplier, a.delivery_date, a.lock_no, a.driver_name, a.truck_no, a.dl_no  order by a.id desc";
	}
	//echo $sql;die;
	$result = sql_select($sql);
	$exfact_qty_arr=return_library_array( "select delivery_mst_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 and delivery_mst_id>0 group by delivery_mst_id",'delivery_mst_id','ex_factory_qnty');
 	$buyer_name_arr=return_library_array( "select id, short_name from lib_buyer where status_active=1",'id','short_name');
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$trans_com_arr=return_library_array("select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and a.status_active=1 and a.is_deleted=0 and b.party_type=35   order by a.supplier_name","id","supplier_name");
   ?>
     	<table cellspacing="0" width="1030" class="rpt_table" cellpadding="0" border="1" rules="all">
            <thead>
                <th width="30" >SL</th>
                <th width="50" >Sys Num</th>
                <th width="50">Year</th>
                <th width="70" >Buyer Name</th>
                <th width="155" >Transport Company</th>
                <th width="50" >Challan No</th>
                <th width="70" >Delivery Date</th>
                <th width="120" >Driver Name</th>
                <th width="90" >Truck No</th>
                <th width="90">Lock No</th>
                <th width="80">Ex-fact Qty</th>
                <th >Order No</th>
            </thead>
     	</table>
     <div style="width:1030px; max-height:220px;overflow-y:scroll;" >	 
        <table cellspacing="0" width="1012" class="rpt_table" cellpadding="0" border="1" rules="all" id="tbl_invoice_list">
			<?
			$i=1;
            foreach( $result as $row )
            {
                if ($i%2==0)  $bgcolor="#E9F3FF";
                else $bgcolor="#FFFFFF";
				?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none;cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')];?>);" > 
                    <td width="30" align="center"><? echo $i; ?></td>
                    <td width="50" align="center"><p><? echo $row[csf("sys_number_prefix_num")]; ?></p></td>
                    <td width="50" align="center"><p><? echo $row[csf("delivery_year")]; ?></p></td>
                    <td width="70"><p><? echo $buyer_name_arr[$row[csf("buyer_id")]]; ?>&nbsp;</p></td>
                    <td width="155" align="center"><p><? echo $trans_com_arr[$row[csf("transport_supplier")]];?>&nbsp;</p></td>		
                    <td width="50" align="center"><p><? echo $row[csf("challan_no")]; ?>&nbsp;</p></td>	
                    <td width="70" align="center"><p><? echo change_date_format($row[csf("delivery_date")]); ?>&nbsp;</p></td>
                    <td width="120"><p><? echo $row[csf("driver_name")]; ?>&nbsp;</p></td>
                    <td width="90"><p><? echo $row[csf("truck_no")];?>&nbsp;</p></td>	
                    <td width="90"><p><?  echo $row[csf("lock_no")];?>&nbsp;</p></td> 
                    <td width="80" align="right"><p><?  echo number_format($exfact_qty_arr[$row[csf("id")]],0,"","");?></p></td> 
                    <td><p>
					<?
					$po_id_arr=array_unique(explode(",",$row[csf("po_break_down_id")])); 
					$all_po="";
					foreach($po_id_arr as $po_id)
					{
						if($all_po=="") $all_po=$order_num_arr[$po_id]; else $all_po.=", ".$order_num_arr[$po_id];
					}
					echo $all_po;
					?>&nbsp;</p></td>	
                </tr>
				<? 
				$i++;
             }
   		?>
			</table>
		</div> 
	  <?  
exit();	

}

if($action=="populate_muster_from_date")
{
	$sql_mst=sql_select("select id, sys_number, company_id, location_id, challan_no, buyer_id, transport_supplier, delivery_date, lock_no, driver_name, truck_no, dl_no,destination_place,forwarder,mobile_no, do_no, gp_no 
	from  pro_ex_factory_delivery_mst where id=$data");
	foreach($sql_mst as $row)
	{
		echo "$('#txt_system_no').val('".$row[csf('sys_number')]."');\n";
		echo "$('#txt_system_id').val('".$row[csf('id')]."');\n";
		echo "$('#cbo_company_name').val(".$row[csf('company_id')].");\n";
		echo "$('#cbo_location_name').val(".$row[csf('location_id')].");\n";
		echo "$('#txt_challan_no').val('".$row[csf('challan_no')]."');\n";
		echo "$('#cbo_transport_company').val(".$row[csf('transport_supplier')].");\n";
		echo "$('#txt_ex_factory_date').val('".change_date_format($row[csf('delivery_date')])."');\n";
		echo "$('#txt_truck_no').val('".$row[csf('truck_no')]."');\n";
		echo "$('#txt_lock_no').val('".$row[csf('lock_no')]."');\n";
		echo "$('#txt_driver_name').val('".$row[csf('driver_name')]."');\n";
		echo "$('#txt_dl_no').val('".$row[csf('dl_no')]."');\n";
		echo "$('#txt_mobile_no').val('".$row[csf('mobile_no')]."');\n";
		echo "$('#txt_do_no').val('".$row[csf('do_no')]."');\n";
		echo "$('#txt_gp_no').val('".$row[csf('gp_no')]."');\n";
		echo "$('#txt_destination').val('".$row[csf('destination_place')]."');\n";
		echo "$('#cbo_forwarder').val(".$row[csf('forwarder')].");\n";
		//echo "set_button_status(0, permission, 'fnc_exFactory_entry',1,0);\n";
	}
}
 
if($action=="show_dtls_listview_mst")
{
?>	
	<div style="width:930px">
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
            <thead>
                <th width="40">SL</th>
                <th width="120" >Item Name</th>
                <th width="110" >Country</th>
                <th width="120" >Order No</th>
                <th width="70" >Ex-Fact. Date</th>
                <th width="80" >Ex-Fact. Qnty</th>                    
                <th width="120" >Invoice No</th>
                <th width="120" >LC/SC No</th>
                <th align="center">Challan No</th>
            </thead>
    	</table> 
    </div>
	<div style="width:930px;max-height:180px; overflow:y-scroll" id="sewing_production_list_view" align="left">
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table" id="details_table">
		<?  
			$i=1;
			$total_production_qnty=0;
			$sqlEx = sql_select("select id,invoice_no,is_lc,lc_sc_id from com_export_invoice_ship_mst where status_active=1");
			foreach($sqlEx as $row)
			{
				$invoice_data_arr[$row[csf("id")]]["id"]=$row[csf("id")];
				$invoice_data_arr[$row[csf("id")]]["invoice_no"]=$row[csf("invoice_no")];
				$invoice_data_arr[$row[csf("id")]]["is_lc"]=$row[csf("is_lc")];
				$invoice_data_arr[$row[csf("id")]]["lc_sc_id"]=$row[csf("lc_sc_id")];
			}
			//echo "select id,po_break_down_id,item_number_id,country_id,ex_factory_date,ex_factory_qnty,location,lc_sc_no,invoice_no,challan_no from  pro_ex_factory_mst where delivery_mst_id=$data and status_active=1 and is_deleted=0 order by id";
			$sqlResult =sql_select("select a.id,a.po_break_down_id,a.item_number_id,a.country_id,a.ex_factory_date,a.ex_factory_qnty,a.location,a.lc_sc_no,a.invoice_no,b.challan_no from  pro_ex_factory_mst a,  pro_ex_factory_delivery_mst b where a.delivery_mst_id=b.id and  a.delivery_mst_id=$data and a.status_active=1 and a.is_deleted=0 order by id");
 			foreach($sqlResult as $selectResult)
			{
 				if ($i%2==0)  
                	$bgcolor="#E9F3FF";
                else
               	 	$bgcolor="#FFFFFF";
				
				$total_production_qnty+=$selectResult[csf('ex_factory_qnty')];	
				if($invoice_data_arr[$selectResult[csf("invoice_no")]]["is_lc"]==1) //  lc
					$lc_sc = $lc_num_arr[$invoice_data_arr[$selectResult[csf("invoice_no")]]["lc_sc_id"]];
				else if($invoice_data_arr[$selectResult[csf("invoice_no")]]["is_lc"]==2)
					$lc_sc = $sc_num_arr[$invoice_data_arr[$selectResult[csf("invoice_no")]]["lc_sc_id"]];
					
				$invoiceNo = $invoice_data_arr[$selectResult[csf("invoice_no")]]["invoice_no"];
				//$order_num_arr
 			?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="get_php_form_data(<? echo $selectResult[csf('id')]; ?>,'populate_exfactory_form_data','requires/garments_delivery_entry_controller');get_php_form_data('<? echo $selectResult[csf('po_break_down_id')];?>+**+<? echo $selectResult[csf('item_number_id')];?>+**+<? echo $selectResult[csf('country_id')];?>','populate_data_from_search_popup','requires/garments_delivery_entry_controller');" > 
                    <td width="40" align="center"><? echo $i; ?></td>
                    <td width="120" align="center"><p><? echo $garments_item[$selectResult[csf('item_number_id')]]; ?></p></td>
                    <td width="110" align="center"><p><? echo $country_library[$selectResult[csf('country_id')]]; ?>&nbsp;</p></td>
                     <td width="120" align="center"><p><? echo $order_num_arr[$selectResult[csf('po_break_down_id')]]; ?></p></td>
                    <td width="70" align="center"><p><? echo change_date_format($selectResult[csf('ex_factory_date')]); ?></p></td>
                    <td width="80" align="center"><p><? echo $selectResult[csf('ex_factory_qnty')]; ?></p></td>
                    <td width="120" align="center"><p><? echo $invoiceNo; ?>&nbsp;</p></td>
                    <td width="120" align="center"><p><? echo $lc_sc; ?>&nbsp;</p></td>
                    <td align="center"><p><? echo $selectResult[csf('challan_no')]; ?>&nbsp;</p></td>
                </tr>
			<?
			$i++;
			}
			?>
            <!--<tfoot>
            	<tr>
                	<th colspan="3"></th>
                    <th><!? echo $total_production_qnty; ?></th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>-->
		</table>
	</div>
    <!--<script> setFilterGrid("details_table",-1); </script>-->
<?
	exit();
}
 

if ($action=="lcsc_popup")
{
extract($_REQUEST);
$order_id=str_replace("'","",$order_id);
echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
<script>
function js_set_value(str)
{
	$("#lc_id_no").val(str);
	parent.emailwindow.hide();
	//parent.emailwindow.hide();
}
</script>

<?
	if($db_type==0)
	{	
 		$sql = "select a.id, a.invoice_no, a.invoice_date, a.buyer_id, a.lc_sc_id, sum(b.current_invoice_qnty) as order_quantity, group_concat(b.po_breakdown_id) as po_id, a.benificiary_id,a.is_lc from com_export_invoice_ship_mst a, com_export_invoice_ship_dtls b where a.id = b.mst_id and b.current_invoice_qnty>0 and a.status_active=1 and a.is_deleted=0 and b.po_breakdown_id=$order_id group by a.id order by a.invoice_no"; 
	}
	else
	{
		$sql = "select a.id, a.invoice_no, max(a.invoice_date) as invoice_date, a.buyer_id, a.lc_sc_id, sum(b.current_invoice_qnty) as order_quantity, listagg(CAST(b.po_breakdown_id as VARCHAR(4000)),',') within group (order by b.po_breakdown_id) as po_id, a.benificiary_id,a.is_lc from com_export_invoice_ship_mst a, com_export_invoice_ship_dtls b where a.id = b.mst_id and b.current_invoice_qnty>0 and a.status_active=1 and a.is_deleted=0 and b.po_breakdown_id=$order_id group by a.id,a.invoice_no,a.buyer_id,a.lc_sc_id,a.benificiary_id,a.is_lc order by a.invoice_no";
		
	}
	//echo $sql;die;
	$result = sql_select($sql);
 	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	if($db_type==0)
	{
		$po_num_arr=return_library_array("select id, group_concat(distinct(po_number)) as po_number from wo_po_break_down where status_active=1 and is_deleted=0 ", "id", "po_number");
	}
	else
	{
		$po_num_arr=return_library_array("select id, listagg(CAST(po_number as VARCHAR(4000)),',') within group (order by po_number) as po_number from wo_po_break_down where status_active=1 and is_deleted=0 group by id", "id", "po_number");
	}
     //echo create_list_view("list_view","Invoice NO,Invoice Date,Buyer,LC/SC No,Order Qunty,Company","130,100,170,100,100,150","850","250",1,$sql,"js_set_value","invoice_no,lc_sc_no","",1,"0,0,buyer_id,0,0,benificiary_id",$printed_array,"invoice_no,invoice_date,buyer_id,lc_sc_no,order_quantity,benificiary_id","requires/garments_delivery_entry_controller","setFilterGrid('tbl_po_list',1)","0,0,0,0,0,1","","");
   ?>
  	<div style="width:870px; margin-top:10px">
     	<table cellspacing="0" width="100%" class="rpt_table" cellpadding="0" border="1" rules="all">
            <thead>
                <th width="30" >SL</th>
                <th width="120" >Invoice No</th>
                <th width="75" >Invoice Date</th>
                <th width="120" >Buyer</th>
                <th width="150" >LC/SC No</th>
                <th width="120" >Order No</th>
                <th width="120" >Order Qty</th>
                <th width="">Company Name</th>
            </thead>
     	</table>
     </div>
     <div style="width:870px; max-height:320px;overflow-y:scroll;" >	 
        <table cellspacing="0" width="852" class="rpt_table" cellpadding="0" border="1" rules="all" id="tbl_invoice_list">
			<?
			$i=1;
            foreach( $result as $row )
            {
                if ($i%2==0)  $bgcolor="#E9F3FF";
                else $bgcolor="#FFFFFF";
				$po_number=$po_num_arr[$row[csf("po_id")]];
				

				if($row[csf("is_lc")]==1) //  lc
				{
					$lc_sc = $lc_num_arr[$row[csf('lc_sc_id')]];
				}
				else
				{
					$lc_sc = $sc_num_arr[$row[csf('lc_sc_id')]];
				}
				 
 					?>
                    <input type="hidden" id="lc_id_no" name="lc_id_no">
						<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none;cursor:pointer" onClick="js_set_value('<? echo $row[csf('id')];?>,<? echo $row[csf('invoice_no')];?>,<? echo $row[csf('lc_sc_id')]; ?>,<? echo $lc_sc;?>');" > 
							<td width="30" align="center"><? echo $i; ?></td>
                            <td width="120" align="left"><p><? echo $row[csf("invoice_no")]; ?></p></td>
							<td width="75" align="center"><? echo change_date_format($row[csf("invoice_date")]);?></td>		
 							<td width="120"><p><? echo $buyer_arr[$row[csf("buyer_id")]]; ?></p></td>	
							<td width="150"><p><? echo $lc_sc; ?></p></td>
                            <td width="120"><p><? echo $po_number; ?></p></td>
							<td width="120" align="right"><? echo $row[csf("order_quantity")];?> </td>	
 							<td width=""><p><?  echo $company_arr[$row[csf("benificiary_id")]];?></p></td> 	
						</tr>
					<? 
					$i++;
             }
   		?>
			</table>
            <script>setFilterGrid("tbl_invoice_list",-1);</script>
		</div> 
	  <?  
exit();	
}

if($action=="order_popup")
{
extract($_REQUEST);
echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
?>
	<script>
		$(document).ready(function(e) {
            $("#txt_search_common").focus();
        });
		
		function search_populate(str)
		{
			if(str==0) 
			{		
				document.getElementById('search_by_th_up').innerHTML="Order No";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';		 
			}
			else if(str==1) 
			{
				document.getElementById('search_by_th_up').innerHTML="Style Ref. Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';
			}
			else if(str==3) 
			{
				document.getElementById('search_by_th_up').innerHTML="Actual PO Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:230px " class="text_boxes" id="txt_search_common"	value=""  />';
			}
			else //if(str==2)
			{
				var buyer_name = '<option value="0">--- Select Buyer ---</option>';
				<? 
				
					$buyer_arr=return_library_array( "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  order by buyer_name",'id','buyer_name');
					
								
				foreach($buyer_arr as $key=>$val)
				{
					echo "buyer_name += '<option value=\"$key\">".($val)."</option>';";
				} 
				?>
				document.getElementById('search_by_th_up').innerHTML="Select Buyer Name";
				document.getElementById('search_by_td').innerHTML='<select	name="txt_search_common" style="width:230px " class="combo_boxes" id="txt_search_common">'+ buyer_name +'</select>';
			}																																													
		}
	function js_set_value(id,item_id,po_qnty,plan_qnty,country_id)
	{
		$("#hidden_mst_id").val(id);
		$("#hidden_grmtItem_id").val(item_id); 
		$("#hidden_po_qnty").val(po_qnty);
		$("#hidden_country_id").val(country_id);
  		parent.emailwindow.hide();
 	}
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="780" cellspacing="0" cellpadding="0" class="rpt_table" align="center" border="1" rules="all">
    		<tr>
        		<td align="center" width="100%">
                    <table ellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                   		 <thead>                	 
                        	<th width="130">Search By</th>
                        	<th  width="180" align="center" id="search_by_th_up">Enter Order Number</th>
                        	<th width="200">Date Range</th>
                        	<th width="80"><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
                    	</thead>
        				<tr>
                    		<td width="130">  
							<? 
							$searchby_arr=array(0=>"Order No",1=>"Style Ref. Number",2=>"Buyer Name",3=>"Actual PO No");
							echo create_drop_down( "txt_search_by", 130, $searchby_arr,"", 1, "-- Select Sample --", $selected, "search_populate(this.value)",0 );
  							?>
                    		</td>
                   			<td width="180" align="center" id="search_by_td">				
								<input type="text" style="width:230px" class="text_boxes"  name="txt_search_common" id="txt_search_common" onKeyDown="if (event.keyCode == 13) document.getElementById('btn_show').click()" />			
            				</td>
                    		<td align="center">
                            	<input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"> To
					  			<input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					 		</td> 
            		 		<td align="center">
                     			<input type="button" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_by').value+'_'+document.getElementById('txt_search_common').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+<? echo $garments_nature; ?>, 'create_po_search_list_view', 'search_div', 'garments_delivery_entry_controller', 'setFilterGrid(\'tbl_po_list\',-1)')" style="width:100px;" />
                            </td>
        				</tr>
             		</table>
          		</td>
        	</tr>
        	<tr>
            	<td  align="center" height="40" valign="middle">
					<? echo load_month_buttons(1);  ?>
                    <input type="hidden" id="hidden_mst_id">
                    <input type="hidden" id="hidden_grmtItem_id">
                    <input type="hidden" id="hidden_po_qnty">
                    <input type="hidden" id="hidden_country_id">
          		</td>
            </tr>
    	</table> 
        <div style="margin-top:10px" id="search_div"></div>    
    </form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_po_search_list_view")
{
 	$ex_data = explode("_",$data);
	$txt_search_by = $ex_data[0];
	$txt_search_common = $ex_data[1];
	$txt_date_from = $ex_data[2];
	$txt_date_to = $ex_data[3];
	$company = $ex_data[4];
 	$garments_nature = $ex_data[5];
	
	$sql_cond="";
	if(trim($txt_search_common)!="")
	{
		if(trim($txt_search_by)==0)
			$sql_cond = " and b.po_number like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==1)
			$sql_cond = " and a.style_ref_no like '%".trim($txt_search_common)."%'";
		else if(trim($txt_search_by)==2)
			$sql_cond = " and a.buyer_name=trim('$txt_search_common')";	
		else if(trim($txt_search_by)==3)
			$sql_cond = " and c.acc_po_no like '%".trim($txt_search_common)."%'";	
 	}
	if($txt_date_from!="" || $txt_date_to!="") 
	{
		if($db_type==0){$sql_cond .= " and b.shipment_date between '".change_date_format($txt_date_from,'yyyy-mm-dd')."' and '".change_date_format($txt_date_to,'yyyy-mm-dd')."'";}
		if($db_type==2 || $db_type==1){ $sql_cond .= " and b.shipment_date between '".date("j-M-Y",strtotime($txt_date_from))."' and '".date("j-M-Y",strtotime($txt_date_to))."'";}
	}
	
	
	if(trim($company)!="") $sql_cond .= " and a.company_name='$company'";
	if(trim($txt_search_by)==3 && trim($txt_search_common)!="")
	{
		$sql = "select b.id,a.order_uom,a.buyer_name,a.company_name,a.total_set_qnty,a.set_break_down, a.job_no,a.style_ref_no,a.gmts_item_id,a.location_name,b.shipment_date,b.po_number,b.po_quantity ,b.plan_cut 
		from wo_po_details_master a, wo_po_break_down b, wo_po_acc_po_info c  
		where a.job_no = b.job_no_mst and b.id=c.po_break_down_id and a.status_active=1 and  a.is_deleted=0 and b.status_active=1 and  b.is_deleted=0 and c.status_active=1 and 
			c.is_deleted=0 and a.garments_nature=$garments_nature $sql_cond";
	}
	else
	{
		$sql = "select b.id,a.order_uom,a.buyer_name,a.company_name,a.total_set_qnty,a.set_break_down, a.job_no,a.style_ref_no,a.gmts_item_id,a.location_name,b.shipment_date,b.po_number,b.po_quantity ,b.plan_cut from wo_po_details_master a, wo_po_break_down b  where a.job_no = b.job_no_mst and a.status_active=1 and  a.is_deleted=0 and b.status_active=1 and  b.is_deleted=0 and a.garments_nature=$garments_nature $sql_cond";
	}
 	 
	//echo $sql;
	$result = sql_select($sql);
 	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');

	//$po_country_arr=return_library_array( "select po_break_down_id, $select_field"."_concat(distinct(country_id)) as country from wo_po_color_size_breakdown where status_active=1 and is_deleted=0 group by po_break_down_id",'po_break_down_id','country');
	
	
	
	if($db_type==0)
	{
		$po_country_arr=return_library_array( "select po_break_down_id, group_concat(distinct(country_id)) as country from wo_po_color_size_breakdown where status_active=1 and is_deleted=0 group by po_break_down_id",'po_break_down_id','country');
	}
	else
	{
		$po_country_arr=return_library_array( "select po_break_down_id, listagg(CAST(country_id as VARCHAR(4000)),',') within group (order by country_id) as country from wo_po_color_size_breakdown where status_active=1 and is_deleted=0 group by po_break_down_id",'po_break_down_id','country');
	}
	
	
	$po_country_data_arr=array();
	$poCountryData=sql_select( "select po_break_down_id, item_number_id, country_id, sum(order_quantity) as qnty, sum(plan_cut_qnty) as plan_cut_qnty from wo_po_color_size_breakdown where status_active=1 and is_deleted=0 group by po_break_down_id, item_number_id, country_id");
	
	foreach($poCountryData as $row)
	{
		$po_country_data_arr[$row[csf('po_break_down_id')]][$row[csf('item_number_id')]][$row[csf('country_id')]]['po_qnty']=$row[csf('qnty')];
		$po_country_data_arr[$row[csf('po_break_down_id')]][$row[csf('item_number_id')]][$row[csf('country_id')]]['plan_cut_qnty']=$row[csf('plan_cut_qnty')];
	}
	
	
	$total_ex_fac_data_arr=array();
	$total_ex_fac_arr=sql_select( "select po_break_down_id, item_number_id, country_id, sum(ex_factory_qnty) as ex_factory_qnty from pro_ex_factory_mst where status_active=1 and is_deleted=0 group by po_break_down_id, item_number_id, country_id");
	foreach($total_ex_fac_arr as $row)
	{
		$total_ex_fac_data_arr[$row[csf('po_break_down_id')]][$row[csf('item_number_id')]][$row[csf('country_id')]]=$row[csf('ex_factory_qnty')];
	}
	?>
	<div style="width:1030px;">
     	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
            <thead>
                <th width="30">SL</th>
                <th width="70">Shipment Date</th>
                <th width="100">Order No</th>
                <th width="100">Buyer</th>
                <th width="120">Style</th>
                <th width="140">Item</th>
                <th width="100">Country</th>
                <th width="80">Order Qty</th>
                <th width="80">Total Ex-factory Qty</th>
                <th width="80">Balance</th>
                <th>Company Name</th>
            </thead>
     	</table>
     </div>
     <div style="width:1030px; max-height:240px;overflow-y:scroll;" >	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1012" class="rpt_table" id="tbl_po_list">
			<?
			$i=1;
            foreach( $result as $row )
            {
				$exp_grmts_item = explode("__",$row[csf("set_break_down")]);
				$numOfItem = count($exp_grmts_item);
				$set_qty=""; $grmts_item="";
				
				//$country=explode(",",$po_country_arr[$row[csf("id")]]);
				$country=array_unique(explode(",",$po_country_arr[$row[csf("id")]]));
				
				$numOfCountry = count($country);
				
				for($k=0;$k<$numOfItem;$k++)								
				{
					if($row["total_set_qnty"]>1)
					{
						$grmts_item_qty = explode("_",$exp_grmts_item[$k]);
						$grmts_item = $grmts_item_qty[0];
						$set_qty = $grmts_item_qty[1];
					}else
					{
						$grmts_item_qty = explode("_",$exp_grmts_item[$k]);
						$grmts_item = $grmts_item_qty[0];
						$set_qty = $grmts_item_qty[1];
					}
					
					foreach($country as $country_id)
					{
						if ($i%2==0)  $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						
						//$po_qnty=$row[csf("po_quantity")]; $plan_cut_qnty=$row[csf("plan_cut")];
						$po_qnty=$po_country_data_arr[$row[csf('id')]][$grmts_item][$country_id]['po_qnty'];
						$plan_cut_qnty=$po_country_data_arr[$row[csf('id')]][$grmts_item][$country_id]['plan_cut_qnty'];
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none;cursor:pointer" onClick="js_set_value(<? echo $row[csf("id")];?>,'<? echo $grmts_item;?>','<? echo $po_qnty;?>','<? echo $plan_cut_qnty;?>','<? echo $country_id;?>');" > 
								<td width="30" align="center"><? echo $i; ?></td>
								<td width="70" align="center"><? echo change_date_format($row[csf("shipment_date")]);?></td>		
								<td width="100"><p><? echo $row[csf("po_number")]; ?></p></td>
								<td width="100"><p><? echo $buyer_arr[$row[csf("buyer_name")]]; ?></p></td>	
								<td width="120"><p><? echo $row[csf("style_ref_no")]; ?></p></td>
								<td width="140"><p><?  echo $garments_item[$grmts_item];?></p></td>	
								<td width="100"><p><? echo $country_library[$country_id]; ?>&nbsp;</p></td>
								<td width="80" align="right"><? echo $po_qnty; //$po_qnty*$set_qty;?>&nbsp;</td>
                                <td width="80" align="right">
								<?
								echo $total_cut_qty=$total_ex_fac_data_arr[$row[csf('id')]][$grmts_item][$country_id];
                                 ?> &nbsp;
                               </td>
                               <td width="80" align="right">
                                <?
                                 $balance=$po_qnty-$total_cut_qty;
                                 echo $balance;
                                 ?>&nbsp;
                               </td>
								<td><?  echo $company_arr[$row[csf("company_name")]];?> </td> 	
							</tr>
						<? 
						$i++;
					}
				}
            }
   		?>
        </table>
    </div> 
	<?	
exit();	
}
 
if($action=="populate_data_from_search_popup")
{
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	$country_id = $dataArr[2];
	
	$res = sql_select("select a.id,a.po_quantity,a.plan_cut, a.po_number,a.po_quantity,b.company_name, b.buyer_name, b.style_ref_no,b.gmts_item_id, b.order_uom, b.job_no,b.location_name,a.shipment_date   from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.id=$po_id"); 
	
 	foreach($res as $result)
	{
		echo "$('#txt_order_qty').val('".$result[csf('po_quantity')]."');\n";
		echo "$('#cbo_item_name').val(".$item_id.");\n";
		echo "$('#cbo_country_name').val(".$country_id.");\n";
		
		
		echo "$('#txt_order_no').val('".$result[csf('po_number')]."');\n";
		echo "$('#hidden_po_break_down_id').val('".$result[csf('id')]."');\n";
		echo "$('#cbo_buyer_name').val('".$result[csf('buyer_name')]."');\n";
		echo "$('#txt_style_no').val('".$result[csf('style_ref_no')]."');\n"; 		
		echo "$('#txt_shipment_date').val('".change_date_format($result[csf('shipment_date')])."');\n";
		echo "$('#txt_job_no').val('".$result[csf('job_no')]."');\n";
		
		$finish_qty = return_field_value("sum(production_quantity)","pro_garments_production_mst","po_break_down_id=".$result[csf('id')]." and item_number_id='$item_id' and production_type=8 and country_id='$country_id' and status_active=1 and is_deleted=0");
 		if($finish_qty=="")$finish_qty=0;
		
		$total_produced = return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=".$result[csf('id')]." and item_number_id='$item_id' and country_id='$country_id' and status_active=1 and is_deleted=0");
		if($total_produced=="")$total_produced=0;
		
 		echo "$('#txt_finish_quantity').val('".$finish_qty."');\n";
 		echo "$('#txt_cumul_quantity').attr('placeholder','".$total_produced."');\n";
		echo "$('#txt_cumul_quantity').val('".$total_produced."');\n";
		$yet_to_produced = $finish_qty-$total_produced;
		echo "$('#txt_yet_quantity').attr('placeholder','".$yet_to_produced."');\n";
		echo "$('#txt_yet_quantity').val('".$yet_to_produced."');\n";
  	}
 	exit();	
}

if($action=="color_and_size_level")
{
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	$variableSettings = $dataArr[2];
	$styleOrOrderWisw = $dataArr[3];
	$country_id = $dataArr[4];
	
	$color_library=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$size_library=return_library_array( "select id, size_name from lib_size",'id','size_name');
	//#############################################################################################//
	// order wise - color level, color and size level
	
	$ex_fac_value=array();
	
	//$variableSettings=2;
	
	if( $variableSettings==2 ) // color level
	{
		if($db_type==0)
		{
			/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, sum(plan_cut_qnty) as plan_cut_qnty, 
			(select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) 
			from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, 
			(select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) 
			from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty 
			from wo_po_color_size_breakdown
			where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 group by color_number_id";*/
			
			$sql = "select a.item_number_id, a.color_number_id, sum(a.order_quantity) as order_quantity, sum(a.plan_cut_qnty) as plan_cut_qnty,
					sum(CASE WHEN b.production_type=8 then b.production_qnty ELSE 0 END) as production_qnty
					from wo_po_color_size_breakdown a 
					left join pro_garments_production_dtls b on a.id=b.color_size_break_down_id
					where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id order by a.id";
					
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				
			}
		}
		else
		{
			$sql = "select a.item_number_id, a.color_number_id, sum(a.order_quantity) as order_quantity, sum(a.plan_cut_qnty) as plan_cut_qnty,
					sum(CASE WHEN b.production_type=8 then b.production_qnty ELSE 0 END) as production_qnty
					from wo_po_color_size_breakdown a 
					left join pro_garments_production_dtls b on a.id=b.color_size_break_down_id
					where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id order by a.id";
					
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				
			}
		}
	}
	else if( $variableSettings==3 ) //color and size level
	{
		/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty, (select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, (select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty  
			from wo_po_color_size_breakdown
			where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1";*/
			
			
			$prodData = sql_select("select a.color_size_break_down_id,sum(a.production_qnty) as production_qnty
										from pro_garments_production_dtls a,pro_garments_production_mst b where a.status_active=1 and a.mst_id=b.id and b.po_break_down_id='$po_id' and b.item_number_id='$item_id' and b.country_id='$country_id' and a.color_size_break_down_id!=0 and a.production_type=8 group by a.color_size_break_down_id");
			foreach($prodData as $row)
			{				  
				$color_size_pro_qnty_array[$row[csf('color_size_break_down_id')]]= $row[csf('production_qnty')];
			}
			
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,a.size_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id, a.size_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]][$row_exfac[csf("size_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				

			}
					
			/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty 
				from wo_po_color_size_breakdown
				where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 order by id,color_number_id";*/
			$sql = "select a.id, a.item_number_id, a.size_number_id, a.color_number_id, a.order_quantity, a.plan_cut_qnty, a.color_order, a.size_order
					from wo_po_color_size_breakdown a
					where   a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 order by a.color_number_id, a.size_order";
	}
	else // by default color and size level
	{
		/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty, (select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, (select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty  
			from wo_po_color_size_breakdown
			where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1";*/
			
			
			$prodData = sql_select("select a.color_size_break_down_id,sum(a.production_qnty) as production_qnty
										from pro_garments_production_dtls a,pro_garments_production_mst b where a.status_active=1 and a.mst_id=b.id and b.po_break_down_id='$po_id' and b.item_number_id='$item_id' and b.country_id='$country_id' and a.color_size_break_down_id!=0 and a.production_type=8 group by a.color_size_break_down_id");
			foreach($prodData as $row)
			{				  
				$color_size_pro_qnty_array[$row[csf('color_size_break_down_id')]]= $row[csf('production_qnty')];
			}
			
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,a.size_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id, a.size_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]][$row_exfac[csf("size_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				
			}
					
			/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty 
				from wo_po_color_size_breakdown
				where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 order by id,color_number_id";*/
			$sql = "select a.id, a.item_number_id, a.size_number_id, a.color_number_id, a.order_quantity, a.plan_cut_qnty, a.color_order, a.size_order
					from wo_po_color_size_breakdown a
					where   a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 order by a.color_number_id, a.size_order";
				
	}
	
	//print_r($ex_fac_value);die;
	
	$colorResult = sql_select($sql);		
	//print_r($sql);
	$colorHTML="";
	$colorID='';
	$chkColor = array(); 
	$i=0;$totalQnty=0;
	foreach($colorResult as $color)
	{
		if( $variableSettings==2 ) // color level
		{
			//echo "shajjad_".$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]];
			
			 
			$colorHTML .='<tr><td>'.$color_library[$color[csf("color_number_id")]].'</td><td><input type="text" name="txt_color" id="colSize_'.($i+1).'" style="width:80px"  class="text_boxes_numeric" placeholder="'.($color[csf("production_qnty")]-$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]]).'" onblur="fn_colorlevel_total('.($i+1).')"></td></tr>';				
			$totalQnty += $color[csf("production_qnty")]-$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]];
			$colorID .= $color[csf("color_number_id")].",";
		}
		else //color and size level
		{
			if( !in_array( $color[csf("color_number_id")], $chkColor ) )
			{
				if( $i!=0 ) $colorHTML .= "</table></div>";
				$i=0;
				$colorHTML .= '<h3 align="left" id="accordion_h'.$color[csf("color_number_id")].'" style="width:300px" class="accordion_h" onClick="accordion_menu( this.id,\'content_search_panel_'.$color[csf("color_number_id")].'\', \'\',1)"> <span id="accordion_h'.$color[csf("color_number_id")].'span">+</span>'.$color_library[$color[csf("color_number_id")]].' : <span id="total_'.$color[csf("color_number_id")].'"></span> </h3>';
				$colorHTML .= '<div id="content_search_panel_'.$color[csf("color_number_id")].'" style="display:none" class="accord_close"><table id="table_'.$color[csf("color_number_id")].'">';
				$chkColor[] = $color[csf("color_number_id")];					
			}
			//$index = $color[csf("size_number_id")].$color[csf("color_number_id")];
			$colorID .= $color[csf("size_number_id")]."*".$color[csf("color_number_id")].",";
			
			$pro_qnty=$color_size_pro_qnty_array[$color[csf('id')]];
			$exfac_qnty=$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]][$color[csf('size_number_id')]];
			
			$colorHTML .='<tr><td>'.$size_library[$color[csf("size_number_id")]].'</td><td><input type="text" name="colorSize" id="colSize_'.$color[csf("color_number_id")].($i+1).'"  class="text_boxes_numeric" style="width:100px" placeholder="'.($pro_qnty-$exfac_qnty).'" onblur="fn_total('.$color[csf("color_number_id")].','.($i+1).')"></td></tr>';				
		}
		$i++; 
	}
	//echo $colorHTML;die; 
	if( $variableSettings==2 ){ $colorHTML = '<table id="table_color" class="rpt_table"><thead><th width="100">Color</th><th width="80">Quantity</th></thead><tbody>'.$colorHTML.'<tbody><tfoot><tr><th>Total</th><th><input type="text" id="total_color" placeholder="'.$totalQnty.'" class="text_boxes_numeric" style="width:80px" ></th></tr></tfoot></table>'; }
	echo "$('#breakdown_td_id').html('".addslashes($colorHTML)."');\n";
	$colorList = substr($colorID,0,-1);
	echo "$('#hidden_colorSizeID').val('".$colorList."');\n";
	//#############################################################################################//
	exit();
}

if($action=="show_dtls_listview")
{
	$dataArr = explode("**",$data);
	$po_id = $dataArr[0];
	$item_id = $dataArr[1];
	$country_id = $dataArr[2];
?>	
	<div style="width:930px">
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
            <thead>
                <th width="40">SL</th>
                <th width="150" align="center">Item Name</th>
                <th width="110" align="center">Country</th>
                <th width="110" align="center">Ex-Fact. Date</th>
                <th width="110" align="center">Ex-Fact. Qnty</th>                    
                <th width="120" align="center">Invoice No</th>
                <th width="120" align="center">LC/SC No</th>
                <th align="center">Challan No</th>
            </thead>
    	</table> 
    </div>
	<div style="width:930px;max-height:180px; overflow:y-scroll" id="sewing_production_list_view" align="left">
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
		<?  
			$i=1;
			$total_production_qnty=0;
			$sqlResult =sql_select("select id,po_break_down_id,item_number_id,country_id,ex_factory_date,ex_factory_qnty,location,lc_sc_no,invoice_no,challan_no from  pro_ex_factory_mst where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and status_active=1 and is_deleted=0 order by id");
 			foreach($sqlResult as $selectResult)
			{
 				if ($i%2==0)  
                	$bgcolor="#E9F3FF";
                else
               	 	$bgcolor="#FFFFFF";
					
				$total_production_qnty+=$selectResult[csf('ex_factory_qnty')];	
  		
				$sqlEx = sql_select("select id,invoice_no,is_lc,lc_sc_id from com_export_invoice_ship_mst where id='".$selectResult[csf('invoice_no')]."'");
				foreach($sqlEx as $val)
				{
					if($val[csf("is_lc")]==1) //  lc
						$lc_sc = $lc_num_arr[$val[csf('lc_sc_id')]];
					else
						$lc_sc = $sc_num_arr[$val[csf('lc_sc_id')]];
						
					$invoiceNo = $val[csf('invoice_no')];
				}	
 			?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="get_php_form_data(<? echo $selectResult[csf('id')]; ?>,'populate_exfactory_form_data','requires/garments_delivery_entry_controller');" > 
                    <td width="40" align="center"><? echo $i; ?></td>
                    <td width="150" align="center"><p><? echo $garments_item[$selectResult[csf('item_number_id')]]; ?></p></td>
                    <td width="110" align="center"><p><? echo $country_library[$selectResult[csf('country_id')]]; ?>&nbsp;</p></td>
                    <td width="110" align="center"><p><? echo change_date_format($selectResult[csf('ex_factory_date')]); ?></p></td>
                    <td width="110" align="center"><p><? echo $selectResult[csf('ex_factory_qnty')]; ?></p></td>
                    <td width="120" align="center"><p><? echo $invoiceNo; ?>&nbsp;</p></td>
                    <td width="120" align="center"><p><? echo $lc_sc; ?>&nbsp;</p></td>
                    <td align="center"><p><? echo $selectResult[csf('challan_no')]; ?>&nbsp;</p></td>
                </tr>
			<?
			$i++;
			}
			?>
            <!--<tfoot>
            	<tr>
                	<th colspan="3"></th>
                    <th><!? echo $total_production_qnty; ?></th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>-->
		</table>
	</div>
<?
	exit();
}

if($action=="show_country_listview")
{
?>	
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="370" class="rpt_table">
        <thead>
            <th width="30">SL</th>
            <th width="110">Item Name</th>
            <th width="80">Country</th>
            <th width="75">Shipment Date</th>
            <th>Order Qty.</th>                    
        </thead>
    </table>
	<div id="scroll_body" style="width:388px; max-height:450px; overflow-x:hidden;  overflow-y:scroll;">   
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="370" class="rpt_table" id="tbl_body_1">
		<?  
		$i=1;
		$sqlResult =sql_select("select po_break_down_id, item_number_id, country_id, max(country_ship_date) as country_ship_date, sum(order_quantity) as order_qnty, sum(plan_cut_qnty) as plan_cut_qnty from wo_po_color_size_breakdown where po_break_down_id='$data' and status_active=1 and is_deleted=0 group by po_break_down_id, item_number_id, country_id");
		foreach($sqlResult as $row)
		{
			if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
		?>
			<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="put_country_data(<? echo $row[csf('po_break_down_id')].",".$row[csf('item_number_id')].",".$row[csf('country_id')].",".$row[csf('order_qnty')].",".$row[csf('plan_cut_qnty')]; ?>);"> 
				<td width="30"><? echo $i; ?></td>
				<td width="110"><p><? echo $garments_item[$row[csf('item_number_id')]]; ?></p></td>
				<td width="80"><p><? echo $country_library[$row[csf('country_id')]]; ?>&nbsp;</p></td>
				<td width="75" align="center"><? if($row[csf('country_ship_date')]!="0000-00-00") echo change_date_format($row[csf('country_ship_date')]); ?>&nbsp;</td>
				<td align="right"><?  echo $row[csf('order_qnty')]; ?></td>
			</tr>
		<?	
			$i++;
		}
		?>
	</table>
    </div>
	<?
	exit();
}

if($action=="populate_exfactory_form_data")
{
	$ex_fac_value=array();
	$color_library=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$size_library=return_library_array( "select id, size_name from lib_size",'id','size_name');
	$sqlEx = sql_select("select id,invoice_no,is_lc,lc_sc_id from com_export_invoice_ship_mst where status_active=1");
	foreach($sqlEx as $row)
	{
		$invoice_data_arr[$row[csf("id")]]["id"]=$row[csf("id")];
		$invoice_data_arr[$row[csf("id")]]["invoice_no"]=$row[csf("invoice_no")];
		$invoice_data_arr[$row[csf("id")]]["is_lc"]=$row[csf("is_lc")];
		$invoice_data_arr[$row[csf("id")]]["lc_sc_id"]=$row[csf("lc_sc_id")];
	}
	
	
	$sqlResult =sql_select("select id,garments_nature,po_break_down_id,item_number_id,country_id,location,ex_factory_date,ex_factory_qnty,total_carton_qnty,challan_no,invoice_no,lc_sc_no,carton_qnty,transport_com,remarks,shiping_status,entry_break_down_type,inspection_qty_validation  from pro_ex_factory_mst where id='$data' and status_active=1 and is_deleted=0 order by id");
	/*$sqlResult =sql_select("select a.id,a.garments_nature,a.po_break_down_id,a.item_number_id,a.country_id,a.location,a.ex_factory_date,a.ex_factory_qnty,a.total_carton_qnty,a.challan_no,a.invoice_no,a.lc_sc_no,a.carton_qnty,a.transport_com,a.remarks,a.shiping_status,a.entry_break_down_type,b.id as delivery_id,b.sys_number,b.transport_supplier,b.lock_no,b.driver_name,b.truck_no,b.dl_no,b.transport_supplier  from pro_ex_factory_mst a, pro_ex_factory_delivery_mst b where a.id='$data' and a.delivery_mst_id=b.id and b.status_active=1 and b.is_deleted=0  and a.status_active=1 and a.is_deleted=0 order by a.id");*/
 	foreach($sqlResult as $result)
	{
		 
 		//echo "$('#cbo_location_name').val('".$result[csf('location')]."');\n";
		//echo "$('#txt_ex_factory_date').val('".change_date_format($result[csf('ex_factory_date')])."');\n";
		echo "$('#txt_ex_quantity').attr('placeholder','".$result[csf('ex_factory_qnty')]."');\n";
 		echo "$('#txt_ex_quantity').val('".$result[csf('ex_factory_qnty')]."');\n";
		echo "$('#txt_total_carton_qnty').val('".$result[csf('total_carton_qnty')]."');\n";
		//echo "$('#txt_challan_no').val('".$result[csf('challan_no')]."');\n";
		echo "$('#cbo_ins_qty_validation_type').val('".$result[csf('inspection_qty_validation')]."');\n";
		
		echo "$('#txt_invoice_no').val('');\n";			
		echo "$('#txt_invoice_no').attr('placeholder','');\n";
 		echo "$('#txt_lc_sc_no').val('');\n";			
		echo "$('#txt_lc_sc_no').attr('placeholder','');\n";
		
		
		
		//$sqlEx = sql_select("select id,invoice_no,is_lc,lc_sc_id from com_export_invoice_ship_mst where id='".$result[csf('invoice_no')]."'");
		/*foreach($sqlEx as $val)
		{*/
		echo "$('#txt_invoice_no').val('".$invoice_data_arr[$result[csf('invoice_no')]]["invoice_no"]."');\n";			
		echo "$('#txt_invoice_no').attr('placeholder','".$invoice_data_arr[$result[csf('invoice_no')]]["id"]."');\n";
		

		if($invoice_data_arr[$result[csf('invoice_no')]]["is_lc"]==1) //  lc
				$lc_sc =$lc_num_arr[$invoice_data_arr[$result[csf('invoice_no')]]["lc_sc_id"]];
			else
				$lc_sc =$sc_num_arr[$invoice_data_arr[$result[csf('invoice_no')]]["lc_sc_id"]];
		
		echo "$('#txt_lc_sc_no').val('".$lc_sc."');\n";			
		echo "$('#txt_lc_sc_no').attr('placeholder','".$invoice_data_arr[$result[csf('invoice_no')]]["lc_sc_id"]."');\n";
		//}	
		
				
 		echo "$('#txt_ctn_qnty').val('".$result[csf('carton_qnty')]."');\n";
		echo "$('#txt_transport_com').val('".$result[csf('transport_com')]."');\n";
		echo "$('#txt_remark').val('".$result[csf('remarks')]."');\n";
		echo "$('#shipping_status').val('".$result[csf('shiping_status')]."');\n";
		
		echo "$('#txt_mst_id').val('".$result[csf('id')]."');\n";
 		echo "set_button_status(1, permission, 'fnc_exFactory_entry',1,1);\n";
		
		//break down of color and size------------------------------------------
 		//#############################################################################################//
		// order wise - color level, color and size level

		$variableSettings = $result[csf('entry_break_down_type')];
		
		
		//$variableSettings=2;
		
		if( $variableSettings!=1 ) // gross level
		{ 
			$po_id = $result[csf('po_break_down_id')];
			$item_id = $result[csf('item_number_id')];
			$country_id = $result[csf('country_id')];
			
			$sql_dtls = sql_select("select color_size_break_down_id,production_qnty,size_number_id, color_number_id from  pro_ex_factory_dtls a,wo_po_color_size_breakdown b where a.mst_id=$data and a.status_active=1 and a.color_size_break_down_id=b.id and b.po_break_down_id='$po_id' and b.item_number_id='$item_id' and b.country_id='$country_id'");	
			foreach($sql_dtls as $row)
			{				  
				if( $variableSettings==2 ) $index = $row[csf('color_number_id')]; else $index = $row[csf('size_number_id')].$row[csf('color_number_id')];
			  	$amountArr[$index] = $row[csf('production_qnty')];
			}  
			
			if( $variableSettings==2 ) // color level
			{
				if($db_type==0)
				{
					/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, sum(plan_cut_qnty) as plan_cut_qnty, (select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, (select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty 
					from wo_po_color_size_breakdown
					where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 group by color_number_id";*/
					
					$sql = "select a.item_number_id, a.color_number_id, sum(a.order_quantity) as order_quantity, sum(a.plan_cut_qnty) as plan_cut_qnty,
							sum(CASE WHEN b.production_type=8 then b.production_qnty ELSE 0 END) as production_qnty
							from wo_po_color_size_breakdown a 
							left join pro_garments_production_dtls b on a.id=b.color_size_break_down_id
							where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id order by a.item_number_id, a.color_number_id";
							
					$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
							left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
							where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id  order by a.item_number_id, a.color_number_id");
					foreach($sql_exfac as $row_exfac)
					{
						$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]]=$row_exfac[csf("ex_production_qnty")];
						
					}
				}
				else
				{
					$sql = "select a.item_number_id, a.color_number_id, sum(a.order_quantity) as order_quantity, sum(a.plan_cut_qnty) as plan_cut_qnty,
							sum(CASE WHEN b.production_type=8 then b.production_qnty ELSE 0 END) as production_qnty
							from wo_po_color_size_breakdown a 
							left join pro_garments_production_dtls b on a.id=b.color_size_break_down_id
							where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id  order by a.item_number_id, a.color_number_id";
							
					$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
							left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
							where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id  order by a.item_number_id, a.color_number_id");
					foreach($sql_exfac as $row_exfac)
					{
						$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]]=$row_exfac[csf("ex_production_qnty")];
						
					}
				}
				
			}
			else if( $variableSettings==3 ) //color and size level
			{
				/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty, (select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, (select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty  
					from wo_po_color_size_breakdown
					where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1"; */
					
					$prodData = sql_select("select a.color_size_break_down_id,sum(a.production_qnty) as production_qnty
										from pro_garments_production_dtls a,pro_garments_production_mst b where a.status_active=1 and a.mst_id=b.id and b.po_break_down_id='$po_id' and b.item_number_id='$item_id' and b.country_id='$country_id' and a.color_size_break_down_id!=0 and a.production_type=8 group by a.color_size_break_down_id");
			foreach($prodData as $row)
			{				  
				$color_size_pro_qnty_array[$row[csf('color_size_break_down_id')]]= $row[csf('production_qnty')];
			}
			
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,a.size_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id, a.size_number_id  order by a.item_number_id, a.color_number_id, a.size_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]][$row_exfac[csf("size_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				
			}
					
			/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty 
				from wo_po_color_size_breakdown
				where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 order by color_number_id, size_number_id";*/
			$sql = "select a.id, a.item_number_id, a.size_number_id, a.color_number_id, a.order_quantity, a.plan_cut_qnty, a.color_order, a.size_order
					from wo_po_color_size_breakdown a
					where   a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 order by a.color_number_id, a.size_order";
				
			}
			else // by default color and size level
			{
				/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty, (select sum(CASE WHEN pdtls.color_size_break_down_id=wo_po_color_size_breakdown.id then pdtls.production_qnty ELSE 0 END) from pro_garments_production_dtls pdtls where pdtls.production_type=8 and pdtls.is_deleted=0 ) as production_qnty, (select sum(CASE WHEN ex.color_size_break_down_id=wo_po_color_size_breakdown.id then ex.production_qnty ELSE 0 END) from pro_ex_factory_dtls ex where ex.is_deleted=0 ) as ex_production_qnty  
					from wo_po_color_size_breakdown
					where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1"; */
					
					
					$prodData = sql_select("select a.color_size_break_down_id,sum(a.production_qnty) as production_qnty
										from pro_garments_production_dtls a,pro_garments_production_mst b where a.status_active=1 and a.mst_id=b.id and b.po_break_down_id='$po_id' and b.item_number_id='$item_id' and b.country_id='$country_id' and a.color_size_break_down_id!=0 and a.production_type=8 group by a.color_size_break_down_id");
			foreach($prodData as $row)
			{				  
				$color_size_pro_qnty_array[$row[csf('color_size_break_down_id')]]= $row[csf('production_qnty')];
			}
			
			$sql_exfac=sql_select("select a.item_number_id,a.color_number_id,a.size_number_id,sum(ex.production_qnty) as ex_production_qnty from wo_po_color_size_breakdown a
                    left join pro_ex_factory_dtls ex on ex.color_size_break_down_id=a.id
                    where a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 group by a.item_number_id, a.color_number_id, a.size_number_id order by a.item_number_id, a.color_number_id, a.size_number_id");
			foreach($sql_exfac as $row_exfac)
			{
				$ex_fac_value[$row_exfac[csf("item_number_id")]][$row_exfac[csf("color_number_id")]][$row_exfac[csf("size_number_id")]]=$row_exfac[csf("ex_production_qnty")];
				
			}
					
			/*$sql = "select id, item_number_id, size_number_id, color_number_id, order_quantity, plan_cut_qnty 
				from wo_po_color_size_breakdown
				where po_break_down_id='$po_id' and item_number_id='$item_id' and country_id='$country_id' and is_deleted=0 and status_active=1 order by color_number_id, size_number_id";*/
				
			$sql = "select a.id, a.item_number_id, a.size_number_id, a.color_number_id, a.order_quantity, a.plan_cut_qnty, a.color_order, a.size_order
					from wo_po_color_size_breakdown a
					where   a.po_break_down_id='$po_id' and a.item_number_id='$item_id' and a.country_id='$country_id' and a.is_deleted=0 and a.status_active=1 order by a.color_number_id, a.size_order";
				
				
			}
 			$colorResult = sql_select($sql);
 			//print_r($sql);die;
			$colorHTML="";
			$colorID='';
			$chkColor = array(); 
			$i=0;$totalQnty=0;$colorWiseTotal=0;
			foreach($colorResult as $color)
			{
				if( $variableSettings==2 ) // color level
				{  
					$amount = $amountArr[$color[csf("color_number_id")]];
					$colorHTML .='<tr><td>'.$color_library[$color[csf("color_number_id")]].'</td><td><input type="text" name="txt_color" id="colSize_'.($i+1).'" style="width:80px"  class="text_boxes_numeric" placeholder="'.($color[csf("production_qnty")]-$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]]+$amount).'" value="'.$amount.'" onblur="fn_colorlevel_total('.($i+1).')"></td></tr>';				
					$totalQnty += $amount;
					$colorID .= $color[csf("color_number_id")].",";
				}
				else //color and size level
				{
					$index = $color[csf("size_number_id")].$color[csf("color_number_id")];
					$amount = $amountArr[$index];
					if( !in_array( $color[csf("color_number_id")], $chkColor ) )
					{
						if( $i!=0 ) $colorHTML .= "</table></div>";
						$i=0;$colorWiseTotal=0;
						$colorHTML .= '<h3 align="left" id="accordion_h'.$color[csf("color_number_id")].'" style="width:300px" class="accordion_h" onClick="accordion_menu( this.id,\'content_search_panel_'.$color[csf("color_number_id")].'\', \'\',1)"> <span id="accordion_h'.$color[csf("color_number_id")].'span">+</span>'.$color_library[$color[csf("color_number_id")]].' : <span id="total_'.$color[csf("color_number_id")].'"></span> </h3>';
						$colorHTML .= '<div id="content_search_panel_'.$color[csf("color_number_id")].'" style="display:none" class="accord_close"><table id="table_'.$color[csf("color_number_id")].'">';
						$chkColor[] = $color[csf("color_number_id")];
						$totalFn .= "fn_total(".$color[csf("color_number_id")].");";
					}
 					$colorID .= $color[csf("size_number_id")]."*".$color[csf("color_number_id")].",";
					
					$pro_qnty=$color_size_pro_qnty_array[$color[csf('id')]];
					$exfac_qnty=$ex_fac_value[$color[csf('item_number_id')]][$color[csf('color_number_id')]][$color[csf('size_number_id')]];
					
					$colorHTML .='<tr><td>'.$size_library[$color[csf("size_number_id")]].'</td><td><input type="text" name="colorSize" id="colSize_'.$color[csf("color_number_id")].($i+1).'"  class="text_boxes_numeric" style="width:100px" placeholder="'.($pro_qnty-$exfac_qnty+$amount).'" onblur="fn_total('.$color[csf("color_number_id")].','.($i+1).')" value="'.$amount.'" ></td></tr>';				
					$colorWiseTotal += $amount;
				}
				$i++; 
			}
			//echo $colorHTML;die; 
			if( $variableSettings==2 ){ $colorHTML = '<table id="table_color" class="rpt_table"><thead><th width="100">Color</th><th width="80">Quantity</th></thead><tbody>'.$colorHTML.'<tbody><tfoot><tr><th>Total</th><th><input type="text" id="total_color" placeholder="'.$totalQnty.'" value="'.$totalQnty.'" class="text_boxes_numeric" style="width:80px" ></th></tr></tfoot></table>'; }
			echo "$('#breakdown_td_id').html('".addslashes($colorHTML)."');\n";
			if( $variableSettings==3 )echo "$totalFn;\n";
			$colorList = substr($colorID,0,-1);
			echo "$('#hidden_colorSizeID').val('".$colorList."');\n";
		}//end if condtion
	}
 	exit();		
}

//pro_ex_factory_mst
if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if ($operation==0) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
 		//table lock here 
		//if  ( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		if(str_replace("'","",$txt_system_id)=="")
		{
			$delivery_mst_id=return_next_id("id", "pro_ex_factory_delivery_mst", 1);

			if($db_type==2) $mrr_cond="and  TO_CHAR(insert_date,'YYYY')=".date('Y',time()); else if($db_type==0) $mrr_cond="and year(insert_date)=".date('Y',time());
			$new_sys_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', 'GDE', date("Y",time()), 5, "select sys_number_prefix,sys_number_prefix_num from pro_ex_factory_delivery_mst where company_id=$cbo_company_name $mrr_cond order by id DESC ", "sys_number_prefix", "sys_number_prefix_num" ));
			
			$field_array_delivery="id, sys_number_prefix, sys_number_prefix_num, sys_number, company_id, location_id, challan_no, buyer_id, transport_supplier, delivery_date, lock_no, driver_name, truck_no, dl_no, mobile_no, do_no, gp_no, destination_place, forwarder, inserted_by, insert_date";
			$data_array_delivery="(".$delivery_mst_id.",'".$new_sys_number[1]."','".$new_sys_number[2]."','".$new_sys_number[0]."', ".$cbo_company_name.",".$cbo_location_name.",".$new_sys_number[2].",".$cbo_buyer_name.",".$cbo_transport_company.",".$txt_ex_factory_date.",".$txt_lock_no.",".$txt_driver_name.",".$txt_truck_no.",".$txt_dl_no.",".$txt_mobile_no.",".$txt_do_no.",".$txt_gp_no.",".$txt_destination.",".$cbo_forwarder.",".$user_id.",'".$pc_date_time."')";
			$mrr_no=$new_sys_number[0];
			$mrr_no_challan=$new_sys_number[2];
			
		}
		else
		{
			$delivery_mst_id=str_replace("'","",$txt_system_id);
			$mrr_no=str_replace("'","",$txt_system_no);
			$mrr_no_challan=str_replace("'","",$txt_challan_no);
			
			$field_array_delivery="company_id*location_id*buyer_id*transport_supplier*delivery_date*lock_no*driver_name*truck_no*dl_no*mobile_no*do_no*gp_no*destination_place*forwarder*updated_by*update_date";
			$data_array_delivery="".$cbo_company_name."*".$cbo_location_name."*".$cbo_buyer_name."*".$cbo_transport_company."*".$txt_ex_factory_date."*".$txt_lock_no."*".$txt_driver_name."*".$txt_truck_no."*".$txt_dl_no."*".$txt_mobile_no."*".$txt_do_no."*".$txt_gp_no."*".$txt_destination."*".$cbo_forwarder."*".$user_id."*'".$pc_date_time."'";
			
			
		}
		
		$country_order_qty=return_field_value("sum(order_quantity)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0");
		
		$country_exfactory_qty=return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0");
		$country_exfactory_qty=$country_exfactory_qty+str_replace("'","",$txt_ex_quantity);
		if($country_exfactory_qty>=$country_order_qty) $country_order_status=3; else $country_order_status=str_replace("'","",$shipping_status); 
		
		
		//----------Compare buyer inspection qty and ex-factory qty for validation----------------
		$is_control=return_field_value("is_control","variable_settings_production","company_name=$cbo_company_name and variable_list=33 and page_category_id=32");
		if($is_control==1)
		{
			$cbo_ins_qty_validation_type=str_replace("'","",$cbo_ins_qty_validation_type);
			if($cbo_ins_qty_validation_type==2)
			{
			$country_insfection_qty=return_field_value("sum(inspection_qnty)","pro_buyer_inspection","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and inspection_status=1 and status_active=1 and is_deleted=0");
				if($country_insfection_qty < $country_exfactory_qty)
				{
					echo "25**".str_replace("'","",$hidden_po_break_down_id);
					disconnect($con);
					die;
				}
				
			}
			else
			{
			$order_insfection_qty=return_field_value("sum(inspection_qnty)","pro_buyer_inspection","po_break_down_id=$hidden_po_break_down_id and inspection_status=1 and status_active=1 and is_deleted=0");
			
			$order_exfactory_qty=return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=$hidden_po_break_down_id and status_active=1 and is_deleted=0");
			
				if($order_insfection_qty < $order_exfactory_qty+str_replace("'","",$txt_ex_quantity))
				{
					echo "25**".str_replace("'","",$hidden_po_break_down_id);
					disconnect($con);
					die;
				}
			}
			
		}
		//--------------------------------------------------------------Compare end;
		
		
		
		
		$id=return_next_id("id", "pro_ex_factory_mst", 1);
		
  		$field_array1="id, delivery_mst_id, garments_nature, po_break_down_id, item_number_id, country_id, location, ex_factory_date, ex_factory_qnty, total_carton_qnty, challan_no, invoice_no, lc_sc_no, carton_qnty, transport_com, remarks, shiping_status, entry_break_down_type,inspection_qty_validation, inserted_by, insert_date";
		$data_array1="(".$id.",".$delivery_mst_id.",".$garments_nature.",".$hidden_po_break_down_id.", ".$cbo_item_name.",".$cbo_country_name.",".$cbo_location_name.",".$txt_ex_factory_date.",".$txt_ex_quantity.",".$txt_total_carton_qnty.",".$mrr_no_challan.",'".$invoice_id."','".$lcsc_id."',".$txt_ctn_qnty.",".$txt_transport_com.",".$txt_remark.",".$shipping_status.",".$sewing_production_variable.",".$cbo_ins_qty_validation_type.",".$user_id.",'".$pc_date_time."')";
		
		
		//echo "INSERT INTO pro_ex_factory_delivery_mst (".$field_array1.") VALUES ".$data_array1;die;
		
 		//$rID=sql_insert("pro_ex_factory_mst",$field_array1,$data_array1,1);

		$sts_country = execute_query("update wo_po_color_size_breakdown set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);

		$country_wise_status=return_field_value("count(id)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and shiping_status<>3 and status_active=1 and is_deleted=0");
		if($country_wise_status>0) $order_status=2; else $order_status=3;
 		$sts_ex = execute_query("update wo_po_break_down set shiping_status=$order_status where id=$hidden_po_break_down_id",1);
		
		
		// pro_ex_factory_dtls table entry here ----------------------------------///
		$field_array="id,mst_id,color_size_break_down_id,production_qnty";
  		
		if(str_replace("'","",$sewing_production_variable)==2)//color level wise
		{		
			$color_sizeID_arr=sql_select( "select id,color_number_id from wo_po_color_size_breakdown where po_break_down_id=$hidden_po_break_down_id and item_number_id=$cbo_item_name and country_id=$cbo_country_name and color_mst_id!=0 order by id" );
			$colSizeID_arr=array(); 
			foreach($color_sizeID_arr as $val){
				$index = $val[csf("color_number_id")];
				$colSizeID_arr[$index]=$val[csf("id")];
			}	
			// $colorIDvalue concate as colorID*Value**colorID*Value -------------------------//
 			$rowEx = explode("**",$colorIDvalue); 
 			$dtls_id=return_next_id("id", "pro_ex_factory_dtls", 1);
			$data_array="";$j=0;
			foreach($rowEx as $rowE=>$val)
			{
				$colorSizeNumberIDArr = explode("*",$val);
				
				if($j==0)$data_array = "(".$dtls_id.",".$id.",'".$colSizeID_arr[$colorSizeNumberIDArr[0]]."','".$colorSizeNumberIDArr[1]."')";
				else $data_array .= ",(".$dtls_id.",".$id.",'".$colSizeID_arr[$colorSizeNumberIDArr[0]]."','".$colorSizeNumberIDArr[1]."')";
				$dtls_id=$dtls_id+1;							
 				$j++;								
			}
 		}
		
		if(str_replace("'","",$sewing_production_variable)==3)//color and size wise
		{		
			$color_sizeID_arr=sql_select( "select id,size_number_id,color_number_id from wo_po_color_size_breakdown where po_break_down_id=$hidden_po_break_down_id and item_number_id=$cbo_item_name and country_id=$cbo_country_name order by size_number_id,color_number_id" );
			$colSizeID_arr=array(); 
			foreach($color_sizeID_arr as $val){
				$index = $val[csf("size_number_id")].$val[csf("color_number_id")];
				$colSizeID_arr[$index]=$val[csf("id")];
			}	
			//	colorIDvalue concate as sizeID*colorID*value***sizeID*colorID*value	--------------------------// 
 			$rowEx = explode("***",$colorIDvalue); 
			$dtls_id=return_next_id("id", "pro_ex_factory_dtls", 1);
			$data_array="";$j=0;
			foreach($rowEx as $rowE=>$valE)
			{
				$colorAndSizeAndValue_arr = explode("*",$valE);
				$sizeID = $colorAndSizeAndValue_arr[0];
				$colorID = $colorAndSizeAndValue_arr[1];				
				$colorSizeValue = $colorAndSizeAndValue_arr[2];
				$index = $sizeID.$colorID;
 				
				if($j==0)$data_array = "(".$dtls_id.",".$id.",'".$colSizeID_arr[$index]."','".$colorSizeValue."')";
				else $data_array .= ",(".$dtls_id.",".$id.",'".$colSizeID_arr[$index]."','".$colorSizeValue."')";
				$dtls_id=$dtls_id+1;
 				$j++;
			}
		}
		
		//echo "INSERT INTO pro_ex_factory_dtls (".$field_array1.") VALUES ".$data_array1;die;
		
		
		$rID=sql_insert("pro_ex_factory_mst",$field_array1,$data_array1,1);
		$DeliveryrID=true;
		if(str_replace("'","",$txt_system_id)=="")
		{
			$DeliveryrID=sql_insert("pro_ex_factory_delivery_mst",$field_array_delivery,$data_array_delivery,1);
		}
		else
		{
			$DeliveryrID=sql_update("pro_ex_factory_delivery_mst",$field_array_delivery,$data_array_delivery,"id",str_replace("'","",$txt_system_id),1);
		}
		$dtlsrID=true;
		if(str_replace("'","",$sewing_production_variable)==2 || str_replace("'","",$sewing_production_variable)==3)
		{
 			$dtlsrID=sql_insert("pro_ex_factory_dtls",$field_array,$data_array,1);
		} 	  
		
		$invoiceID=true;
		if($invoice_id!="")
		{
 			$invoiceID=sql_update("com_export_invoice_ship_mst","ex_factory_date",$txt_ex_factory_date,"id",$invoice_id,1);
		} 
		
		$sts_ex_mst = execute_query("update pro_ex_factory_mst set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);	
		 
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);

		if($db_type==0)
		{
		
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $DeliveryrID && $dtlsrID && $sts_ex_mst && $sts_country && $sts_ex && $invoiceID)
				{
					mysql_query("COMMIT");  
					echo "0**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID  && $DeliveryrID && $sts_ex_mst && $sts_ex && $sts_country)
				{
					mysql_query("COMMIT");  
					echo "0**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID  && $DeliveryrID && $dtlsrID && $sts_ex_mst && $sts_country && $sts_ex && $invoiceID)
				{
					oci_commit($con); 
					echo "0**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID  && $DeliveryrID && $sts_ex_mst && $sts_ex && $sts_country)
				{
					oci_commit($con);  
					echo "0**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		disconnect($con);
		die;
	}
  	else if ($operation==1) // Update Here End------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		
		
		$delivery_mst_id=str_replace("'","",$txt_system_id);
		$mrr_no=str_replace("'","",$txt_system_no);
		$mrr_no_challan=str_replace("'","",$txt_challan_no);
		$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
		$buyer_id_chack=return_field_value("buyer_id","pro_ex_factory_delivery_mst","id=$delivery_mst_id","buyer_id");
		if($buyer_id_chack!=$cbo_buyer_name)
		{
			echo "50";die;
		}
		//table lock here 
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**1"; die;}
		
		
		
		$field_array1="garments_nature*location*ex_factory_date*ex_factory_qnty*total_carton_qnty*challan_no*invoice_no*lc_sc_no*carton_qnty*transport_com*remarks*shiping_status*entry_break_down_type*inspection_qty_validation*updated_by*update_date";
		$data_array1="".$garments_nature."*".$cbo_location_name."*".$txt_ex_factory_date."*".$txt_ex_quantity."*".$txt_total_carton_qnty."*".$txt_challan_no."*'".$invoice_id."'*'".$lcsc_id."'*".$txt_ctn_qnty."*".$txt_transport_com."*".$txt_remark."*".$shipping_status."*".$sewing_production_variable."*".$cbo_ins_qty_validation_type."*".$user_id."*'".$pc_date_time."'";
		
		$field_array_delivery="company_id*location_id*buyer_id*transport_supplier*delivery_date*lock_no*driver_name*truck_no*dl_no*mobile_no*do_no*gp_no*destination_place*forwarder*updated_by*update_date";
		$data_array_delivery="".$cbo_company_name."*".$cbo_location_name."*".$cbo_buyer_name."*".$cbo_transport_company."*".$txt_ex_factory_date."*".$txt_lock_no."*".$txt_driver_name."*".$txt_truck_no."*".$txt_dl_no."*".$txt_mobile_no."*".$txt_do_no."*".$txt_gp_no."*".$txt_destination."*".$cbo_forwarder."*".$user_id."*'".$pc_date_time."'";
		
 		//$rID=sql_update("pro_ex_factory_mst",$field_array1,$data_array1,"id","".$txt_mst_id."",1);
		//echo $country_order_qty."**".$data_array;die;

		// pro_ex_factory_mst table data entry here
		$country_order_qty=return_field_value("sum(order_quantity)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0");
		
		$country_exfactory_qty=return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0 and id<>$txt_mst_id");
		$country_exfactory_qty=$country_exfactory_qty+str_replace("'","",$txt_ex_quantity);
		
		if($country_exfactory_qty>=$country_order_qty) $country_order_status=3; else $country_order_status=str_replace("'","",$shipping_status); 
		
		
		//----------Compare buyer inspection qty and ex-factory qty for validation----------------
		$is_control=return_field_value("is_control","variable_settings_production","company_name=$cbo_company_name and variable_list=33 and page_category_id=32");
		if($is_control==1)
		{
			
			$cbo_ins_qty_validation_type=str_replace("'","",$cbo_ins_qty_validation_type);
			if($cbo_ins_qty_validation_type==2)
			{
			$country_insfection_qty=return_field_value("sum(inspection_qnty)","pro_buyer_inspection","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and inspection_status=1 and status_active=1 and is_deleted=0");
				if($country_insfection_qty < $country_exfactory_qty)
				{
					echo "25**".str_replace("'","",$hidden_po_break_down_id);
					disconnect($con);
					die;
				}
				
			}
			else
			{
			$order_insfection_qty=return_field_value("sum(inspection_qnty)","pro_buyer_inspection","po_break_down_id=$hidden_po_break_down_id and inspection_status=1 and status_active=1 and is_deleted=0");
			
			$order_exfactory_qty=return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=$hidden_po_break_down_id and status_active=1 and is_deleted=0 and id<>$txt_mst_id");
			
				if($order_insfection_qty < $order_exfactory_qty+str_replace("'","",$txt_ex_quantity))
				{
					echo "25**".str_replace("'","",$hidden_po_break_down_id);
					disconnect($con);
					die;
				}
			}
			
		}
		//--------------------------------------------------------------Compare end;
		
		
		
		
		
		$sts_country = execute_query("update wo_po_color_size_breakdown set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);

		$country_wise_status=return_field_value("count(id)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and shiping_status<>3 and status_active=1 and is_deleted=0");
		if($country_wise_status>0) $order_status=2; else $order_status=3;
 		$sts_ex = execute_query("update wo_po_break_down set shiping_status=$order_status where id=$hidden_po_break_down_id",1);
		
		
		
		if(str_replace("'","",$sewing_production_variable)!=1 && str_replace("'","",$txt_mst_id)!='')// check is not gross level
		{
			// pro_ex_factory_dtls table entry here ----------------------------------///
			$dtlsrDelete = execute_query("delete from pro_ex_factory_dtls where mst_id=$txt_mst_id",1);
			$field_array="id, mst_id,color_size_break_down_id,production_qnty";
			
			if(str_replace("'","",$sewing_production_variable)==2)//color level wise
			{		
				$color_sizeID_arr=sql_select( "select id,color_number_id from wo_po_color_size_breakdown where po_break_down_id=$hidden_po_break_down_id and item_number_id=$cbo_item_name and country_id=$cbo_country_name and color_mst_id!=0 order by id" );
				$colSizeID_arr=array(); 
				foreach($color_sizeID_arr as $val){
					$index = $val[csf("color_number_id")];
					$colSizeID_arr[$index]=$val[csf("id")];
				}	
				// $colorIDvalue concate as colorID*Value**colorID*Value -------------------------//
				$rowEx = explode("**",$colorIDvalue); 
				$dtls_id=return_next_id("id", "pro_ex_factory_dtls", 1);
				$data_array="";$j=0;
				foreach($rowEx as $rowE=>$val)
				{
					$colorSizeNumberIDArr = explode("*",$val);
					
					if($j==0)$data_array = "(".$dtls_id.",".$txt_mst_id.",'".$colSizeID_arr[$colorSizeNumberIDArr[0]]."','".$colorSizeNumberIDArr[1]."')";
					else $data_array .= ",(".$dtls_id.",".$txt_mst_id.",'".$colSizeID_arr[$colorSizeNumberIDArr[0]]."','".$colorSizeNumberIDArr[1]."')";
					$dtls_id=$dtls_id+1;							
					$j++;								
				}
			}
			
			if(str_replace("'","",$sewing_production_variable)==3)//color and size wise
			{		
				$color_sizeID_arr=sql_select( "select id,size_number_id,color_number_id from wo_po_color_size_breakdown where po_break_down_id=$hidden_po_break_down_id and item_number_id=$cbo_item_name and country_id=$cbo_country_name order by size_number_id,color_number_id" );
				$colSizeID_arr=array(); 
				foreach($color_sizeID_arr as $val){
					$index = $val[csf("size_number_id")].$val[csf("color_number_id")];
					$colSizeID_arr[$index]=$val[csf("id")];
				}	
				
				//	colorIDvalue concate as sizeID*colorID*value***sizeID*colorID*value	--------------------------// 
				$rowEx = explode("***",$colorIDvalue); 
				$dtls_id=return_next_id("id", "pro_ex_factory_dtls", 1);
				$data_array="";$j=0;
				foreach($rowEx as $rowE=>$valE)
				{
					$colorAndSizeAndValue_arr = explode("*",$valE);
					$sizeID = $colorAndSizeAndValue_arr[0];
					$colorID = $colorAndSizeAndValue_arr[1];				
					$colorSizeValue = $colorAndSizeAndValue_arr[2];
					$index = $sizeID.$colorID;
					
					if($j==0)$data_array = "(".$dtls_id.",".$txt_mst_id.",'".$colSizeID_arr[$index]."','".$colorSizeValue."')";
					else $data_array .= ",(".$dtls_id.",".$txt_mst_id.",'".$colSizeID_arr[$index]."','".$colorSizeValue."')";
					$dtls_id=$dtls_id+1;
					$j++;
				}
			}
			
			//$dtlsrID=sql_insert("pro_ex_factory_dtls",$field_array,$data_array,1);
		}//end cond
		
		$rID=$deliveryrID=$dtlsrID=$invoiceID=true;
		$rID=sql_update("pro_ex_factory_mst",$field_array1,$data_array1,"id","".$txt_mst_id."",1);
		$deliveryrID=sql_update("pro_ex_factory_delivery_mst",$field_array_delivery,$data_array_delivery,"id","".$delivery_mst_id."",1);
		if(str_replace("'","",$sewing_production_variable)==2 || str_replace("'","",$sewing_production_variable)==3)
		{
			$dtlsrID=sql_insert("pro_ex_factory_dtls",$field_array,$data_array,1);
		} 
		if($invoice_id!="")
		{
 			$invoiceID=sql_update("com_export_invoice_ship_mst","ex_factory_date",$txt_ex_factory_date,"id",$invoice_id,1);
		} 
		
		$sts_ex_mst = execute_query("update pro_ex_factory_mst set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);
		
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);
				
		if($db_type==0)
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $deliveryrID && $dtlsrID && $sts_country && $sts_ex && $sts_ex_mst && $dtlsrDelete)
				{
					mysql_query("COMMIT");  
					echo "1**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID && $deliveryrID && $sts_country && $sts_ex && $sts_ex_mst)
				{
					mysql_query("COMMIT");  
					echo "1**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if(str_replace("'","",$sewing_production_variable)!=1)
			{
				if($rID && $deliveryrID && $dtlsrID && $sts_country && $sts_ex && $sts_ex_mst && $dtlsrDelete)
				{
					oci_commit($con); 
					echo "1**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
			else
			{
				if($rID && $deliveryrID && $sts_country && $sts_ex && $sts_ex_mst)
				{
					oci_commit($con); 
					echo "1**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no."**".$mrr_no_challan;
				}
				else
				{
					oci_rollback($con);
					echo "10**".str_replace("'","",$hidden_po_break_down_id);
				}
			}
		}
		disconnect($con);
		die;
	}
 
	else if ($operation==2)  // Delete Here---------------------------------------------------------- 
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		$delivery_mst_id=str_replace("'","",$txt_system_id);
		$mrr_no=str_replace("'","",$txt_system_no);
		$mrr_no_challan=str_replace("'","",$txt_challan_no);
		
		$country_order_qty=return_field_value("sum(order_quantity)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0");
		
		$country_exfactory_qty=return_field_value("sum(ex_factory_qnty)","pro_ex_factory_mst","po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name and status_active=1 and is_deleted=0 and id<>$txt_mst_id");
		
		if($country_exfactory_qty>=$country_order_qty) $country_order_status=3;
		else if($country_exfactory_qty>0 && $country_exfactory_qty < $country_order_qty) $country_order_status=2; 
		else $country_order_status=1;
		
		$sts_country = execute_query("update wo_po_color_size_breakdown set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);
		
		$country_wise_status=return_field_value("count(id)","wo_po_color_size_breakdown","po_break_down_id=$hidden_po_break_down_id and shiping_status<>3 and status_active=1 and is_deleted=0");
		if($country_wise_status>0 && $country_exfactory_qty>0) $order_status=2; 
		else if($country_wise_status>0 && $country_exfactory_qty<=0) $order_status=1; 
		else $order_status=3;
		
 		$sts_ex = execute_query("update wo_po_break_down set shiping_status=$order_status where id=$hidden_po_break_down_id",1);
		$sts_ex_mst = execute_query("update pro_ex_factory_mst set shiping_status=$country_order_status where po_break_down_id=$hidden_po_break_down_id and country_id=$cbo_country_name",1);
		
		$rID = sql_delete("pro_ex_factory_mst","updated_by*update_date*status_active*is_deleted","".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1",'id',$txt_mst_id,1);
		$dtlsrID = sql_delete("pro_ex_factory_dtls","status_active*is_deleted","0*1",'mst_id',$txt_mst_id,1);
 		
 		if($db_type==0)
		{
			if($rID && $dtlsrID && $sts_country && $sts_ex && $sts_ex_mst)
			{
				mysql_query("COMMIT");  
				echo "2**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$hidden_po_break_down_id); 
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($rID && $dtlsrID && $sts_country && $sts_ex && $sts_ex_mst)
			{
				oci_commit($con); 
				echo "2**".str_replace("'","",$hidden_po_break_down_id)."**".str_replace("'","",$delivery_mst_id)."**".$mrr_no; 
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'","",$hidden_po_break_down_id); 
			}
		}
		disconnect($con);
		die;
	}
}


if($action=="ex_factory_print")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	$id_ref=str_replace("'","",$data[4]);
	echo load_html_head_contents("Garments Delivery Info","../", 1, 1, $unicode,'','');
	//print_r ($data);
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$supplier_library=return_library_array( "select id,supplier_name from  lib_supplier", "id","supplier_name"  );
	$buyer_library=return_library_array( "select id, short_name from   lib_buyer", "id", "short_name"  );
	$invoice_library=return_library_array( "select id, invoice_no from  com_export_invoice_ship_mst", "id", "invoice_no"  );
	$order_sql=sql_select("select a.id, a.po_number, b.buyer_name, b.gmts_item_id, b.style_ref_no from  wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.status_active=1 and b.status_active=1");
	foreach($order_sql as $row)
	{
		$order_job_arr[$row[csf("id")]]['po_number']=$row[csf("po_number")];
		$order_job_arr[$row[csf("id")]]['buyer_name']=$row[csf("buyer_name")];
		$order_job_arr[$row[csf("id")]]['gmts_item_id']=$row[csf("gmts_item_id")];
		$order_job_arr[$row[csf("id")]]['style_ref_no']=$row[csf("style_ref_no")];
	}
	
	//echo "select transport_supplier from pro_ex_factory_delivery_mst where id=$data[1]";die;
	$delivery_mst_sql=sql_select("select id, transport_supplier, driver_name, truck_no, dl_no, lock_no, destination_place,challan_no,sys_number_prefix_num from pro_ex_factory_delivery_mst where id=$data[1]");
	foreach($delivery_mst_sql as $row)
	{
		$supplier_name=$row[csf("transport_supplier")];
		$driver_name=$row[csf("driver_name")];
		$truck_no=$row[csf("truck_no")];
		$dl_no=$row[csf("dl_no")];
		$lock_no=$row[csf("lock_no")];
		$destination_place=$row[csf("destination_place")];
		$challan_no=$row[csf("challan_no")];
		$sys_number_prefix_num=$row[csf("sys_number_prefix_num")];
	}
	$image_location=return_field_value("image_location","common_photo_library","file_type=1 and form_name='company_details' and master_tble_id='$data[0]'","image_location");
	
?>
<div style="width:810px;">
    <table width="800" cellspacing="0" align="right" style="margin-bottom:20px;">
        <tr>
            <td rowspan="2" align="center"><img src="../<? echo $image_location; ?>" height="50" width="60"></td>
            <td colspan="5" align="center"  style="font-size:xx-large; "><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td colspan="5" align="center" style="font-size:14px;">  
				<?
					$nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
					foreach ($nameArray as $result)
					{ 
					?>
						<? if($result[csf('plot_no')]!="") echo $result[csf('plot_no')].", "; ?> 
						<? if($result[csf('level_no')]!="") echo $result[csf('level_no')].", ";?>
						<? if($result[csf('road_no')]!="") echo $result[csf('road_no')].", "; ?> 
						<? if($result[csf('block_no')]!="") echo $result[csf('block_no')].", ";?>
						<? if($result[csf('city')]!="") echo $result[csf('city')].", ";?>
						<? if($result[csf('zip_code')]!="") echo $result[csf('zip_code')].", "; ?> 
						<? if($result[csf('province')]!="") echo $result[csf('province')];?> 
						<? if($result[csf('country_id')]!=0) echo $country_arr[$result[csf('country_id')]].", "; ?><br> 
						<? if($result[csf('email')]!="") echo $result[csf('email')].", ";?> 
						<? if($result[csf('website')]!="") echo $result[csf('website')]; 
					}
                ?> 
            </td>  
        </tr>
        	<?
				$supplier_sql=sql_select("select id, supplier_name, contact_person, contact_no, designation, email, address_1, address_2, address_3, address_4 from  lib_supplier where id=$supplier_name");
				foreach($supplier_sql as $row)
				{
				
				$address_1=$row[csf("address_1")];
				$address_2=$row[csf("address_2")];
				$address_3=$row[csf("address_3")];
				$address_4=$row[csf("address_4")];
				$contact_no=$row[csf("contact_no")];
				}
				//echo $supplier_sql;die;
            
            ?>
        <tr>
            <td colspan="5" style="font-size:x-large; padding-left:252px;"><strong>Delivery Challan<?// echo $data[3]; ?></strong></td>
            <td style="font-size:16px;">Date : <? echo change_date_format($data[2]); ?></td>
        </tr>
        <tr >
        	<td width="100" valign="top" style="font-size:16px;"><strong>Name:</strong></td> 
            <td width="200" valign="top" style="font-size:16px;"><? echo $supplier_library[$supplier_name]; ?></td>
            <td width="100" valign="top" style="font-size:16px;"><strong>Challan No :</strong></td>
            <td width="120" valign="top" style="font-size:16px;"><? echo $challan_no; ?> </td>
            <td width="80" valign="top" style="font-size:16px;"><strong>DL/NO:</strong></td>
            <td valign="top" style="font-size:16px;"><? echo $dl_no; ?> </td>
        </tr>
			
        <tr>
            <td valign="top" style="font-size:16px;"><strong>Address:</strong></td>
            <td colspan="3" valign="top" style="font-size:16px;"><? echo $address_1."<br>"; if($contact_no!="") echo "Phone : ".$contact_no; ?> </td>
            <td style="font-size:16px;"><strong>Truck No:</strong></td>
            <td style="font-size:16px;"><? echo $truck_no; ?> </td>
        </tr>
        <tr >
            <td style="font-size:16px;"><strong>Destination :</strong></td>
            <td style="font-size:16px;"><? echo $destination_place; ?> </td>
            <td  valign="top" style="font-size:16px;"><strong >Driver Name :</strong></td>
            <td  valign="top" style="font-size:16px;"><? echo $driver_name; ?> </td>
            <td style="font-size:16px;"><strong >Lock No :</strong></td>
            <td style="font-size:16px;"><? echo $lock_no; ?> </td>
        </tr>
    </table><br>
        <?
		//listagg(CAST(b.po_breakdown_id as VARCHAR(4000)),',') within group (order by b.po_breakdown_id) as po_id
		if($db_type==2)
		{
			$sql="SELECT po_break_down_id, listagg(CAST(invoice_no as VARCHAR(4000)),',') within group (order by invoice_no) as invoice_no, sum(ex_factory_qnty) as ex_factory_qnty, sum(total_carton_qnty) as total_carton_qnty, sum(ex_factory_qnty) as total_qnty, listagg(CAST(remarks as VARCHAR(4000)),',') within group (order by remarks) as remarks from pro_ex_factory_mst where delivery_mst_id=$data[1]  and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		else if($db_type==0)
		{
			$sql="SELECT po_break_down_id, group_concat(invoice_no) as invoice_no, sum(ex_factory_qnty) as ex_factory_qnty, sum(total_carton_qnty) as total_carton_qnty , sum(ex_factory_qnty) as total_qnty,group_concat(remarks) as remarks from pro_ex_factory_mst where delivery_mst_id=$data[1] and status_active=1 and is_deleted=0 group by po_break_down_id";
		}
		//echo $sql;die;
		$result=sql_select($sql);
		$table_width=800;
		$col_span=5;
		?> 
         
	<div style="width:<? echo $table_width;?>px;">
    <table align="right" cellspacing="0" width="<? echo $table_width;?>"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="120">Style Ref.</th>
            <th width="120" >Order No</th>
            <th width="100" >Buyer</th>
            <th width="200" >Invoice No</th>
            <th width="50">NO Of Carton</th>
            <th>Quantity</th>
        </thead>
        <tbody>
		<?
        $i=1;
        $tot_qnty=$tot_carton_qnty=0;
        foreach($result as $row)
        {
            if ($i%2==0)  
                $bgcolor="#E9F3FF";
            else
                $bgcolor="#FFFFFF";
            $color_count=count($cid);
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td style="font-size:12px;"><? echo $i;  ?></td>
                <td style="font-size:12px;"><p><? echo $order_job_arr[$row[csf("po_break_down_id")]]['style_ref_no']; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p><? echo $order_job_arr[$row[csf("po_break_down_id")]]['po_number']; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p><? echo $buyer_library[$order_job_arr[$row[csf("po_break_down_id")]]['buyer_name']]; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p>
				<?
				 $invoice_id="";
				 $invoice_id_arr=array_unique(explode(",",$row[csf("invoice_no")]));
				 foreach($invoice_id_arr as $inv_id)
				 {
					 if($invoice_id=="") $invoice_id=$invoice_library[$inv_id]; else $invoice_id=$invoice_id.",".$invoice_library[$inv_id];
					 
				 }
				 echo $invoice_id;
				?>&nbsp;</p></td>
                <td align="right" style="font-size:12px;"><p><? echo number_format($row[csf("total_carton_qnty")],0,"",""); $tot_carton_qnty +=$row[csf("total_carton_qnty")]; ?></p></td>
                <td align="right" style="font-size:12px;"><p><? echo number_format($row[csf("total_qnty")],0); $tot_qnty +=$row[csf("total_qnty")]; ?></p></td>
            </tr>
            <?
            $i++;
        }
        ?>
        </tbody>
        
        <tr>
            <td colspan="<? echo $col_span; ?>" align="right" style="font-size:12px;"><strong>Grand Total :</strong></td>
            <td align="right" style="font-size:12px;"><? echo number_format($tot_carton_qnty,0,"",""); ?></td>
            <td align="right" style="font-size:12px;"><? echo number_format($tot_qnty,0,"",""); ?></td>
        </tr>
    </table>
	</div>
		 <?
            echo signature_table(63, $data[0], $table_width."px");
         ?>
	</div>
<?
exit();	
}

if($action=="ex_factory_print_new")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	$id_ref=str_replace("'","",$data[4]);
	echo load_html_head_contents("Garments Delivery Info","../", 1, 1, $unicode,'','');
	//print_r ($data);
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$supplier_library=return_library_array( "select id,supplier_name from  lib_supplier", "id","supplier_name"  );
	$buyer_library=return_library_array( "select id, short_name from   lib_buyer", "id", "short_name"  );
	$invoice_library=return_library_array( "select id, invoice_no from  com_export_invoice_ship_mst", "id", "invoice_no"  );
	$order_sql=sql_select("select a.id, a.po_number, b.buyer_name, b.gmts_item_id, b.style_ref_no from  wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.status_active=1 and b.status_active=1");
	foreach($order_sql as $row)
	{
		$order_job_arr[$row[csf("id")]]['po_number']=$row[csf("po_number")];
		$order_job_arr[$row[csf("id")]]['buyer_name']=$row[csf("buyer_name")];
		$order_job_arr[$row[csf("id")]]['gmts_item_id']=$row[csf("gmts_item_id")];
		$order_job_arr[$row[csf("id")]]['style_ref_no']=$row[csf("style_ref_no")];
	}
	
	//echo "select transport_supplier from pro_ex_factory_delivery_mst where id=$data[1]";die;
	$delivery_mst_sql=sql_select("select id, transport_supplier, driver_name, truck_no, dl_no, lock_no, destination_place,challan_no,sys_number_prefix_num,mobile_no,do_no,gp_no,forwarder from pro_ex_factory_delivery_mst where id=$data[1]");
	foreach($delivery_mst_sql as $row)
	{
		$supplier_name=$row[csf("transport_supplier")];
		$driver_name=$row[csf("driver_name")];
		$truck_no=$row[csf("truck_no")];
		$dl_no=$row[csf("dl_no")];
		$lock_no=$row[csf("lock_no")];
		$destination_place=$row[csf("destination_place")];
		$challan_no=$row[csf("challan_no")];
		$sys_number_prefix_num=$row[csf("sys_number_prefix_num")];
		$mobile_no=$row[csf("mobile_no")];
		$do_no=$row[csf("do_no")];
		$gp_no=$row[csf("gp_no")];
		$forwarder=$row[csf("forwarder")];
	}
	$image_location=return_field_value("image_location","common_photo_library","file_type=1 and form_name='company_details' and master_tble_id='$data[0]'","image_location");
	//echo "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]";
?>
<div style="width:800px;">
    <table width="800" cellspacing="0" align="right" style="margin-bottom:20px;">
        <tr>
            <td rowspan="2" align="center"><img src="../<? echo $image_location; ?>" height="50" width="60"></td>
            <td colspan="5" align="center"  style="font-size:xx-large; "><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td colspan="5" align="center" style="font-size:12px;">  
				<?
					
					$nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
					foreach ($nameArray as $result)
					{ 
					
						 if($result[csf('plot_no')]!="") echo $result[csf('plot_no')].", "; 
						 if($result[csf('level_no')]!="") echo $result[csf('level_no')].", ";
						 if($result[csf('road_no')]!="") echo $result[csf('road_no')].", ";  
						 if($result[csf('block_no')]!="") echo $result[csf('block_no')].", ";
						 if($result[csf('city')]!="") echo $result[csf('city')]."<br>";
						 if($result[csf('zip_code')]!="") echo $result[csf('zip_code')].", ";  
						 if($result[csf('province')]!="") echo $result[csf('province')].", "; 
						 if($result[csf('country_id')]!=0 && $result[csf('country_id')]!=""){ if($country_library[$result[csf('country_id')]]!="") echo $country_library[$result[csf('country_id')]].", ";}  
						 if($result[csf('email')]!="") echo $result[csf('email')].", "; 
						 if($result[csf('website')]!="") echo $result[csf('website')]; 
					}
                ?> <br>
                <span style="font-size:16px;">100% Export Oriented</span><br>
                <span style="font-size:22px;">Delivery Challan</span>
            </td>  
        </tr>
        	<?
			  	//echo "select id, supplier_name, contact_person, contact_no, designation, email, address_1, address_2, address_3, address_4 from  lib_supplier where id=$forwarder";
				$supplier_sql=sql_select("select id, supplier_name, contact_person, contact_no, designation, email, address_1, address_2, address_3, address_4 from  lib_supplier where id=$forwarder");
				foreach($supplier_sql as $row)
				{
				
				$address_1=$row[csf("address_1")];
				$address_2=$row[csf("address_2")];
				$address_3=$row[csf("address_3")];
				$address_4=$row[csf("address_4")];
				$contact_no=$row[csf("contact_no")];
				}
				//echo $supplier_sql;die;
            
            ?>
         <tr>
         	<td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            
         </tr>
         <tr >
        	<td width="100" valign="top" style="font-size:16px;"><strong>Challan No :</strong></td> 
            <td width="200" valign="top" style="font-size:16px;"><? echo $challan_no; ?></td>
            <td width="100" valign="top" style="font-size:16px;"><strong>Driver Name :</strong></td>
            <td width="120" valign="top" style="font-size:16px;"><? echo $driver_name; ?> </td>
            <td width="80" valign="top" style="font-size:16px;"><strong>Date:</strong></td>
            <td valign="top" style="font-size:16px;"><? echo change_date_format($data[2]); ?> </td>
        </tr>
        <tr >
        	<td valign="top" style="font-size:16px;"><strong>C&F Name:</strong></td> 
            <td valign="top" style="font-size:16px;"><? echo $supplier_library[$forwarder]; ?></td>
            <td valign="top" style="font-size:16px;"><strong>Mobile Num :</strong></td>
            <td valign="top" style="font-size:16px;"><? echo $mobile_no; ?> </td>
            <td valign="top" style="font-size:16px;"><strong>DO NO:</strong></td>
            <td valign="top" style="font-size:16px;"><? echo $do_no; ?> </td>
        </tr>
		<tr>
            <td valign="top" style="font-size:16px;"><strong>Address:</strong></td>
            <td valign="top" style="font-size:16px;"><? echo $address_1."<br>"; if($contact_no!="") echo "Phone : ".$contact_no; ?> </td>
            <td style="font-size:16px;"><strong>DL No:</strong></td>
            <td style="font-size:16px;"><? echo $dl_no; ?> </td>
            <td style="font-size:16px;"><strong>GP No:</strong></td>
            <td style="font-size:16px;"><? echo $gp_no; ?> </td>
        </tr>	
        <tr>
            <td valign="top" style="font-size:16px;"><strong>Trns. Comp:</strong></td>
            <td valign="top" style="font-size:16px;"><? echo $supplier_library[$supplier_name]; ?> </td>
            <td style="font-size:16px;"><strong>Truck No:</strong></td>
            <td style="font-size:16px;"><? echo $truck_no; ?> </td>
             <td style="font-size:16px;"><strong>Lock No:</strong></td>
            <td style="font-size:16px;"><? echo $lock_no; ?> </td>
        </tr>
        
    </table><br>
        <?
		//listagg(CAST(b.po_breakdown_id as VARCHAR(4000)),',') within group (order by b.po_breakdown_id) as po_id
		if($db_type==2)
		{
			$sql="SELECT po_break_down_id, country_id, listagg(CAST(invoice_no as VARCHAR(4000)),',') within group (order by invoice_no) as invoice_no, sum(total_carton_qnty) as total_carton_qnty, sum(ex_factory_qnty) as total_qnty, listagg(CAST(remarks as VARCHAR(4000)),',') within group (order by remarks) as remarks from pro_ex_factory_mst where delivery_mst_id=$data[1]  and status_active=1 and is_deleted=0 group by po_break_down_id, country_id";
		}
		else if($db_type==0)
		{
			$sql="SELECT po_break_down_id, country_id, group_concat(invoice_no) as invoice_no, sum(total_carton_qnty) as total_carton_qnty , sum(ex_factory_qnty) as total_qnty,group_concat(remarks) as remarks from pro_ex_factory_mst where delivery_mst_id=$data[1] and status_active=1 and is_deleted=0 group by po_break_down_id, country_id";
		}
		//echo $sql;die;
		$result=sql_select($sql);
		$table_width=800;
		$col_span=7;
		?> 
         
	<div style="width:<? echo $table_width;?>px;">
    <table align="right" cellspacing="0" width="<? echo $table_width;?>"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="20">SL</th>
            <th width="60" >Buyer</th>
            <th width="100" >Style Ref.</th>
            <th width="100" >Order No</th>
            <th width="60" >Country</th>
            <th width="130" >Item Name</th>
            <th width="150" >Invoice No</th>
            <th width="50">Delivery Qnty</th>
            <th width="50">NO Of Carton</th>
            <th >Remarks</th>
        </thead>
        <tbody>
		<?
        $i=1;
        $tot_qnty=$tot_carton_qnty=0;
        foreach($result as $row)
        {
            if ($i%2==0)  
                $bgcolor="#E9F3FF";
            else
                $bgcolor="#FFFFFF";
            $color_count=count($cid);
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td style="font-size:12px;"><? echo $i;  ?></td>
                <td style="font-size:12px;"><p><? echo $buyer_library[$order_job_arr[$row[csf("po_break_down_id")]]['buyer_name']]; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p><? echo $order_job_arr[$row[csf("po_break_down_id")]]['style_ref_no']; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p><? echo $order_job_arr[$row[csf("po_break_down_id")]]['po_number']; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p><? echo $country_library[$row[csf("country_id")]]; ?>&nbsp;</p></td>
                <td style="font-size:12px;"><p>
                <?
                 $garments_item_arr=explode(",",$order_job_arr[$row[csf("po_break_down_id")]]['gmts_item_id']);
                 $garments_item_all="";
                 foreach($garments_item_arr as $item_id)
                 {
                     $garments_item_all .=$garments_item[$item_id].",";
                 }
                 $garments_item_all=substr($garments_item_all,0,-1);
                 echo $garments_item_all;
                ?>
                 &nbsp;</p></td>
                <td style="font-size:12px;"><p>
				<?
				 $invoice_id="";
				 $invoice_id_arr=array_unique(explode(",",$row[csf("invoice_no")]));
				 foreach($invoice_id_arr as $inv_id)
				 {
					 if($invoice_id=="") $invoice_id=$invoice_library[$inv_id]; else $invoice_id=$invoice_id.",".$invoice_library[$inv_id];
					 
				 }
				 echo $invoice_id;
				?>&nbsp;</p></td>
                <td align="right" style="font-size:12px;"><p><? echo number_format($row[csf("total_qnty")],0); $tot_qnty +=$row[csf("total_qnty")]; ?></p></td>
                <td align="right" style="font-size:12px;"><p><? echo number_format($row[csf("total_carton_qnty")],0,"",""); $tot_carton_qnty +=$row[csf("total_carton_qnty")]; ?></p></td>
                <td style="font-size:12px;"><p><? echo implode(",",array_unique(explode(",",$row[csf("remarks")]))); ?>&nbsp;</p></td>
            </tr>
            <?
            $i++;
        }
        ?>
        </tbody>
        
        <tr>
            <td colspan="<? echo $col_span; ?>" align="right" style="font-size:14px;"><strong>Grand Total :</strong></td>
            <td align="right" style="font-size:12px;"><? echo number_format($tot_qnty,0,"",""); ?></td>
            <td align="right" style="font-size:12px;"><? echo number_format($tot_carton_qnty,0,"",""); ?></td>
            <td align="right" style="font-size:12px;">&nbsp;</td>
        </tr>
    </table>
	</div>
		 <?
            echo signature_table(63, $data[0], $table_width."px");
         ?>
	</div>
<?
exit();	
}


?>