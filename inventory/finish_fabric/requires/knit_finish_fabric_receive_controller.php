<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//====================Location ACTION========
if ($action=="load_drop_down_location")
{
	$data=explode("_",$data);
	echo create_drop_down( "cbo_location", 162, "select id,location_name from lib_location where company_id='$data[0]' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "-- Select Location --", 0, "" );
	exit();
}

if ($action=="load_drop_down_store")
{
	echo create_drop_down( "cbo_store_name", 162, "select a.id, a.store_name from lib_store_location a, lib_store_location_category b where a.id= b.store_location_id and a.company_id='$data' and b.category_type=2 and a.status_active=1 and a.is_deleted=0 group by a.id, a.store_name order by a.store_name","id,store_name", 1,"--Select store--",0,"");
	exit();
}

if($action=="load_drop_down_dyeing_com")
{
	$data = explode("_",$data);
	$company_id=$data[1];

	if($data[0]==1)
	{
		echo create_drop_down( "cbo_dyeing_company", 162, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name",1, "--Select Dyeing Company--", "$company_id", "load_location();","" );
	}
	else if($data[0]==3)
	{
		echo create_drop_down( "cbo_dyeing_company", 162, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and b.party_type=21 and a.status_active=1 group by a.id,a.supplier_name order by a.supplier_name","id,supplier_name", 1, "--Select Dyeing Company--", 1, "load_location();" );
	}
	else
	{
		echo create_drop_down( "cbo_dyeing_company", 162, $blank_array,"",1, "--Select Dyeing Company--", 1, "load_location();" );
	}
	exit();
}


if($action=="wo_pi_production_popup")
{
	echo load_html_head_contents("WO/PI/Production Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 
	<script>
	
		function js_set_value(id,no,type)
		{
			$('#hidden_wo_pi_production_id').val(id);
			$('#hidden_wo_pi_production_no').val(no);
			$('#booking_without_order').val(type);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:830px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:930px; margin-left:3px">
		<legend>Enter search words</legend> 
			<? if($receive_basis==9) $dispaly=""; else $dispaly="style='display:none'"; ?>          
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="720" class="rpt_table">
                <thead>
                    <th>Search By</th>
                    <th>Enter WO/PI/Pro. Recv. No</th>
                    <th <? echo $dispaly; ?>>Order No</th>
                    <th <? echo $dispaly; ?>>Batch No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                    	<input type="hidden" name="hidden_wo_pi_production_id" id="hidden_wo_pi_production_id" class="text_boxes" value="">  
                        <input type="hidden" name="hidden_wo_pi_production_no" id="hidden_wo_pi_production_no" class="text_boxes" value=""> 
                        <input type="hidden" name="booking_without_order" id="booking_without_order" class="text_boxes" value="">
                    </th> 
                </thead>
                <tr>
                    <td align="center">	
                    	<? echo create_drop_down("cbo_receive_basis",152,$receive_basis_arr,"",1,"-- Select --",$receive_basis,"","1","1,2,4,6,9"); ?>
                    </td>                 
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 
                    <td align="center" <? echo $dispaly; ?>>				
                        <input type="text" style="width:95px" class="text_boxes"  name="txt_order_no" id="txt_order_no" />	
                    </td> 
                    <td align="center" <? echo $dispaly; ?>>				
                        <input type="text" style="width:95px" class="text_boxes"  name="txt_search_batch" id="txt_search_batch" />	
                    </td>						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_receive_basis').value+'_'+document.getElementById('txt_company_id').value+'_'+document.getElementById('txt_search_batch').value+'_'+document.getElementById('txt_order_no').value, 'create_wo_pi_production_search_list_view', 'search_div', 'knit_finish_fabric_receive_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                     </td>
                </tr>
           </table>
            <div style="margin-top:10px;" id="search_div" align="left"></div> 
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_wo_pi_production_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0])."%";
	$receive_basis=$data[1];
	$company_id =$data[2];
	$batch_search =trim($data[3]);
	$order_no =trim($data[4]);
	$company_arr = return_library_array("select id, company_name from lib_company","id","company_name");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	
	if($receive_basis==1)
	{
		if(trim($data[0])!="")
		{
			$search_field_cond="and pi_number like '$search_string'";
		}
		else
		{
			$search_field_cond="";
		}
		
		$sql = "select id, pi_number, supplier_id, pi_date, last_shipment_date, pi_basis_id, internal_file_no, currency_id, source from com_pi_master_details where item_category_id=2 and status_active=1 and is_deleted=0 and importer_id=$company_id $search_field_cond order by id"; 
		//echo $sql;
		$result = sql_select($sql);
		?>
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table">
			<thead>
				<th width="30">SL</th>
				<th width="125">PI No</th>
				<th width="80">PI Date</th>
                <th width="110">PI Basis</th>               
				<th width="160">Supplier</th>
				<th width="100">Last Shipment Date</th>
				<th width="100">Internal File No</th>
				<th width="80">Currency</th>
				<th>Source</th>
			</thead>
		</table>
		<div style="width:928px; max-height:280px; overflow-y:scroll" id="list_container_batch" align="left">	 
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table" id="tbl_list_search">  
			<?
				$i=1;
				foreach ($result as $row)
				{  
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	 
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>,'<? echo $row[csf('pi_number')]; ?>','0');"> 
						<td width="30"><? echo $i; ?></td>
						<td width="125"><p><? echo $row[csf('pi_number')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('pi_date')]); ?></td>  
                        <td width="110"><p><? echo $pi_basis[$row[csf('pi_basis_id')]]; ?>&nbsp;</p></td>             
						<td width="160"><p><? echo $supplier_arr[$row[csf('supplier_id')]]; ?>&nbsp;</p></td>
						<td width="100" align="center"><? echo change_date_format($row[csf('last_shipment_date')]); ?>&nbsp;</td>
						<td width="100"><p><? echo $row[csf('internal_file_no')]; ?>&nbsp;</p></td>
						<td width="80"><p><? echo $currency[$row[csf('currency_id')]]; ?>&nbsp;</p></td>
						<td><p><? echo $source[$row[csf('source')]]; ?>&nbsp;</p></td>
					</tr>
				<?
				$i++;
				}
				?>
			</table>
		</div>
	<?	
	}
	else if($receive_basis==2)
	{
		$po_arr=array();
		$po_data=sql_select("select b.id, b.po_number, b.pub_shipment_date, b.po_quantity, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst");	
		foreach($po_data as $row)
		{
			$po_arr[$row[csf('id')]]=$row[csf('po_number')]."**".$row[csf('pub_shipment_date')]."**".$row[csf('po_quantity')]."**".$row[csf('po_qnty_in_pcs')];
		}
		
		if(trim($data[0])!="")
		{
			$search_field_cond="and a.booking_no like '$search_string'";
			$search_field_cond_sample="and s.booking_no like '$search_string'";
		}
		else
		{
			$search_field_cond="";
		}
		
		$sql = "select a.id, a.booking_no_prefix_num, a.booking_no, a.booking_date, a.buyer_id, a.po_break_down_id, a.item_category, a.delivery_date, a.job_no as job_no_mst, 0 as type from wo_booking_mst a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_id=$company_id and a.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.fabric_source in (2,3) $search_field_cond group by a.id, a.booking_no_prefix_num, a.booking_no, a.booking_date, a.buyer_id, a.po_break_down_id, a.item_category, a.delivery_date, a.job_no
				union all
				SELECT s.id, s.booking_no_prefix_num, s.booking_no, s.booking_date, s.buyer_id, null as po_break_down_id, s.item_category, s.delivery_date, null as job_no_mst, 1 as type FROM wo_non_ord_samp_booking_mst s WHERE s.company_id=$company_id and s.status_active =1 and s.is_deleted=0 and s.fabric_source in (2,3) and s.item_category=2 $search_field_cond_sample order by type,id"; 
		//echo $sql;die;
		$result = sql_select($sql);
		?>
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table">
			<thead>
				<th width="30">SL</th>
				<th width="115">Booking No</th>
				<th width="80">Booking Date</th>               
				<th width="100">Buyer</th>
				<th width="85">Item Category</th>
				<th width="80">Delivary date</th>
				<th width="90">Job No</th>
				<th width="90">Order Qnty</th>
				<th width="80">Shipment Date</th>
				<th>Order No</th>
			</thead>
		</table>
		<div style="width:928px; max-height:280px; overflow-y:scroll" id="list_container_batch" align="left">	 
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table" id="tbl_list_search">  
			<?
				$i=1;
				foreach ($result as $row)
				{  
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";	 
					
					$po_qnty_in_pcs=''; $po_no=''; $min_shipment_date='';
					
					if($row[csf('po_break_down_id')]!="" && $row[csf('type')]==0)
					{
						/*$po_sql="select b.po_number, b.pub_shipment_date, b.po_quantity, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in (".$row[csf('po_break_down_id')].")";									
						$nameArray=sql_select($po_sql);
						foreach ($nameArray as $po_row)
						{
							if($po_no=="") $po_no=$po_row[csf('po_number')]; else $po_no.=",".$po_row[csf('po_number')];
							
							if($min_shipment_date=='')
							{
								$min_shipment_date=$po_row[csf('pub_shipment_date')];
							}
							else
							{
								if($po_row[csf('pub_shipment_date')]<$min_shipment_date) $min_shipment_date=$po_row[csf('pub_shipment_date')]; else $min_shipment_date=$min_shipment_date;
							}
							
							$po_qnty_in_pcs+=$po_row[csf('po_qnty_in_pcs')];
						}*/
						
						$po_id=explode(",",$row[csf('po_break_down_id')]);
						foreach ($po_id as $id)
						{
							$po_data=explode("**",$po_arr[$id]);
							$po_number=$po_data[0];
							$pub_shipment_date=$po_data[1];
							$po_qnty=$po_data[2];
							$poQntyPcs=$po_data[3];
							
							if($po_no=="") $po_no=$po_number; else $po_no.=",".$po_number;
							
							if($min_shipment_date=='')
							{
								$min_shipment_date=$pub_shipment_date;
							}
							else
							{
								if($pub_shipment_date<$min_shipment_date) $min_shipment_date=$pub_shipment_date; else $min_shipment_date=$min_shipment_date;
							}
							
							$po_qnty_in_pcs+=$poQntyPcs;
						}
					}
					
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>,'<? echo $row[csf('booking_no')]; ?>','<? echo $row[csf('type')]; ?>');"> 
						<td width="30"><? echo $i; ?></td>
						<td width="115"><p><? echo $row[csf('booking_no')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('booking_date')]); ?></td>               
						<td width="100"><p><? echo $buyer_arr[$row[csf('buyer_id')]]; ?>&nbsp;</p></td>
						<td width="85"><p><? echo $item_category[$row[csf('item_category')]]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('delivery_date')]); ?>&nbsp;</td>
						<td width="90"><p><? echo $row[csf('job_no_mst')]; ?>&nbsp;</p></td>
						<td width="90" align="right"><? echo $po_qnty_in_pcs; ?>&nbsp;</td>
						<td width="80" align="center"><? echo change_date_format($min_shipment_date); ?>&nbsp;</td>
						<td><p><? echo $po_no; ?>&nbsp;</p></td>
					</tr>
				<?
				$i++;
				}
				?>
			</table>
		</div>
	<?	
	}
	else
	{
		if(trim($data[0])!="")
		{
			$search_field_cond="and a.recv_number like '$search_string'";
		}
		else
		{
			$search_field_cond="";
		}
		
		$store_arr = return_library_array("select id, store_name from lib_store_location","id","store_name");

		$po_array=array();
		$po_sql=sql_select("select a.style_ref_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and company_name='$company_id'");
		foreach($po_sql as $row)
		{
			$po_array[$row[csf('id')]]['no']=$row[csf('po_number')];
			$po_array[$row[csf('id')]]['style']=$row[csf('style_ref_no')];
		}
		
		$batch_cond=''; $batch_id="";
		if($batch_search!='')
		{
			$batchArr = return_library_array("select id, batch_no from pro_batch_create_mst where batch_no like '$batch_search%' and entry_form in(0,7) and status_active=1 and is_deleted=0","id","batch_no");
			foreach($batchArr as $key=>$val)
			{
				if($batch_id=="") $batch_id=$key; else $batch_id.=','.$key;
			}
			
			if($batch_id!=""){ $batch_cond=" and b.batch_id in (".$batch_id.")";}
		}
		//echo $batch_cond;
		
		if($db_type==0)
		{
			if($order_no!='')
			{
				$order_id=return_field_value("group_concat(id) as po_id","wo_po_break_down","po_number like '".$order_no."%'","po_id");
				if($order_id=="") $order_id=0;
				
				$sql = "select a.id, a.recv_number_prefix_num, a.recv_number, YEAR(a.insert_date) as year, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no, group_concat(b.order_id) as order_id, group_concat(b.batch_id) as batch_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id=$company_id and a.entry_form=7 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and c.entry_form=7 and c.po_breakdown_id in($order_id) $search_field_cond $batch_cond group by a.id, a.recv_number_prefix_num, a.recv_number, a.insert_date, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no order by a.id"; 
			}
			else
			{
				$sql = "select a.id, a.recv_number_prefix_num, a.recv_number, YEAR(a.insert_date) as year, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no, group_concat(b.order_id) as order_id, group_concat(b.batch_id) as batch_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b where a.id=b.mst_id and a.company_id=$company_id and a.entry_form=7 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $search_field_cond $batch_cond group by a.id, a.recv_number_prefix_num, a.recv_number, a.insert_date, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no order by a.id"; 	
			}
		}
		else if($db_type==2)
		{
			if($order_no!='')
			{
				$order_id=return_field_value("LISTAGG(cast(id as varchar2(4000)),',') WITHIN GROUP (ORDER BY id) as po_id","wo_po_break_down","po_number like '".$order_no."%'","po_id");
				if($order_id=="") $order_id=0;
				
				$sql = "select a.id, a.recv_number_prefix_num, a.recv_number, to_char(a.insert_date,'YYYY') as year, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no, LISTAGG(cast(b.order_id as varchar2(4000)), ',') WITHIN GROUP (ORDER BY b.order_id) as order_id, LISTAGG(cast(b.batch_id as varchar2(4000)), ',') WITHIN GROUP (ORDER BY b.batch_id) as batch_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b, order_wise_pro_details c where a.id=b.mst_id and b.id=c.dtls_id and a.company_id=$company_id and a.entry_form=7 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and c.entry_form=7 and c.po_breakdown_id in($order_id) $search_field_cond $batch_cond group by a.id, a.recv_number_prefix_num, a.recv_number, a.insert_date, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no order by a.id"; 
			}
			else
			{
				$sql = "select a.id, a.recv_number_prefix_num, a.recv_number, to_char(a.insert_date,'YYYY') as year, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no, LISTAGG(cast(b.order_id as varchar2(4000)), ',') WITHIN GROUP (ORDER BY b.order_id) as order_id, LISTAGG(cast(b.batch_id as varchar2(4000)), ',') WITHIN GROUP (ORDER BY b.batch_id) as batch_id from inv_receive_master a, pro_finish_fabric_rcv_dtls b where a.id=b.mst_id and a.company_id=$company_id and a.entry_form=7 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $search_field_cond $batch_cond group by a.id, a.recv_number_prefix_num, a.recv_number, a.insert_date, a.store_id, a.knitting_source, a.knitting_company, a.receive_date, a.challan_no order by a.id"; 
			}
		}
		//echo $sql;
		$result = sql_select($sql);
		?>
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table">
			<thead>
				<th width="30">SL</th>
                <th width="50">Prod. No</th>
                <th width="40">Year</th>
				<th width="70">Production Date</th>
                <th width="70">Challan No</th>
				<th width="90">Dyeing Source</th>
                <th width="110">Dyeing Company</th>
                <th width="110">Store</th>
				<th width="110">Style Ref.</th>
				<th width="110">Order No</th>
                <th>Batch No</th>
			</thead>
		</table>
		<div style="width:928px; max-height:280px; overflow-y:scroll" id="list_container_batch" align="left">	 
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table" id="tbl_list_search">
            <?
				$i=1;
				foreach ($result as $row)
				{  
					if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	 
						
					if($row[csf('knitting_source')]==1)	$knit_comp=$company_arr[$row[csf('knitting_company')]]; else $knit_comp=$supplier_arr[$row[csf('knitting_company')]];

					$order_id=array_unique(explode(",",$row[csf('order_id')]));
					$order_no=''; $style_ref='';
					foreach($order_id as $value)
					{
						if($order_no=='') $order_no=$po_array[$value]['no']; else $order_no.=",".$po_array[$value]['no'];
						if($style_ref=='') $style_ref=$po_array[$value]['style']; else $style_ref.=",".$po_array[$value]['style'];
					}
					if($order_no=='') $order_no="&nbsp;";
					
					$style_ref=implode(",",array_unique(explode(",",$style_ref)));
					if($style_ref=='') $style_ref="&nbsp;";
					
					$batch_id=array_unique(explode(",",$row[csf('batch_id')]));
					$batch_no="";
					foreach($batch_id as $val)
					{
						if($batch_no=='') $batch_no=$batch_arr[$val]; else $batch_no.=",".$batch_arr[$val];
					}
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>,'<? echo $row[csf('recv_number')]; ?>','0','<? echo $row[csf('buyer_id')]; ?>');"> 
						<td width="30"><? echo $i; ?></td>
						<td width="50">&nbsp;&nbsp;<? echo $row[csf('recv_number_prefix_num')]; ?></td>
                        <td width="40" align="center"><? echo $row[csf('year')]; ?></td>
                        <td width="70" align="center"><p><? echo change_date_format($row[csf('receive_date')]); ?></p></td>   
                        <td width="70"><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>            
						<td width="90"><p><? echo $knitting_source[$row[csf('knitting_source')]]; ?></p></td>
                        <td width="110"><p><? echo $knit_comp; ?></p></td>
                        <td width="110"><p><? echo $store_arr[$row[csf('store_id')]]; ?></p></td>
						<td width="110"><p><? echo $style_ref; ?></p></td>
						<td width="110"><p><? echo $order_no; ?></p></td>
                        <td><p><? echo $batch_no; ?></p></td>
					</tr>
				<?
				$i++;
				}
				?>
            </table>
        </div>  
	<?
	}
exit();
}

if ($action=="po_search_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);  

?> 
	<script> 
		
		function fn_show_check()
		{
			if( form_validation('cbo_buyer_name','Buyer Name')==false )
			{
				return;
			}			
			show_list_view ( $('#txt_search_common').val()+'_'+$('#cbo_search_by').val()+'_'+<? echo $cbo_company_id; ?>+'_'+$('#cbo_buyer_name').val()+'_'+'<? echo $hidden_order_id; ?>', 'create_po_search_list_view', 'search_div', 'knit_finish_fabric_receive_controller', 'setFilterGrid(\'tbl_list_search\',-1);hidden_field_reset();');
			set_all();
		}
				
		var selected_id = new Array(); var selected_name = new Array();
		
		function check_all_data() 
		 {
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length; 

			tbl_row_count = tbl_row_count-1;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				js_set_value( i );
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function set_all()
		{
			
			var old=document.getElementById('txt_po_row_id').value; 
			if(old!="")
			{   
				old=old.split(",");
				for(var k=0; k<old.length; k++)
				{   
					js_set_value( old[k] ) 
				} 
			}
		}
		
		function js_set_value( str ) 
		{

			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );
			
			if( jQuery.inArray( $('#txt_individual_id' + str).val(), selected_id ) == -1 ) {
				selected_id.push( $('#txt_individual_id' + str).val() );
				selected_name.push( $('#txt_individual' + str).val() );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == $('#txt_individual_id' + str).val() ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
			}
			
			var id = ''; var name = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + ',';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hidden_order_id').val(id);
			$('#hidden_order_no').val(name);
		}
		
		function hidden_field_reset()
		{
			$('#hidden_order_id').val('');
			$('#hidden_order_no').val( '' );
			selected_id = new Array();
			selected_name = new Array();
		}
		
    </script>

</head>
<body>
	
	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:620px;margin-left:5px">
        <input type="hidden" name="hidden_order_id" id="hidden_order_id" class="text_boxes" value="">
        <input type="hidden" name="hidden_order_no" id="hidden_order_no" class="text_boxes" value="">
		<table cellpadding="0" cellspacing="0" width="620" class="rpt_table">
			<thead>
				<th>Buyer</th>
				<th>Search By</th>
				<th>Search</th>
				<th>
					<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
					<input type="hidden" name="po_id" id="po_id" value="">
				</th> 
			</thead>
			<tr class="general">
				<td align="center">
					<?
						echo create_drop_down( "cbo_buyer_name", 170, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$cbo_company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,30,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $buyer_name, "","" ); 
					?>       
				</td>
				<td align="center">	
					<?
						$search_by_arr=array(1=>"PO No",2=>"Job No");

						echo create_drop_down( "cbo_search_by", 170, $search_by_arr,"",0, "--Select--", "",$dd,0 );
					?>
				</td>                 
				<td align="center">				
					<input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
				</td> 						
				<td align="center">
					<input type="button" name="button2" class="formbutton" value="Show" onClick="fn_show_check()" style="width:100px;" />
				</td>
			</tr>
		</table>
        <div id="search_div" style="margin-top:10px"></div>
		</fieldset>
	</form>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=="create_po_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string=trim($data[0]);
	$search_by=$data[1];
	
	$search_con="";
	if($search_by==1 && $search_string!="")
		$search_con = " and b.po_number like '%$search_string%'";
	else if($search_by==2 && $search_string!="")
		$search_con =" and a.job_no like '%$search_string%'"; 
		
	$company_id =$data[2];
	$buyer_id =$data[3];	
	$all_po_id=$data[4];
	
	$hidden_po_id=explode(",",$all_po_id);
	 
	if($buyer_id==0) { echo "<b>Please Select Buyer First</b>"; die; }

	$sql = "select a.job_no, a.style_ref_no, a.buyer_name, a.order_uom, b.id, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs, b.pub_shipment_date 
	from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name=$company_id and a.buyer_name=$buyer_id $search_con and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";

	//echo $sql;die;
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="100">Job No</th>
                <th width="110">Style No</th>
                <th width="110">PO No</th>
                <th width="90">PO Quantity</th>
                <th width="50">UOM</th>
                <th>Shipment Date</th>
            </thead>
        </table>
        <div style="width:618px; overflow-y:scroll; max-height:220px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1; $po_row_id='';
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					 
					if(in_array($selectResult[csf('id')],$hidden_po_id)) 
					{ 
						if($po_row_id=="") $po_row_id=$i; else $po_row_id.=",".$i;
					}
					?>
                        <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i;?>)"> 
                            <td width="40" align="center"><?php echo "$i"; ?>
                            	<input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i ?>" value="<? echo $selectResult[csf('id')]; ?>"/>	
                                <input type="hidden" name="txt_individual" id="txt_individual<?php echo $i ?>" value="<? echo $selectResult[csf('po_number')]; ?>"/>
                                <input type="hidden" name="txt_buyer" id="txt_buyer<?php echo $i ?>" value="<? echo $selectResult[csf('buyer_name')]; ?>"/>
                                <input type="hidden" name="txt_styleRef" id="txt_styleRef<?php echo $i ?>" value="<? echo $selectResult[csf('style_ref_no')]; ?>"/>	
                            </td>	
                            <td width="100"><p><? echo $selectResult[csf('job_no')]; ?></p></td>
                            <td width="110"><p><? echo $selectResult[csf('style_ref_no')]; ?></p></td>
                            <td width="110"><p><? echo $selectResult[csf('po_number')]; ?></p></td>
                            <td width="90" align="right"><? echo $selectResult[csf('po_qnty_in_pcs')]; ?></td> 
                            <td width="50" align="center"><p><? echo $unit_of_measurement[$selectResult[csf('order_uom')]]; ?></p></td>
                            <td align="center"><? echo change_date_format($selectResult[csf('pub_shipment_date')]); ?></td>	
                        </tr>
                    <?
                    $i++;
				}
			?>
				<input type="hidden" name="txt_po_row_id" id="txt_po_row_id" value="<?php echo $po_row_id; ?>"/>
            </table>
        </div>
         <table width="620" cellspacing="0" cellpadding="0" style="border:none" align="center">
            <tr>
                <td align="center" height="30" valign="bottom">
                    <div style="width:100%"> 
                        <div style="width:50%; float:left" align="left">
                            <input type="checkbox" name="check_all" id="check_all" onClick="check_all_data()" /> Check / Uncheck All
                        </div>
                        <div style="width:50%; float:left" align="left">
                            <input type="button" name="close" onClick="parent.emailwindow.hide();" class="formbutton" value="Close" style="width:100px" />
                        </div>
                    </div>
                </td>
            </tr>
        </table>
	</div>           
<?
	
exit();
}

if ($action=="po_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST); 
	
	if($roll_maintained==1) 
	{
		$disable_drop_down=1;
		$prev_distribution_method=2;
		$disabled="disabled='disabled'";
		
		if($receive_basis==2 || $receive_basis==9) $width="850"; else $width="700";
		$roll_arr=return_library_array("select po_breakdown_id, max(roll_no) as roll_no from pro_roll_details where entry_form in(2,22) group by po_breakdown_id",'po_breakdown_id','roll_no');
	}
	else 
	{
		$prev_distribution_method=1;
		$disabled="";
		$disable_drop_down=0;
		if($receive_basis==2 || $receive_basis==9) $width="750"; else $width="700";
	}
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
?> 
	<script> 
		var receive_basis=<? echo $receive_basis; ?>;
		var roll_maintained=<? echo $roll_maintained; ?>;
		
		function distribute_qnty(str)
		{
			//if(str==1 && roll_maintained==0)
			if(str==1)
			{
				var tot_po_qnty=$('#tot_po_qnty').val()*1;
				var txt_prop_finish_qnty=$('#txt_prop_finish_qnty').val()*1;
				var tblRow = $("#tbl_list_search tr").length;
				var len=totalFinish=0;
				
				$("#tbl_list_search").find('tr').each(function()
				{
					len=len+1;
					var po_qnty=$(this).find('input[name="txtPoQnty[]"]').val()*1;
					var perc=(po_qnty/tot_po_qnty)*100;
					
					var finish_qnty=(perc*txt_prop_finish_qnty)/100;
					totalFinish = totalFinish*1+finish_qnty*1;
					totalFinish = totalFinish.toFixed(2);
											
					if(tblRow==len)
					{
						var balance = txt_prop_finish_qnty-totalFinish;
						if(balance!=0) totalFinish=totalFinish*1+(balance*1);
					}
					
					$(this).find('input[name="txtfinishQnty[]"]').val(finish_qnty.toFixed(2));
					
				});
			}
			else
			{
				$('#txt_prop_finish_qnty').val('');
				$("#tbl_list_search").find('tr').each(function()
				{
					$(this).find('input[name="txtfinishQnty[]"]').val('');
				});
			}
		}	
		
		function fnc_close()
		{
			var save_string='';	 var tot_finish_qnty=''; var order_nos=''; var no_of_roll=''; var tot_reject_qnty=0;
			var po_id_array = new Array(); var buyer_id_array = new Array(); var buyer_name_array = new Array();

			$("#tbl_list_search").find('tr').each(function()
			{
				var txtPoId=$(this).find('input[name="txtPoId[]"]').val();
				var txtPoNo=$(this).find('input[name="txtPoNo[]"]').val();
				var txtfinishQnty=$(this).find('input[name="txtfinishQnty[]"]').val();
				var txtrejectQnty=$(this).find('input[name="txtrejectqnty[]"]').val();
				var buyerId=$(this).find('input[name="buyerId[]"]').val();
				var buyerName=$(this).find('input[name="buyerName[]"]').val();
				var txtRoll=$(this).find('input[name="txtRoll[]"]').val();
				var txtRollId=$(this).find('input[name="txtRollId[]"]').val();
				var txtBarcodeNo=$(this).find('input[name="txtBarcodeNo[]"]').val();

				tot_finish_qnty=tot_finish_qnty*1+txtfinishQnty*1;
				tot_reject_qnty=tot_reject_qnty*1+txtrejectQnty*1;
				
				if(txtRoll*1>0)
				{
					no_of_roll=no_of_roll*1+1;	
				}
				
				if(txtfinishQnty*1>0)
				{
					if(save_string=="")
					{
						save_string=txtPoId+"**"+txtfinishQnty+"**"+txtRoll+"**"+txtRollId+"**"+txtBarcodeNo+"**"+txtrejectQnty;
					}
					else
					{
						save_string+=","+txtPoId+"**"+txtfinishQnty+"**"+txtRoll+"**"+txtRollId+"**"+txtBarcodeNo+"**"+txtrejectQnty;
					}
					
					if( jQuery.inArray( txtPoId, po_id_array) == -1 )
					{
						po_id_array.push(txtPoId);
						if(order_nos=='') order_nos=txtPoNo; else order_nos+=","+txtPoNo;
					}
					
					if( jQuery.inArray( buyerId, buyer_id_array) == -1 )
					{
						buyer_id_array.push(buyerId);
						buyer_name_array.push(buyerName);
					}
				}
			});
			
			//alert(save_string);
			$('#save_string').val( save_string );
			$('#tot_finish_qnty').val(tot_finish_qnty);
			$('#tot_reject_qnty').val(tot_reject_qnty);
			$('#all_po_id').val( po_id_array );
			$('#order_nos').val( order_nos );
			$('#buyer_id').val( buyer_id_array );
			$('#number_of_roll').val( no_of_roll );
			$('#buyer_name').val( buyer_name_array );
			$('#distribution_method').val( $('#cbo_distribiution_method').val());

			parent.emailwindow.hide();
		}
		
		function roll_duplication_check(row_id)
		{
			var row_num=$('#tbl_list_search tr').length;
			var po_id=$('#txtPoId_'+row_id).val();
			var roll_no=$('#txtRoll_'+row_id).val();
			
			if(roll_no*1>0)
			{
				for(var j=1; j<=row_num; j++)
				{
					if(j==row_id)
					{
						continue;
					}
					else
					{
						var po_id_check=$('#txtPoId_'+j).val();
						var roll_no_check=$('#txtRoll_'+j).val();	
			
						if(po_id==po_id_check && roll_no==roll_no_check)
						{
							alert("Duplicate Roll No.");
							$('#txtRoll_'+row_id).val('');
							return;
						}
					}
				}
				
				var txtRollId=$('#txtRollId_'+row_id).val();
				var data=po_id+"**"+roll_no+"**"+txtRollId;
				var response=return_global_ajax_value( data, 'roll_duplication_check', '', 'knit_finish_fabric_receive_controller');
				var response=response.split("_");
				
				if(response[0]!=0)
				{
					var po_number=$('#tr_'+row_id).find('td:first').text();
					alert("This Roll Already Used. Duplicate Not Allowed");
					$('#txtRoll_'+row_id).val('');
					return;
				}
			}
		}
		
		function add_break_down_tr( i )
		{ 
			var cbo_distribiution_method=$('#cbo_distribiution_method').val();
			var isDisbled=$('#txtRoll_'+i).is(":disabled");
			
			if(cbo_distribiution_method==2 && isDisbled==false)
			{
				var row_num=$('#txt_tot_row').val();
				row_num++;
				
				var clone= $("#tr_"+i).clone();
				clone.attr({
					id: "tr_" + row_num,
				});
				
				clone.find("input,select").each(function(){
					  
				$(this).attr({ 
				  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ row_num },
				  'name': function(_, name) { return name },
				  'value': function(_, value) { return value }              
				});
				 
				}).end();
				
				$("#tr_"+i).after(clone);
				
				$('#txtOrginal_'+row_num).removeAttr("value").attr("value","0");
				$('#txtRoll_'+row_num).removeAttr("value").attr("value","");
				$('#txtfinishQnty_'+row_num).removeAttr("value").attr("value","");
				$('#txtrejectqnty_'+row_num).removeAttr("value").attr("value","");
				$('#txtRoll_'+row_num).removeAttr("onBlur").attr("onBlur","roll_duplication_check("+row_num+");");
				$('#txtRollId_'+row_num).removeAttr("value").attr("value","");
				$('#txtBarcodeNo_'+row_num).removeAttr("value").attr("value","");
					
				$('#increase_'+row_num).removeAttr("value").attr("value","+");
				$('#decrease_'+row_num).removeAttr("value").attr("value","-");
				$('#increase_'+row_num).removeAttr("onclick").attr("onclick","add_break_down_tr("+row_num+");");
				$('#decrease_'+row_num).removeAttr("onclick").attr("onclick","fn_deleteRow("+row_num+");");
				
				$('#txt_tot_row').val(row_num);
				set_all_onclick();
			}
		}
		
		function fn_deleteRow(rowNo) 
		{ 
			var txtOrginal=$('#txtOrginal_'+rowNo).val()*1;
			var txtRollId=$('#txtRollId_'+rowNo).val();
			var txt_deleted_id=$('#hide_deleted_id').val();
			var selected_id='';
			if(txtOrginal==0)
			{
				if(txtRollId!='')
				{
					if(txt_deleted_id=='') selected_id=txtRollId; else selected_id=txt_deleted_id+','+txtRollId;
					$('#hide_deleted_id').val( selected_id );
				}
				$("#tr_"+rowNo).remove();
			}
		}
		
    </script>

</head>
<body>
	
<form name="searchdescfrm"  id="searchdescfrm">
    <fieldset style="width:<? echo $width; ?>px;margin-left:5px">
   		<input type="hidden" name="save_string" id="save_string" class="text_boxes" value="">
        <input type="hidden" name="tot_finish_qnty" id="tot_finish_qnty" class="text_boxes" value="">
        <input type="hidden" name="tot_reject_qnty" id="tot_reject_qnty" class="text_boxes" value="">
        <input type="hidden" name="all_po_id" id="all_po_id" class="text_boxes" value="">
         <input type="hidden" name="order_nos" id="order_nos" class="text_boxes" value="">
         <input type="hidden" name="number_of_roll" id="number_of_roll" class="text_boxes" value="">
        <input type="hidden" name="buyer_id" id="buyer_id" class="text_boxes" value="">
        <input type="hidden" name="buyer_name" id="buyer_name" class="text_boxes" value="">
        <input type="hidden" name="distribution_method" id="distribution_method" class="text_boxes" value="">
        <input type="hidden" name="hide_deleted_id" id="hide_deleted_id" class="text_boxes" value="<? echo $txt_deleted_id; ?>">
        
<?  
	$req_qty_array=array();
	if($receive_basis==2)
	{
		$reqQnty = "select po_break_down_id, sum(fin_fab_qnty) as fabric_qty from wo_booking_dtls where status_active=1 and is_deleted=0 and booking_no='$txt_booking_no' group by po_break_down_id"; 
		$reqQnty_res = sql_select($reqQnty);
		foreach($reqQnty_res as $req_val)
		{
			$req_qty_array[$req_val[csf('po_break_down_id')]]=$req_val[csf('fabric_qty')];
		}
	}
	else if($receive_basis==9)
	{
		$prod_batch_booking_sql=sql_select("select booking_no from  pro_batch_create_mst where id='$txt_batch_id' and status_active=1 and is_deleted=0 group by booking_no");
		$batch_booking=$prod_batch_booking_sql[0][csf('booking_no')];	
		if($batch_booking!='')
		{	
			$reqQnty = "select po_break_down_id, sum(fin_fab_qnty) as fabric_qty from wo_booking_dtls where status_active=1 and is_deleted=0 and booking_no='$batch_booking' group by po_break_down_id"; 
			
			$reqQnty_res = sql_select($reqQnty);
			foreach($reqQnty_res as $req_val)
			{
				$req_qty_array[$req_val[csf('po_break_down_id')]]=$req_val[csf('fabric_qty')];
			}
		}
		if($db_type==0)
		{
			$all_batch_po_sql=sql_select("select group_concat(b.po_id) as po_id from  pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.booking_no='$batch_booking' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.booking_no");
		}
		else if($db_type==2)
		{
			$all_batch_po_sql=sql_select("select listagg(b.po_id,',') within group (order by b.po_id) as po_id from  pro_batch_create_mst a, pro_batch_create_dtls b where  a.id=b.mst_id and a.booking_no='$batch_booking' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.booking_no");
		}
		$batch_po_id=$all_batch_po_sql[0][csf('po_id')];
		
		$cumu_rec_qty=array();
		if($batch_po_id!='')
		{
			$sql_cuml="select po_breakdown_id, sum(quantity) as qnty from order_wise_pro_details where po_breakdown_id in ($batch_po_id) and entry_form=37 and status_active=1 and is_deleted=0 group by po_breakdown_id";
			
			$sql_result_cuml=sql_select($sql_cuml);
		}
		foreach($sql_result_cuml as $row)
		{
			$cumu_rec_qty[$row[csf('po_breakdown_id')]]=$row[csf('qnty')];
		}
	}  
	
	if($receive_basis==9)
	{
		$dispaly="";
	}
	else
	{
		$dispaly="style='display:none'";
	}
	      
	if($receive_basis==1 || $receive_basis==4 || $receive_basis==6 || $receive_basis==9)
	{
	?>
		<div id="search_div" style="margin-top:10px">
            <div style="width:<? echo $width; ?>px; margin-top:10px" align="center">
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="300" align="center">
                    <thead>
                        <th>Total Issue Qnty</th>
                        <th>Distribution Method</th>
                    </thead>
                    <tr class="general">
                        <td><input type="text" name="txt_prop_finish_qnty" id="txt_prop_finish_qnty" class="text_boxes_numeric" value="<? if($prev_distribution_method==1) echo $txt_production_qty; ?>" style="width:120px"  onBlur="distribute_qnty(document.getElementById('cbo_distribiution_method').value)" <? echo $disabled; ?>/></td>
                        <td>
                            <?
                                $distribiution_method=array(1=>"Proportionately",2=>"Manually");
                                echo create_drop_down( "cbo_distribiution_method", 160, $distribiution_method,"",0,"--Select--",$prev_distribution_method,"distribute_qnty(this.value);",$disable_drop_down );
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
            <div style="margin-left:10px; margin-top:10px">
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="<? echo $width-20; ?>">
                    <thead>
                        <th width="120">PO No</th>
                        <th width="80">Shipment Date</th>
                        <th width="80">PO Qnty</th>
                       	<?  
						if($receive_basis==9)
						{
							echo '<th width="80">Req. Qty</th>
                        	<th width="80">Cumu. Receive Qty</th>';
						}
						?>
                        <th>Finish Qnty</th>
                        <th width="80">Reject Qnty</th>
                        <?
                        if($roll_maintained==1)
                        {
                        ?>
                            <th width="60">Roll</th>
                            <th width="80">Barcode No.</th>
                            <th width="65"></th>
                        <?
                        }
                        ?>
                    </thead>
                </table>
				<div style="width:<? echo $width; ?>px; max-height:280px; overflow-y:scroll" id="list_container" align="left"> 
					<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="<? echo $width-20; ?>" id="tbl_list_search">  
                		<?
						$i=1; $tot_po_qnty=0; $po_array=array(); $po_data_array=array();
						if($roll_maintained==1)
						{
							if($save_data!="")
							{
								if($hidden_order_id!="")
								{
									$po_sql="select b.id, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs, b.pub_shipment_date, a.buyer_name from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in ($hidden_order_id)";
									$nameArray=sql_select($po_sql);
									foreach($nameArray as $row)
									{
										$po_data_array[$row[csf('id')]]['po_no']=$row[csf('po_number')];
										$po_data_array[$row[csf('id')]]['qty']=$row[csf('po_qnty_in_pcs')];
										$po_data_array[$row[csf('id')]]['date']=$row[csf('pub_shipment_date')];
										$po_data_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
									}
								}	
										 
								$explSaveData = explode(",",$save_data);
								foreach($explSaveData as $val)
								{
									$order_data = explode("**",$val);
									$order_id=$order_data[0];
									$fin_qty=$order_data[1];
									$roll_no=$order_data[2];
									$roll_id=$order_data[3];
									$barcode_no=$order_data[4];
									$reject_qnty=$order_data[5]; 		
	
									if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
									
									if(!(in_array($order_id,$po_array)))
									{
										$tot_po_qnty+=$po_data_array[$order_id]['qty'];
										$orginal_val=1;
										$po_array[]=$order_id;
									}
									else
									{
										$orginal_val=0;
									}
								?>
									<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
										<td width="120">
											<p><? echo $po_data_array[$order_id]['po_no']; ?></p>
											<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $order_id; ?>">
											<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $po_data_array[$order_id]['po_no']; ?>">
											<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $po_data_array[$order_id]['buyer']; ?>">
											<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$po_data_array[$order_id]['buyer']];?>">
											<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
											<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
										</td>
										<td width="80" align="center"><? echo change_date_format($po_data_array[$order_id]['date']); ?></td>
										<td width="80" align="right">
											<? echo $po_data_array[$order_id]['qty']; ?>
											<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_data_array[$order_id]['qty']; ?>">
										</td>
										<?  
										if($receive_basis==9)
										{
										?>
											<td width="80" align="right">
												<? echo number_format($req_qty_array[$order_id],2,'.',''); ?>
											</td>
											<td width="80" align="right">
												<? echo number_format($cumu_rec_qty[$order_id],2,'.',''); $cumul_balance=$req_qty_array[$order_id]-$cumu_rec_qty[$order_id]; ?>
											</td>
										<?
										}
										?>
										<td align="center">
											<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumul_balance,2,'.',''); ?>" value="<? echo $fin_qty; ?>"/>
										</td>
                                        <td align="center" width="80">
											<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px" value="<? echo $reject_qnty; ?>"/>
										</td>	
										<td width="60" align="center">
											<input type="text" name="txtRoll[]" id="txtRoll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px" value="<? if($roll_no!=0) echo $roll_no; ?>" <? echo $disable; ?> placeholder="<? echo $roll_arr[$order_id]+1; ?>" onBlur="roll_duplication_check(<? echo $i; ?>);" />
										</td>
										<td width="80"><input type="text" name="txtBarcodeNo[]" id="txtBarcodeNo_<? echo $i; ?>" class="text_boxes_numeric" style="width:65px" value="<? echo $barcode_no; ?>" disabled/></td>
										<td width="65">
											<input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr( <? echo $i; ?> )" />
											<input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);" />
										</td>				
									</tr>
								<? 
								$i++; 
								} 
							}
							else
							{
								if($hidden_order_id!="")
								{
									$po_sql="select b.id, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs, b.pub_shipment_date, a.buyer_name from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in ($hidden_order_id)";
								}				 
								//echo $po_sql; 
								$po_data_array=array();					
								$explSaveData = explode(",",$save_data);
								foreach($explSaveData as $val)
								{
									$finQnty = explode("**",$val);
									$po_data_array[$finQnty[0]]=$finQnty[1];		
								}
								
								$nameArray=sql_select($po_sql);
								foreach($nameArray as $row)
								{  
									if ($i%2==0)  
										$bgcolor="#E9F3FF";
									else
										$bgcolor="#FFFFFF";
										
									$tot_po_qnty+=$row[csf('po_qnty_in_pcs')];
									$qnty = $po_data_array[$row[csf('id')]];
									$orginal_val=1;
								?>
									<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
										<td width="120">
											<p><? echo $row[csf('po_number')]; ?></p>
											<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>">
											<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
											<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
											<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$row[csf('buyer_name')]];?>">
											<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
											<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
										</td>
										<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
										<td width="80" align="right">
											<? echo $row[csf('po_qnty_in_pcs')]; ?>
											<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $row[csf('po_qnty_in_pcs')]; ?>">
										</td>
										<?  
										if($receive_basis==9)
										{
										?>
											<td width="80" align="right">
												<? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?>
											</td>
											<td width="80" align="right">
												<? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); $cumul_balance=$req_qty_array[$row[csf('id')]]-$cumu_rec_qty[$row[csf('id')]]; ?>
											</td>
										<?
										}
										?>
										<td align="center">
											<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumul_balance,2,'.',''); ?>" value="<? echo $qnty; ?>"/>
										</td>
                                        <td align="center" width="80">
											<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px" />
										</td>	
										<td width="60" align="center">
											<input type="text" name="txtRoll[]" id="txtRoll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px" value="<? if($roll_no!=0) echo $roll_no; ?>" <? echo $disable; ?> placeholder="<? echo $roll_arr[$order_id]+1; ?>" onBlur="roll_duplication_check(<? echo $i; ?>);" />
										</td>
										<td width="80"><input type="text" name="txtBarcodeNo[]" id="txtBarcodeNo_<? echo $i; ?>" class="text_boxes_numeric" style="width:65px" value="<? echo $barcode_no; ?>" disabled/></td>
										<td width="65">
											<input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr( <? echo $i; ?> )" />
											<input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);" />
										</td>
									</tr>
								<? 
								$i++; 
								} 
							}
						}
						else
						{
							if($hidden_order_id!="")
							{
								$po_sql="select b.id, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs, b.pub_shipment_date, a.buyer_name from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in ($hidden_order_id)";
							}				 
							//echo $po_sql; 
							$po_data_array=array();					
							$explSaveData = explode(",",$save_data);
							foreach($explSaveData as $val)
							{
								$finQnty = explode("**",$val);
								$po_data_array[$finQnty[0]]['qnty']=$finQnty[1];
								$po_data_array[$finQnty[0]]['reject_qnty']=$finQnty[5];		
							}
							
							$nameArray=sql_select($po_sql);
							foreach($nameArray as $row)
							{  
								if ($i%2==0)  
									$bgcolor="#E9F3FF";
								else
									$bgcolor="#FFFFFF";
									
								$tot_po_qnty+=$row[csf('po_qnty_in_pcs')];
								$qnty = $po_data_array[$row[csf('id')]]['qnty'];
								$reject_qnty = $po_data_array[$row[csf('id')]]['reject_qnty'];
								$orginal_val=1;
							?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
									<td width="120">
										<p><? echo $row[csf('po_number')]; ?></p>
										<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>">
										<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
										<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
										<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$row[csf('buyer_name')]];?>">
										<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
										<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
									</td>
									<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
									<td width="80" align="right">
										<? echo $row[csf('po_qnty_in_pcs')]; ?>
										<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $row[csf('po_qnty_in_pcs')]; ?>">
									</td>
									<?  
									if($receive_basis==9)
									{
									?>
										<td width="80" align="right">
											<? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?>
										</td>
										<td width="80" align="right">
											<? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); $cumul_balance=$req_qty_array[$row[csf('id')]]-$cumu_rec_qty[$row[csf('id')]]; ?>
										</td>
									<?
									}
									?>
									<td align="center">
										<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumul_balance,2,'.',''); ?>" value="<? echo $qnty; ?>"/>
									</td>
                                    <td align="center" width="80">
										<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:70px"  value="<? echo $reject_qnty; ?>"/>
									</td>	
								</tr>
							<? 
							$i++; 
							}  
						}
						?>
                        <input type="hidden" name="tot_po_qnty" id="tot_po_qnty" class="text_boxes" value="<? echo $tot_po_qnty; ?>">
                        <input type="hidden" name="txt_tot_row" id="txt_tot_row" class="text_boxes" value="<? echo $i-1; ?>">
                    </table> 
				</div>
                <table width="<? echo $width; ?>" id="table_id">
                     <tr>
                        <td align="center" >
                            <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                        </td>
                    </tr>
                </table>
            </div>
       </div>     
	<?
	}
	else
	{
	?>
		<div style="width:<? echo $width; ?>px; margin-top:10px" align="center">
			<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="300" align="center">
				<thead>
					<th>Total Issue Qnty</th>
					<th>Distribution Method</th>
				</thead>
				<tr class="general">
                    <td><input type="text" name="txt_prop_finish_qnty" id="txt_prop_finish_qnty" class="text_boxes_numeric" value="<? if($prev_distribution_method==1) echo $txt_production_qty; ?>" style="width:120px" onBlur="distribute_qnty(document.getElementById('cbo_distribiution_method').value)" <? echo $disabled; ?> /></td>
                    <td>
                        <?
                            $distribiution_method=array(1=>"Proportionately",2=>"Manually");
                            echo create_drop_down("cbo_distribiution_method", 160, $distribiution_method,"",0,"--Select--",$prev_distribution_method,"distribute_qnty(this.value);",$disable_drop_down);
                        ?>
                    </td>
                </tr>
			</table>
		</div>
		<div style="margin-left:10px; margin-top:10px">
        	<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="<? echo $width-20; ?>">
				<thead>
               		<th width="120">PO No</th>
                    <th width="80">Shipment Date</th>
                    <th width="80">PO Qnty</th>
                    <th width="80">Req. Qnty</th>
                    <th width="80">Cumu. Recv. Qty</th>
                    <th>Finish Qnty</th>
                    <th width="80">Reject Qnty</th>
                    <?
					if($roll_maintained==1)
					{
					?>
						<th width="60">Roll</th>
						<th width="80">Barcode No.</th>
						<th width="65"></th>
					<?
					}
					?>
				</thead>
			</table>
			<div style="width:<? echo $width; ?>px; max-height:280px; overflow-y:scroll" id="list_container" align="left"> 
				<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="<? echo $width-20; ?>" id="tbl_list_search"> 
					<? 
					$i=1; $tot_po_qnty=0; $po_data_array=array(); $cumu_rec_qty=array(); $po_array=array();
					$sql_cuml="select po_breakdown_id, sum(quantity) as qnty from order_wise_pro_details where entry_form=37 and status_active=1 and is_deleted=0 group by po_breakdown_id";
					$sql_result_cuml=sql_select($sql_cuml);
					foreach($sql_result_cuml as $row)
					{
						$cumu_rec_qty[$row[csf('po_breakdown_id')]]=$row[csf('qnty')];
					}
					
					if($roll_maintained==1)
					{
						if($save_data!="")
						{
							$po_sql="select a.buyer_name, b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date from wo_po_details_master a, wo_booking_dtls c, wo_po_break_down b where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.booking_no='$txt_booking_no' group by b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date, a.buyer_name";
							$nameArray=sql_select($po_sql);
							foreach($nameArray as $row)
							{
								$po_data_array[$row[csf('id')]]['po_no']=$row[csf('po_number')];
								$po_data_array[$row[csf('id')]]['qty']=$row[csf('total_set_qnty')]*$row[csf('po_quantity')];
								$po_data_array[$row[csf('id')]]['date']=$row[csf('pub_shipment_date')];
								$po_data_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
							}
							
							$explSaveData = explode(",",$save_data);
							foreach($explSaveData as $val)
							{
								$order_data = explode("**",$val);
								$order_id=$order_data[0];
								$fin_qty=$order_data[1];
								$roll_no=$order_data[2];
								$roll_id=$order_data[3];
								$barcode_no=$order_data[4];
								$reject_qnty=$order_data[5]; 		

								if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								
								if(!(in_array($order_id,$po_array)))
								{
									$tot_po_qnty+=$po_data_array[$order_id]['qty'];
									$orginal_val=1;
									$po_array[]=$order_id;
								}
								else
								{
									$orginal_val=0;
								}
							?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
									<td width="120">
										<p><? echo $po_data_array[$order_id]['po_no']; ?></p>
										<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $order_id; ?>">
										<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $po_data_array[$order_id]['po_no']; ?>">
										<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $po_data_array[$order_id]['buyer']; ?>">
										<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$po_data_array[$order_id]['buyer']];?>">
										<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
										<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
									</td>
									<td width="80" align="center"><? echo change_date_format($po_data_array[$order_id]['date']); ?></td>
									<td width="80" align="right">
										<? echo $po_data_array[$order_id]['qty']; ?>
										<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_data_array[$order_id]['qty']; ?>">
									</td>
									<td width="80" align="right"><? echo number_format($req_qty_array[$order_id],2,'.',''); ?></td>
									<td width="80" align="right"><? echo number_format($cumu_rec_qty[$order_id],2,'.',''); ?></td>
									<td align="center">
										<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumul_balance,2,'.',''); ?>" value="<? echo $fin_qty; ?>"/>
									</td>
                                    <td align="center" width="80">
										<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px" value="<? echo $reject_qnty; ?>"/>
									</td>	
									<td width="60" align="center">
										<input type="text" name="txtRoll[]" id="txtRoll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px" value="<? if($roll_no!=0) echo $roll_no; ?>" <? echo $disable; ?> placeholder="<? echo $roll_arr[$order_id]+1; ?>" onBlur="roll_duplication_check(<? echo $i; ?>);" />
									</td>
									<td width="80"><input type="text" name="txtBarcodeNo[]" id="txtBarcodeNo_<? echo $i; ?>" class="text_boxes_numeric" style="width:65px" value="<? echo $barcode_no; ?>" disabled/></td>
									<td width="65">
										<input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr( <? echo $i; ?> )" />
										<input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);" />
									</td>				
								</tr>
							<? 
							$i++; 
							} 
							
							foreach($po_data_array as $order_id=>$val)
							{
								if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
								$orginal_val=1;
								if(!(in_array($order_id,$po_array)))
								{
									$tot_po_qnty+=$val['qty'];
									$orginal_val=1;
								?>
									<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
										<td width="120">
											<p><? echo $po_data_array[$order_id]['po_no']; ?></p>
											<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $order_id; ?>">
											<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $val['po_no']; ?>">
											<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $val['buyer']; ?>">
											<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$val['buyer']];?>">
											<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
											<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
										</td>
										<td width="80" align="center"><? echo change_date_format($val['date']); ?></td>
										<td width="80" align="right">
											<? echo $val['qty']; ?>
											<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $val['qty']; ?>">
										</td>
										<td width="80" align="right"><? echo number_format($req_qty_array[$order_id],2,'.',''); ?></td>
										<td width="80" align="right"><? echo number_format($cumu_rec_qty[$order_id],2,'.',''); ?></td>
										<td align="center">
											<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumul_balance,2,'.',''); ?>" value="<? echo $fin_qty; ?>"/>
										</td>
                                        <td align="center" width="80">
											<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px" />
										</td>	
										<td width="60" align="center">
											<input type="text" name="txtRoll[]" id="txtRoll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px" value="<? if($roll_no!=0) echo $roll_no; ?>" <? echo $disable; ?> placeholder="<? echo $roll_arr[$order_id]+1; ?>" onBlur="roll_duplication_check(<? echo $i; ?>);" />
										</td>
										<td width="80"><input type="text" name="txtBarcodeNo[]" id="txtBarcodeNo_<? echo $i; ?>" class="text_boxes_numeric" style="width:65px" value="<? echo $barcode_no; ?>" disabled/></td>
										<td width="65">
											<input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr( <? echo $i; ?> )" />
											<input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);" />
										</td>				
									</tr>
								<? 
									$i++; 
								}
							}
						}
						else
						{
							$po_sql="select a.buyer_name, b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date from wo_po_details_master a, wo_booking_dtls c, wo_po_break_down b where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.booking_no='$txt_booking_no' group by b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date, a.buyer_name";
							
							//echo $po_sql;
							$explSaveData = explode(",",$save_data);
							foreach($explSaveData as $val)
							{
								$finQnty = explode("**",$val);
								$po_data_array[$finQnty[0]]['qnty']=$finQnty[1];
								$po_data_array[$finQnty[0]]['reject_qnty']=$finQnty[5];		
							}
							$nameArray=sql_select($po_sql);
							foreach($nameArray as $row)
							{  
								if ($i%2==0)  
									$bgcolor="#E9F3FF";
								else
									$bgcolor="#FFFFFF";
									
								$po_qnty_in_pcs=$row[csf('po_quantity')]*$row[csf('total_set_qnty')];
								$tot_po_qnty+=$po_qnty_in_pcs;
								$qnty = $po_data_array[$row[csf('id')]]['qnty'];
								$reject_qnty = $po_data_array[$row[csf('id')]]['reject_qnty'];
								$cumu_balance=$req_qty_array[$row[csf('id')]]-$cumu_rec_qty[$row[csf('id')]];
								
							 ?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
									<td width="120">
										<p><? echo $row[csf('po_number')]; ?></p>
										<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>"> 
										<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
										<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
										<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$row[csf('buyer_name')]];?>">
										
										<input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="<? echo $roll_id; ?>">
										<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="<? echo $orginal_val; ?>">
									</td>
									<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
									<td width="80" align="right">
										<? echo $po_qnty_in_pcs; ?>
										<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_qnty_in_pcs; ?>">
									</td>
									<td width="80" align="right"><? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?></td>
									<td width="80" align="right"><? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); ?></td>
									<td align="center">
										<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumu_balance,2,'.',''); ?>" value="<? echo $qnty;?>"/>
									</td>
                                    <td align="center" width="80">
										<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px"  value="<? echo $reject_qnty;?>" />
									</td>
									<td width="60" align="center">
										<input type="text" name="txtRoll[]" id="txtRoll_<? echo $i; ?>" class="text_boxes_numeric" style="width:50px" value="<? if($roll_no!=0) echo $roll_no; ?>" <? echo $disable; ?> placeholder="<? echo $roll_arr[$order_id]+1; ?>" onBlur="roll_duplication_check(<? echo $i; ?>);" />
									</td>
									<td width="80"><input type="text" name="txtBarcodeNo[]" id="txtBarcodeNo_<? echo $i; ?>" class="text_boxes_numeric" style="width:65px" value="<? echo $barcode_no; ?>" disabled/></td>
									<td width="65">
										<input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr( <? echo $i; ?> )" />
										<input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);" />
									</td>	
								</tr>
							<? 
							$i++; 
							} 	
						}
					}
					else
					{
						$po_sql="select a.buyer_name, b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date from wo_po_details_master a, wo_booking_dtls c, wo_po_break_down b where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.booking_no='$txt_booking_no' group by b.id, b.po_number, a.total_set_qnty, b.po_quantity, b.pub_shipment_date, a.buyer_name";
						
						//echo $po_sql;
						$explSaveData = explode(",",$save_data);
						foreach($explSaveData as $val)
						{
							$finQnty = explode("**",$val);
							$po_data_array[$finQnty[0]]['qnty']=$finQnty[1];
							$po_data_array[$finQnty[0]]['reject_qnty']=$finQnty[1];		
						}
						$nameArray=sql_select($po_sql);
						foreach($nameArray as $row)
						{  
							if ($i%2==0)  
								$bgcolor="#E9F3FF";
							else
								$bgcolor="#FFFFFF";
								
							$po_qnty_in_pcs=$row[csf('po_quantity')]*$row[csf('total_set_qnty')];
							$tot_po_qnty+=$po_qnty_in_pcs;
							$qnty = $po_data_array[$row[csf('id')]]['qnty'];
							$reject_qnty = $po_data_array[$row[csf('id')]]['reject_qnty'];
							$cumu_balance=$req_qty_array[$row[csf('id')]]-$cumu_rec_qty[$row[csf('id')]];
							
						 ?>
							<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
								<td width="120">
									<p><? echo $row[csf('po_number')]; ?></p>
									<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>"> 
									<input type="hidden" name="txtPoNo[]" id="txtPoNo_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
									<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
									<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$row[csf('buyer_name')]];?>">
                                    <input type="hidden" name="txtRollId[]" id="txtRollId_<? echo $i; ?>" value="">
									<input type="hidden" name="txtOrginal[]" id="txtOrginal_<? echo $i; ?>" value="">
								</td>
								<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
								<td width="80" align="right">
									<? echo $po_qnty_in_pcs; ?>
									<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_qnty_in_pcs; ?>">
								</td>
								<td width="80" align="right"><? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?></td>
								<td width="80" align="right"><? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); ?></td>
								<td align="center">
									<input type="text" name="txtfinishQnty[]" id="txtfinishQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" placeholder="<? echo number_format($cumu_balance,2,'.',''); ?>" value="<? echo $qnty;?>"/>
								</td>
                                <td align="center" width="80">
									<input type="text" name="txtrejectqnty[]" id="txtrejectqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:75px" value="<? echo $reject_qnty;?>" />
								</td>	
							</tr>
						<? 
						$i++; 
						} 	
					}
					?>
					<input type="hidden" name="tot_po_qnty" id="tot_po_qnty" class="text_boxes" value="<? echo $tot_po_qnty; ?>">
                    <input type="hidden" name="txt_tot_row" id="txt_tot_row" class="text_boxes" value="<? echo $i-1; ?>">
 				</table>
			</div>
			<table width="<? echo $width; ?>" id="table_id">
				 <tr>
					<td align="center" >
						<input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
					</td>
				</tr>
			</table>
		</div>
	<?	
	}
	?>
    </fieldset>
</form>
        
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=='show_fabric_desc_listview')
{
	$data=explode("**",$data);
	$booking_pi_production_no=$data[0];
	$is_sample=$data[1];
	$receive_basis=$data[2];
	
	$batch_arr=return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	
	$composition_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	if(count($data_array)>0)
	{
		foreach( $data_array as $row )
		{
			if(array_key_exists($row[csf('id')],$composition_arr))
			{
				$composition_arr[$row[csf('id')]]=$composition_arr[$row[csf('id')]]." ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
			}
			else
			{
				$composition_arr[$row[csf('id')]]=$row[csf('construction')].", ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
			}
		}
	}
	
	if($receive_basis==1)
	{
		$sql="select determination_id, '' as body_part_id, gsm as gsm_weight, dia_width, sum(quantity) as qnty from com_pi_item_details where pi_id='$booking_pi_production_no' and status_active=1 and is_deleted=0 group by determination_id, gsm, dia_width";
	}
	else if($receive_basis==2)
	{
		if($is_sample==0)
		{
			$sql="select b.lib_yarn_count_deter_id as determination_id, b.body_part_id, b.gsm_weight, a.dia_width, sum(a.grey_fab_qnty) as qnty from wo_booking_dtls a, wo_pre_cost_fabric_cost_dtls b where a.pre_cost_fabric_cost_dtls_id=b.id and a.booking_no='$booking_pi_production_no' and a.job_no=b.job_no and a.status_active=1 and a.is_deleted=0 group by b.lib_yarn_count_deter_id, b.body_part_id, b.gsm_weight, a.dia_width";
		}
		else
		{
			$sql="select lib_yarn_count_deter_id as determination_id, body_part as body_part_id, gsm_weight, dia_width, construction, composition, sum(grey_fabric) as qnty from wo_non_ord_samp_booking_dtls where booking_no='$booking_pi_production_no' and status_active=1 and is_deleted=0 group by lib_yarn_count_deter_id, body_part, gsm_weight, dia_width, construction, composition";
		}
	}
	else
	{
		$cons_comps_arr = return_library_array("select id, item_description from product_details_master where item_category_id=2","id","item_description");
		$sql="select id, prod_id, batch_id, fabric_description_id as determination_id, body_part_id, gsm as gsm_weight, width as dia_width, receive_qnty as qnty,dia_width_type from pro_finish_fabric_rcv_dtls where mst_id='$booking_pi_production_no' and status_active=1 and is_deleted=0";
	}
	$data_array=sql_select($sql);
	
	if($receive_basis==9)
	{
		$dispaly="";
	}
	else
	{
		$dispaly="style='display:none'";
	}
	
	?>
    <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="400">
        <thead>
            <th width="30">SL</th>
            <th width="70" <? echo $dispaly; ?>>Batch</th>
            <th>Fabric Description</th>
            <th width="70" <? echo $dispaly; ?>>Dia/ W. Type</th>
            <th width="70">Qnty</th>
        </thead>
        <tbody>
            <? 
            $i=1;
            foreach($data_array as $row)
            {  
                if ($i%2==0)  
                    $bgcolor="#E9F3FF";
                else
                    $bgcolor="#FFFFFF";
				
				$fabric_desc='';
				if($receive_basis!=1)
				{
					$fabric_desc=$body_part[$row[csf('body_part_id')]].", ";
				}
				
				if($receive_basis==2 && $is_sample==1 && ($row[csf('determination_id')]==0 || $row[csf('determination_id')]==""))
				{
					$fabric_desc.=$row[csf('construction')].", ".$row[csf('composition')].", ".$row[csf('gsm_weight')];
				}
				else if($receive_basis==9)
				{
					if($row[csf('determination_id')]==0 || $row[csf('determination_id')]=="")
					{
						$fabric_desc.=$cons_comps_arr[$row[csf('prod_id')]].", ".$row[csf('gsm_weight')];
					}
					else
					{
						$fabric_desc.=$composition_arr[$row[csf('determination_id')]].", ".$row[csf('gsm_weight')];
					}
				}
				else
				{
					$fabric_desc.=$composition_arr[$row[csf('determination_id')]].", ".$row[csf('gsm_weight')];
				}
				
				if($row[csf('dia_width')]!="")
				{
					$fabric_desc.=", ".$row[csf('dia_width')];	
				}
				
				if($receive_basis==9)
				{
					$data=$row[csf('id')];
				}
				else
				{
					if($receive_basis==2 && $is_sample==1 && ($row[csf('determination_id')]==0 || $row[csf('determination_id')]==""))
					{
						$cons_comp=$row[csf('construction')].", ".$row[csf('composition')];
						$data=$row[csf('body_part_id')]."**".$cons_comp."**".$row[csf('gsm_weight')]."**".$row[csf('dia_width')]."**".$row[csf('determination_id')];
					}
					else
					{
						$data=$row[csf('body_part_id')]."**".$composition_arr[$row[csf('determination_id')]]."**".$row[csf('gsm_weight')]."**".$row[csf('dia_width')]."**".$row[csf('determination_id')];
					}
				}
             ?>
                <tr bgcolor="<? echo $bgcolor; ?>" onClick='set_form_data("<? echo $data; ?>")' style="cursor:pointer" >
                    <td><? echo $i; ?></td>
                    <td <? echo $dispaly; ?>><? if($receive_basis==9) echo $batch_arr[$row[csf('batch_id')]]; ?></td>
                    <td><? echo $fabric_desc; ?></td>
                    <td <? echo $dispaly; ?>><? if($receive_basis==9) echo $fabric_typee[$row[csf('dia_width_type')]]; ?></td>
                    <td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
                </tr>
            <? 
            $i++; 
            } 
            ?>
        </tbody>
    </table>
<?
exit();
}

if($action=='populate_data_from_production')
{
	$data=explode("**",$data);
	$id=$data[0];
	$roll_maintained=$data[1];
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	$data_array=sql_select("select id, trans_id, prod_id, batch_id, body_part_id, fabric_description_id, gsm, width, color_id, receive_qnty, reject_qty, no_of_roll, machine_no_id, rack_no, shelf_no, order_id, buyer_id,dia_width_type from pro_finish_fabric_rcv_dtls where id='$id'");
	foreach($data_array as $row)
	{ 
		$buyer_name='';
		$buyer=explode(",",$row[csf('buyer_id')]);
		foreach($buyer as $val )
		{
			if($buyer_name=='') $buyer_name=$buyer_arr[$val]; else $buyer_name.=",".$buyer_arr[$val];
		}
		
		$booking_without_order=return_field_value("booking_without_order","pro_batch_create_mst","id=".$row[csf("batch_id")]."");
		if($booking_without_order==1)
		{
			echo "$('#txt_production_qty').removeAttr('readonly','readonly');\n";
			echo "$('#txt_production_qty').removeAttr('onClick','onClick');\n";	
			echo "$('#txt_production_qty').removeAttr('placeholder','placeholder');\n";		
		}
		else
		{
			echo "$('#txt_production_qty').attr('readonly','readonly');\n";
			echo "$('#txt_production_qty').attr('onClick','openmypage_po();');\n";	
			echo "$('#txt_production_qty').attr('placeholder','Single Click');\n";	
		}
		
		$comp='';
		if($row[csf('fabric_description_id')]==0 || $row[csf('fabric_description_id')]=="")
		{
			$comp = return_field_value("item_description","product_details_master","id=".$row[csf('prod_id')]);
		}
		else
		{
			$determination_sql=sql_select("select a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id and a.id=".$row[csf('fabric_description_id')]);
					
			if($determination_sql[0][csf('construction')]!="")
			{
				$comp=$determination_sql[0][csf('construction')].", ";
			}
			
			foreach( $determination_sql as $d_row )
			{
				$comp.=$composition[$d_row[csf('copmposition_id')]]." ".$d_row[csf('percent')]."% ";
			}
		}
		if($row[csf("order_id")]!="")
		{
			if($db_type==0)
			{
				$order_nos=return_field_value("group_concat(po_number)","wo_po_break_down","id in(".$row[csf("order_id")].")");
			}
			else
			{
				$order_nos=return_field_value("LISTAGG(cast(po_number as varchar2(4000)),',') WITHIN GROUP (ORDER BY id) as po_number","wo_po_break_down","id in(".$row[csf("order_id")].")","po_number");	
			}
		}
		
		echo "document.getElementById('txt_batch_id').value 				= '".$row[csf("batch_id")]."';\n";
		echo "document.getElementById('txt_batch_no').value 				= '".$batch_arr[$row[csf("batch_id")]]."';\n";
		echo "document.getElementById('cbo_body_part').value 				= '".$row[csf("body_part_id")]."';\n";
		echo "document.getElementById('txt_fabric_desc').value 				= '".$comp."';\n";
		echo "document.getElementById('fabric_desc_id').value 				= '".$row[csf("fabric_description_id")]."';\n";
		echo "document.getElementById('txt_color').value 					= '".$color_arr[$row[csf("color_id")]]."';\n";
		echo "document.getElementById('txt_gsm').value 						= '".$row[csf("gsm")]."';\n";
		echo "document.getElementById('txt_dia_width').value 				= '".$row[csf("width")]."';\n";
		echo "document.getElementById('product_id').value 					= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('txt_production_qty').value 			= '".$row[csf("receive_qnty")]."';\n";
		echo "document.getElementById('txt_reject_qty').value 				= '".$row[csf("reject_qty")]."';\n";
		echo "document.getElementById('txt_no_of_roll').value 				= '".$row[csf("no_of_roll")]."';\n";
		echo "document.getElementById('buyer_name').value 					= '".$buyer_name."';\n";
		echo "document.getElementById('buyer_id').value 					= '".$row[csf("buyer_id")]."';\n";
		echo "document.getElementById('cbo_machine_name').value 			= '".$row[csf("machine_no_id")]."';\n";
		echo "document.getElementById('txt_rack').value 					= '".$row[csf("rack_no")]."';\n";
		echo "document.getElementById('txt_shelf').value 					= '".$row[csf("shelf_no")]."';\n";
		echo "document.getElementById('all_po_id').value 					= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('hidden_order_id').value 				= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('cbo_dia_width_type').value 			= '".$row[csf("dia_width_type")]."';\n";
		echo "document.getElementById('txt_order_no').value 				= '".$order_nos."';\n";
		//echo "document.getElementById('finish_production_dtls_id').value 	= '".$row[csf("id")]."';\n";
		
		$save_string=''; 
		$dataPoArray=sql_select("select po_breakdown_id, quantity from order_wise_pro_details where dtls_id='$id' and entry_form=7 and status_active=1 and is_deleted=0");
		foreach($dataPoArray as $row_po)
		{ 
			if($save_string=="")
			{
				$save_string=$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")];
			}
			else
			{
				$save_string.=",".$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")];
			}
		}
		
		/*if($roll_maintained==1)
		{
			$data_roll_array=sql_select("select id, po_breakdown_id, qnty,roll_no from pro_roll_details where dtls_id='$id' and entry_form=4 and status_active=1 and is_deleted=0");
			foreach($data_roll_array as $row_roll)
			{ 
				if($save_string=="")
				{
					$save_string=$row_roll[csf("po_breakdown_id")]."**".$row_roll[csf("qnty")]."**".$row_roll[csf("roll_no")];
				}
				else
				{
					$save_string.=",".$row_roll[csf("po_breakdown_id")]."**".$row_roll[csf("qnty")]."**".$row_roll[csf("roll_no")];
				}
			}
		}
		else
		{
			$data_po_array=sql_select("select po_breakdown_id, quantity from order_wise_pro_details where dtls_id='$id' and entry_form=7 and status_active=1 and is_deleted=0");
			foreach($data_po_array as $row_po)
			{ 
				if($save_string=="")
				{
					$save_string=$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")];
				}
				else
				{
					$save_string.=",".$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")];
				}
			}
		}*/
		
		echo "document.getElementById('save_data').value 				= '".$save_string."';\n";
		exit();
	}
}

if ($action=="fabricDescription_popup")
{
	echo load_html_head_contents("Fabric Description Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
		
		$(document).ready(function(e) {
            setFilterGrid('tbl_list_search',-1);
        });
		
		function js_set_value(comp,gsm,detarmination_id)
		{
			$('#hidden_desc_no').val(comp);
			$('#hidden_gsm').val(gsm);
			$('#fabric_desc_id').val(detarmination_id);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:520px;margin-left:10px">
            <input type="hidden" name="hidden_desc_no" id="hidden_desc_no" class="text_boxes" value="">  
            <input type="hidden" name="hidden_gsm" id="hidden_gsm" class="text_boxes" value=""> 
            <input type="hidden" name="hidden_dia_width" id="hidden_dia_width" class="text_boxes" value="">  
            <input type="hidden" name="fabric_desc_id" id="fabric_desc_id" class="text_boxes" value="">  
            
            <div style="margin-left:10px; margin-top:10px">
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="480">
                    <thead>
                        <th width="40">SL</th>
                        <th width="120">Construction</th>
                        <th>Composition</th>
                        <th width="100">GSM/Weight</th>
                    </thead>
                </table>
                <div style="width:500px; max-height:300px; overflow-y:scroll" id="list_container" align="left"> 
                    <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="480" id="tbl_list_search">  
                        <? 
                        $i=1;
						$composition_arr=array();
						$compositionData=sql_select("select mst_id, copmposition_id, percent from lib_yarn_count_determina_dtls where status_active=1 and is_deleted=0");
						foreach( $compositionData as $row )
						{
							$composition_arr[$row[csf('mst_id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
						}
						
						$data_array=sql_select("select id, construction, gsm_weight from lib_yarn_count_determina_mst where fab_nature_id=2 and status_active=1 and is_deleted=0"); 
                        foreach($data_array as $row)
                        {  
                            if ($i%2==0)  
                                $bgcolor="#E9F3FF";
                            else
                                $bgcolor="#FFFFFF";
							
                            /*$construction=$row[csf('construction')]; $comp='';
                            $determ_sql=sql_select("select copmposition_id, percent from lib_yarn_count_determina_dtls where mst_id=".$row[csf('id')]." and status_active=1 and is_deleted=0");
                            foreach( $determ_sql as $d_row )
                            {
                                $comp.=$composition[$d_row[csf('copmposition_id')]]." ".$d_row[csf('percent')]."% ";
                            }
							$cons_comp=$construction.", ".$comp;*/
							
							$construction=$row[csf('construction')];
							$comp=$composition_arr[$row[csf('id')]];
							$cons_comp=$construction.", ".$comp;
                         ?>
                            <tr bgcolor="<? echo $bgcolor; ?>" onClick="js_set_value('<? echo $cons_comp; ?>','<? echo $row[csf('gsm_weight')]; ?>','<? echo $row[csf('id')]; ?>')" style="cursor:pointer" >
                                <td width="40"><? echo $i; ?></td>
                                <td width="120"><p><? echo $construction; ?></p></td>
                                <td><p><? echo $comp; ?></p></td>
                                <td width="100"><? echo $row[csf('gsm_weight')]; ?></td>
                            </tr>
                        <? 
                        $i++; 
                        } 
                        ?>
                    </table>
                </div> 
            </div>
		</fieldset>
	</form>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	$variable_set_invent=return_field_value("user_given_code_status","variable_settings_inventory","company_name=$cbo_company_id and variable_list=19 and item_category_id=2","user_given_code_status");
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	if ($operation==0)  // Insert Here
	{ 
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		//---------------Check Receive control on Gate Entry according to variable settings inventory---------------------------//
		if($variable_set_invent==1)
		{
			$challan_no=str_replace("'","",$txt_challan_no);
			if($challan_no!="")
			{
				$variable_set_invent=return_field_value("a.id as id"," inv_gate_in_mst a,  inv_gate_in_dtl b","a.id=b.mst_id and a.company_id=$cbo_company_id and a.challan_no='$challan_no' and b.item_category_id=2  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0","id");
				if(empty($variable_set_invent))
				{
					echo "30** This Item Not Found In Gate Entry. \n Please Gate Entry First.";die;
				}
				
			}
		}
		//---------------End Check Receive control on Gate Entry---------------------------//
		
		if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}

		$finish_recv_num=''; $finish_update_id='';
		if(str_replace("'","",$update_id)=="")
		{
			if($db_type==0) $year_cond="YEAR(insert_date)"; 
			else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
			else $year_cond="";//defined Later
			
			$new_finish_recv_system_id=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FFPE', date("Y",time()), 5, "select recv_number_prefix, recv_number_prefix_num from inv_receive_master where company_id=$cbo_company_id and entry_form='37' and $year_cond=".date('Y',time())." order by id desc", "recv_number_prefix", "recv_number_prefix_num" ));
		 	
			$id=return_next_id( "id", "inv_receive_master", 1 ) ;
			$field_array="id, recv_number_prefix, recv_number_prefix_num, recv_number, entry_form, item_category, receive_basis, company_id, booking_id, booking_no, booking_without_order, receive_date, challan_no,yarn_issue_challan_no, store_id, location_id, knitting_source, knitting_company, inserted_by, insert_date";
			
			$data_array="(".$id.",'".$new_finish_recv_system_id[1]."',".$new_finish_recv_system_id[2].",'".$new_finish_recv_system_id[0]."',37,2,".$cbo_receive_basis.",".$cbo_company_id.",".$txt_booking_no_id.",".$txt_booking_no.",".$booking_without_order.",".$txt_receive_date.",".$txt_challan_no.",".$txt_grey_issue_challan_no.",".$cbo_store_name.",".$cbo_location.",".$cbo_dyeing_source.",".$cbo_dyeing_company.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			$finish_recv_num=$new_finish_recv_system_id[0];
			$finish_update_id=$id;
		}
		else
		{ 
			$field_array_update="receive_basis*booking_id*booking_no*booking_without_order*receive_date*challan_no*yarn_issue_challan_no*store_id*location_id*knitting_source*knitting_company*updated_by*update_date";
			
			$data_array_update=$cbo_receive_basis."*".$txt_booking_no_id."*".$txt_booking_no."*".$booking_without_order."*".$txt_receive_date."*".$txt_challan_no."*".$txt_grey_issue_challan_no."*".$cbo_store_name."*".$cbo_location."*".$cbo_dyeing_source."*".$cbo_dyeing_company."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			$finish_recv_num=str_replace("'","",$txt_system_id);
			$finish_update_id=str_replace("'","",$update_id);
		}
		
		$color_id=return_id( $txt_color, $color_arr, "lib_color", "id,color_name");
		$ItemDesc=str_replace("'","",$txt_fabric_desc).", ".str_replace("'","",$txt_gsm).", ".str_replace("'","",$txt_dia_width);
		if(str_replace("'","",$cbo_receive_basis)==9)
		{
			$batch_id=str_replace("'","",$txt_batch_id);
			$prod_id=str_replace("'","",$product_id);
			$stock= return_field_value("current_stock","product_details_master","id=$product_id");
			$cur_st_value=0; $cur_st_rate=0;
			$cur_st_qnty=$stock+str_replace("'", '',$txt_production_qty);
			$field_array_prod_update="current_stock*avg_rate_per_unit*stock_value";
			$data_array_prod_update=$cur_st_qnty."*".$cur_st_value."*".$cur_st_rate;
		}
		else
		{
			$batchData=sql_select("select a.id, a.batch_weight from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.batch_no=$txt_batch_no and a.color_id='$color_id' and a.status_active=1 and a.is_deleted=0 and a.entry_form=37 group by a.id, a.batch_weight");
			if(count($batchData)>0)
			{
				$batch_id=$batchData[0][csf('id')];
				$curr_batch_weight=$batchData[0][csf('batch_weight')]+str_replace("'", '',$txt_production_qty);
				$field_array_batch_update="batch_weight*updated_by*update_date";
				$data_array_batch_update=$curr_batch_weight."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";

			}
			else
			{
				if(str_replace("'", '',$cbo_receive_basis)==2)
				{
					$booking_id=$txt_booking_no_id;
					$booking_no=str_replace("'", '',$txt_booking_no);
				}
				else
				{
					$booking_id=0;
					$booking_no='';
				}
				
				$batch_id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
				$field_array_batch="id,batch_no,entry_form,batch_date,company_id,booking_no_id,booking_no,booking_without_order,color_id,batch_weight,inserted_by,insert_date";
				
				$data_array_batch="(".$batch_id.",".$txt_batch_no.",37,".$txt_receive_date.",".$cbo_company_id.",".$booking_id.",'".$booking_no."',".$booking_without_order.",'".$color_id."',".$txt_production_qty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			}
			
			if(str_replace("'","",$fabric_desc_id)=="") $fabric_desc_id=0;
			
			if(str_replace("'","",$cbo_receive_basis)==2 && str_replace("'","",$booking_without_order)==1 && str_replace("'","",$fabric_desc_id)==0)
			{
				$fabric_description=trim(str_replace("'","",$txt_fabric_desc));
				$row_prod=sql_select("select id, current_stock from product_details_master where company_id=$cbo_company_id and item_category_id=2 and detarmination_id=$fabric_desc_id and item_description='$fabric_description' and gsm=$txt_gsm and dia_width=$txt_dia_width and color='$color_id' and status_active=1 and is_deleted=0");
			}
			else
			{
				$row_prod=sql_select("select id, current_stock from product_details_master where company_id=$cbo_company_id and item_category_id=2 and detarmination_id=$fabric_desc_id and gsm=$txt_gsm and dia_width=$txt_dia_width and color='$color_id' and status_active=1 and is_deleted=0");
			}
		
			if(count($row_prod)>0)
			{
				$prod_id=$row_prod[0][csf('id')];
				$stock_qnty=$row_prod[0][csf('current_stock')];
	
				$curr_stock_qnty=$stock_qnty+str_replace("'", '',$txt_production_qty);
				$avg_rate_per_unit=0; $stock_value=0;
	
				$field_array_prod_update="store_id*avg_rate_per_unit*last_purchased_qnty*current_stock*stock_value*color*updated_by*update_date";
				$data_array_prod_update=$cbo_store_name."*".$avg_rate_per_unit."*".$txt_production_qty."*".$curr_stock_qnty."*".$stock_value."*".$color_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			}
			else
			{
				$prod_id=return_next_id( "id", "product_details_master", 1 ) ;
				$stock_qnty=$txt_production_qty; $last_purchased_qnty=$txt_production_qty; $avg_rate_per_unit=0; $stock_value=0;
				
				$prod_name_dtls=trim(str_replace("'","",$txt_fabric_desc)).", ".trim(str_replace("'","",$txt_gsm)).", ".trim(str_replace("'","",$txt_dia_width));
				$field_array_prod="id, company_id, store_id, item_category_id, detarmination_id, item_description, product_name_details, unit_of_measure, avg_rate_per_unit, last_purchased_qnty, current_stock, stock_value, color, gsm, dia_width, inserted_by, insert_date";
				
				$data_array_prod="(".$prod_id.",".$cbo_company_id.",".$cbo_store_name.",2,".$fabric_desc_id.",".$txt_fabric_desc.",'".$prod_name_dtls."',12,".$avg_rate_per_unit.",".$last_purchased_qnty.",".$stock_qnty.",".$stock_value.",".$color_id.",".$txt_gsm.",".$txt_dia_width.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			}
		}
		
		$id_trans=return_next_id( "id", "inv_transaction", 1 ) ;
		$order_rate=0; $order_amount=0; $cons_rate=0; $cons_amount=0;
		
		$field_array_trans="id, mst_id, receive_basis, pi_wo_batch_no, company_id, prod_id, item_category, transaction_type, transaction_date, store_id, order_uom, order_qnty, order_rate, order_amount, cons_uom, cons_quantity, cons_reject_qnty, cons_rate, cons_amount, balance_qnty, balance_amount, machine_id, rack, self, inserted_by, insert_date";
		
		$data_array_trans="(".$id_trans.",".$finish_update_id.",".$cbo_receive_basis.",".$batch_id.",".$cbo_company_id.",".$prod_id.",2,1,".$txt_receive_date.",".$cbo_store_name.",12,".$txt_production_qty.",".$order_rate.",".$order_amount.",12,".$txt_production_qty.",".$txt_reject_qty.",".$cons_rate.",".$cons_amount.",".$txt_production_qty.",".$cons_amount.",".$cbo_machine_name.",".$txt_rack.",".$txt_shelf.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$id_dtls=return_next_id( "id", "pro_finish_fabric_rcv_dtls", 1 ) ;
		$rate=0; $amount=0;
		$field_array_dtls="id, mst_id, trans_id, prod_id, batch_id, body_part_id, fabric_description_id, gsm, width, color_id, receive_qnty, reject_qty, no_of_roll, order_id, buyer_id, machine_no_id, rack_no, shelf_no,dia_width_type, inserted_by, insert_date";
		 
		$data_array_dtls="(".$id_dtls.",".$finish_update_id.",".$id_trans.",".$prod_id.",".$batch_id.",".$cbo_body_part.",".$fabric_desc_id.",".$txt_gsm.",".$txt_dia_width.",".$color_id.",".$txt_production_qty.",".$txt_reject_qty.",".$txt_no_of_roll.",".$all_po_id.",".$buyer_id.",".$cbo_machine_name.",".$txt_rack.",".$txt_shelf.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, returnable_qnty, inserted_by, insert_date";
		$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );

		$field_array_batch_dtls="id, mst_id, po_id, prod_id, item_description, roll_no, roll_id, barcode_no, batch_qnty, dtls_id,width_dia_type, inserted_by, insert_date";
		$id_dtls_batch = return_next_id( "id", "pro_batch_create_dtls", 1 );
		
		$barcode_year=date("y");  
		$barcode_suffix_no=return_field_value("max(barcode_suffix_no) as suffix_no","pro_roll_details","barcode_year=$barcode_year","suffix_no")+1;// and entry_form=2
		$barcode_no=$barcode_year."37".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
		
		$field_array_roll="id, barcode_year,barcode_suffix_no,barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, reject_qnty, roll_no, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 )-1;
		
		$field_array_roll_for_batch="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, qc_pass_qnty, roll_no, roll_id, inserted_by, insert_date";
		
		$save_string=explode(",",str_replace("'","",$save_data));
		if(str_replace("'","",$roll_maintained)==1)
		{
			$po_array=array();
			for($i=0;$i<count($save_string);$i++)
			{
				$order_dtls=explode("**",$save_string[$i]);
				$order_id=$order_dtls[0];
				$order_qnty_roll_wise=$order_dtls[1];
				$roll_no=$order_dtls[2];
				$roll_id=$order_dtls[3];
				$order_reject_qnty_roll_wise=$order_dtls[5];
				
				$id_roll = $id_roll+1;
				$rollId=$id_roll;
				if($data_array_roll!="") $data_array_roll.=",";
				$data_array_roll.="(".$id_roll.",".$barcode_year.",".$barcode_suffix_no.",".$barcode_no.",".$finish_update_id.",".$id_dtls.",'".$order_id."',37,'".$order_qnty_roll_wise."','".$order_reject_qnty_roll_wise."','".$roll_no."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

				if($data_array_batch_dtls!="" ) $data_array_batch_dtls.=",";
				$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batch_id."',".$order_id.",'".$prod_id."','".$ItemDesc."','".$roll_no."','".$id_roll."',".$barcode_no.",".$order_qnty_roll_wise.",".$id_dtls.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

				$id_roll = $id_roll+1;
				if($data_array_roll_for_batch!="") $data_array_roll_for_batch.= ",";
				$data_array_roll_for_batch.="(".$id_roll.",'".$barcode_no."',".$batch_id.",".$id_dtls_batch.",'".$orderId."',37,'".$order_qnty_roll_wise."','".$order_qnty_roll_wise."','".$roll_no."','".$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$barcode_suffix_no=$barcode_suffix_no+1;
				$barcode_no=$barcode_year."37".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
				$po_array[$order_id]['qnty']+=$order_qnty_roll_wise;
				$po_array[$order_id]['reject_qnty']+=$order_reject_qnty_roll_wise;
				$id_dtls_batch = $id_dtls_batch+1;
			}
			
			foreach($po_array as $key=>$val)
			{
				$order_id=$key;
				$order_qnty=$val['qnty'];
				$order_reject_qnty=$val['reject_qnty'];
				
				if($data_array_prop!="") $data_array_prop.= ",";
				$data_array_prop.="(".$id_prop.",".$id_trans.",1,37,".$id_dtls.",'".$order_id."','".$prod_id."','".$color_id."','".$order_qnty."','".$order_reject_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_prop = $id_prop+1;
			}
		}
		else
		{
			for($i=0;$i<count($save_string);$i++)
			{
				$order_dtls=explode("**",$save_string[$i]);
				$order_id=$order_dtls[0];
				$order_qnty=$order_dtls[1];
				$order_reject_qnty=$order_dtls[5];
				
				if($data_array_prop!="" ) $data_array_prop.=",";
				$data_array_prop.="(".$id_prop.",".$id_trans.",1,37,".$id_dtls.",'".$order_id."','".$prod_id."','".$color_id."','".$order_qnty."','".$order_reject_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_prop = $id_prop+1;
				
				if(str_replace("'","",$cbo_receive_basis)!=9)
				{
					if($data_array_batch_dtls!="") $data_array_batch_dtls.=",";
					$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batch_id."',".$order_id.",'".$prod_id."','".$ItemDesc."',".$txt_no_of_roll.",0,0,".$order_qnty.",".$id_dtls.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
					$id_dtls_batch = $id_dtls_batch+1;
				}
			}
		}
		
		if(str_replace("'","",$booking_without_order)==1 && str_replace("'","",$cbo_receive_basis)!=9)
		{
			$data_array_batch_dtls="(".$id_dtls_batch.",'".$batch_id."',0,'".$prod_id."','".$ItemDesc."',".$txt_no_of_roll.",0,0,".$txt_production_qty.",".$id_dtls.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		//Query Execution Start
		check_table_status( $_SESSION['menu_id'],0);
		if(str_replace("'","",$update_id)=="")
		{
			$rID=sql_insert("inv_receive_master",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0;
		}
		else
		{
			$rID=sql_update("inv_receive_master",$field_array_update,$data_array_update,"id",$update_id,1);
			if($rID) $flag=1; else $flag=0; 
		}
		
		if(str_replace("'","",$cbo_receive_basis)==9)
		{
			$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
			if($flag==1) 
			{
				if($rID2) $flag=1; else $flag=0; 
			} 
		}
		else
		{
			$rIDBatch=sql_insert("pro_batch_create_mst",$field_array_batch,$data_array_batch,0);
			if($flag==1) 
			{
				if($rIDBatch) $flag=1; else $flag=0;
			} 
			//echo "5**insert into pro_batch_create_mst (".$field_array_batch.") values ".$data_array_batch;die;	
			//echo "5**". $flag;die;
			if(count($row_prod)>0)
			{
				$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$prod_id,0);
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
			else
			{
				$rID2=sql_insert("product_details_master",$field_array_prod,$data_array_prod,0);
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
		}
		
		$rID3=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} 
		$rID4=sql_insert("pro_finish_fabric_rcv_dtls",$field_array_dtls,$data_array_dtls,0);
		if($flag==1) 
		{
			if($rID4) $flag=1; else $flag=0; 
		} 
		
		//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
		if($data_array_prop!="" && str_replace("'","",$booking_without_order)!=1)
		{
			$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			} 
		}
		
		if($data_array_batch_dtls!="")
		{
			//echo "5**insert into pro_batch_create_dtls (".$field_array_batch_dtls.") values ".$data_array_batch_dtls;die;	
			$rID6=sql_insert("pro_batch_create_dtls",$field_array_batch_dtls,$data_array_batch_dtls,1);
			if($flag==1) 
			{
				if($rID6) $flag=1; else $flag=0; 
			} 
		}
		
		//echo "10**".$flag;die;
		//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;	$booking_without_order
		if($data_array_roll!="" && str_replace("'","",$roll_maintained)==1 && str_replace("'","",$booking_without_order)!=1)
		{
			$rID7=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			if($flag==1) 
			{
				if($rID7) $flag=1; else $flag=0; 
			} 
		}
		
		if($data_array_roll_for_batch!="" && str_replace("'","",$booking_without_order)!=1 && str_replace("'","",$roll_maintained)==1)
		{
			$rID8=sql_insert("pro_roll_details",$field_array_roll_for_batch,$data_array_roll_for_batch,0);
			if($flag==1) 
			{
				if($rID8) $flag=1; else $flag=0; 
			} 
		}
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**".$finish_update_id."**".$finish_recv_num."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**"."&nbsp;"."**0";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con); 
				echo "0**".$finish_update_id."**".$finish_recv_num."**0";
			}
			else
			{
				oci_rollback($con);
				echo "5**0**"."&nbsp;"."**0";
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
		
		//---------------Check Receive control on Gate Entry according to variable settings inventory---------------------------//
		if($variable_set_invent==1)
		{
			$challan_no=str_replace("'","",$txt_challan_no);
			if($challan_no!="")
			{
				$variable_set_invent=return_field_value("a.id as id"," inv_gate_in_mst a,  inv_gate_in_dtl b","a.id=b.mst_id and a.company_id=$cbo_company_id and a.challan_no='$challan_no' and b.item_category_id=2  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0","id");
				if(empty($variable_set_invent))
				{
					echo "30** This Item Not Found In Gate Entry. \n Please Gate Entry First.";die;
				}
				
			}
		}
		//---------------End Check Receive control on Gate Entry---------------------------//
		////txt_grey_issue_challan_no//yarn_issue_challan_no
		$field_array_update="receive_basis*booking_id*booking_no*booking_without_order*receive_date*challan_no*yarn_issue_challan_no*store_id*location_id*knitting_source*knitting_company*updated_by*update_date";
			
		$data_array_update=$cbo_receive_basis."*".$txt_booking_no_id."*".$txt_booking_no."*".$booking_without_order."*".$txt_receive_date."*".$txt_challan_no."*".$txt_grey_issue_challan_no."*".$cbo_store_name."*".$cbo_location."*".$cbo_dyeing_source."*".$cbo_dyeing_company."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$color_id=return_id( $txt_color, $color_arr, "lib_color", "id,color_name");
		$ItemDesc=str_replace("'","",$txt_fabric_desc).", ".str_replace("'","",$txt_gsm).", ".str_replace("'","",$txt_dia_width);
		
		$stock= return_field_value("current_stock","product_details_master","id=$previous_prod_id");
		
		$batch_id=str_replace("'","",$txt_batch_id);
		if(str_replace("'","",$cbo_receive_basis)==9)
		{
			$prod_id=str_replace("'","",$product_id);
			
			if($prod_id==str_replace("'","",$previous_prod_id))
			{
				$cur_st_value=0; $cur_st_rate=0;
				$cur_st_qnty=$stock+str_replace("'", '',$txt_production_qty)-str_replace("'", '',$hidden_receive_qnty); 
				$field_array_prod_update="current_stock*avg_rate_per_unit*stock_value*updated_by*update_date";
				$data_array_prod_update=$cur_st_qnty."*".$cur_st_rate."*".$cur_st_value."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
				
				if($cur_st_qnty<0)
				{
					echo "30**Stock cannot be less than zero.";die;
				}
			}
			else
			{
				$adjust_curr_stock=$stock-str_replace("'", '',$hidden_receive_qnty);
				$cur_st_value=0; $cur_st_rate=0;
				
				$field_array_adjust="current_stock*avg_rate_per_unit*stock_value";
				$data_array_adjust=$adjust_curr_stock."*".$cur_st_rate."*".$cur_st_value;
				
				$current_stock= return_field_value("current_stock","product_details_master","id=$product_id");
				$cur_st_qnty=$current_stock+str_replace("'", '',$txt_production_qty); 
				$field_array_prod_update="current_stock*avg_rate_per_unit*stock_value*updated_by*update_date";
				$data_array_prod_update=$cur_st_qnty."*".$cur_st_rate."*".$cur_st_value."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
				
				if($adjust_curr_stock<0)
				{
					echo "30**Stock cannot be less than zero.";die;
				}
			}
		}
		else
		{
			$batchData=sql_select("select a.id, a.batch_weight from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.batch_no=$txt_batch_no and a.color_id='$color_id' and a.status_active=1 and a.is_deleted=0 and a.entry_form=37 group by a.id, a.batch_weight");
			if(count($batchData)>0)
			{
				$batch_id=$batchData[0][csf('id')];
				if($batch_id==str_replace("'","",$txt_batch_id))
				{
					$curr_batch_weight=$batchData[0][csf('batch_weight')]+str_replace("'", '',$txt_production_qty)-str_replace("'", '',$hidden_receive_qnty);
					$field_array_batch_update="batch_weight*updated_by*update_date";
					$data_array_batch_update=$curr_batch_weight."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
				}
				else
				{
					$batch_weight= return_field_value("batch_weight","pro_batch_create_mst","id=$txt_batch_id");
					$adjust_batch_weight=$batch_weight-str_replace("'", '',$hidden_receive_qnty);
					
					$curr_batch_weight=$batchData[0][csf('batch_weight')]+str_replace("'", '',$txt_production_qty);
					$field_array_batch_update="batch_weight*updated_by*update_date";
					$data_array_batch_update=$curr_batch_weight."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
				}
			}
			else
			{
				if(str_replace("'", '',$cbo_receive_basis)==2)
				{
					$booking_id=$txt_booking_no_id;
					$booking_no=str_replace("'", '',$txt_booking_no);
				}
				else
				{
					$booking_id=0;
					$booking_no='';
				}
				
				$batch_id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
				$field_array_batch="id,batch_no,entry_form,batch_date,company_id,booking_no_id,booking_no,booking_without_order,color_id,batch_weight,inserted_by,insert_date";
				
				$data_array_batch="(".$batch_id.",".$txt_batch_no.",37,".$txt_receive_date.",".$cbo_company_id.",".$booking_id.",'".$booking_no."',".$booking_without_order.",'".$color_id."',".$txt_production_qty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			}
					 
			if(str_replace("'","",$fabric_desc_id)=="") $fabric_desc_id=0;
			
			if(str_replace("'","",$cbo_receive_basis)==2 && str_replace("'","",$booking_without_order)==1 && str_replace("'","",$fabric_desc_id)==0)
			{
				$fabric_description=trim(str_replace("'","",$txt_fabric_desc));
				$row_prod=sql_select("select id, current_stock from product_details_master where company_id=$cbo_company_id and item_category_id=2 and detarmination_id=$fabric_desc_id and item_description='$fabric_description' and gsm=$txt_gsm and dia_width=$txt_dia_width and color='$color_id' and status_active=1 and is_deleted=0");
			}
			else
			{
				$row_prod=sql_select("select id, current_stock from product_details_master where company_id=$cbo_company_id and item_category_id=2 and detarmination_id=$fabric_desc_id and gsm=$txt_gsm and dia_width=$txt_dia_width and color='$color_id' and status_active=1 and is_deleted=0");
			}
		
			if(count($row_prod)>0)
			{
				$prod_id=$row_prod[0][csf('id')];
				if($prod_id==str_replace("'","",$previous_prod_id))
				{
					$stock_qnty=$row_prod[0][csf('current_stock')];
					$curr_stock_qnty=$stock_qnty+str_replace("'", '',$txt_production_qty)-str_replace("'", '',$hidden_receive_qnty);
					$avg_rate_per_unit=0; $stock_value=0;
		
					$field_array_prod_update="store_id*avg_rate_per_unit*last_purchased_qnty*current_stock*stock_value*color*updated_by*update_date";
					$data_array_prod_update=$cbo_store_name."*".$avg_rate_per_unit."*".$txt_production_qty."*".$curr_stock_qnty."*".$stock_value."*".$color_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
					
					if($curr_stock_qnty<0)
					{
						echo "30**Stock cannot be less than zero.";die;
					}
				}
				else
				{
					$adjust_curr_stock=$stock-str_replace("'", '',$hidden_receive_qnty);
					$cur_st_value=0; $cur_st_rate=0;
					
					$field_array_adjust="current_stock*avg_rate_per_unit*stock_value";
					$data_array_adjust=$adjust_curr_stock."*".$cur_st_rate."*".$cur_st_value;
					
					if($adjust_curr_stock<0)
					{
						echo "30**Stock cannot be less than zero.";die;
					}
					
					$stock_qnty=$row_prod[0][csf('current_stock')];
					$curr_stock_qnty=$stock_qnty+str_replace("'", '',$txt_production_qty);
					$avg_rate_per_unit=0; $stock_value=0;
		
					$field_array_prod_update="store_id*avg_rate_per_unit*last_purchased_qnty*current_stock*stock_value*color*updated_by*update_date";
					$data_array_prod_update=$cbo_store_name."*".$avg_rate_per_unit."*".$txt_production_qty."*".$curr_stock_qnty."*".$stock_value."*".$color_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
					
				}
			}
			else
			{
				$adjust_curr_stock=$stock-str_replace("'", '',$hidden_receive_qnty);
				$cur_st_value=0; $cur_st_rate=0;
				
				if($adjust_curr_stock<0)
				{
					echo "30**Stock cannot be less than zero.";die;
				}
					
				$field_array_adjust="current_stock*avg_rate_per_unit*stock_value";
				$data_array_adjust=$adjust_curr_stock."*".$cur_st_rate."*".$cur_st_value;
				
				$prod_id=return_next_id( "id", "product_details_master", 1 ) ;
				$stock_qnty=$txt_production_qty; $last_purchased_qnty=$txt_production_qty; $avg_rate_per_unit=0; $stock_value=0;
				
				$prod_name_dtls=trim(str_replace("'","",$txt_fabric_desc)).", ".trim(str_replace("'","",$txt_gsm)).", ".trim(str_replace("'","",$txt_dia_width));
				$field_array_prod="id, company_id, store_id, item_category_id, detarmination_id, item_description, product_name_details, unit_of_measure, avg_rate_per_unit, last_purchased_qnty, current_stock, stock_value, color, gsm, dia_width, inserted_by, insert_date";
				
				$data_array_prod="(".$prod_id.",".$cbo_company_id.",".$cbo_store_name.",2,".$fabric_desc_id.",".$txt_fabric_desc.",'".$prod_name_dtls."',12,".$avg_rate_per_unit.",".$last_purchased_qnty.",".$stock_qnty.",".$stock_value.",".$color_id.",".$txt_gsm.",".$txt_dia_width.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			}
		}
		
		$order_rate=0; $order_amount=0; $cons_rate=0; $cons_amount=0;
		
		$sqlBl = sql_select("select cons_quantity,cons_amount,balance_qnty,balance_amount from inv_transaction where id=$update_trans_id");
		$before_receive_qnty	= $sqlBl[0][csf("cons_quantity")]; 
		$beforeAmount			= $sqlBl[0][csf("cons_amount")];
		$beforeBalanceQnty		= $sqlBl[0][csf("balance_qnty")]; 
		$beforeBalanceAmount	= $sqlBl[0][csf("balance_amount")];
		
		$adjBalanceQnty		=$beforeBalanceQnty-$before_receive_qnty+str_replace("'", '',$txt_production_qty);
		$adjBalanceAmount	=$beforeBalanceAmount-$beforeAmount+$con_amount; 
		
		$field_array_trans_update="receive_basis*pi_wo_batch_no*prod_id*transaction_date*store_id*order_qnty*order_rate*order_amount*cons_quantity*cons_reject_qnty*cons_rate*cons_amount*balance_qnty*balance_amount*machine_id*rack*self*updated_by*update_date";
		
		$data_array_trans_update=$cbo_receive_basis."*'".$batch_id."'*".$prod_id."*".$txt_receive_date."*".$cbo_store_name."*".$txt_production_qty."*".$order_rate."*".$order_amount."*".$txt_production_qty."*".$txt_reject_qty."*".$cons_rate."*".$cons_amount."*".$adjBalanceQnty."*".$adjBalanceAmount."*".$cbo_machine_name."*".$txt_rack."*".$txt_shelf."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$rate=0; $amount=0;
		$field_array_dtls_update="prod_id*batch_id*body_part_id*fabric_description_id*gsm*width*color_id*receive_qnty*reject_qty*no_of_roll*order_id*buyer_id*machine_no_id*rack_no*shelf_no*dia_width_type*updated_by*update_date";
		
		$data_array_dtls_update=$prod_id."*'".$batch_id."'*".$cbo_body_part."*".$fabric_desc_id."*".$txt_gsm."*".$txt_dia_width."*".$color_id."*".$txt_production_qty."*".$txt_reject_qty."*".$txt_no_of_roll."*".$all_po_id."*".$buyer_id."*".$cbo_machine_name."*".$txt_rack."*".$txt_shelf."*".$cbo_dia_width_type."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, returnable_qnty, inserted_by, insert_date";
		$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );

		$field_array_batch_dtls="id, mst_id, po_id, prod_id, item_description, roll_no, roll_id, barcode_no, batch_qnty, dtls_id,width_dia_type, inserted_by, insert_date";
		$id_dtls_batch = return_next_id( "id", "pro_batch_create_dtls", 1 );
		
		$barcode_year=date("y");  
		$barcode_suffix_no=return_field_value("max(barcode_suffix_no) as suffix_no","pro_roll_details","barcode_year=$barcode_year","suffix_no")+1;// and entry_form=2
		$barcode_no=$barcode_year."37".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
		
		$field_array_roll="id, barcode_year,barcode_suffix_no,barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, reject_qnty, returnable_qnty, roll_no, inserted_by, insert_date";
		$field_array_roll_update="po_breakdown_id*qnty*reject_qnty*roll_no*updated_by*update_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 ); 
		
		$field_array_roll_for_batch="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, qc_pass_qnty, roll_no, roll_id, inserted_by, insert_date";
		
		$save_string=explode(",",str_replace("'","",$save_data));
		if(str_replace("'","",$roll_maintained)==1)
		{
			$po_array=array();
			for($i=0;$i<count($save_string);$i++)
			{
				$order_dtls=explode("**",$save_string[$i]);
				$order_id=$order_dtls[0];
				$order_qnty_roll_wise=$order_dtls[1];
				$roll_no=$order_dtls[2];
				$roll_id=$order_dtls[3];
				$barcodeNo=$order_dtls[4];
				$order_reject_qnty_roll_wise=$order_dtls[5];
				
				if($roll_id=="" || $roll_id==0)
				{
					if($data_array_roll!="") $data_array_roll.=",";
					$data_array_roll.="(".$id_roll.",".$barcode_year.",".$barcode_suffix_no.",".$barcode_no.",".$update_id.",".$update_dtls_id.",'".$order_id."',37,'".$order_qnty_roll_wise."','".$order_reject_qnty_roll_wise."','".$roll_no."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
					$rollId=$id_roll;
					$barcodeNo=$barcode_no;
					$barcode_suffix_no=$barcode_suffix_no+1;
					$barcode_no=$barcode_year."37".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
					$id_roll = $id_roll+1;
				}
				else
				{
					$roll_id_arr[]=$roll_id;
					$roll_data_array_update[$roll_id]=explode("*",($order_id."*'".$order_qnty_roll_wise."'*'".$order_reject_qnty_roll_wise."'*'".$roll_no."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
					$rollId=$roll_id;
				}

				if($data_array_batch_dtls!="" ) $data_array_batch_dtls.=",";
				$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batch_id."',".$order_id.",'".$prod_id."','".$ItemDesc."','".$roll_no."','".$rollId."',".$barcodeNo.",".$order_qnty_roll_wise.",".$update_dtls_id.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				if($data_array_roll_for_batch!="") $data_array_roll_for_batch.= ",";
				$data_array_roll_for_batch.="(".$id_roll.",'".$barcodeNo."',".$batch_id.",".$id_dtls_batch.",'".$order_id."',37,'".$order_qnty_roll_wise."','".$order_qnty_roll_wise."','".$roll_no."','".$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_roll = $id_roll+1;
				
				$id_dtls_batch = $id_dtls_batch+1;
				$po_array[$order_id]['qnty']+=$order_qnty_roll_wise;
				$po_array[$order_id]['reject_qnty']+=$order_reject_qnty_roll_wise;
			}
			
			foreach($po_array as $key=>$val)
			{
				$order_id=$key;
				$order_qnty=$val['qnty'];
				$order_reject_qnty=$val['reject_qnty'];
				
				if($data_array_prop!="") $data_array_prop.= ",";
				$data_array_prop.="(".$id_prop.",".$update_trans_id.",1,37,".$update_dtls_id.",'".$order_id."','".$prod_id."','".$color_id."','".$order_qnty."','".$order_reject_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_prop = $id_prop+1;
			}
		}
		else
		{
			for($i=0;$i<count($save_string);$i++)
			{
				$order_dtls=explode("**",$save_string[$i]);
				$order_id=$order_dtls[0];
				$order_qnty=$order_dtls[1];
				$order_reject_qnty=$order_dtls[5];
				
				if($data_array_prop!="" ) $data_array_prop.=",";
				$data_array_prop.="(".$id_prop.",".$update_trans_id.",1,37,".$update_dtls_id.",'".$order_id."','".$prod_id."','".$color_id."','".$order_qnty."','".$order_reject_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_prop = $id_prop+1;
				
				if(str_replace("'","",$cbo_receive_basis)!=9)
				{
					if($data_array_batch_dtls!="" ) $data_array_batch_dtls.=",";
					$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batch_id."',".$order_id.",'".$prod_id."','".$ItemDesc."',".$txt_no_of_roll.",0,0,".$order_qnty.",".$update_dtls_id.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
					$id_dtls_batch = $id_dtls_batch+1;
				}
			}
		}
		
		if(str_replace("'","",$booking_without_order)==1 && str_replace("'","",$cbo_receive_basis)!=9)
		{
			$data_array_batch_dtls="(".$id_dtls_batch.",'".$batch_id."',0,'".$prod_id."',".$ItemDesc."',".$txt_no_of_roll.",0,0,".$txt_production_qty.",".$update_dtls_id.",".$cbo_dia_width_type.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		if($db_type==0)
		{
			$batch_dtls_id_for_delete=return_field_value("group_concat(id) as dtls_id","pro_batch_create_dtls","mst_id=$txt_batch_id and dtls_id=$update_dtls_id","dtls_id");
		}
		else
		{
			$batch_dtls_id_for_delete=return_field_value("LISTAGG(id,',') WITHIN GROUP (ORDER BY id) as dtls_id","pro_batch_create_dtls","mst_id=$txt_batch_id and dtls_id=$update_dtls_id","dtls_id");
		}
		
		//Query Execution Start
		$rID=sql_update("inv_receive_master",$field_array_update,$data_array_update,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; 
		
		if(str_replace("'","",$cbo_receive_basis)==9)
		{
			if(str_replace("'","",$product_id)==str_replace("'","",$previous_prod_id))
			{
				$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
			else
			{
				$rID_adjust=sql_update("product_details_master",$field_array_adjust,$data_array_adjust,"id",$previous_prod_id,0);
				if($flag==1) 
				{
					if($rID_adjust) $flag=1; else $flag=0; 
				} 
				
				$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
		}
		else
		{
			if(count($batchData)>0)
			{
				if($batch_id==str_replace("'","",$txt_batch_id))
				{
					$rID6=sql_update("pro_batch_create_mst",$field_array_batch_update,$data_array_batch_update,"id",$batch_id,0);
					if($flag==1)
					{
						if($rID6) $flag=1; else $flag=0;
					}
				}
				else
				{
					$rID_batch_adjust=sql_update("pro_batch_create_mst","batch_weight",$adjust_batch_weight,"id",$txt_batch_id,0);
					if($flag==1) 
					{
						if($rID_batch_adjust) $flag=1; else $flag=0; 
					} 
					
					$rID6=sql_update("pro_batch_create_mst",$field_array_batch_update,$data_array_batch_update,"id",$batch_id,0);
					if($flag==1)
					{
						if($rID6) $flag=1; else $flag=0;
					}
				}
			}
			else
			{
				$rID_batch_adjust=sql_update("pro_batch_create_mst","batch_weight",$adjust_batch_weight,"id",$txt_batch_id,0);
				if($flag==1) 
				{
					if($rID_batch_adjust) $flag=1; else $flag=0; 
				} 
				//echo "10**insert into pro_batch_create_mst (".$field_array_batch.") values ".$data_array_batch;die;	
				$rID6=sql_insert("pro_batch_create_mst",$field_array_batch,$data_array_batch,0);
				if($flag==1)
				{
					if($rID6) $flag=1; else $flag=0;
				}
			}
			
			$delete_batch_dtls=execute_query( "delete from pro_batch_create_dtls where mst_id=$txt_batch_id and dtls_id=$update_dtls_id",0);
			if($flag==1) 
			{
				if($delete_batch_dtls) $flag=1; else $flag=0; 
			} 
			
			if($batch_dtls_id_for_delete!="")
			{
				$delete_batch_roll=execute_query("delete from pro_roll_details where mst_id=$txt_batch_id and dtls_id in ($batch_dtls_id_for_delete) and entry_form=37",0);
				if($flag==1) 
				{
					if($delete_batch_roll) $flag=1; else $flag=0; 
				}
			}
			
			if(count($row_prod)>0)
			{
				if($prod_id==str_replace("'","",$previous_prod_id))
				{
					$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$prod_id,0);
					if($flag==1) 
					{
						if($rID2) $flag=1; else $flag=0; 
					} 
				}
				else
				{
					$rID_adjust=sql_update("product_details_master",$field_array_adjust,$data_array_adjust,"id",$previous_prod_id,0);
					if($flag==1) 
					{
						if($rID_adjust) $flag=1; else $flag=0; 
					}
					
					$rID2=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$prod_id,0);
					if($flag==1) 
					{
						if($rID2) $flag=1; else $flag=0; 
					} 
				}
			}
			else
			{
				$rID_adjust=sql_update("product_details_master",$field_array_adjust,$data_array_adjust,"id",$previous_prod_id,0);
				if($flag==1) 
				{
					if($rID_adjust) $flag=1; else $flag=0; 
				} 
				
				$rID2=sql_insert("product_details_master",$field_array_prod,$data_array_prod,0);
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
		}

		$rID3=sql_update("inv_transaction",$field_array_trans_update,$data_array_trans_update,"id",$update_trans_id,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} 
		
		
		$rID4=sql_update("pro_finish_fabric_rcv_dtls",$field_array_dtls_update,$data_array_dtls_update,"id",$update_dtls_id,0);
		if($flag==1) 
		{
			if($rID4) $flag=1; else $flag=0; 
		} 
		
		$delete_prop=execute_query( "delete from order_wise_pro_details where dtls_id=$update_dtls_id and trans_id=$update_trans_id and entry_form=37",0);
		if($flag==1) 
		{
			if($delete_prop) $flag=1; else $flag=0; 
		}
		//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
		if($data_array_prop!="" && str_replace("'","",$booking_without_order)!=1)
		{
			$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			} 
		}
		
		if($data_array_batch_dtls!="")
		{
			//echo "11**0**insert into pro_batch_create_dtls (".$field_array_batch_dtls.") values ".$data_array_batch_dtls;die;	
			$rID6=sql_insert("pro_batch_create_dtls",$field_array_batch_dtls,$data_array_batch_dtls,1);
			if($flag==1) 
			{
				if($rID6) $flag=1; else $flag=0; 
			} 
		}
		
		if(str_replace("'","",$roll_maintained)==1)
		{
			$txt_deleted_id=str_replace("'","",$txt_deleted_id);
			if($txt_deleted_id!="")
			{
				$field_array_status="updated_by*update_date*status_active*is_deleted";
				$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
		
				$statusChange=sql_multirow_update("pro_roll_details",$field_array_status,$data_array_status,"id",$txt_deleted_id,0);
				if($flag==1) 
				{
					if($statusChange) $flag=1; else $flag=0; 
				} 
			}

			if(count($roll_data_array_update)>0)
			{
				$rollUpdate=execute_query(bulk_update_sql_statement( "pro_roll_details", "id", $field_array_roll_update, $roll_data_array_update, $roll_id_arr ));
				if($flag==1)
				{
					if($rollUpdate) $flag=1; else $flag=0;
				}
			}
			
			if($data_array_roll!="" && str_replace("'","",$booking_without_order)!=1)
			{
				//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;
				$rID6=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
				if($flag==1) 
				{
					if($rID6) $flag=1; else $flag=0; 
				} 
			}
			
			if($data_array_roll_for_batch!="" && str_replace("'","",$booking_without_order)!=1)
			{
				//echo "insert into pro_roll_details (".$field_array_roll_for_batch.") values ".$data_array_roll_for_batch;die;
				$rID7=sql_insert("pro_roll_details",$field_array_roll_for_batch,$data_array_roll_for_batch,0);
				if($flag==1) 
				{
					if($rID7) $flag=1; else $flag=0; 
				} 
			}
		}
		//echo $flag;die;
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_id)."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**0**0**1";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_id)."**0";
			}
			else
			{
				oci_rollback($con);
				echo "6**0**0**1";
			}
		}
		disconnect($con);
		die;
	}
	
}

//====================SYSTEM ID POPUP========
if ($action=="systemId_popup")
{
	echo load_html_head_contents("System ID Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script>
		function js_set_value(id)
		{
			$('#hidden_sys_id').val(id);
			parent.emailwindow.hide();
		}
    </script>
</head>

<body>
<div align="center" style="width:840px;">
    <form name="searchsystemidfrm"  id="searchsystemidfrm">
        <fieldset style="width:830px;">
        <legend>Enter search words</legend>
            <table cellpadding="0" cellspacing="0" width="800" border="1" rules="all" class="rpt_table">
                <thead>
                    <th>Receive Date Range</th>
                    <th>Search By</th>
                    <th id="search_by_td_up">Please Enter System Id</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                        <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                        <input type="hidden" name="hidden_sys_id" id="hidden_sys_id" class="text_boxes" value="">
                    </th>
                </thead>
                <tr class="general">
                    <td>
                        <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px;">
                    </td>
                    <td>
						<?
							$search_by_arr=array(1=>"System ID",2=>"Challan No.");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../') ";
							echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>
                    <td id="search_by_td">
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                    </td>
                    <td>
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value, 'create_finish_search_list_view', 'search_div', 'knit_finish_fabric_receive_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
                <tr>
                    <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
            </table>
            <div style="margin-top:10px; margin-left:3px;" id="search_div" align="left"></div>
    	</fieldset>
    </form>
</div>
</body>
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_finish_search_list_view")
{
	$data = explode("_",$data);
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];

	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and receive_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and receive_date between '".change_date_format(trim($start_date),'','',1)."' and '".change_date_format(trim($end_date),'','',1)."'";
		}
	}
	else
	{
		$date_cond="";
	}
	
	if(trim($data[0])!="")
	{
		if($search_by==1)
			$search_field_cond="and recv_number like '$search_string'";
		else
			$search_field_cond="and challan_no like '$search_string'";
	}
	else
	{
		$search_field_cond="";
	}
	
	if($db_type==0) $year_field="YEAR(insert_date)"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY')";
	else $year_field="";//defined Later
	
	$sql = "select id, recv_number, recv_number_prefix_num, receive_basis, booking_no, knitting_source, knitting_company, receive_date, challan_no, $year_field as year from inv_receive_master where entry_form=37 and status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $date_cond order by id"; 
	//echo $sql;die;
	$result = sql_select($sql);

	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$finish_recv_arr=return_library_array( "select mst_id, sum(receive_qnty) as recv from pro_finish_fabric_rcv_dtls where status_active=1 and is_deleted=0 group by mst_id",'mst_id','recv');
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="807" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="50">Year</th>
            <th width="70">Received ID</th>
            <th width="90">Receive Basis</th>
            <th width="115">WO/PI/Prod. No</th>
            <th width="90">Dyeing Source</th>
            <th width="110">Dyeing Company</th>
            <th width="80">Receive date</th>
            <th width="80">Receive Qnty</th>
            <th>Challan No</th>
        </thead>
	</table>
	<div style="width:825px; max-height:230px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="807" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
                if ($i%2==0)  
                    $bgcolor="#E9F3FF";
                else
                    $bgcolor="#FFFFFF";	 
					
                if($row[csf('knitting_source')]==1)
					$dye_comp=$company_arr[$row[csf('knitting_company')]]; 
				else
					$dye_comp=$supllier_arr[$row[csf('knitting_company')]];
				
				//$recv_qnty=return_field_value("sum(receive_qnty)","pro_finish_fabric_rcv_dtls","mst_id='".$row[csf('id')]."' and status_active=1 and is_deleted=0");
				$recv_qnty=$finish_recv_arr[$row[csf('id')]];
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>);"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="50" align="center"><p><? echo $row[csf('year')]; ?></p></td>
                    <td width="70"><p>&nbsp;<? echo $row[csf('recv_number_prefix_num')]; ?></p></td>
                    <td width="90"><p><? echo $receive_basis_arr[$row[csf('receive_basis')]]; ?></p></td>
                    <td width="115"><p><? echo $row[csf('booking_no')]; ?>&nbsp;</p></td>
                    <td width="90"><p><? echo $knitting_source[$row[csf('knitting_source')]]; ?></p></td>
                    <td width="110"><p><? echo $dye_comp; ?></p></td>
                    <td width="80" align="center"><? echo change_date_format($row[csf('receive_date')]); ?></td>
                    <td width="80" align="right"><? echo number_format($recv_qnty,2); ?>&nbsp;</td>
                    <td><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>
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

if($action=='populate_data_from_finish_fabric')
{
	$data_array=sql_select("select id, recv_number, company_id, receive_basis, booking_id, booking_no, booking_without_order, store_id, location_id, knitting_source, knitting_company, receive_date, challan_no,yarn_issue_challan_no, store_id from inv_receive_master where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_system_id').value 				= '".$row[csf("recv_number")]."';\n";
		echo "document.getElementById('cbo_receive_basis').value 			= '".$row[csf("receive_basis")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "$('#cbo_company_id').attr('disabled','true')".";\n";
		echo "set_receive_basis();\n";
		echo "document.getElementById('txt_booking_no_id').value 			= '".$row[csf("booking_id")]."';\n";
		echo "document.getElementById('txt_booking_no').value 				= '".$row[csf("booking_no")]."';\n";
		echo "document.getElementById('booking_without_order').value 		= '".$row[csf("booking_without_order")]."';\n";
		
		if($row[csf("booking_without_order")]==1)
		{
			echo "$('#txt_production_qty').removeAttr('readonly','readonly');\n";
			echo "$('#txt_production_qty').removeAttr('onClick','onClick');\n";	
			echo "$('#txt_production_qty').removeAttr('placeholder','placeholder');\n";		
		}
		else
		{
			echo "$('#txt_production_qty').attr('readonly','readonly');\n";
			echo "$('#txt_production_qty').attr('onClick','openmypage_po();');\n";	
			echo "$('#txt_production_qty').attr('placeholder','Single Click');\n";	
		}
		
		echo "document.getElementById('txt_receive_date').value 			= '".change_date_format($row[csf("receive_date")])."';\n";
		echo "document.getElementById('cbo_dyeing_source').value 			= '".$row[csf("knitting_source")]."';\n";
		
		echo "load_drop_down('requires/knit_finish_fabric_receive_controller', ".$row[csf("knitting_source")]."+'_'+".$row[csf("company_id")].", 'load_drop_down_dyeing_com', 'dyeingcom_td' );\n";
		
		echo "document.getElementById('cbo_dyeing_company').value 			= '".$row[csf("knitting_company")]."';\n";
		echo "load_location();\n";
		echo "document.getElementById('txt_challan_no').value 				= '".$row[csf("challan_no")]."';\n";
		echo "document.getElementById('txt_grey_issue_challan_no').value 				= '".$row[csf("yarn_issue_challan_no")]."';\n";
		echo "document.getElementById('cbo_location').value 				= '".$row[csf("location_id")]."';\n";
		echo "document.getElementById('cbo_store_name').value 				= '".$row[csf("store_id")]."';\n";
		echo "document.getElementById('update_id').value 					= '".$row[csf("id")]."';\n";
		
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_finish_receive_entry',1,1);\n";  
		exit();
	}
}

if($action=="show_finish_fabric_listview")
{
	$machine_arr = return_library_array("select id, machine_no as machine_name from lib_machine_name","id","machine_name");
	$fabric_desc_arr=return_library_array("select id, item_description from product_details_master where item_category_id=2","id","item_description");
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	$composition_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	if(count($data_array)>0)
	{
		foreach( $data_array as $row )
		{
			if(array_key_exists($row[csf('id')],$composition_arr))
			{
				$composition_arr[$row[csf('id')]]=$composition_arr[$row[csf('id')]]." ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
			}
			else
			{
				$composition_arr[$row[csf('id')]]=$row[csf('construction')].", ".$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."%";
			}
		}
	}
	
	$sql="select id, prod_id, batch_id, body_part_id, fabric_description_id, gsm, width, color_id, receive_qnty, reject_qty, machine_no_id from pro_finish_fabric_rcv_dtls where mst_id='$data' and status_active = '1' and is_deleted = '0'";
	$result=sql_select($sql);
	
?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="820" class="rpt_table">
        <thead>
            <th width="80">Batch</th>
            <th width="100">Body Part</th>
            <th width="150">Fabric Description</th>
            <th width="60">GSM</th>
            <th width="70">Dia / Width</th>
            <th width="80">Color</th>
            <th width="80">QC Pass Qty</th>
            <th width="80">Reject Qty</th>
            <th>Machine No</th>
        </thead>
	</table>
	<div style="width:820px; max-height:200px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="800" class="rpt_table" id="list_view">  
        <?
            $i=1;
            foreach($result as $row)
            {  
                if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	 
					
                if($row[csf('fabric_description_id')]==0 || $row[csf('fabric_description_id')]=="")
					$fabric_desc=$fabric_desc_arr[$row[csf('prod_id')]]; 
				else
					$fabric_desc=$composition_arr[$row[csf('fabric_description_id')]];
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="put_data_dtls_part(<? echo $row[csf('id')]; ?>,'populate_finish_details_form_data', 'requires/knit_finish_fabric_receive_controller');"> 
                    <td width="80"><p><? echo $batch_arr[$row[csf('batch_id')]]; ?></p></td>
                    <td width="100"><p><? echo $body_part[$row[csf('body_part_id')]]; ?>&nbsp;</p></td>
                    <td width="150"><p><? echo $fabric_desc; ?></p></td>
                    <td width="60"><p><? echo $row[csf('gsm')]; ?>&nbsp;</p></td>
                    <td width="70"><p><? echo $row[csf('width')]; ?>&nbsp;</p></td>
                    <td width="80"><p><? echo $color_arr[$row[csf('color_id')]]; ?>&nbsp;</p></td>
                    <td width="80" align="right"><? echo number_format($row[csf('receive_qnty')],2); ?></td>
                    <td width="80" align="right"><? echo number_format($row[csf('reject_qty')],2); ?>&nbsp;</td>
                    <td><p><? echo $machine_arr[$row[csf('machine_no_id')]]; ?>&nbsp;</p></td>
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

if($action=='populate_finish_details_form_data')
{
	$data=explode("**",$data);
	$id=$data[0];
	$roll_maintained=$data[1];
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	$data_array=sql_select("select a.receive_basis, b.id, b.trans_id, a.yarn_issue_challan_no,b.prod_id, b.batch_id, b.body_part_id, b.fabric_description_id, b.gsm, b.width, b.color_id, b.receive_qnty, b.reject_qty, b.no_of_roll, b.machine_no_id, rack_no, shelf_no, b.order_id, b.buyer_id,b.dia_width_type from inv_receive_master a, pro_finish_fabric_rcv_dtls b where a.id=b.mst_id and b.id='$id' and a.item_category=2 and a.entry_form=37");
	foreach ($data_array as $row)
	{ 
		$buyer_name='';
		$buyer=explode(",",$row[csf('buyer_id')]);
		foreach($buyer as $val )
		{
			if($buyer_name=='') $buyer_name=$buyer_arr[$val]; else $buyer_name.=",".$buyer_arr[$val];
		}
		
		if($row[csf('receive_basis')]==9)
		{
			$booking_without_order=return_field_value("booking_without_order","pro_batch_create_mst","id=".$row[csf("batch_id")]."");
			if($booking_without_order==1)
			{
				echo "$('#txt_production_qty').removeAttr('readonly','readonly');\n";
				echo "$('#txt_production_qty').removeAttr('onClick','onClick');\n";	
				echo "$('#txt_production_qty').removeAttr('placeholder','placeholder');\n";		
			}
			else
			{
				echo "$('#txt_production_qty').attr('readonly','readonly');\n";
				echo "$('#txt_production_qty').attr('onClick','openmypage_po();');\n";	
				echo "$('#txt_production_qty').attr('placeholder','Single Click');\n";	
			}
		}
		
		$comp='';
		if($row[csf('fabric_description_id')]==0 || $row[csf('fabric_description_id')]=="")
		{
			$comp=return_field_value("item_description","product_details_master","id=".$row[csf('prod_id')]);
		}
		else
		{
			$determination_sql=sql_select("select a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id and a.id=".$row[csf('fabric_description_id')]);
					
			if($determination_sql[0][csf('construction')]!="")
			{
				$comp=$determination_sql[0][csf('construction')].", ";
			}
			
			foreach( $determination_sql as $d_row )
			{
				$comp.=$composition[$d_row[csf('copmposition_id')]]." ".$d_row[csf('percent')]."% ";
			}
		}
		
		echo "document.getElementById('txt_batch_id').value 				= '".$row[csf("batch_id")]."';\n";
		echo "document.getElementById('txt_batch_no').value 				= '".$batch_arr[$row[csf("batch_id")]]."';\n";
		
		echo "document.getElementById('cbo_body_part').value 				= '".$row[csf("body_part_id")]."';\n";
		echo "document.getElementById('txt_fabric_desc').value 				= '".$comp."';\n";
		echo "document.getElementById('fabric_desc_id').value 				= '".$row[csf("fabric_description_id")]."';\n";
		echo "document.getElementById('txt_color').value 					= '".$color_arr[$row[csf("color_id")]]."';\n";
		echo "document.getElementById('txt_color_id').value 				= '".$row[csf("color_id")]."';\n";
		echo "document.getElementById('txt_gsm').value 						= '".$row[csf("gsm")]."';\n";
		echo "document.getElementById('txt_dia_width').value 				= '".$row[csf("width")]."';\n";
		echo "document.getElementById('txt_production_qty').value 			= '".$row[csf("receive_qnty")]."';\n";
		echo "document.getElementById('txt_reject_qty').value 				= '".$row[csf("reject_qty")]."';\n";
		echo "document.getElementById('txt_no_of_roll').value 				= '".$row[csf("no_of_roll")]."';\n";
		echo "document.getElementById('buyer_name').value 					= '".$buyer_name."';\n";
		echo "document.getElementById('buyer_id').value 					= '".$row[csf("buyer_id")]."';\n";
		echo "document.getElementById('cbo_machine_name').value 			= '".$row[csf("machine_no_id")]."';\n";
		echo "document.getElementById('txt_rack').value 					= '".$row[csf("rack_no")]."';\n";
		echo "document.getElementById('txt_shelf').value 					= '".$row[csf("shelf_no")]."';\n";
		echo "document.getElementById('hidden_receive_qnty').value 			= '".$row[csf("receive_qnty")]."';\n";
		echo "document.getElementById('all_po_id').value 					= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('previous_prod_id').value 			= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('product_id').value 					= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('update_dtls_id').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('update_trans_id').value 				= '".$row[csf("trans_id")]."';\n";
		echo "document.getElementById('cbo_dia_width_type').value 			= '".$row[csf("dia_width_type")]."';\n";
		
		$save_string='';
		if($roll_maintained==1)
		{
			$data_roll_array=sql_select("select id, po_breakdown_id, qnty, roll_no, barcode_no, reject_qnty from pro_roll_details where dtls_id='$id' and entry_form=37 and status_active=1 and is_deleted=0 order by id");
			foreach($data_roll_array as $row_roll)
			{ 
				if($save_string=="")
				{
					$save_string=$row_roll[csf("po_breakdown_id")]."**".$row_roll[csf("qnty")]."**".$row_roll[csf("roll_no")]."**".$row_roll[csf("id")]."**".$row_roll[csf("barcode_no")]."**".$row_roll[csf("reject_qnty")];
				}
				else
				{
					$save_string.=",".$row_roll[csf("po_breakdown_id")]."**".$row_roll[csf("qnty")]."**".$row_roll[csf("roll_no")]."**".$row_roll[csf("id")]."**".$row_roll[csf("barcode_no")]."**".$row_roll[csf("reject_qnty")];
				}
			}
		}
		else
		{
			$dataPoArray=sql_select("select po_breakdown_id,quantity,returnable_qnty from order_wise_pro_details where dtls_id='$id' and entry_form=37 and status_active=1 and is_deleted=0");
			foreach($dataPoArray as $row_po)
			{ 
				if($save_string=="")
				{
					$save_string=$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")]."********".$row_po[csf("returnable_qnty")];
				}
				else
				{
					$save_string.=",".$row_po[csf("po_breakdown_id")]."**".$row_po[csf("quantity")]."********".$row_po[csf("returnable_qnty")];
				}
			}
		}
		
		$order_nos='';
		if($row[csf("order_id")]!="")
		{
			if($db_type==0)
			{
				$order_nos=return_field_value("group_concat(po_number)","wo_po_break_down","id in(".$row[csf("order_id")].")");
			}
			else
			{
				$order_nos=return_field_value("LISTAGG(cast(po_number as varchar2(4000)), ',') WITHIN GROUP (ORDER BY id) as po_number","wo_po_break_down","id in(".$row[csf("order_id")].")","po_number");	
			}
			echo "get_php_form_data('".$row[csf("order_id")]."', 'load_color', 'requires/knit_finish_fabric_receive_controller' );\n";
		}
		
		//echo "document.getElementById('txt_grey_issue_challan_no').value 			= '".$row[csf("yarn_issue_challan_no")]."';\n";
		echo "document.getElementById('hidden_order_id').value 			= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('txt_order_no').value 			= '".$order_nos."';\n";
		echo "document.getElementById('save_data').value 				= '".$save_string."';\n";
		
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_finish_receive_entry',1,1);\n";  
		exit();
	}
}

if($action=="roll_maintained")
{
	$roll_maintained=return_field_value("fabric_roll_level","variable_settings_production","company_name='$data' and variable_list=3 and is_deleted=0 and status_active=1"); 
	if($roll_maintained==1) $roll_maintained=$roll_maintained; else $roll_maintained=0;
	
	echo "document.getElementById('roll_maintained').value 				= '".$roll_maintained."';\n";
	echo "reset_form('finishFabricEntry_1','list_fabric_desc_container','','','set_receive_basis();','cbo_company_id*cbo_receive_basis*txt_production_date*txt_challan_no*roll_maintained');\n";
	exit();	
}

if($action=="load_color")
{
	$sql="select c.color_name from wo_booking_mst a, wo_booking_dtls b, lib_color c where a.booking_no=b.booking_no and b.fabric_color_id=c.id and b.po_break_down_id in($data) and a.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.fabric_color_id, c.color_name";
	//echo $sql;die;
	echo "var str_color = [". substr(return_library_autocomplete( $sql, "color_name" ), 0, -1). "];\n";
	echo "$('#txt_color').autocomplete({
						 source: str_color
					  });\n";
	exit();	
}

if($action=="roll_duplication_check")
{
	$data=explode("**",$data);
	$po_id=$data[0];
	$roll_no=trim($data[1]);
	$roll_id=$data[2];
	
	if($roll_id=="" || $roll_id=="0")
	{
		$sql="select a.recv_number from inv_receive_master a, pro_roll_details b where a.id=b.mst_id and b.po_breakdown_id='$po_id' and b.roll_no='$roll_no' and a.is_deleted=0 and a.status_active=1 and b.entry_form=37 and b.is_deleted=0 and b.status_active=1";
	}
	else
	{
		$sql="select a.recv_number from inv_receive_master a, pro_roll_details b where a.id=b.mst_id and b.po_breakdown_id='$po_id' and b.roll_no='$roll_no' and a.is_deleted=0 and a.status_active=1 and b.entry_form=37 and b.id<>$roll_id and b.is_deleted=0 and b.status_active=1";
	}
	//echo $sql;
	$data_array=sql_select($sql,1);
	if(count($data_array)>0)
	{
		echo "1"."_".$data_array[0][csf('recv_number')];
	}
	else
	{
		echo "0_";
	}
	
	exit();	
}


if ($action=="finish_fabric_receive_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	//print_r ($data);

	$sql="select id, recv_number, company_id, receive_basis, booking_id, booking_no, booking_without_order, store_id, location_id, knitting_source, knitting_company, receive_date, challan_no, store_id from inv_receive_master where id='$data[1]' and company_id='$data[0]' and item_category=2 and entry_form=37";
	
	//echo $sql;die;
	$dataArray=sql_select($sql);
	$country_arr=return_library_array( "select id, country_name from  lib_country", "id", "country_name");
	$storeArr=return_library_array( "select id, store_name from  lib_store_location", "id", "store_name");
	$location_library=return_library_array( "select id, location_name from lib_location", "id", "location_name");
	$batch_color=return_library_array( "select id, color_id from pro_batch_create_mst", "id", "color_id");
	$machineArr=return_library_array( "select id, machine_no from lib_machine_name", "id", "machine_no");
	$po_array=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");
	$company_arr = return_library_array("select id, company_name from lib_company","id","company_name");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	$product_array=array();
	$product_sql = sql_select("select id, product_name_details, gsm, dia_width from product_details_master where item_category_id=2 and status_active=1 and is_deleted=0");
	foreach($product_sql as $row)
	{
		$product_array[$row[csf("id")]]['product_name_details']=$row[csf("product_name_details")];
		$product_array[$row[csf("id")]]['gsm']=$row[csf("gsm")];
		$product_array[$row[csf("id")]]['dia_width']=$row[csf("dia_width")];
	}
?>
<div style="width:930px;">
    <table width="900" cellspacing="0" align="right">
        <tr>
            <td colspan="6" align="center" style="font-size:22px"><strong><? echo $company_arr[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td colspan="6" align="center" style="font-size:14px">  
				<?
					$nameArray=sql_select( "select plot_no, level_no, road_no, block_no, country_id, province, city, zip_code, email, website from lib_company where id=$data[0] and status_active=1 and is_deleted=0"); 
					foreach ($nameArray as $result)
					{ 
					?>
						Plot No: <? echo $result['plot_no']; ?> 
						Level No: <? echo $result['level_no']?>
						Road No: <? echo $result['road_no']; ?> 
						Block No: <? echo $result['block_no'];?> 
						City No: <? echo $result['city'];?> 
						Zip Code: <? echo $result['zip_code']; ?> 
						Province No: <?php echo $result['province'];?> 
						Country: <? echo $country_arr[$result['country_id']]; ?><br> 
						Email Address: <? echo $result['email'];?> 
						Website No: <? echo $result['website'];
					}
                ?> 
            </td>  
        </tr>
        <tr>
            <td colspan="6" align="center" style="font-size:18px"><strong><u><? echo $data[2]; ?> Challan</u></strong></td>
        </tr>
        <tr>
        	<td width="120"><strong>Receive ID :</strong></td><td width="175px"><? echo $dataArray[0][csf('recv_number')]; ?></td>
            <td width="130"><strong>Receive Basis:</strong></td> <td width="175px"><? echo $receive_basis_arr[$dataArray[0][csf('receive_basis')]]; ?></td>
            <td width="125"><strong>Receive Date:</strong></td><td width="175px"><? echo change_date_format($dataArray[0][csf('receive_date')]); ?></td>
        </tr>
        <tr>
            <td><strong>Challan No:</strong></td><td><? echo $dataArray[0][csf('challan_no')]; ?></td>
            <td><strong>WO/PI/Production:</strong></td><td><? echo $dataArray[0][csf('booking_no')]; ?></td>
            <td><strong>Store Name:</strong></td><td><? echo $storeArr[$dataArray[0][csf('store_id')]]; ?></td>
        </tr>
         <tr>
            <td><strong>Dyeing Source:</strong></td><td><? echo $knitting_source[$dataArray[0][csf('knitting_source')]]; ?></td>
            <td><strong>Dyeing Company:</strong></td><td><p><? if ($dataArray[0][csf('knitting_source')]==1) echo $company_arr[$dataArray[0][csf('knitting_company')]]; else if ($dataArray[0][csf('knitting_source')]==3) echo $supplier_arr[$dataArray[0][csf('knitting_company')]]; ?></p></td>
            <td><strong>Location:</strong></td><td><? echo $location_library[$dataArray[0][csf('location_id')]]; ?></td>
        </tr>
        <tr style=" height:20px">
            <td  colspan="3" id="barcode_img_id"></td>
        </tr>
        <tr style=" height:20px">
            <td colspan="6">&nbsp;</td>
        </tr>
    </table>
       
    <div style="width:100%; margin-top:20px;">
    <table align="right" cellspacing="0" cellpadding="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="60">Batch No</th>
            <th width="70">Color</th>
            <th width="100">Order No</th>
            <th width="150">Fabric Des.</th>
            <th width="50">GSM</th>
            <th width="60">Dia/Width</th>
            <th width="80">QC Pass Qty</th>
            <th width="60">Reject Qty</th>
            <th width="60">Roll</th>
            <th width="50">Rack</th>
            <th width="50">Shelf</th>
            <th width="100">Machine</th>
            <th>Remarks</th>
        </thead>
        <tbody> 
	<?
	 $sql_dtls="select id, batch_id, prod_id, receive_qnty, reject_qty, no_of_roll, machine_no_id, rack_no, shelf_no, order_id, buyer_id from pro_finish_fabric_rcv_dtls where mst_id='$data[1]' and status_active=1 and is_deleted= 0";
	
	$sql_result= sql_select($sql_dtls);
	$i=1;
	foreach($sql_result as $row)
	{
		if ($i%2==0)$bgcolor="#E9F3FF";	 else $bgcolor="#FFFFFF";
		
		$po_no=array_unique(explode(",",$row[csf("order_id")]));
		$order_nos="";
		foreach($po_no as $val)
		{
			if ($order_nos=="") $order_nos=$po_array[$val]; else $order_nos.=", ".$po_array[$val];
		}
		?>
			<tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><? echo $i; ?></td>
                <td><? echo $batch_arr[$row[csf("batch_id")]]; ?></td>
                <td><? echo $color_arr[$batch_color[$row[csf("batch_id")]]]; ?></td>
                <td><div style="width:120px; word-wrap:break-word"><? echo $order_nos; ?></div></td>
                <td><div style="width:150px; word-wrap:break-word"><? echo $product_array[$row[csf("prod_id")]]['product_name_details']; ?></div></td>
                <td align="center"><? echo $product_array[$row[csf("prod_id")]]['gsm']; ?></td>
                <td align="center"><? echo $product_array[$row[csf("prod_id")]]['dia_width']; ?></td>
                <td align="right"><? echo number_format($row[csf("receive_qnty")],2); ?></td>
                <td align="right"><? echo number_format($row[csf("reject_qty")],2); ?></td>
                <td align="right"><? echo number_format($row[csf("no_of_roll")]); ?></td>
                <td><? echo $row[csf("rack_no")]; ?></td>
                <td><? echo $row[csf("shelf_no")]; ?></td>
                <td><? echo $machineArr[$row[csf("machine_no_id")]]; ?></td>
                <td><p><? //echo $row[csf("remarks")]; ?></p></td>
			</tr>
			<? $i++; 
			$totalRecQnty +=$row[csf("receive_qnty")];
			$totalRejQnty +=$row[csf("reject_qty")];
			$totalRoll +=$row[csf("no_of_roll")];
		} ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" align="right"><strong>Total :</strong></td>
                <td align="right"><?php echo number_format($totalRecQnty); ?></td>
                <td align="right"><?php echo number_format($totalRejQnty); ?></td>
                <td align="right"><?php echo number_format($totalRoll); ?></td>
                <td align="right" colspan="4"><?php // echo $totalAmount; ?></td>
            </tr>                           
        </tfoot>
      </table>
        <br>
		 <?
            echo signature_table(66, $data[0], "900px");
         ?>
      </div>
   </div>  
 <script type="text/javascript" src="../../../js/jquery.js"></script> 
    <script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
    <script>
		function generateBarcode( valuess )
		{
			var value = valuess;//$("#barcodeValue").val();
			// alert(value)
			var btype = 'code39';//$("input[name=btype]:checked").val();
			var renderer ='bmp';// $("input[name=renderer]:checked").val();
			 
			var settings = {
			  output:renderer,
			  bgColor: '#FFFFFF',
			  color: '#000000',
			  barWidth: 1,
			  barHeight: 30,
			  moduleSize:5,
			  posX: 10,
			  posY: 20,
			  addQuietZone: 1
			};
			//$("#barcode_img_id").html('11');
			 value = {code:value, rect: false};
			
			$("#barcode_img_id").show().barcode(value, btype, settings);
		} 
		generateBarcode('<? echo $data[3]; ?>');
	</script>
<?
exit();
}

if($action=="check_update_finishing_bill")
{
	$data=explode("**",$data);
	//print_r($data);die;
	$company_id=$data[0];
	$dyeing_source=$data[1];
	$dyeing_company=$data[2];
	$location_id=$data[3];
	$system_id=$data[4];
	$po_id=$data[5];
	$fabric_desc_id=$data[6];
	$body_part_id=$data[7];
	$product_id=$data[8];
	$color_id=$data[9];
	$batch_id=$data[10];
	
	$recv_chalan_num=return_field_value("recv_number_prefix_num"," inv_receive_master ","recv_number='$system_id' and company_id='$company_id' and entry_form=37 and status_active=1 and is_deleted=0","recv_number_prefix_num");
	
	//and a.bill_no='".trim($system_id)."'
	if ($dyeing_company=="") $dyeing_company_cond=""; else $dyeing_company_cond=" and a.party_id='$dyeing_company' ";
	if ($challan_no=="") $challan_no_cond=""; else $challan_no_cond=" and b.challan_no='$recv_chalan_num' ";
	if ($product_id=="") $product_id_cond=""; else $product_id_cond=" and b.item_id='$product_id' ";
	if ($po_id=="") $po_id_cond=""; else $po_id_cond=" and b.order_id='$po_id' ";
	if ($fabric_desc_id=="") $fabric_desc_id_cond=""; else $fabric_desc_id_cond=" and b.febric_description_id='$fabric_desc_id' ";
	if ($body_part_id=="") $body_part_id_cond=""; else $body_part_id_cond=" and b.body_part_id='$body_part_id' ";
	if ($color_id=="") $color_id_cond=""; else $color_id_cond=" and b.color_id='$color_id' ";
	if ($batch_id=="") $batch_id_cond=""; else $batch_id_cond=" and b.batch_id='$batch_id' ";
	//b.order_id='".$po_id."' and b.febric_description_id='".$fabric_desc_id."' and b.body_part_id='".$body_part_id."' and b.challan_no='$recv_chalan_num' and b.item_id='$product_id' and b.color_id='$color_id' and  a.party_source=1 and a.party_id='$dyeing_company' and
	
	if($dyeing_source==1)
	{
	 $sql="select a.id, a.company_id,a.bill_no from subcon_inbound_bill_mst a, subcon_inbound_bill_dtls b  where a.id=b.mst_id  and  a.company_id='$company_id' $dyeing_company_cond  $challan_no_cond $product_id_cond $po_id_cond $fabric_desc_id_cond $body_part_id_cond $color_id_cond $batch_id_cond and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 order by a.id desc";
	}
	
	$data_array=sql_select($sql,1);
	if(count($data_array)>0)
	{
		echo "1"."_".$data_array[0][csf('id')]."_".$data_array[0][csf('bill_no')];
	}
	else
	{
		echo "0"."_".$data_array[0][csf('id')]."_".$data_array[0][csf('bill_no')];
	}
	exit();	
}

if($action=="issue_challan_no_popup")
{
	echo load_html_head_contents("Issue Challan Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);	
	?> 
	<script>
	
		function js_set_value(id)
		{
			$('#issue_challan').val(id);
			parent.emailwindow.hide();
		}
    </script>
    <input type="hidden" name="issue_challan" id="issue_challan" value="" />
    <?
	if($db_type==0)
	{
		$year_cond="year(insert_date)as year";
	}
	else if ($db_type==2)
	{
		$year_cond="TO_CHAR(insert_date,'YYYY') as year";
	}
	$sql="select issue_number_prefix_num, issue_number, $year_cond from inv_issue_master where company_id=$cbo_company_id and entry_form=16 and status_active=1 and is_deleted=0 order by issue_number_prefix_num DESC";
	
	echo create_list_view("tbl_list_search", "System ID, Challan No,Year", "150,80,70","380","350",0, $sql , "js_set_value", "issue_number_prefix_num", "", 1, "0,0,0", $arr , "issue_number,issue_number_prefix_num,year", "",'setFilterGrid("tbl_list_search",-1);','0,0,0','',0) ;
	exit();
}

if($action=="issue_num_check")
{
	//echo $data;die;
	//echo "issue_number_prefix_num as issue_number_prefix_num","inv_issue_master","status_active=1 and is_deleted=0 and entry_form=16 and issue_number_prefix_num=$data";
	$issue_no=return_field_value("issue_number_prefix_num as issue_number_prefix_num","inv_issue_master","status_active=1 and is_deleted=0 and entry_form=16 and issue_number_prefix_num=$data","issue_number_prefix_num");
	echo $issue_no;
	exit();
}

?>