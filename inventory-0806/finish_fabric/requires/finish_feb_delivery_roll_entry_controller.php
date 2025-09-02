
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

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
		
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FDSR', date("Y",time()), 5, "select sys_number_prefix, sys_number_prefix_num from pro_grey_prod_delivery_mst where company_id=$cbo_company_id and entry_form=67 and $year_cond=".date('Y',time())." order by id desc ", "sys_number_prefix","sys_number_prefix_num"));
		
		$id=return_next_id( "id", "pro_grey_prod_delivery_mst", 1 ) ;
				 
		$field_array="id,sys_number_prefix,sys_number_prefix_num,sys_number,delevery_date,company_id,knitting_source,knitting_company,entry_form,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',".$txt_delivery_date.",".$cbo_company_id.",".$cbo_knitting_source.",".$knit_company_id.",67,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$field_array_dtls="id, mst_id, entry_form, grey_sys_id, sys_dtls_id,grey_sys_number, product_id,color_id,job_no,gsm,dia, order_id,bodypart_id, determination_id,batch_id,width_type,roll_id, barcode_num, current_delivery, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_grey_prod_delivery_dtls", 1 );
		
		$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty,reject_qnty, roll_no, roll_id, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 ); 
		
		$barcodeNos='';
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$productionId="productionId_".$j;
			$productionDtlsId="productionDtlsId_".$j;
			$productId="productId_".$j;
			$orderId="orderId_".$j;
			$deterId="deterId_".$j;
			$rollId="rollId_".$j;
			$barcodeNo="barcodeNo_".$j;
			$currentDelivery="currentDelivery_".$j;
			$rollNo="rollNo_".$j;
			$colorId="colorId_".$j;
			$jobNo="jobNo_".$j;
			$gsm="gsm_".$j;
			$dia="dia_".$j;
			$rejectQty="rejectQty_".$j;
			$bodyPartId="bodyPartId_".$j;
			$systemId="systemId_".$j;
			$batch_id="batchId_".$j;
			$widthtype="widthTypeId_".$j;

			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$dtls_id.",".$id.",67,".$$productionId.",'".$$productionDtlsId."','".$$systemId."','".$$productId."','".$$colorId."','".$$jobNo."',
			'".$$gsm."','".$$dia."','".$$orderId."','".$$bodyPartId."','".$$deterId."','".$$batch_id."','".$$widthtype."','".$$rollId."','".$$barcodeNo."','".$$currentDelivery."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",'".$$barcodeNo."',".$id.",".$dtls_id.",'".$$orderId."',67,'".$$currentDelivery."','".$$rejectQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_roll = $id_roll+1;
			
			$barcodeNos.=$$barcodeNo."__".$dtls_id."__".number_format($$currentDelivery,2).",";
			$dtls_id = $dtls_id+1;
		}
		
		//echo "10**insert into pro_grey_prod_delivery_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
		$rID=sql_insert("pro_grey_prod_delivery_mst",$field_array,$data_array,0);
		$rID2=sql_insert("pro_grey_prod_delivery_dtls",$field_array_dtls,$data_array_dtls,1);
		$rID3=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
		//echo "10**".$rID."&&".$rID2."&&".$rID3;die;

		if($db_type==0)
		{
			if($rID && $rID2 && $rID3)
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
			if($rID && $rID2 && $rID3)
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
		
		$field_array="delevery_date*company_id*knitting_source*knitting_company*updated_by*update_date";
		$data_array=$txt_delivery_date."*".$cbo_company_id."*".$cbo_knitting_source."*".$knit_company_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		$field_array_dtls="id, mst_id, entry_form, grey_sys_id, sys_dtls_id,grey_sys_number, product_id,color_id,job_no,gsm,dia, order_id,bodypart_id, determination_id,batch_id,width_type, roll_id, barcode_num, current_delivery, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_grey_prod_delivery_dtls", 1 );
		$field_array_update="current_delivery*updated_by*update_date";
		$field_array_roll="id, barcode_no, mst_id, dtls_id, po_breakdown_id, entry_form, qnty,reject_qnty, roll_no, roll_id, inserted_by, insert_date";
		$id_roll = return_next_id( "id", "pro_roll_details", 1 ); 
		
		$barcodeNos='';
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$productionId="productionId_".$j;
			$productionDtlsId="productionDtlsId_".$j;
			$productId="productId_".$j;
			$orderId="orderId_".$j;
			$deterId="deterId_".$j;
			$rollId="rollId_".$j;
			$barcodeNo="barcodeNo_".$j;
			$currentDelivery="currentDelivery_".$j;
			$rollNo="rollNo_".$j;
			$colorId="colorId_".$j;
			$jobNo="jobNo_".$j;
			$gsm="gsm_".$j;
			$dia="dia_".$j;
			$rejectQty="rejectQty_".$j;
			$bodyPartId="bodyPartId_".$j;
			$dtlsId="dtlsId_".$j;
			$systemId="systemId_".$j;
			$batch_id="batchId_".$j;
			$widthtype="widthTypeId_".$j;
			if($$dtlsId>0)
			{
				$dtlsId_arr[]=$$dtlsId;
				$data_array_update[$$dtlsId]=explode("*",("'".$$currentDelivery."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				$barcode_dtls_arr[$$barcodeNo]['dtls_id']=$$dtlsId;
				$barcode_dtls_arr[$$barcodeNo]['qty']=$$currentDelivery;
				$barcodeNos.=$$barcodeNo."__".$$dtlsId."__".number_format($$currentDelivery,2).",";
				$dtls_id_for_roll=$$dtlsId;
			}
			else
			{
				if($data_array_dtls!="") $data_array_dtls.=",";
				//$data_array_dtls.="(".$dtls_id.",".$update_id.",67,".$$productionId.",'".$$productionDtlsId."','".$$productId."','".$$orderId."','".$$deterId."','".$$rollId."','".$$barcodeNo."','".$$currentDelivery."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$data_array_dtls.="(".$dtls_id.",".$update_id.",67,".$$productionId.",'".$$productionDtlsId."','".$$systemId."','".$$productId."','".$$colorId."','".$$jobNo."','".$$gsm."','".$$dia."','".$$orderId."','".$$bodyPartId."','".$$deterId."','".$$batch_id."','".$$widthtype."','".$$rollId."','".$$barcodeNo."','".$$currentDelivery."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$barcodeNos.=$$barcodeNo."__".$dtls_id."__".number_format($$currentDelivery,2).",";
				$dtls_id_for_roll=$dtls_id;
				$dtls_id = $dtls_id+1;
			}
			if($data_array_roll!="") $data_array_roll.= ",";
			$data_array_roll.="(".$id_roll.",'".$$barcodeNo."',".$update_id.",".$dtls_id_for_roll.",'".$$orderId."',67,'".$$currentDelivery."','".$$rejectQty."','".$$rollNo."','".$$rollId."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_roll = $id_roll+1;
		}
		$rID=sql_update("pro_grey_prod_delivery_mst",$field_array,$data_array,"id",$update_id,0);
		$rID2=true; $rID3=true; $statusChange=true;
		if(count($data_array_update)>0)
		{
			$rID2=execute_query(bulk_update_sql_statement( "pro_grey_prod_delivery_dtls", "id", $field_array_update, $data_array_update, $dtlsId_arr ));
			//echo bulk_update_sql_statement( "pro_grey_prod_delivery_dtls", "id", $field_array_update, $data_array_update, $dtlsId_arr );
		}
		
		if($data_array_dtls!="")
		{
			$rID3=sql_insert("pro_grey_prod_delivery_dtls",$field_array_dtls,$data_array_dtls,1);
		}

		$txt_deleted_id=str_replace("'","",$txt_deleted_id);
		if($txt_deleted_id!="")
		{
			$field_array_status="updated_by*update_date*status_active*is_deleted";
			$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
			$statusChange=sql_multirow_update("pro_grey_prod_delivery_dtls",$field_array_status,$data_array_status,"id",$txt_deleted_id,0);
		}
		
		$delete_roll=execute_query( "delete from pro_roll_details where mst_id=$update_id and entry_form=67",0);
		$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
		//echo "10**".$rID."&&".$rID2."&&".$rID3."&&".$rID4."&&".$delete_roll."&&".$statusChange;die;
		
		if($db_type==0)
		{
			if($rID && $rID2 && $rID3 && $rID4 && $delete_roll && $statusChange)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_challan_no)."**".substr($barcodeNos,0,-1);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**".str_replace("'", '', $update_id)."**";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2 && $rID3 && $rID4 && $delete_roll && $statusChange)
			{
				oci_commit($con);  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_challan_no)."**".substr($barcodeNos,0,-1);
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

if($action=="challan_popup")
{
	echo load_html_head_contents("Challan Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 
	<script>
		function js_set_value(data,barcode_nos)
		{
			$('#hidden_data').val(data);
			$('#hidden_barcode_nos').val(barcode_nos);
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
                    <th>Company</th>
                    <th>Delivery Date Range</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Please Enter Challan No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    	<input type="hidden" name="hidden_data" id="hidden_data">  
                        <input type="hidden" name="hidden_barcode_nos" id="hidden_barcode_nos">  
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
                       		$search_by_arr=array(1=>"Challan No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 100, $search_by_arr,"", 0, "--Select--", 1,$dd,0 );
						?>
                    </td>     
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_company_id').value, 'create_challan_search_list_view', 'search_div', 'finish_feb_delivery_roll_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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

	if($company_id==0) { echo "Please Select Company First."; die; }
	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and delevery_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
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
		$year_field="YEAR(insert_date) as year,";
		$barcode_arr=return_library_array( "select mst_id, group_concat(barcode_num order by id desc) as barcode_num from  pro_grey_prod_delivery_dtls where entry_form=67 and status_active=1 and is_deleted=0 group by mst_id",'mst_id','barcode_num');
	}
	else if($db_type==2) 
	{
		$year_field="to_char(insert_date,'YYYY') as year,";
		$barcode_arr=return_library_array( "select mst_id, LISTAGG(barcode_num, ',') WITHIN GROUP (ORDER BY id desc) as barcode_num from  pro_grey_prod_delivery_dtls where entry_form=67 and status_active=1 and is_deleted=0 group by mst_id",'mst_id','barcode_num');
	}
	
	else $year_field="";//defined Later
	
	$sql = "select id, $year_field sys_number_prefix_num, sys_number, company_id, knitting_source, knitting_company, delevery_date from pro_grey_prod_delivery_mst where entry_form=67 and status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $date_cond order by id"; 
	//echo $sql;//die;
	$result = sql_select($sql);

	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$supllier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="140">Company</th>
            <th width="80">Challan No</th>
            <th width="70">Year</th>
            <th width="120">Knitting Source</th>
            <th width="140">Knitting Company</th>
            <th>Delivery date</th>
        </thead>
	</table>
	<div style="width:740px; max-height:230px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
                if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";	
				 
				$knit_comp="&nbsp;";
                if($row[csf('knitting_source')]==1)
					$knit_comp=$company_arr[$row[csf('knitting_company')]]; 
				else
					$knit_comp=$supllier_arr[$row[csf('knitting_company')]];
				
				$data=$row[csf('id')]."**".$row[csf('sys_number')]."**".change_date_format($row[csf('delevery_date')]);
				$barcode_nos=$barcode_arr[$row[csf('id')]];
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value('<? echo $data; ?>','<? echo $barcode_nos; ?>');"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="140"><p><? echo $company_arr[$row[csf('company_id')]]; ?></p></td>
                    <td width="80"><p>&nbsp;<? echo $row[csf('sys_number_prefix_num')]; ?></p></td>
                    <td width="70" align="center"><p><? echo $row[csf('year')]; ?></p></td>
                    <td width="120"><p><? echo $knitting_source[$row[csf('knitting_source')]]; ?>&nbsp;</p></td>
                    <td width="140"><p><? echo $knit_comp; ?>&nbsp;</p></td>
                    <td align="center"><? echo change_date_format($row[csf('delevery_date')]); ?></td>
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

if($action=="barcode_popup")
{
	echo load_html_head_contents("Barcode Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	if($company_id>0) $disable=1; else $disable=0;  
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
                    <th>Company</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Please Enter Order No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="hidden_barcode_nos" id="hidden_barcode_nos">  
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    	 <? echo create_drop_down( "cbo_company_id", 150,"select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name",'id,company_name', 1, '-- Select Company --',$company_id,"",$disable); ?>        
                    </td>
                    <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Order No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 100, $search_by_arr,"", 0, "--Select--", 1,$dd,0 );
						?>
                    </td>     
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('cbo_company_id').value, 'create_barcode_search_list_view', 'search_div', 'finish_feb_delivery_roll_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);reset_hide_field();')" style="width:100px;" />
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

	if($company_id==0) { echo "Please Select Company First."; die; }

	$search_field_cond="";
	if(trim($data[0])!="")
	{
		if($search_by==1) $search_field_cond="and d.po_number like '$search_string'";
	}
	
	$scanned_barcode_arr=array();
	$barcodeData=sql_select( "select barcode_no from pro_roll_details where entry_form=67 and status_active=1 and is_deleted=0");
	foreach ($barcodeData as $row)
	{
		$scanned_barcode_arr[$row[csf('barcode_no')]]=$row[csf('barcode_no')];
	}
	$sql="SELECT a.recv_number, c.barcode_no, c.roll_no, c.qnty, d.po_number, d.pub_shipment_date, d.job_no_mst FROM inv_receive_master a,pro_roll_details c, wo_po_break_down d WHERE a.id=c.mst_id  and c.po_breakdown_id=d.id and a.company_id=$company_id and a.entry_form=66 and c.entry_form=66 and c.status_active=1 and c.is_deleted=0 and c.roll_no>0 $search_field_cond"; 
	//echo $sql;//die;
	$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="120">System Id</th>
            <th width="110">Job No</th>
            <th width="110">Order No</th>
            <th width="80">Shipment Date</th>
            <th width="100">Barcode No</th>
            <th width="60">Roll No</th>
            <th>Roll Qty.</th>
        </thead>
	</table>
	<div style="width:740px; max-height:210px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="720" class="rpt_table" id="tbl_list_search">  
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
						<td width="120"><p><? echo $row[csf('recv_number')]; ?></p></td>
						<td width="110"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
						<td width="110"><p><? echo $row[csf('po_number')]; ?></p></td>
						<td width="80" align="center"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
						<td width="100"><p><? echo $row[csf('barcode_no')]; ?>&nbsp;</p></td>
						<td width="60"><? echo $row[csf('roll_no')]; ?></td>
						<td align="right"><? echo number_format($row[csf('qnty')],2); ?></td>
					</tr>
				<?
					$i++;
				}
			}
        	?>
        </table>
    </div>
    <table width="720">
        <tr>
            <td align="center" >
                <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
            </td>
        </tr>
    </table>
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
	$batch_arr=return_library_array( "select id,batch_no from  pro_batch_create_mst",'id','batch_no');
	$buyer_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$yarn_count_details=return_library_array( "select id,yarn_count from lib_yarn_count", "id", "yarn_count");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$job_array=array();
	$job_sql="select a.job_no_prefix_num, a.job_no, b.id, b.po_number,a.buyer_name from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
	$job_sql_result=sql_select($job_sql);
	foreach($job_sql_result as $row)
	{
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		$job_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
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
    <div style="width:1010px;">
    	<table width="1010" cellspacing="0" align="center" border="0">
			<tr>
				<td align="center" style="font-size:x-large"><strong><? echo $company_array[$company]['name']; ?></strong></td>
			</tr>
			
			<tr>
				<td align="center" style="font-size:16px"><strong><u>Finish Fabric Roll Delivery To Store</u></strong></td>
			</tr>
            <tr>
				<td align="center" style="font-size:18px"><strong><u>Challan No <? echo $txt_challan_no; ?></u></strong></td>
			</tr>
        </table> 
        <br>
        <?
			$sql_data= sql_select("select id, knitting_source, knitting_company, delevery_date from pro_grey_prod_delivery_mst where entry_form=67 and status_active=1 and is_deleted=0 and company_id=$company  and id=$update_id order by id");
		
		?>
        
        
		<table width="1210" cellspacing="0" align="center" border="0">
			<tr>
				<td style="font-size:16px; font-weight:bold;" width="150">Company</td>
                <td width="200">:&nbsp;<? echo $company_array[$company]['name']; ?></td>
                <td style="font-size:16px; font-weight:bold;" width="150">Delivery Date</td>
                <td width="200"  align=""><? echo change_date_format($sql_data[0][csf('delevery_date')]); ?></td>
                <td style="font-size:16px; font-weight:bold;" width="150">Prod. Source</td>
                <td width="200">:&nbsp;<? echo $knitting_source[$sql_data[0][csf('knitting_source')]]; ?></td>
			</tr>
            <tr>
				
                <td style="font-size:16px; font-weight:bold;" width="150">Dye/Finishing Company</td>
                <td width="200">:&nbsp;
                 <?
				 if($sql_data[0][csf('knitting_source')]==1) echo  $company_array[$sql_data[0][csf('knitting_company')]]['name'];
				 else  echo $supplier_arr[$sql_data[0][csf('knitting_company')]];
				 ?>
				</td>
                <td width="" id="barcode_img_id"  colspan="2"></td>
			</tr>
            <tr>
				
              
		    </tr>
		</table>
        <br>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1250" class="rpt_table" >
            <thead>
                <tr>
                    <th width="30">SL</th>
                    <th width="100">Barcode No</th>
                    <th width="60">Batch No</th>
                    <th width="90">Order No</th>
                    <th width="70">Buyer <br> Job</th>
                    <!--<th width="70">Knitting Source</th>-->
                    <th width="70">Prod. Source</th>
                    <th width="100">Dye/Finishing Company</th>
                    <th width="50">Product Id</th>
                    <th width="80">Body Part</th>
                    <th width="150">Fabric Type</th>
                    <th width="70"> Color</th>
                   
                    <th width="50">GSM</th>
                    <th width="40">Dia</th>
                    <th width="60">Dia/Width Type</th>
                    
                    <th width="40">Roll No</th>
                    <th width="40">Reject Qty</th>   	
                    <th>QC Pass Qty</th>
                </tr>
            </thead>
            <?
			
	$data_array=sql_select("SELECT a.id, a.company_id, a.recv_number, a.receive_basis, a.receive_date, a.booking_no, a.knitting_source, a.knitting_company, b.id as dtls_id, b.prod_id,b.color_id ,b.batch_id, b.fabric_description_id,b.body_part_id,b.dia_width_type, b.gsm, b.width, c.barcode_no, c.id as roll_id, c.roll_no, c.po_breakdown_id, c.qnty,c.reject_qnty FROM inv_receive_master a, pro_finish_fabric_rcv_dtls b, pro_roll_details c WHERE a.id=b.mst_id and b.id=c.dtls_id and a.entry_form=66 and c.entry_form=66 and c.status_active=1 and c.is_deleted=0");
	$roll_details_array=array(); $barcode_array=array(); 
	foreach($data_array as $row)
	{
		
		$roll_details_array[$row[csf("barcode_no")]]['knitting_source_id']=$row[csf("knitting_source")];
		$roll_details_array[$row[csf("barcode_no")]]['knitting_source']=$knitting_source[$row[csf("knitting_source")]];
		$roll_details_array[$row[csf("barcode_no")]]['knitting_company_id']=$row[csf("knitting_company")];
		
		if($row[csf("knitting_source")]==1)
		{
			$roll_details_array[$row[csf("barcode_no")]]['knitting_company']=$company_array[$row[csf("knitting_company")]]['name'];
		}
		else if($row[csf("knitting_source")]==3)
		{
			$roll_details_array[$row[csf("barcode_no")]]['knitting_company']=$supplier_arr[$row[csf("knitting_company")]];
		}
	
	}
			
			 $i=1; $tot_qty=0; $receive_basis=array(0=>"Independent",1=>"Fabric Booking",2=>"Knitting Plan");
			 $sql_update=sql_select("select  b.id,b.grey_sys_number,b.job_no,b.order_id,b.job_no,b.bodypart_id,b.batch_id,b.dia,b.width_type,
			 b.determination_id,b.gsm,b.product_id,b.color_id,c.roll_no,c.barcode_no,b.current_delivery,c.reject_qnty
			 from pro_grey_prod_delivery_dtls b,pro_roll_details c
			 where  b.id=c.dtls_id and b.mst_id=$update_id and  c.entry_form=67 and  b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 order by c.roll_no");
			 
				foreach($sql_update as $row)
				{
				
				?>
                	<tr>
                        <td width="30"><? echo $i; ?></td>
                        <td width="100" style="word-break:break-all;"><? echo $row[csf('barcode_no')]; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $batch_arr[$row[csf('batch_id')]]; ?></td>
                        <td width="90" style="word-break:break-all;" align="center"><? echo $job_array[$row[csf('order_id')]]['po']; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $buyer_array[$job_array[$row[csf('order_id')]]['buyer']]."<br>".$job_array[$row[csf('order_id')]]['job']; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $roll_details_array[$row[csf("barcode_no")]]['knitting_source']; ?></td>
                 
                        <td width="100" style="word-break:break-all;"><? echo $roll_details_array[$row[csf("barcode_no")]]['knitting_company']; ?></td>
                       <!-- <td width="70" style="word-break:break-all;"><?echo $knitting_source[$row[csf("knitting_source")]]; ?></td>-->
                        <td width="70" align="center"><? echo $row[csf("product_id")]; ?></td>
                        <td width="50" style="word-break:break-all;" align="center"><? echo $body_part[$row[csf("bodypart_id")]]; ?></td>
                        <td width="70" style="word-break:break-all;" align="center"><? echo $composition_arr[$row[csf('determination_id')]]; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $color_arr[$row[csf("color_id")]]; ?></td>
                        <td width="50" align="center" ><? echo  $row[csf('gsm')];  ?></td>
                        <td width="40" align="center"><? echo $row[csf('dia')]; ?></td>
                        
                        <td width="50" style="word-break:break-all;" align="center"><? echo $fabric_typee[$row[csf('width_type')]]; ?></td>
                        <td width="40" align="center"><? echo $row[csf("roll_no")]; ?></td>
                        <td width="40" style="word-break:break-all;" align="right"><? echo $row[csf('reject_qnty')]; ?></td>
                        <td align="right"><? echo number_format($row[csf('current_delivery')],2); ?></td>
                    </tr>
                <?
					$tot_qty+=$row[csf('current_delivery')];
					$i++;
				}
			?>
            <tr> 
                <td align="right" colspan="16"><strong>Total</strong></td>
                <td align="right"><? echo number_format($tot_qty,2,'.',''); ?></td>
			</tr>
          
		</table>
	</div>
    <? echo signature_table(44, $company, "1210px"); ?>
   	<script type="text/javascript" src="../../../js/jquery.js"></script>
	<script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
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
			  barHeight: 40,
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



if($action=="fabric_details_print")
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
	$batch_arr=return_library_array( "select id,batch_no from  pro_batch_create_mst",'id','batch_no');
	$buyer_array=return_library_array( "select id, short_name from lib_buyer", "id", "short_name");
	$yarn_count_details=return_library_array( "select id,yarn_count from lib_yarn_count", "id", "yarn_count");
	$supplier_arr = return_library_array("select id, supplier_name from lib_supplier","id","supplier_name");
	$job_array=array();
	$job_sql="select a.job_no_prefix_num, a.job_no, b.id, b.po_number,a.buyer_name from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0";
	$job_sql_result=sql_select($job_sql);
	foreach($job_sql_result as $row)
	{
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		$job_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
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
    <div style="width:1010px;">
    	<table width="1010" cellspacing="0" align="center" border="0">
			<tr>
				<td align="center" style="font-size:x-large"><strong><? echo $company_array[$company]['name']; ?></strong></td>
			</tr>
            <tr>
				<td align="center" style="font-size:18px"><strong><u>Challan No <? echo $txt_challan_no; ?></u></strong></td>
			</tr>
        </table> 
       
        <br>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1250" class="rpt_table" >
            <thead>
                <tr>
                    <th width="30">SL</th>
                    <th width="100">Barcode No</th>
                    <th width="60">Batch No</th>
                    <th width="90">Order No</th>
                    <th width="70">Buyer <br> Job</th>
                    <th width="70">Prod. Source</th>
                    <th width="100">Dye/Finishing Company</th>
                    <th width="50">Product Id</th>
                    <th width="80">Body Part</th>
                    <th width="150">Fabric Type</th>
                    <th width="70"> Color</th>
                    <th width="50">GSM</th>
                    <th width="40">Dia</th>
                    <th width="60">Dia/Width Type</th>
                    <th width="40">Roll No</th>
                    <th width="40">Reject Qty</th>   	
                    <th>QC Pass Qty</th>
                </tr>
            </thead>
            <?
			
	$data_array=sql_select("SELECT a.id, a.company_id, a.recv_number, a.receive_basis, a.receive_date, a.booking_no, a.knitting_source, a.knitting_company, b.id as dtls_id, b.prod_id,b.color_id ,b.batch_id, b.fabric_description_id,b.body_part_id,b.dia_width_type, b.gsm, b.width, c.barcode_no, c.id as roll_id, c.roll_no, c.po_breakdown_id, c.qnty,c.reject_qnty FROM inv_receive_master a, pro_finish_fabric_rcv_dtls b, pro_roll_details c WHERE a.id=b.mst_id and b.id=c.dtls_id and a.entry_form=66 and c.entry_form=66 and c.status_active=1 and c.is_deleted=0");
	$roll_details_array=array(); $barcode_array=array(); 
	foreach($data_array as $row)
	{
		
		$roll_details_array[$row[csf("barcode_no")]]['knitting_source_id']=$row[csf("knitting_source")];
		$roll_details_array[$row[csf("barcode_no")]]['knitting_source']=$knitting_source[$row[csf("knitting_source")]];
		$roll_details_array[$row[csf("barcode_no")]]['knitting_company_id']=$row[csf("knitting_company")];
		
		if($row[csf("knitting_source")]==1)
		{
			$roll_details_array[$row[csf("barcode_no")]]['knitting_company']=$company_array[$row[csf("knitting_company")]]['name'];
		}
		else if($row[csf("knitting_source")]==3)
		{
			$roll_details_array[$row[csf("barcode_no")]]['knitting_company']=$supplier_arr[$row[csf("knitting_company")]];
		}
	
	}
			 $i=1; $tot_qty=0; $receive_basis=array(0=>"Independent",1=>"Fabric Booking",2=>"Knitting Plan");
			 $sql_update=sql_select("select  b.id,b.grey_sys_number,b.job_no,b.order_id,b.job_no,b.bodypart_id,b.batch_id,b.dia,b.width_type,
			 b.determination_id,b.gsm,b.product_id,b.color_id,c.roll_no,c.barcode_no,b.current_delivery,c.reject_qnty
			 from pro_grey_prod_delivery_dtls b,pro_roll_details c
			 where  b.id=c.dtls_id and b.mst_id=$update_id and  c.entry_form=67 and  b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 order by c.roll_no");
			 
				foreach($sql_update as $row)
				{
				
				?>
                	<tr>
                        <td width="30"><? echo $i; ?></td>
                        <td width="100" style="word-break:break-all;"><? echo $row[csf('barcode_no')]; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $batch_arr[$row[csf('batch_id')]]; ?></td>
                        <td width="90" style="word-break:break-all;" align="center"><? echo $job_array[$row[csf('order_id')]]['po']; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $buyer_array[$job_array[$row[csf('order_id')]]['buyer']]."<br>".$job_array[$row[csf('order_id')]]['job']; ?></td>
                        <td width="70" style="word-break:break-all;"><? echo $roll_details_array[$row[csf("barcode_no")]]['knitting_source']; ?></td>
                 
                        <td width="100" style="word-break:break-all;"><? echo $roll_details_array[$row[csf("barcode_no")]]['knitting_company']; ?></td>
                        <td width="70" align="center"><? echo $row[csf("product_id")]; ?></td>
                        <td width="50" style="word-break:break-all;" align="center"><? echo $body_part[$row[csf("bodypart_id")]]; ?></td>
                        <td width="70" style="word-break:break-all;" align="center"><? echo $composition_arr[$row[csf('determination_id')]]; ?></td>
                        <td width="60" style="word-break:break-all;" align="center"><? echo $color_arr[$row[csf("color_id")]]; ?></td>
                        <td width="50" align="center" ><? echo  $row[csf('gsm')];  ?></td>
                        <td width="40" align="center"><? echo $row[csf('dia')]; ?></td>
                        
                        <td width="50" style="word-break:break-all;" align="center"><? echo $fabric_typee[$row[csf('width_type')]]; ?></td>
                        <td width="40" align="center"><? echo $row[csf("roll_no")]; ?></td>
                        <td width="40" style="word-break:break-all;" align="right"><? echo $row[csf('reject_qnty')]; ?></td>
                        <td align="right"><? echo number_format($row[csf('current_delivery')],2); ?></td>
                    </tr>
                <?
					$tot_qty+=$row[csf('current_delivery')];
					$i++;
				}
			?>
            <tr> 
                <td align="right" colspan="16"><strong>Total</strong></td>
                <td align="right"><? echo number_format($tot_qty,2,'.',''); ?></td>
			</tr>
          
		</table>
	</div>
    <? echo signature_table(70, $company, "1210px"); ?>
  
<?
exit();
}


if($action=="issue_challan_print")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	$company=$data[0];
	$txt_issue_no=$data[1];
	$update_id=$data[2];
	$company_array=array();
	$company_data=sql_select("select id, company_name, company_short_name from lib_company where id=$company");
	foreach($company_data as $row)
	{
		$company_array[$row[csf('id')]]['shortname']=$row[csf('company_short_name')];
		$company_array[$row[csf('id')]]['name']=$row[csf('company_name')];
	}


	$supplier_arr = return_library_array("select id,short_name from lib_supplier","id","short_name");
	$dataArray=sql_select("select count(b.id) as total_roll,sum(b.qnty) as total_qty,a.knitting_source, a.knitting_company, a.delevery_date from pro_grey_prod_delivery_mst  a, pro_roll_details b where a.entry_form=67 and a.id=$update_id and  a.id=b.mst_id and b.entry_form=67 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.knitting_source, a.knitting_company, a.delevery_date");
	
?>
    <div align="center">
        <table width="350" cellspacing="0">
             <tr>
                <td colspan="2" align="left" id="barcode_img_id"></td>
            </tr>
            <tr>  
                <td width="130"><strong>Issue No :</strong></td><td width="200"><? echo $txt_issue_no; ?></td>
            </tr>
            
           <tr>
            	<td><strong>Issue Date:</strong></td><td width="200"><? echo change_date_format($dataArray[0][csf('delevery_date')]); ?></td>
            </tr>
            <tr>
            	<td><strong>No of roll:</strong></td><td width="200"><? echo $dataArray[0][csf('total_roll')]; ?></td>
            </tr>
            <tr>
            	<td><strong>Total Quantity:</strong></td><td width="200"><? echo $dataArray[0][csf('total_qty')]; ?></td>
            </tr>
            <tr>
            	<td><strong>Dyeing Source:</strong></td><td width="200"><? echo $knitting_source[$dataArray[0][csf('knitting_source')]]; ?></td>
            </tr>
            <tr>
                 <td width="130"><strong>Dyeing Company:</strong> </td>
                 <td width="200">
                    <?
                  		if ($dataArray[0][csf('knitting_source')]==1) echo $company_array[$dataArray[0][csf('knitting_company')]]['name']; else if ($dataArray[0][csf('knitting_source')]==3) echo $supplier_arr[$dataArray[0][csf('knitting_company')]]; 
					?>
           		</td>
           </tr>
          
        </table>
	</div>

   	<script type="text/javascript" src="../../../js/jquery.js"></script>
	<script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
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
		generateBarcode('<? echo $txt_issue_no; ?>');
	</script>
<?
exit();
}



?>
