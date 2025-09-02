<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');
$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
//--------------------------------------------------------------------------------------------

if ($action=="load_drop_down_location")
{
	echo create_drop_down( "cbo_location_name", 170, "select id,location_name from lib_location where company_id='$data' and status_active =1 and is_deleted=0 order by location_name","id,location_name", 1, "-- Select Location --", 0, "" );
	exit();
}

if($action=="machineNo_popup")
{
	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$cbo_company_id=str_replace("'","",$cbo_company_id); 
	?>
    <script>
    function js_set_value(data)
    {
		var data=data.split("_");
		$("#hidden_machine_id").val(data[0]);
		$("#hidden_machine_name").val(data[1]); 
		parent.emailwindow.hide();
    }
	</script>
    
    <input type="hidden" id="hidden_machine_id" name="hidden_machine_id">
    <input type="hidden" id="hidden_machine_name" name="hidden_machine_name">
    
<? 
	 $location_name=return_library_array( "select location_name,id from  lib_location where is_deleted=0", "id", "location_name"  );
	 $floor=return_library_array( "select floor_name,id from  lib_prod_floor where is_deleted=0", "id", "floor_name"  );
	 $arr=array(0=>$location_name,1=>$floor);  
	 
	 $sql="select location_id,floor_id,machine_no,machine_group,dia_width,gauge,id from lib_machine_name where is_deleted=0 and status_active=1 and company_id='$cbo_company_id' and category_id=2";
     echo create_list_view ( "list_view", "Location Name,Floor Name,Machine No,Machine Group,Dia Width,Gauge", "150,140,100,120,80","750","300",1, $sql, "js_set_value", "id,machine_no","", 1, "location_id,floor_id,0,0,0,0", $arr, "location_id,floor_id,machine_no,machine_group,dia_width,gauge", "", 'setFilterGrid("list_view",-1);','') ;

	exit();	 
}


if($action=="mrr_popup")
{
	echo load_html_head_contents("Requisition Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);  
?>
     
<script>
	function js_set_value(data)
	{
		$("#hidden_sys_id").val(data); 
		parent.emailwindow.hide();
	}
	
	/*$(document).ready(function(e) {
		setFilterGrid('tbl_list_search',-1);
	});*/
</script>

</head>
<body>
    <div align="center" style="width:860px;">
        <form name="searchfrm" id="searchfrm">
            <fieldset style="width:855px;">
                <table cellpadding="0" cellspacing="0" width="750" border="1" rules="all" class="rpt_table">
                    <thead>
                        <th>Requisition Date Range</th>
                        <th>Search By</th>
                        <th width="250" id="search_by_td_up">Enter Requisition No</th>
                        <th>
                            <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                            <input type="hidden" name="hidden_sys_id" id="hidden_sys_id" class="text_boxes" value="">
                        </th>
                    </thead>
                    <tr class="general">
                        <td>
                            <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px;">
                        </td>
                        <td>
                            <?
                                $search_by_arr=array(1=>"Requisition No");
                                //$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";
                                echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                            ?>
                        </td>
                        <td id="search_by_td">
                            <input type="text" style="width:130px;" class="text_boxes_numeric" name="txt_search_common" id="txt_search_common" />
                        </td>
                        <td>
                            <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+'<? echo $company; ?>', 'create_requisition_search_list_view', 'search_div', 'machine_wash_issue_requisition_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                    </tr>
                </table>
                <div style="width:100%; margin-top:5px; margin-left:3px;" id="search_div" align="left"></div>
            </fieldset>
        </form>
    </div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=="create_requisition_search_list_view")
{
	$data = explode("_",$data);
	$search_string=trim($data[0]);
	$search_by=$data[1];
	$start_date =trim($data[2]);
	$end_date =trim($data[3]);
	$company =$data[4];
	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and requisition_date between '".change_date_format($start_date,"yyyy-mm-dd", "-")."' and '".change_date_format($end_date,"yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and requisition_date between '".change_date_format($start_date,"yyyy-mm-dd", "-",1)."' and '".change_date_format($end_date,"yyyy-mm-dd", "-",1)."'";
		}
	}
	else
	{
		$date_cond="";
	}
	
	$search_field_cond="";
	if($search_string!="")
	{
		$search_field_cond="and requ_prefix_num='$search_string'";
	}
	
    $company_arr = return_library_array("select id,company_name from lib_company","id","company_name");
	$machine_arr=return_library_array( "select id, machine_no from lib_machine_name",'id','machine_no');
	
	if($db_type==0) $year_field="YEAR(insert_date) as year"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY') as year";
	else $year_field="";//defined Later
	
	$sql="select id,requ_no,requ_prefix_num,$year_field,company_id,requisition_date,machine_id,method,tot_liquor from dyes_chem_issue_requ_mst where company_id=$company and requisition_basis=4 $date_cond $search_field_cond order by id";
	$result = sql_select($sql);
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="830" class="rpt_table">
        <thead>
            <th width="40">SL</th>
            <th width="130">Company</th>
            <th width="100">Requisition No</th>
            <th width="70">Year</th>
            <th width="100">Requisition Date </th>
            <th width="110">Total Liquor (ltr) </th> 
            <th width="110">Method</th> 
            <th>machine No</th>               
        </thead>
	</table>
	<div style="width:850px; max-height:250px; overflow-y:scroll" id="list_container_batch" align="left">	 
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="830" class="rpt_table" id="tbl_list_search">  
        <?
            $i=1;
            foreach ($result as $row)
            {  
                if ($i%2==0)  $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
        	?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>);"> 
                    <td width="40"><? echo $i; ?></td>
                    <td width="130"><p><? echo $company_arr[$row[csf('company_id')]]; ?></p></td>
                    <td width="100"><p><? echo $row[csf('requ_prefix_num')]; ?></p></td> 
                    <td width="70" align="center"><p><? echo $row[csf('year')]; ?></p></td>
                    <td width="100" align="center"><p><? echo change_date_format($row[csf('requisition_date')]); ?></p></td>
                    <td width="107" style="padding-right:3px" align="right"><p><? echo $row[csf('tot_liquor')]; ?></p></td>
                    <td width="110"><p><? echo $dyeing_method[$row[csf('method')]]; ?>&nbsp;</p></td>
                    <td><p><? echo $machine_arr[$row[csf('machine_id')]]; ?></p></td>
                </tr>
        	<?
            $i++;
            }
        	?>
        </table>
    </div>
<?
	exit();
}

if($action=="populate_data_from_data")
{
	$sql = sql_select("select id, requ_no, company_id, location_id, requisition_date,requisition_basis,method,machine_id,tot_liquor from dyes_chem_issue_requ_mst where id=$data");
	foreach($sql as $row)
	{
		echo "document.getElementById('txt_mrr_no').value = '".$row[csf("requ_no")]."';\n"; 
		echo "document.getElementById('update_id').value = '".$row[csf("id")]."';\n"; 
		echo "document.getElementById('cbo_company_name').value = '".$row[csf("company_id")]."';\n";  
		echo "document.getElementById('cbo_location_name').value = '".$row[csf("location_id")]."';\n";  
		echo "document.getElementById('txt_requisition_date').value = '".change_date_format($row[csf("requisition_date")])."';\n"; 
		echo "document.getElementById('cbo_receive_basis').value = '".$row[csf("requisition_basis")]."';\n"; 
		echo "document.getElementById('cbo_method').value = '".$row[csf("method")]."';\n";
		echo "document.getElementById('machine_id').value = '".$row[csf("machine_id")]."';\n"; 
		echo "document.getElementById('txt_tot_liquor').value = '".$row[csf("tot_liquor")]."';\n"; 
		
		$machine_name="";
		if($row[csf("machine_id")]>0)
		{
			$machine_name=return_field_value("machine_no","lib_machine_name","id=".$row[csf('machine_id')]);
		}
		echo "document.getElementById('txt_machine_no').value = '".$machine_name."';\n";
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_chemical_dyes_issue_requisition',1);\n";  
		exit();
	}
}

if($action=="item_details")
{
	$data=explode("**",$data);
	$company_id=$data[0];
	$update_id=$data[1];
	?>
    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="930" class="rpt_table" >
        <thead>
            <th width="40">SL</th>
            <th width="60">Prod. ID</th>
            <th width="90">Item Category</th>
            <th width="110">Group</th>
            <th width="80">Sub Group</th>
            <th width="130">Item Description</th>
            <th width="50">UOM</th>
            <th width="80">Dose Base</th>
            <th width="75">Ratio</th>
            <th width="80">Recipe Qty.</th>
            <th>Reqn. Qty.</th>
        </thead>
    </table>
    <div style="width:930px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="910" class="rpt_table" id="tbl_list_search">
            <tbody>
            <?
                $item_group_arr=return_library_array( "select id, item_name from lib_item_group", "id", "item_name" );
				if($update_id=="")
				{
					$sql="select id, item_category_id, item_group_id, sub_group_name, item_description, unit_of_measure, 1 as dose_base from product_details_master where company_id='$company_id' and item_category_id in(5,7) and status_active=1 and is_deleted=0 order by id";
				}
				else
				{
					$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.unit_of_measure, 1 as dose_base, b.id as dtls_id, b.dose_base as dose_base_curr, b.ratio, b. recipe_qnty, b.required_qnty from product_details_master a left join dyes_chem_issue_requ_dtls b on a.id=b.product_id and b.mst_id=$update_id and b.status_active=1 and b.is_deleted=0 where a.company_id='$company_id' and a.item_category_id in (5,7) and a.status_active=1 and a.is_deleted=0 order by b.id";
				}
				$i=1;
				$nameArray=sql_select( $sql );
				foreach($nameArray as $selectResult)
				{
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					if($selectResult[csf('dtls_id')]>0) $doseBase=$selectResult[csf('dose_base_curr')]; else $doseBase=$selectResult[csf('dose_base')]; 
					
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i; ?>" style="vertical-align:middle"> 
						<td width="40" align="center" id="sl_<? echo $i; ?>"><? echo $i; ?></td>
						<td width="60" id="product_id_<? echo $i; ?>"><? echo $selectResult[csf('id')]; ?>
							<input type="hidden" name="txt_prod_id[]" id="txt_prod_id_<? echo $i; ?>" class="text_boxes_numeric" style="width:38px" value="<? echo $selectResult[csf('id')];?>">
						</td>
						<td width="90"><p><? echo $item_category[$selectResult[csf('item_category_id')]]; ?></p>
							<input type="hidden" name="txt_item_cat[]" id="txt_item_cat_<? echo $i; ?>" class="text_boxes_numeric" style="width:38px" value="<? echo $selectResult[csf('item_category_id')]; ?>">
						</td>
						<td width="110" id="item_group_id_<? echo $i; ?>"><p><? echo $item_group_arr[$selectResult[csf('item_group_id')]]; ?>&nbsp;</p></td>
						<td width="80" id="sub_group_name_<? echo $i; ?>"><p><? echo $selectResult[csf('sub_group_name')]; ?>&nbsp;</p></td>
						<td width="130" id="item_description_<? echo $i; ?>"><p><? echo $selectResult[csf('item_description')]; ?></p></td> 
						<td width="50" align="center" id="uom_<? echo $i; ?>"><? echo $unit_of_measurement[$selectResult[csf('unit_of_measure')]]; ?></td>
						<td width="80" align="center" id="dose_base_<? echo $i; ?>"><? echo create_drop_down("cbo_dose_base_$i", 70, $dose_base, "", 1, "- Select Dose Base -",$doseBase,"",1); ?></td>
						<td width="75" align="center" id="ratio_<? echo $i; ?>"><input type="text" name="txt_ratio[]" id="txt_ratio_<? echo $i; ?>" class="text_boxes_numeric" style="width:60px" onKeyUp="calculate_requs_qty(1,<? echo $i; ?>)" value="<? echo $selectResult[csf('ratio')]; ?>" ></td>
						<td width="80" align="center" id="recipe_qnty_<? echo $i; ?>"><input type="text" name="txt_recipe_qnty[]" id="txt_recipe_qnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:67px" value="<? echo $selectResult[csf('recipe_qnty')]; ?>" disabled ></td>
						<td align="center" id="reqn_qnty_<? echo $i; ?>">
                            <input type="text" name="txt_reqn_qnty[]" id="txt_reqn_qnty_<? echo $i;?>" class="text_boxes_numeric" onKeyUp="calculate_requs_qty(2,<? echo $i; ?>)" value="<? echo $selectResult[csf('required_qnty')]; ?>" style="width:75px">
                            <input type="hidden" name="updateIdDtls[]" id="updateIdDtls_<? echo $i; ?>" value="<? echo $selectResult[csf('dtls_id')]; ?>">
						</td>
					</tr>
					<?
					$i++;
				}
            ?>
            </tbody>
        </table>
    </div>
<?
	exit();	
}
 
if($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	if ($operation==0)  // Insert Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		if($db_type==0) $year_cond="YEAR(insert_date)"; 
		else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
		else $year_cond="";//defined Later		
		
		$new_requ_no=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '','MWIR', date("Y",time()), 5, "select requ_no_prefix,requ_prefix_num from dyes_chem_issue_requ_mst where company_id=$cbo_company_name and requisition_basis=4 and $year_cond=".date('Y',time())." order by id desc ", "requ_no_prefix", "requ_prefix_num" ));
		$id=return_next_id( "id", "dyes_chem_issue_requ_mst", 1 ) ;
		$field_array="id,requ_no,requ_no_prefix,requ_prefix_num,company_id,location_id,requisition_date,requisition_basis,method,machine_id,tot_liquor,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_requ_no[0]."','".$new_requ_no[1]."',".$new_requ_no[2].",".$cbo_company_name.",".$cbo_location_name.",".$txt_requisition_date.",".$cbo_receive_basis.",".$cbo_method.",".$machine_id.",".$txt_tot_liquor.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

		$id_dtls=return_next_id( "id", "dyes_chem_issue_requ_dtls", 1 ) ;
		$field_array_dtls="id,mst_id,requ_no,requisition_basis,product_id,item_category,dose_base,ratio,recipe_qnty,required_qnty,req_qny_edit,seq_no,inserted_by,insert_date";
		for($i=1;$i<=$total_row;$i++)
		{
			$txt_prod_id="txt_prod_id_".$i;
			$txt_item_cat="txt_item_cat_".$i;
			$cbo_dose_base="cbo_dose_base_".$i;
			$txt_ratio="txt_ratio_".$i;
			$txt_recipe_qnty="txt_recipe_qnty_".$i;
			$txt_reqn_qnty="txt_reqn_qnty_".$i;
			$txt_reqn_qnty_edit="txt_reqn_qnty_".$i;
			$updateIdDtls="updateIdDtls_".$i;
			$txt_seq_no=$i;
			
			if($data_array_dtls!="") $data_array_dtls .=",";
			$data_array_dtls .="(".$id_dtls.",".$id.",'".$requ_no."',".$cbo_receive_basis.",".$$txt_prod_id.",".$$txt_item_cat.",".$$cbo_dose_base.",".$$txt_ratio.",".$$txt_recipe_qnty.",".$$txt_reqn_qnty.",".$$txt_reqn_qnty_edit.",".$txt_seq_no.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_dtls=$id_dtls+1;
		}
		
		//echo "10**INSERT INTO dyes_chem_issue_requ_mst (".$field_array.") VALUES ".$data_array."**".$total_row;die;
		$rID=sql_insert("dyes_chem_issue_requ_mst",$field_array,$data_array,1);
		//echo "10**INSERT INTO dyes_chem_issue_requ_dtls (".$field_array_dtls.") VALUES ".$data_array_dtls.""; 
		$rID_dtls=sql_insert("dyes_chem_issue_requ_dtls",$field_array_dtls,$data_array_dtls,1); 
		//echo "10**".($rID ."&&". $rID_dtls);die;
		//check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID && $rID_dtls)
			{
				mysql_query("COMMIT");  
				echo "0**".$new_requ_no[0]."**".$id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".$new_requ_no[0]."**".$id;
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID_dtls)
			{
				oci_commit($con); 
				echo "0**".$new_requ_no[0]."**".$id;
			}
			else
			{
				oci_rollback($con);  
				echo "10**".$new_requ_no[0]."**".$id;
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)  // Update Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array_up="location_id*requisition_date*method*machine_id*tot_liquor*updated_by*update_date";
		$data_array=$cbo_location_name."*".$txt_requisition_date."*".$cbo_method."*".$machine_id."*".$txt_tot_liquor."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$id_dtls=return_next_id( "id", "dyes_chem_issue_requ_dtls", 1 ) ;
		$field_array_dtls="id,mst_id,requ_no,requisition_basis,product_id,item_category,dose_base,ratio,recipe_qnty,required_qnty,req_qny_edit,seq_no,inserted_by,insert_date";
		for($i=1;$i<=$total_row;$i++)
		{
			$txt_prod_id="txt_prod_id_".$i;
			$txt_item_cat="txt_item_cat_".$i;
			$cbo_dose_base="cbo_dose_base_".$i;
			$txt_ratio="txt_ratio_".$i;
			$txt_recipe_qnty="txt_recipe_qnty_".$i;
			$txt_reqn_qnty="txt_reqn_qnty_".$i;
			$txt_reqn_qnty_edit="txt_reqn_qnty_".$i;
			$updateIdDtls="updateIdDtls_".$i;
			$txt_seq_no=$i;
			
			if($data_array_dtls!="") $data_array_dtls .=",";
			$data_array_dtls .="(".$id_dtls.",".$update_id.",".$txt_mrr_no.",".$cbo_receive_basis.",".$$txt_prod_id.",".$$txt_item_cat.",".$$cbo_dose_base.",".$$txt_ratio.",".$$txt_recipe_qnty.",".$$txt_reqn_qnty.",".$$txt_reqn_qnty_edit.",".$txt_seq_no.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$id_dtls=$id_dtls+1;
		}
		
		$rID=sql_update("dyes_chem_issue_requ_mst",$field_array_up,$data_array,"id",$update_id,1);
		$delete_dtls=execute_query("delete from dyes_chem_issue_requ_dtls where mst_id=$update_id",0);
		//echo "10**INSERT INTO dyes_chem_issue_requ_dtls (".$field_array_dtls.") VALUES ".$data_array_dtls."";
		$rID_dtls=sql_insert("dyes_chem_issue_requ_dtls",$field_array_dtls,$data_array_dtls,1); 
		//echo "10**".($rID ."&&". $delete_dtls ."&&". $rID_dtls);die;
		if($db_type==0)
		{
			if($rID && $rID_dtls && $delete_dtls)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'","",$txt_mrr_no)."**".str_replace("'","",$update_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$txt_mrr_no)."**".str_replace("'","",$update_id);
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID_dtls && $delete_dtls)
			{
				oci_commit($con); 
				echo "1**".str_replace("'","",$txt_mrr_no)."**".str_replace("'","",$update_id);
			}
			else
			{
				oci_rollback($con);  
				echo "10**".str_replace("'","",$txt_mrr_no)."**".str_replace("'","",$update_id);
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="chemical_dyes_issue_requisition_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	$sql="select requ_no, location_id, requisition_date, method, requisition_basis, machine_id, tot_liquor from dyes_chem_issue_requ_mst a where a.id='$data[1]' and a.company_id='$data[0]'";
	$dataArray=sql_select($sql);

	$nameArray=sql_select( "select company_name, plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
	$company_name=$nameArray[0][csf('company_name')];
	
?>
<div style="width:1000px;">
    <table width="1000" cellspacing="0" align="center" >
        <tr>
            <td colspan="10" align="center" style="font-size:xx-large"><strong><? echo $company_name; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td colspan="6" align="center" style="font-size:14px">  
				<?
					foreach ($nameArray as $result)
					{ 
					?>
						Plot No: <? echo $result['plot_no']; ?> 
						Level No: <? echo $result['level_no']?>
						Road No: <? echo $result['road_no']; ?> 
						Block No: <? echo $result['block_no'];?> 
						City No: <? echo $result['city'];?> 
						Zip Code: <? echo $result['zip_code']; ?> 
						Province No: <?php echo $result['province'];?> 
						Country: <? echo $country_arr[$result['country_id']]; ?><br> 
						Email Address: <? echo $result['email'];?> 
						Website No: <? echo $result['website'];
					}
                ?> 
            </td>  
        </tr>
        <tr>
            <td colspan="6" align="center" style="font-size:x-large"><strong><u><? echo $data[2]; ?> Report</u></strong></td>
        </tr>
    </table>
    <table width="950" cellspacing="0" align="center" >
        <tr>
        	<td width="90"><strong>Req. ID </strong></td><td width="160px"><? echo $dataArray[0][csf('requ_no')]; ?></td>
            <td width="100"><strong>Req. Date</strong></td><td width="160px"><? echo change_date_format($dataArray[0][csf('requisition_date')]); ?></td>
            <td><strong>Issue Basis</strong></td> <td><? echo $receive_basis_arr[$dataArray[0][csf('requisition_basis')]]; ?></td>
       </tr>
       <tr>
            <td><strong>Machine No</strong></td>
            <td>
				<? 
					$machine_data=sql_select("select machine_no from lib_machine_name where id='".$dataArray[0][csf("machine_id")]."'");
                	echo $machine_data[0][csf('machine_no')]; 
                ?>
            </td>
            <td><strong>Total Liq.(ltr)</strong></td><td><? echo $dataArray[0][csf("tot_liquor")]; ?></td>
            <td>Method</td><td><? echo $dyeing_method[$dataArray[0][csf("method")]]; ?></td>
        </tr>
    </table>
	<div style="width:1000px; margin-top:10px" >
        <table align="right" cellspacing="0" width="1000" border="1" rules="all" class="rpt_table" >
            <thead bgcolor="#dddddd" align="center">
                <tr bgcolor="#CCCCFF">
                    <th colspan="14" align="center"><strong>Machine Wash Issue Requisition</strong></th>
                </tr>
                <tr>   
                    <th width="40">SL</th>
                    <th width="90">Item Category</th>
                    <th width="110">Group</th>
                    <th width="130">Item Description</th>
                    <th width="50">UOM</th>
                    <th width="80">Dose Base</th>
                    <th width="75">Ratio</th>
                    <th width="80">Recipe Qty.</th>
                    <th width="80">Issue Qty.</th>
                    <th width="60" >KG</th>
                    <th width="60" >GM</th>
                    <th width="60" >MG</th>
                    <th width="70" >Avg. Rate</th>
                    <th>Issue Vaule</th>
                </tr>
            </thead>
			<?  
            	$group_arr=return_library_array( "select id,item_name from lib_item_group where item_category in (5,6,7) and status_active=1 and is_deleted=0",'id','item_name');
				$sql="select a.id, a.item_category_id, a.item_group_id, a.sub_group_name, a.item_description, a.unit_of_measure, a.avg_rate_per_unit, b.dose_base, b.ratio, b.recipe_qnty, b.req_qny_edit from product_details_master a, dyes_chem_issue_requ_dtls b where a.id=b.product_id and b.mst_id=$data[1] and b.status_active=1 and b.is_deleted=0 and a.item_category_id in (5,7) and a.status_active=1 and a.is_deleted=0 order by b.seq_no";
				$sql_result= sql_select($sql);
				$i=1; 
				foreach($sql_result as $row)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					
					$req_qny_edit=explode(".",(string)$row[csf("req_qny_edit")]);
					$iss_qnty_kg=$req_qny_edit[0];
					if($iss_qnty_kg=="") $iss_qnty_kg=0;
					
					$iss_qnty_gm=substr($req_qny_edit[1],0,3);//$rem[0]; // floor($mg/1000);
					$iss_qnty_mg=substr($req_qny_edit[1],3,3);//$rem[1];//round($mg-$iss_qnty_gm*1000);
					$iss_qnty_gm= str_pad($iss_qnty_gm,3,"0",STR_PAD_RIGHT);
					$iss_qnty_mg= str_pad($iss_qnty_mg,3,"0",STR_PAD_RIGHT);
					
					?>
                    <tr bgcolor="<? echo $bgcolor; ?>">
                        <td align="center"><? echo $i; ?></td>
                        <td><? echo $item_category[$row[csf("item_category_id")]]; ?></td>
                        <td><? echo $group_arr[$row[csf("item_group_id")]]; ?></td>
                        <td><? echo $row[csf("item_description")]; ?></td>
                        <td align="center"><? echo $unit_of_measurement[$row[csf("unit_of_measure")]]; ?></td>
                        <td><? echo $dose_base[$row[csf("dose_base")]]; ?></td>
                        <td align="center"><? echo number_format($row[csf("ratio")],6,'.',''); ?></td>
                        <td align="right"><? echo number_format($row[csf("recipe_qnty")],6,'.',''); ?></td>
                        <td align="right"><? echo number_format($row[csf("req_qny_edit")],6,'.',''); ?></td>
                        <td align="right"><? echo $iss_qnty_kg; ?></td>
                        <td align="right"><? echo $iss_qnty_gm; ?></td>
                        <td align="right"><? echo $iss_qnty_mg; ?></td>
                        <td align="right"><? echo  number_format($row[csf("avg_rate_per_unit")],6,'.',''); ?></td>
                        <td align="right"><? $req_value=$row[csf("req_qny_edit")]*$row[csf("avg_rate_per_unit")]; echo number_format($req_value,6,'.',''); ?></td>
                    </tr>
                <? 
					$i++;
					$recipe_qnty_grand+=$row[csf("recipe_qnty")];
					$req_qny_edit_grand+=$row[csf("req_qny_edit")];
					$req_value_grand+=$req_value;
				}
				?>
             <tr>
                <td colspan="7" align="right"><strong> Total :</strong></td>
                <td align="right"><?php echo number_format($recipe_qnty_grand,6,'.',''); ?></td>
                <td align="right"><?php echo number_format($req_qny_edit_grand,6,'.',''); ?></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td align="right"><?php echo number_format($req_value_grand,6,'.',''); ?></td>
            </tr> 
		</table>
        <br>
		 <?
            echo signature_table(15, $data[0], "900px");
         ?>
	</div>
</div>         
<?
exit();
}

?>