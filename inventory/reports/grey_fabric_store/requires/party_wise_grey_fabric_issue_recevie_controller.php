<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id=$_SESSION['logic_erp']['user_id'];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


/*if($action=="load_drop_down_dyeing_com")
{
	$data = explode("_",$data);
	$company_id=$data[1];
	
	if($data[0]==1)
	{
		echo create_drop_down( "txt_dyeing_com_id", 140, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name",0, "--Select Party--", "$company_id", "","" );
	}
	else if($data[0]==3)
	{	
		//select DISTINCT(c.id),c.supplier_name from lib_supplier_tag_company a,lib_supplier_party_type b, lib_supplier c where c.id=b.supplier_id and a.supplier_id = b.supplier_id and a.tag_company='$companyID' and b.party_type=2
		echo create_drop_down( "txt_dyeing_com_id", 140, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b,lib_supplier_tag_company c where a.id=b.supplier_id and c.supplier_id=b.supplier_id and c.tag_company=$company_id and b.party_type in(1,9,20) and a.status_active=1 group by a.id,a.supplier_name order by a.supplier_name","id,supplier_name",0, "-- Select --", 1, "" );
	}
	else
	{
		echo create_drop_down( "txt_dyeing_com_id", 140, $blank_array,"",1, "--Select Party--", 1, "" );
	}
	
	exit();
}*/

/*if ($action=="eval_multi_select")
{
 	echo "set_multiselect('txt_dyeing_com_id','0','0','','0');\n";
	$data = explode("_",$data);
	
	if($data[0]==1)
	{
		echo "set_multiselect('txt_dyeing_com_id','0','1','".$data[1]."','0');\n";
	}
	exit();
}*/
if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 100, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond  and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );   	 
} 
if($action=="job_no_popup")
{
	echo load_html_head_contents("Job Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $buyer_name;
	?>
     
	<script>
		
		var selected_id = new Array; var selected_name = new Array;
		
		function check_all_data()
		{
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ )
			{
				$('#tr_'+i).trigger('click'); 
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( str ) {
			
			if (str!="") str=str.split("_");
			 
			toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFCC' );
			 
			if( jQuery.inArray( str[1], selected_id ) == -1 ) {
				selected_id.push( str[1] );
				selected_name.push( str[2] );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == str[1] ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
			}
			var id = ''; var name = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + ',';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_job_id').val( id );
			$('#hide_job_no').val( name );
		}
	
    </script>

</head>

<body>
<div align="center">
	<form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:580px;">
            <table width="570" cellspacing="0" cellpadding="0" border="1" rules="all" align="center" class="rpt_table" id="tbl_list">
            	<thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="170">Please Enter Job No</th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset"  style="width:100px;"></th> 
                    <input type="hidden" name="hide_job_no" id="hide_job_no" value="" />
                    <input type="hidden" name="hide_job_id" id="hide_job_id" value="" />
                </thead>
                <tbody>
                	<tr>
                        <td align="center">
                        	 <? 
								echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$companyID $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",$buyer_name,"",0 );
							?>
                        </td>                 
                        <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Job No",2=>"Style Ref");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 130, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                        </td>     
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+'<? echo $cbo_year_id; ?>'+'**'+'<? echo $cbo_month_id; ?>', 'create_job_no_search_list_view', 'search_div', 'party_wise_grey_fabric_reconciliation_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    </td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
}

if($action=="create_job_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	$year_id=$data[4];
	 $month_id=$data[5];

	
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	
	if($data[1]==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and buyer_name=$data[1]";
	}
	
	$search_by=$data[2];
	$search_string="%".trim($data[3])."%";

	if($search_by==2) $search_field="style_ref_no"; else $search_field="job_no_prefix_num";
	//$year="year(insert_date)";
	if($db_type==0) $year_field_by="and YEAR(insert_date)"; 
	else if($db_type==2) $year_field_by=" and to_char(insert_date,'YYYY')";
	else $year_field_by="";
	if($db_type==0) $month_field_by="and month(insert_date)"; 
	else if($db_type==2) $month_field_by=" and to_char(insert_date,'MM')";
	else $month_field_by="";
	if($db_type==0) $year_field=" YEAR(insert_date) as year"; 
	else if($db_type==2) $year_field="  to_char(insert_date,'YYYY') as year";
	else $year_field="";

	if($year_id!=0) $year_cond=" $year_field_by=$year_id"; else $year_cond="";
	if($month_id!=0) $month_cond=" $month_field_by=$month_id"; else $month_cond="";
	
	
	$arr=array (0=>$company_arr,1=>$buyer_arr);
		
	echo $sql= "select id, job_no, job_no_prefix_num, company_name, buyer_name, style_ref_no, $year_field  from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $year_cond $month_cond order by job_no";
		
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Job No,Year,Style Ref. No", "120,130,80,60","600","240",0, $sql , "js_set_value", "id,job_no_prefix_num", "", 1, "company_name,buyer_name,0,0,0", $arr , "company_name,buyer_name,job_no_prefix_num,year,style_ref_no", "",'','0,0,0,0,0','',1) ;
	
   exit(); 
} 

if($action=="party_popup")
{
	echo load_html_head_contents("Party Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	?>
     
	<script>
		var selected_id = new Array; var selected_name = new Array;
		
		function check_all_data()
		{
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ )
			{
				$('#tr_'+i).trigger('click'); 
			}
		}
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function js_set_value( str ) {
			
			if (str!="") str=str.split("_");
			 
			toggle( document.getElementById( 'tr_' + str[0] ), '#FFFFCC' );
			 
			if( jQuery.inArray( str[1], selected_id ) == -1 ) {
				selected_id.push( str[1] );
				selected_name.push( str[2] );
				
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == str[1] ) break;
				}
				selected_id.splice( i, 1 );
				selected_name.splice( i, 1 );
			}
			var id = ''; var name = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
				name += selected_name[i] + ',';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_party_id').val( id );
			$('#hide_party_name').val( name );
		}
    </script>
        <input type="hidden" name="hide_party_name" id="hide_party_name" value="" />
        <input type="hidden" name="hide_party_id" id="hide_party_id" value="" />
	<?

	if ($cbo_dyeing_source==3)
	{
		$sql="select a.id, a.supplier_name as party_name from lib_supplier a, lib_supplier_party_type b,lib_supplier_tag_company c where a.id=b.supplier_id and c.supplier_id=b.supplier_id and c.tag_company=$companyID and b.party_type in(1,9,20,21,24) and a.status_active=1 group by a.id, a.supplier_name order by a.supplier_name";
	}
	elseif($cbo_dyeing_source==1)
	{
		$sql="select id, company_name as party_name from lib_company comp where id=$companyID and status_active=1 and is_deleted=0 order by company_name";
	}

	echo create_list_view("tbl_list_search", "Party Name", "380","380","270",0, $sql , "js_set_value", "id,party_name", "", 1, "0", $arr , "party_name", "",'setFilterGrid("tbl_list_search",-1);','0','',1) ;
	
   exit(); 
} 
if ($action=="booking_no_popup")
	{
	echo load_html_head_contents("Popup Info","../../../../", 1, 1, $unicode);
	extract($_REQUEST);
	$data=explode('_',$data);
	$company_id=$data[0];
	$buyer_id=$data[1];
	$year_id=$data[2];
	
?>	
	<script>
	function js_set_value(booking_no)
	{
		document.getElementById('selected_booking').value=booking_no;
		//alert(booking_no);
		parent.emailwindow.hide();
	}
    </script>
</head>
<body>
<div align="center" style="width:100%;" >
<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
	<table width="750" cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
    	<tr>
        	<td align="center" width="100%">
            	<table  cellspacing="0" cellpadding="0" border="0" class="rpt_table" align="center">
                    <thead>                	 
                       <th width="150">Buyer Name</th><th width="200">Date Range</th><th></th>           
                    </thead>
        			<tr>
                    <input type="hidden" id="selected_booking">
                   	<td>
                     <? 
					echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$company_id $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",$buyer_id,"",0 );
							?>
                    </td>
                    <td><input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px">
					  <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					 </td> 
            		 <td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view (document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+'<? echo $company_id; ?>','create_booking_search_list_view', 'search_div', 'party_wise_grey_fabric_issue_recevie_controller','setFilterGrid(\'list_view\',-1)')" style="width:100px;" /></td>
        		</tr>
             </table>
          </td>
        </tr>
        <tr>
            <td  align="center" height="40" valign="middle">
            <? 
			echo create_drop_down( "cbo_year_selection", 70, $year,"", 1, "-- Select --", date('Y'), "",0 );		
			?>
			<? echo load_month_buttons();  ?>
            </td>
            </tr>
        <tr>
            <td align="center"valign="top" id="search_div"> 
            </td>
        </tr>
    </table>    
    </form>
   </div>
</body>           
<script src="../../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
	}
	if ($action=="create_booking_search_list_view")
	{
		$data=explode('_',$data);
		$company=$data[3];
		//if ($data[3]!=0) $company="  company_id='$data[3]'"; else { echo "Please Select Company First."; die; }
		if ($data[0]!=0) $buyer=" and buyer_id='$data[0]'"; else { echo "Please Select Buyer First."; die; }
		//if ($data[4]!=0) $job_no=" and job_no='$data[4]'"; else $job_no='';
		if($db_type==0)
		{
		if ($data[1]!="" &&  $data[2]!="") $booking_date  = "and booking_date  between '".change_date_format($data[1], "yyyy-mm-dd", "-")."' and '".change_date_format($data[2], "yyyy-mm-dd", "-")."'"; else $booking_date ="";
		}
		if($db_type==2)
		{
		if ($data[1]!="" &&  $data[2]!="") $booking_date  = "and booking_date  between '".change_date_format($data[1],'','',1)."' and '".change_date_format($data[2],'','',1)."'"; else $booking_date ="";
		}
		$po_array=array();
		$sql_po= sql_select("select booking_no,po_break_down_id from wo_booking_mst  where company_id='$company' $buyer $booking_date and booking_type=1 and is_short=2 and   status_active=1  and is_deleted=0 order by booking_no");
		foreach($sql_po as $row)
		{
			 $po_id=explode(",",$row[csf("po_break_down_id")]);
			//print_r( $po_id);
			$po_number_string="";
			foreach($po_id as $key=> $value )
			{
				$po_number_string.=$order_arr[$value].",";
			}
			$po_array[$row[csf("po_break_down_id")]]=rtrim($po_number_string,",");
		} //echo $po_array[$row[csf("po_break_down_id")]];
		 $approved=array(0=>"No",1=>"Yes");
		 $is_ready=array(0=>"No",1=>"Yes",2=>"No");
		$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
		$comp=return_library_array( "select id, company_short_name from lib_company",'id','company_short_name');
		$suplier=return_library_array( "select id, short_name from lib_supplier",'id','short_name');
		$po_num=return_library_array( "select job_no, job_no_prefix_num from wo_po_details_master",'job_no','job_no_prefix_num');
		$arr=array (2=>$comp,3=>$buyer_arr,4=>$po_num,5=>$po_array,6=>$item_category,7=>$fabric_source,8=>$suplier,9=>$approved,10=>$is_ready);
		 $sql= "select booking_no_prefix_num, booking_no,booking_date,company_id,buyer_id,job_no,po_break_down_id,item_category,fabric_source,supplier_id,is_approved,ready_to_approved from wo_booking_mst  where company_id=$company $buyer $booking_date and booking_type=1 and is_short in(1,2) and  status_active=1  and 	is_deleted=0 order by booking_no"; 
		echo  create_list_view("list_view", "Booking No,Booking Date,Company,Buyer,Job No.,PO number,Fabric Nature,Fabric Source,Supplier,Approved,Is-Ready", "80,80,70,100,90,200,80,80,50,50","1020","320",0, $sql , "js_set_value", "booking_no_prefix_num", "", 1, "0,0,company_id,buyer_id,job_no,po_break_down_id,item_category,fabric_source,supplier_id,is_approved,ready_to_approved", $arr , "booking_no_prefix_num,booking_date,company_id,buyer_id,job_no,po_break_down_id,item_category,fabric_source,supplier_id,is_approved,ready_to_approved", '','','0,0,0,0,0,0,0,0,0,0,0','','');
		
exit(); 
}// Booking Search End


if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$company_arr=return_library_array( "select id, company_name from lib_company", "id", "company_name");
	$booking_no_job_arr=return_library_array( "select booking_no, job_no from wo_booking_mst", "booking_no", "job_no");
	$buyer_arr=return_library_array( "select id, short_name from  lib_buyer", "id", "short_name");
	
	$batch_color_id_arr=return_library_array( "select id, color_id from pro_batch_create_mst", "id", "color_id");
	$job_no_mst_arr=return_library_array( "select id, job_no_mst from wo_po_break_down",'id','job_no_mst');
	$po_quantity_arr=return_library_array( "select id, po_quantity from wo_po_break_down",'id','po_quantity');
	$color_arr=return_library_array( "select id, color_name from lib_color", "id", "color_name");
	$po_number_arr=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");
	$item_desc_arr=return_library_array( "select id, item_description from  product_details_master", "id", "item_description");
	$supplier_arr=return_library_array( "select id, supplier_name from lib_supplier", "id", "supplier_name");
	
	$yarn_determin_id_arr=return_library_array( "select id, detarmination_id from product_details_master", "id", "detarmination_id");
	$date_cond='';
	if(str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
	{
	 if($db_type==0)
		{
			$from_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
			$to_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
		}
		else if($db_type==2)
		{
			$from_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
			$to_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
		}
 
	$date_cond=" and a.issue_date between '$from_date' and '$to_date'";
	}
	else
	{
	$date_cond="";	
	}
	
	$dyeing_company=str_replace("'","",$txt_dyeing_com_id);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$report_basis=str_replace("'","",$cbo_report_basis);
	$job_no=str_replace("'","",$txt_job_no);
	$type=str_replace("'","",$type);
	$txt_book_no=str_replace("'","",$txt_book_no);
	if (str_replace("'","",$cbo_dyeing_source)==0) $dyeing_source_cond=""; else $dyeing_source_cond=" and a.knit_dye_source=$cbo_dyeing_source";
	if (str_replace("'","",$cbo_dyeing_source)==0) $dyeing_source_rec_cond=""; else $dyeing_source_rec_cond=" and a.knitting_source=$cbo_dyeing_source";
	if ($dyeing_company=='') $dyeing_company_cond=""; else  $dyeing_company_cond="  and a.knit_dye_company in ($dyeing_company)";
	if($cbo_buyer_name==0)  $buyer_cond=""; else $buyer_cond="and a.buyer_id=".$cbo_buyer_name."";
	if($cbo_buyer_name==0)  $wo_buyer_cond=""; else $wo_buyer_cond="and a.buyer_name=".$cbo_buyer_name."";
	
	if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ($job_no) ";
	//echo $job_no_cond;
	if ($txt_book_no=="") $booking_no_cond=""; else $booking_no_cond=" and a.booking_no like '%$txt_book_no%'";
	
	if($txt_book_no!="")
	{
	 $sql_book=sql_select ("select max(a.booking_no) as booking_no from wo_booking_mst a,wo_booking_dtls b  where a.booking_no=b.booking_no and a.company_id=$cbo_company_name $buyer_cond $booking_no_cond and a.booking_type=1 and a.is_short=2 and   a.status_active=1  and a.is_deleted=0 order by a.booking_no");
	  $booking_no=$sql_book[0][csf('booking_no')];
	 if($booking_no!="")  $bookin_cond=" and a.booking_no='$booking_no'"; else $bookin_cond=""; 
	}
	//echo $bookin_cond;
	 //echo $bookin_cond.'ftt';
		$po_array=array(); $po_style_ref="";
		 $sql_job=sql_select("select a.job_no, a.style_ref_no, b.id, b.po_number,b.pub_shipment_date from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0  $job_no_cond $wo_buyer_cond");
		foreach($sql_job as $row)
		{
			$po_style_ref.="'".$row[csf('style_ref_no')]."'".",";
		}
		$po_style_ref_all=rtrim($po_style_ref,',');
		if($job_no!='')
		{
			if($po_style_ref_all!='') $po_style_ref_cond=" and a.style_ref in($po_style_ref_all)";
	
		}
		else
		{
			$po_style_ref_cond="";
		}
		/*$po_id_cond="";
		if($po_id!="") 
		{
			$po_id=substr($po_id,0,-1);
			if($db_type==0) $po_id_cond="and c.po_id in(".$po_id.")";
			else
			{
				$po_ids=explode(",",$po_id);
				if(count($po_ids)>1000)
				{
					$po_id_cond="and (";
					$po_ids=array_chunk($po_ids,1000);
					$z=0;
					foreach($po_ids as $id)
					{
						$id=implode(",",$id);
						if($z==0) $po_id_cond.=" c.po_id in(".$id.")";
						else $po_id_cond.=" or c.po_id in(".$id.")";
						$z++;
					}
					$po_id_cond.=")";
				}
				else $po_id_cond="and c.po_id in(".$po_id.")";
			}
		}*/
	
	if($report_basis==1)
	{
		ob_start();
	?>
        <fieldset style="width:1560px">
           <div style="width:1553px; max-height:350px;">  
            <table width="1550" cellpadding="0" cellspacing="0" id="caption"><!-- style="visibility:hidden; border:none"-->
                <tr>
                   <td align="center" width="100%" colspan="17" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
                </tr> 
                <tr>  
                   <td align="center" width="100%" colspan="17" style="font-size:16px"><strong><? echo $report_title; ?> </strong></td>
                </tr>  
                <tr> 
                   <td align="center" width="100%" colspan="17" style="font-size:16px"><strong><? echo "From ".change_date_format(str_replace("'","",$txt_date_from))." To ".change_date_format(str_replace("'","",$txt_date_to)); ?></strong></td>
                </tr>
                 <tr>
                 <td align="left"  colspan="17">
                 <strong> Color Wise </strong>
                  </td>
                </tr>
            </table>
            <br />
            <table width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">
                <thead>
                    <th width="40">SL</th> 
                    <th width="120">Booking No </th> 
                    <th width="100">Buyer </th> 
                    <th width="120">Job No</th>  
                    <th width="100">Order  No</th> 
                    <th width="80">Order Qty</th>
                    <th width="150">Fabric Des. </th> 
                    <th width="100">Fabric Color</th> 
                    <th width="100">Grey Issued</th>
                    <th width="80">Grey Issued Rtn.</th>
                    <th width="80">Fin. Fabric Recv.</th>
                    <th width="80">Fin. Recv. Rtn.</th>
                    <th width="80">Balance </th>
                    <th width="60">Balance  %</th>
                    <th width="80">Process Loss as per Budget</th> 
                    <th width="80">Reject Fabric Recv. </th> 
                    <th>Claimable</th>
                </thead>
            </table>
            <div style="width:1570px; overflow-y: scroll; max-height:380px;" id="scroll_body">
             <table width="1550" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table" id="table_body"> 
				<? 
				
					$issue_ret_data_qty=array();$finnish_fab_recv_qty=array();$recv_ret_data_qty=array();
					 $sql_issue=("select a.issue_id as issue_id, a.challan_no,
						sum(case when a.entry_form in(51) and a.item_category=13  then b.cons_quantity end) as issue_return
						
						 from inv_receive_master a,  inv_transaction b where a.id=b.mst_id   and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.issue_id,a.challan_no");
						$result_data=sql_select($sql_issue);
						foreach($result_data as $row)
						{
							 $issue_ret_data_qty[$row[csf('issue_id')]]['ret_qty']=$row[csf('issue_return')];
						}
						$sql_fab_recv=("select c.po_breakdown_id,c.color_id,a.knitting_company,
						sum(case when c.entry_form in(37) and a.item_category=2  then c.quantity end) as finish_recv,
						sum(case when c.entry_form in(37) and a.item_category=2  then c.returnable_qnty end) as reject_qty
						 from inv_receive_master a,  inv_transaction b,order_wise_pro_details c where a.id=b.mst_id and b.id=c.trans_id  and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 group by a.knitting_company,c.po_breakdown_id,c.color_id");
						$result_data_recv=sql_select($sql_fab_recv);
						foreach($result_data_recv as $row)
						{
							$finnish_fab_recv_qty[$row[csf('knitting_company')]][$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['finish_recv']=$row[csf('finish_recv')];
							$finnish_fab_recv_qty[$row[csf('knitting_company')]][$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['reject_qty']=$row[csf('reject_qty')];	
						}
						
						$sql_fin_recv_ret=("select a.challan_no,c.po_breakdown_id,c.color_id,a.received_mrr_no,
						sum(case when a.entry_form in(46) and a.item_category=2  then c.quantity end) as recv_return
						 from inv_issue_master a,  inv_transaction b,order_wise_pro_details c where a.id=b.mst_id and c.trans_id=b.id  and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.color_id,a.challan_no,c.po_breakdown_id,a.received_mrr_no");
						$result_data=sql_select($sql_fin_recv_ret);
						foreach($result_data as $row)
						{
							 $recv_ret_data_qty[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['recv_return']=$row[csf('recv_return')];	
						}
						$process_loss_arr=array();
				 		$sql_booking_sam=("select a.id,
						sum(case when b.process_id not in(1,2,4,30,101,120,121,122,123,124,125,130,131,134)  then b.process_loss end) as process_loss 
						from  lib_yarn_count_determina_mst a, conversion_process_loss b where a.id=b.mst_id  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id");
						$booking_data_sam=sql_select($sql_booking_sam);
						foreach($booking_data_sam as $row)
						{
							 $process_loss_arr[$row[csf('id')]]['process_loss']=$row[csf('process_loss')];	
						}
						$sql_data=("select   a.id as issue_id,a.buyer_id,a.booking_no,a.issue_number,a.issue_number_prefix_num,b.prod_id,b.color_id,a.issue_basis,a.knit_dye_source,a.knit_dye_company,a.order_id,
						sum(case when a.entry_form in (16) and a.item_category=13 then b.issue_qnty end) as grey_issue_qnty,
						sum(case when a.entry_form=45 and a.item_category=13  then b.issue_qnty end) as recv_return_qnty
						from inv_issue_master a, inv_grey_fabric_issue_dtls b where a.id=b.mst_id  and a.company_id=$cbo_company_name   and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.issue_basis in(1,3,2) $dyeing_source_cond $dyeing_company_cond $buyer_cond $booking_no_cond $po_style_ref_cond group by   a.id,b.color_id,a.order_id,b.prod_id,a.issue_number_prefix_num,a.buyer_id,a.booking_no,a.issue_number,a.issue_basis,a.knit_dye_source,a.knit_dye_company order by a.knit_dye_company");
					$dataArray=sql_select($sql_data);
					$i=1; $k=1; $party_check_arr=array();$total_issue_qty=0;$total_po_qty=0;$total_grey_issue_return_qty=0;$total_fin_recv_qty=0;$total_fin_recv_ret_qty=0;$total_balance=0;$total_process_loss_budget=0;$total_calimable_qty=0;$total_fin_recv_reject_qty=0;
                    
                    foreach($dataArray as $row)
                    {
                        if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						if($row[csf('knit_dye_source')]==1)
							$knitting_party=$company_arr[$row[csf('knit_dye_company')]];
						else if($row[csf('knit_dye_source')]==3)
							$knitting_party=$supplier_arr[$row[csf('knit_dye_company')]];
						else
							$knitting_party="&nbsp;";
							$issue_basis=$row[csf('issue_basis')];
							$issue_number=$row[csf('issue_number')];
							$batch_no_color=$batch_color_id_arr[$row[csf('batch_no')]];
							$job_no_mst=''; $wo_po_id='';
							$order_id=explode(",",$row[csf('order_id')]);
							$po_qnty=0;$issue_return=0;$fin_recv_ret_qty=0;$fin_recv_qty=0;
							//echo $knitting_party;
							$yarn_determin_id=$yarn_determin_id_arr[$row[csf('prod_id')]];
							$process_loss=$process_loss_arr[$yarn_determin_id]['process_loss'];
							
							foreach($order_id as $po_id)
							{
								//echo $po_id;
								$po_qnty=$po_quantity_arr[$po_id];
								if($wo_po_id=='') $wo_po_id=$po_number_arr[$po_id];else $wo_po_id .=','.$po_number_arr[$po_id];
								if($job_no_mst=='') $job_no_mst=$job_no_mst_arr[$po_id];else $job_no_mst .=','.array_unique($job_no_mst_arr[$po_id]);
								//$issue_return=$issue_ret_data_qty[$po_id][$row[csf('issue_id')]]['ret_qty'];
								$fin_recv_qty=$finnish_fab_recv_qty[$row[csf('knit_dye_company')]][$po_id][$row[csf('color_id')]]['finish_recv'];
								$fin_recv_reject_qty=$finnish_fab_recv_qty[$row[csf('knit_dye_company')]][$po_id][$row[csf('color_id')]]['reject_qty'];
								$fin_recv_ret_qty=$recv_ret_data_qty[$po_id][$row[csf('color_id')]]['recv_return'];
							}
							$issue_return=$issue_ret_data_qty[$row[csf('issue_id')]]['ret_qty'];
							$booking_no_job=$booking_no_job_arr[$row[csf('booking_no')]];	
							$booking_qty=$booking_data_qty[$row[csf('booking_no')]][$batch_no_color]['req_qty'];
							$tot_balance=($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')]+$fin_recv_ret_qty)-($fin_recv_qty+$issue_return);
							$tot_balance_percent=($tot_balance/($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')]+$fin_recv_ret_qty))*100;
							$process_loss_as_budget=(($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')])-$issue_return)*($process_loss/100);
							$calimable_qty=($tot_balance-$process_loss_as_budget)+$fin_recv_reject_qty;
							
							if (!in_array($row[csf('knit_dye_company')],$party_check_arr) )
							{ 
									?>
										<tr bgcolor="#EFEFEF"><td colspan="17"><b>Party name: <? echo $knitting_party; ?></b></td></tr>
									 <?
								 $party_check_arr[]=$row[csf('knit_dye_company')]; 
							} ?>
									
                        <tr bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
                            <td width="40"><? echo $i; ?></td>
                            <td width="120"><p><? echo $row[csf('booking_no')]//; ?></p></td>
                            <td width="100"><p><? echo $buyer_arr[$row[csf('buyer_id')]];//$row[csf('style_ref')]; ?></p></td>
                            <td width="120">
                            <div style="word-wrap:break-word; width:120px;">
                            <?
							 	echo rtrim($job_no_mst,',');
							 ?>
                             </div>
                             </td>
                            <td width="100">
                         	<div style="word-wrap:break-word; width:100px;">
                            <?  
								echo  rtrim($wo_po_id,',');
							?>
                            </div>
                            </td>
                            <td width="80" align="right"><p><? echo  $po_qnty; ?></p></td>
                            <td width="150"><div style="word-wrap:break-word; width:150px;"><? echo $item_desc_arr[$row[csf('prod_id')]];//$knitting_party; ?></div></td>
                            <td width="100" align="center"><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
                            <td width="100" align="right" title="Grey Issue + Grey Recv Return"><p><? echo number_format($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')],2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($issue_return,2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><?  echo number_format($fin_recv_qty,2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($fin_recv_ret_qty,2,'.',''); ?></p></td>
                            <td width="80" align="right" title="Tot Balance=(Tot Issue=(Grey Issue Qnty+Grey Recv Return)+Fin Recv Rtn Qty)-(Fin Recv Qty+Issue Return)"><p><? echo number_format($tot_balance,2,'.',''); ?></p></td>
                            <td width="60" align="right" title="Tot Balance Percent=(Tot Balance/(Tot Issue=(Grey Issue Qnty+Grey Recv Return Qnty)+Fin Recv Rtn Qty))*100;"><p><? echo number_format($tot_balance_percent,2,'.',''); ?></p></td>
                            <td width="80" align="right" title="Process Loss As Budget=(Tot Issue=(Grey Issue Qnty+Recv Return Qnty))-Issue Return)*(Process Loss/100);"><p><? echo number_format($process_loss_as_budget,2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($fin_recv_reject_qty,2,'.',''); ?></p></td>
                            <td align="right" title="Calimable Qty=(Tot Balance-Process Loss As Budget)+Fin Recv Reject Qty;"><p><? echo number_format($calimable_qty,2,'.',''); ?></p></td>
                        </tr>
                    <?
                      	$total_po_qty+=$po_qnty;
						$total_grey_issue_return_qty+=$issue_return;
						$total_fin_recv_qty+=$fin_recv_qty;
						$total_fin_recv_ret_qty+=$fin_recv_ret_qty;
					    $total_issue_qty+=$row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')];
						$total_process_loss_budget+=$process_loss_as_budget;
						$total_balance+=$tot_balance;
						$total_fin_recv_reject_qty+=$fin_recv_reject_qty;
						$total_calimable_qty+=$calimable_qty;
						$i++;
							
						} 
						?>
                     </table>
                      <table width="1550" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all" > 
                       <tr>
                            <td width="40">&nbsp;</th>
                            <td width="120">&nbsp;</th>  
                            <td width="100">&nbsp;</th>
                            <td width="120">&nbsp;</th>
                            <td width="100">Total</th>
                            <td width="80" id="value_tot_po"><? echo number_format($total_po_qty,2); ?></th>
                            <td width="150" align="right"><? //echo number_format($tot_opening,2);  ?></td>
                            <td width="100" align="right"><? //echo number_format($total_issue_qty,2);  ?></td>
                            <td width="100" align="right" id="value_tot_issue"><? echo number_format($total_issue_qty,2);  ?>
                            </td>
                            <td width="80" align="right" id="value_tot_grey_return"><? echo number_format($total_grey_issue_return_qty,2);  ?></td>
                            <td width="80" align="right" id="value_total_receive"><? echo number_format($total_fin_recv_qty,2);  ?></td>
                            <td width="80" align="right" id="value_tot_recv_ret"><? echo number_format($total_fin_recv_ret_qty,2);  ?></td>
                            <td width="80" align="right" id="value_tot_balance"><? echo number_format($total_balance,2);  ?></td>              
                            <td width="60" align="right"><? //echo number_format($tot_transfer_out,2);  ?></td>  
                            <td width="80" align="right" id="value_tot_process_budget"><? echo number_format($total_process_loss_budget,2);  ?></td> 
                            <td width="80" align="right" id="value_tot_recv_reject"><? echo number_format($total_fin_recv_reject_qty,2);  ?></td>         
                            <td align="right" id="value_tot_claimable"><? echo number_format($total_calimable_qty,2);  ?></td>
                      </tr>
                  </table>  
                        <?
          // } // Color Wise end
		  
                    ?>
            </div>
            </div>
        </fieldset> 
          
	<?
	} //Color Wise End
	if($report_basis==2)
	
	{
	ob_start();
		
	?>
        <fieldset style="width:1750px">
           <div style="width:1743px; max-height:350px;">  
            <table width="1740" cellpadding="0" cellspacing="0" id="caption"><!-- style="visibility:hidden; border:none"-->
                <tr>
                   <td align="center" width="100%" colspan="18" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
                </tr> 
                <tr>  
                   <td align="center" width="100%" colspan="18" style="font-size:16px"><strong><? echo $report_title; ?> </strong></td>
                </tr>  
                <tr> 
                 
                   <td align="center" width="100%" colspan="18" style="font-size:16px"><strong><? echo "From ".change_date_format(str_replace("'","",$txt_date_from))." To ".change_date_format(str_replace("'","",$txt_date_to)); ?></strong></td>
                </tr>
                <tr>
                 <td align="left"  colspan="18">
                 <strong> Transaction Ref. Wise </strong>
                  </td>
                </tr>
            </table>
            <br />
            <table width="1740" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">
                <thead>
                    <th width="40">SL</th> 
                    <th width="80">Date</th>   
                    <th width="110">Transaction Ref.</th>
                    <th width="110">Recv Challan No.</th>  
                    <th width="110">Issue Challan No.</th>
                    
                    <th width="120">Booking No </th> 
                    <th width="100">Buyer </th> 
                    <th width="120">Job No</th>  
                    <th width="100">Order  No</th> 
                    <th width="80">Order Qty</th>
                    <th width="150">Fabric Des. </th> 
                    <th width="100">Fabric Color</th> 
                    <th width="100">Grey Issued</th>
                    <th width="80">Grey Returned</th>
                    <th width="80">Fin. Fabric Recv.</th>
                    <th width="80">Fin. Recv. Returned</th>
                    <th width="80">Balance </th>
                    <th width="">Balance  %</th>
                   
                </thead>
            </table>
            <div style="width:1760px; overflow-y: scroll; max-height:380px;" id="scroll_body">
             <table width="1740" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table" id="table_body"> 
				<?
					$issue_ret_data_qty=array();$finnish_fab_recv_qty=array();$recv_ret_data_qty=array();$recv_challan_no=array();
					
					 $sql_issue=("select a.issue_id as issue_id, a.challan_no,
						sum(case when a.entry_form in(51) and a.item_category=13  then b.cons_quantity end) as issue_return
						 from inv_receive_master a,  inv_transaction b where a.id=b.mst_id   and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.issue_id,a.challan_no");
						$result_data=sql_select($sql_issue);
						foreach($result_data as $row)
						{
							 $issue_ret_data_qty[$row[csf('issue_id')]]['ret_qty']=$row[csf('issue_return')];
						}
						
					 $sql_recv_trans=("select a.knitting_company,a.challan_no,c.po_breakdown_id,c.color_id,
					
						sum(case when a.entry_form in(37) and a.item_category=2  then c.quantity end) as finish_recv,
						sum(case when a.entry_form in(37) and a.item_category=2  then c.returnable_qnty end) as reject_qty
						 from inv_receive_master a,  inv_transaction b,order_wise_pro_details c where a.id=b.mst_id and c.trans_id=b.id   and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.knitting_company,c.po_breakdown_id,c.color_id,a.challan_no");
						$result_trans=sql_select($sql_recv_trans);
						foreach($result_trans as $row)
						{
							 //$issue_ret_data_qty[$row[csf('po_breakdown_id')]][$row[csf('challan_no')]]['ret_qty']=$row[csf('issue_return')];
							 $finnish_fab_recv_qty[$row[csf('knitting_company')]][$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['finish_recv']=$row[csf('finish_recv')];
							 $finnish_fab_recv_qty[$row[csf('knitting_company')]][$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['reject_qty']=$row[csf('reject_qty')];
							 $recv_challan_no[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['challan_no']=$row[csf('challan_no')];	
						}
						$sql_fin_recv_ret=("select a.challan_no,c.po_breakdown_id,c.color_id,a.received_mrr_no,
						sum(case when a.entry_form in(46) and a.item_category=2  then c.quantity end) as recv_return
						 from inv_issue_master a,  inv_transaction b,order_wise_pro_details c where a.id=b.mst_id and c.trans_id=b.id  and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by c.color_id,a.challan_no,c.po_breakdown_id,a.received_mrr_no");
						$result_data=sql_select($sql_fin_recv_ret);
						foreach($result_data as $row)
						{
							 $recv_ret_data_qty[$row[csf('po_breakdown_id')]][$row[csf('color_id')]]['recv_return']=$row[csf('recv_return')];	
						}
						
						$process_loss_arr=array();
				 		$sql_booking_sam=("select a.id,
						sum(case when b.process_id not in(1,2,4,30,101,120,121,122,123,124,125,130,131,134)  then b.process_loss end) as process_loss 
						from  lib_yarn_count_determina_mst a, conversion_process_loss b where a.id=b.mst_id  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id");
						$booking_data_sam=sql_select($sql_booking_sam);
						foreach($booking_data_sam as $row)
						{
							 $process_loss_arr[$row[csf('id')]]['process_loss']=$row[csf('process_loss')];	
						}
       
					 $sql_data=("select  a.id as issue_id,a.buyer_id,a.booking_no,a.challan_no,a.buyer_job_no,a.received_mrr_no,a.issue_date,a.issue_number,a.issue_number_prefix_num,b.prod_id,b.color_id,a.issue_basis,a.knit_dye_source,a.knit_dye_company,a.order_id,
						sum(case when a.entry_form in (16) and a.item_category=13 then b.issue_qnty end) as grey_issue_qnty,
						sum(case when a.entry_form=45 and a.item_category=13  then b.issue_qnty end) as recv_return_qnty
						from inv_issue_master a, inv_grey_fabric_issue_dtls b where a.id=b.mst_id and a.company_id=$cbo_company_name  and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.issue_basis in(1,3,2) $dyeing_source_cond $dyeing_company_cond $buyer_cond $date_cond $booking_no_cond $po_style_ref_cond group by b.color_id,a.order_id,a.id,b.prod_id,a.issue_number_prefix_num,a.challan_no,a.issue_date,a.buyer_id,a.booking_no,a.buyer_job_no,a.issue_number,a.issue_basis,a.knit_dye_source,a.knit_dye_company,a.received_mrr_no order by a.knit_dye_company");
					$dataArray=sql_select($sql_data);
					$i=1; $k=1; $party_check_arr=array();$total_issue_qty=0;$total_po_qty=0;$total_grey_issue_return_qty=0;$total_fin_recv_qty=0;$total_fin_recv_ret_qty=0;$total_balance=0;$total_process_loss_budget=0;$total_calimable_qty=0;$total_fin_recv_reject_qty=0;
                   
                    foreach($dataArray as $row)
                    {
                        if ($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
						if($row[csf('knit_dye_source')]==1)
							$knitting_party=$company_arr[$row[csf('knit_dye_company')]];
						else if($row[csf('knit_dye_source')]==3)
							$knitting_party=$supplier_arr[$row[csf('knit_dye_company')]];
						else
							$knitting_party="&nbsp;";
							$issue_basis=$row[csf('issue_basis')];
							$issue_number=$row[csf('issue_number')];
							$batch_no_color=$batch_color_id_arr[$row[csf('batch_no')]];
							$job_no_mst=''; $wo_po_id='';$po_recv_challan_no='';
							$order_id=explode(",",$row[csf('order_id')]);
							$po_qnty=0;$issue_return=0;$fin_recv_ret_qty=0;$fin_recv_qty=0;
							//echo $knitting_party;
							$yarn_determin_id=$yarn_determin_id_arr[$row[csf('prod_id')]];
							$process_loss=$process_loss_arr[$yarn_determin_id]['process_loss'];
							
							foreach($order_id as $po_id)
							{
								//echo $po_id;
								$po_qnty=$po_quantity_arr[$po_id];
								if($wo_po_id=='') $wo_po_id=$po_number_arr[$po_id];else $wo_po_id .=','.$po_number_arr[$po_id];
								if($job_no_mst=='') $job_no_mst=$job_no_mst_arr[$po_id];else $job_no_mst .=','.array_unique($job_no_mst_arr[$po_id]);
								if($po_recv_challan_no=='') $po_recv_challan_no=$recv_challan_no[$po_id][$row[csf('color_id')]]['challan_no'];else $po_recv_challan_no .=','.$recv_challan_no[$po_id][$row[csf('color_id')]]['challan_no'];
								// $recv_challan_no=$recv_challan_no[$po_id][$row[csf('color_id')]]['challan_no'];
								$fin_recv_qty=$finnish_fab_recv_qty[$row[csf('knit_dye_company')]][$po_id][$row[csf('color_id')]]['finish_recv'];
								$fin_recv_reject_qty=$finnish_fab_recv_qty[$row[csf('knit_dye_company')]][$po_id][$row[csf('color_id')]]['reject_qty'];
								$fin_recv_ret_qty=$recv_ret_data_qty[$po_id][$row[csf('color_id')]]['recv_return'];
							}
							$issue_return=$issue_ret_data_qty[$row[csf('issue_id')]]['ret_qty'];
							
							$booking_no_job=$booking_no_job_arr[$row[csf('booking_no')]];	
							$booking_qty=$booking_data_qty[$row[csf('booking_no')]][$batch_no_color]['req_qty'];
							$tot_balance=($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')]+$fin_recv_ret_qty)-($fin_recv_qty+$issue_return);
							$tot_balance_percent=($tot_balance/($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')]+$fin_recv_ret_qty))*100;
							$process_loss_as_budget=(($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')])-$issue_return)*($process_loss/100);
							$calimable_qty=($tot_balance-$process_loss_as_budget)+$fin_recv_reject_qty;
							
							if (!in_array($row[csf('knit_dye_company')],$party_check_arr) )
							{ 
									?>
										<tr bgcolor="#EFEFEF"><td colspan="18"><b>Party name: <? echo $knitting_party; ?></b></td></tr>
									 <?
								 $party_check_arr[]=$row[csf('knit_dye_company')]; 
							} ?>
									
                        <tr bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr<? echo $i;?>','<? echo $bgcolor;?>')" id="tr<? echo $i;?>">
                            <td width="40"><? echo $i; ?></td>
                            <td width="80"><p><? echo change_date_format($row[csf('issue_date')]);//; ?></p></td>
                            <td width="110"><p><? echo $row[csf('issue_number')]//; ?></p></td>
                            <td width="110"><p><? echo $po_recv_challan_no; ?></p></td>
                            <td width="110"><p><? echo $row[csf('challan_no')]//; ?></p></td>
                                    
                            <td width="120"><p><? echo $row[csf('booking_no')]//; ?></p></td>
                            <td width="100"><p><? echo $buyer_arr[$row[csf('buyer_id')]];//$row[csf('style_ref')]; ?></p></td>
                            <td width="120">
                            <div style="word-wrap:break-word; width:120px;">
                            <?
								 echo rtrim($job_no_mst,',');
							 ?>
                             </div>
                             </td>
                            <td width="100">
                         	<div style="word-wrap:break-word; width:100px;">
                            <?  
								echo  rtrim($wo_po_id,',');
							?>
                            </div>
                            </td>
                            <td width="80" align="right"><p><? echo  $po_qnty; ?></p></td>
                            <td width="150"><div style="word-wrap:break-word; width:150px;"><? echo $item_desc_arr[$row[csf('prod_id')]];//$knitting_party; ?></div></td>
                            <td width="100" align="center"><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
                            <td width="100" align="right" title="Grey Issue+Grey Recv Return"><p><? echo number_format($row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')],2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($issue_return,2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><?  echo number_format($fin_recv_qty,2,'.',''); ?></p></td>
                            <td width="80" align="right"><p><? echo number_format($fin_recv_ret_qty,2,'.',''); ?></p></td>
                            <td width="80" align="right" title="Tot Balance=(Grey Issue Qty+ Grey Recv Rtn Qnty+Fin Recv Rtn Qty)-(Fin Recv Qty+Issue Return)"><p><? echo number_format($tot_balance,2,'.',''); ?></p></td>
                            <td width="" align="right" title="Tot Balance Percent=(Tot Balance/(Grey Issue Qnty+Recv Return Qnty+Fin Recv Rtn Qty))*100"><p><? echo number_format($tot_balance_percent,2,'.',''); ?></p></td>
                            
                        </tr>
                    <?
                      	$total_po_qty+=$po_qnty;
						$total_grey_issue_return_qty+=$issue_return;
						$total_fin_recv_qty+=$fin_recv_qty;
						$total_fin_recv_ret_qty+=$fin_recv_ret_qty;
					    $total_issue_qty+=$row[csf('grey_issue_qnty')]+$row[csf('recv_return_qnty')];
						$total_process_loss_budget+=$process_loss_as_budget;
						$total_balance+=$tot_balance;
						$total_fin_recv_reject_qty+=$fin_recv_reject_qty;
						$total_calimable_qty+=$calimable_qty;
						$i++;
							
						} 
						?>
                     </table>
                      <table width="1740" border="1" cellpadding="0" cellspacing="0" class="tbl_bottom" rules="all" > 
                       <tr>
                            <td width="40">&nbsp;</th>
                            <td width="80">&nbsp;</th>
                            <td width="110">&nbsp;</th>
                            <td width="110">&nbsp;</th>
                            <td width="110">&nbsp;</th>
                            
                            <td width="120">&nbsp;</th>  
                            <td width="100">&nbsp;</th>
                            <td width="120">&nbsp;</th>
                            <td width="100">Total</th>
                            <td width="80" id="value_tot_po"><? echo number_format($total_po_qty,2); ?></th>
                            <td width="150" align="right"><? //echo number_format($tot_opening,2);  ?></td>
                            <td width="100" align="right"><? //echo number_format($total_issue_qty,2);  ?></td>
                            <td width="100" align="right" id="value_tot_issue"><? echo number_format($total_issue_qty,2);  ?>
                            </td>
                            <td width="80" align="right" id="value_tot_grey_return"><? echo number_format($total_grey_issue_return_qty,2);  ?></td>
                            <td width="80" align="right" id="value_total_receive"><? echo number_format($total_fin_recv_qty,2);  ?></td>
                            <td width="80" align="right" id="value_tot_recv_ret"><? echo number_format($total_fin_recv_ret_qty,2);  ?></td>
                            <td width="80" align="right" id="value_tot_balance"><? echo number_format($total_balance,2);  ?></td>              
                            <td width="" align="right"><? //echo number_format($tot_transfer_out,2);  ?></td>  
                           
                      </tr>
                  </table>  
            </div>
            </div>
        </fieldset> 
          
	<?
	} //Transfer Ref End
	foreach (glob("$user_id*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$name=time();
	$filename=$user_id."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');
	$is_created = fwrite($create_new_doc,ob_get_contents());
	$filename=$user_id."_".$name.".xls";
	echo "$total_data####$filename####$reportType";
	
	exit();
}
	
?>
