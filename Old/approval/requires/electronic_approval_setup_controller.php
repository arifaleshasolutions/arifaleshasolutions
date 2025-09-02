
<?php

header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$user_id=$_SESSION['logic_erp']['user_id'];


$act=explode("**",$action);
if($act[0]=="quot_popup")
{
	
//$designation_arr=sql_select("select custom_designation from lib_designation");	
?>
<script>
var uidselected="<? echo trim($act[1]); ?>";
var uddselected="<? echo trim($act[2]); ?>";
var trselected="<? echo trim($act[3]); ?>";
  function js_set_value(id)
  {
	  document.getElementById('selected_id').value=id;
	  parent.emailwindow.hide();
  }
</script>
<input type="hidden" name="selected_id" id="selected_id" />
<?	
	
echo load_html_head_contents("Popup Info","../../",1, 1,'',1,'');

$sql="select id,user_name,user_full_name,designation from user_passwd where valid=1";

//$sql="select id,user_name,user_full_name,(select custom_designation from lib_designation) from user_passwd where valid=1";

	$designation_arr=return_library_array("select id,custom_designation from lib_designation","id","custom_designation");
	//print_r($designation_arr); die;
	$arr=array(2=>$designation_arr);
	echo  create_list_view("list_view", "User Name,Full Name,Designation", "150,170,130","580","360",0, $sql , "js_set_value", "id,user_name,user_full_name,designation", "", 0, "0,0,designation", $arr , "user_name,user_full_name,designation",1,'setFilterGrid("list_view",-1);','0,0,0','') ;
	
	?>
    
<script>

if(uidselected!=''){
var xx=trselected.split(',');	
var xx0=uidselected.split(',');	
var xx1=uddselected.split('*');	

for(i=0; i< xx.length; i++){
	js_set_value(xx[i],xx0[i]+'__'+xx1[i]);	
	}

}
</script>  
         
<?
	exit();	

}// end action quot_popup

if($action=="save_update_delete")
{

	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	if( $operation==0 ) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN");}
		
		//echo $txt_id_card_no;die;
		
		for($i=1; $i <= $torow; $i++)
			{
			$cbo_Report_id=str_replace("'","",$cbo_Report_id);
			$userid=${"userid_" . $i};
			
			 $duplicate=is_duplicate_field("user_id","electronic_approval_setup","page_id=$cbo_Report_id and user_id=$userid and is_deleted=0");
			  if($duplicate==1)
			  {
				  echo "11**This supplier is exist for same item of this requisition.";
				  exit;
			  }
			}
	
		
		if(str_replace("'","",$update_id)=="")
		{
		$mst_id= return_next_id("id","electronic_approval_setup",1);
		for($i=1; $i <= $torow; $i++)
			{
			
			$cbo_Report_id=str_replace("'","",$cbo_Report_id);
			
			$userid=${"userid_" . $i};
			$txtcanbypass=${"txtcanbypass_" . $i};
			$txtsequenceno=${"txtsequenceno_" . $i};
			
			$field_array_mst="id, page_id,entry_form,user_id,bypass, sequence_no, approved_by, approved_date,is_deleted";
			if($i!=1)$data_array_mst.=",";
			$data_array_mst.="(".$mst_id.",".$cbo_Report_id.",".$cbo_tag_report.",".$userid.",".$txtcanbypass.",".$txtsequenceno.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',0)";
			$mst_id++;
			
			}// end for loop
			//echo "insert into electronic_approval_setup (".$field_array_mst.") values ".$data_array_mst;die;
			$rID=sql_insert("electronic_approval_setup",$field_array_mst,$data_array_mst,1);
			//echo $rID;die;
			
		}
		
		
		if($db_type==0)
		{
			if($rID)
			{
			mysql_query("COMMIT");  
			echo "0**".str_replace("'",'',$id);
			}
			else
			{
			mysql_query("ROLLBACK"); 
			echo "10**".str_replace("'",'',$id);
			}
		}
		if($db_type==2)
		{
			if($rID)
			{
			oci_commit($con);
			echo "0**".str_replace("'",'',$id);
			}
			else
			{
			oci_rollback($con);
			echo "10**".str_replace("'",'',$id);
			}
		}
		
		
	}

	else if ($operation==1)   // Update Here=============================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		if(trim(str_replace("'","",$updateid_1))!="")
		{
			
				/*$cbo_Report_id=str_replace("'","",$cbo_Report_id);
				$field_array="updated_by*update_date*is_deleted";
				$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*1";
				//$rID=sql_update("electronic_approval_setup",$field_array,$data_array,"page_id","".$cbo_Report_id."",1);*/
				$cbo_Report_id=str_replace("'","",$cbo_Report_id);
				$field_array1="updated_by*update_date*is_deleted";
				$data_array1="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*1";
		}
				$mst_id= return_next_id("id","electronic_approval_setup",1);
				$field_array_up="page_id*entry_form*user_id*bypass*sequence_no*updated_by*update_date*is_deleted";
				$field_array_mst="id, page_id,entry_form,user_id,bypass, sequence_no, approved_by, approved_date,is_deleted";
			for($id=1; $id <= $torow; $id++)
			{
				$updateid="updateid_" . $id;
				$userid="userid_" . $id; 
				$txtcanbypass="txtcanbypass_" . $id;
				$txtsequenceno="txtsequenceno_" . $id;
				
						
				if(str_replace("'","",$$updateid)!="")
				{
					$id_arr[]=str_replace("'","",$$updateid);
					$data_array_up[str_replace("'",'',$$updateid)] =explode("*",("".$cbo_Report_id."*".$cbo_tag_report."*".$$userid."*".$$txtcanbypass."*".$$txtsequenceno."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'*0"));
					
				}
				else
				{
					//$mst_id= return_next_id("id","electronic_approval_setup",1);
					$j=1;
					if($j!=1)$data_array_mst.=",";
					$data_array_mst.="(".$mst_id.",".$cbo_Report_id.",".$cbo_tag_report.",".$$userid.",".$$txtcanbypass.",".$$txtsequenceno.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',0)";
					$mst_id++;
					$j++;
					
				}
			}
			if(trim(str_replace("'","",$updateid_1))!="")
				{
				$rID=sql_update("electronic_approval_setup",$field_array1,$data_array1,"page_id","".$cbo_Report_id."",1);

				}
		
	$flag=0;
    $rID=execute_query(bulk_update_sql_statement("electronic_approval_setup", "id",$field_array_up,$data_array_up,$id_arr ),1);	
	if($rID) $flag=1; else $flag=0;
	
	if($data_array_mst!="")	
		{	
			//echo "insert into electronic_approval_setup($field_array_mst)values".$data_array_mst;die;
			$rID2=sql_insert("electronic_approval_setup",$field_array_mst,$data_array_mst,1);
			if($flag==1)
			{
		   if($rID2) $flag=1; else $flag=0;
		   // echo $flag;die;
			}
		}	
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$rID);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$rID);
			}
		}
		if($db_type==2)
		{
			if($flag==1)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$rID);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$rID);
			}
		}
		
		}

		/*if ($operation==2)  // Delete Here
		{ echo "";
				$con = connect();
				if($db_type==0)
				{
					mysql_query("BEGIN");
				}
				
				for($id=1; $id <= $torow; $id++)
				{
					$updateid="updateid_" . $id;
					$field_array="updated_by*update_date*is_deleted";
					$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*1";
					$rID=sql_update("electronic_approval_setup",$field_array,$data_array,"id","".$$updateid."",1);
				}
				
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
				
				if($db_type==2)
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
				disconnect($con);die;
		}*/

}// end save_update_delete;

if($action=="electronic_approval_setup_from_data")
{
	 //echo "$('#txt_emp_code').val(".$row[csf("yes")].");\n"; die;
	 
	
	//$sql="select id,page_id,user_id,bypass,sequence_no,approved_by,approved_date from electronic_approval_setup where id=$data";

echo"
	for(di=$('#evaluation_tbl tbody tr').length; di > 1;  di--){
	fn_deletebreak_down_tr(di,'evaluation_tbl' );	
	}
	";

/*$sql="select b.user_name,b.user_full_name,a.bypass,a.sequence_no,a.user_id,a.id,a.page_id,c.custom_designation
	from 
		electronic_approval_setup a,
		user_passwd b,
		lib_designation c
	where a.user_id=b.id and b.id=c.level_des and a.page_id=$data and a.is_deleted=0";	
*/
$sql="select id, bypass, sequence_no, user_id, page_id,entry_form from  electronic_approval_setup where page_id=$data and is_deleted=0";
	$res = sql_select($sql);
	
	$i=1;
	foreach($res as $row)
	{	
		
		if($i!=1){echo "add_factor_row('".($i-1)."');\n";}

		//$user_pass = return_field_value("user_name, user_full_name, designation","user_passwd","id=".$row[csf("user_id")]." ");	
		$user_pass = sql_select("select user_name, user_full_name, designation from user_passwd where id=".$row[csf("user_id")]."");	
		
		echo "$('#updateid_$i').val('".$row[csf("id")]."');\n";
		echo "$('#txtcanbypass_$i').val('".$row[csf("bypass")]."');\n";
		echo "$('#txtsequenceno_$i').val('".$row[csf("sequence_no")]."');\n";
		echo "$('#userid_$i').val('".$row[csf("user_id")]."');\n";
		echo "$('#cbo_Report_id').val('".$row[csf("page_id")]."');\n";
		echo "$('#cbo_tag_report').val('".$row[csf("entry_form")]."');\n";
		
		foreach($user_pass as $row1)
		{	
		$lib_deg = sql_select("select custom_designation from lib_designation where id=".$row1[csf("designation")]."");	
			
			echo "$('#txtfullname_$i').val('".$row1[csf("user_full_name")]."');\n"; 		
				foreach($lib_deg as $deg){echo "$('#txtdesignation_$i').val('".$deg[csf("custom_designation")]."');\n";}
			echo "$('#txtsigningauthority_$i').val('".$row1[csf("user_name")]."');\n";
		
		}
			
	$i++;
	}
		echo "set_button_status(1, permission, 'fnc_electronic_approval_setup',1);\n";
	
	exit();	
}
//--------------------------------------------------------------------------------------------
//--------------------------------------------------------------------------------------------

if($action=="create_emp_list_view")
{
	
	if($db_type==2)
	{
 $sql="select a.page_id,b.menu_name from electronic_approval_setup  a, main_menu b where b.m_menu_id=a.page_id and a.is_deleted=0 GROUP BY b.menu_name,a.page_id";	
	}
	if($db_type==0)
	{
 $sql="select a.page_id,b.menu_name from electronic_approval_setup  a, main_menu b where b.m_menu_id=a.page_id and a.is_deleted=0 GROUP BY b.menu_name ";	
	}
$arr=array(3=>$yes_no);
	
	echo  create_list_view("list_view", "Page/Report Name", "300","350","260",0, $sql, "get_php_form_data", "page_id", "'electronic_approval_setup_from_data','requires/electronic_approval_setup_controller'", 1, "0", $arr , "menu_name", "employee_info_controller",'','0') ;
}


?>
