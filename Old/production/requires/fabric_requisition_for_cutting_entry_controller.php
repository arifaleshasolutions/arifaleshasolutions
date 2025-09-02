
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if($action=="layPlan_popup")
{
  	echo load_html_head_contents("Cut and Lay Info","../../", 1, 1, '','1','');
	extract($_REQUEST);
?>
	<script>
		function js_set_cutting_value(strCon ) 
		{
			var data=strCon.split("_");
			document.getElementById('hidden_lay_plan_id').value=data[0];
			document.getElementById('hidden_layPlan_no').value=data[1];
			parent.emailwindow.hide();
		}
    </script>
</head>
<body>
<div align="center" style="width:100%; overflow-y:hidden;" >
	<form name="searchorderfrm_1"  id="searchorderfrm_1" autocomplete="off">
		<table width="750" cellspacing="0" cellpadding="0" border="1" rules="all" class="rpt_table" align="center">
            <thead>
                <tr>                	 
                    <th>Cutting No</th>
                    <th>Job No</th>
                    <th>Order No</th>
                    <th>Plan Start Date Range</th>
                    <th>
                    	<input type="reset" name="re_button" id="re_button" value="Reset" style="width:100px" class="formbutton"  />
                        <input type="hidden" id="hidden_lay_plan_id" name="hidden_lay_plan_id" />
                        <input type="hidden" id="hidden_layPlan_no" name="hidden_layPlan_no" />
                    </th>           
                </tr>
            </thead>
            <tbody>
				<tr class="general">                    
                    <td>
                    	<input type="text" id="txt_cut_no" name="txt_cut_no" style="width:120px"  class="text_boxes"/>
                    </td>
                    <td>
                    	<input name="txt_job_search" id="txt_job_search" class="text_boxes" style="width:120px"  />
                    </td>
                    <td>
                    	<input name="txt_order_search" id="txt_order_search" class="text_boxes" style="width:120px"  />
                    </td>
                    <td width="250">
                       <input name="txt_date_from" id="txt_date_from" class="datepicker" style="width:100px" placeholder="From Date" />
                       <input name="txt_date_to" id="txt_date_to" class="datepicker" style="width:100px" placeholder="To Date" />
                    </td>
                    <td>
                           <input type="button" name="btn_show" class="formbutton" value="Show" onClick="show_list_view ( <? echo $company_id; ?>+'_'+document.getElementById('txt_cut_no').value+'_'+document.getElementById('txt_job_search').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_year_selection').value+'_'+document.getElementById('txt_order_search').value, 'create_cutting_search_list_view', 'search_div', 'fabric_requisition_for_cutting_entry_controller', 'setFilterGrid(\'list_view\',-1)')" style="width:100px;" />				
                    </td>
                 </tr>
        		 <tr>                  
                    <td align="center" height="40" valign="middle" colspan="5">
                        <? echo load_month_buttons(1);  ?>
                    </td>
                </tr>   
            </tbody>
         </tr>         
      </table> 
     <div align="center" valign="top" style="margin-top:5px" id="search_div"> </div>  
  </form>
</div>    
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_cutting_search_list_view")
{
    $ex_data = explode("_",$data);
	$company = $ex_data[0];	
	$cutting_no = $ex_data[1];
	$job_no = $ex_data[2];
	$from_date = $ex_data[3];
	$to_date = $ex_data[4];
	$cut_year= $ex_data[5];
	$order_no= $ex_data[6];

    if($db_type==2) 
	{
		 $year_cond=" and TO_CHAR(a.insert_date,'YYYY')=$cut_year"; 
		 $year=" TO_CHAR(a.insert_date,'YYYY') as year ";
	}
    else if($db_type==0) 
	{ 
		$year_cond=" and year(a.insert_date)=$cut_year"; 
		$year=" year(a.insert_date) as year ";
	}
	
	if(str_replace("'","",$company)==0) $conpany_cond=""; else $conpany_cond="and a.company_id=".str_replace("'","",$company)."";
	if(str_replace("'","",$cutting_no)=="") $cut_cond=""; else $cut_cond="and a.cut_num_prefix_no='".str_replace("'","",$cutting_no)."'  $year_cond";
	if(str_replace("'","",$job_no)=="") $job_cond=""; else $job_cond="and b.job_no_prefix_num='".str_replace("'","",$job_no)."'";
	if(str_replace("'","",$order_no)=="") $order_cond=""; else $order_cond="and c.po_number like '%".trim($order_no)."%' ";
	
	if($from_date!="" && $to_date!="" )
	{
		if($db_type==0)
		{
			$sql_cond= " and entry_date between '".change_date_format($from_date,'yyyy-mm-dd')."' and '".change_date_format($to_date,'yyyy-mm-dd')."'";
		}
		else if($db_type==2)
		{
			$sql_cond= " and entry_date between '".change_date_format($from_date,'yyyy-mm-dd','-',1)."' and '".change_date_format($to_date,'yyyy-mm-dd','-',1)."'";
		}
	}
	
	$table_no_arr=return_library_array("select id,table_no from lib_cutting_table",'id','table_no');

	if($db_type==0) $order_no="group_concat(c.po_number) as order_no"; else $order_no="LISTAGG(cast(c.po_number as varchar2(4000)), ',') WITHIN GROUP (ORDER BY c.id) as order_no";
	$sql_order="select a.id, a.cutting_no, a.cut_num_prefix_no, a.table_no, a.job_no, a.entry_date, $order_no, $year FROM ppl_cut_lay_mst a,wo_po_details_master b, wo_po_break_down c, ppl_cut_lay_dtls d where a.id=d.mst_id and a.job_no=b.job_no and b.job_no=c.job_no_mst and c.id=d.order_id $conpany_cond $cut_cond $job_cond $sql_cond $order_cond group by a.id, a.cutting_no, a.cut_num_prefix_no, a.table_no, a.job_no, a.entry_date, a.insert_date order by a.id";
	$result=sql_select($sql_order);  
?>
	<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="740">
        <thead>
            <th width="40">SL</th>
            <th width="90">Cut No</th>
            <th width="70">Year</th>
            <th width="80">Table No</th>
            <th width="120">Job No</th>
            <th width="200">Order No</th>
            <th>Entry Date</th>
        </thead>
    </table>
    <div style="width:740px; max-height:200px; overflow-y:scroll" id="list_container" align="left"> 
        <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="720" id="list_view">  
            <? 
            $i=1; 
            foreach($result as $row)
            {
                if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
             ?>
                <tr bgcolor="<? echo $bgcolor; ?>" style="cursor:pointer" onClick="js_set_cutting_value('<? echo $row[csf('id')]."_".$row[csf('cutting_no')]; ?>');">
                	<td width="40"><? echo $i; ?></td>
                    <td width="85" style="padding-left:5px"><? echo $row[csf('cut_num_prefix_no')]; ?></td>
                    <td width="70" align="center"><? echo $row[csf('year')]; ?></td>
                    <td width="78" style="padding-left:2px"><? echo $table_no_arr[$row[csf('table_no')]]; ?>&nbsp;</td>
                    <td width="120" align="center"><? echo $row[csf('job_no')]; ?></td>
                    <td width="200"><p><? echo implode(",",array_unique(explode(",",$row[csf('order_no')]))); ?><p></td>
                    <td align="center"><? echo change_date_format($row[csf('entry_date')]); ?>&nbsp;</td>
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


if ($action=="po_popup")
{
	echo load_html_head_contents("Fabric Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?> 
	<script>
		
		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function check_all_data(is_checked)
		{
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;
			tbl_row_count = tbl_row_count - 1;

			for( var i = 1; i <= tbl_row_count; i++ ) {
				//js_set_value( i );
				if(is_checked==true)
				{
					document.getElementById( 'search' + i ).style.backgroundColor='yellow';
				}
				else
				{
					document.getElementById( 'search' + i ).style.backgroundColor='#FFFFCC';	
				}
			}
		}
		
		function js_set_value( str) 
		{
			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );
		}
		
		function reset_hide_field()
		{
			$('#hidden_data').val( '' );
		}
		
		function fnc_close()
		{
			var hidden_data='';
			
			$("#tbl_list_search").find('tr:not(:first)').each(function()
			{
				var tr_id = $(this).attr("id");
				//var bgColor=$(this).css("background-color");bg
				var bgColor=document.getElementById(tr_id).style.backgroundColor;
				if(bgColor=='yellow')
				{
					var buyerId=$(this).find('input[name="buyerId[]"]').val();
					var programBookingId=$(this).find('input[name="programBookingId[]"]').val();
					var poId=$(this).find('input[name="poId[]"]').val();
					var deterId=$(this).find('input[name="deterId[]"]').val();
					var colorId=$(this).find('input[name="colorId[]"]').val();
					var countId=$(this).find('input[name="countId[]"]').val();
					var reqQty=$(this).find('input[name="reqQty[]"]').val();
					var receiveBasisId=$(this).find('input[name="receiveBasisId[]"]').val();
					var receiveBasis=$(this).find('input[name="receiveBasis[]"]').val();
					var progBookNo=$(this).find('input[name="progBookNo[]"]').val();
					var totReqnQty=$(this).find('input[name="totReqnQty[]"]').val();
					var balance=$(this).find('input[name="balance[]"]').val();
					
					var data='';
					$(this).find('td:not(:first-child)').each (function() 
					{
						data+="**"+$(this).text();
					});
					
					if(hidden_data=="")
					{
						hidden_data=buyerId+"**"+poId+"**"+programBookingId+"**"+deterId+"**"+colorId+"**"+countId+"**"+reqQty+"**"+receiveBasisId+"**"+receiveBasis+data+"**"+progBookNo+"**"+totReqnQty+"**"+balance;
					}
					else
					{
						hidden_data+="_"+buyerId+"**"+poId+"**"+programBookingId+"**"+deterId+"**"+colorId+"**"+countId+"**"+reqQty+"**"+receiveBasisId+"**"+receiveBasis+data+"**"+progBookNo+"**"+totReqnQty+"**"+balance;
					}
					//alert(hidden_data);
				}
			});
			
			$('#hidden_data').val( hidden_data );
			parent.emailwindow.hide();
		}
    </script>

</head>

<body>
<div align="center" style="width:985px;">
	<form name="searchwofrm" id="searchwofrm" autocomplete=off>
		<fieldset style="width:980px; margin-left:2px">
		<legend>Enter search words</legend>           
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="700" class="rpt_table">
                <thead>
                    <th>Buyer</th>
                    <th>Job Year</th>
                    <th>Job No</th>
                    <th>Order No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    	<input type="hidden" name="hidden_data" id="hidden_data" class="text_boxes" value=""> 
                    </th> 
                </thead>
                <tr class="general">
                	<td>
                    	<?
							echo create_drop_down( "cbo_buyer_name", 150, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- All Buyer --", $selected, "",$data[0] ); 
						?>       
                    </td>
                    <td>
						<?
							echo create_drop_down( "cbo_year", 80, create_year_array(),"", 1,"-- All --", date("Y",time()), "",0,"" );
						?>
                    </td>
                    <td><input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes_numeric" style="width:100px" /></td>
                    <td>				
                        <input type="text" name="txt_order_no" id="txt_order_no" style="width:100px" class="text_boxes" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( <? echo $company_id; ?>+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('cbo_year').value+'_'+document.getElementById('txt_job_no').value+'_'+document.getElementById('txt_order_no').value, 'create_fabric_search_list_view', 'search_div', 'fabric_requisition_for_cutting_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);reset_hide_field();')" style="width:100px;" />
                     </td>
                </tr>
			</table>
			<div style="margin-top:10px;" id="search_div" align="left"></div> 
		</fieldset>
	</form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_fabric_search_list_view")
{
	$data = explode("_",$data);
	
	$company_id =$data[0];
	$buyer_id =$data[1];
	$cbo_year=trim($data[2]);
	$job_no=trim($data[3]);
	$order_no=trim($data[4]);
	
	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$sizeArr=return_library_array( "select id, size_name from lib_size",'id','size_name');
	
	if($buyer_id==0)
	{
		if ($_SESSION['logic_erp']["data_level_secured"]==1)
		{
			if($_SESSION['logic_erp']["buyer_id"]!="") $buyer_id_cond=" and a.buyer_id in (".$_SESSION['logic_erp']["buyer_id"].")"; else $buyer_id_cond="";
		}
		else
		{
			$buyer_id_cond="";
		}
	}
	else
	{
		$buyer_id_cond=" and a.buyer_id=$buyer_id";
	}
	
	$job_no_cond="";
	if($job_no!="")
	{
		$job_no_cond=" and a.job_no_prefix_num=$job_no";
	}

	$year_cond="";
	if($cbo_year!=0) 
	{
		if($db_type==0) $year_cond=" and YEAR(a.insert_date)=$cbo_year";
		else if($db_type==2) $year_cond=" and to_char(a.insert_date,'YYYY')=$cbo_year";
	}
	
	$po_cond="";
	if($order_no!="")
	{
		$po_cond=" and b.po_number like '".$order_no."'%";
	}
	
	if($db_type==2) 
	{
		 $year=" TO_CHAR(a.insert_date,'YYYY') as year ";
		 $null_cond="NVL";
	}
    else if($db_type==0) 
	{ 
		$year=" year(a.insert_date) as year ";
		$null_cond="IFNULL";
	}
	
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
		$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
		$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
	}
	
	/*$reqn_qnty_array=array();
	$reqnData=sql_select("select receive_basis, program_booking_pi_id, po_id, prod_id, determination_id, lot, count, color_id, sum(reqn_qty) as qnty from pro_fab_reqn_for_batch_dtls where status_active=1 and is_deleted=0 group by receive_basis, program_booking_pi_id, po_id, prod_id, determination_id, lot, count, color_id");
	foreach($reqnData as $row)
	{
		$reqn_qnty_array[$row[csf('receive_basis')]][$row[csf('program_booking_pi_id')]][$row[csf('po_id')]][$row[csf('prod_id')]][$row[csf('determination_id')]][$row[csf('lot')]][$row[csf('count')]][$row[csf('color_id')]]=$row[csf('qnty')];
	}*/
	
	$sql = "select a.job_no, a.job_no_prefix_num, a.buyer_name, $year, b.id, b.po_number, c.item_number_id as item_id, c.color_number_id as color_id, $null_cond(c.size_number_id,0) as size_id, e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width, sum((d.cons/d.pcs)*c.plan_cut_qnty) as budget_qty from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c, wo_pre_cos_fab_co_avg_con_dtls d, wo_pre_cost_fabric_cost_dtls e where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.po_break_down_id=d.po_break_down_id and c.color_number_id=d.color_number_id and c.size_number_id=d.gmts_sizes and d.pre_cost_fabric_cost_dtls_id=e.id and c.job_no_mst=e.job_no and c.item_number_id=e.item_number_id and a.is_deleted=0 and a.status_active=1 and a.company_name=$company_id $buyer_id_cond $job_no_cond $year_cond $po_cond group by a.job_no, a.job_no_prefix_num, a.buyer_name,a.insert_date, b.id, b.po_number, c.item_number_id, c.color_number_id, nvl(c.size_number_id,0) , e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width";		  
	echo $sql;					  
	//$result = sql_select($sql);
	?>
	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table">
		<thead>
			<th width="30">SL</th>
			<th width="55">Buyer</th>
            <th width="50">Job Year</th>
			<th width="60">Job No</th>
			<th width="80">Order No</th>
            <th width="90">Gmts. Item</th>
            <th width="80">Body part</th>
			<th width="140">Const/Composition</th>
			<th width="40">GSM</th>
			<th width="40">Dia</th>
			<th width="70">Gmts. Color</th>
			<th width="60">Size</th>
			<th width="70">Budget Qty</th>
			<th>Reqn. Qty</th>
		</thead>
	</table>
	<div style="width:100%; max-height:250px; overflow-y:scroll" id="list_container_batch" align="left">	 
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="100%" class="rpt_table" id="tbl_list_search">  
		<?
			$i=1;
			foreach ($result as $row)
			{  
				if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				
				$yarn_count='';
				$yarn_count_id=array_unique(explode(',',$row[csf('yarn_count')]));
				foreach($yarn_count_id as $id)
				{
					if($id>0)
					{
						if($yarn_count=='') $yarn_count=$yarncount[$id]; else $yarn_count.=", ".$yarncount[$id];
					}
				}	
				
				$reqQty=0; $progBookNo=''; 
				if($recieve_basis==1)
				{
					$progBookNo=$program_bookingNo_array[$row[csf('booking_id')]];
					$reqQty=$program_qnty_array[$row[csf('po_breakdown_id')]][$row[csf('booking_id')]][$row[csf('febric_description_id')]][$row[csf('gsm')]][$row[csf('width')]];	
				}
				elseif($recieve_basis==2)
				{
					if($row[csf('type')]==0)
					{
						$reqQty=$booking_qnty_array[$row[csf('po_breakdown_id')]][$row[csf('booking_no')]][$row[csf('febric_description_id')]][$row[csf('gsm')]][$row[csf('width')]];
					}
					else
					{
						$reqQty=$samp_booking_qnty_array[$row[csf('booking_no')]][$row[csf('febric_description_id')]][$row[csf('gsm')]][$row[csf('width')]];
					}
				} 
				
				$totReqnQty=$reqn_qnty_array[$recieve_basis][$row[csf('booking_id')]][$row[csf('po_breakdown_id')]][$row[csf('prod_id')]][$row[csf('febric_description_id')]][$row[csf('yarn_lot')]][$row[csf('yarn_count')]][$row[csf('color_id')]];
				
				$reqQty=number_format($reqQty,2,'.','');
				$totReqnQty=number_format($totReqnQty,2,'.','');
				$balance=number_format($reqQty-$totReqnQty,2,'.','');
				
			?>
				<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i; ?>" onClick="js_set_value(<? echo $i; ?>)"> 
					<td width="30">
						<? echo $i; ?>
						<input type="hidden" name="buyerId[]" id="buyerId<? echo $i; ?>" value="<? echo $row[csf('buyer_id')]; ?>"/>
						<input type="hidden" name="poId[]" id="poId<? echo $i; ?>" value="<? echo $row[csf('po_breakdown_id')]; ?>"/>
						<input type="hidden" name="deterId[]" id="deterId<? echo $i; ?>" value="<? echo $row[csf('febric_description_id')]; ?>"/>
						<input type="hidden" name="colorId[]" id="colorId<? echo $i; ?>" value="<? echo $row[csf('color_id')]; ?>"/>
						<input type="hidden" name="countId[]" id="countId<? echo $i; ?>" value="<? echo $row[csf('yarn_count')]; ?>"/>
						<input type="hidden" name="reqQty[]" id="reqQty<? echo $i; ?>" value="<? echo $reqQty; ?>"/>
                        <input type="hidden" name="programBookingId[]" id="programBookingId<? echo $i; ?>" value="<? echo $row[csf('booking_id')]; ?>"/>
                        <input type="hidden" name="receiveBasisId[]" id="receiveBasisId<? echo $i; ?>" value="<? echo $recieve_basis; ?>"/>
                        <input type="hidden" name="receiveBasis[]" id="receiveBasis<? echo $i; ?>" value="<? echo $basis_arr[$recieve_basis]; ?>"/>
                        <input type="hidden" name="progBookNo[]" id="progBookNo<? echo $i; ?>" value="<? echo $progBookNo; ?>"/>
                        <input type="hidden" name="totReqnQty[]" id="totReqnQty<? echo $i; ?>" value="<? echo $totReqnQty; ?>"/>
                        <input type="hidden" name="balance[]" id="balance<? echo $i; ?>" value="<? echo $balance; ?>"/>
					</td>
					<td width="90"><p><? echo $row[csf('booking_no')]; ?></p></td>
					<td width="55"><p><? echo $buyer_arr[$row[csf('buyer_id')]]; ?></p></td>
					<td width="80"><p><? echo $row[csf('job_no_mst')]; ?></p></td>
					<td width="100"><p><? echo $row[csf('po_number')]; ?></p></td>
					<td width="80"><p><? echo $constructtion_arr[$row[csf('febric_description_id')]]; ?></p></td>
					<td width="130"><p><? echo $composition_arr[$row[csf('febric_description_id')]]; ?></p></td>
					<td width="40"><p><? echo $row[csf('gsm')]; ?></p></td>
					<td width="40"><p><? echo $row[csf('width')]; ?></p></td>
					<td width="70"><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
					<td width="70"><p><? echo $yarn_count; ?></p></td>
					<td width="70"><p><? echo $row[csf('yarn_lot')]; ?></p></td>
					<td><p><? echo $row[csf('prod_id')]; ?></p></td>
				</tr>
			<?
			$i++;
			}
			?>
		</table>
	</div>
	<table width="900" cellspacing="0" cellpadding="0" border="1" align="center">
		<tr>
			<td align="center" height="30" valign="bottom">
				<div style="width:100%"> 
					<div style="width:45%; float:left" align="left">
						<input type="checkbox" name="check_all" id="check_all" onClick="check_all_data(this.checked)" /> Check / Uncheck All
					</div>
					<div style="width:55%; float:left" align="left">
						<input type="button" name="close" onClick="fnc_close();" class="formbutton" value="Close" style="width:100px" />
					</div>
				</div>
			</td>
		</tr>
	</table>
	<?	
	exit();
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
		
		if($db_type==0) $year_cond="YEAR(insert_date)"; 
		else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
		else $year_cond="";//defined Later
		
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FRB', date("Y",time()), 5, "select reqn_number_prefix, reqn_number_prefix_num from pro_fab_reqn_for_batch_mst where company_id=$cbo_company_id and $year_cond=".date('Y',time())." order by id desc ", "reqn_number_prefix","reqn_number_prefix_num"));
		$id=return_next_id( "id", "pro_fab_reqn_for_batch_mst", 1 ) ;
				 
		$field_array="id,reqn_number_prefix,reqn_number_prefix_num,reqn_number,company_id,location_id,reqn_date,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',".$cbo_company_id.",".$cbo_location_name.",".$txt_requisition_date.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$field_array_dtls="id, mst_id, receive_basis, program_booking_pi_no, program_booking_pi_id, po_id, buyer_id, job_no, prod_id, determination_id, lot, count, color_id, reqn_qty, remarks, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_fab_reqn_for_batch_dtls", 1 );

		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$receiveBasis="receiveBasis".$j;
			$poId="poId".$j;
			$buyerId="buyerId".$j;
			$job="job".$j;
			$programNo="programNo".$j;
			$bookingNo="bookingNo".$j;
			$programBookingId="programBookingId".$j;
			$prodId="prodId".$j;
			$deterId="deterId".$j;
			$colorId="colorId".$j;
			$lot="lot".$j;
			$countId="countId".$j;
			$reqsnQty="reqsnQty".$j;
			$remarks="remarks".$j;
			
			if($$receiveBasis==1) $program_booking_pi_no=$$programNo; else $program_booking_pi_no=$$bookingNo;

			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$dtls_id.",".$id.",".$$receiveBasis.",'".$program_booking_pi_no."','".$$programBookingId."','".$$poId."','".$$buyerId."','".$$job."','".$$prodId."','".$$deterId."','".$$lot."','".$$countId."','".$$colorId."','".$$reqsnQty."','".$$remarks."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			$dtls_id = $dtls_id+1;
		}
		
		//echo "10**insert into pro_fab_reqn_for_batch_mst (".$field_array.") values ".$data_array;die;
		$rID=sql_insert("pro_fab_reqn_for_batch_mst",$field_array,$data_array,0);
		$rID2=sql_insert("pro_fab_reqn_for_batch_dtls",$field_array_dtls,$data_array_dtls,1);
		//echo "10**".$rID."&&".$rID2;die;

		if($db_type==0)
		{
			if($rID && $rID2)
			{
				mysql_query("COMMIT");  
				echo "0**".$id."**".$new_mrr_number[0];
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**0";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2)
			{
				oci_commit($con);  
				echo "0**".$id."**".$new_mrr_number[2];
			}
			else
			{
				oci_rollback($con);
				echo "5**0**0";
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
		
		$field_array="company_id*location_id*reqn_date*updated_by*update_date";
		$data_array=$cbo_company_id."*".$cbo_location_name."*".$txt_requisition_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$field_array_dtls="id, mst_id, receive_basis, program_booking_pi_no, program_booking_pi_id, po_id, buyer_id, job_no, prod_id, determination_id, lot, count, color_id, reqn_qty, remarks, inserted_by, insert_date";
		$field_array_update="reqn_qty*remarks*updated_by*update_date";
		$dtls_id = return_next_id( "id", "pro_fab_reqn_for_batch_dtls", 1 );
		$deleted_id='';
		
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$receiveBasis="receiveBasis".$j;
			$poId="poId".$j;
			$buyerId="buyerId".$j;
			$job="job".$j;
			$programNo="programNo".$j;
			$bookingNo="bookingNo".$j;
			$programBookingId="programBookingId".$j;
			$prodId="prodId".$j;
			$deterId="deterId".$j;
			$colorId="colorId".$j;
			$lot="lot".$j;
			$countId="countId".$j;
			$reqsnQty="reqsnQty".$j;
			$remarks="remarks".$j;
			$dtlsId="dtlsId".$j;
			
			if($$dtlsId>0)
			{
				if($$reqsnQty>0)
				{
					$dtlsId_arr[]=$$dtlsId;
					$data_array_update[$$dtlsId]=explode("*",("'".$$reqsnQty."'*'".$$remarks."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				}
				else
				{
					$deleted_id.=$$dtlsId.",";
				}
			}
			else
			{
				if($$receiveBasis==1) $program_booking_pi_no=$$programNo; else $program_booking_pi_no=$$bookingNo;
	
				if($data_array_dtls!="") $data_array_dtls.=",";
				$data_array_dtls.="(".$dtls_id.",".$update_id.",".$$receiveBasis.",'".$program_booking_pi_no."','".$$programBookingId."','".$$poId."','".$$buyerId."','".$$job."','".$$prodId."','".$$deterId."','".$$lot."','".$$countId."','".$$colorId."','".$$reqsnQty."','".$$remarks."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$dtls_id = $dtls_id+1;
	
			}
		}
		
		$rID=sql_update("pro_fab_reqn_for_batch_mst",$field_array,$data_array,"id",$update_id,0);
		
		$rID2=true; $rID3=true; $statusChange=true;
		if(count($data_array_update)>0)
		{
			$rID2=execute_query(bulk_update_sql_statement( "pro_fab_reqn_for_batch_dtls", "id", $field_array_update, $data_array_update, $dtlsId_arr ));
		}
		
		if($data_array_dtls!="")
		{
			$rID2=sql_insert("pro_fab_reqn_for_batch_dtls",$field_array_dtls,$data_array_dtls,1);
		}

		$deleted_id=substr($deleted_id,0,-1);
		if($deleted_id!="")
		{
			$field_array_status="updated_by*update_date*status_active*is_deleted";
			$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
			$statusChange=sql_multirow_update("pro_fab_reqn_for_batch_dtls",$field_array_status,$data_array_status,"id",$deleted_id,0);
		}
		//echo "10**".$deleted_id."&&".$statusChange;die;
		
		if($db_type==0)
		{
			if($rID && $rID2 && $rID3 && $statusChange)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_requisition_no);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**".str_replace("'", '', $update_id)."**";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($rID && $rID2 && $rID3 && $statusChange)
			{
				oci_commit($con);  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_requisition_no);
			}
			else
			{
				oci_rollback($con);
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		disconnect($con);
		die;
	}
}

if($action=="requisition_popup")
{
	echo load_html_head_contents("Requisition Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
	
		function js_set_value(data)
		{
			$('#hidden_reqn_id').val(data);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:760px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:760px; margin-left:2px">
            <table cellpadding="0" cellspacing="0" width="750" border="1" rules="all" class="rpt_table">
                <thead>
                    <th>Location</th>
                    <th>Requisition Date Range</th>
                    <th id="search_by_td_up" width="180">Requisition No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    	<input type="hidden" name="hidden_reqn_id" id="hidden_reqn_id">  
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    	 <? echo create_drop_down( "cbo_location_id", 150,"select id,location_name from lib_location where company_id='$company_id' and status_active =1 and is_deleted=0 order by location_name",'id,location_name', 1, '-- Select Location --',0,"",0); ?>        
                    </td>
                    <td align="center">
                    	<input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:80px" readonly>To
					  	<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:80px" readonly>
					</td>
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_reqn_no" id="txt_reqn_no" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_reqn_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('cbo_location_id').value+'_'+<? echo $company_id; ?>, 'create_reqn_search_list_view', 'search_div', 'fabric_requisition_for_cutting_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                     </td>
                </tr>
                <tr>
                	<td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
           </table>
           <div style="width:100%; margin-top:5px;" id="search_div" align="center"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../includes/functions_bottom.js" type="text/javascript"></script>
<script>
	$('#cbo_location_id').val(0);
</script>
</html>
<?
}

if($action=="create_reqn_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0]);
	$start_date =$data[1];
	$end_date =$data[2];
	$location_id =$data[3];
	$company_id =$data[4];

	$location_arr=return_library_array( "select id, location_name from lib_location",'id','location_name');
	
	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and reqn_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and reqn_date between '".change_date_format(trim($start_date),'','',1)."' and '".change_date_format(trim($end_date),'','',1)."'";
		}
	}
	else
	{
		$date_cond="";
	}
	
	$search_field_cond="";
	if(trim($data[0])!="")
	{
		$search_field_cond="and reqn_number like '$search_string'";
	}
	
	$location_cond="";
	if($location_id>0)
	{
		$location_cond="and location_id=$location_id";
	}
	
	if($db_type==0) 
	{
		$year_field="YEAR(insert_date) as year,";
	}
	else if($db_type==2) 
	{
		$year_field="to_char(insert_date,'YYYY') as year,";
	}
	else $year_field="";//defined Later
	
	$sql = "select id, $year_field reqn_number_prefix_num, reqn_number, location_id, reqn_date from pro_fab_reqn_for_batch_mst where status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $location_cond $date_cond"; 
	$arr=array(0=>$location_arr);
	
	echo create_list_view("tbl_list_search", "Location, Year, Requisition No, Requisition Date", "250,70,130","700","200",0, $sql, "js_set_value", "id", "", 1, "location_id,0,0,0", $arr, "location_id,year,reqn_number,reqn_date","","",'0,0,0,3','');
	
	exit();
}

if($action=='populate_data_from_requisition')
{
	$data_array=sql_select("select id, reqn_number, company_id, location_id, reqn_date from pro_fab_reqn_for_batch_mst where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_requisition_no').value 			= '".$row[csf("reqn_number")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "document.getElementById('cbo_location_name').value 			= '".$row[csf("location_id")]."';\n";
		echo "document.getElementById('txt_requisition_date').value 		= '".change_date_format($row[csf("reqn_date")])."';\n";
		echo "document.getElementById('update_id').value 					= '".$row[csf("id")]."';\n";
		
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_fabric_requisition_for_batch',1);\n";  
		exit();
	}
}

if( $action == 'populate_list_view' ) 
{	
 	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$yarncount=return_library_array( "select id, yarn_count from lib_yarn_count",'id','yarn_count');
	$basis_arr=array(1=>"Program Based",2=>"Booking Based",3=>"PI Based",4=>"Others");
	$po_arr=return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
	
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
		$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
		$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
	}
	
	$product_arr=array();
 	$sql_product="select id, gsm, dia_width from product_details_master where item_category_id=13";
	$data_array=sql_select($sql_product);
	foreach( $data_array as $row )
	{
		$product_arr[$row[csf('id')]]['gsm']=$row[csf('gsm')];
		$product_arr[$row[csf('id')]]['dia']=$row[csf('dia_width')];
	}
	
 	$program_qnty_array=array(); $program_bookingNo_array=array();
	$programData=sql_select("select po_id, booking_no, dtls_id, determination_id, gsm_weight, dia, sum(program_qnty) as qnty from ppl_planning_entry_plan_dtls where status_active=1 and is_deleted=0 group by po_id, dtls_id, determination_id, gsm_weight, dia, booking_no");
	foreach($programData as $row)
	{
		$program_qnty_array[$row[csf('po_id')]][$row[csf('dtls_id')]][$row[csf('determination_id')]][$row[csf('gsm_weight')]][$row[csf('dia')]]=$row[csf('qnty')];
		$program_bookingNo_array[$row[csf('dtls_id')]]=$row[csf('booking_no')];
	}
	
	$booking_qnty_array=array(); $samp_booking_qnty_array=array();
	$bookingData=sql_select("select a.po_break_down_id, a.booking_no, b.lib_yarn_count_deter_id as deter_id, b.gsm_weight, a.dia_width, sum(a.grey_fab_qnty) as qnty from wo_booking_dtls a, wo_pre_cost_fabric_cost_dtls b where a.pre_cost_fabric_cost_dtls_id=b.id and a.job_no=b.job_no and a.status_active=1 and a.is_deleted=0 group by a.po_break_down_id, a.booking_no, b.lib_yarn_count_deter_id, b.gsm_weight, a.dia_width");
	foreach($bookingData as $row)
	{
		$booking_qnty_array[$row[csf('po_break_down_id')]][$row[csf('booking_no')]][$row[csf('deter_id')]][$row[csf('gsm_weight')]][$row[csf('dia_width')]]=$row[csf('qnty')];
	}
	
	$sampBookingData=sql_select("select a.booking_no, a.lib_yarn_count_deter_id as deter_id, a.gsm_weight, a.dia_width, sum(a.grey_fabric) as qnty from wo_non_ord_samp_booking_dtls a, wo_non_ord_samp_booking_mst b where a.booking_no=b.booking_no and b.item_category=2 and a.status_active=1 and a.is_deleted=0 group by a.booking_no, a.lib_yarn_count_deter_id, a.gsm_weight, a.dia_width");
	foreach($sampBookingData as $row)
	{
		$samp_booking_qnty_array[$row[csf('booking_no')]][$row[csf('deter_id')]][$row[csf('gsm_weight')]][$row[csf('dia_width')]]=$row[csf('qnty')];
	}
	
	$reqn_qnty_array=array();
	$reqnData=sql_select("select receive_basis, program_booking_pi_id, po_id, prod_id, determination_id, lot, count, color_id, sum(reqn_qty) as qnty from pro_fab_reqn_for_batch_dtls where status_active=1 and is_deleted=0 group by receive_basis, program_booking_pi_id, po_id, prod_id, determination_id, lot, count, color_id");
	foreach($reqnData as $row)
	{
		$reqn_qnty_array[$row[csf('receive_basis')]][$row[csf('program_booking_pi_id')]][$row[csf('po_id')]][$row[csf('prod_id')]][$row[csf('determination_id')]][$row[csf('lot')]][$row[csf('count')]][$row[csf('color_id')]]=$row[csf('qnty')];
	}
	
	$sql="select id, receive_basis, program_booking_pi_no, program_booking_pi_id, po_id, buyer_id, job_no, prod_id, determination_id, lot, count, color_id, reqn_qty, remarks from pro_fab_reqn_for_batch_dtls where mst_id='$data' and status_active=1 and is_deleted=0";
	$result=sql_select($sql);
	$i=1;
	foreach ($result as $row)
	{
		$gsm=$product_arr[$row[csf('prod_id')]]['gsm'];
		$dia=$product_arr[$row[csf('prod_id')]]['dia'];
		
		$programNo=''; $reqQty=0;
		if($row[csf('receive_basis')]==1) 
		{
			$programNo=$row[csf('program_booking_pi_no')];
			$reqQty=$program_qnty_array[$row[csf('po_id')]][$row[csf('program_booking_pi_id')]][$row[csf('determination_id')]][$gsm][$dia];
		}
		else if($row[csf('receive_basis')]==2) 
		{
			if($row[csf('po_id')]>0)
				$reqQty=$booking_qnty_array[$row[csf('po_id')]][$row[csf('program_booking_pi_no')]][$row[csf('determination_id')]][$gsm][$dia];
			else 
				$reqQty=$samp_booking_qnty_array[$row[csf('program_booking_pi_no')]][$row[csf('determination_id')]][$gsm][$dia];
		}
		
		$totReqnQty=$reqn_qnty_array[$row[csf('receive_basis')]][$row[csf('program_booking_pi_id')]][$row[csf('po_id')]][$row[csf('prod_id')]][$row[csf('determination_id')]][$row[csf('lot')]][$row[csf('count')]][$row[csf('color_id')]];
		$reqQty=number_format($reqQty,2,'.','');
		$totReqnQty=number_format($totReqnQty,2,'.','');
		$balance=number_format($reqQty-$totReqnQty,2,'.','');
		
		$yarn_count='';
		$yarn_count_id=array_unique(explode(',',$row[csf('count')]));
		foreach($yarn_count_id as $id)
		{
			if($id>0)
			{
				if($yarn_count=='') $yarn_count=$yarncount[$id]; else $yarn_count.=", ".$yarncount[$id];
			}
		}

		if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
	?>
		<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>"> 
            <td width="30"><? echo $i; ?></td>
            <td width="80" style="word-break:break-all;"><? echo $po_arr[$row[csf('po_id')]]; ?></td>
            <td width="55"><p><? echo $buyer_arr[$row[csf('buyer_id')]]; ?></p></td>
            <td width="80"><p><? echo $row[csf('job_no')]; ?></p></td>
            <td width="75"><p><? echo $constructtion_arr[$row[csf('determination_id')]]; ?></p></td>
            <td width="100"><p><? echo $composition_arr[$row[csf('determination_id')]]; ?></p></td>
            <td width="40" id="gsm<? echo $i; ?>"><p><? echo $gsm; ?></p></td>
            <td width="40" id="dia<? echo $i; ?>"><p><? echo $dia; ?></p></td>
            <td width="70"><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
            <td width="70" align="right"><? echo $reqQty; ?></td>
            <td width="70" align="right"><? echo $totReqnQty; ?></td>
            <td width="70" align="right"><? echo $balance; ?></td>
            <td width="80" align="center"><input type="text" value="<? echo number_format($row[csf('reqn_qty')],2); ?>" class="text_boxes_numeric" style="width:65px" id="reqsnQty<? echo $i; ?>" name="reqsnQty[]"/></td>
            <td width="90" align="center"><input type="text" value="<? echo $row[csf('remarks')]; ?>" class="text_boxes" style="width:75px" id="remarks<? echo $i; ?>" name="remarks[]"/></td>
            <td width="65" id="programNo<? echo $i; ?>"><p><? echo $programNo; ?></p></td>
            <td width="90" id="bookingNo<? echo $i; ?>"><p><? echo $row[csf('program_booking_pi_no')]; ?></p></td>
            <td width="70"><p><? echo $yarn_count; ?></p></td>
            <td width="70" id="lot<? echo $i; ?>"><p><? echo $row[csf('lot')]; ?></p></td>
            <td id="prodId<? echo $i; ?>"><? echo $row[csf('prod_id')]; ?>
                <input type="hidden" value="<? echo $row[csf('buyer_id')]; ?>" id="buyerId<? echo $i; ?>" name="buyerId[]"/>
                <input type="hidden" value="<? echo $row[csf('po_id')]; ?>" id="poId<? echo $i; ?>" name="poId[]"/>
                <input type="hidden" value="<? echo $row[csf('determination_id')]; ?>" id="deterId<? echo $i; ?>" name="deterId[]"/>
                <input type="hidden" value="<? echo $row[csf('color_id')]; ?>" id="colorId<? echo $i; ?>" name="colorId[]"/>
                <input type="hidden" value="<? echo $row[csf('count')]; ?>" id="countId<? echo $i; ?>" name="countId[]"/>
                <input type="hidden" value="<? echo $row[csf('program_booking_pi_id')]; ?>" id="programBookingId<? echo $i; ?>" name="programBookingId[]"/>
                <input type="hidden" value="<? echo $row[csf('receive_basis')]; ?>" id="receiveBasis<? echo $i; ?>" name="receiveBasis[]"/>
                <input type="hidden" value="<? echo $row[csf('id')]; ?>" id="dtlsId<? echo $i; ?>" name="dtlsId[]"/>
            </td>
        </tr>
	<?		
		$i++;
	}
				
	exit();
}

?>
