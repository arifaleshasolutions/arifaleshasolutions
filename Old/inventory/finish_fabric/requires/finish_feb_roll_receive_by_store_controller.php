
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
include('../../../includes/common.php');
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
$batch_name_array=return_library_array( "select id, batch_no from  pro_batch_create_mst", "id", "batch_no");
$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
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
		if($db_type==0) $year_cond="YEAR(insert_date)"; 
		else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
		else $year_cond="";//defined Later
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FFRR', date("Y",time()), 5, "select recv_number_prefix, recv_number_prefix_num from  inv_receive_mas_batchroll where company_id=$cbo_company_id and entry_form=68 and $year_cond=".date('Y',time())." order by id desc ", "recv_number_prefix","recv_number_prefix_num"));
		
		$id=return_next_id( "id", "inv_receive_mas_batchroll", 1 ) ;
		$field_array="id,recv_number_prefix,recv_number_prefix_num ,recv_number,entry_form,receive_date,company_id,dyeing_source,
		dyeing_company,challan_no,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',68,".$txt_delivery_date.",".$cbo_company_id.",".$cbo_knitting_source.",".$knit_company_id.",".$txt_challan_no.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		$field_array_dtls="id, mst_id,roll_id,prod_id,body_part_id,febric_description_id,gsm,width,roll_wgt,buyer_id,job_no,order_id,width_dai_type,
		color_id,room,rack,self,inserted_by, insert_date";
		$field_array_roll="id, mst_id, dtls_id, po_breakdown_id, entry_form,roll_id, roll_no,barcode_no,reject_qnty,qnty,qc_pass_qnty, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_grey_batch_dtls", 1 );
		$id_roll = return_next_id( "id", "pro_roll_details", 1 );
		for($j=1;$j<=$tot_row;$j++)
		{ 	
		   $activeId="activeId_".$j;
		   if($$activeId==1)
		   {
			$rollId="rollId_".$j;
			$buyerId="buyerId_".$j;
			$bodyPart="bodyPart_".$j;
			$colorId="colorId_".$j;
			$deterId="deterId_".$j;
			$productId="productId_".$j;
			$orderId="orderId_".$j;
			$rollGsm="rollGsm_".$j;
			$rollDia="rolldia_".$j;
			$job_no="job_no_".$j;
			$rollwgt="rollQty_".$j;
			$rolldia="rolldia_".$j;
			$barcodeNo="barcodeNo_".$j;
			$rollNo="rollNo_".$j;
			$currentWgt="currentWgt_".$j;
			$rejectQty="rejectQty_".$j;
			$barcodeNo="barcodeNo_".$j;
			$wideTypeId="wideTypeId_".$j;
			$room="room_".$j;
			$rack="rack_".$j;
			$self="self_".$j;
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",".$id.",".$dtls_id.",'".$$orderId."',68,'".$$rollId."','".$$rollNo."','".$$barcodeNo."','".$$rejectQty."',
			'".$$rollwgt."','".$$currentWgt."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$dtls_id.",".$id.",".$$rollId.",'".$$productId."','".$$bodyPart."','".$$deterId."','".$$rollGsm."','".$$rollDia."'
			,'".$$currentWgt."','".$$buyerId."','".$$job_no."','".$$orderId."','".$$wideTypeId."','".$$colorId."','".$$room."','".$$rack."','".$$self."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_roll=$id_roll+1;
			$dtls_id = $dtls_id+1;
		   }
		}
		$rID=sql_insert("inv_receive_mas_batchroll",$field_array,$data_array,0);
		$rID2=sql_insert(" pro_roll_details",$field_array_roll,$data_array_roll,0);
		$rID3=sql_insert("pro_grey_batch_dtls",$field_array_dtls,$data_array_dtls,1);
		if($db_type==0)
		{
			if($rID && $rID2 && $rID3)
			{
			mysql_query("COMMIT");  
			echo "0**".$id."**".$new_mrr_number[0];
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
			echo "0**".$id."**".$new_mrr_number[0]."**".substr($barcodeNos,0,-1);
			}
			else
			{
			oci_rollback($con);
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
		$field_array="receive_date*updated_by*update_date";
		$data_array="".$txt_delivery_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		$field_array_dtls="id, mst_id,roll_id,prod_id,body_part_id,febric_description_id,gsm,width,roll_wgt,buyer_id,job_no,order_id,width_dai_type,
		color_id,room,rack,self,inserted_by, insert_date";
		$field_array_roll="id, mst_id, dtls_id, po_breakdown_id, entry_form,roll_id, roll_no,barcode_no,reject_qnty,qnty,qc_pass_qnty, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 );
		$dtls_id = return_next_id( "id", "pro_grey_batch_dtls", 1 );
		for($j=1;$j<=$tot_row;$j++)
		{
		   $activeId="activeId_".$j;
		   if($$activeId==1)
		   {
			$rollId="rollId_".$j;
			$buyerId="buyerId_".$j;
			$bodyPart="bodyPart_".$j;
			$colorId="colorId_".$j;
			$deterId="deterId_".$j;
			$productId="productId_".$j;
			$orderId="orderId_".$j;
			$rollGsm="rollGsm_".$j;
			$rollDia="rolldia_".$j;
			$job_no="job_no_".$j;
			$rollwgt="rollQty_".$j;
			$rolldia="rolldia_".$j;
			$barcodeNo="barcodeNo_".$j;
			$rollNo="rollNo_".$j;
			$currentWgt="currentWgt_".$j;
			$rejectQty="rejectQty_".$j;
			$barcodeNo="barcodeNo_".$j;
			$wideTypeId="wideTypeId_".$j;
			$room="room_".$j;
			$rack="rack_".$j;
			$self="self_".$j;
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",".$update_id.",".$dtls_id.",'".$$orderId."',68,'".$$rollId."','".$$rollNo."','".$$barcodeNo."','".$$rejectQty."',
			'".$$rollwgt."','".$$currentWgt."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$dtls_id.",".$update_id.",".$$rollId.",'".$$productId."','".$$bodyPart."','".$$deterId."','".$$rollGsm."','".$$rollDia."'
			,'".$$currentWgt."','".$$buyerId."','".$$job_no."','".$$orderId."','".$$wideTypeId."','".$$colorId."','".$$room."','".$$rack."','".$$self."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_roll=$id_roll+1;
			$dtls_id = $dtls_id+1;
		   }
		}
		
		$flag=0;
		$rID=sql_update("inv_receive_mas_batchroll",$field_array,$data_array,"id",$update_id,0);
		if($rID) $flag=1; else $flag=50;
		$rID2=execute_query("delete from pro_grey_batch_dtls where mst_id=$update_id ");
		if($flag==1) { if($rID2) $flag=1; else $flag=10; }
		$rID3=execute_query("delete from pro_roll_details where mst_id=$update_id and entry_form=68");
		if($flag==1) { if($rID3) $flag=1; else $flag=20; }
		$rID4=sql_insert(" pro_roll_details",$field_array_roll,$data_array_roll,0);
		if($flag==1) { if($rID4) $flag=1; else $flag=30; }
		$rID5=sql_insert("pro_grey_batch_dtls",$field_array_dtls,$data_array_dtls,1);
		if($flag==1) { if($rID5) $flag=1; else $flag=40; }
		if($db_type==0)
		{
			if($flag==1)
			{
			mysql_query("COMMIT");  
			echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_system_no);
			}
			else
			{
			mysql_query("ROLLBACK"); 
			echo "5**0**0";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
			oci_commit($con);  
			echo "1**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_system_no);
			}
			else
			{
			oci_rollback($con);
			echo "5**0**0";
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="finish_item_details_update")
{
	
	$ext_data=explode("_",$data);
	$buyer_name_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$company_name_array=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$data_array=sql_select("SELECT a.job_no_prefix_num,a.job_no, a.buyer_name, a.insert_date, b.po_number, a.style_ref_no, b.id as po_id
    FROM wo_po_details_master a, wo_po_break_down b WHERE a.job_no=b.job_no_mst");
	$po_details_array=array();
	foreach($data_array as $row)
	{
	$po_details_array[$row[csf("po_id")]]['job_no']=$row[csf("job_no_prefix_num")];
	$po_details_array[$row[csf("po_id")]]['job_no_full']=$row[csf("job_no")];
	$po_details_array[$row[csf("po_id")]]['buyer_name']=$buyer_name_array[$row[csf("buyer_name")]];
	$po_details_array[$row[csf("po_id")]]['style_ref_no']=$row[csf("style_ref_no")];
	$po_details_array[$row[csf("po_id")]]['year']=date("Y",strtotime($row[csf("insert_date")]));
	$po_details_array[$row[csf("po_id")]]['po_number']=$row[csf("po_number")];
	$po_details_array[$row[csf("po_id")]]['buyer_id']=$row[csf("buyer_name")];
	}
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
	$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
	$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
	}

	$inserted_roll=sql_select("select c.barcode_no,b.room,b.rack,b.self from  inv_receive_mas_batchroll a, pro_grey_batch_dtls b,pro_roll_details c where  a.id=b.mst_id and b.id=c.dtls_id and a.entry_form=68 and c.entry_form=68 and a.id=$ext_data[1] and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0");
	$inserted_roll_arr=array();
	$inserted_barcode=array();
	foreach($inserted_roll as $inf)
	{
	$inserted_barcode[]=$inf[csf('barcode_no')];
	$inserted_roll_arr[$inf[csf('barcode_no')]]['barcode']=$inf[csf('barcode_no')];
	$inserted_roll_arr[$inf[csf('barcode_no')]]['rack']=$inf[csf('rack')];
	$inserted_roll_arr[$inf[csf('barcode_no')]]['room']=$inf[csf('room')];
	$inserted_roll_arr[$inf[csf('barcode_no')]]['self']=$inf[csf('self')];
	}
	//print_r($inserted_barcode);die;
	$insert_roll_cond="";
	//echo count($inserted_barcode);die;
	if(count($inserted_barcode)>0){ $insert_roll_cond=" and barcode_no not in (".implode(",",$inserted_barcode).")"; }

	$all_barcode=sql_select("select barcode_no from pro_roll_details where entry_form=68 $insert_roll_cond and status_active=1 and is_deleted=0");
	$receive_barcode=array();
	foreach($all_barcode as $val)
	{
	$receive_barcode[]=$val[csf("barcode_no")];
	}
	$insert_roll_condall="";
	if(count($receive_barcode)>0){ $insert_roll_condall=" and c.barcode_no not in (".implode(",",$receive_barcode).")"; }
    $data_array=sql_select("SELECT b.id as dtls_id,b.product_id,b.color_id,b.job_no,b.order_id,b.bodypart_id,b.construction,b.composition,b.batch_id
	,b.grey_sys_id,b.sys_dtls_id,b.grey_sys_number,b.determination_id, b.gsm,b.dia, c.qnty,b.width_type,c.barcode_no,c.po_breakdown_id,c.id as roll_id,c.roll_no,c.reject_qnty FROM pro_grey_prod_delivery_mst a,pro_grey_prod_delivery_dtls b,pro_roll_details c WHERE  a.id=b.mst_id and b.id=c.dtls_id and  c.entry_form=67 and a.entry_form=67 and a.sys_number='$ext_data[0]'  and c.status_active=1 and c.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $insert_roll_condall");
	
	$roll_details_array=array(); 
	foreach($data_array as $row)
	{
	$roll_details_array[$row[csf("barcode_no")]]['roll_no']=$row[csf("roll_no")];
	$roll_details_array[$row[csf("barcode_no")]]['batch_id']=$row[csf("batch_id")];
	$roll_details_array[$row[csf("barcode_no")]]['body_part_id']=$row[csf("bodypart_id")];
	$roll_details_array[$row[csf("barcode_no")]]['construction']=$row[csf("construction")];
	$roll_details_array[$row[csf("barcode_no")]]['composition']=$row[csf("composition")];
	$roll_details_array[$row[csf("barcode_no")]]['color_id']=$row[csf("color_id")];
	$roll_details_array[$row[csf("barcode_no")]]['gsm']=$row[csf("gsm")];
	$roll_details_array[$row[csf("barcode_no")]]['dia']=$row[csf("dia")];
	$roll_details_array[$row[csf("barcode_no")]]['qnty']=number_format($row[csf("qnty")],2,'.','');
	$roll_details_array[$row[csf("barcode_no")]]['reject_qnty']=$row[csf("reject_qnty")];
	$roll_details_array[$row[csf("barcode_no")]]['width_type']=$row[csf("width_type")];
	$roll_details_array[$row[csf("barcode_no")]]['grey_sys_id']=$row[csf("grey_sys_id")];
	$roll_details_array[$row[csf("barcode_no")]]['sys_dtls_id']=$row[csf("sys_dtls_id")];
	$roll_details_array[$row[csf("barcode_no")]]['grey_sys_number']=$row[csf("grey_sys_number")];
	$roll_details_array[$row[csf("barcode_no")]]['po_breakdown_id']=$row[csf("po_breakdown_id")];
	$roll_details_array[$row[csf("barcode_no")]]['prod_id']=$row[csf("product_id")];
	$roll_details_array[$row[csf("barcode_no")]]['roll_id']=$row[csf("roll_id")];
	$roll_details_array[$row[csf("barcode_no")]]['deter_id']=$row[csf("determination_id")];
	}
	$j=1;
	foreach($roll_details_array as $key=>$b_code)
	{
   ?>
	 <tr id="tr_1" align="center" valign="middle">
			<td width="40" id="sl_<? echo $j;?>" ><? echo $j;?> &nbsp;&nbsp;
			<?
			if(in_array($key,$inserted_roll_arr[$key]))
			{
			?>	
			<input type="checkbox" id="checkRow_<? echo $j; ?>" name="checkRow[]" checked="checked"> 
			<?	
			}
			else
			{
			?>
			<input type="checkbox" id="checkRow_<? echo $j; ?>" name="checkRow[]">
			<?
			}
			?>
			</td>
			<td width="80" id="barcode_<? echo $j;?>"><? echo $key;?></td>
			<td width="45" id="rollNo_<? echo $j;?>"><? echo $b_code['roll_no'];?></td>
			<td width="60" id="batchNo_<? echo $j;?>"><? echo $batch_name_array[$b_code['batch_id']];?></td>
			<td width="80" id="bodyPart_<? echo $j;?>" style="word-break:break-all;" align="center"><? echo $body_part[$b_code['body_part_id']];?></td>
			<td width="80" id="cons_<? echo $j;?>" style="word-break:break-all;" align="left"><? echo $constructtion_arr[$b_code['deter_id']];?></td>
			<td width="80" id="comps_<? echo $j;?>" style="word-break:break-all;" align="left"><? echo $composition_arr[$b_code['deter_id']];?></td>
			<td width="70" id="color_<? echo $j;?>"><? echo $color_arr[$b_code['color_id']];?></td>
			<td width="40" id="gsm_<? echo $j;?>"><? echo $b_code['dia'];?></td>
			<td width="40" id="dia_<? echo $j;?>"><? echo $b_code['gsm'];?></td>
			<td width="50" id="rollWgt_<? echo $j;?>"><input type="text" id="currentQty_1" class="text_boxes_numeric" value="<? echo $b_code['qnty'];?>" style="width:35px" name="currentQty[]" /></td>
			<td width="50" id="rejectQty_<? echo $j;?>"><? echo $b_code['reject_qnty'];?></td>
			
			<td width="50" id="room_1">
			<input type="text" id="roomName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="roomName[]" value="<? if(in_array($key,$inserted_roll_arr[$key])) echo  $inserted_roll_arr[$key]['room'] ?>"
			/>
			</td>
			<td width="50" id="rack_1">
			<input type="text" id="rackName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="rackName[]" value="<? if(in_array($key,$inserted_roll_arr[$key])) echo  $inserted_roll_arr[$key]['rack'] ?>"/>
			</td>
			<td width="50" id="self_1">
			<input type="text" id="selfName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="selfName[]" value="<? if(in_array($key,$inserted_roll_arr[$key])) echo  $inserted_roll_arr[$key]['self'] ?>"/>
			</td>
			<td width="60" id="wideType_<? echo $j;?>"><? echo $fabric_typee[$b_code['width_type']];?></td>
			<td width="45" id="year_<? echo $j;?>" align="center"><? echo $po_details_array[$b_code['po_breakdown_id']]['year']; ?></td>
			<td width="45" id="job_<? echo $j;?>"><? echo $po_details_array[$b_code['po_breakdown_id']]['job_no']; ?></td>
			<td width="65" id="buyer_<? echo $j;?>"><? echo $po_details_array[$b_code['po_breakdown_id']]['buyer_name']; ?></td>
			<td width="80" id="order_<? echo $j;?>" style="word-break:break-all;" align="center"><? echo $po_details_array[$b_code['po_breakdown_id']]['po_number']; ?></td>
			<td width="60" id="prodId_<? echo $j;?>"><? echo $b_code['prod_id'];?></td>
			<td width="" id="systemId_<? echo $j;?>"><? echo $b_code['grey_sys_number'];?>
            <input type="hidden" name="barcodeNo[]" id="barcodeNo_<? echo $j;?>" value="<? echo $key; ?>"/>
            <input type="hidden" name="productionId[]" id="productionId_<? echo $j;?>" value="<? echo $b_code['grey_sys_id']; ?>"/>
            <input type="hidden" name="productionDtlsId[]" id="productionDtlsId_<? echo $j;?>" value="<? echo $b_code['sys_dtls_id']; ?>"/>
            <input type="hidden" name="deterId[]" id="deterId_1" value="<? echo $b_code['deter_id']; ?>"/>
            <input type="hidden" name="productId[]" id="productId_<? echo $j;?>" value="<? echo $b_code['prod_id']; ?>"/>
            <input type="hidden" name="orderId[]" id="orderId_<? echo $j;?>" value="<? echo $b_code['po_breakdown_id']; ?>"/>
            <input type="hidden" name="rollId[]" id="rollId_<? echo $j;?>" value="<? echo $b_code['roll_id']; ?>"/>
            <input type="hidden" name="rollQty[]" id="rollQty_<? echo $j;?>"  value="<? echo $b_code['qnty'];?>" />
            <input type="hidden" name="batchID[]" id="batchID_<? echo $j;?>"  value="<? echo $b_code['batch_id']; ?>" />
            <input type="hidden" name="bodyPartId[]" id="bodyPartId_<? echo $j; ?>" value="<? echo $b_code['body_part_id']; ?>"/> 
            <input type="hidden" name="colorId[]" id="colorId_<? echo $j; ?>" value="<? echo $b_code['color_id']; ?>"/> 
            <input type="hidden" name="updateDetaisId[]" id="updateDetaisId_<? echo $j; ?>"  /> 
            <input type="hidden" name="wideTypeId[]" id="wideTypeId_<? echo $j; ?>"  value="<? echo $b_code['width_type']; ?>"/> 
            <input type="hidden" name="JobNumber[]" id="JobNumber_<? echo $j; ?>"  value="<? echo $po_details_array[$b_code['po_breakdown_id']]['job_no_full']; ?>"/> 
             <input type="hidden" name="buyerId[]" id="buyerId_<? echo $j; ?>"  value="<? echo $po_details_array[$b_code['po_breakdown_id']]['buyer_id']; ?>"/>
		 </td>  
	</tr>
	<?
	$j++;
	}
}

if($action=="finish_item_details")
{
	$buyer_name_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$company_name_array=return_library_array( "select id,company_name from lib_company", "id", "company_name");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$data_array=sql_select("SELECT a.job_no_prefix_num,a.job_no, a.buyer_name, a.insert_date, b.po_number, a.style_ref_no, b.id as po_id FROM wo_po_details_master a, wo_po_break_down b WHERE a.job_no=b.job_no_mst");
	$po_details_array=array();
	foreach($data_array as $row)
	{
	$po_details_array[$row[csf("po_id")]]['job_no']=$row[csf("job_no_prefix_num")];
	$po_details_array[$row[csf("po_id")]]['job_no_full']=$row[csf("job_no")];
	$po_details_array[$row[csf("po_id")]]['buyer_name']=$buyer_name_array[$row[csf("buyer_name")]];
	$po_details_array[$row[csf("po_id")]]['style_ref_no']=$row[csf("style_ref_no")];
	$po_details_array[$row[csf("po_id")]]['year']=date("Y",strtotime($row[csf("insert_date")]));
	$po_details_array[$row[csf("po_id")]]['po_number']=$row[csf("po_number")];
	$po_details_array[$row[csf("po_id")]]['buyer_id']=$row[csf("buyer_name")];
	}
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
	$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
	$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
	}
	$inserted_roll=sql_select("select barcode_no from pro_roll_details c where entry_form=68  and status_active=1 and is_deleted=0");
	$inserted_roll_arr=array();
	foreach($inserted_roll as $inf)
	{
	 $inserted_roll_arr[]=$inf[csf('barcode_no')];
	}
    $data_array=sql_select("SELECT b.id as dtls_id,b.product_id,b.color_id,b.job_no,b.order_id,b.bodypart_id,b.construction,b.composition,b.batch_id
	,b.grey_sys_id,b.sys_dtls_id,b.grey_sys_number,b.determination_id, b.gsm,b.dia, c.qnty,b.width_type,c.barcode_no,c.po_breakdown_id,c.id as roll_id,c.roll_no,c.reject_qnty FROM pro_grey_prod_delivery_mst a,pro_grey_prod_delivery_dtls b,pro_roll_details c WHERE  a.id=b.mst_id and b.id=c.dtls_id and  c.entry_form=67 and a.entry_form=67 and a.sys_number='$data'  and c.status_active=1 and c.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
	
	$roll_details_array=array(); 
	foreach($data_array as $row)
	{
	$roll_details_array[$row[csf("barcode_no")]]['roll_no']=$row[csf("roll_no")];
	$roll_details_array[$row[csf("barcode_no")]]['batch_id']=$row[csf("batch_id")];
	$roll_details_array[$row[csf("barcode_no")]]['body_part_id']=$row[csf("bodypart_id")];
	$roll_details_array[$row[csf("barcode_no")]]['construction']=$row[csf("construction")];
	$roll_details_array[$row[csf("barcode_no")]]['composition']=$row[csf("composition")];
	$roll_details_array[$row[csf("barcode_no")]]['color_id']=$row[csf("color_id")];
	$roll_details_array[$row[csf("barcode_no")]]['gsm']=$row[csf("gsm")];
	$roll_details_array[$row[csf("barcode_no")]]['dia']=$row[csf("dia")];
	$roll_details_array[$row[csf("barcode_no")]]['qnty']=number_format($row[csf("qnty")],2,'.','');
	$roll_details_array[$row[csf("barcode_no")]]['reject_qnty']=$row[csf("reject_qnty")];
	$roll_details_array[$row[csf("barcode_no")]]['width_type']=$row[csf("width_type")];
	$roll_details_array[$row[csf("barcode_no")]]['grey_sys_id']=$row[csf("grey_sys_id")];
	$roll_details_array[$row[csf("barcode_no")]]['sys_dtls_id']=$row[csf("sys_dtls_id")];
	$roll_details_array[$row[csf("barcode_no")]]['grey_sys_number']=$row[csf("grey_sys_number")];
	$roll_details_array[$row[csf("barcode_no")]]['po_breakdown_id']=$row[csf("po_breakdown_id")];
	$roll_details_array[$row[csf("barcode_no")]]['prod_id']=$row[csf("product_id")];
	$roll_details_array[$row[csf("barcode_no")]]['roll_id']=$row[csf("roll_id")];
	$roll_details_array[$row[csf("barcode_no")]]['deter_id']=$row[csf("determination_id")];
	}
	$j=1;
 	foreach($roll_details_array as $key=>$b_code)
	{
	if(!in_array($key,$inserted_roll_arr))
	{
   ?>
	 <tr id="tr_1" align="center" valign="middle">
        <td width="40" id="sl_<? echo $j;?>" ><? echo $j;?> &nbsp;&nbsp;
        <input type="checkbox" id="checkRow_<? echo $j; ?>" name="checkRow[]" checked="checked">
        </td>
        <td width="80" id="barcode_<? echo $j;?>"><? echo $key;?></td>
        <td width="45" id="rollNo_<? echo $j;?>"><? echo $b_code['roll_no'];?></td>
        <td width="60" id="batchNo_<? echo $j;?>"><? echo $batch_name_array[$b_code['batch_id']];?></td>
        <td width="80" id="bodyPart_<? echo $j;?>" style="word-break:break-all;" align="center"><? echo $body_part[$b_code['body_part_id']];?></td>
        <td width="80" id="cons_<? echo $j;?>" style="word-break:break-all;" align="left"><? echo $constructtion_arr[$b_code['deter_id']];?></td>
        <td width="80" id="comps_<? echo $j;?>" style="word-break:break-all;" align="left"><? echo $composition_arr[$b_code['deter_id']];?></td>
        <td width="70" id="color_<? echo $j;?>"><? echo $color_arr[$b_code['color_id']];?></td>
        <td width="40" id="gsm_<? echo $j;?>"><? echo $b_code['dia'];?></td>
        <td width="40" id="dia_<? echo $j;?>"><? echo $b_code['gsm'];?></td>
        <td width="50" id="rollWgt_<? echo $j;?>">
        <input type="text" id="currentQty_1" class="text_boxes_numeric" value="<? echo $b_code['qnty'];?>" style="width:35px" name="currentQty[]" />
        </td>
        <td width="50" id="rejectQty_<? echo $j;?>"><? echo $b_code['reject_qnty'];?></td>
        <td width="50" id="room_1"><input type="text" id="roomName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="roomName[]"/></td>
        <td width="50" id="rack_1"><input type="text" id="rackName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="rackName[]"/></td>
        <td width="50" id="self_1"><input type="text" id="selfName_<? echo $j;?>" class="text_boxes"  style="width:35px" name="selfName[]"/></td>
        <td width="60" id="wideType_<? echo $j;?>"><? echo $fabric_typee[$b_code['width_type']];?></td>
        <td width="45" id="year_<? echo $j;?>" align="center"><? echo $po_details_array[$b_code['po_breakdown_id']]['year']; ?></td>
        <td width="45" id="job_<? echo $j;?>"><? echo $po_details_array[$b_code['po_breakdown_id']]['job_no']; ?></td>
        <td width="65" id="buyer_<? echo $j;?>"><? echo $po_details_array[$b_code['po_breakdown_id']]['buyer_name']; ?></td>
        <td width="80" id="order_<? echo $j;?>" style="word-break:break-all;" align="center">
        <? echo $po_details_array[$b_code['po_breakdown_id']]['po_number']; ?>
        </td>
        <td width="60" id="prodId_<? echo $j;?>"><? echo $b_code['prod_id'];?></td>
        <td width="" id="systemId_<? echo $j;?>"><? echo $b_code['grey_sys_number'];?>
        <input type="hidden" name="barcodeNo[]" id="barcodeNo_<? echo $j;?>" value="<? echo $key; ?>"/>
        <input type="hidden" name="productionId[]" id="productionId_<? echo $j;?>" value="<? echo $b_code['grey_sys_id']; ?>"/>
        <input type="hidden" name="productionDtlsId[]" id="productionDtlsId_<? echo $j;?>" value="<? echo $b_code['sys_dtls_id']; ?>"/>
        <input type="hidden" name="deterId[]" id="deterId_1" value="<? echo $b_code['deter_id']; ?>"/>
        <input type="hidden" name="productId[]" id="productId_<? echo $j;?>" value="<? echo $b_code['prod_id']; ?>"/>
        <input type="hidden" name="orderId[]" id="orderId_<? echo $j;?>" value="<? echo $b_code['po_breakdown_id']; ?>"/>
        <input type="hidden" name="rollId[]" id="rollId_<? echo $j;?>" value="<? echo $b_code['roll_id']; ?>"/>
        <input type="hidden" name="rollQty[]" id="rollQty_<? echo $j;?>"  value="<? echo $b_code['qnty'];?>" />
        <input type="hidden" name="batchID[]" id="batchID_<? echo $j;?>"  value="<? echo $b_code['batch_id']; ?>" />
        <input type="hidden" name="bodyPartId[]" id="bodyPartId_<? echo $j; ?>" value="<? echo $b_code['body_part_id']; ?>"/> 
        <input type="hidden" name="colorId[]" id="colorId_<? echo $j; ?>" value="<? echo $b_code['color_id']; ?>"/> 
        <input type="hidden" name="updateDetaisId[]" id="updateDetaisId_<? echo $j; ?>"  /> 
        <input type="hidden" name="wideTypeId[]" id="wideTypeId_<? echo $j; ?>"  value="<? echo $b_code['width_type']; ?>"/> 
        <input type="hidden" name="JobNumber[]" id="JobNumber_<? echo $j; ?>"  
        value="<? echo $po_details_array[$b_code['po_breakdown_id']]['job_no_full']; ?>"/> 
        <input type="hidden" name="buyerId[]" id="buyerId_<? echo $j; ?>"  
        value="<? echo $po_details_array[$b_code['po_breakdown_id']]['buyer_id']; ?>"/>
		</td>  
	</tr>
	<?
	$j++;
	}
 }
}

if($action=="load_php_form_update")
{

	$sql=sql_select("select  a.id,a.recv_number_prefix_num,a.recv_number,a.receive_date,a.challan_no,a.recv_number,a.company_id,a.batch_no, a.receive_basis,a.dyeing_source,a.dyeing_company,a.receive_date
	from  inv_receive_mas_batchroll a where  a.id=$data ");
	//echo $sql;die;
	foreach($sql as $val)
	{
	if($val[csf('dyeing_source')]==1) $knit_comp=$company_arr[$val[csf('dyeing_company')]]; 
	else $knit_comp=$supllier_arr[$val[csf('dyeing_company')]];
	echo "document.getElementById('cbo_company_id').value  = '".($val[csf("company_id")])."';\n"; 
	echo "document.getElementById('cbo_knitting_source').value  = '".($val[csf("dyeing_source")])."';\n"; 
	echo "document.getElementById('knit_company_id').value  = '".($val[csf("dyeing_company")])."';\n";  
	echo "document.getElementById('txt_knitting_company').value  = '".$knit_comp."';\n"; 
	echo "document.getElementById('update_id').value  = '".($val[csf("id")])."';\n";
	echo "document.getElementById('txt_delivery_date').value  = '".change_date_format(($val[csf("receive_date")]))."';\n";
	}
}

if($action=="load_php_form")
{
	$sql=sql_select("select  a.id,a.sys_number,a.company_id,a.knitting_source,a.knitting_company,a.sys_number_prefix_num,a.delevery_date
	from pro_grey_prod_delivery_mst a
    where  a.entry_form=67   and a.sys_number='$data'  order by sys_number");
	foreach($sql as $val)
	{
	if($val[csf('knitting_source')]==1) $knit_comp=$company_arr[$val[csf('knitting_company')]]; 
	else $knit_comp=$supllier_arr[$val[csf('knitting_company')]];
	echo "document.getElementById('cbo_company_id').value  = '".($val[csf("company_id")])."';\n"; 
	echo "document.getElementById('txt_knitting_company').value  = '".$knit_comp."';\n"; 
	echo "document.getElementById('cbo_knitting_source').value  = '".($val[csf("knitting_source")])."';\n"; 
	echo "document.getElementById('knit_company_id').value  = '".($val[csf("knitting_company")])."';\n";  
	echo "document.getElementById('update_id').value  = '".($val[csf("id")])."';\n";
	}
}

if($action=="challan_popup")
{
	echo load_html_head_contents("Challan Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

<script>

	function js_set_value(data,id)
	{
	$('#hidden_challan_no').val(data);
	$('#hidden_challan_id').val(id);
	parent.emailwindow.hide();
	}

</script>

</head>
<body>
<div align="center" style="width:760px;" >
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:760px; margin-left:2px">
		<legend>Enter search words</legend>           
            <table cellpadding="0" cellspacing="0" width="750" border="1" rules="all" class="rpt_table" align="center">
                <thead>
                    <th>Company</th>
                    <th>Delivery Date Range</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Please Enter Challan No</th>
                    <th>
                    <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    <input type="hidden" name="hidden_challan_no" id="hidden_challan_no">  
                    <input type="hidden" name="hidden_challan_id" id="hidden_challan_id">  
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    <? echo create_drop_down( "cbo_company_id", 150,"select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, '-- Select Company --',0,"",0); ?>        
                    </td>
                    <td align="center">
                    <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
					<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
					</td>
                    <td align="center">	
					<?
					$search_by_arr=array(1=>"System No");
					$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
					echo create_drop_down( "cbo_search_by", 100, $search_by_arr,"", 0, "--Select--", 1,$dd,0 );
                    ?>
                    </td>     
                    <td align="center" id="search_by_td">				
                    <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
            		<td align="center">
                    <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_company_id').value, 'create_challan_search_list_view', 'search_div', 'finish_feb_roll_receive_by_store_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                   </td>
             </tr>
             <tr>
                  <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
            </tr>
        </table>
         <div style="width:100%; margin-top:5px;" id="search_div" align="left"></div>
	</fieldset>
</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_challan_search_list_view")
{
	$data = explode("_",$data);
	$search_string="%".trim($data[0]);
	$search_by=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];
	if($company_id==0) { echo "Please Select Company First."; die; }
	if($start_date!="" && $end_date!="")
	{
	if($db_type==0)
	{
	$date_cond="and delevery_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and 
	'".change_date_format(trim($end_date),       "yyyy-mm-dd", "-")."'";
	}
	else
	{
	$date_cond="and delevery_date between '".change_date_format(trim($start_date),'','',1)."' and '".change_date_format(trim($end_date),'','',1)."'";
	}
	}
	else
	{
	$date_cond="";
	}
	$search_field_cond="";
	if(trim($data[0])!="")
	{
	if($search_by==1) $search_field_cond="and sys_number like '$search_string'";
	}
	if($db_type==0) 
	{
	$year_field=" YEAR(insert_date) as year";
	}
	else if($db_type==2) 
	{
	$year_field=" to_char(insert_date,'YYYY') as year";
	}
	else $year_field="";
	$data_array=sql_select("SELECT c.barcode_no,a.sys_number FROM pro_grey_prod_delivery_mst a,pro_grey_prod_delivery_dtls b,pro_roll_details c 
	WHERE  a.id=b.mst_id and b.id=c.dtls_id and  c.entry_form=67 and a.entry_form=67  and c.status_active=1 and c.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
	$challan_barcode=array();
	$inserted_barcode=array();
	foreach($data_array as $val)
	{
	$challan_barcode[$val[csf('sys_number')]][]=$val[csf('barcode_no')];
	}
	$inserted_roll=sql_select("select b.challan_no,a.barcode_no from pro_roll_details a,inv_receive_mas_batchroll b where a.mst_id=b.id and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  and a.entry_form=68 and b.entry_form=68");
	foreach($inserted_roll as $b_id)
	{
	$inserted_barcode[$b_id[csf('challan_no')]][]=$b_id[csf('barcode_no')];	
	}
	$sql="select  a.id,a.sys_number,a.company_id,a.knitting_source,a.knitting_company,a.sys_number_prefix_num,a.delevery_date,$year_field
	from pro_grey_prod_delivery_mst a
	where  a.entry_form=67  and  company_id=$company_id $search_field_cond $date_cond order by sys_number";
	$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="140">Company</th>
            <th width="80">System No</th>
            <th width="70">Year</th>
            <th width="120">Prod. Source</th>
            <th width="140">Dye/Finishing Company</th>
            <th>Delivery date</th>
        </thead>
	</table>
	<div style="width:740px; max-height:240px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
        $i=1;
        foreach ($result as $row)
		{ 
		if(count($challan_barcode[$row[csf('sys_number')]])-count($inserted_barcode[$row[csf('sys_number')]])>0)
		{
		if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
		$knit_comp="&nbsp;";
		if($row[csf('knitting_source')]==1) $knit_comp=$company_arr[$row[csf('knitting_company')]]; 
		else $knit_comp=$supllier_arr[$row[csf('knitting_company')]];
		$data_all=$row[csf('sys_number')]."_".$row[csf('company_id')]."_".$row[csf('knitting_source')]."_".$row[csf('knitting_company')]."_".$knit_comp;
		?>
		<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $data_all; ?>','<? echo $row[csf('id')]; ?>');"> 
			<td width="40"><? echo $i; ?></td>
			<td width="140"><p><? echo $company_arr[$row[csf('company_id')]]; ?></p></td>
			<td width="80" align="center"><p>&nbsp;<? echo $row[csf('sys_number_prefix_num')]; ?></p></td>
			<td width="70" align="center"><p><? echo $row[csf('year')]; ?></p></td>
			<td width="120"><p><? echo $knitting_source[$row[csf('knitting_source')]]; ?>&nbsp;</p></td>
			<td width="140"><p><? echo $knit_comp; ?>&nbsp;</p></td>
			<td align="center"><? echo change_date_format($row[csf('delevery_date')]); ?></td>
		</tr>
		<?
		$i++;
		}
	}
    ?>
    </table>
</div>
<?	
exit();
}

if($action=="check_challan_no")
{
    $data_array=sql_select("SELECT c.barcode_no FROM pro_grey_prod_delivery_mst a,pro_grey_prod_delivery_dtls b,pro_roll_details c 
	WHERE  a.id=b.mst_id and b.id=c.dtls_id and  c.entry_form=67 and a.entry_form=67  and c.status_active=1 and c.is_deleted=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.sys_number='$data'");
	$inserted_roll=sql_select("select a.barcode_no from pro_roll_details a,inv_receive_mas_batchroll b where a.mst_id=b.id and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  and a.entry_form=68 and b.entry_form=68 and b.challan_no='$data' ");
	if(count($data_array)-count($inserted_roll)>0){ echo 1;}
	else{ echo 0; }
	exit();	
}

if($action=="update_system_popup")
{
	echo load_html_head_contents("Challan Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
    ?> 
<script>
	
	function js_set_value(data,id,challan)
	{
	$('#hidden_receive_no').val(data);
	$('#hidden_update_id').val(id);
	$('#hidden_challan_no').val(challan);
	parent.emailwindow.hide();
	}
</script>

</head>
<body>
<div align="center" style="width:760px;" >
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:760px; margin-left:2px">
		<legend>Receive Number Popup</legend>           
            <table cellpadding="0" cellspacing="0" width="750" border="1" rules="all" class="rpt_table" align="center">
                <thead>
                    <th>Company</th>
                    <th>Receive No</th>
                    <th id="" width="250">Receive Date</th>
                    <th>
                    <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    <input type="hidden" name="hidden_receive_no" id="hidden_receive_no">  
                    <input type="hidden" name="hidden_update_id" id="hidden_update_id">
                    <input type="hidden" name="hidden_challan_no" id="hidden_challan_no">    
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    	 <? echo create_drop_down( "cbo_company_id", 170,"select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, '-- Select Company --',0,"",0); ?>        
                    </td>
                    <td align="center">
                    <input type="text" style="width:140px" class="text_boxes"  name="txt_receive_number" id="txt_receive_number" />
					</td>
                    <td align="center">	
                    <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:90px" readonly>To
					<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:90px" readonly>
                    </td>     
            		<td align="center">
                    <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_id').value+'_'+document.getElementById('txt_receive_number').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_year_selection').value, 'create_update_search_list_view', 'search_div', 'finish_feb_roll_receive_by_store_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                     </td>
                </tr>
                <tr>
                	<td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
           </table>
           <div style="width:100%; margin-top:5px;" id="search_div" align="left"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}



if($action=="create_update_search_list_view")
{
	
	$data = explode("_",$data);
	//$search_string="%".trim($data[0]);
	$receive_number=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[0];
	$year_id =$data[4];
	if($company_id==0) { echo "Please Select Company First."; die; }
	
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
	
	$search_field_cond="";
	
	if($db_type==0) 
	{
	$year_field=" YEAR(a.insert_date) as year" ; $year=" and YEAR(insert_date)=$year_id ";
	}
	else if($db_type==2) 
	{
	$year_field=" to_char(a.insert_date,'YYYY') as year";  $year=" and to_char(a.insert_date,'YYYY')=$year_id ";
	}
	else $year_field="";
	if(trim($receive_number)!="")
	{
	$receiv_cond="and a.recv_number_prefix_num=$receive_number $year ";
	}
	$sql="select  a.id,a.recv_number_prefix_num,a.recv_number, a.challan_no, a.recv_number,a.company_id, a.dyeing_source,a.dyeing_company,a.receive_date,
	$year_field
	from  inv_receive_mas_batchroll a
	where a.entry_form=68 and a.company_id=$company_id $receiv_cond $date_cond order by  a.recv_number_prefix_num, a.receive_date";
	$result = sql_select($sql);
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="140">Company</th>
            <th width="80">Receive No</th>
            <th width="70">Year</th>
            <th width="120">Dyeing Source</th>
            <th width="140">Dyeing Company</th>
            <th>Receive date</th>
        </thead>
	</table>
	<div style="width:740px; max-height:240px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
			$knit_comp="&nbsp;";
			if($row[csf('dyeing_source')]==1)
			$knit_comp=$company_arr[$row[csf('dyeing_company')]]; 
			else
			$knit_comp=$supllier_arr[$row[csf('dyeing_company')]];
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $row[csf('recv_number')]; ?>','<? echo $row[csf('id')]; ?>','<? echo $row[csf('challan_no')]; ?>');"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="140"><p><? echo $company_arr[$row[csf('company_id')]]; ?></p></td>
                    <td width="80"><p>&nbsp;<? echo $row[csf('recv_number_prefix_num')]; ?></p></td>
                    <td width="70" align="center"><p><? echo $row[csf('year')]; ?></p></td>
                    <td width="120"><p><? echo $knitting_source[$row[csf('dyeing_source')]]; ?>&nbsp;</p></td>
                    <td width="140"><p><? echo $knit_comp; ?>&nbsp;</p></td>
                    <td align="center"><? echo change_date_format($row[csf('receive_date')]); ?></td>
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













































if($action=="grey_delivery_print")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	
	$company=$data[0];
	$txt_challan_no=$data[1];
	$update_id=$data[2];

	$company_array=array();
	$company_data=sql_select("select id, company_name, company_short_name from lib_company");
	foreach($company_data as $row)
	{
		$company_array[$row[csf('id')]]['shortname']=$row[csf('company_short_name')];
		$company_array[$row[csf('id')]]['name']=$row[csf('company_name')];
	}

	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$supplier_arr = return_library_array("select id, short_name from lib_supplier","id","short_name");
	$buyer_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$yarn_count_details=return_library_array( "select id,yarn_count from lib_yarn_count", "id", "yarn_count");
	$machine_details=return_library_array( "select id, machine_no from lib_machine_name", "id", "machine_no");
	$brand_details=return_library_array( "select id, brand_name from lib_brand", "id", "brand_name");
	
	$mstData=sql_select("select company_id, delevery_date, knitting_source, knitting_company from pro_grey_prod_delivery_mst where id=$update_id");
	
	$job_array=array();
	$job_sql="select a.job_no_prefix_num, a.job_no, b.id, b.po_number from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
	$job_sql_result=sql_select($job_sql);
	foreach($job_sql_result as $row)
	{
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['po']=$row[csf('po_number')];
	}
	
	$composition_arr=array();
	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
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
	
?>
    <div style="width:1330px;">
    	<table width="1330" cellspacing="0" align="center" border="0">
			<tr>
				<td align="center" style="font-size:x-large"><strong><? echo $company_array[$company]['name']; ?></strong></td>
			</tr>
			<tr>
				<td align="center" style="font-size:18px"><strong><u>Delivery Challan</u></strong></td>
			</tr>
			<tr>
				<td align="center" style="font-size:16px"><strong><u>Knitting Section</u></strong></td>
			</tr>
        </table> 
        <br>
		<table width="1330" cellspacing="0" align="center" border="0">
			<tr>
				<td style="font-size:16px; font-weight:bold;">Challan No</td>
                <td width="170">:&nbsp;<? echo $txt_challan_no; ?></td>
                <td width="1000" id="barcode_img_id" align="right"></td>
			</tr>
            <tr>
				<td style="font-size:16px; font-weight:bold;">Delivery Date </td>
                <td colspan="2" width="1170">:&nbsp;<? echo change_date_format($mstData[0][csf('delevery_date')]); ?></td>
			</tr>
		</table>
        <br>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1330" class="rpt_table" >
            <thead>
                <tr>
                    <th width="30">SL</th>
                    <th width="90">Order No</th>
                    <th width="60">Buyer <br> Job</th>
                    <th width="50">System ID</th>
                    <th width="100">Prog. / Booking No</th>
                    <th width="80">Production Basis</th>
                    <th width="70">Knitting Source</th>
                    <th width="70">Knitting Company</th>
                    <th width="50">Yarn Count</th>
                    <th width="70">Yarn Brand</th>
                    <th width="60">Lot No</th>
                    <th width="70">Fab Color</th>
                    <th width="70">Color Range</th>
                    <th width="150">Fabric Type</th>
                    <th width="50">Stich</th>
                    <th width="50">Fin GSM</th>
                    <th width="40">Fab. Dia</th>
                    <th width="40" >M/C Dia</th>
                    <th width="40">Roll No</th>
                    <th>Qty</th>
                </tr>
            </thead>
            <?
				$i=1; $tot_qty=0; $receive_basis=array(0=>"Independent",1=>"Fabric Booking",2=>"Knitting Plan");
            	$sql="SELECT a.recv_number_prefix_num, a.buyer_id, a.receive_basis, a.booking_no, a.knitting_source, a.knitting_company, b.prod_id, b.febric_description_id, b.gsm, b.width, b.yarn_count, b.yarn_lot, b.color_id, b.color_range_id, b.machine_no_id, b.stitch_length, b.brand_id, c.barcode_no, c.roll_no, c.po_breakdown_id, d.current_delivery FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c, pro_grey_prod_delivery_dtls d WHERE a.id=b.mst_id and b.id=c.dtls_id and c.id=d.roll_id and d.entry_form=56 and d.mst_id=$update_id and a.entry_form=2 and c.entry_form=2 and d.status_active=1 and d.is_deleted=0";
				$result=sql_select($sql);
				foreach($result as $row)
				{
					$knit_company="&nbsp;";
					if($row[csf("knitting_source")]==1)
					{
						$knit_company=$company_array[$row[csf("knitting_company")]]['shortname'];
					}
					else if($row[csf("knitting_source")]==3)
					{
						$knit_company=$supplier_arr[$row[csf("knitting_company")]];
					}
					
					$count='';
					$yarn_count=explode(",",$row[csf('yarn_count')]);
					foreach($yarn_count as $count_id)
					{
						if($count=='') $count=$yarn_count_details[$count_id]; else $count.=",".$yarn_count_details[$count_id];
					}
				?>
                	<tr>
                        <td width="30"><? echo $i; ?></td>
                        <td width="90" style="word-break:break-all;"><? echo $job_array[$row[csf('po_breakdown_id')]]['po']; ?></td>
                        <td width="60"><? echo $buyer_array[$row[csf('buyer_id')]]."<br>".$job_array[$row[csf('po_breakdown_id')]]['job']; ?></td>
                        <td width="50"><? echo $row[csf('recv_number_prefix_num')]; ?></td>
                        <td width="100" style="word-break:break-all;"><? echo $row[csf('booking_no')]; ?></td>
                        <td width="80"><? echo $receive_basis[$row[csf('receive_basis')]]; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $knitting_source[$row[csf("knitting_source")]]; ?></td>
                        <td width="70"><? echo $knit_company; ?></td>
                        <td width="50" style="word-break:break-all;"><? echo $count; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $brand_details[$row[csf("brand_id")]]; ?></td>
                        <td width="60" style="word-break:break-all;"><? echo $row[csf('yarn_lot')]; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $color_arr[$row[csf("color_id")]]; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $color_range[$row[csf("color_range_id")]]; ?></td>
                        <td width="150" style="word-break:break-all;"><? echo $composition_arr[$row[csf('febric_description_id')]]; ?></td>
                        <td width="50" style="word-break:break-all;"><? echo $row[csf('stitch_length')]; ?></td>
                        <td width="50" style="word-break:break-all;"><? echo $row[csf('gsm')]; ?></td>
                        <td width="40" style="word-break:break-all;"><? echo $row[csf('width')]; ?></td>
                        <td width="40" style="word-break:break-all;"><? echo $machine_details[$row[csf('machine_no_id')]]; ?></td>
                        <td width="40"><? echo $row[csf('roll_no')]; ?></td>
                        <td align="right"><? echo number_format($row[csf('current_delivery')],2); ?></td>
                    </tr>
                <?
					$tot_qty+=$row[csf('current_delivery')];
					$i++;
				}
			?>
            <tr> 
                <td align="right" colspan="19"><strong>Total</strong></td>
                <td align="right"><? echo number_format($tot_qty,2,'.',''); ?></td>
			</tr>
            <tr>
                <td colspan="2" align="left"><b>Remarks:</b></td>
                <td colspan="18">&nbsp;</td>
            </tr>
		</table>
	</div>
    <? echo signature_table(44, $company, "1330px"); ?>
   	<script type="text/javascript" src="../../js/jquery.js"></script>
	<script type="text/javascript" src="../../js/jquerybarcode.js"></script>
	<script>
		function generateBarcode( valuess )
		{
			var value = valuess;//$("#barcodeValue").val();
		  //alert(value)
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
		generateBarcode('<? echo $txt_challan_no; ?>');
	</script>
<?
exit();
}

?>
