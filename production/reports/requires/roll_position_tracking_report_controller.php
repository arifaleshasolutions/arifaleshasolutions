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
	echo create_drop_down( "cbo_buyer_name", 150, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select  buyer_id from  lib_buyer_party_type where party_type in (1,3,21,90)) $buyer_cond order by buyer_name","id,buyer_name", 1, "-- Select Buyer --", $selected, "" );     	 
	exit();
}

//--------------------------------------------------------------------------------------------------------------------

/*if($action=="search_popup")
{
	extract($_REQUEST);
	echo load_html_head_contents("Season No Info", "../../../", 1, 1,'','','');
	
	?>
     
	<script>
	
		$(document).ready(function(e) {
            setFilterGrid('tbl_list_search',-1);
        });
		
		var selected_name = new Array;
		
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
			 
			if( jQuery.inArray( str[1], selected_name ) == -1 ) {
				selected_name.push( str[1] );
				
			}
			else {
				for( var i = 0; i < selected_name.length; i++ ) {
					if( selected_name[i] == str[1] ) break;
				}
				selected_name.splice( i, 1 );
			}
			var id = ''; var name = '';
			for( var i = 0; i < selected_name.length; i++ ) {
				name += selected_name[i] + ',';
			}
			
			name = name.substr( 0, name.length - 1 );
			
			$('#hide_season').val( name );
		}
	
    </script>

</head>

<body>
<div align="center">
	<form name="styleRef_form" id="styleRef_form">
		<fieldset style="width:350px;">
        	<input type="hidden" name="hide_season" id="hide_season" value="" />
            <?
				if($buyerID==0)
				{
					if ($_SESSION['logic_erp']["data_level_secured"]==1)
					{
						if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and buyer_name in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
					}
					else $buyer_id_cond="";
				}
				else $buyer_id_cond=" and buyer_name=$buyerID";
				
			if($db_type==0)
		    {
				$sql="select distinct(season) as season from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$companyID and season<>'' $buyer_id_cond order by season";
		    }
			else if($db_type==2)
		    {
				$sql="select distinct(season) as season from wo_po_details_master where status_active=1 and is_deleted=0 and company_name=$companyID and season is not null  $buyer_id_cond order by season";
		    }
			//echo $sql;	
				echo create_list_view("tbl_list_search", "Season", "200","300","280",0, $sql , "js_set_value", "season", "", 1, "0", $arr , "season", "","",'0','',1) ;
			?>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
	exit(); 
}*/


if($action=="report_generate")
{ 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	$company_name=str_replace("'","",$cbo_company_name);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$txt_file_no=str_replace("'","",$txt_file_no);
	$txt_job_no=str_replace("'","",$txt_job_no);
	$txt_inter_ref=str_replace("'","",$txt_inter_ref);
	//$txt_season="%".trim(str_replace("'","",$txt_season))."%";
	
	$company_arr=return_library_array( "select id, company_name from lib_company", "id", "company_name");
	$color_library=return_library_array( "select id, color_name from lib_color", "id", "color_name"  );
	
	$sql_cond="";
	if($txt_file_no!="") $sql_cond=" and b.file_no='$txt_file_no'";
	if($txt_job_no!="") $sql_cond.=" and b.job_no_mst like '%$txt_job_no%'";
	if($txt_inter_ref!="") $sql_cond.=" and b.grouping='$txt_inter_ref'";
	
	
	
	$position_sql=sql_select("select roll_id, po_breakdown_id, 
						(case when entry_form=56 then roll_id else 0 end) as grey_delivery,
						(case when entry_form=58 then roll_id else 0 end) as grey_rcv_store,
						(case when entry_form=61 then roll_id else 0 end) as grey_issue_batch,
						(case when entry_form=62 then roll_id else 0 end) as grey_rcv_batch,
						(case when entry_form=4 then roll_id else 0 end) as finishion,
						(case when entry_form=4 then qnty else 0 end) as finishion_qnty,
						(case when entry_form=67 then roll_id else 0 end) as fin_delivery,
						(case when entry_form=68 then roll_id else 0 end) as fin_rcv_store,
						(case when entry_form=71 then roll_id else 0 end) as fin_issu_cut
					
					from pro_roll_details where status_active=1 and is_deleted=0 and roll_id>0");
	$roll_data_arr=array();				
	foreach($position_sql as $row)
	{
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["grey_delivery"]=$row[csf("grey_delivery")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["grey_rcv_store"]=$row[csf("grey_rcv_store")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["grey_issue_batch"]=$row[csf("grey_issue_batch")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["grey_rcv_batch"]=$row[csf("grey_rcv_batch")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["finishion"]=$row[csf("finishion")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["finishion_qnty"]=$row[csf("finishion_qnty")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["fin_delivery"]=$row[csf("fin_delivery")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["fin_rcv_store"]=$row[csf("fin_rcv_store")];
		$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_breakdown_id")]]["fin_issu_cut"]=$row[csf("fin_issu_cut")];
	}
	$heat_roll=return_library_array("select roll_id from pro_fab_subprocess_dtls where entry_page=32 and roll_id>0","roll_id","roll_id");
	$dyeing_roll=return_library_array("select b.roll_id from pro_fab_subprocess a, pro_batch_create_dtls b where a.entry_form=35 and a.load_unload_id=2 and b.roll_id>0","roll_id","roll_id");
					
	
			
	ob_start();
	?>
    <div style="width:1768px;">
	<fieldset style="width:1768px;">
		<table cellpadding="0" cellspacing="0" width="1750">
			<tr>
			   <td align="center" width="100%" colspan="24" class="form_caption"><? echo $report_title; ?></td>
			</tr>
		</table>	
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1750" class="rpt_table" align="left">
			<thead>
				<tr>
					<th width="40">SL</th>
					<th width="100">Buyer & File No</th>
					<th width="100">Job No & Style Ref</th>
                    <th width="100">Order No</th>
					<th width="80">Roll No</th>
                    <th width="200">Fabric Description</th>
					<th width="60">GSM</th>
                    <th width="60">Dia</th>
                    <th width="60">SL</th>
                    <th width="80">Grey Wgt.</th>
                    <th width="60">Delv. To Store</th>
                    <th width="60">Recv. by Store</th>
                    <th width="60">Issue to Batch</th>
                    <th width="60">Recv. by Batch</th>
                    <th width="60">Heat Stting</th>
                    <th width="60">Dyeing</th>
                    <th width="60">Finishing</th>
                    <th width="80">Finish Wgt.</th>
                    <th width="80">Process Loss</th>
                    <th width="60">Delv. To Store</th>
                    <th width="60">Recv. by Store</th>
                    <th >Issue to Cut</th>
				</tr>
			</thead>
		</table>
		<div style="width:1768px; overflow-y:scroll; max-height:330px;" id="scroll_body">
			<table cellspacing="0" cellpadding="0" border="1" rules="all" width="1750" class="rpt_table" id="table_body">
				<? 
				  	$sql="select p.febric_description_id, p.gsm, p.width as dia, p.stitch_length, a.id as roll_id, a.qnty as grey_qnty, b.id as po_id, b.po_number, b.file_no, b.grouping, c.id as job_id, c.buyer_name, c.job_no_prefix_num, c.job_no, c.style_ref_no
					from pro_grey_prod_entry_dtls p, pro_roll_details a, wo_po_break_down b, wo_po_details_master c
					where p.id=a.dtls_id and a.po_breakdown_id=b.id and b.job_no_mst=c.job_no and a.entry_form=2 and a.status_active=1 and a.is_deleted=0 and c.company_name=$company_name and c.buyer_name=$cbo_buyer_name";
					
					$nameArray=sql_select( $sql);$i=1;
					foreach ($nameArray as $row)
					{
						if ($i%2==0)  
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";
					?>
						<tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor; ?>')" id="tr_<? echo $i; ?>"> 
							<td width="40"><? echo $i; ?></td>
                            <td width="100"><p><? echo $row[csf("buyer_name")]."<br>".$row[csf("file_no")]; ?>&nbsp;</p></td>
                            <td width="100"><p><? echo $row[csf("job_no")]."<br>".$row[csf("style_ref_no")]; ?>&nbsp;</p></td>
                            <td width="100"><p><? echo $row[csf("po_number")]; ?>&nbsp;</p></td>
                            <td width="80"><p><? echo $row[csf("roll_id")]; ?>&nbsp;</p></td>
                            <td width="200"><p><? echo $row[csf("febric_description_id")]; ?>&nbsp;</p></td>
                            <td width="60"><p><? echo $row[csf("gsm")]; ?>&nbsp;</p></td>
                            <td width="60"><p><? echo $row[csf("dia")]; ?>&nbsp;</p></td>
                            <td width="60"><p><? echo $row[csf("stitch_length")]; ?>&nbsp;</p></td>
                            <td width="80" align="right"><? echo number_format($row[csf("grey_qnty")],2); $total_grey_qnty+=$row[csf("grey_qnty")]; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["grey_delivery"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["grey_rcv_store"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["grey_issue_batch"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["grey_rcv_batch"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($heat_roll[$row[csf("roll_id")]]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($dyeing_roll[$row[csf("roll_id")]]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="80" align="right"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion"]>0) echo number_format($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion_qnty"],2); $total_finishing_qnty+=$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion_qnty"]; ?></td>
                            <td width="80" align="right">
							<? 
							$processes_loss=0;
							$processes_loss=$roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion_qnty"]-$row[csf("grey_qnty")];
							if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["finishion_qnty"]>0)
							{
								echo number_format($processes_loss,2);
								$total_processes_loss += $processes_loss;
							}
							
							?>
                            </td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["fin_delivery"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td width="60" align="center" valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["fin_rcv_store"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
                            <td align="center"  valign="middle"><? if($roll_data_arr[$row[csf("roll_id")]][$row[csf("po_id")]]["fin_issu_cut"]>0) echo '<img src="../../img/right_icon.png" height="30px" width="40px;"  />'; else echo '&nbsp;'; ?></td>
						</tr>
						<?
						$i++;
					}
				?>
			</table> 
		</div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="1750" class="rpt_table" id="rpt_table_footer"  align="left">
        	<tfoot>
            	<tr>
                	<th width="40">&nbsp;</th>
					<th width="100">&nbsp;</th>
					<th width="100">&nbsp;</th>
                    <th width="100">&nbsp;</th>
					<th width="80">&nbsp;</th>
                    <th width="200">&nbsp;</th>
					<th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60" align="right">Total:</th>
                    <th width="80" align="right" id="value_total_grey_qnty"><? echo number_format($total_grey_qnty,2); ?></th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th width="80" align="right" id="value_total_finishing_qnty"><? echo number_format($total_finishing_qnty,2); ?></th>
                    <th width="80" align="right" id="value_total_processes_loss"><? echo number_format($total_processes_loss,2); ?></th>
                    <th width="60">&nbsp;</th>
                    <th width="60">&nbsp;</th>
                    <th >&nbsp;</th>
                </tr>
            </tfoot>
        </table>
	</fieldset>
    </div>      
<?
	
	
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
	
	disconnect($con);
	exit();
}

if($action=="color_popup")
{
	echo load_html_head_contents("Report Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);

?>
	<fieldset style="width:840px; margin-left:5px">
        <table border="1" class="rpt_table" rules="all" width="830" cellpadding="0" cellspacing="0">
            <thead>
                <th width="40">SL</th>
                <th width="100">Boby Part</th>
                <th width="80">Color Type</th>
                <th width="110">Construction</th>
                <th width="150">Composition</th>
                <th width="70">GSM</th>
                <th width="70">Fin Dia</th>
                <th width="90">Open/Tube</th>
                <th>Qnty</th>
            </thead>
         </table>
         <div style="width:830px; max-height:270px; overflow-y:scroll" id="scroll_body">
             <table border="1" class="rpt_table" rules="all" width="812" cellpadding="0" cellspacing="0">
                <?
                $i=1; $total_qnty=0;
                $sql="select c.body_part_id, c.color_type_id, c.construction, c.composition, c.gsm_weight, c.width_dia_type, a.dia_width, sum(a.grey_fab_qnty) as qnty from wo_booking_dtls a, wo_booking_mst b, wo_pre_cost_fabric_cost_dtls c where a.booking_no=b.booking_no and b.item_category in(2,13) and a.pre_cost_fabric_cost_dtls_id=c.id and a.job_no=c.job_no and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.po_break_down_id=$po_id and a.fabric_color_id=$color_id group by c.body_part_id, c.color_type_id, c.construction, c.composition, c.gsm_weight, c.width_dia_type, a.dia_width";
                $result=sql_select($sql);
                foreach($result as $row)
                {
                    if ($i%2==0)  
                        $bgcolor="#E9F3FF";
                    else
                        $bgcolor="#FFFFFF";	
                
                    $total_qnty+=$row[csf('qnty')];
                ?>
                    <tr bgcolor="<? echo $bgcolor; ?>" onClick="change_color('tr_<? echo $i; ?>','<? echo $bgcolor;?>')" id="tr_<? echo $i;?>">
                        <td width="40"><? echo $i; ?></td>
                        <td width="100"><p><? echo $body_part[$row[csf('body_part_id')]]; ?>&nbsp;</td>
                        <td width="80"><p><? echo $color_type[$row[csf('color_type_id')]]; ?>&nbsp;</p></td>
                        <td width="110"><p><? echo $row[csf('construction')]; ?>&nbsp;</p></td>
                        <td width="150"><p><? echo $row[csf('composition')]; ?>&nbsp;</p></td>
                        <td width="70"><p><? echo $row[csf('gsm_weight')]; ?>&nbsp;</p></td>
                        <td width="70"><p><? echo $row[csf('dia_width')]; ?>&nbsp;</p></td>
                        <td width="90"><p><? echo $fabric_typee[$row[csf('width_dia_type')]]; ?>&nbsp;</p></td>
                        <td align="right"><? echo number_format($row[csf('qnty')],2,'.',''); ?>&nbsp;</td>
                    </tr>
                <?
                $i++;
                }
                ?>
                <tfoot>
                    <th colspan="8" align="right">Total</th>
                    <th align="right"><? echo number_format($total_qnty,2,'.',''); ?>&nbsp;</th>
                </tfoot>
            </table>
        </div>	
	</fieldset>   
<?
exit();
}
?>