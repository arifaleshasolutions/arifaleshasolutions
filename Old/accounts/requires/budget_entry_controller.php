<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="chart_of_account_popup")
{
	echo load_html_head_contents("Popup Info","../../", 1, 1,$unicode,1);
	extract($_REQUEST);
?>
<script>
function js_set_value(id)
{
	document.getElementById('id_field').value=id;
	parent.emailwindow.hide();
}
</script>
</head> 
<input type="hidden" name="id_field" id="id_field"/>
</html>	
<?
			 //-------------------START POP UP LIST VIEW & INSERT IN ACCOUNT CODE ----------------------------------------
	 $sql="SELECT b.id,a.main_group,a.sub_group,b.ac_code,b.ac_description  FROM lib_account_group a,ac_coa_mst b WHERE a.id=b.ac_subgroup_id AND a.status_active=1 AND a.is_deleted=0  AND b.is_deleted=0 order by b.ac_code";	
		$arr=array (3=>$accounts_main_group);
		echo  create_list_view ( "list_view", "A/C Code,A/C Description,Sub Group,Main Group", "100,180,200,150","700","270",0, $sql, "js_set_value", "id","", 1, "0,0,0,main_group", $arr , "ac_code,ac_description,sub_group,main_group", "chart_of_account_controller",'setFilterGrid("list_view",-1);','0,0,0,0' ) ;
}

if ($action=="load_drop_down_acc_period")
{
	echo create_drop_down( "cbo_account_period", 160,"select id,year_start from  lib_ac_period_mst where status_active=1 and is_deleted=0 and company_id='$data' order by year_start","id,year_start", 1, "-- Select --",$selected,"show_list_view( this.value+'_'+document.getElementById('cbo_company_name').value,'populate_budget_list','populate_budget_list','requires/budget_entry_controller','');");
}

if ($action=="load_php_data_form_accode")
{
	//echo $data; die;
	$data=explode("_",$data);
	$userArray=sql_select("SELECT id,ac_subgroup_id,ac_code,ac_description,control_ac_id,costcenter_based FROM ac_coa_mst  WHERE id='".$data[0]."'"); //currency_id,income_summery_ac,original_depriciation_ac,
	foreach ($userArray as $inf)
	{
		echo "document.getElementById('cbo_sub_group').value 			= '".($inf[csf("ac_subgroup_id")])."';\n";
		echo "document.getElementById('txt_ac_code').value 				= '".($inf[csf("ac_code")])."';\n";
		echo "document.getElementById('txt_ac_code_id').value 				= '".($inf[csf("id")])."';\n";
		
		echo "document.getElementById('txt_ac_description').value 		= '".($inf[csf("ac_description")])."';\n";
		echo "document.getElementById('cbo_cost_center_based').value 	= '".($inf[csf("costcenter_based")])."';\n";		
		$userArray1=sql_select("select statement_type,sub_group,account_type,main_group from lib_account_group  where id= '".$inf[csf("ac_subgroup_id")]."' and is_deleted=0 and status_active=1");
		foreach ($userArray1 as $inf1)
		{
			echo "document.getElementById('txt_statement_type').value 		='".$accounts_statement_type[$inf1[csf("statement_type")]]."';\n";
			echo "document.getElementById('txt_main_group').value 			='".$accounts_main_group[$inf1[csf("main_group")]]."';\n";
		}
		if($data[1]!="")
		{
			//select company_id,year_id,coa_id,sum(budget_amount 	) as bamount,id from ac_budget_mst where company_id='".$data[1]."' and year_id='".$data[0]."' group by coa_id 
			//echo "select id,calculation_method,distribution_method,increase_amount_by,budget_amount,ac_period_id from ac_budget_mst where company_id='".$data[1]."' and year_id='".$data[2]."' order by id";
			$userArray2=sql_select("select id,calculation_method,distribution_method,increase_amount_by,budget_amount,ac_period_id from ac_budget_mst where company_id='".$data[1]."' and year_id='".$data[2]."' and coa_id='".$data[0]."' order by id");
			$i=1;
			$total=0;
			foreach ($userArray2 as $inf2)
			{
				if($i==1)
				{
					echo "document.getElementById('cbo_calculation_method').value 		='".$inf2[csf("calculation_method")]."';\n";
					echo "document.getElementById('cbo_distribution_method').value 			='".$inf2[csf("distribution_method")]."';\n";
					echo "document.getElementById('txt_increased_value').value 			='".$inf2[csf("increase_amount_by")]."';\n";
					echo "get_php_form_data(".$inf2[csf("calculation_method")].",'check_calculation_method', 'requires/budget_entry_controller' );\n";
				}
					echo "document.getElementById('period_id_".$i."').value 		='".$inf2[csf("ac_period_id")]."';\n";
					echo "document.getElementById('txt_current_budget_".$i."').value 			='".$inf2[csf("budget_amount")]."';\n";
					$total=$total+$inf2[csf("budget_amount")];
					if($did=="") $did=$inf2[csf("id")]; else $did=$did.",".$inf2[csf("id")];
					$i++;
			}
			echo "document.getElementById('txt_current_total').value 			='".$total."';\n";
			echo "document.getElementById('update_id').value 			='".$did."';\n";
			
		}
		 
	}
}
	
if ($action=="check_calculation_method")
{
	if ( $data==1 || $data==2 ||  $data==3)
	{
		echo "document.getElementById('cbo_distribution_method').disabled 			= '".true."';\n";
		echo "document.getElementById('txt_increased_value').disabled 			= '".true."';\n";
		echo " show_list_view(document.getElementById('cbo_account_period').value,'populate_budget_periods','populate_budget_periods','requires/budget_entry_controller','');";
	}
	else
	{
		 echo "document.getElementById('cbo_distribution_method').disabled 			= '".false."';\n";
		 echo "document.getElementById('txt_increased_value').disabled 			= '".false."';\n";
		echo " show_list_view(document.getElementById('cbo_account_period').value,'populate_budget_periods','populate_budget_periods','requires/budget_entry_controller','');";
	}
}

if($action=="populate_budget_list")
{
	$data=explode("_",$data);
	$ac_code=return_library_array( "select id, ac_code from ac_coa_mst",'id','ac_code');
	$lib_ac_period_mst=return_library_array( "select id, year_start from lib_ac_period_mst",'id','year_start');
	$comp=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$arr=array (0=>$comp,1=>$lib_ac_period_mst,2=>$ac_code);
	
	echo  create_list_view("list_view","Company Name,Acc. Year,Account Code, Current budget","150,120,120,130","600","200",0,"select company_id,year_id,coa_id,sum(budget_amount 	) as bamount,id from ac_budget_mst where company_id='".$data[1]."' and year_id='".$data[0]."' group by coa_id ","show_load_chart_of_account","coa_id,company_id,year_id", "'load_php_data_to_form'",1,"company_id,year_id,coa_id", $arr ,"company_id,year_id,coa_id,bamount","requires/chart_of_account_controller",'setFilterGrid("list_view",-1);','0,0') ;
}

if ($action=="populate_budget_periods")
{
	$nameArray=sql_select("select id,month_id,period_starting_date,period_ending_date,financial_period,mst_id from lib_ac_period_dtls where mst_id='$data' and month_id not in (0,13,14) order by month_id asc");
	?>
    <table width="850" cellpadding="0" cellspacing="0" class="rpt_table">
    	<thead>
        	<tr>
            	<th>Period Name</th><th>Current Budget</th><th>Previous Year 1</th><th>Previous Year 2</th><th>Previous Year 3</th><th>Previous Year 4</th><th>Previous Year 5</th>
            </tr>
        </thead>
        <tbody>
    
    <?
	$i=1;
	foreach ($nameArray as $inf)
	{
		
		?>
       <tr>
       		<td title="<? echo "Start Date: ".change_date_format($inf[csf("period_starting_date")])." End Date: ".change_date_format($inf[csf("period_ending_date")]); ?>"><? echo $inf[csf("financial_period")]; ?><input type="hidden" id="period_id_<? echo $i; ?>" name="period_id_<? echo $i; ?>" value="<? echo $inf[csf("id")];?>" /></td>
            <td><input name="txt_current_budget_<? echo $i; ?>" type="text" onchange="budget_distribution_process(<? echo $i; ?>)"  class="text_boxes_numeric" id="txt_current_budget_<? echo $i; ?>" maxlength="15" style="width:120px"/></td>
            <td><?  ?></td>
            <td><?  ?></td>
            <td><?  ?></td>
            <td><?  ?></td>
            <td><?  ?></td>
       </tr>
       <?
	   $i++;
	}
	?>
    	<tfoot>
        	<tr>
            	<th height="25">Period Total</th><th><input type="text" id="txt_current_total" name="txt_current_total" class="text_boxes_numeric" style="width:120px; font-weight:bold" readonly="readonly" /></th><th><? echo $total1; ?></th><th><? echo $total2; ?></th><th><? echo $total3; ?></th><th><? echo $total4; ?></th><th><? echo $total5; ?></th>
            </tr>
        </tfoot>
    <?
	echo '</tbody></table>';
}
																																																				
if ($action=="load_php_data_to_form")
{
	$nameArray=sql_select("select id,ac_dtls_code,description,mst_id from ac_coa_dtls where id='$data'");
	foreach ($nameArray as $inf)
	{
		echo "document.getElementById('txt_code_dtls').value       = '".($inf[csf("ac_dtls_code")])."';\n";    
		echo "document.getElementById('txt_description').value     = '".($inf[csf("description")])."';\n";
		echo "document.getElementById('update_id_dtls').value  		   = '".($inf[csf("id")])."';\n"; 
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_sub_ac_head',2);\n";  
	}
}
  			// Insert Here==================================================
			
if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	if ($operation==0)  
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		//==================== Insert in to first table or ac_coa_mst =========================
		if (is_duplicate_field( "id", "ac_coa_dtls", "company_id=$cbo_company_name and year_id=$cbo_account_period and coa_id=$txt_ac_code_id")==1)
		{
			echo "11**0"; 
			die;
		}
		
		$field_array="id, company_id, year_id, coa_id, calculation_method, distribution_method, increase_amount_by, ac_period_id, budget_amount, status_active, is_deleted, inserted_by, insert_date";
		for($i=1;$i<13;$i++)
		{
			$txt_current_budget = "txt_current_budget_".$i;
			$period_id="period_id_".$i;
			
			if($id=="") $id=return_next_id( "id", "ac_budget_mst", 1 ); else $id=$id+1;
			if ($i==1) $data_array ="(".$id.",".$cbo_company_name.",".$cbo_account_period.",".$txt_ac_code_id.",".$cbo_calculation_method.",".$cbo_distribution_method.",".$txt_increased_value.",".$$period_id.",".$$txt_current_budget.",1,0,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			else $data_array .=",(".$id.",".$cbo_company_name.",".$cbo_account_period.",".$txt_ac_code_id.",".$cbo_calculation_method.",".$cbo_distribution_method.",".$txt_increased_value.",".$$period_id.",".$$txt_current_budget.",1,0,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		$rID1=sql_insert("ac_budget_mst",$field_array,$data_array,0);
		
		if($db_type==0)
		{
			if( $rID1  ){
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
	else if ($operation==1)   // Update Here==========================================================================================
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		$id_arr=explode(",",str_replace("'","",$update_id));
		$field_array="company_id*year_id*coa_id*calculation_method*distribution_method*increase_amount_by*ac_period_id*budget_amount*status_active*is_deleted*updated_by*update_date";
		for($i=1;$i<13;$i++)
		{
			$txt_current_budget = "txt_current_budget_".$i;
			$period_id="period_id_".$i;
			$k=$i-1;
			$data_array_up[$id_arr[$k]] =explode(",",("".$cbo_company_name.",".$cbo_account_period.",".$txt_ac_code_id.",".$cbo_calculation_method.",".$cbo_distribution_method.",".$txt_increased_value.",".$$period_id.",".$$txt_current_budget.",1,0,".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."'"));
			 
		}
	 	$rID_up=execute_query(bulk_update_sql_statement( "ac_budget_mst", "id", $field_array, $data_array_up, $id_arr ));
		
		if($db_type==0)
		{
			if($rID_up ){
				mysql_query("COMMIT");  
				echo "1**";
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		disconnect($con);
		if($db_type==2 || $db_type==1 )
		{
			echo "1**";
		}
	}
}  
 	 
?>