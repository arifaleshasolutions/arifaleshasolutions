<? 
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

require_once('../../../includes/common.php');

$user_id=$_SESSION['logic_erp']['user_id'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

$company_arr=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
$buyer_arr=return_library_array( "select id, short_name from lib_buyer", "id", "short_name"  );
//--------------------------------------------------------------------------------------------------------------------

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 130, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "-- All Buyer --", $selected, "" );     	 
	exit();
}

if($action=="search_popup")
{
	extract($_REQUEST);

	echo load_html_head_contents($tittle." No Info", "../../../", 1, 1,'','','');
	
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
			
			$('#hide_id').val( id );
			$('#hide_no').val( name );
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
                    <th id="search_by_td_up" width="170">Please Enter <? echo $tittle; ?> No </th>
                    <th><input type="reset" name="button" class="formbutton" value="Reset"  style="width:100px;"></th> 
                    <input type="hidden" name="hide_no" id="hide_no" value="" />
                    <input type="hidden" name="hide_id" id="hide_id" value="" />
                </thead>
                <tbody>
                	<tr>
                        <td align="center">
                        	 <? 
								echo create_drop_down( "cbo_buyer_name", 140, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company=$companyID $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name",1, "-- All Buyer--",$buyerID,"",0 );
							?>
                        </td>                 
                        <td align="center">	
                    	<?
						    $search_by_arr=array(1=>"Job No",2=>"Style Ref");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../../') ";							
							echo create_drop_down( "cbo_search_by", 130, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                        </td>     
                        <td align="center" id="search_by_td">				
                            <input type="text" style="width:130px" class="text_boxes" name="txt_search_common" id="txt_search_common" />	
                        </td> 	
                        <td align="center">
                        	<input type="button" name="button" class="formbutton" value="Show" onClick="show_list_view ('<? echo $companyID; ?>'+'**'+document.getElementById('cbo_buyer_name').value+'**'+document.getElementById('cbo_search_by').value+'**'+document.getElementById('txt_search_common').value+'**'+<? echo $type; ?>, 'create_job_booking_no_search_list_view', 'search_div', 'precost_approval_status_report_controller', 'setFilterGrid(\'tbl_list_search\',-1)');" style="width:100px;" />
                    </td>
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

if($action=="create_job_booking_no_search_list_view")
{
	$data=explode('**',$data);
	$company_id=$data[0];
	$search_by=$data[2];
	$search_string="%".trim($data[3])."%";

	  $arr=array (0=>$company_arr,1=>$buyer_arr);
	  if($search_by==1) $search_field="job_no"; else $search_field="style_ref_no";
		if($data[1]==0)
		{
			if ($_SESSION['logic_erp']["data_level_secured"]==1)
			{
				if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
			}
			else $buyer_id_cond="";
		}
		else $buyer_id_cond=" and buyer_name=$data[1]";
		
		$sql= "select id, job_no, company_name, buyer_name, style_ref_no from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$company_id and $search_field like '$search_string' $buyer_id_cond order by job_no";
			
		echo create_list_view("tbl_list_search", "Company,Buyer Name,Job No,Style Ref. No,", "120,120,120","600","240",0, $sql , "js_set_value", "id,job_no", "", 1, "company_name,buyer_name,0,0", $arr , "company_name,buyer_name,job_no,style_ref_no", "",'','0,0,0,0','',1) ;
	
   exit(); 
} 

$tmplte=explode("**",$data);

if ($tmplte[0]=="viewtemplate") $template=$tmplte[1]; else $template=$lib_report_template_array[$_SESSION['menu_id']]['0'];
if ($template=="") $template=1;


if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
 
 	if(str_replace("'","",trim($cbo_date_by))==1)
	{
		if(str_replace("'","",trim($txt_date_from))!="" && str_replace("'","",trim($txt_date_to))!="")
		{
			$date_cond=" and a.costing_date between $txt_date_from and $txt_date_to";
		}
		else
		{
			$date_cond="";
		}
	}
	else if(str_replace("'","",trim($cbo_date_by))==2)
	{
		if(str_replace("'","",trim($txt_date_from))!="" && str_replace("'","",trim($txt_date_to))!="")
		{
			$date_cond=" and a.insert_date 	 between $txt_date_from and $txt_date_to";
		}
		else
		{
			$date_cond="";
		}
	}
	
		$type = str_replace("'","",$cbo_type);
		$buyer_id_cond="";
		
		$txt_job_no=str_replace("'","",$txt_job_no);
		if($txt_job_no=="") $job_cond=""; else $job_cond=" and a.job_no in('".implode("','",explode("*",$txt_job_no))."')";
		if($cbo_buyer_name!=0) $buyer_id_cond=" and B.buyer_name=$cbo_buyer_name"; else  $buyer_id_cond="";

		$dealing_merchant_array = return_library_array("select id, team_member_name from lib_mkt_team_member_info","id","team_member_name");
		$job_dealing_merchant_array = return_library_array("select job_no, dealing_marchant from wo_po_details_master","job_no","dealing_marchant");
		
		/*$po_array=array();
		$poData=sql_select( "select id, po_number, pub_shipment_date from wo_po_break_down");
		foreach($poData as $po_row)
		{
			$po_array[$po_row[csf('id')]]['no']=$po_row[csf('po_number')];
			$po_array[$po_row[csf('id')]]['ship_date']=change_date_format($po_row[csf('pub_shipment_date')]);
		}*/
		
		$designation_array=return_library_array( "select id, custom_designation from lib_designation", "id", "custom_designation" );
		
		$user_name_array=array();
		$userData=sql_select( "select id, user_name, user_full_name, designation from user_passwd");
		foreach($userData as $user_row)
		{
			$user_name_array[$user_row[csf('id')]]['name']=$user_row[csf('user_name')];
			$user_name_array[$user_row[csf('id')]]['full_name']=$user_row[csf('user_full_name')];
			$user_name_array[$user_row[csf('id')]]['designation']=$designation_array[$user_row[csf('designation')]];	
		}
		if($db_type==0)
		{
		$job_details_sql=sql_select("select a.job_no,a.style_ref_no,group_concat(b.po_number)   as po_number, min(b.pub_shipment_date) as min_ship_date from  wo_po_break_down b,wo_po_details_master a where a.job_no=b.job_no_mst group by a.job_no,a.style_ref_no");
	
		}
		else
		{
		$job_details_sql=sql_select("select a.job_no,a.style_ref_no,LISTAGG((cast(b.po_number as varchar2(4000) )), ',') WITHIN GROUP (ORDER BY po_number)   as po_number, min(b.pub_shipment_date) as min_ship_date from  wo_po_break_down b,wo_po_details_master a where a.job_no=b.job_no_mst group by a.job_no,a.style_ref_no");
		}
		$job_details_arr=array();
		foreach($job_details_sql as $inf)
		{
			$job_details_arr[$inf[csf('job_no')]][order_no]=$inf[csf('po_number')];
			$job_details_arr[$inf[csf('job_no')]][min_ship_date]=$inf[csf('min_ship_date')];
			$job_details_arr[$inf[csf('job_no')]][style_ref_no]=$inf[csf('style_ref_no')];
			
		}
		//print_r($job_details_arr);die;
		//$approved_no_array=return_library_array( "select mst_id, max(approved_no) as approved_no from approval_history where entry_form=7 group by mst_id","mst_id","approved_no");
		$approved_no_array=array();
		$queryApp="select entry_form, mst_id, max(approved_no) as approved_no from approval_history where entry_form=15 group by entry_form, mst_id";
		$resultApp=sql_select( $queryApp );
        foreach ($resultApp as $row)
		{
			$approved_no_array[$row[csf('entry_form')]][$row[csf('mst_id')]]=$row[csf('approved_no')];
		}
		//print_r($approved_no_array[15][1105]);
		if($db_type==0)
		{
			$signatory_data_arr=sql_select("select group_concat(case when entry_form=15 then user_id end) as user_id group_concat(case when entry_form=15 and bypass=2 then user_id end) as user_idby from electronic_approval_setup where is_deleted=0");
		}
		else
		{
			$signatory_data_arr=sql_select("select LISTAGG(case when entry_form=15 then user_id end, ',') WITHIN GROUP (ORDER BY user_id) as user_id,  LISTAGG(case when entry_form=15 and bypass=2 then user_id end, ',') WITHIN GROUP (ORDER BY user_id) as user_idby from electronic_approval_setup where is_deleted=0");	
		}
		
		$signatory_main=$signatory_data_arr[0][csf('user_id')];
		$bypass_no_user_id_main=$signatory_data_arr[0][csf('user_idby')];

		$user_approval_array=array(); $user_ip_array=array(); 
		$query="select entry_form, mst_id, approved_no, approved_by, approved_date, user_ip from approval_history where entry_form =15";
		$result=sql_select( $query );
        foreach ($result as $row)
		{
			//$user_approval_array[$row[csf('mst_id')]][$row[csf('approved_no')]][$row[csf('approved_by')]]=$row[csf('approved_date')];
			$user_approval_array[$row[csf('mst_id')]][$row[csf('approved_no')]][$row[csf('approved_by')]][$row[csf('entry_form')]]=$row[csf('approved_date')];
			$user_ip_array[$row[csf('mst_id')]][$row[csf('approved_no')]][$row[csf('approved_by')]][$row[csf('entry_form')]]=$row[csf('user_ip')];
		}
		
		ob_start();
		?>
        <fieldset style="width:1580px;">
        	<table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                   <td align="center" width="100%" colspan="13" style="font-size:16px"><strong><? echo $report_title; ?></strong></td>
                </tr>
                <tr>
                   <td align="center" width="100%" colspan="13" style="font-size:16px"><strong><? echo $company_library[str_replace("'","",$cbo_company_name)]; ?></strong></td>
                </tr>
            </table>	
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1560" class="rpt_table" >
                <thead>
                    <th width="40">SL</th>
                    <th width="100">Job No</th>
                    <th width="80">Buyer Name</th>
                    <th width="110">Dealing Merchant</th>
                    <th width="50">Image</th>
                    <th width="50">File</th>
                    <th width="170">Order No</th>
                    <th width="80">Shipment Date (Min)</th>
                    <th width="120">Costing Date</th>
                    
                    <th width="130">Signatory</th>
                    <th width="130">Designation</th>
                    <th width="100">IP Address</th>
                    <th width="100">Approval Date</th>
                    <th width="100">Approval Time</th>
                    <th>Approve No</th>
                </thead>
            </table>
			<div style="width:1560px; overflow-y:scroll; max-height:330px;" id="scroll_body">
                <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1542" class="rpt_table" id="tbl_list_search">
                    <tbody>
                        <? 
							$i=1; //$signatory=explode(",",$signatory); $rowspan=count($signatory);
							$signatory_main=explode(",",$signatory_main); $rowspanMain=count($signatory_main);
							$bypass_no_user_id_main=explode(",",$bypass_no_user_id_main);
							
							if($type==2) $approved_cond=" and a.approved=1"; else $approved_cond="";
							
							$sql="select a.id,b.company_name, b.buyer_name,a.costing_date, a.job_no, a.approved, a.insert_date from  wo_pre_cost_mst a, wo_po_details_master b where a.job_no=b.job_no and b.company_name=$cbo_company_name   and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.ready_to_approved=1 $buyer_id_cond  $job_cond $approved_cond $date_cond  group by a.id,b.company_name, b.buyer_name,a.costing_date, a.job_no, a.approved, a.insert_date order by a.insert_date desc";
							//echo $sql;
					/*		
							$sql="select a.id, b.company_id, a.booking_no, b.buyer_id,a.costing_date, a.booking_no_prefix_num, a.job_no, a.po_break_down_id, a.item_category, a.fabric_source, a.booking_type, a.is_short, a.is_approved, a.insert_date, a.booking_date from  wo_pre_cost_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and b.company_id=$cbo_company_name and a.item_category in(2,3,13) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.ready_to_approved=1 and b.fin_fab_qnty>0 $buyer_id_cond $booking_cond $job_cond $approved_cond $date_cond $booking_type_cond group by a.id, a.company_id, a.booking_no, a.buyer_id, a.booking_no_prefix_num, a.job_no, a.po_break_down_id, a.item_category, a.fabric_source, a.booking_type, a.is_short, a.is_approved, a.insert_date, a.booking_date order by a.insert_date desc";*/
							//echo $sql;
                            $nameArray=sql_select( $sql);
                            foreach ($nameArray as $row)
                            {
								$full_approval='';
								
										$booking_type_text="Main"; 
										$signatory=$signatory_main;
										$rowspan=$rowspanMain;
										
										$full_approval=true;
										foreach($bypass_no_user_id_main as $uId)
										{
											$approvedStatus=$user_approval_array[$row[csf('id')]][$approved_no_array[15][$row[csf('id')]]][$uId][15];
											if($approvedStatus=="")
											{
												$full_approval=false;
												break;
											}
										}
									
								
								
								if((($type==1 && $full_approval==false) || $row[csf('approved')]==0) || ($type==2 && $full_approval==true))
								{
									if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
									
									$dealing_merchant=$dealing_merchant_array[$job_dealing_merchant_array[$row[csf('job_no')]]];
									$z=0; 
									foreach($signatory as $val)
									{
									?>
										<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
										<?
										if($z==0)
										{
											if(str_replace("'","",trim($cbo_date_by))==1)
											{
												$date_all="C Date : ".change_date_format($row[csf('costing_date')]);
											}
											else if(str_replace("'","",trim($cbo_date_by))=='2')
											{
												$insert_date=$row[csf('insert_date')];
												$date_all="In Date: ".date("d-m-Y",strtotime($insert_date)); 
											}
										?>
											<td width="40" rowspan="<? echo $rowspan; ?>"><? echo $i; ?></td>
											<td width="100" rowspan="<? echo $rowspan; ?>" align="center"><p><a href="##" onClick="generate_report(<? echo $cbo_company_name; ?>,'<? echo $row[csf('job_no')]; ?>',<? echo $row[csf('buyer_name')]; ?>,'<? echo $job_details_arr[$row[csf('job_no')]][style_ref_no]; ?>','<? echo $row[csf('costing_date')]; ?>','preCostRpt')"  ><? echo $row[csf('job_no')]; ?></a></p></td>
											<td width="80" rowspan="<? echo $rowspan; ?>"><p><? echo $buyer_arr[$row[csf('buyer_name')]]; ?>&nbsp;</p></td>
                                            <td width="110" rowspan="<? echo $rowspan; ?>"><p><? echo $dealing_merchant; ?>&nbsp;</p></td>
                                            <td width="50" rowspan="<? echo $rowspan; ?>" align="center"><a href="##" onClick="openImgFile('<? echo $row[csf('job_no')];?>','img');">View</a></td>
                                            <td width="50" rowspan="<? echo $rowspan; ?>" align="center"><a href="##" onClick="openImgFile('<? echo $row[csf('job_no')];?>','file');">View</a></td>
											<td width="170" rowspan="<? echo $rowspan; ?>">
                                            	<p>
                                                	<?
														if($type==2)
														{
														?>
                                                			<a href="##" onClick="generate_report(<? echo $cbo_company_name; ?>,'<? echo $row[csf('job_no')]; ?>',<? echo $row[csf('buyer_name')]; ?>,'<? echo $job_details_arr[$row[csf('job_no')]][style_ref_no]; ?>','<? echo $row[csf('costing_date')]; ?>','preCostRpt2')"  ><? echo $job_details_arr[$row[csf('job_no')]][order_no]; ?></a>
                                                		<?
														}
														else
														{
															echo $job_details_arr[$row[csf('job_no')]][order_no];
														}
													?>
                                                </p>
                                            </td>
                                            <td width="80" rowspan="<? echo $rowspan; ?>" align="center"><p><? echo  $job_details_arr[$row[csf('job_no')]][min_ship_date]; ?></p></td>
											<td width="120" rowspan="<? echo $rowspan; ?>">
												<p>
                                                	<?
														if($type==2)
														{
														?>
                                                			<a href="##" onClick="generate_report(<? echo $cbo_company_name; ?>,'<? echo $row[csf('job_no')]; ?>',<? echo $row[csf('buyer_name')]; ?>,'<? echo $job_details_arr[$row[csf('job_no')]][style_ref_no]; ?>','<? echo $row[csf('costing_date')]; ?>','bomRpt')"  ><? echo $row[csf('costing_date')]; ?></a>
                                                		<?
														}
														else
														{
														echo 	$row[csf('costing_date')];
														}
													?>
                                                	
                                                </p>
											</td>
                                            
										<?
										}
										
										$approved_no=''; $user_ip='';
									
											$approval_date=$user_approval_array[$row[csf('id')]][$approved_no_array[15][$row[csf('id')]]][$val][15];
											$user_ip=$user_ip_array[$row[csf('id')]][$approved_no_array[15][$row[csf('id')]]][$val][15];
											if($approval_date!="") $approved_no=$approved_no_array[15][$row[csf('id')]];
										
										
										$date=''; $time=''; 
										if($approval_date!="") 
										{
											$date=date("d-M-Y",strtotime($approval_date)); 
											$time=date("h:i:s A",strtotime($approval_date)); 
										}
										?>
											<td width="130"><p><? echo $user_name_array[$val]['full_name']; ?>&nbsp;</p></td>
                                            <td width="130"><p><? echo $user_name_array[$val]['designation']; ?>&nbsp;</p></td>
                                            <td width="100" align="center"><p><? echo $user_ip; ?>&nbsp;</p></td>
											<td width="100" align="center"><p><? if($row[csf('approved')]!=0) echo $date; ?>&nbsp;</p></td>
											<td width="100" align="center"><p><? if($row[csf('approved')]!=0) echo $time; ?>&nbsp;</p></td>
											<td><p>&nbsp;<? if($row[csf('approved')]!=0) echo $approved_no; ?>&nbsp;</p></td>
										</tr>
									<?
										$z++;
									}
								$i++;
								}
							}
							?>
                    </tbody>
                </table>
			</div>
      	</fieldset>      
	<?
	
	
	foreach (glob("$user_name*.xls") as $filename) 
	{
		if( @filemtime($filename) < (time()-$seconds_old) )
		@unlink($filename);
	}
	//---------end------------//
	$name=time();
	$filename=$user_name."_".$name.".xls";
	$create_new_doc = fopen($filename, 'w');
	$is_created = fwrite($create_new_doc,ob_get_contents());
	$filename="requires/".$user_name."_".$name.".xls";
	echo "$total_data####$filename";
	exit();
 	
}

if($action=="img")
{
	echo load_html_head_contents("Image View", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
?>
	<fieldset style="width:600px; margin-left:5px">
		<div style="width:100%; word-wrap:break-word" id="scroll_body">
             <table border="0" rules="all" width="100%" cellpadding="2" cellspacing="2">
             	<tr>
					<?
					$i=0;
                    $sql="select image_location from common_photo_library where master_tble_id='$job_no' and form_name='knit_order_entry' and file_type=1";
                    $result=sql_select($sql);
                    foreach($result as $row)
                    {
						$i++;
                    ?>
                    	<td align="center"><img width="300px" height="180px" src="../../../<? echo $row[csf('image_location')];?>" /></td>
                    <?
						if($i%2==0) echo "</tr><tr>";
                    }
                    ?>
                </tr>
            </table>
        </div>	
	</fieldset>     
<?
exit();
}

if($action=="file")
{
	echo load_html_head_contents("File View", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
?>
	<fieldset style="width:600px; margin-left:5px">
		<div style="width:100%; word-wrap:break-word" id="scroll_body">
             <table border="0" rules="all" width="100%" cellpadding="2" cellspacing="2">
             	<tr>
					<?
					$i=0;
                    $sql="select image_location from common_photo_library where master_tble_id='$job_no' and form_name='knit_order_entry' and file_type=2";
                    $result=sql_select($sql);
                    foreach($result as $row)
                    {
						$i++;
                    ?>
                    	<td width="100" align="center"><a href="../../../<? echo $row[csf('image_location')]; ?>"><img width="89" height="97" src="../../../file_upload/blank_file.png"><br>File-<? echo $i; ?></a></td>
                    <?
						if($i%6==0) echo "</tr><tr>";
                    }
                    ?>
                </tr>
            </table>
        </div>	
	</fieldset>     
<?
exit();
}

?>