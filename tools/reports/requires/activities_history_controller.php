<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------------------------------
$menu_library=return_library_array( "select m_menu_id, menu_name from  main_menu", "m_menu_id", "menu_name"  );
$query_type=array(0=>"New Insert",1=>"Update/Edit",2=>"Delete");

if ($action=="report_generate_login_history")  // Item Description wise Search
{
	
	
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));

	/*$user_name=str_replace("'","",$cbo_user_name);
	$cbo_menu_name=str_replace("'","",$cbo_menu_name);
	$cbo_module_name=str_replace("'","",$cbo_module_name);
	$cbo_search=str_replace("'","",$cbo_search);
	$search_value=str_replace("'","",$search_value);*/
	$date_from=str_replace("'","",$txt_date_from);
	$date_to=str_replace("'","",$txt_date_to);
	
	//echo change_date_format($date_from,'yyyy-mm-dd');	die;
		
		
		if($db_type==2)
		{
			echo "ssssss";
			if( $date_from==0 && $date_to==0 ) $log_date=""; else $log_date= "   entry_date between '".change_date_format($date_from,'','',1)."' and '".change_date_format($date_to,'','',1)."'";
		}
		else
		{
			echo "ddddddddd";
			
			if( $date_from==0 && $date_to==0 ) $log_date=""; else $log_date= "   entry_date between '".$date_from."' and '".$date_to."'";
	
		}
		die;
	if($user_name==0)
		$user_cond="";
	else
		$user_cond=" and user_id=$user_name";
		
	if($cbo_search==0)
		$search_cond="";
	else if($cbo_search==1)
		$search_cond=" and query_type like '%$cbo_search%'";
	else if($cbo_search==2)
		$search_cond=" and query_type like '%$cbo_search%'";
	else if($cbo_search==3)
		$search_cond=" and query_type like '%$cbo_search%'";
	if ($cbo_module_name==0)
		$module_name="";
	else
		$module_name=" and module_name=$cbo_module_name";
	
	if ($cbo_menu_name==0)
		$menu_name="";
	else
		$menu_name="  and form_name=$cbo_menu_name";
	 
	
	//echo $user_name;die;
	ob_start();	
	
	?>
      <div style="width:990px;">
   	  <table width="990" cellspacing="0" cellpadding="0" border="0" rules="all" >
            <tr class="form_caption">
                <td colspan="11" align="center" style="border:none;font-size:16px; font-weight:bold"> <? echo $report_title; ?></td>
            </tr>
     </table>
     <table cellspacing="0" cellpadding="0" border="1" rules="all" width="990" class="rpt_table" >
        <thead>
            <th width="30">SL</th>
            <th width="80">receive_date</th>
            <th width="80">buyer_name</th>
            <th width="80">recv_number</th>
            <th width="80">booking_no</th>
            <th width="80">receive_basis</th>
            
            <th width="80">barcode_no</th>
            <th width="80">roll_no</th>
            <th width="80">qc_pass_qty</th>
            <th width="80">product_name_details</th>
            <th width="80">job_no_mst</th>
            
            <th width="80">po_number</th>
            <th width="80">supplier_name</th>
        </thead>
     </table>
     <div style="width:1010px; overflow-y:scroll; max-height:350px;font-size:12px; overflow-x:hidden;" id="scroll_body">
     <table cellspacing="0" cellpadding="0" border="1" rules="all" width="990" class="rpt_table" id="table_body" >
	<? 
		/*SELECT a.receive_date, f.buyer_name, a.recv_number, a.booking_no, a.receive_basis, c.barcode_no, c.roll_no, sum(c.qnty) as qc_pass_qty, d.product_name_details, e.job_no_mst, e.po_number, g.supplier_name
FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c, product_details_master d, wo_po_break_down e, lib_buyer f, lib_supplier g
WHERE a.receive_date between '2015-06-01' and '2015-06-30' and a.buyer_id=f.id  and a.knitting_company=g.id and a.entry_form=2 and a.item_category=13 and a.id=b.mst_id and a.id=c.mst_id and b.id=c.dtls_id and c.entry_form=1 and b.prod_id=d.id and c.po_breakdown_id=e.id and d.item_category_id=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and e.status_active=1 and e.is_deleted=0 
group by a.receive_date, f.buyer_name, a.recv_number, a.booking_no, a.receive_basis, c.barcode_no, c.roll_no, d.product_name_details, e.job_no_mst, e.po_number, g.supplier_name*/
		
		//$user_data="select session_id,entry_time,entry_date,query_details,module_name,form_name,query_type from activities_history where $log_date $module_name $menu_name $user_cond   $search_cond";
		
		$user_data="SELECT a.receive_date, f.buyer_name, a.recv_number, a.booking_no, a.receive_basis, c.barcode_no, c.roll_no, sum(c.qnty) as qc_pass_qty, d.product_name_details, e.job_no_mst, e.po_number, g.supplier_name
FROM inv_receive_master a, pro_grey_prod_entry_dtls b, pro_roll_details c, product_details_master d, wo_po_break_down e, lib_buyer f, lib_supplier g
WHERE a.receive_date between $date_from and $date_to and a.buyer_id=f.id  and a.knitting_company=g.id and a.entry_form=2 and a.item_category=13 and a.id=b.mst_id and a.id=c.mst_id and b.id=c.dtls_id and c.entry_form=1 and b.prod_id=d.id and c.po_breakdown_id=e.id and d.item_category_id=13 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and e.status_active=1 and e.is_deleted=0 
group by a.receive_date, f.buyer_name, a.recv_number, a.booking_no, a.receive_basis, c.barcode_no, c.roll_no, d.product_name_details, e.job_no_mst, e.po_number, g.supplier_name";
		
		
		echo $user_data; die;
		
		$nameArray=sql_select( $user_data );
		$i=1; $log_status_arr=array( 0=>"success", 1=>"pc ip fail", 2=>"password" , 3=>"user", 4=>"proxy");
		foreach($nameArray as $row)
		{
	if ($i%2==0)  
                $bgcolor="#E9F3FF";
            else
                $bgcolor="#FFFFFF";
     ?>
        <tr bgcolor="<? echo $bgcolor; ?>"  onclick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
           <td width="30"><? echo $i;?></td>
           <td width="80" align="center"><p><? echo $row[csf('session_id')]; ?></p></td>
           <td width="80"><p><? echo ($row[csf('entry_date')] == '0000-00-00' || $row[csf('entry_date')] == '' ? '' : change_date_format($row[csf('entry_date')]));?></p></td>
           <td width="80"><p><? echo $row[csf('entry_time')];?></p></td>
           <td width="80"><p><? echo $menu_library[$row[csf('form_name')]];?></p></td>
           <td width="80"><p><? echo $query_type[$row[csf('query_type')]];?></p></td>
           <td width=""><p><? echo decrypt($row[csf('query_details')])?></p></td>
        </tr>
        <?
		$i++;
		}
		?>
    </table>
    </div>
    
<?

	echo "$total_data**$filename";

	exit();
}

?>