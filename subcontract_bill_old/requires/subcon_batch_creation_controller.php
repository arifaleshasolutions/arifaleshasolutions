<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');

if($db_type==0) $select_field="group"; 
else if($db_type==2) $select_field="wm";

if($action=="load_drop_down_item_desc")
{
	$data=explode("**",$data);
	$po_id=$data[0];
	$row_no=$data[1];
	$item_id=$data[2];
	$process_id=$data[3];
	
	if ($process_id==2 || $process_id==3 || $process_id==4 || $process_id==6 || $process_id==7)
	{
		$sql="select id,const_comp from lib_subcon_charge where id in ($item_id) and status_active=1 and rate_type_id='$process_id'"; 
		echo create_drop_down( "cboItemDesc_".$row_no, 180, $sql,'id,const_comp', 1, "-- Select Item Desc --",'0','','',$item_id);
		echo "<input type='hidden' name='txtItemDesc_".$row_no."' id='txtItemDesc_".$row_no."' class='text_boxes' style='width:60px' />";
	}
	else
	{
		echo create_drop_down( "cboItemDesc_".$row_no, 180, $garments_item,'', 1, "-- Select Item Desc --",'0','','',$item_id);
		echo "<input type='hidden' name='txtItemDesc_".$row_no."' id='txtItemDesc_".$row_no."' class='text_boxes' style='width:60px' />";
	}
	exit();
}

if($action=="po_popup")
{
  	echo load_html_head_contents("Order Info","../../", 1, 1, '','1','');
	extract($_REQUEST);
	
?>
	<script>
		var job_no='';
		var hide_job_no='<? echo $hide_job_no; ?>';
		var no_of_row=<? echo $no_of_row; ?>;
		
		function js_set_value( po_id,po_no,job_no,item_id,process_id)
		{
			//alert (po_no)
/*			if(no_of_row>1 && hide_job_no!="")
			{
				if(job_no!=hide_job_no)
				{
					alert("Job Mix Not Allowed");
					return;
				}
			}
*/			document.getElementById('po_id').value=po_id;
			document.getElementById('po_no').value=po_no;
			document.getElementById('job_no').value=job_no;
			document.getElementById('item_id').value=item_id;
			document.getElementById('process_id').value=process_id;
			parent.emailwindow.hide();
		}
    </script>
</head>
<body>
	<fieldset style="width:620px;margin-left:10px">
        <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="620" class="rpt_table">
                <thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th>Search</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="po_id" id="po_id" value="">
                        <input type="hidden" name="po_no" id="po_no" value="">
                        <input type="hidden" name="job_no" id="job_no" value="">
                        <input type="hidden" name="item_id" id="item_id" value="">
                        <input type="hidden" name="process_id" id="process_id" value="">
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                        <?
							echo create_drop_down( "cbo_buyer_name", 170, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$cbo_company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (2,3)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0 ); 
                        ?>       
                    </td>
                    <td align="center">	
                        <?
                            $search_by_arr=array(1=>"PO No",2=>"Job No");
                            echo create_drop_down("cbo_search_by", 170, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>                 
                    <td align="center">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $cbo_company_id; ?>+'_'+document.getElementById('cbo_buyer_name').value, 'create_po_search_list_view', 'search_div', 'subcon_batch_creation_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
            </table>
            <div id="search_div" style="margin-top:10px"></div>   
        </form>
    </fieldset>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_po_search_list_view")
{
	$data=explode('_',$data);
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$company_id =$data[2];
	$buyer_id =$data[3];
	
	if($search_by==1)
		$search_cond='b.order_no';
	else
		$search_cond='a.job_no_prefix_num';
	
	if($buyer_id==0) { echo "Please Select Buyer First."; die; }
	
	if($db_type==0) $group_by_cond=" group by b.id"; 
	else if($db_type==2) $group_by_cond=" group by b.id, b.main_process_id, b.cust_style_ref, b.order_uom, b.order_no, b.order_quantity, b.delivery_date";
	
	if($db_type==0) $year_cond=" YEAR(a.insert_date) as year"; 
	else if($db_type==2) $year_cond=" TO_CHAR(max(a.insert_date),'YYYY') as year";	
	
	$sql="select LOG_CONCAT(distinct(a.subcon_job)) as job_no, LOG_CONCAT(distinct(a.job_no_prefix_num)) as job_no_prefix_num, $year_cond, b.id as po_id, b.main_process_id, b.cust_style_ref as style_ref_no, b.order_uom, b.order_no as po_number, b.order_quantity as po_qnty_in_pcs, b.delivery_date as pub_shipment_date, $select_field"."_concat(distinct(c.item_id)) as item_id from subcon_ord_mst a, subcon_ord_dtls b, subcon_ord_breakdown c where a.subcon_job=b.job_no_mst and b.id=c.order_id and a.company_id=$company_id and a.party_id=$buyer_id and $search_cond like '$search_string' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $group_by_cond order by b.id DESC";// die;
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="40">Job </th>
                <th width="60">Year</th>
                <th width="100">Style No</th>
                <th width="90">PO No</th>
                <th width="90">Process</th>
                <th width="80">PO Quantity</th>
                <th width="40">UOM</th>
                <th>Delivery Date</th>
            </thead>
        </table>
        <div style="width:618px; overflow-y:scroll; max-height:240px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1;
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $selectResult[csf('po_id')]; ?>,'<? echo $selectResult[csf('po_number')]; ?>','<? echo $selectResult[csf('job_no')]; ?>','<? echo $selectResult[csf('item_id')]; ?>','<? echo $selectResult[csf('main_process_id')]; ?>')"> 
                        <td width="30" align="center"><? echo $i; ?></td>	
                        <td width="40" align="center"><p><? echo $selectResult[csf('job_no_prefix_num')]; ?></p></td>
                        <td width="60" align="center"><? echo $selectResult[csf('year')]; ?></td>
                        <td width="100"><p><? echo $selectResult[csf('style_ref_no')]; ?></p></td>
                        <td width="90"><p><? echo $selectResult[csf('po_number')]; ?></p></td>
                        <td width="90"><p><? echo $production_process[$selectResult[csf('main_process_id')]]; ?></p></td>
                        <td width="80" align="right"><? echo number_format( $selectResult[csf('po_qnty_in_pcs')],2); ?>&nbsp;</td> 
                        <td width="40" align="center"><p><? echo $unit_of_measurement[$selectResult[csf('order_uom')]]; ?></p></td>
                        <td align="center"><? echo change_date_format($selectResult[csf('pub_shipment_date')]); ?></td>	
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

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
/*	$po_batch_no_arr=array();
	$po_batch_data=sql_select("select max(a.po_batch_no) as po_batch_no, a.po_id, b.color_id from  pro_batch_create_dtls a, pro_batch_create_mst b where a.mst_id=b.id group by b.color_id, a.po_id");
	foreach($po_batch_data as $row)
	{
		$po_batch_no_arr[$row[csf('color_id')]][$row[csf('po_id')]]=$row[csf('po_batch_no')];
	}
*/	
	if($operation==0)  // Insert Here
	{ 
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		$batch_update_id=''; $batch_no_creation=str_replace("'","",$batch_no_creation);
		
		$color_id=return_id( $txt_batch_color, $color_arr, "lib_color", "id,color_name");
		
		if(str_replace("'","",$update_id)=="")
		{
			$id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
			
			$batch_update_id=$id;
			$serial_no=date("y",strtotime($pc_date_time))."-".$id;
			
		 	if($batch_no_creation==1)
			{
				//$txt_batch_number="'".$serial_no."'";
				$txt_batch_number="'".$id."'";
			}
			else
			{
				if(is_duplicate_field( "batch_no", "pro_batch_create_mst", "batch_no=$txt_batch_number and extention_no=$txt_ext_no and entry_form=36" )==1)
				{
					check_table_status( $_SESSION['menu_id'],0);
					echo "11**0"; 
					die;			
				}
				
				$txt_batch_number=$txt_batch_number;
			}
			
			$field_array="id, batch_against, batch_no, batch_date, entry_form, company_id, extention_no, color_id, batch_weight, total_trims_weight, color_range_id, process_id, inserted_by, insert_date";
			
			$data_array="(".$id.",".$cbo_batch_against.",".$txt_batch_number.",".$txt_batch_date.",36,".$cbo_company_id.",".$txt_ext_no.",".$color_id.",".$txt_batch_weight.",".$txt_tot_trims_weight.",".$cbo_color_range.",".$txt_process_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			//echo "insert into pro_batch_create_mst (".$field_array.") values ".$data_array;die;
			$rID=sql_insert("pro_batch_create_mst",$field_array,$data_array,0);
			
			if($rID) $flag=1; else $flag=0;
		}
		else
		{
			$batch_update_id=str_replace("'","",$update_id);
			$serial_no=str_replace("'","",$txt_batch_sl_no);
			
			if($batch_no_creation!=1)
			{
				if(is_duplicate_field( "batch_no", "pro_batch_create_mst", "batch_no=$txt_batch_number and color_id=$color_id and entry_form=36" )==1)
				{
					check_table_status( $_SESSION['menu_id'],0);
					echo "11**0"; 
					die;			
				}
			}
			
			$field_array_update="batch_against*batch_no*batch_date*company_id*extention_no*color_id*batch_weight*total_trims_weight*color_range_id*process_id*updated_by*update_date";
			
			$data_array_update=$cbo_batch_against."*".$txt_batch_number."*".$txt_batch_date."*".$cbo_company_id."*".$txt_ext_no."*".$color_id."*".$txt_batch_weight."*".$txt_tot_trims_weight."*".$cbo_color_range."*".$txt_process_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			$rID=sql_update("pro_batch_create_mst",$field_array_update,$data_array_update,"id",$update_id,0);
			if($rID) $flag=1; else $flag=0; 
		}
		
		$id_dtls=return_next_id( "id", "pro_batch_create_dtls", 1 ) ;
		//$id_roll = return_next_id( "id", "pro_roll_details", 1 );
		
		$field_array_dtls="id, mst_id, po_id, prod_id, item_description, width_dia_type, roll_no, batch_qnty, inserted_by, insert_date";
		//$field_array_roll="id, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_no, roll_id, inserted_by, insert_date";
		//$roll_table_id='';
		
		for($i=1;$i<=$total_row;$i++)
		{
			$po_id="poId_".$i;  
			$prod_id="cboItemDesc_".$i;
			$prod_desc="txtItemDesc_".$i;
			$gsm="txtGsm_".$i;
			$dia="txtDia_".$i;
			$txtRollNo="txtRollNo_".$i;
			$hideRollNo="hideRollNo_".$i;
			$txtBatchQnty="txtBatchQnty_".$i;
			$cboDiaWidthType="cboDiaWidthType_".$i;
			$itemDesc=str_replace("'","",$$prod_desc).', '.str_replace("'","",$$gsm).', '.str_replace("'","",$$dia);
			//echo $ItemDesc;die;
			//$po_batch_no=$po_batch_no_arr[$color_id][str_replace("'","",$$po_id)]+1;
		
			if($data_array_dtls!="") $data_array_dtls.=","; 	
			
			$data_array_dtls.="(".$id_dtls.",".$batch_update_id.",".$$po_id.",".$$prod_id.",'".$itemDesc."',".$$cboDiaWidthType.",".$$txtRollNo.",".$$txtBatchQnty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
			
			$id_dtls=$id_dtls+1;
		}
		
		//echo "insert into pro_batch_create_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
		$rID2=sql_insert("pro_batch_create_dtls",$field_array_dtls,$data_array_dtls,1);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} 
		
		/*if($data_array_roll!="")
		{
			$rID3=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			if($flag==1) 
			{
				if($rID3) $flag=1; else $flag=0; 
			} 
		}
		//echo $flag;die;
		if($roll_table_id!="")
		{
			$rID4=sql_multirow_update("pro_roll_details","roll_used",1,"id",$roll_table_id,1);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			} 
		}*/
		
		check_table_status( $_SESSION['menu_id'],0);
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**".$batch_update_id."**".$serial_no."**".str_replace("'","",$txt_batch_number);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**0";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "0**".$batch_update_id."**".$serial_no."**".str_replace("'","",$txt_batch_number);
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
		
		$prev_batch_data_arr=array();
		$prev_batch_data=sql_select("select a.id as dtls_id, a.po_id, b.color_id from pro_batch_create_dtls a, pro_batch_create_mst b where a.mst_id=b.id and b.id=$update_id");
		foreach($prev_batch_data as $row)
		{
			$prev_batch_data_arr[$row[csf('dtls_id')]]['po_id']=$row[csf('po_id')];
			$prev_batch_data_arr[$row[csf('dtls_id')]]['color']=$row[csf('color_id')];
		}

		$color_id=return_id( $txt_batch_color, $color_arr, "lib_color", "id,color_name");
		$flag=1; $batch_no_creation=str_replace("'","",$batch_no_creation);
		
		if(str_replace("'","",$cbo_batch_against)==2 && str_replace("'","",$hide_update_id)=="")
		{
			if(is_duplicate_field( "batch_no", "pro_batch_create_mst", "batch_no=$txt_batch_number and extention_no=$txt_ext_no and entry_form=36" )==1)
			{
				check_table_status( $_SESSION['menu_id'],0);
				echo "11**0"; 
				die;			
			}
			
			$id=return_next_id( "id", "pro_batch_create_mst", 1 ) ;
			
			$batch_update_id=$id;
			$serial_no=date("y",strtotime($pc_date_time))."-".$id;
			$field_array="id, batch_against, batch_no, batch_date, entry_form, company_id, extention_no, color_id, batch_weight, total_trims_weight, color_range_id, process_id, inserted_by, insert_date";
			
			$data_array="(".$id.",".$cbo_batch_against.",".$txt_batch_number.",".$txt_batch_date.",36,".$cbo_company_id.",".$txt_ext_no.",".$color_id.",".$txt_batch_weight.",".$txt_tot_trims_weight.",".$cbo_color_range.",".$txt_process_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
/*			$field_array="id, batch_against, batch_no, batch_date, company_id, extention_no, color_id, batch_weight, total_trims_weight, color_range_id, process_id, re_dyeing_from, inserted_by, insert_date";
			
			$data_array="(".$id.",".$cbo_batch_against.",".$txt_batch_number.",".$txt_batch_date.",".$cbo_company_id.",".$txt_ext_no.",".$color_id.",".$txt_batch_weight.",".$txt_tot_trims_weight.",".$cbo_color_range.",".$txt_process_id.",".$update_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
*/					 
			//echo "insert into pro_batch_create_mst (".$field_array.") values ".$data_array;die;
			$rID=sql_insert("pro_batch_create_mst",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0;
			
			$id_dtls=return_next_id( "id", "pro_batch_create_dtls", 1 ) ;
			
			$field_array_dtls="id, mst_id, po_id, prod_id, item_description, width_dia_type, roll_no, batch_qnty, inserted_by, insert_date";
			
			
			for($i=1;$i<=$total_row;$i++)
			{
				$po_id="poId_".$i;  
				$prod_id="cboItemDesc_".$i;
				$prod_desc="txtItemDesc_".$i;
				$gsm="txtGsm_".$i;
				$dia="txtDia_".$i;
				$txtRollNo="txtRollNo_".$i;
				$txtBatchQnty="txtBatchQnty_".$i;
				$updateIdDtls="updateIdDtls_".$i;
				$cboDiaWidthType="cboDiaWidthType_".$i;
				$itemDesc=str_replace("'","",$$prod_desc).', '.str_replace("'","",$$gsm).', '.str_replace("'","",$$dia);
			
				if($data_array_dtls!="") $data_array_dtls.=","; 	
				
				$data_array_dtls.="(".$id_dtls.",".$batch_update_id.",".$$po_id.",".$$prod_id.",'".$itemDesc."',".$$cboDiaWidthType.",".$$txtRollNo.",".$$txtBatchQnty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
				
				$id_dtls=$id_dtls+1;
			}
			//echo "insert into pro_batch_create_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
			$rID2=sql_insert("pro_batch_create_dtls",$field_array_dtls,$data_array_dtls,1);//die;
			if($flag==1) 
			{
				if($rID2) $flag=1; else $flag=0; 
			} 
		}
		else
		{
			//$poBatchNoArr=array();
			$batch_update_id=str_replace("'","",$update_id);
			$serial_no=str_replace("'","",$txt_batch_sl_no);
			
			if($batch_no_creation!=1)
			{
				if(is_duplicate_field( "batch_no", "pro_batch_create_mst", "batch_no=$txt_batch_number and extention_no=$txt_ext_no and id<>$update_id and entry_form=36" )==1)
				{
					check_table_status( $_SESSION['menu_id'],0);
					echo "11**0"; 
					die;			
				}
			}
		
			$field_array_update="batch_against*batch_no*batch_date*company_id*extention_no*color_id*batch_weight*total_trims_weight*color_range_id*process_id*updated_by*update_date";
			
			$data_array_update=$cbo_batch_against."*".$txt_batch_number."*".$txt_batch_date."*".$cbo_company_id."*".$txt_ext_no."*".$color_id."*".$txt_batch_weight."*".$txt_tot_trims_weight."*".$cbo_color_range."*".$txt_process_id."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			$rID=sql_update("pro_batch_create_mst",$field_array_update,$data_array_update,"id",$update_id,1);
			if($rID) $flag=1; else $flag=0;
			
			$id_dtls_batch=return_next_id( "id", "pro_batch_create_dtls", 1 ) ;
			
			$field_array_dtls="id, mst_id, po_id, prod_id, item_description, width_dia_type, roll_no, batch_qnty, inserted_by, insert_date";
			$field_array_dtls_update="po_id*prod_id*item_description*width_dia_type*roll_no*batch_qnty*updated_by*update_date";
			
			for($i=1;$i<=$total_row;$i++)
			{
				$po_id="poId_".$i;  
				$prod_id="cboItemDesc_".$i;
				$prod_desc="txtItemDesc_".$i;
				$gsm="txtGsm_".$i;
				$dia="txtDia_".$i;
				$txtRollNo="txtRollNo_".$i;
				$txtBatchQnty="txtBatchQnty_".$i;
				$updateIdDtls="updateIdDtls_".$i;
				$cboDiaWidthType="cboDiaWidthType_".$i;
				$itemDesc=str_replace("'","",$$prod_desc).', '.str_replace("'","",$$gsm).', '.str_replace("'","",$$dia);
				if(str_replace("'","",$$updateIdDtls)!="")
				{
					$id_arr[]=str_replace("'",'',$$updateIdDtls);
					$data_array_dtls_update[str_replace("'",'',$$updateIdDtls)] = explode("*",($$po_id."*".$$prod_id."*'".$itemDesc."'*".$$cboDiaWidthType."*".$$txtRollNo."*".$$txtBatchQnty."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
					
					$id_dtls=str_replace("'",'',$$updateIdDtls);
				}
				
				else
				{
					
					if($data_array_dtls!="") $data_array_dtls.=","; 	
					$data_array_dtls.="(".$id_dtls_batch.",".$batch_update_id.",".$$po_id.",".$$prod_id.",'".$itemDesc."',".$$cboDiaWidthType.",".$$txtRollNo.",".$$txtBatchQnty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
					
					$id_dtls_batch=$id_dtls_batch+1;
				}
				
			}
			
			//echo bulk_update_sql_statement( "pro_batch_create_dtls", "id", $field_array_dtls_update, $data_array_dtls_update, $id_arr );die;
			if($data_array_dtls_update!="")
			{
				$rID2=execute_query(bulk_update_sql_statement( "pro_batch_create_dtls", "id", $field_array_dtls_update, $data_array_dtls_update, $id_arr ));
				if($flag==1) 
				{
					if($rID2) $flag=1; else $flag=0; 
				} 
			}
			
			//echo "6**0**insert into pro_batch_create_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
			if($data_array_dtls!="")
			{
				$rID3=sql_insert("pro_batch_create_dtls",$field_array_dtls,$data_array_dtls,0);
				if($flag==1) 
				{
					if($rID3) $flag=1; else $flag=0; 
				} 
			}
		
			if($txt_deleted_id!="")
			{
				$field_array_status="updated_by*update_date*status_active*is_deleted";
				$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
		
				$rID4=sql_multirow_update("pro_batch_create_dtls",$field_array_status,$data_array_status,"id",$txt_deleted_id,1);
				if($flag==1) 
				{
					if($rID4) $flag=1; else $flag=0; 
				} 
			}
		}

		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".$batch_update_id."**".$serial_no."**".str_replace("'","",$txt_batch_number);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**0**1";
			}
		}

		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "1**".$batch_update_id."**".$serial_no."**".str_replace("'","",$txt_batch_number);
			}
			else
			{
				oci_rollback($con);
				echo "6**0**1";
			}
		}
		disconnect($con);
		die;
	}
	
}

if($action=="batch_popup")
{
  	echo load_html_head_contents("Batch Info","../../", 1, 1, '','1','');
	extract($_REQUEST);
?>
     
	<script>
	
	function js_set_value( batch_id)
	{
		//alert (batch_id);
		document.getElementById('hidden_batch_id').value=batch_id;
		parent.emailwindow.hide();
	}
	
    </script>

</head>

<body>
<div align="center">
	<fieldset style="width:600px;margin-left:4px;">
        <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="500" class="rpt_table">
                <thead>
                    <th>Search By</th>
                    <th>Search</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" value="">
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">	
                        <?
                            $search_by_arr=array(1=>"Batch No");
                            echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>                 
                    <td align="center">				
                        <input type="text" style="width:140px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $cbo_company_id; ?>, 'create_batch_search_list_view', 'search_div', 'subcon_batch_creation_controller', 'setFilterGrid(\'list_view\',-1);')" style="width:100px;" />
                    </td>
                </tr>
            </table>
            <div id="search_div" style="margin-top:10px"></div>   
        </form>
    </fieldset>
</div>    
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_batch_search_list_view")
{
	//print_r ($data);
	$data=explode('_',$data);
	$search_common=$data[0];
	$search_by =$data[1];
	$company_id =$data[2];
	
	$arr=array(5=>$color_arr);
	
	$sql = "select id, batch_no, extention_no, batch_weight, total_trims_weight, batch_date, color_id from pro_batch_create_mst where company_id=$company_id and status_active=1 and is_deleted=0 and entry_form=36 and batch_no like '%$search_common%'"; 
		 
	echo  create_list_view("list_view", "Batch No,Ext. No,Batch Weight,Total Trims Weight, Batch Date, Color", "100,70,80,80,80,80","600","250",0, $sql, "js_set_value", "id", "", 1, "0,0,0,0,0,color_id", $arr, "batch_no,extention_no,batch_weight,total_trims_weight,batch_date,color_id", "",'','0,0,2,2,3,0');
	
exit();	
}

if ($action=="populate_data_from_search_popup")
{
	$data=explode("**",$data);
	$batch_id=$data[1];
	$batch_against=$data[0];
	//echo "select id, company_id, batch_no, extention_no, batch_weight, total_trims_weight, batch_date, color_id, color_range_id, process_id, DATE_FORMAT(insert_date,'%y') as year from pro_batch_create_mst where id='$batch_id'";
	if($db_type==0)
	{
		$year_cond=" DATE_FORMAT(insert_date,'%y') as year";
	}
	else if($db_type==2)
	{
		$year_cond=" TO_CHAR(insert_date,'RR') as year";
	}
	//echo "select id, company_id, batch_against, batch_no, extention_no, batch_weight, total_trims_weight, batch_date, re_dyeing_from, color_id, color_range_id, process_id, $year_cond from pro_batch_create_mst where id='$batch_id' and entry_form=36";
	$data_array=sql_select("select id, company_id, batch_against, batch_no, extention_no, batch_weight, total_trims_weight, batch_date, re_dyeing_from, color_id, color_range_id, process_id, $year_cond from pro_batch_create_mst where id='$batch_id' and entry_form=36");
	foreach ($data_array as $row)
	{
		if($row[csf("extention_no")]==0) $ext_no=''; else $ext_no=$row[csf("extention_no")];
		
		$serial_no=$row[csf("id")]."-".$row[csf("year")];
		
		$process_name='';
		$process_id_array=explode(",",$row[csf("process_id")]);
		foreach($process_id_array as $val)
		{
			if($process_name=="") $process_name=$conversion_cost_head_array[$val]; else $process_name.=",".$conversion_cost_head_array[$val];
		}
		
		echo "document.getElementById('txt_batch_sl_no').value 		= '".$serial_no."';\n"; 
		echo "document.getElementById('cbo_batch_against').value 	= '".$row[csf("batch_against")]."';\n";    
		echo "active_inactive();\n";
		echo "document.getElementById('txt_batch_date').value 		= '".change_date_format($row[csf("batch_date")])."';\n";  
		echo "document.getElementById('txt_batch_weight').value 	= '".$row[csf("batch_weight")]."';\n";  
		echo "document.getElementById('cbo_company_id').value 		= '".$row[csf("company_id")]."';\n";  
		echo "document.getElementById('txt_tot_trims_weight').value = '".$row[csf("total_trims_weight")]."';\n";  
		echo "document.getElementById('txt_batch_number').value 	= '".$row[csf("batch_no")]."';\n";  
		echo "document.getElementById('txt_ext_no').value 			= '".$ext_no."';\n";  
		echo "document.getElementById('txt_batch_color').value 		= '".$color_arr[$row[csf("color_id")]]."';\n";  
		echo "document.getElementById('cbo_color_range').value 		= '".$row[csf("color_range_id")]."';\n";
		echo "document.getElementById('txt_process_id').value 		= '".$row[csf("process_id")]."';\n";
		echo "document.getElementById('txt_process_name').value 	= '".$process_name."';\n";
		echo "document.getElementById('update_id').value 			= '".$row[csf("id")]."';\n";
		echo "document.getElementById('hide_update_id').value 		= '';\n";
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_batch_creation',1);\n";	
		
		if($batch_against==2)
		{
			echo "document.getElementById('cbo_batch_against').value = '".$batch_against."';\n";
			echo "$('#txt_ext_no').removeAttr('disabled','disabled');\n";
			echo "$('#txt_batch_color').attr('disabled','disabled');\n";
			echo "$('#txt_batch_number').attr('readOnly','readOnly');\n";
			echo "$('#cbo_color_range').attr('disabled','disabled');\n";
			echo "$('#txt_process_name').attr('disabled','disabled');\n";
		}
		
		if($row[csf("batch_against")]==2)
		{
			$prv_batch_against=return_field_value("batch_against","pro_batch_create_mst","id=$row[re_dyeing_from]");
			echo "document.getElementById('hide_batch_against').value = '".$prv_batch_against."';\n"; 
			echo "document.getElementById('hide_update_id').value = '".$row[csf("id")]."';\n";
		}
		else
		{
			echo "document.getElementById('hide_batch_against').value = '".$row[csf("batch_against")]."';\n"; 
			echo "document.getElementById('hide_update_id').value = '';\n";
		}
		
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_batch_creation',1);\n";	 		
		 
	}
	exit();
}

if( $action == 'batch_details' ) 
{
	$data=explode('**',$data);
	$batch_id=$data[1];
	$batch_against=$data[0];
	$tblRow=0;
 
	if($batch_against==2)
	{
		$disbled="disabled='disabled'";
		$disbled_drop_down=1; 
	}
	else 
	{
		$disbled="";
		$disbled_drop_down=0; 
	}
 
	$process_arr=return_library_array( "select id, main_process_id from subcon_ord_dtls",'id','main_process_id');
	$data_array=sql_select("select b.id, b.po_id, b.prod_id, b.item_description, b.width_dia_type, b.roll_no, b.batch_qnty from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and b.mst_id='$batch_id' and b.status_active=1 and b.is_deleted=0 and a.entry_form=36"); 
		foreach($data_array as $row)
		{
			$tblRow++;
			
			?>
			<tr class="general" id="tr_<? echo $tblRow; ?>">
				<?
					$po_no=$row[csf('po_id')];
					$item_id=$row[csf('prod_id')];
					$item_desc=$row[csf('item_description')];
					$ex_item_desc=explode(',',$item_desc);
					$po_number=return_field_value("order_no","subcon_ord_dtls","id='$po_no' and status_active=1 and is_deleted=0 group by order_no",'order_no');
					?>
                    <td align='center' >
                        <input type="text" name="txtPoNo_<? echo $tblRow; ?>" id="txtPoNo_<? echo $tblRow; ?>" class="text_boxes" style="width:100px;" placeholder="Double Click to Search" onDblClick="openmypage_po(<? echo $tblRow; ?>)" value="<? echo $po_number; ?>" <? echo $disbled; ?> />
                    </td>
                    <td align='center' id='itemDescTd_<? echo $tblRow; ?>'>
                    <?
                        if ($process_arr[$row[csf('po_id')]]==2 || $process_arr[$row[csf('po_id')]]==3 || $process_arr[$row[csf('po_id')]]==4 || $process_arr[$row[csf('po_id')]]==6 || $process_arr[$row[csf('po_id')]]==7)
                        {
							//$sql="select id,const_comp from lib_subcon_charge where id in ($item_id) and status_active=1 and rate_type_id in (2,3)";
                            $sql="select id,const_comp from lib_subcon_charge where id in ($item_id) and status_active=1 and rate_type_id in (2,3,4,6,7)"; 
                            echo create_drop_down( "cboItemDesc_".$tblRow, 180, $sql,'id,const_comp', 1, "-- Select Item Desc --",$row[csf('prod_id')],'',$disbled_drop_down,$item_id);  
                        }
                        else
                        {
                            echo create_drop_down( "cboItemDesc_".$tblRow, 180, $garments_item,'', 1, "-- Select Item Desc --",$row[csf('prod_id')],'',$disbled_drop_down,$item_id);
                        }
                    ?><input type="hidden" name="txtItemDesc_<? echo $tblRow; ?>" id="txtItemDesc_<? echo $tblRow; ?>" value="<? echo $ex_item_desc[0]; ?>" class="text_boxes" style="width:60px" />
                    </td>
                    <td>
                        <input type="text" name="txtGsm_<? echo $tblRow; ?>" id="txtGsm_<? echo $tblRow; ?>" value="<? echo $ex_item_desc[1]; ?>" class="text_boxes_numeric" style="width:60px" <? echo $disbled; ?> />
                    </td>
                    <td>
                        <input type="text" name="txtDia_<? echo $tblRow; ?>" id="txtDia_<? echo $tblRow; ?>" value="<? echo $ex_item_desc[2]; ?>" class="text_boxes_numeric" style="width:60px" <? echo $disbled; ?> />
                    </td>
                    <td id='DiaWidthType_<? echo $tblRow; ?>'>
                        <?
                            echo create_drop_down( "cboDiaWidthType_".$tblRow, 110, $fabric_typee,"",1, "-- Select --", $row[csf('width_dia_type')], "",$disbled_drop_down );
                        ?>
                    </td>
				<td>
					<input type="text" name="txtRollNo_<? echo $tblRow; ?>" id="txtRollNo_<? echo $tblRow; ?>" class="text_boxes" style="width:80px" value="<? if($row[csf('roll_no')]!=0) echo $row[csf('roll_no')]; ?>" <? echo $disbled; ?> />
					<input type="hidden" name="poId_<? echo $tblRow; ?>" id="poId_<? echo $tblRow; ?>"  value="<? echo $po_no; ?>" class="text_boxes" readonly />
					<input type="hidden" name="updateIdDtls_<? echo $tblRow;?>" id="updateIdDtls_<? echo $tblRow; ?>" class="text_boxes" value="<? echo $row[csf('id')]; ?>" readonly />
                    <input type="hidden" name="processId_<? echo $tblRow;?>" id="processId_<? echo $tblRow;?>" style="width:50px" class="text_boxes" readonly />
				</td>
				<td>
					<input type="text" name="txtBatchQnty_<? echo $tblRow; ?>"  id="txtBatchQnty_<? echo $tblRow; ?>" class="text_boxes_numeric" onKeyUp="calculate_batch_qnty();" style="width:90px" value="<? echo $row[csf('batch_qnty')]; ?>" <? echo $disbled; ?> />
				</td>
				<td width="65">
					<input type="button" id="increase_<? echo $tblRow; ?>" name="increase_<? echo $tblRow; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $tblRow; ?>)" />
					<input type="button" id="decrease_<? echo $tblRow; ?>" name="decrease_<? echo $tblRow; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $tblRow; ?>);" />
				</td>
			</tr>
		<?
		}
	exit();
}

if($action=="process_name_popup")
{
  	echo load_html_head_contents("Process Name Info","../../", 1, 1, '','1','');
	extract($_REQUEST);
?>
	<script>
	
		$(document).ready(function(e) {
			setFilterGrid('tbl_list_search',-1);
		});
		
		var selected_id = new Array(); var selected_name = new Array(); var buyer_id=''; var style_ref_array= new Array();
		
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
			var old=document.getElementById('txt_process_row_id').value; 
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
			
			$('#hidden_process_id').val(id);
			$('#hidden_process_name').val(name);
		}
    </script>

</head>

<body>
<div align="center">
	<fieldset style="width:370px;margin-left:10px">
    	<input type="hidden" name="hidden_process_id" id="hidden_process_id" class="text_boxes" value="">
        <input type="hidden" name="hidden_process_name" id="hidden_process_name" class="text_boxes" value="">
        <form name="searchprocessfrm_1"  id="searchprocessfrm_1" autocomplete="off">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="350" class="rpt_table" >
                <thead>
                    <th width="50">SL</th>
                    <th>Process Name</th>
                </thead>
            </table>
            <div style="width:350px; overflow-y:scroll; max-height:280px;" id="buyer_list_view" align="center">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="332" class="rpt_table" id="tbl_list_search" >
                <?
                    $i=1; $process_row_id=''; $not_process_id_print_array=array(1,2,3,4,101,120,121,122,123,124);
					$hidden_process_id=explode(",",$txt_process_id);
                    foreach($conversion_cost_head_array as $id=>$name)
                    {
						if(!in_array($id,$not_process_id_print_array))
						{
							if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							 
							if(in_array($id,$hidden_process_id)) 
							{ 
								if($process_row_id=="") $process_row_id=$i; else $process_row_id.=",".$i;
							}
							?>
							<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i;?>)"> 
								<td width="50" align="center"><?php echo "$i"; ?>
									<input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i ?>" value="<? echo $id; ?>"/>	
									<input type="hidden" name="txt_individual" id="txt_individual<?php echo $i ?>" value="<? echo $name; ?>"/>
								</td>	
								<td><p><? echo $name; ?></p></td>
							</tr>
							<?
							$i++;
						}
                    }
                ?>
                    <input type="hidden" name="txt_process_row_id" id="txt_process_row_id" value="<?php echo $process_row_id; ?>"/>
                </table>
            </div>
             <table width="350" cellspacing="0" cellpadding="0" style="border:none" align="center">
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
        </form>
    </fieldset>
</div>    
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
<script>
	set_all();
</script>
</html>
<?
exit();
}

if($action=="batch_no_creation")
{
	$batch_no_creation=return_field_value("batch_no_creation","variable_settings_production","company_name ='$data' and variable_list=24 and is_deleted=0 and status_active=1");

	if($batch_no_creation!=1) $batch_no_creation=0;
	
	echo "document.getElementById('batch_no_creation').value 				= '".$batch_no_creation."';\n";
	echo "$('#txt_batch_number').val('');\n";
	echo "$('#update_id').val('');\n";
	if($batch_no_creation==1)
	{
		echo "$('#txt_batch_number').attr('readonly','readonly');\n";
	}
	else
	{
		echo "$('#txt_batch_number').removeAttr('readonly','readonly');\n";
	}
	exit();	
}

if($action=="roll_maintained")
{
	
	$roll_maintained=return_field_value("fabric_roll_level","variable_settings_production","company_name ='$data' and variable_list=3 and is_deleted=0 and status_active=1");

	if($roll_maintained=="" || $roll_maintained==2) $roll_maintained=0; else $roll_maintained=$roll_maintained;
	
	echo "document.getElementById('roll_maintained').value 				= '".$roll_maintained."';\n";
	
	exit();	
}

/*function sql_insert2( $strTable, $arrNames, $arrValues, $commit )
{
	global $con ;
	$tmpv=explode(")",$arrValues);
    $strQuery= "INSERT ALL \n";
    for($i=0; $i<count($tmpv)-1; $i++)
    {
		if( strpos(trim($tmpv[$i]), ",")==0)
			$tmpv[$i]=substr_replace($tmpv[$i], " ", 0, 1); 
        $strQuery .=" INTO ".$strTable." (".$arrNames.") values ".$tmpv[$i].") \n";
    }
	
    $strQuery .= "SELECT * FROM dual";
  //return  $strQuery; die;
	//echo $strQuery;die;
	$_SESSION['last_query']=$_SESSION['last_query'].";;".$strQuery;

	$stid =  oci_parse($con, $strQuery);
	$exestd=oci_execute($stid);

	if ( $commit==1 )
	{
		if (!oci_error($exestd))
		{
			$pc_time= add_time(date("H:i:s",time()),360); 
			$pc_date_time = date("d-M-Y h:i:s",strtotime(add_time(date("H:i:s",time()),360)));
	        $pc_date = date("d-M-Y",strtotime(add_time(date("H:i:s",time()),360)));
			
			$strQuery= "INSERT INTO activities_history ( session_id,user_id,ip_address,entry_time,entry_date,module_name,form_name,query_details,query_type) VALUES ('".$_SESSION['logic_erp']["history_id"]."','".$_SESSION['logic_erp']["user_id"]."','".$_SESSION['logic_erp']["pc_local_ip"]."','".$pc_date_time."','".$pc_date."','".$_SESSION["module_id"]."','".$_SESSION['menu_id']."','".encrypt($_SESSION['last_query'])."','0')"; 
			$resultss=oci_parse($con, $strQuery);
			oci_execute($resultss);
			$_SESSION['last_query']="";
			oci_commit($con); 
			return "0";
		}
		else
		{
			oci_rollback($con);
			return "10";
		}
	}
	else return 1;
	//else
		//return 0;
		
	die;
}*/
?>