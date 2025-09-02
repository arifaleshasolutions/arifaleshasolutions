<?
header('Content-type:text/html; charset=utf-8');
session_start();
if( $_SESSION['logic_erp']['user_id'] == "" ) header("location:login.php");

include('../../../includes/common.php');

$data=$_REQUEST['data'];
$action=$_REQUEST['action'];


 //-------------------START ----------------------------------------
$buyer_arr = return_library_array("select id, buyer_name from lib_buyer","id","buyer_name");
$company_arr = return_library_array("select id, company_name from lib_company","id","company_name");
$color_arr = return_library_array("select id, color_name from lib_color","id","color_name");
$size_arr = return_library_array("select id, size_name from lib_size","id","size_name");

$trim_group_arr =array();
$data_array=sql_select("select id, item_name, trim_uom from lib_item_group");
foreach($data_array as $row)
{
	$trim_group_arr[$row[csf('id')]]['name']=$row[csf('item_name')];
	$trim_group_arr[$row[csf('id')]]['uom']=$row[csf('trim_uom')];
}

if ($action=="load_drop_down_store")
{
	echo create_drop_down( "cbo_store_name", 140, "select id, store_name from lib_store_location where company_id='$data' and find_in_set(4,item_category_id) and status_active=1 and is_deleted=0 order by store_name","id,store_name", 1, "--Select store--", 0, "" );
	exit();
}


if ($action=="itemDescription_popup")
{
	echo load_html_head_contents("Item Description Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
	
		function js_set_value(id,data)
		{
			$('#hidden_prod_id').val(id);
			$('#hidden_data').val(data);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:800px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:790px; margin-left:7px">
		<legend>Enter search words</legend>           
            <table cellpadding="0" cellspacing="0" border="1" rules="all" width="620" class="rpt_table">
                <thead>
                	<th>Item Group</th>
                    <th>Item Description</th>
                    <th>Type</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                        <input type="hidden" name="hidden_prod_id" id="hidden_prod_id" class="text_boxes" value="">
                        <input type="hidden" name="hidden_data" id="hidden_data" class="text_boxes" value=""> 
                    </th> 
                </thead>
                <tr align="center">
                	<td>
						<?
                            echo create_drop_down( "cbo_item_group", 140, "select id,item_name from lib_item_group where item_category=4 and status_active and is_deleted=0 order by item_name", "id,item_name", 1, "-- All --", 0,  "",0 );
                        ?>	
                    </td>
                    <td>				
                        <input type="text" style="width:160px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 		
                    <td>
                    	<?
							$type=array(1=>"Order Wise",2=>"All");
                       		echo create_drop_down("cbo_type", 140, $type,"", 0, "", '0', "",0 );
                        ?>
                    </td>				
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_item_group').value+'_'+document.getElementById('cbo_type').value+'_'+document.getElementById('txt_company_id').value+'_'+'<? echo $all_po_id; ?>', 'create_itemDesc_search_list_view', 'search_div', 'trims_issue_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                     </td>
                </tr>
           </table>
            <div style="margin-top:10px;" id="search_div" align="left"></div> 
		</fieldset>
	</form>
</div>
</body>     
<script>
	$('#cbo_type').val(2);
</script>
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_itemDesc_search_list_view")
{
	$data = explode("_",$data);
	print_r ($data);die;
	$search_string="%".trim($data[0])."%";
	$type =$data[2];
	$company_id =$data[3];
	$all_po_id =$data[4];
	
	if($type==1) $search_field="a.product_name_details"; else $search_field="product_name_details";
	
	if(trim($data[0])!="")
		$search_field_cond="and $search_field like '$search_string'";
	else
		$search_field_cond="";
	
	if($data[1]==0) $item_group="%%"; else $item_group=$data[1]; 
	
	if($type==1)
	{	
		if($all_po_id=="") {echo "Please Select Buyer Order First";die;}
		
		$sql = "select a.id, a.item_group_id, a.product_name_details, a.brand_supplier, a.color, a.gmts_size, a.current_stock from product_details_master a, order_wise_pro_details b where a.id=b.prod_id and a.item_category_id='4' and b.po_breakdown_id in ($all_po_id) and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 and a.current_stock>0 and a.company_id=$company_id and a.item_group_id like '$item_group' $search_field_cond group by a.id";
		
	}
	else
	{
		$sql = "select id, item_group_id, product_name_details, brand_supplier, color, gmts_size, current_stock from product_details_master where item_category_id='4' and status_active=1 and is_deleted=0 and current_stock>0 and company_id=$company_id and item_group_id like '$item_group' $search_field_cond";
	}
	//echo $sql;die;
	$result = sql_select($sql);
	?>
	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="770" class="rpt_table">
		<thead>
			<th width="30">SL</th>
			<th width="80">Product ID</th>
			<th width="100">Item Group</th>
			<th width="160">Item Description</th>               
			<th width="90">Gmts. Color</th>
			<th width="80">Gmts. Size</th>
			<th width="100">Brand/ Supp Ref</th>
			<th>Stock Qnty</th>
		</thead>
	</table>
	<div style="width:788px; max-height:280px; overflow-y:scroll" id="list_container_batch" align="left">	 
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="770" class="rpt_table" id="tbl_list_search">  
		<?
			$i=1;
			foreach ($result as $row)
			{  
				if ($i%2==0)  
					$bgcolor="#E9F3FF";
				else
					$bgcolor="#FFFFFF";

				$data=$row[csf('item_group_id')]."**".$row[csf('product_name_details')]."**".$color_arr[$row[csf('color')]]."**".$row[csf('color')]."**".$size_arr[$row[csf('gmts_size')]]."**".$row[csf('gmts_size')]."**".$row[csf('brand_supplier')]."**".$trim_group_arr[$row[csf('item_group_id')]]['uom']; 
			?>
				<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="js_set_value(<? echo $row[csf('id')]; ?>,'<? echo $data; ?>');"> 
					<td width="30"><? echo $i; ?></td>
					<td width="80"><? echo $row[csf('id')]; ?></td>
					<td width="100"><p><? echo $trim_group_arr[$row[csf('item_group_id')]]['name']; ?></p></td>  
					<td width="160"><p><? echo $row[csf('product_name_details')]; ?></p></td>             
					<td width="90"><p><? echo $color_arr[$row[csf('color')]]; ?>&nbsp;</p></td>
					<td width="80"><p><? echo $size_arr[$row[csf('gmts_size')]]; ?>&nbsp;</p></td>
					<td width="100"><p><? echo $row[csf('brand_supplier')]; ?>&nbsp;</p></td>
					<td align="right"><? echo number_format($row[csf('current_stock')],2); ?></td>
				</tr>
			<?
			$i++;
			}
			?>
		</table>
	</div>
	<?	
	//$arr=array(1=>$trim_group_arr,3=>$color_arr,4=>$size_arr);
	//echo  create_list_view("tbl_list_search", "Product ID,Item Group,Item Description,Gmts. Color,Gmts. Size, Brand/ Supp,Stock Qnty", "80,100,170,90,80,90","785","280",0, $sql, "js_set_value", "id,product_name_details,brand_supplier,color,gmts_size", "", 1, "0,item_group_id,0,color,gmts_size,0,0", $arr, "id,item_group_id,product_name_details,color,gmts_size,brand_supplier,current_stock", '','','0,0,0,0,0,0,2');
	
	exit();
}

if ($action=="po_popup")
{
	echo load_html_head_contents("PO Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);

	$data=explode("**",$data);
	$po_id=$data[0]; $type=$data[1];

	if($type==1) 
	{
		$save_data=$data[2];
	}
?> 

	<script>
		
		function fn_show_check()
		{
			if(form_validation('cbo_buyer_name','Buyer Name')==false )
			{
				return;
			}	
					
			show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+<? echo $cbo_company_id; ?>+'_'+document.getElementById('cbo_buyer_name').value+'_'+'<? echo $all_po_id; ?>', 'create_po_search_list_view', 'search_div', 'trims_issue_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);hidden_field_reset();');
			set_all();
		}
		
		function calculate_total()
		{
			var tblRow = $("#tbl_list_search tbody tr").length;
			var total_issue=0;
			for(var i=1;i<=tblRow;i++)
			{
				var issue_qnty=$('#txtIssueQnty_'+i).val()*1;
				total_issue=total_issue*1+issue_qnty;
			}
			
			$('#total_issue').html(total_issue);
		}
		
		var selected_id = new Array();
		
		 function check_all_data() 
		 {
			var tbl_row_count = document.getElementById( 'tbl_list_search' ).rows.length; 

			tbl_row_count = tbl_row_count-1;
			for( var i = 1; i <= tbl_row_count; i++ ) {
				js_set_value( i );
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
		
		function js_set_value( str) 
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
		
		function show_trims_issue() 
		{ 
			var po_id=$('#po_id').val();
			show_list_view ( po_id+'**'+'1'+'**'+'<? echo $save_data; ?>', 'po_popup', 'search_div', 'trims_issue_entry_controller', '');
		}
		
		function hidden_field_reset()
		{
			$('#po_id').val('');
			$('#save_string').val( '' );
			$('#tot_trims_qnty').val( '' );
			selected_id = new Array();
		}
		
		function fnc_close()
		{
			var save_string='';	 var tot_trims_qnty=''; var po_id_array = new Array(); var po_no=''; var buyer_name='';
			
			$("#tbl_list_search").find('tbody tr').each(function()
			{
				var txtPoId=$(this).find('input[name="txtPoId[]"]').val();
				var txtPoName=$(this).find('input[name="txtPoName[]"]').val();
				var txtIssueQnty=$(this).find('input[name="txtIssueQnty[]"]').val();
				var buyerName=$(this).find('input[name="buyerName[]"]').val();

				tot_trims_qnty=tot_trims_qnty*1+txtIssueQnty*1;
				
				if(txtIssueQnty*1>0)
				{
					if(save_string=="")
					{
						save_string=txtPoId+"_"+txtIssueQnty;
					}
					else
					{
						save_string+=","+txtPoId+"_"+txtIssueQnty;
					}
					
					if(jQuery.inArray( txtPoId, po_id_array) == -1 ) 
					{
						po_id_array.push(txtPoId);
						if(po_no=="") po_no=txtPoName; else po_no+=","+txtPoName;
					}
					
					if(buyer_name=='') buyer_name=buyerName;
				}
			});
			
			$('#save_string').val( save_string );
			$('#tot_trims_qnty').val( tot_trims_qnty );
			$('#all_po_id').val( po_id_array );
			$('#all_po_no').val( po_no );
			$('#buyer_name').val( buyer_name );
			
			parent.emailwindow.hide();
		}
    </script>

</head>

<body>
	<?
	if($type!=1)
	{
	?>
	<form name="searchdescfrm"  id="searchdescfrm">
		<fieldset style="width:620px;margin-left:10px">
        	<input type="hidden" name="save_string" id="save_string" class="text_boxes" value="">
            <input type="hidden" name="tot_trims_qnty" id="tot_trims_qnty" class="text_boxes" value="">
            <input type="hidden" name="all_po_id" id="all_po_id" class="text_boxes" value="">
            <input type="hidden" name="all_po_no" id="all_po_no" class="text_boxes" value="">
            <input type="hidden" name="buyer_name" id="buyer_name" class="text_boxes" value="">
            
            <table style="margin-left:20px" cellpadding="0" cellspacing="0" width="580" class="rpt_table">
                <thead>
                    <th>Buyer</th>
                    <th>Search By</th>
                    <th>Search</th>
                    <th>
                        <input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="po_id" id="po_id" value="">
                    </th>
                </thead>
                <tr class="general">
                    <td align="center">
                        <?
                            echo create_drop_down( "cbo_buyer_name", 160, "select buy.id, buy.buyer_name from lib_buyer buy, lib_buyer_tag_company b where buy.status_active =1 and buy.is_deleted=0 and b.buyer_id=buy.id and b.tag_company='$cbo_company_id' $buyer_cond and buy.id in (select buyer_id from lib_buyer_party_type where party_type in (1,3,21,90)) order by buy.buyer_name","id,buyer_name", 1, "-- Select Buyer --", $cbo_buyer_name, "",'' );
                        ?>
                    </td>
                    <td align="center">
                        <?
                            $search_by_arr=array(1=>"PO No",2=>"Job No");
                            echo create_drop_down( "cbo_search_by", 160, $search_by_arr,"",0, "--Select--", "",$dd,0 );
                        ?>
                    </td>
                    <td align="center">
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />
                    </td>
                    <td align="center">
                        <input type="button" name="button2" class="formbutton" value="Show" onClick="fn_show_check()" style="width:100px;" />
                    </td>
                </tr>
            </table>
            <div id="search_div" style="margin-top:10px">
                <?
                if($save_data!="")
                {
                ?>
                   <div style="margin-left:30px; margin-top:10px">
                        <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="530">
                            <thead>
                                <th width="200">PO No</th>
                                <th width="170">PO Qnty</th>
                                <th>Issue Qnty</th>
                            </thead>
                        </table>
                        <div style="width:550px; max-height:280px; overflow-y:scroll" id="list_container" align="left">
                            <table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="530" id="tbl_list_search">  
                                <? 
                                $i=1; $tot_issue_qnty=0;
    
                                $explSaveData = explode(",",$save_data); 	
                                for($z=0;$z<count($explSaveData);$z++)
                                {
                                    if ($i%2==0)  
                                        $bgcolor="#E9F3FF";
                                    else
                                        $bgcolor="#FFFFFF";
                                        
                                    $po_wise_data = explode("_",$explSaveData[$z]);
                                    $order_id=$po_wise_data[0];
                                    $issue_qnty=$po_wise_data[1];
                                    
									$tot_issue_qnty+=$issue_qnty;
									
                                    $po_data=sql_select("select a.buyer_name, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id=$order_id");
                                    
                                    ?>
                                    <tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
                                        <td width="200">
                                            <p><? echo $po_data[0][csf('po_number')]; ?></p>
                                            <input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $order_id; ?>">
                                            <input type="hidden" name="txtPoName[]" id="txtPoName_<? echo $i; ?>" value="<? echo $po_data[0][csf('po_number')]; ?>">
                                            <input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$po_data[0][csf('buyer_name')]]; ?>">
                                        </td>
                                        <td width="170" align="right">
                                            <? echo $po_data[0][csf('po_qnty_in_pcs')]; ?>
                                            <input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $po_data[0][csf('po_qnty_in_pcs')]; ?>">
                                        </td>
                                        <td align="center">
                                        	<input type="text" name="txtIssueQnty[]" id="txtIssueQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:140px" onKeyUp="calculate_total();" value="<? echo $issue_qnty; ?>">
                                        </td>
                                    </tr>
                                <? 
                                $i++;
                                }
                                ?>
                                </tbody>
                                <tfoot class="tbl_bottom">
                                    <td colspan="2">Total</td>
                                    <td id="total_issue"><? echo $tot_issue_qnty; ?></td>
                                </tfoot>
                            </table>
                        </div>
                        <table width="580">
                             <tr>
                                <td align="center" >
                                    <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
                                </td>
                            </tr>
                        </table>
                    </div>
                <?
                }
                ?> 
            </div>
	<?
	}
	else
	{
	?>
		<div style="margin-left:30px; margin-top:10px">
			<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="530">
				<thead>
					<th width="200">PO No</th>
					<th width="170">PO Qnty</th>
					<th>Issue Qnty</th>
				</thead>
			</table>
			<div style="width:550px; max-height:280px; overflow-y:scroll" id="list_container" align="left">
				<table class="rpt_table" border="1" cellpadding="0" cellspacing="0" rules="all" width="530" id="tbl_list_search">
                	<tbody>
					<?
					$i=1; $tot_issue_qnty=''; $po_array=array();
					
					$explSaveData = explode(",",$save_data); 	
					for($z=0;$z<count($explSaveData);$z++)
					{

						$po_wise_data = explode("_",$explSaveData[$z]);
						$order_id=$po_wise_data[0];
						$issue_qnty=$po_wise_data[1];
						
						$po_array[$order_id]=$issue_qnty;
					}
					
					if($po_id!="")
					{
						$po_sql="select b.id, a.buyer_name, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and b.id in ($po_id)";
					}
					
					$nameArray=sql_select($po_sql);
					foreach($nameArray as $row)
					{
						if ($i%2==0)
							$bgcolor="#E9F3FF";
						else
							$bgcolor="#FFFFFF";
							
						$issue_qnty=$po_array[$row[csf('id')]];
						$tot_issue_qnty+=$issue_qnty;
					 ?>
						<tr bgcolor="<? echo $bgcolor; ?>" id="tr_<? echo $i; ?>">
							<td width="200">
								<p><? echo $row[csf('po_number')]; ?></p>
								<input type="hidden" name="txtPoId[]" id="txtPoId_<? echo $i; ?>" value="<? echo $row[csf('id')]; ?>">
                                <input type="hidden" name="txtPoName[]" id="txtPoName_<? echo $i; ?>" value="<? echo $row[csf('po_number')]; ?>">
								<input type="hidden" name="buyerName[]" id="buyerName_<? echo $i; ?>" class="text_boxes" value="<? echo $buyer_arr[$row[csf('buyer_name')]]; ?>">
							</td>
							<td width="170" align="right">
								<? echo $row[csf('po_qnty_in_pcs')]; ?>
								<input type="hidden" name="txtPoQnty[]" id="txtPoQnty_<? echo $i; ?>" value="<? echo $row[csf('po_qnty_in_pcs')]; ?>">
							</td>
							<td align="right">
								<input type="text" name="txtIssueQnty[]" id="txtIssueQnty_<? echo $i; ?>" class="text_boxes_numeric" style="width:140px" onKeyUp="calculate_total();" value="<? echo $issue_qnty; ?>">
							</td>
						</tr>
					<?
					$i++;
					}
					?>
                    </tbody>
                    <tfoot class="tbl_bottom">
                        <td colspan="2">Total</td>
                        <td id="total_issue"><? echo $tot_issue_qnty; ?></td>
                    </tfoot>
				</table>
			</div>
			<table width="580">
				 <tr>
					<td align="center" >
						<input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="fnc_close();" style="width:100px" />
					</td>
				</tr>
			</table>
		</div>
	<?
	}
	if($type!=1)
	{
	?>
		</fieldset>
	</form>
    <?
	}
	?>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
exit();
}

if($action=="create_po_search_list_view")
{
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	
	if($search_by==1)
		$search_field='b.po_number';
	else
		$search_field='a.job_no';
		
	$company_id =$data[2];
	$buyer_id =$data[3];
	
	$all_po_id=$data[4];
	
	if($all_po_id!="")
		$po_id_cond=" or b.id in($all_po_id)";
	else 
		$po_id_cond="";
	
	$hidden_po_id=explode(",",$all_po_id);

	if($buyer_id==0) { echo "Please Select Buyer First."; die; }
	
	$sql = "select a.job_no_prefix_num, a.job_no, a.style_ref_no, a.order_uom, year(a.insert_date) as year, b.id, b.po_number, (a.total_set_qnty*b.po_quantity) as po_qnty_in_pcs, b.pub_shipment_date from wo_po_details_master a, wo_po_break_down b where a.job_no=b.job_no_mst and a.company_name=$company_id and a.buyer_name=$buyer_id and $search_field like '$search_string' and a.status_active=1 and a.is_deleted=0 and b.status_active=1 and b.is_deleted=0 $po_id_cond group by b.id";   
	//echo $sql;die;
	?>
    <div>
        <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" >
            <thead>
                <th width="40">SL</th>
                <th width="50">Year</th>
                <th width="50">Job No</th>
                <th width="110">Style No</th>
                <th width="110">PO No</th>
                <th width="90">PO Quantity</th>
                <th width="50">UOM</th>
                <th>Shipment Date</th>
            </thead>
        </table>
        <div style="width:618px; overflow-y:scroll; max-height:240px;" id="buyer_list_view" align="center">
            <table cellspacing="0" cellpadding="0" border="1" rules="all" width="600" class="rpt_table" id="tbl_list_search" >
            <?
				$i=1; $po_row_id='';
				$nameArray=sql_select( $sql );
				foreach ($nameArray as $selectResult)
				{
					if ($i%2==0)  
						$bgcolor="#E9F3FF";
					else
						$bgcolor="#FFFFFF";
						
					$roll_used=0;
					
					if(in_array($selectResult[csf('id')],$hidden_po_id)) 
					{
						if($po_row_id=="") $po_row_id=$i; else $po_row_id.=",".$i;
					}
							
					?>
                    <tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" id="search<? echo $i;?>" onClick="js_set_value(<? echo $i; ?>)"> 
                        <td width="40" align="center">
                            <? echo $i; ?>
                            <input type="hidden" name="txt_individual_id" id="txt_individual_id<? echo $i ?>" value="<? echo $selectResult[csf('id')]; ?>"/>
                        </td>	
                        <td width="50"><p><? echo $selectResult[csf('year')]; ?></p></td>
                        <td width="50"><p><? echo $selectResult[csf('job_no_prefix_num')]; ?></p></td>
                        <td width="110"><p><? echo $selectResult[csf('style_ref_no')]; ?></p></td>
                        <td width="110"><p><? echo $selectResult[csf('po_number')]; ?></p></td>
                        <td width="90" align="right"><? echo $selectResult[csf('po_qnty_in_pcs')]; ?></td> 
                        <td width="50" align="center"><p><? echo $unit_of_measurement[$selectResult[csf('order_uom')]]; ?></p></td>
                        <td align="center"><? echo change_date_format($selectResult[csf('pub_shipment_date')]); ?></td>	
                    </tr>
                    <?
                    $i++;
				}
			?>
				<input type="hidden" name="txt_po_row_id" id="txt_po_row_id" value="<? echo $po_row_id; ?>"/>
            </table>
        </div>
         <table width="620" cellspacing="0" cellpadding="0" style="border:none" align="center">
            <tr>
                <td align="center" height="30" valign="bottom">
                    <div style="width:100%"> 
                        <div style="width:50%; float:left" align="left">
                            <input type="checkbox" name="check_all" id="check_all" onClick="check_all_data()" /> Check / Uncheck All
                        </div>
                        <div style="width:50%; float:left" align="left">
                            <input type="button" name="close" onClick="show_trims_issue();" class="formbutton" value="Close" style="width:100px" />
                        </div>
                    </div>
                </td>
            </tr>
        </table>
	</div>           
<?
	
exit();
}

if ($action=="get_trim_cum_info")
{
	$data=explode("**",$data);
	
	$po_id=$data[0];
	$prod_id=$data[1];
	
	$dataArray=sql_select("select sum(case when trans_type=1 and entry_form=24 then quantity end) as recv_qnty, sum(case when trans_type=2 and entry_form=25 then quantity end) as issue_qnty from order_wise_pro_details where po_breakdown_id in($po_id) and prod_id='$prod_id' and status_active=1 and is_deleted=0");
	
    $yet_to_issue = $dataArray[0][csf('recv_qnty')]-$dataArray[0][csf('issue_qnty')];
	
    echo "$('#txt_received_qnty').val(".$dataArray[0][csf('recv_qnty')].");\n";
    echo "$('#txt_cumulative_issued').val('".$dataArray[0][csf('issue_qnty')]."');\n";
    echo "$('#txt_yet_to_issue').val('".$yet_to_issue."');\n";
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
		
		if( check_table_status( $_SESSION['menu_id'], 1 )==0 ) { echo "15**0"; die;}
		
		$trims_issue_num=''; $trims_update_id='';
		
		if(str_replace("'","",$update_id)=="")
		{
			$new_system_id=explode("*",return_mrr_number( str_replace("'","",$cbo_company_id), '', 'TIE', date("Y",time()), 5, "select issue_number_prefix, issue_number_prefix_num from inv_issue_master where company_id=$cbo_company_id and entry_form=25 and YEAR(insert_date)=".date('Y',time())." order by issue_number_prefix_num desc ", "issue_number_prefix", "issue_number_prefix_num" ));
		 	
			$id=return_next_id( "id", "inv_issue_master", 1 ) ;
					 
			$field_array="id, issue_number_prefix, issue_number_prefix_num, issue_number, entry_form, item_category, company_id, issue_date, challan_no, store_id, inserted_by, insert_date";
			
			$data_array="(".$id.",'".$new_system_id[1]."',".$new_system_id[2].",'".$new_system_id[0]."',25,4,".$cbo_company_id.",".$txt_issue_date.",".$txt_issue_chal_no.",".$cbo_store_name.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
			
			//echo "insert into inv_issue_master (".$field_array.") values ".$data_array;die;
			$rID=sql_insert("inv_issue_master",$field_array,$data_array,0);
			
			if($rID) $flag=1; else $flag=0; 
			
			$trims_issue_num=$new_system_id[0];
			$trims_update_id=$id;
		}
		else
		{
			$field_array_update="issue_date*challan_no*store_id*updated_by*update_date";
			
			$data_array_update=$txt_issue_date."*".$txt_issue_chal_no."*".$cbo_store_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
			
			$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
			if($rID) $flag=1; else $flag=0; 
			
			$trims_issue_num=str_replace("'","",$txt_system_id);
			$trims_update_id=str_replace("'","",$update_id);
		}
		
		//product master table information
		$sql = sql_select("select avg_rate_per_unit,current_stock,stock_value from product_details_master where id=$hidden_prod_id");
		$avg_rate=$stock_qnty=$stock_value=0;
		foreach($sql as $result)
		{
			$avg_rate = $result[csf("avg_rate_per_unit")];
			$stock_qnty = $result[csf("current_stock")];
			$stock_value = $result[csf("stock_value")];
		}
		
		$id_trans=return_next_id( "id", "inv_transaction", 1 ) ;
		
		$txt_issue_qnty=str_replace("'","",$txt_issue_qnty);
		$issue_stock_value = $avg_rate*str_replace("'","",$txt_issue_qnty);
		
		$field_array_trans="id, mst_id, company_id, prod_id, item_category, transaction_type, transaction_date, cons_uom, cons_quantity, cons_rate, cons_amount, issue_challan_no, store_id, inserted_by, insert_date";
		
		$data_array_trans="(".$id_trans.",".$trims_update_id.",".$cbo_company_id.",".$hidden_prod_id.",4,2,".$txt_issue_date.",".$cbo_uom.",".$txt_issue_qnty.",".$avg_rate.",".$issue_stock_value.",".$txt_issue_chal_no.",".$cbo_store_name.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		//echo "insert into inv_transaction (".$field_array_trans.") values ".$data_array_trans;die;
		$rID2=sql_insert("inv_transaction",$field_array_trans,$data_array_trans,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} 
		
		$id_dtls=return_next_id( "id", "inv_trims_issue_dtls", 1 ) ;
		
		$field_array_dtls="id, mst_id, trans_id, prod_id, item_group_id, item_description, brand_supplier, uom, issue_qnty, rate, amount, order_id, gmts_color_id, gmts_size_id, save_string, inserted_by, insert_date";
		
		$data_array_dtls="(".$id_dtls.",".$trims_update_id.",".$id_trans.",".$hidden_prod_id.",".$cbo_item_group.",".$txt_item_description.",".$txt_brand_supref.",".$cbo_uom.",".$txt_issue_qnty.",".$avg_rate.",".$issue_stock_value.",".$all_po_id.",".$gmts_color_id.",".$gmts_size_id.",".$save_data.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		
		//echo "insert into inv_finish_fabric_issue_dtls (".$field_array_dtls.") values ".$data_array_dtls;die;
		$rID3=sql_insert("inv_trims_issue_dtls",$field_array_dtls,$data_array_dtls,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} 
		
		//product master table data UPDATE START----------------------//
		$currentStock   = $stock_qnty-$txt_issue_qnty;
		$StockValue	 	= $currentStock*$avg_rate;
		$avgRate	 	= number_format($avg_rate,$dec_place[3],'.',''); 

		$field_array_prod= "avg_rate_per_unit*last_issued_qnty*current_stock*stock_value*updated_by*update_date"; 
		$data_array_prod=$avgRate."*".$txt_issue_qnty."*".$currentStock."*".$StockValue."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
		$prodUpdate= sql_update("product_details_master",$field_array_prod,$data_array_prod,"id",$hidden_prod_id,1);
		
		if($flag==1) 
		{
			if($prodUpdate) $flag=1; else $flag=0; 
		} 
		//------------------ product_details_master END--------------//
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, quantity, inserted_by, insert_date";
		
		$save_data=explode(",",str_replace("'","",$save_data));
		for($i=0;$i<count($save_data);$i++)
		{
			$order_dtls=explode("_",$save_data[$i]);
			
			$order_id=$order_dtls[0];
			$issue_qnty=$order_dtls[1];
			
			if($i==0) $add_comma=""; else $add_comma=",";
			
			if( $id_prop=="" ) $id_prop = return_next_id( "id", "order_wise_pro_details", 1 ); else $id_prop = $id_prop+1;
			
			$data_array_prop.="$add_comma(".$id_prop.",".$id_trans.",2,25,".$id_dtls.",".$order_id.",".$hidden_prod_id.",".$issue_qnty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
		if($data_array_prop!="")
		{
			$rID6=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID6) $flag=1; else $flag=0; 
			} 
		}
		
		//LIFO/FIFO Start-----------------------------------------------//
		$isLIFOfifo=return_field_value("store_method","variable_settings_inventory","company_name=$cbo_company_id and variable_list=17 and item_category_id=4 and status_active=1 and is_deleted=0");
		if($isLIFOfifo==2) $cond_lifofifo=" DESC"; else $cond_lifofifo=" ASC";
		
		$field_array_mrr= "id,recv_trans_id,issue_trans_id,entry_form,prod_id,issue_qnty,rate,amount,inserted_by,insert_date";
		$update_array = "balance_qnty*balance_amount*updated_by*update_date";
		$updateID_array=array();
		$update_data=array();
		
		$mrrWiseIsID = return_next_id("id", "inv_mrr_wise_issue_details", 1);
		
		$sql = sql_select("select id, cons_rate, balance_qnty, balance_amount from inv_transaction where prod_id=$hidden_prod_id and balance_qnty>0 and transaction_type in (1,4,5) and item_category=4 order by transaction_date $cond_lifofifo");
		foreach($sql as $result)
		{				
			$recv_trans_id = $result[csf("id")]; // this row will be updated
			$balance_qnty = $result[csf("balance_qnty")];
			$balance_amount = $result[csf("balance_amount")];
			$cons_rate = $result[csf("cons_rate")];
			$issueQntyBalance = $balance_qnty-$txt_issue_qnty; // minus issue qnty
			$issueStockBalance = $balance_amount-($txt_issue_qnty*$cons_rate);
			if($issueQntyBalance>=0)
			{					
				$amount = $txt_issue_qnty*$cons_rate;
				//for insert
				if($data_array_mrr!="") $data_array_mrr .= ",";  
				$data_array_mrr .= "(".$mrrWiseIsID.",".$recv_trans_id.",".$id_trans.",25,".$hidden_prod_id.",".$txt_issue_qnty.",".$cons_rate.",".$amount.",'".$_SESSION['logic_erp']['user_id']."','".$pc_date_time."')";
				//for update
				$updateID_array[]=$recv_trans_id; 
				$update_data[$recv_trans_id]=explode("*",("".$issueQntyBalance."*".$issueStockBalance."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				break;
			}
			else if($issueQntyBalance<0)
			{
				$issueQntyBalance = $txt_issue_qnty-$balance_qnty;				
				$issue_qnty = $balance_qnty;				
				$amount = $issue_qnty*$cons_rate;
				
				//for insert
				if($data_array_mrr!="") $data_array_mrr .= ",";  
				$data_array_mrr .= "(".$mrrWiseIsID.",".$recv_trans_id.",".$id_trans.",25,".$hidden_prod_id.",".$balance_qnty.",".$cons_rate.",".$amount.",'".$_SESSION['logic_erp']['user_id']."','".$pc_date_time."')";
				//for update
				$updateID_array[]=$recv_trans_id; 
				$update_data[$recv_trans_id]=explode("*",("0*0*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				$issue_qnty = $issueQntyBalance;
			}
			$mrrWiseIsID++;
		}//end foreach
		
		if($data_array_mrr!="")
		{		
			$mrrWiseIssueID=sql_insert("inv_mrr_wise_issue_details",$field_array_mrr,$data_array_mrr,1);
			if($flag==1) 
			{
				if($mrrWiseIssueID) $flag=1; else $flag=0; 
			} 
		}
		
		//transaction table stock update here------------------------//
		if(count($updateID_array)>0)
		{
			$upTrID=execute_query(bulk_update_sql_statement("inv_transaction","id",$update_array,$update_data,$updateID_array));
			if($flag==1) 
			{
				if($upTrID) $flag=1; else $flag=0; 
			} 
		}	
 		// LIFO/FIFO END-----------------------------------------------//
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**".$trims_update_id."**".$trims_issue_num."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**"."&nbsp;"."**0";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				echo "0**".$trims_update_id."**".$trims_issue_num."**0";
			}
			else
			{
				echo "5**0**"."&nbsp;"."**0";
			}
		}
		
		check_table_status( $_SESSION['menu_id'],0);
				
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
		
		$field_array_update="issue_date*challan_no*store_id*updated_by*update_date";
			
		$data_array_update=$txt_issue_date."*".$txt_issue_chal_no."*".$cbo_store_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$rID=sql_update("inv_issue_master",$field_array_update,$data_array_update,"id",$update_id,1);
		if($rID) $flag=1; else $flag=0; 
		
		$stock=sql_select("select current_stock, avg_rate_per_unit from product_details_master where id=$previous_prod_id");
		$adjust_curr_stock=$stock[0][csf('current_stock')]+str_replace("'", '',$hidden_issue_qnty);
		$adjust_rate=$stock[0][csf('avg_rate_per_unit')];
		$adjust_value=$adjust_curr_stock*$adjust_rate;
		
		$adjust_prod=sql_update("product_details_master","current_stock*stock_value",$adjust_curr_stock."*".$adjust_value,"id",$previous_prod_id,0);
		
		if($flag==1) 
		{
			if($adjust_prod) $flag=1; else $flag=0;  
		} 
		
		//product master table information
		$sql = sql_select("select avg_rate_per_unit,current_stock,stock_value from product_details_master where id=$hidden_prod_id");
		$avg_rate=$stock_qnty=$stock_value=0;
		foreach($sql as $result)
		{
			$avg_rate = $result[csf("avg_rate_per_unit")];
			$stock_qnty = $result[csf("current_stock")];
			$stock_value = $result[csf("stock_value")];
		}
		
		$txt_issue_qnty=str_replace("'","",$txt_issue_qnty);
		$issue_stock_value = $avg_rate*str_replace("'","",$txt_issue_qnty);
		
		$field_array_trans_update="prod_id*transaction_date*cons_uom*cons_quantity*cons_rate*cons_amount*issue_challan_no*store_id*updated_by*update_date";
		
		$data_array_trans_update=$hidden_prod_id."*".$txt_issue_date."*".$cbo_uom."*".$txt_issue_qnty."*".$avg_rate."*".$issue_stock_value."*".$txt_issue_chal_no."*".$cbo_store_name."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";
		
		$rID2=sql_update("inv_transaction",$field_array_trans_update,$data_array_trans_update,"id",$update_trans_id,0);
		if($flag==1) 
		{
			if($rID2) $flag=1; else $flag=0; 
		} 

		$field_array_dtls_update="trans_id*prod_id*item_group_id*item_description*brand_supplier*uom*issue_qnty*rate*amount*order_id*gmts_color_id*gmts_size_id*save_string*updated_by*update_date";
		
		$data_array_dtls_update=$update_trans_id."*".$hidden_prod_id."*".$cbo_item_group."*".$txt_item_description."*".$txt_brand_supref."*".$cbo_uom."*".$txt_issue_qnty."*".$avg_rate."*".$issue_stock_value."*".$all_po_id."*".$gmts_color_id."*".$gmts_size_id."*".$save_data."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'";

		$rID3=sql_update("inv_trims_issue_dtls",$field_array_dtls_update,$data_array_dtls_update,"id",$update_dtls_id,0);
		if($flag==1) 
		{
			if($rID3) $flag=1; else $flag=0; 
		} 
		
		//product master table data UPDATE START----------------------//
  		$currentStock   = $stock_qnty-$txt_issue_qnty;
		$StockValue	 	= $currentStock*$avg_rate;
		$avgRate	 	= number_format($avg_rate,$dec_place[3],'.',''); 
		
		$field_array_prod= "avg_rate_per_unit*last_issued_qnty*current_stock*stock_value*updated_by*update_date"; 
		$data_array_prod=$avgRate."*".$txt_issue_qnty."*".$currentStock."*".$StockValue."*".$_SESSION['logic_erp']['user_id']."*'".$pc_date_time."'"; 
		$prodUpdate= sql_update("product_details_master",$field_array_prod,$data_array_prod,"id",$hidden_prod_id,1);
		
		if($flag==1) 
		{
			if($prodUpdate) $flag=1; else $flag=0; 
		} 
		//------------------ product_details_master END--------------//

		$delete_prop=execute_query( "delete from order_wise_pro_details where dtls_id=$update_dtls_id and trans_id=$update_trans_id and entry_form=25",0);
		if($flag==1) 
		{
			if($delete_prop) $flag=1; else $flag=0; 
		}
		
		$field_array_proportionate="id, trans_id, trans_type, entry_form, dtls_id, po_breakdown_id, prod_id, quantity, inserted_by, insert_date";
		
		$save_data=explode(",",str_replace("'","",$save_data));
		for($i=0;$i<count($save_data);$i++)
		{
			$order_dtls=explode("_",$save_data[$i]);
			
			$order_id=$order_dtls[0];
			$issue_qnty=$order_dtls[1];
			
			if($i==0) $add_comma=""; else $add_comma=",";
			
			if( $id_prop=="" ) $id_prop = return_next_id( "id", "order_wise_pro_details", 1 ); else $id_prop = $id_prop+1;
			
			$data_array_prop.="$add_comma(".$id_prop.",".$update_trans_id.",2,25,".$update_dtls_id.",".$order_id.",".$hidden_prod_id.",".$issue_qnty.",".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";
		}
		
		//echo "insert into order_wise_pro_details (".$field_array_proportionate.") values ".$data_array_prop;die;	
		if($data_array_prop!="")
		{
			$rID4=sql_insert("order_wise_pro_details",$field_array_proportionate,$data_array_prop,0);
			if($flag==1) 
			{
				if($rID4) $flag=1; else $flag=0; 
			} 
		}
		
		//transaction table Update START--------------------------//
		$update_array = "balance_qnty*balance_amount*updated_by*update_date";
		$sql = sql_select("select a.id,a.balance_qnty,a.balance_amount,b.issue_qnty,b.rate,b.amount from inv_transaction a, inv_mrr_wise_issue_details b where a.id=b.recv_trans_id and b.issue_trans_id=$update_trans_id and b.entry_form=25 and a.item_category=4"); 
		$updateID_array = array();
		$update_data = array();
		foreach($sql as $result)
		{
			$adjBalance = $result[csf("balance_qnty")]+$result[csf("issue_qnty")];
			$adjAmount = $result[csf("balance_amount")]+$result[csf("amount")];
			$updateID_array[]=$result[csf("id")]; 
			$update_data[$result[csf("id")]]=explode("*",("".$adjBalance."*".$adjAmount."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
		}

		if(count($updateID_array)>0)
		{
			$query=execute_query(bulk_update_sql_statement("inv_transaction","id",$update_array,$update_data,$updateID_array));
			if($flag==1) 
			{
				if($query) $flag=1; else $flag=0; 
			} 
			
			$query2 = execute_query("DELETE FROM inv_mrr_wise_issue_details WHERE issue_trans_id=$update_trans_id and entry_form=25");
			{
				if($query2) $flag=1; else $flag=0; 
			} 
		}
		//transaction table Update END----------------------------//
		
		//LIFO/FIFO Start-----------------------------------------------//
		$isLIFOfifo=return_field_value("store_method","variable_settings_inventory","company_name=$cbo_company_id and variable_list=17 and item_category_id=4 and status_active=1 and is_deleted=0");
		if($isLIFOfifo==2) $cond_lifofifo=" DESC"; else $cond_lifofifo=" ASC";
		
		$field_array_mrr= "id,recv_trans_id,issue_trans_id,entry_form,prod_id,issue_qnty,rate,amount,inserted_by,insert_date";
		$update_array = "balance_qnty*balance_amount*updated_by*update_date";
		$updateID_array=array();
		$update_data=array();
		
		$mrrWiseIsID = return_next_id("id", "inv_mrr_wise_issue_details", 1);
		
		$sql = sql_select("select id, cons_rate, balance_qnty, balance_amount from inv_transaction where prod_id=$hidden_prod_id and balance_qnty>0 and transaction_type in (1,4,5) and item_category=4 order by transaction_date $cond_lifofifo");
		foreach($sql as $result)
		{				
			$recv_trans_id = $result[csf("id")]; // this row will be updated
			$balance_qnty = $result[csf("balance_qnty")];
			$balance_amount = $result[csf("balance_amount")];
			$cons_rate = $result[csf("cons_rate")];
			$issueQntyBalance = $balance_qnty-$txt_issue_qnty; // minus issue qnty
			$issueStockBalance = $balance_amount-($txt_issue_qnty*$cons_rate);
			if($issueQntyBalance>=0)
			{					
				$amount = $txt_issue_qnty*$cons_rate;
				//for insert
				if($data_array_mrr!="") $data_array_mrr .= ",";  
				$data_array_mrr .= "(".$mrrWiseIsID.",".$recv_trans_id.",".$update_trans_id.",25,".$hidden_prod_id.",".$txt_issue_qnty.",".$cons_rate.",".$amount.",'".$_SESSION['logic_erp']['user_id']."','".$pc_date_time."')";
				//for update
				$updateID_array[]=$recv_trans_id; 
				$update_data[$recv_trans_id]=explode("*",("".$issueQntyBalance."*".$issueStockBalance."*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				break;
			}
			else if($issueQntyBalance<0)
			{
				$issueQntyBalance = $txt_issue_qnty-$balance_qnty;				
				$issue_qnty = $balance_qnty;				
				$amount = $issue_qnty*$cons_rate;
				
				//for insert
				if($data_array_mrr!="") $data_array_mrr .= ",";  
				$data_array_mrr .= "(".$mrrWiseIsID.",".$recv_trans_id.",".$update_trans_id.",25,".$hidden_prod_id.",".$balance_qnty.",".$cons_rate.",".$amount.",'".$_SESSION['logic_erp']['user_id']."','".$pc_date_time."')";
				//for update
				$updateID_array[]=$recv_trans_id; 
				$update_data[$recv_trans_id]=explode("*",("0*0*'".$_SESSION['logic_erp']['user_id']."'*'".$pc_date_time."'"));
				$issue_qnty = $issueQntyBalance;
			}
			$mrrWiseIsID++;
		}//end foreach
		
		if($data_array_mrr!="")
		{		
			$mrrWiseIssueID=sql_insert("inv_mrr_wise_issue_details",$field_array_mrr,$data_array_mrr,1);
			if($flag==1) 
			{
				if($mrrWiseIssueID) $flag=1; else $flag=0; 
			} 
		}
		
		//transaction table stock update here------------------------//
		if(count($updateID_array)>0)
		{
			$upTrID=execute_query(bulk_update_sql_statement("inv_transaction","id",$update_array,$update_data,$updateID_array));
			if($flag==1) 
			{
				if($upTrID) $flag=1; else $flag=0; 
			} 
		}
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_id)."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**0**0**1";
			}
		}

		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				echo "1**".str_replace("'", '', $update_id)."**".str_replace("'", '', $txt_system_id)."**0";
			}
			else
			{
				echo "6**0**0**1";
			}
		}
		disconnect($con);
		die;
	}
}

if ($action=="trims_issue_popup_search")
{
	echo load_html_head_contents("Trims Issue Info", "../../../", 1, 1,'','','');
	extract($_REQUEST);
?> 

	<script>
	
		function js_set_value(id)
		{
			$('#hidden_issue_id').val(id);
			parent.emailwindow.hide();
		}
	
    </script>

</head>

<body>
<div align="center" style="width:780px;">
	<form name="searchwofrm"  id="searchwofrm">
		<fieldset style="width:775px; margin-left:5px">
		<legend>Enter search words</legend>           
            <table cellpadding="2" cellspacing="0" width="770" class="rpt_table" rules="all" border="1">
                <thead>
                    <th>Store</th>
                    <th>Issue Date Range</th>
                    <th>Search By</th>
                    <th id="search_by_td_up" width="180">Enter Issue ID No</th>
                    <th>
                    	<input type="reset" name="reset" id="reset" value="Reset" style="width:100px" class="formbutton" />
                        <input type="hidden" name="txt_company_id" id="txt_company_id" class="text_boxes" value="<? echo $cbo_company_id; ?>">
                    	<input type="hidden" name="hidden_issue_id" id="hidden_issue_id" class="text_boxes" value="">  
                    </th> 
                </thead>
                <tr>
                    <td align="center">
                    	<?
							echo create_drop_down( "cbo_store_name", 130, "select id, store_name from lib_store_location where company_id='$cbo_company_id' and find_in_set(4,item_category_id) and status_active=1 and is_deleted=0 order by store_name","id,store_name", 1, "-- All store --", 0, "" );

						?>       
                    </td>
                    <td align="center">
                    	<input type="text" name="txt_date_from" id="txt_date_from" class="datepicker" style="width:70px">To
					  	<input type="text" name="txt_date_to" id="txt_date_to" class="datepicker" style="width:70px">
					</td>
                    <td align="center">	
                    	<?
                       		$search_by_arr=array(1=>"Issue ID",2=>"Challan No");
							$dd="change_search_event(this.value, '0*0', '0*0', '../../../') ";							
							echo create_drop_down( "cbo_search_by", 120, $search_by_arr,"",0, "--Select--", "",$dd,0 );
						?>
                    </td>     
                    <td align="center" id="search_by_td">				
                        <input type="text" style="width:130px" class="text_boxes"  name="txt_search_common" id="txt_search_common" />	
                    </td> 						
            		<td align="center">
                     	<input type="button" name="button2" class="formbutton" value="Show" onClick="show_list_view ( document.getElementById('txt_search_common').value+'_'+document.getElementById('cbo_search_by').value+'_'+document.getElementById('txt_date_from').value+'_'+document.getElementById('txt_date_to').value+'_'+document.getElementById('txt_company_id').value+'_'+document.getElementById('cbo_store_name').value, 'create_trims_issue_search_list_view', 'search_div', 'trims_issue_entry_controller', 'setFilterGrid(\'tbl_list_search\',-1);')" style="width:100px;" />
                     </td>
                </tr>
                <tr>
                	<td colspan="5" align="center" height="40" valign="middle"><? echo load_month_buttons(1); ?></td>
                </tr>
           </table>
           <div style="margin-top:15px; margin-left:100px" id="search_div" align="left"></div>
		</fieldset>
	</form>
</div>
</body>           
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
</html>
<?
}

if($action=="create_trims_issue_search_list_view")
{
	
	$data = explode("_",$data);
	
	$search_string="%".trim($data[0])."%";
	$search_by=$data[1];
	$start_date =$data[2];
	$end_date =$data[3];
	$company_id =$data[4];
	$store_id =$data[5];
	
	if($store_id==0) $store_name="%%"; else $store_name=$store_id;
	
	if($start_date!="" && $end_date!="")
	{
		$date_cond="and issue_date between '".change_date_format(trim($start_date), "yyyy-mm-dd", "-")."' and '".change_date_format(trim($end_date), "yyyy-mm-dd", "-")."'";
	}
	else
	{
		$date_cond="";
	}
	
	if(trim($data[0])!="")
	{
		if($search_by==1)	
			$search_field_cond="and issue_number like '$search_string'";
		else	
			$search_field_cond="and challan_no like '$search_string'";
	}
	else
	{
		$search_field_cond="";
	}
	
	$sql = "select id, issue_number, challan_no, store_id, issue_date from inv_issue_master where entry_form=25 and status_active=1 and is_deleted=0 and company_id=$company_id and store_id like '$store_name' $search_field_cond $date_cond"; 

	$store_arr = return_library_array("select id, store_name from lib_store_location","id","store_name");
	$arr=array(2=>$store_arr);
	 
	echo create_list_view("list_view", "Issue ID,Challan No,Store,Issue date", "160,150,130","600","210",0, $sql, "js_set_value", "id", "", 0, "0,0,store_id,0", $arr, "issue_number,challan_no,store_id,issue_date", "",'','0,0,0,3');
	
	exit();
}

if($action=='populate_data_from_trims_issue')
{
	$data_array=sql_select("select id, company_id, issue_number, challan_no, store_id, issue_date from inv_issue_master where id=$data");
	foreach ($data_array as $row)
	{ 
		echo "document.getElementById('txt_system_id').value 				= '".$row[csf("issue_number")]."';\n";
		echo "document.getElementById('cbo_company_id').value 				= '".$row[csf("company_id")]."';\n";

		echo "$('#cbo_company_id').attr('disabled','true')".";\n";
		
		echo "document.getElementById('txt_issue_date').value 				= '".change_date_format($row[csf("issue_date")])."';\n";
		echo "document.getElementById('txt_issue_chal_no').value 			= '".$row[csf("challan_no")]."';\n";
		echo "document.getElementById('cbo_store_name').value 				= '".$row[csf("store_id")]."';\n";
		echo "document.getElementById('update_id').value 					= '".$row[csf("id")]."';\n";
		
		echo "set_button_status(0, '".$_SESSION['page_permission']."', 'fnc_trims_issue',1,1);\n";  
		exit();
	}
}

if($action=="show_trims_listview")
{
	$sql="select id, item_group_id, item_description, brand_supplier, issue_qnty, gmts_color_id, gmts_size_id, uom, order_id from inv_trims_issue_dtls where mst_id='$data' and status_active = '1' and is_deleted = '0'";
	$result = sql_select($sql);
	?>
	<table cellspacing="0" cellpadding="0" border="1" rules="all" width="880" class="rpt_table">
		<thead>
			<th width="100">Item Group</th>
			<th width="160">Item Description</th>               
			<th width="90">Gmts. Color</th>
			<th width="80">Gmts. Size</th>
			<th width="100">Brand/ Supp Ref</th>
			<th width="60">UOM</th>
            <th width="100">Issue Qnty</th>
            <th>Buyer Order</th>
		</thead>
	</table>
	<div style="width:880px; max-height:280px; overflow-y:scroll" id="list_container_batch" align="left">	 
		<table cellspacing="0" cellpadding="0" border="1" rules="all" width="862" class="rpt_table" id="tbl_list_search">  
		<?
			$i=1;
			foreach ($result as $row)
			{  
				if ($i%2==0)  
					$bgcolor="#E9F3FF";
				else
					$bgcolor="#FFFFFF";
					
				$order_no=return_field_value("group_concat(po_number)","wo_po_break_down","id in ($row[order_id])");	
			?>
				<tr bgcolor="<? echo $bgcolor; ?>" style="text-decoration:none; cursor:pointer" onClick="get_php_form_data(<? echo $row[csf('id')]; ?>,'populate_trims_details_form_data', 'requires/trims_issue_entry_controller');"> 
					<td width="100"><p><? echo $trim_group_arr[$row[csf('item_group_id')]]['name']; ?></p></td>  
					<td width="160"><p><? echo $row[csf('item_description')]; ?></p></td>             
					<td width="90"><p><? echo $color_arr[$row[csf('gmts_color_id')]]; ?></p></td>
					<td width="80"><p><? echo $size_arr[$row[csf('gmts_size_id')]]; ?></p></td>
					<td width="100"><p><? echo $row[csf('brand_supplier')]; ?></p></td>
                    <td width="60"><p><? echo $unit_of_measurement[$row[csf('uom')]]; ?></p></td>
					<td align="right" width="100"><? echo number_format($row[csf('issue_qnty')],2); ?></td>
                    <td><? echo $order_no; ?></td>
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


if($action=='populate_trims_details_form_data')
{
	$data_array=sql_select("select id, trans_id, prod_id, item_group_id, item_description, brand_supplier, issue_qnty, gmts_color_id, gmts_size_id, uom, order_id, save_string from inv_trims_issue_dtls where id='$data'");
	foreach ($data_array as $row)
	{ 
		$order_data=sql_select("select group_concat(a.po_number) as po_no, group_concat(distinct(b.buyer_name)) as buyer_name from wo_po_break_down a, wo_po_details_master b where a.job_no_mst=b.job_no and a.id in($row[order_id])");
		$order_no=$order_data[0][csf('po_no')];
		
		$buyer_name='';
		
		$buyer_id=explode(",",$order_data[0][csf('buyer_name')]);
		foreach($buyer_id as $val)
		{
			if($buyer_name=='') $buyer_name=$buyer_arr[$val]; else $buyer_name.=",".$buyer_arr[$val]; 
		}
			
		echo "document.getElementById('cbo_item_group').value 				= '".$row[csf("item_group_id")]."';\n";
		echo "document.getElementById('cbo_uom').value 						= '".$row[csf("uom")]."';\n";
		echo "document.getElementById('txt_item_description').value 		= '".$row[csf("item_description")]."';\n";
		echo "document.getElementById('txt_issue_qnty').value 				= '".$row[csf("issue_qnty")]."';\n";
		echo "document.getElementById('hidden_issue_qnty').value 			= '".$row[csf("issue_qnty")]."';\n";
		echo "document.getElementById('txt_brand_supref').value 			= '".$row[csf("brand_supplier")]."';\n";
		echo "document.getElementById('txt_buyer_order').value 				= '".$order_no."';\n";
		echo "document.getElementById('txt_gmts_color').value 				= '".$color_arr[$row[csf("gmts_color_id")]]."';\n";
		echo "document.getElementById('gmts_color_id').value 				= '".$row[csf("gmts_color_id")]."';\n";
		echo "document.getElementById('txt_gmts_size').value 				= '".$size_arr[$row[csf("gmts_size_id")]]."';\n";
		echo "document.getElementById('gmts_size_id').value 				= '".$row[csf("gmts_size_id")]."';\n";
		echo "document.getElementById('all_po_id').value 					= '".$row[csf("order_id")]."';\n";
		echo "document.getElementById('hidden_prod_id').value 				= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('previous_prod_id').value 			= '".$row[csf("prod_id")]."';\n";
		echo "document.getElementById('update_dtls_id').value 				= '".$row[csf("id")]."';\n";
		echo "document.getElementById('update_trans_id').value 				= '".$row[csf("trans_id")]."';\n";
		echo "document.getElementById('txt_buyer_name').value 				= '".$buyer_name."';\n";
		echo "document.getElementById('save_data').value 					= '".$row[csf("save_string")]."';\n";
		
		echo "get_php_form_data('".$row[order_id]."'+'**'+$row[prod_id], 'get_trim_cum_info', 'requires/trims_issue_entry_controller')".";\n";
		
		echo "set_button_status(1, '".$_SESSION['page_permission']."', 'fnc_trims_issue',1,1);\n";  
		exit();
	}
}

if ($action=="goods_placement_popup")
{
	echo load_html_head_contents("Goods Placement Entry Form", "../../../", 1, 1,'','','');
	extract($_REQUEST);
	
	$dtls_data=sql_select("select item_group_id, item_description, issue_qnty, prod_id from inv_trims_issue_dtls where id=$update_dtls_id");
?> 

	<script>
		
		var permission='<? echo $permission; ?>';
		
		function fn_addRow( i )
		{ 
			var row_num=$('#txt_tot_row').val();
			row_num++;
			
			var clone= $("#tr_"+i).clone();
			clone.attr({
				id: "tr_" + row_num,
			});
			
			clone.find("input,select").each(function(){
				  
			$(this).attr({ 
			  'id': function(_, id) { var id=id.split("_"); return id[0] +"_"+ row_num },
			  'name': function(_, name) { return name },
			  'value': function(_, value) { return value }              
			});
			 
			}).end();
			
			$("#tr_"+i).after(clone);
			
			$('#txtSelfNo_'+row_num).val('');
			$('#txtBoxBinNo_'+row_num).val('');
			$('#txtCtnNo_'+row_num).val('');
			$('#txtCtnQnty_'+row_num).val('');
			
			$('#increase_'+row_num).removeAttr("value").attr("value","+");
			$('#decrease_'+row_num).removeAttr("value").attr("value","-");
			$('#increase_'+row_num).removeAttr("onclick").attr("onclick","fn_addRow("+row_num+");");
			$('#decrease_'+row_num).removeAttr("onclick").attr("onclick","fn_deleteRow("+row_num+");");
			
			$('#txt_tot_row').val(row_num);
		}
		
		function fn_deleteRow(rowNo) 
		{ 		
			var row_num=$('#tbl_list tbody tr').length;
			if(row_num!=1)
			{
				$("#tr_"+rowNo).remove();
			}
		}
		
		
		function fnc_goods_placement_entry(operation)
		{
			
			var dataString=""; var j=0;
			$("#tbl_list").find('tbody tr').each(function()
			{
				var txtRoomNo=$(this).find('select[name="txtRoomNo[]"]').val();
				var txtRackNo=$(this).find('select[name="txtRackNo[]"]').val();
				var txtSelfNo=$(this).find('select[name="txtSelfNo[]"]').val();
				var txtBoxBinNo=$(this).find('select[name="txtBoxBinNo[]"]').val();
				var txtCtnNo=$(this).find('select[name="txtCtnNo[]"]').val();
				var txtCtnQnty=$(this).find('input[name="txtCtnQnty[]"]').val();
				//alert(txtRackNo);
				if(!(txtRackNo==""))
				{
					j++;
					
					dataString+='&txtRoomNo_' + j + '=' + txtRoomNo + '&txtRackNo_' + j + '=' + txtRackNo + '&txtSelfNo_' + j + '=' + txtSelfNo + '&txtBoxBinNo_' + j + '=' + txtBoxBinNo + '&txtCtnNo_' + j + '=' + txtCtnNo + '&txtCtnQnty_' + j + '=' + txtCtnQnty;
				}
			});
			
			if(j==0)
			{
				alert("Please Insert At Least One Rack No.");
				return;	
			}
			
			var data="action=save_update_delete_goods_placement&operation="+operation+'&tot_row='+j+get_submitted_data_string('dtls_id',"../../../")+dataString;
			//alert(data);return;
			freeze_window(operation);
			
			http.open("POST","trims_issue_entry_controller.php",true);
			http.setRequestHeader("Content-type","application/x-www-form-urlencoded");
			http.send(data);
			http.onreadystatechange=fnc_goods_placement_entry_Reply_info;
		}
		
		function fnc_goods_placement_entry_Reply_info()
		{
			if(http.readyState == 4) 
			{
				//alert(http.responseText);release_freezing();return;
				var reponse=trim(http.responseText).split('**');	
					
				show_msg(reponse[0]);
				
				if((reponse[0]==0 || reponse[0]==1 || reponse[0]==2))
				{
					reset_form('goodsPlacement_1','','','','','dtls_id');
					load_dtls_part();
				}
				
				set_button_status(reponse[2], permission, 'fnc_goods_placement_entry',1);	
				release_freezing();	
			}
		}
		
		function load_dtls_part()
		{
			var list_view_goods_placement = return_global_ajax_value( <? echo $update_dtls_id; ?>+"**"+<? echo $dtls_data[0][csf('prod_id')]; ?>, 'load_php_dtls_form', '', 'trims_issue_entry_controller');

			if(list_view_goods_placement!='')
			{
				$("#tbl_list tbody tr").remove();
				$("#tbl_list tbody").append(list_view_goods_placement);
				
				var row_num=$("#tbl_list tbody tr").length;
				$('#txt_tot_row').val(row_num);
			}
		}
    </script>

</head>

<body>
<div align="center">
	<? echo load_freeze_divs ("../../../",$permission,1); ?>
	<form name="goodsPlacement_1" id="goodsPlacement_1">
		<fieldset style="width:580px;">
        	<table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="500" align="center">
                <thead>
                    <th width="160">Item Group</th>
                    <th width="200">Item Description</th>
                    <th>Issue Qnty</th>
                </thead>
                <tr bgcolor="#FFFFFF">
                    <td><p>&nbsp;<? echo $trim_group_arr[$dtls_data[0][csf('item_group_id')]]['name']; ?></p></td>
                    <td><p>&nbsp;<? echo $dtls_data[0][csf('item_description')]; ?></p></td>
                    <td align="right"><? echo number_format($dtls_data[0][csf('issue_qnty')],2); ?>&nbsp;</td>
                    <input type="hidden" name="dtls_id" id="dtls_id" class="text_boxes" value="<? echo $update_dtls_id; ?>">
                    <input type="hidden" name="txt_tot_row" id="txt_tot_row" class="text_boxes" value="">
                </tr>
            </table>
        </fieldset> 
        <fieldset style="width:770px; margin-top:10px">
            <legend>New Entry</legend>
            <table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="760" id="tbl_list">
            	<thead>
                    <th width="110">Room No</th>
                    <th width="110">Rack No</th>
                    <th width="110">Self No</th>
                    <th width="110">Box/Bin</th>
                    <th width="110">Ctn. No</th>
                    <th width="110">Ctn. Qnty</th>
                    <th></th>
                </thead>
                <tbody>
                </tbody>    
            </table>
			<table border="1" cellpadding="0" cellspacing="0" class="rpt_table" rules="all" width="760">
             	<tr>
                    <td colspan="7">&nbsp;</td>
                </tr>
                <tr>
                    <td colspan="7" align="center" class="button_container">
						<? 
							echo load_submit_buttons($permission, "fnc_goods_placement_entry", 0,0,"reset_form('goodsPlacement_1','','','','','txt_tot_row*dtls_id');$('#tbl_list tbody tr:not(:first)').remove();",1);
                        ?>
                        <input type="button" name="close" class="formbutton" value="Close" id="main_close" onClick="parent.emailwindow.hide();" style="width:100px" />
                    </td>	  
                </tr>
			</table>
		</fieldset>
	</form>
</div>
</body>  
<script>

 	get_php_form_data(<? echo $update_dtls_id; ?>, "populate_data_goods_placement", "trims_issue_entry_controller" );
	load_dtls_part();
	
</script>	
<script src="../../../includes/functions_bottom.js" type="text/javascript"></script>
	
</html>
<?
}

if ($action=="save_update_delete_goods_placement")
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
		
		$field_array="id, entry_form, mst_id, trans_id, dtls_id, prod_id, room_no, rack_no, self_no, box_bin_no, ctn_no, ctn_qnty, inserted_by, insert_date";
		
		$dtls_data=sql_select("select mst_id, trans_id, prod_id from inv_trims_issue_dtls where id=$dtls_id");
		
		$data_array='';
		
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$txtRoomNo="txtRoomNo_".$j;
			$txtRackNo="txtRackNo_".$j;
			$txtSelfNo="txtSelfNo_".$j;
			$txtBoxBinNo="txtBoxBinNo_".$j;
			$txtCtnNo="txtCtnNo_".$j;
			$txtCtnQnty="txtCtnQnty_".$j;
			
			if($id=="") $id=return_next_id( "id", "inv_goods_placement", 1 ) ; else $id = $id+1;
			
			if($data_array!="") $data_array.=",";
			
			$data_array.="(".$id.",25,".$dtls_data[0][csf('mst_id')].",".$dtls_data[0][csf('trans_id')].",".$dtls_id.",".$dtls_data[0][csf('prod_id')].",'".$$txtRoomNo."','".$$txtRackNo."','".$$txtSelfNo."','".$$txtBoxBinNo."','".$$txtCtnNo."','".$$txtCtnQnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

		}
		
		if($data_array!="")
		{
			//echo $data_array;die;
			$rID=sql_insert("inv_goods_placement",$field_array,$data_array,1);
			if($rID) $flag=1; else $flag=0; 
		}
			
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "0**".str_replace("'", '', $dtls_id)."**1";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "5**0**0";
			}
		}
		
		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				echo "0**".str_replace("'", '', $dtls_id)."**1";
			}
			else
			{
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
		
		$delete=execute_query("delete from inv_goods_placement where dtls_id=$dtls_id and entry_form=25",0);

		if($delete) $flag=1; else $flag=0;
		
		$field_array="id, entry_form, mst_id, trans_id, dtls_id, prod_id, room_no, rack_no, self_no, box_bin_no, ctn_no, ctn_qnty, inserted_by, insert_date";
		
		$dtls_data=sql_select("select mst_id, trans_id, prod_id from inv_trims_issue_dtls where id=$dtls_id");
		
		$data_array='';
		
		for($j=1;$j<=$tot_row;$j++)
		{ 	
			$txtRoomNo="txtRoomNo_".$j;
			$txtRackNo="txtRackNo_".$j;
			$txtSelfNo="txtSelfNo_".$j;
			$txtBoxBinNo="txtBoxBinNo_".$j;
			$txtCtnNo="txtCtnNo_".$j;
			$txtCtnQnty="txtCtnQnty_".$j;
			
			if($id=="") $id=return_next_id( "id", "inv_goods_placement", 1 ) ; else $id = $id+1;
			
			if($data_array!="") $data_array.=",";
			
			$data_array.="(".$id.",25,".$dtls_data[0][csf('mst_id')].",".$dtls_data[0][csf('trans_id')].",".$dtls_id.",".$dtls_data[0][csf('prod_id')].",'".$$txtRoomNo."','".$$txtRackNo."','".$$txtSelfNo."','".$$txtBoxBinNo."','".$$txtCtnNo."','".$$txtCtnQnty."',".$_SESSION['logic_erp']['user_id'].",'".$pc_date_time."')";

		}
		
		if($data_array!="")
		{
			//echo $data_array;die;
			$rID=sql_insert("inv_goods_placement",$field_array,$data_array,1);
			if($flag==1)
			{
				if($rID) $flag=1; else $flag=0;
			} 
		}
		
		if($db_type==0)
		{
			if($flag==1)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**1";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		
		
		if($db_type==2 || $db_type==1 )
		{
			if($flag==1)
			{
				echo "1**".str_replace("'", '', $update_id)."**1";
			}
			else
			{
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		disconnect($con);
		die;
	}
	
	else if ($operation==2)   // Update Here
	{ 
		$con = connect();
		if($db_type==0)
		{
			mysql_query("BEGIN");
		}
		
		$delete=execute_query("delete from inv_goods_placement where dtls_id=$dtls_id and entry_form=25",0);
		if($db_type==0)
		{
			if($delete)
			{
				mysql_query("COMMIT");  
				echo "1**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				mysql_query("ROLLBACK"); 
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		
		
		if($db_type==2 || $db_type==1 )
		{
			if($delete)
			{
				echo "1**".str_replace("'", '', $update_id)."**0";
			}
			else
			{
				echo "6**".str_replace("'", '', $update_id)."**1";
			}
		}
		disconnect($con);
		die;
	}
}

if ($action=="load_php_dtls_form")
{
	$data=explode("**",$data);
	$dtls_id=$data[0];
	$prod_id=$data[1];
	
	$recv_dataArray=sql_select("select group_concat(distinct(room_no)) as room_no, group_concat(distinct(rack_no)) as rack_no, group_concat(distinct(self_no)) as self_no, group_concat(distinct(box_bin_no)) as box_bin_no, group_concat(distinct(ctn_no)) as ctn_no from inv_goods_placement where prod_id=$prod_id and entry_form=24 and status_active=1 and is_deleted=0");
	
	$room_no_arr=explode(",",$recv_dataArray[0][csf('room_no')]);
	$room_no_arr=array_combine($room_no_arr,$room_no_arr);
	
	$rack_no_arr=explode(",",$recv_dataArray[0][csf('rack_no')]);
	$rack_no_arr=array_combine($rack_no_arr,$rack_no_arr);
	
	$self_no_arr=explode(",",$recv_dataArray[0][csf('self_no')]);
	$self_no_arr=array_combine($self_no_arr,$self_no_arr);
	
	$box_bin_no_arr=explode(",",$recv_dataArray[0][csf('box_bin_no')]);
	$box_bin_no_arr=array_combine($box_bin_no_arr,$box_bin_no_arr);
	
	$ctn_no_arr=explode(",",$recv_dataArray[0][csf('ctn_no')]);
	$ctn_no_arr=array_combine($ctn_no_arr,$ctn_no_arr);

	$sql="select room_no, rack_no, self_no, box_bin_no, ctn_no, ctn_qnty from inv_goods_placement where dtls_id=$dtls_id and entry_form=25 and status_active=1 and is_deleted=0";
	$result=sql_select($sql);
	$count=count($result);
	
	if($count==0 ) // New Insert
	{
	?>
        <tr id="tr_1">
            <td>
            	<select class="combo_boxes" id="txtRoomNo_1" name="txtRoomNo[]" style="width:110px">
                    <option value="">-- Select --</option>
					<?
                        foreach($room_no_arr as $key=>$value)
                        {
                        ?>
                            <option value="<? echo $key; ?>"><? echo $value; ?></option>
                        <?	
                        }
                        // echo create_drop_down( "txtRoomNo_1", 110, $room_no_arr,"",1, "-- Select --", 0, "",'','','','','','','','txtRoomNo[]' );
                    ?>
                </select>
            </td>
            <td>
            	<select class="combo_boxes" id="txtRackNo_1" name="txtRackNo[]" style="width:110px">
                    <option value="">-- Select --</option>
					<?
                        foreach($rack_no_arr as $key=>$value)
                        {
                        ?>
                            <option value="<? echo $key; ?>"><? echo $value; ?></option>
                        <?	
                        }
                        //  echo create_drop_down( "txtRackNo_1", 110, $rack_no_arr,"",1, "-- Select --", 0, "",'','','','','','','','txtRackNo[]' );
                    ?>
                </select>
            </td>
            <td>
            	<select class="combo_boxes" id="txtSelfNo_1" name="txtSelfNo[]" style="width:110px">
                    <option value="">-- Select --</option>
					<?
                        foreach($self_no_arr as $key=>$value)
                        {
                        ?>
                            <option value="<? echo $key; ?>"><? echo $value; ?></option>
                        <?	
                        }
                        // echo create_drop_down( "txtSelfNo_1", 110, $self_no_arr,"",1, "-- Select --", 0, "",'','','','','','','','txtSelfNo[]' ); 
                    ?>
                </select>
            </td>
            <td>
            	<select class="combo_boxes" id="txtBoxBinNo_1" name="txtBoxBinNo[]" style="width:110px">
                    <option value="">-- Select --</option>
					<?
                        foreach($box_bin_no_arr as $key=>$value)
                        {
                        ?>
                            <option value="<? echo $key; ?>"><? echo $value; ?></option>
                        <?	
                        }
                        // echo create_drop_down( "txtBoxBinNo_1", 110, $box_bin_no_arr,"",1, "-- Select --", 0, "",'','','','','','','','txtBoxBinNo[]' );
                    ?>
                </select>
            </td>
            <td>
            	<select class="combo_boxes" id="txtCtnNo_1" name="txtCtnNo[]" style="width:110px">
                    <option value="">-- Select --</option>
					<?
                        foreach($ctn_no_arr as $key=>$value)
                        {
                        ?>
                            <option value="<? echo $key; ?>"><? echo $value; ?></option>
                        <?	
                        }
                        // create_drop_down( "txtCtnNo_1", 110, $ctn_no_arr,"",1, "-- Select --", 0, "",'','','','','','','','txtCtnNo[]' );
                    ?>
                </select>
            </td>
            <td>
                <input type="text" name="txtCtnQnty[]" id="txtCtnQnty_1" class="text_boxes_numeric" style="width:100px;"/>
            </td>
            <td>
                <input type="button" id="increase_1" name="increase[]" style="width:35px" class="formbuttonplasminus" value="+" onClick="fn_addRow(1)" />
                <input type="button" id="decrease_1" name="decrease[]" style="width:35px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(1);"/>
            </td>
        </tr>
    <?
	}
	else // From Update
	{
		$i=0;
		foreach($result as $row)
		{
			$i++;
		?>
			<tr id="tr_<? echo $i; ?>">
            	<td>
                    <select class="combo_boxes" id="txtRoomNo_<? echo $i; ?>" name="txtRoomNo[]" style="width:110px">
                        <option value="">-- Select --</option>
                        <?
                            foreach($room_no_arr as $key=>$value)
                            {
                            ?>
                                <option value=<? echo $key; if($row[csf('room_no')]==$key) { ?> selected <? } ?>><? echo $value; ?></option>
                            <?	
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <select class="combo_boxes" id="txtRackNo_<? echo $i; ?>" name="txtRackNo[]" style="width:110px">
                        <option value="">-- Select --</option>
                        <?
                            foreach($rack_no_arr as $key=>$value)
                            {
                            ?>
                                <option value=<? echo $key; if($row[csf('rack_no')]==$key) { ?> selected <? } ?>><? echo $value; ?></option>
                            <?	
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <select class="combo_boxes" id="txtSelfNo_<? echo $i; ?>" name="txtSelfNo[]" style="width:110px">
                        <option value="">-- Select --</option>
                        <?
                            foreach($self_no_arr as $key=>$value)
                            {
                            ?>
                                <option value=<? echo $key; if($row[csf('self_no')]==$key) { ?> selected <? } ?>><? echo $value; ?></option>
                            <?	
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <select class="combo_boxes" id="txtBoxBinNo_<? echo $i; ?>" name="txtBoxBinNo[]" style="width:110px">
                        <option value="">-- Select --</option>
                        <?
                            foreach($box_bin_no_arr as $key=>$value)
                            {
                            ?>
                                <option value=<? echo $key; if($row[csf('box_bin_no')]==$key) { ?> selected <? } ?>><? echo $value; ?></option>
                            <?	
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <select class="combo_boxes" id="txtCtnNo_<? echo $i; ?>" name="txtCtnNo[]" style="width:110px">
                        <option value="">-- Select --</option>
                        <?
                            foreach($ctn_no_arr as $key=>$value)
                            {
                            ?>
                                <option value=<? echo $key; if($row[csf('ctn_no')]==$key) { ?> selected <? } ?>><? echo $value; ?></option>
                            <?	
                            }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="text" name="txtCtnQnty[]" id="txtCtnQnty_<? echo $i;?>" class="text_boxes_numeric" style="width:100px;" value="<? echo $row[csf('ctn_qnty')]; ?>"/>
                </td>
                <td>
                    <input type="button" id="increase_<? echo $i; ?>" name="increase[]" style="width:35px" class="formbuttonplasminus" value="+" onClick="fn_addRow(<? echo $i; ?>)" />
                    <input type="button" id="decrease_<? echo $i;?>" name="decrease[]" style="width:35px" class="formbuttonplasminus" value="-" onClick="fn_deleteRow(<? echo $i; ?>);"/>
                </td>
            </tr>
		<?
		}		
	}
	
	exit();
}

if ($action=="populate_data_goods_placement")
{
	$result=sql_select("select id from inv_goods_placement where dtls_id=$data and entry_form=25 and status_active=1 and is_deleted=0");
	
	if(count($result)>0) $button_status=1; else $button_status=0;
	
	echo "set_button_status($button_status, '".$_SESSION['page_permission']."', 'fnc_goods_placement_entry',1,1);\n";  
	exit();
}


if ($action=="trims_issue_entry_print")
{
	extract($_REQUEST);
	$data=explode('*',$data);
	//print_r ($data);
	
	$company_library=return_library_array( "select id, company_name from lib_company", "id", "company_name"  );
	$store_library=return_library_array( "select id,store_name from   lib_store_location", "id","store_name"  );
	$item_library=return_library_array( "select id, item_name from   lib_item_group", "id", "item_name"  );
	$size_library=return_library_array( "select id, size_name from  lib_size", "id", "size_name"  );
	$color_library=return_library_array( "select id, color_name from   lib_color", "id", "color_name"  );

	$sql="select id, issue_number, issue_date, challan_no, store_id from  inv_issue_master where id='$data[1]' and status_active=1 and is_deleted=0 and entry_form=25 ";
	//echo $sql;
	$dataArray=sql_select($sql);
	
?>
<div style="width:930px;">
    <table width="900" cellspacing="0" align="right" border="0">
        <tr>
            <td colspan="7" align="center" style="font-size:xx-large"><strong><? echo $company_library[$data[0]]; ?></strong></td>
        </tr>
        <tr class="form_caption">
            <td colspan="7" align="center">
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
            <td colspan="7" align="center" style="font-size:x-large"><strong><u><? echo $data[2]; ?> Challan</u></strong></center></td>
        </tr>
        <tr>
            <td width="160"><strong>Issue No:</strong></td> <td width="175px"><? echo $dataArray[0][csf('issue_number')]; ?></td>
            <td width="120"><strong>Challan No :</strong></td><td width="175px" ><? echo $dataArray[0][csf('challan_no')]; ?></td>
            <td width="125"><strong>Issue Date :</strong></td><td width="175px"><? echo  change_date_format($dataArray[0][csf('issue_date')]); ?></td>
        </tr>
        <tr>
            <td><strong>Store Name :</strong></td> <td width="175px"><? echo $store_library[$dataArray[0][csf('store_id')]]; ?></td>
            <td><strong>&nbsp;</strong></td><td width="175px" ><? //echo $dataArray[0][csf('challan_no')]; ?></td>
            <td><strong>&nbsp;</strong></td><td width="175px"><? //echo  change_date_format($dataArray[0][csf('challan_date')]); ?></td>
        </tr>
    </table>
         <br>
	<div style="width:100%;">
    <table align="right" cellspacing="0" width="900"  border="1" rules="all" class="rpt_table" >
        <thead bgcolor="#dddddd" align="center">
            <th width="30">SL</th>
            <th width="120" align="center">Item Group</th>
            <th width="140" align="center">Item Des.</th>
            <th width="70" align="center">Gmts Color</th>
            <th width="120" align="center">Buyer Order</th>
            <th width="60" align="center">UOM </th>
            <th width="70" align="center">Gmts Size</th>
            <th width="80" align="center">Issue Qty</th>
            <th width="70" align="center">Rack</th>
            <th width="70" align="center">Self</th>
            <th width="70" align="center">Box</th>
        </thead>
<?
    $i=1; 
	$mst_id=$dataArray[0][csf('id')];
	$sql_dtls="select b.id, b.item_group_id, b.item_description, b.gmts_color_id, b.gmts_size_id, b.order_id, b.uom, b.issue_qnty, c.room_no, c.rack_no, c.self_no, c.box_bin_no, c.ctn_no, c.ctn_qnty from inv_trims_issue_dtls b, inv_goods_placement c where b.mst_id='$mst_id' and b.id=c.dtls_id and c.entry_form=25 and b.status_active='1' and b.is_deleted='0'";
	//echo $sql_dtls;
	$sql_result=sql_select($sql_dtls);
	
	foreach($sql_result as $row)
	{
		if ($i%2==0)  
			$bgcolor="#E9F3FF";
		else
			$bgcolor="#FFFFFF";
			
			$order_no=$row[csf('order_id')];
			$po_number = return_field_value("group_concat(po_number) as po_number","wo_po_break_down"," id in ($order_no)","po_number");
			?>
			<tr bgcolor="<? echo $bgcolor; ?>">
                <td><? echo $i; ?></td>
                <td><p><? echo $item_library[$row[csf('item_group_id')]]; ?></p></td>
                <td><p><? echo $row[csf('item_description')]; ?></p></td>
                <td><p><? echo $color_library[$row[csf('gmts_color_id')]]; ?></p></td>
                <td><p><? echo $po_number; ?></p></td>
                <td align="center"><? echo $unit_of_measurement[$row[csf('uom')]]; ?></td>
                <td align="center"><? echo $size_library[$row[csf('gmts_size_id')]]; ?></td>
                <td align="right"><? echo number_format($row[csf('issue_qnty')],2,'.',''); ?></td>
                <td align="center"><p><? echo $row[csf('rack_no')]; ?></p></td>
                <td align="center"><p><? echo $row[csf('self_no')]; ?></p></td>
                <td align="center"><p><? echo $row[csf('box_bin_no')]; ?></p></td>
			</tr>
		<?php
    $i++;
    }
   echo signature_table(36, $data[0], "900px");
   ?>
   </table>
   </div>
   </div>
<?
exit();
}
?>
