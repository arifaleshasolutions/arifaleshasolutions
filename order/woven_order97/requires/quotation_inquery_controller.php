<? 

header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
include('../../../includes/common.php');
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$permission=$_SESSION['page_permission'];

//---------------------------------------------------- Start---------------------------------------------------------------------------

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 172, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );
} 



if($action=="mrr_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);  
?>
     
<script>
	function js_set_value(mrr)
	{
 		$("#hidden_issue_number").val(mrr); // mrr number
		parent.emailwindow.hide();
	}
</script>

</head>

<body>
<div align="center" style="width:100%;" >
<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
	<table width="500" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
            <thead>
                    <th colspan="4"> </th>
                    <th  >
                      <?
                       echo create_drop_down( "cbo_string_search_type", 140, $string_search_type,'', 1, "--Searching Type--" );
                      ?>
                    </th>
                   <th colspan="3" > </th>     
           </thead>
            <thead>
                <tr> 
                   <th width="150">Company Name</th>               	 
                    <th width="150">Buyer Name</th>
                    <th width="100">Inquery ID</th>
                    <th width="80">Year</th>
                    <th width="150" >Style Reff.</th>
                    <th width="100" >Request No</th>
                    <th width="100">Inquery Date </th>
                    <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:80px" class="formbutton"  /></th>           
                </tr>
            </thead>
            <tbody>
                <tr>
                <td>
                    <?
                        echo create_drop_down( "cbo_company_name", 150, "select comp.id,comp.company_name from lib_company comp where comp.status_active =1 and comp.is_deleted=0 $company_cond order by company_name","id,company_name", 1, "-- Select Company --", $company, "",1);
                     ?> 
                
                
                </td>
                    <td>
                        <?  
							echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );
                        ?>
                    </td>
                    
                 
                    <td width="" align="center" >				
                        <input type="text" style="width:80px" class="text_boxes"  name="txt_inquery_id" id="txt_inquery_id" />	
                    </td>
                       <td>
                         <? 
                            echo create_drop_down( "cbo_year", 70, $year,"", 1, "- Select- ", date('Y'), "" );
                         ?>	
                      
                    </td>
                    <td width="" align="center" >				
                        <input type="text" style="width:120px" class="text_boxes"  name="txt_style" id="txt_style" />	
                    </td>
                    <td width="" align="center" >				
                        <input type="text" style="width:80px" class="text_boxes"  name="txt_requst_no" id="txt_requst_no" />	
                    </td>    
                    <td align="center">
                        <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:80px" placeholder="  Date" />
                        
                    </td> 
                    <td align="center">
                        <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view (document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('txt_style').value+'_'+document.getElementById('txt_date_from').value+'_'+<? echo $company; ?>+'_'+document.getElementById('txt_inquery_id').value+'_'+document.getElementById('cbo_year').value+'_'+document.getElementById('txt_requst_no').value+'_'+document.getElementById('cbo_string_search_type').value, 'create_mrr_search_list_view', 'search_div', 'quotation_inquery_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:80px;" />				
                    </td>
            </tr>
        	<tr>                  
            	<td align="center" height="40" valign="middle" colspan="7">
				
                    <!-- Hidden field here-------->
                     <input type="hidden" id="hidden_issue_number" value="" />
                    <!-- ---------END------------->
                </td>
            </tr>    
            </tbody>
         </tr>         
        </table>    
        <div align="center" valign="top" id="search_div"> </div> 
        </form>
   </div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}



if($action=="create_mrr_search_list_view")
{
	
	$ex_data = explode("_",$data);
	$txt_buyer = $ex_data[0];
	$txt_style = $ex_data[1];
	$inq_date = $ex_data[2];
	$company = $ex_data[3];
    if($company==0) $company_name=""; else $company_name=" and company_id=$company";
	if($txt_buyer==0) $buyer_name=""; else $buyer_name="and buyer_id=$txt_buyer";
	if($db_type==0) $year_cond=" and SUBSTRING_INDEX(`insert_date`, '-', 1)=$ex_data[5]";
	if($db_type==2) $year_cond=" and to_char(insert_date,'YYYY')=$ex_data[5]";
	if( $inq_date!="" )  $inquery_date.= " and inquery_date='".change_date_format($inq_date,'yyyy-mm-dd',"-",1)."'";
	
	$sql_cond='';
	$inquery_id_cond='';
	$request_no='';
	if($ex_data[7]==1)
		{
			
		   if(str_replace("'","",$txt_style)!="")  $sql_cond="and  style_refernce='".str_replace("'","",$txt_style)."'";
		   if (trim($ex_data[4])!="")  $inquery_id_cond=" and system_number_prefix_num='$ex_data[4]'  $year_cond"; 
		   if (trim($ex_data[6])!="") $request_no=" and buyer_request='$ex_data[6]'"; 
		}
	
	if($ex_data[7]==4 || $ex_data[7]==0)
		{
		  if(str_replace("'","",$txt_style)!="")  $sql_cond="and  style_refernce like '%".str_replace("'","",$txt_style)."%' ";
		  if (trim($ex_data[4])!="") $inquery_id_cond=" and system_number_prefix_num like '%$ex_data[4]%' $year_cond";
		  if (trim($ex_data[6])!="") $request_no=" and buyer_request like '%$ex_data[6]%' ";
		}
	
	if($ex_data[7]==2)
		{
		  if(str_replace("'","",$txt_style)!="")  $sql_cond="and  style_refernce like '".str_replace("'","",$txt_style)."%' ";
		  if (trim($ex_data[4])!="") $inquery_id_cond=" and system_number_prefix_num like '$ex_data[4]%' $year_cond";
		  if (trim($ex_data[6])!="") $request_no=" and buyer_request like '$ex_data[6]%' "; 
		}
	
	if($ex_data[7]==3)
		{
		  if(str_replace("'","",$txt_style)!="")  $sql_cond="and  style_refernce like '%".str_replace("'","",$txt_style)."' ";
		  if (trim($ex_data[4])!="") $inquery_id_cond=" and system_number_prefix_num like '%$ex_data[4]' $year_cond"; 
		  if (trim($ex_data[6])!="") $request_no=" and buyer_request like '%$ex_data[6]' "; 
		}
	$buyer_arr = return_library_array("select id,buyer_name from  lib_buyer ","id","buyer_name");
	$company_arr = return_library_array("select id,company_name from lib_company","id","company_name");
	$arr=array(0=>$company_arr,1=>$buyer_arr,8=>$row_status);
	 $sql = "select system_number_prefix_num,system_number,buyer_request, company_id,buyer_id,season,inquery_date,style_refernce,status_active,extract(year from insert_date) as year ,id from wo_quotation_inquery where is_deleted=0 $company_name $buyer_name $sql_cond $inquery_id_cond $request_no $inquery_date  order by system_number_prefix_num ";
	//echo $sql;
	echo create_list_view("list_view", "Company Name,Buyer Name,Inquery ID,Year,Request No,Style Reff., Inquery Date,Season,Status","120,120,70,50,70,120,90,120,100","920","260",0, $sql , "js_set_value", "system_number,id", "", 1, "company_id,buyer_id,0,0,0,0,0,0,status_active", $arr, "company_id,buyer_id,system_number_prefix_num,year,buyer_request,style_refernce,inquery_date,season,status_active", "",'','0') ;
	?>
	</body>           
	<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>
	<?
}


if($action=="populate_data_from_data")
{
	$data=explode("**",$data);
	
	$sql = sql_select("select  id,company_id,buyer_id,season,inquery_date,style_refernce,
actual_sam_send_date,actual_req_quot_date,buyer_request,status_active,remarks,dealing_marchant,gmts_item,est_ship_date,fabrication,offer_qty,color,req_quotation_date,target_sam_sub_date from wo_quotation_inquery where system_number='$data[0]' order by id");
	
	foreach($sql as $row)
	{
		echo "document.getElementById('cbo_company_name').value = '".$row[csf("company_id")]."';\n"; 
		echo "document.getElementById('cbo_buyer_name').value = '".$row[csf("buyer_id")]."';\n"; 
		echo "document.getElementById('txt_style_ref').value = '".$row[csf("style_refernce")]."';\n";
		echo "document.getElementById('txt_remarks').value = '".$row[csf("remarks")]."';\n";
		echo "document.getElementById('cbo_dealing_merchant').value = ".$row[csf("dealing_marchant")].";\n";
		echo "document.getElementById('txt_season').value = '".$row[csf("season")]."';\n";
		echo "document.getElementById('txt_inquery_date').value = '".change_date_format($row[csf("inquery_date")],"dd-mm-yyyy","-")."';\n"; 
		echo "document.getElementById('txt_request_no').value = '".$row[csf("buyer_request")]."';\n";
		echo "document.getElementById('cbo_status').value = '".$row[csf("status_active")]."';\n";
		echo "document.getElementById('update_id').value = '".$row[csf("id")]."';\n";
		
		
		echo "document.getElementById('cbo_gmt_item').value = '".$row[csf("gmts_item")]."';\n"; 
		echo "document.getElementById('txt_est_ship_date').value = '".change_date_format($row[csf("est_ship_date")],"dd-mm-yyyy","-")."';\n"; 
		echo "document.getElementById('txt_fabrication').value = '".$row[csf("fabrication")]."';\n";
		echo "document.getElementById('txt_offer_qty').value = '".$row[csf("offer_qty")]."';\n";
		echo "document.getElementById('txt_color').value = '".$row[csf("color")]."';\n";
		echo "document.getElementById('txt_req_quot_date').value = '".change_date_format($row[csf("req_quotation_date")],"dd-mm-yyyy","-")."';\n";
		echo "document.getElementById('txt_target_samp_date').value = '".change_date_format($row[csf("target_sam_sub_date")],"dd-mm-yyyy","-")."';\n";
		
		echo "document.getElementById('txt_actual_sam_send_date').value = '".change_date_format($row[csf("actual_sam_send_date")],"dd-mm-yyyy","-")."';\n";
		echo "document.getElementById('txt_actual_req_quot_date').value = '".change_date_format($row[csf("actual_req_quot_date")],"dd-mm-yyyy","-")."';\n";
		
	}
}

if ($action=="save_update_delete")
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
		
		$id=return_next_id( "id", "wo_quotation_inquery", 1 ) ;
		$new_system_id=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', 'QIN', date("Y",time()), 5, "select system_number_prefix, system_number_prefix_num from wo_quotation_inquery where company_id=$cbo_company_name  and extract(year from insert_date)=".date('Y',time())." order by system_number_prefix_num desc ", "system_number_prefix", "system_number_prefix_num" ));

		$field_array="id,system_number_prefix,system_number_prefix_num,system_number,company_id,buyer_id,season,inquery_date,style_refernce,buyer_request,remarks,dealing_marchant,gmts_item,est_ship_date,fabrication,offer_qty,color,req_quotation_date,target_sam_sub_date,actual_req_quot_date,actual_sam_send_date,insert_by,insert_date,status_active,is_deleted"; 
		  $data_array ="(".$id.",'".$new_system_id[1]."',".$new_system_id[2].",'".$new_system_id[0]."',".$cbo_company_name.",".$cbo_buyer_name.",".$txt_season.",".$txt_inquery_date.",".$txt_style_ref.",".$txt_request_no.",".$txt_remarks.",".$cbo_dealing_merchant.",".$cbo_gmt_item.",".$txt_est_ship_date.",".$txt_fabrication.",".$txt_offer_qty.",".$txt_color.",".$txt_req_quot_date.",".$txt_target_samp_date.",".$txt_actual_req_quot_date.",".$txt_actual_sam_send_date.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."',".$cbo_status.",0)";
		 
		//echo "insert into wo_quotation_inquery($field_array)values".$data_array;die;cbo_gmt_item*txt_est_ship_date*txt_fabrication*txt_offer_qty*txt_color*txt_req_quot_date*txt_target_samp_date
		 $rID=sql_insert("wo_quotation_inquery",$field_array,$data_array,0);
		if($db_type==0)
		{
			if($rID){
				mysql_query("COMMIT");  
				echo "0**".$new_system_id[0]."**".$id;
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".$new_system_id[0]."**".$id;
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID){
				oci_commit($con);  
				echo "0**".$new_system_id[0]."**".$id;
			}
			else{
				oci_rollback($con);  
				echo "10**".$new_system_id[0]."**".$id;
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==1)   // Update Here
	{
		
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
	
		/*if (is_duplicate_field( "sample_type_id", "wo_po_sample_approval_info", "job_no_mst=$txt_job_no and sample_type_id=$cbo_sample_type and id!=$update_id and is_deleted=0" ) == 1)
		{
			echo "11**0"; 
			die;
		}*/

		$field_array="company_id*buyer_id*season*inquery_date*style_refernce*buyer_request*remarks*dealing_marchant*gmts_item*est_ship_date*fabrication*offer_qty*color*req_quotation_date*target_sam_sub_date*actual_req_quot_date*actual_sam_send_date*update_by*update_date*status_active"; 
		 $data_array ="".$cbo_company_name."*".$cbo_buyer_name."*".$txt_season."*".$txt_inquery_date."*".$txt_style_ref."*".$txt_request_no."*".$txt_remarks."*".$cbo_dealing_merchant."*".$cbo_gmt_item."*".$txt_est_ship_date."*".$txt_fabrication."*".$txt_offer_qty."*".$txt_color."*".$txt_req_quot_date."*".$txt_target_samp_date."*".$txt_actual_req_quot_date."*".$txt_actual_sam_send_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*".$cbo_status."";
		$rID=sql_update("wo_quotation_inquery",$field_array,$data_array,"id","".$update_id."",0);
		
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "1**".str_replace("'","",$txt_system_id)."**".$update_id;
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$txt_system_id)."**".$update_id;
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID ){
				oci_commit($con).$txt_system_id."**".$update_id;  
				echo "1**";
			}
			else{
				oci_rollback($con).str_replace("'","",$txt_system_id)."**".$update_id;  
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
	else if ($operation==2)   // Delete Here
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$field_array="updated_by*update_date*status_active*is_deleted";
		$data_array="".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*'0'*'1'";
		$rID=sql_delete("wo_quotation_inquery",$field_array,$data_array,"id","".$update_id."",1);
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "2**".str_replace("'","",$txt_booking_no);
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'","",$txt_booking_no);
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID ){
				oci_commit($con);   
				echo "2**".str_replace("'","",$txt_booking_no);
			}
			else{
				oci_rollback($con);   
				echo "10**".str_replace("'","",$txt_booking_no);
			}
		}
		disconnect($con);
		die;
		 
		
	}
}

?>