<?
include('../../includes/common.php');
session_start();

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$trans_Type="1";

if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 172, "select id,location_name from lib_location where company_id='$data' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "-- Select Lacation --", $selected, "" );	
	exit();	 
}

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_party_name", 172, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "" );
	exit();
} 

if ($action=="load_drop_down_buyer_pop")
{
	echo create_drop_down( "cbo_party_name", 140, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $selected, "" );
	exit();
} 

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$trans_Type="1";
	// Insert Start Here ----------------------------------------------------------
	if ($operation==0)   
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		if(str_replace("'",'',$update_id)=="")
		{
			if($db_type==0)
			{
				$new_receive_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name),'', 'RECV' , date("Y",time()), 5, "select id,prefix_no,prefix_no_num from sub_material_mst where company_id=$cbo_company_name and party_id=$cbo_party_name and trans_Type='$trans_Type'  and YEAR(insert_date)=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
			}
			else if($db_type==2)
			{
				$new_receive_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name),'', 'RECV' , date("Y",time()), 5, "select id,prefix_no,prefix_no_num from sub_material_mst where company_id=$cbo_company_name and party_id=$cbo_party_name and trans_Type='$trans_Type' and TO_CHAR(insert_date,'YYYY')=".date('Y',time())." order by id desc ", "prefix_no", "prefix_no_num" ));
			}
			$id=return_next_id("id","sub_material_mst",1) ;
			$field_array="id,prefix_no,prefix_no_num,sys_no,trans_type,company_id,location_id,party_id,chalan_no,subcon_date,inserted_by,insert_date";
			$data_array="(".$id.",'".$new_receive_no[1]."','".$new_receive_no[2]."','".$new_receive_no[0]."','".$trans_Type."',".$cbo_company_name.",".$cbo_location_name.",".$cbo_party_name.",".$txt_receive_challan.",".$txt_receive_date.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";  
			//echo "INSERT INTO sub_material_mst (".$field_array.") VALUES ".$data_array; //die;
			$rID=sql_insert("sub_material_mst",$field_array,$data_array,0);
			
			$txt_receive_no=$new_receive_no[0];//change_date_format($data[2], "dd-mm-yyyy", "-",1)
		}
		else
		{
			$id=str_replace("'",'',$update_id);
			$field_array="company_id*location_id*party_id*chalan_no*subcon_date*updated_by*update_date";

			$data_array="".$cbo_company_name."*".$cbo_location_name."*".$cbo_party_name."*".$txt_receive_challan."*".$txt_receive_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 

			$rID=sql_update("sub_material_mst",$field_array,$data_array,"id",$update_id,0); 
			
			$txt_receive_no=str_replace("'",'',$txt_receive_no); 
		}
		$id1=return_next_id("id","sub_material_dtls",1) ; 
		$field_array2="id, mst_id, item_category_id, material_description, quantity, subcon_uom, subcon_roll, rec_cone, subcon_dia, order_id, status_active, inserted_by, insert_date";
		$data_array2="(".$id1.",'".$id."',".$cbo_item_category.",".$txt_material_description.",".$txt_receive_quantity.",".$cbo_uom.",".$txt_roll.",".$txt_cone.",".$txt_dia.",".$order_no_id.",".$cbo_status.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')"; 
		//echo "INSERT INTO sub_material_dtls (".$field_array2.") VALUES ".$data_array2; die;
		$rID2=sql_insert("sub_material_dtls",$field_array2,$data_array2,1);				
		if($db_type==0)
		{
			if($rID && $rID2)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$id)."**".str_replace("'",'',$id1);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$id)."**".str_replace("'",'',$id1);
			}
		}
		if($db_type==2)
		{
			if($rID && $rID2) 
			{
				oci_commit($con);
				echo "0**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$id)."**".str_replace("'",'',$id1);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$id)."**".str_replace("'",'',$id1);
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
					
		$field_array="company_id*location_id*party_id*chalan_no*subcon_date*updated_by*update_date";
		$data_array="".$cbo_company_name."*".$cbo_location_name."*".$cbo_party_name."*".$txt_receive_challan."*".$txt_receive_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
		
		$rID=sql_update("sub_material_mst",$field_array,$data_array,"id",$update_id,0); 
		
		$field_array2="item_category_id*material_description*quantity*subcon_uom*subcon_roll*rec_cone*subcon_dia*order_id*status_active*updated_by*update_date";
		$data_array2="".$cbo_item_category."*".$txt_material_description."*".$txt_receive_quantity."*".$cbo_uom."*".$txt_roll."*".$txt_cone."*".$txt_dia."*".$order_no_id."*".$cbo_status."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";  
					
		$rID2=sql_update("sub_material_dtls",$field_array2,$data_array2,"id",$update_id2,1); //die;
		 
		if($db_type==0)
		{
			if($rID && $rID2)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$update_id)."**".str_replace("'",'',$update_id2);	
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		if($db_type==2)
		{
			if($rID && $rID2)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$update_id)."**".str_replace("'",'',$update_id2);	
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$txt_receive_no)."**".str_replace("'",'',$update_id)."**".str_replace("'",'',$update_id2);
			}
		}
		disconnect($con);
	}
	else if ($operation==2)   // delete
	{
		$con = connect();
		
		if($db_type==0)
			{
				mysql_query("BEGIN");
			}
		 
		if ( $delete_master_info==1 )
		{
			$field_array="status_active*is_deleted*updated_by*update_date";
			$data_array="0*1*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
			$rID=sql_update("sub_material_mst",$field_array,$data_array,"id",$update_id,0);  
			$rID=sql_update("sub_material_dtls",$field_array,$data_array,"mst_id",$update_id,1);  
			 	
		}
		if($db_type==0)
		{
			if($rID)
			{
				mysql_query("COMMIT");  
				echo "2**";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		if($db_type==2)
		{
			if($rID)
			{
				echo "2**";
			}
			else
			{
				echo "10**";
			}
		}
		disconnect($con); 
	}
}

if ($action=="receive_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode,'','');
	?>
	<script>
		function js_set_value(id)
		{ 
			$("#hidden_mst_id").val(id);
			document.getElementById('selected_job').value=id;
			parent.emailwindow.hide();
		}		
	</script>
	</head>
	<body>
        <div align="center" style="width:100%;" >
            <form name="searchreceivefrm_1"  id="searchreceivefrm_1" autocomplete="off">
                <table width="650" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                    <thead>                	 
                        <th width="140">Company Name</th>
                        <th width="140">Party Name</th>
                        <th width="80">Receive ID</th>
                        <th width="200">Date Range</th>
                        <th><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:70px;" /></th>           
                    </thead>
                    <tbody>
                        <tr>
                            <td> <input type="hidden" id="selected_job"><? $data=explode("_",$data); ?>  <!--  echo $data;-->
								<? 
									echo create_drop_down( "cbo_company_name", 140, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select Company --", $data[0], "load_drop_down( 'sub_contract_material_receive_controller', this.value, 'load_drop_down_buyer_pop', 'buyer_td' );"); ?>
                            </td>
                            <td id="buyer_td">
								<? 
									echo create_drop_down( "cbo_party_name", 140, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data[0]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --", $data[2], "" ); 
                                ?>
                            </td>
                            <td>
                                <input type="text" name="txt_search_common" id="txt_search_common" class="text_boxes_numeric" style="width:75px" />
                            </td>
                            <td align="center">
                                <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:80px">
                                <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:80px">
                            </td> 
                            <td align="center">
                                <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('cbo_party_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_search_common').value, 'create_receive_search_list_view', 'search_div', 'sub_contract_material_receive_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:70px;" /></td>
                        </tr>
                        <tr>
                            <td colspan="5" align="center" height="40" valign="middle">
								<? echo load_month_buttons(1);  ?>
                                <input type="hidden" name="hidden_mst_id" id="hidden_mst_id" class="datepicker" style="width:70px">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" align="center" valign="top" id=""><div id="search_div"></div></td>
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

if($action=="create_receive_search_list_view")
{
	$data=explode('_',$data);
	if ($data[0]!=0) $company=" and company_id='$data[0]'"; else { echo "Please Select Company First."; die; }
	if ($data[1]!=0) $buyer=" and party_id='$data[1]'"; else { echo "Please Select Buyer First."; die; }
	if ($data[2]!="" &&  $data[3]!="") $recieve_date = "and subcon_date between '".change_date_format($data[2], "mm-dd-yyyy", "/",1)."' and '".change_date_format($data[3], "mm-dd-yyyy", "/",1)."'"; else $recieve_date ="";
	if ($data[4]!='') $rec_id_cond=" and prefix_no_num='$data[4]'"; else $rec_id_cond="";
	
	$party_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$comp=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$arr=array (2=>$party_arr,5=>$item_category);
	
	if($db_type==0)
	{
		$year_cond= "year(insert_date)as year";
	}
	else if($db_type==2)
	{
		$year_cond= "TO_CHAR(insert_date,'YYYY') as year";
	}
	 
	$sql= "select id, sys_no, prefix_no_num, $year_cond, location_id, party_id, subcon_date, chalan_no, remarks, status_active from sub_material_mst where trans_type=1 and status_active=1 $recieve_date $company $buyer $rec_id_cond order by id DESC ";
		 
	echo  create_list_view("list_view", "Receive No,Year,Party Name,Challan No,Receive Date", "70,70,120,110,100","650","250",0, $sql , "js_set_value", "id", "", 1, "0,company_id,party_id,party_id,0", $arr , "prefix_no_num,year,party_id,chalan_no,subcon_date", "sub_contract_material_receive_controller","",'0,0,0,0,3') ;
	exit();
}

if ($action=="load_php_data_to_form")
{
	$nameArray=sql_select( "select id,sys_no,company_id,location_id,party_id,subcon_date,chalan_no,status_active from  sub_material_mst where id='$data'" ); 
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_receive_no').value 		= '".$row[csf("sys_no")]."';\n";
		echo "document.getElementById('cbo_company_name').value 	= '".$row[csf("company_id")]."';\n";
		echo "$('#cbo_company_name').attr('disabled','true')".";\n"; 
		echo "load_drop_down( 'requires/sub_contract_material_receive_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_location', 'location_td' );\n"; 		echo "document.getElementById('cbo_location_name').value	= '".$row[csf("location_id")]."';\n";  
		echo "load_drop_down( 'requires/sub_contract_material_receive_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_buyer', 'buyer_td' );\n";
		echo "document.getElementById('cbo_party_name').value		= '".$row[csf("party_id")]."';\n"; 
		echo "document.getElementById('txt_receive_challan').value	= '".$row[csf("chalan_no")]."';\n"; 
		echo "document.getElementById('txt_receive_date').value 	= '".change_date_format($row[csf("subcon_date")])."';\n";  
	    echo "document.getElementById('update_id').value            = '".$row[csf("id")]."';\n";
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_material_receive',1);\n";
	}
	exit();
}

if ($action=="load_php_data_to_form_dtls")
{
	$nameArray=sql_select( "select a.id, a.mst_id, a.item_category_id, a.material_description, a.quantity, a.subcon_uom, a.subcon_roll, a.rec_cone,a.subcon_dia, a.order_id, a.status_active, b.order_no, b.id as update_id2 from sub_material_dtls a,subcon_ord_dtls b where a.order_id=b.id and a.id='$data'" );
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('cbo_item_category').value		= '".$row[csf("item_category_id")]."';\n"; 
		echo "document.getElementById('txt_material_description').value	= '".$row[csf("material_description")]."';\n";  
		echo "document.getElementById('txt_receive_quantity').value		= '".$row[csf("quantity")]."';\n";  
		echo "document.getElementById('cbo_uom').value		 			= '".$row[csf("subcon_uom")]."';\n";
		echo "document.getElementById('txt_roll').value		 			= '".$row[csf("subcon_roll")]."';\n";
		echo "document.getElementById('txt_cone').value		 			= '".$row[csf("rec_cone")]."';\n";
		echo "document.getElementById('txt_dia').value		 			= '".$row[csf("subcon_dia")]."';\n";
		echo "document.getElementById('txt_order_no').value		 		= '".$row[csf("order_no")]."';\n";  
		echo "document.getElementById('cbo_status').value				= '".$row[csf("status_active")]."';\n"; 
		
		echo "document.getElementById('update_id').value            	= '".$row[csf("mst_id")]."';\n";
		echo "document.getElementById('update_id2').value            	= '".$row[csf("id")]."';\n";
		echo "document.getElementById('order_no_id').value				= '".$row[csf("order_id")]."';\n"; 
		echo "change_uom('".$row[csf("item_category_id")]."');\n";
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_material_receive',1);\n";	
	}
	exit();	
}

if($action=="subcontract_receive_dtls_list_view")
{	
	$sql = "select a.id, a.mst_id, a.item_category_id, a.material_description, a.quantity, a.subcon_uom, a.subcon_roll, a.subcon_dia, a.status_active, b.order_no from sub_material_dtls a,subcon_ord_dtls b where a.order_id=b.id and a.status_active<>3 and a.mst_id='$data'"; 
		
	$arr=array(1=>$item_category,4=>$unit_of_measurement,7=>$row_status);
	echo  create_list_view("list_view", "Order No,Item Catg,Material Description,Receive Qty,UOM,Roll,Dia,Status", "120,150,220,80,80,80,80","950","250",0, $sql, "get_php_form_data", "id", "'load_php_data_to_form_dtls'", 1, "0,item_category_id,0,0,subcon_uom,0,0,status_active",$arr,"order_no,item_category_id,material_description,quantity,subcon_uom,subcon_roll,subcon_dia,status_active", "requires/sub_contract_material_receive_controller","","0,0,0,0,0,0,0");
	/*$sql = "select a.id,a.mst_id,a.item_category_id,a.material_description,a.quantity,a.subcon_uom,a.status_active,b.order_no from sub_material_dtls a,subcon_ord_dtls b where a.order_id=b.id and a.status_active=2 and a.mst_id='$data'"; */
	exit();
}

if ($action=="job_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode,'','');
	?>
	<script>
		function js_set_value(id)
		{ 
			document.getElementById('selected_order').value=id;
			parent.emailwindow.hide();
		}
		function set_caption(id)
		{
			if(id==1)  document.getElementById('search_by_td_up').innerHTML='Enter Order No';
			if(id==2)  document.getElementById('search_by_td_up').innerHTML='Enter Job No';
		}			
	</script>
	</head>
	<body>
        <div align="center" style="width:100%;" >
            <form name="searchjobfrm_1"  id="searchjobfrm_1" autocomplete="off">
                <table width="730" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
                    <thead>                	 
                        <th width="140">Company Name</th>
                        <th width="140">Party Name</th>
                        <th width="170">Date Range</th>
                        <th width="100">Search By</th>
                        <th width="100" id="search_by_td_up">Select Job/Order</th>
                        <th><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:70px;" /></th>           
                    </thead>
                    <tbody>
                        <tr>
                            <td> <input type="hidden" id="selected_order">  
								<?   
									$data=explode("_",$data);
									echo create_drop_down( "cbo_company_name", 140, "select id,company_name from lib_company comp where status_active =1 and is_deleted=0 $company_cond order by company_name","id,company_name",1, "-- Select Company --", $data[1],"",1 );
                                ?>
                            </td>
                            <td id="buyer_td">
								<? echo create_drop_down( "cbo_party_name", 140, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data[1]' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Party --",$data[3], "","" );   	 
								?>
                            </td>
                            <td align="center">
                                <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:60px">
                                <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:60px">
                            </td> 
                            <td >
							<?
								$sarch_by_arr=array(1=>"Order No",2=>"Job No"); 
								echo create_drop_down( "cbo_search_by", 100,$sarch_by_arr,"", 1, "-Select Search-", 0,"set_caption(this.value)");
                            ?>
                            </td>
                            <td align="center" id="search_by_td">
                                <input type="text" name="txt_search_common" id="txt_search_common" class="text_boxes" style="width:100px" autocomplete=off />
                            </td>
                            <td align="center">
                                <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('cbo_party_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_search_common').value, 'create_job_search_list_view', 'search_div', 'sub_contract_material_receive_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:70px;" />
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" align="center" height="40" valign="middle">
								<? echo load_month_buttons(1);  ?>
                                <input type="hidden" name="hidden_mst_id" id="hidden_mst_id" class="datepicker" style="width:70px">
                            </td>
                        </tr>
                        
                    </tbody>
                </table> 
                <br>
                <div id="search_div"></div>   
            </form>
        </div>
	</body>           
	<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if($action=="create_job_search_list_view")
{	
	$data=explode('_',$data);
	$sarch_by=str_replace("'","",$data[4]);
	$txt_search_common=trim(str_replace("'","",$data[5]));
	if($sarch_by==1) $search=" and b.order_no='$txt_search_common'"; else if($sarch_by==2) $search="and a.job_no_prefix_num='$txt_search_common'"; else $search="";
	if ($data[0]!=0) $company=" and company_id='$data[0]'"; else  $company="";
	if ($data[1]!=0) $buyer=" and party_id='$data[1]'"; else $buyer="";
	if ($data[2]!="" &&  $data[3]!="") $order_rcv_date = "and b.order_rcv_date between '".change_date_format($data[2], "yyyy-mm-dd", "-")."' and '".change_date_format($data[3], "yyyy-mm-dd", "-")."'"; else $order_rcv_date ="";
	
	$comp=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$arr=array (3=>$comp);
	if($db_type==0)
	{
		$sql= "select a.id, b.id as ord_id, a.subcon_job, a.job_no_prefix_num, year(a.insert_date)as year, a.company_id, a.location_id, a.party_id, a.status_active, b.id, b.order_no, b.order_rcv_date, b.delivery_date, b.status_active from subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst and a.status_active=1 and b.status_active=1 $order_rcv_date $company $buyer $search order by a.id DESC";
	}
	else if($db_type==2)
	{
		$sql= "select a.id, b.id as ord_id, a.subcon_job, a.job_no_prefix_num, TO_CHAR(a.insert_date,'YYYY') as year, a.company_id, a.location_id, a.party_id, a.status_active, b.id, b.order_no, b.order_rcv_date, b.delivery_date, b.status_active from subcon_ord_mst a, subcon_ord_dtls b where a.subcon_job=b.job_no_mst and a.status_active=1 and b.status_active=1 $order_rcv_date $company $buyer $search order by a.id DESC";
	}
	//echo $sql;die;
	echo  create_list_view("list_view", "Job No,Year,Order No,Company,Ord Receive Date,Delivery Date","70,80,150,150,100","730","250",0,$sql, "js_set_value","ord_id","",1,"0,0,0,company_id,0,0",$arr,"job_no_prefix_num,year,order_no,company_id,order_rcv_date,delivery_date", "",'','0,0,0,0,3,3') ;
	exit();
} 

if($action=="load_php_data_to_form_dtls_order")
{
	$nameArray=sql_select( "select id,order_no from subcon_ord_dtls where id='$data'" );
	foreach ($nameArray as $row)
	{	
		echo "document.getElementById('txt_order_no').value	= '".$row[csf("order_no")]."';\n"; 
		echo "document.getElementById('order_no_id').value	= '".$row[csf("id")]."';\n"; 
	}
	exit();
}
?>