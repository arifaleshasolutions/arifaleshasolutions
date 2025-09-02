<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");
require_once('../../../includes/common.php');
$user_id=$_SESSION['logic_erp']['user_id'];
$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 120, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90))  $buyer_cond order by buyer_name","id,buyer_name", 1, "- All Buyer -", $selected, "" );     	 
	exit();
}

$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
$color_library=return_library_array( "select id,color_name from lib_color", "id", "color_name"  );
$order_library=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number"  );
if($db_type==0) $field_concat="concat(machine_no,'-',brand) as machine_name"; 
else if($db_type==2) $field_concat="machine_no || '-' || brand as machine_name";
$machine_arr=return_library_array( "select id,$field_concat from  lib_machine_name",'id','machine_name');

//--------------------------------------------------------------------------------------------------------------------
if($action=="job_no_popup")
{
	echo load_html_head_contents("Job Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	//echo $cbo_year_id.'aziz';
	?>
	<script>
	
		function js_set_value(str)
		{
			var splitData = str.split("_");
			//alert (splitData[1]);
			$("#hide_job_id").val(splitData[0]); 
			$("#hide_job_no").val(splitData[1]); 
			parent.emailwindow.hide();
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
                    <th><input type="reset" name="button" class="formbutton" value="Reset" style="width:100px;" onClick="reset_form('styleRef_form','search_div','','','','');"></th> 					<input type="hidden" name="hide_job_id" id="hide_job_id" value="" />
                    <input type="hidden" name="hide_job_no" id="hide_job_no" value="" />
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
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+'<? echo $cbo_year_id; ?>', 'create_job_no_search_list_view', 'search_div', 'batch_progress_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    </td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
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
	//echo $month_id;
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
	if($search_by==2) $search_field="style_ref_no"; else $search_field="job_no";
	//$year="year(insert_date)";
	if($db_type==0) $year_field="YEAR(insert_date) as year"; 
	else if($db_type==2) $year_field="to_char(insert_date,'YYYY') as year";
	else $year_field="";
	if($db_type==0)
	{
	if($year_id!=0) $year_cond=" and year(insert_date)=$year_id"; else $year_cond="";	
	}
	else if($db_type==2)
	{
	$year_field_con=" and to_char(insert_date,'YYYY')";
	if($year_id!=0) $year_cond="$year_field_con=$year_id"; else $year_cond="";	
	}
	//if($month_id!=0) $month_cond=" and month(insert_date)=$month_id"; else $month_cond="";
	$arr=array (0=>$company_arr,1=>$buyer_arr);
	$sql= "select id, job_no, job_no_prefix_num, company_name, buyer_name, style_ref_no, $year_field from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $year_cond  order by job_no";
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Job No,Year,Style Ref. No", "120,130,80,60","600","240",0, $sql , "js_set_value", "id,job_no_prefix_num", "", 1, "company_name,buyer_name,0,0,0", $arr , "company_name,buyer_name,job_no_prefix_num,year,style_ref_no", "",'','0,0,0,0,0','') ;
	exit(); 
} // Job Search end
if($action=="order_no_search_popup")
{
	echo load_html_head_contents("Order No Info", "../../../", 1, 1,'','','');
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
				name += selected_name[i] + '*';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_order_id').val( id );
			$('#hide_order_no').val( name );
		}
    </script>
</head>
<body>
<div align="center">
	<form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:780px;">
            <table width="770" cellspacing="0" cellpadding="0" border="1" rules="all" align="center" class="rpt_table" id="tbl_list">
            	<thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="170">Please Enter Order No</th>
                    <th>Shipment Date</th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset"  style="width:100px;"></th> 
                    <input type="hidden" name="hide_order_no" id="hide_order_no" value="" />
                    <input type="hidden" name="hide_order_id" id="hide_order_id" value="" />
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
                       		$search_by_arr=array(1=>"Order No",2=>"Style Ref",3=>"Job No");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";							
							echo create_drop_down( "cbo_search_by", 110, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                        </td>     
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 
                        <td align="center">
                            <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
                            <input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
                        </td>	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+document.getElementById('txt_date_from').value+'**'+document.getElementById('txt_date_to').value, 'create_order_no_search_list_view', 'search_div', 'batch_progress_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    	</td>
                    </tr>
                    <tr>
                        <td colspan="5" height="20" valign="middle"><? echo load_month_buttons(1); ?></td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
}
if($action=="create_order_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	//echo $data[1];
	if($data[1]==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and a.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and a.buyer_name=$data[1]";
	}
	$search_by=$data[2];
	$search_string="%".trim($data[3])."%";
	if($search_by==1) 
		$search_field="b.po_number"; 
	else if($search_by==2) 
		$search_field="a.style_ref_no"; 	
	else 
		$search_field="a.job_no";
	$start_date =trim($data[4]);
	$end_date =trim($data[5]);	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and b.pub_shipment_date between '".change_date_format($start_date,"yyyy-mm-dd", "-")."' and '".change_date_format($end_date,"yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and b.pub_shipment_date between '".change_date_format($start_date,'','',1)."' and '".change_date_format($end_date,'','',1)."'";	
		}
	}
	else
	{
		$date_cond="";
	}
	if($db_type==0) $year_field="YEAR(a.insert_date) as year,"; 
	else if($db_type==2) $year_field="to_char(a.insert_date,'YYYY') as year,";
	$arr=array(0=>$company_arr,1=>$buyer_arr);
	$sql= "select b.id, $year_field a.job_no, a.job_no_prefix_num, a.company_name, a.buyer_name, a.style_ref_no, b.po_number, b.pub_shipment_date from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $date_cond order by b.id, b.pub_shipment_date";
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Year,Job No,Style Ref. No, Po No, Shipment Date", "80,130,50,60,130,130","760","220",0, $sql , "js_set_value", "id,po_number", "", 1, "company_name,buyer_name,0,0,0,0,0", $arr , "company_name,buyer_name,year,job_no_prefix_num,style_ref_no,po_number,pub_shipment_date", "",'','0,0,0,0,0,0,3','',1) ;
   exit(); 
}//Order Search End
if($action=="batch_no_search_popup")
{
	echo load_html_head_contents("Batch No Info", "../../../", 1, 1,'','','');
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
			//alert(str);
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
				name += selected_name[i] + '*';
			}
			
			id = id.substr( 0, id.length - 1 );
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_order_id').val( id );
			$('#hide_order_no').val( name );
		}
    </script>
</head>
<body>
<div align="center">
	<form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:760px;">
            <table width="750" cellspacing="0" cellpadding="0" border="1" rules="all" align="center" class="rpt_table">
            	<thead>
                  
                    <th>Batch No </th>
                    <th>Batch Date</th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset"  style="width:100px;"></th> 
                    <input type="hidden" name="hide_order_no" id="hide_order_no" value="" />
                    <input type="text" name="hide_order_id" id="hide_order_id" value="" />
                </thead>
                <tbody>
                	<tr>
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 
                        <td align="center">
                            <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px" readonly>To
                            <input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px" readonly>
                        </td>	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('txt_search_common').value+'**'+document.getElementById('txt_date_from').value+'**'+document.getElementById('txt_date_to').value, 'create_batch_no_search_list_view', 'search_div', 'batch_progress_report_controller', 'setFilterGrid(\'tbl_list\',-1)');" style="width:100px;" />
                    	</td>
                    </tr>
                    <tr>
                        <td colspan="5" height="20" valign="middle"><? echo load_month_buttons(1); ?></td>
                    </tr>
            	</tbody>
           	</table>
            <div style="margin-top:15px" id="search_div"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
}
if($action=="create_batch_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	//echo $data[1];
	
	$batch_no=$data[1];
	$search_string="%".trim($data[3])."%";
	//if($batch_no=='') $search_field="b.po_number";  else  $search_field="b.po_number";
	if ($batch_no=="") $batch_no_cond=""; else $batch_no_cond=" and a.batch_no in ('$batch_no') "; 
		
	
	$start_date =trim($data[2]);
	$end_date =trim($data[3]);	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and a.batch_date between '".change_date_format($start_date,"yyyy-mm-dd", "-")."' and '".change_date_format($end_date,"yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and a.batch_date between '".change_date_format($start_date,'','',1)."' and '".change_date_format($end_date,'','',1)."'";	
		}
	}
	else
	{
		$date_cond="";
	}
	//if($db_type==0) $year_field="YEAR(a.insert_date) as year,"; 
	//else if($db_type==2) $year_field="to_char(a.insert_date,'YYYY') as year,";
	
	$sql="select a.id,a.batch_no,a.batch_for,a.booking_no,a.color_id,a.batch_weight from pro_batch_create_mst a where a.company_id=$company_id and a.is_deleted=0 and a.status_active=1 $date_cond $batch_no_cond";	
$arr=array(1=>$color_library,3=>$batch_for);
	echo  create_list_view("tbl_list", "Batch no,Color,Booking no, Batch for,Batch weight ", "150,100,150,100,70","700","350",0, $sql, "js_set_value", "id,batch_no", "", 1, "0,color_id,0,batch_for,0", $arr , "batch_no,color_id,booking_no,batch_for,batch_weight", "",'','0','',1) ;
	exit();
}//Batch Search End
$tmplte=explode("**",$data);
if ($tmplte[0]=="viewtemplate") $template=$tmplte[1]; else $template=$lib_report_template_array[$_SESSION['menu_id']]['0'];
if ($template=="") $template=1;

if($action=="report_generate")
{
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	$company_name= str_replace("'","",$cbo_company_name);
	$job_no=str_replace("'","",$txt_job_no);
	$batch_no=str_replace("'","",$txt_batch_no);
	$buyer_name= str_replace("'","",$cbo_buyer_name);
	$cbo_year= str_replace("'","",$cbo_year);
	//echo $program_no;
	$cbo_search_date= str_replace("'","",$cbo_search_date);
	$order_no = str_replace("'","",$txt_order_no);
	if(str_replace("'","",$cbo_buyer_name)==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and a.buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and a.buyer_name in (".str_replace("'","",$buyer_name).")";
	}
	if(str_replace("'","",$txt_date_from)!="" && str_replace("'","",$txt_date_to)!="")
	{
		if($cbo_search_date==1)
		{
		 if($db_type==0)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
			}
			else if($db_type==2)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
			}
				$date_cond=" and a.batch_date between '$start_date' and '$end_date'";
				$date_cond_dyeing=" and c.batch_date between '$start_date' and '$end_date'";
		}
		else
		{
		  if($db_type==0)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"yyyy-mm-dd","");
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"yyyy-mm-dd","");
			}
			else if($db_type==2)
			{
				$start_date=change_date_format(str_replace("'","",$txt_date_from),"","",1);
				$end_date=change_date_format(str_replace("'","",$txt_date_to),"","",1);
			}
				$date_cond=" and c.process_end_date between '$start_date' and '$end_date'";
				$date_cond_dyeing=" and a.process_end_date between '$start_date' and '$end_date'";
		}
	
	}
	if($db_type==0)
	{
	//$year_field_by="and YEAR(a.insert_date)"; 
	$year_field="SUBSTRING_INDEX(a.insert_date, '-', 1) as year"; 
		if($cbo_year!=0) $year_cond=" and year(a.insert_date)=$cbo_year"; else $year_cond="";
	}
	else if($db_type==2)
	{
	//$year_field_by=" and to_char(a.insert_date,'YYYY')";
	$year_field="to_char(a.insert_date,'YYYY') as year";
	if($cbo_year!=0) $year_cond=" and to_char(a.insert_date,'YYYY')=$cbo_year"; else $year_cond="";	
	}
	//echo $year_cond;
	//if(trim($cbo_year)!=0) $year_cond=" $year_field_by=$cbo_year"; else $year_cond="";
	$job_no=str_replace("'","",$txt_job_no);
	if ($job_no=="") $job_no_cond=""; else $job_no_cond=" and a.job_no_prefix_num in ('$job_no') ";
	if ($batch_no=="") $batch_no_cond=""; else $batch_no_cond=" and a.batch_no in ('$batch_no') ";
	if($order_no=="")
		{
			$po_cond="";
		}
		else
		{
			if(str_replace("'","",$hide_order_id)!="")
			{
				$po_id=str_replace("'","",$hide_order_id);
				$po_cond="and b.id in(".$po_id.")";
			}
			else
			{
				$po_number=trim($order_no)."%";
				$po_cond="and b.po_number like '$po_number'";
			}
		}
	$poDataArray=sql_select("select b.id,b.pub_shipment_date,$year_field, b.po_number,a.buyer_name,a.job_no_prefix_num,a.style_ref_no as style from  wo_po_break_down b,wo_po_details_master a where  a.job_no=b.job_no_mst and a.company_name=$company_name and b.status_active=1 and b.is_deleted=0  $buyer_id_cond $po_cond $job_no_cond $year_cond");// and a.season like '$txt_season'
		//$po_array=array(); 
		$all_po_id='';
		$job_array=array(); $all_job_id='';
		//$buyer_array=array();$all_buyer_id='';
		foreach($poDataArray as $row)
		{
		//$po_array[$row[csf('id')]]=$row[csf('po_number')];
		$job_array[$row[csf('id')]]['buyer']=$row[csf('buyer_name')];
		$job_array[$row[csf('id')]]['job']=$row[csf('job_no_prefix_num')];
		$job_array[$row[csf('id')]]['po']=$row[csf('po_number')];
		if($all_po_id=="") $all_po_id=$row[csf('id')]; else $all_po_id.=",".$row[csf('id')]; //echo $all_po_id;
		}//echo $all_po_id;
	$heat_setting_arr=array();
	$sql_batch_h=sql_select("select a.batch_id,sum(CASE WHEN a.entry_form=32 THEN b.batch_qty ELSE 0 END) AS heat_qty,a.machine_id  from  pro_fab_subprocess a,pro_fab_subprocess_dtls b where a.id=b.mst_id and a.entry_form in(32,30) and a.company_id=$company_name and a.status_active=1 and a.is_deleted=0 and a.batch_id>0  group by a.batch_id,a.machine_id");
	foreach($sql_batch_h as $row_h)
	{
		$heat_setting_arr[$row_h[csf('batch_id')]]['qty']=$row_h[csf('heat_qty')];
		//$heat_setting_arr[$row_h[csf('batch_id')]]['machine']=$row_h[csf('machine_id')];
	} //var_dump($heat_setting_arr);
	$slitting_arr=array();$stentering_arr=array();$drying_arr=array();$special_arr=array();
	$sql_slitting=sql_select("select a.batch_id,sum(b.batch_qty) AS slitting_qty,a.machine_id  from  pro_fab_subprocess a,pro_fab_subprocess_dtls b where a.id=b.mst_id and a.entry_form in(30) and a.company_id=$company_name and a.status_active=1 and a.is_deleted=0 and a.batch_id>0  group by a.batch_id,a.machine_id");
	foreach($sql_slitting as $row_s)
	{
	$slitting_arr[$row_s[csf('batch_id')]]['slitting']=$row_s[csf('slitting_qty')];
	}
	$sql_stenter=sql_select("select a.batch_id,sum(b.batch_qty) AS stentering_qty  from  pro_fab_subprocess a,pro_fab_subprocess_dtls b where a.id=b.mst_id and a.entry_form in(48) and a.company_id=$company_name and a.status_active=1 and a.is_deleted=0 and a.batch_id>0  group by a.batch_id");
	foreach($sql_stenter as $row_st)
	{
		$stentering_arr[$row_st[csf('batch_id')]]['stentering']=$row_st[csf('stentering_qty')];
	}
	$sql_drying=sql_select("select a.batch_id,sum(b.batch_qty) AS drying_qty from  pro_fab_subprocess a,pro_fab_subprocess_dtls b where a.id=b.mst_id and a.entry_form in(31) and a.company_id=$company_name and a.status_active=1 and a.is_deleted=0 and a.batch_id>0  group by a.batch_id");
	foreach($sql_drying as $row_d)
	{
		$drying_arr[$row_d[csf('batch_id')]]['drying']=$row_d[csf('drying_qty')];
	}
	$sql_special=sql_select("select a.batch_id,sum(b.batch_qty) AS special_qty from  pro_fab_subprocess a,pro_fab_subprocess_dtls b where a.id=b.mst_id and a.entry_form in(34) and a.company_id=$company_name and a.status_active=1 and a.is_deleted=0 and a.batch_id>0  group by a.batch_id");
	foreach($sql_special as $row_sp)
	{
		$special_arr[$row_sp[csf('batch_id')]]['special']=$row_sp[csf('special_qty')];
	}
	if($db_type==0) $group_cond_batch="group_concat( distinct a.result) AS result";
	if($db_type==2) $group_cond_batch="listagg(a.result ,',') within group (order by a.result) AS result";
	
	$loading_data_arr=array();
	if($cbo_search_date==1)
	{
	
		$load_data=sql_select("select c.id, sum(CASE WHEN a.load_unload_id=1 THEN c.batch_weight ELSE 0 END) AS deying_load_qty,sum(CASE WHEN a.load_unload_id=2 THEN c.batch_weight ELSE 0 END) AS deying_unload_qty from pro_fab_subprocess a,pro_batch_create_mst c where  a.batch_id=c.id and a.load_unload_id in(1,2) and a.entry_form in(35) and c.company_id=$company_name $date_cond_dyeing and a.status_active=1 and a.is_deleted=0 group by c.id ");	
	}
	else
	{
		$load_data=sql_select("select c.id, sum(CASE WHEN a.load_unload_id=1 THEN c.batch_weight ELSE 0 END) AS deying_load_qty,sum(CASE WHEN a.load_unload_id=2 THEN c.batch_weight ELSE 0 END) AS deying_unload_qty from pro_fab_subprocess a,pro_batch_create_mst c where  a.batch_id=c.id and a.load_unload_id in(1,2) and a.entry_form in(35) and c.company_id=$company_name $date_cond_dyeing and a.status_active=1 and a.is_deleted=0 group by c.id ");	
	}
	
	
	foreach($load_data as $row_dyeing)// for Loading time
	{
		$loading_data_arr[$row_dyeing[csf('id')]]['load']=$row_dyeing[csf('deying_load_qty')];
		$loading_data_arr[$row_dyeing[csf('id')]]['unload']=$row_dyeing[csf('deying_unload_qty')];
	}
	
	$unloading_data=array();
	$load_data=sql_select("select a.batch_id,a.result,a.machine_id,a.remarks from pro_fab_subprocess a where  a.load_unload_id in(2) and a.entry_form in(35) and a.company_id=$company_name  and a.status_active=1 and a.is_deleted=0  group by a.batch_id,a.result,a.machine_id,a.remarks ");
	foreach($load_data as $row_dyeing)// for Loading time
	{
	$unloading_data[$row_dyeing[csf('batch_id')]]['result']=$row_dyeing[csf('result')];
	$unloading_data[$row_dyeing[csf('batch_id')]]['machine']=$row_dyeing[csf('machine_id')];
	$unloading_data[$row_dyeing[csf('batch_id')]]['remarks']=$row_dyeing[csf('remarks')];
	}
	$finish_data_arr=array();
	 $sql_dtls=sql_select("select b.batch_id,sum(b.receive_qnty) as finish_qty	from  inv_receive_master a,pro_finish_fabric_rcv_dtls b,order_wise_pro_details c where a.company_id=$company_name  and a.id=b.mst_id and c.trans_id=b.trans_id and b.id=c.dtls_id and a.entry_form=7 and c.entry_form=7  and a.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.batch_id");
	foreach($sql_dtls as $row_fin)// for Finish Production
	{
		$finish_data_arr[$row_fin[csf('batch_id')]]['finish_qty']=$row_fin[csf('finish_qty')];
		//$finish_data_arr[$row_fin[csf('batch_id')]]['batch_status']=$row_fin[csf('batch_status')];
	}
	$finish_data_status=array();
	$sql_dtls_status=sql_select("select b.batch_id,a.recv_number as recv_number,b.batch_status as batch_status	from  inv_receive_master a,pro_finish_fabric_rcv_dtls b where a.company_id=$company_name  and a.id=b.mst_id and a.entry_form=7 and a.item_category=2 and  a.status_active=1 and a.is_deleted=0  order by b.id ");
	foreach($sql_dtls_status as $row_st)
	{
		$finish_data_status[$row_st[csf('batch_id')]]['batch_status']=$row_st[csf('batch_status')];
	}
	$delivery_data_arr=array();
	$sql_dtls=sql_select("select b.program_no as batch_id,sum(b.current_delivery) as delivery_qty from pro_grey_prod_delivery_mst a,pro_grey_prod_delivery_dtls b where a.company_id=$company_name  and a.id=b.mst_id and a.entry_form=54 and a.status_active=1 and a.is_deleted=0 group by b.program_no");
	foreach($sql_dtls as $row_del)// for Loading time
	{
		$delivery_data_arr[$row_del[csf('batch_id')]]['delivery']=$row_del[csf('delivery_qty')];
	}
	//var_dump($finish_data_arr);die;
	
	ob_start();
	?>
<div>
<fieldset style="width:2260px;">
<table width="2260" cellspacing="0" cellpadding="0" border="0" rules="all" >
    <tr class="form_caption">
        <td colspan="28" align="center" style="border:none;font-size:16px; font-weight:bold"> <? echo $report_title; ?></td>
    </tr>
    <tr class="form_caption">
        <td colspan="28" align="center"><? echo $company_library[$company_name]; ?><br>
        </b>
        <?
      //  echo  change_date_format($start_date).' '.To.' '.change_date_format($end_date);
		echo  ($start_date == '0000-00-00' || $start_date == '' ? '' : change_date_format($start_date)).' To ';echo  ($end_date == '0000-00-00' || $end_date == '' ? '' : change_date_format($end_date));
        ?> </b>
        </td>
    </tr>
</table>
<table cellspacing="0" cellpadding="0" border="1" rules="all" width="2260" class="rpt_table" >
<thead>
    <th width="40">SL</th>
    <th width="80">Batch Date</th>
    <th width="80">Batch No</th>
    <th width="60">Ext.No</th>
    <th width="90">Color Name</th>
    <th width="110">Buyer</th>
    <th width="80">Job No</th>
    <th width="70">F.Booking No</th>
    <th width="70">Order No</th>
    <th width="150">Fabrics Type</th>
    <th width="50">GSM</th>
    <th width="60"><p>Dia/Width Type</p></th>
    <th width="70"><p>HeatSetting/Singeing</p></th>
    <th width="100">M/C No</th>
    <th width="80">Batch Qty.</th>
    <th width="80">Dyeing Loding</th>
    <th width="70"><p>Dyeing Un-Loding</p></th>
    <th width="80">Un-Loding Result</th>
    <th width="60"><p>Slitting/Squeezing</p></th>
    <th width="80">Stentering</th>
    <th width="80">Drying</th>
    <th width="80">Special Finish</th>
    <th width="80"><p>Fin.Fab.Prod. Entry<p></th>
    <th width="80"><p>Process Loss Qty<p></th>
    <th width="60"><p>Process Loss %<p></th>
    <th width="100"><p>Fin.Fab.Delivery to Store</p></th>
    <th width="80"><p>Delivery Balance Qty.</p></th>
    <th width="">Batch Status</th>
</thead>
</table>
 <div style="width:2280px; overflow-y:scroll; max-height:450px;" id="scroll_body">
<table cellspacing="0" cellpadding="0" border="1" rules="all" width="2260" class="rpt_table" id="tbl_list_search">

<?
if($db_type==0) $group_concat="group_concat( distinct b.item_description,'**') AS fabric_type,group_concat(distinct b.po_id)  AS po_id,group_concat(distinct b.width_dia_type) AS width_dia_type";
else if($db_type==2)  $group_concat="listagg(cast(b.item_description as varchar2(4000)),'**') within group (order by b.item_description) AS fabric_type,listagg(b.po_id ,',') within group (order by b.po_id) AS po_id,listagg(b.width_dia_type ,',') within group (order by b.width_dia_type) AS width_dia_type";
$po_id_cond="";
if($order_no!="" || $job_no!="" || str_replace("'","",$cbo_buyer_name)!=0 || $cbo_year!=0)
{
	$po_id_cond=" $all_po_id";
}

//echo $po_id_cond;
$po_id_cond_split=array_chunk(array_unique(explode(",",$po_id_cond)),999);
	//$po_id=array_chunk(explode(",",$po_id_string),1000, true);
/*$po_id_cond2="";
$p=0;
foreach($po_id_cond_split as $po_row)
{
	if($p==0) 
	{
		$po_id_cond2=" and b.po_id  in(".implode(",",$po_row).")"; 
	}
	else
	{
	$po_id_cond2.=" or b.po_id  in(".implode(",",$po_row).")";	
	}
	//$po_id_cond2 .="and (b.po_id  in(".implode(',',$po_row).")"; else  $po_id_cond2 .=" OR b.po_id  in(".implode(',',$po_row).")";
	$p++;
}*/
if($cbo_search_date==1)
	{
	//$sql_data=("select a.id,a.batch_no,sum(b.batch_qnty) as batch_qty, a.batch_date,a.batch_weight,$group_concat,a.color_id,a.booking_no,a.extention_no from pro_batch_create_dtls b,pro_batch_create_mst a where a.company_id=$company_name and a.entry_form=0 and a.id=b.mst_id  and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $batch_no_cond $po_id_cond2 $date_cond group by a.batch_no,a.id,a.batch_date,a.batch_weight,a.color_id,a.booking_no,a.extention_no");
	
	$sql_data="(select a.id,a.batch_no,sum(b.batch_qnty) as batch_qty, a.batch_date,a.batch_weight,$group_concat,a.color_id,a.booking_no,a.extention_no from pro_batch_create_dtls b,pro_batch_create_mst a where a.company_id=$company_name and a.entry_form=0 and a.id=b.mst_id  and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $batch_no_cond   $date_cond ";
	
		$p=1;
		foreach($po_id_cond_split as $po_row)
		{
			if($p==1) $sql_data .=" and (b.po_id  in(".implode(',',$po_row).")"; else  $sql_data .=" OR b.po_id in(".implode(',',$po_row).")";
			$p++;
		}
		$sql_data .=")";
		$sql_data .=" group by a.batch_no,a.id,a.batch_date,a.batch_weight,a.color_id,a.booking_no,a.extention_no)";
	//echo $sql_data;
	//group by a.batch_no,a.id,a.batch_date,a.batch_weight,a.color_id,a.booking_no,a.extention_no");
	}
	else if($cbo_search_date==2)
	{
	$sql_data="(select a.id,a.batch_no,sum(b.batch_qnty) as batch_qty, a.batch_date,a.batch_weight,$group_concat,a.color_id,a.booking_no,a.extention_no from pro_batch_create_dtls b,pro_batch_create_mst a,pro_fab_subprocess c where a.company_id=$company_name  and a.id=b.mst_id  and c.batch_id=a.id and a.entry_form=0 and c.entry_form=35  and c.load_unload_id=2 and b.status_active=1 and b.is_deleted=0 and a.status_active=1 and a.is_deleted=0  $batch_no_cond  $date_cond ";
		$p=1;
		foreach($po_id_cond_split as $po_row)
		{
			if($p==1) $sql_data .=" and (b.po_id  in(".implode(',',$po_row).")"; else  $sql_data .=" OR b.po_id in(".implode(',',$po_row).")";
			$p++;
		}
		$sql_data .=")";
		$sql_data .=" group by a.batch_no,a.id,a.batch_date,a.batch_weight,a.color_id,a.booking_no,a.extention_no)";
	//echo $sql_data;
	
//	group by a.batch_no,a.id,a.batch_date,a.batch_weight,a.color_id,a.booking_no,a.extention_no)";	
	}
 	$nameArray=sql_select($sql_data);
    $i=1;  $roll_arr=array();
     foreach($nameArray as $row)
     {
     if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
     $batch_id=$row[csf('id')];
     $batch_no=$row[csf('batch_no')];
     $booking_no=$row[csf('booking_no')];
	$fabric_type=$row[csf('fabric_type')];
	$fabric_desc=array_unique(explode("**",$fabric_type));
	$fabric_desc_arr=''; $fabric_gsm_arr='';
	$fab='';
    foreach($fabric_desc as $desc)
    {	
        $fabdesc_type=explode(",",$desc);
		if($fab=='')
		{
		$fab=$fabdesc_type[0].",".$fabdesc_type[1];	
		$fab_gsm=$fabdesc_type[2];	
		}
		else
		{
			$fab.="<br>".$fabdesc_type[0].",".$fabdesc_type[1];
			$fab_gsm.=",".$fabdesc_type[2];
		}
    }//print  $fabric_desc_arr;
    //$desc=implode(',',explode(",",$fabric_desc_arr));
    $po_number=''; $job_no=""; $buyer="";
    $po_id=array_unique(explode(",",$row[csf('po_id')]));
    foreach($po_id as $id)
    {	
	if($po_number=="") $po_number=$job_array[$id]['po']; else $po_number.=",".$job_array[$id]['po'];
	if($job_no=="") $job_no=$job_array[$id]['job']; else $job_no.=",".$job_array[$id]['job'];
	if($buyer=="") $buyer=$buyer_library[$job_array[$id]['buyer']]; else $buyer.=",".$buyer_library[$job_array[$id]['buyer']];
    }
	//echo $buyer.'sssss';
    $job=implode(',',array_unique(explode(",",$job_no)));
    $buyer_name=implode(',',array_unique(explode(",",$buyer)));
    
    $dia_type='';
    $dia_type_id=array_unique(explode(",",$row[csf('width_dia_type')]));
    foreach($dia_type_id as $dia_id)
    {	
        
        if($dia_type=="") $dia_type=$fabric_typee[$dia_id]; else $dia_type.=",".$fabric_typee[$dia_id];
    }
    $dia_type_data=implode(',',array_unique(explode(",",$dia_type)));
	 $result=$unloading_data[$batch_id]['result'];
	 $machine=$unloading_data[$batch_id]['machine'];
	// $remark=$unloading_data[$batch_id]['remarks'];
	 $gsm=$finish_data_arr[$batch_id]['gsm'];
	//print_r( $result);
    $heat_qty=$heat_setting_arr[$batch_id]['qty'];
	$load_deying_qty=$loading_data_arr[$batch_id]['load'];
	$unload_deying_qty=$loading_data_arr[$batch_id]['unload'];
	//$loading_data_arr[$batch_id]['load_qty']=$row_dyeing[csf('deying_load_id')];
	//$loading_data_arr[$batch_id]['unload_qty']=$row_dyeing[csf('deying_unload_id')];
	
	$shade_macth=$loading_data_arr[$batch_id]['result'];//$loading_data_arr[$batch_id]['result'];
	$slitting_qty=$slitting_arr[$batch_id]['slitting'];
	$stentering_qty=$stentering_arr[$batch_id]['stentering'];
	$drying_qty=$drying_arr[$batch_id]['drying'];
	$special_qty=$special_arr[$batch_id]['special'];
	$finish_qty=$finish_data_arr[$batch_id]['finish_qty'];
	$process_loss_qty=$row[csf('batch_qty')]-$finish_qty;
	$process_loss_qty_percent=($process_loss_qty/$row[csf('batch_qty')])*100;
	$delivery_qty=$delivery_data_arr[$batch_id]['delivery'];
	$total_delivery_balance_qty=$finish_qty-$delivery_qty;
	$batch_status_id=$finish_data_status[$batch_id]['batch_status'];//$finish_data_arr[$batch_id]['batch_status'];
	//$finish_data_status[$row_st[csf('batch_id')]]['batch_status']
    //echo $po_id;		
?>
 <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
    <td width="40"><? echo $i; ?></td>
    <td width="80"><p><? echo change_date_format($row[csf('batch_date')]); ?></p></td>
    <td width="80"><p><? echo $row[csf('batch_no')]; ?></p></td>
    <td width="60"><p><? echo $row[csf('extention_no')]; ?></p></td>
    <td width="90"><p><? echo $color_library[$row[csf('color_id')]]; ?></p></td>
    <td width="110"><p><? echo $buyer_name; ?></p></td>
    <td width="80"><p><? echo $job; ?></p></td>
    <td width="70"><p><? echo $row[csf('booking_no')]; ?></p></td>
    <td width="70"><p><? echo $po_number; ?></p></td>
    <td width="150"><p><? echo $fab;?></p></td>
    <td width="50"><p><? echo  $fab_gsm;?></p></td>
    <td width="60"><p><? echo $dia_type_data; ?></p></td>
    <td width="70" align="right"><p><? echo number_format($heat_qty,2);  ?></p></td>
    <td width="100" title="Machine"><p><?  echo $machine_arr[$machine]; ?></p></td>
    <td width="80" align="right"><p><?  echo number_format($row[csf('batch_qty')],2); ?></p></td>
    <td width="80" align="right"><p><? echo number_format($load_deying_qty,2); ?></p></td>
    <td width="70" align="right"><p><? echo number_format($unload_deying_qty,2); ?></p></td>
    <td width="80" align="right"><p><? echo $dyeing_result[$result]; ?></p></td>
    <td align="right" width="60"><p><? echo number_format($slitting_qty,2); ?></p></td>
    <td align="right" width="80"><p> <? echo number_format($stentering_qty,2); ?></p></td>
    <td align="right" width="80"><? echo number_format($drying_qty,2); ?> </td>
    <td align="right" width="80"><? echo number_format($special_qty,2,'.',''); ?></td>
    <td width="80" align="right"><p><? echo number_format($finish_qty,2); ?></p></td>
    <td width="80" align="right"><p><? echo number_format($process_loss_qty,2); ?></p></td>
    <td width="60" align="right"><p><? echo number_format($process_loss_qty_percent,2); ?></p></td>
    <td width="100" align="right"><p><? echo number_format($delivery_qty,2); ?></p></td>
    <td width="80" align="right"><p><? echo number_format($total_delivery_balance_qty,2); ?></p></td>
    <td><p><? echo  $batch_status_array[$batch_status_id]; ?></p></td>
    </tr>
    <?
	$total_batch_qty+=$row[csf('batch_qty')];
	//$total_load_deying_qty+=$load_deying_qty;
	$total_finish_qty+=$finish_qty;
	$total_process_loss_qty+=$process_loss_qty;
	$total_delivery_qty+=$delivery_qty;
	$total_balance_qty+=$total_delivery_balance_qty;
	
    $i++;
    }
    ?>
</table>
<table cellspacing="0" cellpadding="0" border="1" rules="all" width="2260" class="rpt_table">
 <tfoot>
    <th width="40"></th>
    <th width="80"></th>
    <th width="80"></th>
    <th width="60"></th>
    <th width="90"></th>
    <th width="110"></th>
    <th width="80"></th>
    <th width="70"></th>
    <th width="70"></th>
    <th width="150"></th>
    <th width="50"></th>
    <th width="60"></th>
    <th width="70"></th>
    <th width="100"></th>
    <th width="80" id="total_batch_qty"><? echo number_format($total_batch_qty,2,'.',''); ?></th>
    <th width="80"></th>
    <th width="70"></th>
    <th width="80"></th>
    <th width="60"></th>
    <th width="80"></th>
    <th width="80"></th>
    <th width="80"></th>
    <th width="80"></th>
    <th width="80"></th>
    <th width="60"></th>
   <th width="100" id="total_delivery_qty"><? echo number_format($total_delivery_qty,2); ?></th>
   <th width="80" id="total_balance_qty"><? echo number_format($total_balance_qty,2); ?></th>
   <th width=""><? //echo number_format($total_balance_qty,2); ?></th>
</tfoot>
</table>
</div>
</fieldset>
</div>
    <?
	exit();
}

?>	
