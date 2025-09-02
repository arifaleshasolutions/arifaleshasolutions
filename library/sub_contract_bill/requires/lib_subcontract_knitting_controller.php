<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
/*
$pc_time= add_time(date("H:i:s",time()),360);  
$pc_date = date("Y-m-d",strtotime(add_time(date("H:i:s",time()),360)));*/
extract($_REQUEST);

if ($action=="load_drop_down_buyer_name")
{
	echo create_drop_down( "cbo_buyer_id", 171, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id  and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (2,3)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "","","","","","",4 ); 
	exit();
}

if ($action=="list_container_subcont")
{
	 //$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	 $buyer_arr=return_library_array("select id, buyer_name from lib_buyer",'id','buyer_name');
	// $arr=array (0=>$buyer_arr,1=>$body_part,5=>$unit_of_measurement,7=>$row_status);
	$arr=array (0=>$buyer_arr,1=>$body_part,6=>$unit_of_measurement,8=>$row_status);
	/*echo  create_list_view ( "list_view", "Buyer Name,Body Part,Construction & Composition,GSM,Yarn Description,UOM,Customer Rate,Status", "150,120,180,60,150,70,100,60","980","220",1, "select id, body_part, const_comp, gsm, yarn_description, uom_id, status_active, customer_rate, buyer_id from lib_subcon_charge where is_deleted=0 and rate_type_id=2 order by id DESC", "get_php_form_data", "id","'load_php_data_to_form'", 1, "buyer_id,body_part,0,0,0,uom_id,0,status_active", $arr , "buyer_id,body_part,const_comp,gsm,yarn_description,uom_id,customer_rate,status_active", "../sub_contract_bill/requires/lib_subcontract_knitting_controller", 'setFilterGrid("list_view",-1);','0,0,0,0,0,0,2,0' ) ;	*/
	 
	 echo  create_list_view ( "list_view", "Buyer Name,Body Part,Construction & Composition,GSM,Yarn Description,In House Rate,UOM,Customer Rate,Status", "150,120,180,60,60,150,70,100,60","1040","220",1, "select id, body_part, const_comp, gsm, yarn_description, uom_id, status_active, customer_rate, buyer_id,in_house_rate from lib_subcon_charge where  is_deleted=0 and rate_type_id=2 order by id desc", "get_php_form_data", "id","'load_php_data_to_form'", 1, "buyer_id,body_part,0,0,0,0,uom_id,0,status_active", $arr , "buyer_id,body_part,const_comp,gsm,yarn_description,in_house_rate,uom_id,customer_rate,status_active", "../sub_contract_bill/requires/lib_subcontract_knitting_controller", 'setFilterGrid("list_view",-1);','0,0,0,0,0,2,0,0,0' ) ;   
}

if ($action=="load_php_data_to_form")
{
	$nameArray=sql_select( "select id, comapny_id, body_part, const_comp, gsm, yarn_description, in_house_rate, uom_id, status_active, customer_rate, buyer_id from lib_subcon_charge where id='$data' " );
	foreach ($nameArray as $inf) 
	{
		echo "document.getElementById('cbo_company_name').value 				= '".$inf[csf("comapny_id")]."';\n";  
		echo "document.getElementById('cbo_body_part').value 					= '".$inf[csf("body_part")]."';\n";      
		echo "document.getElementById('text_construction_composition').value  	= '".$inf[csf("const_comp")]."';\n"; 
		echo "document.getElementById('text_gsm').value  						= '".$inf[csf("gsm")]."';\n";
		echo "document.getElementById('text_yarn_description').value  			= '".$inf[csf("yarn_description")]."';\n"; 
		echo "document.getElementById('text_inhouse_rate').value  				= '".$inf[csf("in_house_rate")]."';\n"; 
		echo "document.getElementById('cbo_uom').value  						= '".$inf[csf("uom_id")]."';\n"; 
		echo "document.getElementById('cbo_status').value  						= '".$inf[csf("status_active")]."';\n"; 
		echo "document.getElementById('txt_customer_rate').value  				= '".$inf[csf("customer_rate")]."';\n"; 
		echo "load_drop_down( 'requires/lib_subcontract_knitting_controller', document.getElementById('cbo_company_name').value, 'load_drop_down_buyer_name', 'buyer_td' );\n";
		echo "document.getElementById('cbo_buyer_id').value  					= '".$inf[csf("buyer_id")]."';\n"; 
		
		echo "document.getElementById('update_id').value  						= '".$inf[csf("id")]."';\n"; 
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_lib_subcontract_knitting',1);\n";  
	}
}

//$production_process=array(1=>"Cutting",2=>"Knitting",3=>"Dyeing",4=>"Finishing",5=>"Sewing",6=>"Fabric Printing",7=>"Washing",8=>"Printing",9=>"Embroidery");

if ($action=="save_update_delete")
{
	$date= date('Y-m-d');
	if ($operation==0)  // Insert Here
	{
			$con = connect();
			if($db_type==0)
			{
				mysql_query("BEGIN");
			}
			$id=return_next_id( "id", "lib_subcon_charge", 1 ) ; 
			$field_array="id, comapny_id, body_part, const_comp, gsm, yarn_description, uom_id, in_house_rate, customer_rate, buyer_id, inserted_by, insert_date, status_active, is_deleted, rate_type_id";
			$data_array="(".$id.",".trim($cbo_company_name).",".trim($cbo_body_part).",".trim($text_construction_composition).",".trim($text_gsm).",".trim($text_yarn_description).",".trim($cbo_uom).",".trim($text_inhouse_rate).",".$txt_customer_rate.",".$cbo_buyer_id.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".trim($cbo_status).",'0','2')";
			//echo "INSERT INTO lib_subcon_charge (".$field_array.") VALUES ".$data_array; die;
			$rID=sql_insert("lib_subcon_charge",$field_array,$data_array,1);
			//echo $rID; die;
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
	else if ($operation==1)   // Update Here
	{
			$con = connect();
			if($db_type==0)
			{
				mysql_query("BEGIN");
			}
			$id=str_replace("'",'',$update_id);
			$field_array="comapny_id*body_part*const_comp*gsm*yarn_description*uom_id*in_house_rate*customer_rate*buyer_id*updated_by*update_date*status_active*is_deleted";
			$data_array="".trim($cbo_company_name)."*".trim($cbo_body_part)."*".trim($text_construction_composition)."*".trim($text_gsm)."*".trim($text_yarn_description)."*".trim($cbo_uom)."*".trim($text_inhouse_rate)."*".trim($txt_customer_rate)."*".trim($cbo_buyer_id)."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".trim($cbo_status)."*0";
			
			$rID=sql_update("lib_subcon_charge",$field_array,$data_array,"id","".$update_id."",1);
			//echo $rID; die; 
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
	else if ($operation==2)   // Update Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array="updated_by*update_date*status_active*is_deleted";
		$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*'0'*'1'";
		
		$rID=sql_delete("lib_subcon_charge",$field_array,$data_array,"id","".$update_id."",1);
		
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "2**".$rID;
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

?>
        
