<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../../includes/common.php');

$user_id=$_SESSION['logic_erp']['user_id'];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];
 
if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 130, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );     	 
	exit();
}

if($action=="job_no_popup")
{
	echo load_html_head_contents("Job Info", "../../../../", 1, 1,'','','');
	extract($_REQUEST);
	?>
     
	<script>
		
		/*var selected_id = new Array; var selected_name = new Array;
		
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
		}*/
		
		function js_set_value(str)
		{
			
			var splitData = str.split("_");
			//alert (str);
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
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+'<? echo $cbo_year; ?>', 'create_job_no_search_list_view', 'search_div', 'job_order_wise_dyed_yarn_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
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
	
	$arr=array (0=>$company_arr,1=>$buyer_arr);
	if($db_type==0) $insert_year="year(insert_date)";	
	if($db_type==2) $insert_year="to_char(insert_date,'yyyy')";
	
	
	if($db_type==0)
	{
		if($data[4]!=0) $year_cond=" and YEAR(insert_date)=$data[4]"; else $year_cond="";
	}
	else if($db_type==2)
	{
		$year_field_con=" and to_char(insert_date,'YYYY')";
		if($data[4]!=0) $year_cond=" $year_field_con=$data[4]"; else $year_cond="";
	}
	
	$sql= "select id, job_no, job_no_prefix_num, company_name, buyer_name, style_ref_no, $insert_year as year from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$company_id and $search_field like '$search_string' $buyer_id_cond $year_cond order by job_no";
		
	echo create_list_view("tbl_list_search", "Company,Buyer Name,Job No,Year,Style Ref. No", "120,130,80,60","600","240",0, $sql , "js_set_value", "id,job_no_prefix_num", "", 1, "company_name,buyer_name,0,0,0", $arr , "company_name,buyer_name,job_no_prefix_num,year,style_ref_no", "",'','0,0,0,0,0') ;
	
   exit(); 
} 

if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process ));
	
	$company_arr=return_library_array( "select id, company_name from lib_company",'id','company_name');
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$supplier_arr=return_library_array( "select id, short_name from lib_supplier",'id','short_name');
	
	$txt_process_loss=str_replace("'","",$txt_process_loss);
	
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
		$buyer_id_cond=" and a.buyer_name=$cbo_buyer_name";
	}
	$job_no=str_replace("'","",$txt_job_no);
	if($job_no=="")
	{
		$job_no_cond="";
	}
	else
	{
		$job_no_cond="and a.job_no_prefix_num ='$job_no'";
	}
	
	$cbo_year=str_replace("'","",$cbo_year);
	if($db_type==0)
	{
		if(trim($cbo_year)!=0) $year_cond=" and YEAR(a.insert_date)=$cbo_year"; else $year_cond="";
	}
	else if($db_type==2)
	{
		$year_field_con=" and to_char(a.insert_date,'YYYY')";
		if(trim($cbo_year)!=0) $year_cond=" $year_field_con=$cbo_year"; else $year_cond="";
	}

 	if($db_type==0)
    {
		$order_arr=return_library_array( "select job_no_mst, group_concat(distinct(po_number)) as order_no from wo_po_break_down where status_active=1 and is_deleted=0 group by job_no_mst", "job_no_mst", "order_no" );
	}
 	else if($db_type==2)
    {
		$order_arr=return_library_array( "select job_no_mst, listagg(po_number,',') within group (order by po_number) as order_no from wo_po_break_down where status_active=1 and is_deleted=0 group by job_no_mst", "job_no_mst", "order_no" );
		$order_arr=array_unique($order_arr);
	}
	//print_r($order_arr);
	$color_array=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$from_date=str_replace("'","",$txt_date_from);
	$to_date=str_replace("'","",$txt_date_to);
	
	if($db_type==0)
	{
		$date_from=change_date_format($from_date,'yyyy-mm-dd');
		$date_to=change_date_format($to_date,'yyyy-mm-dd');
	}
	else if($db_type==2) 
	{
		$date_from=change_date_format($from_date,'','',1);
		$date_to=change_date_format($to_date,'','',1);
	}
	else 
	{
		$date_from="";
		$date_to="";
	}	
	
	if($date_from!="" && $date_to!="") $date_cond=" and c.booking_date between '".$date_from."' and '".$date_to."'"; else $date_cond="";
	
	if($type==1)
	{
		$issue_arr=array();
	
		$issueDataArr=sql_select("select a.job_no, sum(a.cons_quantity) as issue_qnty, b.booking_id from inv_transaction a, inv_issue_master b where a.mst_id=b.id and b.entry_form=3 and b.issue_basis=1 and b.issue_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=2 group by a.job_no, b.booking_id");
		foreach($issueDataArr as $row)
		{
			$issue_arr[$row[csf('job_no')]][$row[csf('booking_id')]]=$row[csf('issue_qnty')];
		}
		
		/*$recv_arr=array();
		$recvDataArr=sql_select("select a.job_no, sum(a.cons_quantity) as recv_qnty, b.booking_id from inv_transaction a, inv_receive_master b where a.mst_id=b.id and b.entry_form=1 and b.receive_basis=2 and b.receive_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=1 group by a.job_no, b.booking_id");
		
		foreach($recvDataArr as $row)
		{
			$recv_arr[$row[csf('job_no')]][$row[csf('booking_id')]]=$row[csf('recv_qnty')];
		}*/
		
		$BookingColorArray=array(); $color_req_array=array();
		$BookingData=sql_select("select mst_id, sum(yarn_wo_qty) as qnty, yarn_color, job_no from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 group by job_no, mst_id, yarn_color");
		foreach($BookingData as $row)
		{
			$BookingColorArray[$row[csf('mst_id')]].=$row[csf('yarn_color')].",";
			$color_req_array[$row[csf('job_no')]][$row[csf('mst_id')]][$row[csf('yarn_color')]]=$row[csf('qnty')];
		}

		$recv_arr=array();
		$recvDataArr=sql_select("select a.job_no, sum(a.cons_quantity) as recv_qnty, b.booking_id, c.color from inv_transaction a, inv_receive_master b, product_details_master c where a.mst_id=b.id and a.prod_id=c.id and b.entry_form=1 and b.receive_basis=2 and b.receive_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=1 group by a.job_no, b.booking_id, c.color");
		foreach($recvDataArr as $row)
		{
			$recv_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]]=$row[csf('recv_qnty')];
		}
		
		ob_start();
		?>
		<fieldset style="width:1000px; margin-left:10px">
			<table cellpadding="0" cellspacing="0" width="1000">
				<tr>
				   <td align="center" width="100%" colspan="16" style="font-size:16px"><strong><? echo $report_title; ?></strong></td>
				</tr>
				<tr>
				   <td align="center" width="100%" colspan="16" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
				</tr>
			</table>
			<table width="982" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
				<thead>
					<tr>
						<th width="35" rowspan="2">SL</th>
						<th width="80" rowspan="2">WO No</th>
						<th width="240" colspan="3">Grey Yarn</th>
						<th width="530" colspan="7">Dyed Yarn</th>
						<th rowspan="2">Party Name</th>
					</tr>
					<tr>
						<th width="80">Total Required</th>
						<th width="80">Delivery</th>
						<th width="80">Balance</th>
						<th width="90">Order Qty. (Less <? echo $txt_process_loss; ?>% process loss)</th>
                        <th width="80">Req. Qty.</th>
                        <th width="70">Color</th>
						<th width="80">Received Qty.</th>
                        <th width="80">Color Wise Balance</th>
						<th width="80">Process Loss</th>
						<th width="70">Act. Pro. Loss(%)</th>
					</tr>
				</thead>
			</table>
			<div style="width:1000px; overflow-y: scroll; max-height:380px;" id="scroll_body">
				<table width="982" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">    
					<?
						$i=1; $z=0; $job_array=array();
						$tot_recv_bl_qnty=0; $total_req_qnty=0; $tot_delivery_qnty=0; $total_grey_bl_qnty=0; $total_process_loss_qnty=0; $total_recv_qnty=0; $total_dyed_bl_qnty=0;
						if($db_type==0)
						{
						     $sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id,c.id order by a.job_no";
						}
						else if($db_type==2)
						{
						    $sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id,c.id, a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no,  c.ydw_no, c.supplier_id order by a.job_no";
						}
						//echo $sql;
						$result=sql_select($sql);
						foreach($result as $row)
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							$colorArray=explode(",",substr($BookingColorArray[$row[csf('id')]],0,-1));
							$s=0; $row_span=count($colorArray);
							
							$delivery_qnty=$issue_arr[$row[csf('job_no')]][$row[csf('id')]];
							$grey_balance=$row[csf('qnty')]-$delivery_qnty;
							$process_loss_qnty=$delivery_qnty-($delivery_qnty*$txt_process_loss/100);
							
							$job_tot_recv_qnty=array_sum($recv_arr[$row[csf('job_no')]][$row[csf('id')]]);
							$dyed_balance=$process_loss_qnty-$job_tot_recv_qnty;
							$actual_process_loss=($delivery_qnty-$job_tot_recv_qnty)/$delivery_qnty*100;
							
							if(!in_array($row[csf('job_no')],$job_array))
							{
								if($i!=1)
								{
								?>
									<tr bgcolor="#CCCCCC">
										<td colspan="2" align="right"><b>Job Total</b></td>
                                        <td align="right"><?php echo number_format($job_req_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_delivery_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_grey_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_process_loss_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_color_req_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td>&nbsp;</th>
                                        <td align="right"><?php echo number_format($job_recv_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_recv_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td align="right"><?php echo number_format($job_dyed_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td colspan="2">&nbsp;</td>	
									</tr>
								<?
									$job_req_qnty=0;
									$job_delivery_qnty=0;
									$job_grey_bl_qnty=0;
									$job_process_loss_qnty=0;
									$job_color_req_qnty=0;
									$job_recv_qnty=0;
									$job_recv_bl_qnty=0;
									$job_dyed_bl_qnty=0;
								}	
							?>
								<tr><td colspan="13" bgcolor="#EEEEEE"><b><?php echo "Job No:- ".$row[csf('job_no')]."; Buyer:- ".$buyer_arr[$row[csf('buyer_name')]]."; Style Ref:- ".$row[csf('style_ref_no')]."; Order No:- ".$order_arr[$row[csf('job_no')]]; ?></b></td></tr>
							<?	
								$job_array[$i]=$row[csf('job_no')];
							}	
								
							foreach($colorArray as $color_id)
							{
								$recv_qnty=$recv_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$req_qnty=$color_req_array[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$req_qnty=$req_qnty-($req_qnty*$txt_process_loss/100);
								
								$recv_bl_qnty=$req_qnty-$recv_qnty;
							?>
                                <tr bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr<? echo $z; ?>','<? echo $bgcolor; ?>')" id="tr<? echo $z;?>">
                                	<?
									if($s==0)
									{
									?>
                                        <td width="35" rowspan="<? echo $row_span; ?>"><? echo $i; ?></td>
                                        <td width="80" rowspan="<? echo $row_span; ?>"><p><? echo $row[csf('ydw_no')]; ?></p></td>
                                        <td width="80" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($row[csf('qnty')],2,'.',''); ?>&nbsp;</td>
                                        <td width="80" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($delivery_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td width="80" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($grey_balance,2,'.',''); ?>&nbsp;</td>
                                        <td width="90" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($process_loss_qnty,2,'.','');  ?>&nbsp;</td>
                                    <?
										$total_req_qnty+=$row[csf('qnty')];
										$tot_delivery_qnty+=$delivery_qnty;
										$total_grey_bl_qnty+=$grey_balance;
										$total_process_loss_qnty+=$process_loss_qnty;
										
										$job_req_qnty+=$row[csf('qnty')];
										$job_delivery_qnty+=$delivery_qnty;
										$job_grey_bl_qnty+=$grey_balance;
										$job_process_loss_qnty+=$process_loss_qnty;
									}
									?>
                                    <td width="80" align="right"><? echo number_format($req_qnty,2,'.','');  ?>&nbsp;</td>
                                    <td width="70"><p><? echo $color_array[$color_id]; ?>&nbsp;</p></td>
                                    <td width="80" align="right"><? echo number_format($recv_qnty,2,'.','');  ?>&nbsp;</td>
                                    <td width="80" align="right"><? echo number_format($recv_bl_qnty,2,'.','');  ?>&nbsp;</td>
                                    <?
									if($s==0)
									{
									?>
                                        <td width="80" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($dyed_balance,2,'.','');  ?>&nbsp;</td> 
                                        <td width="70" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($actual_process_loss,2,'.',''); ?>&nbsp;</td>
                                        <td rowspan="<? echo $row_span; ?>"><p><? echo $supplier_arr[$row[csf('supplier_id')]]; ?></td>
                                    <?
										$total_dyed_bl_qnty+=$dyed_balance;
										$job_dyed_bl_qnty+=$dyed_balance;
									}
									?>
                                </tr>   
							<?  
								$total_color_req_qnty+=$req_qnty;
								$job_color_req_qnty+=$req_qnty;
								$total_recv_qnty+=$recv_qnty;
								$job_recv_qnty+=$recv_qnty;
								$job_recv_bl_qnty+=$recv_bl_qnty;
								$tot_recv_bl_qnty+=$recv_bl_qnty;
								
								$z++;
								$s++; 
							}
							$i++;
						}
						
						if(count($result)>0)
						{
						?>
                            <tr bgcolor="#CCCCCC">
                                <td colspan="2" align="right"><b>Job Total</b></td>
                                <td align="right"><?php echo number_format($job_req_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_delivery_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_grey_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_process_loss_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_color_req_qnty,2,'.',''); ?>&nbsp;</td>
                                <td>&nbsp;</th>
                                <td align="right"><?php echo number_format($job_recv_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_recv_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                <td align="right"><?php echo number_format($job_dyed_bl_qnty,2,'.',''); ?>&nbsp;</td>
                                <td colspan="2">&nbsp;</td>	
                            </tr>
                        <?	
						}
					?>
					<tfoot>
						<th colspan="2" align="right">Total</th>
						<th align="right"><?php echo number_format($total_req_qnty,2,'.',''); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($tot_delivery_qnty,2,'.',''); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_grey_bl_qnty,2,'.',''); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_process_loss_qnty,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><?php echo number_format($total_color_req_qnty,2,'.',''); ?>&nbsp;</th>
                        <th>&nbsp;</th>
						<th align="right"><?php echo number_format($total_recv_qnty,2,'.',''); ?>&nbsp;</th>
                        <th align="right"><?php echo number_format($tot_recv_bl_qnty,2,'.',''); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_dyed_bl_qnty,2,'.',''); ?>&nbsp;</th>
						<th colspan="2">&nbsp;</th>
					</tfoot>
				</table>
			</div>
		</fieldset>      
	<?
	}
	else if($type==2)
	{
		$issue_arr=array(); $color_wise_qnty_array=array();
		
		$issueDataArr=sql_select("select a.job_no, a.dyeing_color_id, sum(a.cons_quantity) as issue_qnty, b.booking_id from inv_transaction a, inv_issue_master b where a.mst_id=b.id and b.entry_form=3 and b.issue_basis=1 and b.issue_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=2 group by a.job_no, b.booking_id, a.dyeing_color_id");
		foreach($issueDataArr as $row)
		{
			$issue_arr[$row[csf('job_no')]][$row[csf('booking_id')]]+=$row[csf('issue_qnty')];
			$color_wise_qnty_array[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('dyeing_color_id')]]=$row[csf('issue_qnty')];
		}
		
		if($db_type==0)
	   	{	
			$BookingColorArray=return_library_array("select mst_id, group_concat(distinct(yarn_color)) as color from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 group by mst_id",'mst_id','color');
	   	}
  		else if($db_type==2)
	   	{	
			$BookingColorArray=return_library_array("select mst_id, listagg(yarn_color,',') within group (order by yarn_color) as color from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 group by mst_id",'mst_id','color');
	   	}
		
		$recv_arr=array();
		$recvDataArr=sql_select("select a.job_no, sum(a.cons_quantity) as recv_qnty, b.booking_id, c.color from inv_transaction a, inv_receive_master b, product_details_master c where a.mst_id=b.id and a.prod_id=c.id and b.entry_form=1 and b.receive_basis=2 and b.receive_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=1 group by a.job_no, b.booking_id, c.color");
		
		foreach($recvDataArr as $row)
		{
			$recv_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]]=$row[csf('recv_qnty')];
		}
		
	?>
		<fieldset style="width:1710px;">
			<table cellpadding="0" cellspacing="0" width="1700">
				<tr>
				   <td align="center" width="100%" colspan="14" style="font-size:16px"><strong><? echo "Color Wise Dyed Yarn Report"; ?></strong></td>
				</tr>
				<tr>
				   <td align="center" width="100%" colspan="14" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
				</tr>
			</table>
			<table width="1682" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
				<thead>
					<tr>
						<th width="40" rowspan="2">SL</th>
						<th width="100" rowspan="2">Job No</th>
						<th width="80" rowspan="2">Buyer Name</th>
						<th width="170" rowspan="2">Order No</th>
						<th width="110" rowspan="2">Style No</th>
						<th width="120" rowspan="2">WO No</th>
						<th width="400" colspan="4">Grey Yarn</th>
                        <th width="100" rowspan="2">Color</th>
						<th width="400" colspan="4">Dyed Yarn</th>
						<th rowspan="2">Party Name</th>
					</tr>
					<tr>
						<th width="100">Total Required</th>
						<th width="100">Delivery</th>
						<th width="100">Balance</th>
                        <th width="100">Grey (Color-wise) Issue Qty.</th>
						<th width="100">Order Qty. (Less <? echo $txt_process_loss; ?>% process loss)</th>
						<th width="100">Received Qty.</th>
						<th width="100">Balance</th>
						<th width="100">Actual Process Loss(%)</th>
					</tr>
				</thead>
			</table>
			<div style="width:1700px; overflow-y: scroll; max-height:380px;" id="scroll_body">
				<table width="1682" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">    
					<?
						$i=1; $z=1; $total_req_qnty=0; $tot_delivery_qnty=0; $total_grey_bl_qnty=0; $total_process_loss_qnty=0; $total_recv_qnty=0; $total_dyed_bl_qnty=0;
						if($db_type==0)
						{	
							$sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id, c.id";
						}
						else if($db_type==2)
						{	
							$sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id, c.id, a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.ydw_no, c.supplier_id order by a.job_no";
						}
						//echo $sql;
						$result=sql_select($sql);
						foreach($result as $row)
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							$delivery_qnty=$issue_arr[$row[csf('job_no')]][$row[csf('id')]];
							$grey_balance=$row[csf('qnty')]-$delivery_qnty;
							
							$colorArray=array_unique(explode(",",$BookingColorArray[$row[csf('id')]]));
							if($color_wise_qnty_array[$row[csf('job_no')]][$row[csf('id')]][0]>0)
							{
								array_unshift($colorArray, "0"); 
							}
							$s=0; $row_span=count($colorArray);
							foreach($colorArray as $color_id)
							{
								$grey_color_qnty=$color_wise_qnty_array[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$process_loss_qnty=$grey_color_qnty-($grey_color_qnty*$txt_process_loss/100);
								$recv_qnty=$recv_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$dyed_balance=$process_loss_qnty-$recv_qnty;
								$actual_process_loss=($grey_color_qnty-$recv_qnty)/$grey_color_qnty*100;
							?>
								<tr valign="middle" bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr<? echo $z; ?>','<? echo $bgcolor; ?>')" id="tr<? echo $z;?>">
                                	<?
									if($s==0)
									{
									?>
                                        <td width="40" rowspan="<? echo $row_span; ?>"><? echo $i; ?></td>
                                        <td width="100" rowspan="<? echo $row_span; ?>"><p><? echo $row[csf('job_no')]; ?></p></td>
                                        <td width="80" rowspan="<? echo $row_span; ?>"><p><? echo $buyer_arr[$row[csf('buyer_name')]]; ?>&nbsp;</p></td>
                                        <td width="170" rowspan="<? echo $row_span; ?>"><p><? echo $order_arr[$row[csf('job_no')]]; ?>&nbsp;</p></td>
                                        <td width="110" rowspan="<? echo $row_span; ?>"><p><? echo $row[csf('style_ref_no')]; ?>&nbsp;</p></td>
                                        <td width="120" rowspan="<? echo $row_span; ?>"><p><? echo $row[csf('ydw_no')]; ?></p></td>
                                        <td width="100" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($row[csf('qnty')],2,'.',''); ?>&nbsp;</td>
                                        <td width="100" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($delivery_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td width="100" align="right" rowspan="<? echo $row_span; ?>"><? echo number_format($grey_balance,2,'.',''); ?>&nbsp;</td>
                                    <?
										$total_req_qnty+=$row[csf('qnty')];
										$tot_delivery_qnty+=$delivery_qnty;
										$total_grey_bl_qnty+=$grey_balance;
									}
									?>
									<td width="100" align="right"><? echo number_format($grey_color_qnty,2,'.',''); ?>&nbsp;</td>
									<td width="100" align="center"><? if($color_id==0) echo "Select"; else echo $color_array[$color_id]; ?>&nbsp;</td>
									<td width="100" align="right"><? echo number_format($process_loss_qnty,2,'.','');  ?>&nbsp;</td>
									<td width="100" align="right"><? echo number_format($recv_qnty,2,'.','');  ?>&nbsp;</td>
									<td width="100" align="right"><? echo number_format($dyed_balance,2,'.','');  ?>&nbsp;</td> 
									<td width="100" align="right"><? echo number_format($actual_process_loss,2,'.',''); ?>&nbsp;</td>
                                    <?
									if($s==0)
									{
									?>
										<td rowspan="<? echo $row_span; ?>"><p><? echo $supplier_arr[$row[csf('supplier_id')]]; ?></td>
                                    <?
									}
									?>
								</tr>   
							<?  
								$total_color_wise_qnty+=$grey_color_qnty;
								$total_process_loss_qnty+=$process_loss_qnty;
								$total_recv_qnty+=$recv_qnty;
								$total_dyed_bl_qnty+=$dyed_balance;
								
								$s++;
								$z++;
							}
							$i++;
						}
					?>
					<tfoot>
						<th colspan="6" align="right">Total</th>
						<th align="right"><?php echo number_format($total_req_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($tot_delivery_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_grey_bl_qnty,2); ?>&nbsp;</th>
                        <th align="right"><?php echo number_format($total_color_wise_qnty,2); ?>&nbsp;</th>
                        <th>&nbsp;</th>
						<th align="right"><?php echo number_format($total_process_loss_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_recv_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_dyed_bl_qnty,2); ?>&nbsp;</th>
						<th colspan="2">&nbsp;</th>
					</tfoot>
				</table>
			</div>
		</fieldset>      
	<?	
	}
	else if($type==3)
	{
		$color_prod_arr=return_library_array( "select id, color from product_details_master",'id','color');
		$lot_prod_arr=return_library_array( "select id, lot from product_details_master",'id','lot');
		$job_arr=return_library_array( "select id, job_no_mst from wo_po_break_down",'id','job_no_mst');
		$brand_name_arr=return_library_array( "select id, brand_name from  lib_brand",'id','brand_name');
		$company_short_arr=return_library_array( "select id, company_short_name from  lib_company",'id','company_short_name');
		$issue_arr=array();  $color_wise_qnty=array(); $lot_wise_qnty_array=array();
		
		$issueDatalotArr=sql_select("select a.dyeing_color_id, b.prod_id, b.po_breakdown_id, sum(b.quantity) as issue_qnty, c.knit_dye_source, c.knit_dye_company from inv_transaction a, order_wise_pro_details b,  inv_issue_master c where a.mst_id=c.id and a.id=b.trans_id and b.entry_form=3 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.item_category=1 and a.transaction_type=2 group by a.dyeing_color_id, b.prod_id, b.po_breakdown_id, c.knit_dye_source, c.knit_dye_company");
		foreach($issueDatalotArr as $row)
		{
			$color_wise_qnty[$job_arr[$row[csf('po_breakdown_id')]]][$color_prod_arr[$row[csf('prod_id')]]]+=$row[csf('issue_qnty')];
			$lot_wise_qnty_array[$job_arr[$row[csf('po_breakdown_id')]]][$color_prod_arr[$row[csf('prod_id')]]][$lot_prod_arr[$row[csf('prod_id')]]]['lot']+=$row[csf('issue_qnty')];
			$lot_wise_qnty_array[$job_arr[$row[csf('po_breakdown_id')]]][$color_prod_arr[$row[csf('prod_id')]]][$lot_prod_arr[$row[csf('prod_id')]]]['source']=$row[csf('knit_dye_source')];
			$lot_wise_qnty_array[$job_arr[$row[csf('po_breakdown_id')]]][$color_prod_arr[$row[csf('prod_id')]]][$lot_prod_arr[$row[csf('prod_id')]]]['party']=$row[csf('knit_dye_company')];
		}
		//var_dump($lot_wise_qnty_array);
		$req_booking_qty_arr=array();
		$sql_req_booking="select job_no, sum(grey_fab_qnty) as req_qty from wo_booking_dtls where color_type in (2,3,4,6) and status_active=1 and is_deleted=0 group by job_no";
		$sql_req_booking_result=sql_select($sql_req_booking);
		foreach($sql_req_booking_result as $row)
		{
			$req_booking_qty_arr[$row[csf('job_no')]]=$row[csf('req_qty')];
		}
		//var_dump($req_booking_qty_arr);
		if($db_type==0)
	   	{	
			$BookingColorArray=return_library_array("select mst_id, group_concat(distinct(yarn_color)) as color from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 group by mst_id",'mst_id','color');
	   	}
  		else if($db_type==2)
	   	{	
			$BookingColorArray=return_library_array("select mst_id, listagg(yarn_color,',') within group (order by yarn_color) as color from wo_yarn_dyeing_dtls where status_active=1 and is_deleted=0 group by mst_id",'mst_id','color');
			//$BookingColorArray=array_unique($BookingColorArray);
	   	}
		
		$recv_arr=array(); $color_recv_arr=array();
		$recvDataArr=sql_select("select a.job_no, sum(a.cons_quantity) as recv_qnty, b.booking_id, c.color, c.lot from inv_transaction a, inv_receive_master b, product_details_master c where a.mst_id=b.id and a.prod_id=c.id and b.entry_form=1 and b.receive_basis=2 and b.receive_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=1 group by a.job_no, b.booking_id, c.color, c.lot");
		
		foreach($recvDataArr as $row)
		{
			$recv_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]][$row[csf('lot')]]=$row[csf('recv_qnty')];
			$color_recv_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]]+=$row[csf('recv_qnty')];
		}
		//echo "<pre>";
		//print_r($recv_arr);
		if($db_type==0)
	   	{
			$lot_cond="group_concat(c.lot)";
		}
		else if($db_type==2)
		{
			$lot_cond="listagg(cast(c.lot as varchar2(4000)),',') within group (order by c.lot)";
		}
		
		$lot_arr=array(); $brand_arr=array();
		$lotDataArr=sql_select("select a.job_no, b.booking_id, c.color, a.brand_id, $lot_cond as lot from inv_transaction a, inv_receive_master b, product_details_master c where a.mst_id=b.id and a.prod_id=c.id and b.entry_form=1 and b.receive_basis=2 and b.receive_purpose=2 and a.company_id=$cbo_company_name and a.status_active=1 and a.is_deleted=0 and a.item_category=1 and a.transaction_type=1 group by a.job_no, b.booking_id, c.color, a.brand_id");
		
		
		foreach($lotDataArr as $row)
		{
			$lot_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]]=$row[csf('lot')];
			$brand_arr[$row[csf('job_no')]][$row[csf('booking_id')]][$row[csf('color')]]['brand_id']=$row[csf('brand_id')];
		}
		
		//var_dump($lot_arr);
		
	?>
		<fieldset style="width:2010px;">
			<table cellpadding="0" cellspacing="0" width="1700">
				<tr>
				   <td align="center" width="100%" colspan="14" style="font-size:16px"><strong><? echo "Color Wise Dyed Yarn Report"; ?></strong></td>
				</tr>
				<tr>
				   <td align="center" width="100%" colspan="14" style="font-size:16px"><strong><? echo $company_arr[str_replace("'","",$cbo_company_name)]; ?></strong></td>
				</tr>
			</table>
			<table width="1982" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">            	
				<thead>
					<tr>
						<th width="40" rowspan="2">SL</th>
						<th width="100" rowspan="2">Job No</th>
						<th width="80" rowspan="2">Buyer Name</th>
						<th width="110" rowspan="2">Style No</th>
						<th width="170" rowspan="2">Order No</th>
                        <th width="120" rowspan="2">WO No</th>
						<th width="400" colspan="4">Grey Yarn</th>
                        <th width="100" rowspan="2">Color</th>
						<th width="500" colspan="5">Dyed Yarn</th>
                        <th width="400" colspan="4">YD Delivery for Knitting</th>
					</tr>
					<tr>
						<th width="100">Total Required</th>
						<th width="100">Delivery</th>
						<th width="100">Balance</th>
                        <th width="100">Grey (Color-wise) Issue Qty.</th>
						<th width="100">WO Qty.</th><!--Order Qty. (Less <? //echo $txt_process_loss; ?>% process loss)-->
                        <th width="100">Brand</th>
                        <th width="100">Lot/Batch</th>
						<th width="100">Received Qty.</th>
						<th width="100">Color Total Rec. Balance</th>
						<th width="100">Issue To Knitting</th>
                        <th width="100">Issue Balance</th>
                        <th>Knitting Party</th>
					</tr>
				</thead>
			</table>
			<div style="width:2000px; overflow-y: scroll; max-height:380px;" id="scroll_body">
				<table width="1982" cellpadding="0" cellspacing="0" border="1" rules="all" class="rpt_table">    
					<?
						$wo_qty_arr=array();
						$sqlCol=sql_select("select a.job_no, c.ydw_no, b.yarn_color, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond group by a.job_no, c.ydw_no, b.yarn_color");
						foreach($sqlCol as $row)
						{
							$wo_qty_arr[$row[csf('job_no')]][$row[csf('ydw_no')]][$row[csf('yarn_color')]]=$row[csf('qnty')];
						}
						
						$i=1; $z=1;  $total_req_qnty=0; $tot_delivery_qnty=0; $total_grey_bl_qnty=0; $total_process_loss_qnty=0; $total_recv_qnty=0; $total_dyed_bl_qnty=0;
						if($db_type==0)
						{	
							$sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id, c.id";
						}
						else if($db_type==2)
						{	
							$sql="select a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.id, c.ydw_no, c.supplier_id, sum(b.yarn_wo_qty) as qnty from wo_po_details_master a, wo_yarn_dyeing_dtls b, wo_yarn_dyeing_mst c where a.id=b.job_no_id and b.mst_id=c.id and b.status_active=1 and b.is_deleted=0 and c.status_active=1 and c.is_deleted=0 and a.company_name=$cbo_company_name $buyer_id_cond $job_no_cond $year_cond $date_cond group by a.id, c.id, a.job_no, a.job_no_prefix_num, a.buyer_name, a.style_ref_no, c.ydw_no, c.supplier_id order by a.job_no";
						}
						//echo $sql;
						$result=sql_select($sql);  $rowspan_array=array();  
						foreach($result as $row)
						{
							if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
							
							$delivery_qnty=$issue_arr[$row[csf('job_no')]][$row[csf('id')]];
							$grey_balance=$row[csf('qnty')]-$delivery_qnty;
							$col_rec_qty=array();
							$colorArray=array_unique(explode(",",$BookingColorArray[$row[csf('id')]]));
							if($color_wise_qnty_array[$row[csf('job_no')]][$row[csf('id')]][0][0]>0)
							{
								array_unshift($colorArray, "0"); 
							}
							//print_r($colorArray);
							$rowspan_color_array=array();
							$s=0; $k=0; $row_span=count($colorArray); $count_lot=0;
							$x=0;
							foreach($colorArray as $color_id)
							{
								$lotspan=array_unique(explode(",",$lot_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id]));
								$count_lot=count($lotspan);
								foreach($lotspan as $lot_span)
								{ 
									$rowspan_array[$lot_span]+=1;
									$rowspan_color_array[$color_id][$x]+=1;
									$k++;
								}
								$x++;
							}
							//print_r ($rowspan_color_array);
							$x=0;
							foreach($colorArray as $color_id)
							{
								//echo $i;
								$lot=array_unique(explode(",",$lot_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id]));
								$lot_span=count($lot);
								//echo $lot_span;
								$brand_val=$brand_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id]['brand_id'];
								$color_rec_qty=$color_recv_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$grey_color_qnty=$color_wise_qnty[$row[csf('job_no')]][$row[csf('id')]][$color_id];
								$m=0; 
								foreach($lot as $lot_val)
								{
									$issue_qnty_lot=$lot_wise_qnty_array[$row[csf('job_no')]][$color_id][$lot_val]['lot'];
									
									//$issue_qnty_array[$lot_val];
									$source=$lot_wise_qnty_array[$row[csf('job_no')]][$color_id][$lot_val]['source'];
									$party=$lot_wise_qnty_array[$row[csf('job_no')]][$color_id][$lot_val]['party'];
									$wo_qty_color=$wo_qty_arr[$row[csf('job_no')]][$row[csf('ydw_no')]][$color_id];
									//$process_loss_qnty=$grey_color_qnty-($grey_color_qnty*$txt_process_loss/100);
									$recv_qnty=$recv_arr[$row[csf('job_no')]][$row[csf('id')]][$color_id][$lot_val];
									$col_rec_qty[$color_id]+=$recv_qnty;
									$dyed_balance=$wo_qty_color-$color_rec_qty;
									$actual_process_loss=($grey_color_qnty-$recv_qnty)/$grey_color_qnty*100;
									$knittinig_party="";
									if ($source==1)
									{
										$knittinig_party=$company_short_arr[$party];
									}
									else if($source==3)
									{
										$knittinig_party=$supplier_arr[$party];
									}
								
								?>
								<tr valign="middle" bgcolor="<? echo $bgcolor;?>" onClick="change_color('tr<? echo $z; ?>','<? echo $bgcolor; ?>')" id="tr<? echo $z;?>">
                                	<?
									if($s==0)
									{
									?>
                                        <td width="40" rowspan="<? echo $k; ?>"><? echo $i; ?></td>
                                        <td width="100" rowspan="<? echo $k; ?>"><p><? echo $row[csf('job_no')]; ?></p></td>
                                        <td width="80" rowspan="<? echo $k; ?>"><p><? echo $buyer_arr[$row[csf('buyer_name')]]; ?>&nbsp;</p></td>
                                        <td width="110" rowspan="<? echo $k; ?>"><p><? echo $row[csf('style_ref_no')]; ?>&nbsp;</p></td>
                                        <td width="170" rowspan="<? echo $k; ?>"><p><? echo $order_arr[$row[csf('job_no')]]; ?>&nbsp;</p></td>
                                        <td width="120" rowspan="<? echo $k; ?>"><p><? echo $row[csf('ydw_no')]; ?></p></td>
                                        <td width="100" align="right" rowspan="<? echo $k; ?>"><? echo number_format($row[csf('qnty')],2,'.',''); ?>&nbsp;</td>
                                        <td width="100" align="right" rowspan="<? echo $k; ?>"><? echo number_format($delivery_qnty,2,'.',''); ?>&nbsp;</td>
                                        <td width="100" align="right" rowspan="<? echo $k; ?>"><? echo number_format($grey_balance,2,'.',''); ?>&nbsp;</td>
                                    <?
										$total_req_qnty+=$row[csf('qnty')];
										$tot_delivery_qnty+=$delivery_qnty;
										$total_grey_bl_qnty+=$grey_balance;
									}
									if($m==0)
									{
										?>
										<td width="100" align="right" rowspan="<? echo $rowspan_color_array[$color_id][$x]; ?>"><? echo number_format($grey_color_qnty,2,'.',''); ?>&nbsp;</td>
										<td width="100" align="center" rowspan="<? echo $rowspan_color_array[$color_id][$x]; ?>"><? if($color_id==0) echo "Select"; else echo $color_array[$color_id]; ?>&nbsp;</td>
										<td width="100" align="right" rowspan="<? echo $rowspan_color_array[$color_id][$x]; ?>"><? echo number_format($wo_qty_color,2,'.','');  ?>&nbsp;</td>
                                        <td width="100" rowspan="<? echo $rowspan_color_array[$color_id][$x]; ?>"><? echo $brand_name_arr[$brand_val];  ?>&nbsp;</td>
										<?
										$total_wo_qty_color+=$wo_qty_color;
									}
									?>
                                    <td width="100"><? echo $lot_val; ?>&nbsp;</td>
									<td width="100" align="right"><? echo number_format($recv_qnty,2,'.',''); ?>&nbsp;</td>
                                    <?
                                    if($m==0)
									{ 
									?>
                                        <td width="100" align="right" rowspan="<? echo $rowspan_color_array[$color_id][$x]; ?>"><? echo number_format($dyed_balance,2,'.','');  ?></td> 
                                    <?
									}
									?>
									<td width="100" align="right"><? echo number_format($issue_qnty_lot,2,'.',''); ?>&nbsp;</td>
                                    <td width="100" align="right"><? $issue_balance=$recv_qnty-$issue_qnty_lot; echo number_format($issue_balance,2,'.',''); ?>&nbsp;</td>
                                    <td><p><? echo $knittinig_party; ?></td>
								</tr>   
							<?  
									$total_color_wise_qnty+=$grey_color_qnty;
									$total_recv_qnty+=$recv_qnty;
									$total_issue+=$issue_qnty_lot;
									$total_issue_balance+=$issue_balance;
									
									$m++;
									$s++;
									$z++;
								}
								$x++;
								$total_dyed_bl_qnty+=$dyed_balance;
							}
							$i++;
						}
					?>
					<tfoot>
						<th colspan="6" align="right">Total</th>
						<th align="right"><?php echo number_format($total_req_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($tot_delivery_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_grey_bl_qnty,2); ?>&nbsp;</th>
                        <th align="right"><?php echo number_format($total_color_wise_qnty,2); ?>&nbsp;</th>
                        <th>&nbsp;</th>
						<th align="right"><?php echo number_format($total_wo_qty_color,2); ?>&nbsp;</th>
                        <th>&nbsp;</th>
                        <th>&nbsp;</th>
						<th align="right"><?php echo number_format($total_recv_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_dyed_bl_qnty,2); ?>&nbsp;</th>
						<th align="right"><?php echo number_format($total_issue,2); ?></th>
                        <th align="right"><?php echo number_format($total_issue_balance,2); ?></th>
                        <th>&nbsp;</th>
					</tfoot>
				</table>
			</div>
		</fieldset>      
	<?	
	}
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
	echo "$total_data####$filename";
	exit();
}
?>
