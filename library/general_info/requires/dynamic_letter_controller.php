<?php
/********************************* Comments *************************
*	Purpose			: 	This Controller is for Dynamic Letter
*	Functionality	:	
*	JS Functions	:
*	Created by		:	Md. Nuruzzaman 
*	Creation date 	: 	05-10-2015
*	Updated by 		: 		
*	Update date		: 		   
*	QC Performed BY	:		
*	QC Date			:	
*	Comments		:
*********************************************************************/

header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');
include('../../../includes/array_function.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	//echo $cbo_letter_type."==".$txt_letter_body ; die;
	
	$txt_letter_body=str_replace("****", "?", $txt_letter_body);
	$txt_letter_body=str_replace("**", "&", $txt_letter_body);
	
	if ($operation==0)  // Insert Here
	{
		if (is_duplicate_field( "letter_type", "dynamic_letter", "letter_type=$cbo_letter_type and is_deleted=0" ) == 1)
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
			//id, letter_type, letter_body, status_active, is_deleted, inserted_by, insert_date, updated_by, update_date
			//cbo_letter_type,txt_letter_body
			$id=return_next_id( "id", "dynamic_letter", 1 );
			$field_array="id,letter_type,letter_body,inserted_by,insert_date";
			$data_array="(".$id.",".$cbo_letter_type.",'".$txt_letter_body."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

			$flag=1;
			$rID=sql_insert("dynamic_letter",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0;
			//=================================================================================
			if($db_type==0)
			{
				if($flag==1)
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
				if($flag==1)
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
		if (is_duplicate_field( "letter_type", "dynamic_letter", "letter_type=$cbo_letter_type and id!=$update_id and is_deleted=0" ) == 1)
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
			$field_array="letter_type*letter_body*updated_by*update_date";
			$data_array="".$cbo_letter_type."*'".$txt_letter_body."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			$flag==1;
			$rID=sql_update("dynamic_letter",$field_array,$data_array,"id","".$update_id."",1);
			if($rID) $flag=1; else $flag=0;
			//=======================================================================================================
		
			if($db_type==0)
			{
				if($flag==1 )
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
			  if($flag==1 )
				{
					oci_commit($con);  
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
		$rID=sql_update("dynamic_letter",$field_array,$data_array,"id","".$update_id."",1);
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
		{	if($rID )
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
?>