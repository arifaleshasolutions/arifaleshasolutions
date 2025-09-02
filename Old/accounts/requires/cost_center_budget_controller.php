<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
 
if ($action=="load_drop_down_acc_period")
{
	echo create_drop_down( "cbo_account_period", 160,"select id,year_start from  lib_ac_period_mst where status_active=1 and is_deleted=0 and company_id='$data' order by year_start","id,year_start", 1, "-- Select --",$selected,"show_list_view( this.value+'_'+document.getElementById('cbo_company_name').value,'populate_budget_list','populate_budget_list','requires/cost_center_budget_controller','');document.getElementById('show_load_cost_center').innerHTML='';");
}

if($action=="populate_budget_list")
{
	$data=explode("_",$data);
	$ac_code=return_library_array( "select id, ac_code from ac_coa_mst",'id','ac_code');
	$lib_ac_period_mst=return_library_array( "select id, year_start from lib_ac_period_mst",'id','year_start');
	$comp=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$arr=array (0=>$comp,1=>$lib_ac_period_mst,2=>$ac_code);
	 
	 $arr=array(3=>$row_status);
	echo  create_list_view ( "list_view", "Account Code,Account Description, Budget Amount", "200,200,150","600","220",1, "SELECT min(a.id) as mid,a.coa_id,sum(a.budget_amount) as budget_amount,b.ac_code,b.ac_description,a.cost_center_defined FROM  ac_budget_mst a, ac_coa_mst b WHERE  a.coa_id=b.id and b.costcenter_based=1 and  a.company_id='".$data[1]."' and a.year_id='".$data[0]."' group by coa_id", "show_data_function", "mid,cost_center_defined","'show_load_cost_center'", 1, "0,0,0,status_active", $arr , "budget_amount,ac_description,ac_code", "requires/cost_center_budget_controller", 'setFilterGrid("list_view",-1);' ) ;		

}
if($action=="show_load_cost_center")
{
	$data=explode("_",$data);
	$nameArray=sql_select( "select cost_center_id, budget_amount,id from ac_budget_dtls where mst_id='$data[0]' and cost_center_type='$data[2]'" );
	foreach ( $nameArray as $result )
	{
		$cost_center_budget[$result[csf("cost_center_id")]]=$result[csf("budget_amount")];
		$budget_update_id[$result[csf("cost_center_id")]]=$result[csf("id")];
	}
	if($data[2]==1) $sql="SELECT b.location_name as name,b.id FROM lib_company a, lib_location b WHERE a.id=b.company_id and a.id='$data[3]'";
	else if($data[2]==2) $sql="SELECT b.division_name as name,b.id FROM lib_company a, lib_division b WHERE a.id=b.company_id and a.id='$data[3]'";
	else if($data[2]==3) $sql="SELECT c.department_name as name,c.id FROM lib_company a, lib_division b, lib_department c WHERE a.id=b.company_id and b.id=c.division_id and b.company_id='$data[3]'";
	else if($data[2]==3) $sql="SELECT d.section_name as name,d.id FROM FROM lib_company a, lib_division b, lib_department c, lib_section d WHERE a.id=b.company_id and b.id=c.division_id and c.id=d.department_id and b.company_id='$data[3]'";
	 $allocation_center=array(1=>"Location",2=>"Division",3=>"Department",4=>"Section");
	 $nameArray=sql_select($sql);
	 echo ' <table width="400" cellspacing="2" cellpadding="0" class="rpt_table" id="tble_budget_id" >
         	<thead>
            	<tr>
                	<th>SL NO</th><th><input type="hidden" id="update_dtls_value" value="'.implode(",",$budget_update_id).'"><input type="hidden" id="budget_id" value="'.$data[0].'">'.$allocation_center[$data[2]].' Name</th><th>Amount</th>
                </tr>
            </thead>
            <tbody>';
			$i=0;
	 foreach($nameArray as $key)
	 {
		 $i++;
		 $total_amount+=$cost_center_budget[$key[csf("id")]];
		 ?>
         <tr>
                <td><? echo $i; ?></td><td><input type="hidden" name="center_id_<? echo $i; ?>" id="center_id_<? echo $i; ?>" value="<? echo $key[csf("id")]; ?>" />
                <input type="hidden" name="update_id_<? echo $i; ?>" id="update_id_<? echo $i; ?>" value="<? echo $key[csf("id")]; ?>" />
                <? echo $key[csf("name")]; ?></td><td><input type="text" name="txt_amount_<? echo $i; ?>" id="txt_amount_<? echo $i; ?>" value="<? echo $cost_center_budget[$key[csf("id")]]; ?>" class="text_boxes_numeric" />
         </tr>
         <?
	 }
	 ?>
     	<tfoot>
        	<tr>
            	<th colspan="2">Total Amount</th><th><? echo $total_amount; ?></th>
            </tr>
        </tfoot>
     <?
	 echo '</tbody>
         </table>';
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
		
		 if(str_replace("'","",$update_dtls_value)!="")
			 $ddd=execute_query("delete from ac_budget_dtls where id in (".str_replace("'","",$update_dtls_value).")");
			
		$field_array="id, mst_id, cost_center_id, budget_amount, cost_center_type";
		for($i=1;$i<=$rowCount;$i++)
		{
			$center_id = "center_id_".$i;
			$txt_amount="txt_amount_".$i;
			//$update_id="update_id_".$i;
			 
			if($id=="") $id=return_next_id( "id", "ac_budget_dtls", 1 ); else $id=$id+1;
			if ($i==1) $data_array ="(".$id.",".$budget_id.",".$$center_id.",".$$txt_amount.",".$cbo_allocation_type.")";
			else $data_array .=",(".$id.",".$budget_id.",".$$center_id.",".$$txt_amount.",".$cbo_allocation_type.")";
		}
		$rID1=sql_insert("ac_budget_dtls",$field_array,$data_array,1);
		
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