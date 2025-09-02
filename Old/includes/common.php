<?php
date_default_timezone_set("Asia/Dhaka");
$db_type=0; //$db_type=(0=Mysql,1=mssql,2=oracle);
require_once('db_functions_mysql.php');
 //require_once('db_functions_mssql.php');
 // require_once('db_functions_oracle.php');
include('common_functions.php');
include('array_function.php');
 
 	/*$pc_time= add_time(date("H:i:s",time()),360);  
	$pc_date_time = date("Y-m-d H:i:s",strtotime(add_time(date("H:i:s",time()),360)));
	$pc_date = date("Y-m-d",strtotime(add_time(date("H:i:s",time()),360)));*/
	
	

	$pc_time= date("H:i:s",time());  
	 
	if($db_type==0) $pc_date_time = date("Y-m-d H:i:s",time()); 
	else $pc_date_time = date("d-M-Y h:i:s",time()); 
	
	if($db_type==0) $pc_date = date("Y-m-d",time());
	else $pc_date = date("d-M-Y",time());
/*

/// template_id 	template_name 	buyer_id 	bank_id 	report_id 	format_id 	bank_specific 	buyer_specific 	status_active
$nameArray=sql_select( "select template_id,buyer_id,bank_id,report_id,format_id,bank_specific,buyer_specific from  lib_report_template where status_active=1 and template_id=0" );
foreach ( $nameArray as $result )
{
	if ($result[csf("buyer_specific")]!=0)
	{
		$lib_report_template_array[$result[csf("report_id")]][$result[csf("buyer_id")]]=$result[csf("format_id")];
	}
	else if ($result[csf("bank_specific")]!=0)
	{
		$lib_report_template_array[$result[csf("report_id")]][$result[csf("bank_id")]]=$result[csf("format_id")];
	}
	else $lib_report_template_array[$result[csf("report_id")]][0]=$result[csf("format_id")];
}
 */
 
?>