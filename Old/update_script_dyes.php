<?
include('includes/common.php');
$sql=sql_select("select a.prod_id,(sum(case when a.transaction_type in(1,4) then a.cons_quantity else 0 end) - sum(case when a.transaction_type in(2,3) then a.cons_quantity else 0 end)) as balance_stock, b.current_stock from inv_transaction a, product_details_master b where a.prod_id=b.id and a.status_active=1 and a.item_category in (5,6,7) and a.prod_id>0 and a.id<=2300 group by a.prod_id,b.current_stock");
$prod_id_arr=array();
foreach($sql as $row)
{
  //if(number_format($row[csf('current_stock')],2)!=number_format($row[csf('balance_stock')],2)) 	
   $prod_id_arr[$row[csf('prod_id')]]=$row[csf('prod_id')];
	
}
//print_r($prod_id_arr);die;	
$sql_trans=sql_select("SELECT 
prod_id,
sum(case when transaction_type in(1,4) then cons_quantity else 0 end) - sum(case when transaction_type in(2,3) then cons_quantity else 0 end) as balance_stock ,
sum(case when transaction_type in(1,4) then cons_amount  else 0 end ) as receive_amunt,
sum(case when transaction_type in(1,4) then cons_quantity else 0 end) as receive_qty
from inv_transaction
where status_active=1 and is_deleted=0 and item_category in(13) and prod_id>=2300
group by prod_id");

$update_field="current_stock";
foreach($sql_trans as $row)
{
	
	$update_id_arr[]=$row[csf('prod_id')];
	$update_data_arr[$row[csf('prod_id')]]=explode("*",("".$row[csf('balance_stock')].""));
}
$upsubDtlsID=bulk_update_sql_statement("product_details_master","id",$update_field,$update_data_arr,$update_id_arr);
echo $upsubDtlsID."<br/><br/>";

/* *current_stock*stock_value
$update_case="update  inv_transaction set cons_rate= case prod_id ";
$update_field="avg_rate_per_unit";
foreach($sql_trans as $row)
{
	$update_id_arr[]=$row[csf('prod_id')];
	$update_data_arr[$row[csf('prod_id')]]=explode("*",(number_format($row[csf('order_rate')],8)));
	$update_case.="     when ".$row[csf('prod_id')]." then ".number_format($row[csf('order_rate')],8)."";
}
$update_case.=" end ";
$update_case.="  where transaction_type=2 and item_category in(5,6,7) and status_active=1 and is_deleted=0 and prod_id in (".implode(",",$update_id_arr).")";

echo $update_case;

$con = connect();
// ==============================for production hour ===========================================================================================
  // for hour test=============================================================================================================================
  	$i=0; $flag=1;
	//$sql_time=sql_select("select id,production_hour,production_date from pro_gar_prod_gross_mst");
	$sql_time=sql_select("select id,production_hour_prev as production_hour,production_date from pro_garments_production_mst where production_type in(5)");//1,5,7,8,9
	$update_field="production_hour";
	foreach($sql_time as $time_r)
	{
		$i++;
		$time_hour=explode(".",$time_r[csf("production_hour")]) ;
		$time_date=$time_r[csf("production_date")] ;
		if($time_hour[1]=="") $time_min="00";  
		else 
		{
			$time_min=".".$time_hour[1];
			$time_min=($time_min*60);
		}
		
		if($time_hour[0]>23)
		{
			$actual_time="23:".$time_min.":00";
		}
		else
		{
			$actual_time=$time_hour[0].":".$time_min.":00";
		}
		
		$update_id_arr[]=$time_r[csf("id")];
		$update_data_arr[$time_r[csf("id")]]=explode("*",("'".$actual_time."'"));
		
		if($i>9999)
		{
			$upsubDtlsID=bulk_update_sql_statement("pro_garments_production_mst","id",$update_field,$update_data_arr,$update_id_arr);
			//echo $upsubDtlsID;
			$rID=execute_query($upsubDtlsID);

			if($flag==1)
			{
				if($rID) {$flag=1;} else {$flag=0;}
			}
			if($flag==0) {echo $upsubDtlsID;die;}
			unset($update_id_arr);
			unset($update_data_arr);
			$i=0;
		}
		
	}
	
	$upsubDtlsID=bulk_update_sql_statement("pro_garments_production_mst","id",$update_field,$update_data_arr,$update_id_arr);
	
	$rID=execute_query($upsubDtlsID);
	/*if($flag==1)
	{
		if($rID) $flag=1; else $flag=0;
	}
	
	if($flag==1)
	{
		oci_commit($con); 
		echo "Success";
	}
	else
	{
		oci_rollback($con);
		echo "Failed";
	}*/
	
	//if($rID) echo "Success"; else {echo "Failed";echo $upsubDtlsID;die;}
	
	//die;
	/*$upsubDtlsID=bulk_update_sql_statement("pro_garments_production_mst","id",$update_field,$update_data_arr,$update_id_arr);
	echo $upsubDtlsID."<br/><br/>";	*/
	
	/*$sql_time=sql_select("select id,hour,production_date from subcon_gmts_prod_dtls");
	$update_field="hour2";
	foreach($sql_time as $time_r)
	{
		$time_hour=explode(".",$time_r[csf("hour")]) ;
		$time_date=$time_r[csf("production_date")] ;
		if($time_hour[1]=="") $time_min="00";  
		else 
		{
			$time_min=".".$time_hour[1];
			$time_min=($time_min*60);
		}
		
		if($db_type==0)
		{
			$actual_time=$time_hour[0].":".$time_min.":00";
			$update_id_arr[]=$time_r[csf("id")];
			$update_data_arr[$time_r[csf("id")]]=explode("*",("'".$actual_time."'"));
		}
		else
		{
			$actual_time=$time_date." ".$time_hour[0].":".$time_min.":00";  
			$update_id_arr[]=$time_r[csf("id")];  
			$update_data_arr[$time_r[csf("id")]]=explode("*",("to_date('".$actual_time."','DD MONTH YYYY HH24:MI:SS')"));
		}
		
		//$update_data_arr[$time_r[csf("id")]]=explode("*",("to_date('".$actual_time."','DD MONTH YYYY HH24:MI:SS')"));
	}

	$upsubDtlsID=bulk_update_sql_statement("subcon_gmts_prod_dtls","id",$update_field,$update_data_arr,$update_id_arr);
	echo $upsubDtlsID."<br/><br/>";	
*/