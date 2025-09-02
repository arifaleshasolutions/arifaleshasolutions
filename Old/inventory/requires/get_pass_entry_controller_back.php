<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

//--------------------------------------------------------------------------------------------

if($action=="load_drop_down_chalan")
  {
	if($data==1)
	{
	?>
	  <input type="text" name="txt_chalan_no" id="txt_chalan_no" class="text_boxes" style="width:140px;" >				
	<?
	
    }
	else
	{
	  
	?>
	<input type="text" name="txt_chalan_no" id="txt_chalan_no" class="text_boxes" style="width:140px;" placeholder="Browse Or Scane" onClick="chalan_popup()">				
	<?	
	}
	
	
   }

if($action=="load_drop_down_section")
  {
	
    echo create_drop_down( "cbo_section", 150, "select id,section_name from  lib_section where department_id=$data  and status_active=1 order by section_name","id,section_name",1, "-- Select --", 0, "" ); 
	
   }


if($action=="load_drop_down_sent")
  {
	if($data==1)
	{
	           echo create_drop_down( "txt_sent_to", 150, "select id,company_name from lib_company comp where status_active=1 and is_deleted=0  order by company_name","id,company_name", 1, "-- Select Company --", $selected,"","0" );
	
    }
	else
	{
	  
	?>
            <input type="text" name="txt_sent_to" id="txt_sent_to" class="text_boxes" style="width:140px;">				
	<?	
	}
	
	
   }



//--------------------------------------------------------------------------------------------
//system id popup here----------------------// 
if ($action=="system_id_popup")
{
  	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
	extract($_REQUEST);  
?>
     
<script>
	function js_set_value(str)
	{
		alert(str);
		$("#hidden_sys_number").val(str);
		parent.emailwindow.hide(); 
	}
</script>
</head>
<body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="750" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                
                <th width="150" class="must_entry_caption">Basis</th>
                <th width="140">Gate Pass ID</th>
                <th width="250">Date Range</th>
                <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  /></th>           
            </thead>
            <tbody>
                <tr>
                    <td>
                    	<? 
							$get_pass_basis=array(1=>"Independent",2=>"Challan(Yarn)",3=>"Challan(Gray Fabric)",4=>"Challan(Finish Fabric)",5=>"Challan(General Item)",6=>"Challan(Trims)",6=>"Challan(Dyes & Chemical)",7=>"Challan(Trims)");
						echo create_drop_down( "cbo_basis", 150, $get_pass_basis,"",1, "-- Select --", 0, "load_drop_down( 'requires/get_pass_entry_controller', this.value, 'load_drop_down_chalan', 'chalan_td');" ); 
					?> 
					
                    </td>
                                    	<td> <input name="txt_get_pass" id="txt_get_pass"  style="width:140px" class="text_boxes" /></td>
   
                    <td align="center">
                        <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:100px" placeholder="From Date" />
                        <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:100px" placeholder="To Date" />
                     </td> 
                     <td align="center">
                       <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_basis').value+'_'+document.getElementById('txt_get_pass').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>, 'create_sys_search_list_view', 'search_div', 'get_pass_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                    </td>
                </tr>
                <tr>                  
                    <td align="center" height="40" valign="middle" colspan="5">
                        <? echo load_month_buttons(1);  ?>
                        <!-- Hidden field here-------->
                       <!-- input type="hidden" id="hidden_tbl_id" value="" ---->
                       
                        <input type="hidden" id="hidden_sys_number" value="hidden_sys_number" />
                      
                        <!-- ---------END-------------> 
                    </td>
                </tr>    
            </tbody>
        </table>    
        <div align="center" valign="top" id="search_div"> </div> 
        </form>
    </div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_sys_search_list_view")
{
	$ex_data = explode("_",$data);
	$basis =str_replace("'","",$ex_data[0]);
	$getpass_id = str_replace("'","",$ex_data[1]);
	$fromDate = str_replace("'","",$ex_data[2]);
	$toDate = str_replace("'","",$ex_data[3]);
	$company_id= str_replace("'","",$ex_data[4]);
	
	
 	
	if( $basis!=0 )  $basis_cond=" and basis='$basis'"; else  $basis_cond="";
	if( $getpass_id!="" )  $get_cond=" and sys_number like '%".$getpass_id."%' "; else  $get_cond="";
	
	if( $fromDate!=0 && $toDate!=0 ) $sql_cond= " and out_date  between '".change_date_format($fromDate,'yyyy-mm-dd',"-",1)."' and '".change_date_format($toDate,'yyyy-mm-dd',"-",1)."'";
	
	
	$sql = "select id,sys_number_prefix_num, sys_number,basis, sent_by, sent_to, out_date,challan_no,extract( year from insert_date) as year from  inv_gate_pass_mst	where company_id=$company_id and  status_active=1 and is_deleted=0 $basis_cond $get_cond  $sql_cond  ";
	//echo $sql; die;
	//echo $sql_cond; die;
	$get_pass_basis=array(1=>"Independent",2=>"Challan(Yarn)",3=>"Challan(Gray Fabric)",4=>"Challan(Finish Fabric)",5=>"Challan(General Item)",6=>"Challan(Trims)",6=>"Challan(Dyes & Chemical)",7=>"Challan(Trims)");
	$arr=array(2=>$get_pass_basis);
	echo create_list_view("list_view", "Gate Pass No,Year,Basis,Sent By,Sent To,Out Date,Challan No","80,80,130,100,100,90,130","800","260",0, $sql , "js_set_value", "id,sys_number", "", 1, "0,0,basis,0,0,0,0", $arr, "sys_number_prefix_num,year,basis,sent_by,sent_to,out_date,challan_no", "",'','') ;	
	exit();
	
}


if($action=="populate_master_from_data")
{
	$sql="select id, company_id,basis,department_id,section,sent_by,within_group,sent_to,out_date,challan_no,attention,returnable,time_hour,time_minute,delivery_as,est_return_date from inv_gate_pass_mst where sys_number='$data'";
	//echo $sql;
	$res = sql_select($sql);
	foreach($res as $row)
	{	
		echo "$('#cbo_company_name').val(".$row[csf("company_id")].");\n";
		echo "$('#cbo_basis').val(".$row[csf("basis")].");\n"; 
		echo "$('#cbo_department_name').val(".$row[csf("department_id")].");\n";
		echo "$('#cbo_section').val(".$row[csf("section")].");\n"; 
		echo "$('#cbo_group').val(".$row[csf("within_group")].");\n";
		echo "$('#txt_attention').val('".$row[csf("attention")]."');\n";
	    echo "$('#txt_return_date').val('".change_date_format($row[csf("est_return_date")])."');\n";	
		echo "$('#txt_sent_by').val('".$row[csf("sent_by")]."');\n";
		echo "$('#txt_sent_to').val('".$row[csf("sent_to")]."');\n";
		echo "$('#txt_rece_date').val('".change_date_format($row[csf("out_date")])."');\n";	
		echo "$('#txt_chalan_no').val('".$row[csf("challan_no")]."');\n";
		echo "$('#cbo_returnable').val('".$row[csf("returnable")]."');\n";	
		echo "$('#cbo_delevery_as').val(".$row[csf("delivery_as")].");\n";
		echo "$('#txt_start_hours').val(".$row[csf("time_hour")].");\n";	
		echo "$('#txt_start_minuties').val(".$row[csf("time_minute")].");\n"; 	
		echo "$('#update_id').val(".$row[csf("id")].");\n";	  	
		//right side list view 
		//echo "show_list_view(".$row[csf("piworeq_type")]."+'**'+".$row[csf("pi_wo_req_id")].",'show_product_listview','list_product_container','requires/get_pass_entry_controller','');\n";
	}
	exit();	
}



if ($action=="chalan_id_popup")
{
  	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
	extract($_REQUEST);  

?>
     
<script>
	function js_set_value(str)
	{
		$("#hidden_sys_number").val(str);
		//alert($("#hidden_sys_number").val())
		parent.emailwindow.hide(); 
	}
</script>
</head>
<body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="400" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                <th width="120">Search By</th>
                <th width="150" id="search_by_td_up">Chalan No</th>
           
                <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  /></th>           
            </thead>
            <tbody>
                <tr>
                	<td> 
                         <?
						    $srarch_arr=array(1=>"System ID",2=>"Challan No");
						    $dd="change_search_event(this.value, '0*0*0*0*0', '0*0*0*0*0', '../../') "; 
							echo create_drop_down( "cbo_search_by", 170, $srarch_arr,"",0, "--Select--", "",$dd,0 );
						?>
                    </td>
                 
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td>   
                   
                     <td align="center">
                       <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_search_common').value+'_'+<? echo $company; ?>+'_'+<? echo $basis; ?>, 'create_chalan_list_view', 'search_div', 'get_pass_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                    </td>
                </tr>
                <tr>                  
                    <td align="center" height="40" valign="middle" colspan="5">
                     
                        <input type="hidden" id="hidden_sys_number" value="hidden_sys_number" />
                        <!-- ---------END-------------> 
                    </td>
                </tr>    
            </tbody>
        </table>    
        <div align="center" valign="top" id="search_div"> </div> 
        </form>
    </div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_chalan_list_view")
{
	$ex_data = explode("_",$data);
	$chalan_id = $ex_data[1];
	$search_by = $ex_data[0];
	$basis = $ex_data[3];
	//echo $gateout_id;
	$company = $ex_data[2];
 	//$sql_cond="";
    if($search_by==1)
	{
	  $iss_number_cond=" and issue_number like '%".$chalan_id."%' ";
		
	}
		if($basis==2) $entry_form_cond=" and entry_form=3";
		if($basis==5) $entry_form_cond=" and entry_form=21";
		if($basis==3) $entry_form_cond=" and entry_form=16";
		if($basis==4) $entry_form_cond=" and entry_form=18";
		if($basis==6) $entry_form_cond=" and entry_form=5";
		if($basis==7) $entry_form_cond=" and entry_form=25";
	$sql = "select id,issue_number_prefix_num, issue_number,item_category, style_ref,challan_no from  inv_issue_master	where status_active=1 and is_deleted=0 $entry_form_cond  and company_id=".$company." $iss_number_cond ";
	
	//echo $sql; die;
	//echo $sql_cond; die;
	$sample_arr = return_library_array( "select id, sample_name from lib_sample",'id','sample_name');
	$arr=array(2=>$item_category);
	echo create_list_view("list_view", "Issue No,issue No prifix,Item Catagory,Style,Challan No","150,70,150,200,120","750","260",0, $sql , "js_set_value", "id,issue_number,challan_no", "", 1, "0,0,item_category,0,0", $arr, "issue_number,issue_number_prefix_num,item_category,style_ref,challan_no", "",'','') ;	
	exit();
	
}


// for buyer order


if ($action=="system_order")
{
  	echo load_html_head_contents("Popup Info","../../", 1, 1, $unicode);
	extract($_REQUEST);  

?>
     
<script>
	function js_set_value(str)
	{
		$("#hidden_order_number").val(str);
		//alert($("#hidden_sys_number").val())
		parent.emailwindow.hide(); 
	}
</script>
</head>
<body>
    <div align="center" style="width:100%;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="450" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                <th width="150">Company Name</th>
                
                <th width="150" id="search_by_td_up">Buyer Name</th>
                <th width="130">Job No</th>
                <th width="130">Style Reff.</th>
                <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  /></th>           
            </thead>
            <tbody>
                <tr>
                     <td width="150">
                        <? 
                         echo create_drop_down( "cbo_company", 150, "select id,company_name from lib_company comp where status_active=1 and is_deleted=0  order by company_name","id,company_name", 1, "-- Select Company --", $company,"","0" );
                        ?>
                    </td>
                	<td> 
                        <? 
                         	echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" ); 
                        ?>
                    </td>
                 
                    <td align="center" id="">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_job_no" id="txt_job_no" />	
                    </td>   
                       <td align="center" id="">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_style" id="txt_style" />	
                    </td>  
                     <td align="center">
                       <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_job_no').value+'_'+document.getElementById('txt_style').value+'_'+document.getElementById('cbo_buyer_name').value+'_'+<? echo $company; ?>, 'create_order_list_view', 'search_div', 'get_pass_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                    </td>
                </tr>
                <tr>                  
                    <td align="center" height="40" valign="middle" colspan="5">
                     
                        <input type="hidden" id="hidden_order_number" value="hidden_order_number" />
                        <!-- ---------END-------------> 
                    </td>
                </tr>    
            </tbody>
        </table>    
        <div align="center" valign="top" id="search_div"> </div> 
        </form>
    </div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_order_list_view")
{
	$ex_data = explode("_",$data);
	$buyer_id =str_replace("'","", $ex_data[2]);
	$company_id =str_replace("'","", $ex_data[3]);
	$style =str_replace("'","", $ex_data[1]);
	$job_no =str_replace("'","", $ex_data[0]);

 	//$sql_cond="";
    if($buyer_id!=0){  $buyer_cond=" and b.buyer_name=".$buyer_id." ";} else $buyer_cond="";
	if($style!=""){  $style_cond=" and b.style_ref_no like '%".$style."%' ";} else $style_cond="";
	if($job_no!=""){  $job_cond=" and b.job_no like '%".$job_no."%' ";} else $job_cond="";
	
	$sql = "select b.job_no_prefix_num ,extract( year from b.insert_date) as year,b.buyer_name,a.po_number,b.style_ref_no from   wo_po_details_master b, wo_po_break_down a	where a.job_no_mst=b.job_no and a.status_active=1 and a.is_deleted=0   and b.company_name=".$company_id." $buyer_cond $style_cond $job_cond ";
	
	//echo $sql; die;
	//echo $sql_cond; die;
	$buyer_arr = return_library_array( "select id, buyer_name from  lib_buyer",'id','buyer_name');
	$arr=array(2=>$buyer_arr);
	echo create_list_view("list_view", "Job NO ,Year,Buyer Name ,Style,Order","100,100,200,150,150","750","260",0, $sql , "js_set_value", "po_number", "", 1, "0,0,buyer_name,0,0", $arr, "job_no_prefix_num,year,buyer_name,style_ref_no,po_number", "",'','') ;	
	exit();
	
}

	/*	$sql = "select  b.id,b.store_id,b.cons_uom,b.cons_quantity,b.return_qnty,b.no_of_bags, b.cone_per_bag, b.weight_per_bag, b.weight_per_cone, b.dyeing_color_id,b.room,b.rack,b.self,b.bin_box,b.job_no,c.current_stock, c.allocated_qnty, c.available_qnty, c.yarn_count_id, c.yarn_comp_type1st, c.yarn_comp_percent1st, c.yarn_comp_type2nd, c.yarn_comp_percent2nd, c.yarn_type, c.color, c.brand, c.lot, c.id as prod_id
			from inv_issue_master a, inv_transaction b, product_details_master c  
			where a.id=b.mst_id and b.prod_id=c.id and b.id='$rcv_dtls_id' and b.transaction_type=2 and b.item_category=1"; */


//data save update delete here------------------------------//
if($action=="save_update_delete")
{	 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if( $operation==0 ) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN");}
				 
		if(str_replace("'","",$txt_system_id)!="") //update
		{
			$id= return_field_value("id","inv_gate_pass_mst","sys_number=$txt_system_id");//check sys id for update or insert	
			$field_array="sent_by*sent_to*out_date*challan_no*currency_id*gate_pass_no*time_hour*time_minute*updated_by*update_date*status_active*is_deleted";
			$data_array="".$cbo_sample."*".$cbo_item_category."*".$txt_sent_by."*".$txt_sent_to."*".$txt_receive_date."*".$txt_challan_no."*".$cbo_currency."*".$txt_gate_pass_no."*".$txt_start_hours."*".$txt_start_minuties."*'".$user_id."'*'".$pc_date_time."'*1*0";
			$rID=sql_update("inv_gate_pass_mst",$field_array,$data_array,"id",$id,1);	
			$return_no=str_replace("'",'',$txt_system_id);
		}
		else // new insert
 		{	
		    $id=return_next_id("id", "inv_gate_pass_mst", 1);		
			
			$new_sys_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', 'GPE', date("Y"), 5, "select sys_number_prefix,sys_number_prefix_num from inv_gate_pass_mst where company_id=$cbo_company_name and TO_CHAR(insert_date,'YYYY')=".date('Y',time())." order by sys_number_prefix_num DESC ", "sys_number_prefix", "sys_number_prefix_num" ));
			//print_r($new_sys_number);die;
			$field_array="id,sys_number_prefix,sys_number_prefix_num,sys_number,company_id,basis,department_id,section,sent_by,within_group,sent_to,out_date,attention,challan_no,time_hour,time_minute,returnable,delivery_as,est_return_date,inserted_by,insert_date,status_active,is_deleted";
			$data_array="(".$id.",'".$new_sys_number[1]."','".$new_sys_number[2]."','".$new_sys_number[0]."',".$cbo_company_name.",".$cbo_basis.",".$cbo_department_name.",".$cbo_section.",".$txt_sent_by.",".$cbo_group.",".$txt_sent_to.",".$txt_rece_date.",".$txt_attention.",".$txt_chalan_no.",".$txt_start_hours.",".$txt_start_minuties.",".$cbo_returnable.",".$cbo_delevery_as.",".$txt_return_date.",'".$user_id."','".$pc_date_time."',1,0)";
			//echo "insert into inv_gate_pass_mst($field_array)values".$data_array;die;
			$rID=sql_insert("inv_gate_pass_mst",$field_array,$data_array,1); 		
			// inv_gate_in_mst master table entry here END---------------------------------------// 
			$return_no=str_replace("'",'',$new_sys_number[0]);
		}		
 		//echo "kkk".$rID;die;			
		//inv_gate_pass_dtls details table entry here START---------------------------------------//		
		$dtlsid=return_next_id("id", "inv_gate_pass_dtls", 1);		
  		$field_array1="id,mst_id,sample_id,item_category_id,buyer_order,item_description,quantity,uom,rate,amount,remarks,inserted_by,insert_date,status_active,is_deleted";
		$data_array1="(".$dtlsid.",".$id.",".$cbo_sample.",".$cbo_item_category.",".$txt_order.",".$txt_item_description.",".$txt_quantity.",".$cbo_uom.",".$txt_rate.",".$txt_amount.",".$txt_remarks.",'".$user_id."','".$pc_date_time."',1,0)";
 		//echo $field_array."<br>".$data_array;die;
		//echo "INSERT INTO inv_gate_pass_dtls(".$field_array1.") VALUES ".$data_array1;die;
 		$dtlsrID=sql_insert("inv_gate_pass_dtls",$field_array1,$data_array1,1); 		
		//inv_gate_in_dtls details table entry here END---------------------------------------// 
		
			 
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);
	/*	if($db_type==0)
			{
				if($rID && $dtlsrID)
				{
					mysql_query("COMMIT");  
					echo "0**"."**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					//echo "10**";
					echo "10**"."**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
				}
		
			}*/
			if($db_type==2)
			{	
				if($rID && $dtlsrID)
				{
					oci_commit($con);
					echo "0**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
				}
				else
				{
					
					oci_rollback($con);
					echo "10**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
				}
			}
		disconnect($con);
		die;
				
	}	
	else if ($operation==1) // Update Here----------------------------------------------------------
	{
		$con = connect();		
		if($db_type==0)	{ mysql_query("BEGIN"); }
		//table lock here 
		check_table_status( $_SESSION['menu_id'],0);
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		//check update id
		if( str_replace("'","",$txt_system_id) == "")
		{
			echo "15";exit(); 
		}
		//inv_gate_in_mst master table UPDATE here START----------------------//	
			$field_array="department_id*section*sent_by*within_group*sent_to*attention*out_date*returnable*time_hour*time_minute*delivery_as*est_return_date*updated_by*update_date*status_active*is_deleted";
			$data_array="".$cbo_department_name."*".$cbo_section."*".$txt_sent_by."*".$cbo_group."*".$txt_sent_to."*".$txt_attention."*".$txt_rece_date."*".$cbo_returnable."*".$txt_start_hours."*".$txt_start_minuties."*".$cbo_delevery_as."*".$txt_return_date."*'".$user_id."'*'".$pc_date_time."'*1*0";
 		//echo $field_array."<br>".$data_array;die;
		
/*		
function sql_update2($strTable,$arrUpdateFields,$arrUpdateValues,$arrRefFields,$arrRefValues,$commit)
{
	$strQuery = "UPDATE ".$strTable." SET ";
	$arrUpdateFields=explode("*",$arrUpdateFields);
	$arrUpdateValues=explode("*",$arrUpdateValues);	
	
	if(is_array($arrUpdateFields))
	{
		$arrayUpdate = array_combine($arrUpdateFields,$arrUpdateValues);
		$Arraysize = count($arrayUpdate);
		$i = 1;
		foreach($arrayUpdate as $key=>$value):
			$strQuery .= ($i != $Arraysize)? $key."=".$value.", ":$key."=".$value." WHERE ";
			$i++;
		endforeach;
	}
	else
	{
		$strQuery .= $arrUpdateFields."=".$arrUpdateValues." WHERE ";
	}
	$arrRefFields=explode("*",$arrRefFields);
	$arrRefValues=explode("*",$arrRefValues);	
	if(is_array($arrRefFields))
	{
		$arrayRef = array_combine($arrRefFields,$arrRefValues);
		$Arraysize = count($arrayRef);
		$i = 1;
		foreach($arrayRef as $key=>$value):
			$strQuery .= ($i != $Arraysize)? $key."=".$value." AND ":$key."=".$value."";
			$i++;
		endforeach;
	}
	else
	{
		$strQuery .= $arrRefFields."=".$arrRefValues."";
	}
	
	global $con;
	echo $strQuery; die;
	 //return $strQuery; die;
	$stid =  oci_parse($con, $strQuery);
	$exestd=oci_execute($stid,OCI_NO_AUTO_COMMIT);
	if ($exestd) 
		return "1";
	else 
		return "0";
	
	die;
	if ( $commit==1 )
	{
		if (!oci_error($stid))
		{
			oci_commit($con); 
			return "1";
		}
		else
		{
			oci_rollback($con);
			return "10";
		}
	}
	else
		return 1;
	die;
}
*/
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
 		$rID=sql_update("inv_gate_pass_mst",$field_array,$data_array,"id",$update_id,1);	
		//inv_gate_in_mst master table UPDATE here END---------------------------------------// 
		
		//inv_gate_in_dtls details table UPDATE here START-----------------------------------//			
 		$field_array1 = "item_description*quantity*uom*rate*amount*remarks*updated_by*update_date*status_active*is_deleted";
 		$data_array1 = "".$txt_item_description."*".$txt_quantity."*".$cbo_uom."*".$txt_rate."*".$txt_amount."*".$txt_remarks."*'".$user_id."'*'".$pc_date_time."'*1*0";
		//echo $field_array."<br>".$data_array;die;
 		$dtlsrID = sql_update("inv_gate_pass_dtls",$field_array1,$data_array1,"id",$update_dtls_id,1); 
		//inv_gate_in_dtls details table UPDATE here END-----------------------------------//
 		
		//release lock table
		//check_table_status( $_SESSION['menu_id'],0);
	if($db_type==0)
		{	
			if($rID && $dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "1**"."**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**"."**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
			}
		}
		if($db_type==2)
			{	
				if($rID && $dtlsrID)
				{
					oci_commit($con);
					echo "1**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
				}
				else
				{
					
					oci_rollback($con);
					echo "10**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
				}
			}
		disconnect($con);
		die;
		
 	}
	else if ($operation==2) // Delete Here----------------------------------------------------------
	{
		$con = connect(); 
		if($db_type==0)	{ mysql_query("BEGIN"); }
		// master table delete here---------------------------------------
	
 		$rID = sql_update("inv_gate_pass_mst",'status_active*is_deleted','0*1',"id",$update_id,1);
		$dtlsrID = sql_update("inv_gate_pass_dtls",'status_active*is_deleted','0*1',"mst_id",$update_id,1);
		
			if($db_type==2)
			{	
				if($rID && $dtlsrID)
				{
					oci_commit($con);
					echo "2**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
				}
				else
				{
					
					oci_rollback($con);
					echo "10**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$update_id);
				}
			}
			if($db_type==0)
			{
				if($rID && $dtlsrID)
				{
					mysql_query("COMMIT");  
					echo "2**"."**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$id);
				}
				else
				{
					mysql_query("ROLLBACK"); 
					echo "10**"."**".str_replace("'",'',$txt_system_id)."**".str_replace("'",'',$id);
				}
				
			}
		disconnect($con);
		die;
	}		
}


if($action=="show_update_list_view")
{
	
 	$sql = "select a.id,a.item_category_id,a.item_description,a.quantity,a.uom,a.rate,a.amount,a.remarks,a.buyer_order  from  inv_gate_pass_dtls a where  a.mst_id='$data'"; 
	//echo $sql;
	
	
	
	?>
	   <table align="center" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
              <th width="100" align="center">Item Category</th>
            <th width="200" align="center">Item Description</th>
            <th width="70" align="center">UOM</th>
            <th width="80" align="center">Quantity</th>
            <th width="80" align="center">Rate</th> 
            <th width="80" align="center">Amount </th>
            <th width="100" align="center">Buyer Order </th>
            <th width="150" align="center">Remarks</th>
        </thead>
	
	<?
	
	    $result=sql_select($sql);
	    $i=1;
		foreach($result as $row)
			{
				
		
				
				if ($i%2==0)  
					$bgcolor="#E9F3FF";
				else
					$bgcolor="#FFFFFF";
					?>
					<tr bgcolor="<? echo $bgcolor; ?>"  onClick='get_php_form_data("<? echo $row[csf("id")];?>","child_form_update_data","requires/get_pass_entry_controller")' style="cursor:pointer">
						<td><? echo $i; ?></td>
                        <td><?  echo $item_category[ $row[csf('item_category_id')]]; ?></td>
						<td><?  echo $row[csf('item_description')]; ?></td>
						<td align="center"><? echo $unit_of_measurement[$row[csf('uom')]]; ?></td>
						<td align="right"><? echo $row[csf('quantity')]; ?></td>
						<td align="right"><? echo number_format($row[csf('rate')],2,'.',''); ?></td>
						<td align="right"><? echo number_format($row[csf('amount')],2,'.',''); ?></td>
						<td align="center"><? echo $row[csf('buyer_order')]; ?></td>
						<td><? echo $row[csf('remarks')]; ?></td>
					</tr>
				<?php
			$i++;
			}
	?>
    </table>
    <?
 
		
}

if($action=="child_form_update_data")
{
	

	
	$sql = "select a.id,sample_id,a.item_category_id,a.item_description,a.quantity,a.uom,a.rate,a.amount,a.remarks,a.buyer_order  from  inv_gate_pass_dtls a where  a.id='$data'";
	//echo $sql;
	$result = sql_select($sql);
	
	foreach($result as $row)
	{
        echo "$('#cbo_sample').val(".$row[csf("sample_id")].");\n";
		echo "$('#cbo_item_category').val('".$row[csf("item_category_id")]."');\n";
		echo "$('#txt_item_description').val('".$row[csf("item_description")]."');\n";
		echo "$('#txt_quantity').val(".$row[csf("quantity")].");\n";
		echo "$('#cbo_uom').val(".$row[csf("uom")].");\n";
		echo "$('#txt_rate').val(".$row[csf("rate")].");\n";
		echo "$('#txt_amount').val(".$row[csf("amount")].");\n";
		echo "$('#txt_order').val(".$row[csf("buyer_order")].");\n";		
 		echo "$('#txt_remarks').val('".$row[csf("remarks")]."');\n";
		
		echo "$('#update_dtls_id').val(".$row[csf("id")].");\n";		
	    echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_getpass_entry',1);\n"; 
		
	}
	exit();
}


if($action=="show_dtls_list_view")
{
	
 	$sql = "select a.id,a.transaction_type,a.item_category,b.product_name_details,a.cons_rate,a.cons_quantity,a.cons_uom ,a.cons_amount,a.remarks  from inv_transaction a, product_details_master b where a.prod_id=b.id and a.mst_id='$data' and a.transaction_type=2"; 
	//echo $sql;
	
	$arr=array(2=>$unit_of_measurement);
	
	?>
	   <table align="center" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
              <th width="100" align="center">Item Category</th>
            <th width="200" align="center">Item Description</th>
            <th width="70" align="center">UOM</th>
            <th width="80" align="center">Quantity</th>
            <th width="80" align="center">Rate</th> 
            <th width="80" align="center">Amount </th>
            <th width="100" align="center">Buyer Order </th>
            <th width="150" align="center">Remarks</th>
        </thead>
	
	<?
	
	    $result=sql_select($sql);
	    $i=1;
		foreach($result as $row)
			{
				
				$sql_order=sql_select("select b.id as po_id,b.po_number from order_wise_pro_details a, wo_po_break_down b where a.po_breakdown_id=b.id and a.trans_id=".$row[csf('id')]." and trans_type=2");
				
				foreach($sql_order as $row_order)
				{
				$order_number=$row_order[csf('po_number')];	
				$order_id=$row_order[csf('po_id')];	
				}
				//var_dump($sql_order);
				if ($i%2==0)  
					$bgcolor="#E9F3FF";
				else
					$bgcolor="#FFFFFF";
					?>
					<tr bgcolor="<? echo $bgcolor; ?>"  onClick='get_php_form_data("<? echo $row[csf("id")]."**".$row[csf("transaction_type")]."**".$order_id;?>","child_form_input_data","requires/get_pass_entry_controller")' style="cursor:pointer">
						<td><? echo $i; ?></td>
                        <td><?  echo $item_category[ $row[csf('item_category')]]; ?></td>
						<td><?  echo $row[csf('product_name_details')]; ?></td>
						<td align="center"><? echo $unit_of_measurement[$row[csf('cons_uom')]]; ?></td>
						<td align="right"><? echo $row[csf('cons_quantity')]; ?></td>
						<td align="right"><? echo number_format($row[csf('cons_rate')],2,'.',''); ?></td>
						<td align="right"><? echo number_format($row[csf('cons_amount')],2,'.',''); ?></td>
						<td align="center"><? echo $order_number; ?></td>
						<td><? echo $row[csf('remarks')]; ?></td>
					</tr>
				<?php
			$i++;
			}
	?>
    </table>
    <?
 
		
} 
if($action=="child_form_input_data")
{
	$data=explode("**",$data);
	$id=return_field_value("po_number","wo_po_break_down","id=$data[2]");	
	//echo $id;die;
	$sql="select a.id,a.item_category,b.product_name_details ,a.cons_quantity,a.cons_uom,a.cons_rate,a.cons_amount,a.remarks from inv_transaction a,product_details_master b where a.prod_id=b.id and a.id=$data[0] and a.transaction_type=$data[1]"; 
	//echo $sql;
	$result = sql_select($sql);
	
	foreach($result as $row)
	{
		//$sql_po="select po_number from wo_po_break_down where 
		echo "$('#cbo_item_category').val('".$row[csf("item_category")]."');\n";
		echo "$('#txt_item_description').val('".$row[csf("product_name_details")]."');\n";
		echo "$('#txt_quantity').val(".$row[csf("cons_quantity")].");\n";
		echo "$('#cbo_uom').val(".$row[csf("cons_uom")].");\n";
		echo "$('#txt_rate').val(".$row[csf("cons_rate")].");\n";
		echo "$('#txt_amount').val(".$row[csf("cons_amount")].");\n";
		echo "$('#txt_order').val(".$id.");\n";		
 		echo "$('#txt_remarks').val('".$row[csf("remarks")]."');\n";
		//update id here
		//echo "$('#update_id').val(".$row[csf("id")].");\n";		
	
		
	}
	exit();
}

if ($action=="get_out_entry_print")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	//print_r ($data);
	
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$supplier_library=return_library_array( "select id,supplier_name from  lib_supplier", "id","supplier_name"  );
	$store_library=return_library_array( "select id, store_name from   lib_store_location", "id", "store_name"  );
	$sample_library=return_library_array( "select id, sample_name from  lib_sample", "id", "sample_name"  );
	
	$sql="select id, sys_number,company_id,item_category_id, sent_by, sent_to, out_date, challan_no, time_hour, time_minute from   inv_gate_pass_mst where company_id='$data[0]' and sys_number='$data[1]' and status_active=1 and is_deleted=0 ";
	echo $sql;
	$dataArray=sql_select($sql);
?>
<div style="width:930px;" align="center">
    <table width="900" cellspacing="0" align="center" border="0">
        <tr>
            <td colspan="7" align="center" style="font-size:xx-large"><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
            <td colspan="7" align="center">
				<?
				//echo "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]";
					$nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
					foreach ($nameArray as $result)
					{ 
					?>
						Plot No: <? echo $result[csf('plot_no')]; ?> 
						Level No: <? echo $result[csf('level_no')]?>
						Road No: <? echo $result[csf('road_no')]; ?> 
						Block No: <? echo $result[csf('block_no')];?> 
						City No: <? echo $result[csf('city')];?> 
						Zip Code: <? echo $result[csf('zip_code')]; ?> 
						Province No: <?php echo $result[csf('province')];?> 
						Country: <? echo $country_arr[$result[csf('country_id')]]; ?><br> 
						Email Address: <? echo $result[csf('email')];?> 
						Website No: <? echo $result[csf('website')];
					}
                ?> 
            </td>
        </tr>
        <tr>
            <td colspan="7" align="center" style="font-size:x-large"><strong><u><? echo $data[2]; ?> Challan</u></strong></td>
        </tr>
        <tr>
            <td width="160"><strong>System ID:</strong></td> <td width="175px"><? echo $dataArray[0][csf('sys_number')]; ?></td>
            <td width="120"><strong>Basis:</strong></td><td width="175px" ><? echo $sample_library[$dataArray[0][csf('sample_id')]]; ?></td>
            <td width="125"><strong>Challan/System No:</strong></td><td width="175px" colspan="2"><? echo  $item_category[$dataArray[0][csf('item_category_id')]]; ?></td>
        </tr>
        <tr>
            
            <td><strong>Sent By:</strong></td> <td width="175px"><? echo $dataArray[0][csf('sent_by')]; ?></td>
            <td><strong>Sent To:</strong></td><td width="175px" ><? echo $dataArray[0][csf('sent_to')]; ?></td>
            <td><strong>Out Date:</strong></td><td width="175px" colspan="2"><? echo change_date_format($dataArray[0][csf('out_date')]); ?></td>
        </tr>
        <tr>
            <td><strong>Challan No :</strong></td><td width="175px"><? echo $dataArray[0][csf('challan_no')]; ?></td>
            <td><strong>Gate Pass No:</strong></td><td width="175px"><? echo $dataArray[0][csf('gate_pass_no')]; ?></td>
            <td><strong>Out-Time:</strong></td><td width="85px" ><? echo $dataArray[0][csf('time_hour')]." HH"; ?></td><td width="85px"><? echo $dataArray[0][csf('time_minute')]." Min"; ?></td>
        </tr>
         <tr>
            <td><strong>Challan No :</strong></td><td width="175px"><? echo $dataArray[0][csf('challan_no')]; ?></td>
            <td><strong>Gate Pass No:</strong></td><td width="175px"><? echo $dataArray[0][csf('gate_pass_no')]; ?></td>
            <td><strong>Out-Time:</strong></td><td width="85px" ><? echo $dataArray[0][csf('time_hour')]." HH"; ?></td><td width="85px"><? echo $dataArray[0][csf('time_minute')]." Min"; ?></td>
        </tr>
        <tr>
               <td><strong>Bar Code:</strong></td><td  colspan="3" id="barcode_img_id"></td>
               
        </tr>
    </table>
    <br>
    <table align="center" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="100" align="center">Item Category</th>
            <th width="100" align="center">Sample</th>
            <th width="200" align="center">Item Description</th>
            <th width="50" align="center">UOM</th>
            <th width="80" align="center">Quantity</th>
            <th width="80" align="center">Rate</th> 
            <th width="80" align="center">Amount </th>
            <th width="150" align="center">Remarks</th>
        </thead>
<?
    $i=1;
	$gate_id=$dataArray[0][csf('id')];
	$sql_dtls= " select id,item_category_id,sample_id, item_description, quantity, uom, rate, amount, remarks from  inv_gate_pass_dtls where mst_id=$gate_id and status_active=1 and is_deleted=0 ";
	//echo $sql_dtls;
	$sql_result=sql_select($sql_dtls);
	
	foreach($sql_result as $row)
	{
		if ($i%2==0)  
			$bgcolor="#E9F3FF";
		else
			$bgcolor="#FFFFFF";
			?>
			<tr bgcolor="<? echo $bgcolor; ?>">
                <td><? echo $i; ?></td>
                <td><?  echo $row[csf('item_category_id')]; ?></td>
                <td><?  echo $row[csf('sample_id')]; ?></td>
                <td><?  echo $row[csf('item_description')]; ?></td>
                <td align="center"><? echo $unit_of_measurement[$row[csf('uom')]]; ?></td>
                <td align="right"><? echo $row[csf('quantity')]; ?></td>
                <td align="right"><? echo number_format($row[csf('rate')],2,'.',''); ?></td>
                <td align="right"><? echo number_format($row[csf('amount')],2,'.',''); ?></td>
                <td><? echo $row[csf('remarks')]; ?></td>
			</tr>
		<?php
    $i++;
    }
	?>
      </table>
</div>
<div>
		<?
        	echo signature_table(34, $data[0], "900px");
        ?>
</div> 
 <script type="text/javascript" src="../../js/jquery.js"></script>
      <script type="text/javascript" src="../../js/jquerybarcode.js"></script>
     <script>

	function generateBarcode( valuess ){
		   
			var value = valuess;//$("#barcodeValue").val();
		 // alert(value)
			var btype = 'code39';//$("input[name=btype]:checked").val();
			var renderer ='bmp';// $("input[name=renderer]:checked").val();
			 
			var settings = {
			  output:renderer,
			  bgColor: '#FFFFFF',
			  color: '#000000',
			  barWidth: 1,
			  barHeight: 30,
			  moduleSize:5,
			  posX: 10,
			  posY: 20,
			  addQuietZone: 1
			};
			$("#barcode_img_id").html('11');
			 value = {code:value, rect: false};
			
			$("#barcode_img_id").show().barcode(value, btype, settings);
		  
		} 
  
	 generateBarcode('<? echo $data[1]; ?>');
	 
	 
	 </script>
            
    
   
<?

exit();
}

?>