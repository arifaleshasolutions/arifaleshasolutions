
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

if ($action=="load_drop_down_store")
{
	echo create_drop_down( "cbo_store_name", 152, "select a.id, a.store_name from lib_store_location a, lib_store_location_category b where a.id= b.store_location_id and a.company_id='$data' and b.category_type=2 and a.status_active=1 and a.is_deleted=0 group by a.id, a.store_name order by a.store_name","id,store_name", 1, "--Select --",0,"");
	exit();
}

if($action=="load_drop_down_knitting_com")
{
	$data = explode("**",$data);
	$company_id=$data[1];
	
	if($data[0]==1)
	{
		echo create_drop_down( "cbo_service_company", 152, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name",1, "-- Select --", $company_id, "","" );
	}
	else if($data[0]==3)
	{	
		echo create_drop_down( "cbo_service_company", 152, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and a.status_active=1 group by a.id,a.supplier_name order by a.supplier_name","id,supplier_name", 1, "-- Select --", 0, "" );
	}
	else
	{
		echo create_drop_down( "cbo_service_company", 152, $blank_array,"",1, "-- Select --", 0, "" );
	}
	exit();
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
		
		if($db_type==0) $year_cond="YEAR(insert_date)"; 
		else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
		else $year_cond="";//defined Later
		
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FFPR', date("Y",time()), 5, "select recv_number_prefix, recv_number_prefix_num from inv_receive_master where company_id=$cbo_company_id and entry_form=66 and $year_cond=".date('Y',time())." order by id desc", "recv_number_prefix", "recv_number_prefix_num" ));
		$id=return_next_id( "id", "inv_receive_master", 1 ) ;
				 
		$field_array="id,recv_number_prefix,recv_number_prefix_num,recv_number,receive_date,company_id,knitting_source,knitting_company,item_category,entry_form,challan_no,store_id,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',".$txt_recv_date.",".$cbo_company_id.",".$cbo_service_source.",".$cbo_service_company.",2,66,".$txt_recv_challan.",".$cbo_store_name.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$productDataArray=array(); $stockArray=array();
		$productData=sql_select("select id, company_id, detarmination_id, current_stock, gsm, dia_width, color from product_details_master where item_category_id=2 and status_active=1 and is_deleted=0");
		foreach($productData as $row)
		{
			$productDataArray[$row[csf('company_id')]][$row[csf('detarmination_id')]][$row[csf('gsm')]][$row[csf('dia_width')]][$row[csf('color')]]=$row[csf('id')];
			$stockArray[$row[csf('id')]]=$row[csf('current_stock')];
		}
		
		$product_id=return_next_id( "id", "product_details_master", 1 ) ;
		$field_array_prod="id, company_id, item_category_id, detarmination_id, item_description, product_name_details, unit_of_measure, avg_rate_per_unit, last_purchased_qnty, current_stock, stock_value, color, gsm, dia_width, inserted_by, insert_date";
		$field_array_prod_update="avg_rate_per_unit*last_purchased_qnty*current_stock*stock_value*updated_by*update_date";
		
		if(str_replace("'","",$fabric_store_auto_update)==1)
		{
			$id_trans=return_next_id( "id", "inv_transaction", 1 )-1;
			$order_rate=0; $order_amount=0; $cons_rate=0; $cons_amount=0;
			$field_array_trans="id, mst_id, company_id, prod_id, item_category, transaction_type, transaction_date, store_id, order_uom, order_qnty, order_rate, order_amount, cons_uom, cons_quantity, cons_reject_qnty, cons_rate, cons_amount, balance_qnty, balance_amount, machine_id, rack, self, inserted_by, insert_date";
		}
		
		$rate=0; $amount=0;
		$field_array_dtls="id, mst_id, trans_id, prod_id, batch_id, body_part_id, fabric_description_id, gsm, width, dia_width_type, color_id,production_qty, receive_qnty, reject_qty, order_id, machine_no_id, shift_name, rack_no, shelf_no, roll_id, roll_no, barcode_no, inserted_by, insert_date";
		$id_dtls=return_next_id( "id", "pro_finish_fabric_rcv_dtls", 1 ) ;
		
		$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form,qnty, reject_qnty, qc_pass_qnty, roll_no, roll_id, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 ); 
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, returnable_qnty, inserted_by, insert_date";
 		$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );
		
		$batchtbl_id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
		$field_array_batch="id, batch_no, entry_form, batch_date, company_id, color_id, batch_weight, inserted_by, insert_date";
		
		$field_array_batch_dtls="id, mst_id, po_id, prod_id, item_description, roll_no, width_dia_type, roll_id, barcode_no, batch_qnty, dtls_id, inserted_by, insert_date";
		$id_dtls_batch = return_next_id( "id", "pro_batch_create_dtls", 1 );
		
		$barcodeNos=''; $prod_id_array=array(); $prod_data_array=array(); $prod_new_array=array(); $company_id=str_replace("'","",$cbo_company_id); $z=1; 
		$batch_weight=0; $txt_batch_no='';
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$barcodeNo="barcodeNo_".$j;
			$rollNo="rollNo_".$j;
			$batchNo="batchNo_".$j;
			$bodyPartId="bodyPartId_".$j;
			$consComp="consComp_".$j;
			$gsm="gsm_".$j;
			$dia="dia_".$j;
			$color="color_".$j;
			$diaType="diaType_".$j;
			$reJectQty="reJectQty_".$j;
			$qcPassQty="qcPassQty_".$j;
			$cboMachine="cboMachine_".$j;
			$cboShift="cboShift_".$j;
			$rack="rack_".$j;
			$shelf="shelf_".$j;
			$batchId="batchId_".$j;
			$deterId="deterId_".$j;
			$orderId="orderId_".$j;
			$rollWgt="rollWgt_".$j;
			$rollId="rollId_".$j;

			$batch_id=$$batchId;
			$color_name=trim($$color);

			if(!in_array($color_name,$new_array_color))
			{
				$color_id = return_id( $color_name, $color_arr, "lib_color", "id,color_name");  
				$new_array_color[$color_id]=$color_name;
			}
			else $color_id =  array_search($color_name, $new_array_color); 
			
			$prod_id=$productDataArray[$company_id][$$deterId][$$gsm][$$dia][$color_id];
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				$stock_qnty=$$qcPassQty;
				$last_purchased_qnty=$$qcPassQty;
			}
			else
			{
				$stock_qnty=0;
				$last_purchased_qnty=0;
			}
			
			$prod_name_dtls=trim($$consComp).", ".trim($$gsm).", ".trim($$dia);
			if($prod_id=="")
			{
				$dataString=$$deterId."**".$$consComp."**".$prod_name_dtls."**".$color_id."**".trim($$gsm)."**".trim($$dia);	
				$prod_id=array_search($dataString, $prod_data_array); 
				if($prod_id=="")
				{
					$prod_id=$product_id;
					$prod_data_array[$prod_id]=$dataString;	
					$prod_new_array[$prod_id]=$stock_qnty;
					$product_id=$product_id+1;
				}
				else
				{
					$prod_new_array[$prod_id]+=$stock_qnty;
				}
			}
			else
			{
				$current_stock=$stockArray[$prod_id]+$stock_qnty;
				$prod_id_array[]=$prod_id;
				$data_array_prod_update[$prod_id]=explode("*",($avg_rate_per_unit."*'".$last_purchased_qnty."'*'".$current_stock."'*'".$stock_value."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
			}
			
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				$id_trans=$id_trans+1;
				if($data_array_trans!="") $data_array_trans.=",";
				$data_array_trans.="(".$id_trans.",".$id.",".$cbo_company_id.",'".$prod_id."',2,1,".$txt_recv_date.",".$cbo_store_name.",12,'".$$qcPassQty."',".$rate.",".$amount.",12,".$$qcPassQty.",'".$$reJectQty."',".$rate.",".$amount.",".$$qcPassQty.",".$amount.",'".$$cboMachine."','".$$rack."','".$$shelf."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			}
			else
			{
				$id_trans=0;
			}
			
			if($batch_id=="")
			{
				if($z==1)
				{
					if(is_duplicate_field("batch_no", "pro_batch_create_mst", "batch_no='".$$batchNo."' and company_id=$cbo_company_id" )==1)
					{
						check_table_status( $_SESSION['menu_id'],0);
						echo "11**0"; 
						die;			
					}
					$batch_weight=$$qcPassQty;
					$txt_batch_no=$$batchNo;
				}
				else
				{
					$batch_weight+=$$qcPassQty;
				}
				$color_id_batch=$color_id;
				$batch_id=$batchtbl_id;
				if($data_array_batch_dtls!="") $data_array_batch_dtls.=",";
				$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batch_id."',".$$orderId.",".$prod_id.",'".$prod_name_dtls."','".$$rollNo."','".$$diaType."','".$$rollId."',".$$barcodeNo.",".$$qcPassQty.",".$id_dtls.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_dtls_batch = $id_dtls_batch+1;
				
				if($data_array_roll_for_batch!="") $data_array_roll_for_batch.= ",";
				$data_array_roll_for_batch.="(".$id_roll.",'".$$barcodeNo."',".$batch_id.",".$id_dtls_batch.",'".$$orderId."',66,'".$$rollWgt."','".$$reJectQty."','".$$qcPassQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_roll = $id_roll+1;

				$z++;
			}
			
			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$id_dtls.",".$id.",".$id_trans.",'".$prod_id."','".$batch_id."','".$$bodyPartId."','".$$deterId."','".$$gsm."','".$$dia."','".$$diaType."','".$color_id."','".$$rollWgt."','".$$qcPassQty."','".$$reJectQty."','".$$orderId."','".$$cboMachine."','".$$cboShift."','".$$rack."','".$$shelf."','".$$rollId."','".$$rollNo."','".$$barcodeNo."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",'".$$barcodeNo."',".$id.",".$id_dtls.",'".$$orderId."',66,'".$$rollWgt."','".$$reJectQty."','".$$qcPassQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

			if($data_array_prop!="") $data_array_prop.= ",";
			$data_array_prop.="(".$id_prop.",".$id_trans.",1,66,'".$id_dtls."','".$$orderId."','".$prod_id."','".$color_id."','".$$qcPassQty."','".$$reJectQty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			$barcodeNos.=$$barcodeNo."__".$id_dtls."__".$id_roll.",";
			$id_dtls = $id_dtls+1;
			$id_roll = $id_roll+1;
			$id_prop = $id_prop+1;
		}
		
		$avg_rate_per_unit=0; $stock_value=0;
		foreach($prod_new_array as $prod_id=>$current_stock)
		{
			$product_data=explode("**",$prod_data_array[$prod_id]);
			$deterId=$product_data[0];
			$consComp=trim($product_data[1]);
			$prod_name_dtls=$product_data[2];
			$color_id=$product_data[3];
			$gsm=$product_data[4];
			$dia=$product_data[5];
			$last_purchased_qnty=$current_stock;
			
			if($data_array_prod!="") $data_array_prod.=",";
			$data_array_prod.="(".$prod_id.",".$cbo_company_id.",2,".$deterId.",'".$consComp."','".$prod_name_dtls."',12,".$avg_rate_per_unit.",".$last_purchased_qnty.",".$current_stock.",".$stock_value.",".$color_id.",".$gsm.",'".$dia."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		//echo "10**insert into inv_receive_master (".$field_array.") values ".$data_array;die;
		$rID=sql_insert("inv_receive_master",$field_array,$data_array,0);
		if($rID) $flag=1; else $flag=0; 
		
		if(count($prod_id_array)>0)
		{
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				$prodUpdate=execute_query(bulk_update_sql_statement( "product_details_master", "id", $field_array_prod_update, $data_array_prod_update, $prod_id_array ));
				if($flag==1) 
				{
					if($prodUpdate) $flag=1; else $flag=0; 
				} 
			}
		}
		
		if($data_array_prod!="")
		{
			$prodInsert=sql_insert("product_details_master",$field_array_prod,$data_array_prod,0);
			if($flag==1) 
			{
				if($prodInsert) $flag=1; else $flag=0; 
			} 
		}
		
		//echo "10**insert into inv_transaction (".$field_array_trans.") values ".$data_array_trans;die;
		if(str_replace("'","",$fabric_store_auto_update)==1)
		{
			$transInsert=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
			if($flag==1) 
			{
				if($transInsert) $flag=1; else $flag=0; 
			} 
		}
		//echo "10**".$flag;die;
		//echo "10**insert into pro_finish_fabric_rcv_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
		$rID2=sql_insert("pro_finish_fabric_rcv_dtls",$field_array_dtls,$data_array_dtls,1);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		}
		//echo "10**insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;
		$rID3=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		}
		
		//echo "10**insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;
		$rID4=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
		if($flag==1) 
		{
			if($rID4) $flag=1; else $flag=0; 
		}
		
		if($data_array_batch_dtls!="")
		{
			$data_array_batch="(".$batchtbl_id.",'".$txt_batch_no."',66,".$txt_recv_date.",".$cbo_company_id.",'".$color_id_batch."','".$batch_weight."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$rID5=sql_insert("pro_batch_create_mst",$field_array_batch,$data_array_batch,1);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			}
			
			$rID6=sql_insert("pro_batch_create_dtls",$field_array_batch_dtls,$data_array_batch_dtls,1);
			if($flag==1) 
			{
				if($rID6) $flag=1; else $flag=0; 
			}
			
			//echo "10**insert into pro_batch_create_dtls (".$field_array_batch_dtls.") values ".$data_array_batch_dtls;die;
			$rID7=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll_for_batch,1);
			if($flag==1) 
			{
				if($rID7) $flag=1; else $flag=0; 
			} 
		}
		//echo $flag;die;
		if($db_type==0)
		{
			if($flag==1) 
			{
				mysql_query("COMMIT");  
				echo "0**".$id."**".$new_mrr_number[0]."**".substr($barcodeNos,0,-1);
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
		//echo $new_batch_no."**".$new_batch_id;die;
		$field_array="receive_date*knitting_source*knitting_company*challan_no*store_id*updated_by*update_date";
		$data_array=$txt_recv_date."*".$cbo_service_source."*".$cbo_service_company."*".$txt_recv_challan."*".$cbo_store_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$productDataArray=array(); $stockArray=array();
		$productData=sql_select("select id, company_id, detarmination_id, current_stock, gsm, dia_width, color from product_details_master where item_category_id=2 and status_active=1 and is_deleted=0");
		foreach($productData as $row)
		{
			$productDataArray[$row[csf('company_id')]][$row[csf('detarmination_id')]][$row[csf('gsm')]][$row[csf('dia_width')]][$row[csf('color')]]=$row[csf('id')];
			$stockArray[$row[csf('id')]]=$row[csf('current_stock')];
		}
		
		$txt_deleted_id=str_replace("'","",$txt_deleted_id);
		$deleted_id_arr=explode(",",$txt_deleted_id);
		
		$adj_prod_array=array(); $update_dtls_id=''; $batch_ids=''; $update_trans_id_arr=array(); $update_trans_id='';
		$prevData=sql_select("select id, trans_id, prod_id, batch_id, receive_qnty from pro_finish_fabric_rcv_dtls where mst_id=$update_id and status_active=1 and is_deleted=0");
		foreach($prevData as $row)
		{
			$stockArray[$row[csf('prod_id')]]-=$row[csf('receive_qnty')];
			$update_trans_id_arr[$row[csf('id')]]=$row[csf('trans_id')];
			$update_dtls_id=$row[csf('id')].",";
			$batch_ids=$row[csf('batch_id')].",";
			
			if(in_array($row[csf('id')],$deleted_id_arr))
			{
				$update_trans_id.=$row[csf('trans_id')].",";
				$adj_prod_array[$row[csf('prod_id')]]=$row[csf('prod_id')];
			}
		}
		
		if($new_batch_id=="")
		{
			$prev_new_batch_id=return_field_value("id","pro_batch_create_mst","id in(".substr($batch_ids,0,-1).") and entry_form=66");
			if($prev_new_batch_id!="") $cond=" and id<>$prev_new_batch_id";
			if(is_duplicate_field("batch_no", "pro_batch_create_mst", "batch_no='".$new_batch_no."' and company_id=$cbo_company_id $cond")==1)
			{
				check_table_status( $_SESSION['menu_id'],0);
				echo "11**0"; 
				die;			
			}
			
			if($prev_new_batch_id=="")
			{
				$batchtbl_id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
				$field_array_batch="id, batch_no, entry_form, batch_date, company_id, color_id, batch_weight, inserted_by, insert_date";
			}
			else
			{
				$field_array_batch="batch_no*batch_date*color_id*batch_weight*updated_by*update_date";
				$batchtbl_id=$prev_new_batch_id;
			}
		}
		else
		{
			$field_array_batch="batch_no*batch_date*color_id*batch_weight*updated_by*update_date";
			$batchtbl_id=$new_batch_id;
			$entry_form[$new_batch_id]=66;
		}
		
		$product_id=return_next_id( "id", "product_details_master", 1 ) ;
		$field_array_prod="id, company_id, item_category_id, detarmination_id, item_description, product_name_details, unit_of_measure, avg_rate_per_unit, last_purchased_qnty, current_stock, stock_value, color, gsm, dia_width, inserted_by, insert_date";
		$field_array_prod_update="avg_rate_per_unit*last_purchased_qnty*current_stock*stock_value*updated_by*update_date";
		
		if(str_replace("'","",$fabric_store_auto_update)==1)
		{
			$id_trans=return_next_id( "id", "inv_transaction", 1 )-1;
			$order_rate=0; $order_amount=0; $cons_rate=0; $cons_amount=0;
			$field_array_trans="id, mst_id, company_id, prod_id, item_category, transaction_type, transaction_date, store_id, order_uom, order_qnty, order_rate, order_amount, cons_uom, cons_quantity, cons_reject_qnty, cons_rate, cons_amount, balance_qnty, balance_amount, machine_id, rack, self, inserted_by, insert_date";
			$field_array_trans_update="prod_id*transaction_date*store_id*order_qnty*cons_quantity*cons_reject_qnty*balance_qnty*machine_id*rack*self*updated_by*update_date";
		}
		
		$rate=0; $amount=0; $stock_value=0; $avg_rate_per_unit=0;
		$field_array_dtls="id, mst_id, trans_id, prod_id, batch_id, body_part_id, fabric_description_id, gsm, width, dia_width_type, color_id,production_qty, receive_qnty, reject_qty, order_id, machine_no_id, shift_name, rack_no, shelf_no, roll_id, roll_no, barcode_no, inserted_by, insert_date";
		$field_array_dtls_update="prod_id*batch_id*body_part_id*fabric_description_id*gsm*width*dia_width_type*color_id*production_qty*receive_qnty*
		reject_qty*order_id*machine_no_id*shift_name*rack_no*shelf_no*roll_id*roll_no*barcode_no*updated_by*update_date";
		$id_dtls=return_next_id( "id", "pro_finish_fabric_rcv_dtls", 1 ) ;
		
		$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, reject_qnty, qc_pass_qnty, roll_no, roll_id, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 ); 
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, returnable_qnty, inserted_by, insert_date";
 		$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );
		
		$field_array_batch_dtls="id, mst_id, po_id, prod_id, item_description, roll_no, width_dia_type, roll_id, barcode_no, batch_qnty, dtls_id, inserted_by, insert_date";
		$id_dtls_batch = return_next_id( "id", "pro_batch_create_dtls", 1 );
		
		$barcodeNos=''; $prod_id_array=array(); $prod_data_array=array(); $prod_new_array=array(); $company_id=str_replace("'","",$cbo_company_id); $z=1; 
		$batch_weight=0; $txt_batch_no='';
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$barcodeNo="barcodeNo_".$j;
			$rollNo="rollNo_".$j;
			$batchNo="batchNo_".$j;
			$bodyPartId="bodyPartId_".$j;
			$consComp="consComp_".$j;
			$gsm="gsm_".$j;
			$dia="dia_".$j;
			$color="color_".$j;
			$diaType="diaType_".$j;
			$reJectQty="reJectQty_".$j;
			$qcPassQty="qcPassQty_".$j;
			$cboMachine="cboMachine_".$j;
			$cboShift="cboShift_".$j;
			$rack="rack_".$j;
			$shelf="shelf_".$j;
			$batchId="batchId_".$j;
			$deterId="deterId_".$j;
			$orderId="orderId_".$j;
			$rollWgt="rollWgt_".$j;
			$rollId="rollId_".$j;
			$dtlsId="dtlsId_".$j;
			$rolltableId="rolltableId_".$j;

			$batch_id=$$batchId;
			$color_name=trim($$color);

			if(!in_array($color_name,$new_array_color))
			{
				$color_id = return_id( $color_name, $color_arr, "lib_color", "id,color_name");  
				$new_array_color[$color_id]=$color_name;
			}
			else $color_id =  array_search($color_name, $new_array_color); 
			
			$prod_id=$productDataArray[$company_id][$$deterId][$$gsm][$$dia][$color_id];
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				$stock_qnty=$$qcPassQty;
				$last_purchased_qnty=$$qcPassQty;
			}
			else
			{
				$stock_qnty=0;
				$last_purchased_qnty=0;
			}
			
			$prod_name_dtls=trim($$consComp).", ".trim($$gsm).", ".trim($$dia);
			if($prod_id=="")
			{
				$dataString=$$deterId."**".$$consComp."**".$prod_name_dtls."**".$color_id."**".trim($$gsm)."**".trim($$dia);	
				$prod_id=array_search($dataString, $prod_data_array); 
				if($prod_id=="")
				{
					$prod_id=$product_id;
					$prod_data_array[$prod_id]=$dataString;	
					$prod_new_array[$prod_id]=$stock_qnty;
					$product_id=$product_id+1;
				}
				else
				{
					$prod_new_array[$prod_id]+=$stock_qnty;
				}
			}
			else
			{
				$current_stock=$stockArray[$prod_id]+$stock_qnty;
				$prod_id_array[]=$prod_id;
				$data_array_prod_update[$prod_id]=explode("*",($avg_rate_per_unit."*'".$last_purchased_qnty."'*'".$current_stock."'*'".$stock_value."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
			}
			
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				if($$rolltableId>0)
				{
					$transId=$update_trans_id_arr[$$dtlsId];
					$transId_arr[]=$transId;
					$data_array_update_trans[$transId]=explode("*",($prod_id."*".$txt_recv_date."*".$cbo_store_name."*'".$$qcPassQty."'*'".$$qcPassQty."'*'".$$reJectQty."'*'".$$qcPassQty."'*'".$$cboMachine."'*'".$$rack."'*'".$$shelf."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				}
				else
				{
					$id_trans=$id_trans+1;
					if($data_array_trans!="") $data_array_trans.=",";
					$data_array_trans.="(".$id_trans.",".$update_id.",".$cbo_company_id.",'".$prod_id."',2,1,".$txt_recv_date.",".$cbo_store_name.",12,'".$$qcPassQty."',".$rate.",".$amount.",12,".$$qcPassQty.",".$$qcPassQty.",'".$$reJectQty."',".$rate.",".$amount.",".$$qcPassQty.",".$amount.",'".$$cboMachine."','".$$rack."','".$$shelf."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
					$transId=$id_trans;
				}
			}
			else
			{
				$transId=0;
			}
			
			if($$rolltableId>0)
			{
				$dtlsId_arr[]=$$dtlsId;
				$data_array_update_dtls[$$dtlsId]=explode("*",($prod_id."*'".$batch_id."'*'".$$bodyPartId."'*'".$$deterId."'*'".$$gsm."'*'".$$dia."'*'".$$diaType."'*'".$color_id."'*'".$$rollWgt."'*'".$$qcPassQty."'*'".$$reJectQty."'*'".$$orderId."'*'".$$cboMachine."'*'".$$cboShift."'*'".$$rack."'*'".$$shelf."'*'".$$rollId."'*'".$$rollNo."'*'".$$barcodeNo."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));	
				$dtlsId_prop=$$dtlsId;
			}
			else
			{
				if($data_array_dtls!="") $data_array_dtls.=",";
				$data_array_dtls.="(".$id_dtls.",".$update_id.",".$transId.",'".$prod_id."','".$batch_id."','".$$bodyPartId."','".$$deterId."','".$$gsm."','".$$dia."','".$$diaType."','".$color_id."','".$$rollWgt."','".$$qcPassQty."','".$$reJectQty."','".$$orderId."','".$$cboMachine."','".$$cboShift."','".$$rack."','".$$shelf."','".$$rollId."','".$$rollNo."','".$$barcodeNo."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$dtlsId_prop=$id_dtls;
				$id_dtls = $id_dtls+1;
			}
			
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",'".$$barcodeNo."',".$update_id.",".$dtlsId_prop.",'".$$orderId."',66,'".$$rollWgt."','".$$reJectQty."','".$$qcPassQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$barcodeNos.=$$barcodeNo."__".$dtlsId_prop."__".$id_roll.",";
			$id_roll = $id_roll+1;

			if($data_array_prop!="") $data_array_prop.= ",";
			$data_array_prop.="(".$id_prop.",".$transId.",1,66,'".$dtlsId_prop."','".$$orderId."','".$prod_id."','".$color_id."','".$$qcPassQty."','".$$reJectQty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			if($batch_id=="" || $entry_form[$batch_id]==66)
			{
				$batch_weight+=$$qcPassQty;
				$color_id_batch=$color_id;
				
				if($data_array_batch_dtls!="") $data_array_batch_dtls.=",";
				$data_array_batch_dtls.="(".$id_dtls_batch.",'".$batchtbl_id."',".$$orderId.",".$prod_id.",'".$prod_name_dtls."','".$$rollNo."','".$$diaType."','".$$rollId."',".$$barcodeNo.",".$$qcPassQty.",".$id_dtls.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_dtls_batch = $id_dtls_batch+1;
				
				if($data_array_roll_for_batch!="") $data_array_roll_for_batch.= ",";
				$data_array_roll_for_batch.="(".$id_roll.",'".$$barcodeNo."',".$batchtbl_id.",".$id_dtls_batch.",'".$$orderId."',66,'".$$rollWgt."','".$$reJectQty."','".$$qcPassQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$id_roll = $id_roll+1;

				$z++;
			}
			$id_prop = $id_prop+1;
		}
		
		foreach($adj_prod_array as $prod_id)
		{
			if(!in_array($prod_id,$prod_id_array))
			{
				$current_stock=$stockArray[$prod_id];
				$prod_id_array[]=$prod_id;
				$data_array_prod_update[$prod_id]=explode("*",($avg_rate_per_unit."*'".$last_purchased_qnty."'*'".$current_stock."'*'".$stock_value."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
			}
		}
		
		$avg_rate_per_unit=0; $stock_value=0;
		foreach($prod_new_array as $prod_id=>$current_stock)
		{
			$product_data=explode("**",$prod_data_array[$prod_id]);
			$deterId=$product_data[0];
			$consComp=trim($product_data[1]);
			$prod_name_dtls=$product_data[2];
			$color_id=$product_data[3];
			$gsm=$product_data[4];
			$dia=$product_data[5];
			$last_purchased_qnty=$current_stock;
			
			if($data_array_prod!="") $data_array_prod.=",";
			$data_array_prod.="(".$prod_id.",".$cbo_company_id.",2,".$deterId.",'".$consComp."','".$prod_name_dtls."',12,".$avg_rate_per_unit.",".$last_purchased_qnty.",".$current_stock.",".$stock_value.",".$color_id.",".$gsm.",'".$dia."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		$rID=sql_update("inv_receive_master",$field_array,$data_array,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; 
		
		if(count($prod_id_array)>0)
		{
			if(str_replace("'","",$fabric_store_auto_update)==1)
			{
				$prodUpdate=execute_query(bulk_update_sql_statement( "product_details_master", "id", $field_array_prod_update, $data_array_prod_update, $prod_id_array ));
				if($flag==1) 
				{
					if($prodUpdate) $flag=1; else $flag=0; 
				} 
			}
		}
		
		if($data_array_prod!="")
		{
			$prodInsert=sql_insert("product_details_master",$field_array_prod,$data_array_prod,0);
			if($flag==1) 
			{
				if($prodInsert) $flag=1; else $flag=0; 
			} 
		}
		
		//echo "10**insert into inv_transaction (".$field_array_trans.") values ".$data_array_trans;die;
		if(str_replace("'","",$fabric_store_auto_update)==1)
		{
			if(count($transId_arr)>0)
			{
				$transUpdate=execute_query(bulk_update_sql_statement( "inv_transaction", "id", $field_array_trans_update, $data_array_update_trans, $transId_arr ));
				if($flag==1) 
				{
					if($transUpdate) $flag=1; else $flag=0; 
				} 
			}
			
			if($data_array_trans!="")
			{
				$transInsert=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
				if($flag==1) 
				{
					if($transInsert) $flag=1; else $flag=0; 
				} 
			}
		}
		
		if(count($dtlsId_arr)>0)
		{
			//echo bulk_update_sql_statement("pro_finish_fabric_rcv_dtls", "id", $field_array_dtls_update, $data_array_update_dtls, $dtlsId_arr );die;
			$rID2=execute_query(bulk_update_sql_statement("pro_finish_fabric_rcv_dtls", "id", $field_array_dtls_update, $data_array_update_dtls, $dtlsId_arr ));
			if($flag==1) 
			{
				if($rID2) $flag=1; else $flag=0; 
			}
		}
		
		if($data_array_dtls!="")
		{
			//echo "10**insert into pro_finish_fabric_rcv_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
			$rID3=sql_insert("pro_finish_fabric_rcv_dtls",$field_array_dtls,$data_array_dtls,1);
			if($flag==1) 
			{
				if($rID3) $flag=1; else $flag=0; 
			}
		}
		
		if($txt_deleted_id!="")
		{
			$field_array_status="updated_by*update_date*status_active*is_deleted";
			$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
			$statusChangeTrans=sql_multirow_update("inv_transaction",$field_array_status,$data_array_status,"id",$update_trans_id,0);
			$statusChangeDtls=sql_multirow_update("pro_finish_fabric_rcv_dtls",$field_array_status,$data_array_status,"id",$update_delete_dtls_id,0);
			if($flag==1) 
			{
				if($statusChangeTrans && $statusChangeDtls) $flag=1; else $flag=0; 
			}
			
		}
		
		$delete_roll=execute_query( "delete from pro_roll_details where mst_id=$update_id and entry_form=66",0);
		$deletBatch_dtls=execute_query( "delete from pro_batch_create_dtls where mst_id=$batchtbl_id",0);
		$deletBatch_roll=execute_query( "delete from pro_roll_details where mst_id=$batchtbl_id and entry_form=66",0);
		$delete_prop=execute_query( "delete from order_wise_pro_details where dtls_id in(".substr($update_dtls_id,0,-1).") and entry_form=66",0);
		if($flag==1) 
		{
			if($delete_roll && $deletBatch_dtls && $deletBatch_roll && $delete_prop) $flag=1; else $flag=0; 
		}
		
		//echo "10**insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;
		$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
		if($flag==1) 
		{
			if($rID4) $flag=1; else $flag=0; 
		}
		
		//echo "10**insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;
		$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
		if($flag==1) 
		{
			if($rID5) $flag=1; else $flag=0; 
		}
		
		if($data_array_batch_dtls!="")
		{
			if($prev_new_batch_id=="" && $new_batch_id=="")
			{
				$data_array_batch="(".$batchtbl_id.",'".$new_batch_no."',66,".$txt_recv_date.",".$cbo_company_id.",'".$color_id_batch."','".$batch_weight."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$rID6=sql_insert("pro_batch_create_mst",$field_array_batch,$data_array_batch,1);
			}
			else
			{
				$data_array_batch="'".$new_batch_no."'*".$txt_recv_date."*'".$color_id_batch."'*'".$batch_weight."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
				$rID6=sql_update("pro_batch_create_mst",$field_array_batch,$data_array_batch,"id",$batchtbl_id,1);
			}
			if($flag==1) 
			{
				if($rID6) $flag=1; else $flag=0; 
			}
			
			$rID7=sql_insert("pro_batch_create_dtls",$field_array_batch_dtls,$data_array_batch_dtls,1);
			if($flag==1) 
			{
				if($rID7) $flag=1; else $flag=0; 
			}
			
			//echo "10**insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll_for_batch;die;
			$rID8=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll_for_batch,1);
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
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_recv_no)."**".substr($barcodeNos,0,-1);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**".str_replace("'", '', $update_id)."**";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con);  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_recv_no)."**".substr($barcodeNos,0,-1);
			}
			else
			{
				oci_rollback($con);
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="mrr_popup")
{
	echo load_html_head_contents("Receive Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
	
		function js_set_value(id)
		{
			$('#hidden_system_id').val(id);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:760px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:760px; margin-left:2px">
            <table cellpadding="0" cellspacing="0" width="750" border="1" rules="all" class="rpt_table">
                <thead>
                    <th>Receive Date Range</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Please Enter Receive No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    	<input type="hidden" name="hidden_system_id" id="hidden_system_id">  
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    	<input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
					  	<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
					</td>
                    <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Receive No",2=>"Challan No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 120, $search_by_arr,"", 0, "--Select--", 1,$dd,0 );
						?>
                    </td>     
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $cbo_company_id; ?>, 'create_challan_search_list_view', 'search_div', 'finish_fab_prod_roll_wise_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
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
	if(trim($data[0])!="")
	{
		if($search_by==1) $search_field_cond="and recv_number like '$search_string'";
		else if($search_by==2) $search_field_cond="and challan_no like '$search_string'";
	}
	
	if($db_type==0) 
	{
		$year_field="YEAR(insert_date) as year,";
	}
	else if($db_type==2) 
	{
		$year_field="to_char(insert_date,'YYYY') as year,";
	}
	else $year_field="";//defined Later
	
	$sql = "select id, $year_field recv_number_prefix_num, recv_number, knitting_source, knitting_company, receive_date, store_id, challan_no from inv_receive_master where entry_form=66 and status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $date_cond order by id"; 
	//echo $sql;//die;
	$result = sql_select($sql);

	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="70">Receive No</th>
            <th width="60">Year</th>
            <th width="80">Challan No</th>
            <th width="120">Service Source</th>
            <th width="140">Service Company</th>
            <th width="110">Store Name</th>
            <th>Receive date</th>
        </thead>
	</table>
	<div style="width:740px; max-height:230px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
                if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
				 
				$dye_comp="&nbsp;";
                if($row[csf('knitting_source')]==1)
					$dye_comp=$company_arr[$row[csf('knitting_company')]]; 
				else
					$dye_comp=$supllier_arr[$row[csf('knitting_company')]];
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $row[csf('id')]; ?>');"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="70"><p>&nbsp;<? echo $row[csf('recv_number_prefix_num')]; ?></p></td>
                    <td width="60" align="center"><p><? echo $row[csf('year')]; ?></p></td>
                    <td width="80"><p><? echo $row[csf('challan_no')]; ?>&nbsp;</p></td>
                    <td width="120"><p><? echo $knitting_source[$row[csf('knitting_source')]]; ?>&nbsp;</p></td>
                    <td width="140"><p><? echo $dye_comp; ?>&nbsp;</p></td>
                    <td width="110"><p><? echo $store_arr[$row[csf('store_id')]]; ?>&nbsp;</p></td>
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

if($action=="populate_data_from_data")
{
	$sql = "select id, company_id, recv_number, knitting_source, knitting_company, receive_date, store_id, challan_no from inv_receive_master where id=$data and entry_form=66";
	$res = sql_select($sql);	
	foreach($res as $row)
	{		
		echo "$('#txt_recv_no').val('".$row[csf("recv_number")]."');\n";
		echo "$('#cbo_company_id').val(".$row[csf("company_id")].");\n";
		echo "$('#cbo_company_id').attr('disabled','true')".";\n";
		echo "$('#cbo_service_source').attr('disabled','true')".";\n";
		echo "$('#txt_recv_date').val('".change_date_format($row[csf("receive_date")])."');\n";
		echo "$('#cbo_service_source').val(".$row[csf("knitting_source")].");\n";
		echo "load_drop_down( 'requires/finish_fab_prod_roll_wise_entry_controller', ".$row[csf("knitting_source")]."+'**'+".$row[csf("company_id")].", 'load_drop_down_knitting_com', 'dyeing_company_td' );\n";
		echo "$('#cbo_service_company').val(".$row[csf("knitting_company")].");\n";
		echo "$('#txt_recv_challan').val(".$row[csf("challan_no")].");\n";
		echo "$('#cbo_store_name').val(".$row[csf("store_id")].");\n";
		echo "$('#update_id').val(".$row[csf("id")].");\n";
  	}
	exit();	
}

if($action=="barcode_nos")
{
	if($db_type==0) 
	{
		$barcode_nos=return_field_value("group_concat(barcode_no order by id desc) as barcode_nos","pro_roll_details","entry_form=66 and status_active=1 and is_deleted=0 and mst_id=$data","barcode_nos");
	}
	else if($db_type==2) 
	{
		$barcode_nos=return_field_value("LISTAGG(barcode_no, ',') WITHIN GROUP (ORDER BY id desc) as barcode_nos","pro_roll_details","entry_form=66 and status_active=1 and is_deleted=0 and mst_id=$data","barcode_nos");
	}
	echo $barcode_nos;
	exit();	
}


if($action=="barcode_popup")
{
	echo load_html_head_contents("Barcode Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
	if($service_source>0) $disable=1; else $disable=0;  
?> 

	<script>
	
		var selected_id = new Array();
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( str) 
		{
			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );
			
			if( jQuery.inArray( $('#txt_individual_id' + str).val(), selected_id ) == -1 ) {
				selected_id.push( $('#txt_individual_id' + str).val() );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == $('#txt_individual_id' + str).val() ) break;
				}
				selected_id.splice( i, 1 );
			}
			var id = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
			}
			id = id.substr( 0, id.length - 1 );
			
			$('#hidden_barcode_nos').val( id );
		}
		
		function fnc_close()
		{
			parent.emailwindow.hide();
		}
		
		function reset_hide_field()
		{
			$('#hidden_barcode_nos').val( '' );
			selected_id = new Array();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:760px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:760px; margin-left:2px">
		<legend>Enter search words</legend>           
            <table cellpadding="0" cellspacing="0" width="550" border="1" rules="all" class="rpt_table">
                <thead>
                	<th class="must_entry_caption">Service Source</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Please Enter Order No</th>
                    <th>Barcode No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="hidden_barcode_nos" id="hidden_barcode_nos">  
                    </th> 
                </thead>
                <tr class="general">
                	<td>
						<? echo create_drop_down( "cbo_service_source", 152, $knitting_source, "", 1, "-- Select --", $service_source, "",$disable,"1,3" ); ?>
                    </td>
                    <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Order No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 120, $search_by_arr,"", 0, "--Select--", 1,$dd,0 );
						?>
                    </td> 
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 			
                    <td><input type="text" name="barcode_no" id="barcode_no" style="width:120px" class="text_boxes" /></td>    			
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $company_id; ?>+'_'+document.getElementById('barcode_no').value+'_'+document.getElementById('cbo_service_source').value, 'create_barcode_search_list_view', 'search_div', 'finish_fab_prod_roll_wise_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);reset_hide_field();')" style="width:100px;" />
                     </td>
                </tr>
           </table>
           <div style="width:100%; margin-top:5px; margin-left:10px" id="search_div" align="left"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_barcode_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$company_id =$data[2];
	$barcode_no =trim($data[3]);
	$service_source=$data[4];

	if($service_source==0) { echo "Please Select Service Source"; die;}
	
	$search_field_cond="";
	if(trim($data[0])!="")
	{
		if($search_by==1) $search_field_cond="and d.po_number like '$search_string'";
	}
	
	if($barcode_no!="")
	{
		$barcode_cond="and c.barcode_no='$barcode_no'";
	}
	
	$scanned_barcode_arr=array();
	$barcodeData=sql_select( "select barcode_no from pro_roll_details where entry_form=66 and status_active=1 and is_deleted=0");
	foreach ($barcodeData as $row)
	{
		$scanned_barcode_arr[$row[csf('barcode_no')]]=$row[csf('barcode_no')];
	}
	
	$product_arr=return_library_array( "select id, product_name_details from product_details_master where item_category_id=13",'id','product_name_details');
	
	if($service_source==1)
	{
		$sql="SELECT a.batch_no, b.prod_id, c.barcode_no, c.roll_no, c.qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM pro_batch_create_mst a, pro_batch_create_dtls b, pro_roll_details c, wo_po_break_down d WHERE a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id=d.id and a.company_id=$company_id and a.entry_form=0 and c.entry_form=64 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 and c.barcode_no>0 $search_field_cond $barcode_cond"; 
		$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="80">Batch No</th>
            <th width="150">Fabric Description</th>
            <th width="80">Job No</th>
            <th width="100">Order No</th>
            <th width="80">Shipment Date</th>
            <th width="80">Barcode No</th>
            <th width="60">Roll No</th>
            <th>Roll Qty.</th>
        </thead>
	</table>
	<div style="width:750px; max-height:210px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
				if($scanned_barcode_arr[$row[csf('barcode_no')]]=="")
				{
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
				?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i; ?>)"> 
						<td width="40">
							<? echo $i; ?>
							 <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i; ?>" value="<?php echo $row[csf('barcode_no')]; ?>"/>
						</td>
                        <td width="80"><p><? echo $row[csf('batch_no')]; ?></p></td>
						<td width="150"><p><? echo $product_arr[$row[csf('prod_id')]]; ?></p></td>
						<td width="80"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
						<td width="100"><p><? echo $row[csf('po_number')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
						<td width="80"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
						<td width="60">&nbsp;&nbsp;<? echo $row[csf('roll_no')]; ?></td>
						<td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
					</tr>
				<?
					$i++;
				}
			}
        	?>
        </table>
    </div>
    <?
	}
	else
	{
		$sql="SELECT b.prod_id, c.barcode_no, c.roll_no, c.qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM inv_receive_mas_batchroll a, pro_grey_batch_dtls b, pro_roll_details c, wo_po_break_down d WHERE a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id=d.id and a.company_id=$company_id and c.entry_form=63 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 $search_field_cond $barcode_cond
		union all
		select b.prod_id, c.barcode_no, c.roll_no, c.qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM inv_issue_master a, inv_grey_fabric_issue_dtls b, pro_roll_details c, wo_po_break_down d WHERE a.id=b.mst_id and b.id=c.dtls_id and c.po_breakdown_id=d.id and a.company_id=$company_id and c.entry_form=61 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 $search_field_cond $barcode_cond
		"; 
		//echo $sql;//die;
		$result = sql_select($sql);
		?>
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table">
			<thead>
				<th width="40">SL</th>
				<th width="150">Fabric Description</th>
				<th width="100">Job No</th>
				<th width="110">Order No</th>
				<th width="80">Shipment Date</th>
				<th width="100">Barcode No</th>
				<th width="70">Roll No</th>
				<th>Roll Qty.</th>
			</thead>
		</table>
		<div style="width:750px; max-height:210px; overflow-y:scroll" id="list_container_batch" align="left">	 
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table" id="tbl_list_search">  
			<?
				$i=1; $print_barcode_array=array();
				foreach ($result as $row)
				{  
					if($scanned_barcode_arr[$row[csf('barcode_no')]]=="")
					{
						if(!in_array($row[csf('barcode_no')],$print_barcode_array))
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
						?>
							<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i; ?>)"> 
								<td width="40">
									<? echo $i; ?>
									 <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i; ?>" value="<?php echo $row[csf('barcode_no')]; ?>"/>
								</td>
								<td width="150"><p><? echo $product_arr[$row[csf('prod_id')]]; ?></p></td>
								<td width="100"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
								<td width="110"><p><? echo $row[csf('po_number')]; ?></p></td>
								<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
								<td width="100"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
								<td width="70">&nbsp;&nbsp;<? echo $row[csf('roll_no')]; ?></td>
								<td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
							</tr>
						<?
							$print_barcode_array[]=$row[csf('barcode_no')];
							$i++;
						}
					}
				}
				?>
			</table>
		</div>
    <?
	}
	?>
    <table width="720">
        <tr>
            <td align="center">
            	<input type="hidden" name="service_source" id="service_source" value="<?php echo $service_source; ?>"/>
                <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
            </td>
        </tr>
    </table>
<?	
exit();
}

if($action=="fabric_store_auto_update")
{
	$fabric_store_auto_update=return_field_value("auto_update","variable_settings_production","company_name='$data' and variable_list=15 and item_category_id=2 and is_deleted=0 and status_active=1");
	if($fabric_store_auto_update==2) $fabric_store_auto_update=0; else $fabric_store_auto_update=1;
	echo "document.getElementById('fabric_store_auto_update').value 	= '".$fabric_store_auto_update."';\n";
	
	exit();	
}

?>
