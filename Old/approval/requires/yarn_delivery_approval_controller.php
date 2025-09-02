<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
extract($_REQUEST);
$permission=$_SESSION['page_permission'];

include('../../includes/common.php');

$user_id=$_SESSION['logic_erp']['user_id'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
$menu_id=$_SESSION['menu_id'];

if($db_type==0)
{
	$select_year="year";
	$year_format="";
	$group_concat="group_concat";
}
else if ($db_type==2)
{
	$select_year="to_char";
	$year_format=",'YYYY'";
	$group_concat="wm_concat";
}

$company_arr=return_library_array( "select id, company_short_name from lib_company",'id','company_short_name');
$kniting_company_arr=return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0 $company_cod order by company_name","id","company_name");

$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier", "id", "supplier_name"  );
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
$user_arr=return_library_array( "select id, user_name from user_passwd", "id", "user_name"  );
$buyer_short_arr=return_library_array( "select id, short_name from lib_buyer", "id", "short_name"  );



if($action=="report_generate")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$sequence_no='';
	$company_name=str_replace("'","",$cbo_company_name);
	$cbo_issue_purpose=str_replace("'","",$cbo_issue_purpose);
	
	/*if(str_replace("'","",$txt_req_no)!="")
	{
		if (str_replace("'","",$txt_req_id)!="")
		{
			 $txt_req_no=" and b.id in ($txt_req_id)"; 
		}
		else
		{
			$txt_req_no=" and b.requisition_no in ($txt_req_no)"; 
		}
	}
	else
	{
		$txt_req_no="";
	}*/
	
	if($cbo_issue_purpose!=0)
	{
		$txt_req_no="and a.issue_purpose=$cbo_issue_purpose";
	}
	else
	{
		$txt_req_no="";
	}
	
	
	
	$date_cond='';
	if(str_replace("'","",$txt_date)!="")
	{
		if(str_replace("'","",$cbo_get_upto)==1) $date_cond=" and a.issue_date>$txt_date";
		else if(str_replace("'","",$cbo_get_upto)==2) $date_cond=" and a.issue_date<=$txt_date";
		else if(str_replace("'","",$cbo_get_upto)==3) $date_cond=" and a.issue_date=$txt_date";
		else $date_cond='';
	}

	$approval_type=str_replace("'","",$cbo_approval_type);
	//$user_id=3;
	//$dealing_merchant_array = return_library_array("select id, team_member_name from lib_mkt_team_member_info","id","team_member_name");
	//$job_dealing_merchant_array = return_library_array("select job_no, dealing_marchant from wo_po_details_master","job_no","dealing_marchant");
	$sql_job=sql_select("select b.id,a.buyer_name,a.job_no_prefix_num, a.job_no from wo_po_details_master a,  wo_po_break_down b where a.job_no=b.job_no_mst");
	foreach($sql_job as $row)
	{
		$buyer_po_arr[$row[csf("id")]]['buyer_name']=$row[csf("buyer_name")];
		$buyer_po_arr[$row[csf("id")]]['job_no_prefix_num']=$row[csf("job_no")];
	}
	
	
	

	
	$user_sequence_no=return_field_value("sequence_no","electronic_approval_setup","page_id=$menu_id and user_id=$user_id and is_deleted=0");
	$min_sequence_no=return_field_value("min(sequence_no)","electronic_approval_setup","page_id=$menu_id and is_deleted=0");
	
	if($user_sequence_no=="")
	{
		echo "<font style='color:#F00; font-size:14px; font-weight:bold'>You Have No Authority To Sign Yarn Delivery Approval.</font>";
		die;
	}
	
	if($approval_type==0)
	{
		$sequence_no=return_field_value("max(sequence_no)","electronic_approval_setup","page_id=$menu_id and sequence_no<$user_sequence_no and bypass=2 and is_deleted=0");
		
		if($user_sequence_no==$min_sequence_no)
		{
			if($db_type==0)
			{
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis,a.knit_dye_source, a.issue_date, a.knit_dye_company, '0' as approval_id,  group_concat(distinct(case when a.issue_basis=3 then  b.requisition_no end )) as requisition_no, group_concat(distinct(case when a.issue_basis=1 then  a.booking_no end )) as booking_no,group_concat(distinct c.po_breakdown_id) as po_breakdown_id, a.is_approved  from  inv_issue_master a, inv_transaction b left join order_wise_pro_details c on b.id=c.trans_id where a.id=b.mst_id  and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.entry_form=3 and a.is_approved=0 and a.ready_to_approve=1  $txt_req_no $date_cond  group by a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id,a.insert_date, a.issue_purpose, a.issue_basis,a.knit_dye_source, a.issue_date, a.knit_dye_company, a.is_approved";
			}
			else if($db_type==2)
			{
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis,a.knit_dye_source, a.issue_date, a.knit_dye_company, '0' as approval_id, LISTAGG(CAST( (case when a.issue_basis=3 then  b.requisition_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.requisition_no) as requisition_no, LISTAGG(CAST( (case when a.issue_basis=1 then  a.booking_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.booking_no) as booking_no, LISTAGG(CAST( c.po_breakdown_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY c.po_breakdown_id) as po_breakdown_id, a.is_approved  from  inv_issue_master a, inv_transaction b left join order_wise_pro_details c on b.id=c.trans_id where a.id=b.mst_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.entry_form=3 and a.is_approved=0 and a.ready_to_approve=1  $txt_req_no $date_cond  
				group by a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id,a.insert_date, a.issue_purpose, a.issue_basis,a.knit_dye_source, a.issue_date, a.knit_dye_company, a.is_approved";
			}

			
		}
		else if($sequence_no=="")
		{
			if($quotation_id_app_byuser!="") $quotation_id_cond=" and a.id not in($quotation_id_app_byuser)";
			else if($quotation_id!="") $quotation_id_cond.=" or (a.id in($quotation_id))";
			else $quotation_id_cond="";
			
			if($db_type==0)
			{
				
				
				$sequence_no_by=return_field_value("group_concat(sequence_no)","electronic_approval_setup","page_id=$menu_id and sequence_no<$user_sequence_no and bypass=1 and is_deleted=0");
				$quotation_id=return_field_value("group_concat(distinct(mst_id)) as quotation_id","inv_issue_master a, approval_history b","a.id=b.mst_id and a.company_id=$company_name and a.item_category=1  and b.sequence_no in ($sequence_no_by) and b.entry_form=14 and b.current_approval_status=1","quotation_id");
				
				
				$quotation_id_app_byuser=return_field_value("group_concat(distinct(mst_id)) as quotation_id","inv_issue_master a, approval_history b","a.id=b.mst_id and a.company_id=$company_name and a.item_category=1  and b.sequence_no=$user_sequence_no and b.entry_form=14 and b.current_approval_status=1","quotation_id");
				
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date, a.knit_dye_company,a.knit_dye_source, '0' as approval_id,  group_concat(distinct(case when a.issue_basis=3 then  b.requisition_no end )) as requisition_no, group_concat(distinct(case when a.issue_basis=1 then  a.booking_no end )) as booking_no,group_concat(distinct c.po_breakdown_id) as po_breakdown_id , a.is_approved  from  inv_issue_master a, inv_transaction b left join order_wise_pro_details c on b.id=c.trans_id where a.id=b.mst_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.entry_form=3 and a.is_approved=$approval_type and a.ready_to_approve=1  $txt_req_no $date_cond $quotation_id_cond  group by a.id,a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id,a.insert_date,a.issue_purpose, a.issue_basis, a.issue_date, a.knit_dye_company,a.knit_dye_source, a.is_approved";

				
			}
			else if($db_type==2)
			{
				$sequence_no_by=return_field_value("LISTAGG(CAST( sequence_no  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY sequence_no) as sequence_no ","electronic_approval_setup","page_id=$menu_id and sequence_no<$user_sequence_no and bypass=1 and is_deleted=0","sequence_no");
				
				$quotation_id=return_field_value("LISTAGG(CAST( mst_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY mst_id) as quotation_id","inv_issue_master a, approval_history b","a.id=b.mst_id and a.company_id=$company_name and a.item_category=1  and b.sequence_no in ($sequence_no_by) and b.entry_form=14 and b.current_approval_status=1","quotation_id");
				
				$quotation_id_app_byuser=return_field_value("LISTAGG(CAST( mst_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY mst_id) as quotation_id","inv_issue_master a, approval_history b","a.id=b.mst_id and a.company_id=$company_name and a.item_category=1  and b.sequence_no=$user_sequence_no and b.entry_form=14 and b.current_approval_status=1","quotation_id");
				$quotation_id_app_byuser=implode(",",array_unique(explode(",",$quotation_id_app_byuser)));
				
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date, a.knit_dye_company,a.knit_dye_source, '0' as approval_id, LISTAGG(CAST( (case when a.issue_basis=3 then  b.requisition_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.requisition_no) as requisition_no, LISTAGG(CAST( (case when a.issue_basis=1 then  a.booking_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.booking_no) as booking_no, LISTAGG(CAST( c.po_breakdown_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY c.po_breakdown_id) as po_breakdown_id , a.is_approved  from  inv_issue_master a, inv_transaction b left join order_wise_pro_details c on b.id=c.trans_id where a.id=b.mst_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.entry_form=3 and a.is_approved=$approval_type and a.ready_to_approve=1  $txt_req_no $date_cond $quotation_id_cond  group by a.id,a.issue_number_prefix_num, a.issue_number,a.challan_no, a.company_id,a.insert_date,a.issue_purpose, a.issue_basis, a.issue_date, a.knit_dye_company,a.knit_dye_source, a.is_approved";
				
			}
			
		}
		else
		{
			$user_sequence_no=$user_sequence_no-1;
			
			if($sequence_no==$user_sequence_no) $sequence_no_by_pass='';
			else
			{
				if($db_type==0)
				{
					$sequence_no_by_pass=return_field_value("group_concat(sequence_no)","electronic_approval_setup","page_id=$menu_id and sequence_no between $sequence_no and $user_sequence_no and bypass=1 and is_deleted=0");
				}
				else
				{
					$sequence_no_by_pass=return_field_value("LISTAGG(CAST( sequence_no  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY sequence_no) as sequence_no","electronic_approval_setup","page_id=$menu_id and sequence_no between $sequence_no and $user_sequence_no and bypass=1 and is_deleted=0","sequence_no");	
				}
			}
			
			if($sequence_no_by_pass=="") $sequence_no_cond=" and c.sequence_no='$sequence_no'";
			else $sequence_no_cond=" and (c.sequence_no='$sequence_no' or c.sequence_no in ($sequence_no_by_pass))";
			
			if($db_type==0)
			{
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date, ,a.challan_no,a.knit_dye_company,a.knit_dye_source, group_concat(distinct c.id) as approval_id,  group_concat(distinct(case when a.issue_basis=3 then  b.requisition_no end ) ) as requisition_no, group_concat(distinct(case when a.issue_basis=1 then  a.booking_no end )) as booking_no, group_concat(distinct d.po_breakdown_id) as po_breakdown_id , a.is_approved   from  inv_issue_master a,  approval_history c, inv_transaction b left join order_wise_pro_details d on b.id=d.trans_id   where a.id=b.mst_id and a.id=c.mst_id  and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and c.entry_form=14 and a.is_approved=1 and a.ready_to_approve=1 $txt_req_no $date_cond $sequence_no_cond 
			group by a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, a.insert_date, a.issue_purpose, a.issue_basis, a.issue_date, ,a.challan_no,a.knit_dye_company,a.knit_dye_source, a.is_approved
			order by a.insert_date desc";
			}
			else if($db_type==2)
			{
				$sql="select a.id,  a.issue_number_prefix_num, a.issue_number, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date, ,a.challan_no,a.knit_dye_company,a.knit_dye_source,   LISTAGG(CAST( c.id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY c.id) as approval_id, LISTAGG(CAST( (case when a.issue_basis=3 then  b.requisition_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.requisition_no) as requisition_no, LISTAGG(CAST( (case when a.issue_basis=1 then  a.booking_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.booking_no) as booking_no, LISTAGG(CAST( d.po_breakdown_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY d.po_breakdown_id) as po_breakdown_id , a.is_approved   from  inv_issue_master a,  approval_history c, inv_transaction b left join order_wise_pro_details d on b.id=d.trans_id    where a.id=b.mst_id and a.id=c.mst_id and b.id=d.trans_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and c.entry_form=14 and a.is_approved=1 and a.ready_to_approve=1 $txt_req_no $date_cond $sequence_no_cond 
			group by a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, a.insert_date, a.issue_purpose, a.issue_basis, a.issue_date, ,a.challan_no,a.knit_dye_company,a.knit_dye_source, a.is_approved
			order by a.insert_date desc";
			}
				
		}
	}
	else
	{
		//LISTAGG(CAST( a.lc_sc_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.lc_sc_id) as lc_id
		$sequence_no_cond=" and c.sequence_no='$user_sequence_no'";
		if($db_type==0)
		{
			$sql="select a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date,a.challan_no,a.knit_dye_source, a.knit_dye_company, group_concat(distinct c.id) as approval_id,  $group_concat(distinct(case when a.issue_basis=3 then  b.requisition_no end ) ) as requisition_no, $group_concat( distinct(case when a.issue_basis=1 then  a.booking_no end )) as booking_no,$group_concat(distinct d.po_breakdown_id) as po_breakdown_id , a.is_approved   from  inv_issue_master a,  approval_history c, inv_transaction b  left join order_wise_pro_details d on b.id=d.trans_id  where a.id=b.mst_id and a.id=c.mst_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.is_approved=1  and c.entry_form=14 and a.ready_to_approve=1 $txt_req_no $date_cond $sequence_no_cond 
		group by a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, a.insert_date, a.issue_purpose, a.issue_basis, a.issue_date, a.challan_no,a.knit_dye_company,a.knit_dye_source, a.is_approved
		order by a.insert_date desc";
		}
		else if($db_type==2)
		{
			$sql="select a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, $select_year(a.insert_date $year_format) as year,  a.issue_purpose, a.issue_basis, a.issue_date,a.challan_no,a.knit_dye_source, a.knit_dye_company, LISTAGG(CAST( c.id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY c.id) as approval_id, LISTAGG(CAST( (case when a.issue_basis=3 then  b.requisition_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.requisition_no) as requisition_no, LISTAGG(CAST( (case when a.issue_basis=1 then  a.booking_no end )  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY a.booking_no) as booking_no, LISTAGG(CAST( d.po_breakdown_id  AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY d.po_breakdown_id) as po_breakdown_id , a.is_approved   from  inv_issue_master a,  approval_history c, inv_transaction b  left join order_wise_pro_details d on b.id=d.trans_id  where a.id=b.mst_id and a.id=c.mst_id and a.company_id=$company_name  and a.is_deleted=0 and a.status_active=1 and b.status_active=1 and b.is_deleted=0 and a.is_approved=1  and c.entry_form=14 and a.ready_to_approve=1 $txt_req_no $date_cond $sequence_no_cond 
		group by a.id, a.issue_number_prefix_num, a.issue_number, a.company_id, a.insert_date, a.issue_purpose, a.issue_basis, a.issue_date, a.challan_no,a.knit_dye_company,a.knit_dye_source, a.is_approved
		order by a.insert_date desc";
		}
	}

	//echo $sql;
	
			//$buyer_po_id=return_field_value("$group_concat(b.id) as po_id","wo_po_details_master a,  wo_po_break_down b","a.job_no=b.job_no_mst and a.buyer_name='$cbo_buyer_name' and a.status_active=1","po_id");

	
	?>
    <form name="requisitionApproval_2" id="requisitionApproval_2">
        <fieldset style="width:1180px; margin-top:10px">
        <legend>Yarn Delivery Approval</legend>	
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1170" class="rpt_table" >
                <thead>
                	<th width="50"></th>
                    <th width="40">SL</th>
                    <th width="70">System No</th>
                    <th width="100">Challan No</th>
                    <th width="80">Year</th>
                    <th width="100">Issue purpuse.</th>
                    <th width="100">Issue Date</th>
                    <th width="180">Issue to</th>
                    <th width="100">Basis</th>
                    <th width="110">Requisition No</th>
                    <th width="100">Buyer</th>
                    <th >Job No</th>
                </thead>
            </table>
            <div style="width:1170px; overflow-y:scroll; max-height:330px;" id="buyer_list_view" align="center">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1152" class="rpt_table" id="tbl_list_search">
                    <tbody>
                        <?
						
                            $i=1;
                            $nameArray=sql_select( $sql );$report_title="Yarn Issue";
                            foreach ($nameArray as $row)
                            {
								$approvar_id=implode(",",array_unique(explode(",",$row[csf('approval_id')])));
								if ($i%2==0)  
									$bgcolor="#E9F3FF";
								else
									$bgcolor="#FFFFFF";
								
								$value='';
								if($approval_type==0)
								{
									$value=$row[csf('id')];
								}
								else
								{
									$app_id=return_field_value("id","approval_history","mst_id ='".$row[csf('id')]."' and entry_form='14' order by id desc");
									$value=$row[csf('id')]."**".$app_id;
								}
								//echo "select * from (select  id from approval_history where mst_id ='".$row[csf('id')]."' and entry_form='14'  order by id desc) where   rownum = 1  ";die;
								//select  max(id) from approval_history where mst_id ='".$row[csf('id')]."' and entry_form='14'  
								//var_dump( $app_id);
								
								/*if($row[csf('booking_type')]==4) 
								{
									$booking_type="Sample";
									$type=3;
								}
								else
								{
									if($row[csf('is_short')]==1) $booking_type="Short"; else $booking_type="Main"; 
									$type=$row[csf('is_short')];
								}
								
								$dealing_merchant=$dealing_merchant_array[$job_dealing_merchant_array[$row[csf('job_no')]]];*/
								
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>" align="center"> 
                                	<td width="50" align="center" valign="middle">
                                        <input type="checkbox" id="tbl_<? echo $i;?>" />
                                        <input id="booking_id_<? echo $i;?>" name="booking_id[]" type="hidden" value="<? echo $value; ?>" />
                                        <input id="booking_no_<? echo $i;?>" name="booking_no]" type="hidden" value="<? echo $row[csf('id')]; ?>" />
                                        <input id="approval_id_<? echo $i;?>" name="approval_id[]" type="hidden" value="<? echo $approvar_id; ?>" />
                                    </td>   
									<td width="40" align="center"><? echo $i; ?></td>
									<td width="70">
                                    	<p><a href='##' style='color:#000'onclick="generate_yarn_report('<? echo $row[csf('company_id')]; ?>','<? echo $row[csf('issue_number')]; ?>','<? echo $report_title; ?>','<? echo $row[csf('booking_no')]; ?>','<? echo $row[csf('is_approved')]; ?>','yarn_issue_print')">
                                        <?
                                        echo $row[csf('issue_number_prefix_num')];
										?>
                                       </a></p>
                                    </td>
                                    <td width="100" align="center"><? echo  $row[csf('challan_no')]; ?></td>
                                    
									
                                    <td width="80"><p><?  echo $row[csf('year')]; ?>&nbsp;</p></td>
									<td width="100" align="left"><p><? echo $yarn_issue_purpose[$row[csf('issue_purpose')]]; ?>&nbsp;</p></td>
                                    <td width="100" align="center"><? if($row[csf('issue_date')]!="0000-00-00") echo change_date_format($row[csf('issue_date')]); ?>&nbsp;</td>
                                    <td width="180" align="left">&nbsp;
									<?
									if($row[csf('knit_dye_source')]==1)
									{
									 echo $kniting_company_arr[$row[csf('knit_dye_company')]]; 
									}
									else if($row[csf('knit_dye_source')]==3)
									{
										echo $supplier_arr[$row[csf('knit_dye_company')]];
									}
									?>
                                    </td>
									<td align="center" width="100"><? echo $issue_basis[$row[csf('issue_basis')]]; ?>&nbsp;</td>
                                    <?
									 if($row[csf('issue_basis')]==1)
									 {
										?>
										<td width="110" ><p>
										<?
										echo $row[csf('booking_no')];
										?>
										&nbsp;</p></td>
										<?
									 }
									 else if($row[csf('issue_basis')]==3)
									 {
										?>
										<td align="center" width="110"><p>
										<?
										$req_arr=explode(",",$row[csf('requisition_no')]);
										foreach($req_arr as $req_no)
										{
											if($req_no!=0)
											{
												?>
												<a href='##' style='color:#000'onclick="generate_worder_report('<? echo $row[csf('company_id')]; ?>','<? echo $req_no; ?>')">
												<?
												echo $req_no."<br>";
												?>
												</a>
												<?
											}
										}
										?>
										 &nbsp;</p></td>
										<?
									 }
									 else
									 {
										?>
										<td align="center" width="110"> &nbsp;</p></td>
										<?
									 }
									 ?>
                                     <td width="100" align="center">
									 <?
									  $po_id_arr=array_unique(explode(",",$row[csf('po_breakdown_id')]));
									  $buyer_all="";
									  $job_all="";
									  $temp_buyer=array();
									  $temp_job=array();
									  foreach($po_id_arr as $po_id)
									  {
										  if(!in_array($buyer_po_arr[$po_id]["buyer_name"],$temp_buyer))
										  {
											  $temp_buyer[]=$buyer_po_arr[$po_id]["buyer_name"];
											  if($buyer_all!="") $buyer_all.=", ";
											  $buyer_all.=$buyer_short_arr[$buyer_po_arr[$po_id]["buyer_name"]];
										  }
										  if(!in_array($buyer_po_arr[$po_id]["job_no_prefix_num"],$temp_job))
										  {
											  $temp_job[]=$buyer_po_arr[$po_id]["job_no_prefix_num"];
											  if($job_all!="") $job_all.=", ";
											  $job_all.=$buyer_po_arr[$po_id]["job_no_prefix_num"];
										  }
									  }
										echo $buyer_all; 
									 ?>
                                     </td>
                                     <td>
									 <? 
										echo $job_all;
									 ?>
                                     </td>
								</tr>
								<?
								$i++;
							}
                        ?>
                    </tbody>
                </table>
            </div>
            <table cellspacing="0" cellpadding="0" border="0" rules="all" width="1170" class="rpt_table">
				<tfoot>
                    <td width="50" align="center" ><input type="checkbox" id="all_check" onclick="check_all('all_check')" /></td>
                    <td colspan="2" align="left"><input type="button" value="<? if($approval_type==1) echo "Un-Approve"; else echo "Approve"; ?>" class="formbutton" style="width:100px" onclick="submit_approved(<? echo $i; ?>,<? echo $approval_type; ?>)"/></td>
				</tfoot>
			</table>
        </fieldset>
    </form>         
<?
	exit();	
}


if ($action=="approve")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	//$user_id=23;
	//echo $booking_nos;die;
	$con = connect();
	if($db_type==0)
	{
		mysql_query("BEGIN");
	}
	
	$msg=''; $flag=''; $response='';
	
	$user_sequence_no=return_field_value("sequence_no","electronic_approval_setup","page_id=$menu_id and user_id=$user_id and is_deleted=0");
	$min_sequence_no=return_field_value("min(sequence_no)","electronic_approval_setup","page_id=$menu_id and is_deleted=0");
	
	if($approval_type==0)
	{
		$response=$booking_ids;
		$field_array="id, entry_form, mst_id, approved_no, sequence_no, current_approval_status, approved_by, approved_date"; 
		$id=return_next_id( "id","approval_history", 1 ) ;
		
		$max_approved_no_arr = return_library_array("select mst_id, max(approved_no) as approved_no from approval_history where mst_id in($booking_ids) and entry_form=14 group by mst_id","mst_id","approved_no");
		
		$approved_status_arr = return_library_array("select id, is_approved from inv_issue_master where id in($booking_ids)","id","is_approved");

		//$rID=sql_multirow_update("inv_issue_master","is_approved",1,"id",$booking_ids,0);
		//if($rID) $flag=1; else $flag=0;
		
		/*if($approval_ids!="")
		{
			$rIDapp=sql_multirow_update("approval_history","current_approval_status",0,"id",$approval_ids,0);
			if($flag==1) 
			{
				if($rIDapp) $flag=1; else $flag=0; 
			} 
		}*/
		
		/*if($user_sequence_no==$min_sequence_no)
		{
			$rID=sql_multirow_update("wo_booking_mst","is_approved",1,"id",$booking_ids,0);
			if($rID) $flag=1; else $flag=0;
		}
		else
		{
			$rID=sql_multirow_update("approval_history","current_approval_status",0,"id",$approval_ids,0);
			if($rID) $flag=1; else $flag=0;
		}*/
		
		$approved_no_array=array();
		$booking_ids_all=explode(",",$booking_ids);
		$booking_nos_all=explode(",",$booking_nos);
		$book_nos='';
		
		for($i=0;$i<count($booking_nos_all);$i++)
		{
			$val=$booking_nos_all[$i];
			$booking_id=$booking_ids_all[$i];

			$approved_no=$max_approved_no_arr[$booking_id];
			$approved_status=$approved_status_arr[$booking_id];
			
			if($approved_status==0)
			{
				$approved_no=$approved_no+1;
				$approved_no_array[$val]=$approved_no;
				if($book_nos=="") $book_nos=$val; else $book_nos.=",".$val;
			}
			
			if($data_array!="") $data_array.=",";
			
			$data_array.="(".$id.",14,".$booking_id.",".$approved_no.",'".$user_sequence_no."',1,".$user_id.",'".$pc_date_time."')"; 
				
			$id=$id+1;
			
		}
		//echo $book_nos;die;
		//echo "insert into approval_history (".$field_array.") Values ".$data_array."**".$book_nos."**".$booking_nos;die;
		/*$rID2=sql_insert("approval_history",$field_array,$data_array,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		}*/ 
		
		if(count($approved_no_array)>0)
		{
			$approved_string="";
			
			foreach($approved_no_array as $key=>$value)
			{
				$approved_string.=" WHEN ".str_replace("'","",$key)." THEN $value";
			}
			
			$approved_string_mst="CASE id ".$approved_string." END";
			$approved_string_dtls="CASE mst_id ".$approved_string." END";
			//$approved_string_dtls_ppropor="CASE mst_id ".$approved_string." END";
			
			$sql_insert="insert into  inv_issue_master_history(id,approve_no,issue_id,issue_number_prefix,issue_number_prefix_num,issue_number,issue_basis,issue_purpose,entry_form,item_category,company_id,location_id,supplier_id,store_id,buyer_id,buyer_job_no,style_ref,booking_id,booking_no,req_no,batch_no,issue_date,sample_type,knit_dye_source,knit_dye_company,challan_no,loan_party,lap_dip_no,gate_pass_no,item_color,color_range,remarks,received_id,received_mrr_no,other_party,order_id,is_approved,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted) 
				select	
				'', $approved_string_mst, id,issue_number_prefix,issue_number_prefix_num,issue_number,issue_basis,issue_purpose,entry_form,item_category,company_id,location_id,supplier_id,store_id,buyer_id,buyer_job_no,style_ref,booking_id,booking_no,req_no,batch_no,issue_date,sample_type,knit_dye_source,knit_dye_company,challan_no,loan_party,lap_dip_no,gate_pass_no,item_color,color_range,remarks,received_id,received_mrr_no,other_party,order_id,is_approved,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted from  inv_issue_master where id in ($book_nos)";
			//echo $sql_insert;die;		
			/*$rID3=execute_query($sql_insert,0);
			if($flag==1) 
			{
				if($rID3) $flag=1; else $flag=0; 
			}*/ 
			
			$sql_insert_dtls="insert into  inv_transaction_history (id, approve_no, transaction_id, mst_id, requisition_no, receive_basis,pi_wo_batch_no,company_id,supplier_id,prod_id,product_code,item_category,
transaction_type,transaction_date,store_id,order_id,brand_id,order_uom,order_qnty,order_rate,order_ile,order_ile_cost,
order_amount,cons_uom,cons_quantity,return_qnty,cons_reject_qnty,cons_rate,cons_ile,cons_ile_cost,cons_amount,balance_qnty,
balance_amount,floor_id,machine_id,machine_category,no_of_bags,cone_per_bag,weight_per_bag,weight_per_cone,room,rack,self,bin_box,
expire_date,dyeing_sub_process,issue_challan_no,remarks,batch_lot,location_id,department_id,section_id,job_no,dyeing_color_id,inserted_by,
insert_date,updated_by,update_date,status_active,is_deleted) 
				select	
				'', $approved_string_dtls, id, mst_id, requisition_no, receive_basis,pi_wo_batch_no,company_id,supplier_id,prod_id,product_code,item_category,transaction_type,transaction_date,store_id,
order_id,brand_id,order_uom,order_qnty,order_rate,order_ile,order_ile_cost,order_amount,cons_uom,cons_quantity,return_qnty,cons_reject_qnty,cons_rate,
cons_ile,cons_ile_cost,cons_amount,balance_qnty,balance_amount,floor_id,machine_id,machine_category,no_of_bags,cone_per_bag,weight_per_bag,weight_per_cone,
room,rack,self,bin_box,expire_date,dyeing_sub_process,issue_challan_no,remarks,batch_lot,location_id,department_id,section_id,job_no,dyeing_color_id,
inserted_by,insert_date,updated_by,update_date,status_active,is_deleted   from inv_transaction where mst_id in ($book_nos) and transaction_type=2  and status_active=1";
			//echo $sql_insert_dtls;die;		
/*			$rID4=execute_query($sql_insert_dtls,1);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			}
*/			
			
			$trans_id=return_field_value("$group_concat(distinct id) as id"," inv_transaction","mst_id in($book_nos) and transaction_type=2 and status_active=1","id");

			
			$sql_insert_dtls_propor="insert into  order_wise_pro_detail_history (id,approve_no, proportionate_id,trans_id,trans_type,entry_form,dtls_id,po_breakdown_id,prod_id,color_id,quantity,issue_purpose,returnable_qnty,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted) 
				select	
				'', 1, id,trans_id,trans_type,entry_form,dtls_id,po_breakdown_id,prod_id,color_id,quantity,issue_purpose,returnable_qnty,inserted_by,insert_date,updated_by,update_date,status_active,is_deleted  from order_wise_pro_details where trans_id in ($trans_id)";
			//echo $sql_insert_dtls_propor;die;	
			$rID=sql_multirow_update("inv_issue_master","is_approved",1,"id",$booking_ids,1);
			if($rID) $flag=1; else $flag=0;
			if($approval_ids!="")
			{
				$rIDapp=sql_multirow_update("approval_history","current_approval_status",0,"id",$approval_ids,1);
				if($flag==1) 
				{
					if($rIDapp) $flag=1; else $flag=0; 
				} 
			}
			$rID2=sql_insert("approval_history",$field_array,$data_array,1);
			//echo $rID2;return;
			if($flag==1) 
			{
				if($rID2) $flag=1; else $flag=0; 
			}
			$rID3=execute_query($sql_insert,1);
			if($flag==1) 
			{
				if($rID3) $flag=1; else $flag=0; 
			}
			
			$rID4=execute_query($sql_insert_dtls,1);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			}
				
			$rID5=execute_query($sql_insert_dtls_propor,1);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			}
			//echo $flag;die;	
		}
			//echo $sql_insert_dtls_propor;die;
		//echo $flag;die;
		if($flag==1) $msg='19'; else $msg='21';
	}
	else
	{
		//echo($booking_ids);die;
		$booking_ids_all=explode(",",$booking_ids);
		
		$booking_ids=''; $app_ids='';
		
		foreach($booking_ids_all as $value)
		{
			$data = explode('**',$value);
			$booking_id=$data[0];
			$app_id=$data[1];
			
			if($booking_ids=='') $booking_ids=$booking_id; else $booking_ids.=",".$booking_id;
			if($app_ids=='') $app_ids=$app_id; else $app_ids.=",".$app_id;
		}
		$data=$user_id."*'".$pc_date_time."'";
		$rID=sql_multirow_update("inv_issue_master","is_approved",0,"id",$booking_ids,1);
		if($rID) $flag=1; else $flag=0;
		
		$rID2=sql_multirow_update("approval_history","current_approval_status",0,"id",$approval_ids,1);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} 
		
		$rID3=sql_multirow_update("approval_history","un_approved_by*un_approved_date",$data,"id",$app_ids,1);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		}
		
		$response=$booking_ids;
		if($flag==1) $msg='20'; else $msg='22';
	}
	
	if($db_type==0)
	{ 
		if($flag==1)
		{
			mysql_query("COMMIT");  
			echo $msg."**".$response;
		}
		else
		{
			mysql_query("ROLLBACK"); 
			echo $msg."**".$response;
		}
	}
	//release lock table   oci_commit($con); oci_rollback($con); 
	if($db_type==2 || $db_type==1 )
	{
		if($flag==1)
		{
			oci_commit($con);  
			echo $msg."**".$response;
		}
		else
		{
			oci_rollback($con); 
			echo $msg."**".$response;
		}
	}
	disconnect($con);
	die;
	
}

if($action=="img")
{
	echo load_html_head_contents("Image View", "../../", 1, 1,'','','');
	extract($_REQUEST);
	
?>
	<fieldset style="width:600px; margin-left:5px">
		<div style="width:100%; word-wrap:break-word" id="scroll_body">
             <table border="0" rules="all" width="100%" cellpadding="2" cellspacing="2">
             	<tr>
					<?
					$i=0;
                    $sql="select image_location from common_photo_library where master_tble_id='$id' and form_name='quotation_entry' and file_type=1";
                    $result=sql_select($sql);
                    foreach($result as $row)
                    {
						$i++;
                    ?>
                    	<td align="center"><img width="300px" height="180px" src="../../<? echo $row[csf('image_location')];?>" /></td>
                    <?
						if($i%2==0) echo "</tr><tr>";
                    }
                    ?>
                </tr>
            </table>
        </div>	
	</fieldset>     
<?
exit();
}

if($action=="file")
{
	echo load_html_head_contents("File View", "../../", 1, 1,'','','');
	extract($_REQUEST);
	
?>
	<fieldset style="width:600px; margin-left:5px">
		<div style="width:100%; word-wrap:break-word" id="scroll_body">
             <table border="0" rules="all" width="100%" cellpadding="2" cellspacing="2">
             	<tr>
					<?
					$i=0;
                    $sql="select image_location from common_photo_library where master_tble_id='$id' and form_name='quotation_entry' and file_type=2";
                    $result=sql_select($sql);
                    foreach($result as $row)
                    {
						$i++;
                    ?>
                    	<td width="100" align="center"><a href="../../<? echo $row[csf('image_location')]; ?>"><img width="89" height="97" src="../../file_upload/blank_file.png"><br>File-<? echo $i; ?></a></td>
                    <?
						if($i%6==0) echo "</tr><tr>";
                    }
                    ?>
                </tr>
            </table>
        </div>	
	</fieldset>     
<?
exit();
}

if($action=="show_requision")
{
	extract($_REQUEST);
	echo "$rtn_no";
}



?>