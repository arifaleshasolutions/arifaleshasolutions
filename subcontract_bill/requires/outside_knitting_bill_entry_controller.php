<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
//print_r ($data[0]);
//echo session_id();
$action=$_REQUEST['action'];

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 145, "select id, location_name from lib_location where company_id='$data' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "--Select Location--", $selected, "","","","","","",3 );
	exit();	 
}

if ($action=="load_drop_down_supplier_name")
{
	echo create_drop_down( "cbo_supplier_company", 145, "select sup.id, sup.supplier_name from lib_supplier sup,lib_supplier_tag_company b where sup.status_active=1 and sup.is_deleted=0 and b.supplier_id=sup.id and b.tag_company='$data[0]' $supplier_cond and sup.id in (select  supplier_id from  lib_supplier_party_type where party_type=20) order by supplier_name", "id,supplier_name", 1, "-- Select supplier --", $selected, "show_list_view(document.getElementById('cbo_company_id').value+'***'+document.getElementById('cbo_location_name').value+'***'+document.getElementById('cbo_bill_for').value+'***'+this.value,'knitting_entry_list_view','knitting_info_list','requires/outside_knitting_bill_entry_controller','setFilterGrid(\'tbl_list_search\',-1)');","","","","","",5 );
	exit();
}

if ($action=="load_drop_down_supplier")
{
	echo create_drop_down( "cbo_supplier_company", 130, "select sup.id, sup.supplier_name from lib_supplier sup,lib_supplier_tag_company b where sup.status_active=1 and sup.is_deleted=0 and b.supplier_id=sup.id and b.tag_company='$data[0]' $supplier_cond and sup.id in (select  supplier_id from  lib_supplier_party_type where party_type=20) order by supplier_name", "id,supplier_name", 1, "-- Select supplier --", $selected, "","","","","","",5 );
	exit();
}

if ($action=="bill_no_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode,'','');
	$ex_data=explode('_',$data);
	?>
	<script>
		function js_set_value(id)
		{ 
			document.getElementById('outkintt_receive_id').value=id;
			parent.emailwindow.hide();
		}
	</script>
    </head>
    <body>
    <div align="center" style="width:100%;" >
      <form name="knittingbill_1"  id="knittingbill_1" autocomplete="off">
         <table width="750" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
            <thead>                	 
                <th width="150">Company Name</th>
                <th width="150">Supplier Name</th>
                <th width="80">Bill ID</th>
                <th width="80">Party Bill No</th>
                <th width="170">Date Range</th>
                <th width=""><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:70px;" /></th>           
            </thead>
            <tbody>
                <tr>
                    <td> 
                        <input type="hidden" id="outkintt_receive_id">  
                        <?   
                            echo create_drop_down( "cbo_company_id", 140, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name",1, "-- Select Company --", $ex_data[0],"load_drop_down( 'outside_knitting_bill_entry_controller', this.value, 'load_drop_down_supplier', 'supplier_td' );",0);
                        ?>
                    </td>
                    <td width="140" id="supplier_td">
                        <?
							echo create_drop_down( "cbo_supplier_company", 130, "select sup.id, sup.supplier_name from lib_supplier sup,lib_supplier_tag_company b where sup.status_active=1 and sup.is_deleted=0 and b.supplier_id=sup.id and b.tag_company='$data[0]' $supplier_cond and sup.id in (select  supplier_id from  lib_supplier_party_type where party_type=20) order by supplier_name", "id,supplier_name", 1, "-- Select supplier --", $ex_data[1], "","","","","","",5 );
                        ?> 
                    </td>
                    <td>
                        <input type="text" name="txt_search_common" id="txt_search_common" class="text_boxes_numeric" style="width:75px" />
                    </td>
                    <td>
                        <input type="text" name="txt_party_bill" id="txt_party_bill" class="text_boxes" style="width:75px" />
                    </td>
                    <td align="center">
                        <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:60px">
                        <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:60px">
                    </td> 
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_id').value+'_'+document.getElementById('cbo_supplier_company').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_search_common').value+'_'+document.getElementById('txt_party_bill').value, 'knitting_bill_list_view', 'search_div', 'outside_knitting_bill_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:70px;" />
                    </td>
                </tr>
                <tr>
                    <td colspan="6" align="center" height="40" valign="middle">
                        <? echo load_month_buttons(1);  ?>
                    </td>
                </tr>
                <tr>
                    <td align="center" valign="top" colspan="6"><div id="search_div"></div></td>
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

if ($action=="knitting_bill_list_view")
{
	$data=explode('_',$data);
	if ($data[0]!=0) $company_name=" and company_id='$data[0]'"; else { echo "Please Select Company First."; die; }
	if ($data[1]!=0) $party_name=" and supplier_id='$data[1]'"; else $party_name="";
	//if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2], "mm-dd-yyyy", "/",1)."' and '".change_date_format($data[3], "mm-dd-yyyy", "/",1)."'"; else $return_date="";
	
	if($db_type==0)
	{ 
		if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2],'yyyy-mm-dd')."' and '".change_date_format($data[3],'yyyy-mm-dd')."'"; else $return_date ="";
	}
	else
	{
		if ($data[2]!="" &&  $data[3]!="") $return_date = "and bill_date between '".change_date_format($data[2], "", "",1)."' and '".change_date_format($data[3], "", "",1)."'"; else $return_date ="";
	}
	if ($data[4]!='') $bill_id_cond=" and prefix_no_num='$data[4]'"; else $bill_id_cond="";
	if ($data[5]!='') $party_bill_cond=" and party_bill_no='$data[5]'"; else $party_bill_cond="";
	
	$company_id=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$location=return_library_array( "select id,location_name from lib_location",'id','location_name');
	$supplier_library_arr=return_library_array( "select id,supplier_name from lib_supplier", "id","supplier_name");
	
	$arr=array (2=>$location,4=>$supplier_library_arr,6=>$bill_for);
	if($db_type==0)
	{
		$year_cond= "year(insert_date)as year";
	}
	else if($db_type==2)
	{
		$year_cond= "TO_CHAR(insert_date,'YYYY') as year";
	}
	
	$sql= "select id, bill_no, prefix_no_num, $year_cond, location_id, bill_date, supplier_id, bill_for, party_bill_no from subcon_outbound_bill_mst where process_id=2 and status_active=1 $company_name $party_name $return_date $bill_id_cond $party_bill_cond order by id Desc";
	
	echo  create_list_view("list_view", "Bill No,Year,Location,Bill Date,Supplier,Party Bill No,Bill For", "70,70,100,100,120,100,100","730","250",0, $sql , "js_set_value", "id", "", 1, "0,0,location_id,0,supplier_id,0,bill_for", $arr , "prefix_no_num,year,location_id,bill_date,supplier_id,party_bill_no,bill_for", "outside_knitting_bill_entry_controller","",'0,0,0,3,0,0,0') ;
	exit();
}

if ($action=="load_php_data_to_form_issue")
{
	$nameArray= sql_select("select id, bill_no, company_id, location_id, bill_date, supplier_id, bill_for, party_bill_no from subcon_outbound_bill_mst where id='$data'");
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_bill_no').value 					= '".$row[csf("bill_no")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "load_drop_down( 'requires/outside_knitting_bill_entry_controller', document.getElementById('cbo_company_id').value, 'load_drop_down_location', 'location_td' );\n";
		echo "document.getElementById('cbo_location_name').value			= '".$row[csf("location_id")]."';\n"; 
		echo "document.getElementById('txt_bill_date').value 				= '".change_date_format($row[csf("bill_date")])."';\n";   
		echo "load_drop_down('requires/outside_knitting_bill_entry_controller', document.getElementById('cbo_company_id').value, 'load_drop_down_supplier_name', 'supplier_td' );\n";
		echo "document.getElementById('cbo_supplier_company').value			= '".$row[csf("supplier_id")]."';\n"; 
		echo "document.getElementById('cbo_bill_for').value					= '".$row[csf("bill_for")]."';\n"; 
		echo "document.getElementById('txt_party_bill_no').value			= '".$row[csf("party_bill_no")]."';\n"; 
	    echo "document.getElementById('update_id').value            		= '".$row[csf("id")]."';\n";
	}
	exit();
}

if ($action=="wo_num_popup")
{
	echo load_html_head_contents("Popup Info", "../../", 1, 1,'',1,'');
	$data=explode('_',$data);
	?>	
    <script>
		  function js_set_value(id)
		  { 
			  document.getElementById('hidd_item_id').value=id;
			  parent.emailwindow.hide();
		  }
	</script>
    </head>
    <body>
    <form name="searchpofrm"  id="searchpofrm">
        <input type="hidden" id="hidd_item_id" />
        <div style="width:100%;">
        <table cellspacing="0" border="1" cellpadding="0" rules="all" width="100%" class="rpt_table">
            <thead>
                <th width="50">SL</th>
                <th width="150" align="center">Wo No</th>
                <th width="150" align="center">Supplier id </th>
                <th width="100" align="center">Color</th>
                <th width="100" align="center">Construction</th>
                <th width="100" align="center">Copmposition</th>
                <th width="50" align="center">GSM</th>
                <th width="50" align="center">Dia</th>
                <th width="50" align="center">Rate</th>                    
                <th width="" align="center">Uom</th>
            </thead>
        </table>
        </div>
        <div style="width:100%;max-height:180px; overflow-y:scroll" id="sewing_production_list_view" align="left">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
            <?php  
            $supplier_library_arr=return_library_array( "select id,supplier_name from lib_supplier", "id","supplier_name"  );
            $color_library_arr=return_library_array( "select id,color_name from lib_color", "id","color_name"  );
            $i=1;
			//echo "select a.id,a.booking_no,a.supplier_id,b.color_size_table_id,b.rate,b.construction,b.copmposition,b.gsm_weight,b.dia_width,b.uom,b.process from wo_booking_mst a,wo_booking_dtls b where a.booking_no=b.booking_no and a.company_id=$data[0] and a.supplier_id=$data[1] and b.process in (31,32,33,34,35,36,37,60,61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80,81,82,83,84,85,86,87,88)";
            $sql_result=sql_select("select a.id,a.booking_no,a.supplier_id,b.color_size_table_id,b.rate,b.construction,b.copmposition,b.gsm_weight,b.dia_width,b.uom,b.process from wo_booking_mst a,wo_booking_dtls b where a.booking_no=b.booking_no and a.company_id=$data[0] and a.supplier_id=$data[1] and b.process in (31,32,33,34,35,36,37,60,61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80,81,82,83,84,85,86,87,88)");
			
            foreach($sql_result as $row)
            {
                if ($i%2==0)  
					$bgcolor="#E9F3FF";
                else
					$bgcolor="#FFFFFF";
                ?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none;cursor:pointer" onClick="js_set_value('<? echo $row[csf('id')]."_".$row[csf('booking_no')]."_".$row[csf('rate')]; ?>');" > 
                    <td width="50" align="center"><? echo $i; ?></td>
                    <td width="150" align="center"><p><? echo $row[csf('booking_no')]; ?></p></td>
                    <td width="150" align="center"><? echo $supplier_library_arr[$row[csf('supplier_id')]]; ?></td>
                    <td width="100" align="center"><? echo $row[csf('color_size_table_id')]; ?></td>
                    <td width="100" align="center"><? echo $row[csf('construction')]; ?></td>
                    <td width="100" align="center"><? echo $row[csf('copmposition')]; ?></td>
                    <td width="50" align="center"><? echo $row[csf('gsm_weight')]; ?></td>
                    <td width="50" align="center"><? echo $row[csf('dia_width')]; ?></td>
                    <td width="50" align="center"><? echo $row[csf('rate')]; ?></td>
                    <td width="" align="center"><? echo $unit_of_measurement[$row[csf('uom')]]; ?></td>
                </tr>
            <?
                $i++;
            }
            ?>
        </table>
        </div>
    </form>
    </body>           
    <script src="../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
	<?	
	exit();
}

if ($action=="knitting_entry_list_view")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode,1,'');
	$from=1;
	$data=explode('***',$data);
	$update_id=$data[4];
	$ex_bill_for=$data[2];
	//print_r ($ex_bill_for);
	if($ex_bill_for==3) $tbl_wight="720"; else $tbl_wight="1000";
	?>
    </head>
    <body>
    <div align="center" style="width:100%;" >	
        <div style="width:100%;">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="<? echo $tbl_wight; ?>px" class="rpt_table">
                <thead>
					<?
                    if($ex_bill_for==3)
					{
					?>
						<th width="30">SL</th>
						<th width="60">Sys. Challan</th>
						<th width="70">Rec. Challan</th>
						<th width="70">Receive Date</th>
                        <th width="90">Body Part</th>
						<th width="160">Fabric Description</th>
                        <th width="60">Color Type</th>
						<th width="80">Receive Qty</th>
                        <th width="">Roll Qty</th>
                        <?
					}
					else
					{
						?>
						<th width="30">SL</th>
						<th width="70">Sys. Challan</th>
						<th width="70">Rec. Challan</th>
						<th width="70">Recive Date</th>
						<th width="60">No Of Roll</th>                   
						<th width="180">Fabric Description</th>
						<th width="80">Body Part</th>
						<th width="60">Receive Qty</th>
						<th width="100">Order No</th>
						<th width="100">Style Ref. No</th>
						<th width="60">Job No</th>
						<th width="">Buyer</th>
                    <? } ?>
                </thead>
             </table>
        </div>
        <div style="width:<? echo $tbl_wight; ?>px;max-height:180px; overflow-y:scroll" id="kintt_list_view">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="<? echo $tbl_wight-20; ?>px" class="rpt_table" id="tbl_list_search">
        <?  
			$buyer_arr=return_library_array( "select id,short_name from lib_buyer",'id','short_name');
            $item_id_arr=return_library_array( "select id,product_name_details from  product_details_master",'id','product_name_details');
			$roll_no_arr=return_library_array( "select id, no_of_roll from pro_grey_prod_entry_dtls",'id','no_of_roll');
			$po_array=array();
			$sql_po="Select a.job_no, a.job_no_prefix_num, a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0";
			$sql_po_result=sql_select($sql_po);
			foreach($sql_po_result as $row)
			{
				$po_array[$row[csf('id')]]['job_no']=$row[csf('job_no_prefix_num')];
				$po_array[$row[csf('id')]]['style_ref_no']=$row[csf('style_ref_no')];
				$po_array[$row[csf('id')]]['po_number']=$row[csf('po_number')];
			}
			
			$bill_qty_array=array();
			$sql_bill="SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id, body_part_id, febric_description_id, receive_qty, uom, 0 as dtls_id, rate, amount, remarks FROM subcon_outbound_bill_dtls WHERE status_active=1 and is_deleted=0 and process_id=2";
		
			$sql_bill_result =sql_select($sql_bill);
			foreach($sql_bill_result as $row)
			{
				$bill_qty_array[$row[csf('challan_no')]][$row[csf('order_id')]][$row[csf('item_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['qty']=$row[csf('receive_qty')];
				//$bill_qty_array[$row[csf('challan_no')]][$row[csf('order_id')]][$row[csf('item_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['roll']=$row[csf('roll_qty')];
			}
			//print_r($bill_qty_array);	
            $i=1;
			if($db_type==0)
			{
				$group_cond= " group by c.id, a.challan_no, c.po_breakdown_id";
			}
			else if($db_type==2)
			{
				$group_cond= " group by c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.recv_number_prefix_num, a.buyer_id, b.prod_id, b.uom, c.po_breakdown_id, c.dtls_id";
			}
			
			$data_check_all=explode(",",$data[5]); 
			$all_challan_no=''; $all_po_id=''; $all_item_id=''; $all_body_part=''; $all_fab_des_id='';
			foreach($data_check_all as $val)
			{
				$selected_id_arr[]=$val;
				$ex_data=explode("_",$val);
				if($all_challan_no=="") $all_challan_no=$ex_data[0]; else $all_challan_no.=','.$ex_data[0];
				if($all_po_id=="") $all_po_id=$ex_data[1]; else $all_po_id.=','.$ex_data[1];
				if($all_item_id=="") $all_item_id=$ex_data[2]; else $all_item_id.=','.$ex_data[2];
				if($all_body_part=="") $all_body_part=$ex_data[3]; else $all_body_part.=','.$ex_data[3];
				if($all_fab_des_id=="") $all_fab_des_id=$ex_data[4]; else $all_fab_des_id.=','.$ex_data[4];
			}
					
			if($all_challan_no!="") $challan_data_cond=" and a.recv_number_prefix_num in ($all_challan_no)"; else $challan_data_cond="";
			if($all_po_id!="") $po_id_data_cond="  and c.po_breakdown_id in ($all_po_id)"; else $po_id_data_cond="";
			if($all_item_id!="") $item_id_data_cond="  and c.prod_id in ($all_item_id)"; else $item_id_data_cond="";
			if($all_body_part!="") $body_part_data_cond=" and b.body_part_id in ($all_body_part)"; else $body_part_data_cond="";
			if($all_fab_des_id!="") $febric_id_data_cond="  and b.febric_description_id in ($all_fab_des_id)"; else $febric_id_data_cond="";
			if($all_item_id!="") $without_item_id_data_cond="  and b.prod_id in ($all_item_id)"; else $without_item_id_data_cond="";
			
			if($ex_bill_for==1) $bill_for_id="Fb"; else if($ex_bill_for==2) $bill_for_id="SM";
			if($ex_bill_for!=3)
			{
				/*if ($db_type==0)
				{
					if($data[4]=="")
					{
						$sql="SELECT c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.buyer_id, b.prod_id, b.uom, sum(c.quantity) as order_qnty, c.po_breakdown_id, c.dtls_id, 0 as biid FROM inv_receive_master a,  pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 and a.company_id =$data[0] AND a.location_id=$data[1] AND a.knitting_company=$data[3] and c.trans_id!=0 and a.id not in (select id from inv_receive_master where knitting_source=3 and company_id =$data[0] AND entry_form=22 AND knitting_company=$data[1] and receive_basis in (1,6,9)) and a.item_category=13 and a.status_active=1 AND a.id NOT IN (SELECT receive_id FROM subcon_outbound_bill_dtls) $group_cond ";
					}
					else
					{
						$sql="SELECT c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.buyer_id, b.prod_id, b.uom, sum(b.no_of_roll) as no_of_roll, sum(c.quantity) as order_qnty, c.po_breakdown_id FROM inv_receive_master a,  pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 and a.company_id =$data[0] AND a.location_id=$data[1] AND a.knitting_company=$data[3] AND a.knitting_company=$data[1] and c.trans_id!=0 and a.id not in (select id from inv_receive_master where knitting_source=3 and company_id =$data[0] AND entry_form=22 AND knitting_company=$data[1] and receive_basis in (1,6,9)) and a.item_category=13 and a.status_active=1 group by c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.buyer_id, b.prod_id, b.uom, c.po_breakdown_id";
						if($data[3]!="")
						{
							$sql_data="SELECT c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.buyer_id, b.prod_id, b.uom, sum(b.no_of_roll) as no_of_roll, sum(c.quantity) as order_qnty, c.po_breakdown_id FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 and a.company_id =$data[0] AND a.location_id=$data[1] AND a.knitting_company=$data[3] and c.trans_id!=0 and c.id in ($data[3]) group by c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.buyer_id, b.prod_id, b.uom, c.po_breakdown_id order by c.id";
							$sql_data_result =sql_select($sql_data); //$save_data_arr=array();
							foreach($sql_data_result as $row)
							{
								$save_data_arr.=$row[csf('id')].'_'.$row[csf('challan_no')].'_'.$row[csf('receive_date')].'_'.$row[csf('recv_number')].'_'.$row[csf('no_of_roll')].'_'.$row[csf('prod_id')].'_'.$row[csf('uom')].'_'.$row[csf('order_qnty')].'_'.$row[csf('po_breakdown_id')].'_'.$row[csf('buyer_id')].'==';
							}
							//var_dump($save_data_arr);
						}
					}
				}
				else if($db_type==2)
				{*/
					if(!$update_id)
					{
						$plan_booking_arr=array();
						$knit_booking="select b.id, a.booking_no from ppl_planning_info_entry_mst a, ppl_planning_info_entry_dtls b where a.id=b.mst_id and a.status_active=1 and b.is_deleted=0";
						$knit_booking_result =sql_select($knit_booking);
						foreach($knit_booking_result as $row)
						{
							$plan_booking_arr[$row[csf('id')]]=$row[csf('booking_no')];
						}
						/*$sql="select  a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  d.receive_basis, d.booking_no, d.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c, inv_receive_master d
							 where a.id=b.mst_id and b.id=c.dtls_id and d.id=a.booking_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form in (2,22) and c.entry_form in (2,22) and a.receive_basis=9 and a.item_category=13 and d.entry_form=2 and d.receive_basis in (1,2)
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, d.receive_basis, d.booking_no, d.booking_id order by a.recv_number_prefix_num Desc";*/
							 $sql="(select  a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  d.receive_basis, d.booking_no, d.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c, inv_receive_master d
							 where a.id=b.mst_id and b.id=c.dtls_id and d.id=a.booking_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=22 and c.entry_form=22 and a.receive_basis=9 and a.item_category=13 and d.entry_form=2 and d.receive_basis in (1,2)
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, d.receive_basis, d.booking_no, d.booking_id)
							 union all
							 (select  a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  a.receive_basis, a.booking_no, a.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c
							 where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=2 and c.entry_form=2 and a.item_category=13 and a.receive_basis in (1,2) and c.trans_id!=0
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, a.receive_basis, a.booking_no, a.booking_id) order by recv_number_prefix_num Desc";
						
						//$sql="SELECT c.id, a.currency_id, a.challan_no, a.receive_date, a.recv_number, a.recv_number_prefix_num, a.buyer_id, b.prod_id, b.uom, sum(b.no_of_roll) as no_of_roll, sum(c.quantity) as order_qnty, c.po_breakdown_id, c.dtls_id, 0 as biid FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 and a.company_id =$data[0] AND a.location_id=$data[1] AND a.knitting_company=$data[3] and c.trans_id!=0 and a.item_category=13 and a.status_active=1 AND a.id NOT IN (SELECT receive_id FROM subcon_outbound_bill_dtls) $group_cond order by a.recv_number_prefix_num Desc";
					}
					else
					{
						$sql_data="(select a.recv_number_prefix_num, c.po_breakdown_id, c.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date, sum(b.no_of_roll) as roll_qty, sum(c.quantity) as quantity, d.receive_basis, d.booking_no, d.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c, inv_receive_master d where a.id=b.mst_id and a.booking_id=d.id and a.booking_without_order=0 and b.id=c.dtls_id and d.id=a.booking_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=22 and c.entry_form=22 and a.receive_basis=9 and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
								 $challan_data_cond $po_id_data_cond $item_id_data_cond $body_part_data_cond $febric_id_data_cond $bill_for_id_cond group by a.id, a.recv_number_prefix_num, c.po_breakdown_id, c.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date, d.receive_basis, d.booking_no, d.booking_id)
								 union all
								 (
								 select a.recv_number_prefix_num, c.po_breakdown_id, c.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date, sum(b.no_of_roll) as roll_qty, sum(c.quantity) as quantity, a.receive_basis, a.booking_no, a.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and a.booking_without_order=0 and b.id=c.dtls_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=2 and c.entry_form=2 and a.receive_basis in (1,2) and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
								 $challan_data_cond $po_id_data_cond $item_id_data_cond $body_part_data_cond $febric_id_data_cond $bill_for_id_cond group by a.id, a.recv_number_prefix_num, c.po_breakdown_id, c.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date, a.receive_basis, a.booking_no, a.booking_id
					)order by recv_number_prefix_num";
						$sql_data_result =sql_select($sql_data); $save_data_arr=array();
						foreach($sql_data_result as $row)
						{
							$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['challan_no']=$row[csf('challan_no')];
							$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['receive_date']=$row[csf('receive_date')];
							$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['receive_date']=$row[csf('receive_date')];
							$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['roll_qty']=$row[csf('roll_qty')];
							$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['quantity']=$row[csf('quantity')];
							$data_all.=$row[csf('recv_number_prefix_num')].'_'.$row[csf('po_breakdown_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')].'==';
						}
						//echo $data_all;
						/*$sql="select  a.recv_number_prefix_num, a.challan_no, 
							 a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  d.receive_basis, d.booking_no, d.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c, inv_receive_master d
							 where a.id=b.mst_id and a.booking_without_order=0 and b.id=c.dtls_id and d.id=a.booking_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=22 and c.entry_form=22 and a.receive_basis=9 and a.item_category=13 and d.entry_form=2 and d.receive_basis in (1,2)
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, d.receive_basis, d.booking_no, d.booking_id order by a.recv_number_prefix_num Desc";*/
							$sql="(select  a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  d.receive_basis, d.booking_no, d.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c, inv_receive_master d
							 where a.id=b.mst_id and b.id=c.dtls_id and d.id=a.booking_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=22 and c.entry_form=22 and a.receive_basis=9 and a.item_category=13 and d.entry_form=2 and d.receive_basis in (1,2)
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, d.receive_basis, d.booking_no, d.booking_id)
							 union all
							 (select  a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, c.po_breakdown_id, sum(c.quantity) as quantity,  a.receive_basis, a.booking_no, a.booking_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c
							 where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and c.trans_type=1 and a.entry_form=2 and c.entry_form=2 and a.item_category=13 and a.receive_basis in (1,2) and c.trans_id!=0
							 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0
							 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id, a.receive_basis, a.booking_no, a.booking_id) order by recv_number_prefix_num Desc"; 
					}				
				//}
				//echo  $sql;
				$data_all_ex=explode('==',$data_all);
				if(count($data_all_ex)>0)
				{
					foreach($data_all_ex as $val)
					{
						$ex_val=explode('_',$val);
						$rec_challan_no=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['challan_no'];
						$receive_date=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['receive_date'];
						$roll_qty=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['roll_qty'];
						$quantity=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['quantity'];
						//echo $val;
						if($ex_val[0]!=0)
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							?>
							<tr id="tr_<? echo $val; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $val; ?>');" >
								<td width="30"><? echo $i; ?></td>
								<td width="70"><p><? echo $ex_val[0]; ?></p></td>
								<td width="70"><? echo $rec_challan_no; ?></td>
								<td width="70"><? echo change_date_format($receive_date); ?></td>
								<td width="60"><? echo $roll_qty; ?></td>
								<td width="180"><? echo $item_id_arr[$ex_val[2]]; ?></td>
								<td width="80"><? echo $body_part[$ex_val[3]]; ?></td>
								<td width="60" align="right"><? echo number_format($quantity,2,'.',''); ?></td>
								<td width="100"><? echo $po_array[$ex_val[1]]['po_number']; ?></td>
								<td width="100"><? echo $po_array[$ex_val[1]]['style_ref_no']; ?></td>
								<td width="60"><? echo $po_array[$ex_val[1]]['job_no']; ?></td>
								<td align="center"><? echo $buyer_arr[$ex_val[1]]; ?>
							   <input type="hidden" id="currid<? echo $val; ?>" value="<? echo '1'; ?>" style="width:50"></td>
							</tr>
							<?php
							$i++;
						}
					}
				}
				$sql_result=sql_select($sql);
				foreach($sql_result as $row)
				{
					if ($row[csf('receive_basis')]==2)
						$booking_no=$plan_booking_arr[$row[csf('booking_no')]];
					else 
						$booking_no=$row[csf('booking_no')];
					
					$ex_booking=explode('-',$booking_no);
					//echo $row[csf('booking_no')];
					//if($ex_booking[1]!='Fb') echo $ex_booking[1];
					if ($ex_booking[1]==$bill_for_id)
					{						
						//if($row[csf('biid')]==1) $bgcolor="yellow";
						$bill_qty=$bill_qty_array[$row[csf('recv_number_prefix_num')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['qty'];
						//$bill_qty_array[$row[csf('id')]]['qty'];
						//$roll_qty=$bill_qty_array[$row[csf('id')]]['roll'];
						$avilable_qty=$row[csf('quantity')]-$bill_qty;
						$avilable_roll=$roll_no_arr[$row[csf('dtls_id')]]-$roll_qty;
						if($avilable_qty>0)
						{
							
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							$all_value=$row[csf('recv_number_prefix_num')].'_'.$row[csf('po_breakdown_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
							?>
							<tr id="tr_<? echo $all_value; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $all_value; ?>');" >
								<td width="30"><? echo $i; ?></td>
								<td width="70"><? echo $row[csf('recv_number_prefix_num')]; ?></td>
								<td width="70"><p><? echo $row[csf('challan_no')]; ?></p></td>
								<td width="70"><? echo change_date_format($row[csf('receive_date')]); ?></td>
								<td width="60"><? echo $row[csf('no_of_roll')]; ?></td>
								<td width="180"><? echo $item_id_arr[$row[csf('prod_id')]]; ?></td>
								<td width="80"><? echo $body_part[$row[csf('body_part_id')]]; ?></td>
								<td width="60" align="right"><? echo number_format($avilable_qty,2,'.',''); ?></td>
								<td width="100"><div style="word-wrap:break-word; width:100px"><? echo $po_array[$row[csf('po_breakdown_id')]]['po_number']; ?></div></td>
								<td width="100"><? echo $po_array[$row[csf('po_breakdown_id')]]['style_ref_no']; ?></td>
								<td width="60"><? echo $po_array[$row[csf('po_breakdown_id')]]['job_no']; ?></td>
								<td align="center"><? echo $buyer_arr[$row[csf('buyer_id')]]; ?>
							   <input type="hidden" id="currid<? echo $all_value; ?>" value="<? echo '1'; ?>"></td>
							</tr>
							<?php
							$i++;
						}
					}
				}
			}
			else if($ex_bill_for==3)
			{
				if(!$update_id)
				{
					$sql="select a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, sum(b.grey_receive_qnty) as quantity, 0 as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.booking_without_order=1 and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and a.entry_form=22 and a.receive_basis=9 and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id order by a.recv_number_prefix_num";
				}
				else
				{
					$sql_data="select a.recv_number_prefix_num, b.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date, sum(b.no_of_roll) as roll_qty, sum(b.grey_receive_qnty) as quantity, 0 as order_id  from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.booking_without_order=1 and a.knitting_source=3 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and a.entry_form=22 and a.receive_basis=9 and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0
					 $challan_data_cond $without_item_id_data_cond $body_part_data_cond $febric_id_data_cond $bill_for_id_cond group by a.id, a.recv_number_prefix_num, b.prod_id, b.body_part_id, b.febric_description_id, a.challan_no, a.receive_date order by a.recv_number_prefix_num";
					$sql_data_result =sql_select($sql_data); $save_data_arr=array();
					foreach($sql_data_result as $row)
					{
						$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['challan_no']=$row[csf('challan_no')];
						$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['receive_date']=$row[csf('receive_date')];
						$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['roll_qty']=$row[csf('roll_qty')];
						$save_data_arr[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['quantity']=$row[csf('quantity')];
						$data_all.=$row[csf('recv_number_prefix_num')].'_'.$row[csf('order_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')].'==';
					}
				
					$sql="select a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, sum(b.grey_receive_qnty) as quantity, 0 as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.booking_without_order=1 and a.knitting_source=1 and a.company_id='$data[0]' and a.knitting_company='$data[3]' and a.location_id='$data[1]' and a.entry_form=22 and a.receive_basis=9 and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id order by a.recv_number_prefix_num";
				}
				//echo $sql;
				$data_all_ex=explode('==',$data_all);
				if(count($data_all_ex)>0)
				{
					foreach($data_all_ex as $val)
					{
						$all_value=$val;
						$ex_val=explode('_',$val);
						$rec_challan_no=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['challan_no'];
						$receive_date=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['receive_date'];
						$roll_qty=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['roll_qty'];
						$quantity=$save_data_arr[$ex_val[0]][$ex_val[1]][$ex_val[2]][$ex_val[3]][$ex_val[4]]['quantity'];
						if($ex_val[0]!=0)
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					?>
						<tr id="tr_<?  echo $all_value; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $all_value."***".'1'; ?>');" > 
							<td width="30" align="center"><? echo $i; ?></td>
							<td width="60"><? echo $ex_val[0]; ?></td>
							<td width="70"><p><? echo $rec_challan_no; ?></p></td>
							<td width="70" align="center"><? echo change_date_format($receive_date); ?></td>
							<td width="90"><p><? echo $body_part[$ex_val[3]]; ?></p></td>
							<td width="160"><p><? echo $item_id_arr[$ex_val[2]]; ?></p></td>
							<td width="60"><p><? echo $color_type[$color_type_array[$ex_val[1]][$ex_val[4]]['color_type']]; ?></p></td>
							<td width="80" align="right"><? echo number_format($quantity,2,'.',''); ?></td>
							<td width="" align="right"><? echo number_format($roll_qty,2,'.',''); ?>
							<input type="hidden" style="width:40px" id="currid<? echo $all_value; ?>" value="<? echo 1; ?>"></td>
						</tr>
						<?php
						$i++;
						}
					}
				}
				$sql_result =sql_select($sql);
				foreach($sql_result as $row)
				{
					$bill_qty=$bill_qty_array[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['qty'];
					$roll_qty=$bill_qty_array[$row[csf('recv_number_prefix_num')]][$row[csf('order_id')]][$row[csf('prod_id')]][$row[csf('body_part_id')]][$row[csf('febric_description_id')]]['roll'];
					$avilable_qty=$row[csf('quantity')]-$bill_qty;
					$avilable_roll=$row[csf('roll_qty')]-$roll_qty;
					
					if($avilable_qty>0)
					{
						if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						$all_value=$row[csf('recv_number_prefix_num')].'_'.$row[csf('order_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
					?>
						<tr id="tr_<?  echo $all_value; ?>" bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $all_value."***".'1'; ?>');" > 
							<td width="30" align="center"><? echo $i; ?></td>
							<td width="60"><? echo $row[csf('recv_number_prefix_num')]; ?></td>
							<td width="70"><p><? echo $row[csf('challan_no')]; ?></p></td>
							<td width="70" align="center"><? echo change_date_format($row[csf('receive_date')]); ?></td>
							<td width="90"><p><? echo $body_part[$row[csf('body_part_id')]]; ?></p></td>
							<td width="160"><p><? echo $item_id_arr[$row[csf('prod_id')]]; ?></p></td>
							<td width="60"><p><? //echo $color_type[$color_type_array[$row[csf('po_breakdown_id')]][$row[csf('febric_description_id')]]['color_type']]; ?></p></td>
							<td width="80" align="right"><? echo number_format($avilable_qty,2,'.',''); ?></td>
							<td width="" align="right"><? echo number_format($avilable_roll,2,'.',''); ?>
							<input type="hidden" style="width:40px" id="currid<? echo $all_value; ?>" value="<? echo 1; ?>"></td>
						</tr>
						<?php
						$i++;
					}
				}
			}
			?>
        </table>
        </div>
        <table width="800">
            <tr>
                <td colspan="12" align="center">
                    <input type="button" id="show_button" class="formbutton" style="width:100px" value="Close" onClick="window_close()" />
                </td>
            </tr>
        </table>
        </div>
        </body>           
        <script src="../../includes/functions_bottom.js" type="text/javascript"></script>
        </html>
    <?
    //}
	exit();
}

if ($action=="load_php_dtls_form") 
{
	$data = explode("***",$data);
	$old_selected_id=explode(",",$data[0]); 
	//$del_id=array_diff(explode(",",$data[0]), explode(",",$data[1]));
	//$bill_id=array_intersect(explode(",",$data[0]), explode(",",$data[1]));
	//$delete_id=array_diff(explode(",",$data[1]), explode(",",$data[0]));
	//$del_id=implode(",",$del_id); $bill_id=implode(",",$bill_id); $delete_id=implode(",",$delete_id);
	$booking_arr=return_library_array( "select id,booking_no from wo_booking_mst",'id','booking_no');
	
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
	
	$bill_chal=implode(",",array_intersect(explode(",",$challan), explode(",",$old_challan)));
	$bill_po_id=implode(",",array_intersect(explode(",",$po_id), explode(",",$old_po_id)));
	$bill_item_id=implode(",",array_intersect(explode(",",$item_id), explode(",",$old_item_id)));
	$bill_body_part_id=implode(",",array_intersect(explode(",",$body_part_id), explode(",",$old_body_part_id)));
	$bill_challan="'".implode("','",explode(",",$bill_chal))."'";
	//echo $bill_chal.'=='.$bill_challan;
	$bill_febric_description_id=implode(",",array_intersect(explode(",",$febric_description_id), explode(",",$old_febric_description_id)));
	$dele_item_id="'".implode("','",explode(",",$bill_item_id))."'";
	
	$del_chall=implode(",",array_diff(explode(",",$challan), explode(",",$old_challan)));
	$del_challan="'".implode("','",explode(",",$del_chall))."'";
	$del_po_id=implode(",",array_diff(explode(",",$po_id), explode(",",$old_po_id)));
	$del_item_id=implode(",",array_diff(explode(",",$item_id), explode(",",$old_item_id)));
	$del_body_part_id=implode(",",array_diff(explode(",",$body_part_id), explode(",",$old_body_part_id)));
	$del_febric_description_id=implode(",",array_diff(explode(",",$febric_description_id), explode(",",$old_febric_description_id)));	
	//$add_del_item_id="'".implode("','",explode(",",$del_item_id))."'";
	if($del_item_id=="") $add_del_item_id="'".implode("','",explode(",",$old_item_id))."'"; else $add_del_item_id="'".implode("','",explode(",",$item_id))."'";
	//echo $febric_description_id.'=='.$old_febric_description_id.'=='.$bill_febric_description_id.'=='.$del_febric_description_id;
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
	
	$del_id=implode(",",$del_id); $bill_id=implode(",",$bill_id); $delete_id=implode(",",$delete_id);
	
	if($del_body_part_id!="") $body_part_cond=" and b.body_part_id in ($body_part_id)"; else $body_part_cond="";
	if($del_challan!="") $del_challan_cond=" and a.recv_number_prefix_num in ($del_challan)"; else $del_challan_cond="";
	if($del_po_id!="") $del_po_id_cond="  and c.po_breakdown_id in ($po_id)"; else $del_po_id_cond="";
	if($add_del_item_id!="") $del_item_id_cond="  and c.prod_id in ($add_del_item_id)"; else $del_item_id_cond="";
	if($febric_description_id!="") $del_febric_id_cond="  and b.febric_description_id in ($febric_description_id)"; else $del_febric_id_cond="";
	if($add_del_item_id!="") $wout_item_id_cond="  and b.prod_id in ($add_del_item_id)"; else $wout_item_id_cond="";
	
	$order_array=array();
	$sql_order="Select a.id, a.po_number, b.style_ref_no, b.buyer_name from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1";
	$sql_order_result=sql_select($sql_order);
	foreach ($sql_order_result as $row)
	{
		$order_array[$row[csf("id")]]['po_number']=$row[csf("po_number")];
		$order_array[$row[csf("id")]]['style_ref_no']=$row[csf("style_ref_no")];
		$order_array[$row[csf("id")]]['buyer_name']=$row[csf("buyer_name")];
	}
	//var_dump($order_array);
    $buyer_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name'); 
	$roll_no_arr=return_library_array( "select id, no_of_roll from  pro_grey_prod_entry_dtls",'id','no_of_roll');
    $item_id_arr=return_library_array( "select id,product_name_details from  product_details_master",'id','product_name_details');
	if( $data[3]!=3 )
	{
		if( $data[2]!="" )//update===========
		{
			$sql="SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, body_part_id, febric_description_id, receive_qty, rec_qty_pcs, uom, 0 as dtls_id, rate, amount, remarks FROM subcon_outbound_bill_dtls  WHERE mst_id=$data[2] and process_id=2";
			
			$sql_result_arr =sql_select($sql);
			foreach ($sql_result_arr as $row)
			{
				$update_chk_str[]=$row[csf("challan_no")].'_'.$row[csf('order_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
				$issue_chk_str[]=$row[csf("challan_no")].'_'.$row[csf('order_id')].'_'.$row[csf('prod_id')].'_'.$row[csf('body_part_id')].'_'.$row[csf('febric_description_id')];
			}
		}
		else //insert=================
		{
			/*if($db_type==0)
			{
				if($bill_id!="" && $del_id!="")
					$sql="(SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, receive_qty as order_qnty, uom, 0 as dtls_id, rate, amount, remarks  FROM subcon_outbound_bill_dtls  WHERE receive_id in ($bill_id) and process_id=2)
					 union 
					 (SELECT 0 as upd_id, c.id as receive_id, a.receive_date, a.recv_number_prefix_num as challan_no, c.po_breakdown_id as order_id, b.prod_id, sum(c.quantity) as order_qnty, b.uom, c.dtls_id, 0 as rate, 0 as amount, null as remarks FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 AND c.id in ($del_id) and a.item_category=13 and a.id not in (select id from inv_receive_master where knitting_source=3 AND entry_form=22 AND receive_basis in (1,6,9)) group by c.id, a.receive_date, a.challan_no, c.po_breakdown_id, b.prod_id, c.dtls_id)";
				else if($bill_id!="" && $del_id=="")
					$sql="SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, 0 as uom, roll_no as no_of_roll, receive_qty as order_qnty, uom, 0 as dtls_id, rate, amount, remarks  FROM subcon_outbound_bill_dtls  WHERE receive_id in ($bill_id) and process_id='2' ";
				else if($bill_id=="" && $del_id!="")
					$sql="SELECT 0 as upd_id, c.id as receive_id, a.receive_date, a.recv_number_prefix_num as challan_no, c.po_breakdown_id as order_id, b.prod_id, sum(c.quantity) as order_qnty, b.uom, c.dtls_id, 0 as rate, 0 as amount, null as remarks FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 AND c.id in ($del_id) and a.item_category=13 and a.id not in (select id from inv_receive_master where knitting_source=3 AND entry_form=22 AND receive_basis in (1,6,9)) group by c.id, a.receive_date, a.recv_number_prefix_num, c.po_breakdown_id, b.prod_id, c.dtls_id";
			}
			else if($db_type==2)
			{*/
			if($db_type==1)
			{
				$challan_cond_bill="group_concat(challan_no)";
				$challan_cond_rec="group_concat(a.recv_number_prefix_num)";
			}
			else if ($db_type==2)
			{
				$challan_cond_bill="listagg(cast(challan_no as varchar2(4000)),',') within group (order by challan_no)";
				$challan_cond_rec="listagg(cast(a.recv_number_prefix_num as varchar2(4000)),',') within group (order by a.recv_number_prefix_num)";
			}
				if($bill_id!="" && $del_id!="")
					$sql="(SELECT id as upd_id, receive_date, $challan_cond_bill as challan_no, item_id as prod_id, body_part_id, febric_description_id, roll_no, receive_qty, rec_qty_pcs, rate, amount, remarks, order_id FROM subcon_outbound_bill_dtls WHERE challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and status_active=1 and is_deleted=0 and process_id=2 group by id, receive_date, challan_no, item_id, body_part_id, febric_description_id, roll_no, receive_qty, rec_qty_pcs, rate, amount, remarks, order_id)
					 union 
					 (select 0 as upd_id, a.receive_date, $challan_cond_rec as challan_no, c.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_no, sum(c.quantity) as receive_qty, null as rec_qty_pcs, sum(b.rate) as rate, sum(b.amount) as amount, null as remarks, c.po_breakdown_id as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=3 and c.trans_type=1 and c.trans_id!=0 and a.entry_form in (2,22) and c.entry_form in (2,22) and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 $del_challan_cond $del_po_id_cond $del_item_id_cond $body_part_cond  $del_febric_id_cond group by a.id, a.recv_number_prefix_num, a.receive_date, c.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id) order by challan_no DESC";//
					/*$sql="(SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, receive_qty, uom, roll_no, 0 as dtls_id, rate, amount, null as body_part_id, febric_description_id, remarks  FROM subcon_outbound_bill_dtls  WHERE receive_id in ($bill_id) and process_id=2)
					 union 
					 (SELECT 0 as upd_id, b.id as receive_id, a.receive_date, a.recv_number_prefix_num as challan_no, c.po_breakdown_id as order_id, b.prod_id, sum(c.quantity) as receive_qty, null as uom, sum(b.no_of_roll) as roll_no, c.dtls_id,  sum(b.rate) as rate,  sum(b.amount) as amount, b.body_part_id, b.febric_description_id, null as remarks  FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 AND c.id in ($del_id) and a.item_category=13 group by b.id, a.receive_date, a.recv_number_prefix_num, b.body_part_id, b.febric_description_id, c.po_breakdown_id, b.prod_id, b.uom, c.dtls_id)";*/
				else if($bill_id!="" && $del_id=="")
					$sql="SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, receive_qty, rec_qty_pcs, uom, roll_no, 0 as dtls_id, rate, amount, null as body_part_id, null as febric_description_id, remarks FROM subcon_outbound_bill_dtls  WHERE challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and process_id='2' ";
				else if($bill_id=="" && $del_id!="")
					$sql="select 0 as upd_id, a.receive_date, a.recv_number_prefix_num as challan_no, c.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as carton_roll, sum(c.quantity) as receive_qty, sum(b.rate) as rate, sum(b.amount) as amount, null as remarks, c.po_breakdown_id as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.knitting_source=3 and c.trans_type=1 and c.trans_id!=0 and a.entry_form in (2,22) and c.entry_form in (2,22) and a.item_category=13 and a.recv_number_prefix_num in ($challan) and c.po_breakdown_id in ($po_id) and c.prod_id in ($item_id) and b.body_part_id in ($body_part_id) and b.febric_description_id in ($febric_description_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.receive_date, c.prod_id, b.body_part_id, b.febric_description_id, c.po_breakdown_id order by a.recv_number_prefix_num DESC";
				
					//$sql="SELECT 0 as upd_id, b.id as receive_id, a.receive_date, a.recv_number_prefix_num as challan_no, c.po_breakdown_id as order_id, b.prod_id, sum(c.quantity) as receive_qty, null as uom, sum(b.no_of_roll) as roll_no, c.dtls_id, sum(b.rate) as rate, sum(b.amount) as amount, b.body_part_id, b.febric_description_id, null as remarks FROM inv_receive_master a, pro_grey_prod_entry_dtls b, order_wise_pro_details c WHERE a.id = b.mst_id and b.id=c.dtls_id and c.trans_type=1 and c.entry_form in (2,22) AND a.knitting_source=3 AND c.id in ($del_id) and a.item_category=13 group by b.id, a.receive_date, a.recv_number_prefix_num, c.po_breakdown_id, b.prod_id, c.dtls_id, b.body_part_id, b.febric_description_id";
			}
		//}
	}
	else
	{
		if( $data[2]!="" )
		{
			$sql="SELECT id as upd_id, receive_id, receive_date, challan_no, order_id, item_id as prod_id, body_part_id, febric_description_id, receive_qty, rec_qty_pcs, uom, 0 as dtls_id, rate, amount, remarks FROM subcon_outbound_bill_dtls  WHERE mst_id=$data[2] and process_id=2"; 
			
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
				$sql="(SELECT id as upd_id, receive_date, challan_no, item_id as prod_id, body_part_id, febric_description_id, roll_no, receive_qty, rec_qty_pcs, rate, amount, remarks, order_id FROM subcon_outbound_bill_dtls WHERE challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and status_active=1 and is_deleted=0 and process_id=2)
						 union
						 (select 0 as upd_id, a.receive_date, a.recv_number_prefix_num as challan_no, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_no, sum(b.grey_receive_qnty) as receive_qty, null as rec_qty_pcs, sum(b.rate) as rate, sum(b.amount) as amount, null as remarks, 0 as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.knitting_source=3 and a.entry_form in (2,22) and a.item_category=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $del_challan_cond $wout_item_id_cond $body_part_cond $del_febric_id_cond group by a.id, a.recv_number_prefix_num, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id) order by challan_no";
			else if($bill_id!="" && $del_id=="")
				$sql="SELECT id as upd_id, receive_date, challan_no, item_id as prod_id, body_part_id, febric_description_id, roll_no, receive_qty, rec_qty_pcs, rate, amount, remarks, order_id FROM subcon_outbound_bill_dtls where challan_no in ($bill_challan) and order_id in ($bill_po_id) and item_id in ($dele_item_id) and body_part_id in ($bill_body_part_id) and febric_description_id in ($bill_febric_description_id) and status_active=1 and is_deleted=0 and process_id=2 order by challan_no";
			else  if($bill_id=="" && $del_id!="")
				$sql="select 0 as upd_id, a.receive_date, a.recv_number_prefix_num as challan_no, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_no, sum(b.grey_receive_qnty) as receive_qty, sum(b.rate) as rate, sum(b.amount) as amount, null as remarks, 0 as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.knitting_source=3 and a.entry_form in (2,22) and a.item_category=13 and a.recv_number_prefix_num in ($challan)  and b.prod_id in ($item_id) and b.body_part_id in ($body_part_id) and b.febric_description_id in ($febric_description_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id order by a.recv_number_prefix_num";
			/*$sql="select a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id, sum(b.no_of_roll) as roll_qty, sum(b.grey_receive_qnty) as quantity, 0 as order_id from inv_receive_master a, pro_grey_prod_entry_dtls b where a.id=b.mst_id and a.booking_without_order=1 and a.knitting_source=1 and a.entry_form=22 and a.receive_basis=9 and a.item_category=13 and a.recv_number_prefix_num in($challan) and b.prod_id in ($item_id) and b.body_part_id in ($body_part_id) and b.febric_description_id in ($febric_description_id)
			
			and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.recv_number_prefix_num, a.challan_no, a.receive_date, b.prod_id, b.body_part_id, b.febric_description_id order by a.recv_number_prefix_num";*/
		}
	}
	//echo $sql;
	$sql_result=sql_select($sql);
	$k=0;
	$num_rowss=count($sql_result);
	foreach ($sql_result as $row)
	{
		$k++;
		if( $data[2]!="" )
		{
			//if($data[1]=="") $data[1]=$row[csf("receive_id")]; else $data[1].=",".$row[csf("receive_id")];
			$data[1]="";
			foreach ($issue_chk_str as $val)
			{
				if($data[1]=="") $data[1]=$val; else $data[1].=",".$val;
			}
		}
		?>
         <tr align="center">				
            <td>
				<? if ($k==$num_rowss) { ?>
                    <input type="hidden" name="issue_id_all" id="issue_id_all"  style="width:80px" value="<? echo $data[1]; ?>" />
                    <input type="hidden" name="delete_id" id="delete_id"  style="width:80px" value="<? echo $delete_id; ?>" />
                <? } ?>
                <input type="hidden" name="updateiddtls_<? echo $k; ?>" id="updateiddtls_<? echo $k; ?>" value="<? echo ($row[csf("upd_id")] != 0 ? $row[csf("upd_id")] : "") ?>">
                <input type="hidden" name="reciveid_<? echo $k; ?>" id="reciveid_<? echo $k; ?>" value="<? echo $row[csf("receive_id")]; ?>"> 
                <input type="date" name="txt_receive_date_<? echo $k; ?>" id="txt_receive_date_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo change_date_format($row[csf("receive_date")]); ?>" disabled />									
            </td>
            <td>
                <input type="text" name="txt_challenno_<? echo $k; ?>" id="txt_challenno_<? echo $k; ?>"  class="text_boxes" style="width:65px" value="<? echo $row[csf("challan_no")]; ?>" readonly />							 
            </td>
            <td>
                <input type="hidden" name="ordernoid_<? echo $k; ?>" id="ordernoid_<? echo $k; ?>" value="<? echo $row[csf("order_id")]; ?>" style="width:40px" readonly /> 
                <input type="text" name="txt_orderno_<? echo $k; ?>" id="txt_orderno_<? echo $k; ?>"  class="text_boxes" style="width:55px" value="<? echo $order_array[$row[csf("order_id")]]['po_number']; ?>" readonly />										
            </td>
            <td>
                <input type="text" name="txt_stylename_<? echo $k; ?>" id="txt_stylename_<? echo $k; ?>"  class="text_boxes" style="width:75px;" value="<? echo $order_array[$row[csf("order_id")]]['style_ref_no']; ?>" readonly />
            </td>
            <td>
                <input type="text" name="txt_partyname_<? echo $k; ?>" id="txt_partyname_<? echo $k; ?>"  class="text_boxes" style="width:55px" value="<? echo $buyer_arr[$order_array[$row[csf("order_id")]]['buyer_name']]; ?>" readonly />								
            </td>
            <td>			
                <input name="txt_numberroll_<? echo $k; ?>" id="txt_numberroll_<? echo $k; ?>" type="text" class="text_boxes_numeric" style="width:35px" value="<? echo $row[csf("roll_no")]; ?>" readonly />							
            </td> 
            <td>
               <input type="hidden" name="bodyPartId_<? echo $k; ?>" id="bodyPartId_<? echo $k; ?>" value="<? echo $row[csf("body_part_id")]; //$body_part ?>">
               <input type="hidden" name="febDescId_<? echo $k; ?>" id="febDescId_<? echo $k; ?>" value="<? echo $row[csf("febric_description_id")]; ?>">
               <input type="hidden" name="itemid_<? echo $k; ?>" id="itemid_<? echo $k; ?>" value="<? echo $row[csf("prod_id")]; ?>">
               <input type="text" name="txt_febricdesc_<? echo $k; ?>" id="txt_febricdesc_<? echo $k; ?>"  class="text_boxes" style="width:100px" title="<? echo $item_id_arr[$row[csf("prod_id")]]; ?>" value="<? echo $item_id_arr[$row[csf("prod_id")]]; ?>" readonly />
            </td>
            <td>
            	<input type="hidden" name="txtwonumid_<? echo $k; ?>" id="txtwonumid_<? echo $k; ?>" value="<? echo $row[csf("wo_num_id")]; ?>">
                <input type="text" name="text_wo_num_<? echo $k; ?>" id="text_wo_num_<? echo $k; ?>"  class="text_boxes" style="width:55px" value="<? echo $booking_arr[$row[csf("wo_num_id")]]; ?>" placeholder="Browse" onDblClick="openmypage_wonum();" readonly />
            </td>
            <td>
				<? 
				$is_disable="";
				if ($row[csf("body_part_id")]==2 || $row[csf("body_part_id")]==3)
				{
					if($row[csf("uom")] == 0)
					{
						$selected_uom=1;
					}
					else
					{
						$selected_uom=$row[csf("uom")];
					}
					$is_disable="";
				}
				else
				{
					if($row[csf("uom")] == 0)
					{
						$selected_uom=12;
					}
					else
					{
						$selected_uom=$row[csf("uom")];
					}
					$is_disable="disabled";
				}
				
				echo create_drop_down( "cbouom_$k", 50, $unit_of_measurement,"", 0, "-UOM-",$selected_uom,"",0,'1,2,12',"" ); ?>
            </td>
            <td>
                <input type="text" name="txt_qnty_<? echo $k; ?>" id="txt_qnty_<? echo $k; ?>"  class="text_boxes_numeric" style="width:55px" value="<? echo $row[csf("receive_qty")]; ?>" onBlur="amount_caculation(<? echo $k; ?>);" readonly />
            </td>
            <td>
                 <input type="text" name="txtqntypcs_<? echo $k; ?>" id="txtqntypcs_<? echo $k; ?>" class="text_boxes_numeric" style="width:55px" value="<? echo $row[csf("rec_qty_pcs")]; ?>" onBlur="amount_caculation(<? echo $k; ?>);" <? echo $is_disable; ?> />
            </td>
            <td>
                <input type="text" name="txt_rate_<? echo $k; ?>" id="txt_rate_<? echo $k; ?>"  class="text_boxes_numeric" style="width:35px" value="<? echo $row[csf("rate")]; ?>" onBlur="amount_caculation(<? echo $k; ?>);" />
            </td>
            <td>
				<?
					//$total_amount=$row[csf("receive_qty")]*$row[csf("rate")];
                ?>
                <input type="text" name="txt_amount_<? echo $k; ?>" id="txt_amount_<? echo $k; ?>" style="width:55px"  class="text_boxes_numeric"  value="<? echo $row[csf("amount")]; ?>" readonly />
            </td>
            <td>
                 <input type="button" name="remarks_<? echo $k; ?>" id="remarks_<? echo $k; ?>"  class="formbuttonplasminus" style="width:20px" value="R" onClick="openmypage_remarks(<? echo $k; ?>);" />
                 <input type="hidden" name="txt_remarks_<? echo $k; ?>" id="txt_remarks_<? echo $k; ?>" class="text_boxes" value="<? echo $row[csf("remarks")]; ?>" />
            </td>
        </tr>
	<?	
	}
	exit();
}

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$bill_process_id="2";
	if ($operation==0)   // Insert Here========================================================================================receive_id
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		if($db_type==0)
		{
			$year_cond=" and YEAR(insert_date)";	
		}
		else if($db_type==2)
		{
			$year_cond=" and TO_CHAR(insert_date,'YYYY')";	
		}
		
		$new_bill_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'KNT', date("Y",time()), 5, "select prefix_no,prefix_no_num from  subcon_outbound_bill_mst where company_id=$cbo_company_id and process_id=$bill_process_id $year_cond=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
			
		if(str_replace("'",'',$update_id)=="")
		{
			$id=return_next_id( "id", "subcon_outbound_bill_mst", 1) ; 	
			$field_array="id,prefix_no,prefix_no_num,bill_no,company_id,location_id,bill_date,supplier_id,bill_for,party_bill_no,process_id,inserted_by,insert_date";
			$data_array="(".$id.",'".$new_bill_no[1]."','".$new_bill_no[2]."','".$new_bill_no[0]."',".$cbo_company_id.",".$cbo_location_name.",".$txt_bill_date.",".$cbo_supplier_company.",".$cbo_bill_for.",".$txt_party_bill_no.",'".$bill_process_id."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
			//echo "INSERT INTO subcon_outbound_bill_mst (".$field_array.") VALUES ".$data_array; die;
			$rID=sql_insert("subcon_outbound_bill_mst",$field_array,$data_array,0);
			$return_no=$new_bill_no[0]; 
		}
		else
		{
			$id=str_replace("'",'',$update_id);
			$field_array="bill_no*company_id*location_id*bill_date*supplier_id*bill_for*party_bill_no*updated_by*update_date";
			$data_array="".$txt_bill_no."*".$cbo_company_id."*".$cbo_location_name."*".$txt_bill_date."*".$cbo_supplier_company."*".$cbo_bill_for."*".$txt_party_bill_no."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
			$rID=sql_update("subcon_outbound_bill_mst",$field_array,$data_array,"id",$update_id,0);
			$return_no=str_replace("'",'',$txt_bill_no);
		}
		$id1=return_next_id( "id", "subcon_outbound_bill_dtls",1);
		$field_array1 ="id, mst_id, receive_id, receive_date, challan_no, order_id, item_id, body_part_id, febric_description_id, roll_no, wo_num_id, receive_qty, rec_qty_pcs, uom, rate, amount, remarks, process_id, inserted_by, insert_date";
		$field_array_up ="receive_id*receive_date*challan_no*order_id*item_id*body_part_id*febric_description_id*roll_no*receive_qty*rec_qty_pcs*rate*amount*remarks*currency_id*updated_by*update_date";
		$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
		{
			$reciveid="reciveid_".$i;
			$receive_date="txt_receive_date_".$i;
			$challen_no="txt_challenno_".$i;
			$orderid="ordernoid_".$i;
			$style_name="txt_stylename_".$i;
			$buyer_name="txt_partyname_".$i;
			$item_id="itemid_".$i;
			$bodyPartId="bodyPartId_".$i;
			$febDescId="febDescId_".$i;
			$wo_number="txtwonumid_".$i;
			$number_roll="txt_numberroll_".$i;
			$quantity="txt_qnty_".$i;
			$txtqntypcs="txtqntypcs_".$i;
			$rate="txt_rate_".$i;
			$amount="txt_amount_".$i;
			$remarks="txt_remarks_".$i;
			$cbo_uom="cbouom_".$i;
			$update_id_dtls="updateiddtls_".$i;
			if($db_type==2)
			{
			    $change_date=change_date_format(str_replace("'",'',$$receive_date),'','',1);
			}
			
			if($db_type==0)
			{
			    $change_date=change_date_format(str_replace("'","",$$receive_date), "yyyy-mm-dd", "-",1);
			}
			
			if(str_replace("'",'',$$update_id_dtls)=="")  
			{
				if ($add_comma!=0) $data_array1 .=",";
				$data_array1 .="(".$id1.",".$id.",".$$reciveid.",'".$change_date."',".$$challen_no.",".$$orderid.",".$$item_id.",".$$bodyPartId.",".$$febDescId.",".$$number_roll.",".$$wo_number.",".$$quantity.",".$$txtqntypcs.",".$$cbo_uom.",".$$rate.",".$$amount.",".$$remarks.",".$bill_process_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id1=$id1+1;
				$add_comma++;
			}
			else
			{
				$id_arr[]=str_replace("'",'',$$update_id_dtls);
				$data_array_up[str_replace("'",'',$$update_id_dtls)] =explode("*",("".$$receive_id."*".$$receive_date."*".$$challen_no."*".$$orderid."*".$$item_id."*".$$bodyPartId."*".$$febDescId."*".$$number_roll."*".$$wo_number."*".$$quantity."*".$$txtqntypcs."*".$$cbo_uom."*".$$rate."*".$$amount."*".$$remarks."*".$bill_process_id."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				//$id_arr_delivery[]=str_replace("'",'',$$receive_id);
				//$data_array_delivery[str_replace("'",'',$$receive_id)] =explode("*",("1"));
			}
		}
		
		if($data_array1!="")
		{
			//echo "insert into subcon_outbound_bill_dtls(".$field_array1.") values ".$data_array1;die;
			$rID1=sql_insert("subcon_outbound_bill_dtls",$field_array1,$data_array1,0);
		}
		//check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID && $rID1)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		if($db_type==2)
		{
			if($rID && $rID1)
			{
				oci_commit($con);
				echo "0**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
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
		
		$sql_dtls="Select id from subcon_outbound_bill_dtls where mst_id=$update_id and status_active=1 and is_deleted=0";
		$nameArray=sql_select( $sql_dtls );
		foreach($nameArray as $row)
		{
			$dtls_update_id_array[]=$row[csf('id')];
		}
		
		$id=str_replace("'",'',$update_id);
		$field_array="bill_no*company_id*location_id*bill_date*supplier_id*bill_for*party_bill_no*updated_by*update_date";
		$data_array="".$txt_bill_no."*".$cbo_company_id."*".$cbo_location_name."*".$txt_bill_date."*".$cbo_supplier_company."*".$cbo_bill_for."*".$txt_party_bill_no."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
		$return_no=str_replace("'",'',$txt_bill_no);
		
		$id1=return_next_id( "id","subcon_outbound_bill_dtls",1);
		$field_array1 ="id, mst_id, receive_id, receive_date, challan_no, order_id, item_id, body_part_id, febric_description_id, roll_no, wo_num_id, receive_qty, rec_qty_pcs, uom, rate, amount, remarks, process_id, inserted_by, insert_date";
		$field_array_up ="receive_id*receive_date*challan_no*order_id*item_id*body_part_id*febric_description_id*roll_no*wo_num_id*receive_qty*rec_qty_pcs*uom*rate*amount*remarks";
	  	$add_comma=0;
		for($i=1; $i<=$tot_row; $i++)
	  	{
			$receive_date="txt_receive_date_".$i;
			$challen_no="txt_challenno_".$i;
			$orderid="ordernoid_".$i;
			$style_name="txt_stylename_".$i;
			$buyer_name="txt_partyname_".$i;
			$item_id="itemid_".$i; 
			$bodyPartId="bodyPartId_".$i;
			$febDescId="febDescId_".$i;
			$wo_number="txtwonumid_".$i;
			$number_roll="txt_numberroll_".$i;
			$quantity="txt_qnty_".$i;
			$txtqntypcs="txtqntypcs_".$i;
			$rate="txt_rate_".$i;
			$amount="txt_amount_".$i;
			$remarks="txt_remarks_".$i;
			$cbo_uom="cbouom_".$i;
			$reciveid="reciveid_".$i;
			$update_id_dtls="updateiddtls_".$i;
			if($db_type==2)
			{
			   $change_date=change_date_format(str_replace("'",'',$$receive_date),'mm-dd-yyyy','/',1);
			}
			if($db_type==0)
			{
				$change_date=change_date_format(str_replace("'","",$$receive_date), "yyyy-mm-dd", "-",1);
			}
			if(str_replace("'",'',$$update_id_dtls)=="")  
			{ 
				if ($add_comma!=0) $data_array1 .=",";
				$data_array1 .="(".$id1.",".$id.",".$$reciveid.",'".$change_date."',".$$challen_no.",".$$orderid.",".$$item_id.",".$$bodyPartId.",".$$febDescId.",".$$number_roll.",".$$wo_number.",".$$quantity.",".$$txtqntypcs.",".$$cbo_uom.",".$$rate.",".$$amount.",".$$remarks.",".$bill_process_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id1=$id1+1;
				$add_comma++;
			}
			else
			{
				$id_arr[]=str_replace("'",'',$$update_id_dtls);
				
				$data_array_up[str_replace("'",'',$$update_id_dtls)] =explode("*",("".$$reciveid."*'".$change_date."'*".$$challen_no."*".$$orderid."*".$$item_id."*".$$bodyPartId."*".$$febDescId."*".$$number_roll."*".$$wo_number."*".$$quantity."*".$$txtqntypcs."*".$$cbo_uom."*".$$rate."*".$$amount."*".$$remarks."*".$bill_process_id.""));
			}
		}
		
		$rID=sql_update("subcon_outbound_bill_mst",$field_array,$data_array,"id",$update_id,0);
		if($rID) $flag=1; else $flag=0;

		//echo bulk_update_sql_statement2( "subcon_outbound_bill_dtls", "id",$field_array_up,$data_array_up,$id_arr );die;
		$rID1=execute_query(bulk_update_sql_statement("subcon_outbound_bill_dtls", "id",$field_array_up,$data_array_up,$id_arr ));
		if($rID1) $flag=1; else $flag=0;
		
		if($data_array1!="")
		{
			//echo "insert into subcon_outbound_bill_dtls (".$field_array1.") values ".$data_array1;
			$rID1=sql_insert("subcon_outbound_bill_dtls",$field_array1,$data_array1,1);
			if($rID1) $flag=1; else $flag=0;
		}
		
		/*if(str_replace("'",'',$delete_id)!="")
		{
			$delete_id=str_replace("'",'',$delete_id);
			$rID3=execute_query( "delete from subcon_outbound_bill_dtls where receive_id in ($delete_id)",0);
			$delete_id=explode(",",str_replace("'",'',$delete_id));
			for ($i=0;$i<count($delete_id);$i++)
			{
				$id_delivery[]=$delete_id[$i];
				$data_delivery[str_replace("'",'',$delete_id[$i])] =explode(",",("0"));
			}
		}*/
		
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
			$rID3=execute_query( "delete from subcon_outbound_bill_dtls where id in ($distance_delete_id)",0);
			if($rID3) $flag=1; else $flag=0;
		}		
		
		check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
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
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$id)."**".str_replace("'",'',$return_no);
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="remarks_popup")
{
	echo load_html_head_contents("Remarks","../../", 1, 1, $unicode);
	extract($_REQUEST);
	?>
    <script>
	function js_set_value(val)
	{
		document.getElementById('text_new_remarks').value=val;
		parent.emailwindow.hide();
	}
	</script>
    </head>
    <body>
    <div align="center">
        <fieldset style="width:400px;margin-left:4px;">
            <form name="remarksfrm_1"  id="remarksfrm_1" autocomplete="off">
                <table cellpadding="0" cellspacing="0" width="370" >
                    <tr>
                        <td align="center"><input type="hidden" name="auto_id" id="auto_id" value="<? echo $data; ?>" />
                          <textarea id="text_new_remarks" name="text_new_remarks" class="text_area" title="Maximum 1000 Character" maxlength="1000" style="width:330px; height:270px" placeholder="Remarks Here. Maximum 1000 Character." ><? echo $data; ?></textarea>
                        </td>
                    </tr>
                    <tr>
                        <td align="center">
                     <input type="button" id="formbuttonplasminus" align="middle" class="formbutton" style="width:100px" value="Close" onClick="js_set_value(document.getElementById('text_new_remarks').value)" />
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
?>