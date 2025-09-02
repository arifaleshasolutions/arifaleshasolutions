<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$permission=$_SESSION['page_permission'];
if ($action==7)
{

	/*$res="select * from variable_settings_inventory where item_category_id=$data and user_given_code_status=1 and status_active=1 and is_deleted=0";
	$result=mysql_query($res);
	if(mysql_num_rows($result)>0)
	{
		$row=mysql_fetch_array($result);
		
		echo "$('#txt_group_code').removeAttr('disabled','disabled');\n";
		echo "document.getElementById('hide_group_code').value = '1';\n"; 
	}
	else
	{
		//echo "$('#txt_group_code').attr('disabled','disabled');\n";
		echo "document.getElementById('txt_group_code').value='';\n";
		echo "document.getElementById('hide_group_code').value='0';\n";
	}*/
		
	$nameArray=sql_select( "select id,user_given_code_status from variable_settings_inventory where item_category_id='$data'" );
	foreach ($nameArray as $inf)
	{
		$var_data=$inf[csf("user_given_code_status")];
		
	}
	//echo $data;	
	
			if($var_data==1)
			{
				echo "$('#txt_group_code').removeAttr('disabled','disabled');\n";
				echo "document.getElementById('hide_group_code').value = '1';\n"; 
			}
			else if($var_data==2)
			{
				echo "$('#txt_group_code').attr('disabled','disabled');\n";
				echo "document.getElementById('txt_group_code').value='';\n";
				echo "document.getElementById('hide_group_code').value='0';\n";
			}
	
	exit();
}

if ($action=="item_group_list_view")
{
	$arr=array (0=>$item_category,3=>$trim_type,4=>$unit_of_measurement,5=>$unit_of_measurement,7=>$cal_parameter);
	echo  create_list_view ( "list_view", "Item Catagory,Item Group Code,Item Group Name,Item Type,Order UOM,Cons. UOM,Conv. Factor,Cal Parameter", "150,100,200,80,50,50,50,80","900","220",0, "select id,item_category,item_group_code,item_name,trim_type,order_uom,trim_uom,conversion_factor,cal_parameter from  lib_item_group where is_deleted=0", "get_php_form_data", "id", "'load_php_data_to_form'", 1, "item_category,0,0,trim_type,order_uom,trim_uom,0,cal_parameter", $arr , "item_category,item_group_code,item_name,trim_type,order_uom,trim_uom,conversion_factor,cal_parameter", "../item_details/requires/item_group_controller", 'setFilterGrid("list_view",-1);','0,0,0,0,0,0,2' ) ;
}

if ($action=="load_php_data_to_form")
{
	
	$nameArray=sql_select( "select id,item_category,item_group_code,item_name,trim_type,order_uom,trim_uom,conversion_factor,fancy_item,cal_parameter,status_active from  lib_item_group where id='$data'" );
	foreach ($nameArray as $inf)
	{
		echo "document.getElementById('cbo_item_category').value = '".($inf[csf("item_category")])."';\n";    
		echo "item_category_add(".$inf[csf("item_category")].", '7' );\n";
		echo "document.getElementById('txt_group_code').value  = '".($inf[csf("item_group_code")])."';\n";
		echo "document.getElementById('txt_item_name').value = '".($inf[csf("item_name")])."';\n";    
		echo "document.getElementById('cbo_trim_type').value  = '".($inf[csf("trim_type")])."';\n";
		echo "document.getElementById('cbo_order_uom').value = '".($inf[csf("order_uom")])."';\n";    
		echo "document.getElementById('cbo_cons_uom').value  = '".($inf[csf("trim_uom")])."';\n";
		echo "document.getElementById('txt_conversion_factor').value = '".($inf[csf("conversion_factor")])."';\n";    
		echo "document.getElementById('cbo_fancy_item').value  = '".($inf[csf("fancy_item")])."';\n";
		echo "document.getElementById('cbo_status').value  = '".($inf[csf("status_active")])."';\n";
		echo "document.getElementById('cbo_cal_parameter').value  = '".($inf[csf("cal_parameter")])."';\n";
		echo "document.getElementById('update_id').value  = '".($inf[csf("id")])."';\n"; 
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_item_group',1);\n";  
	}
}

if ($action=="save_update_delete")
{  

	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if ($operation==0)  // Insert Here
		{
			if(is_duplicate_field( "item_name", "lib_item_group", "item_category=$cbo_item_category and item_name=$txt_item_name and is_deleted=0" ) == 1)
			{
				echo "11**0"; die;
			}
			else
			{
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				$id=return_next_id( "id", "lib_item_group", 1 ) ;
				$field_array="id,item_name,trim_type,remark,order_uom,trim_uom,inserted_by,insert_date,status_active,is_deleted,item_category,item_group_code,conversion_factor, fancy_item,cal_parameter";
				
				$data_array="(".$id.",".$txt_item_name.",".$cbo_trim_type.",'',".$cbo_order_uom.",".$cbo_cons_uom.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".$cbo_status.",0,".$cbo_item_category.",".$txt_group_code.",".$txt_conversion_factor.",".$cbo_fancy_item.",".$cbo_cal_parameter.")";
				$rID=sql_insert("lib_item_group",$field_array,$data_array,1);
			   
				if($db_type==0)
				{
					if($rID ){
						mysql_query("COMMIT");  
						echo "0**".$rID;
					}
					else{
						mysql_query("ROLLBACK"); 
						echo "10**".$rID;
					}
				}
				
			if($db_type==2 || $db_type==1 )
				{
				if($rID )
					{
						oci_commit($con);   
						echo "0**".$rID;
					}
				else{
						oci_rollback($con);
						echo "10**".$rID;
					}
				}
				disconnect($con);
				die;
			}
		}
		
	else if ($operation==1)   // Update Here
	{
		if(is_duplicate_field( "item_name", "lib_item_group", "item_category=$cbo_item_category and item_name=$txt_item_name and id!=$update_id and is_deleted=0" ) == 1)
		{
			echo "11**0"; die;
		}
		else
		{
			$con = connect();
			if($db_type==0)
			{
				mysql_query("BEGIN");
			}
			$field_array="item_name*trim_type*remark*order_uom*trim_uom*updated_by*update_date*status_active*is_deleted*item_category*item_group_code*conversion_factor*fancy_item*cal_parameter";
			$data_array="".$txt_item_name."*".$cbo_trim_type."*''*".$cbo_order_uom."*".$cbo_cons_uom."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."*0*".        $cbo_item_category."*".$txt_group_code."*".$txt_conversion_factor."*".$cbo_fancy_item."*".$cbo_cal_parameter."";
			$rID=sql_update("lib_item_group",$field_array,$data_array,"id","".$update_id."",1);
			//echo $rID;
			if($db_type==0)
			{
				if($rID ){
					mysql_query("COMMIT");  
					echo "1**".$rID;
				}
				else{
					mysql_query("ROLLBACK"); 
					echo "10**".$rID;
				}
			}
			if($db_type==2 || $db_type==1 )
			{
			  if($rID )
			    {
					oci_commit($con);   
					echo "1**".$rID;
				}
				else{
					oci_rollback($con);
					echo "10**".$rID;
				}
			}
			disconnect($con);
			die;
		}
	}
else if ($operation==2)   // Delete Here
	{
		/*$unique_check1 = is_duplicate_field( "id", "com_pi_item_details", "item_group=$update_id and status_active=1" );
		$unique_check2 = is_duplicate_field( "id", "wo_po_cost_trims_dtls", "item_code=$update_id and status_active=1" );
		$unique_check3 = is_duplicate_field( "id", "wo_order_info", "item_id=$update_id and status_active=1" );
		$unique_check4 = is_duplicate_field( "id", "inv_product_info_master", "item_group=$update_id and status_active=1" );
		$unique_check5 = is_duplicate_field( "id", "wo_non_order_info_dtls", "item_id=$update_id and status_active=1" );*/
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array="updated_by*update_date*status_active*is_deleted";
	    $data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*'0'*'1'";
		
		$rID=sql_delete("lib_item_group",$field_array,$data_array,"id","".$update_id."",1);
		
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "1**".$rID;
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".$rID;
			}
		}
		if($db_type==2 || $db_type==1 )
		{
	          if($rID )
			    {
					oci_commit($con);   
					echo "2**".$rID;
				}
			else{
					oci_rollback($con);
					echo "10**".$rID;
				}
		}
		disconnect($con);
		die;
	}		
			
	
	
	
}

if($action=="open_rate_popup_view")
{
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	?>
    <script>
	var permission='<? echo $permission; ?>';
	function fnc_rate_entry(operation)
		{
			//alert('bbb')
			var tot_row=$('#tbl_rate_details tr').length-1;
			var mst_id=document.getElementById('mst_id').value;
			var txt_item_category=document.getElementById('txt_item_category').value;
			var data_all='';
			for(i=1; i<=tot_row; i++)
			{
				/*if (form_validation('txtrate_'+i,'Rate')==false )
				{
					return;
				}*/
				
			    data_all+=get_submitted_data_string('supplierid_'+i+'*txtrate_'+i+'*rateupid_'+i,"../../../",i);
				
			}
			if(data_all=='')
			{
				alert("No Data Select");	
				return;
			}
			//alert(data_all);return;
			var data="action=save_update_delete_rate&operation="+operation+data_all+'&tot_row='+tot_row+'&mst_id='+mst_id+'&txt_item_category='+txt_item_category;
			//alert (data); return;
			freeze_window(operation);
			http.open("POST","item_group_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange=fnc_rate_entry_response;
		}
		
		function fnc_rate_entry_response()
		{
			if(http.readyState == 4) 
			{
				var reponse=trim(http.responseText).split('**');	
				show_msg(reponse[0]);
				set_button_status(1, permission, 'fnc_rate_entry',1);
				release_freezing();	
			}
		}
	</script>
    </head>

    <body>
     <form name="rate_1" id="rate_1">
      <? echo load_freeze_divs ("../../../",$permission);  ?>
    <table width="350" cellspacing="0" class="rpt_table" border="0" rules="all">
    <thead>
    <tr>
    <th width="30">SL</th><th width="230">Supplier</th><th width="60">rate</th>
    </tr>
    </thead>
    </table>
    <table width="350" cellspacing="0" class="rpt_table" border="0" id="tbl_rate_details" rules="all">
    <?
	$array_up_data=array();
	$sql_up_data=sql_select(" select id, mst_id,item_category, supplier_id, rate from lib_item_group_rate where mst_id=$mst_id and item_category=$cbo_item_category");
	//print_r($sql_up_data);
	foreach($sql_up_data as $row_up_data)
	{
	$array_up_data[$row_up_data[csf('mst_id')]][$row_up_data[csf('item_category')]][$row_up_data[csf('supplier_id')]][rate]=$row_up_data[csf('rate')];	
	}
	if($cbo_item_category==4)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(4,5) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==5 || $cbo_item_category==6 || $cbo_item_category==7)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(3) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==5 || $cbo_item_category==6 || $cbo_item_category==7)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(3) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==8)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(6,7) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==9)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(6,7) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==10)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(1) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==11)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(8) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==14)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(10) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==15 ||$cbo_item_category==16 )
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(6,7,8) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==17 || $cbo_item_category==18 || $cbo_item_category==19)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(8) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==20)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(1,8) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==21)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(21,23) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	if($cbo_item_category==22)
	{
     $sql="select c.supplier_name,c.id from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id  and b.party_type in(23) and c.status_active=1 and c.is_deleted=0 group by c.id, c.supplier_name order by supplier_name";	
	}
	$sql_data=sql_select($sql);
	$i=1;
	foreach($sql_data as $row_data)
	{
		$rate=$array_up_data[$mst_id][$cbo_item_category][$row_data[csf('id')]][rate]
	?>
    <tr>
    <td width="30">
    <?
	echo $i;
	?>
    </td>
     <td width="230">
    <?
	echo $row_data[csf('supplier_name')];
	?>
    
    </td>
    <td width="60">
    <input type="hidden" id="supplierid_<? echo $i; ?>" name="supplierid_<? echo $i; ?>" class="text_boxes" value="<? echo $row_data[csf('id')];?>"/>
    <input type="text" id="txtrate_<? echo $i ?>" name="txtrate_<? echo $i ?>" class="text_boxes_numeric" style="width:50px" value="<? echo $rate; ?>"/> 
    <input type="hidden" id="rateupid_<? echo $i; ?>" name="rateupid_<? echo $i; ?>" class="text_boxes" value="<? $row_data[csf('id')]?>"/>
    </td>
    </tr>
    <?
	$i++;
    }
	?>
    
    </table>
    <table width="350" cellspacing="0" class="rpt_table" border="0"rules="all">
    
    <tr>
    <td colspan="3">
    <input type="hidden" id="mst_id" name="mst_id" class="text_boxes" value="<? echo $mst_id?>"/>
    <input type="hidden" id="txt_item_category" name="txt_item_category" class="text_boxes" value="<? echo $cbo_item_category?>"/>
	<?
	if(count($sql_up_data)==0)
	{
	echo load_submit_buttons($permission, "fnc_rate_entry", 0,0,"reset_form('rate_1','','','','','');",1);
	}
	else
	{
		echo load_submit_buttons($permission, "fnc_rate_entry", 1,0,"reset_form('rate_1','','','','','');",1);
	}
	?>
    </td>
    </tr>
    </table>
    </form>
    </body>  
<script>
var tableFilters = 	{					
					col_0: "none",
					col_2: "none",
				};
setFilterGrid("tbl_rate_details",tableFilters,-1)
</script>         
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
    <?
}

if ($action=="save_update_delete_rate")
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
		$id=return_next_id( "id","lib_item_group_rate", 1 ) ;
		$field_array_size="id, mst_id,item_category, supplier_id, rate, inserted_by, insert_date";
		$add_comma="";
		$data_array_size=''; 
		for($i=1;$i<=$tot_row; $i++)
		{
			$supplierid='supplierid_'.$i;
			$txtrate='txtrate_'.$i;
			$rateupid='rateupid_'.$i;
			if($i==1) $add_comma=""; else $add_comma=",";
			$data_array_size.="$add_comma(".$id.",".$mst_id.",".$txt_item_category.",".$$supplierid.",".$$txtrate.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id=$id+1;
		}
		//echo $data_array_size; die;
		//echo "insert into sample_development_size (".$field_array_size.") Values ".$data_array_size."";die;
		$rIDs=sql_insert("lib_item_group_rate",$field_array_size,$data_array_size,1);
		
		if($db_type==0)
		{
			if($rIDs)
			{
				mysql_query("COMMIT");
				echo "0**";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rIDs)
			{
				oci_commit($con); 
				echo "0**";
			}
			else
			{
				oci_rollback($con); 
				echo "10**";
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
		$id=return_next_id( "id","lib_item_group_rate", 1 ) ;
		$field_array_size="id, mst_id,item_category, supplier_id, rate, inserted_by, insert_date";
		$add_comma="";
		$data_array_size=''; 
		for($i=1;$i<=$tot_row; $i++)
		{
			$supplierid='supplierid_'.$i;
			$txtrate='txtrate_'.$i;
			$rateupid='rateupid_'.$i;
			if($i==1) $add_comma=""; else $add_comma=",";
			$data_array_size.="$add_comma(".$id.",".$mst_id.",".$txt_item_category.",".$$supplierid.",".$$txtrate.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id=$id+1;
		}
		//echo $data_array_size; die;
		//echo "insert into sample_development_size (".$field_array_size.") Values ".$data_array_size."";die;
		$rID=execute_query("delete from lib_item_group_rate where mst_id=$mst_id");
		$rIDs=sql_insert("lib_item_group_rate",$field_array_size,$data_array_size,1);
		if($db_type==0)
		{
			if( $rID && $rIDs )
			{
				mysql_query("COMMIT");  
				echo "1**";
			}
			
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**";
			}
		}
		if($db_type==2 || $db_type==1)
		{
			if( $rID && $rIDs )
			{
				oci_commit($con);  
				echo "1**";
			}
			
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==2)   // Update Here
	{ 
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$rID=execute_query("delete from lib_item_group_rate where mst_id=$mst_id");
		if($db_type==0)
		{
			if( $rID)
			{
				mysql_query("COMMIT");  
				echo "2**";
			}
			
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**";
			}
		}
		if($db_type==2 || $db_type==1)
		{
			if( $rID)
			{
				oci_commit($con);  
				echo "2**";
			}
			
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
}
?>