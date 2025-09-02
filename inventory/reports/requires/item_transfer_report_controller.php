<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($db_type==0)
{
	$select_year="year";
	$year_con="";
}
else
{
	$select_year="to_char";
	$year_con=",'YYYY'";
}


//--------------------------------------------------------------------------------------------

$company_arr=return_library_array( "select id, company_name from lib_company where status_active=1 and is_deleted=0",'id','company_name');
$supplier_arr=return_library_array( "select id, short_name from  lib_supplier",'id','short_name');
$yarn_count_arr=return_library_array( "select id,yarn_count from lib_yarn_count where is_deleted = 0 AND status_active = 1",'id','yarn_count');





$buyer_name_arr=return_library_array( "select id, buyer_name from  lib_buyer",'id','buyer_name');
$buyer_short_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
$user_name_arr=return_library_array( "select id, user_name from  user_passwd",'id','user_name');


//report generated here--------------------//
if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	$txt_date_from=str_replace("'","",$txt_date_from);
	$txt_date_to=str_replace("'","",$txt_date_to);


	if($cbo_transfer_type==1)
	{
		$from_caption="From Company";
		$to_caption="To Company";	
	}

	if($db_type==0)
	{
		if($txt_date_from=="" || $txt_date_to=="")
		{
			$txt_date_con="";
		}
		else
		{
			$txt_date_con=" and a.transfer_date between '$txt_date_from' and '$txt_date_to'";
		}
	}
	if($db_type==2)
	{
		if($txt_date_from=="" || $txt_date_to=="")
		{
			$txt_date_con="";
		}
		else
		{
			$txt_date_con=" and a.transfer_date between '".change_date_format($txt_date_from,'dd-mm-yyyy','-',1)."' and '".change_date_format($txt_date_to,'dd-mm-yyyy','-',1)."'";
		}
	}

	$sql="select 
		a.id,a.transfer_date,a.challan_no,a.company_id,a.to_company,
		b.yarn_lot,b.transfer_qnty,b.rate_in_usd as rate,b.transfer_value_in_usd as transfer_value,b.from_prod_id,
		c.supplier_id,c.yarn_count_id,c.yarn_type,c.yarn_comp_type1st,c.yarn_comp_type2nd
	from 
		inv_item_transfer_mst a,
		inv_item_transfer_dtls b,
		product_details_master c 
	where
		a.id=b.mst_id
		and b.from_prod_id=c.id
		and a.company_id=$cbo_company_from
		and a.to_company=$cbo_company_to 
		and a.item_category=$cbo_item_cat
		and a.status_active=1 
		and a.is_deleted=0
		$txt_date_con
	";
	
	 //echo $sql;
	
	$result_array=sql_select($sql);
	foreach ($result_array as $rows)
	{ 
		$key=$rows[csf('transfer_date')].$rows[csf('yarn_lot')].$rows[csf('from_prod_id')];
		$data_arr[$key]=array(
			'transfer_date'	=>$rows[csf('transfer_date')],
			'challan_no'	=>$rows[csf('challan_no')],
			'yarn_lot'		=>$rows[csf('yarn_lot')],
			'company_id'	=>$rows[csf('company_id')],
			'to_company'	=>$rows[csf('to_company')],
			'from_prod_id'	=>$rows[csf('from_prod_id')],
			'supplier_id'	=>$rows[csf('supplier_id')],
			'yarn_count_id'	=>$rows[csf('yarn_count_id')],
			'yarn_type'		=>$rows[csf('yarn_type')],
			'composition'	=>$rows[csf('yarn_comp_type1st')]
		);
		$transfer_qnty_arr[$key]+=$rows[csf('transfer_qnty')];
		$transfer_rate_arr[$key]=$rows[csf('rate')];
		$transfer_val_arr[$key]+=$rows[csf('transfer_value')];
		
		$from_prod_id_arr[$key][]=$rows[csf('from_prod_id')];

	}
	
	//var_dump($from_prod_id_arr);
	
	
ob_start();
?>
<div style="width:1200px;">
<table width="1200" border="1" rules="all" class="rpt_table">
	<thead>
        <tr>
            <th width="35">SL</th>
            <th width="80">Transfer Date</th>
            <th width="80">Challan No.</th>
            <th width="50">Count</th>
            <th width="80">Composition</th>
            <th width="100">Type</th>
            <th width="100">Lot No.</th>
            <th width="100">Supplier</th>
            <th width="100">Quantity</th>
            <th width="60">Rate (USD)</th>
            <th width="100">Total Value (USD)</th>
            <th width="120"><? echo $from_caption;?></th>
            <th><? echo $to_caption;?></th>
        </tr>
   </thead>
</table>
		
<div style=" max-height:360px; width:1218px; overflow-y:scroll;" id="scroll_body">
    <table class="rpt_table" id="table_body" width="1200" cellpadding="0" cellspacing="0" border="1" rules="all" align="left">
      <? 
	  
	  $i=1;
	  foreach($data_arr as $key=>$rows){
		$bgcolor=($i%2==0)?"#E9F3FF":"#FFFFFF";
		?> 
        <tr bgcolor="<? echo $bgcolor;?>" id="tr_<? echo $i;?>" onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')">
        	<td align="center" width="35"><? echo $i;?></td>
        	<td width="80" align="center"><? echo change_date_format($rows['transfer_date']);?></td>
        	<td width="80"><? echo $rows['challan_no'];?></td>
        	<td width="50"><? echo $yarn_count_arr[$rows['yarn_count_id']];?></td>
        	<td width="80"><? echo $composition[$rows['composition']];?></td>
        	<td width="100"><p><? echo $yarn_type[$rows['yarn_type']];?></p></td>
        	<td width="100"><p><? echo $rows['yarn_lot'];?></p></td>
        	<td width="100"><p><? echo $supplier_arr[$rows['supplier_id']];?></p></td>
        	<td width="100" align="right"><? echo $transfer_qnty_arr[$key]; $totQty+=$transfer_qnty_arr[$key];?></td>
        	<td width="60" align="right"><? echo number_format($transfer_rate_arr[$key],2);?></td>
        	<td width="100" align="right"><? echo $amu=number_format($transfer_val_arr[$key],2); $totAmu+=$amu;?></td>
        	<td width="120"><p><? echo $company_arr[$rows['company_id']];?></p></td>
        	<td><p><? echo $company_arr[$rows['to_company']];?></p></td>
        </tr>
     <? 
	 $i++;
	 }
	 ?>
    </table>
</div>

<table class="rpt_table" width="1200" cellpadding="0" cellspacing="0" border="1" rules="all">
    <tfoot>
        <th width="35">&nbsp;</th>
        <th width="80">&nbsp;</th>
        <th width="80">&nbsp;</th>
        <th width="50">&nbsp;</th>
        <th width="80">&nbsp;</th>
        <th width="100">&nbsp;</th>
        <th width="100">&nbsp;</th>
        <th width="100">Total: </th>
        <th width="100"><? echo $totQty;?></th>
        <th width="60">&nbsp;</th>
        <th width="100"><? echo $totAmu;?></th>
        <th width="120">&nbsp;</th>
        <th>&nbsp;</th>
    </tfoot>
</table>
</div>
<?
$html=ob_get_contents();	
ob_end_clean();	
			
	foreach (glob("*.xls") as $filename) {
	@unlink($filename);
	}
	//---------end------------//
	$name=time();
	$filename=$user_id."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');	
	$is_created = fwrite($create_new_doc,$html);
	echo "$html**$filename"; 
	exit();
	
}
disconnect($con);
?>

