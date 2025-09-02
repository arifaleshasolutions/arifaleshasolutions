<? 
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer ",'id','buyer_name');

$mrr_date_check="";
$select_insert_year="";
$date_ref="";
$group_concat="";
if($db_type==2 || $db_type==1)
{
	$mrr_date_check="and to_char(insert_date,'YYYY')=".date('Y',time())."";
	$select_insert_year="to_char";
	$date_ref=",'YYYY'";
	$group_concat="wm_concat";
	// LISTAGG(b.po_breakdown_id, ',') WITHIN GROUP (ORDER BY po_breakdown_id) 
}
else if ($db_type==0)
{
	$mrr_date_check="and year(insert_date)=".date('Y',time())."";
	$select_insert_year="year";
	$date_ref="";
	$group_concat="group_concat";
}

if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 135, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$data $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, "",0 );  
	exit();
	
}

if($action=="load_drop_down_buyer1")
{
	$data=explode("__",$data);
	echo create_drop_down( "cbobuyername_".$data[1], 90, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$data[0] $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, "",0 );  
	exit();
	
}

//------------------------------------------------------------------------------------------------------
if ($action=="load_drop_down_supplier")
{
	echo create_drop_down( "cbo_supplier", 170, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b, lib_supplier_tag_company c where a.id=b.supplier_id and a.id=c.supplier_id and b.party_type in(2) and c.tag_company in($data) order by a.supplier_name","id,supplier_name", 1, "-- Select --", 0, "",0 );
	exit();  	 
}


$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');


if ($action=="order_search_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);  
	$permission=$_SESSION['page_permission'];
	//echo $company;
	?>
<script>
	function js_set_value(str)
	{
		$("#hidden_tbl_id").val(str); // wo/pi id
		parent.emailwindow.hide();
	}
	var permission='<? echo $permission; ?>';
</script>
 
<div align="center" style="width:100%;" >
<form name="searchjob"  id="searchjob" autocomplete="off">
	<table width="600" cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" rules="all">
            <thead>
                <th width="140">Company</th>
                <th width="140">Buyer</th>
                <th width="50">Year</th>
                <th width="80">Job No</th>
                <th width="80">Style No</th>
                <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:85px" class="formbutton" onClick="reset_form('searchjob','search_div','','','')"  /></th>           
            </thead>
            <tbody>
                <tr>
                    <td>
					<? 
                    	echo create_drop_down( "cbo_company_name", 135, "select id,company_name from lib_company comp where status_active=1 $company_cond order by company_name","id,company_name",1, "-- Select Company --", str_replace("'","",$company), "load_drop_down( 'yarn_requisition_entry_controller', this.value, 'load_drop_down_buyer', 'buyer_td' );");
                    ?>
                    </td>
                    <td align="center" id="buyer_td">				
					<?
                    	$blank_array="select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name";
						//echo create_drop_down( "cbo_buyer_name", 130, $blank_array, 1, "-- Select Buyer --", str_replace("'","",$cbo_buyer_name), "" );
						echo create_drop_down( "cbo_buyer_name", 135, $blank_array,"id,buyer_name", 1, "-- Select Buyer --",0);
                    ?>	
                    </td> 
                    <td>
                    <?
                        $year_current=date("Y");
                        echo create_drop_down( "cbo_job_year", 60, $year,"", 1, "All",$year_current);
                    ?>
                    </td>   
                    <td align="center">
                        <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="text" name="txt_style_no" id="txt_style_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('txt_job_no').value+'_'+document.getElementById('txt_style_no').value+'_'+document.getElementById('cbo_job_year').value, 'create_job_search_list_view', 'search_div', 'yarn_requisition_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1)')" style="width:85px;" />				
                    </td>
            	</tr>
            </tbody>
        </table>  
        <br>  
        <div align="center" valign="top" id="search_div"> </div> 
        </form>
   </div>
</body>
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>

<?
}


if ($action=="create_job_search_list_view")
{
	$data=explode("_",$data);
	$cbo_company_name=str_replace("'","",$data[0]);
	$cbo_buyer_name=str_replace("'","",$data[1]);
	$txt_job_no=str_replace("'","",$data[2]);
	$txt_style_no=str_replace("'","",$data[3]);
	$cbo_job_year=str_replace("'","",$data[4]);
	
	//echo $cbo_company_name."**".$txt_style_no."**".$txt_job_no."<br>";die;
	$sql_cond="";
	if($cbo_company_name!=0) $sql_cond=" and a.company_name='$cbo_company_name'";
	if($cbo_buyer_name!=0) $sql_cond.=" and a.buyer_name='$cbo_buyer_name'";
	if($txt_job_no!="") $sql_cond.=" and a.job_no like '%$txt_job_no%'";
	if($txt_style_no!="") $sql_cond.=" and a.style_ref_no like '%$txt_style_no%'";
	
	
	if($db_type==0)
	{
		if($cbo_job_year!=0) $sql_cond.=" and year(a.insert_date)='$cbo_job_year'";
		
		$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, year(a.insert_date) as year from  wo_po_details_master a,  wo_pre_cost_fab_yarn_cost_dtls b where a.job_no=b.job_no and a.status_active=1 $sql_cond group by  a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, year(a.insert_date) order by a.job_no";
	}
	else if($db_type==2)
	{
		if($cbo_job_year!=0) $sql_cond.=" and to_char(a.insert_date,'YYYY')='$cbo_job_year'";
		
		$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, to_char(a.insert_date,'YYYY') as year from  wo_po_details_master a,  wo_pre_cost_fab_yarn_cost_dtls b where a.job_no=b.job_no and a.status_active=1 $sql_cond group by a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, to_char(a.insert_date,'YYYY') order by a.job_no";	
	}
	//echo $sql;die;
	
	?>
	<div style="width:550px;">
		<input type="hidden" id="hidden_tbl_id">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="550" class="rpt_table" >
            <thead>
                <th width="50">SL</th>
                <th width="80">Year</th>
                <th width="120">Job No</th>
                <th width="130">Buyer</th>
                <th > Style Ref.NO</th>
               
            </thead>
        </table>
        <div style="width:550px; overflow-y:scroll; max-height:250px;" id="buyer_list_view" >
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="532" class="rpt_table" id="tbl_list_search">
            <?
			 
				$i=1;
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					$po_number=implode(",",array_unique(explode(",",$selectResult[csf("po_number")])));
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>+'_'+'<? echo $selectResult[csf('job_no')]; ?>'); "> 
                    
                     <td width="50"><p> <? echo $i; ?></p></td>
                      <td width="80"  align="center"> <p><? echo $selectResult[csf('year')]; ?></p></td>	
                      <td width="120"  align="center"> <p><? echo $selectResult[csf("job_no")]; ?></p></td>	
                      <td width="130"><p><?  echo  $buyer_arr[$selectResult[csf('buyer_name')]]; ?></p></td>	
                      <td> <p><?  echo $selectResult[csf('style_ref_no')]; ?></p></td>	
                    </tr>
                <?
                	$i++;
				}
			?>
            </table>
    </div>
    </div>
	 <?	
	
}
if($action=="dtls_part_html_row")
{
	$data_ex=explode("_",$data);
	$costing_per_id_library=return_library_array( "select job_no, costing_per from wo_pre_cost_mst where job_no ='".$data_ex[1]."'", "job_no", "costing_per");
	
	//$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, a.total_set_qnty as ratio, b.plan_cut, c.count_id, c.copm_one_id, c.percent_one, c.type_id, sum(c.cons_qnty) as cons_qnty, (sum(rate)/count(rate)) as rate_ratio from  wo_po_details_master a, wo_po_break_down b, wo_pre_cost_fab_yarn_cost_dtls c where a.job_no=b.job_no_mst and a.job_no=c.job_no and a.id=$data_ex[0] and a.status_active=1 group by a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no,a.total_set_qnty,b.plan_cut,c.count_id,c.copm_one_id,c.percent_one,c.type_id";
	
	$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, a.total_set_qnty as ratio,a.job_quantity, c.count_id, c.copm_one_id, c.percent_one, c.type_id, sum(c.cons_qnty) as cons_qnty, (sum(rate)/count(rate)) as rate_ratio from  wo_po_details_master a, wo_pre_cost_fab_yarn_cost_dtls c where a.job_no=c.job_no and a.id=$data_ex[0] and a.status_active=1 group by a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no,a.total_set_qnty,a.job_quantity,c.count_id,c.copm_one_id,c.percent_one,c.type_id";
	//echo $sql;die;
	$sql_result=sql_select($sql);
	$i=$data_ex[2];
	$k=1;
	
	foreach($sql_result as $row)
	{
		$dzn_qnty=0; $cons_qnty=0; $cons_balance_qnty=0; 
		if($costing_per_id_library[$row[csf('job_no')]]==1) $dzn_qnty=12;
		else if($costing_per_id_library[$row[csf('job_no')]]==3) $dzn_qnty=12*2;
		else if($costing_per_id_library[$row[csf('job_no')]]==4) $dzn_qnty=12*3;
		else if($costing_per_id_library[$row[csf('job_no')]]==5) $dzn_qnty=12*4;
		else $dzn_qnty=1;
		
		//echo $dzn_qnty.jahid;die;
		$company_name=$row[csf("company_name")];
		
		$dzn_qnty=$dzn_qnty*$row[csf('ratio')];
		$plan_cut_qnty=$row[csf('job_quantity')]*$row[csf('ratio')];
		$cons_qnty=$plan_cut_qnty*($row[csf('cons_qnty')]/$dzn_qnty);
		?>
		<tr class="general" id="tr_<? echo $i; ?>" >
			<td align="center">
			<input type="text" name="txtjobno_<? echo $i; ?>" id="txtjobno_<? echo $i; ?>" class="text_boxes" style="width:75px;"  value="<? echo $row[csf("job_no")]; ?>" readonly />
			<input type="hidden" id="txtjobid_<? echo $i; ?>" name="txtjobid_<? echo $i; ?>" style="width:100px;" value="<? echo $row[csf("id")]; ?>">
            <input type="hidden" name="txtrowid_<? echo $i; ?>" id="txtrowid_<? echo $i; ?>" class="text_boxes" value="" style="width:70px;" />
            <input type="hidden" name="hiderow_<? echo $i; ?>" id="hiderow_<? echo $i; ?>" class="text_boxes" value="0" style="width:70px;" />
			</td>
			<td>
			<?
			//select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$data[0] $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name 
				echo create_drop_down( "cbobuyername_".$i, 90, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='".$row[csf("company_name")]."' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select --", $row[csf("buyer_name")], "",1 );
			?>
			</td>
			<td align="center"><input type="text" name="txtstyleno_<? echo $i; ?>" id="txtstyleno_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("style_ref_no")]; ?>" style="width:75px;" readonly disabled /></td>
			<td align="center"><input type="text" name="txtyarncolor[]" id="txtyarncolor_<? echo $i; ?>" class="text_boxes" onFocus="add_auto_complete( <? echo $i; ?> )" value="GREY" style="width:75px;" /></td>
			<td align="center">
			<?
				echo create_drop_down( "cbocount_".$i, 70, "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id,yarn_count",1,"-- Select --", $row[csf("count_id")], "",0,"" ); 
			?>
			</td> 
			<td align="center">
			<?  
				echo create_drop_down( "cbocompone_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("copm_one_id")], "",0,"" ); 
			?>
			</td> 
			<td><input type="text" name="txtpacent_<? echo $i; ?>" id="txtpacent_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("percent_one")]; ?>" style="width:40px;" /></td>
			<td>
			<?  
				echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "-- Select --", $row[csf("type_id")], "",0,"" ); 
			?>
			</td>
			<td>
			<? 
				echo create_drop_down( "cbouom_".$i, 60, $unit_of_measurement,"", 1, "-- Select--", 12, "",1 ); 
			?>
			</td>
			<td><input type="text" id="reqqnty_<? echo $i; ?>" name="reqqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:55px" value="<? echo number_format($cons_qnty,2,'.',''); ?>" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
			<td><input type="text" name="txtrate_<? echo $i; ?>" id="txtrate_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo number_format($row[csf("rate_ratio")],4,'.',''); ?>"  style="width:40px;" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
			<td><input type="text" name="txtamount_<? echo $i; ?>" id="txtamount_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo number_format(($cons_qnty*($row[csf("rate_ratio")]*1)),4,'.',''); ?>" style="width:50px;" readonly /></td>
			<td><input class="datepicker" type="text" style="width:65px;" name="txtyarndate_<? echo $i; ?>" id="txtyarndate_<? echo $i; ?>" placeholder="Select Date" /></td>	
			<td><input type="text" name="txtremarks_<? echo $i; ?>" id="txtremarks_<? echo $i; ?>" class="text_boxes" value="" style="width:110px;" /></td>
            <td><input type="button" id="decrease_<? echo $i; ?>" name="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deletebreak_down_tr(<? echo $i; ?>);" /></td>
		</tr>
		<?
		$i++;
	}
	?>
    <tr class="general" id="tr_<? echo $i; ?>">
        <td align="center">
        <input type="text" name="txtjobno_<? echo $i; ?>" id="txtjobno_<? echo $i; ?>" class="text_boxes" value="" style="width:75px;" onDblClick="openmypage_job(<? echo $i; ?>)" placeholder="Doble Click For Job" readonly />
        <input type="hidden" id="txtjobid_<? echo $i; ?>" name="txtjobid_<? echo $i; ?>" style="width:100px;">
        <input type="hidden" name="txtrowid_<? echo $i; ?>" id="txtrowid_<? echo $i; ?>" class="text_boxes" value="" style="width:70px;" />
        <input type="hidden" name="hiderow_<? echo $i; ?>" id="hiderow_<? echo $i; ?>" class="text_boxes" value="0" style="width:70px;" />
        </td>
        <td>
        <? 
            echo create_drop_down( "cbobuyername_".$i, 90, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='".$company_name."' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select --", 0, "" );
        ?>
        </td>
        <td align="center"><input type="text" name="txtstyleno_<? echo $i; ?>" id="txtstyleno_<? echo $i; ?>" class="text_boxes" value="" style="width:75px;" /></td>
        <td align="center"><input type="text" name="txtyarncolor[]" id="txtyarncolor_<? echo $i; ?>" class="text_boxes" value="GREY" onFocus="add_auto_complete( <? echo $i; ?> )" style="width:75px;"/></td>
        <td align="center">
        <? 
            echo create_drop_down( "cbocount_".$i, 70, "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id,yarn_count",1,"-- Select --", 0, "",0,"" ); 
        ?>
        </td> 
        <td align="center">
        <?  
            echo create_drop_down( "cbocompone_".$i, 100, $composition,"", 1, "-- Select --", 0, "",0,"" ); 
        ?>
        </td> 
        <td><input type="text" name="txtpacent_<? echo $i; ?>" id="txtpacent_<? echo $i; ?>" class="text_boxes" value="" style="width:40px;" /></td>
        <td>
        <?  
            echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "-- Select --", $row[csf("type_id")], "",$disabled,"" ); 
        ?>
        </td>
        <td>
        <? 
            echo create_drop_down( "cbouom_".$i, 60, $unit_of_measurement,"", 1, "-- Select--", 12, "",1 ); 
        ?>
        </td>
        <td><input type="text" id="reqqnty_<? echo $i; ?>" name="reqqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:55px" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
        <td><input type="text" name="txtrate_<? echo $i; ?>" id="txtrate_<? echo $i; ?>" class="text_boxes_numeric" value="" style="width:40px;" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
        <td><input type="text" name="txtamount_<? echo $i; ?>" id="txtamount_<? echo $i; ?>" class="text_boxes_numeric" value="" style="width:50px;" readonly /></td>
        <td><input class="datepicker" type="text" style="width:65px;" name="txtyarndate_<? echo $i; ?>" id="txtyarndate_<? echo $i; ?>" placeholder="Select Date" /></td>	
        <td><input type="text" name="txtremarks_<? echo $i; ?>" id="txtremarks_<? echo $i; ?>" class="text_boxes" value="" style="width:110px;" /></td>
        <td><input type="button" id="decrease_<? echo $i; ?>" name="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deletebreak_down_tr(<? echo $i; ?>);" /></td>
    </tr>
	 <?	
}

if($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$update_id=str_replace("'","",$update_id);
	$tot_row=str_replace("'","",$tot_row);
	if ($operation==0)  // Insert Here=======================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		if($db_type==0) $select_year="YEAR(insert_date)"; else if($db_type==2) $select_year="TO_CHAR(insert_date,'YYYY')";
		
		if($update_id=="")
		{
	 
			$new_requ_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '','RQSN', date("Y",time()), 5, "select requ_no_prefix,requ_prefix_num from inv_purchase_requisition_mst where company_id=$cbo_company_name and $select_year=".date('Y',time())." and entry_form=70 order by id desc ", "requ_no_prefix", "requ_prefix_num" ));
					  
			$id=return_next_id("id","inv_purchase_requisition_mst",1);
			$field_array="id,entry_form,requ_no,requ_no_prefix,requ_prefix_num,company_id,item_category_id,supplier_id,delivery_date,pay_mode,requisition_date,cbo_currency,source,do_no,attention,remarks,ready_to_approve,inserted_by,insert_date,status_active,is_deleted";
			$data_array="(".$id.",70,'".$new_requ_no[0]."','".$new_requ_no[1]."',".$new_requ_no[2].",".$cbo_company_name.",".$cbo_item_category.",".$cbo_supplier.",".$txt_delivery_date.",".$cbo_pay_mode.",".$txt_wo_date.",".$cbo_currency.",".$cbo_source.",".$txt_do_no.",".$txt_attention.",".$txt_remarks.",".$cbo_ready_to_approved.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',1,0)";
		}
		else
		{
			$id=$update_id;
			$field_array="supplier_id*delivery_date*pay_mode*requisition_date*cbo_currency*source*do_no*attention*remarks*ready_to_approve*updated_by*update_date";
	  		$data_array="".$cbo_supplier."*".$txt_delivery_date."*".$cbo_pay_mode."*".$txt_wo_date."*".$cbo_currency."*".$cbo_source."*".$txt_do_no."*".$txt_attention."*".$txt_remarks."*".$cbo_ready_to_approved."*".$user_id."*'".$pc_date_time."'";
		
		}
		
		
		$dtls_id=return_next_id( "id", "inv_purchase_requisition_dtls",1);
		$field_array_dlls ="id,mst_id,job_id,job_no,buyer_id,style_ref_no,color_id,count_id,composition_id,com_percent,yarn_type_id,cons_uom,quantity,rate,amount,yarn_inhouse_date,remarks,inserted_by,insert_date,status_active,is_deleted";
		//$i=1;
		for($i=1; $i<=$total_row; $i++)
		{
			$txtjobid="txtjobid_".$i;
			$txtjobno="txtjobno_".$i;
			$cbobuyername="cbobuyername_".$i;
			$txtstyleno="txtstyleno_".$i;
			$txtyarncolor="txtyarncolor_".$i;
			$cbocount="cbocount_".$i;
			$cbocompone="cbocompone_".$i;
			$txtpacent="txtpacent_".$i;
			$cbotype="cbotype_".$i;
			$cbouom="cbouom_".$i;
			$reqqnty="reqqnty_".$i;
			$txtrate="txtrate_".$i;
			$txtamount="txtamount_".$i;
			$txtyarndate="txtyarndate_".$i;
			$txtremarks="txtremarks_".$i;
			$txtrowid="txtrowid_".$i;
			$hiderow="hiderow_".$i;
			
			$color_id=return_id( $$txtyarncolor, $color_arr, "lib_color", "id,color_name");
			
			if(str_replace("'","",$$hiderow)!=1)
			{
				if(str_replace("'","",$$reqqnty)>0)
				{
					if ($i!=1) $data_array_dtls .=",";
					$data_array_dtls .="(".$dtls_id.",".$id.",".$$txtjobid.",".$$txtjobno.",".$$cbobuyername.",".$$txtstyleno.",".$color_id.",".$$cbocount.",".$$cbocompone.",".$$txtpacent.",".$$cbotype.",".$$cbouom.",".$$reqqnty.",".$$txtrate.",".$$txtamount.",".$$txtyarndate.",".$$txtremarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',1,0)";
					$dtls_id=$dtls_id+1;
				}
			}
		
		}
		
		
		
		if($update_id=="")
		{
			$rID=sql_insert("inv_purchase_requisition_mst",$field_array,$data_array,0);
		}
		else
		{
			$rID=sql_update("inv_purchase_requisition_mst",$field_array,$data_array,"id",$id,0);
		}
		
		
		
		$dtls_rId=sql_insert("inv_purchase_requisition_dtls",$field_array_dlls,$data_array_dtls,0);
		
		 
		if($db_type==0)
		{
			if($rID && $dtls_rId)
			{
				mysql_query("COMMIT"); 
				echo "0**".str_replace("'", '', $new_requ_no[0])."**".$id; 
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$id;
			}
		}
		else if($db_type==2)
		{
			if($rID && $dtls_rId)
			{
				oci_commit($con);
				echo "0**".str_replace("'", '', $new_requ_no[0])."**".$id; 
			}
			else
			{
				oci_rollback($con);
				echo "10**".$id;
			}
		}
		
		disconnect($con);
		die;
	}
	
	else if ($operation==1) 
	{
		$con = connect();
		$update_id=str_replace("'","",$update_id);
		if($db_type==0)
	  	{
			mysql_query("BEGIN");
	  	}
		
		if($update_id=="")
		{
			echo "10";die;
		}
		
		$id=$update_id;
		$req_mst_no=str_replace("'","",$txt_wo_number);
		$field_array="supplier_id*delivery_date*pay_mode*requisition_date*cbo_currency*source*do_no*attention*remarks*ready_to_approve*updated_by*update_date";
		$data_array="".$cbo_supplier."*".$txt_delivery_date."*".$cbo_pay_mode."*".$txt_wo_date."*".$cbo_currency."*".$cbo_source."*".$txt_do_no."*".$txt_attention."*".$txt_remarks."*".$cbo_ready_to_approved."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		
		$dtls_id=return_next_id( "id", "inv_purchase_requisition_dtls",1);
		$field_array_dlls_insert ="id,mst_id,job_id,job_no,buyer_id,style_ref_no,color_id,count_id,composition_id,com_percent,yarn_type_id,cons_uom,quantity,rate,amount,yarn_inhouse_date,remarks,inserted_by,insert_date,status_active,is_deleted";
		$field_array_dtls_update="job_id*job_no*buyer_id*style_ref_no*color_id*count_id*composition_id*com_percent*yarn_type_id*cons_uom*quantity*rate*amount*yarn_inhouse_date*remarks*updated_by*update_date";
		//$field_array_dtls_delete="status_active*is_deleted";
		$field_array_dtls_delete="updated_by*update_date*status_active*is_deleted";
		
		//$i=1;
		for($i=1; $i<=$total_row; $i++)
		{
			$txtjobid="txtjobid_".$i;
			$txtjobno="txtjobno_".$i;
			$cbobuyername="cbobuyername_".$i;
			$txtstyleno="txtstyleno_".$i;
			$txtyarncolor="txtyarncolor_".$i;
			$cbocount="cbocount_".$i;
			$cbocompone="cbocompone_".$i;
			$txtpacent="txtpacent_".$i;
			$cbotype="cbotype_".$i;
			$cbouom="cbouom_".$i;
			$reqqnty="reqqnty_".$i;
			$txtrate="txtrate_".$i;
			$txtamount="txtamount_".$i;
			$txtyarndate="txtyarndate_".$i;
			$txtremarks="txtremarks_".$i;
			$txtrowid="txtrowid_".$i;
			$hiderow="hiderow_".$i;
			
			$row_dtls_id=str_replace("'","",$$txtrowid);
			
			$color_id=return_id( $$txtyarncolor, $color_arr, "lib_color", "id,color_name");
			if(str_replace("'","",$$hiderow)!=1)
			{
				if(str_replace("'","",$$reqqnty)>0)
				{
					if($row_dtls_id>0)// update here
					{
						$update_id_arr[]=$row_dtls_id;
						$data_array_dtls_update[$row_dtls_id]=explode("*",("".$$txtjobid."*".$$txtjobno."*".$$cbobuyername."*".$$txtstyleno."*".$color_id."*".$$cbocount."*".$$cbocompone."*".$$txtpacent."*".$$cbotype."*".$$cbouom."*".$$reqqnty."*".$$txtrate."*".$$txtamount."*".$$txtyarndate."*".$$txtremarks."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
						
					}
					else // insert here
					{
						if ($i!=1) $data_array_dtls_insert .=",";
						$data_array_dtls_insert .="(".$dtls_id.",".$id.",".$$txtjobid.",".$$txtjobno.",".$$cbobuyername.",".$$txtstyleno.",".$color_id.",".$$cbocount.",".$$cbocompone.",".$$txtpacent.",".$$cbotype.",".$$cbouom.",".$$reqqnty.",".$$txtrate.",".$$txtamount.",".$$txtyarndate.",".$$txtremarks.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',1,0)";
						$dtls_id=$dtls_id+1;
					}
				}
			}
			else
			{
				if($row_dtls_id>0)
				{
					$delete_id_arr[]=$row_dtls_id;
					$data_array_dtls_delete[$row_dtls_id]=explode("*",("".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*'0'*'1'"));
				}
			}
		
		}
		
		//echo $xyz=bulk_update_sql_statement("inv_purchase_requisition_dtls","id",$field_array_dtls_update,$data_array_dtls_update,$update_id_arr);die;
		
		$rID=$dtlsrID=$dtlsrIDI=$dtlsrIdDel=true;
		$rID=sql_update("inv_purchase_requisition_mst",$field_array,$data_array,"id",$id,0);
		if(count($update_id_arr)>0)
		{
			$dtlsrID=execute_query(bulk_update_sql_statement("inv_purchase_requisition_dtls","id",$field_array_dtls_update,$data_array_dtls_update,$update_id_arr),0);
		}
		if(count($delete_id_arr)>0)
		{
			$dtlsrIdDel=execute_query(bulk_update_sql_statement("inv_purchase_requisition_dtls","id",$field_array_dtls_delete,$data_array_dtls_delete,$delete_id_arr),0);
		}
		if($data_array_dtls_insert!="")
		{		
			$dtlsrIDI=sql_insert("inv_purchase_requisition_dtls",$field_array_dlls_insert,$data_array_dtls_insert,1);
		}
		
		//echo $dtlsrID;die;
		
		
		if($db_type==0)
		{
			if($rID && $dtlsrID && $dtlsrIDI && $dtlsrIdDel)
			{
				mysql_query("COMMIT"); 
				echo "1**".$req_mst_no."**".$id; 
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$id;
			}
		}
		else if($db_type==2)
		{
			if($rID && $dtlsrID && $dtlsrIDI && $dtlsrIdDel)
			{
				oci_commit($con);
				echo "1**".$req_mst_no."**".$id; 
			}
			else
			{
				oci_rollback($con);
				echo "10**".$id;
			}
		}
		
		disconnect($con);
		die;
	}
	
}



if($action=="show_dtls_listview_update")
{
	$sql = "select a.id as mst_id, a.company_id, b.id, b.mst_id, b.job_id, b.job_no, b.buyer_id, b.style_ref_no, b.color_id, b.count_id, b.composition_id, b.com_percent, b.yarn_type_id, b.cons_uom, b.quantity, b.rate, b.amount, b.yarn_inhouse_date, b.remarks
			from 
				  inv_purchase_requisition_mst a,inv_purchase_requisition_dtls b 
			where
				a.id=b.mst_id and a.status_active=1 and a.is_deleted=0  and b.status_active=1 and b.is_deleted=0 and a.id=$data";	
	//echo $sql;die;			
	$result = sql_select($sql);
	$job_independ_check=$result[0][csf("job_id")];
	$i=1;$add_remove_fnc="";
	foreach($result as $row)
	{
		$company_name=$row[csf("company_id")];
		if($row[csf("yarn_inhouse_date")]!="" && $row[csf("yarn_inhouse_date")]!="0000-00-00") $yarn_iss_date=change_date_format($row[csf("yarn_inhouse_date")]); else $yarn_iss_date="";
		if($job_independ_check>0)
		{
			$readonly_disable=" readonly disabled ";
			$buyer_disable=1;
			$place_holder='placeholder="Doble Click For Job"';
		}
		else 
		{
			$readonly_disable="";
			$buyer_disable=0;
			$place_holder='';
		}
		?>
		<tr class="general" id="tr_<? echo $i; ?>">
			<td align="center">
			<input type="text" name="txtjobno_<? echo $i; ?>" id="txtjobno_<? echo $i; ?>" class="text_boxes" style="width:75px;"  value="<? echo $row[csf("job_no")]; ?>" readonly />
			<input type="hidden" id="txtjobid_<? echo $i; ?>" name="txtjobid_<? echo $i; ?>" style="width:100px;" value="<? echo $row[csf("job_id")]; ?>">
            <input type="hidden" name="txtrowid_<? echo $i; ?>" id="txtrowid_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("id")]; ?>" style="width:70px;" />
            <input type="hidden" name="hiderow_<? echo $i; ?>" id="hiderow_<? echo $i; ?>" class="text_boxes" value="0" style="width:70px;" />
			</td>
			<td>
			<?
				echo create_drop_down( "cbobuyername_".$i, 90, "select id, buyer_name from lib_buyer where status_active=1 and is_deleted=0 order by buyer_name","id,buyer_name", 1, "-- Select --", $row[csf("buyer_id")], "", $buyer_disable );
			?>
			</td>
			<td align="center"><input type="text" name="txtstyleno_<? echo $i; ?>" id="txtstyleno_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("style_ref_no")]; ?>" style="width:75px;" <? echo $readonly_disable; ?> /></td>
			<td align="center"><input type="text" name="txtyarncolor[]" id="txtyarncolor_<? echo $i; ?>" class="text_boxes" value="<? echo $color_arr[$row[csf("color_id")]]; ?>" style="width:75px;" onFocus="add_auto_complete( <? echo $i; ?> )" /></td>
			<td align="center">
			<? 
				echo create_drop_down( "cbocount_".$i, 70, "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id,yarn_count",1,"-- Select --", $row[csf("count_id")], "",0,""  ); 
			?>
			</td> 
			<td align="center">
			<?  
				echo create_drop_down( "cbocompone_".$i, 100, $composition,"", 1, "-- Select --", $row[csf("composition_id")], "",0,"" ); 
			?>
			</td> 
			<td><input type="text" name="txtpacent_<? echo $i; ?>" id="txtpacent_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("com_percent")]; ?>" style="width:40px;" /></td>
			<td>
			<?  
				echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "-- Select --", $row[csf("yarn_type_id")], "",0,"" ); 
			?>
			</td>
			<td>
			<? 
				echo create_drop_down( "cbouom_".$i, 60, $unit_of_measurement,"", 1, "-- Select--", $row[csf("cons_uom")], "",1 ); 
			?>
			</td>
			<td><input type="text" id="reqqnty_<? echo $i; ?>" name="reqqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:55px" value="<? echo number_format($row[csf("quantity")],2,'.',''); ?>" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
			<td><input type="text" name="txtrate_<? echo $i; ?>" id="txtrate_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo number_format($row[csf("rate")],4,'.',''); ?>"  style="width:40px;" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
			<td><input type="text" name="txtamount_<? echo $i; ?>" id="txtamount_<? echo $i; ?>" class="text_boxes_numeric" value="<? echo number_format($row[csf("amount")],4,'.',''); ?>" style="width:50px;" readonly /></td>
			<td><input class="datepicker" type="text" style="width:65px;" name="txtyarndate_<? echo $i; ?>" id="txtyarndate_<? echo $i; ?>" placeholder="Select Date" value="<? echo $yarn_iss_date; ?>" /></td>	
			<td><input type="text" name="txtremarks_<? echo $i; ?>" id="txtremarks_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf("remarks")]; ?>" style="width:110px;" <? echo $add_remove_fnc; ?>  /></td>
            <td><input type="button" id="decrease_<? echo $i; ?>" name="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deletebreak_down_tr(<? echo $i; ?>);" /></td>
		</tr>
		<?
		$i++; 
		if($job_independ_check>0)
		{
			$add_remove_fnc="onDblClick='openmypage_job(". $i . ")'";
		}
		else 
		{
			$add_remove_fnc="onClick='add_break_down_tr(". $i . ")'";
		}
	} 
	
	?>
    
	<tr class="general" id="tr_<? echo $i; ?>">
        <td align="center">
        <input type="text" name="txtjobno_<? echo $i; ?>" id="txtjobno_<? echo $i; ?>" class="text_boxes" value="" style="width:75px;"  <? echo $place_holder; ?> readonly <? if($add_remove_fnc!="") echo $add_remove_fnc; else echo "onDblClick='openmypage_job(1)'".'&nbsp; placeholder="Doble Click For Job"'; ?>  />
        <input type="hidden" id="txtjobid_<? echo $i; ?>" name="txtjobid_<? echo $i; ?>" style="width:100px;">
        <input type="hidden" name="txtrowid_<? echo $i; ?>" id="txtrowid_<? echo $i; ?>" class="text_boxes" value="" style="width:70px;" />
        <input type="hidden" name="hiderow_<? echo $i; ?>" id="hiderow_<? echo $i; ?>" class="text_boxes" value="0" style="width:70px;" />
        </td>
        <td>
        <? 
            echo create_drop_down( "cbobuyername_".$i, 90, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='".$company_name."' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select --", 0, "" );
        ?>
        </td>
        <td align="center"><input type="text" name="txtstyleno_<? echo $i; ?>" id="txtstyleno_<? echo $i; ?>" class="text_boxes" value="" style="width:75px;" /></td>
        <td align="center"><input type="text" name="txtyarncolor[]" id="txtyarncolor_<? echo $i; ?>" class="text_boxes" value="GREY" onFocus="add_auto_complete( <? echo $i; ?> )" style="width:75px;"/></td>
        <td align="center">
        <? 
            echo create_drop_down( "cbocount_".$i, 70, "select id,yarn_count from  lib_yarn_count where is_deleted=0 and status_active=1 order by yarn_count", "id,yarn_count",1,"-- Select --", 0, "",0,"" ); 
        ?>
        </td> 
        <td align="center">
        <?  
            echo create_drop_down( "cbocompone_".$i, 100, $composition,"", 1, "-- Select --", 0, "",0,"" ); 
        ?>
        </td> 
        <td><input type="text" name="txtpacent_<? echo $i; ?>" id="txtpacent_<? echo $i; ?>" class="text_boxes" value="" style="width:40px;" /></td>
        <td>
        <?  
            echo create_drop_down( "cbotype_".$i, 100, $yarn_type,"", 1, "-- Select --", $row[csf("type_id")], "",$disabled,"" ); 
        ?>
        </td>
        <td>
        <? 
            echo create_drop_down( "cbouom_".$i, 60, $unit_of_measurement,"", 1, "-- Select--", 12, "",1 ); 
        ?>
        </td>
        <td><input type="text" id="reqqnty_<? echo $i; ?>" name="reqqnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:55px" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
        <td><input type="text" name="txtrate_<? echo $i; ?>" id="txtrate_<? echo $i; ?>" class="text_boxes_numeric" value="" style="width:40px;" onKeyUp="calculate_amount(<? echo $i; ?>)" /></td>
        <td><input type="text" name="txtamount_<? echo $i; ?>" id="txtamount_<? echo $i; ?>" class="text_boxes_numeric" value="" style="width:50px;" readonly /></td>
        <td><input class="datepicker" type="text" style="width:65px;" name="txtyarndate_<? echo $i; ?>" id="txtyarndate_<? echo $i; ?>" placeholder="Select Date" /></td>	
        <td><input type="text" name="txtremarks_<? echo $i; ?>" id="txtremarks_<? echo $i; ?>" class="text_boxes" value="" style="width:110px;" <? if($add_remove_fnc!="") echo $add_remove_fnc; else echo "onClick='add_break_down_tr(1)'"; ?>  /></td>
        <td><input type="button" id="decrease_<? echo $i; ?>" name="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="fn_deletebreak_down_tr(<? echo $i; ?>);" /></td>
    </tr>  
    <?
	exit();
}


if($action=="req_popup")
{
	extract($_REQUEST); 
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	?>
	<script>
		/*$(document).ready(function(e) {
            $("#txt_search_common").focus();
        });
		
		function search_populate(str)
		{
			//alert(str); 
			if(str==1) // wo number
			{		
				document.getElementById('search_by_th_up').innerHTML="Enter WO Number";
				document.getElementById('search_by_td').innerHTML='<input	type="text"	name="txt_search_common" style="width:140px " class="text_boxes" id="txt_search_common"	value=""  />';		 
			}
			else if(str==2) // supplier
			{
				var supplier_name = '<option value="0">--- Select ---</option>';
				<?php 
				$supplier_arr=return_library_array( "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and b.party_type=2 order by supplier_name",'id','supplier_name');
				foreach($supplier_arr as $key=>$val)
				{
					echo "supplier_name += '<option value=\"$key\">".($val)."</option>';";
				} 
				?>
				document.getElementById('search_by_th_up').innerHTML="Select Supplier Name";
				document.getElementById('search_by_td').innerHTML='<select	name="txt_search_common" style="width:150px " class="combo_boxes" id="txt_search_common">'+ supplier_name +'</select>';
			}	
		}*/
			
		function js_set_value(wo_number)
		{
			$("#hidden_wo_number").val(wo_number);	
			parent.emailwindow.hide();
		}
			
    </script>
    </head>
    <body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table  cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" width="750" rules="all">
                 <thead>
                    <th width="100">Item Category</th>
                    <th width="170">Supplier</th>
                    <th width="110">Requisition Number</th>
                    <th width="200">WO Date Range</th>
                    <th ><input type="reset" name="reset" id="reset" class="formbutton" value="Reset" style="width:100px;" /></th>
                </thead>
                <tr>
                    <td align="center"> 
                    <?
                        echo create_drop_down( "cboitem_category", 100, $item_category,"", 1, "-- Select --", $itemCategory, "",1);
                    ?> 
                    </td>
                    <td align="center">  
                    <? 
                        echo create_drop_down( "cbo_supplier", 160, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b, lib_supplier_tag_company c where a.id=b.supplier_id and a.id=c.supplier_id and b.party_type in(2) and c.tag_company in($company) order by a.supplier_name","id,supplier_name", 1, "-- Select --", 0, "",0 );
                    ?>
                    </td>
                    <td align="center">				
                        <input type="text" style="width:100px" class="text_boxes"  name="txt_req_no" id="txt_req_no" />			
                    </td>
                    <td align="center">
                        <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px"> To
                        <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
                    </td> 
                    <td align="center">
                        <input type="button" name="btn_show" id="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cboitem_category').value+'_'+document.getElementById('cbo_supplier').value+'_'+document.getElementById('txt_req_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>, 'create_wo_search_list_view', 'search_div', 'yarn_requisition_entry_controller', 'setFilterGrid(\'list_view\',-1)');" style="width:100px;" />
                    </td>
                </tr>
                <tr>
                    <td  align="center" height="40" valign="middle" colspan="5">
                        <? echo load_month_buttons(1);  ?>
                        <input type="hidden" id="hidden_wo_number" name="hidden_wo_number" value="" />
                    </td>
                </tr>
            </table>
            <br />
            <div id="search_div" ></div>
    </form>
    </div>
    </body>           
    <script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
    </html>
    <?
	exit();
}

if($action=="create_wo_search_list_view")
{
 	extract($_REQUEST); 
	$ex_data = explode("_",$data);
	$itemCategory = $ex_data[0];
	$supplier_ref = $ex_data[1];
	$txt_req_no = $ex_data[2];
	$txt_date_from = $ex_data[3];
	$txt_date_to = $ex_data[4];
	$company = $ex_data[5];
				
	$sql_cond="";
	if(trim($itemCategory)!=0) $sql_cond .= " and a.item_category_id='$itemCategory'";
	if(trim($supplier_ref)!=0) $sql_cond .= " and a.supplier_id='$supplier_ref'";
	if(trim($txt_req_no)!="") $sql_cond .= " and a.requ_no like '%$txt_req_no%'";
	
	//print $company; $txt_pay_date=date("j-M-Y",strtotime($txt_pay_date));
	if($txt_date_from!="" && $txt_date_to!="") 
	{
		if($db_type==2) 
		{
			$sql_cond .= " and a.requisition_date between '".change_date_format(trim($txt_date_from),'','',1)."' and '".change_date_format(trim($txt_date_to),'','',1)."'";
		}
		else
		{
			$sql_cond.= " and a.requisition_date between '".change_date_format(trim($txt_date_from),"yyyy-mm-dd","-")."' and '".change_date_format(trim($txt_date_to),"yyyy-mm-dd","-")."'";	
		}
	}
	if(trim($company)!="") $sql_cond .= " and a.company_id='$company'";
		
 	$sql = "select a.id, a.requ_prefix_num, a.requ_no, a.company_id, a.item_category_id, a.supplier_id, a.requisition_date, a.delivery_date, a.pay_mode, sum(case when b.status_active=1 then b.quantity else 0 end) as qnty
			from inv_purchase_requisition_mst a,  inv_purchase_requisition_dtls b 
			where a.id=b.mst_id and  a.status_active=1 and a.is_deleted=0 and a.entry_form=70 $sql_cond  
			group by a.id, a.requ_prefix_num, a.requ_no, a.company_id, a.item_category_id, a.supplier_id, a.requisition_date, a.delivery_date, a.pay_mode 
			order by id"; //and garments_nature=$garments_nature
	//echo $sql;die;
	$result = sql_select($sql);
 	
	$arr=array(0=>$company_arr,1=>$supplier_arr,5=>$pay_mode);
	echo  create_list_view("list_view", "Company,Supplier,Req. Number,Req. Date,Delivery Date, Pay Mode, Quantity", "130,150,120,80,80,80","800","250",0, $sql, "js_set_value", "requ_no,id", "", 1, "company_id,supplier_id,0,0,0,pay_mode,0", $arr , "company_id,supplier_id,requ_no,requisition_date,delivery_date,pay_mode,qnty", "","",'0,0,0,3,3,0,2');
 	exit();	
}

if($action=="populate_data_from_search_popup")
{
	$sql = "select a.id, a.requ_prefix_num, a.requ_no, a.company_id, a.item_category_id, a.supplier_id, a.requisition_date, a.delivery_date, a.pay_mode, a.cbo_currency, a.source, a.do_no, a.attention, a.remarks, a.ready_to_approve
			from inv_purchase_requisition_mst a
			where a.status_active=1 and a.is_deleted=0 and a.id=$data  
			order by id";  
	//echo $sql;die;
	$result = sql_select($sql);
	foreach($result as $resultRow)
	{
		echo "$('#cbo_company_name').val('".$resultRow[csf("company_id")]."');\n";
		echo "$('#cbo_company_name').attr('disabled',true);\n";
		echo "$('#update_id').val('".$resultRow[csf("id")]."');\n";
		echo "$('#cbo_item_category').val('".$resultRow[csf("item_category_id")]."');\n";
		echo "$('#cbo_item_category').attr('disabled',true);\n";
		
		echo "$('#cbo_supplier').val('".$resultRow[csf("supplier_id")]."');\n";
		echo "$('#txt_delivery_date').val('".change_date_format($resultRow[csf("delivery_date")])."');\n";
		echo "$('#cbo_pay_mode').val('".$resultRow[csf("pay_mode")]."');\n";
		echo "$('#txt_wo_date').val('".change_date_format($resultRow[csf("requisition_date")])."');\n";
		
		echo "$('#cbo_currency').val('".$resultRow[csf("cbo_currency")]."');\n";
		echo "$('#cbo_ready_to_approved').val(".$resultRow[csf("ready_to_approve")].");\n";
		echo "$('#cbo_source').val('".$resultRow[csf("source")]."');\n";
		echo "$('#txt_do_no').val('".$resultRow[csf("do_no")]."');\n";
		echo "$('#txt_attention').val('".$resultRow[csf("attention")]."');\n";
		echo "$('#txt_remarks').val('".$resultRow[csf("remarks")]."');\n";
		
	}
	exit();
}


if($action=="terms_condition_popup")
{
	echo load_html_head_contents("Terms Condition Search","../../../", 1, 1, $unicode,1);
	extract($_REQUEST);
	$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
	$terms_name = "";
	foreach( $terms_sql as $result )
	{ 
		$terms_name.= '{value:"'.$result[csf('terms')].'",id:'.$result[csf('id')]."},";
	}
	?>
	<script>
	
		function termsName(rowID)
		{
			$("#termsconditionID_"+rowID).val('');
			 
			$(function() {
				var terms_name = [<? echo substr($terms_name, 0, -1); ?>]; 
				$("#termscondition_"+rowID).autocomplete({
					source: terms_name,			
					select: function (event, ui) { 
						$("#termscondition_"+rowID).val(ui.item.value); // display the selected text
						$("#termsconditionID_"+rowID).val(ui.item.id); // save selected id to hidden input
					} 
				});
			});
		}
	 
		function add_break_down_tr(i) 
		{
			var row_num=$('#tbl_termcondi_details tr').length-1;
			if (row_num!=i)
			{
				return false;
			}
			else
			{
				i++;
				
				$("#tbl_termcondi_details tr:last").clone().find("input,select").each(function() {
					$(this).attr({
					  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ i },
					  'name': function(_, name) { return name + i },
					  'value': function(_, value) { return value }              
					});  
				  }).end().appendTo("#tbl_termcondi_details"); 
				$("#tbl_termcondi_details tr:last td:first").html(i);    
				$('#termscondition_'+i).removeAttr("onKeyPress").attr("onKeyPress","termsName("+i+");"); 
				$('#termscondition_'+i).removeAttr("onKeyUp").attr("onKeyUp","termsName("+i+");");   
				$('#increase_'+i).removeAttr("onClick").attr("onClick","add_break_down_tr("+i+");");
				$('#decrease_'+i).removeAttr("onClick").attr("onClick","fn_deletebreak_down_tr("+i+")");
				$('#termscondition_'+i).val("");
				$('#termsconditionID_'+i).val("");
			}
		}
	
		function fn_deletebreak_down_tr(rowNo) 
		{   
			var numRow = $('table#tbl_termcondi_details tbody tr').length; 
			if(numRow==rowNo && rowNo!=1)
			{
				$('#tbl_termcondi_details tbody tr:last').remove();
			}
			
		}
	
		function fnc_requisition_terms_condition( operation )
		{
			var row_num=$('#tbl_termcondi_details tr').length-1;
			var data_all="";
			for (var i=1; i<=row_num; i++)
			{			
				if (form_validation('termscondition_'+i,'Term Condition')==false)
				{
					return;
				}
				if(data_all=="") data_all='txt_req_id*termscondition_'+i+'*termsconditionID_'+i; else data_all=data_all+ '*'+'txt_req_id*termscondition_'+i+'*termsconditionID_'+i;
				//data_all=data_all+get_submitted_data_string('txt_req_id*termscondition_'+i+'*termsconditionID_'+i,"../../../");
			}
			
			var data="action=save_update_delete_terms_condition&operation="+operation+'&total_row='+row_num+get_submitted_data_string(data_all,"../../../");
			//alert (data);return;
			//freeze_window(operation);
			http.open("POST","yarn_requisition_entry_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange = fnc_requisition_terms_condition_reponse;
		}
	
		function fnc_requisition_terms_condition_reponse()
		{
			if(http.readyState == 4) 
			{
				//alert(http.responseText);
				//release_freezing();
				var reponse=trim(http.responseText).split('**');
				if (reponse[0].length>2) reponse[0]=10;
				if(reponse[0]==0 || reponse[0]==1)
				{
					parent.emailwindow.hide();
				}
			}
		}
	
	</script>
	</head>
	<body>
	<div align="center" style="width:100%;" >
    <? echo load_freeze_divs ("../../../",$permission,1); ?>
	<fieldset>
		   <form id="termscondi_1" autocomplete="off">
				<input type="hidden" id="txt_req_id" name="txt_req_id" value="<? echo str_replace("'","",$update_id) ?>"/>
				<table width="650" cellspacing="0" class="rpt_table" border="0" id="tbl_termcondi_details" rules="all">
                    <thead>
                        <tr>
                            <th width="50">Sl</th><th width="530">Terms</th><th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?
                    $terms_and_conditionID = return_field_value("terms_and_condition","inv_purchase_requisition_mst","id = $update_id");  
                    $flag=0;
                    if($terms_and_conditionID=="") 
                        $condd = " is_default=1"; 
                    else
                    { 
                        $condd = " id in ($terms_and_conditionID)";
                        $flag=1;
                    }
                    $data_array=sql_select("select id, terms from lib_terms_condition where $condd order by id");
                    if( count($data_array)>0 )
                    {
                        $i=0;
                        foreach( $data_array as $row )
                        {
                            $i++;
                            ?>
                            <tr id="settr_1" align="center">
                                <td>
									<? echo $i;?>
                                </td>
                                <td>
                                    <input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>" onKeyPress="termsName(<? echo $i;?>)" onKeyUp="termsName(<? echo $i;?>)" /> 
                                    <input type="hidden" id="termsconditionID_<? echo $i;?>"  name="termsconditionID_<? echo $i;?>" value="<? echo $row[csf('id')]; ?>"  readonly />
                                    </td>
                                    <td> 
                                    <input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
                                    <input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbuttonplasminus" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?>);" />
                                </td>
                            </tr>
                            <?
                        }
                    }
                    ?>
                </tbody>
            </table>
            <table width="650" cellspacing="0" class="" border="0">
                <tr>
                    <td align="center" height="15" width="100%"> </td>
                </tr>
                <tr>
                    <td align="center" width="100%" class="button_container">
						<?
                            echo load_submit_buttons( $permission, "fnc_requisition_terms_condition", 0,0 ,"reset_form('termscondi_1','','','','')",1) ; 
                        ?>
                    </td> 
                </tr>
            </table>
        </form>
    </fieldset>
	</div>
	</body>           
	<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
	exit();
}

if($action=="save_update_delete_terms_condition")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	if ($operation==0)  // Insert Here
	{
		$con = connect();
		if($db_type==0) mysql_query("BEGIN");
		
		 
		$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
		$terms_name = array();
		foreach( $terms_sql as $result )
		{ 
			$terms_name[$result[csf('terms')]] = $result[csf('id')];
		}
		 
		$id=return_next_id( "id", "lib_terms_condition", 1 );
		$field_array = "id,terms"; $data_array = "";
		$idsArr = "";$j=0;
		for ($i=1;$i<=$total_row;$i++)
		{
			 $termscondition = "termscondition_".$i;
			 $termscondition = $$termscondition;
			 $termsconditionID = "termsconditionID_".$i;
			 $termsconditionID = $$termsconditionID;
			 if(str_replace("'","",$termsconditionID) == "")
			 {
				 $j++;
				 if ($j!=1){ $data_array .=",";}
				 $data_array .="(".$id.",".$termscondition.")";
				 $idsArr[]=$id;
				 $id=$id+1;				 
			 }
			 else
			 {
				 $idsArr[]=str_replace("'","",$termsconditionID);
			 }
		 }
		
		//echo "insert into lib_terms_condition (".$field_array.") values ".$data_array."";die;
 		if($data_array!="")
		{
			$CondrID=sql_insert("lib_terms_condition",$field_array,$data_array,0);
		}
		
		
		foreach($idsArr as $value)
		{
		   $value = str_replace("'","",$value);
		}
		$idsArr = implode(",", $idsArr);
		$rID=true;
		$rID = sql_update("inv_purchase_requisition_mst","terms_and_condition","'$idsArr'","id",str_replace("'","",$txt_req_id),1);
		if($db_type==0)
		{
			if( $rID && $data_array!="" && $CondrID){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else if($rID && $data_array==""){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		//oci_commit($con); oci_rollback($con); 
		if($db_type==2 || $db_type==1 )
		{
			if( $rID && $data_array!="" && $CondrID){
				oci_commit($con);  
				echo "0**";
			}
			else if($rID && $data_array==""){
				oci_commit($con); 
				echo "0**";
			}
			else{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)  // Update Here
	{
		$con = connect();
		if($db_type==0) mysql_query("BEGIN");
		
	//	if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}		
		 
		$terms_sql = sql_select("select id,terms from lib_terms_condition order by id");
		$terms_name = array();
		foreach( $terms_sql as $result )
		{ 
			$terms_name[$result[csf('terms')]] = $result[csf('id')];
		}
		 
		$id=return_next_id( "id", "lib_terms_condition", 0 );
		$field_array = "id,terms"; $data_array = "";
		$idsArr = "";$j=0;
		for ($i=1;$i<=$total_row;$i++)
		{
			 $termscondition = "termscondition_".$i;
			 $termscondition = $$termscondition;
			 $termsconditionID = "termsconditionID_".$i;
			 $termsconditionID = $$termsconditionID;
			 if(str_replace("'","",$termsconditionID) == "")
			 {
				 $j++;
				 if ($j!=1){ $data_array .=",";}
				 $data_array .="(".$id.",".$termscondition.")";
				 $idsArr[]=$id;
				 $id=$id+1;				 
			 }
			 else
			 {
				 $idsArr[]=$termsconditionID;
			 }
		 }
		
 		if($data_array!="")
		{
			$CondrID=sql_insert("lib_terms_condition",$field_array,$data_array,1);
		}
		
		foreach($idsArr as &$value)
		{
		   $value = str_replace("'","",$value);
		}
		$idsArr = implode(",", $idsArr);
		$rID = sql_update("inv_purchase_requisition_mst","terms_and_condition","'$idsArr'","wo_number",$txt_req_id,1);
		//echo $rID;die;
		//oci_commit($con); oci_rollback($con); 		
		//check_table_status( $_SESSION['menu_id'],0);		
		if($db_type==0)
		{
			if( $rID && $data_array!="" && $CondrID){
				oci_commit($con);  
				echo "0**";
			}
			else if($rID && $data_array==""){
				oci_commit($con);  
				echo "0**";
			}
			else{
				oci_rollback($con);
				echo "10**";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if( $rID && $data_array!="" && $CondrID){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else if($rID && $data_array==""){
				mysql_query("COMMIT");  
				echo "0**";
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}	
}



if($action=="yarn_requisition_print")
{
	$data=explode('*',$data);
	echo load_html_head_contents($data[2],"../../", 1, 1, $unicode,'',''); 
	
	//echo "jahid";die;
	
	$com_sql=sql_select("select a.id, a.company_name, b.location_name, b.address from lib_company a, lib_location b where a.id=b.company_id and a.id=$data[0]");
	
	$company_name=$com_sql[0][csf("company_name")];
	$location_name=$com_sql[0][csf("location_name")];
	$address=$com_sql[0][csf("address")];
	$count_arr=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	
	/*$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$location=return_field_value("location_name","lib_location","id=$data[0]" );
	$address=return_field_value("address","lib_location","id=$data[0]");
	$lib_country_arr=return_library_array( "select id,country_name from lib_country","id", "country_name"  );
	$item_name_arr=return_library_array("select id,item_name from lib_item_group", "id","item_name");
	$supplier_name_library = return_library_array('SELECT id,supplier_name FROM lib_supplier','id','supplier_name');
	$lib_terms_condition=return_library_array( "select id, terms from lib_terms_condition",'id','terms');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
 	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');*/
	
	
	if($db_type==0)
	{
		$sql_data = sql_select("SELECT a.id, a.requ_prefix_num, a.requ_no, a.item_category_id, a.supplier_id, a.delivery_date, a.pay_mode, a.requisition_date, a.cbo_currency, a.source, a.attention, a.do_no, a.remarks, group_concat(b.job_id) as job_id FROM  inv_purchase_requisition_mst a, inv_purchase_requisition_dtls b WHERE a.id=b.mst_id and a.id = $data[1] group by a.id, a.requ_prefix_num, a.requ_no, a.item_category_id, a.supplier_id, a.delivery_date, a.pay_mode, a.requisition_date, a.cbo_currency, a.source, a.attention, a.do_no, a.remarks");
	}
	else if($db_type==2)
	{
		$sql_data = sql_select("SELECT a.id, a.requ_prefix_num, a.requ_no, a.item_category_id, a.supplier_id, a.delivery_date, a.pay_mode, a.requisition_date, a.cbo_currency, a.source, a.attention, a.do_no, a.remarks, LISTAGG(CAST(b.job_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.job_id) as job_id FROM  inv_purchase_requisition_mst a, inv_purchase_requisition_dtls b WHERE a.id=b.mst_id and a.id = $data[1] group by a.id, a.requ_prefix_num, a.requ_no, a.item_category_id, a.supplier_id, a.delivery_date, a.pay_mode, a.requisition_date, a.cbo_currency, a.source, a.attention, a.do_no, a.remarks");
	}
	
	
	
	$job_all_id="";
	foreach($sql_data as $row)
	{
		$requ_prefix_num=$row[csf("requ_prefix_num")];
		$requ_no=$row[csf("requ_no")];
		$item_category_id=$row[csf("item_category_id")];
		$supplier_id=$row[csf("supplier_id")];
		$delivery_date=$row[csf("delivery_date")];
		$requisition_date=$row[csf("requisition_date")];
		$cbo_currency=$row[csf("cbo_currency")];
		$pay_mode_id=$row[csf("pay_mode")];
		$source_id=$row[csf("source")];
		$attention=$row[csf("attention")];
		$do_no=$row[csf("do_no")];
		$remarks=$row[csf("remarks")];
		$job_id_all=array_unique(explode(",",$row[csf("job_id")]));
		foreach($job_id_all as $job_id)
		{
			if($job_all_id=="") $job_all_id=$job_id; else $job_all_id.=",".$job_id;
		}
		
	}
	
	
	if($job_all_id!="")
	{
		$sql_job=sql_select("select a.id, min(b.po_received_date) as po_received_date, min(b.pub_shipment_date) as pub_shipment_date from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.id in($job_all_id) group by a.id");
		foreach($sql_job as $row)
		{
			$buyer_job_arr[$row[csf("id")]]["po_received_date"]=$row[csf("po_received_date")];
			$buyer_job_arr[$row[csf("id")]]["pub_shipment_date"]=$row[csf("pub_shipment_date")];
		}
	}
	
	


	$sql_supplier = sql_select("SELECT id,supplier_name,contact_no,country_id,web_site,email,address_1,address_2,address_3,address_4 FROM  lib_supplier WHERE id = $supplier_id");

   foreach($sql_supplier as $supplier_data) 
	{//contact_no 	
		$row_mst[csf('supplier_id')];
		
		if($supplier_data[csf('address_1')]!='')$address_1 = $supplier_data[csf('address_1')].','.' ';else $address_1='';
		if($supplier_data[csf('address_2')]!='')$address_2 = $supplier_data[csf('address_2')].','.' ';else $address_2='';
		if($supplier_data[csf('address_3')]!='')$address_3 = $supplier_data[csf('address_3')].','.' ';else $address_3='';
		if($supplier_data[csf('address_4')]!='')$address_4 = $supplier_data[csf('address_4')].','.' ';else $address_4='';
		if($supplier_data[csf('contact_no')]!='')$contact_no = $supplier_data[csf('contact_no')].','.' ';else $contact_no='';
		if($supplier_data[csf('web_site')]!='')$web_site = $supplier_data[csf('web_site')].','.' ';else $web_site='';
		if($supplier_data[csf('email')]!='')$email = $supplier_data[csf('email')].','.' ';else $email='';
		//if($supplier_data[csf('country_id')]!=0)$country = $supplier_data[csf('country_id')].','.' ';else $country='';
		$country = $supplier_data['country_id'];
		
		$supplier_address = $address_1;
		$supplier_country =$country;
		$supplier_phone =$contact_no;
		$supplier_email = $email;
	}
	$image_location=return_field_value("image_location","common_photo_library","file_type=1 and form_name='company_details' and master_tble_id='$data[0]'","image_location");
	$varcode_booking_no=$requ_no;
	?>
	<div style="width:1030px;">
    <table width="1000" cellspacing="0" align="center">
        <tr>
        	<td rowspan="3" width="70"><img src="../../<? echo $image_location; ?>" height="50" width="60"></td>
            <td colspan="2" style="font-size:xx-large;" align="center"><strong><? echo $company_name; ?></strong></td>
            <td rowspan="3" colspan="2" width="250" id="barcode_img_id"> </td>
        </tr>
        <tr class="form_caption">
        	<td colspan="2" align="center" style="font-size:14px"><? echo $location_name.",".$address; ?></td>  
        </tr>
        <tr>
            <td colspan="2" align="center" style="font-size:x-large"><strong><? echo $data[2]; ?></strong></td>
        </tr>
    </table>
    <table width="1000" cellspacing="0" align="center">
         <tr>
            <td width="300" ><strong>To</strong>,&nbsp;<? echo $attention; ?></td>
            <td width="175"><strong>Req. No:</strong> &nbsp;<? echo $requ_no; ?></td>
            <td width="175" ><strong>Req. Date:</strong>&nbsp;<? if($delivery_date!="" && $delivery_date!="0000-00-00") echo change_date_format($requisition_date); ?></td>
            <td width="175"><strong>Delivery. Date:</strong>&nbsp;<? if($delivery_date!="" && $delivery_date!="0000-00-00") echo change_date_format($delivery_date); ?></td>
            <td align="left"><strong>Pay Mode :</strong>&nbsp;<? echo $pay_mode[$pay_mode_id]; ?></td>
        </tr>
        <tr>
            <td ><? echo $supplier_arr[$supplier_id];  echo $supplier_address;  echo  $lib_country_arr[$country];  echo "<br> Cell :".$supplier_phone;  echo "Email :".$supplier_email;  echo "Remarks :".$remarks; ?></td>
            <td ><strong>Currency :</strong>&nbsp;<? echo $currency[$cbo_currency]; ?></td>
            <td ><strong>Source :</strong>&nbsp;<? echo $source[$source_id]; ?></td>
            <td ><strong>D/O No.:</strong>&nbsp;<? echo $do_no; ?></td>
            <td ><strong>Remarks:</strong>&nbsp;<? echo $remarks; ?></td>
        </tr>
        
        <tr>
            <td align="right" colspan="5" >&nbsp;</td>
        </tr>
    </table>
    <br>
    <table align="center" cellspacing="0" width="1000"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="110">Yarn Color</th>
            <th width="50">Count</th>
            <th width="140">Composition</th>
            <th width="30">%</th>
            <th width="70">Yarn Type</th>
            <th width="40" >UOM</th>
            <th width="70">Req Qty. </th>
            <th width="50">Rate</th> 
            <th width="80">Amount</th>
            <th width="70">OPD</th>
            <th width="70">TOD</th>
            <th width="40">Lead Time (Days)</th>
            <th width="70">Yarn Inhouse Date</th>
            <th >Remarks</th>
        </thead>
        <tbody>
		<?
		
	
		$i=1; $buy_job_sty_val="";
		$mst_id=$dataArray[0][csf('id')];
	
		$sql_dtls="Select a.id, a.mst_id, a.job_id, a.job_no, a.buyer_id, a.style_ref_no, a.color_id, a.count_id, a.composition_id, a.com_percent, a.yarn_type_id, a.yarn_inhouse_date, a.cons_uom, a.quantity, a.rate, a.amount, a.remarks from  inv_purchase_requisition_dtls a where a.mst_id='$data[1]' and a.status_active=1 and a.is_deleted=0 order by a.job_id";
		//echo $sql_dtls;
		$sql_result = sql_select($sql_dtls);
		$job_independ_check=$sql_result[0][csf("job_id")];
		$job_id_ref=array();
		$i=1;$k=1;	
		foreach($sql_result as $row)
		{
			if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
			if($job_independ_check>0)
			{
				if(!in_array($row[csf("job_id")],$job_id_ref))
				{
					$job_id_ref[]=$row[csf("job_id")];
					
					if($k!=1)
					{
						?>
                        <tr bgcolor="#CCCCCC">
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                			<td align="right" colspan="2">Job Total:</td>
                            <td align="right"><? echo number_format($job_wise_qnty,2); ?></td>
                            <td >&nbsp;</td>
                            <td align="right"><? echo number_format($job_wise_amount,4); ?></td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                            <td >&nbsp;</td>
                        </tr>
                        <?
						$job_wise_qnty=$job_wise_amount=0;
					}
					?>
					<tr bgcolor="#FFFFCC">
						<td colspan="15">Job No: <? echo $row[csf("job_no")];?> &nbsp;&nbsp;Buyer Name : <? echo $buyer_arr[$row[csf("buyer_id")]];?> &nbsp;&nbsp; Style : <? echo $row[csf("style_ref_no")];?></td>
					</tr>
					<?
					$k++;
				}
				?>
                <tr bgcolor="<? echo $bgcolor; ?>">
                    <td align="center"><? echo $i; ?></td>
                    <td align="center"><p><? echo $color_arr[$row[csf("color_id")]]; ?>&nbsp;</p></td>
                    <td align="center"><p><? echo $count_arr[$row[csf("count_id")]]; ?>&nbsp;</p></td>
                    <td ><p><? echo $composition[$row[csf("composition_id")]]; ?></p></td>
                    <td align="center"><p><? echo $row[csf("com_percent")]; ?></p></td>
                    <td align="center"><p><? echo $yarn_type[$row[csf("yarn_type_id")]]; ?></p></td>
                    <td align="center"><p><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("quantity")],2); $grand_tot_qnty+=$row[csf("quantity")]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("rate")],4,".",""); ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("amount")],4,".",""); $grand_total_val+=$row[csf("amount")];  ?></p></td>
                    <td align="center"><p><? if($buyer_job_arr[$row[csf("job_id")]]["po_received_date"]!="" && $buyer_job_arr[$row[csf("job_id")]]["po_received_date"]!="0000-00-00") echo change_date_format($buyer_job_arr[$row[csf("job_id")]]["po_received_date"]); else echo "&nbsp;"; ?></p></td>
                    <td align="center"><p><? if($buyer_job_arr[$row[csf("job_id")]]["pub_shipment_date"]!="" && $buyer_job_arr[$row[csf("job_id")]]["pub_shipment_date"]!="0000-00-00") echo change_date_format($buyer_job_arr[$row[csf("job_id")]]["pub_shipment_date"]); else echo "&nbsp;"; ?></p></td>
                    <td align="center"><p><?  $days_remian=datediff("d",$buyer_job_arr[$row[csf("job_id")]]["po_received_date"],$buyer_job_arr[$row[csf("job_id")]]["pub_shipment_date"]); if($days_remian!="")  echo $days_remian; ?></p></td>
                    <td align="center"><p><? if($row[csf("yarn_inhouse_date")]!="" && $row[csf("yarn_inhouse_date")]!="0000-00-00") echo change_date_format($row[csf("yarn_inhouse_date")]); ?></p></td>
                    <td ><p><? echo $row[csf("remarks")]; ?></p></td>
                </tr>
                <?
				$job_wise_qnty +=$row[csf("quantity")];
				$job_wise_amount +=$row[csf("amount")];
			}
			else
			{
				?>
                <tr bgcolor="<? echo $bgcolor; ?>">
                    <td align="center"><? echo $i; ?></td>
                    <td align="center"><p><? echo $color_arr[$row[csf("color_id")]]; ?>&nbsp;</p></td>
                    <td align="center"><p><? echo $count_arr[$row[csf("count_id")]]; ?>&nbsp;</p></td>
                    <td ><p><? echo $composition[$row[csf("composition_id")]]; ?></p></td>
                    <td align="center"><p><? echo $row[csf("com_percent")]; ?></p></td>
                    <td align="center"><p><? echo $yarn_type[$row[csf("yarn_type_id")]]; ?></p></td>
                    <td align="center"><p><? echo $unit_of_measurement[$row[csf("cons_uom")]]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("quantity")],2); $grand_tot_qnty+=$row[csf("quantity")]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("rate")],4,".",""); ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf("amount")],4,".",""); $grand_total_val+=$row[csf("amount")]; ?></p></td>
                    <td align="center"><p><? //echo $row[csf("com_percent")]; ?></p></td>
                    <td align="center"><p><? //echo $row[csf("com_percent")]; ?></p></td>
                    <td align="center"><p><? //echo $row[csf("com_percent")]; ?></p></td>
                    <td align="center"><p><? if($row[csf("yarn_inhouse_date")]!="" && $row[csf("yarn_inhouse_date")]!="0000-00-00") echo change_date_format($row[csf("yarn_inhouse_date")]); ?></p></td>
                    <td ><p><? echo $row[csf("remarks")]; ?></p></td>
                </tr>
                <?
			}
			//if
		}
		if($job_independ_check>0)
		{
			?>
        	<tr bgcolor="#CCCCCC">
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td align="right" colspan="2">Job Total:</td>
                <td align="right"><? echo number_format($job_wise_qnty,2); ?></td>
                <td >&nbsp;</td>
                <td align="right"><? echo number_format($job_wise_amount,4); ?></td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
                <td >&nbsp;</td>
            </tr>
            <?
		}
		?>
		</tbody>
        <tfoot>
        	<tr>
            	<th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th colspan="2">Grand Total</th>
                <th><? echo number_format($grand_tot_qnty,2); ?></th>
                <th>&nbsp;</th>
                <th><? echo number_format($grand_total_val,4); ?></th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
                
            </tr>
        </tfoot>
	</table>
    <br>
    <table  width="1000" class="rpt_table" border="1" cellpadding="0" cellspacing="0" align="center" rules="all">
        <thead>
            <tr>
                <th width="3%">Sl</th>
                <th width="97%">Terms & Condition/Note</th>
            </tr>
        </thead>
        <tbody>
        <?
        //echo "select terms_and_condition from wo_non_order_info_mst where id='$data[1]'"; 
		$lib_terms_condition_arr=return_library_array( "select id, terms from lib_terms_condition",'id','terms');
        $data_array=sql_select("select terms_and_condition from inv_purchase_requisition_mst where id='$data[1]'");
        //echo count($data_array);
        if ( count($data_array)>0)
        {
            $i=0;$k=0;
            foreach( $data_array as $row )
            {
                $term_id=explode(",",$row[csf('terms_and_condition')]);
                
                //print_r($term_id);
                $i++;
                foreach($term_id as $row_term)
                {
                    $k++;
                    echo "<tr> 
							<td>$k</td>
							<td> $lib_terms_condition_arr[$row_term]</td>
						 </tr>";
                
                }
            }
        }
        else
        {
            $i=0;
            $data_array=sql_select("select id, terms from  lib_terms_condition");// quotation_id='$data'
            //echo count($data_array)."jahid";
            foreach( $data_array as $row )
            {
                $i++;
                ?>
                <tr>
                    <td>
                    <? echo $i;?>
                    </td>
                    <td>
                    <? echo $row[csf('terms')]; ?>
                    </td>
                </tr>
                <? 
            }
        } 
        ?>
        </tbody>
    </table>
	</div>
     <script type="text/javascript" src="../../js/jquery.js"></script>
    <script type="text/javascript" src="../../js/jquerybarcode.js"></script>
    <script>
    fnc_generate_Barcode('<? echo $varcode_booking_no; ?>','barcode_img_id');
    </script>
	<?
    exit();			

}



?>