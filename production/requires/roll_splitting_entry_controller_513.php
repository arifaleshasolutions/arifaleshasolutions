
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');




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
		
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$hidden_company_id), '', 'RS', date("Y",time()), 5, "select system_number_prefix, system_number_prefix_num from pro_roll_split where company_id=$hidden_company_id and $year_cond=".date('Y',time())." order by id desc", "system_number_prefix", "system_number_prefix_num" ));
		$id=return_next_id( "id", "pro_roll_split", 1 ) ;
				 
		$field_array="id,system_number_prefix,system_number_prefix_num,system_number,company_id,roll_id,roll_no,order_id,roll_wgt,barcode_no,
		split_from_id,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',".$hidden_company_id.",".$hidden_rollId.",".$hidden_roll_mst.",".$hidden_po_breakdown_id.",".$hidden_roll_wgt.",".$hidden_barcode.",".$hidden_table_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		$dtls_sql=sql_select("select mst_id,roll_id,knitting_source,knitting_company,booking_no,receive_basis,prod_id,body_part_id,febric_description_id,
		gsm,width,roll_wgt,buyer_id,job_no, order_id,color_id, inserted_by, insert_date from pro_grey_batch_dtls where id=$hidden_dtls_id");
		
		foreach($dtls_sql as $inf)
		{
		$knitting_source=$inf[csf('knitting_source')];	
		$knitting_company=$inf[csf('knitting_company')];
		$booking_no=$inf[csf('booking_no')];
		$receive_basis=$inf[csf('receive_basis')];
		$prod_id=$inf[csf('prod_id')];
		$body_part_id=$inf[csf('body_part_id')];
		$febric_description_id=$inf[csf('febric_description_id')];
		$gsm=$inf[csf('gsm')];
		$width=$inf[csf('width')];
		$buyer_id=$inf[csf('buyer_id')];
		$job_no=$inf[csf('job_no')];
		$order_id=$inf[csf('order_id')];
		$color_id=$inf[csf('color_id')];
		}
			
	    $id_roll = return_next_id( "id", "pro_roll_details", 1 );
		$id_dtls=return_next_id( "id", "pro_grey_batch_dtls", 1 ) ;
		$field_array_roll="id, barcode_year,barcode_suffix_no,barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty,qc_pass_qnty, reject_qnty, roll_id,roll_no,roll_split_from, inserted_by, insert_date";
		
		$field_array_dtls="id, mst_id,roll_id,knitting_source,knitting_company,booking_no,receive_basis,prod_id,body_part_id,febric_description_id,gsm,width,
		roll_wgt,buyer_id,job_no, order_id,color_id, inserted_by, insert_date";
		
		$barcode_year=date("y");  
		$barcode_suffix_no=return_field_value("max(barcode_suffix_no) as suffix_no","pro_roll_details","barcode_year=$barcode_year and entry_form=62","suffix_no");
		if(str_replace("'","",$hidden_entry_form)<10) $hidden_entry_form=str_pad(str_replace("'","",$hidden_entry_form),2,"0",STR_PAD_LEFT);
		else $hidden_entry_form=str_replace("'","",$hidden_entry_form);

		
		$barcodeNos=''; $prod_id_array=array(); $prod_data_array=array(); $prod_new_array=array(); $company_id=str_replace("'","",$cbo_company_id); $z=1; 
		$batch_weight=0; $txt_batch_no='';
		$total_split_qty=0;
		
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			//$barcodeNo="barcodeNo_".$j;
			$rollNo="roll_no_".$j;
			$update_roll_id="update_roll_id_".$j;
			$rollWgt="rollWgt_".$j;
			$roll_reject_qty=0;
			$barcode_suffix_no=$barcode_suffix_no+1;
			$barcode_no=$barcode_year."".$hidden_entry_form."".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
			
			if($data_array_dtls!="") $data_array_dtls.=",";
			if($data_array_roll!="") $data_array_roll.=",";
			$data_array_dtls.="(".$id_dtls.",".$hidden_mst_id.",".$id_roll.",'".$knitting_source."','".$knitting_company."','".$booking_no."','".$receive_basis."','".$prod_id."','".$body_part_id."','".$febric_description_id."','".$gsm."','".$width."','".$$rollWgt."','".$buyer_id."','".$job_no."','".$order_id."','".$color_id."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			$data_array_roll.="(".$id_roll.",".$barcode_year.",".$barcode_suffix_no.",".$barcode_no.",".$hidden_mst_id.",".$id_dtls.",".$hidden_po_breakdown_id.",62,'".$$rollWgt."','".$$rollWgt."','".$roll_reject_qty."',".$hidden_rollId.",'".$$rollNo."',".$hidden_table_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$total_split_qty+=str_replace("'","",$$rollWgt);
			$barcodeNos.=$barcode_no."__".$id_dtls."__".$id_roll.",";
			$id_dtls = $id_dtls+1;
			$id_roll = $id_roll+1;
		}
		
	

		$update_roll_wgt=str_replace("'","",$txt_original_wgt)-$total_split_qty;
		$rID=sql_insert("pro_roll_split",$field_array,$data_array,0);
		if($rID) $flag=1; else $flag=0; 
		
	
		
		$rID2=sql_insert("pro_grey_batch_dtls",$field_array_dtls,$data_array_dtls,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		}
		$rID3=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		}
		$field_array_dtls_update="roll_wgt*updated_by*update_date";
		$data_array_dtls_update="".$update_roll_wgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		if($flag==1) 
		{
			$rID4=sql_update("pro_grey_batch_dtls",$field_array_dtls_update,$data_array_dtls_update,"id",$hidden_dtls_id,1);
			if($rID4) $flag=1; else $flag=0; 
		}
		
		
		$field_array_roll_update="qc_pass_qnty*updated_by*update_date";
		$data_array_roll_update="".$update_roll_wgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		if($flag==1) 
		{
			$rID5=sql_update("pro_roll_details",$field_array_roll_update,$data_array_roll_update,"id",$hidden_table_id,1);
			if($rID5) $flag=1; else $flag=0; 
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

		$dtls_sql=sql_select("select mst_id,roll_id,knitting_source,knitting_company,booking_no,receive_basis,prod_id,body_part_id,febric_description_id,
		gsm,width,roll_wgt,buyer_id,job_no, order_id,color_id, inserted_by, insert_date from pro_grey_batch_dtls where id=$hidden_dtls_id");
		
		foreach($dtls_sql as $inf)
		{
			$knitting_source=$inf[csf('knitting_source')];	
			$knitting_company=$inf[csf('knitting_company')];
			$booking_no=$inf[csf('booking_no')];
			$receive_basis=$inf[csf('receive_basis')];
			$prod_id=$inf[csf('prod_id')];
			$body_part_id=$inf[csf('body_part_id')];
			$febric_description_id=$inf[csf('febric_description_id')];
			$gsm=$inf[csf('gsm')];
			$width=$inf[csf('width')];
			$buyer_id=$inf[csf('buyer_id')];
			$job_no=$inf[csf('job_no')];
			$order_id=$inf[csf('order_id')];
			$color_id=$inf[csf('color_id')];
		}
			
	    $id_roll = return_next_id( "id", "pro_roll_details", 1 );
		$id_dtls=return_next_id( "id", "pro_grey_batch_dtls", 1 ) ;
		$field_array_roll="id, barcode_year,barcode_suffix_no,barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty,qc_pass_qnty, reject_qnty, roll_id,roll_no,roll_split_from, inserted_by, insert_date";
		
		$field_array_dtls="id, mst_id,roll_id,knitting_source,knitting_company,booking_no,receive_basis,prod_id,body_part_id,febric_description_id,gsm,width,
		roll_wgt,buyer_id,job_no, order_id,color_id, inserted_by, insert_date";
		
		$barcode_year=date("y");  
		$barcode_suffix_no=return_field_value("max(barcode_suffix_no) as suffix_no","pro_roll_details","barcode_year=$barcode_year","suffix_no");
		if(str_replace("'","",$hidden_entry_form)<10) $hidden_entry_form=str_pad(str_replace("'","",$hidden_entry_form),2,"0",STR_PAD_LEFT);
		else $hidden_entry_form=str_replace("'","",$hidden_entry_form);
		
		$barcodeNos='';
		$batch_weight=0; $txt_batch_no='';
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$rollNo="roll_no_".$j;
			$update_roll_id="update_roll_id_".$j;
			$rollWgt="rollWgt_".$j;
			$barcodeNo="barcodeNo_".$j;
			$update_dtls_id="update_dtls_id_".$j;
			$roll_reject_qty=0;
		
			if(str_replace("'","",$$update_roll_id)!="")
			{
				$total_split_qty+=str_replace("'","",$$rollWgt);
				$update_roll_arr[]=$$update_roll_id;
				$update_dtls_arr[]=$$update_dtls_id;
				$data_array_roll_update[$$update_roll_id]=explode("*",($$rollWgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				$data_array_dtls_update[$$update_dtls_id]=explode("*",($$rollWgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				$barcodeNos.=$$barcodeNo."__".$$update_dtls_id."__".$$update_roll_id.",";
			}
			else
			{
			
				$barcode_suffix_no=$barcode_suffix_no+1;
				$barcode_no=$barcode_year."".$hidden_entry_form."".str_pad($barcode_suffix_no,7,"0",STR_PAD_LEFT);
				if($data_array_dtls!="") $data_array_dtls.=",";
				if($data_array_roll!="") $data_array_roll.=",";
				$data_array_dtls.="(".$id_dtls.",".$hidden_mst_id.",".$id_roll.",'".$knitting_source."','".$knitting_company."','".$booking_no."','".$receive_basis."','".$prod_id."','".$body_part_id."','".$febric_description_id."','".$gsm."','".$width."','".$$rollWgt."','".$buyer_id."','".$job_no."','".$order_id."','".$color_id."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$data_array_roll.="(".$id_roll.",".$barcode_year.",".$barcode_suffix_no.",".$barcode_no.",".$hidden_mst_id.",".$id_dtls.",".$hidden_po_breakdown_id.",62,'".$$rollWgt."','".$$rollWgt."','".$roll_reject_qty."',".$hidden_rollId.",'".$$rollNo."',".$hidden_table_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$total_split_qty+=str_replace("'","",$$rollWgt);
				$barcodeNos.=$barcode_no."__".$id_dtls."__".$id_roll.",";
				$id_dtls = $id_dtls+1;
				$id_roll = $id_roll+1;
			}
		}
		$field_array_dtls_deleted="updated_by*update_date*status_active*is_deleted";
		$field_array_roll_deleted="updated_by*update_date*status_active*is_deleted";
		$deleted_all_id=str_replace("'","",$deleted_all_id);
		
		if($deleted_ids!="")
		{
			$deleted_ids=explode(",",$deleted_all_id);
			foreach($deleted_ids as $ids)
			{
				$id_detals=explode("**",$ids);
				$deleted_roll_id[]=$id_detals[0];
				$deleted_detls_id[]=$id_detals[1];
				$data_array_roll_deleted[$id_detals[0]]=explode("*",($_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1"));
				$data_array_dtls_deleted[$id_detals[1]]=explode("*",($_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1"));
			}
		}
		$field_array_dtls_update="roll_wgt*updated_by*update_date";
		$field_array_roll_update="qc_pass_qnty*updated_by*update_date";
		$update_roll_arr[]=str_replace("'","",$hidden_table_id);
		$update_dtls_arr[]=str_replace("'","",$hidden_dtls_id);
		$update_roll_wgt=str_replace("'","",$txt_original_wgt)-$total_split_qty;
		$data_array_roll_update[str_replace("'","",$hidden_table_id)]=explode("*",($update_roll_wgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
		$data_array_dtls_update[str_replace("'","",$hidden_dtls_id)]=explode("*",($update_roll_wgt."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
		
		
		$flag=1;
		
		if(count($data_array_roll_deleted)>0)
		{
			$rollUpdate=execute_query(bulk_update_sql_statement( "pro_roll_details", "id", $field_array_roll_deleted, $data_array_roll_deleted, $deleted_roll_id ));
			if($flag==1) 
			{
				if($rollUpdate) $flag=1; else $flag=0; 
			} 
		}
		
		if(count($data_array_dtls_deleted)>0)
		{
			$rollUpdate=execute_query(bulk_update_sql_statement( "pro_grey_batch_dtls", "id", $field_array_dtls_deleted, $data_array_dtls_deleted, $deleted_detls_id ));
			if($flag==1) 
			{
				if($rollUpdate) $flag=1; else $flag=0; 
			} 
		}
		
		if(count($data_array_roll_update)>0)
		{
			$rollUpdate=execute_query(bulk_update_sql_statement( "pro_roll_details", "id", $field_array_roll_update, $data_array_roll_update, $update_roll_arr ));
			if($flag==1) 
			{
				if($rollUpdate) $flag=1; else $flag=0; 
			} 
			
		}
		
		
		if(count($data_array_dtls_update)>0)
		{
			$dtlsUpdate=execute_query(bulk_update_sql_statement( "pro_grey_batch_dtls", "id", $field_array_dtls_update, $data_array_dtls_update, $update_dtls_arr ));
			if($flag==1) 
			{
				if($dtlsUpdate) $flag=1; else $flag=0; 
			} 
			
		}
		

		if($data_array_roll!="")
		{
			$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			}
		}
		
		if($data_array_dtls!="")
		{
			$rID5=sql_insert("pro_grey_batch_dtls",$field_array_dtls,$data_array_dtls,0);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			}
		}
		//echo "10**";
		//echo $flag;die;
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_no)."**".substr($barcodeNos,0,-1);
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
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_no)."**".substr($barcodeNos,0,-1);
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
                    <th>Company Name</th>
                     <th>System No</th>
                     <th>Barcode No</th>
                    <th id="search_by_td_up" width="180">Insert Date</th>
                    <th>
                
                    	<input type="hidden" name="hidden_system_id" id="hidden_system_id">  
                    </th> 
                </thead>
                <tr class="general">
                	<td>
					<? 
                        echo create_drop_down( "cbo_company_id", 151, "select comp.id, comp.company_name from lib_company comp 
                        where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, 
                        "--Select Company--", 0, "" );
                    ?>
                    </td>
                   
                    <td align="center" >				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_system_no" id="txt_system_no" />	
                    </td>
                     <td align="center" >				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_barcode_no" id="txt_barcode_no" />	
                    </td>
                     <td align="center">
                    	<input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
					  	<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
					</td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_id').value+'_'+document.getElementById('txt_system_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_barcode_no').value, 'create_challan_search_list_view', 'search_div', 'roll_splitting_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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
	
	
	$system_id=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[0];
	$barcode_no=$data[4];

	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and TIME_FORMAT(insert_date, '%Y-%m-%d' ) between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and TO_CHAR(insert_date,'Y-M-d') between '".change_date_format(trim($start_date),'','',1)."' and '".change_date_format(trim($end_date),'','',1)."'";
		}
	}
	else
	{
		$date_cond="";
	}
	
	
	if(trim($system_id)!="") $search_field_cond=" and system_number_prefix_num=$system_id ";
	if(trim($barcode_no)!="") $search_field_cond.=" and barcode_no='$barcode_no'";
	if(trim($company_id)==0) { echo "Please insert Company First";die;}

	
	$sql = "select id, system_number,roll_no,split_from_id,insert_date,company_id,order_id,barcode_no,roll_wgt from pro_roll_split where  status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $date_cond order by id"; 
	//echo $sql;//die;
	$result = sql_select($sql);

	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$order_arr=return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="70">System No</th>
      
            <th width="80">Company Name</th>
            <th width="120">Order No</th>
            <th width="140">Barcode No</th>
            <th width="60">Roll No</th>
            <th>Insert  date</th>
        </thead>
	</table>
	<div style="width:740px; max-height:230px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
                if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $row[csf('system_number')]."_".$row[csf('id')]."_".$row[csf('barcode_no')]."_".$row[csf('split_from_id')]."_".$row[csf('roll_wgt')]; ?>');"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="70"><p>&nbsp;<? echo $row[csf('system_number')]; ?></p></td>
                    <td width="80"><p><? echo $company_arr[$row[csf('company_id')]]; ?>&nbsp;</p></td>
                    <td width="120"><p><? echo $order_arr[$row[csf('order_id')]]; ?>&nbsp;</p></td>
                    <td width="140"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
                    <td width="60"><p><? echo $row[csf('roll_no')]; ?>&nbsp;</p></td>
                    <td align="center"><? echo change_date_format($row[csf('insert_date')]); ?></td>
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





if($action=="roll_details_update")
{
	//$data=explode("_",$data);
	
	$sql=sql_select("select a.id,a.barcode_no,a.roll_no,a.qc_pass_qnty,b.id as dtls_id from  pro_roll_details a,  pro_grey_batch_dtls b where b.id=a.dtls_id  and a.roll_split_from=$data  and  a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0  order by a.id" );
	$i=1;
	foreach($sql as $row)
	{
	?>
    	<tr id="tr_<? echo $i;  ?>" align="center" valign="middle">
            <td width="40" id="txtSl_<? echo $i;  ?>"><? echo $i;  ?></td>
            <td width="100" >
            <input type="text" name="roll_no[]" id="rollno_<? echo $i;  ?>" style="width:80px" class="text_boxes_numeric" onKeyUp="check_roll_no(<? echo $i;  ?>)" value="<? echo $row[csf('roll_no')] ;  ?>"/>
            </td>
            <td width="60" >
            <input type="text" name="rollWgt[]" id="rollWgt_<? echo $i;  ?>" style="width:50px" class="text_boxes_numeric"   onKeyUp="check_qty(<? echo $i;  ?>)" value="<? echo $row[csf('qc_pass_qnty')] ;  ?>"/>
            </td>
            <td width="180" >
            <input type="text" name="barcodeNo[]" id="barcodeNo_<? echo $i;  ?>" style="width:150px" class="text_boxes" value="<? echo $row[csf('barcode_no')] ;  ?>"  placeholder="Display" readonly/>
            </td>
            <td id="button_1" align="center">
             <input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $i;  ?>)" />
             <input type="button" id="decrease_<? echo $i; ?>" name="decrease[]" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i;  ?>);" />
             <input type="hidden" name="updateRollId[]" id="updateRollId_<? echo $i;  ?>" value="<? echo $row[csf('id')] ;  ?>"/>
             <input type="hidden" name="updateDtlsId[]" id="updateDtlsId_<? echo $i;  ?>" value="<? echo $row[csf('dtls_id')] ;  ?>"/>
               
            </td>
        </tr>
	<?
	$i++;	
	}
	
	
}
if($action=="barcode_popup")
{
	echo load_html_head_contents("Barcode Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
	if($service_source>0) $disable=1; else $disable=0;  
?> 

	<script>
	
	function js_set_value(data)
		{
		
			$('#hidden_barcode_nos').val(data);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:760px;">
	<form name="searchwofrm"  id="searchwofrm" autocomplete="off">
		<fieldset style="width:760px; margin-left:2px">
		<legend>Enter search words</legend>           
            <table cellpadding="0" cellspacing="0" width="550" border="1" rules="all" class="rpt_table">
                <thead>
                	<th class="must_entry_caption">Company</th>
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
						<? 
							echo create_drop_down( "cbo_company_id", 151, "select comp.id, comp.company_name from lib_company comp 
							where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name", 1, 
							"--Select Company--", 0, "" );
                        ?>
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
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('cbo_company_id').value+'_'+document.getElementById('barcode_no').value, 'create_barcode_search_list_view', 'search_div', 'roll_splitting_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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
	
	if($company_id==0) { echo "Please Select Company First"; die;}
	
	$search_field_cond="";
	if(trim($data[0])!="")
	{
		if($search_by==1) $search_field_cond="and d.po_number like '$search_string'";
	}
	
	if($barcode_no!="")
	{
		$barcode_cond="and c.barcode_no='$barcode_no'";
	}
	
	if($db_type==0) 
	{
		$year_field=" YEAR(a.insert_date) as year";
		
	}
	else if($db_type==2) 
	{
		$year_field=" to_char(a.insert_date,'YYYY') as year";

	}
	
	$scanned_barcode_arr=array();
	$barcodeData=sql_select( "select barcode_no from pro_roll_split where  status_active=1 and is_deleted=0");
	foreach ($barcodeData as $row)
	{
		$scanned_barcode_arr[$row[csf('barcode_no')]]=$row[csf('barcode_no')];
	}
	
	$product_arr=return_library_array( "select id, product_name_details from product_details_master where item_category_id=13",'id','product_name_details');
	
	$sql="SELECT a.id,a.recv_number_prefix_num,a.recv_number,$year_field,a.company_id, a.dyeing_source,a.dyeing_company,a.receive_date, c.barcode_no, c.roll_no, c.qc_pass_qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM inv_receive_mas_batchroll a,  pro_roll_details c, wo_po_break_down d WHERE a.id=c.mst_id and c.po_breakdown_id=d.id and a.company_id=$company_id and a.entry_form=62 and c.entry_form=62 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 and c.barcode_no>0 $search_field_cond $barcode_cond"; 

	$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="80">Receive No</th>
            <th width="50">Year</th>
            <th width="70">Receive date</th>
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
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $row[csf('barcode_no')]; ?>)"> 
						<td width="40">
							<? echo $i; ?>
							 <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i; ?>" value="<?php echo $row[csf('barcode_no')]; ?>"/>
						</td>
                        <td width="80"><p><? echo $row[csf('recv_number_prefix_num')]; ?></p></td>
						<td width="50"><p><? echo $row[csf('year')]; ?></p></td>
                        <td width="70" align="center"><? echo change_date_format($row[csf('receive_date')]); ?></td>
						<td width="80"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
						<td width="100"><p><? echo $row[csf('po_number')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
						<td width="80"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
						<td width="60">&nbsp;&nbsp;<? echo $row[csf('roll_no')]; ?></td>
						<td align="right"><? echo number_format($row[csf('qc_pass_qnty')],2); ?></td>
					</tr>
				<?
					$i++;
				}
			}
        	?>
        </table>
    </div>
    <?
	
	
	?>

<?	
exit();
}


?>
