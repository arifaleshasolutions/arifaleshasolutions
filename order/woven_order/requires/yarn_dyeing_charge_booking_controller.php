<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
include('../../../includes/common.php');
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$permission=$_SESSION['page_permission'];

//---------------------------------------------------- Start---------------------------------------------------------------------------
//$po_number=return_library_array( "select id,po_number from wo_po_break_down", "id", "po_number"  );
//$size_library=return_library_array( "select id,size_name from lib_size", "id", "size_name"  );
if ($action=="variable_chack")
{
	extract($_REQUEST);
	//echo "$company";
	$company=str_replace("'","",$company);
	$variable_setting=return_field_value("color_from_library","variable_order_tracking","variable_list=24 and company_name=$company");
	echo $variable_setting;

}
if ($action=="load_drop_down_supplier")
{
	echo create_drop_down( "cbo_supplier_name", 140, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_tag_company c where a.id=c.supplier_id and c.tag_company=$data and a.status_active =1 and a.id in(select supplier_id from lib_supplier_party_type where party_type=2) and a.id in(select supplier_id from lib_supplier_party_type where party_type=21) group by a.id,a.supplier_name order by supplier_name","id,supplier_name", 1, "-- Select Supplier --", $selected, "",0 );
	exit;
} 

/*if($action=="check_conversion_rate")
{ 
	$data=explode("**",$data);
	if($db_type==0)
	{
		$conversion_date=change_date_format($data[1], "Y-m-d", "-",1);
	}
	else
	{
		$conversion_date=change_date_format($data[1], "d-M-y", "-",1);
	}
	$currency_rate=set_conversion_rate( $data[0], $conversion_date );
	echo "1"."_".$currency_rate;
	exit();	
}*/

if($action=="check_conversion_rate") //Conversion Exchange Rate
{ 
	$data=explode("**",$data);
	if($db_type==0)
	{
		$conversion_date=change_date_format($data[1], "Y-m-d", "-",1);
	}
	else
	{
		$conversion_date=change_date_format($data[1], "d-M-y", "-",1);
	}
	$currency_rate=set_conversion_rate( $data[0], $conversion_date );
	echo "1"."_".$currency_rate;
	exit();	
}



if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 145, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );
	exit;
} 

if ($action=="load_drop_down_color")
{
	if($db_type==0)
	{
		$color_ids= return_field_value("group_concat(distinct stripe_color) as color_number_id","wo_pre_stripe_color","job_no='$data'","color_number_id");
	}
	else if($db_type==2)
	{
		//echo "select listagg(stripe_color,',') within group (order by stripe_color) as color_number_id from wo_pre_stripe_color where job_no='$data'";
		$color_ids= return_field_value("LISTAGG(cast(stripe_color as VARCHAR2(4000)), ',') WITHIN GROUP (ORDER BY stripe_color) as color_number_id","wo_pre_stripe_color","job_no='$data'","color_number_id");
		
	}
	
	$stripe_color_no=implode(",",array_unique(explode(",",$color_ids)));
	if(empty($stripe_color_no)) $stripe_color_no=0;
	echo create_drop_down( "txt_yern_color", 90, "select id,color_name from  lib_color where id in($stripe_color_no) ","id,color_name", 1, "-- Select color--", $selected, "" );
	exit;
} 



$company_library=return_library_array( "select id,company_name from lib_company", "id", "company_name"  );
$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
$color_arr=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
$count_arr=return_library_array( "Select id, yarn_count from  lib_yarn_count where  status_active=1",'id','yarn_count');
$brand_arr=return_library_array( "Select id, brand_name from  lib_brand where  status_active=1",'id','brand_name');
$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
$fabric_description_arr=return_library_array( "select id, fabric_description from wo_pre_cost_fabric_cost_dtls",'id','fabric_description');
$order_arr=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");



if ($action=="order_search_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);  
	//echo $company;
	?>
<script>
	function js_set_value(str)
	{
		$("#hidden_tbl_id").val(str); // wo/pi id
		parent.emailwindow.hide();
	}
</script>
 
<div align="center" style="width:815px;" >
<form name="searchjob"  id="searchjob" autocomplete="off">
	<table width="800" cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" rules="all">
            <thead>
                <th width="145">Company</th>
                <th width="145">Buyer</th>
                <th width="80">Job No</th>
                <th width="80">Style No</th>
                <th width="80">Order No</th>
                <th width="80">File No</th>
                <th width="80">Internal Ref. No</th>
                <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:85px" class="formbutton" onClick="reset_form('searchjob','search_div','')"  /></th>           
            </thead>
            <tbody>
                <tr>
                    <td>
					<? 
                    	echo create_drop_down( "cbo_company_name", 145, "select id,company_name from lib_company comp where status_active=1 $company_cond order by company_name","id,company_name",1, "-- Select Company --", str_replace("'","",$company)/*$selected */, "load_drop_down( 'yarn_dyeing_charge_booking_controller', this.value, 'load_drop_down_buyer', 'buyer_td' );");
                    ?>
                    </td>
                    <td align="center" id="buyer_td">				
					<?
                    	$blank_array="select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name";
						//echo create_drop_down( "cbo_buyer_name", 130, $blank_array, 1, "-- Select Buyer --", str_replace("'","",$cbo_buyer_name), "" );
						echo create_drop_down( "cbo_buyer_name", 145, $blank_array,"id,buyer_name", 1, "-- Select Buyer --",0);
                    ?>	
                    </td>    
                    <td align="center">
                        <input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="text" name="txt_style_no" id="txt_style_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="text" name="txt_order_no" id="txt_order_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="text" name="txt_file_no" id="txt_file_no" class="text_boxes" style="width:75px" />
                     </td>
                     <td align="center">
                        <input type="text" name="txt_ref_no" id="txt_ref_no" class="text_boxes" style="width:75px" />
                     </td> 
                     <td align="center">
                        <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_company_name').value+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('txt_job_no').value+'_'+document.getElementById('txt_style_no').value+'_'+document.getElementById('txt_order_no').value+'_'+document.getElementById('txt_file_no').value+'_'+document.getElementById('txt_ref_no').value, 'create_job_search_list_view', 'search_div', 'yarn_dyeing_charge_booking_controller', 'setFilterGrid(\'tbl_list_search\',-1)')" style="width:85px;" />				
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
	$txt_order_no=str_replace("'","",$data[4]);
	$txt_file_no=str_replace("'","",$data[5]);
	$txt_ref_no=str_replace("'","",$data[6]);
	
	//echo $cbo_company_name."**".$txt_style_no."**".$txt_job_no."<br>";die;
	$sql_cond="";
	if($cbo_company_name!=0) $sql_cond=" and a.company_name='$cbo_company_name'";
	if($cbo_buyer_name!=0) $sql_cond.=" and a.buyer_name='$cbo_buyer_name'";
	if($txt_job_no!="") $sql_cond.=" and a.job_no like '%$txt_job_no%'";
	if($txt_style_no!="") $sql_cond.=" and a.style_ref_no like '%$txt_style_no%'";
	if($txt_order_no!="") $sql_cond.=" and b.po_number like '%$txt_order_no%'";
	if($txt_file_no!="") $sql_cond.=" and b.file_no like '%$txt_file_no%'";
	if($txt_ref_no!="") $sql_cond.=" and b.grouping like '%$txt_ref_no%'";
	
	if($db_type==0)
	{
		$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, group_concat(b.po_number) as po_number, group_concat(b.file_no) as file_no, group_concat(b.grouping) as grouping, year(a.insert_date) as year from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst $sql_cond group by a.job_no";
	}
	else if($db_type==2)
	{
		$sql="select a.id, a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, listagg(cast(b.po_number as varchar(4000)),',')  within group (order by b.po_number) as po_number, listagg(cast(b.file_no as varchar(4000)),',')  within group (order by b.file_no) as file_no, listagg(cast(b.grouping as varchar(4000)),',')  within group (order by b.grouping) as  grouping, to_char(a.insert_date,'YYYY') as year from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst $sql_cond group by  a.id,a.job_no,a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no,a.insert_date";	
	}
	//echo $sql;
	//$arr=array(2=>$buyer_arr);
	
	
//	echo  create_list_view("list_view", "Job No, Year ,Buyer, Style Ref.NO, Order No.","70,80,100,120,170","590","260",0, $sql , "js_set_value", "id,job_no", "", 1, "0,0,buyer_name,0,0", $arr, "job_no_prefix_num,company_name,buyer_name,style_ref_no,po_number", "",'','0,0,0,0,0,0') ;	
	echo '<input type="hidden" id="hidden_tbl_id">';
	?>
<div style="width:810px;"align="left">

        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="790" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="50">Year</th>
                <th width="60">Job No</th>
                <th width="130">Buyer</th>
                <th width="100"> Style Ref.NO</th>
                <th width="100"> File No</th>
                <th width="100"> Internal Ref. No</th>
                <th >Order No.</th>
               
            </thead>
        </table>
        <div style="width:808px; overflow-y:scroll; max-height:250px;" id="buyer_list_view">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="790" class="rpt_table" id="tbl_list_search" >
            <?
			 
				$i=1;
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					$po_number=implode(",",array_unique(explode(",",$selectResult[csf("po_number")])));
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
					$file_no=implode(",",array_unique(explode(",",$selectResult[csf('file_no')])));
					$int_ref_no=implode(",",array_unique(explode(",",$selectResult[csf('grouping')])));
					?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>+'_'+'<? echo $selectResult[csf('job_no')]; ?>'+'_'+'<? echo $file_no; ?>'+'_'+'<? echo $int_ref_no; ?>'); "> 
                    
                     <td width="40"><p> <? echo $i; ?></p></td>
                      <td width="50"  align="center"> <p><? echo $selectResult[csf('year')]; ?></p></td>	
                      <td width="60"  align="center"> <p><? echo $selectResult[csf("job_no_prefix_num")]; ?></p></td>	
                      <td width="130"><p><?  echo  $buyer_arr[$selectResult[csf('buyer_name')]]; ?></p></td>	
                      <td width="100"> <p><?  echo $selectResult[csf('style_ref_no')]; ?></p></td>
                      <td width="100"> <p><?  echo $file_no; ?></p></td>
                      <td width="100"> <p><?  echo $int_ref_no; ?></p></td>	
                      <td ><p> <? echo $po_number;?></p></td>	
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


if ($action=="save_update_delete")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	//echo $cbo_source;die;
	//echo $update_id;die;
	$txt_job_no=str_replace("'","",$txt_job_no);
	$txt_pro_id=str_replace("'","",$txt_pro_id);
	$cbo_count=str_replace("'","",$cbo_count);
	$txt_item_des=str_replace("'","",$txt_item_des);
	$color_id=str_replace("'","",$color_id);
	$cbo_color_range=str_replace("'","",$cbo_color_range);
	$txt_ref_no=str_replace("'","",$txt_ref_no);
	$txt_yern_color=str_replace("'","",$txt_yern_color);
	//echo $cbo_company_name."**".$cbo_buyer_name."**".$txt_job_no."**".$cbo_company_name."**".$cbo_buyer_name."**".$txt_job_no; die;
	if ($operation==0) 
	{
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		/*$color_id=return_id( $txt_yern_color, $color_arr, "lib_color", "id,color_name");*/
		$duplicate = is_duplicate_field("id","wo_yarn_dyeing_dtls","job_no='$txt_job_no' and product_id='$txt_pro_id' and count='$cbo_count' and yarn_description='$txt_item_des' and yarn_color='$txt_yern_color' and color_range='$cbo_color_range' and referance_no='$txt_ref_no' and entry_form=41");
		if($duplicate==1) 
		{
			echo "11**Duplicate is Not Allow in Same Job Number.";
			die;
		}

		if(str_replace("'","",$update_id)!="") //update
		{
			$id= return_field_value("id"," wo_yarn_dyeing_mst","id=$update_id");//check sys id for update or insert	
			$field_array="company_id*supplier_id*booking_date*delivery_date*delivery_date_end*dy_delivery_date_start*dy_delivery_date_end*currency*ecchange_rate*pay_mode*source*attention*updated_by*update_date*status_active*is_deleted";
			$data_array="".$cbo_company_name."*".$cbo_supplier_name."*".$txt_booking_date."*".$txt_delivery_date."*".$txt_delivery_end."*".$dy_delevery_start."*".$dy_delevery_end."*".$cbo_currency."*".$txt_exchange_rate."*".$cbo_pay_mode."*".$cbo_source."*".$txt_attention."*'".$user_id."'*'".$pc_date_time."'*1*0";
			//$rID=sql_update("wo_yarn_dyeing_mst",$field_array,$data_array,"id",$id,1);	
			$return_no=str_replace("'",'',$txt_booking_no);
		}
		
		else // new insert
 		{			
			$id=return_next_id("id", "wo_yarn_dyeing_mst", 1);			
			// inv_gate_out_mst master table entry here START---------------------------------------//	
			//function return_mrr_number( $company, $location, $category, $year, $num_length, $main_query, $str_fld_name, $num_fld_name, $old_mrr_no )
				//echo $cbo_company_name;die;
				 if($db_type==2)
				{
			$new_sys_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', 'YDW', date("Y"), 5, "select yarn_dyeing_prefix,yarn_dyeing_prefix_num from  wo_yarn_dyeing_mst where company_id=$cbo_company_name and  TO_CHAR(insert_date,'YYYY')=".date('Y',time())." order by id DESC ", "yarn_dyeing_prefix", "yarn_dyeing_prefix_num",""));
				}
				 if($db_type==0)
				{
			$new_sys_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_name), '', 'YDW', date("Y"), 5, "select yarn_dyeing_prefix,yarn_dyeing_prefix_num from  wo_yarn_dyeing_mst where company_id=$cbo_company_name and YEAR(insert_date)=".date('Y',time())." order by id DESC ", "yarn_dyeing_prefix", "yarn_dyeing_prefix_num",""));
				}
			
			//echo $new_sys_number[0];die;
			$field_array="id,yarn_dyeing_prefix,yarn_dyeing_prefix_num,ydw_no,entry_form,company_id,supplier_id,item_category_id,booking_date,delivery_date,delivery_date_end,dy_delivery_date_start,dy_delivery_date_end,currency,ecchange_rate,pay_mode,source,attention,inserted_by,insert_date,status_active,is_deleted";
			$data_array="(".$id.",'".$new_sys_number[1]."','".$new_sys_number[2]."','".$new_sys_number[0]."',41,".$cbo_company_name.",".$cbo_supplier_name.",".$cbo_item_category_id.",".$txt_booking_date.",".$txt_delivery_date.",".$txt_delivery_end.",".$dy_delevery_start.",".$dy_delevery_end.",".$cbo_currency.",".$txt_exchange_rate.",".$cbo_pay_mode.",".$cbo_source.",".$txt_attention.",'".$user_id."','".$pc_date_time."',1,0)";
			//echo $field_array."<br>".$data_array;die;
			//$rID=sql_insert("wo_yarn_dyeing_mst",$field_array,$data_array,1); 		
			// inv_gate_in_mst master table entry here END---------------------------------------// 
			$return_no=str_replace("'",'',$new_sys_number[0]);
		}
		
		$dtlsid=return_next_id("id","wo_yarn_dyeing_dtls", 1);		
  		$field_array_dts="id,mst_id,job_no,product_id,job_no_id,entry_form,count,yarn_description,yarn_color,color_range,uom,yarn_wo_qty,dyeing_charge,amount,no_of_bag,no_of_cone,min_require_cone,file_no,internal_ref_no,remarks,referance_no,status_active,is_deleted";
		$data_array_dts="(".$dtlsid.",".$id.",'".$txt_job_no."','".$txt_pro_id."',".$txt_job_id.",41,'".$cbo_count."','".$txt_item_des."',".$txt_yern_color.",'".$cbo_color_range."',".$cbo_uom.",".$txt_wo_qty.",".$txt_dyeing_charge.",".$txt_amount.",".$txt_bag.",".$txt_cone.",".$txt_min_req_cone.",".$txt_file_no.",".$txt_int_ref_no.",".$txt_remarks.",'".$txt_ref_no."',1,0)";
 		//echo $field_array_dts."<br>".$data_array_dts;die;
		//echo "0**"."INSERT INTO wo_yarn_dyeing_dtls (".$field_array_dts.") VALUES ".$data_array_dts;die;
 		//$dtlsrID=sql_insert("wo_yarn_dyeing_dtls",$field_array_dts,$data_array_dts,1); 	
		//echo "mm";die;
		
		// Test for insert all
		if(str_replace("'","",$update_id)!="") //update
		{
		$rID=sql_update("wo_yarn_dyeing_mst",$field_array,$data_array,"id",$id,1);	
		}
		else
		{
		$rID=sql_insert("wo_yarn_dyeing_mst",$field_array,$data_array,0); 		
		}
		$dtlsrID=sql_insert("wo_yarn_dyeing_dtls",$field_array_dts,$data_array_dts,1); 	
		
		if($db_type==0)
		{
			if($rID && $dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				//echo "10**";
				echo "10**".str_replace("'",'',$return_no)."**".str_replace("'",'',$id);
			}
		}
				
		if($db_type==1 || $db_type==2)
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
		 $dtls_update_id=str_replace("'","",$dtls_update_id);
		//table lock here 
		//check_table_status( $_SESSION['menu_id'],0);
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		//check update id
		if( str_replace("'","",$update_id) == "")
		{
			echo "15";exit(); 
		}
		
		/*$txt_yern_color=return_id( $txt_yern_color, $color_arr, "lib_color", "id,color_name");*/
		
		$duplicate = is_duplicate_field("id","wo_yarn_dyeing_dtls"," id!=$dtls_update_id and job_no='$txt_job_no' and product_id='$txt_pro_id' and count='$cbo_count' and yarn_description='$txt_item_des' and yarn_color='$txt_yern_color' and color_range='$cbo_color_range' and referance_no='$txt_ref_no' and entry_form=41");
		
		if($duplicate==1) 
		{
			echo "11**Duplicate is Not Allow in Same Job Number.";
			die;
		}
		
		//wo_yarn_dyeing_mst master table UPDATE here START----------------------//	".$txt_pro_id.",
		$field_array="company_id*supplier_id*booking_date*delivery_date*delivery_date_end*dy_delivery_date_start*dy_delivery_date_end*currency*ecchange_rate*pay_mode*source*attention*updated_by*update_date*status_active*is_deleted";
			$data_array="".$cbo_company_name."*".$cbo_supplier_name."*".$txt_booking_date."*".$txt_delivery_date."*".$txt_delivery_end."*".$dy_delevery_start."*".$dy_delevery_end."*".$cbo_currency."*".$txt_exchange_rate."*".$cbo_pay_mode."*".$cbo_source."*".$txt_attention."*'".$user_id."'*'".$pc_date_time."'*1*0";
		
		
		//inv_gate_in_mst master table UPDATE here END---------------------------------------// 
		
		//inv_gate_in_dtls details table UPDATE here START-----------------------------------//	
		
				
 		$field_array_dtls = "job_no*product_id*job_no_id*count*yarn_description*yarn_color*color_range*uom*yarn_wo_qty*dyeing_charge*amount*no_of_bag*no_of_cone*min_require_cone*file_no*internal_ref_no*remarks*referance_no";
 		$data_array_dtls = "'".$txt_job_no."'*'".$txt_pro_id."'*".$txt_job_id."*".$cbo_count."*'".$txt_item_des."'*".$txt_yern_color."*".$cbo_color_range."*".$cbo_uom."*".$txt_wo_qty."*".$txt_dyeing_charge."*".$txt_amount."
*".$txt_bag."*".$txt_cone."*".$txt_min_req_cone."*".$txt_file_no."*".$txt_int_ref_no."*".$txt_remarks."*'".$txt_ref_no."'";
		//echo $field_array."<br>".$data_array;die;
		$rID=sql_update("wo_yarn_dyeing_mst",$field_array,$data_array,"id",$update_id,1);	
 		$dtlsrID = sql_update("wo_yarn_dyeing_dtls",$field_array_dtls,$data_array_dtls,"id",$dtls_update_id,1); 
		//inv_gate_in_dtls details table UPDATE here END-----------------------------------//
 		
		//release lock table
		$return_no=str_replace("'",'',$txt_booking_no);
		//check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID && $dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'",'',$return_no)."**".str_replace("'",'',$update_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**".str_replace("'",'',$return_no)."**".str_replace("'",'',$update_id);
			}
		}
		if($db_type==2)
		{
			if($rID && $dtlsrID)
			{
				oci_commit($con);
				echo "1**".str_replace("'",'',$return_no)."**".str_replace("'",'',$update_id);
			}
			else
			{
				oci_rollback($con);
				echo "10**".str_replace("'",'',$return_no)."**".str_replace("'",'',$update_id);
			}
		}
		disconnect($con);
		die;
 	}
	
	else if ($operation==2) // Delete Update Here----------------------------------------------------------
	{
		$con = connect(); 
		if($db_type==0)	{ mysql_query("BEGIN"); }
		$update_id=str_replace("'","",$update_id);
		$dtls_update_id=str_replace("'","",$dtls_update_id);
		$txt_booking_no=str_replace("'","",$txt_booking_no);
		// master table delete here---------------------------------------
		if($update_id=="" || $update_id==0){ echo "15**0"; die;}
		
 		//$rID = sql_update("wo_non_order_info_mst",'status_active*is_deleted','0*1',"id",$mst_id,1);
		$dtlsrID = sql_update("wo_yarn_dyeing_dtls",'status_active*is_deleted','0*1',"id",$dtls_update_id,1);
		if($db_type==0 )
		{
			if($dtlsrID)
			{
				mysql_query("COMMIT");  
				echo "2**".$txt_booking_no."**".$update_id;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "10**";
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($dtlsrID)
			{
				oci_commit($con);   
				echo "2**".$txt_booking_no."**".$update_id;
			}
			else
			{
				oci_rollback($con); 
				echo "10**";
			}
		}
		disconnect($con);
		die;
	}
	
}

if($action=="show_dtls_list_view")
{
	
	//echo "$data";die;
 	$sql = "select id, job_no,count,yarn_description,yarn_color,color_range,uom,yarn_wo_qty,dyeing_charge,amount,no_of_bag, no_of_cone,min_require_cone,referance_no,file_no,internal_ref_no from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 and mst_id='$data'"; 
	$arr=array(1=>$count_arr,3=>$color_arr,4=>$unit_of_measurement);

 	echo create_list_view("list_view", "Job No,Count,Description,Color,UOM,WO QTY,Charge,Amount,No of Bag,No of Cone,Minimum Require Cone,Ref NO,File No,Internal Ref. No","80,60,150,100,60,70,70,80,60,60,70,100,80","1200","260",0, $sql, "get_php_form_data", "id", "'child_form_input_data','requires/yarn_dyeing_charge_booking_controller'", 1, "0,count,0,yarn_color,uom,0,0,0,0,0,0,0,0,0", $arr, "job_no,count,yarn_description,yarn_color,uom,yarn_wo_qty,dyeing_charge,amount,no_of_bag,no_of_cone,min_require_cone,referance_no,file_no,internal_ref_no", "","",'0,0,0,0,0,1,1,2,1,1,1,0,0,0',"");	
	exit();
		
}

if($action=="child_form_input_data")
{
	//echo $data;
	
	$sql = "select id,job_no,product_id,job_no_id,count,yarn_description,yarn_color,color_range,uom,yarn_wo_qty,dyeing_charge,amount,no_of_bag, no_of_cone,min_require_cone,remarks,referance_no,file_no,internal_ref_no from wo_yarn_dyeing_dtls where id='$data'";
	//echo $sql;
	$sql_re=sql_select($sql);
	foreach($sql_re as $row)
	{
		echo "$('#txt_job_no').val('".$row[csf("job_no")]."');\n";
		echo "$('#txt_job_id').val('".$row[csf("job_no_id")]."');\n";
		echo "$('#txt_pro_id').val(".$row[csf("product_id")].");\n";
		$lot=return_field_value("lot"," product_details_master","id=".$row[csf("product_id")]."","lot");
		if($row[csf("product_id")]>0)
		{
		echo "$('#txt_lot').val('$lot');\n";
		echo "$('#cbo_count').val(".$row[csf("count")].").attr('disabled',true);\n";
		echo "$('#txt_item_des').val('".$row[csf("yarn_description")]."').attr('disabled',true);\n";
		}
		else
		{
		echo "$('#txt_lot').val('$lot');\n";
		echo "$('#cbo_count').val(".$row[csf("count")].");\n";
		echo "$('#txt_item_des').val('".$row[csf("yarn_description")]."');\n";
		}
		$job_ref=$row[csf("job_no")];
		echo "load_drop_down( 'requires/yarn_dyeing_charge_booking_controller','$job_ref', 'load_drop_down_color', 'color_td' );\n";
		
		echo "$('#txt_yern_color').val(".$row[csf("yarn_color")].");\n";
		echo "$('#cbo_color_range').val(".$row[csf("color_range")].");\n";
		echo "$('#cbo_uom').val(".$row[csf("uom")].");\n";
		echo "$('#txt_wo_qty').val(".$row[csf("yarn_wo_qty")].");\n";
		echo "$('#txt_dyeing_charge').val(".$row[csf("dyeing_charge")].");\n";
		echo "$('#txt_amount').val(".$row[csf("amount")].");\n";		
 		echo "$('#txt_bag').val(".$row[csf("no_of_bag")].");\n";
		echo "$('#txt_cone').val(".$row[csf("no_of_cone")].");\n";
		echo "$('#txt_min_req_cone').val(".$row[csf("min_require_cone")].");\n";
		echo "$('#txt_remarks').val('".$row[csf("remarks")]."');\n";
		echo "$('#txt_ref_no').val('".$row[csf("referance_no")]."');\n";
		echo "$('#txt_file_no').val('".$row[csf("file_no")]."');\n";
		echo "$('#txt_int_ref_no').val('".$row[csf("internal_ref_no")]."');\n";
		//update id here
		echo "$('#dtls_update_id').val(".$row[csf("id")].");\n";		
		echo "set_button_status(1, permission, 'fnc_yarn_dyeing',1,0);\n";
	}
}



if ($action=="yern_dyeing_booking_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST); 
	//echo "$company";die; 
	if($db_type==0) $select_field_grp="group by a.id order by supplier_name"; 
	else if($db_type==2) $select_field_grp="group by a.id,a.supplier_name order by supplier_name";
	
?>
     
<script>
	function js_set_value(id)
	{	
		$("#hidden_sys_number").val(id);
		//$("#hidden_id").val(id);
		parent.emailwindow.hide(); 
	}
	var permission= '<? echo $permission; ?>';
</script>
</head>
<body>
    <div align="center" style="width:830px;" >
    <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
        <table width="900" cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" rules="all">
        
            <thead>
            	<tr>
                	<th colspan="2"> </th>
                    <th  >
                      <?
                       echo create_drop_down( "cbo_search_category", 130, $string_search_type,'', 1, "-- Search Catagory --" );
                      ?>
                    </th>
                    <th colspan="3"></th>
                </tr>
                <tr>
                	<th width="170">Buyer Name</th>
                    <th  width="170">Supplier Name</th>
                    <th width="100">Booking No</th>
                    <th width="100">Job No</th>
                    <th  width="200">Date Range</th>
                    <th><input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton" onClick="reset_form('searchorderfrm_1','search_div','','','','');"  /></th>
                </tr>
             </thead>
            <tbody>
                <tr>
                	<td align="center">
					<?
					echo create_drop_down( "cbo_buyer_name", 172, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company' $buyer_cond order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", "", "",0);
					?>
                    </td>
                    <td align="center">
					<?
                    echo create_drop_down( "cbo_supplier_name", 140, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_tag_company c where a.id=c.supplier_id and c.tag_company=$company and a.status_active =1 and a.id in(select supplier_id from lib_supplier_party_type where party_type=2) and a.id in(select supplier_id from lib_supplier_party_type where party_type=21) group by a.id,a.supplier_name order by supplier_name","id,supplier_name", 1, "-- Select Supplier --", $selected, "",0 );
                    ?>
                    </td>
                     <td align="center"><input name="txt_booking_prifix" id="txt_booking_prifix" class="text_boxes" style="width:100px"></td>
                    <td align="center"><input name="txt_job_prifix" id="txt_job_prifix" class="text_boxes" style="width:100px"></td>
                    <td align="center">
                        <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" placeholder="From Date" />
                        <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" placeholder="To Date" />
                     </td> 
                     <td align="center">
                       <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('cbo_supplier_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company; ?>+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('cbo_search_category').value+'_'+document.getElementById('txt_booking_prifix').value+'_'+document.getElementById('txt_job_prifix').value+'_'+document.getElementById('cbo_year_selection').value, 'create_sys_search_list_view', 'search_div', 'yarn_dyeing_charge_booking_controller', 'setFilterGrid(\'tbl_list_search\',-1)')" style="width:100px;" />				
                    </td>
                </tr>
                <tr>                  
                    <td align="center" height="40" valign="middle" colspan="6">
                        <? echo load_month_buttons(1);  ?>
                        <!-- Hidden field here-------->
                       <!-- input type="hidden" id="hidden_tbl_id" value="" ---->
                       
                        <input type="hidden" id="hidden_sys_number" value="hidden_sys_number" />
                         <input type="hidden" id="hidden_id" value="hidden_id" />
                        <!-- ---------END-------------> 
                    </td>
                </tr>    
            </tbody>
        </table>    
        <div align="center" valign="top" id="search_div"></div> 
        </form>
    </div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}


if($action=="create_sys_search_list_view")
{ 
	$ex_data = explode("_",$data);
	$supplier = $ex_data[0];
	$fromDate = $ex_data[1];
	$toDate = $ex_data[2];
	$company = $ex_data[3];
	$buyer_val=$ex_data[4];
	//echo $buyer_val;die;
 	//$sql_cond=""; LISTAGG(CAST(b.id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.id) as tr_id
	if($db_type==0)
	{
		$order_no_arr = return_library_array( "select a.id, group_concat(distinct b.po_number) as po_number  from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst group by a.id",'id','po_number');

	}
	else
	{
		$order_no_arr = return_library_array( "select a.id, LISTAGG(CAST(b.po_number AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.po_number) as po_number  from  wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst group by a.id",'id','po_number');
	}
	
	
	//var_dump($order_no_arr);die;
	if( $supplier!=0 )  $supplier="and a.supplier_id='$supplier'"; else  $supplier="";
	if( $company!=0 )  $company=" and a.company_id='$company'"; else  $company="";
	if( $buyer_val!=0 )  $buyer_cond="and d.buyer_name='$buyer_val'"; else  $buyer_cond="";
	if($db_type==0) 
	{
	 $booking_year_cond=" and SUBSTRING_INDEX(a.insert_date, '-', 1)=$ex_data[8]";
	 $year_cond=" and SUBSTRING_INDEX(d.insert_date, '-', 1)=$ex_data[8]"; 
	 if( $fromDate!=0 && $toDate!=0 ) $sql_cond= "and a.booking_date  between '".change_date_format($fromDate,'yyyy-mm-dd')."' and '".change_date_format($toDate,'yyyy-mm-dd')."'";
	}
	if($db_type==2) 
	{
	  $booking_year_cond=" and to_char(a.insert_date,'YYYY')=$ex_data[8]";
	  $year_cond=" and to_char(d.insert_date,'YYYY')=$ex_data[8]";
	  if( $fromDate!=0 && $toDate!=0 ) $sql_cond= "and a.booking_date  between '".change_date_format($fromDate,'mm-dd-yyyy','/',1)."' and '".change_date_format($toDate,'mm-dd-yyyy','/',1)."'";
	}
	
	//TO_CHAR(insert_date,'YYYY')
	/*$sql = "select id, yarn_dyeing_prefix_num, ydw_no, company_id, supplier_id, booking_date, delivery_date, currency, ecchange_rate, pay_mode,source, attention from  wo_yarn_dyeing_mst where  status_active=1 and is_deleted=0 $supplier $company $sql_cond";*/
	
	if($ex_data[5]==4 || $ex_data[5]==0)
		{
			if (str_replace("'","",$ex_data[7])!="") $job_cond=" and d.job_no_prefix_num like '%$ex_data[7]%' $year_cond "; else  $job_cond=""; 
			if (str_replace("'","",$ex_data[6])!="") $booking_cond=" and a.yarn_dyeing_prefix_num like '%$ex_data[6]%'  $booking_year_cond  "; else $booking_cond="";
		}
    if($ex_data[5]==1)
		{
			if (str_replace("'","",$ex_data[7])!="") $job_cond=" and d.job_no_prefix_num ='$ex_data[7]' "; else  $job_cond=""; 
			if (str_replace("'","",$ex_data[6])!="") $booking_cond=" and a.yarn_dyeing_prefix_num ='$ex_data[6]'   "; else $booking_cond="";
		}
   if($ex_data[5]==2)
		{
			if (str_replace("'","",$ex_data[7])!="") $job_cond=" and d.job_no_prefix_num like '$ex_data[7]%'  $year_cond"; else  $job_cond=""; 
			if (str_replace("'","",$ex_data[6])!="") $booking_cond=" and a.yarn_dyeing_prefix_num like '$ex_data[6]%'  $booking_year_cond  "; else $booking_cond="";
		}
	if($ex_data[5]==3)
		{
			if (str_replace("'","",$ex_data[7])!="") $job_cond=" and d.job_no_prefix_num like '%$ex_data[7]'  $year_cond"; else  $job_cond=""; 
			if (str_replace("'","",$ex_data[6])!="") $booking_cond=" and a.yarn_dyeing_prefix_num like '%$ex_data[6]'  $booking_year_cond  "; else $booking_cond="";
		}

	 if($db_type==0)
	 {
	 $sql = "select
	 a.id, a.yarn_dyeing_prefix_num, a.ydw_no, a.company_id, a.supplier_id, a.booking_date, a.delivery_date, a.delivery_date_end, a.dy_delivery_date_start, a.dy_delivery_date_end, a.currency, a.ecchange_rate, a.pay_mode,a.source, a.attention,year(a.insert_date) as year,group_concat(distinct b.job_no_id) as job_no_id, group_concat(distinct b.job_no) as job_no,d.buyer_name  
	 from  
	 		wo_yarn_dyeing_mst a,wo_yarn_dyeing_dtls b, wo_po_details_master d
	 where  
	 		a.id=b.mst_id and b.job_no_id=d.id and  a.status_active=1 and a.is_deleted=0 and b.status_active=1 and a.entry_form=41 and b.entry_form=41 $company $supplier  $sql_cond  $buyer_cond 
			$job_cond $booking_cond
	 group by a.id";
	 }
	 //LISTAGG(CAST(b.id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.id) as tr_id
	 else if($db_type==2)
	 {
	 $sql = "select
	 a.id, a.yarn_dyeing_prefix_num, a.ydw_no, a.company_id, a.supplier_id, a.booking_date, a.delivery_date, a.delivery_date_end, a.dy_delivery_date_start, a.dy_delivery_date_end, a.currency, a.ecchange_rate, a.pay_mode,a.source, a.attention,TO_CHAR(a.insert_date,'YYYY') as year, LISTAGG(CAST(b.job_no AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.job_no) as job_no, LISTAGG(CAST(b.job_no_id AS VARCHAR(4000)), ',') WITHIN GROUP (ORDER BY b.job_no_id) as job_no_id,d.buyer_name  
	 from  
	 		wo_yarn_dyeing_mst a,wo_yarn_dyeing_dtls b, wo_po_details_master d
	 where  
	 		a.id=b.mst_id and b.job_no_id=d.id and  a.status_active=1 and a.is_deleted=0 and b.status_active=1  and a.entry_form=41 and b.entry_form=41 $company $supplier  $sql_cond  $buyer_cond  $job_cond $booking_cond
	group by 
			a.id, a.yarn_dyeing_prefix_num, a.ydw_no, company_id, a.supplier_id, a.booking_date, a.delivery_date, a.delivery_date_end, a.dy_delivery_date_start, a.dy_delivery_date_end, a.currency, a.ecchange_rate, a.pay_mode,a.source, a.attention,a.insert_date,d.buyer_name";
	 }
	//echo $sql;
	//echo $sql_cond; die;
	
	//$sample_arr = return_library_array( "select id, sample_name from lib_sample",'id','sample_name');
	//$arr=array(4=>$buyer_arr,5=>$supplier_arr);
	//function create_list_view( $table_id, $tbl_header_arr, $td_width_arr, $tbl_width, $tbl_height, $tbl_border, $query, $onclick_fnc_name, $onclick_fnc_param_db_arr, $onclick_fnc_param_sttc_arr,  $show_sl, $field_printed_from_array_arr,  $data_array_name_arr, $qry_field_list_array, $controller_file_path, $filter_grid_fnc, $fld_type_arr, $summary_flds, $check_box_all ,$new_conn ){}
	//echo create_list_view("list_view4", "Booking no,Year,Job No,Order No,Buyer Name,Supplier Name,Booking Date,Delevary Date","60,60,150,150,110,130,70,75","880","300",0, $sql , "js_set_value", "id,ydw_no", "", 1, "0,0,0,0,buyer_name,supplier_id,0,0", $arr, "yarn_dyeing_prefix_num,year,job_no,po_number,buyer_name,supplier_id,booking_date,delivery_date", "yarn_dyeing_charge_booking_controller",'','0,0,0,0,0,0,3,3') ;	
?>	<div style="width:860px; "  align="center">
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="850" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="50">Booking no</th>
                <th width="40">Year</th>
                <th width="120">Job No</th>
                <th width="220">Order No</th>
                <th width="100">Buyer Name</th>
                <th width="120">Supplier Name</th>
                <th width="70">Booking Date</th>
                <th >Delevary Date</th>
            </thead>
        </table>
        <div style="width:860px; margin-left:3px; overflow-y:scroll; max-height:300px;" id="buyer_list_view">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="840" class="rpt_table" id="tbl_list_search" >
            <?
			 
				$i=1;
				$nameArray=sql_select( $sql );
				//var_dump($nameArray);die;
				foreach ($nameArray as $selectResult)
				{
					
					$job_no=implode(",",array_unique(explode(",",$selectResult[csf("job_no")])));
					$job_no_id=implode(",",array_unique(explode(",",$selectResult[csf("job_no_id")])));
					if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>+'_'+'<? echo $selectResult[csf('ydw_no')]; ?>'); "> 
                    
                     <td width="30" align="center"> <p><? echo $i; ?></p></td>
                      <td width="50" align="center"><p> <? echo $selectResult[csf('yarn_dyeing_prefix_num')]; ?></p></td>	
                      <td width="40" align="center"><p> <? echo $selectResult[csf('year')]; ?></p></td>	
                      <td width="120"><p><?  echo $job_no; ?></p></td>	
                      <td width="220"> <p><?  $po_no=implode(",",array_unique(explode(",",$order_no_arr[$job_no_id]))); echo $po_no;  ?></p></td>	
                      <td width="100"><p> <? echo $buyer_arr[$selectResult[csf('buyer_name')]]; ?></p></td>	
                      <td width="120"> <p><? echo $supplier_arr[$selectResult[csf('supplier_id')]]; ?></p></td>	
                      <td width="70"><p><? echo change_date_format($selectResult[csf('booking_date')]); ?></p></td>	
                      <td><p><? echo change_date_format($selectResult[csf('delivery_date')]); ?></p></td>	
                    </tr>
                <?
                	$i++;
				}
			?>
            </table>
        </div>
        </div>
	 

<? exit();
	
}
if($action=="populate_master_from_data")
{
	$sql="select  a.id, a.yarn_dyeing_prefix_num, a.ydw_no, a.company_id, a.supplier_id, a.booking_date, a.delivery_date, a.delivery_date_end, a.dy_delivery_date_start, a.dy_delivery_date_end, a.currency, a.ecchange_rate, a.pay_mode,a.source, a.attention from wo_yarn_dyeing_mst a where  a.ydw_no='".$data."'";
	//echo $sql;
	$res = sql_select($sql);
	foreach($res as $row)
	{	
		echo "$('#txt_booking_no').val('".$row[csf("ydw_no")]."');\n";
		echo "$('#cbo_company_name').val('".$row[csf("company_id")]."');\n"; 		
		//echo "$('#hidden_type').val(".$row[csf("piworeq_type")].");\n";
		echo "$('#cbo_supplier_name').val('".$row[csf("supplier_id")]."');\n";
		echo "$('#txt_booking_date').val('".change_date_format($row[csf("booking_date")])."');\n";
		echo "$('#txt_delivery_date').val('".change_date_format($row[csf("delivery_date")])."');\n";
		//echo "$('#txt_delivery_date').val('".change_date_format($row[csf("delivery_date")])."');\n";	
		echo "$('#cbo_currency').val('".$row[csf("currency")]."');\n";
		echo "set_exchang('".$row[csf("currency")]."');\n";
		echo "$('#txt_exchange_rate').val('".$row[csf("ecchange_rate")]."');\n";	
		echo "$('#cbo_pay_mode').val('".$row[csf("pay_mode")]."');\n";
		echo "$('#txt_attention').val('".$row[csf("attention")]."');\n";	
		echo "$('#cbo_source').val('".$row[csf("source")]."');\n"; 
		echo "$('#txt_delivery_end').val('".change_date_format($row[csf("delivery_date_end")])."');\n"; 
		echo "$('#dy_delevery_start').val('".change_date_format($row[csf("dy_delivery_date_start")])."');\n"; 
		echo "$('#dy_delevery_end').val('".change_date_format($row[csf("dy_delivery_date_end")])."');\n"; 
		echo "$('#update_id').val(".$row[csf("id")].");\n"; 		  	
		//right side list view 
		//echo "show_list_view(".$row[csf("piworeq_type")]."+'**'+".$row[csf("pi_wo_req_id")].",'show_product_listview','list_product_container','requires/get_out_entry_controller','');\n";
	}
	exit();	
}
if($action=="dyeing_search_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$company=str_replace("'","",$company);
	?>
<script>
	function js_set_value(str)
	{
		$("#hidden_rate").val(str);
		parent.emailwindow.hide(); 
	}
</script>
</head>
<body>
    <div align="center" style="width:590px;" >
        <fieldset>
            <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
                <table width="570" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
                    <thead>
                        <tr>
                            <th width="40">Sl No.</th>
                            <th width="170">Const. Compo.</th>
                            <th width="100">Process Name</th>
                            <th width="100">Color</th>
                            <th width="90">Rate</th>
                            <th>UOM</th> 
                        </tr>
                    </thead>
                </table>
                <?
				$sql="select id,comapny_id,const_comp,process_type_id,process_id,color_id,width_dia_id,in_house_rate,uom_id,rate_type_id,status_active from lib_subcon_charge where comapny_id=$company and process_id=30 and status_active=1";
				//echo $sql;
				$sql_result=sql_select($sql);
				?>
            	<div style="width:570px; overflow-y:scroll; max-height:240px;font-size:12px; overflow-x:hidden; cursor:pointer;">
                    <table width="570" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center" id="table_charge">
                        <tbody>
                        <?
						$i=1;
						foreach($sql_result as $row)
						{
							if ($i%2==0)
							$bgcolor="#E9F3FF";
							else
							$bgcolor="#FFFFFF";
							?>
                            <tr bgcolor="<?  echo $bgcolor; ?>" onClick="js_set_value(<? echo $row[csf("in_house_rate")]; ?>)">
                                <td width="40" align="center"><? echo $i;  ?></td>
                                <td width="170"><? echo $row[csf("const_comp")]; ?></td>
                                <td width="100" align="center"><? echo $conversion_cost_head_array[$row[csf("process_id")]]; ?></td>
                                <td width="100"><? echo $color_arr[$row[csf("color_id")]]; ?></td>
                                <td width="90" align="right"><? echo number_format($row[csf("in_house_rate")],2); ?></td>
                                <td><? echo $unit_of_measurement[$row[csf("uom_id")]]; ?></td> 
                            </tr>
                            <?
							$i++;
						}
						?>
                          <input type="hidden" id="hidden_rate" />  
                        </tbody>
                    </table>
                </div>
            </form>
        </fieldset>
    </div>
</body>
<script  type="text/javascript">setFilterGrid("table_charge",-1)</script>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>    
    
    <?
}

if($action=="lot_search_popup")
{
  	echo load_html_head_contents("Popup Info","../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$company=str_replace("'","",$company);
	$job_no=str_replace("'","",$job_no);
	//echo $job_no;die;
		?>
	<script>
		function js_set_value(str)
		{
			$("#hidden_product").val(str);
			parent.emailwindow.hide(); 
		}
	</script>
	</head>
	<body>
		<div style="width:595px;" >
			<fieldset>
				<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
					<table width="595" cellspacing="0" cellpadding="0" border="1" class="rpt_table" align="center" rules="all">
						<thead>
							<tr>
								<th width="40">Sl No.</th>
                                <th width="100">Lot No</th>
                                <th width="90">Brand</th>
								<th width="200">Product Name Details</th>
                                <th width="80">Stock</th>
								<th>UOM</th> 
							</tr>
						</thead>
					</table>
					<?
					
					$sql="select id,product_name_details,lot,item_code,unit_of_measure,yarn_count_id,brand,current_stock,yarn_comp_type1st,yarn_comp_percent1st,yarn_comp_type2nd,yarn_comp_percent2nd,yarn_type,color from product_details_master where company_id='$company' and item_category_id=1";
					
					//echo $sql;
					$sql_result=sql_select($sql);
					?>
            			<div style="width:595px; overflow-y:scroll; max-height:250px;font-size:12px; overflow-x:hidden;">
						<table width="595" cellspacing="0" cellpadding="0" border="1" class="rpt_table" id="table_charge" style="cursor:pointer" rules="all">
							<tbody>
							<?
							$i=1;
							foreach($sql_result as $row)
							{
								if ($i%2==0)
								$bgcolor="#E9F3FF";
								else
								$bgcolor="#FFFFFF";
								?>
								<tr bgcolor="<? echo $bgcolor; ?>" onClick="js_set_value('<? echo $composition[$row[csf("yarn_comp_type1st")]]." ". $row[csf("yarn_comp_percent1st")]." ". $composition[$row[csf("yarn_comp_type2nd")]]." ". $row[csf("yarn_comp_percent2nd")]." ". $yarn_type[$row[csf("yarn_type")]]." ". $color_arr[$row[csf("color")]]; ?>,<? echo $row[csf("yarn_count_id")]; ?>,<? echo $row[csf("lot")]; ?>,<? echo $row[csf("id")]; ?>')">
									<td width="40" align="center"><p><? echo $i;  ?></p></td>
                                    <td width="100" align="center"><p><? echo $row[csf("lot")]; ?></p></td>
                                    <td width="90"><p><? echo $brand_arr[$row[csf("brand")]]; ?></p></td>
									<td width="200">v<? echo $row[csf("product_name_details")]; ?></p></td>
									<td width="80" align="right"><p><? echo $row[csf("current_stock")]; ?></p></td>
									<td><p><? echo $unit_of_measurement[$row[csf("unit_of_measure")]]; ?></p></td> 
								</tr>
								<?
								$i++;
							}
							?>
							  <input type="hidden" id="hidden_product" style="width:200px;" />  
							</tbody>
						</table>
                        </div>
				</form>
			</fieldset>
		</div>
	</body>
	<script  type="text/javascript">setFilterGrid("table_charge",-1)</script>           
	<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	</html>    
		<?
	//}
}

if($action=="terms_condition_popup")
{
	echo load_html_head_contents("Order Search","../../../", 1, 1, $unicode);
	extract($_REQUEST);
?>
	<script>
	var permission='<? echo $permission; ?>';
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
		 $('#increase_'+i).removeAttr("onClick").attr("onClick","add_break_down_tr("+i+");");
		  $('#decrease_'+i).removeAttr("onClick").attr("onClick","fn_deletebreak_down_tr("+i+")");
		  $('#termscondition_'+i).val("");
		  $( "#tbl_termcondi_details tr:last" ).find( "td:first" ).html(i);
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

function fnc_fabric_booking_terms_condition( operation )
{
	    var row_num=$('#tbl_termcondi_details tr').length-1;
		var data_all="";
		for (var i=1; i<=row_num; i++)
		{
			
			if (form_validation('termscondition_'+i,'Term Condition')==false)
			{
				return;
			}
			
			data_all=data_all+get_submitted_data_string('txt_booking_no*termscondition_'+i,"../../../");
			//alert(data_all);
		}
		var data="action=save_update_delete_fabric_booking_terms_condition&operation="+operation+'&total_row='+row_num+data_all;
	//	alert(data);
		//freeze_window(operation);
		http.open("POST","yarn_dyeing_charge_booking_controller.php",true);
		http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
		http.send(data);
		http.onreadystatechange = fnc_fabric_booking_terms_condition_reponse;
}
function fnc_fabric_booking_terms_condition_reponse()
{
	if(http.readyState == 4) 
	{
	   // alert(http.responseText);
		var reponse=trim(http.responseText).split('**');
			if (reponse[0].length>2) reponse[0]=10;
			if(reponse[0]==0 || reponse[0]==1)
			{
				//$('#txt_terms_condision_book_con').val(reponse[1]);
				parent.emailwindow.hide();
				set_button_status(1, permission, 'fnc_fabric_booking_terms_condition',1,1);
			}
	}
}
    </script>

</head>

<body>
<div align="center" style="width:100%;" >
<? echo load_freeze_divs ("../../../",$permission);  ?>
<fieldset>
        	<form id="termscondi_1" autocomplete="off">
           <input type="text" id="txt_booking_no" name="txt_booking_no" value="<? echo str_replace("'","",$txt_booking_no) ?>" class="text_boxes" readonly />
           <input type="hidden" id="txt_terms_condision_book_con" name="txt_terms_condision_book_con" >
            
            <table width="650" cellspacing="0" class="rpt_table" border="0" id="tbl_termcondi_details" rules="all">
                	<thead>
                    	<tr>
                        	<th width="50">Sl</th><th width="530">Terms</th><th ></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?
					//echo "select id, terms from  wo_booking_terms_condition where booking_no=$txt_booking_no";
					$data_array=sql_select("select id, terms from  wo_booking_terms_condition where booking_no=$txt_booking_no");// quotation_id='$data'
					if(count($data_array)>0)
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
                                    <input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>" /> 
                                    </td>
                                    <td> 
                                    <input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbutton" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
                                    <input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbutton" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?>);" />
                                    </td>
                                </tr>
                            <?
						}
					}
					else
					{
						
					$data_array=sql_select("select id, terms from  lib_yarn_dyeing_terms_con where is_default=1 ");// quotation_id='$data'
					foreach( $data_array as $row )
						{
							$i++;
							?>
							<tr id="settr_1" align="center">
								<td>
								<? echo $i;?>
								</td>
								<td>
								<input type="text" id="termscondition_<? echo $i;?>"   name="termscondition_<? echo $i;?>" style="width:95%"  class="text_boxes"  value="<? echo $row[csf('terms')]; ?>" /> 
								</td>
								<td>
								<input type="button" id="increase_<? echo $i; ?>" style="width:30px" class="formbutton" value="+" onClick="add_break_down_tr(<? echo $i; ?> )" />
								<input type="button" id="decrease_<? echo $i; ?>" style="width:30px" class="formbutton" value="-" onClick="javascript:fn_deletebreak_down_tr(<? echo $i; ?> );" />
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
									echo load_submit_buttons( $permission, "fnc_fabric_booking_terms_condition", 0,0 ,"reset_form('termscondi_1','','','','')",1) ; 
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
}

if($action=="save_update_delete_fabric_booking_terms_condition")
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
		
		//if  ( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}		
		 $id=return_next_id( "id", "wo_booking_terms_condition", 1 ) ;
		 $field_array="id,booking_no,terms";
		 for ($i=1;$i<=$total_row;$i++)
		 {
			 $termscondition="termscondition_".$i;
			if ($i!=1) $data_array .=",";
			$data_array .="(".$id.",".$txt_booking_no.",".$$termscondition.")";
			$id=$id+1;
		 }
		 	//echo "INSERT INTO wo_booking_terms_condition (".$field_array.") VALUES ".$data_array;die;
		//echo "delete from wo_booking_terms_condition where  booking_no =".$txt_booking_no."";
		$rID_de3=execute_query( "delete from wo_booking_terms_condition where  booking_no =".$txt_booking_no."",0);
		//echo $rID_de3;
//print_r();

		 $rID=sql_insert("wo_booking_terms_condition",$field_array,$data_array,1);
		// check_table_status( $_SESSION['menu_id'],0);
		if($db_type==0)
		{
			if($rID ){
				mysql_query("COMMIT");  
				echo "0**".$txt_booking_no;
			}
			else{
				mysql_query("ROLLBACK"); 
				echo "10**".$txt_booking_no;
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID_de3)
			{
			oci_commit($con);
			echo "0**".$txt_booking_no;
			}
			
		}
		else{
			oci_rollback($con);
			echo "10**".$txt_booking_no;
			}
		disconnect($con);
		die;
	}	
}



if($action=="show_with_multiple_job")
{
	//echo "xxxx";die;
	//echo load_html_head_contents("Yarn Dyeing WO", "../../../", 1, 1,$unicode,'','');
	extract($_REQUEST);
	$form_name=str_replace("'","",$form_name);
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$update_id=str_replace("'","",$update_id);
	$txt_booking_no=str_replace("'","",$txt_booking_no);
	$buyer_name_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	$brand_arr=return_library_array( "select id,brand_name from  lib_brand",'id','brand_name');
	$job_quantity_arr=return_library_array( "select job_no,job_quantity from wo_po_details_master",'job_no','job_quantity');
	//$po_qnty_tot=return_field_value( "sum(plan_cut)", "wo_po_break_down","id in(".str_replace("'","",$txt_order_no_id).")");
	?>
	<div style="width:900px" align="center">      
        <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
           <tr>
               <td width="100"> 
               </td>
               <td width="1000">                                     
                    <table width="100%" cellpadding="0" cellspacing="0" >
                        <tr>
                            <td align="center" style="font-size:20px;">
                              <?php      
                                    echo $company_library[$cbo_company_name];
                              ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="font-size:14px">  
                            <?
                            $nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$cbo_company_name"); 
                            foreach ($nameArray as $result)
                            { 
                            ?>
                                            
                                            Email Address: <? echo $result[csf('email')];?> 
                                            Website No: <? echo $result[csf('website')];
                            }
                              
							               ?>   
                               </td> 
                            </tr>
                            <tr>
                            <td align="center" style="font-size:20px">  
                            <strong>Yarn Dyeing Work Order </strong>
                             </td> 
                            </tr>
                      </table>
                </td>       
            </tr>
       </table>
		<?
		//echo "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention,a.delivery_date,a.delivery_date_end,a.dy_delivery_date_start,a.dy_delivery_date_end,a.currency from wo_yarn_dyeing_mst a where a.id=$update_id";
        $nameArray=sql_select( "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention,a.delivery_date,a.delivery_date_end,a.dy_delivery_date_start,a.dy_delivery_date_end,a.currency,a.ecchange_rate from wo_yarn_dyeing_mst a where a.id=$update_id"); 
        foreach ($nameArray as $result)
        {
			$work_order=$result[csf('ydw_no')];
			$supplier_id=$result[csf('supplier_id')];
			$booking_date=$result[csf('booking_date')];
			$attention=$result[csf('attention')];
			$delivery_date=$result[csf('delivery_date')];
			$delivery_date_end=$result[csf('delivery_date_end')];
			$dy_delivery_start=$result[csf('dy_delivery_date_start')];
			$dy_delivery_end=$result[csf('dy_delivery_date_end')];
			$currency_id=$result[csf('currency')];
			$exchange_rate=$result[csf('ecchange_rate')];
			
        }
		
		
        ?>
       <table width="900" style="" align="center">
       		<tr>
            	<td width="350"  style="font-size:12px">
                        <table width="350" style="" align="left">
                            <tr  >
                                <td   width="120"><b>To</b>   </td>
                                <td width="230">:&nbsp;&nbsp;<? echo $supplier_arr[$supplier_id];?></td>
                            </tr>
                            
                             <tr>
                                <td  ><b>Wo No.</b>   </td>
                                <td  >:&nbsp;&nbsp;<? echo $work_order;?>    </td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Attention</b></td>
                                <td >:&nbsp;&nbsp;<? echo $attention; ?></td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Booking Date</b></td>
                                <td >:&nbsp;&nbsp;<? if($booking_date!="0000-00-00" || $booking_date!="") echo change_date_format($booking_date); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>Currency</b></td>
                                <td >:&nbsp;&nbsp;<? echo $currency[$currency_id]; ?></td>
                            </tr>  
                        </table>
                </td>
                <td width="350"  style="font-size:12px">
                		<table width="350" style="" align="left">
                            <tr>
                                <td  width="120"><b>G/Y Issue Start</b>   </td>
                                <td width="230" >:&nbsp;&nbsp;<? if($delivery_date!="0000-00-00" || $delivery_date!="") echo change_date_format($delivery_date); else echo "";?>    </td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>G/Y Issue End</b></td>
                                <td >:&nbsp;&nbsp;<? if($delivery_date_end!="0000-00-00" || $delivery_date_end!="") echo change_date_format($delivery_date_end);  else echo ""; ?></td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery Start </b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_start!="0000-00-00" || $dy_delivery_start!="") echo change_date_format($dy_delivery_start); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery End</b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_end!="0000-00-00" || $dy_delivery_end!="") echo change_date_format($dy_delivery_end); else echo "";?></td>
                            </tr>  
                        </table>
                </td>
                <td width="200"  style="font-size:12px">
                        <?  
						 	$image_location=return_field_value("image_location","common_photo_library","master_tble_id='$update_id' and form_name='$form_name'","image_location");
						?>
                        <img src="<? echo '../../'.$image_location; ?>" width="120" height="100" border="2" />
                </td>
            </tr>
       </table>
       </br>
       
        <table width="1180" align="center" border="1"  cellpadding="0" cellspacing="0" rules="all" class="rpt_table">
        	<thead>
            <tr>
             	<th width="30" align="center">Sl</th>
                <th width="65" align="center">Color</th>
                <th width="80" align="center">Color Range</th>
                <th width="70" align="center">File No</th>
                <th width="70" align="center">Internal Ref. No</th>
                <th  align="center" width="50">Ref No.</th>
                <th  align="center" width="70">Style Ref.No.</th>
                <th width="30" align="center">Yarn Count</th>
                <th width="140" align="center">Yarn Description</th>
                <th width="40" align="center">Brand</th>
                <th width="40" align="center">Lot</th>
                <th width="60" align="center">WO Qty</th>
                <th width="50" align="center">Dyeing Rate</th>
                <th width="70" align="center">Amount</th>
                <th  align="center" width="40">Min Req. Cone</th>
                <th  align="center" width="80">Job No.</th>
                <th  align="center" width="80">Buyer</th>
                <th  align="center">Order No</th>
            </tr>
            </thead>
            <?
			
			//$style_no=return_field_value( "style_ref_no", " wo_po_details_master","job_no='".$row[csf("job_no")]."'"); 
				 //echo $style_no;
				 $multi_job_arr=array();
				 $style_no=sql_select("select a.style_ref_no,b.pub_shipment_date,a.job_no,a.buyer_name,b.po_number from wo_po_details_master a,wo_po_break_down b where a.job_no=b.job_no_mst and  b.status_active=1 and b.is_deleted=0");
				 
				 foreach($style_no as $row_s)
				 {
					$multi_job_arr[$row_s[csf('job_no')]]['style']=$row_s[csf('style_ref_no')];
					$multi_job_arr[$row_s[csf('job_no')]]['buyer']=$row_s[csf('buyer_name')];
					
					$multi_job_arr[$row_s[csf('job_no')]]['po_no'].=$row_s[csf('po_number')].",";
					$multi_job_arr[$row_s[csf('job_no')]]['ship'].=$row_s[csf('pub_shipment_date')].",";
				 }
				// $bayer_num=return_field_value("a.buyer_name as buyer_name","wo_po_details_master a","a.job_no='".$row[csf("job_no")]."'","buyer_name");
				 /*$buyer_id_arr=array();
				 $buyer_id=sql_select("select buyer_name,job_no from wo_po_details_master group by job_no,buyer_name ");
				 foreach($buyer_id as $row_b)
				 {
				$buyer_id_arr[$row_b[csf('job_no')]]['job']=$row_b[csf('buyer_name')];	 
				 }*/
				 
			/*if($db_type==0) $select_field_grp="group by b.job_no_id, b.count, b.yarn_color, b.color_range order by b.id"; 
			else if($db_type==2) $select_field_grp=" group by b.job_no_id, b.yarn_color, b.color_range,a.id,b.product_id,b.job_no,b.job_no_id,b.yarn_color,b.yarn_description,b.count,b.color_range,b.dyeing_charge,b.min_require_cone,b.referance_no, a.ydw_no,b.id  order by b.id";*/
			
	   $sql="select a.id, a.ydw_no,b.id as dtls_id,b.product_id,b.job_no,b.job_no_id,b.yarn_color,b.yarn_description,b.count,b.color_range,b.yarn_wo_qty as yarn_wo_qty,b.dyeing_charge,b.amount as amount,b.min_require_cone,b.referance_no, b.file_no, b.internal_ref_no
			from 
					wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b 
			where 
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and a.id=b.mst_id and a.id=$update_id";
					
          
			/*$sql_color="select id,product_id,job_no,job_no_id,yarn_color,yarn_description,count,color_range,sum(yarn_wo_qty) as yarn_wo_qty,dyeing_charge,sum(amount) as amount,min_require_cone,referance_no
			from 
					wo_yarn_dyeing_dtls
			where 
					status_active=1 and id in($total_dtls_id) group by yarn_color, color_range ";*/
			//echo $sql;die;
			$sql_result=sql_select($sql);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";$tot_job_no='';$total_dtls_id=0;
			foreach($sql_result as $row)
			{
				
				if($tot_job_no=="") $tot_job_no=$row[csf("job_no")]; else $tot_job_no=$tot_job_no.",".$row[csf("job_no")];
				if($total_dtls_id==0) $total_dtls_id=$row[csf("dtls_id")]; else $total_dtls_id=$total_dtls_id.",".$row[csf("dtls_id")];
				
				$product_id=$row[csf("product_id")];
				//var_dump($product_id);
				if($product_id)
				{ 
					$sql_brand=sql_select("select lot,brand from product_details_master where id in($product_id)");
					foreach($sql_brand as $row_barand)
					{
						$lot_amt=$row_barand[csf("lot")];
						$brand=$row_barand[csf("brand")];
					}
					
				}
				
			//$yarn_count_des=explode(" ",$row[csf("yarn_description")]);	

			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";	
			
			?>
            <tr bgcolor="<? echo $bgcolor; ?>">
            	<td align="center"><p><? echo $i; ?></p></td>
                <td><p><? echo $color_arr[$row[csf("yarn_color")]]; ?>&nbsp;</p></td>
                <td><p><? echo $color_range[$row[csf("color_range")]]; ?>&nbsp;</p></td>
                <td><p><? echo $row[csf("file_no")]; ?>&nbsp;</p></td>
                <td><p><? echo $row[csf("internal_ref_no")]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $row[csf("referance_no")]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $multi_job_arr[$row[csf('job_no')]]['style']; ?>&nbsp;</p> </td>
                <td align="center"><p><? echo $count_arr[$row[csf("count")]]; ?>&nbsp;</p></td>
                <td> <p><? echo $row[csf("yarn_description")]; ?> &nbsp;</p></td>
                <td><p><? echo $brand_arr[$brand]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $lot_amt; ?>&nbsp;</p></td>
                <td align="right"><? echo $row[csf("yarn_wo_qty")]; $total_qty+=$row[csf("yarn_wo_qty")]; ?></td>
                <td align="right"><? echo $row[csf("dyeing_charge")]; ?></td>
                <td align="right"><? echo number_format($row[csf("amount")],2);  $total_amount+=$row[csf("amount")];?> </td>
                <td align="center"><p><? echo $row[csf("min_require_cone")]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $row[csf("job_no")]; ?>&nbsp;</p></td>
                <td align="center"><p> <? $buyer=$multi_job_arr[$row[csf('job_no')]]['buyer']; echo $buyer_arr[$buyer]; ?>&nbsp;</p> </td>
                <td align="center">
                <div style="width:120px; word-wrap:break-word">
				<?
					//$order_no=return_field_value("b.po_number as po_number","wo_po_details_master a, wo_po_break_down b","a.job_no=b.job_no_mst and a.job_no='".$row[csf("job_no")]."'","po_number");
				//	echo $order_no;
					echo substr($multi_job_arr[$row[csf('job_no')]]['po_no'],0,-1);
				?>
                </div>
                </td>
            </tr>
            <?
			$i++;
			$yarn_count_des="";
			$style_no="";
			}
			?>
             <tr>
                <td colspan="11" align="right"><strong>Total:</strong>&nbsp;&nbsp;</td>
                <td align="right" ><b><? echo $total_qty; ?></b></td>
                <td align="right">&nbsp;</td>
                <td align="right"><b><? echo number_format($total_amount,2); ?></b></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
             <?
       $mcurrency="";
	   $dcurrency="";
	   if($currency_id==1)
	   {
		$mcurrency='Taka';
		$dcurrency='Paisa'; 
	   }
	   if($currency_id==2)
	   {
		$mcurrency='USD';
		$dcurrency='CENTS'; 
	   }
	   if($currency_id==3)
	   {
		$mcurrency='EURO';
		$dcurrency='CENTS'; 
	   }
	   ?>
            <tr> 
            <td colspan="16" align="center">Total Dyeing Amount (in word): &nbsp;<? echo number_to_words(def_number_format($total_amount,2,""),$mcurrency, $dcurrency); //echo number_to_words($total_amount,"USD", "CENTS");?> </td> 
            </tr>
        </table>
        
        
          <!--==============================================AS PER GMTS COLOR START=========================================  -->
        <table width="1080" style="" align="center"><tr><td><strong>Note:</strong></td></tr></table>
        
        <table  width="1080" class="rpt_table"    border="0" cellpadding="0" cellspacing="0" align="center">
        <thead>
            <tr style="border:1px solid black;">
                <th width="3%" style="border:1px solid black;">Sl</th><th width="97%" style="border:1px solid black;">Special Instruction</th>
            </tr>
        </thead>
        <tbody>
        <?
		//echo "select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'";
		//echo "select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'";
        $data_array=sql_select("select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'");// quotation_id='$data'
        if ( count($data_array)>0)
        {
            $i=0;
            foreach( $data_array as $row )
            {
                $i++;
                ?>
                    <tr id="settr_1" align="" style="border:1px solid black;">
                        <td style="border:1px solid black;">
                        <? echo $i;?>
                        </td>
                        <td style="border:1px solid black;">
                        <? echo $row[csf('terms')]; ?>
                        </td>
                    </tr>
                <?
            }
        }
        else
        {
			$i=0;
        $data_array=sql_select("select id, terms from  lib_yarn_dyeing_terms_con");// quotation_id='$data'
        foreach( $data_array as $row )
            {
				$i++;
				?>
				<tr id="settr_1" align="" style="border:1px solid black;">
					<td style="border:1px solid black;">
					<? echo $i;?>
					</td>
					<td style="border:1px solid black;">
					<? echo $row[csf('terms')]; ?>
					</td>
				</tr>
				<? 
            }
        } 
        ?>
    </tbody>
    </table>
     <br> <br>
  <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1080" class="rpt_table" >
  		<thead>
        	<tr> 
            	<th colspan="9" align="center"><b> Comments</b> </th>
            </tr>
            <tr>
                <th width="40">SL</th>
                <th width="200">Job</th>
                <th width="200">PO No</th>
                <th width="80">Ship Date</th>
                <th width="80">Pre-Cost Value</th>
                <th width="80">WO Value</th>
               
                 <th width="80">Balance</th>
                <th width="">Comments </th>
            </tr>
        </thead>
       <tbody>
       <?
					
					
					$job_cond_arr=array_unique(explode(",",$tot_job_no));
						/*$all_job=0;
						foreach ($job_cond as $job)
						{
							
							if($all_job=='') $all_job=$job; else $all_job.=",".$job;
						}*/
						//echo $all_job;
					// Conversion 
					$gmtsitem_ratio_array=array();
					$gmtsitem_ratio_sql=sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where job_no in('".implode($job_cond_arr,"','")."')");// where job_no ='FAL-14-01157'
					foreach($gmtsitem_ratio_sql as $gmtsitem_ratio_sql_row)
					{
					$gmtsitem_ratio_array[$gmtsitem_ratio_sql_row[csf('job_no')]][$gmtsitem_ratio_sql_row[csf('gmts_item_id')]]=$gmtsitem_ratio_sql_row[csf('set_item_ratio')];	
					}
					$costing_per_arr=return_library_array( "select job_no,costing_per from wo_pre_cost_mst where job_no in('".implode($job_cond_arr,"','")."')", "job_no", "costing_per");
					$conv_data=array();
					 $sql_conv="select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.req_qnty,f.charge_unit,f.amount,f.color_break_down   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and d.id=f.fabric_description  and e.cons !=0 and f.cons_process=30  and  a.job_no in('".implode($job_cond_arr,"','")."') and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1
					UNION ALL
					select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.req_qnty,f.charge_unit,f.amount,f.color_break_down   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and f.fabric_description=0  and e.cons !=0 and f.cons_process=30   and  a.job_no in('".implode($job_cond_arr,"','")."') and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 ";
					$data_arr_conv=sql_select($sql_conv);
					foreach($data_arr_conv as $conv_row)
					{
						$costing_per_qty=0;
						$costing_per=$costing_per_arr[$conv_row[csf('job_no')]];
						if($costing_per==1)
						{
						$costing_per_qty=12	;
						}
						if($costing_per==2)
						{
						$costing_per_qty=1;	
						}
						if($costing_per==3)
						{
						$costing_per_qty=24	;
						}
						if($costing_per==4)
						{
						$costing_per_qty=36	;
						}
						if($costing_per==5)
						{
						$costing_per_qty=48	;
						}
						
						$set_item_ratio=$gmtsitem_ratio_array[$conv_row[csf('job_no')]][$conv_row[csf('item_number_id')]];
						$convcolorrate=array();
						if($conv_row[csf('color_break_down')] !="")
						{
							$arr_1=explode("__",$conv_row[csf('color_break_down')]);
							for($ci=0;$ci<count($arr_1);$ci++)
							{
							$arr_2=explode("_",$arr_1[$ci]);
							$convcolorrate[$arr_2[0]]=$arr_2[1];
								
							}
						}
						//print_r($convcolorrate);
						//echo "<br/>";
						$convrate=0;
						$convqnty =def_number_format(($conv_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$conv_row[csf("req_qnty")],5,"");
						
						$convrate=$conv_row[csf('charge_unit')];
						$convamount=def_number_format($convqnty*$convrate,5,"");
						$conv_data[$conv_row[csf('job_no')]]['conv_amount']+=$convamount;
					
					}
					
					$po_qty_arr=array();$yarn_data_arr=array();
					$sql_po_qty=sql_select("select b.id as po_id,b.pub_shipment_date,sum(b.po_quantity) as order_quantity,(sum(b.po_quantity)/a.total_set_qnty) as order_quantity_set  from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst   and a.is_deleted=0  and a.status_active=1 group by b.id,a.total_set_qnty,b.pub_shipment_date");
					foreach( $sql_po_qty as $row)
					{
						$po_qty_arr[$row[csf("po_id")]]['order_quantity']=$row[csf("order_quantity_set")];
						$po_qty_arr[$row[csf("po_id")]]['pub_shipment_date']=$row[csf("pub_shipment_date")];
					}
					$pre_cost=sql_select("select job_no,sum(amount) AS yarn_dyeing_cost
					from wo_pre_cost_fab_conv_cost_dtls where cons_process=30 and status_active=1 and is_deleted=0 group by job_no");
					foreach($pre_cost as $row)
					{ 
						$yarn_data_arr[$row[csf('job_no')]]['yarn_dyeing']=$row[csf('yarn_dyeing_cost')];	
					}
					$prev_job_entry=return_library_array( "select b.job_no_id, sum(b.amount) as job_amt from wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b where a.id=b.mst_id and a.entry_form=41 and b.status_active=1 and b.is_deleted=0 and b.id not in($total_dtls_id)  group by b.job_no_id", "job_no_id", "job_amt");
					
					$i=1; $tot_pre_yarn_dyeing=0;$tot_yarn_dyeing=0;$tot_balance_yarn_dyeing=0;
					
					if($db_type==2) $group_concat_all="  listagg(CAST(c.id as VARCHAR(4000)),',') within group (order by c.id) as po_id ,listagg(CAST(c.pub_shipment_date as VARCHAR(4000)),',') within group (order by c.pub_shipment_date) as pub_shipment_date  ";
					else { $group_concat_all="group_concat(c.id) as po_id,group_concat(c.pub_shipment_date) as pub_shipment_date";}
					 
					 $yarn_data=("select b.job_no_id, b.job_no,sum(b.amount) as amount, a.currency
					from wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst a where a.id=b.mst_id and a.id=$update_id and  a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0   group by b.job_no_id, b.job_no, a.currency");
					
                    $nameArray=sql_select( $yarn_data );
                    foreach ($nameArray as $selectResult)
                    {
						$costing_per=return_field_value("costing_per", "wo_pre_cost_mst", "job_no='".$selectResult[csf('job_no')]."'");
						//echo $costing_per;
						//echo $selectResult[csf('job_no')];
						if($costing_per==1)
						{
							$costing_per_qty=12;
						}
						else if($costing_per==2)
						{
							$costing_per_qty=1;
						}
						else if($costing_per==3)
						{
							$costing_per_qty=24;
						}
						else if($costing_per==4)
						{
							$costing_per_qty=36;
						}
						else if($costing_per==5)
						{
							$costing_per_qty=48;
						}
						
						
						$all_po=array_unique(explode(",",$selectResult[csf("po_id")]));
						
						$ship_cond='';$po_no='';
						
						$po_qty=0;
						foreach ($all_po as $po_row)
						{
							$po_qty+=$po_qty_arr[$po_row]['order_quantity'];
							//if($po_no=='') $po_no=$order_arr[$po_row]; else $po_no.=",".$order_arr[$po_row];
						}
						 $po_no=$multi_job_arr[$selectResult[csf('job_no')]]['po_no'];
						 $ship_date=$multi_job_arr[$selectResult[csf('job_no')]]['ship'];
						 $shipment_date=array_unique(explode(",",$ship_date));
						foreach ($shipment_date as $date_row)
						{
							if($ship_cond=='') $ship_cond=change_date_format($date_row); else $ship_cond.=",".change_date_format($date_row);
						}
						
						//$po_qty=$po_qty_arr[$selectResult[csf('po_id')]]['order_quantity'];
						$job_qty=$job_quantity_arr[$selectResult[csf('job_no')]];
						//$pre_cost_yarn_deying=($yarn_data_arr[$selectResult[csf('job_no')]]['yarn_dyeing']/$costing_per_qty)*$po_qty;
						$pre_cost_yarn_deying=$conv_data[$selectResult[csf('job_no')]]['conv_amount'];
						//$tot_yarn_dyeing=$selectResult[csf("amount")]/$exchange_rate;
						if($selectResult[csf("currency")]==2)
						{
							$tot_yarn_dyeing=$selectResult[csf("amount")]+$prev_job_entry[$selectResult[csf("job_no_id")]];
						}
						else
						{
							$current_date=date("Y-m-d");
							$currency_rate=set_conversion_rate(2, $current_date );
							$tot_yarn_dyeing=$selectResult[csf("amount")]+$prev_job_entry[$selectResult[csf("job_no_id")]];
							$tot_yarn_dyeing=$tot_yarn_dyeing/$currency_rate;
						}
						
						
						
						
	   ?>
                    <tr>
                    <td width="40"><? echo $i;?></td>
                    <td width="200">
					<? echo $selectResult[csf('job_no')];?> 
                    </td>
                    <td width="200">
					<? echo $po_no;?> 
                    </td>
                    <td width="80" align="right">
					<? echo $ship_cond;?> 
                    
                    </td>
                     <td width="80" align="right">
                     <? echo number_format($pre_cost_yarn_deying,2); ?>
                    </td>
                     <td width="80" align="right">
                    <? echo number_format($tot_yarn_dyeing,2);//$tot_yarn_dyeing=($yarn_dyeing_charge*$po_qty)/$job_qty;  ?>
                    </td>
                  
                    <td width="80" align="right">
                       <? $tot_balance=$pre_cost_yarn_deying-$tot_yarn_dyeing; echo number_format($tot_balance,2); ?>
                    </td>
                    <td width="">
                    <? 
					if( $pre_cost_yarn_deying>$tot_yarn_dyeing)
						{
						echo "Less Booking";
						}
					else if ($pre_cost_yarn_deying<$tot_yarn_dyeing) 
						{
						echo "Over Booking";
						} 
					else if ($pre_cost_yarn_deying==$tot_yarn_dyeing) 
						{
							echo "As Per";
						} 
					else
						{
						echo "";
						}
						?>
                    </td>
                    </tr>
	   <?
			   $tot_pre_yarn_dyeing+=$pre_cost_yarn_deying;
			   $total_yarn_dyeing+=$tot_yarn_dyeing;
			    $tot_balance_yarn_dyeing+=$tot_balance;
	 			$i++;
					}
       ?>
	</tbody>
        <tfoot>
            <tr>
                <td colspan="4" align="right">  <b>Total</b></td>
                <td align="right"> <b><? echo number_format($tot_pre_yarn_dyeing,2); ?></b></td>
                <td  align="right"><b> <? echo number_format($total_yarn_dyeing,2); ?> </b></td>
                 <td  align="right"><b> <? echo number_format($tot_balance_yarn_dyeing,2); ?></b> </td>
                 <td>&nbsp;  </td>
             </tr>
        </tfoot>
    </table>
        
    </div>
    <div>
		<?
        	echo signature_table(43, $cbo_company_name, "1080px");
        ?>
    </div>
<?
}

if($action=="show_with_multiple_job_without_rate")
{
	
	//echo "uuuu";die;
	//echo load_html_head_contents("Yarn Dyeing WO", "../../../", 1, 1,$unicode,'','');
	extract($_REQUEST);
	$form_name=str_replace("'","",$form_name);
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$update_id=str_replace("'","",$update_id);
	$txt_booking_no=str_replace("'","",$txt_booking_no);
	$buyer_name_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	$brand_arr=return_library_array( "select id,brand_name from  lib_brand",'id','brand_name');
	//$po_qnty_tot=return_field_value( "sum(plan_cut)", "wo_po_break_down","id in(".str_replace("'","",$txt_order_no_id).")");
	?>
	<div style="width:950px" align="center">      
        <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
           <tr>
               <td width="100"> 
               </td>
               <td width="900">                                     
                    <table width="100%" cellpadding="0" cellspacing="0" >
                        <tr>
                            <td align="center" style="font-size:20px;">
                              <?php      
                                    echo $company_library[$cbo_company_name];
                              ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="font-size:14px">  
                            <?
                            $nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$cbo_company_name"); 
                            foreach ($nameArray as $result)
                            { 
                            ?>
                                            Email Address: <? echo $result[csf('email')];?> 
                                            Website No: <? echo $result[csf('website')];
                            }
							               ?>   
                               </td> 
                            </tr>
                            <tr>
                            <td align="center" style="font-size:20px">  
                            <strong>Yarn Dyeing Work Order </strong>
                             </td> 
                            </tr>
                      </table>
                </td>       
            </tr>
       </table>
		<?
		//echo "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention  from wo_yarn_dyeing_mst a where a.id=$update_id";die;
        $nameArray=sql_select( "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention,a.delivery_date,a.delivery_date_end,a.dy_delivery_date_start,a.dy_delivery_date_end,a.currency from wo_yarn_dyeing_mst a where a.id=$update_id"); 
        foreach ($nameArray as $result)
        {
			$work_order=$result[csf('ydw_no')];
			$supplier_id=$result[csf('supplier_id')];
			$booking_date=$result[csf('booking_date')];
			$currency_id=$result[csf('currency')];
			$attention=$result[csf('attention')];
			$delivery_date=$result[csf('delivery_date')];
			$delivery_date_end=$result[csf('delivery_date_end')];
			$dy_delivery_start=$result[csf('dy_delivery_date_start')];
			$dy_delivery_end=$result[csf('dy_delivery_date_end')];
        }
		
        ?>
       <table width="900" style="" align="center">
       		<tr>
            	<td width="350"  style="font-size:12px">
                        <table width="350" style="" align="left">
                            <tr  >
                                <td   width="120"><b>To</b>   </td>
                                <td width="230">:&nbsp;&nbsp;<? echo $supplier_arr[$supplier_id];?></td>
                            </tr>
                            
                             <tr>
                                <td  ><b>Wo No.</b>   </td>
                                <td  >:&nbsp;&nbsp;<? echo $work_order;?>    </td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Attention</b></td>
                                <td >:&nbsp;&nbsp;<? echo $attention; ?></td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Booking Date</b></td>
                                <td >:&nbsp;&nbsp;<? if($booking_date!="0000-00-00" || $booking_date!="") echo change_date_format($booking_date); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>Currency</b></td>
                                <td >:&nbsp;&nbsp;<? echo $currency[$currency_id]; ?></td>
                            </tr>  
                        </table>
                </td>
                <td width="350"  style="font-size:12px">
                		<table width="350" style="" align="left">
                            <tr>
                                <td  width="120"><b>G/Y Issue Start</b>   </td>
                                <td width="230" >:&nbsp;&nbsp;<? if($delivery_date!="0000-00-00" || $delivery_date!="") echo change_date_format($delivery_date); else echo "";?>    </td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>G/Y Issue End</b></td>
                                <td >:&nbsp;&nbsp;<? if($delivery_date_end!="0000-00-00" || $delivery_date_end!="") echo change_date_format($delivery_date_end);  else echo ""; ?></td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery Start </b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_start!="0000-00-00" || $dy_delivery_start!="") echo change_date_format($dy_delivery_start); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery End</b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_end!="0000-00-00" || $dy_delivery_end!="") echo change_date_format($dy_delivery_end); else echo "";?></td>
                            </tr>  
                        </table>
                </td>
                <td width="200"  style="font-size:12px">
                        <?  
						 	$image_location=return_field_value("image_location","common_photo_library","master_tble_id='$update_id' and form_name='$form_name'","image_location");
						?>
                        <img src="<? echo '../../'.$image_location; ?>" width="120" height="100" border="2" />
                </td>
            </tr>
       </table>
       </br>
       
        <table width="950" align="center" border="1"  cellpadding="0" cellspacing="0" rules="all" class="rpt_table">
        	<thead>
            <tr>
             	<th width="30" align="center">Sl</th>
                <th width="65" align="center">Color</th>
                <th width="80" align="center">Color Range</th>
                <th  align="center" width="50">Ref No.</th>
                <th  align="center" width="70">Style Ref.No.</th>
                <th width="30" align="center">Yarn Count</th>
                <th width="140" align="center">Yarn Description</th>
                <th width="60" align="center">Brand</th>
                <th width="50" align="center">Lot</th>
                <th width="60" align="center">WO Qty</th>
                <th  align="center" width="50">Min Req. Cone</th>
                <th  align="center" width="80">Job No.</th>
                <th  align="center" width="80">Buyer</th>
                <th  align="center" >Order No</th>
            </tr>
            </thead>
            <?
			if($db_type==0) $select_field_grp="group by  b.job_no_id, b.count, b.yarn_color, b.color_range order by b.id"; 
			else if($db_type==2) $select_field_grp="group by b.job_no_id, b.yarn_color, b.color_range,a.id, a.ydw_no,b.id,b.product_id,b.job_no,b.yarn_description,b.count,b.color_range,b.dyeing_charge,b.min_require_cone,b.referance_no order by b.id ";
				 $multi_job_arr=array();
				 $style_no=sql_select("select a.style_ref_no,a.job_no,a.buyer_name,b.po_number from wo_po_details_master a,wo_po_break_down b where a.job_no=b.job_no_mst and  b.status_active=1 and b.is_deleted=0");
				 
				 foreach($style_no as $row_s)
				 {
				$multi_job_arr[$row_s[csf('job_no')]]['style']=$row_s[csf('style_ref_no')];
				$multi_job_arr[$row_s[csf('job_no')]]['buyer']=$row_s[csf('buyer_name')];
				$multi_job_arr[$row_s[csf('job_no')]]['po_no'].=$row_s[csf('po_number')].",";
				 }		
	   $sql="select a.id, a.ydw_no,b.id as dtls_id,b.product_id,b.job_no,b.job_no_id,b.yarn_color,b.yarn_description,b.count,b.color_range,sum(b.yarn_wo_qty) as yarn_wo_qty,b.dyeing_charge,sum(b.amount) as amount,b.min_require_cone,b.referance_no
			from 
					wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b 
			where 
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and a.id=b.mst_id and a.id=$update_id $select_field_grp";
         
			$sql_result=sql_select($sql);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";
			foreach($sql_result as $row)
			{
				$product_id=$row[csf("product_id")];
				//var_dump($product_id);
				if($product_id)
				{
					$sql_brand=sql_select("select lot,brand from product_details_master where id in($product_id)");
					foreach($sql_brand as $row_barand)
					{
						$lot_amt=$row_barand[csf("lot")];
						$brand=$row_barand[csf("brand")];
					}
					
				}
				
			//$yarn_count_des=explode(" ",$row[csf("yarn_description")]);	

			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";	
			
			?>
            <tr bgcolor="<? echo $bgcolor; ?>">
            	<td align="center"><? echo $i; ?></td>
                <td><? echo $color_arr[$row[csf("yarn_color")]]; ?></td>
                <td><? echo $color_range[$row[csf("color_range")]]; ?></td>
                <td align="center"><? echo $row[csf("referance_no")]; ?></td>
                <td align="center">
				<?
				// $style_no=return_field_value( "style_ref_no", " wo_po_details_master","job_no='".$row[csf("job_no")]."'"); 
				// echo $style_no;
				echo $multi_job_arr[$row[csf('job_no')]]['style'];
				?>
                </td>
                <td align="center"><? echo $count_arr[$row[csf("count")]]; //$count_arr[$row[csf("count")]]; ?></td>
                <td>
				<?
				echo $row[csf("yarn_description")];
				?>
                </td>
                <td><? echo $brand_arr[$brand]; ?></td>
                <td align="center"><? echo $lot_amt; ?></td>
                <td align="right"><? echo $row[csf("yarn_wo_qty")]; $total_qty+=$row[csf("yarn_wo_qty")]; ?>&nbsp;</td>
                <td align="center"><? echo $row[csf("min_require_cone")]; ?></td>
                <td align="center"><? echo $row[csf("job_no")]; ?></td>
                <td align="center">
				<?
					//$bayer_num=return_field_value("a.buyer_name as buyer_name","wo_po_details_master a","a.job_no='".$row[csf("job_no")]."'","buyer_name");
					//echo $buyer_arr[$bayer_num];
					$buyer=$multi_job_arr[$row[csf('job_no')]]['buyer'];
					echo $buyer_arr[$buyer];
					//echo $multi_job_arr[$row[csf('job_no')]]['buyer'];
				?>
                </td>
                
                <td align="center">
				<div style="width:120px; word-wrap:break-word">
				<?
					//$order_no=return_field_value("b.po_number as po_number","wo_po_details_master a, wo_po_break_down b","a.job_no=b.job_no_mst and a.job_no='".$row[csf("job_no")]."'","po_number");
				//	echo $order_no;
					echo substr($multi_job_arr[$row[csf('job_no')]]['po_no'],0,-1);
				?>
                </div>
                </td>
            </tr>
            <?
			$i++;
			$yarn_count_des="";
			$style_no="";
			}
			?>
             <tr>
                <td colspan="9" align="right"><strong>Total:</strong>&nbsp;&nbsp;</td>
                <td align="right" ><b><? echo $total_qty; ?></b></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </table>
        
        
          <!--==============================================AS PER GMTS COLOR START=========================================  -->
        <table width="950" style="" align="center"><tr><td><strong>Note:</strong></td></tr></table>
        
        <table  width="950" class="rpt_table"    border="0" cellpadding="0" cellspacing="0" align="center">
        <thead>
            <tr style="border:1px solid black;">
                <th width="3%" style="border:1px solid black;">Sl</th><th width="97%" style="border:1px solid black;">Special Instruction</th>
            </tr>
        </thead>
        <tbody>
        <?
		//echo "select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'";
        $data_array=sql_select("select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'");// quotation_id='$data'
        if ( count($data_array)>0)
        {
            $i=0;
            foreach( $data_array as $row )
            {
                $i++;
                ?>
                    <tr id="settr_1" align="" style="border:1px solid black;">
                        <td style="border:1px solid black;">
                        <? echo $i;?>
                        </td>
                        <td style="border:1px solid black;">
                        <? echo $row[csf('terms')]; ?>
                        </td>
                    </tr>
                <?
            }
        }
        else
        {
			$i=0;
        $data_array=sql_select("select id, terms from  lib_yarn_dyeing_terms_con");// quotation_id='$data'
        foreach( $data_array as $row )
            {
				$i++;
				?>
				<tr id="settr_1" align="" style="border:1px solid black;">
					<td style="border:1px solid black;">
					<? echo $i;?>
					</td>
					<td style="border:1px solid black;">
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
    <div>
		<?
        	echo signature_table(43, $cbo_company_name, "950px");
        ?>
    </div>
<?

}



if($action=="show_without_rate_booking_report")
{
	//echo "uuuu";die;
	//echo load_html_head_contents("Yarn Dyeing WO", "../../../", 1, 1,$unicode,'','');
	extract($_REQUEST);
	$form_name=str_replace("'","",$form_name);
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$update_id=str_replace("'","",$update_id);
	$txt_booking_no=str_replace("'","",$txt_booking_no);
	$buyer_name_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	$brand_arr=return_library_array( "select id,brand_name from  lib_brand",'id','brand_name');
	//$po_qnty_tot=return_field_value( "sum(plan_cut)", "wo_po_break_down","id in(".str_replace("'","",$txt_order_no_id).")");
	?>
	<div style="width:950px" align="center">      
      <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
           <tr>
              
               <td width="700">                                     
                    <table width="100%" cellpadding="0" cellspacing="0" >
                        <tr>
                            <td align="center" style="font-size:20px;">
                              <?php      
                                    echo $company_library[$cbo_company_name];
                              ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="font-size:14px">  
                            <?
                            $nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$cbo_company_name"); 
                            foreach ($nameArray as $result)
                            { 
                            ?>
                                            
                                            Email Address: <? echo $result[csf('email')];?> 
                                            Website No: <? echo $result[csf('website')];
                            }
                              
							               ?>   
                               </td> 
                            </tr>
                            <tr>
                            <td align="center" style="font-size:20px">  
                            <strong>Yarn Dyeing Work Order </strong>
                             </td> 
                            </tr>
                      </table>
                </td> 
                <td width="250" id="barcode_img_id"> 
                
               </td>      
            </tr>
       </table>
		<?
		//echo "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention  from wo_yarn_dyeing_mst a where a.id=$update_id";die;
        $nameArray=sql_select( "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention,a.delivery_date,a.delivery_date_end,a.dy_delivery_date_start,a.dy_delivery_date_end,a.currency from wo_yarn_dyeing_mst a where a.id=$update_id"); 
        foreach ($nameArray as $result)
        {
			$work_order=$result[csf('ydw_no')];
			$supplier_id=$result[csf('supplier_id')];
			$booking_date=$result[csf('booking_date')];
			$currency_id=$result[csf('currency')];
			$attention=$result[csf('attention')];
			$delivery_date=$result[csf('delivery_date')];
			$delivery_date_end=$result[csf('delivery_date_end')];
			$dy_delivery_start=$result[csf('dy_delivery_date_start')];
			$dy_delivery_end=$result[csf('dy_delivery_date_end')];
        }
		$varcode_work_order_no=$work_order;
		
        ?>
       <table width="950" style="" align="center">
       		<tr>
            	<td width="350"  style="font-size:12px">
                        <table width="350" style="" align="left">
                            <tr  >
                                <td   width="120"><b>To</b>   </td>
                                <td width="230">:&nbsp;&nbsp;<? echo $supplier_arr[$supplier_id];?></td>
                            </tr>
                            
                             <tr>
                                <td  ><b>Wo No.</b>   </td>
                                <td  >:&nbsp;&nbsp;<? echo $work_order;?>    </td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Attention</b></td>
                                <td >:&nbsp;&nbsp;<? echo $attention; ?></td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Booking Date</b></td>
                                <td >:&nbsp;&nbsp;<? if($booking_date!="0000-00-00" || $booking_date!="") echo change_date_format($booking_date); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>Currency</b></td>
                                <td >:&nbsp;&nbsp;<? echo $currency[$currency_id]; ?></td>
                            </tr>  
                        </table>
                </td>
                <td width="350"  style="font-size:12px">
                		<table width="350" style="" align="left">
                            <tr>
                                <td  width="120"><b>G/Y Issue Start</b>   </td>
                                <td width="230" >:&nbsp;&nbsp;<? if($delivery_date!="0000-00-00" || $delivery_date!="") echo change_date_format($delivery_date); else echo "";?>    </td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>G/Y Issue End</b></td>
                                <td >:&nbsp;&nbsp;<? if($delivery_date_end!="0000-00-00" || $delivery_date_end!="") echo change_date_format($delivery_date_end);  else echo ""; ?></td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery Start </b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_start!="0000-00-00" || $dy_delivery_start!="") echo change_date_format($dy_delivery_start); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery End</b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_end!="0000-00-00" || $dy_delivery_end!="") echo change_date_format($dy_delivery_end); else echo "";?></td>
                            </tr>  
                        </table>
                </td>
                <td width="250"  style="font-size:12px">
                        <?  
						 	$image_location=return_field_value("image_location","common_photo_library","master_tble_id='$update_id' and form_name='$form_name'","image_location");
						?>
                        <img src="<? echo '../../'.$image_location; ?>" width="120" height="100" border="2" />
                </td>
            </tr>
       </table>
       </br>
       
       <?
	  			$multi_job_arr=array();
				$style_no=sql_select("select a.style_ref_no,a.job_no,a.buyer_name,b.po_number from wo_po_details_master a,wo_po_break_down b where a.job_no=b.job_no_mst and  b.status_active=1 and b.is_deleted=0");
				 
				foreach($style_no as $row_s)
				{
					$multi_job_arr[$row_s[csf('job_no')]]['style_ref_no']=$row_s[csf('style_ref_no')];
					$multi_job_arr[$row_s[csf('job_no')]]['buyer']=$row_s[csf('buyer_name')];
					$multi_job_arr[$row_s[csf('job_no')]]['po_no'].=$row_s[csf('po_number')].",";
				}		
	   $sql="select a.id, a.ydw_no,b.job_no,b.yarn_color,b.id as dtls_id
			from 
					wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b 
			where 
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and a.id=b.mst_id and a.id=$update_id";
	   $sql_result=sql_select($sql);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";$tot_job_no="";$total_buyer="";$total_order_no="";$total_dtls_id=0;$style_all="";
		foreach($sql_result as $row)
		{
			if($total_dtls_id==0) $total_dtls_id=$row[csf("dtls_id")]; else $total_dtls_id=$total_dtls_id.",".$row[csf("dtls_id")];
			
			if($tot_job_no=="") $tot_job_no=$row[csf("job_no")]; else $tot_job_no=$tot_job_no.",".$row[csf("job_no")];
			if($style_all=="") $style_all=$multi_job_arr[$row[csf('job_no')]]['style_ref_no']; else $style_all=$style_all.",".$multi_job_arr[$row[csf('job_no')]]['style_ref_no'];
			$buyer_2=$multi_job_arr[$row[csf('job_no')]]['buyer'];
			if($total_buyer=="") $total_buyer=$buyer_2; else $total_buyer=$total_buyer.",".$buyer_2;
			
			//$order_no=return_field_value("b.po_number as po_number","wo_po_details_master a, wo_po_break_down b","a.job_no=b.job_no_mst and a.job_no='".$row[csf("job_no")]."'","po_number");
			$order_id=$multi_job_arr[$row[csf('job_no')]]['po_no'];
			
			if($total_order_no=="") $total_order_no=$order_id; else $total_order_no=$total_order_no.",".$order_id;
			
		
		}
		$total_order_no=substr($total_order_no,0,-1);
		//var_dump($total_dtls_id);
		//die;
	   
	   ?>
       
       <table width="950" style="" align="center">
       		<tr  style="font-size:12px">
            	<td width="120"><b>Style </b></td>
                <td width="830" valign="top">:&nbsp;
				<?
				$style_all_arr=explode(",",$style_all);
				//var_dump($all_job);
				$style_chack_arr=array();
				$k=1;
				foreach($style_all_arr as $row)
				{
					if(!in_array($row,$style_chack_arr))
					{
						$style_chack_arr[]=$row;
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				 ?>
                 </td>
            </tr>
       		<tr  style="font-size:12px">
            	<td><b>Job No </b></td>
                <td valign="top">:&nbsp;
				<?
				$all_job=explode(",",$tot_job_no);
				//var_dump($all_job);
				$job_chack_arr=array();
				$k=1;
				foreach($all_job as $row)
				{
					if(!in_array($row,$job_chack_arr))
					{
						$job_chack_arr[]=$row;
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				 ?>
                 </td>
            </tr>
            <tr style="font-size:12px">
            	<td valign="top"><b>Buyer </b> </td>
                <td valign="top">:&nbsp;
				<?
				$i=0;
				 $buyer_id_arr=explode(",",$total_buyer);
				 $buy_check=array();
				 foreach( $buyer_id_arr as $row)
				 {
					 if(!in_array($row,$buy_check))
					{
						$buy_check[]=$row;
						 $buy_name=$buyer_name_arr[$row];
						 if($i!=0) if($buy_name!="") echo ",";
						 echo $buy_name;
					}
					 $i++;
				 }
				 //echo $total_buyer;
				?>
                </td>
            </tr >
            <tr style="font-size:12px">
            	<td valign="top"><b>Order No</b></td>
                <td valign="top">: &nbsp;
				<?
				$all_order=explode(",",$total_order_no);
				$order_chack_arr=array();
				$k=1;
				foreach($all_order as $row)
				{
					if(!in_array($row,$order_chack_arr))
					{
						$order_chack_arr[]=$row;
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				?>
                </td>
            </tr>
       </table>
            	
       
          
        <table width="950" style="" align="center" border="1"  cellpadding="0" cellspacing="0" rules="all" class="rpt_table">
        	<thead>
            <tr>
             	<th width="40" align="center">Sl</th>
                <th width="70" align="center">Color</th>
                <th width="85" align="center">Color Range</th>
                <th  align="center" width="70">Ref NO.</th>
                <th width="40" align="center">Yarn Count</th>
                <th width="190" align="center">Yarn Description</th>
                <th width="70" align="center">Brand</th>
                <th width="65" align="center">Lot</th>
                <th width="70" align="center">WO Qty</th>
                <th  align="center" width="65" >Min Req. Cone</th>
                <th  align="center" >Remarks</th>
            </tr>
            </thead>
            <?
			if($db_type==0) $select_f_grp="group by count, yarn_color, color_range order by id"; 
			else if($db_type==2) $select_f_grp="group by yarn_color, color_range,id,product_id,job_no,job_no_id,yarn_description,count,dyeing_charge,min_require_cone,referance_no,remarks order by id ";
						
			$sql_color="select id,product_id,job_no,job_no_id,yarn_color,yarn_description,count,color_range,sum(yarn_wo_qty) as yarn_wo_qty,dyeing_charge,sum(amount) as amount,min_require_cone,referance_no,remarks
			from 
					wo_yarn_dyeing_dtls
			where 
					status_active=1 and id in($total_dtls_id) $select_f_grp";
			//echo $sql_color;die;
			$sql_result=sql_select($sql_color);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";
			foreach($sql_result as $row)
			{
				$product_id=$row[csf("product_id")];
				if($product_id)
				{
					$sql_brand=sql_select("select lot,brand from product_details_master where id in($product_id)");
					foreach($sql_brand as $row_barand)
					{
						$lot_amt=$row_barand[csf("lot")];
						$brand=$row_barand[csf("brand")];
					}
					
				}
				
				
			//$yarn_count=explode(" ",$row[csf("yarn_description")]);

			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";	
			?>
            <tr bgcolor="<? echo $bgcolor; ?>">
            	<td align="center"><? echo $i; ?></td>
                <td><? echo $color_arr[$row[csf("yarn_color")]]; ?></td>
                <td><? echo $color_range[$row[csf("color_range")]]; ?></td>
                <td align="center"><? echo $row[csf("referance_no")]; ?></td>
                <!--<td align="center">
				<?
				 /*$style_no=return_field_value( "style_ref_no", " wo_po_details_master","job_no='".$row[csf("job_no")]."'"); 
				 echo $style_no;*/
				?>
                </td>-->
                <td align="center"><? echo $count_arr[$row[csf("count")]]; ?></td>
                <td>
				<?
				
				echo $row[csf("yarn_description")];
				 //echo $row[csf("yarn_description")]; 
				?>
                </td>
                <td><? echo $brand_arr[$brand]; ?></td>
                <td align="center"><? echo $lot_amt; ?></td>
                <td align="right"><? echo $row[csf("yarn_wo_qty")]; $total_qty+=$row[csf("yarn_wo_qty")]; ?>&nbsp;</td>
                <td align="center"><? echo $row[csf("min_require_cone")]; ?></td>
                <td align="center"><? echo $row[csf("remarks")]; ?></td>
            </tr>
            <?
			$i++;
			}
			?>
             <tr>
                <td colspan="8" align="right"><strong>Total:</strong>&nbsp;&nbsp;</td>
                <td align="right" ><b><? echo $total_qty; ?></b></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        </table>
        
        
          <!--==============================================AS PER GMTS COLOR START=========================================  -->
        <table width="950" style="" align="center"><tr><td><strong>Note:</strong></td></tr></table>
        
        <table  width="950" class="rpt_table"    border="0" cellpadding="0" cellspacing="0" align="center">
        <thead>
            <tr style="border:1px solid black;">
                <th width="3%" style="border:1px solid black;">Sl</th><th width="97%" style="border:1px solid black;">Special Instruction</th>
            </tr>
        </thead>
        <tbody>
        <?
		//echo "select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'";
        $data_array=sql_select("select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'");// quotation_id='$data'
        if ( count($data_array)>0)
        {
            $i=0;
            foreach( $data_array as $row )
            {
                $i++;
                ?>
                    <tr id="settr_1" align="" style="border:1px solid black;">
                        <td style="border:1px solid black;">
                        <? echo $i;?>
                        </td>
                        <td style="border:1px solid black;">
                        <? echo $row[csf('terms')]; ?>
                        </td>
                    </tr>
                <?
            }
        }
        else
        {
			$i=0;
        $data_array=sql_select("select id, terms from  lib_yarn_dyeing_terms_con");// quotation_id='$data'
        foreach( $data_array as $row )
            {
				$i++;
				?>
				<tr id="settr_1" align="" style="border:1px solid black;">
					<td style="border:1px solid black;">
					<? echo $i;?>
					</td>
					<td style="border:1px solid black;">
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
    <div>
		<?
        	echo signature_table(43, $cbo_company_name, "950px");
        ?>
    </div>
    
    <script type="text/javascript" src="../../js/jquery.js"></script>
    <script type="text/javascript" src="../../js/jquerybarcode.js"></script>
    <script>
    fnc_generate_Barcode('<? echo $varcode_work_order_no; ?>','barcode_img_id');
    </script>
<?
}


if($action=="show_trim_booking_report")
{
	//echo "uuuu";die;
	//echo load_html_head_contents("Yarn Dyeing WO", "../../", 1, 1,$unicode,'','');
	extract($_REQUEST);
	$form_name=str_replace("'","",$form_name);
	$cbo_company_name=str_replace("'","",$cbo_company_name);
	$update_id=str_replace("'","",$update_id);
	$txt_booking_no=str_replace("'","",$txt_booking_no);
	$buyer_name_arr=return_library_array( "select id,buyer_name from lib_buyer",'id','buyer_name');
	$brand_arr=return_library_array( "select id,brand_name from  lib_brand",'id','brand_name');
	$job_quantity_arr=return_library_array( "select job_no,job_quantity from wo_po_details_master",'job_no','job_quantity');
	//$po_qnty_tot=return_field_value( "sum(plan_cut)", "wo_po_break_down","id in(".str_replace("'","",$txt_order_no_id).")");
	//echo $show_comment;
	?>
	<div style="width:950px" align="center">      
        <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
           <tr>
               <td width="700">                                     
                    <table width="100%" cellpadding="0" cellspacing="0" >
                        <tr>
                            <td align="center" style="font-size:20px;">
                              <?php      
                                    echo $company_library[$cbo_company_name];
                              ?>
                            </td>
                        </tr>
                        <tr>
                            <td align="center" style="font-size:14px">  
                            <?
                            $nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$cbo_company_name"); 
                            foreach ($nameArray as $result)
                            { 
                            ?>
                                            
                                            Email Address: <? echo $result[csf('email')];?> 
                                            Website No: <? echo $result[csf('website')];
                            }
                              
							               ?>   
                               </td> 
                            </tr>
                            <tr>
                            <td align="center" style="font-size:20px">  
                            <strong>Yarn Dyeing Work Order </strong>
                             </td> 
                            </tr>
                      </table>
                </td>   
               <td width="250" id="barcode_img_id">
               
               </td>      
            </tr>
       </table>
		<?
		//echo "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention  from wo_yarn_dyeing_mst a where a.id=$update_id";die;
        $nameArray=sql_select( "select a.id, a.ydw_no,a.booking_date,a.supplier_id,a.attention,a.delivery_date,a.delivery_date_end,a.dy_delivery_date_start,a.dy_delivery_date_end,a.currency,a.ecchange_rate from wo_yarn_dyeing_mst a where a.id=$update_id"); 
        foreach ($nameArray as $result)
        {
			$work_order=$result[csf('ydw_no')];
			$supplier_id=$result[csf('supplier_id')];
			$booking_date=$result[csf('booking_date')];
			$attention=$result[csf('attention')];
			$delivery_date=$result[csf('delivery_date')];
			$delivery_date_end=$result[csf('delivery_date_end')];
			$dy_delivery_start=$result[csf('dy_delivery_date_start')];
			$dy_delivery_end=$result[csf('dy_delivery_date_end')];
			$currency_id=$result[csf('currency')];
			$exchange_rate=$result[csf('ecchange_rate')];
        }
		
		$varcode_work_order_no=$work_order;
		
        ?>
       <table width="950" style="" align="center">
       		<tr>
            	<td width="350"  style="font-size:12px">
                        <table width="350" style="" align="left">
                            <tr  >
                                <td   width="120"><b>To</b>   </td>
                                <td width="230">:&nbsp;&nbsp;<? echo $supplier_arr[$supplier_id];?></td>
                            </tr>
                            
                             <tr>
                                <td  ><b>Wo No.</b>   </td>
                                <td  >:&nbsp;&nbsp;<? echo $work_order;?>    </td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Attention</b></td>
                                <td >:&nbsp;&nbsp;<? echo $attention; ?></td>
                            </tr> 
                            
                            <tr>
                                <td style="font-size:12px"><b>Booking Date</b></td>
                                <td >:&nbsp;&nbsp;<? if($booking_date!="0000-00-00" || $booking_date!="") echo change_date_format($booking_date); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>Currency</b></td>
                                <td >:&nbsp;&nbsp;<? echo $currency[$currency_id]; ?></td>
                            </tr>  
                        </table>
                </td>
                <td width="350"  style="font-size:12px">
                		<table width="350" style="" align="left">
                            <tr>
                                <td  width="120"><b>G/Y Issue Start</b>   </td>
                                <td width="230" >:&nbsp;&nbsp;<? if($delivery_date!="0000-00-00" || $delivery_date!="") echo change_date_format($delivery_date); else echo "";?>    </td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>G/Y Issue End</b></td>
                                <td >:&nbsp;&nbsp;<? if($delivery_date_end!="0000-00-00" || $delivery_date_end!="") echo change_date_format($delivery_date_end);  else echo ""; ?></td>
                            </tr>
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery Start </b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_start!="0000-00-00" || $dy_delivery_start!="") echo change_date_format($dy_delivery_start); else echo ""; ?></td>
                            </tr> 
                            <tr>
                                <td style="font-size:12px"><b>D/Y Delivery End</b></td>
                                <td >:&nbsp;&nbsp;<? if($dy_delivery_end!="0000-00-00" || $dy_delivery_end!="") echo change_date_format($dy_delivery_end); else echo "";?></td>
                            </tr>  
                        </table>
                </td>
                <td width="250"  style="font-size:12px">
                        <?  
						 	$image_location=return_field_value("image_location","common_photo_library","master_tble_id='$update_id' and form_name='$form_name'","image_location");
						?>
                        <img src="<? echo '../../'.$image_location; ?>" width="120" height="100" border="2" />
                </td>
            </tr>
       </table>
       </br>
       
       <?
	  			$multi_job_arr=array();
				$style_no=sql_select("select a.style_ref_no,a.job_no,b.pub_shipment_date,a.buyer_name,b.po_number,b.po_quantity from wo_po_details_master a,wo_po_break_down b where a.job_no=b.job_no_mst and  b.status_active=1 and b.is_deleted=0");
				 
				foreach($style_no as $row_s)
				{
					$multi_job_arr[$row_s[csf('job_no')]]['style_ref_no']=$row_s[csf('style_ref_no')];
					$multi_job_arr[$row_s[csf('job_no')]]['buyer']=$row_s[csf('buyer_name')];
					$multi_job_arr[$row_s[csf('job_no')]]['po_no'].=$row_s[csf('po_number')].",";
					$multi_job_arr[$row_s[csf('job_no')]]['ship'].=$row_s[csf('pub_shipment_date')].",";
					$multi_job_arr[$row_s[csf('job_no')]]['po_quantity']+=$row_s[csf('po_quantity')];
					
				}		
	   $sql="select a.id, a.ydw_no,b.job_no,b.yarn_color,b.id as dtls_id
			from 
					wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b 
			where 
					a.status_active=1 and a.is_deleted=0 and b.status_active=1 and a.id=b.mst_id and a.id=$update_id";
					//echo $sql;
	   $sql_result=sql_select($sql);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";$tot_job_no="";$total_buyer="";$total_order_no="";$total_dtls_id=0;$style_all="";
	   $total_order_qty=0;
		foreach($sql_result as $row)
		{
			if($total_dtls_id==0) $total_dtls_id=$row[csf("dtls_id")]; else $total_dtls_id=$total_dtls_id.",".$row[csf("dtls_id")];
			
			if($tot_job_no=="") $tot_job_no=$row[csf("job_no")]; else $tot_job_no=$tot_job_no.",".$row[csf("job_no")];
			if($style_all=="") $style_all=$multi_job_arr[$row[csf('job_no')]]['style_ref_no']; else $style_all=$style_all.",".$multi_job_arr[$row[csf('job_no')]]['style_ref_no'];
			$bayer=$multi_job_arr[$row[csf('job_no')]]['buyer'];
			if($total_buyer=="") $total_buyer=$bayer; else $total_buyer=$total_buyer.",".$bayer;
			$order_no=$multi_job_arr[$row[csf('job_no')]]['po_no'];
			if($total_order_no=="") $total_order_no=$order_no; else $total_order_no=$total_order_no.",".$order_no;
			
			
		}
		$total_order_no=substr($total_order_no,0,-1);
		//var_dump($total_dtls_id);
		//die;
	   
	   ?>
       
       <table width="950" style="" align="center">
       		<tr  style="font-size:12px">
            	<td width="120"><b>Style</b></td>
                <td width="830" valign="top">:&nbsp;
				<?
				$style_all_arr=explode(",",$style_all);
				$style_chack_arr=array();
				$k=1;
				foreach($style_all_arr as $row)
				{
					if(!in_array($row,$style_chack_arr))
					{
						$style_chack_arr[]=$row;
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				 ?>
                 </td>
            </tr>
       		<tr  style="font-size:12px">
            	<td ><b>Job No </b></td>
                <td valign="top">:&nbsp;
				<?
				$all_job=explode(",",$tot_job_no);
				$job_chack_arr=array();
				$k=1;
				foreach($all_job as $row)
				{
					if(!in_array($row,$job_chack_arr))
					{
						$job_chack_arr[]=$row;
						$total_order_qty+=$multi_job_arr[$row]['po_quantity'];
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				 ?>
                 </td>
            </tr>
            <tr style="font-size:12px">
            	<td valign="top"><b>Buyer </b> </td>
                <td valign="top">:&nbsp;
				<?
				$i=0;
				 $buyer_id_arr=explode(",",$total_buyer);
				 $buy_check=array();
				 foreach( $buyer_id_arr as $row)
				 {
					 if(!in_array($row,$buy_check))
					{
						$buy_check[]=$row;
						 $buy_name=$buyer_name_arr[$row];
						 if($i!=0) if($buy_name!="") echo ",";
						 echo $buy_name;
					}
					 $i++;
				 }
				?>
                </td>
            </tr >
            <tr style="font-size:12px">
            	<td valign="top"><b>Order No</b></td>
                <td valign="top">: &nbsp;
				<?
				$all_order=explode(",",$total_order_no);
				$order_chack_arr=array();
				$k=1;
				foreach($all_order as $row)
				{
					if(!in_array($row,$order_chack_arr))
					{
						$order_chack_arr[]=$row;
						if($k!=1) echo ",";
						echo $row;
					}
					$k++;
				}
				?>
                </td>
            </tr>
             <tr style="font-size:12px">
            	<td valign="top"><b>Order Qty.</b></td>
                <td valign="top">: &nbsp;
				<?
				echo $total_order_qty;
				
				?>
                </td>
            </tr>
       </table>
            	
       
          
        <table width="950"  align="center" border="1"  cellpadding="0" cellspacing="0" rules="all" class="rpt_table">
        	<thead>
            <tr>
             	<th width="30" align="center">Sl</th>
                <th width="70" align="center">Color</th>
                <th width="80" align="center">Color Range</th>
                <th  align="center" width="50">Ref No.</th>
                <th width="60" align="center">File No</th>
                <th width="60" align="center">Internal Ref. No</th>
                <th width="30" align="center">Yarn Count</th>
                <th width="160" align="center">Yarn Description</th>
                <th width="50" align="center">Brand</th>
                <th width="50" align="center">Lot</th>
                <th width="60" align="center">WO Qty</th>
                <th width="50" align="center">Dyeing Rate</th>
                <th width="70" align="center">Amount</th>
                <th  align="center" width="50" >Min Req. Cone</th>
                <th  align="center" >Remarks</th>
            </tr>
            </thead>
            <?
			if($db_type==0) $select_f_grp="group by count, yarn_color, color_range order by id"; 
			else if($db_type==2) $select_f_grp="group by yarn_color, color_range,
			id,product_id,job_no,job_no_id,yarn_description,count,dyeing_charge,min_require_cone,referance_no, remarks order by id ";
					
			 /*$sql_color="select id,product_id,job_no,job_no_id,yarn_color,yarn_description,count,color_range,sum(yarn_wo_qty) as yarn_wo_qty,dyeing_charge,sum(amount) as amount,min_require_cone,referance_no, remarks
			from 
					wo_yarn_dyeing_dtls
			where 
					status_active=1 and id in($total_dtls_id) $select_f_grp ";*/
					
			$sql_color="select id,product_id,job_no,job_no_id,yarn_color,yarn_description,count,color_range,yarn_wo_qty as yarn_wo_qty,dyeing_charge,amount as amount,min_require_cone,referance_no, remarks, file_no, internal_ref_no
			from 
					wo_yarn_dyeing_dtls
			where 
					status_active=1 and id in($total_dtls_id)";		
			//echo $sql_color;die;
			$sql_result=sql_select($sql_color);$total_qty=0;$total_amount=0;$i=1;$buyer=0;$order_no="";
			foreach($sql_result as $row)
			{
				$product_id=$row[csf("product_id")];
				//var_dump($product_id);
				if($product_id)
				{
					$sql_brand=sql_select("select lot,brand from product_details_master where id in($product_id)");
					foreach($sql_brand as $row_barand)
					{
						$lot_amt=$row_barand[csf("lot")];
						$brand=$row_barand[csf("brand")];
					}
					
				}
				
			//$yarn_count_des=explode(" ",$row[csf("yarn_description")]);	

			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";	
			
			
			?>
            <tr bgcolor="<? echo $bgcolor; ?>">
            	<td align="center"><p><? echo $i; ?></p></td>
                <td><p><? echo $color_arr[$row[csf("yarn_color")]]; ?></p></td>
                <td><p><? echo $color_range[$row[csf("color_range")]]; ?></p></td>
                <td align="center"><p><? echo $row[csf("referance_no")]; ?></p></td>
                <td><p><? echo $row[csf("file_no")]; ?></p></td>
                <td><p><? echo $row[csf("internal_ref_no")]; ?></p></td>
                <td align="center"><p><? echo $count_arr[$row[csf("count")]]; //$count_arr[$row[csf("count")]]; ?></p></td>
                <td><p> <?  echo $row[csf("yarn_description")]; ?></p></td>
                <td><p><? echo $brand_arr[$brand]; ?></p></td>
                <td align="center"><p><? echo $lot_amt; ?></p></td>
                <td align="right"><? echo $row[csf("yarn_wo_qty")]; $total_qty+=$row[csf("yarn_wo_qty")]; ?>&nbsp;</td>
                <td align="right"><? echo $row[csf("dyeing_charge")]; ?>&nbsp;</td>
                <td align="right"><? echo number_format($row[csf("amount")],2);  $total_amount+=$row[csf("amount")];?></td>
                <td align="center"><p><? echo $row[csf("min_require_cone")]; ?></p></td>
                <td align="center"><p><? echo $row[csf("remarks")]; ?></p></td>
            </tr>
            <?
			$i++;
			$yarn_count_des="";
			$style_no="";
			}
			?>
             <tr>
                <td colspan="10" align="right"><strong>Total:</strong>&nbsp;&nbsp;</td>
                <td align="right" ><b><? echo $total_qty; ?></b></td>
                <td align="right">&nbsp;</td>
                <td align="right"><b><? echo number_format($total_amount,2); ?></b></td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
             <?
       $mcurrency="";
	   $dcurrency="";
	   if($currency_id==1)
	   {
		$mcurrency='Taka';
		$dcurrency='Paisa'; 
	   }
	   if($currency_id==2)
	   {
		$mcurrency='USD';
		$dcurrency='CENTS'; 
	   }
	   if($currency_id==3)
	   {
		$mcurrency='EURO';
		$dcurrency='CENTS'; 
	   }
	   ?>
            <tr> 
            <td colspan="13" align="center">Total Dyeing Amount (in word): &nbsp;<?  echo number_to_words(def_number_format($total_amount,2,""),$mcurrency, $dcurrency);?> </td> 
            </tr>
        </table>
        
          <!--==============================================AS PER GMTS COLOR START=========================================  -->
        <table width="950" style="" align="center"><tr><td><strong>Note:</strong></td></tr></table>
        
        <table  width="950" class="rpt_table"    border="0" cellpadding="0" cellspacing="0" align="center">
        <thead>
            <tr style="border:1px solid black;">
                <th width="3%" style="border:1px solid black;">Sl</th><th width="97%" style="border:1px solid black;">Special Instruction</th>
            </tr>
        </thead>
        <tbody>
        <?
		//echo "select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'";
        $data_array=sql_select("select id, terms from  wo_booking_terms_condition where booking_no ='$txt_booking_no'");// quotation_id='$data'
        if ( count($data_array)>0)
        {
            $i=0;
            foreach( $data_array as $row )
            {
                $i++;
                ?>
                    <tr id="settr_1" align="" style="border:1px solid black;">
                        <td style="border:1px solid black;">
                        <? echo $i;?>
                        </td>
                        <td style="border:1px solid black;">
                        <? echo $row[csf('terms')]; ?>
                        </td>
                    </tr>
                <?
            }
        }
        else
        {
		$i=0;
        $data_array=sql_select("select id, terms from  lib_yarn_dyeing_terms_con");// quotation_id='$data'
        foreach( $data_array as $row )
            {
				$i++;
				?>
				<tr id="settr_1" align="" style="border:1px solid black;">
					<td style="border:1px solid black;">
					<? echo $i;?>
					</td>
					<td style="border:1px solid black;">
					<? echo $row[csf('terms')]; ?>
					</td>
				</tr>
				<? 
            }
        } 
        ?>
    </tbody>
    </table>
    <br> <br>
    <?
    if($show_comment==1)
	{
	?>
  <table cellspacing="0" cellpadding="0" border="1" rules="all" width="950" class="rpt_table" >
                <tr> <td colspan="9" align="center"><b> Comments</b> </td></tr>
                <tr>
                    <th width="40">SL</th>
                    <th width="200">Job No</th>
                    <th width="200">PO No</th>
                    <th width="80">Ship Date</th>
                    <th width="80">Pre-Cost Value</th>
                    <th width="80">WO Value</th>
                   
                     <th width="80">Balance</th>
                    <th width="">Comments </th>
                </tr>
       <tbody>
       <?
	   		
						$job_cond_arr=array_unique(explode(",",$tot_job_no));
						/*$all_job=0;
						foreach ($job_cond as $job)
						{
							
							if($all_job=='') $all_job=$job; else $all_job.=",".$job;
						}
						$all_job=chop($all_job, " , ");*/
					// Conversion 
					$gmtsitem_ratio_array=array();
					$gmtsitem_ratio_sql=sql_select("select job_no,gmts_item_id,set_item_ratio from wo_po_details_mas_set_details where job_no in('".implode($job_cond_arr,"','")."')");// where job_no ='FAL-14-01157'
					foreach($gmtsitem_ratio_sql as $gmtsitem_ratio_sql_row)
					{
						$gmtsitem_ratio_array[$gmtsitem_ratio_sql_row[csf('job_no')]][$gmtsitem_ratio_sql_row[csf('gmts_item_id')]]=$gmtsitem_ratio_sql_row[csf('set_item_ratio')];	
					}
					$costing_per_arr=return_library_array( "select job_no,costing_per from wo_pre_cost_mst where job_no in('".implode($job_cond_arr,"','")."')", "job_no", "costing_per");
					$conv_data=array();
					 $sql_conv="select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.req_qnty,f.charge_unit,f.amount,f.color_break_down   
					 from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f 
					 where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and d.id=f.fabric_description  and e.cons !=0 and f.cons_process=30  and  a.job_no in('".implode($job_cond_arr,"','")."') and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1
					UNION ALL
					select a.job_no,b.id,c.item_number_id,c.country_id,c.color_number_id,c.size_number_id,c.order_quantity ,c.plan_cut_qnty ,d.id as pre_cost_dtls_id,d.fab_nature_id,e.cons,f.req_qnty,f.charge_unit,f.amount,f.color_break_down   from wo_po_details_master a, wo_po_break_down b,wo_po_color_size_breakdown c,wo_pre_cost_fabric_cost_dtls d,wo_pre_cos_fab_co_avg_con_dtls e,wo_pre_cost_fab_conv_cost_dtls f where a.job_no=b.job_no_mst and a.job_no=c.job_no_mst and a.job_no=d.job_no and a.job_no=e.job_no and a.job_no=f.job_no and b.id=c.po_break_down_id and d.id=e.pre_cost_fabric_cost_dtls_id and c.po_break_down_id=e.po_break_down_id and c.item_number_id= d.item_number_id and c.color_number_id=e.color_number_id and c.size_number_id=e.gmts_sizes and f.fabric_description=0  and e.cons !=0 and f.cons_process=30   and  a.job_no in('".implode($job_cond_arr,"','")."') and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 ";
					$data_arr_conv=sql_select($sql_conv);
					foreach($data_arr_conv as $conv_row)
					{
						$costing_per_qty=0;
						$costing_per=$costing_per_arr[$conv_row[csf('job_no')]];
						if($costing_per==1)
						{
						$costing_per_qty=12	;
						}
						if($costing_per==2)
						{
						$costing_per_qty=1;	
						}
						if($costing_per==3)
						{
						$costing_per_qty=24	;
						}
						if($costing_per==4)
						{
						$costing_per_qty=36	;
						}
						if($costing_per==5)
						{
						$costing_per_qty=48	;
						}
						
						$set_item_ratio=$gmtsitem_ratio_array[$conv_row[csf('job_no')]][$conv_row[csf('item_number_id')]];
						$convcolorrate=array();
						if($conv_row[csf('color_break_down')] !="")
						{
							$arr_1=explode("__",$conv_row[csf('color_break_down')]);
							for($ci=0;$ci<count($arr_1);$ci++)
							{
							$arr_2=explode("_",$arr_1[$ci]);
							$convcolorrate[$arr_2[0]]=$arr_2[1];
								
							}
						}
						//print_r($convcolorrate);
						//echo "<br/>";
						$convrate=0;
						$convqnty =def_number_format(($conv_row[csf("plan_cut_qnty")]/($costing_per_qty*$set_item_ratio))*$conv_row[csf("req_qnty")],5,"");
						
						$convrate=$conv_row[csf('charge_unit')];
						$convamount=def_number_format($convqnty*$convrate,5,"");
						$conv_data[$conv_row[csf('job_no')]]['conv_amount']+=$convamount;
					
					}
					
					$po_qty_arr=array();$yarn_data_arr=array();
					$sql_po_qty=sql_select("select b.id as po_id,b.pub_shipment_date,sum(b.po_quantity) as order_quantity,(sum(b.po_quantity)/a.total_set_qnty) as order_quantity_set  from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst   and a.is_deleted=0  and a.status_active=1 group by b.id,a.total_set_qnty,b.pub_shipment_date");
					foreach( $sql_po_qty as $row)
					{
						$po_qty_arr[$row[csf("po_id")]]['order_quantity']=$row[csf("order_quantity_set")];
						$po_qty_arr[$row[csf("po_id")]]['pub_shipment_date']=$row[csf("pub_shipment_date")];
					}
					$pre_cost=sql_select("select job_no,sum(amount) AS yarn_dyeing_cost
					from wo_pre_cost_fab_conv_cost_dtls where cons_process=30 and status_active=1 and is_deleted=0 group by job_no");
					foreach($pre_cost as $row)
					{ 
						$yarn_data_arr[$row[csf('job_no')]]['yarn_dyeing']=$row[csf('yarn_dyeing_cost')];	
					}
					
					$prev_job_entry=return_library_array( "select b.job_no_id, sum(b.amount) as job_amt from wo_yarn_dyeing_mst a, wo_yarn_dyeing_dtls b where a.id=b.mst_id and a.entry_form=41 and b.status_active=1 and b.is_deleted=0 and b.id not in($total_dtls_id)  group by b.job_no_id", "job_no_id", "job_amt");
					
					$i=1; $tot_pre_yarn_dyeing=0;$tot_yarn_dyeing=0;$tot_balance_yarn_dyeing=0;
					if($db_type==2) $group_concat_all="  listagg(CAST(c.id as VARCHAR(4000)),',') within group (order by c.id) as po_id ,listagg(CAST(c.pub_shipment_date as VARCHAR(4000)),',') within group (order by c.pub_shipment_date) as pub_shipment_date  ";
					else { $group_concat_all="group_concat(c.id) as po_id,group_concat(c.pub_shipment_date) as pub_shipment_date";}
					//and a.ydw_no='".$work_order."' 
					 $yarn_data=("select b.job_no_id, b.job_no,sum(b.amount) as amount, a.currency
					from wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst a  where a.id=b.mst_id and b.id in($total_dtls_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0   group by b.job_no_id, b.job_no, a.currency ");
					
					//echo $yarn_data."<br>";
					
                    $nameArray=sql_select( $yarn_data );
                    foreach ($nameArray as $selectResult)
                    {
						$costing_per=return_field_value("costing_per", "wo_pre_cost_mst", "job_no='".$selectResult[csf('job_no')]."'");
						//echo $costing_per;
						//echo $selectResult[csf('job_no')];
						if($costing_per==1)
						{
							$costing_per_qty=12;
						}
						else if($costing_per==2)
						{
							$costing_per_qty=1;
						}
						else if($costing_per==3)
						{
							$costing_per_qty=24;
						}
						else if($costing_per==4)
						{
							$costing_per_qty=36;
						}
						else if($costing_per==5)
						{
							$costing_per_qty=48;
						}
						
						$all_po=array_unique(explode(",",$selectResult[csf("po_id")]));
						
						$ship_cond='';$po_no='';
						
						$po_qty=0;
						foreach ($all_po as $po_row)
						{
							$po_qty+=$po_qty_arr[$po_row]['order_quantity'];
							if($po_no=='') $po_no=$order_arr[$po_row]; else $po_no.=",".$order_arr[$po_row];
						}
						$job_qty=$job_quantity_arr[$selectResult[csf('job_no')]];
					//echo $yarn_data_arr[$selectResult[csf('job_no')]]['yarn_dyeing'].'='.$po_qty.'='.$costing_per_qty.'<br>';
						$pre_cost_yarn_deying= $conv_data[$selectResult[csf('job_no')]]['conv_amount'];
					
						//$pre_cost_yarn_deying=($yarn_data_arr[$selectResult[csf('job_no')]]['yarn_dyeing']/$costing_per_qty)*$po_qty;
						//$tot_yarn_dyeing=$selectResult[csf("amount")]/$exchange_rate;
						if($selectResult[csf("currency")]==2)
						{
							$tot_yarn_dyeing=$selectResult[csf("amount")]+$prev_job_entry[$selectResult[csf("job_no_id")]];
						}
						else
						{
							$current_date=date("Y-m-d");
							$currency_rate=set_conversion_rate(2, $current_date );
							$tot_yarn_dyeing=$selectResult[csf("amount")]+$prev_job_entry[$selectResult[csf("job_no_id")]];
							$tot_yarn_dyeing=$tot_yarn_dyeing/$currency_rate;
						}
						//echo $convamount;
						$po_no=$multi_job_arr[$selectResult[csf('job_no')]]['po_no'];
						$multi_job_arr[$selectResult[csf('job_no')]]['ship'];
						$shipment_date=array_unique(explode(",",$multi_job_arr[$selectResult[csf('job_no')]]['ship']));
						foreach ($shipment_date as $date_row)
						{
							if($ship_cond=='') $ship_cond=change_date_format($date_row); else $ship_cond.=",".change_date_format($date_row);
						}
	   ?>
                    <tr>
                        <td width="40"><? echo $i;?></td>
                        <td width="200"><? echo $selectResult[csf('job_no')];?> </td>
                        <td width="200"><? echo $po_no;?></td>
                        <td width="80" align="right"><? echo $ship_cond;?> </td>
                        <td width="80" align="right"><? echo number_format($pre_cost_yarn_deying,2); ?></td>
                        <td width="80" align="right"><? echo number_format($tot_yarn_dyeing,2); ?> </td>
                        <td width="80" align="right"><? $tot_balance=$pre_cost_yarn_deying-$tot_yarn_dyeing; echo number_format($tot_balance,2); ?></td>
                        <td width="">
                        <? 
                        if( $pre_cost_yarn_deying>$tot_yarn_dyeing)
						{
							echo "Less Booking";
						}
						else if ($pre_cost_yarn_deying<$tot_yarn_dyeing) 
						{
							echo "Over Booking";
						} 
						else if ($pre_cost_yarn_deying==$tot_yarn_dyeing) 
						{
							echo "As Per";
						} 
						else
						{
							echo "";
						}
						?>
                        </td>
                    </tr>
	   <?
	   $tot_pre_yarn_dyeing+=$pre_cost_yarn_deying;
	   $total_yarn_dyeing+=$tot_yarn_dyeing;
		$tot_balance_yarn_dyeing+=$tot_balance;
	   $i++;
					}
       ?>
	</tbody>
        <tfoot>
            <tr>
                <td colspan="4" align="right">  <b>Total</b></td>
                <td align="right"> <b><? echo number_format($tot_pre_yarn_dyeing,2); ?></b></td>
                <td  align="right"><b> <? echo number_format($total_yarn_dyeing,2); ?> </b></td>
                 <td  align="right"><b> <? echo number_format($tot_balance_yarn_dyeing,2); ?></b> </td>
                 <td>&nbsp;  </td>
             </tr>
        </tfoot>
    </table>
    <?
	}
	?>
        
    </div>
    <div>
		<?
        	echo signature_table(43, $cbo_company_name, "950px");
        ?>
    </div>
    <script type="text/javascript" src="../../js/jquery.js"></script>
    <script type="text/javascript" src="../../js/jquerybarcode.js"></script>
    <script>
    fnc_generate_Barcode('<? echo $varcode_work_order_no; ?>','barcode_img_id');
    </script>
<?
}


?>
