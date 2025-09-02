<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="bank_info_list_view")
{
		$sql= "select id,bank_name,branch_name,status_active,total_account  from lib_bank where is_deleted=0 order by bank_name  ";
	    $arr=array (2=>$row_status);
	    echo  create_list_view ( "list_view", "Bank Name,Branch Name,Status,Total Account", "200,200,100","620","220",1, $sql, "get_php_form_data", "id","'load_php_data_to_form'", 1, "0,0,status_active,0", $arr , "bank_name,branch_name,status_active,total_account", "../general_info/requires/bank_info_controller", 'setFilterGrid("list_view",-1);','0,0,0,1') ;	  
}



else if ($action=="load_php_data_to_form")
{
	//echo  "select id,bank_name,branch_name,bank_code,contact_person,contact_no,swift_code,web_site,email,address,country_id,lien_bank,issusing_bank,advising_bank,	salary_bank,remark, status_active from lib_bank  where id='$data'";die;
$nameArray=sql_select( "select id,bank_name,branch_name,bank_code,contact_person,contact_no,swift_code,web_site,email,address,country_id,lien_bank,issusing_bank,advising_bank,	salary_bank,remark, status_active from lib_bank  where id='$data'" );
		foreach ($nameArray as $inf)
		{
			echo "document.getElementById('txt_bank_name').value = '".($inf[csf("bank_name")])."';\n";    
			echo "document.getElementById('txt_branch_name').value  = '".($inf[csf("branch_name")])."';\n"; 
			echo "document.getElementById('txt_bank_code').value  = '".($inf[csf("bank_code")])."';\n";
			echo "document.getElementById('txt_bank_address').value  = '".($inf[csf("address")])."';\n"; 
			echo "document.getElementById('txt_bank_email').value  = '".($inf[csf("email")])."';\n";  
			echo "document.getElementById('txt_bank_website').value  = '".($inf[csf("web_site")])."';\n"; 
			echo "document.getElementById('txt_bank_contact_person').value  = '".($inf[csf("contact_person")])."';\n"; 
			echo "document.getElementById('txt_remarks').value  = '".($inf[csf("remark")])."';\n"; 
			echo "document.getElementById('txt_bank_phone_no').value  = '".($inf[csf("contact_no")])."';\n"; 
			echo "document.getElementById('txt_swift_code').value  = '".($inf[csf("swift_code")])."';\n"; 
			echo "document.getElementById('update_id').value  = '".($inf[csf("id")])."';\n"; 
			if( $inf[csf("issusing_bank")]==1)
			{
			//echo "formObj.cb_issuing_bank.checked = '".checked."';\n";
			echo "document.getElementById('cb_issuing_bank').checked  ='".checked."';\n";
			}
			else
			{
				//echo "formObj.cb_issuing_bank.checked = '".False."';\n";
				echo "document.getElementById('cb_issuing_bank').checked  ='".False."';\n";

			}
			if( $inf[csf("lien_bank")]==1)
			{
			//echo "formObj.cb_lien_bank.checked = '".checked."';\n";
			echo "document.getElementById('cb_lien_bank').checked  ='".checked."';\n";
			}
			else
			{
				//echo "formObj.cb_lien_bank.checked = '".False."';\n";
			echo "document.getElementById('cb_lien_bank').checked  ='".False."';\n";
			}
			if( $inf[csf("advising_bank")]==1)
			{
			//echo "formObj.cb_advs_bank.checked = '".checked."';\n";
			echo "document.getElementById('cb_advs_bank').checked  ='".checked."';\n";

			}
			else
			{
				//echo "formObj.cb_advs_bank.checked = '".False."';\n";
			echo "document.getElementById('cb_advs_bank').checked  ='".False."';\n";
			}
			if( $inf[csf("salary_bank")]==1)
			{
			//echo "formObj.cb_salary_bank.checked = '".checked."';\n";
			echo "document.getElementById('cb_salary_bank').checked  ='".checked."';\n";
			}
			else
			{
				//echo "formObj.cb_salary_bank.checked = '".False."';\n";
			echo "document.getElementById('cb_salary_bank').checked  ='".False."';\n";
			}
			echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_bank_entry',1);\n"; 
			echo "show_list_view('".$inf[csf("id")]."', 'account_list_view', 'account_list_view', '../general_info/requires/bank_info_controller', 'setFilterGrid(\'list_view1\',-1)');\n";  
		}
}

else if ($action=="account_list_view")
{
	//id,account_id,account_type,account_no,currency,loan_limit,loan_type,company_name,po_status,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted
		if ($data!="")
		{
			$sql= "select id, account_id, account_type, account_no, currency, loan_limit, loan_type, company_id, po_status,status_active from lib_bank_account where account_id ='$data'  and is_deleted=0 order by id";
		}
		else
		{
			$sql= "select id, account_id, account_type, account_no, currency, loan_limit, loan_type, company_id ,status_active from lib_bank_account where is_deleted=0 order by id";
		}
		
		$company_name_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
		$arr=array (0=>$commercial_head,2=>$currency,4=>$loan_type,5=>$company_name_arr,6=>$row_status);
		echo  create_list_view ( "list_view1", "Account Type,Account No,Currency,Loan Limit,Limit Type,Company Name,Status", "120,120,70,120,80,120","780","120",1, $sql, "get_php_form_data", "id","'load_php_data_to_form_bank_acc_info'", 1, "account_type,0,currency,0,loan_type,company_id,status_active", $arr , "account_type,account_no,currency,loan_limit,loan_type,company_id,status_active", "../general_info/requires/bank_info_controller", 'setFilterGrid("list_view1",-1);' ) ;	 
}


else if ($action=="load_php_data_to_form_bank_acc_info")
{
		$nameArray=sql_select( "select id, account_id, account_type, account_no, currency, loan_limit, loan_type, company_id ,status_active from lib_bank_account where id='$data'" );
		foreach ($nameArray as $inf)
		{
			//cbo_account_type*txt_account_no*cbo_currency*txt_loan_limit*cbo_loan_type*cbo_company_name*cbo_status*update_id_dtl*update_id  
			echo "document.getElementById('cbo_account_type').value = '".($inf[csf("account_type")])."';\n";    
		    echo "document.getElementById('txt_account_no').value  = '".($inf[csf("account_no")])."';\n"; 
			echo "document.getElementById('cbo_currency').value  = '".($inf[csf("currency")])."';\n"; 
			echo "document.getElementById('txt_loan_limit').value  = '".($inf[csf("loan_limit")])."';\n";  
			echo "document.getElementById('cbo_loan_type').value  = '".($inf[csf("loan_type")])."';\n";
            echo "document.getElementById('cbo_company_name').value  = '".($inf[csf("company_id")])."';\n";  
			echo "document.getElementById('cbo_status').value  = '".($inf[csf("status_active")])."';\n";	
			echo "document.getElementById('update_id_dtl').value  = '".($inf[csf("id")])."';\n";			
			echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_bank_acc_entry',2);\n"; 
		}
}

else if ($action=="save_update_delete")
{
		$process = array( &$_POST );
		extract(check_magic_quote_gpc( $process )); 
	
		if ($operation==0)  // Insert Here
		{
				if (is_duplicate_field( "bank_name", " lib_bank", "bank_name=$txt_bank_name" ) == 1)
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
						$id=return_next_id( "id", "lib_bank", 1 ) ;
						$field_array="id,bank_name,branch_name, bank_code,contact_person,contact_no, 	swift_code,web_site,email,address,country_id,lien_bank,issusing_bank,advising_bank ,salary_bank,remark,inserted_by, insert_date,status_active, is_deleted";
						$data_array="(".$id.",".$txt_bank_name.",".$txt_branch_name.",".$txt_bank_code.",".$txt_bank_contact_person.",".$txt_bank_phone_no.",".$txt_swift_code.",".$txt_bank_website.",".$txt_bank_email.",".$txt_bank_address.",'',".$cb_lien_bank.",".$cb_issuing_bank.",".$cb_advs_bank.",".$cb_salary_bank.",".$txt_remarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',1,0)";
						
						$rID=sql_insert("lib_bank",$field_array,$data_array,1);
						//echo $rID; die;
						if($db_type==0)
						{
							if($rID )
							{
								mysql_query("COMMIT");  
								echo "0**".$rID."**".$id;
							}
							else
							{
								mysql_query("ROLLBACK"); 
								echo "10**".$rID;
							}
						}
						
						if($db_type==2 || $db_type==1 )
						{
							if($rID )
							{
								oci_commit($con);  
								echo "0**".$rID."**".$id;
							}
							else
							{
								oci_rollback($con); 
								echo "10**".$rID;
							}
						}
						disconnect($con);
						die;
				}
		}
		
		if ($operation==1)  // Update Here
		{
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				$field_array="bank_name*branch_name* bank_code*contact_person*contact_no*swift_code*web_site*email*address*country_id*lien_bank*issusing_bank*advising_bank *salary_bank*remark*updated_by*update_date*status_active* is_deleted";
				$data_array="".$txt_bank_name."*".$txt_branch_name."*".$txt_bank_code."*".$txt_bank_contact_person."*".$txt_bank_phone_no."*".$txt_swift_code."*".$txt_bank_website."*".$txt_bank_email."*".$txt_bank_address."*''*".$cb_lien_bank."*".$cb_issuing_bank."*".$cb_advs_bank."*".$cb_salary_bank."*".$txt_remarks."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*1*0";
				$rID=sql_update("lib_bank",$field_array,$data_array,"id","".$update_id."",1);
				if($db_type==0)
				{
					if($rID )
					{
						mysql_query("COMMIT");  
						echo "1**".$rID."**".str_replace("'","",$update_id);
					}
					else
					{
						mysql_query("ROLLBACK"); 
						echo "10**".$rID;
					}
				}
				
				if($db_type==2 || $db_type==1 )
				{
					if($rID )
					{
						oci_commit($con);  
						echo "1**".$rID."**".str_replace("'","",$update_id);
					}
					else
					{
						oci_rollback($con); 
						echo "10**".$rID;
					}
				}
				disconnect($con);
				die;
		}
		
		if ($operation==2)  // Delete Here
		{
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				$field_array="updated_by*update_date*status_active*is_deleted";
				$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
				$rID=sql_update("lib_bank",$field_array,$data_array,"id","".$update_id."",1);
				if($db_type==0)
				{
					if($rID )
					{
						mysql_query("COMMIT");  
						echo "2**".$rID;
					}
					else
					{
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
					else
					{
						oci_rollback($con);
						echo "10**".$rID;
					}
				}
				disconnect($con);
				die;
		}
}



else if ($action=="save_update_delete_dtl")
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
				//cbo_account_type*txt_account_no*cbo_currency*txt_loan_limit*cbo_loan_type*cbo_company_name*cbo_status*update_id_dtl*update_id
				//id,account_id,account_type,account_no,currency,loan_limit,loan_type,company_id,po_status,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted
				$id=return_next_id( "id", "lib_bank_account", 1 ) ;
				$field_array="id,account_id,account_type,account_no,currency,loan_limit,loan_type,company_id,po_status,inserted_by,insert_date,status_active,is_deleted";
				$data_array="(".$id.",".$update_id.",".$cbo_account_type.", ".$txt_account_no.",".$cbo_currency." ,".$txt_loan_limit.",".$cbo_loan_type.",".$cbo_company_name.",'',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".$cbo_status.",0)";
				$rID=sql_insert("lib_bank_account",$field_array,$data_array,0);
				$total_account=return_field_value("count(account_id)","lib_bank_account","account_id=$update_id and is_deleted=0");
				$field_array="total_account";
				$data_array="".$total_account."";
				$rID1=sql_update("lib_bank",$field_array,$data_array,"id","".$update_id."",1);
				//echo $rID; die;
				if($db_type==0)
				{
					if($rID && $rID1 )
					{
						mysql_query("COMMIT");  
						echo "0**".$rID1."**".$id;
					}
					else
					{
						mysql_query("ROLLBACK"); 
						echo "10**".$rID1;
					}
				}
				
				if($db_type==2 || $db_type==1 )
				{  
				   	if($rID && $rID1 )
					{
						oci_commit($con) ; 
						echo "0**".$rID1."**".$id;
					}
					else
					{
						oci_rollback($con); 
						echo "10**".$rID1;
					}
				}
				disconnect($con);
				die;
		}
		
		if ($operation==1)  //Update Here
		{
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				$field_array="account_id*account_type*account_no*currency*loan_limit*loan_type*company_id*po_status*updated_by*update_date*status_active*is_deleted";
				$data_array="".$update_id."*".$cbo_account_type."* ".$txt_account_no."*".$cbo_currency." *".$txt_loan_limit."*".$cbo_loan_type."*".$cbo_company_name."*''*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."*0";
				$rID=sql_update("lib_bank_account",$field_array,$data_array,"id","".$update_id_dtl."",1);
				//echo $rID; die;
				if($db_type==0)
				{
				if($rID )
				{
					mysql_query("COMMIT");  
					echo "1**".$rID;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".$rID;
				}
				}
				
				if($db_type==2 || $db_type==1 )
				{
				if($rID )
					{
						oci_commit($con) ;  
						echo "1**".$rID;
					}
				else
					{
						oci_rollback($con);
						echo "10**".$rID;
					}
				}
				disconnect($con);
				die;
		}
		
		if ($operation==2)  // Delete Here
		{
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				$field_array="updated_by*update_date*status_active*is_deleted";
				$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
				$rID=sql_update("lib_bank_account",$field_array,$data_array,"id","".$update_id_dtl."",0);
				$total_account=return_field_value("count(account_id)","lib_bank_account","account_id=$update_id and is_deleted=0");
				$field_array="total_account";
				$data_array="".$total_account."";
				$rID1=sql_update("lib_bank",$field_array,$data_array,"id","".$update_id."",1);
				if($db_type==0)
				{
				if($rID )
				{
					mysql_query("COMMIT");  
					echo "2**".$rID;
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**".$rID;
				}
				}
				
				if($db_type==2 || $db_type==1 )
				{
					if($rID )
						{
						oci_commit($con) ;  
						echo "2**".$rID;
						 }
					else
						{
						oci_rollback($con);
						echo "10**".$rID;
						}
				}
				disconnect($con);
				die;
		}
}
?>