<?

header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');


$user_id=$_SESSION['logic_erp']['user_id'];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//---------------------------------------------------- Start---------------------------------------------------------------------------
$color_library=return_library_array("select id,color_name from lib_color", "id", "color_name");
$size_library=return_library_array("select id,size_name from lib_size", "id", "size_name");
$company_library=return_library_array("select id,company_name from lib_company", "id", "company_name");
$buyer_arr=return_library_array("select id, short_name from lib_buyer",'id','short_name');
$trim_group= return_library_array("select id, item_name from lib_item_group",'id','item_name');


if ($action=="load_drop_down_buyer")
{
	//$data=explode('_',$data);
	echo create_drop_down( "cbo_buyer_id", 150, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "",0);  
	exit();
}

if ($action=="style_popup")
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
		function check_all_data()
		{
			var row_num=$('#list_view tr').length-1;
			for(var i=1;  i<=row_num;  i++)
			{
				$("#tr_"+i).click();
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
		$('#txt_po_id').val( id );
		$('#txt_po_val').val( ddd );
	} 
		  
	</script>
	

 <input type="text" id="txt_po_id" />
 <input type="text" id="txt_po_val" />
     <?
	if ($data[0]==0) $company_name=""; else $company_name="company_name='$data[0]'";
	if ($data[1]==0) $buyer_name=""; else $buyer_name=" and buyer_name='$data[1]'";
	if($db_type==0) $year_field="YEAR(insert_date) as year,"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY') as year";
	else $year_field="";

	
	$sql = "select id,style_ref_no,job_no_prefix_num as job_prefix,$year_field from wo_po_details_master where $company_name $buyer_name"; 
	echo create_list_view("list_view", "Style Ref. No.,Job No,Year","200,100,100","450","310",0, $sql , "js_set_value", "id,style_ref_no", "", 1, "0", $arr, "style_ref_no,job_prefix,year", "","setFilterGrid('list_view',-1)","0","",1) ;	
	exit();	 
}

if ($action=="order_no_popup")
{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	//print ($data[1]);
	?>
	 <script>
	var selected_id = new Array, selected_name = new Array(); selected_attach_id = new Array();
	 
	function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		function check_all_data()
		{
			var row_num=$('#list_view tr').length-1;
			for(var i=1;  i<=row_num;  i++)
			{
				$("#tr_"+i).click();
			}
			
		}
		
	function js_set_value(id)
	{ //alert(id);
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
		$('#txt_po_id').val( id );
		$('#txt_po_val').val( ddd );
	} 
		  
	</script>
      <input type="text" id="txt_po_id" />
     <input type="text" id="txt_po_val" />
 <?
	if ($data[0]==0) $company_id=""; else $company_id=" and company_name=$data[0]";
	if ($data[1]==0) $buyer_id=""; else $buyer_id=" and buyer_name=$data[1]";
	if ($data[2]==0) $style=""; else $style=" and b.id in($data[2])";
	if($db_type==0) $year_field="YEAR(b.insert_date) as year"; 
	else if($db_type==2) $year_field="to_char(b.insert_date,'YYYY') as year";
	else $year_field="";

	$sql ="select distinct a.id,a.po_number,b.job_no_prefix_num as job_prefix,$year_field from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no $company_name  $buyer_name $style"; 
	echo create_list_view("list_view", "Order Number,Job No, Year","150,100,50","450","310",0, $sql , "js_set_value", "id,po_number", "", 1, "0", $arr, "po_number,job_prefix,year", "","setFilterGrid('list_view',-1)","0","",1) ;	
	exit();
}

if ($action=="report_generate_des")  // Item Description wise Search
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	/*if($db_type==0) $group_field="group by po_id,trim_group,description order by  po_id,trim_group"; 
	else if($db_type==2) $group_field="group by id, po_id,trim_group,description,buyer_name,job_no_prefix_num,job_no,style_ref_no,po_id,po_number,po_quantity,brand_sup_ref,req_qnty,cons_uom,rate order by po_id,trim_group";
	
	if($db_type==0) $group_field2="group by d.id order by b.id"; 
	else if($db_type==2) $group_field2="group by d.id,a.job_no_prefix_num, a.job_no, a.company_name, b.pub_shipment_date, b.po_quantity,c.id,d.cons, e.costing_per, a.buyer_name, a.style_ref_no, b.id,b.po_number, c.trim_group, c.description, c.brand_sup_ref,b.plan_cut,cc.order_uom,c.rate order by b.id";*/
	 
	//group by d.id,a.job_no_prefix_num, a.job_no, a.company_name, b.pub_shipment_date, b.po_quantity,c.id,d.cons, e.costing_per, a.buyer_name, a.style_ref_no, b.id,b.po_number, c.trim_group, c.description, c.brand_sup_ref,b.plan_cut,cc.order_uom,c.rate order by b.id
	$cbo_company=str_replace("'","",$cbo_company_id);
	$cbo_buyer=str_replace("'","",$cbo_buyer_id);
	$txt_style=str_replace("'","",$txt_style);
	//$txt_order_no=str_replace("'","",$txt_order_no);
	//$txt_order_id=str_replace("'","",$txt_order_no_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
	$buyer_arr = return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$trim_group= return_library_array( "select id, item_name from lib_item_group",'id','item_name');
	$order_arr = return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
	$item_des= return_library_array( "select id, item_description from inv_trims_entry_dtls",'id','item_description');
	
	ob_start();	
	?>
    <div style="width:1360px;">
    
        <table width="1360" cellspacing="0" cellpadding="0" border="0" rules="all" >
            <tr class="form_caption">
                <td colspan="18" align="center" style="border:none;font-size:16px; font-weight:bold"> <? echo $report_title; ?></td>
            </tr>
            <tr class="form_caption">
                <td colspan="18" align="center"><? echo $company_library[$cbo_company]; ?></td>
            </tr>
        </table>
         <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1340" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="70">Order No</th>
                <th width="60">Buyer Name</th>
                <th width="80">Style</th>
                <th width="50">RMG Qty.</th>
                <th width="65">RMG Qty(Dzn)</th>
				<th width="60">Prod. Id</th>
                <th width="130">Item Group</th>
				<th width="150">Descp.</th>
                <th width="40">UOM</th>
                <th width="70">Req. Qty</th>
                <th width="70">Recv. Qty</th>
                <th width="70">Recv.Value</th>
                <th width="70">Yet to Recv.</th>
                <th width="70">Issue Qty.</th>
                <th width="70">Left Over</th>
                <th width="40">Rate</th>
                <th>Left Over Val.</th>
             
            </thead>
        </table>
 <div style="width:1340px; overflow-y:scroll; max-height:350px;font-size:12px; overflow-x:hidden;" id="scroll_body">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1320" class="rpt_table"  id="tbl_header" >
           <tbody>
		   <?	
		   		if($db_type==0) $recv_grpby="group by b.po_breakdown_id,a.item_group_id,c.item_description"; 
				else if($db_type==2) $recv_grpby="group by b.po_breakdown_id,c.item_description,c.id,a.rate";
				
				if($db_type==0) $issue_grpby="group by b.po_breakdown_id,a.item_group_id,c.item_description"; 
				else if($db_type==2) $issue_grpby="group by b.po_breakdown_id,a.item_group_id,c.item_description,c.id,a.rate";
				
				
				if($db_type==0) $po_search="and FIND_IN_SET(po_number,'$txt_order_no')"; 
				else if($db_type==2) $po_search=" and po_number in ('$txt_order_no')";
				
				if($db_type==0) $po_search="and FIND_IN_SET(b.id,$txt_order_id)"; 
				else if($db_type==2) $po_search=" and b.id in (".$txt_order_id.")";
			
				
				if($db_type==2)
				{
				if(str_replace("'","",$txt_order_no_id)!="") $order_cond=" and b.id in(".str_replace("'","",$txt_order_no_id).")";
				else if(str_replace("'","",$txt_order_no)!="") $order_cond=" and b.po_number in('".str_replace("'","",$txt_order_no)."')"; 
    			
				}
				
				if ($cbo_buyer==0) $buyer_id=""; else $buyer_id=" and a.buyer_name=$cbo_buyer";
				//if ($txt_order_no=="") $order_no=""; else $order_no=$po_search;
				//if($txt_order_id="") $order_cond=""; else  $order_cond=$po_search; 
				if(str_replace("'","",$txt_style)!="") $style=" and a.id in(".str_replace("'","",$txt_style).")"; else $style="";
				if($db_type==0) $pub_ship_date_from=change_date_format($date_from,'yyyy-mm-dd');
				if($db_type==2) $pub_ship_date_from=change_date_format($date_from,'','',1);
				
				if($db_type==0) $pub_ship_date_to=change_date_format($date_to,'yyyy-mm-dd');
				if($db_type==2) $pub_ship_date_to=change_date_format($date_to,'','',1);
				
				
				if( $date_from==0 && $date_to==0 ) $pub_date=""; else $pub_date= "  and pub_shipment_date between '".$pub_ship_date_from."' and '".$pub_ship_date_to."'";
				$fabriccostArray=array();
				$fabriccostDataArray=sql_select("select job_no, costing_per_id from wo_pre_cost_dtls where status_active=1 and is_deleted=0  ");
					foreach($fabriccostDataArray as $fabRow)
					{
					 $fabriccostArray[$fabRow[csf('job_no')]]['costing_per_id']=$fabRow[csf('costing_per_id')];
					
					} 
					
				$i=1;
				$receive_qty_array=array();
				//$rate_qty_recv=array();
				$receive_prod_array=array();
				$issue_qty_array=array();
				$description_array=array();
				//$rate_qty_issue=array();
				$left_over=0;
				
				$receive_qty_data=sql_select("select b.po_breakdown_id,c.id as prod_id,c.item_description,sum(b.quantity) as quantity,a.rate from  inv_receive_master d,inv_trims_entry_dtls a ,order_wise_pro_details b,product_details_master c where d.id=a.mst_id and a.trans_id=b.trans_id and b.trans_type=1 and b.entry_form=24 and a.prod_id=c.id and d.company_id=$cbo_company and c.id=b.prod_id and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $recv_grpby");
				
				//$x=0;
				foreach($receive_qty_data as $row)
				{
					/*$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][$row[csf('item_description')]]['receive_qty']=$row[csf('quantity')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][$row[csf('item_description')]]['rate']=$row[csf('rate')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][$row[csf('item_description')]]['product']=$row[csf('prod_id')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]]['desc'].=$row[csf('item_description')].",";
					$total_recv_value=0;*/
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_description')]]['receive_qty']=$row[csf('quantity')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_description')]]['rate']=$row[csf('rate')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_description')]]['product']=$row[csf('prod_id')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_description')]]['description']=$row[csf('item_description')];
					//$x++;
				} //var_dump($receive_qty_array['3738']['1']);
				
				$issue_qty_data=sql_select("select b.po_breakdown_id,c.item_description, a.item_group_id,sum(b.quantity) as quantity , a.rate from inv_issue_master d, inv_trims_issue_dtls a , order_wise_pro_details b,product_details_master c where d.id=a.mst_id and a.trans_id=b.trans_id and b.trans_type=2 and b.entry_form=25 and a.status_active=1 and a.prod_id=c.id and  d.company_id=$cbo_company and c.id=b.prod_id and b.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $recv_grpby");
				foreach($issue_qty_data as $row)
				{
					$issue_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_description')]]['issue_qty']=$row[csf('quantity')];
					//$descrp=$issue_qty_array[$row[csf('item_description')]];
				}
								
				/*$sql="
				Select id,buyer_name,job_no_prefix_num,job_no,style_ref_no,po_id,po_number,po_quantity,trim_group as trim_group,description,brand_sup_ref,req_qnty,cons_uom,rate 
				from (
				select  d.id as id,
				a.job_no_prefix_num,
				a.job_no,
				a.company_name,
				b.pub_shipment_date,
				
				b.po_quantity,
				c.id as wo_pre_cost_trim_cost_dtls,
				d.cons,
				e.costing_per,
				a.buyer_name,
				a.style_ref_no,
				b.id as po_id,
				b.po_number,
				c.trim_group,
				c.description,
				c.brand_sup_ref,
				CASE e.costing_per WHEN 1 
				THEN round(((d.cons/12)*po_quantity),4) WHEN 2 
				THEN round(((d.cons/1)*po_quantity),4)  WHEN 3 
				THEN round(((d.cons/24)*po_quantity),4) WHEN 4 
				THEN round(((d.cons/36)*po_quantity),4) WHEN 5 
				THEN round(((d.cons/48)*po_quantity),4) ELSE 0 END as req_qnty,
				cc.order_uom as cons_uom,
				
				round((c.rate),8) as rate 
				from wo_po_details_master a, 
				wo_po_break_down b ,
				wo_pre_cost_mst e,
				wo_pre_cost_trim_cost_dtls c,
				lib_item_group cc, 
				wo_pre_cost_trim_co_cons_dtls d 
				
				where a.job_no=b.job_no_mst and  
				a.job_no=c.job_no and 
				a.job_no=e.job_no and  
				a.job_no=d.job_no and 
				c.id=d.wo_pre_cost_trim_cost_dtls_id and 
				b.id=d.po_break_down_id and 
				cc.id=c.trim_group and  
				a.company_name=$cbo_company 
				$buyer_id 
				$pub_date 
				
				$order_cond 
				$style  
				$group_field2
				) m  
				where  company_name=$cbo_company $pub_date  
				$group_field";*/
				$sql=" select b.id as po_id,a.buyer_name,a.company_name,a.job_no,sum(c.cons_dzn_gmts) as cons_dzn_gmts, a.style_ref_no,b.po_number,b.po_quantity,c.trim_group,c.cons_uom,c.description from wo_po_details_master a,wo_po_break_down b,wo_pre_cost_trim_cost_dtls c  where b.job_no_mst=a.job_no and a.job_no=c.job_no and a.company_name=$cbo_company $buyer_id 
				$pub_date 
				$order_no
				$order_cond 
				$style  group by b.id,c.description,c.trim_group, a.buyer_name,a.company_name,a.job_no,a.style_ref_no,b.po_number,b.po_quantity,c.cons_uom";
				//echo $sql;
				$sl=1; $i=1; $k=0;
				$total_left_value=0;
				$total_rec_value=0;$left_val=0;$total_left=0;
				$order_id_array=array();
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					$dzn_qnty=0;
						$costing_per_id=$fabriccostArray[$selectResult[csf('job_no')]]['costing_per_id'];
                        if($costing_per_id==1)
                        {
                            $dzn_qnty=12;
                        }
                        else if($costing_per_id==3)
                        {
                            $dzn_qnty=12*2;
                        }
                        else if($costing_per_id==4)
                        {
                            $dzn_qnty=12*3;
                        }
                        else if($costing_per_id==5)
                        {
                            $dzn_qnty=12*4;
                        }
                        else
                        {
                            $dzn_qnty=1;
                        }
						
						$req_amount=$selectResult[csf('cons_dzn_gmts')];
						//echo $dzn_qnty;
						$red_qty=($selectResult[csf('po_quantity')]/$dzn_qnty)*$req_amount;		
						
					//$desc=explode(",",substr($receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['desc'],0,-1));
					//foreach($desc as $description)
					//{
				?> 
					<tr bgcolor="<? echo $bgcolor; ?>"  onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                         <?
					if (!in_array($selectResult[csf('po_number')],$order_id_array) )
						{
							$k++;
				 	   ?><td width="30"> <? echo $k;?> </td>
						<td width="70" align="center"> <p><? echo $order_arr[$selectResult[csf('po_id')]];?></p></td>
						<td width="60" align="center"><p><? echo $buyer_arr[$selectResult[csf('buyer_name')]];?></p></td>
						<td width="80"> <p><? echo $selectResult[csf('style_ref_no')];?></p></td>
						<td width="50" align="right"> <? echo number_format($selectResult[csf('po_quantity')]);?> &nbsp;</td>
                        <? 
						$order_id_array[]=$selectResult[csf('po_number')];
						
						}
						else
						{
						?>
						<td width="30"> <? // echo $i;?> </td>
						<td width="70"> <? //echo $order_arr[$selectResult[csf('po_id')]];?></td>
						<td width="60"><? //echo $buyer_arr[$selectResult[csf('buyer_name')]];?></td>
						<td width="80"><? //echo $selectResult[csf('style_ref_no')];?></td>
						<td width="50" align="right"> <? //echo $selectResult[csf('po_quantity')];?> </td>	
						<?
						
                        } 
					?>
						<td width="65" align="right"><? echo number_format($selectResult[csf('po_quantity')]/12,0);?> &nbsp;</td>
						<td width="60" title="Prod. Id" align="center"><? echo  $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['product']; //$receive_prod_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]][prod_id]; ?></td>
						<td width="130" align="left"><p><? echo $trim_group[$selectResult[csf('trim_group')]]; ?></p></td>
						<td width="150" title="Item Description" align="center"><p> <? echo $description=$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['description']; ?></p></td>
						<td width="40" align="center"><? echo  $unit_of_measurement[$selectResult[csf('cons_uom')]]; ?></td>
						<td width="70" title="Req. Qty" align="right"><? echo number_format($red_qty,2); ?> &nbsp;</td>
						<td width="70"  align="right" title="Received Qty"><a href='#report_details' onClick="openmypage_des('<? echo $selectResult[csf('po_id')]; ?>','<? echo $selectResult[csf('trim_group')]; ?>','<? echo  $description;?>','receive_des_popup');"><? echo number_format($receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty'],2); ?> </a>  &nbsp;</td>
						<td width="70" title="<? echo "Rate: ".$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['rate']; ?>" align="right"> <? $rec_value= $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty']* $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['rate']; echo $rec_value; ?>   &nbsp;</td>
						<td width="70" title="yet" align="right"> <? $yet_recv=$red_qty-$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty']; echo number_format($yet_recv,2); ?> &nbsp;</td>
						<td width="70" align="right"><a href='#report_details' onClick="openmypage_des('<? echo $selectResult[csf('po_id')]; ?>','<? echo $selectResult[csf('trim_group')]; ?>','<? echo  $description ;?>','issue_des_popup');">
						<? echo number_format($issue_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['issue_qty'],2); ?></a>  &nbsp; 
						</td>
						<td width="70" title="Left Over"><? $left_over=$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty']-$issue_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['issue_qty']; echo number_format($left_over,2); ?> &nbsp;</td>
						<td width="40" title="Rate" align="right" > <? echo  number_format($rate=$rec_value/$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty'],2); ?> &nbsp;</td>
						<td title="Left Over Value" align="right"> <?  $total_left=$left_over*$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['rate']; echo  number_format($total_left,2); $left_val+=$total_left;  ?> &nbsp; </td>
					</tr>
				  <?
				$i++;
				 
				 $total_rec=$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['receive_qty']* $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('description')]]['rate'];
				 $total_rec_value+=$total_rec;
				 //}
			}
			?>     
           <tr>
               <td colspan="12" align="right"><b> Sum </b></td>
               <td align="right"><b><?  echo number_format($total_rec_value,2); ?></b> &nbsp;</td>
               <td>&nbsp; </td>
               <td>&nbsp; </td>
               <td>&nbsp; </td>
               <td align="right"> <b> Sum </b></td>
               <td align="right"><b><? echo number_format($left_val,2); ?></b>&nbsp;</td>
           </tr>    
        </tbody>
    </table>
  
<?
    
}
?>
 
   </div>
  </div>
<?
if ($action=="report_generate")// item group wise
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$cbo_company=str_replace("'","",$cbo_company_id);
	$cbo_buyer=str_replace("'","",$cbo_buyer_id);
	//$txt_style_id=str_replace("'","",$txt_style);
	$txt_style=str_replace("'","",$txt_style);

	//$txt_style=str_replace("'","",$txt_style);
	$txt_order_no=str_replace("'","",$txt_order_no);
	$txt_order_id=str_replace("'","",$txt_order_no_id);
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	
	if($db_type==0) $group_field="group by po_id,trim_group,description order by  po_id,trim_group"; 
	//else if($db_type==2) $group_field="group by id, po_id,trim_group,description,buyer_name,job_no_prefix_num,job_no,style_ref_no,po_id,po_number,po_quantity,req_qnty,cons_uom,rate order by po_id,trim_group";
	
	else if($db_type==2) $group_field="group by  po_id,trim_group order by po_id,trim_group";
	
	if($db_type==0) $group_field2="group by d.id order by b.id"; 
	else if($db_type==2) $group_field2="group by d.id,a.job_no_prefix_num, a.job_no, a.company_name, b.pub_shipment_date, b.po_quantity,c.id,d.cons, e.costing_per, a.buyer_name, a.style_ref_no, b.id,b.po_number, c.trim_group, c.description, c.brand_sup_ref,b.plan_cut,cc.order_uom,c.rate order by b.id";
	
	$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
	$buyer_arr = return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$trim_group= return_library_array( "select id, item_name from lib_item_group",'id','item_name');
	$order_arr = return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
	//print_r( $order_arr);die;
	ob_start();	
	?>
    <fieldset style="width:1340px;">
        <table width="1340">
            <tr class="form_caption">
                <td colspan="15" align="center" style="border:none;font-size:16px; font-weight:bold"> <? echo $report_title; ?></td>
            </tr>
            <tr class="form_caption">
                <td colspan="15" align="center"><? echo $company_library[$cbo_company]; ?></td>
            </tr>
        </table>
         <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1337" class="rpt_table" >
            <thead>
                <th width="30">SL </th>
                <th width="100">Order No</th>
                <th width="80">Buyer Name</th>
                <th width="80">Style</th>
                <th width="80">RMG Qty</th>
                <th width="80">RMG Qty(Dzn)</th>
                <th width="200">Item Group</th>
                <th width="40">UOM</th>
                <th width="80">Req. Qty</th>
                <th width="80">Recv. Qty</th>
                <th width="80">Recv. Value</th>
                <th width="80">Yet to Rev.</th>
                <th width="80">Issue Qty.</th>
                <th width="80">Left Over</th>
                <th width="40">Rate</th>
                <th width="">Left Over Val.</th>
            </thead>
        </table>
        <div style="width:1337px; overflow-y:scroll; max-height:350px;font-size:12px; " id="scroll_body">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1320px" class="rpt_table" id="tbl_issue_status" >
           <tbody>
		   <?
				// if ($cbo_company==0) $cbo_company1=""; else $cbo_company1="  company_name=$cbo_company";
				if($db_type==0) $po_search="and FIND_IN_SET(po_number,'$txt_order_no')"; 
				else if($db_type==2) $po_search=" and b.po_number in ('".$txt_order_no."')";
			
				if($db_type==0) $po_id_search="and FIND_IN_SET(b.id,$txt_order_id)"; 
				else if($db_type==2) $po_id_search=" and b.id in ('".$txt_order_id."')";
				
				if($db_type==2)
				{
				if(str_replace("'","",$txt_order_no_id)!="") $order_cond=" and b.id in(".str_replace("'","",$txt_order_no_id).")";
				else if(str_replace("'","",$txt_order_no)!="") $order_cond=" and b.po_number in('".str_replace("'","",$txt_order_no)."')"; 
    			else $order_cond="";
				}
				
				
				if ($cbo_buyer==0) $buyer_id=""; else $buyer_id=" and a.buyer_name=$cbo_buyer";
				//if ($txt_order_no=="") $order_no=""; else $order_no=$po_search;
				//if($txt_order_id="") $order_cond=""; else  $order_cond="  and FIND_IN_SET(b.id,$txt_order_id)"; 
				//if ($txt_style_id=="") $style=""; else $style="  and  FIND_IN_SET( style_ref_no,'$txt_style_id' )";
				if(str_replace("'","",$txt_style)!="") $style=" and a.id in(".str_replace("'","",$txt_style).")"; else $style="";
				if($db_type==0) $pub_ship_date_from=change_date_format($date_from,'yyyy-mm-dd');
				if($db_type==2) $pub_ship_date_from=change_date_format($date_from,'','',1);
			
				if($db_type==0) $pub_ship_date_to=change_date_format($date_to,'yyyy-mm-dd');
				if($db_type==2) $pub_ship_date_to=change_date_format($date_to,'','',1);
				
				
				if( $date_from==0 && $date_to==0 ) $pub_date=""; else $pub_date= "  and b.pub_shipment_date between '".$pub_ship_date_from."' and '".$pub_ship_date_to."'";
				$fabriccostArray=array();
				$fabriccostDataArray=sql_select("select job_no, costing_per_id from wo_pre_cost_dtls where status_active=1 and is_deleted=0  ");
					foreach($fabriccostDataArray as $fabRow)
					{
					 $fabriccostArray[$fabRow[csf('job_no')]]['costing_per_id']=$fabRow[csf('costing_per_id')];
					
					} 
				
				
				$i=1;
				$receive_qty_array=array();
				$issue_qty_array=array();
				$left_over=0;
				
				$receive_qty_data=sql_select("select b.po_breakdown_id, a.item_group_id,sum(b.quantity) as quantity , a.rate  from  inv_receive_master c,product_details_master d,inv_trims_entry_dtls a , order_wise_pro_details b where a.mst_id=c.id and a.trans_id=b.trans_id and a.prod_id=d.id and b.trans_type=1 and b.entry_form=24 and c.company_id=$cbo_company and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id, a.item_group_id,a.rate");
				foreach($receive_qty_data as $row)
				{
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]]['receive_qty']=$row[csf('quantity')];
					$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]]['rate']=$row[csf('rate')];
					//$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][value]+=$row[csf('rate')];
					$total_recv_value=0;
				}
				
				$issue_qty_data=sql_select("select b.po_breakdown_id, a.item_group_id,sum(b.quantity) as quantity , a.rate from  inv_issue_master d,product_details_master p,inv_trims_issue_dtls a , order_wise_pro_details b where a.mst_id=d.id and a.prod_id=p.id and a.trans_id=b.trans_id and b.trans_type=2 and b.entry_form=25 and d.company_id=$cbo_company and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_breakdown_id, a.item_group_id,a.rate");
				foreach($issue_qty_data as $row)
				{
					$issue_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]]['issue_qty']=$row[csf('quantity')];
					$issue_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]]['rate']=$row[csf('rate')];
					//$receive_qty_array[$row[csf('po_breakdown_id')]][$row[csf('item_group_id')]][value]+=$row[csf('rate')];
				}
								
				/*$sql="
				Select max(id),max(buyer_name),max(job_no_prefix_num),min(job_no),min(style_ref_no),max(po_id),min(po_number),min(po_quantity),max(trim_group) as trim_group,min(req_qnty),min(cons_uom),max(rate) 
				from (
				select  d.id as id,
				a.job_no_prefix_num,
				a.job_no,
				a.company_name,
				b.pub_shipment_date,
				
				b.po_quantity,
				c.id as wo_pre_cost_trim_cost_dtls,
				d.cons,
				e.costing_per,
				a.buyer_name,
				a.style_ref_no,
				b.id as po_id,
				b.po_number,
				c.trim_group,
				c.description,
				c.brand_sup_ref,
				CASE e.costing_per WHEN 1 
				THEN round(((d.cons/12)*po_quantity),4) WHEN 2 
				THEN round(((d.cons/1)*po_quantity),4)  WHEN 3 
				THEN round(((d.cons/24)*po_quantity),4) WHEN 4 
				THEN round(((d.cons/36)*po_quantity),4) WHEN 5 
				THEN round(((d.cons/48)*po_quantity),4) ELSE 0 END as req_qnty,
				cc.order_uom as cons_uom,
				
				round((c.rate),8) as rate 
				from wo_po_details_master a, 
				wo_po_break_down b ,
				wo_pre_cost_mst e,
				wo_pre_cost_trim_cost_dtls c,
				lib_item_group cc, 
				wo_pre_cost_trim_co_cons_dtls d 
				
				where a.job_no=b.job_no_mst and  
				a.job_no=c.job_no and 
				a.job_no=e.job_no and  
				a.job_no=d.job_no and 
				c.id=d.wo_pre_cost_trim_cost_dtls_id and 
				b.id=d.po_break_down_id and 
				cc.id=c.trim_group and  
				a.company_name=$cbo_company 
				$buyer_id 
				$pub_date 
				$order_cond 
				$style  
				$group_field2
				) m  
				where  company_name=$cbo_company $pub_date  
				$group_field";*/
				
				$sql=" select b.id as po_id,a.buyer_name,a.company_name,a.job_no,sum(c.cons_dzn_gmts) as cons_dzn_gmts, a.style_ref_no,b.po_number,b.po_quantity,c.trim_group,c.cons_uom from wo_po_details_master a,wo_po_break_down b,wo_pre_cost_trim_cost_dtls c  where b.job_no_mst=a.job_no and a.job_no=c.job_no and a.company_name=$cbo_company
				$buyer_id 
				$pub_date 
				$order_cond 
		
				$style  group by b.id,c.trim_group,a.buyer_name,a.company_name,a.job_no,a.style_ref_no,b.po_number,b.po_quantity,c.trim_group,c.cons_uom";
				//echo $sql;
			
				$sl=1; $i=1; $k=0;
				$total_left_value=0;
				$total_rec_value=0;$left_val=0;$total_left=0;
				$order_id_array=array();
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
						
					$dzn_qnty=0;
						$costing_per_id=$fabriccostArray[$selectResult[csf('job_no')]]['costing_per_id'];
                        if($costing_per_id==1)
                        {
                            $dzn_qnty=12;
                        }
                        else if($costing_per_id==3)
                        {
                            $dzn_qnty=12*2;
                        }
                        else if($costing_per_id==4)
                        {
                            $dzn_qnty=12*3;
                        }
                        else if($costing_per_id==5)
                        {
                            $dzn_qnty=12*4;
                        }
                        else
                        {
                            $dzn_qnty=1;
                        }
						
						$req_amount=$selectResult[csf('cons_dzn_gmts')];
						//echo $dzn_qnty;
						$red_qty=($selectResult[csf('po_quantity')]/$dzn_qnty)*$req_amount;	
				?> 
					<tr bgcolor="<? echo $bgcolor; ?>"  onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
						
                         <?
					if (!in_array($selectResult[csf('po_number')],$order_id_array) )
					{ $k++;
				  ?>	<td width="30"> <? echo $k;?> </td>
						<td width="100" align="center"><p> <? echo $order_arr[$selectResult[csf('po_id')]];?></p></td>
						<td width="80" align="center"><p><? echo $buyer_arr[$selectResult[csf('buyer_name')]];?></p></td>
						<td width="80" align="center"><p><? echo $selectResult[csf('style_ref_no')];?>/<p></td>
						<td width="80" align="right"> <? echo number_format($selectResult[csf('po_quantity')]);?> &nbsp;</td>
                        <? 
						$order_id_array[]=$selectResult[csf('po_number')];
						}
						else
						{
						?>
						<td width="30"> <? // echo $i;?> </td>
						<td width="100"> <? //echo $order_arr[$selectResult[csf('po_id')]];?></td>
						<td width="80"><? //echo $buyer_arr[$selectResult[csf('buyer_name')]];?></td>
						<td width="80"><? //echo $selectResult[csf('style_ref_no')];?></td>
						<td width="80" align="right"> <? //echo $selectResult[csf('po_quantity')];?> </td>	
						<?
                        }
                        					
					?>
						<td width="80" align="right"><? echo number_format($selectResult[csf('po_quantity')]/12,0); ?> &nbsp;</td>
						<td width="200" align="left"><p><? echo $trim_group[$selectResult[csf('trim_group')]]; ?></p></td>
						<td width="40" align="center"> <? echo $unit_of_measurement[$selectResult[csf('cons_uom')]];   ?></td>
						<td width="80"  align="right"><? echo number_format($red_qty,2); //$total_req+=$selectResult[csf('req_qnty')];?> &nbsp;</td>
						<td width="80"  align="right"><a href='#report_details' onClick="openmypage('<? echo $selectResult[csf('po_id')]; ?>','<? echo $selectResult[csf('trim_group')]; ?>','receive_popup');"><? echo number_format($receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty'],2); ?> </a>   &nbsp;</td>
						<td width="80" title="<? echo "Rate: ".$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['rate']; ?>" align="right"> <? $rec_value= $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty']* $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['rate']; echo number_format($rec_value,2); ?> &nbsp;  </td>
						<td width="80" title="yet" align="right"> <? $yet_recv=$red_qty-$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty']; echo number_format($yet_recv,2); ?> &nbsp;</td>
						<td width="80" align="right">
                        <a href='#report_details' onClick="openmypage('<? echo $selectResult[csf('po_id')]; ?>','<? echo $selectResult[csf('trim_group')]; ?>','issue_popup');">
						<? echo number_format($issue_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['issue_qty'],2); ?></a>
						 
						</td>
						<td width="80" title="Left Over" align="right"><? $left_over=$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty']-$issue_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['issue_qty']; echo number_format($left_over,2); ?> &nbsp;</td>
						<td width="40" title="Rate" align="right" ><? echo number_format($rec_value/$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty'],2); ?> &nbsp;</td>
						<td  title="Left Over Value" align="right"> <?  $total_left=$left_over*$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['rate']; echo  number_format($total_left,2); $left_val+=$total_left;  ?> &nbsp; </td>
					</tr>
				  <?
				 $i++;
				 
				 $total_rec=$receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['receive_qty']* $receive_qty_array[$selectResult[csf('po_id')]][$selectResult[csf('trim_group')]]['rate'];
				 $total_rec_value+=$total_rec;
			}
			?>     
           <tr>
               <td colspan="10" align="right"><b> Sum </b> </td>
               <td align="right"> <b><?  echo number_format($total_rec_value,2); ?> </b> &nbsp;</td>
               <td>&nbsp; </td>
               <td>&nbsp; </td>
               <td>&nbsp; </td>
               <td align="right"> <b> Sum </b></td>
               <td align="right" > <b><? echo number_format($left_val,2); ?> </b> &nbsp;</td>
           </tr>    
        </tbody>
    </table>
    </div>
    </fieldset>
<?
 
    $html = ob_get_contents();
    ob_clean();
    //$new_link=create_delete_report_file( $html, 2, $delete, "../../../" );
    foreach (glob("*.xls") as $filename) {
    //if( @filemtime($filename) < (time()-$seconds_old) )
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

if($action=="receive_popup")
{
	echo load_html_head_contents("Receive Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
<fieldset style="width:470px; margin-left:3px">
		<div id="scroll_body" align="center">
			<table border="1" class="rpt_table" rules="all" width="450" cellpadding="0" cellspacing="0" align="center">
				<thead>
                    <th width="30">Sl</th>
                    <th width="100">Receive ID</th>
                    <th width="75">Receive Date</th>
                    <th width="80">Recv. Qty</th>
				</thead>
                <tbody>
                <?
					$product_arr=return_library_array( "select id, product_name_details from product_details_master", "id", "product_name_details"  );
					$i=1;
					$mrr_sql="select a.id, a.recv_number, a.receive_date, SUM(c.quantity) as quantity
					from inv_receive_master a, inv_trims_entry_dtls b, order_wise_pro_details c 
					where a.id=b.mst_id  and a.entry_form=24 and c.entry_form=24  and b.id=c.dtls_id and c.trans_type=1  and  c.po_breakdown_id in($po_id)  and a.company_id='$companyID' and b.item_group_id='$item_group' and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 group by    c.po_breakdown_id,b.item_group_id,a.recv_number,a.id,a.receive_date";
					
					//echo $mrr_sql;
					$dtlsArray=sql_select($mrr_sql);
					
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?></p></td>
                            <td width="100"><p><? echo $row[csf('recv_number')]; ?></p></td>
                            <td width="75"><p><? echo change_date_format($row[csf('receive_date')]); ?></p></td>
                           
                            <td width="80" align="right"><p><? echo number_format($row[csf('quantity')],2); ?></p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('quantity')];
						$i++;
					}
				?>
                </tbody>
                <tfoot>
                	<tr class="tbl_bottom">
                    	<td colspan="3" align="right">Total</td>
                        <td align="right"><? echo number_format($tot_qty,2); ?>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </fieldset>
    <?
	exit();
}
if($action=="receive_des_popup")
{
	echo load_html_head_contents("Receive Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<fieldset style="width:470px; margin-left:3px">
		<div id="scroll_body" align="center">
			<table border="1" class="rpt_table" rules="all" width="450" cellpadding="0" cellspacing="0" align="center">
				<thead>
                    <th width="30">Sl</th>
                    <th width="100">Receive ID</th>
                    <th width="75">Receive Date</th>
                    <th width="80">Recv.Qty</th>
				</thead>
                <tbody>
                <?
					$product_arr=return_library_array( "select id, product_name_details from product_details_master", "id", "product_name_details"  );
					$i=1;
					$mrr_sql="select a.id, a.recv_number, a.receive_date, b.prod_id,p.item_description, SUM(c.quantity) as quantity
					from  inv_receive_master a, inv_trims_entry_dtls b, order_wise_pro_details c,product_details_master p
					where a.id=b.mst_id  and p.id=b.prod_id and a.entry_form=24 and c.entry_form=24  and b.id=c.dtls_id and c.trans_type=1 and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and  c.po_breakdown_id in($po_id)  and a.company_id='$companyID' and b.item_group_id='$item_group' and p.item_description='$des_prod' group by c.po_breakdown_id,b.item_group_id,p.item_description,a.id, a.recv_number, a.receive_date, b.prod_id ";
					//echo $mrr_sql;
					$dtlsArray=sql_select($mrr_sql);
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?></p></td>
                            <td width="100"><p><? echo $row[csf('recv_number')]; ?></p></td>
                            <td width="75"><p><? echo change_date_format($row[csf('receive_date')]); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($row[csf('quantity')],2); ?></p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('quantity')];
						$i++;
					}
				?>
                </tbody>
                <tfoot>
                	<tr class="tbl_bottom">
                    	<td colspan="3" align="right">Total</td>
                        <td align="right"><? echo number_format($tot_qty,2); ?>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </fieldset>
    <?
	exit();
}
if($action=="issue_des_popup")
{
	echo load_html_head_contents("Issue Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<fieldset style="width:470px; margin-left:3px">
		<div id="scroll_body" align="center">
			<table border="1" class="rpt_table" rules="all" width="450" cellpadding="0" cellspacing="0" align="center">
				<thead>
                    <th width="30">Sl</th>
                    <th width="100">Issue ID</th>
                    <th width="75">Issue Date</th>
                    <th width="80">Issue Qty</th>
				</thead>
                <tbody>
                <?
					$product_arr=return_library_array( "select id, product_name_details from product_details_master", "id", "product_name_details"  );
					$i=1;
					$mrr_sql="select a.id, a.issue_number, a.issue_date, b.prod_id,p.item_description, SUM(c.quantity) as quantity
					from  inv_issue_master a,inv_trims_issue_dtls b, order_wise_pro_details c,product_details_master p 
					where a.id=b.mst_id  and a.entry_form=25 and p.id=b.prod_id and b.id=c.dtls_id and c.trans_type=2 and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and  c.po_breakdown_id in($po_id)  and a.company_id='$companyID' and p.item_group_id='$item_group' and p.item_description='$des_prod' group by c.po_breakdown_id,p.item_group_id,p.item_description,a.issue_number,a.id,a.issue_date, b.prod_id ";
					
					//echo $mrr_sql;
					$dtlsArray=sql_select($mrr_sql);
					
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?></p></td>
                            <td width="100"><p><? echo $row[csf('issue_number')]; ?></p></td>
                            <td width="75"><p><? echo change_date_format($row[csf('issue_date')]); ?></p></td>
                           
                            <td width="80" align="right"><p><? echo number_format($row[csf('quantity')],2); ?></p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('quantity')];
						$i++;
					}
				?>
                </tbody>
                <tfoot>
                	<tr class="tbl_bottom">
                    	<td colspan="3" align="right">Total</td>
                        <td align="right"><? echo number_format($tot_qty,2); ?>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </fieldset>
    <?
	exit();
}
if($action=="issue_popup")
{
	echo load_html_head_contents("Issue Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
	<fieldset style="width:470px; margin-left:3px">
		<div id="scroll_body" align="center">
			<table border="1" class="rpt_table" rules="all" width="450" cellpadding="0" cellspacing="0" align="center">
				<thead>
                    <th width="30">Sl</th>
                    <th width="100">Issue ID</th>
                    <th width="75">Issue Date</th>
                    <th width="80">Issue Qty</th>
				</thead>
                <tbody>
                <?
					$product_arr=return_library_array( "select id, product_name_details from product_details_master", "id", "product_name_details"  );
					$i=1;
					$mrr_sql="select a.id, a.issue_number, a.issue_date,SUM(c.quantity) as quantity
					from  inv_issue_master a,inv_trims_issue_dtls b, order_wise_pro_details c,product_details_master p 
					where a.id=b.mst_id  and a.entry_form=25 and p.id=b.prod_id and b.id=c.dtls_id and c.trans_type=2 and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and  c.po_breakdown_id in($po_id)  and a.company_id='$companyID' and p.item_group_id='$item_group' group by c.po_breakdown_id,p.item_group_id,a.issue_number,a.id,a.issue_date ";
					//echo $mrr_sql;
					$dtlsArray=sql_select($mrr_sql);
					
					foreach($dtlsArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";	
						?>
						<tr bgcolor="<? echo  $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
							<td width="30"><p><? echo $i; ?></p></td>
                            <td width="100"><p><? echo $row[csf('issue_number')]; ?></p></td>
                            <td width="75"><p><? echo change_date_format($row[csf('issue_date')]); ?></p></td>
                           
                            <td width="80" align="right"><p><? echo number_format($row[csf('quantity')],2); ?></p></td>
                        </tr>
						<?
						$tot_qty+=$row[csf('quantity')];
						$i++;
					}
				?>
                </tbody>
                <tfoot>
                	<tr class="tbl_bottom">
                    	<td colspan="3" align="right">Total</td>
                        <td align="right"><? echo number_format($tot_qty,2); ?>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </fieldset>
    <?
	exit();
}

?>