<?
header('Content-type:text/html; charset=utf-8');
session_start();
include('../../../includes/common.php');

$user_id = $_SESSION['logic_erp']["user_id"];
if( $_SESSION['logic_erp']['user_id'] == "" ) { header("location:login.php"); die; }
$permission=$_SESSION['page_permission'];

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


if($action=="load_drop_down_sewing_com")
{
	$data = explode("_",$data);
	$company_id=$data[1];

	if($data[0]==1)
	{
		echo create_drop_down( "cbo_sewing_company", 150, "select comp.id, comp.company_name from lib_company comp where comp.status_active=1 and comp.is_deleted=0 $company_cond order by comp.company_name","id,company_name",1, "--Select Sewing Company--", "$company_id", "","" );
	}
	else if($data[0]==3)
	{
		echo create_drop_down( "cbo_sewing_company", 150, "select a.id,a.supplier_name from lib_supplier a, lib_supplier_party_type b where a.id=b.supplier_id and b.party_type=21 and a.status_active=1 group by a.id,a.supplier_name order by a.supplier_name","id,supplier_name", 1, "--Select Sewing Company--", 1, "" );
	}
	else
	{
		echo create_drop_down( "cbo_sewing_company", 150, $blank_array,"",1, "--Select Sewing Company--", 1, "" );
	}
	exit();
}

if($action=="load_drop_down_buyer")
{
	echo create_drop_down( "cbo_buyer_name", 150, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$data' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,30,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", 0, '',1 );  
	exit();
		
}

if ($action=="load_drop_down_store")
{	  
	echo create_drop_down("cbo_store_name",170, "select a.id, a.store_name from lib_store_location a, lib_store_location_category b where a.id= b.store_location_id and a.company_id='$data' and b.category_type=2 and a.status_active=1 and a.is_deleted=0 group by a.id, a.store_name order by a.store_name","id,store_name", 1, "-- Select store --", 0,"", 0);  	 
	exit();
}

if($action=="roll_maintained")
{
	$roll_maintained=return_field_value("fabric_roll_level","variable_settings_production","company_name ='$data' and variable_list=3 and is_deleted=0 and status_active=1");
	if($roll_maintained=="" || $roll_maintained==2) $roll_maintained=0; else $roll_maintained=$roll_maintained;
	
	echo "document.getElementById('roll_maintained').value 	= '".$roll_maintained."';\n";
	
	echo "$('#txt_batch_no').val('');\n";
	echo "$('#hidden_batch_id').val('');\n";
	echo "$('#cbo_buyer_name').val('0');\n";
	echo "$('#txt_issue_qnty').val('');\n";
	echo "$('#hidden_issue_qnty').val('');\n";
	echo "$('#txt_issue_req_qnty').val('');\n";
	echo "$('#hidden_prod_id').val('');\n";
	echo "$('#all_po_id').val('');\n";
	echo "$('#save_data').val('');\n";
	echo "$('#save_string').val('');\n";
	echo "$('#txt_order_numbers').val('');\n";
	echo "$('#txt_fabric_received').val('');\n";
	echo "$('#txt_cumulative_issued').val('');\n";
	echo "$('#txt_yet_to_issue').val('');\n";
	echo "$('#previous_prod_id').val('');\n";
	echo "$('#txt_fabric_desc').val('');\n";
	echo "$('#txt_rack').val('');\n";
	echo "$('#txt_shelf').val('');\n";
	echo "$('#cbo_body_part').val('0');\n";
	echo "$('#list_fabric_desc_container').html('');\n";
	
	if($roll_maintained==1 || $data==0)
	{
		echo "$('#txt_no_of_roll').val('');\n";
		echo "$('#txt_no_of_roll').attr('disabled','disabled');\n";
		echo "$('#txt_no_of_roll').attr('placeholder','Display');\n";
		
		echo "$('#txt_fabric_desc').removeAttr('disabled','disabled');\n";
		echo "$('#txt_fabric_desc').attr('readonly','readonly');\n";
		echo "$('#txt_fabric_desc').attr('placeholder','Double Click To Search');\n";
		echo "$('#txt_fabric_desc').attr('onDblClick','openmypage_fabricDescription();');\n";
		//echo "$('#fabricDesc_td').html('".'<input type="text" name="txt_fabric_desc" id="txt_fabric_desc" class="text_boxes" style="width:300px;" readonly placeholder="Double Click To Search" onDblClick="openmypage_fabricDescription();" />'."');\n";
	}
	else
	{
		echo "$('#txt_no_of_roll').removeAttr('disabled','disabled');\n";
		echo "$('#txt_no_of_roll').removeAttr('placeholder');\n";
		
		echo "$('#txt_fabric_desc').attr('disabled','disabled');\n";
		echo "$('#txt_fabric_desc').attr('placeholder','Display');\n";
		echo "$('#txt_fabric_desc').removeAttr('onDblClick');\n";
		//echo "$('#fabricDesc_td').html('".create_drop_down( "txt_fabric_desc", 310, $blank_array,'', 1, '-- Select Fabric Description --','0', '','','' )."');\n";	
	}
	
	exit();	
}

if ($action=="batch_number_popup")
{
	echo load_html_head_contents("Batch Number Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?>
	<script>
		function js_set_value(id,batch_no,without_order)
		{
			$('#hidden_batch_id').val(id);
			$('#hidden_batch_no').val(batch_no);
			$('#hidden_without_order').val(without_order);
			parent.emailwindow.hide();
		}
    </script>
</head>

<body>
<div align="center" style="width:800px;">
    <form name="searchbatchnofrm"  id="searchbatchnofrm">
        <fieldset style="width:790px;">
        <legend>Enter search words</legend>
            <table cellpadding="0" cellspacing="0" rules="1" border="1" width="770" class="rpt_table">
                <thead>
                    <th width="230">Batch Date Range</th>
                    <th width="170">Search By</th>
                    <th id="search_by_td_up" width="180">Enter Batch No</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                        <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                        <input type="hidden" name="hidden_batch_id" id="hidden_batch_id" class="text_boxes" value="">
                        <input type="hidden" name="hidden_batch_no" id="hidden_batch_no" class="text_boxes" value="">
                        <input type="hidden" name="hidden_without_order" id="hidden_without_order" class="text_boxes" value="">
                    </th>
                </thead>
                <tr>
                    <td align="center">
                        <input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:80px;">To<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:80px;">
                    </td>
                    <td align="center" width="160px">
						<?
							$search_by_arr=array(0=>"Batch No",1=>"Fabric Booking no.",2=>"Color");
							$dd="change_search_event(this.value, '0*0*0', '0*0*0', '../../') ";
							echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>
                    <td align="center" id="search_by_td" width="140px">
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                    </td>
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value+'_'+'<? echo $issue_purpose; ?>', 'create_batch_search_list_view', 'search_div', 'finish_fabric_issue_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
                <tr>
                    <td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
            </table>
           <div style="width:100%; margin-top:10px; margin-left:3px;" id="search_div" align="left"></div>
        </fieldset>
    </form>
</div>
</body>
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_batch_search_list_view")
{
	$data = explode("_",$data);
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];
	$issue_purpose =$data[5];

	if($start_date!="" && $end_date!="")
	{
		if($db_type==0)
		{
			$date_cond="and batch_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
		}
		else
		{
			$date_cond="and batch_date between '".change_date_format(trim($start_date),'','',1)."' and '".change_date_format(trim($end_date),'','',1)."'";	
		}
	}
	else
	{
		$date_cond="";
	}
	
	if(trim($data[0])!="")
	{
		if($search_by==0)
			$search_field_cond="and a.batch_no like '$search_string'";
		else if($search_by==1)
			$search_field_cond="and a.booking_no like '$search_string'";
		else
			$search_field_cond="and a.color_id in(select id from lib_color where color_name like '$search_string')";
	}
	else
	{
		$search_field_cond="";
	}
	
	$sample_booking_cond='';
	if($issue_purpose==8)
	{
		$sample_booking_cond="and a.booking_without_order=1";
	}
	else if($issue_purpose==4 || $issue_purpose==9)
	{
		$sample_booking_cond="and a.booking_without_order<>1";
	}
	
	$po_arr=array();
	$po_data=sql_select("select id, po_number, job_no_mst from wo_po_break_down");	
	foreach($po_data as $row)
	{
		$po_arr[$row[csf('id')]]['po_no']=$row[csf('po_number')];
		$po_arr[$row[csf('id')]]['job_no']=$row[csf('job_no_mst')];
	}
	
	if($db_type==0)
	{
		$order_id_arr=return_library_array( "select mst_id, group_concat(po_id) as po_id from pro_batch_create_dtls where status_active=1 and is_deleted=0 and po_id<>0 group by mst_id",'mst_id','order_id');
	}
	else
	{
		$order_id_arr=return_library_array( "select mst_id, LISTAGG(cast(po_id as VARCHAR2(4000)), ',') WITHIN GROUP (ORDER BY po_id) as po_id from pro_batch_create_dtls where status_active=1 and is_deleted=0 and po_id<>0 group by mst_id",'mst_id','po_id');
	}
	
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	$sql = "select a.id, a.batch_no, a.extention_no, a.batch_date, a.batch_weight,a. booking_no, a.color_id, a.batch_against, a.booking_without_order, a.re_dyeing_from from pro_batch_create_mst a, pro_finish_fabric_rcv_dtls b where a.id=b.batch_id and a.company_id=$company_id and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $search_field_cond $date_cond $sample_booking_cond group by a.id, a.batch_no, a.extention_no, a.batch_date, a.batch_weight,a. booking_no, a.color_id, a.batch_against, a.booking_without_order, a.re_dyeing_from"; 
	//echo $sql;
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="760" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="100">Batch No</th>
                <th width="80">Extention No</th>
                <th width="80">Batch Date</th>
                <th width="90">Batch Qnty</th>
                <th width="115">Booking No</th>
                <th width="80">Color</th>
                <th>Po No</th>
            </thead>
        </table>
        <div style="width:780px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="760" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1;
				$nameArray=sql_select( $sql );
				foreach($nameArray as $selectResult)
				{
					$po_no='';
					
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					
					/*$sql_po="select a.job_no_mst, a.po_number as po_no from wo_po_break_down a, pro_batch_create_dtls b where a.id=b.po_id and b.mst_id=".$selectResult[csf('id')]." and b.status_active=1 and b.is_deleted=0 group by a.id, a.job_no_mst, a.po_number";
					$poArray=sql_select( $sql_po );
					foreach ($poArray as $row)
					{
						if($po_no=='') $po_no=$row[csf('po_no')]; else $po_no.=",".$row[csf('po_no')];
					}*/
					
					$order_id=array_unique(explode(",",$order_id_arr[$selectResult[csf('id')]]));
					foreach($order_id as $value)
					{
						if($po_no=='') $po_no=$po_arr[$value]['po_no']; else $po_no.=",".$po_arr[$value]['po_no'];
					}
					
					if($po_no=='') $without_order=1; else $without_order=0;
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $selectResult[csf('id')]; ?>,'<? echo $selectResult[csf('batch_no')]; ?>','<? echo $without_order; ?>')"> 
						<td width="40" align="center"><? echo $i; ?></td>	
						<td width="100"><p><? echo $selectResult[csf('batch_no')]; ?></p></td>
						<td width="80"><p><? if($selectResult[csf('extention_no')]!=0) echo $selectResult[csf('extention_no')]; ?>&nbsp;</p></td>
						<td width="80"><? echo change_date_format($selectResult[csf('batch_date')]); ?></td>
						<td width="90" align="right"><? echo $selectResult[csf('batch_weight')]; ?>&nbsp;</td> 
						<td width="115"><p><? echo $selectResult[csf('booking_no')]; ?>&nbsp;</p></td>
						<td width="80"><p><? echo $color_arr[$selectResult[csf('color_id')]]; ?></p></td>
						<td><p><? echo $po_no; ?>&nbsp;</p></td>	
					</tr>
					<?
					$i++;
				}
			?>
            </table>
        </div>
	</div>           
<?

exit();
}

if($action=="load_drop_down_fabric_desc")
{
	$data=explode("**",$data);
	$batch_id=$data[0];
	$selected_id=$data[1];
	$fab_description=array();

	$sql="select a.id, a.product_name_details from product_details_master a, pro_finish_fabric_rcv_dtls b where a.id=b.prod_id and b.batch_id='$batch_id' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.product_name_details";
		
	echo create_drop_down( "txt_fabric_desc", 310, $sql,'id,product_name_details', 1, "-- Select Fabric Description --",$selected_id,'','');  
	exit();
	
}

if($action=='show_fabric_desc_listview')
{
	$issue_qty_array=array();
	$issData=sql_select("select prod_id, batch_id, rack_no, shelf_no, sum(issue_qnty) as qnty from inv_finish_fabric_issue_dtls where status_active=1 and is_deleted=0 group by prod_id, batch_id, rack_no, shelf_no");
	foreach($issData as $row)
	{
		$issue_qty_array[$row[csf('prod_id')]][$row[csf('batch_id')]][$row[csf('rack_no')]][$row[csf('shelf_no')]]=$row[csf('qnty')];
	}
	
	$recvRt_qty_array=array(); $issRt_qty_array=array();
	$rData=sql_select("select prod_id, batch_id_from_fissuertn as batch_id, rack, self, sum(case when transaction_type=3 then cons_quantity end) as recvrqnty, sum(case when transaction_type=4 then cons_quantity end) as issrqnty from inv_transaction where status_active=1 and is_deleted=0 and item_category=2 and transaction_type=3 group by prod_id, batch_id_from_fissuertn, rack, self");
	foreach($rData as $row)
	{
		$recvRt_qty_array[$row[csf('prod_id')]][$row[csf('batch_id')]][$row[csf('rack')]][$row[csf('self')]]=$row[csf('recvrqnty')];
		$issRt_qty_array[$row[csf('prod_id')]][$row[csf('batch_id')]][$row[csf('rack')]][$row[csf('self')]]=$row[csf('issrqnty')];
	}
	
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	$data_array=sql_select("select a.id, a.product_name_details, a.color, a.current_stock, b.batch_id, b.rack_no, b.shelf_no, sum(b.receive_qnty) as qnty from product_details_master a, pro_finish_fabric_rcv_dtls b where a.id=b.prod_id and b.batch_id='$data' and a.item_category_id=2 and b.trans_id!=0 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.id, a.product_name_details, a.color, a.current_stock, b.batch_id, b.rack_no, b.shelf_no");
	
	?>
    <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="490">
        <thead>
            <th width="30">SL</th>
            <th width="50">Prod. ID</th>
            <th width="130">Fabric Description</th>
            <th width="50">Rack</th>
            <th width="50">Shelf</th>
            <th width="60">Recv. Qty</th>
            <th width="60">Issue Qty</th>
            <th>Balance</th>
        </thead>
        <tbody>
            <? 
            $i=1;
            foreach($data_array as $row)
            {  
                if($i%2==0) $bgcolor="#E9F3FF"; else $bgcolor="#FFFFFF";
				
				$iss_qnty=$issue_qty_array[$row[csf('id')]][$row[csf('batch_id')]][$row[csf('rack_no')]][$row[csf('shelf_no')]];
				$recvRt_qnty=$recvRt_qty_array[$row[csf('id')]][$row[csf('batch_id')]][$row[csf('rack_no')]][$row[csf('shelf_no')]];
				$cum_iss_qty=$iss_qnty+$recvRt_qnty;
				
				$issRt_qnty=$issRt_qty_array[$row[csf('id')]][$row[csf('batch_id')]][$row[csf('rack_no')]][$row[csf('shelf_no')]];
				$cum_recv_qty=$row[csf('qnty')]+$issRt_qnty;
				$balance=$cum_recv_qty-$cum_iss_qty;
             ?>
                <tr bgcolor="<? echo $bgcolor; ?>" onClick='set_form_data("<? echo $row[csf('id')]."**".$row[csf('product_name_details')]."**".$row[csf('rack_no')]."**".$row[csf('shelf_no')]."**".$row[csf('current_stock')]."**".$color_arr[$row[csf('color')]]; ?>")' style="cursor:pointer" >
                    <td><? echo $i; ?></td>
                    <td><p><? echo $row[csf('id')]; ?></p></td>
                    <td><p><? echo $row[csf('product_name_details')]; ?></p></td>
                    <td><p><? echo $row[csf('rack_no')]; ?>&nbsp;</p></td>
                    <td><p><? echo $row[csf('shelf_no')]; ?>&nbsp;</p></td>
                    <td align="right"><? echo number_format($cum_recv_qty,2,'.',''); ?></td>
                    <td align="right"><? echo number_format($cum_iss_qty,2,'.',''); ?></td>
                    <td align="right"><? echo number_format($balance,2,'.',''); ?></td>
                </tr>
            <? 
            $i++; 
            } 
            ?>
        </tbody>
    </table>
<?
exit();
}

if ($action=="fabricDescription_popup")
{
	echo load_html_head_contents("Fabric Description Info", "../../../", 1, 1,'','','');
	extract($_REQUEST); 
?> 

	<script>
	
		var product_id='<? echo $hidden_prod_id; ?>'; product_details='<? echo $txt_fabric_desc; ?>';
			
		function check_product_duplication(tr_id)
		{
			var prod_id=$('#txt_prod_id'+tr_id).val();
			var prod_details=$('#txt_prod_details'+tr_id).val();
			
			var tot_row=$("#tbl_list_search tr").length;
			
			for(var i=1; i<=tot_row; i++)
			{
				var issueQnty=$('#txt_issue_qnty_'+i).val();
				
				if(issueQnty*1>0)
				{
					if($("#txt_prod_id"+i).val()!=prod_id)
					{
						alert("Product Mix Not Allow.");
						$('#txt_issue_qnty_'+tr_id).val('');	
						return;
					}
				}
			}
			
			product_id=prod_id;
			product_details=prod_details;
			
			var issue_qnty=$('#txt_issue_qnty_'+tr_id).val()*1;
			if(issue_qnty>0)
			{
				$('#search' + tr_id).css('background-color','yellow');
			}
			else
			{
				$('#search' + tr_id).css('background-color','#FFFFCC');
			}
		}
		
		function fnc_close()
		{
			var save_string='';	 var hidden_roll_issue_qnty=''; var no_of_roll=''; 
			var tot_row=$("#tbl_list_search tr").length;
			
			for(var i=1; i<=tot_row; i++)
			{
				var RollId=$('#txt_individual_id'+i).val();
				var RollNo=$('#txt_individual'+i).val();
				var issueQnty=$('#txt_issue_qnty_'+i).val();
				var txt_po_id=$('#txt_po_id_'+i).val();
				
				if(issueQnty*1>0)
				{
					if(save_string=="")
					{
						save_string=RollId+"_"+RollNo+"_"+issueQnty+"_"+txt_po_id;
					}
					else
					{
						save_string+=","+RollId+"_"+RollNo+"_"+issueQnty+"_"+txt_po_id;
					}
					
					if(RollNo*1>0)
					{
						no_of_roll=no_of_roll*1+1;	
					}
					
					hidden_roll_issue_qnty=hidden_roll_issue_qnty*1+issueQnty*1;
				}
			}
			
			$('#save_string').val( save_string );
			$('#hidden_roll_issue_qnty').val( hidden_roll_issue_qnty );
			$('#number_of_roll').val( no_of_roll );
			$('#product_id').val(product_id);	
			$('#product_details').val(product_details);	
			
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:780px;">

	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:770px;margin-left:10px">
        	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
            <input type="hidden" name="save_string" id="save_string" class="text_boxes" value="">
            <input type="hidden" name="hidden_roll_issue_qnty" id="hidden_roll_issue_qnty" class="text_boxes" value="">
            <input type="hidden" name="number_of_roll" id="number_of_roll" class="text_boxes" value="">
            <input type="hidden" name="product_id" id="product_id" class="text_boxes" value="">
            <input type="hidden" name="product_details" id="product_details" class="text_boxes" value="">
           
        	<div style="margin-top:10px" id="search_div">
            <? 
				$search_field="d.batch_id";
				$search_string=$hidden_batch_id;
				$sql="select b.id as po_id, b.po_number, c.id, c.roll_no, c.qnty, d.prod_id, e.product_name_details from wo_po_details_master a, wo_po_break_down b, pro_roll_details c, pro_finish_fabric_rcv_dtls d, product_details_master e where a.job_no=b.job_no_mst and b.id=c.po_breakdown_id and c.entry_form=4 and e.item_category_id=2 and c.dtls_id=d.id and d.prod_id=e.id and c.roll_no!=0 and e.company_id=$cbo_company_id and $search_field like '$search_string'";
				$result = sql_select($sql);
			?>
            	<div>
                    <table cellspacing="0" cellpadding="0" border="1" rules="all" width="770" class="rpt_table" >
                        <thead>
                            <th width="40">SL</th>
                            <th width="120">Order No</th>               
                            <th width="280">Fabric Description</th>
                            <th width="80">Roll No</th>
                            <th width="110">Roll Qnty</th>
                            <th>Issue Qnty</th> 
                        </thead>
                    </table>
                    <div style="width:770px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
                        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="750" class="rpt_table" id="tbl_list_search" >
                        <?
                            $issue_qnty_array=array();
                            $save_string=explode(",",$save_string);
            
                            for($i=0;$i<count($save_string);$i++)
                            {
                                $roll_wise_data=explode("_",$save_string[$i]);
                                $roll_id=$roll_wise_data[0];
                                $roll_issue_qnty=$roll_wise_data[2];
                                $issue_qnty_array[$roll_id]=$roll_issue_qnty;
                            }
                            
                            $i=1;
                            foreach($result as $row)
                            {
                                if ($i%2==0)  
                                    $bgcolor="#E9F3FF";
                                else
                                    $bgcolor="#FFFFFF";
                                
                                $roll_issue_qnty=$issue_qnty_array[$row[csf('id')]];
                                
                                if($roll_issue_qnty>0) $bgcolor="yellow"; else $bgcolor=$bgcolor;
                                
                                ?>
                                <tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i;?>"> 
                                    <td width="40" align="center"><? echo $i; ?>
                                        <input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i ?>" value="<? echo $row[csf('id')]; ?>"/> 
                                        <input type="hidden" name="txt_individual" id="txt_individual<?php echo $i ?>" value="<? echo $row[csf('roll_no')]; ?>"/> 
                                        <input type="hidden" id="txt_prod_id<?php echo $i ?>" value="<? echo $row[csf('prod_id')]; ?>" />
                                        <input type="hidden" id="txt_prod_details<?php echo $i ?>" value="<? echo $row[csf('product_name_details')]; ?>" />
                                        <input type="hidden" id="txt_po_id_<?php echo $i ?>" value="<? echo $row[csf('po_id')]; ?>" />
                                    </td>	
                                    <td width="120"><p><? echo $row[csf('po_number')]; ?></p></td>               
                                    <td width="280"><p><? echo $row[csf('product_name_details')]; ?></p></td>
                                    <td width="80" align="right"><p><? echo $row[csf('roll_no')]; ?></p></td>
                                    <td width="110" align="right"><p><? echo $row[csf('qnty')]; ?></p></td>                    
                                    <td align="center">
                                        <input type="text" name="txt_issue_qnty[]" id="txt_issue_qnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" value="<? echo $roll_issue_qnty; ?>" onKeyUp="check_product_duplication(<? echo $i; ?>);"/>
                                    </td>
                                </tr>
                            <?
                            $i++;
                            }
                        ?>
                        </table>
                    </div>
                </div> 
            </div> 
            <table width="750">
                 <tr>
                    <td align="center" >
                        <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                    </td>
                </tr>
            </table>
		</fieldset>
	</form>
</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=='create_product_search_list_view')
{
	$data = explode("**",$data);
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	if($data[2]==0) $buyer_name="%%"; else $buyer_name=$data[2]; 
	$company_id=$data[3];
	$hidden_prod_id=$data[4]; 
	$save_string=$data[5]; 
	
	if($search_by==1)
		$search_field="b.po_number";	
	else if($search_by==1)
		$search_field="a.job_no";	
	else
		$search_field="a.style_ref_no";
	
	 $sql="select b.id as po_id, b.po_number, c.id, c.roll_no, c.qnty, d.prod_id, e.product_name_details from wo_po_details_master a, wo_po_break_down b, pro_roll_details c,  pro_finish_fabric_rcv_dtls d, product_details_master e where a.job_no=b.job_no_mst and b.id=c.po_breakdown_id and c.entry_form=4 and c.dtls_id=d.id and d.prod_id=e.id and c.roll_no!=0 and e.company_id=$company_id and $search_field like '$search_string'";
	$result = sql_select($sql);
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="770" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="120">Order No</th>               
                <th width="280">Fabric Description</th>
                <th width="80">Roll No</th>
                <th width="110">Roll Qnty</th>
                <th>Issue Qnty</th> 
            </thead>
        </table>
        <div style="width:770px; overflow-y:scroll; max-height:230px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="750" class="rpt_table" id="tbl_list_search" >
            <?
				$issue_qnty_array=array();
				$save_string=explode(",",$save_string);

				for($i=0;$i<count($save_string);$i++)
				{
					$roll_wise_data=explode("_",$save_string[$i]);
					$roll_id=$roll_wise_data[0];
					$roll_issue_qnty=$roll_wise_data[2];
					$issue_qnty_array[$roll_id]=$roll_issue_qnty;
				}
				
				$i=1;
				foreach($result as $row)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
					
					$roll_issue_qnty=$issue_qnty_array[$row[csf('id')]];
					
					if($roll_issue_qnty>0) $bgcolor="yellow"; else $bgcolor=$bgcolor;
					
					?>
					<tr bgcolor="<? echo $bgcolor; ?>" id="search<? echo $i;?>"> 
						<td width="40" align="center"><? echo $i; ?>
                        	<input type="hidden" name="txt_individual_id" id="txt_individual_id<?php echo $i ?>" value="<? echo $row[csf('id')]; ?>"/> 
                            <input type="hidden" name="txt_individual" id="txt_individual<?php echo $i ?>" value="<? echo $row[csf('roll_no')]; ?>"/> 
                        	<input type="hidden" id="txt_prod_id<?php echo $i ?>" value="<? echo $row[csf('prod_id')]; ?>" />
                            <input type="hidden" id="txt_prod_details<?php echo $i ?>" value="<? echo $row[csf('product_name_details')]; ?>" />
                            <input type="hidden" id="txt_po_id_<?php echo $i ?>" value="<? echo $row[csf('po_id')]; ?>" />
                        </td>	
                        <td width="120"><p><? echo $row[csf('po_number')]; ?></p></td>               
                        <td width="280"><p><? echo $row[csf('product_name_details')]; ?></p></td>
                        <td width="80" align="right"><p><? echo $row[csf('roll_no')]; ?></p></td>
                        <td width="110" align="right"><p><? echo $row[csf('qnty')]; ?></p></td>                    
                        <td align="center">
                        	<input type="text" name="txt_issue_qnty[]" id="txt_issue_qnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:80px" value="<? echo $roll_issue_qnty; ?>" onKeyUp="check_product_duplication(<? echo $i; ?>);"/>
                        </td>
					</tr>
				<?
                $i++;
				}
			?>
            </table>
        </div>
	</div> 
<?	
exit();
}

if ($action=="po_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	
	extract($_REQUEST);
	if($dtls_tbl_id!="")
	{
		$hide_qty_array=return_library_array( "select po_breakdown_id, quantity from order_wise_pro_details where dtls_id=$dtls_tbl_id and entry_form=18 and status_active=1 and is_deleted=0",'po_breakdown_id','quantity');
	}
	/*$data=explode("_",$data);
	$po_id=$data[0]; $type=$data[1];
	if($type==1) 
	{
		$save_data=$data[2];
		$prev_distribution_method=$data[3]; 
		$txt_issue_req_qnty=$data[4]; 
	}*/
?>
	<script>
	
		var roll_maintained='<? echo $roll_maintained; ?>';
		function distribute_qnty(str)
		{ 
			if(str==1)
			{
				var tot_po_qnty=$('#tot_po_qnty').val()*1;
				var txt_prop_issue_qnty=$('#txt_prop_issue_qnty').val()*1;
				var tblRow = $("#tbl_list_search tr").length;
				var balance =txt_prop_issue_qnty;
				var len=totalIssue=0; 
				var tot_placeholder_value=0;
				
				$("#tbl_list_search").find('tr').each(function()
				{
					var placeholder_value =$(this).find('input[name="txtIssueQnty[]"]').attr('placeholder');
					var issued_qnty =$(this).find('input[name="hideQnty[]"]').val();
					tot_placeholder_value = tot_placeholder_value*1+placeholder_value*1+issued_qnty*1;
				});
				
				if(txt_prop_issue_qnty>tot_placeholder_value)
				{
					var exceeds_qty=txt_prop_issue_qnty-tot_placeholder_value;
					alert("Total Issue Qty Exceeds Total Balance Qty (By "+exceeds_qty+" Qty).");
					$('#txt_prop_issue_qnty').val('');
					$("#tbl_list_search").find('tr').each(function()
					{
						var issued_qnty=$(this).find('input[name="hideQnty[]"]').val()*1;
						if(issued_qnty==0) issued_qnty='';
						$(this).find('input[name="txtIssueQnty[]"]').val(issued_qnty);
					});

					return;
				}
				
				$("#tbl_list_search").find('tr').each(function()
				{
					len=len+1;
					
					var placeholder_value =$(this).find('input[name="txtIssueQnty[]"]').attr('placeholder')*1+$(this).find('input[name="hideQnty[]"]').val()*1;
					
					if(balance>0)
					{
						if(placeholder_value<0) placeholder_value=0;
						if(balance>placeholder_value)
						{
							var issue_qnty=placeholder_value;
							balance=balance-placeholder_value;
						}
						else
						{
							var issue_qnty=balance;
							balance=0;
						}
						
						if(tblRow==len)
						{
							var issue_qnty=txt_prop_issue_qnty-totalIssue;							
						}
						
						totalIssue = totalIssue*1+issue_qnty*1;

						$(this).find('input[name="txtIssueQnty[]"]').val(issue_qnty.toFixed(2));
					}
					else
					{
						$(this).find('input[name="txtIssueQnty[]"]').val('');
					}
				});
			}
			else
			{
				$('#txt_prop_issue_qnty').val('');
				$("#tbl_list_search").find('tr').each(function()
				{
					$(this).find('input[name="txtIssueQnty[]"]').val('');
				});
			}
		}
		
		/*function distribute_qnty(str)
		{
			if(str==1)
			{
				var tot_po_qnty=$('#tot_po_qnty').val()*1;
				var txt_prop_issue_qnty=$('#txt_prop_issue_qnty').val()*1;
				var tblRow = $("#tbl_list_search tr").length;
				var len=totalIssue=0;
				
				if(txt_prop_issue_qnty>0)
				{
					$("#tbl_list_search").find('tr').each(function()
					{
						len=len+1;
						
						var po_qnty=$(this).find('input[name="txtPoQnty[]"]').val()*1;
						var perc=(po_qnty/tot_po_qnty)*100;
						
						var issue_qnty=(perc*txt_prop_issue_qnty)/100;
						
						totalIssue = totalIssue*1+issue_qnty*1;
						totalIssue = totalIssue.toFixed(2);						
						if(tblRow==len)
						{
							var balance = txt_prop_issue_qnty-totalIssue;
							if(balance!=0) issue_qnty=issue_qnty+(balance);							
						}
						
						$(this).find('input[name="txtIssueQnty[]"]').val(issue_qnty.toFixed(2));
	
					});
				}
			}
			else
			{
				$('#txt_prop_issue_qnty').val('');
				$("#tbl_list_search").find('tr').each(function()
				{
					$(this).find('input[name="txtIssueQnty[]"]').val('');
				});
			}
		}*/

		var selected_id = new Array();

		 function check_all_data() 
		 {
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length;

			tbl_row_count = tbl_row_count-1;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				js_set_value( i,1 );
			}
		}

		function toggle( x, origColor ) {
			var newColor = 'yellow';
			if ( x.style ) {
				x.style.backgroundColor = ( newColor == x.style.backgroundColor )? origColor : newColor;
			}
		}
		
		function set_all()
		{
			var old=document.getElementById('txt_po_row_id').value;
			if(old!="")
			{
				old=old.split(",");
				for(var i=0; i<old.length; i++)
				{
					js_set_value( old[i],0 )
				}
			}
		}

		function js_set_value( str )
		{
			toggle( document.getElementById( 'search' + str ), '#FFFFCC' );

			if( jQuery.inArray( $('#txt_individual_id' + str).val(), selected_id ) == -1 ) {
				selected_id.push( $('#txt_individual_id' + str).val() );
			}
			else {
				for( var i = 0; i < selected_id.length; i++ ) {
					if( selected_id[i] == $('#txt_individual_id' + str).val() ) break;
				}
				selected_id.splice( i, 1 );
			}
			var id = '';
			for( var i = 0; i < selected_id.length; i++ ) {
				id += selected_id[i] + ',';
			}
			id = id.substr( 0, id.length - 1 );

			$('#po_id').val( id );
		}
		
		function check_balance(row_no)
		{
			var placeholder_value =$('#txtIssueQnty_'+row_no).attr('placeholder')*1;
			var issued_qnty =$('#hideQnty_'+ row_no).val()*1;
			var qnty =$('#txtIssueQnty_'+row_no).val()*1;

			if(qnty>(placeholder_value+issued_qnty))
			{
				alert("Issue Qty Exceeds Balance Qty.");
				if(issued_qnty==0) issued_qnty='';
				$('#txtIssueQnty_'+row_no).val(issued_qnty);
			}
		}

		function fnc_close()
		{
			var save_data=''; var tot_issue_qnty='';
			var po_id_array = new Array(); var buyer_id =''; var po_no='';

			$("#tbl_list_search").find('tr').each(function()
			{
				var txtPoId=$(this).find('input[name="txtPoId[]"]').val();
				var txtPoName=$(this).find('input[name="txtPoName[]"]').val();
				var txtIssueQnty=$(this).find('input[name="txtIssueQnty[]"]').val();
				var buyerId=$(this).find('input[name="buyerId[]"]').val();

				if(txtIssueQnty*1>0)
				{
					if(save_data=="")
					{
						save_data=txtPoId+"_"+txtIssueQnty;
					}
					else
					{
						save_data+=","+txtPoId+"_"+txtIssueQnty;
					}
					
					if( jQuery.inArray(txtPoId, po_id_array) == -1 )
					{
						po_id_array.push(txtPoId);
						if(po_no=="") po_no=txtPoName; else po_no+=","+txtPoName;
					}
					
					if( buyer_id=="" )
					{
						buyer_id=buyerId;
					}
					
					tot_issue_qnty=tot_issue_qnty*1+txtIssueQnty*1;
				}
			});

			$('#save_data').val( save_data );
			$('#tot_issue_qnty').val(tot_issue_qnty);
			$('#all_po_id').val( po_id_array );
			$('#all_po_no').val( po_no );
			$('#buyer_id').val( buyer_id );
			$('#distribution_method').val( $('#cbo_distribiution_method').val());

			parent.emailwindow.hide();
		}
    </script>
</head>

<body>
	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:710px;margin-left:10px">
        	<input type="hidden" name="save_data" id="save_data" class="text_boxes" value="">
            <input type="hidden" name="tot_issue_qnty" id="tot_issue_qnty" class="text_boxes" value="">
            <input type="hidden" name="all_po_id" id="all_po_id" class="text_boxes" value="">
            <input type="hidden" name="all_po_no" id="all_po_no" class="text_boxes" value="">
            <input type="hidden" name="buyer_id" id="buyer_id" class="text_boxes" value="">
            <input type="hidden" name="distribution_method" id="distribution_method" class="text_boxes" value="">
            <div style="width:680px; margin-top:10px" align="center">
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="400" align="center">
                    <thead>
                        <th>Total Issue Qnty</th>
                        <th>Distribution Method</th>
                    </thead>
                    <tr class="general">
                        <td><input type="text" name="txt_prop_issue_qnty" id="txt_prop_issue_qnty" class="text_boxes_numeric" value="<? echo $txt_issue_req_qnty; ?>" style="width:120px" onBlur="distribute_qnty(document.getElementById('cbo_distribiution_method').value)"></td>
                        <td>
                            <?
                               // $distribiution_method=array(1=>"Proportionately",2=>"Manually");
								$distribiution_method=array(1=>"Distribute Based On Lowest Shipment Date",2=>"Manually");
                                echo create_drop_down( "cbo_distribiution_method", 250, $distribiution_method,"",0,"",$prev_distribution_method, "distribute_qnty(this.value);",0 );
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
            <div style="margin-left:10px; margin-top:10px">
                <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="660">
                    <thead>
                        <th width="150">PO No</th>
                        <th width="80">Shipment Date</th>
                        <th width="80">PO Qty</th>
                        <th width="80">Req. Qty</th>
                        <th width="80">Cumu. Recv. Qty</th>
                        <th width="80">Cumu. Issue Qty</th>
                        <th>Issue Qnty</th>
                    </thead>
                </table>
                <div style="width:680px; max-height:280px; overflow-y:scroll" id="list_container" align="left">
                    <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="660" id="tbl_list_search">
                        <?
						$batch_booking_sql=sql_select("select booking_no from pro_batch_create_mst where id='$batch_id' and status_active=1 and is_deleted=0 group by booking_no");
						$batch_booking=$batch_booking_sql[0][csf('booking_no')];	
						$req_qty_array=array();
						if($batch_booking!='')
						{	
							$reqQnty = "select po_break_down_id, sum(fin_fab_qnty) as fabric_qty from wo_booking_dtls where status_active=1 and is_deleted=0 and booking_no='$batch_booking' group by po_break_down_id"; 
							
							$reqQnty_res = sql_select($reqQnty);
							foreach($reqQnty_res as $req_val)
							{
								$req_qty_array[$req_val[csf('po_break_down_id')]]=$req_val[csf('fabric_qty')];
							}
						}
						
						if($db_type==0)
						{
							$all_batch_po_sql=sql_select("select group_concat(b.po_id) as po_id from pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id='$batch_id' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
						}
						else if($db_type==2)
						{
							$all_batch_po_sql=sql_select("select listagg(b.po_id,',') within group (order by b.po_id) as po_id from  pro_batch_create_mst a, pro_batch_create_dtls b where a.id=b.mst_id and a.id='$batch_id' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0");
						}
						$batch_po_id=$all_batch_po_sql[0][csf('po_id')];
						
						$cumu_rec_qty=array(); $cumu_iss_qty=array();
						if($batch_po_id!='')
						{
							$sql_cuml="select b.po_breakdown_id, 
										sum(case when b.entry_form in(7,37) and b.trans_type=1 and a.transaction_type=1 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_recv, 
										sum(case when b.entry_form=18 and b.trans_type=2 and a.transaction_type=2 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_issue,
										sum(CASE WHEN b.entry_form=46 and b.trans_type=3 and a.transaction_type=3 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS recv_rtn_qnty,
										sum(CASE WHEN b.entry_form=52 and b.trans_type=4 and a.transaction_type=4 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS iss_retn_qnty,
										sum(case when b.entry_form=15 and b.trans_type=5 and a.transaction_type=5 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_recv, 
										sum(case when b.entry_form=15 and b.trans_type=6 and a.transaction_type=6 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_issued
										from inv_transaction a, order_wise_pro_details b where a.id=b.trans_id and b.po_breakdown_id in($batch_po_id) and a.prod_id=$prod_id and b.prod_id=$prod_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.po_breakdown_id";
							//$sql_cuml="select po_breakdown_id, sum(quantity) as qnty from order_wise_pro_details where po_breakdown_id in ($batch_po_id) and entry_form=18 and status_active=1 and is_deleted=0 group by po_breakdown_id";
							$sql_result_cuml=sql_select($sql_cuml);
							foreach($sql_result_cuml as $row)
							{
								$cumu_rec_qty[$row[csf('po_breakdown_id')]]=$row[csf('finish_fabric_recv')]+$row[csf('iss_retn_qnty')]+$row[csf('finish_fabric_trans_recv')];
								$cumu_iss_qty[$row[csf('po_breakdown_id')]]=$row[csf('finish_fabric_issue')]+$row[csf('recv_rtn_qnty')]+$row[csf('finish_fabric_trans_issued')];
							}						
						}
						
                        $i=1; $tot_po_qnty=0; $finish_qnty_array=array(); $po_array=array();   
                        $explSaveData = explode(",",$save_data); 	
						
                        for($z=0;$z<count($explSaveData);$z++)
                        {
							$po_wise_data = explode("_",$explSaveData[$z]);
							$order_id=$po_wise_data[0];
							$finish_qnty=$po_wise_data[1];
							
							$finish_qnty_array[$order_id]=$finish_qnty;
                        }

                       $po_sql="select b.id, a.buyer_name, b.po_number, b.pub_shipment_date, a.total_set_qnty, b.po_quantity, sum(c.batch_qnty) as qnty from wo_po_details_master a, wo_po_break_down b, pro_batch_create_dtls c where a.job_no=b.job_no_mst and b.id=c.po_id and c.mst_id='$batch_id' and c.status_active=1 and c.is_deleted=0 group by b.id, a.buyer_name, b.po_number, b.pub_shipment_date, a.total_set_qnty, b.po_quantity";
                        $nameArray=sql_select($po_sql);
                        foreach($nameArray as $row)
                        {
                            if ($i%2==0)
                                $bgcolor="#E9F3FF";
                            else
                                $bgcolor="#FFFFFF";
                            
							$po_qnty_in_pcs=$row[csf('po_quantity')]*$row[csf('total_set_qnty')];
                            $tot_po_qnty+=$po_qnty_in_pcs;
							$issue_qnty=$finish_qnty_array[$row[csf('id')]];
							$hideQnty=$hide_qty_array[$row[csf('id')]];
							
							$po_array[]=$row[csf('id')];
                         ?>
                            <tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
                                <td width="150">
                                    <p><? echo $row[csf('po_number')]; ?></p>
                                    <input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>">
                                    <input type="hidden" name="txtPoName[]" id="txtPoName_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
                                    <input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
                                </td>
                                <td align="center" width="80"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
                                <td width="80" align="right">
                                    <? echo $po_qnty_in_pcs; ?>
                                    <input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_qnty_in_pcs; ?>">
                                </td>
                                <td width="80" align="right">
                                    <? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?>
                                </td>
                                <td width="80" align="right">
                                    <? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); ?>
                                </td>
                                <td width="80" align="right">
                                    <? 
										echo number_format($cumu_iss_qty[$row[csf('id')]],2,'.',''); 
										$cumul_balance=$cumu_rec_qty[$row[csf('id')]]-$cumu_iss_qty[$row[csf('id')]]; 
									?>
                                </td>
                                <td align="center">
                                    <input type="text" name="txtIssueQnty[]" id="txtIssueQnty_<? echo $i; ?>" class="text_boxes_numeric" placeholder="<? echo $cumul_balance; ?>" style="width:80px" value="<? echo $issue_qnty; ?>" onKeyUp="check_balance(<? echo $i; ?>);">
                                    <input type="hidden" name="hideQnty[]" id="hideQnty_<? echo $i; ?>" value="<? echo $hideQnty; ?>">
                                </td>
                            </tr>
                        <?
                        $i++;
                        }
						
						if($db_type==0)
						{
							$trans_po_id=return_field_value("group_concat(distinct(a.to_order_id)) as po_id","inv_item_transfer_mst a, inv_item_transfer_dtls b","a.id=b.mst_id and a.transfer_criteria=4 and b.batch_id='$batch_id' and b.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0","po_id");
						}
						else
						{
							$trans_po_id=return_field_value("LISTAGG(a.to_order_id, ',') WITHIN GROUP (ORDER BY a.to_order_id) as po_id","inv_item_transfer_mst a, inv_item_transfer_dtls b","a.id=b.mst_id and a.transfer_criteria=4 and b.batch_id='$batch_id' and b.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0","po_id");
						}
						
						$trans_po_id=array_unique(explode(",",$trans_po_id));
						$result=implode(",",array_diff($trans_po_id, $po_array));
						if($result!="")
						{
							
							$sql_cuml="select b.po_breakdown_id, 
										sum(case when b.entry_form in(7,37) and b.trans_type=1 and a.transaction_type=1 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_recv, 
										sum(case when b.entry_form=18 and b.trans_type=2 and a.transaction_type=2 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_issue,
										sum(CASE WHEN b.entry_form=46 and b.trans_type=3 and a.transaction_type=3 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS recv_rtn_qnty,
										sum(CASE WHEN b.entry_form=52 and b.trans_type=4 and a.transaction_type=4 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS iss_retn_qnty,
										sum(case when b.entry_form=15 and b.trans_type=5 and a.transaction_type=5 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_recv, 
										sum(case when b.entry_form=15 and b.trans_type=6 and a.transaction_type=6 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_issued
										from inv_transaction a, order_wise_pro_details b where a.id=b.trans_id and b.po_breakdown_id in($result) and a.prod_id=$prod_id and b.prod_id=$prod_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1 group by b.po_breakdown_id";
							$sql_result_cuml=sql_select($sql_cuml);
							foreach($sql_result_cuml as $row)
							{
								$cumu_rec_qty[$row[csf('po_breakdown_id')]]=$row[csf('finish_fabric_recv')]+$row[csf('iss_retn_qnty')]+$row[csf('finish_fabric_trans_recv')];
								$cumu_iss_qty[$row[csf('po_breakdown_id')]]=$row[csf('finish_fabric_issue')]+$row[csf('recv_rtn_qnty')]+$row[csf('finish_fabric_trans_issued')];
							}	
								
							$po_sql="select b.id, a.buyer_name, b.po_number, b.pub_shipment_date, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in ($result) order by b.pub_shipment_date, b.id";
							$nameArray=sql_select($po_sql);
							foreach($nameArray as $row)
							{
								if ($i%2==0)
									$bgcolor="#E9F3FF";
								else
									$bgcolor="#FFFFFF";
								
								$tot_po_qnty+=$row[csf('po_qnty_in_pcs')];
								$issue_qnty=$finish_qnty_array[$row[csf('id')]];
								$hideQnty=$hide_qty_array[$row[csf('id')]];
							 ?>
								<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
									<td width="150">
										<p><? echo $row[csf('po_number')]; ?></p>
										<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>">
										<input type="hidden" name="txtPoName[]" id="txtPoName_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
										<input type="hidden" name="buyerId[]" id="buyerId_<? echo $i; ?>" class="text_boxes" value="<? echo $row[csf('buyer_name')]; ?>">
									</td>
									<td align="center" width="80"><? echo change_date_format($row[csf('pub_shipment_date')]); ?></td>
									<td width="80" align="right">
										<? echo $row[csf('po_qnty_in_pcs')]; ?>
										<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $row[csf('po_qnty_in_pcs')]; ?>">
									</td>
                                    <td width="80" align="right">
										<? echo number_format($req_qty_array[$row[csf('id')]],2,'.',''); ?>
                                    </td>
                                    <td width="80" align="right">
                                        <? echo number_format($cumu_rec_qty[$row[csf('id')]],2,'.',''); ?>
                                    </td>
                                    <td width="80" align="right">
                                        <? 
											echo number_format($cumu_iss_qty[$row[csf('id')]],2,'.',''); 
											$cumul_balance=$cumu_rec_qty[$row[csf('id')]]-$cumu_iss_qty[$row[csf('id')]]; 
										?>
                                    </td>
									<td align="center">
										<input type="text" name="txtIssueQnty[]" id="txtIssueQnty_<? echo $i; ?>" class="text_boxes_numeric" placeholder="<? echo $cumul_balance; ?>" style="width:80px" value="<? echo $issue_qnty; ?>" onKeyUp="check_balance(<? echo $i; ?>);">
                                        <input type="hidden" name="hideQnty[]" id="hideQnty_<? echo $i; ?>" value="<? echo $hideQnty; ?>">
									</td>
								</tr>
							<?
							$i++;
							}
						}
                        ?>
                        <input type="hidden" name="tot_po_qnty" id="tot_po_qnty" class="text_boxes" value="<? echo $tot_po_qnty; ?>">
                    </table>
                </div>
                <table width="700">
                     <tr>
                        <td align="center" >
                            <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                        </td>
                    </tr>
                </table>
            </div>
		</fieldset>
	</form>
</body>

<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=="populate_data_about_order")
{
	$data=explode("**",$data);
	$order_id=$data[0];
	$prod_id=$data[1];
	$batch_id=$data[2];

	$sql=sql_select("select 
					sum(case when b.entry_form in(7,37) and b.trans_type=1 and a.transaction_type=1 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_recv, 
					sum(case when b.entry_form=18 and b.trans_type=2 and a.transaction_type=2 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_issue,
					sum(CASE WHEN b.entry_form=46 and b.trans_type=3 and a.transaction_type=3 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS recv_rtn_qnty,
					sum(CASE WHEN b.entry_form=52 and b.trans_type=4 and a.transaction_type=4 and a.batch_id_from_fissuertn=$batch_id THEN b.quantity ELSE 0 END) AS iss_retn_qnty,
					sum(case when b.entry_form=15 and b.trans_type=5 and a.transaction_type=5 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_recv, 
					sum(case when b.entry_form=15 and b.trans_type=6 and a.transaction_type=6 and a.pi_wo_batch_no=$batch_id then b.quantity end) as finish_fabric_trans_issued
					from inv_transaction a, order_wise_pro_details b where a.id=b.trans_id and b.po_breakdown_id in($order_id) and a.prod_id=$prod_id and b.prod_id=$prod_id and a.is_deleted=0 and a.status_active=1 and b.is_deleted=0 and b.status_active=1");

	$finish_fabric_recv=$sql[0][csf('finish_fabric_recv')]+$sql[0][csf('finish_fabric_trans_recv')]+$sql[0][csf('iss_retn_qnty')];
	$finish_fabric_issued=$sql[0][csf('finish_fabric_issue')]+$sql[0][csf('finish_fabric_trans_issued')]+$sql[0][csf('recv_rtn_qnty')];
	$yet_issue=$finish_fabric_recv-$finish_fabric_issued;
	
	if($db_type==0)
	{
		$order_nos=return_field_value("group_concat(po_number)","wo_po_break_down","id in($order_id)");	
	}
	else
	{
		$order_nos=return_field_value("LISTAGG(cast(po_number as varchar2(4000)), ',') WITHIN GROUP (ORDER BY id) as po_number","wo_po_break_down","id in($order_id)","po_number");
	}
	
	echo "$('#txt_order_numbers').val('".$order_nos."');\n";
	echo "$('#txt_fabric_received').val('".number_format($finish_fabric_recv,2)."');\n";
	echo "$('#txt_cumulative_issued').val('".number_format($finish_fabric_issued,2)."');\n";
	echo "$('#txt_yet_to_issue').val('".number_format($yet_issue,2)."');\n";
	
	exit();	
}

if($action=="populate_data_about_sample")
{
	$data=explode("**",$data);
	$batch_id=$data[0];
	$prod_id=$data[1];

	$sql=sql_select("select 
					sum(case when transaction_type=1 and pi_wo_batch_no=$batch_id then cons_quantity end) as finish_fabric_recv,
					sum(case when transaction_type=3 and batch_id_from_fissuertn=$batch_id then cons_quantity end) as finish_fabric_recv_return, 
					sum(case when transaction_type=2 and pi_wo_batch_no=$batch_id then cons_quantity end) as finish_fabric_issue,
					sum(case when transaction_type=4 and batch_id_from_fissuertn=$batch_id then cons_quantity end) as finish_fabric_iss_return
					from inv_transaction where prod_id=$prod_id and item_category=2 and is_deleted=0 and status_active=1");

	$finish_fabric_recv=$sql[0][csf('finish_fabric_recv')]+$sql[0][csf('finish_fabric_iss_return')];
	$finish_fabric_issued=$sql[0][csf('finish_fabric_issue')]+$sql[0][csf('finish_fabric_recv_return')];
	$yet_issue=$finish_fabric_recv-$finish_fabric_issued;
	
	echo "$('#txt_order_numbers').val('');\n";
	echo "$('#txt_fabric_received').val('".number_format($finish_fabric_recv,2)."');\n";
	echo "$('#txt_cumulative_issued').val('".number_format($finish_fabric_issued,2)."');\n";
	echo "$('#txt_yet_to_issue').val('".number_format($yet_issue,2)."');\n";
	
	$stock_qty=return_field_value("current_stock","product_details_master","id='$prod_id'");
	echo "$('#txt_global_stock').val('".$stock_qty."');\n"; 
	
	exit();	
}

if ($action=="finishFabricIssue_popup")
{
	echo load_html_head_contents("Finish Fabric Issue Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
		
		function js_set_value(data)
		{
			$('#finish_fabric_issue_id').val(data);
			parent.emailwindow.hide();
		}
		
    </script>

</head>

<body>
<div align="center" style="width:905px;">
	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:900px;margin-left:3px">
        <legend>Enter search words</legend>
            <table cellpadding="0" cellspacing="0" width="780" border="1" rules="all" class="rpt_table">
                <thead>
                    <th>Search By</th>
                    <th id="search_by_td_up">Please Enter Issue No</th>
                    <th width="220">Date Range</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px;" class="formbutton" />
                        <input type="hidden" name="finish_fabric_issue_id" id="finish_fabric_issue_id" class="text_boxes" value="">
                    </th>
                </thead>
                <tr class="general">
                    <td>
						<?
							$search_by_arr=array(1=>"Issue No",2=>"Challan No.");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../../');";
							echo create_drop_down( "cbo_search_by", 150, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>
                    <td id="search_by_td">
                        <input type="text" style="width:130px;" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                    </td>
                    <td>
                        <input type="text" style="width:80px;" class="datepicker"  name="txt_date_from" id="txt_date_from" readonly />&nbsp;TO&nbsp;
                        <input type="text" style="width:80px;" class="datepicker"  name="txt_date_to" id="txt_date_to" readonly />
                    </td>
                    <td>
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $cbo_company_id; ?>+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value, 'create_issue_search_list_view', 'search_div', 'finish_fabric_issue_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                    </td>
                </tr>
                <tr>                  
            	<td align="center" valign="middle" colspan="4">
					<? echo load_month_buttons(1);  ?>
                </td>
            </tr>  
            </table>
        	<div style="margin-top:10px" id="search_div"></div> 
		</fieldset>
	</form>
</div>    
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=='create_issue_search_list_view')
{
	$data = explode("_",$data);
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$company_id =$data[2];
	$txt_date_form =$data[3];
	$txt_date_to =$data[4];
	
	if($txt_date_form!="" && $txt_date_to!="")
	{ 
		if($db_type==0)
		{
			$txt_date_form=change_date_format($txt_date_form,"yyyy-mm-dd");
			$txt_date_to=change_date_format($txt_date_to,"yyyy-mm-dd");
		}
		else
		{
			$txt_date_form=change_date_format($txt_date_form,'','',1);
			$txt_date_to=change_date_format($txt_date_to,'','',1);	
		}
		
		$date_con=" and a.issue_date between '$txt_date_form' and '$txt_date_to'";
	}
 	else  
 	{
		$date_con="";
	}
	
	if($search_by==1)
		$search_field="a.issue_number";	
	else
		$search_field="a.challan_no";
	
	if($db_type==0) $year_field="YEAR(a.insert_date)"; 
	else if($db_type==2) $year_field="to_char(a.insert_date,'YYYY')";
	else $year_field="";//defined Later
	
 	$sql="select a.id, issue_number_prefix_num, $year_field as year, a.issue_number, a.challan_no, a.company_id, a.issue_date, a.issue_purpose, a.buyer_id, a.sample_type, sum(b.issue_qnty) as issue_qnty from inv_issue_master a, inv_finish_fabric_issue_dtls b where a.id=b.mst_id and a.item_category=2 and a.company_id=$company_id and $search_field like '$search_string' and a.entry_form=18 and a.status_active=1 and a.is_deleted=0 $date_con group by a.id, issue_number_prefix_num, a.issue_number, a.challan_no, a.company_id, a.issue_date, a.issue_purpose, a.buyer_id, a.sample_type, a.insert_date  order by a.id";
	//echo $sql;
	$company_short_name_arr = return_library_array("select id, company_short_name from lib_company","id","company_short_name");
	$sample_type_arr = return_library_array("select id, sample_name from lib_sample","id","sample_name");
	$buyer_arr=return_library_array( "select id, buyer_name from lib_buyer",'id','buyer_name');
	$arr=array(3=>$company_short_name_arr,6=>$yarn_issue_purpose,7=>$buyer_arr,8=>$sample_type_arr);

	echo  create_list_view("tbl_list_search", "Issue No,Year,Challan No,Company,Issue Date,Issue Qty,Issue Purpose,Buyer, Sample Type", "65,55,90,80,80,90,110,100","885","240",0, $sql, "js_set_value", "id", "", 1, "0,0,0,company_id,0,0,issue_purpose,buyer_id,sample_type", $arr, "issue_number_prefix_num,year,challan_no,company_id,issue_date,issue_qnty,issue_purpose,buyer_id,sample_type", '','','0,0,0,0,3,1,0,0,0');
	
	exit();
}

if($action=='populate_data_from_issue_master')
{
	$data_array=sql_select("select issue_number, challan_no, company_id, issue_date, issue_purpose, buyer_id, sample_type, knit_dye_source, knit_dye_company, cutt_req_no from inv_issue_master where id='$data'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('update_id').value 					= '".$data."';\n";
		echo "document.getElementById('txt_system_id').value 				= '".$row[csf("issue_number")]."';\n";
		echo "document.getElementById('cbo_issue_purpose').value 			= '".$row[csf("issue_purpose")]."';\n";
		
		echo "active_inactive(".$row[csf("issue_purpose")].",0);\n";
		
		echo "document.getElementById('cbo_sample_type').value 				= '".$row[csf("sample_type")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";
		echo "document.getElementById('txt_challan_no').value 				= '".$row[csf("challan_no")]."';\n";
		echo "document.getElementById('txt_issue_date').value 				= '".change_date_format($row[csf("issue_date")])."';\n";
		echo "document.getElementById('cbo_sewing_source').value 			= '".$row[csf("knit_dye_source")]."';\n";
		
		echo "load_drop_down( 'requires/finish_fabric_issue_controller', ".$row[csf("knit_dye_source")]."+'_'+".$row[csf("company_id")].", 'load_drop_down_sewing_com','sewingcom_td');\n";
		
		echo "document.getElementById('cbo_sewing_company').value 			= '".$row[csf("knit_dye_company")]."';\n";
		echo "document.getElementById('cbo_buyer_name').value 				= '".$row[csf("buyer_id")]."';\n";
		echo "document.getElementById('txt_cut_req').value 					= '".$row[csf("cutt_req_no")]."';\n";
		echo "$('#cbo_company_id').attr('disabled','disabled');\n";
		echo "$('#cbo_issue_purpose').attr('disabled','disabled');\n";
		
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_fabric_issue_entry',1,1);\n"; 
		
		exit();
	}
}

if($action=="show_finish_fabric_issue_listview")
{
	$product_arr = return_library_array("select id, product_name_details from product_details_master where item_category_id=2","id","product_name_details");
	$store_arr=return_library_array( "select id, store_name from lib_store_location",'id','store_name');
	$po_arr=return_library_array( "select id, po_number from wo_po_break_down",'id','po_number');
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$sql="select id,batch_id,prod_id,issue_qnty,store_id,no_of_roll,order_id from inv_finish_fabric_issue_dtls where mst_id='$data' and status_active = '1' and is_deleted = '0'";
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="730" class="rpt_table" >
            <thead>
                <th width="30">SL</th>
                <th width="80">Batch No</th>
                <th width="170">Fabric Description</th>
                <th width="90">Issue Quantity</th>
                <th width="60">No Of Roll</th>
                <th width="100">Store</th>
                <th>Order Numbers</th>
            </thead>
        </table>
        <div style="width:730px; overflow-y:scroll; max-height:210px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="712" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1; 
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $row)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
						
					if($row[csf('order_id')]!="")
					{
						$po_ids=explode(",",$row[csf('order_id')]);
						foreach($po_ids as $po_id)
						{
							$order_nos.=$po_arr[$po_id].",";
						}
						/*if($db_type==0)
						{
							$order_nos=return_field_value("group_concat(po_number)","wo_po_break_down","id in(".$row[csf('order_id')].")");	
						}
						else
						{
							$order_nos=return_field_value("LISTAGG(po_number, ',') WITHIN GROUP (ORDER BY id) as po_number","wo_po_break_down","id in(".$row[csf('order_id')].")","po_number");	
						}*/
						
						$order_nos=chop($order_nos,",");
					}
					else
						$order_nos='';
					
					?>
                        <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>)"> 
                            <td width="30" align="center"><? echo $i; ?></td>	
                            <td width="80"><p><? echo $batch_arr[$row[csf('batch_id')]]; ?></p></td>
                            <td width="170"><p><? echo $product_arr[$row[csf('prod_id')]]; ?></p></td>
                            <td width="90" align="right"><? echo number_format($row[csf('issue_qnty')],2); ?></td>
                            <td width="60" align="right"><? echo $row[csf('no_of_roll')]; ?>&nbsp;</td> 
                            <td width="100"><p><? echo $store_arr[$row[csf('store_id')]]; ?>&nbsp;</p></td>
                            <td><p><? echo $order_nos; ?>&nbsp;</p></td>
                        </tr>
                    <?
                    $i++;
				}
			?>
            </table>
        </div>
	</div>   
    <?
	exit();
}

if($action=='populate_issue_details_form_data')
{
	$data=explode("**",$data);
	$id=$data[0];
	$roll_maintained=$data[1];
	
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');
	
	$data_array=sql_select("select id, mst_id, trans_id, batch_id, prod_id, issue_qnty, store_id, no_of_roll, remarks, rack_no, shelf_no, cutting_unit, order_id, order_save_string, roll_save_string, body_part_id from inv_finish_fabric_issue_dtls where id='$id'");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('update_dtls_id').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('cbo_store_name').value 				= '".$row[csf("store_id")]."';\n";
		echo "document.getElementById('txt_batch_no').value 				= '".$batch_arr[$row[csf("batch_id")]]."';\n";
		echo "document.getElementById('hidden_batch_id').value 				= '".$row[csf("batch_id")]."';\n";
		
		if($roll_maintained!=1)
		{
			echo "show_list_view('".$row[csf('batch_id')]."','show_fabric_desc_listview','list_fabric_desc_container','requires/finish_fabric_issue_controller','');\n";
		}
		
		echo "load_drop_down('requires/finish_fabric_issue_controller',".$row[csf("prod_id")]."+'**'+".$row[csf("batch_id")].",'load_drop_down_body_part','body_part_td');\n";
		
		$product_data=sql_select("select current_stock, product_name_details, color from product_details_master where id=".$row[csf("prod_id")]);
		$product_details=$product_data[0][csf('product_name_details')];
		$stock_qty=$product_data[0][csf('current_stock')];
		$color=$color_arr[$product_data[0][csf('color')]];
		
		echo "document.getElementById('txt_fabric_desc').value 			= '".$product_details."';\n";
		echo "$('#txt_global_stock').val('".$stock_qty."');\n";
		echo "$('#txt_color').val('".$color."');\n"; 
		echo "document.getElementById('hidden_prod_id').value 				= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('previous_prod_id').value 			= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('txt_issue_qnty').value 				= '".$row[csf("issue_qnty")]."';\n";
		echo "document.getElementById('hidden_issue_qnty').value 			= '".$row[csf("issue_qnty")]."';\n";
		echo "document.getElementById('txt_issue_req_qnty').value 			= '".$row[csf("issue_qnty")]."';\n";
		echo "document.getElementById('all_po_id').value 					= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('save_string').value 					= '".$row[csf("roll_save_string")]."';\n";
		echo "document.getElementById('save_data').value 					= '".$row[csf("order_save_string")]."';\n";
		echo "document.getElementById('txt_no_of_roll').value 				= '".$row[csf("no_of_roll")]."';\n";
		echo "document.getElementById('txt_remarks').value 					= '".$row[csf("remarks")]."';\n";
		echo "document.getElementById('cbo_body_part').value 				= '".$row[csf("body_part_id")]."';\n";
		echo "document.getElementById('txt_rack').value 					= '".$row[csf("rack_no")]."';\n";
		echo "document.getElementById('txt_shelf').value 					= '".$row[csf("shelf_no")]."';\n";
		echo "document.getElementById('cbo_cutting_floor').value 			= '".$row[csf("cutting_unit")]."';\n";
		echo "document.getElementById('update_trans_id').value 				= '".$row[csf("trans_id")]."';\n";
		
		if($row[csf("order_id")]!="")
		{
			echo "po_fld_reset(0);\n";
			echo "get_php_form_data('".$row[csf("order_id")]."'+'**'+".$row[csf("prod_id")]."+'**'+".$row[csf("batch_id")].", 'populate_data_about_order', 'requires/finish_fabric_issue_controller' );\n";
		}
		else
		{
			echo "po_fld_reset(1);\n";
			echo "get_php_form_data('".$row[csf("batch_id")]."'+'**'+".$row[csf("prod_id")].", 'populate_data_about_sample', 'requires/finish_fabric_issue_controller' );\n";
		}
		
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_fabric_issue_entry',1,1);\n"; 
		
		exit();
	}
}

//data save update delete here------------------------------//
if($action=="save_update_delete")
{	 
	$process = array( &$_POST );
	extract(check_magic_quote_gpc( $process )); 
	
	if( $operation==0 ) // Insert Here----------------------------------------------------------
	{
		$con = connect();
		if($db_type==0)	{ mysql_query("BEGIN"); }
		
		//if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		$finish_fabric_issue_num=''; $finish_update_id=''; $product_id=$hidden_prod_id;// $product_id=0;
		
		//if(str_replace("'","",$roll_maintained)==1) $product_id=$hidden_prod_id; else $product_id=$txt_fabric_desc;
		
		$stock_sql=sql_select("select current_stock, color from product_details_master where id=$product_id");
		$curr_stock_qnty=$stock_sql[0][csf('current_stock')];
		$color_id=$stock_sql[0][csf('color')];

		if(str_replace("'","",$txt_issue_qnty)>$curr_stock_qnty)
		{
			echo "17**Issue Quantity Exceeds The Current Stock Quantity"; 
			check_table_status( $_SESSION['menu_id'], 0 );
			die;			
		}
		
		if(str_replace("'","",$update_id)=="")
		{
			if($db_type==0) $year_cond="YEAR(insert_date)"; 
			else if($db_type==2) $year_cond="to_char(insert_date,'YYYY')";
			else $year_cond="";//defined Later
			
			$new_system_id=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'KFFI', date("Y",time()), 5, "select issue_number_prefix, issue_number_prefix_num from inv_issue_master where company_id=$cbo_company_id and entry_form=18 and $year_cond=".date('Y',time())." order by id desc ", "issue_number_prefix", "issue_number_prefix_num" ));
			$id=return_next_id( "id", "inv_issue_master", 1 ) ;
					 
			$field_array="id, issue_number_prefix, issue_number_prefix_num, issue_number, issue_purpose, entry_form, item_category, company_id, sample_type, issue_date, challan_no, knit_dye_source, knit_dye_company, buyer_id, cutt_req_no, inserted_by, insert_date";
			
			$data_array="(".$id.",'".$new_system_id[1]."',".$new_system_id[2].",'".$new_system_id[0]."',".$cbo_issue_purpose.",18,2,".$cbo_company_id.",".$cbo_sample_type.",".$txt_issue_date.",".$txt_challan_no.",".$cbo_sewing_source.",".$cbo_sewing_company.",".$cbo_buyer_name.",".$txt_cut_req.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			//echo "insert into inv_issue_master (".$field_array.") values ".$data_array;die;
			/*$rID=sql_insert("inv_issue_master",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0;*/ 
			
			$finish_fabric_issue_num=$new_system_id[0];
			$finish_update_id=$id;
		}
		else
		{
			$field_array_update="sample_type*issue_date*challan_no*knit_dye_source*knit_dye_company*buyer_id*cutt_req_no*updated_by*update_date";
			
			$data_array_update=$cbo_sample_type."*".$txt_issue_date."*".$txt_challan_no."*".$cbo_sewing_source."*".$cbo_sewing_company."*".$cbo_buyer_name."*".$txt_cut_req."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			/*$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
			if($rID) $flag=1; else $flag=0; */
			
			$finish_fabric_issue_num=str_replace("'","",$txt_system_id);
			$finish_update_id=str_replace("'","",$update_id);
		}
		
		$id_trans=return_next_id( "id", "inv_transaction", 1 ) ;
		
		$field_array_trans="id, mst_id, company_id, pi_wo_batch_no, prod_id, item_category, transaction_type, transaction_date, cons_uom, cons_quantity, issue_challan_no, store_id, rack, self, inserted_by, insert_date";
		
		$data_array_trans="(".$id_trans.",".$finish_update_id.",".$cbo_company_id.",".$hidden_batch_id.",".$product_id.",2,2,".$txt_issue_date.",0,".$txt_issue_qnty.",".$txt_challan_no.",".$cbo_store_name.",".$txt_rack.",".$txt_shelf.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		//echo "insert into inv_transaction (".$field_array_trans.") values ".$data_array_trans;die;
		/*$rID2=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} */
		
		$id_dtls=return_next_id( "id", "inv_finish_fabric_issue_dtls", 1) ;
		
		$field_array_dtls="id, mst_id, trans_id, batch_id, prod_id, issue_qnty, store_id, no_of_roll, body_part_id, remarks, rack_no, shelf_no, cutting_unit, order_id, roll_save_string, order_save_string, inserted_by, insert_date";
		
		$data_array_dtls="(".$id_dtls.",".$finish_update_id.",".$id_trans.",".$hidden_batch_id.",".$product_id.",".$txt_issue_qnty.",".$cbo_store_name.",".$txt_no_of_roll.",".$cbo_body_part.",".$txt_remarks.",".$txt_rack.",".$txt_shelf.",".$cbo_cutting_floor.",".$all_po_id.",".$save_string.",".$save_data.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		//echo "insert into inv_finish_fabric_issue_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
		/*$rID3=sql_insert("inv_finish_fabric_issue_dtls",$field_array_dtls,$data_array_dtls,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} */
		
		$field_array_prod_update="last_issued_qnty*current_stock*updated_by*update_date";
		
		$curr_stock_qnty=$curr_stock_qnty-str_replace("'","",$txt_issue_qnty);		
		$data_array_prod_update=$txt_issue_qnty."*".$curr_stock_qnty."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		/*$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
		if($flag==1) 
		{
			if($prod) $flag=1; else $flag=0; 
		}*/ 
		
		$data_array_roll='';
		//if(str_replace("'","",$roll_maintained)==1 && (str_replace("'","",$cbo_issue_purpose)==4 || str_replace("'","",$cbo_issue_purpose)==8 || str_replace("'","",$cbo_issue_purpose)==9))
		if(str_replace("'","",$roll_maintained)==1 && str_replace("'","",$save_string)!="")
		{
			$id_roll = return_next_id( "id", "pro_roll_details", 1 );
			$field_array_roll="id, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_no, roll_id, inserted_by, insert_date";
			
			$save_string=explode(",",str_replace("'","",$save_string));
			for($i=0;$i<count($save_string);$i++)
			{
				$roll_dtls=explode("_",$save_string[$i]);
				$roll_id=$roll_dtls[0];
				$roll_no=$roll_dtls[1];
				$roll_qnty=$roll_dtls[2];
				$order_id=$roll_dtls[3];
				
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array_roll.="$add_comma(".$id_roll.",".$finish_update_id.",".$id_dtls.",'".$order_id."',18,'".$roll_qnty."','".$roll_no."','".$roll_id."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$id_roll = $id_roll+1;
			}
			
			/*if($data_array_roll!="")
			{
				//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;	
				$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
				if($flag==1) 
				{
					if($rID4) $flag=1; else $flag=0; 
				}
			}*/
		}

		$data_array_prop='';
		//if(str_replace("'","",$cbo_issue_purpose)==4 || str_replace("'","",$cbo_issue_purpose)==9)
		if(str_replace("'","",$save_data)!="")
		{
			$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, inserted_by, insert_date";
			$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );
			
			$save_data=explode(",",str_replace("'","",$save_data));
			for($i=0;$i<count($save_data);$i++)
			{
				$order_dtls=explode("_",$save_data[$i]);
				$order_id=$order_dtls[0];
				$order_qnty=$order_dtls[1];
				
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array_prop.="$add_comma(".$id_prop.",".$id_trans.",2,18,".$id_dtls.",'".$order_id."',".$product_id.",'".$color_id."','".$order_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$id_prop = $id_prop+1;
			}
			
			/*//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
			if($data_array_prop!="")
			{
				$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
				if($flag==1) 
				{
					if($rID5) $flag=1; else $flag=0; 
				} 
			}*/
		}
		
		// Query Execution Start 
		
		if(str_replace("'","",$update_id)=="")
		{
			$rID=sql_insert("inv_issue_master",$field_array,$data_array,0);
			if($rID) $flag=1; else $flag=0; 
		}
		else
		{
			$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
			if($rID) $flag=1; else $flag=0; 
		}
		
		$rID2=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} 
		
		$rID3=sql_insert("inv_finish_fabric_issue_dtls",$field_array_dtls,$data_array_dtls,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} 
		
		$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
		if($flag==1) 
		{
			if($prod) $flag=1; else $flag=0; 
		} 
		if($data_array_roll!="")
		{
			//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;	
			$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			}
		}
		if($data_array_prop!="")
		{
			$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			} 
		}

		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**0**".$finish_update_id."**".$finish_fabric_issue_num;
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**";
			}
		}
		else if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con); 
				echo "0**0**".$finish_update_id."**".$finish_fabric_issue_num;
			}
			else
			{
				oci_rollback($con);
				echo "5**0**";
			}
		}
		
		check_table_status( $_SESSION['menu_id'],0);
		
		disconnect($con);
		die;
				
	}	
	else if ($operation==1) // Update Here----------------------------------------------------------
	{
		$con = connect();		
		if($db_type==0)	{ mysql_query("BEGIN"); }

		$product_id=$hidden_prod_id; $color_id=''; $curr_stock_qnty=''; $latest_current_stock='';
		
		$field_array_update="sample_type*issue_date*challan_no*knit_dye_source*knit_dye_company*buyer_id*cutt_req_no*updated_by*update_date";
		$data_array_update=$cbo_sample_type."*".$txt_issue_date."*".$txt_challan_no."*".$cbo_sewing_source."*".$cbo_sewing_company."*".$cbo_buyer_name."*".$txt_cut_req."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		/*$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; */
		
		$stock_sql=sql_select("select current_stock, color from product_details_master where id=$product_id");
		$curr_stock_qnty=$stock_sql[0][csf('current_stock')];
		$color_id=$stock_sql[0][csf('color')];
		$field_array_prod_update="last_issued_qnty*current_stock*updated_by*update_date";
		
		if($product_id==$previous_prod_id)
		{
			$latest_current_stock=$curr_stock_qnty+str_replace("'", '',$hidden_issue_qnty);	
			
			$curr_stock_qnty=$curr_stock_qnty-str_replace("'","",$txt_issue_qnty)+str_replace("'", '',$hidden_issue_qnty);		
			$data_array_prod_update=$txt_issue_qnty."*".$curr_stock_qnty."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";

			/*$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
			if($flag==1) 
			{
				if($prod) $flag=1; else $flag=0; 
			} */
		}
		else
		{
			$stock=return_field_value("current_stock","product_details_master","id=$previous_prod_id");
			$adjust_curr_stock=$stock+str_replace("'", '',$hidden_issue_qnty);
			/*$adjust_prod=sql_update("product_details_master","current_stock",$adjust_curr_stock,"id",$previous_prod_id,0);
			if($flag==1) 
			{
				if($adjust_prod) $flag=1; else $flag=0; 
			} */
			
			$latest_current_stock=$curr_stock_qnty;
			
			$curr_stock_qnty=$curr_stock_qnty-str_replace("'","",$txt_issue_qnty);		
			$data_array_prod_update=$txt_issue_qnty."*".$curr_stock_qnty."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			/*$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
			if($flag==1) 
			{
				if($prod) $flag=1; else $flag=0; 
			} */
		}

		if(str_replace("'","",$txt_issue_qnty)>$latest_current_stock)
		{
			echo "17**Issue Quantity Exceeds The Current Stock Quantity"; 
			die;			
		}
		
		$field_array_trans="prod_id*pi_wo_batch_no*transaction_date*store_id*cons_quantity*issue_challan_no*rack*self*updated_by*update_date";
		$data_array_trans=$product_id."*".$hidden_batch_id."*".$txt_issue_date."*".$cbo_store_name."*".$txt_issue_qnty."*".$txt_challan_no."*".$txt_rack."*".$txt_shelf."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";

		/*$rID2=sql_update("inv_transaction",$field_array_trans,$data_array_trans,"id",$update_trans_id);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		}*/
		
		$field_array_dtls="batch_id*prod_id*issue_qnty*store_id*no_of_roll*body_part_id*remarks*rack_no*shelf_no*cutting_unit*order_id*roll_save_string*order_save_string*updated_by*update_date";
		
		$data_array_dtls=$hidden_batch_id."*".$product_id."*".$txt_issue_qnty."*".$cbo_store_name."*".$txt_no_of_roll."*".$cbo_body_part."*".$txt_remarks."*".$txt_rack."*".$txt_shelf."*".$cbo_cutting_floor."*".$all_po_id."*".$save_string."*".$save_data."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";

		/*$rID3=sql_update("inv_finish_fabric_issue_dtls",$field_array_dtls,$data_array_dtls,"id",$update_dtls_id,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		}*/
		
		/*$delete_roll=execute_query( "delete from pro_roll_details where dtls_id=$update_dtls_id and entry_form=18",0);
		if($flag==1) 
		{
			if($delete_roll) $flag=1; else $flag=0; 
		} 
		
		$delete_prop=execute_query( "delete from order_wise_pro_details where dtls_id=$update_dtls_id and trans_id=$update_trans_id and entry_form=18",0);
		if($flag==1) 
		{
			if($delete_prop) $flag=1; else $flag=0; 
		}*/
		
		$data_array_roll='';
		//if(str_replace("'","",$roll_maintained)==1 && (str_replace("'","",$cbo_issue_purpose)==4 || str_replace("'","",$cbo_issue_purpose)==8 || str_replace("'","",$cbo_issue_purpose)==9))
		if(str_replace("'","",$roll_maintained)==1 && str_replace("'","",$save_string)!="")
		{
			$id_roll = return_next_id( "id", "pro_roll_details", 1 );
			$field_array_roll="id, mst_id, dtls_id, po_breakdown_id, entry_form, qnty, roll_no, roll_id, inserted_by, insert_date";
			
			$save_string=explode(",",str_replace("'","",$save_string));
			for($i=0;$i<count($save_string);$i++)
			{
				$roll_dtls=explode("_",$save_string[$i]);
				$roll_id=$roll_dtls[0];
				$roll_no=$roll_dtls[1];
				$roll_qnty=$roll_dtls[2];
				$order_id=$roll_dtls[3];
				
				if($i==0) $add_comma=""; else $add_comma=",";
				$data_array_roll.="$add_comma(".$id_roll.",".$update_id.",".$update_dtls_id.",'".$order_id."',18,'".$roll_qnty."','".$roll_no."','".$roll_id."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$id_roll = $id_roll+1;
			}
			
			/*if($data_array_roll!="")
			{
				//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;	
				$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
				if($flag==1) 
				{
					if($rID4) $flag=1; else $flag=0; 
				}
			}*/
		}
		
		$data_array_prop='';
		//if(str_replace("'","",$cbo_issue_purpose)==4 || str_replace("'","",$cbo_issue_purpose)==9)
		if(str_replace("'","",$save_data)!="")
		{
			$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, color_id, quantity, inserted_by, insert_date";
			$id_prop = return_next_id( "id", "order_wise_pro_details", 1 );

			$save_data=explode(",",str_replace("'","",$save_data));
			for($i=0;$i<count($save_data);$i++)
			{
				$order_dtls=explode("_",$save_data[$i]);
				$order_id=$order_dtls[0];
				$order_qnty=$order_dtls[1];
				
				if($i==0) $add_comma=""; else $add_comma=",";
				
				$data_array_prop.="$add_comma(".$id_prop.",".$update_trans_id.",2,18,".$update_dtls_id.",'".$order_id."',".$product_id.",'".$color_id."','".$order_qnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
				
				$id_prop = $id_prop+1;
			}
			
			//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
			/*if($data_array_prop!="")
			{
				$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
				if($flag==1) 
				{
					if($rID5) $flag=1; else $flag=0; 
				} 
			}*/
		}
		
		//Query Execution Start
		$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; 
		
		if($product_id==$previous_prod_id)
		{
			$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
			if($flag==1) 
			{
				if($prod) $flag=1; else $flag=0; 
			} 
		}
		else
		{
			$adjust_prod=sql_update("product_details_master","current_stock",$adjust_curr_stock,"id",$previous_prod_id,0);
			if($flag==1) 
			{
				if($adjust_prod) $flag=1; else $flag=0; 
			} 
			
			$prod=sql_update("product_details_master",$field_array_prod_update,$data_array_prod_update,"id",$product_id,0);
			if($flag==1) 
			{
				if($prod) $flag=1; else $flag=0; 
			} 
		}
		$rID2=sql_update("inv_transaction",$field_array_trans,$data_array_trans,"id",$update_trans_id);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		}
		
		$rID3=sql_update("inv_finish_fabric_issue_dtls",$field_array_dtls,$data_array_dtls,"id",$update_dtls_id,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		}
		
		$delete_roll=execute_query( "delete from pro_roll_details where dtls_id=$update_dtls_id and entry_form=18",0);
		if($flag==1) 
		{
			if($delete_roll) $flag=1; else $flag=0; 
		} 
		
		$delete_prop=execute_query( "delete from order_wise_pro_details where dtls_id=$update_dtls_id and trans_id=$update_trans_id and entry_form=18",0);
		if($flag==1) 
		{
			if($delete_prop) $flag=1; else $flag=0; 
		}
		if($data_array_roll!="")
		{
			//echo "insert into pro_roll_details (".$field_array_roll.") values ".$data_array_roll;die;	
			$rID4=sql_insert("pro_roll_details",$field_array_roll,$data_array_roll,0);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			}
		}
		
		if($data_array_prop!="")
		{
			$rID5=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID5) $flag=1; else $flag=0; 
			} 
		}
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**0**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_system_id);
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**1";
			}
		}
		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				oci_commit($con); 
				echo "1**0**".str_replace("'","",$update_id)."**".str_replace("'","",$txt_system_id);
			}
			else
			{
				oci_rollback($con);
				echo "6**1";
			}
		}	
		disconnect($con);
		die;
 	}
}

if($action=="check_batch_no")
{
	$data=explode("**",$data);
	$sample_booking_cond='';
	if($data[2]==8)
	{
		$sample_booking_cond="and booking_without_order=1";
	}
	else if($data[2]==4 || $data[2]==9)
	{
		$sample_booking_cond="and booking_without_order<>1";
	}
	
	$sql="select id, batch_no from pro_batch_create_mst where batch_no='".trim($data[0])."' and company_id='".$data[1]."' and is_deleted=0 and status_active=1 and entry_form in (0,7,37) $sample_booking_cond order by id desc";
	$data_array=sql_select($sql,1);
	if(count($data_array)>0)
	{
		$order_ids='';
		if($db_type==0)
		{
			$order_ids=return_field_value("group_concat(po_id) as po_id","pro_batch_create_dtls","status_active=1 and is_deleted=0 and po_id<>0 and mst_id=".$data_array[0][csf('id')],'po_id');
		}
		else
		{
			$order_ids=return_field_value( "LISTAGG(cast(po_id as VARCHAR2(4000)), ',') WITHIN GROUP (ORDER BY po_id) as po_id","pro_batch_create_dtls","status_active=1 and is_deleted=0 and po_id<>0 and mst_id=".$data_array[0][csf('id')],'po_id');
		}
		if($order_ids=="") $without_order=1; else $without_order=0; 
		echo $data_array[0][csf('id')]."**".$without_order;
	}
	else
	{
		echo "0**";
	}
	
	exit();	
}

if($action=="load_drop_down_body_part")
{
	$data = explode("**",$data);
	$prod_id=$data[0];
	$batch_id=$data[1];
	
	if($db_type==0)
	{
		$show_body_part_id=return_field_value("group_concat(body_part_id) as body_part_id","pro_finish_fabric_rcv_dtls","prod_id=$prod_id and batch_id=$batch_id and status_active=1 and is_deleted=0",'body_part_id');
	}
	else
	{ 
		$show_body_part_id=return_field_value("LISTAGG(body_part_id, ',') WITHIN GROUP (ORDER BY body_part_id) as body_part_id","pro_finish_fabric_rcv_dtls","prod_id=$prod_id and batch_id=$batch_id and status_active=1 and is_deleted=0",'body_part_id');
	}
	
	$show_body_part_id=implode(",",array_unique(explode(",",$show_body_part_id)));
	echo create_drop_down( "cbo_body_part", 170, $body_part,"", 1, "-- Select Body Part --", 0, "",0, $show_body_part_id );
	exit();
}

if ($action=="finish_fabric_issue_print")
{
    extract($_REQUEST);
	$data=explode('*',$data);
	//print_r ($data);

	$sql="select id, issue_number, issue_purpose, sample_type, issue_date, challan_no, knit_dye_source, knit_dye_company, buyer_id, cutt_req_no from  inv_issue_master where id='$data[1]' and company_id='$data[0]' and entry_form=18";
	//echo $sql;die;
	$dataArray=sql_select($sql);
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$buyer_library=return_library_array( "select id, buyer_name from lib_buyer", "id", "buyer_name"  );
	$store_library=return_library_array( "select id, store_name from  lib_store_location", "id", "store_name"  );
	$country_arr=return_library_array( "select id, country_name from  lib_country", "id", "country_name"  );
	$supplier_arr=return_library_array( "select id, supplier_name from  lib_supplier", "id", "supplier_name"  );
	$sample_arr=return_library_array( "select id, sample_name from  lib_sample", "id", "sample_name"  );
	$cutting_floor_library=return_library_array( "select id, floor_name from lib_prod_floor where production_process=1 ", "id", "floor_name"  );
	$batch_color=return_library_array( "select id, color_id from pro_batch_create_mst", "id", "color_id");
	$style_ref=return_library_array( "select job_no, style_ref_no from wo_po_details_master", "job_no", "style_ref_no");
	$po_array=return_library_array( "select id, po_number from wo_po_break_down", "id", "po_number");
	$batch_arr = return_library_array("select id, batch_no from pro_batch_create_mst","id","batch_no");
	$color_arr=return_library_array( "select id, color_name from lib_color",'id','color_name');

	$floor_name_cutting=return_field_value("cutting_unit","inv_finish_fabric_issue_dtls","mst_id='$data[1]'");
	$product_array=array();
	$product_sql = sql_select("select id, product_name_details, gsm, dia_width from product_details_master where item_category_id=2 and status_active=1 and is_deleted=0");
	foreach($product_sql as $row)
	{
		$product_array[$row[csf("id")]]['product_name_details']=$row[csf("product_name_details")];
		$product_array[$row[csf("id")]]['gsm']=$row[csf("gsm")];
		$product_array[$row[csf("id")]]['dia_width']=$row[csf("dia_width")];
	}
	
	$booking_array=array();
	$booking_sql = sql_select("select b.po_break_down_id, b.gsm_weight, b.dia_width from wo_booking_mst a, wo_booking_dtls b where a.booking_no=b.booking_no and a.item_category=2 and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by b.po_break_down_id, b.gsm_weight, b.dia_width");
	foreach($booking_sql as $row)
	{
		$booking_array[$row[csf("po_break_down_id")]]['gsm_weight']=$row[csf("gsm_weight")];
		$booking_array[$row[csf("po_break_down_id")]]['dia_width']=$row[csf("dia_width")];
	}

	$sql_job="Select a.job_no_mst from  wo_po_break_down a, inv_finish_fabric_issue_dtls b where a.id=b.order_id and b.mst_id='$data[1]' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 group by a.job_no_mst";
	$result_sql_job=sql_select($sql_job);
	$job_no=''; $style_ref_no='';
	foreach($result_sql_job as $row)
	{
		if($job_no=='') $job_no=$row[csf("job_no_mst")]; else $job_no.=', '.$row[csf("job_no_mst")];
		if($style_ref_no=='') $style_ref_no=$style_ref[$row[csf("job_no_mst")]]; else $style_ref_no.=', '.$style_ref[$row[csf("job_no_mst")]];
	}
?>
<div style="width:930px;">
    <table width="900" cellspacing="0" align="right">
        <tr>
            <td colspan="6" align="center" style="font-size:22px"><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
        	<td colspan="6" align="center" style="font-size:14px">  
				<?
					$nameArray=sql_select( "select plot_no,level_no,road_no,block_no,country_id,province,city,zip_code,email,website from lib_company where id=$data[0]"); 
					foreach ($nameArray as $result)
					{ 
					?>
						Plot No: <? echo $result['plot_no']; ?> 
						Level No: <? echo $result['level_no']?>
						Road No: <? echo $result['road_no']; ?> 
						Block No: <? echo $result['block_no'];?> 
						City No: <? echo $result['city'];?> 
						Zip Code: <? echo $result['zip_code']; ?> 
						Province No: <?php echo $result['province'];?> 
						Country: <? echo $country_arr[$result['country_id']]; ?><br> 
						Email Address: <? echo $result['email'];?> 
						Website No: <? echo $result['website'];
					}
                ?> 
            </td>  
        </tr>
        <tr>
            <td colspan="6" align="center" style="font-size:18px"><strong><u><? echo $data[2]; ?> Challan</u></strong></td>
        </tr>
        <tr>
        	<td width="120"><strong>Issue ID :</strong></td><td width="175px"><? echo $dataArray[0][csf('issue_number')]; ?></td>
            <td width="130"><strong>Issue Purpose:</strong></td> <td width="175px"><? echo $yarn_issue_purpose[$dataArray[0][csf('issue_purpose')]]; ?></td>
            <td width="125"><strong>Sample Type:</strong></td><td width="175px"><? echo $sample_arr[$dataArray[0][csf('sample_type')]]; ?></td>
        </tr>
        <tr>
            <td><strong>Issue Date:</strong></td><td width="175px"><? echo change_date_format($dataArray[0][csf('issue_date')]); ?></td>
            <td><strong>Challan No:</strong></td><td width="175px"><? echo $dataArray[0][csf('challan_no')]; ?></td>
            <td><strong>Sewing Source:</strong></td> <td width="175px"><? echo $knitting_source[$dataArray[0][csf('knit_dye_source')]]; ?></td>
        </tr>
         <tr>
            <td><strong>Sewing Com:</strong></td><td width="175px"><? if ($dataArray[0][csf('knit_dye_source')]==1) echo $company_library[$dataArray[0][csf('knit_dye_company')]]; else if ($dataArray[0][csf('knit_dye_source')]==3) echo $supplier_arr[$dataArray[0][csf('knit_dye_company')]]; ?></td>
            <td><strong>Job No</strong></td> <td width="175px"><p><? echo $job_no; ?></p></td>
            <td><strong>Buyer Name:</strong></td><td width="175px"><? echo $buyer_library[$dataArray[0][csf('buyer_id')]]; ?></td>
        </tr>
        <tr style=" height:25px">
            <td><strong>Style Ref. No:</strong></td><td><? echo $style_ref_no; ?></td>
            <td><strong>Cutt. Req. No:</strong></td><td width="175px"><? echo $dataArray[0][csf('cutt_req_no')]; ?></td>
            <td><strong>Cutting Unit:</strong></td><td width="175px"><? echo $cutting_floor_library[$floor_name_cutting]; ?></td>
        </tr>
        <tr style=" height:20px">
            <td  colspan="3" id="barcode_img_id"></td>
        </tr>
        <tr style=" height:20px">
            <td colspan="6">&nbsp;</td>
        </tr>
    </table>
       
    <div style="width:100%; margin-top:20px;">
    <table align="right" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="60" >Batch No</th>
            <th width="70" >Color</th>
            <th width="120" >Order No</th>
            <th width="150" >Fabric Des.</th>
            <th width="60" >Roll</th>
            <th width="80" >Issue Qty</th>
            <th width="60" >Req. Dia</th>
            <th width="60" >Actual Dia</th>
            <th width="60" >Req. GSM</th>
            <th width="60" >Actual GSM</th>
            <th width="110" >Store</th>
            <th>Remarks</th>
        </thead>
        <tbody> 
<?
	
	$sql_dtls="select id, batch_id, prod_id, issue_qnty, no_of_roll, cutting_unit, remarks, order_id, store_id from inv_finish_fabric_issue_dtls where mst_id='$data[1]' and status_active=1 and is_deleted= 0";
	
	$sql_result= sql_select($sql_dtls);
	$i=1;
	foreach($sql_result as $row)
	{
		if ($i%2==0)$bgcolor="#E9F3FF";	 else $bgcolor="#FFFFFF";
	
		/*if($row[csf('order_id')]!="")
		{
			if($db_type==0)
			{
				$order_nos=return_field_value("group_concat(po_number)","wo_po_break_down","id in(".$row[csf("order_id")].")");	
			}
			else
			{
				$order_nos=return_field_value("LISTAGG(po_number, ', ') WITHIN GROUP (ORDER BY id) as po_number","wo_po_break_down","id in(".$row[csf("order_id")].")","po_number");
			}
		}
		else
			$order_nos='';*/
			//
			$po_no=array_unique(explode(",",$row[csf("order_id")]));
			$order_nos="";
			foreach($po_no as $val)
			{
				if ($order_nos=="") $order_nos=$po_array[$val]; else $order_nos.=", ".$po_array[$val];
			}
		
			$totalQnty +=$row[csf("issue_qnty")];
			$totalRoll +=$row[csf("no_of_roll")];
		?>
			<tr bgcolor="<? echo $bgcolor; ?>">
                <td align="center"><? echo $i; ?></td>
                <td><? echo $batch_arr[$row[csf("batch_id")]]; ?></td>
                <td><? echo $color_arr[$batch_color[$row[csf("batch_id")]]]; ?></td>
                <td><div style="width:120px; word-wrap:break-word"><? echo $order_nos; ?></div></td>
                <td><div style="width:150px; word-wrap:break-word"><? echo $product_array[$row[csf("prod_id")]]['product_name_details']; ?></div></td>
                <td align="right"><? echo $row[csf("no_of_roll")]; ?></td>
                <td align="right"><? echo number_format($row[csf("issue_qnty")],2); ?></td>
                <td align="center"><? echo $booking_array[$row[csf("order_id")]]['dia_width']; ?></td>
                <td align="center"><? echo $product_array[$row[csf("prod_id")]]['dia_width']; ?></td>
                <td align="center"><? echo $booking_array[$row[csf("order_id")]]['gsm_weight']; ?></td>
                <td align="center"><? echo $product_array[$row[csf("prod_id")]]['gsm']; ?></td>
                <td><? echo $store_library[$row[csf("store_id")]]; ?></td>
                <td><p><? echo $row[csf("remarks")]; ?></p></td>
			</tr>
	<? $i++; 
    } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" align="right"><strong>Total :</strong></td>
                <td align="right"><?php echo $totalRoll; ?></td>
                <td align="right"><?php echo $totalQnty; ?></td>
                <td align="right" colspan="6"><?php // echo $totalAmount; ?></td>
            </tr>                           
        </tfoot>
      </table>
        <br>
		 <?
            echo signature_table(21, $data[0], "900px");
         ?>
      </div>
   </div>  
 <script type="text/javascript" src="../../../js/jquery.js"></script> 
    <script type="text/javascript" src="../../../js/jquerybarcode.js"></script>
    <script>
		function generateBarcode( valuess )
		{
			var value = valuess;//$("#barcodeValue").val();
			// alert(value)
			var btype = 'code39';//$("input[name=btype]:checked").val();
			var renderer ='bmp';// $("input[name=renderer]:checked").val();
			 
			var settings = {
			  output:renderer,
			  bgColor: '#FFFFFF',
			  color: '#000000',
			  barWidth: 1,
			  barHeight: 30,
			  moduleSize:5,
			  posX: 10,
			  posY: 20,
			  addQuietZone: 1
			};
			//$("#barcode_img_id").html('11');
			 value = {code:value, rect: false};
			
			$("#barcode_img_id").show().barcode(value, btype, settings);
		} 
		generateBarcode('<? echo $data[3]; ?>');
	</script>
<?
exit();
}
?>
