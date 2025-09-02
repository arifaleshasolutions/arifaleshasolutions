
<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../includes/common.php');
include('../../includes/class.reports.php');
include('../../includes/class.trims.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];

if ($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 130, "select buy.id,buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90))  $buyer_cond order by buyer_name","id,buyer_name", 1, "-- All Buyer --", $selected, "" ,0); 
	exit();
}

if ($action=="po_popup")
{
	echo load_html_head_contents("Fabric Info", "../../", 1, 1,'','','');
	extract($_REQUEST);
	$company_id=str_replace("'","",$company_id);
	$cbo_buyer_name=str_replace("'","",$cbo_buyer_name);
	$cbo_year=str_replace("'","",$cbo_year);
?> 
	<script>
		function js_set_value( str) 
		{
			$('#hidden_data').val( str );
			parent.emailwindow.hide();
		}
    </script>

</head>

<body>
<div align="center" style="width:720px;">
	<form name="searchwofrm" id="searchwofrm" autocomplete=off>
		<fieldset style="width:720px;">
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
							echo create_drop_down( "cbo_buyer_name", 150, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- All Buyer --", $cbo_buyer_name, "","" ); 
						?>       
                    </td>
                    <td>
						<?
							echo create_drop_down( "cbo_year", 80, create_year_array(),"", 1,"-- All --", $cbo_year, "",0,"" );
						?>
                    </td>
                    <td><input type="text" name="txt_job_no" id="txt_job_no" class="text_boxes_numeric" style="width:100px" /></td>
                    <td>				
                        <input type="text" name="txt_order_no" id="txt_order_no" style="width:100px" class="text_boxes" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( <? echo $company_id; ?>+'_'+document.getElementById('cbo_buyer_name').value+'_'+document.getElementById('cbo_year').value+'_'+document.getElementById('txt_job_no').value+'_'+document.getElementById('txt_order_no').value, 'create_order_search_list_view', 'search_div', 'ready_to_sewing_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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

if($action=="create_order_search_list_view")
{
	$data = explode("_",$data);
	
	$company_id =$data[0];
	$buyer_id =$data[1];
	$cbo_year=trim($data[2]);
	$job_no=trim($data[3]);
	$order_no=trim($data[4]);
	
	$buyer_short_name_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$sql_cond="";
	if($buyer_id>0) $sql_cond=" and a.buyer_name=$buyer_id";
	if($cbo_year!=0) 
	{
		if($db_type==0) $sql_cond.=" and YEAR(a.insert_date)=$cbo_year";
		else if($db_type==2) $sql_cond.=" and to_char(a.insert_date,'YYYY')=$cbo_year";
	}
	if($job_no!="") $sql_cond.=" and a.job_no_prefix_num=$job_no";
	if($order_no!="") $sql_cond.=" and b.po_number like '".$order_no."%'";
	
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
	
	$reqn_qnty_array=array();
	$reqnData=sql_select("select buyer_id, po_id, job_no, item_id, body_part, determination_id, gsm, dia, color_id, size_id, sum(reqn_qty) as qnty from pro_fab_reqn_for_cutting_dtls where status_active=1 and is_deleted=0 group by buyer_id, po_id, job_no, item_id, body_part, determination_id, gsm, dia, color_id, size_id");
	foreach($reqnData as $row)
	{
		$reqn_qnty_array[$row[csf('buyer_id')]][$row[csf('po_id')]][$row[csf('job_no')]][$row[csf('item_id')]][$row[csf('body_part')]][$row[csf('determination_id')]][$row[csf('gsm')]][$row[csf('dia')]][$row[csf('color_id')]][$row[csf('size_id')]]=$row[csf('qnty')];
	}
	//print_r($reqn_qnty_array);
	/*$sql = "select a.job_no, a.job_no_prefix_num, a.buyer_name, $year, b.id as po_id, b.po_number, c.item_number_id as item_id, c.color_number_id as color_id, $null_cond(c.size_number_id,0) as size_id, e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width, sum((d.cons/d.pcs)*c.plan_cut_qnty) as budget_qty 
	from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c, wo_pre_cos_fab_co_avg_con_dtls d, wo_pre_cost_fabric_cost_dtls e 
	where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.po_break_down_id=d.po_break_down_id and c.color_number_id=d.color_number_id and c.size_number_id=d.gmts_sizes and d.pre_cost_fabric_cost_dtls_id=e.id and c.job_no_mst=e.job_no and c.item_number_id=e.item_number_id and a.is_deleted=0 and a.status_active=1 and a.company_name=$company_id $buyer_id_cond $job_no_cond $year_cond $po_cond group by a.job_no, a.job_no_prefix_num, a.buyer_name,a.insert_date, b.id, b.po_number, c.item_number_id, c.color_number_id, nvl(c.size_number_id,0), e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width";	*/
	
	$sql = "select a.job_no, a.job_no_prefix_num, a.buyer_name, $year, b.id as po_id, b.po_number, b.po_quantity, c.item_number_id as item_id, c.color_number_id as color_id, sum(c.order_quantity) as color_qnty
	from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c
	where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.is_deleted=0 and a.status_active=1 and a.company_name=$company_id  $sql_cond
	group by a.job_no, a.job_no_prefix_num, a.buyer_name, a.insert_date, b.id, b.po_number, b.po_quantity, c.item_number_id, c.color_number_id";		  
	//echo $sql;				  
	$result = sql_select($sql);
	?>
	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="700" class="rpt_table">
		<thead>
			<th width="30">SL</th>
			<th width="120">Buyer</th>
            <th width="50">Job Year</th>
			<th width="60">Job No</th>
			<th width="120">Order No</th>
            <th width="120">Gmts. Item</th>
            <th width="100">Color</th>
            <th >Qnty</th>
            
		</thead>
	</table>
	<div style="width:718px; max-height:250px; overflow-y:scroll" id="list_container_batch" align="left">	 
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="700" class="rpt_table" id="tbl_list_search" align="left">  
		<?
			$i=1;
			foreach ($result as $row)
			{  
				if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				/*$reqnQty=$reqn_qnty_array[$row[csf('buyer_name')]][$row[csf('po_id')]][$row[csf('job_no')]][$row[csf('item_id')]][$row[csf('body_part_id')]][$row[csf('lib_yarn_count_deter_id')]][$row[csf('gsm_weight')]][$row[csf('dia_width')]][$row[csf('color_id')]][$row[csf('size_id')]];
				$balance_qty=$row[csf('budget_qty')]-$reqnQty;
				
				$cons_comp=$constructtion_arr[$row[csf('lib_yarn_count_deter_id')]].", ".$composition_arr[$row[csf('lib_yarn_count_deter_id')]];
				$data=$buyer_short_name_arr[$row[csf('buyer_name')]]."**".$row[csf('buyer_name')]."**".$row[csf('year')]."**".$row[csf('job_no_prefix_num')]."**".$row[csf('job_no')]."**".$row[csf('po_number')]."**".$row[csf('po_id')]."**".$row[csf('item_id')]."**".$garments_item[$row[csf('item_id')]]."**".$row[csf('body_part_id')]."**".$body_part[$row[csf('body_part_id')]]."**".$cons_comp."**".$row[csf('lib_yarn_count_deter_id')]."**".$row[csf('gsm_weight')]."**".$row[csf('dia_width')]."**".$color_arr[$row[csf('color_id')]]."**".$row[csf('color_id')]."**".$sizeArr[$row[csf('size_id')]]."**".$row[csf('size_id')]."**".number_format($row[csf('budget_qty')],2,'.','')."**".number_format($balance_qty,2,'.','');*/
				?>
				<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i; ?>" onClick="js_set_value('<? echo $row[csf("po_id")].'**'.$row[csf("po_number")]; ?>')"> 
					<td width="30">
						<? echo $i; ?>
						<input type="hidden" name="trData[]" id="trData<? echo $i; ?>" value="<? echo $data; ?>"/>
					</td>
					<td width="120"><p><? echo $buyer_short_name_arr[$row[csf('buyer_name')]]; ?></p></td>
					<td width="50" align="center"><p><? echo $row[csf('year')]; ?></p></td>
					<td width="60"><p>&nbsp;&nbsp;<? echo $row[csf('job_no_prefix_num')]; ?></p></td>
					<td width="120"><p><? echo $row[csf('po_number')]; ?></p></td>
                    <td width="120"><p><? echo $garments_item[$row[csf('item_id')]]; ?></p></td>
                    <td width="100"><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
                    <td align="right"><p><? echo number_format($row[csf('po_quantity')],0); ?></p></td>
				</tr>
				<?
                $i++;
			}
			?>
		</table>
	</div>
	<!--<table width="700" cellspacing="0" cellpadding="0" border="1" align="center">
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
	</table>-->
	<?	
	exit();
}

if($action=="order_details_list")
{
	$prod_data_array=sql_select("select a.po_break_down_id, c.item_number_id, c.color_number_id,
							sum(case when a.production_type=1 then b.production_qnty else 0 end) as cutting_qnty,
							sum(CASE WHEN a.production_type =2 and a.embel_name=1 THEN b.production_qnty ELSE 0 END) as prin_qnty,
							sum(CASE WHEN a.production_type =2 and a.embel_name=2 THEN b.production_qnty ELSE 0 END) as emb_qnty,
							sum(CASE WHEN a.production_type =2 and a.embel_name=4 THEN b.production_qnty ELSE 0 END) as spetial_qnty,
							sum(case when a.production_type=4 then b.production_qnty else 0 end) as sewing_in_qnty,
							sum(case when a.production_type=5 then b.production_qnty else 0 end) as sewing_out_qnty,
							sum(case when a.production_type=8 then b.production_qnty else 0 end) as finish_qnty
							from  pro_garments_production_mst a,  pro_garments_production_dtls b, wo_po_color_size_breakdown c
							where a.id=b.mst_id and b.color_size_break_down_id=c.id and a.po_break_down_id=$data
							group by a.po_break_down_id, c.item_number_id, c.color_number_id");
	$prod_data=array();
	foreach($prod_data_array as $row)
	{
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["cutting_qnty"]=$row[csf("cutting_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["prin_qnty"]=$row[csf("prin_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["emb_qnty"]=$row[csf("emb_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["spetial_qnty"]=$row[csf("spetial_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["sewing_in_qnty"]=$row[csf("sewing_in_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["sewing_out_qnty"]=$row[csf("sewing_out_qnty")];
		$prod_data[$row[csf("po_break_down_id")]][$row[csf("item_number_id")]][$row[csf("color_number_id")]]["finish_qnty"]=$row[csf("finish_qnty")];
	}
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');	
	$sql = "select a.id as job_id, a.job_no, b.id as po_id, b.po_number, b.po_quantity, c.item_number_id as item_id, c.color_number_id as color_id, sum(c.order_quantity) as color_qnty
		from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c
		where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 and c.is_deleted=0 and c.status_active=1 and b.id=$data
		group by a.id, a.job_no, b.id, b.po_number, b.po_quantity, c.item_number_id, c.color_number_id";
	//echo $sql;
	?>
    <table cellpadding="0" cellspacing="0" width="650" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="170">Gmts. Item</th>
                <th width="150">Color</th>
                <th width="80">Order Qty </th>
                <th width="80">Sew. In Qty.</th>
                <th width="80">Sew. Out Qty.</th>
                <th>Ready To Sew</th>
            </tr> 
        </thead>
        <tbody>
        <?
		 
		
		//echo $sql;die;
		$result=sql_select($sql);	
        $i=1;
        $color_qty=0;
        foreach($result as $row)
        {
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td><p><? echo $garments_item[$row[csf('item_id')]]; ?>&nbsp;</p></td>
                <td><p><? echo $color_arr[$row[csf('color_id')]]; ?>&nbsp;</p></td>
                <td align="right"><? echo number_format($row[csf('color_qnty')],0); ?></td>
                <td  align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_in_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_in_qnty"],0); else echo "&nbsp;"; ?></td>
                <td  align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_out_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_out_qnty"],0); else echo "&nbsp;"; ?></td>
                <td  align="center" id="td_<? echo $i; ?>"><input type="text" id="sewingissu_<? echo $i;  ?>" name="sewingissu_<? echo $i;  ?>" class="text_boxes_numeric" style="width:100px;" ></td>
            </tr>
            <?       
            $i++;
        }
        ?>
        </tbody>
        <tfoot>
        	<tr>
            	<th>&nbsp;</th>
                <th align="right">Total:</th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
            </tr>
        </tfoot>
    </table>
     <table width="650" cellpadding="0" cellspacing="2" align="center">
       <tr>
           <td colspan="9" align="center" class="button_container">
            <? 
               echo load_submit_buttons( $_SESSION['page_permission'], "fnc_cut_qc_info", 0,0,"reset_form('','','','','')",1);
            ?>
            </td>
      </tr>
    </table> 
    <br />
    <fieldset style="width:656px;">
    <legend>RMG Quantity Breakdown</legend>
    <table cellpadding="0" cellspacing="0" width="655" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="120">Gmts. Item</th>
                <th width="100">Color</th>
                <th width="60">Ord. Qty.</th>
                <th width="60">Cut Qty</th>
                <th width="60">Print Qty </th>
                <th width="60">Emb. Qty</th>
                <th width="60">Spl. Wrk. Qty.</th>
                <th width="60">Sew. Qty.</th>
                <th >Fin. Qty.</th>
            </tr> 
        </thead>
        <tbody>
        <?
		//echo $sql;die;
		$result=sql_select($sql);	
        $i=1;
        foreach($result as $row)
        {
            if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
            ?>
            <tr bgcolor="<? echo $bgcolor;?>">
                <td><p><? echo $garments_item[$row[csf('item_id')]]; ?></p></td>
                <td><p><? echo $color_arr[$row[csf('color_id')]]; ?></p></td>
                <td align="right"><? echo number_format($row[csf('color_qnty')],0); ?></td>
                <td align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["cutting_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["cutting_qnty"],0); else echo "&nbsp;"; ?></td>
                <td align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["prin_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["prin_qnty"],0); else echo "&nbsp;"; ?></td>
                <td align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["emb_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["emb_qnty"],0);else echo "&nbsp;"; ?></td>
                <td align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["spetial_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["spetial_qnty"],0); else echo "&nbsp;"; ?></td>
                <td  align="right"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_in_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["sewing_in_qnty"],0); else echo "&nbsp;"; ?></td>
                <td  align="center"><? if($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["finish_qnty"]>0) echo number_format($prod_data[$row[csf("po_id")]][$row[csf("item_id")]][$row[csf("color_id")]]["finish_qnty"],0); else echo "&nbsp;"; ?></td>
            </tr>
            <?       
            $i++;
        }
        ?>
        </tbody>
        <tfoot>
        	<tr>
            	<th>&nbsp;</th>
                <th align="right">Total:</th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
                <th align="right"></th>
            </tr>
        </tfoot>
    </table>
    </fieldset>
	
    <?
}

if($action=="trims_status_list")
{
	$trims= new trims($data,'po');
	$trims_costing_arr=$trims->getQtyArray_by_orderAndItemid();
	//print_r($trims_costing_arr);die;
	$trim_rcv_data=sql_select("select b.po_breakdown_id, a.item_group_id, b.quantity from  inv_trims_entry_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id=$data and a.status_active=1 and b.status_active=1 and b.trans_type in(1,4)");
	foreach($trim_rcv_data as $row)
	{
		$trim_rcv_data_arr[$row[csf("po_breakdown_id")]][$row[csf("item_group_id")]]+=$row[csf("quantity")];
	}
	$trim_issue_data=sql_select("select b.po_breakdown_id, a.item_group_id, b.quantity from inv_trims_issue_dtls a, order_wise_pro_details b where a.id=b.dtls_id and b.po_breakdown_id=$data and a.status_active=1 and b.status_active=1 and b.trans_type in(2,3)");
	foreach($trim_issue_data as $row)
	{
		$trim_issue_data_arr[$row[csf("po_breakdown_id")]][$row[csf("item_group_id")]]+=$row[csf("quantity")];
	}
	$trims_sql="select a.id as po_id, b.trim_group, b.cons_uom from wo_po_break_down a, wo_pre_cost_trim_cost_dtls b where a.job_no_mst=b.job_no and a.id=$data";
	$trims_result=sql_select($trims_sql); 
	?>
    <fieldset style="width:650px;" >
    <legend> Sewing Trims Received Status</legend>
    <table cellpadding="0" cellspacing="0" width="650" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="30">SL</th>
                <th width="180">Trims Name</th>
                <th width="80">UOM</th>
                <th width="80">Required</th>
                <th width="80">Received</th>
                <th width="80">Issued</th>
                <th >Stock</th>
            </tr> 
        </thead>
        <tbody>
        <?
        $i=1;
		$trim_grp_arr=return_library_array("select id,item_name from lib_item_group where item_category=4","id","item_name");
        foreach($trims_result as $row)
        {
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
			$trm_require=$trims_costing_arr[$row[csf('po_id')]][$row[csf('trim_group')]];
			$trm_rcv=$trim_rcv_data_arr[$row[csf('po_id')]][$row[csf('trim_group')]];
			$trm_issue=$trim_issue_data_arr[$row[csf('po_id')]][$row[csf('trim_group')]];
			$trm_bal=$trm_rcv-$trm_issue;
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><p><? echo $i; ?></p></td>
                <td><p><? echo $trim_grp_arr[$row[csf('trim_group')]]; ?></p></td>
                <td align="center"><p><? echo  $unit_of_measurement[$row[csf('cons_uom')]]; ?></p></td>
                <td align="right"><? echo number_format($trm_require,2); ?></td>
                <td  align="right"><? echo number_format($trm_rcv,2); ?></td>
                <td  align="right"><? echo number_format($trm_issue,2); ?></td>
                <td  align="right"><? echo number_format($trm_bal,2); ?></td>
            </tr>
            <? 
			$trm_require=$trm_rcv=$trm_issue=$trm_bal=0;     
            $i++;
        }
        ?>
        </tbody>
    </table>
    </fieldset>
    
    <?
}
//approval_status_list
if($action=="approval_status_list")
{
	//$trims= new trims($data,'po');
	//$trims_costing_arr=$trims->getQtyArray_by_orderAndItemid();
	//print_r($trims_costing_arr);die;
	
	$sample_sql="select a.id as sam_id, a.sample_type_id, a.po_break_down_id, a.color_number_id, a.approval_status, a.sample_comments from wo_po_sample_approval_info a where  a.po_break_down_id=$data and a.approval_status=3 and a.status_active=1";
	$sample_result=sql_select($sample_sql); 
	?>
    <fieldset style="width:650px;" >
    <legend> Approval Status</legend>
    <p style="font-size:16px; font-weight:bold;">Sample Approval : </p>
    <table cellpadding="0" cellspacing="0" width="650" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="50">SL</th>
                <th width="200">Sample Name</th>
                <th width="150">Color</th>
                <th width="100">Status</th>
                <th >Comments</th>
            </tr> 
        </thead>
        <tbody>
        <?
        $i=1;
		$sample_arr=return_library_array("select sample_name,id from lib_sample where is_deleted=0 and status_active=1","id","sample_name");
		$color_arr=return_library_array("select color_name,id from  lib_color where is_deleted=0 and status_active=1","id","color_name");
		$trim_grp_arr=return_library_array("select id,item_name from lib_item_group where item_category=4","id","item_name");
        foreach($sample_result as $row)
        {
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><p><? echo $i; ?></p></td>
                <td><p><? echo $sample_arr[$row[csf('sample_type_id')]]; ?>&nbsp;</p></td>
                <td><p><? echo  $color_arr[$row[csf('color_number_id')]]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $approval_status[$row[csf('approval_status')]]; ?>&nbsp;</p></td>
                <td><p><? echo $row[csf('sample_comments')]; ?>&nbsp;</p></td>
            </tr>
            <? 
            $i++;
        }
        ?>
        </tbody>
    </table>
    <p style="font-size:16px; font-weight:bold;">Sewing Trims Approval : </p>
    <table cellpadding="0" cellspacing="0" width="650" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="50">SL</th>
                <th width="200">Sew Trims Name</th>
                <th width="100">Status</th>
                <th >Comments</th>
            </tr> 
        </thead>
        <tbody>
        <?
        $i=1;
		$trim_approv_sql="select a.id as trim_approv_id, a.accessories_type_id, a.po_break_down_id, a.approval_status, a.accessories_comments from wo_po_trims_approval_info a where  a.po_break_down_id=$data and a.approval_status=3 and a.status_active=1";
		$trim_result=sql_select($trim_approv_sql); 
        foreach($trim_result as $row)
        {
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><p><? echo $i; ?></p></td>
                <td><p><? echo $trim_grp_arr[$row[csf('accessories_type_id')]]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $approval_status[$row[csf('approval_status')]]; ?>&nbsp;</p></td>
                <td><p><? echo $row[csf('accessories_comments')]; ?>&nbsp;</p></td>
            </tr>
            <? 
            $i++;
        }
        ?>
        </tbody>
    </table>
    
     <p style="font-size:16px; font-weight:bold;">Embellishment Approval : </p>
    <table cellpadding="0" cellspacing="0" width="650" class="rpt_table" border="1" rules="all" id="order_table_<? echo $j; ?>">
        <thead >
            <tr>
                <th width="50">SL</th>
                <th width="200">Embl. Name</th>
                <th width="150">Color</th>
                <th width="100">Status</th>
                <th >Comments</th>
            </tr> 
        </thead>
        <tbody>
        <?
        $i=1;
		$emblish_sql="select a.id as emb_id, a.embellishment_type_id, a.po_break_down_id, a.color_name_id, a.approval_status, a.embellishment_comments from wo_po_embell_approval a where  a.po_break_down_id=$data and a.approval_status=3 and a.status_active=1";
		$emblish_result=sql_select($emblish_sql); 
        foreach($emblish_result as $row)
        {
			if ($i%2==0)
			$bgcolor="#E9F3FF";
			else
			$bgcolor="#FFFFFF";
            ?>
            <tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><p><? echo $i; ?>&nbsp;</p></td>
                <td><p><? echo $emblishment_name_array[$row[csf('embellishment_type_id')]]; ?>&nbsp;</p></td>
                <td><p><? echo  $color_arr[$row[csf('color_name_id')]]; ?>&nbsp;</p></td>
                <td align="center"><p><? echo $approval_status[$row[csf('approval_status')]]; ?>&nbsp;</p></td>
                <td><p><? echo $row[csf('embellishment_comments')]; ?>&nbsp;</p></td>
            </tr>
            <? 
            $i++;
        }
        ?>
        </tbody>
    </table>
    </fieldset>
    
    <?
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
		
		$new_mrr_number=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'FFRC', date("Y",time()), 5, "select reqn_number_prefix, reqn_number_prefix_num from pro_fab_reqn_for_cutting_mst where company_id=$cbo_company_id and $year_cond=".date('Y',time())." order by id desc ", "reqn_number_prefix","reqn_number_prefix_num"));
		$id=return_next_id( "id", " pro_fab_reqn_for_cutting_mst", 1 ) ;
				 
		$field_array="id,reqn_number_prefix,reqn_number_prefix_num,reqn_number,company_id,lay_plan_id,reqn_date,inserted_by,insert_date";
		$data_array="(".$id.",'".$new_mrr_number[1]."',".$new_mrr_number[2].",'".$new_mrr_number[0]."',".$cbo_company_id.",".$layPlan_id.",".$txt_requisition_date.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		$field_array_dtls="id, mst_id, buyer_id, po_id, job_no, item_id, body_part, determination_id, gsm, dia, color_id, size_id, reqn_qty, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_fab_reqn_for_cutting_dtls", 1 );

		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$buyerId="buyerId".$j;
			$jobNo="jobNo".$j;
			$poId="poId".$j;
			$itemId="itemId".$j;
			$bodyPartId="bodyPartId".$j;
			$deterId="deterId".$j;
			$gsm="gsm".$j;
			$dia="dia".$j;
			$colorId="colorId".$j;
			$sizeId="sizeId".$j;
			$reqsnQty="reqsnQty".$j;
			
			if($data_array_dtls!="") $data_array_dtls.=",";
			$data_array_dtls.="(".$dtls_id.",".$id.",".$$buyerId.",'".$$poId."','".$$jobNo."','".$$itemId."','".$$bodyPartId."','".$$deterId."','".$$gsm."','".$$dia."','".$$colorId."','".$$sizeId."','".$$reqsnQty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			$dtls_id = $dtls_id+1;
		}
		
		//echo "10**insert into pro_fab_reqn_for_cutting_mst (".$field_array.") values ".$data_array;die;
		$rID=sql_insert("pro_fab_reqn_for_cutting_mst",$field_array,$data_array,0);
		$rID2=sql_insert("pro_fab_reqn_for_cutting_dtls",$field_array_dtls,$data_array_dtls,1);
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
				echo "0**".$id."**".$new_mrr_number[0];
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
		
		$field_array="company_id*lay_plan_id*reqn_date*updated_by*update_date";
		$data_array=$cbo_company_id."*".$layPlan_id."*".$txt_requisition_date."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$field_array_dtls="id, mst_id, buyer_id, po_id, job_no, item_id, body_part, determination_id, gsm, dia, color_id, size_id, reqn_qty, inserted_by, insert_date";
		$dtls_id = return_next_id( "id", "pro_fab_reqn_for_cutting_dtls", 1 );
		$field_array_update="reqn_qty*updated_by*update_date";
		$deleted_id='';
		
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$buyerId="buyerId".$j;
			$jobNo="jobNo".$j;
			$poId="poId".$j;
			$itemId="itemId".$j;
			$bodyPartId="bodyPartId".$j;
			$deterId="deterId".$j;
			$gsm="gsm".$j;
			$dia="dia".$j;
			$colorId="colorId".$j;
			$sizeId="sizeId".$j;
			$reqsnQty="reqsnQty".$j;
			$dtlsId="dtlsId".$j;
			
			if($$dtlsId>0)
			{
				if($$reqsnQty>0)
				{
					$dtlsId_arr[]=$$dtlsId;
					$data_array_update[$$dtlsId]=explode("*",("'".$$reqsnQty."'*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"));
				}
				else
				{
					$deleted_id.=$$dtlsId.",";
				}
			}
			else
			{
				if($data_array_dtls!="") $data_array_dtls.=",";
				$data_array_dtls.="(".$dtls_id.",".$update_id.",".$$buyerId.",'".$$poId."','".$$jobNo."','".$$itemId."','".$$bodyPartId."','".$$deterId."','".$$gsm."','".$$dia."','".$$colorId."','".$$sizeId."','".$$reqsnQty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				$dtls_id = $dtls_id+1;	
			}
		}
		
		$rID=sql_update("pro_fab_reqn_for_cutting_mst",$field_array,$data_array,"id",$update_id,0);
		
		$rID2=true; $rID3=true; $statusChange=true;
		if(count($data_array_update)>0)
		{
			$rID2=execute_query(bulk_update_sql_statement( "pro_fab_reqn_for_cutting_dtls", "id", $field_array_update, $data_array_update, $dtlsId_arr ));
		}
		
		if($data_array_dtls!="")
		{
			$rID2=sql_insert("pro_fab_reqn_for_cutting_dtls",$field_array_dtls,$data_array_dtls,1);
		}

		$deleted_id=substr($deleted_id,0,-1);
		if($deleted_id!="")
		{
			$field_array_status="updated_by*update_date*status_active*is_deleted";
			$data_array_status=$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'*0*1";
			$statusChange=sql_multirow_update("pro_fab_reqn_for_cutting_dtls",$field_array_status,$data_array_status,"id",$deleted_id,0);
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
                    <th>Requisition Date Range</th>
                    <th id="search_by_td_up" width="180">Requisition No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                    	<input type="hidden" name="hidden_reqn_id" id="hidden_reqn_id">  
                    </th> 
                </thead>
                <tr class="general">
                    <td align="center">
                    	<input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:80px" readonly>To
					  	<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:80px" readonly>
					</td>
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_reqn_no" id="txt_reqn_no" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_reqn_no').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+<? echo $company_id; ?>, 'create_reqn_search_list_view', 'search_div', 'ready_to_sewing_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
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
	$company_id =$data[3];

	$lay_plan_arr=return_library_array( "select id, cutting_no from ppl_cut_lay_mst",'id','cutting_no');
	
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
	
	if($db_type==0) 
	{
		$year_field="YEAR(insert_date) as year,";
	}
	else if($db_type==2) 
	{
		$year_field="to_char(insert_date,'YYYY') as year,";
	}
	else $year_field="";//defined Later
	
	$sql = "select id, $year_field reqn_number_prefix_num, reqn_number, lay_plan_id, reqn_date from pro_fab_reqn_for_cutting_mst where status_active=1 and is_deleted=0 and company_id=$company_id $search_field_cond $location_cond $date_cond"; 
	$arr=array(3=>$lay_plan_arr);
	
	echo create_list_view("tbl_list_search", "Year, Requisition No, Requisition Date, Lay Plan Cutting No", "80,150,150","700","200",0, $sql, "js_set_value", "id", "", 1, "0,0,0,lay_plan_id", $arr, "year,reqn_number_prefix_num,reqn_date,lay_plan_id","","",'0,0,3,0','');
	
	exit();
}

if($action=='populate_data_from_requisition')
{
	$data_array=sql_select("select id, reqn_number, company_id, lay_plan_id, reqn_date from pro_fab_reqn_for_cutting_mst where id='$data'");
	foreach ($data_array as $row)
	{ 
		$lay_plan_cutting_no=return_field_value( "cutting_no","ppl_cut_lay_mst","id='".$row[csf("lay_plan_id")]."'");
		
		echo "document.getElementById('txt_requisition_no').value 			= '".$row[csf("reqn_number")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "document.getElementById('layPlan_id').value 					= '".$row[csf("lay_plan_id")]."';\n";
		echo "document.getElementById('txt_layPlan_No').value 				= '".$lay_plan_cutting_no."';\n";
		echo "document.getElementById('txt_requisition_date').value 		= '".change_date_format($row[csf("reqn_date")])."';\n";
		echo "document.getElementById('update_id').value 					= '".$row[csf("id")]."';\n";
		
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_fabric_requisition_for_cutting',1);\n";  
		exit();
	}
}

if( $action == 'populate_list_view' ) 
{	
 	$buyer_arr=return_library_array( "select id, short_name from lib_buyer",'id','short_name');
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	$sizeArr=return_library_array( "select id, size_name from lib_size",'id','size_name');
	
	$composition_arr=array(); $constructtion_arr=array();
 	$sql_deter="select a.id, a.construction, b.copmposition_id, b.percent from lib_yarn_count_determina_mst a, lib_yarn_count_determina_dtls b where a.id=b.mst_id";
	$data_array=sql_select($sql_deter);
	foreach( $data_array as $row )
	{
		$constructtion_arr[$row[csf('id')]]=$row[csf('construction')];
		$composition_arr[$row[csf('id')]].=$composition[$row[csf('copmposition_id')]]." ".$row[csf('percent')]."% ";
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
	
	$all_po_id='';
	$sql="select id, buyer_id, po_id, job_no, item_id, body_part, determination_id, gsm, dia, color_id, size_id, reqn_qty from pro_fab_reqn_for_cutting_dtls where status_active=1 and is_deleted=0 and mst_id=$data";
	$result=sql_select($sql);
	foreach ($result as $row)
	{
		$all_po_id.=$row[csf('po_id')].",";
	}
	$all_po_id=substr($all_po_id,0,-1);
	
	$budget_qty_array=array(); $po_data_array=array();
	$sql_budget= sql_select("select a.job_no, a.job_no_prefix_num, a.buyer_name, $year, b.id as po_id, b.po_number, c.item_number_id as item_id, c.color_number_id as color_id, $null_cond(c.size_number_id,0) as size_id, e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width, sum((d.cons/d.pcs)*c.plan_cut_qnty) as budget_qty from wo_po_details_master a, wo_po_break_down b, wo_po_color_size_breakdown c, wo_pre_cos_fab_co_avg_con_dtls d, wo_pre_cost_fabric_cost_dtls e where a.job_no=b.job_no_mst and b.id=c.po_break_down_id and c.po_break_down_id=d.po_break_down_id and c.color_number_id=d.color_number_id and c.size_number_id=d.gmts_sizes and d.pre_cost_fabric_cost_dtls_id=e.id and c.job_no_mst=e.job_no and c.item_number_id=e.item_number_id and a.is_deleted=0 and a.status_active=1 and b.id in($all_po_id) group by a.job_no, a.job_no_prefix_num, a.buyer_name,a.insert_date, b.id, b.po_number, c.item_number_id, c.color_number_id, nvl(c.size_number_id,0), e.body_part_id, e.lib_yarn_count_deter_id, e.gsm_weight, d.dia_width");
	foreach ($sql_budget as $row)
	{
		$budget_qty_array[$row[csf('buyer_name')]][$row[csf('po_id')]][$row[csf('job_no')]][$row[csf('item_id')]][$row[csf('body_part_id')]][$row[csf('lib_yarn_count_deter_id')]][$row[csf('gsm_weight')]][$row[csf('dia_width')]][$row[csf('color_id')]][$row[csf('size_id')]]=$row[csf('budget_qty')];
		
		$po_data_array[$row[csf('po_id')]]['po_no']=$row[csf('po_number')];
		$po_data_array[$row[csf('po_id')]]['prefix']=$row[csf('job_no_prefix_num')];
		$po_data_array[$row[csf('po_id')]]['year']=$row[csf('year')];
	}
	$i=1;
	foreach($result as $row)
	{
		$budget_qty=$budget_qty_array[$row[csf('buyer_id')]][$row[csf('po_id')]][$row[csf('job_no')]][$row[csf('item_id')]][$row[csf('body_part')]][$row[csf('determination_id')]][$row[csf('gsm')]][$row[csf('dia')]][$row[csf('color_id')]][$row[csf('size_id')]];
		
		if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
	?>
		<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>"> 
            <td width="40"><? echo $i; ?></td>
            <td width="60" style="word-break:break-all;"><? echo $buyer_arr[$row[csf('buyer_id')]]; ?></td>
            <td width="50"><p><? echo $po_data_array[$row[csf('po_id')]]['year']; ?></p></td>
            <td width="60"><p><? echo $po_data_array[$row[csf('po_id')]]['prefix']; ?></p></td>
            <td width="80" style="word-break:break-all;"><p><? echo $po_data_array[$row[csf('po_id')]]['po_no']; ?></p></td>
            <td width="100" style="word-break:break-all;"><p><? echo $garments_item[$row[csf('item_id')]]; ?></p></td>
            <td width="100" style="word-break:break-all;"><? echo $body_part[$row[csf('body_part')]]; ?></td>
            <td width="150" style="word-break:break-all;"><? echo $constructtion_arr[$row[csf('determination_id')]].", ".$composition_arr[$row[csf('determination_id')]]; ?></td>
            <td width="60" style="word-break:break-all;" id="gsm<? echo $i; ?>"><? echo $row[csf('gsm')]; ?></td>
            <td width="60" style="word-break:break-all;" id="dia<? echo $i; ?>"><? echo $row[csf('dia')]; ?></td>
            <td width="80" style="word-break:break-all;"><? echo $color_arr[$row[csf('color_id')]]; ?></td>
            <td width="60"><? echo $sizeArr[$row[csf('size_id')]]; ?></td>
            <td width="80" align="right"><? echo number_format($budget_qty,2,'.',''); ?></td>
            <td align="center">
            	<input type="text" class="text_boxes_numeric" style="width:80px" id="reqsnQty<? echo $i; ?>" name="reqsnQty[]" value="<? echo number_format($row[csf('reqn_qty')],2,'.',''); ?>"/>
                <input type="hidden" value="<? echo $row[csf('buyer_id')]; ?>" id="buyerId<? echo $i; ?>" name="buyerId[]"/>
                <input type="hidden" value="<? echo $row[csf('po_id')]; ?>" id="poId<? echo $i; ?>" name="poId[]"/>
                <input type="hidden" value="<? echo $row[csf('determination_id')]; ?>" id="deterId<? echo $i; ?>" name="deterId[]"/>
                <input type="hidden" value="<? echo $row[csf('color_id')]; ?>" id="colorId<? echo $i; ?>" name="colorId[]"/>
                <input type="hidden" value="<? echo $row[csf('item_id')]; ?>" id="itemId<? echo $i; ?>" name="itemId[]"/>
                <input type="hidden" value="<? echo $row[csf('body_part')]; ?>" id="bodyPartId<? echo $i; ?>" name="bodyPartId[]"/>
                <input type="hidden" value="<? echo $row[csf('job_no')]; ?>" id="jobNo<? echo $i; ?>" name="jobNo[]"/>
                <input type="hidden" value="<? echo $row[csf('size_id')]; ?>" id="sizeId<? echo $i; ?>" name="sizeId[]"/>
                <input type="hidden" value="<? echo $row[csf('id')]; ?>" id="dtlsId<? echo $i; ?>" name="dtlsId[]"/>
            </td>
        </tr>
	<?		
		$i++;
	}
				
	exit();
}

?>
