<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


if ($action=="batch_popup")
{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	//print_r ($data);  
?>	
    <script>
		
		var selected_id = new Array;
		var selected_name = new Array;
		
    	function check_all_data() {
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 0;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				var onclickString = $('#tr_' + i).attr('onclick');
				var paramArr = onclickString.split("'");
				var functionParam = paramArr[1];
				js_set_value( functionParam );
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) { 
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( strCon ) 
		{
				var splitSTR = strCon.split("_");
				var str = splitSTR[0];
				var selectID = splitSTR[1];
				var selectDESC = splitSTR[2];
				//$('#txt_individual_id' + str).val(splitSTR[1]);
				//$('#txt_individual' + str).val('"'+splitSTR[2]+'"');
				
				toggle( document.getElementById( 'tr_' + str ), '#FFFFCC' );
				
				if( jQuery.inArray( selectID, selected_id ) == -1 ) {
					selected_id.push( selectID );
					selected_name.push( selectDESC );					
				}
				else {
					for( var i = 0; i < selected_id.length; i++ ) {
						if( selected_id[i] == selectID ) break;
					}
					selected_id.splice( i, 1 );
					selected_name.splice( i, 1 ); 
				}
				var id = ''; var name = ''; var job = '';
				for( var i = 0; i < selected_id.length; i++ ) {
					id += selected_id[i] + ',';
					name += selected_name[i] + ','; 
				}
				id 		= id.substr( 0, id.length - 1 );
				name 	= name.substr( 0, name.length - 1 ); 
				
				$('#txt_selected_id').val( id );
				$('#txt_selected').val( name ); 
		
	} 
	</script>

</head>

<body>
<div align="center">
	<fieldset style="width:870px;margin-left:4px;">
        <form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
            <table cellpadding="0" cellspacing="0" width="650" class="rpt_table">
                <thead>
                    <th>Batch Type</th>
                    <th>Search By</th>
                    <th>Search</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" value="">
                    </th> 
                </thead>
                <tr class="general">
                <td align="center">	
							<?
                                echo create_drop_down( "cbo_batch_type", 150, $order_source,"",1, "--Select--",$data[1],"",1 );
                            ?>
                            </td>
                    <td align="center">	
                        <?
                            $search_by_arr=array(1=>"Batch No",2=>"Booking No");
                            echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>                 
                    <td align="center">				
                        <input type="text" style="width:140px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $data[0]; ?>+'_'+<? echo $data[1]; ?>, 'create_batch_search_list_view', 'search_div', 'batch_dying_fnishing_cost_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
            </table>
            <div id="search_div" style="margin-top:10px"></div>   
        </form>
    </fieldset>
   
</div>    
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?

}




if($action=="create_batch_search_list_view")
{
	$data=explode('_',$data);
	
	$search_string="%".trim($data[0])."%";
	$search_by =$data[1];
	$company_id =$data[2];
	$batch_type=$data[3];
	if($batch_type==0)
		$search_field_cond_batch="and entry_form in (0,36)";
	else if($batch_type==1)
		$search_field_cond_batch="and entry_form=0";
	else if($batch_type==2)
		$search_field_cond_batch="and entry_form=36";
	if($search_by==1)
		$search_field='batch_no';
	else
		$search_field='booking_no';
	$color_arr=return_library_array( "select id,color_name  from  lib_color", "id", "color_name"  );	
	$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier",'id','supplier_name');
	$arr=array(5=>$batch_against,6=>$batch_for,8=>$color_arr);
	$sql = "select id, batch_no, extention_no, batch_weight, total_trims_weight, batch_date, batch_against, batch_for, booking_no, color_id from pro_batch_create_mst where company_id=$company_id and $search_field like '$search_string' and status_active=1 and is_deleted=0 and batch_against<>0 $search_field_cond_batch"; 
		 
	echo  create_list_view("tbl_list_search", "Batch No,Ext. No,Batch Weight,Total Trims Weight, Batch Date,Batch Against,Batch For, Booking No, Color", "100,70,80,80,80,80,85,105,80","860","250",0, $sql, "js_set_value", "id,batch_no", "", 1, "0,0,0,0,0,batch_against,batch_for,0,color_id", $arr, "batch_no,extention_no,batch_weight,total_trims_weight,batch_date,batch_against,batch_for,booking_no,color_id", "","setFilterGrid('tbl_list_search',-1)",'0,0,2,2,3,0,0,0,0',"",1);
    echo "<input type='hidden' id='txt_selected_id' />";
	echo "<input type='hidden' id='txt_selected' />";
exit();	
}



if($action=="generate_report")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	if ($cbo_company_name==0) $company_id =""; else $company_id =" and a.company_id='$cbo_company_name'";
	

	$companyArr = return_library_array("select id,company_name from lib_company where status_active=1 and is_deleted=0","id","company_name"); 
	$supplierArr = return_library_array("select id,supplier_name from lib_supplier where status_active=1 and is_deleted=0","id","supplier_name"); 
	$color_arr=return_library_array( "select id,color_name  from  lib_color", "id", "color_name"  );
	$batch_arr=return_library_array( "select id, batch_no from  pro_batch_create_mst", "id", "batch_no");
    $po_number_arr=return_library_array(" select  id ,po_number from   wo_po_break_down", "id", "po_number" );
	$job_no_arr=return_library_array(" select  id ,job_no_mst from   wo_po_break_down", "id", "job_no_mst" );
	$po_break_down_id_arr=return_library_array( "select booking_no,po_break_down_id from  wo_booking_mst ", "booking_no", "po_break_down_id" );
    $floor_arr=return_library_array(" select  a.batch_id ,b.floor_name from   pro_fab_subprocess a, lib_prod_floor b  where a.floor_id=b.id
	                                  and    b.status_active=1 and b.is_deleted=0", "batch_id", "floor_name" );
	$buyer_name_arr=return_library_array( "select a.booking_no,b.buyer_name from  wo_booking_mst a, lib_buyer b where a.buyer_id=b.id",
	                                       "booking_no", "buyer_name" );
    $buyer_library=return_library_array( "select id,buyer_name from   lib_buyer", "id","buyer_name" );
    $style_library=return_library_array( "select job_no,style_ref_no from   wo_po_details_master", "job_no","style_ref_no" );
	$po_data_subcon=sql_select("select a.mst_id,b.order_no,c.subcon_job, c.party_id,b.cust_style_ref from pro_batch_create_dtls a, subcon_ord_dtls b,
	subcon_ord_mst c where a.po_id=b.id and b.job_no_mst=c.subcon_job and a.status_active=1 and a.is_deleted=0  ");
	$sub_con_arr=array();
	foreach($po_data_subcon as $row)
	{
		if($sub_con_arr[$row[csf('mst_id')]][cust_style_ref]!="")
		{
		$sub_con_arr[$row[csf('mst_id')]][cust_style_ref].=",".$row[csf('cust_style_ref')];
		}
		else
		{
		$sub_con_arr[$row[csf('mst_id')]][cust_style_ref]=$row[csf('cust_style_ref')];	
		}
		
		if($sub_con_arr[$row[csf('mst_id')]][order_no]!="")
		{
		$sub_con_arr[$row[csf('mst_id')]][order_no].=",".$row[csf('order_no')];
		}
		else
		{
		$sub_con_arr[$row[csf('mst_id')]][order_no]=$row[csf('order_no')];	
		}
		
		if($sub_con_arr[$row[csf('mst_id')]][subcon_job]!="")
		{
		$sub_con_arr[$row[csf('mst_id')]][subcon_job].=",".$row[csf('subcon_job')];
		}
		else
		{
		$sub_con_arr[$row[csf('mst_id')]][subcon_job]=$row[csf('subcon_job')];	
		}
		if($sub_con_arr[$row[csf('mst_id')]][party_id]!="")
		{
		$sub_con_arr[$row[csf('mst_id')]][party_id].=",".$buyer_library[$row[csf('party_id')]];
		}
		else
		{
		$sub_con_arr[$row[csf('mst_id')]][party_id]=$buyer_library[$row[csf('party_id')]];	
		}
	}
	//print_r($sub_con_arr[646]);die;
	if($db_type==0) 
	{
	$from_date=change_date_format($from_date,'yyyy-mm-dd'); $to_date=change_date_format($to_date,'yyyy-mm-dd');
	}
    if($db_type==2) 
	{
	$from_date=change_date_format($from_date,'','',1);  $to_date=change_date_format($to_date,'','',1);
	}

	$batch_description_arr=array();
	if(str_replace("'","",$batch_id)!="") $batch_cond=" and b.id in(".str_replace("'","",$batch_id).")";
    else if(str_replace("'","",$batch_no)!="") $batch_cond=" and b.batch_no like '%".$batch_no."%' "; 
	else $batch_cond="";
	if($batch_type==0)
	$search_field_cond_batch="and b.entry_form in (0,36)";
	else if($batch_type==1)
	$search_field_cond_batch="and b.entry_form=0";
	else if($batch_type==2)
	$search_field_cond_batch="and b.entry_form=36";
    if(trim($from_date)!="")
    {
		if(str_replace("'","",$cbo_value_with)==1)
		{
		 $date_cond=" and a.process_end_date between '".$from_date."' and '".$to_date."' ";
	
		 $sql=sql_select("select b.id,a.batch_no,a.process_end_date as batch_date,b.booking_no,b.batch_weight,b.color_id,b.entry_form
		 from pro_fab_subprocess  a,pro_batch_create_mst b  where  a.batch_id=b.id 
		 and a.entry_form in (35,38) and a.load_unload_id=2 and a.status_active=1 and a.is_deleted=0 and b.company_id=$cbo_company_name and b.re_dyeing_from=0 $batch_cond $date_cond $search_field_cond_batch");
		}
		else if(str_replace("'","",$cbo_value_with)==2)
		{
		 $date_cond=" and b.batch_date between '".$from_date."' and '".$to_date."'";
		
		 $sql=sql_select("select b.id,b.batch_no,b.batch_date,b.booking_no,b.batch_weight,b.color_id,b.entry_form from  pro_batch_create_mst b where b.re_dyeing_from=0 and b.company_id=$cbo_company_name and b.status_active=1 and b.is_deleted=0 $batch_cond $date_cond $search_field_cond_batch");
		}
   }
   else
   {
	$sql=sql_select("select b.id,b.batch_no,b.batch_date,b.booking_no,b.batch_weight,b.color_id,b.entry_form 	 from  pro_batch_create_mst b where b.re_dyeing_from=0 and b.company_id=$cbo_company_name and b.status_active=1 and b.is_deleted=0 $batch_cond $search_field_cond_batch");
   }
 
  // echo $sql;
    foreach($sql as $row)
	 {
	 $batch_id_arr[]=$row[csf("id")]; 
	 $batch_description_arr[$row[csf("id")]]['batch_date']=$row[csf("batch_date")];
	 $batch_description_arr[$row[csf("id")]]['booking_no']=$row[csf("booking_no")];
	 $batch_description_arr[$row[csf("id")]]['batch_weight']=$row[csf("batch_weight")];
	 $batch_description_arr[$row[csf("id")]]['color_id']=$row[csf("color_id")];
	 $batch_description_arr[$row[csf("id")]]['entry_form']=$row[csf("entry_form")];
	 $batch_no_arr[]="'".$row[csf("batch_no")]."'";
	 }
	//print_r($batch_id_arr);die;
//	***************************************************************************************************************************************************
     $batch_id_sql=implode(",",$batch_id_arr);
    if($batch_id_sql=="") $batch_id_sql=0;
	if($db_type==0)
	{
	 $sql_redying=sql_select("select group_concat(id) as id,group_concat(batch_date)  as batch_date,group_concat(extention_no)  as extention_no,re_dyeing_from from  pro_batch_create_mst where re_dyeing_from!=0 and company_id=$cbo_company_name and re_dyeing_from in(".$batch_id_sql.")and status_active=1 and is_deleted=0 group by  re_dyeing_from");
	}
	else
	{
		
	 $sql_redying=sql_select("select listagg((id),',') within group (order by id) as id,listagg((batch_date),',') within group (order by batch_date) as batch_date,listagg((extention_no),',') within group (order by extention_no) as extention_no,re_dyeing_from from  pro_batch_create_mst where re_dyeing_from!=0 and company_id=$cbo_company_name and re_dyeing_from in (".$batch_id_sql.") and status_active=1 and is_deleted=0 group by  re_dyeing_from");
		
	}
   
    $redying_details_arr=array();
    foreach($sql_redying as $re_row)
    {
	$redying_details_arr[$re_row[csf("re_dyeing_from")]]['id']=$re_row[csf("id")];
	$redying_details_arr[$re_row[csf("re_dyeing_from")]]['batch_date']=$re_row[csf("batch_date")];
	$redying_details_arr[$re_row[csf("re_dyeing_from")]]['extention_no']=$re_row[csf("extention_no")];
    }

	$sql_result=sql_select("select a.result,a.batch_id from pro_fab_subprocess a, pro_batch_create_mst b where b.id=a.batch_id and a.entry_form in (35,38) and a.load_unload_id=2  and a.company_id=$cbo_company_name and b.re_dyeing_from in (".$batch_id_sql.") and a.status_active=1 and a.is_deleted=0");
	$result_arr=array();
	foreach($sql_result as $value)
	{
	$result_arr[$value[csf('batch_id')]]=$value[csf('result')];	
	}
	
    $sql_dyes_cost =sql_select("select a.batch_no,b.item_category,sum(b.cons_amount) as dyes_chemical_cost
    from inv_issue_master a, inv_transaction b
    where a.id=b.mst_id and b.transaction_type=2 and a.entry_form=5 and batch_no  is not null  and   b.item_category in (5,6,7)
    group by a.batch_no,b.item_category  "); 
	$dyes_chemical_arr=array();
	foreach($sql_dyes_cost as $val)
	{
	$dyes_chemical_arr[$val[csf("batch_no")]][$val[csf("item_category")]]['chemical_cost']=$val[csf("dyes_chemical_cost")];
	}
//print_r($dyes_chemical_arr);die;
//*********************************************************************************************************************************************************
	 $sql_dtls =sql_select("select batch_no from inv_issue_master  where  entry_form=5 and status_active=1 and is_deleted=0"); 

    $multi_single_batch=array();
	foreach($sql_dtls as $inf)
	{
	 if(strpos($inf[csf("batch_no")], ",")==true)
	 {
	 $multi_batch_id=explode(",",$inf[csf("batch_no")]);
	 $total_batch_id=count($multi_batch_id);
	 $batch_match=0;
	 foreach($multi_batch_id as $m_batch)
	 { 
	 if(in_array($m_batch,$batch_id_arr)) {$issue_multi_batch_temp_arr[]=$m_batch;  $batch_match+=1;  }
	 }
	 if($batch_match==$total_batch_id) { $issue_multi_batch_arr[]=$inf[csf("batch_no")]; $multi_single_batch=array_merge($multi_single_batch, $issue_multi_batch_temp_arr); }
	 }
	 else
	 {
	 if(in_array($inf[csf("batch_no")],$batch_id_arr)) { $issue_single_batch_arr[]=$inf[csf("batch_no")];  } 
	 }
	}
	
	$i=1;
	ob_start();	
	?>
	<div id="" align="center" style="height:auto; width:auto; margin:0 auto; padding:0;">
        <table width="1900px" cellpadding="0" cellspacing="0" id="caption" align="center">
            <thead>
                <tr style="border:none;">
                    <td colspan="20" align="center" class="form_caption" style="border:none;font-size:16px; font-weight:bold" ><? echo $report_title; ?></td 
                ></tr>
                <tr style="border:none;">
                    <td colspan="20" class="form_caption" align="center" style="border:none; font-size:14px;">
                       <b>Company Name : <? echo $companyArr[$cbo_company_name]; ?></b>                               
                    </td>
                </tr>
                <tr style="border:none;">
                    <td colspan="20" align="center" class="form_caption" style="border:none;font-size:12px; font-weight:bold">
                        <? if($from_date!="" || $to_date!="")echo "From : ".change_date_format($from_date,'dd-mm-yyyy')." To : ".change_date_format($to_date,'dd-mm-yyyy')."" ;?>
                    </td>
                </tr>
            </thead>
        </table>
 <div>
 
        <div  align="left" style="font-size:25px">Single Batch</div>
        <table width="2470" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="caption" >
        	<thead>
                <tr>
                    <th rowspan="2" width="40">SL</th>
                    <th rowspan="2" width="80">Date</th>
                    <th rowspan="2" width="100">Batch No</th>
                    <th rowspan="2"width="100">Floor Name</th>
                    <th rowspan="2" width="100">Buyer</th>
                    <th rowspan="2" width="100">Booking No</th>
                    <th rowspan="2" width="100">Job no</th>
                    <th rowspan="2" width="100">Style</th>
                    <th rowspan="2" width="100">Order No</th>
                    <th rowspan="2" width="100">Color Name</th>
                    <th rowspan="2" width="100">Batch Qty (Kg)</th>
                    <th colspan="4"  width="">First Dying And Finishing Cost</th>
                    <th colspan="7" width="">Subsequent Dyeing and Finishing Cost</th>
                    <th rowspan="2" width="100">Total Cost (Tk)</th>
                    <th rowspan="2" width="100">Total Per Kg Cost (Tk)</th>
                    <th rowspan="2" width="">Result</th>
                </tr> 
                <tr>                         
                    <th width="100">Ttl Chem Cost (Tk)</th>
                    <th width="100">Ttl Dyes Cost (Tk)</th>
                    <th width="100"><p>Ttl Chem + Dyes Cost (Tk)</p></th>
                    <th width="100">Cost Per Kg (Tk)</th>
                    <th width="100">Extention Batch Date</th>
                    <th width="70">Extention No</th>
                    <th width="100">Floor Name</th>
                    <th width="100">Ttl Chem Cost(Tk)</th>
                    <th width="100"> Ttl Dyes Cost(Tk)</th> 
                    <th width="100"><p>Ttl Chem + Dyes Cost (Tk)</p></th>
                    <th width="100"><p>Re-Dye Cost per kg (Tk)</th>
                </tr> 
            </thead>
        </table>
        <div style="width:2490px; max-height:400px;  overflow-y:scroll" id="scroll_body">
         <table width="2470" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="table_body_id" >
            <tbody>
       <?
	 
		foreach(array_unique($issue_single_batch_arr) as $b_id)
		{
			
			if($i%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
			?>
				<tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
					<td width="40"><? echo $i; ?></td>								
					<td width="80"><? echo change_date_format($batch_description_arr[$b_id]['batch_date']); ?></td>                                 
					<td width="100"><p><? echo $batch_arr[$b_id]; ?></p></td>
					<td width="100"><p><? echo $floor_arr[$b_id]; ?></p></td> 
					<?
					if($batch_description_arr[$b_id][entry_form]==36)
					{
					?>
					<td width="100"><p><? echo implode(",",array_unique(explode(",",$sub_con_arr[$b_id][party_id]))); ?></p></td> 
					<td width="100"><p><? // echo $b_id; ?></p></td>
					<td width="100" align="center"><p>
					<? 
						 echo implode(",",array_unique(explode(",",$sub_con_arr[$b_id][subcon_job])));
					?></p></td>
					<td width="100" align="center"><p> <? echo   implode(",",array_unique(explode(",",$sub_con_arr[$b_id][cust_style_ref]))); ?></p></td>
					<td width="100" align="center"><p> <? echo implode(",",array_unique(explode(",",$sub_con_arr[$b_id][order_no]))); ?></p></td>
					<?
					}
					else
					{
					?>
					<td width="100"><p><? echo $buyer_name_arr[$batch_description_arr[$b_id]['booking_no']]; ?></p></td> 
					<td width="100"><p><? echo $batch_description_arr[$b_id]['booking_no']; ?></p></td>
					<td width="100" align="center"><p>
					<? 
					$all_po_id=explode(",",$po_break_down_id_arr[$batch_description_arr[$b_id]['booking_no']]);
					$po_number_data="";
					$job_no_data="";
					foreach($all_po_id as $p_id)
					{
					if($po_number_data!="") $po_number_data.=",".$po_number_arr[$p_id];	 else $po_number_data=$po_number_arr[$p_id];
					if($job_no_data!="") $job_no_data.=",".$job_no_arr[$p_id];	 else $job_no_data=$job_no_arr[$p_id];
					}
					echo implode(",",array_unique(explode(",",$job_no_data)));

					?></p></td>
					<td width="100" align="center"><p> 
					<? 
					 $style_no=array();
					  foreach(array_unique(explode(",",$job_no_data)) as $j_no)
					  {
						if($style_no!="")  $style_no[]=$style_library[$j_no];
						  
					  }
					  echo implode(",",array_unique($style_no)); ?></p></td>
					<td width="100" align="center"><p> <? echo implode(",",array_unique(explode(",",$po_number_data))); ?></p></td>
					<?	
					}
					?>
					<td width="100" align="center"><p><? echo $color_arr[$batch_description_arr[$b_id]['color_id']]; ?></p></td> 
					<td width="100" align="right"><p>
					<? echo $batch_description_arr[$b_id]['batch_weight']; $total_batch_weight+=$batch_description_arr[$b_id]['batch_weight'] ;?>
					</p></td> 
					<td width="100" align="right"><p>
					<?
					 echo number_format(($dyes_chemical_arr[$b_id][5]['chemical_cost']+$dyes_chemical_arr[$b_id][7]['chemical_cost']),4); 
					 $total_chemical_cost+=$dyes_chemical_arr[$b_id][5]['chemical_cost']+$dyes_chemical_arr[$b_id][7]['chemical_cost'];
					 ?>
					</p></td>
					<td width="100" align="right"><p>
					<?  echo number_format($dyes_chemical_arr[$b_id][6]['chemical_cost'],4); 
					   $total_dyes_cost+=$dyes_chemical_arr[$b_id][6]['chemical_cost']; 
					
					 ?>
					</p></td>
					<td width="100" align="right"><p>
					<?
					 $batch_chemical_price=$dyes_chemical_arr[$b_id][5]['chemical_cost']+$dyes_chemical_arr[$b_id][6]['chemical_cost']+$dyes_chemical_arr[$b_id][7]['chemical_cost'];
					  echo number_format($batch_chemical_price,4);
					  $total_batch_chemical_price+=$batch_chemical_price;
					?>
					</p></td>
					<td width="100" align="right"><p><? echo number_format($batch_chemical_price/$batch_description_arr[$b_id]['batch_weight'],4); $tot_total_receive+=$totalReceive; ?></p></td>
					<td width="100" align="right"><p>
					<? 
					$extension_no="";
					$re_batch_date="";
					$batch_date=explode(",", $redying_details_arr[$b_id]['batch_date']);	
					foreach($batch_date as $ash_date)
					{
					 if($re_batch_date!="") $re_batch_date.=",".change_date_format($ash_date); else $re_batch_date=change_date_format($ash_date);
					}
					echo $re_batch_date;
					 ?></p></td>
					<td width="70" align="right"><p>
					<? 
					//echo $redying_details_arr[$b_id]['id'];
					if(trim($redying_details_arr[$b_id]['id']))
					{
						$re_dying_id_all=explode(",",$redying_details_arr[$b_id]['id']);
						$re_dying_chemical_cost=0;
						$re_dying_dyes_cost=0;
						$re_dying_dyes_chemical_cost=0;
						$re_floor="";
						$result_id="";
						$result_id_last='';
						$re_dying_chemical_cost=0;
						foreach($re_dying_id_all as $ash_id)
						{
						$re_dying_chemical_cost+=$dyes_chemical_arr[$ash_id][5]['chemical_cost']+$dyes_chemical_arr[$ash_id][7]['chemical_cost'];
						$re_dying_dyes_cost+=$dyes_chemical_arr[$ash_id][6]['chemical_cost']	;	
						$re_dying_dyes_chemical_cost+=$dyes_chemical_arr[$ash_id][5]['chemical_cost']+$dyes_chemical_arr[$ash_id][6]['chemical_cost']
						+$dyes_chemical_arr[$ash_id][7]['chemical_cost'];
							
						 if($re_batch_date!="") $re_batch_date.=",".change_date_format($ash_date); else $re_batch_date=change_date_format($ash_date);
						 if($re_floor!="") $re_floor.=",".$floor_arr[$ash_id]; else $re_floor=$floor_arr[$ash_id];
						 
						 $result_id=$result_arr[$ash_id];
						 if($result_id!="")  $result_id_last=$result_id;
						}
					}
					echo $redying_details_arr[$b_id]['extention_no'];	 ?>
					
					
					</p></td>
					<td width="100" align="right"><p><? echo $re_floor; ?></p></td>

					<td width="100" align="right"><p>
					<?
					 echo number_format($re_dying_chemical_cost,4); 
					 $tot_re_dying_chemical_cost+=$re_dying_chemical_cost;
					 ?>
					 </p></td>
					<td width="100" align="right"><p><? echo number_format($re_dying_dyes_cost,4); $tot_re_dying_dyes_cost+=$re_dying_dyes_cost;  ?></p></td>
					<td width="100" align="right"><p><? echo number_format($re_dying_dyes_chemical_cost,4); $tot_re_dying_dyes_chemical_cost+=$re_dying_dyes_chemical_cost; ?></p></td>
					<td width="100" align="right"><? echo number_format($re_dying_dyes_chemical_cost/$batch_description_arr[$b_id]['batch_weight'],4); ?></td>
					<td width="100" align="right"><? echo number_format($re_dying_dyes_chemical_cost+$batch_chemical_price,4); ?></td>
					<td width="100" align="right"><? echo number_format(($re_dying_dyes_chemical_cost+$batch_chemical_price)/$batch_description_arr[$b_id]['batch_weight'],4);  ?></td>
					<td width="" align="center"><? //echo $dyeing_result[$result_id_last];//$dyeing_result;//$daysOnHand; ?></td>
				</tr>
			<? 												
				 $i++; 				
		}
		?>
            </tbody>
      </table>
       <table width="2470" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="table_body_footer" >
             <tfoot>
            	<tr>
                	<th width="40">&nbsp;</th>
                	<th width="80">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                	<th width="100">Total</th>
                    <th width="100" id="value_total_batch_weight_single"><? echo number_format($total_batch_weight,4); ?></th>
                	<th width="100" id="value_total_chemical_cost_single"><? echo number_format($total_chemical_cost,4); ?></th>
                	<th width="100" id="value_total_dyeing_cost_single"><? echo number_format($total_dyes_cost,4); ?></th>
                    <th width="100" id="value_total_chemical_price_single"><? echo number_format($total_batch_chemical_price,4); ?></th>
                    <th width="100" id="value_total_cost_per_single"><? echo number_format($total_batch_chemical_price/$total_batch_weight,4); ?></th>
                    <th width="100"><? //echo number_format($tot_re_dying_chemical_cost,3); ?></th>
                    <th width="70"><? //echo number_format($tot_rec_return,3); ?></th>
                    <th width="100"><? //echo number_format($tot_total_issue,3); ?></th>
                    <th width="100" id="value_total_redying_chemic_oost_single"><? echo number_format($tot_re_dying_chemical_cost,4); ?></th>
                    <th width="100" id="value_total_redying_dying_cost_single"><p><? echo number_format($tot_re_dying_dyes_cost,4); ?></p></th>
                    <th width="100" id="value_total_redying_all_cost_single"><p><? echo number_format($tot_re_dying_dyes_chemical_cost,4); ?></p></th>
                    <th width="100" id="value_total_redying_cost_per_single"><? echo number_format($tot_re_dying_dyes_chemical_cost/$total_batch_weight,4); ?></th>
                    <th width="100" id="value_grand_total_cost_single"><? echo number_format($total_batch_chemical_price+$tot_re_dying_dyes_chemical_cost,4); ?></th>
                    <th width="100" id="value_grand_total_cost_per_single"><? echo number_format(($tot_re_dying_dyes_chemical_cost+$total_batch_chemical_price)/$total_batch_weight,4); ?></th>
                    <th width="">&nbsp;</th>
                </tr>
            </tfoot>
        </table>
      
        </div>
      </div>
      
       <div>
       <div  align="left" style="font-size:25px">Multiple Batch</div>
       
        <table width="2430" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="caption" >
        	<thead>
                <tr>
                    <th rowspan="2" width="40">SL</th>
                    <th rowspan="2" width="80">Date</th>
                    <th rowspan="2" width="100">Batch No</th>
                    <th rowspan="2"width="100">Floor Name</th>
                    <th rowspan="2" width="80">Buyer</th>
                    <th rowspan="2" width="100">Booking No</th>
                    <th rowspan="2" width="100">Job no</th>
                    <th rowspan="2" width="100">Style</th>
                    <th rowspan="2" width="100">Order No</th>
                    <th rowspan="2" width="100">Color Name</th>
                    <th rowspan="2" width="80">Batch Qty (Kg)</th>
                    <th colspan="4"  width="430">First Dying And Finishing Cost</th>
                    <th colspan="7" width="660">Subsequent Dyeing and Finishing Cost</th>
                    <th rowspan="2" width="70">Total Cost (Tk)</th>
                    <th rowspan="2" width="70">Total Per Kg Cost (Tk)</th>
                    <th rowspan="2" width="">Result</th>
                </tr> 
                <tr>                         
                    <th width="100">Ttl Chem Cost (Tk)</th>
                    <th width="110">Ttl Dyes Cost (Tk)</th>
                    <th width="110">Ttl Chem + Dyes Cost (Tk)</th>
                    <th width="110">Cost Per Kg(Tk)</th>
                    <th width="80">Extention Batch Date</th>
                    <th width="70">Extention No</th>
                    <th width="100">Floor Name</th>
                    <th width="100">Ttl Chem Cost(Tk)</th>
                    <th width="100"> Ttl Dyes Cost(Tk)</th> 
                    <th width="100">Ttl Chem + Dyes Cost (Tk)</th>
                    <th width="110">Re-Dye Cost per kg (Tk)</th>
                </tr> 
            </thead>
        </table>
        <div style="width:2445px; max-height:400px; overflow-y:scroll" id="">
        <table width="2430" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="table_body_multibatch_id">
       <?
		$multi_batch_qty_total=0;
		$j=1;
		foreach(array_unique($issue_multi_batch_arr) as $b_id)
		{
			if($j%2==0)$bgcolor="#E9F3FF";  else $bgcolor="#FFFFFF"; 
			?>
            <tr bgcolor="<? echo $bgcolor; ?>" <? echo $stylecolor; ?> onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>">
                <td width="40"><? echo $j; ?></td>								
                <td width="80" style="word-break:break-all;">
                <?
                 $multiple_batch_id=explode(",",$b_id);
                 $batch_id_all="";
                 $muli_batch_floor_name="";
                 $multi_batch_buyer_name=array();
                 $multi_batch_booking_no=array();
                 $multi_batch_job_no=array();
                 $multi_batch_style_no=array();
                 $multi_batch_color="";
                 $mulib_batch_weight=0;
                 $re_dying_dyes_multi_batch_cost=0;
                 $re_dying_dyes_multi_batch_chemical_cost=0;
                 $re_multi_batch_floor="";
                 $mult_batch_chemical_cost=0;
                 $mult_batch_dyes_cost=0;
                 $mult_batch_dyes_chemical_cost=0;
                 $multiBatch_extension="";
                 $re_floor="";
                 $p=0;
                 $redying_batch_id=array();
                 $po_number_data_all=array();
                 $batch_date_arr=array();
                 $re_dying_multi_batch_chemical_cost=0;
                 $re_dying_multi_batch_dying_cost=0; 
                 $re_dying_multi_batch_dyes_chemical_cost=0;
                 $remulti_batch_date="";
                 $new_redying_arr=array();
                 $new_redying_arr1=array();
                 foreach($multiple_batch_id as $s_bid)
                 {
                        
                      $p++;
                      $batch_date_arr[]=$batch_description_arr[$s_bid]['batch_date'];
                      if($batch_id_all!="") $batch_id_all.=",".$batch_arr[$s_bid]; else $batch_id_all=$batch_arr[$s_bid];
                      if($muli_batch_floor_name!="") $muli_batch_floor_name.=",".$floor_arr[$s_bid]; else $muli_batch_floor_name=$floor_arr[$s_bid];
                      
                      // for buyer name job style po*************************************************************************************
                      if($batch_description_arr[$s_bid][entry_form]==36)
                      {
                          $multi_batch_buyer_name[]=$sub_con_arr[$s_bid][party_id];
                          $multi_batch_job_no[]=$sub_con_arr[$s_bid][subcon_job];
                          $po_number_data_all[]=$sub_con_arr[$s_bid][order_no];
                          $multi_batch_style_no[]=$sub_con_arr[$s_bid][cust_style_ref];
                      }
                      else
                      {
                          $all_po_id=explode(",",$po_break_down_id_arr[$batch_description_arr[$s_bid]['booking_no']]);
                          foreach($all_po_id as $p_id)
                          {
                              $po_number_data_all[]=$po_number_arr[$p_id];
                              $multi_batch_job_no[]=$job_no_arr[$p_id];
                          }
                          $multi_batch_buyer_name[]=$buyer_name_arr[$batch_description_arr[$s_bid]['booking_no']];
                          $multi_batch_booking_no[]=$batch_description_arr[$s_bid]['booking_no'];
                          $style_no=array();
                          foreach(array_unique($multi_batch_job_no) as $j_no)
                          {
                             if($multi_batch_style_no!="")  $multi_batch_style_no[]=$style_library[$j_no];
                          } 
                      }
                      $mulib_batch_weight+=$batch_description_arr[$s_bid]['batch_weight'];
                      //****************************************** for color **********************************************************
                      if($multi_batch_color!="") $multi_batch_color.=",".$color_arr[$batch_description_arr[$s_bid]['color_id']];
                      else $multi_batch_color=$color_arr[$batch_description_arr[$s_bid]['color_id']];
                      
                      //******************************************** for redyeing **********************************************************
                      if($multiBatch_extension!="") $multiBatch_extension.="*".$redying_details_arr[$s_bid]['extention_no'];
                      else $multiBatch_extension=$redying_details_arr[$s_bid]['extention_no'];
                      $sl=0;
                      foreach(explode(",",$redying_details_arr[$s_bid]['id']) as $rbs)
                      {
                        $new_redying_arr[$sl]=$new_redying_arr[$sl].",".$rbs;
                        $new_redying_arr1[$sl]=$rbs.",".$new_redying_arr1[$sl];
                        $sl++; 
                        
                        if($re_floor!="") $re_floor.=",".$floor_arr[$rbs];
                        else $re_floor=$floor_arr[$rbs];
                      }
                      // for redyeing batch date *************************************************************************************************
                      foreach(array_unique(explode(",",$redying_details_arr[$s_bid]['batch_date'])) as $r_date)
                      {
                      if($remulti_batch_date!="") $remulti_batch_date.=",".change_date_format($r_date); else $remulti_batch_date=change_date_format($r_date);
                      }
                }
				
                // *****************************************redyeing dyes and chemical cost***************************************
                 foreach($new_redying_arr as $l_id)
                 {
                     $re_dying_multi_id_all=ltrim($l_id,",");
                     $re_dying_multi_batch_chemical_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][5]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][7]['chemical_cost'];
                     $re_dying_multi_batch_dying_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][6]['chemical_cost'];	
                     $re_dying_multi_batch_dyes_chemical_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][5]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][6]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][7]['chemical_cost'];
                    
                 }
                 foreach($new_redying_arr1 as $l_id)
                 {
                     $re_dying_multi_id_all=rtrim($l_id,",");
                     $re_dying_multi_batch_chemical_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][5]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][7]['chemical_cost'];
                     $re_dying_multi_batch_dying_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][6]['chemical_cost']	;	
                     $re_dying_multi_batch_dyes_chemical_cost+=$dyes_chemical_arr[$re_dying_multi_id_all][5]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][6]['chemical_cost']+$dyes_chemical_arr[$re_dying_multi_id_all][7]['chemical_cost'];
                 }
				 
                // dyes and chemical cost total  ************************************************************************************************
                 $mult_batch_chemical_cost+=$dyes_chemical_arr[$b_id][5]['chemical_cost']+$dyes_chemical_arr[$b_id][7]['chemical_cost'];
                 $mult_batch_dyes_cost+=$dyes_chemical_arr[$b_id][6]['chemical_cost']; 
                 $mult_batch_dyes_chemical_cost=$mult_batch_chemical_cost+$mult_batch_dyes_cost;
                 $multi_batch_qty_total+=$mulib_batch_weight;
                 $mult_batch_chemical_cost_total+=$mult_batch_chemical_cost;
                 $mult_batch_dyes_cost_total+=$mult_batch_dyes_cost;
                 $mult_batch_dyes_chemical_cost_total+=$mult_batch_dyes_chemical_cost;
                 $re_dying_multi_batch_chemical_cost_total+=$re_dying_multi_batch_chemical_cost;
                 $re_dying_multi_batch_dying_cost_total+=$re_dying_multi_batch_dying_cost;
                 $re_dying_multi_batch_dyes_chemical_cost_total+=$re_dying_multi_batch_dyes_chemical_cost;
                 $multi_date="";
                 foreach(array_unique($batch_date_arr) as $m_date)
                 {
                 if($multi_date!="") $multi_date.=",".change_date_format($m_date); else $multi_date=change_date_format($m_date);
                 }
                ?><p><? echo $multi_date; ?></p></td>                                 
                <td width="100"><p><? echo $batch_id_all; ?></p> </td>
                <td width="100"><p><? echo implode(",",array_unique(explode(",",$muli_batch_floor_name))); ?></p></td> 
                <td width="80" align="center"><p><? echo implode(",",array_unique($multi_batch_buyer_name)); ?></p></td>  
                <td width="100" align="center"><p><? echo implode(",",array_unique($multi_batch_booking_no)); ?></p></td> 
                <td width="100" align="center"><p><? echo implode(",",array_unique($multi_batch_job_no)); ?></p></td> 
                <td width="100" align="center"><p><? echo implode(",",array_unique($multi_batch_style_no)); ?></p></td> 
                <td width="100" align="center"><p><? echo implode(",",array_unique($po_number_data_all)); ?></p></td>
                <td width="100" align="center"><p><? echo implode(",",array_unique(explode(",",$multi_batch_color))); ?></p></td>  
                <td width="80" align="right"><p><? echo $mulib_batch_weight; ?></p></td>
                <td width="100" align="right"><p><? echo number_format($mult_batch_chemical_cost,4);  ?></p></td>
                <td width="110" align="right"><p><? echo number_format($mult_batch_dyes_cost,4);  ?></p></td>
                <td width="110" align="right"><p><? echo number_format($mult_batch_dyes_chemical_cost,4);  ?></p></td>
                <td width="110" align="right"><p><? echo number_format($mult_batch_dyes_chemical_cost/$mulib_batch_weight,4); ?></p></td>
                <td width="80" align="right"><p><?  echo implode(",",array_unique(explode(",",$remulti_batch_date))); ?></p></td>
                <td width="70" align="right"><p><? echo $multiBatch_extension; ?></p></td>
                <td width="100" align="right"><p><?  echo implode(",",array_unique(explode(",",$re_floor))); ?></p></td>
                <td width="100" align="right"><p>
                <? echo number_format($re_dying_multi_batch_chemical_cost,4); $tot_closing_stock+=$closingStock; ?></p>
                </td>
                <td width="100" align="right"><p><? echo number_format($re_dying_multi_batch_dying_cost,4); ?></p></td>
                <td width="100" align="right"><p><? echo number_format($re_dying_multi_batch_dyes_chemical_cost,4);  ?></p></td>
                <td width="110" align="right"><? echo number_format($re_dying_multi_batch_dyes_chemical_cost/$mulib_batch_weight,4); ?></td>
                <td width="70" align="right"><? echo  number_format($re_dying_multi_batch_dyes_chemical_cost+$mult_batch_dyes_chemical_cost,4);  ?></td>
                <td width="70" align="right"><? echo number_format(($re_dying_multi_batch_dyes_chemical_cost+$mult_batch_dyes_chemical_cost)/$mulib_batch_weight,4);; ?></td>
                <td width="" align="center"><? echo $daysOnHand;//$daysOnHand; ?></td>
            </tr>
			<? 												
			$j++; 				
		}
		?>
        </table>
        <table width="2430" border="1" cellpadding="0" cellspacing="0" rules="all" class="rpt_table" id="caption" id="table_body_footer">
	         <tfoot>
            	<tr>
                	<th width="40">&nbsp;</th>
                	<th width="80">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="80">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                    <th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                	<th width="100">&nbsp;</th>
                    <th width="80" id="value_total_batch_weight_multiple"><? echo number_format($multi_batch_qty_total,4); ?></th>
                	<th width="100" id="value_total_chemical_cost_multiple"><? echo number_format($mult_batch_chemical_cost_total,4); ?></th>
                	<th width="110" id="value_total_dyeing_cost_multiple"><? echo number_format($mult_batch_dyes_cost_total,4); ?></th>
                    <th width="110" id="value_total_chemical_price_multiple"><? echo number_format($mult_batch_dyes_chemical_cost_total,4); ?></th>
                    <th width="110" id=""><? echo number_format($mult_batch_dyes_chemical_cost_total/$multi_batch_qty_total,3); ?></th>
                    <th width="80"><? //echo number_format($mult_batch_dyes_chemical_cost_total/$multi_batch_qty_total,3); ?></th>
                    <th width="70"><? //echo number_format($tot_rec_return,3); ?></th>
                    <th width="100"><? //echo number_format($tot_total_issue,3); ?></th>
                    <th width="100" id="value_total_chemical_cost_multi"><? echo number_format($re_dying_multi_batch_chemical_cost_total,4); ?></th>
                    <th width="100" id="value_total_redying_dying_cost_multiple"><p><? echo number_format($re_dying_multi_batch_dying_cost_total,4); ?></p></th>
                    <th width="100" id="value_total_redying_all_cost_multiple"><p><? echo number_format($re_dying_multi_batch_dyes_chemical_cost_total,4); ?></p></th>
                    <th width="110" id=""><? echo number_format(($re_dying_multi_batch_dyes_chemical_cost_total/$multi_batch_qty_total),4); ?></th>
                    <th width="70" id="value_grand_total_cost_multiple"><? echo number_format($mult_batch_dyes_chemical_cost_total+$re_dying_multi_batch_dyes_chemical_cost_total,4); ?></th>
                    <th width="70" id=""><? echo number_format(($mult_batch_dyes_chemical_cost_total+$re_dying_multi_batch_dyes_chemical_cost_total)/$multi_batch_qty_total,4); ?></th>
                    <th width="">&nbsp;</th>
                </tr>
            </tfoot>
        </table>
        </div>
      </div>
  </div>
    <?
    $html = ob_get_contents();
    ob_clean();
    //$new_link=create_delete_report_file( $html, 2, $delete, "../../../" );
    foreach (glob("*.xls") as $filename) {
    //if( @filemtime($filename) < (time()-$seconds_old) )
    @unlink($filename);
    }
    //---------end------------//
    $name=time();
    $filename=$user_id."_".$name.".xls";
    $create_new_doc = fopen($filename, 'w');	
    $is_created = fwrite($create_new_doc, $html);
    echo "$html**$filename"; 
    exit();
}
?>